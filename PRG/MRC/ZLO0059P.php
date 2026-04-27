<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
    <link rel="stylesheet" href="../../assets/css/vendors/select2.min.css">

</head>

<body>
    <?php
    include '../../layout.php';
    ?>
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0 ms-2">
                <li class="breadcrumb-item">
                    <span>Impresiones gráficas / Consumo </span>
                </li>
                <li class="breadcrumb-item active"><span>ZLO0059P</span></li>
            </ol>
        </nav>
    </div>
    </header>
    <div id="body-div" class="body flex-grow-1">
        <div class="card mb-5">
            <div class="card-header">
                <h1 class="fs-4 mb-1 mt-2 text-center">Portafolio Publicitario</h1>
            </div>
            <div class="card-body">
                <form>
                    <div class="row mb-2">
                        <div class="col-sm-12">

                            <div class="float-sm-end">

                                <button type="button" class="btn btn-primary" onclick="modalItem(true)"><i
                                        class="fa-solid fa-plus"></i> Agregar</button>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-4 mt-2">
                            <label>Ubicación:</label>
                            <select class="form-select" onchange="filter(6)" id="ubicacionFiltro" name="ubicacion">
                                <option value="">Todos</option>
                                <option value="Honduras">Honduras</option>
                                <option value="2">Centroamérica</option>
                            </select>
                        </div>
                        <div class="col-sm-12 col-lg-4 mt-2">
                            <label>Categoria:</label>
                            <select class="form-select" id="filtroCategoria" onchange="filter(7)" name="tipo">
                                <option value="">Todos</option>
                                <option value="Tiendas">Tiendas</option>
                                <option value="Distribuidor">Distribuidores</option>
                                <option value="Vitrinas">Vitrinas</option>
                            </select>
                        </div>
                        <div class="col-sm-12 col-lg-4 mt-2">
                            <label>Tipo de cambio</label>
                            <select class="form-select" id="filtroTipo" onchange="filter(8)" name="subcategoria">
                                <option value="">Todos</option>
                                <option value="Externo">Externo</option>
                                <option value="Interno">Interno</option>
                            </select>
                        </div>
                        <div class="table-responsive mb-2 mt-3">
                            <table id="table" class="table stripe " style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="no-export"></th>
                                        <th>ID </th>
                                        <th>Tipo Cliente</th>
                                        <th>Codigo Cliente</th>
                                        <th>Cliente</th>
                                        <th>Nombre</th>
                                        <th>Ubicacion</th>
                                        <th>Categoria</th>
                                        <th>Tipo de cambio</th>
                                        <th>Area</th>
                                        <th>Margen</th>
                                        <th>Tamaño</th>
                                        <th>Cantidad</th>
                                        <th>Orientacion</th>
                                        <th>Descripción</th>
                                        <th class="no-export">Botones</th>
                                        <th class="d-none">Catalogo</th>
                                        <th class="d-none">Materiales</th>
                                    </tr>
                                </thead>
                                <tbody id="table-body">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalMaterial" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Selecciona los materiales</h1>

                    <button type="button" class="btn-close" data-bs-target="#modalForm" data-bs-toggle="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="float-sm-start">
                                <label class="form-label" for="materialesSeleccionados">Materiales
                                    Seleccionados:</label>
                                <select id="materialesSeleccionados" class="form-select d-block" multiple="multiple"
                                    style="width: 100%;">
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="table-container ">
                                <table id="tbMaterial" class="table stripe table-hover " style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="text-black text-start">Tipo</th>
                                            <th class="text-black text-start">Código</th>
                                            <th class="text-black text-start">Descripción</th>
                                            <th class="text-black text-start">Fecha</th>
                                            <th class="text-black text-start">Existencia</th>
                                            <th class="text-black text-start">Cost./Unit.</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button onclick="sendMaterialesSeleccionados()" data-bs-target="#modalForm" data-bs-toggle="modal"
                        class="btn btn-primary">Seleccionar</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalClientes" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Selecciona un cliente</h1>

                    <button type="button" class="btn-close" onclick="$('#modalClientes').modal('hide')"></button>
                </div>
                <div class="modal-body">
                    <div class="table-container ">
                        <table id="tbClientes" class="table stripe table-hover " style="width:100%">
                            <thead>
                                <tr>
                                    <th class="text-black text-start">Tipo</th>
                                    <th class="text-black text-start">Código</th>
                                    <th class="text-black text-start">Cliente</th>
                                    <th class="text-black text-start">Ciudad</th>
                                    <th class="d-none">Codpai</th>
                                    <th class="d-none">Codciu</th>
                                </tr>
                            </thead>
                            <tbody id="tbClientesBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="reqModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <form class="needs-validation" novalidate>
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="reqModalLabel">Agregar registro</h1>
                        <button type="button" onclick="cancelar()" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-sm-12 col-lg-6 mb-1 ">
                                <label class="form-label" for="cliente">Cliente</label>
                                <span data-bs-target="#modalClientes" data-bs-toggle="modal">
                                    <input type="text" id="cliente" class="form-select" required>
                                </span>
                                <input type="text" id="clieId" class="d-none">
                                <div class="invalid-feedback">
                                    Ingrese el cliente
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-6 mb-1 ">
                                <label class="form-label" for="nombre">Nombre</label>
                                <input class="form-control" type="text" id="nombre">
                                <div class="invalid-feedback">
                                    Ingrese el nombre
                                </div>
                            </div>
                            <div class="col-sm-4 col-lg-3 mb-1">
                                <label class="form-label" for="pais">Pais</label>
                                <select onchange="paisesChange()" id="pais" class="form-select d-block"
                                    style="width: 100%; " required>
                                </select>
                                <div class="invalid-feedback">
                                    Seleccione un pais
                                </div>
                            </div>
                            <div class="col-sm-4 col-lg-3 mb-1">
                                <label class="form-label" for="departamento">Departamento</label>
                                <select id="departamento" class="form-select d-block" style="width: 100%;" required>
                                </select>
                                <div class="invalid-feedback">
                                    Seleccione un departamento
                                </div>
                            </div>
                            <div class="col-sm-4 col-lg-6 mb-1">
                                <label class="form-label" for="ciudad">Ciudad</label>
                                <select id="ciudad" class="form-select d-block" style="width: 100%;" required>
                                </select>
                                <div class="invalid-feedback">
                                    Seleccione una ciudad
                                </div>
                            </div>
                            <div class="col-sm-4 col-lg-6 mb-1">
                                <label class="form-label" for="categoria">Categoria</label>
                                <select onchange="categoriaChange()" id="categoria" class="form-select d-block"
                                    style="width: 100%;" required>
                                    <option selected value="T">Tienda</option>
                                    <option value="V">Vitrina</option>
                                    <option value="D">Distribuidor</option>
                                </select>
                                <div class="invalid-feedback">
                                    Seleccione la categoria
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-6 mb-1">
                                <label class="form-label" for="catalogo">Catálogo</label>
                                <select id="catalogo" class="form-select d-block" multiple="multiple"
                                    style="width: 100%;" required>
                                </select>
                                <div class="invalid-feedback">
                                    Elija un catalogo
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3 mb-1">
                                <label class="form-label" for="area-ancho">Area Ancho</label>
                                <input type="number" id="area-ancho" class="form-control" min="1" required>
                                <div class="invalid-feedback">
                                    Ingrese el ancho del area (mínimo 1)
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3 mb-1">
                                <label class="form-label" for="area-alto">Area Alto</label>
                                <input type="number" id="area-alto" class="form-control" min="1" required>
                                <div class="invalid-feedback">
                                    Ingrese el alto del area (mínimo 1)
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3 mb-1">
                                <label class="form-label" for="margen-ancho">Margen Ancho</label>
                                <input type="number" id="margen-ancho" class="form-control" min="1" required>
                                <div class="invalid-feedback">
                                    Ingrese el ancho del margen (mínimo 1)
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-3 mb-1">
                                <label class="form-label" for="margen-alto">Margen Alto</label>
                                <input type="number" id="margen-alto" class="form-control" min="1" required>
                                <div class="invalid-feedback">
                                    Ingrese el alto del margen (mínimo 1)
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-3 mb-1 mt-2">
                                <label class="form-label" for="orientacion">Orientacion</label>
                                <div class="form-check">
                                    <input id="horizontal" value="H" name="orientacion" type="radio"
                                        class="form-check-input" checked="" required>
                                    <label class="form-check-label" for="horizontal">Horizontal</label>
                                </div>
                                <div class="form-check">
                                    <input id="vertical" name="orientacion" value="V" type="radio"
                                        class="form-check-input" required>
                                    <label class="form-check-label" for="vertical">Vertical</label>
                                    <div class="invalid-feedback">
                                        Elija una orientacion
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-3 mb-1 mt-2">
                                <label class="form-label" for="cambio">Tipo de cambio</label>
                                <div class="form-check">
                                    <input id="externo" name="cambio" value="E" type="radio" class="form-check-input"
                                        checked required>
                                    <label class="form-check-label" for="externo">Externo</label>
                                </div>
                                <div class="form-check">
                                    <input id="interno" name="cambio" value="I" type="radio" class="form-check-input"
                                        required>
                                    <label class="form-check-label" for="interno">Interno</label>
                                    <div class="invalid-feedback">
                                        Elija un cambio
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-12 col-lg-6 mb-1 mt-2">
                                <label class="form-label" for="cambio">Agregar Imagenes</label>
                                <span class="badge text-bg-primary" style="display: none">Imagenes seleccionadas</span>
                                <input id="archivos" type="file" multiple class="form-control"
                                    onchange="seleccionarArchivos()">
                                <input id="archivoCambiado" onchange="changeImg()" type="file" class="d-none">
                                <input id="archivoAniadido" onchange="addImg()" type="file" class="d-none">
                            </div>
                            <div class="col-sm-12 col-lg-6 mb-1">
                                <label class="form-label" for="materiales">Materiales</label>
                                <button data-bs-target="#modalMaterial" type="button"
                                    onclick="buttonSeeleccionaMaterialClick()" name="materiales mb-2"
                                    style="width: 100%;" data-bs-toggle="modal" class="btn btn-light d-block">Seleccione
                                    los materiales</button>
                                <div class="mt-2">
                                    <select required id="materiales" onchange="materialesChange()"
                                        class="form-select d-block mt-2" multiple="multiple" style="width: 100%;">
                                    </select>
                                </div>
                                <div class="invalid-feedback">
                                    Seleccione uno o mas materiales
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-6 mb-1">
                                <label class="form-label" for="cantidad">Cantidad</label>
                                <input type="text" id="cantidad" class="form-control" required>
                                <div class="invalid-feedback">
                                    Ingrese la cantidad
                                </div>
                            </div>
                            <div class="col-sm-12 col-lg-12 mb-1">
                                <label class="form-label" for="descripcion">Descripcion</label>
                                <textarea type="text" id="descripcion" class="form-control"></textarea>
                            </div>


                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger text-white" data-bs-dismiss="modal"
                            onclick="cancelar()">Cancelar</button>
                        <button type="submit" class="btn btn-primary text-white">Guardar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="reqModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="reqModalLabel">Agregar registro</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h3>¿Quieres eliminar este registro?</h3>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger text-white" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary text-white" onclick="eliminar()">Eliminar</button>
                </div>
            </div>
        </div>
    </div>
