<?php
Koshkil::Uses('com.AdminSuperController');

class UsuariosController extends AdminSuperController {

    protected $roles=['Superusuario','Administrador','Subusuarios'];
    protected $rules=['subusuarios'];

    public function listado($parent=null) {
        if($this->usuario->hasRoles('Superusuario') || ($this->usuario->hasRoles('Administrador') && $this->usuario->hasRules('usuarios'))) {
            $this->breadcrumb=array(
                ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
                ["texto"=>__('breadcrumb.system', [], 'common'),"link"=>""],
                ["texto"=>__('breadcrumb.users', [], 'common'),"link"=>($parent && $this->Request->subusuarios==1)?Koshkil::getLink('/admin/sistema/usuarios/listado'):''],
                ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true],
            );
            if($parent && $this->Request->subusuarios==1) {
                $this->set(['usr_parent'=>$parent]);
            }
        } else if($this->usuario->hasRules('subusuarios')){
            if($this->Request->filterPlugin && in_array($this->Request->filterPlugin,PluginsManager::$installedPlugins??[])) {
                $plugin = $this->Request->filterPlugin;
                $sjc = PluginsManager::readPluginConfig($plugin,'Usuarios');
            }
            $breadcrumbTitle = ($sjc && $sjc['breadcrumb']) ? $sjc['breadcrumb'] : 'Sub-Usuarios';
            $this->breadcrumb=array(
                ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
                ["texto"=>$breadcrumbTitle,"link"=>""],
                ["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true],
            );
        }
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/js/admin/sistema/usuarios.js');
        if($this->Request->filterRole) {
            $this->Session->write('System.Usuarios.filterRole',$this->Request->filterRole);
        } else {
            $this->Session->delete('System.Usuarios.filterRole');
        }
        if($this->Request->filterPlugin && in_array($this->Request->filterPlugin,PluginsManager::$installedPlugins??[])) {
            $plugin = $this->Request->filterPlugin;
            $physicalPath=Configure::read('System.PhysicalPath')."/plugins/{$plugin}/webroot/js/admin/sistema/usuarios.js";
            if(file_exists($physicalPath)) {
                WebElements::addScript("/{$plugin}/js/admin/sistema/usuarios.js");
            }
            $this->Session->write('System.Usuarios.filterPlugin',$plugin);
            $sjc = PluginsManager::readPluginConfig($plugin,'Usuarios');
            Configure::write('System.Javascript.config', ['Usuarios' => $sjc]);
        } else {
            $this->Session->delete('System.Usuarios.filterPlugin');
            foreach(PluginsManager::$installedPlugins as $plugin) {
                $physicalPath=Configure::read('System.PhysicalPath')."/plugins/{$plugin}/webroot/js/admin/sistema/usuarios.js";
                if(file_exists($physicalPath)) {
                    WebElements::addScript("/{$plugin}/js/admin/sistema/usuarios.js");
                }
            }
        }
        $this->set([
            'readonly'=>$this->Request->readonly,
        ]);
    }

