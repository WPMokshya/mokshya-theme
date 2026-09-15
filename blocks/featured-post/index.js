( function ( blocks, element, blockEditor, components, serverSideRender, i18n, apiFetch ) {
	var el = element.createElement;
	var Fragment = element.Fragment;
	var useState = element.useState;
	var useEffect = element.useEffect;
	var __ = i18n.__;

	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;

	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var RangeControl = components.RangeControl;
	var ToggleControl = components.ToggleControl;
	var TextControl = components.TextControl;

	var ServerSideRender = serverSideRender;

	blocks.registerBlockType( 'mokshya/featured-post', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'featured-post-block-editor-wrapper' } );

			var categoriesState = useState( [] );
			var categories = categoriesState[ 0 ], setCategories = categoriesState[ 1 ];

			var authorsState = useState( [] );
			var authors = authorsState[ 0 ], setAuthors = authorsState[ 1 ];

			useEffect( function () {
				apiFetch( { path: '/wp/v2/categories?per_page=100&orderby=name&order=asc' } )
					.then( function ( items ) {
						setCategories( Array.isArray( items ) ? items : [] );
					} )
					.catch( function () {
						setCategories( [] );
					} );

				apiFetch( { path: '/wp/v2/users?who=authors&per_page=100' } )
					.then( function ( items ) {
						setAuthors( Array.isArray( items ) ? items : [] );
					} )
					.catch( function () {
						setAuthors( [] );
					} );
			}, [] );

			return el(
				Fragment,
				{},
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Query', 'mokshya' ), initialOpen: true },
						el( RangeControl, {
							label: __( 'Number of Posts', 'mokshya' ),
							value: attributes.postsToShow,
							onChange: function ( value ) {
								setAttributes( { postsToShow: value } );
							},
							min: 1,
							max: 12,
						} ),
						el( SelectControl, {
							label: __( 'Category', 'mokshya' ),
							value: String( attributes.categoryId || '' ),
							options: [ { label: __( 'All Categories', 'mokshya' ), value: '' } ].concat(
								categories.map( function ( cat ) {
									return { label: cat.name, value: String( cat.id ) };
								} )
							),
							onChange: function ( value ) {
								setAttributes( { categoryId: value ? parseInt( value, 10 ) : 0 } );
							},
						} ),
						el( SelectControl, {
							label: __( 'Author', 'mokshya' ),
							value: String( attributes.authorId || '' ),
							options: [ { label: __( 'All Authors', 'mokshya' ), value: '' } ].concat(
								authors.map( function ( author ) {
									return { label: author.name, value: String( author.id ) };
								} )
							),
							onChange: function ( value ) {
								setAttributes( { authorId: value ? parseInt( value, 10 ) : 0 } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Layout', 'mokshya' ), initialOpen: true },
						el( SelectControl, {
							label: __( 'Card Layout', 'mokshya' ),
							value: attributes.layout,
							options: [
								{ label: __( 'Image Top', 'mokshya' ), value: 'image-top' },
								{ label: __( 'Image Left', 'mokshya' ), value: 'image-left' },
								{ label: __( 'Text Only', 'mokshya' ), value: 'text-only' },
							],
							onChange: function ( value ) {
								setAttributes( { layout: value } );
							},
						} ),
						el( ToggleControl, {
							label: __( 'Feature First Post', 'mokshya' ),
							help: __( 'Displays the first post as a large full-width feature item above the rest.', 'mokshya' ),
							checked: attributes.featureFirstPost,
							onChange: function ( value ) {
								setAttributes( { featureFirstPost: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Display', 'mokshya' ), initialOpen: false },
						el( ToggleControl, {
							label: __( 'Show Category Tag', 'mokshya' ),
							checked: attributes.showCategory,
							onChange: function ( value ) {
								setAttributes( { showCategory: value } );
							},
						} ),
						el( ToggleControl, {
							label: __( 'Show Excerpt', 'mokshya' ),
							checked: attributes.showExcerpt,
							onChange: function ( value ) {
								setAttributes( { showExcerpt: value } );
							},
						} ),
						el( ToggleControl, {
							label: __( 'Show Date', 'mokshya' ),
							checked: attributes.showDate,
							onChange: function ( value ) {
								setAttributes( { showDate: value } );
							},
						} ),
						el( ToggleControl, {
							label: __( 'Show Author', 'mokshya' ),
							checked: attributes.showAuthor,
							onChange: function ( value ) {
								setAttributes( { showAuthor: value } );
							},
						} ),
						attributes.showAuthor
							? el( ToggleControl, {
									label: __( 'Show Author Avatar', 'mokshya' ),
									checked: attributes.showAuthorAvatar,
									onChange: function ( value ) {
										setAttributes( { showAuthorAvatar: value } );
									},
							  } )
							: null,
						el( ToggleControl, {
							label: __( 'Show Read Time', 'mokshya' ),
							checked: attributes.showReadTime,
							onChange: function ( value ) {
								setAttributes( { showReadTime: value } );
							},
						} ),
						attributes.showReadTime
							? el( TextControl, {
									label: __( 'Read Time Override', 'mokshya' ),
									help: __( 'Leave blank to auto-estimate from the post content. Applies to every card.', 'mokshya' ),
									value: attributes.readTimeOverride,
									onChange: function ( value ) {
										setAttributes( { readTimeOverride: value } );
									},
							  } )
							: null
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, { block: 'mokshya/featured-post', attributes: attributes } )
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
	window.wp.i18n,
	window.wp.apiFetch
);
