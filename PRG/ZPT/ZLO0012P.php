<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
</head>

<body>
    <?php
    include '../../layout.php';
    include '../../assets/php/ZPT/ZLO0012P/header.php';
    $valAgrup = isset($_SESSION['agrup']) ? "true" : "false";
    $agrup = isset($_SESSION['agrup']) ? $_SESSION['agrup'] : '1';
    $ckProductos1 = isset($_SESSION['productosCk1']) ? $_SESSION['productosCk1'] : "0";
    $filtro = isset($_SESSION['filtro']) ? $_SESSION['filtro'] : '1';
    ?>
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0 ms-2">
                <li class="breadcrumb-item">
                    <span>Producto Terminado / Clasificación de producto</span>
                </li>
                <li class="breadcrumb-item active"><span>ZLO0012P</span></li>
            </ol>
        </nav>
    </div>
    </header>
    <div id="body-div" class="body flex-grow-1">
        <div class="card mb-5">
            <div class="card-header">
                <h1 class="fs-4 mb-1 mt-2 text-center">Análisis de movimiento de estilos <br> <b>(UNIDADES)</b> </h1>
            </div>
            <div class="card-body">
                <div class="position-relative">
                    <form id="formFiltros" action="../../assets/php/ZPT/ZLO0012P/filtrosLogica.php" method="POST">
                        <div class="row mb-2">
                            <div class="col-sm-12 col-md-3 mt-2">
                                <label>Visualizar por:</label>
                                <select class="form-select  mt-1" id="cbbAgrupacion" name="cbbAgrupacion">

                                </select>
                            </div>
                            <div class="col-sm-12 col-md-3 mt-2">
                                <label for="marcaFiltro">Filtrar por marca:</label>
                                <input type="text" class="form-control  mt-1" id="marcaFiltro">
                            </div>
                            <div class="col-sm-12 col-md-6 mt-2">
                                <label>Filtrar por:</label>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" value="1" type="radio" name="radioFiltro"
                                                id="check1" checked>
                                            <label class="form-check-label fs-6" for="check1">
                                                Inventario General
                                            </label>
                                        </div>

                                    </div>
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" value="3" type="radio" name="radioFiltro"
                                                id="check3">
                                            <label class="form-check-label fs-6" for="check3">
                                                Inventario Descontinuado
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" value="2" type="radio" name="radioFiltro"
                                                id="check2">
                                            <label class="form-check-label fs-6" for="check2">
                                                Inventario en Linea
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" value="4" type="radio" name="radioFiltro"
                                                id="check4">
                                            <label class="form-check-label fs-6" for="check4">
                                                Inventario Obsoleto
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                            </div>
                    </form>
                </div>
                <hr>
                <div id="loaderTable" class="d-none">
                        <button class="btn btn-success position-absolute top-50 start-50 translate-middle p-4"
                            style="z-index: 9999;" type="button" disabled>
                            <i class="fa-solid fa-file-excel fa-flip text-white" style="font-size:70px;"></i>
                        </button>
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-secondary bg-opacity-50 rounded"
                            style="z-index: 9998;"></div>
                    </div>
                    <div>
                        <p class="ms-2 fw-bold mb-3">**Presione doble clic para ver detalles por estilo color y
                            talla**</p>
                <div class="table-container mt-3 position-relative" style="width:100%;">
                  
                        <table id="myTableSeguimiento" class="table stripe table-hover " style="width:100%">
                            <thead>
                                <tr class="sticky-top bg-white" style="font-size: 14px;">
                                    <th class="responsive-font-example text-center text-black">Estilo</th>
                                    <th class="responsive-font-example text-center">N.</th>
                                    <th class="responsive-font-example text-center text-black">Und. Vtas.<br>Totales
                                    </th>
                                    <th class="responsive-font-example text-center text-black">Und. Vtas.<br>Mes Proceso
                                    </th>
                                    <th class="responsive-font-example text-center text-black">Und. Vtas.<br>Ult. 12
                                        Meses</th>
                                    <th class="responsive-font-example text-center text-black">Prom.<br>Mensual</th>
                                    <th class="responsive-font-example text-center text-black">Existencia<br>Actual</th>
                                    <th class="responsive-font-example text-center text-black">Rot. Inv</th>
                                    <th class="responsive-font-example text-center text-black">Meses<br>Inventario</th>
                                    <th class="responsive-font-example text-center text-black">%<br>Descuento</th>
                                    <th class="responsive-font-example text-center text-black">Fecha Ingreso</th>
                                    <th class="responsive-font-example text-center text-black">Fecha<br>Ult/Compra</th>
                                    <th class="responsive-font-example text-center text-black">Fecha<br>Ult/Venta</th>
                                    <th class="responsive-font-example text-center text-black">Días<br>antigüedad </th>
                                    <th class="responsive-font-example text-center text-black">Días Ant.<br>Ult/Compra
                                    </th>
                                    <th class="responsive-font-example text-center text-black">Días Ant.<br>Ult/Venta
                                    </th>
                                    <th class="responsive-font-example text-center text-black">Tipo<br>Inventario</th>
                                    <th class="responsive-font-example text-center text-black">Marca</th>
                                    <th class="responsive-font-example text-center text-black">Genero</th>

                                </tr>
                            </thead>
                            <tbody id="myTableSeguimientoBody" style="font-size: 13px;">

                            </tbody>
                        </table>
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
    <?php include '../../assets/js/PRG/ZPT/ZLO0012P.php'; ?>
    <div class="modal fade" id="detallesModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header d-flex justify-content-end">
                    <div class="">
                        <button type="button" class="btn btn-dark text-white fw-bold"
                            onclick="$('#detallesModal').modal('hide')">Regresar</button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="card">
                        <div class="card-header">

                        </div>
                        <div class="card-body">
                            <h5 class="text-center breakMargin">Estilo, color y talla</h5>
                            <div class="overflow-auto mt-3  rounded" style="width:100%; height:600px;">
                                <div id="tableAppend">
                                    <table id="myTableDetalles" class="table stripe" style="width:100%;">
                                        <thead>
                                            <tr class="sticky-top bg-white" style="font-size: 14px;">
                                                <th class="text-black text-center">ESTILO</th>
                                                <th class="text-black text-center">COLOR</th>
                                                <th class="text-black text-center">TALLA</th>
                                                <th class="text-black text-center">UNIDADES VTAS<br>TOTALES</th>
                                                <th class="text-black text-center">UNIDADES VTAS <br>MES PROCESO</th>
                                                <th class="text-black text-center">UNIDADES VTAS <br>ULT 12 MESES</th>
                                                <th class="text-black text-center">PROMEDIO<br>MENSUAL</th>
                                                <th class="text-black text-center">EXISTENCIA<br>ACTUAL</th>
                                                <th class="text-black text-center">ROT. INV.</th>
                                                <th class="text-black text-center">MESES<br>INVENTARIO</th>
                                                <th class="text-black text-center">%<br>DESCUENTO</th>
                                                <th class="text-black text-center">FECHA INGRESO</th>
                                                <th class="text-black text-center">FECHA<br>ULT/COMPRA</th>
                                                <th class="text-black text-center">FECHA<br>ULT/VENTA</th>
                                                <th class="text-black text-center">DIAS<br>ANTIGUEDAD</th>
                                                <th class="text-black text-center">DIAS ANT.<br>ULT/COMPRA</th>
                                                <th class="text-black text-center">DIAS ANT.<br>ULT/VENTA</th>
                                                <th class="text-black text-center">TIPO<br>INVENTARIO</th>
                                                <th class="text-black text-center">MARCA</th>
                                                <th class="text-black text-center">GENERO</th>
                                                <th class=" d-none text-black text-center">ISTOT</th>
                                            </tr>
                                        </thead>
                                        <tbody id="myTableDetallesBody" style="font-size: 13px;">

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="cantidadesModal" tabindex="-1" aria-labelledby="cantidadesModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-12">
                            <h1 class="modal-title fs-6 fw-bold " id="cantidadesModalLabel">Detalle de
                                cantidades en existencia</h1>
                        </div>
                        <div class="col-12">
                            <div class="row">
                                <div class="col-12 py-2">
                                    <th class="text-start fw-bold">Estilo: </th>
                                    <th class="text-start  fw-bold"><span id="spnEstilo"></span></th>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-12 fw-bold py-3 table-responsive">
                        <div>
                            <label for="cbbFilter1">Filtrar por:</label>
                            <select class="form-select my-2" id="cbbFilter1">
                                <option value="1">Tiendas con inventario</option>
                                <option value="2">Tiendas sin inventario</option>
                            </select>
                        </div>
                        <table class="table table-hover border fs-6" id="tableCantidades" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>Punto de venta</th>
                                    <th>Existencia</th>
                                </tr>
                            </thead>
                            <tbody id="tableCantidadesBody">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
