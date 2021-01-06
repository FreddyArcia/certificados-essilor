<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <base href="{!! URL::to('/').'/' !!}"/>
    <title>{!! $title !!} | Dashboard</title>
    <link href="{{asset('css/app_admin.css')}}" rel="stylesheet">

</head>

<body class="bg-gradient-primary">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4">Ingreso Administrativo</h1>
                                </div>
                                <form id="login-form" class="user" novalidate onkeydown="login.validateWithKey(event,$(this).find('button')[0])">
                                    <div class="form-group">
                                        <label for="email">Correo/Usuario*</label>
                                        <input type="email" class="form-control form-control-user"
                                               id="email" name="email" placeholder="Ingrese su Usuario..."
                                               data-rule-required="true" data-msg-required="Este campo es requerido">
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Contraseña*</label>
                                        <input type="password" class="form-control form-control-user"
                                               id="password" name="password" placeholder="Ingrese su contraseña"
                                               data-rule-required="true" data-msg-required="Este campo es requerido">
                                    </div>
                                    <button id="login-form-btn" type="button" class="btn btn-primary btn-user btn-block" data-loading-text="<span class='spinner-grow spinner-grow-sm'
                                    role='status' aria-hidden='true'></span> Validando..." onclick="login.validate(this)">
                                        Ingresar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
<script src="{{asset('js/app_admin.js')}}"></script>
<script src="{{asset('js/views/login.js')}}"></script>
</html>
