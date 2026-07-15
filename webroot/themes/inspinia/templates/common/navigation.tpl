<div class="ibox title-breadcrumbs">
	<div class="ibox-content">
        <div class="row white-bg page-heading">
            <div class="col-lg-12">
                <h2>{Koshkil::$controller->getTitle()}</h2>
                {if (Koshkil::$controller->getBreadcrumb())}
                <ol class="breadcrumb">
                    {foreach Koshkil::$controller->getBreadcrumb() as $breadcrumb}
                    <li{if isset($breadcrumb["active"])} class="active"{/if}>{if isset($breadcrumb["active"])}<strong>{/if}{if isset($breadcrumb["link"])}<a href="{$breadcrumb["link"]}">{/if}{$breadcrumb["texto"]}{if isset($breadcrumb["link"])}</a>{/if}{if isset($breadcrumb["active"])}</strong>{/if}</li>
                    {/foreach}
                </ol>
                {/if}
            </div>
        </div>
    </div>
</div>
