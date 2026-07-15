$.koshkilJS.opciones = {
    helpers: {
        swapPasswordType: function() {
            if ($(this).data('hidden')) {
                $(this).find('i').removeClass('fa-eye-slash').addClass('fa-eye');
                $(this).parents('div.input-group').find('input').attr('type','text');
                $(this).data('hidden',false);
            } else {
                $(this).parents('div.input-group').find('input').attr('type','password');
                $(this).data('hidden',true);
                $(this).find('i').removeClass('fa-eye').addClass('fa-eye-slash');
            }
        }
    },
    init: function() {
        $('div[data-role=opciones] input[type=password]').each(function() {
            $(this).parents('div.input-group').find('span').css({
                'cursor': 'pointer'
            }).data('hidden',true).on('click',$.koshkilJS.opciones.helpers.swapPasswordType);
        });
    }
}

$(document).ready(function() {
    $.koshkilJS.opciones.init();  
});