</body>

<script src="../../assets/js/vendors/select2.min.js"></script>

<script>
    let anioCierre = 0;
    let mesCierre = 0;
    const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    let table1 = initializeDataTablePortafolio();
    let tableClie = initializeDataTableClientes();
    let isInsert = true;
    let idEditar = 0;
    const materialSeleccion = []
    let imagenesSeleccion = []
    let imgCambiar = {}

    document.addEventListener("DOMContentLoaded", (event) => {
        getfechaProceso();
        initializeSelect2();
        getData();
    });

    function initializeDataTableClientes() {
        extrasDataTableClientes();

        const tableClie = $('#tbClientes').DataTable({

            "language": {
                "url": 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
            },
            "pageLength": 15,
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "/API.LovablePHP/ZLO0050P/ListClientes",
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
                error: function (xhr, status, error) {
                    console.log(error);
                    requestError = true;
                }
            },
            "ordering": false,
            "dom": 'rtip',
            "autoWidth": false,
            "columnDefs": [
                { "width": "10%", "targets": 0, "orderable": false },
                { "width": "10%", "targets": 1, "orderable": false },
                { "width": "50%", "targets": 2, "orderable": false },
                { "width": "30%", "targets": 3, "orderable": false },
                { "width": "1%", "targets": 4, "orderable": false, "class": "d-none" },
                { "width": "1%", "targets": 5, "orderable": false, "class": "d-none" },
            ],
            "columns": [
                {
                    "data": "MAEC19",
                },
                {
                    "data": "MAENU3",
                },
                {
                    "data": "MAENO4"
                },
                {
                    "data": "CIUDES"
                },
                {
                    "data": "MAE003"
                },
                {
                    "data": "CIUDAD"
                }
            ],

            "drawCallback": function () {
                $('#tbClientes tbody tr').on('click', function () {
                    sendCliente(this);
                });
            }
        });
        return tableClie;
    }

    function initializeDataTablePortafolio() {
        return $("#table").DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
            },
            pageLength: 10,
            ajax: {
                url: '/API.LovablePHP/ZLO0059P/List',
                type: "POST",
                contentType: "application/json",
            },
            ordering: false,
            dom: "Bti",
            buttons: [
                {
                    extend: "excelHtml5",
                    text: '<i class="fa-solid fa-file-excel"></i> <b>Enviar a Excel</b>',
                    className: "btn btn-success text-light fs-6 my-2",
                    title: "Portafolio Publicitario",
                    filename: "Portafolio-Publicitario",
                    exportOptions: {
                        columns: ":not(.no-export)",
                        format: {
                            body: function (data) {
                                try {
                                    const json = JSON.parse(data);

                                    if (Array.isArray(json) && json.length > 0) {
                                        // Obtiene todas las propiedades de los objetos del arreglo
                                        const keys = Object.keys(json[0]);

                                        // Si hay una propiedad llamada Catalogo o Material, las une
                                        if (keys.includes("Catalogo")) {
                                            return json.map(i => i.Catalogo).join(", ");
                                        }
                                        if (keys.includes("Material")) {
                                            return json.map(i => i.Material).join(", ");
                                        }

                                        // Si tiene otra estructura, muestra algo representativo
                                        return json.map(i => JSON.stringify(i)).join(", ");
                                    }

                                    // Si es objeto simple
                                    if (typeof json === "object") {
                                        if (json.Catalogo) return json.Catalogo;
                                        if (json.Material) return json.Material;
                                        return Object.values(json).join(", ");
                                    }

                                    return data;
                                } catch (error) {
                                    return data;
                                }
                            }
                        }
                    }
                }
            ],
            processing: true,
            columns: [
                {
                    className: 'dt-control',
                    orderable: false,
                    data: null,
                    defaultContent: ''
                },
                { data: "IDPTPB", title: "ID" },
                { data: "TIPO", title: "Tipo Cliente", class: "text-end" },
                { data: "NUMCLI", title: "Codigo Cliente", class: "text-end" },
                {
                    data: "NOMBRE",
                    title: "Cliente",
                    class: "text-end",
                    render: function (data, type, row) {
                        if (data) {
                            return data.toLowerCase().replace(/\b\w/g, function (l) {
                                return l.toUpperCase();
                            });
                        }
                        return data;
                    }
                },
                { data: "NOMBREALFABETICO", title: "Nombre", class: "text-end" },
                {
                    data: "LUGAR",
                    title: "Ubicacion",
                    class: "text-end",
                    render: function (data, type, row) {
                        if (data) {
                            return data.toLowerCase().replace(/\b\w/g, function (l) {
                                return l.toUpperCase();
                            });
                        }
                        return data;
                    }
                },
                { data: "CATEGORIA", title: "Categoria", class: "text-end" },
                { data: "CAMBIOTIPO", title: "Tipo de cambio", class: "text-end" },
                { data: "AREA", title: "Area", class: "text-end" },
                { data: "MARGEN", title: "Margen", class: "text-end" },
                { data: "TAMANIO", title: "Tamaño", class: "text-end" },
                { data: "CANTID", title: "Cantidad", class: "text-end" },
                { data: "ORIENTACION", title: "Orientacion", class: "text-end" },
                { data: "DESCRP", title: "Descripción", class: "text-end" },
                {
                    data: null, render: (data, type, row) =>
                        `<button class="btn btn-warning mb-1" type="button" onclick='modalEdit(${JSON.stringify(row)})' ><i class="fa-solid fa-pen text-white fw-bold"></i></button>
                            <button class="btn btn-danger d-block" type="button" onclick='modalDelete(${JSON.stringify(row)})'><i class="fa-solid fa-trash-can text-white fw-bold"></i></button>`

                },
                { data: "CATALOGO", title: "Catalogo", class: "text-end d-none" },
                { data: "MATERIALES", title: "Materiales", class: "text-end d-none" }
            ]
        });
    }

    function initializeSelect2() {
        $('#departamento').select2({
            dropdownParent: $('#modalForm')
        });
        $('#pais').select2({
            dropdownParent: $('#modalForm')
        });
        $('#ciudad').select2({
            dropdownParent: $('#modalForm')
        });
        $('#catalogo').select2({
            dropdownParent: $('#modalForm')
        });
        $('#materiales').select2({
            dropdownParent: $('#modalForm')
        });
        $('#materialesSeleccionados').select2({
            dropdownParent: $('#modalMaterial')
        });
    }

    function initializematerialTable() {
        //MATERIAL
        $('#tbMaterial thead th').each(function (index) {
            var title = $(this).text();

            if (index == 3) {
                $(this).html(
                    title +
                    '<br><input type="date" class="form-control mt-2 column-search" />'
                );

            } else {
                $(this).html(
                    title +
                    '<br><input type="text" oninput="this.value = this.value.toUpperCase()" class="form-control mt-2 column-search" />'
                );
            }
        });
        const tableMat = $('#tbMaterial').DataTable({
            "language": {
                "url": 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
            },
            "pageLength": 10,
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "/API.LovablePHP/ZLO0052P/ListMaterial",
                "type": "POST",
                "contentType": "application/json",
                "data": function (d) {
                    let data = JSON.stringify({
                        "anopro": anioCierre,
                        "mespro": mesCierre,
                        "draw": d.draw,
                        "start": d.start,
                        "length": d.length,
                        "search": d.search.value,
                        "columns": d.columns,
                        "order": d.order
                    })
                    return data;
                },
                error: function (xhr, status, error) {
                    console.error(error);
                    requestError = true;
                }
            },
            "ordering": false,
            "dom": 'rtip',
            "autoWidth": false,
            "columnDefs": [
                { "width": "10%", "targets": 0, "orderable": false },
                { "width": "10%", "targets": 1, "orderable": false },
                { "width": "30.2%", "targets": 2, "orderable": false },
                { "width": "16.6%", "targets": 3, "orderable": false },
                { "width": "16.6%", "targets": 4, "orderable": false },
                { "width": "16.6%", "targets": 5, "orderable": false }
            ],
            "columns": [
                {
                    "data": "TIPMAT",
                },
                {
                    "data": "NUMMAT",
                },
                {
                    "data": "MAED48",
                },
                {
                    "data": null,
                    "render": function (data, type, row) {
                        return formatFecha(row.FECMAT);
                    }
                },
                {
                    "data": null,
                    "render": function (data, type, row) {
                        return row.SALPCU == 0 ? " " : parseFloat(row.SALPCU);
                    }
                },
                {
                    "data": null,
                    "render": function (data, type, row) {
                        return row.PREPCU == 0 ? " " : parseFloat(row.PREPCU);
                    }
                },
            ],

            "drawCallback": function () {
                $('#tbMaterial tbody tr').on('click', function () {
                    selectMaterial(this);
                });
            }
        });
        $('#tbMaterial thead').on('keyup change', 'input.column-search', function () {
            var columnIndex = $(this).parent().index();
            var inputValue = $(this).val().trim();

            if (tableMat.column(columnIndex).search() !== inputValue) {
                tableMat
                    .column(columnIndex)
                    .search(inputValue)
                    .draw();
            }
        });
    }

    function filter(filtro) {

        let valor
        let regex = false
        let nSS = true
        switch (filtro) {
            case 6:
                if ($('#ubicacionFiltro').val() == 2) {
                    const paises = ["El Salvador", "Guatemala", "Nicaragua", "Costa Rica", "Panamá"];
                    regex = true
                    nSS = false
                    valor = paises.join("|");
                }
                else {
                    valor = $('#ubicacionFiltro').val()
                }
                break;

            case 7:
                valor = $('#filtroCategoria').val();
                break;

            case 8:
                valor = $('#filtroTipo').val();
                break;

            default:
                break;
        }
        table1.column(filtro).search(valor, regex, nSS).draw();
    }
    function extrasDataTableClientes() {
        $('#tbClientes thead th').each(function () {
            var title = $(this).text();
            $(this).html(title +
                '<br /><input type="text"  oninput="this.value = this.value.toUpperCase()" class="form-control mt-2"/>'
            );
        });

        $('#tbClientes thead input').on('keyup', function () {
            var columnIndex = $(this).parent().index();
            var inputValue = $(this).val().trim();

            if (tableClie.column(columnIndex).search() !== inputValue) {
                tableClie
                    .column(columnIndex)
                    .search(inputValue)
                    .draw();
            }
        });
    }

    let orw
    table1.on('click', 'td.dt-control', function (e) {
        orw = e
        let tr = e.target.closest('tr');
        let row = table1.row(tr);
        if (row.child.isShown()) {
            row.child.hide();
        } else {
            try {
                const content = formatPortafolioDetail(row.data());
                row.child(content).show();
            } catch (error) {
                console.error("Error al obtener detalles:", error);
            }
        }
    });

    function getData() {
        getPaises();
        getCatalogo()
    }

    function getCatalogo() {
        fetch('/API.LovablePHP/ZLO0059P/Catalogo')
            .then(response => response.json()).then(data => {
                let opciones = []

                for (let index = 0; index < data.data.length; index++) {
                    let nuevaOpcion = new Option(data.data[index].CATALG, data.data[index].ID, false, false)
                    opciones.push(nuevaOpcion)
                }
                $('#catalogo').append(opciones);

            });
    }
    function getPaises() {
        fetch('/API.LovablePHP/Ubicaciones/Paises')
            .then(response => response.json()).then(data => {
                let opciones = []

                for (let index = 0; index < data.data.length; index++) {
                    const pais = data.data[index].PAIDES.toLowerCase().replace(/\b\w/g, function (l) {
                        return l.toUpperCase();
                    });
                    let nuevaOpcion = new Option(pais, data.data[index].PAICOD, false, index === 0)
                    opciones.push(nuevaOpcion)
                }
                $('#pais').append(opciones).change();
            });
    }

    function getDepartamentos(codigoPais) {
        $('#departamento').empty();
        fetch(`/API.LovablePHP/Ubicaciones/FindDepartamentos/?id=${codigoPais}`)
            .then(response => response.json()).then(data => {
                let opciones = []

                for (let index = 0; index < data.data.length; index++) {
                    const departamento = data.data[index].DEPDE1.toLowerCase().replace(/\b\w/g, function (l) {
                        return l.toUpperCase();
                    });
                    opciones.push(new Option(departamento, data.data[index].DEPCO2, false, index === 0))
                }
                $('#departamento').append(opciones);
            });
        getCiudades(codigoPais);
    }

    function getCiudades(codigoPais) {

        $('#ciudad').empty();
        fetch(`/API.LovablePHP/Ubicaciones/FindCiudadesPais/?id=${codigoPais}`)
            .then(response => response.json()).then(data => {
                let opciones = []

                for (let index = 0; index < data.data.length; index++) {
                    const ciudades = data.data[index].CIUDES.toLowerCase().replace(/\b\w/g, function (l) {
                        return l.toUpperCase();
                    });
                    opciones.push(new Option(ciudades, data.data[index].CIUCOD, false, index === 0))
                }
                $('#ciudad').append(opciones);
            });
    }

    function getfechaProceso() {
        fetch('/API.LovablePHP/ZLO0050P/FechaProceso')
            .then(response => response.json())
            .then(data => {
                if (data.code == 200) {
                    anioCierre = parseInt(data.data[0].ANOPRO);
                    mesCierre = parseInt(data.data[0].MESPRO);
                    initializematerialTable();
                }
            });
    }
    function getList() {
        return fetch('/API.LovablePHP/ZLO0059P/List')
            .then(response => response.json())
    }

    function seleccionarArchivos() {
        imagenesSeleccion.length = 0
        archivos = document.getElementById('archivos').files;
        imagenesSeleccion.push(...archivos)
    }

    async function crearFileDesdeURL(url, nombreArchivo) { //URL A IMAGEN
        const response = await fetch(url);
        const blob = await response.blob();

        // Obtener el tipo MIME del blob (ej: image/jpeg, image/png)
        const tipo = blob.type;

        // Crear el archivo (File)
        const file = new File([blob], nombreArchivo, { type: tipo });

        return file;
    }

    function modalEdit(data) {
        console.log(data)
        $(".badge.text-bg-primary").show()

        limpiarSelectMateriales();

        const catalogosID = JSON.parse(data.CATALOGO).map(item => item.Id)
        const materialesID = JSON.parse(data.MATERIALES)
        const imagenes = []

        const urlsSource = data.URLS

        if (data.URLS != null && data.URLS.length > 0) {
            JSON.parse(data.URLS).forEach(async imagen => {
                let promesa = crearFileDesdeURL(imagen.URL, imagen.NombreDocumento)

                imagenes.push(promesa)
                await promesa.then(file => {
                    imagenesSeleccion.push(file);
                })
            })
        }
        let materialesOpciones = []

        for (let index = 0; index < materialesID.length; index++) {
            let valueString = materialesID[index].tipo.toString().concat(materialesID[index].codigo, materialesID[index].Fecha ?? ' ')
            materialesOpciones.push(new Option(materialesID[index].Material, valueString, true, true))

            const nuevoValor = {
                value: materialesID[index],
                id: valueString
            }
            materialSeleccion.push(nuevoValor)
        }

        modalItem(false);

        idEditar = data.IDPTPB
        $(".badge.text-bg-primary").text(`${imagenes.length} imagenes en este portafolio`)
        $('#materiales').append(materialesOpciones);
        $('#clieId').val(data.NUMCLI + '_' + data.TIPO);
        $('#cliente').val(data.NOMBRE);
        $("#nombre").val(data.NOMBREALFABETICO);
        $("#pais").val(data.PAIS)
        $("#departamento").val(data.DEPATO).change();
        $("#ciudad").val(data.CIUDAD).change();
        $("#categoria").val(data.CATEGR).change();
        $("#area-ancho").val(data.ARECHO)
        $("#area-alto").val(data.AREALT)
        $("#margen-ancho").val(data.MARCHO)
        $("#margen-alto").val(data.MARALT)
        $("#horizontal").prop('checked', data.ORNTCN == 'H')
        $("#vertical").prop('checked', data.ORNTCN == 'V')
        $("#externo").prop('checked', data.CAMBIO == 'E')
        $("#interno").prop('checked', data.CAMBIO == 'I')
        $("#cantidad").val(data.CANTID);
        $("#descripcion").val(data.DESCRP);
        $("#catalogo").val(catalogosID).change();

    }

    function modalDelete(data) {
        idEditar = data.IDPTPB
        $("#modalEliminar").modal('show');
    }

    function modalMaterial() {
        $("#modalMaterial").modal('show');
    }

    function modalItem(insert) {
        isInsert = insert
        $('#modalForm').modal('show');
    }

    function cancelar() {
        limpiarCampos();
    }

    function limpiarCampos() {

        $(".badge.text-bg-primary").hide()
        $(".needs-validation").removeClass("was-validated")

        limpiarSelectMateriales();
        getPaises();
        imagenesSeleccion = []
        $("#archivos").val(null)
        $("#nombre").val(null)
        $("#cliente").val(null)
        $("#categoria").val(null).change();
        $("#area-ancho").val(null)
        $("#area-alto").val(null)
        $("#margen-ancho").val(null)
        $("#margen-alto").val(null)
        $("#horizontal").prop('checked', true)
        $("#vertical").prop('checked', false)
        $("#externo").prop('checked', true)
        $("#interno").prop('checked', false)
        $("#cantidad").val(null);
        $("#descripcion").val(null);
        $("#catalogo").val(null).change();
    }
    async function addImg() {
        const archivo = $('#archivoAniadido')[0].files[0];

        await blobToBase64(archivo).then(base => {
            imgCambiar.newImg = {
                nombre: archivo.name,
                base64: base
            }

            fetch('/API.LovablePHP/ZLO0059P/ChangeImgs', { method: "POST", body: JSON.stringify(imgCambiar) })
                .then(response => response.json()).then(async () => {
                    table1.ajax.reload(function () {
                        let newRow = table1.rows().data().toArray().find(r => r.IDPTPB === imgCambiar.id);
                        let rowIndex = table1.rows().indexes().toArray().find(i => table1.row(i).data().IDPTPB === imgCambiar.id);
                        let trToShow = table1.row(rowIndex).node();

                        let rowToShow = table1.row(trToShow);
                        let content = formatPortafolioDetail(newRow);
                        rowToShow.child(content).show();
                        $(trToShow).addClass('dt-hasChild');
                    })
                })
                .catch(error => console.error('Error al aniadir la imagen:', error));

        });
    }
    async function deleteImg(name, idHeader) {
        valor = {
            name: name,
            id: idHeader
        }

        fetch('/API.LovablePHP/ZLO0059P/ChangeImgs', { method: "POST", body: JSON.stringify(valor) })
            .then(response => response.json()).then(async () => {

                // Vaciar los inputs de archivos
                $('#archivos').val('');
                $('#archivoCambiado').val('');
                $('#archivoAniadido').val('');

                table1.ajax.reload(function () {
                    let newRow = table1.rows().data().toArray().find(r => r.IDPTPB === imgCambiar.id);
                    let rowIndex = table1.rows().indexes().toArray().find(i => table1.row(i).data().IDPTPB === imgCambiar.id);
                    let trToShow = table1.row(rowIndex).node();

                    let rowToShow = table1.row(trToShow);
                    console.log(rowToShow)
                    let content = formatPortafolioDetail(newRow);
                    rowToShow.child(content).show();
                    $(trToShow).addClass('dt-hasChild');
                })
            })
            .catch(error => console.error('Error al eliminar la imagen:', error));
    }

    async function changeImg() {
        const archivo = $('#archivoCambiado')[0].files[0];

        await blobToBase64(archivo).then(base => {
            imgCambiar.newImg = {
                nombre: archivo.name,
                base64: base
            }

            fetch('/API.LovablePHP/ZLO0059P/ChangeImgs', { method: "POST", body: JSON.stringify(imgCambiar) })
                .then(response => response.json()).then(async () => {
                    table1.ajax.reload(function () {
                        let newRow = table1.rows().data().toArray().find(r => r.IDPTPB === imgCambiar.id);
                        let rowIndex = table1.rows().indexes().toArray().find(i => table1.row(i).data().IDPTPB === imgCambiar.id);
                        let trToShow = table1.row(rowIndex).node();

                        let rowToShow = table1.row(trToShow);
                        let content = formatPortafolioDetail(newRow);
                        rowToShow.child(content).show();
                        $(trToShow).addClass('dt-hasChild');
                    })


                })
                .catch(error => console.error('Error al cambiar la imagen:', error));

        });

    }

    function aniadirImgClick(idHeader) {
        $('#archivoAniadido').click();
        valor = {
            id: idHeader,
            newImg: ''
        }
        imgCambiar = valor
    }
    function cambiarImgClick(name, idHeader) {
        $('#archivoCambiado').click();
        valor = {
            name: name,
            id: idHeader,
            newImg: ''
        }
        imgCambiar = valor
    }

    function formatPortafolioDetail(d) {

        const id = 'carrucel' + d.IDPTPB.toString()
        let materialesSource = []
        let catalogoSource = []
        let urlsSource = []
        if (d.MATERIALES != null) {
            materialesSource = JSON.parse(d.MATERIALES)
        }
        if (d.CATALOGO != "") {
            catalogoSource = JSON.parse(d.CATALOGO)
        }
        if (d.URLS != null && d.URLS != "") {
            urlsSource = JSON.parse(d.URLS)
        }
        let urls = `<div  class="carousel-inner">`;
        let carouselIndicators = `<div class="carousel-indicators">`
        let imgCount = 1

        let materiales = `<tbody>`;
        let catalogos = `<tbody>`;

        if (urlsSource.length > 0) {
            let imgCount = 0
            urlsSource.forEach(element => {
                urls += `<div class="carousel-item ${imgCount === 0 ? 'active' : ''}">
                        <div class="btn-group w-100" role="group" >
                            <button type="button" onclick="deleteImg('${element.NombreDocumento}','${d.IDPTPB.toString()}')" class="btn btn-danger">Eliminar</button>
                            <button type="button" onclick="cambiarImgClick('${element.NombreDocumento}','${d.IDPTPB.toString()}')" class="btn btn-warning">Cambiar</button>
                            <button type="button" onclick="aniadirImgClick('${d.IDPTPB.toString()}')" class="btn btn-info">Añadir</button>
                        </div>
                        <div class="p-2">
                            <img src="${element.URL}" class="d-block w-50 mx-auto" alt="${element.NombreDocumento}">
                        </div>
                    </div>`
                imgCount++
            });
        }
        else {
            urls += `<div class="carousel-item active" style="padding: 50px;">
                        <button style="display: flex; justify-self: center;" type="button" onclick="aniadirImgClick('${d.IDPTPB.toString()}')" class="btn btn-info">Añadir</button>
                    </div>`
        }

        for (let index = 0; index < imgCount; index++) {
            carouselIndicators += `<button type="button" data-bs-target="#${id}" class="${index === 0 ? 'active' : ''}" aria-label="Slide ${index + 1}" data-bs-slide-to="${index}" ></button>`
        }


        materialesSource.forEach(element => {
            materiales += `<tr><td>${element.tipo}</td><td>${element.codigo}</td><td>${element.Material}</td></tr>`
        });

        catalogoSource.forEach(element => {
            catalogos += `<tr><td>${element.Id}</td><td>${element.Catalogo}</td></tr>`
        });

        urls += `</div>`
        console.log(urls)
        carouselIndicators += `</div>`
        materiales += `</tbody>`
        catalogos += `</tbody>`
        const r = `
        <div class="row">
       
            <div class="col-sm-4 mb-4 d-flex align-middle">
                <div class="card" style="width: 100%;">
                    <div class="card-header">
                        Materiales
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Codigo</th>
                                    <th>Material</th>
                                </tr>
                            </thead>
                                ${materiales}
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-sm-4 mb-4 d-flex align-middle">
                <div class="card" style="width: 100%;">
                    <div class="card-header">
                        Catalogos
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Catalogo</th>
                                </tr>
                            </thead>
                                ${catalogos}
                        </table>
                    </div>
                </div>
            </div>
                 <div class="col-sm-4 mb-4">
                <div class="card">
                    <div class="card-body" style="background-color:rgb(214, 214, 214);">
                        <div id="${id}" class="carousel slide" data-bs-ride="carousel">
                        ${carouselIndicators}
                        ${urls}
                        <button class="carousel-control-prev" type="button" data-bs-target="#${id}" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#${id}" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
`
        console.log(r)
        return r
    }

    function selectMaterial(row) {
        const tr = $(row).closest('tr');
        const tds = tr.find('td');

        const value = {
            tipo: tds.eq(0).text(),
            codigo: tds.eq(1).text(),
            descripcion: tds.eq(2).text(),
            fecha: tds.eq(3).text(),
            existencias: tds.eq(4).text(),
            costo: tds.eq(5).text()
        }

        const valueString = value.tipo.concat(value.codigo, value.fecha)

        const $opcionExistente = $('#materialesSeleccionados').find(`option[value='${valueString}']`);

        if ($opcionExistente.length > 0) {
            if (!$opcionExistente[0]?.selected) {
                const nuevoValor = {
                    value,
                    id: valueString
                }
                materialSeleccion.push(nuevoValor)
            }
            $opcionExistente.prop('selected', true);
            $('#materialesSeleccionados').trigger('change');

        }
        else {
            const nuevoValor = {
                value,
                id: valueString
            }
            materialSeleccion.push(nuevoValor)
            $('#materialesSeleccionados').append(`<option selected value='${valueString}'>${value.descripcion}</option>`);
        }
    }
    $('#materialesSeleccionados').on("select2:unselect", function (e) {

        const resultado = materialSeleccion.find(item => item.id === e.params.data.id);

        const index = materialSeleccion.indexOf(resultado);
        if (index > -1) {
            materialSeleccion.splice(index, 1);
        }

    });
    $('#materiales').on("select2:unselect", function (e) {

        const resultado = materialSeleccion.find(item => item.id === e.params.data.id);

        const index = materialSeleccion.indexOf(resultado);
        if (index > -1) {
            materialSeleccion.splice(index, 1);
        }

    });


    function sendMaterialesSeleccionados() {
        materialesChange()
        const $opciones = $('#materialesSeleccionados').find(`option`);

        const opcionesCopiadas = []

        for (let index = 0; index < $opciones.length; index++) {

            if (materialSeleccion.find(item => item.id === $opciones[index].value)) {
                opcionesCopiadas.push($opciones[index]);
            }
        }

        $('#materiales').append(opcionesCopiadas)
    }

    function paisesChange() {

        $('#departamento').prop('disabled', false);
        const codigoPais = $('#pais').val();
        if (codigoPais) {
            getDepartamentos(codigoPais)
        }
    }
    function sendCliente(row) {
        const tr = $(row).closest('tr');
        const rowData = tableClie.row(tr).data();

        $('#clieId').val(rowData.MAENU3 + '_' + rowData.MAEC19);
        $('#cliente').val(rowData.MAENO4);

        $('#modalClientes').modal('hide');
        $('#modalForm').modal('show');
    }
    function materialesChange() {
        const $selectMateriales = $('#materiales')
        if ($selectMateriales.val().length === 0) {
            $selectMateriales.empty();
            $selectMateriales.select2("close");
        }
    }

    function buttonSeeleccionaMaterialClick() {
        limpiarSelectMateriales();
    }

    function limpiarSelectMateriales() {
        materialSeleccion.length = 0
        $('#materiales').val(null).trigger("change");
        $('#materiales').empty();
        $('#materiales').select2("close");
    }

    function categoriaChange() {
        const categoriaSelect = $('#categoria')
        const internoRadio = $('#interno')
        const externoRadio = $('#externo')
        const tiendaValue = 'T'
        if (tiendaValue === categoriaSelect.val()) {
            internoRadio.prop('disabled', false);
        }
        else {
            externoRadio.prop('checked', true)
            internoRadio.prop('disabled', true);
        }
    }

    function formatFecha(fechaStr) {
        if (fechaStr === '0' || fechaStr === ' ' || fechaStr === '') {
            return ' ';
        }
        fechaStr = fechaStr.padStart(8, '0');

        let año = fechaStr.substring(0, 4);
        let mes = fechaStr.substring(4, 6);
        let dia = fechaStr.substring(6, 8);

        return `${dia}/${mes}/${año}`;
    }
    function blobToBase64(blob) {
        return new Promise((resolve, reject) => {
            const reader = new FileReader();
            reader.onload = function () {
                const dataUrl = reader.result;
                const base64String = dataUrl.split(',')[1];
                resolve(base64String);
            };
            reader.onerror = reject;
            reader.readAsDataURL(blob);
        });
    }

    document.querySelectorAll(".needs-validation").forEach((form) => {
        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            if (!form.checkValidity()) {
                e.stopPropagation()
            }
            else {
                const files = document.getElementById('archivos').files;
                let imagenes = []

                imagenes = await Promise.all(imagenesSeleccion.map(async (imagen) => {
                    const base64 = await blobToBase64(imagen);
                    return {
                        nombre: imagen.name,
                        base64: base64
                    };
                }));

                const id = idEditar
                const materiales = materialSeleccion.map(item => item.value);
                const cliente = $("#cliente").val()
                const nombre = $("#nombre").val()
                const codigoCliente = $("#clieId").val() + "_" + nombre
                const pais = $("#pais").val()
                const departamento = $("#departamento").val();
                const ciudad = $("#ciudad").val();
                const categoria = $("#categoria").val();
                const areaAncho = Math.max(1, parseInt($("#area-ancho").val()) || 1)
                const areaAlto = Math.max(1, parseInt($("#area-alto").val()) || 1)
                const margenAncho = Math.max(1, parseInt($("#margen-ancho").val()) || 1)
                const margenAlto = Math.max(1, parseInt($("#margen-alto").val()) || 1)
                const orientacion = $("input[name='orientacion']:checked").val();
                const tipoCambio = $("input[name='cambio']:checked").val();
                const cantidad = $("#cantidad").val();
                const descripcion = $("#descripcion").val();
                const catalogo = $("#catalogo").val();
                const valores = {
                    "id": id,
                    "materiales": materiales,
                    "nombre": codigoCliente,
                    "pais": pais,
                    "departamento": departamento,
                    "ciudad": ciudad,
                    "categoria": categoria,
                    "areaAncho": areaAncho,
                    "areaAlto": areaAlto,
                    "margenAncho": margenAncho,
                    "margenAlto": margenAlto,
                    "orientacion": orientacion,
                    "tipoCambio": tipoCambio,
                    "cantidad": cantidad,
                    "insert": isInsert,
                    "imagenes": imagenes,
                    "descripcion": descripcion,
                    "catalogo": catalogo,
                }

                fetch('/API.LovablePHP/ZLO0059P/Insert', {
                    method: 'POST',
                    body: JSON.stringify(valores)
                })
                    .then(response => response.json()).then(data => {
                        reloadDataTablePortafolio()
                        $('#modalForm').modal('hide');
                        limpiarCampos()
                    })
                    .catch(e => console.error(e));
            }


            form.classList.add("was-validated");

        });
    });

    function reloadDataTablePortafolio() {
        table1.ajax.reload()
    }

    function eliminar() {
        fetch(`/API.LovablePHP/ZLO0059P/Delete/?id=${idEditar}`, {
            method: 'DELETE'
        })
            .then(response => {
                reloadDataTablePortafolio()
                $('#modalEliminar').modal('hide');
                limpiarCampos()
            })
            .catch(e => console.error(e));
    }

</script>


</div>

</html>