{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
	<div class="ibox-content">
        <div class="col-lg-12 div_add">{rule_or_role roles="Superusuario" rules="noticias&categorias.add"}<a href="{Koshkil::getLink('/admin/noticias/categorias/nueva')}{if isset($cat_parent)}/{$cat_parent}{/if}" class="btn btn-success">{t key='new_category' domain='views' plugin='noticias'}</a>{/rule_or_role}</div>
        <table id="listado-categorias" class="kootable table table-stripped" data-page-size="25" width="100%" cellspacing="1" cellpadding="5"></table>
    </div>
</div>
