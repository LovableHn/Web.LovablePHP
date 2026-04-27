const basePortalUrl =
  window.location.protocol === "https:"
    ? "https://portal.lovable.com.hn"
    : "http://172.16.15.20";

// Variables por defecto para traer detalle genérico
let plan = 4;
let estado = 0;
let btnor = 0;
let inventarios = 3;
let clasificacion = 3;
let orden = 1;
let filtro = 3;
let repro = 3;
let formato = 0;

document.addEventListener("DOMContentLoaded", function () {
  console.log("DOMContentLoaded");

  // Cargar select de compañías. 
  const selectCompania = document.getElementById("selectCompania");
  fetch(`${basePortalUrl}/lovableAdmin/api/companias`)
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
      const list = Array.isArray(data) ? data : (data.data || []);
      selectCompania.innerHTML = "";
      list.forEach((cia) => {
        const opt = document.createElement("option");
        opt.value = cia.CODIGO;
        opt.textContent = `${cia.CODIGO} - ${cia.DESCRI}`;
        if (String(cia.CODIGO) === "1") opt.selected = true;
        selectCompania.appendChild(opt);
      });
    })
    .catch((err) => {
      console.error("Error cargando compañías:", err);
      selectCompania.innerHTML = '<option value="1">1 - (error)</option>';
    });

  const btnSearchEstilo = document.getElementById("btnSearchEstilo");
  const searchBoxEstilo = document.getElementById("searchBoxEstilo");

  if (btnSearchEstilo && searchBoxEstilo) {
    btnSearchEstilo.addEventListener("click", () => {
      let estilo = searchBoxEstilo.value.trim();
      if (estilo !== "") {
        openModalVentas(estilo);
      } else {
        Swal.fire({
          icon: "warning",
          title: "Estilo vacío",
          text: "Debe ingresar un estilo para buscar.",
        });
      }
    });

    searchBoxEstilo.addEventListener("keyup", function (event) {
      if (event.key === "Enter") {
        event.preventDefault();
        btnSearchEstilo.click();
      }
    });
  }
});

