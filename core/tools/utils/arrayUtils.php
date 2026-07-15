<?php
Koshkil::uses('sys.tools.utils.encodingUtils');
/**
 * Array utility helpers.
 *
 * Small collection of array helper functions used across the codebase.
 */
class arrayUtils {

	/**
	 * Recursively UTF-8 encode strings in an array or object.
	 *
	 * @param array|object $array Array or object to encode.
	 * @param bool $cdata Whether to use CDATA wrapping (currently unused).
	 * @return array|object Encoded result.
	 */
	public static function utf8_encode($array = [], $cdata = true) {
		return encodingUtils::array_utf8_encode($array, $cdata);
	}
	
	/**
	 * Recursively sanitize strings in an array or object.
	 *
	 * @param array|object $array Array or object to sanitize.
	 * @param bool $cdata Whether to use CDATA wrapping (currently unused).
	 * @return array|object Sanitized result.
	 */
	public static function sanitizeStrings($array = [], $cdata = true) {
		foreach ( $array as $key => $value ) {
			if (is_array ( $value ) || is_object ( $value )) {
				$array [$key] = self::sanitizeStrings ( $value, $cdata );
			} else {
				/*
				 * $entitied=htmlentities($value);
				 * if ($value!=$entitied)
				 * $value=($cdata?["@cdata"=>htmlentities($value]):stringUtils::utf8_encode($value));
				 */
				$array [$key] = self::sanitizeStrings($value);
			}
		}
		
		return $array;
	}

	/**
	 * Deep merge two associative arrays preserving nested structures.
	 *
	 * @param array $array1 Base array.
	 * @param array $array2 Array to merge into base.
	 * @return array Merged result.
	 * @throws Exception If parameters are not arrays.
	 */
	public static function deepMerge($array1,$array2) {
		if(!is_array($array1) || !is_array($array2)) {
			throw new Exception('arrayUtils::DeepMerge required 2 arrays');
		}
		$retVal=$array1;
		foreach($array2 as $key => $value) {
			if (is_array($value) && isset($retVal[$key]) && is_array($retVal[$key])) {
				$retVal[$key]=self::deepMerge($retVal[$key], $value);
			} else {
				$retVal[$key]=$value;
			}
		}
		return $retVal;
	}

	/**
	 * Build a flat query array suitable for cURL from nested arrays/objects.
	 *
	 * @param array|object $arrays Source data.
	 * @param array $retVal Accumulator for recursive calls.
	 * @param string|null $prefix Key prefix used for nested values.
	 * @return array Flattened key=>value pairs for query.
	 */
	public static function buildQueryForCurl( $arrays, $retVal=[], $prefix = null ) {

		if ( is_object( $arrays ) ) {
			$arrays = get_object_vars( $arrays );
		}
	
		foreach ( $arrays AS $key => $value ) {
			$k = isset( $prefix ) ? $prefix . '[' . $key . ']' : $key;
			if ( is_array($value) || is_object($value)  ) {
				$retVal=self::buildQueryForCurl( $value, $retVal, $k );
			} else {
				$retVal[$k] = $value;
			}
		}

		return $retVal;
	}
}