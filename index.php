<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once __DIR__ . '/inc/header.php'; ?>
<body class="hold-transition login-page dark-mode">
  <style>
    body {
      background-image: url("<?php echo e(validate_image($_settings->info('cover'))); ?>");
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      min-height: 100vh;
    }
    .login-title {
      text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.85);
      background: rgba(15, 23, 42, 0.55);
      backdrop-filter: blur(4px);
    }
    .admin-entry-link {
      position: fixed;
      top: 16px;
      right: 16px;
      z-index: 1000;
    }
    .kiosk-clock {
      font-size: 0.95rem;
      opacity: 0.9;
      letter-spacing: 0.03em;
    }
  </style>

  <div class="admin-entry-link">
    <a href="<?php echo e(base_url); ?>admin/login.php" class="btn btn-sm btn-dark shadow rounded-pill px-3 font-weight-bold" style="border: 1px solid rgba(255,255,255,0.25);">
      <i class="fas fa-user-shield mr-1"></i> Admin Login
    </a>
  </div>

  <div class="text-center py-3 px-4 rounded my-4 login-title">
    <h1 class="mb-1"><b><?php echo e($_settings->info('name')); ?></b></h1>
    <div id="kiosk-clock" class="kiosk-clock"></div>
  </div>

  <div class="w-100 px-3 pb-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="card card-primary card-tabs shadow-lg">
          <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="panel-tab" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="custom-tabs-one-employees-tab" data-toggle="pill" href="#custom-tabs-one-employees" role="tab" aria-controls="custom-tabs-one-employees" aria-selected="true">
                  <i class="fas fa-id-badge mr-1"></i> Employees
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="custom-tabs-one-visitors-tab" data-toggle="pill" href="#custom-tabs-one-visitors" role="tab" aria-controls="custom-tabs-one-visitors" aria-selected="false">
                  <i class="fas fa-user-clock mr-1"></i> Visitors
                </a>
              </li>
            </ul>
          </div>
          <div class="card-body">
            <div class="tab-content" id="panel-tab-Content">
              <div class="tab-pane fade active show" id="custom-tabs-one-employees" role="tabpanel" aria-labelledby="custom-tabs-one-employees-tab">
                <div class="container-fluid py-4">
                  <form action="" id="employee-log-form">
                    <input type="hidden" name="type" value="1">
                    <div class="row justify-content-center">
                      <div class="col-md-9">
                        <div class="form-group text-center">
                          <label for="employee_code">Please enter your Employee Code</label>
                          <input type="text" id="employee_code" name="employee_code" class="form-control form-control-lg rounded-0 text-center" placeholder="e.g. 2026-0001" autofocus autocomplete="off" required>
                        </div>
                        <div class="form-group text-center mt-4">
                          <button class="btn btn-lg rounded-pill btn-primary elog px-4 col-5 mr-2" type="button" data-type="1">
                            <i class="fas fa-sign-in-alt mr-1"></i> In
                          </button>
                          <button class="btn btn-lg rounded-pill btn-danger elog px-4 col-5" type="button" data-type="2">
                            <i class="fas fa-sign-out-alt mr-1"></i> Out
                          </button>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>

              <div class="tab-pane fade" id="custom-tabs-one-visitors" role="tabpanel" aria-labelledby="custom-tabs-one-visitors-tab">
                <div class="container-fluid py-3">
                  <form action="" id="visitor-log-form">
                    <input type="hidden" name="type" value="1">
                    <div class="row justify-content-center">
                      <div class="col-md-9">
                        <div class="form-group">
                          <label for="name">Full Name</label>
                          <input type="text" id="name" name="name" class="form-control rounded-0" autocomplete="off" required>
                        </div>
                        <div class="form-group">
                          <label for="contact">Contact #</label>
                          <input type="text" id="contact" name="contact" class="form-control rounded-0" autocomplete="off" required>
                        </div>
                        <div class="form-group">
                          <label for="address">Address</label>
                          <textarea rows="2" id="address" name="address" class="form-control rounded-0" autocomplete="off"></textarea>
                        </div>
                        <div class="form-group">
                          <label for="purpose">Purpose of Visit</label>
                          <textarea rows="2" id="purpose" name="purpose" class="form-control rounded-0" autocomplete="off" required></textarea>
                        </div>
                        <div class="form-group text-center mt-3">
                          <button class="btn btn-lg rounded-pill btn-primary elog px-4 col-5 mr-2" type="button" data-type="1">
                            <i class="fas fa-sign-in-alt mr-1"></i> In
                          </button>
                          <button class="btn btn-lg rounded-pill btn-danger elog px-4 col-5" type="button" data-type="2">
                            <i class="fas fa-sign-out-alt mr-1"></i> Out
                          </button>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <div class="card-footer text-center py-2" style="background: rgba(0, 0, 0, 0.25);">
            <a href="<?php echo e(base_url); ?>admin/login.php" class="text-light small">
              <i class="fas fa-lock mr-1"></i> Admin / Staff Login
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 4 -->
  <script src="<?php echo e(base_url); ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?php echo e(base_url); ?>dist/js/adminlte.min.js"></script>

  <script>
    function updateClock() {
      var el = document.getElementById('kiosk-clock');
      if (!el) return;
      var now = new Date();
      el.textContent = now.toLocaleString(undefined, {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      });
    }
    updateClock();
    setInterval(updateClock, 1000);

    function alert_swal(title, message, type, timer) {
      Swal.fire({
        icon: type || 'success',
        title: title || '',
        text: message || '',
        timer: timer === 0 ? undefined : (timer || 3500)
      }).then(function () {
        setTimeout(function () {
          if ($('#employee_code').is(':visible')) {
            $('#employee_code').trigger('focus');
          } else if ($('#name').is(':visible')) {
            $('#name').trigger('focus');
          }
        }, 250);
      });
    }

    $(document).ready(function () {
      $('#panel-tab .nav-link').on('shown.bs.tab', function () {
        if ($('#employee_code').is(':visible')) {
          $('#employee_code').trigger('focus');
        } else if ($('#name').is(':visible')) {
          $('#name').trigger('focus');
        }
      });

      $('.elog').on('click', function () {
        var logType = $(this).attr('data-type');
        var $form = $(this).closest('form');
        $form.find('[name="type"]').val(logType);
        $form.trigger('submit');
      });

      $('#employee-log-form').on('submit', function (e) {
        e.preventDefault();
        var $form = $(this);
        if (!$('#employee_code').val().trim()) {
          alert_swal('Employee Code Required', 'Please enter your employee code.', 'warning', 0);
          return;
        }
        start_loader();
        $.ajax({
          url: _base_url_ + 'classes/Master.php?f=log_employee',
          method: 'POST',
          data: $form.serialize(),
          dataType: 'json',
          error: function (err) {
            console.error(err);
            alert_toast('An error occurred while logging employee.', 'error');
            end_loader();
          },
          success: function (resp) {
            end_loader();
            if (resp && resp.status === 'success') {
              alert_swal(resp.title, resp.msg, 'success', 3500);
              $form.get(0).reset();
            } else {
              alert_swal((resp && resp.title) || 'Logging Failed', (resp && resp.msg) || 'Unable to record log.', 'error', 0);
            }
          }
        });
      });

      $('#visitor-log-form').on('submit', function (e) {
        e.preventDefault();
        var $form = $(this);
        if (!$('#name').val().trim() || !$('#contact').val().trim() || !$('#purpose').val().trim()) {
          alert_swal('Missing Details', 'Please enter your Name, Contact #, and Purpose.', 'warning', 0);
          return;
        }
        start_loader();
        $.ajax({
          url: _base_url_ + 'classes/Master.php?f=log_visitor',
          method: 'POST',
          data: $form.serialize(),
          dataType: 'json',
          error: function (err) {
            console.error(err);
            alert_toast('An error occurred while logging visitor.', 'error');
            end_loader();
          },
          success: function (resp) {
            end_loader();
            if (resp && resp.status === 'success') {
              alert_swal(resp.title, resp.msg, 'success', 3500);
              $form.get(0).reset();
            } else {
              alert_swal((resp && resp.title) || 'Logging Failed', (resp && resp.msg) || 'Unable to record log.', 'error', 0);
            }
          }
        });
      });
    });
  </script>
</body>
</html>
