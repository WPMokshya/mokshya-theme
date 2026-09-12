( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;

	var InspectorControls = blockEditor.InspectorControls;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;
	var useBlockProps = blockEditor.useBlockProps;

	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var SelectControl = components.SelectControl;
	var Button = components.Button;

	var ServerSideRender = serverSideRender;

	blocks.registerBlockType( 'mokshya/slider-slide', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'slider-slide-block-editor-wrapper' } );

			function onSelectMedia( media ) {
				setAttributes( {
					mediaId: media.id,
					mediaUrl: media.url,
					mediaAlt: media.alt || '',
					mediaType: media.type === 'video' ? 'video' : 'image',
				} );
			}

			function onRemoveMedia() {
				setAttributes( { mediaId: 0, mediaUrl: '', mediaAlt: '' } );
			}

			return el(
				Fragment,
				{},
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Media', 'mokshya' ), initialOpen: true },
						el(
							MediaUploadCheck,
							{},
							el( MediaUpload, {
								onSelect: onSelectMedia,
								allowedTypes: [ 'image', 'video' ],
								value: attributes.mediaId,
								render: function ( obj ) {
									return el(
										'div',
										{ className: 'slider-slide-block-media-controls' },
										el(
											Button,
											{ onClick: obj.open, variant: 'secondary' },
											attributes.mediaUrl
												? __( 'Replace Media', 'mokshya' )
												: __( 'Select Media', 'mokshya' )
										),
										attributes.mediaUrl
											? el(
													Button,
													{ onClick: onRemoveMedia, variant: 'link', isDestructive: true },
													__( 'Remove', 'mokshya' )
											  )
											: null
									);
								},
							} )
						),
						el( TextControl, {
							label: __( 'Alt Text', 'mokshya' ),
							value: attributes.mediaAlt,
							onChange: function ( value ) {
								setAttributes( { mediaAlt: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Caption & CTA', 'mokshya' ), initialOpen: false },
						el( TextareaControl, {
							label: __( 'Caption', 'mokshya' ),
							value: attributes.caption,
							onChange: function ( value ) {
								setAttributes( { caption: value } );
							},
						} ),
						el( TextControl, {
							label: __( 'Button Text', 'mokshya' ),
							value: attributes.ctaText,
							onChange: function ( value ) {
								setAttributes( { ctaText: value } );
							},
						} ),
						el( TextControl, {
							label: __( 'Button URL', 'mokshya' ),
							value: attributes.ctaUrl,
							onChange: function ( value ) {
								setAttributes( { ctaUrl: value } );
							},
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, { block: 'mokshya/slider-slide', attributes: attributes } )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.serverSideRender,
	window.wp.i18n
);
