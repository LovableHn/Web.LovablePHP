<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
    <link rel="stylesheet" href="../../assets/css/vendors/select2.min.css">
    <style>
    .bg-secondary2 {
        background-color: #E7E7E7 !important;
    }
    /* Custom premium styles for Select2 */
    .select2-container--default .select2-selection--multiple {
        background-color: rgba(255, 255, 255, 0.9) !important;
        border: 1px solid #ced4da !important;
        border-radius: 8px !important;
        min-height: 45px !important;
        padding: 4px 8px !important;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #0d6efd !important;
        border: none !important;
        color: #fff !important;
        border-radius: 6px !important;
        padding: 3px 10px !important;
        font-weight: 500 !important;
        font-size: 0.85rem !important;
        margin-top: 5px !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #fff !important;
        margin-right: 5px !important;
        border-right: none !important;
        font-weight: bold !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        background-color: rgba(255, 255, 255, 0.2) !important;
        color: #fff !important;
    }
    .select2-container--default .select2-search--inline .select2-search__field {
        margin-top: 7px !important;
        font-family: inherit !important;
    }
    .select2-dropdown {
        border-radius: 12px !important;
        border: 1px solid rgba(0, 0, 0, 0.15) !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px) !important;
        overflow: hidden !important;
        z-index: 1050 !important;
    }
    .select2-results__option {
        padding: 8px 12px !important;
        border-radius: 6px !important;
        margin: 4px 6px !important;
        font-size: 0.9rem !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #0d6efd !important;
    }
    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: rgba(13, 110, 253, 0.15) !important;
        color: #0d6efd !important;
    }
    </style>
</head>

