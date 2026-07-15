$.koshkilJS = $.koshkilJS || {};
$.koshkilJS.usuarios = $.koshkilJS.usuarios || {};
$.extend($.koshkilJS.usuarios.modules, {
    multidomain: {
        formatters: {
            actions: function (cell, formatterParams) {
                return formatterParams.buttonsWrapper;
            },
        },
        listeners: {
            checkDomain: function() {
                var domainName = $(this).val();
                var path = '';
                if (domainName.split('/').length>1) {
                    var parts = domainName.split('/');
                    domainName = parts.shift();
                    path = parts.join('/');
                }
                var regexp = new RegExp(/^[\.a-z]{0,32}[a-zA-Z0-9][a-zA-Z0-9-]{0,61}[a-zA-Z0-9](?:\.[a-zA-Z]{2,})+$/);
                if (regexp.test(domainName)) {
                    $('#domain-qr').html('');
                    $('#domain-qr').parents('.form-group').removeClass('hidden');
                    const qrcode = new QRCode('domain-qr', {
                        text: 'https://' + domainName + (path ? ('/' + path) : ''),
                        width: 300,
                        height: 300,
                        colorDark : '#000',
                        colorLight : '#fff',
                        correctLevel : QRCode.CorrectLevel.H
                    });
                } else {
                    $('#domain-qr').parents('.form-group').addClass('hidden');
                }
            }
        },
        init: function() {
            $('#dominio').on('keyup',$.koshkilJS.usuarios.modules.multidomain.listeners.checkDomain);
            $('#dominio').trigger('keyup');
        }
    }
})

