@php
    $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'List Ticket OM')

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/bs-stepper/bs-stepper.scss', 'resources/assets/vendor/libs/datatables-fixedcolumns-bs5/fixedcolumns.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.scss', 'resources/assets/vendor/libs/@form-validation/form-validation.scss'])
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js'])
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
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
                    <input type="text" name="dateFrom" id="dateFrom" class="d-none" {{-- style="display: none" --}}
                        value="{{ date('d-m-Y') }}">

                    <input type="text" name="dateTo" id="dateTo" class="d-none" {{-- style="display: none" --}}
                        value="{{ date('d-m-Y') }}">
                </div>
                <div class="col-3 form-group">
                    <label for="client">Client</label>
                    <select name="client" id="client" class="form-select" data-allow-clear="true"
                        data-url="{{ route('masterData-getData') }}" data-mode="getClient" data-id="id"
                        data-text="initial" data-add-text="klien_name">
                    </select>
                </div>
                <div class="col-3 form-group">
                    <label for="region">Region</label>
                    <select name="region" id="region" class="form-select" data-allow-clear="true"
                        data-url="{{ route('masterData-getData') }}" data-mode="getRegion" data-id="id" data-text="name">
                        <!-- Options will be dynamically generated -->
                    </select>
                </div>
                <div class="col-2 mt-4">
                    <button class="btn btn-primary" id="filterButton"
                        onclick="table.ajax.reload(null, false);">Filter</button>
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-3">
        <div class="card-header">
            <h5 class="card-title mb-0">List Ticket</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="orderTable">
                    <thead>
                        <tr class="head">
                            <th style="width: 10%">#</th>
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
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('page-script')
    @vite(['resources/assets/js/cards-advance.js'])
    <script>
        var table;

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

        $(document).ready(function() {
            table = $('#orderTable').DataTable({
                ajax: {
                    url: "{{ route('service-order-list-order-om') }}",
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
                columns: [{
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
                                <button class="btn btn-primary btn-sm" onclick="detailModal(this, ${data})"><i class="fa fa-info-circle fs-6"></i></button>
                                ${$activeOrDelete}
                              </div>
                            `;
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
                            return `<a href="#" onclick="installationData(this)" data-id="${row.id}">${data}</a>`;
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
                orderCellsTop: true,
                columnDefs: [{
                    targets: 0,
                    orderable: false,
                    searchable: false,
                    className: 'text-center',
                    width: '5%'
                }],
                order: [
                    [3, 'asc']
                ],
                responsive: true,
                fixedHeader: true,
                fixedColumns: true,
                // scrollY: 'calc(100vh - 460px)',
                serverSide: true,
                processing: true,
                language: {
                    paginate: {
                        next: '<i class="ti ti-chevron-right ti-sm"></i>',
                        previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                    }
                },
                drawCallback: function(settings, json) {
                    $('#orderTable thead tr:eq(1) th').off('click').css('pointer', 'auto');
                }
            });

            $('#orderTable thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo('#orderTable thead');

            $('.filters th').each(function(colIdx) {
                var $filterCell = $(this);
                var $headerCell = $('#orderTable thead tr.head th').eq(colIdx);

                var headerText = $headerCell.text().trim();

                // Jika kolom adalah kolom '#', hapus filter
                if (headerText === '#') {
                    $headerCell.attr('rowspan', 2).text('#');
                    $filterCell.remove();
                    return;
                }

                // Tambahkan input filter
                $('<input>', {
                        type: 'text',
                        class: 'form-control bg-white text-black',
                        placeholder: 'Search ' + headerText
                    }).appendTo($filterCell.empty())
                    .on('keyup change', debounce(function() {
                        if (table.column(colIdx).search() !== this.value) {
                            table.column(colIdx).search(this.value).draw();
                        }
                    }, 500)); // Delay 500ms
            });

            $('#formFilter select').each(function() {
                var $select = $(this);

                var url = $select.data('url');
                var mode = $select.data('mode');
                var id = $select.data('id');
                var text = $select.data('text');
                var addText = $select.data('add-text');

                if (url) {
                    populateDataSelect($select[0], url, mode, id, text, addText);
                }
            })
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
            axios.post("{{ route('service-order-list-order-om') }}", {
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

        function installationData(e) {
            var id = $(e).closest('tr').data('id')

            toastr.info('Under development! Thank you!', 'Info');
        }

        function activeOrDelete(woId, flag) {
            axios.post("{{ route('service-order-list-order-om') }}", {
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

        function populateDataSelect(e, url, mode, id, text, addText) {
            if (!url) return;

            // Hapus data-url untuk mencegah fetch ulang
            $(e).removeAttr('data-url');

            axios.post(url, {
                mode
            }, {
                headers: {
                    'Content-Type': 'application/json',
                    'x-csrf-token': '{{ csrf_token() }}',
                    'CKTApiKey': 'Ckt!@#2023'
                }
            }).then(response => {
                const data = response.data.data || [];
                const $select = $(e);
                const labelText = $select.closest('.form-group').find('label').text() || 'Item';

                // Bersihkan dan tambahkan placeholder
                $select.empty().append(new Option('Select ' + labelText, '', true, true));

                data.forEach(item => {
                    const value = item[id];
                    const label = item[text] ?? item[addText] ?? 'Unknown';
                    const option = new Option(label, value, false, false);
                    $select.append(option);
                });

                // Hindari membungkus ulang jika sudah dibungkus
                if (!$select.parent().hasClass('position-relative')) {
                    $select.wrap('<div class="position-relative"></div>');
                }

                // Inisialisasi select2
                $select.select2({
                    placeholder: 'Select ' + labelText,
                    dropdownParent: $select.parent(),
                    dropdownAutoWidth: true
                });
            }).catch(error => {
                console.error('Error populating select:', error);
            });
        }
    </script>
@endsection
