/**
 * Contact forms: keep what the visitor typed if the form comes back with an
 * error, so nobody has to write their message twice.
 *
 * The text stays in this browser tab (sessionStorage) and is never sent
 * anywhere else. It's removed once the message is sent, when the tab is closed,
 * or the next time the form loads after 30 minutes. Without JavaScript the forms work as before.
 */
( function () {
	const MAX_AGE = 30 * 60 * 1000;
	const FIELDS = [ 'annefpugh_name', 'annefpugh_email', 'annefpugh_phone', 'annefpugh_message' ];

	// Storage can be blocked or full: the form must still work.
	const attempt = ( action ) => {
		try {
			return action();
		} catch ( error ) {
			return null;
		}
	};

	document.querySelectorAll( '.contact-form-wrap' ).forEach( ( wrap ) => {
		const form = wrap.querySelector( 'form' );
		if ( ! form ) {
			return;
		}
		const key = 'annefpugh-' + wrap.id;
		const inputs = FIELDS.map( ( name ) => form.elements[ name ] ).filter( Boolean );
		const forget = () => attempt( () => window.sessionStorage.removeItem( key ) );

		form.addEventListener( 'submit', () => {
			const values = {};
			inputs.forEach( ( input ) => {
				values[ input.name ] = input.value;
			} );
			attempt( () => window.sessionStorage.setItem( key, JSON.stringify( { time: Date.now(), values } ) ) );
		} );

		const saved = attempt( () => JSON.parse( window.sessionStorage.getItem( key ) ) );
		if ( 'sent' === wrap.dataset.status || ! saved || ! saved.values || ! ( Date.now() - saved.time < MAX_AGE ) ) {
			forget();
			return;
		}

		let restored = false;
		inputs.forEach( ( input ) => {
			const value = saved.values[ input.name ];
			if ( 'string' === typeof value && '' !== value && '' === input.value ) {
				input.value = value;
				restored = true;
			}
		} );

		const note = wrap.querySelector( '[data-form-restored]' );
		if ( restored && note ) {
			note.hidden = false;
		}
	} );
} )();
