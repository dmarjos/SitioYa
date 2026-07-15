<li class="dropdown">
    <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
        <i class="fa fa-envelope"></i>{if isset($usuario) && $usuario->messages->count()>0}<span class="label label-warning">{$usuario->messages->count()}</span>{/if}
    </a>
    <ul class="dropdown-menu dropdown-messages">
        {foreach $usuario->messages as $idx=>$message}
        <li>
            <div class="dropdown-messages-box">
                <a href="profile.html" class="pull-left">
                    <img alt="image" class="img-circle" src="{$message->remitente->profileImage()}"/>
                </a>
                <div class="media-body">
                    <small class="pull-right">{$message->age()}</small>
                    <strong>{$message->msg_asunto}</strong><br/>
                    <small class="text-muted">{$message->msg_enviado}</small>
                </div>
            </div>
        </li>
        <li class="divider"></li>
        {/foreach}
        <li>
            <div class="text-center link-block">
                <a href="{Koshkil::GetLink('admin/mensajes/listado')}">
                    <i class="fa fa-envelope"></i> <strong>{t key='inbox' domain='views' plugin='mensajes'}</strong>
                </a>
            </div>
        </li>
    </ul>
</li>
