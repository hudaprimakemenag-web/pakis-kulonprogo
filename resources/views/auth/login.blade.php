<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <base href="" />
    <title>Pakis</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="shortcut icon" href="{{ asset('/assets/images/kemenag.ico') }}" />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap"
        rel="stylesheet">
    </link>
    <link href="{{ asset('/assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/css/custom.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/custom/fontawesome/css/all.min.css') }}" rel="stylesheet" type="text/css" />
</head>

<body id="kt_body" class="auth-bg bgi-size-cover bgi-attachment-fixed bgi-position-center"
    style="background-image: url('{{ asset('assets/media/patterns/header-bg.jpg') }}');background-position: center; background-size: cover;">

    <div class="d-flex flex-column flex-lg-row flex-column-fluid">
        <!--begin::Aside-->
        <div class="d-flex flex-lg-row-fluid">
            <!--begin::Content-->
            <div class="d-flex flex-column flex-center pb-0 pb-lg-10 p-10 w-100">
                <!--begin::Image-->
                <img class="theme-light-show mx-auto mw-100 w-150px w-lg-300px mb-10 mb-lg-20"
                    src="{{ asset('assets/media/illustrations/agency.png') }}" alt="" />

                <!--end::Image-->

                <!--begin::Title-->
                <h1 class="text-gray-800 fs-2qx fw-bold text-center mb-7">
                    Fast, Efficient and Productive
                </h1>
                <!--end::Title-->

                <!--begin::Text-->
                <div class="text-white fs-base text-center fw-semibold">
                    Pastikan data pesantren, guru PAI, dan TPQ Anda tercatat secara resmi untuk mendukung program
                    pembinaan dan pelayanan pendidikan keagamaan yang lebih baik.,
                </div>
                <!--end::Text-->
            </div>
            <!--end::Content-->
        </div>
        <!--begin::Aside-->

        <!--begin::Body-->
        <div class="d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end p-12">
            <!--begin::Wrapper-->
            <div class="bg-body d-flex flex-column flex-center rounded-4 w-md-600px p-10">
                <!--begin::Content-->
                <div class="d-flex flex-center flex-column align-items-stretch h-lg-100 w-md-400px">
                    <!--begin::Wrapper-->
                    <div class="d-flex flex-center flex-column flex-column-fluid pb-15 pb-lg-20">

                        <!--begin::Form-->
                        <form method="POST" action="" class="form w-100" novalidate="novalidate" id="formLogin">
                            <!--begin::Heading-->
                            <div class="text-center mb-11">
                                <!--begin::Title-->
                                <h1 class="text-gray-900 fw-bolder mb-3">
                                    Sign In
                                </h1>
                                <!--end::Title-->

                                <!--begin::Subtitle-->
                                <div class="text-gray-500 fw-semibold fs-6">
                                    Pendidikan Agama dan Keagamaan Islam
                                </div>
                                <!--end::Subtitle--->
                            </div>
                            <!--begin::Heading-->


                            @csrf

                            <!--begin::Input group--->
                            <div class="fv-row mb-8">
                                <!--begin::Email-->
                                <input type="text" placeholder="Username" name="nip" autocomplete="off"
                                    class="form-control bg-transparent" />
                                <!--end::Email-->
                            </div>

                            <!--end::Input group--->
                            <div class="fv-row mb-3">
                                <!--begin::Password-->
                                <input type="password" placeholder="Password" name="password" autocomplete="off"
                                    class="form-control bg-transparent" />
                                <!--end::Password-->
                            </div>
                            <!--end::Input group--->

                            <!--begin::Submit button-->
                            <div class="d-grid mb-10">
                                <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">

                                    <!--begin::Indicator label-->
                                    <span class="indicator-label">
                                        Login</span>
                                    <!--end::Indicator label-->

                                    <!--begin::Indicator progress-->
                                    <span class="indicator-progressd d-none">
                                        Please wait... <span
                                            class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                    </span>
                                    <!--end::Indicator progress--> </button>
                            </div>
                            <!--end::Submit button-->


                            <!--begin::Sign up-->
                            <div class="text-gray-500 text-center fw-semibold fs-6">
                                Belum memiliki akses?

                                <a href="#" class="link-primary">
                                    Sign up
                                </a>
                            </div>
                            <!--end::Sign up-->
                        </form>
                        <!--end::Form-->

                    </div>
                    <!--end::Wrapper-->

                    <!--begin::Footer-->
                    <div class=" d-flex flex-stack">
                        <!--begin::Languages-->
                        <div class="me-10">
                            <div class="d-flex align-items-center order-2 order-md-1">
                                <!--begin::Logo-->
                                <a href="https://kulonprogo.kemenag.go.id/">
                                    <img alt="Logo" src="{{ asset('/assets/images/kemenag.ico') }}"
                                        class="h-15px h-md-20px" />
                                </a>
                                <!--end::Logo image-->

                                <!--begin::Logo image-->
                                <span class="mx-5 fs-8 fw-semibold text-gray-900 pt-1"
                                    href="https://kulonprogo.kemenag.go.id/">
                                    &copy; 2025 Kemenag Kulon Progo
                                </span>
                                <!--end::Logo image-->
                            </div>

                        </div>
                        <!--end::Languages-->
                    </div>
                    <!--end::Footer-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Body-->
    </div>
    <!--end::Authentication - Sign-in--> </div>
    <!--end::Root-->
    <!--end::Main-->
</body>

<!--begin::Global Javascript Bundle(mandatory for all pages)-->
<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
<!--end::Global Javascript Bundle-->
<script>
    $('#formLogin').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: "{{ route('homePage.login') }}",
            type: "post",
            data: $("#formLogin").serialize(),
            dataType: "json",
            beforeSend: function() {
                let btn = $("#kt_sign_in_submit");
                btn.find(".indicator-label").addClass("d-none");
                btn.find(".indicator-progressd").removeClass("d-none").addClass("d-block");
            },
            success: function(res) {
                if (res.status) {
                    toastr.success(res.message);
                    window.location.href = res.redirect;
                } else {

                    toastr.warning(res.message);
                }
            },
            complete: function(data) {
                let btn = $("#kt_sign_in_submit");
                btn.find(".indicator-label").removeClass("d-none");
                btn.find(".indicator-progressd").removeClass("d-block").addClass("d-none");
            },
        });
    })
</script>
