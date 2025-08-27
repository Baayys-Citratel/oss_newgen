<div class="card-datables text-nowrap">
    <table class="table table-hover" id="tableTechnicianTracking">
        <thead>
            <tr>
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

<script>
    function initTableTechnicianTracking() {
        if (!$.fn.DataTable.isDataTable(tableTechnicianTracking)) {
            tableTechnicianTracking = $('#tableTechnicianTracking').DataTable({
                perfectScroll: true,
                headerFilter: true,
                scrollX: true,
                ajax: {
                    url: "{{ route('ikr-operations-tracking-tools') }}", // Buat route ini di web.php
                    method: 'POST',
                    data: function(d) {
                        d.dateFrom = moment($('#dateFrom').val(), 'DD-MM-YYYY').format('YYYY-MM-DD');
                        d.dateTo = moment($('#dateTo').val(), 'DD-MM-YYYY').format('YYYY-MM-DD');
                        d.client = $('#client').val();
                        d.tipeWo = $('#tipeWo').val();
                        d.mode = 'dataWo';
                        return JSON.stringify(d);
                    },
                    contentType: 'application/json',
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
                serverSide: true,
                processing: true,
                language: {
                    paginate: {
                        next: '<i class="ti ti-chevron-right ti-sm"></i>',
                        previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                    }
                },
                buttons: [{
                        extend: 'copy',
                        className: 'btn-primary',
                        text: 'Copy'
                    },
                    {
                        text: 'Excel',
                        extend: 'excelHtml5',
                        className: 'btn-primary'
                    },
                    {
                        text: 'CSV',
                        extend: 'csvHtml5',
                        className: 'btn-primary'
                    },
                    {
                        text: 'Print',
                        extend: 'print',
                        className: 'btn-primary'
                    },
                    {
                        text: 'Refresh',
                        className: 'btn-primary',
                        action: function(e, dt, node, config) {
                            dt.ajax.reload(null, false);
                        }
                    }
                ]
            });
        }
    }
</script>