<body>
    <?php
        // Incluye el archivo 'layout-prg.php'
        include '../../layout.php';

        // Obtiene la fecha, mes y año actual
        $fecha_actual = date("Ymd");
        $mes_actual=date("m");
        $ano_actual=date("Y");

        // Establece los valores de la sesión basándose en si existen o no en la sesión actual
        $_SESSION['FechaFiltro'] = isset($_SESSION['fechapro']) && !empty($_SESSION['fechapro']) ? $_SESSION['fechapro'] : $fecha_actual;
        $_SESSION['MesFiltro'] = isset($_SESSION['mespro']) && !empty($_SESSION['mespro']) ? $_SESSION['mespro'] : $mes_actual;
        $_SESSION['AnoFiltro'] = isset($_SESSION['anopro']) && !empty($_SESSION['anopro']) ? $_SESSION['anopro'] : $ano_actual;
        $_SESSION['CompFiltro'] = isset($_SESSION['comppro']) && !empty($_SESSION['comppro']) ? "AND T1.CODCIA = ".$_SESSION['comppro'] : "AND T1.CODCIA > "."0";

        // Validaciones JS
        $ckProductos = isset($_SESSION['productosCk']) ? $_SESSION['productosCk'] : "";
        $fechafiltro = isset($_SESSION['FechaFiltro']) ? $_SESSION['FechaFiltro'] : "";
        $compfiltro = isset($_SESSION['comppro']) && !empty($_SESSION['comppro']) ? $_SESSION['comppro'] : 0;

        // Establece los valores de la sesión basándose en si existen o no en la URL
        $_SESSION['filtro'] = isset($_GET['fil']) ? $_GET['fil'] : "3";
        $_SESSION['opcion'] = isset($_GET['opc']) ? $_GET['opc'] : "1";

        // Inicializa las variables de las tablas
        $tablaDIA="";$tablaMES="";

        // Establece la consulta SQL basándose en si existe o no en la sesión actual
        $sqlquery_zlo0001p = isset($_SESSION['logicSql']) ? $_SESSION['logicSql'] : " ";
    ?>
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0 ms-2">
                <li class="breadcrumb-item">
                    <span>Módulo de facturación / Consultas</span>
                </li>
                <li class="breadcrumb-item active"><span>ZLO0001P</span></li>
            </ol>
        </nav>
    </div>
    </header>
    <div id="body-div" class="body flex-grow-1">
        <div class="card mb-5">
            <div class="card-header">
                <h1 class="fs-4 mb-1 mt-2 text-center">Consulta de ventas resumidas - Tiendas</h1>
            </div>
            <div class="card-body">
                <form id="formFiltros" action="../../assets/php/ZFA/ZLO0001P/logic.php" method="POST">
                    <div class="row mb-2">
                        <div class="col-sm-12 col-lg-6 mt-2">
                            <label>Compañía:</label>
                            <select class="form-select" id="comppro" name="comppro">
                                <option value="0" selected>Todas las compañías</option>
                            </select>
                        </div>
                        <div class="col-sm-12 col-lg-6 mt-2">
                            <label>Hasta la fecha:</label>
                            <input type="date" class="form-control" name="fechapro" id="fechapro"
                                data-date-format="dd/mm/yyyy" onfocus="(this.type='date')" onkeydown="return false;">
                        </div>
                        <div class="btn-group mt-3 d-flex justify-content-center justify-content-md-start" role="group"
                            aria-label="Basic radio toggle button group">
                            <input type="radio" class="btn-check " name="btnradio1" id="btnradio1" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example pt-3 pb-3"
                                for="btnradio1"><b>Unidades</b></label>

                            <input type="radio" class="btn-check" name="btnradio2" id="btnradio2" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3" for="btnradio2"
                                id="btnnradio2"><b>Transacciones</b></label>

                            <input type="radio" class="btn-check" name="btnradio3" id="btnradio3" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3"
                                for="btnradio3"><b>Valores Dólarizados</b></label>

                            <input type="radio" class="btn-check" name="btnradio4" id="btnradio4" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3"
                                for="btnradio4"><b>Moneda Nacional</b></label>
                        </div>
                    </div>
                </form>
                <hr>
                <div class="demo">
                    <ul class="tablist" role="tablist">
                        <li id="tab1" class="tablist__tab text-center p-3 is-active" aria-controls="panel1"
                            aria-selected="true" role="tab" tabindex="0">Día y Mes</li>
                        <li id="tab2" class="tablist__tab text-center p-3 " aria-controls="panel1" aria-selected="true"
                            role="tab" tabindex="0">Anual</li>
                        <li id="tab3" class="tablist__tab text-center p-3 " aria-controls="panel1" aria-selected="true"
                            role="tab" tabindex="0">Promedio por Transacción</li>
                        <li id="tab4" class="tablist__tab text-center p-3 float-sm-end" aria-controls="panelHistorico" aria-selected="true"
                            role="tab" tabindex="0"><svg class="svg-inline--fa fa-clock-rotate-left me-2" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="clock-rotate-left" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M75 75L41 41C25.9 25.9 0 36.6 0 57.9V168c0 13.3 10.7 24 24 24H134.1c21.4 0 32.1-25.9 17-41l-30.8-30.8C155 85.5 203 64 256 64c106 0 192 86 192 192s-86 192-192 192c-40.8 0-78.6-12.7-109.7-34.4c-14.5-10.1-34.4-6.6-44.6 7.9s-6.6 34.4 7.9 44.6C151.2 495 201.7 512 256 512c141.4 0 256-114.6 256-256S397.4 0 256 0C185.3 0 121.3 28.7 75 75zm181 53c-13.3 0-24 10.7-24 24V256c0 6.4 2.5 12.5 7 17l72 72c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-65-65V152c0-13.3-10.7-24-24-24z"></path></svg>
                            Consulta Historica</li>
                    </ul>
                    <div id="panel1" class="tablist__panel p-2" aria-labelledby="tab1" aria-hidden="false"
                        role="tabpanel">
                        <div class="table-responsive">

                            <table id="myTable" class="table stripe table-hover mt-2" style="width:100%">

                            <?php

                                // Inicializamos las variables de etiquetas
                                $label1="";$label2="";$label3="";$label4=""; $label5="";$label6="";

                                // Dependiendo del valor de 'filtro' en la sesión, asignamos diferentes valores a las etiquetas
                                switch ($_SESSION['filtro']) {
                                    case 1:
                                        $label1="Unidades día"; $label2="Unidades mes";
                                        $label3="Unidades Anual"; $label4="Unidades Año Comparación";
                                        break;
                                    case 2:
                                        $label1="Trans. día"; $label2="Trans. mes";
                                        $label3="Trans. Anual"; $label4="Trans. Año Comparación";
                                        break;
                                    default:
                                        $label1="Ventas día"; $label2="Ventas mes actual";
                                        $label3="Venta Anual"; $label4="Venta Año Comparación";
                                        $label5="Comparativo mes anterior";$label6="Comparativo mes actual ".($_SESSION['AnoFiltro']-1);
                                        break;
                                }

                                // Imprimimos el encabezado de la tabla
                                print ' <thead>';
                                print '         <tr>';
                                print '             <th class="text-start responsive-font-example d-none"></th>';
                                print '             <th class="text-start responsive-font-example d-none">ID</th>';
                                print '             <th class="text-start responsive-font-example" width="20%">Punto de venta</th>';
                                print '             <th id="thdia1" class="text-end responsive-font-example">'. $label1.'</th>';
                                print '             <th id="thdia2" class="text-end responsive-font-example">'. $label2.'</th>';

                                // Si el filtro no es 1 ni 2, imprimimos dos columnas adicionales
                                if ($_SESSION['filtro']!=1 && $_SESSION['filtro']!=2) {
                                    print '             <th id="thdia3" class="text-end responsive-font-example">'. $label5.'</th>';
                                    print '             <th id="thdia5" class="text-end responsive-font-example">Variación</th>';
                                    print '             <th id="thdia6" class="text-end responsive-font-example">Crecimiento</th>';
                                    print '             <th id="thdia4" class="text-end responsive-font-example">'. $label6.'</th>';
                                    print '             <th id="thdia7" class="text-end responsive-font-example">Variación</th>';
                                    print '             <th id="thdia8" class="text-end responsive-font-example">Crecimiento</th>';
                                }

                                // Continuamos imprimiendo el resto de las columnas
                                print '             <th id="thanual1" class="text-end responsive-font-example d-none">'.$label3.'</th>';
                                print '             <th id="thanual2" class="text-end responsive-font-example d-none">'.$label4.'</th>';
                                print '             <th id="thanual3" class="text-end responsive-font-example d-none">Variación</th>';
                                print '             <th id="thanual4" class="text-end responsive-font-example d-none">Crecimiento</th>';

                                // Si el filtro no es 2, imprimimos varias columnas adicionales
                                if($_SESSION['filtro']!=2 ){
                                    print '             <th id="thpro1" class="text-end responsive-font-example d-none">Promedio día</th>';
                                    print '             <th id="thpro2" class="text-end responsive-font-example d-none">Promedio Mes</th>';
                                    print '             <th id="thpro3"  class="text-end responsive-font-example d-none">Año '.$_SESSION['AnoFiltro'].'</th>';
                                    print '             <th id="thpro4" class="text-end responsive-font-example d-none">Año '.($_SESSION['AnoFiltro']-1).'</th>';
                                    print '             <th id="thpro5" class="text-end responsive-font-example d-none">Variación</th>';
                                    print '             <th id="thpro6" class="text-end responsive-font-example d-none">Crecimiento</th>';
                                }

                                // Cerramos el encabezado de la tabla y abrimos el cuerpo de la tabla
                                print '         </tr>';
                                print '     </thead>';
                                print '     <tbody id="myTableBody">';
                            ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Panel Histórico -->
                    <div id="panelHistorico" class="tablist__panel p-3 d-none" aria-labelledby="tab4" role="tabpanel">
                        <!-- Controles de Filtros Históricos -->
                        <div class="card mb-4 border-0 shadow-sm" style="background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(10px); border-radius: 12px;">
                            <div class="card-body p-3">
                                <div class="row align-items-end">
                                    <div class="col-sm-12 col-md-3 mb-2 mb-md-0">
                                        <label class="fw-bold text-secondary mb-1" style="font-size: 0.9rem;">
                                            <i class="fa-solid fa-calendar-days me-1"></i> Años a comparar:
                                        </label>
                                        <input type="number" class="form-control border-0 shadow-sm text-center" id="aniosHistorico" value="5" min="1" max="50" style="border-radius: 8px; height: 45px;">
                                    </div>
                                    <div class="col-sm-12 col-md-6 mb-2 mb-md-0">
                                        <label class="fw-bold text-secondary mb-1" style="font-size: 0.9rem;">
                                            <i class="fa-solid fa-store me-1"></i> Tiendas a incluir:
                                        </label>
                                        <select class="form-select border-0 shadow-sm" id="tiendasHistorico" multiple="multiple" style="border-radius: 8px; height: 45px;">
                                            <!-- Las tiendas se cargarán dinámicamente -->
                                        </select>
                                    </div>
                                    <div class="col-sm-12 col-md-3">
                                        <button type="button" class="btn btn-primary w-100 fw-bold shadow-sm d-flex align-items-center justify-content-center" id="btnCargarHistorico" style="border-radius: 8px; height: 45px; background: linear-gradient(135deg, #0d6efd, #0a58ca); border: none;">
                                            <i class="fa-solid fa-arrows-rotate me-2"></i> Actualizar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contenedores de Gráficos -->
                        <div class="row">
                            <div class="col-lg-6 col-12 mb-4">
                                <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex align-items-center justify-content-between">
                                        <h5 class="card-title fw-bold text-dark mb-0" style="font-size: 1.1rem;">
                                            <i class="fa-solid fa-chart-line text-primary me-2"></i>Comparativa Anual
                                        </h5>
                                        <span class="badge bg-light text-dark shadow-sm py-2 px-3 fw-semibold" style="font-size: 0.8rem;" id="badgeAnioFiltro">Anual</span>
                                    </div>
                                    <div class="card-body">
                                        <div id="chartAnualContainer" style="width: 100%; height: 450px;"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-6 col-12 mb-4">
                                <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex align-items-center justify-content-between">
                                        <h5 class="card-title fw-bold text-dark mb-0" style="font-size: 1.1rem;">
                                            <i class="fa-solid fa-chart-area text-success me-2"></i>Comparativa Mensual
                                        </h5>
                                        <span class="badge bg-light text-dark shadow-sm py-2 px-3 fw-semibold" style="font-size: 0.8rem;" id="badgeMensualFiltro">Mes a Mes</span>
                                    </div>
                                    <div class="card-body">
                                        <div id="chartMensualContainer" style="width: 100%; height: 450px;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="footer bg-blck flex-grow-1 d-flex justify-content-center">
        <p class="bggray responsive-font-example"><i>Lovable de Honduras S.A. de C.V</i></p>
    </div>
    <script src="../../assets/js/vendors/select2.min.js"></script>
    <?php include '../../assets/js/PRG/ZFA/ZLO0001P/ZLO0001P.php'; ?>
</body>

</html>
