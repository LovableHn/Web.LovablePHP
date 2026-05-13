<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
</head>

<body>
    <?php
    include '../../layout.php';
    include '../../assets/php/ZDD/ZLO0016P/header.php';
    ?>
    <div class="container-fluid">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0 ms-2">
                <li class="breadcrumb-item">
                    <span>Digitalización de documentos / Consultar</span>
                </li>
                <li class="breadcrumb-item active"><span>ZLO0016P</span></li>
            </ol>
        </nav>
    </div>
    </header>
    <div id="body-div" class="body flex-grow-1">
        <div class="card mb-5">
            <div class="card-header">
                <h2 class="fs-5 mb-1 mt-2 text-center">Consulta de documentos</h2>
            </div>
            <div class="card-body">
                <div class="position-relative">
                    <form id="formFiltros" action="../../assets/php/ZDD/ZLO0016P/filtrosLogica.php" method="POST">
                        <div class="row mb-2">
                            <div class="col-12">
                                <div class="row" id="isGerencia">

                                </div>
                                <input type="text" class="form-control d-none" id="tipDocs">
                            </div>
                            <div class="col-12 mt-3" id="searchBoxes">
                                <form action="#" id="header-search-people" class="form-area" novalidate="novalidate">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="table-responsive">
                                                <div class="styled-input wide multi" id="filtrosDoc">


                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <button type="button" class="btn btn-success mt-3 fw-bold text-white"
                                                style="width:100%;" onclick="searchF()">
                                                <span class="me-2">BUSCAR</span>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28"
                                                    fill="#fff" class="bi bi-search" viewBox="0 0 16 16">
                                                    <path
                                                        d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>

                    </form>
                </div>

                <div class="mt-2" style="width:100%;" id="tableDocs">

                </div>


            </div>
        </div>
    </div>
    </div>
    </div>
    <div class="footer bg-blck flex-grow-1 d-flex justify-content-center">
        <p class="bggray responsive-font-example"><i>Lovable de Honduras S.A. de C.V</i></p>
    </div>
    <script>
        $(document).on('keypress', function (e) {
            if (e.which == 13) {
                searchF();
            }
        });
        var codigo = "";
        var comarcOptions = "";
        var tiendasOptions = "";
        var camposDes = "";
        var inputs = "";
        var cor = "";
        var tipoWeb = "";
        let cons2 = false;
        var depas = "";
        var secs = "";
        $(document).ready(function () {
            var anoing = "<?php echo isset($_SESSION['ANOING']) ? $_SESSION['ANOING'] : ''; ?>";
            var numemp = "<?php echo isset($_SESSION['NUMEMP']) ? $_SESSION['NUMEMP'] : ''; ?>";

            const currentUrl = window.location.href;
            var url = new URL(currentUrl);
            var user = url.searchParams.get("user");
            if (user) {
                var cia = "";
                var prv = "";
                var tip = "";
                var doc = "";
                var apl = "";
                var docf = "";
                var fec = "";
                var tienda = "";
                var descrp = "";
                var paramsLength = "";
                var paramsData = [];
                cor = url.searchParams.get("cor");
                var getParamsurl = "/API.LovablePHP/ZLO0016P/GetParams/?cod=" + cor + "";
                var responseParams = ajaxRequest(getParamsurl);
                if (responseParams.code == 200) {
                    paramsData = responseParams.data;
                    paramsLength = paramsData['LENGTH'];
                    fec = paramsData['FECDOC'];
                    apl = paramsData['MODULO'];
                    tipoWeb = paramsData['TIPWEB'];
                    descrp = paramsData['DESCRP'];
                    depas = paramsData['DEPAS'];
                    secs = paramsData['SECS'];
                    $("#sidebar").addClass('hide');
                }
            }

            for (let i = 0; i < 10; i++) {
                document.cookie = "cam" + i + "=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/";
            }

            var urlComarc = '/API.LovablePHP/ZLO0015P/ListComarc2/?user=' + usuario + '';
            var responseComarc = ajaxRequest(urlComarc);
            if (responseComarc.code == 200) {
                for (let i = 0; i < responseComarc.data.length; i++) {
                    comarcOptions += '<option value="' + responseComarc.data[i].COMCOD.padStart(2, '0') + '">' +
                        responseComarc.data[
                            i].COMDES + '</option>';
                }
            }
            var urlTiendas = '/API.LovablePHP/ZLO0015P/ListTiendas/?user=' + usuario + '';
            var responseTiendas = ajaxRequest(urlTiendas);
            if (responseTiendas.code == 200) {
                for (let i = 0; i < responseTiendas.data.length; i++) {
                    tiendasOptions += '<option value="' + responseTiendas.data[i].COMCOD.padStart(2, '0') + '">' +
                        responseTiendas.data[
                            i].COMDES + '</option>';
                }
            }
            $("#tiendasSelect").append(tiendasOptions);
            $("#CompaniaSelect").append(comarcOptions);
            if (anoing == 0 & numemp == 0) {
                $("#isGerencia").append(`<div class="col-12 col-lg-6">
                                        <h6 class="mb-3 mt-2 text-start">Departamento y Sección</h6>
                                        <select id="cbbDepartamentos" class="form-select mt-1" >
                                        </select>
                                        </div>
                                    <div class="col-12 col-lg-6">
                                        <h6 class="mb-3 text-start mt-2">Tipo de documento</h6>
                                        <select class="form-select mt-1" id="tiposDoc">
                                           <option value="A" >TODOS LOS DOCUMENTOS</option>
                                        </select>
                                    </div>`);

                var urlDepas = "/API.LOVABLEPHP/ZLO0015P/ListDepas/";
                var responseDepas = ajaxRequest(urlDepas);
                if (responseDepas.code == 200) {
                    const departamentos = $("#cbbDepartamentos");
                    departamentos.empty();
                    departamentos.append(`<option value="0-0">TODAS LAS SECCIONES</option>`);
                    for (let i = 0; i < responseDepas.data.length; i++) {
                        departamentos.append(`<option value="` + responseDepas.data[i].SECDEP + `-` + responseDepas
                            .data[i].SECCOD + `">` + responseDepas.data[i].SECDES + `</option>`);
                    }
                }
            } else {
                var urlDepas = '/API.LOVABLEPHP/ZLO0015P/ListDepasUsers/?user=' + usuario + '';
                var responseDepas = ajaxRequest(urlDepas);
                if (responseDepas.code == 200 && responseDepas.data.length > 1) {
                    $("#isGerencia").append(`<div class="col-12 col-lg-6">
                                        <h6 class="mb-3 mt-2 text-start">Departamento y Sección</h6>
                                        <select id="cbbDepartamentos" class="form-select mt-1" >
                                        </select>
                                        </div>
                                    <div class="col-12 col-lg-6">
                                        <h6 class="mb-3 text-start mt-2">Tipo de documento</h6>
                                        <select class="form-select mt-1" id="tiposDoc">
                                           <option value="A">TODOS LOS DOCUMENTOS</option>
                                        </select>
                                    </div>`);
                    const departamentos = $("#cbbDepartamentos");
                    departamentos.empty();
                    for (let i = 0; i < responseDepas.data.length; i++) {
                        departamentos.append(`<option value="` + responseDepas.data[i].SECDEP + `-` + responseDepas
                            .data[i].SECCOD + `">` + responseDepas.data[i].SECDES + `</option>`);
                    }
                    var secs1 = depas.split(",");
                    var depas1 = secs.split(",");
                    for (var i = 0; i < responseDepas.data.length; i++) {
                        var item = responseDepas.data[i];

                        for (var j = 0; j < secs1.length; j++) {
                            if (item.SECDEP === secs1[j] && item.SECCOD === depas1[j]) {
                                $("#cbbDepartamentos").val(item.SECDEP + '-' + item.SECCOD);
                                break;
                            }
                        }
                    }
                } else {
                    $("#isGerencia").append(`<div class="col-12"> <h6 class="mb-3 text-start">Tipo de documento</h6>
                                        <select class="form-select mt-1" id="tiposDoc">
                                           <option value="A">TODOS LOS DOCUMENTOS</option>
                                        </select>
                                    </div>`);
                }
            }
            $('#tbProveedores thead th').each(function () {
                var title = $(this).text();
                $(this).html(title +
                    '<br /><input type="text"  oninput="this.value = this.value.toUpperCase()" class="form-control mt-2"/>'
                );
            });
            var table = $('#tbProveedores').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                },
                "pageLength": 10,
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "/API.LovablePHP/ZLO0015P/ListProveedoresAsync/",
                    "type": "POST",
                    "complete": function (xhr) {
                        //console.log(xhr.responseJSON);
                    },
                    error: function (xhr, status, error) {
                        console.log(error);
                        requestError = true;
                    }
                },
                "ordering": false,
                "dom": 'rtip',
                "columns": [{
                    "data": "ARCCIU",
                    render: function (data) {
                        return data.padStart(2, '0');
                    }
                },
                {
                    "data": "ARCCO1",
                    render: function (data) {
                        return data.padStart(4, '0');
                    }
                },
                {
                    "data": "ARCNOM"
                },
                ],
                "drawCallback": function () {
                    $('#tbProveedores tbody tr').on('click', function () {
                        sendProveedor(this);
                    });
                }
            });
            $('#tbProveedores thead input').on('keyup', function () {
                var columnIndex = $(this).parent().index();
                var inputValue = $(this).val().trim();

                if (table.column(columnIndex).search() !== inputValue) {
                    table
                        .column(columnIndex)
                        .search(inputValue)
                        .draw();
                }
            });
            //var urlTipos = "/API.LovablePHP/ZLO0015P/ListTipos/";
            var urlTipos = "/API.LovablePHP/ZLO0015P/ListTipos2/?user=" + usuario + "";
            var responseTipos = ajaxRequest(urlTipos);
            if (responseTipos.code == 200) {
                const tipos = $("#tiposDoc");
                for (let i = 0; i < responseTipos.data.length; i++) {
                    tipos.append(`<option value="` + responseTipos.data[i].TIPDOC + `">` + responseTipos.data[i]
                        .DESCRP + `</option>`);
                }
                var tipo = getCookie("tipdoc");
                if (tipo != null) {
                    $("#tiposDoc").val(tipo);
                    tiposChange();
                }
            }
            $("#cbbDepartamentos").on('change', function () {
                tiposChange();
            });
            $("#tiposDoc").on('change', function () {
                tiposChange();
            });
            tiposChange();
            let id1 = 0; let nord1 = 0;
            if (tipoWeb != '') {
                $("#tiposDoc").val(tipoWeb).trigger('change');
                var camposId = paramsLength - 7;
                for (let i = 0; i < camposId; i++) {
                    var data = paramsData['CAM' + (i + 1) + ''].split(':');
                    if (data[1].trim() != 'CONSULTA' && data[1].trim() != 'CONSULTA2') {
                        if (data[0] == 'proveedor') {
                            var id = data[1].split("-");
                            var tipo = id[0];
                            var prov = id[1];
                            var urlFind = "/API.LovablePHP/ZLO0015P/ProveedoresFind/?tipo=" +
                                tipo + "&proveedor=" + prov + "";
                            var responseFind = ajaxRequest(urlFind);
                            var descripcion = (responseFind.code == 200) ? responseFind.data[0]['ARCNOM'] : "";
                            codigo = tipo + '-' + prov;
                            $("#" + tipoWeb + i + "").val(tipo + ' ' + prov + ' ' + descripcion);
                        } else if (data[0] == 'compañia') {
                            var companialbl = $("#CompaniaSelect option[value='" + data[1] + "']").text();
                            $("#" + tipoWeb + i + "").val(companialbl);
                            $("#codigoCompania").val(data[1]);
                            $("#inputIdCompania").val(tipoWeb);
                        } else if (data[0] == 'tienda') {
                            var tiendalbl = $("#TiendasSelect option[value='" + data[1] + "']").text();
                            $("#" + tipoWeb + i + "").val(tiendalbl);
                            $("#codigoTienda").val(data[1]);
                            $("#inputIdTienda").val(tipoWeb);
                        } else {
                            if (data[0] == 'id' || data[0] == 'numero de orden') {
                                id1 = data[0] == 'id' ? data[1] : id1;
                                nord1 = data[0] == 'numero de orden' ? data[1] : nord1;
                                data[1] = data[1].replace(/^0+/, '');
                            }
                            $("#" + tipoWeb + i + "").val(data[1]);
                        }
                        //$("#"+tipoWeb+i+"").prop('disabled', true);
                    } else {
                        if (data[1].trim() == 'CONSULTA2') {
                            cons2 = true;
                        }
                        if (id1 != 0 && nord1 != 0) {
                            var urlFac = "/API.LovablePHP/ZLO0016P/GetFactura/?CAM1=" + id1 + "&CAM2=" + nord1 + "";
                            var res = ajaxRequest(urlFac);
                            if (res.code == 200) {
                                $("#" + tipoWeb + i + "").val(res.data);
                            }
                        }
                    }
                }
                searchF();
            }
            chargeTable();

        });
        window.addEventListener('load', (event) => {
            if (tipoWeb != '') {
                let intentos = 0;
                const maxIntentos = 20;
                const intervalo = setInterval(() => {
                    let card1 = document.querySelector("#card1");
                    if (card1) {
                        const num = parseFloat($("#numDocumentos").text());
                        const currentUrl = window.location.href;
                        var url = new URL(currentUrl);
                        var user = url.searchParams.get("user");
                        if (user) {
                            if (num == 1) {
                                card1.click();
                            }
                        } else {
                            card1.click();
                        }

                        clearInterval(intervalo);
                    } else {
                        intentos++;
                        if (intentos >= maxIntentos) {
                            clearInterval(intervalo);
                        }
                    }
                }, 500);
            }
        });

        function tiposChange() {
            codigo = "";
            var camposLength = 0;
            var tipo = $("#tiposDoc").val();
            if (tipo != null) {
                setCookie("tipdoc", tipo, 1);
            }

            $("#searchBoxes").removeClass('d-none');
            const inputs = $("#filtrosDoc");
            inputs.empty();
            var selectedTipo = $("#tiposDoc").val();
            if (selectedTipo == null) {
                selectedTipo = getCookie("tipdoc");
            }
            var urlCampos = "/API.LovablePHP/ZLO0015P/ListTiposFind2/?tipo=" + selectedTipo;
            var responseCampos = ajaxRequest(urlCampos);
            if (responseCampos.code == 200) {
                $("#tipDocs").val($("#tiposDoc").val());
                camposDes = responseCampos.data[0].CAMPOS.split("/");
                var counter = camposDes.length;
                camposDes[counter] = 'Fecha de documento';
                camposDes[counter + 1] = 'Fecha de digitalización';
                camposDes[counter + 2] = 'Nombre de documento';
                var htmlAppend = "";
                camposLength = camposDes.length;
                for (let i = 0; i < camposDes.length; i++) {
                    htmlAppend += '<div id="input-first-name" class="wideInput">';
                    if (camposDes[i].toLowerCase() == "proveedor") {
                        // htmlAppend+='<span onclick="showProveedores()"><input class="form-select inputsDoc fn" type="text" id="'+responseCampos.data[0]['TIPDOC']+i+'" required readonly /></span>';
                        htmlAppend +=
                            '<input class="inputsDoc fn" style="font-size:16px;"  type="text" data-placeholder-focus="false" required id="' +
                            responseCampos.data[0]['TIPDOC'] + i +
                            '" onclick="showProveedores()"  oninput="noTextInput(this)"/><button type="button" class="btn p-0 m-0 fs-5" onclick="vaciarInput()"><i class="fa-solid fa-xmark fs-6 "></i></button>';
                        htmlAppend +=
                            '<input class="d-none" id="originalData" /> <input class="d-none" id="codigo" /> <input class="d-none" id="provId" value="' +
                            responseCampos.data[0]['TIPDOC'] + i + '" />'
                    } else if (camposDes[i].toLowerCase() == "tienda") {
                        // htmlAppend+='<span onclick="showProveedores()"><input class="form-select inputsDoc fn" type="text" id="'+responseCampos.data[0]['TIPDOC']+i+'" required readonly /></span>';
                        htmlAppend +=
                            '<input class="inputsDoc fn" style="font-size:16px;"  type="text"  data-placeholder-focus="false" required id="' +
                            responseCampos.data[0]['TIPDOC'] + i + '" onclick="showTiendas(`' + responseCampos.data[0][
                            'TIPDOC'
                            ] + i +
                            '`)"  oninput="noTextInput3(this)"/><button type="button" class="btn p-0 m-0 fs-5" onclick="vaciarInput3()"><i class="fa-solid fa-xmark fs-6"></i></button>';
                        htmlAppend +=
                            '<input class="d-none" id="originalTienda" /> <input class="d-none" id="codigoTienda" />'
                    } else if (camposDes[i].toLowerCase() == "compañia") {
                        // htmlAppend+='<span onclick="showProveedores()"><input class="form-select inputsDoc fn" type="text" id="'+responseCampos.data[0]['TIPDOC']+i+'" required readonly /></span>';
                        htmlAppend +=
                            '<input class="inputsDoc fn" style="font-size:16px;"  type="text"  data-placeholder-focus="false" required id="' +
                            responseCampos.data[0]['TIPDOC'] + i + '" onclick="showCompanias(`' + responseCampos.data[0][
                            'TIPDOC'
                            ] + i +
                            '`)"  oninput="noTextInput5(this)"/><button type="button" class="btn p-0 m-0 fs-5" onclick="vaciarInput5()"><i class="fa-solid fa-xmark fs-6"></i></button>';
                        htmlAppend +=
                            '<input class="d-none" id="originalCompania" /> <input class="d-none" id="codigoCompania" />'
                    } else if (camposDes[i] == "Fecha de documento") {
                        htmlAppend +=
                            '<input class="inputsDoc fn" style="font-size:14px;"  type="text"  data-placeholder-focus="false" required id="FechasDocs" onclick="showRange()"  oninput="noTextInput2(this)"/><button type="button" class="btn p-0 m-0 fs-5" onclick="vaciarInput2()"><i class="fa-solid fa-xmark fs-6"></i></button>';
                        htmlAppend +=
                            '<input class="d-none" id="originalRangeDocumento" /> <input class="d-none" id="valueTipo" />'
                    } else if (camposDes[i] == "Fecha de digitalización") {
                        htmlAppend +=
                            '<input class="inputsDoc fn" style="font-size:14px;"  type="text"  data-placeholder-focus="false" required id="FechasGrabs" onclick="showRange2()"  oninput="noTextInput4(this)"/><button type="button" class="btn p-0 m-0 fs-5" onclick="vaciarInput4()"><i class="fa-solid fa-xmark fs-6"></i></button>';
                        htmlAppend += '<input class="d-none" id="originalRangeGrabado" /> <input class="d-none" />'
                    } else {

                        htmlAppend +=
                            '<input class="inputsDoc fn"  type="text"  data-placeholder-focus="false" required id="' +
                            responseCampos.data[0]['TIPDOC'] + i + '"  />'
                    }

                    if (camposDes[i] == "Fecha de documento") {
                        htmlAppend += `<label id="lblRange">` + camposDes[i] + `</label>`;
                    } else {
                        htmlAppend += `<label>` + camposDes[i] + `</label>`;
                    }

                    htmlAppend += `<svg class="icon--check" width="21px" height="17px"
                                                        viewBox="0 0 21 17" version="1.1"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        xmlns:xlink="http://www.w3.org/1999/xlink">
                                                        <g id="Page-1" stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd" stroke-linecap="round">
                                                            <g id="UI-Elements-Forms"
                                                                transform="translate(-255.000000, -746.000000)"
                                                                fill-rule="nonzero" stroke="#81B44C" stroke-width="3">
                                                                <polyline id="Path-2"
                                                                    points="257 754.064225 263.505943 760.733489 273.634603 748">
                                                                </polyline>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                    <svg class="icon--error" width="15px" height="15px"
                                                        viewBox="0 0 15 15" version="1.1"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        xmlns:xlink="http://www.w3.org/1999/xlink">
                                                        <g id="Page-1" stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd" stroke-linecap="round">
                                                            <g id="UI-Elements-Forms"
                                                                transform="translate(-550.000000, -747.000000)"
                                                                fill-rule="nonzero" stroke="#D0021B" stroke-width="3">
                                                                <g id="Group"
                                                                    transform="translate(552.000000, 749.000000)">
                                                                    <path d="M0,11.1298982 L11.1298982,-5.68434189e-14"
                                                                        id="Path-2-Copy"></path>
                                                                    <path d="M0,11.1298982 L11.1298982,-5.68434189e-14"
                                                                        id="Path-2-Copy-2"
                                                                        transform="translate(5.564949, 5.564949) scale(-1, 1) translate(-5.564949, -5.564949) ">
                                                                    </path>
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                </div>`;
                    inputs.append(htmlAppend);
                    htmlAppend = "";
                }
                var numElements = camposLength / 2;
                var porcentajes = 100 / numElements;
                var elements = document.querySelectorAll('.wideInput');
                elements.forEach(function (element) {
                    element.style.flex = '1 0 ' + porcentajes + '%';
                });
            }

        }
        var Date1;
        var Date2;

        function showTiendas(id) {
            $("#inputIdTiendas").val(id);
            $("#modalTiendas").modal('show');
        }

        function showCompanias(id) {
            $("#inputIdCompania").val(id);
            $("#modalCompania").modal('show');
        }

        function saveCompania() {
            var id = $("#inputIdCompania").val();
            $("#codigoCompania").val($("#CompaniaSelect").val());
            $("#" + id).val($("#CompaniaSelect option:selected").text());
            $("#originalCompania").val($("#CompaniaSelect option:selected").text());
            $("#modalCompania").modal('hide');
        }

        function saveTienda() {
            var id = $("#inputIdTiendas").val();
            $("#codigoTienda").val($("#tiendasSelect").val());
            $("#" + id).val($("#tiendasSelect option:selected").text());
            $("#originalTienda").val($("#tiendasSelect option:selected").text());
            $("#modalTiendas").modal('hide');
        }

        function showRange() {
            $("#dayRange").empty();
            var currentDate = new Date().toISOString().split('T')[0];
            Date1 = currentDate.substr(0, 10);
            Date2 = currentDate.substr(13, 10);
            var fechasActual = $("#FechasDocs").val();
            if (fechasActual != "") {

                Date1 = fechasActual.substr(0, 10);
                Date2 = fechasActual.substr(13, 10);
            }
            $("#dayRange").append(`<div class="input-group mt-1">
                                        <input class="form-control" id="datepicker2" name="datepicker2"/>
                                        <span class="input-group-text" id="basic-addon2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
                                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                                        </svg></span>
                                        </div>`);
            $('#datepicker2').daterangepicker({
                autoUpdateInput: false,
                showDropdowns: true,
                locale: {
                    cancelLabel: 'Limpiar',
                    applyLabel: 'Aplicar',
                    format: 'DD/MM/YYYY',
                    daysOfWeek: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
                    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                    firstDay: 1
                }
            });
            $('#datepicker2').on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
            });
            $('#datepicker2').on('cancel.daterangepicker', function (ev, picker) {
                $(this).val('');
            });

            $("#modalRangeDocumento").modal('show');
        }

        function showRange2() {
            $("#dayRange2").empty();
            var currentDate = new Date().toISOString().split('T')[0];
            Date1 = currentDate.substr(0, 10);
            Date2 = currentDate.substr(13, 10);
            var fechasActual = $("#FechasGrabs").val();
            if (fechasActual != "") {
                Date1 = fechasActual.substr(0, 10);
                Date2 = fechasActual.substr(13, 10);
            }
            $("#dayRange2").append(`<div class="input-group mt-1">
                                        <input class="form-control" id="datepicker3" name="datepicker3"/>
                                        <span class="input-group-text" id="basic-addon2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar" viewBox="0 0 16 16">
                                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                                        </svg></span>
                                        </div>`);
            $('#datepicker3').daterangepicker({
                autoUpdateInput: false,
                showDropdowns: true,
                locale: {
                    cancelLabel: 'Limpiar',
                    applyLabel: 'Aplicar',
                    format: 'DD/MM/YYYY',
                    daysOfWeek: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
                    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                    firstDay: 1
                }
            });
            $('#datepicker3').on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
            });
            $('#datepicker3').on('cancel.daterangepicker', function (ev, picker) {
                $(this).val('');
            });

            $("#modalRangeGrabado").modal('show');
        }

        function saveFecha() {
            $("#lblRange").text("Fecha de documento");
            $("#valueTipo").val(1);
            $("#modalRangeDocumento").modal('hide');
        }

        function sendForm() {
            var rangeDocumento = $('#datepicker2').val();
            $("#originalRangeDocumento").val(rangeDocumento);
            var rangeGrabado = $('#datepicker3').val();
            $("#originalRangeGrabado").val(rangeGrabado);
            $("#FechasDocs").val(rangeDocumento);
            $("#FechasGrabs").val(rangeGrabado);
            $("#lblRange").text("Fecha de documento");
            $("#valueTipo").val(1);
            $("#modalRangeDocumento").modal('hide');
            $("#modalRangeGrabado").modal('hide');
        }

        function vaciarInput() {
            var idInput = $("#provId").val();
            $('#' + idInput + '').val('');
            codigo = '';
        }

        function vaciarInput2() {
            $('#originalRangeDocumento').val('');
            $('#valueTipo').val('');
            $('#FechasDocs').val('');
            $('#datepicker2').val('');
        }

        function vaciarInput3() {
            var id = $("#inputIdTiendas").val();
            $('#originalTienda').val('');
            $('#codigoTienda').val('');
            $('#' + id).val('');
        }

        function vaciarInput5() {
            var id = $("#inputIdCompania").val();
            $('#originalCompania').val('');
            $('#codigoCompania').val('');
            $('#' + id).val('');
        }

        function vaciarInput4() {
            $('#originalRangeGrabado').val('');
            $('#FechasGrabs').val('');
            $('#datepicker3').val('');
        }

        function showProveedores() {
            $("#modalProveedores").modal('show');
        }

        function sendProveedor(row) {
            var tr = $(row).closest('tr');
            var tds = tr.find('td');
            var tipo = tds.eq(0).text();
            var id = tds.eq(1).text();
            var desc = tds.eq(2).text();
            codigo = tipo + '-' + id;
            var idInput = $("#provId").val();
            $("#" + idInput + "").val(tipo + ' ' + id + ' ' + desc);
            $("#modalProveedores").modal('hide');
        }

        function noTextInput(inputElement) {
            var originalData = $("#originalData").val();
            inputElement.value = originalData;
        }

        function noTextInput2(inputElement) {
            var originalData2 = $("#originalRangeDocumento").val();
            inputElement.value = originalData2;
        }

        function noTextInput3(inputElement) {
            var originalData2 = $("#originalTienda").val();
            inputElement.value = originalData2;
        }

        function noTextInput5(inputElement) {
            var originalData2 = $("#originalCompania").val();
            inputElement.value = originalData2;
        }

        function noTextInput2(inputElement) {
            var originalData2 = $("#originalRangeGrabado").val();
            inputElement.value = originalData2;
        }

        function searchF() {
            //$('#modalConsulta').modal('hide');
            var campos = {
                "CAM0": "",
                "CAM1": "",
                "CAM2": "",
                "CAM3": "",
                "CAM4": "",
                "CAM5": "",
                "CAM6": "",
                "CAM7": "",
                "CAM8": "",
                "CAM9": ""
            };
            inputs = $(".inputsDoc");
            var tipo = $("#tipDocs").val();
            for (let i = 0; i < (inputs.length - 3); i++) {
                if (camposDes[i].toLowerCase() == "tienda") {
                    var tienda = $("#codigoTienda").val().padStart(2, '0');
                    if (tienda != '00') {
                        campos["CAM" + i] = tienda;
                    }
                } else if (camposDes[i].toLowerCase() == "compañia") {
                    var cia = $("#codigoCompania").val().padStart(2, '0');
                    if (cia != '00') {
                        campos["CAM" + i] = cia;
                    }

                } else if (camposDes[i].toLowerCase() == "proveedor") {
                    campos["CAM" + i] = codigo;
                } else {
                    campos["CAM" + i] = $("#" + tipo + i + "").val();
                }
            }
            var tipProv = "";
            var idProv = "";
            if (tipo == 'FAC' && tipo != 'A') {
                var proveedor = ($("#codigo").val()).split('-');
                tipProv = (proveedor[0] != null) ? proveedor[0] : "";
                idProv = (proveedor[1] != null) ? proveedor[1] : "";
            }

            for (let i = 0; i < 10; i++) {
                if (tipo + '0' == 'FAC0') {
                    setCookie("cam1", tipProv, 1);
                    setCookie("cam2", idProv, 1);
                    setCookie("cam3", campos['CAM1'], 1);
                    setCookie("cam4", campos['CAM2'], 1);
                } else {
                    var j = i + 1;
                    setCookie("cam" + j, campos['CAM' + i + ''], 1);
                }
            }
            var valArea = $("#cbbDepartamentos").val();
            if (valArea != null) {
                var area = valArea.split('-');
                var depa = area[0];
                var sec = area[1];
                setCookie("valArea", valArea, 1);
                setCookie("coddep", depa, 1);
                setCookie("secdep", sec, 1);
            }
            chargeTable();
        }

        function chargeTable() {
            if (anoing == 0 & numemp == 0) {
                var areaGen = getCookie("valArea");
                if (areaGen != null) {
                    $("#cbbDepartamentos").val(areaGen);
                }
            }
            $("#tableDocs").empty();
            $("#tableDocs").append(
                `<div class="row">
                <div class="col-8">
                    <label class="ms-2 fw-bold text-black text-start mt-3">**Presione clic sobre el documento para ver los detalles**</label>
                </div>
                <div class="col-4 text-end">
                    <label class="ms-2 me-1 mt-3">Se encontraron <span class="fw-bold" id="numDocumentos">0</span> documentos</label>
                </div>
            </div>
            `);
            $("#tableDocs").append(`
                    <div class="table-responsive" style="height:580px;">
                                <table id="myTableInvDesc" class="table stripe mt-5" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th class="space-cards"></th>
                                            <th class="space-cards"></th>
                                            <th class="space-cards"></th>
                                            <th class="space-cards" id="col1"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="myTableBody">


                                    </tbody>
                                </table>
                            </div>`);

            let width = screen.width;
            var row = 5;
            if (width < 1024) {
                $("#col1, #col2, #col3").remove();
                row = 3;
            }
            var anoing = "<?php echo isset($_SESSION['ANOING']) ? $_SESSION['ANOING'] : ''; ?>";
            var numemp = "<?php echo isset($_SESSION['NUMEMP']) ? $_SESSION['NUMEMP'] : ''; ?>";
            var tipo = getCookie("tipdoc");
            if (tipo == null) {
                tipo = 'A';
            }
            var coddep = getCookie("coddep");
            var secdep = getCookie("secdep");

            var fecha1 = '';
            var fecha2 = '';
            var tipoFecha = '';
            var fecha3 = '';
            var fecha4 = '';
            if (document.getElementById('FechasDocs')) {
                if ($("#FechasDocs").val() != '') {
                    var fecha = $("#FechasDocs").val();
                    var fechas = fecha.split(' - ');
                    fecha1 = formatFechaInput(fechas[0]);
                    fecha2 = formatFechaInput(fechas[1]);
                }
                if ($("#FechasGrabs").val() != '') {
                    var fecha = $("#FechasGrabs").val();
                    var fechas = fecha.split(' - ');
                    fecha3 = formatFechaInput(fechas[0]);
                    fecha4 = formatFechaInput(fechas[1]);
                }
            }
            if (document.getElementById('valueTipo')) {
                if ($("#valueTipo").val() != '') {
                    tipoFecha = $("#valueTipo").val();
                }
            }

            var idNomdoc = tipo + (inputs.length - 1);
            var nomdoc = $("#" + idNomdoc).val();
            var campos = {
                'CAM1': getCookie("cam1"),
                'CAM2': getCookie("cam2"),
                'CAM3': getCookie("cam3"),
                'CAM4': getCookie("cam4"),
                'CAM5': getCookie("cam5"),
                'CAM6': getCookie("cam6"),
                'CAM7': getCookie("cam7"),
                'CAM8': getCookie("cam8"),
                'CAM9': getCookie("cam9"),
                'CAM10': getCookie("cam10")
            };
            var baseUrl = "/API.LovablePHP/ZLO0016P/ListAsync/";
            var queryParams = [];
            queryParams.push("user=" + usuario);
            if (anoing) queryParams.push("anoing=" + anoing);
            if (numemp) queryParams.push("numemp=" + numemp);
            if (tipo) queryParams.push("tipdoc=" + tipo);
            if (coddep) queryParams.push("coddep=" + coddep);
            if (secdep) queryParams.push("secdep=" + secdep);
            if (fecha1) queryParams.push("fecha1=" + fecha1);
            if (fecha2) queryParams.push("fecha2=" + fecha2);
            if (fecha3) queryParams.push("fecha3=" + fecha3);
            if (fecha4) queryParams.push("fecha4=" + fecha4);
            if (nomdoc) queryParams.push("nomdoc=" + nomdoc);
            if (tipoFecha) queryParams.push("tipoFecha=" + tipoFecha);
            for (var key in campos) {
                if (campos[key]) {
                    queryParams.push(key + "=" + campos[key]);
                }
            }
            var urlList = baseUrl + "?" + queryParams.join("&");
            var response = ajaxRequest(urlList);
            const body = $("#myTableBody");
            if (response.code == 200) {
                // $("#cbbDepartamentos").val(response.data[0]['CODDEP'] + '-' + response.data[0]['CODSEC']);
                let tr;
                let limit = Math.min(response.data.length, 100);
                //let limit=response.data.length;
                //$("#numDocumentos").text(limit);
                var dataTable = $("#myTableInvDesc").DataTable({
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                    },
                    "processing": true,
                    "serverSide": true,
                    "ajax": {
                        "url": urlList,
                        "type": "POST",
                        "dataSrc": function (json) {
                            var newData = [];
                            var columna1 = [];
                            var columna2 = [];
                            var columna3 = [];
                            var columna4 = [];
                            var data = json.data;
                            for (let i = 0; i < data.length; i++) {
                                switch (data[i]['COLUMNA']) {
                                    case 1:
                                        columna1.push(data[i]);
                                        break;
                                    case 2:
                                        columna2.push(data[i]);
                                        break;
                                    case 3:
                                        columna3.push(data[i]);
                                        break;
                                    case 4:
                                        columna4.push(data[i]);
                                        break;
                                    default:
                                        break;
                                }

                            }
                            (columna1.length > 0) ? newData[0] = columna1 : '';
                            (columna2.length > 0) ? newData[1] = columna2 : '';
                            (columna3.length > 0) ? newData[2] = columna3 : '';
                            (columna4.length > 0) ? newData[3] = columna4 : '';
                            return newData;
                        },
                        "complete": function (xhr) {
                            if (xhr.status == 200) {
                                $("#numDocumentos").text(xhr.responseJSON.data[0]['TOTALROWS']);
                                $("#myTableInvDesc").removeClass('mt-5');
                            }
                        },
                        error: function (xhr, status, error) {
                            console.log(error);
                            requestError = true;
                        }
                    },
                    "columns": [{
                        "data": null,
                        "render": function (data, type, row) {
                            return renderCards(data[0]);
                        }
                    },
                    {
                        "data": null,
                        "render": function (data, type, row) {
                            return renderCards(data[1]);
                        }
                    },
                    {
                        "data": null,
                        "render": function (data, type, row) {
                            return renderCards(data[2]);
                        }
                    },
                    {
                        "data": null,
                        "render": function (data, type, row) {
                            return renderCards(data[3]);
                        }
                    },
                    ],
                    searching: false,
                    paging: true,
                    processing: true,
                    ordering: false,
                    pageLength: 4,
                    bInfo: false,
                    lengthChange: false
                });
            } else {
                body.append('<tr><td class="text-center p-3 fs-5" colspan="100%">No se encontraron documentos</td></tr>')
            }
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
            const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
        }

        var contador = 1;

        function renderCards(data) {
            if (data) {
                var extension = data['EXTDOC'];
                switch (extension) {
                    case 'png':
                    case 'jpg':
                    case 'jpeg':
                        return `<div class="card" id="card` + contador + `" onclick="showCard('` + data['NOMDOC'] + `','` +
                            data['USUGRA'] + `','` + data['FECGRA'] + `','` + data['HORGRA'] + `','` + data['EXTDOC'] +
                            `','` + data[
                            'URLDOC'
                            ] + `','` + data['TIPDOC'] + `','` + data['DESCRP'] + `','` +
                            data['FECHA'] + `','` + data['CAM1'] + `','` + data[
                            'CAM2'
                            ] + `','` + data['CAM3'] + `','` + data['CAM4'] + `','` +
                            data['CAM5'] + `','` + data['CAM6'] + `','` + data[
                            'CAM7'
                            ] + `','` + data['CAM8'] + `','` + data['CAM9'] + `','` +
                            data['CAM10'] + `','` + data['CODDEP'] + `','` + data['CODSEC'] + `','` + data['APR'] + `','` + data['MODULO'] + `')">
                                        <div class="card-body text-center">
                                            <img src="` + data['URLDOC'] +
                            `"
                                                style="height:50px;" alt="">
                                            <h6 class=" responsive-font-example mt-1" style="font-size:12px;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="` +
                            data['NOMDOC'] + `">` +
                            truncarTexto(data['NOMDOC'].split('.').slice(0, -1).join('.')) + `</h6>
                                        </div>
                                    </div>`;
                        break;
                    case 'xlsx':
                        return `
                                    <div class="card" id="card` + contador + `" onclick="showCard('` + data['NOMDOC'] +
                            `','` +
                            data['USUGRA'] + `','` + data['FECGRA'] + `','` + data['HORGRA'] + `','` + data['EXTDOC'] +
                            `','` + data[
                            'URLDOC'
                            ] + `','` + data['TIPDOC'] + `','` + data['DESCRP'] + `','` +
                            data['FECHA'] + `','` + data['CAM1'] + `','` + data[
                            'CAM2'
                            ] + `','` + data['CAM3'] + `','` + data['CAM4'] + `','` +
                            data['CAM5'] + `','` + data['CAM6'] + `','` + data[
                            'CAM7'
                            ] + `','` + data['CAM8'] + `','` + data['CAM9'] + `','` +
                            data['CAM10'] + `','` + data['CODDEP'] + `','` + data['CODSEC'] +
                            `','` + data['APR'] + `','` + data['MODULO'] + `','` + data['MRPDELETE'] + `')">
                                        <div class="card-body text-center">
                                            <img src="../../assets/img/icons/excel.png"
                                                width="50" alt="">
                                            <h6 class=" responsive-font-example mt-1" style="font-size:12px;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="` +
                            data['NOMDOC'] + `">` + truncarTexto(data['NOMDOC']
                                .split('.').slice(0, -1).join('.')) + `</h6>
                                        </div>
                                    </div>`;
                        break;
                    case 'docx':
                        return `
                                    <div class="card" id="card` + contador + `" onclick="showCard('` + data['NOMDOC'] +
                            `','` +
                            data['USUGRA'] + `','` + data['FECGRA'] + `','` + data['HORGRA'] + `','` + data['EXTDOC'] +
                            `','` + data[
                            'URLDOC'
                            ] + `','` + data['TIPDOC'] + `','` + data['DESCRP'] + `','` +
                            data['FECHA'] + `','` + data['CAM1'] + `','` + data[
                            'CAM2'
                            ] + `','` + data['CAM3'] + `','` + data['CAM4'] + `','` +
                            data['CAM5'] + `','` + data['CAM6'] + `','` + data[
                            'CAM7'
                            ] + `','` + data['CAM8'] + `','` + data['CAM9'] + `','` +
                            data['CAM10'] + `','` + data['CODDEP'] + `','` + data['CODSEC'] +
                            `','` + data['APR'] + `','` + data['MODULO'] + `','` + data['MRPDELETE'] + `')">
                                        <div class="card-body text-center">
                                            <img src="../../assets/img/icons/word.png"
                                                width="50" alt="">
                                            <h6 class=" responsive-font-example mt-1" style="font-size:12px;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="` +
                            data['NOMDOC'] + `">` + truncarTexto(data['NOMDOC']
                                .split('.').slice(0, -1).join('.')) + `</h6>
                                        </div>
                                    </div>`;
                        break;
                    case 'pdf':
                        return `
                                    <div class="card" id="card` + contador + `" onclick="showCard('` + data['NOMDOC'] +
                            `','` +
                            data['USUGRA'] + `','` + data['FECGRA'] + `','` + data['HORGRA'] + `','` + data['EXTDOC'] +
                            `','` + data[
                            'URLDOC'
                            ] + `','` + data['TIPDOC'] + `','` + data['DESCRP'] + `','` +
                            data['FECHA'] + `','` + data['CAM1'] + `','` + data[
                            'CAM2'
                            ] + `','` + data['CAM3'] + `','` + data['CAM4'] + `','` +
                            data['CAM5'] + `','` + data['CAM6'] + `','` + data[
                            'CAM7'
                            ] + `','` + data['CAM8'] + `','` + data['CAM9'] + `','` +
                            data['CAM10'] + `','` + data['CODDEP'] + `','` + data['CODSEC'] +
                            `','` + data['APR'] + `','` + data['MODULO'] + `','` + data['MRPDELETE'] + `')">
                                        <div class="card-body text-center">
                                            <img src="../../assets/img/icons/pdf.png"
                                                width="50" alt="">
                                            <h6 class=" responsive-font-example mt-1" style="font-size:12px;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="` +
                            data['NOMDOC'] + `">` + truncarTexto(data['NOMDOC'].split('.')
                                .slice(0, -1).join('.')) + `</h6>
                                        </div>
                                    </div>`;
                        break;
                    case 'txt':
                        return `
                                    <div class="card" id="card` + contador + `" onclick="showCard('` + data['NOMDOC'] +
                            `','` +
                            data['USUGRA'] + `','` + data['FECGRA'] + `','` + data['HORGRA'] + `','` + data['EXTDOC'] +
                            `','` + data[
                            'URLDOC'
                            ] + `','` + data['TIPDOC'] + `','` + data['DESCRP'] + `','` +
                            data['FECHA'] + `','` + data['CAM1'] + `','` + data[
                            'CAM2'
                            ] + `','` + data['CAM3'] + `','` + data['CAM4'] + `','` +
                            data['CAM5'] + `','` + data['CAM6'] + `','` + data[
                            'CAM7'
                            ] + `','` + data['CAM8'] + `','` + data['CAM9'] + `','` +
                            data['CAM10'] + `','` + data['CODDEP'] + `','` + data['CODSEC'] +
                            `','` + data['APR'] + `','` + data['MODULO'] + `','` + data['MRPDELETE'] + `')">
                                        <div class="card-body text-center">
                                            <img src="../../assets/img/icons/txt.png"
                                                width="50" alt="">
                                            <h6 class=" responsive-font-example mt-1" style="font-size:12px;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="` +
                            data['NOMDOC'] + `">` + truncarTexto(data['NOMDOC']
                                .split('.').slice(0, -1).join('.')) + `</h6>
                                        </div>
                                    </div>`;
                        break;
                    case 'ppx':
                        return `
                                    <div class="card" id="card` + contador + `" onclick="showCard('` + data['NOMDOC'] +
                            `','` +
                            data['USUGRA'] + `','` + data['FECGRA'] + `','` + data['HORGRA'] + `','` + data['EXTDOC'] +
                            `','` + data[
                            'URLDOC'
                            ] + `','` + data['TIPDOC'] + `','` + data['DESCRP'] + `','` +
                            data['FECHA'] + `','` + data['CAM1'] + `','` + data[
                            'CAM2'
                            ] + `','` + data['CAM3'] + `','` + data['CAM4'] + `','` +
                            data['CAM5'] + `','` + data['CAM6'] + `','` + data[
                            'CAM7'
                            ] + `','` + data['CAM8'] + `','` + data['CAM9'] + `','` +
                            data['CAM10'] + `','` + data['CODDEP'] + `','` + data['CODSEC'] +
                            `','` + data['APR'] + `','` + data['MODULO'] + `','` + data['MRPDELETE'] + `')">
                                        <div class="card-body text-center">
                                            <img src="../../assets/img/icons/pp.png"
                                                width="50" alt="">
                                            <h6 class=" responsive-font-example mt-1" style="font-size:12px;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="` +
                            data['NOMDOC'] + `">` + truncarTexto(data['NOMDOC']
                                .split('.').slice(0, -1).join('.')) + `</h6>
                                        </div>
                                    </div>`;
                        break;
                    case 'zip':
                    case 'rar':
                        return `
                                    <div class="card" id="card` + contador + `" onclick="showCard('` + data['NOMDOC'] +
                            `','` +
                            data['USUGRA'] + `','` + data['FECGRA'] + `','` + data['HORGRA'] + `','` + data['EXTDOC'] +
                            `','` + data[
                            'URLDOC'
                            ] + `','` + data['TIPDOC'] + `','` + data['DESCRP'] + `','` +
                            data['FECHA'] + `','` + data['CAM1'] + `','` + data[
                            'CAM2'
                            ] + `','` + data['CAM3'] + `','` + data['CAM4'] + `','` +
                            data['CAM5'] + `','` + data['CAM6'] + `','` + data[
                            'CAM7'
                            ] + `','` + data['CAM8'] + `','` + data['CAM9'] + `','` +
                            data['CAM10'] + `','` + data['CODDEP'] + `','` + data['CODSEC'] +
                            `','` + data['APR'] + `','` + data['MODULO'] + `','` + data['MRPDELETE'] + `')">
                                        <div class="card-body text-center">
                                            <img src="../../assets/img/icons/folder.png"
                                                width="50" alt="">
                                            <h6 class=" responsive-font-example mt-1" style="font-size:12px;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="` +
                            data['NOMDOC'] + `">` + truncarTexto(data['NOMDOC']
                                .split('.').slice(0, -1).join('.')) + `</h6>
                                        </div>
                                    </div>`;
                        break;
                    default:
                        return `<div class="card" id="card` + contador + `" onclick="showCard('` + data['NOMDOC'] + `','` +
                            data['USUGRA'] + `','` + data['FECGRA'] + `','` + data['HORGRA'] + `','` + data['EXTDOC'] +
                            `','` + data[
                            'URLDOC'
                            ] + `','` + data['TIPDOC'] + `','` + data['DESCRP'] + `','` +
                            data['FECHA'] + `','` + data['CAM1'] + `','` + data[
                            'CAM2'
                            ] + `','` + data['CAM3'] + `','` + data['CAM4'] + `','` +
                            data['CAM5'] + `','` + data['CAM6'] + `','` + data[
                            'CAM7'
                            ] + `','` + data['CAM8'] + `','` + data['CAM9'] + `','` +
                            data['CAM10'] + `','` + data['CODDEP'] + `','` + data['CODSEC'] +
                            `','` + data['APR'] + `','` + data['MODULO'] + `','` + data['MRPDELETE'] + `')">
                                        <div class="card-body text-center">
                                            <img src="../../assets/img/icons/file.png"
                                                width="50" alt="">
                                            <h6 class="responsive-font-example mt-1" style="font-size:12px;" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="` +
                            data['NOMDOC'] + `">` + truncarTexto(data['NOMDOC']
                                .split('.').slice(0, -1).join('.')) + `</h6>
                                        </div>
                                    </div>`;
                        break;
                }
            } else {
                return '';
            }
            contador++;
        }
        function showCard(nomcard, usugra, fecgra, horgra, extdoc, urldoc, tipdoc, descrp, fecha, cam0, cam1, cam2, cam3, cam4, cam5, cam6, cam7, cam8, cam9, coddep, codsec, apr, modulo, mrpdelete) {
            console.log(cons2, "cons2")
            if (cons2) {
                $("#docInfo2").modal('show');
                findCons2(nomcard, usugra, fecgra, horgra, extdoc, urldoc, tipdoc, descrp, fecha, cam0, cam1, cam2, cam3, cam4, cam5, cam6, cam7, cam8, cam9, coddep, codsec, apr, modulo, mrpdelete)

                cons2 = false;
            } else {
                $("#docInfo").modal('show');
                findCons1(nomcard, usugra, fecgra, horgra, extdoc, urldoc, tipdoc, descrp, fecha, cam0, cam1, cam2, cam3, cam4, cam5, cam6, cam7, cam8, cam9, coddep, codsec, apr, mrpdelete)

            }
        }
        function findCons2(nomcard, usugra, fecgra, horgra, extdoc, urldoc, tipdoc, descrp, fecha, cam0, cam1, cam2, cam3, cam4, cam5, cam6, cam7, cam8, cam9, coddep, codsec, apr, modulo, mrpdelete) {
            console.log(nomcard, "nomcard",
                usugra, "usugra",
                fecgra, "fecgra",
                horgra, "horgra",
                extdoc, "extdoc",
                urldoc, "urldoc",
                tipdoc, "tipdoc",
                descrp, "descrp",
                fecha, "fecha",
                cam0, "cam0",
                cam1, "cam1",
                cam2, "cam2",
                cam3, "cam3",
                cam4, "cam4",
                cam5, "cam5",
                cam6, "cam6",
                cam7, "cam7",
                cam8, "cam8",
                cam9, "cam9",
                coddep, "coddep",
                codsec, "codsec",
                apr, "apr",
                modulo, "modulo");
            document.body.classList.add('no-scroll');
            //FACTURA
            $("#downloadFrame1").empty();
            let titleDoc = apr === 'A' ? `${cam5}<span class="badge text-bg-success text-white ms-4">Aprobado</span>` : cam5;
            $("#numfac").html(titleDoc);
            switch (extdoc) {
                case 'png':
                case 'jpg':
                case 'jpeg':
                    $("#downloadFrame1").append('<img src="' + urldoc +
                        '"  style="width:100%;" alt="">');
                    break;
                case 'pdf':
                    const box1 = document.getElementById('downloadFrame1');
                    let pdf = document.createElement('embed');
                    pdf.src = `${urldoc}`;
                    pdf.style.width = '100%';
                    pdf.style.height = '85vh';
                    box1.appendChild(pdf);
                    break;
                default:
                    $("#downloadFrame1").append('<h5>El formato del documento no tiene previsualización.</h5>');
                    break;
            }
            var selectElement = document.getElementById('tiposDoc');
            var optionText = Array.from(selectElement.options).find(option => option.value === tipdoc);
            var textoSelect = "";
            if (optionText) {
                textoSelect = optionText.textContent || optionText.innerText;
            }
            $("#tipDoc1").text(textoSelect);
            $("#fechaDoc1").text(formatFecha(fecha));
            if (descrp == 'S-N') {
                descrp = '';
            }
            $("#descrpDoc1").text(descrp);
            var depaUrl = "/API.LovablePHP/ZLO0016P/GetDepa/?coddep=" + coddep + "&secdep=" + codsec +
                "";
            var responseDepa = ajaxRequest(depaUrl);
            var depa = '';
            if (responseDepa.code == 200) {
                depa = responseDepa.data['SECDES'];
            }
            $("#depaDoc1").text(coddep + " - " + codsec + " " + depa);
            $("#usuaGra1").text(usugra);
            $("#horaGra1").text(formatFecha(fecgra) + ' ' + formatTime(horgra));
            var campos = {
                cam0,
                cam1,
                cam2,
                cam3,
                cam4,
                cam5,
                cam6,
                cam7,
                cam8,
                cam9
            };
            var urlCampos = "/API.LovablePHP/ZLO0015P/ListTiposFind/?tipo=" + tipdoc;
            var responseCampos = ajaxRequest(urlCampos);
            if (responseCampos.code == 200) {

                const inputs = $("#extraInfo1");
                inputs.empty();
                var camposDes = responseCampos.data[0].CAMPOS.split("/");
                var cont = 0;
                var length = camposDes.length;
                for (let i = 0; i < length; i++) {
                    var descripcion = "";
                    if (camposDes[i].toLowerCase() == "tienda" || camposDes[i].toLowerCase() == "compañia") {
                        var urlDes = "/API.LovablePHP/ZLO0001P/FindComarc/?compFiltro=" + campos[
                            'cam' + i] + "";
                        var responseDes = ajaxRequest(urlDes);
                        descripcion = (responseDes.code == 200) ? responseDes.data[0]['COMDES'] : "";
                    } else if (camposDes[i].toLowerCase() == "proveedor") {
                        var id = campos['cam' + i].split("-");
                        var tipo = id[0];
                        var prov = id[1];
                        var urlFind = "/API.LovablePHP/ZLO0015P/ProveedoresFind/?tipo=" + tipo +
                            "&proveedor=" + prov + "";
                        var responseFind = ajaxRequest(urlFind);
                        descripcion = (responseFind.code == 200) ? responseFind.data[0]['ARCNOM'] : "";
                    } else if (camposDes[i].toLowerCase() == "numero doc. fiscal") {

                        if (campos['cam' + i] == '99999999999999999999') {
                            campos['cam' + i] = '';
                        }
                    }

                    inputs.append(`<div class="col-6 col-lg-2 mt-2">
                                <h6 class=" mt-1">` + camposDes[i] + `:</h6></div>
                                <div class="col-6 col-lg-4 mt-2">
                                <label class="text-start form-control">` + campos['cam' + i] + ` ` + descripcion
                            .toUpperCase() + `</label>
                                </div>`);
                }
            }
            //ORDEN
            //Buscando todas las ordenes
            const urlFac = '/API.LovablePHP/ZLO0015P/GetOrdenes/';
            const dataSend = {
                "CIA": cam0 ? cam0 : '',
                "APL": modulo,
                "TIPO": cam2 ? cam2 : '',
                "FAC": cam5 ? cam5 : '',
                "PROV": cam1
            }
            const fetchPromises = []; let countOrdenes = 0; let divButtons = ''; let buttons = ''; let innerCarousel = ''; let carouselItems = '';
            fetch(urlFac, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataSend)
            }).then(response => {
                return response.json();
            }).then(data => {
                if (data.code == 200) {
                    const response = data.data;
                    countOrdenes = response.length;
                    if (countOrdenes == 1) {
                    } else {
                        for (let k = 0; k < countOrdenes; k++) {
                            var baseUrl = "/API.LovablePHP/ZLO0016P/ListAsync/";
                            var queryParams = [];
                            queryParams.push("user=" + usuario);
                            if (tipdoc) queryParams.push("tipdoc=OCM");
                            if (cam0) queryParams.push("CAM1=" + cam0);
                            if (cam1) queryParams.push("CAM2=" + cam1);
                            if (cam4) queryParams.push("CAM4=" + response[k]);
                            var urlList = baseUrl + "?" + queryParams.join("&");

                            //armando el carrusel
                            fetchPromises.push(fetch(urlList, {
                                method: 'GET',
                                headers: {
                                    'Content-Type': 'application/json'
                                }
                            }).then(response => {
                                return response.json();
                            }).then(data => {
                                if (data.code == 200) {

                                    buttons += `<button type="button" data-bs-target="#carouselExample" data-bs-slide-to="${k}" class="active" aria-current="true" aria-label="Slide ${k}"></button>`
                                    const response = data.data[0];
                                    const extdoc2 = response.EXTDOC;
                                    const urldoc2 = response.URLDOC;
                                    let file = '';
                                    switch (extdoc2) {
                                        case 'png':
                                        case 'jpg':
                                        case 'jpeg':
                                            file = `<img src="${urldoc2}" style="width:100%;" alt="">`
                                            break;
                                        case 'pdf':
                                            file = `<embed src="${urldoc2}" style="width: 100%; height: 85vh;">`
                                            break;
                                        default:
                                            file = `<h5>El formato del documento no tiene previsualización.</h5>`
                                            break;
                                    }
                                    let isActive = k == 0 ? 'active' : '';
                                    var optionText = Array.from(selectElement.options).find(option => option.value === response.TIPDOC);
                                    var textoSelect = "";
                                    if (optionText) {
                                        textoSelect = optionText.textContent || optionText.innerText;
                                    }
                                    let descrp2 = response.DESCRP;
                                    if (descrp2 == 'S-N') {
                                        descrp2 = '';
                                    }
                                    var depaUrl = "/API.LovablePHP/ZLO0016P/GetDepa/?coddep=" + response.CODDEP + "&secdep=" + response.CODSEC + "";
                                    var responseDepa = ajaxRequest(depaUrl);
                                    var depa = '';
                                    if (responseDepa.code == 200) {
                                        depa = responseDepa.data['SECDES'];
                                    }
                                    const depasec = response.CODDEP + " - " + response.CODSEC + " " + depa;
                                    var campos2 = {
                                        "cam0": response.CAM1,
                                        "cam1": response.CAM2,
                                        "cam2": response.CAM3,
                                        "cam3": response.CAM4,
                                        "cam4": response.CAM5,
                                        "cam5": response.CAM6,
                                        "cam6": response.CAM7,
                                        "cam7": response.CAM8,
                                        "cam8": response.CAM9,
                                        "cam9": response.CAM10
                                    };
                                    var urlCampos2 = "/API.LovablePHP/ZLO0015P/ListTiposFind/?tipo=" + response.TIPDOC;
                                    var responseCampos2 = ajaxRequest(urlCampos2);
                                    let inputs = '';
                                    if (responseCampos2.code == 200) {
                                        var camposDes2 = responseCampos2.data[0].CAMPOS.split("/");
                                        var cont2 = 0;
                                        var length2 = camposDes2.length;
                                        for (let i = 0; i < length2; i++) {
                                            var descripcion2 = "";
                                            if (camposDes2[i].toLowerCase() == "tienda" || camposDes2[i].toLowerCase() == "compañia") {
                                                var urlDes = "/API.LovablePHP/ZLO0001P/FindComarc/?compFiltro=" + campos2[
                                                    'cam' + i] + "";
                                                var responseDes = ajaxRequest(urlDes);
                                                descripcion2 = (responseDes.code == 200) ? responseDes.data[0]['COMDES'] : "";
                                            } else if (camposDes2[i].toLowerCase() == "proveedor") {
                                                var id = campos2['cam' + i].split("-");
                                                var tipo = id[0];
                                                var prov = id[1];
                                                var urlFind = "/API.LovablePHP/ZLO0015P/ProveedoresFind/?tipo=" + tipo +
                                                    "&proveedor=" + prov + "";
                                                var responseFind = ajaxRequest(urlFind);
                                                descripcion2 = (responseFind.code == 200) ? responseFind.data[0]['ARCNOM'] : "";
                                            } else if (camposDes2[i].toLowerCase() == "numero doc. fiscal") {

                                                if (campos2['cam' + i] == '99999999999999999999') {
                                                    campos2['cam' + i] = '';
                                                }
                                            }

                                            inputs += `<div class="col-6 col-lg-2 mt-2">
                                                <h6 class=" mt-1">` + camposDes2[i] + `:</h6></div>
                                                <div class="col-6 col-lg-4 mt-2">
                                                <label class="text-start form-control">` + campos2['cam' + i] + ` ` + descripcion2
                                                    .toUpperCase() + `</label>
                                                </div>`;
                                        }
                                    }
                                    carouselItems += `
                                        <div class="carousel-item ${isActive}">
                                            <div class="d-flex justify-content-center p-1">
                                                <div>
                                                <h5 class="mx-3">Orden: <span id="numord">${response.CAM4}</span></h5>
                                                </div>
                                                <div>
                                                <a
                                                    class="ms-4"
                                                    data-bs-toggle="collapse"
                                                    href="#collapseExample${k}"
                                                    role="button"
                                                    aria-expanded="false"
                                                    aria-controls="collapseExample${k}"
                                                >
                                                    Detalles <i class="fa-solid fa-circle-info"></i>
                                                </a>
                                                </div>
                                            </div>
                                            <div class="collapse border border-0" id="collapseExample${k}">
                                                <div class="card card-body">
                                                <div class="row">
                                                    <div class="col-12">
                                                    <div class="">
                                                        <div class="">
                                                        <div class="row mb-2">
                                                            <div class="col-6 col-lg-2">
                                                            <h6 class="mt-1">Tipo:</h6>
                                                            </div>
                                                            <div class="col-6 col-lg-4">
                                                            <label
                                                                class="text-start form-control"
                                                                id="tipDoc2"
                                                            >
                                                                ${textoSelect}
                                                            </label>
                                                            </div>
                                                            <div class="col-6 col-lg-2">
                                                            <h6 class="mt-1">Fecha de documento:</h6>
                                                            </div>
                                                            <div class="col-6 col-lg-4">
                                                            <labelclass= class="text-start form-control">
                                                                ${formatFecha(response.FECHA)}
                                                            </labelclass=>
                                                            </div>
                                                            <div class="col-12 col-lg-2 mt-2">
                                                            <h6 class="mt-1">Descripcion:</h6>
                                                            </div>
                                                            <div class="col-12 col-lg-4 mt-2">
                                                            <span class="text-justify">
                                                                ${descrp2}
                                                            </span>
                                                            </div>
                                                            <div class="col-12 col-lg-2 mt-2">
                                                            <h6 class="mt-1">Departamento:</h6>
                                                            </div>
                                                            <div class="col-12 col-lg-4 mt-2">
                                                            <label
                                                                class="text-start form-control"
                                                            >${depasec}</label>
                                                            </div>
                                                        </div>
                                                        </div>
                                                        <div class="row">
                                                        <div class="col-12">
                                                            <hr />
                                                        </div>
                                                        </div>
                                                        <div class="row">
                                                            ${inputs}</div>
                                                        <div class="row">
                                                        <div class="col-12">
                                                            <hr />
                                                        </div>
                                                        </div>
                                                        <div class="row mt-2">
                                                        <div class="col-6 col-lg-2">
                                                            <h6 class="mt-1">Usuario digitalización:</h6>
                                                        </div>
                                                        <div class="col-6 col-lg-4">
                                                            <label
                                                            class="text-start form-control"

                                                            >
                                                            ${response.USUGRA}
                                                            </label>
                                                        </div>
                                                        <div class="col-6 col-lg-2">
                                                            <h6 class="mt-1">Fecha digitalización:</h6>
                                                        </div>
                                                        <div class="col-6 col-lg-4">
                                                            <label
                                                            class="text-start form-control"

                                                            >
                                                            ${formatFecha(response.FECGRA) + ' ' + formatTime(response.HORGRA)}
                                                            </label>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                                ${file}
                                            </div>`;

                                }
                            }))
                        }
                    }

                } else {
                    $("#ordenesDiv").empty();
                    $("#ordenesDiv").append(`<div class="row">
                            <div class="col-12 p-3">
                                <div class="d-flex justify-content-center">
                                <div>
                                    <h5 class="mx-3">Orden: <span id="numord"></span></h5>
                                </div>
                                <div>
                                    <a
                                    class="ms-4"
                                    data-bs-toggle="collapse"
                                    href="#collapseExample2"
                                    role="button"
                                    aria-expanded="false"
                                    aria-controls="collapseExample2"
                                    >
                                    Detalles <i class="fa-solid fa-circle-info"></i>
                                    </a>
                                </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="collapse border border-0" id="collapseExample2">
                                <div class="card card-body">
                                    <div class="row">
                                    <div class="col-12">
                                        <div class="">
                                        <div class="">
                                            <div class="row mb-2">
                                            <div class="col-6 col-lg-2">
                                                <h6 class="mt-1">Tipo:</h6>
                                            </div>
                                            <div class="col-6 col-lg-4">
                                                <label class="text-start form-control" id="tipDoc2"></label>
                                            </div>
                                            <div class="col-6 col-lg-2">
                                                <h6 class="mt-1">Fecha de documento:</h6>
                                            </div>
                                            <div class="col-6 col-lg-4">
                                                <label
                                                class="text-start form-control"
                                                id="fechaDoc2"
                                                ></label>
                                            </div>
                                            <div class="col-12 col-lg-2 mt-2">
                                                <h6 class="mt-1">Descripcion:</h6>
                                            </div>
                                            <div class="col-12 col-lg-4 mt-2">
                                                <span class="text-justify" id="descrpDoc2"></span>
                                            </div>
                                            <div class="col-12 col-lg-2 mt-2">
                                                <h6 class="mt-1">Departamento:</h6>
                                            </div>
                                            <div class="col-12 col-lg-4 mt-2">
                                                <label
                                                class="text-start form-control"
                                                id="depaDoc2"
                                                ></label>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                            <hr />
                                            </div>
                                        </div>

                                        <div class="row" id="extraInfo2"></div>
                                        <div class="row">
                                            <div class="col-12">
                                            <hr />
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-6 col-lg-2">
                                            <h6 class="mt-1">Usuario digitalización:</h6>
                                            </div>
                                            <div class="col-6 col-lg-4">
                                            <label class="text-start form-control" id="usuaGra2"></label>
                                            </div>
                                            <div class="col-6 col-lg-2">
                                            <h6 class="mt-1">Fecha digitalización:</h6>
                                            </div>
                                            <div class="col-6 col-lg-4">
                                            <label class="text-start form-control" id="horaGra2"></label>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                            </div>
                            <div class="p-0 m-0 mt-2" id="downloadFrame2"></div>
                            `);
                    setTimeout(() => {
                        var baseUrl = "/API.LovablePHP/ZLO0016P/ListAsync/";
                        var queryParams = [];
                        queryParams.push("user=" + usuario);
                        if (tipdoc) queryParams.push("tipdoc=A");
                        if (cam0) queryParams.push("CAM1=" + cam0);
                        if (cam1) queryParams.push("CAM2=" + cam1);
                        if (cam4) queryParams.push("CAM4=" + parseInt(cam4));
                        if (modulo) queryParams.push("apl=" + modulo);

                        $("#numord").text(cam4);
                        var urlList = baseUrl + "?" + queryParams.join("&");
                        console.log(urlList);
                        $("#downloadFrame2").empty();
                        fetch(urlList, {
                            method: 'GET',
                            headers: {
                                'Content-Type': 'application/json'
                            }
                        }).then(response => {
                            return response.json();
                        }).then(data => {
                            if (data.code == 200) {
                                const response = data.data[0];
                                const extdoc2 = response.EXTDOC;
                                const urldoc2 = response.URLDOC;
                                switch (extdoc2) {
                                    case 'png':
                                    case 'jpg':
                                    case 'jpeg':
                                        $("#downloadFrame2").append('<img src="' + urldoc2 + '"  style="width:100%;" alt="">');
                                        break;
                                    case 'pdf':
                                        const box2 = document.getElementById('downloadFrame2');
                                        let pdf = document.createElement('embed');
                                        pdf.src = `${urldoc2}`;
                                        pdf.style.width = '100%';
                                        pdf.style.height = '85vh';
                                        box2.appendChild(pdf);
                                        break;
                                    default:
                                        $("#downloadFrame1").append('<h5>El formato del documento no tiene previsualización.</h5>');
                                        break;
                                }

                                //CAMPOS

                                var optionText = Array.from(selectElement.options).find(option => option.value === response.TIPDOC);
                                var textoSelect = "";
                                if (optionText) {
                                    textoSelect = optionText.textContent || optionText.innerText;
                                }
                                $("#tipDoc2").text(textoSelect);
                                $("#fechaDoc2").text(formatFecha(response.FECHA));
                                let descrp2 = response.DESCRP;
                                if (descrp2 == 'S-N') {
                                    descrp2 = '';
                                }
                                $("#descrpDoc2").text(descrp2);
                                var depaUrl = "/API.LovablePHP/ZLO0016P/GetDepa/?coddep=" + response.CODDEP + "&secdep=" + response.CODSEC + "";
                                var responseDepa = ajaxRequest(depaUrl);
                                var depa = '';
                                if (responseDepa.code == 200) {
                                    depa = responseDepa.data['SECDES'];
                                }
                                $("#depaDoc2").text(response.CODDEP + " - " + response.CODSEC + " " + depa);
                                $("#usuaGra2").text(response.USUGRA);
                                $("#horaGra2").text(formatFecha(response.FECGRA) + ' ' + formatTime(response.HORGRA));
                                var campos2 = {
                                    "cam0": response.CAM1,
                                    "cam1": response.CAM2,
                                    "cam2": response.CAM3,
                                    "cam3": response.CAM4,
                                    "cam4": response.CAM5,
                                    "cam5": response.CAM6,
                                    "cam6": response.CAM7,
                                    "cam7": response.CAM8,
                                    "cam8": response.CAM9,
                                    "cam9": response.CAM10
                                };
                                var urlCampos2 = "/API.LovablePHP/ZLO0015P/ListTiposFind/?tipo=" + response.TIPDOC;
                                var responseCampos2 = ajaxRequest(urlCampos2);
                                if (responseCampos2.code == 200) {

                                    const inputs2 = $("#extraInfo2");
                                    inputs2.empty();
                                    var camposDes2 = responseCampos2.data[0].CAMPOS.split("/");
                                    var cont2 = 0;
                                    var length2 = camposDes2.length;
                                    for (let i = 0; i < length2; i++) {
                                        var descripcion2 = "";
                                        if (camposDes2[i].toLowerCase() == "tienda" || camposDes2[i].toLowerCase() == "compañia") {
                                            var urlDes = "/API.LovablePHP/ZLO0001P/FindComarc/?compFiltro=" + campos2[
                                                'cam' + i] + "";
                                            var responseDes = ajaxRequest(urlDes);
                                            descripcion2 = (responseDes.code == 200) ? responseDes.data[0]['COMDES'] : "";
                                        } else if (camposDes2[i].toLowerCase() == "proveedor") {
                                            var id = campos2['cam' + i].split("-");
                                            var tipo = id[0];
                                            var prov = id[1];
                                            var urlFind = "/API.LovablePHP/ZLO0015P/ProveedoresFind/?tipo=" + tipo +
                                                "&proveedor=" + prov + "";
                                            var responseFind = ajaxRequest(urlFind);
                                            descripcion2 = (responseFind.code == 200) ? responseFind.data[0]['ARCNOM'] : "";
                                        } else if (camposDes2[i].toLowerCase() == "numero doc. fiscal") {

                                            if (campos2['cam' + i] == '99999999999999999999') {
                                                campos2['cam' + i] = '';
                                            }
                                        }

                                        inputs2.append(`<div class="col-6 col-lg-2 mt-2">
                                                <h6 class=" mt-1">` + camposDes2[i] + `:</h6></div>
                                                <div class="col-6 col-lg-4 mt-2">
                                                <label class="text-start form-control">` + campos2['cam' + i] + ` ` + descripcion2
                                                .toUpperCase() + `</label>
                                                </div>`);
                                    }
                                }

                                //
                            }
                        });
                    }, 500);

                }
            }).then(() => {
                Promise.all(fetchPromises).then(() => {
                    if (countOrdenes > 1) {
                        let div = `<div class="carousel carousel-dark slide">
                                        <button class="carousel-control-prev ms-5 ps-5" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Previous</span>
                                        </button>
                                        <p class="text-center">Ordenes encontradas: ${countOrdenes}</p>
                                        <button class="carousel-control-next me-5 pe-5" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Next</span>
                                        </button>
                                      </div>
                                      <div id="carouselExample" class="carousel carousel-dark slide">
                                        <div class="carousel-indicators">${buttons}</div>
                                        <div class="carousel-inner">${carouselItems}</div>
                                      </div>`;
                        $("#ordenesDiv").empty();
                        $("#ordenesDiv").append(div);
                    }
                }).catch(error => {
                    console.error("Error en las solicitudes fetch:", error);
                });
            })

        }
        function findCons1(nomcard, usugra, fecgra, horgra, extdoc, urldoc, tipdoc, descrp, fecha, cam0, cam1, cam2, cam3, cam4, cam5, cam6, cam7, cam8, cam9, coddep, codsec, apr, mrpdelete) {
            $("#trashDoc").empty();
            // Si no hay URL del documento, mostrar aviso y salir
            if (!urldoc || urldoc.trim() === '') {
                $("#downloadFrame").empty();
                $("#downloadFrame").append(`
                    <div class="text-center py-4 px-3">
                        <i class="fa-solid fa-triangle-exclamation fa-3x text-warning mb-3"></i>
                        <h5 class="text-danger fw-bold mt-2">URL del documento no encontrada</h5>
                        <p class="text-muted mb-0">No se encontró la URL asociada a este documento.<br>Por favor consulte con el administrador del sistema.</p>
                    </div>`);
                $("#downloadCard").empty();
                $("#AuthDoc").empty();
                $("#AuthDiv").addClass('d-none');
                $("#trashDoc").empty();
                let titleDoc = apr === 'A' ? `${nomcard}<span class="badge text-bg-success text-white ms-4">Aprobado</span>` : nomcard;
                $("#titleDoc").html(titleDoc);
                var selectElement = document.getElementById('tiposDoc');
                var optionText = Array.from(selectElement.options).find(option => option.value === tipdoc);
                $("#tipDoc").text(optionText ? (optionText.textContent || optionText.innerText) : '');
                $("#fechaDoc").text(formatFecha(fecha));
                $("#descrpDoc").text(descrp === 'S-N' ? '' : descrp);
                var depaUrl = "/API.LovablePHP/ZLO0016P/GetDepa/?coddep=" + coddep + "&secdep=" + codsec;
                var responseDepa = ajaxRequest(depaUrl);
                $("#depaDoc").text(coddep + " - " + codsec + (responseDepa.code == 200 ? " " + responseDepa.data['SECDES'] : ''));
                $("#usuaGra").text(usugra);
                $("#horaGra").text(formatFecha(fecgra) + ' ' + formatTime(horgra));
                $("#extraInfo").empty();
                return;
            }

            $("#downloadFrame").empty();
            switch (extdoc) {
                case 'png':
                case 'jpg':
                case 'jpeg':
                    $("#downloadFrame").append('<img src="' + urldoc +
                        '"  style="width:200px;" alt="">');
                    break;
                case 'xlsx':
                    $("#downloadFrame").append('<img src="../../assets/img/icons/excel.png" style="width:150px;" alt="">');
                    break;
                case 'docx':
                    $("#downloadFrame").append('<img src="../../assets/img/icons/word.png" style="width:150px;" alt="">');
                    break;
                case 'pdf':
                    $("#downloadFrame").append('<img src="../../assets/img/icons/pdf.png" style="width:150px;" alt="">');
                    break;
                case 'txt':
                    $("#downloadFrame").append('<img src="../../assets/img/icons/txt.png" style="width:150px;" alt="">');
                    break;
                case 'ppx':
                    $("#downloadFrame").append('<img src="../../assets/img/icons/pp.png" style="width:150px;" alt="">');
                    break;
                case 'zip':
                case 'rar':
                    $("#downloadFrame").append('<img src="../../assets/img/icons/folder.png" style="width:150px;" alt="">');
                    break;

                default:
                    $("#downloadFrame").append('<img src="../../assets/img/icons/file.png" style="width:150px;" alt="">');
                    break;
            }
            $("#downloadCard").empty();
            if (extdoc == 'pdf' || extdoc == 'png' || extdoc == 'jpg' || extdoc == 'jpeg') {
                $("#downloadCard").append(
                    `
            <div class="row m-3">
                <div class="col-6">
                <a class="btn btn-warning fw-bold text-white" style="width:100%;" target="_blank" href="` +
                    urldoc + `" >Visualizar documento <i class="fa-solid fa-eye"></i></a>

                </div>
                <div class="col-6">
                    <a class="btn btn-info fw-bold text-white" style="width:100%;" href="` +
                    urldoc + `" download>Descargar <i class="fa-solid fa-download"></i></a>
                </div>
            </div>
            `);
            } else {
                $("#downloadCard").append(
                    `
                <div class="col-12">
                    <a class="btn btn-info fw-bold text-white" style="width:100%;" href="` +
                    urldoc + `" download>Descargar <i class="fa-solid fa-download"></i></a>
                </div>
            </div>
            `);
            }
            $("#AuthDoc").empty();
            var permisos = "<?php echo isset($_SESSION['PERESP']) ? $_SESSION['PERESP'] : ''; ?>";
            if (permisos === 'S') {
                var urlPermisos = "/API.LovablePHP/ZLO0015P/GetPermiso/?user=" + usuario + "";
                var responsePermisos = ajaxRequest(urlPermisos);
                if (responsePermisos.code == 200) {
                    var data = responsePermisos.data;
                    let hasDeleteAction = false;
                    for (let i = 0; i < data.length; i++) {
                        if (data[i]['ACCION'] == 'E') {
                            hasDeleteAction = true;
                            if (apr != 'A') {
                                var showDelete = true;
                                if (tipdoc === 'MRP' && String(mrpdelete) === 'false') {
                                    showDelete = false;
                                    console.log("Card " + nomcard + ": No se muestra botón eliminar. El tipo es MRP y MRPDELETE es false.");
                                }
                                if (showDelete) {
                                    console.log("Card " + nomcard + ": Se muestra botón eliminar. Cumple todos los requisitos.");
                                    $("#trashDoc").empty();
                                    $("#trashDoc").append(
                                        ` <button type="button" class="btn btn-danger m-0 mt-2 me-3  text-white" onclick="deleteCard('` +
                                        nomcard +
                                        `','` + usugra + `','` + fecgra + `','` + horgra + `','` + extdoc + `','` + urldoc +
                                        `','` + tipdoc + `')" ><i class="fa-solid fa-trash-can fw-bold"></i></button>`);
                                }
                            } else {
                                console.log("Card " + nomcard + ": No se muestra botón eliminar. El documento está aprobado (apr == 'A').");
                            }
                        } else {
                            if (data[i]['ACCION'] == 'A') {
                                var urlAuth = "/API.LovablePHP/ZLO0016P/ISAuth/?nomdoc=" + nomcard +
                                    "&urldoc=" + urldoc + "";
                                var responseAuth = ajaxRequest(urlAuth);
                                if (responseAuth.code == 200) {
                                    $("#AuthDiv").removeClass('d-none');
                                    $("#userAuth").text(responseAuth.data[0]['USUREV']);
                                    $("#fechaAuth").text(formatFecha(responseAuth.data[0]['FECGRA']));
                                    $("#horaAuth").text(formatTime(responseAuth.data[0]['HORGRA']));
                                } else {
                                    $("#AuthDiv").addClass('d-none');
                                    $("#AuthDoc").append(
                                        ` <button type="button" class="btn btn-success text-white mt-1 fw-bold" style="width:100%;"  onclick="authCard('` +
                                        nomcard +
                                        `','` + usuario + `','` + fecgra + `','` + horgra + `','` + extdoc + `','` +
                                        urldoc +
                                        `')">
                            <i class="fa-solid fa-clipboard-check fw-bold fs-5"></i> Autorizar documento </button>`);
                                }
                            }
                        }
                    }
                    if (!hasDeleteAction) {
                        console.log("Card " + nomcard + ": No se muestra botón eliminar. El usuario no tiene acción 'E' asignada.");
                    }
                } else {
                    console.log("Card " + nomcard + ": No se muestra botón eliminar. Error al consultar permisos (código != 200).");
                }
                
                fetch('/API.LovablePHP/ZLO0016P/GetTipos')
                    .then(response => response.json())
                    .then(data => {
                        if (data.code == 200) {
                            const tipos = data.data;
                            const documento = tipos.find(t => t.TIPWEB === tipdoc);
                            if (documento && usugra == usuario) {
                                $("#trashDoc").empty();
                                $("#trashDoc").append(
                                    ` <button type="button" class="btn btn-danger m-0 mt-2 me-3  text-white" onclick="deleteCard('` +
                                    nomcard +
                                    `','` + usugra + `','` + fecgra + `','` + horgra + `','` + extdoc + `','` + urldoc +
                                    `','` + tipdoc + `')" ><i class="fa-solid fa-trash-can fw-bold"></i></button>`);
                            }
                        }
                    });
            } else {
                console.log("Card " + nomcard + ": No se muestra botón eliminar. PERESP no es 'S'.");
                fetch('/API.LovablePHP/ZLO0016P/GetTipos')
                    .then(response => response.json())
                    .then(data => {
                        if (data.code == 200) {
                            const tipos = data.data;
                            const documento = tipos.find(t => t.TIPWEB === tipdoc);
                            if (documento && usugra == usuario) {
                                $("#trashDoc").empty();
                                $("#trashDoc").append(
                                    ` <button type="button" class="btn btn-danger m-0 mt-2 me-3  text-white" onclick="deleteCard('` +
                                    nomcard +
                                    `','` + usugra + `','` + fecgra + `','` + horgra + `','` + extdoc + `','` + urldoc +
                                    `','` + tipdoc + `')" ><i class="fa-solid fa-trash-can fw-bold"></i></button>`);
                            }
                        }
                    });

            }
            let titleDoc = apr === 'A' ? `${nomcard}<span class="badge text-bg-success text-white ms-4">Aprobado</span>` : nomcard;
            $("#titleDoc").html(titleDoc);

            var selectElement = document.getElementById('tiposDoc');
            var optionText = Array.from(selectElement.options).find(option => option.value === tipdoc);
            var textoSelect = "";
            if (optionText) {
                textoSelect = optionText.textContent || optionText.innerText;
            }
            $("#tipDoc").text(textoSelect);
            $("#fechaDoc").text(formatFecha(fecha));
            if (descrp == 'S-N') {
                descrp = '';
            }
            $("#descrpDoc").text(descrp);
            var depaUrl = "/API.LovablePHP/ZLO0016P/GetDepa/?coddep=" + coddep + "&secdep=" + codsec +
                "";
            var responseDepa = ajaxRequest(depaUrl);
            var depa = '';
            if (responseDepa.code == 200) {
                depa = responseDepa.data['SECDES'];
            }
            $("#depaDoc").text(coddep + " - " + codsec + " " + depa);
            $("#usuaGra").text(usugra);
            $("#horaGra").text(formatFecha(fecgra) + ' ' + formatTime(horgra));
            var campos = {
                cam0,
                cam1,
                cam2,
                cam3,
                cam4,
                cam5,
                cam6,
                cam7,
                cam8,
                cam9
            };
            var urlCampos = "/API.LovablePHP/ZLO0015P/ListTiposFind/?tipo=" + tipdoc;
            var responseCampos = ajaxRequest(urlCampos);
            if (responseCampos.code == 200) {

                const inputs = $("#extraInfo");
                inputs.empty();
                var camposDes = responseCampos.data[0].CAMPOS.split("/");
                var cont = 0;
                var length = camposDes.length;
                for (let i = 0; i < length; i++) {
                    var descripcion = "";
                    if (camposDes[i].toLowerCase() == "tienda" || camposDes[i].toLowerCase() == "compañia") {
                        try {
                            var urlDes = "/API.LovablePHP/ZLO0001P/FindComarc/?compFiltro=" + campos['cam' + i] + "";
                            var responseDes = ajaxRequest(urlDes);
                            descripcion = (responseDes.code == 200) ? responseDes.data[0]['COMDES'] : "";
                        } catch (error) {
                            console.error(error.message)
                        }
                    } else if (camposDes[i].toLowerCase() == "proveedor") {
                        try {
                            var id = campos['cam' + i].split("-");
                            var tipo = id[0];
                            var prov = id[1];
                            var urlFind = "/API.LovablePHP/ZLO0015P/ProveedoresFind/?tipo=" + tipo +
                                "&proveedor=" + prov + "";
                            var responseFind = ajaxRequest(urlFind);
                            descripcion = (responseFind.code == 200) ? responseFind.data[0]['ARCNOM'] : "";
                        } catch (error) {
                            console.error(error.message)
                        }
                    } else if (camposDes[i].toLowerCase() == "numero doc. fiscal") {

                        if (campos['cam' + i] == '99999999999999999999') {
                            campos['cam' + i] = '';
                        }
                    }

                    inputs.append(`<div class="col-6 col-lg-2 mt-2">
                                <h6 class=" mt-1">` + camposDes[i] + `:</h6></div>
                                <div class="col-6 col-lg-4 mt-2">
                                <label class="text-start form-control">` + campos['cam' + i] + ` ` + descripcion
                            .toUpperCase() + `</label>
                                </div>`);
                }
            }


        }

        function truncarTexto(texto) {
            if (texto.length <= 11) {
                return texto;
            }
            return texto;
            //return texto.substring(0, 11) + "...";
        }

        function deleteCard(nomcard, usugra, fecgra, horgra, extdoc, urldoc, tipdoc) {
            var urlDelete = "/API.LovablePHP/ZLO0016P/Delete/?nomdoc=" + nomcard + "&urldoc=" + urldoc + "&tipdoc=" + tipdoc + "";
            var response = ajaxRequest(urlDelete);
            if (response.code == 200) {
                chargeTable();
            }
            $("#docInfo").modal('hide');
        }

        function authCard(nomcard, usugra, fecgra, horgra, extdoc, urldoc) {
            fecgra = currentDate();
            horgra = currentTime();
            var urlAuth = "/API.LovablePHP/ZLO0016P/Auth/?nomdoc=" + nomcard + "&urldoc=" + urldoc +
                "&user=" + usugra + "&fecgra=" + fecgra + "&horgra=" + horgra + "";
            var response = ajaxRequest(urlAuth);
            if (response.code == 200) {
                chargeTable();
            }
            $("#docInfo").modal('hide');
        }

        function currentTime() {
            const fecha = new Date();
            const horas = fecha.getHours().toString().padStart(2, "0");
            const minutos = fecha.getMinutes().toString().padStart(2, "0");
            const segundos = fecha.getSeconds().toString().padStart(2, "0");
            const horaActual = horas + minutos + segundos;
            return horaActual;
        }

        function currentDate() {
            const fecha = new Date();
            const año = fecha.getFullYear();
            const mes = (fecha.getMonth() + 1).toString().padStart(2, "0");
            const dia = fecha.getDate().toString().padStart(2, "0");
            const fechaActual = año.toString() + mes + dia;
            return fechaActual;
        }

        function formatFecha(inputDate) {
            var year = inputDate.substring(0, 4);
            var month = inputDate.substring(4, 6);
            var day = inputDate.substring(6, 8);
            var formattedDate = day + "/" + month + "/" + year;
            return formattedDate;
        }

        function formatFechaInput(inputDate) {
            var year = inputDate.substring(10, 6);
            var month = inputDate.substring(3, 5);
            var day = inputDate.substring(0, 2);
            var formattedDate = year + month + day;

            return formattedDate;
        }

        function formatTime(inputTime) {
            inputTime = (inputTime.length < 6 ? "0" + inputTime : inputTime);
            var hour = inputTime.substring(0, 2);
            var minute = inputTime.substring(2, 4);
            var second = inputTime.substring(4, 6);
            var formattedHour = parseInt(hour);
            var ampm = "AM";
            if (formattedHour >= 12) {
                ampm = "PM";
                if (formattedHour > 12) {
                    formattedHour -= 12;
                }
            }
            if (formattedHour === 0) {
                formattedHour = 12;
            }
            var formattedTime = formattedHour + ":" + minute + " " + ampm;
            return formattedTime;
        }
        function ajaxRequest(url, data = {}, method = "GET") {
            var dataResponse = null;
            var Token = null;
            var HTTPError = {
                message: '',
                code: 0,
                success: false,
                data: null
            };
            $.ajax({
                url: url,
                data: JSON.stringify(data),
                method: method,
                dataType: "json",
                headers: {
                    'Content-Type': 'application/json',
                },
                async: false,
                success: function (response) {
                    dataResponse = response;
                },
                error: function (jqXHR, exception) {
                    HTTPError.code = jqXHR.status;
                    HTTPError.data = jqXHR;
                    HTTPError.message += "Request http Error: " + url + ", Exception: ";
                    dataResponse = HTTPError;
                    console.log(HTTPError);
                }
            });
            return dataResponse;
        }
    </script>
    <div class="modal fade" id="docInfo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Información del documento</h1>
                    <button type="button" class="btn-close" onclick="$('#docInfo').modal('hide')"></button>
                </div>
                <div class="modal-body">
                    <div class="card">
                        <div class="row">
                            <div class="col-12 col-lg-1">

                            </div>
                            <div class="col-10 col-lg-10">
                                <div class="card-body text-center p-3" id="downloadFrame">
                                </div>
                            </div>
                            <div class="col-2 col-lg-1 p-0 text-end" id="trashDoc">

                            </div>
                        </div>
                        <div id="downloadCard">

                        </div>
                    </div>
                    <div class="card mt-2">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 text-center">
                                    <h5 class="mt-2 mb-2" id="titleDoc"></h5>
                                </div>
                                <div class="col-12" id="AuthDoc">

                                </div>
                                <div id="AuthDiv" class="col-12 rounded mt-2 bg-success d-none">
                                    <div class="row p-2 text-center text-white">
                                        <div class="col-12">
                                            <h5 class="mt-2 mb-3 fw-bold">Documento autorizado</h5>
                                        </div>
                                        <div class="col-4">
                                            <label>Autorizado por:</label>
                                            <span id="userAuth"></span>
                                        </div>
                                        <div class="col-4">
                                            <label>Fecha:</label>
                                            <span id="fechaAuth"></span>
                                        </div>
                                        <div class="col-4">
                                            <label>Hora:</label>
                                            <span id="horaAuth"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <hr>
                                </div>
                                <div class="col-12">
                                    <div class="">
                                        <div class="">
                                            <div class="row mb-2">
                                                <div class="col-6 col-lg-2">
                                                    <h6 class=" mt-1">Tipo:</h6>
                                                </div>
                                                <div class="col-6 col-lg-4">
                                                    <label class="text-start form-control" id="tipDoc"></label>
                                                </div>
                                                <div class="col-6 col-lg-2">
                                                    <h6 class=" mt-1">Fecha de documento:</h6>
                                                </div>
                                                <div class="col-6 col-lg-4">
                                                    <label class="text-start form-control" id="fechaDoc"></label>
                                                </div>
                                                <div class="col-12 col-lg-2 mt-2">
                                                    <h6 class=" mt-1">Descripcion:</h6>
                                                </div>
                                                <div class="col-12 col-lg-4 mt-2">
                                                    <span class="text-justify " id="descrpDoc"></span>
                                                </div>
                                                <div class="col-12 col-lg-2 mt-2">
                                                    <h6 class=" mt-1">Departamento:</h6>
                                                </div>
                                                <div class="col-12 col-lg-4 mt-2">
                                                    <label class="text-start form-control" id="depaDoc"></label>
                                                </div>
                                            </div>
                                            <!--<div>
                                            <button class="btn p-0 m-0" style="width:50px;">Editar <i class="fa-solid fa-pen-to-square"></i></button>
                                            </div>-->
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <hr>
                                            </div>
                                        </div>

                                        <div class="row " id="extraInfo">

                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <hr>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-6 col-lg-2">
                                                <h6 class=" mt-1">Usuario digitalización:</h6>
                                            </div>
                                            <div class="col-6 col-lg-4">
                                                <label class="text-start form-control" id="usuaGra"></label>
                                            </div>
                                            <div class="col-6 col-lg-2">
                                                <h6 class=" mt-1">Fecha digitalización:</h6>
                                            </div>
                                            <div class="col-6 col-lg-4">
                                                <label class="text-start form-control" id="horaGra"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="docInfo2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Información del documento</h1>
                    <button type="button" class="btn-close" onclick="$('#docInfo2').modal('hide')"></button>
                </div>
                <div class="modal-body row">
                    <div class="col-6">
                        <div class="row">
                            <div class="col-12 p-3">
                                <div class="d-flex justify-content-center">
                                    <div>
                                        <h5 class="mx-3">Factura: <span id="numfac"></span> </h5>
                                    </div>
                                    <div>
                                        <a class="ms-4" data-bs-toggle="collapse" href="#collapseExampleK" role="button"
                                            aria-expanded="false" aria-controls="collapseExampleK">
                                            Detalles <i class="fa-solid fa-circle-info"></i>
                                        </a>
                                    </div>
                                </div>

                            </div>
                            <div class="col-12">
                                <div class="collapse border border-0" id="collapseExampleK">
                                    <div class="card card-body">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="">
                                                    <div class="">
                                                        <div class="row mb-2">
                                                            <div class="col-6 col-lg-2">
                                                                <h6 class=" mt-1">Tipo:</h6>
                                                            </div>
                                                            <div class="col-6 col-lg-4">
                                                                <label class="text-start form-control"
                                                                    id="tipDoc1"></label>
                                                            </div>
                                                            <div class="col-6 col-lg-2">
                                                                <h6 class=" mt-1">Fecha de documento:</h6>
                                                            </div>
                                                            <div class="col-6 col-lg-4">
                                                                <label class="text-start form-control"
                                                                    id="fechaDoc1"></label>
                                                            </div>
                                                            <div class="col-12 col-lg-2 mt-2">
                                                                <h6 class=" mt-1">Descripcion:</h6>
                                                            </div>
                                                            <div class="col-12 col-lg-4 mt-2">
                                                                <span class="text-justify " id="descrpDoc1"></span>
                                                            </div>
                                                            <div class="col-12 col-lg-2 mt-2">
                                                                <h6 class=" mt-1">Departamento:</h6>
                                                            </div>
                                                            <div class="col-12 col-lg-4 mt-2">
                                                                <label class="text-start form-control"
                                                                    id="depaDoc1"></label>
                                                            </div>
                                                        </div>
                                                        <!--<div>
                                            <button class="btn p-0 m-0" style="width:50px;">Editar <i class="fa-solid fa-pen-to-square"></i></button>
                                            </div>-->
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <hr>
                                                        </div>
                                                    </div>

                                                    <div class="row " id="extraInfo1">

                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <hr>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-6 col-lg-2">
                                                            <h6 class=" mt-1">Usuario digitalización:</h6>
                                                        </div>
                                                        <div class="col-6 col-lg-4">
                                                            <label class="text-start form-control"
                                                                id="usuaGra1"></label>
                                                        </div>
                                                        <div class="col-6 col-lg-2">
                                                            <h6 class=" mt-1">Fecha digitalización:</h6>
                                                        </div>
                                                        <div class="col-6 col-lg-4">
                                                            <label class="text-start form-control"
                                                                id="horaGra1"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-0 m-0 mt-2" id="downloadFrame1">
                        </div>
                    </div>
                    <div class="col-6" id="ordenesDiv">

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalProveedores" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
                    <button type="button" class="btn-close" onclick="$('#modalProveedores').modal('hide')"></button>
                </div>
                <div class="modal-body">
                    <div class="table-container mt-3" style="width:100%;">
                        <table id="tbProveedores" class="table stripe table-hover " style="width:100%">
                            <thead>
                                <tr>
                                    <th colspan="10%" class="text-black text-start">Tipo</th>
                                    <th colspan="10%" class="text-black text-start">Proveedor</th>
                                    <th colspan="10%" class="text-black text-start">Descripción</th>
                                </tr>
                            </thead>
                            <tbody id="tbProveedoresBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalRangeDocumento" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Selecciona un rango de fechas</h1>

                    <button type="button" class="btn-close" onclick="$('#modalRangeDocumento').modal('hide')"></button>
                </div>
                <div class="modal-body">
                    <label class="me-3">Fecha de documento</label>
                    <div id="dayRange">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="saveFecha()">Aceptar</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalRangeGrabado" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Selecciona un rango de fechas</h1>

                    <button type="button" class="btn-close" onclick="$('#modalRangeGrabado').modal('hide')"></button>
                </div>
                <div class="modal-body">
                    <label class="me-3">Fecha de digitalización</label>
                    <div id="dayRange2">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="saveFecha()">Aceptar</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalTiendas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Selecciona una tienda</h1>

                    <button type="button" class="btn-close" onclick="$('#modalTiendas').modal('hide')"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <input type="text" class="d-none" id="inputIdTiendas">
                            <label class="mb-3">Tienda: </label>
                            <select id="tiendasSelect" class="form-select">

                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="saveTienda()">Aceptar</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalCompania" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Selecciona una compañía</h1>

                    <button type="button" class="btn-close" onclick="$('#modalCompania').modal('hide')"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <input type="text" class="d-none" id="inputIdCompania">
                            <label class="mb-3">Compañía: </label>
                            <select id="CompaniaSelect" class="form-select">

                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="saveCompania()">Aceptar</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>