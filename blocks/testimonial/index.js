( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;
	var sprintf = i18n.sprintf;

	var InspectorControls = blockEditor.InspectorControls;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;
	var useBlockProps = blockEditor.useBlockProps;

	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var RangeControl = components.RangeControl;
	var SelectControl = components.SelectControl;
	var Button = components.Button;
	var ServerSideRender = serverSideRender;

	function createTestimonial() {
		return {
			quote: __( 'Add a customer quote.', 'mokshya' ),
			authorName: __( 'Customer Name', 'mokshya' ),
			authorRole: __( 'Customer Role', 'mokshya' ),
			imageUrl: '',
			imageId: 0,
			rating: 5,
		};
	}

	blocks.registerBlockType( 'mokshya/testimonial', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'testimonial-block-editor-wrapper' } );
			var testimonials = Array.isArray( attributes.testimonials ) && attributes.testimonials.length
				? attributes.testimonials
				: [ createTestimonial() ];
			var numberToShow = Math.min( 4, Math.max( 1, attributes.numberToShow || 1 ) );

			function updateTestimonial( index, changes ) {
				var nextTestimonials = testimonials.slice();
				nextTestimonials[ index ] = Object.assign( {}, nextTestimonials[ index ], changes );
				setAttributes( { testimonials: nextTestimonials } );
			}

			function setNumberToShow( value ) {
				var count = Math.max( 1, value || 1 );
				var nextTestimonials = testimonials.slice();
				while ( nextTestimonials.length < count ) {
					nextTestimonials.push( createTestimonial() );
				}
				setAttributes( { testimonials: nextTestimonials, numberToShow: count } );
			}

			return el(
				Fragment,
				{},
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Section Header', 'mokshya' ), initialOpen: true },
						el( TextControl, {
							label: __( 'Title', 'mokshya' ),
							value: attributes.title,
							help: __( 'Optional heading displayed above the testimonials.', 'mokshya' ),
							onChange: function ( value ) { setAttributes( { title: value } ); },
						} ),
						el( TextareaControl, {
							label: __( 'Description', 'mokshya' ),
							value: attributes.description,
							help: __( 'Optional supporting text displayed below the title.', 'mokshya' ),
							onChange: function ( value ) { setAttributes( { description: value } ); },
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Slider', 'mokshya' ), initialOpen: true },
						el( RangeControl, {
							label: __( 'Testimonials Visible at Once', 'mokshya' ),
							help: __( 'Choose how many testimonials appear side by side at the same time.', 'mokshya' ),
							value: numberToShow,
							min: 1,
							max: 10,
							onChange: setNumberToShow,
						} )
					),
					testimonials.map( function ( testimonial, index ) {
						return el(
							PanelBody,
							{ title: sprintf( __( 'Testimonial %d', 'mokshya' ), index + 1 ), initialOpen: index === 0, key: index },
							el( TextareaControl, {
								label: __( 'Quote', 'mokshya' ),
								value: testimonial.quote,
								onChange: function ( value ) { updateTestimonial( index, { quote: value } ); },
							} ),
							el( TextControl, {
								label: __( 'Author Name', 'mokshya' ),
								value: testimonial.authorName,
								onChange: function ( value ) { updateTestimonial( index, { authorName: value } ); },
							} ),
							el( TextControl, {
								label: __( 'Author Role', 'mokshya' ),
								value: testimonial.authorRole,
								onChange: function ( value ) { updateTestimonial( index, { authorRole: value } ); },
							} ),
							el( RangeControl, {
								label: __( 'Rating', 'mokshya' ), value: testimonial.rating, min: 0, max: 5,
								onChange: function ( value ) { updateTestimonial( index, { rating: value } ); },
							} ),
							el( MediaUploadCheck, {}, el( MediaUpload, {
								onSelect: function ( media ) { updateTestimonial( index, { imageUrl: media.url, imageId: media.id } ); },
								allowedTypes: [ 'image' ], value: testimonial.imageId,
								render: function ( obj ) { return el( Button, { onClick: obj.open, variant: 'secondary' }, testimonial.imageUrl ? __( 'Replace Avatar', 'mokshya' ) : __( 'Select Avatar', 'mokshya' ) ); },
							} ) )
						);
					} ),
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
							onChange: function ( value ) { setAttributes( { textAlign: value } ); },
						} )
					)
				),
				el( 'div', blockProps, el( ServerSideRender, { block: 'mokshya/testimonial', attributes: attributes } ) )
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
