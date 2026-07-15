<?php
Koshkil::uses('sys.tools.utils.encodingUtils');
/**
 * String utility helpers.
 *
 * Provides common string manipulation helpers such as URL/filename safety,
 * encoding helpers and small formatting routines.
 */
class stringUtils {

	/**
	 * Count words in a string after normalizing separators.
	 *
	 * @param string $string Input string.
	 * @return int Number of words.
	 */
	public function countWords($string) {
		$string=preg_replace('/[^a-z0-9]+/',"-",$string);
		$string=$this->replace_all("--","-",$string);
		if (substr($string,-1)=="-") {
			$string=substr($string,0,-1);
		}
		$words=explode("-",$string);
		return count($words);
	}

	/**
	 * Convert plaintext URLs into clickable HTML links.
	 *
	 * @param string $source Input text possibly containing URLs.
	 * @return string HTML with anchor tags for detected URLs.
	 */
	public static function makeClickableLinks($source) {
		return preg_replace('@(https?://([-\w\.]+[-\w])+(:\d+)?(/([\w/_\.#-]*(\?\S+)?[^\.\s])?)?)@', '<a href="$1" target="_blank">$1</a>', $source);
	}

	/**
	 * Convert plaintext URLs into clickable HTML links.
	 *
	 * @param string $source Input text possibly containing URLs.
	 * @return string HTML with anchor tags for detected URLs.
	 */

	/**
	 * Strip HTML tags and normalize to plain text.
	 *
	 * @param string $string Input HTML/string.
	 * @param bool $skipUtf8 When true, do not attempt UTF8 decoding.
	 * @return string Plain text.
	 */
	public static function makePlainText($string,$skipUtf8=false) {
		$string=strip_tags($string);
		if (self::hasUTF8Chars($string) && !$skipUtf8)
			$string=self::utf8_decode(strtolower($string));
		$string=preg_replace('~&([a-z]{1,2})(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig|quot|rsquo|orn|th);~i', '$1', $string);
		$string=preg_replace('~&([a-z]{1,2})(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig|quot|rsquo|orn|th);~i', '$1', htmlentities($string) );
		return $string;
	}


	/**
	 * Normalize string to a URL/file-safe plain string.
	 *
	 * @param string $string Input string.
	 * @param bool $skipUtf8 Skip UTF8 decoding when true.
	 * @return string Normalized string.
	 */
	public static function makePlainString($string,$skipUtf8=false) {
		$string=strip_tags($string);
		if (self::hasUTF8Chars($string) && !$skipUtf8)
			$string=self::utf8_decode(strtolower($string));
		$string=preg_replace('~&([a-z]{1,2})(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig|quot|rsquo|orn|th);~i', '$1', htmlentities($string) );//;
		$string = preg_replace('/\n|\r/',' ',trim(strtolower($string)));
		$string = preg_replace('/\.+/',' ',$string);
		$string = preg_replace('/ +/','_',$string);
		$string = preg_replace('/([^a-z0-9\._-])/','', $string);

		return $string;
	}

	/**
	 * Clean a string from tags and normalize spacing while preserving <br>.
	 *
	 * @param string $str Input string.
	 * @return string Cleaned string.
	 */
	function cleanString($str) {
	  $str = strip_tags(html_entity_decode($str),'<br>');
	  $str = preg_replace('/<br\s+?\/?>/',' ',$str);
	  $str = str_replace("\n",' ',$str);
	  $str = str_replace("\r",' ',$str);
	  $str = str_replace("&bull;",' ',$str);
	  $str = str_replace('   ',' ',$str);
	  $str = str_replace(' 	',' ',$str);
	  $str = str_replace('  ',' ',$str);
	  return $str;
	}

