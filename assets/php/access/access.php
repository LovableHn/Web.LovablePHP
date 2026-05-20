<?php


$dominioActual = $_SERVER['HTTP_HOST'];


if ($dominioActual === 'programalealtad.lovable.com.hn') {
  header("Location: http://172.16.15.20:4200/formularios/programalealtad/1");
  exit();
}

// Debug eliminado de producción

session_set_cookie_params([
  'lifetime' => 604800, // 7 días en segundos
  'path' => '/',
  'domain' => '',
  'secure' => false,
  'httponly' => true,
  'samesite' => 'Lax',
]);
// Iniciar la sesión
session_start();

$isAjax = isset($_POST['ajax']) && $_POST['ajax'] == '1';
// Solo inicializar DEV si no existe todavía
if (!isset($_SESSION['DEV'])) {
  $_SESSION['DEV'] = "";
}

$uri_parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$_SESSION['PROJECT_DIR'] = isset($uri_parts[0]) && $uri_parts[0] !== '' ? $uri_parts[0] : 'LovablePHP-Desarrollo';

// Recoger los datos del usuario y la contraseña del formulario
$name = $_POST['user'];
$ps = $_POST['password'];

// Construir la URL para la petición a la API
$protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$origen = $protocolo . '://' . $_SERVER['HTTP_HOST'];
$url = $origen . "/API.LovablePHP/Access/GetAccess/?user=" . urlencode(trim($name)) . "&ps=" . urlencode(trim($ps));

// Inicializar cURL
$ch = curl_init();
$registros = array();

// Configurar las opciones de cURL
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Ejecutar la petición a la API
$reponse = curl_exec($ch);
$curlError = curl_error($ch);

// Comprobar si hay errores en la petición
if ($curlError) {
  if (!$isAjax) {
    echo $curlError;
  }
} else {
  // Decodificar la respuesta JSON
  $registros[0] = json_decode($reponse, true);
}

// Recoger el código de respuesta
$code = isset($registros[0]['code']) ? $registros[0]['code'] : null;

// Comprobar si el código de respuesta es 200 (éxito)
if ($code == 200) {
  // Establecer las variables de sesión con los datos del usuario
  $_SESSION['val'] = "1";
  $_SESSION['CODUSU'] = $registros[0]['data'][0]['CODUSU'];
  $_SESSION['NOMUSU'] = $registros[0]['data'][0]['NOMUSU'];
  $_SESSION['NIVEL'] = $registros[0]['data'][0]['NIVEL'];
  $_SESSION['ANOING'] = $registros[0]['data'][0]['ANOING'];
  $_SESSION['NUMEMP'] = $registros[0]['data'][0]['NUMEMP'];
  $_SESSION['PERESP'] = $registros[0]['data'][0]['PERESP'];
  $_SESSION['PERCAS'] = $registros[0]['data'][0]['PERCAS'];
  $_SESSION['PERCIN'] = $registros[0]['data'][0]['PERCIN'];
  $_SESSION['PROVE1'] = $registros[0]['data'][0]['PROVE1'];
  $_SESSION['PROVE2'] = $registros[0]['data'][0]['PROVE2'];
  $_SESSION['PERCXP'] = $registros[0]['data'][0]['PERCXP'];
  $_SESSION['PERFAC'] = $registros[0]['data'][0]['PERFAC'];
  $_SESSION['PERREQ'] = $registros[0]['data'][0]['PERREQ'];
}

// Cerrar la conexión cURL
curl_close($ch);

