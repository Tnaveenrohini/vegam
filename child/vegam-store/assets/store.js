/* Vegam Store: menu, shop name on the pictures, order form. No libraries. */
( () => {
	const all = ( q, r = document ) => [ ...r.querySelectorAll( q ) ];
	const one = ( q, r = document ) => r.querySelector( q );
	const press = ( list, on ) => list.forEach( ( b ) => b.setAttribute( 'aria-pressed', b === on ) );

	const burger = one( '.burger' );
	burger?.addEventListener( 'click', () => burger.setAttribute( 'aria-expanded', one( '.vo-top' ).classList.toggle( 'menu-open' ) ) );

	/* The name stays in this tab only. It is not sent anywhere. */
	const KEY = 'vegam-store-name';
	let name = '';
	try {
		name = sessionStorage.getItem( KEY ) || '';
	} catch {}
	const paint = () => all( '[data-nm]' ).forEach( ( e ) => {
		const unit = e.parentNode.clientWidth / e.dataset.w;
		if ( ! unit ) {
			return;
		}
		e.style.setProperty( '--u', unit + 'px' );
		e.textContent = name || e.dataset.own;
		e.style.transform = 'translateY(-50%)';
		const room = e.dataset.max * unit;
		if ( e.offsetWidth > room ) {
			e.style.transform = 'translateY(-50%) scale(' + room / e.offsetWidth + ')';
		}
	} );
	all( '[data-name]' ).forEach( ( i ) => {
		i.value = name;
		i.addEventListener( 'input', () => {
			name = i.value.trim();
			try {
				sessionStorage.setItem( KEY, name );
			} catch {}
			paint();
		} );
		i.addEventListener( 'keydown', ( e ) => e.key === 'Enter' && i.blur() );
	} );
	addEventListener( 'resize', paint );
	document.fonts?.ready.then( paint );
	document.fonts?.addEventListener?.( 'loadingdone', paint );

	/* Home: pick a business. */
	all( '[data-hero]' ).forEach( ( s ) => {
		const data = JSON.parse( s.dataset.hero );
		const buttons = all( '[data-k]', s );
		buttons.forEach( ( b ) => b.addEventListener( 'click', () => {
			const d = data[ b.dataset.k ];
			press( buttons, b );
			s.style.cssText = d.css;
			one( '.duo', s ).replaceChildren( one( '[data-duo="' + b.dataset.k + '"]', s ).content.cloneNode( true ) );
			one( '[data-get]', s ).href = d.url;
			one( '[data-get]', s ).textContent = d.get;
			one( '[data-demo]', s ).href = d.demo;
			one( '[data-demo]', s ).hidden = ! d.demo;
			paint();
		} ) );
	} );

	/* Template page: phone or computer. */
	all( '[data-item]' ).forEach( ( s ) => {
		const buttons = all( '[data-v]', s );
		buttons.forEach( ( b ) => b.addEventListener( 'click', () => {
			press( buttons, b );
			one( '[data-pv]', s ).replaceChildren( one( 'template[data-' + b.dataset.v + ']', s ).content.cloneNode( true ) );
			paint();
		} ) );
	} );

	/* Order page. */
	all( '[data-order]' ).forEach( ( s ) => {
		const data = JSON.parse( s.dataset.order );
		const form = one( 'form', s );
		const show = () => {
			const plan = form.elements.buy.value;
			const p = data.plans[ plan ];
			const id = form.elements.template?.value;
			const t = data.templates[ id ];
			const price = plan === 'one' && t ? t.price : p.price;
			all( '[data-ask]', s ).forEach( ( e ) => ( e.hidden = ! p.ask ) );
			all( '[data-tile]', s ).forEach( ( e ) => ( e.hidden = ! p.ask || e.dataset.tile !== id ) );
			one( '[data-bars]', s ).hidden = p.ask;
			all( '[data-price]', s ).forEach( ( e ) => ( e.textContent = price ) );
			one( '[data-plan]', s ).textContent = p.name;
			one( '[data-template]', s ).textContent = t ? t.name : '';
			one( '[data-pay]', s ).textContent = one( '[data-pay]', s ).dataset.pay.replace( '%s', () => price );
			paint();
		};
		form.addEventListener( 'change', show );
		addEventListener( 'pageshow', show );
		show();
	} );
	paint();
} )();
