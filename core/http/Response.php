<?php 
Koshkil::uses('sys.web.View');
/**
 * HTTP response object used by controllers.
 *
 * Holds status, headers and body content and is capable of rendering the
 * response using the framework `View`/Smarty templates or sending file
 * attachments as downloads.
 */
class Response {
    
    /**
     * HTTP status code.
     *
     * @var int
     */
    private $statusCode=200;

    /**
     * Response MIME type.
     *
     * @var string
     */
    private $mimeType="text/html";

    /**
     * Response message.
     *
     * @var string
     */
    private $message="Ok";

    /**
     * Response body content.
     *
     * @var string
     */
    private $body='';

    /**
     * Filename for file download responses.
     *
     * @var string|false
     */
    private $withFile=false;

    /**
     * Set HTTP status code.
     *
     * @param int $statusCode HTTP status code.
     * @return void
     */
    public function setCode($statusCode) {
        $this->statusCode=$statusCode;
    }
    
    /**
     * Get HTTP status code.
     *
     * @return int Status code.
     */
    public function getCode() {
        return $this->statusCode;
    }
    
    /**
     * Set response message.
     *
     * @param string $message Response message.
     * @return void
     */
    public function setMessage($message) {
        $this->message=$message;
    }
    
    /**
     * Get response message.
     *
     * @return string Response message.
     */
    public function getMessage() {
        return $this->message;
    }

    /**
     * Set response body content.
     *
     * @param string $body Body content.
     * @return void
     */
    public function setBody($body) {
        $this->body=$body;
    }

    /**
     * Get response body content.
     *
     * @return string Body content.
     */
    public function getBody() {
        return $this->body;
    }

    /**
     * Set response MIME type.
     *
     * @param string $mimeType MIME type.
     * @return void
     */
    public function setMimeType($mimeType) {
        $this->mimeType=$mimeType;
    }

    /**
     * Get response MIME type.
     *
     * @return string MIME type.
     */
    public function getMimeType() {
        return $this->mimeType;
    }

    /**
     * Set response as file download.
     *
     * @param string $name Download filename.
     * @return void
     */
    public function asFile($name) {
        $this->withFile=$name;
    }

    /**
     * Render the response (send headers and body).
     *
     * @param bool $die Whether to terminate execution after rendering (default: false).
     * @return void
     */
    public function render($die=false) {
        header('Content-Type: '.$this->mimeType);
        if($this->body && !$this->withFile) {
            die($this->body);
        }
        switch($this->statusCode) {
            case 500: $template="error/error500"; KoshkilLog::logDebugTrace(); Configure::write('ignorePlugin', true); break;
            case 404: $template="error/error404"; Configure::write('ignorePlugin', true); break;
            case 200: 
                if(!$this->withFile) {
                    $template=strtolower(Koshkil::$controller->getTemplateName());
                } else {
                    header("Content-disposition: attachment; filename=\"{$this->withFile}\"");
                    header("Content-Length: ".strlen($this->body));
//                    header('Connection: close');
                    die($this->body);
                }
                break;
            default: $template="error/error4xx"; break;
        }
        $view=new View();
        $view->Smarty->assign('Response',$this);
        $view->render($template.'.tpl');
        if($die) die();
    }
}