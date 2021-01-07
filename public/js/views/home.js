let home = {
    submitClientForm: function ($obj) {
        window.form = $($obj.form);
        window.objValidator = window.form.validate();
        if (window.form.valid()) {
            $($obj).button('loading');
            let url = baseUrl + 'home/validateCodeClient';
            let data = form.serialize();
            axios.post(url, data)
                .then((response) => {
                    if (response.data) {
                        if (!response.data.error) {
                            $('.contPopUp').addClass('active');
                            $('#img_correct').show();
                            $('#textCont').html('<h1 class="title">Certificado verificado\n' +
                                '                        correctamente</h1>\n' +
                                '                    <p class="textBox"><b>El código de tu certificado\n' +
                                '                            es original y auténtico.</b>\n' +
                                '                        Tienes en tus manos un producto\n' +
                                '                        de la mejor calidad con la tecnología\n' +
                                '                        que solo Essilor te puede dar.</p>\n' +
                                '                    <h2 class="subtitle">¡Gracias por elegir los mejores\n' +
                                '                        lentes para cuidar\n' +
                                '                        la visión de tus pacientes!</h2>');
                        } else {
                            $('.contPopUp').addClass('active');
                            $('#img_incorrect').show();
                            $('#textCont').html('<h1 class="title">Certificado verificado\n' +
                                '                        correctamente</h1>\n' +
                                '                    <p class="textBox"><b>El código de tu certificado\n' +
                                '                            es original y auténtico.</b>\n' +
                                '                        Tienes en tus manos un producto\n' +
                                '                        de la mejor calidad con la tecnología\n' +
                                '                        que solo Essilor te puede dar.</p>\n' +
                                '                    <h2 class="subtitle">¡Gracias por elegir los mejores\n' +
                                '                        lentes para cuidar\n' +
                                '                        la visión de tus pacientes!</h2>');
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
    validateCredentialsStore:function ($obj){
        window.form=$($obj.form);
        window.objValidator=form.validate();
        if(form.valid()){
            $($obj).button('loading');
            let url = baseUrl + 'home/validateCredentialsStore';
            let data = form.serialize();
            axios.post(url, data)
                .then((response) => {
                    if (response.data) {
                        if (!response.data.error) {
                            $.customConfirmNoCancel('Confirmación!', response.data.msg, function () {
                                $($obj).button('reset');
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
    }
}
