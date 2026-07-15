{rule_or_role role="Superusuario"}
<div id="adicionales" class="tab-pane">
    <div class="panel-body no-bb">
        <div class="form-group">
            <label class="col-sm-2 control-label">{t key='max_storage' domain='views' plugin='opciones'}</label>
            <div class="col-sm-2">
                <div class="input-group">
                    <input type="number" min="0.1" max="3" step="0.1" name="max_quota" class="form-control" value="{Koshkil::old('max_quota')}">
                    <span class="input-group-addon">GB</span>
                </div>
            </div>
            <div class="col-sm-7"></div>
        </div>
    </div>
</div>
{/rule_or_role}