<?php
// force commit
Koshkil::uses('com.AdminAjaxController');

Koshkil::uses('sys.tools.imageUtils');
Koshkil::uses('sys.tools.utils.fileUtils');
Koshkil::UsesModel("users_uploads");


class BibliotecaController extends AdminAjaxController {

    //protected $actionRequestVar="subaction";

	public function getSelectImagePopup() {
		echo<<<END_HTML
<div class="modal-dialog modal-lg">
	<div class="modal-content">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">
				<span aria-hidden="true">&times;</span>
				<span class="sr-only">Cerrar</span>
			</button>
			<h4 class="modal-title">Seleccione</h4>
		</div>
		<div class="modal-body">
			<div class="row">
				<div class="b-l col-sm-8" id="content">
				</div>
				<div class="b-l col-sm-4" id="properties">
					<div class="row">
						<div class="col-sm-12">
							<label>Vista Previa:</label><br/>
							<select disabled="disabled" id="preview" class="form-control">
								<option value="no">No</option>
								<option data-default="1" value="si">Si</option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-12">
							<label>Alineaci&oacute;n:</label><br/>
							<select disabled="disabled" id="align" class="form-control">
								<option data-default="1" value="none">Ninguna</option>
								<option value="left">Izquierda</option>
								<option value="right">Derecha</option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-12">
							<label>Margenes:</label><br/>
							<div class="input-group">
								<span class="input-group-addon">T</span>
								<input type="number" min="0" value="0" max="50" step="1" class="form-control" id="margin-top"/>
							</div>
							<div class="input-group">
								<span class="input-group-addon">L</span>
								<input type="number" min="0" value="0" max="50" step="1" class="form-control" id="margin-left"/>
							</div>
							<div class="input-group">
								<span class="input-group-addon">R</span>
								<input type="number" min="0" value="0" max="50" step="1" class="form-control" id="margin-right"/>
							</div>
							<div class="input-group">
								<span class="input-group-addon">B</span>
								<input type="number" min="0" value="0" max="50" step="1" class="form-control" id="margin-bottom"/>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-12">
							<label>Tama&ntilde;o:</label><br/>
							<select disabled="disabled" id="size" class="form-control">
								<option data-default="1" value="100">Original</option>
								<option value="90">90%</option>
								<option value="80">80%</option>
								<option value="70">70%</option>
								<option value="60">60%</option>
								<option value="50">50%</option>
								<option value="40">40%</option>
								<option value="30">30%</option>
								<option value="20">20%</option>
								<option value="10">10%</option>
							</select>
						</div>
					</div>
				</div>
			</div>
			<div class="clear"></div>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
			<button type="button" class="btn btn-white" data-action="accept">Aceptar</button>
		</div>
	</div>
</div>
END_HTML;
		die();
	}

	public function getEditImagePopup() {
		echo<<<END_HTML
<div class="modal-dialog modal-lg">
	<div class="modal-content">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal">
				<span aria-hidden="true">&times;</span>
				<span class="sr-only">Cerrar</span>
			</button>
			<h4 class="modal-title">Seleccione</h4>
		</div>
		<div class="modal-body">
			<div class="row">
				<div class="b-l col-sm-8" id="content">
				</div>
				<div class="b-l col-sm-4" id="properties">
					<div class="row">
						<div class="col-sm-12">
							<label>Alineaci&oacute;n:</label><br/>
							<select disabled="disabled" id="align" class="form-control">
								<option data-default="1" value="none">Ninguna</option>
								<option value="left">Izquierda</option>
								<option value="right">Derecha</option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-12">
							<label>Margenes:</label><br/>
							<div class="input-group">
								<span class="input-group-addon">T</span>
								<input type="number" min="0" value="0" max="50" step="1" class="form-control" id="margin-top"/>
							</div>
							<div class="input-group">
								<span class="input-group-addon">L</span>
								<input type="number" min="0" value="0" max="50" step="1" class="form-control" id="margin-left"/>
							</div>
							<div class="input-group">
								<span class="input-group-addon">R</span>
								<input type="number" min="0" value="0" max="50" step="1" class="form-control" id="margin-right"/>
							</div>
							<div class="input-group">
								<span class="input-group-addon">B</span>
								<input type="number" min="0" value="0" max="50" step="1" class="form-control" id="margin-bottom"/>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-12">
							<label>Tama&ntilde;o:</label><br/>
							<select disabled="disabled" id="size" class="form-control">
								<option data-default="1" value="100">Original</option>
								<option value="90">90%</option>
								<option value="80">80%</option>
								<option value="70">70%</option>
								<option value="60">60%</option>
								<option value="50">50%</option>
								<option value="40">40%</option>
								<option value="30">30%</option>
								<option value="20">20%</option>
								<option value="10">10%</option>
							</select>
						</div>
					</div>
				</div>
			</div>
			<div class="clear"></div>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-white" data-dismiss="modal">Cancelar</button>
			<button type="button" class="btn btn-white" data-action="accept">Aceptar</button>
			<button type="button" class="btn btn-danger" data-action="delete"><i class="fa fa-trash"></i>&nbsp;Borrar</button>
		</div>
	</div>
</div>
END_HTML;
		die();
	}

