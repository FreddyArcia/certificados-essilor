@extends('layouts/_main')

@section('description')

@endsection

@section('keywords')

@endsection

@section('headers')

@endsection

@section('content')
<section class="sectionFullScreen">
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
                <form action="">
                    <h2><b>Ingresa tus datos</b> <br>para verificar tu certificado</h2>
                    <div class="contCampo W50">
                        <label for="name3">Nombre</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconName.svg'))}}" alt="Icon Nombre">
                            </span>
                        <input name="name3" id="name3" type="text" class="campo"
                               data-rule-required="true" data-msg-required="El campo nombre es requerido">
                    </div>
                    <div class="contCampo W50">
                        <label for="last_name4">Apellidos</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconName2.svg'))}}" alt="Icon Apellido">
                            </span>
                        <input name="last_name4" id="last_name4" type="text" class="campo"
                               data-rule-required="true" data-msg-required="El campo Apellido es requerido">
                    </div>
                    <div class="contCampo W50">
                        <label for="diudad3">Ciudad</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconCity.svg'))}}" alt="Ciudad">
                            </span>
                        <input name="diudad3" id="diudad3" type="text" class="campo"
                               data-rule-required="true" data-msg-required="El campo documento es requerido">
                    </div>
                    <div class="contCampo W50">
                        <label for="email4">E-mail</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconMail.svg'))}}" alt="Icon mail">
                            </span>
                        <input name="email4" id="email4" type="email" class="campo"
                               data-rule-required="true" data-msg-required="El campo email es requerido"
                               data-rule-email="true" data-msg-email="El campo email es requerido">
                    </div>
                    <div class="contCampo W100">
                        <input name="tyc4" id="tyc4" type="checkbox" class="campo"
                               data-rule-required="true" style="height: 0; width: 0; position: absolute; z-index: -99; visibility: hidden;opacity: 0"/>
                        <label for="tyc3"><span class="checkbox"></span>Acepto el tratamiento de mis datos.</label>
                    </div>
                    <div class="contCampo W100">
                        <div class="space"></div>
                    </div>
                    <div class="contCampo W50" style="vertical-align: middle">
                        <input name="codigo4" id="codigo4" type="text" class="campo codigo"
                               data-rule-required="true" data-msg-required="El campo email es requerido"
                               data-rule-email="true" data-msg-email="El campo email es requerido" placeholder="CODIGO">
                    </div>
                    <div class="contCampo W50" style="vertical-align: middle">
                        <button type="button" class="btnGeneral"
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
                <form action="" class="login">
                    <h2><b>Inicia sesión</b> <br>para verificar</h2>
                    <div class="contCampo W60" style="display: block;margin: auto;">
                        <label for="name">Nombre</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconName.svg'))}}" alt="Icon Nombre">
                            </span>
                        <input name="name" id="name" type="text" class="campo"
                               data-rule-required="true" data-msg-required="El campo nombre es requerido">
                    </div>
                    <div class="contCampo W60" style="display: block;margin: auto;">
                        <label for="password">Contraseña</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconId.svg'))}}" alt="Icon Apellido">
                            </span>
                        <input name="password" id="password" type="password" class="campo"
                               data-rule-required="true" data-msg-required="El campo password es requerido">
                    </div>

                    <div class="contCampo W50" style="display: block; margin: 1vw auto 1vw">
                        <button type="button" class="btnGeneral irFormCode"
                                data-loading-text="<i style='font-size:inherit' class='fas fa-spinner fa-pulse'></i> INGRESANDO...">
                            INGRESAR
                        </button>
                    </div>

                    <div class="contCampo W100">
                        <label style="text-align: center;">¿Aún no estás registrado? <a class="linkGeneral registerNow">Haz clic aquí </a></label>
                    </div>
                </form>
                <form action="" class="register">
                    <h2>Regístrate para <br><b>verificar tu código</b></h2>
                    <div class="contCampo W50">
                        <label for="optica2">Óptica</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconOptica.svg'))}}" alt="Icon Óptica">
                            </span>
                        <input name="optica2" id="optica2" type="text" class="campo"
                               data-rule-required="true" data-msg-required="El campo óptica es requerido">
                    </div>
                    <div class="contCampo W50">
                        <label for="NIT2">NIT (Este de será tu usurio)</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconOptica.svg'))}}" alt="Icon NIT">
                            </span>
                        <input name="NIT2" id="NIT2" type="text" class="campo"
                               data-rule-required="true" data-msg-required="El campo NIT es requerido">
                    </div>

                    <div class="contCampo W50">
                        <label for="password2">Contraseña</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconId.svg'))}}" alt="Icon Contraseña">
                            </span>
                        <input name="password2" id="password2" type="password" class="campo"
                               data-rule-required="true" data-msg-required="El campo contraseña es requerido">
                    </div>
                    <div class="contCampo W50">
                        <label for="passwordVeri2">Verificación Contraseña</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconId.svg'))}}" alt="Icon Contraseña">
                            </span>
                        <input name="passwordVeri2" id="passwordVeri2" type="password" class="campo"
                               data-rule-required="true" data-msg-required="El campo de verificación es requerido">
                    </div>

                    <div class="contCampo W100">
                        <div class="space"></div>
                    </div>

                    <div class="contCampo W50">
                        <label for="name2">Nombre</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconName.svg'))}}" alt="Icon Nombre">
                            </span>
                        <input name="name2" id="name2" type="text" class="campo"
                               data-rule-required="true" data-msg-required="El campo nombre es requerido">
                    </div>
                    <div class="contCampo W50">
                        <label for="last_name2">Apellido</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconName2.svg'))}}" alt="Icon Apellido">
                            </span>
                        <input name="last_name2" id="last_name2" type="text" class="campo"
                               data-rule-required="true" data-msg-required="El campo apellido es requerido">
                    </div>

                    <div class="contCampo W50">
                        <label for="phone2">Teléfono</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconPhone.svg'))}}" alt="Icon Teléfono">
                            </span>
                        <input name="phone2" id="phone2" type="number" class="campo"
                               data-rule-required="true" data-msg-required="El campo teléfono es requerido">
                    </div>
                    <div class="contCampo W50">
                        <label for="email2">E-mail</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconMail.svg'))}}" alt="Icon E-mail">
                            </span>
                        <input name="email2" id="email2" type="text" class="campo"
                               data-rule-required="true" data-msg-required="El campo e-mail es requerido">
                    </div>

                    <div class="contCampo W50">
                        <label for="ciudad2">Ciudad</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconCity.svg'))}}" alt="Icon Ciudad">
                            </span>
                        <input name="ciudad2" id="ciudad2" type="text" class="campo"
                               data-rule-required="true" data-msg-required="El campo ciudad es requerido">
                    </div>
                    <div class="contCampo W50">
                        <label for="direccion2">Dirección</label>
                        <span class="icon">
                                <img src="{{asset(url('img/home/iconCity.svg'))}}" alt="Icon Direccion2">
                            </span>
                        <input name="direccion2" id="direccion2" type="text" class="campo"
                               data-rule-required="true" data-msg-required="El campo direccion2 es requerido">
                    </div>

                    <div class="contCampo W50">
                        <input name="tyc2" id="tyc2" type="checkbox" class="campo"
                               data-rule-required="true" style="height: 0; width: 0; position: absolute; z-index: -99; visibility: hidden;opacity: 0"/>
                        <label for="tyc2"><span class="checkbox"></span>Acepto el tratamiento de mis datos.</label>
                    </div>
                    <div class="contCampo W50">
                        <button type="button" class="btnGeneral irFormCode"
                                data-loading-text="<i style='font-size:inherit' class='fas fa-spinner fa-pulse'></i> VALIDANDO...">
                            REGISTRARME
                        </button>
                    </div>
                </form>
                <form action="" class="code">
                    <h3>
                        <span style="font-size: 1.5em; color:var(--colorTema1);">Hola, nombredeusuario.</span> Tus datos son:
                        <span style="font-size: 1em;">EMPRESA: ÓPTICA PARA VER</span>
                        <span style="font-size: 1em;">NIT: 12343434</span>
                    </h3>
                    <h4>
                        <span style="text-transform: uppercase">Ya puedes proceder a la validación</span>
                        Ingresa el número de certificado aquí:
                    </h4>
                    <div class="contCampo W50" style="display: block; margin: auto;">
                        <input name="codigo4" id="codigo4" type="text" class="campo codigo"
                               data-rule-required="true" data-msg-required="El campo email es requerido"
                               data-rule-email="true" data-msg-email="El campo email es requerido" placeholder="CODIGO">
                    </div>
                    <div class="contCampo W50" style="display: block; margin: auto;">
                        <button type="button" class="btnGeneral"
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
    <section class="contPopUp active">
        <div class="popUp">
            <div class="contIcon">
                <img src="{{asset('img/home/check_icon.png')}}" alt="">
{{--                <img src="{{asset('img/home/x_icon.png')}}" alt="">--}}
            </div>
            <div class="contText">
                <h1 class="title">Certificado verificado
                    correctamente</h1>
                <p class="textBox"><b>El código de tu certificado
                        es original y auténtico.</b>
                    Tienes en tus manos un producto
                    de la mejor calidad con la tecnología
                    que solo Essilor te puede dar.</p>
                <h2 class="subtitle">¡Gracias por elegir los mejores
                    lentes para cuidar
                    la visión de tus pacientes!</h2>
                <a href="/" class="btnGeneral">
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

@endsection

