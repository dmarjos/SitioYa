<?php
Koshkil::uses('sys.web.Rest.RestProvider');

class UsuariosApiController extends RestProvider {

    /**
     * Summary of createUsername
     * 
     * Creates a random user name
     */
    private function createUsername($string_name="", $rand_no = 200){
        $string_name=preg_replace("/[^a-zA-Z]/","",$string_name);
        $username_parts = array_filter(explode(" ", strtolower($string_name))); //explode and lowercase name
        $username_parts = array_slice($username_parts, 0, 2); //return only first two array parts

        $part1 = (!empty($username_parts[0]))?substr($username_parts[0], 0,8):""; //cut first name to 8 letters
        $part2 = (!empty($username_parts[1]))?substr($username_parts[1], 0,5):""; //cut second name to 5 letters
        $part3 = ($rand_no)?rand(0, $rand_no):"";

        $username = $part1. str_shuffle($part2). $part3; //str_shuffle to randomly shuffle all characters
        return $username;
    }

    /*
    public function obtenerUsuario() {
        $parameters=Application::$page->request->all();

        $user=TMUsuarios::where('usr_user',$parameters["username"])->first();
        if ($parameters["usr_codigo"]) {
            $subUsuario=TMUsuarios::where('usr_parent',$user->usr_codigo)
                ->where($parameters["use_hash"]?'usr_hash':'usr_codigo',$parameters["usr_codigo"])
                ->first()
            ;
            if ($subUsuario) {
                $retVal = true;
            } else {
                $retVal = false;
            }
        } else {
            $usernameColumn='usr_user';
            if (strpos($parameters["subuser"],"@")!==false)
                $usernameColumn="usr_email";
            $subUsuario=TMUsuarios::where('usr_parent',$user->usr_codigo)
                ->where($usernameColumn,$parameters["subuser"])
                ->where('usr_estado',1)
                ->first()
            ;
            if ($subUsuario) {
                $passOk = passwordUtils::createHash ( $parameters["pass"], $subUsuario->usr_pass );
                if ($passOk != $subUsuario->usr_pass) {
                    $retVal = false;
                } else {
                    $retVal = true;
                }
            } else {
                $retVal = false;
            }
        }
        if ($retVal) {
            $roles=TMUsuariosRoles::where('usr_codigo',$subUsuario->usr_codigo)->get();
            $usr_roles=[];
            foreach($roles as $role) $usr_roles[]=$role->rol_codigo;
            $retVal=$subUsuario->record();
            $retVal["usr_roles"]=$usr_roles;
            $logins=TMLoginUsuarios::where('usr_codigo',$subUsuario->usr_codigo)
                ->where('lgn_address',$parameters["remote_address"])
                ->order('lgn_fecha_hora','desc')
                ->first();
            if($logins) {
                $retVal["is_logged_in"]='1';
            } else {
                $retVal["is_logged_in"]='0';
            }
        }
        return array(
            "users"=>$retVal
        );
    }

    */

    /**
     * Summary of obtenerUsuario
     */
    public function obtenerUsuario() {
        $request=Configure::read('Api.Request.Parameters');
        $apiUser=Configure::read('Api.Login.User');

        if ($request['user_codigo'] == $apiUser['usr_codigo']) {
            return $apiUser;
        } else {
            $user = TMUsuarios::where('usr_parent', $apiUser['usr_codigo'])
                ->where('usr_codigo', $request['usr_codigo'])
                ->first();
            if ($user) {
                return $user->record();
            }
        }

        $retVal=[
            "status"=>"error",
        ];

        return $retVal;
    }

