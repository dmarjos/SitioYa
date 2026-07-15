$.koshkilJS.idiomas = {
    helpers: {
        populateTable: function (response) {
            $('#listado-idiomas').kooTable('setData', response);
        },
        loadCategorias: function () { 
            var postData = {
                action: 'obtenerListado',
            };
            $('#listado-idiomas').kooTable('loadData', {
                url: '/admin/tablas/ajax/idiomas',
                data: postData,
                callBack:$.koshkilJS.idiomas.helpers.populateTable
            });

        },
    },
    listeners: {},
    formatters: {
        bandera: function (cell) { 
            var rowData = cell.getRow().getData();
            var imgWrapper = $('<div/>');
            if (rowData.bandera) {
                $('<img/>', { src: rowData.bandera, width: '32px' }).appendTo(imgWrapper);
            }

            return imgWrapper;
        },
        actions: function (cell, formatterParams) { 
            var rowData = cell.getRow().getData();
            var buttonsWrapper = $('<div/>');

            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','idiomas.delete')) { 
                $.koshkilJS.helpers.actionButton('eliminar',rowData.id, t('users.delete', {}, 'admin'), 'fa-trash')
                    .appendTo(buttonsWrapper);
            }
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'idiomas.edit')) {
                $.koshkilJS.helpers.button('/admin/tablas/idiomas/editar/' + rowData.id, t('users.edit', {}, 'admin'), 'fa-pencil')
                    .appendTo(buttonsWrapper);
            }

            return buttonsWrapper;
        },
    },
    init: function () { 
        columns = [
            { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.idiomas.formatters.actions},
            { name: 'nombre', title: t('name'), classes: 'col-lg-10 col-md-10', filterable: true, sortable: true},
            { name: 'bandera', title: t('image'), classes: 'col-lg-1 col-md-1', filterable:false, sortable:false, formatter: $.koshkilJS.idiomas.formatters.bandera},
        ];

        $('#listado-idiomas').kooTable();
        $('#listado-idiomas').kooTable('setColumns', columns);

        $.koshkilJS.idiomas.helpers.loadCategorias();
    }
}