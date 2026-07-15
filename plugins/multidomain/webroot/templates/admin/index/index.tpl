<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-12">
        <h2>{t key='welcome'} {$usuario->usr_nombre}</h2>
    </div>
</div>
<div class="wrapper wrapper-content animated fadeInRight index-bg">
        <div class="row">
            <div style="margin-left: 0px !important" class="row border-bottom white-bg page-heading">
            <div class="col-lg-12">
                <h2>{t key='summary'}</h2>
            </div>
        </div>
        {foreach $resumen as $tabla}
        <div class="col-lg-3">
            <div class="widget admin-home lazur-bg">
                <div class="row">
                    <div class="col-xs-12 text-center">
                        <i class="fa fa-{if $tabla.icon}{$tabla.icon}{else}external-link{/if} fa-3x"></i></span>
                    </div>
                    <div class="clear15"></div>
                    <div class="col-xs-12 text-center">
                    <span><b>{$tabla["titulo"]}: {$tabla.cantidad}</b></span>
                    </div>
                </div>
            </div>
        </div>
        {/foreach}
        <div style="margin-left: 0px !important" class="row border-bottom white-bg page-heading">
            <div class="col-lg-12">
                <h2>{t key='admin.quick_access'}</h2>
            </div>
        </div>
        {foreach $shortcuts as $shortcut}
        <div class="col-lg-3">
            <a data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{$shortcut['texto']}" href="{Koshkil::getLink($shortcut['url'])}"><div class="widget admin-home lazur-bg">
                <div class="row">
                    <div class="col-xs-12 text-center">
                        <i class="fa fa-{if $shortcut.icon}{$shortcut.icon}{else}external-link{/if} fa-3x"></i></span>
                    </div>
                    <div class="clear15"></div>
                    <div class="col-xs-12 text-center">
                    <span><b>{$shortcut["titulo"]}</b></span>
                    </div>
                </div>
            </div></a>
        </div>
        {/foreach}
    </div>
</div>
