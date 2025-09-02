<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\academic_year;
use App\Models\report;
use App\Models\school;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("report.index");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        if ($request->jenis == 1) {
            $draw   = $request->get("draw");
            $start  = $request->get("start");   // offset
            $length = $request->get("length");  // limit
            $search = $request->get("search")["value"]; // pencarian

            $query = report::query()
                ->with(["school"]) // contoh relasi jika ada
                ->with(["academic_year"]) // contoh relasi jika ada
                ->when($search, function ($q) use ($search) {
                    $q->where("teacher_name", "like", "%{$search}%")
                        ->orWhere("average_score", "like", "%{$search}%");
                })->when($request->semester != 0, function ($q) use ($request) {
                    $q->where("semester", $request->semester);
                })
                ->when($request->tahunAjaran != 0, function ($q) use ($request) {
                    $q->where("academic_year_id", $request->tahunAjaran);
                })->when($request->sekolah != 0, function ($q) use ($request) {
                    $q->where("school_id", $request->sekolah);
                });

            $totalRecords    = $query->count();
            $filteredRecords = $query->count();

            $data = $query->offset($start)
                ->limit($length)
                ->orderBy("created_at", "desc")
                ->get();

            return response()->json([
                "draw"            => intval($draw),
                "recordsTotal"    => $totalRecords,
                "recordsFiltered" => $filteredRecords,
                "data"            => $data,
            ]);
        }

        if ($request->jenis == 2) {
            return Excel::download(new ReportExport($request->semester, $request->tahunAjaran, $request->sekolah), "data_rapor.xlsx");
        }

        if ($request->jenis == 3) {
            $data = academic_year::all();

            return response()->json([
                "status" => true,
                "message" => "Data retrieved successfully",
                "data" => $data
            ]);
        }

        if ($request->jenis == 4) {
            $data = school::all();

            return response()->json([
                "status" => true,
                "message" => "Data retrieved successfully",
                "data" => $data
            ]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
