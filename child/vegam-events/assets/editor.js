/* Shows the Vegam Events blocks in the Site Editor. */
( ( blocks, el, be, comp, SSR ) => {
	window.vegamEventsBlocks.forEach( ( b ) => {
		blocks.registerBlockType( b.name, {
			apiVersion: 3,
			title: b.title,
			category: 'theme',
			icon: 'palmtree',
			attributes: b.attrs,
			supports: { html: false },
			edit: ( { attributes, setAttributes } ) => {
				const keys = Object.keys( b.attrs );
				return el.createElement(
					'div',
					be.useBlockProps(),
					keys.length > 0 && el.createElement( be.InspectorControls, null, el.createElement( comp.PanelBody, { title: b.title }, keys.map( ( k ) => el.createElement( comp.TextareaControl, { key: k, label: { title: 'Heading', text: 'Text', small: 'Small line above', design: 'Design address (slug)', designs: 'Designs to show (slugs, with commas)', function: 'Function (slug)', label: 'Link text', soft: 'Cream background (type yes)', number: 'How many', more: 'More questions: question | answer, one per line', step1: 'Step 1: name | text', step2: 'Step 2: name | text', step3: 'Step 3: name | text' }[ k ], value: attributes[ k ], onChange: ( v ) => setAttributes( { [ k ]: v } ), __nextHasNoMarginBottom: true } ) ) ) ),
					b.follow ? el.createElement( comp.Placeholder, { icon: 'palmtree', label: b.title, instructions: 'This fills itself in on the live page.' } ) : el.createElement( comp.Disabled, null, el.createElement( SSR, { block: b.name, attributes } ) )
				);
			},
			save: () => null,
		} );
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender );
