<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
</head>

<body>
  <?php
  include '../layout-prg.php';
  include '../../assets/php/ZPT/ZLO0008P/ZLO0008Psql.php';
  ?>
  <div class="container-fluid">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb my-0 ms-2">
        <li class="breadcrumb-item">
          <span>Producto Terminado / Meses de inventarios</span>
        </li>
        <li class="breadcrumb-item active"><span>ZLO0008P</span></li>
      </ol>
    </nav>
  </div>
  </header>
  <div id="body-div" class="body flex-grow-3">
    <div class="card mb-5">
      <div class="card-header">
        <h1 class="fs-4 mb-1 mt-2 text-center">Meses de inventario por Línea</h1>
      </div>
      <div class="card-body" id="body-page">
        <div class="position-relative">
          <form id="formFiltros" action="../../assets/php/ZPT/ZLO0008P/filtrosLogica.php" method="POST">
            <div class="row mb-2">
              <div class="col-sm-12 col-lg-6 mt-2">
                <label>País:</label>
                <select class="form-select  mt-1" id="cbbPais" name="cbbPais">

                </select>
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
              tabindex="0">
              <?php if ($paisfiltro === "01") {
                echo "Docenas";
              } else {
                echo "Unidades";
              } ?>
            </li>
          </ul>
          <div id="panel1" class="tablist__panel p-3" aria-labelledby="tab1" aria-hidden="false" role="tabpanel">
            <div id="grafica1">
              <figure class="highcharts-figure">
                <div id="container"></div>
              </figure>
            </div>

            <div class="table-responsive mt-3" style="width:100%">
              <table id="myTableInvMeses" class="table stripe table-hover " style="width:100%">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th class="responsive-font-example text-start">Línea</th>
                    <th class="responsive-font-example text-end">Prom. Vta 12M
                      <?php echo $lblDocenas; ?>
                    </th>
                    <th class="responsive-font-example text-end">Prom. Vta 6M
                      <?php echo $lblDocenas; ?>
                    </th>
                    <th class="responsive-font-example text-end">Meses Inv.12M</th>
                    <th class="responsive-font-example text-end">Mes Actual</th>
                    <th class="responsive-font-example text-end">Mes anterior</th>
                    <th class="responsive-font-example text-end">2 Meses anterior</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  // Inicializando arrays y variables
                  $paisesLabel1[] = array();
                  $cont = 0;
                  $paisesM1[] = array();
                  $paisesM2[] = array();
                  $paisesM3[] = array();
                  $paisesM4[] = array();
                  $paisesM5[] = array();
                  $paisesM6[] = array();
                  $validator1 = "true";
                  $firstvalue = 0;
                  $i = 0;
                  // Recorriendo los resultados de la consulta
                  while ($rowMeses = odbc_fetch_array($resultMeses)) {
                    // Obteniendo el primer valor
                    for ($i; $i <= 1; $i++) {
                      $firstvalue = number_format($rowMeses['PRV12M'], 2);
                    }
                    $i = 5;
                    // Si el primer valor no es cero
                    if ($firstvalue != 0) {
                      $validator1 = "false";
                      $PRV12M = $rowMeses['PRV12M'];
                      $PRV06M = $rowMeses['PRV06M'];
                      // Si el país seleccionado es "01"
                      if ($paisfiltro === "01") {
                        // Calculando docenas y decimales
                        $docenas = floor($rowMeses['PRV12M'] / 12);
                        $decimales = ($rowMeses['PRV12M'] - ($docenas * 12));
                        // Formateando decimales
                        if (strlen($decimales) == 1) {
                          $decimales = "0.0" . $decimales;
                        } else {
                          $decimales = "0." . $decimales;
                        }
                        $PRV12M = $docenas + $decimales;

                        // Repitiendo el proceso para PRV06M
                        $docenas = floor($rowMeses['PRV06M'] / 12);
                        $decimales = ($rowMeses['PRV06M'] - ($docenas * 12));
                        if (strlen($decimales) == 1) {
                          $decimales = "0.0" . $decimales;
                        } else {
                          $decimales = "0." . $decimales;
                        }
                        $PRV06M = $docenas + $decimales;
                      }

                      // Imprimiendo la fila de la tabla
                      print '<tr>';
                      print '<td>1</td>';
                      // Recorriendo las marcas
                      for ($i = 0; $i < count($marcasId); $i++) {
                        // Si la marca coincide con la del resultado
                        if ($marcasId[$i] == $rowMeses['MARCA']) {
                          // Imprimiendo la marca
                          print '<td class="responsive-font-example fw-bold text-start">' . $marcasLabel[$i] . '</td>';
                          // Guardando la marca en el array
                          $paisesLabel1[$cont] = $marcasLabel[$i];
                        }
                      }
                      switch ($paisfiltro) {
                        case 1:
                          $MIN12M = $rowMeses['MIN12M'] / 20;
                          $M1 = $rowMeses['M1'] / 20;
                          $M2 = $rowMeses['M2'] / 20;
                          $M3 = $rowMeses['M3'] / 20;
                          $M4 = $rowMeses['M4'] / 20;
                          $M5 = $rowMeses['M5'] / 20;
                          $M6 = $rowMeses['M6'] / 20;
                          break;
                        case 2:
                          $MIN12M = $rowMeses['MIN12M'] / 2;
                          $M1 = $rowMeses['M1'] / 2;
                          $M2 = $rowMeses['M2'] / 2;
                          $M3 = $rowMeses['M3'] / 2;
                          $M4 = $rowMeses['M4'] / 2;
                          $M5 = $rowMeses['M5'] / 2;
                          $M6 = $rowMeses['M6'] / 2;
                          break;
                        case 3:
                          $MIN12M = $rowMeses['MIN12M'] / 5;
                          $M1 = $rowMeses['M1'] / 5;
                          $M2 = $rowMeses['M2'] / 5;
                          $M3 = $rowMeses['M3'] / 5;
                          $M4 = $rowMeses['M4'] / 5;
                          $M5 = $rowMeses['M5'] / 5;
                          $M6 = $rowMeses['M6'] / 5;
                          break;
                        case 4:
                          $MIN12M = $rowMeses['MIN12M'] / 4;
                          $M1 = $rowMeses['M1'] / 4;
                          $M2 = $rowMeses['M2'] / 4;
                          $M3 = $rowMeses['M3'] / 4;
                          $M4 = $rowMeses['M4'] / 4;
                          $M5 = $rowMeses['M5'] / 4;
                          $M6 = $rowMeses['M6'] / 4;
                          break;
                        case 5:
                          $MIN12M = $rowMeses['MIN12M'] / 2;
                          $M1 = $rowMeses['M1'] / 2;
                          $M2 = $rowMeses['M2'] / 2;
                          $M3 = $rowMeses['M3'] / 2;
                          $M4 = $rowMeses['M4'] / 2;
                          $M5 = $rowMeses['M5'] / 2;
                          $M6 = $rowMeses['M6'] / 2;
                          break;
                        case 6:
                          $MIN12M = $rowMeses['MIN12M'] / 2;
                          $M1 = $rowMeses['M1'] / 2;
                          $M2 = $rowMeses['M2'] / 2;
                          $M3 = $rowMeses['M3'] / 2;
                          $M4 = $rowMeses['M4'] / 2;
                          $M5 = $rowMeses['M5'] / 2;
                          $M6 = $rowMeses['M6'] / 2;
                          break;
                        default:
                          $MIN12M = $rowMeses['MIN12M'] / 1;
                          $M1 = $rowMeses['M1'] / 1;
                          $M2 = $rowMeses['M2'] / 1;
                          $M3 = $rowMeses['M3'] / 1;
                          $M4 = $rowMeses['M4'] / 1;
                          $M5 = $rowMeses['M5'] / 1;
                          $M6 = $rowMeses['M6'] / 1;
                          break;
                      }
                      if ($PRV12M == 0) {
                        print '<td class="responsive-font-example fw-bold text-end"> </td>';
                      } else {
                        print '<td class="responsive-font-example fw-bold text-end">' . number_format($PRV12M, 2) . '</td>';
                      }
                      if ($PRV06M == 0) {
                        print '<td class="responsive-font-example fw-bold text-end"> </td>';
                      } else {
                        print '<td class="responsive-font-example fw-bold text-end">' . number_format($PRV06M, 2) . '</td>';
                      }
                      if ($rowMeses['MIN12M'] == 0) {
                        print '<td class="responsive-font-example fw-bold text-end"> </td>';
                      } else {
                        print '<td class="responsive-font-example fw-bold text-end">' . number_format($MIN12M, 2) . '</td>';
                      }
                      if ($rowMeses['M1'] == 0) {
                        print '<td class="responsive-font-example fw-bold text-end"> </td>';
                      } else {
                        print '<td class="responsive-font-example fw-bold text-end">' . number_format($M1, 2) . '</td>';
                      }
                      if ($rowMeses['M2'] == 0) {
                        print '<td class="responsive-font-example fw-bold text-end"> </td>';
                      } else {
                        print '<td class="responsive-font-example fw-bold text-end">' . number_format($M2, 2) . '</td>';
                      }
                      if ($rowMeses['M3'] == 0) {
                        print '<td class="responsive-font-example fw-bold text-end"> </td>';
                      } else {
                        print '<td class="responsive-font-example fw-bold text-end">' . number_format($M3, 2) . '</td>';
                      }
                      print '</tr>';
                      $paisesM1[$cont] = round($M1, 2);
                      $paisesM2[$cont] = round($M2, 2);
                      $paisesM3[$cont] = round($M3, 2);
                      $paisesM4[$cont] = round($M4, 2);
                      $paisesM5[$cont] = round($M5, 2);
                      $paisesM6[$cont] = round($M6, 2);
                      $cont++;
                    }
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
          <div id="panel2" class="tablist__panel is-hidden p-3" aria-labelledby="tab2" aria-hidden="true"
            role="tabpanel">
            <div id="grafica2" class="row">
              <div id="carouselExampleDark" class="carousel carousel-dark slide">
                <div class="carousel-indicators">
                  <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
                  <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
                </div>
                <div class="carousel-inner">
                  <div class="carousel-item active">
                    <div class="me-5 ms-5">
                      <figure class="highcharts-figure">
                        <div id="container2"></div>
                      </figure>
                    </div>
                  </div>
                  <div class="carousel-item">
                    <div class="me-5 ms-5">
                      <figure class="highcharts-figure">
                        <div id="container3"></div>
                      </figure>
                    </div>
                  </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark"
                  data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark"
                  data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>

            </div>
            <div class="table-responsive mt-3">
              <table id="myTableInvUnidades" class="table stripe table-hover " style="width:100%">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th class="responsive-font-example fw-bold text-start">Línea</th>
                    <th class="responsive-font-example fw-bold text-end">
                      <?php if ($paisfiltro === "01") {
                        echo "Docenas";
                      } else {
                        echo "Unidades";
                      } ?>
                      Compradas 12M
                    </th>
                    <th class="responsive-font-example fw-bold text-end">
                      <?php if ($paisfiltro === "01") {
                        echo "Docenas";
                      } else {
                        echo "Unidades";
                      } ?>
                      Vendidas 12M
                    </th>
                    <th class="responsive-font-example fw-bold text-end">Variación</th>
                    <th class="responsive-font-example fw-bold text-end">
                      <?php if ($paisfiltro === "01") {
                        echo "Docenas";
                      } else {
                        echo "Unidades";
                      } ?>
                      Existencia
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $paisesUndComp[] = array();
                  $paisesUndVen[] = array();
                  $paisesUndExi[] = array();
                  $cont1 = 0;
                  $paisesLabel2[] = array();
                  $validator2 = "true";
                  $firstvalue = 0;
                  $i = 0;
                  while ($rowUni = odbc_fetch_array($resultUnidades)) {

                    for ($i; $i <= 1; $i++) {
                      $firstvalue = number_format($rowUni['UNICOM'], 2);
                    }
                    $i = 5;
                    if ($firstvalue != 0) {
                      $validator2 = "false";
                      $variacion = $rowUni['UNIVEN'] - $rowUni['UNICOM'];
                      $UNICOM = $rowUni['UNICOM'];
                      $UNIVEN = $rowUni['UNIVEN'];
                      $UNIEXI = $rowUni['UNIEXI'];
                      // Si el filtro de país es "01"
                      if ($paisfiltro === "01") {
                        // Calcula las docenas de UNICOM
                        $docenas = floor($rowUni['UNICOM'] / 12);
                        // Calcula los decimales de UNICOM
                        $decimales = ($rowUni['UNICOM'] - ($docenas * 12));
                        // Si la longitud de los decimales es 1, añade "0.0" delante
                        if (strlen($decimales) == 1) {
                          $decimales = "0.0" . $decimales;
                        } else {
                          // Si no, añade "0." delante
                          $decimales = "0." . $decimales;
                        }
                        // Suma las docenas y los decimales para obtener UNICOM
                        $UNICOM = $docenas + $decimales;
                        //
                        // Repite el proceso para UNIVEN
                        $docenas = floor($rowUni['UNIVEN'] / 12);
                        $decimales = ($rowUni['UNIVEN'] - ($docenas * 12));
                        if (strlen($decimales) == 1) {
                          $decimales = "0.0" . $decimales;
                        } else {
                          $decimales = "0." . $decimales;
                        }
                        $UNIVEN = $docenas + $decimales;
                        //
                        // Repite el proceso para UNIEXI
                        $docenas = floor($rowUni['UNIEXI'] / 12);
                        $decimales = ($rowUni['UNIEXI'] - ($docenas * 12));
                        if (strlen($decimales) == 1) {
                          $decimales = "0.0" . $decimales;
                        } else {
                          $decimales = "0." . $decimales;
                        }
                        $UNIEXI = $docenas + $decimales;
                      }

                      // Imprime una fila de la tabla
                      print '<tr>';
                      // Imprime la marca
                      print '<td>' . $rowUni['MARCA'] . '</td>';
                      // Recorre las marcas
                      for ($i = 0; $i < count($marcasId); $i++) {
                        // Si la marca coincide, imprime la etiqueta de la marca
                        if ($marcasId[$i] == $rowUni['MARCA']) {
                          print '<td class="responsive-font-example fw-bold text-start">' . $marcasLabel[$i] . '</td>';
                          // Añade la etiqueta de la marca a paisesLabel2
                          $paisesLabel2[$cont1] = $marcasLabel[$i];
                        }
                      }
                      // Imprime UNICOM, UNIVEN, variación y UNIEXI con formato
                      if ($UNICOM == 0) {
                        print '<td class="responsive-font-example fw-bold text-end"> </td>';
                      } else {
                        print '<td class="responsive-font-example fw-bold text-end">' . number_format($UNICOM, 2) . '</td>';
                      }
                      if ($UNIVEN == 0) {
                        print '<td class="responsive-font-example fw-bold text-end"> </td>';
                      } else {
                        print '<td class="responsive-font-example fw-bold text-end">' . number_format($UNIVEN, 2) . '</td>';
                      }
                      if ($variacion < 0) {
                        print '<td class="text-danger responsive-font-example fw-bold text-end">' . number_format(($variacion), 0) . '</td>';
                      } else {
                        if ($variacion > 0) {
                          print '<td class="text-success responsive-font-example fw-bold text-end">' . number_format(($variacion), 0) . '</td>';
                        } else {
                          print '<td class="fw-bold responsive-font-example text-end">' . (($variacion == 0) ? ' ' : number_format($variacion, 0)) . '</td>';
                        }
                      }
                      if ($UNIEXI == 0) {
                        print '<td class="responsive-font-example fw-bold text-end"> </td>';
                      } else {
                        print '<td class="responsive-font-example fw-bold text-end">' . number_format($UNIEXI, 2) . '</td>';
                      }
                      // Cierra la fila de la tabla
                      print '</tr>';
                      // Añade UNICOM, UNIVEN y UNIEXI a sus respectivos arrays
                      $paisesUndComp[$cont1] = round($UNICOM, 2);
                      $paisesUndVen[$cont1] = round($UNIVEN, 2);
                      $paisesUndExi[$cont1] = round($UNIEXI, 2);
                      // Incrementa el contador
                      $cont1++;
                    }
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
  <?php include '../../assets/php/ZPT/ZLO0008P/ZLO0008P.php'; ?>
</body>

</html>