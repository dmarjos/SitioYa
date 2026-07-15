<?php
Koshkil::Uses('sys.tools.utils.numberUtils');
Koshkil::Uses('sys.tools.utils.fileUtils');
/**
 * Image manipulation utilities.
 */
class imagesUtils {

	const PNG_FORMAT			= 1;
	const JPG_FORMAT			= 2;
	const GIF_FORMAT			= 3;

	/**
	 * Image resource holder.
	 *
	 * @var resource|null
	 */
	private static $imageHolder		= null;

	/**
	 * Original image format.
	 *
	 * @var int|null
	 */
	private static $originalFormat  = null;

	/**
	 * Original image size (width, height).
	 *
	 * @var array
	 */
	private static $originalSize	= [];

	/**
	 * Mapping of image formats to file extensions.
	 *
	 * @var array
	 */
	private static $formatExtensions = [
		1 => 'png',
		2 => 'jpg',
		3 => 'gif',
	];

	/**
	 * Convert image tags into framed HTML that includes alt as caption.
	 *
	 * @param string $html HTML source.
	 * @return string Modified HTML.
	 */
	public static function processImgHTML($html) {

		preg_match_all("/<img([^>]*)>/si",$html,$matches,PREG_SET_ORDER);
		if ($matches) {
			foreach($matches as $match) {
				$imgParams=self::getTagParameters($match[1]);
				$style="";
				if ($imgParams["style"]) {
					$css=self::processInlineCSS($imgParams["style"]);
					if ($css["float"])
						$style=" style=\"float: {$css["float"]};\"";
				}


			}
		}

		return $html;

	}

	/**
	 * Parse inline tag attributes into an associative array.
	 *
	 * @param string $strParameters Attribute string (e.g. 'alt="..." width="..."').
	 * @return array Parsed attributes.
	 */
	public static function getTagParameters($strParameters) {
		preg_match_all("/([a-z\-_]*)=\"([^\"]*)\"/si",$strParameters,$matches,PREG_SET_ORDER);
		$parameters=[];
		if ($matches) {
			foreach($matches as $match) {
				$parameters[strtolower($match[1])]=$match[2];
			}

		}
		return $parameters;
	}

	/**
	 * Parse inline CSS declarations into an associative array of properties.
	 *
	 * @param string $inlineCSS CSS string.
	 * @return array Parsed CSS properties.
	 */
	public static function processInlineCSS($inlineCSS) {
		$inlineCSS=trim($inlineCSS);
		if (substr($inlineCSS,-1)!=";") $inlineCSS.=";";
		preg_match_all("/([a-z\-]*):([^;]*);/si",$inlineCSS,$matches,PREG_SET_ORDER);
		$css=[];
		if ($matches) {
			foreach ($matches as $match) {
				$css[strtolower($match[1])]=trim($match[2]);
			}

		}
		return $css;
	}

	/**
	 * Calculate scaled dimensions keeping aspect ratio constrained to max width/height.
	 *
	 * @param string $image Web path to image file.
	 * @param int $maxWidth Maximum width.
	 * @param int $maxHeight Maximum height.
	 * @return array ['width'=>int,'height'=>int]
	 */
	public static function getScaledSize($image,$maxWidth,$maxHeight) {
		if (!file_exists($_SERVER["DOCUMENT_ROOT"].$image)) {
			return ["width"=>0,"height"=>0];
		}

		$imageInfo=@getimagesize($_SERVER["DOCUMENT_ROOT"].$image);

		$width=$imageInfo[0];
		$height=$imageInfo[1];

		if ($width>$maxWidth) {
			$scale=$maxWidth/$width;
			$width=$maxWidth;
			$height=$imageInfo[1]*$scale;
		}
		if ($height>$maxHeight) {
			$scale=$maxHeight/$height;
			$height=$maxHeight;
			$width=$width*$scale;
		}
		return ["width"=>$width,"height"=>$height];
	}

	/**
	 * Attempt to load an image from a remote URL into memory and save locally.
	 *
	 * @param string $url Remote image URL.
	 * @param string $localFile Destination path.
	 * @param int $width Desired width (optional).
	 * @param int $height Desired height (optional).
	 * @return void
	 */
	public static function getRemoteImage($url,$localFile,$width,$height) {
		$im=@imagecreatefromjpeg($url);
		if (!$im) $im=@imagecreatefrompng($url);
		if (!$im) $im=@imagecreatefromgif($url);

		if (is_dir(dirname($localFile))) {

		}

	}

