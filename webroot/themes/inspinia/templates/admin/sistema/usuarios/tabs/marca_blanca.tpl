<div id="marca-blanca" class="tab-pane">
    <div class="panel-body no-bb">
        <div class="form-group{if Koshkil::hasError('empresa')} has-error{/if}">
            <label class="col-sm-2 control-label">{t key='user.access_url'}<span class="pull-right oblig">(*)</span></label>
            <div class="col-sm-10"><input type="text" name="empresa" class="form-control" value="{Koshkil::old('empresa')}"></div>
        </div>
        <div class="form-group{if Koshkil::hasError('titulo')} has-error{/if}">
            <label class="col-sm-2 control-label">{t key='title'}</label>
            <div class="col-sm-10"><input type="text" name="titulo" class="form-control" value="{Koshkil::old('titulo')}"></div>
        </div>
        <div class="form-group">
            <label class="col-sm-2 control-label">{t key='user.color_scheme'}</label>
            <div class="col-sm-10">
                <select class="form-control" name="css_scheme">
                    <option value="">{t key='user.select_color_scheme'}</option>
                    {foreach $schemes as $scheme}
                    <option value="{$scheme}"{if Koshkil::old('css_scheme')==$scheme} selected{/if}>{$scheme}</option>
                    {/foreach}
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-2 control-label">{t key='user.logo'}:</label>
            <div class="col-sm-10" id="logo-archivo"{if $record->wlLogo} data-src="{$record->wlLogo->fullPath}"{/if}></div>
        </div>
        <div class="form-group">
            <label class="col-sm-2 control-label">{t key='user.favicon'}:</label>
            <div class="col-sm-10" id="favicon-archivo"{if $record->wlFavicon} data-src="{$record->wlFavicon->fullPath}"{/if}></div>
        </div>
    </div>
</div>
