<?php
$emp = null;
$meta = [];
$empId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($empId > 0) {
    $emp = $conn->queryOne(
        'SELECT e.*, COALESCE(d.name, \'N/A\') AS department_name, COALESCE(g.name, \'N/A\') AS designation_name '
        . 'FROM employee_list e '
        . 'LEFT JOIN department_list d ON e.department_id = d.id '
        . 'LEFT JOIN designation_list g ON e.designation_id = g.id '
        . 'WHERE e.id = ? LIMIT 1',
        [$empId]
    );
    if ($emp !== null) {
        $metaRows = $conn->queryAll('SELECT meta_field, meta_value FROM employee_meta WHERE employee_id = ?', [$empId]);
        foreach ($metaRows as $mr) {
            $meta[$mr['meta_field']] = $mr['meta_value'];
        }
    }
}

if ($emp === null):
?>
<div class="alert alert-warning">Employee record not found. <a href="<?php echo e(base_url . 'admin/?page=employee'); ?>">Back to list</a></div>
<?php else: ?>
<div class="card card-outline card-primary">
  <div class="card-header">
    <h5 class="card-title">Employee Details</h5>
  </div>
  <div class="card-body">
    <div class="container-fluid" id="print_out">
      <style>
        img#cimg {
          height: 20vh;
          width: 20vh;
          object-fit: cover;
          object-position: center center;
          border-radius: 8px;
        }
      </style>
      <h3 class="text-info mb-3">Employee Code: <b><?php echo e($emp['employee_code']); ?></b></h3>
      <div class="row mb-3">
        <div class="col-md-4">
          <img src="<?php echo e(validate_image('uploads/employee-' . (int) $emp['id'] . '.png?v=' . strtotime($emp['date_updated']))); ?>" alt="Employee Image" class="img-fluid img-thumbnail" id="cimg">
        </div>
      </div>
      <div class="row">
        <div class="col-md-6">
          <dl>
            <dt class="text-info">Department:</dt>
            <dd class="pl-3"><?php echo e($emp['department_name']); ?></dd>
            <dt class="text-info">Designation:</dt>
            <dd class="pl-3"><?php echo e($emp['designation_name']); ?></dd>
            <dt class="text-info">Name:</dt>
            <dd class="pl-3"><?php echo e($emp['fullname']); ?></dd>
            <dt class="text-info">Gender:</dt>
            <dd class="pl-3"><?php echo e($meta['gender'] ?? ''); ?></dd>
            <dt class="text-info">Date of Birth:</dt>
            <dd class="pl-3"><?php echo !empty($meta['dob']) ? e(date('F d, Y', strtotime($meta['dob']))) : ''; ?></dd>
          </dl>
        </div>
        <div class="col-md-6">
          <dl>
            <dt class="text-info">Email:</dt>
            <dd class="pl-3"><?php echo e($meta['email'] ?? ''); ?></dd>
            <dt class="text-info">Contact #:</dt>
            <dd class="pl-3"><?php echo e($meta['contact'] ?? ''); ?></dd>
            <dt class="text-info">Address:</dt>
            <dd class="pl-3"><?php echo e($meta['address'] ?? ''); ?></dd>
            <dt class="text-info">Status:</dt>
            <dd class="pl-3">
              <?php if ((int) $emp['status'] === 1): ?>
                <span class="badge badge-success rounded-pill">Active</span>
              <?php else: ?>
                <span class="badge badge-danger rounded-pill">Inactive</span>
              <?php endif; ?>
            </dd>
          </dl>
        </div>
      </div>
    </div>
  </div>
  <div class="card-footer text-center">
    <button class="btn btn-flat btn-sm btn-success" type="button" id="print"><i class="fa fa-print"></i> Print</button>
    <a class="btn btn-flat btn-sm btn-primary" href="<?php echo e(base_url . 'admin/?page=employee/manage_employee&id=' . (int) $emp['id']); ?>"><i class="fa fa-edit"></i> Edit</a>
    <a class="btn btn-flat btn-sm btn-dark" href="<?php echo e(base_url . 'admin/?page=employee'); ?>">Back to List</a>
  </div>
</div>
<script>
  $(function () {
    $('#print').on('click', function () {
      var printTitle = <?php echo json_encode($_settings->info('name')); ?>;
      var logoSrc = <?php echo json_encode(validate_image($_settings->info('logo'))); ?>;
      var _el = $('<div>');
      var _head = $('head').clone();
      _head.find('title').text('Employee Details - Print View');
      _el.append(_head);
      _el.append(
        '<div class="d-flex justify-content-center align-items-center mb-3">' +
        '<img src="' + logoSrc + '" width="65" height="65" class="mr-3" />' +
        '<div class="text-center"><h4>' + $('<div>').text(printTitle).html() + '</h4><h5>Employee Details</h5></div>' +
        '</div><hr/>'
      );
      _el.append($('#print_out').clone().html());
      var nw = window.open('', '', 'width=1100,height=800,left=200,location=no,titlebar=yes');
      if (!nw) {
        alert_toast('Popup blocked. Please allow popups to print.', 'warning');
        return;
      }
      nw.document.write(_el.html());
      nw.document.close();
      setTimeout(function () {
        nw.print();
        setTimeout(function () { nw.close(); }, 200);
      }, 400);
    });
  });
</script>
<?php endif; ?>
