<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::uses('sessions');

class LogoutUsersController extends AdminSuperController {

    public function index() {
        TMSessions::where('id','<>',$this->Session->sessionId())->delete();
        $this->Request->redirect('/admin');
    }

}
