<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses('sys.tools.utils.stringUtils');
Koshkil::UsesModel('archivos.archivos');

class ManagerController extends AdminSuperController {

    public function listado($parent='') {
        $this->breadcrumb=array(
            ["texto"=>__('breadcrumb.home', [], 'common'),"link"=>Koshkil::getLink("/admin")],
            ["texto"=>__('breadcrumb.files', [], 'common'),"link"=>Koshkil::getLink("/admin/archivos/index")],
        );
        if($parent)  {
            $user=TMUsuarios::find($parent);
            if ($user->usr_parent!=$this->usuario->usr_codigo && (!$this->usuario->hasRoles('Superusuario') && !($this->usuario->hasRoles('Administrador') && $this->usuario->hasRules('filesystem')))) {
                $this->Session->write('error_message',__('errors.invalid_access','errors'));
                $this->Request->redirect('/admin');
            }
            $this->breadcrumb[]=["texto"=>$user->fullName(),"active"=>false];
            $this->set([
                'behalfOf'=>$user->usr_codigo
            ]);
        } else {
            $user=$this->usuario;
        }

        $this->breadcrumb[]=["texto"=>__('breadcrumb.list', [], 'common'),"active"=>true];
        WebElements::addStyle('/css/plugins/koshkil/kootable.standalone.css');
        WebElements::addScript('/js/plugins/koshkil/kootable.js');
        WebElements::addScript('/webroot/js/plugins/koshkil/ajaxSubmit.js');
        WebElements::addScript('/archivos/js/admin/archivos.js');
        //dump_var($carpeta);

        if ($user->usr_parent==0) {
            $categorias=TMCategorias::alias('c')->mainLanguage()->belongsToUser($user->usr_codigo)->order('cat_nombre','asc')->where('cat_parent',0)->get();
        } else {
            $categorias=TMCategorias::alias('c')->mainLanguage()->strictlyBelongsToUser($user->usr_codigo)->order('cat_nombre','asc')->where('cat_parent',0)->get();
        }
        $categoriasFiltro=[];
        foreach($categorias as $categoria) {
            $categoriasFiltro=array_merge($categoriasFiltro,$this->createTree($categoria));
        }
        $this->set([
            "categorias"=>$categoriasFiltro
        ]);

        if ($user->usr_parent==0) {
            $usuarios=TMUsuarios::where('usr_parent',$user->usr_codigo)->get();
            $this->set([
                "usuarios"=>$usuarios
            ]);
        }

    }
    
    public function download($idArchivo=null) {
        if (!$idArchivo && $this->Request->archivo)
            $idArchivo=$this->Request->archivo;
        $archivo=TMArchivos::find($idArchivo);
        if (!$archivo) {
            $this->Session->write('error_message',__('errors.file_not_found_item','errors'));
            $this->Request->redirect('/admin');
            return;
        }
        header('Content-Type: application/octet-stream');
		//header("Content-Transfer-Encoding: Binary");
		header("Content-disposition: attachment; filename=\"{$archivo->fil_nombre}\"");
        $physPath=$archivo->filePath(true);
		header("Content-Length: ".filesize("{$physPath}"));
		readfile("{$physPath}");
    }

    public function eliminar() {
        $archivo=TMArchivos::find($this->Request->id);
        if (!$archivo) {
            $this->Session->write('error_message',__('errors.file_not_found_item','errors'));
            return;
        }
        if ($this->Request->parent) {
            $user=TMUsuarios::find($this->Request->parent);
            if ($user->usr_parent!=$this->usuario->usr_codigo) {
                $this->Session->write('error_message',__('errors.invalid_access','errors'));
                $this->Request->redirect('/admin');
            }
            $usersList=$user->siblingOrChildren();
        } else if ($this->usuario->usr_parent=='0') {
            $usersList=[$archivo->usr_codigo];
        } else {
            $usersList=[$this->usuario->usr_codigo];
        }

        if (!in_array($archivo->usr_codigo,$usersList)) {
            $this->Session->write('error_message',__('errors.invalid_access','errors'));
            return;
        }
        $archivo->owner->deleteFtp($archivo->filePath());
        $archivo->delete();
        $this->Session->write('flash_message',__('messages.file.deleted','messages'));
        $this->Request->redirect('/admin/archivos/listado');
    }


    private function createTree($categoria,$indent=0) {
        $categoriasFiltro=[];
        $categoriasFiltro[]=["cat_codigo"=>$categoria->cat_codigo,"usr_codigo"=>$categoria->usr_codigo,"cat_nombre"=>stringUtils::padString($categoria->cat_nombre,"&nbsp;&nbsp;",$indent)];
        if ($categoria->children()) {
            foreach($categoria->children() as $child) {
                $categoriasFiltro=array_merge($categoriasFiltro,$this->createTree($child,$indent+1));
            }
        }
        return $categoriasFiltro;
    }

}