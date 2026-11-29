/**
 * Subscriptions widget: ask for an email when the form is submitted with the field empty.
 *
 * The email field is rendered with aria-required rather than required. An empty required
 * field matches :invalid as soon as the page loads, so screen readers announce it as an
 * invalid entry before the visitor has typed anything. Requiring it only on submit lets the
 * browser show its own "Please fill out this field." message instead.
 *
 * Also loaded by the [jetpack_subscription_form] and [blog_subscription_form] shortcodes,
 * which render the widget.
 */
document.addEventListener( 'submit', function ( event ) {
	const form = event.target;

	// Listening on the document means this runs after the form's own listeners. When a
	// Subscribe block is on the page, its view.js listens on this form too and does the same
	// check, so skip a submit that has already been cancelled rather than handle it twice.
	if (
		event.defaultPrevented ||
		! form.matches( '.wp-block-jetpack-subscriptions__container form' )
	) {
		return;
	}

	const emailInput = form.querySelector( 'input[type="email"]' );

	if ( emailInput && ! emailInput.value ) {
		event.preventDefault();
		emailInput.required = true;
		form.reportValidity();
	}
} );
