<?php
// force commit

Koshkil::Uses("sys.db.model");
Koshkil::Uses("sys.tools.utils.fileUtils");
Koshkil::Uses("sys.network.clients.ftp");
Koshkil::Uses('sys.tools.utils.passwordUtils');
Koshkil::Uses('sys.http.Route');

Koshkil::UsesModel("galeria");
Koshkil::UsesModel("roles");
Koshkil::UsesModel("rules");
Koshkil::UsesModel("rules_roles");
Koshkil::UsesModel("rules_plugin");
Koshkil::UsesModel("usuarios_roles");
Koshkil::UsesModel("usuarios_roles_habilitados");
Koshkil::UsesModel("perfiles_usuarios");

/**
 * User model class
 * 
 * Manages user data, authentication, permissions, roles, and FTP operations.
 * Handles user relationships (parent/children), profile management, and access control.
 */
class TModelUsuarios extends TModel {
	/**
	 * Table name for users.
	 *
	 * @var string
	 */
	protected $tableName="tbl_usuarios";

	/**
	 * Primary key column.
	 *
	 * @var string
	 */
	public $primaryKeyColumn="usr_codigo";

	/**
	 * User permissions cache.
	 *
	 * @var array
	 */
	private $permissions=[];

	/**
	 * User roles cache.
	 *
	 * @var array
	 */
	private $roles=[];

	/**
	 * User rules cache.
	 *
	 * @var array
	 */
	private $rules=[];

	/**
	 * Attached behaviors.
	 *
	 * @var array
	 */
	protected $behaviors=[
		'usuarios'
	];

	/**
	 * Date fields.
	 *
	 * @var array
	 */
	protected $dates=['usr_registrado','usr_uvisita'];

	/**
	 * Mass-assignable attributes.
	 *
	 * @var array
	 */
	protected $fillable=array(
		'usr_parent',
		'usr_estado',
		'usr_user',
		'usr_pass',
		'usr_nombre',
		'usr_apellido',
		'usr_titulo',
		'usr_pais',
		'usr_ciudad',
		'usr_direccion',
		'usr_telefono',
		'usr_email',
		'usr_css_scheme',
		'usr_empresa',
		'usr_registrado',
		'usr_ftp_host',
		'usr_ftp_user',
		'usr_ftp_password',
        'usr_ftp_folder',
        'usr_ftp_url',
		'usr_uvisita',
		'usr_ulogout',
		'usr_enable_chat',
		'usr_enable_chat_notifications',
		'usr_hash',
		'usr_enable_mfa',
		'usr_enabled_mfa',
	);

