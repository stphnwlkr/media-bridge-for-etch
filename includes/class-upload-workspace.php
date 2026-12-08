<?php
namespace UplinkPress\MediaBridgeForEtch;

final class Upload_Workspace {
	private const SELECTOR = '.uplink-mbe-upload-workspace';

	/**
	 * Register Cimo's public selector filters before it localizes its settings.
	 *
	 * Cimo 1.5.0 introduced these PHP filters. Keeping the browser filters in
	 * assets() preserves compatibility with earlier Cimo releases.
	 */
	public static function register_cimo_integration(): void {
		add_filter( 'cimo/select_files/allowed_locations', array( self::class, 'allow_cimo_location' ) );
		add_filter( 'cimo/drop_zone/allowed_locations', array( self::class, 'allow_cimo_location' ) );
	}

	/** @param mixed $locations */
	public static function allow_cimo_location( $locations ): array {
		$locations = is_array( $locations ) ? $locations : array();
		if ( ! in_array( self::SELECTOR, $locations, true ) ) {
			$locations[] = self::SELECTOR;
		}
		return $locations;
	}

	/** Keep original uploads in the WordPress library, independently of collection controls. */
	public static function native_assets(): void {
		$settings = Plugin::settings();
		if ( ! current_user_can( 'upload_files' ) || ! defined( 'CIMO_FILE' ) || ( 'native' === $settings['provider'] && ! empty( $settings['default_media_screen'] ) ) ) return;
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->base, array( 'upload', 'media', 'post' ), true ) ) return;
		wp_enqueue_style( 'uplink-mbe-native-upload', UPLINK_MBE_URL . 'assets/native-upload.css', array(), UPLINK_MBE_ASSET_VERSION );
		global $pagenow;
		$dependencies = 'media-new.php' === $pagenow ? array( 'jquery', 'plupload-handlers' ) : array( 'media-views', 'jquery' );
		wp_enqueue_script( 'uplink-mbe-native-upload', UPLINK_MBE_URL . 'assets/native-upload.js', $dependencies, UPLINK_MBE_ASSET_VERSION, true );
		wp_localize_script( 'uplink-mbe-native-upload', 'uplinkMbeNativeUpload', array(
			'keepOriginals' => __( 'Keep originals', 'media-bridge-for-etch' ),
			'help' => __( 'Skip Cimo compression for this upload to preserve the original file and embedded EXIF. WordPress may still generate image sizes. Resets after the upload finishes or the dialog closes.', 'media-bridge-for-etch' ),
		) );
	}

	/** Keep shared overrides after every workspace feature loaded on this page. */
	public static function ui_assets( array $dependencies ): void {
		$handle = 'uplink-mbe-workspace-ui';
		wp_enqueue_style( $handle, UPLINK_MBE_URL . 'assets/workspace-ui.css', $dependencies, UPLINK_MBE_ASSET_VERSION );
		$registered = wp_styles()->registered[ $handle ] ?? null;
		if ( $registered ) {
			$registered->deps = array_values( array_unique( array_merge( $registered->deps, $dependencies ) ) );
		}
	}

	public static function assets(): void {
		static $enqueued = false;
		if ( $enqueued ) return;
		$enqueued = true;
		// Cimo 1.5.0 can be loaded explicitly on frontend upload screens.
		if ( ! is_admin() && function_exists( 'cimo_enqueue_assets' ) ) {
			cimo_enqueue_assets();
		}
		// Cimo releases before 1.5.0 expose only the browser-side filters.
		wp_enqueue_script( 'wp-hooks' );
		wp_add_inline_script( 'wp-hooks', "['cimo.selectFiles.allowedLocations', 'cimo.dropZone.allowedLocations'].forEach(function (hook) { wp.hooks.addFilter(hook, 'uplink-media-bridge/upload-workspace', function (locations) { locations = Array.isArray(locations) ? locations : []; return locations.indexOf('" . self::SELECTOR . "') === -1 ? locations.concat(['" . self::SELECTOR . "']) : locations; }); });" );
		wp_enqueue_style( 'uplink-mbe-upload-workspace', UPLINK_MBE_URL . 'assets/media-modal.css', array(), UPLINK_MBE_ASSET_VERSION );
		self::ui_assets( array( 'uplink-mbe-upload-workspace' ) );
		wp_enqueue_script( 'uplink-mbe-upload-workspace', UPLINK_MBE_URL . 'assets/upload-workspace.js', array( 'jquery', 'wp-hooks' ), UPLINK_MBE_ASSET_VERSION, true );
		wp_localize_script( 'uplink-mbe-upload-workspace', 'uplinkMbeUploadConfig', array(
			'cimoAvailable' => defined( 'CIMO_FILE' ),
			'uploadEncoder' => isset( get_allowed_mime_types()['webp'] ) ? add_query_arg( 'ver', UPLINK_MBE_ASSET_VERSION, UPLINK_MBE_URL . 'assets/image-encode-worker.js' ) : '',
			'maxUploadBytes' => wp_max_upload_size(),
			'maxUploadSize' => size_format( wp_max_upload_size() ),
			'strings' => array(
				'acceptedFiles' => __( 'Files accepted by WordPress', 'media-bridge-for-etch' ),
				'cancelUpload' => __( 'Cancel', 'media-bridge-for-etch' ),
				'chooseFiles' => __( 'Choose files', 'media-bridge-for-etch' ),
				'clearFiles' => __( 'Clear', 'media-bridge-for-etch' ),
				'collectionCreated' => __( 'Collection created and selected.', 'media-bridge-for-etch' ),
				'collectionName' => __( 'Collection name', 'media-bridge-for-etch' ),
				'createCollection' => __( 'Create collection', 'media-bridge-for-etch' ),
				'destination' => __( 'Destination', 'media-bridge-for-etch' ),
				'dropFiles' => __( 'Drop files here', 'media-bridge-for-etch' ),
				'fileKeptOriginal' => __( 'Original will be kept', 'media-bridge-for-etch' ),
				'fileOverLimit' => __( 'Over the upload limit', 'media-bridge-for-etch' ),
				'fileReady' => __( 'Ready', 'media-bridge-for-etch' ),
				'fileWillOptimize' => __( 'Will optimize', 'media-bridge-for-etch' ),
				/* translators: %d: Number of files exceeding the upload limit. */
				'filesOverLimit' => __( '%d over limit', 'media-bridge-for-etch' ),
				/* translators: %1$d: Total files. %2$s: Combined size of files ready to upload. */
				'filesReady' => __( '%1$d files · %2$s ready', 'media-bridge-for-etch' ),
				'keepOriginals' => __( 'Keep originals', 'media-bridge-for-etch' ),
				'keepOriginalsHelp' => __( 'Upload the original file without Cimo pre-upload optimization. This can preserve embedded EXIF data.', 'media-bridge-for-etch' ),
				'newCollection' => __( 'New collection', 'media-bridge-for-etch' ),
				'parentCollection' => __( 'Parent collection', 'media-bridge-for-etch' ),
				'perFile' => __( 'per file', 'media-bridge-for-etch' ),
				/* translators: %s: File name. */
				'removeFile' => __( 'Remove %s', 'media-bridge-for-etch' ),
				'renameUploadHelp' => __( 'You can rename optimized files too. The extension matches the file format.', 'media-bridge-for-etch' ),
				'optimizeUpload' => __( 'Optimize as WebP', 'media-bridge-for-etch' ),
				'optimizingUpload' => __( 'Optimizing…', 'media-bridge-for-etch' ),
				'undoUploadOptimization' => __( 'Use original', 'media-bridge-for-etch' ),
				'optimizedUpload' => __( 'Optimized as WebP', 'media-bridge-for-etch' ),
				'uploadOptimizationNoSavings' => __( 'WebP was not smaller. Original kept.', 'media-bridge-for-etch' ),
				'uploadOptimizationFailed' => __( 'Could not optimize this image. Original kept.', 'media-bridge-for-etch' ),
				'uploadOptimizationHelp' => __( 'WebP keeps the image dimensions and removes embedded metadata.', 'media-bridge-for-etch' ),
				/* translators: %1$s: Image size in megapixels. %2$s: Uplink safety cutoff in megapixels. */
				'cimoImageTooLarge' => __( 'Uplink skipped Cimo for this %1$s MP JPEG. Uplink’s safety cutoff for Cimo is about %2$s MP. Resize a copy before uploading.', 'media-bridge-for-etch' ),
				/* translators: %s: Image size in megapixels. */
				'webpImageTooLarge' => __( 'This JPEG is %s megapixels. Uplink can optimize JPEGs up to 25 megapixels.', 'media-bridge-for-etch' ),
				/* translators: %s: Image size in megapixels. */
				'imagePreviewTooLarge' => __( 'Preview skipped for this %s-megapixel JPEG.', 'media-bridge-for-etch' ),
				/* translators: %d: Number of failed uploads. */
				'retryFiles' => __( 'Retry %d', 'media-bridge-for-etch' ),
				'topLevel' => __( 'Top level', 'media-bridge-for-etch' ),
				'uncategorized'  => __( 'Uncategorized', 'media-bridge-for-etch' ),
				/* translators: %d: Number of uploaded files. */
				'uploadComplete' => __( '%d uploaded', 'media-bridge-for-etch' ),
				'uploadFailed' => __( 'WordPress could not upload this file.', 'media-bridge-for-etch' ),
				'uploadFileName' => __( 'File name', 'media-bridge-for-etch' ),
				/* translators: %d: Number of files queued for upload. */
				'uploadFiles' => __( 'Upload %d', 'media-bridge-for-etch' ),
				'uploadHeading' => __( 'Upload', 'media-bridge-for-etch' ),
				'uploadInstructions' => defined( 'CIMO_FILE' ) ? __( 'Choose a collection, then add files. Optimization stays on unless you keep originals.', 'media-bridge-for-etch' ) : __( 'Choose a collection, then add files.', 'media-bridge-for-etch' ),
				/* translators: %1$d: Uploaded files. %2$d: Failed uploads. */
				'uploadResult' => __( '%1$d uploaded · %2$d failed', 'media-bridge-for-etch' ),
				'uploading' => __( 'Uploading…', 'media-bridge-for-etch' ),
				'continueUpload' => __( 'Continue in background', 'media-bridge-for-etch' ),
				'uploadWaiting' => __( 'WordPress is still waiting for the upload to finish. You can close this window and let it continue in the background.', 'media-bridge-for-etch' ),
				'preparingCimoUpload' => __( 'Preparing images with Cimo…', 'media-bridge-for-etch' ),
				'cimoPreparationFailed' => __( 'Cimo did not finish. The original files are ready to upload.', 'media-bridge-for-etch' ),
				/* translators: %1$d: Finished files. %2$d: Total queued files. */
				'uploadingFiles' => __( '%1$d of %2$d finished', 'media-bridge-for-etch' ),
				'validFileName' => __( 'Enter a file name without slashes.', 'media-bridge-for-etch' ),
				'replacementHeading' => __( 'Choose a replacement', 'media-bridge-for-etch' ),
				'replacementInstructions' => __( 'Choose one file. Review its final format and filename after optimization, then replace the attachment.', 'media-bridge-for-etch' ),
				'chooseOneFile' => __( 'Choose only one replacement file.', 'media-bridge-for-etch' ),
				'chooseFile' => __( 'Choose file', 'media-bridge-for-etch' ),
				'dropFile' => __( 'Drop one file here', 'media-bridge-for-etch' ),
				/* translators: %s: Selected file size. */
				'fileSelected' => __( '1 file · %s ready', 'media-bridge-for-etch' ),
				'replaceFile' => __( 'Replace file', 'media-bridge-for-etch' ),
			),
		) );
	}
}
