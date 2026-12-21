/* Vegam Pro: draw UPI QR codes and handle Copy. */
( function () {
	function draw() {
		if ( typeof qrcode === 'undefined' ) {
			return;
		}
		qrcode.stringToBytes = qrcode.stringToBytesFuncs[ 'UTF-8' ];
		document.querySelectorAll( '.vp-upi__qr[data-upi]' ).forEach( function ( el ) {
			if ( el.dataset.done ) {
				return;
			}
			var qr = qrcode( 0, 'M' );
			qr.addData( el.dataset.upi, 'Byte' );
			qr.make();
			el.innerHTML = qr.createSvgTag( { cellSize: 6, margin: 2, scalable: true } );
			el.dataset.done = '1';
		} );
	}
	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest( '.vp-upi__copy' );
		if ( ! btn || ! navigator.clipboard ) {
			return;
		}
		navigator.clipboard.writeText( btn.dataset.copy ).then( function () {
			var label = btn.textContent;
			btn.textContent = btn.dataset.done;
			setTimeout( function () {
				btn.textContent = label;
			}, 1500 );
		} );
	} );
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', draw );
	} else {
		draw();
	}
} )();