	/**
	 * Create a URL-friendly slug from the given string.
	 *
	 * @param string $string Input string.
	 * @return string URL-safe slug.
	 */
	public static function makeURL($string) {
		$stopWords=[];
		$string=html_entity_decode(strtolower($string));
		//		$string = strtr($string,'áéíóúÁÉÍÓÚäëïöüÄËÏÖÜâêîôûÂÊÎÔÛàèìòùÀÈÌÒÙãõÃÕñÑçÇ','aeiouaeiouaeiouaeiouaeiouaeiouaeiouaeiouaoaonncc');
		$string=strtolower(preg_replace('~&(iquest|iexcl);~i', '', htmlentities($string) ));//;
		$string=html_entity_decode(strtolower($string));
		$string=strtolower(preg_replace('~&([a-z]{1,2})(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|l‌​ig|quot|rsquo|orn|th);~i', '$1', htmlentities($string) ));//;
		$string = preg_replace ( '/\b(' . implode ( '|', $stopWords ) . ')\b/', '', $string );
		$string=trim($string);
		$string=self::replace_all("  "," ",$string);
		$string=preg_replace('/[^a-z0-9]+/',"-",$string);
		$string=self::replace_all("--","-",$string);
		if (substr($string,-1)=="-") {
			$string=substr($string,0,-1);
		}

		if (substr($string,0,1)=="-") {
			$string=substr($string,1);
		}
		return $string;
	}


	/**
	 * Replace unsafe characters and parentheses in a string used for tags.
	 *
	 * @param string $sSource Input string.
	 * @return string Sanitized string.
	 */
	public static function strip_tags_attributes($sSource){
		$sSource = preg_replace('#[ ]#','_',$sSource);
		$sSource = preg_replace('#[()]#','_',$sSource);
		$sSource = preg_replace('#[^()\.\-,\w]#','_',$sSource);
		$sSource = preg_replace('#(_)+#','_',$sSource);
		///
		return $sSource;
	}

	/**
	 * Generate a filesystem-safe name and avoid collisions when $path provided.
	 *
	 * @param string $name Original filename.
	 * @param string|null $path Optional directory path to ensure uniqueness.
	 * @param int $cut Maximum filename length (without extension).
	 * @return string Safe filename.
	 */
	public static function safeName($name, $path=null, $cut=75) {

		$extension=substr($name,strrpos($name,".")+1);
		$name=basename($name,".".$extension);
		$name=preg_replace('~&([a-z]{1,2})(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig|orn|th);~i', '$1', htmlentities($name) );//;
		$name = preg_replace('/\n|\r/',' ',trim(strtolower($name)));
		$name = preg_replace('/\.+/',' ',$name);
		$name = preg_replace('/ +/','_',$name);
		$name = preg_replace('/([^a-z0-9\._-])/','', $name);
		$name = substr($name, 0, $cut);

		$name=trim($name);
		if(!$path) {
			return $name.".".$extension;
		}
		if (file_exists($path."/".$name.".".$extension)) {
			$idx=1;
			while (file_exists($path."/".$name."_".$idx.".".$extension))
				$idx++;
			$name.="_".$idx;
		}
		return (trim($name) == '' ? 'unknown' : trim($name)).".".$extension;
	}


	/**
	 * Detect presence of UTF-8 multibyte characters in a string.
	 *
	 * @param mixed $str Input value to test.
	 * @return bool True when UTF-8 bytes found.
	 */
	public static function hasUTF8Chars($str) {
		if (!is_string($str)) return false;
		for($i=0; $i<strlen($str);$i++) {
			if (ord($str[$i])==194 || ord($str[$i])==195) return true;
		}
		return false;
	}
	/**
	 * Alias to `replace_all` for legacy calls.
	 *
	 * @param string $search
	 * @param string $replacement
	 * @param string $subject
	 * @return string
	 */
	public static function replaceAll($search,$replacement,$subject) {return self::replace_all($search,$replacement,$subject);}

	/**
	 * Replace occurrences of $search with $replacement repeatedly until stable.
	 *
	 * @param string $search
	 * @param string $replacement
	 * @param string $subject
	 * @return string
	 */
	public static function replace_all($search,$replacement,$subject) {
		if (!is_string($subject)) return $subject;
		while(strpos($subject,$search)!==false) {
			$subject=str_replace($search,$replacement,$subject);
		}
		return $subject;
	}

