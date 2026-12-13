( function () {
	'use strict';

	const { __ } = wp.i18n;
	const { createElement, useEffect, useRef } = wp.element;
	const { useSelect, dispatch } = wp.data;
	const { PanelBody } = wp.components;
	const metaKey = 'featured_image_focal_point';

	function Picker( { media, point } ) {
		const root = useRef();
		const control = useRef();
		const initial = useRef( point );
		initial.current = point;
		const url = media.media_details?.sizes?.large?.source_url || media.source_url;
		const fallback = media.uplink_focal_point;

		useEffect( () => {
			const container = root.current;
			control.current = window.uplinkFocalPoint.mount( container, {
				url,
				point: initial.current,
				fallback,
				resetLabel: __( 'Use image default', 'media-bridge-for-etch' ),
				change: ( next ) => dispatch( 'core/editor' ).editPost( { meta: { [ metaKey ]: next } } ),
			} );
			return () => {
				control.current = null;
				container.replaceChildren();
			};
		}, [ url, fallback?.x, fallback?.y ] );

		useEffect( () => control.current?.sync( point ), [ point ] );
		return createElement( 'div', { ref: root } );
	}

	function withFocalPoint( FeaturedImage ) {
		return function FeaturedImageWithFocalPoint( props ) {
			const previousImage = useRef();
			const { id, media, meta } = useSelect( ( select ) => {
				const editor = select( 'core/editor' );
				const id = editor.getEditedPostAttribute( 'featured_media' );
				return {
					id,
					media: id ? select( 'core' ).getMedia( id ) : null,
					meta: editor.getEditedPostAttribute( 'meta' ),
				};
			}, [] );

			useEffect( () => {
				if ( previousImage.current !== undefined && previousImage.current !== id && meta?.[ metaKey ] ) {
					dispatch( 'core/editor' ).editPost( { meta: { [ metaKey ]: null } } );
				}
				previousImage.current = id;
			}, [ id, meta ] );

			const original = createElement( FeaturedImage, props );
			if ( ! media?.source_url || ! meta || ! Object.hasOwn( meta, metaKey ) ) return original;
			const value = meta[ metaKey ];
			const point = typeof value?.x === 'number' && typeof value?.y === 'number' ? value : null;
			const current = point || media.uplink_focal_point;
			return createElement( 'div', {
				className: 'uplink-featured-focal-point',
				style: current ? { '--uplink-featured-position': window.uplinkFocalPoint.position( current ) } : undefined,
			},
			original,
			createElement( PanelBody, {
				title: __( 'Featured image focal point', 'media-bridge-for-etch' ),
				initialOpen: false,
			}, createElement( Picker, { key: id, media, point } ) ) );
		};
	}

	// Keep MRW's shared data and rendering hooks while using one editor control.
	wp.hooks.removeFilter( 'editor.PostFeaturedImage', 'mrw/featured-image-control' );
	wp.hooks.addFilter( 'editor.PostFeaturedImage', 'uplink/featured-image-focal-point', withFocalPoint );
}() );
