<?php
$departments = $conn->queryAll('SELECT * FROM department_list ORDER BY name ASC, id ASC');
?>
<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title">List of Departments</h3>
    <div class="card-tools">
      <a href="javascript:void(0)" id="create_new" class="btn btn-flat btn-sm btn-primary"><span class="fas fa-plus"></span> Create New</a>
    </div>
  </div>
  <div class="card-body">
    <div class="container-fluid table-responsive">
      <table class="table table-bordered table-striped" id="department-table">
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
            <th>Department Name</th>
            <th>Description</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; foreach ($departments as $row): ?>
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
      _conf('Are you sure you want to delete this Department permanently?', 'delete_department', [Number($(this).attr('data-id'))]);
    });
    $('#create_new').on('click', function () {
      uni_modal("<i class='fa fa-plus'></i> Add New Department", _base_url_ + 'admin/maintenance/manage_department.php', 'mid-large');
    });
    $('.edit_data').on('click', function () {
      uni_modal("<i class='fa fa-edit'></i> Edit Department Details", _base_url_ + 'admin/maintenance/manage_department.php?id=' + encodeURIComponent($(this).attr('data-id')), 'mid-large');
    });
    $('.view_data').on('click', function () {
      uni_modal("<i class='fa fa-building'></i> Department Details", _base_url_ + 'admin/maintenance/view_department.php?id=' + encodeURIComponent($(this).attr('data-id')), '');
    });
    $('#department-table td, #department-table th').addClass('py-1 px-2 align-middle');
    $('#department-table').DataTable();
  });

  function delete_department(id) {
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Master.php?f=delete_department',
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
