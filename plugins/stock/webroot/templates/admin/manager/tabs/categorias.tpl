<div class="form-group">
    <label class="col-sm-2 control-label">{t key='category'}</label>
    <div class="col-sm-10">
        <select name="categoria" class="form-control" data-required="required" id="categoria">
            <option value="">{t key='select_category'}</option>
            {foreach $categorias as $categoria}
            {assign var="selected" value=""}
            {if $record && $record->cat_codigo==$categoria.cat_codigo}
            {assign var="selected" value="true"}
            {/if}
            <option data-selected="{$selected}" value="{$categoria.cat_codigo}"{if $selected=="true"} selected="selected"{/if}>{$categoria.cat_nombre}</option>
            {/foreach}
        </select>
    </div>
</div>
<div class="form-group">
    <label class="col-sm-2 control-label">{t key='groupings' domain='views' plugin='stock'}</label>
    <div class="col-sm-10">
        {assign var="columns" value="0"}
        <div class="row">
            {foreach $agrupaciones as $agrupacion}
            {assign var="columns" value="{$columns+1}"}
            <div class="col-sm-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="pull-left" style="margin-right:5px; padding:2px">
                            <i class="fa fa-plus-square-o" data-role="expand-groupings" data-grouping="{$agrupacion->grp_codigo}" data-state="closed"></i>
                        </div>
                        <div class="pull-left checkbox checkbox-primary checkbox-inline">
                            <input type="checkbox" data-role="grouping" name="agrupacion[{$agrupacion->grp_codigo}]" id="inlineCheckboxAgrupacion{$agrupacion->grp_codigo}" value="{$agrupacion->grp_codigo}"{if $record && $record->hasAgrupacion($agrupacion->grp_codigo)} checked="checked"{/if}>
                            <label for="inlineCheckboxAgrupacion{$agrupacion->grp_codigo}">{$agrupacion->grp_nombre}</label>
                        </div>
                    </div>
                </div>
                <div class="row hidden" for-parent="{$agrupacion->grp_codigo}" >
                    {foreach $agrupacion->children() as $subagrupacion}
                    <div class="col-sm-4">
                        <div class="checkbox checkbox-primary checkbox-inline">
                            <input type="checkbox" data-role="subgrouping" name="agrupacion[{$subagrupacion->grp_codigo}]" id="inlineCheckboxAgrupacion{$subagrupacion->grp_codigo}" value="{$subagrupacion->grp_codigo}"{if $record && $record->hasAgrupacion($subagrupacion->grp_codigo)} checked="checked"{/if}>
                            <label for="inlineCheckboxAgrupacion{$subagrupacion->grp_codigo}">{$subagrupacion->grp_nombre}</label>
                        </div>
                    </div>
                    {/foreach}
                </div>
            </div>
            {if $columns==2}
        </div>
        <div class="row">
            {assign var="columns" value="0"}
            {/if}
            {/foreach}
        </div>
    </div>
</div>
