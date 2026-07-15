<?php
Koshkil::usesModel('productos');
Koshkil::usesModel('variaciones');
class TModelTalles extends TModel {

	protected $tableName="tbl_producto_talles";
	protected $fillable=['pro_codigo','tal_numero', 'tal_stock', 'tal_estado'];

	public $primaryKeyColumn="tal_codigo";

	protected function setupTableStructure() {
		$this->table->id('tal_codigo')
			->varchar('pro_codigo',23,false,'0')
			->varchar('tal_numero',5,false,'')
			->integer('tal_stock',11,false,'1')
			->tinyint('tal_estado',1,false,'1');
	}

	public function productOwner() {
		@list($pro_codigo,$var_codigo)=explode("_",trim($this->pro_codigo));
		if($var_codigo) {
			$variacion=TMVariaciones::find($var_codigo);
			if($variacion) {
				return $variacion->producto();
			}
		} else if ($pro_codigo) {
			return TMProducto::find($pro_codigo);
		}
		return null;
	}
}
