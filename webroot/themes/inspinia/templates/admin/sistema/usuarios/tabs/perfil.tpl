{rule_or_role role="strict" rule="subusuarios"}
<div id="perfil" class="tab-pane">
    <div class="panel-body no-bb">
        <div class="form-group">
            <label class="col-sm-2 control-label">{t key='city'}</label>
            <div class="col-sm-10"><input type="text" name="ciudad" class="form-control" value="{Koshkil::old('ciudad')}"></div>
        </div>
        <div class="form-group">
            <label class="col-sm-2 control-label">{t key='user.province'}</label>
            <div class="col-sm-10"><input type="text" name="provincia" autocomplete="no" class="form-control" value="{Koshkil::old('provincia')}"></div>
        </div>
        <div class="form-group">
            <label class="col-sm-2 control-label">{t key='user.birth_date'}</label>
            <div class="col-lg-2 col-md-2 col-sm-6">
                <div class="input-group">
                    <input type="text" name="fecha_nacimiento" id="fecha_nacimiento" autocomplete="no" class="form-control" value="{Koshkil::old('fecha_nacimiento')}">
                    <span class="input-group-addon"><i class="fa fa-fw fa-calendar"></i></span>
                </div>
            </div>
            <div class="col-lg-8 col-md-8 col-sm-6">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-2 control-label">{t key='user.national_id'}</label>
            <div class="col-sm-10"><input type="text" name="dni" autocomplete="no" class="form-control" value="{Koshkil::old('dni')}"></div>
        </div>
        <div class="form-group">
            <label class="col-sm-2 control-label">{t key='user.area_code'}</label>
            <div class="col-sm-10"><input type="text" name="codarea" class="form-control" value="{Koshkil::old('codarea')}"></div>
        </div>
        <div class="form-group">
            <label class="col-sm-2 control-label">{t key='phone'}</label>
            <div class="col-sm-10"><input type="text" name="telefono" class="form-control" value="{Koshkil::old('telefono')}"></div>
        </div>
    </div>
</div>
{/rule_or_role}
