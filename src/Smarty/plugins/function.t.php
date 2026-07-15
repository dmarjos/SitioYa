<?php
/**
 * Smarty Function: Translation (t)
 * 
 * Translates a translation key using the I18n system.
 * This function version is more flexible for passing parameters.
 * 
 * Basic usage:
 *   {t key='common.save'}
 *   {t key='errors.not_found'}
 * 
 * With domain:
 *   {t key='required_field' domain='validation'}
 * 
 * With parameters:
 *   {t key='user.greeting' name='John' age=25}
 *   {t key='errors.record_not_found' type='Usuario'}
 * 
 * With domain and parameters:
 *   {t key='invalid_type' domain='api' types='SF, SM, DF, DM'}
 * 
 * Special parameters (reserved):
 *   - key: Translation key (required)
 *   - domain: Translation domain (default: 'common')
 *   - plugin: Plugin name for plugin-specific translations (optional)
 *   - assign: Assign result to template variable instead of outputting
 *
 * @param array $params Parameters from Smarty template
 * @param object $template Smarty template object
 * @return string Translated string (or empty if assigned to variable)
 */
function smarty_function_t($params, $template) {
    // Extract special parameters
    $key = $params['key'] ?? '';
    $domain = $params['domain'] ?? 'common';
    $plugin = $params['plugin'] ?? null;
    $assign = $params['assign'] ?? null;
    
    // Handle empty key
    if (empty($key)) {
        if ($assign) {
            $template->assign($assign, '');
            return '';
        }
        return '';
    }
    
    // Remove special parameters from params array
    unset($params['key'], $params['domain'], $params['plugin'], $params['assign']);
    
    // Remaining params are translation parameters
    $translationParams = $params;
    
    // Get translation using global helper function
    $result = __($key, $translationParams, $domain, $plugin);
    
    // Assign to variable or return
    if ($assign) {
        $template->assign($assign, $result);
        return '';
    }
    
    return $result;
}
