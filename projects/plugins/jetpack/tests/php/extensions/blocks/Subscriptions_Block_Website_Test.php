<?php
/**
 * Subscriptions block website rendering tests.
 *
 * @package automattic/jetpack
 */

use Automattic\Jetpack\Extensions\Subscriptions;
use PHPUnit\Framework\Attributes\CoversFunction;

require_once JETPACK__PLUGIN_DIR . 'modules/subscriptions.php';
require_once JETPACK__PLUGIN_DIR . 'modules/memberships/class-jetpack-memberships.php';
require_once JETPACK__PLUGIN_DIR . 'extensions/blocks/subscriptions/subscriptions.php';

/**
 * Subscriptions block website rendering tests.
 *
 * @covers ::Automattic\Jetpack\Extensions\Subscriptions\render_for_website
 */
#[CoversFunction( 'Automattic\\Jetpack\\Extensions\\Subscriptions\\render_for_website' )]
class Subscriptions_Block_Website_Test extends WP_UnitTestCase {
	use \Automattic\Jetpack\PHPUnit\WP_UnitTestCase_Fix;

	/**
	 * Clean up the front-end render state.
	 */
	public function tear_down() {
		WP_Block_Supports::$block_to_render = null;
		parent::tear_down();
	}

	public function test_logged_in_email_field_is_readonly_not_disabled() {
		add_filter( 'jetpack_active_modules', fn( $modules ) => array_merge( $modules, array( 'subscriptions' ) ) );
		wp_set_current_user( self::factory()->user->create( array( 'user_email' => 'reader@example.org' ) ) );
		WP_Block_Supports::$block_to_render = array(
			'blockName' => 'jetpack/subscriptions',
			'attrs'     => array(),
		);

		$tags = new WP_HTML_Tag_Processor( Subscriptions\render_block( array() ) );
		do {
			$this->assertTrue( $tags->next_tag( 'input' ), 'The form has an email field.' );
		} while ( 'email' !== $tags->get_attribute( 'type' ) );

		$this->assertSame( 'reader@example.org', $tags->get_attribute( 'value' ) );
		$this->assertTrue( $tags->get_attribute( 'readonly' ) );
		$this->assertNull( $tags->get_attribute( 'disabled' ) );
	}
}