	/**
	 * Define the database table structure for users.
	 *
	 * @return void
	 */
	protected function setupTableStructure() {
		$this->table->id('usr_codigo')
			->integer('usr_parent',11, false, '0')
			->tinyint('usr_estado', false, '0')
			->varchar('usr_user',64, false, '')
			->varchar('usr_pass',40, false, '')
			->varchar('usr_nombre',255, false, '')
			->varchar('usr_apellido',255, false, '')
			->varchar('usr_titulo',64, false, '')
			->varchar('usr_pais',255, false, '')
			->varchar('usr_ciudad',255, false, '')
			->varchar('usr_direccion',255, false, '')
			->varchar('usr_telefono',255, false, '')
			->varchar('usr_email',255, false, '')
			->varchar('usr_empresa',255, false, '')
			->varchar('usr_css_scheme',64, false, '')
			->datetime('usr_registrado', false, '0000-00-00 00:00:00')
			->datetime('usr_uvisita', false, '0000-00-00 00:00:00')
			->datetime('usr_ulogout', false, '0000-00-00 00:00:00')
			->varchar('usr_ftp_host',254, false, '')
			->varchar('usr_ftp_user',64, false, '')
			->varchar('usr_ftp_password',64, false, '')
			->varchar('usr_ftp_folder',254, false, '')
			->varchar('usr_ftp_url',254, false, '')
			->varchar('usr_enable_chat',1, false, '1')
			->varchar('usr_enable_chat_notifications',1, false, '1')
			->varchar('usr_hash',32, false, '')
			->enum('usr_enable_mfa', ['0', '1'], false, '0')
			->enum('usr_enabled_mfa', ['0', '1'], false, '0')
			->initialRecords([
				[
					"usr_user"=>"admin",
					"usr_nombre"=>"Administrador",
					"usr_apellido"=>"General",
					"usr_email"=>"admin@sitioya.com.ar",
					"usr_pass"=>passwordUtils::createHash("aDwjtA9keKSu")
				]
			]);

		$this->table->hasOne('perfiles_usuarios',['columnName' => 'usr_codigo', 'foreignKey' => 'usr_codigo', 'virtualMethodName'=>'perfil', 'createAsRequired'=>true]);
		$this->table->hasOne('galeria', ['foreignKey'=>'gal_relacionado', 'columnName' => 'usr_codigo', 'virtualMethodName'=>'wlLogo', 'where'=>[['gal_grupo','usuarios'],['gal_uso','logo']]]);
		$this->table->hasOne('galeria', ['foreignKey'=>'gal_relacionado', 'columnName' => 'usr_codigo', 'virtualMethodName'=>'wlFavicon', 'where'=>[['gal_grupo','usuarios'],['gal_uso','favicon']]]);
		$this->table->hasOne('galeria', ['foreignKey'=>'gal_relacionado', 'columnName' => 'usr_codigo', 'virtualMethodName'=>'imagenPerfil', 'where'=>[['gal_grupo','usuarios'],['gal_uso','profile']]]);
		$this->table->hasOne('galeria', ['foreignKey'=>'gal_relacionado', 'columnName' => 'usr_codigo', 'virtualMethodName'=>'soundConnect', 'where'=>[['gal_grupo','usuarios'],['gal_uso','chat-connect']]]);
		$this->table->hasOne('galeria', ['foreignKey'=>'gal_relacionado', 'columnName' => 'usr_codigo', 'virtualMethodName'=>'soundDisconnect', 'where'=>[['gal_grupo','usuarios'],['gal_uso','chat-disconnect']]]);
		$this->table->hasOne('galeria', ['foreignKey'=>'gal_relacionado', 'columnName' => 'usr_codigo', 'virtualMethodName'=>'soundNewMessage', 'where'=>[['gal_grupo','usuarios'],['gal_uso','chat-newmessage']]]);
		$this->table->hasMany('mensajes.mensajes', ['foreignKey'=>'usr_codigo', 'columnName' => 'usr_codigo', 'virtualMethodName'=>'messages']);

		foreach(PluginsManager::$installedPlugins as $plugin) {
			$this->behaviors[] = $plugin . '.usuarios';
		}
	}

