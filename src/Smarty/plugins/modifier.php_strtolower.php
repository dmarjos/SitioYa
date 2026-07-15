<?php
function smarty_modifier_php_strtolower($text){
	return strtolower($text);//iconv('utf-8', 'us-ascii//TRANSLIT', $text);
}