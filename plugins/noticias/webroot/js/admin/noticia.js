$.koshkilJS.noticias = {
    etiquetas_disponibles:[],
    helpers: {
        etiquetaEliminada: function(etiqueta) {
            $.koshkilJS.noticias.etiquetas_disponibles[etiqueta]="1";
            $.koshkilJS.noticias.helpers.showOtrasEtiquetas();
        },
        
        showOtrasEtiquetas: function() {
            $('#otras_etiquetas').html('');
            for(var eti in $.koshkilJS.noticias.etiquetas_disponibles) {
                if (eti) {
                    var etiqueta=$.koshkilJS.noticias.etiquetas_disponibles[eti];
                    if (etiqueta=='1') {
                        var boton=$('<button />').addClass('btn btn-primary btn-xs').css({'margin-right':'3px','margin-bottom':'3px'}).html(eti).appendTo($('#otras_etiquetas'));
                        $(boton).click(function() {
                            var texto=$(this).html();
                            $.koshkilJS.noticias.etiquetas_disponibles[texto]="0";
                            $('#tags').addTag(texto);
                            $(this).remove();
                        });
                    }
                }
            }
        },
        checkSlug: function() {
            var slug=$(this).val();
            var fieldId=$(this).attr('id');
            var idioma=fieldId.split('-').pop();
            var idNoticia=$('#id').val();
            var postData={
                'action': 'checkSlug',
                'slug': slug,
                'id':idNoticia,
                'idioma':idioma
            };
            $.koshkilJS.helpers.callAjax('/admin/noticias/ajax/manager',postData,function(data) {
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
            var titulo=$(this).val();
            var idNoticia=$('#id').val();
            var postData={
                'action': 'createSlug',
                'titulo': titulo,
                'id':idNoticia,
                'idioma':idioma
            };
            var callAjax=function() {
                $.koshkilJS.helpers.callAjax('/admin/noticias/ajax/manager',postData,function(data) {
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
                $.koshkilJS.helpers.askConfirmation('Ya existe una URL definida para la noticia. Desea reemplazarla? Se realizar&aacute;n los chequeos correspondientes',callAjax)
            } else {
                callAjax();
            }
        },
        
        
        validarRegistro: function (considerQueue) { 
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
    listeners: {},
    formatters: {
    },
    init: function () { 
        $.koshkilJS.components.summernote.enableSummernote('[data-role=multilanguage-editor]', 150);
        $.koshkilJS.noticias.etiquetas_disponibles = JSON.parse($('#tags').attr('data-available'));
        $('input[id^="titulo-"]').on('change',$.koshkilJS.noticias.helpers.createSlug);
        $('input[id^="url-"]').on('change',$.koshkilJS.noticias.helpers.checkSlug);
        $('#categoria').select2({
            width:'100%'
        });
    
        $('form#noticiasForm').submit($.koshkilJS.noticias.helpers.validarRegistro);
        $('#portada').uploadWithPreview({
            name:'portada',
            suffix:'',
            previewParent:'#noticiasForm',
            text: t('select'),
        });
        $('#fecha_publicacion').datepicker(dateTimeOptions);
        $("#noticiasForm #tags").tagsInput({width: '100%',height:'auto',defaultText:'etiquetas',onRemoveTag:$.koshkilJS.noticias.helpers.etiquetaEliminada});
        $.koshkilJS.noticias.helpers.showOtrasEtiquetas();
    }
}
