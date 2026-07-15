<?php
/**
 * Smarty Modifier: Translation (t)
 * 
 * Translates a translation key using the I18n system.
 * 
 * Simple usage:
 *   {'common.save'|t}
 *   {'errors.not_found'|t}
 * 
 * With domain:
 *   {'required_field'|t:'validation'}
 * 
 * With parameters (Note: parameters passed as JSON string):
 *   {'user.greeting'|t:'common':'{\"name\":\"John\"}'}
 *
 * With plugin:
 *   {'new_gallery'|t:'views':'':'imagenes'}
 *
 * @param string $key Translation key (supports dot notation)
 * @param string $domain Translation domain (default: 'common')
 * @param string $paramsJson JSON string of parameters (optional)
 * @param string|null $plugin Plugin name for plugin-specific translations (optional)
 * @return string Translated string
 */
function smarty_modifier_t($key, $domain = 'common', $paramsJson = null, $plugin = null) {
    // Handle empty key
    if (empty($key)) {
        return '';
    }
    
    // Parse parameters if provided
    $params = [];
    if ($paramsJson !== null && is_string($paramsJson)) {
        $decoded = json_decode($paramsJson, true);
        if (is_array($decoded)) {
            $params = $decoded;
        }
    }
    
    // Use the global translation function
    return __($key, $params, $domain, $plugin);
}
