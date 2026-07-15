<?php
Koshkil::uses('com.AdminAjaxController');

class RolesController extends AdminAjaxController {

    public function obtenerListado() {
        $roles=TMRoles::order("rol_nombre","asc")->get();
        $retVal=[
            "columns"=>[],
            "rows"=>[]
        ];
        foreach($roles as $rol) {
            $retVal['rows'][]=[
                "acciones"=>"",
                "nombre"=>$rol->rol_nombre,
                "id"=>$rol->rol_codigo
            ];
        }
        $this->jsonize($retVal);
    }

    public function actualizarPermisos() {
        $rrl=TMRulesRoles::where('rul_codigo',$this->Request->rul_codigo)
            ->where('rol_codigo',$this->Request->rol_codigo)
            ->first();

        switch($this->Request->attribute) {
            case 'view': $attrValue=TMRules::VIEW_RECORD; break;
            case 'add': $attrValue=TMRules::ADD_RECORD; break;
            case 'edit': $attrValue=TMRules::EDIT_RECORD; break;
            case 'delete': $attrValue=TMRules::DELETE_RECORD; break;
        }

        if($rrl) {
            $currentAttr=$rrl->rrl_atributos;
        } else {
            $currentAttr=0;
        }
        if($this->Request->enabled=="true") {
            $currentAttr |= $attrValue;
        } else {
            $currentAttr &= ~$attrValue;
        }

        TMRulesRoles::where('rul_codigo',$this->Request->rul_codigo)
            ->where('rol_codigo',$this->Request->rol_codigo)
            ->delete();

        if($currentAttr!=0) {
            TMRulesRoles::create([
                'rul_codigo'=>$this->Request->rul_codigo,
                'rol_codigo'=>$this->Request->rol_codigo,
                'rrl_atributos'=>$currentAttr
            ]);
        }

        $this->jsonize([
            'status'=>'ok'
        ]);
    }
    public function obtenerPermisos() {
        $rol=TMRoles::where('rol_codigo',$this->Request->id)->first();
        if(!$rol) {
            $retVal=[
                'status'=>'error',
                'message'=>'EL rol indicado no existe',
                "columns"=>[],
                "rows"=>[]
            ];
            $this->jsonize($retVal);
            return;
        }
        $retVal=[
            "columns"=>[],
            "rows"=>[]
        ];
        $_rules=TMRules::order("rul_nombre","asc")->get();

        $definicion=array(
            "view"=>["selected"=>false,"valor"=>TMRules::VIEW_RECORD],
            "add"=>["selected"=>false,"valor"=>TMRules::ADD_RECORD],
            "edit"=>["selected"=>false,"valor"=>TMRules::EDIT_RECORD],
            "delete"=>["selected"=>false,"valor"=>TMRules::DELETE_RECORD]
        );
        $rules=[];
        foreach($_rules as $rule) {
            $atributos=$definicion;
            $rr=TMRulesRoles::where('rul_codigo',$rule->rul_codigo)
                ->where('rol_codigo',$this->Request->id)
                ->first();
            ;
            if ($rr && $rr->rrl_atributos == $rule->rul_atributos) {
                $rule->fullyChecked=true;
            } else {
                $rule->fullyChecked=false;
            }
            foreach($definicion as $nombre=>$attr) {
				if ($rule->hasAttribute($attr["valor"])) {
					if ($rr) {
						if ($rr->hasAttribute($attr["valor"]))
							$attr["selected"]=true;
					}
					$atributos[$nombre]=$attr;
				} else
					$atributos[$nombre]=null;
			}
//            $rule->atributos=$atributos;
            $_rule=[
                'id'=>$rule->rul_codigo,
                'role_id'=>$rol->rol_codigo,
                'nombre'=>$rule->rul_nombre,
            ]+$atributos;
            $rules[]=$_rule;
        }
        $retVal['rows']=$rules;
        $this->jsonize($retVal);
    }
}