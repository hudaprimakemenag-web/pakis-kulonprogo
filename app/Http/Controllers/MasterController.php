<?php

namespace App\Http\Controllers;

use App\Models\Master;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('master.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //proses insert data
        $request->validate([
            'nama'     => 'required|string|max:255',
        ], [
            'nama.required'     => 'Nama wajib diisi.',
        ]);
        Master::create([
            'nama'     => $request->nama,
            'tipe'      => $request->tipe,
            'status' => true
        ]);
        return redirect()->route('master.index', ['jenis' => 'tipe'])->with('success', 'Data berhasil ditambahkan.');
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

            $query = Master::query()->where('tipe', $request->get('tipe'))
                ->when($search, function ($q) use ($search) {
                    $q->where("nama", "like", "%{$search}%");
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
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Master::findOrFail($id);
        return view('master.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //proses update data
        $request->validate([
            'nama'     => 'required|string|max:255',
        ], [
            'nama.required'     => 'Nama wajib diisi.',
        ]);
        $master = Master::findOrFail($id);
        $master->nama = $request->nama;
        $master->status = $request->status === 'true' ? true : false;
        $master->save();
        return redirect()->route('master.index', ['jenis' => 'tipe'])->with('success', 'Data berhasil diperbaharui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
