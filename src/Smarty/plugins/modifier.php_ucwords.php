<?php
function smarty_modifier_php_ucwords($text){
	return ucwords($text);//iconv('utf-8', 'us-ascii//TRANSLIT', $text);
}