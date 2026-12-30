<?php
$defaultFrom = date('Y-m-d', strtotime('-7 days'));
$defaultTo = date('Y-m-d');
$from = isset($_GET['from']) && is_valid_date((string) $_GET['from']) ? (string) $_GET['from'] : $defaultFrom;
$to = isset($_GET['to']) && is_valid_date((string) $_GET['to']) ? (string) $_GET['to'] : $defaultTo;

$logs = $conn->queryAll(
    'SELECT l.id, l.employee_id, l.type, l.date_created, e.fullname, e.employee_code, e.date_updated, '
    . 'COALESCE(d.name, \'N/A\') AS department_name, COALESCE(g.name, \'N/A\') AS designation_name '
    . 'FROM logs l '
    . 'INNER JOIN employee_list e ON l.employee_id = e.id '
    . 'LEFT JOIN department_list d ON e.department_id = d.id '
    . 'LEFT JOIN designation_list g ON e.designation_id = g.id '
    . 'WHERE date(l.date_created) BETWEEN ? AND ? '
    . 'ORDER BY l.date_created DESC, l.id DESC',
    [$from, $to]
);
?>
<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title">Employee Logs</h3>
    <div class="card-tools">
      <button type="button" class="btn btn-flat btn-sm btn-success" id="print"><span class="fas fa-print"></span> Print</button>
    </div>
  </div>
  <div class="card-body">
    <fieldset class="mb-3">
      <legend class="text-info">Filter Date Range</legend>
      <form action="" id="filter-data">
        <div class="row align-items-end">
          <div class="col-md-4">
            <div class="form-group">
              <label for="from" class="control-label text-info">From</label>
              <input type="date" id="from" name="from" class="form-control form-control-sm rounded-0" value="<?php echo e($from); ?>" required>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label for="to" class="control-label text-info">To</label>
              <input type="date" id="to" name="to" class="form-control form-control-sm rounded-0" value="<?php echo e($to); ?>" required>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <button type="submit" class="btn btn-flat btn-sm btn-primary"><i class="fa fa-filter"></i> Filter</button>
            </div>
          </div>
        </div>
      </form>
    </fieldset>

    <div id="print_out">
      <style>
        .img-avatar {
          width: 45px;
          height: 45px;
          object-fit: cover;
          object-position: center center;
          border-radius: 100%;
        }
      </style>
      <div class="container-fluid table-responsive">
        <table class="table table-bordered table-striped" id="emp-logs-table">
          <colgroup>
            <col width="5%">
            <col width="16%">
            <col width="9%">
            <col width="30%">
            <col width="30%">
            <col width="10%">
          </colgroup>
          <thead>
            <tr>
              <th>#</th>
              <th>Date/Time</th>
              <th>Image</th>
              <th>Employee</th>
              <th>Employee Details</th>
              <th>Log Type</th>
            </tr>
          </thead>
          <tbody>
            <?php $i = 1; foreach ($logs as $row): ?>
            <tr>
              <td class="text-center"><?php echo $i++; ?></td>
              <td><?php echo e(date('Y-m-d H:i:s', strtotime($row['date_created']))); ?></td>
              <td class="text-center">
                <img src="<?php echo e(validate_image('uploads/employee-' . (int) $row['employee_id'] . '.png?v=' . strtotime($row['date_updated']))); ?>" class="img-avatar img-thumbnail p-0 border-2" alt="Employee Avatar">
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
                <?php if ((int) $row['type'] === 1): ?>
                  <span class="badge badge-primary rounded-pill">In</span>
                <?php else: ?>
                  <span class="badge badge-danger rounded-pill">Out</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
  var dtTable;
  $(document).ready(function () {
    $('#emp-logs-table td, #emp-logs-table th').addClass('py-1 px-2 align-middle');
    dtTable = $('#emp-logs-table').DataTable({ order: [[1, 'desc']] });

    $('#filter-data').on('submit', function (e) {
      e.preventDefault();
      var from = encodeURIComponent($('#from').val());
      var to = encodeURIComponent($('#to').val());
      location.href = _base_url_ + 'admin/?page=reports/employee&from=' + from + '&to=' + to;
    });

    $('#print').on('click', function () {
      var printTitle = <?php echo json_encode($_settings->info('name')); ?>;
      var logoSrc = <?php echo json_encode(validate_image($_settings->info('logo'))); ?>;
      dtTable.destroy();
      var _el = $('<div>');
      var _head = $('head').clone();
      _head.find('title').text('Employee Logs List - Print View');
      _el.append(_head);
      _el.append(
        '<div class="d-flex justify-content-center align-items-center mb-3">' +
        '<img src="' + logoSrc + '" width="65" height="65" class="mr-3" />' +
        '<div class="text-center"><h4>' + $('<div>').text(printTitle).html() + '</h4><h5>Employee Logs List</h5></div>' +
        '</div><hr/>'
      );
      _el.append($('#print_out').clone().html());
      var nw = window.open('', '', 'width=1200,height=850,left=200,location=no,titlebar=yes');
      if (!nw) {
        alert_toast('Popup blocked. Please allow popups to print.', 'warning');
        dtTable = $('#emp-logs-table').DataTable({ order: [[1, 'desc']] });
        return;
      }
      nw.document.write(_el.html());
      nw.document.close();
      setTimeout(function () {
        nw.print();
        setTimeout(function () {
          nw.close();
          dtTable = $('#emp-logs-table').DataTable({ order: [[1, 'desc']] });
        }, 200);
      }, 400);
    });
  });
</script>
