<script>
    $(document).ready(function () {
        var fac = '<?php echo $_GET['fac']; ?>';
        var id = '<?php echo $_GET['id']; ?>';
        var enca2bool = false;
        //CORRELATIVO
        fetch(`/API.LovablePHP/ZLO0001P/ListCorre/?fac=${fac}&compFiltro=${id}`)
            .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
            .then((data) => {
                if (data.code == 200) {
                    for (let i = 0; i < data.data.length; i++) {
                        $("#lblCorre").text("Docto. Fiscal " + data.data[i]['CORRELATIVO']);
                    }
                }
            })
        //ENCABEZADO
        $("#enca2, #enca22").addClass("d-none");
        fetch(`/API.LovablePHP/ZLO0001P/ListEnca/?fac=${fac}&compFiltro=${id}`)
            .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
            .then((data) => {
                if (data.code == 200) {
                    for (let i = 0; i < data.data.length; i++) {
                        $("#lblFactura").text(data.data[i]['FACNU3']);
                        $("#lblCliente").text(data.data[i]['FACCI2'] + '' + data.data[i]['FACCO5'] + ' ' +
                            data.data[i]['DESCLI']);
                        $("#lblTipo").text(data.data[i]['FACTI2']);
                        $("#lblVendedor").text("Vendedor: " + data.data[i]['FACNU4'] + ' ' + data.data[i][
                            'MAENO3'
                        ]);
                        if (data.data[i]['FACFE1'].length == 7) {
                            $("#lblFecha").text("Fecha: " + "0" + data.data[i]['FACFE1']);
                        } else {
                            $("#lblFecha").text("Fecha: " + data.data[i]['FACFE1']);
                        }
                        if (data.data[i]['FACDI1'] != 0) {
                            $("#lblPlazo").text(data.data[i]['FACDI1']);
                        }

                        $("#lblMoneda").text(data.data[i]['FACTI3']);
                        $("#lblImpuesto").text(data.data[i]['FACGR2']);

                        $("#lblBultos").text(data.data[i]['FACBU2']);

                        if (enca2bool) {
                            $("#lblConsecu").text(data.data[i]['RCONCE']);
                            $("#lblClave").text(data.data[i]['RCLANU']);
                            $("#lblTDesc").text(data.data[i]['TOTCDE']);
                        } else {
                            if (data.data[i]['FACP01'] != 0) {
                                $("#lblPedidos").text(data.data[i]['FACP01']);
                            }
                            $("#lblPreventas").text(data.data[i]['PEDPRE']);
                        }
                        var fecha = "";
                        if (data.data[i]['FACF03'].length == 7) {
                            fecha = "0" + data.data[i]['FACF03'];
                        } else {
                            fecha = data.data[i]['FACF03'];
                        }
                        var dia = fecha.substr(0, 2);
                        var mes = fecha.substr(2, 2);
                        var ano = fecha.substr(4, 4);
                        $("#lblFechaVen").text(dia + '/' + mes + '/' + ano);
                        $("#lblLugarDes").text(data.data[i]['FACLU2']);
                        $("#lblTransp").text(data.data[i]['FACTR2']);
                        $("#lblFechaEmbar").text(data.data[i]['FACF02']);
                        $("#lblTBruto").text(data.data[i]['FACSU2']);
                        $("#lblDesc").text(data.data[i]['FACTO2']);
                        $("#lblImp").text(data.data[i]['FACIM1']);
                        $("#lblTNeto").text(data.data[i]['FACTO3']);
                    }
                } else {
                    $("#enca2 , #enca22").removeClass("d-none");
                    $("#enca1").addClass("d-none");
                    var enca2bool = true;
                    fetch(`/API.LovablePHP/ZLO0001P/ListEnca2/?fac=${fac}&compFiltro=${id}`)
                        .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
                        .then((data) => {
                            if (data.code == 200) {
                                for (let i = 0; i < data.data.length; i++) {
                                    $("#lblFactura").text(data.data[i]['FACNU3']);
                                    $("#lblCliente").text(data.data[i]['FACCI2'] + '' + data.data[i]['FACCO5'] + ' ' +
                                        data.data[i]['DESCLI']);
                                    $("#lblTipo").text(data.data[i]['FACTI2']);
                                    $("#lblVendedor").text("Vendedor: " + data.data[i]['FACNU4'] + ' ' + data.data[i][
                                        'MAENO3'
                                    ]);
                                    if (data.data[i]['FACFE1'].length == 7) {
                                        $("#lblFecha").text("Fecha: " + "0" + data.data[i]['FACFE1']);
                                    } else {
                                        $("#lblFecha").text("Fecha: " + data.data[i]['FACFE1']);
                                    }
                                    if (data.data[i]['FACDI1'] != 0) {
                                        $("#lblPlazo").text(data.data[i]['FACDI1']);
                                    }

                                    $("#lblMoneda").text(data.data[i]['FACTI3']);
                                    $("#lblImpuesto").text(data.data[i]['FACGR2']);

                                    $("#lblBultos").text(data.data[i]['FACBU2']);

                                    if (enca2bool) {
                                        $("#lblConsecu").text(data.data[i]['RCONCE']);
                                        $("#lblClave").text(data.data[i]['RCLANU']);
                                        $("#lblTDesc").text(data.data[i]['TOTCDE']);
                                    } else {
                                        if (data.data[i]['FACP01'] != 0) {
                                            $("#lblPedidos").text(data.data[i]['FACP01']);
                                        }
                                        $("#lblPreventas").text(data.data[i]['PEDPRE']);
                                    }
                                    var fecha = "";
                                    if (data.data[i]['FACF03'].length == 7) {
                                        fecha = "0" + data.data[i]['FACF03'];
                                    } else {
                                        fecha = data.data[i]['FACF03'];
                                    }
                                    var dia = fecha.substr(0, 2);
                                    var mes = fecha.substr(2, 2);
                                    var ano = fecha.substr(4, 4);
                                    $("#lblFechaVen").text(dia + '/' + mes + '/' + ano);
                                    $("#lblLugarDes").text(data.data[i]['FACLU2']);
                                    $("#lblTransp").text(data.data[i]['FACTR2']);
                                    $("#lblFechaEmbar").text(data.data[i]['FACF02']);
                                    $("#lblTBruto").text(data.data[i]['FACSU2']);
                                    $("#lblDesc").text(data.data[i]['FACTO2']);
                                    $("#lblImp").text(data.data[i]['FACIM1']);
                                    $("#lblTNeto").text(data.data[i]['FACTO3']);
                                }
                            }
                        })
                }
            })
            .then(() => {
                //DETALLES
                fetch(`/API.LovablePHP/ZLO0001P/ListDeta/?fac=${fac}&compFiltro=${id}`)
                    .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
                    .then((data) => {
                        if (data.code == 200) {
                            var unidades = 0;
                            var tBruto = 0;
                            for (let i = 0; i < data.data.length; i++) {
                                $("#myTableBody").append(`<tr id="tr${i}">`);
                                $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACNU5'] + "</b></td>");
                                $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACMA1'] + "</b></td>");
                                $('#tr' + i + '').append("<td class='text-start'><b>" + data.data[i]['FACCO7'] +
                                    "</b></td>");
                                $('#tr' + i + '').append("<td class='text-center'><b>" + data.data[i]['FACCO8'] +
                                    "</b></td>");
                                $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACTA1'] + "</b></td>");
                                $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACCA1'] + "</b></td>");
                                $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACCA2'] + "</b></td>");
                                $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACNI1'] + "</b></td>");
                                $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACDE1'] + "</b></td>");
                                $('#tr' + i + '').append("<td class='text-end'><b>" + parseFloat(data.data[i]['FACPR5'])
                                    .toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>");
                                $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACV01'] + "</b></td>");
                                $("#myTableBody").append('</tr>');
                                unidades = unidades + parseFloat(data.data[i]['FACCA2']);
                                tBruto = tBruto + parseFloat(data.data[i]['FACV01']);
                            }
                            var docenas = Math.floor(unidades);
                            var decimales = unidades.toLocaleString('es-419', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }).toString().substr((unidades.toString().indexOf(".")) + 1, 2) / 12;
                            docenas2 = Math.floor(decimales);
                            decimales = ((decimales * 12) - (docenas2 * 12)) / 100;
                            docenas = docenas + docenas2;
                            if (decimales == 0) {
                                unidades = docenas + ".00";
                            } else {
                                unidades = docenas + decimales;
                            }

                            $("#myTableBody").append(`<tr>
                                <td class='text-end'>99999</td>
                                <td class='text-end'></td>
                                <td class='text-start'></td>
                                <td class='text-center'></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                </tr>
                            `);
                            $("#myTableBody").append(`<tr>
                                      <td class='text-end'>99999</td>
                                      <td class='text-end'></td>
                                      <td class='text-start'></td>
                                      <td class='text-center'></td>
                                      <td class='text-end'><b>Total</b></td>
                                      <td class='text-end'><b></b></td>
                                      <td class='text-end table-active'><b>` + unidades + `</b></td>
                                      <td class='text-end'><b></b></td>
                                      <td class='text-end'><b></b></td>
                                      <td class='text-end'><b></b></td>
                                      <td class='text-end table-active'><b>` + tBruto.toLocaleString('es-419', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) + `</b></td>
                                      </tr>
                            `);
                        } else {
                            fetch(`/API.LovablePHP/ZLO0001P/ListDeta2/?fac=${fac}&compFiltro=${id}`)
                                .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
                                .then((data) => {
                                    if (data.code == 200) {
                                        var unidades = 0;
                                        var tBruto = 0;
                                        for (let i = 0; i < data.data.length; i++) {
                                            $("#myTableBody").append(`<tr id="tr${i}">`);
                                            $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACNU5'] + "</b></td>");
                                            $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACMA1'] + "</b></td>");
                                            $('#tr' + i + '').append("<td class='text-start'><b>" + data.data[i]['FACCO7'] +
                                                "</b></td>");
                                            $('#tr' + i + '').append("<td class='text-center'><b>" + data.data[i]['FACCO8'] +
                                                "</b></td>");
                                            $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACTA1'] + "</b></td>");
                                            $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACCA1'] + "</b></td>");
                                            $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACCA2'] + "</b></td>");
                                            $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACNI1'] + "</b></td>");
                                            $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACDE1'] + "</b></td>");
                                            $('#tr' + i + '').append("<td class='text-end'><b>" + parseFloat(data.data[i]['FACPR5'])
                                                .toLocaleString('es-419', {
                                                    minimumFractionDigits: 2,
                                                    maximumFractionDigits: 2
                                                }) + "</b></td>");
                                            $('#tr' + i + '').append("<td class='text-end'><b>" + data.data[i]['FACV01'] + "</b></td>");
                                            $("#myTableBody").append('</tr>');
                                            unidades = unidades + parseFloat(data.data[i]['FACCA2']);
                                            tBruto = tBruto + parseFloat(data.data[i]['FACV01']);
                                        }
                                        var docenas = Math.floor(unidades);
                                        var decimales = unidades.toLocaleString('es-419', {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        }).toString().substr((unidades.toString().indexOf(".")) + 1, 2) / 12;
                                        docenas2 = Math.floor(decimales);
                                        decimales = ((decimales * 12) - (docenas2 * 12)) / 100;
                                        docenas = docenas + docenas2;
                                        if (decimales == 0) {
                                            unidades = docenas + ".00";
                                        } else {
                                            unidades = docenas + decimales;
                                        }

                                        $("#myTableBody").append(`<tr>
                                <td class='text-end'>99999</td>
                                <td class='text-end'></td>
                                <td class='text-start'></td>
                                <td class='text-center'></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                <td class='text-end'><b></b></td>
                                </tr>
                            `);
                                        $("#myTableBody").append(`<tr>
                                      <td class='text-end'>99999</td>
                                      <td class='text-end'></td>
                                      <td class='text-start'></td>
                                      <td class='text-center'></td>
                                      <td class='text-end'><b>Total</b></td>
                                      <td class='text-end'><b></b></td>
                                      <td class='text-end table-active'><b>` + unidades + `</b></td>
                                      <td class='text-end'><b></b></td>
                                      <td class='text-end'><b></b></td>
                                      <td class='text-end'><b></b></td>
                                      <td class='text-end table-active'><b>` + tBruto.toLocaleString('es-419', {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        }) + `</b></td>
                                      </tr>
                            `);
                                    }
                                })
                        }
                    }).then(() => {
                        var tableFac = $('#myTableFactura').DataTable({
                            "searching": false,
                            "paging": false,
                            "lengthChange": false,
                            "bInfo": false,
                            "ordering": false,
                            "pageLength": 100,
                            "language": {
                                url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                            },
                            "columnDefs": [{
                                target: 0,
                                visible: false,
                                searchable: false,
                            },],
                        });
                    })

            })
            .finally(() => {
                const spinner = document.querySelector(".spinner-wrapper");
                spinner.style.display = "none";
            })

    });
</script>