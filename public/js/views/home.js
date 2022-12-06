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
                        } else if(response.data.transitionCode) {
                            $('.contPopUp').addClass('active');
                            $('#img_incorrect').show();
                            $('#textCont').html('<h1 class="title">\n</h1>\n' +
                                '                    <p class="textBox"><b>Te informamos que este código\n' +
                                'es para manejo interno de la compañía.</b>\n' +
                                '                        por lo tanto no puede validarse\n' +
                                'por este medio. ¡Gracias!.</p>');
                        }else if(response.data.is_invalid_revalidation) {
                            $('.contPopUp').addClass('active');
                            $('#img_incorrect').show();
                            $('#textCont').html('<h1 class="title">Este certificado ya fue validado\n\n</h1>\n' +
                                '                    <p class="textBox"><b>El certificado ya ha sido validado anteriormente con otros datos</b>\n' +
                                '                        , comunícate con tu distribuidor.</p>');
                        }else {
                            $('.contPopUp').addClass('active');
                            $('#img_incorrect').show();
                            $('#textCont').html('<h1 class="title">Certificado inválido\n</h1>\n' +
                                '                    <p class="textBox"><b>No encontramos el código que has ingresado en nuestra base de datos.</b>\n' +
                                '                        Por favor, verifica el número o comunícate con tu asesor de confianza.</p>');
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
                            $('#usr_name_r').html('Hola, '+response.data.person.name+' '+response.data.person.lastname+'.');
                            $('#str_name_r').html('EMPRESA: '+response.data.store.store);
                            $('#nit_r').html('NIT: '+response.data.store.nit);
                            $('#person_id').attr('value',response.data.person.id);
                            formLogin.classList.add('inactive');
                            formRegister.classList.remove('active')
                            formRegister.classList.toggle('inactive');
                            formCode.classList.add('active');
                            body.classList.remove('activeRegister');
                        } else {
                            $($obj).button('reset');
                            // $.errorAlert(response.data.msg, true);
                            //Aquí fraddy
                            const alertCredentialsElement = document.querySelector('.alertCredentialsElement');
                            alertCredentialsElement.classList.add('active');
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
    registerStore:function ($obj){
        window.form = $($obj.form);
        window.objValidator = window.form.validate();
        if (window.form.valid()) {
            $($obj).button('loading');
            let url = baseUrl + 'home/registerStore';
            let data = form.serialize();
            axios.post(url, data)
                .then((response) => {
                    if (response.data) {
                        if (!response.data.error) {
                            $($obj).button('reset');
                            $('#usr_name_r').html('Hola, '+response.data.person.name+' '+response.data.person.lastname+'.');
                            $('#str_name_r').html('EMPRESA: '+response.data.store.store);
                            $('#nit_r').html('NIT: '+response.data.store.nit);
                            $('#person_id').attr('value',response.data.person.id);
                            formLogin.classList.add('inactive');
                            formRegister.classList.remove('active')
                            formRegister.classList.toggle('inactive');
                            formCode.classList.add('active');
                            body.classList.remove('activeRegister');
                        } else {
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
    validateCodeStore:function ($obj){
        window.form = $($obj.form);
        window.objValidator = window.form.validate();
        if (window.form.valid()) {
            $($obj).button('loading');
            let url = baseUrl + 'home/validateCodeStore/'+$('#person_id').val();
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

                        }else {
                            $('.contPopUp').addClass('active');
                            $('#img_incorrect').show();
                            $('#textCont').html('<h1 class="title">Certificado inválido\n</h1>\n' +
                                '                    <p class="textBox"><b>No encontramos el código que has ingresado en nuestra base de datos.</b>\n' +
                                '                        Por favor, verifica el número o comunícate con tu asesor de confianza.</p>');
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
    recoverPassword:function ($obj){
        window.form = $($obj.form);
        window.objValidator = window.form.validate();
        if (window.form.valid()) {
            $($obj).button('loading');
            let data = form.serialize();
            axios.post(window.baseUrl+'home/recoverPassword', data)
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
    }
}
let apiUrl=window.baseUrl+'filterCitiesByDepartment/parent_id';
let cascade_external_Loading = new window.Select2Cascade($('#colombian_department_id_E'), $('#colombian_city_id_E'), apiUrl, null);
let cascade_stores_Loading = new window.Select2Cascade($('#colombian_department_id_R'), $('#colombian_city_id_R'), apiUrl, null);

