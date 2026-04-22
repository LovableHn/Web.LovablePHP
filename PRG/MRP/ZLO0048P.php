<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">

</head>

<body>
    <?php
    include '../../layout.php';
    include '../../assets/php/MRP/ZLO0048P/header.php';
    ?>
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0 ms-2">
                <li class="breadcrumb-item">
                    <span>Planificación de materiales / Explosión de materiales </span>
                </li>
                <li class="breadcrumb-item active"><span>ZLO0048P</span></li>
            </ol>
        </nav>
        <button class="btn btn-success text-light m-0 fs-6 " id="exportExcel"><i class="fa-solid fa-file-excel"></i>
            <b>Enviar a Excel</b></button>
    </div>
    </header>
    <div id="body-div" class="flex-grow-1 bg-white">
        <div id="loaderScreen">
            <div class="position-absolute top-50 start-50">
                <i class="fa-solid fa-gear fa-spin text-white" style="font-size:200px;"></i>
            </div>
        </div>
        <div id="loaderExcel" class="d-none">
            <div class="position-absolute top-50 start-50">
                <i class="fa-solid fa-file-excel fa-flip text-success" style="font-size:200px;"></i>
            </div>
        </div>
        <div class="mx-h bg-white table-responsive p-2">
            <table class="table table-hover" id="table" style="width: 2500px;">
                <thead class="sticky-top bg-white">
                    <tr>
                        <th class="d-none"></th>
                        <th>Orden <input type="text" id="input" class="form-control mt-2 column-search"
                                placeholder="Buscar..." /></th>
                        <th style="padding-left: 50px">Año</th>
                        <th>Semana</th>
                        <th>Fecha Orden Prod.</th>
                        <th>Marca</th>
                        <th>Estilo</th>
                        <th>Reorder</th>
                        <th>Color</th>
                        <th>Talla</th>
                        <th>Docenas</th>

                        <th>Núm. Material</th>
                        <th>Ancho</th>
                        <th>Color</th>
                        <th>Unidad</th>
                        <th>Proveedor</th>
                        <th>Clasificación</th>


                        <th>Tipo Mat.</th>
                        <th>Descripcion</th>
                        <th>Consumo Material</th>
                        <th>Total Material</th>
                        <th>Costo Unitario</th>
                        <th>Costo Total</th>
                        <th class="d-none">Existencia</th>
                        <th>Fecha Ult. Ingreso</th>
                        <th>Transito</th>
                        <th>Cantidad Ordenes</th>
                        <th>Fecha Ult. Orden</th>
                        <th>Fecha Prim. Entrega</th>
                        <th>País</th>
                        <th>Cod. Catalogo</th>
                        <th>Prelocalizado</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    </div>

    </div>
    <div class="footer bg-blck flex-grow-1 d-flex justify-content-center">
        <p class="bggray responsive-font-example"><i>Lovable de Honduras S.A. de C.V</i></p>
    </div>

    <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>
    <script>
        let table = null;
        let sql = '';
        document.addEventListener("DOMContentLoaded", function () {
            table = $('#table').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                    loadingRecords: `<button class="btn btn-danger " type="button" disabled>
                                                <span class="spinner-border text-white" style="width: 1.5rem; height: 1.5rem;"
                                                    aria-hidden="true"></span>
                                                <span role="status" class="ms-2 text-white fs-4">Cargando...</span>
                                            </button>`
                },
                "pageLength": 50,
                "processing": true,
                "serverSide": true,
                "deferRender": true,

                scrollY: getTableHeight(),
                scrollX: true,
                scrollCollapse: true,
                fixedColumns: {
                    left: 2
                },
                "ajax": {
                    "url": "/API.LovablePHP/ZLO0048P/List",
                    "type": "POST",
                    "contentType": "application/json",
                    "data": function (d) {
                        return JSON.stringify({
                            "draw": d.draw,
                            "start": d.start,
                            "length": d.length,
                            "search": d.search.value,
                            "columns": d.columns,
                            "order": d.order
                        });
                    },
                    "dataSrc": function (json) {
                        console.log(json);
                        if (json && json.SQL) {
                            sql = json.SQL;
                        }
                        return json.data !== undefined ? json.data : json;
                    },
                    "beforeSend": function () {
                        $("#loaderScreen").fadeIn("fast", function () { });
                    },
                    "complete": function (response) {
                        $("#loaderScreen").fadeOut("fast", function () { });
                    },
                    "error": function (xhr, status, error) {
                        console.log("Error en la petición:", error);
                    }
                },
                "ordering": true,
                "dom": 'rtip',
                "autoWidth": true,
                "columnDefs": [
                    { "targets": 0, "orderable": false, "class": "d-none" },
                    { "targets": 1, "orderable": false },
                    { "targets": 2, "orderable": false },
                    { "targets": 3, "orderable": false },
                    { "targets": 4, "orderable": false },
                    { "targets": 5, "orderable": false },
                    { "targets": 6, "orderable": false },
                    { "targets": 7, "orderable": false },
                    { "targets": 8, "orderable": false },
                    { "targets": 9, "orderable": true, "class": "text-end" },
                    { "targets": 10, "orderable": false },
                    { "targets": 11, "orderable": false },
                    { "targets": 12, "orderable": false },
                    { "targets": 13, "orderable": false },
                    { "targets": 14, "orderable": false },
                    { "targets": 15, "orderable": false },
                    { "targets": 16, "orderable": false },
                    { "targets": 17, "orderable": false },
                    { "targets": 18, "orderable": true, "class": "text-end" },
                    { "targets": 19, "orderable": true, "class": "text-end" },
                    { "targets": 20, "orderable": true, "class": "text-end" },
                    { "targets": 21, "orderable": true, "class": "text-end" },
                    { "targets": 22, "orderable": true, "class": "text-end" },
                    { "targets": 23, "orderable": false },
                    { "targets": 24, "orderable": false, "class": "text-end" },
                    { "targets": 25, "orderable": false, "class": "text-end" },
                    { "targets": 26, "orderable": false },
                    { "targets": 27, "orderable": false },
                    { "targets": 28, "orderable": false },
                    { "targets": 29, "orderable": false },
                    { "targets": 30, "orderable": false },
                ],
                "columns": [
                    { "data": "ROWNUMBER" },
                    { "data": "ORDEN" },
                    {
                        "data": null,
                        "render": function (data, type, row) {
                            return `<div class="d-flex justify-content-around">
                                        <div>
                                        ${row.ANOPRO} 
                                        </div>
                                    </div>`;
                        }
                    },
                    { "data": "SEMPRO" },
                    {
                        "data": null, "render": function (data, type, row) {
                            return formatFecha(row.FECORD);
                        }
                    },
                    { "data": "MARCA" },
                    { "data": "ESTILO" },
                    { "data": "CANREO" },
                    { "data": "COLOR" },
                    { "data": "TALLA" },
                    { "data": "DOCENA" },
                    /*{
                        "data": null, "render": function (data, type, row) {
                            return `<table style="width: 500px;">
                                    <tr class="bg-light border border-1 rounded">
                                        <td class="text-start" style="width:25%">${row.NUMMAT}</td>
                                        <td class="text-start"  style="width:15%">${row.ANCHO1}</td>
                                        <td class="text-start"  style="width:10%">${row.ANCHO2}</td>
                                        <td class="text-start"  style="width:10%">${row.ANCHO3}</td>
                                        <td class="text-start"  style="width:10%">${row.COLMAT}</td>
                                        <td class="text-start"  style="width:10%">${row.UNIMED}</td>
                                        <td class="text-start"  style="width:10%">${row.PROVE1}</td>
                                        <td class="text-start"  style="width:10%">${row.PROVE2}</td>
                                    </tr>
                                </table>`;
                        }
                    },*/

                    { "data": "NUMMAT" },
                    {
                        "data": null, "render": function (data, type, row) {
                            return `${row.ANCHO1}   ${row.ANCHO2}   ${row.ANCHO3}`;
                        }
                    },
                    { "data": "COLMAT" },
                    { "data": "UNIMED" },
                    {
                        "data": null, "render": function (data, type, row) {
                            return `${row.PROVE1}   ${row.PROVE2}`;
                        }
                    },
                    { "data": "CLASIF" },
                    { "data": "TIPMAT" },
                    { "data": "DESMAT" },
                    {
                        "data": null, "render": function (data, type, row) {
                            return parseFloat(row.CONMAT).toLocaleString('en-US', { minimumFractionDigits: 2 });
                        }
                    },
                    {
                        "data": null, "render": function (data, type, row) {
                            return parseFloat(row.TOTMAT).toLocaleString('en-US', { minimumFractionDigits: 2 });
                        }
                    },
                    {
                        "data": null, "render": function (data, type, row) {
                            return parseFloat(row.COSUNI).toLocaleString('en-US', { minimumFractionDigits: 2 });
                        }
                    },
                    {
                        "data": null, "render": function (data, type, row) {
                            return parseFloat(row.TOTCOS).toLocaleString('en-US', { minimumFractionDigits: 2 });
                        }
                    },
                    {
                        "data": null, "render": function (data, type, row) {
                            return parseFloat(row.EXISTE).toLocaleString('en-US', { minimumFractionDigits: 2 });
                        },
                        "class": "d-none"
                    },
                    {
                        "data": null, "render": function (data, type, row) {
                            return formatFecha(row.FULTIN);
                        }
                    },
                    {
                        "data": null, "render": function (data, type, row) {
                            return parseFloat(row.TRANSI).toLocaleString('en-US', { minimumFractionDigits: 2 });
                        }
                    },
                    {
                        "data": null, "render": function (data, type, row) {
                            return row.CANORD == 0 ? ' ' : row.CANORD;
                        }
                    },
                    {
                        "data": null, "render": function (data, type, row) {
                            return formatFecha(row.FULTOR);
                        }
                    },
                    {
                        "data": null, "render": function (data, type, row) {
                            return formatFecha(row.FPRIEN);
                        }
                    },
                    { "data": "PAISPR" },
                    { "data": "CODCAT" },
                    { "data": "PRELOCAL" }
                ],
                "rowCallback": function (row, data, index) {
                    $(row).css("height", "50px");
                },
                initComplete: function () {


                    $("#table thead").on("input", ".column-search", function () {
                        console.log("input");
                    });
                },
            });
            const exportExcel = document.getElementById('exportExcel');
            exportExcel.addEventListener('click', (event) => {
                const loaderExcel = document.getElementById('loaderExcel');
                loaderExcel.classList.remove('d-none');

                // Headers del Excel (mismo orden que las columnas de la tabla)
                const headers = [
                    'Orden', 'Año', 'Semana', 'Fecha Orden Prod.', 'Marca', 'Estilo', 'Reorder', 'Color', 'Talla', 'Docenas',
                    'Núm. Material', 'Ancho', 'Color', 'Unidad', 'Proveedor', 'Clasificación', 'Tipo Mat.', 'Descripcion',
                    'Consumo Material', 'Total Material', 'Costo Unitario', 'Costo Total', 'Existencia', 'Fecha Ult. Ingreso',
                    'Transito', 'Cantidad Ordenes', 'Fecha Ult. Orden', 'Fecha Prim. Entrega', 'País', 'Cod. Catalogo', 'Prelocal'
                ];

                if (!sql) {
                    loaderExcel.classList.add('d-none');
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'warning', title: 'Aviso', text: 'Realice una búsqueda primero para generar el Excel.' });
                    } else {
                        alert('Realice una búsqueda primero para generar el Excel.');
                    }
                    return;
                }
                const dataToExport = { headers: headers, query: sql };
                console.log(dataToExport);
                return;
                fetch('https://portal.lovable.com.hn/lovableAdmin/api/excel', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                    },
                    body: JSON.stringify(dataToExport)
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Error en la respuesta del servidor: ' + response.status);
                        }
                        return response.arrayBuffer();
                    })
                    .then(buffer => {
                        const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                        const url = window.URL.createObjectURL(blob);
                        const ahora = new Date();
                        const fechaFormato = ahora.getFullYear() + String(ahora.getMonth() + 1).padStart(2, '0') + String(ahora.getDate()).padStart(2, '0');
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = `ZLO0048P-explosion-materiales-${fechaFormato}.xlsx`;
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                        window.URL.revokeObjectURL(url);
                    })
                    .catch(err => {
                        console.error('Error al exportar a Excel:', err);
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'error', title: 'Error', text: err.message || 'No se pudo generar el Excel' });
                        } else {
                            alert('Error: ' + (err.message || 'No se pudo generar el Excel'));
                        }
                    })
                    .finally(() => {
                        loaderExcel.classList.add('d-none');
                    });
            });
        });
        $("#input").on("input", function () {
            table.column(1).search(this.value).draw();
        })
        function formatFecha(fechaStr) {
            if (fechaStr === '0' || fechaStr === ' ' || fechaStr === '') {
                return ' ';
            }
            fechaStr = fechaStr.padStart(8, '0');
            let año = fechaStr.substring(4, 8);
            let mes = fechaStr.substring(2, 4);
            let dia = fechaStr.substring(0, 2);
            return `${dia}/${mes}/${año}`;
        }
        function getTableHeight() {
            const tamanio = (window.innerHeight * 0.7 - 16) + "px";
            return tamanio

        }
        $(window).on('resize', function () {
            var newHeight = getTableHeight();
            $('.dataTables_scrollBody').css('max-height', newHeight);
            $('.dataTables_scrollBody').css('height', newHeight);
            table.draw(false);
        });

    </script>
</body>

</html>
