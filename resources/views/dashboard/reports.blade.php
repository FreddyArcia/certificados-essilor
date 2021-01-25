@extends('layouts/_dashboard')

@section('headers')

@endsection

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Reporte Rapido</h1>
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Validaciones
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{$validations_summary??'0'}}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Codigo Mas Validado
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{$most_validated??''}}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-award fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Validaciones de Opticas
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{$validations_by_stores??''}}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-glasses fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Requests Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Validaciones Clientes Externos
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{$validations_by_clients??''}}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-friends fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <h1 class="h3 mb-4 text-gray-800">Generacion de reportes</h1>
    <p class="mb-4">Aquí podrá crear reporte de datos personalizados y exportarlos como archivos csv (Archivo separado
        por comas).</p>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{route('dash.rep.generateAlt')}}" novalidate="novalidate" enctype="multipart/form-data">
                <div class="form-row">
                    <input name="id" id="id" type="hidden" value="{{$product->id ?? 0}}">
                    <div class="form-group col-4">
                        <label for="essilor_product_id">Producto Essilor</label>
                        <select name="essilor_product_id" id="essilor_product_id" class="form-control"
                                data-rule-required="true"
                                data-msg-required="El campo nombre producto es requerido">
                            <option value="">--> Seleccione <--</option>
                            @foreach($products as $key=>$product)
                                <option
                                    value="{{$product->id}}" {{isset($code) ?($product->id===$code->essilor_product_id?'selected':''):''}} >{{$product->product}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-8">
                        <label for="start_date">Fechas</label>
                        <div class="input-group input-daterange">
                            <input type="text" class="form-control" id="start_date" name="start_date" value="">
                            <div class="input-group-append"><span class="input-group-text" id="password_ver">-</span></div>
                            <label for="end_date" class="sr-only">Fechas</label>
                            <input type="text" class="form-control" id="end_date" name="end_date" value="">
                        </div>
                    </div>
                </div>
                <button onclick="reports.submit(this)" type="button" class="btn btn-primary btnGeneral"
                        data-loading-text="<span class='spinner-grow spinner-grow-sm'
                                    role='status' aria-hidden='true'></span> Generando...">Generar
                </button>
            </form>
        </div>
    </div>

@endsection

@section('scripts')
<script src="{{asset('js/views/dashboard/reports.js')}}"></script>
@endsection

