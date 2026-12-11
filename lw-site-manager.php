<?php
/**
 * Plugin Name: LW Site Manager
 * Plugin URI: https://github.com/lwplugins/lw-site-manager
 * Description: Lightweight site manager — full site maintenance via AI/REST using Abilities API.
 * Version: 1.6.4
 * Requires at least: 6.9
 * Requires PHP: 8.2
 * Author: LW Plugins
 * Author URI: https://lwplugins.com
 * License: GPL-2.0-or-later
 * Text Domain: lw-site-manager
 *
 * @package LightweightPlugins\SiteManager
 */

declare(strict_types=1);

namespace LightweightPlugins\SiteManager;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Plugin constants.
define( 'LW_SITE_MANAGER_VERSION', '1.6.4' );
define( 'LW_SITE_MANAGER_FILE', __FILE__ );
define( 'LW_SITE_MANAGER_DIR', plugin_dir_path( __FILE__ ) );
define( 'LW_SITE_MANAGER_URL', plugin_dir_url( __FILE__ ) );

// Autoloader: local vendor (standalone/ZIP) or root Composer (dependency install).
if ( file_exists( LW_SITE_MANAGER_DIR . 'vendor/autoload.php' ) ) {
	require_once LW_SITE_MANAGER_DIR . 'vendor/autoload.php';
} elseif ( ! class_exists( \LightweightPlugins\SiteManager\Plugin::class ) ) {
	add_action(
		'admin_notices',
		static function (): void {
			printf(
				'<div class="notice notice-error"><p><strong>LW Site Manager:</strong> %s</p></div>',
				esc_html__( 'Autoloader not found. Please run "composer install" in the plugin directory, or re-install the plugin from a release ZIP.', 'lw-site-manager' )
			);
		}
	);
	return;
}

/**
 * Main plugin class.
 */
final class Plugin {

	/**
	 * Plugin instance.
	 *
	 * @var Plugin|null
	 */
	private static ?Plugin $instance = null;

