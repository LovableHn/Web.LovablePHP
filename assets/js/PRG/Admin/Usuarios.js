var programasAsignados = [];
var empleId = "";
var proveId = "";

var programasAsignadosEdit = [];
var empleIdEdit = "";
var proveIdEdit = "";

var todasAgrupaciones = [];
var agrupacionesAsignadas = [];
var agrupacionesAsignadasEdit = [];

var departamentosUsuario = [0];
var departamentosUsuarioEdit = [0];
var todosDepartamentos = []; // Variable global para almacenar todos los departamentos
var tiposDocs = [];
var tiposDocsEdit = [];

var ciasAsignados = [];
var ciasAsignadosEdit = [];

var tableEmpleado = null;
var tableProveedor = null;
var tableEmpleadoEdit = null;
var tableProveedorEdit = null;

$(document).ready(function () {

  const inputCreate = document.getElementById("txtPass");
  const errorCreate = document.getElementById("errorPassword");
  inputCreate.addEventListener("input", () => {
    if (inputCreate.value.length > 10) {
      console.log(inputCreate.value)
      inputCreate.value = inputCreate.value.slice(0, 10) + " ";
      errorCreate.style.display = "block";
    } else {
      errorCreate.style.display = "none";
    }
  });
  const inputEdit = document.getElementById("txtPassEdit");
  const errorEdit = document.getElementById("errorPasswordEdit");
  inputEdit.addEventListener("input", () => {
    if (inputEdit.value.length > 10) {
      inputEdit.value = inputEdit.value.slice(0, 10) + " ";
      errorEdit.style.display = "block";
    } else {
      errorEdit.style.display = "none";
    }
  });

  var tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
  );
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl, {
      html: true,
    });
  });
  const usuaAccesos = $("#usuaAccesos");
  const usuaAccesosEdit = $("#usuaAccesosEdit");
  const urlUsuario = "/API.LovablePHP/Users/GET/";
  fetch(urlUsuario)
    .then((response) => response.json())
    .then((data) => {
      if (data.code == 200) {
        usuaAccesos.empty();
        usuaAccesosEdit.empty();
        let options = '<option value="0">Seleccione un usuario</option>';
        data.data.forEach((element) => {
          options += `<option value="${element.CODUSU}">${element.NOMUSU}</option>`;
        });
        usuaAccesos.append(options);
        usuaAccesosEdit.append(options);
      }
    });
  usuaAccesos.on("change", function () {
    var usuario = usuaAccesos.val();
    if (usuario != 0) {
      const url = `/API.LovablePHP/Users/FIND/?codusu=${usuario}`;

      fetch(url)
        .then((response) => response.json())
        .then((data) => {
          if (data.code == 200) {
            document.querySelectorAll(".checkId").forEach((element) => {
              element.checked = false;
            });
            programasAsignados = [];

            const programas = data.data[0]["PROGRAMAS"];
            programas.forEach((element) => {
              $("#" + element).prop("checked", true);
              programasAsignados.push(element);
            });
            $("#lblprogramas").text(
              `Se han copiado los accesos de ${programas.length} programas.`
            );
          }
        });
    } else {
      $("#lblprogramas").text("");
    }
  });

  usuaAccesosEdit.on("change", function () {
    var usuario = usuaAccesosEdit.val();
    if (usuario != 0) {
      const url = `/API.LovablePHP/Users/FIND/?codusu=${usuario}`;
      fetch(url)
        .then((response) => response.json())
        .then((data) => {
          if (data.code == 200) {
            document.querySelectorAll(".checkId").forEach((element) => {
              element.checked = false;
            });
            programasAsignadosEdit = [];

            const programas = data.data[0]["PROGRAMAS"];
            programas.forEach((element) => {
              $("#" + element).prop("checked", true);
              programasAsignadosEdit.push(element);
            });
            $("#lblprogramasEdit").text(
              `Se han copiado los accesos de ${programas.length} programas.`
            );
          }
        });
    } else {
      $("#lblprogramasEdit").text("");
    }
  });

  var table = $("#tbUsers").DataTable({
    language: {
      url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
      loadingRecords: `Cargando datos...`,
    },
    ajax: {
      url: "/API.LovablePHP/Users/GET/",
      type: "POST",
    },
    columns: [
      {
        data: "CODUSU",
      },
      {
        data: "NOMUSU",
      },
      {
        data: "CONTRA",
        render: function (data) {
          return `<div class="input-group">
                                        <input type="password" class="form-control" value="${data}">
                                        <button type="button" class="btn btn-light input-group-text" onclick="togglePass(this)">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </div>
                                    `;
        },
      },
      {
        data: "NULL",
        render: function (data, type, row) {
          return `<button type="button" class="btn btn-warning" onclick="edit('${row.CODUSU}')"><i class="fas fa-edit text-white"></i></button>
                                <button type="button" class="btn btn-danger" onclick="confirmDel('${row.CODUSU}')"><i class="fas fa-trash-alt text-white"></i></button>`;
        },
      },
    ],
  });

  var opcMod = "";
  fetch(`/API.LovablePHP/Opc/ListMod/`)
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
      if (data.code == 200) {
        var opcMod = "<option value='0'>Seleccione un módulo</option>";
        for (let index = 0; index < data.data.length; index++) {
          opcMod += `<option value="${data.data[index]["CODIGO"]}">${data.data[index]["DESCRP"]}</option>`;
        }
        document.getElementById("txtModulo").innerHTML = opcMod;
        document.getElementById("txtModuloEdit").innerHTML = opcMod;
      }
    })
    .then(() => {
      $("#txtModulo").change(function () {
        $("#divProgramas").empty();
        var modulo = $("#txtModulo").val().split("-")[0];
        var opcOpc = `<option value="0">Seleccione una opción</option>`;
        fetch(`/API.LovablePHP/Opc/ListOpc/?modulo=${modulo}`)
          .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
          .then((data) => {
            if (data.code == 200) {
              for (let index = 0; index < data.data.length; index++) {
                opcOpc += `<option value="${data.data[index]["CODIGO"]}">${data.data[index]["DESCRP"]}</option>`;
              }
            }
          })
          .then(() => {
            $("#txtOpcion").empty();
            $("#txtOpcion").append(opcOpc);
          });
      });
      $("#txtModuloEdit").change(function () {
        $("#divProgramasEdit").empty();
        var modulo = $("#txtModuloEdit").val().split("-")[0];
        var opcOpc = `<option value="0">Seleccione una opción</option>`;
        fetch(`/API.LovablePHP/Opc/ListOpc/?modulo=${modulo}`)
          .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
          .then((data) => {
            if (data.code == 200) {
              for (let index = 0; index < data.data.length; index++) {
                opcOpc += `<option value="${data.data[index]["CODIGO"]}">${data.data[index]["DESCRP"]}</option>`;
              }
            }
          })
          .then(() => {
            $("#txtOpcionEdit").empty();
            $("#txtOpcionEdit").append(opcOpc);
          });
      });
    });

  $("#txtOpcion").change(function () {
    var modulo = $("#txtModulo").val();
    var opcion = $("#txtOpcion").val();
    var row = "";
    $("#divProgramas").empty();
    fetch(`/API.LovablePHP/Opc/ListPrg/?modulo=${modulo}&opcion=${opcion}`)
      .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
      .then((data) => {
        if (data.code == 200) {
          $("#divProgramas").append(` <hr>
                            <div class="table-responsive mt-3">
                                <table class="table table-bordered stripe table-hover" id="tableProgramas" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="text-left">Programa</th>
                                            <th class="text-center">Código</th>
                                            <th class="text-center">Asignado</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbDetalles">

                                    </tbody>
                                </table>
                            </div>`);
          for (let i = 0; i < data.data.length; i++) {
            if (programasAsignados.includes(data.data[i]["CODIGO"])) {
              row += `<tr>
                          <td>${data.data[i]["DESCRP"]}</td>
                                <td class="text-center">${data.data[i]["CODIGO"]}</td>
                                <td class="text-center">
                                <input type="text" class="codInput d-none" value="${data.data[i]["CODIGO"]}" />
                                <input type="checkbox" class="form-check-input checkId" checked onclick="asignarPrg(this)" id="${data.data[i]["CODIGO"]}">
                                </td>
                            </tr>`;
            } else {
              row +=
                `<tr>
                                <td>` +
                data.data[i]["DESCRP"] +
                `</td>
                                <td class="text-center">` +
                data.data[i]["CODIGO"] +
                `</td>
                                <td class="text-center">
                                <input type="text" class="codInput d-none" value="` +
                data.data[i]["CODIGO"] +
                `" />
                                <input type="checkbox" class="form-check-input checkId" onclick="asignarPrg(this)" id="` +
                data.data[i]["CODIGO"] +
                `">
                                </td>
                            </tr>`;
            }
          }
          $("#tbDetalles").append(row);
        }
      });
  });
  //PROVEEDORES
  $("#tbProveedores thead th").each(function () {
    var title = $(this).text();
    $(this).html(
      title +
      '<br /><input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control mt-2"/>'
    );
  });
  tableProveedor = $("#tbProveedores").DataTable({
    language: {
      url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
    },
    pageLength: 10,
    processing: true,
    serverSide: true,
    ajax: {
      url: "/API.LovablePHP/ZLO0015P/ListProveedoresAsync/",
      type: "POST",
      complete: function (xhr) {
        //console.log(xhr.responseJSON);
      },
      error: function (xhr, status, error) {
        console.error(error);
        requestError = true;
      },
    },
    ordering: false,
    dom: "rtip",
    columns: [
      {
        data: "ARCCIU",
        render: function (data) {
          return data.padStart(2, "0");
        },
      },
      {
        data: "ARCCO1",
        render: function (data) {
          return data.padStart(4, "0");
        },
      },
      {
        data: "ARCNOM",
      },
    ],
    drawCallback: function () {
      $("#tbProveedores tbody tr").on("click", function () {
        sendProveedor(this);
      });
    },
  });
  $("#tbProveedores thead input").on("keyup", function () {
    var columnIndex = $(this).parent().index();
    var inputValue = $(this).val().trim();
    if (tableProveedor.column(columnIndex).search() !== inputValue) {
      tableProveedor.column(columnIndex).search(inputValue).draw();
    }
  });
  //EMPLEADOS
  $("#tbEmpleados thead th").each(function () {
    var title = $(this).text();
    $(this).html(
      title +
      '<br /><input type="text"  oninput="this.value = this.value.toUpperCase()" class="form-control mt-2"/>'
    );
  });
  tableEmpleado = $("#tbEmpleados").DataTable({
    language: {
      url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
    },
    pageLength: 10,
    processing: true,
    serverSide: true,
    ajax: {
      url: "/API.LovablePHP/ZLO0015P/ListEmpleadosAsync/",
      type: "POST",
      complete: function (xhr) {
        //console.log(xhr.responseJSON);
      },
      error: function (xhr, status, error) {
        console.error(error);
        requestError = true;
      },
    },
    ordering: false,
    dom: "rtip",
    columns: [
      {
        data: "MAEAOI",
        render: function (data) {
          return data.padStart(2, "0");
        },
      },
      {
        data: "NULL",
        render: function (data, type, row) {
          return (
            '<span style="float: left;">' +
            row.MAENUM.padStart(4, "0") +
            "</span>" +
            '<span style="float: right;">' +
            " (" +
            row.NOMCIA +
            ")" +
            "</span>"
          );
        },
      },
      {
        data: "NULL",
        render: function (data, type, row) {
          return row.MAENO1;
        },
      },
      {
        data: "NULL",
        render: function (data, type, row) {
          return row.MAEC01 + "-" + row.MAEC02;
        },
        className: "d-none",
      },
    ],
    drawCallback: function () {
      $("#tbEmpleados tbody tr").on("click", function () {
        sendEmpleados(this);
      });
    },
  });
  $("#tbEmpleados thead input").on("keyup", function () {
    var columnIndex = $(this).parent().index();
    var inputValue = $(this).val().trim();

    if (tableEmpleado.column(columnIndex).search() !== inputValue) {
      tableEmpleado.column(columnIndex).search(inputValue).draw();
    }
  });
  //PROVEEDORES EDITAS
  $("#tbProveedoresEdit thead th").each(function () {
    var title = $(this).text();
    $(this).html(
      title +
      '<br /><input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control mt-2"/>'
    );
  });
  tableProveedorEdit = $("#tbProveedoresEdit").DataTable({
    language: {
      url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
    },
    pageLength: 10,
    processing: true,
    serverSide: true,
    ajax: {
      url: "/API.LovablePHP/ZLO0015P/ListProveedoresAsync/",
      type: "POST",
      complete: function (xhr) {
        //console.log(xhr.responseJSON);
      },
      error: function (xhr, status, error) {
        console.error(error);
        requestError = true;
      },
    },
    ordering: false,
    dom: "rtip",
    columns: [
      {
        data: "ARCCIU",
        render: function (data) {
          return data.padStart(2, "0");
        },
      },
      {
        data: "ARCCO1",
        render: function (data) {
          return data.padStart(4, "0");
        },
      },
      {
        data: "ARCNOM",
      },
    ],
    drawCallback: function () {
      $("#tbProveedoresEdit tbody tr").on("click", function () {
        sendProveedorEdit(this);
      });
    },
  });
  $("#tbProveedoresEdit thead input").on("keyup", function () {
    var columnIndex = $(this).parent().index();
    var inputValue = $(this).val().trim();
    if (tableProveedorEdit.column(columnIndex).search() !== inputValue) {
      tableProveedorEdit.column(columnIndex).search(inputValue).draw();
    }
  });
  //EMPLEADOS EDITAR
  $("#tbEmpleadosEdit thead th").each(function () {
    var title = $(this).text();
    $(this).html(
      title +
      '<br /><input type="text"  oninput="this.value = this.value.toUpperCase()" class="form-control mt-2"/>'
    );
  });
  tableEmpleadoEdit = $("#tbEmpleadosEdit").DataTable({
    language: {
      url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
    },
    pageLength: 10,
    processing: true,
    serverSide: true,
    ajax: {
      url: "/API.LovablePHP/ZLO0015P/ListEmpleadosAsync/",
      type: "POST",
      complete: function (xhr) {
        //console.log(xhr.responseJSON);
      },
      error: function (xhr, status, error) {
        console.error(error);
        requestError = true;
      },
    },
    ordering: false,
    dom: "rtip",
    columns: [
      {
        data: "MAEAOI",
        render: function (data) {
          return data.padStart(2, "0");
        },
      },
      {
        data: "NULL",
        render: function (data, type, row) {
          return (
            '<span style="float: left;">' +
            row.MAENUM.padStart(4, "0") +
            "</span>" +
            '<span style="float: right;">' +
            " (" +
            row.NOMCIA +
            ")" +
            "</span>"
          );
        },
      },
      {
        data: "NULL",
        render: function (data, type, row) {
          return row.MAENO1;
        },
      },
      {
        data: "NULL",
        render: function (data, type, row) {
          return row.MAEC01 + "-" + row.MAEC02;
        },
        className: "d-none",
      },
    ],
    drawCallback: function () {
      $("#tbEmpleadosEdit tbody tr").on("click", function () {
        sendEmpleadosEdit(this);
      });
    },
  });
  $("#tbEmpleadosEdit thead input").on("keyup", function () {
    var columnIndex = $(this).parent().index();
    var inputValue = $(this).val().trim();

    if (tableEmpleadoEdit.column(columnIndex).search() !== inputValue) {
      tableEmpleadoEdit.column(columnIndex).search(inputValue).draw();
    }
  });
  var usuario = '<?php echo $_SESSION["CODUSU"];?>';
  var comarcOptions = "";
  fetch(`/API.LovablePHP/ZLO0015P/ListComarc2/?user=${usuario}`)
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
      if (data.code == 200) {
        comarcOptions = '<option value="0">SIN COMPAÑIA</option>';
        var ciasOptions = "";
        for (let i = 0; i < data.data.length; i++) {
          comarcOptions +=
            '<option value="' +
            data.data[i].COMCOD.padStart(2, "0") +
            '">' +
            data.data[i].COMCOD.padStart(2, "0") +
            " " +
            data.data[i].COMDES +
            "</option>";
          ciasOptions +=
            '<option value="' +
            data.data[i].COMCOD.padStart(2, "0") +
            '">' +
            data.data[i].COMCOD.padStart(2, "0") +
            " " +
            data.data[i].COMDES +
            "</option>";
        }
        companiaId.innerHTML = comarcOptions;
        companiaIdEdit.innerHTML = comarcOptions;
        ciasSelect.innerHTML = ciasOptions;
        ciasSelectEdit.innerHTML = ciasOptions;
      }
    });

  fetch(`/API.LOVABLEPHP/ZLO0015P/ListDepas/`)
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
      if (data.code == 200) {
        // Guardar todos los departamentos en variable global
        todosDepartamentos = data.data;
        // Llamar a la función para cargar los departamentos filtrados
        filtrarDepartamentos();
      }
    });

  fetch(`/API.LovablePHP/ZLO0015P/ListTipos/`)
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
      if (data.code == 200) {
        const tipos = $("#tiposDoc");
        const tiposEdit = $("#tiposDocEdit");
        tipos.empty();
        tiposEdit.empty();
        tipos.append(
          `<option value="0" class="text-muted" selected>Agrega un tipo de documento al usuario</option>`
        );
        tiposEdit.append(
          `<option value="0" class="text-muted" selected>Agrega un tipo de documento al usuario</option>`
        );
        for (let i = 0; i < data.data.length; i++) {
          tipos.append(
            `<option value="` +
            data.data[i].TIPDOC +
            `">` +
            data.data[i].DESCRP +
            `</option>`
          );
          tiposEdit.append(
            `<option value="` +
            data.data[i].TIPDOC +
            `">` +
            data.data[i].DESCRP +
            `</option>`
          );
        }
      }
    });
  fetch(`/API.LovablePHP/Users/ListAgrup/`)
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
      if (data.code == 200) {
        console.log("[AGRUPACIONES] Fetch ListAgrup exitoso. Total agrupaciones:", data.data.length, "| Datos:", data.data);
        const agrupacion = $("#tbAgrupacion");
        const agrupacionesEdit = $("#tbAgrupacionEdit");
        agrupacion.empty();
        agrupacionesEdit.empty();
        var rowTr = "";
        var rowTrEdit = "";
        for (let i = 0; i < data.data.length; i++) {
          todasAgrupaciones.push(data.data[i]["CODIGO"]);
          rowTr += "<tr>";
          rowTr +=
            '<td class="text-center">' + data.data[i]["DESCRI"] + "</td>";
          rowTr += '<td class="text-center">';
          rowTr +=
            '<input type="checkbox" class="form-check-input checkAgrup" value="' +
            data.data[i]["CODIGO"] +
            '">';
          rowTr += "</td>";
          rowTr += "</tr>";

          rowTrEdit += "<tr>";
          rowTrEdit +=
            '<td class="text-center">' + data.data[i]["DESCRI"] + "</td>";
          rowTrEdit += '<td class="text-center">';
          rowTrEdit +=
            '<input type="checkbox" class="form-check-input checkAgrupEdit" value="' +
            data.data[i]["CODIGO"] +
            '">';
          rowTrEdit += "</td>";
          rowTrEdit += "</tr>";
        }
        agrupacion.append(rowTr);
        agrupacionesEdit.append(rowTrEdit);
        console.log("[AGRUPACIONES] todasAgrupaciones cargadas:", todasAgrupaciones);
      }
    });

  // NOTA: Los checkboxes .checkAgrup se generan dinámicamente por el fetch de arriba.
  // Usamos event delegation en el tbody para que el evento funcione en elementos dinámicos.
  $("#tbAgrupacion").on("click", ".checkAgrup", function () {
    var codigo = $(this).val();
    if ($(this).is(":checked")) {
      agrupacionesAsignadas.push(codigo);
    } else {
      agrupacionesAsignadas.splice(agrupacionesAsignadas.indexOf(codigo), 1);
    }
    console.log("[AGRUPACIONES - CREAR] Click en checkbox. Código:", codigo, "| Checked:", $(this).is(":checked"), "| agrupacionesAsignadas actual:", [...agrupacionesAsignadas]);
  });
  $("#Allck").on("click", function () {
    if ($(this).is(":checked")) {
      $(".checkAgrup").prop("checked", true);
      agrupacionesAsignadas = [...todasAgrupaciones];
    } else {
      $(".checkAgrup").prop("checked", false);
      agrupacionesAsignadas = [];
    }
    console.log("[AGRUPACIONES - CREAR] Seleccionar todos. Checked:", $(this).is(":checked"), "| agrupacionesAsignadas:", [...agrupacionesAsignadas]);
  });

  $("#tbAgrupacionEdit").on("click", ".checkAgrupEdit", function () {
    var codigo = $(this).val();
    if ($(this).is(":checked")) {
      agrupacionesAsignadasEdit.push(codigo);
    } else {
      agrupacionesAsignadasEdit.splice(
        agrupacionesAsignadasEdit.indexOf(codigo),
        1
      );
    }
    console.log("[AGRUPACIONES - EDITAR] Click en checkbox. Código:", codigo, "| Checked:", $(this).is(":checked"), "| agrupacionesAsignadasEdit actual:", [...agrupacionesAsignadasEdit]);
  });
  $("#AllckEdit").on("click", function () {
    if ($(this).is(":checked")) {
      $(".checkAgrupEdit").prop("checked", true);
      agrupacionesAsignadasEdit = [...todasAgrupaciones];
    } else {
      $(".checkAgrupEdit").prop("checked", false);
      agrupacionesAsignadasEdit = [];
    }
    console.log("[AGRUPACIONES - EDITAR] Seleccionar todos. Checked:", $(this).is(":checked"), "| agrupacionesAsignadasEdit:", [...agrupacionesAsignadasEdit]);
  });
});

