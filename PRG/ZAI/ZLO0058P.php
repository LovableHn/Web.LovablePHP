<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">
  

</head>
<body>
    <?php
    include '../layout-prg.php';
    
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
    <div  class="body flex-grow-1">
        
        <div id="loaderExcel" class="d-none">
            <button class="btn btn-success position-absolute top-0 start-50 translate-top p-4"
                style="z-index: 9999; margin-top: 350px;" type="button" disabled>
                <i class="fa-solid fa-file-excel fa-flip text-white" style="font-size:70px;"></i>
            </button>
            <div class="position-absolute top-0 start-0 w-100  bg-secondary bg-opacity-50 rounded"
                style="z-index: 9998; height:2500px !important; width:7800px !important;">
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h1 class="fs-4 mb-1 mt-2 text-center">Análisis de Lista de precios Lempiras vs Dólares</h1>
            </div>
            <div class="card-body">
                    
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
                <div class="d-flex flex-wrap gap-4">
                    <div>
                        <label for="customSearch" class="form-label ">Buscar por estilo</label>
                        <input type="text" id="customSearch" class="form-control" placeholder="Buscar...">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table stripe" id="table-reporte" >
                            <thead>
                                <tr >
                                    <th class="d-none"></th>
                                    <th>Marca</th>
                                    <th>Estilo</th>
                                    <th >Color</th>
                                    <th style="width-right: 50px">Talla</th>
                                    <th class="text-end">T/Inv</th>
                                    <th class="text-end" style="padding-left: 50px">Precio en Lempiras</th>
                                    <th class="text-end">Precio convertido a dólares</th>
                                    <th class="text-end">Precio en dólares</th>
                                    <th class="text-end">Diferencia en dólares</th>
                                    <th class="text-end">Costo unitario en Lempiras</th>
                                    <th class="text-end">Costo unitario en Dólares</th>
                                    <th class="text-end">Ganancia en Lempiras</th>
                                    <th class="text-end">Ganancia en Dólares</th>
                                    <th class="text-end">Descripcion de Marca</th>
                                    <th class="text-end">Descripcion de Genero</th>
                                    <th class="text-align-center">Composicion</th>
                                    <th class="text-end ">Clasificacion de catalogo 1</th>
                                    <th class="text-end ">Clasificacion de catalogo 2</th>
                                </tr>
                            </thead>
                        </table>    
                        <div class="row mt-2">
                            <div class="col-4">
                                <div id="divRows"></div>
                            </div>
                        </div>
                    </div>
                </div>

                </div>
            </div>
        </div>
        
    </div>
    <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

    <script>

var scrollBody = $('.dataTables_scrollBody');

var fakeScroll = $('<div class="fixed-scroll"></div>').appendTo('body');

fakeScroll.scroll(function(){
    scrollBody.scrollLeft(fakeScroll.scrollLeft());
});
scrollBody.scroll(function(){
    fakeScroll.scrollLeft(scrollBody.scrollLeft());
});
        
        let table = null;
        document.addEventListener("DOMContentLoaded", function () {
            fetch('/API.LovablePHP/ZLO0058P/Factor')
            .then((res) => res.ok ? res.json() : Promise.reject(res.statusText))
            .then((data) => {
                if (data.code == 200) {
                    document.getElementById('txtFactor').value=`L. ${data.data[0]['FACTOR']}`;
                }
            })
                            table = $('#table-reporte').DataTable({
                                language: {
                                    url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                                    loadingRecords: `<button class="btn btn-danger" type="button" disabled>
                                    <span class="spinner-border text-white" style="width: 1.5rem; height: 1.5rem;" aria-hidden="true"></span>
                                    <span role="status" class="ms-2 text-white fs-4">Cargando...</span>
                                    </button>`
                                },
                                scrollX: true,
                                scrollY: getTableHeight(),
                                scrollCollapse: true,
                                pageLength: 15  ,
                                fixedColumns: {
                                    left: 6
                                },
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
                                   { "targets": 1, "orderable": true, },
                                   { "targets": 2, "orderable": true,},
                                   { "targets": 3, "orderable": true,},
                                   { "targets": 4, "orderable": true,  },
                                   { "targets": 5, "orderable": true, },
                                   { "targets": 6, "orderable": true, },
                                   { "targets": 7, "orderable": true, },
                                   { "targets": 8, "orderable": true, },
                                   { "targets": 9, "orderable": true, },
                                   { "targets": 10, "orderable": true, },
                                   { "targets": 11, "orderable": true,},
                                   { "targets": 12, "orderable": true, },
                                   { "targets": 13, "orderable": true, },
                                   { "targets": 14, "orderable": true, },
                                   { "targets": 15, "orderable": true, },
                                   { "targets": 16, "orderable": true,  },
                                ],
                                columns: [
                                    { data: "ROWNUMBER",},
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                        ${row.MARCA} 
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                        ${row.ESTILO} 
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                        ${row.COLOR} 
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    { data: "TALLA" },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                        ${row.TIPINV} 
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                            L. ${row.PRECIO1.toFixed(2)}
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                          $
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
                                                           $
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
                                                           $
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
                                                            L.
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
                                                            $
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
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                        ${row.MARCADES}
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                        ${row.ESTDSC}
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                        ${row.CMPCDC1 }  ${row.CMPCDC2 ?? '' }  ${row.CMPCDC3 ?? '' } 
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                        ${row.CLSIF1 }
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                        ${row.CLSIF2 ?? '-' } 
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                ],
                                rowCallback: function (row) {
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
        $('#customSearch').on('keyup', function () {
            table
                .column(1)              // índice de la columna ESTILO
                .search(this.value)
                .draw();
        });
        function getTableHeight() {
        const tamanio = (window.innerHeight * 0.7 - 242) + "px";
        return tamanio
        
        }
        $(window).on('resize', function() {
            var newHeight = getTableHeight();
            $('.dataTables_scrollBody').css('max-height', newHeight);
            $('.dataTables_scrollBody').css('height', newHeight);
            table.draw(false);
        });
    </script>
    
</body>

</html>