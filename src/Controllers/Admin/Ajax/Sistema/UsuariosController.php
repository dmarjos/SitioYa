<?php
Koshkil::uses('com.AdminAjaxController');
Koshkil::Uses('sys.tools.utils.totpUtils');
Koshkil::Uses('sys.tools.utils.emailUtils');

class UsuariosController extends AdminAjaxController {

    public function obtenerListado() {
        ini_set('memory_limit','128M');
        $usr_parent=0;
        if ($this->Request->subusuarios && $this->Request->readonly && $this->Request->parent) {
            $usr_parent=$this->Request->parent;
        } else if ($this->usuario->hasRules(['subusuarios'])) {
            if ($this->usuario->usr_parent!=0)
                $usr_parent=$this->usuario->usr_parent;
            else {
                $usr_parent=$this->usuario->usr_codigo;
            }
        }
        $usuariosQB=TMUsuarios::alias('u')
            ->noEvents()
            ->select([
                'u.usr_codigo',
                'u.usr_user',
                'u.usr_nombre',
                'u.usr_email',
                'u.usr_estado',
            ])
            ->select("concat(usr_nombre,' ',usr_apellido) as usr_nombre")
            ->withRoles()
            ->where('u.usr_codigo','<>',1)
            ->having('usr_roles is not null')
            ->where('usr_parent',$usr_parent)
            ->order("usr_nombre","asc");

        if ($this->usuario->usr_codigo == 1) {
            $usuariosQB->select([
                TMUsuarios::alias('c')->select('count(usr_codigo)')->where('c.usr_parent=u.usr_codigo'),
                'subusers'
            ])
            ->select('roles.usr_enabled_roles')
            ->select('rules.usr_permissions')
            ->withPermissions();
        }
        if($this->Session->check('System.Usuarios.filterRole')) {
            $role = $this->Session->read('System.Usuarios.filterRole');
            $usuariosQB->join(
                    TMRoles::alias('fr')
                        ->joinUsing(TMUsuariosRoles::alias('ufr'),'rol_codigo'),
        			'fr.usr_codigo=u.usr_codigo',
                    'left',
                    true
                )
            ->where('fr.rol_nombre',$role);
        }
        $usuarios=$usuariosQB->get();

        $retVal=[
            "columns"=>[],
            "rows"=>[]
        ];

        foreach($usuarios as $registro) {
            if ($this->usuario->usr_codigo == 1) {$registro->loadPermissions();}
            $row=[
                "acciones"=>'',
                'roles'=>'',
                'usuario'=>'',
                'nombre'=>'',
                'email'=>'',
                'estado'=>$registro->usr_estado,
                'readonly'=>$this->Request->readonly?'1':'0',
                'permissions'=>[
                    'roles'=>explode(' / ',$registro->usr_roles),
                    'rules'=>($this->usuario->usr_codigo == 1) ? $registro->getPermissions() : []
                ],
                //'subusuarios'=>$registro->hasRoleOrRule('Superusuario','subusuarios')?'1':'0',
            ];
            $botones=[];
            $row["acciones"]="";//implode("",$botones);
            $row["id"]=$registro->usr_codigo;
            $row["roles"]=$registro->usr_roles;
            $row["usuario"]=$registro->usr_user;
            $row["nombre"]=$registro->usr_nombre;
            $row["email"]=$registro->usr_email;
            $retVal["rows"][]=$row;
        }
        $totalTimeEnd=microtime(true);
        $this->jsonize($retVal);
    }

    public function setFlag() {
        if (intval($this->Request->id)=="1") {
            $retVal=[
                'status'=>'error',
                'message'=> __('errors.user_cannot_be_modified', [], 'errors')
            ];
        } else {
            $usuario=TMUsuarios::find($this->Request->id);
            if (!$usuario) {
                $retVal=[
                    'status'=>'error',
                    'message'=> __('errors.user_not_found', [], 'errors')
                ];
                return;
            } else {
                $retVal=[
                    'status'=>'ok'
                ];
                $flag=$this->Request->flag;
                $usuario->fill(["usr_{$flag}"=>$this->Request->value])->update();
            }
        }

        $this->jsonize($retVal);
    }

    public function enableMFA() {
        $this->usuario->fill([
            'usr_enable_mfa' => 1,
        ])->update();

        $this->jsonize([
            'status' => 'ok',
            'imageSrc' => 'otpauth://totp/'. 'SitioYa: '. $this->usuario->usr_email . '?secret=' . totpUtils::secretKey($this->usuario->usr_email),
        ]);
    }

    public function disableMFA() {
        $this->usuario->fill([
            'usr_enable_mfa' => 0,
            'usr_enabled_mfa' => 0,
        ])->update();
        $this->jsonize([
            'status' => 'ok'
        ]);
    }

    public function getAuthenticatorQR() {
        $this->jsonize([
            'imageSrc' => 'otpauth://totp/'. 'SitioYa: '. $this->usuario->usr_email . '?secret=' . totpUtils::secretKey($this->usuario->usr_email),
        ]);
    }

    public function verificarPINAuthenticator() {
        $status = totpUtils::verifyKey($this->usuario->usr_email,$this->Request->pin_authenticator);
        if($status) {
            $this->usuario->fill([
                'usr_enable_mfa' => 1,
                'usr_enabled_mfa' => 1,
            ])->update();
        }
        $this->jsonize([
            'status' => $status ? 'ok' : 'error'
        ]);
    }

    public function resetPassword() {

    }
}