// Función auxiliar para obtener la descripción de un departamento desde todosDepartamentos
function obtenerDescripcionDepartamento(depa, cod) {
  const departamento = todosDepartamentos.find(
    (dep) => dep.SECDEP == depa && dep.SECCOD == cod
  );
  return departamento ? departamento.SECDES : "";
}

// Función para filtrar y cargar departamentos según el estado del checkbox
function filtrarDepartamentos() {
  if (todosDepartamentos.length === 0) {
    return; // Si aún no se han cargado los departamentos, no hacer nada
  }

  // Verificar estado de los checkboxes
  const mostrarTodos = $("#chkMostrarTodosDepas").is(":checked");
  const mostrarTodosEdit = $("#chkMostrarTodosDepasEdit").is(":checked");

  // Filtrar departamentos según el checkbox
  const departamentosFiltrados = mostrarTodos
    ? todosDepartamentos
    : todosDepartamentos.filter((dep) => dep.ESTADO === "A");

  const departamentosFiltradosEdit = mostrarTodosEdit
    ? todosDepartamentos
    : todosDepartamentos.filter((dep) => dep.ESTADO === "A");

  // Actualizar select de creación
  const departamentos = $("#cbbDepartamentos");
  departamentos.empty();
  departamentos.append(
    `<option value="0-0" class="text-muted" selected></option>`
  );
  for (let i = 0; i < departamentosFiltrados.length; i++) {
    departamentos.append(
      `<option value="` +
      departamentosFiltrados[i].SECDEP +
      `-` +
      departamentosFiltrados[i].SECCOD +
      `">` +
      departamentosFiltrados[i].SECDES +
      `</option>`
    );
  }

  // Actualizar select de edición
  const departamentosEdit = $("#cbbDepartamentosEdit");
  departamentosEdit.empty();
  departamentosEdit.append(
    `<option value="0-0" class="text-muted" selected></option>`
  );
  for (let i = 0; i < departamentosFiltradosEdit.length; i++) {
    departamentosEdit.append(
      `<option value="` +
      departamentosFiltradosEdit[i].SECDEP +
      `-` +
      departamentosFiltradosEdit[i].SECCOD +
      `">` +
      departamentosFiltradosEdit[i].SECDES +
      `</option>`
    );
  }

  // Reinicializar flexselect
  $("#cbbDepartamentos").flexselect();
  $("#cbbDepartamentosEdit").flexselect();
}

