<!DOCTYPE html>
<html lang="es">

<head>
    <meta name="google" content="notranslate">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Lovable</title>
    <link href="../../assets/img/favicon.ico" rel="icon" type="image/x-icon">
    <link href="../../assets/vendors/simplebar/css/simplebar.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="../../assets/css/vendors/simplebar.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="../../assets/css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="../../assets/css/prism.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="../../assets/css/jquery.dataTable.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="../../assets/css/root.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="../../assets/css/layout/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="../../assets/css/font/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="../../assets/css/fixedColumns.dataTables.min.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="../../assets/css/flexselect.css?v=<?php echo time(); ?>"  rel="stylesheet">


    <script src="../../assets/js/jquery.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/vendors/@coreui/coreui/js/coreui.bundle.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/vendors/simplebar/js/simplebar.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/vendors/@coreui/utils/js/coreui-utils.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/jquery.dataTables.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/sweetalert.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/fontawesome.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/bootstrap.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/charts.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/chartjs-plugin-datalabels.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/html2canvas.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/jspdf.umd.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/highcharts.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/exporting.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/export-data.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/offline-exporting.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/accessibility.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/moment.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/jszip.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/pdfmake.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/vfs_fonts.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/dataTables.buttons.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/buttons.html5.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/buttons.print.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/Layout/dataTables.fixedColumns.min.js?v=<?php echo time(); ?>"></script>
    <script src="../../assets/js/jquery.flexselect.js"></script>
    <script src="../../assets/js/liquidmetal.js"></script>
</head>

<body>
    <div class="spinner-wrapper">
        <img src="../../assets/img/lovableLoader.png" alt="loader" style="width:250px;">
        <span class="loader p-0 mb-5 me-4 "></span>
    </div>
    <?php
        /*if (substr($_SERVER['REMOTE_ADDR'], 0, 4) !== '172.') {
            http_response_code(403);
            echo json_encode(["error" => "Acceso denegado"]);
            exit;
        }*/
        session_set_cookie_params(604800);
        session_start();
        date_default_timezone_set('America/Tegucigalpa');
        $_SESSION['DEV'] = "";
        include '../../assets/php/conn.php';
        if (isset($_SESSION["NOMUSU"]) == "" || isset($_SESSION['VALIDATE'])) {
            $host= $_SERVER["HTTP_HOST"];
            $url= $_SERVER["REQUEST_URI"];

            if(trim(substr($url,20,8))=='ZLO0015P' || trim(substr($url,20,8))=='ZLO0016P'){
                if (isset($_GET['user'])) {$codusu=$_GET['user'];}
                $_SESSION['CODUSU']=$codusu;
                $connIBM=conexionIBM();
                $sqlValidate="select * from LBPRDDAT/LO2294 where USUARI='".$codusu."' LIMIT 1";
                $resultVal=odbc_exec($connIBM, $sqlValidate);
                if (odbc_num_rows($resultVal)!=0) {
                    $sqlGet="select * from LBPRDDAT/lo2207 where CODUSU='".$codusu."'";
                    $result=odbc_exec($connIBM, $sqlGet);
                    while ($row = odbc_fetch_array($result)) {
                        $_SESSION['VALIDATE']=1;
                        $_SESSION["NOMUSU"]=utf8_encode(trim($row['NOMUSU']));
                        $_SESSION["NIVEL"]=$row['NIVEL'];
                        $_SESSION["ANOING"]=$row['ANOING'];
                        $_SESSION["NUMEMP"]=$row['NUMEMP'];
                        $_SESSION["PERESP"]=$row['PERESP'];
                    }
                    $sqlHist= "SELECT COUNT(*) CONT FROM LBDESDAT/LO2207B WHERE CODUSU='".$codusu."'";
                    $resultHist = odbc_exec($connIBM, $sqlHist);
                    $contador = 0;
                    while ($row = odbc_fetch_array($resultHist)) {
                        $contador=utf8_encode(trim($row['CONT']));
                    }
                    $currentTime= date('H:i:s');
                    $currentDate= date('Ymd');
                    if($contador==0){
                        $sqlHist= "INSERT INTO LBDESDAT/LO2207B (CODUSU,FECGRA,HORGRA) VALUES ('".$codusu."',$currentDate,'$currentTime')";
                        $resultHist = odbc_exec($connIBM, $sqlHist);
                    }else {
                        $sqlHist= "UPDATE LBDESDAT/LO2207B SET FECGRA=$currentDate,HORGRA='$currentTime' WHERE CODUSU='".$codusu."'";
                        $resultHist = odbc_exec($connIBM, $sqlHist);
                    }
                }else{
                    header('Location: /' . $_SESSION['DEV'] . 'LovablePHP/login.php');
                }
            }else {
                header('Location: /' . $_SESSION['DEV'] . 'LovablePHP/login.php');
            }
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
                <img src="../../assets/img/lovableLogoDark.jpg" class="img-fluid" alt="Lovable Logo"></a>
        </div>
        <ul class="sidebar-nav bg-blck2 mt-3" data-coreui="navigation" data-simplebar="">
            <li class="nav-item mt-3"><a class="nav-link"
                    href="/<?php echo $_SESSION['DEV'] ?>LovablePHP/<?php echo $_SESSION['INDEX']; ?>">
                    <svg class="nav-icon">
                        <use xlink:href="../../assets/vendors/@coreui/icons/svg/free.svg#cil-home"></use>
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
                        <use xlink:href="../../assets/vendors/@coreui/icons/svg/free.svg#cil-menu"></use>
                    </svg>
                </button><a class="header-brand d-md-none" href="/<?php echo $_SESSION['DEV'] ?>LovablePHP/">
                    <img src="../../assets/img/lovableLogo.png" width="205px" alt="Lovable Logo">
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
                            <use xlink:href="../../assets/vendors/@coreui/icons/svg/free.svg#cil-account-logout"></use>
                        </svg>
                    </button>
                </ul>
            </div>
            <div class="header-divider"></div>
            <?php include '../../assets/js/Layout/layout-prg.php'; ?>
</body>

</html>