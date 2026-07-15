<?php
Koshkil::Uses('sys.web.JavascriptController');

Koshkil::UsesModel("usuarios");

class AdminJavascriptController extends JavascriptController {

    protected $openAccess=false;

    protected function isLoggedIn() {
        if ($this->Session->check($this->sessionUser())) {
            $this->usuario=TMUsuarios::find($this->Session->read($this->sessionUser()));
            return true;
        } else {
			$this->Response->setMimeType('text/json');
			$this->Response->setCode(403);
			$this->Response->setBody(json_encode(['status'=>'403','message'=>'Access Denied']));
			return $this->Response;
		}
    }

    protected function checkPermissions() {
        $this->usuario->loadPermissions();
        if ((!empty($this->strictRules) && !$this->usuario->hasRules($this->strictRules)) || (!empty($this->rules) && !$this->usuario->hasRoleOrRule("Superusuario",$this->rules))) {
			$this->Response->setMimeType('text/json');
			$this->Response->setCode(403);
			$this->Response->setBody(json_encode(['status'=>'403','message'=>'Access Denied']));
			return $this->Response;
        }
    }

}