/* Vegam Pro: offer bar countdown and close button. */
( function () {
	var bar = document.querySelector( '.vp-offer' );
	if ( ! bar ) {
		return;
	}
	var key = bar.dataset.key;
	try {
		if ( localStorage.getItem( key ) ) {
			bar.remove();
			return;
		}
	} catch ( e ) {}
	bar.querySelector( '.vp-offer__close' ).addEventListener( 'click', function () {
		bar.remove();
		try {
			localStorage.setItem( key, '1' );
		} catch ( e ) {}
	} );
	var count = bar.querySelector( '.vp-offer__count' );
	if ( ! count ) {
		return;
	}
	var end = parseInt( count.dataset.end, 10 ) * 1000;
	function pad( n ) {
		return n < 10 ? '0' + n : '' + n;
	}
	function tick() {
		var left = end - Date.now();
		if ( left <= 0 ) {
			bar.remove();
			return;
		}
		if ( left >= 86400000 ) {
			count.textContent = count.dataset.days.replace( '%d', Math.ceil( left / 86400000 ) );
		} else {
			var h = Math.floor( left / 3600000 );
			var m = Math.floor( ( left % 3600000 ) / 60000 );
			var s = Math.floor( ( left % 60000 ) / 1000 );
			count.textContent = count.dataset.hours.replace( '%s', pad( h ) + ':' + pad( m ) + ':' + pad( s ) );
			setTimeout( tick, 1000 );
		}
	}
	tick();
} )();
