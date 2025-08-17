<?php
/**
 * Unit test class for the AllowedAriaAttributesSniff.
 *
 * @package thecodeco/coding-standards
 */

namespace TCC\Tests\Accessibility;

use PHP_CodeSniffer\Tests\Standards\AbstractSniffUnitTest;

/**
 * Unit test class for the AllowedAriaAttributesSniff.
 *
 * @group tcc-sniffs
 *
 * @covers \TCC\Sniffs\Accessibility\AllowedAriaAttributesSniff
 */
class AllowedAriaAttributesUnitTest extends AbstractSniffUnitTest {
	/**
	 * Returns the lines where errors should occur.
	 *
	 * The key of the array should represent the line number and the value
	 * should represent the number of errors that should occur on that line.
	 *
	 * @return array<int, int>
	 */
	public function getErrorList() {
		return [];
	}

	/**
	 * Returns the lines where warnings should occur.
	 *
	 * The key of the array should represent the line number and the value
	 * should represent the number of warnings that should occur on that line.
	 *
	 * @return array<int, int>
	 */
	public function getWarningList() {
		return [
			10 => 1, // button with aria-invalid
			11 => 1, // a with aria-checked
			12 => 1, // input with aria-selected
			13 => 1, // select with aria-pressed
			16 => 1, // textarea with aria-expanded
			17 => 1, // div with aria-valuenow
			18 => 1, // span with aria-required
		];
	}
}
