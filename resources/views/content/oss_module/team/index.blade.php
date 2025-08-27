@php
    $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Manage Team')

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/select2/select2.scss', 'resources/assets/vendor/libs/bs-stepper/bs-stepper.scss', 'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/@form-validation/form-validation.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss'])
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/select2/select2.js', 'resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js'])
@endsection


@section('content')
    <style>
        .offcanvas.offcanvas-end {
            width: calc(100vw - 1000px);
        }

        .offcanvas-footer {
            position: sticky;
            bottom: -26px;
            /* background-color: #fff; */
            /* Warna latar belakang, bisa disesuaikan */
            padding: 1rem;
            /* border-top: 1px solid #dee2e6; */
            /* Garis pemisah atas */
            display: flex;
            justify-content: flex-end;
            /* Tombol ke kanan */
            z-index: 10;
            /* Supaya di atas konten lain */
        }
    </style>
    <!-- Team Table -->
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
                <div class="col-2 mt-5">
                    <button class="btn btn-primary" id="filterButton"
                        onclick="table.ajax.reload(null, false);">Filter</button>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header header-elements pb-1">
            <h5 class="mb-0 me-2">Team List</h5>
            <div class="btn-group ms-auto">
                <button type="button" class="btn btn-primary" onclick="createTeam()">Create Team</button>
                <button type="button" class="btn btn-primary dropdown-toggle dropdown-toggle-split"
                    data-bs-toggle="dropdown"></button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="javascript:void(0)" onclick="importTeam()">Import by Excel</a>
                </div>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="table datatables-users border-top" id="teamsTable">
                <thead>
                    <tr class="head">
                        <th>#</th>
                        <th>Team Date</th>
                        <th>Team Name</th>
                        <th>Technician List</th>
                        <th>Status</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <!--/ Team Table -->
    <div class="offcanvas offcanvas-end" id="update-record">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="exampleModalLabel">Update Team</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-header border-bottom">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="Select All">
                <label class="form-check-label fw-bold" for="Select All">
                    Select All
                </label>
            </div>
        </div>
        <div class="offcanvas-body flex-grow-1">
            <form class="update-record pt-0 row g-2" id="form-update-record" onsubmit="return false" method="POST">
                @csrf
                <div id="wizard-detail-order" class="bs-stepper vertical mt-2 shadow-none">
                </div>
            </form>
            <!-- Stepper Menu Access -->
            <div class="offcanvas-footer">
                <button type="submit" class="btn btn-primary update-record">Update</button>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" id="create-record">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title" id="exampleModalLabel">Create Team</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body flex-grow-1">
            <form class="create-record pt-0 row g-2" id="form-create-record">
                <div class="row pb-3 g-2">
                    <div class="col-lg-6 form-group">
                        <label for="date">Team Date *</label>
                        <input type="text" class="form-control datepicker_dmy" value="{{ date('d-m-Y') }}"
                            name="teamDate" id="date" placeholder="dd-mm-yyyy" autocomplete="off" required>
                    </div>
                    <div class="col-lg-6 form-group">
                        <label for="team_name">Team Name *</label>
                        <input type="text" class="form-control" maxlength="6"
                            onkeydown="if (event.key === ' ') event.preventDefault();" name="teamName" id="team_name"
                            placeholder="Team Name" required>
                        <span class="text-muted">Hanya 6 huruf</span>
                    </div>
                    <div class="col-lg-6 form-group">
                        <label for="TotalTechnician">Jumlah Teknisi *</label>
                        <select name="totalTechnician" id="TotalTechnician" class="form-select select2">
                            <option></option>
                            @foreach (range(1, 8) as $i)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-6 form-group">
                        <label for="notes">Notes Or Call Sign</label>
                        <input type="text" class="form-control" maxlength="50" name="notes" id="notes"
                            placeholder="Notes Or Call Sign">
                    </div>
                </div>
                .
            </form>
            <!-- Stepper Menu Access -->
            <div class="offcanvas-footer">
                <button type="submit" class="btn btn-primary create-record" form="form-create-record">Create</button>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" id="import-record">
        <div class="offcanvas-header border-bottom">
            <span>
                <h5 class="offcanvas-title" id="exampleModalLabel">Import Team</h5>
                <span class="text-muted">Only excel or csv</span>
            </span>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body flex-grow-1">
            <form class="import-record pt-0 row g-2" id="form-import-record" onsubmit="return false" method="POST">
                @csrf
                <div class="row pb-3 g-2">
                    <div class="col-lg-12 form-group">
                        <label for="importFile">Import File</label>
                        <input type="file" class="form-control" id="importFile" name="importFile"
                            accept=".xlsx,.xls,.csv">
                    </div>
                </div>
            </form>
            <!-- Stepper Menu Access -->
            <div class="offcanvas-footer">
                <button type="submit" class="btn btn-primary import-record">Upload</button>
            </div>
        </div>
    </div>
@endsection


