<?php
Koshkil::uses('sys.tools.utils.numberUtils');
Koshkil::uses('sys.tools.utils.imagesUtils');

Koshkil::usesModel("galeria");
/**
 * File utilities for uploads and filesystem helpers.
 */
class fileUtils {

	/**
	 * Rotate a file by adding an index suffix, creating a history of versions.
	 *
	 * @param string $fileName Path to the file to rotate.
	 * @param int|null $maxHistory Maximum number of history files to keep.
	 * @return string The rotated filename.
	 */
    public static function rotateFile($fileName, $maxHistory = null) {
        $pathInfo = pathinfo($fileName);
        $index = 1;
        $fileExists = file_exists($fileName);
        if (!$fileExists) {
            return $fileName;
        }
        while (file_exists("{$pathInfo['dirname']}/{$pathInfo['filename']}.{$index}.{$pathInfo['extension']}")) {
            $index++;
        }
        if ($maxHistory && $index > $maxHistory) {
            $index = $maxHistory;
            for ($i = 1; $i < $maxHistory; $i++) {
                unlink("{$pathInfo['dirname']}/{$pathInfo['filename']}.{$i}.{$pathInfo['extension']}");
                rename("{$pathInfo['dirname']}/{$pathInfo['filename']}." . ($i + 1) . ".{$pathInfo['extension']}", "{$pathInfo['dirname']}/{$pathInfo['filename']}.{$i}.{$pathInfo['extension']}");
            }
        }
        return "{$pathInfo['dirname']}/{$pathInfo['filename']}.{$index}.{$pathInfo['extension']}";
    }

    /**
     * Return a rotated filename preserving history.
     *
     * @param string $fileName Absolute path to file.
     * @param int|null $maxHistory Maximum number of historical versions to keep.
     * @return string New rotated filename path.
     */

    /**
     * Get a writable temporary directory path.
     *
     * @param string $tmpDir Optional fallback temp directory.
     * @return string Path to a writable temporary directory.
     */
    public static function getTempDir($tmpDir="") {
        $retVal=sys_get_temp_dir();
        if(!is_writeable($retVal)) {
            $retVal=$tmpDir;
            if(!$retVal || !is_writeable($retVal)) {
                $retVal=Configure::read('System.TempPath');
            }
        }
        return $retVal;
    }

    /**
     * Return an icon name (or FontAwesome class) for a given filename.
     *
     * @param string $fileName Filename or path.
     * @param bool $fontawesome When true, return FontAwesome class names.
     * @return string Icon identifier or filename.
     */
    public static function getFileIcon($fileName,$fontawesome=false) {
        $parts=explode(".",basename($fileName));
        $extension=array_pop($parts);
        switch ($extension) {
            case "jpg":
            case "png":
            case "gif":
            case "tiff":
                $retVal=$fontawesome?'fa-file-image-o':'image.png';
                break;
            case "ppt":
            case "pptx":
                $retVal=$fontawesome?'fa-file-powerpoint-o':'powerpoint.png';
                break;

            case "pdf":
                $retVal=$fontawesome?'fa-file-pdf-o':'pdf.png';
                break;

            case "xls":
            case "xlsx":
                $retVal=$fontawesome?'fa-file-excel-o':'excel.png';
                break;

            case "doc":
            case "docx":
                $retVal=$fontawesome?'fa-file-word-o':'word.png';
                break;
            default:
                $retVal=$fontawesome?'fa-file':'desconocido.png';
                break;
        }
        return $retVal;
    }
    /**
     * Compute a hierarchical upload path for a file type and id.
     *
     * @param string $fileType Logical file type (used as folders).
     * @param string $fileId Identifier used to derive path.
     * @param bool $mkdir Create directories if they don't exist.
     * @return string Web path to the target directory.
     */
    public static function getFilePath($fileType,$fileId,$mkdir=false) {
        $fileName=substr(md5($fileId),-8);
        $path=["uploads"];
        foreach(explode("/",$fileType) as $folder) $path[]=$folder;
        $path[]=substr($fileName,0,2);
        $path[]=substr($fileName,2,2);
        $fullPath=$_SERVER["DOCUMENT_ROOT"];
        if ($mkdir) {
            foreach($path as $folder) {
                $fullPath.="/{$folder}";
                if (!file_exists($fullPath)) mkdir($fullPath,0777);
            }
        }
        return Koshkil::getPath(implode("/",$path));
    }

