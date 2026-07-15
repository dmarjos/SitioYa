<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::UsesModel('mensajes.mensajes');
Koshkil::UsesModel('mensajes.adjuntos_mensaje');
Koshkil::UsesModel('mensajes.carpetas_mensajes');

class AdjuntosController extends AdminSuperController {

    public function downloadAll($msg_codigo) {
        $mensaje=TMMensajes::alias('m')
            ->select('m.*')
            ->select('mf.msf_nombre')
            ->join(TMCarpetasMensajes::alias('mf'),'m.msf_codigo=mf.msf_codigo','inner')
            ->where("m.msg_codigo",$msg_codigo)
            ->first();

        if(!$mensaje) {
            $this->Session->write('error_message',__('errors.message_not_found', [], 'errors'));
            $this->Request->redirect('/admin/mensajes/inbox');
        } else if($mensaje->usr_codigo!=$this->usuario->usr_codigo || $mensaje->msg_autor!=$this->usuario->usr_codigo) {
            $this->Session->write('error_message',__('errors.access_denied', [], 'errors'));
            $this->Request->redirect('/admin/mensajes/'.$mensaje->msf_nombre);
        } else {

            $attachmentsZip=implode("/",explode("\\",sys_get_temp_dir()))."/temp_attch_".uniqid(md5(time()));
            
            $zipFile=new \ZipArchive();
            if($zipFile->open($attachmentsZip, \ZipArchive::CREATE)===true) {
                foreach($mensaje->adjuntos() as $adjunto) {
                    $zipFile->addFromString($adjunto->att_name,$adjunto->att_content);
                }
                $zipFile->close();
                header('Content-Type: application/zip');
                header('Content-disposition: attachment; filename=Adjuntos_'.date('Ymd_His',time()).'.zip');
                header('Content-Length: ' . filesize($attachmentsZip));
                readfile($attachmentsZip);
                @unlink($attachmentsZip);
                die();
            }
        }
    
    }
    public function download($att_codigo) {

        $adjunto=TMAdjuntosMensaje::alias('am')
            ->select('am.*')
            ->select('m.usr_codigo')
            ->select('m.msg_autor')
            ->select('mf.msf_nombre')
            ->join(TMMensajes::alias('m'),'am.msg_codigo=m.msg_codigo','inner')
            ->join(TMCarpetasMensajes::alias('mf'),'m.msf_codigo=mf.msf_codigo','inner')
            ->where("am.att_codigo",$att_codigo)
            ->first();
        if(!$adjunto) {
            $this->Session->write('error_message',__('errors.attachment_not_found', [], 'errors'));
            $this->Request->redirect('/admin/mensajes/inbox');
        } else if($adjunto->usr_codigo!=$this->usuario->usr_codigo || $adjunto->msg_autor!=$this->usuario->usr_codigo) {
            $this->Session->write('error_message',__('errors.access_denied', [], 'errors'));
            $this->Request->redirect('/admin/mensajes/'.$adjunto->msf_nombre);
        } else {
            $this->Response->setMimeType($adjunto->att_mimetype);
            $this->Response->asFile($adjunto->att_name);
            $this->Response->setBody($adjunto->att_content);
        }
    }

}