    public function editar($id=null) {
        
        WebElements::addStyle('/css/plugins/abs-checkbox/abs-checkbox.css');
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/js/plugins/koshkil/jquery-upload-preview.js');
        WebElements::addScript('/js/plugins/koshkil/image-previewer.js');
        WebElements::addScript('/js/admin/sistema/usuarios/editar.js');

        WebElements::addScript('/webroot/js/plugins/jquery-ui/jquery-ui.min.js');
        WebElements::addStyle('/webroot/css/plugins/jquery-ui/jquery-ui.min.css');

        WebElements::addScript('/webroot/js/common/dateTimeOptions.js');
        
        if($this->usuario->hasRoles('Superusuario') || ($this->usuario->hasRoles('Administrador') && $this->usuario->hasRules('usuarios'))) {
            $this->breadcrumb=[            
                ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
                ["texto"=>__('breadcrumb.system', [], 'common')],
            ];
        } else {
            $this->breadcrumb=[            
                ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ];
        }
        if ($this->Request->subusuarios) {
            if ($this->Request->readonly) {
                $parent=TMUsuarios::find($this->Request->parent);
                $nombreUsuario=$parent->fullName();
            } else {
                $nombreUsuario=$this->usuario->fullName();
            }
            if($this->Request->filterPlugin && in_array($this->Request->filterPlugin,PluginsManager::$installedPlugins??[])) {
                $plugin = $this->Request->filterPlugin;
                $sjc = PluginsManager::readPluginConfig($plugin,'Usuarios');
            }
            $breadcrumbTitle = ($sjc && $sjc['breadcrumb']) ? $sjc['breadcrumb'] : 'Sub Usuarios';
            $usuariosUrl = ($sjc && $sjc['url']) ? $sjc['url'] : '/admin/usuarios';

            $this->breadcrumb[]=["texto"=>__('breadcrumb.users', [], 'common'),"link"=>($this->usuario->hasRoleOrRule('Superusuario|Administrador','usuarios')?Koshkil::getLink('/admin/sistema/usuarios/listado'):Koshkil::getLink($usuariosListado . '/listado'))];
            $this->breadcrumb[]=["texto"=>$nombreUsuario];


            $this->breadcrumb[]=["texto"=>$breadcrumbTitle];

            $this->set([
                "usr_parent"=>$this->Request->parent
            ]);
        } else {
            $this->breadcrumb[]=["texto"=>__('breadcrumb.users', [], 'common'),"link"=>Koshkil::getLink('/admin/sistema/usuarios/listado')];
        }

        if(!$id) {
            $this->breadcrumb[]=["texto"=>__('breadcrumb.add', [], 'common'),"active"=>true];
        } else {
            if($id==1) {
                $this->Session->write('error_message','El usuario indicado no puede ser editado');
                $this->Request->redirect('/admin/sistema/usuario/listado');
                return;
            }
            $usuario=TMUsuarios::find($id);
            if(!$usuario) {
                $this->Session->write('error_message','El usuario indicado no existe');
                $this->Request->redirect('/admin/sistema/usuario/listado');
                return;
            }

            if (!$this->usuario->hasRoles(['Superusuario']) && $usuario->usr_parent!=$this->usuario->usr_codigo) {
                $this->Session->write("error_message",'El usuario indicado no es subusuario de la cuenta actual. Acceso denegado');
                $this->Request->redirect('/admin/sistema/usuarios/listado');
            }
    
            $usuario->loadPermissions();
            if(!$this->Request->isPost()) {
                $usuario->asPost("usr_");
                if($this->Request->subusuarios=='1' && $usuario->perfil()) $usuario->perfil->asPost('prf_');
            }
            $this->breadcrumb[]=["texto"=>$usuario->fullName()];
            $this->breadcrumb[]=["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true];

            $this->set([
                "record"=>$usuario
            ]);

            if ($this->Request->filterPlugin && in_array($this->Request->filterPlugin,PluginsManager::$installedPlugins??[])) {
                $plugin = $this->Request->filterPlugin;
                $className=Inflector::camelize($plugin)."AdminHook";
                if(Koshkil::Uses("plugins.{$plugin}.hooks.admin.admin_hook",['useClassName'=>$className])) {
                    if (method_exists($className,"usuarios_edit")) {
                        $retVal = $className::usuarios_edit($usuario);
                        if (!$retVal) {
                            $this->Session->write('error_message','Ha ocurrido un error al procesar el plugin "'.$plugin.'"');
                            Route::setAction('listado');
                            return $this->listado();
                        }
                    }
                }
                $physicalPath=Configure::read('System.PhysicalPath')."/plugins/{$plugin}/webroot/js/admin/sistema/usuarios/edicion.js";
                if(file_exists($physicalPath)) {
                    WebElements::addScript("/{$plugin}/js/admin/sistema/usuarios/edicion.js");
                }
                if ($sjc) {
                    Configure::write('System.Javascript.config', ['Usuarios' => $sjc]);
                }
            } else {
                foreach(PluginsManager::$installedPlugins as $plugin) {
                    $className=Inflector::camelize($plugin)."AdminHook";
                    if(Koshkil::Uses("plugins.{$plugin}.hooks.admin.admin_hook",['useClassName'=>$className])) {
                        if (method_exists($className,"usuarios_edit")) {
                            $retVal = $className::usuarios_edit($usuario);
                            if (!$retVal) {
                                $this->Session->write('error_message','Ha ocurrido un error al procesar el plugin "'.$plugin.'"');
                                Route::setAction('listado');
                                return $this->listado();
                            }
                        }
                    }
                    $physicalPath=Configure::read('System.PhysicalPath')."/plugins/{$plugin}/webroot/js/admin/sistema/usuarios/edicion.js";
                    if(file_exists($physicalPath)) {
                        WebElements::addScript("/{$plugin}/js/admin/sistema/usuarios/edicion.js");
                    }
                }
            }
            $this->breadcrumb+=[
                ["texto"=>$usuario->fullName(),"link"=>""],
                ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true],
            ];
        }

        $schemesDir=dir($_SERVER["DOCUMENT_ROOT"].'/webroot'.Koshkil::getThemePath('/schemes/css'));
        $schemes=[];
        while($css=$schemesDir->read()) {
            if (substr($css,0,1)=='.') continue;
            if(count(explode(".",$css))>2) continue;
            $schemes[]=basename($css,".css");
        }

        if ($this->Request->subusuarios=='1') {
            $usr_parent=$this->usuario->usr_codigo;
            if ($this->usuario->usr_parent!=0) {
                $usr_parent=$this->usuario->usr_parent;
            }
            $roles_habilitados=[];
            $roles=TMRoles::alias('r')
                ->select("r.*")
                ->joinUsing(TMUsuariosRolesHabilitados::alias('urh'),'rol_codigo')
                ->where('usr_codigo',$usr_parent)
                ->where('rol_codigo','<>','1')
                ->order('rol_nombre')
                ->get();
        } else {
            $roles=TMRoles::where('rol_codigo','<>','1')->order('rol_nombre')->get();
            $roles_habilitados=$roles;
            $this->view->assign("roles",$roles);
            $this->view->assign("roles_habilitados",$roles);
        }

        $this->set([
            "schemes"=>$schemes,
            "roles"=>$roles,
            "roles_habilitados"=>$roles_habilitados,
        ]);

    }

