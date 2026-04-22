let isDisabled = true;
let marca = 900;
let plan = 4;
let estado = 0;
let btnor = 0;
let inventarios = 1;
let clasificacion = 3;
let orden = 1;
let filtro = 3;
let repro = 3;
let formato = 0;
let searchVal = 0;
let visibleColumn = true;
let visibleColumn2 = true;
const extraColumns = [37, 38, 39, 40, 41];
let encabezados = [];
let columnDataValues = [];
let columnasExcel = [];
let columnasTable = [];
let columnsFixed = 0;
let columnsNoVisible = [];
let columnsConfig = [];
let totalUNIVAA = 0;
let totalVALVAA = 0;
let table = null;
let url = "";
const basePortalUrl =
  window.location.protocol === "https:"
    ? "https://portal.lovable.com.hn"
    : "http://172.16.15.20";
let marcaValue = "";
document.addEventListener("DOMContentLoaded", function () {
  $("#menuFilter").fadeOut("fast", function () {});
  $("#loaderScreen").fadeOut("fast", function () {});

  btnFilter.addEventListener("click", () => {
    $("#menuFilter").fadeToggle("slow", function () {});
  });
  btnExport.addEventListener("click", () => {
    var excelButton = table.buttons(".buttons-excel");
    excelButton.trigger();
  });
  btnSearch.addEventListener("click", () => {
    plan = document.getElementById("cbbPlan").value;
    document.getElementById("cbbEstad").value = 0;
    document
      .querySelectorAll('input[name="btnOrderValue"]')
      .forEach(function (radioButton) {
        radioButton.checked = false;
      });
    var selectedOrder = document.querySelector(
      'input[name="btnOrderValue"]:checked'
    );
    if (selectedOrder) {
      btnor = selectedOrder.value;
    } else {
      btnor = 0;
    }
    inventarios = document.querySelector(
      'input[name="rbInventarios"]:checked'
    ).value;
    clasificacion = document.querySelector(
      'input[name="rbClasificacion"]:checked'
    ).value;
    orden = document.querySelector('input[name="rbOrden"]:checked').value;
    filtro = document.querySelector('input[name="rbFiltro"]:checked').value;
    repro = document.querySelector('input[name="rbRepro"]:checked').value;
    formato = document.getElementById("cbbFormato").value;
    searchVal = searchBox.value;
    if (searchVal == "") {
      searchVal = 0;
    }
    refreshTable(
      marca,
      plan,
      estado,
      btnor,
      inventarios,
      clasificacion,
      orden,
      filtro,
      repro,
      formato,
      searchVal
    );
  });
  searchBox.addEventListener("keyup", function (event) {
    if (event.keyCode === 13) {
      event.preventDefault();
      btnSearch.click();
    }
  });

  dropdownButton.addEventListener("click", () => {
    $("#hiddenColumns li").css({
      "z-index": 1100,
    });
  });
  enableSelectBoxes(formato);

  document.getElementById("btn" + marca).checked = true;
  document.getElementById("rbInv" + inventarios).checked = true;
  document.getElementById("rbCla" + clasificacion).checked = true;
  document.getElementById("rbOrd" + orden).checked = true;
  document.getElementById("rbFil" + filtro).checked = true;
  document.getElementById("rbRep" + repro).checked = true;
  document.getElementById("cbbPlan").value = plan;
  document.getElementById("cbbFormato").value = formato;
  document.getElementById("cbbEstad").value = estado;
  setTimeout(() => {
    cbbMarca.value = marca;
  }, 1000);

  const handleChange = (event) => {
    plan = document.getElementById("cbbPlan").value;
    document.getElementById("cbbEstad").value = 0;
    document
      .querySelectorAll('input[name="btnOrderValue"]')
      .forEach(function (radioButton) {
        radioButton.checked = false;
      });
    var selectedOrder = document.querySelector(
      'input[name="btnOrderValue"]:checked'
    );
    if (selectedOrder) {
      btnor = selectedOrder.value;
    } else {
      btnor = 0;
    }
    inventarios = document.querySelector(
      'input[name="rbInventarios"]:checked'
    ).value;
    clasificacion = document.querySelector(
      'input[name="rbClasificacion"]:checked'
    ).value;
    orden = document.querySelector('input[name="rbOrden"]:checked').value;
    filtro = document.querySelector('input[name="rbFiltro"]:checked').value;
    repro = document.querySelector('input[name="rbRepro"]:checked').value;
    formato = document.getElementById("cbbFormato").value;
    refreshTable(
      marca,
      plan,
      estado,
      btnor,
      inventarios,
      clasificacion,
      orden,
      filtro,
      repro,
      formato,
      searchVal
    );
  };

  $('input[name="btnOrderValue"]').on("click", () => {
    if (formato == 0) {
      $("#menuFilter").fadeOut("fast", function () {});
      btnor = document.querySelector(
        'input[name="btnOrderValue"]:checked'
      ).value;
      estado = document.getElementById("cbbEstad").value;
      plan = document.getElementById("cbbPlan").value;
      inventarios = document.querySelector(
        'input[name="rbInventarios"]:checked'
      ).value;
      clasificacion = document.querySelector(
        'input[name="rbClasificacion"]:checked'
      ).value;
      orden = document.querySelector('input[name="rbOrden"]:checked').value;
      filtro = document.querySelector('input[name="rbFiltro"]:checked').value;
      repro = document.querySelector('input[name="rbRepro"]:checked').value;
      formato = document.getElementById("cbbFormato").value;
      if (estado == 0 || estado == null) {
        Swal.fire({
          icon: "error",
          title: "Campo vacío",
          text: "Seleccione un análisis estadístico",
        });
      } else {
        refreshTable(
          marca,
          plan,
          estado,
          btnor,
          inventarios,
          clasificacion,
          orden,
          filtro,
          repro,
          formato,
          searchVal
        );
      }
    } else {
      $("#lblOrder1").removeClass("btn-warning");
      $("#lblOrder2").removeClass("btn-warning");
      Swal.fire({
        icon: "error",
        title: "Formato incorrecto",
        text: "Se encuentra en un formato de reporte ya personalizado.",
      });
    }
  });

  const inputs = document.querySelectorAll(".btnMar");
  inputs.forEach((input) => {
    input.addEventListener("click", () => {
      var selectedOrder = document.querySelector(
        'input[name="btncols"]:checked'
      );
      if (selectedOrder) {
        marca = selectedOrder.value;
        cbbMarca.value = marca;
      } else {
        marca = 900;
      }
      $("#menuFilter").fadeOut("fast", function () {});
      searchBox.value = "";
      searchVal = 0;
      handleChange();
    });
  });
  cbbMarca.addEventListener("change", () => {
    marca = document.getElementById("cbbMarca").value;
    let selectedOrder = document.querySelector('input[name="btncols"]:checked');
    if (selectedOrder) {
      selectedOrder.checked = false;
    }
    $("#btn" + marca).prop("checked", true);
    $("#menuFilter").fadeOut("fast", function () {});
    searchBox.value = "";
    searchVal = 0;
    handleChange();
  });

  encabezados = [
    "N.",
    "MARCA",
    "ESTILO",
    "COLOR",
    "TALLA",
    "T/INV",
    "DOC. VEN. AÑO/ACT",
    "VAL. VEN. AÑO/ACT",
    "PROM. MES",
    "# MESES",
    "UND VTAS. MES/ANT",
    "PERDIDA. VTAS",
    "PROM. PERDIDA VTAS",
    "APARTADO VENDEDOR",
    "APARTADO VENTA X CATALOGO",
    "INVENTARIO DISPONBLE",
    "INVENTARIO PROCESO",
    "INVENTARIO CORTADO",
    "CORTE",
    "MESES INV ANTES MTP",
    "INV. MTP",
    "MESES INV",
    "PROGRAMA 1",
    "PROGRAMA 2",
    "PROGRAMA TOTAL",
    "LEAD TIME",
    "MESES PRG 12M",
    "PROM.MEN. 12M",
    "# MESES 12M",
    "MESES INV. 6M",
    "PROM. MEN. 6M",
    "# MESES 6M",
    "PROM X MES AÑO/ANT",
    "# MESES AÑO/ANT",
    "DOC. VEND. AÑO/ANT.",
    "VALOR VENDIDO AÑO/ANT",
    "CODIGO CATÁLOGO",
    "IMPORTADO",
    "DOC. TOTALES",
    "NUEVO INV.",
    "NUEVO BALANCE",
    "MAT. PRIMA EN ALMACEN",
  ];
  columnDataValues = [
    "ROWNUM",
    "MARCA",
    "ESTILO",
    "COLOR",
    "TALLA",
    "TIPINV",
    "UNIVAA",
    "VALVAA",
    "UPRMAC",
    "NUMMES",
    "DOCVAL",
    "UVENRE",
    "UVNRPR",
    "INVAPA",
    "APAVXC",
    "INVPTE",
    "INVPRO",
    "INVPR1",
    "INVCOR",
    "WUNIINV2",
    "INVMTP",
    "WUNIINV",
    "INVPG1",
    "INVPG2",
    "INVPGR",
    "LEATIE",
    "MESINV",
    "UPRM1A",
    "NUMME1",
    "MESIN6",
    "UPRM6A",
    "NUMME6",
    "UPRMAV",
    "NUMMEV",
    "DOCANT",
    "VALANT",
    "CODCAT",
    "IMPORT",
    "DOZTOT",
    "NUEINV",
    "BALANCE",
    "MATPRIMA",
  ];

  columnasTable = [
    1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21,
    22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40,
    41,
  ];
  columnasExcel = [
    1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21,
    22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40,
    41,
  ];
  visibleColumn = true;
  visibleColumn2 = true;
  let hiddenColumns = document.getElementById("hiddenColumns");
  for (let i = 5; i < columnasTable.length; i++) {
    let li = document.createElement("li");
    let a = document.createElement("a");
    a.className = "toggle-vis dropdown-item";
    a.id = "item-" + columnasTable[i];
    a.type = "button";
    a.setAttribute("data-column", columnasTable[i]);
    a.textContent = encabezados[columnasTable[i]];
    a.onclick = function (e) {
      e.stopPropagation();
      toggleItem("item-" + columnasTable[i]);
    };
    li.appendChild(a);
    hiddenColumns.appendChild(li);
  }
  var requestError = false;
  columnsFixed = 5;
  for (let i = 0; i < columnDataValues.length; i++) {
    switch (columnDataValues[i]) {
      case "ROWNUM":
        columnsConfig.push({
          data: columnDataValues[i],
          className: "bg-white text-transparent",
          orderable: false,
        });
        break;
      case "MARCA":
        columnsConfig.push({
          data: columnDataValues[i],
          className: "text-start bg-white",
          orderable: false,
        });
        break;
      case "ESTILO":
        columnsConfig.push({
          data: columnDataValues[i],
          className: "text-start bg-white",
          orderable: false,
          render: function (data) {
            return `<button onClick="photosByStyle(this)" class="btn btn-light p-0 m-0 fs-14 px-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Ver fotos del estilo">${data}</button>`;
          },
        });
        break;
      case "TIPINV":
        columnsConfig.push({
          data: columnDataValues[i],
          className: "text-center bg-white",
          orderable: false,
        });
        break;
      case "CODCAT":
        columnsConfig.push({
          data: columnDataValues[i],
          className: "text-center",
          orderable: false,
        });
        break;
      case "COLOR":
      case "TALLA":
        columnsConfig.push({
          data: columnDataValues[i],
          className: "text-end bg-white",
          orderable: false,
        });
        break;
      case "WUNIINV2":
      case "WUNIINV":
      case "VALANT":
        //SIN COLOR
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          className: "text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      case "NUMME1":
      case "NUMME6":
      case "NUMMEV":
        //SIN COLOR
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          className: "text-end",
          orderable: false,
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ ‎"
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 0,
                  maximumFractionDigits: 0,
                });
          },
        });
        break;
      case "UPRMAV":
      case "DOCANT":
        //COLOR CYAN
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          className: "text-info text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      case "UPRMAV":
      case "DOCANT":
        //COLOR CYAN
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          className: "text-info text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      case "MESINV":
      case "MESIN6":
        //COLOR AZUL OSCURO
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          className: "text-darkblue text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      case "UPRM1A":
      case "UPRM6A":
        //COLOR ROJO
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          className: "text-danger text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      case "APAVXC":
        //COLOR MORADO
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          className: "text-violet text-end",
          render: function (data) {
            const cantidad =
              isNaN(parseFloat(data)) || parseFloat(data) == 0
                ? 0
                : parseFloat(data).toLocaleString("es-419", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                  });
            return cantidad != 0
              ? `<button onClick="cantidadesByStyle(this,1,${cantidad},'Ventas por Catálogo')" class="btn btn-light p-0 m-0 fs-14 px-1" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Ver detalles de apartados">${cantidad}</button>`
              : " ";
          },
        });
        break;
      case "INVPTE":
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          className: "text-success text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      case "LEATIE":
        //COLOR VERDE
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          className: "text-success text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 0,
                  maximumFractionDigits: 0,
                });
          },
        });
        break;
      case "INVPRO":
      case "INVPR1":
        //COLOR VERDE CLARO
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          className: "text-violet text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      case "INVCOR":
      case "INVMTP":
      case "INVPGR":
      case "INVPG1":
      case "INVPG2":
        //COLOR NARANJA
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          className: "text-orange text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      //VISIBLE COLUMN 1:
      case "UNIVAA":
      case "UPRMAC":
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          visible: visibleColumn,
          className: "text-info text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      case "VALVAA":
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          visible: visibleColumn,
          className: "text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      case "NUMMES":
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          orderable: false,
          visible: visibleColumn,
          className: "text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 0,
                  maximumFractionDigits: 0,
                });
          },
        });
        break;
      case "DOCVAL":
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          visible: visibleColumn,
          className: "text-brown text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      case "INVAPA":
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          visible: visibleColumn,
          className: "text-violet text-end",
          render: function (data) {
            const cantidad =
              isNaN(parseFloat(data)) || parseFloat(data) == 0
                ? 0
                : parseFloat(data).toLocaleString("es-419", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                  });
            return cantidad != 0
              ? `<button onClick="cantidadesByStyle(this,0,${cantidad},'Vendedores')" class="btn btn-light p-0 m-0 fs-14 px-1" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Ver detalles de apartados">${cantidad}</button>`
              : " ";
          },
        });
        break;
      case "UVENRE":
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          visible: visibleColumn,
          className: "text-darkblue text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      case "UVNRPR":
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          visible: visibleColumn,
          className: "text-danger text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      //VISIBLE COLUMN 2:
      case "IMPORT":
        columnsConfig.push({
          data: columnDataValues[i],
          visible: visibleColumn2,
          className: "text-start",
        });
        break;
      case "DOZTOT":
      case "NUEINV":
      case "BALANCE":
      case "MATPRIMA":
        columnsConfig.push({
          data: columnDataValues[i],
          type: "num-fmt",
          visible: visibleColumn2,
          className: "text-end",
          render: function (data) {
            return isNaN(parseFloat(data)) || parseFloat(data) == 0
              ? "‎ "
              : parseFloat(data).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                });
          },
        });
        break;
      default:
        break;
    }
  }document.querySelectorAll("a.toggle-vis").forEach((el) => {
    el.addEventListener("click", function (e) {
      e.preventDefault();
      $("#loaderScreen").fadeIn("fast");
  
      setTimeout(() => {
        const columnIdx = e.target.getAttribute("data-column");
        const column = table.column(columnIdx);
        const headerText = $(this).text().split(" - ")[1];
        const headerText2 = $(this).text();
  
        // Obtener todas las celdas de la columna
        const cells = table.cells(null, columnIdx).nodes();
        const isCurrentlyVisible = !$(cells[0]).hasClass("d-none");
  
        // Lista de encabezados especiales
        const columnasEspeciales = new Set(["MARCA", "ESTILO", "COLOR", "TALLA", "T/INV"]);
        const esEspecial = columnasEspeciales.has(headerText) || columnasEspeciales.has(headerText2);
  
        // Actualizar lista de columnas ocultas y contador de columnas fijas
        const idx = columnsNoVisible.indexOf(columnIdx);
        if (!isCurrentlyVisible && idx === -1) {
          if (esEspecial) columnsFixed--;
          columnsNoVisible.push(columnIdx);
        } else if (isCurrentlyVisible && idx > -1) {
          if (esEspecial) columnsFixed++;
          columnsNoVisible.splice(idx, 1);
        }
        // Toggle celdas de la columna
        $(cells).toggleClass("d-none");

        // Toggle header exacto de la columna
        $(column.header()).toggleClass("d-none");
  
        // Guardar configuración
        setCookie("columnsVisible", columnsNoVisible, 1);
        $("#loaderScreen").fadeOut("fast");
      }, 200);
    });
  });
  
  chargeTable(
    marca,
    plan,
    estado,
    btnor,
    inventarios,
    clasificacion,
    orden,
    filtro,
    repro,
    formato,
    searchVal
  );
  for (let i = 0; i < extraColumns.length; i++) {
    let columnIdx = extraColumns[i];
    let column = table.column(columnIdx);
    column.visible(!column.visible());
    let headerText = $(this).text().split(" - ")[1];
    let headerText2 = $(this).text();
    const index = columnsNoVisible.indexOf(columnIdx);
    if (!column.visible() && index == -1) {
      if (!columnsNoVisible.includes(columnIdx)) {
        if (
          headerText == "MARCA" ||
          headerText == "ESTILO" ||
          headerText == "COLOR" ||
          headerText == "TALLA" ||
          headerText == "T/INV"
        ) {
          columnsFixed--;
        }
        columnsNoVisible.push(columnIdx);
      }
    } else {
      const index = columnsNoVisible.indexOf(columnIdx);
      if (index > -1) {
        if (
          headerText2 == "MARCA" ||
          headerText2 == "ESTILO" ||
          headerText2 == "COLOR" ||
          headerText2 == "TALLA" ||
          headerText2 == "T/INV"
        ) {
          columnsFixed++;
        }
        columnsNoVisible.splice(index, 1);
      }
    }
    toggleItem("item-" + extraColumns[i]);
  }
});

