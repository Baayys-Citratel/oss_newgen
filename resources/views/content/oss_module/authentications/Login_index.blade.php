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
            {{-- <span class="app-brand-logo demo">@include('_partials.macros', ['height' => 20, 'withbg' => 'fill: #fff;'])</span> --}}
            <span class="app-brand-logo demo"><img src="{{ asset('assets/img/company/cktLogo.jpg') }}" alt="logo"
                    width="30"></span>
            <span class="app-brand-text demo text-heading fw-bold">PT. Cipta Karya Technology</span>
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
                <div class="w-px-400 mx-auto mt-12 pt-5">
                    <form action="#" method="post" id="formLogin">
                        @csrf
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
                        <button class="btn btn-primary d-grid w-100 d-flex" type="submit" id="loginBtn">
                            <div class="sk-chase sk-secondary fs-2" id="loadingSpinner" style="display: none;">
                                <div class="sk-chase-dot"></div>
                                <div class="sk-chase-dot"></div>
                                <div class="sk-chase-dot"></div>
                                <div class="sk-chase-dot"></div>
                                <div class="sk-chase-dot"></div>
                                <div class="sk-chase-dot"></div>
                            </div>
                            <span id="SignInText" style="margin: 5px">Sign in</span>
                        </button>
                    </form>
                </div>
            </div>
            <!-- /Login -->
        </div>
    </div>
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/toastr/toastr.js', 'resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js'])

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Show session expiration toast if cookie exists
            if (getCookie('expired')) {
                toastr.error('Sesi Anda telah habis, silakan login kembali.');
                document.cookie = "expired=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/login;";
            }

            // Initialize login handler
            setupLoginForm();
        });

        function setupLoginForm() {
            $('#formLogin').off('submit').on('submit', async function(event) {
                event.preventDefault();

                toggleLoginUI(true);

                const payload = {
                    mode: 'login',
                    username: $('#username').val(),
                    password: $('#password').val(),
                    apkVersion: '7.0.2'
                };

                try {
                    const response = await axios.post("{{ route('login') }}", payload, {
                        withCredentials: true,
                        headers: {
                            'CKTApiKey': 'Ckt!@#2023',
                            'Content-Type': 'application/json',
                            'X-CSRFToken': '{{ csrf_token() }}'
                        }
                    });

                    toastr.success('Login berhasil!');
                    const redirectUrl = getCookie('intended_url') || '/';
                    window.location.href = redirectUrl;

                } catch (error) {
                    const status = error.response?.status;
                    const msg = error.response?.data?.message || 'Login fail, try again!';

                    if ([401, 403, 500].includes(status)) {
                        toastr.error(msg);
                    } else {
                        toastr.error(msg, 'error');
                    }
                    toggleLoginUI(false);
                }
            });
        }

        function toggleLoginUI(isLoading) {
            $('#loadingSpinner').toggle(isLoading);
            $('#SignInText').toggle(!isLoading);
            $('#loginBtn').prop('disabled', isLoading);
        }

        function getCookie(name) {
            const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
            return match ? match[2] : null;
        }
    </script>
@endsection
