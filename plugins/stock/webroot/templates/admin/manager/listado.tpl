{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
	<div class="ibox-content">
        <div class="col-lg-12 div_add">{rule_or_role roles="Superusuario" rules="stock&productos.add"}<a href="{Koshkil::getLink('/admin/stock/productos/nuevo')}" class="btn btn-success">{t key='new_product' domain='views' plugin='stock'}</a>{/rule_or_role}</div>
        <table id="listado-productos" class="kootable table table-stripped" data-page-size="25" width="100%" cellspacing="1" cellpadding="5"></table>
    </div>
</div>
