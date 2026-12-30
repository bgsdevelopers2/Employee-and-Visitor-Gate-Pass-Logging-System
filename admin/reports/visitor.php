<?php
$defaultFrom = date('Y-m-d', strtotime('-7 days'));
$defaultTo = date('Y-m-d');
$from = isset($_GET['from']) && is_valid_date((string) $_GET['from']) ? (string) $_GET['from'] : $defaultFrom;
$to = isset($_GET['to']) && is_valid_date((string) $_GET['to']) ? (string) $_GET['to'] : $defaultTo;

$logs = $conn->queryAll(
    'SELECT * FROM visitor_logs WHERE date(date_created) BETWEEN ? AND ? ORDER BY date_created DESC, id DESC',
    [$from, $to]
);
?>
<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title">Visitors Logs</h3>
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
      <div class="container-fluid table-responsive">
        <table class="table table-bordered table-striped" id="visitor-logs-table">
          <colgroup>
            <col width="5%">
            <col width="16%">
            <col width="18%">
            <col width="25%">
            <col width="26%">
            <col width="10%">
          </colgroup>
          <thead>
            <tr>
              <th>#</th>
              <th>Date/Time</th>
              <th>Name</th>
              <th>Details</th>
              <th>Purpose</th>
              <th>Log Type</th>
            </tr>
          </thead>
          <tbody>
            <?php $i = 1; foreach ($logs as $row): ?>
            <tr>
              <td class="text-center"><?php echo $i++; ?></td>
              <td><?php echo e(date('Y-m-d H:i:s', strtotime($row['date_created']))); ?></td>
              <td><?php echo e($row['name']); ?></td>
              <td>
                <p class="m-0">
                  <small>
                    <span class="text-muted">Contact #: </span><span><?php echo e($row['contact']); ?></span><br>
                    <span class="text-muted">Address: </span><span><?php echo e($row['address']); ?></span>
                  </small>
                </p>
              </td>
              <td><?php echo e($row['purpose']); ?></td>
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
    $('#visitor-logs-table td, #visitor-logs-table th').addClass('py-1 px-2 align-middle');
    dtTable = $('#visitor-logs-table').DataTable({ order: [[1, 'desc']] });

    $('#filter-data').on('submit', function (e) {
      e.preventDefault();
      var from = encodeURIComponent($('#from').val());
      var to = encodeURIComponent($('#to').val());
      location.href = _base_url_ + 'admin/?page=reports/visitor&from=' + from + '&to=' + to;
    });

    $('#print').on('click', function () {
      var printTitle = <?php echo json_encode($_settings->info('name')); ?>;
      var logoSrc = <?php echo json_encode(validate_image($_settings->info('logo'))); ?>;
      dtTable.destroy();
      var _el = $('<div>');
      var _head = $('head').clone();
      _head.find('title').text('Visitors Logs List - Print View');
      _el.append(_head);
      _el.append(
        '<div class="d-flex justify-content-center align-items-center mb-3">' +
        '<img src="' + logoSrc + '" width="65" height="65" class="mr-3" />' +
        '<div class="text-center"><h4>' + $('<div>').text(printTitle).html() + '</h4><h5>Visitors Logs List</h5></div>' +
        '</div><hr/>'
      );
      _el.append($('#print_out').clone().html());
      var nw = window.open('', '', 'width=1200,height=850,left=200,location=no,titlebar=yes');
      if (!nw) {
        alert_toast('Popup blocked. Please allow popups to print.', 'warning');
        dtTable = $('#visitor-logs-table').DataTable({ order: [[1, 'desc']] });
        return;
      }
      nw.document.write(_el.html());
      nw.document.close();
      setTimeout(function () {
        nw.print();
        setTimeout(function () {
          nw.close();
          dtTable = $('#visitor-logs-table').DataTable({ order: [[1, 'desc']] });
        }, 200);
      }, 400);
    });
  });
</script>
