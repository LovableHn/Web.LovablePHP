<?php
session_start();
$_SESSION['agrup'] = isset($_POST['cbbAgrupacion']) ? $_POST['cbbAgrupacion'] : '0';
//$_SESSION['productosCk1']= isset($_POST['productosCk1']) ? "true": "false";
header("Location: /" . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . "/PRG/ZPT/ZLO0014P.php");


?>