    public function obtenerDocumento() {
        $imagen=TMUsersUploads::find($this->Request->gal_codigo);
        $retVal=["resource"=>$imagen->record()];
        if ($imagen->gal_tipo=="image") {
            $galArchivo=$imagen->fullPath();
        } else if ($imagen->gal_tipo=="document"){
            $galArchivo=Koshkil::getlink("/webroot/img/icons")."/".fileUtils::getFileIcon($imagen->gal_archivo);
        } else {
            $galArchivo=$imagen->gal_archivo;
        }
        $retVal["resource"]["gal_archivo"]=$galArchivo;
        $this->jsonize($retVal);
    }

    public function guardarDocumento() {
        $imagen=TMUsersUploads::find($this->Request->gal_codigo);
        $imagen->fill($_POST);
        if ($imagen->gal_uso=="color") {
            $imagen->gal_descripcion=stringUtils::replaceAll('""','"',serialize([$this->Request->color_1,$this->Request->color_2]));
        }
        $imagen->update();
        $retVal=["resource"=>$imagen->record()];
        if ($imagen->gal_uso=="color") {
            $retVal["resource"]["bgcolor"]=$imagen->bgColor();
        }
        $this->jsonize($retVal);
    }

    public function borrarDocumento() {
        $usr_codigo=Configure::read('USR_CODIGO_LIBRARY');
        if (!$usr_codigo)
            $usr_codigo=Koshkil::$controller->usuario->getParentUser();

        $imagen=TMUsersUploads::find($this->Request->gal_codigo);

        $user=TMUsuarios::find($usr_codigo);
        $remoteFile=$imagen->fullPath(false);
        $user->deleteFtp($remoteFile);

        $imagen->delete();

        $retVal=["resource"=>$imagen->record()];
        $this->jsonize($retVal);
    }

    public function borrarDocumentos() {
        $usr_codigo=Configure::read('USR_CODIGO_LIBRARY');
        if (!$usr_codigo)
            $usr_codigo=Koshkil::$controller->usuario->getParentUser();
        $user=TMUsuarios::find($usr_codigo);
        $documentos=TMUsersUploads::where('gal_grupo',$this->Request->gal_grupo)->where('gal_relacionado',$this->Request->gal_relacionado)->get();
        foreach($documentos as $imagen) {
            $remoteFile=$imagen->fullPath(false);
            $user->deleteFtp($remoteFile);
            $imagen->delete();
        }

        $retVal=["status"=>"ok"];
        $this->jsonize($retVal);
    }

    public function fixImageIndex() {
		$imagenes=json_decode($this->Request->gal_index,true);
		foreach($imagenes as $pos) {
			$imagen=TMUsersUploads::find($pos["gal_codigo"]);
			$imagen->fill($pos)->update();
		}
		$this->jsonize(["status"=>"ok"]);
    }

