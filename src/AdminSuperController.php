<?php
Koshkil::Uses('sys.tools.utils.passwordUtils');
Koshkil::Uses('sys.tools.utils.totpUtils');

Koshkil::UsesModel("usuarios");
Koshkil::UsesModel("opciones.opciones");
Koshkil::UsesModel('mensajes.carpetas_mensajes');

class AdminSuperController extends Controller {
    
    protected $openAccess=false;
    
    public $templateFile='main.tpl';
    public $templateFolder="admin";
	public $messagesFolders=[];	
	protected $autoOpenMenu=true;

    public function create() {
        if($this->usuario && ($this->usuario instanceof TModelUsuarios)) {
            WebElements::addScript('/js/plugins/koshkil/acl.js');
            WebElements::addScript('/admin/js/permissions.js');
        }
    }

    protected function init() {
        Configure::write('System.DefaultController', 'admin');
        Configure::write('Templates.Theme', 'inspinia');
        $retVal=parent::init();
        if($retVal instanceof Response) {
            return $retVal;
        }
		if (!$this->usuario) return true;
		if(!$this->usuario->getPermissions()) $this->usuario->loadPermissions();
		#if ($this->isAjax) return true;
        $this->messagesFolders=TMCarpetasMensajes::verificarCarpetas();

		$this->set([
			'usuario'=>$this->usuario
		]);

		$route=Route::get();
		$uri=$route['uri'];
        $menu=[
			"inicio"=>[
				"text"=>__('home', [], 'menu'),
				"iconmenu"=>"fa fa-home",
				"link"=>Koshkil::GetLink('admin'),
			],
			"sistema"=>array(
				"rules"=>"usuarios|roles",
				"roles"=>"Superusuario",
				"text"=>__('administration', [], 'menu'),
                "iconmenu"=>"fa fa-gears",
				"options"=>array(
					"reglas"=>["text"=>__('rules', [], 'menu'),"roles"=>"Superusuario","rules"=>"reglas","link"=>Koshkil::GetLink('admin/sistema/reglas/listado')],
					"roles"=>["text"=>__('roles', [], 'menu'),"roles"=>"Superusuario","rules"=>"roles","link"=>Koshkil::GetLink('admin/sistema/roles/listado')],
					"usuarios"=>["text"=>__('user_list', [], 'menu'),"roles"=>"Superusuario","rules"=>"usuarios","link"=>Koshkil::GetLink('admin/sistema/usuarios/listado')],
				)
			),
			"usuarios"=>array(
				"rules"=>"subusuarios",
				"roles"=>"",
				"text"=>__('users', [], 'menu'),
                "iconmenu"=>"fa fa-user",
				"link"=>Koshkil::GetLink('admin/usuarios/listado')
			),
        ];
		
		$menu=array_merge_recursive($menu,PluginsManager::loadMenu());

		uasort($menu,[$this,"ordenarMenu"]);
		//dump_var($menu);
		if($this->autoOpenMenu) {
			$uri=preg_replace("#^admin/#","",$uri);
			$uriParts=explode("/",$uri);
			$activeMenu="";
			if (count($uriParts)>=3) {
				$activeMenu=array_shift($uriParts);
				$activeSubmenu=array_shift($uriParts);
				if(isset($menu[$activeMenu]['options']) && $activeSubmenu && !isset($menu[$activeMenu]['options'][$activeSubmenu])) {
					$activeSubmenu=array_shift($uriParts);
				} else if ($activeSubmenu && isset($menu[$activeMenu]['options'][$activeSubmenu]['options'])) {
					$activeSubSubmenu=array_shift($uriParts);
				}
			} else if(count($uriParts)==2) {
				$activeMenu=array_shift($uriParts);
				$activeSubmenu=null;
			} else {
				preg_match_all('#([^/]*)/([^/]*)/([^\.]*)\.php#si',$uri,$matches,PREG_SET_ORDER);
				if (!$matches) {
					preg_match_all('#([^/]*)/([^\.]*)\.php#si',$uri,$matches,PREG_SET_ORDER);
					if($matches) {
					list($activeMenu,$activeSubmenu)=explode("/",$matches[0][2]);
					}
			} else {
					$activeMenu=$matches[0][1];
					list($activeSubmenu,$s)=explode("/",$matches[0][2]);
				}
			}
			if ($activeMenu!="") {
				$menu[$activeMenu]["status"]="open";
				if (isset($menu[$activeMenu]["options"])) {
					if ($activeSubmenu!="") {
						if ($menu[$activeMenu]["options"][$activeSubmenu]['options']) {
							$menu[$activeMenu]["options"][$activeSubmenu]["status"]='open';
							$menu[$activeMenu]["options"][$activeSubmenu]['options'][$activeSubSubmenu]["active"]=true;
						} else {
							$menu[$activeMenu]["options"][$activeSubmenu]["active"]=true;
						}
					}
				}
			}
		} else {
			$menu=$this->setActiveMenu($menu);
		}

		if ($uriParts[0]=="admin"){
			$menu["inicio"]=[
				"text"=>__('home', [], 'menu'),
				"iconmenu"=>"fa fa-home",
				"link"=>Koshkil::GetLink('admin'),
				"status"=>"open",
			];
		}
		$parent=$this->usuario->parent();
		if ($parent->usr_titulo) {
			$this->title=$parent->usr_titulo;
        }
		$physPath=fileUtils::createDirectory("/webroot/users-uploads/usuarios");
		if (file_exists("{$physPath}".$parent->logoPath)) {
			$this->view->assign("logo",Koshkil::GetLink("/users-uploads/usuarios").$parent->logoPath);
		}
		$this->view->assign("menu",$menu);
		foreach(PluginsManager::$installedPlugins as $plugin) {
			$className=Inflector::camelize($plugin)."AdminHook";
			if(Koshkil::Uses("plugins.{$plugin}.hooks.admin.admin_hook",['useClassName'=>$className])) {
				$className::init();
			}
		}
    }

