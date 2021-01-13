@extends('layouts/_dashboard')

@section('headers')

@endsection

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Crear Productos</h1>
    <p class="mb-4">Aquí podrá crear productos, los cuales podrán ser asociados a códigos para verificación.</p>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form novalidate class="col-4">

                <input name="id" id="id" type="hidden" value="{{$product->id ?? 0}}">
                <div class="form-group">
                    <label for="product">Nombre Producto</label>
                    <input name="product" id="product" class="form-control" data-rule-required="true"
                           data-msg-required="El campo nombre producto es requerido" value="{{$product->product ?? ''}}">
                </div>
                <button onclick="products.submit(this);" type="button" class="btn btn-primary btnGeneral"
                        data-loading-text="<span class='spinner-grow spinner-grow-sm'
                                    role='status' aria-hidden='true'></span> Guardando...">Guardar
                </button>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script type="text/javascript" src="{{asset('js/views/dashboard/products.js')}}"></script>
@endsection

