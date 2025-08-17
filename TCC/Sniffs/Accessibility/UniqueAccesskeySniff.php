<?php
/**
 * Sniff to check that accesskey values are unique across the document.
 *
 * @see https://dequeuniversity.com/rules/axe/4.7/accesskeys
 *
 * @package thecodeco/coding-standards
 */

namespace TCC\Sniffs\Accessibility;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;

/**
 * Sniff to check that accesskey values are unique across the document.
 */
class UniqueAccesskeySniff implements Sniff {
	/**
	 * A list of accesskey values that have been found.
	 *
	 * @var array
	 */
	private $accesskeys = [];

	/**
	 * Returns an array of tokens this test wants to listen for.
	 *
	 * @return array
	 */
	public function register() {
		return [ T_INLINE_HTML ];
	}

	/**
	 * Processes this test, when one of its tokens is encountered.
	 *
	 * @param File $phpcs_file The file being scanned.
	 * @param int  $stack_ptr  The position of the current token in the
	 *                        stack passed in $tokens.
	 *
	 * @return void
	 */
	public function process( File $phpcs_file, $stack_ptr ) {
		$tokens  = $phpcs_file->getTokens();
		$content = $tokens[ $stack_ptr ]['content'];

		// Look for accesskey attributes in HTML
		if ( preg_match_all( '/accesskey=["\']([^"\']+)["\']/i', $content, $matches ) ) {
			foreach ( $matches[1] as $accesskey ) {
				if ( isset( $this->accesskeys[ $accesskey ] ) ) {
					$error = 'Duplicate accesskey value "%s" found. Each accesskey value must be unique.';
					$data  = array( $accesskey );
					$phpcs_file->addWarning( $error, $stack_ptr, 'DuplicateAccesskey', $data );
				} else {
					$this->accesskeys[ $accesskey ] = true;
				}
			}
		}
	}
}
