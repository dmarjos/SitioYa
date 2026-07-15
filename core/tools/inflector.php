<?php
Koshkil::uses('sys.tools.utils.stringUtils');
/**
 * Text inflection helpers (camelize, pluralize, singularize).
 */
class Inflector extends stringUtils {
    /**
     * Convert strings with separators to CamelCase.
     *
     * @param string $string Input string containing words separated by - or _.
     * @param bool $trueCamelize When true, lower-case the first segment.
     * @return string Camelized string.
     */
    public static function camelize($string,$trueCamelize=false) {
        $parts=explode(" ",ucwords(implode(" ",preg_split("/[\-_]/",$string))));
        if($trueCamelize) {
            $parts[0]=strtolower($parts[0]);
        }
        return implode("",$parts);
    }

    /**
     * Convert CamelCase to spaced words.
     *
     * @param string $input CamelCase string.
     * @return string Human readable string with spaces.
     */
    public static function deCamelize($input) {
        $string = ltrim(strtolower(preg_replace('/[A-Z]/', '_$0', $input)), '_');
        $parts = explode("_", $string);
        foreach($parts as $idx => $part) {
            $parts[$idx] = ucwords(strtolower($part));
        }
        return implode(" ",$parts);
    }

    /**
     * Very small pluralization helper for Spanish-like words.
     *
     * @param string $word Word to pluralize.
     * @return string Plural form.
     */
    public static function pluralize($word) {
        $lastLetter = strtolower(substr($word,-1));
        if (in_array($lastLetter, ['a','e','i','o','u'])) {
            return $word."s";
        } else if ($lastLetter == "z") {
            return substr($word, 0, -1)."ces";
        } else {
            return $word."es";
        }
    }

    /**
     * Very small singularization helper for Spanish-like words.
     *
     * @param string $word Word to singularize.
     * @return string Singular form.
     */
    public static function singularize($word) {
        if (substr(strtolower($word), -3) == "ces") {
            return substr($word,0 , -3)."z";
        } else if (substr($word, -2) == "es" && !in_array($word[-3], ['a','e','i','o','u'])) {
            return substr($word, 0, -2);
        } else {
            return substr($word, 0, -1);
        }
    }
}
