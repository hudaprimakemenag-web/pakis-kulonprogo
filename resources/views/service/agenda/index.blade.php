<x-admin modul="Agenda" submodul="Data Agenda">
    <div class="card card-flush mb-2">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="fw-bold mb-2 text-gray-900">Manajemen Agenda</span>
                <span class="text-muted fw-semibold fs-7">Data List Agenda </span>
            </h3>
            <div class="card-toolbar">
                <a href="javascript:void(0)" class="btn btn-info btn-sm me-2" onclick="getInfo()">
                    <i class="fa fa-info p-0"></i>
                </a>
                <a href="{{ route('agenda.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Tambah Agenda
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12 col-sm-12">
                    <div class="form-group mb-5">
                        <input type="text" class="form-control form-control-lg rounded-4"
                            data-kt-filemanager-table-filter="search"
                            placeholder="Silahkan masukan kata kunci disini" />
                    </div>
                </div>
            </div>
            <table id="kt_datatable" class="table table-row-bordered border rounded fs-6 gy-5">
                <thead>
                    <tr class="text-center fw-bolder fs-7 text-uppercase gs-0">
                        <th>No</th>
                        <th>Judul</th>
                        <th>Lokasi</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-bold"></tbody>
            </table>
        </div>
    </div>
    @slot('scripts')
        <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
        <script>
            $(function() {
                var url_show = "{{ route('agenda.show', ':id') }}";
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
                            data.tipe = "{{ request()->get('jenis') }}";
                        },
                    },
                    columns: [{
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            },
                            orderable: false,
                            width: "5%",
                            className: "text-center",
                        },
                        {
                            render: function(data, type, row) {
                                let html =
                                    `<div class="d-flex flex-column"><div class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">` +
                                    row.title +
                                    `</div>`;
                                return html;
                            },
                            className: "text-start",
                            width: "30%",
                        },
                        {
                            render: function(data, type, row) {
                                let label = 'warning';
                                if (row.status == 0) {
                                    label = 'danger';
                                }

                                let html =
                                    `<div class="d-flex flex-column"><div class="text-` + label + `">` +
                                    row
                                    .date +
                                    `</div><div class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">` +
                                    row.location +
                                    `</div></div>`;
                                return html;
                            },
                            className: "text-start",
                            width: "15%",
                        },
                        {
                            render: function(data, type, row) {
                                let html =
                                    `<div class="text-gray-600 fw-semibold mb-1 fs-7">` +
                                    row.description +
                                    `</div>`;
                                return html;
                            },
                            className: "text-start",
                            width: "40%",
                        },
                        {
                            render: function(data, type, row) {
                                let status = 'Aktif';
                                let label = 'success';
                                if (row.status == 0) {
                                    status = 'Non Aktif';
                                    label = 'danger';
                                }
                                let html =
                                    `<div class="badge badge-light-${label} fw-bold">` + status +
                                    `</div>`;
                                return html;
                            },
                            className: "text-center",
                            width: "5%",
                        },
                        {
                            render: function(data, type, row) {
                                var html = "";

                                var url_edit = "{{ route('agenda.edit', ':id') }}";
                                url_edit = url_edit.replace(":id", row.id);

                                html =
                                    `<div class="d-flex justify-content-center">
                             <a href="` + url_edit +
                                    `" class="btn btn-info btn-icon btn-sm mx-1 rounded-3" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" data-bs-placement="top" title="Edit""><i class="fa-duotone fa-pen-to-square"></i></a>`;
                                if (row.link) {
                                    html += `<a href="` + row.link +
                                        `" class="btn btn-primary btn-icon btn-sm mx-1 rounded-3" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" data-bs-placement="top" title="Link""><i class="fa-duotone fa-link"></i></a>`;
                                }
                                html += `</div>`

                                return html
                            },
                            orderable: true,
                            searchable: false,
                            width: "5%",
                        },
                    ],
                });

                const filterSearch = document.querySelector('[data-kt-filemanager-table-filter="search"]');
                filterSearch.addEventListener('keyup', function(e) {
                    $('#kt_datatable').DataTable().search(e.target.value).draw();
                });
            });

            function formatTanggalIndo(tanggal) {
                return new Date(tanggal).toLocaleDateString("id-ID", {
                    day: "numeric",
                    month: "long",
                    year: "numeric"
                });
            }

            function getInfo() {
                var url_show = "{{ route('agenda.show', ':id') }}";
                url_show = url_show.replace(":id", 1);
                //ajax show info
                $.ajax({
                    type: "GET",
                    url: url_show,
                    data: {
                        jenis: 2,
                    },
                    success: function(response) {
                        if (response.length > 0) {
                            let upcomingAgendas = response.map(agenda =>
                                `<li>*Agenda <span class="text-bolder text-primary">${formatTanggalIndo(agenda.date)}</span>* - ${agenda.title}</li>`
                            ).join('');
                            var agendaList = `<ul>${upcomingAgendas}</ul>`;
                        } else {
                            var agendaList = `<p>Tidak ada agenda mendatang.</p>`;
                        }
                        Swal.fire({
                            title: 'Agenda Mendatang',
                            html: `<div class="text-start">
                                ${agendaList}
                               </div>`,
                            icon: 'info',
                            confirmButtonText: 'Tutup',
                            customClass: {
                                confirmButton: 'btn btn-primary'
                            },
                            buttonsStyling: false
                        });
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: 'Error',
                            text: 'Terjadi kesalahan saat mengambil data agenda.',
                            icon: 'error',
                            confirmButtonText: 'Tutup',
                            customClass: {
                                confirmButton: 'btn btn-primary'
                            },
                            buttonsStyling: false
                        });
                    }
                });

            }
        </script>
    @endslot
</x-admin>
