$.koshkilJS = $.koshkilJS || {};
$.koshkilJS.usuarios = $.koshkilJS.usuarios || {};
$.extend($.koshkilJS.usuarios.modules, {
    archivos: {
        formatters: {
            actions: function (cell, formatterParams) {
                var rowData = cell.getRow().getData();
                var buttonsWrapper = formatterParams.buttonsWrapper;
                
                var btnMensajes=$.koshkilJS.helpers.button('/admin/archivos/listado/' + rowData.id, t('file'), 'fa-file', formatterParams.readonly=='1')
                    .appendTo(buttonsWrapper);
                
                btnMensajes.attr({
                    'data-for-plugin': 'archivos'
                });
                
                return buttonsWrapper;
            }
        }
    }
})
