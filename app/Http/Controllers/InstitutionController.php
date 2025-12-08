<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\Master;
use Illuminate\Http\Request;

class InstitutionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas = Master::where('tipe', 'tipe')->get();
        return view('institution.index', compact('datas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('institution.create');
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

            $query = Institution::query()
                ->when($search, function ($q) use ($search) {
                    $q->where("name", "like", "%{$search}%")
                        ->orWhere("id_emis", "like", "%{$search}%")
                        ->orWhere("nsm", "like", "%{$search}%")
                        ->orWhere("nsm", "like", "%{$search}%")
                        ->orWhere("address", "like", "%{$search}%");
                });
            if ($request->tipe && $request->tipe != 0) {
                $query->where("tipe_id", $request->tipe);
            }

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
