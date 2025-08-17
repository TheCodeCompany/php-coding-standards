<?php

namespace TCC\Tests\Accessibility;

use PHP_CodeSniffer\Tests\Standards\AbstractSniffUnitTest;

/**
 * Class UniqueAccesskeySniffUnitTest
 *
 * @group tcc-sniffs
 *
 * @covers \TCC\Sniffs\Accessibility\UniqueAccesskeySniff
 */
class UniqueAccesskeySniffUnitTest extends AbstractSniffUnitTest {

	/**
	 * Returns the lines where errors should occur.
	 *
	 * @return array<int, int> Key is the line number, value is the number of expected errors.
	 */
	public function getErrorList() {
		return [];
	}

	/**
	 * Returns the lines where warnings should occur.
	 *
	 * @return array<int, int> Key is the line number, value is the number of expected warnings.
	 */
	public function getWarningList() {
		return [
			8 => 1,
		];
	}
}
