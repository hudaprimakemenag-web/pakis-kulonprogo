<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('config.user.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('config.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //proses insert data
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,nip',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'username.required' => 'NIP tidak boleh kosong.',
            'username.unique'   => 'NIP sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);
        User::create([
            'name'     => $request->name,
            'nip'      => $request->username,
            'password' => Hash::make($request->password),
            'status' => true
        ]);
        return redirect()->route('user.index')->with('success', 'Pengguna berhasil ditambahkan.');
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

            $query = User::query()
                ->when($search, function ($q) use ($search) {
                    $q->where("name", "like", "%{$search}%")
                        ->orWhere("nip", "like", "%{$search}%");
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
        $data = User::findOrFail($id);
        return view('config.user.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //proses update data
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,nip,' . $id,
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'username.required' => 'NIP tidak boleh kosong.',
            'username.unique'   => 'NIP sudah digunakan.',
        ]);
        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->nip = $request->username;
        $user->status = $request->status === 'true' ? true : false;
        $user->save();
        return redirect()->route('user.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