    /**
     * Summary of obtenerPerfilUsuario() 
     * 
     * Gets the user profile, with the enabled plugins 
     */
    public function obtenerPerfilUsuario() {
        $request=Configure::read('Api.Request.Parameters');
        $apiUser=Configure::read('Api.Login.User');

        $profile = TMPerfilesUsuarios::where('usr_codigo', $request['usr_codigo'])->first();
        $retVal = [
            'status'=>'error'
        ];
        if($profile) {
            $retVal = $profile->record();
            foreach(PluginsManager::$installedPlugins as $plugin) {
                $className=Inflector::camelize($plugin)."ApiHook";
                if(Koshkil::Uses("plugins.{$plugin}.hooks.api.api_hook",['useClassName'=>$className])) {
                    if (method_exists($className,"getProfile")) {
                        $pluginProfile = $className::getProfile($request['usr_codigo']);
                        if ($pluginProfile) {
                            $retVal[$plugin] = $pluginProfile->record();
                        }
                    }
                }
            }
        }
        return $retVal;
    }
    
    /**
     * Summary of actualizarPerfilUsuario() 
     * 
     * Update the user profile, along with the enabled plugins profile data
     */
    public function actualizarPerfilUsuario() {
        $request=Configure::read('Api.Request.Parameters');
        $apiUser=Configure::read('Api.Login.User');

        $profile = TMPerfilesUsuarios::where('usr_codigo', $request['usr_codigo'])->first();
        $retVal = [
            'status'=>'error'
        ];
        if($profile) {
            $retVal = [
                'status'=>'ok'
            ];
            $profileFields = [
                'nombre' => 'prf_nombre_mostrar',
                'ciudad' => 'prf_ciudad',
                'provincia' => 'prf_provincia',
                'pais' => 'prf_pais',
                'dni' => 'prf_dni',
                'codarea' => 'prf_codarea',
                'telefono' => 'prf_telefono',
                'fecha_nacimiento' => 'prf_fecha_nacimiento',
            ];
            $newProfileData = [];
            foreach($profileFields as $field => $dbField) {
                if(isset($request[$field]) && $request[$field] !== null) {
                    $newProfileData[$dbField] = $request[$field];
                }
            }
            if (isset($request['notas']) && $request['notas'] !== null) {
                $newProfileData['prf_notas'] = $request['notas'];
            }
            if($newProfileData) {
                $profile->fill($newProfileData)->update();
            }
            foreach(PluginsManager::$installedPlugins as $plugin) {
                if (!$request[$plugin]) {
                    continue;
                }
                $className=Inflector::camelize($plugin)."ApiHook";
                if(Koshkil::Uses("plugins.{$plugin}.hooks.api.api_hook",['useClassName'=>$className])) {
                    if (method_exists($className,"updateProfile")) {
                        $className::updateProfile($request['usr_codigo'], $request[$plugin]);
                    }
                }
            }
        }
        return $retVal;
    }
    
    /**
     * Summary of loginUsuario
     * 
     * Authenticates a sub user
     */
    public function loginUsuario() {
        $request=Configure::read('Api.Request.Parameters');

        $retVal = [];
        if (!$request['subuser'] || !$request['pass']) {
            $retVal=[
                "status"=>"error",
                "message"=>__('errors.required_fields','errors'),
                "fields"=>[],
            ];
            if ($request['subuser']=='') $retVal["fields"]['subuser']=1;
            if ($request['pass']=='') $retVal["fields"]['pass']=1;
            return $retVal;
        }

        $apiUser=Configure::read('Api.Login.User');
        if ($request['subuser'] == $apiUser['usr_user']) {
            $passOk = passwordUtils::createHash($request['pass'],$apiUser['usr_pass']);
            if ($passOk) {
                $retVal = $apiUser;
                unset($retVal['usr_pass']);
                $retVal['status'] = 'ok';
            } else {
                $retVal=[
                    "status"=>"error",
                    "message"=>"Acceso Denegado",
                ];
            }
        } else {
            $column = (strpos($request['subuser'],'@') !== false) ? 'usr_email' : 'usr_user';
            $user = TMUsuarios::where('usr_parent', $apiUser['usr_codigo'])
                ->where('usr_estado','1')
                ->where($column, $request['subuser'])
                ->first();
            if ($user) {
                $passOk = passwordUtils::createHash($request['pass'],$user->usr_pass);
                if ($passOk == $user->usr_pass) {
                    $retVal = $user->record();
                    $user->fill(['usr_uvisita' => date('Y-m-d H:i:s')])->update();
                    unset($retVal['usr_pass']);
                    $retVal['status'] = 'ok';
                } else {
                    $retVal=[
                        "status"=>"error",
                        "message"=>"Acceso Denegado",
                    ];
                }
            }
        }

        if($retVal['status'] == 'ok') {
            $roles=TMUsuariosRoles::where('usr_codigo',$retVal['usr_codigo'])->get();
            $usr_roles=[];
            foreach($roles as $role) { 
                $usr_roles[]=$role->rol_codigo;
            }
            $retVal["usr_roles"]=$usr_roles;
        }
        return $retVal;
    }

