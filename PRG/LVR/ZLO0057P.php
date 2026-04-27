<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
</head>

<body>
    <?php
    include '../../layout.php';
    ?>
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0 ms-2">
                <li class="breadcrumb-item">
                    <span> Lovable / Reportes </span>
                </li>
                <li class="breadcrumb-item active"><span>ZLO0057P</span></li>
            </ol>
        </nav>
    </div>
    </header>
    <div id="body-div" class="body flex-grow-3">

        <div class="card mb-5">
            <div class="card-header">
                <h1 class="fs-4 mb-1 mt-2 text-center">Descarga a excel de pedidos web</h1>
            </div>
            <div class="card-body">
                <div class="container p-5">
                    <div id="loaderExcel" class="d-none">
                        <button class="btn btn-success position-absolute top-50 start-50 translate-middle p-4"
                            style="z-index: 9999;" type="button" disabled>
                            <i class="fa-solid fa-file-excel fa-flip text-white" style="font-size:70px;"></i>
                        </button>
                        <div class="position-absolute top-0 start-0 w-100  bg-secondary bg-opacity-50 rounded"
                            style="z-index: 9998; height: 450px; !important; width:100%  !important;"></div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-12 col-md-8 col-lg-6 p-2">
                            <label class="form-label" for="cbbSitWeb">Sitio Web</label>
                            <select class="form-select" id="cbbSitWeb">
                                <option value="" disabled selected>Seleccione un sitio web</option>
                                <option value="Catalogo CR">Catálogo CR</option>
                                <option value="Catalogo GT">Catálogo GT</option>
                                <option value="Catalogo HN">Catálogo HN</option>
                                <option value="Catalogo INT">Catálogo INT</option>
                                <option value="Catalogo SV">Catálogo SV</option>
                                <option value="Venta en Linea CR">Venta en Linea CR</option>
                                <option value="Venta en Linea GT">Venta en Linea GT</option>
                                <option value="Venta en Linea HN">Venta en Linea HN</option>
                                <option value="Venta en Linea INT">Venta en Linea INT</option>
                                <option value="Venta en Linea NI">Venta en Linea NI</option>
                                <option value="Venta en Linea RD">Venta en Linea RD</option>
                                <option value="Venta en Linea SV">Venta en Linea SV</option>
                                <option value="T">Todos</option>
                            </select>
                        </div>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-12 col-md-8 col-lg-6 p-2">
                            <label class="form-label">Rango de fechas</label>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label small">Fecha inicio</label>
                                    <div class="input-group">
                                        <input class="form-control" id="datepicker" name="datepicker"
                                            placeholder="DD/MM/YYYY" />
                                        <span class="input-group-text">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
                                                <path
                                                    d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small">Fecha fin</label>
                                    <div class="input-group">
                                        <input class="form-control" id="datepicker2" name="datepicker2"
                                            placeholder="DD/MM/YYYY" />
                                        <span class="input-group-text">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
                                                <path
                                                    d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z" />
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row justify-content-center">
                        <div class="col-12 col-md-8 col-lg-6 p-2 text-center">
                            <button id="btnExport" class="btn btn-success text-light fs-6 mt-3" type="button">
                                <i class="fa-solid fa-file-excel"></i> <b>Exportar a Excel</b>
                            </button>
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
    <script src="../../assets/vendors/dayrangepicker/index.umd.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const btnExport = document.getElementById('btnExport');
            const sitWeb = document.getElementById('cbbSitWeb');
            const dates = document.getElementById('datepicker');
            const dates2 = document.getElementById('datepicker2');
            const loaderExcel = document.getElementById('loaderExcel');
            var currentDate = new Date().toISOString().split('T')[0];
            Date1 = currentDate.substr(0, 10);
            Date2 = currentDate.substr(13, 10);
            const startPicker = new easepick.create({
                element: "#datepicker",
                css: ["../../assets/vendors/dayrangepicker/index.css"],
                zIndex: 10,
                AmpPlugin: {
                    dropdown: {
                        months: true,
                        years: true,
                    },
                    darkMode: false
                },
                plugins: ["AmpPlugin"],
                format: "DD/MM/YYYY"
            });

            const endPicker = new easepick.create({
                element: "#datepicker2",
                css: ["../../assets/vendors/dayrangepicker/index.css"],
                zIndex: 10,
                AmpPlugin: {
                    dropdown: {
                        months: true,
                        years: true,
                    },
                    darkMode: false
                },
                plugins: ["AmpPlugin"],
                format: "DD/MM/YYYY"
            });
            btnExport.addEventListener('click', function () {
                const date1 = dates.value;
                const date2 = dates2.value;
                if (!sitWeb.value) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Advertencia',
                        text: 'Por favor, seleccione una compañía y un sitio web.',
                    });
                    return;
                }
                loaderExcel.classList.remove('d-none');
                fetch(`/API.LovablePHP/ZLO0057P/Export`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        sitweb: sitWeb.value,
                        fecha1: date1,
                        fecha2: date2
                    })
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Error en la respuesta de la API');
                        }
                        return response.blob();
                    })
                    .then(blob => {
                        const url = window.URL.createObjectURL(blob);
                        const docName = sitWeb.value.split(' ').join('-');
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = docName + '-Pedidos.xlsx';
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                        window.URL.revokeObjectURL(url);
                    })
                    .catch(error => {
                        console.error('Error al descargar el archivo:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se pudo descargar el archivo. Intente nuevamente.',
                        });
                    })
                    .finally(() => {
                        sitWeb.value = '';
                        loaderExcel.classList.add('d-none');
                    });
            });
        });
        function sendForm() {
            return
        }
    </script>
</body>

</html>