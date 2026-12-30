(function () {
    function removePreloaderNow() {
        var el = document.getElementById('preloader');
        if (el && el.parentNode) {
            el.parentNode.removeChild(el);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(removePreloaderNow, 1500);
    });
    window.addEventListener('load', function () {
        removePreloaderNow();
    });
    setTimeout(removePreloaderNow, 4000);
})();

var _loaderTimer = null;

function start_loader() {
    if ($('#preloader').length === 0) {
        $('body').append(
            '<div id="preloader"><div class="loader-holder"><div></div><div></div><div></div><div></div></div></div>'
        );
    }
    if (_loaderTimer) {
        clearTimeout(_loaderTimer);
    }
    // Safety fallback so a failed or slow request can never leave the spinner stuck forever
    _loaderTimer = setTimeout(function () {
        end_loader();
    }, 15000);
}

function end_loader() {
    if (_loaderTimer) {
        clearTimeout(_loaderTimer);
        _loaderTimer = null;
    }
    var $p = $('#preloader');
    if ($p.length > 0) {
        $p.stop(true, true).fadeOut('fast', function () {
            $(this).remove();
        });
    }
}

window.alert_toast = function ($msg, $bg, $pos) {
    $msg = $msg || 'Notice';
    $bg = $bg || 'success';
    var Toast = Swal.mixin({
        toast: true,
        position: $pos || 'top-end',
        showConfirmButton: false,
        timer: 4500
    });
    Toast.fire({
        icon: $bg,
        title: $msg
    });
};

$(document).ready(function () {
    // Attach CSRF token header automatically to every jQuery AJAX request
    var metaToken = $('meta[name="csrf-token"]').attr('content') || (typeof _csrf_token_ !== 'undefined' ? _csrf_token_ : '');
    if (metaToken) {
        $.ajaxSetup({
            headers: { 'X-CSRF-Token': metaToken }
        });
    }

    // Admin/Staff Login Form
    $('#login-frm').submit(function (e) {
        e.preventDefault();
        var _frm = $(this);
        start_loader();
        _frm.find('.err_msg').remove();
        _frm.find('input').removeClass('is-invalid');

        $.ajax({
            url: _base_url_ + 'classes/Login.php?f=login',
            method: 'POST',
            data: _frm.serialize(),
            dataType: 'json',
            error: function (err) {
                console.error(err);
                var msg = 'Unable to sign in right now. Please try again.';
                _frm.prepend($('<div>').addClass('alert alert-danger err_msg').text(msg));
                end_loader();
            },
            success: function (resp) {
                if (resp && resp.status === 'success') {
                    location.replace(_base_url_ + 'admin/');
                    return;
                }
                var msg = (resp && resp.msg) ? resp.msg : 'Incorrect username or password.';
                _frm.prepend($('<div>').addClass('alert alert-danger err_msg').text(msg));
                _frm.find('input').addClass('is-invalid');
                _frm.find('[name="username"]').trigger('focus');
                end_loader();
            }
        });
    });

    // System Info Form
    $('#system-frm').submit(function (e) {
        e.preventDefault();
        var _this = $(this);
        $('.err_msg').remove();
        start_loader();

        $.ajax({
            url: _base_url_ + 'classes/SystemSettings.php?f=update_settings',
            data: new FormData(_this[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            dataType: 'json',
            error: function (err) {
                console.error(err);
                $('#msg').html($('<div>').addClass('alert alert-danger err_msg').text('An error occurred while saving settings.'));
                end_loader();
            },
            success: function (resp) {
                if (resp && resp.status === 'success') {
                    location.reload();
                } else {
                    var msg = (resp && resp.msg) ? resp.msg : 'An error occurred while saving settings.';
                    $('#msg').html($('<div>').addClass('alert alert-danger err_msg').text(msg));
                    end_loader();
                }
            }
        });
    });
});
