<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Code;
use App\Models\Person;
use App\Models\Store;
use App\Models\ValidatedCode;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Metodo que retorna el home o pagina inicial.
     */
    public function index()
    {
        $title = 'Inicio';
        return view('home.index', compact('title'));
    }

    /**
     * Metodo que retorna el home o pagina inicial.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function validateCodeClient(Request $request)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $person = new Person();
        try {
            $person->fill($request->all());
            $terms = $request->only('terms_accepted')['terms_accepted'] ?? 'off';
            $person->terms_accepted = $terms === 'on' ? 1 : 0;
            $code = Code::where('code', $request->only('code')['code'])->first();
            if ($code):
                $person_stored=Person::firstOrNew(array('email' => $person->email));
                $person_stored->name=$person->name;
                $person_stored->lastname=$person->lastname;
                $person_stored->city=$person->city;
                $person_stored->terms_accepted=$person->terms_accepted;
                $person_stored->save();

                $validated_code=new ValidatedCode();
                $validated_code->code_id=$code->id;
                $validated_code->person_id=$person_stored->id;
                $validated_code->save();
            else:
                $error=true;
            endif;

            $redirect = route('dash.certs');

        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'msg' => 'Error: '.$e->getMessage(),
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
     * Metodo que retorna la pagina de login.
     * @param Request $request
     */
    public function validateCredentialsStore(Request $request)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $credentials = $request->only('nit', 'password');
        try {
            $store=Store::where([['nit',$credentials['nit']],['password',$credentials['password']]])->first();
            if ($store) {
                $msg = 'Hola Bienvenid@!';
            } else {
                $error = true;
                $msg = 'Nit y/o contraseña invalido!';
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
}
