<?php
Koshkil::uses('sys.tools.utils.fileUtils');
/**
 * Gallery model class
 * 
 * Manages media files (images, sounds, documents, videos) with support for
 * multiple types including external sources (Vimeo, YouTube, SoundCloud).
 * Handles file indexing, temporary uploads, and file cleanup.
 */
class TModelGaleria extends TModel {

	/**
	 * Table name for gallery.
	 *
	 * @var string
	 */
	protected $tableName="tbl_galeria";

	/**
	 * Date fields.
	 *
	 * @var array
	 */
	protected $dates=['gal_fecha'];

	/**
	 * Mass-assignable attributes.
	 *
	 * @var array
	 */
	protected $fillable=array(
		'gal_grupo',
		'gal_sesion',
		'gal_fecha',
		'gal_mime',
		'gal_temp_id',
		'gal_relacionado',
		'gal_tipo',
		'gal_archivo',
		'gal_uso',
		'gal_titulo',
		'gal_indice',
		'gal_descripcion',
		'gal_stillframe',
		'gal_url',
		'gal_estado'
	);

	/**
	 * Primary key column.
	 *
	 * @var string
	 */
	public $primaryKeyColumn="gal_codigo";


	/**
	 * Define the database table structure for gallery.
	 *
	 * @return void
	 */
	protected function setupTableStructure() {
		$this->table->id('gal_codigo')
			->varchar('gal_grupo',64,false,'')
			->varchar('gal_sesion',128,true,'')
			->datetime('gal_fecha', false, '0000-00-00 00:00:00')
			->varchar('gal_mime',64,false,'')
			->varchar('gal_temp_id',128,true,'')
			->integer('gal_relacionado',11,false,'0')
			->enum('gal_tipo',['image','sound','document','vimeo','soundcloud','googledrive','youtube'],false,'image')
			->varchar('gal_uso',64,false,'general')
			->varchar('gal_archivo',128,false,'')
			->varchar('gal_titulo',255,false,'')
			->integer('gal_indice',11,false,'0')
			->text('gal_descripcion', false, '')
			->varchar('gal_stillframe',128,true,'')
			->varchar('gal_url',255,true,'')
			->varchar('gal_estado',1,false,'1');
	}

	/**
	 * Save temporary resources by associating them with a related entity
	 * 
	 * @param string $group Gallery group name
	 * @param int|string $related Related entity ID
	 * @return void
	 */
	public static function saveResources($group,$related) {
		Koshkil::$db->execute("update tbl_galeria set gal_relacionado='{$related}', gal_temp_id='' where gal_grupo='{$group}' and (cast(gal_relacionado as char)='0' and gal_temp_id='".session_id()."')");
	}
	
	/**
	 * Move item up in index order (decrease index)
	 * 
	 * @return void
	 */
	public function indexUp() {
		$newIndex=$this->gal_indice-1;
		if ($newIndex==0) return;

		Koshkil::$db->execute("update tbl_galeria set gal_indice=gal_indice+1 where gal_indice='{$newIndex}' and gal_grupo='{$this->gal_grupo}'");

		$this->gal_indice=$newIndex;
		$this->update();
	}

	/**
	 * Get the next available index for a gallery group
	 * 
	 * @param string $group Gallery group name
	 * @param int|string $related Related entity ID
	 * @param string|array $type Media type filter ('image', 'sound', etc.) or array of types
	 * @return int Next index number
	 */
	public static function nextIndex($group,$related,$type="image") {
		return self::lastIndex($group,$related,$type)+1;
	}

	/**
	 * Get the last (maximum) index for a gallery group
	 * 
	 * @param string $group Gallery group name
	 * @param int|string $related Related entity ID
	 * @param string|array $type Media type filter ('image', 'sound', etc.) or array of types
	 * @return int Maximum index number
	 */
	public static function lastIndex($group,$related,$type="image") {
        $sql="select max(gal_indice) as ultimo from tbl_galeria where ".
			($type?(is_array($type)?"gal_tipo in ('".implode("', '",$type)."')":" gal_tipo='{$type}'")." and ":'').
			"gal_grupo='{$group}' and (cast(gal_relacionado as char)='{$related}' or (cast(gal_relacionado as char)='0' and gal_sesion='".session_id()."'))";
		$rec=Koshkil::$db->getRow($sql);
		$maximo=intval($rec["ultimo"]);
		return $maximo;
	}

	/**
	 * Move item down in index order (increase index)
	 * 
	 * @return void
	 */
	public function indexDown() {
		$rec=Koshkil::$db->getRow("select max(gal_indice) as ultimo from tbl_galeria where gal_grupo='{$this->gal_grupo}'");
		$maximo=$rec["ultimo"];

		$newIndex=$this->gal_indice+1;
		if ($newIndex>$maximo) return;

		Koshkil::$db->execute("update tbl_items set gal_indice=gal_indice-1 where gal_indice='{$newIndex}' and gal_grupo='{$this->gal_grupo}'");

		$this->gal_indice=$newIndex;
		$this->update();
	}

