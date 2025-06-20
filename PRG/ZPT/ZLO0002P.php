<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
</head>
<body>
    <?php
    include '../layout-prg.php';
    include '../../assets/js/PRG/ZPT/ZLO0002P.php';
    ?>
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0 ms-2">
                <li class="breadcrumb-item">
                    <span>Producto Terminado / Inventarios</span>
                </li>
                <li class="breadcrumb-item active"><span>ZLO0002P</span></li>
            </ol>
        </nav>
    </div>
    </header>
    <div id="body-div" class="body flex-grow-3">
        <div class="card mb-5">
            <div class="card-header">

            </div>
            <div class="card-body">
                <div class="container">
                    <div class="row mb-3">
                        <div class="col-6 col-lg-5">
                            <div>
                                <label class="form-control border border-0">Mostrar año:</label>
                            </div>
                            <div>
                                <select id="setYearTab" class="form-select fw-bold">
                                </select>
                            </div>
                        </div>
                        <div class="col-6 col-lg-5">
                            <div>
                                <label class="form-control border border-0">Mostrar mes:</label>
                            </div>
                            <div>
                                <select id="setMesTab" class="form-select fw-bold">
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-2">
                            <div>
                                <label class="form-control border border-0">‎‎‎‎‎</label>
                            </div>
                            <div>
                                <button class="btn btn-danger text-white fw-bold" id="btnSearch" style="width:100%;">
                                    <i class="fa-solid fa-magnifying-glass"></i> Buscar</button>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="filtro1" class=" mt-2" id="">Visualizar gráfica por:</label>
                            <select id="selgra" class="form-select mb-2">
                                <option value="1">Mes vs mes anterior</option>
                                <option value="2">Mes vs mismo mes del año anterior</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="demo">
                    <div class="text-center">
                        <ul class="tablist" role="tablist">
                            <li id="tab1" class="tablist__tab text-center p-3  is-active" aria-controls="panel1"
                                aria-selected="true" role="tab" tabindex="0">Puntos de venta</li>
                            <li id="tab2" class="tablist__tab text-center p-3" aria-controls="panel2"
                                aria-selected="false" role="tab" tabindex="0">Países</li>
                            <li id="tab3" class="tablist__tab text-center p-3" aria-controls="panel3"
                                aria-selected="false" role="tab" tabindex="0">Fabrica</li>
                        </ul>
                    </div>
                    <div id="panel1" class="tablist__panel" aria-labelledby="tab1" aria-hidden="false" role="tabpanel">
                        <div class="card p-3">
                            <h5 class="fs-4 mb-2 mt-2 text-center responsive-font-example">Inventario disponible por
                                punto de venta</h5>
                            <form action="../../assets/php/ZPT/ZLO0002P/ordenLogica1.php" method="POST" id="formOrden"
                                class="mb-3">
                                <div class="row">
                                    <div class="col-12 ">
                                        <div class="row">
                                            <div class="col-12 col-lg-3 mt-2 d-flex  flex-wrap">
                                                <label for="cbbOrden2" class="me-3 mt-2" id="lblcbbOrden2">Organizar
                                                    por: </label>
                                                <select name="cbbOrden2" id="cbbOrden2" class="form-select">
                                                    <option value="1">Punto de venta</option>
                                                    <option value="2">Mayor a Menor</option>
                                                    <option value="3">Menor a Mayor</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-lg-6 mt-2 d-flex flex-wrap">
                                                <label for="filtro1" class=" mt-2" id="">Puntos de ventas: </label>
                                                <select name="filtro1" id="filtro1" class="form-select">
                                                    <option value="11">Honduras (Lov. Ecommerce)</option>
                                                    <option value="9">Honduras (Mod. Íntima)</option>
                                                    <option value="10">Guatemala</option>
                                                    <option value="12">El Salvador</option>
                                                    <option value="13">Costa Rica</option>
                                                    <option value="16">Nicaragua</option>
                                                    <option value="15">Republica Dominicana</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-lg-3 mt-4">
                                                <div class="form-control mt-2">
                                                    <input class="form-check-input" type="checkbox" value="1"
                                                        id="productos" name="productos">
                                                    <label class="form-check-label" for="productos">
                                                        Incluir otros productos
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="graficasPC">
                                <div class="row">
                                    <div class="col-12">
                                        <figure class="highcharts-figure">
                                            <div id="container" class="highcharts-dark text-white Math.rounded"></div>
                                        </figure>
                                    </div>
                                </div>

                            </div>
                            <div class="graficasMovil justify-content-center mt-3 mb-3" style='width:100%;'>
                                <canvas id="miGrafica4"></canvas>
                            </div>
                            <hr class="mt-4 mb-4">

                            <div class="table-responsive">
                                <table id="myTableInventario" class="table stripe table-hover " style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="d-none">ID</th>
                                            <th>Punto de Venta</th>
                                            <th>Docenas <span id="Pv1"></span></th>
                                            <th>Docenas <span id="Pv2"></span></th>
                                            <th>Docenas <span id="Pv3"></span></th>
                                        </tr>
                                    </thead>
                                    <tbody id="myTableInventarioBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div id="panel2" class="tablist__panel is-hidden" aria-labelledby="tab2" aria-hidden="true"
                        role="tabpanel">
                        <div class="card p-3">
                            <h5 class="fs-4 mb-4 mt-2 text-center responsive-font-example">Inventario disponible por
                                país</h5>
                            <form action="../../assets/php/ZPT/ZLO0002P/ordenLogica1.php" method="POST" id="formOrden3"
                                class="mb-3">
                                <div class="row">
                                    <div class="col-12 ">
                                        <div class="row">
                                            <div class="col-12 col-lg-3 mt-2 d-flex  flex-wrap">
                                                <label for="cbbOrden3" class="me-3 mt-2" id="lblcbbOrden3">Organizar
                                                    por: </label>
                                                <select name="cbbOrden3" id="cbbOrden3" class="form-select">
                                                    <option value="1">País</option>
                                                    <option value="2">Mayor a Menor</option>
                                                    <option value="3">Menor a Mayor</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-lg-3 mt-4">
                                                <div class="form-control mt-2">
                                                    <input class="form-check-input" type="checkbox" value="1"
                                                        id="productos3" name="productos3">
                                                    <label class="form-check-label" for="productos3">
                                                        Incluir otros productos
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-6 mt-2 d-flex flex-wrap">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="positionRel" style='width:100%'>
                                <div class="graficasPC">
                                    <figure class="highcharts-figure">
                                        <div id="container2"></div>
                                    </figure>
                                </div>
                            </div>
                            <div class="graficasMovil justify-content-center mt-3 mb-3">
                                <canvas id="miGrafica3"></canvas>
                            </div>
                            <hr class="mt-4 mb-4">
                            <div class="table-responsive">
                                <table id="myTableInventarioPaises" class="table stripe table-hover "
                                    style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="d-none">ID</th>
                                            <th>Pais</th>
                                            <th>Docenas <span id="Pai1"></span></th>
                                            <th>Docenas <span id="Pai2"></span></th>
                                            <th>Docenas <span id="Pai3"></span></th>
                                        </tr>
                                    </thead>
                                    <tbody id="myTableInventarioPaisesBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div id="panel3" class="tablist__panel is-hidden" aria-labelledby="tab3" aria-hidden="true"
                        role="tabpanel">
                        <div class="card p-3">
                            <h5 class="fs-4 mb-4 mt-2 text-center responsive-font-example">Inventario disponible en
                                Fabrica</h5>
                            <form action="../../assets/php/ZPT/ZLO0002P/ordenLogica1.php" method="POST" id="formOrden4"
                                class="mb-3">
                                <div class="row">
                                    <div class="col-12 ">
                                        <div class="row">
                                            <div class="col-12 col-lg-3 mt-2 d-flex  flex-wrap">
                                                <label for="cbbOrden4" class="me-3 mt-2" id="lblcbbOrden4">Organizar
                                                    por: </label>
                                                <select name="cbbOrden4" id="cbbOrden4" class="form-select">
                                                    <option value="2">Mayor a Menor</option>
                                                    <option value="3">Menor a Mayor</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-lg-3 mt-4">
                                                <div class="form-control mt-2">
                                                    <input class="form-check-input" type="checkbox" value="1"
                                                        id="productos4" name="productos4">
                                                    <label class="form-check-label" for="productos4">
                                                        Incluir otros productos
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-6 mt-2 d-flex flex-wrap">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="positionRel" style='width:100%'>
                                <figure class="highcharts-figure">
                                    <div id="container3"></div>
                                </figure>
                            </div>
                            <hr class="mt-4 mb-4">
                            <div class="table-responsive">
                                <table id="myTableInventarioFab" class="table stripe table-hover " style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="d-none">ID</th>
                                            <th>Fabrica</th>
                                            <th>Docenas <span id="Fab1"></span></th>
                                            <th>Docenas <span id="Fab2"></span></th>
                                            <th>Docenas <span id="Fab3"></span></th>
                                        </tr>
                                    </thead>
                                    <tbody id="myTableInventarioFabBody">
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
</body>

</html>