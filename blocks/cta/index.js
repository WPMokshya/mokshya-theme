( function ( blocks, element, blockEditor, components, i18n ) {
	var el = element.createElement;
	var Fragment = element.Fragment;
	var useState = element.useState;
	var useRef = element.useRef;
	var __ = i18n.__;

	var InspectorControls = blockEditor.InspectorControls;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;
	var RichText = blockEditor.RichText;
	var LinkControl = blockEditor.LinkControl || blockEditor.__experimentalLinkControl;
	var useBlockProps = blockEditor.useBlockProps;

	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var Button = components.Button;
	var Popover = components.Popover;

	var LAYOUT_OPTIONS = [
		{ label: __( 'Banner', 'mokshya' ), value: 'banner' },
		{ label: __( 'Centered', 'mokshya' ), value: 'centered' },
		{ label: __( 'Split', 'mokshya' ), value: 'split' },
	];

	var BACKGROUND_OPTIONS = [
		{ label: __( 'Surface (white)', 'mokshya' ), value: 'surface' },
		{ label: __( 'Subtle (cream)', 'mokshya' ), value: 'subtle' },
		{ label: __( 'Accent (terracotta)', 'mokshya' ), value: 'accent' },
		{ label: __( 'Image', 'mokshya' ), value: 'image' },
	];

	var BUTTON_STYLE_OPTIONS = [
		{ label: __( 'Filled', 'mokshya' ), value: 'filled' },
		{ label: __( 'Outline', 'mokshya' ), value: 'outline' },
	];

	/**
	 * Renders an editable button preview: a RichText label plus a small
	 * "Edit link" trigger that opens a LinkControl popover. Rendered as a
	 * <span> (not an <a>) in the editor so it isn't navigable while
	 * editing; render.php outputs a real <a> on the front end.
	 */
	function ButtonEditor( props ) {
		var text = props.text;
		var onTextChange = props.onTextChange;
		var url = props.url;
		var newTab = props.newTab;
		var onLinkChange = props.onLinkChange;
		var className = props.className;
		var placeholder = props.placeholder;

		var linkState = useState( false );
		var isEditingLink = linkState[ 0 ];
		var setIsEditingLink = linkState[ 1 ];

		var anchorRef = useRef();

		return el(
			'span',
			{ className: className + ' cta-block__button-edit', ref: anchorRef },
			el( RichText, {
				tagName: 'span',
				className: 'cta-block__button-text',
				value: text,
				onChange: onTextChange,
				placeholder: placeholder,
				allowedFormats: [],
				withoutInteractiveFormatting: true,
			} ),
			el( Button, {
				icon: 'admin-links',
				label: __( 'Edit link', 'mokshya' ),
				className: 'cta-block__button-link-toggle',
				onClick: function () {
					setIsEditingLink( true );
				},
			} ),
			isEditingLink
				? el(
						Popover,
						{
							anchor: anchorRef.current,
							placement: 'bottom-start',
							onClose: function () {
								setIsEditingLink( false );
							},
						},
						el( LinkControl, {
							value: { url: url, opensInNewTab: newTab },
							onChange: function ( linkValue ) {
								onLinkChange( {
									url: linkValue && linkValue.url ? linkValue.url : '',
									newTab: !! ( linkValue && linkValue.opensInNewTab ),
								} );
							},
						} )
				  )
				: null
		);
	}

	blocks.registerBlockType( 'mokshya/cta', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			var layout = attributes.layout;
			var backgroundStyle = attributes.backgroundStyle;

			var wrapperClasses = [
				'cta-block',
				'cta-block--layout-' + layout,
				'cta-block--bg-' + backgroundStyle,
			];
			if ( 'split' === layout ) {
				wrapperClasses.push( 'cta-block--image-' + attributes.imagePosition );
			}

			var wrapperStyle = {};
			if ( 'image' === backgroundStyle && attributes.backgroundImageUrl ) {
				wrapperStyle.backgroundImage = 'url(' + attributes.backgroundImageUrl + ')';
			}

			var blockProps = useBlockProps( {
				className: 'cta-block-editor-wrapper ' + wrapperClasses.join( ' ' ),
				style: wrapperStyle,
			} );

			function onSelectBackgroundImage( media ) {
				setAttributes( { backgroundImageUrl: media.url, backgroundImageId: media.id } );
			}

			function onRemoveBackgroundImage() {
				setAttributes( { backgroundImageUrl: '', backgroundImageId: 0 } );
			}

			function onSelectSplitImage( media ) {
				setAttributes( {
					imageUrl: media.url,
					imageId: media.id,
					imageAlt: media.alt || '',
				} );
			}

			function onRemoveSplitImage() {
				setAttributes( { imageUrl: '', imageId: 0, imageAlt: '' } );
			}

			var primaryButton = el( ButtonEditor, {
				key: 'primary',
				className: 'cta-block__button cta-block__button--primary cta-block__button--' + attributes.buttonStyle,
				text: attributes.buttonText,
				onTextChange: function ( value ) {
					setAttributes( { buttonText: value } );
				},
				url: attributes.buttonUrl,
				newTab: attributes.buttonNewTab,
				onLinkChange: function ( link ) {
					setAttributes( { buttonUrl: link.url, buttonNewTab: link.newTab } );
				},
				placeholder: __( 'Button text', 'mokshya' ),
			} );

			var secondaryButton = attributes.showSecondaryButton
				? el( ButtonEditor, {
						key: 'secondary',
						className: 'cta-block__button cta-block__button--secondary',
						text: attributes.secondaryButtonText,
						onTextChange: function ( value ) {
							setAttributes( { secondaryButtonText: value } );
						},
						url: attributes.secondaryButtonUrl,
						newTab: attributes.secondaryButtonNewTab,
						onLinkChange: function ( link ) {
							setAttributes( { secondaryButtonUrl: link.url, secondaryButtonNewTab: link.newTab } );
						},
						placeholder: __( 'Secondary button text', 'mokshya' ),
				  } )
				: null;

			var mediaEl = null;
			if ( 'split' === layout ) {
				mediaEl = el(
					'div',
					{ className: 'cta-block__media' + ( attributes.imageUrl ? '' : ' cta-block__media--placeholder' ) },
					attributes.imageUrl
						? el(
								Fragment,
								{},
								el( 'img', {
									className: 'cta-block__image',
									src: attributes.imageUrl,
									alt: attributes.imageAlt,
								} )
						  )
						: el(
								MediaUploadCheck,
								{},
								el( MediaUpload, {
									onSelect: onSelectSplitImage,
									allowedTypes: [ 'image' ],
									render: function ( obj ) {
										return el(
											Button,
											{ onClick: obj.open, variant: 'secondary' },
											__( 'Select image', 'mokshya' )
										);
									},
								} )
						  )
				);
			}

			return el(
				Fragment,
				{},
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Layout', 'mokshya' ), initialOpen: true },
						el( SelectControl, {
							label: __( 'Variant', 'mokshya' ),
							value: layout,
							options: LAYOUT_OPTIONS,
							onChange: function ( value ) {
								setAttributes( { layout: value } );
							},
						} ),
						'split' === layout
							? el( ToggleControl, {
									label: __( 'Image on the right', 'mokshya' ),
									checked: 'right' === attributes.imagePosition,
									onChange: function ( value ) {
										setAttributes( { imagePosition: value ? 'right' : 'left' } );
									},
							  } )
							: null
					),
					el(
						PanelBody,
						{ title: __( 'Content', 'mokshya' ), initialOpen: false },
						el( ToggleControl, {
							label: __( 'Show subtext', 'mokshya' ),
							checked: attributes.showSubtext,
							onChange: function ( value ) {
								setAttributes( { showSubtext: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Buttons', 'mokshya' ), initialOpen: false },
						el( SelectControl, {
							label: __( 'Primary button style', 'mokshya' ),
							value: attributes.buttonStyle,
							options: BUTTON_STYLE_OPTIONS,
							onChange: function ( value ) {
								setAttributes( { buttonStyle: value } );
							},
						} ),
						el( ToggleControl, {
							label: __( 'Open primary button in new tab', 'mokshya' ),
							checked: attributes.buttonNewTab,
							onChange: function ( value ) {
								setAttributes( { buttonNewTab: value } );
							},
						} ),
						el( ToggleControl, {
							label: __( 'Show secondary button', 'mokshya' ),
							checked: attributes.showSecondaryButton,
							onChange: function ( value ) {
								setAttributes( { showSecondaryButton: value } );
							},
						} ),
						attributes.showSecondaryButton
							? el( ToggleControl, {
									label: __( 'Open secondary button in new tab', 'mokshya' ),
									checked: attributes.secondaryButtonNewTab,
									onChange: function ( value ) {
										setAttributes( { secondaryButtonNewTab: value } );
									},
							  } )
							: null
					),
					el(
						PanelBody,
						{ title: __( 'Background', 'mokshya' ), initialOpen: false },
						el( SelectControl, {
							label: __( 'Background style', 'mokshya' ),
							value: backgroundStyle,
							options: BACKGROUND_OPTIONS,
							onChange: function ( value ) {
								setAttributes( { backgroundStyle: value } );
							},
						} ),
						'image' === backgroundStyle
							? el(
									Fragment,
									{},
									el(
										MediaUploadCheck,
										{},
										el( MediaUpload, {
											onSelect: onSelectBackgroundImage,
											allowedTypes: [ 'image' ],
											value: attributes.backgroundImageId,
											render: function ( obj ) {
												return el(
													'div',
													{ className: 'cta-block-media-controls' },
													el(
														Button,
														{ onClick: obj.open, variant: 'secondary' },
														attributes.backgroundImageUrl
															? __( 'Replace image', 'mokshya' )
															: __( 'Select image', 'mokshya' )
													),
													attributes.backgroundImageUrl
														? el(
																Button,
																{ onClick: onRemoveBackgroundImage, variant: 'link', isDestructive: true },
																__( 'Remove', 'mokshya' )
														  )
														: null
												);
											},
										} )
									),
									el( ToggleControl, {
										label: __( 'Dark overlay (for text contrast)', 'mokshya' ),
										checked: attributes.useScrim,
										onChange: function ( value ) {
											setAttributes( { useScrim: value } );
										},
									} )
							  )
							: null
					),
					'split' === layout
						? el(
								PanelBody,
								{ title: __( 'Split image', 'mokshya' ), initialOpen: false },
								el(
									MediaUploadCheck,
									{},
									el( MediaUpload, {
										onSelect: onSelectSplitImage,
										allowedTypes: [ 'image' ],
										value: attributes.imageId,
										render: function ( obj ) {
											return el(
												'div',
												{ className: 'cta-block-media-controls' },
												el(
													Button,
													{ onClick: obj.open, variant: 'secondary' },
													attributes.imageUrl
														? __( 'Replace image', 'mokshya' )
														: __( 'Select image', 'mokshya' )
												),
												attributes.imageUrl
													? el(
															Button,
															{ onClick: onRemoveSplitImage, variant: 'link', isDestructive: true },
															__( 'Remove', 'mokshya' )
													  )
													: null
											);
										},
									} )
								)
						  )
						: null
				),
				el(
					'div',
					blockProps,
					'image' === backgroundStyle && attributes.useScrim
						? el( 'span', { className: 'cta-block__scrim' } )
						: null,
					el(
						'div',
						{ className: 'cta-block__inner' },
						mediaEl,
						el(
							'div',
							{ className: 'cta-block__content' },
							el( RichText, {
								tagName: 'h2',
								className: 'cta-block__heading',
								value: attributes.heading,
								onChange: function ( value ) {
									setAttributes( { heading: value } );
								},
								placeholder: __( 'Add a heading…', 'mokshya' ),
							} ),
							attributes.showSubtext
								? el( RichText, {
										tagName: 'p',
										className: 'cta-block__subtext',
										value: attributes.subtext,
										onChange: function ( value ) {
											setAttributes( { subtext: value } );
										},
										placeholder: __( 'Add supporting text…', 'mokshya' ),
								  } )
								: null,
							el(
								'div',
								{ className: 'cta-block__buttons' },
								primaryButton,
								secondaryButton
							)
						)
					)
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
	window.wp.i18n
);
