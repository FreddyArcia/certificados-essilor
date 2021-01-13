@extends('layouts/_dashboard')

@section('headers')

@endsection

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Crear Codigo</h1>
    <p class="mb-4">Aquí podrá crear códigos, los cuales podrán ser validados por ópticas o clientes finales.</p>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form novalidate>
                <input name="id" id="id" type="hidden" value="{{$code->id ?? 0}}">
                <div class="form-row">
                    <div class="form-group col-4" >
                        <label for="code">Código</label>
                        <input name="code" id="code" class="form-control" data-rule-required="true"
                               data-msg-required="El campo nombre producto es requerido" value="{{$code->code ?? ''}}"
                               oninput="let p=this.selectionStart;this.value=this.value.toUpperCase();this.setSelectionRange(p, p);">
                    </div>
                    <div class="form-group col-4" >
                        <label for="essilor_product_id">Producto Essilor</label>
                        <select name="essilor_product_id" id="essilor_product_id" class="form-control" data-rule-required="true"
                               data-msg-required="El campo nombre producto es requerido">
                            <option value="">--> Seleccione <--</option>
                            @foreach($products as $key=>$product)
                                <option value="{{$product->id}}" {{isset($code) ?($product->id===$code->essilor_product_id?'selected':''):''}} >{{$product->product}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-4" >
                        <label for="product">Activo</label>
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" name="status" id="status" {{isset($code) ?($code->status?'checked':''):''}}>
                            <label class="custom-control-label" for="status"></label>
                        </div>
                    </div>
                </div>

                <button onclick="certificates.submit(this);" type="button" class="btn btn-primary btnGeneral"
                        data-loading-text="<span class='spinner-grow spinner-grow-sm'
                                    role='status' aria-hidden='true'></span> Guardando...">Guardar
                </button>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script type="text/javascript" src="{{asset('js/views/dashboard/certificates.js')}}"></script>
@endsection

