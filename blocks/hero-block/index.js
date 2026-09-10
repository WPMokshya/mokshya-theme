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
	var RangeControl = components.RangeControl;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var Button = components.Button;

	var ServerSideRender = serverSideRender;

	blocks.registerBlockType( 'mokshya/hero', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'hero-block-editor-wrapper' } );

			function onSelectImage( media ) {
				setAttributes( {
					backgroundImageUrl: media.url,
					backgroundImageId: media.id,
				} );
			}

			function onRemoveImage() {
				setAttributes( { backgroundImageUrl: '', backgroundImageId: 0 } );
			}

			return el(
				Fragment,
				{},
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Content', 'mokshya' ), initialOpen: true },
						el( TextControl, {
							label: __( 'Heading', 'mokshya' ),
							value: attributes.heading,
							onChange: function ( value ) {
								setAttributes( { heading: value } );
							},
						} ),
						el( TextareaControl, {
							label: __( 'Subheading', 'mokshya' ),
							value: attributes.subheading,
							onChange: function ( value ) {
								setAttributes( { subheading: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Buttons', 'mokshya' ), initialOpen: false },
						el( TextControl, {
							label: __( 'Primary Button Text', 'mokshya' ),
							value: attributes.primaryButtonText,
							onChange: function ( value ) {
								setAttributes( { primaryButtonText: value } );
							},
						} ),
						el( TextControl, {
							label: __( 'Primary Button URL', 'mokshya' ),
							value: attributes.primaryButtonUrl,
							onChange: function ( value ) {
								setAttributes( { primaryButtonUrl: value } );
							},
						} ),
						el( TextControl, {
							label: __( 'Secondary Button Text', 'mokshya' ),
							value: attributes.secondaryButtonText,
							onChange: function ( value ) {
								setAttributes( { secondaryButtonText: value } );
							},
						} ),
						el( TextControl, {
							label: __( 'Secondary Button URL', 'mokshya' ),
							value: attributes.secondaryButtonUrl,
							onChange: function ( value ) {
								setAttributes( { secondaryButtonUrl: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Background', 'mokshya' ), initialOpen: false },
						el(
							MediaUploadCheck,
							{},
							el( MediaUpload, {
								onSelect: onSelectImage,
								allowedTypes: [ 'image' ],
								value: attributes.backgroundImageId,
								render: function ( obj ) {
									return el(
										'div',
										{ className: 'hero-block-media-controls' },
										el(
											Button,
											{ onClick: obj.open, variant: 'secondary' },
											attributes.backgroundImageUrl
												? __( 'Replace Image', 'mokshya' )
												: __( 'Select Image', 'mokshya' )
										),
										attributes.backgroundImageUrl
											? el(
													Button,
													{ onClick: onRemoveImage, variant: 'link', isDestructive: true },
													__( 'Remove', 'mokshya' )
											  )
											: null
									);
								},
							} )
						),
						el( RangeControl, {
							label: __( 'Overlay Opacity', 'mokshya' ),
							value: attributes.overlayOpacity,
							onChange: function ( value ) {
								setAttributes( { overlayOpacity: value } );
							},
							min: 0,
							max: 100,
						} ),
						el( ToggleControl, {
							label: __( 'Dark Background (no image)', 'mokshya' ),
							checked: attributes.darkMode,
							onChange: function ( value ) {
								setAttributes( { darkMode: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Layout', 'mokshya' ), initialOpen: false },
						el( SelectControl, {
							label: __( 'Text Alignment', 'mokshya' ),
							value: attributes.textAlign,
							options: [
								{ label: __( 'Left', 'mokshya' ), value: 'left' },
								{ label: __( 'Center', 'mokshya' ), value: 'center' },
								{ label: __( 'Right', 'mokshya' ), value: 'right' },
							],
							onChange: function ( value ) {
								setAttributes( { textAlign: value } );
							},
						} ),
						el( SelectControl, {
							label: __( 'Size', 'mokshya' ),
							value: attributes.size,
							options: [
								{ label: __( 'Small', 'mokshya' ), value: 'small' },
								{ label: __( 'Medium', 'mokshya' ), value: 'medium' },
								{ label: __( 'Large', 'mokshya' ), value: 'large' },
								{ label: __( 'Full Screen', 'mokshya' ), value: 'full' },
							],
							onChange: function ( value ) {
								setAttributes( { size: value } );
							},
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, { block: 'mokshya/hero', attributes: attributes } )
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
