<?php
/**
 * UTF-8 encoding utilities.
 * 
 * Replaces deprecated utf8_encode/utf8_decode functions removed in PHP 8.1+.
 * Uses mb_convert_encoding() for character set conversions.
 *
 * @package    Koshkil
 * @subpackage Tools.Utils
 */
class encodingUtils {
	
	/**
	 * Convert ISO-8859-1 to UTF-8 (replaces utf8_encode)
	 * 
	 * @param mixed $string Input value (typically string in ISO-8859-1)
	 * @return mixed UTF-8 encoded string or original value if not string
	 */
	public static function utf8_encode($string) {
		if (!is_string($string)) {
			return $string;
		}
		return mb_convert_encoding($string, 'UTF-8', 'ISO-8859-1');
	}
	
	/**
	 * Convert UTF-8 to ISO-8859-1 (replaces utf8_decode)
	 * 
	 * @param mixed $string Input value (typically string in UTF-8)
	 * @return mixed ISO-8859-1 encoded string or original value if not string
	 */
	public static function utf8_decode($string) {
		if (!is_string($string)) {
			return $string;
		}
		return mb_convert_encoding($string, 'ISO-8859-1', 'UTF-8');
	}
	
	/**
	 * Recursively encode array values to UTF-8
	 * 
	 * @param mixed $array Input array or value
	 * @param bool $cdata Whether to wrap values in CDATA (unused, for compatibility)
	 * @return mixed UTF-8 encoded array or value
	 */
	public static function array_utf8_encode($array = [], $cdata = true) {
		if (!is_array($array)) {
			if (is_string($array)) {
				return self::utf8_encode($array);
			}
			return $array;
		}
		
		foreach ($array as $key => $value) {
			if (is_array($value)) {
				$array[$key] = self::array_utf8_encode($value, $cdata);
			} else if (is_string($value)) {
				$array[$key] = self::utf8_encode($value);
			}
		}
		return $array;
	}
	
	/**
	 * Check if mbstring extension is available
	 * 
	 * @return bool True if mbstring functions are available
	 */
	public static function hasMbString() {
		return function_exists('mb_convert_encoding');
	}
}
