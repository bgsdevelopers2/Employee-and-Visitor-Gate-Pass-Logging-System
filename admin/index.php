<?php
require_once dirname(__DIR__) . '/config.php';
require_once __DIR__ . '/inc/sess_auth.php';

// Strict allowlist for dynamic ?page= routing (prevents LFI)
$pageRoutes = [
    'home' => ['file' => 'home.php', 'roles' => [1, 2]],
    'employee' => ['file' => 'employee/index.php', 'roles' => [1, 2]],
    'employee/manage_employee' => ['file' => 'employee/manage_employee.php', 'roles' => [1, 2]],
    'employee/view_employee' => ['file' => 'employee/view_employee.php', 'roles' => [1, 2]],
    'reports/employee' => ['file' => 'reports/employee.php', 'roles' => [1, 2]],
    'reports/visitor' => ['file' => 'reports/visitor.php', 'roles' => [1, 2]],
    'user' => ['file' => 'user/index.php', 'roles' => [1, 2]],
    'maintenance/department' => ['file' => 'maintenance/department.php', 'roles' => [1]],
    'maintenance/designation' => ['file' => 'maintenance/designation.php', 'roles' => [1]],
    'user/list' => ['file' => 'user/list.php', 'roles' => [1]],
    'user/manage_user' => ['file' => 'user/manage_user.php', 'roles' => [1]],
    'system_info' => ['file' => 'system_info/index.php', 'roles' => [1]],
];

$requestedPage = isset($_GET['page']) ? trim((string) $_GET['page'], " \t\n\r\0\x0B/") : 'home';
$page = array_key_exists($requestedPage, $pageRoutes) ? $requestedPage : null;
$roleAllowed = false;
if ($page === null) {
    http_response_code(404);
} else {
    $roleAllowed = in_array(current_user_type(), $pageRoutes[$page]['roles'], true);
    if (!$roleAllowed) {
        http_response_code(403);
    }
}
?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once __DIR__ . '/inc/header.php'; ?>
<body class="sidebar-mini layout-fixed control-sidebar-slide-open layout-navbar-fixed sidebar-mini-md sidebar-mini-xs" style="height: auto;">
  <div class="wrapper">
    <?php require_once __DIR__ . '/inc/topBarNav.php'; ?>
    <?php require_once __DIR__ . '/inc/navigation.php'; ?>
    <?php if ($_settings->chk_flashdata('success')): ?>
      <script>
        alert_toast(<?php echo json_encode($_settings->flashdata('success')); ?>, 'success');
      </script>
    <?php endif; ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper pt-3" style="min-height: 567.854px;">
      <!-- Main content -->
      <section class="content">
        <div class="container-fluid">
          <?php
          if ($page === null) {
              include __DIR__ . '/404.html';
          } elseif (!$roleAllowed) {
              echo '<div class="alert alert-danger"><i class="fas fa-ban mr-1"></i> Access Denied. Administrator privileges are required to view this page.</div>';
          } else {
              $targetFile = __DIR__ . '/' . $pageRoutes[$page]['file'];
              if (is_file($targetFile)) {
                  include $targetFile;
              } else {
                  http_response_code(404);
                  include __DIR__ . '/404.html';
              }
          }
          ?>
        </div>
      </section>
      <!-- /.content -->

      <div class="modal fade" id="confirm_modal" role="dialog">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Confirmation</h5>
            </div>
            <div class="modal-body">
              <div id="delete_content"></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" id="confirm" onclick="">Continue</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="uni_modal" role="dialog">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"></h5>
            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" id="submit" onclick="$('#uni_modal form').submit()">Save</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="viewer_modal" role="dialog">
        <div class="modal-dialog modal-md" role="document">
          <div class="modal-content">
            <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
            <img src="" alt="">
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-wrapper -->
    <?php require_once __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
