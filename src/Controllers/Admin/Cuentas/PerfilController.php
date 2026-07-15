<?php
Koshkil::Uses('com.AdminSuperController');

class PerfilController extends AdminSuperController {

    public function index() {
        
        WebElements::addScript('/js/plugins/koshkil/jquery-upload-play.js');
        WebElements::addScript('/js/plugins/koshkil/jquery-upload-preview.js');
        WebElements::addScript('/js/plugins/koshkil/image-previewer.js');
        WebElements::addScript('/js/plugins/davidshim/qrcode.js');
        WebElements::addScript('/js/admin/cuenta/perfil.js');
        WebElements::addScript('/js/admin/cuenta/mfa.js');
        
        $this->breadcrumb=[            
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.profile', [], 'common'),"link"=>""],
            ["texto"=>__('breadcrumb.edit', [], 'common'),"active"=>true],
        ];

        if(!$this->Request->isPost()) {
            $this->usuario->asPost("usr_");
            if($this->usuario->perfil()) $this->usuario->perfil->asPost('prf_');
        }

        $this->set([
            "record"=>$this->usuario
        ]);

        $schemesDir=dir($_SERVER["DOCUMENT_ROOT"].'/webroot'.Koshkil::getThemePath('/schemes/css'));
        $schemes=[];
        while($css=$schemesDir->read()) {
            if (substr($css,0,1)=='.') continue;
            if(count(explode(".",$css))>2) continue;
            $schemes[]=basename($css,".css");
        }

        $this->set([
            "schemes"=>$schemes,
        ]);

    }

    public function actualizar() {
        if (!$this->Request->nombre || !$this->Request->email) {
            Koshkil::setError("nombre");
            Koshkil::setError("email");
            $this->Session->write('error_message','Por favor complete los campos requeridos');
            Route::setAction('index');
            return $this->index();
        }
        if ($this->Request->password && ($this->Request->re_password!=$this->Request->password)) {
            Koshkil::setError("password");
            Koshkil::setError("re_password");
            $this->Session->write('error_message','Las contrase&ntilde;as no coinciden');
            Route::setAction('index');
            return $this->index();
        }
        if (!stringUtils::isEmail($this->Request->email)) {
            Koshkil::setError("email",true);
            $this->Session->write('error_message','Por favor ingrese una direccion de email valida');
            Route::setAction('index');
            return $this->index();
        }
        if (TMUsuarios::where("usr_email",$this->Request->email)->where('usr_codigo','<>',$this->usuario->usr_codigo)->first()) {
            $this->Session->write('error_message','La direcci&ocute;n de email ingresada ya se encuentra en uso por otro usuario');
            Route::setAction('index');
            return $this->index();
        }
        if (TMUsuarios::where("usr_user",$this->Request->user)->where('usr_codigo','<>',$this->usuario->usr_codigo)->first()) {
            $this->Session->write('error_message','El nombre de usuario ingresado ya se encuentra en uso');
            Route::setAction('index');
            return $this->index();
        }
        $this->usuario->fill(array(
            "usr_nombre"=>$this->Request->nombre,
            "usr_apellido"=>$this->Request->apellido,
            "usr_email"=>$this->Request->email,
            "usr_empresa"=>$this->Request->empresa,
            "usr_css_scheme"=>$this->Request->css_scheme,
        ));
        if ($this->Request->password)
            $this->usuario->usr_pass=passwordUtils::createHash($this->Request->password);

        $this->usuario->update();
        $errors=[];
        $requirementsFile=array(
            "profile"=>array(
                "min_width"=>250,
                "min_height"=>250,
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
                fileUtils::processSingleUpload("file_profile",$this->usuario,"usuarios","image","profile",true);
            }
        }
        if (!empty($errors)) {
            Configure::write("error_message",implode("<br/>",$errors));
            Route::setAction('index');
            return $this->index();
        }
        $this->Request->redirect('/admin');
    }

}