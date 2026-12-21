/* Shows the Vegam Tiffins blocks in the Site Editor. */
( ( blocks, el, be, comp, SSR ) => {
	window.vegamTiffinsBlocks.forEach( ( b ) => {
		blocks.registerBlockType( b.name, {
			apiVersion: 3,
			title: b.title,
			category: 'theme',
			icon: 'food',
			attributes: b.attrs,
			supports: { html: false },
			edit: ( { attributes, setAttributes } ) => {
				const keys = Object.keys( b.attrs );
				return el.createElement(
					'div',
					be.useBlockProps(),
					keys.length > 0 && el.createElement( be.InspectorControls, null, el.createElement( comp.PanelBody, { title: b.title }, keys.map( ( k ) => el.createElement( comp.TextareaControl, { key: k, label: { title: 'Heading', text: 'Text', small: 'Small line above', dishes: 'Dishes to show (dish addresses, with commas)', start: 'Dishes on the leaf at first', closed: 'Heading when closed', skip: 'Dishes to leave out', full: 'Full page tool (type yes)' }[ k ], value: attributes[ k ], onChange: ( v ) => setAttributes( { [ k ]: v } ), __nextHasNoMarginBottom: true } ) ) ) ),
					b.follow ? el.createElement( comp.Placeholder, { icon: 'food', label: b.title, instructions: 'This fills itself in on the live page.' } ) : el.createElement( comp.Disabled, null, el.createElement( SSR, { block: b.name, attributes } ) )
				);
			},
			save: () => null,
		} );
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender );
