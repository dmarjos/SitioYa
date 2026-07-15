$.koshkilJS.galerias = {
    helpers: {
        populateTable: function (response) {
            $('#listado-galerias').kooTable('setData', response);
        },
        loadGalerias: function () { 
            var scriptPath=document.location.pathname.substr(1);
            var pathParts = scriptPath.split('/');
            
            var postData = {
                action: 'obtenerListado',
            };

            var last = pathParts.pop();
            if (new RegExp(/^[0-9]*$/).test(last)) {
                postData.parent = last;
            }

            $('#listado-galerias').kooTable('loadData', {
                url: '/admin/imagenes/ajax/galerias',
                data: postData,
                callBack:$.koshkilJS.galerias.helpers.populateTable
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
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','galerias.delete')) { 
                btnDelete=$.koshkilJS.helpers.actionButton('eliminar',rowData.id, t('users.delete', {}, 'admin'), 'fa-trash')
                    .appendTo(buttonsWrapper);
            }
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'galerias.edit')) {
                $.koshkilJS.helpers.button('/admin/imagenes/galerias/editar/' + rowData.id, t('users.edit', {}, 'admin'), 'fa-pencil')
                    .appendTo(buttonsWrapper);
            }

            return buttonsWrapper;
        },
    },
    init: function () { 
        columns = [
            { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.galerias.formatters.actions},
            { name: 'nombre', title: t('table.galeria', {}, 'admin'), classes: 'col-lg-5 col-md-5', filterable: true, sortable: true},
            { name: 'categoria', title: t('category'), classes: 'col-lg-3 col-md-3', filterable: true, sortable: true},
            { name: 'url', title: t('js.url'), classes: 'col-lg-3 col-md-3', filterable: true, sortable: true},
        ];

        $('#listado-galerias').kooTable();
        $('#listado-galerias').kooTable('setColumns', columns);

        $.koshkilJS.galerias.helpers.loadGalerias();
    }
}