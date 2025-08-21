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
            <table id="kt_datatable" class="table table-row-bordered border rounded fs-6 gy-5">
                <thead>
                    <tr class="text-center fw-bolder fs-7 text-uppercase gs-0">
                        <th>No</th>
                        <th>Guru PAI</th>
                        <th>Tahun Ajaran</th>
                        <th>Rata-rata</th>
                        <th>Jumlah Siswa Berprestasi</th>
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
                    ],
                });
            });
        </script>
    @endslot
</x-admin>
