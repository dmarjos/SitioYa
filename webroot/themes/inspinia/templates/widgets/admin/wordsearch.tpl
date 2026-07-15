<div id="wordsearch">
    <ul>
    {foreach $letras as $letra}
    <li{if $letra.class} class="{$letra.class}"{/if}>{$letra.texto}</li>
    {/foreach}
    </ul>
</div>
<script type="text/javascript">
$(function () {
    $(this){foreach $letras as $idx => $letra}
    {if isset($letra['class'])}
    /* {$letra.texto} */
    .delay({$letra.delay}).queue(function () {
        $("#wordsearch .{$letra.class}").addClass("selected");
        $(this).dequeue();
    })
    {/if}
    {/foreach}
});
</script>