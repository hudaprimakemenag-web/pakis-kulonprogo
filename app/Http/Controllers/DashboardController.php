<?php

namespace App\Http\Controllers;

use App\Models\academic_year;
use App\Models\Institution;
use App\Models\report;
use App\Models\school;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("dashboard");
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
            $data = academic_year::all();

            return response()->json([
                "status" => true,
                "message" => "Data retrieved successfully",
                "data" => $data
            ]);
        }

        if ($request->jenis == 2) {
            $data = school::all();

            return response()->json([
                "status" => true,
                "message" => "Data retrieved successfully",
                "data" => $data
            ]);
        }

        if ($request->jenis == 3) {
            $totalGuru = report::when($request->semester != 0, function ($q) use ($request) {
                $q->where("semester", $request->semester);
            })
                ->when($request->tahunAjaran != 0, function ($q) use ($request) {
                    $q->where("academic_year_id", $request->tahunAjaran);
                })->when($request->sekolah != 0, function ($q) use ($request) {
                    $q->where("school_id", $request->sekolah);
                })
                ->distinct("teacher_name")
                ->count("teacher_name");

            $rataTertinggi = report::when($request->semester != 0, function ($q) use ($request) {
                $q->where("semester", $request->semester);
            })
                ->when($request->tahunAjaran != 0, function ($q) use ($request) {
                    $q->where("academic_year_id", $request->tahunAjaran);
                })->when($request->sekolah != 0, function ($q) use ($request) {
                    $q->where("school_id", $request->sekolah);
                })->max("average_score");

            $totalSekolah = school::when($request->sekolah != 0, function ($q) use ($request) {
                $q->where("id", $request->sekolah);
            })->count();

            return response()->json([
                "status" => true,
                "message" => "Data retrieved successfully",
                "data" => ["totalGuru" => $totalGuru, "rataTertinggi" => $rataTertinggi, "totalSekolah" => $totalSekolah],
            ]);
        }

        if ($request->jenis == 4) {
            $data = Report::join("academic_year", "reports.academic_year_id", "=", "academic_year.id")
                ->select(
                    "academic_year.name as tahun_anggaran",
                    DB::raw("AVG(reports.average_score) as rata_rata_dari_rata_rata")
                )->when($request->semester != 0, function ($q) use ($request) {
                    $q->where("reports.semester", $request->semester);
                })
                ->when($request->tahunAjaran != 0, function ($q) use ($request) {
                    $q->where("reports.academic_year_id", $request->tahunAjaran);
                })
                ->when($request->sekolah != 0, function ($q) use ($request) {
                    $q->where("reports.school_id", $request->sekolah);
                })
                ->groupBy("academic_year.name")
                ->get();

            return response()->json([
                "status" => true,
                "message" => "Data retrieved successfully",
                "data" => $data
            ]);;
        }

        if ($request->jenis == 5) {
            $data = Report::join("school", "reports.school_id", "=", "school.id")
                ->select(
                    "school.name as nama_sekolah",
                    DB::raw("AVG(reports.average_score) as rata_rata_dari_rata_rata")
                )->when($request->semester != 0, function ($q) use ($request) {
                    $q->where("reports.semester", $request->semester);
                })
                ->when($request->tahunAjaran != 0, function ($q) use ($request) {
                    $q->where("reports.academic_year_id", $request->tahunAjaran);
                })
                ->when($request->sekolah != 0, function ($q) use ($request) {
                    $q->where("reports.school_id", $request->sekolah);
                })
                ->groupBy("school.name")
                ->get();

            return response()->json([
                "status" => true,
                "message" => "Data retrieved successfully",
                "data" => $data
            ]);;
        }

        if ($request->jenis == 6) {
            $jenjangOrder = school::groupBy("education_level")->pluck("education_level")->toArray();
            $tahunList = academic_year::groupBy("name")->pluck("name")->toArray();

            $data = Report::join("academic_year", "reports.academic_year_id", "=", "academic_year.id")
                ->join("school", "reports.school_id", "=", "school.id")
                ->select(
                    "academic_year.name as tahun_anggaran",
                    "school.education_level as education_level",
                    DB::raw("AVG(reports.average_score) as rata_rata_dari_rata_rata")
                )->when($request->semester != 0, function ($q) use ($request) {
                    $q->where("reports.semester", $request->semester);
                })
                ->when($request->tahunAjaran != 0, function ($q) use ($request) {
                    $q->where("reports.academic_year_id", $request->tahunAjaran);
                })
                ->when($request->sekolah != 0, function ($q) use ($request) {
                    $q->where("reports.school_id", $request->sekolah);
                })
                ->groupBy("academic_year.name", "school.education_level")
                ->get();

            $result = [];
            foreach ($data as $row) {
                $jenjang = strtolower($row["education_level"]);
                $tahun   = $row["tahun_anggaran"];
                $nilai   = (float)$row["rata_rata_dari_rata_rata"];

                if (!isset($result[$jenjang])) {
                    // inisialisasi data per tahun dengan 0
                    $result[$jenjang] = [
                        "name" => $jenjang,
                        "data" => array_fill(0, count($tahunList), 0)
                    ];
                }

                // masukkan nilai ke posisi tahun yang sesuai
                $index = array_search($tahun, $tahunList);
                $result[$jenjang]["data"][$index] = $nilai;
            }

            // ubah jadi array indexed
            $output = array_values($result);


            return response()->json([
                "status" => true,
                "message" => "Data retrieved successfully",
                "data" => ["data" => $output, "tahun" => $tahunList]
            ]);;
        }

        if ($request->jenis == 7) {
            return response()->json([
                "status" => true,
                "message" => "Data retrieved successfully",
                "data" => $this->getTotalInstitutions()
            ]);;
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

    private function getTotalInstitutions()
    {
        //menghitung total institusi berdasarkan tipe_id

        $total = Institution::join('masters', 'institutions.tipe_id', '=', 'masters.id')
            ->select('masters.id', 'masters.nama', DB::raw('COUNT(institutions.id) as total'))
            ->groupBy('masters.id', 'masters.nama')
            ->where('institutions.status', 1)
            ->get();
        return $total;
    }
}
