$.koshkilJS.opciones = {
    helpers: {
    },
    listeners: {
        saveValue: function() {
            $('.error').removeClass('error');
            var value = $(this).val();
            if($(this).attr('data-valid') != undefined) {
                var regexp=new RegExp('^' + $(this).attr('data-valid') + '$','g');
                if (!regexp.test(value)) {
                    toastr.error(t('invalid_value', {}, 'admin'));
                    $(this).parents('.form-group').addClass('error');
                    return;
                }
            }
            if($(this).attr('min') != undefined || $(this).attr('max') != undefined) {
                var minValue = parseFloat($(this).attr('min'),10);
                var maxValue = parseFloat($(this).attr('max'),10);
                value = parseFloat(value,10);
                if (isNaN(value) || value<minValue || value>maxValue) {
                    toastr.error(t('value_range', { min: minValue, max: maxValue }, 'admin'));
                    $(this).parents('.form-group').addClass('error');
                    return;
                }
            }
            $.ajax({
                url: '/admin/opciones/ajax/defaults',
                type: 'post',
                dataType: 'json',
                data: {
                    action: 'saveDefaultValue',
                    variable: $(this).attr('name'),
                    value: value
                }
            })
        },
    },
    init: function() {
        $('[data-role=plugin-defaults]').on('change',$.koshkilJS.opciones.listeners.saveValue);
    }
}

$(document).ready(function() {
    $.koshkilJS.opciones.init();  
});