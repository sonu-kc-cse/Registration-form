
$(function () {
  $('#applyForm').on('submit', function (e) {
    var errors = [];
    if ($.trim($('#name').val()).length < 3) errors.push('Name needs at least 3 characters.');
    if (!/^[6-9]\d{9}$/.test($('#phone').val())) errors.push('Enter a 10-digit mobile number.');
    if (errors.length) {
      e.preventDefault();
      $('#errors').text(errors.join(' '));
    }
  });
});