var categorias;
$.koshkilJS.dominios = {
    helpers: {
        populateTable: function (response) {
            $('#listado-dominios').kooTable('setData', response);
        },
        loadDominios: function () { 
            var postData = {
                action: 'obtenerListado',
            };
            $('#listado-dominios').kooTable('loadData', {
                url: '/admin/multidomain/ajax/dominios',
                data: postData,
                callBack:$.koshkilJS.dominios.helpers.populateTable
            });

        },
    },
    listeners: {
        afterSetData: function () {
            $('[data-flag]').unbind('change').on('change', function () {
                var dom_codigo = $(this).attr('data-dom-codigo');
                var flag = $(this).attr('data-flag');
                var value = $(this).val();
                if (value == 'on') {
                    value = '1';
                } else if (value == '') {
                    value = '0';
                }
                var postData = {
                    'action': 'setFlag',
                    'flag': flag,
                    'id': dom_codigo,
                    'value': value
                };
                $.koshkilJS.helpers.callAjax('/admin/multidomain/ajax/dominios', postData, function (data) { 
                    var mensaje = (value == '0' ? 'des' : '') + 'activado';
                    if (data.status == 'ok') {
                        toastr.success(t('record_action_success', { action: mensaje, type: 'el dominio' }, 'admin'));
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
            btnDelete=$.koshkilJS.helpers.actionButton('eliminar',rowData.id, t('users.delete', {}, 'admin'), 'fa-trash')
                .appendTo(buttonsWrapper);
            return buttonsWrapper;
        },
        estado: function (cell) { 
        },
        
    },
    init: function () { 
        columns = [
            { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.dominios.formatters.actions},
            { name: 'nombre', title: t('table.dominio', {}, 'admin'), classes: 'col-lg-10 col-md-10', filterable: true, sortable: true},
            { name: 'estado', title: t('active'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.formatters.estado, formatterParams: {attrName:'dom-codigo',flagName:'estado',}},
        ];

        $('#listado-dominios').kooTable();
        $('#listado-dominios').kooTable('setColumns', columns);
        $('#listado-dominios').kooTable('setEvents', {
            afterSetData: $.koshkilJS.dominios.listeners.afterSetData
        });

        $.koshkilJS.dominios.helpers.loadDominios();
    }
}
