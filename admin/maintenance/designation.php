<?php
$designations = $conn->queryAll('SELECT * FROM designation_list ORDER BY name ASC, id ASC');
?>
<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title">List of Designations</h3>
    <div class="card-tools">
      <a href="javascript:void(0)" id="create_new" class="btn btn-flat btn-sm btn-primary"><span class="fas fa-plus"></span> Add New</a>
    </div>
  </div>
  <div class="card-body">
    <div class="container-fluid table-responsive">
      <table class="table table-hover table-striped" id="designation-table">
        <colgroup>
          <col width="5%">
          <col width="16%">
          <col width="24%">
          <col width="28%">
          <col width="12%">
          <col width="15%">
        </colgroup>
        <thead>
          <tr>
            <th>#</th>
            <th>Date Created</th>
            <th>Name</th>
            <th>Description</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; foreach ($designations as $row): ?>
          <tr>
            <td class="text-center"><?php echo $i++; ?></td>
            <td><?php echo e(date('Y-m-d H:i', strtotime($row['date_created']))); ?></td>
            <td><?php echo e($row['name']); ?></td>
            <td class="text-truncate-1"><?php echo e($row['description']); ?></td>
            <td class="text-center">
              <?php if ((int) $row['status'] === 1): ?>
                <span class="badge badge-success rounded-pill">Active</span>
              <?php else: ?>
                <span class="badge badge-danger rounded-pill">Inactive</span>
              <?php endif; ?>
            </td>
            <td align="center">
              <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                Action
                <span class="sr-only">Toggle Dropdown</span>
              </button>
              <div class="dropdown-menu" role="menu">
                <a class="dropdown-item view_data" href="javascript:void(0)" data-id="<?php echo (int) $row['id']; ?>"><span class="fa fa-eye text-dark mr-1"></span> View</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item edit_data" href="javascript:void(0)" data-id="<?php echo (int) $row['id']; ?>"><span class="fa fa-edit text-primary mr-1"></span> Edit</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?php echo (int) $row['id']; ?>"><span class="fa fa-trash text-danger mr-1"></span> Delete</a>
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
      _conf('Are you sure you want to delete this Designation permanently?', 'delete_designation', [Number($(this).attr('data-id'))]);
    });
    $('#create_new').on('click', function () {
      uni_modal("<i class='fa fa-plus'></i> Add New Designation", _base_url_ + 'admin/maintenance/manage_designation.php', 'mid-large');
    });
    $('.edit_data').on('click', function () {
      uni_modal("<i class='fa fa-edit'></i> Edit Designation Details", _base_url_ + 'admin/maintenance/manage_designation.php?id=' + encodeURIComponent($(this).attr('data-id')), 'mid-large');
    });
    $('.view_data').on('click', function () {
      uni_modal("<i class='fa fa-list'></i> Designation Details", _base_url_ + 'admin/maintenance/view_designation.php?id=' + encodeURIComponent($(this).attr('data-id')), '');
    });
    $('#designation-table td, #designation-table th').addClass('py-1 px-2 align-middle');
    $('#designation-table').DataTable();
  });

  function delete_designation(id) {
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Master.php?f=delete_designation',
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
