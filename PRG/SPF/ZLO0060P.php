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
                    <span> Shopify / Sincronización</span>
                </li>
                <li class="breadcrumb-item active"><span>ZLO0060P</span></li>
            </ol>
        </nav>
    </div>
    </header>

        <div id="body-div" class="body flex-grow-3">
            <div class="card mb-5">
                <div class="card-header">
                    <h1 class="fs-4 mb-1 mt-2 text-center">Productos Shopify</h1>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label class="form-label" for="country">País</label>
                                <select id="country" class="form-select">
                                    <option value="">Seleccionar país</option>
                                    <option value="HN">Honduras</option>
                                    <option value="SV">El Salvador</option>
                                    <option value="GT">Guatemala</option>
                                    <option value="NI">Nicaragua</option>
                                    <option value="CR">Costa Rica</option>
                                    <option value="RD">Republica Dominicana</option>
                                    <option value="INT">Internacional</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label class="form-label" for="syncType">Tipo de Sincronización</label>
                                <select id="syncType" class="form-select">
                                    <option value="">Seleccionar tipo</option>
                                    <option value="1">Productos Completos</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-12 mt-2">
                            <div class="form-group">
                                <label class="form-label" for="productIds">Productos a Sincronizar</label>
                                <textarea 
                                    id="productIds" 
                                    class="form-control" 
                                    placeholder="Ingrese IDs de productos separados por coma (ej: PROD-001, PROD-002, PROD-003)"
                                    rows="3"
                                ></textarea>
                                <small>Deje vacío para sincronizar productos de ejemplo</small>
                            </div>
                        </div>
                        <div class="col-12 col-lg-12 mt-2">
                            <div class="button-group">
                                <button id="startBtn" class="btn btn-primary">
                                    <span class="btn-icon">▶</span>
                                    Iniciar Sincronización
                                </button>
                                <button id="stopBtn" class="btn btn-danger" style="display: none;">
                                    <span class="btn-icon">⏹</span>
                                    Detener Sincronización
                                </button>
                                <button id="clearBtn" class="btn btn-outline-info">
                                    <span class="btn-icon">🗑</span>
                                    Limpiar Logs
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-5">
                <div class="card-header terminal-header">
                    <h2>Terminal de Sincronización</h2>
                    <div style="position: absolute; right: 10px; top: 25px;">
                        <span id="logCount">0</span> entradas
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-lg-12">
                            <div class="card border-dark">
                                <div class="card-body terminal-content" id="terminalContent">
                                    <div class="terminal-placeholder">Esperando logs de sincronización...</div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="../../assets/js/jquery.flexselect.js"></script>
        <script>
            const logs = [];
            const status = "esperando";
            const cargando = false;
            const intervalo = null;
            const basePortalUrl =
                window.location.protocol === "https:"
                    ? "https://portal.lovable.com.hn"
                    : "http://172.16.15.20";
            $('#startBtn').on('click', () => iniciarSincronizacion());
            $("#stopBtn").on("click", () => detenerSincronizacion());
            $("#clearBtn").on("click", () => limpiarLogs());
            
            function iniciarSincronizacion() {
                limpiarLogs();
                console.log("startSync");

                const country = $("#country").val();
                const syncType = $("#syncType").val();
                const productIds = $("#productIds").val();

                // Validar que se hayan seleccionado los campos requeridos
                if (!country || !syncType) {
                    aniadirLog("Error: Debe seleccionar país y tipo de sincronización", "error");
                    return;
                }

                // Preparar los datos para enviar
                const datos = {
                    country: country,
                    syncType: syncType,
                    productIds: productIds || null
                };
                const eventSource = new EventSource(`${basePortalUrl}/api.lovablehn/v1/shopify/productsRT/${country}/get`);
                eventSource.onmessage = (event) => {

                    const data = JSON.parse(event.data);

                    if (data.products?.length > 0){
                        aniadirLog("Productos de shopify", "info");
                        for (const element of data.products) {
                            aniadirLog(JSON.stringify(element,null,2), "array");
                        }
                    } else{
                        aniadirLog(`➡️ ${JSON.stringify(data?.step)}`, "info");
                    }
                    
                    if (data.step === "done" || data.step === "Done") {
                        aniadirLog("✅ Sincronización completada", "success");
                        eventSource.close();
                    }
                    eventSource.onerror = (err) => {
                        aniadirLog("❌ Error en la conexión", "error");
                        eventSource.close();
                    };
                };
            }

            function detenerSincronizacion() {
                aniadirLog("Deteniendo sincronización...", "warning");
                $("#startBtn").prop('disabled', false);
                $("#stopBtn").hide();
                aniadirLog("Sincronización detenida", "warning");
            }

            function aniadirLog(mensaje, tipo) {
                const marcaTiempo = new Date().toLocaleTimeString("es-ES", {
                    hour12: false,
                    hour: "2-digit",
                    minute: "2-digit",
                    second: "2-digit",
                });

                const log = {
                    timestamp: marcaTiempo,
                    message: mensaje,
                    type: tipo
                };
                logs.push(log);

                cargarLogs();
                desplazarFondo();
                
            }

            function cargarLogs() {
                if (logs.length === 0) {
                    $("#terminalContent").html("<div  class='terminal-placeholder'>Esperando logs de sincronización...</div>");
                } else {
                    $("#terminalContent").html(
                        logs.map((log) => {
                            const content = log.type === "array"
                                ? `<pre class="log-message ${log.type}">${log.message}</pre>`
                                : `<span class="log-message ${log.type}">${log.message}</span>`;
                            return `
                <div class="log-entry p-1"  style="
  font-family: Consolas, 'Lucida Console', monospace;">
                    <span class="log-timestamp">[${log.timestamp}]</span>
                    ${content}
                </div>
                `;
                    }).join("")
                );
                }
                $("#logCount").text(logs.length);
            }


            function desplazarFondo() {
                const container = document.querySelector("#terminalContent")
                container.scrollTop = container.scrollHeight
            }

            function limpiarLogs() {
                logs.length = 0;
                $("#terminalContent").html("<div class='terminal-placeholder'>Esperando logs de sincronización...</div>");
                $("#logCount").text(0);
            }

        </script>

    </div>
    </div>
</body>

</html> 