@section('page-script')
    {{-- @vite(['resources/assets/js/app-access-roles.js', 'resources/assets/js/modal-add-role.js']) --}}
    <script>
        var table;
        $(document).ready(function() {
            table = $('#teamsTable').DataTable({
                orderCellsTop: true,
                ajax: {
                    url: "{{ route('masterData-getData') }}",
                    method: 'POST',
                    data: function(d) {
                        // Add additional parameters
                        d.dateFrom = moment($('#dateFrom').val(), 'DD-MM-YYYY').format('YYYY-MM-DD');
                        d.dateTo = moment($('#dateTo').val(), 'DD-MM-YYYY').format('YYYY-MM-DD');
                        d.mode = 'getTeam';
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
                            let $activeOrDelete = '';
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
                        data: 'team_date',
                        render: function(data) {
                            return moment(data).format('D MMMM YYYY');
                        }
                    },
                    {
                        data: 'team_name',
                        render: function(data, type, row) {
                            return `<span>${data}</span>`;
                        }
                    },
                    {
                        data: 'member',
                        render: function(data, type, row) {
                            const memberList = data.map(function(dt) {
                                return `<li>${dt}</li>`;
                            }).join('');

                            return `<details><summary>Details</summary><ul class="list-unstyled">${memberList}</ul></details>`;
                        }
                    },
                    {
                        data: 'flag_active',
                        render: function(data, type, row, meta) {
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
                ],
                columnDefs: [{
                    targets: 0,
                    orderable: false,
                    searchable: false,
                    className: 'text-center',
                    width: '5%'
                }],
                order: [
                    [1, 'asc']
                ],
                responsive: true,
                fixedHeader: true,
                fixedColumns: true,
                // scrollY: 'calc(100vh - 460px)',
                language: {
                    paginate: {
                        next: '<i class="ti ti-chevron-right ti-sm"></i>',
                        previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                    }
                },
                buttons: [],
                drawCallback: function(settings, json) {
                    $('#teamsTable thead tr:eq(1) th').off('click').css('pointer', 'auto');

                }
            });

            $('#teamsTable thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo('#teamsTable thead');

            $('.filters th').each(function(colIdx) {
                var $filterCell = $(this);
                var $headerCell = $('#teamsTable thead tr.head th').eq(colIdx);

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

            $('#TotalTechnician').on('change', function() {
                console.log('TotalTechnician changed:', $(this).val());

                const totalTechnician = parseInt($(this).val());
                const form = $('#form-create-record');
                form.find('.technician-row').remove();
                for (let i = 1; i <= totalTechnician; i++) {
                    form.append(`
                    <div class="col-lg-6 form-group technician-row">
                        <label>Technician ${i}</label>
                        <select name="technician[]" class="form-select select2">
                            <option></option>
                        </select>
                    </div>
                `);
                }
                // Initialize select2 for new technician selects
                initializeSelect2($('.technician-row'));
            });

            $('#form-create-record').off('submit').on('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                for (let pair of formData.entries()) {
                    console.log(pair[0] + ': ' + pair[1]);
                }
            });
        });

        $('#wizard-detail-order').on('click', '.step', function() {
            $('.step').removeClass('active');
            $(this).addClass('active');

            $('.dstepper-block').removeClass('active');
            $($(this).data('target')).addClass('active');
        });

        function showModal(e, id) {
            id = parseInt(id);
            offCanvasEl = new bootstrap.Offcanvas($('#update-record')[0]);
            axios.post("{{ route('masterData-getData') }}", {
                mode: 'getRole',
                id
            }, {
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(response => {
                // Render stepper menu access

                const menus = response.data.data.menus || [];
                let stepperHeader = '<div class="bs-stepper-header border-0 p-1">';
                let stepperContent = '<div class="bs-stepper-content p-1">';
                if (menus.length === 0) {
                    stepperHeader +=
                        '<div class="step active"><button type="button" class="step-trigger" aria-selected="true"><span class="bs-stepper-label"><span class="bs-stepper-title">No Menu</span></span></button></div>';
                    stepperContent +=
                        '<div class="content pt-4 pt-lg-0 dstepper-block active">Tidak ada menu.</div>';
                } else {
                    menus.forEach(function(menu, idx) {
                        stepperHeader += `
                            <div class="step${idx === 0 ? ' active' : ''}" data-target="#menu-step-${menu.id}">
                                <button type="button" class="step-trigger" aria-selected="${idx === 0 ? 'true' : 'false'}">
                                    <span class="bs-stepper-circle"><i class="ti ti-menu-2"></i></span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title text-uppercase">${menu.name}</span>
                                    </span>
                                </button>
                            </div>
                            ${idx < menus.length - 1 ? '<div class="line"></div>' : ''}
                        `;
                        stepperContent += `
                            <div id="menu-step-${menu.id}" class="content pt-4 pt-lg-0 dstepper-block${idx === 0 ? ' active' : ''}">
                                <div class="row g-3 mb-4">
                        `;
                        if (menu.details && menu.details.length > 0) {
                            menu.details.forEach(function(detail) {
                                const checkboxId = `menu-detail-${menu.id}-${detail.id}`;
                                stepperContent += `
                                    <div class="col-md-5 ms-5">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="${checkboxId}" name="menu_details[${menu.id}][]" value="${detail.id}" ${detail.isChecked ? 'checked' : ''}>
                                            <label class="form-check-label fw-bold" for="${checkboxId}">
                                                ${detail.detailName}
                                            </label>
                                        </div>
                                    </div>
                                `;
                            });
                        } else {
                            stepperContent += `<div class=\"col-12\">Tidak ada detail.</div>`;
                        }
                        stepperContent += '</div></div>';
                    });
                }
                stepperHeader += '</div>';
                stepperContent += '</div>';
                $('#wizard-detail-order').html('<div class="bs-stepper vertical mt-2 shadow-none">' +
                    stepperHeader + stepperContent + '</div>');
            }).finally(() => {
                offCanvasEl.show();
            });
        }

        function createTeam() {
            offCanvasEl = new bootstrap.Offcanvas($('#create-record')[0]);
            offCanvasEl.show();
        }

        function importTeam() {
            offCanvasEl = new bootstrap.Offcanvas($('#import-record')[0]);
            offCanvasEl.show();
        }
    </script>
@endsection
