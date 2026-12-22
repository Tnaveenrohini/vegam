/* Speed check: loads the page in a hidden phone sized frame, reads the browser's own list of files, and adds it up. */
( () => {
	const $ = ( s ) => document.querySelector( s );
	const out = $( '#vg-r' );
	const go = $( '#vg-go' );
	const page = $( '#vg-p' );
	const kb = ( n ) => ( n >= 1048576 ? ( n / 1048576 ).toFixed( 1 ) + ' MB' : Math.round( n / 1024 ) + ' KB' );
	const wait = ( ms ) => new Promise( ( r ) => setTimeout( r, ms ) );
	const card = ( mark, title, text, list = [], big = '' ) => {
		const d = document.createElement( 'div' );
		d.className = mark;
		const add = ( tag, t, c ) => {
			const e = d.appendChild( document.createElement( tag ) );
			e.textContent = t;
			if ( c ) {
				e.className = c;
			}
			return e;
		};
		add( 'h3', title );
		if ( big ) {
			add( 'p', big, 'big' );
		}
		add( 'p', text );
		if ( list.length ) {
			const u = add( 'ul', '' );
			list.forEach( ( l ) => ( u.appendChild( document.createElement( 'li' ) ).textContent = l ) );
		}
		out.append( d );
	};
	const grade = ( n, good, ok ) => ( n <= good ? 'good' : n <= ok ? 'ok' : 'bad' );

	const link = () => ( $( '#vg-psi' ).href = 'https://pagespeed.web.dev/analysis?form_factor=mobile&url=' + encodeURIComponent( page.value ) );
	page.addEventListener( 'change', link );
	link();

	/* As a visitor: no login cookie, nothing from the browser's own store. */
	const visit = async ( url ) => {
		const t = performance.now();
		const r = await fetch( url, { credentials: 'omit', cache: 'no-store' } );
		return [ performance.now() - t, r, await r.text() ];
	};

	const files = async ( url ) => {
		const f = document.createElement( 'iframe' );
		f.style.cssText = 'position:fixed;left:-9999px;top:0;width:390px;height:800px;border:0';
		f.tabIndex = -1;
		f.setAttribute( 'aria-hidden', 'true' );
		const done = new Promise( ( r ) => ( f.onload = r ) );
		f.src = url;
		document.body.append( f );
		await Promise.race( [ done, wait( 30000 ) ] );
		await wait( 1500 );
		const list = f.contentWindow.performance.getEntriesByType( 'resource' ).map( ( e ) => ( { url: e.name, size: e.encodedBodySize || e.transferSize || 0 } ) );
		f.remove();
		return list;
	};

	go.addEventListener( 'click', async () => {
		go.disabled = true;
		out.textContent = 'Checking. This takes about 10 seconds.';
		try {
			const url = page.value;
			const tries = [];
			for ( let i = 0; i < 3; i++ ) {
				tries.push( await visit( url ) );
			}
			const [ , res, html ] = tries[ 0 ];
			const server = tries.map( ( t ) => t[ 0 ] ).sort( ( a, b ) => a - b )[ 1 ];
			const seen = new Set();
			/* The owner is logged in, so leave out the admin bar's files. */
			const list = ( await files( url ) ).filter( ( f ) => ! seen.has( f.url ) && seen.add( f.url ) && ! /admin-bar|dashicons|gravatar\.com|\/hoverintent/.test( f.url ) );
			const zip = res.headers.get( 'content-encoding' );
			let htmlSize = new Blob( [ html ] ).size;
			if ( zip && window.CompressionStream ) {
				htmlSize = ( await new Response( new Blob( [ html ] ).stream().pipeThrough( new CompressionStream( 'gzip' ) ) ).arrayBuffer() ).byteLength;
			}
			const total = list.reduce( ( n, f ) => n + f.size, htmlSize );
			const name = ( u ) => decodeURIComponent( u.split( '?' )[ 0 ].split( '/' ).pop() ) || u;
			const secs = server / 1000 + 0.6 + ( total * 8 ) / 1.6e6;
			out.textContent = '';

			card( grade( secs, 4, 8 ), 'On a slow 4G phone', 'About this long until every picture and file has come. This is worked out from the page size, not a stopwatch time. Text shows earlier.', [], secs.toFixed( 1 ) + ' seconds' );
			card( grade( total, 819200, 1638400 ), 'Page size: ' + kb( total ), total <= 819200 ? 'Light. Good for slow networks and small data packs.' : 'Try to stay under 800 KB. Pictures and plugins are the usual reason.', [ ...list ].sort( ( a, b ) => b.size - a.size ).slice( 0, 5 ).filter( ( f ) => f.size > 20480 ).map( ( f ) => name( f.url ) + ', ' + kb( f.size ) ) );
			card( grade( server, 600, 1200 ), 'Your hosting answers in ' + ( server / 1000 ).toFixed( 2 ) + ' seconds', server <= 600 ? 'Fast.' : 'Under 0.6 is good. A page cache plugin helps the most. If it stays slow, ask your hosting company.' );
			const pics = list.filter( ( f ) => /\.(jpe?g|png|webp|gif|avif)(\?|$)/i.test( f.url ) && f.size > 204800 );
			card( pics.length ? 'bad' : 'good', pics.length ? 'Heavy pictures: ' + pics.length : 'Pictures are fine', pics.length ? 'These are over 200 KB each. Upload them again with “Make new photos smaller” on in Vegam settings.' : 'None is over 200 KB.', pics.map( ( f ) => name( f.url ) + ', ' + kb( f.size ) ) );
			const plug = {};
			list.forEach( ( f ) => {
				const m = f.url.match( /\/plugins\/([^/]+)\// );
				if ( m ) {
					plug[ m[ 1 ] ] = ( plug[ m[ 1 ] ] || 0 ) + f.size;
				}
			} );
			const heavy = Object.entries( plug ).sort( ( a, b ) => b[ 1 ] - a[ 1 ] );
			const sum = heavy.reduce( ( n, p ) => n + p[ 1 ], 0 );
			card( grade( sum, 102400, 307200 ), heavy.length ? 'Plugins add ' + kb( sum ) : 'Plugins add nothing to this page', heavy.length ? 'Turn off the ones you do not use.' : 'Good.', heavy.map( ( p ) => p[ 0 ] + ', ' + kb( p[ 1 ] ) ) );
			const away = [ ...new Set( list.map( ( f ) => new URL( f.url ).host ).filter( ( h ) => h && h !== location.host ) ) ];
			card( away.length > 3 ? 'bad' : away.length ? 'ok' : 'good', away.length ? 'Files from other sites: ' + away.length : 'No files from other sites', away.length ? 'Ads, maps, videos and chat boxes come from these. Each one adds a wait. Their size may not be counted here.' : 'Good.', away );
			card( zip ? 'good' : 'bad', zip ? 'Compression is on' : 'Compression is off', zip ? 'Pages are packed small before they are sent.' : 'Ask your hosting company to turn on “gzip” or “Brotli”. Pages become much smaller. It is free.' );
			card( location.protocol === 'https:' ? 'good' : 'bad', location.protocol === 'https:' ? 'HTTPS is on' : 'HTTPS is off', location.protocol === 'https:' ? 'Safe, and faster on new phones.' : 'Browsers show “Not secure”. Ask your hosting company for a free SSL certificate.' );
		} catch ( e ) {
			out.textContent = '';
			card( 'bad', 'The check could not finish', 'Reload this page and try again. If it fails again, a security plugin may be blocking it. (' + e.message + ')' );
		}
		go.disabled = false;
	} );
} )();
