<?php
Koshkil::uses('com.AdminAjaxController');
Koshkil::UsesModel('mensajes.mensajes');
Koshkil::UsesModel('mensajes.carpetas_mensajes');

class MensajesController extends AdminAjaxController {

    public function deleteForever() {
        $messagesFolders=TMCarpetasMensajes::verificarCarpetas();

        $mensaje=TMMensajes::where('msg_codigo',$this->Request->msg_codigo)
            ->where('msf_codigo',$messagesFolders["folder_id"][$this->Request->folder])
            ->first();
        if(!$mensaje) {
            $retVal=[
                'status'=>'error',
                'message'=>__('errors.message_not_found', [], 'errors')
            ];
        } else if($mensaje->usr_codigo==$this->usuario->usr_codigo || $mensaje->msg_autor==$this->usuario->usr_codigo) {
            foreach($mensaje->adjuntos() as $adjunto) {
                $adjunto->delete();
            }
            $mensaje->delete();
            $retVal=[
                'status'=>'ok',
            ];
        } else {
            $retVal=[
                'status'=>'error',
                'message'=>__('errors.access_denied', [], 'errors')
            ];
        }
        $this->jsonize($retVal);
    }

    public function moveToTrash() {
        $messagesFolders=TMCarpetasMensajes::verificarCarpetas();

        if (is_array($this->Request->msg_codigo)) {
            $mensajes=TMMensajes::where('msg_codigo','IN',$this->Request->msg_codigo)
                ->where('msf_codigo',$messagesFolders["folder_id"][$this->Request->folder])
                ->where("(usr_codigo='{$this->usuario->usr_codigo}' || msg_autor='{$this->usuario->usr_codigo}')")
                ->get();
            if(!$mensajes) {
                $retVal=[
                    'status'=>'error',
                    'message'=>__('errors.message_not_processed', [], 'errors')
                ];
            } else {
                foreach($mensajes as $mensaje) {
                    $mensaje->fill([
                        'msf_codigo'=>$messagesFolders["folder_id"]['papelera']
                    ])->update();
                }
                $retVal=[
                    'status'=>'ok',
                ];
            }
        } else {
            $mensaje=TMMensajes::where('msg_codigo',$this->Request->msg_codigo)
                ->where('msf_codigo',$messagesFolders["folder_id"][$this->Request->folder])
                ->first();
            if(!$mensaje) {
                $retVal=[
                    'status'=>'error',
                    'message'=>__('errors.message_not_found', [], 'errors')
                ];
            } else if($mensaje->usr_codigo==$this->usuario->usr_codigo || $mensaje->msg_autor==$this->usuario->usr_codigo) {
                $mensaje->fill([
                    'msf_codigo'=>$messagesFolders["folder_id"]['papelera']
                ])->update();
                $retVal=[
                    'status'=>'ok',
                ];
            } else {
                $retVal=[
                    'status'=>'error',
                    'message'=>__('errors.access_denied', [], 'errors')
                ];
            }
        }
        $this->jsonize($retVal);
    }

    public function markRead() {
        $messagesFolders=TMCarpetasMensajes::verificarCarpetas();

        $msgs=$this->Request->msg_codigo;
        if (is_array($msgs)) {
            $mensajes=TMMensajes::where('msg_codigo','IN',$this->Request->msg_codigo)
                ->where('msf_codigo',$messagesFolders["folder_id"][$this->Request->folder])
                ->where("(usr_codigo='{$this->usuario->usr_codigo}' || msg_autor='{$this->usuario->usr_codigo}')")
                ->get();
            if(!$mensajes) {
                $retVal=[
                    'status'=>'error',
                    'message'=>__('errors.message_not_processed', [], 'errors')
                ];
            } else {
                foreach($mensajes as $mensaje) {
                    $mensaje->fill([
                        'msg_estado'=>$mensaje->msg_estado-TMMensajes::MSG_UNREAD
                    ])->update();
                }
                $retVal=[
                    'status'=>'ok',
                ];
            }
        }
        $this->jsonize($retVal);
    }

    public function markImportant() {
        $messagesFolders=TMCarpetasMensajes::verificarCarpetas();

        if (is_array($this->Request->msg_codigo)) {
            $mensajes=TMMensajes::where('msg_codigo','IN',$this->Request->msg_codigo)
                ->where('msf_codigo',$messagesFolders["folder_id"][$this->Request->folder])
                ->where("(usr_codigo='{$this->usuario->usr_codigo}' || msg_autor='{$this->usuario->usr_codigo}')")
                ->get();
            if(!$mensajes) {
                $retVal=[
                    'status'=>'error',
                    'message'=>__('errors.message_not_processed', [], 'errors')
                ];
            } else {
                foreach($mensajes as $mensaje) {
                    $mensaje->fill([
                        'msg_estado'=>$mensaje->msg_estado+TMMensajes::MSG_IMPORTANT
                    ])->update();
                }
                $retVal=[
                    'status'=>'ok',
                ];
            }
        }
        $this->jsonize($retVal);
    }

}