	/**
	 * Get plugin instance.
	 *
	 * @return Plugin
	 */
	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->init_hooks();
	}

	/**
	 * Initialize hooks.
	 *
	 * @return void
	 */
	private function init_hooks(): void {
		// Check for Abilities API.
		add_action( 'plugins_loaded', [ $this, 'check_dependencies' ] );

		// Register ability categories first.
		add_action( 'wp_abilities_api_categories_init', [ $this, 'register_categories' ] );

		// Register abilities.
		add_action( 'wp_abilities_api_init', [ $this, 'register_abilities' ] );

		// Error handler for updates.
		add_action( 'init', [ $this, 'init_error_handler' ] );

		// Remove the error log file of earlier versions, once.
		add_action( 'admin_init', [ Handlers\ErrorLogFile::class, 'removePreviousFile' ] );

		// Initialize backup cron hooks.
		add_action( 'init', [ $this, 'init_backup_system' ] );

		// Keep other plugins' and themes' notices off the LW Plugins screens.
		if ( is_admin() ) {
			Admin\NoticeManager::register();
		}

		// The shared LW Plugins hub (synced from lwplugins/admin-hub).
		Admin\Hub\Hub::init( LW_SITE_MANAGER_FILE );

		// The shared LW Plugins parent menu and the AI / MCP screen (React).
		add_action( 'admin_menu', [ Admin\ParentPage::class, 'maybe_register' ] );
		if ( is_admin() ) {
			new Admin\McpSettingsPage();
		}

		// REST routes of the admin screen (lw-site-manager/v1/admin/*).
		Rest\Admin\Routes::register();

		// Skills subsystem (always available; rides on Abilities REST and MCP).
		Skills\Bootstrap::init();

		// MCP server subsystem (no-op unless enabled + adapter present).
		add_action( 'plugins_loaded', [ Mcp\Bootstrap::class, 'init' ], 6 );
	}

	/**
	 * Check dependencies.
	 *
	 * @return void
	 */
	public function check_dependencies(): void {
		if ( ! function_exists( 'wp_register_ability' ) ) {
			add_action(
				'admin_notices',
				function () {
					echo '<div class="notice notice-error"><p>';
					esc_html_e( 'LW Site Manager requires WordPress 6.9 or higher (Abilities API).', 'lw-site-manager' );
					echo '</p></div>';
				}
			);
		}
	}

	/**
	 * Register ability categories.
	 *
	 * @return void
	 */
	public function register_categories(): void {
		// Maintenance category.
		Abilities\CategoryRegistrar::register( 'maintenance', __( 'Maintenance', 'lw-site-manager' ), __( 'Site maintenance abilities including updates, backups, and optimization', 'lw-site-manager' ) );

		// Diagnostics category.
		Abilities\CategoryRegistrar::register( 'diagnostics', __( 'Diagnostics', 'lw-site-manager' ), __( 'Site health and diagnostic abilities', 'lw-site-manager' ) );

		// Plugins category.
		Abilities\CategoryRegistrar::register( 'plugins', __( 'Plugins', 'lw-site-manager' ), __( 'Plugin management abilities', 'lw-site-manager' ) );

		// Themes category.
		Abilities\CategoryRegistrar::register( 'themes', __( 'Themes', 'lw-site-manager' ), __( 'Theme management abilities', 'lw-site-manager' ) );

		// Users category.
		Abilities\CategoryRegistrar::register( 'users', __( 'Users', 'lw-site-manager' ), __( 'User management abilities', 'lw-site-manager' ) );

		// Comments category.
		Abilities\CategoryRegistrar::register( 'comments', __( 'Comments', 'lw-site-manager' ), __( 'Comment management abilities', 'lw-site-manager' ) );

		// Content category (WordPress 7.2+ core registers it; theirs is kept).
		Abilities\CategoryRegistrar::register( 'content', __( 'Content', 'lw-site-manager' ), __( 'Posts and pages management abilities', 'lw-site-manager' ) );

		// Media category.
		Abilities\CategoryRegistrar::register( 'media', __( 'Media', 'lw-site-manager' ), __( 'Media library management abilities', 'lw-site-manager' ) );

		// Taxonomy category.
		Abilities\CategoryRegistrar::register( 'taxonomy', __( 'Taxonomy', 'lw-site-manager' ), __( 'Category and tag management abilities', 'lw-site-manager' ) );

		// Meta category.
		Abilities\CategoryRegistrar::register( 'meta', __( 'Meta', 'lw-site-manager' ), __( 'Post, user, and term meta management abilities', 'lw-site-manager' ) );

		// Settings category.
		Abilities\CategoryRegistrar::register( 'settings', __( 'Settings', 'lw-site-manager' ), __( 'WordPress settings management abilities', 'lw-site-manager' ) );

		// WooCommerce categories (only if WooCommerce is active).
		if ( class_exists( 'WooCommerce' ) || class_exists( '\WooCommerce' ) || in_array( 'woocommerce/woocommerce.php', (array) get_option( 'active_plugins', [] ), true ) ) {
			$this->register_woocommerce_categories();
		}

		/**
		 * Allow external plugins to register their own ability categories.
		 */
		do_action( 'lw_site_manager_register_categories' );
	}

	/**
	 * Register WooCommerce ability categories.
	 *
	 * @return void
	 */
	private function register_woocommerce_categories(): void {
		Abilities\CategoryRegistrar::register( 'wc-products', __( 'WooCommerce Products', 'lw-site-manager' ), __( 'WooCommerce product management abilities', 'lw-site-manager' ) );

		Abilities\CategoryRegistrar::register( 'wc-orders', __( 'WooCommerce Orders', 'lw-site-manager' ), __( 'WooCommerce order management abilities', 'lw-site-manager' ) );

		Abilities\CategoryRegistrar::register( 'wc-customers', __( 'WooCommerce Customers', 'lw-site-manager' ), __( 'WooCommerce customer management abilities', 'lw-site-manager' ) );

		Abilities\CategoryRegistrar::register( 'wc-coupons', __( 'WooCommerce Coupons', 'lw-site-manager' ), __( 'WooCommerce coupon management abilities', 'lw-site-manager' ) );

		Abilities\CategoryRegistrar::register( 'wc-settings', __( 'WooCommerce Settings', 'lw-site-manager' ), __( 'WooCommerce settings management abilities', 'lw-site-manager' ) );

		Abilities\CategoryRegistrar::register( 'wc-reports', __( 'WooCommerce Reports', 'lw-site-manager' ), __( 'WooCommerce reports and analytics abilities', 'lw-site-manager' ) );

		Abilities\CategoryRegistrar::register( 'wc-attributes', __( 'WooCommerce Attributes', 'lw-site-manager' ), __( 'Global attributes, attribute terms, product-attribute bindings, and variations', 'lw-site-manager' ) );
	}

	/**
	 * Register abilities.
	 *
	 * @return void
	 */
	public function register_abilities(): void {
		$registrar = new Abilities\Registrar();
		$registrar->register_all();
	}

	/**
	 * Initialize error handler.
	 *
	 * @return void
	 */
	public function init_error_handler(): void {
		Handlers\ErrorHandler::instance()->init();
	}

	/**
	 * Initialize backup system.
	 *
	 * @return void
	 */
	public function init_backup_system(): void {
		Services\BackupManager::init();
	}
}

// Initialize plugin.
add_action(
	'plugins_loaded',
	function () {
		Plugin::instance();
	},
	5
);