function addRow() {
  const departamentos = $("#cbbDepartamentos");
  if (departamentos.val() == "0-0" || departamentos.val() == null) {
    $("#lblCbbError").text("Debe seleccionar un departamento");
  } else {
    $("#lblCbbError").text("");
    var splitDepa = departamentos.val().split("-");
    var depa = splitDepa[0];
    var cod = splitDepa[1];
    if (!departamentosUsuario.includes(depa + "-" + cod)) {
      departamentosUsuario.push(depa + "-" + cod);
      var desc = obtenerDescripcionDepartamento(depa, cod);
      var row =
        `<tr>
                            <td class="p-0 p-1 m-0">` +
        desc +
        `</td>
                            <td class="text-center p-0 p-1 m-0">
                                <input type="text" class="d-none" value="` +
        depa +
        "-" +
        cod +
        `" />
                                <button type="button" class="btn btn-danger" onclick="delRow(this)"><i class="fas fa-trash-alt text-white"></i></button>
                            </td>
                        </tr>`;
      $("#tableDepartamentos").append(row);
      $("#divDepartamentos").removeClass("d-none");
      $("#cbbDepartamentos").val("0-0");
    } else {
      $("#lblCbbError").text("El departamento ya fue agregado");
    }
  }
}

function delRow(button) {
  var container = button.closest("tr");
  var input = $(button).siblings("input");
  var inputVal = input.val().split("-");
  var depa = inputVal[0];
  var cod = inputVal[1];
  departamentosUsuario.splice(
    departamentosUsuario.indexOf(depa + "-" + cod),
    1
  );
  container.remove();
  if (departamentosUsuario.length == 1 && $("#depaFixed").text() == "") {
    $("#divDepartamentos").addClass("d-none");
  }
}

