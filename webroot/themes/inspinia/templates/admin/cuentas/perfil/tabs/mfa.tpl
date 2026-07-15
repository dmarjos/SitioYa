<div class="form-group">
    <label class="col-sm-2 control-label">{t key='mfa.enable_label'}</label>
    <div class="col-sm-10">
        <div class="switch">
            <div class="onoffswitch">
                <input name="enable_mfa" value="1" type="checkbox"{if Koshkil::old('enable_mfa')=='1'} checked=""{/if} class="onoffswitch-checkbox" id="enable_mfa">
                <label class="onoffswitch-label" for="enable_mfa">
                    <span class="onoffswitch-inner"></span>
                    <span class="onoffswitch-switch"></span>
                </label>
            </div>
        </div>
    </div>
</div>
{assign var="mfa_hidden" value="0"}
{if Koshkil::old('enable_mfa') == '0' || (Koshkil::old('enable_mfa')=='1' && Koshkil::old('enabled_mfa')=='1')}
    {assign var="mfa_hidden" value="1"}
{/if}
<div class="form-group{if $mfa_hidden == "1"} hidden{/if}" data-role="mfa">
    <label class="col-sm-2 control-label">{t key='mfa.qr_code'}</label>
    <div class="col-sm-10" data-role="authenticator-qr" id="mfa-qr"></div>
</div>
<div class="form-group{if $mfa_hidden == "1"} hidden{/if}" data-role="mfa">
    <label class="col-sm-2 control-label">{t key='mfa.pin_digits'}</label>
    <div class="col-sm-5"><input class="form-control" type="text" id="mfa-verification-pin" maxlength="6"/></div>
    <div class="col-sm-5"><button class="btn btn-success" id="validarPin" type="button"><i class="fa fa-check"></i>&nbsp;{t key='mfa.enable_button'}</button></div>
</div>
