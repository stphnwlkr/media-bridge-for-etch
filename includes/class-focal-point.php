<?php
namespace UplinkPress\MediaBridgeForEtch;

final class Focal_Point {
	// Shared with Media Focus Point so existing attachment coordinates carry over.
	private const ATTACHMENT = 'bg_pos_desktop';
	private const FEATURED = 'featured_image_focal_point';

	public function __construct() {
		add_action( 'init', array( $this, 'register_meta' ), 20 );
		add_action( 'enqueue_block_assets', array( $this, 'render_assets' ), 1 );
		add_action( 'enqueue_block_editor_assets', array( $this, 'editor_assets' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'etch_builder_assets' ), 120 );
		add_action( 'wp_ajax_uplink_image_focal_point', array( $this, 'save_attachment' ) );
		add_filter( 'wp_get_attachment_image_attributes', array( $this, 'image_attributes' ), 20, 2 );
		add_filter( 'render_block_core/image', array( $this, 'image_block' ), 20, 2 );
		add_filter( 'post_thumbnail_html', array( $this, 'thumbnail_html' ), 20, 3 );
		add_filter( 'render_block_core/media-text', array( $this, 'media_text' ), 20, 3 );
		add_filter( 'etch/dynamic_data/post', array( $this, 'etch_post_data' ), 30, 2 );
		add_filter( 'render_block_etch/dynamic-image', array( $this, 'etch_image' ), 20, 3 );
		foreach ( array( 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ) as $hook ) {
			add_action( $hook, array( $this, 'featured_image_changed' ), 10, 3 );
		}
	}

	public static function enabled(): bool {
		return ! empty( Plugin::settings()['image_focal_point'] );
	}

	public function register_meta(): void {
		// Use the shared MRW coordinates without its competing inline declarations.
		remove_filter( 'post_thumbnail_html', 'MRW\FeaturedImageFocalPoint\post_thumbnail_focal_point', 10 );
		remove_filter( 'render_block_core/media-text', 'MRW\FeaturedImageFocalPoint\media_text_focal_point', 10 );

		$coordinate = array( 'type' => 'number', 'minimum' => 0, 'maximum' => 1 );
		if ( ! registered_meta_key_exists( 'post', self::FEATURED ) ) {
			register_post_meta( '', self::FEATURED, array(
				'type' => 'object',
				'single' => true,
				'show_in_rest' => array( 'schema' => array(
					'type' => 'object',
					'properties' => array( 'x' => $coordinate, 'y' => $coordinate ),
					'required' => array( 'x', 'y' ),
					'additionalProperties' => false,
				) ),
			) );
		}

		register_rest_field( 'attachment', 'uplink_focal_point', array(
			'get_callback' => static fn( array $media ) => self::attachment( (int) $media['id'] ),
			'schema' => array( 'type' => array( 'object', 'null' ), 'context' => array( 'view', 'edit', 'embed' ) ),
		) );

		foreach ( get_post_types_by_support( 'thumbnail' ) as $post_type ) {
			add_post_type_support( $post_type, 'custom-fields' );
		}
	}

	// Core REST saves the featured attachment before writing post meta, so a new
	// focal point included in the same save is applied to the new attachment.
	public function featured_image_changed( mixed $meta_id, int $post_id, string $key ): void {
		if ( '_thumbnail_id' === $key ) {
			delete_post_meta( $post_id, self::FEATURED );
		}
	}

	private static function normalize( mixed $point ): ?array {
		if ( ! is_array( $point ) || ! is_numeric( $point['x'] ?? null ) || ! is_numeric( $point['y'] ?? null ) ) {
			return null;
		}
		$x = (float) $point['x'];
		$y = (float) $point['y'];
		return is_finite( $x ) && is_finite( $y ) && $x >= 0 && $x <= 1 && $y >= 0 && $y <= 1
			? array( 'x' => $x, 'y' => $y )
			: null;
	}

	public static function attachment( int $id ): ?array {
		$stored = get_post_meta( $id, self::ATTACHMENT, true );
		if ( ! is_string( $stored ) || ! preg_match( '/^([0-9]+(?:\.[0-9]+)?)%\s+([0-9]+(?:\.[0-9]+)?)%$/D', trim( $stored ), $match ) ) {
			return null;
		}
		return self::normalize( array( 'x' => round( (float) $match[1] / 100, 7 ), 'y' => round( (float) $match[2] / 100, 7 ) ) );
	}

	public static function featured( int $post_id ): ?array {
		$id = (int) get_post_thumbnail_id( $post_id );
		return $id ? ( self::normalize( get_post_meta( $post_id, self::FEATURED, true ) ) ?? self::attachment( $id ) ) : null;
	}

	public static function position( ?array $point ): string {
		return $point ? round( $point['x'] * 100, 5 ) . '% ' . round( $point['y'] * 100, 5 ) . '%' : '';
	}

