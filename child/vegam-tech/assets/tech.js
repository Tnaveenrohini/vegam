/* Vegam Tech: menu, top reviews, compare tool, budget list. No libraries. */
( () => {
	const T = window.vegamTech || {};
	const all = ( q, r = document ) => [ ...r.querySelectorAll( q ) ];
	const one = ( q, r = document ) => r.querySelector( q );

	/* Header buttons. */
	const top = one( '.vt-top' );
	all( '[data-vt]' ).forEach( ( b ) => b.addEventListener( 'click', () => {
		const on = top.classList.toggle( b.dataset.vt + '-open' );
		b.setAttribute( 'aria-expanded', on );
		if ( on && b.dataset.vt === 'find' ) {
			one( '.vt-find input' ).focus();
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

	/* Compare: the choice is remembered in this browser. */
	const read = () => {
		try {
			return JSON.parse( localStorage.getItem( 'vt-cmp' ) );
		} catch {
			return null;
		}
	};
	all( '[data-cmp]' ).forEach( ( f ) => {
		let turn = 0;
		const now = () => all( 'select', f ).map( ( s ) => s.value );
		const load = ( [ a, b ], focus ) => {
			const mine = ++turn;
			const u = new URL( T.api );
			u.searchParams.set( 'a', a );
			u.searchParams.set( 'b', b );
			if ( f.dataset.cmp === 'full' ) {
				u.searchParams.set( 'full', 1 );
			}
			fetch( u ).then( ( r ) => ( r.ok ? r.json() : Promise.reject() ) ).then( ( d ) => {
				if ( mine === turn && d.html ) {
					f.innerHTML = d.html;
					if ( focus ) {
						one( `[name=${ focus }]`, f ).focus();
					}
				}
			} ).catch( () => {} );
		};
		let last = now();
		f.addEventListener( 'submit', ( e ) => e.preventDefault() );
		f.addEventListener( 'change', ( e ) => {
			const v = now();
			// Picking the phone on the other side swaps the two.
			if ( v[ 0 ] === v[ 1 ] ) {
				v[ e.target.name === 'a' ? 1 : 0 ] = last[ e.target.name === 'a' ? 0 : 1 ];
			}
			last = v;
			try {
				localStorage.setItem( 'vt-cmp', JSON.stringify( v ) );
			} catch {}
			load( v, e.target.name );
		} );
		const old = read();
		const ids = all( 'select:first-of-type option', f ).map( ( o ) => o.value );
		if ( Array.isArray( old ) && ! /[?&]a=/.test( location.search ) && old.every( ( x ) => ids.includes( x ) ) && old.join() !== last.join() ) {
			last = old;
			load( old );
		}
	} );

	document.addEventListener( 'click', ( e ) => {
		const b = e.target.closest( '[data-hero],[data-bud],[data-soon],[data-copy]' );
		if ( ! b ) {
			return;
		}
		if ( b.dataset.hero ) {
			const list = all( '.hero', b.closest( '[data-heroes]' ) );
			const x = b.closest( '.pk' ).scrollLeft;
			list.forEach( ( h, i ) => ( h.hidden = i !== +b.dataset.hero ) );
			const now = list[ +b.dataset.hero ];
			one( '.pk', now ).scrollLeft = x;
			one( '[aria-pressed=true]', now ).focus( { preventScroll: true } );
		} else if ( b.dataset.bud ) {
			const w = b.closest( '[data-budget]' ), max = +b.dataset.bud || Infinity;
			all( '[data-bud]', w ).forEach( ( x ) => x.setAttribute( 'aria-pressed', x === b ) );
			let n = 0;
			all( '[data-price]', w ).forEach( ( r ) => {
				r.hidden = +r.dataset.price > max;
				n += ! r.hidden;
			} );
			one( '[data-none]', w ).hidden = n > 0;
		} else if ( 'soon' in b.dataset ) {
			toast( T.soon );
		} else if ( navigator.clipboard ) {
			navigator.clipboard.writeText( location.href ).then( () => toast( T.copied ), () => toast( T.copy ) );
		} else {
			toast( T.copy );
		}
	} );
} )();
