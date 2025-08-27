import 'bootstrap-datepicker/dist/js/bootstrap-datepicker';

$(function () {
  $('.datepicker_dmy').each(function () {
    const $input = $(this);
    const dateBefore = $input.data('datebefore');

    $input.datepicker({
      format: 'dd-mm-yyyy',
      autoclose: true,
      todayHighlight: true,
      clearBtn: true,
      startDate: dateBefore === false || dateBefore === 'false' ? new Date() : null
    });
  });
});
