<?php
Koshkil::Uses('sys.web.Controller');

/**
 * Exception renderer class
 * 
 * Handles exception and error rendering, sets up error handlers and manages
 * fatal error handling for the application
 */
class ExceptionRenderer {

    /**
     * Previous error handler reference.
     *
     * @var callable|null
     */
    private static $oldErrorHandler;

    /**
     * Previous shutdown function reference.
     *
     * @var callable|null
     */
    private static $oldShutdownFunction;

    /**
     * Previous exception handler reference.
     *
     * @var callable|null
     */
    private static $oldExceptionHandler;

    /**
     * Initialize the exception renderer
     * 
     * Sets up custom error, exception and shutdown handlers
     * 
     * @return void
     */
    public static function initExceptionRenderer() {
        self::$oldErrorHandler=set_error_handler(['ExceptionRenderer','errorHandler']);
        self::$oldExceptionHandler=set_exception_handler(['ExceptionRenderer','exceptionHandler']);
        self::$oldShutdownFunction=register_shutdown_function(['ExceptionRenderer','fatalHandler']);
    }
    
    /**
     * Handle fatal errors
     * 
     * Catches fatal errors at shutdown and renders them appropriately
     * 
     * @return void
     */
    public static function fatalHandler() {
        $lastError=error_get_last();
        if (!$lastError || !(error_reporting() & $lastError['type'])) {
            // This error code is not included in error_reporting
            return;
        }

        Route::ignorePlugin();
        $dummyController=new Controller();
        $dummyController->Response->setCode(500);
        KoshkilLog::error('Error: ', $lastError['message'].' in file '.$lastError['file']." (line {$lastError['line']})");
        $dummyController->set([
            'lastError'=>$lastError
        ]);
        $dummyController->Response->setMessage($lastError['message']);
        $dummyController->Response->render(true);
        KoshkilLog::logDebugTrace();
    }

    /**
     * Handle PHP errors
     * 
     * Converts PHP errors to log entries based on error type
     * 
     * @param int $errno Error number
     * @param string $errstr Error message
     * @param string $errfile File where error occurred
     * @param int $errline Line number where error occurred
     * @return void
     */
    public static function errorHandler($errno, $errstr, $errfile, $errline) {
        if (!is_numeric($errno) || !(error_reporting() & $errno)) {
            // This error code is not included in error_reporting
            return;
        }
        switch($errno) {
            case E_WARNING:
            case E_CORE_WARNING:
            case E_USER_WARNING:
                KoshkilLog::warning('Warning: ', $errstr.' in file '.$errfile." (line {$errline})"); 
                break;
            case E_NOTICE:
            case E_USER_NOTICE:
                KoshkilLog::notice('Notice: ', $errstr.' in file '.$errfile." (line {$errline})"); 
                break;
            default: 
                KoshkilLog::error('Error: ', $errstr.' in file '.$errfile." (line {$errline})");
                break;
        }
        
    }

    /**
     * Handle uncaught exceptions
     * 
     * Catches uncaught exceptions and renders them with appropriate HTTP response
     * 
     * @param Exception $exception The uncaught exception
     * @return void
     */
    public static function exceptionHandler($exception) {
        $lastError=error_get_last();
        if(!$lastError) {
            $lastError=[
                'type'=>$exception->getCode(),
                'message'=>$exception->getMessage(),
                'file'=>$exception->getFile(),
                'line'=>$exception->getLine(),
            ];
        }
        self::errorHandler($lastError['type'],$lastError['message'],$lastError['file'],$lastError['line']);
        if (!is_numeric($lastError['type']) || ($lastError['type']!==0 && !(error_reporting() & $lastError['type']))) {
            // This error code is not included in error_reporting
            return;
        }
        Route::ignorePlugin();        
        $dummyController=ActionDispatcher::getController([
            'skipSession' => true
        ]);
        $dummyController->Response->setCode(500);
        $lastError['message']=$exception->getMessage();
        $dummyController->set([
            'lastError'=>$lastError
        ]);
        $dummyController->Response->setMessage($lastError['message']);
        $dummyController->Response->render(true);
        KoshkilLog::logDebugTrace();
   }
}