	/**
	 * Load user permissions and roles from database
	 * 
	 * Retrieves all rules and roles associated with the user and builds
	 * a permissions cache for quick access control checks.
	 * 
	 * @return bool True on success
	 */
	public function loadPermissions() {
		$definicion=array(
            "view"=>TMRules::VIEW_RECORD,
    		"add"=>TMRules::ADD_RECORD,
    		"edit"=>TMRules::EDIT_RECORD,
    		"delete"=>TMRules::DELETE_RECORD,
        );

		$permissions=@json_decode(Koshkil::$controller->Session->read('User.u'.$this->usr_codigo.'.Permissions.Attributes'), true); 
		$this->rules=@json_decode(Koshkil::$controller->Session->read('User.u'.$this->usr_codigo.'.Permissions.Rules')); 
		$this->roles=@json_decode(Koshkil::$controller->Session->read('User.u'.$this->usr_codigo.'.Permissions.Roles')); 

		if (!$this->rules || !$this->roles) {
			$permissions=null;
		}
		if (!$this->rules) {
			$rules=null;
			Profiler::profileCallable(function() use (&$rules) {
				$rules=TMRules::alias('rul')
					->joinUsing(TMRulesRoles::alias('rrl'),'rul_codigo')
					->joinUsing(TMRoles::alias('rol'),'rol_codigo')
					->joinUsing(TMUsuariosRoles::alias('ur'),'rol_codigo')
					->where('ur.usr_codigo',$this->usr_codigo)
					//->get();
					->lists('rul_clave','rrl_atributos',true);
			}, "TModelUsuarios loadPermissions get Rules");
			$this->rules=$rules;
		}

		if (!$this->roles) {
			$roles=null;
			Profiler::profileCallable(function() use (&$roles) {
				$roles=TMUsuariosRoles::alias('ur')
					->joinUsing(TMRoles::alias('rol'),'rol_codigo')
					->where('ur.usr_codigo',$this->usr_codigo)
					->lists('rol_nombre');
			}, "TModelUsuarios loadPermissions get Roles");
			$this->roles = $roles;
		}
		if ($permissions) {
			$this->permissions=$permissions;
		} else {
			if(!$this->usr_permissions) {
				Profiler::profileCallable(function() use (&$rules, $definicion) {
					$this->permissions=[];
					foreach($this->rules as $rule) {
						$clave=$rule["rul_clave"];
						$permission=[];
						foreach($definicion as $key=>$attribute) {
							if (($rule["rrl_atributos"] & $attribute)==$attribute) $permission[$key]=1;
						}
						$this->permissions[$clave]=$permission;
					}
				}, "TModelUsuarios loadPermissions build Permissions");
			} else {
				Profiler::profileCallable(function() use (&$rules) {
					$rules=json_decode("[".$this->usr_permissions."]",true);
					if(!$rules) {
						$rules=[];
					}
				}, "TModelUsuarios loadPermissions decode Rules");
				$this->rules = $rules;
				Profiler::profileCallable(function() use (&$roles) {
					$this->roles=json_decode("[".$this->usr_enabled_roles."]",true);
				}, "TModelUsuarios loadPermissions decode Roles");
				Profiler::profileCallable(function() use (&$rules, $definicion) {
					$this->permissions=[];
					foreach($rules as $rule) {
						$clave=$rule["rul_clave"];
						$permission=[];
						foreach($definicion as $key=>$attribute) {
							if (($rule["rrl_atributos"] & $attribute)==$attribute) $permission[$key]=1;
						}
						$this->permissions[$clave]=$permission;
					}
				}, "TModelUsuarios loadPermissions build Permissions");
			}
		}

		Koshkil::$controller->Session->write('User.u'.$this->usr_codigo.'.Permissions.Attributes',json_encode($this->permissions));
		Koshkil::$controller->Session->write('User.u'.$this->usr_codigo.'.Permissions.Rules',json_encode($this->rules));
		Koshkil::$controller->Session->write('User.u'.$this->usr_codigo.'.Permissions.Roles',json_encode($this->roles));
		return true;
	}

	/**
	 * Check if user has specific role or rule
	 * 
	 * @return bool True if user has the role or rule
	 */
	public function hasRoleOrRule() {
		$parameters=func_get_args();
		if(is_array($parameters[0])) {
			$parameters[0]=implode("|",$parameters[0]);
		}
    	$roles=explode("|",$parameters[0]);
    	$rules=$parameters[1];
		$hasRoles=$this->hasRoles($roles);
		$hasRules=$this->hasRules($rules);
    	$retVal= $hasRoles|| $this->hasRules($rules);
    	return $retVal;
    }

	/**
	 * Check if user has a specific rule or set of rules.
	 *
	 * @param string|array $ruleToCheck Rule name or array of rules to check.
	 * @param string|null $plugin Optional plugin context for permission evaluation.
	 * @return bool True if user has the rule(s).
	 */
	public function checkRule($ruleToCheck, $plugin = null/*,$combined*/) {
		// Get plugin context if not provided
		if ($plugin === null) {
			$route = Route::get();
			$plugin = $route["plugin"] ?? null;
		}
		
		if (is_array($ruleToCheck)) {
			$matches=0;
			foreach($ruleToCheck as $rule) {
	    		if (strpos($rule,".")!==false)
					list($key,$attribute)=explode(".",$rule);
	    		else {
	    			$key=$rule;
	    			$attribute=null;
	    		}
    			if (is_null($attribute)) {
    				if ($this->checkRuleWithPluginContext($key, null, $plugin)) {
						$matches++;
    				}
    			} else {
    				if ($this->checkRuleWithPluginContext($key, $attribute, $plugin)) {
						$matches++;
    				}
    			}
			}
			if ($matches==count($ruleToCheck)) return true;
		} else {
    		if (strpos($ruleToCheck,".")!==false)
				list($key,$attribute)=explode(".",$ruleToCheck);
    		else {
    			$key=$ruleToCheck;
    			$attribute=null;
    		}
			return $this->checkRuleWithPluginContext($key, $attribute, $plugin);
		}
		return false;
	}
	
