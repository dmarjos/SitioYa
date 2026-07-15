$.koshkilJS = $.koshkilJS || {};

$.koshkilJS.login = {
    processing: false,
    listeners: {
        resetPassword : function() {
            if ($.koshkilJS.login.processing) return;
            if ($('#email').val()=='') {
                $('#email').parents('.form-group').addClass('has-error');
                $('<span/>').addClass('pull-left').html($('#email').attr('data-message')).appendTo($('#email').parent());
                return;
            }
            $('#email').parents('.form-group').removeClass('has-error');
            $(this).html('<i class="fa fa-spinner fa-spin fa-fw"></i> Aguarda un momento');
            $(this).parent().find('#cancel').css('display','none');
            $.koshkilJS.login.processing=true;
            $.ajax({
                url: '/admin/ajax/sistema/usuarios',
                type:'post',
                dataType:'json',
                data: {
                    action: 'resetPassword',
                    step:1,
                    email:$('#email').val()
                },
                success: function(data) {
                    $('#email').val('');
                    if (data.status=='error') {
                        toastr.error(data.message);
                    } else if (data.status=='ok') {
                        toastr.success(data.message);
                    }
                    $('#restablecer-password .close').click();
                    $('#reset-pwd').html('Siguiente');
                    $('#reset-pwd').parent().find('#cancel').css('display','');
                    $.koshkilJS.login.processing=false;
                },
                error: function (data) {
                    $('#reset-pwd').html('Siguiente');
                    $('#reset-pwd').parent().find('#cancel').css('display','');
                    $.koshkilJS.login.processing=false;
                }
    
            });
        },
    },
    init: function() {
        $('form[role=login-form] input').each(function() {
            $(this).removeAttr('required');
        });
        $('form[role=login-form]').on('submit',function(e) {
            var error=false;
            $('form[role=login-form] .form-group').removeClass('has-error');
            $('form[role=login-form] .form-group span').remove();
            $('form[role=login-form] input').each(function() {
                if($(this).val()=='') {
                    $(this).parents('.form-group').addClass('has-error');
                    $('<span/>').addClass('pull-left').html($(this).attr('data-message')).appendTo($(this).parents('.form-group'));
                    error=true;
                }
                if (error && $(this).attr('name')=='mfa_pin' && !$(this).is(':visible')) {
                    error = false;
                }
            });

            if (!error) {
                e.preventDefault();
                e.stopPropagation();
                var postData = {
                    isAjax : '1',
                    email: $('[role=login-form] [name="email"]').val(),
                    password: $('[role=login-form] [name="password"]').val(),
                };
                if($('[role=login-form] [name=mfa_pin]').is(':visible')) {
                    postData.mfa_pin = $('[role=login-form] [name="mfa_pin"]').val();
                }
                $.ajax({
                    url: $('[role=login-form]').attr('action'),
                    type: 'POST',
                    data: postData,
                    dataType: 'json',
                    success: function(response) {
                        if(response.status == 'ok') {
                            location.reload();
                        } else if (response.status == 'mfa') {
                            $('[role=login-form] [data-role=login]').addClass('hidden');
                            $('[role=login-form] [data-role=mfa]').removeClass('hidden');
                        } else {
                            toastr.error(response.message);
                        }
                    }
                });
            } else {
                return false;
            }
        });
        $('#reset-pwd').on('click', $.koshkilJS.login.listeners.resetPassword);
    },
};

$.koshkilJS.forceRunModule = 'login';