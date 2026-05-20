<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title>Lovable - Inicio Sesión</title>
  <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico?v=<?php echo time(); ?>">
  <link href="assets/css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/login/style.css">
</head>

<body>
  <?php
  /*
  if (substr($_SERVER["REMOTE_ADDR"], 0, 4) !== '172.') {
    http_response_code(403);
    exit;
  } else {
    session_start();
  }*/
  ?>

  <div class="container-fluid  m-0">
    <div class="row no-gutter">
      <div class="col-md-6">
        <div class="login d-flex align-items-center py-5">
          <div class="container">
            <div class="row">
              <div class="col-lg-10 col-xl-7 mx-auto text-center">
                <img src="assets/img/lovableLogo.png" class="mb-5 ms-4" alt="Lovable Logo" width="275px">
                <form action="assets/php/access/access.php" method="POST" class="needs-validation" novalidate>
                  <h5 class="text-start">Inicia Sesión</h5>
                  <p class="text-medium-emphasis"> </p>
                  <div class="row">
                    <div class="col-12">
                      <div class="input-group mb-3 mt-1 has-validation">
                        <span class="input-group-text" id="inputGroupPrepend">
                          <svg class="icon">
                            <use xlink:href="assets/vendors/@coreui/icons/svg/free.svg#cil-user"></use>
                          </svg>
                        </span>
                        <input class="form-control" type="text" id="user" name="user" oninput="uppercase(this)"
                          placeholder="Usuario" id="validationCustomUsername" aria-describedby="inputGroupPrepend"
                          autocomplete="off" required>
                        <div class="invalid-feedback text-start">
                          Ingrese un usuario.
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-4 has-validation">
                      <span class="input-group-text" id="inputGroupPrepend">
                        <svg class="icon">
                          <use xlink:href="assets/vendors/@coreui/icons/svg/free.svg#cil-lock-locked"></use>
                        </svg>
                      </span>
                      <input class="form-control" type="password" id="password" name="password" placeholder="Contraseña"
                        id="validationCustomPassword" aria-describedby="inputGroupPrepend" autocomplete="off" required>
                      <div class="invalid-feedback text-start">
                        Ingrese una contraseña.
                      </div>
                    </div>
                    <div id="Labelerror" class="Labelerror mb-3 text-start text-danger fw-bold"></div>
                  </div>
                  <div class="col-12">
                    <button class="btn bg-blck btn-dark px-5" type="submit">Ingresar</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 d-none d-md-flex bg-image m-0 p-0">
        <div class="row" style="width:100%">
          <div style="width:100%" id="bg-image1" class="bg-image1 col-12"></div>
          <div style="width:100%" id="bg-image2" class="bg-image2 d-none col-12"></div>
          <div style="width:100%" id="bg-image3" class="bg-image3 d-none col-12"></div>
          <div style="width:100%" id="bg-image4" class="bg-image4 d-none col-12"></div>
          <div style="width:100%" id="bg-image5" class="bg-image5 d-none col-12"></div>
          <div style="width:100%" id="bg-image6" class="bg-image6 d-none col-12"></div>
          <div style="width:100%" id="bg-image7" class="bg-image7 d-none col-12"></div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    const bgImages = Array.from(document.querySelectorAll('[id^="bg-image"]'));
    let current = 0;
    function nextBg() {
      bgImages.forEach((img, i) => img.classList.toggle("d-none", i !== current));
      current = (current + 1) % bgImages.length;
      setTimeout(nextBg, 4000);
    }
    nextBg();
    document.querySelectorAll(".needs-validation").forEach((form) => {
      form.addEventListener("submit", (e) => {
        e.preventDefault();
        
        const errLabel = document.getElementById("Labelerror");
        if (errLabel) {
          errLabel.textContent = "";
        }

        if (!form.checkValidity()) {
          e.stopPropagation();
          form.classList.add("was-validated");
          return;
        }

        form.classList.add("was-validated");

        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
          btn.disabled = true;
          btn.textContent = 'Ingresando...';
        }

        const formData = new FormData(form);
        formData.append('ajax', '1');

        fetch(form.getAttribute('action'), {
          method: 'POST',
          body: formData
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
          }
          return response.json();
        })
        .then(data => {
          if (data.success) {
            if (data.set_cookies) {
              const fechaExpiracion = new Date();
              fechaExpiracion.setTime(fechaExpiracion.getTime() + 1 * 24 * 60 * 60 * 1000);
              for (const [key, val] of Object.entries(data.set_cookies)) {
                document.cookie = key + "=" + encodeURIComponent(val) + ";expires=" + fechaExpiracion.toUTCString() + ";path=/";
              }
            }
            window.location.href = data.redirect;
          } else {
            if (errLabel) {
              errLabel.textContent = data.message || "El usuario y/o la contraseña son incorrectos.";
            }
            if (btn) {
              btn.disabled = false;
              btn.textContent = 'Ingresar';
            }
          }
        })
        .catch(err => {
          console.error(err);
          if (errLabel) {
            errLabel.textContent = "Error de comunicación con el servidor. Inténtelo de nuevo.";
          }
          if (btn) {
            btn.disabled = false;
            btn.textContent = 'Ingresar';
          }
        });
      });
    });
    function uppercase(el) {
      el.value = el.value.toUpperCase();
    }

    document.addEventListener('DOMContentLoaded', function () {
      var val = "<?php echo isset($_SESSION["val"]) ? $_SESSION["val"] : ""; ?>";
      if (val == "2" && $("#user").val() != ' ' && $("#password").val() != ' ') {
        $("#Labelerror").append("El usuario y/o la contraseña son incorrectos.");
        <?php
        if (session_status() === PHP_SESSION_ACTIVE) {
          session_destroy();
        } ?>
      } else {
        $('#Labelerror').empty();
      }
    });
  </script>
</body>

</html>