<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <base href="" />
    <title>Raport Pendidikan Agama Islam</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="shortcut icon" href="{{ asset('/assets/images/kemenag.ico') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="{{ asset('/assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/css/custom.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/custom/fontawesome/css/all.min.css') }}" rel="stylesheet" type="text/css" />

    {{ $styles }}
</head>

<body id="kt_body" data-bs-spy="scroll" data-bs-target="#kt_landing_menu" class="bg-body position-relative">


    <!--begin::Main-->
    <!--begin::Root-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Header Section-->
        <div class="mb-0" id="home">
            <!--begin::Wrapper-->
            <div class="bgi-no-repeat bgi-size-contain bgi-position-x-center bgi-position-y-bottom landing-dark-bg-green"
                style="background-image: url('{{ asset('assets/images/bg-batik-pattern.webp') }}');">
                <!--begin::Header-->
                <div class="landing-header" data-kt-sticky="true" data-kt-sticky-name="landing-header"
                    data-kt-sticky-offset="{default: '200px', lg: '300px'}">

                    <!--begin::Container-->
                    <div class="container">
                        <!--begin::Wrapper-->
                        <div class="d-flex align-items-center justify-content-between">
                            <!--begin::Logo-->
                            <div class="d-flex align-items-center flex-equal">
                                <!--begin::Mobile menu toggle-->
                                <button class="btn btn-icon btn-active-color-primary me-3 d-flex d-lg-none"
                                    id="kt_landing_menu_toggle">
                                    <i class="ki-duotone ki-abstract-14 fs-2hx"><span class="path1"></span><span
                                            class="path2"></span></i> </button>
                                <!--end::Mobile menu toggle-->

                                <!--begin::Logo image-->
                                <a href="{{ route('homePage.index') }}">
                                    <img alt="Logo" src="{{ asset('assets/images/group_1.svg') }}"
                                        class="logo-default h-25px h-lg-60px" />
                                    <img alt="Logo" src="{{ asset('assets/images/group_2.svg') }}"
                                        class="logo-sticky h-25px h-lg-60px" />
                                </a>
                                <!--end::Logo image-->
                            </div>
                            <!--end::Logo-->

                            <!--begin::Menu wrapper-->
                            <div class="d-lg-block" id="kt_header_nav_wrapper">
                                <div class="d-lg-block p-5 p-lg-0" data-kt-drawer="true"
                                    data-kt-drawer-name="landing-menu"
                                    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
                                    data-kt-drawer-width="200px" data-kt-drawer-direction="start"
                                    data-kt-drawer-toggle="#kt_landing_menu_toggle" data-kt-swapper="true"
                                    data-kt-swapper-mode="prepend"
                                    data-kt-swapper-parent="{default: '#kt_body', lg: '#kt_header_nav_wrapper'}">

                                    <!--begin::Menu-->
                                    <div class="menu menu-column flex-nowrap menu-rounded menu-lg-row menu-title-gray-600 menu-state-title-primary nav nav-flush fs-5 fw-semibold"
                                        id="kt_landing_menu">
                                        <!--begin::Menu item-->
                                        <div class="menu-item">
                                            <!--begin::Menu link-->
                                            <a class="menu-link nav-link active py-3 px-4 px-xxl-6" href="#kt_body"
                                                data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">
                                                Panduan Aplikasi </a>
                                            <!--end::Menu link-->
                                        </div>
                                        <!--end::Menu item-->
                                    </div>
                                    <!--end::Menu-->
                                </div>
                            </div>
                            <!--end::Menu wrapper-->

                            <!--begin::Toolbar-->
                            <div class="flex-equal text-end ms-1">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#kt_modal_login"
                                    class="btn btn-success rounded-pill"><i
                                        class="fa-solid fa-right-to-bracket"></i>Login</a>
                            </div>
                            <!--end::Toolbar-->
                        </div>
                        <!--end::Wrapper-->
                    </div>
                    <!--end::Container-->
                </div>
                <!--end::Header-->


                <!--begin::Landing hero-->
                <div class="d-flex flex-column flex-center w-100 min-h-350px min-h-lg-500px px-9">
                    <!--begin::Heading-->
                    <div class="text-center mb-5 mb-lg-10 py-10 py-lg-20">
                        <!--begin::Title-->
                        <h2 class="text-white lh-base fw-bold fs-2x fs-lg-3x mb-15">
                            Pendataan Nilai PAI <span
                                style="background: linear-gradient(to right, #12CE5D 0%, #FFD80C 100%);-webkit-background-clip: text;-webkit-text-fill-color: transparent;">
                                <span id="kt_landing_hero_text">Lebih Cepat & Akurat</span>
                            </span>
                        </h2>
                        <h7 class="text-white lh-base fw-bold fs-2x fs-lg-2x">
                            Kelola nilai rapor Pendidikan Agama Islam dengan sistem digital <br>yang mudah digunakan,
                            terverifikasi, dan siap pakai untuk evaluasi pembelajaran.
                        </h7>
                        <!--end::Title-->

                        <div class="mt-6">
                            <!--begin::Action-->
                            <a href="#" data-bs-toggle="modal" data-bs-target="#kt_modal_create_app"
                                class="btn btn-primary btn-shadow border border-white border-4 px-13 rounded-pill fw-boldest my-5 my-lg-10">
                                <span class="fs-1 fw-boldest text-white p-6">Tambah Sekarang</span>
                            </a>
                            <!--end::Action-->
                        </div>
                    </div>
                    <!--end::Heading-->
                </div>
                <!--end::Landing hero-->
            </div>
            <!--end::Wrapper-->

            <!--begin::Curve bottom-->
            <div class="landing-curve landing-dark mb-10 mb-lg-20">
                <svg viewBox="15 12 1470 48" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="hijauCustom" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#31B057" />
                            <stop offset="100%" stop-color="#31B057" />
                        </linearGradient>
                    </defs>

                    <path
                        d="M0 11C3.93573 11.3356 7.85984 11.6689 11.7725 12H1488.16C1492.1 11.6689 1496.04 11.3356 1500 11V12H1488.16C913.668 60.3476 586.282 60.6117 11.7725 12H0V11Z"
                        fill="url(#hijauCustom)" />
                </svg>



            </div>
            <!--end::Curve bottom-->
        </div>
        <!--end::Header Section-->

        <!--begin::How It Works Section-->
        <div class="mb-n10 mb-lg-n20 z-index-2">
            <!--begin::Container-->
            <div class="container">
                <!--begin::Heading-->
                <div class="text-center mb-17">
                    <!--begin::Title-->
                    <h3 class="fs-2hx text-gray-900 mb-5" id="how-it-works"
                        data-kt-scroll-offset="{default: 100, lg: 150}">Manfaat Bagi Pengguna</h3>
                    <!--end::Title-->

                    <!--begin::Text-->
                    <div class="fs-5 text-muted fw-bold">
                        Aplikasi ini hadir untuk mempermudah pendataan nilai rapor Pendidikan Agama Islam secara
                        cepat,<br>
                        akurat, dan terintegrasi — membantu guru, sekolah, dan instansi terkait dalam mengelola data<br>
                        dengan efisien, transparan, dan siap digunakan untuk meningkatkan mutu pembelajaran
                    </div>
                    <!--end::Text-->
                </div>
                <!--end::Heading-->

                <!--begin::Row-->
                <div class="row w-100 gy-10 mb-md-20">
                    <!--begin::Col-->
                    <div class="col-md-6 px-5">
                        <!--begin::Story-->
                        <div class="card card-xl-stretch mb-5 mb-xl-8 shadow-sm">
                            <div class="card-body pt-5 border text-hover-scale">
                                <div class="text-center mb-10 mb-md-0">
                                    <!--begin::Illustration-->
                                    <img src="/metronic8/demo2/assets/media/illustrations/sigma-1/2.png"
                                        class="mh-125px mb-9" alt="" />
                                    <!--end::Illustration-->

                                    <!--begin::Heading-->
                                    <div class="d-flex flex-center mb-5">
                                        <!--begin::Badge-->
                                        <span
                                            class="badge badge-circle badge-light-success fw-bold p-5 me-3 fs-3">1</span>
                                        <!--end::Badge-->

                                        <!--begin::Title-->
                                        <div class="fs-5 fs-lg-3 fw-bold text-gray-900">
                                            Guru PAI </div>
                                        <!--end::Title-->
                                    </div>
                                    <!--end::Heading-->

                                    <!--begin::Description-->
                                    <div class="fw-semibold fs-6 fs-lg-4 text-muted">

                                        Hemat waktu, <br>fokus pada pembelajaran
                                    </div>
                                    <!--end::Description-->
                                </div>
                            </div>
                        </div>

                        <!--end::Story-->



                    </div>
                    <!--end::Col-->

                    <!--begin::Col-->
                    <div class="col-md-6 px-5">
                        <!--begin::Story-->
                        <div class="card card-xl-stretch mb-5 mb-xl-8 shadow-sm">
                            <div class="card-body pt-5 border text-hover-scale">
                                <div class="text-center mb-10 mb-md-0">
                                    <!--begin::Illustration-->
                                    <img src="/metronic8/demo2/assets/media/illustrations/sigma-1/8.png"
                                        class="mh-125px mb-9" alt="" />
                                    <!--end::Illustration-->

                                    <!--begin::Heading-->
                                    <div class="d-flex flex-center mb-5">
                                        <!--begin::Badge-->
                                        <span
                                            class="badge badge-circle badge-light-success fw-bold p-5 me-3 fs-3">2</span>
                                        <!--end::Badge-->

                                        <!--begin::Title-->
                                        <div class="fs-5 fs-lg-3 fw-bold text-gray-900">
                                            Kemenag </div>
                                        <!--end::Title-->
                                    </div>
                                    <!--end::Heading-->

                                    <!--begin::Description-->
                                    <div class="fw-semibold fs-6 fs-lg-4 text-muted">

                                        Akses laporan terpusat <br> untuk monitoring kualitas pendidikan
                                    </div>
                                    <!--end::Description-->
                                </div>
                            </div>
                        </div>
                        <!--end::Story-->
                    </div>
                    <!--end::Col-->

                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::How It Works Section-->

        <!--begin::Footer Section-->
        <div class="mb-0">
            <!--begin::Wrapper-->
            <div class="landing-dark-color-green">
                <!--begin::Container-->
                <div class="container">
                    <!--begin::Wrapper-->
                    <div class="d-flex flex-column flex-md-row flex-stack py-7 py-lg-5">
                        <!--begin::Copyright-->
                        <div class="d-flex align-items-center order-2 order-md-1">
                            <!--begin::Logo-->
                            <a href="/metronic8/demo2/landing.html">
                                <img alt="Logo" src="{{ asset('/assets/images/kemenag.ico') }}"
                                    class="h-15px h-md-20px" />
                            </a>
                            <!--end::Logo image-->

                            <!--begin::Logo image-->
                            <span class="mx-5 fs-6 fw-semibold text-white pt-1"
                                href="https://kulonprogo.kemenag.go.id/">
                                &copy; 2025 Kemenag Kulon Progo
                            </span>
                            <!--end::Logo image-->
                        </div>
                        <!--end::Copyright-->

                        <!--begin::Menu-->
                        <ul
                            class="menu menu-gray-600 menu-hover-primary fw-semibold fs-6 fs-md-5 order-1 mb-5 mb-md-0">
                            <li class="menu-item">
                                <a href="https://kulonprogo.kemenag.go.id/" target="_blank"
                                    class="menu-link px-2 text-white">Kemenag Kulon Progo</a>
                            </li>
                        </ul>
                        <!--end::Menu-->
                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end::Container-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Footer Section-->

        <!--begin::Scrolltop-->
        <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
            <i class="fa-solid fa-up"></i>
        </div>
        <!--end::Scrolltop-->
    </div>
    <!--end::Root-->
    <!--end::Main-->

    <!--begin::Scrolltop-->
    <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
        <i class="ki-duotone ki-arrow-up"><span class="path1"></span><span class="path2"></span></i>
    </div>
    <!--end::Scrolltop-->

    <div class="modal fade" id="kt_modal_create_app" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-900px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <!--begin::Modal title-->
                    <h2><i class="fa-regular fa-file-chart-column fs-2x text-success"></i> Tambah Nilai Rapor PAI</h2>
                    <!--end::Modal title-->

                    <!--begin::Close-->
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark fs-1"></i>
                    </div>
                    <!--end::Close-->
                </div>
                <!--end::Modal header-->

                <!--begin::Modal body-->
                <div class="modal-body py-lg-10 px-lg-10">
                    <form class="form fv-plugins-bootstrap5 fv-plugins-framework" method="POST" action=""
                        enctype="multipart/form-data" id="postForm">
                        @csrf
                        <div class="w-100">
                            <div class="fv-row mb-10 fv-plugins-icon-container fv-plugins-bootstrap5-row-invalid">
                                <div class="mb-7">
                                    <label class="d-flex align-items-center fs-5 fw-semibold mb-2">
                                        <span class="required text-gray-800">Nama Guru PAI</span>
                                    </label>
                                    <input type="text" class="form-control form-control-lg" name="teacher_name"
                                        placeholder="" value="">
                                </div>
                                <div class="mb-7">
                                    <label class="d-flex align-items-center fs-5 fw-semibold mb-2">
                                        <span class="required text-gray-800">Sekolah</span>
                                    </label>
                                    <select class="form-select school" data-control="select2"
                                        data-placeholder="Select an option" name="school_id">
                                        <option value="">Pilih Sekolah</option>
                                    </select>
                                </div>
                                <div class="mb-7">
                                    <label class="d-flex align-items-center fs-5 fw-semibold mb-2">
                                        <span class="required text-gray-800">Nilai Rata-Rata PAI</span>
                                    </label>
                                    <input type="number" class="form-control form-control-lg" name="average_score"
                                        placeholder="" value="">
                                    <div class="fs-8 text-muted">Rata-rata nilai PAI dari selurruh siswa di sekolah
                                        ini</div>
                                </div>
                            </div>
                            <div class="mb-7">
                                <label class="d-flex align-items-center fs-5 fw-semibold mb-2">
                                    <span class="required text-gray-800">Jumlah siswa yang memperoleh nilai lebih
                                        dari 80</span>
                                </label>
                                <input type="number" class="form-control form-control-lg" name="score_above_count"
                                    placeholder="" value="">
                            </div>
                            <div class="mb-7">
                                <label class="d-flex align-items-center fs-5 fw-semibold mb-2">
                                    <span class="required text-gray-800">Upload Data Nilai</span>
                                </label>
                                <input type="file" class="form-control form-control-lg" name="link"
                                    placeholder="" value="" accept=".xls,.xlsx">
                                <div class="fs-8 text-muted">Ukuran maksimal adalah 5 MB dan file yang
                                    diterima
                                    adalah .xls,
                                    .xlsx
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-lg btn-primary" id="simpan">
                                    <span class="indicator-label">
                                        Simpan
                                    </span>
                                    <span class="indicator-progressd d-none">
                                        Please wait... <span
                                            class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                    </span>
                                </button>
                            </div>
                        </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    </div>

    <div class="modal fade" id="kt_modal_login" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header">
                    <!--begin::Modal title-->
                    <h2>Login</h2>
                    <!--end::Modal title-->

                    <!--begin::Close-->
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark fs-1"></i>
                    </div>
                    <!--end::Close-->
                </div>
                <!--end::Modal header-->

                <!--begin::Modal body-->
                <div class="modal-body py-lg-10 px-lg-10">
                    <form class="form fv-plugins-bootstrap fv-plugins-framework mt-5" method="POST" action=""
                        enctype="multipart/form-data" id="postForm">
                        @csrf
                        <div class="fv-row mb-8 fv-plugins-icon-container">
                            <!--begin::Email-->
                            <input type="text" placeholder="NIP" name="nip" autocomplete="off"
                                class="form-control bg-transparent">
                            <!--end::Email-->
                            <div
                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                            </div>
                        </div>
                        <div class="fv-row mb-8 fv-plugins-icon-container">
                            <!--begin::Password-->
                            <input type="password" placeholder="Password" name="password" autocomplete="off"
                                class="form-control bg-transparent">
                            <!--end::Password-->
                            <div
                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                            </div>
                        </div>

                        <div class="d-grid mb-10">
                            <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">

                                <!--begin::Indicator label-->
                                <span class="indicator-label">
                                    Login</span>
                                <!--end::Indicator label-->

                                <!--begin::Indicator progress-->
                                <span class="indicator-progress">
                                    Please wait... <span
                                        class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                                <!--end::Indicator progress--> </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!--begin::Javascript-->
    <script>
        var hostUrl = "/metronic8/demo2/assets/";
    </script>

    <!--begin::Global Javascript Bundle(mandatory for all pages)-->
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
    <!--end::Global Javascript Bundle-->

    <!--begin::Vendors Javascript(used for this page only)-->
    <script src="{{ asset('assets/plugins/custom/fslightbox/fslightbox.bundle.js') }}"></script>
    <script src="{{ asset('assets/plugins/custom/typedjs/typedjs.bundle.js') }}"></script>
    <!--end::Vendors Javascript-->

    <!--begin::Custom Javascript(used for this page only)-->
    <script src="{{ asset('assets/js/custom/landing.js') }}"></script>
    <script src="{{ asset('assets/js/custom/pages/pricing/general.js') }}"></script>
    <!--end::Custom Javascript-->
    <script>
        $(document).ready(function() {
            console.log("Document is ready!");
            var url_show = "{{ route('homePage.getSekolah') }}";

            $.ajax({
                url: url_show,
                type: "GET",
                success: function(result) {
                    console.log(result);
                    console.log("sini")
                    let html = "<option>Pilih salah satu</option>";
                    $.each(result.data, function(i, val) {
                        html += `<option value="${val.id}">${val.name}</option>`;
                    })
                    $("[name=school_id]").html(html)
                }
            });
        })

        $('#postForm').on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData();
            formData.append('school_id', $('select[name="school_id"]').val());
            formData.append('teacher_name', $('input[name="teacher_name"').val());
            formData.append('average_score', $('input[name="average_score"').val());
            formData.append('score_above_count', $('input[name="score_above_count"').val());
            formData.append('link', $('input[type=file]')[0].files[0]);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url: "{{ route('homePage.save') }}",
                type: "POST",
                data: formData,
                contentType: false, // NEEDED, DON'T OMIT THIS (requires jQuery 1.6+)
                processData: false,
                beforeSend: function() {
                    let btn = $("#simpan");
                    btn.prop("disabled", true);
                    btn.find(".indicator-label").addClass("d-none");
                    btn.find(".indicator-progressd").removeClass("d-none").addClass("d-block");
                },
                dataType: "json",
                success: function(res) {
                    Swal.fire({
                        text: res.message,
                        icon: "success",
                        confirmButtonText: "Ok",
                        customClass: {
                            confirmButton: "btn btn-primary"
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload(); // reload halaman
                        }
                    });
                },
                complete: function(data) {
                    let btn = $("#simpan");
                    btn.prop("disabled", false);
                    btn.find(".indicator-label").removeClass("d-none");
                    btn.find(".indicator-progressd").removeClass("d-block").addClass("d-none");
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let messages = [];

                        $.each(errors, function(key, val) {
                            messages.push(val[0]); // ambil pesan error pertama dari tiap field
                        });

                        Swal.fire({
                            title: "Validasi Gagal",
                            html: messages.join("<br>"),
                            icon: "error",
                            confirmButtonText: "Ok",
                            customClass: {
                                confirmButton: "btn btn-danger"
                            }
                        });
                    } else {
                        Swal.fire({
                            text: "Terjadi kesalahan server. Silakan coba lagi.",
                            icon: "error",
                            confirmButtonText: "Ok",
                            customClass: {
                                confirmButton: "btn btn-danger"
                            }
                        });
                    }
                }
            });
        })

        $('#postLogin').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('homePage.login') }}",
                type: "post",
                data: $("#postLogin").serialize(),
                // beforeSend: function() {
                //     KTApp.showPageLoading();
                // },
                dataType: "json",
                success: function(res) {
                    if (res.status) {
                        toastr.success(res.message);
                        window.location.href = res.redirect;
                    } else {
                        let message = "";
                        $.each(res.message, function(i, val) {
                            message += val[0] + ", ";
                        })
                        toastr.warning(message);
                    }
                },
                // complete: function(data) {
                //     KTApp.hidePageLoading();
                //     loadingEl.remove();
                // }
            });
        })
    </script>
    <!--end::Javascript-->
</body>

</html>
