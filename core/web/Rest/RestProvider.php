<?php
/**
 * Base REST provider class for REST API implementations.
 *
 * Provides authentication and base functionality for REST endpoints.
 */
class RestProvider {

    /**
     * Plugin name for translations (if API belongs to a plugin)
     * @var string|null
     */
    protected $pluginName = null;

    /**
     * Authenticate the REST request.
     *
     * Override this method to implement authentication logic.
     *
     * @return bool|void Authentication result.
     */
    protected function authenticate() {
        
    }

    /**
     * Get the current API request language.
     *
     * Retrieves the language parameter from the API request.
     *
     * @return string The language code (e.g., 'es', 'en', 'pt')
     */
    protected function getLanguage() {
        $request = Configure::read('Api.Request.Parameters');
        return $request['language'] ?? I18n::getLanguage();
    }

    /**
     * Translate a message for the API response.
     *
     * Uses the current API language to translate the given key.
     *
     * @param string $key Translation key (dot notation, e.g., 'api.error.not_found')
     * @param array $params Parameters for placeholder replacement
     * @param string $domain Translation domain (default: 'api')
     * @return string Translated message
     */
    protected function t($key, $params = [], $domain = 'api') {
        return __($key, $params, $domain, $this->pluginName);
    }

    /**
     * Return a standardized success response.
     *
     * @param mixed $data The data to return
     * @param string|null $message Optional success message key
     * @return array Success response structure
     */
    protected function successResponse($data, $message = null) {
        $response = [
            'status' => 'ok',
            'data' => $data
        ];
        
        if ($message) {
            $response['message'] = $this->t($message);
        }
        
        return $response;
    }

    /**
     * Return a standardized error response.
     *
     * @param string $messageKey Translation key for the error message
     * @param array $params Parameters for the translation
     * @param array $fields Optional array of field names that caused the error
     * @param int $code Optional error code
     * @return array Error response structure
     */
    protected function errorResponse($messageKey, $params = [], $fields = [], $code = null) {
        $response = [
            'status' => 'error',
            'message' => $this->t($messageKey, $params)
        ];
        
        if (!empty($fields)) {
            $response['fields'] = $fields;
        }
        
        if ($code !== null) {
            $response['code'] = $code;
        }
        
        return $response;
    }

    /**
     * Return a fail response (for business logic failures, not errors).
     *
     * @param string $messageKey Translation key for the fail message
     * @param array $params Parameters for the translation
     * @return array Fail response structure
     */
    protected function failResponse($messageKey, $params = []) {
        return [
            'status' => 'fail',
            'message' => $this->t($messageKey, $params)
        ];
    }
    
}