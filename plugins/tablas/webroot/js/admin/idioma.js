$.koshkilJS.idiomas = {
    helpers: {
    },
    listeners: {},
    formatters: {
    },
    init: function () { 
        $('#bandera').uploadWithPreview({
            name:'bandera',
            suffix:'',
            previewParent:'#idiomasForm',
            text: t('select'),
        });
    }
}