function addRowEdit() {
  const departamentos = $("#cbbDepartamentosEdit");
  if (departamentos.val() == "0-0" || departamentos.val() == null) {
    $("#lblCbbErrorEdit").text("Debe seleccionar un departamento");
  } else {
    $("#lblCbbErrorEdit").text("");
    var splitDepa = departamentos.val().split("-");
    var depa = splitDepa[0];
    var cod = splitDepa[1];
    if (!departamentosUsuarioEdit.includes(depa + "-" + cod)) {
      departamentosUsuarioEdit.push(depa + "-" + cod);
      var desc = obtenerDescripcionDepartamento(depa, cod);
      var row =
        `<tr>
                                <td class="p-0 p-1 m-0">` +
        desc +
        `</td>
                                <td class="text-center p-0 p-1 m-0">
                                    <input type="text" class="d-none" value="` +
        depa +
        "-" +
        cod +
        `" />
                                    <button type="button" class="btn btn-danger" onclick="delRowEdit(this)"><i class="fas fa-trash-alt text-white"></i></button>
                                </td>
                            </tr>`;
      $("#tableDepartamentosEdit").append(row);
      $("#divDepartamentosEdit").removeClass("d-none");
      $("#cbbDepartamentosEdit").val("0-0");
    } else {
      $("#lblCbbErrorEdit").text("El departamento ya fue agregado");
    }
  }
}

function delRowEdit(button) {
  var container = button.closest("tr");
  var input = $(button).siblings("input");
  var inputVal = input.val().split("-");
  var depa = inputVal[0];
  var cod = inputVal[1];
  departamentosUsuarioEdit.splice(
    departamentosUsuarioEdit.indexOf(depa + "-" + cod),
    1
  );
  container.remove();
  if (
    departamentosUsuarioEdit.length == 1 &&
    $("#depaFixedEdit").text() == ""
  ) {
    $("#divDepartamentosEdit").addClass("d-none");
  }
}

function addRowTipos() {
  const tiposDoc = $("#tiposDoc");
  if (tiposDoc.val() == "0") {
    $("#lblTiposError").text("Debe seleccionar un tipo de documento");
  } else {
    $("#lblTiposError").text("");
    var tipo = tiposDoc.val();
    if (!tiposDocs.includes(tipo)) {
      tiposDocs.push(tipo);
      var row =
        `<tr>
                            <td class="p-0 p-1 m-0">` +
        $("#tiposDoc option:selected").text() +
        `</td>
                            <td class="text-center p-0 p-1 m-0">
                                <input type="text" class="d-none" value="` +
        tipo +
        `" />
                                <button type="button" class="btn btn-danger" onclick="delRowTipos(this)"><i class="fas fa-trash-alt text-white"></i></button>
                            </td>
                        </tr>`;
      $("#tableTiposDoc").append(row);
      $("#divTiposDoc").removeClass("d-none");
      $("#tiposDoc").val("0");
    } else {
      $("#lblTiposError").text("El tipo de documento ya fue agregado");
    }
  }
}

function delRowTipos(button) {
  var container = button.closest("tr");
  var input = $(button).siblings("input");
  var inputVal = input.val();
  tiposDocs.splice(tiposDocs.indexOf(inputVal), 1);
  container.remove();
  if (tiposDocs.length == 0) {
    $("#divTiposDoc").addClass("d-none");
  }
}

function addRowTiposEdit() {
  const tiposDoc = $("#tiposDocEdit");
  if (tiposDoc.val() == "0") {
    $("#lblTiposErrorEdit").text("Debe seleccionar un tipo de documento");
  } else {
    $("#lblTiposErrorEdit").text("");
    var tipo = tiposDoc.val();
    if (!tiposDocsEdit.includes(tipo)) {
      tiposDocsEdit.push(tipo);
      var row =
        `<tr>
                            <td class="p-0 p-1 m-0">` +
        $("#tiposDocEdit option:selected").text() +
        `</td>
                            <td class="text-center p-0 p-1 m-0">
                                <input type="text" class="d-none" value="` +
        tipo +
        `" />
                                <button type="button" class="btn btn-danger" onclick="delRowTiposEdit(this)"><i class="fas fa-trash-alt text-white"></i></button>
                            </td>
                        </tr>`;
      $("#tableTiposDocEdit").append(row);
      $("#divTiposDocEdit").removeClass("d-none");
      $("#tiposDocEdit").val("0");
    } else {
      $("#lblTiposErrorEdit").text("El tipo de documento ya fue agregado");
    }
  }
}

function delRowTiposEdit(button) {
  var container = button.closest("tr");
  var input = $(button).siblings("input");
  var inputVal = input.val();
  tiposDocsEdit.splice(tiposDocs.indexOf(inputVal), 1);
  container.remove();
  if (tiposDocsEdit.length == 0) {
    $("#divTiposDocEdit").addClass("d-none");
  }
}

function addRowCias() {
  const cia = $("#ciasSelect");
  if (cia.val() == "0" || cia.val() == null) {
    $("#lblCiasError").text("Debe seleccionar una compañía");
  } else {
    $("#lblCiasError").text("");
    var cod = cia.val();
    if (!ciasAsignados.includes(cod)) {
      ciasAsignados.push(cod);
      var row =
        `<tr>
                            <td class="p-0 p-1 m-0">` +
        $("#ciasSelect option:selected").text() +
        `</td>
                            <td class="text-center p-0 p-1 m-0">
                                <input type="text" class="d-none" value="` +
        cod +
        `" />
                                <button type="button" class="btn btn-danger" onclick="delRowCias(this)"><i class="fas fa-trash-alt text-white"></i></button>
                            </td>
                        </tr>`;
      $("#tableCias").append(row);
      $("#divCias").removeClass("d-none");
      $("#ciasSelect").val("01");
    } else {
      $("#lblCiasError").text("La compañía ya fue agregada");
    }
  }
}

function delRowCias(button) {
  var container = button.closest("tr");
  var input = $(button).siblings("input");
  var cod = input.val();
  ciasAsignados.splice(ciasAsignados.indexOf(cod), 1);
  container.remove();
  if (ciasAsignados.length == 0) {
    $("#divCias").addClass("d-none");
  }
}

function addRowCiasEdit() {
  const cia = $("#ciasSelectEdit");
  if (cia.val() == "0" || cia.val() == null) {
    $("#lblCiasErrorEdit").text("Debe seleccionar una compañía");
  } else {
    $("#lblCiasErrorEdit").text("");
    var cod = cia.val();
    if (!ciasAsignadosEdit.includes(cod)) {
      ciasAsignadosEdit.push(cod);
      var row =
        `<tr>
                            <td class="p-0 p-1 m-0">` +
        $("#ciasSelectEdit option:selected").text() +
        `</td>
                            <td class="text-center p-0 p-1 m-0">
                                <input type="text" class="d-none" value="` +
        cod +
        `" />
                                <button type="button" class="btn btn-danger" onclick="delRowCiasEdit(this)"><i class="fas fa-trash-alt text-white"></i></button>
                            </td>
                        </tr>`;
      $("#tableCiasEdit").append(row);
      $("#divCiasEdit").removeClass("d-none");
      $("#ciasSelectEdit").val("01");
    } else {
      $("#lblCiasErrorEdit").text("La compañía ya fue agregada");
    }
  }
}

function delRowCiasEdit(button) {
  var container = button.closest("tr");
  var input = $(button).siblings("input");
  var cod = input.val();
  ciasAsignadosEdit.splice(ciasAsignadosEdit.indexOf(cod), 1);
  container.remove();
  if (ciasAsignadosEdit.length == 0) {
    $("#divCiasEdit").addClass("d-none");
  }
}

function asignarPrg(check) {
  var codigo = $(check).closest("td").find(".codInput").val();
  if (check.checked) {
    if (!programasAsignados.includes(codigo)) {
      programasAsignados.push(codigo);
    }
  } else {
    if (programasAsignados.includes(codigo)) {
      programasAsignados.splice(programasAsignados.indexOf(codigo), 1);
    }
  }
}

function togglePass(button) {
  var container = button.closest(".input-group");
  var input = container.querySelector(".form-control");
  if (input) {
    input.type = input.type === "password" ? "text" : "password";
  }
  if (input.type === "password") {
    button.innerHTML = '<i class="fa-solid fa-eye"></i>';
  } else {
    button.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
  }
}

