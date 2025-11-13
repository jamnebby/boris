
<?php

function _sanitizeinput($inputstring){

	$result = preg_replace('/[^A-Za-z0-9,.\-!]/', '', $inputstring);

	return $result;

}

?>