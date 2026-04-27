<script>
    var agrupSelect = "";
    var filtroP = "";
    $(document).ready(function () {
        var usuario = '<?php echo $_SESSION['CODUSU']; ?>';
        fetch(`/API.LovablePHP/ZLO0012P/ListAgrupacion/?user=${usuario}`)
            .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
            .then((data) => {
                if (data.code == 200) {
                    var options = "";
                    for (let i = 0; i < data.data.length; i++) {
                        options += "<option value='" + data.data[i]['CODIGO'] + "'>" +
                            data.data[i]['DESCRI'] + "</option>";
                    }
                    $("#cbbAgrupacion").append(options);
                }
            })
        agrupSelect = '<?php echo $agrup; ?>';
        $("#cbbAgrupacion").val(agrupSelect);

        $("#cbbAgrupacion").on("change", function () {
            $("#formFiltros").submit();
        });
        var productosCk1 = <?php echo $ckProductos1; ?>;
        $('#productosCk1').prop('checked', <?php echo $ckProductos1 ?>);

        $("#productosCk1").change(function () {
            $("#formFiltros").submit();
        });
        var cond = "";
        if (productosCk1 == true) {
            cond = "1";
        } else {
            cond = "0";
        }
        filtroP = '<?php echo $filtro; ?>';
        $("#check4, #check3, #check2, #check1").on("change", function () {
            $("#formFiltros").submit();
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
                left: 5,
            },
            "pageLength": 20,
            "ajax": {
                "url": "/API.LovablePHP/ZLO0014P/List/?agrup=" + agrupSelect,
                "type": "POST",
                "complete": function (xhr) { },
                error: function (xhr, status, error) {
                    console.log(error);
                    requestError = true;
                }
            },
            "columns": [{
                "data": "MARCA"
            },
            {
                "data": "ESTILO",
                "searchable": false
            },
            {
                "data": "COLOR",
                "searchable": false
            },
            {
                "data": "TALLA",
                "searchable": false
            },
            {
                "data": "TIPINV",
                "searchable": false
            },
            {
                "data": "UNIVEN",
                "searchable": false,
                className: "text-primary",
                render: function (data) {
                    return data.toLocaleString('es-419', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }
            },
            {
                "data": "PROMEN",
                "searchable": false,
                className: "text-lila",
                render: function (data) {
                    return data.toLocaleString('es-419', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }
            },
            {
                "data": "NUMM12",
                "searchable": false,
                className: "text-primary",
            },
            {
                "data": "EXIACT",
                "searchable": false,
                className: "text-green",
                render: function (data) {
                    return data.toLocaleString('es-419', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }
            },
            {
                "data": "ROTINV",
                "searchable": false,
                className: "text-success",
            },
            {
                "data": "MESINV",
                "searchable": false,
                className: "text-brown",
                render: function (data) {
                    return data.toLocaleString('es-419', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }
            },
            {
                "data": "PORDES",
                "searchable": false,
                render: function (data) {
                    return data.toLocaleString('es-419', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }
            },
            {
                "data": "FECING",
                "searchable": false,
                render: function (data, type, row) {
                    if (data != "") {
                        const fechaOriginal = data;
                        const year = fechaOriginal.slice(0, 4);
                        const month = fechaOriginal.slice(4, 6);
                        const day = fechaOriginal.slice(6, 8);
                        const fechaConvertida = `${day}/${month}/${year}`;
                        return fechaConvertida;
                    } else {
                        return " ";
                    }
                }
            },
            {
                "data": "FECULT",
                "searchable": false,
                render: function (data, type, row) {
                    if (data != "") {
                        const fechaOriginal = data;
                        const year = fechaOriginal.slice(0, 4);
                        const month = fechaOriginal.slice(4, 6);
                        const day = fechaOriginal.slice(6, 8);
                        const fechaConvertida = `${day}/${month}/${year}`;
                        return fechaConvertida;
                    } else {
                        return " ";
                    }
                }
            },
            {
                "data": "FECCOM",
                "searchable": false,
                className: "text-success",
                render: function (data, type, row) {
                    if (data != "") {
                        const fechaOriginal = data;
                        const year = fechaOriginal.slice(0, 4);
                        const month = fechaOriginal.slice(4, 6);
                        const day = fechaOriginal.slice(6, 8);
                        const fechaConvertida = `${day}/${month}/${year}`;
                        return fechaConvertida;
                    } else {
                        return " ";
                    }
                }
            },
            {
                "data": "FECVEN",
                "searchable": false,
                render: function (data, type, row) {
                    if (data != "") {
                        const fechaOriginal = data;
                        const year = fechaOriginal.slice(0, 4);
                        const month = fechaOriginal.slice(4, 6);
                        const day = fechaOriginal.slice(6, 8);
                        const fechaConvertida = `${day}/${month}/${year}`;
                        return fechaConvertida;
                    } else {
                        return " ";
                    }

                }
            },
            {
                "data": "DIAANT",
                "searchable": false
            },
            {
                "data": "DIAANC",
                "searchable": false
            },
            {
                "data": "DESDES",
                "searchable": false,
                className: "text-darkblue",
            },
            {
                "data": "ARCD07",
                "searchable": false,
                className: "text-darkblue",
            },
            ],
            ordering: true,
            dom: 'Bfrtip',
            buttons: [{
                extend: 'excelHtml5',
                text: '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                className: "btn btn-success text-light fs-6 ",
                action: function (e, dt, button, config) {
                    document.getElementById('loaderTable').classList.remove('d-none');
                    setTimeout(() => {
                        $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e,
                            dt, button, config);
                        document.getElementById('loaderTable').classList.add(
                            'd-none');
                    }, 100);
                },
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18,
                        19
                    ]
                },
                title: 'Analis-MovimientoInventario',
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
                        '<color rgb="9F6CFF" />' + // color cyan de la fuente
                        '</font>';
                    var f4 = '<font>' +
                        '<sz val="11" />' +
                        '<name val="Calibri" />' +
                        '<color rgb="7E5006" />' + // color cyan de la fuente
                        '</font>';
                    var f5 = '<font>' +
                        '<sz val="11" />' +
                        '<name val="Calibri" />' +
                        '<color rgb="00377D" />' + // color azul oscuro de la fuente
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
                    $('c[r=A1] t', sheet).text(
                        'REPORTE DE ANALISIS DE MOVIMIENTO DE INVENTARIO ' + ($(
                            "#cbbAgrupacion option:selected").text()).toUpperCase());
                    $('row:eq(0) c', sheet).attr('s', greyBoldCentered);
                    $('row:eq(1) c', sheet).attr('s', 7);
                    $('row', sheet).each(function () {
                        var row = $(this);
                        if (row.index() < 2) {
                            return;
                        }
                        $('c[r^="F"], c[r^="H"], c[r^="S"], c[r^="T"]', row).attr(
                            's', textDarkblue);
                        $('c[r^="G"]', row).attr('s', textCyan);
                        $('c[r^="I"]', row).attr('s', textDarkGreen);
                        $('c[r^="J"]', row).attr('s', textgreen1);
                        $('c[r^="K"]', row).attr('s', textBrown);

                    });
                    var tagName = sSh.getElementsByTagName('sz');
                    for (i = 0; i < tagName.length; i++) {
                        tagName[i].setAttribute("val", "13")
                    }
                }
            }]

        });
    });
</script>