<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{Configure::read("Web.SiteName")} | {t key='admin.cms_title'}</title>

    <link href="{Koshkil::getLink('css/bootstrap.min.css')}" rel="stylesheet">
    <link href="{Koshkil::getLink('css/plugins/toastr/toastr.min.css')}" rel="stylesheet">
    <link href="{Koshkil::getLink('css/plugins/sweetalert/sweetalert.css')}" rel="stylesheet">
    {if Configure::read('Extensions.Chat.Enabled')!==false}
    <link href="{Koshkil::getLink('css/plugins/koshkil/chat.min.css')}?_={rand(0,time())}" rel="stylesheet">
    {/if}

    {foreach Configure::read('styles') as $style}
    <link href="{$style}" rel="stylesheet">
    {/foreach}

    <link href="{Koshkil::getThemePath('css/animate.css')}" rel="stylesheet">
    <link href="{Koshkil::getThemePath('css/style.css')}" rel="stylesheet">
    {if $usuario && $usuario->wlFavicon}
    <link rel="shortcut icon" href="{$usuario->wlFavicon->fullPath()}" type="image/x-icon"/>
    {else}
    <link rel="apple-touch-icon-precomposed" type="image/x-icon" href="{Koshkil::getThemePath('css/patterns/apple-touch-icon-72x72.webp')}" sizes="72x72" />
  	<link rel="apple-touch-icon-precomposed" type="image/x-icon" href="{Koshkil::getThemePath('css/patterns/apple-touch-icon-114x114.webp')}" sizes="114x114" />
  	<link rel="apple-touch-icon-precomposed" type="image/x-icon" href="{Koshkil::getThemePath('css/patterns/apple-touch-icon-144x144.webp')}" sizes="144x144" />
  	<link rel="icon" type="image/png" href="{Koshkil::getThemePath('css/patterns/favicon.webp')}" sizes="32x32">
    {/if}
    <script src="{Koshkil::getLink('/js/plugins/jquery/jquery-2.1.1.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/moment/moment.min.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/koshkil/core.js')}"></script>
    <script src="{Koshkil::getLink('/admin/js/i18n.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/koshkil/modules/plugins.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/koshkil/modules/translations.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/koshkil/plugins/formatters.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/koshkil/plugins/validators.js')}"></script>

    {if $usuario->usr_css_scheme}
    <link href="{Koshkil::getThemePath('schemes/css/')}{$usuario->usr_css_scheme}.css" rel="stylesheet">
    {else if $usuario->usr_codigo!=1}
    <link href="{Koshkil::getThemePath('schemes/css/')}hardnet.css" rel="stylesheet">
    {/if}

    <script type="text/javascript">
    var MAIN_URL='{Koshkil::GetLink('/')}';
    </script>
</head>

<body>
    <div id="wrapper">
        {include file="common/menu.tpl"}
        <div id="page-wrapper" class="white-bg dashbard-1">
            <div class="row border-bottom">
                <nav class="navbar navbar-static-top{if $usuario->impersonated} impersonated{/if}" role="navigation" style="margin-bottom: 0">
        			<div class="navbar-header">
        				<a class="navbar-minimalize minimalize-styl-2 btn btn-success" href="#"><i class="fa fa-bars"></i> </a>
        			</div>
                    <ul class="nav navbar-top-links navbar-right">
                        <li>
                            <span class="m-r-sm text-muted welcome-message">{t key='admin.welcome_cms' site_name=Configure::read('Web.SiteName')}{if $usuario->impersonated} - {t key='admin.impersonating'}{/if}</span>
                        </li>
                        {include file="common/language_switcher.tpl"}
                        {include_plugins folder="admin/common/header"}
                        <li>
                            <a href="{Koshkil::getLink("/admin/logout")}">
                                <i class="fa fa-sign-out"></i> {t key='logout'}
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="wrapper wrapper-content">
                        {if $template}
                        {html_include file="{$template}"}
                        {/if}
                    </div>
                </div>
            </div>
        </div>
        <div class="footer">
            <div class="pull-right">
            </div>
            <div>
                {t key='admin.footer'} <strong>Copyright</strong> <a href="https://www.hardnet.com.ar">{Configure::read('Web.SiteName')}</a> &copy; {date('Y')}
            </div>
        </div>
      </div>


    {html_widget type="admin.scripts"}
    {include_plugins_scripts file="admin/common/main.js"}

    {include file="common/loading.tpl"}
</body>
</html>