if ($isAjax) {
  header('Content-Type: application/json');
  if ($curlError) {
    echo json_encode([
      'success' => false,
      'message' => 'Error de conexión: ' . $curlError
    ]);
    exit;
  }

  if ($code == 200) {
    if ($_SESSION['PROVE1'] != 0 && $_SESSION['PROVE2'] != 0) {
      echo json_encode([
        'success' => true,
        'redirect' => '/Lovablehn.proveedores/',
        'set_cookies' => [
          'prove1' => $_SESSION['PROVE1'],
          'prove2' => $_SESSION['PROVE2'],
          'codusu' => $_SESSION['CODUSU']
        ]
      ]);
      exit;
    } else {
      $redirect = '';
      if ($_SESSION['NIVEL'] == 1) {
        $_SESSION['INDEX'] = 'index.php';
        $redirect = '/' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/';
      } elseif ($_SESSION['NIVEL'] == 2) {
        $_SESSION['INDEX'] = 'homepage.php';
        $redirect = '/' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/homepage.php';
      } elseif ($_SESSION['NIVEL'] == 3) {
        $_SESSION['INDEX'] = 'homepag.php';
        $redirect = '/' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/homepag.php';
      } elseif ($_SESSION['NIVEL'] == 0) {
        $_SESSION['INDEX'] = 'home.php';
        $redirect = '/' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/home.php';
      }
      echo json_encode([
        'success' => true,
        'redirect' => $redirect
      ]);
      exit;
    }
  } else {
    $msg = isset($registros[0]['message']) ? $registros[0]['message'] : 'El usuario y/o la contraseña son incorrectos.';
    echo json_encode([
      'success' => false,
      'message' => $msg
    ]);
    exit;
  }
}

// Comprobar si el usuario y la contraseña no están vacíos
if ($name != '' && $ps != '') {
  // Comprobar si las variables de sesión 'PROVE1' y 'PROVE2' no son 0
  if ($_SESSION['PROVE1'] != 0 && $_SESSION['PROVE2'] != 0) {
    // Si es así, establecer las cookies y redirigir al usuario
    ?>
    <script>
      // Establecer las cookies con los datos del usuario
      var prove1 = "<?php echo isset($_SESSION['PROVE1']) ? $_SESSION['PROVE1'] : ''; ?>";
      var prove2 = "<?php echo isset($_SESSION['PROVE2']) ? $_SESSION['PROVE2'] : ''; ?>";
      var user = "<?php echo isset($_SESSION['CODUSU']) ? $_SESSION['CODUSU'] : ''; ?>";
      var fechaExpiracion = new Date();
      fechaExpiracion.setTime(fechaExpiracion.getTime() + 1 * 24 * 60 * 60 * 1000);
      var cookie1 = "prove1" + "=" + encodeURIComponent(prove1) + ";expires=" + fechaExpiracion.toUTCString() + ";path=/";
      document.cookie = cookie1;
      var cookie2 = "prove2" + "=" + encodeURIComponent(prove2) + ";expires=" + fechaExpiracion.toUTCString() + ";path=/";
      document.cookie = cookie2;
      var cookie3 = "codusu" + "=" + encodeURIComponent(user) + ";expires=" + fechaExpiracion.toUTCString() + ";path=/";
      document.cookie = cookie3;
      // Redirigir al usuario
      location.href = "/Lovablehn.proveedores/";
    </script>
    <?php
  } else {
    // Si 'PROVE1' y 'PROVE2' son 0, comprobar el valor de la variable de sesión 'val'
    if ($_SESSION['val'] == "1") {
      // Si 'val' es 1, comprobar el nivel del usuario y redirigirlo en consecuencia
      if ($_SESSION['NIVEL'] == 1) {
        $_SESSION['INDEX'] = 'index.php';
        header('Location: /' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/');
        $_SESSION['INDEX'] = "index.php";
      } elseif ($_SESSION['NIVEL'] == 2) {
        $_SESSION['INDEX'] = 'homepage.php';
        header('Location: /' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/homepage.php');
        $_SESSION['INDEX'] = "homepage.php";
      } elseif ($_SESSION['NIVEL'] == 3) {
        $_SESSION['INDEX'] = 'homepag.php';
        header('Location: /' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/homepag.php');
      } elseif ($_SESSION['NIVEL'] == 0) {
        $_SESSION['INDEX'] = 'home.php';
        header('Location: /' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/home.php');
      }
    } else {
      // Si 'val' no es 1, redirigir al usuario a la página de login
      $_SESSION['val'] = "2";
      header('Location: /' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/login.php');
    }
  }
} else {
  // Si el usuario o la contraseña están vacíos, redirigir al usuario a la página de login
  header('Location: /' . $_SESSION['DEV'] . $_SESSION['PROJECT_DIR'] . '/login.php');
}
?>