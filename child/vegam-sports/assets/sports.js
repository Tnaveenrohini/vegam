/* Vegam Sports: menu, search, story viewer and share buttons. No libraries. */
( () => {
	const T = window.vegamSports || {};
	const top = document.querySelector( '.vs-top' );

	/* Menu and search buttons. */
	document.querySelectorAll( '[data-vs]' ).forEach( ( b ) => {
		b.addEventListener( 'click', () => {
			const on = top.classList.toggle( b.dataset.vs + '-open' );
			b.setAttribute( 'aria-expanded', on );
			if ( on && b.dataset.vs === 'find' ) {
				top.querySelector( 'input[type=search]' ).focus();
			}
		} );
	} );

	/* Small message at the bottom. */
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
		timer = setTimeout( () => ( box.hidden = true ), 2200 );
	};

	/* Share. */
	document.querySelectorAll( '[data-share]' ).forEach( ( s ) => {
		const h = document.querySelector( 'h1' );
		const u = encodeURIComponent( location.href.split( '#' )[ 0 ] );
		const t = encodeURIComponent( h ? h.textContent.trim() : document.title );
		const to = {
			wa: `https://wa.me/?text=${ t }%20${ u }`,
			tg: `https://t.me/share/url?url=${ u }&text=${ t }`,
			x: `https://twitter.com/intent/tweet?url=${ u }&text=${ t }`,
		};
		s.querySelectorAll( 'a[data-to]' ).forEach( ( a ) => {
			a.href = to[ a.dataset.to ];
			a.target = '_blank';
			a.rel = 'noopener';
		} );
		s.querySelector( '[data-to=copy]' ).addEventListener( 'click', () => {
			const no = () => toast( T.copy );
			if ( ! navigator.clipboard ) {
				no();
				return;
			}
			navigator.clipboard.writeText( location.href ).then( () => toast( T.copied ), no );
		} );
	} );

	/* Story strip arrows. */
	document.querySelectorAll( '[data-go]' ).forEach( ( b ) => {
		b.addEventListener( 'click', () => {
			const s = b.closest( '.car' ).querySelector( '.stories' );
			s.scrollBy( { left: b.dataset.go * s.clientWidth * 0.8, behavior: 'smooth' } );
		} );
	} );

	/* Full screen stories. */
	const src = document.getElementById( 'vs-stories' );
	if ( ! src ) {
		return;
	}
	const S = JSON.parse( src.textContent );
	const d = document.createElement( 'dialog' );
	d.className = 'vs-story';
	d.innerHTML = '<img alt=""><div class="bars"></div><button class="ic x" type="button">×</button><button class="t l" type="button"></button><button class="t r" type="button"></button><div class="cap"><p></p><a class="btn"></a></div>';
	document.body.append( d );
	const $ = ( q ) => d.querySelector( q );
	$( '.x' ).setAttribute( 'aria-label', T.close );
	$( '.l' ).setAttribute( 'aria-label', T.prev );
	$( '.r' ).setAttribute( 'aria-label', T.next );
	$( '.btn' ).textContent = T.read;
	let i = 0, n = 0;
	const show = () => {
		const s = S[ i ];
		$( 'img' ).src = s.img;
		$( '.bars' ).innerHTML = s.slides.map( ( _, k ) => `<i class="${ k <= n ? 'd' : '' }"></i>` ).join( '' );
		$( '.cap p' ).textContent = s.slides[ n ];
		$( '.btn' ).href = s.url;
		$( '.btn' ).hidden = n < s.slides.length - 1;
	};
	const step = ( by ) => {
		n += by;
		if ( n < 0 ) {
			i = ( i + S.length - 1 ) % S.length;
			n = 0;
		} else if ( n >= S[ i ].slides.length ) {
			i = ( i + 1 ) % S.length;
			n = 0;
		}
		show();
	};
	$( '.x' ).onclick = () => d.close();
	$( '.l' ).onclick = () => step( -1 );
	$( '.r' ).onclick = () => step( 1 );
	d.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'ArrowRight' ) {
			step( 1 );
		}
		if ( e.key === 'ArrowLeft' ) {
			step( -1 );
		}
	} );
	document.querySelectorAll( '.stories > li' ).forEach( ( li ) => {
		li.addEventListener( 'click', ( e ) => {
			const k = S.findIndex( ( s ) => li.classList.contains( 'post-' + s.id ) );
			if ( k < 0 || e.ctrlKey || e.metaKey ) {
				return;
			}
			e.preventDefault();
			i = k;
			n = 0;
			show();
			d.showModal();
		} );
	} );
} )();
