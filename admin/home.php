<?php
$today = date('Y-m-d');
$deptCount = (int) $conn->scalar('SELECT COUNT(*) FROM department_list WHERE status = 1', [], 0);
$desigCount = (int) $conn->scalar('SELECT COUNT(*) FROM designation_list WHERE status = 1', [], 0);
$empCount = (int) $conn->scalar('SELECT COUNT(*) FROM employee_list WHERE status = 1', [], 0);
$todayEmpLogs = (int) $conn->scalar('SELECT COUNT(*) FROM logs WHERE date(date_created) = ?', [$today], 0);
$todayVisitorLogs = (int) $conn->scalar('SELECT COUNT(*) FROM visitor_logs WHERE date(date_created) = ?', [$today], 0);
$userCount = is_admin() ? (int) $conn->scalar('SELECT COUNT(*) FROM users WHERE id != 1', [], 0) : 0;
?>
<h1>Welcome to <?php echo e($_settings->info('name')); ?></h1>
<hr>
<div class="row">
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box bg-light shadow">
      <span class="info-box-icon bg-info elevation-1"><i class="fas fa-building"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Active Departments</span>
        <span class="info-box-number text-right"><?php echo $deptCount; ?></span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box bg-light shadow">
      <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-list"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Active Designations</span>
        <span class="info-box-number text-right"><?php echo $desigCount; ?></span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box bg-light shadow">
      <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-user-friends"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Active Employees</span>
        <span class="info-box-number text-right"><?php echo $empCount; ?></span>
      </div>
    </div>
  </div>

  <?php if (is_admin()): ?>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box bg-light shadow">
      <span class="info-box-icon bg-teal elevation-1"><i class="fas fa-users"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">System Users</span>
        <span class="info-box-number text-right"><?php echo $userCount; ?></span>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box bg-light shadow">
      <span class="info-box-icon bg-success elevation-1"><i class="fas fa-id-card"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Today's Employee Logs</span>
        <span class="info-box-number text-right"><?php echo $todayEmpLogs; ?></span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box bg-light shadow">
      <span class="info-box-icon bg-secondary elevation-1"><i class="fas fa-user-clock"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Today's Visitor Logs</span>
        <span class="info-box-number text-right"><?php echo $todayVisitorLogs; ?></span>
      </div>
    </div>
  </div>
</div>
