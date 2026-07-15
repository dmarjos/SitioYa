const defaultAttributes = {
    ATTR_VIEW: 8,
    ATTR_INSERT: 1,
    ATTR_UPDATE: 2,
    ATTR_DELETE: 4,
};
$.koshkilJS.reglas = {
    helpers: {
        populateTable: function (response) {
            $('#listado-reglas').kooTable('setData', response);
        },
    },
    formatters: {
        attributes: function(cell) { 
            var rowData = cell.getRow().getData();
            var attr = rowData.atributos;
            var viewEnabled = (attr & defaultAttributes.ATTR_VIEW)==defaultAttributes.ATTR_VIEW;
            var insertEnabled = (attr & defaultAttributes.ATTR_INSERT)==defaultAttributes.ATTR_INSERT;
            var updateEnabled = (attr & defaultAttributes.ATTR_UPDATE)==defaultAttributes.ATTR_UPDATE;
            var deleteEnabled = (attr & defaultAttributes.ATTR_DELETE) == defaultAttributes.ATTR_DELETE;
            
            var buttonsWrapper = $('<div/>');
            $('<button/>').addClass('btn-xs btn-white').css('opacity', (viewEnabled ? 1 : 0)).html('<i class="fa fa-eye"></i>').appendTo(buttonsWrapper);
            $('<button/>').addClass('btn-xs btn-white').css('opacity', (insertEnabled ? 1 : 0)).html('<i class="fa fa-plus"></i>').appendTo(buttonsWrapper);
            $('<button/>').addClass('btn-xs btn-white').css('opacity', (updateEnabled ? 1 : 0)).html('<i class="fa fa-pencil"></i>').appendTo(buttonsWrapper);
            $('<button/>').addClass('btn-xs btn-white').css('opacity', (deleteEnabled ? 1 : 0)).html('<i class="fa fa-trash"></i>').appendTo(buttonsWrapper);

            return buttonsWrapper;
        },
        actions: function (cell) {
            var rowData = cell.getRow().getData();
            var buttonsWrapper = $('<div/>');
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','reglas.edit')) {
                var btnEdit = $.koshkilJS.helpers.button($.koshkilJS.helpers.getLink('/admin/sistema/reglas/editar/' + rowData.id), 'Editar', 'fa-pencil')
                    .on('click', function () {
                        document.location=$(this).attr('href');                
                    })
                    .appendTo(buttonsWrapper);
            }
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','reglas.delete')) {
                var btnDelete;
                btnDelete=$.koshkilJS.helpers.actionButton('eliminar',rowData.id,'Borrar', 'fa-trash',false);
                btnDelete.appendTo(buttonsWrapper);
            }

            return buttonsWrapper;
        }
    },
    init: function () { 
        var columns = [
            { name: 'acciones', title:'', classes: 'col-lg-1 col-md-1 text-right', filterable: false, sortable: false, formatter: $.koshkilJS.reglas.formatters.actions },
            { name: 'nombre', title:'Nombre', classes: 'col-lg-4 col-md-4', filterable: true, sortable: true},
            { name: 'clave', title:'Clave', classes: 'col-lg-4 col-md-4', filterable: true, sortable: true},
            { name: 'atributos', title:'Atributos', classes: 'col-lg-3 col-md-3 text-right', filterable: false, sortable: true, formatter: $.koshkilJS.reglas.formatters.attributes},
        ];
        
        $('#listado-reglas').kooTable();
        $('#listado-reglas').kooTable('setColumns', columns);
        var postData = {
            action : 'obtenerListado'
        };
        $('#listado-reglas').kooTable('loadData', {
            url: '/admin/ajax/sistema/reglas',
            data: postData,
            callBack:$.koshkilJS.reglas.helpers.populateTable
        });
    }
}