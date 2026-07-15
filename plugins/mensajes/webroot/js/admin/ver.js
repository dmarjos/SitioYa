$.koshkilJS.mensajes = $.koshkilJS.mensajes || {};
$.koshkilJS.mensajes.modules = $.koshkilJS.mensajes.modules || {};
$.koshkilJS.mensajes.modules.ver = {
    currentFolder:'',
    helpers: {
    },
    listeners: {
        moveToTrash: function () { 
            var msgId = $(this).attr('data-message-id');
            $.koshkilJS.helpers.askConfirmation(t('messages.move_to_trash_confirm', {}, 'admin'), function () {
                var postData = {
                    action: 'moveToTrash',
                    msg_codigo: msgId,
                    folder: $.koshkilJS.mensajes.currentFolder
                };
                $.ajax({
                    url: $.koshkilJS.helpers.getLink('/admin/mensajes/ajax/mensajes'),
                    type: 'post',
                    dataType: 'json',
                    data: postData,
                    success: function (response) {
                        if (response.status == 'error') {
                            toastr.error(response.message);
                        } else {
                            location.href = '/admin/mensajes/papelera';
                        }
                    }
                });
            });
        },
        deleteForever: function () { 
            var msgId = $(this).attr('data-message-id');
            $.koshkilJS.helpers.askConfirmation(t('messages.delete_forever_confirm', {}, 'admin'), function () {
                var postData = {
                    action: 'deleteForever',
                    msg_codigo: msgId,
                    folder: $.koshkilJS.mensajes.currentFolder
                };
                $.ajax({
                    url: $.koshkilJS.helpers.getLink('/admin/mensajes/ajax/mensajes'),
                    type: 'post',
                    dataType: 'json',
                    data: postData,
                    success: function (response) {
                        if (response.status == 'error') {
                            toastr.error(response.message);
                        } else {
                            location.href = '/admin/mensajes/papelera';
                        }
                    }
                });
            });
        }
    },
    init: function () { 
        $('[data-role=move-to-trash]').on('click', $.koshkilJS.mensajes.modules.ver.listeners.moveToTrash);
        $('[data-role=delete-forever]').on('click', $.koshkilJS.mensajes.modules.ver.listeners.deleteForever);
    }
}
