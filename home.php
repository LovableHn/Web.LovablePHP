<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
</head>

<body>
  <?php
  include 'layout.php';
  ?>
  <div class="container-fluid">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb my-0 ms-2">
        <li class="breadcrumb-item">
          <span>Inicio</span>
        </li>
        <li class="breadcrumb-item active"><span>Pagina Principal</span></li>
      </ol>
    </nav>
  </div>
  </header>
  <div class="body flex-grow-1 px-3">
    <div class="card mb-4">
      <div class="card-body p-5">
        <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner rounded">
            <div class="carousel-item active ">
              <img src="https://www.api.lovable.com.hn/uploads/banner/image/banner_principal_lovable_01_t.jpg"
                class="d-block w-100 " alt="...">
            </div>
            <div class="carousel-item ">
              <img src="https://www.api.lovable.com.hn/uploads/banner/image/banner_principal_swimwear_02_t.jpg"
                class="d-block w-100 " alt="...">
            </div>
            <div class="carousel-item ">
              <img src="https://www.api.lovable.com.hn/uploads/banner/image/banner_teen_03_t.jpg" class="d-block w-100 "
                alt="...">
            </div>
            <div class="carousel-item ">
              <img src="https://www.api.lovable.com.hn/uploads/banner/image/banner_principal_andros_04_t.jpg"
                class="d-block w-100 " alt="...">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="footer bg-blck flex-grow-1 d-flex justify-content-center">
    <p class="bggray responsive-font-example"><i>Lovable de Honduras S.A. de C.V</i></p>
  </div>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const spinner = document.querySelector(".spinner-wrapper");
      spinner.style.display = "none";
    });
  </script>
</body>

</html>