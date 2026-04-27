<?php
// Redirige al usuario a la página de inicio
header('Location: /' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/');
// Destruye la sesión actual
session_destroy();
?>