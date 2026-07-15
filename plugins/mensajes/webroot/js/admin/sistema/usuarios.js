$.koshkilJS = $.koshkilJS || {};
$.koshkilJS.usuarios = $.koshkilJS.usuarios || {};
$.extend($.koshkilJS.usuarios.modules, {
    multidominio: {
        formatters: {
            actions: function (cell, formatterParams) {
                return formatterParams.buttonsWrapper;
            }
        }
    }
})
