<?php 
class MensajesAdminHook {

    public static function init() {
        WebElements::addScript('/mensajes/js/stats.js');
    }

}