<style>
  .user-img {
    height: 26px;
    width: 26px;
    object-fit: cover;
  }
  .btn-rounded {
    border-radius: 50px;
  }
</style>
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-dark border border-light border-top-0 border-left-0 border-right-0 text-sm bg-lightblue">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="<?php echo e(base_url); ?>" class="nav-link"><?php echo e(!isMobileDevice() ? $_settings->info('name') : $_settings->info('short_name')); ?> - Admin</a>
    </li>
  </ul>
  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <li class="nav-item">
      <div class="btn-group nav-link">
        <button type="button" class="btn btn-rounded badge badge-light dropdown-toggle dropdown-icon d-flex align-items-center" data-toggle="dropdown">
          <img src="<?php echo e(validate_image($_settings->userdata('avatar'))); ?>" class="img-circle elevation-1 user-img mr-2" alt="User Image">
          <span><?php echo e(ucwords(trim($_settings->userdata('firstname') . ' ' . $_settings->userdata('lastname')))); ?></span>
          <span class="sr-only">Toggle Dropdown</span>
        </button>
        <div class="dropdown-menu dropdown-menu-right" role="menu">
          <a class="dropdown-item" href="<?php echo e(base_url); ?>admin/?page=user"><span class="fa fa-user mr-1"></span> My Account</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="<?php echo e(base_url); ?>classes/Login.php?f=logout"><span class="fas fa-sign-out-alt mr-1"></span> Logout</a>
        </div>
      </div>
    </li>
  </ul>
</nav>
<!-- /.navbar -->
