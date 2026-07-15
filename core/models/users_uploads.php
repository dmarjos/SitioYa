<?php
Koshkil::UsesModel("galeria");

/**
 * User uploads model class
 * 
 * Extends gallery model for user-specific file uploads.
 * Handles files in user-specific directories with FTP support.
 */
class TModelUsersUploads extends TMGaleria {

	/**
	 * Delete user upload and associated physical file
	 * 
	 * Tries multiple possible file locations before removing from database
	 * and updating remaining item indices.
	 * 
	 * @return void
	 */
	public function delete() {
		$fullPath=$this->fullPath(false);
		if(file_exists($_SERVER["DOCUMENT_ROOT"].$fullPath))
			@unlink($_SERVER["DOCUMENT_ROOT"].$fullPath);
		else if(file_exists($_SERVER["DOCUMENT_ROOT"].Koshkil::getPath("/uploads/{$this->gal_grupo}/{$this->gal_archivo}")))
			@unlink($_SERVER["DOCUMENT_ROOT"].Koshkil::getPath("/uploads/{$this->gal_grupo}/{$this->gal_archivo}"));
		else if(file_exists($_SERVER["DOCUMENT_ROOT"].Koshkil::getPath("/users-uploads/{$parent}/{$this->gal_grupo}/{$this->gal_archivo}")))
			@unlink($_SERVER["DOCUMENT_ROOT"].Koshkil::getPath("/users-uploads/{$parent}/{$this->gal_grupo}/{$this->gal_archivo}"));
		$this->initBuilder()->builder()->where("gal_codigo",$this->gal_codigo)->delete();
  		$sql="update tbl_galeria set gal_indice=gal_indice-1 where gal_grupo='{$this->gal_grupo}' and cast(gal_relacionado as char)='{$this->gal_relacionado}' and gal_indice>'{$this->gal_indice}'";
  		Koshkil::$db->execute($sql);
		return;
	}

	/**
	 * Get thumbnail or icon for the user upload
	 * 
	 * @param bool $fontawesome Whether to return FontAwesome icon class or image path
	 * @param bool $includeRemote Whether to include remote FTP URL
	 * @return string Thumbnail path or icon identifier
	 */
    public function getThumb($fontawesome=false,$includeRemote=true) {
        $usuario=Koshkil::$controller->usuario;

        $path=$this->fullPath($includeRemote);
		if (substr($this->gal_mime,0,6)=="image/")
            $galArchivo=$includeRemote?$path:Koshkil::getlink($path);
        else {
            $galArchivo=(!$fontawesome?Koshkil::getlink("/webroot/img/icons")."/":'').fileUtils::getFileIcon($this->gal_archivo,$fontawesome);
        }
		return $galArchivo;
	}

	/**
	 * Get the full path to the user upload file
	 * 
	 * @param bool $includeRemote Whether to include remote FTP URL prefix
	 * @return string Full path to file (potentially remote)
	 */
    public function fullPath($includeRemote=true) {
        $usuario=Koshkil::$controller->usuario;
        if ($usuario->usr_parent!=0)
            $usr_codigo=$usuario->usr_parent;
        else
            $usr_codigo=$usuario->usr_codigo;
        $path="/webroot/users-uploads/{$usr_codigo}/galleries/{$this->gal_grupo}/{$this->gal_archivo}";
        $path=Koshkil::getLink($path);
        if ($includeRemote) {
            if ($usuario->hasFtp() && $includeRemote) {
                $path="//{$usuario->usr_ftp_url}{$path}";
            }
        }
		return $path;
	}

	/**
	 * Get the user-specific full path (alias for fullPath)
	 * 
	 * @param bool $includeRemote Whether to include remote FTP URL prefix
	 * @return string User-specific upload path
	 */
    public function userFullPath($includeRemote=true) {
		return $this->fullPath($includeRemote);
	}
}
