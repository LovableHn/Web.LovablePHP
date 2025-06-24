<!DOCTYPE html>
<html lang="es">

<head>
    <meta name="google" content="notranslate">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Lovable</title>
    <link href="./assets/img/favicon.ico" rel="icon" type="image/x-icon">
    <link href="./assets/vendors/simplebar/css/simplebar.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="./assets/css/vendors/simplebar.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="./assets/css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="./assets/css/prism.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="./assets/css/jquery.dataTable.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="./assets/css/root.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="./assets/css/layout/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="./assets/css/font/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <script src="./assets/js/jquery.js?v=<?php echo time(); ?>"></script>
    <script src="./assets/vendors/@coreui/coreui/js/coreui.bundle.min.js?v=<?php echo time(); ?>"></script>
    <script src="./assets/vendors/simplebar/js/simplebar.min.js?v=<?php echo time(); ?>"></script>
    <script src="./assets/vendors/@coreui/utils/js/coreui-utils.js?v=<?php echo time(); ?>"></script>
    <script src="./assets/js/jquery.dataTables.min.js?v=<?php echo time(); ?>"></script>
    <script src="./assets/js/fontawesome.min.js?v=<?php echo time(); ?>"></script>
    <script src="./assets/js/bootstrap.min.js?v=<?php echo time(); ?>"></script>
</head>

<body>
    <div class="spinner-wrapper">
        <img src="./assets/img/lovableLoader.png" alt="loader" style="width:250px;">
        <span class="loader p-0 mb-5 me-4 "></span>
    </div>
    <?php
    if (substr($_SERVER['REMOTE_ADDR'], 0, 4) !== '172.') {
        http_response_code(403);
        exit;
    }
    date_default_timezone_set('America/Tegucigalpa');
    session_set_cookie_params(604800);
    session_start();
    $_SESSION['DEV'] = "";
    include 'assets/php/conn.php';
    if (!isset($_SESSION["NOMUSU"]) || $_SESSION["NOMUSU"] == "" || isset($_SESSION['VALIDATE'])) {
        header('Location: /' . $_SESSION['DEV'] . 'LovablePHP/login.php');
    }
    if (isset($_GET['logout'])) {
        session_destroy();
        header('Location: /' . $_SESSION['DEV'] . 'LovablePHP/login.php');
    }
    $connIBM = conexionIBM();
    ?>
    <div class="sidebar bg-blck sidebar-fixed" id="sidebar">
        <div class="sidebar-brand d-none d-md-flex p-4"><a
                href="/<?php echo $_SESSION['DEV'] ?>LovablePHP/<?php echo $_SESSION['INDEX']; ?>">
                <img src="./assets/img/lovableLogoDark.jpg" class="img-fluid" alt="Lovable Logo"></a>
        </div>
        <ul class="sidebar-nav bg-blck2 mt-3" data-coreui="navigation" data-simplebar="">
            <li class="nav-item mt-3"><a class="nav-link active" href="<?php echo $_SESSION['INDEX']; ?>">
                    <svg class="nav-icon">
                        <use xlink:href="./assets/vendors/@coreui/icons/svg/free.svg#cil-home"></use>
                    </svg>
                    Página principal</a>
            </li>
            <hr>
            <div id="menu-display">

            </div>
        </ul>
    </div>
    <div class="wrapper d-flex flex-column min-vh-100  bg-light">
        <header class="header header-sticky mb-4">
            <div class="container-fluid">
                <button class="header-toggler px-md-0 me-md-3" type="button"
                    onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()">
                    <svg class="icon icon-lg">
                        <use xlink:href="./assets/vendors/@coreui/icons/svg/free.svg#cil-menu"></use>
                    </svg>
                </button><a class="header-brand d-md-none" href="/<?php echo $_SESSION['DEV'] ?>LovablePHP/">
                    <img src="./assets/img/lovableLogo.png" width="205px" alt="Lovable Logo">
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
                    <button type="button" class="btn btn-light ms-2" onclick="logOut()" style="height:50px;"
                        data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Salir">
                        <svg class="icon me-2">
                            <use xlink:href="./assets/vendors/@coreui/icons/svg/free.svg#cil-account-logout"></use>
                        </svg>
                    </button>
                </ul>
            </div>
            <div class="header-divider"></div>
            <script>
                var usuario = '<?php echo $_SESSION['CODUSU']; ?>';
                var isDev = '<?php echo $_SESSION['DEV']; ?>';
                var anoing = '<?php echo isset($_SESSION['ANOING']) ? $_SESSION['ANOING'] : ''; ?>';
                var numemp = '<?php echo isset($_SESSION['NUMEMP']) ? $_SESSION['NUMEMP'] : ''; ?>';
                function logOut() {
                    window.location.assign('/<?php echo $_SESSION['DEV'] ?>LovablePHP/index.php?logout=1');
                }
                function combineNumbers(num1, num2) {
                    let combined = num1 + num2;
                    while (combined.length < 6) {
                        num1 += "0";
                        combined = num1 + num2;
                    }
                    return parseInt(combined);
                }
            </script>
            <script src="./assets/js/Layout/script.js?v=<?php echo time(); ?>"></script>
</body>

</html>