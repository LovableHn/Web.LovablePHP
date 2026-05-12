<!DOCTYPE html>
<html lang="es">

<head>
    <meta name="google" content="notranslate">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Lovable</title>
    <?php
    date_default_timezone_set('America/Tegucigalpa');
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 604800,
            'path'     => '/',
            'domain'   => '',
            'secure'   => false,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
    if (!isset($_SESSION['DEV'])) {
        $_SESSION['DEV'] = "";
    }

    if (!isset($_SESSION['PROJECT_DIR'])) {
        $uri_parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
        $_SESSION['PROJECT_DIR'] = isset($uri_parts[0]) && $uri_parts[0] !== '' ? $uri_parts[0] : 'LovablePHP-Desarrollo';
    }
    $baseUrl = '/' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/';
    ?>
    <script>
        window.PROJECT_DIR = "<?php echo $_SESSION['PROJECT_DIR']; ?>";
    </script>
    <?php
    include __DIR__ . '/assets/php/conn.php';

    $url = $_SERVER["REQUEST_URI"];
    $isSpecialPrg = (strpos($url, 'ZLO0015P') !== false || strpos($url, 'ZLO0016P') !== false);

    if (!isset($_SESSION["NOMUSU"]) || $_SESSION["NOMUSU"] == "" || isset($_SESSION['VALIDATE'])) {
        if ($isSpecialPrg) {
            if (isset($_GET['user'])) {
                $codusu = $_GET['user'];
            } else {
                $codusu = '';
            }
            if ($codusu != "") {
                $_SESSION['CODUSU'] = $codusu;
                $_SESSION["PERREQ"] = "N";
                $connIBM = conexionIBM();
                $sqlValidate = "select * from LBPRDDAT/LO2294 where USUARI='" . $codusu . "' LIMIT 1";
                $resultVal = odbc_exec($connIBM, $sqlValidate);
                if (odbc_num_rows($resultVal) != 0) {
                    $sqlGet = "SELECT T1.*, COALESCE(T2.PERREQ, 'N') AS PERREQ FROM LBPRDDAT/LO2207 T1 
               LEFT JOIN LBDESDAT/LO2529 T2 
               ON T1.CODUSU = T2.CODUSU WHERE T1.CODUSU='" . $codusu . "'";
                    $result = odbc_exec($connIBM, $sqlGet);
                    while ($row = odbc_fetch_array($result)) {
                        $_SESSION['VALIDATE'] = 1;
                        $_SESSION["NOMUSU"] = utf8_encode(trim($row['NOMUSU']));
                        $_SESSION["NIVEL"] = $row['NIVEL'];
                        $_SESSION["ANOING"] = $row['ANOING'];
                        $_SESSION["NUMEMP"] = $row['NUMEMP'];
                        $_SESSION["PERESP"] = $row['PERESP'];
                    }
                    $sqlHist = "SELECT COUNT(*) CONT FROM LBDESDAT/LO2207B WHERE CODUSU='" . $codusu . "'";
                    $resultHist = odbc_exec($connIBM, $sqlHist);
                    $contador = 0;
                    while ($row = odbc_fetch_array($resultHist)) {
                        $contador = utf8_encode(trim($row['CONT']));
                    }
                    $currentTime = date('H:i:s');
                    $currentDate = date('Ymd');
                    if ($contador == 0) {
                        $sqlHist = "INSERT INTO LBDESDAT/LO2207B (CODUSU,FECGRA,HORGRA) VALUES ('" . $codusu . "',$currentDate,'$currentTime')";
                        $resultHist = odbc_exec($connIBM, $sqlHist);
                    } else {
                        $sqlHist = "UPDATE LBDESDAT/LO2207B SET FECGRA=$currentDate,HORGRA='$currentTime' WHERE CODUSU='" . $codusu . "'";
                        $resultHist = odbc_exec($connIBM, $sqlHist);
                    }
                } else {
                    header('Location: ' . $baseUrl . 'login.php');
                    exit;
                }
            } else {
                header('Location: ' . $baseUrl . 'login.php');
                exit;
            }
        } else {
            header('Location: ' . $baseUrl . 'login.php');
            exit;
        }
    }
    if (isset($_GET['logout'])) {
        session_destroy();
        header('Location: ' . $baseUrl . 'login.php');
        exit;
    }
    $connIBM = conexionIBM();
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?php echo $baseUrl; ?>assets/img/favicon.ico" rel="icon" type="image/x-icon">
    <link href="<?php echo $baseUrl; ?>assets/vendors/simplebar/css/simplebar.css?v=<?php echo time(); ?>"
        rel="stylesheet">
    <link href="<?php echo $baseUrl; ?>assets/css/vendors/simplebar.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="<?php echo $baseUrl; ?>assets/css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="<?php echo $baseUrl; ?>assets/css/prism.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="<?php echo $baseUrl; ?>assets/css/jquery.dataTable.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="<?php echo $baseUrl; ?>assets/css/root.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="<?php echo $baseUrl; ?>assets/css/layout/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="<?php echo $baseUrl; ?>assets/css/font/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="<?php echo $baseUrl; ?>assets/css/fixedColumns.dataTables.min.css?v=<?php echo time(); ?>"
        rel="stylesheet">
    <link href="<?php echo $baseUrl; ?>assets/css/flexselect.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <script src="<?php echo $baseUrl; ?>assets/js/jquery.js?v=<?php echo time(); ?>"></script>
    <script
        src="<?php echo $baseUrl; ?>assets/vendors/@coreui/coreui/js/coreui.bundle.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/vendors/simplebar/js/simplebar.min.js?v=<?php echo time(); ?>"></script>
    <script
        src="<?php echo $baseUrl; ?>assets/vendors/@coreui/utils/js/coreui-utils.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/jquery.dataTables.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/sweetalert.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/fontawesome.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/bootstrap.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/charts.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/chartjs-plugin-datalabels.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/html2canvas.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/jspdf.umd.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/highcharts.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/exporting.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/export-data.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/offline-exporting.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/accessibility.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/moment.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/jszip.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/pdfmake.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/vfs_fonts.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/dataTables.buttons.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/buttons.html5.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/Layout/buttons.print.min.js?v=<?php echo time(); ?>"></script>
    <script
        src="<?php echo $baseUrl; ?>assets/js/Layout/dataTables.fixedColumns.min.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/jquery.flexselect.js"></script>
    <script src="<?php echo $baseUrl; ?>assets/js/liquidmetal.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

