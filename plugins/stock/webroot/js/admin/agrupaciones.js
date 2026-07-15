$.koshkilJS.agrupaciones = {
    helpers: {
        populateTable: function (response) {
            $('#listado-agrupaciones').kooTable('setData', response);
        },
        loadAgrupaciones: function () { 
            var scriptPath=document.location.pathname.substr(1);
            var pathParts = scriptPath.split('/');
            
            var postData = {
                action: 'obtenerListado',
            };

            var last = pathParts.pop();
            if (new RegExp(/^[0-9]*$/).test(last)) {
                postData.parent = last;
            }

            $('#listado-agrupaciones').kooTable('loadData', {
                url: '/admin/stock/ajax/agrupaciones',
                data: postData,
                callBack:$.koshkilJS.agrupaciones.helpers.populateTable
            });

        },
    },
    listeners: {},
    formatters: {
        actions: function (cell, formatterParams) { 
            var rowData = cell.getRow().getData();
            var acl = $.koshkilJS.cloneObject($.koshkilJS.acl);
            var buttonsWrapper = $('<div/>');

            var btnDelete;
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','agrupaciones.delete')) { 
                btnDelete=$.koshkilJS.helpers.actionButton('eliminar',rowData.id, t('users.delete', {}, 'admin'), 'fa-trash')
                    .appendTo(buttonsWrapper);
            }
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'agrupaciones.edit')) {
                $.koshkilJS.helpers.button('/admin/stock/agrupaciones/editar/' + rowData.id, t('users.edit', {}, 'admin'), 'fa-pencil')
                    .appendTo(buttonsWrapper);
            }
            $.koshkilJS.helpers.button('/admin/stock/agrupaciones/listado/' + rowData.id, t('table.subagrupaciones', {}, 'admin'), 'fa-sitemap').removeClass('btn-white').addClass('btn-success')
                .appendTo(buttonsWrapper);


            return buttonsWrapper;
        },
    },
    init: function () { 
        columns = [
            { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.agrupaciones.formatters.actions},
            { name: 'nombre', title: t('table.agrupacion', {}, 'admin'), classes: 'col-lg-6 col-md-6', filterable: true, sortable: true},
            { name: 'url', title: t('table.url', {}, 'admin'), classes: 'col-lg-5 col-md-5', filterable: true, sortable: true},
        ];

        $('#listado-agrupaciones').kooTable();
        $('#listado-agrupaciones').kooTable('setColumns', columns);

        $.koshkilJS.agrupaciones.helpers.loadAgrupaciones();
    }
}