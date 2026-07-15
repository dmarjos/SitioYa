{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
	<div class="ibox-content">
        <div class="col-lg-12 div_add">{rule_or_role roles="Superusuario" rules="stock&agrupaciones.add"}<a href="{Koshkil::getLink('/admin/stock/agrupaciones/nueva')}{if isset($grp_parent)}/{$grp_parent}{/if}" class="btn btn-success">{t key='new_grouping' domain='views' plugin='stock'}</a>{/rule_or_role}</div>
        <table id="listado-agrupaciones" class="kootable table table-stripped" data-page-size="25" width="100%" cellspacing="1" cellpadding="5"></table>
    </div>
</div>
