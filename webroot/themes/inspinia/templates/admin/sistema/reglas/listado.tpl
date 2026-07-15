{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
	<div class="ibox-content">
		<div class="col-lg-12 div_add">{rule_or_role roles="Superusuario" rules="reglas.add"}<a href="{Koshkil::getLink('/admin/sistema/reglas/editar')}" class="btn btn-success">{t key='new'}</a>{/rule_or_role}</div>
	    <table id="listado-reglas" class="kootable table table-stripped" data-page-size="25" width="100%" align="center" cellspacing="1" cellpadding="5" border="0"></table>
	</div>
</div>
