@php
    $configData = Helper::appClasses();
    use Illuminate\Support\Facades\Cookie;
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Tracking Tools')

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/bs-stepper/bs-stepper.scss', 'resources/assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.scss', 'resources/assets/vendor/libs/@form-validation/form-validation.scss'])
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js'])
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row" id="formFilter">
                <div class="col-3 form-group">
                    <label for="datepickerRangedmY">Date Range</label>
                    <input type="text" id="datepickerRangedmY" class="form-control datepickerRangedmY"
                        placeholder="dd-mm-yyyy to dd-mm-yyyy" data-date-format="dd-mm-yyyy"
                        data-date-container="#formFilter" data-date-autoclose="true" data-date-today-highlight="true"
                        data-date-orientation="bottom auto">
                    <input type="text" name="dateFrom" id="dateFrom" class="d-none" value="{{ date('d-m-Y') }}">
                    <input type="text" name="dateTo" id="dateTo" class="d-none" value="{{ date('d-m-Y') }}">
                </div>
                <div class="col-3 form-group">
                    <label for="client">Client</label>
                    <select name="client" id="client" class="form-select" data-allow-clear="true"
                        data-url="{{ route('masterData-getData') }}" data-mode="getClient" data-id="id"
                        data-text="initial" data-add-text="klien_name">
                    </select>
                </div>
                <div class="col-3 form-group">
                    <label for="tipeWo">Tipe WO</label>
                    <select name="tipeWo" id="tipeWo" class="form-select" data-allow-clear="true">
                        <option value="">Pilih Tipe WO</option>
                        <option value="IKR">IKR</option>
                        <option value="DISM">DISM</option>
                        <!-- Tambahkan opsi lain jika perlu -->
                    </select>
                </div>
                <div class="col-2 mt-5">
                    <button class="btn btn-primary" id="filterButton" onclick="filter()">Filter</button>
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-3">
        <div class="card-header">
            <h5 class="card-title mb-0">Tracking Tools IKR - <span id="tabActive">Order Tracking</span></h5>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs mb-3 flex-nowrap overflow-auto" id="orderTab" role="tablist">
                <li class="nav-item" role="presentation" onclick="handleTabActive('order-tracking')">
                    <button class="nav-link active" id="order-tracking-tab" data-bs-toggle="tab"
                        data-bs-target="#order-tracking" type="button" role="tab">Order Tracking</button>
                </li>
                <li class="nav-item" role="presentation" onclick="handleTabActive('technician-tracking')">
                    <button class="nav-link" id="technician-tracking-tab" data-bs-toggle="tab"
                        data-bs-target="#technician-tracking" type="button" role="tab">Technician Tracking</button>
                </li>
                <li class="nav-item" role="presentation" onclick="handleTabActive('team-tracking')">
                    <button class="nav-link" id="team-tracking-tab" data-bs-toggle="tab" data-bs-target="#team-tracking"
                        type="button" role="tab">Team Tracking</button>
                </li>
                <li class="nav-item" role="presentation" onclick="handleTabActive('region-tracking')">
                    <button class="nav-link" id="region-tracking-tab" data-bs-toggle="tab" data-bs-target="#region-tracking"
                        type="button" role="tab">Region Tracking</button>
                </li>
            </ul>
            <div class="tab-content px-0 pt-1" id="orderTabContent">
                <div class="tab-pane fade show active" id="order-tracking" role="tabpanel">
                    @include('content.oss_module.workorder.includes.trackingTransaction.oder_tracking')
                </div>
                <div class="tab-pane fade" id="technician-tracking" role="tabpanel">
                    @include('content.oss_module.workorder.includes.trackingTransaction.technician_tracking')
                </div>
                <div class="tab-pane fade" id="team-tracking" role="tabpanel">
                    @include('content.oss_module.workorder.includes.trackingTransaction.team_tracking')
                </div>
                <div class="tab-pane fade" id="region-tracking" role="tabpanel">
                    @include('content.oss_module.workorder.includes.trackingTransaction.region_tracking')
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Order -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white pb-2" id="detailModalLabel">
                        <i class="ti ti-file-description"></i>
                        Detail Order
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="wizard-detail-order" class="bs-stepper vertical mt-2 shadow-none">
                        <div class="bs-stepper-header border-0 p-1">
                            <div class="step active" data-target="#order-info">
                                <button type="button" class="step-trigger" aria-selected="true">
                                    <span class="bs-stepper-circle"><i class="ti ti-file-text"></i></span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title text-uppercase">Order Info</span>
                                        <span class="bs-stepper-subtitle">Informasi Order</span>
                                    </span>
                                </button>
                            </div>
                            <div class="line"></div>
                            <div class="step" data-target="#customer-info">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-circle"><i class="ti ti-user"></i></span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title text-uppercase">Customer</span>
                                        <span class="bs-stepper-subtitle">Info Pelanggan</span>
                                    </span>
                                </button>
                            </div>
                            <div class="line"></div>
                            <div class="step" data-target="#team-info">
                                <button type="button" class="step-trigger">
                                    <span class="bs-stepper-circle"><i class="ti ti-users"></i></span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title text-uppercase">Team</span>
                                        <span class="bs-stepper-subtitle" id="teamName">-Team Name-</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content p-1">
                            <!-- Step 1: Order Info -->
                            <div id="order-info" class="content pt-4 pt-lg-0 dstepper-block active">
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Nomor Order</label>
                                        <div id="modalNomorOrder" class="mb-2">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Nomor Order Klien</label>
                                        <div id="modalNoWOClient" class="mb-2">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Tanggal Order</label>
                                        <div id="modalTanggalOrder" class="mb-2">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Jenis WO</label>
                                        <div id="modalJenisWO" class="mb-2">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Tipe WO</label>
                                        <div id="modalTipeWO" class="mb-2">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Tipe Pekerjaan</label>
                                        <div id="modalTipePekerjaan" class="mb-2">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Assign By</label>
                                        <div id="assignBy" class="mb-2">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Assign Date</label>
                                        <div id="assignDtm" class="mb-2">-</div>
                                    </div>

                                </div>
                            </div>
                            <!-- Step 2: Customer Info -->
                            <div id="customer-info" class="content pt-4 pt-lg-0 dstepper-block">
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Nama Pelanggan</label>
                                        <div id="modalNamaPelanggan" class="mb-2">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Alamat</label>
                                        <div id="modalAlamat" class="mb-2">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Area</label>
                                        <div id="modalArea" class="mb-2">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Cabang</label>
                                        <div id="modalCabang" class="mb-2">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Klien</label>
                                        <div id="modalKlien" class="mb-2">-</div>
                                    </div>
                                </div>
                            </div>
                            <div id="team-info" class="carousel slide content pt-4 pt-lg-0 dstepper-block"
                                data-bs-ride="carousel">
                                <div class="carousel-inner">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-script')
    <script>
        var tableOrderTracking,
            tableTechnicianTracking,
            tableTeamTracking,
            tableRegionTracking;
        $(document).ready(function() {
            $('#wizard-detail-order').on('click', '.step', function() {
                $('.step').removeClass('active');
                $(this).addClass('active');

                $('.dstepper-block').removeClass('active');
                $($(this).data('target')).addClass('active');
            });

            document.getElementById('detailModal').addEventListener('show.bs.modal', function() {
                $('#wizard-detail-order .step').removeClass('active');
                $('#wizard-detail-order .step').first().addClass('active');
                $('#wizard-detail-order .dstepper-block').removeClass('active');
                $('#order-info').addClass('active');
            })

            handleTabActive('order-tracking');
        });
        // Modal detail handler
        function detailModal(e, woId) {
            // Kosongkan modal dulu
            $('#modalNomorOrder').text('-');
            $('#modalNoWOClient').text('-');
            $('#modalNamaPelanggan').text('-');
            $('#modalTanggalOrder').text('-');
            $('#modalAlamat').text('-');
            $('#modalArea').text('-');
            $('#modalCabang').text('-');
            $('#modalKlien').text('-');
            $('#modalJenisWO').text('-');
            $('#modalTipeWO').text('-');
            $('#modalTipePekerjaan').text('-');
            $('#modalProject').text('-');
            $('#modalSegment').text('-');
            dateFrom = moment($('#dateFrom').val(), 'DD-MM-YYYY').format('YYYY-MM-DD');
            dateTo = moment($('#dateTo').val(), 'DD-MM-YYYY').format('YYYY-MM-DD');

            // Request ke backend
            axios.post("{{ route('service-order-list-order-ikr') }}", {
                woId,
                dateFrom,
                dateTo,
                mode: 'detailWo'
            }, {
                withCredentials: true,
                headers: {
                    'CKTApiKey': 'Ckt!@#2023',
                    'Content-Type': 'application/json',
                    'x-csrf-token': '{{ csrf_token() }}'
                }
            }).then(response => {
                var data = response.data;

                $('#modalNomorOrder').text(data.no_wo ?? '-');
                $('#modalNoWOClient').text(data.no_wo_klien ?? '-');
                $('#modalNamaPelanggan').text(data.customer_name ?? '-');
                $('#modalTanggalOrder').text(data.date_wo ? moment(data.date_wo).format('D MMMM YYYY') : '-');
                $('#modalAlamat').text(data.alamat ?? '-');
                $('#modalArea').text(data.AREA ?? '-');
                $('#modalCabang').text(data.cabang_name ?? '-');
                $('#modalKlien').text(data.klien_name ?? '-');
                $('#modalJenisWO').text(data.jenis_name ?? '-');
                $('#modalTipeWO').text(data.typewo_name ?? '-');
                $('#modalTipePekerjaan').text(data.tipe_pekerjaan_name ?? '-');
                $('#modalProject').text(data.project ?? '-');
                $('#modalSegment').text(data.segment ?? '-');

                if (data.id_assignwo) {
                    $('[data-target="#team-info"]').show();
                    teamDetail(data.id);
                } else {
                    $('[data-target="#team-info"]').hide();
                }

                $('#detailModal').modal('show');
            }).catch(function(error) {
                Swal.fire({
                    title: 'Error ' + error.status,
                    icon: 'error',
                    text: 'Gagal mengambil data order.',
                    showClass: {
                        popup: 'animate__animated animate__shakeX'
                    },
                    customClass: {
                        confirmButton: 'btn btn-primary waves-effect waves-light'
                    },
                    buttonsStyling: false
                });
            });
        }

        function handleTabActive(tab) {
            if (tab == 'order-tracking') {
                initTableOrderTracking();
            } else if (tab == 'technician-tracking') {
                initTableTechnicianTracking();
            } else if (tab == 'team-tracking') {
                initTableTeamTracking();
            } else if (tab == 'region-tracking') {
                initTableRegionTracking();
            }
        }

        function filter() {
            tableOrderTracking.ajax.reload(null, false);
            tableTechnicianTracking.ajax.reload(null, false);
            tableTeamTracking.ajax.reload(null, false);
            tableRegionTracking.ajax.reload(null, false);
        }
    </script>
@endsection
