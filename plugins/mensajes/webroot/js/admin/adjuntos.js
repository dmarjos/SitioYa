$.koshkilJS.mensajes = $.koshkilJS.mensajes || {};
$.koshkilJS.mensajes.modules = $.koshkilJS.mensajes.modules || {};
$.koshkilJS.mensajes.modules.adjuntos = {
    helpers: {
        addAttachmentLink: function () {
            $('<a/>', {
                href:'#'
            }).on('click',$.koshkilJS.mensajes.modules.adjuntos.listeners.addAttachment).html(t('messages.add_attachment', {}, 'admin')).appendTo('[data-role=attachment-container]');
        }
    },
    listeners: {
        fileChange: function (evt) { 
            function getReadableFileSizeString(fileSizeInBytes) {
                var i = -1;
                var byteUnits = [' kB', ' MB', ' GB', ' TB', 'PB', 'EB', 'ZB', 'YB'];
                do {
                    fileSizeInBytes /= 1024;
                    i++;
                } while (fileSizeInBytes > 1024);
              
                return Math.max(fileSizeInBytes, 0.1).toFixed(1) + byteUnits[i];
            }
            for (const file of this.files) {
                var fileReader = new FileReader();
                fileReader.onload = (function (e) {
                    var fileInfo = e.target.result.split(',');
                    var header = fileInfo[0].split(';');
                    var selectedFileInfo = [];
                    selectedFileInfo.push('name:' + file.name);
                    selectedFileInfo.push('mime:' + header[0].replace('data:', ''));
                    selectedFileInfo.push(header[1]);
                    fileInfo[0] = selectedFileInfo.join(';');
                    $('<input/>', {
                        type: 'hidden',
                        'data-role': 'file',
                        name: 'attachment[]'
                    })
                        .val(fileInfo.join(','))
                        .appendTo('[data-role="attachment-container"]');
                    
                    var size = file.size;
                    
                    $('[data-role="attachment-container"] a').before($('<label/>').html(file.name +'&nbsp;('+getReadableFileSizeString(size)+')'+ '&nbsp;<i class="fa fa-times"></i>'));

                });
                fileReader.readAsDataURL(file);
            }
        },
        addAttachment: function (evt) {
            evt.stopPropagation();
            evt.preventDefault();
            var attachment = $('<input/>', {
                type: 'file',
                'name': 'adjunto[]',
                id: 'u'+$.koshkilJS.helpers.uniqId()
            }).addClass('hidden')
                .on('change',$.koshkilJS.mensajes.modules.adjuntos.listeners.fileChange)
                .on('cancel',$.koshkilJS.mensajes.modules.adjuntos.listeners.fileChange)
                .appendTo('[data-role=attachment-container]');
            $(attachment).trigger('click');
        }
    },
    init: function () { 
        $.koshkilJS.mensajes.modules.adjuntos.helpers.addAttachmentLink()
    }
}
