@php
    $configData = Helper::appClasses();
    use Illuminate\Support\Facades\Cookie;
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Work Order - Assign')

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/bs-stepper/bs-stepper.scss', 'resources/assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.scss', 'resources/assets/vendor/libs/@form-validation/form-validation.scss'])
    <style>
        /* :root {
                                                                                --status-assign: #2fba5f;
                                                                                --status-assign-opacity: rgba(39, 145, 62, 0.15);
                                                                                --status-other: #fc3254;
                                                                                --status-other-opacity: rgba(143, 27, 60, 0.15);
                                                                                --btn-delete: #e8093e;
                                                                                --btn-detail: #2e3587;
                                                                            }

                                                                            .btn-success-custom {
                                                                                background-color: #30a154 !important;
                                                                                color: whitesmoke !important;
                                                                            }

                                                                            .btn-success-custom:hover {
                                                                                background-color: #4cb06b !important;
                                                                                color: whitesmoke !important;
                                                                            }


                                                                            .carousel-control-prev-icon {
                                                                                position: absolute;
                                                                                left: 0px;
                                                                            }

                                                                            .carousel-control-next-icon {
                                                                                position: absolute;
                                                                                left: 90px;
                                                                            }

                                                                            .badge.bg-label-success {
                                                                                background-color: var(--status-assign-opacity) !important;
                                                                                color: var(--status-assign) !important;
                                                                                border: 0.5px solid var(--status-assign);
                                                                            }

                                                                            .badge.bg-label-danger {
                                                                                background-color: var(--status-other-opacity) !important;
                                                                                color: var(--status-other) !important;
                                                                                border: 0.5px solid var(--status-other);
                                                                            }

                                                                            .btn-danger {
                                                                                background-color: var(--btn-delete) !important;
                                                                                border-color: var(--btn-delete) !important;
                                                                            }

                                                                            .btn-danger:hover,
                                                                            .btn-danger:focus {
                                                                                background-color: #7d1627 !important;
                                                                                border-color: #7d1627 !important;
                                                                            }

                                                                            .btn-primary {
                                                                                background-color: var(--btn-detail) !important;
                                                                                border-color: var(--btn-detail) !important;
                                                                            }

                                                                            .btn-primary:hover,
                                                                            .btn-primary:focus {
                                                                                background-color: #23285e !important;
                                                                                border-color: #23285e !important;
                                                                            }

                                                                            .modal-title.text-white {
                                                                                color: #fff !important;
                                                                            } */

        table tbody tr.selectedrow td {
            background-color: var(--bs-success-border-subtle) !important;
        }
    </style>
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js'])
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row" id="formFilter">
                <div class="col-2 form-group">
                    <label for="datepickerRangedmY">Date Range</label>
                    <input type="text" id="datepickerRangedmY" class="form-control datepickerRangedmY"
                        placeholder="dd-mm-yyyy to dd-mm-yyyy" data-date-format="dd-mm-yyyy"
                        data-date-container="#formFilter" data-date-autoclose="true" data-date-today-highlight="true"
                        data-date-orientation="bottom auto">
                    <input type="text" name="dateFrom" id="dateFrom" class="d-none" value="{{ date('d-m-Y') }}">
                    <input type="text" name="dateTo" id="dateTo" class="d-none" value="{{ date('d-m-Y') }}">
                </div>
                <div class="col-2 form-group">
                    <label for="client">Client</label>
                    <select name="client" id="client" class="form-select" data-allow-clear="true"
                        data-url="{{ route('masterData-getData') }}" data-mode="getClient" data-id="id"
                        data-text="initial" data-add-text="klien_name">
                    </select>
                </div>
                <div class="col-2 form-group">
                    <label for="woType">Wo Type</label>
                    <select name="woType" id="woType" class="form-select" data-allow-clear="true"
                        data-url="{{ route('masterData-getData') }}" data-mode="getWoType" data-id="id"
                        data-text="initial">
                    </select>
                </div>
                <div class="col-2 form-group">
                    <label for="region">Region</label>
                    <select name="region" id="region" class="form-select" data-allow-clear="true"
                        data-url="{{ route('masterData-getData') }}" data-mode="getRegion" data-id="id" data-text="name">
                        <!-- Options will be dynamically generated -->
                    </select>
                </div>
                <div class="col-2 mt-5">
                    <button class="btn btn-primary" id="filterButton"
                        onclick="table.ajax.reload(null, false);">Filter</button>
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-3">
        <div class="card-header py-2">
            <h5 class="card-title mb-0">List Order</h5>
        </div>
        <div class="card-datatable text-nowrap">
            <table class="table table-hover" id="orderTable">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAll" class="form-check-input"></th>
                        <th style="width: 10%">#</th>
                        <th style="max-width: 5%">Status</th>
                        <th>Order Date</th>
                        <th>CKT Order Number</th>
                        <th>Customer Name</th>
                        <th>Client Order Number</th>
                        <th>Created By</th>
                        <th>Created Date</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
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

    <div class="modal fade" id="assignTeamModal" tabindex="-1" aria-labelledby="assignTeamModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <div class="mb-2">
                        <h5 class="modal-title text-white" id="assignTeamModalLabel">Assign WO</h5>
                        <span class="text-muted-custom" id="assignTeamInfo"></span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-0">
                    <form id="assignWoForm">
                        <div class="row mb-3 px-5">
                            <div class="col-md-6">
                                <label for="assignDate" class="form-label">Tanggal *</label>
                                <input type="text" class="form-control datepicker_dmy readonly" id="assignDate"
                                    name="assignDate" value="{{ date('d-m-Y') }}" placeholder="dd-mm-yyyy"
                                    data-datebefore="false">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="teamSelect" class="form-label">Team *</label>
                                <select id="teamSelect" class="form-select" name="team" data-allow-clear="true"
                                    data-url="{{ route('masterData-getData') }}" data-mode="getTeam" data-id="id"
                                    data-text="label_name" data-customlabel="true" required>
                                    <option></option>
                                </select>
                            </div>
                        </div>
                        <div class="card-datatable text-nowrap">
                            <table class="table table-bordered table-hover" id="assignWoTable">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th style="width: 200px!important">Slot Schedule</th>
                                        <th>Time 1 - Time 2</th>
                                        <th>Message</th>
                                        <th>WO ID Customer</th>
                                        <th>Cabang</th>
                                        <th>Nama Customer</th>
                                        <th>Alamat</th>
                                        <th>Tanggal WO</th>
                                        <th>Type WO</th>
                                        <th>Jenis WO</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" form="assignWoForm">Submit</button>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('page-script')
    @vite(['resources/assets/js/cards-advance.js'])
    <script>
        var table;
        var assignWoTable;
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

            const selectAll = $('#selectAll').get(0);
            if (selectAll) {
                selectAll.checked = false;
                selectAll.indeterminate = false;
            }

            table = $('#orderTable').DataTable({
                perfectScroll: true, // Register Manual Perfect Scroll
                headerFilter: true, // Register Manual Header Filter
                // responsive: true,
                ajax: {
                    url: "{{ route('service-order-list-order-ikr') }}",
                    method: 'POST',
                    data: function(d) {
                        // Add additional parameters
                        d.dateFrom = moment($('#dateFrom').val(), 'DD-MM-YYYY').format('YYYY-MM-DD');
                        d.dateTo = moment($('#dateTo').val(), 'DD-MM-YYYY').format('YYYY-MM-DD');
                        d.client = $('#client').val();
                        d.region = $('#region').val();
                        d.mode = 'dataWo';
                        return JSON.stringify(d); // Convert to JSON
                    },
                    contentType: 'application/json', // Make sure this matches
                    headers: {
                        'CKTApiKey': 'Ckt!@#2023',
                        'x-csrf-token': '{{ csrf_token() }}'
                    }
                },
                orderCellsTop: true,
                columnDefs: [{
                        targets: [0, 1],
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        width: '5%'
                    },
                    {
                        targets: [2],
                        orderable: true,
                        searchable: false,
                        className: 'text-center',
                        width: '5%'
                    }
                ],
                order: [
                    [2, 'desc']
                ],
                fixedHeader: true,
                fixedColumns: {
                    leftColumns: 2 // <-- fix 2 kolom paling kiri
                },
                scrollY: 'calc(100vh - 635px)',
                scrollX: true,
                serverSide: true,
                processing: true,
                language: {
                    paginate: {
                        next: '<i class="ti ti-chevron-right ti-sm"></i>',
                        previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                    }
                },
                columns: [{
                        data: null,
                        render: function(data, type, row, meta) {
                            return `<input type="checkbox" class="form-check-input" id="selectID">`;
                        },
                    },
                    {
                        data: 'id',
                        render: function(data, type, row, meta) {
                            var flag = row.flag_active == 1 ? 0 : 1;
                            if (row.flag_active == 1) {
                                $activeOrDelete =
                                    `<button class="btn btn-danger btn-sm" type="button" onclick="activeOrDelete(${data}, ${flag})"><i class="ti ti-trash"></i></button>`;
                            } else if (row.flag_active == 0) {
                                $activeOrDelete =
                                    `<button class="btn btn-success btn-sm" type="button" onclick="activeOrDelete(${data}, ${flag})"><i class="ti ti-check"></i></button>`;
                            }
                            return `
                              <div class="btn-group">
                                <button class="btn btn-primary btn-sm"
                                onclick="detailModal(this, ${data})"><i class="fa fa-info-circle fs-6"></i></button>
                                ${$activeOrDelete}
                              </div>
                            `;
                        }
                    },
                    {
                        data: 'id_assignwo',
                        render: function(data, type, row) {
                            let status = '';
                            if (data) {
                                status =
                                    `<span class="badge bg-label-success fw-light">Assigned</span>`;
                            } else {
                                status =
                                    `<span class="badge bg-label-danger fw-light">Not Assign</span>`;
                            }

                            return `<div class="btn-group">${status}</div>`;
                        }
                    },
                    {
                        data: 'date_wo',
                        render: function(data) {
                            return moment(data).format('D MMMM YYYY');
                        }
                    },
                    {
                        data: 'no_wo',
                        render: function(data, type, row, meta) {
                            return `<a href="#" onclick="installationData(this, ${row.id})" data-id="${row.id}">${data}</a>`;
                        }
                    },
                    {
                        data: 'customer_name'
                    },
                    {
                        data: 'no_wo_klien'
                    },
                    {
                        data: 'createdBy'
                    },
                    {
                        data: 'createdDtm',
                        render: function(data) {
                            return moment(data).format('D MMMM YYYY HH:mm:ss');
                        }
                    },
                ],
                buttons: [{
                        extend: 'copy',
                        className: 'btn-primary',
                        text: 'Copy',
                        action: function(e, dt, node, config) {
                            $.fn.dataTable.ext.buttons.copyHtml5.action.call(this, e, dt, node,
                                config);
                            $('.dt-button-info').hide();

                            // Hitung jumlah baris yang dicopy (terlihat di halaman)
                            const rowsCopied = dt.rows({
                                search: 'applied'
                            }).count();
                            // bisa ganti jadi dt.rows({ selected: true }).count() jika pakai row selection

                            // Tampilkan notifikasi SweetAlert
                            Swal.fire({
                                title: 'Copied!',
                                text: `${rowsCopied} row${rowsCopied > 1 ? 's' : ''} copied to clipboard.`,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false,
                                showClass: {
                                    popup: 'animate__animated animate__fadeInDown'
                                },
                                customClass: {
                                    confirmButton: 'btn btn-primary waves-effect waves-light'
                                },
                                buttonsStyling: false
                            });
                        },
                        exportOptions: {
                            columns: ':visible:not(:lt(2))'
                        }
                    }, {
                        text: 'Excel',
                        extend: 'excelHtml5',
                        className: 'btn-primary',
                        exportOptions: {
                            columns: ':visible:not(:lt(2))'
                        }
                    }, {
                        text: 'CSV',
                        extend: 'csvHtml5',
                        className: 'btn-primary',
                        exportOptions: {
                            columns: ':visible:not(:lt(2))'
                        }
                    }, {
                        text: 'Print',
                        extend: 'print',
                        className: 'btn-primary',
                        exportOptions: {
                            columns: ':visible:not(:lt(2))'
                        }
                    },
                    {
                        text: 'Refresh',
                        className: 'btn-primary',
                        action: function(e, dt, node, config) {
                            dt.ajax.reload(null, false); // false untuk tidak reset paging
                        }
                    },
                    {
                        text: 'Assign Team',
                        className: 'btn-info',
                        action: function(e, dt, node, config) {
                            const selectedData = [];
                            let hasAssignedWO = false;

                            $('#orderTable tbody input[type="checkbox"]:checked').each(function() {
                                const rowData = dt.row($(this).closest('tr')).data();
                                if (rowData) {
                                    if (rowData.id_assignwo) {
                                        hasAssignedWO = true;
                                        return; // skip data ini, tapi lanjut ke checkbox lain
                                    } else {
                                        selectedData.push(rowData);
                                    }
                                }
                            });

                            if (hasAssignedWO) {
                                Swal.fire({
                                    title: 'Some WO Already Assigned',
                                    text: 'Some selected Work Orders have already been assigned and were skipped.',
                                    icon: 'warning',
                                    showClass: {
                                        popup: 'animate__animated animate__shakeX'
                                    },
                                    customClass: {
                                        confirmButton: 'btn btn-primary waves-effect waves-light'
                                    },
                                    buttonsStyling: false
                                });
                            }

                            if (selectedData.length === 0) {
                                Swal.fire({
                                    title: 'No Valid Rows Selected',
                                    text: 'Please select at least one unassigned Work Order to assign a team.',
                                    icon: 'warning',
                                    showClass: {
                                        popup: 'animate__animated animate__shakeX'
                                    },
                                    customClass: {
                                        confirmButton: 'btn btn-primary waves-effect waves-light'
                                    },
                                    buttonsStyling: false
                                });
                                return;
                            }

                            // Isi info di modal
                            $('#assignTeamInfo').text(
                                `You are assigning a team to ${selectedData.length} selected row(s).`
                            );

                            // Referensi tbody
                            const $tbody = $('#assignWoTable tbody');

                            // Buat promise untuk proses appending rows
                            const fillTableRows = new Promise((resolve) => {
                                const dataRowsHtml = selectedData.map(row => {
                                    $row = $(`<tr data-id="${row.id}">
                                        <input type="hidden" name="id_wo[]" value="${row.id}" required/>
                                        <td><button class="btn btn-danger btn-sm"> <i class="ti ti-trash"></i></button></td>
                                        <td>
                                          <div class="form-group">
                                            <label class="d-none" >Slot Schedule</label>
                                            <select name="slot[]" class="form-select" data-allow-clear="true"
                                                data-url="{{ route('masterData-getData') }}" data-mode="getSlotSchedule" data-id="id" data-text="slot_name"
                                                data-withattribute="true" required>
                                              <option></option>
                                            </select>
                                          </div>
                                        </td>
                                        <td class="times"></td>
                                        <td class="message"></td>
                                        <td>${row.no_wo_klien}</td>
                                        <td>${row.cabang_name}</td>
                                        <td>${row.customer_name}</td>
                                        <td>${row.alamat}</td>
                                        <td>${moment(row.date_wo).format('D MMMM YYYY')}</td>
                                        <td>${row.typewo_name}</td>
                                        <td>${row.jenis_name}</td>
                                    </tr>`)
                                    return $row;
                                });
                                $tbody.append(dataRowsHtml);
                                resolve(); // Tandai selesai
                            });
                            const assignModal = new bootstrap.Modal(assignModalElement);

                            fillTableRows.then(() => {
                                initializeSelect2($tbody);
                            }).then(() => {
                                assignModal.show();
                            });
                        }
                    }
                ]
            });

            // Klik baris => toggle checkbox dan class 'selected'
            $('#orderTable tbody').on('click', 'tr', function(e) {
                const tag = e.target.tagName.toLowerCase();
                const isCheckbox = e.target.type === 'checkbox';
                const isInsideLinkOrButton = $(e.target).closest('a, button').length > 0;

                if (isCheckbox || isInsideLinkOrButton) return;

                const $checkbox = $(this).find('input[type="checkbox"]');
                if ($checkbox.length) {
                    const willCheck = !$checkbox.prop('checked');
                    $checkbox.prop('checked', willCheck).trigger(
                        'change'); // trigger untuk updateSelectAllState
                    $(this).toggleClass('selectedrow', willCheck); // update class selected
                }
            });

            // Saat checkbox berubah => update .selected dan header checkbox
            $('#orderTable tbody').on('change', 'input[type="checkbox"]', function() {
                const $row = $(this).closest('tr');
                const isChecked = $(this).is(':checked');
                $row.toggleClass('selectedrow', isChecked); // toggle class berdasarkan state checkbox
                updateSelectAllState();
            });

            // Saat header checkbox berubah => semua checkbox ikut
            $('#selectAll').on('change', function() {
                const isChecked = $(this).is(':checked');

                $('#orderTable tbody input[type="checkbox"]').each(function() {
                    $(this).prop('checked', isChecked).trigger(
                        'change'); // trigger untuk sinkronisasi .selected dan header
                });
            });

            const assignModalElement = document.getElementById('assignTeamModal');
            assignModalElement.addEventListener('shown.bs.modal', function() {
                assignWoTable = $('#assignWoTable').DataTable({
                    paging: false,
                    searching: true,
                    ordering: true,
                    scrollX: true,
                    scrollY: '300px',
                    buttons: false,
                    buttons: [],
                    perfectScroll: true, // Jika ini bukan opsi bawaan, pastikan tidak error
                });

                $('#assignWoTable').find('[name="slot[]"]').on('change', function() {
                    const $select = $(this);
                    const $row = $select.closest('tr');
                    const $tdTime = $row.find('.times');
                    const selectedOption = $select.find('option:checked');

                    let flag_special = selectedOption.data('flag_special');
                    let time_1 = selectedOption.data('time_1');
                    let time_2 = selectedOption.data('time_2');
                    if (flag_special === 0 && moment(time_2, 'HH:mm').isBefore(moment())) {
                        Swal.fire({
                            title: 'Invalid Time',
                            text: 'Slot time cannot be in the past. Change to special slot.',
                            timer: 2000,
                            showConfirmButton: false,
                            icon: 'error',
                            willClose: () => {
                                const $optionSpecial = $select.find('option').filter(
                                    function() {
                                        return $(this).data('flag_special') === 1;
                                    });

                                if ($optionSpecial.length) {
                                    $select.val($optionSpecial.val()).trigger('change');
                                    assignWoTable.order([0, 'asc']).draw();
                                } else {
                                    // fallback jika tidak ditemukan
                                    $select.val('').trigger('change');
                                    assignWoTable.order([0, 'asc']).draw();
                                }
                            }
                        });
                        return;
                    } else if (time_1 === undefined || time_2 === undefined) {
                        $tdTime.html('');
                        return;
                    }
                    $row.find('.message').text('').css('background-color', 'transparent');

                    let readonly = true;
                    if (flag_special) {
                        time_1 = moment().format('HH:mm');
                        time_2 = moment().add(2, 'hours').format('HH:mm');
                        readonly = false;
                    }

                    // Replace time input HTML
                    $tdTime.html(`
                        <div class="d-flex gap-2 align-items-center">
                            <input type="time" name="time_1[]" class="form-control time-1" value="${time_1}" style="width:75px; ${readonly ? 'pointer-events: none;' : 'border-color: deepskyblue;'}" required>
                            <span>-</span>
                            <input type="time" name="time_2[]" class="form-control time-2" value="${time_2}" style="width:75px; ${readonly ? 'pointer-events: none;' : 'border-color: deepskyblue;'}" required>
                        </div>
                    `);

                    // Flatpickr Setup
                    const minTime = moment().format('HH:mm');
                    const fpOptions = {
                        enableTime: true,
                        noCalendar: true,
                        time_24hr: true,
                        minTime: minTime,
                        allowInput: true,
                        clickOpens: !readonly,
                        onClose: function(selectedDates, dateStr, instance) {
                            validateTime();
                        }
                    };

                    const $input1 = $tdTime.find('input.time-1');
                    const $input2 = $tdTime.find('input.time-2');

                    $input1.flatpickr(fpOptions);
                    $input2.flatpickr(fpOptions);
                    // Validasi saat close
                    const validateTime = () => {
                        const t1 = $input1.val();
                        const t2 = $input2.val();
                        const minTimeMoment = moment();
                        const t1Moment = moment(t1, 'HH:mm');
                        const t2Moment = moment(t2, 'HH:mm');
                        if (t1 && t2 && moment(t1, 'HH:mm').isAfter(moment(t2, 'HH:mm'))) {
                            $input1.val(moment().format('HH:mm'));
                            $input2.val(moment().add(2, 'hours').format('HH:mm'));
                        } else if (t1Moment.isBefore(minTimeMoment)) {
                            $input1.val(minTimeMoment.format('HH:mm'));
                        } else if (t2Moment.isBefore(minTimeMoment)) {
                            $input2.val(minTimeMoment.add(2, 'hours').format('HH:mm'));
                        }
                    };

                    // Redraw table (jika diperlukan)
                    assignWoTable.order([0, 'asc']).draw();
                });

                assignWoTable.order([0, 'asc']).draw();
            });

            assignModalElement.addEventListener('hidden.bs.modal', function() {
                if ($.fn.DataTable.isDataTable('#assignWoTable')) {
                    $('#assignWoTable').DataTable().destroy();
                    $('#assignWoTable tbody').empty();
                    $('#assignWoTable').find('tr select').off('change');
                }
            });
        });

        // Fungsi: update checkbox header (select all) dan indeterminate
        function updateSelectAllState() {
            const $checkboxes = $('#orderTable tbody input[type="checkbox"]');
            const total = $checkboxes.length;
            const checked = $checkboxes.filter(':checked').length;
            const selectAll = $('#selectAll').get(0);

            if (checked === 0) {
                selectAll.checked = false;
                selectAll.indeterminate = false;
            } else if (checked === total) {
                selectAll.checked = true;
                selectAll.indeterminate = false;
            } else {
                selectAll.checked = false;
                selectAll.indeterminate = true;
            }
        }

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

        function activeOrDelete(woId, flag) {
            axios.post("{{ route('service-order-list-order-ikr') }}", {
                woId,
                flag,
                mode: 'activeOrDelete'
            }, {
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(response => {
                Swal.fire({
                    title: 'Success',
                    text: response.data.message,
                    icon: 'success',
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    customClass: {
                        confirmButton: 'btn btn-primary waves-effect waves-light'
                    },
                    buttonsStyling: false
                }).then(() => {
                    $('#orderTable').DataTable().ajax.reload();
                });
            }).catch(error => {
                Swal.fire({
                    title: 'Error',
                    text: error.response.data.message || 'An error occurred while processing your request.',
                    icon: 'error',
                    showClass: {
                        popup: 'animate__animated animate__shakeX'
                    },
                    customClass: {
                        confirmButton: 'btn btn-primary waves-effect waves-light'
                    },
                    buttonsStyling: false
                });
            })
        }

        $('#assignWoForm').off('submit').on('submit', function(event) {
            event.preventDefault();
            const formData = new FormData(this);
            formData.append('mode', 'assignWo')

            axios.post("{{ route('ikr-operations-assign-team') }}", formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(response => {
                Swal.fire({
                    title: 'Success',
                    text: response.data.message,
                    icon: 'success',
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    customClass: {
                        confirmButton: 'btn btn-primary waves-effect waves-light'
                    },
                    buttonsStyling: false
                }).then(() => {
                    $('#assignTeamModal').modal('hide');
                    $('#orderTable').DataTable().ajax.reload();
                });
            }).catch(error => {
                Swal.fire({
                    title: 'Error',
                    text: error.response.data.message ||
                        'An error occurred while processing your request.',
                    icon: 'error',
                    showClass: {
                        popup: 'animate__animated animate__shakeX'
                    },
                    customClass: {
                        confirmButton: 'btn btn-primary waves-effect waves-light'
                    },
                    buttonsStyling: false
                });
            });
        })
    </script>
@endsection
