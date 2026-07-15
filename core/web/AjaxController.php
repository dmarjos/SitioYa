<?php
Koshkil::uses('sys.web.Controller');

/**
 * Controller for handling AJAX requests.
 *
 * Extends the base Controller class and sets JSON as the default response MIME type.
 */
class AjaxController extends Controller {

    /**
     * AjaxController constructor.
     *
     * Sets the response MIME type to JSON.
     *
     * @return void
     */
    public function __construct() {
        parent::__construct();
        $this->Response->setMimeType('text/json');
    }
    
    /**
     * Get the Response object with JSON MIME type.
     *
     * @return Response The response object configured for JSON.
     */
    public function getResponse() {
        $this->Response->setMimeType('text/json');
        return $this->Response;
    }

}