	/**
	 * Delete gallery item and associated physical file
	 * 
	 * Removes the file from disk (trying multiple possible paths) and
	 * updates indices of remaining items in the group.
	 * 
	 * @return void
	 */
	public function delete() {
		$fullPath=$this->fullPath(false);
		if(file_exists($_SERVER["DOCUMENT_ROOT"].$fullPath))
			@unlink($_SERVER["DOCUMENT_ROOT"].$fullPath);
		else if(file_exists($_SERVER["DOCUMENT_ROOT"].Koshkil::getPath("/uploads/{$this->gal_grupo}/{$this->gal_archivo}")))
			@unlink($_SERVER["DOCUMENT_ROOT"].Koshkil::getPath("/uploads/{$this->gal_grupo}/{$this->gal_archivo}"));
		else if(file_exists($_SERVER["DOCUMENT_ROOT"].Koshkil::getPath("/users-uploads/{$this->gal_grupo}/{$parent}/{$this->gal_archivo}")))
			@unlink($_SERVER["DOCUMENT_ROOT"].Koshkil::getPath("/users-uploads/{$this->gal_grupo}/{$parent}/{$this->gal_archivo}"));
		$this->initBuilder()->builder()->where("gal_codigo",$this->gal_codigo)->delete();
  		$sql="update tbl_galeria set gal_indice=gal_indice-1 where gal_grupo='{$this->gal_grupo}' and cast(gal_relacionado as char)='{$this->gal_relacionado}' and gal_indice>'{$this->gal_indice}'";
  		Koshkil::$db->execute($sql);
		return;
	}

	/**
	 * Generate a safe filesystem name from user input
	 * 
	 * Sanitizes filename by removing special characters, normalizing accents,
	 * and ensuring uniqueness by appending index if needed.
	 * 
	 * @param string $name Original filename
	 * @param string $path Directory path to check for conflicts
	 * @param int $cut Maximum length for basename (default 75)
	 * @return string Safe filesystem name
	 */
	public static function safeName($name, $path, $cut=75) {

		$extension=substr($name,strrpos($name,".")+1);
		$name=basename($name,".".$extension);
		$name=preg_replace('~&([a-z]{1,2})(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|l‌​ig|quot|rsquo|orn|th);~i', '$1', htmlentities($name) );//;
		$name = preg_replace('/\n|\r/',' ',trim(strtolower($name)));
	    $name = preg_replace('/\.+/',' ',$name);
	    $name = preg_replace('/ +/','_',$name);
	    $name = preg_replace('/([^a-z0-9\._-])/','', $name);
	    $name = substr($name, 0, $cut);

	    $name=trim($name);
	    if (file_exists($path."/".$name.".".$extension)) {
	    	$idx=1;
	    	while (file_exists($path."/".$name."_".$idx.".".$extension))
	    		$idx++;
	    	$name.="_".$idx;
	    }
	    return (trim($name) == '' ? 'unknown' : trim($name)).".".$extension;
	}

	/**
	 * Get thumbnail or icon for the gallery item
	 * 
	 * @param bool $fontawesome Whether to return FontAwesome icon class or image path
	 * @return string Thumbnail path or icon identifier
	 */
	public function getThumb($fontawesome=false) {
		if (substr($this->gal_mime,0,6)=="image/")
            $galArchivo=Koshkil::getlink("/uploads/{$this->gal_grupo}/{$this->gal_archivo}");
        else {
            $galArchivo=(!$fontawesome?Koshkil::getlink("/img/icons")."/":'').fileUtils::getFileIcon($this->gal_archivo,$fontawesome);
        }
		return $galArchivo;
	}

	/**
	 * Get the full path to the gallery file
	 * 
	 * @param bool $physical Whether to include document root for filesystem access
	 * @return string Full path to file
	 */
	public function fullPath($physical=false) {
		return ($physical?$_SERVER["DOCUMENT_ROOT"]:'').Koshkil::getLink("/uploads/{$this->gal_grupo}/{$this->gal_archivo}");
	}

	/**
	 * Get the user-specific full path for uploaded files
	 * 
	 * @param int|null $usr_codigo User code (defaults to current parent user)
	 * @return string User-specific upload path
	 */
	public function userFullPath($usr_codigo=null) {
		if (!$usr_codigo) $usr_codigo=Koshkil::$controller->usuario->parent()->usr_codigo;
		return Koshkil::getLink("/users-uploads/{$this->gal_grupo}/{$usr_codigo}/{$this->gal_archivo}");
	}

	/**
	 * Get human-readable file size
	 * 
	 * @param string $factor Size unit factor (e.g., 'KB', 'MB', 'GB')
	 * @return string Formatted file size
	 */
	public function fileSize($factor) {
		$size=filesize($_SERVER["DOCUMENT_ROOT"].$this->fullPath());
		return numberUtils::numberToString($size,$factor);
	}
}
