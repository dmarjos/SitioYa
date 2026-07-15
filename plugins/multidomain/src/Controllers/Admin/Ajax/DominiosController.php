<?php
Koshkil::uses('com.AdminAjaxController');

Koshkil::UsesModel('multidomain.usuarios_dominios');

class DominiosController extends AdminAjaxController {

    public function obtenerListado() {
        $dominios=TMUsuariosDominios::alias('c')
            ->belongsToUser()
            ->get();
        $retVal=[
            'rows'=>[]
        ];
        foreach($dominios as $dominio) {
            $retVal['rows'][]=[
                'nombre'=>$dominio->dom_dominio,
                'id'=>$dominio->dom_codigo,
                'estado'=>$dominio->dom_estado,
            ];
        }
        $this->jsonize($retVal);
    }

    public function setFlag() {
        $usuarioDominio=TMUsuariosDominios::find($this->Request->id);
        if (!$usuarioDominio) {
            $retVal=[
                'status'=>'error',
                'message'=>__('errors.domain_not_found','errors')
            ];
            return;
        } else {
            $retVal=[
                'status'=>'ok'
            ];
            $flag=$this->Request->flag;
            $usuarioDominio->fill(["dom_{$flag}"=>$this->Request->value])->update();
        }

        $this->jsonize($retVal);
    }

    public function borrarDominio() {
        $usuarioDominio=TMUsuariosDominios::find($this->Request->id);
        if (!$usuarioDominio) {
            $retVal=[
                'status'=>'error',
                'message'=>__('errors.domain_not_found','errors')
            ];
            return;
        } else if (!$usuarioDominio->isMine()) {
            $retVal=[
                'status'=>'error',
                'message'=>__('errors.domain_cannot_be_deleted','errors')
            ];
            return;
        } else {
            $retVal=[
                'status'=>'ok'
            ];
            $usuarioDominio->delete();
        }

        return $this->obtenerListado();
    }

}