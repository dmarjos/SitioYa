<?php
Koshkil::uses('com.AdminAjaxController');

Koshkil::UsesModel('archivos.archivos');

class ManagerController extends AdminAjaxController {

    public function obtenerArchivo() {
        $retVal=["status"=>"fail","message"=>__('errors.file_not_found_item','errors')];
        $archivo=TMArchivos::find($this->Request->id);
        if (!$archivo) {
            $retVal=["status"=>"fail","message"=>__('errors.file_not_found_item','errors')];
        } else {
            if ($this->Request->parent) {
                $user=TMUsuarios::find($this->Request->parent);
                if($user->usr_parent!=$this->usuario->usr_codigo) {
                    if((!$this->usuario->hasRoles('Superusuario') && !($this->usuario->hasRoles('Administrador') && $this->usuario->hasRules('filesystem')))) {
                        $retVal=["status"=>"fail","message"=>__('errors.invalid_access','errors')];  
                    } else {
                        $usersList=$user->siblingOrChildren();
                    }
                } else {
                    $usersList=$this->usuario->siblingOrChildren();
                }
            } else {
                if($this->usuario->usr_parent==0) {
                    $usersList=$this->usuario->siblingOrChildren();
                } else {
                    $usersList=[$this->usuario->usr_codigo];
                }
            }
            if (!in_array($archivo->usr_codigo,$usersList)) {
                $retVal=["status"=>"fail","message"=>__('errors.invalid_access','errors')];
            } else {
                $retVal=["status"=>"ok","file"=>$archivo->record()];
            }
        }
        $this->jsonize($retVal);
    }

    public function upload() {
        $retVal=["status"=>"fail","message"=>__('errors.no_data_received','errors')];
        if (!$this->Request->hasFiles() && !$this->Request->fil_codigo) {
            $retVal=["status"=>"fail","message"=>__('errors.no_file_sent','errors')];
        } else if (!$this->Request->isUploadedFile("uploader") && !$this->Request->fil_codigo){
            $uploadErrorMsg = __('errors.upload_no_file','errors') . "<br/>" . $this->Request->uploadError("uploader");
            $retVal=["status"=>"fail","message"=>$uploadErrorMsg];
        } else {
            $file=$this->Request->file("uploader");
            if ($this->Request->isUploadedFile("uploader")) {
                if(!$this->Request->fil_codigo) {
                    $fileExists=TMArchivos::where('fil_nombre',$file["name"])
                        ->where('usr_codigo',($this->Request->parent?$this->Request->parent:$this->usuario->usr_codigo))
                        ->first();
                } else {
                    $fileExists=TMArchivos::where('fil_nombre',$file["name"])
                        ->where('fil_codigo','<>',$this->Request->fil_codigo)
                        ->where('usr_codigo',($this->Request->parent?$this->Request->parent:$this->usuario->usr_codigo))
                        ->first();
                }
            }
            if ($fileExists) {
                $retVal=["status"=>"fail","message"=>__('errors.invalid_value','errors')];
            } else {
                $fileData=[];
                if (empty("{$this->Request->usr_codigo}")) {
                    if($this->Request->on_behalf_of) {
                        $fileData["usr_codigo"]=$this->Request->on_behalf_of;
                    } else {
                        $fileData["usr_codigo"]=$this->usuario->usr_codigo;
                    }                        
                } else {
                    $fileData["usr_codigo"]=$this->Request->usr_codigo;
                }
                if ($this->Request->fil_codigo) {
                    $archivo=TMArchivos::find($this->Request->fil_codigo);
                    $fileData=array_merge($fileData,[
                        "fil_descripcion"=>$this->Request->fil_descripcion,
                        "cat_codigo"=>$this->Request->cat_codigo?:'0'
                    ]);
                    if ($this->Request->isUploadedFile("uploader")) {
                        $fileData["fil_nombre"]=$file["name"];
                        @unlink($archivo->filePath(true));
                    }
                    $archivo->fill($fileData)->update();
                } else {
                    $categoria="{$this->Request->cat_codigo}";

                    $fileData=array_merge($fileData,[
                        "fil_nombre"=>$file["name"],
                        "fil_descripcion"=>$this->Request->fil_descripcion,
                        "cat_codigo"=>($categoria!="")?$categoria:'0',
                        "fil_creado"=>date("d/m/Y H:i:s",time())
                    ]);
                    /*
                    if ($this->usuario->usr_parent==0) {
                        $fileData["usr_codigo"]=$this->Request->usr_codigo;
                    }
                    */
                    $archivo=TMArchivos::createWithUser($fileData);
                }
                if($this->Request->isUploadedFile("uploader")) {
                    fileUtils::mkdir(dirname($archivo->filePath(false)));
                    move_uploaded_file($file["tmp_name"], $archivo->filePath(true));
                    $archivo->owner->parent()->uploadFtp($archivo->filePath(true),$archivo->filePath());
                }
                $fileRecord=$archivo->record();
                $fileRecord["fullName"]=$archivo->usuario->fullName();
                $fileRecord=["parent"=>$parent,"status"=>"ok","message"=>__('messages.success.saved','messages'),"file"=>$fileRecord];
                if ($this->usuario->hasRoleOrRule('Superusuario','filesystem.edit'))
                    $retVal["canEdit"]='1';
                if ($this->usuario->hasRoleOrRule('Superusuario','filesystem.delete'))
                    $retVal["canDelete"]='1';
            }
        }
        $this->jsonize($retVal);
    }

    public function obtenerListado() {
        if ($this->Request->parent) {
            $user=TMUsuarios::find($this->Request->parent);
            if ($user->usr_parent!=$this->usuario->usr_codigo && (!$this->usuario->hasRoles('Superusuario') && !($this->usuario->hasRoles('Administrador') && $this->usuario->hasRules('filesystem')))) {
                $retVal=[
                    'status'=>'error',
                    'message'=>__('errors.invalid_access','errors')
                ];
                return $this->jsonize($retVal);
            }
            if ($this->usuario->usr_parent==0) {
                $function="belongsToUser";
            } else {
                $function="strictlyBelongsToUser";
            }
            $archivos=TMArchivos::$function($this->Request->parent)->order('fil_creado','asc')->get();
        } else {
            if ($this->usuario->usr_parent==0) {
                $function="belongsToUser";
            } else {
                $function="strictlyBelongsToUser";
            }
            $archivos=TMArchivos::$function()->order('fil_creado','asc')->get();
        }
        $retVal=[
            'rows'=>[]
        ];
        foreach($archivos as $archivo) {
            $row=[
                'id'=>$archivo->fil_codigo,
                'nombre'=>$archivo->fil_nombre,
                'slug'=>stringUtils::makeURL($archivo->fil_nombre),
                'descripcion'=>$archivo->fil_descripcion,
                'categoria'=>$archivo->nombreCategoria(),
                'autor'=>$archivo->usuario()->fullName(),
                'creado'=>$archivo->fil_creado,
            ];
            $retVal['rows'][]=$row;
        }
        $this->jsonize($retVal);
    }

}