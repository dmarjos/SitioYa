$.koshkilJS.productos = {
    helpers: {
        populateTable: function (response) {
            $('#listado-productos').data('numRows',response.rows.length);
            $('#listado-productos').kooTable('setData', response);
        },
        loadProductos: function () { 
            var postData = {
                action: 'obtenerListado',
            };

            $('#listado-productos').kooTable('loadData', {
                url: '/admin/stock/ajax/productos',
                data: postData,
                callBack:$.koshkilJS.productos.helpers.populateTable
            });
        },
    },
    listeners: {
        moveUp: function(evt) {
            var btn = $(evt.currentTarget);
            var pro_codigo = $(btn).attr('data-id');
            var postData = {
                action: 'subirPosicion',
                id: pro_codigo
            };

            $('#listado-productos').kooTable('loadData', {
                url: '/admin/stock/ajax/productos',
                data: postData,
                callBack:$.koshkilJS.productos.helpers.populateTable
            });
        },
        moveDown: function(evt) {
            var btn = $(evt.currentTarget);
            var pro_codigo = $(btn).attr('data-id');
            var postData = {
                action: 'bajarPosicion',
                id: pro_codigo
            };

            $('#listado-productos').kooTable('loadData', {
                url: '/admin/stock/ajax/productos',
                data: postData,
                callBack:$.koshkilJS.productos.helpers.populateTable
            });
        },
    },
    formatters: {
        actions: function (cell, formatterParams) { 
            var rowData = cell.getRow().getData();
            var buttonsWrapper = $('<div/>');

            var canEdit = $.koshkilJS.acl.hasRoleOrRule('Superusuario', 'productos.edit');
            var canDelete = $.koshkilJS.acl.hasRoleOrRule('Superusuario', 'productos.delete')
            var usesAccesories = $.koshkilJS.acl.hasRoleOrRule('Superusuario', 'accesorios')
            var usesVariaciones = $.koshkilJS.acl.hasRoleOrRule('Superusuario', 'variaciones')
            var btnDelete;

            if (canDelete) { 
                btnDelete=$.koshkilJS.helpers.actionButton('eliminar',rowData.id, t('users.delete', {}, 'admin'), 'fa-trash')
                    .appendTo(buttonsWrapper);
            }
            if (canEdit) {
                $.koshkilJS.helpers.button('/admin/stock/productos/editar/' + rowData.id, t('users.edit', {}, 'admin'), 'fa-pencil')
                    .appendTo(buttonsWrapper);
            }

            if (canEdit && canDelete) {
                btnMoveUp=$.koshkilJS.helpers.actionButton('moveUp',rowData.id, 'Subir', 'fa-arrow-up', rowData.indice == 1, $.koshkilJS.productos.listeners.moveUp, true)
                    .appendTo(buttonsWrapper);
                if (rowData.indice == 1) {
                    btnMoveUp.css('opacity',0);
                }
                btnMoveDown=$.koshkilJS.helpers.actionButton('moveDown',rowData.id, 'Bajar', 'fa-arrow-down', rowData.indice == $('#listado-productos').data('numRows'), $.koshkilJS.productos.listeners.moveDown, true)
                    .appendTo(buttonsWrapper);
                if (rowData.indice == $('#listado-productos').data('numRows')) {
                    btnMoveDown.css('opacity',0);
                }
            }
            if(canEdit && usesAccesories) {
                var btnAccesorios = $.koshkilJS.helpers.button('/admin/stock/productos/' + rowData.id + '/accesorios', t('table.accesorios', {}, 'admin'), 'fa-barcode')
                    .appendTo(buttonsWrapper);

                if (rowData.accesorios > 0) {
                    btnAccesorios.find('button').addClass('btn-success');
                } else {
                    btnAccesorios.find('button').addClass('btn-white');
                }
            }
            if(canEdit && usesVariaciones) {
                var btnVariaciones = $.koshkilJS.helpers.button('/admin/stock/productos/' + rowData.id + '/variaciones', t('table.variaciones', {}, 'admin'), 'fa-cubes')
                    .appendTo(buttonsWrapper);

                if (rowData.variaciones > 0) {
                    btnVariaciones.find('button').addClass('btn-success');
                } else {
                    btnVariaciones.find('button').addClass('btn-white');
                }
            }

            return buttonsWrapper;
        },
        flags: function (cell) { 
            var rowData = cell.getRow().getData();
            var buttonsWrapper = $('<div/>');
            var switchContainer=$('<div/>').addClass('col-md-3 cust-padding-left-2 cust-padding-right-2').appendTo(buttonsWrapper);
            $($.koshkilJS.plugins.formatters.onOffSwitch({
                attrName: 'pro-codigo',
                name: 'destacado',
                id: rowData.codigo,
                checked: rowData.destacado == '1',
            })).appendTo(switchContainer);
            var switchContainer=$('<div/>').addClass('col-md-3 cust-padding-left-2 cust-padding-right-2').appendTo(buttonsWrapper);
            $($.koshkilJS.plugins.formatters.onOffSwitch({
                attrName: 'pro-codigo',
                name: 'hot',
                id: rowData.codigo,
                checked: rowData.hot == '1',
            })).appendTo(switchContainer);
            var switchContainer=$('<div/>').addClass('col-md-3 cust-padding-left-2 cust-padding-right-2').appendTo(buttonsWrapper);
            $($.koshkilJS.plugins.formatters.onOffSwitch({
                attrName: 'pro-codigo',
                name: 'envio',
                id: rowData.codigo,
                checked: rowData.envio == '1',
            })).appendTo(switchContainer);
            var switchContainer=$('<div/>').addClass('col-md-3 cust-padding-left-2 cust-padding-right-2').appendTo(buttonsWrapper);
            $($.koshkilJS.plugins.formatters.onOffSwitch({
                attrName: 'pro-codigo',
                name: 'financiado',
                id: rowData.codigo,
                checked: rowData.financiado == '1',
            })).appendTo(switchContainer);

            return buttonsWrapper;
        },
        stock: function (cell) { 
            var rowData = cell.getRow().getData();
            if (rowData.stock_readonly) {
                return cell.value();
            } else {
                var stockInput = $('<input/>').attr({
                    'data-role': 'cambiar-stock',
                    'data-pro-codigo': rowData.id,
                    'type': 'text',
                }).addClass('form-control')
                    .val(rowData.stock);
                return stockInput;
            }
        },
        estado: function (cell) { 
            var rowData = cell.getRow().getData();
            var buttonsWrapper = $('<div/>');
            $($.koshkilJS.plugins.formatters.onOffSwitch({
                attrName: 'pro-codigo',
                name: 'estado',
                id: rowData.activo,
                checked: rowData.activo == '1',
            })).appendTo(buttonsWrapper);

            return buttonsWrapper;
        },
    },
    init: function () { 
        var flags=[
            '<div class="row no-margin no-padding">',
            '<div class="col-md-3 no-margin no-padding">Destacado</div>',
            '<div class="col-md-3 no-margin no-padding">HOT</div>',
            '<div class="col-md-3 no-margin no-padding">Env&iacute;o</div>',
            '<div class="col-md-3 no-margin no-padding">Financiaci&oacute;n</div>',
            '</div>'
        ];

        columns = [
            { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-2 col-md-2', filterable: false, sortable: false, formatter: $.koshkilJS.productos.formatters.actions},
            { name: 'stock', title: t('table.stock', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: true, sortable: true, formatter: $.koshkilJS.productos.formatters.stock},
            { name: 'flags', title:flags.join(''), classes: 'col-lg-3 col-md-3', filterable: false, sortable: true, formatter: $.koshkilJS.productos.formatters.flags},
            { name: 'activo', title: t('table.publicado', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: true, formatter: $.koshkilJS.productos.formatters.estado},
            { name: 'producto', title: t('table.producto', {}, 'admin'), classes: 'col-lg-3 col-md-3', filterable: true, sortable: true},
            { name: 'categoria', title: t('table.categoria', {}, 'admin'), classes: 'col-lg-2 col-md-2', filterable: true, sortable: true},
            { name: 'precio', title: t('table.precio', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: true, sortable: true},
        ];

        $('#listado-productos').kooTable();
        $('#listado-productos').kooTable('setColumns', columns);

        $.koshkilJS.productos.helpers.loadProductos();
    }
}