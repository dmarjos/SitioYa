{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
    <div class="ibox-content">
        <form id="categoriasForm" method="post" class="form-horizontal" action="{Configure::read('PHP_SELF')}">
            {if isset($record)}
            <input type="hidden" name="action" value="actualizar"/>
            <input type="hidden" name="id" value="{$record->recordId()}"/>
            {else}
            <input type="hidden" name="action" value="insertar"/>
            {if isset($cat_parent)}
            <input type="hidden" name="cat_parent" value="{$cat_parent}"/>
            {/if}
            {/if}


            {if isset($record)}
            {html_widget plugin="tablas" type="multilanguage" editing='1'}
            {else}
            {html_widget plugin="tablas" type="multilanguage"}
            {/if}

            {if isset($usersCategoria) && $usersCategoria->count()>0}
            <div class="form-group">
                <label class="col-sm-2 control-label">Usuario</label>
                <div class="col-sm-10">
                    <select name="usr_codigo" class="form-control" data-required="required" id="assign_usuario">
                        <option data-default="1" value="{if isset($behalfOf)}x{$behalfOf}{else}{$usuario->usr_codigo}{/if}">Seleccione el Usuario</option>
                        {foreach $usersCategoria as $usrCategorias}
                        <option value="{$usrCategorias->usr_codigo}"{if isset($record) && $usrCategorias->usr_codigo == $record->usr_codigo} selected="selected"{/if}>{$usrCategorias->fullName()}</option>
                        {/foreach}
                    </select>
                </div>
            </div>
            {/if}

            <div class="form-group">
                <div class="col-sm-4 col-sm-offset-2">
                    <a class="btn btn-white" href="{Koshkil::getLink('/admin/imagenes/categorias/listado')}{if isset($cat_parent)}/{$cat_parent}{/if}">Cancelar</a>
                    <button class="btn btn-success" type="submit">Guardar</button>
                </div>
            </div>
        </form>
        {include file="common/required_fields.tpl"}
    </div>
</div>