	/**
	 * Internal method to check rule with plugin context awareness.
	 * 
	 * @param string $key Rule key to check
	 * @param string|null $attribute Specific attribute to check (add, edit, delete, view)
	 * @param string|null $plugin Plugin context
	 * @return bool True if user has permission
	 */
	private function checkRuleWithPluginContext($key, $attribute, $plugin) {
		// First check if user has the rule through their roles
		if (is_null($attribute)) {
			if (!isset($this->permissions[$key])) {
				return false;
			}
		} else {
			if (!isset($this->permissions[$key][$attribute])) {
				return false;
			}
		}
		
		// If no plugin context, allow access (backward compatibility)
		if (!$plugin) {
			return true;
		}
		
		if (Configure::read("Permissions.IgnorePlugins")) {
			return true;
		}
		
		// Check if the rule is used by this plugin
		// Cache plugin rule mappings to avoid repeated queries
		static $pluginRuleMappings = [];
		$cacheKey = $plugin . '_' . $key;
		
		if (!isset($pluginRuleMappings[$cacheKey])) {
			// Find the rule ID
			$rule = TMRules::where('rul_clave', $key)->first();
			if (!$rule) {
				$pluginRuleMappings[$cacheKey] = false;
				return false;
			}
			
			// Check if there's a mapping for this plugin
			$mapping = TMRulesPlugin::where('rul_codigo', $rule->rul_codigo)
								 ->where('rpl_plugin', $plugin)
								 ->first();
			
			if (!$mapping) {
				// Rule not used by this plugin, deny access
				$pluginRuleMappings[$cacheKey] = false;
				return false;
			}
			
			$pluginRuleMappings[$cacheKey] = $mapping->rpl_atributos;
		}
		
		if ($pluginRuleMappings[$cacheKey] === false) {
			return false;
		}
		
		// If checking a specific attribute, verify the plugin allows it
		if (!is_null($attribute)) {
			$attributeMap = [
				'view' => TMRules::VIEW_RECORD,
				'add' => TMRules::ADD_RECORD,
				'edit' => TMRules::EDIT_RECORD,
				'delete' => TMRules::DELETE_RECORD
			];
			
			if (isset($attributeMap[$attribute])) {
				$attributeBit = $attributeMap[$attribute];
				$pluginAttrs = $pluginRuleMappings[$cacheKey];
				
				// Check if plugin allows this attribute
				if (($pluginAttrs & $attributeBit) != $attributeBit) {
					return false;
				}
			}
		}
		
		return true;
	}

	/**
	 * Check if user has any of the specified rules
	 * 
	 * @param string|array|null $parameters Rule key(s) to check, pipe-separated or array. Supports combined rules with '&'
	 * @return bool True if user has at least one of the rules, true if null parameter
	 */
    public function hasRules($parameters) {
    	if (is_null($parameters)) return true;

		$retVal=true;
    	if (is_string($parameters))
    		$parameters=explode("|",$parameters);

    	$rules=[];
    	$hasCombinedRuleRequest=false;
    	foreach($parameters as $rule) {
    		if (strpos($rule,"&")!==false && strpos($rule,"|")===false) {
    			$hasCombinedRuleRequest=true;
    			$rules[]=explode("&",$rule);
    		} else if(strpos($rule,"|")!==false && strpos($rule,"&")===false)
    			$rules=array_merge($rules,explode("|",$rule));
    		else
    			$rules[]=$rule;
    	}

		//echo "<!-- RULES TO CHECK: ".print_r($rules,true).($hasCombinedRules?" (combined)":"")." -->\n";
    	foreach($rules as $rule) {
			if ($this->checkRule($rule)) return true;
    	}
//		Configure::write("DEBUG_RULES",false);
		return false;
    	return $hasCombinedRuleRequest?$retVal==count($rules):false;
    }

