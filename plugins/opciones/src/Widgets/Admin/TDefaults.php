<?php
Koshkil::Uses("sys.web.TWidget");
Koshkil::Uses("sys.tools.collection");

Koshkil::Uses("plugins.opciones.components.defaults");

class TDefaults extends TWidget {

    public function run() {

        if(!$this->parameters['variables'] && $this->parameters['rules']) {
            $defaultVariables=Configure::read('Widgets.Parameters.Opciones.Defaults') ?? [];

            $defaults=new DefaultsOpciones($defaultVariables);

            $variables=[];
            $hasMaskedFields = false;
            foreach($defaults->getDefaults() as $key=>$def) {
                if ($def['rules']!=$this->parameters['rules'] || !Koshkil::$controller->usuario->hasRules($def['rules'])) continue;
                $module=$def['module'];
                $section=$def['section'];
                if ($def['mask']) {
                    $hasMaskedFields = true;
                }
                if (!$variables[$section]) {
                    $variables[$section]=[];
                }
                $def['key']=$key;
                unset($def['module']);
                unset($def['section']);
                $value=TMOpciones::alias('o')
                    ->belongsToUser(null,'o')
                    ->where('opc_variable',$key)
                    ->where('opc_record',$this->parameters['record'])
                    ->first();
                if ($value) {

                    $opcValue = $value->opc_value;
                    if ($def['encrypted']) {
                        $cryptMethod = PluginsManager::readPluginConfig("opciones",'openSSL.crypt.algorythm','AES-128-CTR');
                        $cryptKey = PluginsManager::readPluginConfig("opciones",'openSSL.crypt.key','cryptkey');
                        $iv_length = openssl_cipher_iv_length($cryptMethod);
                        $options = 0;
                        $opcValue = openssl_decrypt($opcValue, $cryptMethod, $cryptKey, $options, $iv_length);
                    }

                    $def['default']=$opcValue;
                    if (!Koshkil::$controller->Request->isPost()) {
                        Koshkil::setOld($key,$opcValue);
                    } else {
                        $pkey=implode("_",explode(".",$key));
                        Koshkil::setOld($key,Koshkil::$controller->Request->all()[$pkey]);
                    }
                } else if ($this->parameters['record']!='-1') {
                    if (!Koshkil::$controller->Request->isPost()) {
                        Koshkil::setOld($key,$def['default']);
                    } else {
                        $pkey=implode("_",explode(".",$key));
                        Koshkil::setOld($key,Koshkil::$controller->Request->all()[$pkey]);
                    }
                } else {
                    if (!Koshkil::$controller->Request->isPost()) {
                        Koshkil::setOld($key,'');
                    } else {
                        $pkey=implode("_",explode(".",$key));
                        Koshkil::setOld($key,Koshkil::$controller->Request->all()[$pkey]);
                    }
                }
                
                $variables[$section][]=$def;
            }
        } else {
            $variables=$this->parameters['variables'];
        }
        $this->view->assign("usuario",Koshkil::$controller->usuario);
        $this->view->assign("variables",$variables);
        $this->view->assign("header",$this->parameters['header']);
        if ($hasMaskedFields) {
            WebElements::addScript('/js/plugins/inputmask/jquery.inputmask.min.js');
            WebElements::addScript('/js/plugins/inputmask/inputmask.binding.js');
        }
        WebElements::addScript('/opciones/js/opciones.js');
    }
}
