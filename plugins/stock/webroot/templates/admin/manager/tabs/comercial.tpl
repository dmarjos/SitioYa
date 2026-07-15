<div class="form-group">
    <label class="col-sm-2 control-label">{t key='external_code' domain='views' plugin='stock'}</label>
    <div class="col-sm-3">
        <div class="input-group">
            <input type="text" class="form-control" name="codigo_externo" value="{Koshkil::old("codigo_externo")}"/>
            <span class="input-group-addon"><i class="fa fa-fw fa-barcode"></i></span>
        </div>
    </div>
    <div class="col-sm-7">
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='stock_quantity' domain='views' plugin='stock'}</label>
    <div class="col-sm-3">
        <div class="input-group">
            <input type="text" class="form-control" name="stock" value="{Koshkil::old("stock")}"/>
            <span class="input-group-addon"><i class="fa fa-fw fa-bar-chart"></i></span>
        </div>
    </div>
    <div class="col-sm-7">
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='price_normal' domain='views' plugin='stock'}</label>
    <div class="col-sm-3">
        <div class="input-group">
            <input type="text" class="form-control" name="precio" id="precio" value="{Koshkil::old("precio")}"/>
            <span class="input-group-addon"><i class="fa fa-fw fa-dollar"></i></span>
        </div>
    </div>
    <div class="col-sm-7">
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='price_hot' domain='views' plugin='stock'}</label>
    <div class="col-sm-3">
        <div class="input-group">
            <input type="text" class="form-control" name="precio2" id="precio2" value="{Koshkil::old("precio2")}"/>
            <span class="input-group-addon"><i class="fa fa-fw fa-dollar"></i></span>
        </div>
    </div>
    <div class="col-sm-7">
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='hot_price_expiration' domain='views' plugin='stock'}</label>
    <div class="col-sm-1">
        <div class="switch">
            <div class="onoffswitch">
                <input name="venc_oferta" type="checkbox"{if Koshkil::old('venc_oferta')=='1'} checked=""{/if} class="onoffswitch-checkbox" id="venc_oferta">
                <label class="onoffswitch-label" for="venc_oferta">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="input-group">
            <input type="text" name="vencimiento_oferta" {if Koshkil::old('venc_oferta')!='1'}disabled="disabled" {/if}class="form-control" value="{if Koshkil::old('venc_oferta')=='1'}{$record->pro_precio2_hasta}{/if}" id="vencimiento_oferta"/>
            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
        </div>
    </div>
    <div class="col-sm-6">
    </div>
</div>