    /**
     * Ensure a multi-level directory exists under the application root.
     *
     * @param string $folder Relative folder path to create.
     * @return bool True on success.
     */
    public static function mkdir($folder) {
        $path=[];
        foreach(explode("/",$folder) as $folder) $path[]=$folder;
        $fullPath=substr(Koshkil::getPath("/",true),0,-1);
        foreach($path as $folder) {
            if (preg_match_all('/[A-Z]:/si',$folder,$matches,PREG_SET_ORDER) && !$folder) {
                continue;
            }
            if (!is_writable($fullPath)) {
                echo "{$fullPath} not writable\n";
                return false;
            };
            $fullPath.="/{$folder}";
            if (!file_exists($fullPath)) mkdir($fullPath,0777);
        }
        return true;
    }

    /**
     * Process a single file upload from `$_FILES`, persist to gallery and optionally FTP.
     *
     * @param string $name Input name in `$_FILES`.
     * @param mixed $record Related record object.
     * @param string $group Gallery group.
     * @param string $type Resource type (e.g. 'image').
     * @param string $usage Usage tag.
     * @param mixed $deleteCurrent If truthy, delete existing resource (or array of options).
     * @param bool $useFTP When true, attempt to upload via FTP using owner credentials.
     * @return void
     */
    public static function processSingleUpload($name,$record,$group,$type,$usage,$deleteCurrent=false,$useFTP=true) {
        if ($deleteCurrent && is_array($deleteCurrent)) {
            $_options=$deleteCurrent;
            $deleteCurrent=$_options["deleteCurrent"];
            $uploadDirectory='/webroot'.Koshkil::getLink($_options["uploadDirectory"]);
        }
        if (!$uploadDirectory)
            $uploadDirectory='/webroot'.Koshkil::getLink('/uploads/'.$group);

        $physUploadDirectory=$_SERVER["DOCUMENT_ROOT"].$uploadDirectory;
        if (!file_exists($physUploadDirectory))
            mkdir($physUploadDirectory,0777,true);

        $theUpload=$_FILES[$name];
        if (isset($theUpload) && $theUpload["error"]==0 && is_uploaded_file($theUpload['tmp_name'])) {

    		$splat=explode(".",$theUpload["name"]);
    		$extension=strtolower(array_pop($splat));
    		$fname=stringUtils::makeUrl(implode("-",$splat));
    		$idx=1;
    		while(file_exists($physUploadDirectory."/".$fname.".".$extension))
    			$fname=stringUtils::makeUrl(strtolower(implode("-",$splat))).($idx++);

    		$newResource=array(
                "gal_sesion"=>'',
    			"gal_tipo"=>$type,
    			"gal_mime"=>$theUpload["type"],
                "gal_archivo"=>$fname.".".$extension,
                "gal_fecha"=>date("d/m/Y",time()),
                "gal_titulo"=>"",
                "gal_descripcion"=>"",
    			'gal_indice'=>'1',
                'gal_uso'=>$usage,
    			"gal_grupo"=>$group,
                "gal_temp_id"=>"",
                "gal_relacionado"=>$record->recordId()
    		);

            if ($deleteCurrent) {
                $resource=TMGaleria::where('gal_grupo',$group)
                    ->where('gal_relacionado',$record->recordId)
                    ->where('gal_uso',$usage)
                    ->first();
                if ($resource) {
                    if (file_exists($physUploadDirectory."/".$resource->gal_archivo)) {
                        @unlink($physUploadDirectory."/".$resource->gal_archivo);
                    }
                    $resource->fill($newResource)->update();
                } else {
                    $resource=TMGaleria::create($newResource);
                }
            } else {
                $resource=TMGaleria::create($newResource);
            }
    		move_uploaded_file($theUpload["tmp_name"],$physUploadDirectory."/".$fname.".".$extension);
            if ($useFTP && $record->owner && $record->owner->hasFtp) {
                $record->owner->uploadFtp($physUploadDirectory."/".$fname.".".$extension,$uploadDirectory."/".$fname.".".$extension);
            }
        }
    }

