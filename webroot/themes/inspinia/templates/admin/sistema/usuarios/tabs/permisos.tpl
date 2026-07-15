<div id="permisos" class="tab-pane">
<div class="panel-body no-bb">
    <div class="form-group{if Koshkil::hasError('roles')} has-error{/if}">
        <label class="col-sm-2 control-label">{t key='user.assigned_roles'}</label>
        <div class="col-sm-10">
            <div class="row">
                {foreach $roles as $rol}
                <div class="col-sm-4">
                    <div class="checkbox checkbox-primary checkbox-inline">
                        <input type="checkbox" name="roles[{$rol->rol_codigo}]" id="inlineCheckbox{$rol->rol_codigo}" value="{$rol->rol_codigo}"{if $record && $record->hasRoles($rol->rol_nombre)} checked="checked"{/if}>
                        <label for="inlineCheckbox{$rol->rol_codigo}">{$rol->rol_nombre}</label>
                    </div>
                </div>
                {/foreach}
            </div>
        </div>
    </div>
    {rule_or_role role="Superusuario" rule="usuario.add"}
    <div class="form-group">
        <label class="col-sm-2 control-label">{t key='user.enabled_roles'}</label>
        <div class="col-sm-10">
            <div class="row">
                {foreach $roles_habilitados as $rol}
                <div class="col-sm-4">
                    <div class="checkbox checkbox-primary checkbox-inline">
                        <input type="checkbox" name="roles_habilitados[{$rol->rol_codigo}]" id="inlineCheckboxHabilitados{$rol->rol_codigo}" value="{$rol->rol_codigo}"{if $record && $record->hasEnabledRoles($rol->rol_nombre)} checked="checked"{/if}>
                        <label for="inlineCheckboxHabilitados{$rol->rol_codigo}">{$rol->rol_nombre}</label>
                    </div>
                </div>
                {/foreach}
            </div>
        </div>
    </div>
    {/rule_or_role}
</div>
</div>
