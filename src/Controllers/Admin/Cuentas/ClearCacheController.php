<?php
Koshkil::Uses('com.AdminSuperController');

class ClearCacheController extends AdminSuperController {

    public function index() {
        $this->usuario->deleteFtp('app/tmp/cache/crm.cache');
        $this->Request->redirect('/admin');
    }

}
