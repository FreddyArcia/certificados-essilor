<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Usuarios';
        $users = User::whereNotIn('id', [1])->get();
        return view('dashboard.user.list', compact('title', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function create()
    {
        $title = 'Nuevo Usuario';
        return view('dashboard.user.new', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $user = new User();
        try {
            $user->fill($request->all());
            $user->password = bcrypt($user->password);
            $user->save();
            $msg = 'Usuario ' . $user->name . ' creado correctamente!';
            $redirect = route('dash.users');
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'msg' => 'Error: Ya se ha creado un producto con el mismo nombre',
                    'error' => true
                ]);
            } else {
                return response()->json([
                    'msg' => 'Error: ' . $e->getMessage(),
                    'error' => true
                ]);
            }

        } catch (\Exception $ex) {
            $msg = $ex->getMessage();
            $error = true;
        }
        return response()->json([
            'msg' => $msg,
            'error' => $error,
            'redirect' => $redirect
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function edit(int $id)
    {
        $title = 'Nuevo Usuario';
        $user_c = User::find($id);
        return view('dashboard.user.new', compact('title', 'user_c'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, int $id)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $userNew = new User();
        try {
            $userOLD = User::find($id);
            $userNew->fill($request->all());
            $userOLD->name = $userNew->name;
            $userOLD->email = $userNew->email;
            $userOLD->password = bcrypt($userNew->password);
            $userOLD->save();
            $msg = 'Usuario editado correctamente!';
            $redirect = route('dash.users');

        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'msg' => 'Error: ' . $e->getMessage(),
                    'error' => true
                ]);
            } else {
                return response()->json([
                    'msg' => 'Error: ' . $e->getMessage(),
                    'error' => true
                ]);
            }

        } catch (\Exception $ex) {
            $msg = $ex->getMessage();
            $error = true;
        }
        return response()->json([
            'msg' => $msg,
            'error' => $error,
            'redirect' => $redirect
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(int $id)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        try {
            User::where('id', $id)->delete();
            $msg = 'El usuario se elimino correctamente!';
            $redirect = route('dash.users');
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'msg' => 'Error: No es posible eliminar este registro, porque se encuentra asociado a otros elementos en la base de datos',
                    'error' => true
                ]);
            } else {
                return response()->json([
                    'msg' => 'Error: ' . $e->getMessage(),
                    'error' => true
                ]);
            }

        } catch (\Exception $ex) {
            $msg = $ex->getMessage();
            $error = true;
        }
        return response()->json([
            'msg' => $msg,
            'error' => $error,
            'redirect' => $redirect
        ]);
    }
}
