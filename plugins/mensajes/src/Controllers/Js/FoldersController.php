<?php 
Koshkil::uses('com.AdminJavascriptController');
Koshkil::UsesModel('mensajes.mensajes');
Koshkil::UsesModel('mensajes.carpetas_mensajes');

class FoldersController extends AdminJavascriptController {
    public function javascript() {
        $messagesFolders=TMCarpetasMensajes::verificarCarpetas();
        $js="var messagesFolders=JSON.parse('".json_encode($messagesFolders)."')";
        $this->Response->setBody($js);
    }

}