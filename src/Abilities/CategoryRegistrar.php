<?php
/**
 * Ability category registration that leaves existing categories alone.
 */

declare(strict_types=1);

namespace LightweightPlugins\SiteManager\Abilities;

/**
 * Registers an ability category only when nobody has registered it yet.
 *
 * WordPress 7.2 core registers some categories itself (for example
 * `content`); registering one again triggers a "_doing_it_wrong" notice, so
 * the existing category is kept and used.
 */
final class CategoryRegistrar {

	/**
	 * Register a category unless it already exists.
	 *
	 * @param string $slug        Category slug.
	 * @param string $label       Label.
	 * @param string $description Description.
	 * @return bool True when this call registered the category.
	 */
	public static function register( string $slug, string $label, string $description ): bool {
		if ( function_exists( 'wp_has_ability_category' ) && wp_has_ability_category( $slug ) ) {
			return false;
		}

		return (bool) wp_register_ability_category(
			$slug,
			[
				'label'       => $label,
				'description' => $description,
			]
		);
	}
}
