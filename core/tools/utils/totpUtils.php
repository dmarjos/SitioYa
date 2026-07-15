<?php
Koshkil::uses('sys.tools.utils.stringUtils');
/**
 * RFC 6238 implementation based on jds13 (Jonathan) class on GitHub
 *
 * source: https://github.com/jds13/RFC6238-PHP/blob/master/RFC6238.php
 */
class totpUtils {

    public const TIME_STEP = 30;
    public const TIME_WINDOW = 2;
    public const TOKEN_LENGTH = 6;
    public const TOKEN_CEILING = 1000000;

    /**
     * Return current TOTP timestamp counter.
     *
     * @return int
     */
    public static function Timestamp() {
        return floor(microtime(true)/self::TIME_STEP);
    }

    /**
     * Generate an HOTP/TOTP token from a secret and counter.
     *
     * @param string $secretKey Binary secret key.
     * @param int $timeval Counter or timestamp value.
     * @return string Zero-padded token string.
     */
    public static function oath_hotp($secretKey, $timeval) {
        if (strlen($secretKey) < 8) {
            throw new Exception('Secret key must contain at least 16 base 32 characters');
        }
        $bTimeval = pack('N*', 0) . pack('N*', $timeval);    // Timeval must be 64-bit int
        $hash = hash_hmac ('sha1', $bTimeval, $secretKey, true);
        $offset = ord($hash[19]) & 0xf;
        $token =
           ((ord($hash[$offset+0]) & 0x7f) << 24 ) |
           ((ord($hash[$offset+1]) & 0xff) << 16 ) |
           ((ord($hash[$offset+2]) & 0xff) << 8 ) |
           ( ord($hash[$offset+3]) & 0xff) ;
        while($token>self::TOKEN_CEILING) {
            $token -= self::TOKEN_CEILING;
        }
        return str_pad($token, self::TOKEN_LENGTH, '0', STR_PAD_LEFT);
    }
    
    /**
     * Verify a provided token against a secret string within the allowed time window.
     *
     * @param string $str Input string used to derive secret key.
     * @param string $testkey Token to verify.
     * @return bool True when token is valid.
     */
    public static function verifyKey($str, $testkey) {
        $tStamp = self::TimeStamp();
        $secretKey = self::secretKey($str);
        $bSecretKey = stringUtils::base32_decode($secretKey);
        for ($ts=-self::TIME_WINDOW; $ts<=self::TIME_WINDOW; $ts++) {
            if (self::oath_hotp($bSecretKey, $tStamp+$ts) == $testkey)  {
                return true;
            }
        }
        return false;
    }

    /**
     * Derive a deterministic secret key from an input string and remote IP.
     *
     * @param string $str Optional extra entropy string.
     * @return string Base32-like secret key string.
     */
    public static function secretKey($str) {
        $myip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];
        if ($str) {
            $myip.="_".$str;
        }
        $shash = hash('sha256', 'fwb~$_,xw'.$myip);
        $UserSecretKey = strtolower(substr($shash,0,32));
        $UserSecretKey = str_replace(['0','1','8','9'],['g','q','o','l'],$UserSecretKey);
        return $UserSecretKey; 
    }
}