	/**
	 * Check if user has any of the specified roles
	 * 
	 * @param string|array $parameters Role name(s) to check, pipe-separated or array
	 * @return bool True if user has at least one of the roles, true if empty string
	 */
	public function hasRoles($parameters) {
    	$retVal=false;
		if (is_string($parameters) && empty($parameters)) return true;
    	if (!is_array($parameters)) $parameters=[$parameters];
		//echo "<!-- ROLES TO CHECK: ".print_r($parameters,true)." -->\n";
		$_userRoles = [];
		foreach($this->roles as $role) {
			if (is_string($role)) {
				$_userRoles[] = $role;
			} else if (is_object($role) && isset($role->rol_nombre)) {
				$_userRoles[] = $role->rol_nombre;
			}
		}
    	foreach($parameters as $role) {
			////echo "<!-- CHECKING FOR ROLE: ".print_r($parameters,true)." -->\n";
    		$roles=explode("|",$role);
			foreach($roles as $_role){
				if (in_array($_role,$_userRoles)) return true;
			}
    	}
		//Configure::write("DEBUG_RULES",false);
    	return false;
    }

	/**
	 * Check if user has a specific enabled role
	 * 
	 * @param string $role Role name to check
	 * @return bool True if the role is enabled for the user
	 */
	public function hasEnabledRoles($role) {
    	$retVal=false;
		$_role=TMRoles::where("rol_nombre",$role)->first();
		 if ($_role) {
			 $userRole=TMUsuariosRolesHabilitados::where("usr_codigo",$this->usr_codigo)->where("rol_codigo",$_role->rol_codigo)->first();
			 if ($userRole) {
				 return true;
			 }
		}
		//Configure::write("DEBUG_RULES",false);
    	return false;
    }

	/**
	 * Get the path to the user's profile image
	 * 
	 * @return string Path to profile image or default profile image
	 */
	public function profileImage() {
		$filePath=fileUtils::getFilePath("usuarios/perfil",$this->usr_codigo);
		$imgPath=$filePath."/".md5($this->usr_codigo).".jpg";
		if (!file_exists($_SERVER["DOCUMENT_ROOT"].$imgPath))
			return Koshkil::getPath('/img/defaults/profile-default.png');

		return $imgPath."?_=".rand();
	}

	/**
	 * Get the path to the user's cover image
	 * 
	 * @return string Path to cover image or default cover image
	 */
	public function coverImage() {
		$filePath=fileUtils::getFilePath("usuarios/portada",$this->usr_codigo);
		$imgPath=$filePath."/".md5($this->usr_codigo).".jpg";
		if (!file_exists($_SERVER["DOCUMENT_ROOT"].$imgPath))
			return Koshkil::getPath('/img/defaults/cover-default.png');

		return $imgPath."?_=".rand();
	}

	/**
	 * Get the path to the user's logo file
	 * 
	 * @return string Path to logo file
	 */
	public function logoPath() {
		return "/logo_{$this->usr_codigo}.jpg";
	}

	/**
	 * Get the parent user object
	 * 
	 * @return TModelUsuarios Parent user or self if no parent
	 */
	public function parent() {
		if ($this->usr_parent!='0') {
			$parentUser=TMUsuarios::alias('u',"TMUsuarios")->where('usr_codigo',$this->usr_parent)->first();
			return $parentUser;
		}
		return $this;
	}

	/**
	 * Get all child user IDs
	 * 
	 * @return array Array of child user codes
	 */
	public function children() {
		if ($this->usr_parent=='0') {
			$retVal=TMUsuarios::where('usr_parent',$this->usr_codigo)->lists('usr_codigo');
		} 
		return $retVal ?? [];
	}	

	/**
	 * Get sibling user IDs or children user IDs
	 * 
	 * @return array Array of user codes including self, siblings or children
	 */
	public function siblingOrChildren() {
		$retVal=[$this->usr_codigo];
		if ($this->usr_parent=='0') {
			$retVal=$this->children();
			$retVal[]=$this->usr_codigo;
		} else {
			$retVal=array_merge($retVal,TMUsuarios::where('usr_parent',$this->parent->usr_codigo)
				->where('usr_codigo','<>',$this->usr_codigo)
				->lists('usr_codigo'));
			$retVal[]=$this->usr_parent;
		}
		return $retVal;
	}

