<?php
Koshkil::uses('sys.db.behavior');
Koshkil::usesModel('multidomain.usuarios_dominios');
class MultidomainUsuariosBehavior extends Behavior {

	public function dominioUsuario() {
		return TMUsuariosDominios::where("usr_codigo",$this->record->usr_codigo)->first();
	}
    
}