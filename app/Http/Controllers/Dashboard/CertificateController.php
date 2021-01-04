<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Code;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Certificados';
        return view('dashboard.certificates.validation', compact('title'));
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function load()
    {
        $title = 'Carga de certificados';
        return view('dashboard.certificates.load', compact('title'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function create()
    {
        $title = 'Nuevo certificado';
        return view('dashboard.certificates.new', compact('title'));
    }
    /**
     * Ajax Request.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCerts(Request $request)
    {
        ## Read value
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');
        $columnIndex = 0;
        if ($columnIndex_arr):
            $columnIndex = $columnIndex_arr[0]['column']; // Column index
        endif;
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = 'asc';
        if ($order_arr):
            $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        endif;
        $searchValue = $search_arr['value']; // Search value

        // Total records
        $totalRecords = Code::select('count(*) as allcount')->count();
        $totalRecordswithFilter = Code::select('count(*) as allcount')->where('code', 'like', '%' . $searchValue . '%')->count();

        // Fetch records
        $records = Code::with(['essilor_product','validated_codes'])
            ->orderBy($columnName, $columnSortOrder)
            ->where('codes.code', 'like', '%' . $searchValue . '%')
            ->select('codes.*')
            ->skip($start)
            ->take($rowperpage)
            ->get()
            ->toArray();
        return response()->json([
            'draw' => intval($draw),
            'iTotalRecords' => $totalRecords,
            'iTotalDisplayRecords' => $totalRecordswithFilter,
            'aaData' => $records
        ]);
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $code = new Code();
        try {
            $code->fill($request->all());
            $status=$request->only('status')['status'];
            $code->status=$status==='on'?1:0;
            $code->save();
            $msg = 'Codigo ' . $code->code . ' creado correctamente!';
            $redirect = route('dash.certs');

        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'msg' => 'Error: Ya se ha creado un codigo con el valor',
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
     * @param  int  $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function edit($id)
    {
        $title = 'Editar Codigo';
        $code = Code::find($id);
        return view('dashboard.certificates.new', compact('title', 'code'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $codeNew = new Code();
        try {
            $codeOld = Code::find($id);
            $codeNew->fill($request->all());
            $codeOld->code = $codeNew->code;
            $codeOld->essilor_product_id = $codeNew->essilor_product_id;
            $status=$request->only('status')['status'];
            $codeOld->status = $status==='on'?1:0;
            $codeOld->save();
            $msg = 'Codigo editado correctamente!';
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        try {
            Code::where('id',$id)->delete();
            $msg = 'El codigo se elimino correctamente!';
            $redirect = route('dash.certs');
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
