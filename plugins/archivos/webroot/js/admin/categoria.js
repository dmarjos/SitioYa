$.koshkilJS.categorias = {
    helpers: {
    },
    listeners: {},
    formatters: {
    },
    init: function () { 
        $.koshkilJS.components.summernote.enableSummernote('[data-role=multilanguage-editor]',150);
        $('form#categoriasForm').submit($.koshkilJS.helpers.validarRegistro);
    }
}