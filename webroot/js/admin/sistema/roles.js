const defaultAttributes = {
    ATTR_VIEW: 8,
    ATTR_INSERT: 1,
    ATTR_UPDATE: 2,
    ATTR_DELETE: 4,
};
$.koshkilJS.roles = {
    helpers: {
        actualizarPermisos: function () {
            var postData = {
                action: 'actualizarPermisos',
                rol_codigo: $(this).attr('data-role-id'),
                rul_codigo: $(this).attr('data-rule-id'),
                attribute: $(this).attr('data-attribute'),
                enabled: $(this).prop('checked'),
            };
            $.koshkilJS.helpers.callAjax('/admin/ajax/sistema/roles', postData);
            //console.log(postData);
        },
        editPermissions: function (obj) { 
            $('#dlg-permisos #permisos-roles').html('');
            var columns = [
                { name: 'nombre', title:'Nombre', classes: 'col-lg-8 col-md-8', filterable: true, sortable: true},
                { name: 'view', title:'<i class="fa fa-eye"></i>', classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.roles.formatters.attributes},
                { name: 'add', title:'<i class="fa fa-plus"></i>', classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.roles.formatters.attributes},
                { name: 'edit', title:'<i class="fa fa-pencil"></i>', classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.roles.formatters.attributes},
                { name: 'delete', title:'<i class="fa fa-trash"></i>', classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.roles.formatters.attributes},
            ];

            $('#dlg-permisos #nombre-rol').html($(obj).attr('data-role-name'));
            $('#dlg-permisos').modal('show');

            $('#dlg-permisos #permisos-roles').kooTable();
            $('#dlg-permisos #permisos-roles').kooTable('setColumns', columns);

            var postData = {
                action: 'obtenerPermisos',
                id: $(obj).attr('data-id')
            };

            $('#dlg-permisos #permisos-roles').kooTable('loadData', {
                url: '/admin/ajax/sistema/roles',
                data: postData,
                callBack:$.koshkilJS.roles.helpers.populateTablePermissions
            });
        },
        populateTablePermissions: function (response) {
            $('#dlg-permisos #permisos-roles').kooTable('setData', response);
        },
        populateTable: function (response) {
            $('#listado-roles').kooTable('setData', response);
        },
    },
    formatters: {
        attributes: function(cell) { 
            var rowData = cell.getRow().getData();
            var columnName = cell.getColumnName();
            if (!rowData[columnName]) {
                return '';
            }
            
            var buttonsWrapper = $('<div/>');
            $('<input/>', {
                type: 'checkbox',
                'data-rule-id': rowData.id,
                'data-role-id': rowData.role_id,
                'data-attribute': columnName,
                name:'a_'+columnName
            }).on('click', $.koshkilJS.roles.helpers.actualizarPermisos).prop('checked', rowData[columnName].selected).appendTo(buttonsWrapper);
            
            return buttonsWrapper;
        },
        actions: function (cell) {
            var rowData = cell.getRow().getData();
            if (rowData.id == 1) {
                return;
            }
            var buttonsWrapper = $('<div/>');
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','roles.edit')) {
                var btnEdit = $.koshkilJS.helpers.button($.koshkilJS.helpers.getLink('/admin/sistema/roles/editar/' + rowData.id), 'Editar', 'fa-pencil')
                    .on('click', function () {
                        document.location=$(this).attr('href');                
                    })
                    .appendTo(buttonsWrapper);
            }

            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'roles.delete')) {
                var btnDelete;
                btnDelete=$.koshkilJS.helpers.actionButton('eliminar',rowData.id,'Borrar', 'fa-trash',false);
                btnDelete.appendTo(buttonsWrapper);
            }

            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'roles.edit')) {
                var btnPermissions;
                btnPermissions = $.koshkilJS.helpers.actionButton('permisos', rowData.id, 'Establecer Permisos', 'fa-key', false, $.koshkilJS.roles.helpers.editPermissions);
                btnPermissions.attr('data-id', rowData.id);
                btnPermissions.attr('data-role-name', rowData.nombre);
                btnPermissions.appendTo(buttonsWrapper);
            }

            return buttonsWrapper;
        }
    },
    init: function () { 
        var columns = [
            { name: 'acciones', title:'', classes: 'col-lg-1 col-md-1 text-right', filterable: false, sortable: false, formatter: $.koshkilJS.roles.formatters.actions },
            { name: 'nombre', title:'Nombre', classes: 'col-lg-11 col-md-11', filterable: true, sortable: true},
        ];
        
        $('#listado-roles').kooTable();
        $('#listado-roles').kooTable('setColumns', columns);
        var postData = {
            action : 'obtenerListado'
        };
        $('#listado-roles').kooTable('loadData', {
            url: '/admin/ajax/sistema/roles',
            data: postData,
            callBack:$.koshkilJS.roles.helpers.populateTable
        });
    }
}