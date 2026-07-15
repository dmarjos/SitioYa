<?php
Koshkil::uses('sys.tools.inflector');
function smarty_modifier_decamelize($text){
	$text = inflector::deCamelize($text);
	return $text;
}
