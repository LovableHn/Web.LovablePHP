<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
</head>

<body>
    <?php
    include '../../layout.php';
    include '../../assets/php/MRP/ZLO0047P/header.php';
    ?>
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0 ms-2">
                <li class="breadcrumb-item">
                    <span>Consultas / Trazabilidad de ordenes</span>
                </li>
                <li class="breadcrumb-item active"><span>ZLO0047P</span></li>
            </ol>
        </nav>
    </div>
    </header>
    <div id="body-div" class="flex-grow-1 ps-3 pe-3">
        <div id="loaderExcel" class="d-none">
            <button class="btn btn-success position-absolute top-0 start-50 translate-top p-4"
                style="z-index: 9999; margin-top: 350px;" type="button" disabled>
                <i class="fa-solid fa-file-excel fa-flip text-white" style="font-size:70px;"></i>
            </button>
            <div class="position-absolute top-0 start-0 w-100  bg-secondary bg-opacity-50 rounded"
                style="z-index: 9998; height:2500px !important; width:7800px !important;"></div>
        </div>
        <div id="loaderScreen">
            <div class="position-absolute top-50 start-50">
                <i class="fa-solid fa-gear fa-spin text-white" style="font-size:200px;"></i>
            </div>
        </div>
        <div class="card shadow-sm border-0">
            <div class="card-body p-3">
                <div class="mx-h table-responsive px-3">
            <div class="d-flex justify-content-between">

                <div class="mt-3">
                    <h6><b>**Clic sobre el signo mas (+) para ver el detalle**</b></h6>
                    <h6><b>**Doble clic sobre alguna fila para ver la recepción de documentos**</b></h6>
                </div>
                <div>
                    <button data-bs-toggle="modal" data-bs-target="#filterModal"
                        class="btn btn-secondary text-white fw-bold mt-2" style="width: 150px;">
                        <i class="fa-solid fa-sliders"></i>
                        Filtro</button>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 24px;">
                <button class="btn btn-success text-light fs-6 my-2" id="btnExport">
                    <i class="fa-solid fa-file-excel"></i> <b>Enviar a Excel</b>
                </button>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <label for="ckShowDoc" class="form-label m-0" style="white-space: nowrap;">Incluir
                        Documentos?</label>
                    <div class="form-check form-switch fs-4 m-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="ckShowDoc">
                    </div>
                </div>
                <div class="btn-group" role="group" id="btnGroupPais" aria-label="Filtro por país">
                    <input type="radio" class="btn-check" name="radioPais" id="radioPaisTodos" value="0"
                        autocomplete="off" checked>
                    <label class="btn btn-outline-secondary" for="radioPaisTodos">Todos</label>
                    <input type="radio" class="btn-check" name="radioPais" id="radioPaisExtranjeros" value="E"
                        autocomplete="off">
                    <label class="btn btn-outline-secondary" for="radioPaisExtranjeros">Extranjeros</label>
                    <input type="radio" class="btn-check" name="radioPais" id="radioPaisLocales" value="1"
                        autocomplete="off">
                    <label class="btn btn-outline-secondary" for="radioPaisLocales">Locales</label>
                </div>
            </div>
            <table class="table stripe table-hover" id="table">
                <thead class="sticky-top bg-white">
                    <tr>
                        <th></th>
                        <th>Orden</th>
                        <th>Incoterm</th>
                        <th>Proveedor</th>
                        <th>Terminos y condiciones</th>
                        <th>País</th>
                        <th>Fecha</th>
                        <th>Valor</th>
                        <th>Estilo Lovable</th>
                        <th>Condiciones de pago</th>
                        <th>Días pend. entrega</th>
                        <th>LeadTime</th>
                        <th>Lead time Real</th>
                        <th>% Recibido</th>
                        <th>Pagos Realizados</th>
                        <th>% Pagado</th>
                        <th>Días demora</th>
                        <th>Estado</th>
                        <th>Valor Pagado</th>
                        <th>Valor Pendiente</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
                </div>
            </div>
        </div>
    </div>

    </div>
    <div class="footer bg-blck flex-grow-1 d-flex justify-content-center mt-2">
        <p class="bggray responsive-font-example"><i>Lovable de Honduras S.A. de C.V</i></p>
    </div>
    </div>
    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="filterModalLabel">Filtro</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body " style="overflow-y: auto; max-height: 700px;">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <div class="row align-middle">
                                <div class="col-12 col-lg-3">
                                    <label class="py-1">Aplicación</label>
                                </div>
                                <div class="col-12 col-lg-9">
                                    <select class="form-select" id="cbbApl">
                                        <option value="T">Todos</option>
                                        <option value="MRP" selected>MRP</option>
                                        <option value="INC">INC</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="row align-middle">
                                <div class="col-12 col-lg-3">
                                    <label class="py-1">Año</label>
                                </div>
                                <div class="col-12 col-lg-9">
                                    <select id="cbbAno" class="form-select">
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="row align-middle">
                                <div class="col-12 col-lg-3">
                                    <label class="py-1" for="ckLeadti">Proveedor</label>
                                </div>
                                <div class="col-11 col-lg-8">
                                    <span class="" onclick="showProveedores()">
                                        <input type="text" class="text-muted form-select" id="cbbProv"
                                            placeholder="Selecciona un proveedor" readonly=""></span>
                                    <input class="d-none" id="provId">
                                </div>
                                <div class="col-1 p-0">
                                    <button type="button" class="btn btn-light" onclick="vaciarInput()">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="row align-middle">
                                <div class="col-12 col-lg-3">
                                    <label class="py-1" for="ckLeadti">Leadtime negativo</label>
                                </div>
                                <div class="col-12 col-lg-9">
                                    <div class="form-check form-switch fs-4">
                                        <input class="form-check-input" type="checkbox" role="switch" id="ckLeadti">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="row align-middle">
                                <div class="col-12 col-lg-3">
                                    <label class="py-1">Días Credito >=</label>
                                </div>
                                <div class="col-12 col-lg-9">
                                    <input id="txtDiCre" type="number" class="form-control"
                                        placeholder="Escribe los días de credito">
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="row align-middle">
                                <div class="col-12 col-lg-3">
                                    <label class="py-1">Estado</label>
                                </div>
                                <div class="col-12 col-lg-9">
                                    <select class="form-select" id="cbbEstado">
                                        <option value="T">Todos</option>
                                        <option value="A">Activas</option>
                                        <option value="E">Anuladas</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="row align-middle">
                                <div class="col-12 col-lg-3">
                                    <label class="py-1">País</label>
                                </div>
                                <div class="col-12 col-lg-9">
                                    <select class="form-select" id="cbbPais">
                                        <option value="0">Todos</option>
                                        <option value="E">Extranjero</option>
                                        <option value="1">Local</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="row align-middle">
                                <div class="col-12 col-lg-3">
                                    <label class="py-1">Incoterm</label>
                                </div>
                                <div class="col-12 col-lg-9">
                                    <select class="form-select" id="cbbIncoterm">
                                        <option value="T">Todos</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="row align-middle">
                                <div class="col-12 col-lg-3">
                                    <label class="py-1">Condicion de pago</label>
                                </div>
                                <div class="col-12 col-lg-9">
                                    <select class="form-select" id="cbbCondPago">
                                        <option value="0">Todos</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <div class="row align-middle">
                                <div class="col-12 col-lg-3">
                                    <label class="py-1">Fecha Documentos</label>
                                </div>
                                <div class="col-12 col-lg-9">
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" role="switch" id="ckFechaDoc">
                                        <label class="form-check-label" for="ckFechaDoc">
                                            Filtrar por fecha
                                        </label>
                                    </div>
                                    <input type="text" id="txtFechaDoc" class="form-control"
                                        placeholder="Seleccionar rango de fechas" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 py-2">
                            <hr>
                        </div>
                        <div class="col-12 col-lg-6 mb-2">
                            <div class="row">
                                <div class="col-12 d-flex gap-3 mb-4">
                                    <label class="py-1">Buscar Factura</label>
                                    <input type="text" class="form-control" placeholder="Escribe una factura"
                                        id="txtFactura">
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck1">
                                            Ordenes No Digitalizadas
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck1">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck2">
                                            Ordenes Pendientes Grabar Factura
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck2">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck3">
                                            Ordenes Factura Grabadas sin Digitalizar
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck3">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck4">
                                            Ordenes Facturas Grabadas sin Aprobar
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck4">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck5">
                                            Ordenes Facturas sin Aprobacion Finanzas
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck5">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck6">
                                            Ordenes Facturas sin Coordinacion
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck6">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck14">
                                            Ordenes con pagos completos
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck14">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6 mb-2">
                            <div class="row">
                                <div class="col-12 d-flex gap-3 mb-4">
                                    <label class="py-1">Ordenes con Nacionalización</label>
                                    <select class="form-select" id="cbbNacio">
                                        <option value="T">Todos</option>
                                        <option value="1">Solo estimadas</option>
                                        <option value="2">Real</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck7">
                                            Ordenes Proveedor sin Dias LeadTime
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck7">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck8">
                                            Ordenes con Pagos Pendientes
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck8">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck9">
                                            Ordenes con Pagos Vencidos
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck9">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck10">
                                            Ordenes Digitalizadas
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck10">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck11">
                                            Ordenes con Factura Digitalizada
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck11">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck12">
                                            Ordenes Pendientes de Venir (abiertas)
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck12">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <label class="form-check-label mt-1" for="ck13">
                                            Ordenes sin saldo pendiente (cerrada)
                                        </label>
                                        <input class="form-check-input" type="checkbox" value="" id="ck13">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal" aria-label="Close"
                        id="btnAplicar">Aplicar</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalProveedores" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>

                    <button type="button" class="btn-close" onclick="$('#modalProveedores').modal('hide')"></button>
                </div>
                <div class="modal-body">
                    <div class="table-container mt-3" style="width:100%;">
                        <table id="tbProveedores" class="table stripe table-hover " style="width:100%">
                            <thead>
                                <tr>
                                    <th colspan="10%" class="text-black text-start">Tipo</th>
                                    <th colspan="10%" class="text-black text-start">Proveedor</th>
                                    <th colspan="10%" class="text-black text-start">Descripción</th>
                                </tr>
                            </thead>
                            <tbody id="tbProveedoresBody">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalRecepcion" tabindex="-1" aria-hidden="true" aria-labelledby="exampleModalLabel">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="model-title fs-5">Recepcion de Documentos</h1>
                    <button type="button" class="btn-close" onclick="$('#modalRecepcion').modal('hide')"></button>
                </div>
                <div class="modal-body" style="overflow-y: auto;">
                    <div class="table-container mt-3" style="width:100%">
                        <table id="tbRecepcion" class="table stripe table-hover" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Numero de Recepcion</th>
                                    <th>Tipo de Transaccion</th>
                                    <th>Numero de Material</th>
                                    <th>Ancho</th>
                                    <th>Color</th>
                                    <th>Unidad Medida</th>
                                    <th>Cantidad</th>
                                    <th>Costo Unit</th>
                                    <th>Proveedor</th>
                                    <th>Usuario</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>
    <!-- Modal Estilos -->
    <div class="modal fade" id="modalEstilos" tabindex="-1" aria-labelledby="modalEstilosLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalEstilosLabel">Estilos de la Orden</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-2">Orden: <strong id="modalEstilosOrden"></strong></p>
                    <ul id="modalEstilosList" class="list-group">
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>
        const cbbAno = document.getElementById('cbbAno');
        const cbbApl = document.getElementById('cbbApl');
        const cbbProv = document.getElementById('provId');
        const ckLeadti = document.getElementById('ckLeadti');
        const txtDiCre = document.getElementById('txtDiCre');
        const cbbEstado = document.getElementById('cbbEstado');
        const cbbPais = document.getElementById('cbbPais');
        const cbbIncoterm = document.getElementById('cbbIncoterm');
        const cbbCondPago = document.getElementById('cbbCondPago');
        const txtFactura = document.getElementById('txtFactura');
        const ck1 = document.getElementById('ck1');
        const ck2 = document.getElementById('ck2');
        const ck3 = document.getElementById('ck3');
        const ck4 = document.getElementById('ck4');
        const ck5 = document.getElementById('ck5');
        const ck6 = document.getElementById('ck6');
        const ck7 = document.getElementById('ck7');
        const ck8 = document.getElementById('ck8');
        const ck9 = document.getElementById('ck9');
        const ck10 = document.getElementById('ck10');
        const ck11 = document.getElementById('ck11');
        const ck12 = document.getElementById('ck12');
        const ck13 = document.getElementById('ck13');
        const ck14 = document.getElementById('ck14');
        const ckShowDoc = document.getElementById('ckShowDoc');
        const cbbNacio = document.getElementById('cbbNacio');
        const ckFechaDoc = document.getElementById('ckFechaDoc');

        // Sincronizar btn-group de país con cbbPais y recargar tabla
        document.querySelectorAll('input[name="radioPais"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                cbbPais.value = this.value;
                retryRequest = false;
                cont = 0;
                table.ajax.reload();
            });
        });
        // Sincronizar cbbPais con btn-group si se cambia el select manualmente
        cbbPais.addEventListener('change', function () {
            var val = this.value;
            var match = document.querySelector('input[name="radioPais"][value="' + val + '"]');
            if (match) match.checked = true;
        });
        const currentYear = new Date().getFullYear();
        let cont = 0;
        let retryRequest = false;
        let dStart = 0;

        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))

        const basePortalUrl =
            window.location.protocol === "https:"
                ? "https://portal.lovable.com.hn"
                : "http://172.16.15.20";
        document.getElementById('btnExport').addEventListener('click', () => {
            document.getElementById('loaderExcel').classList.remove('d-none');
            fetch('/API.LovablePHP/ZLO0047P/ExportExcel', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    "draw": 2,
                    "start": 0,
                    "length": 10000,
                    "columns": [],
                    "year": cbbAno.value,
                    "apl": cbbApl.value,
                    "prov": cbbProv.value,
                    "leadti": ckLeadti.checked ? 1 : 0,
                    "dicre": txtDiCre.value,
                    "estado": cbbEstado.value,
                    "pais": cbbPais.value,
                    "incoterm": cbbIncoterm.value,
                    "condicion": cbbCondPago.value,
                    "factura": txtFactura.value,
                    "fechadoc": ckFechaDoc.checked ? document.getElementById('txtFechaDoc').value : '',
                    "ck1": ck1.checked ? 1 : 0,
                    "ck2": ck2.checked ? 1 : 0,
                    "ck3": ck3.checked ? 1 : 0,
                    "ck4": ck4.checked ? 1 : 0,
                    "ck5": ck5.checked ? 1 : 0,
                    "ck6": ck6.checked ? 1 : 0,
                    "ck7": ck7.checked ? 1 : 0,
                    "ck8": ck8.checked ? 1 : 0,
                    "ck9": ck9.checked ? 1 : 0,
                    "ck10": ck10.checked ? 1 : 0,
                    "ck11": ck11.checked ? 1 : 0,
                    "ck12": ck12.checked ? 1 : 0,
                    "ck13": ck13.checked ? 1 : 0,
                    "ck14": ck14.checked ? 1 : 0,
                    "incDoc": ckShowDoc.checked ? 1 : 0,
                    "nacio": cbbNacio.value
                })
            })
                .then(response => response.blob())
                .then(blob => {
                    var tempUrl = window.URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = tempUrl;
                    a.download =
                        'TrazabilidadOrdenes.xlsx';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(tempUrl);
                    a.remove();
                    document.getElementById('loaderExcel').classList.add('d-none');
                })
                .catch(error => {
                    console.error('Hubo un problema con la petición Fetch:', error);
                });
        })
        cbbAno.innerHTML = '<option value="0" selected>Todos los años</option>';
        for (var year = currentYear; year >= currentYear - 4; year--) {
            var option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            cbbAno.appendChild(option);
        }
        cbbAno.value = currentYear;
        document.getElementById('btnAplicar').addEventListener('click', function () {
            retryRequest = false;
            cont = 0;
            table.ajax.reload();
        });
        async function format(d) {
            try {
                let buttonDoc = '';
                const resDoc = await fetch('/API.LovablePHP/ZLO0047P/FindDoc', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ order: d.ORDCOM }),
                });

                if (!resDoc.ok) throw new Error(`Error en FindDoc: ${resDoc.statusText}`);

                const dataDoc = await resDoc.json();

                if (dataDoc.code === 200 && dataDoc.data.length > 0) {
                    const doc = dataDoc.data[0];
                    if (doc.EXTDOC === 'pdf') {
                        buttonDoc = `<a href="${doc.URLDOC}" target="_blank" class="btn btn-warning text-white fw-bold">Ver documento</a>`;
                    } else {
                        buttonDoc = `<a href="${doc.URLDOC}" download class="btn btn-info text-white fw-bold">Descargar documento</a>`;
                    }

                }
                const dig = (d.FECDIG != '' && d.FECDIG != 0) ? ` <td class="text-center">${formatFecha(d.FECDIG)}</td>
                                    <td class="text-center">${diferenciaDias(d.FECORD, d.FECDIG)}</td>`
                    : `<td colspan="2" class="text-center">No hay digitalización</td>`;
                const fac = (d.FECAPRFAC != '' && d.FECAPRFAC != 0) ? ` <td class="text-center">${formatFecha(d.FECAPRFAC)}</td>
                                    <td class="text-center">${diferenciaDias(d.FECORD, d.FECAPRFAC)}</td>`
                    : `<td colspan="2" class="text-center">No hay aprobación de factura</td>`;
                const fin = (d.FECAPRFIN != '' && d.FECAPRFIN != 0) != '' ? ` <td class="text-center">${formatFecha(d.FECAPRFIN)}</td>
                                    <td class="text-center">${diferenciaDias(d.FECORD, d.FECAPRFIN)}</td>`
                    : `<td colspan="2" class="text-center">No hay aprobación de finanzas</td>`;

                const encabezados = `<div class="col-4">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center"><h5 class="text-center">Digitalización de orden</h5></th>
                                        <th class="text-center">
                                            ${buttonDoc}
                                        </th>
                                    </tr>
                                    <tr class="bg-white">
                                        <th class="text-center">Fecha</th>
                                        <th class="text-center">Días</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                    <tr>${dig}</tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-4">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th colspan="2"><h5 class="text-center">Aprobación Factura</h5></th>
                                    </tr>
                                    <tr  class="bg-white">
                                        <th class="text-center">Fecha</th>
                                        <th class="text-center">Días</th>
                                    </tr>
                                </thead>
                                <tbody  class="bg-white">
                                    <tr>${fac}</tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-4">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th colspan="2"><h5 class="text-center">Aprobación Finanzas</h5></th>
                                    </tr>
                                    <tr class="bg-white">
                                        <th class="text-center">Fecha</th>
                                        <th class="text-center">Días</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                    <tr>${fin}</tr>
                                </tbody>
                            </table>
                        </div>`;
                const response = await fetch('/API.LovablePHP/ZLO0047P/ListNac', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ "ord": d.ORDCOM })
                });

                const data = await response.json();

                // Fetch para Materia Prima
                const resMateriaPrima = await fetch('/API.LovablePHP/ZLO0047P/MateriaPrima', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ order: d.ORDCOM }),
                });

                let tableMateriaPrima = '';
                if (resMateriaPrima.ok) {
                    const dataMateriaPrima = await resMateriaPrima.json();
                    if (dataMateriaPrima.data && dataMateriaPrima.data.length > 0) {
                        tableMateriaPrima = `<table class="table table-bordered bg-white">
                            <thead>
                                <tr>
                                    <th class="text-center">Materia Prima</th>
                                    <th class="text-center">Color</th>
                                    <th class="text-center">Ancho</th>
                                    <th class="text-center">Ancho 1</th>
                                    <th class="text-center">Ancho 2</th>
                                    <th class="text-center">Unidad Medida</th>
                                    <th class="text-center">Precio Factura</th>
                                    <th class="text-center">Cantidad Pedida</th>
                                    <th class="text-center">Cantidad Recibida</th>
                                </tr>
                            </thead>
                            <tbody>`;
                        dataMateriaPrima.data.forEach((row) => {
                            const ancho = row.ANCHO || '';
                            const ancho1 = row.ANCHO_1 || '';
                            const ancho2 = row.ANCHO_2 || '';
                            tableMateriaPrima += `<tr>
                                <td class="text-center">${row.MATERIA_PRIMA || ''}</td>
                                <td class="text-center">${row.COLOR || ''}</td>
                                <td class="text-center">${ancho}</td>
                                <td class="text-center">${ancho1}</td>
                                <td class="text-center">${ancho2}</td>
                                <td class="text-center">${row.UNIDAD_MEDIDA || ''}</td>
                                <td class="text-center">${row.PRECIO_FACTURA || '0'}</td>
                                <td class="text-center">${row.CANTDIDAD_PEDIDA || '0'}</td>
                                <td class="text-center">${row.CANTIDAD_RECIBIDA || '0'}</td>
                            </tr>`;
                        });
                        tableMateriaPrima += `</tbody></table>`;
                    }
                }

                if (data.code == 200) {

                    let tableNacionalizacion = '';
                    data.data.forEach((row) => {
                        const dataRes = row;
                        const difDiasSal = diferenciaDias(dataRes.FECORI, dataRes.FECOR1);
                        const difDiasLle = diferenciaDias(dataRes.FECLLE, dataRes.FECLL1);
                        const difDiasLov = diferenciaDias(dataRes.FECARR, dataRes.FECAR1);
                        const difDiasCoo = parseInt(dataRes.DIACOR) - parseInt(dataRes.DIACO1);
                        const difDiasTran = parseInt(dataRes.DIATRA) - parseInt(dataRes.DIATR1);
                        const difDiasPuer = parseInt(dataRes.DIAPUE) - parseInt(dataRes.DIAPU1);
                        const difDiasImp = parseInt(dataRes.LEADTI) - parseInt(dataRes.LEADT1);
                        tableNacionalizacion += `<table class="table border bg-white">
                                    <thead>
                                        <tr style="border: 0px solid transparent !important;">
                                            <th style="width:16%; padding: 0px;"></th>
                                            <th style="width:28%; padding: 0px;"></th>
                                            <th style="width:28%; padding: 0px;"></th>
                                            <th style="width:28%; padding: 0px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td colspan="1" class="text-start fw-bold">Factura:</td><td colspan="3"><div><span class="me-4">${dataRes.FACTUR}</span><span class="text-darkblue text-uppercase">${dataRes.TIPFAC == 2 ? 'Factura final' : 'Proforma'}</span></div></td></tr>
                                        <tr><td colspan="1" class="text-start fw-bold">Tipo Embarque:</td><td colspan="3" class="text-start">${dataRes.TIPEMB} ${dataRes.EMBDESC}</td></tr>
                                        <tr><td colspan="1" class="text-start fw-bold">Via Embarque:</td><td colspan="3" class="text-start">${dataRes.VIA} ${dataRes.VIADESC}</td></tr>
                                        <tr><td colspan="1" class="text-start fw-bold">Naviera:</td><td colspan="3" class="text-start">${dataRes.NAVIER} ${dataRes.NAVIERDESC}</td></tr>
                                    <tr>
                                                 <td colspan="1"></td>
                                                 <td colspan="1" class="text-center fw-bold text-uppercase" style="border-right: 1px solid black;" >e s t i m a d o</td>
                                                 <td colspan="1" class="text-center fw-bold text-uppercase" style="border-right: 1px solid black;"> r e a l</td>
                                                 <td colspan="1" class="text-center fw-bold text-uppercase"> d i f e r e n c i a</td>
                                         </tr>
                                         <tr>
                                                 <td colspan="1" class="text-start fw-bold py-3 align-middle" >Fecha Salida Origen:</td>
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${formatFecha(dataRes.FECORI)}</td>  
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${formatFecha(dataRes.FECOR1)}</td>             
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle">${difDiasSal == 0 ? "" : difDiasSal}</span></td>   
                                         </tr>
                                         <tr>
                                                 <td colspan="1" class="text-start fw-bold py-3 align-middle">Fecha Llegada Puerto:</td>
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${formatFecha(dataRes.FECLLE)}</td>  
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${formatFecha(dataRes.FECLL1)}</td>    
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle">${difDiasLle == 0 ? "" : difDiasLle}</td>             
                                         </tr>
                                         <tr>
                                                 <td colspan="1" class="text-start fw-bold py-3 align-middle">Fecha Llegada Lovable:</td>
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${formatFecha(dataRes.FECARR)}</td>  
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${formatFecha(dataRes.FECAR1)}</td>  
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle">${difDiasLov == 0 ? "" : difDiasLov}</td>                  
                                         </tr>
                                         <tr>
                                                 <td colspan="1" class="text-start fw-bold py-3 align-middle">Coord. y Embarque:</td>
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${dataRes.DIACOR}</td>  
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${dataRes.DIACO1 == 0 ? "" : dataRes.DIACO1}</td>  
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle"><span class="fs-6 ${difDiasCoo < 0 ? "badge bg-danger" : ""}">${difDiasCoo == 0 ? "" : difDiasCoo}</span></td>                
                                         </tr>
                                         <tr>
                                                 <td colspan="1" class="text-start fw-bold py-3 align-middle">Dias Transito:</td>
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${dataRes.DIATRA}</td>  
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${dataRes.DIATR1 == 0 ? "" : dataRes.DIATR1}</td>    
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle"><span class="fs-6 ${difDiasTran < 0 ? "badge bg-danger" : ""}">${difDiasTran == 0 ? "" : difDiasTran}</span></td>            
                                         </tr>
                                         <tr>
                                                 <td colspan="1" class="text-start fw-bold py-3 align-middle">Dias Puerto:</td>
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${dataRes.DIAPUE}</td>  
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${dataRes.DIAPU1 == 0 ? "" : dataRes.DIAPU1}</td>    
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle"><span class="fs-6 ${difDiasPuer < 0 ? "badge bg-danger" : ""}">${difDiasPuer == 0 ? "" : difDiasPuer}</span></td>           
                                         </tr>
                                         <tr>
                                                 <td colspan="1" class="text-start fw-bold py-3 align-middle">Leadtime Importacion:</td>
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${dataRes.LEADTI}</td>  
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle" style="border-right: 1px solid black;">${dataRes.LEADT1 == 0 ? "" : dataRes.LEADT1}</td>   
                                                 <td colspan="1" class="text-center fw-bold py-3 align-middle"><span class="fs-6 ${difDiasImp < 0 ? "badge bg-danger" : ""}">${difDiasImp == 0 ? "" : difDiasImp}</span></td>             
                                         </tr>
                                        </tbody>
                                </table>`
                    })
                    return `<div class="row p-3 bg-light">
                        ${encabezados}
                        <div class="col-12"><hr></div>
                        <div class="col-12">
                            <h5 class="text-center my-2">Nacionalización</h5>
                            <div class="table-responsive" id="divNac">
                                ${tableNacionalizacion}
                            </div>
                        </div>
                        ${tableMateriaPrima ? `<div class="col-12"><hr></div>
                        <div class="col-12">
                            <h5 class="text-center my-2">Materia Prima</h5>
                            <div class="table-responsive" id="divMateriaPrima">
                                ${tableMateriaPrima}
                            </div>
                        </div>` : ''}
                    </div>`;
                } else {
                    return `<div class="row p-3 bg-light">
                        ${encabezados}
                        <div class="col-12"><hr></div>
                        <div class="col-12">
                            <h5 class="text-center my-2">Nacionalización</h5>
                            <div id="divNac">
                                <h6 class="text-center bg-white py-3 border">No hay información de nacionalización</h6>
                            </div>
                        </div>
                        ${tableMateriaPrima ? `<div class="col-12"><hr></div>
                        <div class="col-12">
                            <h5 class="text-center my-2">Materia Prima</h5>
                            <div class="table-responsive" id="divMateriaPrima">
                                ${tableMateriaPrima}
                            </div>
                        </div>` : ''}
                    </div>`;
                }
            } catch (error) {
                console.error("Error en la petición:", error);
                // Intentar obtener materia prima incluso si hay error en otras peticiones
                let tableMateriaPrima = '';
                try {
                    const resMateriaPrima = await fetch('/API.LovablePHP/ZLO0047P/MateriaPrima', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ order: d.ORDCOM }),
                    });
                    if (resMateriaPrima.ok) {
                        const dataMateriaPrima = await resMateriaPrima.json();
                        if (dataMateriaPrima.data && dataMateriaPrima.data.length > 0) {
                            tableMateriaPrima = `<table class="table table-bordered bg-white">
                                <thead>
                                    <tr>
                                        <th class="text-center">Materia Prima</th>
                                        <th class="text-center">Color</th>
                                        <th class="text-center">Ancho</th>
                                        <th class="text-center">Unidad Medida</th>
                                        <th class="text-center">Precio Factura</th>
                                        <th class="text-center">Cantidad Pedida</th>
                                        <th class="text-center">Cantidad Recibida</th>
                                    </tr>
                                </thead>
                                <tbody>`;
                            dataMateriaPrima.data.forEach((row) => {
                                const ancho = row.ANCHO || '';
                                const ancho1 = row.ANCHO_1 || '';
                                const ancho2 = row.ANCHO_2 || '';
                                tableMateriaPrima += `<tr>
                                    <td class="text-center">${row.MATERIA_PRIMA || ''}</td>
                                    <td class="text-center">${row.COLOR || ''}</td>
                                    <td class="text-center">${ancho} ${ancho1} ${ancho2}</td>
                                    <td class="text-center">${row.UNIDAD_MEDIDA || ''}</td>
                                    <td class="text-center">${row.PRECIO_FACTURA || '0'}</td>
                                    <td class="text-center">${row.CANTDIDAD_PEDIDA || '0'}</td>
                                    <td class="text-center">${row.CANTIDAD_RECIBIDA || '0'}</td>
                                </tr>`;
                            });
                            tableMateriaPrima += `</tbody></table>`;
                        }
                    }
                } catch (err) {
                    console.error("Error al obtener materia prima:", err);
                }
                return `<div class="row p-3 bg-light">
                    ${encabezados}
                    <div class="col-12"><hr></div>
                    <div class="col-12">
                        <h5 class="text-center my-2">Nacionalización</h5>
                        <div id="divNac">
                            <h6 class="text-center bg-white py-3 border">Error al obtener información</h6>
                        </div>
                    </div>
                    ${tableMateriaPrima ? `<div class="col-12"><hr></div>
                    <div class="col-12">
                        <h5 class="text-center my-2">Materia Prima</h5>
                        <div class="table-responsive" id="divMateriaPrima">
                            ${tableMateriaPrima}
                        </div>
                    </div>` : ''}
                </div>`;
            }
        }

        let table = $('#table').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                loadingRecords: `<button class="btn btn-danger " type="button" disabled>
                                                <span class="spinner-border text-white" style="width: 1.5rem; height: 1.5rem;"
                                                    aria-hidden="true"></span>
                                                <span role="status" class="ms-2 text-white fs-4">Cargando...</span>
                                            </button>`
            },
            "pageLength": 1000,
            "processing": true,
            "serverSide": true,
            "deferRender": true,
            "ajax": {
                "url": "/API.LovablePHP/ZLO0047P/List",
                "type": "POST",
                "contentType": "application/json",
                "data": function (d) {
                    return JSON.stringify({
                        "draw": d.draw,
                        "start": retryRequest ? dStart : d.start,
                        "length": d.length,
                        "search": d.search.value,
                        "columns": d.columns,
                        "year": cbbAno.value,
                        "apl": cbbApl.value,
                        "prov": cbbProv.value,
                        "leadti": ckLeadti.checked ? 1 : 0,
                        "dicre": txtDiCre.value,
                        "estado": cbbEstado.value,
                        "pais": cbbPais.value,
                        "incoterm": cbbIncoterm.value,
                        "condicion": cbbCondPago.value,
                        "factura": txtFactura.value,
                        "fechadoc": ckFechaDoc.checked ? document.getElementById('txtFechaDoc').value : '',
                        "ck1": ck1.checked ? 1 : 0,
                        "ck2": ck2.checked ? 1 : 0,
                        "ck3": ck3.checked ? 1 : 0,
                        "ck4": ck4.checked ? 1 : 0,
                        "ck5": ck5.checked ? 1 : 0,
                        "ck6": ck6.checked ? 1 : 0,
                        "ck7": ck7.checked ? 1 : 0,
                        "ck8": ck8.checked ? 1 : 0,
                        "ck9": ck9.checked ? 1 : 0,
                        "ck10": ck10.checked ? 1 : 0,
                        "ck11": ck11.checked ? 1 : 0,
                        "ck12": ck12.checked ? 1 : 0,
                        "ck13": ck13.checked ? 1 : 0,
                        "ck14": ck14.checked ? 1 : 0,
                        "nacio": cbbNacio.value
                    });
                },
                "beforeSend": function () {
                    $("#loaderScreen").fadeIn("fast", function () { });
                },
                "complete": function (response) {
                    if (response.responseJSON && response.responseJSON.code == 500) {
                        if (cont < 1) {
                            cont++;
                            setTimeout(() => {
                                table.ajax.reload();
                                retryRequest = true;
                            }, 1000);
                        }
                    } else {
                        dStart = table.page.info().start;
                    }
                    if (ck12.checked || ckLeadti.checked) {
                        $("#table_info").addClass("d-none");
                        $("#table_paginate").addClass("d-none");
                    } else {
                        $("#table_info").removeClass("d-none");
                        $("#table_paginate").removeClass("d-none");
                    }
                    $("#loaderScreen").fadeOut("fast", function () { });
                },
                "error": function (xhr, status, error) {
                    console.error("Error en la petición:", error);
                }
            },
            "ordering": false,
            "dom": 'rtip',
            /*"buttons": [
                {
                    "extend": "excelHtml5",
                    "text": '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                    "className": "btn btn-success text-light fs-6 my-2",
                    "title": "Trazabilidad de ordenes",
                },
            ],*/
            "columnDefs": [
                { "width": "1%", "targets": 0, "class": "align-middle" },
                { "width": "7.4%", "targets": 1, "class": "align-middle" },
                { "width": "1%", "targets": 2, "class": "align-middle" },
                { "width": "16.6%", "targets": 3, "class": "align-middle" },
                { "width": "2%", "targets": 4, "class": "text-center align-middle" },
                { "width": "10.25%", "targets": 5, "class": "align-middle" },
                { "width": "14.6%", "targets": 6, "class": "align-middle" },
                { "width": "10.75%", "targets": 7, "class": "align-middle" },
                { "width": "5%", "targets": 8, "class": "align-middle" },
                { "width": "8%", "targets": 9, "class": "align-middle" },
                { "width": "5%", "targets": 10, "class": "text-center align-middle" },
                { "width": "5%", "targets": 11, "class": "text-center align-middle" },
                { "width": "5%", "targets": 12, "class": "text-center align-middle" },
                { "width": "5%", "targets": 13, "class": "text-center align-middle" },
                { "width": "5%", "targets": 14, "class": "text-center align-middle" },
                { "width": "1%", "targets": 15, "class": "text-center align-middle" },
                { "width": "5%", "targets": 16, "class": "text-end align-middle" },
                { "width": "5%", "targets": 17, "class": "text-end align-middle" },
                { "width": "5%", "targets": 18, "class": "text-end align-middle" },
            ],
            "autoWidth": false,
            "columns": [
                { "className": 'dt-control', "orderable": false, "data": null, "defaultContent": '' },
                { "data": "ORDCOM" },
                { "data": "EXPIMP" },
                { "data": null, "render": function (data, type, row) { return `<span class=\"text-darkblue\">${row.ARCNOM}</span>`; } },
                {
                    "data": null, "orderable": false, "render": function (data, type, row) {
                        const orden = row.ORDCOM || '';
                        return `<button type=\"button\" class=\"btn btn-outline-secondary btn-sm rounded-circle btn-condiciones\" data-orden=\"${orden}\" aria-label=\"Ver condiciones\" data-bs-toggle="tooltip" data-bs-title="Ver terminos y condiciones">\n                                <i class=\"fa-solid fa-eye\"></i>\n                            </button>`;
                    }
                },
                { "data": null, "render": function (data, type, row) { return `<span class="text-pink">${row.PAIDES}</span>`; } },
                {
                    "data": null,
                    "render": function (data, type, row) {
                        return formatFecha(row.FECORD);
                    }
                },
                { "data": null, "render": function (data, type, row) { return row.VALORD == '0' ? '' : row.ARCC15 + '.&nbsp;' + row.VALORD; } },
                {
                    "data": null, "render": function (data, type, row) {
                        if (!row.ESTILOS) return ' ';
                        try {
                            const estilosRaw = JSON.parse(row.ESTILOS);
                            if (!Array.isArray(estilosRaw) || estilosRaw.length === 0) return ' ';
                            const estilos = [...new Set(estilosRaw)]; // Eliminar duplicados
                            if (estilos.length === 1) {
                                return estilos[0];
                            } else {
                                const orden = row.ORDCOM || '';
                                return `<button type="button" class="btn btn-outline-primary btn-sm rounded-circle btn-estilos" data-orden="${orden}" data-estilos='${JSON.stringify(estilos)}' aria-label="Ver estilos" data-bs-toggle="tooltip" data-bs-title="Ver estilos (${estilos.length})">
                                <i class="fa-solid fa-list"></i>
                            </button>`;
                            }
                        } catch (e) {
                            return row.ESTILOS || ' ';
                        }
                    }
                },
                { "data": null, "render": function (data, type, row) { return row.CONDES ? row.CONDES : ' '; } },
                {
                    "data": null,
                    "render": function (data, type, row) {
                        const prom = parseFloat(row.PEDREC) / parseFloat(row.PEDTOT) * 100;
                        let hoy = new Date();
                        const fec = `${hoy.getFullYear()}${String(hoy.getMonth() + 1).padStart(2, '0')}${String(hoy.getDate()).padStart(2, '0')}`;
                        const ent = calcFecha(row.FECORD, row.LEADTI, 1);
                        const fecme = prom <= 100 ? fec : fec < ent ? fec : ent
                        const dif = diferenciaDias(row.FECORD, fecme);
                        const dias = diferenciaDias(row.FECORD, ent);
                        const pend = dias - dif;
                        if (row.ESTADO == 'A' || prom >= 100) {
                            return ' ';
                        } else {
                            if (pend < 0) {
                                return `<span class="fs-6 badge bg-danger">${pend}</span>`;
                            } else {
                                return pend == 0 ? ' ' : pend;
                            }
                        }
                    }
                },
                {
                    "data": null,
                    "render": function (data, type, row) {
                        return row.LEADTI || '';
                    }
                },
                {
                    "data": null,
                    "render": function (data, type, row) {
                        let prom = 0
                        if (row.PEDTOT != "") {
                            prom = parseFloat(row.PEDREC) / parseFloat(row.PEDTOT) * 100;
                        }
                        let hoy = new Date();
                        const fec = `${hoy.getFullYear()}${String(hoy.getMonth() + 1).padStart(2, '0')}${String(hoy.getDate()).padStart(2, '0')}`;
                        const ent = calcFecha(row.FECORD, row.LEADTI, 1);
                        const fecme = prom <= 100 ? fec : fec < ent ? fec : ent
                        if (prom >= 100) {
                            const dias = diasTranscurridos(row.FECORD, row.FECUFA);
                            return isNaN(dias) ? '' : dias;
                        } else {
                            const dias = diasTranscurridos(row.FECORD, fecme);
                            return isNaN(dias) ? '' : dias;
                        }

                    }
                },
                {
                    "data": null, "render": function (data, type, row) {
                        let prom = 0;
                        if (parseFloat(row.PEDTOT) != 0) {
                            prom = parseFloat(row.PEDREC) / parseFloat(row.PEDTOT) * 100;
                        }
                        if (isNaN(prom) || prom == 0) {
                            return ' ';
                        } else {
                            return `${prom.toFixed(0)}%`;
                        }
                    }
                },
                {
                    "data": null, "render": function (data, type, row) {
                        const prom = parseFloat(row.VALDIS) / parseFloat(row.VALORD) * 100;
                        let classes = '';
                        if (prom >= 100) {
                            classes = 'bg-success';
                        } else {
                            classes = 'bg-info';
                        }
                        if (row.TOT == 0) {
                            return ' ';
                        }
                        return `<div class="fs-10 py-1">${row.PAG} / ${row.TOT}</div>
                                <div class="progress" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar ${classes}" style="width: ${prom}%"></div>
                                </div>`;
                    }
                },
                {
                    "data": null, "render": function (data, type, row) {
                        const prom = parseFloat(row.VALDIS) / parseFloat(row.VALORD) * 100;
                        if (isNaN(prom) || prom == 0) {
                            return ' ';
                        } else {
                            return `${prom.toFixed(0)}%`;
                        }


                    }
                },
                { "data": null, "render": function (data, type, row) { return diferenciaDias(row.FECPRO, row.FECULT) } },
                {
                    "data": null,
                    "render": function (data, type, row) {
                        if (row.ESTADO == 'A') {
                            return '<span class="badge bg-danger">Anulado</span>';
                        } else {
                            return '';
                        }
                    },
                },
                { "data": null, "render": function (data, type, row) { return !row.VALDIS ? '' : row.VALDIS == '0' ? '' : row.ARCC15 + '.&nbsp;' + row.VALDIS; } },
                {
                    "data": null,
                    "render": function (data, type, row) {
                        const rest = parseFloat(row.VALORD) - parseFloat(row.VALDIS);
                        return isNaN(rest) ? '' : rest <= 0 ? ' ' : row.ARCC15 + '.&nbsp;' + rest.toFixed(2);
                    },
                }

            ],
            "rowCallback": function (row, data, index) {
                $(row).css("height", "50px");
            },
            initComplete: function () {
                $("#table thead th").each(function (index) {
                    var title = $(this).text();
                    if (index == 1) {
                        $(this).html(
                            title +
                            '<br><input type="text" style="width: 100px !important;" class="form-control mt-2 column-search" placeholder="Buscar..." />'
                        );
                    } else if (index == 3) {
                        $(this).html(
                            title +
                            '<br><input type="text" style="width: 150px !important;" class="form-control mt-2 column-search" placeholder="Buscar..." />'
                        );
                    } else if (index == 5) {
                        $(this).html(
                            title +
                            '<br><input type="text" style="width: 100px !important;" class="form-control mt-2 column-search" placeholder="Buscar..." />'
                        );
                    } else if (index == 6) {
                        $(this).html(
                            title +
                            '<br><input type="date" class="form-control mt-2 column-search" />'
                        );
                    } else {
                        $(this).html(
                            title +
                            '<br><label class="form-control border border-0">&nbsp;</label>'
                        );
                    }
                });

                $("#table thead").on("input", ".column-search", function () {
                    var columnIndex = $(this).parent().index();
                    table.column(columnIndex).search(this.value).draw();
                });
            },
        });
        table.on('click', 'td.dt-control', async function (e) {
            let tr = e.target.closest('tr');
            let row = table.row(tr);

            if (row.child.isShown()) {
                row.child.hide();
            } else {
                try {
                    const content = await format(row.data());
                    row.child(content).show();
                } catch (error) {
                    console.error("Error al obtener detalles:", error);
                }
            }
        });
        table.on('draw.dt', function () {
            retryRequest = false;
        });

        // Botón "Ver condiciones en detalle" en columna ARCNOM
        table.on('click', '.btn-condiciones', function (e) {
            e.stopPropagation();
            const btn = this;
            const tr = btn.closest('tr');
            const rowData = table.row(tr).data();
            if (!rowData) return;

            // Cerrar popover previo si existe
            const prev = bootstrap.Popover.getInstance(btn);
            if (prev) {
                prev.dispose();
            }

            // Obtener términos y condiciones del row desde PROVEEDORES
            let descris = [];
            try {
                const proveedoresData = rowData.PROVEEDORES;
                if (proveedoresData) {
                    if (typeof proveedoresData === 'string') {
                        // Parsear JSON string
                        const parsed = JSON.parse(proveedoresData);
                        if (Array.isArray(parsed)) {
                            // Extraer DESCRI de cada objeto
                            descris = parsed.map(item => item?.DESCRI).filter(Boolean);
                        }
                    } else if (Array.isArray(proveedoresData)) {
                        // Si ya es un array, extraer DESCRI directamente
                        descris = proveedoresData.map(item => item?.DESCRI).filter(Boolean);
                    }
                }
            } catch (err) {
                console.error('Error al procesar términos y condiciones:', err);
            }

            const content = descris.length > 0
                ? `<ul class="mb-0">${descris.map(d => `<li>${d}</li>`).join('')}</ul>`
                : 'Sin condiciones disponibles';
            const pop = new bootstrap.Popover(btn, {
                title: 'Términos y condiciones',
                content: content,
                html: true,
                placement: 'auto',
                trigger: 'focus'
            });
            pop.show();
            // Enfocar el botón para que el trigger 'focus' permita cerrar al perder foco
            btn.focus();
        });

        // Botón "Ver estilos" en columna ESTILO
        table.on('click', '.btn-estilos', function (e) {
            e.stopPropagation();
            const btn = this;
            const orden = btn.getAttribute('data-orden');
            const estilosJson = btn.getAttribute('data-estilos');
            if (!estilosJson) return;
            try {
                const estilosRaw = JSON.parse(estilosJson);
                const estilos = [...new Set(estilosRaw)]; // Eliminar duplicados
                document.getElementById('modalEstilosOrden').textContent = orden;
                const listEl = document.getElementById('modalEstilosList');
                listEl.innerHTML = estilos.map(estilo => `<li class="list-group-item">${estilo}</li>`).join('');
                const modal = new bootstrap.Modal(document.getElementById('modalEstilos'));
                modal.show();
            } catch (err) {
                console.error('Error al parsear estilos:', err);
            }
        });

        // Listener para doble click en filas de la tabla
        table.on('dblclick', 'tbody tr', function () {
            // Mostrar el loader
            $("#loaderScreen").fadeIn("fast", function () { });

            $('#tbRecepcion tbody').empty();
            const rowData = table.row(this).data();
            console.log(rowData.CODCIA);
            console.log(rowData.ORDCOM);

            // Verificar si el switch de fecha está activo
            const fechaDoc = ckFechaDoc.checked ? document.getElementById('txtFechaDoc').value : '';

            // Fetch a la API para obtener documentos
            fetch(`${basePortalUrl}/API.LovablePHP/ZLO0047P/ListDoc`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    "CODCIA": rowData.CODCIA,
                    "ORDEN": rowData.ORDCOM,
                    "FECHADOC": fechaDoc
                })
            })
                .then(response => response.json())
                .then(data => {
                    console.log('Datos recibidos:', data);
                    // Procesar los datos y cargarlos en la tabla tbRecepcion
                    if (data.code === 200 && data.data) {
                        // Limpiar tabla existente

                        // Agregar filas con los datos
                        data.data.forEach(doc => {
                            const anchoVals = [doc.ANCHO1, doc.ANCHO2, doc.ANCHO3]
                                .map(v => (v ?? '').toString().trim())
                                .filter(v => v !== '' && v !== '0');
                            const anchoStr = anchoVals.join(' / ');
                            $('#tbRecepcion tbody').append(`
                            <tr>
                                <td>${doc.NUMORD || ''}</td>
                                <td>${doc.TIPTRA || ''}</td>
                                <td>${doc.NUMMAT || ''}</td>
                                <td>${anchoStr}</td>
                                <td>${doc.COLMAT || ''}</td>
                                <td>${doc.UNIMED || ''}</td>
                                <td>${doc.CANTID || ''}</td>
                                <td>${doc.COSUNI || ''}</td>
                                <td>${doc.CODPR1 || ''} ${doc.CODPR2 || ''}</td>
                                <td>${doc.USUPRO || ''}</td>
                                <td>${formatFecha(doc.FECPRO) || ''} ${doc.HORPRO}</td>
                            </tr>
                        `);
                        });
                    } else {
                        // Si no hay datos, mostrar mensaje
                        $('#tbRecepcion tbody').append(`
                        <tr>
                            <td colspan="10" class="text-center">No hay documentos disponibles</td>
                        </tr>
                    `);
                    }
                    // Ocultar el loader antes de mostrar el modal
                    $("#loaderScreen").fadeOut("fast", function () { });
                    $('#modalRecepcion').modal('show');
                })
                .catch(error => {
                    console.error('Error al obtener documentos:', error);
                    // Ocultar el loader en caso de error
                    $("#loaderScreen").fadeOut("fast", function () { });
                });

        });
        fetch('/API.LovablePHP/ZLO0047P/ListPaises')
            .then(response => response.json())
            .then(data => {
                data.data.forEach((row) => {
                    const option = document.createElement('option');
                    option.value = row.PAICOD;
                    option.textContent = row.PAIDES;
                    cbbPais.appendChild(option);
                });
            })
        fetch('/API.LovablePHP/ZLO0047P/ListIncoterm')
            .then(response => response.json())
            .then(data => {
                data.data.forEach((row) => {
                    const option = document.createElement('option');
                    option.value = row.CODIGO;
                    option.textContent = row.DESCRI;
                    cbbIncoterm.appendChild(option);
                });
            })
        fetch('/API.LovablePHP/ZLO0047P/ListCondiciones')
            .then(response => response.json())
            .then(data => {
                data.data.forEach((row) => {
                    const option = document.createElement('option');
                    option.value = row.CONPAG;
                    option.textContent = row.DESCRI;
                    cbbCondPago.appendChild(option);
                });
            })
        $('#tbProveedores thead th').each(function () {
            var title = $(this).text();
            $(this).html(title +
                '<br /><input type="text"  oninput="this.value = this.value.toUpperCase()" class="form-control mt-2"/>'
            );
        });
        const tableProv = $('#tbProveedores').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
            },
            "pageLength": 10,
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "/API.LovablePHP/ZLO0015P/ListProveedoresAsync/",
                "type": "POST",
                "complete": function (xhr) {
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    requestError = true;
                }
            },
            "ordering": false,
            "dom": 'rtip',
            "columns": [{
                "data": "ARCCIU",
                render: function (data) {
                    return data.padStart(2, '0');
                }
            },
            {
                "data": "ARCCO1",
                render: function (data) {
                    return data.padStart(4, '0');
                }
            },
            {
                "data": "ARCNOM"
            },
            ],
            "drawCallback": function () {
                $('#tbProveedores tbody tr').on('click', function () {
                    sendProveedor(this);
                });
            }
        });
        $('#tbProveedores thead input').on('keyup', function () {
            var columnIndex = $(this).parent().index();
            var inputValue = $(this).val().trim();

            if (tableProv.column(columnIndex).search() !== inputValue) {
                tableProv
                    .column(columnIndex)
                    .search(inputValue)
                    .draw();
            }
        });



        function formatFecha(fechaStr) {
            if (fechaStr === '0' || fechaStr === ' ' || fechaStr === '') {
                return ' ';
            }

            let año = fechaStr.substring(0, 4);
            let mes = parseInt(fechaStr.substring(4, 6), 10) - 1;
            let dia = parseInt(fechaStr.substring(6, 8), 10);
            let meses = [
                "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
            ];
            return `${dia}, ${meses[mes]} ${año}`;
        }
        function calcFecha(fechaStr, leadti, cond) {
            let year = parseInt(fechaStr.substring(0, 4));
            let month = parseInt(fechaStr.substring(4, 6)) - 1;
            let day = parseInt(fechaStr.substring(6, 8));
            let fecha = new Date(year, month, day);

            cond = parseInt(cond);

            if (cond === 1) {
                fecha.setDate(fecha.getDate() + parseInt(leadti));
            } else {
                fecha.setDate(fecha.getDate() - parseInt(leadti));
            }

            let newYear = fecha.getFullYear();
            let newMonth = (fecha.getMonth() + 1).toString().padStart(2, '0');
            let newDay = fecha.getDate().toString().padStart(2, '0');

            return `${newYear}${newMonth}${newDay}`;
        }
        function diasActuales() {
            let hoy = new Date();
            let inicioAño = new Date(hoy.getFullYear(), 0, 1);
            let diferenciaDias = Math.floor((hoy - inicioAño) / (1000 * 60 * 60 * 24)) + 1;

            return diferenciaDias;
        }
        function diasTranscurridos(fecha1, fecha2) {
            let year1 = parseInt(fecha1.substring(0, 4));
            let month1 = parseInt(fecha1.substring(4, 6)) - 1;
            let day1 = parseInt(fecha1.substring(6, 8));
            let date1 = new Date(year1, month1, day1);

            let date2;
            if (fecha2 === "0") {
                date2 = new Date();
            } else {
                let year2 = parseInt(fecha2.substring(0, 4));
                let month2 = parseInt(fecha2.substring(4, 6)) - 1;
                let day2 = parseInt(fecha2.substring(6, 8));
                date2 = new Date(year2, month2, day2);
            }
            let diferenciaMilisegundos = date2 - date1;
            let diferenciaDias = Math.floor(diferenciaMilisegundos / (1000 * 60 * 60 * 24));
            return diferenciaDias;
        }
        function diferenciaDias(fecha1, fecha2) {
            if (fecha2 == '0' || fecha1 == '0' || fecha2 == ' ' || fecha1 == ' ' || fecha1 == '' || fecha2 == '') {
                return ' ';
            }
            let date1 = new Date(fecha1.substring(0, 4), fecha1.substring(4, 6) - 1, fecha1.substring(6, 8));
            let date2 = new Date(fecha2.substring(0, 4), fecha2.substring(4, 6) - 1, fecha2.substring(6, 8));
            if (date1 > date2) {
                return ' ';
            }
            let diferenciaMilisegundos = date2 - date1;
            let diferenciaDias = diferenciaMilisegundos / (1000 * 60 * 60 * 24);

            return Math.abs(diferenciaDias);
        }
        function showProveedores() {
            $("#modalProveedores").modal('show');
        }
        function sendProveedor(row) {
            var tr = $(row).closest('tr');
            var tds = tr.find('td');
            var desc = tds.eq(2).text();
            var tipo = tds.eq(0).text();
            var id = tds.eq(1).text();
            tipo = tipo.padStart(2, '0');
            id = id.padStart(4, '0');
            codigo = tipo + '-' + id;
            $("#provId").val(codigo);
            $("#cbbProv").val(tipo + ' ' + id + ' ' + desc);
            var table = $('#tbProveedores').DataTable();
            $('#tbProveedores thead input').val('');
            table.search('').columns().search('').draw();
            $("#modalProveedores").modal('hide');
        }
        function vaciarInput() {
            $("#cbbProv").val('')
            $("#provId").val('')
        }

        // Event listener para el switch de fecha
        ckFechaDoc.addEventListener('change', function () {
            if (this.checked) {
                $('#txtFechaDoc').prop('disabled', false);
                // Inicializar el daterangepicker solo si no está inicializado
                if (!$('#txtFechaDoc').data('daterangepicker')) {
                    $('#txtFechaDoc').daterangepicker({
                        locale: {
                            format: 'DD/MM/YYYY',
                            separator: ' - ',
                            applyLabel: 'Aplicar',
                            cancelLabel: 'Cancelar',
                            fromLabel: 'Desde',
                            toLabel: 'Hasta',
                            customRangeLabel: 'Personalizado',
                            daysOfWeek: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
                            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                                'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']
                        }
                    });
                }
            } else {
                $('#txtFechaDoc').prop('disabled', true);
                $('#txtFechaDoc').val('');
            }
        });
    </script>
</body>

</html>
