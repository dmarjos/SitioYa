{foreach Configure::read('styles') as $style}
<link href="{$style}" rel="stylesheet">
{/foreach}
{if $template}
{html_include file="{$template}"}
{/if}
{foreach Configure::read('scripts') as $script}
<script src="{$script}"></script>
{/foreach}

    