    public function uploadphotos() {
        $usr_codigo=Configure::read('USR_CODIGO_LIBRARY');
        if (!$usr_codigo)
            $usr_codigo=Koshkil::$controller->usuario->getParentUser();

        $user=TMUsuarios::find($usr_codigo);

        $relativePath="/webroot/users-uploads/{$usr_codigo}/galleries/{$this->Request->gal_grupo}/";
        $uploadDirectory=$_SERVER["DOCUMENT_ROOT"].Koshkil::getPath($relativePath);

		if (!file_exists($uploadDirectory))
			fileUtils::mkdir($relativePath);

		$retVal["archivos"]=[];
        $orden=TMUsersUploads::nextIndex($this->Request->gal_grupo,$this->Request->gal_relacionado,["image","document"]);
		$galleryRecords = [];
        for($f=0; $f<count($_FILES["documento"]["name"]); $f++) {
			$splat=explode(".",$_FILES["documento"]["name"][$f]);
			$extension=strtolower(array_pop($splat));
			$fname=stringUtils::makeUrl(implode("-",$splat));
			$idx=1;
			while(file_exists($uploadDirectory."/".$fname.".".$extension))
				$fname=stringUtils::makeUrl(strtolower(implode("-",$splat))).($idx++);

			$newResource=array(
				"gal_tipo"=>substr($_FILES["documento"]["type"][$f],0,6)=="image/"?"image":"document",
				"gal_mime"=>$_FILES["documento"]["type"][$f],
				"gal_archivo"=>$fname.".".$extension,
				'gal_indice'=>$orden,
				"gal_grupo"=>$this->Request->gal_grupo,
				"gal_sesion"=>'',
				"gal_titulo"=>$fname,
				"gal_descripcion"=>'',
				"gal_stillframe"=>'',
				"gal_url"=>'',
			);
			if (empty("{$this->Request->gal_relacionado}")) {
				$newResource["gal_temp_id"]=session_id();
				$newResource["gal_relacionado"]="";
			} else {
				$newResource["gal_temp_id"]="";
				$newResource["gal_relacionado"]=$this->Request->gal_relacionado;
			}
			$resource=TMUsersUploads::create($newResource);
            if ($this->Request->sizeRestrictions && $newResource["gal_tipo"]=="image") {
                $restrictions=unserialize(base64_decode($this->Request->sizeRestrictions));
                imageUtils::resizeImage($_FILES["documento"]["tmp_name"][$f],$uploadDirectory."/".$fname.".".$extension,$restrictions["detalle"]["maxWidth"],$restrictions["detalle"]["maxHeight"]);
            } else {
                move_uploaded_file($_FILES["documento"]["tmp_name"][$f],$uploadDirectory."/".$fname.".".$extension);
				$maxSize = Configure::read('System.Plugins.Defaults.imagenes.max_filesize')['value']."M";
				$actualSize = imagesUtils::loadAndLimitDiskSize($uploadDirectory."/".$fname.".".$extension, $maxSize);
				$usedSpace = $user->perfil()->prf_espacio_usado;
				$user->perfil()->fill([
					'prf_espacio_usado' => $usedSpace + $actualSize
				])->update();
            }

            $user->uploadFtp($uploadDirectory."/".$fname.".".$extension,$relativePath."/".$fname.".".$extension);

            if (substr($_FILES["documento"]["type"][$f],0,6)=="image/")
                $galArchivo=$resource->fullPath();//Koshkil::getlink("/uploads/{$resource->gal_grupo}/{$resource->gal_archivo}");
            else {
                $galArchivo=Koshkil::getlink("/webroot/img/icons")."/".fileUtils::getFileIcon($_FILES["documento"]["name"][$f]);
            }
			$retVal["archivos"][$f]=["gal_codigo"=>$resource->gal_codigo,"gal_tipo"=>$resource->gal_tipo,"gal_indice"=>$resource->gal_indice,"gal_archivo"=>$galArchivo];
            $orden++;
		}
        $this->jsonize($retVal);

    }