	/**
	 * Check if user has FTP configuration enabled
	 * 
	 * @return bool True if FTP is enabled and configured
	 */
    public function hasFtp() {
		if (Configure::read('Extensions.FTP.Enabled')===false) return false;
		$hasFtpEnabled=function_exists('ftp_connect') || function_exists('ftp_ssl_connect');
		return ($hasFtpEnabled && $this->usr_ftp_host && $this->usr_ftp_user && $this->usr_ftp_password/* && $this->usr_ftp_folder && $this->usr_ftp_url*/);
    }

	/**
	 * Upload a file to the user's FTP server
	 * 
	 * @param string $local Local file path
	 * @param string $remote Remote file path on FTP server
	 * @return void
	 */
    public function uploadFtp($local,$remote) {
		if ($this->hasFtp()) {
//            if (substr($remote,0,strlen($this->usr_ftp_folder)+2)!="/{$this->usr_ftp_folder}/")
			$ftpClient=new FTPClient($this->usr_ftp_host,$this->usr_ftp_user,$this->usr_ftp_password,$this->usr_ftp_folder);
			$ftpClient->connect();
			$ftpClient->login();
			$ftpClient->mkdir(dirname($remote));
			$ftpClient->put($local,$remote);
			$ftpClient->close();
		}
	}

	/**
	 * Delete a file from the user's FTP server
	 * 
	 * @param string $remote Remote file path on FTP server
	 * @return void
	 */
    public function deleteFtp($remote) {
		if ($this->hasFtp()) {
//            if (substr($remote,0,strlen($this->usr_ftp_folder)+2)!="/{$this->usr_ftp_folder}/")
			$ftpClient=new FTPClient($this->usr_ftp_host,$this->usr_ftp_user,$this->usr_ftp_password,$this->usr_ftp_folder);
			$ftpClient->connect();
			$ftpClient->login();
			$ftpClient->delete($remote);
			$ftpClient->close();
		}
	}

	/**
	 * Check if the current session is an impersonation
	 * 
	 * @return bool True if user is impersonated
	 */
	public function impersonated() {
		return Koshkil::$controller->Session->check("impersonator");
	}

	/**
	 * Get the user's full name
	 * 
	 * @param bool $includeTitle Whether to include the title in parentheses
	 * @return string Full name with optional title
	 */
	public function fullName($includeTitle=true) {
		return trim($this->usr_nombre." ".$this->usr_apellido).($includeTitle && $this->usr_titulo?" ($this->usr_titulo)":"");
	}

	/**
	 * Get all loaded permissions for the user
	 * 
	 * @return array Array of permissions
	 */
	public function getPermissions() {
		return $this->permissions;
	}

	/**
	 * Add roles information to the query builder
	 * 
	 * @return mixed Query builder with roles joined
	 */
	public function withRoles() {
		$builder=$this->builder();

		$alias=$builder->getAlias();
		if(!$alias) {
			$alias='u';
			$builder->alias($alias);
		}
		$builder->select('urj.usr_roles')->join(
			TMRoles::alias('urj')
				->select("urn.usr_codigo, GROUP_CONCAT(rol_nombre SEPARATOR ' / ') as usr_roles")
				->joinUsing(TMUsuariosRoles::alias('urn'),'rol_codigo')
				->group('urn.usr_codigo'),
			'urj.usr_codigo='.$alias.'.usr_codigo',
			'left',
			true
		);

		Koshkil::$db->execute("SET @@group_concat_max_len = 1048576");
		return $builder;
	}

	/**
	 * Add profile information to the query builder
	 * 
	 * @return mixed Query builder with profile joined
	 */
	public function withProfile() {
		$builder=$this->builder();

		$alias=$builder->getAlias();
		if(!$alias) {
			$alias='u';
			$builder->alias($alias);
		}
		$builder->join(
			TMPerfilesUsuarios::alias('p'),
			'p.usr_codigo='.$alias.'.usr_codigo',
			'left',
			true
		);
		return $builder;
	}

