<?php
Koshkil::usesModel('roles');
Koshkil::usesModel('rules');
Koshkil::usesModel('rules_roles');
Koshkil::usesModel('rules_plugin');
Koshkil::Uses('sys.cache.CacheManager');

/**
 * Plugin manager responsible for plugin discovery, configuration and initialization.
 *
 * Manages plugin loading, permissions, menu items, rewrite rules and configuration
 * across the application and per-domain settings.
 */
class PluginsManager {

    /**
     * List of installed plugin names.
     *
     * @var array
     */
    public static $installedPlugins;

    /**
     * Cached plugin configuration data.
     *
     * @var array|null
     */
    private static $pluginsCache;

    /**
     * Get list of installed and enabled plugins.
     *
     * Scans the plugins directory, loads configurations, initializes permissions
     * and caches the results.
     *
     * @return array List of installed plugin names.
     */
    public static function getInstalledPlugins() {
        if (Configure::read('System.Plugins.Initializing', 'false') == 'true') {
            return;
        }
        Configure::write('System.Plugins.Initializing', 'true');
        $_installedPlugins = Configure::read('System.Plugins.InstalledPlugins', []);
        if ($_installedPlugins) {
            return $_installedPlugins;
        }
        $pluginsFolder=Configure::read('System.PhysicalPath').'/plugins';
        if (!file_exists($pluginsFolder)){
            return;
        }
        
		$cachePath=Koshkil::getPath('/tmp/cache/plugins',true);
        if (!file_exists($cachePath)) {
            fileUtils::mkdir(Koshkil::getPath('/tmp/cache/plugins'));
        }

        if (isset($_GET["reset_plugins"])) {
            @unlink($installedPluginsFile);
            fileUtils::deleteFiles($cachePath,"*.cache");
        }

        $plugins=scandir($pluginsFolder);
        $_installedPlugins=[];
        foreach($plugins as $plugin) {
            $pluginFolder=$pluginsFolder.'/'.$plugin;
            if(substr($plugin,0,1)=='.' || !is_dir($pluginFolder)) {
                continue;
            }
            $pluginConfig=self::loadPluginConfig($plugin);
            if($pluginConfig['enabled']) {
                $_installedPlugins[]=$plugin;
            }
        }
        self::$installedPlugins=$_installedPlugins;
        
        // Try to use new cache system
        $cache = CacheManager::engine('plugins');
        
        foreach(self::$installedPlugins as $plugin) {
            $cacheKey = "plugin:{$plugin}:config";
            $cachedData = null;
            
            // Try new cache first
            if ($cache) {
                $cachedData = $cache->get($cacheKey, null, self::lastUpdatedPermissions($plugin));
            }
            
            // Fallback to legacy file cache if new cache doesn't have data
            if (!$cachedData && file_exists("{$cachePath}/{$plugin}.cache")) {
                $cachedData = json_decode(file_get_contents("{$cachePath}/{$plugin}.cache"), true);
            }
            
            if ($cachedData) {
                self::$pluginsCache[$plugin] = $cachedData;
            } else {
                $permissions = self::loadPermissions($plugin);
                self::initializePermissions($plugin, $permissions);
                
                // Save to new cache system
                if ($cache) {
                    $cache->set($cacheKey, self::$pluginsCache[$plugin]);
                } else {
                    // Fallback to legacy file cache
                    file_put_contents("{$cachePath}/{$plugin}.cache", json_encode(self::$pluginsCache[$plugin]));
                }
            }
        }
        Configure::write('System.Plugins.InstalledPlugins',self::$installedPlugins);
        self::loadDefaults();
        Configure::write('System.Plugins.Initializing', 'false');
        return $_installedPlugins;
    }

    /**
     * Get the last updated timestamp of the permissions file for a plugin.
     *
     * @param string $plugin Plugin name.
     * @return int Timestamp of the last modification.
     */
    private static function lastUpdatedPermissions($plugin) {
        $permissionsFile = Koshkil::getPath("/plugins/{$plugin}/config/permissions.php", true);
        if (file_exists($permissionsFile)) {
            return filemtime($permissionsFile);
        }
        return time();
    }
    
