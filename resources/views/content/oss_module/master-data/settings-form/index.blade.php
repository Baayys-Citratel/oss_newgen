@php
    $configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Settings Form')

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/bs-stepper/bs-stepper.scss', 'resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss', 'resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss', 'resources/assets/vendor/libs/@form-validation/form-validation.scss', 'resources/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.scss'])
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js'])
@endsection


@section('content')
    <style>
        .offcanvas.offcanvas-end {
            width: calc(100vw - 1000px);
        }

        .offcanvas-footer {
            position: sticky;
            bottom: -26px;
            background-color: #fff;
            /* Warna latar belakang, bisa disesuaikan */
            padding: 1rem;
            border-top: 1px solid #dee2e6;
            /* Garis pemisah atas */
            display: flex;
            justify-content: flex-end;
            /* Tombol ke kanan */
            z-index: 10;
            /* Supaya di atas konten lain */
        }
    </style>
    <!-- Role Table -->
    <div class="card">
        <div class="card-header">
            <h4 class="mb-1">Settings Form</h4>
        </div>
        <div class="card-datatable table-responsive">
            <table class="table datatables-users border-top" id="rolesTable">
                <thead>
                    <tr class="head">
                        <th>#</th>
                        <th>Column Name</th>
                        <th>Client</th>
                        <th>WO Type</th>
                        <th>Field Type</th>
                        <th>Required</th>
                        <th>Sort</th>
                        <th>Active?</th>
                        <th>Create By</th>
                        <th>Create Date</th>
                        <th>Updated By</th>
                        <th>Updated Date</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
    <!--/ Role Table -->
    <form id="formUpdateRecord">
        <div class="offcanvas offcanvas-end" id="update-record">
            <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title" id="exampleModalLabel">Update Fee WO</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-header border-bottom">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="SelectAll">
                    <label class="form-check-label fw-bold" for="SelectAll">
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
    </form>
@endsection


@section('page-script')
    {{-- @vite(['resources/assets/js/app-access-roles.js', 'resources/assets/js/modal-add-role.js']) --}}
    <script>
        var table;
        $(document).ready(function() {
            table = $('#rolesTable').DataTable({
                orderCellsTop: true,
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
                    }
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
                drawCallback: function(settings, json) {
                    $('#rolesTable thead tr:eq(1) th').off('click').css('pointer', 'auto');
                }
            });

            $('#rolesTable thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo('#rolesTable thead');

            $('.filters th').each(function(colIdx) {
                var $filterCell = $(this);
                var $headerCell = $('#rolesTable thead tr.head th').eq(colIdx);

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

            $('#SelectAll').on('change', function() {
                const isChecked = $(this).is(':checked');
                $('#wizard-detail-order input[type="checkbox"]').prop('checked', isChecked);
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
                const indeterminate = menus.some(menu => {
                    return menu.details && menu.details.some(detail => detail.isChecked);
                });
                const selectAll = menus.every(menu => {
                    return menu.details && menu.details.every(detail => detail.isChecked);
                });
                if (indeterminate == true) {
                    $('#SelectAll').prop('indeterminate', true);
                } else if (selectAll == true) {
                    $('#SelectAll').prop('checked', true);
                }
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

        $('#formUpdateRecord').off('submit').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData();
            const groupedMenus = new Map();

            $('#wizard-detail-order input[type="checkbox"]:checked').each(function() {
                const checkbox = $(this);
                const menuId = parseInt(checkbox.attr('name').match(/menu_details\[(\d+)\]/)[1]);
                const detailId = parseInt(checkbox.val());

                if (!groupedMenus.has(menuId)) {
                    groupedMenus.set(menuId, []);
                }
                groupedMenus.get(menuId).push(detailId);
            });

            const result = Array.from(groupedMenus.entries()).map(([menu_id, detail_ids]) => ({
                menu_id,
                detail_id: detail_ids
            }));

            formData.append('selected_menus', JSON.stringify(result));

            // Untuk debug
            for (let pair of formData.entries()) {
                console.log(pair[0] + ':', pair[1]);
            }
        });
    </script>
@endsection
