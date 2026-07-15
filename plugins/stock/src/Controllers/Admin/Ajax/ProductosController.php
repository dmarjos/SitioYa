<?php
Koshkil::uses('com.AdminAjaxController');

Koshkil::UsesModel('stock.categorias');
Koshkil::UsesModel('stock.productos');
Koshkil::UsesModel('stock.variaciones');

class ProductosController extends AdminAjaxController {

    public function obtenerListado() {
        $retVal = [
            'rows' => []
        ];
        $productosQB=TMProductos::alias('p')->mainLanguage()
            ->select('p.*')
            ->belongsToUser()
            ->order('pro_indice','asc');

        $conTalles=false;
        if($this->usuario->hasRules('variaciones')) {
            $productosQB->select('pro_variaciones')
                ->join(
                    TMVariaciones::select("pro_codigo,count(var_codigo) as pro_variaciones, sum(var_stock) as var_stock")
                        ->alias('v')
                        ->group('pro_codigo'),
                    'v.pro_codigo=p.pro_codigo',
                    'left',
                    true
                );
            if ($this->usuario->hasRules('talles')) {
                $productosQB->select('tal.pro_codigo as tal_codigo,sum(tal_stock) as var_stock_total,count(tal_stock) as var_stock_cant')
                    ->join(
                        TMProductosTalles::alias('tal')->select("pro_codigo, tal_stock"),
                        "tal.pro_codigo like concat(p.pro_codigo,'_%')",
                        'left',
                        true
                    )
                    ->group('pro_codigo');
                $conTalles=true;
            }
        }
        if($this->usuario->hasRules('accesorios')) {
            $productosQB->select('pro_accesorios')
                ->join(TMProductosAccesorios::select("pro_codigo,count(prc_codigo) as pro_accesorios")
                    ->alias('pa')
                    ->group('pro_codigo'),
                    'pa.pro_codigo=p.pro_codigo',
                    'left',
                    true
                );
        }
        $productos=$productosQB->get();
        foreach($productos as $idx=>$registro) {
            $stock=$registro->pro_stock;
            $stock_RO=false;
            if($conTalles) {
                if(intval($registro->var_stock_cant)>1) {
                    $stock=$registro->var_stock_total;
                    $stock_RO=true;
                }
            }
            $rowRegistro=[
                "id"=>$registro->pro_codigo,
                "stock"=>$registro->pro_stock,
                "stock_readonly"=>$stock_RO,
                "destacado"=>$registro->pro_destacado,
                "envio"=>$registro->pro_envio,
                "hot"=>$registro->pro_hot,
                "financiado"=>$registro->pro_financiado,
                "activo"=>$registro->pro_estado,
                "producto"=>$registro->pro_nombre,
                "precio"=>number_format($registro->pro_precio,2,',','.'),
                "categoria"=>$registro->categoria()->cat_nombre,
                "indice"=>$registro->pro_indice,
                "acciones"=>'',
            ];
            $retVal["rows"][] = $rowRegistro;
        }
        $this->jsonize($retVal);
    }

    public function bajarPosicion() {
        $pro_codigo = $this->Request->id;
        $producto = TMProductos::find($this->Request->id);
        $producto->indexDown();
        return $this->obtenerListado();
    }
    public function subirPosicion() {
        $producto = TMProductos::find($this->Request->id);
        $producto->indexUp();
        return $this->obtenerListado();
    }

    public function checkSlug() {
        $slug=$this->Request->slug;
        $retVal=[
            'status'=>'ok',
            'slug'=>$slug
        ];
        $productoSlugQB=TMNoticias::alias('n')->belongsToUser()->where('not_url',$slug);
        if ($this->Request->id) {
            if ($this->Request->idioma!='es') {
                $productoSlugQB->joinUsing(TMIdiomas::alias('i'),'idi_codigo')
                    ->where('i.idi_abrev',$this->Request->idioma)
                    ->where('pro_parent','<>',$this->Request->id);
            } else {
                $productoSlugQB->where('pro_codigo','<>',$this->Request->id);
            }
        }
        $productoSlug=$productoSlugQB->first();
        if ($productoSlug) $retVal['status']='error';
        $this->jsonize($retVal);
    }

    public function createSlug() {
        $slug=stringUtils::makeUrl($this->Request->nombre);
        $retVal=[
            'status'=>'ok',
            'slug'=>$slug
        ];
        $productoSlugQB=TMProductos::alias('n')->belongsToUser(null,'n')->where('pro_url',$slug);
        if ($this->Request->id) {
            if ($this->Request->idioma!='es') {
                $productoSlugQB->joinUsing(TMIdiomas::alias('i'),'idi_codigo')
                    ->where('i.idi_abrev',$this->Request->idioma)
                    ->where('pro_parent','<>',$this->Request->id);
            } else {
                $productoSlugQB->where('pro_codigo','<>',$this->Request->id);
            }
        }
        $productoSlug=$productoSlugQB->first();
        if ($productoSlug) $retVal['status']='error';
        $this->jsonize($retVal);
    }


}