	/**
	 * Load an image file into the internal image holder.
	 *
	 * @param string $filename Path to image file.
	 * @return bool True if loaded successfully.
	 */
	public static function loadImage($filename) {
		ini_set("memory_limit","128M");
		$image_info = getimagesize($filename);
		$image_type = $image_info[2];
		switch ($image_type) {
			case IMAGETYPE_JPEG:
				self::$originalFormat=self::JPG_FORMAT;
				self::$imageHolder = @imagecreatefromjpeg($filename);
				break;
			case IMAGETYPE_GIF:
				self::$originalFormat=self::GIF_FORMAT;
				self::$imageHolder = @imagecreatefromgif($filename);
				break;
			case IMAGETYPE_PNG:
				self::$originalFormat=self::PNG_FORMAT;
				self::$imageHolder = @imagecreatefrompng($filename);
				imagealphablending(self::$imageHolder, false);
				break;
		 }
		 return self::isLoaded();
	}

	/**
	 * Check whether an image resource is currently loaded.
	 *
	 * @return bool
	 */
	public static function isLoaded() {
		return is_resource(self::$imageHolder);
	}

	/**
	 * Get width of the loaded image.
	 *
	 * @return int Width in pixels.
	 */
	public static function getWidth() {
		return imagesx(self::$imageHolder);
	}

	/**
	 * Get height of the loaded image.
	 *
	 * @return int Height in pixels.
	 */
	public static function getHeight() {
		return imagesy(self::$imageHolder);
	}

	/**
	 * Copy a region of the loaded image into a new temporary image and reload it.
	 *
	 * @param int $dst_x Destination X position.
	 * @param int $dst_y Destination Y position.
	 * @param int $src_x Source X position.
	 * @param int $src_y Source Y position.
	 * @param int $src_w Source width.
	 * @param int $src_h Source height.
	 * @param int $dst_w Destination width (0 = same as source).
	 * @param int $dst_h Destination height (0 = same as source).
	 * @return void
	 */
	public static function copyImage($dst_x,$dst_y,$src_x,$src_y,$src_w,$src_h,$dst_w=0,$dst_h=0) {
		$dst_w=ceil($dst_w);
		$dst_h=ceil($dst_h);
		$src_w=ceil($src_w);
		$src_h=ceil($src_h);
		if ($dst_w && $dst_h) {
			$dst=imagecreatetruecolor($dst_w,$dst_h);
		} else {
			$dst=imagecreatetruecolor($src_w,$src_h);
		}

		$white = imagecolorallocate($dst, 255, 255, 255);
		imagefill($dst,0,0,$white);
		imagecopy($dst,self::$imageHolder,$dst_x,$dst_y,$src_x,$src_y,$src_w,$src_h);
		$tmpName=sys_get_temp_dir()."/".md5(uniqid(time())).".png";
		@imagepng($dst,$tmpName);
		self::loadImage($tmpName);
		@unlink($tmpName);
		imagedestroy($dst);

	}

	/**
	 * Enlarge the image so it fills at least the given dimensions.
	 *
	 * @param int $maxWidth
	 * @param int $maxHeight
	 * @return void
	 */
	public static function enlargePicture($maxWidth,$maxHeight) {
		$width=self::getWidth();
		$height=self::getHeight();
		if ($width<$maxWidth || $height<$maxHeight) {
			if ($width<$maxWidth) {
				$scaleWidth=$maxWidth / $width;
				$newHeight=$height*$scaleWidth;
				$newWidth=$width*$scaleWidth;
			} else {
				$scaleHeight=$maxHeight / $height;
				$newHeight=$height*$scaleHeight;
				$newWidth=$width*$scaleHeight;
			}

			/**
			 * Enlarge the image so it fills at least the given dimensions.
			 *
			 * @param int $maxWidth
			 * @param int $maxHeight
			 * @return void
			 */
			$newImg=imagecreatetruecolor($newWidth,$newHeight);
			imagecopyresampled($newImg,self::$imageHolder,0,0,0,0,$newWidth,$newHeight,$width,$height);
			$tmpName=sys_get_temp_dir()."/".md5(uniqid(time())).".png";
			@imagepng($newImg,$tmpName);
			self::loadImage($tmpName);
			@unlink($tmpName);
			imagedestroy($newImg);
			$width=self::getWidth();
			$height=self::getHeight();
			self::enlargePicture($maxWidth,$maxHeight);
		}
	}

