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
            <div class="d-flex justify-content-between gap-4">
    <div class="d-flex align-items-center gap-4 flex-nowrap">
        <button class="btn btn-success fw-bold text-white my-2" style="width:100%;" id="btnExport">
            <i class="fa-solid fa-file-excel"></i>&nbsp;&nbsp;Exportar a excel
        </button>
        <div class="d-flex align-items-center gap-2 flex-nowrap" style="white-space: nowrap;">
            <span>Agrupar por:</span>
            <div class="btn-group">
                <button onclick="btnFilterTable(this)" value="3" id="btnFilterEstilo" type="button" class="btn btn-primary">Estilo</button>
                <button onclick="btnFilterTable(this)" value="2" id="btnFilterColor" type="button" class="btn btn-primary">Color</button>
                <button onclick="btnFilterTable(this)" value="1" id="btnFilterTalla" type="button" class="btn btn-primary active">Talla</button>
            </div>
        </div>
    </div>
    <div class="d-flex flex-nowrap gap-4">
        <div>
            <p class="mt-2 mb-0">Factor de cambio:</p>
        </div>
        <div>
            <input id="txtFactor" type="text" class="form-control" disabled>
        </div>
    </div>
</div>
                <div class="d-flex justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-4">
                        <div>
                            <input type="text" id="customSearch" class="form-control" placeholder="Buscar por estilo">
                        </div>
                        <span>Indicaciones: Presione sobre el estilo para ver sus imágenes</span>
                    </div>
                </div>
               
                <div class="row pt-2">
                    <div class="col-12 table-responsive">
                        <div style="position: relative;">
                            <div id="loaderScreen" style="display: none; z-index: 10; background: rgba(0,0,0,0.2); width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <i class="fa-solid fa-gear fa-spin text-white" style="font-size:80px;"></i>
                                </div>
                            </div>
                            <table class="table stripe" id="table-reporte" >
                                <thead>
                                    <tr >
                                        <th class="d-none"></th>
                                        <th>Marca</th>
                                        <th>Estilo</th>
                                        <th >Color</th>
                                        <th style="width-right: 50px">Talla</th>
                                        <th class="text-end">T/Inv</th>
                                        <th class="text-end"style="padding-left: 50px">Descuento</th>
                                        <th class="text-end" >Precio en Lempiras</th>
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
        
        let viewType = 1

        var scrollBody = $('.dataTables_scrollBody');

        var fakeScroll = $('<div class="fixed-scroll"></div>').appendTo('body');

        fakeScroll.scroll(function(){
            scrollBody.scrollLeft(fakeScroll.scrollLeft());
        });
        scrollBody.scroll(function(){
            fakeScroll.scrollLeft(scrollBody.scrollLeft());
        });

        function btnFilterTable(e){
            const buttonIds = ['btnFilterEstilo', 'btnFilterColor', 'btnFilterTalla'];
            buttonIds.forEach(id => {
                document.getElementById(id)?.classList.remove('active');
            });
            
            document.getElementById(e.id)?.classList.add('active');
            viewType = e.value
//columna 3 = color columna 4 = talla
            switch (viewType) {
                case 1:
                    table.column(4).visible(true);
                    
                break;
                case 2:
                    table.column(3).visible(false);
                    table.column(4).visible(true);
                break;
                case 3:
                    table.column(3).visible(false);
                    table.column(4).visible(false);
                break;
                default:
                    break;
            }

            table.draw(false);
        }
        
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
                                    processing: ""
                                },
                                scrollX: true,
                                scrollY: getTableHeight(),
                                scrollCollapse: true,
                                pageLength: 50  ,
                                fixedColumns: {
                                    left: 6
                                },

                                serverSide: true,
                                deferRender: true,
                                ajax: {
                                    url: "/API.LovablePHP/ZLO0058P/List",
                                    type: "POST",
                                    contentType: "application/json",
                                    data: function (d) {
                                        const data= JSON.stringify({
                                            draw: d.draw,
                                            start: d.start,
                                            length: d.length,
                                            search: d.search.value,
                                            columns: d.columns,
                                            order: d.order,
                                            viewType: viewType
                                        })
                                        return data;
                                    },
                                    error: function (xhr, status, error) {
                                        console.error("Error en la petición:", error);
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
                                    { "targets": 16, "orderable": true, }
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
                                            return `<div class="d-flex justify-content-around" >
                                                        <button onClick="photosByStyle(this)" class="btn btn-light p-0 m-0 fs-14 px-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Ver fotos del estilo">
                                                            <div style="padding-right: 5px; padding-left: 5px ">
                                                            ${row.ESTILO}
                                                            </div>
                                                            <div class="d-none">
                                                            ${row.COLOR} 
                                                            </div>
                                                        </button>
                                                        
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
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div  class="d-flex justify-content-around">
                                                        <div>
                                                        ${row.TALLA} 
                                                        </div>
                                                    </div>`;
                                        }
                                    },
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
                                                        ${row.DESCUENTO ?? '0.00'}%
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-end">
                                                        <div>
                                                            L. ${row.PRECIO1.toFixed(2)}
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-end text-primary">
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
                                            return `<div class="d-flex justify-content-end text-primary">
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
                                            return `<div class="d-flex justify-content-end ">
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
                                            $(td).addClass('text-danger'); 
                                          }else{
                                            $(td).addClass('text-success'); 
                                          }
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-end">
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
                                            return `<div class="d-flex justify-content-end text-primary">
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
                                            return `<div class="d-flex justify-content-end">
                                                        <div>
                                                        ${row.PORCE1.toFixed(2)}%
                                                        </div>
                                                    </div>`;
                                        },
                                        "createdCell": function(td, cellData, rowData, row, col) {
                                          if(rowData.PORCE1<0){
                                            $(td).addClass('text-danger'); 
                                          }else{
                                            $(td).addClass('text-success'); 
                                          }
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-end">
                                                        <div>
                                                        ${row.PORCE2.toFixed(2)}%
                                                        </div>
                                                    </div>`;
                                        },
                                    
                                        "createdCell": function(td, cellData, rowData, row, col) {
                                          if(rowData.PORCE2<0){
                                            $(td).addClass('text-danger'); 
                                          }else{
                                            $(td).addClass('text-success'); 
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
                                                        ${row.CMPCDC1 ?? '' }  ${row.CMPCDC2 ?? '' }  ${row.CMPCDC3 ?? '' } 
                                                        </div>
                                                    </div>`;
                                        }
                                    },
                                    {
                                      "data": null,
                                        "render": function (data, type, row) {
                                            return `<div class="d-flex justify-content-around">
                                                        <div>
                                                        ${row.CLSIF1 ?? '-' }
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
                                    }
                                ],

                            });
                    const exportExcel = document.getElementById('btnExport');
                    exportExcel.addEventListener('click', (event) => {
                        const datos = table.context[0].aoData.map(data => data._aData)

                        const payload = {
                            "value" :  busquedaEstilo,
                            datos
                        }
                        
                        document.getElementById('loaderExcel').classList.remove('d-none');
                        fetch('/API.LovablePHP/ZLO0058P/ExportExcel',{body: JSON.stringify(payload), method: "POST"})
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
                        let processingCount = 0
                        const loaderScreen = $('#loaderScreen');
                        
                    table.on('processing.dt', function (e, settings, processing) {
                        if(processing){                                       
                            isloading = true
                            loaderScreen.fadeIn(100)    
                        }
                        else {
                            processingCount = Math.max(0, processingCount - 1);
                            if (processingCount === 0) {
                                setTimeout(() => {
                                    loaderScreen.fadeOut(300);
                                }, 300);
                            }
                        }
                    });

                    table.on( 'draw.dt', function () {
                        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                            return new bootstrap.Tooltip(tooltipTriggerEl)
                        })
                    });
        });
        let lastSearchValue = 'Hola mundo'
        let busquedaEstilo = ""
        $('#customSearch').on('keyup', function () {
            busquedaEstilo = this.value
            if (this.value != lastSearchValue) {
                lastSearchValue = this.value
                table
                    .column(1)
                    .search(this.value)
                    .draw();
            }
        });
        function getTableHeight() {
        const tamanio = (window.innerHeight * 0.7 - 242) + "px";
        return tamanio
        
        }
        
        $(window).on('resize', function() {
            var newHeight = getTableHeight();
            $('.dataTables_scrollBody').css('max-height', newHeight);
            $('.dataTables_scrollBody').css('height', newHeight);
            table.columns.adjust();
        });


        function photosByStyle(estilo){            
            const Estilo = estilo.querySelector("div").innerText.trim();
            const Color = estilo.querySelector("div.d-none").innerText.trim();
            const sendData = {
                style: Estilo,
                color: Color,
            };
            const url = "https://portal.lovable.com.hn/api.lovablehn/v1/postgre/imagesByStyle";
            const token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7InVzZXIiOiJTaG9waWZ5In0sImlhdCI6MTczMjcxMzIyMSwiZXhwIjoxNzY0MjQ5MjIxfQ.6vVJFX-zd4C1jyKvpQ1Jyj-qx6VuiJxtZ9hnL6JNS4c";

            const carousel = $("#carouselInnerPhotos");
            const carouselButtons = $("#carouselInnerPhotosButtons");

            carousel.empty();
            carouselButtons.empty();

            fetch(url, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${token}`,
                },
                body: JSON.stringify(sendData),
            })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then((data) => {
                    $("#photosModalLabel").text(`Fotos del estilo: ${Estilo} - ${Color}`);
                    data.data.forEach((photo, index) => {
                        if (index == 0) {
                        carousel.append(`<div class="carousel-item active">
                        <img src="${photo}" class="" alt="FOTOS DEL ESTILO ${Estilo}">
                        </div>`);
                        } else {
                        carousel.append(` <div class="carousel-item">
                        <img src="${photo}" class="" alt="FOTOS DEL ESTILO ${Estilo}">
                        </div>`);
                        }
                        carouselButtons.append(`<button type="button" class="p-0 m-0" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="${index}">
                                <img onClick="activeImage(${index})" class="p-0 m-0 imagesButtons" src="${photo}" class="" alt="FOTOS DEL ESTILO ${Estilo}">
                                </button>`);
                    });
                    $("#photosModal").modal("show");
                })
                .catch((error) => {
                    console.error("Error en la petición:", error);
                });
        }
        
        function activeImage(index) {
        const imagesButtons = document.querySelectorAll(".imagesButtons");
        imagesButtons.forEach((image, i) => {
            if (i == index) {
            image.classList.add("active");
            } else {
            image.classList.remove("active");
            }
        });
        }
    </script>
    

    
  <div class="modal fade" id="photosModal" tabindex="-1" aria-labelledby="photosModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="photosModalLabel"></h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-12">
              <div id="carouselExampleIndicators" class="carousel carousel-dark slide w-100">
                <div class="carousel-inner" id="carouselInnerPhotos"></div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                  data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                  data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>
            </div>
            <div class="col-12">
              <div class="carousel-images w-100 d-flex justify-content-center py-3" id="carouselInnerPhotosButtons">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <script>
let typedBuffer = '';
const triggerPhrase = 'hola';

//// Escuchar las teclas globalmente
//document.addEventListener('keydown', function(e) {
//  // Evitar teclas como Shift, Ctrl, Alt
//  if (e.key.length === 1) {
//    typedBuffer += e.key.toLowerCase();//
//    // Limitar el buffer a largo de la frase
//    if (typedBuffer.length > triggerPhrase.length) {
//      typedBuffer = typedBuffer.slice(-triggerPhrase.length);
//    }//
//    if (typedBuffer === triggerPhrase) {
//      typedBuffer = ''; // Reiniciar buffer
//      document.getElementById("btnGroup")?.classList.remove('d-none');
//    }
//  }
//});
</script>

</body>
</html>