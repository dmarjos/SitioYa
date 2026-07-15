{if $record}
<input type="hidden" name="action" value="actualizar"/>
<input type="hidden" name="id" value="{$record->recordId()}"/>
{html_widget plugin="tablas" type="multilanguage" editing='1'}
{else}
<input type="hidden" name="action" value="insertar"/>
{html_widget plugin="tablas" type="multilanguage"}
{/if}
{include file="common/required_fields.tpl"}