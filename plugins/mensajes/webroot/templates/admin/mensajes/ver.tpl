{if !$print}
{include file="common/navigation.tpl"}
{/if}
<div class="row">
    <div class="col-lg-12 animated fadeInRight">
        <div class="mailbox-header">
            {if !$print}
            <div class="pull-right tooltip-demo">
                <a href="{Koshkil::getLink('/admin/mensajes/')}{$mensaje->carpeta()->msf_nombre}" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='back'}"><i class="fa fa-arrow-left"></i> {t key='back'}</a>
                {if $mensaje->carpeta()->msf_nombre!='papelera'}
                <a href="{Koshkil::getLink('/admin/mensajes/')}{$mensaje->carpeta()->msf_nombre}/responder/{$mensaje->msg_codigo}" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='reply' domain='views' plugin='mensajes'}"><i class="fa fa-reply"></i> {t key='reply' domain='views' plugin='mensajes'}</a>
                <a href="{Koshkil::getLink('/admin/mensajes/')}{$mensaje->carpeta()->msf_nombre}/imprimir/{$mensaje->msg_codigo}" target="print" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='print_email' domain='views' plugin='mensajes'}"><i class="fa fa-print"></i> </a>
                <button data-role="move-to-trash" data-message-id="{$mensaje->msg_codigo}" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='move_to_trash' domain='views' plugin='mensajes'}"><i class="fa fa-trash-o"></i> </button>
                {else}
                <button data-role="delete-forever" data-message-id="{$mensaje->msg_codigo}" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='delete_permanently' domain='views' plugin='mensajes'}"><i class="fa fa-trash-o"></i> </button>
                {/if}
            </div>
            <h2>{t key='view_message' domain='views' plugin='mensajes'}</h2>
            {/if}
            <div class="mailtools tooltip-demo m-t-md">
                <h3>
                    <span class="font-noraml">{t key='subject_label' domain='views' plugin='mensajes'}: </span>{$mensaje->msg_asunto}
                </h3>
                <h5>
                    <span class="pull-right font-noraml">{$mensaje->msg_enviado}</span>
                    <span class="font-noraml">{t key='from_label' domain='views' plugin='mensajes'}: </span>{$mensaje->remitente->fullName()}
                </h5>
            </div>
        </div>
        <div class="mailbox-content">
            <div class="mail-body">{$mensaje->msg_cuerpo}</div>
            {html_widget plugin="mensajes" type="adjuntos" mensaje="{$mensaje->msg_codigo}"}
            {if !$print}
            <div class="mail-body text-right tooltip-demo">
                <a href="{Koshkil::getLink('/admin/mensajes/')}{$mensaje->carpeta()->msf_nombre}" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='back'}"><i class="fa fa-arrow-left"></i> {t key='back'}</a>
                {if $mensaje->carpeta()->msf_nombre!='papelera'}
                <a href="{Koshkil::getLink('/admin/mensajes/')}{$mensaje->carpeta()->msf_nombre}/responder/{$mensaje->msg_codigo}" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='reply' domain='views' plugin='mensajes'}"><i class="fa fa-reply"></i> {t key='reply' domain='views' plugin='mensajes'}</a>
                <a href="{Koshkil::getLink('/admin/mensajes/')}{$mensaje->carpeta()->msf_nombre}/imprimir/{$mensaje->msg_codigo}" target="print" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='print_email' domain='views' plugin='mensajes'}"><i class="fa fa-print"></i> </a>
                <button data-role="move-to-trash" data-message-id="{$mensaje->msg_codigo}" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='move_to_trash' domain='views' plugin='mensajes'}"><i class="fa fa-trash-o"></i> </button>
                {else}
                <button data-role="delete-forever" data-message-id="{$mensaje->msg_codigo}" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='delete_permanently' domain='views' plugin='mensajes'}"><i class="fa fa-trash-o"></i> </button>
                {/if}
            </div>
            {/if}
            <div class="clearfix"></div>
        </div>
    </div>
</div>
