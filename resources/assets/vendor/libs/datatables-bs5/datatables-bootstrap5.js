import JSZip from 'jszip';
import pdfMake from 'pdfmake';
import 'pdfmake/build/vfs_fonts';
import 'datatables.net-bs5';
import 'datatables.net-fixedcolumns-bs5';
import 'datatables.net-fixedheader-bs5';
import 'datatables.net-select-bs5';
import 'datatables.net-buttons';
import 'datatables.net-buttons-bs5';
import 'datatables.net-buttons/js/buttons.html5';
import 'datatables.net-buttons/js/buttons.print';
import 'datatables.net-responsive';
import 'datatables.net-responsive-bs5';
import 'datatables.net-rowgroup-bs5';
import Checkbox from 'jquery-datatables-checkboxes';
import PerfectScrollbar from 'perfect-scrollbar';

// This solution related to font issues with pdfMake
pdfMake.fonts = {
  Roboto: {
    normal: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-Regular.ttf',
    bold: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-Medium.ttf',
    italics: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-Italic.ttf',
    bolditalics: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-MediumItalic.ttf'
  }
};
$.fn.dataTable.ext.Checkbox = Checkbox(window, $);
window.JSZip = JSZip;
$.fn.dataTable.ext.buttons.pdfMake = pdfMake;

// Override default DataTables settings
// --------------------------------------
$.extend(true, $.fn.dataTable.defaults, {
  dom:
    "HP<'row'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-4'B><'col-sm-12 col-md-4'f>>" +
    "<'row dt-row'<'col-sm-12'tr>>" +
    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>"
});

$.extend(true, $.fn.dataTable.Buttons.defaults, {
  dom: {
    container: {
      className: 'dataTables_button btn-group' // class bebas sesuai selera
    },
    button: {
      className: 'btn btn-sm'
    }
  }
});

// Register fitur perfectScroll
// --------------------------------------
$.fn.dataTable.ext.feature.push({
  fnInit: function (settings) {
    const opts = settings.oInit.perfectScroll;
    const $table = $(settings.nTable);

    if (opts) {
      const initPerfectScroll = () => {
        const container = $table.closest('.dataTables_scrollBody')[0];
        if (!container) {
          console.warn('[PerfectScroll] .dataTables_scrollBody not found!');
          return;
        }

        if (container._psInstance) {
          container._psInstance.destroy();
        }

        container._psInstance = new PerfectScrollbar(container, {
          wheelPropagation: false
        });
      };

      $table.on('init.dt draw.dt', initPerfectScroll);
    }

    return null;
  },
  cFeature: 'P', // harus pake ini untuk menambahkan fitur
  sFeature: 'perfectScroll'
});

// Register fitur headerFilter
// --------------------------------------
$.fn.dataTable.ext.feature.push({
  fnInit: function (settings) {
    const opts = settings.oInit.headerFilter;
    if (!opts) return null;

    const table = new $.fn.dataTable.Api(settings);
    const tableId = settings.nTable.id;

    let isHeaderFilterAppended = false;

    table.on('draw', function () {
      const $thead = $(settings.nTHead);
      const $headerRow = $thead.find('tr').first();

      if (isHeaderFilterAppended || $thead.find('tr.filters').length) return;

      const $filterRow = $headerRow.clone(false).removeClass('head').addClass('filters').appendTo($thead);

      $filterRow.find('th').each(function (colIdx) {
        const $filterCell = $(this);
        const $originalHeaderCell = $headerRow.find('th').eq(colIdx);
        const headerText = $originalHeaderCell.text().trim();

        if (
          headerText === '#' ||
          headerText === '' ||
          headerText.toLowerCase() === 'status' ||
          $originalHeaderCell.find('input[type="checkbox"]').length
        ) {
          $originalHeaderCell.attr('rowspan', 2);
          $filterCell.remove();
          return;
        }

        $('<input>', {
          type: 'text',
          class: 'form-control form-control-sm bg-white text-black',
          placeholder: `Search ${headerText}`
        })
          .appendTo($filterCell.empty())
          .on(
            'keyup change',
            debounce(function () {
              if (table.column(colIdx).search() !== this.value) {
                table.column(colIdx).search(this.value).draw();
              }
            }, 500)
          );
      });

      isHeaderFilterAppended = true;

      $filterRow.find('th').off('click').removeClass('sorting sorting_asc sorting_desc').css('cursor', 'auto');

      $headerRow.find('th.sorting_disabled').css('cursor', 'auto');
    });

    // ⏱ Tangani event saat kolom disembunyikan (responsive)
    table.on('responsive-resize', function (e, dt, columnsVisible) {
      const $filterRow = $(settings.nTHead).find('tr.filters');
      if (!$filterRow.length) return;

      // Ambil semua th filter yang masih ada (sudah di-skip kolom #)
      const filterThs = $filterRow.find('th');
      let visibleIdx = 0;

      // Loop seluruh kolom DT
      table.columns().every(function (i) {
        const colVisible = columnsVisible[i];

        // Hanya untuk kolom yang ada filter (yang tidak rowspan)
        const headerText = $(settings.nTHead).find('tr').first().find('th').eq(i).text().trim();
        const skip =
          headerText === '#' ||
          headerText === '' ||
          headerText.toLowerCase() === 'status' ||
          $(settings.nTHead).find('tr').first().find('th').eq(i).find('input[type="checkbox"]').length;

        if (skip) return;

        // Show/hide berdasarkan visibility
        const filterTh = filterThs.eq(visibleIdx);
        if (colVisible) {
          filterTh.show();
        } else {
          filterTh.hide();
        }

        visibleIdx++;
      });
    });

    return null;
  },
  cFeature: 'H'
});
