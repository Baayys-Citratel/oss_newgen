@php
    $configData = Helper::appClasses();
    use Illuminate\Support\Facades\Cookie;
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Create Order IKR')

@section('vendor-style')
    @vite(['resources/assets/vendor/libs/spinkit/spinkit.scss'])
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js'])
@endsection

@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3 align-items-end" id="header">
                <div class="form-group col-md-2">
                    <label class="form-label" for="client">Order From Klien *</label>
                    <select name="client" id="client" class="form-select" data-url="{{ route('masterData-getData') }}"
                        data-mode="getClient" data-id="id" data-text="initial" data-add-text="klien_name"
                        onchange="getWoTypeClient()" required>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label class="form-label" for="type_order">Type Order *</label>
                    <select class="form-select" name="type_order" id="type_order" onchange="getWorkType()" disabled
                        required>
                        {{-- <option selected disabled>Choose client first!</option> --}}
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label class="form-label">Tipe Upload</label>
                    <select class="form-select" name="tipe_upload" id="uploadType" disabled>
                        <option></option>
                        <option>Manual</option>
                        <option>Upload</option>
                    </select>
                </div>
                <div class="form-group col-md-3 d-none" id="fileUpload">
                    <label class="form-label">Upload</label>
                    <input type="file" class="form-control" name="upload_file">
                </div>
                @if (Helper::canAccess(167))
                    <div class="form-group col-md-3 d-none" id="btnUpload">
                        <div class="btn-group">
                            <button type="button" class="btn btn-info" data-bs-toggle="modal"
                                data-bs-target="#uploadExcelModal">Download Format</button>
                            <button type="button" class="btn btn-primary" onclick="submitUpload()">Upload</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- CKT Order & Additional Data -->
    <div class="row g-3" id="manualSubmit">
        <div class="col-lg-6" id="cktOrder">
            <div class="card">
                <div class="card-header pb-2">
                    <strong>CKT Order</strong>
                </div>
                <div class="card-body" style="height: calc(100vh - 405px); overflow-y: auto;">
                    <div class="row g-3">
                        <div class="form-group col-md-6">
                            <label class="form-label" for="workType">Tipe Pekerjaan *</label>
                            <select class="form-select" name="workType" id="workType" required disabled>
                                <option></option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label">Detail Pekerjaan</label>
                            <input type="text" class="form-control" name="detail_pekerjaan"
                                placeholder="Detail Pekerjaan">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label">Action / Installation Date *</label>
                            <input type="text" class="form-control datepicker_dmy" name="action_date"
                                data-dateBefore=false value="{{ date('d-m-Y') }}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label" for="slot_time">Action / Installation Slot Time</label>
                            <select name="slot_time" class="form-select" id="slot_time" data-allow-clear="true"
                                data-url="{{ route('masterData-getData') }}" data-mode="getSlotSchedule" data-id="id"
                                data-text="slot_name" data-withattribute="true" required>
                                <option></option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label">Region Area</label>
                            <select class="form-select" name="region_area" id="region_area"
                                data-url="{{ route('masterData-getData') }}" data-mode="getAreaRegion" data-id="id_region"
                                data-text="region_area" onchange="getCabangRegion()" disabled>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label" for="release_tipe">Order by Release Tipe *</label>
                            <select name="release_tipe" class="form-select" id="release_tipe" data-allow-clear="true"
                                data-url="{{ route('masterData-getData') }}" data-mode="getJenisWo" data-id="id"
                                data-text="jenis_name" required>
                                <option></option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label">Prioritas</label>
                            <input type="text" class="form-control" name="prioritas" placeholder="Priority">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label" for="target_cabang">Target Cabang Team *</label>
                            <select class="form-select" name="target_cabang" id="target_cabang" required disabled>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="2" placeholder="Notes"></textarea>
                        </div>
                    </div>
                    <!-- Client Customer Data -->
                    <div class="mt-4">
                        <h6>Client Customer Data</h6>
                        <div class="row g-3">
                            <div class="form-group col-md-6">
                                <label class="form-label">Klien Work Order ID *</label>
                                <input type="text" class="form-control" name="klien_wo_id"
                                    placeholder="Partner Work Order ID" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="form-label">Klien Customer ID *</label>
                                <input type="text" class="form-control" name="klien_customer_id"
                                    placeholder="Cust ID Klien" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="form-label">Klien Customer Name *</label>
                                <input type="text" class="form-control" name="klien_customer_name"
                                    placeholder="Customer Name" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="form-label">Klien Customer Address *</label>
                                <input type="text" class="form-control" name="klien_customer_address"
                                    placeholder="Alamat" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End CKT Order -->
        <div class="col-lg-6" id="additionalData">
            <div class="card">
                <div class="card-header pb-2">
                    <strong>Additional Data Information From Client</strong>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center"
                    style="height: calc(100vh - 405px); overflow-y: auto;" id="notice">
                    <span class="text-muted text-center">Pilih klien, tipe WO &amp; tipe Upload terlebih dahulu!</span>
                </div>
                <div class="card-body pt-0 d-none" id="additionalColumn"
                    style="height: calc(100vh - 405px); overflow-y: auto;">
                </div>
            </div>
        </div>
    </div>
    @if (Helper::canAccess(167))
        <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary d-none" id="btnSubmit">Submit</button>
        </div>
    @endif

    <!-- Modal Upload Excel -->
    <div class="modal fade" id="uploadExcelModal" tabindex="-1" aria-labelledby="uploadExcelModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadExcelModalLabel">Upload Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-grid gap-2">
                        <a href="/dokumenwo/workorder/download/area_cabang" class="btn btn-outline-secondary">Download
                            Master Area Cabang</a>
                        <a href="/dokumenwo/workorder/download/kelurahan" class="btn btn-outline-secondary">Download
                            Master Kelurahan</a>
                        <a href="/dokumenwo/workorder/download/schedule" class="btn btn-outline-secondary">Download Master
                            Schedule</a>
                        <a href="/dokumenwo/workorder/download/jenis_wo" class="btn btn-outline-secondary">Download Master
                            Jenis WO</a>
                        <a href="/dokumenwo/workorder/download/pekerjaan" class="btn btn-outline-secondary">Download
                            Master Pekerjaan</a>
                        <a href="/dokumenwo/workorder/download/format" class="btn btn-outline-secondary">Download
                            Format</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-script')
    @vite(['resources/assets/js/cards-advance.js'])
    <script>
        $(function() {
            // Handler tipe upload
            $('#uploadType').on('change', function() {
                if ($(this).val() === 'Upload') {
                    $('#btnSubmit').addClass('d-none');
                    $('#manualSubmit').addClass('d-none');
                    $('#fileUpload').removeClass('d-none');
                    $('#btnUpload').removeClass('d-none');
                    Swal.fire({
                        title: 'Information!',
                        text: `Pastikan tidak lebih dari 150 WO saat upload!`,
                        icon: 'info',
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        },
                        customClass: {
                            confirmButton: 'btn btn-primary waves-effect waves-light'
                        },
                        buttonsStyling: false
                    });
                } else if ($(this).val() === 'Manual') {
                    $('#btnSubmit').removeClass('d-none');
                    $('#manualSubmit').removeClass('d-none');
                    $('#fileUpload').addClass('d-none');
                    $('#btnUpload').addClass('d-none');
                } else {
                    $('#manualSubmit').removeClass('d-none');
                    $('#btnSubmit').addClass('d-none');
                    $('#fileUpload').addClass('d-none');
                    $('#btnUpload').addClass('d-none');
                }
            });

            // Reset dependent fields saat client berubah
            $('#client').on('change', function() {
                $('#type_order').val(null).trigger('change').attr('disabled', true);
                $('#workType').val(null).trigger('change').attr('disabled', true);
                $('#region_area').val(null).trigger('change').attr('disabled', true);
                $('#target_cabang').val(null).trigger('change').attr('disabled', true);
            });

            // Reset workType saat type_order berubah
            $('#type_order').on('change', function() {
                $('#workType').val(null).trigger('change').attr('disabled', true);
                $('#cktOrder').find('select, input, textarea').each(function() {
                    $(this).attr('disabled', true);
                });
            });

            // Reset target_cabang saat region_area berubah
            $('#region_area').on('change', function() {
                $('#target_cabang').val(null).trigger('change').attr('disabled', true);
            });

            $('#cktOrder').find('select, input, textarea').each(function() {
                $(this).attr('disabled', true);
            });
        });

        function getWoTypeClient() {
            const $select = $('#type_order');
            const clientId = $('#client').val();
            if (clientId) {
                $select.append('<option disabled selected>Loading...</option>');
                axios.post("{{ route('masterData-getData') }}", {
                    mode: 'getWoTypeClient',
                    id: clientId,
                    jenis: 'IKR'
                }, {
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(response => {
                    $select.empty().append('<option></option>');
                    if (response.data.data.length > 0) {
                        response.data.data.forEach(item => {
                            $select.append(
                                `<option value="${item.tipewo_id}">${item.tipewo_initial}</option>`);
                        });
                        $select.removeAttr('disabled');
                    } else {
                        $select.append('<option disabled>No WO Types available</option>');
                    }
                }).catch(error => {
                    $select.empty().append('<option disabled>Error fetching WO types</option>');
                    alert('Gagal mengambil data Type Order');
                });
            }
        }

        function getWorkType() {
            var $additionalData = $('#additionalData');
            const $select = $('#workType');
            let typeOrder = $('#type_order').val();
            let client = $('#client').val();
            $('#uploadType').attr('disabled', true);

            const notice = $('#notice');
            notice.removeClass('d-none');

            var additionalColumn = $('#additionalColumn');
            additionalColumn.html('');
            additionalColumn.addClass('d-none');

            if (typeOrder && client) {
                BlockSection($additionalData)
                $select.append('<option disabled selected>Loading...</option>');
                axios.post("{{ route('masterData-getData') }}", {
                    mode: 'getWorkType',
                    wotype: parseInt(typeOrder),
                    client: parseInt(client)
                }, {
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(response => {
                    $select.empty().append('<option></option>');
                    if (response.data.data.length > 0) {
                        response.data.data.forEach(item => {
                            $select.append(`<option value="${item.id}">${item.type_name}</option>`);
                        });
                        $select.removeAttr('disabled');
                    } else {
                        $select.append('<option disabled>No Work Types available</option>');
                    }

                    $('#cktOrder').find('select:not(#target_cabang), input, textarea').each(function() {
                        $(this).attr('disabled', false);
                    });

                    $('#uploadType').removeAttr('disabled');
                }).then(response => {
                    axios.post("{{ $API_BACKEND_OSS . '/api/v1/wo/additional-column' }}", {
                        "klienId": $('#client').find('option:checked').val(),
                        "TipeWoId": $('#type_order').find('option:checked').val(),
                        "checkMode": "create"
                    }, {
                        headers: {
                            "CKTApiKey": "Ckt!@#2023",
                            "Authorization": "Bearer " + "{{ Cookie::get('api_token') }}"
                        }
                    }).then(response => {
                        insertAddColumns(response.data.data)
                    }).finally(() => {
                        UnblockSection($additionalData)
                    }).catch((error) => {
                        console.error(error);
                        if (error.status == 401) {
                            Swal.fire({
                                title: 'Error',
                                text: error.response.data.message +
                                    '. Session has ended.' ||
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
                }).catch(error => {
                    UnblockSection($additionalColumn)

                    $select.empty().append('<option disabled>Error fetching Work Types</option>');
                    $('#cktOrder').find('select, input, textarea').each(function() {
                        $(this).attr('disabled', true);
                    });
                    $('#uploadType').attr('disabled', true);
                    alert('Gagal mengambil data Work Type');
                });
            } else {

            }
        }

        function getCabangRegion() {
            const $select = $('#target_cabang');
            let regionId = $('#region_area').val();
            if (regionId) {
                $select.append('<option disabled selected>Loading...</option>');
                axios.post("{{ route('masterData-getData') }}", {
                    mode: 'getCabangRegion',
                    regionId: parseInt(regionId)
                }, {
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(response => {
                    $select.empty().append('<option></option>');
                    if (response.data.data.length > 0) {
                        response.data.data.forEach(item => {
                            $select.append(
                                `<option value="${item.id}">${item.region.name} - ${item.cabangName}</option>`
                            );
                        });
                        $select.removeAttr('disabled');
                    } else {
                        $select.append('<option selected disabled>No branch available</option>');
                    }
                }).catch(error => {
                    $select.empty().append('<option selected disabled>Error fetching Cabang Region</option>');
                    alert('Gagal mengambil data Cabang Region');
                });
            }
        }

        function submitUpload() {
            toastr.info('Under development! Thank you!', 'Info');
        }

        function insertAddColumns(data) {
            const notice = $('#notice');
            notice.addClass('d-none');

            const $additionalColumn = $('#additionalColumn');
            $additionalColumn.html('').removeClass('d-none');

            const $row = $('<div class="row g-3"></div>'); // buat kontainer row
            $additionalColumn.append($row); // masukkan ke container utama

            data.forEach(k_kolomwo => {
                const valNameKolom = k_kolomwo.nama_kolom.toLowerCase().replace(/\s/g, '_');
                const required = k_kolomwo.required ? 'required' : '';
                const requiredLabel = k_kolomwo.required ? `${k_kolomwo.nama_kolom} *` : k_kolomwo.nama_kolom;
                var type = k_kolomwo.tipe || 'text';
                if (type == 'textfield') {
                    type = 'text';
                }
                const placeholder = k_kolomwo.nama_kolom;
                const maxChar = k_kolomwo.maxchar || '';
                if (type != 'selectlist') {
                    var element = $(`
                                      <div class="col-lg-6">
                                          <div class="form-group">
                                              <label class="form-label" for="${valNameKolom}">${requiredLabel}</label>
                                              <input type="${type}" class="form-control" id="${valNameKolom}" name="${valNameKolom}"
                                                  placeholder="${placeholder}" maxlength="${maxChar}" ${required}>
                                          </div>
                                      </div>
                                  `);
                } else {
                    var element = $(`
                                      <div class="col-lg-6">
                                          <div class="form-group">
                                              <label class="form-label" for="${valNameKolom}">${requiredLabel}</label>
                                              <select name="" id="" class="form-select">
                                                <option></option>
                                              </select>
                                          </div>
                                      </div>
                                  `);
                }

                $row.append(element);

                if (type == 'selectlist') {
                    const options = k_kolomwo.options;
                    $select = element.find('select');
                    options.forEach(function(item, i) {
                        option = new Option(item, i, false, false);
                        $select.append(option);
                    })
                } else if (type == 'time') {
                    $input1.flatpickr(fpOptions);
                    const fpOptions = {
                        enableTime: true,
                        noCalendar: true,
                        time_24hr: true,
                        allowInput: true,
                    };
                    const $input1 = $tdTime.find('[type="time"]');
                }
            });

            initializeSelect2($additionalColumn);
        }
    </script>
@endsection
