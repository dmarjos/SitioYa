$.koshkilJS = $.koshkilJS || {};
$.koshkilJS.widgets = $.koshkilJS.widgets || {};

$.koshkilJS.components = $.koshkilJS.components || {};
$.koshkilJS.components.dropZone = $.koshkilJS.components.dropZone || {};

$.extend($.koshkilJS.widgets, {
    uploads: {
        dropzone: null,
        maxFileSize: null,
        init: function() {
            var dzForm=$('#dropzone-biblioteca');
            $.koshkilJS.widgets.uploads.maxFileSize=parseInt($(dzForm).attr('data-max-filesize'));

            $.koshkilJS.components.dropZone.options.url=$(dzForm).attr('action');
            $.koshkilJS.components.dropZone.options.params={
                'action':$(dzForm).find('[name=dzaction]').val(),
                'gal_grupo':$(dzForm).find('[name=gal_grupo]').val(),
                'gal_relacionado':$(dzForm).find('[name=gal_relacionado]').val(),
            };
                //$.koshkilJS.widgets.uploads.dropzone = new Dropzone('div#dropzone-biblioteca', {url: $('div#dropzone-biblioteca').attr('action')});
        }
    }
})

$.extend($.koshkilJS.components.dropZone, {
    listeners: {
        addedFile: function(event) {
            queuePending=true;
            $('#documentos .alert.alert-warning').removeClass('hidden');
            $('#documentos button#procesar-dropzone').removeClass('hidden');
        },
    },
});
$.extend($.koshkilJS.components.dropZone, {
    options: {
        autoProcessQueue: false,
        addRemoveLinks:false,
        parallelUploads: 4,
        uploadMultiple: true,
        maxFilesize: $.koshkilJS.widgets.uploads.maxFileSize,
        paramName:'documento',
        previewsContainer: '#dropzone-biblioteca .dropzone-previews',
        previewTemplate: $('#preview-template').html(),
        dictDefaultMessage:'',
        dictFileTooBig:"Archivo demasiado grande ({{filesize}}MB). Tama&ntilde;o M&aacute;ximo: {{maxFilesize}}MB.",
        dictFallbackMessage: 'Su navegador no acepta uploads por drag&drop',
        dictFallbackText: null,
        dictInvalidFileType: 'Tipo de archivo inv&aacute;lido',
        dictCancelUpload: 'Cancelar',
        dictUploadCanceled: 'Upload cancelado',
        dictCancelUploadConfirmation: '&iquest;Desea realmente cancelar el upload?',
        dictRemoveFile: 'Quitar imagen',
        dictRemoveFileConfirmation: '&iquest;Desea realmente quitar la imagen?',
        dictMaxFilesExceeded: 'Cantidad m&aacute;xima de imagenes alcanzada',
        init: function() {
            this.on("addedfile", $.koshkilJS.components.dropZone.listeners.addedFile);
        }
    },
});


$(document.body).ready(function() {
    $.koshkilJS.widgets.uploads.init(); 
    Dropzone.options.dropzoneBiblioteca = $.koshkilJS.components.dropZone.options;
});