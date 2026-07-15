$.koshkilJS.perfil.multiFactorAuthentication = {
    updateInterval: null,
    helpers: {
        enableMultifactorAuthentication: function () {
            $.ajax({
                url: '/admin/ajax/sistema/usuarios',
                type: 'POST',
                dataType: 'json',
                data: {
                    action : 'enableMFA'
                },
                success: function(response) {
                    $('#mfa-qr').html('');
                    const qrcode = new QRCode('mfa-qr', {
                        text: response.imageSrc,
                        width: 300,
                        height: 300,
                        colorDark : '#000',
                        colorLight : '#fff',
                        correctLevel : QRCode.CorrectLevel.H
                    });

                    $('.form-group[data-role=mfa]').removeClass('hidden');
                    $.koshkilJS.perfil.multiFactorAuthentication.updateInterval = setInterval($.koshkilJS.perfil.multiFactorAuthentication.helpers.updateQR,300000);
                }
            })
        },
        disableMultifactorAuthentication: function () {
            $.ajax({
                url: '/admin/ajax/sistema/usuarios',
                type: 'POST',
                dataType: 'json',
                data: {
                    action : 'disableMFA'
                },
                success: function(response) {
                    $('.form-group[data-role=mfa]').addClass('hidden');
                }
            })
        },
        updateQR : function() {
            $.ajax({
                url: '/admin/ajax/sistema/usuarios',
                type: 'POST',
                dataType: 'json',
                data: {
                    action : 'getAuthenticatorQR'
                },
                success: function(response) {
                    $('#mfa-qr').html('');
                    const qrcode = new QRCode('mfa-qr', {
                        text: response.imageSrc,
                        width: 300,
                        height: 300,
                        colorDark : '#000',
                        colorLight : '#fff',
                        correctLevel : QRCode.CorrectLevel.H
                    });
                }
            })
        },
        validarPin : function() {
            $.ajax({
                url: '/admin/ajax/sistema/usuarios',
                type: 'POST',
                dataType: 'json',
                data: {
                    action : 'verificarPINAuthenticator',
                    pin_authenticator: $('#mfa-verification-pin').val()
                },
                success: function(response) {
                    if(response.status == 'ok') {
                        if($.koshkilJS.perfil.multiFactorAuthentication.updateInterval) {
                            clearInterval($.koshkilJS.perfil.multiFactorAuthentication.updateInterval);
                        }
                        $('.form-group[data-role=mfa]').addClass('hidden');
                    } else {
                        toastr.error('Ha ocurrido un error al validar el C&oacute;digo de Seguridad');
                    }
                }
            })
        }
    },
    init: function () {
        $('#validarPin').on('click',$.koshkilJS.perfil.multiFactorAuthentication.helpers.validarPin);
        $('#enable_mfa').on('change',function() {
            if ($(this).is(':checked')) {
                $.koshkilJS.perfil.multiFactorAuthentication.helpers.enableMultifactorAuthentication();
            } else {
                $.koshkilJS.perfil.multiFactorAuthentication.helpers.disableMultifactorAuthentication();
            }
        })
        if ($('#enable_mfa').is(':checked')) {
            $.koshkilJS.perfil.multiFactorAuthentication.helpers.updateQR();
        }
    }
}