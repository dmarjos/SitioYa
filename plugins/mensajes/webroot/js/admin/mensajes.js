$.koshkilJS.mensajes = {
    modules: {},
    currentFolder:'',
    helpers: {
    },
    listeners: {
    },
    init: function () { 
        var scriptPath=document.location.pathname.substr(1);
        var pathParts=scriptPath.split('/');
        this.currentFolder = pathParts[2];

        $('#side-menu #mensajes #' + this.currentFolder).addClass('active');
        for (var module in $.koshkilJS.mensajes.modules) {
            if (typeof $.koshkilJS.mensajes.modules[module]["init"] === 'function') {
                $.koshkilJS.mensajes.modules[module].init();
            }
        }

    }
}
