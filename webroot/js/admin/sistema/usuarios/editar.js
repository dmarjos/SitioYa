$.koshkilJS.forceRunModule = 'usuarios';
$.koshkilJS = $.koshkilJS || {};

$.koshkilJS.usuarios = {
    modules: {},
    init: function () {
        $('#logo-archivo').uploadWithPreview({
            name:'logo',
            suffix:'',
            previewParent:'#usersForm',
            text:'Seleccionar',
        });
        $('#favicon-archivo').uploadWithPreview({
            name:'favicon',
            suffix:'',
            previewParent:'#usersForm',
            text:'Seleccionar',
        });
        $('#fecha_nacimiento').datepicker(dateTimeOptions);
        $('#imagen-perfil').uploadWithPreview({
            name:'profile',
            suffix:'',
            previewParent:'#usersForm',
            text:'Seleccionar',
            externalPreview: true,
            externalPreviewContainer: '#foto-perfil-view'
        });


        for (var module in $.koshkilJS.usuarios.modules || {}) {
            if (typeof $.koshkilJS.usuarios.modules[module] === 'object' && typeof $.koshkilJS.usuarios.modules[module].init == 'function') {
                $.koshkilJS.usuarios.modules[module].init();
            }
        }
    },
}