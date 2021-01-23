<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Code;
use App\Models\ValidatedCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        DB::enableQueryLog();
        $most_validated_query = Code::select('codes.code')
            ->join('validated_codes','validated_codes.code_id','=', 'codes.id')
            ->groupBy('code')
            ->orderByRaw('COUNT(*) DESC')
            ->limit(1)
            ->get();
        $log=DB::getQueryLog();
        $most_validated = $most_validated_query->count() > 0 ? $most_validated_query[0]->code : 'N/A';
        $validations_by_stores=ValidatedCode::where('is_store','1')->get()->count();
        $validations_by_clients=ValidatedCode::where('is_store','0')->get()->count();
        return view('dashboard.reports', compact('title', 'validations_summary', 'most_validated','validations_by_stores','validations_by_clients'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
