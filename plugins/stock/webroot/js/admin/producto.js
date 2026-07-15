$.koshkilJS = $.koshkilJS || {};

$.koshkilJS.productos = {
    pro_codigo:0,
    listeners: {
        checkSlug: function () {
            var slug=$(this).val();
            var fieldId=$(this).attr('id');
            var idioma=fieldId.split('-').pop();
            var idProducto=$('#id').val();
            var postData={
                action: 'checkSlug',
                'slug': slug,
                'id':idProducto,
                'idioma':idioma
            };
            $.koshkilJS.helpers.callAjax(location.href,postData,function(data) {
                $('#'+fieldId).parents('.form-group').removeClass('has-error');
                if (data.status!='ok') {
                    $('#'+fieldId).parents('.form-group').addClass('has-error');
                    toastr.error(t('url_in_use', {}, 'admin'));
                }
            });
        },
        
        createSlug: function() {
            var fieldId=$(this).attr('id');
            var idioma=fieldId.split('-').pop();
            var nombre=$(this).val();
            var idProducto=$('#id').val();
            var postData={
                action: 'createSlug',
                'nombre': nombre,
                'id':idProducto,
                'idioma':idioma
            };
            var callAjax=function() {
                $.koshkilJS.helpers.callAjax('/admin/stock/ajax/productos',postData,function(data) {
                    if (data.status!='ok') {
                        toastr.error(t('url_in_use', {}, 'admin'));
                    } else {
                        $('#url-'+idioma).val(data.slug);
                        $('#url-'+idioma).parents('.form-group').removeClass('has-error');
                    }
                },function(data) {
                    console.log(data);
                });
            }
            if($('#url-'+idioma).val()!='') {
                $.koshkilJS.helpers.askConfirmation(t('already_exists_replace', {}, 'admin'),callAjax)
            } else {
                callAjax();
            }
        },
    },
    helpers: {
        validarRegistro: function(considerQueue) {
            var errors=false;

            if (considerQueue == undefined)
                considerQueue=true;
        
            var imagenesCargadas=$('.dropzone .dz-preview.dz-image-preview').length;
            var imagenesProcesadasOK=$('.dropzone .dz-preview.dz-image-preview.dz-success').length;
            if (imagenesProcesadasOK==imagenesCargadas)
                queuePending=false;
        
            if (queuePending && considerQueue){
                swal({
                    title: t('error_title', {}, 'admin'),
                    text: t('process_pending_images', {}, 'admin'),
                    type:'error',
                    html: true,
                })
                return false;
            }
            $('span.error').remove();
            $('.form-group.has-error').removeClass('has-error');
            var autoSelectTab=null;
            $('[data-required=required]').each(function() {
                if(errors==true) return;
                if ($(this).val()=='') {
                    var spanError=$('<span/>').addClass('error').html(t('required_field', {}, 'admin'));
                    $(this).after(spanError);
                    $(this).parents('.form-group').addClass('has-error');
                    autoSelectTab=$(this).parents('.tab-pane').attr('id');
                    errors=true;
                }
            });
            if (errors) {
                if (autoSelectTab) {
                    if (autoSelectTab.endsWith('-es')) autoSelectTab=autoSelectTab.replace('-es','');
                    $('a[data-toggle=tab][href=#'+autoSelectTab+']').tab('show');
                }
                swal({
                    title: t('error_title', {}, 'admin'),
                    text: t('fix_errors', {}, 'admin'),
                    type:'error',
                    html: true,
                })
                return false;
            }
            var submitButton=$(this).find('[type=submit]');
            $(submitButton).attr('disabled','disabled');
            setTimeout(function() {
                $(submitButton).removeAttr('disabled');
            },5000);
            return true;
        },
    },
    init: function() {
        for(var component in this.components) {
            if (this.components[component] && typeof this.components[component].init == "function") {
                this.components[component].init()
            }
        }
        $.koshkilJS.components.summernote.enableSummernote('[data-role=multilanguage-editor]',150);
        $('input[id^="nombre-"]').on('change',$.koshkilJS.productos.listeners.createSlug);
        $('input[id^="url-"]').on('change',$.koshkilJS.productos.listeners.checkSlug);
    
        new AutoNumeric('#precio', {
            digitGroupSeparator        : '.',
            decimalCharacter           : ','
        });
    
        new AutoNumeric('#precio2', {
            digitGroupSeparator        : '.',
            decimalCharacter           : ','
        });
    
        $('#adjunto').attachments({
            name:'adjunto',
            suffix:'',
            previewParent:'#productosForm',
            text:'Seleccionar',
        });
    
        $('#venc_oferta').on('change', function () {
            if ($(this).is(':checked')) {
                $('#vencimiento_oferta').removeAttr('disabled');
            } else {
                $('#vencimiento_oferta').attr('disabled','disabled').val('');
            }
        });
        $('#vencimiento_oferta').datepicker(dateTimeOptions);

        $('[data-role=expand-groupings]').css({
            'cursor':'pointer'
        }).on('click',function() {
            if ($(this).attr('data-state')=='closed') {
                $(this).removeClass('fa-plus-square-o').addClass('fa-minus-square-o');
                $(this).attr('data-state','open');
                $('.row[for-parent='+$(this).attr('data-grouping')+']').removeClass('hidden');
            } else {
                $(this).addClass('fa-plus-square-o').removeClass('fa-minus-square-o');
                $(this).attr('data-state','closed');
                $('.row[for-parent='+$(this).attr('data-grouping')+']').addClass('hidden');
            }
        });
    
        $('[data-role=subgrouping]').on('click',function() {
            var parentGrouping=$(this).parents('.row[for-parent]').attr('for-parent');
            if ($(this).is(':checked')) {
                $('input[type=checkbox][value='+parentGrouping+']').prop('checked',true);
            }
        })
        $('[data-role=grouping]').on('click',function() {
            var parentGrouping=$(this).attr('value');
            if ($(this).is(':checked')) {
                $('.row[for-parent='+parentGrouping+'] input[type=checkbox]').each(function() {
                    $(this).prop('checked',true);
                })
            } else {
                $('.row[for-parent='+parentGrouping+'] input[type=checkbox]').each(function() {
                    $(this).prop('checked',false);
                })
            }
            if ($('[data-role=expand-groupings][data-grouping='+parentGrouping+']').attr('data-state')=='closed')
                $('[data-role=expand-groupings][data-grouping='+parentGrouping+']').trigger('click');
        })
        $('form#productosForm').submit($.koshkilJS.validarRegistro);

        this.pro_codigo=$('#productosForm').attr('data-pro-codigo');
        if (!this.pro_codigo) this.pro_codigo=0;

        $('.select2').select2({
            width:'100%'
        });
    },

};
