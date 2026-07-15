<?php
/**
 * Number utility helpers.
 */
class numberUtils {

    /**
     * Convert a human-readable size string (e.g. '2M', '512k') to bytes.
     *
     * @param string|int $number Human-readable size or numeric value.
     * @return int Number of bytes.
     */
    public static function stringToNumber($number) {
        preg_match_all("/([0-9\.]*)([bkmgt])/si",$number,$matches,PREG_SET_ORDER);
        if ($matches) {
            $number=floatVal($matches[0][1]);
            $factor=strtolower($matches[0][2]);
        } else {
            $number=intval($number);
            $factor="b";
        }
        switch($factor) {
            case "k": $number*=1024; break;
            case "m": $number*=1048576; break;
            case "g": $number*=1024*1048576; break;
            case "t": $number*=1048576*1048576; break;
            default: break;
        }
        return $number;
    }

    /**
     * Convert a byte count into a string with the provided factor suffix.
     *
     * @param int $number Number of bytes.
     * @param string $factor Single-letter factor (k,m,g,t).
     * @return string Converted value with factor suffix.
     */
    public static function numberToString($number,$factor) {
        switch(strtolower($factor)) {
            case "k": $number=floor($number/1024); break;
            case "m": $number=floor($number/1048576); break;
            case "g": $number=floor($number/(1024*1048576)); break;
            case "t": $number=floor($number/(1048576*1048576)); break;
            default: break;
        }
        return $number.strtoupper($factor);
    }
}

