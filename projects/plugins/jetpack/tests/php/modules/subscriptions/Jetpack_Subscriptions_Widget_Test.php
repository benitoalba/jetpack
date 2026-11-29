<?php
/**
 * Tests for Jetpack_Subscriptions_Widget.
 *
 * @package automattic/jetpack
 */

require_once JETPACK__PLUGIN_DIR . 'modules/subscriptions.php';
require_once JETPACK__PLUGIN_DIR . 'tests/php/extensions/blocks/premium-content/mocks/class-blog-subscriber.php';
require_once JETPACK__PLUGIN_DIR . 'tests/php/extensions/blocks/premium-content/mocks/class-blog-subscription.php';
require_once JETPACK__PLUGIN_DIR . 'tests/php/extensions/blocks/premium-content/mocks/wpcom-subs-is-subscribed.php';

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

/**
 * @covers \Jetpack_Subscriptions_Widget
 */
#[CoversClass( Jetpack_Subscriptions_Widget::class )]
class Jetpack_Subscriptions_Widget_Test extends WP_UnitTestCase {
	use \Automattic\Jetpack\PHPUnit\WP_UnitTestCase_Fix;

	const SUBSCRIBER_EMAIL = 'reader@example.org';

	public static function set_up_before_class() {
		parent::set_up_before_class();

		$file = WP_CONTENT_DIR . '/mu-plugins/email-subscriptions/subscriptions.php';
		if ( ! is_dir( dirname( $file ) ) ) {
			mkdir( dirname( $file ), 0777, true );
		}
		if ( ! file_exists( $file ) ) {
			file_put_contents( $file, "<?php\n" );
		}
	}

	/**
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 * @dataProvider provide_wpcom_subscription_states
	 *
	 * @param bool $following Whether the reader follows the site in the Reader.
	 * @param bool $logged_in Whether the reader is logged in.
	 * @param bool $expected  Whether the widget should treat the reader as subscribed.
	 */
	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	#[DataProvider( 'provide_wpcom_subscription_states' )]
	public function test_wpcom_subscribed_check_counts_reader_follows( $following, $logged_in, $expected ) {
		define( 'IS_WPCOM', true );

		if ( $logged_in ) {
			wp_set_current_user( self::factory()->user->create( array( 'user_email' => self::SUBSCRIBER_EMAIL ) ) );
		}
		$GLOBALS['wpcom_subs_is_subscribed_mock_return'] = $following;
		// On WordPress.com the check ignores ?subscribe=success, so seeding it must not flip the result.
		$_GET['subscribe'] = 'success';

		$subscribed = Jetpack_Subscriptions_Widget::is_current_user_subscribed();

		$this->assertSame( $expected, $subscribed );
	}

	/**
	 * Data provider for test_wpcom_subscribed_check_counts_reader_follows.
	 *
	 * @return array
	 */
	public static function provide_wpcom_subscription_states() {
		return array(
			'Reader follower with no email subscription' => array( true, true, true ),
			'logged-in reader who does not follow'       => array( false, true, false ),
			'logged out, even after ?subscribe=success'  => array( true, false, false ),
		);
	}

	/**
	 * The email field isn't required on load, so screen readers don't announce it as invalid
	 * before the visitor submits. The widget's script requires it when the form is submitted.
	 */
	public function test_self_hosted_email_field_is_aria_required_instead_of_required() {
		register_widget( 'Jetpack_Subscriptions_Widget' );

		$this->assert_email_field_is_aria_required( jetpack_do_subscription_form( array() ) );
		$this->assertTrue( wp_script_is( 'jetpack-subscriptions', 'enqueued' ) );
	}

	/**
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 */
	#[RunInSeparateProcess]
	#[PreserveGlobalState( false )]
	public function test_wpcom_email_field_is_aria_required_instead_of_required() {
		define( 'IS_WPCOM', true );
		require_once __DIR__ . '/mocks/wpcom-reach-total-for-blog.php';
		$GLOBALS['current_blog'] = (object) array( 'blog_id' => get_current_blog_id() );

		ob_start();
		( new Jetpack_Subscriptions_Widget() )->widget( array(), array() );

		$this->assert_email_field_is_aria_required( ob_get_clean() );
		$this->assertTrue( wp_script_is( 'jetpack-subscriptions', 'enqueued' ) );
	}

	/**
	 * Asserts that the form's email field is marked aria-required but not required.
	 *
	 * @param string $html The rendered widget.
	 */
	private function assert_email_field_is_aria_required( $html ) {
		$tags = new WP_HTML_Tag_Processor( $html );
		do {
			$this->assertTrue( $tags->next_tag( 'input' ), 'The form has an email field.' );
		} while ( 'email' !== $tags->get_attribute( 'type' ) );

		$this->assertSame( 'true', $tags->get_attribute( 'aria-required' ) );
		$this->assertNull( $tags->get_attribute( 'required' ) );
	}
}
