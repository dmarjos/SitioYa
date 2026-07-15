<div class="form-group">
    <label class="col-sm-2 control-label">{t key='category'}<span class="pull-right oblig">(*)</span></label>
    <div class="col-sm-10">
        <select name="categoria" class="form-control" data-required="required" id="categoria">
            <option value="">{t key='select_category'}</option>
            {foreach $categorias as $categoria}
            {assign var="selected" value=""}
            {if $record && $record->cat_codigo==$categoria.cat_codigo}
            {assign var="selected" value="true"}
            {/if}
            <option data-selected="{$selected}" value="{$categoria.cat_codigo}"{if $selected=="true"} selected="selected"{/if}>{$categoria.cat_nombre}</option>
            {/foreach}
        </select>
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='tags_label' domain='views' plugin='noticias'}</label>
    <div class="col-sm-10">
        <div class="input-group">
            <input type="text" name="etiquetas" data-available="{$etiquetas_disponibles|php_json_encode:true}" class="form-control" value="{if isset($record)}{$record->etiquetas()}{/if}" id="tags"/>
            <span class="input-group-addon"><i class="fa fa-tag"></i></span>
        </div>
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='other_tags' domain='views' plugin='noticias'}</label>
    <div class="col-sm-10" id="otras_etiquetas"></div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='published' domain='views' plugin='noticias'}</label>
    <div class="col-sm-2">
        <div class="switch">
            <div class="onoffswitch">
                <input name="estado" type="checkbox"{if Koshkil::old('estado')=='1'} checked="checked"{/if} class="onoffswitch-checkbox" id="estado">
                <label class="onoffswitch-label" for="estado">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>
    </div>
    <label class="col-sm-8"><small>{t key='draft_helper' domain='views' plugin='noticias'}</small></label>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='created_label' domain='views' plugin='noticias'}</label>
    <div class="col-sm-3">
        <div class="input-group">
            <input type="text" name="fecha" disabled="disabled" class="form-control" value="{if isset($record)}{$record->not_fecha}{else}{date("d/m/Y H:i:s")}{/if}" id="fecha"/>
            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
        </div>
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='publication_date' domain='views' plugin='noticias'}</label>
    <div class="col-sm-3">
        <div class="input-group">
            <input type="text" name="fecha_publicacion" class="form-control" value="{if isset($record)}{$record->not_fecha_publicacion}{else}{date("d/m/Y")}{/if}" id="fecha_publicacion"/>
            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
        </div>
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='header_image'}:</label>
    <div class="col-sm-10" id="portada"{if isset($record) && $record->imagenCabecera(true)} data-src="{$record->imagenCabecera}"{/if}></div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='coordinates'}</label>
    <div class="col-sm-5">
        <div class="input-group">
            <span class="input-group-addon">{t key='latitude'}</span>
            <input type="text" name="latitud" class="form-control" value="{if isset($record)}{$record->not_latitud}{/if}" id="latitud"/>
        </div>
    </div>
    <div class="col-sm-5">
        <div class="input-group">
            <span class="input-group-addon">{t key='longitude'}</span>
            <input type="text" name="longitud" class="form-control" value="{if isset($record)}{$record->not_longitud}{/if}" id="longitud"/>
        </div>
    </div>
</div>