function disabledButtons(button) {
  switch (button) {
    case "Exportar":
      document.getElementById("dropdownButton").disabled = true;
      document.getElementById("btnFilter").disabled = true;
      document.getElementById("btnSearch").disabled = true;
      break;
    case "Filtrar":
      document.getElementById("dropdownButton").disabled = true;
      document.getElementById("btnExport").disabled = true;
      document.getElementById("btnSearch").disabled = true;
      break;
    case "Buscar":
      document.getElementById("dropdownButton").disabled = true;
      document.getElementById("btnExport").disabled = true;
      document.getElementById("btnFilter").disabled = true;
      break;
    case "Cargar":
      document.getElementById("dropdownButton").disabled = true;
      document.getElementById("btnSearch").disabled = true;
      document.getElementById("btnExport").disabled = true;
      document.getElementById("btnFilter").disabled = true;
      break;
    default:
      document.getElementById("btnFilter").disabled = true;
      document.getElementById("btnSearch").disabled = true;
      document.getElementById("btnExport").disabled = true;
      break;
  }
}

function enabledButtons() {
  document.getElementById("dropdownButton").disabled = false;
  document.getElementById("btnExport").disabled = false;
  document.getElementById("btnFilter").disabled = false;
  document.getElementById("btnSearch").disabled = false;
}

