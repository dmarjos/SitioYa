{if $mensaje->adjuntos()->count()>0}
<div class="mail-attachment">
    {if !$print}
    <p>
        <span><i class="fa fa-paperclip"></i> {$mensaje->adjuntos()->count()} adjunto(s) - </span>
        <a href="{Koshkil::getLink('/admin/mensajes/descargar-adjuntos/')}{$mensaje->msg_codigo}">{t key='download_all' domain='views' plugin='mensajes'}</a>
    </p>
    {/if}
    <div class="attachment">
        {foreach $mensaje->adjuntos() as $adjunto}  
        <div class="file-box">
            <div class="file">
                {if !$print}
                <a href="{Koshkil::getLink('/admin/mensajes/descargar-adjunto/')}{$adjunto->att_codigo}">
                {/if}
                    <span class="corner"></span>
                    <div class="icon"><i class="fa {$adjunto->getIcon()}"></i></div>
                    <div class="file-name">{$adjunto->att_name}</div>
                {if !$print}
                </a>
                {/if}
            </div>
        </div>
        {/foreach}
        <div class="clearfix"></div>
    </div>
</div>
{/if}
    