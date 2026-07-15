<?php
/**
 * HTML helper utilities.
 */
class htmlUtils {

	/**
	 * Parse HTML tag attributes from a string.
	 *
	 * @param string $strParameters Attribute string (e.g. 'class="foo" id="bar"').
	 * @return array Associative array of lowercase attribute names to values.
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
	 * Parse an HTML tag into components (tag name and attributes).
	 *
	 * @param string $html HTML tag string.
	 * @return array|null Array with 'tag' and 'attributes' keys or null if no match.
	 */
    public static function parseTag($html) {
        preg_match_all("/<([a-z0-9]*)([^>]*)>/si",$html,$matches,PREG_SET_ORDER);
        $retVal=[];
		if ($matches) {
			$match=$matches[0];
			$tagParams=self::getTagParameters($match[2]);
            $retVal["tag"]=$match[1];
            $retVal["attributes"]=$tagParams;

            return $retVal;
		}
    }
}
