<?php
require_once dirname(__DIR__, 2) . '/config.php';
if (!is_admin()) {
    http_response_code(403);
    echo '<div class="alert alert-danger mb-0">Access Denied.</div>';
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$dept = $id > 0 ? $conn->queryOne('SELECT * FROM department_list WHERE id = ? LIMIT 1', [$id]) : null;
?>
<style>
  #uni_modal .modal-footer {
    display: none;
  }
</style>
<div class="container-fluid">
  <?php if (!$dept): ?>
    <div class="alert alert-warning mb-0">Department not found.</div>
  <?php else: ?>
    <dl>
      <dt class="text-info">Name:</dt>
      <dd class="pl-3"><?php echo e($dept['name']); ?></dd>
      <dt class="text-info">Description:</dt>
      <dd class="pl-3"><?php echo e($dept['description']); ?></dd>
      <dt class="text-info">Status:</dt>
      <dd class="pl-3">
        <?php if ((int) $dept['status'] === 1): ?>
          <span class="badge badge-success rounded-pill">Active</span>
        <?php else: ?>
          <span class="badge badge-danger rounded-pill">Inactive</span>
        <?php endif; ?>
      </dd>
    </dl>
  <?php endif; ?>
</div>
<div class="form-group mb-0">
  <div class="d-flex justify-content-end align-items-center">
    <button class="btn btn-dark btn-flat" type="button" data-dismiss="modal">Close</button>
  </div>
</div>
