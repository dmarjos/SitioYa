<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{Configure::read("Web.SiteName")}</title>

    <link href="{Koshkil::getLink('css/bootstrap.min.css')}" rel="stylesheet">

    {foreach Configure::read('styles') as $style}
    <link href="{$style}" rel="stylesheet">
    {/foreach}
    <link href="{Koshkil::getThemePath('css/animate.css')}" rel="stylesheet">
    <link href="{Koshkil::getThemePath('css/style.css')}" rel="stylesheet">

    <link rel="apple-touch-icon-precomposed" type="image/x-icon" href="{Koshkil::getThemePath('css/patterns/apple-touch-icon-72x72.webp')}" sizes="72x72" />
  	<link rel="apple-touch-icon-precomposed" type="image/x-icon" href="{Koshkil::getThemePath('css/patterns/apple-touch-icon-114x114.webp')}" sizes="114x114" />
  	<link rel="apple-touch-icon-precomposed" type="image/x-icon" href="{Koshkil::getThemePath('css/patterns/apple-touch-icon-144x144.webp')}" sizes="144x144" />
  	<link rel="icon" type="image/png" href="{Koshkil::getThemePath('css/patterns/favicon.webp')}" sizes="32x32">

    <script src="{Koshkil::getLink('/js/plugins/jquery/jquery-2.1.1.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/moment/moment.min.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/koshkil/core.js')}"></script>

    <script type="text/javascript">
    var MAIN_URL='{Koshkil::GetLink('/')}';
    </script>
</head>

<body class="front-ui">
    <div id="wrapper">
        <div id="page-wrapper" class="white-bg dashbard-1">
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
        </div>
      </div>
      
      {html_widget type="admin.scripts"}
      
      {include file="common/loading.tpl"}
    </div>
</body>
</html>
