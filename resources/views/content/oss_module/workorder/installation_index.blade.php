@php
    $configData = Helper::appClasses();
    use Illuminate\Support\Facades\Cookie;
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Installation WO')

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'])
    <style>
        .table-info-simple {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
            /* sama seperti .table-sm */
        }

        .table-info-simple th,
        .table-info-simple td {
            padding: 0.5rem;
            border-bottom: 1px solid #dee2e6;
        }

        .table-info-simple th {
            text-align: left;
            font-weight: bold;
        }

        .table-info-simple td {
            text-align: right;
        }

        /* Tambahan untuk proporsi foto team */
        .team-photo {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            aspect-ratio: 1/1;
            background: #f5f5f5;
            display: block;
            margin: 0 auto 10px auto;
        }
    </style>
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.js', 'resources/assets/vendor/libs/typeahead-js/typeahead.js'])
@endsection

@section('content')
    <div class="row">
        <!-- Left Column -->
        <div class="col-12 col-md-4 mb-3">
            <div class="card text-center p-3">
                <img src="/assets/img/company/cktLogo.jpg" alt="Logo" style="max-width: 150px; margin: 0 auto;">
                <div class="mb-2" id="infoClientName">Loading...</div>
                <div class="mb-3" id="infoTypeWo">Loading...</div>
                <div class="table-responsive">
                    <table class="table-info-simple">
                        <tr>
                            <th>CKT WORK ORDER ID</th>
                            <td id="infoNoWoCkt">Loading...</td>
                        </tr>
                        <tr>
                            <th>KLIEN WORK ORDER ID</th>
                            <td id="infoNoWoClient">Loading...</td>
                        </tr>
                        <tr>
                            <th>KLIEN CUSTOMER ID</th>
                            <td id="infoCustidClient">Loading...</td>
                        </tr>
                        <tr>
                            <th>WO TYPE</th>
                            <td id="infoWoType">Loading...</td>
                        </tr>
                        <tr>
                            <th>WORK TYPE</th>
                            <td id="infoWorkType">Loading...</td>
                        </tr>
                        <tr>
                            <th>STATUS</th>
                            <td><span class="badge bg-secondary" id="infoStatus">Loading...</span></td>
                        </tr>
                        <tr id="verifiedInfo" class="d-none">
                            <th>STATUS VERIFIKASI</th>
                            <td><span class="badge bg-info" id="infoStatusVerified">Loading...</span></td>
                        </tr>
                    </table>
                </div>
                <div class="d-flex justify-content-center align-items-center pt-4" style="height: 100%;">
                    <button class="btn btn-primary btn-sm">Change Status</button>
                </div>
            </div>
        </div>
        <!-- Right Column -->
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs mb-3 flex-nowrap overflow-auto" id="orderTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="data-details-tab" data-bs-toggle="tab"
                                data-bs-target="#data-details" type="button" role="tab">Data Details</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="data-teknis-tab" data-bs-toggle="tab" data-bs-target="#data-teknis"
                                type="button" role="tab">Data Teknis</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="data-team-tab" data-bs-toggle="tab" data-bs-target="#data-team"
                                type="button" role="tab">Data Team</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="data-installation-tab" data-bs-toggle="tab"
                                data-bs-target="#data-installation" type="button" role="tab">Data
                                Installation</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="data-photo-tab" data-bs-toggle="tab" data-bs-target="#data-photo"
                                type="button" role="tab">Data Photo</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity"
                                type="button" role="tab">Activity</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="geolocation-tab" data-bs-toggle="tab" data-bs-target="#geolocation"
                                type="button" role="tab">Geolocation</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="orderTabContent">
                        <div class="tab-pane fade show active" id="data-details" role="tabpanel">
                            @include('content.oss_module.workorder.includes.installationData.order_details_form')
                        </div>
                        <div class="tab-pane fade" id="data-teknis" role="tabpanel">
                            @include('content.oss_module.workorder.includes.installationData.data_teknis')
                        </div>
                        <div class="tab-pane fade" id="data-team" role="tabpanel">
                            @include('content.oss_module.workorder.includes.installationData.data_team')
                        </div>
                        <div class="tab-pane fade" id="data-installation" role="tabpanel">
                            @include('content.oss_module.workorder.includes.installationData.data_installation')
                        </div>
                        <div class="tab-pane fade" id="data-photo" role="tabpanel">
                            @include('content.oss_module.workorder.includes.installationData.data_photo')
                        </div>
                        <div class="tab-pane fade" id="activity" role="tabpanel">
                            @include('content.oss_module.workorder.includes.installationData.activity')
                        </div>
                        <div class="tab-pane fade" id="geolocation" role="tabpanel">
                            @include('content.oss_module.workorder.includes.installationData.geolocation')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-script')
    <script>
        var no_wo;
        $(function() {
            // Aktifkan tab dari localStorage jika ada
            var lastTab = localStorage.getItem('lastActiveTab');
            if (lastTab) {
                var tabTrigger = document.querySelector('[data-bs-target="' + lastTab + '"]');
                if (tabTrigger) {
                    var tab = new bootstrap.Tab(tabTrigger);
                    tab.show();
                }
            }
            // Simpan tab yang diklik ke localStorage
            document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(function(el) {
                el.addEventListener('shown.bs.tab', function(e) {
                    localStorage.setItem('lastActiveTab', e.target.getAttribute('data-bs-target'));
                });
            });

            fetchData();
            const formId = 'formOrderDetails';
            const storageKey = 'formBackup_' + formId;
            const $form = $('#' + formId);

            // Inisialisasi Select2
            $form.find('.select2').select2({
                width: '100%'
            });

            // Tombol Edit
            $form.find('button.btn-edit').on('click', function() {
                let formData = {};

                // Simpan semua nilai awal ke localStorage
                $form.find('input:not(.search-input), select, textarea').each(function() {
                    const name = $(this).attr('name');
                    if (name) {
                        formData[name] = $(this).val();
                        $(this).prop('disabled', false);
                    }
                });

                localStorage.setItem(storageKey, JSON.stringify(formData));

                $(this).addClass('d-none');
                $(this).siblings('.btn-group').removeClass('d-none');
            });

            // Tombol Cancel
            $form.find('button.btn-cancel').on('click', function() {
                const stored = localStorage.getItem(storageKey);
                if (stored) {
                    const data = JSON.parse(stored);
                    $form.find('input:not(.search-input), select, textarea').each(function() {
                        const name = $(this).attr('name');
                        if (name && data[name] !== undefined) {
                            if ($(this).is('select')) {
                                $(this).val(data[name]).trigger('change'); // Select2
                            } else {
                                $(this).val(data[name]);
                            }
                        }
                        $(this).prop('disabled', true);
                    });
                }

                localStorage.removeItem(storageKey);

                const $btnGroup = $(this).closest('.btn-group');
                $btnGroup.addClass('d-none');
                $btnGroup.siblings('.btn-edit').removeClass('d-none');
            });

            // Tombol Submit
            $form.find('button.btn-submit').on('click', function() {
                $form.find('input:not(.search-input), select, textarea').each(function() {
                    $(this).prop('disabled', true);
                });

                localStorage.removeItem(storageKey);

                const $btnGroup = $(this).closest('.btn-group');
                $btnGroup.addClass('d-none');
                $btnGroup.siblings('.btn-edit').removeClass('d-none');

                // Lanjutkan AJAX submit / form.submit() kalau perlu
                console.log('Form submitted (simulasi)');
            });

            // Bersihkan localStorage saat pindah halaman
            window.addEventListener('beforeunload', function() {
                localStorage.removeItem(storageKey);
            });


        });

        $('select, input:not(.search-input), textarea').not('#supportCenterModal *').each(function() {
            $(this).attr('disabled', true);
        });

        function fetchData() {
            id_wo = "{{ $woId }}";
            // id_wo = 1321117;
            dateFrom = moment().format('YYYY-MM-DD');
            dateTo = moment().format('YYYY-MM-DD');
            axios.post("{{ $API_BACKEND_OSS }}/api/v1/wo/wo-detail", {
                id_wo,
            }, {
                withCredentials: true,
                headers: {
                    'CKTApiKey': 'Ckt!@#2023',
                    'Authorization': 'Bearer ' + '{{ Cookie::get('api_token') }}'
                }
            }).then(response => {
                const data = response.data.data;
                no_wo = data.data_wo.no_wo
                populateDataDetails(data.data_wo);
                populateDataTeknis(data.kolom)
                populateDataTeam(data.assign_data[0])
                // populateDataInstallation(data.assign_data[0])
                // populateDataPhoto(data.assign_data[0])
                // populateDataActivity(data.assign_data[0])
                // populateDataGeolocation(data.assign_data[0])

                $('#detailModal').modal('show');
            }).then(() => {
                initializeSelect2($('#data-details'));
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
                console.error(error);

            });
        }

        function populateDataTeknis(data_technical) {
            console.log(data_technical);
        }

        function populateDataTeam(data_team) {
            const team_name = data_team.team_name;
            const base_url = "https://api-presence.citratel-app.net/";

            // Ambil template, lalu hapus dari DOM
            const template = $('#team_card').clone();
            $('#team_card').remove();

            $('#team_details').empty(); // Kosongkan isi sebelumnya jika ada

            data_team.member_details.forEach((teknisi, i) => {
                const card = template.removeAttr('id').clone(); // Clone baru untuk setiap teknisi

                // Status
                let color = 'bg-secondary';
                let text = 'Unknown';
                if (teknisi.flag_active == 1) {
                    color = 'bg-success';
                    text = 'Active';
                } else {
                    color = 'bg-danger';
                    text = 'Deactive';
                }
                card.find('#team_status').removeClass('bg-secondary bg-success bg-danger').addClass(color).text(
                    text);

                // Data lainnya
                card.find('#team_teamName').text(team_name);
                card.find('#team_formatName').text(data_team.member[i]);
                card.find('.team-photo').attr('src', base_url + teknisi.karyawan.photo_path);
                card.find('#team_atasan').text(teknisi.karyawan.atasan || '-');
                card.find('#team_jabatan').text(teknisi.karyawan.jabatanEntity.jabatan_name);
                card.find('#team_telp').text(teknisi.karyawan.mobile || '-');
                card.find('#team_region').text(teknisi.karyawan.region || '-');
                card.find('#team_head').text(teknisi.karyawan.head || '-');
                card.find('#team_area').text(teknisi.karyawan.area || '-');
                card.find('#team_cabang').text(teknisi.karyawan.cabang || '-');
                card.find('#team_joinDate').text(moment(teknisi.karyawan.join_date, "YYYY-MM-DD").format(
                    "DD MMM YYYY"));

                // WhatsApp Link
                const telp = teknisi.karyawan.mobile;
                const no_wo = data_team.no_wo || 'XXXXX'; // Pastikan ada no_wo
                const waText = encodeURIComponent(
                    `Saya dari tim HD ingin menyakan tentang WO dengan Ckt No: ${no_wo}`);
                const waLink = `https://wa.me/${telp}?text=${waText}`;
                card.find('.team_wa').attr('href', waLink);

                $('#team_details').append(card);
            });
        }

        function populateDataDetails(data_wo) {
            $('#infoClientName').text(data_wo?.klien_name);
            $('#infoTypeWo').text(data_wo?.typewo_initial);
            $('#infoNoWoCkt').text(data_wo?.no_wo);
            $('#infoNoWoClient').text(data_wo?.no_wo_klien);
            $('#infoCustidClient').text(data_wo?.customerid_klien);
            $('#infoWoType').text(data_wo?.typewo_name);
            $('#infoWorkType').text(data_wo?.tipepekerjaan.type_name);
            // $('#infoStatus').text(data_wo?.)
            // if id_result is not null
            // $('#verifiedInfo')
            // $('#infoStatusVerified').val(data_wo?.)
            $('#detailsNoWoClient').val(data_wo?.no_wo_klien)
            $('#detailsCustomerId').val(data_wo?.customerid_klien)
            $('#detailsCustomerName').val(data_wo?.customer_name)
            $('#detailsCustomerAddress').val(data_wo?.alamat)
            $('#detailsDateWo').val(moment(data_wo?.date_wo, 'YYYY-MM-DD').format('DD-MM-YYYY'));
            $('#detailsSlotTime').attr('data-value', data_wo?.id_slot);
            $('#details_region_area').attr('data-value', data_wo?.id_area);
            $('#details_cabang_team').attr('data-value', data_wo?.id_cabang);
            $('#details_release_type').attr('data-value', data_wo?.id_jenis_wo);
            $('#details_keterangan_pekerjaan').val(data_wo?.detail_pekerjaan)
            $('#details_tipe_pekerjaan').attr('data-value', data_wo?.id_tipe_pekerjaan)
            $('#details_tipe_pekerjaan').attr('data-where', `client:${data_wo?.id_klien},wotype:${data_wo?.id_tipewo}`)
            $('#details_prioritas').val(data_wo?.priority)
            $('#details_notes').val(data_wo?.notes)
        }
    </script>
@endsection
