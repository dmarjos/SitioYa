{include file="common/navigation.tpl"}
<div class="ibox float-e-margins">
    <div class="ibox-content">
        <form id="paisesForm" method="post" class="form-horizontal" action="{Configure::read('PHP_SELF')}">
            {if isset($record)}
            <input type="hidden" name="action" value="actualizar"/>
            <input type="hidden" name="id" value="{$record->recordId()}"/>
            {else}
            <input type="hidden" name="action" value="insertar"/>
            {/if}
            <div class="form-group{if Koshkil::hasError('nombre')} has-error{/if}">
                <label class="col-sm-2 control-label">{t key='name'}<span class="pull-right oblig">(*)</span></label>
                <div class="col-sm-10"><input type="text" name="nombre" class="form-control" value="{Koshkil::old('nombre')}"></div>
            </div>
            <div class="form-group{if Koshkil::hasError('moneda')} has-error{/if}">
                <label class="col-sm-2 control-label">{t key='currency' domain='views' plugin='tablas'}<span class="pull-right oblig">(*)</span></label>
                <div class="col-sm-10"><input type="text" name="moneda" class="form-control" value="{Koshkil::old('moneda')}"></div>
            </div>
            <div class="form-group{if Koshkil::hasError('signo')} has-error{/if}">
                <label class="col-sm-2 control-label">{t key='sign' domain='views' plugin='tablas'}<span class="pull-right oblig">(*)</span></label>
                <div class="col-sm-10"><input type="text" name="signo" class="form-control" value="{Koshkil::old('signo')}"></div>
            </div>
            <div class="form-group{if Koshkil::hasError('cotizacion')} has-error{/if}">
                <label class="col-sm-2 control-label">{t key='exchange_rate' domain='views' plugin='tablas'}<span class="pull-right oblig">(*)</span></label>
                <div class="col-sm-10"><input type="text" name="cotizacion" class="form-control" value="{Koshkil::old('cotizacion')}"></div>
            </div>
            <div class="form-group{if Koshkil::hasError('abrev')} has-error{/if}">
                <label class="col-sm-2 control-label">{t key='abbreviation' domain='views' plugin='tablas'}<span class="pull-right oblig">(*)</span></label>
                <div class="col-sm-1"><input type="text" name="abrev" class="form-control" value="{Koshkil::old('abrev')}"></div>
                <div class="col-sm-9"></div>
            </div>
            <div class="form-group">
                <div class="col-sm-4 col-sm-offset-2">
                    <a class="btn btn-white" href="{Koshkil::getLink('/admin/tablas/paises/listado')}"><i class="fa fa-times"></i>&nbsp;{t key='cancel'}</a>
                    <button class="btn btn-success" type="submit"><i class="fa fa-check"></i>&nbsp;{t key='save'}</button>
                </div>
            </div>
        </form>
        {include file="common/required_fields.tpl"}
    </div>
</div>
