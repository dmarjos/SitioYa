<div class="tabs-container" style="padding:20px">
    <ul class="nav nav-tabs" >
        <li class="active"><a data-toggle="tab" href="#documentos">{t key='dropzone.tab_documents'}</a></li>
        <li class=""><a data-toggle="tab" href="#multimedia">{t key='dropzone.tab_multimedia'}</a></li>
    </ul>
    <div class="tab-content">
        <div id="documentos" class="tab-pane active ">
            <div class="panel-body">
                {html_widget type="admin.uploads"}
            </div>
        </div>
        <div id="multimedia" class="tab-pane">
            <div class="panel-body">
            </div>
        </div>
    </div>
</div>
