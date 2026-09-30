( function ( blocks, element, blockEditor, components, i18n ) {
	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;

	var InspectorControls = blockEditor.InspectorControls;
	var RichText = blockEditor.RichText;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;
	var useBlockProps = blockEditor.useBlockProps;

	var PanelBody = components.PanelBody;
	var ToggleControl = components.ToggleControl;
	var SelectControl = components.SelectControl;
	var TextControl = components.TextControl;
	var Button = components.Button;

	var PLATFORMS = [
		{ value: 'linkedin', label: __( 'LinkedIn', 'mokshya' ) },
		{ value: 'github', label: __( 'GitHub', 'mokshya' ) },
		{ value: 'x', label: __( 'X (Twitter)', 'mokshya' ) },
		{ value: 'website', label: __( 'Website', 'mokshya' ) },
		{ value: 'email', label: __( 'Email', 'mokshya' ) },
	];

	function platformLabel( value ) {
		for ( var i = 0; i < PLATFORMS.length; i++ ) {
			if ( PLATFORMS[ i ].value === value ) {
				return PLATFORMS[ i ].label;
			}
		}
		return value;
	}

	/**
	 * Minimal inline SVG icons per platform. Kept in sync with the PHP
	 * versions in render.php.
	 */
	function renderSocialIcon( platform ) {
		var strokeIcons = {
			website: el(
				'svg',
				{ viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', strokeWidth: '1.6', 'aria-hidden': 'true' },
				el( 'circle', { cx: '12', cy: '12', r: '9' } ),
				el( 'path', { d: 'M3 12h18M12 3c2.4 2.5 3.7 5.6 3.7 9s-1.3 6.5-3.7 9c-2.4-2.5-3.7-5.6-3.7-9s1.3-6.5 3.7-9z' } )
			),
			email: el(
				'svg',
				{ viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', strokeWidth: '1.6', 'aria-hidden': 'true' },
				el( 'rect', { x: '3', y: '5', width: '18', height: '14', rx: '2' } ),
				el( 'path', { d: 'M3.5 6.5l8.5 6.5 8.5-6.5' } )
			),
		};

		var fillPaths = {
			linkedin: 'M4.98 3.5a2.5 2.5 0 11-.02 5 2.5 2.5 0 01.02-5zM3 8.98h4v12H3v-12zm7 0h3.83v1.64h.05c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.77 2.65 4.77 6.1v6.31h-4v-5.6c0-1.34-.02-3.06-1.87-3.06-1.87 0-2.16 1.46-2.16 2.96v5.7h-4v-12z',
			github: 'M12 2C6.48 2 2 6.58 2 12.25c0 4.53 2.87 8.37 6.84 9.73.5.1.68-.22.68-.49 0-.24-.01-.87-.01-1.71-2.78.62-3.37-1.37-3.37-1.37-.46-1.2-1.11-1.52-1.11-1.52-.91-.64.07-.63.07-.63 1 .07 1.53 1.05 1.53 1.05.89 1.56 2.34 1.11 2.91.85.09-.66.35-1.11.63-1.37-2.22-.26-4.56-1.14-4.56-5.07 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.71 0 0 .84-.27 2.75 1.05a9.3 9.3 0 015 0c1.91-1.32 2.75-1.05 2.75-1.05.55 1.41.2 2.45.1 2.71.64.72 1.03 1.63 1.03 2.75 0 3.94-2.34 4.8-4.57 5.06.36.32.68.94.68 1.9 0 1.37-.01 2.48-.01 2.82 0 .27.18.6.69.49A10.03 10.03 0 0022 12.25C22 6.58 17.52 2 12 2z',
			x: 'M18.9 2H22l-7.6 8.7L23 22h-6.9l-5.4-6.6L4.5 22H1.4l8.1-9.3L1 2h7.1l4.9 6.1L18.9 2zm-1.2 18h1.9L7.4 4h-2l12.3 16z',
		};

		if ( strokeIcons[ platform ] ) {
			return strokeIcons[ platform ];
		}

		return el(
			'svg',
			{ viewBox: '0 0 24 24', fill: 'currentColor', 'aria-hidden': 'true' },
			el( 'path', { d: fillPaths[ platform ] || fillPaths.website } )
		);
	}

	blocks.registerBlockType( 'mokshya/team-member', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var socialLinks = attributes.socialLinks || [];

			var blockProps = useBlockProps( { className: 'team-member-card' } );

			function onSelectImage( media ) {
				setAttributes( {
					photoId: media.id,
					photoUrl: media.url,
					photoAlt: media.alt || '',
				} );
			}

			function onRemoveImage() {
				setAttributes( { photoId: 0, photoUrl: '', photoAlt: '' } );
			}

			function updateSocialLink( index, field, value ) {
				var next = socialLinks.slice();
				next[ index ] = Object.assign( {}, next[ index ], defineField( field, value ) );
				setAttributes( { socialLinks: next } );
			}

			function defineField( field, value ) {
				var obj = {};
				obj[ field ] = value;
				return obj;
			}

			function removeSocialLink( index ) {
				var next = socialLinks.slice();
				next.splice( index, 1 );
				setAttributes( { socialLinks: next } );
			}

			function addSocialLink() {
				var next = socialLinks.slice();
				next.push( { platform: 'linkedin', url: '' } );
				setAttributes( { socialLinks: next } );
			}

			var socialRows = socialLinks.map( function ( link, index ) {
				return el(
					'div',
					{ className: 'team-member-social-row', key: index },
					el( SelectControl, {
						label: __( 'Platform', 'mokshya' ),
						value: link.platform,
						options: PLATFORMS,
						onChange: function ( value ) {
							updateSocialLink( index, 'platform', value );
						},
					} ),
					el( TextControl, {
						label: __( 'URL', 'mokshya' ),
						value: link.url,
						placeholder: 'email' === link.platform ? __( 'name@example.com', 'mokshya' ) : 'https://',
						onChange: function ( value ) {
							updateSocialLink( index, 'url', value );
						},
					} ),
					el(
						Button,
						{
							onClick: function () {
								removeSocialLink( index );
							},
							variant: 'link',
							isDestructive: true,
						},
						__( 'Remove', 'mokshya' )
					)
				);
			} );

			var photoPreview = attributes.photoUrl
				? el( 'img', {
						className: 'team-member-card__photo',
						src: attributes.photoUrl,
						alt: attributes.photoAlt || attributes.name || '',
				  } )
				: el(
						'div',
						{ className: 'team-member-card__photo team-member-card__photo--placeholder' },
						__( 'No photo selected', 'mokshya' )
				  );

			return el(
				Fragment,
				{},
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Bio', 'mokshya' ), initialOpen: true },
						el( ToggleControl, {
							label: __( 'Show Bio', 'mokshya' ),
							checked: attributes.showBio,
							onChange: function ( value ) {
								setAttributes( { showBio: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: __( 'Social Links', 'mokshya' ), initialOpen: false },
						el( ToggleControl, {
							label: __( 'Show Social Links', 'mokshya' ),
							checked: attributes.showSocial,
							onChange: function ( value ) {
								setAttributes( { showSocial: value } );
							},
						} ),
						attributes.showSocial
							? el(
									Fragment,
									{},
									socialRows,
									el(
										Button,
										{ onClick: addSocialLink, variant: 'secondary' },
										__( 'Add Social Link', 'mokshya' )
									)
							  )
							: null
					)
				),
				el(
					'div',
					blockProps,
					el(
						MediaUploadCheck,
						{},
						el( MediaUpload, {
							onSelect: onSelectImage,
							allowedTypes: [ 'image' ],
							value: attributes.photoId,
							render: function ( obj ) {
								return el(
									'div',
									{ className: 'team-member-card__photo-control' },
									el( Button, { onClick: obj.open, className: 'team-member-card__photo-button' }, photoPreview ),
									attributes.photoUrl
										? el(
												Button,
												{ onClick: onRemoveImage, variant: 'link', isDestructive: true },
												__( 'Remove Photo', 'mokshya' )
										  )
										: null
								);
							},
						} )
					),
					el(
						'div',
						{ className: 'team-member-card__body' },
						el( RichText, {
							tagName: 'h3',
							className: 'team-member-card__name',
							value: attributes.name,
							onChange: function ( value ) {
								setAttributes( { name: value } );
							},
							placeholder: __( 'Name', 'mokshya' ),
							allowedFormats: [ 'core/bold', 'core/italic' ],
						} ),
						el( RichText, {
							tagName: 'p',
							className: 'team-member-card__role',
							value: attributes.role,
							onChange: function ( value ) {
								setAttributes( { role: value } );
							},
							placeholder: __( 'Role / Title', 'mokshya' ),
							allowedFormats: [ 'core/bold', 'core/italic' ],
						} ),
						attributes.showBio
							? el( RichText, {
									tagName: 'p',
									className: 'team-member-card__bio',
									value: attributes.bio,
									onChange: function ( value ) {
										setAttributes( { bio: value } );
									},
									placeholder: __( 'Short bio', 'mokshya' ),
									allowedFormats: [ 'core/bold', 'core/italic', 'core/link' ],
							  } )
							: null,
						attributes.showSocial && socialLinks.length
							? el(
									'div',
									{ className: 'team-member-card__social' },
									socialLinks.map( function ( link, index ) {
										return el(
											'span',
											{
												className: 'team-member-card__social-link',
												key: index,
												title: ( attributes.name || __( 'Team member', 'mokshya' ) ) + ' ' + __( 'on', 'mokshya' ) + ' ' + platformLabel( link.platform ),
											},
											renderSocialIcon( link.platform )
										);
									} )
							  )
							: null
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