	public function render_assets(): void {
		wp_enqueue_style( 'uplink-mbe-focal-defaults', UPLINK_MBE_URL . 'assets/focal-defaults.css', array(), (string) filemtime( UPLINK_MBE_PATH . 'assets/focal-defaults.css' ) );
	}

	public static function library_assets(): void {
		$version = (string) filemtime( UPLINK_MBE_PATH . 'assets/focal-point.js' );
		wp_enqueue_script( 'uplink-mbe-focal-point', UPLINK_MBE_URL . 'assets/focal-point.js', array( 'wp-i18n' ), $version, true );
		wp_enqueue_style( 'uplink-mbe-focal-point', UPLINK_MBE_URL . 'assets/focal-point.css', array(), (string) filemtime( UPLINK_MBE_PATH . 'assets/focal-point.css' ) );
	}

	public function editor_assets(): void {
		self::library_assets();
		$dependencies = array( 'uplink-mbe-focal-point', 'wp-data', 'wp-core-data', 'wp-element', 'wp-components', 'wp-hooks', 'wp-editor' );
		if ( wp_script_is( 'mrw-focal-point-picker', 'enqueued' ) ) {
			$dependencies[] = 'mrw-focal-point-picker';
		}
		wp_enqueue_script( 'uplink-mbe-featured-focal-point', UPLINK_MBE_URL . 'assets/featured-focal-point.js', $dependencies, (string) filemtime( UPLINK_MBE_PATH . 'assets/featured-focal-point.js' ), true );
	}

