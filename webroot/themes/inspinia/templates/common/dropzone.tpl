<div class="tabs-container" style="padding:20px">
    <ul class="nav nav-tabs" >
        <li class="active"><a data-toggle="tab" href="#documentos">{t key='dropzone.tab_documents'}</a></li>
        <li class=""><a data-toggle="tab" href="#multimedia">{t key='dropzone.tab_multimedia'}</a></li>
    </ul>
    <div class="tab-content">
        <div id="documentos" class="tab-pane active ">
            <div class="panel-body">
                <div class="row">
                    <div class="col-lg-12">
                        <button id="remove-documents" type="button" class="btn btn-danger pull-right hidden">{t key='dropzone.delete_images'}</button>
                        {if $dropzoneExtraButtons && is_array($dropzoneExtraButtons)}
                        {foreach $dropzoneExtraButtons as $button}
                        <button id="{$button["id"]}" type="button" class="btn btn-success pull-right {$button["class"]}" style="margin-right: 2px;">{$button["text"]}</button>
                        {/foreach}
                        {/if}
                    </div>
                </div>
				<div class="clear20"></div>
                <div class="fake-dropzone{if !$record || $record->files->count()==0} hidden{/if}">
                    {foreach $record->files as $imagen}{if $imagen->gal_uso!='cabecera'}
                    <div data-item-type="{$imagen->gal_tipo}" data-item-order="{$imagen->gal_indice}" class="dz-preview dz-image-preview" data-dz-resource-id="{$imagen->gal_codigo}">
                		<div class="dz-details">
                			<a style="cursor: zoom-in !important;" title="{if $imagen->gal_titulo}{$imagen->gal_titulo}{else}{$imagen->gal_archivo}{/if}" href="{$imagen->getThumb(false,false)}" data-gallery="">
                                <img data-dz-thumbnail="" class="img-responsive" alt="{if $imagen->gal_titulo}{$imagen->gal_titulo}{else}{$imagen->gal_archivo}{/if}" src="{$imagen->getThumb(false,false)}">
                            </a>
                            <div class="dz-usage{if $imagen->gal_uso=='color'} color-show{/if}"{if $imagen->gal_uso=='color'} style="background: {$imagen->bgColor()}"{/if}>{$imagen->gal_uso|ucwords}</div>
                		</div>
                		<button class="btn btn-success pull-left" data-dz-properties=""><i class="fa fa-wrench"></i></button>
                		<button class="btn btn-danger pull-right" data-dz-remove=""><i class="fa fa-trash"></i></button>
                	</div>
                    {/if}{/foreach}
                </div>
                <div class="alert alert-warning hidden">{t key='dropzone.attention_unassigned'}</div>
                <div class="row">
                    <button id="procesar-dropzone" type="button" class="btn btn-success pull-right hidden">{if $buttonsTexts["biblioteca-assign"]}$buttonsTexts["biblioteca-assign"]{else}{t key='dropzone.save_images'}{/if}</button>
                </div>
				<div class="clear20"></div>

                <div id="dropzone-biblioteca" class="dropzone" method="POST" action="{Koshkil::getLink('/admin/ajax/biblioteca')}">
                    <input type="hidden" name="dz_action" value="uploadPhotos"/>
                    <input type="hidden" name="gal_grupo" value="{$grupoBiblioteca}"/>
                    <input type="hidden" name="gal_relacionado" id="gal_relacionado" value="{if $record}{$record->recordId()}{/if}"/>
                    {if $sizeRestrictions}
                    <input type="hidden" name="sizeRestrictions" value="{base64_encode(serialize($sizeRestrictions))}"/>
                    {/if}
                    <div class="dropzone-previews"></div>
                </div>
            </div>
        </div>
        <div id="multimedia" class="tab-pane">
            <div class="panel-body">
                <div class="col-lg-12 div_add">
                    <button type="button" data-multimedia-role="add" id="addMultimedia" class="btn btn-success">{t key='dropzone.add_multimedia'}</button>
                </div>
                <table class="footable table table-stripped">
                    <thead>
                        <tr>
            			<th class="col-lg-5 col-md-5">{t key='title'}</th>
            				<th class="col-lg-4 col-md-4">URL</th>
            			<th class="col-lg-2 col-md-2">{t key='type'}</th>
                            <td class="col-lg-1 col-md-1 text-right" data-filterable=false>&nbsp;</td>
                        </tr>
                    </thead>
                    <tbody>
                    {if $record}
                    {foreach $record->multimedia() as $multimedia}
                        <tr data-item-type="{$multimedia->gal_tipo}" data-item-order="{$multimedia->gal_indice}" data-multimedia-id="{$multimedia->gal_codigo}">
            				<td data-role="titulo" class="col-lg-5 col-md-5">{$multimedia->gal_titulo}</td>
            				<td data-role="url" class="col-lg-4 col-md-4">{$multimedia->gal_archivo}</td>
            				<td data-role="tipo" class="col-lg-2 col-md-2">{$multimedia->gal_tipo}</td>
                            <td class="col-lg-1 col-md-1 text-right no-padding-left">
                                <button type="button" data-multimedia-role="delete" data-record-id="{$multimedia->gal_codigo}" class="btn btn-xs pull-right btn-white" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{t key='delete'}"><i class="fa fa-trash"></i></button>
                                <button type="button" data-multimedia-role="edit" data-record-id="{$multimedia->gal_codigo}" class="pull-right btn btn-xs btn-white" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{t key='edit'}"><i class="fa fa-pencil"></i></button>
                            </td>
                        </tr>
                    {foreachelse}
                        <tr data-role="no-multimedia" style="font-size: 14px !important"><td colspan="4"><center>{t key='dropzone.no_info'}</center></td></tr>
                    {/foreach}
                    {/if}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script type="text/html" id="preview-template">
	<div data-item-type="" data-item-order="" class="dz-preview dz-file-preview" data-dz-resource-id="">
		<div class="dz-details">
			<div class="dz-filename"><span data-dz-name></span></div>
			<div class="dz-size" data-dz-size></div>
			<img data-dz-thumbnail />
            <div data-dz-usage=""></div>
		</div>
		<button class="btn btn-success pull-left hidden" data-dz-properties=""><i class="fa fa-wrench"></i></button>
		<button class="btn btn-danger pull-right hidden" data-dz-remove=""><i class="fa fa-trash"></i></button>
		<div class="dz-progress"><span class="dz-upload" data-dz-uploadprogress></span></div>
		<div class="dz-success-mark"><span>✔</span></div>
		<div class="dz-error-mark"><span>✘</span></div>
		<div class="dz-error-message"><span data-dz-errormessage></span></div>
	</div>
