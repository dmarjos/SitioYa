{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
	<div class="ibox-content">
        <div class="col-lg-12 div_add">
        {rule_or_role role="Superusuario" rule="filesystem.add"}
        <button data-action="add" data-onclick="procesarArchivo" class="btn btn-success">Nuevo</button>
        {/rule_or_role}
        </div>
        <table id="listado-archivos"{if isset($behalfOf)} data-behalf-of="{$behalfOf}"{/if} class="kootable table table-stripped" data-page-size="25" width="100%" cellspacing="1" cellpadding="5"></table>
    </div>
</div>
<div class="modal fade" id="dlg-upload-file" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Enviar archivo</h4>
            </div>
            <form id="upload-form" method="post" enctype="multipart/form-data" action="{Koshkil::getLink('/admin/archivos/ajax/manager')}">
            <div class="modal-body">
            	<button type="button" style="width:100%" id="btn-select-file" class="btn btn-primary upload-file">Seleccionar archivo a enviar</button>
                <div class="form-group">
                    <label>Archivo seleccionado:</label>
					<input type="text" class="form-control" id="current_file" readonly="readonly" value="" />
                </div>
                {if isset($usuarios) && $usuarios->count()>0}
                <div class="form-group">
                    <label>Usuario</label>
                    <select name="usr_codigo" class="form-control" data-required="required" id="usuario">
                        <option data-default="1" value="{if isset($behalfOf)}x{$behalfOf}{else}{$usuario->usr_codigo}{/if}">Seleccione el Usuario</option>
                        {foreach $usuarios as $usrArchivos}
                        <option value="{$usrArchivos->usr_codigo}">{$usrArchivos->fullName()}</option>
                        {/foreach}
                    </select>
                </div>
                {/if}
                {if $categorias}
                <div class="form-group">
                    <label>Categor&iacute;a</label>
                    <select name="cat_codigo" class="form-control" data-required="required" id="categoria">
                        <option value="">Seleccione la categoria</option>
                        {foreach $categorias as $categoria}
                        <option value="{$categoria.cat_codigo}" data-usr-codigo="{$categoria.usr_codigo}">{$categoria.cat_nombre}</option>
                        {/foreach}
                    </select>
                </div>
                {/if}
                <div class="form-group">
                    <label>Descripcion:</label>
					<textarea class="form-control" id="current_description" name="fil_descripcion" style="width: 100%"></textarea>
                </div>
				<input class="hidden" type="file" name="uploader" id="uploader"/>
				<input type="hidden" name="action" value="upload" />
				<input type="hidden" name="fil_codigo" id="fil_codigo" value="" />
                {if isset($behalfOf)}
				<input type="hidden" name="on_behalf_of" id="on_behalf_of" value="{$behalfOf}" />
                {/if}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal" id="close-upload-file">Cerrar</button>
                <button type="submit" style="display:none;" id="btn-upload" class="btn btn-primary">Enviar</button>
            </div>
            </form>
        </div>
    </div>
</div>