	/**
	 * Filter query to users with specific role
	 * 
	 * @param string $roleName Role name to filter by
	 * @return mixed Query builder filtered by role
	 */
	public function withRole($roleName) {
		$builder=$this->builder();

		$alias=$builder->getAlias();
		if(!$alias) {
			$alias='u';
			$builder->alias($alias);
		}
		$builder->select('r.rol_nombre')
			->join(
				TMUsuariosRoles::alias('urn'),
				"urn.usr_codigo={$alias}.usr_codigo",
				'inner'
			)
			->join(
				TMRoles::alias('r'),
				"r.rol_codigo=urn.rol_codigo",
				'inner'
			)
			->where('r.rol_nombre',$roleName)
			;

		Koshkil::$db->execute("SET @@group_concat_max_len = 1048576");
		return $builder;
	}

	/**
	 * Get all role names assigned to the user
	 * 
	 * @return array Array of role names
	 */
	public function getRoles() {
		$roles=TMRoles::alias('r')
			->select('r.*')
			->joinUsing(TMUsuariosRoles::alias('ur'),'rol_codigo')
			->where('ur.usr_codigo',$this->usr_codigo)
			->lists('rol_nombre')
			;
		return $roles;
	}

	/**
	 * Get the parent user code or self if no parent
	 * 
	 * @param mixed $user Unused parameter
	 * @return int|string Parent user code or own user code
	 */
	public function getParentUser($user = null) {
		$usr_parent=$this->usr_parent;
		if (!empty($usr_parent))
			return $usr_parent;
		else
			return $this->usr_codigo;
	}
	
	/**
	 * Add permissions information to the query builder
	 * 
	 * @return mixed Query builder with permissions and roles joined
	 */
	public function withPermissions() {
		$builder=$this->builder();
		Koshkil::$db->execute("SET @@group_concat_max_len = 1048576");

		$alias=$builder->getAlias();
		if(!$alias) {
			$alias='u';
			$builder->alias($alias);
		}
		$retVal=$builder->join(
			TMRules::alias('rules')
					->select([
						'ur.usr_codigo',
						"GROUP_CONCAT(JSON_OBJECT('rul_clave',rul_clave,'rrl_atributos',rrl_atributos) separator ',') as usr_permissions"
					])
					->joinUsing(TMRulesRoles::alias('rrl'),'rul_codigo')
					->joinUsing(TMRoles::alias('rol'),'rol_codigo')
					->joinUsing(TMUsuariosRoles::alias('ur'),'rol_codigo')
					->group('ur.usr_codigo'),
				'rules.usr_codigo='.$alias.'.usr_codigo',
				'inner',
				true
			)
			->join(
				TMUsuariosRoles::alias('roles')
					->select([
						'usr_codigo',
						"GROUP_CONCAT(JSON_OBJECT('rol_nombre',rol_nombre) separator ',') as usr_enabled_roles"
					])
					->joinUsing(TMRoles::alias('rol'),'rol_codigo')
					->group('usr_codigo'),
				'roles.usr_codigo='.$alias.'.usr_codigo',
				'inner',
				true
			)
		;
		return $retVal;
	}

	/**
	 * Get the user's WhatsApp number in international format
	 * 
	 * @return string WhatsApp number (549 + area code + phone) or empty string
	 */
	public function whatsapp() {
		if ($this->attributes['prf_codarea'] && $this->attributes['prf_telefono']) {
			$telefono="549".$this->attributes['prf_codarea'].$this->attributes['prf_telefono'];
		} else {
			$perfil=$this->perfil();
			if (!$perfil || !$perfil->prf_codarea || !$perfil->prf_telefono) {
				return '';
			}
			$telefono="549".$perfil->prf_codarea.$perfil->prf_telefono;
		}
		return str_replace(" ","",$telefono);
	}

	public function setRoles($roles= []) {
		TMUsuariosRoles::where('usr_codigo',$this->usr_codigo)->delete();
		foreach($roles as $roleName) {
			$role=TMRoles::where('rol_nombre',$roleName)->first();
			if ($role) {
				$userRole=TMUsuariosRoles::create([
					'usr_codigo' =>$this->usr_codigo,
					'rol_codigo' =>$role->rol_codigo
				]);
			}
		}
	}

	public function delete() {
		TMUsuariosRoles::where('usr_codigo',$this->usr_codigo)->delete();
		TMUsuariosRolesHabilitados::where('usr_codigo',$this->usr_codigo)->delete();
		TMPerfilesUsuarios::where('usr_codigo',$this->usr_codigo)->delete();
		parent::delete();
	}
}
