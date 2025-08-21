<x-admin modul="Dashboard Statistik Nilai Rapor PAI" submodul="Jenis">
    <div class="card card-flush mb-2">
        <!--begin::Card body-->
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group mb-5">
                        <label for="tahunAjaran" class="form-label">Tahun Ajaran</label>
                        <select class="form-select form-select-lg rounded-4" data-control="select2"
                            data-placeholder="Silahkan pilih salah satu" name="tahunAjaran" id="tahunAjaran">
                            <option value="0">Semua</option>
                            <option value="0">2024/2025</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-5">
                        <label for="semester" class="form-label">Semester</label>
                        <select class="form-select form-select-lg rounded-4" data-control="select2"
                            data-placeholder="Silahkan pilih salah satu" name="semester" id="semester">
                            <option value="0">Semua</option>
                            <option value="1">Ganjil</option>
                            <option value="2">Genap</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-5">
                        <label for="sekolah" class="form-label">Sekolah</label>
                        <select class="form-select form-select-lg rounded-4" data-control="select2"
                            data-placeholder="Silahkan pilih salah satu" name="sekolah" id="sekolah">
                            <option value="0">Semua</option>
                            <option value="1">SMA N 1 Sentolo</option>
                            <option value="2">SMP N 1 Wates</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-12 d-flex justify-content-center">
                    <button class="btn btn-primary border border-white border-4 px-13 rounded-pill fw-boldest my-2">
                        Tampilkan
                    </button>
                </div>
            </div>
        </div>
        <!--end::Card body-->
    </div>

    <div class="row ">
        <div class="col-md-3">
            <div class="card border-0 shadow mb-5">
                <div class="card-body bgi-no-repeat bgi-size-content bgi-position-y-bottom bgi-position-x-end px-3 py-4"
                    style="background-image: url(&quot;/assets/lapor.png&quot;); box-shadow: rgba(255, 255, 255, 0.25) 0px 0px 100px; border-radius: 1.25rem;">
                    <div class="d-flex"><i class="fa-duotone fa-triangle-exclamation fs-2 me-2 text-danger"></i><span
                            class="fw-bold fs-5 word-wrap">Total Guru</span></div>
                    <div class="d-flex flex-column my-3">
                        <div class="fw-bold fs-1">24</div>
                        <div class="text-muted">Guru</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow mb-5">
                <div class="card-body bgi-no-repeat bgi-size-content bgi-position-y-bottom bgi-position-x-end px-3 py-4"
                    style="background-image: url(&quot;/assets/lapor.png&quot;); box-shadow: rgba(255, 255, 255, 0.25) 0px 0px 100px; border-radius: 1.25rem;">
                    <div class="d-flex"><i class="fa-duotone fa-triangle-exclamation fs-2 me-2 text-danger"></i><span
                            class="fw-bold fs-5 word-wrap">Rata-rata Nilai</span></div>
                    <div class="d-flex flex-column my-3">
                        <div class="fw-bold fs-1">15</div>
                        <div class="text-muted">Laporan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow mb-5">
                <div class="card-body bgi-no-repeat bgi-size-content bgi-position-y-bottom bgi-position-x-end px-3 py-4"
                    style="background-image: url(&quot;/assets/lapor.png&quot;); box-shadow: rgba(255, 255, 255, 0.25) 0px 0px 100px; border-radius: 1.25rem;">
                    <div class="d-flex"><i class="fa-duotone fa-triangle-exclamation fs-2 me-2 text-danger"></i><span
                            class="fw-bold fs-5 word-wrap">Nilai Tertinggi</span></div>
                    <div class="d-flex flex-column my-3">
                        <div class="fw-bold fs-1">15</div>
                        <div class="text-muted">Poin</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow mb-5">
                <div class="card-body bgi-no-repeat bgi-size-content bgi-position-y-bottom bgi-position-x-end px-3 py-4"
                    style="background-image: url(&quot;/assets/lapor.png&quot;); box-shadow: rgba(255, 255, 255, 0.25) 0px 0px 100px; border-radius: 1.25rem;">
                    <div class="d-flex"><i class="fa-duotone fa-triangle-exclamation fs-2 me-2 text-danger"></i><span
                            class="fw-bold fs-5 word-wrap">Total Sekolah</span></div>
                    <div class="d-flex flex-column my-3">
                        <div class="fw-bold fs-1">15</div>
                        <div class="text-muted">Sekolah</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row ">
        <div class="col-md-6 my-2">
            <div class="card card-flush">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-3 mb-1">Trend Nilai per Tahun Ajaran</span>

                    </h3>
                </div>
                <!--begin::Card body-->
                <div class="card-body">

                </div>
                <!--end::Card body-->
            </div>
        </div>
        <div class="col-md-6 my-2">
            <div class="card card-flush">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-3 mb-1">Distribusi Nilai per Sekolah</span>

                    </h3>
                </div>
                <!--begin::Card body-->
                <div class="card-body">

                </div>
                <!--end::Card body-->
            </div>
        </div>
    </div>
</x-admin>
