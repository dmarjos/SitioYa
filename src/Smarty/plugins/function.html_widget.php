<?php
function smarty_function_html_widget($params, $template) {
	$wgType=$params["type"];
	$widgetPath=explode(".",$wgType);
	$pluginName=$params["plugin"]??null;
	if(!$pluginName) {
		if ($widgetPath[0]=='plugins') {
			array_shift($widgetPath);
			$pluginName=array_shift($widgetPath);
		}
	}
	if (count($widgetPath)==1)
		$widgetPath=$className="T".ucwords(strtolower($wgType));
	else {
		$className="T".ucwords(strtolower(array_pop($widgetPath)));
		$widgetPath=implode(".",$widgetPath).".".$className;
	}
	//echo
	if ($pluginName && in_array($pluginName, PluginsManager::$installedPlugins)) {
		Configure::write('Widgets.Running.Plugin',$pluginName);
		$ns=[
			'plugins',
			$pluginName,
			'widgets'
		];
	} else {
		$ns=[
			'com',
			'widgets'
		];
	}
	$widgetNamespace=implode(".",$ns);
	Koshkil::Uses("{$widgetNamespace}.{$widgetPath}","sys.web.Widgets.{$widgetPath}");
	if (!class_exists($className) && count($ns)>2) {
		Koshkil::Uses("com.Widgets.{$widgetPath}","sys.web.Widgets.{$widgetPath}");
	}
	try {
		$widget=new $className();
		$widget->pluginName=$pluginName;
	} catch (Exception $e) {
		dump_var($e);
	}
	return $widget->execute($wgType,$params);
}
