<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport"   content="width=device-width, initial-scale=1">

        <title><?php echo $data['PageTitle'] ?? ''; ?></title>
        <meta name="description" content="<?php echo $data['PageDescription'] ?? ''; ?>">
        <meta name="author"      content="<?php echo $data['PageAuthor'] ?? ''; ?>">
        <meta name="keywords"    content="<?php echo $data['PageKeywords'] ?? ''; ?>">
        <meta name="robots"      content="nofollow, noindex" />

        <!-- Favicons -->
        <link rel="icon"             type="image/png"                    href="<?php echo $softConfig["URL"].'/img/favicon/mifavicon.png'; ?>">
        <link rel="shortcut icon"    type="image/x-icon"                 href="<?php echo $softConfig["URL"].'/img/favicon/mifavicon.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon"                 href="<?php echo $softConfig["URL"].'/img/favicon/mifavicon-57x57.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72"   href="<?php echo $softConfig["URL"].'/img/favicon/mifavicon-72x72.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="<?php echo $softConfig["URL"].'/img/favicon/mifavicon-114x114.png'; ?>">
        <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="<?php echo $softConfig["URL"].'/img/favicon/mifavicon-144x144.png'; ?>">

        <!-- Google Fonts -->
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i">
        <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/icon?family=Material+Icons">

        <!-- Base -->
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/bootstrap/css/bootstrap.min.css'; ?>">

        <!-- Notificaciones -->
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/sweetalert2/sweetalert2.min.css'; ?>">

        <!-- Scripts -->
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/js/jquery-3.6.0.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/js/form_functions.js'; ?>"></script>

        <!-- Material Datetimepicker -->
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/material_datetimepicker/css/bootstrap-material-datetimepicker.min.css'; ?>">
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/material_datetimepicker/js/moment-with-locales.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/material_datetimepicker/js/bootstrap-material-datetimepicker.min.js'; ?>"></script>

        <!-- Bootstrap Colorpicker -->
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/bootstrap_colorpicker/dist/css/bootstrap-colorpicker.min.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/bootstrap_colorpicker/dist/css/bootstrap-colorpicker-plus.min.css'; ?>">

        <!-- Bootstrap Touchspin -->
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/bootstrap_touchspin/src/jquery.bootstrap-touchspin.min.css'; ?>">
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/bootstrap_touchspin/src/jquery.bootstrap-touchspin.min.js'; ?>"></script>

        <!-- Clock Timepicker -->
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/clock_timepicker/dist/jquery-clockpicker.min.css'; ?>">
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/clock_timepicker/dist/jquery-clockpicker.min.js'; ?>"></script>

        <!-- Select2 -->
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/select2/select2.min.css'; ?>">
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/select2/select2.min.js'; ?>"></script>

        <!-- Bootstrap Fileinput -->
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/bootstrap_fileinput/css/fileinput.min.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/bootstrap_fileinput/themes/explorer/theme.min.css'; ?>">
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/bootstrap_fileinput/js/plugins/sortable.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/bootstrap_fileinput/js/fileinput.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/bootstrap_fileinput/js/locales/es.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/bootstrap_fileinput/themes/explorer/theme.min.js'; ?>"></script>

        <!-- Rut Validate -->
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/rut_validate/jquery.rut.min.js'; ?>"></script>

        <!-- Form Validate -->
		<script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/form_validator/validator.min.js'; ?>"></script>

        <!-- Redimensionar Cuadro texto -->
		<script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/autosize/dist/autosize.min.js'; ?>"></script>

        <!-- Full Calendar -->
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/fullcalendar/fullcalendar.min.css'; ?>">
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/fullcalendar/fullcalendar.min.js'; ?>"></script>
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/fullcalendar/es.js'; ?>"></script>

        <!-- Popover-ex -->
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/vendor/popover-ex/popover-ex.css'; ?>">
        <script type="text/javascript" src="<?php echo $softConfig["URL"].'/vendor/popover-ex/popover-ex.js'; ?>"></script>

        <!-- Archivos de la Plataforma -->
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/css/theme.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/css/app.css'; ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo $softConfig["URL"].'/css/my_style.css'; ?>">

        <script>
            /******************************************/
            //Estancia del validacion formularios
            var validator = new FormValidator();
            //Se declara variable para evitar datos duplicados
            let ejecutandoForm = { valor: false };
        </script>

    </head>
    <body>
        <div class="wrapper">
            <nav id="sidebar" class="sidebar js-sidebar">
                <div class="sidebar-content js-simplebar">
                    <a class="sidebar-brand" href="index.html">
                        <span class="align-middle">AdminKit</span>
                    </a>
                    <?php
                    // Imprimo
                    echo $utilidades->renderSidebar($menuConfig, $softConfig["URL"]);
                    ?>
                </div>
            </nav>

            <div class="main">
                <nav class="navbar navbar-expand navbar-light navbar-bg">
                    <a class="sidebar-toggle js-sidebar-toggle">
                        <i class="hamburger align-self-center"></i>
                    </a>

                    <div class="navbar-collapse collapse">
                        <ul class="navbar-nav navbar-align">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                                    <span class="text-dark">Charles Hall</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>

                <main class="content">
				    <div class="container-fluid p-0">
