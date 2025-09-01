<?php

namespace App\Exports;

use App\Models\report;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Support\Facades\DB;

class ReportExport implements FromView
{
    /**
     * @return \Illuminate\Support\Collection
     */

    public function __construct($semester, $tahunAjaran, $sekolah)
    {
        $this->semester = $semester;
        $this->tahunAjaran = $tahunAjaran;
        $this->sekolah = $sekolah;
    }

    public function view(): View
    {
        $semester = $this->semester;
        $tahunAjaran = $this->tahunAjaran;
        $sekolah = $this->sekolah;

        $data = report::join('academic_year', 'reports.academic_year_id', '=', 'academic_year.id')
            ->join('school', 'reports.school_id', '=', 'school.id')
            ->select(
                'academic_year.name as tahun_anggaran',
                'school.education_level as education_level',
                'school.name as nama_sekolah',
                'reports.teacher_name',
                'reports.semester',
                'reports.average_score',
                'reports.score_above_count',
                'reports.link',
            )->when($semester != 0, function ($q) use ($semester) {
                $q->where('reports.semester', $semester);
            })
            ->when($tahunAjaran != 0, function ($q) use ($tahunAjaran) {
                $q->where('reports.academic_year_id', $tahunAjaran);
            })
            ->when($sekolah != 0, function ($q) use ($sekolah) {
                $q->where('reports.school_id', $sekolah);
            })
            ->get();

        return view('report.excel', [
            'datas' => $data,
        ]);
    }
}
