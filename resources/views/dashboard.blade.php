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
                        onclick="assyncall()" id="tampilkan">
                        <span class="indicator-label">
                            Tampilkan
                        </span>
                        <span class="indicator-progressd d-none">
                            Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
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
        <div class="col-md-12 my-2">
            <div class="card card-flush">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-3 mb-1">Trend Nilai per Tahun Ajaran</span>

                    </h3>
                </div>
                <!--begin::Card body-->
                <div class="card-body">
                    <div id="wrapper_chart2" class="w-100">
                        <div id="barchart_statistik" class=""></div>
                    </div>
                </div>
                <!--end::Card body-->
            </div>
        </div>
        <div class="col-md-12 my-2">
            <div class="card card-flush">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-3 mb-1">Trend Nilai per Jenjang Pendidikan</span>

                    </h3>
                </div>
                <!--begin::Card body-->
                <div class="card-body">
                    <div id="wrapper_chart4" class="w-100">
                        <div id="barchart_statistik4" class=""></div>
                    </div>
                </div>
                <!--end::Card body-->
            </div>
        </div>
        <div class="col-md-12 my-2">
            <div class="card card-flush">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold fs-3 mb-1">Distribusi Nilai per Sekolah</span>

                    </h3>
                </div>
                <!--begin::Card body-->
                <div class="card-body scroll-y">
                    <div id="wrapper_chart3" class="w-100">
                        <div id="barchart_statistik3" class=""></div>
                    </div>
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
                    },
                });
                getTotal();
                grafik_1();
                grafik_2();
                grafik_3();
            })

            function assyncall() {
                getTotal();
                grafik_1();
                grafik_2();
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
                    beforeSend: function() {
                        let btn = $("#tampilkan");
                        btn.find(".indicator-label").addClass("d-none");
                        btn.find(".indicator-progressd").removeClass("d-none").addClass("d-block");
                    },
                    success: function(result) {
                        $(".totalGuru").text(result.data.totalGuru);
                        $(".nilaiTertinggi").text(result.data.rataTertinggi);
                        $(".totalSekolah").text(result.data.totalSekolah);
                    },
                    complete: function(data) {
                        let btn = $("#tampilkan");
                        btn.find(".indicator-label").removeClass("d-none");
                        btn.find(".indicator-progressd").removeClass("d-block").addClass("d-none");
                    },
                });
            }

            const grafik_1 = (data) => (new Promise((resolve, reject) => {
                var url_show =
                    "{{ route('dashboard.show', ':id') }}";
                url_show = url_show.replace(':id', 1);

                $.ajax({
                    url: url_show,
                    type: "GET",
                    data: {
                        jenis: 4,
                        _token: "{{ csrf_token() }}",
                        tahunAjaran: $("[name=tahunAjaran]").val(),
                        semester: $("[name=semester]").val(),
                        sekolah: $("[name=sekolah]").val(),
                    },
                    dataType: "JSON",
                    success: function(res) {
                        var tahun = [];
                        var series = [];
                        $.each(res.data, function(i, val) {
                            tahun.push(val.tahun_anggaran);
                            series.push(val.rata_rata_dari_rata_rata);
                        })

                        $('#barchart_statistik').remove(); // this is my <canvas> element
                        $('#wrapper_chart2').append(
                            '<div id="barchart_statistik" class="w-100" style="height: 500px;"></div>'
                        );

                        var element = document.getElementById('barchart_statistik');

                        if (!element) {
                            return;
                        }


                        var height = parseInt(KTUtil.css(element, 'height'));
                        var labelColor = KTUtil.getCssVariableValue('--kt-gray-500');
                        var borderColor = KTUtil.getCssVariableValue('--kt-gray-200');
                        var baseColor = KTUtil.getCssVariableValue('--kt-primary');
                        var baseLightColor = KTUtil.getCssVariableValue('--kt-primary-light');
                        var secondaryColor = KTUtil.getCssVariableValue('--kt-info');

                        var options = {
                            series: [{
                                name: 'Rata-rata Nilai',
                                data: series
                            }],
                            chart: {
                                type: 'line',
                                height: 500,
                            },
                            plotOptions: {
                                bar: {
                                    horizontal: false,
                                    dataLabels: {
                                        total: {
                                            enabled: true,
                                            offsetX: 0,
                                            style: {
                                                fontSize: '13px',
                                                fontWeight: 900
                                            }
                                        }
                                    }
                                },
                            },
                            states: {
                                normal: {
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                },
                                hover: {
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                },
                                active: {
                                    allowMultipleDataPointsSelection: false,
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                }
                            },
                            xaxis: {
                                categories: tahun,
                                labels: {
                                    formatter: function(val) {
                                        return val
                                    },
                                    style: {
                                        colors: 'var(--bs-body-color)'
                                    }
                                }
                            },
                            yaxis: {
                                title: {
                                    text: undefined
                                },
                                labels: {
                                    style: {
                                        colors: 'var(--bs-body-color)'
                                    }
                                }
                            },
                            tooltip: {
                                y: {
                                    formatter: function(val) {
                                        return val
                                    }
                                }
                            },
                            colors: ["#304758"],
                            fill: {
                                opacity: 1
                            },
                            dataLabels: {
                                enabled: true,
                                offsetX: -6,
                                style: {
                                    fontSize: '12px',
                                    colors: ['#fff']
                                }
                            },
                            legend: {
                                show: false
                            },
                        };

                        var chart = new ApexCharts(element, options);
                        chart.render();
                    }
                });
            }));

            const grafik_2 = (data) => (new Promise((resolve, reject) => {
                var url_show =
                    "{{ route('dashboard.show', ':id') }}";
                url_show = url_show.replace(':id', 1);

                $.ajax({
                    url: url_show,
                    type: "GET",
                    data: {
                        jenis: 5,
                        _token: "{{ csrf_token() }}",
                        tahunAjaran: $("[name=tahunAjaran]").val(),
                        semester: $("[name=semester]").val(),
                        sekolah: $("[name=sekolah]").val(),
                    },
                    dataType: "JSON",
                    success: function(res) {
                        var tahun = [];
                        var series = [];
                        $.each(res.data, function(i, val) {
                            tahun.push(val.nama_sekolah);
                            series.push(val.rata_rata_dari_rata_rata);
                        })

                        $('#barchart_statistik3').remove(); // this is my <canvas> element
                        $('#wrapper_chart3').append(
                            '<div id="barchart_statistik3" class="w-100" style="height: 500px;"></div>'
                        );

                        var element = document.getElementById('barchart_statistik3');

                        if (!element) {
                            return;
                        }


                        var height = parseInt(KTUtil.css(element, 'height'));
                        var labelColor = KTUtil.getCssVariableValue('--kt-gray-500');
                        var borderColor = KTUtil.getCssVariableValue('--kt-gray-200');
                        var baseColor = KTUtil.getCssVariableValue('--kt-primary');
                        var baseLightColor = KTUtil.getCssVariableValue('--kt-primary-light');
                        var secondaryColor = KTUtil.getCssVariableValue('--kt-info');

                        var options = {
                            series: [{
                                name: 'Rata-rata Nilai',
                                data: series
                            }],
                            chart: {
                                type: 'bar',
                                height: 500,
                            },
                            plotOptions: {
                                bar: {
                                    horizontal: false,
                                    dataLabels: {
                                        total: {
                                            enabled: true,
                                            offsetX: 0,
                                            style: {
                                                fontSize: '13px',
                                                fontWeight: 900
                                            }
                                        }
                                    }
                                },
                            },
                            states: {
                                normal: {
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                },
                                hover: {
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                },
                                active: {
                                    allowMultipleDataPointsSelection: false,
                                    filter: {
                                        type: 'none',
                                        value: 0
                                    }
                                }
                            },
                            xaxis: {
                                categories: tahun,
                                labels: {
                                    formatter: function(val) {
                                        return val
                                    },
                                    style: {
                                        colors: 'var(--bs-body-color)'
                                    }
                                }
                            },
                            yaxis: {
                                title: {
                                    text: undefined
                                },
                                labels: {
                                    style: {
                                        colors: 'var(--bs-body-color)'
                                    }
                                }
                            },
                            tooltip: {
                                y: {
                                    formatter: function(val) {
                                        return val
                                    }
                                }
                            },
                            colors: ["#304758"],
                            fill: {
                                opacity: 1
                            },
                            dataLabels: {
                                enabled: false,
                                offsetX: -6,
                                style: {
                                    fontSize: '12px',
                                    colors: ['#fff']
                                }
                            },
                            stroke: {
                                curve: 'smooth'
                            },
                            legend: {
                                show: false
                            },
                        };

                        var chart = new ApexCharts(element, options);
                        chart.render();
                    }
                });
            }));

            const grafik_3 = (data) => (new Promise((resolve, reject) => {
                var url_show =
                    "{{ route('dashboard.show', ':id') }}";
                url_show = url_show.replace(':id', 1);

                $.ajax({
                    url: url_show,
                    type: "GET",
                    data: {
                        jenis: 6,
                        _token: "{{ csrf_token() }}",
                        tahunAjaran: $("[name=tahunAjaran]").val(),
                        semester: $("[name=semester]").val(),
                        sekolah: $("[name=sekolah]").val(),
                    },
                    dataType: "JSON",
                    success: function(res) {
                        console.log(res);
                        var tahun = [];
                        var series = [];
                        $.each(res.data, function(i, val) {
                            tahun.push(val.name);
                        })

                        $('#barchart_statistik4').remove(); // this is my <canvas> element
                        $('#wrapper_chart4').append(
                            '<div id="barchart_statistik4" class="w-100" style="height: 500px;"></div>'
                        );

                        var element = document.getElementById('barchart_statistik4');

                        if (!element) {
                            return;
                        }

                        var height = parseInt(KTUtil.css(element, 'height'));
                        var labelColor = KTUtil.getCssVariableValue('--kt-gray-500');
                        var borderColor = KTUtil.getCssVariableValue('--kt-gray-200');
                        var baseColor = KTUtil.getCssVariableValue('--kt-primary');
                        var baseLightColor = KTUtil.getCssVariableValue('--kt-primary-light');
                        var secondaryColor = KTUtil.getCssVariableValue('--kt-info');

                        var options = {
                            series: res.data.data,
                            chart: {
                                height: 500,
                                type: 'line',
                                dropShadow: {
                                    enabled: true,
                                    color: '#000',
                                    top: 18,
                                    left: 7,
                                    blur: 10,
                                    opacity: 0.5
                                },
                                zoom: {
                                    enabled: false
                                },
                                toolbar: {
                                    show: false
                                }
                            },
                            dataLabels: {
                                enabled: true,
                            },
                            stroke: {
                                curve: 'smooth'
                            },
                            grid: {
                                borderColor: '#e7e7e7',
                                row: {
                                    colors: ['#f3f3f3',
                                        'transparent'
                                    ], // takes an array which will be repeated on columns
                                    opacity: 0.5
                                },
                            },
                            markers: {
                                size: 1
                            },
                            xaxis: {
                                categories: res.data.tahun,
                                title: {
                                    text: 'Tahun Ajaran'
                                }
                            },
                            yaxis: {
                                title: {
                                    text: 'Rata-rata Nilai'
                                },
                            },
                            legend: {
                                position: 'top',
                                horizontalAlign: 'right',
                                floating: true,
                                offsetY: -25,
                                offsetX: -5
                            }
                        };

                        var chart = new ApexCharts(element, options);
                        chart.render();
                    }
                });
            }));
        </script>
    @endslot
</x-admin>
