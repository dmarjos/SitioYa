<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{Configure::read("Web.SiteName")} | CMS</title>

    <link href="{Koshkil::getLink('css/bootstrap.min.css')}" rel="stylesheet">
    {foreach Configure::read('styles') as $style}
    <link href="{$style}" rel="stylesheet">
    {/foreach}

    <link href="{Koshkil::getThemePath('css/style.css')}" rel="stylesheet">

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
        <div class="white-bg dashbard-1">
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
    </div>
</body>
<script type="text/javascript">
window.print();
</script>
</html>