function create() {
  $("#txtUser").val("");
  $("#txtPass").val("");
  $("#txtName").val("");
  $("#empleadoId").val("Selecciona un empleado");
  $("#companiaId").val("0");
  $("#nivel").val("0");
  $("#proveedorId").val("Selecciona un proveedor");
  $("#permisosEsp1").prop("checked", false);
  $("#permisosEsp2").prop("checked", false);
  $("#permisosTBL").prop("checked", false);
  $("#permisosTBLIN").prop("checked", false);
  $("#permisosCXP").prop("checked", false);
  $("#permisosFAC").prop("checked", false);
  $("#permisosREQ").prop("checked", false);
  $("#txtModulo").val("0");
  $("#txtOpcion").val("0");
  $("#divProgramas").empty();
  $("#lblError").text(" ");
  $("#tbDetallesDepa").empty();
  $("#tbDetallesDepa").append(`<tr>
                                                    <td class="p-0 p-2 m-0" colspan="2">
                                                        <span id="depaFixed"></span>
                                                    </td>
                                                </tr>`);
  $("#divDepartamentos").addClass("d-none");
  departamentosUsuario = [0];
  //
  const menuUsuario = $("#menuUsuario");
  if (menuUsuario.css("display") == "none") {
    menuUsuario.animate({
      height: "toggle",
    });
    let icon = $("#iconArrow1");
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  //
  const menuDigitalizacion = $("#menuDigitalizacion");
  if (menuDigitalizacion.css("display") != "none") {
    menuDigitalizacion.animate({
      height: "toggle",
    });
    let icon = $("#iconArrow3");
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  }
  //
  const menuAgrupaciones = $("#menuAgrupaciones");
  if (menuAgrupaciones.css("display") != "none") {
    menuAgrupaciones.animate({
      height: "toggle",
    });
    let icon = $("#iconArrow4");
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  }
  //
  const menuAccesos = $("#menuAccesos");
  if (menuAccesos.css("display") != "none") {
    menuAccesos.animate({
      height: "toggle",
    });
    let icon = $("#iconArrow5");
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  }
  const menuCuentas = $("#menuCuentas");
  if (menuCuentas.css("display") != "none") {
    menuCuentas.animate({
      height: "toggle",
    });
    let icon = $("#iconArrow11");
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  }
  const menuFacturas = $("#menuFacturas");
  if (menuFacturas.css("display") != "none") {
    menuFacturas.animate({
      height: "toggle",
    });
    let icon = $("#iconArrow14");
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  }
  const menuCreditos = $("#menuCreditos");
  if (menuCreditos.css("display") != "none") {
    menuCreditos.animate({
      height: "toggle",
    });
    let icon = $("#iconArrow16");
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  }
  //
  const menuTablero = $("#menuTablero");
  if (menuTablero.css("display") != "none") {
    menuTablero.animate({
      height: "toggle",
    });
    let icon = $("#iconArrow12");
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  }
  //
  $("#Allck").prop("checked", false);
  $(".checkAgrup").prop("checked", false);
  agrupacionesAsignadas = [];

  ciasAsignados = [];
  $("#tbCiasDetalles").empty();
  $("#divCias").addClass("d-none");

  tiposDocs = [];
  $("#tbTiposDetalles").empty();
  $("#divTiposDoc").addClass("d-none");
  setTimeout(() => {
    $("#usuaAccesos").val(0);
    $("#lblprogramas").text(" ");
    $("#modal").modal("show");
  }, 500);
}

function showProveedores() {
  $("#modal").modal("hide");
  $("#tbProveedores thead input").val("").keyup();
  $("#modalProveedores").modal("show");
}

function sendProveedor(row) {
  var tr = $(row).closest("tr");
  var tds = tr.find("td");
  var desc = tds.eq(2).text();
  var tipo = tds.eq(0).text();
  var id = tds.eq(1).text();
  tipo = tipo.padStart(2, "0");
  id = id.padStart(4, "0");
  proveId = tipo + "-" + id;
  $("#proveedorId").val(proveId + "   " + desc);
  $("#modalProveedores").modal("hide");
  $("#modal").modal("show");
}

function cleanProveedores() {
  $("#proveedorId").val("Selecciona un proveedor");
  proveId = "";
}

function closeProveedor() {
  $("#modalProveedores").modal("hide");
  $("#modal").modal("show");
}

function showEmpleados() {
  $("#modal").modal("hide");
  $("#tbEmpleados thead input").val("").keyup();
  $("#modalEmpleados").modal("show");
}

function sendEmpleados(row) {
  var tr = $(row).closest("tr");
  var tds = tr.find("td");
  var desc = tds.eq(2).text();
  var tipo = tds.eq(0).text();
  var id = tds.eq(1).text();
  tipo = tipo.padStart(2, "0");
  id = id.padStart(4, "0");
  empleId = tipo + "-" + id;
  $("#empleadoId").val(empleId + "   " + desc);
  var dep = tds.eq(3).text();
  var splitDepa = dep.split("-");
  var depa = splitDepa[0];
  var cod = splitDepa[1];
  var desc = obtenerDescripcionDepartamento(depa, cod);
  departamentosUsuario[0] = depa + "-" + cod;
  $("#depaFixed").text(desc);
  $("#divDepartamentos").removeClass("d-none");
  $("#modalEmpleados").modal("hide");
  $("#modal").modal("show");
}

function cleanEmpleados() {
  $("#empleadoId").val("Selecciona un empleado");
  $("#depaFixed").text("");
  $("#divDepartamentos").addClass("d-none");
  empleId = "";
  departamentosUsuario = [0];
}

function closeEmpleados() {
  $("#modalEmpleados").modal("hide");
  $("#modal").modal("show");
}

function saveUser() {
  var codusu = $("#txtUser").val();
  var contra = $("#txtPass").val().trim();
  var nomusu = $("#txtName").val();
  var pcredito = $("#switchCheckDefault").prop("checked");
  if (codusu == "" || contra == "" || nomusu == "") {
    $("#lblError").text("**Debe llenar todos los campos**");
    return;
  } else {
    var cia = $("#companiaId").val();
    if (programasAsignados.length == 0 && cia == "0") {
      $("#lblError").text(
        "Debe agregar una compañia o programas al usuario..."
      );
      return;
    }
    $("#lblError").text(" ");
    var anoing = empleId.split("-")[0];
    var numemp = empleId.split("-")[1];

    var nivel = $("#nivel").val();
    var prov1 = proveId.split("-")[0];
    var prov2 = proveId.split("-")[1];
    var peresp = [];
    if (
      $("#permisosEsp1").is(":checked") ||
      $("#permisosEsp2").is(":checked")
    ) {
      if ($("#permisosEsp1").is(":checked")) {
        peresp.push("S-E");
      }
      if ($("#permisosEsp2").is(":checked")) {
        peresp.push("S-A");
      }
    } else {
      peresp[0] = "N";
    }
    let percas = "";
    if ($("#permisosTBL").is(":checked")) {
      percas = "S";
    } else {
      percas = "";
    }
    let percasin = "";
    if ($("#permisosTBLIN").is(":checked")) {
      percasin = "S";
    } else {
      percasin = "";
    }
    let percxp = "";
    if ($("#permisosCXP").is(":checked")) {
      percxp = "S";
    } else {
      percxp = "N";
    }
    let perfac = "";
    if ($("#permisosFAC").is(":checked")) {
      perfac = "S";
    } else {
      perfac = "N";
    }
    let perreq = "";
    if ($("#permisosREQ").is(":checked")) {
      perreq = "S";
    } else {
      perreq = "N";
    }
    var usugra = '<?php echo $_SESSION["CODUSU"];?>';
    var fecgra = '<?php echo date("Y-m-d");?>'.replace(/-/g, "");
    var data = {
      CODUSU: codusu,
      CONTRA: contra,
      NOMUSU: nomusu,
      ANOING: anoing == "" ? "0" : anoing,
      NUMEMP: numemp == undefined ? "0" : numemp.substring(0, 4),
      CIA: cia,
      NIVEL: nivel,
      PROV1: prov1 == "" ? "0" : prov1,
      PROV2: prov2 == undefined ? "0" : prov2,
      PERESP: peresp,
      PERCXP: percxp,
      PERFAC: perfac,
      PERREQ: perreq,
      PERCAS: percas,
      PCREDITO: pcredito,
      PERCIN: percasin,
      PROGRAMAS: programasAsignados,
      USUGRA: usugra,
      FECGRA: fecgra,
      AREAS: departamentosUsuario,
      TIPOSDOC: tiposDocs,
      AGRUPA: agrupacionesAsignadas,
      CIAS: ciasAsignados,
    };
    console.log("[SAVE USER - CREAR] Datos a enviar al backend:", JSON.stringify(data, null, 2));
    console.log("[SAVE USER - CREAR] AGRUPA (agrupaciones seleccionadas):", agrupacionesAsignadas, "| Total:", agrupacionesAsignadas.length);
    fetch(`/API.LovablePHP/Users/CREATE/`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(data),
    })
      .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
      .then((data) => {
        if (data.code == 200) {
          programasAsignados = [];
          empleId = "";
          proveId = "";
          $("#txtUser").val("");
          $("#txtPass").val("");
          $("#txtName").val("");
          $("#empleadoId").val("Selecciona un empleado");
          $("#companiaId").val("0");
          $("#nivel").val("0");
          $("#proveedorId").val("Selecciona un proveedor");
          $("#permisosEsp1").prop("checked", false);
          $("#permisosEsp2").prop("checked", false);
          $("#txtModulo").val("0");
          $("#txtOpcion").val("0");
          $("#divProgramas").empty();
          $("#lblError").text(" ");
          $("#modal").modal("hide");
          $("#tbUsers").DataTable().ajax.reload();
          Swal.fire({
            title: "Usuario creado exitosamente",
            icon: "success",
          });
        } else {
          $("#lblError").text("El usuario ya existe...");
        }
      });
  }
}

