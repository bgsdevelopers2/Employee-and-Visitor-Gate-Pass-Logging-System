<?php
$userId = current_user_id();
$meta = $conn->queryOne('SELECT id, firstname, middlename, lastname, username, avatar, type FROM users WHERE id = ? LIMIT 1', [$userId]);
if (!$meta) {
    $meta = [];
}
?>
<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title">My Account</h3>
  </div>
  <div class="card-body">
    <div class="container-fluid">
      <div id="msg"></div>
      <form action="" id="manage-user" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo (int) $userId; ?>">
        <div class="form-group">
          <label for="firstname">First Name</label>
          <input type="text" name="firstname" id="firstname" class="form-control" value="<?php echo e($meta['firstname'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
          <label for="lastname">Last Name</label>
          <input type="text" name="lastname" id="lastname" class="form-control" value="<?php echo e($meta['lastname'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" name="username" id="username" class="form-control" value="<?php echo e($meta['username'] ?? ''); ?>" required autocomplete="off">
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" name="password" id="password" class="form-control" value="" autocomplete="new-password">
          <small><i>Leave this blank if you don't want to change your password. Minimum 6 characters.</i></small>
        </div>
        <div class="form-group">
          <label for="avatarFile" class="control-label">Avatar</label>
          <div class="custom-file">
            <input type="file" class="custom-file-input" id="avatarFile" name="img" accept="image/png,image/jpeg" onchange="displayImg(this, $(this))">
            <label class="custom-file-label" for="avatarFile">Choose file (PNG/JPG)</label>
          </div>
        </div>
        <div class="form-group d-flex justify-content-center">
          <img src="<?php echo e(validate_image($meta['avatar'] ?? '')); ?>" alt="Avatar" id="cimg" class="img-fluid img-thumbnail">
        </div>
      </form>
    </div>
  </div>
  <div class="card-footer">
    <button class="btn btn-sm btn-primary" type="submit" form="manage-user">Update</button>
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
        $('#msg').html($('<div>').addClass('alert alert-danger').text('An error occurred while updating your account.'));
        end_loader();
      },
      success: function (resp) {
        if (resp && resp.status === 'success') {
          location.reload();
        } else {
          var msg = (resp && resp.msg) ? resp.msg : 'Unable to save changes.';
          $('#msg').html($('<div>').addClass('alert alert-danger').text(msg));
          end_loader();
        }
      }
    });
  });
</script>
