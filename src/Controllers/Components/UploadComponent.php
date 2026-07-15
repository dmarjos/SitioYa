<?php
Koshkil::uses('sys.web.Controller.Component');

class UploadComponent extends Component 
{

    public function initialize(Controller $controller) {
        parent::initialize($controller);
    }

    public function processUpload() {

        $usr_codigo=Configure::read('USR_CODIGO_LIBRARY');
        if (!$usr_codigo)
            $usr_codigo=$this->controller->usuario->getParentUser();

        $user=TMUsuarios::find($usr_codigo);

        $relativePath="/webroot/users-uploads/{$usr_codigo}/galleries/{$this->controller->Request->gal_grupo}/";
        $uploadDirectory=$_SERVER["DOCUMENT_ROOT"].Koshkil::getPath($relativePath);

		if (!file_exists($uploadDirectory))
			fileUtils::mkdir($relativePath);
        
    }

}