	protected function setActiveMenu($menu) {
		return $menu;
	}
    protected function isLoggedIn() {
        if ($this->Request->accion=="resetPassword" && $this->Request->step) {
            $this->openAccess=true;
            return true;
        }
        if ($this->Session->check($this->sessionUser())) {
            $this->usuario=TMUsuarios::find($this->Session->read($this->sessionUser()));
            if (!$this->Session->check('lastVisit')) {
                $this->usuario->fill(['usr_uvisita'=>date('Y-m-d H:i:s',time())])->update();
                $this->Session->write('lastVisit',true);
            }
            return true;
        } else
            return false;
    }

	protected function processLogin() {
        $usuario = $this->Request->email;
        $password = $this->Request->password;
		$isAjax = $this->Request->isAjax();

        $enabledLogin = TMOpciones::where('usr_codigo',0)
            ->where('opc_variable','login_status')
            ->first();


        $loginEnabled = !$enabledLogin ? true :  ($enabledLogin->opc_value == 1);

		if ($usuario && $password) {
            $user=TMUsuarios::orWhere([
					["usr_email",$usuario],
					['usr_user',$usuario]
				])
                ->joinUsing(TMUsuariosRoles::alias('ur'),'usr_codigo')
                ->first();

            if ($user) {
				$passOk = passwordUtils::createHash ($password,$user->usr_pass);
				if ($passOk) {
                    $userCanLogin = true;
                    $user->loadPermissions();
					if (!$user->hasRoles('Superusuario') && !$loginEnabled) {
                        $maintenanceMessage = __('errors.system_maintenance', [], 'errors');
                        if ($isAjax) {
                            $this->jsonize([
                                'status' => 'error',
                                'message' => $maintenanceMessage,
                            ]);
                        } else {
                            Configure::write("error_message", $maintenanceMessage);
                        }
                    } else {
						if ($isAjax) {
                            if ($user->usr_enable_mfa==1 && $user->usr_enabled_mfa==1) {
                                $userCanLogin = false;
                                if (!$this->Request->mfa_pin) {
                                    return $this->jsonize([
                                        'status' => 'mfa'
                                    ]);
                                } else {
                                    $userCanLogin = totpUtils::verifyKey($user->usr_email,$this->Request->mfa_pin);
                                }
                            } 
                        }
						if ($userCanLogin) {
							$this->Session->write($this->sessionUser(),$user->usr_codigo);
							$this->Session->write('valido',true);
							$this->usuario = $user;
							if (Configure::read('Extensions.EnableChat')===true) {
								$pusher=new Pusher\Pusher(Configure::read("Extensions.Pusher.AppKey"), Configure::read("Extensions.Pusher.AppSecret"), Configure::read("Extensions.Pusher.AppId"), ['cluster' => Configure::read("Extensions.Pusher.AppCluster")]);
								$pusher->trigger(Configure::read('Extensions.Pusher.Channel'),"user-connect",['user_id'=>$this->usuario->usr_codigo]);
							}
                            if ($isAjax) {
                                $this->jsonize([
                                    'status' => 'ok'
                                ]);
                            } else {
								Koshkil::Reload();
							}
						} else {
                            $this->jsonize([
                                'status' => 'error',
                                'message' => __('errors.invalid_mfa', [], 'errors'),
                            ]);
						}
					}
				} else {
					$invalidMsg = __('errors.invalid_credentials_login', [], 'errors');
					if ($isAjax) {
						$this->jsonize([
							'status' => 'error',
							'message' => $invalidMsg,
						]);
					} else {
						Configure::write("error_message", $invalidMsg);
					}
				}
            } else {
				$invalidMsg = __('errors.invalid_credentials_login', [], 'errors');
				if ($isAjax) {
					$this->jsonize([
						'status' => 'error',
						'message' => $invalidMsg,
					]);
				} else {
					Configure::write("error_message", $invalidMsg);
				}
			}
        }
    }

	private function ordenarMenu($a,$b) {
		if ($a["text"]==__('home', [], 'menu')) return -1;
		if($a["text"]==$b["text"]) return 0;
		return ($a["text"]>$b["text"]?1:-1);
	}

	protected function jsonize($var) {
        $body=arrayUtils::utf8_encode($var);
		$this->Response->setBody(json_encode($body));
	}
}
