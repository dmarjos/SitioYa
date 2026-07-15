{include file="common/navigation.tpl"}
<div class="ibox float-e-margins"><div class="ibox-content">
    <form method="post" class="form-horizontal" action="{Configure::read('PHP_SELF')}">
        {if isset($regla)}
        <input type="hidden" name="action" value="actualizar"/>
        <input type="hidden" name="id" value="{$regla->rul_codigo}"/>
        {else}
        <input type="hidden" name="action" value="insertar"/>
        {/if}
        <div class="form-group{if Koshkil::hasError('nombre')} has-error{/if}">
            <label class="col-sm-2 control-label">{t key='name'}<span class="pull-right oblig">(*)</span></label>
            <div class="col-sm-10"><input type="text" name="nombre" class="form-control" value="{Koshkil::old('nombre')}"></div>
        </div>
        <div class="form-group{if Koshkil::hasError('clave')} has-error{/if}">
            <label class="col-sm-2 control-label">{t key='rule.field_key'}<span class="pull-right oblig">(*)</span></label>
            <div class="col-sm-10"><input type="text" name="clave" class="form-control" value="{Koshkil::old('clave')}"></div>
        </div>
        <div class="form-group{if Koshkil::hasError('atributos')} has-error{/if}">
            <label class="col-sm-2 control-label">{t key='rule.attributes'}<span class="pull-right oblig">(*)</span></label>
            <div class="col-sm-10">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="checkbox checkbox-primary checkbox-inline" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{t key='rule.perm_view_tooltip'}">
                            <input type="checkbox" id="inlineCheckbox_view" name="a_view" value="1"{if Koshkil::old('a_view')=='1'} checked="checked"{/if}>
                            <label for="inlineCheckbox_view">{t key='rule.perm_view'}</label>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="checkbox checkbox-primary checkbox-inline" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{t key='rule.perm_add_tooltip'}">
                            <input type="checkbox" id="inlineCheckbox_add" name="a_add" value="1"{if Koshkil::old('a_add')=='1'} checked="checked"{/if}>
                            <label for="inlineCheckbox_add">{t key='add'}</label>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="checkbox checkbox-primary checkbox-inline" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{t key='rule.perm_edit_tooltip'}">
                            <input type="checkbox" id="inlineCheckbox_edit" name="a_edit" value="1"{if Koshkil::old('a_edit')=='1'} checked="checked"{/if}>
                            <label for="inlineCheckbox_edit">{t key='edit'}</label>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="checkbox checkbox-primary checkbox-inline" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{t key='rule.perm_delete_tooltip'}">
                            <input type="checkbox" id="inlineCheckbox_delete" name="a_delete" value="1"{if Koshkil::old('a_delete')=='1'} checked="checked"{/if}>
                                <label for="inlineCheckbox_delete">{t key='delete'}</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="col-sm-4 col-sm-offset-2">
                <a class="btn btn-white" href="{Koshkil::getLink('/admin/sistema/reglas/listado')}"><i class="fa fa-times"></i>&nbsp;{t key='cancel'}</a>
                <button class="btn btn-success" type="submit"><i class="fa fa-check"></i>&nbsp;{t key='save'}</button>
            </div>
        </div>
    </form>
{include file="common/required_fields.tpl"}
</div></div>
