@php
    $configData = Helper::appClasses();
    use Illuminate\Support\Facades\Cookie;
@endphp<!-- BEGIN: Vendor JS-->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

@vite([
    'resources/assets/vendor/libs/jquery/jquery.js',
    'resources/assets/vendor/libs/popper/popper.js',
    'resources/assets/vendor/js/bootstrap.js',
    'resources/assets/vendor/libs/node-waves/node-waves.js',
    'resources/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js',
    'resources/assets/vendor/libs/hammer/hammer.js',
    'resources/assets/vendor/libs/typeahead-js/typeahead.js',
    'resources/assets/vendor/js/menu.js',
    'resources/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js',
    'resources/assets/vendor/libs/select2/select2.js',
    'resources/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js',
    'resources/assets/vendor/libs/toastr/toastr.js',
    'resources/assets/vendor/libs/sweetalert2/sweetalert2.js',
    'resources/assets/vendor/libs/moment/moment.js',
    'resources/assets/vendor/libs/flatpickr/flatpickr.js',
    'resources/assets/vendor/libs/@form-validation/popular.js',
    'resources/assets/vendor/libs/@form-validation/bootstrap5.js',
    'resources/assets/vendor/libs/@form-validation/auto-focus.js',
    'resources/assets/vendor/libs/block-ui/block-ui.js',
])

@yield('vendor-script')
<!-- END: Page Vendor JS-->
<!-- BEGIN: Theme JS-->
@vite(['resources/assets/js/main.js'])

