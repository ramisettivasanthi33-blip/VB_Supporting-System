// VB Support System – App JS

$(document).ready(function () {

    // Auto-dismiss alerts after 4 seconds
    setTimeout(function () {
        $('.alert').fadeOut('slow');
    }, 4000);

    // Activate current nav link
    var path = window.location.pathname;
    $('.nav-links .nav-link').each(function () {
        if ($(this).attr('href') && path.indexOf($(this).attr('href')) !== -1) {
            $(this).addClass('active');
        }
    });

    // Confirmation on destructive actions
    $('[data-confirm]').on('click', function (e) {
        if (!confirm($(this).data('confirm'))) {
            e.preventDefault();
        }
    });

    // Filter form – auto submit on select change
    $('.filter-select').on('change', function () {
        $(this).closest('form').submit();
    });

    // Tooltip init
    if ($.fn.tooltip) $('[data-toggle="tooltip"]').tooltip();
});
