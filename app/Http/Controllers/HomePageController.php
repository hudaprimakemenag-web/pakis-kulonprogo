<?php

namespace App\Http\Controllers;

use App\Models\academic_year;
use App\Models\report;
use App\Models\school;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomePageController extends Controller
{
    public function index(Request $request)
    {
        // dd(Hash::make("password123"));
        // You can add logic here to handle the request, such as fetching data
        // from a model or service to pass to the view.

        // For now, we will just return a simple view.
        return view("HomePage.index");
    }

    public function getSekolah(Request $request)
    {
        try {
            // Ambil semua data dari tabel school
            $data = School::all();

            return response()->json([
                "message" => "Sekolah data fetched successfully",
                "data" => $data
            ], 200);
        } catch (\Exception $e) {
            // Catat error ke storage/logs/laravel.log

            return response()->json([
                "message" => "Terjadi error saat mengambil data sekolah",
                "error"   => $e->getMessage() // boleh dihapus kalau mau disembunyikan di production
            ], 500);
        }
    }

    public function login(Request $request)
    {
        // Logic to handle user login
        // This could involve validating credentials and authenticating the user

        $credentials = $request->only("nip", "password");

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();
            return response()->json([
                "status" => true,
                "message" => "Berhasil Login",
                "redirect" => route("dashboard.index"),
            ]);
            // Authentication passed, redirect to intended page
        }

        return response()->json([
            "status" => false,
            "message" => "Username atau Password salah",
        ]);;

        // Authentication failed, redirect back with an error message

    }

    public function save(Request $request)
    {
        $validated = $request->validate([
            "teacher_name"      => "required|string|max:255",
            "school_id"         => "required|exists:school,id", // pastikan sesuai tabel sekolah
            "average_score"     => "required|numeric|min:0|max:100",
            "score_above_count" => "required|integer|min:0",
            "link"              => "required|file|mimes:xls,xlsx|max:5120", // 5MB
        ], [
            "teacher_name.required"      => "Nama guru PAI wajib diisi.",
            "school_id.required"         => "Sekolah wajib dipilih.",
            "school_id.exists"           => "Sekolah tidak ditemukan.",
            "average_score.required"     => "Nilai rata-rata wajib diisi.",
            "average_score.numeric"      => "Nilai rata-rata harus berupa angka.",
            "average_score.min"          => "Nilai rata-rata minimal 0.",
            "average_score.max"          => "Nilai rata-rata maksimal 100.",
            "score_above_count.required" => "Jumlah siswa wajib diisi.",
            "score_above_count.integer"  => "Jumlah siswa harus berupa bilangan bulat.",
            "score_above_count.min"      => "Jumlah siswa minimal 0.",
            "link.required"              => "File nilai wajib diunggah.",
            "link.mimes"                 => "File harus berformat .xls atau .xlsx.",
            "link.max"                   => "Ukuran file maksimal 5 MB.",
        ]);

        $getAcademicYear = academic_year::where("is_active", "true")->first();

        $validated = array_merge(
            $validated,
            ["academic_year_id" => $getAcademicYear->id, "semester" => 1] // contoh nilai default,
        );

        $exists = Report::where("school_id", $validated["school_id"])
            ->where("academic_year_id", $validated["academic_year_id"])
            ->where("semester", $validated["semester"])
            ->exists();

        if ($exists) {
            return response()->json([
                "status"  => false,
                "message" => "Data untuk sekolah dan periode ini sudah ada."
            ], 409); // pakai HTTP 409 Conflict
        }

        // simpan data jika valid
        // contoh: simpan file dulu
        if ($request->hasFile("link")) {
            $filePath = $request->file("link")->store("uploads/nilai", "public");
            $validated["link"] = asset("storage/" . $filePath);
        }

        report::create($validated);

        return response()->json([
            "status"  => true,
            "message" => "Data berhasil disimpan."
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout(); // hapus session login

        $request->session()->invalidate();       // hapus semua session
        $request->session()->regenerateToken();

        return redirect()->route("homePage.index");
    }
}
