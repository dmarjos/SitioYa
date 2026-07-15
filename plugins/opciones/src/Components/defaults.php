<?php
Koshkil::usesModel('opciones.opciones');

class DefaultsOpciones {

    private $defaults = [];

    public function __construct($variables) {
        $this->defaults = $variables;
    }
    public function getDefaults($key=null,$record=null) {
        if ($key) {
            $retVal=[];
            $values=TMOpciones::alias('o')
                ->belongsToUser(null,'o')
                ->where("opc_variable like '$key%'")
                ->where('opc_record', 'IN',['0', '-1', null])
                ->get();
            if ($values) {
                foreach($values as $value) {
                    $variable=array_pop(explode(".",$value->opc_variable));
                    $opcValue = $value->opc_value;
                    $retVal[$variable]['global']=$opcValue;
                }
            }

            if ($record) {
                $values=TMOpciones::alias('o')
                    ->belongsToUser(null,'o')
                    ->where("opc_variable like '$key%'")
                    ->where('opc_record',$record)
                    ->get();
                if ($values) {
                    foreach($values as $value) {
                        $variable=array_pop(explode(".",$value->opc_variable));
                        $retVal[$variable]['record']=$value->opc_value;
                    }
                }
            }
            return $retVal;
        }
        return $this->defaults;
    }

    public function readOption($key) {
        $value=TMOpciones::alias('o')
            ->belongsToUser(null,'o')
            ->where("opc_variable",$key)
            ->where('opc_record', 'IN',['0', '-1', null])
            ->first();
        $defaults=$this->getDefaults();
        if($value) {
            $opcValue = $value->opc_value;
            if ($defaults[$key]['encrypted']) {
                $cryptMethod = PluginsManager::readPluginConfig("opciones",'openSSL.crypt.algorythm','AES-128-CTR');
                $cryptKey = PluginsManager::readPluginConfig("opciones",'openSSL.crypt.key','cryptkey');
                $iv_length = openssl_cipher_iv_length($cryptMethod);
                $options = 0;
                $opcValue = openssl_decrypt($opcValue, $cryptMethod, $cryptKey, $options, $iv_length);
            }
            return $opcValue;
        }
        return null;
    }
    public function saveDefaults($id=null) {
        $defaults=$this->getDefaults();
        $hasErrors=false;
        foreach(Koshkil::$controller->Request->all() as $key=>$value) {
            $key=implode(".",explode("_",$key));
            if (!isset($defaults[$key])) {
                continue;
            }
            if (!preg_match("/{$defaults[$key]['validates']}/si",$value)) {
                Koshkil::setError($key,true);
                $hasErrors=true;
                break;
            }
            if ($defaults[$key]['encrypted']) {
                $cryptMethod = PluginsManager::readPluginConfig("opciones",'openSSL.crypt.algorythm','AES-128-CTR');
                $cryptKey = PluginsManager::readPluginConfig("opciones",'openSSL.crypt.key','cryptkey');
                $iv_length = openssl_cipher_iv_length($cryptMethod);
                $options = 0;
                $value = openssl_encrypt($value, $cryptMethod, $cryptKey, $options, $iv_length);
            }
            $opc=TMOpciones::alias('o')
                ->belongsToUser(null,'o')
                ->where('opc_variable',$key)
                ->where('opc_record',$id?:'0')
                ->first();
            if ($opc) {
                $opc->fill([
                    'opc_value'=>$value
                ])->update();
            } else {
                TMOpciones::create([
                    'opc_variable'=>$key,
                    'opc_value'=>$value,
                    'opc_record'=>$id?:'0'
                ]);
            }
        }
        return $hasErrors;
    }
}