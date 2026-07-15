<!DOCTYPE html>
<html lang="es">
<head>
    <!--title>{$title}</title-->
    <meta charset="utf-8">

	<!-- Etiquetas SEO Principales -->
	<meta property="fb:pages" content="959755864057781" />

	{if !$entradas || count($entradas)>1}
	<title>{$title} {if $seo_record.seo_titulo} | {$seo_record.seo_titulo}{/if}</title>
	<meta name="description" content="{if $seo_record.seo_descripcion}{$seo_record.seo_descripcion}{else}Servicios de alojamiento web, consultoría TI, desarrollo de software, aplicaciones web, marketing digital y diseño web profesional en Argentina{/if}">
	<meta name="keywords" content="{if $seo_record.seo_keywords}{$seo_record.seo_keywords}{else}dmitc, diseño web, alojamiento web, servidores web, desarrollo web, desarrollo de software, servidor dedicado, argentina{/if}">
	{else if $entradas && count($entradas)==1}
	<title>{if $seo_record.seo_titulo}{$seo_record.seo_titulo}{else}{$entradas[0].blen_titulo}{/if}</title>
	<meta name="description" content="{if $seo_record.seo_descripcion}{$seo_record.seo_descripcion}{else}{$entradas[0].blen_resumen|excerpt:100:''}{/if}">
	<meta name="keywords" content="{if $seo_record.seo_keywords}{$seo_record.seo_keywords}, {/if}blog{foreach $entradas[0].blen_tags as $tag}, {$tag.tag_name}{/foreach}{foreach $entradas[0].blen_categories as $category}, {$category.cat_name}{/foreach}">
	{/if}
	<meta name="author" content="CSG Servicios Informáticos">
	<meta name="copyright" content="CSG Servicios Informáticos">
	<meta name="designer" content="CSG Servicios Informáticos">
	<meta name="publisher" content="CSG Servicios Informáticos">
	<meta name="zipcode" content="2126">
	<meta name="city" content="Pueblo Esther">
	<meta name="country" content="Argentina">
	<meta name="robots" content="noodp,noydir"/>
	<meta name="google-site-verification" content="jMx37xZIlJtHfd8YaLEnf7DXTGBN4kQAicCN2PehX4w" />
	<!-- Geo Tags -->
	<meta name="geo.region" content="AR-ROS" />
	<meta name="geo.placename" content="Pueblo Esther" />
	<meta name="geo.position" content="-33.0749105;-60.5736359" />
	<meta name="ICBM" content="-33.0749105, -60.5736359" />

	 <!-- Twitter Card data -->
	<meta name="twitter:card" content="summary">
	<meta name="twitter:site" content="@pesthercom">
	<meta name="twitter:title" content="Pueblo Esther{if $seo_record.seo_titulo} | {$seo_record.seo_titulo}{/if}">
	<meta name="twitter:description" content="{if $seo_record.seo_descripcion}{$seo_record.seo_descripcion}{else}Servicios de alojamiento web, consultoría TI, desarrollo de software, aplicaciones web, marketing digital y diseño web profesional en Argentina{/if}">
	<meta name="twitter:creator" content="@pesthercom">
	<!-- Twitter Summary card images must be at least 200x200px -->
	<meta name="twitter:image:src" content="https://www.danielmarjos.com/resources/img/tw-tc-dmarjos.png">
	<meta name="twitter:domain" content="https://www.puebloesther.com">

	<!-- Open Graph data -->

	{if !$entradas || count($entradas)>1}
	<meta property="og:title" content="Pueblo Esther{if $seo_record.seo_titulo} | {$seo_record.seo_titulo}{/if}" />
	<meta property="og:description" content="{if $seo_record.seo_descripcion}{$seo_record.seo_descripcion}{else}Servicios de alojamiento web, consultoría TI, desarrollo de software, aplicaciones web, marketing digital y diseño web profesional en Argentina{/if}" />
	<meta property="og:url" content="https://www.puebloesther.com/" />
	<meta property="og:site_name" content="Pueblo Esther" />
	{else if $entradas && count($entradas)==1}
	<meta property="og:title" content="{$entradas[0].blen_titulo}" />
	<meta property="og:description" content="{$entradas[0].blen_resumen}" />
	<meta property="og:url" content="https://www.puebloesther.com/blog/{$entradas[0].blen_url}" />
	<meta property="og:site_name" content="{$entradas[0].usr_nombre}" />
	{/if}
	<meta property="og:type" content="website" />
	<meta property="og:image" content="https://www.puebloesther.com/resources/img/tw-tc-dmarjos.png" />
	<meta property="fb:admins" content="1208003951" />

    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>



