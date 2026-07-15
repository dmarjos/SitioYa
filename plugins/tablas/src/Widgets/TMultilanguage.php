<?php
Koshkil::Uses("sys.web.TWidget");
Koshkil::Uses("sys.tools.collection");

Koshkil::UsesModel("tablas.idiomas");

class TMultilanguage extends TWidget {

    protected function run() {
        $idiomas=array(
            "0"=>["idi_nombre"=>"Espa&ntilde;ol","idi_abrev"=>"es"]
        );
        if (Koshkil::$controller->usuario->hasRoleOrRule('Superusuario','tablas&idiomas')) {
            foreach(TMIdiomas::alias('i')->belongsToUser()->order('idi_nombre','asc')->get() as $idioma) {
                $idiomas[$idioma->idi_codigo]=["bandera"=>$idioma->imagenBandera,"idi_nombre"=>$idioma->idi_nombre,"idi_abrev"=>$idioma->idi_abrev];
            }
        }
        $widgetParameters=Configure::read('Widgets.Parameters.MultiLanguage');

        $viewVars=Koshkil::$controller->view->getTemplateVars();
        $campos=$widgetParameters?$widgetParameters['campos']:[];
        $record=$viewVars?$viewVars['record']:null;

        foreach($campos as $campo) {
            if ($campo["maxlength"] && $campo["hasCounter"]) {
                WebElements::addScript('/webroot/js/plugins/koshkil/charCounter.js');
                break;
            }
        }
        $this->view->assign("idiomas",$idiomas);
        $this->view->assign("editing",$this->parameters["editing"]);
        $this->view->assign("record",$record);
        $this->view->assign("campos",$campos);
    }

}
