{include file="common/navigation.tpl"}
<div class="wrapper wrapper-content">
    <div class="row">
        <div class="col-lg-12 animated fadeInRight padding-top-15">
            <form id="msg-form" action="{Configure::read('PHP_SELF')}" method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" id="action" value="nuevo">
                <input type="hidden" name="msf_codigo" id="msf_codigo" value="{$messagesFolders['folder_id']['inbox']}">
                {if isset($mensaje)}
                    <input type="hidden" name="msg_codigo" id="msg_codigo" value="{$mensaje->msg_codigo}">
                    {if isset($isDraft)}
                    <input type="hidden" name="isDraft" id="isDraft" value="1">
                    {/if}
                {/if}
                <div class="mailbox-header">
                    <div class="pull-right tooltip-demo">
            <button data-role="draft" type="button" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='draft_save' domain='views' plugin='mensajes'}"><i class="fa fa-pencil"></i> {if isset($isDraft)}{t key='save'}{else}{t key='draft'}{/if}</button>
                        <button data-role="discard" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='cancel'}"><i class="fa fa-times"></i> {t key='cancel'}</button>
                        <button data-role="send" type="submit" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='send' domain='views' plugin='mensajes'}"><i class="fa fa-send"></i> {t key='send' domain='views' plugin='mensajes'}</button>
                    </div>
                    <h2>{t key='send_message' domain='views' plugin='mensajes'}</h2>
                </div>
                <div class="mailbox-content">
                    <div class="mail-body">
                        <div class="form-group">
                            <label class="col-sm-2 control-label">{t key='to_label' domain='views' plugin='mensajes'}:</label>
                            <div class="col-sm-10">
                                <select class="form-control hidden" placeholder="{t key='select_recipients' domain='views' plugin='mensajes'}" id="para" name="para[]" multiple="multiple">
                                    {foreach $usuarios as $dst}
                                    <option {if (isset($mensaje) && isset($isDraft) && in_array($dst->usr_codigo,explode(",",$mensaje->msg_to))) || (isset($selectedUser) && $selectedUser==$dst->usr_codigo) || (isset($mensaje) && $mensaje->msg_autor==$dst->usr_codigo)}selected="selected" {/if}value="{$dst->usr_codigo}">{$dst->fullName()}</option>
                                    {/foreach}
                                </select>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">{t key='subject_label' domain='views' plugin='mensajes'}:</label>
                                <div class="col-sm-10"><input data-required="required" name="asunto" type="text" class="form-control" value="{if isset($mensaje)}{if !isset($isDraft)}Re: {/if}{$mensaje->msg_asunto}{/if}"></div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">{t key='attachments_label' domain='views' plugin='mensajes'}:</label>
                            <div class="col-sm-10 attachment-container" data-role="attachment-container">
                            {if isset($mensaje) && isset($isDraft)}
                            {foreach $mensaje->adjuntos() as $adjunto}
                            <label>{$adjunto->att_name}&nbsp;({$adjunto->getSize()})&nbsp;<i class="fa fa-times"></i></label>
                            {/foreach}
                            {foreach $mensaje->adjuntos() as $adjunto}
                            <input type="hidden" data-role="file" name="attachment[]" value="name:{$adjunto->att_name};mime:{$adjunto->att_mimetype};base64,{$adjunto->att_content|php_base64_encode}"/>
                            {/foreach}
                            {/if}
                            </div>
                            <div class="clearfix"></div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-2 control-label">{t key='message_label' domain='views' plugin='mensajes'}:</label>
                                <div class="col-sm-10"><textarea class="form-control" name="mensaje" id="mensaje">{if isset($mensaje)}{if !isset($isDraft)}<br/><hr>El {$mensaje->msg_enviado|formatDate:'DDD D de MMM'}, {$mensaje->remitente->fullName()} escribi&oacute;:<br/>{/if}{$mensaje->msg_cuerpo|nl2br}{/if}</textarea></div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                    <div class="mail-body text-right tooltip-demo">
                        <button data-role="draft" type="button" class="btn btn-white btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='draft_save' domain='views' plugin='mensajes'}"><i class="fa fa-pencil"></i> {if isset($isDraft)}{t key='save'}{else}{t key='draft'}{/if}</button>
                        <button data-role="discard" type="button" class="btn btn-danger btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='cancel'}"><i class="fa fa-times"></i> {t key='cancel'}</button>
                        <button data-role="send" type="submit" class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" title="{t key='send' domain='views' plugin='mensajes'}"><i class="fa fa-send"></i> {t key='send' domain='views' plugin='mensajes'}</button>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </form>
        </div>
    </div>
</div>
