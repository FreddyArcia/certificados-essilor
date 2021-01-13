@extends('layouts/_dashboard')

@section('headers')

@endsection

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Productos</h1>
    <p class="mb-4">Aquí podrá ver los productos creados.</p>
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table rel="dataTable" class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                    <tr>
                        <th width="90%">Producto</th>
                        <th width="10%">Acciones <a href="{{route('dash.prod.new')}}"><i class="fas fa-plus-square"></i></a></th>
                    </tr>
                    </thead>
                    <tbody>
                    @if($products)
                        @foreach($products as $key=>$product)
                            <tr>
                                <td>{{$product->product}}</td>
                                <td><a onclick="products.deleteProd(this,{{$product->id}});" data-loading-text="<span class='spinner-grow spinner-grow-sm' role='status' aria-hidden='true'></span>" ><i class="fas fa-trash-alt"></i></a>
                                    <a href="{{route('dash.prod.edit',['id'=>$product->id])}}" data-loading-text="<span class='spinner-grow spinner-grow-sm' role='status' aria-hidden='true'></span>" ><i class="fas fa-edit"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script type="text/javascript" src="{{asset('js/views/dashboard/products.js')}}"></script>
@endsection

