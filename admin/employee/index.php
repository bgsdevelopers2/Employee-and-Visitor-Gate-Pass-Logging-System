<?php
$employees = $conn->queryAll(
    'SELECT e.id, e.employee_code, e.fullname, e.status, e.date_created, e.date_updated, '
    . 'COALESCE(d.name, \'N/A\') AS department_name, COALESCE(g.name, \'N/A\') AS designation_name '
    . 'FROM employee_list e '
    . 'LEFT JOIN department_list d ON e.department_id = d.id '
    . 'LEFT JOIN designation_list g ON e.designation_id = g.id '
    . 'ORDER BY e.fullname ASC, e.id DESC'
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
    <h3 class="card-title">List of Employees</h3>
    <div class="card-tools">
      <a href="<?php echo e(base_url . 'admin/?page=employee/manage_employee'); ?>" id="create_new" class="btn btn-flat btn-sm btn-primary">
        <span class="fas fa-plus"></span> Add New Employee
      </a>
    </div>
  </div>
  <div class="card-body">
    <div class="container-fluid table-responsive">
      <table class="table table-hover table-striped" id="employee-table">
        <colgroup>
          <col width="5%">
          <col width="14%">
          <col width="9%">
          <col width="25%">
          <col width="25%">
          <col width="10%">
          <col width="12%">
        </colgroup>
        <thead>
          <tr>
            <th>#</th>
            <th>Date Created</th>
            <th>Avatar</th>
            <th>Employee</th>
            <th>Company Info</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; foreach ($employees as $row): ?>
          <tr>
            <td class="text-center"><?php echo $i++; ?></td>
            <td><?php echo e(date('Y-m-d H:i', strtotime($row['date_created']))); ?></td>
            <td class="text-center">
              <img src="<?php echo e(validate_image('uploads/employee-' . (int) $row['id'] . '.png?v=' . strtotime($row['date_updated']))); ?>" class="img-avatar img-thumbnail p-0 border-2" alt="Employee Avatar">
            </td>
            <td>
              <p class="m-0">
                <small>
                  <span class="text-muted">Code: </span><span><?php echo e($row['employee_code']); ?></span><br>
                  <span class="text-muted">Name: </span><span><?php echo e($row['fullname']); ?></span>
                </small>
              </p>
            </td>
            <td>
              <p class="m-0">
                <small>
                  <span class="text-muted">Department: </span><span><?php echo e($row['department_name']); ?></span><br>
                  <span class="text-muted">Position: </span><span><?php echo e($row['designation_name']); ?></span>
                </small>
              </p>
            </td>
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
                <a class="dropdown-item" href="<?php echo e(base_url . 'admin/?page=employee/view_employee&id=' . (int) $row['id']); ?>"><span class="fa fa-eye text-dark mr-1"></span> View</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?php echo e(base_url . 'admin/?page=employee/manage_employee&id=' . (int) $row['id']); ?>"><span class="fa fa-edit text-primary mr-1"></span> Edit</a>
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
      _conf('Are you sure you want to delete this Employee permanently?', 'delete_employee', [Number($(this).attr('data-id'))]);
    });
    $('#employee-table td, #employee-table th').addClass('py-1 px-2 align-middle');
    $('#employee-table').DataTable();
  });

  function delete_employee(id) {
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Master.php?f=delete_employee',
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
