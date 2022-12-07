@extends('layouts/_dashboard')

@section('headers')

@endsection

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Certificados</h1>
    <p class="mb-4">Aquí podrá validar los códigos cargados hasta el momento.</p>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Códigos</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="certificatesTable" class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                    <tr>
                        <th>Nro. Certificado</th>
                        <th>Producto</th>
                        <th>Fecha Creacion</th>
                        <th>Estado</th>
                        <th>Validado</th>
                        <th>Acciones <a href="{{route('dash.certs.new')}}"><i class="fas fa-plus-square"></i></a></th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="validationsModel" tabindex="-1" role="dialog" aria-labelledby="validationModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title m-0 font-weight-bold text-primary" id="activitiesModalLabel">Validaciones</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table id="validationstable" class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th>Tipo Cliente</th>
                            <th>Nombre Persona</th>
                            <th>Email</th>
                            <th>Nombre Optica</th>
                            <th>Fecha Validación</th>
                            <th style="width: 10%">Acciones</th>
                        </tr>
                        </thead>
                        <tbody id="validations_tbody">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script type="text/javascript" src="{{asset('js/views/dashboard/certificates.js')}}"></script>
@endsection

