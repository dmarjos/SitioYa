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
        <div class="dz-image">
            <a style="cursor: zoom-in !important;" title="{if $imagen->gal_titulo}{$imagen->gal_titulo}{else}{$imagen->gal_archivo}{/if}" href="{$imagen->fullPath()}" data-gallery="">
                <img data-dz-thumbnail="" alt="{if $imagen->gal_titulo}{$imagen->gal_titulo}{else}{$imagen->gal_archivo}{/if}" src="{$imagen->fullPath()}"/>
            </a>
            <div class="dz-details">
                <div class="dz-size">
                    <span data-dz-size="">{$imagen->fileSize("K")}<strong/></span>
                </div>
                <div class="dz-filename">
                    <span data-dz-name="">{$imagen->gal_archivo}</span>
                </div>
            </div>
            <button class="btn btn-success pull-left" data-dz-properties=""><i class="fa fa-wrench"></i></button>
            <button class="btn btn-danger pull-right" data-dz-remove=""><i class="fa fa-trash"></i></button>
        </div>
    </div>
    {/if}{/foreach}
</div>
<div class="alert alert-warning hidden">{t key='dropzone.attention_unassigned'}</div>
<div class="row">
    <button id="procesar-dropzone" type="button" class="btn btn-success pull-right hidden">{if $buttonsTexts["biblioteca-assign"]}{$buttonsTexts["biblioteca-assign"]}{else}{t key='dropzone.save_images'}{/if}</button>
</div>
<div class="clear20"></div>
<div id="dropzone-biblioteca" data-max-filesize="{$max_filesize}" class="dropzone" method="POST" action="{Koshkil::getLink('/admin/ajax/biblioteca')}">
    <input type="hidden" name="dzaction" value="uploadPhotos"/>
    <input type="hidden" name="gal_grupo" value="{$grupoBiblioteca}"/>
    <input type="hidden" name="gal_relacionado" id="gal_relacionado" value="{if $relacionado}{$relacionado}{/if}"/>
    <div class="dropzone-previews"></div>
</div>
<script type="text/html" id="preview-template">
<div class="dz-preview dz-image-preview">
	<div class="dz-image">
		<img data-dz-thumbnail="" alt="" src=""/>
		<div class="dz-details">
			<div class="dz-size">
				<span data-dz-size=""><strong/> MB</span>
			</div>
			<div class="dz-filename">
				<span data-dz-name=""/>
			</div>
		</div>
		<div class="dz-progress">
			<span class="dz-upload" data-dz-uploadprogress=""/>
		</div>
		<div class="dz-error-message">
			<span data-dz-errormessage=""/>
		</div>
		<div class="dz-success-mark">
			<svg width="54px" height="54px" viewBox="0 0 54 54" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
				<title>Check</title>
				<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
					<path d="M23.5,31.8431458 L17.5852419,25.9283877 C16.0248253,24.3679711 13.4910294,24.366835 11.9289322,25.9289322 C10.3700136,27.4878508 10.3665912,30.0234455 11.9283877,31.5852419 L20.4147581,40.0716123 C20.5133999,40.1702541 20.6159315,40.2626649 20.7218615,40.3488435 C22.2835669,41.8725651 24.794234,41.8626202 26.3461564,40.3106978 L43.3106978,23.3461564 C44.8771021,21.7797521 44.8758057,19.2483887 43.3137085,17.6862915 C41.7547899,16.1273729 39.2176035,16.1255422 37.6538436,17.6893022 L23.5,31.8431458 Z M27,53 C41.3594035,53 53,41.3594035 53,27 C53,12.6405965 41.3594035,1 27,1 C12.6405965,1 1,12.6405965 1,27 C1,41.3594035 12.6405965,53 27,53 Z" stroke-opacity="0.198794158" stroke="#747474" fill-opacity="0.816519475" fill="#FFFFFF"/>
				</g>
			</svg>
		</div>
		<div class="dz-error-mark">
			<svg width="54px" height="54px" viewBox="0 0 54 54" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
				<title>Error</title>
				<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
					<g stroke="#747474" stroke-opacity="0.198794158" fill="#FFFFFF" fill-opacity="0.816519475">
						<path d="M32.6568542,29 L38.3106978,23.3461564 C39.8771021,21.7797521 39.8758057,19.2483887 38.3137085,17.6862915 C36.7547899,16.1273729 34.2176035,16.1255422 32.6538436,17.6893022 L27,23.3431458 L21.3461564,17.6893022 C19.7823965,16.1255422 17.2452101,16.1273729 15.6862915,17.6862915 C14.1241943,19.2483887 14.1228979,21.7797521 15.6893022,23.3461564 L21.3431458,29 L15.6893022,34.6538436 C14.1228979,36.2202479 14.1241943,38.7516113 15.6862915,40.3137085 C17.2452101,41.8726271 19.7823965,41.8744578 21.3461564,40.3106978 L27,34.6568542 L32.6538436,40.3106978 C34.2176035,41.8744578 36.7547899,41.8726271 38.3137085,40.3137085 C39.8758057,38.7516113 39.8771021,36.2202479 38.3106978,34.6538436 L32.6568542,29 Z M27,53 C41.3594035,53 53,41.3594035 53,27 C53,12.6405965 41.3594035,1 27,1 C12.6405965,1 1,12.6405965 1,27 C1,41.3594035 12.6405965,53 27,53 Z"/>
					</g>
				</g>
			</svg>
		</div>
		<button class="btn btn-success pull-left hidden" data-dz-properties=""><i class="fa fa-wrench"></i></button>
		<button class="btn btn-danger pull-right hidden" data-dz-remove=""><i class="fa fa-trash"></i></button>
	</div>
</div>
</script>