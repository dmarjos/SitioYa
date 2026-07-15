<div class="form-group">
    <label class="col-sm-2 control-label">{t key='address'}</label>
    <div class="col-sm-10"><input type="text" name="direccion" class="form-control" value="{Koshkil::old('direccion')}"></div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='city'}</label>
    <div class="col-sm-10"><input type="text" name="ciudad" class="form-control" value="{Koshkil::old('ciudad')}"></div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='province' domain='views' plugin='stock'}</label>
    <div class="col-sm-10"><input type="text" name="provincia" autocomplete="no" class="form-control" value="{Koshkil::old('provincia')}"></div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='surface' domain='views' plugin='stock'}</label>
    <div class="col-sm-10"><input type="text" name="superficie" autocomplete="no" class="form-control" value="{Koshkil::old('superficie')}"></div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='coordinates'}</label>
    <div class="col-sm-10">
        <div class="input-group">
            <input type="text" id="coordenadas" name="coordenadas" autocomplete="no" class="form-control" placeholder="Ej: -32.9386857,-60.653927" value="{Koshkil::old('coordenadas')}">
            <span class="input-group-addon" id="map-picker"><i class="fa fa-fw fa-map-marker"></i></span>
        </div>
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='reserved' domain='views' plugin='stock'}</label>
    <div class="col-sm-4">
        <div class="switch">
            <div class="onoffswitch">
                <input name="reservado" type="checkbox"{if Koshkil::old('reservado')=='1'} checked=""{/if} class="onoffswitch-checkbox" id="reservado">
                <label class="onoffswitch-label" for="reservado">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>
    </div>
    <label class="col-sm-2 control-label">{t key='sold' domain='views' plugin='stock'}</label>
    <div class="col-sm-4">
        <div class="switch">
            <div class="onoffswitch">
                <input name="vendido" type="checkbox"{if Koshkil::old('vendido')=='1'} checked=""{/if} class="onoffswitch-checkbox" id="vendido">
                <label class="onoffswitch-label" for="vendido">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>
    </div>
</div>
