<?php
Koshkil::Uses('com.AdminSuperController');
Koshkil::Uses("com.admin.PanelAdmin");
Koshkil::usesModel('opciones.opciones');

class SwitchLoginController extends AdminSuperController {

    protected $roles=['Superusuario','Administrador','Subusuarios'];

    public function index() {
        $enabledLogin = TMOpciones::where('usr_codigo',0)
            ->where('opc_variable','login_status')
            ->first();

        $enabled = !$enabledLogin ? true :  ($enabledLogin->opc_value == 1);

        if (!$enabledLogin) {
            TMOpciones::createWithUser([
                'usr_codigo' => 0,
                'opc_value' => $enabled ? 0 : 1,
                'opc_variable' => 'login_status',
            ]);
        } else {
            $enabledLogin->fill([
                'opc_value' => $enabled ? 0 : 1,
            ])->update();
        }

        $this->Request->redirect('/admin');
    }
}