    public function actualizar() {
        $usuario=TMUsuarios::find($this->Request->id);
        if (!$usuario) {
            $this->Session->write("error_message","El usuario solicitado no existe");
            $this->Request->redirect('/admin/sistema/usuarios/listado');
        }

        if (!$this->usuario->hasRoles(['Superusuario']) && $usuario->usr_parent!=$this->usuario->usr_codigo) {
            $this->Session->write("error_message",'El usuario indicado no es subusuario de la cuenta actual. Acceso denegado');
            $this->Request->redirect('/admin/sistema/usuarios/listado');
        }

        $roles=$this->Request->roles;
        if(!$roles) $roles=[];
        if ($this->Request->subusuarios=='1') {
            $rolCliente=TMRoles::where('rol_nombre','Cliente')->first();
            $roles[$rolCliente->rol_codigo]=$rolCliente->rol_codigo;

            if($this->Request->filterPlugin && in_array($this->Request->filterPlugin,PluginsManager::$installedPlugins??[])) {
                $plugin = $this->Request->filterPlugin;
                $sjc = PluginsManager::readPluginConfig($plugin,'Usuarios');
            }
        }
        $urlListado = ($sjc && $sjc['url']) ? $sjc['url'] : '/admin/usuarios';
        if (!$this->Request->nombre || !$this->Request->user || !$this->Request->email || !$roles) {
            Koshkil::setError("nombre");
            Koshkil::setError("user");
            Koshkil::setError("email");
            if (!$roles) Koshkil::setError("roles",true);
            $this->Session->write('error_message','Por favor complete los campos requeridos');
            Route::setAction('editar');
            return $this->editar($this->Request->id);
        }
        if ($this->Request->password && ($this->Request->re_password!=$this->Request->password)) {
            Koshkil::setError("password");
            Koshkil::setError("re_password");
            $this->Session->write('error_message','Las contrase&ntilde;as no coinciden');
            Route::setAction('editar');
            return $this->editar($this->Request->id);
        }
        if (!stringUtils::isEmail($this->Request->email)) {
            Koshkil::setError("email",true);
            $this->Session->write('error_message','Por favor ingrese una direccion de email valida');
            Route::setAction('editar');
            return $this->editar($this->Request->id);
        }
        if (TMUsuarios::where("usr_email",$this->Request->email)->where('usr_codigo','<>',$usuario->usr_codigo)->first()) {
            $this->Session->write('error_message','La direcci&ocute;n de email ingresada ya se encuentra en uso por otro usuario');
            Route::setAction('editar');
            return $this->editar($this->Request->id);
        }
        if (TMUsuarios::where("usr_user",$this->Request->user)->where('usr_codigo','<>',$usuario->usr_codigo)->first()) {
            $this->Session->write('error_message','El nombre de usuario ingresado ya se encuentra en uso');
            Route::setAction('editar');
            return $this->editar($this->Request->id);
        }
        $usuario->fill(array(
            "usr_user"=>$this->Request->user,
            "usr_nombre"=>$this->Request->nombre,
            "usr_apellido"=>$this->Request->apellido,
            "usr_email"=>$this->Request->email,
            "usr_empresa"=>$this->Request->empresa,
            "usr_css_scheme"=>$this->Request->css_scheme,
            "usr_ftp_host"=>$this->Request->ftp_host,
            "usr_ftp_user"=>$this->Request->ftp_user,
            "usr_ftp_password"=>$this->Request->ftp_password,
            "usr_ftp_url"=>$this->Request->ftp_url,
            "usr_ftp_folder"=>$this->Request->ftp_folder
        ));
        if ($this->Request->password) {
            $usuario->usr_pass=passwordUtils::createHash($this->Request->password);
        }

        $usuario->update();
        $errors=[];

		foreach(PluginsManager::$installedPlugins as $plugin) {
			$className=Inflector::camelize($plugin)."AdminHook";
			if(Koshkil::Uses("plugins.{$plugin}.hooks.admin.admin_hook",['useClassName'=>$className])) {
                if (method_exists($className,"usuarios_update")) {
                    $retVal = $className::usuarios_update($usuario);
                    if (!$retVal) {
                        $this->Session->write('error_message','Ha ocurrido un error al procesar el plugin "'.$plugin.'"');
                        Route::setAction('editar');
                        return $this->editar();
                    }
                }
			}
		}


        if ($this->Request->subusuarios) {
            $perfil=[
                'prf_ciudad'=>$this->Request->ciudad,
                'prf_provincia'=>$this->Request->provincia,
                'prf_dni'=>$this->Request->dni,
                'prf_fecha_nacimiento'=>$this->Request->fecha_nacimiento,
                'prf_codarea'=>$this->Request->codarea,
                'prf_telefono'=>$this->Request->telefono,
            ];
            if ($usuario->perfil()) {
                $usuario->perfil->fill($perfil)->update();
            } else {
                $perfil["usr_codigo"]=$this->Request->id;
                TMPerfilesUsuarios::create($perfil);
            }

            $requirementsFile=array(
                "profile"=>array(
                    "min_width"=>500,
                    "min_height"=>500,
                    "max_width"=>500,
                    "max_height"=>500,
                    "type"=>"image/(jpeg|jpg|png|gif)",
                    "max_size"=>"2M"
                ),
            );
            if ($this->Request["deleted-profile"]) {
                if ($this->usuario->imagenPerfil()) $this->usuario->imagenPerfil()->delete();
            }
            if($this->Request->isUploadedFile("file_profile")) {
                $fileOk=fileUtils::uploadedFileIsValid("file_profile",$requirementsFile[$tipo]);
                if($fileOk["status"]!='ok') {
                    $errors[]="La imagen de perfil es inv&aacute;lida. Motivo: {$fileOk["reason"]}";
                } else {
                    fileUtils::processSingleUpload("file_profile",$usuario,"usuarios","image","profile",true);
                }
            }

        }

        TMUsuariosRoles::where('usr_codigo',$usuario->usr_codigo)->delete();

        if($this->Request->ruleFilter) {
            $rule=TMRules::where('rul_nombre',$this->Request->ruleFilter)->first();
            $role=TMRulesRoles::where('rul_codigo',$rule->rul_codigo)->first();
            $roles[$role->rol_codigo]=$role->rol_codigo;
        }

        if ($roles && is_array($roles)) {
            foreach($roles as $rol) {
                TMUsuariosRoles::create(array(
                    "usr_codigo"=>$usuario->usr_codigo,
                    "rol_codigo"=>$rol
                ));
            }
        }

        TMUsuariosRolesHabilitados::where('usr_codigo',$usuario->usr_codigo)->delete();
        if ($this->Request->roles_habilitados && is_array($this->Request->roles_habilitados)) {
            foreach($this->Request->roles_habilitados as $rol) {
                TMUsuariosRolesHabilitados::create(array(
                    "usr_codigo"=>$usuario->usr_codigo,
                    "rol_codigo"=>$rol
                ));
            }
        }

//        dump_var($_FILES);
        $requirementsFile=array(
            "logo"=>array(
                "min_width"=>50,
                "min_height"=>50,
                "type"=>"image/(jpeg|jpg|png|gif)",
                "max_size"=>"2M"
            ),
            "favicon"=>array(
                "max_width"=>50,
                "max_height"=>50,
                "type"=>"image/vnd.microsoft.icon",
                "max_size"=>"100K"
            ),
        );
        foreach(["logo","favicon"] as $tipo) {
            if ($this->Request["deleted-{$tipo}"]) {
                $method="wl".ucwords($tipo);
                if ($usuario->{$method}) $usuario->{$method}->delete();
                continue;
            }
            if($this->Request->isUploadedFile("file_{$tipo}")) {
                $fileOk=fileUtils::uploadedFileIsValid("file_{$tipo}",$requirementsFile[$tipo]);
                if($fileOk["status"]!='ok') {
                    $errors[]="El archivo {$tipo} es inv&aacute;lido. Motivo: {$fileOk["reason"]}";
                    continue;
                }
                fileUtils::processSingleUpload("file_{$tipo}",$usuario,"usuarios","image",$tipo,true);
            }
  		}
        if (!empty($errors)) {
            Configure::write("error_message",implode("<br/>",$errors));
            Route::setAction('editar');
            return $this->editar($this->Request->id);
        }
        if ($this->Request->subusuarios=='1')
            $this->Request->redirect($urlListado . '/listado');
        else
            $this->Request->redirect('/admin/sistema/usuarios/listado');
    }

