<?php
Koshkil::Uses ( "sys.web.TWidget" );
class TAdjuntos extends TWidget {

    public function run() {
        $this->view->assign("usuario",Koshkil::$controller->usuario);
    }
    
}
