<?php
Koshkil::usesModel('mensajes.mensajes');
class MensajesUsuariosBehavior {

	public function messages() {
		return TMMensajes::unreadMessages();
	}
    
}