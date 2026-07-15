$.koshkilJS = $.koshkilJS || {};
$.koshkilJS.usuarios = $.koshkilJS.usuarios || {};
$.extend($.koshkilJS.usuarios.modules, {
    multidomain: {
        formatters: {
            actions: function (cell, formatterParams) {
                return formatterParams.buttonsWrapper;
            },
        },
    }
})

