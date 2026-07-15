<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::usesModel('opciones.opciones');

class AdminController extends AdminSuperController {
    
    public function init() {
        $retVal=parent::init();
        if($retVal instanceof Response) {
            return $retVal;
        }
        if (!$this->usuario && $this->openAccess) {
            return;
        }
        $related=$this->usuario->parent()->usr_codigo;
        //dump_var($related);
        $resumen=[];
        if ($this->usuario) {
            if ($this->usuario->hasRules('subusuarios')) {
                $usr_parent=$this->usuario->usr_codigo;
                if ($this->usuario->usr_parent!=0) {
                    $usr_parent=$this->usuario->usr_parent;
                }
                $resumen["usuarios"]=TMUsuarios::where('usr_parent',$usr_parent)->get()->count();
            }
            //Faltaria el Conteo de Tickets cuando este listo el sistema de soporte
            //dump_var($resumen);
            $shortcuts=[];
            if($this->usuario->hasRoles('Superusuario')) {
                $shortcuts[]=["titulo"=>__('roles', [], 'menu'),"icon"=>"key","url"=>Koshkil::getLink('/admin/sistema/roles/listado')];
                $shortcuts[]=["titulo"=>__('rules', [], 'menu'),"icon"=>"group","url"=>Koshkil::getLink('/admin/sistema/reglas/listado')];
                $shortcuts[]=["titulo"=>__('users', [], 'menu'),"icon"=>"user","url"=>Koshkil::getLink('/admin/sistema/usuarios/listado')];
                $shortcuts[]=["titulo"=>__('messages', [], 'menu'),"icon"=>"envelope","url"=>Koshkil::getLink('/admin/mensajes/listado')];
                $shortcuts[]=["titulo"=>__('cache', [], 'menu'),"icon"=>"hdd-o","url"=>Koshkil::getLink('/admin/sistema/cache/index')];
    
                $enabledLogin = TMOpciones::where('usr_codigo',0)
                    ->where('opc_variable','login_status')
                    ->first();
                $enabled = !$enabledLogin ? true :  ($enabledLogin->opc_value == 1);
                $shortcuts[]=["titulo"=>__('login_users', [], 'menu') . " " . ($enabled ? 'HABILITADO' : 'DESHABILITADO') . "<br><small>Haga click para " . ($enabled ? 'des' : '') . "habilitar el login</small>", "class" => $enabled ? "lazur-bg" : "red-bg","icon"=>($enabled ? 'check' : 'ban'),"url"=>Koshkil::getLink('/admin/sistema/switch_login')];
                $shortcuts[]=["titulo"=>__('close_all_sessions', [], 'menu'),"icon" => "sign-out","url"=>Koshkil::getLink('/admin/cuentas/logout_users')];
            } else if($this->usuario->hasRoles('CoAdmin')) {
                $shortcuts[]=["titulo"=>__('users', [], 'menu'),"icon"=>"user","url"=>Koshkil::getLink('/admin/sistema/usuarios/listado')];
                $shortcuts[]=["titulo"=>__('messages', [], 'menu'),"icon"=>"envelope","url"=>Koshkil::getLink('/admin/mensajes/listado')];
            } else {
                if ($this->usuario->hasRules('subusuarios')) $shortcuts[]=["titulo"=>"ADMINISTRACI&Oacute;N DE<br/>USUARIOS","icon"=>"group","url"=>Koshkil::getLink('/admin/usuarios/listado')];
                //dump_var($this);
                $shortcuts[]=["titulo"=>"Update<br/>Cache","icon"=>"support","url"=>Koshkil::getLink('/admin/cuentas/clear_cache')];                
            }
            $resumen["shortcuts"]=$shortcuts;
        }
        $this->set($resumen);
    }

	public function index(){
        //$this->view->assign("template","index.tpl");
    }

    public function logout() {
		if ($_SESSION) {
			$this->usuario->fill(['usr_ulogout'=>date('Y-m-d H:i:s',time())])->update();
			if (Configure::read('Extensions.Chat.Enabled')===true) {
                $pusher=new Pusher\Pusher(Configure::read("Extensions.Pusher.AppKey"), Configure::read("Extensions.Pusher.AppSecret"), Configure::read("Extensions.Pusher.AppId"), ['cluster' => Configure::read("Extensions.Pusher.AppCluster")]);
                $pusher->trigger(Configure::read('Extensions.Pusher.Channel'),"user-disconnect",['user_id'=>$this->usuario->usr_codigo]);
			}
			if ($this->Session->check('Session.Impersonator')) {
                $this->Session->write($this->sessionUser(),$this->Session->read('Session.Impersonator'));
                $this->Session->delete('Session.Impersonator');
				Koshkil::$controller->Session->write('flash_message',__('messages.info.session_closed','messages'));
				$this->Request->redirect("/admin/sistema/usuarios/listado");
			} else {
                session_destroy();
            }

		}
		$this->Request->redirect('/admin');
		die();
    }
}