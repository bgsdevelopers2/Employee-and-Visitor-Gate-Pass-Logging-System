<?php
$users = $conn->queryAll(
    "SELECT id, firstname, lastname, username, avatar, type FROM users WHERE id != 1 ORDER BY firstname ASC, lastname ASC, id ASC"
);
?>
<style>
  .img-avatar {
    width: 45px;
    height: 45px;
    object-fit: cover;
    object-position: center center;
    border-radius: 100%;
  }
</style>
<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title">List of System Users</h3>
    <div class="card-tools">
      <a href="<?php echo e(base_url . 'admin/?page=user/manage_user'); ?>" class="btn btn-flat btn-sm btn-primary"><span class="fas fa-plus"></span> Create New</a>
    </div>
  </div>
  <div class="card-body">
    <div class="container-fluid table-responsive">
      <table class="table table-hover table-striped" id="users-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Avatar</th>
            <th>Name</th>
            <th>Username</th>
            <th>User Type</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; foreach ($users as $row): ?>
          <tr>
            <td class="text-center"><?php echo $i++; ?></td>
            <td class="text-center"><img src="<?php echo e(validate_image($row['avatar'])); ?>" class="img-avatar img-thumbnail p-0 border-2" alt="user_avatar"></td>
            <td><?php echo e(ucwords($row['firstname'] . ' ' . $row['lastname'])); ?></td>
            <td><p class="m-0 truncate-1"><?php echo e($row['username']); ?></p></td>
            <td><p class="m-0"><?php echo ((int) $row['type'] === 1) ? 'Administrator' : 'Staff'; ?></p></td>
            <td align="center">
              <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                Action
                <span class="sr-only">Toggle Dropdown</span>
              </button>
              <div class="dropdown-menu" role="menu">
                <a class="dropdown-item" href="<?php echo e(base_url . 'admin/?page=user/manage_user&id=' . (int) $row['id']); ?>"><span class="fa fa-edit text-primary mr-1"></span> Edit</a>
                <?php if ((int) $row['id'] !== current_user_id()): ?>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?php echo (int) $row['id']; ?>"><span class="fa fa-trash text-danger mr-1"></span> Delete</a>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script>
  $(document).ready(function () {
    $('.delete_data').on('click', function () {
      _conf('Are you sure you want to delete this User permanently?', 'delete_user', [Number($(this).attr('data-id'))]);
    });
    $('#users-table td, #users-table th').addClass('py-1 px-2 align-middle');
    $('#users-table').DataTable();
  });

  function delete_user(id) {
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Users.php?f=delete',
      method: 'POST',
      data: { id: id },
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
          alert_toast((resp && resp.msg) || 'An error occurred.', 'error');
          end_loader();
        }
      }
    });
  }
</script>
