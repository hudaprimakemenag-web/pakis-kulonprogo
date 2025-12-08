<x-admin modul="Lembaga" submodul="Data Lembaga">
    <div class="card card-flush mb-2">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="fw-bold mb-2 text-gray-900">Lembaga</span>
                <span class="text-muted fw-semibold fs-7">Data Lembaga </span>
            </h3>
            <div class="card-toolbar">
                <a href="{{ route('institution.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Tambah Lembaga
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-4 col-sm-12">
                    <div class="form-group mb-5">
                        <select class="form-select form-select-lg rounded-4" data-control="select2"
                            data-placeholder="Silahkan pilih salah satu" name="tipe" id="tipe">
                            <option value="0">Semua Tipe</option>
                            @foreach ($datas as $data)
                                <option value="{{ $data->id }}">{{ $data->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-8 col-sm-12">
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
                        <th>Nama Lembaga</th>
                        <th>Alamat</th>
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
                var url_show = "{{ route('institution.show', ':id') }}";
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
                            data.tipe = $('#tipe').val();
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
                                let image = "{{ asset('/assets/images/kemenag.png') }}";

                                if (row.logo) {
                                    image = row.logo;
                                }
                                let html =
                                    `<div class='symbol symbol-circle symbol-50px overflow-hidden me-3'>
                                    <div class="symbol-label">
                                    <img src="` + image +
                                    `" alt="image" class="w-100">
                                </div></div><div class="d-flex flex-column">
                        <a href="` + image + `" class="text-gray-800 text-hover-primary mb-1">` +
                                    row.name + `</a>
                        <span>` + row.nsm + `</span>
                    </div>`;

                                // let html =
                                //     `<div class="text-gray-800 fw-bold text-hover-primary mb-1 fs-6">` +
                                //     row.name +
                                //     `</div>`;
                                return html;
                            },
                            className: "d-flex align-items-center",
                        },
                        {
                            render: function(data, type, row) {
                                let html =
                                    `<div class="text-gray-800 fw-bold mb-1 fs-6">` +
                                    row.address +
                                    `</div>`;
                                return html;
                            },
                            className: "text-start",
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
                        },
                        {
                            render: function(data, type, row) {
                                var html = "";

                                var url_edit = "{{ route('user.edit', ':id') }}";
                                url_edit = url_edit.replace(":id", row.id);

                                html =
                                    `<div class="d-flex justify-content-center">
                             <a href="` + url_edit +
                                    `" class="btn btn-info btn-icon btn-sm mx-1 rounded-3" data-bs-toggle="tooltip" data-bs-custom-class="tooltip-dark" data-bs-placement="top" title="Edit""><i class="fa-duotone fa-pen-to-square"></i></a>`;

                                html += `</div>`

                                return html
                            },
                            orderable: true,
                            searchable: false,
                        },
                    ],
                });

                const filterSearch = document.querySelector('[data-kt-filemanager-table-filter="search"]');
                filterSearch.addEventListener('keyup', function(e) {
                    $('#kt_datatable').DataTable().search(e.target.value).draw();
                });
            });

            $('#tipe').on('change', function() {
                $('#kt_datatable').DataTable().ajax.reload();
            });
        </script>
    @endslot
</x-admin>
