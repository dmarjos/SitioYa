var categorias;
$.koshkilJS.noticias = {
    helpers: {
        populateTable: function (response) {
            $('#listado-noticias').kooTable('setData', response);
        },
        loadNoticias: function () { 
            var postData = {
                action: 'obtenerListado',
            };
            $('#listado-noticias').kooTable('loadData', {
                url: '/admin/noticias/ajax/manager',
                data: postData,
                callBack:$.koshkilJS.noticias.helpers.populateTable
            });

        },
    },
    listeners: {
        afterSetData: function () {
            $('[data-flag]').unbind('change').on('change', function () {
                var not_codigo = $(this).attr('data-not-codigo');
                var flag = $(this).attr('data-flag');
                var value = $(this).val();
                var postData = {
                    'action': 'setFlag',
                    'flag': flag,
                    'id': not_codigo,
                    'value': value
                };
                $.koshkilJS.helpers.callAjax('/admin/noticias/ajax/manager', postData, function (data) { 
                    var mensaje = (value == '0' ? 'des' : '') + 'activado';
                    if (data.status == 'ok') {
                        toastr.success(t('record_action_success', { action: mensaje, type: 'la noticia' }, 'admin'));
                    } else {
                        toastr.error(t('indicator_change_error', {}, 'admin') + ':<br/>'+data.message);
                    }
                });
            })
        },
    },

    formatters: {
        actions: function (cell, formatterParams) { 
            var rowData = cell.getRow().getData();
            var acl = $.koshkilJS.cloneObject($.koshkilJS.acl);
            var buttonsWrapper = $('<div/>');

            var btnDelete;
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','noticias.delete')) { 
                btnDelete=$.koshkilJS.helpers.actionButton('eliminar',rowData.id, t('users.delete', {}, 'admin'), 'fa-trash')
                    .appendTo(buttonsWrapper);
            }
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'noticias.edit')) {
                $.koshkilJS.helpers.button('/admin/noticias/editar/' + rowData.id, t('users.edit', {}, 'admin'), 'fa-pencil')
                    .appendTo(buttonsWrapper);
            }

            return buttonsWrapper;
        },
        estado: function (cell) { 
            var rowData = cell.getRow().getData();
            var controlsWrapper = $('<div/>');
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'noticias.edit')) {
                var select = $('<select/>', {
                    'data-not-codigo': rowData.id,
                    'data-flag':'estado'
                }).addClass('form-control cust-padding-2').appendTo(controlsWrapper);
                $('<option/>', {
                    value: 1
                }).html(t('published')).appendTo(select);
                $('<option/>', {
                    value: 0
                }).html(t('draft')).appendTo(select);
                select.val(rowData.estado);
            }

            return controlsWrapper;
        },
        
    },
    init: function () { 
        columns = [
            { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.noticias.formatters.actions},
            { name: 'estado', title: t('status'), classes: 'col-lg-2 col-md-2', filterable: false, sortable: false, formatter: $.koshkilJS.noticias.formatters.estado},
            { name: 'titulo', title: t('title'), classes: 'col-lg-4 col-md-4', filterable: true, sortable: true},
            { name: 'categoria', title: t('category'), classes: 'col-lg-4 col-md-4', filterable: true, sortable: true},
            { name: 'fecha', title: t('table.fecha_pub', {}, 'admin'), classes: 'col-lg-1 col-md-1 text-right', filterable: true, sortable: true},
        ];

        $('#listado-noticias').kooTable();
        $('#listado-noticias').kooTable('setColumns', columns);
        $('#listado-noticias').kooTable('setEvents', {
            afterSetData: $.koshkilJS.noticias.listeners.afterSetData
        });

        $.koshkilJS.noticias.helpers.loadNoticias();
    }
}
function setupNoticiasGrid() {
    $('select[data-flag]').on('change',function() {
        var not_codigo=$(this).attr('data-not-codigo');
        var flag=$(this).attr('data-flag');
        var value=$(this).val();
        $.ajax({
            url:location.href,
            type: 'post',
            dataType:'json',
            data: {
                action:'setFlag',
                'flag': flag,
                'not_codigo': not_codigo,
                'value': value
            },
            success : function(data) {
                if (data.status=='ok') {
                    toastr.success('Se ha cambiado el indicador');
                } else {
                    toastr.error('Ha ocurrido un error al cambiar el indicador');
                }
            }
        })
    })
}
