$.koshkilJS.forceRunModule = 'usuarios';
$.koshkilJS = $.koshkilJS || {};

$.koshkilJS.usuarios = {
    listingUrl : '/admin/ajax/sistema/usuarios',
    modules: {},
    sorters: {
        nameSorter: function (a, b) {
            var aText = a.elm.textContent;
            var bText = b.elm.textContent;
            if (aText == bText) return 0;
            return (aText>bText?1:-1);
        }
    },
    formatters: {
        nombreUsuario: function (cell) { 
            var rowData = cell.getRow().getData();
            var retVal = $('<span/>').html(rowData.nombre);
            if (rowData.id != 1) {
                var estado;
                var label;
                if (rowData.estado == '1') {
                    estado = t('js.users.active', {}, 'admin');
                    label='primary';
                } else {
                    estado = t('js.users.inactive', {}, 'admin');
                    label='danger';
                }
                $('<span/>', {
                    id: 'display_estado_' + rowData.id
                }).addClass('label label-' + label + ' pull-right').html(estado).appendTo(retVal);
            }
            return retVal;
        },
        actions: function (cell, formatterParams) {
            formatterParams = formatterParams || {};
            var rowData = cell.getRow().getData();
            var acl = $.koshkilJS.cloneObject($.koshkilJS.acl);
            acl.permissions = rowData.permissions;
            var buttonsWrapper = $('<div/>');
            if (rowData.id==1) {
                return buttonsWrapper;
            }
            var editActionUrl = null;
            if ($.koshkilJS.moduleConfig && $.koshkilJS.moduleConfig.Usuarios && $.koshkilJS.moduleConfig.Usuarios.url) {
                editActionUrl = $.koshkilJS.moduleConfig.Usuarios.url;
            }
            var btnDelete;
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','usuarios.delete')) { 
                btnDelete=$.koshkilJS.helpers.actionButton('eliminar',rowData.id,t('js.users.delete', {}, 'admin'), 'fa-trash',rowData.readonly=='1');
            } else if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','subusuarios.edit')) {
                btnDelete=$.koshkilJS.helpers.actionButton('eliminar',rowData.id,t('js.users.delete', {}, 'admin'), 'fa-trash');
            }
            btnDelete.attr('data-for-plugin', '2');
            var btnEdit;
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'usuarios')) {
                btnEdit=$.koshkilJS.helpers.button('/admin/sistema/usuarios/editar/' + rowData.id,t('js.users.edit', {}, 'admin'), 'fa-pencil', rowData.readonly=='1')
                    .appendTo(buttonsWrapper);
                btnEdit.attr('data-for-plugin', '1');
                btnDelete.appendTo(buttonsWrapper);

                var btnSubUsers=$.koshkilJS.helpers.button('/admin/sistema/subusuarios/listado/' + rowData.id, t('js.users.sub_users', {}, 'admin'), 'fa-users', rowData.readonly == '1' || !acl.hasRules(['subusuarios']))
                    .appendTo(buttonsWrapper);
                btnSubUsers.attr('data-for-plugin', '3');
            } else if ($.koshkilJS.acl.hasRoleOrRule('Superusuario', 'subusuarios.edit')) {
                btnEdit=$.koshkilJS.helpers.button((editActionUrl ? (editActionUrl + '/editar/') : '/admin/usuarios/editar/') + rowData.id,t('js.users.edit', {}, 'admin'), 'fa-pencil', rowData.readonly=='1')
                    .appendTo(buttonsWrapper);
                btnEdit.attr('data-for-plugin', '1');

                btnDelete.appendTo(buttonsWrapper);
            }
            if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','impersonar')) { 
                var btnImpersonate=$.koshkilJS.helpers.button('/admin/sistema/usuarios/personificar/' + rowData.id,t('js.users.impersonate', {}, 'admin'), 'fa-id-card')
                    .appendTo(buttonsWrapper);
                btnImpersonate.attr('data-for-plugin', '4');
            }
            for (var module in $.koshkilJS.usuarios.modules) {
                if (typeof $.koshkilJS.usuarios.modules[module]["formatters"] === 'object' && typeof $.koshkilJS.usuarios.modules[module]["formatters"]['actions'] === 'function') {
                    formatterParams.buttonsWrapper = buttonsWrapper;
                    formatterParams.buttonPlaceholder = '[data-for-plugin="' + module + '"]';
                    formatterParams.acl = acl;
                    formatterParams.readonly = rowData.readonly;
                    buttonsWrapper = $.koshkilJS.usuarios.modules[module]["formatters"].actions(cell, formatterParams);
                }
            }
            $(buttonsWrapper).sort(function (a, b) {
                var contentA = $(a).attr('data-for-plugin');
                var contentB = $(b).attr('data-for-plugin');
                if (contentA == contentB) return 0;
                return (contentA < contentB ? -1 : 1);
            });

            return buttonsWrapper;
        }
    },
    helpers: {
        populateTable: function (response) {
            $.koshkilJS.Profiler.profileCallable(function() {
                $('#listado-usuarios').kooTable('setData', response);
            }, 'Generar tabla de usuarios');
        },
    },
    listeners: {
        afterSetData: function () {
            $('input[data-flag]').unbind('change').on('change', function () {
                var checked = $(this).is(':checked');
                var usr_codigo = $(this).attr('data-usr-codigo');
                var flag = $(this).attr('data-flag');
                var value = checked ? '1' : '0';
                var postData = {
                    'action': 'setFlag',
                    'flag': flag,
                    'id': usr_codigo,
                    'value': value
                };
                $.koshkilJS.helpers.callAjax('/admin/ajax/sistema/usuarios', postData, function (data) { 
                    var mensaje = (value == '0' ? 'des' : '') + 'activado';
                    if (data.status == 'ok') {
                        toastr.success('Se ha ' + mensaje + ' el usuario');
                        var span = $('#display_estado_' + usr_codigo);
                        if (value == '0') {
                            $(span).removeClass('label-primary').addClass('label-danger').html('Inactivo');
                        } else {
                            $(span).addClass('label-primary').removeClass('label-danger').html('Activo');
                        }
                    } else {
                        toastr.error('Ha ocurrido un error al cambiar el indicador:<br/>'+data.message);
                    }
                });
            })
        },
    },

    init: function () {
        var columns = [];
        if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','usuarios')) {
            columns.push({ name: 'acciones', title:'', classes: 'col-lg-2 col-md-2 text-right', filterable: false, sortable: false, formatter: $.koshkilJS.usuarios.formatters.actions },);
        } else if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','subusuarios.edit')) {
            columns.push({ name: 'acciones', title:'', classes: 'col-lg-1 col-md-1 text-right', filterable: false, sortable: false, formatter: $.koshkilJS.usuarios.formatters.actions },);
        }
        columns.push({ name: 'usuario', title:'Usuario', classes: 'col-lg-1 col-md-1 text-left'});
        columns.push({ name: 'roles', title:'Roles', breakpoints:'all', filterable: false, sortable:false, classes: 'col-lg-12 col-md-12 text-left'});
        if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','subusuarios.edit')) {
            columns.push({ name: 'nombre', title:'Nombre', classes: 'col-lg-4 col-md-3 text-left', breakpoints: 'xs sm', sorter: $.koshkilJS.usuarios.sorters.nameSorter, formatter: $.koshkilJS.usuarios.formatters.nombreUsuario });
        } else if ($.koshkilJS.acl.hasRoleOrRule('Superusuario','usuarios.enabled')) {
            columns.push({ name: 'nombre', title:'Nombre', classes: 'col-lg-3 col-md-3 text-left', breakpoints: 'xs sm', sorter: $.koshkilJS.usuarios.sorters.nameSorter, formatter: $.koshkilJS.usuarios.formatters.nombreUsuario });
        }
        columns.push({ name: 'email', title:'Email', classes: 'col-lg-2 col-md-2 text-left', breakpoints: 'xs sm'});
        columns.push({ name: 'estado', title: 'Activo', classes: 'col-lg-1 col-md-1 text-left', filterable: false, sortable: false, formatter: $.koshkilJS.formatters.estado, formatterParams: {attrName:'usr-codigo',flagName:'estado',} });

        $('#listado-usuarios').kooTable();
        $('#listado-usuarios').kooTable('setColumns', columns);
        $('#listado-usuarios').kooTable('setEvents', {
            afterSetData: $.koshkilJS.usuarios.listeners.afterSetData
        });

        var usr_parent = $('table.kootable').attr('data-usr-parent');
        var ruleFilter = $('table.kootable').attr('data-rule-filter');
        var postData = {};
        postData.action = 'obtenerListado';
        if (usr_parent) {
            postData.parent = usr_parent;
            postData.subusuarios = 1;
            postData.readonly = 1;
        }
        if (ruleFilter) {
            postData.ruleFilter = ruleFilter;
        }
        for (var module in $.koshkilJS.usuarios.modules || {}) {
            if (typeof $.koshkilJS.usuarios.modules[module] === 'object' && typeof $.koshkilJS.usuarios.modules[module].init == 'function') {
                $.koshkilJS.usuarios.modules[module].init();
            }
        }
        $('#listado-usuarios').kooTable('loadData', {
            url: $.koshkilJS.usuarios.listingUrl,
            data: postData,
            callBack:$.koshkilJS.usuarios.helpers.populateTable
        });
    },

};

$.koshkilJS.subusuarios = $.koshkilJS.usuarios;