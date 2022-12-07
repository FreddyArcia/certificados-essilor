(function ($) {
    $('#certificatesTable').DataTable({
        bSort: false,
        processing: true,
        serverSide: true,
        ajax: baseUrl + 'dashboard/certificates/getCerts',
        columns: [
            {data: 'code', "searchable": true},
            {
                data: 'essilor_product', searchable: false, render: function (data, type, row, meta) {
                    return data.product;
                }
            },
            {
                data: 'created_at', searchable: false, render: function (data, type, row, meta) {
                    let date = moment(data);
                    date = date.tz('America/Bogota');
                    return date.format('DD/MM/YYYY h:mm a');
                }
            },
            {
                data: 'status', searchable: false, render: function (data, type, row, meta) {
                    return data === 1 ? 'Activo' : 'Inactivo';
                }
            },
            {
                data: 'validated_codes', searchable: false, render: function (data, type, row, meta) {
                    if (data.length > 0) {
                        let vecesText = data.length === 1 ? 'vez' : 'veces'
                        return '<span onclick="certificates.getValidators(this,' + data[0].code_id + ')" style="cursor: pointer" data-loading-text="<span class=\'spinner-grow spinner-grow-sm\'\n' +
                            '                                    role=\'status\' aria-hidden=\'true\'></span> Obteniendo..." class="badge rounded-pill bg-success">Validado ' + data.length + ' ' + vecesText + '</span>';
                    } else {
                        return '<span class="badge rounded-pill bg-light text-dark">No Validado</span>';
                    }
                }
            },
            {
                "data": "id",
                "render": function (data, type, row, meta) {
                    if (type === 'display') {
                        data = '<td><a data-loading-text="<span class=\'spinner-grow spinner-grow-sm\' role=\'status\' aria-hidden=\'true\'></span>" onclick="certificates.deleteCert(this,' + data + ')" ><i class="fas fa-trash-alt"></i></a>' +
                            ' - <a href="' + baseUrl + 'dashboard/certificates/edit/' + data + '" data-loading-text="<span class=\'spinner-grow spinner-grow-sm\' role=\'status\' aria-hidden=\'true\'></span>"><i class="fas fa-edit"></i></a></td>';
                    }
                    return data;
                }
            }
        ]
    });
    let $fileUpload = $('#resumable-browse'),
        $fileUploadDrop = $('#resumable-drop'),
        $uploadList = $("#file-upload-list"),
        $hasfile = false,
        $uploadbuton = $('#upload_btn'),
        $initDataInsertBtn = $('#init_data_insert');

    if ($fileUpload.length > 0 && $fileUploadDrop.length > 0) {
        var resumable = new Resumable({
            // Use chunk size that is smaller than your maximum limit due a resumable issue
            // https://github.com/23/resumable.js/issues/51
            chunkSize: 1 * 1024 * 1024, // 1MB
            simultaneousUploads: 3,
            testChunks: false,
            throttleProgressCallbacks: 1,
            // Get the url from data-url tag
            target: $fileUpload.data('url'),
            // Append token to the request - required for web routes
            query: {_token: $('input[name=_token]').val()},
            fileType: ['csv'],
        });

        // Resumable.js isn't supported, fall back on a different method
        if (!resumable.support) {
            $('#resumable-error').show();
        } else {
            // Show a place for dropping/selecting files
            $fileUploadDrop.show();
            resumable.assignDrop($fileUpload[0]);
            resumable.assignBrowse($fileUploadDrop[0]);

            // Handle file add event
            resumable.on('fileAdded', function (file) {
                $hasfile = true;
                $fileUpload.siblings('label').html(file.fileName);

                resumable.upload();
                $uploadList.show();
                $uploadList.append('<div class="progress mb-4">\n' +
                    '                                        <div id="progressBarCalc" class="progress-bar" role="progressbar" style="width: 0%"\n' +
                    '                                            aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>\n' +
                    '                                    </div>');
            });
            resumable.on('fileSuccess', function (file, message) {
                // Reflect that the file upload has completed
                $hasfile = false;
                $($uploadbuton).button('reset');
                $initDataInsertBtn.removeAttr('disabled');
                $('#resumable-success').html('Archivo cargado, ya puede iniciar el proceso de volcado!')
                    .show();
            });
            $initDataInsertBtn.on('click', function () {
                window.form = $(this.form);
                window.objValidator = window.form.validate();
                if (window.form.valid()) {
                    $(this).button('loading');
                    let url = baseUrl + 'dashboard/certificates/dataDump';
                    let data = form.serialize();
                    axios.post(url, data)
                        .then((response) => {
                            if (response.data) {
                                if (!response.data.error) {
                                    $.customConfirmNoCancel('Confirmación!', response.data.msg, function () {
                                        $(this).button('reset');
                                        window.location.href = response.data.redirect;
                                    }, true, 'ok', true);
                                } else {
                                    $(this).button('reset');
                                    $.errorAlert(response.data.msg, true);
                                }
                            }
                        })
                        .catch(error => {
                            $(this).button('reset');
                            $.errorAlert('Error del servidor, por favor contacte al administrador del sistema', true);
                            console.log(error.response)
                        });
                }
            });
            resumable.on('fileError', function (file, message) {
                // Reflect that the file upload has resulted in error
                $hasfile = false;
                $('#resumable-error').html('El archivo no pudo ser cargado: ' + message + '')
                    .show();
            });
            resumable.on('fileProgress', function (file) {
                // Handle progress for both the file and the overall upload
                $('#progressBarCalc').attr('aria-valuenow', Math.floor(file.progress() * 100))
                    .css({width: Math.floor(resumable.progress() * 100) + '%'});
            });
        }

    }

})(jQuery)
let certificates = {
    consulting: false,
    submit: function ($obj) {
        window.form = $($obj.form);
        window.objValidator = window.form.validate();
        if (window.form.valid()) {
            $($obj).button('loading');
            let url = baseUrl + this.getUrl();
            let data = form.serialize();
            axios.post(url, data)
                .then((response) => {
                    if (response.data) {
                        if (!response.data.error) {
                            $.customConfirmNoCancel('Confirmación!', response.data.msg, function () {
                                $($obj).button('reset');
                                window.location.href = response.data.redirect;
                            }, true, 'ok', true);
                        } else {
                            $($obj).button('reset');
                            $.errorAlert(response.data.msg, true);
                        }
                    }
                })
                .catch(error => {
                    $($obj).button('reset');
                    $.errorAlert('Error del servidor, por favor contacte al administrador del sistema', true);
                    console.log(error.response)
                });
        }
    },
    deleteCert: function ($obj, $id) {
        $($obj).button('loading');
        let url = baseUrl + 'dashboard/certificates/destroy/' + $id;
        $.customConfirm('Confirmación!', '¿Realmente desea borrar este registro?', function () {
            axios.get(url)
                .then((response) => {
                    if (response.data) {
                        if (!response.data.error) {
                            $.customConfirmNoCancel('Confirmación!', response.data.msg, function () {
                                $($obj).button('reset');
                                window.location.href = response.data.redirect;
                            }, true, 'ok', true);
                        } else {
                            $($obj).button('reset');
                            $.errorAlert(response.data.msg, true);
                        }
                    }
                })
                .catch(error => {
                    $($obj).button('reset');
                    $.errorAlert('Error del servidor, por favor contacte al administrador del sistema', true);
                    console.log(error.response)
                });
        }, true, 'alert', true, function () {
            $($obj).button('reset');
        });
    },
    deleteValidation:function ($obj, $id){
        $($obj).button('loading');
        let url = baseUrl + `dashboard/certificates/destroyValidation/${$id}`;
        $.customConfirm('Confirmación!', '¿Realmente desea borrar este registro?', function () {
            axios.get(url)
                .then((response) => {
                    if (response.data) {
                        if (!response.data.error) {
                            $.customConfirmNoCancel('Confirmación!', response.data.msg, function () {
                                $($obj).button('reset');
                                window.location.href = response.data.redirect;
                            }, true, 'ok', true);
                        } else {
                            $($obj).button('reset');
                            $.errorAlert(response.data.msg, true);
                        }
                    }
                })
                .catch(error => {
                    $($obj).button('reset');
                    $.errorAlert('Error del servidor, por favor contacte al administrador del sistema', true);
                    console.log(error.response)
                });
        }, true, 'alert', true, function () {
            $($obj).button('reset');
        });
    },
    getValidators: function ($obj, $data) {
        if (!this.consulting) {
            $($obj).button('loading');
            this.consulting = true;
            let url = window.baseUrl + 'dashboard/certificates/validations/' + $data;
            let table=null;
            axios.get(url)
                .then((response) => {
                    if (response.data) {
                        if (!response.data.error) {
                            let html = '';
                            $('#validations_tbody').html('');
                            $.each(response.data.validations, function (index, item) {
                                html += '<tr>';
                                html += '<td>' + (item.is_store === 1 ? 'Optica' : 'Usuario Externo') + '</td>'
                                html += '<td>' + item.person.name + ' ' + item.person.lastname + '</td>'
                                html += '<td>' + item.person.email+'</td>'
                                html += '<td>' + (item.is_store === 1 ? item.person.store.store : 'N/A') + '</td>'
                                let date = moment(item.created_at);
                                date = date.tz('America/Bogota');
                                html += '<td>' + date.format('DD/MM/YYYY h:mm a')  + '</td>'
                                html += `<td><a data-loading-text="<span class='spinner-grow spinner-grow-sm' role='status' aria-hidden='true'></span>" onclick="certificates.deleteValidation(this,${item.id})"><i class="fas fa-trash-alt"></i></a></td>`
                                html += '</tr>';
                            });

                            $('#validations_tbody').html(html);
                            $('#validationsModel').modal('show');
                            table=$('#validationstable').DataTable();
                            $('#validationsModel').on('hidden.bs.modal', function (event) {
                                certificates.consulting = false;
                                table.destroy();
                                $($obj).button('reset');
                            })
                        } else {
                            $($obj).button('reset');
                            $.errorAlert(response.data.msg, true);
                        }
                    }
                })
                .catch(error => {
                    $($obj).button('reset');
                    $.errorAlert('Error del servidor, por favor contacte al administrador del sistema', true);
                    console.log(error.response)
                });

        }
    },
    getUrl: function () {
        let id = document.getElementById('id').value;
        if (id === '0')
            return 'dashboard/certificates/store';
        else
            return 'dashboard/certificates/update/' + id;
    }
}
