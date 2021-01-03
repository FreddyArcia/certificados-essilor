<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /**
     * Metodo que retorna la pagina de login.
     */
    public function login()
    {
        $title = 'Inicio';
        if (!Auth::check()):
            return view('dashboard.login', compact('title'));
        else:
            return redirect()->route('dash');
        endif;

    }

    /**
     * Metodo que retorna la pagina de login.
     * @param Request $request
     * @return JsonResponse
     */
    public function validateCredentials(Request $request): JsonResponse
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $credentials = $request->only('email', 'password');
        try {
            if (Auth::attempt($credentials)) {
                $user = Auth::user();
                $msg = 'Hola ' . $user->name . ', Bienvenid@!';
                $redirect = route('dash');
            } else {
                $error = true;
                $msg = 'Usuario y/o contraseña invalido!';
            }
        } catch (\PDOException $ex) {
            $msg = $ex->getMessage();
            $error = true;
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            $error = true;
        }
        return response()->json([
            'msg' => $msg,
            'error' => $error,
            'redirect' => $redirect
        ]);
    }

    /**
     * Metodo que retorna la pagina de login.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(): \Illuminate\Http\RedirectResponse
    {
        try {
            Auth::logout();
        } catch (\Exception $ex) {
            Log::debug($ex->getMessage());
        }
        return redirect()->route('dash');
    }
}
