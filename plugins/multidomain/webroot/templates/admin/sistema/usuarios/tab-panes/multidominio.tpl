{if $record && $record->hasRules("multidominio")}
<div id="multidominio" class="tab-pane">
    <div class="panel-body no-bb">
        <div class="form-group{if Koshkil::hasError('dominio')} has-error{/if}">
            <label class="col-sm-2 control-label">{t key='domain_name' domain='views' plugin='multidomain'}</label>
            <div class="col-sm-10"><input type="text" id="dominio" name="dominio" autocomplete="no" class="form-control" value="{Koshkil::old('dominio')}"></div>
        </div>
        <div class="form-group hidden">
            <label class="col-sm-2 control-label">{t key='access_qr' domain='views' plugin='multidomain'}</label>
            <div class="col-sm-10" id="domain-qr"></div>
        </div>
    </div>
</div>
{/if}
