<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
  <style>
  </style>
</head>

<body>
  <?php
  include '../../layout.php';
  include '../../assets/php/ZPT/ZLO0009P/headera.php';
  include '../../assets/php/ZPT/ZLO0005P/ZLO0005Psql.php';
  ?>
  <div class="container-fluid">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb my-0 ms-2">
        <li class="breadcrumb-item">
          <span>Producto Terminado / Meses de inventarios</span>
        </li>
        <li class="breadcrumb-item active"><span>ZLO0005P</span></li>
      </ol>
    </nav>
  </div>
  </header>
  <div id="body-div" class="body flex-grow-3">
    <div class="card mb-5">
      <div class="card-header">
        <h1 class="fs-4 mb-1 mt-2 text-center">Meses de inventario Fabrica</h1>
      </div>
      <div class="card-body">
        <div class="position-relative">
          <form id="formFiltros" action="../../assets/php/ZPT/ZLO0005P/filtrosLogica.php" method="POST">
            <div class="row mb-2">
              <div class="col-sm-12 col-lg-6 mt-2">
                <label>Fabrica</label>
                <label class="form-control mt-1">Lovable de Honduras</label>
              </div>
              <div class="col-sm-12 col-lg-3 mt-2">
                <label>Año:</label>
                <select class="form-select  mt-1" id="cbbAno" name="cbbAno">
                  <?php
                  $anio_actual = date('Y');
                  for ($i = $anio_actual; $i >= 2021; $i--) {
                    echo "<option value='$i'>$i</option>";
                  }
                  ?>
                </select>
              </div>
              <div class="col-sm-12 col-lg-3 mt-2">
                <label>Mes:</label>
                <select class="form-select mt-1" id="cbbMes" name="cbbMes">
                  <option value="1">Enero</option>
                  <option value="2">Febrero</option>
                  <option value="3">Marzo</option>
                  <option value="4">Abril</option>
                  <option value="5">Mayo</option>
                  <option value="6">Junio</option>
                  <option value="7">Julio</option>
                  <option value="8">Agosto</option>
                  <option value="9">Septiembre</option>
                  <option value="10">Octubre</option>
                  <option value="11">Noviembre</option>
                  <option value="12">Diciembre</option>
                </select>
              </div>

            </div>
          </form>
        </div>
        <hr>
        <div class="demo">
          <ul class="tablist" role="tablist">
            <li id="tab1" class="tablist__tab text-center p-3  is-active" aria-controls="panel1" aria-selected="true"
              role="tab" tabindex="0">Meses</li>
            <li id="tab2" class="tablist__tab text-center p-3" aria-controls="panel2" aria-selected="false" role="tab"
              tabindex="0">Docenas</li>
          </ul>
          <div id="panel1" class="tablist__panel p-3" aria-labelledby="tab1" aria-hidden="false" role="tabpanel">
            <div id="grafica1">
              <figure class="highcharts-figure">
                <div id="container" class="highcharts-dark text-white Math.rounded"></div>
              </figure>
            </div>

            <div class="table-responsive mt-3" style="width:100%">
              <table id="myTableInvMeses" class="table stripe table-hover " style="width:100%">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th class="responsive-font-example text-start">Punto de Venta</th>
                    <th class="responsive-font-example text-end">Prom. Vta 12M</th>
                    <th class="responsive-font-example text-end">Prom. Vta 6M</th>
                    <th class="responsive-font-example text-end">Meses Inv.12M</th>
                    <th class="responsive-font-example text-end">Mes Actual</th>
                    <th class="responsive-font-example text-end">Mes anterior</th>
                    <th class="responsive-font-example text-end">2 Meses anterior</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $paisesLabel[] = array();
                  $cont = 0;
                  $paisesM1[] = array();
                  $paisesM2[] = array();
                  $paisesM3[] = array();
                  $paisesM4[] = array();
                  $paisesM5[] = array();
                  $paisesM6[] = array();
                  $validator1 = "true";
                  while ($rowMeses = odbc_fetch_array($resultMeses)) {

                    $docenas = floor($rowMeses['PRV12M'] / 12);
                    $decimales = ($rowMeses['PRV12M'] - ($docenas * 12));
                    if (strlen($decimales) == 1) {
                      $decimales = "0.0" . $decimales;
                    } else {
                      $decimales = "0." . $decimales;
                    }
                    $PRV12M = $docenas + $decimales;

                    $docenas = floor($rowMeses['PRV06M'] / 12);
                    $decimales = ($rowMeses['PRV06M'] - ($docenas * 12));
                    if (strlen($decimales) == 1) {
                      $decimales = "0.0" . $decimales;
                    } else {
                      $decimales = "0." . $decimales;
                    }
                    $PRV06M = $docenas + $decimales;
                    $validator1 = "false";
                    print '<tr>';
                    print '<td>' . $rowMeses['CODSEC'] . '</td>';
                    print '<td class="responsive-font-example fw-bold text-start">' . $rowMeses['NOMCIA'] . '</td>';
                    print '<td class="responsive-font-example fw-bold text-end">' . number_format($PRV12M, 2) . '</td>';
                    print '<td class="responsive-font-example fw-bold text-end">' . number_format($PRV06M, 2) . '</td>';
                    print '<td class="responsive-font-example fw-bold text-end">' . number_format($rowMeses['MIN12M'], 2) . '</td>';
                    print '<td class="responsive-font-example fw-bold text-end">' . number_format($rowMeses['M1'], 2) . '</td>';
                    print '<td class="responsive-font-example fw-bold text-end">' . number_format($rowMeses['M2'], 2) . '</td>';
                    print '<td class="responsive-font-example fw-bold text-end">' . number_format($rowMeses['M3'], 2) . '</td>';
                    print '</tr>';
                    $paisesLabel[$cont] = $rowMeses['NOMCIA'];
                    $paisesM1[$cont] = round($rowMeses['M1'], 2);
                    $paisesM2[$cont] = round($rowMeses['M2'], 2);
                    $paisesM3[$cont] = round($rowMeses['M3'], 2);
                    $paisesM4[$cont] = round($rowMeses['M4'], 2);
                    $paisesM5[$cont] = round($rowMeses['M5'], 2);
                    $paisesM6[$cont] = round($rowMeses['M6'], 2);
                    $cont++;
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
          <div id="panel2" class="tablist__panel is-hidden p-3" aria-labelledby="tab2" aria-hidden="true"
            role="tabpanel">
            <div id="grafica2" class="row">
              <div class="col-12 col-lg-6">
                <figure class="highcharts-figure">
                  <div id="container2" class="highcharts-dark text-white Math.rounded"></div>
                </figure>
              </div>
              <div class="col-12 col-lg-6">
                <figure class="highcharts-figure">
                  <div id="container3" class="highcharts-dark text-white Math.rounded"></div>
                </figure>
              </div>
            </div>
            <div id="grafica3" class="text-center">
              <h4 class="text-black my-2 mt-5">Historial de meses</h4>
              <div class="row">
                <div class="col-12 col-lg-6">
                  <figure class="highcharts-figure">
                    <div id="container4" class="highcharts-dark text-white Math.rounded"></div>
                  </figure>
                </div>
                <div class="col-12 col-lg-6">
                  <figure class="highcharts-figure">
                    <div id="container5" class="highcharts-dark text-white Math.rounded"></div>
                  </figure>
                </div>
              </div>
            </div>
            <div class="table-responsive mt-3">
              <table id="myTableInvUnidades" class="table stripe table-hover " style="width:100%">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th class="responsive-font-example fw-bold text-start">Punto de Venta</th>
                    <th class="responsive-font-example fw-bold text-end">Docenas ingresadas 12M</th>
                    <th class="responsive-font-example fw-bold text-end">Docenas Vendidas 12M</th>
                    <th class="responsive-font-example fw-bold text-end">Variación</th>
                    <th class="responsive-font-example fw-bold text-end">Docenas Existencia</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $paisesUndComp[] = array();
                  $paisesUndVen[] = array();
                  $paisesUndExi[] = array();
                  $cont1 = 0;
                  $validator2 = "true";
                  while ($rowUni = odbc_fetch_array($resultUnidades)) {
                    $validator2 = "false";
                    $docenas = floor($rowUni['UNICOM'] / 12);
                    $decimales = ($rowUni['UNICOM'] - ($docenas * 12));
                    if (strlen($decimales) == 1) {
                      $decimales = "0.0" . $decimales;
                    } else {
                      $decimales = "0." . $decimales;
                    }
                    $UNICOM = $docenas + $decimales;

                    $docenas = floor($rowUni['UNIVEN'] / 12);
                    $decimales = ($rowUni['UNIVEN'] - ($docenas * 12));
                    if (strlen($decimales) == 1) {
                      $decimales = "0.0" . $decimales;
                    } else {
                      $decimales = "0." . $decimales;
                    }
                    $UNIVEN = $docenas + $decimales;

                    $docenas = floor($rowUni['UNIEXI'] / 12);
                    $decimales = ($rowUni['UNIEXI'] - ($docenas * 12));
                    if (strlen($decimales) == 1) {
                      $decimales = "0.0" . $decimales;
                    } else {
                      $decimales = "0." . $decimales;
                    }
                    $UNIEXI = $docenas + $decimales;


                    $variacion = $UNIVEN - $UNICOM;
                    print '<tr>';
                    print '<td>' . $rowUni['CODSEC'] . '</td>';
                    print '<td class="responsive-font-example fw-bold text-start">' . $rowUni['NOMCIA'] . '</td>';
                    print '<td class="responsive-font-example fw-bold text-end">' . number_format($UNICOM, 2) . '</td>';
                    print '<td class="responsive-font-example fw-bold text-end">' . number_format($UNIVEN, 2) . '</td>';
                    if ($variacion < 0) {
                      print '<td class="text-danger responsive-font-example fw-bold text-end">' . number_format(($variacion), 2) . '</td>';
                    } else {
                      if ($variacion > 0) {
                        print '<td class="text-success responsive-font-example fw-bold text-end">' . number_format(($variacion), 2) . '</td>';
                      } else {
                        print '<td class="fw-bold responsive-font-example text-end">' . (($variacion == 0) ? ' ' : number_format($variacion, 2)) . '</td>';
                      }
                    }
                    print '<td class="responsive-font-example fw-bold text-end">' . number_format($UNIEXI, 2) . '</td>';
                    print '</tr>';
                    $paisesUndComp[$cont1] = round($UNICOM, 2);
                    $paisesUndVen[$cont1] = round($UNIVEN, 2);
                    $paisesUndExi[$cont1] = round($UNIEXI, 2);
                    $cont1++;
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer">

      </div>
    </div>
  </div>
  </div>

  </div>
  <div class="footer bg-blck flex-grow-1 d-flex justify-content-center">
    <p class="bggray responsive-font-example"><i>Lovable de Honduras S.A. de C.V</i></p>
  </div>
  <?php include '../../assets/php/ZPT/ZLO0005P/ZLO0005P.php'; ?>
</body>
</html>