    /**
     * Initialize permissions for a plugin.
     *
     * Creates or updates rules, roles and their associations in the database.
     * Uses the new rules-plugin mapping table to support multiple plugins sharing rules.
     *
     * @param string $plugin Plugin name.
     * @param array $permissions Plugin permissions configuration.
     * @return void
     */
    private static function initializePermissions($plugin,$permissions) {
        if ($permissions['rules']) {
            foreach($permissions['rules'] as $key=>$def) {
                $rule=TMRules::where('rul_clave',$key)->first();
                
                if (!$rule) {
                    // Rule doesn't exist - create new rule with attributes set to 0
                    $rule=TMRules::create([
                        'rul_clave'=>$key,
                        'rul_nombre'=>$def["name"],
                        'rul_atributos'=>0
                    ]);
                    $rule=TMRules::where('rul_clave',$key)->first();
                    
                    // Create mapping with plugin-specific attributes
                    TMRulesPlugin::create([
                        'rul_codigo'=>$rule->rul_codigo,
                        'rpl_plugin'=>$plugin,
                        'rpl_atributos'=>$def["attributes"]
                    ]);
                } else {
                    // Rule exists - check for plugin mapping
                    $mapping=TMRulesPlugin::where('rul_codigo',$rule->rul_codigo)
                        ->where('rpl_plugin',$plugin)
                        ->first();
                    
                    if (!$mapping) {
                        // No mapping exists - create it with plugin-specific attributes
                        TMRulesPlugin::create([
                            'rul_codigo'=>$rule->rul_codigo,
                            'rpl_plugin'=>$plugin,
                            'rpl_atributos'=>$def["attributes"]
                        ]);
                    } else {
                        // Mapping exists - update attributes if changed
                        if ($mapping->rpl_atributos != $def["attributes"]) {
                            $mapping->fill([
                                'rpl_atributos'=>$def["attributes"]
                            ])->update();
                        }
                    }
                    
                    // Migration: If rul_plugin column still exists and has a value,
                    // migrate existing rules to new mapping structure
                    if (isset($rule->rul_plugin) && !empty($rule->rul_plugin)) {
                        // Check if mapping exists for the old plugin
                        $oldPluginMapping=TMRulesPlugin::where('rul_codigo',$rule->rul_codigo)
                            ->where('rpl_plugin',$rule->rul_plugin)
                            ->first();
                        
                        if (!$oldPluginMapping) {
                            // Create mapping for the old plugin value
                            TMRulesPlugin::create([
                                'rul_codigo'=>$rule->rul_codigo,
                                'rpl_plugin'=>$rule->rul_plugin,
                                'rpl_atributos'=>$rule->rul_atributos
                            ]);
                        }
                    }
                }
                $permissions['rules'][$key]["id"]=$rule->rul_codigo;
            }
        }
        if ($permissions['roles']) {
            foreach($permissions['roles'] as $name=>$id) {
                $role=TMRoles::where('rol_nombre',$name)->first();
                if (!$role) {
                    $role=TMRoles::create([
                        'rol_nombre'=>$name,
                        'rol_plugin'=>$plugin,
                    ]);
                    $role=TMRoles::where('rol_nombre',$name)->first();
                } else {
                    if ($role->rol_nombre!=$name) {
                        $role->fill([
                            'rol_nombre'=>$name,
                        ])->update();
                    }
                }
                $permissions['roles'][$name]=$role->rol_codigo;
            }
        }

        if ($permissions['rules_roles']) {
            foreach($permissions['rules_roles'] as $role=>$rules) {
                $rol_codigo=$permissions["roles"][$role];
                foreach($rules as $rule=>$attributes) {
                    $rul_codigo=$permissions["rules"][$rule]["id"];
                    if($rul_codigo && $rol_codigo) {
                        $rule_role=TMRulesRoles::where('rul_codigo',$rul_codigo)->where('rol_codigo',$rol_codigo)->first();
                        if (!$rule_role) {
                            TMRulesRoles::create([
                                'rul_codigo'=>$rul_codigo,
                                'rol_codigo'=>$rol_codigo,
                                'rrl_attributes'=>$attributes,
                            ]);
                        }
                    }
                }
            }
        }
        self::$pluginsCache[$plugin]=$permissions;
    }

