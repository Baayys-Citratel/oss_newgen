@php
    $customizerHidden = 'customizer-hide';
    $configData = Helper::appClasses();
@endphp

@extends('layouts/blankLayout')

@section('title', 'Under Maintenance')

{{-- @section('page-style') --}}
<!-- Page -->
{{-- @endsection --}}

{{-- @section('content') --}}
<!--Under Maintenance -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Under Maintenance 🚧</title>

    @vite(['resources/assets/vendor/scss/pages/page-misc.scss'])

    <style>
        .misc-wrapper {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 48px);
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container-xxl container-p-y">
        <div class="misc-wrapper">
            <h4 class="mb-2 mx-2">Under Maintenance! 🚧</h4>
            <p class="mb-6 mx-2">
                Sorry for the inconvenience but we're performing some maintenance at the moment
            </p>
            <div class="mt-12">
                <img src="{{ asset('assets/img/illustrations/page-misc-under-maintenance.png') }}"
                    alt="page-misc-under-maintenance" width="550" class="img-fluid">
            </div>
        </div>
    </div>
    <div class="container-fluid misc-bg-wrapper misc-under-maintenance-bg-wrapper">
        <img src="{{ asset('assets/img/illustrations/bg-shape-image-' . $configData['style'] . '.png') }}"
            height="355" alt="page-misc-under-maintenance" data-app-light-img="illustrations/bg-shape-image-light.png"
            data-app-dark-img="illustrations/bg-shape-image-dark.png">
    </div>
</body>

</html>
<!-- /Under Maintenance -->
{{-- @endsection --}}
