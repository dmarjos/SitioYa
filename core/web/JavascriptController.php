<?php
Koshkil::Uses('sys.web.Controller');

/**
 * Controller for handling JavaScript responses.
 *
 * Extends the base Controller class and sets JavaScript as the response MIME type.
 */
class JavascriptController extends Controller {

    /**
     * Get the Response object with JavaScript MIME type.
     *
     * @return Response The response object configured for JavaScript.
     */
    public function getResponse() {
        $this->Response->setMimeType('text/javascript');
        return $this->Response;
    }

}