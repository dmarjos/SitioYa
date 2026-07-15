<?php 
Koshkil::uses("sys.tools.support.eval");
Koshkil::uses("sys.tools.utils.stringUtils");
/**
 * HTTP request wrapper.
 *
 * Encapsulates `$_GET`, `$_POST` and `$_FILES` and presents a consistent
 * interface for controllers and other components to read request data.
 */
#[AllowDynamicProperties]
class Request implements ArrayAccess {

	/**
	 * Request data items.
	 *
	 * @var array
	 */
	private $items=[];

	/**
	 * Whether this is a POST request.
	 *
	 * @var bool
	 */
	private $isPost=false;

	/**
	 * File upload error codes by field name.
	 *
	 * @var array
	 */
	private $uploadErrors=[];


	/**
	 * Request constructor.
	 *
	 * Initializes the internal items from `$_GET`, `$_POST` and an optional
	 * source array passed by callers (useful for tests).
	 *
	 * @param array $src Additional source data to populate the request.
	 */
	#[\ReturnTypeWillChange]
	public function __construct($src=[]) {
		foreach($_GET as $key=>$val) {
			$this->addItem($val,$key);
		}
		if ($_POST) {
			$this->isPost=true;
			foreach($_POST as $key=>$val) {
				$this->addItem($val,$key);
			}
		}
		if ($src) {
			foreach($src as $key=>$value)
				$this->addItem($value,$key);
		}
	}

	/**
	 * Get all request items.
	 *
	 * @return array All request data.
	 */
	#[\ReturnTypeWillChange]
	public function all() {
		return $this->items;
	}

	/**
	 * Check if this is a POST request.
	 *
	 * @return bool True if POST, false otherwise.
	 */
	#[\ReturnTypeWillChange]
	public function isPost() {
		return $this->isPost;
	}

	/**
	 * Check if this request has uploaded files.
	 *
	 * @return bool True if POST with uploaded files, false otherwise.
	 */
	#[\ReturnTypeWillChange]
	public function hasFiles() {
		$retVal = $this->isPost() && (isset($_FILES) && !empty($_FILES));
		if ($retVal) {
			$retVal = false;
			foreach($_FILES as $file => $uploadInfo) {
				if (is_uploaded_file($uploadInfo['tmp_name'])) {
					$retVal = true;
					break;
				}
			}
		}
		return $retVal;
	}

	/**
	 * Get the names of all uploaded file fields.
	 *
	 * @return array Array of file field names.
	 */
	#[\ReturnTypeWillChange]
	public function files() {
		return array_keys($_FILES);
	}

	/**
	 * This is a wrapper meant to get the uploaded files in a coherent way thru code.
	 *
	 * @param string $field. The field name as seen in the $_FILES superglobal.
	 * @param number $index. If uploading multiple files (&ltinput type="file" name="myfile[]"/&gt), this is the file numer to fetch
	 * @return array. Returns the proper file
	 */
	#[\ReturnTypeWillChange]
	public function file($field,$index=0) {
		if(isset($_FILES[$field])) {
			if (is_array($_FILES[$field]["name"])) {
				if (is_nan($index)) $index=0;
				return array(
					"name"=>stringUtils::safeName($_FILES[$field]["name"][$index]),
					"type"=>$_FILES[$field]["type"][$index],
					"size"=>$_FILES[$field]["size"][$index],
					"error"=>$_FILES[$field]["error"][$index],
					"tmp_name"=>$_FILES[$field]["tmp_name"][$index],
				);
			} else {
				$file=$_FILES[$field];
				
				return $file;
			}
		}
		return false;
	}

	/**
	 * Debug dump all request items.
	 *
	 * @return void
	 */
	#[\ReturnTypeWillChange]
	public function dump() {
		dump_var($this->all());
	}

	/**
	 * Check if a file was successfully uploaded.
	 *
	 * @param string $field Field name.
	 * @param int $index File index for multiple uploads (default: 0).
	 * @return bool True if uploaded, false otherwise.
	 */
	#[\ReturnTypeWillChange]
	public function isUploadedFile($field,$index=0) {
		$file=$this->file($field,$index);
		$retVal=is_uploaded_file($file["tmp_name"]);
		if (!$retVal) {
			$this->uploadErrors[$field]=$file["error"];
		}
		return $retVal;
	}

	/**
	 * Get a request value by path (supports nested access).
	 *
	 * @param string $varName Variable name or path.
	 * @return mixed The requested value or null.
	 */
	#[\ReturnTypeWillChange]
	public function get($varName) {
		$code=[
			'$items=json_decode('."'".json_encode($this->items)."'".',true);',
			'$value=$items'.stringUtils::pathToIndex($varName).';'
		];
        extract(EvalCode::_eval(implode("",$code)));
		return $value;	
	}

