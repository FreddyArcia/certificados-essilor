@extends('layouts/_dashboard')

@section('headers')

@endsection

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Usuarios</h1>
    <p class="mb-4">Aquí podrá administrar los usuarios que pueden ingresar al sistema.</p>
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table rel="dataTable" class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                    <tr>
                        <th width="45%">Nombre</th>
                        <th width="45%">Email</th>
                        <th width="10%">Acciones <a href="{{route('dash.users.new')}}"><i class="fas fa-plus-square"></i></a></th>
                    </tr>
                    </thead>
                    <tbody>
                    @if($users)
                        @foreach($users as $key=>$user)
                            <tr>
                                <td>{{$user->name}}</td>
                                <td>{{$user->email}}</td>
                                <td><a onclick="users.deleteUser(this,{{$user->id}});" data-loading-text="<span class='spinner-grow spinner-grow-sm' role='status' aria-hidden='true'></span>" ><i class="fas fa-trash-alt"></i></a>
                                    <a href="{{route('dash.users.edit',['id'=>$user->id])}}" data-loading-text="<span class='spinner-grow spinner-grow-sm' role='status' aria-hidden='true'></span>" ><i class="fas fa-edit"></i></a>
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
<script src="{{asset('js/views/dashboard/users.js')}}"></script>
@endsection

