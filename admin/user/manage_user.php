<?php
$meta = [];
$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($editId > 0) {
    $row = $conn->queryOne('SELECT id, firstname, middlename, lastname, username, avatar, type FROM users WHERE id = ? LIMIT 1', [$editId]);
    if ($row !== null) {
        $meta = $row;
    }
}
$selectedType = isset($meta['type']) ? (int) $meta['type'] : 2;
?>
<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title"><?php echo !empty($meta['id']) ? 'Edit System User' : 'Create System User'; ?></h3>
  </div>
  <div class="card-body">
    <div class="container-fluid">
      <div id="msg"></div>
      <form action="" id="manage-user" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo isset($meta['id']) ? (int) $meta['id'] : ''; ?>">
        <div class="form-group col-md-6">
          <label for="firstname">First Name</label>
          <input type="text" name="firstname" id="firstname" class="form-control" value="<?php echo e($meta['firstname'] ?? ''); ?>" required>
        </div>
        <div class="form-group col-md-6">
          <label for="lastname">Last Name</label>
          <input type="text" name="lastname" id="lastname" class="form-control" value="<?php echo e($meta['lastname'] ?? ''); ?>" required>
        </div>
        <div class="form-group col-md-6">
          <label for="username">Username</label>
          <input type="text" name="username" id="username" class="form-control" value="<?php echo e($meta['username'] ?? ''); ?>" required autocomplete="off">
        </div>
        <div class="form-group col-md-6">
          <label for="password">Password</label>
          <input type="password" name="password" id="password" class="form-control" value="" autocomplete="new-password" <?php echo !empty($meta['id']) ? '' : 'required'; ?>>
          <?php if (!empty($meta['id'])): ?>
            <small class="text-info"><i>Leave this blank if you don't want to change the password. Minimum 6 characters.</i></small>
          <?php else: ?>
            <small class="text-muted"><i>Minimum 6 characters.</i></small>
          <?php endif; ?>
        </div>
        <div class="form-group col-md-6">
          <label for="type">User Type</label>
          <select name="type" id="type" class="custom-select" required>
            <option value="1" <?php echo $selectedType === 1 ? 'selected' : ''; ?>>Administrator</option>
            <option value="2" <?php echo $selectedType === 2 ? 'selected' : ''; ?>>Staff</option>
          </select>
        </div>
        <div class="form-group col-md-6">
          <label for="avatarFile" class="control-label">Avatar</label>
          <div class="custom-file">
            <input type="file" class="custom-file-input" id="avatarFile" name="img" accept="image/png,image/jpeg" onchange="displayImg(this, $(this))">
            <label class="custom-file-label" for="avatarFile">Choose file (PNG/JPG)</label>
          </div>
        </div>
        <div class="form-group col-md-6 d-flex justify-content-center">
          <img src="<?php echo e(validate_image($meta['avatar'] ?? '')); ?>" alt="Avatar" id="cimg" class="img-fluid img-thumbnail">
        </div>
      </form>
    </div>
  </div>
  <div class="card-footer">
    <button class="btn btn-sm btn-primary mr-2" type="submit" form="manage-user">Save</button>
    <a class="btn btn-sm btn-secondary" href="<?php echo e(base_url . 'admin/?page=user/list'); ?>">Cancel</a>
  </div>
</div>
<style>
  img#cimg {
    height: 15vh;
    width: 15vh;
    object-fit: cover;
    border-radius: 100%;
  }
</style>
<script>
  function displayImg(input, _this) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        $('#cimg').attr('src', e.target.result);
        _this.siblings('.custom-file-label').text(input.files[0].name);
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  $('#manage-user').on('submit', function (e) {
    e.preventDefault();
    start_loader();
    $('#msg').empty();
    $.ajax({
      url: _base_url_ + 'classes/Users.php?f=save',
      data: new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      method: 'POST',
      dataType: 'json',
      error: function (err) {
        console.error(err);
        $('#msg').html($('<div>').addClass('alert alert-danger').text('An error occurred while saving user.'));
        end_loader();
      },
      success: function (resp) {
        if (resp && resp.status === 'success') {
          location.href = _base_url_ + 'admin/?page=user/list';
        } else {
          var msg = (resp && resp.msg) ? resp.msg : 'Unable to save user.';
          $('#msg').html($('<div>').addClass('alert alert-danger').text(msg));
          $('html, body').animate({ scrollTop: 0 }, 'fast');
          end_loader();
        }
      }
    });
  });
</script>
