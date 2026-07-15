<!--// force commit-->

<div class="tabs-container">
    <ul class="nav nav-tabs no-borders">
        {foreach $idiomas as $idi_codigo=>$idioma}
        <li{if $idioma['idi_abrev']=='es'} class="active"{/if}><a data-toggle="tab" href="#detalles-{$idioma['idi_abrev']}">{if $idioma['idi_abrev']!='es'}<img src="{$idioma["bandera"]}" style="height: 16px;">{if $record && $record->translation($idi_codigo)}<i class="fa fa-check"></i>{/if}{/if}{$idioma['idi_nombre']}</a></li>
        {/foreach}
    </ul>
    <div class="tab-content no-borders">
        {foreach $idiomas as $idi_codigo => $idioma}
        <div id="detalles-{$idioma['idi_abrev']}" class="tab-pane{if $idi_codigo=='0'} active{/if}">
            <div class="panel-body no-bb">
                {if $editing && $record}
                {assign var="translation" value=$record->translation($idi_codigo)}
                {if $idi_codigo!='0'}{*dump_var($translation)*}{/if}
                {/if}
                {foreach $campos as $nombre=>$campo}
                {if $campo!=null}
                <div class="form-group">
                    <label class="col-sm-2 control-label">{$campo["label"]}{if $campo["required"] && $idi_codigo=='0'}<span class="pull-right oblig">(*)</span>{/if}</label>
                    <div class="col-sm-10">
                        {assign var="campo_idioma" value="{$nombre}|{$idi_codigo}"}
                        {assign var="value" value=""}
                        {if $editing && $translation}
                        {assign var="value" value="{$translation->getField($nombre)}"}
                        {/if}
                        {if $campo["type"]=='text'}
                        <input{if $campo["maxlength"] && $campo["hasCounter"]}  data-maxlength="{$campo["maxlength"]}" data-countable="1"{if $campo["threshold"]} data-threshold="{$campo["threshold"]}"{/if}{/if} type="text" data-language="{$idioma['idi_abrev']}" class="form-control" name="{$nombre}[{$idi_codigo}]" id="{$nombre}-{$idioma['idi_abrev']}" value="{Koshkil::old($campo_idioma,$value)}"{if $campo["required"] && $idi_codigo=='0'} data-required="required"{/if}/>
                        {else if $campo["type"]=="editor"}
                        <textarea
                            {if $campo["maxlength"] && $campo["hasCounter"]}
                            data-maxlength="{$campo["maxlength"]}"
                            data-countable="1"
                            {if $campo["threshold"]} data-threshold="{$campo["threshold"]}"{/if}
                            {/if}
                            {if !$campo["multimedia"]} data-multimedia="false"{/if}
                            data-language="{$idioma['idi_abrev']}"
                            data-role="multilanguage-editor"
                            name="{$nombre}[{$idi_codigo}]"
                            id="{$nombre}-{$idioma['idi_abrev']}"
                            class="form-control"
                            {if $campo["required"] && $idi_codigo=='0'} data-required="required"{/if}
                            >{Koshkil::old($campo_idioma,$value)}</textarea>
                        {else if $campo["type"]=="textarea"}
                        <textarea{if $campo["maxlength"] && $campo["hasCounter"]}  data-maxlength="{$campo["maxlength"]}" data-countable="1"{if $campo["threshold"]} data-threshold="{$campo["threshold"]}"{/if}{/if} name="{$nombre}[{$idi_codigo}]" data-language="{$idioma['idi_abrev']}" id="{$nombre}-{$idioma['idi_abrev']}" class="form-control"{if $campo["required"] && $idi_codigo=='0'} data-required="required"{/if}>{Koshkil::old($campo_idioma,$value)}</textarea>
                        {else if $campo["type"]=='select'}
                        <select name="{$nombre}[{$idi_codigo}]" data-language="{$idioma['idi_abrev']}" id="{$nombre}-{$idioma['idi_abrev']}" class="form-control{if $campo["select2"]} select2{/if}"{if $campo["required"] && $idi_codigo=='0'} data-required="required"{/if}>
                            <option value="">{$campo["placeholder"]}</option>
                            {foreach $campo["options"] as $option}
                            <option value="{$option["value"]}"{if $option["value"]==$value} selected="selected"{/if}>{$option["text"]}</option>
                            {/foreach}
                        </select>
                        {/if}
                    </div>
                </div>
                {/if}
                {/foreach}
            </div>
        </div>
        {/foreach}
    </div>
</div>
