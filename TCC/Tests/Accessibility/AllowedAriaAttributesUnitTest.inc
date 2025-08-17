<?php
/**
 * Test file for AllowedAriaAttributesSniff.
 *
 * @package thecodeco/coding-standards
 */

?>

<button aria-invalid="true">Invalid button</button>
<a href="#" aria-checked="true">Invalid link</a>
<input type="text" aria-selected="true">
<select aria-pressed="true">
    <option>Option 1</option>
</select>
<textarea aria-expanded="true"></textarea>
<div aria-valuenow="50">Invalid div</div>
<span aria-required="true">Invalid span</span>
