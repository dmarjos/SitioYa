$.koshkilJS.mensajes = $.koshkilJS.mensajes || {};
$.koshkilJS.mensajes.modules = $.koshkilJS.mensajes.modules || {};
$.koshkilJS.mensajes.modules.common = {
    usersList: [],
    listeners: {
        saveAsDraft: function () {
            $('#msf_codigo').val(messagesFolders.folder_id.borradores);
            $('#msg-form').submit();
        },
    },
    init: function () { 
        $('#para').select2({
            'placeholder': t('messages.select_recipients', {}, 'admin'),
            'width': '100%',
            'multiple':true
        });
        var custToolbar= [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert',['link','hr','table']],
            ['misc', ['codeview']],
        ];
    
        var summerNoteOptions={
            disableDragAndDrop: true,
            height: 250,
            toolbar: custToolbar,
            /*
            callbacks: {
                onPaste:function (e) {
                    e.preventDefault();
                    var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');
                    document.execCommand('insertText', false, bufferText);
                }
            }
            */
        };
        $('#mensaje').summernote(summerNoteOptions);
        
        $('[data-role=draft]').on('click', $.koshkilJS.mensajes.modules.common.listeners.saveAsDraft);
    }
}
