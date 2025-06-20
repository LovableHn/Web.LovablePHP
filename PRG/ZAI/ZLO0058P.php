<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
</head>

<body>
    <?php
    include '../layout-prg.php';
    include '../../assets/php/ZAI/ZLO0058P/header.php';
    ?>
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0 ms-2">
                <li class="breadcrumb-item">
                    <span> Análisis de información / Consultas </span>
                </li>
                <li class="breadcrumb-item active"><span>ZLO0058P</span></li>
            </ol>
        </nav>
    </div>
    </header>
    <div id="body-div" class="body flex-grow-3 bg-white p-2">
        <div id="loaderExcel" class="d-none">
                    <button class="btn btn-success position-absolute top-0 start-50 translate-top p-4"
                        style="z-index: 9999; margin-top: 350px;" type="button" disabled>
                        <i class="fa-solid fa-file-excel fa-flip text-white" style="font-size:70px;"></i>
                    </button>
                    <div class="position-absolute top-0 start-0 w-100  bg-secondary bg-opacity-50 rounded"
                        style="z-index: 9998; height:2500px !important; width:7800px !important;"></div>
                </div>
        <div>
            <h4 class="text-center">
                Análisis de Lista de precios Lempiras vs Dólares
            </h4>
        </div>
        <div class="d-flex justify-content-between gap-3">
            <div>
              <button class="btn btn-success fw-bold text-white my-2" style="width:100%;" id="btnExport">
                <i class="fa-solid fa-file-excel"></i>&nbsp;&nbsp;Exportar a excel
              </button>
            </div>
              <div class="d-flex flex-wrap gap-4">
                 <div>
                   <p class="mt-2">Factor de cambio:</p>
                  </div>
                 <div>
                   <input id="txtFactor" type="text" class="form-control" disabled>
                  </div>
                 </div>
            </div>
        <div class="mx-h bg-white table-responsive mxheight">
             <table class="table table-striped-columns table-hover" id="table"  style="width: 100%;">
                <thead class="sticky-top">
                    <tr class="bg-white">
                        <th></th>
                        <th>Estilo</th>
                        <th>Color</th>
                        <th>Talla</th>
                        <th class="text-end">Precio en Lempiras</th>
                        <th class="text-end">Precio convertido a dólares</th>
                        <th class="text-end">Precio en dólares</th>
                        <th class="text-end">Diferencia en dólares</th>
                        <th class="text-end">Costo unitario en Lempiras</th>
                        <th class="text-end">Costo unitario en Dólares</th>
                        <th class="text-end">Ganancia en Lempiras</th>
                        <th class="text-end">Ganancia en Dólares</th>
                    </tr>
                </thead>
            </table>    
        </div>
    </div>
    </div>
    </div>
    <script>
        let table = null;
        document.addEventListener("DOMContentLoaded", function () {
            fetch('/API.LovablePHP/ZLO0058P/Factor')
            .then((res) => res.ok ? res.json() : Promise.reject(res.statusText))
            .then((data) => {
                if (data.code == 200) {
                    document.getElementById('txtFactor').value=`L. ${data.data[0]['FACTOR']}`;
                }
            })
                            table = $('#table').DataTable({
                                language: {
                                    url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                                    loadingRecords: `<button class="btn btn-danger" type="button" disabled>
                                                        <span class="spinner-border text-white" style="width: 1.5rem; height: 1.5rem;" aria-hidden="true"></span>
                                                        <span role="status" class="ms-2 text-white fs-4">Cargando...</span>
                                                    </button>`
                                },
                                pageLength: 50,
                                processing: true,
                                serverSide: true,
                                deferRender: true,
                                ajax: {
                                    url: "/API.LovablePHP/ZLO0058P/List",
                                    type: "POST",
                                    contentType: "application/json",
                                    data: function (d) {
                                        return JSON.stringify({
                                            draw: d.draw,
                                            start: d.start,
                                            length: d.length,
                                            search: d.search.value,
                                            columns: d.columns,
                                            order: d.order
                                        });
                                    },
                                    error: function (xhr, status, error) {
                                        console.log("Error en la petición:", error);
                                    }
                                },
                                ordering: true,
                                dom: 'rtip',
                                autoWidth: true,
                                columnDefs: [
                                   { "targets": 0, "orderable": false, "class": "d-none" },
                                   { "targets": 1, "orderable": true, "width":"12.5%"},
                                   { "targets": 2, "orderable": false, "width":"5%"},
                                   { "targets": 3, "orderable": false, "width":"5%"},
                                   { "targets": 4, "orderable": true, "width":"10%", "class": "text-end" },
                                   { "targets": 5, "orderable": true, "width":"9%", "class": "text-end" },
                                   { "targets": 6, "orderable": true, "width":"9%", "class": "text-end" },
                                   { "targets": 7, "orderable": true, "width":"10%", "class": "text-end" },
                                   { "targets": 8, "orderable": true, "width":"10%", "class": "text-end" },
                                   { "targets": 9, "orderable": true, "width":"10%", "class": "text-end" },
                                   { "targets": 10, "orderable": true, "width":"10%", "class": "text-end" },
                                   { "targets": 11, "orderable": true, "width":"10%", "class": "text-end" },
                                ],
                                columns: [
                                    { data: "ROWNUMBER",},
                                    { data: "ESTILO" },
                                    { data: "COLOR" },
                                    { data: "TALLA" },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                            <p>L.</p>
                                                        </div>
                                                        <div>
                                                        ${row.PRECIO1.toFixed(2)}
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                            <p>$</p>
                                                        </div>
                                                        <div>
                                                        ${row.PRECOMP.toFixed(2)}
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                            <p>$</p>
                                                        </div>
                                                        <div>
                                                        ${row.PRECIO2.toFixed(2)}
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                            <p>$</p>
                                                        </div>
                                                        <div>
                                                        ${row.DIFERENCIA.toFixed(2)}
                                                        </div>
                                                    </div>`;
                                        },
                                        "createdCell": function(td, cellData, rowData, row, col) {
                                          if(rowData.DIFERENCIA<0){
                                            $(td).addClass('bg-red'); 
                                          }else{
                                            $(td).addClass('bg-green'); 
                                          }
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                            <p>L.</p>
                                                        </div>
                                                        <div>
                                                        ${row.TOTCOS.toFixed(2)}
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                            <p>$</p>
                                                        </div>
                                                        <div>
                                                        ${row.TOTCOSCOMP.toFixed(2)}
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `${row.PORCE1.toFixed(2)}%`;
                                        },
                                        "createdCell": function(td, cellData, rowData, row, col) {
                                          if(rowData.PORCE1<0){
                                            $(td).addClass('bg-red'); 
                                          }else{
                                            $(td).addClass('bg-green'); 
                                          }
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `${row.PORCE2.toFixed(2)}%`;
                                        },
                                        "createdCell": function(td, cellData, rowData, row, col) {
                                          if(rowData.PORCE2<0){
                                            $(td).addClass('bg-red'); 
                                          }else{
                                            $(td).addClass('bg-green'); 
                                          }
                                        }
                                    },
                                ],
                                rowCallback: function (row) {
                                    $(row).css("height", "50px");
                                },
                                initComplete: function () {
                                    $("#table thead th").each(function (index) {
                                        if (index === 1) {
                                            const title = $(this).text();
                                            $(this).html(
                                                title +
                                                '<br><input type="text" class="form-control mt-2 column-search" placeholder="Buscar..." />'
                                            );
                                        }
                                    });

                                    $("#table thead").on("input", ".column-search", function () {
                                        const columnIndex = $(this).parent().index();
                                        table.column(columnIndex).search(this.value).draw();
                                    });
                                }
                            });
                    const exportExcel = document.getElementById('btnExport');
                    exportExcel.addEventListener('click', (event) => {
                        document.getElementById('loaderExcel').classList.remove('d-none');
                        fetch('/API.LovablePHP/ZLO0058P/ExportExcel')
                            .then(response => response.blob())
                            .then(blob => {
                                var tempUrl = window.URL.createObjectURL(blob);
                                var a = document.createElement('a');
                                a.href = tempUrl;
                                a.download =
                                    'Analisis-precios.xlsx';
                                document.body.appendChild(a);
                                a.click();
                                window.URL.revokeObjectURL(tempUrl);
                                a.remove();
                                document.getElementById('loaderExcel').classList.add('d-none');
                            })
                            .catch(error => {
                                console.error('Hubo un problema con la petición Fetch:', error);
                            });
                    });
        });

    </script>
</body>

</html>