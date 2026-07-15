<?php
function smarty_function_call_method($params, $template) {
    $method=$params["name"];
    return call_user_func([Koshkil::$controller,$method],$params);
}
