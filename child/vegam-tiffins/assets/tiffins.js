/* Vegam Tiffins: menu, food on the leaf, order, function calculator. No libraries. */
( () => {
	const E = window.vegamTiffins;
	const all = ( q, r = document ) => [ ...r.querySelectorAll( q ) ];
	const one = ( q, r = document ) => r.querySelector( q );
	const rs = ( n ) => '₹' + Math.round( n ).toLocaleString( 'en-IN' );
	const say = ( t, ...v ) => v.reduce( ( s, x, i ) => s.replace( '%' + ( i + 1 ) + '$s', () => x ).replace( '%s', () => x ), t ).replace( '%%', '%' );
	const make = ( tag, props, ...kids ) => {
		const e = Object.assign( document.createElement( tag ), props );
		e.append( ...kids );
		return e;
	};

	/* Header buttons. */
	const top = one( '.vf-top' );
	all( '[data-vf]' ).forEach( ( b ) => b.addEventListener( 'click', () => {
		const on = top.classList.toggle( b.dataset.vf + '-open' );
		b.setAttribute( 'aria-expanded', on );
		if ( on && b.dataset.vf === 'find' ) {
			one( '.vf-find input' ).focus();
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

	/* Time of day and day of the week, in the shop's time. Pages may be cached, so check here too. */
	const shop = new Date( Date.now() + E.zone * 60000 );
	const minute = shop.getUTCHours() * 60 + shop.getUTCMinutes();
	const slot = E.slots.findIndex( ( s ) => minute >= s[ 0 ] && minute < s[ 1 ] );
	all( '[data-slot]' ).forEach( ( e ) => ( e.hidden = +e.dataset.slot !== slot ) );
	all( '[data-day]' ).forEach( ( e ) => ( e.hidden = +e.dataset.day !== shop.getUTCDay() ) );
	const mark = ( q, key, now ) => all( q ).forEach( ( e ) => {
		const on = +e.dataset[ key ] === now;
		e.classList.toggle( 'now', on );
		one( '[data-now]', e ).hidden = ! on;
	} );
	mark( '[data-hour]', 'hour', slot );
	mark( '[data-mark]', 'mark', shop.getUTCDay() );

	/* The order is kept in this browser only: { id, q, ad: [ extras ] }. */
	const KEY = 'vegam-tiffins-order';
	let order = [];
	try {
		order = JSON.parse( localStorage.getItem( KEY ) ) || [];
	} catch {}
	order = Array.isArray( order ) ? order.filter( ( x ) => x && x.id && x.q > 0 ) : [];
	const same = ( a, b ) => a.id === b.id && ( a.ad || [] ).join() === ( b.ad || [] ).join();
	const plain = ( id ) => order.find( ( x ) => x.id === id && ! ( x.ad || [] ).length );
	const push = ( x ) => {
		const f = order.find( ( y ) => same( x, y ) );
		if ( f ) {
			f.q += x.q;
		} else {
			order.push( x );
		}
	};
	const stepper = ( q, label ) => {
		const b = ( d, t, l ) => {
			const e = make( 'button', { type: 'button', textContent: t } );
			e.dataset.step = d;
			e.setAttribute( 'aria-label', l + ( label ? ', ' + label : '' ) );
			return e;
		};
		return make( 'span', { className: 'qt' }, b( -1, '−', E.t.less ), make( 'span', { textContent: q } ), b( 1, '+', E.t.more ) );
	};
	const feet = () => all( '[data-foot]' ).forEach( ( f ) => {
		const x = plain( +f.dataset.foot );
		if ( x ) {
			f.replaceChildren( stepper( x.q, f.dataset.name ) );
		} else if ( ! one( '.add', f ) ) {
			const b = make( 'button', { type: 'button', className: 'add', textContent: E.t.add } );
			b.dataset.step = 1;
			b.setAttribute( 'aria-label', E.t.add + ' ' + f.dataset.name );
			f.replaceChildren( b );
		}
	} );
	let redraw = () => {};
	const save = () => {
		order = order.filter( ( x ) => x.q > 0 );
		try {
			localStorage.setItem( KEY, JSON.stringify( order ) );
		} catch {}
		all( '[data-count]' ).forEach( ( c ) => ( c.textContent = order.reduce( ( s, x ) => s + x.q, 0 ) ) );
		feet();
		redraw();
	};
	document.addEventListener( 'click', ( e ) => {
		const b = e.target.closest( '[data-foot] [data-step]' );
		if ( ! b ) {
			return;
		}
		const f = b.closest( '[data-foot]' );
		const x = plain( +f.dataset.foot );
		const d = +b.dataset.step;
		if ( x ) {
			x.q += d;
		} else {
			push( { id: +f.dataset.foot, q: 1, ad: [] } );
			toast( say( E.t.added, f.dataset.name ) );
		}
		save();
		( one( '[data-step="' + d + '"]', f ) || one( 'button', f ) )?.focus( { preventScroll: true } );
	} );

	/* Banana leaf. */
	all( '[data-leaf]' ).forEach( ( s ) => {
		const d = JSON.parse( s.dataset.leaf );
		const dish = Object.fromEntries( d.all.map( ( x ) => [ x.id, x ] ) );
		const on = new Map( d.on.map( ( id ) => [ id, 1 ] ) );
		const draw = ( fresh ) => {
			one( '.lf', s ).replaceChildren( ...[ ...on ].map( ( [ id, q ] ) => {
				const b = make( 'button', { type: 'button', className: id === fresh ? 'new' : '' }, one( '[data-food="' + id + '"]', s ).content.cloneNode( true ) );
				b.dataset.off = id;
				b.setAttribute( 'aria-label', say( E.t.take, dish[ id ].s ) );
				if ( q > 1 ) {
					b.append( make( 'b', { textContent: '× ' + q } ) );
				}
				return b;
			} ) );
			one( '[data-sum]', s ).textContent = rs( [ ...on ].reduce( ( t, [ id, q ] ) => t + dish[ id ].p * q, 0 ) );
		};
		s.addEventListener( 'click', ( e ) => {
			const b = e.target.closest( 'button' );
			if ( ! b ) {
				return;
			}
			if ( b.dataset.on ) {
				const id = +b.dataset.on;
				if ( ! on.has( id ) && on.size > 5 ) {
					toast( E.t.full );
					return;
				}
				on.set( id, ( on.get( id ) || 0 ) + 1 );
				draw( id );
			} else if ( b.dataset.off ) {
				const id = +b.dataset.off;
				if ( on.get( id ) > 1 ) {
					on.set( id, on.get( id ) - 1 );
				} else {
					on.delete( id );
				}
				draw();
			} else if ( 'take' in b.dataset ) {
				if ( ! on.size ) {
					toast( E.t.empty );
					return;
				}
				on.forEach( ( q, id ) => push( { id, q, ad: [] } ) );
				save();
				if ( E.order ) {
					location.href = E.order;
				} else {
					toast( E.t.put );
				}
			}
		} );
	} );

	/* Kinds on the menu page: no reload. */
	all( '[data-kind]' ).forEach( ( a ) => a.addEventListener( 'click', ( e ) => {
		if ( e.ctrlKey || e.metaKey || e.shiftKey ) {
			return;
		}
		e.preventDefault();
		all( '[data-kind]' ).forEach( ( x ) => ( x === a ? x.setAttribute( 'aria-current', 'true' ) : x.removeAttribute( 'aria-current' ) ) );
		all( '[data-group]' ).forEach( ( g ) => ( g.hidden = a.dataset.kind !== '0' && g.dataset.group !== a.dataset.kind ) );
		one( '.ph h1' ).textContent = a.dataset.kind === '0' ? document.querySelector( '[data-vf=menu]' ).getAttribute( 'aria-label' ) : a.textContent;
		history.replaceState( null, '', a.href );
		const y = one( '.ph' ).offsetTop + one( '.ph' ).offsetHeight - top.offsetHeight;
		if ( scrollY > y ) {
			scrollTo( 0, y );
		}
	} ) );

	/* One dish. */
	all( '[data-dish]' ).forEach( ( s ) => {
		const d = JSON.parse( s.dataset.dish );
		let q = 1;
		const extras = () => all( '[data-extras] :checked', s ).map( ( i ) => i.value );
		const show = () => {
			one( '[data-price]', s ).textContent = rs( ( d.p + extras().reduce( ( t, k ) => t + E.extras[ k ][ 1 ], 0 ) ) * q );
			one( '.qt span', s ).textContent = q;
		};
		all( '[data-q]', s ).forEach( ( b ) => b.addEventListener( 'click', () => {
			q = Math.max( 1, q + +b.dataset.q );
			show();
		} ) );
		s.addEventListener( 'change', show );
		one( '[data-put]', s ).addEventListener( 'click', () => {
			push( { id: d.id, q, ad: extras() } );
			save();
			toast( E.t.put );
		} );
		show();
	} );

	/* Function calculator. */
	all( '[data-party]' ).forEach( ( s ) => {
		const d = JSON.parse( s.dataset.party );
		const range = one( '[type=range]', s );
		const wa = one( '[data-wa]', s );
		const boxes = all( '[type=checkbox]', s );
		const show = () => {
			const n = +range.value;
			const ids = boxes.length ? boxes.filter( ( b ) => b.checked ).map( ( b ) => +b.value ) : d.on;
			const on = d.all.filter( ( x ) => ids.includes( x.id ) );
			const cut = E.off > 0 && n >= E.from;
			const plate = on.reduce( ( t, x ) => t + x.p, 0 ) * ( cut ? 1 - E.off / 100 : 1 );
			one( '[data-n]', s ).textContent = n;
			const cells = on.flatMap( ( x ) => [ make( 'span', { textContent: x.n } ), make( 'b', { textContent: say( E.t.plates, n ) } ) ] );
			one( '[data-sum] .res', s ).replaceChildren( ...cells, make( 'span', { textContent: cut ? say( E.t.off, E.off ) : E.t.plate } ), make( 'b', { textContent: rs( plate ) } ) );
			const total = one( '[data-sum] p', s );
			one( 'b', total ).textContent = rs( plate * n );
			total.lastChild.textContent = ' ' + say( E.t.people, n );
			if ( wa ) {
				wa.href = E.wa + '?text=' + encodeURIComponent( say( E.t.party, n, on.map( ( x ) => x.n ).join( '; ' ), rs( plate * n ) ) );
			}
		};
		range.addEventListener( 'input', show );
		boxes.forEach( ( b ) => b.addEventListener( 'change', () => {
			if ( ! boxes.some( ( x ) => x.checked ) ) {
				b.checked = true;
				toast( E.t.one );
				return;
			}
			show();
		} ) );
		show();
	} );

	save();

	/* My order. */
	const page = one( '[data-order]' );
	if ( ! page ) {
		return;
	}
	const at = ( q ) => one( q, page );
	const val = ( k ) => at( '#vf-' + k ).value.trim();
	let dishes = {};
	let text = '';
	const how = () => at( '[name=how]:checked' ).value;
	const extraNames = ( x ) => ( x.ad || [] ).map( ( k ) => E.extras[ k ]?.[ 0 ] ).filter( Boolean ).join( ', ' );
	const unit = ( x ) => dishes[ x.id ].p + ( x.ad || [] ).reduce( ( t, k ) => t + ( E.extras[ k ]?.[ 1 ] || 0 ), 0 );
	const food = () => order.reduce( ( t, x ) => t + unit( x ) * x.q, 0 );
	const fee = () => ( how() === 'delivery' ? E.fee : 0 );
	const sums = () => {
		at( '[data-food-sum]' ).textContent = rs( food() );
		at( '[data-total]' ).textContent = rs( food() + fee() );
		all( '[data-fee]', page ).forEach( ( e ) => ( e.hidden = ! fee() ) );
	};
	const fields = () => {
		all( '[data-for]', page ).forEach( ( l ) => {
			l.hidden = ! l.dataset.for.split( ' ' ).includes( how() );
			one( 'input,textarea', l ).required = ! l.hidden && 'must' in l.dataset;
		} );
		at( '[data-msg]' ).hidden = true;
	};
	const draw = () => {
		const full = order.length > 0;
		at( '[data-empty]' ).hidden = full;
		at( '[data-full]' ).hidden = ! full;
		at( '[data-msg]' ).hidden = true;
		one( '.ph .sub' )?.toggleAttribute( 'hidden', ! full );
		at( '[data-rows]' ).replaceChildren( ...order.map( ( x, n ) => {
			const d = dishes[ x.id ];
			const st = stepper( x.q, d.s );
			all( 'button', st ).forEach( ( b ) => b.addEventListener( 'click', () => {
				x.q += +b.dataset.step;
				save();
				all( '.ln', page )[ n ]?.querySelector( '[data-step="' + b.dataset.step + '"]' )?.focus( { preventScroll: true } );
			} ) );
			return make( 'article', { className: 'ln' }, make( 'div', { className: 'p', innerHTML: d.pic } ), make( 'div', {}, make( 'h3', {}, make( 'a', { href: d.url, textContent: d.n } ) ), make( 'p', { textContent: extraNames( x ) || d.te } ) ), make( 'div', {}, make( 'b', { textContent: rs( unit( x ) * x.q ) } ), make( 'br' ), st ) );
		} ) );
		sums();
	};
	const load = () => {
		const need = [ ...new Set( order.map( ( x ) => x.id ) ) ].filter( ( id ) => ! dishes[ id ] );
		if ( ! need.length ) {
			draw();
			return;
		}
		fetch( E.api + ( E.api.includes( '?' ) ? '&' : '?' ) + need.map( ( i ) => 'ids[]=' + encodeURIComponent( i ) ).join( '&' ) ).then( ( r ) => ( r.ok ? r.json() : Promise.reject() ) ).then( ( got ) => {
			got.forEach( ( d ) => ( dishes[ d.id ] = d ) );
			const kept = order.filter( ( x ) => dishes[ x.id ] ); // A dish that was taken off the menu leaves the order.
			if ( kept.length !== order.length ) {
				order = kept;
				save();
			} else {
				draw();
			}
		} ).catch( () => {
			at( '[data-fail]' ).textContent = E.t.fail;
			at( '[data-fail]' ).hidden = false;
		} );
	};
	redraw = load;
	fields();
	load();
	all( '[name=how]', page ).forEach( ( r ) => r.addEventListener( 'change', () => {
		fields();
		sums();
	} ) );
	at( '[data-send]' ).addEventListener( 'submit', ( e ) => {
		e.preventDefault();
		const h = how();
		text = [
			say( E.t.hello, val( 'name' ), val( 'phone' ) ),
			h === 'parcel' ? E.t.parcel : say( E.t[ h ], val( h === 'table' ? 'table' : 'address' ) ),
			...( h !== 'table' && val( 'time' ) ? [ E.t.time + ': ' + val( 'time' ) ] : [] ),
			'',
			...order.map( ( x ) => x.q + ' × ' + dishes[ x.id ].n + ( extraNames( x ) ? ' + ' + extraNames( x ) : '' ) + ': ' + rs( unit( x ) * x.q ) ),
			'',
			E.t.total + ': ' + rs( food() + fee() ),
			...( val( 'note' ) ? [ E.t.note + ': ' + val( 'note' ) ] : [] ),
		].join( '\n' );
		at( '[data-msg] pre' ).textContent = text;
		at( '[data-msg] [data-wa]' ).href = E.wa + '?text=' + encodeURIComponent( text );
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
} )();
