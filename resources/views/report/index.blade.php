<x-admin modul="Laporan" submodul="Jenis">

    <div class="card card-flush">
        <div class="card-header border-0 pt-5">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bold fs-3 mb-1">Data Rapor</span>

                <span class="text-muted mt-1 fw-semibold fs-7">Data Nilai Rapor Pendidikan Agama Islam</span>
            </h3>
        </div>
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
                        onclick="getDataTable()" id="tampilkanData">
                        <span class="indicator-label">
                            Tampilkan
                        </span>
                        <span class="indicator-progressd d-none">
                            Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                    <button class="btn btn-success border border-white border-4 px-13 rounded-pill fw-boldest my-2"
                        onclick="report()" id="tampilkan">
                        <span class="indicator-label">
                            Cetak
                        </span>
                        <span class="indicator-progressd d-none">
                            Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                </div>
            </div>
            <table id="kt_datatable" class="table table-row-bordered border rounded fs-6 gy-5">
                <thead>
                    <tr class="text-center fw-bolder fs-7 text-uppercase gs-0">
                        <th>No</th>
                        <th>Guru PAI</th>
                        <th>Tahun Ajaran</th>
                        <th>Rata-rata</th>
                        <th>Jumlah Siswa Berprestasi</th>
                        <th>Lampiran</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-bold"></tbody>
            </table>
        </div>
        <!--end::Card body-->
    </div>
    @slot('scripts')
        <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
        <script>
            $(function() {
                var url_show = "{{ route('report.show', ':id') }}";
                url_show = url_show.replace(":id", 1);

                $.ajax({
                    url: url_show,
                    data: {
                        jenis: 3,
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
                        jenis: 4,
                    },
                    type: "GET",
                    success: function(result) {
                        let html = `<option value="0">Pilih Semua</option>`;
                        $.each(result.data, function(i, val) {
                            html += `<option value="${val.id}">${val.name}</option>`;
                        })
                        $("[name=sekolah]").html(html)
                    },
                });

                var table = $("#kt_datatable").DataTable({
                    processing: true,
                    serverSide: true,
                    orderable: false,
                    ajax: {
                        type: "GET",
                        url: url_show,
                        data: function(data) {
                            data._token = "{{ csrf_token() }}";
                            data.jenis = 1;
                            data.tahunAjaran = $("[name=tahunAjaran]").val();
                            data.semester = $("[name=semester]").val();
                            data.sekolah = $("[name=sekolah]").val();
                        },
                    },
                    columns: [{
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            },
                            orderable: true,
                            width: "4%",
                            className: "text-center",
                        },
                        {
                            render: function(data, type, row) {
                                let html =
                                    `<div class="d-flex flex-wrap align-items-center justify-content-start">
                                        <div class="symbol symbol-40px symbol-lg-65px me-5">
                                            <img src="{{ asset('/assets/media/avatars/blank.png') }}" class=""
                                                alt="">
                                        </div>
                                        <div class="d-flex justify-content-start flex-column my-auto">
                                            <div class="text-gray-900 fw-bolder text-hover-primary mb-1 fs-6">
                                                ` +
                                    row.teacher_name +
                                    `
                                            </div>
                                             <div class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">
                                                ` +
                                    row.school.name +
                                    `
                                            </div>
                                        </div>
                                    </div>`;
                                return html;
                            },
                        },
                        {
                            render: function(data, type, row) {
                                let html =
                                    `<div class="d-flex flex-wrap align-items-center justify-content-start">
                                        <div class="d-flex justify-content-start flex-column my-auto">
                                            <div class="text-gray-900 fw-bolder mb-1 fs-6">
                                                Tahun Ajaran ` +
                                    row.academic_year.name +
                                    `
                                            </div>
                                            <div class="text-gray-800 fw-bold mb-1 fs-6">
                                                Semester ` +
                                    row.semester +
                                    `
                                            </div>
                                        </div>
                                    </div>`;
                                return html;
                            },
                        },
                        {
                            render: function(data, type, row) {
                                let html =
                                    `<div class="fw-bolder text-gray-900 text-center">` + row
                                    .average_score +
                                    `</div>`;
                                return html;
                            },
                        },
                        {
                            render: function(data, type, row) {
                                let html =
                                    `<div class="fw-bolder text-gray-900 text-center">` + parseInt(row
                                        .score_above_count) +
                                    `</div>`;
                                return html;
                            },
                        },
                        {
                            render: function(data, type, row) {
                                var html = "";

                                html =
                                    `<div class="d-flex justify-content-center">
                             <a href="` + row.link +
                                    `" class="btn btn-info btn-icon btn-sm mx-1" target="blank" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" data-bs-placement="top" title="Lihat Lampiran""><i class="fa-duotone fa-download"></i></a>`;

                                html += `</div>`

                                return html
                            },
                            orderable: true,
                            searchable: false,
                        },
                    ],
                });



            });

            function getDataTable() {
                $('#kt_datatable').DataTable().ajax.reload();
            }

            function report() {
                var url_show = "{{ route('report.show', ':id') }}";
                url_show = url_show.replace(":id", 1);

                let tahunAjaran = $("[name=tahunAjaran]").val();
                let semester = $("[name=semester]").val();
                let sekolah = $("[name=sekolah]").val();
                window.open(url_show + "?jenis=2&tahunAjaran=" + tahunAjaran + "&semester=" + semester +
                    "&sekolah=" + sekolah, '_blank');
            }
        </script>
    @endslot
</x-admin>