    public function insertar() {
        $roles=$this->Request->roles;
        if(!$roles) {
            $roles=[];
        }
        if ($this->Request->subusuarios=='1') {
            $rolCliente=TMRoles::where('rol_nombre','Cliente')->first();
            $roles[$rolCliente->rol_codigo]=$rolCliente->rol_codigo;
        }
        if (!$this->Request->nombre || !$this->Request->user || !$this->Request->email || !$this->Request->password || !$this->Request->re_password || !$roles) {
            Koshkil::setError("nombre");
            Koshkil::setError("user");
            Koshkil::setError("email");
            Koshkil::setError("password");
            Koshkil::setError("re_password");
            if (!$roles) Koshkil::setError("roles",true);
            $this->Session->write('error_message','Por favor complete los campos requeridos');
            Route::setAction('editar');
            return $this->editar();
        }
        if (!stringUtils::isEmail($this->Request->email)) {
            Koshkil::setError("email",true);
            $this->Session->write('error_message','Por favor ingrese una direccion de email valida');
            Route::setAction('editar');
            return $this->editar();
        }
        if ($this->Request->password!=$this->Request->re_password) {
            Koshkil::setError("password",true);
            Koshkil::setError("re_password",true);
            $this->Session->write('error_message','Las contrase&ntilde;as no concuerdan');
            Route::setAction('editar');
            return $this->editar();
        }
        if (TMUsuarios::where("usr_email",$this->Request->email)->first()) {
            $this->Session->write('error_message','La direcci&ocute;n de email ingresada ya se encuentra en uso por otro usuario');
            Route::setAction('editar');
            return $this->editar();
        }
        if (TMUsuarios::where("usr_user",$this->Request->user)->first()) {
            $this->Session->write('error_message','El nombre de usuario ingresado ya se encuentra en uso');
            Route::setAction('editar');
            return $this->editar();
        }

        $newUser=[
            "usr_user"=>$this->Request->user,
            "usr_nombre"=>$this->Request->nombre,
            "usr_apellido"=>$this->Request->apellido,
            "usr_email"=>$this->Request->email,
            "usr_css_scheme"=>$this->Request->css_scheme?:'',
            "usr_titulo"=>"",
            "usr_pass"=>passwordUtils::createHash($this->Request->password),
        ];

        if ($this->Request->subusuarios=='1') {
            $usr_parent=$this->usuario->usr_codigo;
            if ($this->usuario->usr_parent!=0) {
                $usr_parent=$this->usuario->usr_parent;
            }
            $newUser["usr_parent"]=$usr_parent;
        } else {
            $newUser=array_merge($newUser,[
                "usr_ftp_host"=>$this->Request->ftp_host,
                "usr_ftp_user"=>$this->Request->ftp_user,
                "usr_ftp_password"=>$this->Request->ftp_password,
                "usr_ftp_folder"=>$this->Request->ftp_folder,
                "usr_ftp_url"=>$this->Request->ftp_url,
            ]);
        }
        $usuario=TMUsuarios::create($newUser);

		foreach(PluginsManager::$installedPlugins as $plugin) {
			$className=Inflector::camelize($plugin)."AdminHook";
			if(Koshkil::Uses("plugins.{$plugin}.hooks.admin.admin_hook",['useClassName'=>$className])) {
                if (method_exists($className,"usuarios_insert")) {
                    $retVal = $className::usuarios_insert($usuario);
                    if (!$retVal) {
                        $this->Session->write('error_message','Ha ocurrido un error al procesar el plugin "'.$plugin.'"');
                        Route::setAction('editar');
                        return $this->editar();
                    }
                }
			}
		}

        if ($this->Request->subusuarios) {
            $perfil=[
                'prf_ciudad'=>$this->Request->ciudad,
                'prf_provincia'=>$this->Request->provincia,
                'prf_dni'=>$this->Request->dni,
                'prf_codarea'=>$this->Request->codarea,
                'prf_telefono'=>$this->Request->telefono,
                'usr_codigo'=>$usuario->usr_codigo
            ];

            TMPerfilesUsuarios::create($perfil);
            $requirementsFile=array(
                "profile"=>array(
                    "min_width"=>500,
                    "min_height"=>500,
                    "max_width"=>500,
                    "max_height"=>500,
                    "type"=>"image/(jpeg|jpg|png|gif)",
                    "max_size"=>"2M"
                ),
            );
            if ($this->Request["deleted-profile"]) {
                if ($this->usuario->imagenPerfil()) $this->usuario->imagenPerfil()->delete();
            }
            if($this->Request->isUploadedFile("file_profile")) {
                $fileOk=fileUtils::uploadedFileIsValid("file_profile",$requirementsFile[$tipo]);
                if($fileOk["status"]!='ok') {
                    $errors[]="La imagen de perfil es inv&aacute;lida. Motivo: {$fileOk["reason"]}";
                } else {
                    fileUtils::processSingleUpload("file_profile",$usuario,"usuarios","image","profile",true);
                }
            }
        }

        if ($roles && is_array($roles)) {
            foreach($roles as $rol) {
                TMUsuariosRoles::create([
                    "usr_codigo"=>$usuario->usr_codigo,
                    "rol_codigo"=>$rol
                ]);
            }
        }

        if ($this->Request->roles_habilitados && is_array($this->Request->roles_habilitados)) {
            foreach($this->Request->roles_habilitados as $rol) {
                TMUsuariosRolesHabilitados::create([
                    "usr_codigo"=>$usuario->usr_codigo,
                    "rol_codigo"=>$rol
                ]);
            }
        }

        $requirementsFile=array(
            "logo"=>array(
                "min_width"=>50,
                "min_height"=>50,
                "type"=>"image/(jpeg|jpg|png|gif)",
                "max_size"=>"2M"
            ),
            "favicon"=>array(
                "max_width"=>50,
                "max_height"=>50,
                "type"=>"image/vnd.microsoft.icon",
                "max_size"=>"100K"
            ),
        );
        foreach(["logo","favicon"] as $tipo) {
            $fileOk=fileUtils::uploadedFileIsValid("file_{$tipo}",$requirementsFile[$tipo]);
            if($fileOk["status"]!='ok') {
                $errors[]="El archivo {$tipo} es inv&aacute;lido. Motivo: {$fileOk["reason"]}";
                continue;
            }
            fileUtils::processSingleUpload("file_{$tipo}",$usuario,"usuarios","image","");
  		}


        $this->Request->redirect($this->Request->subusuarios==1?'/admin/usuarios/listado':'/admin/sistema/usuarios/listado');
    }

