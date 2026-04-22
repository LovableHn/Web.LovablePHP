<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
</head>

<body>
    <?php
    include '../../layout.php';
    include '../../assets/php/ZPT/ZLO0014P/header.php';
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
                <li class="breadcrumb-item active"><span>ZLO0014P</span></li>
            </ol>
        </nav>
    </div>
    </header>
    <div id="body-div" class="body flex-grow-1">
        <div class="card mb-5">
            <div class="card-header">
                <h1 class="fs-4 mb-1 mt-2 text-center">Análisis de rotación de inventario</h1>
            </div>
            <div class="card-body">
                <div class="position-relative">
                    <form id="formFiltros" action="../../assets/php/ZPT/ZLO0014P/filtrosLogica.php" method="POST">
                        <div class="row mb-2">
                            <div class="col-sm-12 col-md-12 mt-2">
                                <label>Visualizar por:</label>
                                <select class="form-select  mt-1" id="cbbAgrupacion" name="cbbAgrupacion">

                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <hr>
                <div class="table-container mt-3 position-relative" style="width:100%;">
                    <div id="loaderTable" class="d-none">
                        <button class="btn btn-success position-absolute top-50 start-50 translate-middle p-4"
                            style="z-index: 9999;" type="button" disabled>
                            <i class="fa-solid fa-file-excel fa-flip text-white" style="font-size:70px;"></i>
                        </button>
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-secondary bg-opacity-50 rounded"
                            style="z-index: 9998;"></div>
                    </div>
                    <div>
                        <table id="myTableSeguimiento" class="table stripe table-hover " style="width:100%">
                            <thead>
                                <tr class="sticky-top bg-white" style="font-size: 14px;">
                                    <th class="responsive-font-example text-start text-black">Marca</th>
                                    <th class="responsive-font-example text-end text-black">Estilo</th>
                                    <th class="responsive-font-example text-end text-black">Color</th>
                                    <th class="responsive-font-example text-end text-black">Talla</th>
                                    <th class="responsive-font-example text-end text-black">Tipo Invent.</th>
                                    <th class="responsive-font-example text-end text-black">Unidades Vtas 12 Meses</th>
                                    <th class="responsive-font-example text-end text-black">Promedio Mensual 12 Meses
                                    </th>
                                    <th class="responsive-font-example text-end text-black"># Meses 12 Meses</th>
                                    <th class="responsive-font-example text-end text-black">Existencia Actual</th>
                                    <th class="responsive-font-example text-end text-black">Rotación Inventario</th>
                                    <th class="responsive-font-example text-end text-black">Meses Inventario 12 Meses
                                    </th>
                                    <th class="responsive-font-example text-end text-black">% Descuento</th>
                                    <th class="responsive-font-example text-end text-black">Fecha Ingreso</th>
                                    <th class="responsive-font-example text-end text-black">Fecha Ult. Ing. Bod</th>
                                    <th class="responsive-font-example text-end text-black">Fecha Ult. Compra</th>
                                    <th class="responsive-font-example text-end text-black">Fecha Ult. Venta</th>
                                    <th class="responsive-font-example text-end text-black">Días Antiguedad</th>
                                    <th class="responsive-font-example text-end text-black">Días Ant. Ult. Compra</th>
                                    <th class="responsive-font-example text-start text-black">Marca</th>
                                    <th class="responsive-font-example text-start text-black">Genero</th>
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
    <?php include '../../assets/js/PRG/ZPT/ZLO0014P.php'; ?>
</body>

</html>
