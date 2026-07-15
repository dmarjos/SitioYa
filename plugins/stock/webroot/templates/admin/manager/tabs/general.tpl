<input type="hidden" name="action" id="action" value="{if $record}actualizar{else}insertar{/if}"/>
<input type="hidden" name="id" id="id" value="{if $record}{$record->recordId()}{/if}"/>
{if isset($record)}
{html_widget plugin="tablas" type="multilanguage" editing='1'}
{else}
{html_widget plugin="tablas" type="multilanguage"}
{/if}
{include file="common/required_fields.tpl"}