	/**
	 * Produce a short excerpt from HTML/text content.
	 *
	 * @param string $str Source content.
	 * @param int $length Max length.
	 * @param string $etc Ellipsis to append when truncated.
	 * @return string Excerpted text.
	 */
	public static function makeExcerpt($str, $length = 200, $etc = '...') {
		if (strpos($str,"<hr>")!==false)
			list($excerpt,$rest)=explode("<hr>",$str);
		elseif (strpos($str,"<hr/>")!==false)
			list($excerpt,$rest)=explode("<hr/>",$str);
		elseif (strpos($str,"[mas]")!==false)
			list($excerpt,$rest)=explode("[mas]",$str);
		else
			$excerpt=$str;

		$excerpt=strip_tags($excerpt);

		$excerpt=html_entity_decode ( $excerpt  );

//		$excerpt=preg_replace('~&([a-z]{1,2})(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig|orn|th);~i', '$1', $excerpt );//;
		if (strlen($excerpt)>$length) {
			$excerpt=substr($excerpt,0,$length-3).$etc;
		}
		return $excerpt; //self::makePlainString($excerpt);
	}

	/**
	 * Return month name (Spanish) for given month number.
	 *
	 * @param int|string $mes Month number (1-12).
	 * @param bool $corto When true returns short (3-letter) name.
	 * @return string Month name.
	 */
	public static function getMonthName($mes,$corto=true) {
		$mes=intval($mes);
		$mes=substr("00$mes",-2);
		$meses=array(
			"01"=>"Enero",
			"02"=>"Febrero",
			"03"=>"Marzo",
			"04"=>"Abril",
			"05"=>"Mayo",
			"06"=>"Junio",
			"07"=>"Julio",
			"08"=>"Agosto",
			"09"=>"Setiembre",
			"10"=>"Octubre",
			"11"=>"Noviembre",
			"12"=>"Diciembre",
		);

		$nombre=$meses[$mes];
		if ($corto) $nombre=substr($nombre,0,3);
		return $nombre;
	}

	/**
	 * Count non-overlapping occurrences of $needle in $haystack.
	 *
	 * @param string $needle
	 * @param string $haystack
	 * @return int Number of occurrences.
	 */
	public static function stringOccurrence($needle,$haystack) {
		$occurrences=0;
		$pos=strpos($haystack,$needle);
		while($pos!==false) {
			$occurrences++;
			$haystack=substr($haystack,$pos+1);
			$pos=strpos($haystack,$needle);
		}

		return $occurrences;
	}

	/**
	 * Remove HTML tags but preserve pre/code blocks content safely.
	 *
	 * @param string $content HTML content.
	 * @return string Cleaned content.
	 */
	public static function removeTags($content) {

		$validBlocks=[];
		preg_match_all("~<(pre|code)([^>]*)>(.*)</\\1>~Usi",$content,$matches,PREG_SET_ORDER);
		foreach($matches as $idx=>$match) {
			$tagIdentifier="[[".$match[1]."_".($idx+1)."]]";
			$content=str_replace($match[0],$tagIdentifier,$content);
			$validBlocks[$idx]=$match;
		}
		preg_match_all("~<([a-z\-]*)([^>]*)>(.*)</\\1>~msi",$content,$matches,PREG_SET_ORDER);
		foreach($matches as $match) {
			$content=str_replace($match[0],"",$content);
		}

		preg_match_all("~<([a-z\-]*)>(.*)</\\1>~msi",$content,$matches,PREG_SET_ORDER);
		foreach($matches as $match) {
			$content=str_replace($match[0],"",$content);
		}
		preg_match_all("~<([a-z\-]*)([^>]*)>~msi",$content,$matches,PREG_SET_ORDER);
		foreach($matches as $match) {
			$content=str_replace($match[0],"",$content);
		}

		$content=trim($content);

		foreach($validBlocks as $idx => $match) {
			$validBlock=$match[0];
			preg_match_all("~<(pre|code)([^>]*)>(.*)</\\1>~si",$validBlock,$matches,PREG_SET_ORDER);
			$validBlock=str_replace($matches[0][3],htmlentities($matches[0][3]),$validBlock);
			$validBlock=str_replace("<{$matches[0][1]}{$matches[0][2]}>","<pre class=\"prettycode\">",$validBlock);
			$validBlock=str_replace("</{$matches[0][1]}>","</pre>",$validBlock);
			$tagIdentifier="[[".$match[1]."_".($idx+1)."]]";
			$content=str_replace($tagIdentifier,$validBlock,$content);
		}

		return $content;
	}

	/**
	 * Validate an email address.
	 *
	 * @param string $str Email address to validate.
	 * @return bool|string Returns filtered email or false per filter_var behavior.
	 */
	public static function isEmail($str) {
		return filter_var($str, FILTER_VALIDATE_EMAIL);
	}

