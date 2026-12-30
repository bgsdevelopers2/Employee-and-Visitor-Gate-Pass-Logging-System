<?php
require_once dirname(__DIR__, 2) . '/config.php';
if (!is_admin()) {
    http_response_code(403);
    echo '<div class="alert alert-danger mb-0">Access Denied.</div>';
    exit;
}

$desig = null;
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id > 0) {
    $desig = $conn->queryOne('SELECT * FROM designation_list WHERE id = ? LIMIT 1', [$id]);
}
?>
<div class="container-fluid">
  <form action="" id="designation-form">
    <input type="hidden" name="id" value="<?php echo $desig ? (int) $desig['id'] : ''; ?>">
    <div class="form-group">
      <label for="name" class="control-label">Name</label>
      <input type="text" name="name" id="name" class="form-control rounded-0" value="<?php echo e($desig['name'] ?? ''); ?>" required>
    </div>
    <div class="form-group">
      <label for="description" class="control-label">Description</label>
      <textarea name="description" id="description" cols="30" rows="2" class="form-control rounded-0"><?php echo e($desig['description'] ?? ''); ?></textarea>
    </div>
    <div class="form-group">
      <label for="status" class="control-label">Status</label>
      <select name="status" id="status" class="custom-select rounded-0">
        <option value="1" <?php echo (!$desig || (int) $desig['status'] === 1) ? 'selected' : ''; ?>>Active</option>
        <option value="0" <?php echo ($desig && (int) $desig['status'] === 0) ? 'selected' : ''; ?>>Inactive</option>
      </select>
    </div>
  </form>
</div>
<script>
  $(document).ready(function () {
    $('#designation-form').on('submit', function (e) {
      e.preventDefault();
      var _this = $(this);
      $('.err-msg').remove();
      start_loader();
      $.ajax({
        url: _base_url_ + 'classes/Master.php?f=save_designation',
        data: new FormData(_this[0]),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        dataType: 'json',
        error: function (err) {
          console.error(err);
          alert_toast('An error occurred.', 'error');
          end_loader();
        },
        success: function (resp) {
          if (resp && resp.status === 'success') {
            location.reload();
          } else {
            var msg = (resp && resp.msg) ? resp.msg : 'An error occurred.';
            _this.prepend($('<div>').addClass('alert alert-danger err-msg').text(msg));
            end_loader();
          }
        }
      });
    });
  });
</script>
