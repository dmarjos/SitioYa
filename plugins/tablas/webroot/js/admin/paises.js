$.koshkilJS.paises = {
    helpers: {
        populateTable: function (response) {
            $('#listado-paises').kooTable('setData', response);
        },
        loadCategorias: function () { 
            var postData = {
                action: 'obtenerListado',
            };
            $('#listado-paises').kooTable('loadData', {
                url: '/admin/tablas/ajax/paises',
                data: postData,
                callBack:$.koshkilJS.paises.helpers.populateTable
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

            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','paises.delete')) { 
                $.koshkilJS.helpers.actionButton('eliminar',rowData.id, t('users.delete', {}, 'admin'), 'fa-trash')
                    .appendTo(buttonsWrapper);
            }
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'paises.edit')) {
                $.koshkilJS.helpers.button('/admin/tablas/paises/editar/' + rowData.id, t('users.edit', {}, 'admin'), 'fa-pencil')
                    .appendTo(buttonsWrapper);
            }

            return buttonsWrapper;
        },
    },
    init: function () { 
        columns = [
            { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.paises.formatters.actions},
            { name: 'nombre', title: t('name'), classes: 'col-lg-6 col-md-6', filterable: true, sortable: true},
            { name: 'abrev', title: t('table.abreviacion', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable:false, sortable:false},
            { name: 'moneda', title: t('table.moneda', {}, 'admin'), classes: 'col-lg-2 col-md-2', filterable:false, sortable:false},
            { name: 'cotizacion', title: t('table.cotizacion', {}, 'admin'), classes: 'col-lg-2 col-md-2', filterable:false, sortable:false},
        ];

        $('#listado-paises').kooTable();
        $('#listado-paises').kooTable('setColumns', columns);

        $.koshkilJS.paises.helpers.loadCategorias();
    }
}