<?php
/**
 * Sniff to check that ARIA attributes are allowed for their respective elements.
 *
 * @see https://dequeuniversity.com/rules/axe/4.7/aria-allowed-attr
 *
 * @package thecodeco/coding-standards
 */

namespace TCC\Sniffs\Accessibility;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;

/**
 * Sniff to check that ARIA attributes are allowed for their respective elements.
 */
class AllowedAriaAttributesSniff implements Sniff {
	/**
	 * List of allowed ARIA attributes for each HTML element.
	 *
	 * @var array
	 */
	private $allowed_aria_attributes = [
		'button' => [
			'aria-expanded',
			'aria-pressed',
			'aria-label',
			'aria-labelledby',
			'aria-describedby',
			'aria-disabled',
			'aria-haspopup',
		],
		'a' => [
			'aria-label',
			'aria-labelledby',
			'aria-describedby',
			'aria-expanded',
			'aria-haspopup',
		],
		'input' => [
			'aria-label',
			'aria-labelledby',
			'aria-describedby',
			'aria-required',
			'aria-invalid',
			'aria-disabled',
			'aria-readonly',
		],
		'select' => [
			'aria-label',
			'aria-labelledby',
			'aria-describedby',
			'aria-required',
			'aria-invalid',
			'aria-disabled',
		],
		'textarea' => [
			'aria-label',
			'aria-labelledby',
			'aria-describedby',
			'aria-required',
			'aria-invalid',
			'aria-disabled',
			'aria-readonly',
		],
		'div' => [
			'aria-label',
			'aria-labelledby',
			'aria-describedby',
			'aria-hidden',
			'aria-expanded',
			'aria-pressed',
			'aria-selected',
			'aria-checked',
			'aria-disabled',
			'aria-invalid',
			'aria-required',
			'aria-readonly',
			'aria-haspopup',
		],
		'span' => [
			'aria-label',
			'aria-labelledby',
			'aria-describedby',
			'aria-hidden',
		],
	];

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

		// Look for HTML elements with ARIA attributes
		if ( preg_match_all( '/<([a-zA-Z0-9-]+)([^>]*?)>/', $content, $matches, PREG_SET_ORDER ) ) {
			foreach ( $matches as $match ) {
				$element = strtolower( $match[1] );
				$attributes = $match[2];

				// Skip if element doesn't have any ARIA attributes
				if ( ! preg_match( '/aria-[a-zA-Z0-9-]+/', $attributes ) ) {
					continue;
				}

				// Get all ARIA attributes for this element
				preg_match_all( '/aria-[a-zA-Z0-9-]+/', $attributes, $aria_attrs );

				// Check each ARIA attribute against allowed list
				foreach ( $aria_attrs[0] as $aria_attr ) {
					if ( ! isset( $this->allowed_aria_attributes[ $element ] ) ||
						! in_array( $aria_attr, $this->allowed_aria_attributes[ $element ], true ) ) {
						$error = 'ARIA attribute "%s" is not allowed on <%s> elements.';
						$data  = [ $aria_attr, $element ];
						$phpcs_file->addWarning( $error, $stack_ptr, 'InvalidAriaAttribute', $data );
					}
				}
			}
		}
	}
}
