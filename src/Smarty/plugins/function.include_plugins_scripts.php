<?php
function smarty_function_include_plugins_scripts($params, $template) {
	$fromFolder=$params['folder']??null;
	$file=$params['file'];
	$smarty=Koshkil::$controller->view->Smarty;
	if($fromFolder) {
		if(substr($fromFolder,0,1)=='/') {
			$fromFolder=substr($fromFolder,1);
		}
	}
	$retVal=[];
	foreach(PluginsManager::$installedPlugins as $plugin) {
		if($fromFolder) {
			$pluginFolder=Configure::read('System.PhysicalPath')."/plugins/{$plugin}/webroot/js/{$fromFolder}";
			if(!file_exists($pluginFolder) || !is_dir($pluginFolder)) {
				continue;
			}
			$files=scandir($pluginFolder);
			foreach($files as $file) {
				if(substr($file,0,1)=='.') {
					continue;
				}
				$ext = pathinfo($file, PATHINFO_EXTENSION);
				if($ext=='js') {
					$retVal[]='<script type="text/javascript" src="/{$plugin}/js/{$fromFolder}/{$file}"/>';
				}
			}
		} else if ($file) {
			$filePath=Configure::read('System.PhysicalPath')."/plugins/{$plugin}/webroot/js/{$file}";
			if (file_exists($filePath)) {
				$retVal[]='<script type="text/javascript" src="/{$plugin}/js/{$file}"/>';
			}
		}
	}
	return implode("\n",$retVal);
}
