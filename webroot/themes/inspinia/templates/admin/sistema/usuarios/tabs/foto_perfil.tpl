{rule_or_role role="strict" rule="subusuarios"}
<div id="foto-perfil" class="tab-pane">
    <div class="panel-body no-bb">
        <div class="form-group">
            <label class="col-sm-2 control-label">{t key='user.profile_image'}:</label>
            <div class="col-sm-10" id="imagen-perfil"{if $record->imagenPerfil} data-src="{$record->imagenPerfil->fullPath}"{/if}></div>
        </div>
        <div class="form-group">
            <div class="col-lg-3"></div>
            <div class="col-lg-6"><div id="foto-perfil-view" style="width:500px; height: 500px"></div></div>
            <div class="col-lg-3"></div>
        </div>
    </div>
</div>
{/rule_or_role}