	public function etch_builder_assets(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only detects the current builder screen.
		$mode = isset( $_GET['etch'] ) && is_string( $_GET['etch'] ) ? sanitize_text_field( wp_unslash( $_GET['etch'] ) ) : '';
		if ( 'magic' !== $mode || ! is_front_page() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		self::library_assets();
		$handle = 'uplink-mbe-etch-focal-point';
		wp_enqueue_style( $handle, UPLINK_MBE_URL . 'assets/etch-focal-point.css', array( 'uplink-mbe-focal-point' ), (string) filemtime( UPLINK_MBE_PATH . 'assets/etch-focal-point.css' ) );
		wp_enqueue_script( $handle, UPLINK_MBE_URL . 'assets/etch-focal-point.js', array( 'uplink-mbe-focal-point', 'wp-api-fetch' ), (string) filemtime( UPLINK_MBE_PATH . 'assets/etch-focal-point.js' ), true );
	}

	public static function attachment_data( int $id ): array {
		return array(
			'point' => self::attachment( $id ),
			'preview' => wp_get_attachment_image_url( $id, 'large' ) ?: wp_get_attachment_url( $id ),
			'nonce' => wp_create_nonce( 'uplink_focal_point_' . $id ),
		);
	}

	public function save_attachment(): void {
		$id = isset( $_POST['id'] ) ? absint( $_POST['id'] ) : 0;
		check_ajax_referer( 'uplink_focal_point_' . $id );
		if ( ! wp_attachment_is_image( $id ) || ! current_user_can( 'edit_post', $id ) ) {
			wp_send_json_error( null, 403 );
		}
		$raw = isset( $_POST['point'] ) && is_string( $_POST['point'] ) ? sanitize_text_field( wp_unslash( $_POST['point'] ) ) : '';
		$point = self::normalize( json_decode( $raw, true ) );
		if ( ! $point && 'null' !== $raw ) {
			wp_send_json_error( null, 400 );
		}
		if ( $point ) {
			$point = array_map( static fn( float $axis ) => round( $axis, 3 ), $point );
			update_post_meta( $id, self::ATTACHMENT, self::position( $point ) );
		} else {
			delete_post_meta( $id, self::ATTACHMENT );
		}
		if ( self::attachment( $id ) !== $point ) {
			wp_send_json_error( null, 500 );
		}
		wp_send_json_success( $point );
	}

	private static function fallback_style( string $style, string $position ): string {
		$style = preg_replace( '/(^|;)\s*--uplink-focal-position\s*:[^;]*/i', '$1', $style );
		$style = rtrim( $style, '; ' );
		return $style . ( '' === $style ? '' : '; ' ) . '--uplink-focal-position: ' . $position . ';';
	}

	private static function without_legacy_position( string $style, int $attachment_id ): string {
		$stored = get_post_meta( $attachment_id, self::ATTACHMENT, true );
		if ( ! is_string( $stored ) || '50% 50%' === trim( $stored ) || ! self::attachment( $attachment_id ) ) {
			return $style;
		}
		$declaration = 'object-position: ' . $stored . ';';
		return str_ends_with( $style, $declaration ) ? rtrim( substr( $style, 0, -strlen( $declaration ) ) ) : $style;
	}

	public function image_attributes( array $attributes, \WP_Post $attachment ): array {
		$position = $attributes['data-uplink-focal-position'] ?? self::position( self::attachment( $attachment->ID ) );
		if ( ! $position ) {
			return $attributes;
		}
		$style = $attributes['style'] ?? '';
		if ( function_exists( 'wpcmfp_filter_gallery_img_attributes' ) && preg_match( '/(?:^|\s)media-focus-point(?:\s|$)/', $attributes['class'] ?? '' ) ) {
			$style = self::without_legacy_position( $style, $attachment->ID );
			unset( $attributes['data-wpcmfp-focus-point'] );
		}
		unset( $attributes['data-uplink-focal-position'] );
		$attributes['style'] = self::fallback_style( $style, $position );
		return $attributes;
	}

	public function image_block( string $html, array $block ): string {
		if ( isset( $block['attrs']['focalPoint'] ) ) {
			return $html;
		}
		$id = (int) ( $block['attrs']['id'] ?? 0 );
		return $id ? self::image_html( $html, self::position( self::attachment( $id ) ), false, $id ) : $html;
	}

	public function thumbnail_html( string $html, int $post_id, int $attachment_id ): string {
		if ( (int) get_post_thumbnail_id( $post_id ) !== $attachment_id ) {
			return $html;
		}
		return self::image_html( $html, self::position( self::featured( $post_id ) ) );
	}

	public function etch_post_data( array $data, int $post_id ): array {
		$point = 'attachment' === get_post_type( $post_id ) ? self::attachment( $post_id ) : self::featured( $post_id );
		if ( $point && is_array( $data['image'] ?? null ) ) {
			$data['image']['focalPosition'] = self::position( $point );
		}
		return $data;
	}

	public function etch_image( string $html, array $block, \WP_Block $instance ): string {
		$provider = \Etch\Blocks\Global\DynamicContent\DynamicContextProvider::class;
		$processor = \Etch\Blocks\Global\Utilities\DynamicContentProcessor::class;
		$raw = $block['attrs']['attributes'] ?? array();
		$media_id = $raw['mediaId'] ?? '';
		if ( ! is_scalar( $media_id ) || ! is_callable( array( $provider, 'get_sources_for_wp_block' ) ) || ! is_callable( array( $processor, 'resolve_attributes' ) ) ) {
			return $html;
		}
		$attributes = array( 'id' => (string) $media_id );
		$source = $media_id ?: ( $raw['src'] ?? '' );
		if ( is_string( $source ) && preg_match( '/^\{([a-zA-Z_][\w.]*)\.(?:image\.(?:id|url)|featuredImage|thumbnail)\}$/D', $source, $match ) ) {
			$attributes['postId'] = '{' . $match[1] . '.id}';
		}
		if ( is_numeric( $media_id ) ) {
			return self::image_html( $html, self::position( self::attachment( (int) $media_id ) ) );
		}
		if ( ! $media_id && ! isset( $attributes['postId'] ) ) {
			return $html;
		}
		$resolved = $processor::resolve_attributes( $attributes, array( 'sources' => $provider::get_sources_for_wp_block( $instance ) ) );
		$id = $resolved['id'] ?? '';
		$post_id = $resolved['postId'] ?? '';
		if ( is_numeric( $post_id ) && ( ! $media_id || (int) get_post_thumbnail_id( (int) $post_id ) === (int) $id ) ) {
			$position = self::position( self::featured( (int) $post_id ) );
		} else {
			$position = is_numeric( $id ) ? self::position( self::attachment( (int) $id ) ) : '';
		}
		return self::image_html( $html, $position );
	}

	public function media_text( string $html, array $block, \WP_Block $instance ): string {
		if ( empty( $block['attrs']['useFeaturedImage'] ) || isset( $block['attrs']['focalPoint'] ) ) {
			return $html;
		}
		return self::image_html( $html, self::position( self::featured( (int) ( $instance->context['postId'] ?? 0 ) ) ), true );
	}

	private static function image_html( string $html, string $position, bool $media_text = false, int $legacy_attachment_id = 0 ): string {
		if ( ! $position ) {
			return $html;
		}
		$tag = new \WP_HTML_Tag_Processor( $html );
		if ( $media_text && ! $tag->next_tag( array( 'tag_name' => 'FIGURE', 'class_name' => 'wp-block-media-text__media' ) ) ) {
			return $html;
		}
		if ( ! $tag->next_tag( 'IMG' ) ) {
			return $html;
		}
		$style = (string) $tag->get_attribute( 'style' );
		if ( $media_text && 'object-position:50% 50%;' === $style ) {
			$style = '';
		}
		if ( $legacy_attachment_id && function_exists( 'wpcmfp_get_block_focal_point_position' ) && $tag->has_class( 'media-focus-point' ) ) {
			$style = self::without_legacy_position( $style, $legacy_attachment_id );
		}
		$tag->set_attribute( 'style', self::fallback_style( $style, $position ) );
		return $tag->get_updated_html();
	}
}