	/**
	 * Scale a horizontal picture to fit within maximum dimensions.
	 *
	 * @param int $maxWidth Maximum width in pixels.
	 * @param int $maxHeight Maximum height in pixels.
	 * @return void
	 */
	public static function scaleHorizontalPicture($maxWidth,$maxHeight) {
		$width=self::getWidth();
		$height=self::getHeight();

		$scale=$maxWidth / $width;
		$newHeight=$height*$scale;
		$newWidth=$maxWidth;
		if ($newHeight<$maxHeight) {
			$scale=$maxHeight/$height;
			$newWidth=$width*$scale;
			$newHeight=$maxHeight;
		}

		$newImg=imagecreatetruecolor($newWidth,$newHeight);
		imagecopyresampled($newImg,self::$imageHolder,0,0,0,0,$newWidth,$newHeight,$width,$height);
		$tmpName=sys_get_temp_dir()."/".md5(uniqid(time())).".png";
		@imagepng($newImg,$tmpName);
		self::loadImage($tmpName);
		@unlink($tmpName);
		imagedestroy($newImg);
	}

	/**
	 * Scale the image prioritizing vertical scale.
	 *
	 * @param int $maxWidth
	 * @param int $maxHeight
	 * @return void
	 */
	public static function scaleVerticalPicture($maxWidth,$maxHeight) {
		$width=self::getWidth();
		$height=self::getHeight();

		$scale=$maxHeight/$height;
		$newWidth=$width*$scale;
		$newHeight=$maxHeight;
		if ($newWidth<$maxWidth) {
			$scale=$maxWidth / $width;
			$newHeight=$height*$scale;
			$newWidth=$maxWidth;
		}

		$newImg=imagecreatetruecolor($newWidth,$newHeight);
		imagecopyresampled($newImg,self::$imageHolder,0,0,0,0,$newWidth,$newHeight,$width,$height);

		// Ahora tenemos una imagen temporal que tiene como minimo el acho o el alto requeridos
		$tmpName=sys_get_temp_dir()."/".md5(uniqid(time())).".png";
		@imagepng($newImg,$tmpName);
		self::loadImage($tmpName);
		@unlink($tmpName);
		imagedestroy($newImg);
	}

	/**
	 * Resize an image file to the given dimensions and save it.
	 *
	 * @param string $origFile Source file path.
	 * @param string $destFile Destination file path.
	 * @param int $maxWidth Max width.
	 * @param int $maxHeight Max height.
	 * @param int|bool $format Optional target format constant.
	 * @return array Status array.
	 */
	public static function resizePicture($origFile,$destFile,$maxWidth,$maxHeight,$format=false) {
		self::loadImage($origFile);

		if (!$format) $format=self::$originalFormat;

		$width=self::getWidth();
		$height=self::getHeight();

		self::$originalSize=["width"=>$width,"height"=>$height];
		if ($maxWidth>$maxHeight) {
			if ($height>$width) {
				self::swap($maxWidth,$maxHeight);
			}
		} else if ($maxWidth<$maxHeight) {
			if ($height<$width) {
				self::swap($maxWidth,$maxHeight);
			}
		}

		self::enlargePicture($maxWidth,$maxHeight);
		self::saveImage($destFile,$format);
		$nameParts=explode(".",basename($destFile));
		$extension=array_pop($nameParts);
		$fileName=implode(".",$nameParts);
		$jsonFile=dirname($destFile)."/".$fileName.".json";
		file_put_contents($jsonFile, json_encode(self::$originalSize));

		return ["status"=>"ok"];
	}

	/**
	 * Swap two values by reference.
	 *
	 * @param mixed &$a
	 * @param mixed &$b
	 * @return void
	 */
	public static function swap(&$a,&$b) {
		$_=$a;
		$a=$b;
		$b=$_;
	}

