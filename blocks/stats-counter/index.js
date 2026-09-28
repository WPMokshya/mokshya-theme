( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;
	var sprintf = i18n.sprintf;

	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var TextareaControl = components.TextareaControl;
	var Button = components.Button;
	var RangeControl = components.RangeControl;
	var ServerSideRender = serverSideRender;

	var LAYOUTS = [
		{
			value: 'boxed',
			label: __( 'Boxed', 'mokshya' ),
			preview: el(
				'svg',
				{ viewBox: '0 0 64 40', width: '64', height: '40', xmlns: 'http://www.w3.org/2000/svg' },
				el( 'rect', { x: 0.5, y: 0.5, width: 63, height: 39, fill: '#e4d8ca' } ),
				el( 'rect', { x: 2, y: 2, width: 18.5, height: 36, fill: '#fff' } ),
				el( 'rect', { x: 22.75, y: 2, width: 18.5, height: 36, fill: '#fff' } ),
				el( 'rect', { x: 43.5, y: 2, width: 18.5, height: 36, fill: '#fff' } ),
				el( 'rect', { x: 7, y: 12, width: 8.5, height: 6, fill: '#c4622d' } ),
				el( 'rect', { x: 27.75, y: 12, width: 8.5, height: 6, fill: '#c4622d' } ),
				el( 'rect', { x: 48.5, y: 12, width: 8.5, height: 6, fill: '#c4622d' } ),
				el( 'rect', { x: 6, y: 22, width: 10.5, height: 2.5, fill: '#1a1a1a' } ),
				el( 'rect', { x: 26.75, y: 22, width: 10.5, height: 2.5, fill: '#1a1a1a' } ),
				el( 'rect', { x: 47.5, y: 22, width: 10.5, height: 2.5, fill: '#1a1a1a' } )
			),
		},
		{
			value: 'minimal',
			label: __( 'Minimal', 'mokshya' ),
			preview: el(
				'svg',
				{ viewBox: '0 0 64 40', width: '64', height: '40', xmlns: 'http://www.w3.org/2000/svg' },
				el( 'rect', { x: 0.5, y: 0.5, width: 63, height: 39, fill: '#fff' } ),
				el( 'rect', { x: 8, y: 10, width: 12, height: 7, fill: '#c4622d' } ),
				el( 'rect', { x: 26, y: 10, width: 12, height: 7, fill: '#c4622d' } ),
				el( 'rect', { x: 44, y: 10, width: 12, height: 7, fill: '#c4622d' } ),
				el( 'rect', { x: 9, y: 21, width: 10, height: 1.5, fill: '#1a1a1a' } ),
				el( 'rect', { x: 27, y: 21, width: 10, height: 1.5, fill: '#1a1a1a' } ),
				el( 'rect', { x: 45, y: 21, width: 10, height: 1.5, fill: '#1a1a1a' } ),
				el( 'rect', { x: 8, y: 26, width: 12, height: 3, fill: '#c4622d' } ),
				el( 'rect', { x: 26, y: 26, width: 12, height: 3, fill: '#c4622d' } ),
				el( 'rect', { x: 44, y: 26, width: 12, height: 3, fill: '#c4622d' } )
			),
		},
	];

	function createStat() {
		return { value: '0', suffix: '', label: __( 'New statistic', 'mokshya' ), description: '' };
	}

	blocks.registerBlockType( 'mokshya/stats-counter', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'stats-counter-block-editor-wrapper' } );
			var stats = Array.isArray( attributes.stats ) && attributes.stats.length ? attributes.stats : [ createStat() ];

			function updateStat( index, changes ) {
				var nextStats = stats.slice();
				nextStats[ index ] = Object.assign( {}, nextStats[ index ], changes );
				setAttributes( { stats: nextStats } );
			}

			function addStat() {
				setAttributes( { stats: stats.concat( [ createStat() ] ) } );
			}

			function removeStat( index ) {
				var nextStats = stats.filter( function ( stat, statIndex ) { return statIndex !== index; } );
				setAttributes( { stats: nextStats.length ? nextStats : [ createStat() ] } );
			}

			return el(
				Fragment,
				{},
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Design', 'mokshya' ), initialOpen: true },
						el(
							'div',
							{ className: 'stats-counter-design-picker' },
							LAYOUTS.map( function ( layoutOption ) {
								var isSelected = ( attributes.layout || 'boxed' ) === layoutOption.value;
								return el(
									Button,
									{
										key: layoutOption.value,
										className: 'stats-counter-design-picker__option' + ( isSelected ? ' is-selected' : '' ),
										isPressed: isSelected,
										'aria-pressed': isSelected,
										onClick: function () { setAttributes( { layout: layoutOption.value } ); },
									},
									layoutOption.preview,
									el( 'span', { className: 'stats-counter-design-picker__label' }, layoutOption.label )
								);
							} )
						),
								el( RangeControl, {
									label: __( 'Padding top (px)', 'mokshya' ),
									value: attributes.paddingTop,
									min: 0,
									max: 160,
									step: 4,
									onChange: function ( value ) { setAttributes( { paddingTop: value } ); },
								} ),
								el( RangeControl, {
									label: __( 'Padding bottom (px)', 'mokshya' ),
									value: attributes.paddingBottom,
									min: 0,
									max: 160,
									step: 4,
									onChange: function ( value ) { setAttributes( { paddingBottom: value } ); },
								} )
							),
					stats.map( function ( stat, index ) {
						return el(
							PanelBody,
							{ title: sprintf( __( 'Statistic %d', 'mokshya' ), index + 1 ), initialOpen: 0 === index, key: index },
							el( TextControl, { label: __( 'Value', 'mokshya' ), value: stat.value, onChange: function ( value ) { updateStat( index, { value: value } ); } } ),
							el( TextControl, { label: __( 'Suffix', 'mokshya' ), value: stat.suffix, onChange: function ( value ) { updateStat( index, { suffix: value } ); } } ),
							el( TextControl, { label: __( 'Label', 'mokshya' ), value: stat.label, onChange: function ( value ) { updateStat( index, { label: value } ); } } ),
							el( TextareaControl, { label: __( 'Description', 'mokshya' ), value: stat.description, onChange: function ( value ) { updateStat( index, { description: value } ); } } ),
							el( Button, { onClick: function () { removeStat( index ); }, isDestructive: true }, __( 'Remove statistic', 'mokshya' ) )
						);
					} ).concat( [
						el( Button, { onClick: addStat, variant: 'primary', key: 'add-stat' }, __( 'Add statistic', 'mokshya' ) ),
					] )
				),
				el( 'div', blockProps, el( ServerSideRender, { block: 'mokshya/stats-counter', attributes: attributes } ) )
			);
		},
		save: function () { return null; },
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender, window.wp.i18n );
