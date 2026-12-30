<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo $_settings->info('title') != false ? e($_settings->info('title')) . ' | ' : ''; ?><?php echo e($_settings->info('name')); ?></title>
  <link rel="icon" href="<?php echo e(validate_image($_settings->info('logo'))); ?>" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo e(base_url); ?>plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo e(base_url); ?>dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?php echo e(base_url); ?>dist/css/custom.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="<?php echo e(base_url); ?>plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <!-- Toastr -->
  <link rel="stylesheet" href="<?php echo e(base_url); ?>plugins/toastr/toastr.min.css">
  <style>
    :root {
      --bg-img: url('<?php echo e(validate_image($_settings->info('cover'))); ?>');
    }
    #preloader {
      position: fixed;
      inset: 0;
      z-index: 99999;
      background: rgba(15, 23, 42, 0.65);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    #preloader .loader-holder {
      display: flex;
      gap: 8px;
    }
    #preloader .loader-holder div {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: #38bdf8;
      animation: loader-bounce 0.8s infinite alternate;
    }
    #preloader .loader-holder div:nth-child(2) { animation-delay: 0.15s; }
    #preloader .loader-holder div:nth-child(3) { animation-delay: 0.3s; }
    #preloader .loader-holder div:nth-child(4) { animation-delay: 0.45s; }
    @keyframes loader-bounce {
      from { transform: translateY(0); opacity: 0.6; }
      to { transform: translateY(-10px); opacity: 1; }
    }
  </style>
  <!-- jQuery -->
  <script src="<?php echo e(base_url); ?>plugins/jquery/jquery.min.js"></script>
  <!-- SweetAlert2 -->
  <script src="<?php echo e(base_url); ?>plugins/sweetalert2/sweetalert2.min.js"></script>
  <!-- Toastr -->
  <script src="<?php echo e(base_url); ?>plugins/toastr/toastr.min.js"></script>
  <script>
    var _base_url_ = <?php echo json_encode(base_url); ?>;
    var _csrf_token_ = <?php echo json_encode(csrf_token()); ?>;
  </script>
  <script src="<?php echo e(base_url); ?>dist/js/script.js"></script>
</head>
