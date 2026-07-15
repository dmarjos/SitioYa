<?php
Koshkil::uses('com.AdminAjaxController');
Koshkil::UsesModel('mensajes.mensajes');
Koshkil::UsesModel('mensajes.carpetas_mensajes');

class CarpetasController extends AdminAjaxController {

    public function obtenerListado() {
        $messagesFolders=TMCarpetasMensajes::verificarCarpetas();
        switch($this->Request->carpeta) {
            case 'enviados':
                $mensajes=TMMensajes::where('msg_autor',$this->usuario->usr_codigo)
                    ->where('msf_codigo',$messagesFolders["folder_id"]['enviados'])
                    ->get();
                break;
            case 'borradores':
                $mensajes=TMMensajes::where('msg_autor',$this->usuario->usr_codigo)
                    ->where('msf_codigo',$messagesFolders["folder_id"]['borradores'])
                    ->get();
                break;
            case 'papelera':
                $mensajes=TMMensajes::where("(usr_codigo='{$this->usuario->usr_codigo}' or msg_autor='{$this->usuario->usr_codigo}')")
                    ->where('msf_codigo',$messagesFolders["folder_id"]['papelera'])
                    ->get();
                break;
            default:
                $mensajes=TMMensajes::where('usr_codigo',$this->usuario->usr_codigo)
                    ->where('msf_codigo',$messagesFolders["folder_id"][$this->Request->carpeta])
                    ->get();
                break;
        }
        $retVal=[
            'rows'=>[]
        ];
        foreach($mensajes as $mensaje) {
            $retVal['rows'][]=[
                'remitente'=>$mensaje->remitente()->fullName(),
                'destinatario'=>$mensaje->destinatario()->fullName(),
                'asunto'=>$mensaje->msg_asunto,
                'fecha'=>date("d/m/Y H:i",strtotime($mensaje->msg_enviado)),
                'id'=>$mensaje->msg_codigo,
                'estado'=>$mensaje->msg_estado,
                'rowClass'=>(($mensaje->msg_estado&TMMensajes::MSG_UNREAD)===TMMensajes::MSG_UNREAD)?'unread':'',
                'adjuntos'=>$mensaje->adjuntos()->count()>0
            ];
        }
        $this->jsonize($retVal);
    }

}