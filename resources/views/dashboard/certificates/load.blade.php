@extends('layouts/_dashboard')

@section('headers')

@endsection

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Carga de Codigos</h1>
    <p class="mb-4">Aquí podrá hacer carga masiva de los códigos.</p>
    <div class="card shadow mb-4">
        <div class="card-body">
            <div id="resumable-error" class="alert alert-danger" role="alert" style="display: none">
               Resumable js no es compatible con este navegador.
            </div>
            <div id="resumable-success" class="alert alert-success" role="alert" style="display: none">
            </div>
            <form novalidate enctype="multipart/form-data">
                @csrf
                <input name="id" id="id" type="hidden" value="0">
                <h3>Carga de Archivo
                    <hr/>
                </h3>
                <div class="form-row">
                    <div class="form-group col-6" >
                        <div class="custom-file" id="resumable-drop">
                            <input type="file" class="custom-file-input" id="resumable-browse" data-url="{{ route('dash.certs.upload') }}" accept="text/csv">
                            <label class="custom-file-label" for="resumable-browse" data-browse="Elegir">Seleccionar Archivo</label>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div id="file-upload-list" class="form-group col-12">
                    </div>
                </div>
                <h3>Volcado de datos
                    <hr/>
                </h3>
                <div class="form-row">
                    <div class="form-group col-6" style="vertical-align: bottom" >
                        <label for="essilor_product_id">Producto Essilor</label>
                        <select name="essilor_product_id" id="essilor_product_id" class="form-control" data-rule-required="true"
                                data-msg-required="El campo nombre producto es requerido">
                            <option value="">--> Seleccione <--</option>
                            @foreach($products as $key=>$product)
                                <option value="{{$product->id}}" {{isset($code) ?($product->id===$code->essilor_product_id?'selected':''):''}} >{{$product->product}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button id="init_data_insert" type="button" class="btn btn-primary btnGeneral"
                        data-loading-text="<span class='spinner-grow spinner-grow-sm'
                                    role='status' aria-hidden='true'></span> Guardando..." disabled>Iniciar Volcado
                </button>
            </form>
        </div>
    </div>

@endsection

@section('scripts')
    <script src="{{asset('js/modules/resumablejs.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/views/dashboard/certificates.js')}}"></script>
@endsection

