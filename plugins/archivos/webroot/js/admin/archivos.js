$.koshkilJS.archivos = {
    useCategories:[],
    helpers: {
        populateTable: function (response) {
            $('#listado-archivos').kooTable('setData', response);
        },
        loadArchivos: function () { 
            
            var postData = {
                action: 'obtenerListado',
                parent: $('#listado-archivos').attr('data-behalf-of')
            };

            $('#listado-archivos').kooTable('loadData', {
                url: '/admin/archivos/ajax/manager',
                data: postData,
                callBack:$.koshkilJS.archivos.helpers.populateTable
            });

        },
        procesarArchivo:function (e) {
            e.preventDefault();
            e.stopPropagation();
            var dataAction=$(this).attr("data-action");
            var dataRecordId=$(this).attr("data-record-id");
        
            switch(dataAction) {
                case 'add':
                    $('#current_file').val("");
                    $('#fil_codigo').val("");
                    $('#categoria').val("");
                    $('#myModalLabel').html("Enviar archivo");
                    $('#btn-select-file').css('display','');
                    $('#btn-delete').css('display','none');
                    $('#btn-upload').css('display','');
                    $('#dlg-upload-file').modal('show');
                    $('#current_description').val('').removeAttr("readonly");
                    var defaultValue=$('#usuario option[data-default="1"').attr('value');
                    $('#usuario').val(defaultValue);
                    $('#categoria option[data-usr-codigo!="'+defaultValue+'"]').addClass('hidden');
                    break;
                case 'edit':
                    $('#fil_codigo').val(dataRecordId);
                    $('#myModalLabel').html("Reemplazar archivo");
                    $('#btn-select-file').css('display','');
                    $('#btn-delete').css('display','none');
                    $('#btn-upload').css('display','');
                    $('#current_description').val('').removeAttr("readonly");
                    //$('#categoria option').addClass('hidden');
                    $.koshkilJS.archivos.helpers.obtenerArchivo(dataRecordId);
                    break;
            }
        },
        
        obtenerArchivo: function(fil_codigo) {
            $.ajax({
                url: '/admin/archivos/ajax/manager',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: fil_codigo,
                    action: 'obtenerArchivo',
                    parent: $('#listado-archivos').attr('data-behalf-of')
                },
                success: function(data) {
                    if (data.status=='ok') {
                        $('#current_file').val(data.file.fil_nombre);
                        $('#current_description').val(data.file.fil_descripcion);
                        $('#usuario').val(data.file.usr_codigo).trigger('change');
                        $('#categoria').val(data.file.cat_codigo>0?data.file.cat_codigo:"");
                        $('#dlg-upload-file').modal('show');
                    } else {
                        toastr.error(data.message);
                    }
                },
                error: function(data) {
                    console.log(data)
                }
            })
        }
    },
    formatters: {
        link: function (cell) { 
            var rowData = cell.getRow().getData();
            var linkWrapper = $('<div/>');
            $('<a/>', {
                href:'/admin/archivos/descarga/'+rowData.id
            }).html(rowData.nombre).appendTo(linkWrapper);
            return linkWrapper;
        },
        urlAccesoPublico: function (cell) { 
            var rowData = cell.getRow().getData();
            var linkWrapper = $('<div/>');

            var url = new URL(location.href);
            $('<span/>').html(url.origin+'/admin/archivos/descarga/'+rowData.id).appendTo(linkWrapper);
            return linkWrapper;
        },
        actions: function (cell, formatterParams) { 
            var rowData = cell.getRow().getData();
            var acl = $.koshkilJS.cloneObject($.koshkilJS.acl);
            var buttonsWrapper = $('<div/>');

            var btnDelete;
            var btnEditar;
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','filesystem.delete')) { 
                btnDelete=$.koshkilJS.helpers.actionButton('eliminar',rowData.id, t('users.delete', {}, 'admin'), 'fa-trash')
                    .appendTo(buttonsWrapper);
            }
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'filesystem.edit')) {
                btnEditar=$.koshkilJS.helpers.actionButton('editar',rowData.id, t('users.edit', {}, 'admin'),'fa-pencil',false,$.koshkilJS.archivos.helpers.procesarArchivo,true)
                    .appendTo(buttonsWrapper);
                btnEditar.attr({
                    'data-action': 'edit',
                    'data-record-id': rowData.id
                });
            }
            return buttonsWrapper;
        },
    },
    init: function () {
        $('.upload-file').click(function(){
            $('#uploader').change(function() {
                $('#current_file').val($(this).val());
            })
            $('#uploader').click();
        });
        $('button[data-onclick]').each(function() {
            var functionName=$(this).attr('data-onclick');
            if (functionName && typeof $.koshkilJS.archivos.helpers[functionName] === "function") {
                $(this).click($.koshkilJS.archivos.helpers[functionName]);
            } else if (functionName && typeof window[functionName] === "function") {
                $(this).click(window[functionName]);
            } 
        });
        $('#upload-form').ajaxSubmit().on('koshkilJS.ajaxSubmit.success',function(evt,data) {
            if (data.status=='fail') {
                toastr.error(data.message);
                return;
            } else {
                toastr.success(data.message);
                location.reload();
            }
        }).on('koshkilJS.ajaxSubmit.error',function(evt,data) {
            console.log([evt,data]);
        })
        $('#usuario').on('change', function () {
            $('#categoria option').addClass('hidden');
            $('#categoria option[data-usr-codigo='+$(this).val()+']').removeClass('hidden');
        })

        columns = [
            { name: 'actions', title: t('table.actions', {}, 'admin'), classes: 'col-lg-1 col-md-1', filterable: false, sortable: false, formatter: $.koshkilJS.archivos.formatters.actions},
            { name: 'descripcion', title: t('description'), breakpoints:'all', classes: 'col-lg-12 col-md-12', filterable: true, sortable: true},
            { name: 'url', title: t('table.url_acceso_publico', {}, 'admin'), breakpoints:'all', classes: 'col-lg-12 col-md-12', filterable: true, sortable: true, formatter: $.koshkilJS.archivos.formatters.urlAccesoPublico},
            { name: 'nombre', title: t('name'), classes: 'col-lg-5 col-md-5', filterable: true, sortable: true, formatter: $.koshkilJS.archivos.formatters.link},
            { name: 'categoria', title: t('category'), classes: 'col-lg-2 col-md-2', filterable: true, sortable: true},
            { name: 'autor', title: t('author'), breakpoints:'xs sm', classes: 'col-lg-2 col-md-2', filterable: true, sortable: true},
            { name: 'creado', title: t('created'), breakpoints:'xs sm', classes: 'col-lg-2 col-md-2', filterable: true, sortable: true},
        ];

        $('#listado-archivos').kooTable();
        $('#listado-archivos').kooTable('setColumns', columns);

        $.koshkilJS.archivos.helpers.loadArchivos();

    }
};