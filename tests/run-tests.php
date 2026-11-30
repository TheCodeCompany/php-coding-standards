<?php
/**
 * Integration tests for the TCC ruleset.
 *
 * Runs PHPCS against the fixtures in tests/fixtures and checks which sniff codes
 * are (or are not) reported, their type, and the PHPCS exit code.
 *
 * Usage: composer test
 *
 * @package TCC\Tests
 */

// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.PHP.DiscouragedPHPFunctions, WordPress.Security.EscapeOutput -- CLI script, not WordPress code.

$tcc_root     = dirname( __DIR__ );
$tcc_phpcs    = $tcc_root . '/vendor/bin/phpcs';
$tcc_fixtures = __DIR__ . '/fixtures';

if ( ! is_file( $tcc_phpcs ) ) {
	fwrite( STDERR, "PHPCS not found. Run composer install first.\n" );
	exit( 1 );
}

/*
 * Each case lists:
 * - standard: value passed to --standard.
 * - args:     extra PHPCS arguments (optional).
 * - paths:    files or directories to scan, relative to the fixtures directory.
 * - present:  sniff codes that must be reported, mapped to the expected type (ERROR or WARNING).
 * - absent:   sniff codes that must not be reported.
 * - exit:     the expected PHPCS exit code (optional).
 */
$tcc_cases = [
	'Custom plugins are scanned'                     => [
		'standard' => 'TCC',
		'paths'    => [ 'wp-content/plugins/client-plugin/client-plugin.php' ],
		'present'  => [ 'WordPress.Security.EscapeOutput.OutputNotEscaped' => 'ERROR' ],
	],
	'vip-config is scanned'                          => [
		'standard' => 'TCC',
		'paths'    => [ 'vip-config/vip-config.php' ],
		'present'  => [ 'WordPress.Security.EscapeOutput.OutputNotEscaped' => 'ERROR' ],
	],
	'Warnings do not fail by default'                => [
		'standard' => 'TCC',
		'paths'    => [ 'src/warnings-only.php' ],
		'present'  => [ 'WordPress.PHP.DiscouragedPHPFunctions.serialize_unserialize' => 'WARNING' ],
		'exit'     => 0,
	],
	'Warnings fail with runtime-set'                 => [
		'standard' => 'TCC',
		'args'     => [ '--runtime-set', 'ignore_warnings_on_exit', '0' ],
		'paths'    => [ 'src/warnings-only.php' ],
		'present'  => [ 'WordPress.PHP.DiscouragedPHPFunctions.serialize_unserialize' => 'WARNING' ],
		'exit'     => 1,
	],
	'Project ruleset testVersion is honoured'        => [
		'standard' => 'project/phpcs.xml',
		'paths'    => [ 'src/php74-syntax.php' ],
		'present'  => [ 'PHPCompatibility.Operators.NewOperators.t_coalesce_equalFound' => 'ERROR' ],
	],
	'Restricted function overrides report at default severity' => [
		'standard' => 'TCC',
		'paths'    => [ 'src/restricted.php' ],
		'present'  => [
			'WordPressVIPMinimum.Functions.RestrictedFunctions.get_posts_get_children' => 'WARNING',
			'WordPress.DB.SlowDBQuery.slow_db_query_meta_key' => 'WARNING',
			'WordPressVIPMinimum.Performance.FetchingRemoteData.FileGetContentsRemoteFile' => 'ERROR',
			'WordPressVIPMinimum.Performance.FetchingRemoteData.FileGetContentsUnknown' => 'WARNING',
		],
		'absent'   => [
			'WordPressVIPMinimum.Functions.RestrictedFunctions.file_ops_file_put_contents',
			'WordPressVIPMinimum.Functions.RestrictedFunctions.directory_mkdir',
		],
	],
	'VIP project ruleset restores filesystem checks' => [
		'standard' => 'project-vip/phpcs.xml',
		'paths'    => [ 'src/restricted.php' ],
		'present'  => [
			'WordPressVIPMinimum.Functions.RestrictedFunctions.file_ops_file_put_contents' => 'WARNING',
			'WordPressVIPMinimum.Functions.RestrictedFunctions.directory_mkdir' => 'ERROR',
		],
	],
];

$tcc_failures = 0;

foreach ( $tcc_cases as $tcc_name => $tcc_case ) {
	$tcc_paths = array_map(
		static function ( $path ) use ( $tcc_fixtures ) {
			return escapeshellarg( $tcc_fixtures . '/' . $path );
		},
		$tcc_case['paths']
	);

	$tcc_standard = $tcc_case['standard'];
	if ( substr( $tcc_standard, -4 ) === '.xml' ) {
		$tcc_standard = $tcc_fixtures . '/' . $tcc_standard;
	}

	$tcc_command = sprintf(
		'%s %s -q --no-cache --no-colors --report=json --standard=%s %s %s 2>&1',
		escapeshellarg( PHP_BINARY ),
		escapeshellarg( $tcc_phpcs ),
		escapeshellarg( $tcc_standard ),
		implode( ' ', array_map( 'escapeshellarg', $tcc_case['args'] ?? [] ) ),
		implode( ' ', $tcc_paths )
	);

	$tcc_output = [];
	$tcc_exit   = 0;
	exec( $tcc_command, $tcc_output, $tcc_exit );

	$tcc_report = json_decode( implode( "\n", $tcc_output ), true );
	$tcc_errors = [];

	if ( ! is_array( $tcc_report ) || ! isset( $tcc_report['files'] ) ) {
		$tcc_errors[] = 'PHPCS did not return a JSON report: ' . implode( "\n", $tcc_output );
	} else {
		$tcc_found = [];
		foreach ( $tcc_report['files'] as $tcc_file ) {
			foreach ( $tcc_file['messages'] as $tcc_message ) {
				$tcc_found[ $tcc_message['source'] ][] = $tcc_message['type'];
			}
		}

		if ( 0 === count( $tcc_report['files'] ) ) {
			$tcc_errors[] = 'No files were scanned.';
		}

		foreach ( $tcc_case['present'] ?? [] as $tcc_code => $tcc_type ) {
			if ( ! isset( $tcc_found[ $tcc_code ] ) ) {
				$tcc_errors[] = "Expected {$tcc_code} to be reported.";
			} elseif ( ! in_array( $tcc_type, $tcc_found[ $tcc_code ], true ) ) {
				$tcc_errors[] = "Expected {$tcc_code} to be a {$tcc_type}, got " . implode( ', ', array_unique( $tcc_found[ $tcc_code ] ) ) . '.';
			}
		}

		foreach ( $tcc_case['absent'] ?? [] as $tcc_code ) {
			if ( isset( $tcc_found[ $tcc_code ] ) ) {
				$tcc_errors[] = "Expected {$tcc_code} not to be reported.";
			}
		}
	}

	if ( isset( $tcc_case['exit'] ) && $tcc_case['exit'] !== $tcc_exit ) {
		$tcc_errors[] = "Expected exit code {$tcc_case['exit']}, got {$tcc_exit}.";
	}

	if ( $tcc_errors ) {
		++$tcc_failures;
		echo "FAIL: {$tcc_name}\n";
		foreach ( $tcc_errors as $tcc_error ) {
			echo "  - {$tcc_error}\n";
		}
	} else {
		echo "PASS: {$tcc_name}\n";
	}
}

echo "\n" . ( count( $tcc_cases ) - $tcc_failures ) . '/' . count( $tcc_cases ) . " cases passed.\n";

exit( $tcc_failures > 0 ? 1 : 0 );
