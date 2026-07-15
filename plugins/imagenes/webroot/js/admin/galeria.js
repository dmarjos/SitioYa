$.koshkilJS.galerias = {
    helpers: {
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
    listeners: {
        filterCategorias: function() {
            $('#categoria').select2('destroy');
            $('#categoria').html('');
            if ($(this).val()=='') {
                $('<option>',{value:''}).html('Seleccione el usuario').appendTo($('#categoria'));
                $('#categoria').attr('disabled','disabled')
            } else {
                $('<option>',{value:''}).html('Seleccione la categor&iacute;a').appendTo($('#categoria'));
                var catUsuario = categorias['c' + $(this).val()];
                for(var cat in catUsuario) {
                    $('<option>',{value: catUsuario[cat].cat_codigo}).html(catUsuario[cat].cat_nombre).appendTo($('#categoria'));
                }
                $('#categoria').val(catSeleccionada ? catSeleccionada : '');
            }
            $('#categoria').removeAttr('disabled').select2({
                width:'100%'
            });
        }

    },
    formatters: {
    },
    init: function () { 
        $.koshkilJS.components.summernote.enableSummernote('[data-role=multilanguage-editor]',150);
        $('#usuario').on('change', $.koshkilJS.galerias.listeners.filterCategorias);
        $('#categoria, #usuario').select2({
            width:'100%'
        });
        $('#usuario').trigger('change');
        $('#portada').uploadWithPreview({
            name:'portada',
            suffix:'',
            previewParent:'#galeriasForm',
            text: t('select'),
        });
       $('form#galeriasForm').submit($.koshkilJS.galerias.helpers.validarRegistro);
    }
}