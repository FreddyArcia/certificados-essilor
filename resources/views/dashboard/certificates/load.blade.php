@extends('layouts/_dashboard')

@section('headers')

@endsection

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Carga de Codigos</h1>
    <p class="mb-4">Aqui podra hacer carga masiva de los codigos</p>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form novalidate enctype="multipart/form-data">
                <input name="id" id="id" type="hidden" value="0">
                <div class="form-row">
                    <div class="form-group col-6" >
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="customFileLang" >
                            <label class="custom-file-label" for="customFileLang" data-browse="Elegir">Seleccionar Archivo</label>
                        </div>
                    </div>
                    <div class="form-group col-6" >
                        <a class="btn btn-primary btn-icon-split">
                                        <span class="icon text-white-50">
                                            <i class="fas fa-upload"></i>
                                        </span>
                            <span class="text">Cargar</span>
                        </a>
                    </div>
                </div>
                <button onclick="" type="button" class="btn btn-primary btnGeneral"
                        data-loading-text="<span class='spinner-grow spinner-grow-sm'
                                    role='status' aria-hidden='true'></span> Guardando...">Guardar
                </button>
            </form>
        </div>
    </div>

@endsection

@section('scripts')

@endsection

