@php
    $configData = Helper::appClasses();
    $isDark = $configData['style'] == 'dark';
    use Illuminate\Support\Facades\Cookie;
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Home')

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'])

    <style>
        .cursor-pointer {
            cursor: pointer;
        }

        .filter-item[data-selected="true"] {
            background-color: #ffc107 !important;
            color: #000 !important;
            border: 2px solid #ffc107;
        }

        .filter-item[data-selected="false"] {
            background-color: #f8f9fa !important;
            color: #212529 !important;
            border: 2px solid #dee2e6;
        }

        .filter-item:hover {
            opacity: 0.8;
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }

        /* Custom styles for badges */
        .filter-item {
            padding: 0.375rem 0.75rem;
            line-height: 1.5;
            border-radius: 0.25rem;
            display: inline-block;
            margin-bottom: 0.25rem;
        }

        /* Custom styles for icons */
        .icon-filter {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 25%;
            font-size: 12px;
            color: #333;
        }

        .icon-filter-clear {
            background-color: #f8f9fa;
            border-color: #ccc;
            color: #333;
        }

        .icon-filter-all {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #fff;
        }

        /* Hover effects for all clickable elements */
        .filter-item:hover,
        .icon-filter:hover {
            cursor: pointer;
        }

        .icon-filter:hover {
            transform: scale(1.1);
            transition: all 0.2s ease;
        }

        /* Style for the x marker */
        .selected-marker {
            margin-right: 5px;
            font-weight: bold;
        }
    </style>
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.js'])
@endsection

@section('content')
    <div class="row">
        <div class="card col-3">
            <div class="card-header">
                <form class="form-inline row g-3 align-items-center">
                    <div class="col-9 form-group">
                        <label for="datepickerRangedmY">Date Range</label>
                        <input type="text" id="datepickerRangedmY" class="form-control datepickerRangedmY"
                            placeholder="dd-mm-yyyy to dd-mm-yyyy" data-date-format="dd-mm-yyyy"
                            data-date-container="#formFilter" data-date-autoclose="true" data-date-today-highlight="true"
                            data-date-orientation="bottom auto" value="{{ date('01-m-Y') }} to {{ date('d-m-Y') }}">
                        <input type="text" name="dateFrom" id="dateFrom" class="d-none" {{-- style="display: none" --}}
                            value="{{ date('01-m-Y') }}">

                        <input type="text" name="dateTo" id="dateTo" class="d-none" {{-- style="display: none" --}}
                            value="{{ date('d-m-Y') }}">
                    </div>
                    <div class="col-3" style="margin-top: 2rem !important;">
                        <button class="btn btn-primary">Go</button>
                    </div>
                </form>
            </div>
            <hr class="my-0">
            <div class="card-body">
                <div class="row mb-2">
                    <!-- Klien -->
                    <div class="col-12 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="mb-0">Klien</label>
                            <div class="d-flex">
                                <span class="icon-filter icon-filter-clear me-2 cursor-pointer">
                                    <i class="fas fa-close"></i>
                                </span>
                                <span class="icon-filter icon-filter-all cursor-pointer">
                                    <i class="fas fa-check"></i>
                                </span>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($klien as $k)
                                <span class="badge bg-warning text-dark filter-item cursor-pointer"
                                    data-selected="false">{{ $k }}</span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tipe WO -->
                    <div class="col-12 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="mb-0">Tipe WO</label>
                            <div class="d-flex">
                                <span class="icon-filter icon-filter-clear me-2 cursor-pointer">
                                    <i class="fas fa-close"></i>
                                </span>
                                <span class="icon-filter icon-filter-all cursor-pointer">
                                    <i class="fas fa-check"></i>
                                </span>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($tipe_wo as $t)
                                <span class="badge bg-warning text-dark filter-item cursor-pointer"
                                    data-selected="false">{{ $t }}</span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Region -->
                    <div class="col-12 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="mb-0">Region</label>
                            <div class="d-flex">
                                <span class="icon-filter icon-filter-clear me-2 cursor-pointer">
                                    <i class="fas fa-close"></i>
                                </span>
                                <span class="icon-filter icon-filter-all cursor-pointer">
                                    <i class="fas fa-check"></i>
                                </span>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($region as $r)
                                <span class="badge bg-warning text-dark filter-item cursor-pointer"
                                    data-selected="false">{{ $r }}</span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Kota -->
                    <div class="col-12 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="mb-0">Kota</label>
                            <div class="d-flex">
                                <span class="icon-filter icon-filter-clear me-2 cursor-pointer">
                                    <i class="fas fa-close"></i>
                                </span>
                                <span class="icon-filter icon-filter-all cursor-pointer">
                                    <i class="fas fa-check"></i>
                                </span>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($kota as $kotaItem)
                                <span class="badge bg-warning text-dark filter-item cursor-pointer"
                                    data-selected="false">{{ $kotaItem }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-9">
            <div class="card">
                <div class="card-body">
                    <h5>Dummy Chart/Statistik</h5>
                    <div
                        style="height:350px; background:#f5f5f5; display:flex; align-items:center; justify-content:center;">
                        <span>Chart/Statistik Dummy (implementasi chart.js atau lainnya sesuai kebutuhan)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            // Toggle selection on badge click
            $('.filter-item').on('click', function() {
                const isSelected = $(this).attr('data-selected') === 'true';
                $(this).attr('data-selected', isSelected ? 'false' : 'true');

                const originalText = $(this).text();
                if (isSelected) {
                    $(this).html(originalText);
                } else {

                }
            });

            $('.icon-filter-clear').on('click', function() {
                const filterGroup = $(this).attr('data-filter-group');
                const items = $('.filter-item[data-filter-group="' + filterGroup + '"]');

                items.each(function() {
                    $(this).attr('data-selected', 'false');
                });
            });

            $('.icon-filter-all').on('click', function() {
                const filterGroup = $(this).attr('data-filter-group');
                const items = $('.filter-item[data-filter-group="' + filterGroup + '"]');

                items.each(function() {
                    $(this).attr('data-selected', 'true');
                });
            });
        });
    </script>
@endsection
