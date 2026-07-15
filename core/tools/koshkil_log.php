<?php
Koshkil::Uses("sys.tools.sanitize");
Koshkil::Uses("sys.tools.utils.numberUtils");
Koshkil::Uses("sys.tools.utils.fileUtils");

/**
 * Logging utility used by the framework.
 *
 * Writes timestamped messages to files under `tmp/logs` and supports
 * different severity helpers (error, debug, info, etc.).
 */
class KoshkilLog {
	/**
	 * Append a log entry to a log file under tmp/logs.
	 * Respects debug level and performs optional masking on $data.
	 *
	 * @param string $logFile Base log file name (without extension).
	 * @param mixed $log Message or data to log.
	 * @param mixed $data Optional context data to include (will be masked according to debug level).
	 * @return void
	 * @throws Exception If logs folder or file are not writable.
	 */
	public static function addLog($logFile,$log,$data=false) {
    
		$debugLevel=intval(Configure::read('Debug.Level','0'));
        if ($debugLevel==0) return;
		$thePath = $_SERVER["DOCUMENT_ROOT"] . Koshkil::getPath('/tmp/logs/'.$logFile.'.log');
		$currentLog = "";
		if(file_exists($thePath)) {
			$currentLog = @file_get_contents($thePath);
		} 
		if (!$currentLog) {
			$currentLog = "";
		}
		if (is_array($log) || is_object($log)) $log=print_r($log,true);
        if ($data) {
            switch ($debugLevel) {
                case 1:
                    $data=Sanitize::mask($data,Sanitize::MASK_PASSWORDS | Sanitize::MASK_FULL_CC);
                    break;
                case 2:
                    $data=Sanitize::mask($data,Sanitize::MASK_PASSWORDS | Sanitize::MASK_CC);
                    break;
                case 3:
                    $data=Sanitize::mask($data,Sanitize::MASK_CC);
                    break;
            }
            $log.=print_r($data,true);
        }

		$logEntry="[" . date("Y-m-d H:i:s", time()) . "] {$log}\n";
		if (!is_writable(dirname($thePath))) {
			throw new Exception('Logs folder is not writable');
			return false;
		}
		if (file_exists($thePath) && !is_writable($thePath)) {
			throw new Exception('Log file {$thePath} is not writable');
			return false;
		}
		$logMaxSize = numberUtils::stringToNumber(Configure::read('Log.MaxSize'));
		if(file_exists($thePath) && (filesize($thePath) + strlen($logEntry)) > $logMaxSize) {
			$keepHistory = Configure::read('Log.KeepHistory');
			if ($keepHistory) {
				$newLogName = fileUtils::rotateFile($thePath, Configure::read('Log.MaxHistory'));
				rename($thePath, $newLogName);
				$currentLog	= "";
			} else {
				$memoryLimit = numberUtils::stringToNumber(ini_get('memory_limit'));
				if ($memoryLimit < $logMaxSize) {
					ini_set('memory_limit',$memoryLimit + $logMaxSize);
				}
				$currentLog = substr(file_get_contents($thePath),-$logMaxSize);
			}
		}
		$currentLog .= $logEntry;
		file_put_contents($thePath, $currentLog);
	}

	/**
	 * Log an error-level message.
	 *
	 * @param string $text Message text.
	 * @param mixed $data Optional context data.
	 * @return void
	 */
	public static function error($text,$data=false) {
		self::addLog('error',$text,$data);
	}

	/**
	 * Check if log file is enabled.
	 *
	 * @param string $file Log file name.
	 * @return bool True if logging is enabled for the specified file.
	 */
	public static function isLogEnabled($file) {
		return true;
	}

	/**
	 * Log a debug-level message.
	 *
	 * @param string $text Message text.
	 * @param mixed $data Optional context data.
	 * @return void
	 */
	public static function debug($text,$data=false) {
		self::addLog('debug',$text,$data);
	}

	/**
	 * Log an info-level message.
	 *
	 * @param string $text Message text.
	 * @param mixed $data Optional context data.
	 * @return void
	 */
	public static function info($text,$data=false) { 
		self::addLog('info',$text,$data);
	}
	
	/**
	 * Log a notice-level message.
	 *
	 * @param string $text Message text.
	 * @param mixed $data Optional context data.
	 * @return void
	 */
	public static function notice($text,$data=false) { 
		self::addLog('notice',$text,$data);
	}

	/**
	 * Log a warning-level message.
	 *
	 * @param string $text Message text.
	 * @param mixed $data Optional context data.
	 * @return void
	 */
	public static function warning($text,$data=false) { 
		self::addLog('warning',$text,$data);
	}

	/**
	 * Log a not-found (404) message.
	 *
	 * @param string $text Message text.
	 * @param mixed $data Optional context data.
	 * @return void
	 */
	public static function notFound($text,$data=false) { 
		self::addLog('not_found',$text,$data);
	}

	/**
	 * Log a detailed debug trace for the last exception object when Debug.Level >= 5.
	 *
	 * @return void
	 */
	public static function logDebugTrace() {
       if (Configure::read('Debug.Level')>=5) {
            $errorLog = [];
            $debugBackTrace = debug_backtrace();
            $actualError = array_pop($debugBackTrace);
            $errorObject = $actualError['args'][0]; 
			if (is_object($errorObject)) {
				$errMessage = $errorObject->getMessage();
				$errFile = $errorObject->getFile();
				$errLine = $errorObject->getLine();
				$errorLog[] = "{$errMessage} ({$errFile}:{$errLine})";
				$seq = 0;
				foreach($errorObject->getTrace() as $seq => $trace) {
					$errorLog[] = "#{$seq} {$trace['file']}({$trace['line']}): {$trace['class']}{$trace['type']}{$trace['function']}";
				}
				$errorLog[]="{main}";
			}
            KoshkilLog::addLog("error", implode("\n",$errorLog)."\n");
        }
    }
}
