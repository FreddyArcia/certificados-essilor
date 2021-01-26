<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Code;
use App\Models\ValidatedCode;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use function PHPUnit\Framework\isNull;

class ReportsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function index()
    {
        $title = 'Generacion de Reportes';
        $validations_summary = ValidatedCode::all()->count();
        $most_validated_query = Code::select('codes.code')
            ->join('validated_codes', 'validated_codes.code_id', '=', 'codes.id')
            ->groupBy('code')
            ->orderByRaw('COUNT(*) DESC')
            ->limit(1)
            ->get();
        $most_validated = $most_validated_query->count() > 0 ? $most_validated_query[0]->code : 'N/A';
        $validations_by_stores = ValidatedCode::where('is_store', '1')->get()->count();
        $validations_by_clients = ValidatedCode::where('is_store', '0')->get()->count();
        return view('dashboard.reports', compact('title', 'validations_summary', 'most_validated', 'validations_by_stores', 'validations_by_clients'));
    }

    /**
     * Returns the file url, create by select onto outfile.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function createReport(Request $request)
    {
        $error = false;
        $msg = '';
        $fileUrl = '';
        $redirect = '';
        $data = $request->all();
        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time', -1);
        try {
            Storage::disk('local')->delete('upload/Exported_Data.csv');
            DB::connection()->disableQueryLog();
            $pdo = DB::connection()->getPdo();
            //$query = "SET FOREIGN_KEY_CHECKS = 0; TRUNCATE table codes; SET FOREIGN_KEY_CHECKS = 1; set sql_log_bin=0; set unique_checks = 0; LOAD DATA LOCAL INFILE 'C:/Users/luisd/PhpstormProjects/certificados-essilor/storage/app/upload/BD_CODES_ESSILOR.csv' REPLACE INTO TABLE codes CHARACTER SET latin1  FIELDS TERMINATED BY ';' LINES TERMINATED BY '\n' (code,@essilor_product_id,@status,@created_at) set essilor_product_id = ".$request->only('essilor_product_id')['essilor_product_id']."; set status= 1; set created_at= date('Y-m-d H:i:s')";
            //$query = "LOAD DATA LOCAL INFILE  '/var/www/vhosts/transitionscolombia.com/httpdocs/produccion/2020/certificados/storage/app/upload/BD_CODES_ESSILOR.csv' REPLACE INTO TABLE codes CHARACTER SET latin1  FIELDS TERMINATED BY ';' LINES TERMINATED BY '\n' (code,@essilor_product_id,@status,@created_at) set essilor_product_id = ".$request->only('essilor_product_id')['essilor_product_id']."; set status= 1; set created_at= 'date('Y-m-d H:i:s')'";
            $query = "select ep.product,c.code,CONCAT(p.name,' ', p.lastname) as fullname,p.email,p.cellphone, p.phone,p.address,cd.department,cc.city,(case when  vc.is_store = 1 then 'Si' else 'No' end) as validated_by_store, s.nit ,s.store, vc.created_at";
            $query .= " INTO OUTFILE '/var/www/vhosts/transitionscolombia.com/httpdocs/produccion/2020/certificados/storage/app/upload/Exported_Data.csv' FIELDS TERMINATED BY ',' OPTIONALLY ENCLOSED BY '\"'
LINES TERMINATED BY '\n' from persons p
inner join colombian_departments cd
on cd.id = p.colombian_department_id
inner join colombian_cities cc
on cc.id = p.colombian_city_id
inner join validated_codes vc
on p.id = vc.person_id
inner join codes c
on c.id = vc.code_id
left join stores s
on s.id = p.store_id
inner join essilor_products ep
on ep.id = c.essilor_product_id
where ep.id=" . $data['essilor_product_id'];
            if (!is_null($data['start_date']) && !is_null($data['end_date'])):
                $query .= " and vc.created_at >= date('" . Carbon::parse($data['start_date'])->format('Y-m-d') . "') and vc.created_at <= date('" . Carbon::parse($data['end_date'])->format('Y-m-d') . "')";
            endif;
            $pdo->exec($query);
            $fileUrl = Storage::url('public/Exported_Data.csv');
            $redirect = route('dash.rep');
            $msg = 'Data exportada correctamente!';
        } catch (\Exception $ex) {
            $msg = $ex->getMessage();
            $error = true;
        }
        return response()->json([
            'msg' => $msg,
            'error' => $error,
            'file' => $fileUrl,
            'redirect' => $redirect
        ]);
    }

    /**
     * Alternative Method to create reports.
     *
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function createReportAltern(Request $request)
    {
        $data = $request->all();
        $results = null;
        $columns = array('Producto', 'Nro Certificado', 'Nombre', 'Email', 'Celular', 'Tel Fijo', 'Dirección', 'Departamento', 'Ciudad', '¿Es Optica?', 'Nit', 'Optica', 'Fecha de Validacion');

        if (!is_null($data['start_date']) && !is_null($data['end_date'])):
            $start_date = Carbon::parse($data['start_date']);
            $month_date = Carbon::parse($data['start_date'])->add(30, 'days');
            $end_date = Carbon::parse($data['end_date']);
            if ($end_date->between($start_date,$month_date)) :
                $results = DB::table('persons')
                    ->join('colombian_departments', 'colombian_departments.id', '=', 'persons.colombian_department_id')
                    ->join('colombian_cities', 'colombian_cities.id', '=', 'persons.colombian_city_id')
                    ->join('validated_codes', 'validated_codes.person_id', '=', 'persons.id')
                    ->join('codes', 'codes.id', '=', 'validated_codes.code_id')
                    ->join('essilor_products', 'essilor_products.id', '=', 'codes.essilor_product_id')
                    ->leftJoin('stores', 'stores.id', '=', 'persons.store_id')
                    ->select('essilor_products.product', 'codes.code', DB::raw('CONCAT(persons.name," ", persons.lastname) as fullname'), 'persons.email', 'persons.cellphone', 'persons.phone', 'persons.address', 'colombian_departments.department', 'colombian_cities.city', DB::raw('(case when  validated_codes.is_store = 1 then "Si" else "No" end) as validated_by_store'), 'stores.nit', 'stores.store', 'validated_codes.created_at')
                    ->where([['essilor_products.id', $data['essilor_product_id']], ['validated_codes.created_at', '>=', DB::raw("date('" . Carbon::parse($data['start_date'])->format('Y-m-d') . "')")], ['validated_codes.created_at', '<=', DB::raw("date('" . Carbon::parse($data['end_date'])->format('Y-m-d') . "')")]])
                    ->get();
            endif;
        else:
            $results = DB::table('persons')
                ->join('colombian_departments', 'colombian_departments.id', '=', 'persons.colombian_department_id')
                ->join('colombian_cities', 'colombian_cities.id', '=', 'persons.colombian_city_id')
                ->join('validated_codes', 'validated_codes.person_id', '=', 'persons.id')
                ->join('codes', 'codes.id', '=', 'validated_codes.code_id')
                ->join('essilor_products', 'essilor_products.id', '=', 'codes.essilor_product_id')
                ->leftJoin('stores', 'stores.id', '=', 'persons.store_id')
                ->select('essilor_products.product', 'codes.code', DB::raw('CONCAT(persons.name," ", persons.lastname) as fullname'), 'persons.email', 'persons.cellphone', 'persons.phone', 'persons.address', 'colombian_departments.department', 'colombian_cities.city', DB::raw('(case when  validated_codes.is_store = 1 then "Si" else "No" end) as validated_by_store'), 'stores.nit', 'stores.store', 'validated_codes.created_at')
                ->where('essilor_products.id', $data['essilor_product_id'])
                ->get();
        endif;
        $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=Exported_Data.csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        );
        $callback = function () use ($results, $columns, $data) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($results as $result) {
                fputcsv($file, array($result->product, $result->code, $result->fullname, $result->email, $result->cellphone, $result->phone, $result->address, $result->department, $result->city, $result->validated_by_store, $result->nit, $result->store, $result->created_at));
            }
            fclose($file);
        };
        return Response::stream($callback, 200, $headers);
    }

}
