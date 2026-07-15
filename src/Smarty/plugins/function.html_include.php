<?php
function smarty_function_html_include($params, $template) {
	$route=Route::get();
	$templateFolder="";
	$ignorePlugin = false;
	if (substr($params['file'],0,6)=='error/') {
		$ignorePlugin = Configure::consume('ignorePlugin');
	}
	$templatesBaseDir=Koshkil::getTemplatesPath($templateFolder,isset($params['plugin'])?$params['plugin']:null, $ignorePlugin);
	$templateFile=$templatesBaseDir.'/'.$params["file"];
	if (file_exists($templateFile)) {
		return $template->fetch($templateFile);
	} else {
		KoshkilLog::debug('------ TEMPLATE FILE DOES NOT EXIST',$templateFile);
		return $template->fetch(Koshkil::getTemplatesPath('MAIN')."/error/error404.tpl");
	}
}