</script>

<div class="modal inmodal fade" id="editDocumento" tabindex="-1" role="dialog"  aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">{t key='close'}</span></button>
				<h4 class="modal-title">{t key='dropzone.file_characteristics'}</h4>
			</div>
			<div class="modal-body">
				<div class="b-l col-sm-9">
                    <input name="gal_codigo" type="hidden" id="gal_codigo"/>
                    <div class="form-group">
								<label class="col-sm-3 control-label">{t key='title'}</label>
						<div class="col-sm-9">
                            <input name="gal_titulo" type="text" class="form-control" id="gal_titulo"/>
						</div>
					</div>
					<div class="clear15"></div>
                    <div class="form-group">
								<label class="col-sm-3 control-label">{t key='description'}</label>
						<div class="col-sm-9">
                            <textarea name="gal_descripcion" type="text" class="form-control" id="gal_descripcion" style="height: 130px;"></textarea>
						</div>
					</div>
					<div class="clear15"></div>
                    <div class="form-group hidden" id="rgb_color">
                        <label class="col-sm-3 control-label">Color</label>
                        <div class="col-sm-2">
                            <input type="text" name="rgb1" id="color1" value="#eecccc" size="6" class="form-control"><br/>
                        </div>
                        <div class="col-sm-2">
                            <input type="text" name="rgb2" id="color2" value="#eecccc" size="6" class="form-control"><br/>
                        </div>
                        <div class="col-sm-5"></div>
                    </div>
				</div>
				<div class="b-l col-sm-3">
					<img class="img-responsive" id="img"/>
					<div class="clear"></div>
				</div>
				<div class="clear15"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-white" data-dismiss="modal">{t key='cancel'}</button>
				<button type="button" class="btn btn-success" id="guardarDocumento">{t key='save'}</button>
			</div>
		</div>
	</div>
</div>

<div class="modal inmodal fade" id="editMultimedia" tabindex="-1" role="dialog"  aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">{t key='close'}</span></button>
				<h4 class="modal-title">{t key='dropzone.multimedia_characteristics'}</h4>
			</div>
			<div class="modal-body">
				<div class="b-l col-sm-12"><div data-role="form" enctype="multipart/form-data">
                    <input name="gal_codigo" type="hidden" id="gal_codigo"/>
                    <input name="subaccion" type="hidden" value="guardarMultimedia"/>
                    <input name="gal_grupo" type="hidden" id="gal_grupo" value="{$grupoBiblioteca}"/>
                    <input type="file" name="imagen" id="imagen" class="hidden"/>
                    <input type="hidden" name="gal_relacionado" id="gal_relacionado" value="{if $record}{$record->recordId()}{/if}"/>
                    <div class="form-group">
						<label class="col-sm-2 control-label">URL</label>
						<div class="col-sm-10">
                            <input name="gal_archivo" type="text" class="form-control" id="gal_archivo"/>
						</div>
					</div>
					<div class="clear15"></div>
                    <div class="form-group">
								<label class="col-sm-2 control-label">{t key='title'}<span class="pull-right oblig">(*)</span></label>
						<div class="col-sm-10">
                            <input name="gal_titulo" type="text" class="form-control" id="gal_titulo"/>
						</div>
					</div>
					<div class="clear15"></div>
                    <div class="form-group">
								<label class="col-sm-2 control-label">{t key='description'}</label>
						<div class="col-sm-10">
                            <textarea name="gal_descripcion" type="text" class="form-control" id="gal_descripcion"></textarea>
						</div>
					</div>
					<div class="clear15"></div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Imagen</label>
                        <div class="col-sm-10" id="uploadPreview"></div>
                    </div>
                    <div class="clear15"></div>
				</div></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-white" data-dismiss="modal">{t key='cancel'}</button>
				<button type="button" class="btn btn-success" id="guardarMultimedia">{t key='save'}</button>
			</div>
		</div>
	</div>
</div>
