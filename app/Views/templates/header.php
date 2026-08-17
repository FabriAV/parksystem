<!DOCTYPE html>
<html lang="en">

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Leaflet CSS -->
  <script src="<?php echo base_url('public/plugins/leaflet/leaflet.js'); ?>"></script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="<?php echo base_url('public/dist/css/adminlte.min.css'); ?>">
  <!-- FullCalendar CSS -->
  <link rel="stylesheet" href="<?php echo base_url('public/plugins/fullcalendar/main.min.css'); ?>">
  <!-- Bootstrap 4 CSS -->
  <link rel="stylesheet" href="<?php echo base_url('public/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css'); ?>">
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">
  <!-- Select2 CSS -->
  <link rel="stylesheet" href="<?php echo base_url('public/plugins/select2/css/select2.min.css'); ?>" />
  <link rel="stylesheet" href="<?php echo base_url('public/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css'); ?>" />


  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="<?php echo base_url('public/plugins/jquery-ui/jquery-ui.min.css'); ?>">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url('public/dist/js/adminlte.js'); ?>"></script>
  <!-- FullCalendar JS -->
  <script src="<?php echo base_url('public/plugins/fullcalendar/main.min.js'); ?>"></script>
  <script src="<?php echo base_url('public/plugins/fullcalendar/locales-all.min.js'); ?>"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
  <!-- OPTIONAL  -->
  <script src="<?php echo base_url('public/plugins/chart.js/Chart.min.js'); ?>"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
  <script src="<?= base_url('public/plugins/select2/js/select2.min.js') ?>"></script>

  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  
  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="<?= base_url('public/dist/css/adminlte.min.css') ?>">
  
  <!-- CSS Personalizado del Sidebar -->
  <link rel="stylesheet" href="<?= base_url('public/css/sidebar_parqueo.css') ?>">

  <script>
    const baseUrl = '<?= base_url() ?>';
    const csrfToken = '<?= csrf_token() ?>';
    const csrfHash = '<?= csrf_hash() ?>';
  </script>

  <!-- Toggle Switch CSS -->
  <style>
    .toggle-switch {
      position: relative;
      display: inline-block;
      width: 44px;
      height: 22px;
      vertical-align: middle;
    }

    .toggle-switch input[type="checkbox"] {
      opacity: 0 !important;
      width: 0 !important;
      height: 0 !important;
      position: absolute !important;
      pointer-events: none !important;
    }

    .toggle-slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      transition: all .3s ease;
      border-radius: 22px;
      box-shadow: inset 0 0 3px rgba(0, 0, 0, 0.2);
    }

    .toggle-slider:before {
      position: absolute;
      content: "";
      height: 16px;
      width: 16px;
      left: 3px;
      bottom: 3px;
      background-color: white;
      transition: all .3s ease;
      border-radius: 50%;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }

    .toggle-switch input[type="checkbox"]:checked+.toggle-slider {
      background-color: #28a745;
    }

    .toggle-switch input[type="checkbox"]:checked+.toggle-slider:before {
      transform: translateX(22px);
    }

    .toggle-switch input[type="checkbox"]:focus+.toggle-slider {
      box-shadow: 0 0 3px #28a745;
    }

    .toggle-switch input[type="checkbox"]:disabled+.toggle-slider {
      opacity: 0.5;
      cursor: not-allowed;
    }

    .toggle-label {
      display: inline-block;
      vertical-align: middle;
      margin-left: 8px;
      font-weight: 500;
      font-size: 13px;
    }
  </style>

  <div id="meltTransitionOverlay" style="display:none;position:fixed;z-index:99999;top:0;left:0;width:100vw;height:100vh;pointer-events:none;">
    <svg id="meltSVG" width="100%" height="100%" viewBox="0 0 1920 1080" preserveAspectRatio="none" style="position:absolute;top:0;left:0;">
      <defs>
        <linearGradient id="meltGrad" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stop-color="#2c5f8d"/>
          <stop offset="100%" stop-color="#1976d2"/>
        </linearGradient>
      </defs>
      <path id="meltPath" fill="url(#meltGrad)" d="M0,0 H1920 V0 Q960,0 0,0 Z"/>
    </svg>
    <div id="meltMessageContainer" style="position:absolute;top:20%;left:0;width:100%;text-align:center;color:#fff;font-size:2.2em;font-weight:700;text-shadow:0 2px 8px #1976d2;letter-spacing:1px;">
      <span id="meltMessage" style="display:inline-block; transition: transform 1s cubic-bezier(.4,2,.6,1), opacity 1s cubic-bezier(.4,2,.6,1);">Cargando módulo de planillas... </span>
    </div>
  </div>
</head>

<body class="layout-navbar-fixed layout-fixed text-sm">
  <div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu"><i class="fas fa-bars"></i></a>
        </li>
      </ul>
      <ul class="navbar-nav ml-auto align-items-center flex-row flex-nowrap" style="gap: 10px;">
        <!-- Aquí puedes agregar elementos del header como notificaciones, perfil, etc. -->
      </ul>
    </nav>
