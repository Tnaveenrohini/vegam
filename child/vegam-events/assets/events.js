/* Vegam Events: menu, colour choice with live price, and "My list". No libraries. */
( () => {
	const E = window.vegamEvents;
	const all = ( q, r = document ) => [ ...r.querySelectorAll( q ) ];
	const one = ( q, r = document ) => r.querySelector( q );
	const rs = ( n ) => '₹' + Math.round( n ).toLocaleString( 'en-IN' );
	const say = ( t, ...v ) => v.reduce( ( s, x, i ) => s.replace( '%' + ( i + 1 ) + '$s', () => x ).replace( '%s', () => x ), t );

	/* Header buttons. */
	const top = one( '.ve-top' );
	all( '[data-ve]' ).forEach( ( b ) => b.addEventListener( 'click', () => {
		const on = top.classList.toggle( b.dataset.ve + '-open' );
		b.setAttribute( 'aria-expanded', on );
		if ( on && b.dataset.ve === 'find' ) {
			one( '.ve-find input' ).focus();
		}
	} ) );

	/* Small message. */
	let timer;
	const box = document.createElement( 'div' );
	box.className = 'toast';
	box.setAttribute( 'role', 'status' );
	box.hidden = true;
	document.body.append( box );
	const toast = ( m ) => {
		box.textContent = m;
		box.hidden = false;
		clearTimeout( timer );
		timer = setTimeout( () => ( box.hidden = true ), 2600 );
	};

	/* The list is kept in this browser only. */
	const KEY = 'vegam-events-list';
	let list = [];
	try {
		list = JSON.parse( localStorage.getItem( KEY ) ) || [];
	} catch {}
	if ( ! Array.isArray( list ) ) {
		list = [];
	}
	const count = () => all( '[data-count]' ).forEach( ( b ) => {
		b.hidden = ! list.length;
		b.textContent = list.length;
	} );
	const save = () => {
		try {
			localStorage.setItem( KEY, JSON.stringify( list ) );
		} catch {}
		count();
	};
	count();

	/* A choice x = { id, cl, fl, z, ad, no } for a design d = { p, cl, fl }. */
	const extra = ( k ) => E.flowers[ k ]?.[ 3 ] || 0;
	const sum = ( from, keys ) => ( keys || [] ).reduce( ( s, k ) => s + ( from[ k ]?.[ 1 ] || 0 ), 0 );
	const price = ( d, x ) => {
		const flowers = x.fl === d.fl ? 0 : Math.max( 0, extra( x.fl ) - extra( d.fl ) ) * Math.min( 1, d.p / 45000 );
		return Math.max( 0, Math.round( d.p * ( E.sizes[ x.z ]?.[ 1 ] || 1 ) + flowers + sum( E.extras, x.ad ) - sum( E.parts, x.no ) ) );
	};
	const words = ( x ) => [
		E.cloth[ x.cl ] && say( E.t.cloth, E.cloth[ x.cl ][ 0 ] ),
		E.flowers[ x.fl ] && say( E.t.flowers, E.flowers[ x.fl ][ 0 ] ),
		E.sizes[ x.z ]?.[ 0 ],
		...( x.ad || [] ).map( ( k ) => E.extras[ k ]?.[ 0 ] ),
		...( x.no || [] ).map( ( k ) => E.parts[ k ] && say( E.t.without, E.parts[ k ][ 0 ].toLowerCase() ) ),
	].filter( Boolean ).join( ', ' );
	const paint = ( svg, x ) => {
		if ( ! svg ) {
			return;
		}
		const set = ( k, v ) => v && svg.style.setProperty( k, v );
		set( '--cloth', E.cloth[ x.cl ]?.[ 1 ] );
		set( '--fa', E.flowers[ x.fl ]?.[ 1 ] );
		set( '--fb', E.flowers[ x.fl ]?.[ 2 ] );
		const parts = ( x.no || [] ).map( ( k ) => E.parts[ k ]?.[ 2 ] );
		svg.classList.toggle( 'no-banana', parts.includes( 'banana' ) );
		svg.classList.toggle( 'no-lamps', parts.includes( 'lamps' ) );
		svg.classList.toggle( 'no-board', ! ( x.ad || [] ).some( ( k ) => E.extras[ k ]?.[ 2 ] === 'board' ) );
	};

	/* Home page mandapam and design pages. */
	all( '[data-build]' ).forEach( ( s ) => {
		const d = JSON.parse( s.dataset.build );
		const form = one( '.ctl', s );
		const wa = one( '[data-wa]', s );
		const now = () => {
			const f = new FormData( form );
			const kept = f.getAll( 'no' );
			return { id: d.id, cl: f.get( 'cl' ), fl: f.get( 'fl' ), z: f.get( 'z' ) || Object.keys( E.sizes )[ 0 ], ad: f.getAll( 'ad' ), no: all( '[name=no]', form ).map( ( i ) => i.value ).filter( ( v ) => ! kept.includes( v ) ) };
		};
		const show = () => {
			const x = now();
			paint( one( '[data-pic] svg', s ), x );
			one( '[data-price]', s ).textContent = rs( price( d, x ) );
			if ( wa ) {
				wa.href = E.wa + '?text=' + encodeURIComponent( say( E.t.ask, d.n, words( x ), rs( price( d, x ) ) ) );
			}
		};
		form.addEventListener( 'change', show );
		form.addEventListener( 'submit', ( e ) => e.preventDefault() );
		one( '[data-add]', s ).addEventListener( 'click', () => {
			list.push( now() );
			save();
			toast( E.t.added );
		} );
		show();
	} );

	all( '[data-sort]' ).forEach( ( s ) => s.addEventListener( 'change', () => s.form.submit() ) );

	/* My list. */
	const page = one( '[data-list]' );
	if ( ! page ) {
		return;
	}
	const at = ( q ) => one( q, page );
	const val = ( k ) => at( '#ve-' + k ).value.trim();
	let designs = {};
	let text = '';
	const make = ( tag, props, ...kids ) => {
		const e = Object.assign( document.createElement( tag ), props );
		e.append( ...kids );
		return e;
	};
	const draw = () => {
		const full = list.length > 0;
		at( '[data-empty]' ).hidden = full;
		at( '[data-full]' ).hidden = ! full;
		one( '.ph .sub' )?.toggleAttribute( 'hidden', ! full );
		at( '[data-msg]' ).hidden = true;
		at( '[data-rows]' ).replaceChildren( ...list.map( ( x, n ) => {
			const d = designs[ x.id ];
			const pic = make( 'div', { className: 'p', innerHTML: d.pic } );
			paint( one( 'svg', pic ), x );
			const del = make( 'button', { type: 'button', textContent: E.t.remove } );
			del.setAttribute( 'aria-label', E.t.remove + ' ' + d.n );
			del.addEventListener( 'click', () => {
				list.splice( n, 1 );
				save();
				draw();
			} );
			return make( 'article', { className: 'li' }, pic, make( 'div', {}, make( 'h3', {}, make( 'a', { href: d.url, textContent: d.n } ) ), make( 'p', { textContent: words( x ) } ) ), make( 'div', {}, make( 'b', { textContent: rs( price( d, x ) ) } ), make( 'br' ), del ) );
		} ) );
		const total = list.reduce( ( s, x ) => s + price( designs[ x.id ], x ), 0 );
		at( '[data-total]' ).textContent = rs( total );
		if ( at( '[data-advance]' ) ) {
			at( '[data-advance]' ).textContent = rs( total * E.advance / 100 );
		}
	};
	const first = new Date();
	first.setDate( first.getDate() + E.days );
	at( '#ve-date' ).min = [ first.getFullYear(), first.getMonth() + 1, first.getDate() ].map( ( n ) => String( n ).padStart( 2, '0' ) ).join( '-' );

	at( '[data-book]' ).addEventListener( 'submit', ( e ) => {
		e.preventDefault();
		const date = new Date( val( 'date' ) + 'T12:00' ).toLocaleDateString( 'en-IN', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' } );
		const total = list.reduce( ( s, x ) => s + price( designs[ x.id ], x ), 0 );
		text = [
			say( E.t.hello, val( 'name' ), val( 'phone' ) ),
			E.t.date + ': ' + [ date, val( 'time' ) ].filter( Boolean ).join( ', ' ),
			E.t.place + ': ' + val( 'place' ),
			'',
			...list.map( ( x, n ) => ( n + 1 ) + '. ' + designs[ x.id ].n + ': ' + words( x ) + ', ' + rs( price( designs[ x.id ], x ) ) ),
			'',
			E.t.total + ': ' + rs( total ),
			...( val( 'note' ) ? [ E.t.note + ': ' + val( 'note' ) ] : [] ),
			E.t.end,
		].join( '\n' );
		at( '[data-msg] pre' ).textContent = text;
		at( '[data-send]' ).href = E.wa + '?text=' + encodeURIComponent( text );
		at( '[data-msg]' ).hidden = false;
	} );
	at( '[data-copy]' ).addEventListener( 'click', () => {
		const no = () => toast( E.t.copy );
		if ( navigator.clipboard ) {
			navigator.clipboard.writeText( text ).then( () => toast( E.t.copied ), no );
		} else {
			no();
		}
	} );

	if ( ! list.length ) {
		draw();
		return;
	}
	const ids = [ ...new Set( list.map( ( x ) => x.id ) ) ].map( ( i ) => 'ids[]=' + encodeURIComponent( i ) ).join( '&' );
	fetch( E.api + ( E.api.includes( '?' ) ? '&' : '?' ) + ids ).then( ( r ) => ( r.ok ? r.json() : Promise.reject() ) ).then( ( got ) => {
		designs = Object.fromEntries( got.map( ( d ) => [ d.id, d ] ) );
		list = list.filter( ( x ) => designs[ x.id ] ); // A design that was taken down leaves the list.
		save();
		draw();
	} ).catch( () => {
		at( '[data-fail]' ).textContent = E.t.fail;
		at( '[data-fail]' ).hidden = false;
	} );
} )();
