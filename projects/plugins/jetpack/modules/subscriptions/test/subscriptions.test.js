// Markup as rendered by Jetpack_Subscriptions_Widget::render_widget_subscription_form().
const addWidgetMarkup = () => {
	document.body.innerHTML = `
		<div class="wp-block-jetpack-subscriptions__container">
			<form action="#" method="post" id="subscribe-blog-1">
				<p id="subscribe-email">
					<label for="subscribe-field-1">Email Address:</label>
					<input type="email" name="email" aria-required="true" value="" id="subscribe-field-1" />
				</p>
				<p id="subscribe-submit">
					<input type="hidden" name="action" value="subscribe" />
					<button type="submit" name="jetpack_subscriptions_widget">Subscribe</button>
				</p>
			</form>
		</div>
		<form id="other-form">
			<input type="email" name="other-email" value="" />
		</form>
	`;
};

const submit = form => {
	const event = new Event( 'submit', { bubbles: true, cancelable: true } );
	form.dispatchEvent( event );
	return event;
};

describe( 'Subscriptions widget email field', () => {
	let form;
	let emailInput;

	beforeAll( () => {
		// The script only adds a listener on the document, so loading it once covers every test.
		require( '../subscriptions.js' );
	} );

	beforeEach( () => {
		addWidgetMarkup();
		form = document.getElementById( 'subscribe-blog-1' );
		emailInput = document.getElementById( 'subscribe-field-1' );
		jest.spyOn( form, 'reportValidity' );
	} );

	afterEach( () => {
		jest.restoreAllMocks();
	} );

	it( 'is not invalid before the form is submitted', () => {
		expect( emailInput.required ).toBe( false );
		expect( emailInput ).toBeValid();
	} );

	it( 'asks for an email when the form is submitted empty', () => {
		const onInvalid = jest.fn();
		emailInput.addEventListener( 'invalid', onInvalid );

		const event = submit( form );

		expect( event.defaultPrevented ).toBe( true );
		expect( emailInput.required ).toBe( true );
		expect( emailInput.validity.valueMissing ).toBe( true );
		expect( form.reportValidity ).toHaveBeenCalledTimes( 1 );
		expect( onInvalid ).toHaveBeenCalledTimes( 1 );
	} );

	it( 'lets the form submit once an email is entered', () => {
		emailInput.value = 'reader@example.com';

		const event = submit( form );

		expect( event.defaultPrevented ).toBe( false );
		expect( emailInput.required ).toBe( false );
		expect( form.reportValidity ).not.toHaveBeenCalled();
	} );

	it( 'leaves alone a submit that the Subscribe block script already handled', () => {
		// The block's view.js listens on this form too when a block is on the page.
		form.addEventListener( 'submit', event => {
			event.preventDefault();
			emailInput.required = true;
			form.reportValidity();
		} );

		submit( form );

		expect( form.reportValidity ).toHaveBeenCalledTimes( 1 );
	} );

	it( 'ignores forms outside the subscriptions container', () => {
		const otherForm = document.getElementById( 'other-form' );

		const event = submit( otherForm );

		expect( event.defaultPrevented ).toBe( false );
		expect( otherForm.querySelector( 'input' ).required ).toBe( false );
	} );
} );
