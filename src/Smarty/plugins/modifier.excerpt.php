<?php
function smarty_modifier_excerpt($text, $length = 80, $etc = '...'){
	Koshkil::Uses("sys.tools.stringUtils");
	$text=stringUtils::makeExcerpt($text, $length, $etc);
	return $text;//iconv('utf-8', 'us-ascii//TRANSLIT', $text);
}