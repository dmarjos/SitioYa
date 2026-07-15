$.koshkilJS.agrupaciones = {
    helpers: {
    },
    listeners: {},
    formatters: {
    },
    init: function () { 
        $.koshkilJS.components.summernote.enableSummernote('[data-role=multilanguage-editor]',150);
        $('form#agrupacionesForm').submit($.koshkilJS.helpers.validarRegistro);
    }
}