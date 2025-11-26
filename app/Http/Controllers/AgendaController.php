<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AgendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('service.agenda.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('service.agenda.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //insert data agenda dengan validasi
        $validated =  $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'date'        => 'required|date',
            'location'     => 'required|string|max:255',
            'link'        => 'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ], [
            'title.required'       => 'Judul agenda wajib diisi.',
            'description.required' => 'Deskripsi agenda wajib diisi.',
            'date.required'        => 'Tanggal agenda wajib diisi.',
            'location.required'        => 'Lokasi wajib diisi.',
            'date.date'            => 'Format tanggal tidak valid.',
            'link.mimes'           => 'Link harus berupa file dengan format: jpg, jpeg, png, pdf.',
            'link.max'             => 'Ukuran file link maksimal 2MB.',
        ]);

        if ($request->hasFile("link")) {
            $filePath = $request->file("link")->store("uploads/agenda", "public");
            $validated["link"] = asset("storage/" . $filePath);
        }

        $validated["status"] = 1;

        Agenda::create($validated);

        return redirect()->route('agenda.index')->with('success', 'Agenda berhasil ditambahkan.');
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

            $query = Agenda::query()
                ->when($search, function ($q) use ($search) {
                    $q->where("title", "like", "%{$search}%")
                        ->orWhere("description", "like", "%{$search}%");
                });

            $totalRecords    = $query->count();
            $filteredRecords = $query->count();

            $data = $query->offset($start)
                ->limit($length)
                ->orderBy("date", "desc")
                ->get();

            return response()->json([
                "draw"            => intval($draw),
                "recordsTotal"    => $totalRecords,
                "recordsFiltered" => $filteredRecords,
                "data"            => $data,
            ]);
        }

        if ($request->jenis == 2) {
            $agenda = Agenda::where('date', '>=', Carbon::today())
                ->where('status', 1)
                ->orderBy("date", "asc")
                ->get();

            return response()->json($agenda);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('service.agenda.edit', [
            'data' => Agenda::findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated =  $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'date'        => 'required|date',
            'status'        => 'required',
            'location'     => 'nullable|string|max:255',
            'link'        => 'nullable|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ], [
            'title.required'       => 'Judul agenda wajib diisi.',
            'description.required' => 'Deskripsi agenda wajib diisi.',
            'date.required'        => 'Tanggal agenda wajib diisi.',
            'status.required'        => 'Status wajib diisi.',
            'date.date'            => 'Format tanggal tidak valid.',
            'link.mimes'           => 'Link harus berupa file dengan format: jpg, jpeg, png, pdf.',
            'link.max'             => 'Ukuran file link maksimal 2MB.',
        ]);

        if ($request->hasFile("link")) {
            $filePath = $request->file("link")->store("uploads/agenda", "public");
            $validated["link"] = asset("storage/" . $filePath);
        }
        $agenda = Agenda::findOrFail($id);
        $agenda->update($validated);
        return redirect()->route('agenda.index')->with('success', 'Agenda berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
