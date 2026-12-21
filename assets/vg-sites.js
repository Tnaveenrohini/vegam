/* Vegam premium designs: small helpers. No jQuery. */
( function () {
	var a = document.getElementById( 'r-a' );
	if ( a ) {
		var r = document.getElementById( 'r-r' ), y = document.getElementById( 'r-y' );
		var inr = function ( x ) { return '\u20b9' + Math.round( x ).toLocaleString( 'en-IN' ); };
		var calc = function () {
			var P = +a.value, R = +r.value / 1200, N = +y.value * 12;
			var E = R ? P * R * Math.pow( 1 + R, N ) / ( Math.pow( 1 + R, N ) - 1 ) : P / N;
			document.getElementById( 'e-a' ).textContent = inr( P );
			document.getElementById( 'e-r' ).textContent = r.value + '%';
			document.getElementById( 'e-y' ).textContent = y.value;
			document.getElementById( 'e-out' ).textContent = inr( E );
			document.getElementById( 'e-tot' ).textContent = 'Total interest ' + inr( E * N - P ) + ' · Total paid ' + inr( E * N );
		};
		[ a, r, y ].forEach( function ( el ) { el.addEventListener( 'input', calc ); } );
		calc();
	}
	/* Copy buttons on quote cards copy the quote text. */
	document.querySelectorAll( '.vg-site .qc, .vg-site .hero' ).forEach( function ( card ) {
		card.querySelectorAll( 'span, a' ).forEach( function ( b ) {
			if ( ! /Copy/.test( b.textContent ) || ! navigator.clipboard ) {
				return;
			}
			b.style.cursor = 'pointer';
			b.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				var q = card.querySelector( 'p, h2' );
				if ( q ) {
					navigator.clipboard.writeText( q.textContent.trim() );
					b.lastChild.textContent = ' Copied';
				}
			} );
		} );
	} );
}() );
