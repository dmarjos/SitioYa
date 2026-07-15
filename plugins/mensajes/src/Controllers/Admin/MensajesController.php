<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::UsesModel('mensajes.mensajes');
Koshkil::UsesModel('mensajes.carpetas_mensajes');

class MensajesController extends AdminSuperController {

    public function ver($carpeta, $id, $print=false) {
        if($print) {
            $this->templateFile="print.tpl";
        }
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.messaging', [], 'common'),"link"=>""],
            ["texto"=>ucwords($carpeta),"link"=>"/admin/mensajes/{$carpeta}"],
            ["texto"=>__('breadcrumb.view_message', [], 'common'),"link"=>"","active"=>true],
        );
        WebElements::addStyle('/mensajes/css/style.css');
        WebElements::addScript('/mensajes/js/admin/mensajes.js');
        WebElements::addScript('/mensajes/js/admin/ver.js');

        $mensaje=TMMensajes::alias('m')
            ->select('m.*')
            ->select('mf.msf_nombre')
            ->join(TMCarpetasMensajes::alias('mf'),'m.msf_codigo=mf.msf_codigo','inner')
            ->where('msg_codigo',$id)
            ->where('m.msf_codigo',$this->messagesFolders["folder_id"][$carpeta])
            ->first();
        if(!$mensaje) {
            $this->Session->write('error_message',__('errors.message_not_found', [], 'errors'));
            $this->Request->redirect('/admin/mensajes/'.$carpeta);
            return;
        } else if($mensaje->usr_codigo==$this->usuario->usr_codigo || $mensaje->msg_autor==$this->usuario->usr_codigo) {
            if($mensaje->msg_estado==TMMensajes::MSG_UNREAD) {
                $mensaje->fill([
                    'msg_estado'=>0
                ])->update();
            }
            $this->set([
                'mensaje'=>$mensaje,
                'print'=>$print
            ]);
        } else {
            $this->Session->write('error_message',__('errors.access_denied', [], 'errors'));
            $this->Request->redirect('/admin/mensajes/'.$mensaje->msf_nombre);
        }
        //dump_var($carpeta);
    }

    private function prepararMensaje() {
        WebElements::addScript('/js/plugins/select2/select2.js');
        WebElements::addScript('/js/plugins/summernote/summernote.min.js');
        WebElements::addStyle('/css/plugins/summernote/summernote.css');
        WebElements::addStyle('/css/plugins/select2/select2.min.css');
        WebElements::addScript('/mensajes/js/folders.js');
        WebElements::addScript('/mensajes/js/admin/mensajes.js');
        WebElements::addScript('/mensajes/js/admin/common.js');
        WebElements::addScript('/mensajes/js/admin/adjuntos.js');
        $usuarios=TMUsuarios::where('usr_codigo','<>',$this->usuario->usr_codigo)
            ->where('usr_parent',0)
            ->order('usr_nombre','asc')
            ->order('usr_apellido','asc')
            ->get();
        $this->set([
            'usuarios'=>$usuarios
        ]);
    }
    public function responder($carpeta, $id) {
        $this->prepararMensaje();
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.messaging', [], 'common'),"link"=>""],
            ["texto"=>ucwords($carpeta),"link"=>"/admin/mensajes/{$carpeta}"],
            ["texto"=>__('breadcrumb.reply_message', [], 'common'),"link"=>"","active"=>true],
        );
        WebElements::addStyle('/mensajes/css/style.css');
        WebElements::addScript('/mensajes/js/admin/responder.js');

        $this->messagesFolders=TMCarpetasMensajes::verificarCarpetas();
        $mensaje=TMMensajes::where('msg_codigo',$id)
            ->where('msf_codigo',$this->messagesFolders["folder_id"][$carpeta])
            ->first();
        if(!$mensaje) {
            $this->Session->write('error_message',__('errors.message_not_found', [], 'errors'));
            $this->Request->redirect('/admin/mensajes/'.$carpeta);
            return;
        }
        if($mensaje->msg_estado==TMMensajes::MSG_UNREAD) {
            $mensaje->fill([
                'msg_estado'=>0
            ])->update();
        }
        $this->set([
            'mensaje'=>$mensaje
        ]);
        Route::setAction('enviar');
        //dump_var($carpeta);
    }
    
    public function nuevo($para=null,$draft=null) {
        $this->messagesFolders=TMCarpetasMensajes::verificarCarpetas();
        if($this->Request->isPost()) {
            $recipients=[];
            $_rcpt=TMUsuarios::where('usr_codigo','IN',$this->Request->para)->get();
            foreach($_rcpt as $usr) {
                $recipients[$usr->usr_codigo]=$usr->fullName();
            }
            $sentDate=date("Y-m-d H:i:s",time());
            $attachments=[];
            if($this->Request->attachment) {
                foreach($this->Request->attachment as $attachment) {
                    $name=null;
                    $mimetype=null;
                    $attachmentInfo=explode(",",$attachment);
                    $attachmentHeader=explode(";",$attachmentInfo[0]);
                    foreach($attachmentHeader as $header) {
                        $section=explode(":",$header);
                        if(count($section)==2) {
                            switch($section[0]) {
                                case 'name': $name=$section[1]; break;
                                case 'mime': $mimetype=$section[1]; break;
                            }
                        }
                    }
                    if($name && $mimetype) {
                        $attachments[]=[
                            'att_name'=>$name,
                            'att_mimetype'=>$mimetype,
                            'att_content'=>base64_decode($attachmentInfo[1])
                        ];
                    }
                }
            }
            if($this->Request->msf_codigo==$this->messagesFolders['folder_id']['inbox']) {
                foreach($_rcpt as $usr) {
                    $rcpFolders=TMCarpetasMensajes::verificarCarpetas($usr->usr_codigo);
                    $msg=TMMensajes::create([
                        'msg_autor'=>$this->usuario->usr_codigo,
                        'msg_asunto'=>$this->Request->asunto!=''?$this->Request->asunto:'(Sin Asunto)',
                        'msg_cuerpo'=>$this->Request->mensaje,
                        'msg_estado'=>TMMensajes::MSG_UNREAD,
                        'usr_codigo'=>$usr->usr_codigo,
                        'msf_codigo'=>$rcpFolders["folder_id"]['inbox'],
                        'msg_enviado'=>$sentDate,
                        'msg_to'=>implode(', ', array_values($recipients)),
                    ]);
                    foreach($attachments as $attachment) {
                        $attachment['msg_codigo']=$msg->msg_codigo;
                        TMAdjuntosMensaje::create($attachment);
                    }
                }
                $msgData=[
                    'msg_autor'=>$this->usuario->usr_codigo,
                    'msg_asunto'=>$this->Request->asunto!=''?$this->Request->asunto:'(Sin Asunto)',
                    'msg_cuerpo'=>$this->Request->mensaje,
                    'msg_estado'=>TMMensajes::MSG_UNREAD,
                    'usr_codigo'=>$this->usuario->usr_codigo,
                    'msf_codigo'=>$this->messagesFolders["folder_id"]['enviados'],
                    'msg_enviado'=>$sentDate,
                    'msg_to'=>implode(', ', array_values($recipients)),
                ];
                if($this->Request->isDraft) {
                    $msg=TMMensajes::where('msg_autor',$this->usuario->usr_codigo)->where('msg_codigo',$this->Request->msg_codigo)->first();
                    foreach($msg->adjuntos() as $adjunto) {
                        $adjunto->delete();
                    }
                    $msg->fill($msgData)->update();
                } else {
                    $msg=TMMensajes::create($msgData);
                }
                //$msg=TMMensajes::create();
            } else {
                $msgData=[
                    'msg_autor'=>$this->usuario->usr_codigo,
                    'msg_asunto'=>$this->Request->asunto!=''?$this->Request->asunto:'(Sin Asunto)',
                    'msg_cuerpo'=>$this->Request->mensaje,
                    'msg_estado'=>TMMensajes::MSG_UNREAD,
                    'usr_codigo'=>$this->usuario->usr_codigo,
                    'msf_codigo'=>$this->messagesFolders["folder_id"]['borradores'],
                    'msg_enviado'=>$sentDate,
                    'msg_to'=>implode(',', array_keys($recipients)),
                ];
                if ($this->Request->isDraft=='1') {
                    $msg=TMMensajes::where('msg_autor',$this->usuario->usr_codigo)->where('msg_codigo',$this->Request->msg_codigo)->first();
                    foreach($msg->adjuntos() as $adjunto) {
                        $adjunto->delete();
                    }
                    $msg->fill($msgData)->update();
                } else {
                    $msg=TMMensajes::create($msgData);
                }
            }
            foreach($attachments as $attachment) {
                $attachment['msg_codigo']=$msg->msg_codigo;
                TMAdjuntosMensaje::create($attachment);
            }
            if($this->Request->msg_codigo && !$this->Request->isDraft) {
                $mensaje=TMMensajes::where('msg_codigo',$this->Request->msg_codigo)
                    ->first();
                $mensaje->fill([
                    'msg_estado'=>$mensaje->msg_estado+TMMensajes::MSG_ANSWERED
                ])->update();
            }
            $this->Request->redirect('/admin/mensajes/inbox');
        }
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.messaging', [], 'common'),"link"=>""],
            ["texto"=>$draft?__('breadcrumb.drafts', [], 'common'):__('breadcrumb.send_message', [], 'common'),"link"=>"","active"=>true],
        );
        $this->set([
            'messagesFolders'=>$this->messagesFolders
        ]);
        
        if($draft) {
            $mensaje=TMMensajes::where('msg_codigo',$draft)
                ->where('msf_codigo',$this->messagesFolders["folder_id"]['borradores'])
                ->first();
            if(!$mensaje) {
                $this->Session->write('error_message',__('errors.message_not_found', [], 'errors'));
                $this->Request->redirect('/admin/mensajes/'.$carpeta);
                return;
            }
            $this->set([
                'mensaje'=>$mensaje,
                'isDraft'=>true
            ]);
        } else if($para) {
            $this->set([
                'selectedUser'=>$para,
            ]);
        } 
        $this->prepararMensaje();
        WebElements::addStyle('/mensajes/css/style.css');
        WebElements::addScript('/mensajes/js/admin/enviar.js');
        Route::setAction('enviar');
    }
}