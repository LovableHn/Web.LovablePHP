<script>
    var agrupSelect = "";
    var filtroP = "";
    document.addEventListener('DOMContentLoaded', function () {
        var usuario = '<?php echo $_SESSION['CODUSU']; ?>';
        fetch(`/API.LOVABLEPHP/ZLO0012P/ListAgrupacion/?user=${usuario}`)
            .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
            .then((data) => {
                if (data.code == 200) {
                    var options = "";
                    data.data.forEach(item => {
                        options += "<option value='" + item['CODIGO'] + "'>" + item['DESCRI'] + "</option>";
                    });
                    document.getElementById('cbbAgrupacion').innerHTML += options;
                    const validator = '<?php echo $valAgrup; ?>';
                    if (validator == "false") {
                        agrupSelect = data.data[0]['CODIGO'];
                    } else {
                        agrupSelect = '<?php echo $agrup; ?>';
                    }
                    if (agrupSelect == "0") {
                        agrupSelect = data.data[0]['CODIGO'];
                    }
                    document.getElementById('cbbAgrupacion').value = agrupSelect;

                    document.getElementById('cbbAgrupacion').addEventListener('change', function () {
                        document.getElementById('formFiltros').submit();
                    });


                    var productosCk1 = <?php echo $ckProductos1; ?>;
                    $('#productosCk1').prop('checked', productosCk1);

                    $("#productosCk1").change(function () {
                        $("#formFiltros").submit();
                    });
                    var cond = productosCk1 ? "1" : "0";
                    var filtroP = '<?php echo $filtro; ?>';
                    ['check4', 'check3', 'check2', 'check1'].forEach(checkId => {
                        document.getElementById(checkId).addEventListener('change', function () {
                            document.getElementById('formFiltros').submit();
                        });
                    });
                    $("input[name=radioFiltro][value=" + filtroP + "]").prop('checked', true);
                    var table = $('#myTableSeguimiento').DataTable({
                        language: {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                            loadingRecords: `<button class="btn btn-danger " type="button" disabled>
                                                <span class="spinner-border text-white" style="width: 1.5rem; height: 1.5rem;"
                                                    aria-hidden="true"></span>
                                                <span role="status" class="ms-2 text-white fs-4">Cargando...</span>
                                            </button>`
                        },
                        fixedColumns: {
                            left: 1,
                        },
                        "pageLength": 20,
                        "ajax": {
                            "url": "/API.LOVABLEPHP/ZLO0012P/List/?agrup=" + agrupSelect +
                                "&cond=1&filtro=" + filtroP + "",
                            "type": "POST",
                            "complete": function (xhr) {
                                $("#thProcessing").addClass('d-none');
                                var registrosMismoEstilo = [];
                                var table = $('#myTableSeguimiento').DataTable();
                                table.rows().every(function (rowIdx, tableLoop, rowLoop) {
                                    var data = this.data();
                                    var rowNode = this.node();
                                    if (rowIdx < table.rows().count() - 1) {
                                        $(rowNode).addClass('clickable-row');
                                        $(rowNode).attr('data-estilo', data.ESTILO);
                                        registrosMismoEstilo.push(data);
                                    }
                                });
                                $('#myTableSeguimiento').on('dblclick', '.clickable-row', function () {
                                    var estiloValue = $(this).data('estilo');
                                    var registrosFiltrados = registrosMismoEstilo.filter(function (
                                        registro) {
                                        if (registro.ESTILO == estiloValue) {
                                            return registro;
                                        }
                                    });
                                    openModalDetalles(estiloValue);
                                });
                            },
                            error: function (xhr, status, error) {
                                console.error(error);
                                requestError = true;
                            }
                        },
                        "columns": [
                            {
                                "data": "ESTILO",
                                className: "text-start"
                            },
                            {
                                "data": "ROWNUM",
                                className: "text-start",
                                visible: false,
                                "searchable": false
                            },
                            {
                                "data": "TTOT",
                                className: "text-end",
                                "searchable": false
                            },
                            {
                                "data": "MESTOT",
                                className: "text-end",
                                "searchable": false
                            },
                            {
                                "data": "UNIVEN",
                                className: "text-end text-cyan",
                                "searchable": false,
                                render: function (data) {
                                    var valor = parseFloat(data);
                                    if (isNaN(valor)) {
                                        valor = '';
                                    }
                                    return valor.toLocaleString('es-419', {
                                        minimumFractionDigits: 0,
                                        maximumFractionDigits: 0
                                    });
                                }
                            },
                            {
                                "data": "PROMEN",
                                className: "text-end text-cyan",
                                "searchable": false,
                                render: function (data) {
                                    var valor = parseFloat(data);
                                    if (isNaN(valor)) {
                                        valor = '';
                                    }
                                    return valor.toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                                }
                            },
                            {
                                "data": "EXIACT",
                                className: "text-end text-green",
                                "searchable": false,
                                render: function (data, type, row) {
                                    if (type === 'display') {
                                        var valor = parseFloat(data);
                                        if (isNaN(valor)) {
                                            valor = '';
                                            return valor;
                                        } else {
                                            const value = valor.toLocaleString('es-419', {
                                                minimumFractionDigits: 0,
                                                maximumFractionDigits: 0
                                            });
                                            return `<button onClick="cantidadesByStyle(this,'${row.ESTILO}')" class="btn btn-light p-0 m-0 px-1" style="font-size: 13px;" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Ver detalles de existencias">${value}</button>`;
                                        }
                                    }
                                    return data;
                                }
                            },
                            {
                                "data": "ROTINV",
                                className: "text-end",
                                "searchable": false,
                                render: function (data) {
                                    var valor = parseFloat(data);
                                    if (isNaN(valor)) {
                                        valor = '';
                                    }
                                    return valor.toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                                }
                            },
                            {
                                "data": "MESINV",
                                className: "text-end text-warning",
                                "searchable": false,
                                render: function (data) {
                                    var valor = parseFloat(data);
                                    if (isNaN(valor)) {
                                        valor = '';
                                    }
                                    return valor.toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                                }
                            },
                            {
                                "data": "PORDES",
                                "searchable": false,
                                className: "text-end"
                            },
                            {
                                "data": "FECING",
                                "searchable": false,
                                render: function (data, type, row) {
                                    const fechaOriginal = data;
                                    if (fechaOriginal == "") {
                                        return "";
                                    } else {
                                        const year = fechaOriginal.slice(0, 4);
                                        const month = fechaOriginal.slice(4, 6);
                                        const day = fechaOriginal.slice(6, 8);
                                        const fechaConvertida = `${day} / ${month} / ${year}`;
                                        return fechaConvertida;
                                    }
                                },
                                className: "text-end"
                            },
                            {
                                "data": "FECCOM",
                                "searchable": false,
                                render: function (data, type, row) {
                                    const fechaOriginal = data;
                                    if (fechaOriginal == "") {
                                        return "";
                                    } else {
                                        const year = fechaOriginal.slice(0, 4);
                                        const month = fechaOriginal.slice(4, 6);
                                        const day = fechaOriginal.slice(6, 8);
                                        const fechaConvertida = `${day} / ${month} / ${year}`;
                                        return fechaConvertida;
                                    }
                                },
                                className: "text-end"
                            },
                            {
                                "data": "FECVEN",
                                "searchable": false,
                                render: function (data, type, row) {
                                    const fechaOriginal = data;
                                    if (fechaOriginal == "") {
                                        return "";
                                    } else {
                                        const year = fechaOriginal.slice(0, 4);
                                        const month = fechaOriginal.slice(4, 6);
                                        const day = fechaOriginal.slice(6, 8);
                                        const fechaConvertida = `${day} / ${month} / ${year}`;
                                        return fechaConvertida;
                                    }
                                },
                                className: "text-end"
                            },
                            {
                                "data": "DIAANT",
                                "searchable": false,
                                className: "text-end"
                            },
                            {
                                "data": "DIAANC",
                                "searchable": false,
                                className: "text-end"
                            },
                            {
                                "data": "DIAANV",
                                "searchable": false,
                                className: "text-end"
                            },
                            {
                                "data": "TIPINV",
                                "searchable": false,
                                "render": function (data, type, row) {
                                    switch (data) {
                                        case "L":
                                            return '<span class="text-success">' + data + '</span>';
                                            break;
                                        case "O":
                                            return '<span class="text-danger">' + data + '</span>';
                                            break;
                                        case "ND":
                                        case "D":
                                            return '<span class="text-warning">' + data + '</span>';
                                            break;
                                        default:
                                            return data;
                                            break;
                                    }
                                },
                                "className": "text-end"
                            },
                            {
                                "data": "MARCA",
                                "searchable": true,
                                className: "text-start"
                            },
                            {
                                "data": "GENERO",
                                "searchable": false,
                                className: "text-start"
                            }
                        ],
                        ordering: true,
                        order: [
                            [1, 'asc']
                        ],
                        dom: 'Bfrtip',
                        buttons: [{
                            extend: 'excelHtml5',
                            text: '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                            className: "btn btn-success text-light fs-6 ",
                            title: 'Analis-MovimientoEstilos',
                            action: function (e, dt, button, config) {
                                document.getElementById('loaderTable').classList.remove('d-none');
                                setTimeout(() => {
                                    $.fn.dataTable.ext.buttons.excelHtml5.action.call(this,
                                        e, dt, button, config);
                                    document.getElementById('loaderTable').classList.add(
                                        'd-none');
                                }, 100);
                            },
                            exportOptions: {
                                columns: [0, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18]
                            },

                            customize: function (xlsx) {
                                var sheet = xlsx.xl.worksheets['sheet1.xml'];
                                var sSh = xlsx.xl['styles.xml'];
                                var lastXfIndex = $('cellXfs xf', sSh).length - 1;
                                var lastFontIndex = $('fonts font', sSh).length - 1;
                                var i;
                                var y;
                                var f1 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="FF0000" />' + // color rojo en la fuente
                                    '</font>';
                                var f2 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="007800" />' + // color verde en la fuente
                                    '</font>';
                                var f3 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="00BBCD" />' + // color cyan de la fuente
                                    '</font>';
                                var f4 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="7E5006" />' + // color cyan de la fuente
                                    '</font>';
                                var f5 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="2A81F1" />' + // color azul oscuro de la fuente
                                    '</font>';
                                var f6 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="0F8900" />' + // color verde oscuro de la fuente
                                    '</font>';
                                var f7 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="C1C100" />' + // color amarillo de la fuente
                                    '</font>';
                                var f8 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="FFB202" />' + // color naranja de la fuente
                                    '</font>';
                                var n1 = '<numFmt formatCode="##0%"   numFmtId="300"/>';
                                var n2 = '<numFmt formatCode="#,##0.00"   numFmtId="200" />';
                                var s1 =
                                    '<xf numFmtId="300" fontId="0" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyNumberFormat="1"/>';
                                var s2 =
                                    '<xf numFmtId="0" fontId="2" fillId="2" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="center"/></xf>';
                                var s3 =
                                    '<xf numFmtId="4" fontId="2" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyNumberFormat="1"/>'
                                var s4 =
                                    '<xf numFmtId="0" fontId="2" fillId="2" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="center" wrapText="1"/></xf>'
                                var s5 = '<xf  numFmtId="200" fontId="' + (lastFontIndex + 1) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s6 = '<xf  numFmtId="200" fontId="' + (lastFontIndex + 2) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s7 = '<xf  numFmtId="300" fontId="' + (lastFontIndex + 1) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s8 = '<xf  numFmtId="300" fontId="' + (lastFontIndex + 2) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s9 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 3) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s10 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 4) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s11 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 5) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s12 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 6) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s13 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 7) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s14 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 8) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                sSh.childNodes[0].childNodes[0].innerHTML += n1 + n2;
                                sSh.childNodes[0].childNodes[1].innerHTML += f1 + f2 + f3 + f4 +
                                    f5 +
                                    f6 + f7 + f8;
                                sSh.childNodes[0].childNodes[5].innerHTML += s1 + s2 + s3 + s4 +
                                    s5 +
                                    s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14;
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
                                $('c[r=A1] t', sheet).text(
                                    'REPORTE DE ANALISIS DE MOVIMIENTO DE ESTILOS (UNIDADES) ' + ($(
                                        "#cbbAgrupacion option:selected").text()).toUpperCase());
                                $('row:eq(0) c', sheet).attr('s', greyBoldCentered);
                                $('row:eq(1) c', sheet).attr('s', 7);
                                $('row', sheet).each(function () {
                                    var row = $(this);
                                    if (row.index() < 2) {
                                        return;
                                    }
                                    $('c[r^="D"], c[r^="E"]', row).attr('s', textCyan);
                                    $('c[r^="F"]', row).attr('s', textgreen1);
                                    $('c[r^="H"]', row).attr('s', textYellow);
                                    var cellE = $('c[r^="P"]', row);
                                    switch (cellE.text()) {
                                        case "L":
                                            $('c[r^="P"]', row).attr('s', textgreen1);
                                            break;
                                        case "O":
                                            $('c[r^="P"]', row).attr('s', textred1);
                                            break;
                                        case "ND":
                                        case "D":
                                            $('c[r^="P"]', row).attr('s', textYellow);
                                            break;
                                        default:
                                            $('c[r^="P"]', row).attr('s', 52);
                                            break;
                                    }
                                    if (cellE.text() === "TOTAL" || cellE.text() ===
                                        "TOTALM") {
                                        $('c[r^="A"], c[r^="B"], c[r^="C"], c[r^="D"], c[r^="E"], c[r^="F"], c[r^="G"], c[r^="H"], c[r^="I"], c[r^="J"], c[r^="K"], c[r^="L"], c[r^="M"], c[r^="N"], c[r^="O"], c[r^="P"], c[r^="Q"], c[r^="R"], c[r^="S"], c[r^="T"], c[r^="U"], c[r^="V"], c[r^="W"], c[r^="X"], c[r^="Y"], c[r^="Z"], c[r^="AA"], c[r^="AB"], c[r^="AC"], c[r^="AD"], c[r^="AE"], c[r^="AF"], c[r^="AG"]',
                                            row).attr('s', 7);
                                        $('c[r^="A"], c[r^="B"], c[r^="C"], c[r^="D"], c[r^="E"]',
                                            row).text('s', ' ');
                                    }
                                });
                                var tagName = sSh.getElementsByTagName('sz');
                                for (i = 0; i < tagName.length; i++) {
                                    tagName[i].setAttribute("val", "13")
                                }
                            }
                        }]
                    });
                    table.on('search.dt', function () {
                        var searchTerm = table.search();
                        $('#myTableSeguimiento_filter input').val(searchTerm.toUpperCase())
                    });
                    table.on('draw.dt', function () {
                        const tooltipTriggerList = document.querySelectorAll(
                            '[data-bs-toggle="tooltip"]'
                        );
                        const tooltipList = [...tooltipTriggerList].map(
                            (tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl)
                        );
                    });

                    // Listener para filtrar por marca
                    document.getElementById('marcaFiltro').addEventListener('input', function () {
                        var marcaValue = this.value
                        table.column(17).search(marcaValue).draw();
                    });
                } else {
                    var table = $('#myTableSeguimiento').DataTable({
                        language: {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                            loadingRecords: `< button class= "btn btn-danger " type = "button" disabled >
                                                <span class="spinner-border text-white" style="width: 1.5rem; height: 1.5rem;"
                                                    aria-hidden="true"></span>
                                                <span role="status" class="ms-2 text-white fs-4">Cargando...</span>
                                            </button > `
                        },
                        ordering: true,
                        order: [
                            [1, 'asc']
                        ],
                        dom: 'Bfrtip',
                        buttons: []
                    });
                }
            })
            .finally(() => {
                const spinner = document.querySelector(".spinner-wrapper");
                spinner.style.display = "none";
            })
    });
    function openModalDetalles(estilo) {
        var agrup = $("#cbbAgrupacion").val();
        var lastcolor = null;
        var color = ' ';
        var count = 0;
        fetch(`/API.LOVABLEPHP/ZLO0012P/GetDeta/?agrup=${agrup}&estilo=${estilo}`)
            .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
            .then((data) => {
                if (data.code == 200) {
                    var tableDetalles = $('#myTableDetallesBody');
                    tableDetalles.empty();
                    var options = "";
                    for (let i = 0; i < data.data.length; i++) {
                        color = data.data[i]['COLOR'];
                        if (lastcolor == null) {
                            lastcolor = color;
                            count++;
                        } else if (lastcolor == color) {
                            if (data.data[i]['ISTOT'] == 'TOTALC') {
                                data.data[i]['ROTINV'] = data.data[i]['ROTINV'] / count;
                            }
                            count++;
                        } else {
                            count = 1;
                            lastcolor = color;
                        }
                        if (data.data[i]['ISTOT'] == 'TOTAL' || data.data[i]['ISTOT'] == 'TOTALC') {
                            options += "<tr class='total-row'>";
                        } else {
                            options += "<tr>";
                        }
                        options += "<td class='text-start'>" + data.data[i]['ESTILO'] + "</td>";
                        options += "<td class='text-start'>" + returnBlank(data.data[i]['COLOR']) + "</td>";
                        options += "<td class='text-start'>" + returnBlank(data.data[i]['TALLA']) + "</td>";
                        options += "<td class='text-end'>" + returnBlank(data.data[i]['UNITOT']) + "</td>";
                        options += "<td class='text-end '>" + returnBlank(data.data[i]['VTAMES']) + "</td>";
                        options += "<td class='text-end text-cyan'>" + returnBlank(data.data[i]['UNIVEN']) + "</td>";
                        options += "<td class='text-end  text-cyan'>" + returnBlank(data.data[i]['PROMEN']) + "</td>";
                        if (data.data[i]['EXIACT'] == 0 || data.data[i]['ISTOT'] == 'TOTALC' || data.data[i]['ISTOT'] == 'TOTAL') {
                            options += "<td class='text-end text-success'>" + returnBlank(data.data[i]['EXIACT']) + "</td>";
                        } else {
                            options += `<td class='text-end'>
                                <button onClick="cantidadesBySize(this,'${data.data[i]['ESTILO']}','${data.data[i]['COLOR']}','${data.data[i]['TALLA']}')" class="btn btn-light text-success p-0 m-0 px-1" style="font-size: 13px;"
                                 data-bs-toggle="tooltip" data-bs-placement="left"
                                  data-bs-title="Ver detalles de existencias">${returnBlank(data.data[i]['EXIACT'])}</button></td>`;
                        }
                        options += "<td class='text-end'>" + returnBlank(data.data[i]['ROTINV']) + "</td>";
                        options += "<td class='text-end text-warning'>" + returnBlank(data.data[i]['MESINV']) + "</td>";
                        options += "<td class='text-end'>" + returnBlank(data.data[i]['PORDES']) + "</td>";
                        options += "<td class='text-end'>" + formatFecha(data.data[i]['FECING']) + "</td>";
                        options += "<td class='text-end'>" + formatFecha(data.data[i]['FECCOM']) + "</td>";
                        options += "<td class='text-end'>" + formatFecha(data.data[i]['FECVEN']) + "</td>";
                        options += "<td class='text-end'>" + returnBlank(data.data[i]['DIAANT']) + "</td>";
                        options += "<td class='text-end'>" + returnBlank(data.data[i]['DIAANC']) + "</td>";
                        options += "<td class='text-end'>" + returnBlank(data.data[i]['DIAANV']) + "</td>";
                        switch (data.data[i]['TIPINV']) {
                            case "L":
                                options += "<td class='text-end text-success'>" + returnBlank(data.data[i]['TIPINV']) +
                                    "</td>";
                                break;
                            case "O":
                                options += "<td class='text-end text-danger'>" + returnBlank(data.data[i]['TIPINV']) +
                                    "</td>";
                                break;
                            case "ND":
                            case "D":
                                options += "<td class='text-end text-warning'>" + returnBlank(data.data[i]['TIPINV']) +
                                    "</td>";
                                break;
                            default:
                                options += "<td class='text-end'>" + returnBlank(data.data[i]['TIPINV']) + "</td>";
                                break;
                        }
                        options += "<td class='text-start'>" + returnBlank(data.data[i]['MARCA']) + "</td>";
                        options += "<td class='text-start'>" + returnBlank(data.data[i]['GENERO']) + "</td>";
                        options += "<td class=' d-none text-start'>" + returnBlank(data.data[i]['ISTOT']) + "</td>";
                        options += "</tr>";
                    }
                    if ($.fn.DataTable.isDataTable('#myTableDetalles')) {
                        $('#myTableDetalles').DataTable().destroy();
                    }
                    $('#myTableDetallesBody').empty();
                    tableDetalles.append(options);
                    $("#myTableDetalles").DataTable({
                        language: {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                        },
                        "ordering": false,
                        "responsive": true,
                        "pageLength": 100,
                        fixedColumns: {
                            left: 1,
                        },
                        dom: 'Bfrtip',
                        buttons: [{
                            extend: 'excelHtml5',
                            text: '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                            className: "btn btn-success text-light mt-2 fs-6 ",
                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20],
                            },
                            title: 'Analisis-MovimientoEstilos-' + estilo + '',
                            customize: function (xlsx) {
                                var sheet = xlsx.xl.worksheets['sheet1.xml'];
                                var sSh = xlsx.xl['styles.xml'];
                                var lastXfIndex = $('cellXfs xf', sSh).length - 1;
                                var lastFontIndex = $('fonts font', sSh).length - 1;
                                var i;
                                var y;
                                var f1 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="FF0000" />' + // color rojo en la fuente
                                    '</font>';
                                var f2 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="007800" />' + // color verde en la fuente
                                    '</font>';
                                var f3 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="00BBCD" />' + // color cyan de la fuente
                                    '</font>';
                                var f4 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="7E5006" />' + // color cyan de la fuente
                                    '</font>';
                                var f5 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="2A81F1" />' + // color azul oscuro de la fuente
                                    '</font>';
                                var f6 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="0F8900" />' + // color verde oscuro de la fuente
                                    '</font>';
                                var f7 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="C1C100" />' + // color amarillo de la fuente
                                    '</font>';
                                var f8 = '<font>' +
                                    '<sz val="11" />' +
                                    '<name val="Calibri" />' +
                                    '<color rgb="FFB202" />' + // color naranja de la fuente
                                    '</font>';
                                var n1 = '<numFmt formatCode="##0%"   numFmtId="300"/>';
                                var n2 = '<numFmt formatCode="#,##0.00"   numFmtId="200" />';
                                var s1 =
                                    '<xf numFmtId="300" fontId="0" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyNumberFormat="1"/>';
                                var s2 =
                                    '<xf numFmtId="0" fontId="2" fillId="2" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="center"/></xf>';
                                var s3 =
                                    '<xf numFmtId="4" fontId="2" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyNumberFormat="1"/>'
                                var s4 =
                                    '<xf numFmtId="0" fontId="2" fillId="2" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="center" wrapText="1"/></xf>'
                                var s5 = '<xf  numFmtId="200" fontId="' + (lastFontIndex + 1) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s6 = '<xf  numFmtId="200" fontId="' + (lastFontIndex + 2) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s7 = '<xf  numFmtId="300" fontId="' + (lastFontIndex + 1) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s8 = '<xf  numFmtId="300" fontId="' + (lastFontIndex + 2) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s9 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 3) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s10 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 4) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s11 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 5) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s12 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 6) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s13 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 7) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                var s14 = '<xf numFmtId="0" fontId="' + (lastFontIndex + 8) +
                                    '" fillId="0" borderId="0" applyFont="1" applyFill="1" applyBorder="1" xfId="0" applyAlignment="1">' +
                                    '<alignment horizontal="right"/></xf>';
                                sSh.childNodes[0].childNodes[0].innerHTML += n1 + n2;
                                sSh.childNodes[0].childNodes[1].innerHTML += f1 + f2 + f3 + f4 + f5 +
                                    f6 + f7 + f8;
                                sSh.childNodes[0].childNodes[5].innerHTML += s1 + s2 + s3 + s4 + s5 +
                                    s6 + s7 + s8 + s9 + s10 + s11 + s12 + s13 + s14;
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
                                $('c[r=A1] t', sheet).text('REPORTE DE ANALISIS DE MOVIMIENTO DE ESTILOS (UNIDADES) ' +
                                    estilo.toString().toUpperCase());
                                $('row:eq(0) c', sheet).attr('s', greyBoldCentered);
                                $('row:eq(1) c', sheet).attr('s', 7);
                                $('row', sheet).each(function () {
                                    var row = $(this);
                                    if (row.index() < 2) {
                                        return;
                                    }
                                    $('c[r^="F"], c[r^="G"]', row).attr('s', textCyan);
                                    $('c[r^="H"]', row).attr('s', textgreen1);
                                    $('c[r^="J"]', row).attr('s', textYellow);
                                    var cellE = $('c[r^="R"]', row);
                                    switch (cellE.text()) {
                                        case "L":
                                            $('c[r^="R"]', row).attr('s', textgreen1);
                                            break;
                                        case "O":
                                            $('c[r^="R"]', row).attr('s', textred1);
                                            break;
                                        case "ND":
                                        case "D":
                                            $('c[r^="R"]', row).attr('s', textYellow);
                                            break;
                                        default:
                                            $('c[r^="R"]', row).attr('s', 52);
                                            break;
                                    }
                                });
                                $('c[r=U3] t', sheet).text(' ');
                                $('row c[r*="U"]', sheet).each(function () {
                                    if ($('is t', this).text() === 'TOTALC' || $('is t', this)
                                        .text() === 'TOTAL') {
                                        var rowIndex = $(this).parent().index();
                                        $('row:eq(' + rowIndex + ') c', sheet).attr('s', '7');
                                        $('is t', this).text(' ');
                                    }
                                });
                                var tagName = sSh.getElementsByTagName('sz');
                                for (i = 0; i < tagName.length; i++) {
                                    tagName[i].setAttribute("val", "13")
                                }
                            }
                        }],
                    });
                    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                    const tooltipList = [...tooltipTriggerList].map((tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl));
                    $('#detallesModal').modal('show');
                }
            })
    }
    function returnBlank(value) {
        if (value == " " || value == null) {
            return "&nbsp;";
        } else {
            return value.toLocaleString('es-419', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
    }
    function formatFecha(fechaOriginal) {
        if (fechaOriginal == " " || fechaOriginal == 0) {
            return "&nbsp;";
        } else {
            const year = fechaOriginal.slice(0, 4);
            const month = fechaOriginal.slice(4, 6);
            const day = fechaOriginal.slice(6, 8);
            const fechaConvertida = `${day} /${month}/${year} `;
            return fechaConvertida;
        }
    }
    function cantidadesByStyle(button, estilo) {
        const agrupacion = $("#cbbAgrupacion").val();
        const filter = $("#cbbFilter1");


        $("#spnEstilo").text('');
        if ($.fn.DataTable.isDataTable('#tableCantidades')) {
            $('#tableCantidades').DataTable().destroy();
        }
        $("#tableCantidadesBody").empty();
        fetch('/API.LovablePHP/ZLO0012P/GetExist', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ agrup: agrupacion, estilo: estilo, filtro: filter.val() })
        })
            .then(response => response.json())
            .then(data => {
                if (data.code == 200) {
                    let options = "";
                    let total = 0;
                    for (let i = 0; i < data.data.length; i++) {
                        options += `
                    <tr>
                        <td class="text-start">${data.data[i]['NOMCIA']}</td>
                        <td class="text-end">${parseInt(data.data[i]['CANTID']).toLocaleString('es-419')}</td>
                    </tr>`;
                        total += parseInt(data.data[i]['CANTID']);
                    }
                    $("#tableCantidadesBody").empty();
                    $("#tableCantidadesBody").html(options);
                    $("#spnEstilo").text(estilo);
                    $("#tableCantidadesBody").append(`
                <tr class="bg-secondary text-white">
                    <td class="text-start fw-bold">Total</td>
                    <td class="text-end fw-bold">${total.toLocaleString('es-419')}</td>
                </tr>
            `);
                    $('#tableCantidades').DataTable({
                        dom: 'Bfrtip',
                        buttons: [
                            {
                                extend: 'excelHtml5',
                                text: '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                                className: "btn btn-success text-light fs-6 mb-2",
                                title: 'DetallesExistencia-' + estilo + '',
                                exportOptions: {
                                    columns: ':visible'
                                }
                            }
                        ],
                        responsive: true,
                        paging: false,
                        searching: false,
                        info: false,
                        ordering: false,
                    });

                } else {
                    $("#tableCantidadesBody").html(`
                <tr><td colspan="2" class="text-center">No se encontraron datos</td></tr>
            `);
                }
            })
            .then(() => {
                $('#cantidadesModal').modal('show');
            })
            .catch(error => {
                console.error('Error:', error);
            });
        $('#cbbFilter1').off('change');
        $('#cbbFilter1').on('change', function () {
            if ($.fn.DataTable.isDataTable('#tableCantidades')) {
                $('#tableCantidades').DataTable().clear().destroy();
            }

            fetch('/API.LovablePHP/ZLO0012P/GetExist', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ agrup: agrupacion, estilo: estilo, filtro: filter.val() })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.code == 200) {
                        let options = "";
                        let total = 0;
                        for (let i = 0; i < data.data.length; i++) {
                            options += `
                    <tr>
                        <td class="text-start">${data.data[i]['NOMCIA']}</td>
                        <td class="text-end">${parseInt(data.data[i]['CANTID']).toLocaleString('es-419')}</td>
                    </tr>`;
                            total += parseInt(data.data[i]['CANTID']);
                        }
                        $("#tableCantidadesBody").empty();
                        $("#tableCantidadesBody").html(options);
                        $("#spnEstilo").text(estilo);
                        $("#tableCantidadesBody").append(`
                <tr class="bg-secondary text-white">
                    <td class="text-start fw-bold">Total</td>
                    <td class="text-end fw-bold">${total.toLocaleString('es-419')}</td>
                </tr>
            `);
                        $('#tableCantidades').DataTable({
                            dom: 'Bfrtip',
                            buttons: [
                                {
                                    extend: 'excelHtml5',
                                    text: '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                                    className: "btn btn-success text-light fs-6 mb-2",
                                    title: 'DetallesExistencia-' + estilo + '',
                                    exportOptions: {
                                        columns: ':visible'
                                    }
                                }
                            ],
                            responsive: true,
                            paging: false,
                            searching: false,
                            info: false,
                            ordering: false,
                        });

                    } else {
                        $("#tableCantidadesBody").html(`
                <tr><td colspan="2" class="text-center">No se encontraron datos</td></tr>
            `);
                    }
                })
                .then(() => {
                    $('#cantidadesModal').modal('show');
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        })
    }
    function cantidadesBySize(button, estilo, color, talla) {
        const agrupacion = $("#cbbAgrupacion").val();
        const filter = $("#cbbFilter1");

        $("#spnEstilo").text('');
        if ($.fn.DataTable.isDataTable('#tableCantidades')) {
            $('#tableCantidades').DataTable().destroy();
        }
        $("#tableCantidadesBody").empty();
        fetch('/API.LovablePHP/ZLO0012P/GetExistSize', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                "agrup": agrupacion,
                "estilo": estilo,
                "color": color,
                "talla": talla,
                "filtro": filter.val()
            })
        })
            .then(response => response.json())
            .then(data => {
                if (data.code == 200) {
                    let options = "";
                    let total = 0;
                    for (let i = 0; i < data.data.length; i++) {
                        options += `
                    <tr>
                        <td class="text-start">${data.data[i]['NOMCIA']}</td>
                        <td class="text-end">${parseInt(data.data[i]['CANTID']).toLocaleString('es-419')}</td>
                    </tr>`;
                        total += parseInt(data.data[i]['CANTID']);
                    }

                    $("#tableCantidadesBody").html(options);
                    $("#spnEstilo").text(`${estilo} / ${color} / ${talla}`);
                    $("#tableCantidadesBody").append(`
                <tr class="bg-secondary text-white">
                    <td class="text-start fw-bold">Total</td>
                    <td class="text-end fw-bold">${total.toLocaleString('es-419')}</td>
                </tr>
            `);
                    $('#tableCantidades').DataTable({
                        dom: 'Bfrtip',
                        buttons: [
                            {
                                extend: 'excelHtml5',
                                text: '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                                className: "btn btn-success text-light fs-6 mb-2",
                                title: 'DetallesExistencia-' + estilo + '-' + color + '-' + talla + '',
                                exportOptions: {
                                    columns: ':visible'
                                }
                            }
                        ],
                        responsive: true,
                        paging: false,
                        searching: false,
                        info: false,
                        ordering: false,
                    });

                } else {
                    $("#tableCantidadesBody").html(`
                <tr><td colspan="2" class="text-center">No se encontraron datos</td></tr>
            `);
                }
            })
            .then(() => {
                $('#cantidadesModal').modal('show');
            })
            .catch(error => {
                console.error('Error:', error);
            });
        $('#cbbFilter1').off('change');
        $('#cbbFilter1').on('change', function () {
            if ($.fn.DataTable.isDataTable('#tableCantidades')) {
                $('#tableCantidades').DataTable().destroy();
            }
            $("#tableCantidadesBody").empty();
            fetch('/API.LovablePHP/ZLO0012P/GetExistSize', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    "agrup": agrupacion,
                    "estilo": estilo,
                    "color": color,
                    "talla": talla,
                    "filtro": filter.val()
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.code == 200) {
                        let options = "";
                        let total = 0;
                        for (let i = 0; i < data.data.length; i++) {
                            options += `
                    <tr>
                        <td class="text-start">${data.data[i]['NOMCIA']}</td>
                        <td class="text-end">${parseInt(data.data[i]['CANTID']).toLocaleString('es-419')}</td>
                    </tr>`;
                            total += parseInt(data.data[i]['CANTID']);
                        }

                        $("#tableCantidadesBody").html(options);
                        $("#spnEstilo").text(`${estilo} / ${color} / ${talla}`);
                        $("#tableCantidadesBody").append(`
                <tr class="bg-secondary text-white">
                    <td class="text-start fw-bold">Total</td>
                    <td class="text-end fw-bold">${total.toLocaleString('es-419')}</td>
                </tr>
            `);
                        $('#tableCantidades').DataTable({
                            dom: 'Bfrtip',
                            buttons: [
                                {
                                    extend: 'excelHtml5',
                                    text: '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                                    className: "btn btn-success text-light fs-6 mb-2",
                                    title: 'DetallesExistencia-' + estilo + '-' + color + '-' + talla + '',
                                    exportOptions: {
                                        columns: ':visible'
                                    }
                                }
                            ],
                            responsive: true,
                            paging: false,
                            searching: false,
                            info: false,
                            ordering: false,
                        });

                    } else {
                        $("#tableCantidadesBody").html(`
                <tr><td colspan="2" class="text-center">No se encontraron datos</td></tr>
            `);
                    }
                })
                .then(() => {
                    $('#cantidadesModal').modal('show');
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        })
    }

</script>