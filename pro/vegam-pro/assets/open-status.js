/* Vegam Pro: refresh the Open now badge, so a cached page still shows the right status. */
( function () {
	var badges = document.querySelectorAll( '.vp-open[data-endpoint]' );
	if ( ! badges.length || ! window.fetch ) {
		return;
	}
	fetch( badges[ 0 ].dataset.endpoint, { credentials: 'same-origin' } )
		.then( function ( r ) {
			return r.ok ? r.json() : null;
		} )
		.then( function ( data ) {
			if ( ! data ) {
				return;
			}
			badges.forEach( function ( el ) {
				el.classList.toggle( 'is-open', !! data.open );
				el.classList.toggle( 'is-closed', ! data.open );
				el.querySelector( '.vp-open__text' ).textContent = data.label;
			} );
		} )
		.catch( function () {} );
} )();
