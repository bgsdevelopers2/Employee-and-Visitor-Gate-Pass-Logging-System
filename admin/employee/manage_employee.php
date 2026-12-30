<?php
$emp = [];
$meta = [];
$empId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($empId > 0) {
    $row = $conn->queryOne('SELECT * FROM employee_list WHERE id = ?', [$empId]);
    if ($row !== null) {
        $emp = $row;
        $metaRows = $conn->queryAll('SELECT meta_field, meta_value FROM employee_meta WHERE employee_id = ?', [$empId]);
        foreach ($metaRows as $mr) {
            $meta[$mr['meta_field']] = $mr['meta_value'];
        }
    }
}

$deptId = isset($emp['department_id']) ? (int) $emp['department_id'] : 0;
$desigId = isset($emp['designation_id']) ? (int) $emp['designation_id'] : 0;
$departments = $conn->queryAll(
    'SELECT id, name, status FROM department_list WHERE status = 1 OR id = ? ORDER BY name ASC, id ASC',
    [$deptId]
);
$designations = $conn->queryAll(
    'SELECT id, name, status FROM designation_list WHERE status = 1 OR id = ? ORDER BY name ASC, id ASC',
    [$desigId]
);
?>
<style>
  img#cimg {
    height: 15vh;
    width: 15vh;
    object-fit: cover;
    object-position: center center;
    border-radius: 100%;
  }
  .select2-container--default .select2-selection--single {
    border-radius: 0;
  }
