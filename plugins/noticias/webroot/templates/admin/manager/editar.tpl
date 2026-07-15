{include file="common/navigation.tpl"}
<form id="noticiasForm" method="post" class="form-horizontal" action="{Configure::read('PHP_SELF')}">
{if isset($record)}
<input type="hidden" name="action" value="actualizar"/>
<input type="hidden" name="id" value="{$record->recordId()}"/>
{else}
<input type="hidden" name="action" value="insertar"/>
{/if}
<div class="tabs-container">
    <ul class="nav nav-tabs" >
        <li class="active"><a data-toggle="tab" href="#detalles">{t key='tab_news' domain='views' plugin='noticias'}</a></li>
        <li class=""><a data-toggle="tab" href="#propiedades">{t key='properties'}</a></li>
        <li class=""><a data-toggle="tab" href="#biblioteca">{t key='library'}</a></li>
    </ul>
    <div class="tab-content">
        <div id="detalles" class="tab-pane active">
            <div class="panel-body no-bb">
                {html_include plugin="noticias" file="manager/tabs/general.tpl"}
            </div>
        </div>
        <div id="propiedades" class="tab-pane">
            <div class="panel-body no-bb">
                {html_include plugin="noticias" file="manager/tabs/propiedades.tpl"}
            </div>
        </div>
        <div id="biblioteca" class="tab-pane">
            <div class="panel-body no-bb with-tabs">
                {include file="common/dropzone.tpl"}
            </div>
        </div>
        <div class="panel-body no-border with-tabs">
            <div class="form-group">
                <div class="col-sm-4 col-sm-offset-2">
                    <a class="btn btn-white" href="{Koshkil::getLink('/admin/noticias/listado')}">{t key='cancel'}</a>
                    <button class="btn btn-success" type="submit">{t key='save'}</button>
                </div>
            </div>
        </div>
    </div>
</div>
</form>
{include file="common/blueimp.tpl"}
