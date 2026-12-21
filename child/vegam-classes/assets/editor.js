/* Shows the Vegam Classes blocks in the Site Editor. */
( ( blocks, el, be, comp, SSR ) => {
	window.vegamClassesBlocks.forEach( ( b ) => {
		blocks.registerBlockType( b.name, {
			apiVersion: 3,
			title: b.title,
			category: 'theme',
			icon: 'welcome-learn-more',
			attributes: b.attrs,
			supports: { html: false },
			edit: ( { attributes, setAttributes } ) => {
				const keys = Object.keys( b.attrs );
				return el.createElement(
					'div',
					be.useBlockProps(),
					keys.length > 0 && el.createElement( be.InspectorControls, null, el.createElement( comp.PanelBody, { title: b.title }, keys.map( ( k ) => el.createElement( comp.TextareaControl, { key: k, label: { title: 'Heading', text: 'Text', small: 'Small line above', course: 'Course shown first (its address)', courses: 'Courses to show (addresses, with commas)', points: 'Points, one per line', button: 'Button text' }[ k ], value: attributes[ k ], onChange: ( v ) => setAttributes( { [ k ]: v } ), __nextHasNoMarginBottom: true } ) ) ) ),
					b.follow ? el.createElement( comp.Placeholder, { icon: 'welcome-learn-more', label: b.title, instructions: 'This fills itself in on the live page.' } ) : el.createElement( comp.Disabled, null, el.createElement( SSR, { block: b.name, attributes } ) )
				);
			},
			save: () => null,
		} );
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender );
