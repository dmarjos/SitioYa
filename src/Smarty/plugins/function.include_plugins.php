<?php
function smarty_function_include_plugins($params, $template) {
	$fromFolder=$params['folder'];
	if(substr($fromFolder,0,1)=='/') {
		$fromFolder=substr($fromFolder,1);
	}
	$retVal=[];
	$smarty=Koshkil::$controller->view->Smarty;
	foreach(PluginsManager::$installedPlugins as $plugin) {
        $pluginFolder=Configure::read('System.PhysicalPath')."/plugins/{$plugin}/webroot/templates/{$fromFolder}";
		if(!file_exists($pluginFolder) || !is_dir($pluginFolder)) {
			continue;
		}
        $files=scandir($pluginFolder);
		foreach($files as $file) {
            if(substr($file,0,1)=='.') {
                continue;
            }
			$retVal[]=$smarty->fetch('file:'.$pluginFolder.'/'.$file);
		}
	}
	return implode("",$retVal);
}
