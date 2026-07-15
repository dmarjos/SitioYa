<?php
/**
 * I18n Helper Functions
 * 
 * Global helper functions for easy translation access throughout the application.
 * These functions provide convenient shortcuts to the I18n class methods.
 * 
 * @package    Koshkil
 * @subpackage Tools
 * @author     Koshkil Framework
 * @copyright  Copyright (c) 2026
 */

if (!function_exists('__')) {
    /**
     * Translate a string
     * 
     * Main translation function. Translates a key using the current language.
     * Supports dot notation for nested keys and parameter replacement.
     * 
     * Usage:
     *   __('common.save')
     *   __('errors.not_found')
     *   __('user.greeting', ['name' => 'John'])
     *   __('messages.welcome', [], 'common', 'deportes')
     * 
     * @param string $key Translation key (supports dot notation)
     * @param array $params Parameters to replace in translation (e.g., ['name' => 'value'])
     * @param string $domain Translation domain/file (default: 'common')
     * @param string|null $plugin Plugin name for plugin-specific translations
     * @return string Translated string or key if translation not found
     */
    function __($key, $params = [], $domain = 'common', $plugin = null) {
        return I18n::translate($key, $params, $domain, $plugin);
    }
}

if (!function_exists('__d')) {
    /**
     * Translate from specific domain
     * 
     * Translate a string from a specific translation domain/file.
     * Useful when you want to explicitly specify the translation file.
     * 
     * Usage:
     *   __d('validation', 'required_field')
     *   __d('api', 'torneos.not_found')
     * 
     * @param string $domain Translation domain/file
     * @param string $key Translation key
     * @param array $params Parameters to replace in translation
     * @return string Translated string
     */
    function __d($domain, $key, $params = []) {
        return I18n::translate($key, $params, $domain);
    }
}

if (!function_exists('__n')) {
    /**
     * Handle pluralization
     * 
     * Translates a string with support for singular/plural forms based on count.
     * 
     * Usage:
     *   __n('common.one_item', 'common.many_items', $count)
     *   __n('user.one_result', 'user.many_results', 5, ['count' => 5])
     * 
     * @param string $singular Translation key for singular form
     * @param string $plural Translation key for plural form
     * @param int $count The count to determine singular or plural
     * @param array $params Additional parameters (count is automatically added)
     * @param string $domain Translation domain (default: 'common')
     * @return string Translated string
     */
    function __n($singular, $plural, $count, $params = [], $domain = 'common') {
        return I18n::plural($singular, $plural, $count, $params, $domain);
    }
}

if (!function_exists('__x')) {
    /**
     * Translate with context
     * 
     * Translates a string with additional context information.
     * Context helps disambiguate the same word used in different contexts.
     * 
     * Usage:
     *   __x('navigation', 'menu.home')  // "Home" in navigation context
     *   __x('baseball', 'menu.home')    // "Home" in baseball context
     * 
     * @param string $context Context identifier
     * @param string $key Translation key
     * @param array $params Parameters to replace in translation
     * @param string $domain Translation domain
     * @return string Translated string
     */
    function __x($context, $key, $params = [], $domain = 'common') {
        // Try context-specific key first
        $contextKey = $context . '.' . $key;
        $translation = I18n::translate($contextKey, $params, $domain);
        
        // If context-specific not found, fall back to regular key
        if ($translation === $contextKey) {
            return I18n::translate($key, $params, $domain);
        }
        
        return $translation;
    }
}

if (!function_exists('i18n_set_language')) {
    /**
     * Set the current language
     * 
     * Changes the active language for translations.
     * 
     * Usage:
     *   i18n_set_language('en')
     *   i18n_set_language('es')
     * 
     * @param string $language Language code (e.g., 'es', 'en', 'pt')
     * @return bool True if language was set successfully, false otherwise
     */
    function i18n_set_language($language) {
        return I18n::setLanguage($language);
    }
}

if (!function_exists('i18n_get_language')) {
    /**
     * Get the current language
     * 
     * Returns the currently active language code.
     * 
     * Usage:
     *   $lang = i18n_get_language(); // Returns 'es', 'en', etc.
     * 
     * @return string Current language code
     */
    function i18n_get_language() {
        return I18n::getLanguage();
    }
}

if (!function_exists('i18n_load_plugin')) {
    /**
     * Load plugin translations
     * 
     * Loads translation files for a specific plugin.
     * 
     * Usage:
     *   i18n_load_plugin('deportes')
     *   i18n_load_plugin('arca', ['messages', 'errors'])
     * 
     * @param string $plugin Plugin name
     * @param array $domains Specific domains to load (empty = all)
     * @return bool True if loaded successfully
     */
    function i18n_load_plugin($plugin, $domains = []) {
        return I18n::loadPlugin($plugin, $domains);
    }
}

if (!function_exists('i18n_get_missing_keys')) {
    /**
     * Get missing translation keys
     * 
     * Returns an array of translation keys that were requested but not found.
     * Useful for debugging and identifying missing translations.
     * 
     * Usage:
     *   $missing = i18n_get_missing_keys();
     * 
     * @return array Array of missing translation keys
     */
    function i18n_get_missing_keys() {
        return I18n::getMissingKeys();
    }
}
