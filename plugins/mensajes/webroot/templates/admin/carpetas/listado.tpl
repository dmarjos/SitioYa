{include file="common/navigation.tpl"}
<div class="row">
    <div class="col-lg-12 animated fadeInRight padding-top-15">
        <div class="mailbox-header">
            <form method="get" action="{Configure::read('PHP_SELF')}" class="pull-right mail-search">
                <div class="input-group">
                    <input type="text" class="form-control input-sm" id="filter-messages" name="search" placeholder="{t key='search_message' domain='views' plugin='mensajes'}">
                    <div class="input-group-btn">
                        <button type="submit" class="btn btn-sm btn-primary">{t key='search'}</button>
                    </div>
                </div>
            </form>
            <div class="buttons">
                <a class="btn btn-primary" href="{Koshkil::getLink("/admin/mensajes/enviar")}">{t key='send_message' domain='views' plugin='mensajes'}</a>
            <!--/div>
            <div class="mail-tools"-->                
                <button data-role="refresh-messages" class="btn btn-white" data-toggle="tooltip" data-placement="left" title="{t key='refresh' domain='views' plugin='mensajes'}"><i class="fa fa-refresh"></i> {t key='refresh' domain='views' plugin='mensajes'}</button>
                <button data-role="process-messages" id="markRead" disabled="disabled" class="btn btn-white" data-toggle="tooltip" data-placement="top" title="{t key='mark_as_read' domain='views' plugin='mensajes'}"><i class="fa fa-eye"></i> </button>
                <button data-role="process-messages" id="markImportant" disabled="disabled" class="btn btn-white" data-toggle="tooltip" data-placement="top" title="{t key='mark_as_important' domain='views' plugin='mensajes'}"><i class="fa fa-exclamation"></i> </button>
                <button data-role="process-messages" id="moveToTrash" disabled="disabled" class="btn btn-white" data-toggle="tooltip" data-placement="top" title="{t key='move_to_trash' domain='views' plugin='mensajes'}"><i class="fa fa-trash-o"></i> </button>
            </div>
        </div>
        <div class="mailbox">
    	    <table id="listado-mensajes" class="kootable table table-stripped" data-page-size="25" width="100%" cellspacing="1" cellpadding="5"></table>
        </div>
    </div>
</div>
