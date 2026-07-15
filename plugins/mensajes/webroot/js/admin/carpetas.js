$.koshkilJS.mensajes = {
    currentFolder:'',
    helpers: {
        populateTable: function (response) {
            $('#listado-mensajes').kooTable('setData', response);
        },
        loadMessages: function () {
            var postData = {
                action: 'obtenerListado',
                carpeta: $.koshkilJS.mensajes.currentFolder
            };
            $('#listado-mensajes').kooTable('loadData', {
                url: '/admin/mensajes/ajax/carpetas',
                data: postData,
                callBack:$.koshkilJS.mensajes.helpers.populateTable
            });
        }
    },
    listeners: {
        processMessages: function (evt) {
            evt.stopPropagation();
            evt.preventDefault();
            var messageIDs = [];
            $('#listado-mensajes input[type=checkbox]:checked').each(function () {
                messageIDs.push($(this).attr('data-message-id'));
            });
            var postData = {
                action: $(this).attr('id'),
                msg_codigo: messageIDs,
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
                        toastr.success(t('messages.processed_successfully', {}, 'admin'));
                        $('[data-role=process-messages]').attr('disabled','disabled');
                        $.koshkilJS.mensajes.helpers.loadMessages();
                    }
                }
            });
        },
        afterSetData: function () { 
            $('input[type=checkbox]').on('click', function() {
                if($('input[type=checkbox]:checked').length > 0) {
                    $('[data-role=process-messages]').removeAttr('disabled');
                } else {
                    $('[data-role=process-messages]').attr('disabled','disabled');
                }
            })
        }
    },
    formatters: {
        asunto: function (cell) {
            var rowData = cell.getRow().getData();
            var link;
            if ($.koshkilJS.mensajes.currentFolder == 'borradores') {
                link = $.koshkilJS.helpers.getLink('/admin/mensajes/' + $.koshkilJS.mensajes.currentFolder + '/continuar/' + rowData.id);
            } else {
                link = $.koshkilJS.helpers.getLink('/admin/mensajes/' + $.koshkilJS.mensajes.currentFolder + '/ver/' + rowData.id);
            }
            var buttonsWrapper = $('<a/>', {
                'href':link
            }).css({
                'margin-left':'5px'
            }).html(rowData.asunto);

            
            return buttonsWrapper;
        },
        actions: function (cell) {
            var rowData = cell.getRow().getData();
            var buttonsWrapper = $('<div/>');
            $('<input/>', {
                type: 'checkbox',
                'data-message-id':rowData.id,
                id:'select_'+rowData.id,
            }).appendTo(buttonsWrapper);
            
            var attachments=$('<span/>').css({
                'margin-left':'5px'
            }).html('<i class="fa fa-paperclip"></i>').appendTo(buttonsWrapper);
            var replied=$('<span/>').css({
                'margin-left':'5px'
            }).html('<i class="fa fa-reply"></i>').appendTo(buttonsWrapper);
            var important=$('<span/>').css({
                'margin-left':'5px',
                'color':'#ff0000'
            }).html('<i class="fa fa-bell"></i>').appendTo(buttonsWrapper);
            var forwarded=$('<span/>').css({
                'margin-left': '5px',
            }).html('<i class="fa fa-reply"></i>').appendTo(buttonsWrapper);
            if (!rowData.adjuntos) {
                attachments.css('opacity','0')
            }
            if ((rowData.estado & 4) !== 4) {
                replied.css('opacity','0')
            }
            if ((rowData.estado & 8) !== 8) {
                forwarded.css('opacity','0')
            }
            if ((rowData.estado & 16) !== 16) {
                important.css('opacity','0')
            }
            return buttonsWrapper;
        },
        fecha: function (cell) {
            var rowData = cell.getRow().getData();
            var buttonsWrapper = $('<div/>');

            return buttonsWrapper;
        }
    },
    init: function () { 
        var scriptPath=document.location.pathname.substr(1);
        var pathParts=scriptPath.split('/');
        this.currentFolder = pathParts.pop();
        var columns;
        if (this.currentFolder == 'papelera') {
            columns = [
                { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.mensajes.formatters.actions},
                { name: 'asunto', title: t('table.asunto', {}, 'admin'), classes: 'col-lg-4 col-md-4', filterable: true, sortable: true, formatter: $.koshkilJS.mensajes.formatters.asunto},
                { name: 'remitente', title: t('messages.from', {}, 'admin'), classes: 'col-lg-3 col-md-4', filterable: true, sortable: true},
                { name: 'destinatario', title: t('messages.to', {}, 'admin'), classes: 'col-lg-3 col-md-4', filterable: true, sortable: true},
                { name: 'fecha', title: t('table.fecha', {}, 'admin'), classes: 'col-lg-1 col-md-1 text-right', filterable: false, sortable: true},
            ];
        } else {
            columns = [
                { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.mensajes.formatters.actions},
                { name: 'asunto', title: t('table.asunto', {}, 'admin'), classes: 'col-lg-6 col-md-6', filterable: true, sortable: true, formatter: $.koshkilJS.mensajes.formatters.asunto},
                { name: 'remitente', title: t('table.remitente', {}, 'admin'), classes: 'col-lg-4 col-md-4', filterable: true, sortable: true},
                { name: 'fecha', title: t('table.fecha', {}, 'admin'), classes: 'col-lg-1 col-md-1 text-right', filterable: false, sortable: true},
            ];
        }
        
        $('#listado-mensajes').kooTable();
        $('#listado-mensajes').kooTable('setColumns', columns);
        $('#listado-mensajes').kooTable('setEvents', {
            afterSetData: $.koshkilJS.mensajes.listeners.afterSetData
        });

        $('#side-menu #mensajes #' + this.currentFolder).addClass('active');
        $.koshkilJS.mensajes.helpers.loadMessages();
        $('[data-role=refresh-messages]').on('click', $.koshkilJS.mensajes.helpers.loadMessages);
        $('[data-role=process-messages]').on('click', $.koshkilJS.mensajes.listeners.processMessages);
    }
}
