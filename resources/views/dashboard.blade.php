<x-admin modul="Dashboard" submodul="Jenis">
    <div class="row">
        <div class="col-md-4 my-2">
            <div class="card" onclick="getInfo(1)" style="cursor: pointer;">
                <div class="card-body">
                    <div class="me-md-2">
                        <!--begin::Statistics-->
                        <div class="d-flex mb-2">
                            <span class="fs-2hx fw-bold text-success me-2 lh-1 ls-n2 jumlahAgenda"></span>

                        </div>
                        <!--end::Statistics-->

                        <!--begin::Description-->
                        <span class="fs-6 fw-semibold text-gray-500">Agenda Mendatang</span>
                        <!--end::Description-->
                    </div>
                    {{-- <a href="javascript:void(0)" class="btn btn-primary" onclick="getInfo(1)">Lihat Detail</a> --}}
                </div>
            </div>
        </div>
        <div class="col-md-2 my-2">
            <div class="card">
                <div class="card-body">
                    <div class="me-md-2">
                        <div class="d-flex mb-2">
                            <span class="fs-2hx fw-bold text-success me-2 lh-1 ls-n2 jumlahPontren"></span>
                        </div>
                        <span class="fs-6 fw-semibold text-gray-500">Total Pontren</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 my-2">
            <div class="card">
                <div class="card-body">
                    <div class="me-md-2">
                        <div class="d-flex mb-2">
                            <span class="fs-2hx fw-bold text-success me-2 lh-1 ls-n2 jumlahMDT"></span>
                        </div>
                        <span class="fs-6 fw-semibold text-gray-500">Total MDT</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 my-2">
            <div class="card">
                <div class="card-body">
                    <div class="me-md-2">
                        <div class="d-flex mb-2">
                            <span class="fs-2hx fw-bold text-success me-2 lh-1 ls-n2 jumlahLPQ"></span>
                        </div>
                        <span class="fs-6 fw-semibold text-gray-500">Total LPQ</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 my-2">
            <div class="card">
                <div class="card-body">
                    <div class="me-md-2">
                        <div class="d-flex mb-2">
                            <span class="fs-2hx fw-bold text-success me-2 lh-1 ls-n2 jumlahPKPPS"></span>
                        </div>
                        <span class="fs-6 fw-semibold text-gray-500">Total PKPPS</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @slot('scripts')
        <script>
            $(function() {
                // Initialize any JavaScript components or plugins here
                console.log('Dashboard page loaded');
                getInfo();
                getTotal();
            });

            function formatTanggalIndo(tanggal) {
                return new Date(tanggal).toLocaleDateString("id-ID", {
                    day: "numeric",
                    month: "long",
                    year: "numeric"
                });
            }

            function getInfo(param) {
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
                        $('.jumlahAgenda').text(response.length);
                        if (param) {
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
                        }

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

            function getTotal() {
                var url_show = "{{ route('dashboard.show', ':id') }}";
                url_show = url_show.replace(":id", 1);
                //ajax show info
                $.ajax({
                    type: "GET",
                    url: url_show,
                    data: {
                        jenis: 7,
                    },
                    success: function(response) {
                        console.log(response);
                        response.data.forEach(function(item) {
                            if (item.nama == 'Pontren') {
                                $('.jumlahPontren').text(item.total);
                            } else if (item.nama == 'MDT') {
                                $('.jumlahMDT').text(item.total);
                            } else if (item.nama == 'LPQ') {
                                $('.jumlahLPQ').text(item.total);
                            } else if (item.nama == 'PKPPS') {
                                $('.jumlahPKPPS').text(item.total);
                            }
                        });

                    },
                });

            }
        </script>
    @endslot
</x-admin>
