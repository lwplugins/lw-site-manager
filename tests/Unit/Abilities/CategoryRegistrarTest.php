<?php
/**
 * Unit tests for CategoryRegistrar.
 *
 * @package LightweightPlugins\SiteManager\Tests\Unit\Abilities
 */

declare(strict_types=1);

namespace LightweightPlugins\SiteManager\Tests\Unit\Abilities;

use PHPUnit\Framework\TestCase;
use LightweightPlugins\SiteManager\Abilities\CategoryRegistrar;

/**
 * Tests for CategoryRegistrar.
 */
final class CategoryRegistrarTest extends TestCase {

	/**
	 * Start every test with an empty category registry.
	 */
	protected function setUp(): void {
		parent::setUp();
		$GLOBALS['lw_test_ability_categories'] = [];
	}

	/**
	 * A new category is registered with the given label and description.
	 */
	public function test_registers_a_new_category(): void {
		$this->assertTrue( CategoryRegistrar::register( 'maintenance', 'Maintenance', 'Site maintenance' ) );
		$this->assertSame(
			[
				'label'       => 'Maintenance',
				'description' => 'Site maintenance',
			],
			$GLOBALS['lw_test_ability_categories']['maintenance']
		);
	}

	/**
	 * A category core already registers (WordPress 7.2: content) is left as it is.
	 */
	public function test_keeps_a_category_core_already_registered(): void {
		$core = [
			'label'       => 'Content',
			'description' => 'Core',
		];
		$GLOBALS['lw_test_ability_categories']['content'] = $core;

		$this->assertFalse( CategoryRegistrar::register( 'content', 'Content', 'Posts and pages management abilities' ) );
		$this->assertSame( $core, $GLOBALS['lw_test_ability_categories']['content'] );
	}
}
