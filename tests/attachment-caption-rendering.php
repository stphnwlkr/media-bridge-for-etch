<?php
/** Run with wp eval-file in a disposable WordPress installation with Media Bridge active. */

use UplinkPress\MediaBridgeForEtch\Etch_Dynamic_Data;

$ids = array();
$previous_post = $GLOBALS['post'] ?? null;
$rendered = false;
$passes = 0;
$probe = static function ( string $content ) use ( &$rendered, &$passes ): string {
	++$passes;
	if ( $rendered ) {
		return $content;
	}
	$rendered = true;
	return $content . ' [first render only]';
};

$check = static function ( bool $condition, string $label ): void {
	if ( ! $condition ) {
		throw new RuntimeException( $label );
	}
	echo "PASS: $label\n";
};

try {
	$course = wp_insert_post( array( 'post_title' => 'Content render fixture', 'post_content' => 'Course content', 'post_status' => 'publish' ), true );
	if ( is_wp_error( $course ) ) {
		throw new RuntimeException( $course->get_error_message() );
	}
	$ids[] = $course;

	foreach ( array( '', 'An authored caption' ) as $caption ) {
		$id = wp_insert_attachment( array(
			'post_title' => 'Caption fixture',
			'post_mime_type' => 'image/jpeg',
			'post_status' => 'inherit',
			'post_excerpt' => $caption,
			'post_content' => 'An attachment description, separate from its caption.',
		), 'caption-fixture-' . wp_generate_uuid4() . '.jpg', 0, true );
		if ( is_wp_error( $id ) ) {
			throw new RuntimeException( $id->get_error_message() );
		}
		$ids[] = $id;
	}
	list( , $without_caption, $with_caption ) = $ids;
	$GLOBALS['post'] = get_post( $course );
	add_filter( 'the_content', $probe, 5 );

	$data = new Etch_Dynamic_Data();
	Etch_Dynamic_Data::invalidate_cache( $without_caption );
	$images = $data->add_global_image_exif( array() )['upm']['img'];
	$check( 0 === $passes, "Cold image-cache rebuild must not run the content filter (observed $passes passes)" );
	$check( '' === $images[ $without_caption ]['caption'], 'Uncaptioned image has an empty caption in the image index' );
	$check( 'An authored caption' === $images[ $with_caption ]['caption'], 'The image index preserves the saved caption' );
	$check( $images === $data->add_global_image_exif( array() )['upm']['img'] && 0 === $passes, 'Warm cache returns the same captions without filtering content' );

	Etch_Dynamic_Data::invalidate_cache( $without_caption );
	Etch_Dynamic_Data::invalidate_cache( $with_caption );
	$check( null === Etch_Dynamic_Data::attachment_exif( $without_caption )['caption'], 'Uncaptioned image has a null EXIF caption' );
	$check( 'An authored caption' === Etch_Dynamic_Data::attachment_exif( $with_caption )['caption'], 'The EXIF record preserves the saved caption' );
	$check( 0 === $passes, 'Direct EXIF lookup does not filter content' );
	$check( str_contains( apply_filters( 'the_content', 'Course content' ), '[first render only]' ) && 1 === $passes, 'The actual content render receives the one-shot output' );
} finally {
	remove_filter( 'the_content', $probe, 5 );
	$GLOBALS['post'] = $previous_post;
	foreach ( array_reverse( $ids ) as $id ) {
		wp_delete_post( $id, true );
	}
}