</head>

<body class="min-vh-100">
    <div class="spinner-wrapper">
        <img src="<?php echo $baseUrl; ?>assets/img/lovableLoader.png" alt="loader" style="width:250px;">
        <span class="loader p-0 mb-5 me-4 "></span>
    </div>

    <div class="sidebar sidebar-light bg-white sidebar-fixed border-end" id="sidebar">
        <div class="sidebar-brand d-none d-md-flex p-4"><a
                href="<?php echo $baseUrl; ?><?php echo isset($_SESSION['INDEX']) ? $_SESSION['INDEX'] : ''; ?>">
                <img src="<?php echo $baseUrl; ?>assets/img/lovableLogo.png" class="img-fluid logo-light"
                    alt="Lovable Logo">
                <img src="<?php echo $baseUrl; ?>assets/img/lovableLogoNoBG.png" class="img-fluid logo-dark"
                    alt="Lovable Logo"></a>
        </div>
        <ul class="sidebar-nav bg-white mt-3" data-coreui="navigation" data-simplebar="">
            <li class="nav-item mt-3"><a class="nav-link"
                    href="<?php echo $baseUrl; ?><?php echo isset($_SESSION['INDEX']) ? $_SESSION['INDEX'] : ''; ?>">
                    <svg class="nav-icon">
                        <use xlink:href="<?php echo $baseUrl; ?>assets/vendors/@coreui/icons/svg/free.svg#cil-home">
                        </use>
                    </svg>
                    Página principall</a>
            </li>
            <hr>
            <div id="menu-display">

            </div>
        </ul>
    </div>
    <div class="wrapper d-flex flex-column  bg-light">
        <header class="header header-sticky mb-3">
            <div class="container-fluid">
                <button class="header-toggler px-md-0 me-md-3" type="button"
                    onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()">
                    <svg class="icon icon-lg">
                        <use xlink:href="<?php echo $baseUrl; ?>assets/vendors/@coreui/icons/svg/free.svg#cil-menu">
                        </use>
                    </svg>
                </button><a class="header-brand d-md-none" href="<?php echo $baseUrl; ?>">
                    <img src="<?php echo $baseUrl; ?>assets/img/lovableLogo.png" width="205px" alt="Lovable Logo">
                </a>
                <ul class="header-nav d-none d-md-flex">
                </ul>
                <ul class="header-nav ms-auto mt-3">
                    <div class="row">
                        <div class="col-12 text-end">
                            <span id="userCia" class=" me-lg-5 pe-lg-4"></span>
                        </div>
                        <div class="col-12">
                            <div class="mt-2 me-4 d-flex justify-content-end" style="width: 100%;">
                                <div class="row me-3">
                                    <div class="col-12">
                                        <ul class="header-nav ms-3">
                                            <li class="nav-item dropdown">
                                                <a class="nav-link py-0" data-coreui-toggle="dropdown" href="#"
                                                    role="button" aria-haspopup="true" aria-expanded="true">
                                                    <span class="text-end" style="font-size: 15px;">Usuario:
                                                        <?php echo isset($_SESSION["NOMUSU"]) ? $_SESSION["NOMUSU"] : ""; ?></span>&nbsp;&nbsp;</a>
                                                <div id="dropdown-admin">

                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div id="hasNumber">
                                    </div>
                                </div>
                                <div class="row me-5" id="isEmpleado">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <button type="button" class="btn btn-light ms-2" onclick="toggleDarkMode()"
                                style="height:50px;" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                data-bs-title="Modo Oscuro">
                                <i id="darkModeIcon" class="fa-solid fa-moon fs-5"></i>
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-light ms-2" onclick="logOut()" style="height:50px;"
                                data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Salir">
                                <svg class="icon me-2">
                                    <use
                                        xlink:href="<?php echo $baseUrl; ?>assets/vendors/@coreui/icons/svg/free.svg#cil-account-logout">
                                    </use>
                                </svg>
                            </button>
                        </div>
                    </div>
                </ul>
            </div>
            <div class="header-divider"></div>
            <script>
                var usuario = '<?php echo isset($_SESSION['CODUSU']) ? $_SESSION['CODUSU'] : ""; ?>';
                var isDev = '<?php echo isset($_SESSION['DEV']) ? $_SESSION['DEV'] : ""; ?>';
                var anoing = '<?php echo isset($_SESSION['ANOING']) ? $_SESSION['ANOING'] : ''; ?>';
                var numemp = '<?php echo isset($_SESSION['NUMEMP']) ? $_SESSION['NUMEMP'] : ''; ?>';
                function logOut() {
                    window.location.assign('<?php echo $baseUrl; ?>index.php?logout=1');
                }
                function combineNumbers(num1, num2) {
                    let combined = num1 + num2;
                    while (combined.length < 6) {
                        num1 += "0";
                        combined = num1 + num2;
                    }
                    return parseInt(combined);
                }

                /* ===== Selector de tema del sidebar ===== */
                function toggleSidebarTheme() {
                    var sidebar = document.getElementById('sidebar');
                    var btn = document.getElementById('sidebarThemeBtn');

                    if (sidebar.getAttribute('data-sidebar-theme') === 'blue') {
                        sidebar.removeAttribute('data-sidebar-theme');
                        btn.classList.remove('theme-blue');
                        btn.classList.add('theme-red');
                        localStorage.setItem('sidebarTheme', 'red');
                    } else {
                        sidebar.setAttribute('data-sidebar-theme', 'blue');
                        btn.classList.remove('theme-red');
                        btn.classList.add('theme-blue');
                        localStorage.setItem('sidebarTheme', 'blue');
                    }
                }

                /* Restaurar preferencia guardada */
                (function () {
                    var saved = localStorage.getItem('sidebarTheme');
                    if (saved === 'blue') {
                        var sidebar = document.getElementById('sidebar');
                        var btn = document.getElementById('sidebarThemeBtn');
                        if (sidebar && btn) {
                            sidebar.setAttribute('data-sidebar-theme', 'blue');
                            btn.classList.remove('theme-red');
                            btn.classList.add('theme-blue');
                        }
                    }

                    /* Restaurar preferencia de modo oscuro */
                    var isDarkMode = localStorage.getItem('darkMode') === 'true';
                    if (isDarkMode) {
                        document.body.classList.add('dark-mode');
                        var icon = document.getElementById('darkModeIcon');
                        if (icon) {
                            icon.classList.remove('fa-moon');
                            icon.classList.add('fa-sun');
                        }
                    }
                })();

                /* ===== Modo Oscuro ===== */
                function toggleDarkMode() {
                    var body = document.body;
                    var icon = document.getElementById('darkModeIcon');
                    body.classList.toggle('dark-mode');

                    if (body.classList.contains('dark-mode')) {
                        localStorage.setItem('darkMode', 'true');
                        if (icon) {
                            icon.classList.remove('fa-moon');
                            icon.classList.add('fa-sun');
                        }
                    } else {
                        localStorage.setItem('darkMode', 'false');
                        if (icon) {
                            icon.classList.remove('fa-sun');
                            icon.classList.add('fa-moon');
                        }
                    }
                }
            </script>
            <script src="<?php echo $baseUrl; ?>assets/js/Layout/script.js?v=<?php echo time(); ?>"></script>
</body>

</html>