<!-- END: Theme JS-->
<!-- Pricing Modal JS-->
@stack('pricing-script')
<!-- END: Pricing Modal JS-->
<!-- BEGIN: Page JS-->
<script>
    $(function() {
        formatLabelsWithAsterisk();
        initializeSelectElements();
        handleUnauthorizedAccess();
    });

    function formatLabelsWithAsterisk() {
        $('label').each(function() {
            const $label = $(this);
            if ($label.html().includes('*')) {
                $label.html($label.html().replace('*', '<span class="text-danger">*</span>'));
            }
        });
    }

    function initializeSelectElements() {
        $('select:not([class*="flatpickr"])').each(function() {
            const $select = $(this);
            const options = extractSelectOptions($select);
            if (options.url) {
                populateDataSelect($select[0], options);
            } else {
                initSelect2($select);
            }
        });
    }

    function extractSelectOptions($select) {
        const rawWhere = $select.data('where')?.split(',') ?? [];
        const where = rawWhere.length > 0 ?
            Object.fromEntries(rawWhere.map(pair => {
                const [key, val] = pair.split(':');
                return [key, parseInt(val)];
            })) : [];

        return {
            url: $select.data('url'),
            mode: $select.data('mode'),
            id: $select.data('id'),
            text: $select.data('text'),
            addText: $select.data('add-text'),
            withattribute: $select.data('withattribute') ?? false,
            customlabel: $select.data('customlabel') ?? false,
            value: $select.data('value') ?? null,
            where
        };
    }

    function initSelect2($select) {
        const labelText = $select.closest('.form-group').find('label').text().replace(/\*$/, '') || 'Item';
        if (!$select.parent().hasClass('position-relative')) {
            $select.wrap('<div class="position-relative"></div>');
        }
        $select.select2({
            placeholder: `Select ${labelText}`,
            dropdownParent: $select.parent(),
            dropdownAutoWidth: true,
            allowClear: true,
        });
    }

    function handleUnauthorizedAccess() {
        if (document.cookie.includes('no_access')) {
            Swal.fire({
                icon: 'error',
                title: 'Unauthorized',
                text: 'You do not have permission',
            }).then(() => {
                document.cookie = "no_access=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
            });
        }
    }

    function debounce(func, delay) {
        let timer;
        return function() {
            clearTimeout(timer);
            timer = setTimeout(() => func.apply(this, arguments), delay);
        };
    }

    function applyPerfectScrollbars() {
        document.querySelectorAll(
            '[style*="overflow"], [style*="overflow-x"], [style*="overflow-y"], [class="overflow-auto"]').forEach(
            el => {
                if (!el.offsetParent || el._ps_instance) return;
                const style = window.getComputedStyle(el);
                const scrollY = ['auto', 'scroll'].includes(style.overflowY);
                const scrollX = ['auto', 'scroll'].includes(style.overflowX);

                if (scrollY || scrollX) {
                    try {
                        el._ps_instance = new PerfectScrollbar(el, {
                            wheelPropagation: false
                        });
                    } catch (e) {
                        console.warn('PerfectScrollbar init failed for:', el, e);
                    }
                }
            });
    }

    function populateDataSelect(el, options) {
        const $select = $(el).removeAttr('data-url');
        const labelText = $select.closest('.form-group').find('label').text() || 'Item';

        const formData = {
            mode: options.mode,
            ...options.where
        };

        axios.post(options.url, formData, {
            headers: {
                'Content-Type': 'application/json',
                'x-csrf-token': '{{ csrf_token() }}',
                'CKTApiKey': 'Ckt!@#2023'
            }
        }).then(res => {
            const data = res.data.data || [];
            $select.empty().append(new Option(`Select ${labelText}`, '', true, true));

            data.forEach(item => {
                const val = item[options.id];
                let label = item[options.text] ?? item[options.addText] ?? 'Unknown';
                let option;

                if (options.withattribute && options.mode === 'getSlotSchedule') {
                    label += ` (${item['time_1']} - ${item['time_2']})`;
                    option = new Option(label, val, false, false);
                    option.setAttribute('data-time_1', item.time_1);
                    option.setAttribute('data-time_2', item.time_2);
                    option.setAttribute('data-flag_special', item.flag_special);
                } else if (options.customlabel && options.mode === 'getTeam') {
                    label = `${item.team_name} | ${item.member.join(' | ')}`;
                    option = new Option(label, val, false, false);
                } else {
                    option = new Option(label, val, false, val == options.value);
                }

                $select.append(option);
            });

            if (!$select.parent().hasClass('position-relative')) {
                $select.wrap('<div class="position-relative"></div>');
            }

            const $modal = $select.closest('.modal');
            $select.select2({
                placeholder: `Select ${labelText.replace(/\*$/, '')}`,
                dropdownParent: $modal.length > 0 ? $modal : $select.parent(),
                allowClear: true,
            });
        }).catch(console.error);
    }

    function initializeSelect2(from) {
        from.find('select').each(function() {
            const $select = $(this);
            const options = extractSelectOptions($select);
            if (options.url) {
                populateDataSelect($select[0], options);
            } else {
                initSelect2($select);
            }
        });
    }

    function BlockSection(e) {
        e.block({
            message: `
              <div class="d-flex justify-content-center">
                  <p class="mb-0">Please wait...</p>
                  <div class="sk-wave m-0">
                      <div class="sk-rect sk-wave-rect"></div>
                      <div class="sk-rect sk-wave-rect"></div>
                      <div class="sk-rect sk-wave-rect"></div>
                      <div class="sk-rect sk-wave-rect"></div>
                      <div class="sk-rect sk-wave-rect"></div>
                  </div>
              </div>
          `,
            css: {
                backgroundColor: 'transparent',
                color: '#fff',
                border: '0'
            },
            overlayCSS: {
                opacity: 0.5
            }
        });
    }

    function UnblockSection(e) {
        e.unblock();
    }

    function installationData(e, data) {
        const token = document.querySelector('meta[name=csrf-token]').content;
        const form = Object.assign(document.createElement('form'), {
            method: 'POST',
            action: "{{ route('installationWO') }}",
            target: '_blank',
            innerHTML: `
              <input type="hidden" name="_token" value="${token}">
              <input type="hidden" name="id" value="${data}">
          `
        });
        document.body.appendChild(form);
        form.submit();
        form.remove();
    }

    function teamDetail(id_wo) {
        axios.post("{{ $API_BACKEND_OSS . '/api/v1/wo/assign-detail' }}", {
            id_wo
        }, {
            headers: {
                'CKTApiKey': 'Ckt!@#2023',
                'Authorization': 'Bearer ' + '{{ Cookie::get('api_token') }}'
            }
        }).then(response => {
            const data = response.data.data[0];
            $('#teamName').text(data.team_name);

            const carousel = $('#team-info').find('.carousel-inner').html('');
            const members = data.member_details;
            const perSlide = 2;
            const totalSlides = Math.ceil(members.length / perSlide);

            for (let i = 0; i < totalSlides; i++) {
                const slide = $('<div>').addClass(`carousel-item ${i === 0 ? 'active' : ''}`);
                const row = $('<div>').addClass('row g-4');

                for (let j = 0; j < perSlide; j++) {
                    const index = i * perSlide + j;
                    if (index >= members.length) break;

                    const member = members[index].karyawan;
                    const photo = member.photo_path ?
                        `https://api-presence.citratel-app.net/${member.photo_path}` :
                        '/assets/img/avatars/default.webp';

                    const col = $(`
                      <div class="col-md-6">
                          <div class="card shadow-sm border-0 h-100" style="border-radius: 1rem;">
                              <div class="card-body p-4">
                                  <div class="row align-items-center">
                                      <div class="col-4 text-center">
                                          <img src="${photo}" class="img-fluid rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
                                      </div>
                                      <div class="col-8">
                                          <h5 class="fw-bold mb-1 text-dark">${member.name}</h5>
                                          <p class="text-muted mb-1">${member.jabatanEntity.jabatan_name}</p>
                                          <p class="text-muted small mb-0">${member.no_karyawan}</p>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  `);
                    row.append(col);
                }

                slide.append(row);
                carousel.append(slide);
            }

            $('#team-info').find('button').remove();
            if (members.length > 2) {
                $('#team-info').append(`
                  <button class="carousel-control-prev" type="button" data-bs-target="#team-info" data-bs-slide="prev">
                      <span class="carousel-control-prev-icon"></span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#team-info" data-bs-slide="next">
                      <span class="carousel-control-next-icon"></span>
                  </button>
              `);
            }
        });
    }
</script>

@yield('page-script')
<!-- END: Page JS-->
