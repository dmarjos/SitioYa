{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
    <div class="ibox-content">
        <form id="usersForm" role="form" method="post" class="form-horizontal" action="{Configure::read('PHP_SELF')}">
            {if isset($record)}
            <input type="hidden" name="action" value="actualizar"/>
            <input type="hidden" name="id" value="{$record->recordId()}"/>
            {else}
            <input type="hidden" name="action" value="insertar"/>
            {/if}

            <ul class="nav nav-tabs" >
                <li class="active"><a data-toggle="tab" href="#login">{t key='user.tab_login'}</a></li>
                {if !isset($ruleFilter)}
                <li><a data-toggle="tab" href="#permisos">{t key='user.tab_permissions'}</a></li>
                {/if}
                {rule_or_role role="Superusuario" rule="usuario.add"}
                <li><a data-toggle="tab" href="#marca-blanca">{t key='user.tab_white_label'}</a></li>
                <li><a data-toggle="tab" href="#ftp">{t key='user.tab_ftp'}</a></li>
                {/rule_or_role}
                {rule_or_role role="strict" rule="subusuarios"}
                <li><a data-toggle="tab" href="#perfil">{t key='user.tab_profile'}</a></li>
                <li><a data-toggle="tab" href="#foto-perfil">{t key='user.tab_photo'}</a></li>
                {/rule_or_role}
                {if $record}
                {include_plugins folder="admin/sistema/usuarios/head/tabs"}
                {/if}
            </ul>
            <div class="tab-content">
                <div id="login" class="tab-pane active">
                    <div class="panel-body no-bb">
                        <div class="form-group{if Koshkil::hasError('nombre')} has-error{/if}">
                            <label class="col-sm-2 control-label">{t key='username'}<span class="pull-right oblig">(*)</span></label>
                            <div class="col-sm-10"><input type="text" name="user" class="form-control" value="{Koshkil::old('user')}"></div>
                        </div>
                        <div class="form-group{if Koshkil::hasError('password')} has-error{/if}">
                            <label class="col-sm-2 control-label">{t key='password'}<span class="pull-right oblig">(*)</span></label>
                            <div class="col-sm-10"><input type="password" name="password" autocomplete="no" class="form-control" value="{Koshkil::old('password')}"></div>
                        </div>
                        <div class="form-group{if Koshkil::hasError('re_password')} has-error{/if}">
                            <label class="col-sm-2 control-label">{t key='user.verify_password'}<span class="pull-right oblig">(*)</span></label>
                            <div class="col-sm-10"><input type="password" name="re_password" autocomplete="no" class="form-control" value="{Koshkil::old('re_password')}"></div>
                        </div>
                        <div class="form-group{if Koshkil::hasError('email')} has-error{/if}">
                            <label class="col-sm-2 control-label">{t key='email'}<span class="pull-right oblig">(*)</span></label>
                            <div class="col-sm-10"><input type="text" name="email" class="form-control" value="{Koshkil::old('email')}"></div>
                        </div>
                        <div class="form-group{if Koshkil::hasError('nombre')} has-error{/if}">
                            <label class="col-sm-2 control-label">{t key='name'}<span class="pull-right oblig">(*)</span></label>
                            <div class="col-sm-10"><input type="text" name="nombre" class="form-control" value="{Koshkil::old('nombre')}"></div>
                        </div>
                        <div class="form-group{if Koshkil::hasError('apellido')} has-error{/if}">
                            <label class="col-sm-2 control-label">{t key='lastname'}</label>
                            <div class="col-sm-10"><input type="text" name="apellido" class="form-control" value="{Koshkil::old('apellido')}"></div>
                        </div>
                    </div>
                </div>
                {if !isset($ruleFilter)}
                {include file="sistema/usuarios/tabs/permisos.tpl"}
                {/if}
                {rule_or_role role="Superusuario" rule="usuario.add"}
                {include file="sistema/usuarios/tabs/marca_blanca.tpl"}
                {include file="sistema/usuarios/tabs/ftp.tpl"}
                {/rule_or_role}
                {include file="sistema/usuarios/tabs/perfil.tpl"}
                {include file="sistema/usuarios/tabs/foto_perfil.tpl"}
                {if $record}
                {include_plugins folder="admin/sistema/usuarios/tab-panes"}
                {/if}
            </div>
            <div class="clear15"></div>
            <div class="form-group">
                <div class="col-sm-10 col-sm-offset-2">
                    {rule_or_role role="Superusuario" rule="usuario.add"}
                    <a class="btn btn-white" href="{Koshkil::getLink('/admin/sistema/usuarios/listado')}"><i class="fa fa-times"></i>&nbsp;{t key='cancel'}</a>
                    {/rule_or_role}
                    {rule_or_role rule="subusuarios.add"}
                    {if Configure::check('System.Javascript.config.Usuarios.url')}
                    {assign var="urlListado" value="{Configure::read('System.Javascript.config.Usuarios.url')}"}
                    {else}
                    {assign var="urlListado" value="/admin/usuarios"}
                    {/if}
                    <a class="btn btn-white" href="{Koshkil::getLink($urlListado)}/listado"><i class="fa fa-times"></i>&nbsp;{t key='cancel'}</a>
                    {/rule_or_role}
                    <button class="btn btn-success" type="submit"><i class="fa fa-check"></i>&nbsp;{t key='save'}</button>
                    {rule_or_role role="Superusuario|Administrador" rule="impersonar"}
                    {if $record && !isset($ruleFilter)}
                    <a class="btn btn-white" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{t key='user.impersonate'}" href="{Koshkil::getLink('/admin/sistema/usuarios/personificar/')}{$record->recordId()}"><i class="fa fa-id-card-o"></i>&nbsp;{t key='user.impersonate'}</a>
                    {/if}
                    {/rule_or_role}
                </div>
            </div>
        </form>
        {include file="common/required_fields.tpl"}
    </div>
</div>
{include_plugins folder="admin/sistema/usuarios/modals"}
