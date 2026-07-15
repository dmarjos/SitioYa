<?php
/**
 * Smarty plugin to execute PHP code
 *
 * @package Smarty
 * @subpackage PluginsBlock
 * @author Uwe Tews
 */

/**
 * Smarty {php}{/php} block plugin
 *
 * @param array $params Block parameters (roles, rules, plugin)
 * @param string $content contents of the block
 * @param object $template template object
 * @param boolean $ &$repeat repeat flag
 * @return string content re-formatted
 */
function smarty_block_rule_or_role($params, $content, $template, &$repeat)
{
    if (!Koshkil::$controller->usuario) return "";
    if (empty($params["roles"]) && !empty($params["role"])) $params["roles"]=$params["role"];
    if (empty($params["rules"]) && !empty($params["rule"])) $params["rules"]=$params["rule"];
    
    // Get plugin context if provided
    $plugin = !empty($params["plugin"]) ? $params["plugin"] : null;
    
    if (!empty($params["roles"]) && !empty($params["rules"])) {
        // Note: hasRoleOrRule doesn't support plugin parameter yet
        // For now it will use the current route's plugin context
        $showContent=Koshkil::$controller->usuario->hasRoleOrRule($params["roles"],$params["rules"]);
    } else if (!empty($params["rules"])) {
        // Pass plugin context to permission check if provided
        if ($plugin) {
            $rules = is_array($params["rules"]) ? $params["rules"] : explode("|", $params["rules"]);
            $showContent = true;
            foreach($rules as $rule) {
                if (!Koshkil::$controller->usuario->checkRule($rule, $plugin)) {
                    $showContent = false;
                    break;
                }
            }
        } else {
            $showContent=Koshkil::$controller->usuario->hasRules($params["rules"]);
        }
    } else {
        $showContent=true;
    }

    if ($showContent)
        return $content;
    else {
        return "";
    }
}

?>
