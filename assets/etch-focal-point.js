( function () {
	'use strict';

	const { __ } = wp.i18n;
	const center = { x: 0.5, y: 0.5 };
	const className = /^-?[_a-zA-Z][_a-zA-Z0-9-]*$/;
	let dialog = null;

	function element( parent, tag, content = '' ) {
		const node = document.createElement( tag );
		node.textContent = content;
		parent.append( node );
		return node;
	}

	function coordinates( value ) {
		const match = /^([0-9.]+)%\s+([0-9.]+)%$/.exec( value.trim() );
		if ( ! match ) return null;
		const x = Number( match[ 1 ] ) / 100;
		const y = Number( match[ 2 ] ) / 100;
		return x >= 0 && x <= 1 && y >= 0 && y <= 1 ? { x, y } : null;
	}

	// Find top-level declarations without touching nested rules, strings or comments.
	function positionDeclarations( css ) {
		let start = 0;
		let groups = 0;
		let blocks = 0;
		const positions = [];
		const tokens = /\/\*[\s\S]*?\*\/|"(?:\\[\s\S]|[^"\\])*"|'(?:\\[\s\S]|[^'\\])*'|\\[\s\S]|[(){}\[\];]|$/g;
		for ( const token of css.matchAll( tokens ) ) {
			const mark = token[ 0 ];
			if ( mark === '(' || mark === '[' ) groups++;
			if ( mark === ')' || mark === ']' ) groups--;
			if ( groups ) continue;
			if ( mark === '{' ) blocks++;
			if ( mark === '}' && --blocks === 0 ) start = token.index + 1;
			if ( blocks || ( mark !== ';' && mark !== '' ) ) continue;
			const declaration = css.slice( start, token.index );
			const prefix = /^(?:(?:\s+)|(?:\/\*[\s\S]*?\*\/))*object-position\s*:/i.exec( declaration );
			if ( prefix ) {
				const valueStart = start + prefix[ 0 ].length;
				const value = css.slice( valueStart, token.index ).trim();
				const important = /\s*!\s*important\s*$/i.exec( value );
				positions.push( { valueStart, end: token.index, value: important ? value.slice( 0, important.index ) : value, important: Boolean( important ) } );
			}
			start = token.index + 1;
		}
		return positions.findLast( ( item ) => item.important ) || positions.at( -1 );
	}

	function writePosition( css, value ) {
		const declaration = positionDeclarations( css );
		if ( ! declaration ) return `object-position: ${ value };\n${ css }`;
		return css.slice( 0, declaration.valueStart ) + ` ${ value }${ declaration.important ? ' !important' : '' }` + css.slice( declaration.end );
	}

	function selectedImage( api ) {
		const id = api?.blocks?.getSelectedId?.();
		if ( ! id ) return null;
		try {
			const block = api.blocks.getJson( id );
			return block.type === 'etch/dynamic-image' || block.tag === 'img' ? block : null;
		} catch {
			return null;
		}
	}

	function canvasImage( id ) {
		const frame = document.querySelector( 'iframe[title="Etch Iframe"]' );
		const node = frame?.contentDocument?.querySelector( `[data-etch-id="${ CSS.escape( id ) }"]` );
		return node?.matches( 'img' ) ? node : node?.querySelector( 'img' );
	}

	async function imageSource( block ) {
		const image = canvasImage( block.id );
		const rendered = image?.currentSrc || image?.src;
		const mediaId = String( block.attributes?.mediaId ?? '' );
		if ( /^[1-9]\d*$/.test( mediaId ) ) {
			try {
				const media = await wp.apiFetch( { path: `/wp/v2/media/${ mediaId }?_fields=source_url,media_details,uplink_focal_point` } );
				return { url: media.media_details?.sizes?.large?.source_url || media.source_url || rendered, point: media.uplink_focal_point };
			} catch {
				return { url: rendered };
			}
		}
		const src = block.attributes?.src;
		return { url: rendered || ( typeof src === 'string' && ! src.includes( '{' ) ? src : '' ) };
	}

	function styleChoices( api, block ) {
		const classes = new Set( String( block.attributes?.class ?? '' ).split( /\s+/ ) );
		const attached = new Set( block.styles ?? [] );
		return api.styles.list().filter( ( style ) =>
			style.selector.startsWith( '.' ) && className.test( style.selector.slice( 1 ) ) &&
			( attached.has( style.id ) || classes.has( style.selector.slice( 1 ) ) )
		);
	}

	function showPicker( api, block, source, body, status ) {
		const styles = styleChoices( api, block );
		const targetLabel = element( body, 'label', __( 'CSS class', 'media-bridge-for-etch' ) );
		const target = element( targetLabel, 'select' );
		target.setAttribute( 'aria-label', __( 'CSS class', 'media-bridge-for-etch' ) );
		for ( const style of styles ) {
			element( target, 'option', style.selector ).value = style.id;
		}
		element( target, 'option', __( 'Choose or create another class', 'media-bridge-for-etch' ) ).value = '';
		target.value = ( styles.find( ( style ) => positionDeclarations( style.css ?? '' ) ) || styles[ 0 ] )?.id ?? '';
		const nameLabel = element( body, 'label', __( 'Class name', 'media-bridge-for-etch' ) );
		const name = element( nameLabel, 'input' );
		name.setAttribute( 'aria-label', __( 'Class name', 'media-bridge-for-etch' ) );
		name.placeholder = 'hero-image';
		element( body, 'p', __( 'Changes to an existing class apply wherever that class is used.', 'media-bridge-for-etch' ) );
		const chosenPoint = () => {
			const value = positionDeclarations( styles.find( ( style ) => style.id === target.value )?.css ?? '' )?.value;
			return ( value && coordinates( value ) ) || source.point || center;
		};
		let point = chosenPoint();
		let adjusted = false;
		const picker = window.uplinkFocalPoint.mount( body, {
			url: source.url,
			point,
			fallback: source.point || center,
			resetLabel: __( 'Use image default', 'media-bridge-for-etch' ),
			change: ( next ) => {
				point = next || source.point || center;
				adjusted = true;
				status.textContent = '';
			},
		} );
		const apply = element( picker.actions, 'button', __( 'Add to CSS', 'media-bridge-for-etch' ) );
		apply.type = 'button';
		apply.className = 'uplink-etch-focal-apply';
		function updateTarget() {
			nameLabel.hidden = Boolean( target.value );
			name.required = ! target.value;
			if ( ! adjusted ) {
				point = chosenPoint();
				picker.sync( point );
			}
		}
		target.addEventListener( 'change', updateTarget );
		updateTarget();

		apply.addEventListener( 'click', () => {
			const current = selectedImage( api );
			if ( current?.id !== block.id || current.attributes?.mediaId !== block.attributes?.mediaId || current.attributes?.src !== block.attributes?.src ) {
				status.textContent = __( 'The selected image changed. Reopen the focal point picker.', 'media-bridge-for-etch' );
				return;
			}
			const classInput = name.value.trim().replace( /^\./, '' );
			if ( ! target.value && ! className.test( classInput ) ) {
				status.textContent = __( 'Enter a CSS class name, such as hero-image.', 'media-bridge-for-etch' );
				name.focus();
				return;
			}
			try {
				const existing = api.styles.list().find( ( style ) =>
					target.value ? style.id === target.value : style.selector === `.${ classInput }`
				);
				if ( target.value && ! existing ) {
					status.textContent = __( 'The selected class is no longer available.', 'media-bridge-for-etch' );
					return;
				}
				const position = window.uplinkFocalPoint.position( point );
				const css = writePosition( existing?.css ?? '', position );
				const selector = existing?.selector ?? `.${ classInput }`;
				if ( ! existing ) {
					api.styles.create( selector, css );
				} else if ( css !== existing.css ) {
					api.styles.update( existing.id, { css } );
				}
				const appliedClass = selector.slice( 1 );
				if ( ! String( current.attributes?.class ?? '' ).split( /\s+/ ).includes( appliedClass ) ) {
					api.blocks.addClass( block.id, appliedClass );
				}
				dialog.close();
			} catch {
				status.textContent = __( 'Etch could not update the class.', 'media-bridge-for-etch' );
			}
		} );
	}

	function positionPicker( popup, header, trigger ) {
		const mediaControl = document.querySelector( '.etch-media-upload__preview-button' );
		const anchor = mediaControl?.getClientRects().length ? mediaControl : trigger;
		const gap = 12;
		let moved = false;
		let drag = null;

		function place( left, top ) {
			const { width, height } = popup.getBoundingClientRect();
			const maxLeft = Math.max( gap, document.documentElement.clientWidth - width - gap );
			const maxTop = Math.max( gap, window.innerHeight - height - gap );
			popup.style.left = `${ Math.min( maxLeft, Math.max( gap, left ) ) }px`;
			popup.style.top = `${ Math.min( maxTop, Math.max( gap, top ) ) }px`;
		}

		function refresh() {
			const bounds = popup.getBoundingClientRect();
			const target = anchor?.isConnected ? anchor.getBoundingClientRect() : null;
			if ( moved || ! target ) {
				place( bounds.left, bounds.top );
				return;
			}
			const left = target.left - bounds.width - gap;
			place( left >= gap ? left : target.right + gap, target.top );
		}

		header.addEventListener( 'pointerdown', ( event ) => {
			if ( event.button !== 0 || event.target.closest( 'button' ) ) return;
			const bounds = popup.getBoundingClientRect();
			drag = { id: event.pointerId, x: event.clientX - bounds.left, y: event.clientY - bounds.top };
			header.setPointerCapture( drag.id );
			header.classList.add( 'is-dragging' );
			event.preventDefault();
		} );
		header.addEventListener( 'pointermove', ( event ) => {
			if ( drag?.id !== event.pointerId ) return;
			moved = true;
			place( event.clientX - drag.x, event.clientY - drag.y );
		} );
		header.addEventListener( 'lostpointercapture', () => {
			drag = null;
			header.classList.remove( 'is-dragging' );
		} );

		const observer = new ResizeObserver( refresh );
		observer.observe( popup );
		window.addEventListener( 'resize', refresh );
		popup.addEventListener( 'close', () => {
			observer.disconnect();
			window.removeEventListener( 'resize', refresh );
		}, { once: true } );
		refresh();
	}

	async function openPicker( trigger ) {
		if ( dialog?.open ) return;
		const api = window.etch;
		dialog = element( document.body, 'dialog' );
		dialog.className = 'uplink-etch-focal-dialog';
		dialog.dataset.colorScheme = api?.ui?.getColorScheme?.() ?? 'light';
		const header = element( dialog, 'header' );
		const title = element( header, 'h2', __( 'Image focal point', 'media-bridge-for-etch' ) );
		title.id = 'uplink-etch-focal-title';
		dialog.setAttribute( 'aria-labelledby', title.id );
		const close = element( header, 'button', __( 'Close', 'media-bridge-for-etch' ) );
		close.type = 'button';
		const body = element( dialog, 'div' );
		const status = element( dialog, 'p' );
		status.setAttribute( 'role', 'status' );
		const opened = dialog;
		close.addEventListener( 'click', () => opened.close() );
		opened.addEventListener( 'close', () => {
			opened.remove();
			if ( dialog === opened ) dialog = null;
			if ( trigger?.isConnected ) trigger.focus( { preventScroll: true } );
		} );
		opened.addEventListener( 'keydown', ( event ) => {
			if ( event.key !== 'Escape' ) return;
			event.stopPropagation();
			opened.close();
		} );
		opened.show();
		positionPicker( opened, header, trigger );
		const block = selectedImage( api );
		if ( ! block ) {
			status.textContent = __( 'Select an Image or Dynamic Image in Etch first.', 'media-bridge-for-etch' );
			return;
		}
		status.textContent = __( 'Loading image…', 'media-bridge-for-etch' );
		const source = await imageSource( block );
		if ( ! opened.open ) return;
		if ( ! source.url ) {
			status.textContent = __( 'Etch has no rendered image to preview. Set the image source first.', 'media-bridge-for-etch' );
			return;
		}
		status.textContent = '';
		showPicker( api, block, source, body, status );
	}

	function addImageControl() {
		// Place the shortcut next to the selected image’s native Attributes control.
		const button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'uplink-etch-focal-element-control';
		button.textContent = __( 'Focal Point', 'media-bridge-for-etch' );
		button.addEventListener( 'click', () => openPicker( button ) );

		let scheduled = false;
		function refresh() {
			scheduled = false;
			const anchor = document.querySelector( '.etch-html-block-properties__add-attributes .add-attributes-btn' );
			if ( ! anchor || ! selectedImage( window.etch ) ) {
				if ( button.isConnected ) button.remove();
				return;
			}
			if ( anchor.nextElementSibling !== button ) anchor.after( button );
		}
		new MutationObserver( () => {
			if ( scheduled ) return;
			scheduled = true;
			requestAnimationFrame( refresh );
		} ).observe( document.body, { childList: true, subtree: true } );
		refresh();
	}

	addImageControl();
}() );
