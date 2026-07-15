<script src="{Koshkil::getLink('/js/plugins/bootstrap/bootstrap.min.js')}"></script>
<!-- Custom and plugin javascript -->
<script src="{Koshkil::getThemePath('js/ddsmoothmenu.js')}"></script>
<script src="{Koshkil::getThemePath('js/jquery.flexslider-min.js')}"></script>
<script src="{Koshkil::getThemePath('js/custom.js')}"></script>
<script src="{Koshkil::getLink('/js/plugins/toastr/toastr.min.js')}"></script>
<script src="{Koshkil::getLink('/js/plugins/sweetalert/sweetalert.min.js')}"></script>
{if Configure::read('Extensions.Chat.Enabled')!==false}
<script src="https://js.pusher.com/5.0/pusher.min.js"></script>
<script src="{Koshkil::getLink('/js/plugins/koshkil/chat.js')}"></script>
{/if}

{if Configure::check('System.Javascript.config')}
<script>
$.koshkilJS.moduleConfig = JSON.parse('{Configure::read('System.Javascript.config')|json_encode}');
</script>
{/if}

<!-- page scripts -->
{foreach Configure::read('scripts') as $script}
<script src="{$script}"></script>
{/foreach}


{if Configure::read('flash_message')}
<script>
    $(document).ready(function() {
        toastr.success('{Configure::read('flash_message')}');
    });
</script>
{/if}
{if Configure::read('error_message')}
<script>
    $(document).ready(function() {
        toastr.error('{Configure::read('error_message')}');
    });
</script>
{/if}
{if Configure::read('Extensions.Chat.Enabled')!==false && isset($usuario) && $usuario->usr_enable_chat=='1'}
<script>
{if $usuario->soundConnect || $usuario->soundDisconnect || $usuario->soundNewMessage}
{assign var="customsounds" value="1"}
var notifications={
    {if $usuario->soundConnect}connect: '{$usuario->soundConnect->fullPath}',{/if}
    {if $usuario->soundDisconnect}disconnect: '{$usuario->soundDisconnect->fullPath}',{/if}
    {if $usuario->soundNewMessage}newmessage: '{$usuario->soundNewMessage->fullPath}',{/if}
}
{else}
{assign var="customsounds" value="0"}
{/if}
$(document.body).ready(function() {
    $.koshkilJS.chat.init({
        ajaxChatURL: $.koshkilJS.helpers.getLink('/admin/ajax/chat')+'?_='+Math.random(),
        enableNotifications:{if $usuario->usr_enable_chat_notifications=='1'}true{else}false{/if},
        myNick: 'user-{$usuario->usr_codigo}',
        pusherChannel:'{Configure::read('PUSHER_CHANNEL')}',
        pusherAppKey:'{Configure::read('PUSHER_APP_KEY')}',
        pusherAppCluster:'{Configure::read('PUSHER_APP_CLUSTER')}'{if $customsounds=='1'},
        notifications: notifications
        {/if}
    });
})
</script>
{/if}
