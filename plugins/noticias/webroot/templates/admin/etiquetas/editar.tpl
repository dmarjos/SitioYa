{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
    <div class="ibox-content">
        <form id="etiquetasForm" method="post" class="form-horizontal" action="{Configure::read('PHP_SELF')}">
            {if isset($record)}
            <input type="hidden" name="action" value="actualizar"/>
            <input type="hidden" name="id" value="{$record->recordId()}"/>
            {else}
            <input type="hidden" name="action" value="insertar"/>
            {/if}


            {if isset($record)}
            {html_widget plugin="tablas" type="multilanguage" editing='1'}
            {else}
            {html_widget plugin="tablas" type="multilanguage"}
            {/if}
            <div class="form-group">
                <label class="col-sm-2 control-label">{t key='fontawesome_icon' domain='views' plugin='noticias'}<span class="pull-right oblig">&nbsp;</span></label>
                <div class="col-sm-10">
                    <select name="faicon" id="faicon" class="form-control">
                        {foreach $iconos as $icono} 
                        <option {if $icono==Koshkil::old('faicon',$record->tag_faicon)}selected="selected" {/if}value="{$icono}"><i class="fa {$icono}"></i>{$icono}</option>
                        {/foreach}
                    </select>
                </div>
            </div>
            <div class="clear15"></div>
            <div class="form-group">
                <div class="col-sm-4 col-sm-offset-2">
                    <a class="btn btn-white" href="{Koshkil::getLink('/admin/noticias/etiquetas/listado')}">{t key='cancel'}</a>
                    <button class="btn btn-success" type="submit">{t key='save'}</button>
                </div>
            </div>
        </form>
        {include file="common/required_fields.tpl"}
    </div>
</div>