function openModalVentas(estilo) {
  var anoActual = new Date().getFullYear();
  var codcia = document.getElementById("selectCompania").value || 1;
  $("#lblEstilo").text(estilo);
  $("#lblEstilo").removeClass("text-danger").addClass("text-success");
  const tableResumenBody = $("#tableResumenBody");

  tableResumenBody.empty();
  tableResumenBody.append(
    '<tr><td colspan="4" class="text-center"><i class="fa-solid fa-spinner fa-spin"></i> Cargando resumen...</td></tr>'
  );

  // Ejecutar búsqueda de detalles simultáneamente
  chargeDetalles(anoActual, estilo, codcia);

  fetch(
    `${basePortalUrl}/API.LovablePHP/ZLO0063P/ListResumen/?ano=${anoActual}&estilo=${estilo}&codcia=${codcia}`
  )
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
      if (data.code == 200) {
        var options = "";
        for (let i = 0; i < data.data.length; i++) {
          options +=
            "<tr ondblclick='changeResumen(`" +
            data.data[i]["ANO"] +
            "`,`" +
            estilo +
            "`)'>";
          options += "<td class='text-end'>" + data.data[i]["ANO"] + "</td>";
          if (data.data[i]["INGRE"] != 0) {
            options +=
              "<td class='text-end'>" +
              (isNaN(parseFloat(data.data[i]["INGRE"])) ||
                parseFloat(data.data[i]["INGRE"]) == 0
                ? "&#160;"
                : parseFloat(data.data[i]["INGRE"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
              "</td>";
          } else {
            options += "<td></td>";
          }
          if (data.data[i]["VENDI"] != null) {
            options +=
              "<td class='text-end'>" +
              (isNaN(parseFloat(data.data[i]["VENDI"])) ||
                parseFloat(data.data[i]["VENDI"]) == 0
                ? "&#160;"
                : parseFloat(data.data[i]["VENDI"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
              "</td>";
          } else {
            options += "<td></td>";
          }
          options += "</tr>";
        }
        tableResumenBody.empty();
        tableResumenBody.append(options);
      } else {
        tableResumenBody.empty();
        tableResumenBody.append(
          '<tr><td colspan="4" class="text-center text-danger fw-bold">No se encontraron registros para este estilo</td></tr>'
        );
      }
    })
    .catch((error) => {
      console.error("Error al cargar datos de resumen:", error);
      tableResumenBody.empty();
      tableResumenBody.append(
        '<tr><td colspan="4" class="text-center text-danger fw-bold">Error al consultar el resumen</td></tr>'
      );
    });
}

function changeResumen(numano, estilo) {
  var codcia = document.getElementById("selectCompania").value || 1;
  chargeDetalles(numano, estilo, codcia);
}

function chargeDetalles(numano, estilo, codcia) {
  $("#currentYear").text(numano);
  $("#divTable").empty();
  $("#divTable").append(`
          <div id="loaderTable2" class="" style="position:fixed; z-index: 9999; width: 100%; ">
              <button class="btn btn-light position-absolute top-50 start-50 translate-middle p-4"
              style="z-index: 9999;" type="button" disabled>
              <i class="fa-solid fa-gear fa-spin" style="font-size:70px;"></i>
              </button>
          <div class="position-fixed top-0 start-0 w-100 h-100 bg-secondary bg-opacity-50 rounded"
          style="z-index: 9998;"></div>
          </div>
          <table id="myTableDetalles" class="table stripe table-hover "style="width:100%">
                          <thead>
                              <tr class="sticky-top bg-white" style="font-size:12px;">
                                  <th class="text-black text-center bg-white detaHead">MARCA</th>
                                  <th class="text-black text-center bg-white detaHead">ESTILO</th>
                                  <th class="text-black text-center bg-white detaHead">COLOR</th>
                                  <th class="text-black text-center bg-white detaHead">TALLA</th>
                                  <th class="text-black text-center bg-white detaHead">T/INV</th>
                                  <th class="text-black text-center">DOC.VEN.<br>AÑO/ACT</th>
                                  <th class="text-black text-center">PROM. MES<br>AÑO/ACT</th>
                                  <th class="text-black text-center">#MESES<br>AÑO/ACT</th>
                                  <th class="text-black text-center">PERDIDA. VTAS<br>AÑO/ACT</th>
                                  <th class="text-black text-center">PROM.PERDIDA VTAS<br>AÑO/ACT</th>
                                  <th class="text-black text-center">APARTADO VEND<br>AÑO/ACT</th>
                                  <th class="text-black text-center">INVENTARIO DISPONIBLE<br>AÑO/ACT</th>
                                  <th class="text-black text-center">V. ENERO</th>
                                  <th class="text-black text-center">V. FEBRERO</th>
                                  <th class="text-black text-center">V. MARZO</th>
                                  <th class="text-black text-center">V. ABRIL</th>
                                  <th class="text-black text-center">V. MAYO</th>
                                  <th class="text-black text-center">V. JUNIO</th>
                                  <th class="text-black text-center">V. JULIO                     </th>
                                  <th class="text-black text-center">V. AGOSTO                    </th>
                                  <th class="text-black text-center">V. SEPTIEMBRE           </th>
                                  <th class="text-black text-center">V. OCTUBRE              </th>
                                  <th class="text-black text-center">V. NOVIEMBRE              </th>
                                  <th class="text-black text-center">V. DICIEMBRE              </th>
                                  <th class="text-black text-center">P. VTAS.<br>ENERO       </th>
                                  <th class="text-black text-center">P. VTAS.<br>FEBRERO       </th>
                                  <th class="text-black text-center">P. VTAS.<br>MARZO       </th>
                                  <th class="text-black text-center">P. VTAS.<br>ABRIL       </th>
                                  <th class="text-black text-center">P. VTAS.<br>MAYO       </th>
                                  <th class="text-black text-center">P. VTAS.<br>JUNIO       </th>
                                  <th class="text-black text-center">P. VTAS.<br>JULIO       </th>
                                  <th class="text-black text-center">P. VTAS.<br>AGOSTO       </th>
                                  <th class="text-black text-center">P. VTAS.<br>SEPTIEMBRE       </th>
                                  <th class="text-black text-center">P. VTAS.<br>OCTUBRE       </th>
                                  <th class="text-black text-center">P. VTAS.<br>NOVIEMBRE       </th>
                                  <th class="text-black text-center">P. VTAS.<br>DICIEMBRE       </th>
                              </tr>
                          </thead>
                          <tbody id="myTableDetallesBody">
                          </tbody>
                      </table>`);

  let marcaStablished = "all";
  const myTableDetallesBody = $("#myTableDetallesBody");
  myTableDetallesBody.empty();
  var options = "";
  const url = `${basePortalUrl}/API.LovablePHP/ZLO0063P/ListDeta/?marca=${marcaStablished}&plan=${plan}&estado=${estado}&btnor=${btnor}&inventarios=${inventarios}&clasificacion=${clasificacion}&orden=${orden}&filtro=${filtro}&repro=${repro}&formato=${formato}&searchVal=${estilo}&ano=${numano}&codcia=${codcia}`;
  console.log(url);
  fetch(url)
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
      document.getElementById("loaderTable2").classList.add("d-none");
      if (data.code == 200) {
        for (let i = 0; i < data.data.length; i++) {
          if (data.data[i]["TIPINV"] == "TOTAL") {
            options += "<tr class='total-row'  style='font-size:12px;'>";
            options +=
              "<td class='gray-letters bg-white' style='width:55px !important;'>" +
              data.data[i]["MARCA"] +
              "</td>";
            options +=
              "<td class='gray-letters bg-white' style='width:55px !important;'>" +
              data.data[i]["ESTILO"] +
              "</td>";
          } else {
            options += "<tr style='font-size:12px;'>";
            options +=
              "<td class='bg-white' style='width:55px !important;'>" +
              data.data[i]["MARCA"] +
              "</td>";
            options +=
              "<td class='bg-white' style='width:55px !important;'>" +
              data.data[i]["ESTILO"] +
              "</td>";
          }
          options +=
            "<td class='bg-white' style='width:55px !important;'>" +
            data.data[i]["COLOR"] +
            "</td>";
          options +=
            "<td class='bg-white' style='width:55px !important;'>" +
            data.data[i]["TALLA"] +
            "</td>";
          options +=
            "<td class='bg-white' style='width:55px !important;'>" +
            data.data[i]["TIPINV"] +
            "</td>";
          options +=
            "<td class='text-end text-info'>" +
            (isNaN(parseFloat(data.data[i]["UNIVAA"])) ||
              parseFloat(data.data[i]["UNIVAA"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["UNIVAA"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-info'>" +
            (isNaN(parseFloat(data.data[i]["UPRMAC"])) ||
              parseFloat(data.data[i]["UPRMAC"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["UPRMAC"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options += "<td class='text-end'>" + data.data[i]["NUMMES"] + "</td>";
          options +=
            "<td class='text-end text-darkblue'>" +
            (isNaN(parseFloat(data.data[i]["UVENRE"])) ||
              parseFloat(data.data[i]["UVENRE"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["UVENRE"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-danger'>" +
            (isNaN(parseFloat(data.data[i]["UVNRPR"])) ||
              parseFloat(data.data[i]["UVNRPR"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["UVNRPR"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-violet'>" +
            (isNaN(parseFloat(data.data[i]["INVAPA"])) ||
              parseFloat(data.data[i]["INVAPA"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["INVAPA"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-success'>" +
            (isNaN(parseFloat(data.data[i]["INVPTE"])) ||
              parseFloat(data.data[i]["INVPTE"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["INVPTE"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V1"])) ||
              parseFloat(data.data[i]["V1"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V1"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V2"])) ||
              parseFloat(data.data[i]["V2"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V2"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V3"])) ||
              parseFloat(data.data[i]["V3"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V3"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V4"])) ||
              parseFloat(data.data[i]["V4"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V4"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V5"])) ||
              parseFloat(data.data[i]["V5"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V5"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V6"])) ||
              parseFloat(data.data[i]["V6"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V6"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V7"])) ||
              parseFloat(data.data[i]["V7"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V7"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V8"])) ||
              parseFloat(data.data[i]["V8"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V8"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V9"])) ||
              parseFloat(data.data[i]["V9"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V9"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V10"])) ||
              parseFloat(data.data[i]["V10"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V10"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V11"])) ||
              parseFloat(data.data[i]["V11"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V11"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end text-brown'>" +
            (isNaN(parseFloat(data.data[i]["V12"])) ||
              parseFloat(data.data[i]["V12"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["V12"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";

          // P. VTAS (P1 to P12)
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P1"])) ||
              parseFloat(data.data[i]["P1"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P1"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P2"])) ||
              parseFloat(data.data[i]["P2"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P2"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P3"])) ||
              parseFloat(data.data[i]["P3"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P3"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P4"])) ||
              parseFloat(data.data[i]["P4"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P4"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P5"])) ||
              parseFloat(data.data[i]["P5"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P5"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P6"])) ||
              parseFloat(data.data[i]["P6"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P6"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P7"])) ||
              parseFloat(data.data[i]["P7"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P7"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P8"])) ||
              parseFloat(data.data[i]["P8"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P8"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P9"])) ||
              parseFloat(data.data[i]["P9"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P9"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P10"])) ||
              parseFloat(data.data[i]["P10"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P10"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P11"])) ||
              parseFloat(data.data[i]["P11"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P11"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";
          options +=
            "<td class='text-end'>" +
            (isNaN(parseFloat(data.data[i]["P12"])) ||
              parseFloat(data.data[i]["P12"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["P12"]).toLocaleString("es-419", {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
              })) +
            "</td>";

          options += "</tr>";
        }
        myTableDetallesBody.empty();
        myTableDetallesBody.append(options);

        setTimeout(() => {
          $("#myTableDetalles").DataTable({
            autoWidth: false,
            fixedColumns: {
              left: 5,
            },
            scrollY: "300px",
            scrollCollapse: true,
            scrollX: true,
            paging: false,
            info: false,
            searching: false,
            ordering: false,
            colReorder: true,
          });
          const tooltipTriggerList = document.querySelectorAll(
            '[data-bs-toggle="tooltip"]'
          );
          const tooltipList = [...tooltipTriggerList].map(
            (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
          );
        }, 100);
      } else {
        myTableDetallesBody.empty();
        myTableDetallesBody.append(
          '<tr><td colspan="36" class="text-center text-danger fw-bold">No se encontraron detalles</td></tr>'
        );
      }
    })
    .catch((error) => {
      document.getElementById("loaderTable2").classList.add("d-none");
      console.error("Error al cargar detalles:", error);
      myTableDetallesBody.empty();
      myTableDetallesBody.append(
        '<tr><td colspan="36" class="text-center text-danger fw-bold">Error al consultar detalles.</td></tr>'
      );
    });
}
