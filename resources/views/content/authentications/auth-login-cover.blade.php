@php
    $customizerHidden = 'customizer-hide';
    $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Login')

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/spinkit/spinkit.scss', 'resources/assets/vendor/libs/toastr/toastr.scss', 'resources/assets/vendor/libs/@form-validation/form-validation.scss'])
@endsection

@section('page-style')
    @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection


@section('page-script')
    @vite(['resources/assets/js/pages-auth.js'])
@endsection

@section('content')
    <div class="authentication-wrapper authentication-cover">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="app-brand auth-cover-brand">
            <span class="app-brand-logo demo">@include('_partials.macros', ['height' => 20, 'withbg' => 'fill: #fff;'])</span>
            <span class="app-brand-text demo text-heading fw-bold">{{ config('variables.templateName') }}</span>
        </a>
        <!-- /Logo -->
        <div class="authentication-inner row m-0">
            <!-- /Left Text -->
            <div class="d-none d-lg-flex col-lg-8 p-0">
                <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
                    <img src="{{ asset('assets/img/illustrations/auth-login-illustration-' . $configData['style'] . '.png') }}"
                        alt="auth-login-cover" class="my-5 auth-illustration"
                        data-app-light-img="illustrations/auth-login-illustration-light.png"
                        data-app-dark-img="illustrations/auth-login-illustration-dark.png">

                    <img src="{{ asset('assets/img/illustrations/bg-shape-image-' . $configData['style'] . '.png') }}"
                        alt="auth-login-cover" class="platform-bg"
                        data-app-light-img="illustrations/bg-shape-image-light.png"
                        data-app-dark-img="illustrations/bg-shape-image-dark.png">
                </div>
            </div>
            <!-- /Left Text -->

            <!-- Login -->
            <div class="d-flex col-12 col-lg-4 align-items-center authentication-bg p-sm-12 p-6">
                <form action="#" method="post" id="formLogin">
                    @csrf
                    <div class="w-px-400 mx-auto mt-12 pt-5">
                        <h4 class="mb-1">Welcome to {{ config('variables.templateName') }}! 👋</h4>
                        <p class="mb-6">Please sign-in to your account</p>

                        <div class="mb-6">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Username"
                                autofocus>
                        </div>
                        <div class="mb-6 form-password-toggle">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" class="form-control" name="password"
                                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                    aria-describedby="password" />
                            </div>
                        </div>
                        <button class="btn btn-primary d-grid w-100" type="submit" onclick="login()" id="loginBtn">
                            <div class="sk-chase sk-secondary" id="loadingSpinner" style="display: none">
                                <div class="sk-chase-dot"></div>
                                <div class="sk-chase-dot"></div>
                                <div class="sk-chase-dot"></div>
                                <div class="sk-chase-dot"></div>
                                <div class="sk-chase-dot"></div>
                                <div class="sk-chase-dot"></div>
                            </div>
                            <span id="SignInText">Sign in</span>
                        </button>
                    </div>
                </form>
            </div>
            <!-- /Login -->
        </div>
    </div>
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/toastr/toastr.js', 'resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js'])

    <script>
        function login() {
            $('#formLogin').submit(function(event) {
                $('#loadingSpinner').show();
                $('#SignInText').hide();
                $('#loginBtn').prop('disabled', true);
                event.preventDefault();
                let username = $('#username').val();
                let password = $('#password').val();

                axios.post("{{ route('login-auth') }}", {
                    username,
                    password,
                    apkVersion: '7.0.2'
                }, {
                    withCredentials: true,
                    headers: {
                        'CKTApiKey': 'Ckt!@#2023',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(response => {
                    if (response.data.success) {
                        toastr.success('Login berhasil!');
                        const intendedUrl = getCookie('intended_url');
                        if (intendedUrl) {
                            window.location.href = intendedUrl;
                        } else {
                            window.location.href = '/';
                        }
                    } else {
                        toastr.error('Login Laravel gagal!');
                    }
                }).catch(() => {
                    toastr.error('Login Gagal! Silahkan Cek Kembali Username dan Password Anda.', 'error');
                    $('#loadingSpinner').hide();
                    $('#SignInText').show();
                    $('#loginBtn').prop('disabled', false);
                });
            });
        }

        // Tambahkan pengecekan jika cookie 'user' tidak ada
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi untuk mengambil cookie
            const userCookie = getCookie('expired');

            if (userCookie) {
                toastr.error('Sesi Anda telah habis, silakan login kembali.');
            }
        });

        function getCookie(name) {
            let value = "; " + document.cookie;
            let parts = value.split("; " + name + "=");
            if (parts.length === 2) return parts.pop().split(';').shift();
        }
    </script>
@endsection
