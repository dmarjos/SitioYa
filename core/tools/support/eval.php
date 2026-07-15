<?php
Koshkil::Uses('sys.tools.utils.fileUtils');

/**
 * Provides safe-ish PHP code evaluation by executing code in temporary files.
 *
 * WARNING: Use only with trusted code as this executes arbitrary PHP.
 */
class EvalCode {

    /**
     * Evaluate a snippet of PHP code in a temporary file and return defined variables.
     *
     * WARNING: This executes arbitrary PHP code; use only with trusted input.
     *
     * @param string $code PHP code snippet (without opening <?php tag).
     * @return array Array of variables defined by the executed code.
     */
    public static function _eval($code) {
        $sysTmpDir=fileUtils::getTempDir();
        $tmpfname = tempnam($sysTmpDir, "fakeEval");
        $handle = fopen($tmpfname, "w+");
        $phpCode="<?php\n" . $code.";";
        fwrite($handle, $phpCode);
        fclose($handle);
        include $tmpfname;
        unlink($tmpfname);
        unset($tmpfname,$handle,$code,$phpCode);
        return get_defined_vars();
    }
}
