<div class="form-group">
    <label class="col-sm-2 control-label">{t key='attached_file' domain='views' plugin='stock'}</label>
    <div class="col-sm-10"{if $record && $record->pro_adjunto} data-src="{$record->pro_adjunto}"{/if} id="adjunto">
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='active_product' domain='views' plugin='stock'}</label>
    <div class="col-sm-10">
        <div class="switch">
            <div class="onoffswitch">
                <input name="estado" type="checkbox"{if Koshkil::old('estado')=='1'} checked=""{/if} class="onoffswitch-checkbox" id="estado">
                <label class="onoffswitch-label" for="estado">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='featured_product' domain='views' plugin='stock'}</label>
    <div class="col-sm-10">
        <div class="switch">
            <div class="onoffswitch">
                <input name="destacado" type="checkbox"{if Koshkil::old('destacado')=='1'} checked=""{/if} class="onoffswitch-checkbox" id="destacado">
                <label class="onoffswitch-label" for="destacado">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='hot_product' domain='views' plugin='stock'}</label>
    <div class="col-sm-10">
        <div class="switch">
            <div class="onoffswitch">
                <input name="hot" type="checkbox"{if Koshkil::old('hot')=='1'} checked=""{/if} class="onoffswitch-checkbox" id="hot">
                <label class="onoffswitch-label" for="hot">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='free_shipping' domain='views' plugin='stock'}</label>
    <div class="col-sm-10">
        <div class="switch">
            <div class="onoffswitch">
                <input name="envio" type="checkbox"{if Koshkil::old('envio')=='1'} checked=""{/if} class="onoffswitch-checkbox" id="envio">
                <label class="onoffswitch-label" for="envio">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='has_financing' domain='views' plugin='stock'}</label>
    <div class="col-sm-10">
        <div class="switch">
            <div class="onoffswitch">
                <input name="financiado" type="checkbox"{if Koshkil::old('financiado')=='1'} checked=""{/if} class="onoffswitch-checkbox" id="financiado">
                <label class="onoffswitch-label" for="financiado">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>
    </div>
</div>