function confirmDel(user) {
  $("#delUsuario").val(user);
  $("#modalDelete").modal("show");
}

function delUser() {
  var user = $("#delUsuario").val();
  fetch(`/API.LovablePHP/Users/DELETE/?codusu=${user}`)
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
      if (data.code == 200) {
        $("#modalDelete").modal("hide");
        $("#tbUsers").DataTable().ajax.reload();
      }
    });
}

function edit(codusu) {
  $("#cbbDepartamentosEdit").val("").trigger("change");
  $("#permisosEsp1Edit").prop("checked", false);
  $("#permisosEsp2Edit").prop("checked", false);
  $("#lblprogramasEdit").text(" ");
  $("#usuaAccesosEdit").val(0);
  fetch(`/API.LovablePHP/Users/FIND/?codusu=${codusu}`)
    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
    .then((data) => {
      if (data.code == 200) {
        $("#txtUserEdit").text(data.data[0]["CODUSU"]);
        $("#switchCheckDefaultEdit").prop("checked", data.data[0]["PCREDITO"]);

        $("#txtPassEdit").val(data.data[0]["CONTRA"]);
        $("#txtNameEdit").val(data.data[0]["NOMUSU"]);
        if (
          parseInt(data.data[0]["ANOING"]) != 0 &&
          parseInt(data.data[0]["NUMEMP"]) != 0 &&
          data.data[0]["ANOING"] != undefined &&
          data.data[0]["NUMEMP"] != undefined
        ) {
          var anoing = data.data[0]["ANOING"];
          var numemp = data.data[0]["NUMEMP"];
          fetch(
            `/API.LovablePHP/ZLO0015P/ListEmpleadosFind/?tipo=${anoing}&proveedor=${numemp.padStart(
              2,
              "0"
            )}`
          )
            .then((res) =>
              res.ok ? res.json() : Promise.reject(res.statusText)
            )
            .then((data) => {
              if (data.code == 200) {
                $("#empleadoIdEdit").val(
                  anoing + "-" + numemp + "   " + data.data[0]["MAENO1"]
                );
                $("#empleadoId2").val(anoing + "-" + numemp + "");
              } else {
                $("#empleadoIdEdit").val("Selecciona un empleado");
              }
            });
        } else {
          $("#empleadoIdEdit").val("Selecciona un empleado");
        }
        if (
          data.data[0]["CODCIA"] != undefined &&
          parseInt(data.data[0]["CODCIA"]) != 0
        ) {
          $("#companiaIdEdit").val(data.data[0]["CODCIA"].padStart(2, "0"));
        } else {
          $("#companiaIdEdit").val(0);
        }
        $("#nivelEdit").val(data.data[0]["NIVEL"]);
        if (
          data.data[0]["PROVE1"] != undefined &&
          data.data[0]["PROVE2"] != undefined &&
          parseInt(data.data[0]["PROVE1"]) != 0 &&
          parseInt(data.data[0]["PROVE2"]) != 0
        ) {
          //AGREGAR UNA CONSULTA DE NOMBRE DE PROVEEDORES Y PANTALLA PARA ASIGNAR USUARIOS APENAS CREADO UN PROGRAMA NUEVO
          var prov1 = data.data[0]["PROVE1"];
          var prov2 = data.data[0]["PROVE2"];
          fetch(
            `/API.LovablePHP/ZLO0015P/ProveedoresFind/?tipo=${prov1}&proveedor=${prov2}`
          )
            .then((res) =>
              res.ok ? res.json() : Promise.reject(res.statusText)
            )
            .then((data) => {
              if (data.code == 200) {
                $("#proveedorIdEdit").val(
                  prov1 + "-" + prov2 + "   " + data.data[0]["ARCNOM"]
                );
              } else {
                $("#proveedorIdEdit").val("Selecciona un proveedor");
              }
            });
        } else {
          $("#proveedorIdEdit").val("Selecciona un proveedor");
        }
        var permisos = data.data[0]["PERESP"];
        if (permisos.includes("E")) {
          $("#permisosEsp1Edit").prop("checked", true);
        }
        if (permisos.includes("A")) {
          $("#permisosEsp2Edit").prop("checked", true);
        }
        var permisosTBL = data.data[0]["PERCAS"];
        if (permisosTBL.includes("S")) {
          $("#permisosTBLEdit").prop("checked", true);
        } else {
          $("#permisosTBLEdit").prop("checked", false);
        }

        var permisosTBLIN = data.data[0]["PERCIN"];
        if (permisosTBLIN.includes("S")) {
          $("#permisosTBLINEdit").prop("checked", true);
        } else {
          $("#permisosTBLINEdit").prop("checked", false);
        }

        var permisosCXP = data.data[0]["PERCXP"];
        if (permisosCXP.includes("S")) {
          $("#permisosCXPEdit").prop("checked", true);
        } else {
          $("#permisosCXPEdit").prop("checked", false);
        }
        var permisosFAC = data.data[0]["PERFAC"];
        if (permisosFAC.includes("S")) {
          $("#permisosFACEdit").prop("checked", true);
        } else {
          $("#permisosFACEdit").prop("checked", false);
        }
        var permisosREQ = data.data[0]["PERREQ"];
        function numberToBools(num) {
          return {
            a: Boolean(num & 4),
            b: Boolean(num & 2),
            c: Boolean(num & 1)
          };
        }
        const { a, b, c } = numberToBools(permisosREQ);
        $("#permisosREQdigEdit").prop("checked", a);
        $("#permisosREQediEdit").prop("checked", b);
        $("#permisosREQeliEdit").prop("checked", c);
        programasAsignadosEdit = data.data[0]["PROGRAMAS"];
        departamentosUsuarioEdit = data.data[0]["AREAS"];
        agrupacionesAsignadasEdit = data.data[0]["AGRUPA"];
        $("#tbDetallesDepaEdit").empty();
        $("#tbDetallesDepaEdit").append(
          `<tr><td class="p-0 p-2 m-0" colspan="2"><span id="depaFixedEdit"></span></td></tr>`
        );
        /*if (departamentosUsuarioEdit.length > 0) {
            var splitDepa = departamentosUsuarioEdit[0].split("-");
            var depa = splitDepa[0];
            var cod = splitDepa[1];
            var desc = $("#cbbDepartamentosEdit option[value='" + depa + "-" + cod + "']").text();
            $("#depaFixedEdit").text(desc);

        }*/
        if (departamentosUsuarioEdit.length > 0) {
          $("#divDepartamentosEdit").removeClass("d-none");
          for (let i = 0; i < departamentosUsuarioEdit.length; i++) {

            var splitDepa = departamentosUsuarioEdit[i].split("-");
            var depa = splitDepa[0];
            var cod = splitDepa[1];
            var desc = obtenerDescripcionDepartamento(depa, cod);
            var row =
              `<tr>
                            <td class="p-0 p-2 m-0">` +
              desc +
              `</td>
                            <td class="text-center p-0 p-2 m-0">
                                <input type="text" class="d-none" value="` +
              depa +
              "-" +
              cod +
              `" />
                                <button type="button" class="btn btn-danger" onclick="delRowEdit(this)"><i class="fas fa-trash-alt text-white"></i></button>
                            </td>
                        </tr>`;
            $("#tableDepartamentosEdit").append(row);
          }
        }
        tiposDocsEdit = data.data[0]["TIPOSDOC"];
        $("#tbTiposDetallesEdit").empty();
        $("#divTiposDocEdit").addClass("d-none");
        if (tiposDocsEdit.length > 0) {
          $("#divTiposDocEdit").removeClass("d-none");
          for (let i = 0; i < tiposDocsEdit.length; i++) {
            var valTipoDoc = tiposDocsEdit[i];
            var desc = $(
              "#tiposDocEdit option[value='" + valTipoDoc + "']"
            ).text();
            var row =
              `<tr>
                            <td class="p-0 p-2 m-0">` +
              desc +
              `</td>
                            <td class="text-center p-0 p-2 m-0">
                                <input type="text" class="d-none" value="` +
              valTipoDoc +
              `" />
                                <button type="button" class="btn btn-danger" onclick="delRowTiposEdit(this)"><i class="fas fa-trash-alt text-white"></i></button>
                            </td>
                        </tr>`;
            $("#tableTiposDocEdit").append(row);
          }
        }
        ciasAsignadosEdit = data.data[0]["CIAS"];
        $("#tbCiasDetallesEdit").empty();
        $("#divCiasEdit").addClass("d-none");
        if (ciasAsignadosEdit.length > 0) {
          $("#divCiasEdit").removeClass("d-none");
          for (let i = 0; i < ciasAsignadosEdit.length; i++) {
            var valCia = ciasAsignadosEdit[i];
            var desc = $(
              "#ciasSelectEdit option[value='" + valCia + "']"
            ).text();
            var row =
              `<tr>
                            <td class="p-0 p-2 m-0">` +
              desc +
              `</td>
                            <td class="text-center p-0 p-2 m-0">
                                <input type="text" class="d-none" value="` +
              valCia +
              `" />
                                <button type="button" class="btn btn-danger" onclick="delRowCiasEdit(this)"><i class="fas fa-trash-alt text-white"></i></button>
                            </td>
                        </tr>`;
            $("#tableCiasEdit").append(row);
          }
        }
        $("#txtOpcionEdit").change(function () {
          var modulo = $("#txtModuloEdit").val();
          var opcion = $("#txtOpcionEdit").val();
          var row = "";
          fetch(
            `/API.LovablePHP/Opc/ListPrg/?modulo=${modulo}&opcion=${opcion}`
          )
            .then((res) =>
              res.ok ? res.json() : Promise.reject(res.statusText)
            )
            .then((data) => {
              $("#divProgramasEdit").empty();
              if (data.code == 200) {
                $("#divProgramasEdit").append(` <hr>
                            <div class="table-responsive mt-3">
                                <table class="table table-bordered stripe table-hover" id="tableProgramasEdit" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="text-left">Programa</th>
                                            <th class="text-center">Código</th>
                                            <th class="text-center">Asignado</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbDetallesEdit">

                                    </tbody>
                                </table>
                            </div>`);
                for (let i = 0; i < data.data.length; i++) {
                  if (programasAsignadosEdit.includes(data.data[i]["CODIGO"])) {
                    row +=
                      `<tr>
                                    <td>` +
                      data.data[i]["DESCRP"] +
                      `</td>
                                    <td class="text-center">` +
                      data.data[i]["CODIGO"] +
                      `</td>
                                    <td class="text-center">
                                    <input type="text" class="codInputEdit d-none" value="` +
                      data.data[i]["CODIGO"] +
                      `" />
                                    <input type="checkbox" class="form-check-input checkId" checked onclick="asignarPrgEdit(this)" id="` +
                      data.data[i]["CODIGO"] +
                      `">
                                    </td>
                                </tr>`;
                  } else {
                    row +=
                      `<tr>
                                    <td>` +
                      data.data[i]["DESCRP"] +
                      `</td>
                                    <td class="text-center">` +
                      data.data[i]["CODIGO"] +
                      `</td>
                                    <td class="text-center">
                                    <input type="text" class="codInputEdit d-none" value="` +
                      data.data[i]["CODIGO"] +
                      `" />
                                    <input type="checkbox" class="form-check-input checkId" onclick="asignarPrgEdit(this)" id="` +
                      data.data[i]["CODIGO"] +
                      `">
                                    </td>
                                </tr>`;
                  }
                }
                $("#tbDetallesEdit").append(row);
              }
            });
        });
        $("#txtModuloEdit").val(0).trigger("change");
        $("#divProgramasEdit").empty();
        //
        const menuUsuario = $("#menuUsuarioEdit");
        if (menuUsuario.css("display") == "none") {
          menuUsuario.animate({
            height: "toggle",
          });
          let icon = $("#iconArrow6");
          icon.removeClass("fa-angles-down");
          icon.addClass("fa-angles-up");
        }
        //
        const menuDigitalizacion = $("#menuDigitalizacionEdit");
        if (menuDigitalizacion.css("display") != "none") {
          menuDigitalizacion.animate({
            height: "toggle",
          });
          let icon = $("#iconArrow7");
          icon.removeClass("fa-angles-up");
          icon.addClass("fa-angles-down");
        }
        //
        const menuAgrupaciones = $("#menuAgrupacionesEdit");
        if (menuAgrupaciones.css("display") != "none") {
          menuAgrupaciones.animate({
            height: "toggle",
          });
          let icon = $("#iconArrow8");
          icon.removeClass("fa-angles-up");
          icon.addClass("fa-angles-down");
        }
        //
        const menuAccesos = $("#menuAccesosEdit");
        if (menuAccesos.css("display") != "none") {
          menuAccesos.animate({
            height: "toggle",
          });
          let icon = $("#iconArrow9");
          icon.removeClass("fa-angles-up");
          icon.addClass("fa-angles-down");
        }
        const menuCXP = $("#menuCuentasEdit");
        if (menuCXP.css("display") != "none") {
          menuCXP.animate({
            height: "toggle",
          });
          let icon = $("#iconArrow10");
          icon.removeClass("fa-angles-up");
          icon.addClass("fa-angles-down");
        }
        const menuFAC = $("#menuFacturasEdit");
        if (menuFAC.css("display") != "none") {
          menuFAC.animate({
            height: "toggle",
          });
          let icon = $("#iconArrow15");
          icon.removeClass("fa-angles-up");
          icon.addClass("fa-angles-down");
        }
        //
        const menuTableroEdit = $("#menuTableroEdit");
        if (menuTableroEdit.css("display") != "none") {
          menuTableroEdit.animate({
            height: "toggle",
          });
          let icon = $("#iconArrow13");
          icon.removeClass("fa-angles-up");
          icon.addClass("fa-angles-down");
        }
        const menuCreditosEdit = $("#menuCreditosEdit");
        if (menuCreditosEdit.css("display") != "none") {
          menuCreditosEdit.animate({
            height: "toggle",
          });
          let icon = $("#iconArrow17");
          icon.removeClass("fa-angles-up");
          icon.addClass("fa-angles-down");
        }
        //
        $("#AllckEdit").prop("checked", false);
        $(".checkAgrupEdit").prop("checked", false);
        setTimeout(() => {
          $("#modalEdit").modal("show");
          if (agrupacionesAsignadasEdit.length > 0) {
            for (let k = 0; k < agrupacionesAsignadasEdit.length; k++) {
              $(
                ".checkAgrupEdit[value='" + agrupacionesAsignadasEdit[k] + "']"
              ).prop("checked", true);
            }
          }
        }, 300);
      }
    });
}

