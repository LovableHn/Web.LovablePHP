<?php
session_start();
// Guardar datos necesarios antes de destruir la sesión
$dev = isset($_SESSION['DEV']) ? $_SESSION['DEV'] : '';
$projectDir = isset($_SESSION['PROJECT_DIR']) ? $_SESSION['PROJECT_DIR'] : 'LovablePHP-Desarrollo';
// Destruye la sesión actual
session_unset();
session_destroy();
// Redirige al usuario a la página de inicio de sesión
header('Location: /' . $dev . $projectDir . '/login.php');
exit;
?>