    /*
    Multimedia
    */
    public function guardarMultimedia() {
        if (empty("{$this->Request->gal_archivo}") || empty("{$this->Request->gal_titulo}")) {
            $retVal["status"]="error";
            $retVal["message"]='Por favor complete los campos requeridos';
            $retVal["fields"]=array(
                "gal_archivo"=>(empty("{$this->Request->gal_archivo}")),
                "gal_titulo"=>(empty("{$this->Request->gal_titulo}")),
            );
            $this->jsonize($retVal);
        }
        $orden=TMUsersUploads::nextIndex($this->Request->gal_grupo,$this->Request->gal_relacionado,["vimeo","youtube","soundcloud"]);

        if (preg_match_all("~vimeo\.com~si",$this->Request->gal_archivo)) {
            $tipo="vimeo";
        } else if (preg_match_all("~drive\.google\.com~si",$this->Request->gal_archivo)) {
            $tipo="googledrive";
        } else if (preg_match_all("~soundcloud\.com~si",$this->Request->gal_archivo)) {
            $tipo="soundcloud";
        } else if (preg_match_all("~youtube\.com~si",$this->Request->gal_archivo)) {
            $tipo="youtube";
        } else {
            $retVal["status"]="error";
            $retVal["message"]='La URL ingresada debe ser de alguno de los servicios siguientes: Youtube, Vimeo o SoundCloud';
            $retVal["fields"]=array(
                "gal_archivo"=>true,
            );
            $this->jsonize($retVal);
        }

        $gal_stillframe="";
        if (is_uploaded_file($_FILES["file_imagen"]["tmp_name"]) && $_FILES["file_imagen"]["error"]==0) {
            $usr_codigo=Configure::read('USR_CODIGO_LIBRARY');
            if (!$usr_codigo)
                $usr_codigo=Koshkil::$controller->usuario->getParentUser();

            $relativePath="/webroot/users-uploads/{$usr_codigo}/galleries/{$this->Request->gal_grupo}/";
            $uploadDirectory=$_SERVER["DOCUMENT_ROOT"].Koshkil::getPath($relativePath);

    		if (!file_exists($uploadDirectory))
    			@mkdir($uploadDirectory,0777);

    		$splat=explode(".",$_FILES["file_imagen"]["name"]);
    		$extension=strtolower(array_pop($splat));
    		$fname=stringUtils::makeUrl(implode("-",$splat));
    		$idx=1;
    		while(file_exists($uploadDirectory."/".$fname.".".$extension)) {
    			$fname=stringUtils::makeUrl(strtolower(implode("-",$splat))).($idx++);
            }

            move_uploaded_file($_FILES["file_imagen"]["tmp_name"],$uploadDirectory."/".$fname.".".$extension);

            Koshkil::$controller->usuario->parent()->uploadFtp($uploadDirectory."/".$fname.".".$extension,$relativePath."/".$fname.".".$extension);

            $gal_stillframe=$relativePath.$fname.".".$extension;
        }

        if (intVal($this->Request->gal_codigo)==0) {
            $newResource=array(
                "gal_tipo"=>$tipo,
                "gal_mime"=>"video/url",
                "gal_archivo"=>$this->Request->gal_archivo,
                "gal_titulo"=>$this->Request->gal_titulo,
                "gal_descripcion"=>$this->Request->gal_descripcion,
                'gal_indice'=>$orden,
                "gal_grupo"=>$this->Request->gal_grupo,
                
            )+($gal_stillframe?["gal_stillframe"=>$gal_stillframe]:[]);
            if (empty("{$this->Request->gal_relacionado}")) {
                $newResource["gal_temp_id"]=session_id();
                $newResource["gal_relacionado"]="";
            } else {
                $newResource["gal_temp_id"]="";
                $newResource["gal_relacionado"]=$this->Request->gal_relacionado;
            }
            $resource=TMUsersUploads::create($newResource);
        } else {
            $resource=TMUsersUploads::find($this->Request->gal_codigo);
            $resource->fill(array(
                "gal_tipo"=>$tipo,
                "gal_archivo"=>$this->Request->gal_archivo,
                "gal_titulo"=>$this->Request->gal_titulo,
                "gal_descripcion"=>$this->Request->gal_descripcion,
                
			)+($gal_stillframe?["gal_stillframe"=>$gal_stillframe]:[]))->update();
        }
        $retVal=array(
            "status"=>"ok",
            "multimedia"=>$resource->record()
        );
        $this->jsonize($retVal);
    }

    public function deleteMultimedia() {
        $resource=TMUsersUploads::find($this->Request->gal_codigo);
        $resource->delete();
        $retVal=array(
            "status"=>"ok",
            "multimedia"=>$resource->record()
        );
        $this->jsonize($retVal);
    }

}