	/**
	 * Convert a localized formatted number into a float using separators.
	 *
	 * @param string $number Localized number string.
	 * @param int $decimals Number of decimal places expected.
	 * @param string $thou_sep Thousands separator.
	 * @param string $dec_sep Decimal separator.
	 * @return float
	 */
	public static function number_unformat($number,$decimals,$thou_sep,$dec_sep) {
		$number=str_replace("$ ","",$number);
		$number=str_replace("$","",$number);
		$regExp="/".($dec_sep=='.'?'\\':'')."{$dec_sep}([0-9]){{$decimals}}/si";
		if (preg_match($regExp,$number)) {
			list($integer,$decimal)=explode($dec_sep,$number);
			return floatVal(implode("",explode($thou_sep,$integer)).".".$decimal);
		}
		return floatVal($number);
	}

	/**
	 * Simple sprintf-like function using {1}, {2}, etc. placeholders.
	 *
	 * @param string $string Template string with {n} placeholders.
	 * @return string Formatted string.
	 */
	public function sprintf($string) {
		$arg_list = func_get_args();
		$num_args = count($arg_list);

		for($i = 1; $i < $num_args; $i++)
		{
			$string = str_replace('{'.$i.'}', $arg_list[$i], $string);
		}

		return $string;
	}

	/**
	 * Pad a string on the left or right side.
	 *
	 * @param string $string Input string.
	 * @param string $padWith Padding character/string.
	 * @param int $times Number of times to repeat padding.
	 * @param string $side Either "left" or "right".
	 * @return string Padded string.
	 */
	public static function padString($string,$padWith,$times,$side="left") {
		if ($times==0) return $string;
		$retVal=str_repeat($padWith,$times);
		if ($side=="left") return $retVal.$string;
		elseif ($side=="right") return $string.$retVal;
		return $string;
	}

	/**
	 * Convert a dot/slash path into PHP array index notation.
	 *
	 * @param string $path Dot or slash separated path (e.g. 'config.db.host').
	 * @return string Array index notation (e.g. '["config"]["db"]["host"]').
	 */
    public static function pathToIndex($path) {
		$path=implode(".",explode("/",$path));
        $pathParts=explode(".",$path);
        $arrayIndices=[];
		foreach($pathParts as $node) {
			if (is_numeric($node)) {
				$arrayIndices[]="[$node]";
			} else {
				$arrayIndices[]="['" . $node . "']";
			}
		}
        return implode("",$arrayIndices);
    }
	/**
	 * Decode UTF-8 string to ISO-8859-1.
	 * 
	 * Delegates to encodingUtils for PHP 8.1+ compatibility.
	 *
	 * @param string $string UTF-8 encoded string.
	 * @return string ISO-8859-1 encoded string.
	 */
	public static function utf8_decode($string) {
		return encodingUtils::utf8_decode($string);
	}

	/**
	 * Encode ISO-8859-1 string to UTF-8.
	 * 
	 * Delegates to encodingUtils for PHP 8.1+ compatibility.
	 *
	 * @param string $string ISO-8859-1 encoded string.
	 * @return string UTF-8 encoded string.
	 */
	public static function utf8_encode($string) {
		return encodingUtils::utf8_encode($string);
	}

	/**
	 * Decode a base32-encoded string to binary data.
	 *
	 * @param string $inarg Base32 string (A-Z, 2-7).
	 * @return string Decoded binary data.
	 * @throws Exception If input contains invalid characters.
	 */
    public static function base32_decode($inarg) {
        $inarg  = strtoupper($inarg);
        if (!preg_match('/^[A-Z2-7]+$/', $inarg)) {
            throw new Exception('Invalid characters in the base32 string.');
        }
        $n = $j = 0;
        $result = "";
        for ($i=0; $i<strlen($inarg); $i++) {
            $n = $n << 5;           // Each character gets 5 bits
            $c = ord($inarg[$i]);
            $c -= ($c>64) ? 65 : 24;  // A-Z or 2-7
            $n += $c;
            $j += 5;
            if ($j > 7) {
                $j -= 8;
                $result .= chr(($n & (0xFF << $j)) >> $j);
            }
        }
        return $result;
    }
}
