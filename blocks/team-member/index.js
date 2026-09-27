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
	var Button = components.Button;
	var ServerSideRender = serverSideRender;

	function LayoutPreview( props ) {
		var isStacked = 'stacked' === props.layout;
		return el(
			'svg',
			{ className: 'team-member-layout-preview', viewBox: '0 0 96 56', role: 'img', 'aria-hidden': 'true' },
			isStacked
				? el( Fragment, {},
					el( 'circle', { cx: 48, cy: 14, r: 9 } ),
					el( 'rect', { x: 27, y: 29, width: 42, height: 4, rx: 2 } ),
					el( 'rect', { x: 35, y: 38, width: 26, height: 4, rx: 2 } )
				)
				: el( Fragment, {},
					el( 'circle', { cx: 21, cy: 28, r: 9 } ),
					el( 'rect', { x: 38, y: 22, width: 32, height: 4, rx: 2 } ),
					el( 'rect', { x: 38, y: 31, width: 22, height: 4, rx: 2 } )
				)
		);
	}

	function createTeamMember() {
		return {
			name: __( 'Team Member', 'mokshya' ),
			role: __( 'Role', 'mokshya' ),
			bio: '',
			imageUrl: '',
			imageId: 0,
		};
	}

	blocks.registerBlockType( 'mokshya/team-member', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'team-member-block-editor-wrapper' } );
			var selectedLayout = attributes.cardLayout || 'horizontal';
			var members = Array.isArray( attributes.teamMembers ) && attributes.teamMembers.length
				? attributes.teamMembers
				: [ {
					name: attributes.name,
					role: attributes.role,
					bio: attributes.bio,
					imageUrl: attributes.imageUrl,
					imageId: attributes.imageId,
				} ];

			function updateMember( index, changes ) {
				var nextMembers = members.slice();
				nextMembers[ index ] = Object.assign( {}, nextMembers[ index ], changes );
				setAttributes( { teamMembers: nextMembers } );
			}

			function addMember() {
				setAttributes( { teamMembers: members.concat( [ createTeamMember() ] ) } );
			}

			function removeMember( index ) {
				var nextMembers = members.filter( function ( member, memberIndex ) {
					return memberIndex !== index;
				} );
				setAttributes( { teamMembers: nextMembers.length ? nextMembers : [ createTeamMember() ] } );
			}

			return el(
				Fragment,
				{},
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Card Layout', 'mokshya' ), initialOpen: true },
						el(
							'div',
							{ className: 'team-member-layout-options' },
							[ 'horizontal', 'stacked' ].map( function ( layout ) {
								return el(
									Button,
									{
										key: layout,
										className: 'team-member-layout-option' + ( selectedLayout === layout ? ' is-selected' : '' ),
										variant: selectedLayout === layout ? 'primary' : 'secondary',
										'aria-pressed': selectedLayout === layout,
										onClick: function () { setAttributes( { cardLayout: layout } ); },
									},
									el( LayoutPreview, { layout: layout } ),
									el( 'span', {}, 'horizontal' === layout ? __( 'Side by side', 'mokshya' ) : __( 'Stacked', 'mokshya' ) )
								);
							} )
						)
					),
					members.map( function ( member, index ) {
						return el(
							PanelBody,
							{ title: sprintf( __( 'Team Member %d', 'mokshya' ), index + 1 ), initialOpen: 0 === index, key: index },
							el( TextControl, {
								label: __( 'Name', 'mokshya' ),
								value: member.name,
								onChange: function ( value ) { updateMember( index, { name: value } ); },
							} ),
							el( TextControl, {
								label: __( 'Role', 'mokshya' ),
								value: member.role,
								onChange: function ( value ) { updateMember( index, { role: value } ); },
							} ),
							el( TextareaControl, {
								label: __( 'Bio', 'mokshya' ),
								value: member.bio,
								onChange: function ( value ) { updateMember( index, { bio: value } ); },
							} ),
							el( MediaUploadCheck, {}, el( MediaUpload, {
								onSelect: function ( media ) { updateMember( index, { imageUrl: media.url, imageId: media.id } ); },
								allowedTypes: [ 'image' ],
								value: member.imageId,
								render: function ( obj ) {
									return el( Button, { onClick: obj.open, variant: 'secondary' }, member.imageUrl ? __( 'Replace Photo', 'mokshya' ) : __( 'Select Photo', 'mokshya' ) );
								},
							} ) ),
							el( Button, { onClick: function () { removeMember( index ); }, isDestructive: true }, __( 'Remove Member', 'mokshya' ) )
						);
					} ).concat( [
						el( Button, { onClick: addMember, variant: 'primary', key: 'add-member' }, __( 'Add Team Member', 'mokshya' ) ),
					] )
				),
				el( 'div', blockProps, el( ServerSideRender, { block: 'mokshya/team-member', attributes: attributes } ) )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender, window.wp.i18n );
