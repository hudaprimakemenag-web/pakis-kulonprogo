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
                        </select>
                    </div>
                </div>
                <div class="col-md-12 d-flex justify-content-center">
                    <button class="btn btn-primary border border-white border-4 px-13 rounded-pill fw-boldest my-2"
                        onclick="assyncall()">
                        Tampilkan
                    </button>
                </div>
            </div>
        </div>
        <!--end::Card body-->
    </div>

    <div class="row ">
        <div class="col-md-4">
            <div class="card border-0 shadow mb-5">
                <div class="card-body bgi-no-repeat bgi-size-content bgi-position-y-bottom bgi-position-x-end px-3 py-4"
                    style="background-image: url({{ asset('assets/images/selesai.png') }}); box-shadow: rgba(255, 255, 255, 0.25) 0px 0px 100px; border-radius: 0.25rem;">
                    <div class="d-flex"><i class="fa-duotone fa-triangle-exclamation fs-2 me-2 text-danger"></i><span
                            class="fw-bold fs-5 word-wrap">Total Guru</span></div>
                    <div class="d-flex flex-column my-3">
                        <div class="fw-bold fs-1 totalGuru">0</div>
                        <div class="text-muted">Guru</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow mb-5">
                <div class="card-body bgi-no-repeat bgi-size-content bgi-position-y-bottom bgi-position-x-end px-3 py-4"
                    style="background-image: url({{ asset('assets/images/selesai.png') }}); box-shadow: rgba(255, 255, 255, 0.25) 0px 0px 100px; border-radius: 0.25rem;">
                    <div class="d-flex"><i class="fa-duotone fa-triangle-exclamation fs-2 me-2 text-danger"></i><span
                            class="fw-bold fs-5 word-wrap">Rata-rata Tertinggi</span></div>
                    <div class="d-flex flex-column my-3">
                        <div class="fw-bold fs-1 nilaiTertinggi">0</div>
                        <div class="text-muted">Nilai</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow mb-5">
                <div class="card-body bgi-no-repeat bgi-size-content bgi-position-y-bottom bgi-position-x-end px-3 py-4"
                    style="background-image: url({{ asset('assets/images/selesai.png') }}); box-shadow: rgba(255, 255, 255, 0.25) 0px 0px 100px; border-radius: 0.25rem;">
                    <div class="d-flex"><i class="fa-duotone fa-triangle-exclamation fs-2 me-2 text-danger"></i><span
                            class="fw-bold fs-5 word-wrap">Total Sekolah</span></div>
                    <div class="d-flex flex-column my-3">
                        <div class="fw-bold fs-1 totalSekolah">0</div>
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
    @slot('scripts')
        <script>
            $(function() {
                var url_show =
                    "{{ route('dashboard.show', ':id') }}";
                url_show = url_show.replace(':id',
                    1);

                $.ajax({
                    url: url_show,
                    data: {
                        jenis: 1,
                    },
                    type: "GET",
                    success: function(result) {
                        let html = `<option value="0">Pilih Semua</option>`;
                        $.each(result.data, function(i, val) {
                            html += `<option value="${val.id}">${val.name}</option>`;
                        })
                        $("[name=tahunAjaran]").html(html)
                    }
                });

                $.ajax({
                    url: url_show,
                    data: {
                        jenis: 2,
                    },
                    type: "GET",
                    success: function(result) {
                        let html = `<option value="0">Pilih Semua</option>`;
                        $.each(result.data, function(i, val) {
                            html += `<option value="${val.id}">${val.name}</option>`;
                        })
                        $("[name=sekolah]").html(html)
                    }
                });
                getTotal();
            })

            function assyncall() {
                getTotal();
            }

            function getTotal() {
                var url_show =
                    "{{ route('dashboard.show', ':id') }}";
                url_show = url_show.replace(':id',
                    1);

                $.ajax({
                    url: url_show,
                    data: {
                        jenis: 3,
                        tahunAjaran: $("[name=tahunAjaran]").val(),
                        semester: $("[name=semester]").val(),
                        sekolah: $("[name=sekolah]").val(),
                    },
                    type: "GET",
                    success: function(result) {
                        $(".totalGuru").text(result.data.totalGuru);
                        $(".nilaiTertinggi").text(result.data.rataTertinggi);
                        $(".totalSekolah").text(result.data.totalSekolah);
                    }
                });
            }
        </script>
    @endslot
</x-admin>
