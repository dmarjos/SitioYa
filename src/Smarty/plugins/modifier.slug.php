<?php
Koshkil::uses('sys.tools.utils.stringUtils');
function smarty_modifier_slug($text){
	return stringUtils::makeURL($text);
}
