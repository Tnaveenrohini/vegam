/* Vegam Classes: menu, timetable, practice tests, admission message. No libraries. */
( () => {
	const E = window.vegamClasses;
	const all = ( q, r = document ) => [ ...r.querySelectorAll( q ) ];
	const one = ( q, r = document ) => r.querySelector( q );
	const rs = ( n ) => '₹' + Math.round( n ).toLocaleString( 'en-IN' );
	const say = ( t, ...v ) => v.reduce( ( s, x, i ) => s.replace( '%' + ( i + 1 ) + '$s', () => x ).replace( '%s', () => x ), t );
	const make = ( tag, props, ...kids ) => {
		const e = document.createElement( tag );
		Object.entries( props || {} ).forEach( ( [ k, v ] ) => ( k === 'css' ? Object.entries( v ).forEach( ( [ a, b ] ) => e.style.setProperty( a, b ) ) : ( e[ k ] = v ) ) );
		e.append( ...kids );
		return e;
	};

	/* Header buttons. */
	const top = one( '.vc-top' );
	all( '[data-vc]' ).forEach( ( b ) => b.addEventListener( 'click', () => {
		const on = top.classList.toggle( b.dataset.vc + '-open' );
		b.setAttribute( 'aria-expanded', on );
		if ( on && b.dataset.vc === 'find' ) {
			one( '.vc-find input' ).focus();
		}
	} ) );

	/* Small message. */
	let timer;
	const box = make( 'div', { className: 'toast', hidden: true } );
	box.setAttribute( 'role', 'status' );
	document.body.append( box );
	const toast = ( m ) => {
		box.textContent = m;
		box.hidden = false;
		clearTimeout( timer );
		timer = setTimeout( () => ( box.hidden = true ), 2400 );
	};

	/* Week as coloured blocks, and as a table. */
	const grid = ( root, week, batch ) => {
		const times = E.batches[ batch ][ 1 ];
		const kids = E.days.map( ( d ) => make( 'div', { className: 'd' }, d[ 1 ], make( 'small', { textContent: d[ 0 ] } ) ) );
		week[ 0 ].forEach( ( _, p ) => week.forEach( ( day, d ) => {
			const k = day[ p ];
			const s = E.subjects[ k ];
			kids.push( s ? make( 'div', { className: 'c', css: { '--k': k === 'test' ? '#fff' : s[ 3 ], '--i': p * 6 + d } }, one( '[data-icon="' + k + '"]', root ).content.cloneNode( true ), make( 'span', {}, s[ 1 ], make( 'small', { textContent: times[ p ][ 0 ] } ) ) ) : make( 'div' ) );
		} ) );
		one( '[data-grid]', root ).replaceChildren( ...kids );
	};
	const table = ( root, week, batch ) => {
		const times = E.batches[ batch ][ 1 ];
		const body = week[ 0 ].map( ( _, p ) => make( 'tr', {}, make( 'th', { css: { 'white-space': 'nowrap' }, textContent: times[ p ][ 1 ] ? say( E.t.span, ...times[ p ] ) : times[ p ][ 0 ] } ), ...week.map( ( day ) => {
			const s = E.subjects[ day[ p ] ];
			return make( 'td', { css: s ? { '--k': s[ 3 ] } : { background: 'none' }, textContent: s ? s[ 0 ] : '' } );
		} ) ) );
		one( 'tbody', root ).replaceChildren( ...body );
	};
	const link = ( c, b ) => {
		const u = new URL( E.join );
		u.searchParams.set( 'course', c );
		u.searchParams.set( 'batch', b );
		return u.href;
	};
	all( '[data-pick]' ).forEach( ( root ) => {
		const data = JSON.parse( root.dataset.pick );
		const form = one( 'form', root );
		form.addEventListener( 'submit', ( e ) => e.preventDefault() );
		const show = () => {
			const f = new FormData( form );
			const c = f.get( 'c' );
			const b = f.get( 'b' );
			const d = data[ c ];
			if ( one( '[data-grid]', root ) ) {
				grid( root, d.week[ b ], b );
				one( '[data-fee]', root ).textContent = rs( d.fee );
				one( '[data-terms]', root ).textContent = d.terms;
			} else {
				table( root, d.week[ b ], b );
			}
			if ( E.join ) {
				one( '[data-join]', root ).href = link( c, b );
			}
		};
		form.addEventListener( 'change', show );
		// A browser may bring back an earlier choice after "Back".
		if ( one( '[name=c]:checked', form ).defaultChecked !== true || one( '[name=b]:checked', form ).defaultChecked !== true ) {
			show();
		}
	} );

	/* Answers: right, wrong and why. */
	const mark = ( root, right, why, pick ) => {
		all( '.an button', root ).forEach( ( b, i ) => {
			b.disabled = true;
			b.className = i === right ? 'ok' : i === pick ? 'no' : '';
		} );
		const p = make( 'p', { className: 'why' }, make( 'b', { textContent: pick === right ? E.t.right : E.t.wrong } ), ' ' + why );
		p.setAttribute( 'role', 'status' );
		root.append( p );
	};
	all( '[data-one]' ).forEach( ( root ) => {
		const [ right, why ] = JSON.parse( root.dataset.one );
		root.addEventListener( 'click', ( e ) => {
			const b = e.target.closest( '[data-a]' );
			if ( b && ! b.disabled ) {
				mark( root, right, why, +b.dataset.a );
			}
		} );
	} );
	all( '[data-quiz]' ).forEach( ( root ) => {
		const q = JSON.parse( root.dataset.quiz );
		let at = 0;
		let got = [];
		const bar = () => {
			const b = make( 'div', { className: 'pb' }, ...q.map( ( x, i ) => make( 'i', { className: got[ i ] === undefined ? ( i === at ? 'n' : '' ) : got[ i ] === x[ 2 ] ? 'a' : 'b' } ) ) );
			b.setAttribute( 'aria-hidden', 'true' );
			return b;
		};
		const draw = () => {
			if ( at >= q.length ) {
				const n = got.filter( ( a, i ) => a === q[ i ][ 2 ] ).length;
				const again = make( 'button', { className: 'btn', type: 'button', textContent: E.t.again } );
				again.addEventListener( 'click', () => {
					at = 0;
					got = [];
					draw();
				} );
				root.replaceChildren( bar(), make( 'h2', { textContent: say( E.t.score, n, q.length ) } ), make( 'p', { css: { 'font-size': '19px', margin: '8px 0 20px', 'max-width': '56ch' }, textContent: n === q.length ? E.t.all : n > q.length / 2 ? E.t.good : E.t.low } ), make( 'div', { className: 'act' }, again, make( 'a', { className: 'btn o', href: root.dataset.more, textContent: E.t.other } ) ) );
				return;
			}
			const x = q[ at ];
			const side = make( 'div', {}, make( 'div', { className: 'an' }, ...x[ 1 ].map( ( o, i ) => {
				const b = make( 'button', { type: 'button' }, make( 'i', { textContent: String.fromCharCode( 65 + i ) } ), make( 'span', { textContent: o } ) );
				b.dataset.a = i;
				return b;
			} ) ) );
			root.replaceChildren( bar(), make( 'div', { className: 'qz' }, make( 'p', { className: 'q' }, make( 'span', { css: { 'font-size': '16px', 'font-weight': '400', display: 'block', color: 'var(--mute)', 'margin-bottom': '6px' }, textContent: say( E.t.count, at + 1, q.length ) } ), x[ 0 ] ), side ) );
		};
		root.addEventListener( 'click', ( e ) => {
			const b = e.target.closest( '[data-a]' );
			if ( ! b || b.disabled ) {
				return;
			}
			const side = b.closest( '.an' ).parentNode;
			got[ at ] = +b.dataset.a;
			mark( side, q[ at ][ 2 ], q[ at ][ 3 ], got[ at ] );
			one( '.pb', root ).replaceWith( bar() );
			const next = make( 'button', { className: 'btn', type: 'button', textContent: at === q.length - 1 ? E.t.marks : E.t.next } );
			next.addEventListener( 'click', () => {
				at++;
				draw();
			} );
			side.append( make( 'p', { css: { 'margin-top': '16px' } }, next ) );
			next.focus( { preventScroll: true } );
		} );
	} );

	/* Admission form. */
	all( '[data-admit]' ).forEach( ( root ) => {
		const data = JSON.parse( root.dataset.admit );
		const form = one( 'form', root );
		const val = ( k ) => one( '#vc-' + k ).value.trim();
		const ask = new URLSearchParams( location.search );
		if ( data[ ask.get( 'course' ) ] ) {
			form.elements.c.value = ask.get( 'course' );
		}
		all( '[name=b]', form ).forEach( ( r ) => ( r.checked = r.checked || r.value === ask.get( 'batch' ) ) );
		const now = () => ( { d: data[ form.elements.c.value ], b: one( '[name=b]:checked', form ).value } );
		const show = () => {
			const { d, b } = now();
			const t = E.batches[ b ][ 1 ];
			const put = ( k, v ) => ( one( '[data-' + k + ']', root ).textContent = v );
			put( 'fee', rs( d.fee ) );
			put( 'name', [ d.n, d.months ].filter( Boolean ).join( ', ' ) );
			put( 'start', d.start || E.t.ask );
			put( 'time', say( E.t.span, t[ 0 ][ 0 ], t[ d.week[ b ][ 0 ].length - 1 ][ 1 ] ) + ( b === 'morning' ? ' AM' : ' PM' ) );
			put( 'seats', d.seats || E.t.ask );
			one( '[data-msg]', root ).hidden = true;
		};
		form.addEventListener( 'change', ( e ) => {
			if ( [ 'c', 'b' ].includes( e.target.name ) ) {
				show();
			}
		} );
		show();
		let text = '';
		form.addEventListener( 'submit', ( e ) => {
			e.preventDefault();
			const { d, b } = now();
			text = [
				say( E.t.want, d.n, E.batches[ b ][ 0 ].toLowerCase() ),
				E.t.student + ': ' + val( 'name' ),
				E.t.parent + ': ' + val( 'phone' ),
				...( val( 'school' ) ? [ E.t.school + ': ' + val( 'school' ) ] : [] ),
				...( val( 'hard' ) ? [ E.t.hard + ': ' + val( 'hard' ) ] : [] ),
				...( one( '#vc-try' ).checked ? [ E.t.try ] : [] ),
				d.start ? say( E.t.endDate, rs( d.fee ), d.start ) : say( E.t.end, rs( d.fee ) ),
			].join( '\n' );
			const m = one( '[data-msg]', root );
			one( 'pre', m ).textContent = text;
			one( '[data-send]', m ).href = E.wa + '?text=' + encodeURIComponent( text );
			m.hidden = false;
			m.scrollIntoView( { block: 'nearest' } );
		} );
		one( '[data-copy]', root ).addEventListener( 'click', () => {
			const no = () => toast( E.t.copy );
			if ( navigator.clipboard ) {
				navigator.clipboard.writeText( text ).then( () => toast( E.t.copied ), no );
			} else {
				no();
			}
		} );
	} );
} )();
