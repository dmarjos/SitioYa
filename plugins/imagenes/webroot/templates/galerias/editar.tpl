{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
    <div class="ibox-content">
        <form id="galeriasForm" method="post" class="form-horizontal" action="{Configure::read('PHP_SELF')}">
            {if isset($record)}
            <input type="hidden" name="action" value="actualizar"/>
            <input type="hidden" name="id" value="{$record->recordId()}"/>
            {else}
            <input type="hidden" name="action" value="insertar"/>
            {/if}
            <div class="tabs-container">
                <ul class="nav nav-tabs" >
                    <li class="active"><a data-toggle="tab" href="#detalles">Detalle</a></li>
                    <li class=""><a data-toggle="tab" href="#biblioteca">Biblioteca</a></li>
                </ul>
                <div class="tab-content">
                    <div id="detalles" class="tab-pane active">
                        <div class="panel-body no-bb">
                            {if isset($record)}
                            {html_widget plugin="tablas" type="multilanguage" editing='1'}
                            {else}
                            {html_widget plugin="tablas" type="multilanguage"}
                            {/if}
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Imagen Cabecera:</label>
                                <div class="col-sm-10" id="portada"{if isset($record) && $record->imagenCabecera(true)} data-src="{$record->imagenCabecera}"{/if}></div>
                            </div>
                            {if isset($usuarios) && $usuarios->count()>0}
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Usuario</label>
                                <div class="col-sm-10">
                                    <select name="usr_codigo" class="form-control" data-required="required" id="usuario">
                                        <option data-default="1" value="{if isset($behalfOf)}x{$behalfOf}{else}{$usuario->usr_codigo}{/if}">Seleccione el Usuario</option>
                                        {foreach $usuarios as $usrGalerias}
                                        <option value="{$usrGalerias->usr_codigo}"{if $record && $record->usr_codigo == $usrGalerias->usr_codigo} selected="selected"{/if}>{$usrGalerias->fullName()}</option>
                                        {/foreach}
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Categor&iacute;a</label>
                                <div class="col-sm-10">
                                    <select name="cat_codigo" class="form-control" disabled="disabled" data-required="required" id="categoria">
                                        <option value="">Seleccione el usuario</option>
                                    </select>
                                </div>
                            </div>
                            {else}
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Categor&iacute;a</label>
                                <div class="col-sm-10">
                                    <select name="cat_codigo" class="form-control" data-required="required" id="categoria">
                                        <option value="">Seleccione la categoria</option>
                                        {foreach $categorias as $categoria}
                                        <option value="{$categoria.cat_codigo}" data-usr-codigo="{$categoria.usr_codigo}" {if isset($record) && $categoria.cat_codigo==$record->cat_codigo} selected="selected"{/if}>{$categoria.cat_nombre}</option>
                                        {/foreach}
                                    </select>
                                </div>
                            </div>
                            {/if}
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
                                <a class="btn btn-white" href="{Koshkil::getLink('/admin/imagenes/galerias/listado')}">Cancelar</a>
                                <button class="btn btn-success" type="submit">Guardar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        {include file="common/required_fields.tpl"}
    </div>
</div>
{if isset($usuarios) && $usuarios->count()>0}
<script type="text/javascript">
var categorias = {};
var catSeleccionada = {if isset($record)}{$record->cat_codigo}{else}''{/if};
{foreach $categorias as $categoria}
    categorias['c{$categoria.usr_codigo}'] = [];
{/foreach}
{foreach $categorias as $categoria}
categorias['c{$categoria.usr_codigo}'].push({
    cat_codigo: {$categoria.cat_codigo},
    cat_nombre: '{$categoria.cat_nombre}',
});
{/foreach}
</script>
{/if}
{include file="common/blueimp.tpl"}
