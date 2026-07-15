<?php
/**
 * Smarty Block: Translation (trans)
 * 
 * Block version of translation function. Useful for translating longer text
 * or when you want to use the translation key as the default text.
 * 
 * Basic usage:
 *   {trans}common.welcome_message{/trans}
 * 
 * With domain:
 *   {trans domain='validation'}required_field{/trans}
 * 
 * With parameters:
 *   {trans domain='user' name='John' age=25}
 *     user.full_description
 *   {/trans}
 * 
 * Using content as fallback (if key not found, uses block content):
 *   {trans key='custom.message' fallback=true}
 *     This is the default message if translation not found
 *   {/trans}
 * 
 * @param array $params Block parameters
 * @param string $content Block content (translation key or fallback text)
 * @param object $template Smarty template object
 * @param bool $repeat Repeat flag (Smarty internal)
 * @return string Translated string
 */
function smarty_block_trans($params, $content, $template, &$repeat) {
    // Only process on closing tag
    if ($repeat) {
        return;
    }
    
    // Get content (the translation key or text)
    if ($content === null || $content === '') {
        return '';
    }
    
    // Extract special parameters
    $key = $params['key'] ?? trim($content);
    $domain = $params['domain'] ?? 'common';
    $fallback = $params['fallback'] ?? false;
    $assign = $params['assign'] ?? null;
    
    // Remove special parameters from params array
    unset($params['key'], $params['domain'], $params['fallback'], $params['assign']);
    
    // Remaining params are translation parameters
    $translationParams = $params;
    
    // Get translation
    $result = __($key, $translationParams, $domain);
    
    // If translation not found and fallback enabled, use content
    if ($fallback && $result === $key && $content !== $key) {
        $result = $content;
        
        // Replace parameters in fallback content
        foreach ($translationParams as $param => $value) {
            $result = str_replace('{' . $param . '}', $value, $result);
        }
    }
    
    // Assign to variable or return
    if ($assign) {
        $template->assign($assign, $result);
        return '';
    }
    
    return $result;
}
