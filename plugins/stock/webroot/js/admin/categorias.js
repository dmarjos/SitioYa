$.koshkilJS.categorias = {
    helpers: {
        populateTable: function (response) {
            $('#listado-categorias').kooTable('setData', response);
        },
        loadCategorias: function () { 
            var scriptPath=document.location.pathname.substr(1);
            var pathParts = scriptPath.split('/');
            
            var postData = {
                action: 'obtenerListado',
            };

            var last = pathParts.pop();
            if (new RegExp(/^[0-9]*$/).test(last)) {
                postData.parent = last;
            }

            $('#listado-categorias').kooTable('loadData', {
                url: '/admin/stock/ajax/categorias',
                data: postData,
                callBack:$.koshkilJS.categorias.helpers.populateTable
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
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','categorias.delete')) { 
                btnDelete=$.koshkilJS.helpers.actionButton('eliminar',rowData.id, t('users.delete', {}, 'admin'), 'fa-trash')
                    .appendTo(buttonsWrapper);
            }
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'categorias.edit')) {
                $.koshkilJS.helpers.button('/admin/stock/categorias/editar/' + rowData.id, t('users.edit', {}, 'admin'), 'fa-pencil')
                    .appendTo(buttonsWrapper);
            }
            $.koshkilJS.helpers.button('/admin/stock/categorias/listado/' + rowData.id, t('table.subcategorias', {}, 'admin'), 'fa-sitemap').removeClass('btn-white').addClass('btn-success')
                .appendTo(buttonsWrapper);


            return buttonsWrapper;
        },
    },
    init: function () { 
        columns = [
            { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.categorias.formatters.actions},
            { name: 'nombre', title: t('table.categoria', {}, 'admin'), classes: 'col-lg-6 col-md-6', filterable: true, sortable: true},
            { name: 'url', title: t('table.url', {}, 'admin'), classes: 'col-lg-5 col-md-5', filterable: true, sortable: true},
        ];

        $('#listado-categorias').kooTable();
        $('#listado-categorias').kooTable('setColumns', columns);

        $.koshkilJS.categorias.helpers.loadCategorias();
    }
}