    /**
     * Summary of registerUser
     * 
     * Creates a new subuser belonging to the authenticated Rest client
     */
    public function registerUser() {
        $request=Configure::read('Api.Request.Parameters');

        if (!$request['usr_nombre'] || !$request['usr_apellido'] || !$request['usr_email'] || !$request['usr_password'] || !$request['verify_password']) {
            $retVal=[
                "status"=>"error",
                "message"=>__('errors.required_fields','errors'),
                "fields"=>[],
            ];
            if ($request['usr_nombre']=='') $retVal["fields"]['usr_nombre']=1;
            if ($request['usr_apellido']=='') $retVal["fields"]['usr_apellido']=1;
            if ($request['usr_email']=='') $retVal["fields"]['usr_email']=1;
            if ($request['usr_password']=='') $retVal["fields"]['usr_password']=1;
            if ($request['verify_password']=='') $retVal["fields"]['verify_password']=1;
            return $retVal;
        }
        if (!stringUtils::isEmail($request['usr_email'])) {
            $retVal=[
                "status"=>"error",
                "message"=>__('invalid_email','validation'),
                "fields"=>[
                    "usr_email"
                ]
            ];
            return $retVal;
        }
        if ($request['usr_password']!=$request['verify_password']) {
            $retVal=[
                "status"=>"error",
                "message"=>__('passwords_must_match','validation'),
                "fields"=>[
                    "usr_password",
                    "verify_password",
                ]
            ];
            return $retVal;
        }

        $apiUser=Configure::read('Api.Login.User');
        $checkEmail=TMUsuarios::where("usr_email",$request['usr_email'])->first();
        
        if ($checkEmail) {
            if ($checkEmail->usr_parent!=$apiUser['usr_codigo']) {
                $retVal=[
                    "status"=>"error",
                    "message"=>__('email_in_use','errors'),
                    "fields"=>[
                        "usr_email"
                    ]
                ];
                return $retVal;
            }
        } else {
            $newUser=[
                "usr_user"=>$this->createUsername($request['usr_nombre']." ".$request['usr_apellido']),
                "usr_nombre"=>$request['usr_nombre'],
                "usr_apellido"=>$request['usr_apellido'],
                "usr_email"=>$request['usr_email'],
                "usr_pass"=>passwordUtils::createHash($request['usr_password']),
                "usr_parent"=>$apiUser['usr_codigo']
            ];
            if ($request['usr_estado']) {
                $newUser["usr_estado"]=$request['usr_estado'];
            }
            $usuario=TMUsuarios::create($newUser);
            if ($request['rol_codigo']) {
                TMUsuariosRoles::create([
                    "usr_codigo"=>$usuario->usr_codigo,
                    "rol_codigo"=>$request['rol_codigo']
                ]);
            } else if ($request['assign_roles']) {
                $rolesToAssign = is_array($request['assign_roles']) ? $request['assign_roles'] : explode(",", $request['assign_roles']);
                foreach($rolesToAssign as $role2assign) {
                    if(!$role2assign) {
                        continue;
                    }
                    $role = TMRoles::where('rol_nombre', trim($role2assign))
                        ->first();
                    if ($role) {
                        TMUsuariosRoles::create([
                            "usr_codigo"=>$usuario->usr_codigo,
                            "rol_codigo"=>$role->rol_codigo,
                        ]);
                    }
                }
            }
            $retVal=[
                "status"=>"ok",
                "usr_codigo"=>$usuario->usr_codigo,
            ];
        }

        return $retVal;
    }
};