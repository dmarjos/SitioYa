<?php
function smarty_modifier_php_base64_encode($text){
	return base64_encode($text);//iconv('utf-8', 'us-ascii//TRANSLIT', $text);
}