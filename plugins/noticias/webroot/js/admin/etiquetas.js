$.koshkilJS.etiquetas = {
    helpers: {
        populateTable: function (response) {
            $('#listado-etiquetas').kooTable('setData', response);
        },
        loadEtiquetas: function () { 
            var postData = {
                action: 'obtenerListado',
            };

            $('#listado-etiquetas').kooTable('loadData', {
                url: '/admin/noticias/ajax/etiquetas',
                data: postData,
                callBack:$.koshkilJS.etiquetas.helpers.populateTable
            });

        },
    },
    listeners: {},
    formatters: {
        actions: function (cell, formatterParams) { 
            var rowData = cell.getRow().getData();
            var acl = $.koshkilJS.cloneObject($.koshkilJS.acl);
            var buttonsWrapper = $('<div/>');

            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','etiquetas.delete')) { 
                $.koshkilJS.helpers.actionButton('eliminar',rowData.id, t('users.delete', {}, 'admin'), 'fa-trash')
                    .appendTo(buttonsWrapper);
            }
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'etiquetas.edit')) {
                $.koshkilJS.helpers.button('/admin/noticias/etiquetas/editar/' + rowData.id, t('users.edit', {}, 'admin'), 'fa-pencil')
                    .appendTo(buttonsWrapper);
            }

            return buttonsWrapper;
        },
    },
    init: function () { 
        columns = [
            { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.etiquetas.formatters.actions},
            { name: 'nombre', title: t('tag'), classes: 'col-lg-4 col-md-4', filterable: true, sortable: true},
            { name: 'icono', title: t('table.icono', {}, 'admin'), classes: 'col-lg-3 col-md-3', filterable: true, sortable: true},
            { name: 'url', title: t('js.url'), classes: 'col-lg-4 col-md-4', filterable: true, sortable: true},
        ];

        $('#listado-etiquetas').kooTable();
        $('#listado-etiquetas').kooTable('setColumns', columns);

        $.koshkilJS.etiquetas.helpers.loadEtiquetas();
    }
}