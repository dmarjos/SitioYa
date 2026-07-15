{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
	<div class="ibox-content">
		<div class="col-lg-12 div_add">{rule_or_role roles="Superusuario" rules="roles.add"}<a href="{Koshkil::getLink('/admin/sistema/roles/editar')}" class="btn btn-success">{t key='role.new_role'}</a>{/rule_or_role}</div>
	    <table id="listado-roles" class="kootable table table-stripped" data-page-size="25" width="100%" align="center" cellspacing="1" cellpadding="5" border="0"></table>
	</div>
</div>
<div class="modal fade" id="dlg-permisos" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">{t key='role.permissions_title'} <span id="nombre-rol"></span></h4>
            </div>
            <div class="modal-body">
				<table id="permisos-roles" class="kootable table table-stripped" data-page-size="25" width="100%" align="center" cellspacing="1" cellpadding="5" border="0"></table>
            </div>
            <div class="modal-footer">
                <div class="form-group">
					<button type="button" class="btn btn-white" data-dismiss="modal" id="close-permissions"><i class="fa fa-times"></i>&nbsp;{t key='close'}</button>
                </div>
            </div>
        </div>
    </div>
</div>
