{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
    <div class="ibox-content">
        <form id="usersForm" role="form" method="post" class="form-horizontal" action="{Configure::read('PHP_SELF')}">
            <ul class="nav nav-tabs">
                {assign var="idx" value=0}
                {foreach $defaults as $plugin => $opciones}
                    <li{if $idx==0} class="active"{/if}><a data-toggle="tab" href="#opc-{$plugin}">{$plugin|decamelize}</a></li>
                    {assign var="idx" value=$idx +1}
                {/foreach}
            </ul>
            <div class="tab-content">
                {assign var="idx" value=0}
                {foreach $defaults as $plugin => $opciones}
                <div id="opc-{$plugin}" class="tab-pane{if $idx==0} active{/if}">
                    <div class="panel-body">
                        {foreach $opciones as $varName => $definicion}
                        <div class="form-group">
                            <label class="col-lg-2 control-label">{$definicion.label}</label>
                            {if $definicion.width}
                            <div class="col-lg-{$definicion.width}">
                            {else}
                            <div class="col-lg-10">
                            {/if}
                                {if $definicion.sublabel}
                                <div class="input-group">
                                {/if}
                                <input data-role="plugin-defaults" data-plugin="{$plugin}" class="form-control"{if $definicion.valid} data-valid="{$definicion.valid}"{/if}{if $definicion.range} type="number"{if $definicion.range.step} step="{$definicion.range.step}"{/if}{if $definicion.range.min} min="{$definicion.range.min}"{/if}{if $definicion.range.max} max="{$definicion.range.max}"{/if}{else} type="text"{/if} value="{$definicion.value}" data-default="{$definicion.value}" name="{$plugin}[{$varName}]">
                                {if $definicion.sublabel}
                                <span class="input-group-addon">{$definicion.sublabel}</span>
                                </div>
                                {/if}
                            </div>
                            {if $definicion.width}
                            {assign var="colWidth" value=10 -  $definicion.width}
                            <div class="col-lg-{$colWidth}">&nbsp;</div>
                            {/if}
                        </div>
                        {/foreach}
                    </div>
                </div>
                {assign var="idx" value=$idx +1}
                {/foreach}
            </div>
        </form>
    </div>
</div>