<!-- Iconos touch y favicon -->
    <link rel='shortcut icon' href="{Koshkil::GetLink('/img/favicon.png')}" />
	<link rel="icon" type="image/png" href="{Koshkil::getThemePath('css/patterns/favicon.webp')}" sizes="32x32">
    <link rel="apple-touch-icon-precomposed" type="image/x-icon" href="{Koshkil::getThemePath('css/patterns/apple-touch-icon-72x72.webp')}" sizes="72x72" />
  	<link rel="apple-touch-icon-precomposed" type="image/x-icon" href="{Koshkil::getThemePath('css/patterns/apple-touch-icon-114x114.webp')}" sizes="114x114" />
  	<link rel="apple-touch-icon-precomposed" type="image/x-icon" href="{Koshkil::getThemePath('css/patterns/apple-touch-icon-144x144.webp')}" sizes="144x144" />
<!-- Fuente de Google Web Font -->
    <link href='http://fonts.googleapis.com/css?family=Bad+Script|Open+Sans:400,300,300italic,400italic,600,600italic' rel='stylesheet' type='text/css'>
<!-- Hojas de Estilos -->
    <link href="{Koshkil::getLink('css/bootstrap.min.css')}" rel="stylesheet">

{foreach $styles as $style}
    <link rel="stylesheet" type="text/css" media="screen" href="{$style}" />
{/foreach}
    <link href="{Koshkil::getThemePath('css/style.css')}" rel="stylesheet">
    <link href="{Koshkil::getThemePath('css/whhg.css')}" rel="stylesheet">

    <script src="{Koshkil::getLink('/js/plugins/jquery/jquery-2.1.1.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/moment/moment.min.js')}"></script>
    <script src="{Koshkil::getLink('/js/plugins/koshkil/core.js')}"></script>

	<!-- Librerias principales de jQuery / Las demás están al final -->
{foreach $scripts as $script}
    <script type="text/javascript" src="{$script}"></script>
{/foreach}
    <script type="text/javascript">
    var MAIN_URL='{Koshkil::GetLink('/')}';
    </script>
</head>
<body>
{if !Configure::check("DISABLE_ANALYTICS")}
<script>
{literal}
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-70075207-1', 'auto');
  ga('send', 'pageview');
{/literal}
</script>
{/if}
<!-- Cabecera / header-bottom section starts  -->
{include file="blocks/cabecera.tpl"}
{include file="blocks/menu.tpl"}{include file="$template"}
{assign var="footer" value=$footer|default:"blocks/footer.tpl"}
{include file="$footer"}
{html_widget type="front.scripts"}
<script src="{Koshkil::getLink("/resources/themes/ciaohost/js/bootstrap.js")}" type="text/javascript" ></script>
<script src="{Koshkil::getLink("/resources/themes/ciaohost/js/ddsmoothmenu.js")}" type="text/javascript"></script>
<script src="{Koshkil::getLink("/resources/themes/ciaohost/js/jquery.flexslider-min.js")}" type="text/javascript" ></script>
<script src="{Koshkil::getLink("/resources/themes/ciaohost/js/custom.js")}" type="text/javascript"></script>
</body>
</html>
