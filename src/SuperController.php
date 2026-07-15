<?php
Koshkil::Uses('sys.tools.utils.passwordUtils');

Koshkil::UsesModel("usuarios");

class SuperController extends Controller {
    
    protected $openAccess=true;
    
    public $templateFile='main.tpl';
	public $templateFolder="front";

    protected function init() {
        Configure::write('System.DefaultController', 'index');
        Configure::write('Templates.Theme', 'ciaohost');
        $retVal=parent::init();
        if($retVal instanceof Response) {
            return $retVal;
        }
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
        $usuario = @$_REQUEST["email"];
        $password = @$_REQUEST["password"];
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
					$this->Session->write($this->sessionUser(),$user->usr_codigo);
					$this->Session->write('valido',true);
					$this->usuario = $user;
					if (Configure::read('Extensions.EnableChat')===true) {
						$pusher=new Pusher\Pusher(Configure::read("Extensions.Pusher.AppKey"), Configure::read("Extensions.Pusher.AppSecret"), Configure::read("Extensions.Pusher.AppId"), ['cluster' => Configure::read("Extensions.Pusher.AppCluster")]);
						$pusher->trigger(Configure::read('Extensions.Pusher.Channel'),"user-connect",['user_id'=>$this->usuario->usr_codigo]);
					}
					Koshkil::Reload();
				} else {
	                Configure::write("error_message", __('errors.invalid_credentials_login', [], 'errors'));
				}
            } else {
                Configure::write("error_message", __('errors.invalid_credentials_login', [], 'errors'));
            }
        }
    }
}