	/**
	 * Save the currently loaded image to disk in the requested format.
	 *
	 * @param string $destFile Destination path.
	 * @param int $format Format constant (JPG/PNG/GIF).
	 * @return array Status array.
	 */
	public static function saveImage($destFile, $format) {
		switch ($format) {
			case self::JPG_FORMAT:
				$retVal=imagejpeg(self::$imageHolder,$destFile);
				break;
			case self::GIF_FORMAT:
				$retVal=imagegif(self::$imageHolder,$destFile);
				break;
			case self::PNG_FORMAT:
			default:
				$retVal=imagepng(self::$imageHolder,$destFile);
				break;
		}
		return ["status"=>"ok"];
	}

	/**
	 * Reduce image quality until file fits under $maxSize bytes.
	 *
	 * @param int|string $maxSize Max size as number or human-readable string.
	 * @return bool True if size reduced successfully.
	 */
	public static function limitDiskSize($maxSize) {
		$maxSize = numberUtils::stringToNumber($maxSize);
		$quality = 100;

		$format = self::$originalFormat;
			
		$tmpFile=fileUtils::getTempDir() . '/tmpImg-' . date("YmdHis",time()) . '.' . $format;
		self::saveImage($tmpFile, $format);

		$fsize = filesize($tmpFile);
		if ($fsize<=$maxSize) {
			return true;
		}
		
		switch($format) {
			case "jpg": $functions = ["imagecreatefromjpeg","imagejpeg"]; break;
			case "png": 
			default: $functions = ["imagecreatefrompng","imagepng"]; break;
		}
		$img = @$functions[0]($tmpFile);
		if(!is_resource($img)) {
			return false;
		}
		$functions[1]($img, $tmpFile, $quality);
		$fsize = filesize($tmpFile);
		while($fsize > $maxSize) {
			$quality-=5;
			if (!$functions[1]($img, $tmpFile,$quality)) {
				KoshkilLog::error("Unable to save temp file {$tmpFile}");
				return false;
			}
			clearstatcache();
			$fsize = filesize($tmpFile);
		}
		self::loadImage($tmpFile);
		unlink($tmpFile);
		return true;
	}

	/**
	 * Load image and adjust quality so final file size is under $maxSize.
	 *
	 * @param string $imagePath File path to image.
	 * @param int|string $maxSize Max allowed size.
	 * @return int|false Final file size or false on error.
	 */
	public static function loadAndLimitDiskSize($imagePath, $maxSize) {
		self::loadImage($imagePath);
		$maxSize = numberUtils::stringToNumber($maxSize);
		$quality = 100;

		$format = self::$formatExtensions[self::$originalFormat];
			
		$tmpFile=fileUtils::getTempDir() . '/tmpImg-' . date("YmdHis",time()) . '.' . $format;
		self::saveImage($tmpFile, self::$originalFormat);

		$fsize = filesize($tmpFile);
		if ($fsize<=$maxSize) {
			@unlink($tmpFile);
			return $fsize;
		}
		
		switch($format) {
			case "jpg": $functions = ["imagecreatefromjpeg","imagejpeg"]; break;
			case "png": 
			default: $functions = ["imagecreatefrompng","imagepng"]; break;
		}
		$img = @$functions[0]($tmpFile);
		if(!is_resource($img)) {
			@unlink($tmpFile);
			return false;
		}
		$functions[1]($img, $tmpFile, $quality);
		$fsize = filesize($tmpFile);
		while($fsize > $maxSize) {
			$quality-=5;
			if (!$functions[1]($img, $tmpFile,$quality)) {
				KoshkilLog::error("Unable to save temp file {$tmpFile}");
				@unlink($tmpFile);
				return false;
			}
			clearstatcache();
			$fsize = filesize($tmpFile);
		}
		self::loadImage($tmpFile);
		self::saveImage($imagePath, self::$originalFormat);
		unlink($tmpFile);
		return $fsize;
	}

	/**
	 * Load image and adjust quality so final file size is under $maxSize.
	 *
	 * @param string $imagePath File path to image.
	 * @param int|string $maxSize Max allowed size.
	 * @return int|false Final file size or false on error.
	 */
}
