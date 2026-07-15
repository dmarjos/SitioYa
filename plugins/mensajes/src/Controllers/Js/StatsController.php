<?php 
Koshkil::uses('com.AdminJavascriptController');
Koshkil::UsesModel('mensajes.mensajes');
Koshkil::UsesModel('mensajes.carpetas_mensajes');

class StatsController extends AdminJavascriptController {
    public function javascript() {
        $messagesFolders=TMCarpetasMensajes::verificarCarpetas();
        $borradores=TMMensajes::where('msg_autor',$this->usuario->usr_codigo)
            ->where('msf_codigo',$messagesFolders["folder_id"]['borradores'])
            ->get();

        $inbox=TMMensajes::where('usr_codigo',$this->usuario->usr_codigo)
            ->where('msf_codigo',$messagesFolders["folder_id"]['inbox'])
            ->where('msg_estado',TMMensajes::MSG_UNREAD)
            ->get();

        $folders=[
            'inbox'=>$inbox->count(),
            'borradores'=>$borradores->count()
        ];
        $js='$.koshkilJS.startup.mensajes={init:function(){';
        foreach($folders as $folder=>$badge) {
            if($badge>0) {
                $js.="$('#side-menu #mensajes #{$folder} a').append('<span class=\"label label-warning\">{$badge}</span>');";
            }
        }
        $js.='}}';
        $this->Response->setBody($js);
    }

}