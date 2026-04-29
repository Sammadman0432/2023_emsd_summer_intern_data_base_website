<?php
// Set the $readonly variable to true or false, depending on whether you want the field to be readonly or not
$readonly = false;

// Define the HTML code for the input field
$inputField = '<input type="text" name="myField" readonly>';

// If $readonly is false, remove the readonly attribute from the input field
if (!$readonly) {
    $inputField = str_replace('readonly', '', $inputField);
}

// Output the modified input field
echo $inputField;
?>