	/**
	 * Check if a request variable is empty.
	 *
	 * @param string $varName Variable name or path.
	 * @return bool True if empty, false otherwise.
	 */
	#[\ReturnTypeWillChange]
	public function isEmpty($varName) {
		$code=[
			'$items=json_decode(stripslashes('."'".addslashes(json_encode($this->items))."'".'),true);',
			'$value=empty($items'.stringUtils::pathToIndex($varName).');'
		];

        extract(EvalCode::_eval(implode("",$code)));
		return stripslashes($value);	
	}

	/**
	 * Check if this is an AJAX request.
	 *
	 * @return bool True if AJAX, false otherwise.
	 */
	#[\ReturnTypeWillChange]
	public function isAjax() {
		return isset($this->items['isAjax']) && ($this->items['isAjax'] == 1);
	}

	/**
	 * Get human-readable upload error message for a field.
	 *
	 * @param string $field Field name.
	 * @return string Error message or empty string.
	 */
	#[\ReturnTypeWillChange]
	public function uploadError($field) {
		if ($this->uploadErrors[$field]) {
			switch($this->uploadErrors[$field]) {
				case UPLOAD_ERR_INI_SIZE: return "El tama&ntilde;o del archivo excede lo permitido"; break;
				case UPLOAD_ERR_PARTIAL: return "El tama&ntilde;o del archivo excede lo permitido"; break;
				case UPLOAD_ERR_NO_FILE: return "No se ha recibido ning&uacute;n archivo"; break;
				case UPLOAD_ERR_NO_TMP_DIR: return "No se puede acceder a carpeta temporal"; break;
				case UPLOAD_ERR_CANT_WRITE: return "Error del sistema (No se puede escribir en disco)"; break;
				case UPLOAD_ERR_EXTENSION: return "Error del sistema (Extensi&oacute;n de PHP)"; break;
				default: return "";
			}
		} else {
			return "";
		}
	}
    
	/**
	 * Redirect to a URI and terminate execution.
	 *
	 * @param string $uri Target URI.
	 * @return void
	 */
	#[\ReturnTypeWillChange]
	public function redirect($uri) {
		header("location: ".Koshkil::getLink($uri));
		die();
	}

	/**
	 * Add an item to the request data.
	 *
	 * @param mixed $item Value to add.
	 * @param string $key Key name.
	 * @return void
	 */
	#[\ReturnTypeWillChange]
	private function addItem($item,$key) {
		$this->items[$key]=$item;
	}

	/**
	 * Get all request item keys.
	 *
	 * @return array Array of keys.
	 */
	#[\ReturnTypeWillChange]
	public function getKeys() {
		return array_keys($this->items);
	}

	/**
	 * Serialize request to string.
	 *
	 * @return string Serialized representation.
	 */
	#[\ReturnTypeWillChange]
	public function __toString() {
		return serialize($this->items);
	}

	/**
	 * Convert request to array.
	 *
	 * @return array Request items.
	 */
	#[\ReturnTypeWillChange]
	public function __toArray() {
		return $this->items;
	}

	/**
	 * Magic getter for request items.
	 *
	 * @param string $item Item name.
	 * @return mixed Item value or null.
	 */
	#[\ReturnTypeWillChange]
	public function __get($item) {
		if (!$this->items) return null;
		return isset($this->items[$item])?$this->items[$item]:null;
	}

	/**
	 * Magic setter for request items.
	 *
	 * @param string $item Item name.
	 * @param mixed $value Item value.
	 * @return void
	 */
	#[\ReturnTypeWillChange]
	public function __set($item,$value) {
		$this->items[$item]=$value;
	}

	/**
	 * Set request data from array.
	 *
	 * @param array $request Request data to set.
	 * @param bool $clear Whether to clear existing items first (default: false).
	 * @return void
	 */
	#[\ReturnTypeWillChange]
	public function set($request,$clear=false) {
		if ($request && is_array($request)) {
			if ($clear) {
				$this->items=[];
			}
			foreach($request as $key=>$val) {
				$this->items[$key]=$val;
			}
		}
	}

	/**
	 * Check if offset exists (ArrayAccess).
	 *
	 * @param mixed $offset Offset to check.
	 * @return bool True if exists.
	 */
	#[\ReturnTypeWillChange]
	public function offsetExists ($offset) {
		return isset($this->items[$offset]);
	}

	/**
	 * Get value at offset (ArrayAccess).
	 *
	 * @param mixed $offset Offset to get.
	 * @return mixed Value or null.
	 */
	#[\ReturnTypeWillChange]
	public function offsetGet ($offset) {
		if (isset($this->items[$offset]))
			return $this->items[$offset];
		else
			return null;

	}

	/**
	 * Set value at offset (ArrayAccess).
	 *
	 * @param mixed $offset Offset to set.
	 * @param mixed $value Value to set.
	 * @return void
	 */
	#[\ReturnTypeWillChange]
	public function offsetSet ($offset, $value) {
		$this->items[$offset]=$value;
	}

	/**
	 * Unset offset (ArrayAccess).
	 *
	 * @param mixed $offset Offset to unset.
	 * @return void
	 */
	#[\ReturnTypeWillChange]
	public function offsetUnset ($offset) {
		unset($this->items[$offset]);
	}
}