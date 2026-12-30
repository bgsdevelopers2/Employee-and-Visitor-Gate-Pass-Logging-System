<?php require_once dirname(__DIR__) . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once __DIR__ . '/inc/header.php'; ?>
<body class="hold-transition login-page dark-mode">
  <style>
    body {
      background-image: url("<?php echo e(validate_image($_settings->info('cover'))); ?>");
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      min-height: 100vh;
    }
    .login-title {
      color: #fff;
      text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.85);
      background: rgba(15, 23, 42, 0.65);
      backdrop-filter: blur(4px);
    }
  </style>
  <h1 class="text-center py-3 px-4 rounded mb-4 login-title"><b><?php echo e($_settings->info('name')); ?></b></h1>
  <div class="login-box">
    <div class="card card-outline card-primary shadow-lg">
      <div class="card-header text-center">
        <a href="<?php echo e(base_url); ?>admin/login.php" class="h1"><b>Admin Login</b></a>
      </div>
      <div class="card-body">
        <p class="login-box-msg">Sign in to manage employees, visitors, and logs</p>

        <form id="login-frm" action="" method="post">
          <div class="input-group mb-3">
            <input type="text" class="form-control" autofocus name="username" placeholder="Username" autocomplete="username" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="password" class="form-control" name="password" placeholder="Password" autocomplete="current-password" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          <div class="row align-items-center">
            <div class="col-7">
              <a href="<?php echo e(base_url); ?>" class="text-sm"><i class="fas fa-arrow-left mr-1"></i> Gate Pass Kiosk</a>
            </div>
            <div class="col-5">
              <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap 4 -->
  <script src="<?php echo e(base_url); ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?php echo e(base_url); ?>dist/js/adminlte.min.js"></script>
</body>
</html>
