<script>
  $(document).ready(function () {
    window.viewer_modal = function ($src) {
      $src = $src || '';
      start_loader();
      var ext = $src.split('.').pop().split('?')[0].toLowerCase();
      var view = (ext === 'mp4')
        ? $('<video>').attr({ src: $src, controls: true, autoplay: true })
        : $('<img>').attr('src', $src);
      $('#viewer_modal .modal-content video, #viewer_modal .modal-content img').remove();
      $('#viewer_modal .modal-content').append(view);
      $('#viewer_modal').modal({ show: true, backdrop: 'static', keyboard: false, focus: true });
      end_loader();
    };

    window.uni_modal = function ($title, $url, $size) {
      $title = $title || '';
      $url = $url || '';
      $size = $size || '';
      start_loader();
      $.ajax({
        url: $url,
        error: function (err) {
          console.error(err);
          alert_toast('An error occurred while loading content.', 'error');
          end_loader();
        },
        success: function (resp) {
          if (resp) {
            $('#uni_modal .modal-title').html($title);
            $('#uni_modal .modal-body').html(resp);
            if ($size !== '') {
              $('#uni_modal .modal-dialog').attr('class', 'modal-dialog ' + $size + ' modal-dialog-centered');
            } else {
              $('#uni_modal .modal-dialog').attr('class', 'modal-dialog modal-md modal-dialog-centered');
            }
            $('#uni_modal').modal({ show: true, backdrop: 'static', keyboard: false, focus: true });
          }
          end_loader();
        }
      });
    };

    window._conf = function ($msg, $func, $params) {
      $params = $params || [];
      var safeParams = $params.map(function (p) { return JSON.stringify(p); }).join(',');
      $('#confirm_modal #confirm').attr('onclick', $func + '(' + safeParams + ')');
      $('#confirm_modal .modal-body').html($msg);
      $('#confirm_modal').modal('show');
    };
  });
</script>
<footer class="main-footer text-sm">
  <strong>Copyright &copy; <?php echo date('Y'); ?> <?php echo e($_settings->info('name')); ?>.</strong>
  All rights reserved.
  <div class="float-right d-none d-sm-inline-block">
    <b><?php echo e($_settings->info('short_name')); ?></b> v2.0
  </div>
</footer>
</div>
<!-- ./wrapper -->

<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  if ($.ui && $.ui.button) {
    $.widget.bridge('uibutton', $.ui.button);
  }
</script>
<!-- Bootstrap 4 -->
<script src="<?php echo e(base_url); ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Select2 -->
<script src="<?php echo e(base_url); ?>plugins/select2/js/select2.full.min.js"></script>
<!-- DataTables -->
<script src="<?php echo e(base_url); ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo e(base_url); ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo e(base_url); ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo e(base_url); ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo e(base_url); ?>dist/js/adminlte.min.js"></script>
