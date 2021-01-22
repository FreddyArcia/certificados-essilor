<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Mail\ForgotPassword;
use App\Models\Code;
use App\Models\ColombianCity;
use App\Models\Person;
use App\Models\Store;
use App\Models\ValidatedCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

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
            $code = Code::where('code', $request->only('code')['code'])
                 ->orWhere('code', 'like', '%' . $request->only('code')['code'] . '%')->first();
            if ($code):
                $person_stored = Person::firstOrNew(array('email' => $person->email));
                $person_stored->name = $person->name;
                $person_stored->lastname = $person->lastname;
                $person_stored->email = $person->email;
                $person_stored->terms_accepted = $person->terms_accepted;
                $person_stored->colombian_city_id = $person->colombian_city_id;
                $person_stored->colombian_department_id = $person->colombian_department_id;
                $person_stored->save();

                $validated_code = new ValidatedCode();
                $validated_code->code_id = $code->id;
                $validated_code->person_id = $person_stored->id;
                $validated_code->save();
            else:
                $error = true;
            endif;

            $redirect = route('dash.certs');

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
     * Metodo que retorna la pagina de login.
     * @param Request $request
     * * @return \Illuminate\Http\JsonResponse
     */
    public function validateCredentialsStore(Request $request)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $credentials = $request->only('nit', 'password');
        $person = null;
        $store = null;
        try {
            $store = Store::where([['nit', $credentials['nit']], ['password', $credentials['password']]])->first();
            if ($store) {
                $person = Person::find($store->person_id);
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
            'store' => $store,
            'person' => $person,
            'redirect' => $redirect
        ]);
    }

    /**
     * Metodo que retorna la pagina de login.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function registerStore(Request $request)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $person_stored = null;
        $store_stored = null;
        $person = new Person();
        $store = new Store();
        try {

            $person->fill($request->all());
            $terms = $request->only('terms_accepted')['terms_accepted'] ?? 'off';
            $person->terms_accepted = $terms === 'on' ? 1 : 0;
            $person_stored = Person::firstOrNew(array('email' => $person->email));
            $person_stored->name = $person->name;
            $person_stored->lastname = $person->lastname;
            $person_stored->terms_accepted = $person->terms_accepted;
            $person_stored->address = $person->address;
            $person_stored->phone = $person->phone;
            $person_stored->cellphone = $person->cellphone;
            $person_stored->colombian_department_id = $person->colombian_department_id;
            $person_stored->colombian_city_id = $person->colombian_city_id;
            $person_stored->save();


            $store->fill($request->all());
            $store->person_id = $person_stored->id;
            $store_stored = Store::firstOrNew(array('nit' => $store->nit));
            $store_stored->nit = $store->nit;
            $store_stored->password = $store->password;
            $store_stored->store = $store->store;
            $store_stored->person_id = $store->person_id;
            $store_stored->save();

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
            'store' => $store_stored,
            'person' => $person_stored,
            'redirect' => $redirect
        ]);
    }

    /**
     * Metodo que retorna el home o pagina inicial.
     * @param Request $request
     * @param int $person_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function validateCodeStore(Request $request, int $person_id)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        try {
            $code = Code::where('code', $request->only('code')['code'])->orWhere('code', 'like', '%' . $request->only('code')['code'] . '%')->first();
            if ($code):
                $validated_code = new ValidatedCode();
                $validated_code->code_id = $code->id;
                $validated_code->person_id = $person_id;
                $validated_code->save();
            else:
                $error = true;
            endif;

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
     * Metodo que las ciudades filtradas por departamento.
     * @param int department_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function filterCities(int $department_id)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $cities = '';
        try {
            $cities = ColombianCity::where('colombian_department_id', $department_id)
                ->orderBy('city')
                ->get();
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
            'redirect' => $redirect,
            'cities' => $cities
        ]);
    }

    /**
     * Metodo que las ciudades filtradas por departamento.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function recoverPassword(Request $request)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $cities = '';
        try {
            $person = Person::where('email', $request->only('email')['email'])->first();
            if ($person):
                if ($person->stores()->exists()):
                    $store=$person->stores()->first();
                    $objMail = new \stdClass();
                    $objMail->password = $store->password;
                    $objMail->fullName = $person->name.' '.$person->lastname;
                    $objMail->store = $store->store;
                    $objMail->subject = 'Mensaje de recuperación de contraseña';
                    Mail::to($person->email)->send(new ForgotPassword($objMail));
                    $msg = 'Se ha enviado un mail al correo suministrado';
                    $redirect = route('home');
                else:
                    $error=true;
                    $msg = 'No encontramos este email en nuestros registros';
                endif;
            else:
                $error=true;
                $msg = 'No encontramos este email en nuestros registros';
            endif;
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
            'redirect' => $redirect,
            'cities' => $cities
        ]);
    }
}
