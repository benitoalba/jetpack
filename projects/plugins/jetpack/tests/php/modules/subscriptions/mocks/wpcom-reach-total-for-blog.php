<?php
/**
 * Mock wpcom_reach_total_for_blog() for testing.
 *
 * On WPCOM this function provides the subscriber count used by the Subscriptions widget,
 * but it isn't available when running the Jetpack plugin's own PHPUnit suite.
 *
 * @package automattic/jetpack
 */

if ( ! function_exists( 'wpcom_reach_total_for_blog' ) ) {
	/**
	 * Mocks the WPCOM subscriber count.
	 *
	 * @return int
	 */
	function wpcom_reach_total_for_blog() {
		return 0;
	}
}