function chargeTable(
  marca,
  plan,
  estado,
  btnor,
  inventarios,
  clasificacion,
  orden,
  filtro,
  repro,
  formato,
  searchVal
) {
  //INICIO
  url = `${basePortalUrl}/API.LovablePHP/ZLO0013P/List/?marca=${marca}&plan=${plan}&estado=${estado}&btnor=${btnor}&inventarios=${inventarios}&clasificacion=${clasificacion}&orden=${orden}&filtro=${filtro}&repro=${repro}&formato=${formato}&searchVal=${searchVal}`;
  console.log(marca,
  plan,
  estado,
  btnor,
  inventarios,
  clasificacion,
  orden,
  filtro,
  repro,
  formato,
  searchVal);
  table = $("#myTablePlaneacion").DataTable({
    language: {
      url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
      loadingRecords: `Cargando datos...`,
    },
    fixedColumns: {
      left: columnsFixed,
    },
    autoWidth: false,
    scrollCollapse: true,
    pageLength: 1000,
    ajax: {
      url: url,
      type: "POST",
      beforeSend: function () {
        $("#loaderScreen").fadeIn("fast", function () {});
      },
      complete: function (xhr) {
        $("#loaderScreen").fadeOut("fast", function () {});
        enabledButtons();
        var registrosMismoEstilo = [];
        var table = $("#myTablePlaneacion").DataTable();
        table.rows().every(function (rowIdx, tableLoop, rowLoop) {
          var data = this.data();
          var rowNode = this.node();
          if (
            rowIdx < table.rows().count() - 1 &&
            data.TIPINV !== "TOTALM" &&
            data.TIPINV !== "TOTALC" &&
            data.TIPINV !== "TOTALE"
          ) {
            rowNode.classList.add("clickable-row");
            rowNode.setAttribute("data-marca", data.MARCA);
            rowNode.setAttribute("data-estilo", data.ESTILO); 
            registrosMismoEstilo.push(data);
          }
        });
        document
          .getElementById("myTablePlaneacion")
          .addEventListener("dblclick", function (event) {
            var target = event.target.closest(".clickable-row");
            if (target) {
              $("#loaderScreen").fadeIn("fast", function () {});
              marcaValue = target.getAttribute("data-marca");
              var estiloValue = target.getAttribute("data-estilo");
              var registrosFiltrados = registrosMismoEstilo.filter(function (
                registro
              ) {
                return (
                  registro.MARCA == marcaValue &&
                  registro.ESTILO == estiloValue
                );
              });
              openModalVentas(estiloValue, registrosFiltrados);
            }
          });
      },
      error: function (xhr, status, error) {
        console.error(error);
        requestError = true;
      },
    },
    columns: columnsConfig,
    ordering: false,
    dom: "<B'top'i>rt<'bottom'><'clear'>",
    paging: true,
    info: true,
    initComplete: function () {
      let column = table.column(0);
      column.visible(!column.visible());
      $("#divPagination").append($(".dataTables_paginate"));
      $("#divRows").append($(".dataTables_info"));
      setTimeout(() => {
        const tooltipTriggerList = document.querySelectorAll(
          '[data-bs-toggle="tooltip"]'
        );
        const tooltipList = [...tooltipTriggerList].map(
          (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
        );
      }, 1000);
    },
    buttons: [
      {
        extend: "excelHtml5",
        text: '<i class="fa-solid fa-file-excel me-1"></i><b>Enviar a Excel</b>',
        className: "d-none",
        title: "ReportePlaneacion",
        action: function (e, dt, button, config) {
          $("#loaderScreen").fadeIn("fast", function () {});
          disabledButtons();
          setTimeout(() => {
            $.fn.dataTable.ext.buttons.excelHtml5.action.call(
              this,
              e,
              dt,
              button,
              config
            );
            enabledButtons();
            $("#loaderScreen").fadeOut("fast", function () {});
          }, 200);
        },
        messageTop:
          $("#cbbFormato").val() != 0
            ? "Formato: " + $(".selected").text()
            : "Formato: Todos",
        exportOptions: {
          columns: columnasExcel,
          modifier: {
            search: "applied",
            order: "applied",
          },
          format: {
            body: function (data, row, column, node) {
              if ($(node).closest("tr").hasClass("d-none")) {
                return "NULL"; // Excluir filas vacías
              }
              return data;
            },
          },
          customizeData: function (data) {
            for (var i = data.body.length - 1; i >= 0; i--) {
              var row = data.body[i];
              if (row[1].includes("button")) {
                let buttonContent = row[1].match(
                  /<button[^>]*>(.*?)<\/button>/
                );
                if (buttonContent) {
                  row[1] = buttonContent[1];
                }
              }
              if (row[12].includes("button")) {
                let buttonContent = row[12].match(
                  /<button[^>]*>(.*?)<\/button>/
                );
                if (buttonContent) {
                  row[12] = buttonContent[1];
                }
              }
              if (row[13].includes("button")) {
                let buttonContent = row[13].match(
                  /<button[^>]*>(.*?)<\/button>/
                );
                if (buttonContent) {
                  row[13] = buttonContent[1];
                }
              }

              if (row[0] === "NULL") {
                data.body.splice(i, 1); // Eliminar filas marcadas como 'NULL'
              }
            }
          },
        },
        customize: function (xlsx) {
          var sheet = xlsx.xl.worksheets["sheet1.xml"];
          var sSh = xlsx.xl["styles.xml"];
          var lastXfIndex = $("cellXfs xf", sSh).length - 1;
          var lastFontIndex = $("fonts font", sSh).length - 1;
          var lastFillIndex = $("fills fill", sSh).length - 1;
          var i;
          var y;
          var f1 =
            '<font><sz val="11" /><name val="Calibri" /><color rgb="FF0000" /></font>'; // color rojo en la fuente
          var f2 =
            '<font><sz val="11" /><name val="Calibri" /><color rgb="007800" /></font>'; // color verde en la fuente
          var f3 =
            '<font><sz val="11" /><name val="Calibri" /><color rgb="00BBCD" /></font>'; // color cyan de la fuente
          var f4 =
            '<font><sz val="11" /><name val="Calibri" /><color rgb="7E5006" /></font>'; // color marrón de la fuente
          var f5 =
            '<font><sz val="11" /><name val="Calibri" /><color rgb="00377D" /></font>'; // color azul oscuro de la fuente
          var f6 =
            '<font><sz val="11" /><name val="Calibri" /><color rgb="0F8900" /></font>'; // color verde oscuro de la fuente
          var f7 =
            '<font><sz val="11" /><name val="Calibri" /><color rgb="C1C100" /></font>'; // color amarillo de la fuente
          var f8 =
            '<font><sz val="11" /><name val="Calibri" /><color rgb="FFB202" /></font>'; // color naranja de la fuente
          var f9 =
            '<font><sz val="11" /><name val="Calibri" /><color rgb="9F6CFF" /></font>'; // color morada de la fuente
          var fillRosa =
            '<fill><patternFill patternType="solid"><fgColor rgb="FFFFE1F1"/></patternFill></fill>';
          var fillAmarillo =
            '<fill><patternFill patternType="solid"><fgColor rgb="FFFFFF99"/></patternFill></fill>';
          var n1 = '<numFmt formatCode="##0%"   numFmtId="300"/>';
          var n2 = '<numFmt formatCode="#,##0.00"   numFmtId="200" />';

          var s1 =
            '<xf numFmtId="300" fontId="0" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyNumberFormat="1"/>';
          var s2 =
            '<xf numFmtId="0" fontId="2" fillId="2" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="center"/></xf>';
          var s3 =
            '<xf numFmtId="4" fontId="2" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyNumberFormat="1"/>';
          var s4 =
            '<xf numFmtId="0" fontId="2" fillId="2" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="center" wrapText="1"/></xf>';
          var s5 =
            '<xf  numFmtId="200" fontId="' +
            (lastFontIndex + 1) +
            '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s6 =
            '<xf  numFmtId="200" fontId="' +
            (lastFontIndex + 2) +
            '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s7 =
            '<xf  numFmtId="300" fontId="' +
            (lastFontIndex + 1) +
            '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s8 =
            '<xf  numFmtId="300" fontId="' +
            (lastFontIndex + 2) +
            '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s9 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 3) +
            '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s10 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 4) +
            '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s11 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 5) +
            '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s12 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 6) +
            '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s13 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 7) +
            '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s14 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 8) +
            '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s15 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 9) +
            '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';

          //MISMAS FUENTES FONDO ROSA
          var s16 =
            '<xf  numFmtId="200" fontId="' +
            (lastFontIndex + 1) +
            '" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s17 =
            '<xf  numFmtId="200" fontId="' +
            (lastFontIndex + 2) +
            '" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s18 =
            '<xf  numFmtId="300" fontId="' +
            (lastFontIndex + 1) +
            '" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s19 =
            '<xf  numFmtId="300" fontId="' +
            (lastFontIndex + 2) +
            '" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s20 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 3) +
            '" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s21 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 4) +
            '" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s22 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 5) +
            '" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s23 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 6) +
            '" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s24 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 7) +
            '" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s25 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 8) +
            '" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s26 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 9) +
            '" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          //MISMAS FUENTES FONDO AMARILLO
          var s29 =
            '<xf  numFmtId="200" fontId="' +
            (lastFontIndex + 1) +
            '" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s30 =
            '<xf  numFmtId="200" fontId="' +
            (lastFontIndex + 2) +
            '" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s31 =
            '<xf  numFmtId="300" fontId="' +
            (lastFontIndex + 1) +
            '" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s32 =
            '<xf  numFmtId="300" fontId="' +
            (lastFontIndex + 2) +
            '" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s33 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 3) +
            '" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s34 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 4) +
            '" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s35 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 5) +
            '" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s36 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 6) +
            '" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s37 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 7) +
            '" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s38 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 8) +
            '" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var s39 =
            '<xf numFmtId="0" fontId="' +
            (lastFontIndex + 9) +
            '" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';

          var xfRosa =
            '<xf numFmtId="0" fontId="0" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var xfAmarillo =
            '<xf numFmtId="0" fontId="0" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="right"/></xf>';
          var xfRosaChar =
            '<xf numFmtId="0" fontId="0" fillId="' +
            (lastFillIndex + 1) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="left"/></xf>';
          var xfAmarilloChar =
            '<xf numFmtId="0" fontId="0" fillId="' +
            (lastFillIndex + 2) +
            '" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1"><alignment horizontal="left"/></xf>';
          sSh.childNodes[0].childNodes[0].innerHTML += n1 + n2;
          sSh.childNodes[0].childNodes[1].innerHTML +=
            f1 + f2 + f3 + f4 + f5 + f6 + f7 + f8 + f9;
          sSh.childNodes[0].childNodes[2].innerHTML += fillRosa + fillAmarillo;
          sSh.childNodes[0].childNodes[5].innerHTML +=
            s1 +
            s2 +
            s3 +
            s4 +
            s5 +
            s6 +
            s7 +
            s8 +
            s9 +
            s10 +
            s11 +
            s12 +
            s13 +
            s14 +
            s15;
          //AGREGANDO FONDO ROSA
          sSh.childNodes[0].childNodes[5].innerHTML +=
            s16 +
            s17 +
            s18 +
            s19 +
            s20 +
            s21 +
            s22 +
            s23 +
            s24 +
            s25 +
            s26 +
            xfRosa;
          //AGREGANDO FONDO AMARILLO
          sSh.childNodes[0].childNodes[5].innerHTML +=
            s29 +
            s30 +
            s31 +
            s32 +
            s33 +
            s34 +
            s35 +
            s36 +
            s37 +
            s38 +
            s39 +
            xfAmarillo;
          //AGREGANDO FONDO ROSA A CARACTERES
          sSh.childNodes[0].childNodes[5].innerHTML +=
            xfRosaChar + xfAmarilloChar;
          var fourDecPlaces = lastXfIndex + 1;
          var greyBoldCentered = lastXfIndex + 2;
          var twoDecPlacesBold = lastXfIndex + 3;
          var greyBoldWrapText = lastXfIndex + 4;
          var textred1 = lastXfIndex + 5;
          var textgreen1 = lastXfIndex + 6;
          var textred2 = lastXfIndex + 7;
          var textgreen2 = lastXfIndex + 8;
          var textCyan = lastXfIndex + 9;
          var textBrown = lastXfIndex + 10;
          var textDarkblue = lastXfIndex + 11;
          var textDarkGreen = lastXfIndex + 12;
          var textYellow = lastXfIndex + 13;
          var textNaranja = lastXfIndex + 14;
          var textpurple = lastXfIndex + 15;
          //MISMAS FUENTES FONDO ROSA
          var textred1Rosa = lastXfIndex + 16;
          var textgreen1Rosa = lastXfIndex + 17;
          var textred2Rosa = lastXfIndex + 18;
          var textgreen2Rosa = lastXfIndex + 19;
          var textCyanRosa = lastXfIndex + 20;
          var textBrownRosa = lastXfIndex + 21;
          var textDarkblueRosa = lastXfIndex + 22;
          var textDarkGreenRosa = lastXfIndex + 23;
          var textYellowRosa = lastXfIndex + 24;
          var textNaranjaRosa = lastXfIndex + 25;
          var textpurpleRosa = lastXfIndex + 26;
          var bgPink = lastXfIndex + 27;
          //MISMAS FUENTES FONDO AMARILLO
          var textred1Amarillo = lastXfIndex + 28;
          var textgreen1Amarillo = lastXfIndex + 29;
          var textred2Amarillo = lastXfIndex + 30;
          var textgreen2Amarillo = lastXfIndex + 31;
          var textCyanAmarillo = lastXfIndex + 32;
          var textBrownAmarillo = lastXfIndex + 33;
          var textDarkblueAmarillo = lastXfIndex + 34;
          var textDarkGreenAmarillo = lastXfIndex + 35;
          var textYellowAmarillo = lastXfIndex + 36;
          var textNaranjaAmarillo = lastXfIndex + 37;
          var textpurpleAmarillo = lastXfIndex + 38;
          var bgYellow = lastXfIndex + 39;

          var bgPinkChar = lastXfIndex + 40;
          var bgYellowChar = lastXfIndex + 41;

          $("c[r=A1] t", sheet).text(
            "REPORTE DE PLANEACION AGREGADA DE OPERACIONES Y VENTAS"
          );
          $("row:eq(0) c", sheet).attr("s", greyBoldCentered);
          $("row:eq(1) c", sheet).attr("s", 7);
          $("row:eq(2) c", sheet).attr("s", 7);
          $("row", sheet).each(function (index) {
            var row = $(this);
            var cellA = $('c[r^="A"]', row);

            var cellE = $('c[r^="E"]', row);
            if (row.index() < 3) {
              return;
            }
            if (cellE.text().toString() == "NULL") {
              row.remove();
            }
            if (formato == 10) {
              $('c[r^="F"], c[r^="R"]', row).attr("s", textDarkblue);
              $('c[r^="G"]', row).attr("s", textDarkGreen);
              $('c[r^="H"], c[r^="I"]', row).attr("s", textYellow);
              $(
                'c[r^="J"], c[r^="L"], c[r^="N"], c[r^="O"], c[r^="P"]',
                row
              ).attr("s", textNaranja);
              $('c[r^="Q"]', row).attr("s", textgreen1);
              $('c[r^="S"], c[r^="V"]', row).attr("s", textred1);
              $('c[r^="X"], c[r^="Z"]', row).attr("s", textCyan);

              if (cellE.text() === "L") {
                if (
                  parseFloat($('c[r^="R"]', row).text()) <=
                    parseFloat($('c[r^="Q"]', row).text()) ||
                  parseFloat($('c[r^="U"]', row).text()) <=
                    parseFloat($('c[r^="Q"]', row).text()) ||
                  isNaN(parseFloat($('c[r^="U"]', row).text())) ||
                  isNaN(parseFloat($('c[r^="R"]', row).text()))
                ) {
                  if (!isNaN(parseFloat($('c[r^="AA"]', row).text()))) {
                    $('c[r^="F"], c[r^="R"]', row).attr("s", textDarkblueRosa);
                    $('c[r^="G"]', row).attr("s", textDarkGreenRosa);
                    $('c[r^="H"], c[r^="I"]', row).attr("s", textYellowRosa);
                    $(
                      'c[r^="J"], c[r^="L"], c[r^="N"], c[r^="O"], c[r^="P"]',
                      row
                    ).attr("s", textNaranjaRosa);
                    $('c[r^="Q"]', row).attr("s", textgreen1Rosa);
                    $('c[r^="S"], c[r^="V"]', row).attr("s", textred1Rosa);
                    $('c[r^="X"], c[r^="Z"]', row).attr("s", textCyanRosa);
                    $(
                      'c[r^="A"],c[r^="K"], c[r^="M"], c[r^="T"], c[r^="U"], c[r^="W"], c[r^="Y"], c[r^="AA"]',
                      row
                    ).attr("s", bgPink);
                    $('c[r^="B"],c[r^="C"], c[r^="D"], c[r^="E"]', row).attr(
                      "s",
                      bgPinkChar
                    );
                  }
                } else {
                  if (
                    parseFloat($('c[r^="R"]', row).text()) <=
                      parseFloat($('c[r^="Q"]', row).text()) + 1 ||
                    parseFloat($('c[r^="U"]', row).text()) <=
                      parseFloat($('c[r^="Q"]', row).text()) + 1
                  ) {
                    $('c[r^="F"], c[r^="R"]', row).attr(
                      "s",
                      textDarkblueAmarillo
                    );
                    $('c[r^="G"]', row).attr("s", textDarkGreenAmarillo);
                    $('c[r^="H"], c[r^="I"]', row).attr(
                      "s",
                      textYellowAmarillo
                    );
                    $(
                      'c[r^="J"], c[r^="L"], c[r^="N"], c[r^="O"], c[r^="P"]',
                      row
                    ).attr("s", textNaranjaAmarillo);
                    $('c[r^="Q"]', row).attr("s", textgreen1Amarillo);
                    $('c[r^="S"], c[r^="V"]', row).attr("s", textred1Amarillo);
                    $('c[r^="X"], c[r^="Z"]', row).attr("s", textCyanAmarillo);
                    $(
                      'c[r^="A"],c[r^="K"], c[r^="M"], c[r^="T"], c[r^="U"], c[r^="W"], c[r^="Y"], c[r^="AA"]',
                      row
                    ).attr("s", bgYellow);
                    $(' c[r^="B"],c[r^="C"], c[r^="D"], c[r^="E"]', row).attr(
                      "s",
                      bgYellowChar
                    );
                  }
                }
              }
            } else {
              $('c[r^="F"], c[r^="H"], c[r^="AF"], c[r^="AH"]', row).attr(
                "s",
                textCyan
              );
              $('c[r^="L"], c[r^="AA"], c[r^="AD"]', row).attr("s", textred1);
              $('c[r^="J"]', row).attr("s", textBrown);
              $('c[r^="Y"]', row).attr("s", textgreen1);
              $('c[r^="K"], c[r^="M"], c[r^="N"], c[r^="Z"]', row).attr(
                "s",
                textDarkblue
              );
              $('c[r^="M"], c[r^="N"]', row).attr("s", textpurple);
              $('c[r^="O"]', row).attr("s", textDarkGreen);
              $('c[r^="P"], c[r^="Q"], c[r^="V"]', row).attr("s", textYellow);
              $(
                'c[r^="R"], c[r^="T"], c[r^="V"], c[r^="W"], c[r^="X"]',
                row
              ).attr("s", textNaranja);
              if (cellE.text() === "L") {
                if (
                  parseFloat($('c[r^="Z"]', row).text()) <=
                    parseFloat($('c[r^="Y"]', row).text()) ||
                  parseFloat($('c[r^="AC"]', row).text()) <=
                    parseFloat($('c[r^="Y"]', row).text()) ||
                  isNaN(parseFloat($('c[r^="AC"]', row).text())) ||
                  isNaN(parseFloat($('c[r^="Z"]', row).text()))
                ) {
                  if (!isNaN(parseFloat($('c[r^="AA"]', row).text()))) {
                    $('c[r^="F"], c[r^="H"], c[r^="AF"], c[r^="AH"]', row).attr(
                      "s",
                      textCyanRosa
                    );
                    $('c[r^="L"], c[r^="AA"], c[r^="AD"]', row).attr(
                      "s",
                      textred1Rosa
                    );
                    $('c[r^="J"]', row).attr("s", textBrownRosa);
                    $('c[r^="Y"]', row).attr("s", textgreen1Rosa);
                    $('c[r^="K"], c[r^="M"], c[r^="N"], c[r^="Z"]', row).attr(
                      "s",
                      textDarkblueRosa
                    );
                    $('c[r^="M"], c[r^="N"]', row).attr("s", textpurpleRosa);
                    $('c[r^="O"]', row).attr("s", textDarkGreenRosa);
                    $('c[r^="P"], c[r^="Q"], c[r^="V"]', row).attr(
                      "s",
                      textYellowRosa
                    );
                    $(
                      'c[r^="R"], c[r^="T"], c[r^="V"], c[r^="W"], c[r^="X"]',
                      row
                    ).attr("s", textNaranjaRosa);
                    $(
                      'c[r^="A"], c[r^="G"], c[r^="I"], c[r^="S"], c[r^="U"], c[r^="AB"], c[r^="AC"], c[r^="AE"], c[r^="AG"], c[r^="AI"],c[r^="AJ"],c[r^="AO"]',
                      row
                    ).attr("s", bgPink);
                    $(
                      'c[r^="B"],c[r^="C"], c[r^="D"], c[r^="E"], c[r^="AJ"],c[r^="AO"]',
                      row
                    ).attr("s", bgPinkChar);
                  }
                } else {
                  if (
                    parseFloat($('c[r^="Z"]', row).text()) <=
                      parseFloat($('c[r^="Y"]', row).text()) + 1 ||
                    parseFloat($('c[r^="AC"]', row).text()) <=
                      parseFloat($('c[r^="Y"]', row).text()) + 1
                  ) {
                    $('c[r^="Y"]', row).attr("s", textgreen1Amarillo);
                    $('c[r^="L"], c[r^="AA"], c[r^="AD"]', row).attr(
                      "s",
                      textred1Amarillo
                    );
                    $('c[r^="F"], c[r^="H"], c[r^="AF"], c[r^="AH"]', row).attr(
                      "s",
                      textCyanAmarillo
                    );
                    $('c[r^="J"]', row).attr("s", textBrownAmarillo);
                    $('c[r^="K"], c[r^="M"], c[r^="N"], c[r^="Z"]', row).attr(
                      "s",
                      textDarkblueAmarillo
                    );
                    $('c[r^="M"], c[r^="N"]', row).attr(
                      "s",
                      textpurpleAmarillo
                    );
                    $('c[r^="O"]', row).attr("s", textDarkGreenAmarillo);
                    $('c[r^="P"], c[r^="Q"], c[r^="V"]', row).attr(
                      "s",
                      textYellowAmarillo
                    );
                    $(
                      'c[r^="R"], c[r^="T"], c[r^="V"], c[r^="W"], c[r^="X"]',
                      row
                    ).attr("s", textNaranjaAmarillo);
                    $(
                      'c[r^="A"], c[r^="B"], c[r^="E"], c[r^="G"], c[r^="I"], c[r^="S"], c[r^="U"], c[r^="AB"], c[r^="AC"], c[r^="AE"], c[r^="AG"], c[r^="AI"],c[r^="AJ"],c[r^="AO"]',
                      row
                    ).attr("s", bgYellow);
                    $(
                      'c[r^="B"],c[r^="C"], c[r^="D"], c[r^="E"], c[r^="AJ"],c[r^="AO"]',
                      row
                    ).attr("s", bgYellowChar);
                  }
                }
              }
            }
            //TOTALES
            if (
              cellE.text() === "TOTAL" ||
              cellE.text() === "TOTALM" ||
              cellE.text() === "TOTALE" ||
              cellE.text() === "TOTALC"
            ) {
              $(
                'c[r^="B"], c[r^="C"], c[r^="D"], c[r^="E"],c[r^="AJ"]',
                row
              ).text("");
              $(
                'c[r^="A"], c[r^="B"], c[r^="C"], c[r^="D"], c[r^="E"], c[r^="F"], c[r^="G"], c[r^="H"], c[r^="I"], c[r^="J"], c[r^="K"], c[r^="L"], c[r^="M"], c[r^="N"], c[r^="O"], c[r^="P"], c[r^="Q"], c[r^="R"], c[r^="S"], c[r^="T"], c[r^="U"], c[r^="V"], c[r^="W"], c[r^="X"], c[r^="Y"], c[r^="Z"], c[r^="AA"], c[r^="AB"], c[r^="AC"], c[r^="AD"], c[r^="AE"], c[r^="AF"], c[r^="AG"]',
                row
              ).attr("s", 7);
            }
          });
          var tagName = sSh.getElementsByTagName("sz");
          for (i = 0; i < tagName.length; i++) {
            tagName[i].setAttribute("val", "13");
          }
          if (formato == 10) {
            var table = $("#myTablePlaneacion").DataTable();
            var col = $("col", sheet);
            table.columns().every(function (index) {
              var column = this;
              console.log('segundo')
              if (!column.visible()) {
                var headerText = $(column.header()).text();
                if (index > 13 && index < 36) {
                  var colIndex = 0;
                  encabezados.forEach(function (item, index) {
                    if (item == headerText) {
                      colIndex = index;
                    }
                  });
                  $(col[colIndex - 9]).attr("width", 0);
                }
              }
            });
          } else {
            var table = $("#myTablePlaneacion").DataTable();
            var col = $("col", sheet);
            table.columns().every(function (index) {
              var column = this;
              if (!column.visible()) {
                if (index < 41 && index > 0) {
                  $(col[index - 1]).attr("width", 0);
                }
              }
            });
          }
        },
      },
    ],
    rowCallback: function (row, data) {
      if (
        data.TIPINV === "TOTAL" ||
        data.TIPINV === "TOTALM" ||
        data.TIPINV === "TOTALC" ||
        data.TIPINV === "TOTALE"
      ) {
        row.classList.add("total-row");
        row
          .querySelectorAll("td:nth-child(2), td:nth-child(3), td:nth-child(5)")
          .forEach((td) => {
            td.classList.add("gray-letters");
          });
      } else {
        if (data.TIPINV === "L") {
          if (parseFloat(data.UPRM1A) > 0) {
            if (
              parseFloat(data.MESINV) <= parseFloat(data.LEATIE) ||
              parseFloat(data.MESIN6) <= parseFloat(data.LEATIE) ||
              isNaN(parseFloat(data.MESIN6)) ||
              isNaN(parseFloat(data.MESINV))
            ) {
              if (!isNaN(parseFloat(data.MESINV))) {
                row.classList.add("bg-pink");
              }
            } else {
              if (
                parseFloat(data.MESINV) <= parseFloat(data.LEATIE) + 1 ||
                parseFloat(data.MESIN6) <= parseFloat(data.LEATIE) + 1
              ) {
                if (!isNaN(parseFloat(data.MESINV))) {
                  row.classList.add("bg-yellow");
                }
              }
            }
          }
        }
        if (data.UNIVAA !== "") {
          totalUNIVAA += parseFloat(data.UNIVAA);
        }
        if (data.VALVAA !== "") {
          totalVALVAA += parseFloat(data.VALVAA);
        }
      }
    },
  });
}

function refreshTable(
  marca,
  plan,
  estado,
  btnor,
  inventarios,
  clasificacion,
  orden,
  filtro,
  repro,
  formato,
  searchVal
) {
  $("#menuFilter").fadeOut("fast", function () {});
  $("#loaderScreen").fadeIn("fast", function () {});
  $("#lblOrder1").removeClass("btn-warning");
  $("#lblOrder2").removeClass("btn-warning");
  setTimeout(() => {
    url = `/API.LovablePHP/ZLO0013P/List/?marca=${marca}&plan=${plan}&estado=${estado}&btnor=${btnor}&inventarios=${inventarios}&clasificacion=${clasificacion}&orden=${orden}&filtro=${filtro}&repro=${repro}&formato=${formato}&searchVal=${searchVal}`;
    table.ajax.url(url).load();
    if (formato == 20) {
      for (let i = 0; i < extraColumns.length; i++) {
        let columnIdx = extraColumns[i];
        let column = table.column(columnIdx);
        column.visible(true);
        let element = document.getElementById("item-" + extraColumns[i]);
        element.classList.remove("active");
        element.textContent = element.textContent.replace("👁 OCULTO - ", "");
      }
    } else {
      for (let i = 0; i < extraColumns.length; i++) {
        let columnIdx = extraColumns[i];
        let column = table.column(columnIdx);
        column.visible(false);
        let element = document.getElementById("item-" + extraColumns[i]);
        element.classList.add("active");
        element.textContent = element.textContent.replace("👁 OCULTO - ", "");
        element.textContent = "👁 OCULTO - " + element.textContent;
      }
    }
    $("#lblOrder" + btnor).addClass("btn-warning");
    setTimeout(() => {
      const tooltipTriggerList = document.querySelectorAll(
        '[data-bs-toggle="tooltip"]'
      );
      const tooltipList = [...tooltipTriggerList].map(
        (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
      );
    }, 1000);
  }, 200);
}

// Función para alternar la visibilidad de un elemento
function toggleItem(id) {
  let element = document.getElementById(id);
  if (element) {
    element.classList.toggle("active");
    if (element.classList.contains("active")) {
      element.textContent = "👁 OCULTO - " + element.textContent;
    } else {
      element.textContent = element.textContent.replace("👁 OCULTO - ", "");
    }
  }
}

function enableSelectBoxes(valorDeseado) {
  // Iterar sobre todas las cajas de selección
  document.querySelectorAll("div.selectBox").forEach(function (selectBox) {
    // Añadir evento de click a las flechas y opciones seleccionadas
    selectBox
      .querySelectorAll("span.selected, span.selectArrow")
      .forEach(function (span) {
        span.addEventListener("click", function () {
          let optionsDiv = this.parentNode.querySelector("div.selectOptions");
          // Si las opciones están ocultas, mostrarlas. Si no, ocultarlas.
          if (
            optionsDiv.style.display === "none" ||
            optionsDiv.style.display === ""
          ) {
            optionsDiv.style.display = "block";
          } else {
            optionsDiv.style.display = "none";
          }
        });
      });
    // Buscar la opción con el valor deseado
    let spanEncontrado = selectBox.querySelector(
      'span.selectOption[value="' + valorDeseado + '"]'
    );
    if (spanEncontrado) {
      // Si se encuentra la opción, seleccionarla
      selectBox.querySelector("span.selected").innerHTML =
        spanEncontrado.innerHTML;
      selectBox.setAttribute("value", spanEncontrado.getAttribute("value"));
    } else {
      // Si no se encuentra la opción, seleccionar la primera opción
      let firstOption = selectBox.querySelector(
        "div.selectOptions span.selectOption"
      );
      selectBox.querySelector("span.selected").innerHTML =
        firstOption.innerHTML;
      selectBox.setAttribute("value", firstOption.getAttribute("value"));
    }

    // Añadir evento de click a las opciones
    selectBox.querySelectorAll("span.selectOption").forEach(function (span) {
      span.addEventListener("click", function () {
        // Al hacer click en una opción, seleccionarla y ocultar las demás opciones
        this.parentNode.style.display = "none";
        this.closest("div.selectBox").setAttribute(
          "value",
          this.getAttribute("value")
        );
        this.parentNode.parentNode.querySelector("span.selected").innerHTML =
          this.innerHTML;
        document.getElementById("cbbFormato").value =
          this.getAttribute("value");
      });
    });
  });
}

function openModalVentas(estilo, data) {
  var anoActual = new Date().getFullYear();
  $("#lblEstilo").text(estilo);
  const tableResumenBody = $("#tableResumenBody");
  
  let isModalOpen = false;
  const checkOpenModal = () => {
    if (!isModalOpen) {
      isModalOpen = true;
      $("#loaderScreen").fadeOut("fast", function () {});
      $("#ventasModal").modal("show");
    }
  };

  tableResumenBody.empty();
  tableResumenBody.append('<tr><td colspan="4" class="text-center"><i class="fa-solid fa-spinner fa-spin"></i> Cargando resumen...</td></tr>');

  // Ejecutar búsqueda de detalles simultáneamente
  chargeDetalles(anoActual, estilo).then(() => {
    checkOpenModal();
  }).catch(() => { checkOpenModal(); });

  fetch(
    `/API.LovablePHP/ZLO0013P/ListResumen/?ano=${anoActual}&estilo=${estilo}`
  )
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
      if (data.code == 200) {
        var options;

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
          if (data.data[i]["PERDI"] != null) {
            options +=
              "<td class='text-end'>" +
              (isNaN(parseFloat(data.data[i]["PERDI"])) ||
              parseFloat(data.data[i]["PERDI"]) == 0
                ? "&#160;"
                : parseFloat(data.data[i]["PERDI"]).toLocaleString("es-419", {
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
          '<tr><td colspan="4" class="text-center">No se encontraron registros</td></tr>'
        );
      }
    })
    .then(() => {
      checkOpenModal();
    })
    .catch((error) => {
      console.error("Error al cargar datos del modal:", error);
      tableResumenBody.empty();
      tableResumenBody.append('<tr><td colspan="4" class="text-center">Error al cargar registros</td></tr>');
      checkOpenModal();
    });
}
function closeModal() {
  $("#ventasModal").modal("hide");
}
function changeResumen(numano, estilo) {
  document.getElementById("loaderTable2").classList.remove("d-none");
  setTimeout(() => {
    chargeDetalles(numano, estilo);
    document.getElementById("loaderTable2").classList.add("d-none");
  }, 400);
}
function chargeDetalles(numano, estilo) {
  console.log(1)
  $("#currentYear").text(numano);
  $("#divTable").empty();
  $("#divTable").append(`
          <div id="loaderTable2" class="" style="position:fixed; z-index: 9999; width: 100%; ">
              <button class="btn btn-light position-absolute top-50 start-50 translate-middle p-4"
              style="z-index: 9999;" type="button" disabled>
              <i class="fa-solid fa-gear fa-spin" style="font-size:70px;"></i>
              </button>
          <div class="position-fixed  top-0 start-0 w-100 h-100 bg-secondary bg-opacity-50 rounded"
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
  let marcaStablished = marcaValue == "" ? marca : marcaValue;
  const myTableDetallesBody = $("#myTableDetallesBody");
  myTableDetallesBody.empty();
  var options = "";
  return fetch(
    `/API.LovablePHP/ZLO0013P/ListDeta/?marca=${marcaStablished}&plan=${plan}&estado=${estado}&btnor=${btnor}&inventarios=${inventarios}&clasificacion=${clasificacion}&orden=${orden}&filtro=${filtro}&repro=${repro}&formato=${formato}&searchVal=${estilo}&ano=${numano}`
  )
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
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
            "<td class='text-end text-brown '>" +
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
          options +=
            "<td class='text-end text-danger '>" +
            (isNaN(parseFloat(data.data[i]["PV1"])) ||
            parseFloat(data.data[i]["PV1"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV1"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options +=
            "<td class='text-end text-danger'>" +
            (isNaN(parseFloat(data.data[i]["PV2"])) ||
            parseFloat(data.data[i]["PV2"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV2"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options +=
            "<td class='text-end text-danger'>" +
            (isNaN(parseFloat(data.data[i]["PV3"])) ||
            parseFloat(data.data[i]["PV3"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV3"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options +=
            "<td class='text-end text-danger'>" +
            (isNaN(parseFloat(data.data[i]["PV4"])) ||
            parseFloat(data.data[i]["PV4"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV4"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options +=
            "<td class='text-end text-danger'>" +
            (isNaN(parseFloat(data.data[i]["PV5"])) ||
            parseFloat(data.data[i]["PV5"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV5"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options +=
            "<td class='text-end text-danger'>" +
            (isNaN(parseFloat(data.data[i]["PV6"])) ||
            parseFloat(data.data[i]["PV6"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV6"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options +=
            "<td class='text-end text-danger '>" +
            (isNaN(parseFloat(data.data[i]["PV7"])) ||
            parseFloat(data.data[i]["PV7"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV7"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options +=
            "<td class='text-end text-danger'>" +
            (isNaN(parseFloat(data.data[i]["PV8"])) ||
            parseFloat(data.data[i]["PV8"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV8"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options +=
            "<td class='text-end text-danger'>" +
            (isNaN(parseFloat(data.data[i]["PV9"])) ||
            parseFloat(data.data[i]["PV9"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV9"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options +=
            "<td class='text-end text-danger'>" +
            (isNaN(parseFloat(data.data[i]["PV10"])) ||
            parseFloat(data.data[i]["PV10"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV10"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options +=
            "<td class='text-end text-danger'>" +
            (isNaN(parseFloat(data.data[i]["PV11"])) ||
            parseFloat(data.data[i]["PV11"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV11"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options +=
            "<td class='text-end text-danger'>" +
            (isNaN(parseFloat(data.data[i]["PV12"])) ||
            parseFloat(data.data[i]["PV12"]) == 0
              ? "&#160;"
              : parseFloat(data.data[i]["PV12"]).toLocaleString("es-419", {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2,
                })) +
            "</td>";
          options += "</tr>";
        }
      }
    })
    .then(() => {
      if ($.fn.dataTable.isDataTable("#myTableDetalles")) {
        $("#myTableDetalles").DataTable().clear().destroy();
      }
      myTableDetallesBody.append(options);
      $("#myTableDetalles").DataTable({
        language: {
          url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
        },
        fixedColumns: {
          left: 5,
        },
        buttons: [
          {
            extend: "excelHtml5",
            text: '<i class="fa-solid fa-file-excel me-1"></i><b>Enviar a Excel</b>',
            className: "btn btn-success text-light fs-6 mb-2 text-center",
            title: estilo + "-detalle" + numano,
            action: function (e, dt, button, config) {
              setTimeout(() => {
                $.fn.dataTable.ext.buttons.excelHtml5.action.call(
                  this,
                  e,
                  dt,
                  button,
                  config
                );
              }, 200);
            },
            messageTop: " ",
            exportOptions: {
              modifier: {
                search: "applied",
                order: "applied",
              },
              format: {
                body: function (data, row, column, node) {
                  // Puedes realizar aquí alguna manipulación de datos si es necesario
                  if ($(node).closest("tr").hasClass("d-none")) {
                    return "NULL"; // Excluir filas vacías
                  }
                  return data;
                },
              },
              customizeData: function (data) {
                for (var i = data.body.length - 1; i >= 0; i--) {
                  var row = data.body[i];
                  var excludeRow = false;
                  if (row[0] === "NULL") {
                    excludeRow = true;
                  }
                  if (excludeRow) {
                    data.body.splice(i, 1);
                  }
                }
              },
            },
            customize: function (xlsx) {
              var sheet = xlsx.xl.worksheets["sheet1.xml"];
              var sSh = xlsx.xl["styles.xml"];
              var lastXfIndex = $("cellXfs xf", sSh).length - 1;
              var lastFontIndex = $("fonts font", sSh).length - 1;
              var i;
              var y;
              var f1 =
                "<font>" +
                '<sz val="11" />' +
                '<name val="Calibri" />' +
                '<color rgb="FF0000" />' + // color rojo en la fuente
                "</font>";
              var f2 =
                "<font>" +
                '<sz val="11" />' +
                '<name val="Calibri" />' +
                '<color rgb="007800" />' + // color verde en la fuente
                "</font>";
              var f3 =
                "<font>" +
                '<sz val="11" />' +
                '<name val="Calibri" />' +
                '<color rgb="00BBCD" />' + // color cyan de la fuente
                "</font>";
              var f4 =
                "<font>" +
                '<sz val="11" />' +
                '<name val="Calibri" />' +
                '<color rgb="7E5006" />' + // color cyan de la fuente
                "</font>";
              var f5 =
                "<font>" +
                '<sz val="11" />' +
                '<name val="Calibri" />' +
                '<color rgb="00377D" />' + // color azul oscuro de la fuente
                "</font>";
              var f6 =
                "<font>" +
                '<sz val="11" />' +
                '<name val="Calibri" />' +
                '<color rgb="0F8900" />' + // color verde oscuro de la fuente
                "</font>";
              var f7 =
                "<font>" +
                '<sz val="11" />' +
                '<name val="Calibri" />' +
                '<color rgb="C1C100" />' + // color amarillo de la fuente
                "</font>";
              var f8 =
                "<font>" +
                '<sz val="11" />' +
                '<name val="Calibri" />' +
                '<color rgb="FFB202" />' + // color naranja de la fuente
                "</font>";
              var f9 =
                "<font>" +
                '<sz val="11" />' +
                '<name val="Calibri" />' +
                '<color rgb="9F6CFF" />' + // color morada de la fuente
                "</font>";
              var n1 = '<numFmt formatCode="##0%"   numFmtId="300"/>';
              var n2 = '<numFmt formatCode="#,##0.00"   numFmtId="200" />';
              var s1 =
                '<xf numFmtId="300" fontId="0" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyNumberFormat="1"/>';
              var s2 =
                '<xf numFmtId="0" fontId="2" fillId="2" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="center"/></xf>';
              var s3 =
                '<xf numFmtId="4" fontId="2" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyNumberFormat="1"/>';
              var s4 =
                '<xf numFmtId="0" fontId="2" fillId="2" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="center" wrapText="1"/></xf>';
              var s5 =
                '<xf  numFmtId="200" fontId="' +
                (lastFontIndex + 1) +
                '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="right"/></xf>';
              var s6 =
                '<xf  numFmtId="200" fontId="' +
                (lastFontIndex + 2) +
                '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="right"/></xf>';
              var s7 =
                '<xf  numFmtId="300" fontId="' +
                (lastFontIndex + 1) +
                '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="right"/></xf>';
              var s8 =
                '<xf  numFmtId="300" fontId="' +
                (lastFontIndex + 2) +
                '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="right"/></xf>';
              var s9 =
                '<xf numFmtId="0" fontId="' +
                (lastFontIndex + 3) +
                '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="right"/></xf>';
              var s10 =
                '<xf numFmtId="0" fontId="' +
                (lastFontIndex + 4) +
                '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="right"/></xf>';
              var s11 =
                '<xf numFmtId="0" fontId="' +
                (lastFontIndex + 5) +
                '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="right"/></xf>';
              var s12 =
                '<xf numFmtId="0" fontId="' +
                (lastFontIndex + 6) +
                '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="right"/></xf>';
              var s13 =
                '<xf numFmtId="0" fontId="' +
                (lastFontIndex + 7) +
                '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="right"/></xf>';
              var s14 =
                '<xf numFmtId="0" fontId="' +
                (lastFontIndex + 8) +
                '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="right"/></xf>';
              var s15 =
                '<xf numFmtId="0" fontId="' +
                (lastFontIndex + 9) +
                '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                '<alignment horizontal="right"/></xf>';
              sSh.childNodes[0].childNodes[0].innerHTML += n1 + n2;
              sSh.childNodes[0].childNodes[1].innerHTML +=
                f1 + f2 + f3 + f4 + f5 + f6 + f7 + f8 + f9;
              sSh.childNodes[0].childNodes[5].innerHTML +=
                s1 +
                s2 +
                s3 +
                s4 +
                s5 +
                s6 +
                s7 +
                s8 +
                s9 +
                s10 +
                s11 +
                s12 +
                s13 +
                s14 +
                s15;

              var fourDecPlaces = lastXfIndex + 1;
              var greyBoldCentered = lastXfIndex + 2;
              var twoDecPlacesBold = lastXfIndex + 3;
              var greyBoldWrapText = lastXfIndex + 4;
              var textred1 = lastXfIndex + 5;
              var textgreen1 = lastXfIndex + 6;
              var textred2 = lastXfIndex + 7;
              var textgreen2 = lastXfIndex + 8;
              var textCyan = lastXfIndex + 9;
              var textBrown = lastXfIndex + 10;
              var textDarkblue = lastXfIndex + 11;
              var textDarkGreen = lastXfIndex + 12;
              var textYellow = lastXfIndex + 13;
              var textNaranja = lastXfIndex + 14;
              var textpurple = lastXfIndex + 15;
              $("c[r=A1] t", sheet).text(
                "REPORTE DE PLANEACION AGREGADA DE OPERACIONES Y VENTAS DETALLE: " +
                  estilo
              );
              $("row:eq(0) c", sheet).attr("s", greyBoldCentered);
              $("row:eq(1) c", sheet).attr("s", 7);
              $("row:eq(2) c", sheet).attr("s", 7);
              $("row", sheet).each(function () {
                var row = $(this);
                var cellA = $('c[r^="A"]', row);
                var cellE = $('c[r^="E"]', row);

                if (row.index() < 3) {
                  return;
                }
                $("c", row).each(function () {
                  var cell = $(this);
                  var cellText = cell.text();

                  if (cellText == "&nbsp;") {
                    cell.text(" ");
                  }
                });
                if (cellE.text().toString() == "NULL") {
                  row.remove();
                }
                $(
                  'c[r^="Y"], c[r^="Z"],c[r^="AA"],c[r^="AB"],c[r^="AC"],c[r^="AD"], c[r^="AE"],c[r^="AF"], c[r^="AG"],c[r^="AH"],c[r^="AI"],c[r^="AJ"],c[r^="AO"]',
                  row
                ).attr("s", textred1);
                $(
                  'c[r^="M"], c[r^="N"],c[r^="O"],c[r^="P"],c[r^="Q"],c[r^="R"], c[r^="S"],c[r^="T"], c[r^="U"],c[r^="V"],c[r^="W"],c[r^="X"]',
                  row
                ).attr("s", textBrown);
                //TOTALES

                if (
                  cellE.text() === "TOTAL" ||
                  cellE.text() === "TOTALC" ||
                  cellE.text() === "TOTALM" ||
                  cellE.text() === "TOTALE"
                ) {
                  $(
                    'c[r^="A"], c[r^="B"], c[r^="C"], c[r^="D"], c[r^="E"], c[r^="F"], c[r^="G"], c[r^="H"], c[r^="I"], c[r^="J"], c[r^="K"], c[r^="L"], c[r^="M"], c[r^="N"], c[r^="O"], c[r^="P"], c[r^="Q"], c[r^="R"], c[r^="S"], c[r^="T"], c[r^="U"], c[r^="V"], c[r^="W"], c[r^="X"], c[r^="Y"], c[r^="Z"], c[r^="AA"], c[r^="AB"], c[r^="AC"], c[r^="AD"], c[r^="AE"], c[r^="AF"], c[r^="AG"], c[r^="AH"], c[r^="AI"], c[r^="AJ"],c[r^="AO"]',
                    row
                  ).attr("s", 7);
                  $(
                    'c[r^="A"], c[r^="B"], c[r^="C"], c[r^="D"], c[r^="E"]',
                    row
                  ).text("s", " ");
                }
              });
              var tagName = sSh.getElementsByTagName("sz");
              for (i = 0; i < tagName.length; i++) {
                tagName[i].setAttribute("val", "13");
              }
            },
          },
        ],
        pageLength: 1000,
        paging: false,
        ordering: true,
        dom: "Bftip",
        rowCallback: function (row, data) {
          if (
            data[4] === "TOTAL" ||
            data[4] === "TOTALC" ||
            data[4] === "TOTALM" ||
            data[4] === "TOTALE"
          ) {
            row.classList.add("total-row");
            row
              .querySelectorAll(
                "td:nth-child(2), td:nth-child(3), td:nth-child(5)"
              )
              .forEach((td) => {
                td.classList.add("gray-letters");
              });
          }
        },
      });
      $("#loaderTable2").addClass("d-none");
    }).catch((err) => {
      console.error("Error en chargeDetalles:", err);
      $("#loaderTable2").addClass("d-none");
    });
}
function photosByStyle(button) {
  const row = button.closest("tr");
  const cells = row.querySelectorAll("td");
  const Marca = cells[0].textContent.trim();
  const Estilo = cells[1].textContent.trim();
  const Color = cells[2].textContent.trim();
  let letra = Estilo.match(/[a-zA-Z]/)?.[0] ?? "";
  const sendData = {
    style: (Marca == "450" && (letra === "T" || letra === "B"))
    ? Estilo.replace(/\D/g, "")
    : Estilo,
    color: Color,
  };
const url = `${basePortalUrl}/api.lovablehn/v1/postgre/imagesByStyle`;
  const token =
    "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjp7InVzZXIiOiJTaG9waWZ5In0sImlhdCI6MTczMjcxMzIyMSwiZXhwIjoxNzY0MjQ5MjIxfQ.6vVJFX-zd4C1jyKvpQ1Jyj-qx6VuiJxtZ9hnL6JNS4c";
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
function cantidadesByStyle(button, vend, total, lbl) {
  document.getElementById("lblModo").textContent = lbl;
  const row = button.closest("tr");
  const cells = row.querySelectorAll("td");
  const Marca = cells[0].textContent.trim();
  const Estilo = cells[1].textContent.trim();
  const Color = cells[2].textContent.trim();
  const Talla = cells[3].textContent.trim();
  const sendData = {
    marca: Marca,
    estilo: Estilo,
    color: Color,
    talla: Talla,
    vend: vend,
  };
  fetch("/API.LovablePHP/ZLO0013P/CantidadApar", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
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
      document.getElementById("spnMarca").textContent = Marca;
      document.getElementById("spnEstilo").textContent = Estilo;
      document.getElementById("spnColor").textContent = Color;
      document.getElementById("spnTalla").textContent = Talla;
      const tableCantidadesBody = document.getElementById(
        "tableCantidadesBody"
      );
      tableCantidadesBody.innerHTML = "";
      if (data.code == 200) {
        let hoy = new Date();
        const fec = `${hoy.getFullYear()}${String(hoy.getMonth() + 1).padStart(
          2,
          "0"
        )}${String(hoy.getDate()).padStart(2, "0")}`;
        data.data.forEach((apartado) => {
          const dias = diasTranscurridos(apartado.FECTRA, fec);
          tableCantidadesBody.innerHTML += `<tr>
                                            <td class="text-center fw-light">${
                                              apartado.NUMPED
                                            }</td>
                                            <td class="text-end fw-light">${parseFloat(
                                              apartado.CANAPA
                                            ).toFixed(2)}</td>
                                            <td class="text-start fw-light">${
                                              apartado.CODVEN
                                            } ${apartado.MAENO3}</td>
                                            <td class="text-start fw-light">${
                                              apartado.CODCL1
                                            } ${apartado.CODCL2} ${
            apartado.MAENO4
          }</td>
                                            <td class="text-start fw-light">${formatFecha(
                                              apartado.FECTRA
                                            )}</td>
                                            <td class="text-end fw-light">${dias}</td>
                                            <td class="text-end fw-light">${
                                              apartado.TIPMON
                                            }</td>
                                            <td class="text-end fw-light">${parseFloat(
                                              apartado.VALNET
                                            ).toLocaleString("en-US", {
                                              minimumFractionDigits: 2,
                                            })}</td>
                                            
                                          </tr>`;
        });
        tableCantidadesBody.innerHTML += `<tr class="bg-light">
                                          <td class="text-center">TOTAL: </td>
                                          <td class="text-end">${parseFloat(
                                            total
                                          ).toFixed(2)}</td>
                                          <td colspan="6"></td>             
                                        </tr>`;
      } else {
        tableCantidadesBody.innerHTML = `<tr>
                                          <td colspan="8" class="text-center">
                                              No se encontraron apartados para este estilo
                                          </td>  
                                        </tr>`;
      }
    })
    .then(() => {
      $("#cantidadesModal").modal("show");
    })
    .catch((error) => {
      console.error("Error en la petición:", error);
    });
}
function formatFecha(fechaStr) {
  if (fechaStr === "0" || fechaStr === " " || fechaStr === "") {
    return " ";
  }
  fechaStr = fechaStr.padStart(8, "0");

  let año = fechaStr.substring(0, 4);
  let mes = fechaStr.substring(4, 6);
  let dia = fechaStr.substring(6, 8);

  return `${dia}/${mes}/${año}`;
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
  let diferenciaDias = Math.floor(
    diferenciaMilisegundos / (1000 * 60 * 60 * 24)
  );
  return diferenciaDias;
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
