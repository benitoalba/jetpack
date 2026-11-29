/**
 * Subscriptions widget: ask for an email when the form is submitted with the field empty.
 *
 * The field is only aria-required on load: an empty required field reads as invalid to
 * screen readers before the visitor has typed anything.
 */
document.addEventListener( 'submit', function ( event ) {
	const form = event.target;

	// This runs after the form's own listeners, like the Subscribe block's view.js, which
	// makes the same check: leave alone a submit they already cancelled.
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
