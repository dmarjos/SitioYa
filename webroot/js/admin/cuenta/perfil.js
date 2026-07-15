$.koshkilJS = $.koshkilJS || {};

$.koshkilJS.perfil = {
    username : null,
    init: function () {
        if (this.chat) {
            this.chat.init();
        }
        if (this.multiFactorAuthentication) {
            this.multiFactorAuthentication.init();
        }
        this.username = $('#usersForm #username').val();
        $('#imagen-perfil').uploadWithPreview({
            name:'profile',
            suffix:'',
            previewParent:'#usersForm',
            text:'Seleccionar',
        });
    },

};
