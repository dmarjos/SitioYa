<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-12">
        <h2>Bienvenido {$usuario->usr_nombre}</h2>
    </div>
</div>
<div class="wrapper wrapper-content animated fadeInRight index-bg">
    <div class="row">
        {rule_or_role role="strictRules" rule="subusuarios|filesystem|noticias|productos|galerias|sliders|videos"}
        {rule_or_role role="strictRules" rule="subusuarios"}
        <div class="col-lg-3">
            <div class="widget style1 admin-home subusuarios-bg">
                <div class="row">
                    <div class="col-xs-4 text-left">
                        <i class="fa fa-users fa-4x"></i>
                    </div>
                    <div class="col-xs-8 text-right">
                        <span>Usuarios</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <h2 class="font-bold">{$usuarios}</h2>
                    </div>
                </div>
            </div>
        </div>
        {/rule_or_role}
        {rule_or_role role="strictRules" rule="filesystem"}
        <div class="col-lg-3">
            <div class="widget style1 admin-home filesystem-bg">
                <div class="row">
                    <div class="col-xs-4">
                        <i class="fa fa-file fa-4x"></i>
                    </div>
                    <div class="col-xs-8 text-right">
                        <span>Archivos</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <h2 class="font-bold">{$archivos}</h2>
                    </div>
                </div>
            </div>
        </div>
        {/rule_or_role}
        {rule_or_role role="strictRules" rule="noticias"}
        <div class="col-lg-3">
            <div class="widget style1 admin-home noticias-bg">
                <div class="row">
                    <div class="col-xs-4">
                        <i class="fa fa-newspaper-o fa-4x"></i>
                    </div>
                    <div class="col-xs-8 text-right">
                        <span>Noticias</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <h2 class="font-bold">{$noticias}</h2>
                    </div>
                </div>
            </div>
        </div>
        {/rule_or_role}
        {rule_or_role role="strictRules" rule="productos"}
        <div class="col-lg-3">
            <div class="widget style1 admin-home productos-bg">
                <div class="row">
                    <div class="col-xs-4">
                        <i class="fa fa-shopping-cart fa-4x"></i>
                    </div>
                    <div class="col-xs-8 text-right">
                        <span>Productos</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <h2 class="font-bold">{$productos}</h2>
                    </div>
                </div>
            </div>
        </div>
        {/rule_or_role}
        {rule_or_role role="strictRules" rule="galerias"}
        <div class="col-lg-3">
            <div class="widget style1 admin-home galerias-bg">
                <div class="row">
                    <div class="col-xs-4">
                        <i class="fa fa-picture-o fa-4x"></i>
                    </div>
                    <div class="col-xs-8 text-right">
                        <span>Galer&iacute;a de Im&aacute;genes</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <h2 class="font-bold">{$galerias}</h2>
                    </div>
                </div>
            </div>
        </div>
        {/rule_or_role}
        {rule_or_role role="strictRules" rule="sliders"}
        <div class="col-lg-3">
            <div class="widget style1 admin-home sliders-bg">
                <div class="row">
                    <div class="col-xs-4">
                        <i class="fa fa-slideshare fa-4x"></i>
                    </div>
                    <div class="col-xs-8 text-right">
                        <span>Sliders</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <h2 class="font-bold">{$sliders}</h2>
                    </div>
                </div>
            </div>
        </div>
        {/rule_or_role}
        {rule_or_role role="strictRules" rule="videos"}
        <div class="col-lg-3">
            <div class="widget style1 admin-home videos-bg">
                <div class="row">
                    <div class="col-xs-4">
                        <i class="fa fa-film fa-4x"></i>
                    </div>
                    <div class="col-xs-8 text-right">
                        <span>Videos</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <h2 class="font-bold">{$videos}</h2>
                    </div>
                </div>
            </div>
        </div>
        {/rule_or_role}
        <div class="clear20"></div>
        {/rule_or_role}

        <div style="margin-left: 0px !important" class="row border-bottom white-bg page-heading">
            <div class="col-lg-12">
                <h2>Accesos Rapidos</h2>
            </div>
        </div>
        {foreach $shortcuts as $shortcut}
        <div class="col-lg-3">
        <a data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{$shortcut['texto']}" href="{Koshkil::getLink($shortcut['url'])}"><div class="widget admin-home {if $shortcut.class}{$shortcut.class}{else}lazur-bg{/if}">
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
