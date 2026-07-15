{foreach $variables as $section=>$fields}
    {if $header!='no'}
    <div class="row section-title">
        <div class="col-lg-12">{$section}</div>
    </div>
    {/if}
    {foreach $fields as $field}
    <div data-role="opciones" class="row section-field{if Koshkil::hasError({$field.key})} has-error{/if}">
        <div class="col-lg-3">
            {$field['title']}
        </div>
        <div class="col-lg-{if $field.size}{$field.size}{else}9{/if}">
            {if $field.inputType == 'password'}
                {assign var="type" value="string"}
                {assign var="icon" value="fa-eye-slash"}
            {/if}
            {if $field.type}
            <div class="input-group">
            {/if}
                <input class="form-control" type="{if $field.inputType}{$field.inputType}{else}text{/if}" name="{if $field.name}{$field.name}{else}{$field.key}{/if}" {if $field.mask} data-masked="true" data-inputmask="'mask': '{$field.mask}'" {/if} value="{Koshkil::old({$field.key})}" />
            {if $field.type}
                {if $field.type=="percentage"}
                {assign var="icon" value="fa-percent"}
                {/if}
                <span class="input-group-addon"><i class="fa fa-fw {$icon}"></i></span>
            </div>
            {/if}
        </div>
    </div>
    {/foreach}
{/foreach}