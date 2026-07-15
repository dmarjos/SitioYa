<?php
Koshkil::uses('com.AdminJavascriptController');
class PermissionsController extends AdminJavascriptController {

    public function javascript() {
        $permissions=[
            'roles'=>$this->usuario->getRoles(),
            'rules'=>$this->usuario->getPermissions()
        ];
        $js='$.extend($.koshkilJS.acl,{'."\n\t".'permissions:'.json_encode($permissions,JSON_PRETTY_PRINT)."\n".'})';
        $this->Response->setBody($js);
    }

}