<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\EssilorProduct;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Productos Essilor';
        return view('dashboard.products.list', compact('title'));
    }

    /**
     * Ajax Request.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProducts(Request $request)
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
        $totalRecords = EssilorProduct::select('count(*) as allcount')->count();
        $totalRecordswithFilter = EssilorProduct::select('count(*) as allcount')->where('product', 'like', '%' . $searchValue . '%')->count();

        // Fetch records
        $records = EssilorProduct::orderBy($columnName, $columnSortOrder)
            ->where('essilor_products.product', 'like', '%' . $searchValue . '%')
            ->select('essilor_products.*')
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function create()
    {
        $title = 'Crear Producto Essilor';
        return view('dashboard.products.new', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $error = false;
        $msg = '';
        $redirect = '';
        $product = new EssilorProduct();
        try {
            $product->fill($request->all());
            $product->save();
            $msg = 'Producto ' . $product->product . ' creado correctamente!';
            $redirect = route('dash.prod');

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
    public function edit($id)
    {
        $title = 'Editar Producto';
        $product = EssilorProduct::find($id);
        return view('dashboard.products.new', compact('title', 'product'));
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
        $productNew = new EssilorProduct();
        try {
            $productOld = EssilorProduct::find($id);
            $productNew->fill($request->all());
            $productOld->product = $productNew->product;
            $productOld->save();
            $msg = 'Producto editado correctamente!';
            $redirect = route('dash.prod');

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
    public function destroy($id)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        try {
            $chair = EssilorProduct::where('id',$id)->delete();
            $msg = 'El producto se elimino correctamente!';
            $redirect = route('dash.prod');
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
