( function () {
	'use strict';

	const { __ } = wp.i18n;
	const center = { x: 0.5, y: 0.5 };
	const position = ( point ) => `${ Math.round( point.x * 1000 ) / 10 }% ${ Math.round( point.y * 1000 ) / 10 }%`;

	function add( parent, tag, text, className ) {
		const element = document.createElement( tag );
		element.textContent = text;
		if ( className ) element.className = className;
		parent.append( element );
		return element;
	}

	function mount( root, options ) {
		let point = options.point;
		let dragging = null;
		const fallback = options.fallback || center;
		const picker = add( root, 'div', '', 'uplink-focal-picker' );
		const source = add( picker, 'button', '', 'uplink-focal-source' );
		source.type = 'button';
		const image = add( source, 'img', '' );
		image.src = options.url;
		image.alt = '';
		image.draggable = false;
		const marker = add( source, 'span', '', 'uplink-focal-marker' );
		marker.setAttribute( 'aria-hidden', 'true' );
		const previewControl = add( picker, 'label', '', 'uplink-focal-preview-control' );
		add( previewControl, 'span', __( 'Crop preview aspect ratio', 'media-bridge-for-etch' ) );
		const ratio = add( previewControl, 'select', '' );
		for ( const [ width, height ] of [ [ 1, 1 ], [ 4, 3 ], [ 3, 2 ], [ 16, 9 ], [ 4, 5 ] ] ) {
			const option = add( ratio, 'option', `${ width }:${ height }` );
			option.value = `${ width } / ${ height }`;
		}
		ratio.value = '16 / 9';
		const preview = add( picker, 'img', '', 'uplink-focal-preview' );
		preview.src = options.url;
		preview.alt = '';
		ratio.addEventListener( 'change', () => {
			preview.style.aspectRatio = ratio.value;
		} );
		const coordinates = add( picker, 'div', '', 'uplink-focal-coordinates' );
		const inputs = {};
		for ( const [ axis, text ] of [ [ 'x', __( 'Left', 'media-bridge-for-etch' ) ], [ 'y', __( 'Top', 'media-bridge-for-etch' ) ] ] ) {
			const label = add( coordinates, 'label', '' );
			add( label, 'span', `${ text } (%)` );
			const input = add( label, 'input', '' );
			input.type = 'number';
			input.min = '0';
			input.max = '100';
			input.step = '0.1';
			input.addEventListener( 'change', () => {
				if ( Number.isFinite( input.valueAsNumber ) ) {
					change( { ...( point || fallback ), [ axis ]: clamp( input.valueAsNumber / 100 ) } );
				} else {
					paint();
				}
			} );
			inputs[ axis ] = input;
		}
		const actions = add( picker, 'div', '', 'uplink-focal-actions' );
		const reset = add( actions, 'button', options.resetLabel, 'button' );
		reset.type = 'button';

		function paint() {
			const current = point || fallback;
			marker.style.left = `${ current.x * 100 }%`;
			marker.style.top = `${ current.y * 100 }%`;
			preview.style.objectPosition = position( current );
			inputs.x.value = String( Math.round( current.x * 1000 ) / 10 );
			inputs.y.value = String( Math.round( current.y * 1000 ) / 10 );
			source.setAttribute( 'aria-label', `${ __( 'Focal point. Use arrow keys to move it.', 'media-bridge-for-etch' ) } ${ position( current ) }` );
			reset.disabled = ! point;
		}

		function change( next ) {
			point = next;
			paint();
			options.change( next );
		}

		const clamp = ( value ) => Math.round( Math.min( 1, Math.max( 0, value ) ) * 1000 ) / 1000;
		function move( event ) {
			const bounds = image.getBoundingClientRect();
			if ( bounds.width && bounds.height ) {
				point = {
					x: clamp( ( event.clientX - bounds.left - dragging.offsetX ) / bounds.width ),
					y: clamp( ( event.clientY - bounds.top - dragging.offsetY ) / bounds.height ),
				};
				paint();
			}
		}

		source.addEventListener( 'dragstart', ( event ) => event.preventDefault() );
		source.addEventListener( 'pointerdown', ( event ) => {
			if ( event.button !== 0 || dragging ) return;
			event.preventDefault();
			source.focus( { preventScroll: true } );
			const markerBounds = marker.getBoundingClientRect();
			const onMarker = event.target === marker;
			dragging = {
				id: event.pointerId,
				original: point,
				offsetX: onMarker ? event.clientX - ( markerBounds.left + markerBounds.width / 2 ) : 0,
				offsetY: onMarker ? event.clientY - ( markerBounds.top + markerBounds.height / 2 ) : 0,
			};
			source.setPointerCapture( dragging.id );
			source.classList.add( 'is-dragging' );
			if ( ! onMarker ) move( event );
		} );
		source.addEventListener( 'pointermove', ( event ) => {
			if ( dragging?.id === event.pointerId ) move( event );
		} );
		source.addEventListener( 'pointerup', ( event ) => {
			if ( dragging?.id !== event.pointerId ) return;
			move( event );
			dragging = null;
			source.classList.remove( 'is-dragging' );
			change( point );
		} );
		function cancelDrag( event ) {
			if ( dragging?.id !== event.pointerId ) return;
			point = dragging.original;
			dragging = null;
			source.classList.remove( 'is-dragging' );
			paint();
		}
		source.addEventListener( 'pointercancel', cancelDrag );
		source.addEventListener( 'lostpointercapture', cancelDrag );
		source.addEventListener( 'keydown', ( event ) => {
			const offsets = { ArrowLeft: [ -1, 0 ], ArrowRight: [ 1, 0 ], ArrowUp: [ 0, -1 ], ArrowDown: [ 0, 1 ] };
			const offset = offsets[ event.key ];
			if ( ! offset ) return;
			event.preventDefault();
			event.stopPropagation();
			const current = point || fallback;
			const step = event.shiftKey ? 0.1 : 0.01;
			change( { x: clamp( current.x + offset[ 0 ] * step ), y: clamp( current.y + offset[ 1 ] * step ) } );
		} );
		reset.addEventListener( 'click', () => change( null ) );
		paint();
		return {
			actions,
			sync( next ) {
				point = next;
				paint();
			},
		};
	}

	function library( root, media, ajaxUrl ) {
		const data = media.focalPoint;
		let saved = data.point;
		let draft = saved;
		let pending = false;
		add( root, 'p', __( 'Click the image or drag the marker to set its focal point.', 'media-bridge-for-etch' ) );
		const { actions } = mount( root, {
			url: data.preview,
			point: saved,
			resetLabel: __( 'Reset to center', 'media-bridge-for-etch' ),
			change: ( point ) => {
				draft = point;
				update();
			},
		} );
		const save = add( actions, 'button', __( 'Save focal point', 'media-bridge-for-etch' ), 'button button-primary' );
		save.type = 'button';
		const status = add( actions, 'span', '' );
		status.setAttribute( 'role', 'status' );
		function update() {
			save.disabled = pending || JSON.stringify( draft ) === JSON.stringify( saved );
		}
		save.addEventListener( 'click', async () => {
			const submitted = draft;
			pending = true;
			status.textContent = '';
			update();
			try {
				const response = await fetch( ajaxUrl, {
					method: 'POST',
					body: new URLSearchParams( {
						action: 'uplink_image_focal_point',
						id: media.id,
						_ajax_nonce: data.nonce,
						point: JSON.stringify( submitted ),
					} ),
				} );
				const result = await response.json();
				if ( ! response.ok || ! result.success ) throw new Error();
				saved = result.data;
				data.point = saved;
				status.textContent = __( 'Focal point saved.', 'media-bridge-for-etch' );
			} catch {
				status.textContent = __( 'Focal point could not be saved.', 'media-bridge-for-etch' );
			} finally {
				pending = false;
				update();
			}
		} );
		update();
	}

	window.uplinkFocalPoint = { mount, library, position };
}() );
