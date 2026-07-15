{include file="common/navigation.tpl"}
<form{if $record} data-pro-codigo="{$record->recordId()}" {/if} id="productosForm" method="post" class="form-horizontal" action="{Configure::read('PHP_SELF')}">
    <div class="tabs-container">
        <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#tab_detalles">{t key='tab_product_data' domain='views' plugin='stock'}</a></li>
            <li><a data-toggle="tab" href="#tab_comercial">{t key='tab_commercial' domain='views' plugin='stock'}</a></li>
            <li><a data-toggle="tab" href="#tab_opciones">{t key='options'}</a></li>
            <li><a data-toggle="tab" href="#tab_categorias">Categorias & Agrupaciones</a></li>
            {rule_or_role role="Superusuario" rule="drivers"}
            <li><a data-toggle="tab" href="#tab_drivers">{t key='tab_drivers' domain='views' plugin='stock'}</a></li>
            {/rule_or_role}
            {rule_or_role role="Superusuario" rule="inmobiliaria"}
            <li><a data-toggle="tab" href="#tab_inmobiliaria">{t key='tab_real_estate' domain='views' plugin='stock'}</a></li>
            {/rule_or_role}
            {rule_or_role role="Superusuario" rule="opciones"}
            <li><a data-toggle="tab" href="#tab_defaults">{t key='tab_additional_config' domain='views' plugin='stock'}</a></li>
            {/rule_or_role}
            <li><a data-toggle="tab" href="#tab_biblioteca">{t key='library'}</a></li>
        </ul>
        <div class="tab-content">
            <div id="tab_detalles" class="tab-pane active">
                <div class="panel-body no-bb">
                    {include file="manager/tabs/general.tpl"}
                </div>
            </div>
            <div id="tab_comercial" class="tab-pane">
                <div class="panel-body no-bb">
                    {include file="manager/tabs/comercial.tpl"}
                </div>
            </div>
            <div id="tab_opciones" class="tab-pane">
                <div class="panel-body no-bb">
                    {include file="manager/tabs/opciones.tpl"}
                </div>
            </div>
            <div id="tab_categorias" class="tab-pane">
                <div class="panel-body no-bb">
                    {include file="manager/tabs/categorias.tpl"}
                </div>
            </div>
            {rule_or_role role="Superusuario" rule="drivers"}
            <div id="tab_drivers" class="tab-pane">
                <div class="panel-body no-bb">
                    {include file="manager/tabs/drivers.tpl"}
                </div>
            </div>
            {/rule_or_role}
            {rule_or_role role="Superusuario" rule="inmobiliaria"}
            <div id="tab_inmobiliaria" class="tab-pane">
                <div class="panel-body no-bb">
                    {include file="manager/tabs/inmobiliaria.tpl"}
                </div>
            </div>
            {/rule_or_role}
            {rule_or_role role="Superusuario" rule="opciones"}
            <div id="tab_defaults" class="tab-pane">
                <div class="panel-body no-bb">
                    {html_widget plugin="opciones" type="admin.defaults" header="no" rules="productos" record="{if $record}{$record->recordId()}{else}-1{/if}"}
                </div>
            </div>
            {/rule_or_role}
            <div id="tab_biblioteca" class="tab-pane">
                <div class="panel-body no-bb with-tabs">
                    {include file="common/dropzone.tpl"}
                </div>
            </div>
            <div class="panel-body no-border with-tabs">
                <div class="form-group">
                    <div class="col-sm-4 col-sm-offset-2">
                        <a class="btn btn-white"
                            href="{Koshkil::getLink('/admin/stock/productos/listado')}">{t key='cancel'}</a>
                        <button class="btn btn-success" type="submit">{t key='save'}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </form>
    {include file="common/blueimp.tpl"}
    {rule_or_role role="Superusuario" rule="drivers"}
    <div class="modal fade" id="driver-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editor" method="post" enctype="multipart/form-data" action="{Configure::read('PHP_SELF')}">
                <input type="hidden" name="accion" value="uploadDriver" />
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id="jsonModalLabel">{t key='edit_driver' domain='views' plugin='stock'}</h4>
                    </div>
                    <div class="modal-body">
                        <button type="button" style="width:100%" id="btn-select-file"
                            class="btn btn-primary upload-file">{t key='select_file_to_send'}</button>
                        <div class="form-group">
                            <label>{t key='file_selected_label'}</label>
                            <input type="text" class="form-control" id="current_file" name="current_file"
                                readonly="readonly" value="" />
                        </div>
                        <div class="form-group">
                            <label>{t key='description'}:</label>
                            <textarea class="form-control" id="current_description" name="gal_descripcion"
                                style="width: 100%"></textarea>
                        </div>
                        <input class="hidden" type="file" name="uploader" id="uploader" />
                        <input type="hidden" name="gal_codigo" id="gal_codigo" value="" />
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"
                            id="close-upload-file">{t key='close'}</button>
                        <button type="submit" id="btn-upload" class="btn btn-primary hidden">{t key='send' domain='views' plugin='mensajes'}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
{/rule_or_role}

{rule_or_role role="Superusuario" rule="inmobiliaria"}
<div class="modal inmodal fade" id="mapsPickerModal" tabindex="-1" role="dialog"  aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Cerrar</span></button>
				<h4 class="modal-title">{t key='select_location' domain='views' plugin='stock'}</h4>
			</div>
			<div class="modal-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="input-group">
                            <span class="input-group-addon">{t key='location' domain='views' plugin='stock'}</span>
                            <input type="text" id="city-search" class="form-control" value="">
							<span class="input-group-addon" id="map-updater"><i class="fa fa-map"></i></span>
                        </div>
                    </div>
                </div>
                <div id="map-row" data-api-key="{Configure::read('GMAP_API_KEY')}">
                </div>
            </div>
			<div class="modal-footer">
				<button type="button" class="btn btn-success" data-dismiss="modal">{t key='close'}</button>
			</div>
		</div>
	</div>
</div>
{/rule_or_role}
