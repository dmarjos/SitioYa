<?php
function smarty_modifier_php_json_encode($array,$escape=false){
	if(!$array) $array=[];
	$json=json_encode($array);
	return $escape?htmlspecialchars($json):$json;//iconv('utf-8', 'us-ascii//TRANSLIT', $text);
}