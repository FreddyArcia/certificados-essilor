@extends('layouts/_main')

@section('description')

@endsection

@section('keywords')

@endsection

@section('headers')

@endsection

@section('content')
    <section class="sectionFullScreen" style="overflow: auto;">
        <span class="contIconGoBack actionGoBack"><span class="iconClose"></span><span class="iconBack"></span></span>
        <div class="sectionLeft">{{--Lado B--}}
            <div class="content W100">
                <div class="contImg">
                    <div class="imgBackground">
                        <img src="{{asset('img/home/img002DT.jpg')}}" alt="">
                    </div>
                    <div class="filterMask"></div>
                    <div class="contentImg">
                        <h1>Soy <br> consumidor</h1>
                    </div>
                </div>
                <div class="contForm">
                    <form novalidate>
                        <h2><b>Ingresa tus datos</b> <br>para verificar tu certificado</h2>
                        <div class="contCampo W50">
                            <label for="name">Nombre</label>
                            <span class="icon">
                                <img src="{{asset(url('img/home/iconName.svg'))}}" alt="Icon Nombre">
                            </span>
                            <input name="name" id="name" type="text" class="campo"
                                   data-rule-required="true" data-msg-required="El campo nombre es requerido">
                        </div>
                        <div class="contCampo W50">
                            <label for="lastname">Apellidos</label>
                            <span class="icon">
                                <img src="{{asset(url('img/home/iconName2.svg'))}}" alt="Icon Apellido">
                            </span>
                            <input name="lastname" id="lastname" type="text" class="campo"
                                   data-rule-required="true" data-msg-required="El campo Apellido es requerido">
                        </div>
                        <div class="contCampo W50">
                            <label for="colombian_department_id_E">Departamento</label>
                            <span class="icon">
                                <img src="{{asset(url('img/home/iconCity.svg'))}}" alt="Ciudad">
                            </span>
                            <select name="colombian_department_id" id="colombian_department_id_E" class="campo"
                                    data-rule-required="true" data-msg-required="El campo Departamento es requerido">
                                <option value=""></option>
                                @foreach($departments as $department)
                                    <option value="{{$department->id}}">{{$department->department}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="contCampo W50">
                            <label for="colombian_city_id_E">Ciudad</label>
                            <span class="icon">
                                <img src="{{asset(url('img/home/iconCity.svg'))}}" alt="Ciudad">
                            </span>
                            <select name="colombian_city_id" id="colombian_city_id_E" class="campo"
                                    data-rule-required="true" data-msg-required="El campo Ciudad es requerido">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="contCampo W100">
                            <label for="email">E-mail</label>
                            <span class="icon">
                                <img src="{{asset(url('img/home/iconMail.svg'))}}" alt="Icon mail">
                            </span>
                            <input name="email" id="email" type="email" class="campo"
                                   data-rule-required="true" data-msg-required="El campo email es requerido"
                                   data-rule-email="true" data-msg-email="El campo email es requerido">
                        </div>
                        <div class="contCampo W100" style="    vertical-align: bottom;">
                            <input name="terms_accepted" id="terms_accepted" type="checkbox" class="campo"
                                   data-rule-required="true"
                                   style="height: 0; width: 0; position: absolute; z-index: -99; visibility: hidden;opacity: 0"/>
                            <label for="terms_accepted"><span class="checkbox"></span>He leído, acepto y autorizo el uso y tratamiento de mis datos personales de conformidad con la Política de Tratamiento de Datos
                                <a href="https://essilor.com.co/wp-content/uploads/2021/08/Politica-tratamiento-de-datos-Essilor-Col-Agosto-2021-fdo.pdf" target="_blank"> del Grupo Essilor.</a></label>
                        </div>
                        <div class="contCampo W100">
                            <div class="space"></div>
                        </div>
                        <div class="contCampo W50" style="vertical-align: middle">
                            <input name="code" id="code" type="text" class="campo codigo"
                                   data-rule-required="true" data-msg-required="El campo código es requerido"
                                   placeholder="CÓDIGO">
                        </div>
                        <div class="contCampo W50" style="vertical-align: middle">
                            <button onclick="home.submitClientForm(this);" type="button" class="btnGeneral"
                                    data-loading-text="<i style='font-size:inherit' class='fas fa-spinner fa-pulse'></i> VALIDANDO...">
                                VALIDAR
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="sectionRight"> {{--Lado A--}}
            <div class="content W100">
                <div class="contForm">
                    <form novalidate class="recuperaPass">
                        <h2><b>Recuperar</b> <br>mi contraseña</h2>
                        <div class="contCampo W60" style="display: block;margin: auto;">
                            <label for="mail">Correo</label>
                            <span class="icon">
                                <img src="{{asset(url('img/home/iconId.svg'))}}" alt="Icon Apellido">
                            </span>
                            <input name="email" id="email" type="text" class="campo"
                                   data-rule-required="true" data-msg-required="El campo email es requerido">

                        </div>

                        <div class="contCampo W50" style="display: block; margin: 1vw auto 1vw">
                            <button onclick="home.recoverPassword(this);" type="button"
                                    class="btnGeneral irFormCode"
                                    data-loading-text="<i style='font-size:inherit' class='fas fa-spinner fa-pulse'></i> Validando...">
                                Validar
                            </button>
                        </div>

                        <div class="contCampo W100">
                            <label style="text-align: center;">¿Aún no estás registrado? <a
                                    class="linkGeneral registerNow">Haz clic aquí </a></label>
                        </div>
                    </form>
                    <form novalidate class="login">
                        <h2><b>Inicia sesión</b> <br>para verificar</h2>
                        <div class="contCampo W60" style="display: block;margin: auto;">
                            <label for="nit">NIT</label>
                            <span class="icon">
                                <img src="{{asset(url('img/home/iconName.svg'))}}" alt="Icon Nombre">
                            </span>
                            <input name="nit" id="nit" type="text" class="campo"
                                   data-rule-required="true" data-msg-required="El campo nombre es requerido">
                        </div>
                        <div class="contCampo W60" style="display: block;margin: auto;">
                            <label for="mail">Correo</label>
                            <span class="icon">
                                <img src="{{asset(url('img/home/iconId.svg'))}}" alt="Icon Apellido">
                            </span>
                            <input name="email" id="email" type="text" class="campo"
                                   data-rule-required="true" data-msg-required="El campo email es requerido">

                        </div>
                        <div class="contCampo W60" style="display: block;margin: auto;">
                            <label for="password">Contraseña</label>
                            <span class="icon">
                                <img src="{{asset(url('img/home/iconId.svg'))}}" alt="Icon Apellido">
                            </span>
                            <input name="password" id="password" type="password" class="campo passwordChangeEye"
                                   data-rule-required="true" data-msg-required="El campo password es requerido">
                            <span class="passwordEye">
                                <img class="active" src="{{asset('img/home/eye01.png')}}" alt="">
                                <img class="inactive" src="{{asset('img/home/eye02.png')}}" alt="">
                            </span>
                        </div>

                        <div class="contCampo W50" style="display: block; margin: 1vw auto 1vw">
                            <button onclick="home.validateCredentialsStore(this);" type="button"
                                    class="btnGeneral irFormCode"
                                    data-loading-text="<i style='font-size:inherit' class='fas fa-spinner fa-pulse'></i> INGRESANDO...">
                                INGRESAR
                            </button>
                        </div>

                        <div class="contCampo W100">
                            <label style="text-align: center;">¿Aún no estás registrado? <a
                                    class="linkGeneral registerNow">Haz clic aquí </a></label>
                        </div>
                        <div class="contCampo W100">
                            <label style="text-align: center;">¿Olvidó su contraseña? <a
                                    class="linkGeneral irRecuperaPass">Haz clic aquí </a></label>
                        </div>
                        <div class="alertCredentialsElement">
                            <div class="img">
                                <img src="{{asset('img/home/stop-alert.png')}}" alt="">
                            </div>
                            <div class="contText">
                                <p>
                                    <b>Algo salió mal.</b><br />
                                        Valida que los datos ingresados sean correctos.
                                </p>
                            </div>
                        </div>
                    </form>

                    <form action="" class="register">
                        <h2>Regístrate para <br><b>verificar tu código</b></h2>
                        <div class="contWizard">
                            <div class="wizard">
                                <div class="contItem">
                                    <div class="item">
                                        <div class="contCampo W60" style="display: block;margin: auto;">>
                                            <label for="nit">NIT (Este de será tu usuraio)</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconOptica.svg'))}}" alt="Icon NIT">
                                            </span>
                                            <input name="nit" id="nit" type="text" class="campo"
                                                   data-rule-required="true" data-msg-required="El campo NIT es requerido" placeholder="NIT sin digito de verificación ">
                                        </div>

                                        <div class="contCampo W60" style="display: block;margin: auto;">>
                                            <label for="store">Óptica</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconOptica.svg'))}}" alt="Icon Óptica">
                                            </span>
                                            <input name="store" id="store" type="text" class="campo"
                                                   data-rule-required="true" data-msg-required="El campo óptica es requerido">
                                        </div>

                                        <div class="contCampo W60" style="display: block;margin: auto;">>
                                            <label for="password_r">Contraseña</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconId.svg'))}}" alt="Icon Contraseña">
                                            </span>
                                            <input name="password" id="password_r" type="password" class="campo passwordChangeEye"
                                                   data-rule-required="true" data-msg-required="El campo contraseña es requerido">
                                            <span class="passwordEye">
                                                <img class="active" src="{{asset('img/home/eye01.png')}}" alt="">
                                                <img class="inactive" src="{{asset('img/home/eye02.png')}}" alt="">
                                            </span>
                                        </div>
                                        <div class="contCampo W60" style="display: block;margin: auto;">>
                                            <label for="password_ver">Verificación Contraseña</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconId.svg'))}}" alt="Icon Contraseña">
                                            </span>
                                            <input name="password_ver" id="password_ver" type="password" class="campo passwordChangeEye"
                                                   data-rule-required="true" data-msg-required="El campo de verificación es requerido"
                                                   data-rule-equalTo="#password_r"
                                                   data-msg-equalTo="la contraseña debe coincidir">
                                            <span class="passwordEye">
                                                <img class="active" src="{{asset('img/home/eye01.png')}}" alt="">
                                                <img class="inactive" src="{{asset('img/home/eye02.png')}}" alt="">
                                            </span>
                                        </div>
                                    </div>

                                    <div class="item internalSteps inactive">
                                        <div class="contCampo W50">
                                            <label for="name">Nombre</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconName.svg'))}}" alt="Icon Nombre">
                                            </span>
                                            <input name="name" id="name" type="text" class="campo"
                                                   data-rule-required="true" data-msg-required="El campo nombre es requerido">
                                        </div>
                                        <div class="contCampo W50">
                                            <label for="lastname">Apellido</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconName2.svg'))}}" alt="Icon Apellido">
                                            </span>
                                            <input name="lastname" id="lastname" type="text" class="campo"
                                                   data-rule-required="true" data-msg-required="El campo apellido es requerido">
                                        </div>

                                        <div class="contCampo W50">
                                            <label for="phone">Teléfono Fijo</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconPhone.svg'))}}" alt="Icon Teléfono">
                                            </span>
                                            <input name="phone" id="phone" type="number" class="campo"
                                                   data-rule-required="true" data-msg-required="El campo teléfono fijo es requerido">
                                        </div>

                                        <div class="contCampo W50">
                                            <label for="phone_cel">Teléfono Celular</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconPhone.svg'))}}" alt="Icon Teléfono">
                                            </span>
                                            <input name="cellphone" id="cellphone" type="number" class="campo"
                                                   data-rule-required="true" data-msg-required="El campo teléfono celular es requerido">
                                        </div>
                                        <div class="contCampo W50">
                                            <label for="email_r">E-mail</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconMail.svg'))}}" alt="Icon E-mail">
                                            </span>
                                            <input name="email" id="email_r" type="text" class="campo"
                                                   data-rule-required="true" data-msg-required="El campo e-mail es requerido">
                                        </div>

                                        <div class="contCampo W50">
                                            <label for="conf_email">Confirmar E-mail</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconMail.svg'))}}" alt="Icon E-mail">
                                            </span>
                                            <input name="conf_email" id="conf_email" type="text" class="campo"
                                                   data-rule-required="true" data-rule-equalTo="#email_r" data-msg-required="El campo de confirmar e-mail es requerido">
                                        </div>
                                        <div class="contCampo W50">
                                            <label for="colombian_department_id_R">Departamento</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconCity.svg'))}}" alt="Ciudad">
                                            </span>
                                            <select name="colombian_department_id" id="colombian_department_id_R" class="campo"
                                                    data-rule-required="true" data-msg-required="El campo Ciudad es requerido">
                                                <option value=""></option>
                                                @foreach($departments as $department)
                                                    <option value="{{$department->id}}">{{$department->department}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="contCampo W50">
                                            <label for="colombian_city_id_R">Ciudad</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconCity.svg'))}}" alt="Ciudad">
                                            </span>
                                            <select name="colombian_city_id" id="colombian_city_id_R" class="campo"
                                                    data-rule-required="true" data-msg-required="El campo Ciudad es requerido">
                                                <option value=""></option>
                                                <option value="Bogota">Bogotá</option>
                                            </select>
                                        </div>
                                        <div class="contCampo W100">
                                            <label for="address">Dirección</label>
                                            <span class="icon">
                                                <img src="{{asset(url('img/home/iconCity.svg'))}}" alt="Icon Direccion2">
                                            </span>
                                            <input name="address" id="address" type="text" class="campo"
                                                   data-rule-required="true" data-msg-required="El campo direccion2 es requerido">
                                        </div>

                                        <div class="contCampo W100" style="    vertical-align: bottom;">
                                            <input name="terms_accepted" id="terms_accepted_r" type="checkbox" class="campo"
                                                   data-rule-required="true"
                                                   style="height: 0; width: 0; position: absolute; z-index: -99; visibility: hidden;opacity: 0"/>
                                            <label for="terms_accepted_r"><span class="checkbox"></span>He leído, acepto y autorizo el uso y tratamiento de mis datos personales de conformidad con la
                                                <a href="https://essilor.com.co/wp-content/uploads/2021/08/Politica-tratamiento-de-datos-Essilor-Col-Agosto-2021-fdo.pdf" target="_blank">Política de Tratamiento de Datos del Grupo Essilor.</a>  </label>
                                        </div>
                                        <div class="contCampo W50">
                                            <button onclick="home.registerStore(this);" type="button" class="btnGeneral irFormCode"
                                                    data-loading-text="<i style='font-size:inherit' class='fas fa-spinner fa-pulse'></i> VALIDANDO...">
                                                REGISTRARME
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="contControls">
                                    <div class="left"><span class="icon"></span></div>
                                    <div class="dots"></div>
                                    <button class="right" type="button"> <span class="text icon"></span> </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <form action="" class="code">
                        <input type="hidden" name="person_id" id="person_id" value="0">
                        <h3>
                            <span id="usr_name_r" style="font-size: 1.5em; color:var(--colorTema1);"></span> Tus
                            datos son:
                            <span id="str_name_r" style="font-size: 1em;"></span>
                            <span id="nit_r" style="font-size: 1em;"></span>
                        </h3>
                        <h4>
                            <span style="text-transform: uppercase">Ya puedes proceder a la validación</span>
                            Ingresa el número de certificado aquí:
                        </h4>
                        <div class="contCampo W50" style="display: block; margin: auto;">
                            <input name="code" id="codigo4" type="text" class="campo codigo"
                                   data-rule-required="true" data-msg-required="El campo código es requerido"
                                   placeholder="CÓDIGO">
                        </div>
                        <div class="contCampo W50" style="display: block; margin: auto;">
                            <button onclick="home.validateCodeStore(this);" type="button" class="btnGeneral"
                                    data-loading-text="<i style='font-size:inherit' class='fas fa-spinner fa-pulse'></i> VALIDANDO...">
                                VALIDAR
                            </button>
                        </div>
                    </form>
                </div>
                <div class="contImg">
                    <div class="imgBackground">
                        <img src="{{asset('img/home/img001DT.jpg')}}" alt="">
                    </div>
                    <div class="filterMask"></div>
                    <div class="contentImg">
                        <h1>Soy <br> especialista</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="contPopUp">
        <div class="popUp">
            <div class="contIcon">
                <img id="img_correct" src="{{asset('img/home/check_icon.png')}}" alt="" style="display: none">
                <img id="img_incorrect" src="{{asset('img/home/x_icon.png')}}" alt="" style="display: none">
            </div>
            <div class="contText">
                <div id="textCont">

                </div>
                <a href="{{route('home')}}" class="btnGeneral">
                    ir al inicio
                </a>
            </div>
        </div>
        <div class="contLogoPopUp">
            <img src="{{asset('img/home/logoPopUp.png')}}" alt="">
        </div>
    </section>
@endsection

@section('scripts')
    <script type="text/javascript" src="{{asset('js/views/home.js')}}"></script>
@endsection