    /**
     * Load rewrite rules from all installed plugins.
     *
     * @return array Merged rewrite rules from all plugins.
     */
    public static function rewriteRules() {
        $rules=[];
        foreach(self::$installedPlugins as $plugin) {
            $pluginRewriteRules = self::loadPluginRewriteRules($plugin);
            $rules=array_merge($rules, $pluginRewriteRules ?: []);
        }
        return $rules;
    }
    
    /**
     * Load permissions configuration for a plugin.
     *
     * Loads from plugin config and per-domain overrides.
     *
     * @param string $plugin Plugin name.
     * @return array Plugin permissions configuration.
     */
    public static function loadPermissions($plugin) {
        $pluginsPermissions=Configure::read('System.Plugins.Permissions',[]);
        if(isset($pluginsPermissions[$plugin]) && !$force) {
            return $pluginsPermissions[$plugin];
        }
        $pluginsFolder=Configure::read('System.PhysicalPath').'/plugins';
        $pluginFolder=$pluginsFolder.'/'.$plugin;
        $configFolder=$pluginFolder.'/config';
        if(!file_exists($configFolder) || !is_dir($configFolder)) {
            return [];
        }
        if(file_exists($configFolder.'/permissions.php')) {
            require_once($configFolder.'/permissions.php');
            $pluginsPermissions[$plugin]=$PERMISSIONS;
        } else {
            $pluginsPermissions[$plugin]=[];
        }

        if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/permissions.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/permissions.php");
            $pluginsPermissions[$plugin]=array_merge($pluginsPermissions[$plugin],$PERMISSIONS);
        } else if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.permissions.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.permissions.php");
            $pluginsPermissions[$plugin]=array_merge($pluginsPermissions[$plugin],$PERMISSIONS);
        } else if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.php");
            $pluginsPermissions[$plugin]=array_merge($pluginsPermissions[$plugin],$PERMISSIONS);
        }
        Configure::write('System.Plugins.Permissions',$pluginsPermissions);
        return $pluginsPermissions[$plugin];
    }

    /**
     * Load menu configuration for a plugin.
     *
     * Loads from plugin config and per-domain overrides.
     *
     * @param string $plugin Plugin name.
     * @return array Plugin menu configuration.
     */
    public static function loadPluginMenu($plugin) {
        $pluginsMenu=Configure::read('System.Plugins.Menu',[]);
        if(isset($pluginsMenu[$plugin])) {
            return $pluginsMenu[$plugin];
        }

        $pluginsFolder=Configure::read('System.PhysicalPath').'/plugins';
        $pluginFolder=$pluginsFolder.'/'.$plugin;
        $configFolder=$pluginFolder.'/config';
        if(!file_exists($configFolder) || !is_dir($configFolder)) {
            return [];
        }
        if(file_exists($configFolder.'/menu.php')) {
            require_once($configFolder.'/menu.php');
            $pluginsMenu[$plugin]=$MENU;
        } else {
            $pluginsMenu[$plugin]=[];
        }

        if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/menu.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/menu.php");
            $pluginsMenu[$plugin]=array_merge($pluginsMenu[$plugin],$MENU);
        } else if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.menu.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.menu.php");
            $pluginsMenu[$plugin]=array_merge($pluginsMenu[$plugin],$MENU);
        }
        
        // Add plugin name to all menu items for permission context
        $pluginsMenu[$plugin] = self::addPluginContextToMenu($pluginsMenu[$plugin], $plugin);
        
        Configure::write('System.Plugins.Menu',$pluginsMenu);
        return $pluginsMenu[$plugin];
    }
    
    /**
     * Recursively add plugin context to menu items.
     *
     * @param array $menu Menu array to process.
     * @param string $plugin Plugin name to add.
     * @return array Menu array with plugin context added.
     */
    private static function addPluginContextToMenu($menu, $plugin) {
        if (!is_array($menu)) {
            return $menu;
        }
        
        foreach ($menu as $key => &$item) {
            if (is_array($item)) {
                // Add plugin name to this menu item
                if (!isset($item['plugin'])) {
                    $item['plugin'] = $plugin;
                }
                
                // Recursively process child items
                $item = self::addPluginContextToMenu($item, $plugin);
            }
        }
        
        return $menu;
    }

	/**
	 * Deep merge two menu arrays.
	 *
	 * Recursively merges menu configurations, handling special cases for
	 * rules and roles properties.
	 *
	 * @param array $array1 First menu array.
	 * @param array $array2 Second menu array to merge.
	 * @return array Merged menu array.
	 * @throws Exception If parameters are not arrays.
	 */
	public static function deepMergeMenu($array1,$array2) {
		if(!is_array($array1) || !is_array($array2)) {
			throw new Exception('arrayUtils::DeepMerge required 2 arrays');
		}
		$retVal=$array1;
		foreach($array2 as $key => $value) {
			if (is_array($value) && isset($retVal[$key]) && is_array($retVal[$key])) {
				$retVal[$key]=self::deepMergeMenu($retVal[$key], $value);
			} else {
                if (in_array($key, ['rules', 'roles'])) {
                    $values = explode("|",$retVal[$key]);
                    $values[] = $value;
                    $retVal[$key]=implode("|",$values);
                } else {
                    $retVal[$key]=$value;
                }
			}
		}
		return $retVal;
	}

    /**
     * Load and merge menu configurations from all installed plugins.
     *
     * @return array Merged menu configuration.
     */
    public static function loadMenu() {
        $menu=[];
        foreach(self::$installedPlugins as $plugin) {
            $menu=self::deepMergeMenu($menu,self::loadPluginMenu($plugin));
        }
        return $menu;
    }

    /**
     * Load configuration for a plugin.
     *
     * Loads from plugin config and per-domain overrides.
     *
     * @param string $plugin Plugin name.
     * @param bool $force Force reload from files, bypassing cache.
     * @return array Plugin configuration.
     */
    public static function loadPluginConfig($plugin,$force=false) {
        $pluginsConfig=Configure::read('System.Plugins.Config',[]);
        if(isset($pluginsConfig[$plugin]) && !$force) {
            return $pluginsConfig[$plugin];
        }
        $pluginsFolder=Configure::read('System.PhysicalPath').'/plugins';
        $pluginFolder=$pluginsFolder.'/'.$plugin;
        $configFolder=$pluginFolder.'/config';
        if(!file_exists($configFolder) || !is_dir($configFolder)) {
            return [];
        }
        if(file_exists($configFolder.'/config.php')) {
            require_once($configFolder.'/config.php');
            $pluginsConfig[$plugin]=$CONFIG;
        } else {
            $pluginsConfig[$plugin]=[];
        }

        if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/config.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/config.php");
            $pluginsConfig[$plugin]=array_merge($pluginsConfig[$plugin],$CONFIG);
        } else if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.config.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.config.php");
            $pluginsConfig[$plugin]=array_merge($pluginsConfig[$plugin],$CONFIG);
        } else if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.php");
            $pluginsConfig[$plugin]=array_merge($pluginsConfig[$plugin],$CONFIG);
        }
        Configure::write('System.Plugins.Config',$pluginsConfig);
        return $pluginsConfig[$plugin];
    }

    /**
     * Read a specific configuration value from a plugin.
     *
     * @param string $plugin Plugin name.
     * @param string $var Configuration variable name.
     * @param mixed $default Default value if not found.
     * @return mixed Configuration value.
     */
    public static function readPluginConfig($plugin, $var, $default=null) {
        return Configure::read("System.Plugins.Config.{$plugin}.{$var}",$default);
    }
    
    /**
     * Write a specific configuration value for a plugin.
     *
     * @param string $plugin Plugin name.
     * @param string $var Configuration variable name.
     * @param mixed $value Value to write.
     * @return void
     */
    public static function writePluginConfig($plugin, $var, $value) {
        return Configure::write("System.Plugins.Config.{$plugin}.{$var}",$value);
    }
    
    /**
     * Load rewrite rules for a plugin.
     *
     * Loads from plugin config and per-domain overrides.
     *
     * @param string $plugin Plugin name.
     * @param bool $force Force reload from files, bypassing cache.
     * @return array Plugin rewrite rules.
     */
    public static function loadPluginRewriteRules($plugin,$forece=false) {
        $pluginsRewriteRules=Configure::read('System.Plugins.RewriteRules',[]);
        if(isset($pluginsRewriteRules[$plugin]) && !$force) {
            return $pluginsRewriteRules[$plugin];
        }
        $pluginsFolder=Configure::read('System.PhysicalPath').'/plugins';
        $pluginFolder=$pluginsFolder.'/'.$plugin;
        $configFolder=$pluginFolder.'/config';
        if(!file_exists($configFolder) || !is_dir($configFolder)) {
            return [];
        }
        if(file_exists($configFolder.'/rewrite.php')) {
            require_once($configFolder.'/rewrite.php');
            $pluginsRewriteRules[$plugin]=$RULES;
        } else {
            $pluginsRewriteRules[$plugin]=[];
        }

        if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/rewrite.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/rewrite.php");
            $pluginsRewriteRules[$plugin]=array_merge($pluginsRewriteRules[$plugin],$RULES);
        } else if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.rewrite.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.rewrite.php");
            $pluginsRewriteRules[$plugin]=array_merge($pluginsRewriteRules[$plugin],$RULES);
        }
        Configure::write('System.Plugins.RewriteRules',$pluginsRewriteRules);
        return $pluginsRewriteRules[$plugin];
    }

    /**
     * Load default configuration options for a plugin.
     *
     * Loads from plugin config and per-domain overrides.
     *
     * @param string $plugin Plugin name.
     * @param bool $force Force reload from files, bypassing cache.
     * @return array Plugin default options.
     */
    public static function loadPluginDefaults($plugin,$forece=false) {
        $pluginsDefaults=Configure::read('System.Plugins.Defaults',[]);
        if(isset($pluginsDefaults[$plugin]) && !$force) {
            return $pluginsDefaults[$plugin];
        }
        $pluginsFolder=Configure::read('System.PhysicalPath').'/plugins';
        $pluginFolder=$pluginsFolder.'/'.$plugin;
        $configFolder=$pluginFolder.'/config';
        if(!file_exists($configFolder) || !is_dir($configFolder)) {
            return [];
        }
        if(file_exists($configFolder.'/defaults.php')) {
            require_once($configFolder.'/defaults.php');
            $pluginsDefaults[$plugin]=$DEFAULTS;
        } else {
            $pluginsDefaults[$plugin]=[];
        }

        if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/defaults.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}/defaults.php");
            $pluginsDefaults[$plugin]=array_merge($pluginsDefaults[$plugin],$DEFAULTS);
        } else if (file_exists($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.defaults.php")) {
            require_once($configFolder."/domains/{$_SERVER["SERVER_NAME"]}.defaults.php");
            $pluginsDefaults[$plugin]=array_merge($pluginsDefaults[$plugin],$DEFAULTS);
        }
        Configure::write('System.Plugins.Defaults',$pluginsDefaults);
        return $pluginsDefaults[$plugin];
    }

    /**
     * Load and merge default options from all installed plugins.
     *
     * Populates plugin defaults with actual values from database if available.
     *
     * @return void
     */
    public static function loadDefaults() {
        Koshkil::UsesModel('opciones.opciones');
        $pluginsDefaults=Configure::read('System.Plugins.Defaults',[]);
        foreach(self::$installedPlugins as $plugin) {
            $config = self::loadPluginDefaults($plugin);
            if(!$config) {
                continue;
            }
            foreach($config as $variable => $options) {
                $varname = "plugins.{$plugin}.{$variable}";
                $opcion = TMOpciones::alias('o')->belongsToUser()
                    ->where('opc_variable', $varname)
                    ->where('opc_record', '-1')
                    ->first();
                if ($opcion) {
                    $config[$variable]["value"] = $opcion->opc_value;
                }
            }
            $pluginsDefaults[$plugin] = $config;
        }
        Configure::write('System.Plugins.Defaults',$pluginsDefaults);
    }
}