<?php
Koshkil::Uses ( "sys.web.TWidget" );
class TScripts extends TWidget {

    public function run() {
        $this->view->assign("usuario",Koshkil::$controller->usuario);
    }
}