</style>
<div class="card card-outline card-primary">
  <div class="card-header">
    <h5 class="card-title"><?php echo !empty($emp['id']) ? "Update Employee's Details - " . e($emp['employee_code']) : 'Add New Employee'; ?></h5>
  </div>
  <div class="card-body">
    <div class="container-fluid">
      <form action="" id="employee-form" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo isset($emp['id']) ? (int) $emp['id'] : ''; ?>">
        <div class="col-md-12">
          <fieldset class="border-bottom border-info pb-2 mb-3">
            <legend class="text-info">Personal Information</legend>
            <div class="row">
              <div class="form-group col-sm-4">
                <label for="lastname" class="control-label text-info">Last Name</label>
                <input type="text" class="form-control form-control-sm rounded-0" id="lastname" name="lastname" value="<?php echo e($meta['lastname'] ?? ''); ?>" required>
              </div>
              <div class="form-group col-sm-4">
                <label for="firstname" class="control-label text-info">First Name</label>
                <input type="text" class="form-control form-control-sm rounded-0" id="firstname" name="firstname" value="<?php echo e($meta['firstname'] ?? ''); ?>" required>
              </div>
              <div class="form-group col-sm-4">
                <label for="middlename" class="control-label text-info">Middle Name</label>
                <input type="text" class="form-control form-control-sm rounded-0" id="middlename" name="middlename" value="<?php echo e($meta['middlename'] ?? ''); ?>" placeholder="optional">
              </div>
            </div>
            <div class="row">
              <div class="form-group col-sm-4">
                <label for="gender" class="control-label text-info">Gender</label>
                <select name="gender" id="gender" class="custom-select custom-select-sm rounded-0" required>
                  <?php $g = $meta['gender'] ?? 'Male'; ?>
                  <option value="Male" <?php echo $g === 'Male' ? 'selected' : ''; ?>>Male</option>
                  <option value="Female" <?php echo $g === 'Female' ? 'selected' : ''; ?>>Female</option>
                  <option value="Other" <?php echo $g === 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
              </div>
              <div class="form-group col-sm-4">
                <label for="dob" class="control-label text-info">Date of Birth</label>
                <input type="date" class="form-control form-control-sm rounded-0" id="dob" name="dob" value="<?php echo e($meta['dob'] ?? ''); ?>" required>
              </div>
              <div class="form-group col-sm-4">
                <label for="contact" class="control-label text-info">Contact #</label>
                <input type="text" class="form-control form-control-sm rounded-0" id="contact" name="contact" value="<?php echo e($meta['contact'] ?? ''); ?>" required>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-sm-12">
                <label for="address" class="control-label text-info">Address</label>
                <textarea class="form-control form-control-sm rounded-0" id="address" name="address" required placeholder="Street, Unit/Building, City, State/Province, ZIP Code"><?php echo e($meta['address'] ?? ''); ?></textarea>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-sm-4">
                <label for="email" class="control-label text-info">Email</label>
                <input type="email" class="form-control form-control-sm rounded-0" id="email" name="email" value="<?php echo e($meta['email'] ?? ''); ?>" required>
              </div>
            </div>
          </fieldset>

          <fieldset class="border-bottom border-info pb-2 mb-3">
            <legend class="text-info">Company Details</legend>
            <div class="row">
              <div class="form-group col-sm-4">
                <label for="department_id" class="control-label text-info">Department</label>
                <select name="department_id" id="department_id" class="custom-select custom-select-sm rounded-0 select2" data-placeholder="Select Department Here" required>
                  <option value="" <?php echo $deptId === 0 ? 'selected' : ''; ?> disabled>Select Department</option>
                  <?php foreach ($departments as $row): ?>
                    <option value="<?php echo (int) $row['id']; ?>" <?php echo $deptId === (int) $row['id'] ? 'selected' : ''; ?> <?php echo ((int) $row['status'] !== 1) ? 'disabled' : ''; ?>>
                      <?php echo e($row['name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group col-sm-4">
                <label for="designation_id" class="control-label text-info">Designation</label>
                <select name="designation_id" id="designation_id" class="custom-select custom-select-sm rounded-0 select2" data-placeholder="Select Designation Here" required>
                  <option value="" <?php echo $desigId === 0 ? 'selected' : ''; ?> disabled>Select Designation</option>
                  <?php foreach ($designations as $row): ?>
                    <option value="<?php echo (int) $row['id']; ?>" <?php echo $desigId === (int) $row['id'] ? 'selected' : ''; ?> <?php echo ((int) $row['status'] !== 1) ? 'disabled' : ''; ?>>
                      <?php echo e($row['name']); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <?php if (isset($emp['status'])): ?>
              <div class="form-group col-md-4">
                <label for="status" class="control-label text-info">Status</label>
                <select name="status" id="status" class="custom-select custom-select-sm rounded-0">
                  <option value="1" <?php echo (int) $emp['status'] === 1 ? 'selected' : ''; ?>>Active</option>
                  <option value="0" <?php echo (int) $emp['status'] === 0 ? 'selected' : ''; ?>>Inactive</option>
                </select>
              </div>
              <?php endif; ?>
            </div>
          </fieldset>

          <fieldset class="border-bottom border-info pb-2">
            <legend class="text-info">Employee Image</legend>
            <div class="row align-items-center">
              <div class="form-group col-sm-4">
                <div class="custom-file rounded-0">
                  <input type="file" class="custom-file-input rounded-0" id="avatar" name="avatar" accept="image/png,image/jpeg" onchange="displayImg(this, $(this))">
                  <label class="custom-file-label rounded-0" for="avatar">Choose file (PNG/JPG)</label>
                </div>
              </div>
              <div class="form-group col-sm-4 text-center">
                <img src="<?php echo e(validate_image(!empty($emp['id']) ? 'uploads/employee-' . (int) $emp['id'] . '.png?v=' . strtotime($emp['date_updated']) : '')); ?>" alt="Employee Image" id="cimg" class="img-fluid img-thumbnail">
              </div>
            </div>
          </fieldset>
        </div>
      </form>
    </div>
  </div>
  <div class="card-footer text-center">
    <button class="btn btn-flat btn-sm btn-primary" type="submit" form="employee-form">Save</button>
    <a class="btn btn-flat btn-sm btn-dark" href="<?php echo e(base_url . 'admin/?page=employee'); ?>">Cancel</a>
  </div>
</div>
<script>
  $(function () {
    $('.select2').select2({ width: '100%' });

    $('#employee-form').on('submit', function (e) {
      e.preventDefault();
      var _this = $(this);
      $('.err-msg').remove();
      start_loader();
      $.ajax({
        url: _base_url_ + 'classes/Master.php?f=save_employee',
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
            location.href = _base_url_ + 'admin/?page=employee/view_employee&id=' + resp.id;
          } else {
            var msg = (resp && resp.msg) ? resp.msg : 'An error occurred.';
            _this.prepend($('<div>').addClass('alert alert-danger err-msg').text(msg));
            end_loader();
          }
        }
      });
    });
  });

  function displayImg(input, _this) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        $('#cimg').attr('src', e.target.result);
        _this.siblings('label').text(input.files[0].name);
      };
      reader.readAsDataURL(input.files[0]);
    } else {
      $('#cimg').attr('src', <?php echo json_encode(validate_image('')); ?>);
      _this.siblings('label').text('Choose file (PNG/JPG)');
    }
  }
</script>
