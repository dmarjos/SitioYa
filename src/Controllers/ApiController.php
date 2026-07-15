<?php
Koshkil::usesModel('usuarios');
Koshkil::uses("sys.tools.inflector");

class ApiController extends Controller {

	private function callApiMethod($action, $parameters = []) {
		Configure::write('Api.Request.Parameters', $parameters);
		
		// Set API language if provided in parameters
		if (isset($parameters['language']) && in_array($parameters['language'], Configure::read('I18n.availableLanguages'))) {
			I18n::setLanguage($parameters['language']);
		}
		
		$actionParts = explode(".",$action);
		$ns = [];
		$plugin = false;
		if ($actionParts[0] == 'plugins') {
			array_shift($actionParts);
			$plugin = array_shift($actionParts);
			if (!$plugin) {
				return [
					'status' => 'fail',
					'message' => __('api.error.action_not_recognized_plugin', [
						'format' => 'plugins.PLUGIN_NAME.CLASS.METHOD'
					], 'api'),
				];
			}
			$ns += [
				'plugins',
				$plugin,
				'api',
			];
		} else {
			$ns += [
				'com',
				'api',
			];
		}
		$class = array_shift($actionParts);
		if (!$class) {
			return [
				'status' => 'fail',
				'message' => __('api.error.action_not_recognized_class', [
					'format' => ($plugin ? 'plugins.' . $plugin . '.' : '') . 'CLASS.METHOD'
				], 'api'),
			];
		} else {
			$ns[] = $class;
		}
		$method = array_shift($actionParts);
		if (!$method) {
			return [
				'status' => 'fail',
				'message' => __('api.error.action_not_recognized_method', [
					'format' => ($plugin ? 'plugins.' . $plugin . '.' : '') . 'CLASS.METHOD'
				], 'api'),
			];
		}
		Koshkil::uses(implode(".",$ns));
		$className = Inflector::camelize($class."_api_controller");
		$supplier=new $className();
		if(!method_exists($supplier, $method)) {
			return [
				'status' => 'fail',
				'message' => __('api.error.method_not_found', [
					'class' => ($plugin ? 'plugins.' . $plugin . '.' : '') . $class
				], 'api'),
			];
		}
		$retVal=$supplier->{$method}();
		return $retVal;
	}

    public function index() {
		if (!$this->Request->isPost()) {
			$retVal=["status"=>"fail","message"=>__('api.error.access_denied', [], 'api')];
		}
		$user = $this->authenticate($this->Request->username, $this->Request->password );
		if (!$user) {
			//dump_var([$this->Request->username, $this->Request->password]);
			return $this->jsonize($this->returnError());
		}
		Configure::write('Api.Login.User', $user->record());
		$parameters = $this->Request->all();
		foreach(['username', 'password', 'action'] as $key) {
			unset($parameters[$key]);
		}

		if ($this->Request->action == 'batch.call') {
			$retVal = [];
			$bulk = is_array($parameters['bulk']) ? $parameters['bulk'] : json_decode($parameters['bulk'], true);
			foreach($bulk as $action => $bulkParameters) {
				$retVal[$action] = $this->callApiMethod($action, $bulkParameters);
			}
		} else {
			$retVal = $this->callApiMethod($this->Request->action, $parameters);
		}
		return $this->jsonize($retVal);
    }

	private function jsonize($retVal) {
        $body=arrayUtils::utf8_encode($retVal);
		$this->Response->setBody(json_encode($body));
	}
	protected function authenticate($user, $pass) {
		$this->usuario=TMUsuarios::where("usr_user",$user)
			->where('usr_estado',1)
			->first();
		if ($this->usuario) {
			$passOk = passwordUtils::createHash ( $pass, $this->usuario->usr_pass );
			if ($passOk != $this->usuario->usr_pass) {
				$retVal = false;
			} else {
				$retVal = $this->usuario;
			}
		} else {
			$retVal = false;
		}
		return $retVal;
	}

	private function returnError($type = "json", $message = null) {
		$translatedMessage = $message ?? __('api.error.authentication_failure', [], 'api');
		$results = $this->returnize ( array (
			"result" => "error",
			"message" => $translatedMessage
		), $type );
		return $results;
	}

	private function returnize($data, $type) {
		switch ($type) {
			case "json" :
				$data = arrayUtils::sanitizeStrings ( $data, false );
				//$retVal = json_encode ( $data );
				return $data;
				break;
			case "xml" :
				$data = arrayUtils::sanitizeStrings ( $data );
				try {
					$xml = xmlcreator::createXML ( 'root', $data );
				} catch ( Exception $e ) {
					$this->debugOutput ( $e->getMessage () );
				}
				return $xml->saveXML ();
				break;
		}
	}
}