function asignarPrgEdit(check) {
  var codigo = $(check).closest("td").find(".codInputEdit").val();
  if (check.checked) {
    if (!programasAsignadosEdit.includes(codigo)) {
      programasAsignadosEdit.push(codigo);
    }
  } else {
    if (programasAsignadosEdit.includes(codigo)) {
      programasAsignadosEdit.splice(programasAsignadosEdit.indexOf(codigo), 1);
    }
  }
}



function saveUserEdit() {
  var codusu = $("#txtUserEdit").text();
  var contra = $("#txtPassEdit").val().trim();
  var nomusu = $("#txtNameEdit").val();
  var pcredito = $("#switchCheckDefaultEdit").prop("checked");
  var empleIdEdit = $("#empleadoId2").val();
  if (codusu == "" || contra == "" || nomusu == "") {
    $("#lblErrorEdit").text("**Debe llenar todos los campos**");
    return;
  } else {
    $("#lblErrorEdit").text(" ");
    var anoing = empleIdEdit.split("-")[0];
    var numemp = empleIdEdit.split("-")[1];
    var cia = $("#companiaIdEdit").val();
    var nivel = $("#nivelEdit").val();
    var prov1 = proveIdEdit.split("-")[0];
    var prov2 = proveIdEdit.split("-")[1];
    var peresp = [];
    if (
      $("#permisosEsp1Edit").is(":checked") ||
      $("#permisosEsp2Edit").is(":checked")
    ) {
      if ($("#permisosEsp1Edit").is(":checked")) {
        peresp.push("S-E");
      }
      if ($("#permisosEsp2Edit").is(":checked")) {
        peresp.push("S-A");
      }
    } else {
      peresp[0] = "N";
    }
    let percas = "";
    if ($("#permisosTBLEdit").is(":checked")) {
      percas = "S";
    } else {
      percas = "N";
    }

    let percasin = "";
    if ($("#permisosTBLINEdit").is(":checked")) {
      percasin = "S";
    } else {
      percasin = "N";
    }

    let percxp = "";
    if ($("#permisosCXPEdit").is(":checked")) {
      percxp = "S";
    } else {
      percxp = "N";
    }
    let perfac = "";
    if ($("#permisosFACEdit").is(":checked")) {
      perfac = "S";
    } else {
      perfac = "N";
    }

    let permisosREQdigEdit = $("#permisosREQdigEdit").is(":checked");
    let permisosREQediEdit = $("#permisosREQediEdit").is(":checked");
    let permisosREQeliEdit = $("#permisosREQeliEdit").is(":checked");

    function getCombinacion(a, b, c) {
      return (a << 2) | (b << 1) | c;
    }
    let perreq = getCombinacion(permisosREQdigEdit, permisosREQediEdit, permisosREQeliEdit).toString();
    console.log(perreq);
    var usugra = '<?php echo $_SESSION["CODUSU"];?>';
    var fecgra = '<?php echo date("Y-m-d");?>'.replace(/-/g, "");
    var data = {
      CODUSU: codusu,
      CONTRA: contra,
      NOMUSU: nomusu,
      ANOING: anoing == "" ? "0" : anoing,
      NUMEMP: numemp == undefined ? "0" : numemp.substring(0, 4),
      CIA: cia,
      NIVEL: nivel,
      PROV1: prov1 == "" ? "0" : prov1,
      PROV2: prov2 == undefined ? "0" : prov2,
      PERESP: peresp,
      PERCXP: percxp,
      PERFAC: perfac,
      PERREQ: perreq,
      PERCAS: percas,
      PCREDITO: pcredito,
      PERCIN: percasin,
      PROGRAMAS: programasAsignadosEdit,
      USUGRA: usugra,
      FECGRA: fecgra,
      AREAS: departamentosUsuarioEdit,
      TIPOSDOC: tiposDocsEdit,
      AGRUPA: agrupacionesAsignadasEdit,
      CIAS: ciasAsignadosEdit,
    };
    console.log("[SAVE USER - EDITAR] Datos a enviar al backend:", JSON.stringify(data, null, 2));
    console.log("[SAVE USER - EDITAR] AGRUPA (agrupaciones seleccionadas):", agrupacionesAsignadasEdit, "| Total:", agrupacionesAsignadasEdit.length);
    fetch(`/API.LovablePHP/Users/EDIT/`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(data),
    })
      .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
      .then((data) => {
        if (data.code == 200) {
          programasAsignadosEdit = [];
          empleIdEdit = "";
          proveIdEdit = "";
          $("#lblErrorEdit").text(" ");
          $("#modalEdit").modal("hide");
          $("#tbUsers").DataTable().ajax.reload();
          Swal.fire({
            title: "Usuario actualizado exitosamente",
            icon: "success",
          });
        } else {
          $("#lblErrorEdit").text("Ha ocurrido un error...");
        }
      });
  }
}

