<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
</head>

<body>
    <?php
    include '../layout-prg.php';
    include '../../assets/php/ZPT/ZLO0009P/headera.php';
    ?>
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0 ms-2">
                <li class="breadcrumb-item">
                    <span>Producto Terminado / Inventario por clasificación de producto</span>
                </li>
                <li class="breadcrumb-item active"><span>ZLO0009P</span></li>
            </ol>
        </nav>
    </div>
    </header>
    <div id="body-div" class="body flex-grow-1">
        <div class="card mb-5">
            <div class="card-header">
                <h1 class="fs-4 mb-1 mt-2 text-center">Análisis de Inventario por clasificación de productos por país
                </h1>
            </div>
            <div class="card-body" id="body-page">
                <div id="loaderExcel" class="d-none">
                    <button class="btn btn-success position-absolute top-0 start-50 translate-top p-4"
                        style="z-index: 9999; margin-top: 350px;" type="button" disabled>
                        <i class="fa-solid fa-file-excel fa-flip text-white" style="font-size:70px;"></i>
                    </button>
                    <div class="position-absolute top-0 start-0 w-100  bg-secondary bg-opacity-50 rounded"
                        style="z-index: 9998; height:2500px !important; width:7800px !important;"></div>
                </div>
                <div class="card border border-0">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="position-relative">
                                    <form>
                                        <div class="row mb-2">
                                            <div class="col-0 col-lg-3">

                                            </div>
                                            <div class="col-12 col-lg-3">
                                                <label class="mt-2">País:</label>
                                                <select class="form-select mt-1 fw-bold" id="cbbAgrup">
                                                    <option value="11">Tiendas Honduras (Lov. Ecommerce)</option>
                                                    <option value="9">Tiendas Honduras (Mod. Íntima)</option>
                                                    <option value="10">Tiendas Guatemala</option>
                                                    <option value="12">Tiendas El Salvador</option>
                                                    <option value="13">Tiendas Costa Rica</option>
                                                    <option value="16">Tiendas Nicaragua</option>
                                                    <option value="15">Tiendas Republica Dominicana</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-lg-3">
                                                <label class="mt-2">Año:</label>
                                                <select class="form-select  mt-1" id="cbbAno" name="cbbAno">
                                                    <?php
                                                    $anio_actual = date('Y');
                                                    for ($i = $anio_actual; $i >= 2015; $i--) {
                                                        echo "<option value='$i'>$i</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-0 col-lg-3">

                                            </div>
                                            <div class="col-12">
                                                <hr>
                                            </div>
                                            <div class="col-12">
                                                <figure class="highcharts-figure">
                                                    <div id="container" class="highcharts-dark text-white Math.rounded">
                                                    </div>
                                                </figure>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mb-2">
                        <button type="button" id="exportExcel" class="btn btn-success text-light fs-6 text-center"
                            style="width:20%;">
                            <i class="fa-solid fa-file-excel me-1"></i><b>Enviar a Excel</b>
                        </button>
                    </div>
                </div>

                <div class="table-responsive" style="width:100%">
                    <table id="tableInventario" class="table stripe table-hover text-center "
                        style="width:100%; font-size:15px; color:#000;">
                        <thead>
                            <tr>
                                <th colspan="2" class=" border border-dark bg-secondary  border-bottom-0"></th>
                                <th colspan="20" class=" border border-dark bg-secondary align-middle">
                                    <span id="lblano1" class="fs-5"></span>
                                </th>
                            </tr>
                            <tr>
                                <th colspan="2"
                                    class=" border border-dark bg-secondary border-bottom-0 border-top-0 boder-end-0 ">
                                </th>
                                <th colspan="2" class=" border border-dark bg-secondary align-middle">Inventario Precio
                                    Regular</th>
                                <th colspan="14" class=" border border-dark bg-secondary align-middle">Inventario Con
                                    Descuento</th>
                                <th colspan="4" class=" border border-dark bg-secondary align-middle">Segundas</th>
                            </tr>
                            <tr>
                                <th colspan="2"
                                    class=" border border-dark bg-secondary border-bottom-0 border-top-0 boder-end-0 ">
                                </th>
                                <th colspan="2" class=" border border-dark bgEnc1">Sin Descuento</th>
                                <th colspan="2" class=" border border-dark bgEnc3">20%</th>
                                <th colspan="2" class=" border border-dark bgEnc4">30%</th>
                                <th colspan="2" class=" border border-dark bgEnc5">40%</th>
                                <th colspan="2" class=" border border-dark bgEnc6">50%</th>
                                <th colspan="2" class=" border border-dark bgEnc7">60%</th>
                                <th colspan="2" class=" border border-dark bgEnc8">70%</th>
                                <th colspan="2" class="border border-dark bgEnc9">&gt; 70%</th>
                                <th colspan="2" class=" border border-dark bgEnc10">Segunda Nivel 1</th>
                                <th colspan="2" class=" border border-dark bgEnc11">Segunda Nivel 2</th>
                            </tr>
                            <tr>
                                <th class=" border border-dark bg-secondary">Mes</th>
                                <th class=" border border-dark bg-secondary">Total</th>
                                <th class=" border border-dark bgCol1">Und.</th>
                                <th class=" border border-dark bgCol1">Porce.</th>
                                <th class=" border border-dark bgCol3">Und.</th>
                                <th class=" border border-dark bgCol3">Porce.</th>
                                <th class=" border border-dark bgCol4">Und.</th>
                                <th class=" border border-dark bgCol4">Porce.</th>
                                <th class=" border border-dark bgCol5">Und.</th>
                                <th class=" border border-dark bgCol5">Porce.</th>
                                <th class=" border border-dark bgCol6">Und.</th>
                                <th class=" border border-dark bgCol6">Porce.</th>
                                <th class=" border border-dark bgCol7">Und.</th>
                                <th class=" border border-dark bgCol7">Porce.</th>
                                <th class=" border border-dark bgCol8">Und.</th>
                                <th class=" border border-dark bgCol8">Porce.</th>
                                <th class=" border border-dark bgCol9">Und.</th>
                                <th class=" border border-dark bgCol9">Porce.</th>
                                <th class=" border border-dark bgCol10">Und.</th>
                                <th class=" border border-dark bgCol10">Porce.</th>
                                <th class=" border border-dark bgCol11">Und.</th>
                                <th class=" border border-dark bgCol11">Porce.</th>
                            </tr>
                        </thead>
                        <tbody id="tableInventarioDetalle">
                        </tbody>
                    </table>
                </div>
                <div class="table-responsive mt-4" style="width:100%">
                    <table id="tableInventario2" class="table stripe table-hover text-center "
                        style="width:100%; font-size:15px; color:#000;">
                        <thead>
                            <tr>
                                <th colspan="2" class=" border border-dark bg-secondary  border-bottom-0"></th>
                                <th colspan="22" class=" border border-dark bg-secondary align-middle">
                                    <span id="lblano2" class="fs-5"></span>
                                </th>
                            </tr>
                            <tr>
                                <th colspan="2"
                                    class=" border border-dark bg-secondary border-bottom-0 border-top-0 boder-end-0 ">
                                </th>
                                <th colspan="2" class=" border border-dark bg-secondary align-middle">Inventario Precio
                                    Regular</th>
                                <th colspan="14" class=" border border-dark bg-secondary align-middle">Inventario Con
                                    Descuento</th>
                                <th colspan="4" class=" border border-dark bg-secondary align-middle">Segundas</th>
                            </tr>
                            <tr>
                                <th colspan="2"
                                    class=" border border-dark bg-secondary border-bottom-0 border-top-0 boder-end-0 ">
                                </th>
                                <th colspan="2" class=" border border-dark bgEnc1">Sin Descuento</th>
                                <th colspan="2" class=" border border-dark bgEnc3">20%</th>
                                <th colspan="2" class=" border border-dark bgEnc4">30%</th>
                                <th colspan="2" class=" border border-dark bgEnc5">40%</th>
                                <th colspan="2" class=" border border-dark bgEnc6">50%</th>
                                <th colspan="2" class=" border border-dark bgEnc7">60%</th>
                                <th colspan="2" class=" border border-dark bgEnc8">70%</th>
                                <th colspan="2" class="border border-dark bgEnc9">&gt; 70%</th>
                                <th colspan="2" class=" border border-dark bgEnc10">Segunda Nivel 1</th>
                                <th colspan="2" class=" border border-dark bgEnc11">Segunda Nivel 2</th>
                            </tr>
                            <tr>
                                <th class=" border border-dark bg-secondary">Mes</th>
                                <th class=" border border-dark bg-secondary">Total</th>
                                <th class=" border border-dark bgCol1">Und.</th>
                                <th class=" border border-dark bgCol1">Porce.</th>
                                <th class=" border border-dark bgCol3">Und.</th>
                                <th class=" border border-dark bgCol3">Porce.</th>
                                <th class=" border border-dark bgCol4">Und.</th>
                                <th class=" border border-dark bgCol4">Porce.</th>
                                <th class=" border border-dark bgCol5">Und.</th>
                                <th class=" border border-dark bgCol5">Porce.</th>
                                <th class=" border border-dark bgCol6">Und.</th>
                                <th class=" border border-dark bgCol6">Porce.</th>
                                <th class=" border border-dark bgCol7">Und.</th>
                                <th class=" border border-dark bgCol7">Porce.</th>
                                <th class=" border border-dark bgCol8">Und.</th>
                                <th class=" border border-dark bgCol8">Porce.</th>
                                <th class=" border border-dark bgCol9">Und.</th>
                                <th class=" border border-dark bgCol9">Porce.</th>
                                <th class=" border border-dark bgCol10">Und.</th>
                                <th class=" border border-dark bgCol10">Porce.</th>
                                <th class=" border border-dark bgCol11">Und.</th>
                                <th class=" border border-dark bgCol11">Porce.</th>
                            </tr>
                        </thead>
                        <tbody id="tableInventarioDetalle2">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card border border-0">
                <div class="card-body ">
                    <div class="row ">
                        <div class="col-12">
                            <label class="form-control border border-0 fw-bold">Visualizar gráfica:</label>
                            <select id="selectGrafica" class="form-select fw-bold">
                                <option value="G1">Promedio histórico de inventario Sin descuento</option>
                                <option value="G3">Promedio histórico de inventario Con 20% descuento</option>
                                <option value="G4">Promedio histórico de inventario Con 30% descuento</option>
                                <option value="G5">Promedio histórico de inventario Con 40% descuento</option>
                                <option value="G6">Promedio histórico de inventario Con 50% descuento</option>
                                <option value="G7">Promedio histórico de inventario Con 60% descuento</option>
                                <option value="G8">Promedio histórico de inventario Con 70% descuento</option>
                                <option value="G9">Promedio histórico de inventario Con &gt;70% descuento</option>
                                <option value="G10">Promedio histórico de inventario Segundas Nivel 1</option>
                                <option value="G11">Promedio histórico de inventario Segundas Nivel 2</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <div class="mt-4">
                                <figure class="highcharts-figure">
                                    <div id="container2" class="highcharts-dark text-white Math.rounded"></div>
                                </figure>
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
    <?php 
    include '../../assets/js/PRG/ZPT/ZLO0009P.php';
    ?>
</body>

</html>