    public function eliminar() {
        if($this->Request->id==1) {
            $this->Session->write('error_message','El usuario indicado no puede ser editado');
            Route::setAction('listado');
            return $this->listado();
        }
        
        $usuario=TMUsuarios::find($this->Request->id);
        if (!$this->usuario->hasRoles(['Superusuario']) && $usuario->usr_parent!=$this->usuario->usr_codigo) {
            $this->Session->write('error_message','El usuario indicado no es subusuario de la cuenta actual. Acceso denegado');
            Route::setAction('listado');
            return $this->listado();
        }

        if (!$usuario) {
            $this->Session->write('error_message','El usuario indicado no existe');
            Route::setAction('listado');
            return $this->listado();
        }

		foreach(PluginsManager::$installedPlugins as $plugin) {
			$className=Inflector::camelize($plugin)."AdminHook";
			if(Koshkil::Uses("plugins.{$plugin}.hooks.admin.admin_hook",['useClassName'=>$className])) {
                if (method_exists($className,"usuarios_delete")) {
                    $retVal = $className::usuarios_delete($usuario);
                    if (!$retVal) {
                        $this->Session->write('error_message','Ha ocurrido un error al procesar el plugin "'.$plugin.'"');
                        Route::setAction('listado');
                        return $this->listado();
                    }
                }
			}
		}

        $usuario->delete();
        $this->Request->redirect('/admin/sistema/usuarios/listado');
    }