    /**
     * Process multiple uploaded files and create gallery entries.
     *
     * @param string $name Input name in `$_FILES` (array).
     * @param mixed $record Related record object.
     * @param string $group Gallery group.
     * @param array|false $options Optional settings array.
     * @return void
     */
    public static function processMultipleUpload($name,$record,$group,$options=false) {
        if ($options && is_array($options)) {
            $uploadDirectory=Koshkil::getLink($options["uploadDirectory"]);
        } else {
            $uploadDirectory=null;
        }
        if (!$uploadDirectory)
            $uploadDirectory=Koshkil::getLink('/uploads/'.$group);

        $physUploadDirectory=$_SERVER["DOCUMENT_ROOT"].'/webroot'.$uploadDirectory;

        if (!file_exists($physUploadDirectory))
            @mkdir($physUploadDirectory,0777,true);

        $theUploads=[];
        $lastIndex=TMGaleria::lastIndex($group,$record->recordId());
        if (is_array($_FILES[$name]["name"])) {
            $_tu=[];
            foreach(array_keys($_FILES[$name]) as $key) {
                foreach($_FILES[$name][$key] as $index=>$value) {
                    $_tu[$index][$key]=$value;
                }
            }
            $theUploads=$_tu;
        }

        foreach($theUploads as $theUpload) {
            if ($theUpload["error"]==0) {
                $lastIndex++;

                $splat=explode(".",$theUpload["name"]);
                $extension=strtolower(array_pop($splat));
                $fname=stringUtils::makeUrl(implode("-",$splat));
                $idx=1;
                while(file_exists($physUploadDirectory."/".$fname.".".$extension))
                    $fname=stringUtils::makeUrl(strtolower(implode("-",$splat))).($idx++);

                $newResource=array(
                    "gal_tipo"=>"image",
                    "gal_mime"=>$theUpload["type"],
                    "gal_archivo"=>$fname.".".$extension,
                    "gal_stillframe"=>"",
                    "gal_titulo"=>"",
                    "gal_descripcion"=>"",
                    'gal_indice'=>$lastIndex,
                    'gal_uso'=>'general',
                    "gal_grupo"=>$group,
                    "gal_temp_id"=>"",
                    "gal_relacionado"=>$record->recordId()
                );

                $resource=TMGaleria::create($newResource);
                move_uploaded_file($theUpload["tmp_name"],$physUploadDirectory."/".$fname.".".$extension);
                if ($record->owner && $record->owner->hasFtp) {
                    $record->owner->uploadFtp($physUploadDirectory."/".$fname.".".$extension,$uploadDirectory."/".$fname.".".$extension);
                }
            }

        }
    }

