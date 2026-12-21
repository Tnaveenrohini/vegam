/* Vegam Pro: editor side of the UPI Pay and Open now blocks (no build step). */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var ServerSideRender = wp.serverSideRender;

	wp.blocks.registerBlockType( 'vegam-pro/upi-pay', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'UPI payment', 'vegam-pro' ) },
						el( TextControl, { label: __( 'Heading', 'vegam-pro' ), value: a.heading, onChange: function ( v ) { set( { heading: v } ); } } ),
						el( TextControl, { label: __( 'Amount in rupees (optional)', 'vegam-pro' ), value: a.amount, onChange: function ( v ) { set( { amount: v } ); } } ),
						el( TextControl, { label: __( 'Payment note (optional)', 'vegam-pro' ), value: a.note, onChange: function ( v ) { set( { note: v } ); } } ),
						el( 'p', null, __( 'The UPI ID comes from Vegam Pro settings.', 'vegam-pro' ) )
					)
				),
				el( ServerSideRender, { block: 'vegam-pro/upi-pay', attributes: a } ),
				el( 'p', { className: 'vp-editor-note' }, __( 'The QR code appears on the live page.', 'vegam-pro' ) )
			);
		},
		save: function () {
			return null;
		},
	} );

	wp.blocks.registerBlockType( 'vegam-pro/open-status', {
		edit: function () {
			return el(
				'div',
				useBlockProps(),
				el( ServerSideRender, { block: 'vegam-pro/open-status' } ),
				el( 'p', { className: 'vp-editor-note' }, __( 'Set your hours in Vegam Pro settings.', 'vegam-pro' ) )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