    public function personificar($user_id) {
        if ($this->Session->check("User.Impersonator")) {
            Koshkil::$controller->Session->write('error_message','Ya existe una sesi&oacute;n suplantada');
            $this->Request->redirect("/admin");
        }
        if (!$this->usuario->hasRoleOrRule('Superusuario','impersonar')) {
            $this->Session->write('error_message','No tiene permisos para esta acci&oacute;n');
            Route::setAction('listado');
            return $this->listado();
        }
        $usuario=TMUsuarios::find($user_id);
        if (!$usuario) {
            $this->Session->write('error_message','El usuario a suplantar no existe');
            Route::setAction('listado');
            return $this->listado();
        }
        $this->Session->write("Session.Impersonator",$this->usuario->usr_codigo);
        $this->Session->write($this->sessionUser(),$usuario->usr_codigo);

        $usuario->fill(['usr_uvisita'=>date('Y-m-d H:i:s',time())])->update();
        if (Configure::read('Extensions.Chat.Enabled')===true) {
            $pusher=new Pusher\Pusher(Configure::read("Extensions.Pusher.AppKey"), Configure::read("Extensions.Pusher.AppSecret"), Configure::read("Extensions.Pusher.AppId"), ['cluster' => Configure::read("Extensions.Pusher.AppCluster")]);
            $pusher->trigger(Configure::read('Extensions.Pusher.Channel'),"user-connect",['user_id'=>$this->usuario->usr_codigo]);
        }

        $this->Session->write('flash_message','Se ha iniciado una sesi&oacute;n suplantada');
        $this->Request->redirect("/admin");

    }

    public function usuariosLog() {
        
    }
}