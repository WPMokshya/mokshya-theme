( function ( blocks, element, blockEditor, components, i18n ) {
	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;

	var InspectorControls = blockEditor.InspectorControls;
	var RichText = blockEditor.RichText;
	var InnerBlocks = blockEditor.InnerBlocks;
	var useBlockProps = blockEditor.useBlockProps;
	var useInnerBlocksProps = blockEditor.useInnerBlocksProps;

	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var RangeControl = components.RangeControl;
	var ToggleControl = components.ToggleControl;

	var GAP_OPTIONS = [
		{ label: __( 'Extra Small (4px)', 'mokshya' ), value: 'xs' },
		{ label: __( 'Small (8px)', 'mokshya' ), value: 'sm' },
		{ label: __( 'Medium (16px)', 'mokshya' ), value: 'md' },
		{ label: __( 'Large (24px)', 'mokshya' ), value: 'lg' },
		{ label: __( 'Extra Large (32px)', 'mokshya' ), value: 'xl' },
		{ label: __( '2X Large (48px)', 'mokshya' ), value: '2xl' },
	];

	var ALLOWED_BLOCKS = [ 'mokshya/team-member' ];
	var TEMPLATE = [
		[ 'mokshya/team-member' ],
		[ 'mokshya/team-member' ],
		[ 'mokshya/team-member' ],
	];

	blocks.registerBlockType( 'mokshya/team-members', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var layout = attributes.layout;

			var blockProps = useBlockProps( {
				className: [
					'team-members-block',
					'team-members-block--layout-' + layout,
					'team-members-block--gap-' + attributes.gap,
					'team-members-block--card-' + attributes.cardStyle,
					'team-members-block--shape-' + attributes.photoShape,
				].join( ' ' ),
				style: { '--tm-columns': attributes.columns },
			} );

			var innerBlocksProps = useInnerBlocksProps(
				{ className: 'team-members-block__list' },
				{
					allowedBlocks: ALLOWED_BLOCKS,
					template: TEMPLATE,
					templateLock: false,
					renderAppender: InnerBlocks.ButtonBlockAppender,
				}
			);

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
							label: __( 'Layout Variant', 'mokshya' ),
							value: layout,
							options: [
								{ label: __( 'Grid', 'mokshya' ), value: 'grid' },
								{ label: __( 'List', 'mokshya' ), value: 'list' },
								{ label: __( 'Compact', 'mokshya' ), value: 'compact' },
							],
							onChange: function ( value ) {
								setAttributes( { layout: value } );
							},
						} ),
						'grid' === layout
							? el( RangeControl, {
									label: __( 'Columns', 'mokshya' ),
									value: attributes.columns,
									onChange: function ( value ) {
										setAttributes( { columns: value } );
									},
									min: 2,
									max: 4,
							  } )
							: null,
						el( SelectControl, {
							label: __( 'Gap Between Members', 'mokshya' ),
							value: attributes.gap,
							options: GAP_OPTIONS,
							onChange: function ( value ) {
								setAttributes( { gap: value } );
							},
						} ),
						'compact' !== layout
							? el( SelectControl, {
									label: __( 'Photo Shape', 'mokshya' ),
									help: __( 'Applies to every member in this section.', 'mokshya' ),
									value: attributes.photoShape,
									options: [
										{ label: __( 'Rounded Square', 'mokshya' ), value: 'rounded' },
										{ label: __( 'Circle', 'mokshya' ), value: 'circle' },
									],
									onChange: function ( value ) {
										setAttributes( { photoShape: value } );
									},
							  } )
							: null,
						el( SelectControl, {
							label: __( 'Card Style', 'mokshya' ),
							value: attributes.cardStyle,
							options: [
								{ label: __( 'Bordered', 'mokshya' ), value: 'bordered' },
								{ label: __( 'Bare', 'mokshya' ), value: 'bare' },
							],
							onChange: function ( value ) {
								setAttributes( { cardStyle: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Heading', 'mokshya' ), initialOpen: false },
						el( ToggleControl, {
							label: __( 'Show Section Heading', 'mokshya' ),
							checked: attributes.showHeading,
							onChange: function ( value ) {
								setAttributes( { showHeading: value } );
							},
						} )
					)
				),
				el(
					'div',
					blockProps,
					attributes.showHeading
						? el( RichText, {
								tagName: 'h2',
								className: 'team-members-block__heading',
								value: attributes.heading,
								onChange: function ( value ) {
									setAttributes( { heading: value } );
								},
								placeholder: __( 'Our Team', 'mokshya' ),
								allowedFormats: [ 'core/bold', 'core/italic' ],
						  } )
						: null,
					el( 'div', innerBlocksProps )
				)
			);
		},
		save: function () {
			var innerBlocksProps = useInnerBlocksProps.save( {
				className: 'team-members-block__list',
			} );
			return el( 'div', innerBlocksProps );
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.i18n
);
