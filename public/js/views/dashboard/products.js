let products = {
    submit:function ($obj){
        window.form=$($obj.form);
        window.objValidator=window.form.validate();
        if(window.form.valid()){
            $($obj).button('loading');
            let url = baseUrl + this.getUrl();
            let data = form.serialize();
            axios.post(url, data)
                .then((response) => {
                    if (response.data) {
                        if (!response.data.error) {
                            $.customConfirmNoCancel('Confirmación!', response.data.msg, function () {
                                $($obj).button('reset');
                                window.location.href=response.data.redirect;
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
    deleteProd:function ($obj,$id){
        $($obj).button('loading');
        let url = baseUrl +'dashboard/products/destroy/'+$id;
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
    getUrl:function (){
        let id = document.getElementById('id').value;
        if(id==='0')
            return 'dashboard/products/store';
        else
            return 'dashboard/products/update/'+id;
    }
}
