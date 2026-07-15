<?php
Koshkil::uses("sys.tools.utils.datesUtils");
Koshkil::usesModel('carpetas_mensajes');

class TModelMensajesDestinatarios extends TModel {

    protected $tableName="tbl_mensajes_destinatarios";

	public $primaryKeyColumn="msd_codigo";

	protected $fillable=array(
        'usr_codigo',
        'msg_codigo',
    );

    protected function setupTableStructure() {
        $this->table->id('msd_codigo')
            ->belongsTo('mensajes.mensajes')
            ->belongsTo('usuarios');
	}
}
