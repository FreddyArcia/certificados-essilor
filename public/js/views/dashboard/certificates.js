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
                data: 'status', searchable: false,render:function (data,type,row,meta){
                    return data===1?'Activo':'Inactivo';
                }
            },
            {
                data: 'validated_codes', searchable: false, render:function (data,type,row,meta){
                    if(data.length>0){
                        return '<span class="badge rounded-pill bg-success">Validado</span>';
                    }else{
                        return '<span class="badge rounded-pill bg-light text-dark">No Validado</span>';
                    }
                }
            },
            {
                "data": "id",
                "render": function (data, type, row, meta) {
                    if (type === 'display') {
                        data = '<td><a data-loading-text="<span class=\'spinner-grow spinner-grow-sm\' role=\'status\' aria-hidden=\'true\'></span>" onclick="certificates.deleteCert(this,'+data+')" ><i class="fas fa-trash-alt"></i></a>' +
                            ' - <a href="'+baseUrl+'dashboard/certificates/edit/'+data+'" data-loading-text="<span class=\'spinner-grow spinner-grow-sm\' role=\'status\' aria-hidden=\'true\'></span>"><i class="fas fa-edit"></i></a></td>';
                    }
                    return data;
                }
            }
        ]
    });
})(jQuery)
const certificates = {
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
    deleteCert:function ($obj,$id){
        $($obj).button('loading');
        let url = baseUrl +'dashboard/certificates/destroy/'+$id;
        $.customConfirm('Confirmación!', '¿Realmente desea borrar este registro?', function () {
            axios.get(url)
                .then((response) => {
                    if (response.data) {
                        if (!response.data.error) {
                            $.customConfirmNoCancel('Confirmación!', response.data.msg, function () {
                                $($obj).button('reset');
                                window.location.href = response.data.redirect;
                            }, true, 'ok',true);
                        } else {
                            $($obj).button('reset');
                            $.errorAlert(response.data.msg,true);
                        }
                    }
                })
                .catch(error => {
                    $($obj).button('reset');
                    $.errorAlert('Error del servidor, por favor contacte al administrador del sistema',true);
                    console.log(error.response)
                });
        }, true, 'alert',true,function (){
            $($obj).button('reset');
        });
    },
    getUrl: function () {
        let id = document.getElementById('id').value;
        if (id === '0')
            return 'dashboard/certificates/store';
        else
            return 'dashboard/certificates/update/' + id;
    }
}
