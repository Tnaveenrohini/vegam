/* Vegam Jobs: menu, answer sheet, saved jobs, age check. No libraries. */
( () => {
	const T = window.vegamJobs || {};
	const all = ( q, r = document ) => [ ...r.querySelectorAll( q ) ];
	const one = ( q, r = document ) => r.querySelector( q );
	const mem = ( k, d ) => {
		try {
			return JSON.parse( localStorage.getItem( k ) ) ?? d;
		} catch {
			return d;
		}
	};
	const put = ( k, v ) => {
		try {
			localStorage.setItem( k, JSON.stringify( v ) );
		} catch {}
	};
	// Works with pretty and plain permalinks.
	const ask = ( path, args ) => {
		const u = new URL( T.api + path );
		if ( u.searchParams.has( 'rest_route' ) ) {
			u.searchParams.set( 'rest_route', '/vegam-jobs/v1/' + path );
		}
		Object.entries( args ).forEach( ( [ k, v ] ) => u.searchParams.set( k, v ) );
		return fetch( u ).then( ( r ) => ( r.ok ? r.json() : Promise.reject( r.status ) ) );
	};

	/* Header buttons. */
	const top = one( '.vj-top' );
	all( '[data-vj]' ).forEach( ( b ) => b.addEventListener( 'click', () => {
		const on = top.classList.toggle( b.dataset.vj + '-open' );
		b.setAttribute( 'aria-expanded', on );
		if ( on && b.dataset.vj === 'find' ) {
			one( 'input', one( '.vj-find' ) ).focus();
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

	/* Saved jobs. */
	let saved = mem( 'vj-saved', [] );
	const paint = () => {
		all( '[data-save]' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', saved.includes( +b.dataset.save ) ) );
		all( '.vj-cnt' ).forEach( ( c ) => {
			c.textContent = saved.length;
			c.hidden = ! saved.length;
		} );
	};
	const list = one( '[data-saved]' );
	const none = list ? list.innerHTML : '';
	const fill = () => {
		if ( ! list ) {
			return;
		}
		if ( ! saved.length ) {
			list.innerHTML = none;
			return;
		}
		ask( 'rows', { ids: saved.join() } ).then( ( d ) => {
			list.innerHTML = d.html || none;
			paint();
		} ).catch( () => {} );
	};

	document.addEventListener( 'click', ( e ) => {
		const b = e.target.closest( '[data-save],[data-soon],[data-copy]' );
		if ( ! b ) {
			return;
		}
		if ( b.dataset.save ) {
			const id = +b.dataset.save;
			const on = ! saved.includes( id );
			saved = on ? [ ...saved, id ] : saved.filter( ( x ) => x !== id );
			put( 'vj-saved', saved );
			paint();
			fill();
			toast( on ? T.saved : T.removed );
		} else if ( 'soon' in b.dataset ) {
			toast( T.soon );
		} else {
			const no = () => toast( T.copy );
			if ( navigator.clipboard ) {
				navigator.clipboard.writeText( location.href ).then( () => toast( T.copied ), no );
			} else {
				no();
			}
		}
	} );

	/* Answer sheet. */
	const sheet = one( '#omr' );
	if ( sheet ) {
		const found = one( '#found' );
		let turn = 0;
		const mark = () => {
			const f = Object.fromEntries( new FormData( sheet ) );
			const mine = ++turn;
			put( 'vj-filter', f );
			ask( 'match', f ).then( ( d ) => {
				if ( mine === turn ) {
					found.innerHTML = d.html;
					one( '#mc' ).textContent = d.count;
					paint();
				}
			} ).catch( () => {} );
		};
		sheet.addEventListener( 'change', mark );
		sheet.addEventListener( 'submit', ( e ) => {
			e.preventDefault();
			found.scrollIntoView( { behavior: matchMedia( '(prefers-reduced-motion:reduce)' ).matches ? 'auto' : 'smooth' } );
		} );
		if ( ! location.search.includes( 'study=' ) ) {
			let changed = false;
			Object.entries( mem( 'vj-filter', {} ) ).forEach( ( [ n, v ] ) => {
				const i = all( 'input', sheet ).find( ( x ) => x.name === n && x.value === v );
				if ( i && ! i.checked ) {
					i.checked = true;
					changed = true;
				}
			} );
			if ( changed ) {
				mark();
			}
		}
	}

	/* Age check. */
	all( '.age' ).forEach( ( a ) => {
		const dob = one( 'input', a ), cat = one( 'select', a ), out = one( 'p', a );
		const say = ( s, ...v ) => v.reduce( ( t, x, i ) => t.replace( '%' + ( i + 1 ) + '$s', x ).replace( '%s', x ), s );
		const run = () => {
			if ( ! dob.value ) {
				out.textContent = T.dob;
				return;
			}
			const [ y, m, d ] = dob.value.split( '-' ).map( Number );
			const [ Y, M, D ] = a.dataset.end.split( '-' ).map( Number );
			const months = ( Y - y ) * 12 + M - m - ( D < d ? 1 : 0 );
			const max = +a.dataset.hi + +cat.value;
			if ( months < 0 ) {
				out.textContent = T.check;
				return;
			}
			const b = document.createElement( 'span' );
			const over = months > max * 12 || ( months === max * 12 && D !== d );
			const [ pre, bold, post ] = say( T.age, a.dataset.on, Math.floor( months / 12 ), months % 12 ).split( /[[\]]/ );
			const strong = document.createElement( 'b' );
			strong.textContent = bold || '';
			out.replaceChildren( pre, strong, ( post || '' ) + ' ' );
			if ( months < a.dataset.lo * 12 ) {
				out.append( say( T.min, a.dataset.lo ) );
			} else if ( over ) {
				out.append( say( T.max, max ) );
			} else {
				b.className = 'mark';
				b.textContent = T.fits;
				out.append( b, ' ' + say( T.limit, max ) );
			}
		};
		a.addEventListener( 'change', run );
		one( 'form', a ).addEventListener( 'submit', ( e ) => e.preventDefault() );
		run();
	} );

	paint();
	fill();
} )();
