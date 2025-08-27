import flatpickr from 'flatpickr/dist/flatpickr';

try {
  window.flatpickr = flatpickr;
} catch (e) {}

export { flatpickr };

$(function () {
  var rangePickr = $('.datepickerRangedmY'),
    startDateEle = $('#dateFrom'),
    endDateEle = $('#dateTo'),
    dateFormat = 'DD-MM-YYYY';

  if (rangePickr.length) {
    rangePickr.flatpickr({
      mode: 'range',
      dateFormat: 'd-m-Y',
      locale: {
        format: dateFormat
      },
      onClose: function (selectedDates, dateStr, instance) {
        var startDate = '',
          endDate = new Date();
        if (selectedDates[0] != undefined) {
          startDate = moment(selectedDates[0]).format('DD-MM-YYYY');
          startDateEle.val(startDate);
        }
        if (selectedDates[1] != undefined) {
          endDate = moment(selectedDates[1]).format('DD-MM-YYYY');
          endDateEle.val(endDate);
        }
        $(rangePickr).trigger('change').trigger('keyup');
      }
    });
  }
});
