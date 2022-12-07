<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Jobs\AfterMassiveLoadJob;
use App\Models\Code;
use App\Models\ValidatedCode;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Pion\Laravel\ChunkUpload\Exceptions\UploadMissingFileException;
use Pion\Laravel\ChunkUpload\Handler\AbstractHandler;
use Pion\Laravel\ChunkUpload\Handler\HandlerFactory;
use Pion\Laravel\ChunkUpload\Receiver\FileReceiver;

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
     * Handles the file upload
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @throws UploadMissingFileException
     * @throws \Pion\Laravel\ChunkUpload\Exceptions\UploadFailedException
     */
    public function upload(Request $request): \Illuminate\Http\JsonResponse
    {
        // create the file receiver
        $receiver = new FileReceiver("file", $request, HandlerFactory::classFromRequest($request));
        // check if the upload is success, throw exception or return response you need
        if ($receiver->isUploaded() === false) {
            throw new UploadMissingFileException();
        }
        // receive the file
        $save = $receiver->receive();
        // check if the upload has finished (in chunk mode it will send smaller files)
        if ($save->isFinished()) {
            // save the file and return any response you need, current example uses `move` function. If you are
            // not using move, you need to manually delete the file by unlink($save->getFile()->getPathname())
            return $this->saveFile($save->getFile());
        }
        // we are in chunk mode, lets send the current progress
        /** @var AbstractHandler $handler */
        $handler = $save->handler();
        return response()->json([
            "done" => $handler->getPercentageDone(),
            'status' => true
        ]);
    }

    /**
     * Saves the file
     *
     * @param UploadedFile $file
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function saveFile(UploadedFile $file): \Illuminate\Http\JsonResponse
    {
        $fileName = $this->createFilename($file);
        // Group files by mime type
        $mime = str_replace('/', '-', $file->getMimeType());
        // Group files by the date (week
        $dateFolder = date("Y-m-W");
        // Build the file path
        $filePath = "upload/";
        $finalPath = storage_path("app/".$filePath);
        // move the file name
        $file->move($finalPath, $fileName);
        return response()->json([
            'path' => $filePath,
            'name' => $fileName,
            'mime_type' => $mime
        ]);
    }
    /**
     * Create unique filename for uploaded file
     * @param UploadedFile $file
     * @return string
     */
    protected function createFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $filename = 'BD_CODES_ESSILOR'; // Filename without extension
        // Add timestamp hash to name of the file
        $filename .= "." . $extension;
        return $filename;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function dataDump(Request $request): \Illuminate\Http\JsonResponse
    {
        try {
            ini_set('max_execution_time', 300);
            ini_set('max_allowed_packet ', '512M');
            ini_set('memory_limit', '512M');
            $location = "app\upload\BD_CODES_ESSILOR";
            $filename = $location. ".csv";
            $filepath = str_replace('\\', '',addslashes(storage_path($filename)));
            DB::connection()->disableQueryLog();
            $pdo = DB::connection()->getPdo();
            $query = "SET FOREIGN_KEY_CHECKS = 0; TRUNCATE table codes; SET FOREIGN_KEY_CHECKS = 1; set sql_log_bin=0; set unique_checks = 0; LOAD DATA LOCAL INFILE 'C:/Users/luisd/PhpstormProjects/certificados-essilor/storage/app/upload/BD_CODES_ESSILOR.csv' REPLACE INTO TABLE codes CHARACTER SET latin1  FIELDS TERMINATED BY ';' LINES TERMINATED BY '\n' (code,@essilor_product_id,@status,@created_at) set essilor_product_id = ".$request->only('essilor_product_id')['essilor_product_id']."; set status= 1; set created_at= date('Y-m-d H:i:s')";
            //$query = "LOAD DATA LOCAL INFILE  '/var/www/vhosts/transitionscolombia.com/httpdocs/produccion/2020/certificados/storage/app/upload/BD_CODES_ESSILOR.csv' REPLACE INTO TABLE codes CHARACTER SET latin1  FIELDS TERMINATED BY ';' LINES TERMINATED BY '\n' (code,@essilor_product_id,@status,@created_at) set essilor_product_id = ".$request->only('essilor_product_id')['essilor_product_id']."; set status= 1; set created_at= 'date('Y-m-d H:i:s')'";
            AfterMassiveLoadJob::dispatch();
            $pdo->exec($query);
            return response()->json([
                'msg' =>'Carga Completa',
                'redirect'=>route('dash.certs'),
                'error' => false
            ]);
        } catch (\PDOException $e) {
            return response()->json([
                'msg' => 'Error: ' . $e->getMessage(),
                'error' => true
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'msg' => 'Error: ' .  $e->getMessage(),
                'error' => true
            ]);
        }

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
            $status=($request->only('status')['status'] ?? 'off');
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
            $status=($request->only('status')['status'] ?? 'off');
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
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyValidation($id)
    {
        $error = false;
        $msg = '';
        $redirect = '';
        try {
            ValidatedCode::where('id',$id)->delete();
            $msg = 'La validación se elimino correctamente!';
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

    /**
     * @param int $code*
     * @return \Illuminate\Http\JsonResponse
     */
    public function getcodevalidations(int $code){
        $error = false;
        $msg = '';
        $redirect = '';
        $validations=null;
        try {
            $validations = ValidatedCode::where('code_id',$code)->with(['person.store'])->get();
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
            'validations'=>$validations,
            'redirect' => $redirect
        ]);
    }
}
