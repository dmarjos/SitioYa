{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
    <div class="ibox-content">
        <form id="usersForm" role="form" method="post" class="form-horizontal" action="{Configure::read('PHP_SELF')}">
            <input type="hidden" name="action" value="actualizar"/>

            <ul class="nav nav-tabs" >
                <li class="active"><a data-toggle="tab" href="#principal">{t key='user.tab_principal'}</a></li>
                <li><a data-toggle="tab" href="#mfa">{t key='mfa.enable_label'}</a></li>
                {include_plugins folder="admin/cuentas/perfil/head/tabs"}
            </ul>
            <div class="tab-content">
                <div id="principal" class="tab-pane active">
                    <div class="panel-body no-bb">
                        {include file="cuentas/perfil/tabs/general.tpl"}
                    </div>
                </div>
                <div id="mfa" class="tab-pane">
                    <div class="panel-body no-bb">
                        {include file="cuentas/perfil/tabs/mfa.tpl"}
                    </div>
                </div>
                {include_plugins folder="admin/cuentas/perfil/tab-panes"}
            </div>
            <div class="clear15"></div>
            <div class="form-group">
                <div class="col-sm-10 col-sm-offset-2">
                    <a class="btn btn-white" href="{Koshkil::getLink('/admin')}"><i class="fa fa-times"></i>&nbsp;{t key='cancel'}</a>
                    <button class="btn btn-success" type="submit"><i class="fa fa-check"></i>&nbsp;{t key='save'}</button>
                </div>
            </div>
        </form>
        {include file="common/required_fields.tpl"}
    </div>
</div>