function cleanProveedoresEdit() {
  $("#proveedorIdEdit").val("Selecciona un proveedor");
  proveIdEdit = "";
}

function cleanEmpleadosEdit() {
  $("#empleadoIdEdit").val("Selecciona un empleado");
  $("#depaFixedEdit").text("");
  $("#divDepartamentosEdit").addClass("d-none");
  $("#empleadoId2").val("0-0");
  empleIdEdit = "";
  departamentosUsuarioEdit = [0];
}
//PROVEEDORES EDIT
function showProveedoresEdit() {
  $("#modalEdit").modal("hide");
  $("#tbProveedoresEdit thead input").val("").keyup();
  $("#modalProveedoresEdit").modal("show");
}

function sendProveedorEdit(row) {
  var tr = $(row).closest("tr");
  var tds = tr.find("td");
  var desc = tds.eq(2).text();
  var tipo = tds.eq(0).text();
  var id = tds.eq(1).text();
  tipo = tipo.padStart(2, "0");
  id = id.padStart(4, "0");
  proveIdEdit = tipo + "-" + id;
  $("#proveedorIdEdit").val(proveIdEdit + "   " + desc);
  $("#modalProveedoresEdit").modal("hide");
  $("#modalEdit").modal("show");
}

function closeProveedorEdit() {
  $("#modalProveedoresEdit").modal("hide");
  $("#modalEdit").modal("show");
}
//EMPLEADOS EDIT
function showEmpleadosEdit() {
  $("#modalEdit").modal("hide");
  $("#tbEmpleadosEdit thead input").val("").keyup();
  $("#modalEmpleadosEdit").modal("show");
}

function sendEmpleadosEdit(row) {
  var tr = $(row).closest("tr");
  var tds = tr.find("td");
  var desc = tds.eq(2).text();
  var tipo = tds.eq(0).text();
  var id = tds.eq(1).text();
  tipo = tipo.padStart(2, "0");
  id = id.padStart(4, "0");
  empleIdEdit = tipo + "-" + id;

  var dep = tds.eq(3).text();
  var splitDepa = dep.split("-");
  var depa = splitDepa[0];
  var cod = splitDepa[1];
  var descDepa = obtenerDescripcionDepartamento(depa, cod);
  departamentosUsuarioEdit[0] = depa + "-" + cod;
  $("#depaFixedEdit").text(descDepa);
  $("#divDepartamentosEdit").removeClass("d-none");
  // Asigna los valores a los campos de entrada y muestra el modal de edición
  $("#empleadoIdEdit").val(empleIdEdit + "   " + desc);
  $("#empleadoId2").val(empleIdEdit);
  // Oculta el modal de empleados y muestra el modal de edición
  $("#modalEmpleadosEdit").modal("hide");
  $("#modalEdit").modal("show");
}

// Función para cerrar el modal de edición de empleados y mostrar el modal de edición
function closeEmpleadosEdit() {
  $("#modalEmpleadosEdit").modal("hide");
  $("#modalEdit").modal("show");
}

// Función para animar el menú 1
function animateMenu1() {
  let icon = $("#iconArrow1");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de usuario
  $("#menuUsuario").animate({
    height: "toggle",
  });
}

// Función para animar el menú 3
function animateMenu3() {
  let icon = $("#iconArrow3");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de digitalización
  $("#menuDigitalizacion").animate({
    height: "toggle",
  });
}

// Función para animar el menú 4
function animateMenu4() {
  let icon = $("#iconArrow4");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de agrupaciones
  $("#menuAgrupaciones").animate({
    height: "toggle",
  });
}

// Función para animar el menú 5
function animateMenu5() {
  let icon = $("#iconArrow5");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de accesos
  $("#menuAccesos").animate({
    height: "toggle",
  });
}

// Función para animar el menú 6
function animateMenu6() {
  let icon = $("#iconArrow6");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de usuario
  $("#menuUsuarioEdit").animate({
    height: "toggle",
  });
}

// Función para animar el menú 7
function animateMenu7() {
  let icon = $("#iconArrow7");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de digitalización
  $("#menuDigitalizacionEdit").animate({
    height: "toggle",
  });
}

// Función para animar el menú 8
function animateMenu8() {
  let icon = $("#iconArrow8");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de agrupaciones
  $("#menuAgrupacionesEdit").animate({
    height: "toggle",
  });
}

// Función para animar el menú 9
function animateMenu9() {
  let icon = $("#iconArrow9");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de accesos
  $("#menuAccesosEdit").animate({
    height: "toggle",
  });
}

// Función para animar el menú 10
function animateMenu10() {
  let icon = $("#iconArrow10");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de digitalización
  $("#menuCuentasEdit").animate({
    height: "toggle",
  });
}

// Función para animar el menú 11
function animateMenu11() {
  let icon = $("#iconArrow11");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de digitalización
  $("#menuCuentas").animate({
    height: "toggle",
  });
}

// Función para animar el menú 12
function animateMenu12() {
  let icon = $("#iconArrow12");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de digitalización
  $("#menuTablero").animate({
    height: "toggle",
  });
}

// Función para animar el menú 13
function animateMenu13() {
  let icon = $("#iconArrow13");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de digitalización
  $("#menuTableroEdit").animate({
    height: "toggle",
  });
}
// Función para animar el menú 14
function animateMenu14() {
  let icon = $("#iconArrow14");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de digitalización
  $("#menuFacturas").animate({
    height: "toggle",
  });
}
// Función para animar el menú 15
function animateMenu15() {
  let icon = $("#iconArrow15");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de digitalización
  $("#menuFacturasEdit").animate({
    height: "toggle",
  });
}

// Función para animar el menú 16
function animateMenu16() {
  let icon = $("#iconArrow16");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de digitalización
  $("#menuCreditos").animate({
    height: "toggle",
  });
}
// Función para animar el menú 17
function animateMenu17() {
  let icon = $("#iconArrow17");
  // Cambia la clase del ícono dependiendo de su estado actual
  if (icon.hasClass("fa-angles-up")) {
    icon.removeClass("fa-angles-up");
    icon.addClass("fa-angles-down");
  } else {
    icon.removeClass("fa-angles-down");
    icon.addClass("fa-angles-up");
  }
  // Anima el menú de edición de digitalización
  $("#menuCreditosEdit").animate({
    height: "toggle",
  });
}