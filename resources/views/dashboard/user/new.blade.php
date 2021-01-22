@extends('layouts/_dashboard')

@section('headers')

@endsection

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Crear Usuario</h1>
    <p class="mb-4">Aquí podrá crear los usuarios que pueden ingresar al sistema.</p>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form novalidate autocomplete="off">
                <input name="id" id="id" type="hidden" value="{{$user_c->id??'0'}}">
                <div class="form-row">
                    <div class="form-group col-6">
                        <label for="name">Nombre</label>
                        <input name="name" id="name" class="form-control" data-rule-required="true"
                               data-msg-required="El campo nombre usuario es requerido" value="{{$user_c->name??''}}">
                    </div>
                    <div class="form-group col-6">
                        <label for="email">Email (Usuario para ingresar)</label>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control"
                               data-rule-required="true"
                               data-msg-required="El campo email es requerido"
                               value="{{$user_c->email??''}}"
                               data-rule-email="true" data-msg-email="ingrese un email valido"
                               autocomplete="off">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label for="password">Contraseña</label>
                        <div class="input-group" id="show_hide_password">
                            <input type="password" name="password" id="password" class="form-control"
                                   data-rule-required="true"
                                   data-msg-required="El campo contraseña es requerido" value="" autocomplete="off" aria-describedby="password">
                            <div class="input-group-append">
                                <span class="input-group-text" id="password"><a rel="eye" href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a></span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-6">
                        <label for="password_ver">Confirmar Contraseña </label>
                        <div class="input-group" id="show_hide_password">
                            <input type="password" name="password_ver" id="password_ver" class="form-control"
                                   data-rule-required="true"
                                   data-msg-required="El campo confirmar contraseña es requerido" value="" autocomplete="off" aria-describedby="password_ver"
                                   data-rule-equalsTo="#password" data-msg-equalsTo="las contraseñas no coinciden">
                            <div class="input-group-append">
                                <span class="input-group-text" id="password_ver"><a rel="eye" href=""><i class="fa fa-eye-slash" aria-hidden="true"></i></a></span>
                            </div>
                        </div>
                    </div>
                </div>
                <button onclick="users.submit(this)" type="button" class="btn btn-primary btnGeneral"
                        data-loading-text="<span class='spinner-grow spinner-grow-sm'
                                    role='status' aria-hidden='true'></span> Guardando...">Guardar
                </button>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script src="{{asset('js/views/dashboard/users.js')}}"></script>
@endsection