    /**
     * Validate an uploaded file against provided requirements.
     *
     * @param string $name Input name in `$_FILES`, supports "name|index" for multi uploads.
     * @param array|false $requirements Validation rules (max_size, type, min_width/height, etc.).
     * @return array ['status'=>'ok'|'fail','reason'=>string]
     */
    public static function uploadedFileIsValid($name,$requirements=false) {
        $retVal=array(
            "status"=>"ok",
            "reason"=>[]
        );
        $index=null;
        if(strpos($name,'|')!==false) {
            list($name,$index)=explode("|",$name);
        }
        if (!is_null($index)) $index=intval($index);
        if (!$requirements) {
            $requirements=array(
                "max_size"=>ini_get("upload_max_filesize")
            );
        }
        $theUpload=$_FILES[$name];
        if (!$theUpload || !is_uploaded_file($theUpload['tmp_name'])) return $retVal;
        if (is_array($theUpload["name"]) && !is_null($index) && isset($theUpload["name"][$index])) {
            $_tu=[];
            foreach(array_keys($theUpload) as $key) {
                $_tu[$key]=$theUpload[$key][$index];
            }
            $theUpload=$_tu;
        }
        $maxSize=numberUtils::stringToNumber($requirements["max_size"]);
        if ($theUpload["size"]>$maxSize) {
            $retVal["status"]="fail";
            $retVal["reason"][]="El tama&ntilde;o no debe ser mayor a ".$requirements["max_size"];
        }
        if($requirements["type"]) {
            if (!preg_match_all("#{$requirements["type"]}#si",$theUpload["type"],$matches)) {
                $retVal["status"]="fail";
                $retVal["reason"][]="Tipo de archivo incorrecto";
                KoshkilLog::error([$theUpload["type"],$requirements["type"]]);
            }
        }
        if ($requirements["min_width"] || $requirements["min_height"]) {
            if (!imagesUtils::loadImage($theUpload["tmp_name"])) {
                $retVal["status"]="fail";
                $retVal["reason"][]="Tipo de archivo incorrecto";
            } else {
                if ($requirements["min_width"] && imagesUtils::getWidth()<intval($requirements["min_width"])) {
                    $retVal["status"]="fail";
                    $retVal["reason"][]="La imagen debe tener como m&iacute;nimo {$requirements["min_width"]}px de ancho";
                    KoshkilLog::error([imagesUtils::getWidth(),$requirements["min_width"]]);
                }
                if ($requirements["min_height"] && imagesUtils::getHeight()<intval($requirements["min_height"])) {
                    $retVal["status"]="fail";
                    $retVal["reason"][]="La imagen debe tener como m&iacute;nimo {$requirements["min_height"]}px de alto";
                    KoshkilLog::error([imagesUtils::getHeight(),$requirements["min_height"]]);
                }
            }
        }
        if ($requirements["max_width"] || $requirements["max_height"]) {

            if (!imagesUtils::isLoaded())
                imagesUtils::loadImage($theUpload["tmp_name"]);

            if (!imagesUtils::isLoaded()) {
                $retVal["status"]="fail";
                $retVal["reason"][]="Tipo de archivo incorrecto";
            } else {
                if ($requirements["max_width"] && imagesUtils::getWidth()>intval($requirements["max_width"])) {
                    $retVal["status"]="fail";
                    $retVal["reason"][]="La imagen debe tener como m&aacute;ximo {$requirements["max_width"]}px de ancho";
                    KoshkilLog::error([imagesUtils::getWidth(),$requirements["max_width"]]);
                }
                if ($requirements["max_height"] && imagesUtils::getHeight()>intval($requirements["max_height"])) {
                    $retVal["status"]="fail";
                    $retVal["reason"][]="La imagen debe tener como m&aacute;ximo {$requirements["max_height"]}px de alto";
                    KoshkilLog::error([imagesUtils::getWidth(),$requirements["max_height"]]);
                }
            }
        }
        $retVal["reason"]=implode("<br/>",$retVal["reason"]);
        return $retVal;
    }


    /**
     * Alias to `mkdir` for compatibility.
     *
     * @param string $path Directory path to create.
     * @return void
     */
    public static function createDirectory($path) { self::mkdir($path); }

    /**
     * Delete files matching mask under a folder.
     *
     * @param string $folder Target directory.
     * @param string $mask Glob mask (e.g. '*.tmp').
     * @return void
     * @throws Exception If folder or mask invalid.
     */
    public static function deleteFiles($folder,$mask) {
		if (!file_exists($folder) || !is_dir($folder)) return;
        if(substr($folder,-1)!='/') {
            $folder.='/';
        }
        if (!$mask) {
            throw new Exception('deleteFiles requires both a folder and a mask');
        }
		$files=glob($folder.$mask);
		foreach($files as $file) {
			if (in_array($entry,['.','..'])) continue;
			if (!is_dir($file)) {
				@unlink($file);
			}
		}
    }
    /**
     * Recursively delete a folder and its contents.
     *
     * @param string $rootDir Directory to remove.
     * @return void
     * @throws Exception When no folder supplied.
     */
    public static function removeFolder($rootDir) {
		if (!$rootDir) {
			throw new Exception('No se ha indicado la carpeta a borrar');
		}
		if (!file_exists($rootDir) || !is_dir($rootDir)) return;

		$dir=dir($rootDir);
		while($entry=$dir->read()) {
			if (in_array($entry,['.','..'])) continue;
			if (is_dir($rootDir."/".$entry)) {
				self::removeFolder($rootDir."/".$entry);
			} else {
				@unlink($rootDir."/".$entry);
			}
		}
		@rmdir($rootDir);
		$dir->close();
	}


}
