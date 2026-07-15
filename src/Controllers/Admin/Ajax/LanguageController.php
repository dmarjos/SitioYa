<?php
// force commit
Koshkil::uses('com.AdminAjaxController');

Koshkil::uses('sys.tools.imageUtils');
Koshkil::uses('sys.tools.utils.fileUtils');
Koshkil::UsesModel("users_uploads");


class LanguageController extends AdminAjaxController {

    /**
     * Change the user's active language
     * Sets the language in session and returns success/failure
     */
    public function changeLanguage() {
        $language = $this->Request->language;
        
        if (empty($language)) {
            $this->jsonize([
                'status' => 'error',
                'message' => 'Language must be specified'
            ]);
            return;
        }
        
        // Validate language is in allowed list
        $allowedLanguages = I18n::getAvailableLanguages();
        if (!in_array($language, $allowedLanguages)) {
            $this->jsonize([
                'status' => 'error',
                'message' => 'Invalid language'
            ]);
            return;
        }
        
        // Set language in session
        $this->Session->write('Language.abbreviature', $language);
        I18n::setLanguage($language);
        
        $this->jsonize([
            'status' => 'ok',
            'message' => 'Language changed successfully',
            'language' => $language
        ]);
    }

}
