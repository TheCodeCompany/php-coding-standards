<?php
/**
 * Test fixture.
 *
 * @package TCC\Tests
 */

$tcc_children = get_children( 1 );
$tcc_query    = new WP_Query(
	array(
		'meta_key' => 'tcc',
	)
);
$tcc_remote   = file_get_contents( 'https://example.com/' );
$tcc_unknown  = file_get_contents( $tcc_path );
file_put_contents( '/tmp/tcc', 'tcc' );
mkdir( '/tmp/tcc-dir' );
