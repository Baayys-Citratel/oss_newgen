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
        .ellipsis {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: block;
        }
    </style>
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.js'])
@endsection

@section('content')
    <!-- Greeting Section -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-2 text-white">{{ $greeting }},
                                {{ json_decode(Cookie::get('user'))->karyawanName }}! 👋</h2>
                            <p class="mb-0 opacity-75">Welcome to your comprehensive dashboard</p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="d-flex justify-content-md-end align-items-center">
                                <div class="me-3">
                                    <i class="ti {{ $icon }} ti-lg"></i>
                                </div>
                                <div>
                                    <h4 class="mb-0 text-white">{{ date('H:i') }}</h4>
                                    <small class="opacity-75">{{ date('l, d F Y') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-3 g-2">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar bg-label-primary rounded me-3">
                            <i class="ti ti-users ti-lg"></i>
                        </div>
                        <div style="min-width: 0;">
                            <h4 class="mb-1 d-none" id="total-team">0</h4>
                            <div class="placeholder-glow" id="skeleton-total-team">
                                <span class="placeholder col-6"></span>
                            </div>
                            <span class="text-muted ellipsis" title="Total Team">Total Team</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar bg-label-success rounded me-3">
                            <i class="ti ti-user-check ti-lg"></i>
                        </div>
                        <div style="min-width: 0;">
                            <h4 class="mb-1 d-none" id="total-active-technician">0</h4>
                            <div class="placeholder-glow" id="skeleton-total-active-technician">
                                <span class="placeholder col-6"></span>
                            </div>
                            <span class="text-muted ellipsis" title="Total active technicians">Total active
                                technicians</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar bg-label-info rounded me-3">
                            <i class="ti ti-folder ti-lg"></i>
                        </div>
                        <div style="min-width: 0;">
                            <h4 class="mb-1 d-none" id="total-wo">0</h4>
                            <div class="placeholder-glow" id="skeleton-total-wo">
                                <span class="placeholder col-6"></span>
                            </div>
                            <span class="text-muted ellipsis" title="Total Wo">Total Wo</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar bg-label-warning rounded me-3">
                            <i class="ti ti-currency-dollar ti-lg"></i>
                        </div>
                        <div style="min-width: 0;">
                            <h4 class="mb-1 d-none" id="total-wo-done">0</h4>
                            <div class="placeholder-glow" id="skeleton-total-wo-done">
                                <span class="placeholder col-6"></span>
                            </div>
                            <span class="text-muted ellipsis" title="Total Done">Total Done</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row mb-3 g-2">
        <!-- Work Order Card -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2">Work Order Overview: <span id="datePreview">{{ date('l, d F Y') }}</span></h5>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-text-secondary rounded-pill text-muted border-0 p-2 me-n1" type="button"
                            id="workOrderDropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti ti-dots-vertical ti-md text-muted"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="workOrderDropdown">
                            <input type="text" class="form-control datepickerRangedmY"
                                placeholder="dd-mm-yyyy to dd-mm-yyyy">
                            <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row" id="work-order-overview">
                        @for ($i = 0; $i < 3; $i++)
                            <div class="col-12 col-md-4 mb-5">
                                <div class="placeholder-glow mb-2">
                                    <span class="placeholder col-8" style="height: 20px; display: block;"></span>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <span class="placeholder rounded-circle me-2"
                                        style="width: 32px; height: 32px; display: inline-block;"></span>
                                    <span class="placeholder col-6" style="height: 16px; display: block;"></span>
                                </div>
                                <div class="placeholder-glow">
                                    <span class="placeholder col-4" style="height: 14px; display: block;"></span>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 mb-4">
                                <div class="placeholder-glow mb-2">
                                    <span class="placeholder col-8" style="height: 20px; display: block;"></span>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <span class="placeholder rounded-circle me-2"
                                        style="width: 32px; height: 32px; display: inline-block;"></span>
                                    <span class="placeholder col-6" style="height: 16px; display: block;"></span>
                                </div>
                                <div class="placeholder-glow">
                                    <span class="placeholder col-4" style="height: 14px; display: block;"></span>
                                </div>
                            </div>
                        @endfor

                        {{-- @php
                            unset($workOrders[0]);
                            unset($workOrders[3]);
                            $workOrders = array_values($workOrders);
                        @endphp
                        @foreach ([0, 1, 2, 3] as $col)
                            <div class="col-xxl-4">
                                <ul class="p-0 m-0">
                                    @foreach (array_slice($workOrders, $col * 3, 3) as $workOrder)
                                        <li class="d-flex mb-4">
                                            <div class="chart-progress me-3" data-color="secondary"
                                                data-series="{{ $workOrder['persen'] }}" data-progress_variant="true">
                                            </div>
                                            <div class="row w-100 align-items-center">
                                                <div class="col-8">
                                                    <div class="me-2">
                                                        <h6 class="mb-1">
                                                            {{ ucfirst(str_replace('_', ' ', $workOrder['key'])) }}
                                                        </h6>
                                                    </div>
                                                </div>
                                                <div class="col-4 d-flex justify-content-end">
                                                    <div class="badge"
                                                        style="background-color: {{ $workOrder['color'] }}20; color: {{ $workOrder['color'] }}">
                                                        {{ $workOrder['total'] }}
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach --}}
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Activities</h5>
                </div>
                <div class="card-body">
                    <ul class="timeline">
                        @foreach ($recentActivities as $activity)
                            <li class="timeline-item timeline-item-transparent">
                                <span class="timeline-point timeline-point-{{ $activity[2] }}"></span>
                                <div class="timeline-content">
                                    <h6 class="mb-1">{{ $activity[0] }}</h6>
                                    <small class="text-muted">{{ $activity[1] }}</small>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Performance -->
    <div class="row g-2">
        <!-- Quick Actions -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="btn-group w-100">
                                <a href="javascript:void(0)" class="btn btn-outline-primary w-100">
                                    <i class="ti ti-plus me-2"></i>
                                    Create Work Order IKR
                                </a>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="btn-group w-100">
                                <a href="javascript:void(0)" class="btn btn-outline-info w-100">
                                    <i class="ti ti-chart-bar me-2"></i>
                                    Dashboard
                                </a>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="btn-group w-100">
                                <a href="javascript:void(0)" class="btn btn-outline-success w-100">
                                    <i class="ti ti-users me-2"></i>
                                    Create Team
                                </a>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="btn-group w-100">
                                <a href="javascript:void(0)" class="btn btn-outline-warning w-100">
                                    <i class="ti ti-settings me-2"></i>
                                    List Team
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Active User --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Active User</h5>
                </div>
                <div class="card-body">
                    <ul class="timeline">
                        @forelse($activeUsers as $user)
                            <li class="timeline-item timeline-item-transparent">
                                <span class="timeline-point timeline-point-info"></span>
                                <div class="timeline-content">
                                    <h6 class="mb-1">{{ $user['karyawanName'] ?? '-' }}</h6>
                                    <small class="text-muted">ID:
                                        {{ $user['no_karyawan'] ?? '-' }}</small>
                                </div>
                            </li>
                        @empty
                            <li class="timeline-item timeline-item-transparent">
                                <span class="timeline-point timeline-point-warning"></span>
                                <div class="timeline-content">
                                    <h6 class="mb-1">No active users found</h6>
                                </div>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        {{-- <!-- Performance Metrics -->
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Performance Metrics</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="chart-progress me-3" data-color="success"
                                    data-series="{{ $performance['efficiency'] }}" data-progress_variant="true">
                                </div>
                                <div>
                                    <h6 class="mb-1">Efficiency</h6>
                                    <small class="text-muted">{{ $performance['efficiency'] }}%</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="chart-progress me-3" data-color="info"
                                    data-series="{{ $performance['productivity'] }}" data-progress_variant="true">
                                </div>
                                <div>
                                    <h6 class="mb-1">Productivity</h6>
                                    <small class="text-muted">{{ $performance['productivity'] }}%</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="chart-progress me-3" data-color="primary"
                                    data-series="{{ $performance['quality'] }}" data-progress_variant="true">
                                </div>
                                <div>
                                    <h6 class="mb-1">Quality</h6>
                                    <small class="text-muted">{{ $performance['quality'] }}%</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="chart-progress me-3" data-color="warning"
                                    data-series="{{ $performance['satisfaction'] }}" data-progress_variant="true">
                                </div>
                                <div>
                                    <h6 class="mb-1">Satisfaction</h6>
                                    <small class="text-muted">{{ $performance['satisfaction'] }}%</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
@endsection

@section('page-script')
    <script>
        // Show skeletons, hide data initially
        $(function() {
            $('#total-team').addClass('d-none');
            $('#skeleton-total-team').removeClass('d-none');
            $('#total-active-technician').addClass('d-none');
            $('#skeleton-total-active-technician').removeClass('d-none');
            $('#total-wo').addClass('d-none');
            $('#skeleton-total-wo').removeClass('d-none');
            $('#total-wo-done').addClass('d-none');
            $('#skeleton-total-wo-done').removeClass('d-none');

            axios.get("{{ config('app.API_BACKEND_OSS') . '/api/v1/dashboard/onboarding' }}", {
                    headers: {
                        'CKTApiKey': 'Ckt!@#2023',
                        'Authorization': 'Bearer ' + '{{ Cookie::get('api_token') }}'
                    }
                })
                .then(response => {
                    console.log(response.data);
                })
                .catch(error => {
                    if (error.status == 401) {
                        Swal.fire({
                            title: 'Error',
                            text: error.response.data.message + '. Session has ended.' ||
                                'An error occurred while fetching data.',
                            icon: 'error',
                            didClose: function() {
                                window.location.reload();
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: error.response.data.message ||
                                'An error occurred while fetching data.',
                            icon: 'error',
                            didClose: function() {
                                console.error(error);
                            }
                        });
                    }
                });
        });

        const workOrderOverview = $('#work-order-overview');
        axios.get("{{ route('get-data-home') }}")
            .then(response => {
                const data = response.data;
                $('#total-team').text(data.team.total_team);
                $('#total-active-technician').text(data.team.total_karyawan);
                $('#total-wo').text(data.wo[0].total);
                $('#total-wo-done').text(data.wo[3].total);

                // Hide skeletons, show data
                $('#total-team').removeClass('d-none');
                $('#skeleton-total-team').addClass('d-none');
                $('#total-active-technician').removeClass('d-none');
                $('#skeleton-total-active-technician').addClass('d-none');
                $('#total-wo').removeClass('d-none');
                $('#skeleton-total-wo').addClass('d-none');
                $('#total-wo-done').removeClass('d-none');
                $('#skeleton-total-wo-done').addClass('d-none');
                // Populate work order overview
                workOrderOverview.empty();

                data.wo.splice(0, 1);
                data.wo.splice(1, 1);
                data.wo.splice(2, 1);

                let colCount = 3;
                let columns = [];

                // Inisialisasi 3 kolom
                for (let i = 0; i < colCount; i++) {
                    columns[i] = $('<div class="col-12 col-xxl-4"></div>');
                }

                // Loop data dan bagi ke 3 kolom secara bergiliran
                data.wo.forEach((wo, index) => {
                    const $Html = `
                        <li class="d-flex mb-4">
                            <div class="chart-progress me-3" data-chartname="${wo.name}" data-color="${wo.color}"
                                data-series="${wo.persen}" data-progress_variant="true">
                            </div>
                            <div class="row w-100 align-items-center">
                                <div class="col-8">
                                    <div class="me-2">
                                        <h6 class="mb-1">${wo.name.replace('wo_', '').replace(/_/g, ' ').replace(/\b\w/g, str => str.toUpperCase())}</h6>
                                    </div>
                                </div>
                                <div class="col-4 d-flex justify-content-end">
                                    <div class="badge" style="background-color: ${wo.color}20; color: ${wo.color}">
                                        ${wo.total}
                                    </div>
                                </div>
                            </div>
                        </li>
                    `;
                    columns[index % colCount].append($Html); // distribusi merata
                });
                // Tambahkan setiap kolom ke dalam wrapper row
                columns.forEach(col => workOrderOverview.append(col));

                // Inisialisasi ulang ApexCharts pada elemen .chart-progress yang baru
                workOrderOverview.find('.chart-progress').each(function() {
                    const el = this;
                    // Ambil warna dari config jika ada, jika tidak pakai default
                    let color = (typeof config !== 'undefined' && config.colors && config.colors[$(el).data(
                        'color')]) ? config.colors[$(el).data('color')] : $(el).data('color') || '#7367F0';
                    const series = $(el).data('series');
                    const progress_variant = $(el).data('progress_variant') ? $(el).data('progress_variant') :
                        'false';
                    const optionsBundle = radialBarChart(color, series, progress_variant);
                    if (typeof ApexCharts !== 'undefined') {
                        const chart = new ApexCharts(el, optionsBundle);
                        chart.render();
                    }
                });
            })
            .catch((error) => {
                Swal.fire({
                    title: 'Error',
                    text: error.response.data.message ||
                        'An error occurred while fetching data.',
                    icon: 'error',
                });
            });

        function radialBarChart(color, value, show) {
            const radialBarChartOpt = {
                chart: {
                    height: 58,
                    width: 58,
                    type: 'radialBar'
                },
                plotOptions: {
                    radialBar: {
                        hollow: {
                            size: show ? '50%' : '25%'
                        },
                        dataLabels: {
                            show: show ? true : false,
                            value: {
                                offsetY: -10,
                                fontSize: '15px',
                                fontWeight: 500,
                                fontFamily: 'Public Sans',
                                color: '{{ $isDark ? '#ffffff' : '#000000' }}'
                            }
                        },
                        track: {
                            background: config.colors_label.secondary
                        }
                    }
                },
                stroke: {
                    lineCap: 'round'
                },
                colors: [color],
                grid: {
                    padding: {
                        top: show ? -12 : -15,
                        bottom: show ? -17 : -15,
                        left: show ? -17 : -5,
                        right: -15
                    }
                },
                series: [value],
                labels: show ? [''] : ['Progress']
            };
            return radialBarChartOpt;
        }

        function updateDashboardUI(data) {
            // Contoh sederhana:
            document.getElementById('total-wo').textContent = data.wo[0].total;
            document.getElementById('total-wo-done').textContent = data.wo.find(d => d.name === 'done').total;
            // Tambahkan update lainnya sesuai struktur `data`
        }
    </script>
@endsection
