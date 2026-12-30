<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4 sidebar-no-expand">
  <!-- Brand Logo -->
  <a href="<?php echo e(base_url); ?>admin/" class="brand-link bg-primary text-sm">
    <img src="<?php echo e(validate_image($_settings->info('logo'))); ?>" alt="System Logo" class="brand-image img-circle elevation-3 bg-black" style="width: 1.8rem; height: 1.8rem; max-height: unset; object-fit: scale-down; object-position: center center">
    <span class="brand-text font-weight-light"><?php echo e($_settings->info('short_name')); ?></span>
  </a>
  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar Menu -->
    <nav class="mt-4">
      <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent nav-collapse-hide-child" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="<?php echo e(base_url); ?>admin/" class="nav-link nav-home">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(base_url); ?>admin/?page=employee" class="nav-link nav-employee">
            <i class="nav-icon fas fa-user-friends"></i>
            <p>Employee List</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(base_url); ?>admin/?page=reports/employee" class="nav-link nav-reports_employee">
            <i class="nav-icon fas fa-th-list"></i>
            <p>Employee Logs</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(base_url); ?>admin/?page=reports/visitor" class="nav-link nav-reports_visitor">
            <i class="nav-icon fas fa-table"></i>
            <p>Visitors Logs</p>
          </a>
        </li>
        <?php if (is_admin()): ?>
        <li class="nav-header">Maintenance</li>
        <li class="nav-item">
          <a href="<?php echo e(base_url); ?>admin/?page=maintenance/department" class="nav-link nav-maintenance_department">
            <i class="nav-icon fas fa-building"></i>
            <p>Department List</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(base_url); ?>admin/?page=maintenance/designation" class="nav-link nav-maintenance_designation">
            <i class="nav-icon fas fa-list"></i>
            <p>Designation List</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(base_url); ?>admin/?page=user/list" class="nav-link nav-user_list">
            <i class="nav-icon fas fa-users"></i>
            <p>User List</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(base_url); ?>admin/?page=system_info" class="nav-link nav-system_info">
            <i class="nav-icon fas fa-cogs"></i>
            <p>Settings</p>
          </a>
        </li>
        <?php endif; ?>
        <li class="nav-header">Public Gate Pass</li>
        <li class="nav-item">
          <a href="<?php echo e(base_url); ?>" class="nav-link" target="_blank" rel="noopener">
            <i class="nav-icon fas fa-external-link-alt"></i>
            <p>Open Kiosk</p>
          </a>
        </li>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>
<script>
  $(document).ready(function () {
    var page = <?php echo json_encode(isset($page) ? $page : 'home'); ?>;
    var navKey = String(page).replace(/\//g, '_');
    var $active = $('.nav-link.nav-' + navKey);
    if ($active.length > 0) {
      $active.addClass('active');
    } else if (navKey.indexOf('employee_') === 0) {
      $('.nav-link.nav-employee').addClass('active');
    } else if (navKey.indexOf('user_') === 0) {
      $('.nav-link.nav-user_list').addClass('active');
    }
  });
</script>
