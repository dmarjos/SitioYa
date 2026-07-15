$.koshkilJS.etiquetas = {
    helpers: {
        formatTags:function (tag) {
            if (!tag.id) {
                return tag.text;
            }
        
            var icon='<span><i class="fa fa-fw fa-lg '+tag.element.value.toLowerCase()+'"></i>&nbsp;'+tag.text+'</span>';
            var $tag = $(icon);
            return $tag;
        }
    },
    listeners: {},
    formatters: {
    },
    init: function () { 
        $('form#etiquetasForm').submit($.koshkilJS.helpers.validarRegistro);
        $("#faicon").select2({
            templateResult: $.koshkilJS.etiquetas.helpers.formatTags,
            templateSelection: $.koshkilJS.etiquetas.helpers.formatTags
        });
    }
}