<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
</head>

<body>
  <?php
  include '../../layout.php';
  include '../../assets/php/ZAI/ZLO0013P/header.php';
  ?>
  <div class="container-fluid mt-3">
    <div id="loaderScreen" style="display:none;">
      <div class="position-absolute top-50 start-50">
        <i class="fa-solid fa-gear fa-spin text-white" style="font-size:200px;"></i>
      </div>
    </div>
    <div class="d-flex justify-content-between w100" style="width:100%;">
      <div class="mb-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb my-0 ms-2 mt-1">
            <li class="breadcrumb-item">
              <span> Analisis de Informacion / Planeacion Agregada Operaciones - Ventas </span>
            </li>
            <li class="breadcrumb-item active"><span>Detalle de Ventas por Estilo</span></li>
          </ol>
        </nav>
      </div>
    </div>
    </header>

    <div class="card shadow-sm border-0 overflow-auto" style="margin: 0 1.25rem; max-height: calc(100vh - 250px);">

      <div class="card-header fs-5 fw-bold sticky-top" style="z-index: 2;">
        <i class="fa-solid fa-chart-line"></i> Detalle de Ventas por Estilo
      </div>
      <div class="card-body">
        <div class="row mb-3 align-items-end">
          <div class="col-12 col-md-4 col-lg-3">
            <label class="form-label fw-bold">Compañía:</label>
            <select class="form-select fw-bold" id="selectCompania">
              <option value="">Cargando...</option>
            </select>
          </div>
          <div class="col-12 col-md-8 col-lg-5">
            <label class="form-label fw-bold">Buscar por Estilo:</label>
            <div class="input-group">
              <input type="text" class="form-control fw-bold fs-5 text-uppercase" id="searchBoxEstilo"
                oninput="this.value = this.value.toUpperCase();" placeholder="Ingrese el estilo..." autocomplete="off">
              <button class="btn btn-primary text-white fw-bold" type="button" id="btnSearchEstilo">
                <i class="fa-solid fa-magnifying-glass"></i> Buscar
              </button>
            </div>
          </div>
        </div>
        <hr>
        <div class="row mt-3">
          <div class="col-12 col-lg-3">
            <label for="" class="form-control border-0 bg-light fs-5 mb-3 mb-lg-0 mt-lg-5">Estilo: <span id="lblEstilo"
                class="fw-bold text-danger">NINGUNO</span></label>
          </div>
          <div class="col-12 col-lg-9">
            <div class="d-flex justify-content-between">
              <div>
                <h5><u>Resumen por año</u></h5>
              </div>
              <div>
                <h6><b class="text-muted">**Doble click en resumen para ver detalle por año**</b></h6>
              </div>
            </div>
            <div class="table-responsive mt-3 rounded" style="width:100%; height:200px;">
              <table id="tableResumen" class="table stripe table-secondary table-hover " style="width:100%">
                <thead class="sticky-top" style="z-index: 1;">
                  <tr>
                    <th class='text-end'>Año</th>
                    <th class='text-end'>Docenas ingresadas</th>
                    <th class='text-end'>Docenas Vendidas</th>
                  </tr>
                </thead>
                <tbody id="tableResumenBody">
                  <tr>
                    <td colspan="3" class="text-center">Por favor, busque un estilo para comenzar.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="col-12 mt-4">
            <hr>
            <h5 class="mb-3"><u>Detalle del año</u> <span id="currentYear" class="text-danger fw-bold"></span></h5>
            <div id="divTable" class="table-container2" style="height:auto;">

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="../../assets/js/PRG/ZAI/ZLO0063P.js?v=<?php echo time(); ?>"></script>
</body>

</html>