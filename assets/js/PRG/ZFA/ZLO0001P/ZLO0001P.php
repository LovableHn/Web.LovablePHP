<script>

    // Definir el usuario a partir de la sesión
    var usuario = '<?php echo $_SESSION["CODUSU"]; ?>';

    // Definir la fecha de filtro y el filtro de la compañía a partir de la sesión
    var fechafiltro = '<?php echo $fechafiltro; ?>';
    var compfiltro = '<?php echo $_SESSION['CompFiltro']; ?>';

    // Definir el caso a partir de la sesión
    var case1 = <?php echo $_SESSION['filtro']; ?>;

    // Función para actualizar los parámetros de la URL sin recargar la página
    function actualizarURL() {
        let activeTabId = $(".tablist__tab.is-active").attr("id") || "tab1";
        let tabNum = activeTabId.replace("tab", "");
        let queryParams = new URLSearchParams(window.location.search);
        queryParams.set("opc", tabNum);
        queryParams.set("fil", case1);
        
        let newRelativePathQuery = window.location.pathname + '?' + queryParams.toString();
        window.history.replaceState(null, '', newRelativePathQuery);
    }

    function getCompFiltroJS() {
        let val = $("#comppro").val();
        if (val && val != "0") {
            return "AND T1.CODCIA = " + val;
        } else {
            return "AND T1.CODCIA > 0";
        }
    }

    function actualizarCabeceras() {
        let label1 = "", label2 = "", label3 = "", label4 = "", label5 = "", label6 = "";
        let selectedYear = parseInt($("#fechapro").val().split('-')[0]) || new Date().getFullYear();
        
        switch (case1) {
            case 1:
                label1 = "Unidades día";
                label2 = "Unidades mes";
                label3 = "Unidades Anual";
                label4 = "Unidades Año Comparación";
                break;
            case 2:
                label1 = "Trans. día";
                label2 = "Trans. mes";
                label3 = "Trans. Anual";
                label4 = "Trans. Año Comparación";
                break;
            default:
                label1 = "Ventas día";
                label2 = "Ventas mes actual";
                label3 = "Venta Anual";
                label4 = "Venta Año Comparación";
                label5 = "Comparativo mes anterior";
                label6 = "Comparativo mes actual " + (selectedYear - 1);
                break;
        }
        
        $("#thdia1").text(label1);
        $("#thdia2").text(label2);
        
        if (case1 != 1 && case1 != 2) {
            $("#thdia3").text(label5);
            $("#thdia4").text(label6);
            $("#thdia3, #thdia5, #thdia6, #thdia4, #thdia7, #thdia8").removeClass("d-none");
        } else {
            $("#thdia3, #thdia5, #thdia6, #thdia4, #thdia7, #thdia8").addClass("d-none");
        }
        
        $("#thanual1").text(label3);
        $("#thanual2").text(label4);
        
        if (case1 != 2) {
            $("#thpro1").text("Promedio día");
            $("#thpro2").text("Promedio Mes");
            $("#thpro3").text("Año " + selectedYear);
            $("#thpro4").text("Año " + (selectedYear - 1));
            $("#thpro5").text("Variación");
            $("#thpro6").text("Crecimiento");
            $("#tab3").removeClass("d-none");
        } else {
            $("#tab3").addClass("d-none");
        }
    }

    window.actualizarPantalla = function() {
        actualizarURL();
        let fecha = $("#fechapro").val().replaceAll('-', '');
        let comp = getCompFiltroJS();
        
        // Actualizar cabeceras según el reporte y año
        actualizarCabeceras();
        
        // Si la pestaña histórica está activa, cargar los gráficos
        let activeTabId = $(".tablist__tab.is-active").attr("id") || "tab1";
        if (activeTabId === "tab4") {
            cargarHistorico();
        } else {
            // Reconstruir URLs para endpoints estándar
            let url1 = "", url2 = "", url3 = "";
            switch (case1) {
                case 1:
                    url1 = '/API.LovablePHP/ZLO0001P/ListUnidades1/?fechaFiltro=' + fecha +
                        '&compFiltro=' + comp + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
                    url2 = '/API.LovablePHP/ZLO0001P/ListUnidades2/?fechaFiltro=' + fecha +
                        '&compFiltro=' + comp + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
                    url3 = '/API.LovablePHP/ZLO0001P/ListUnidades3/?fechaFiltro=' + fecha +
                        '&compFiltro=' + comp + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
                    break;
                case 2:
                    url1 = '/API.LovablePHP/ZLO0001P/ListTransacciones1/?fechaFiltro=' + fecha +
                        '&compFiltro=' + comp + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
                    url2 = '/API.LovablePHP/ZLO0001P/ListTransacciones2/?fechaFiltro=' + fecha +
                        '&compFiltro=' + comp + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
                    break;
                default:
                    url1 = '/API.LovablePHP/ZLO0001P/ListValores1/?fechaFiltro=' + fecha +
                        '&compFiltro=' + comp + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
                    url2 = '/API.LovablePHP/ZLO0001P/ListValores2/?fechaFiltro=' + fecha +
                        '&compFiltro=' + comp + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
                    url3 = '/API.LovablePHP/ZLO0001P/ListValores3/?fechaFiltro=' + fecha +
                        '&compFiltro=' + comp + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
                    break;
            }
            
            cargarDatos(url1, url2, url3);
        }
    }

    // Inicializar las URLs
    var url1 = "",
        url2 = "",
        url3 = "";

    // Dependiendo del caso, definir las URLs para obtener las listas de unidades, transacciones o valores
    switch (case1) {
        case 1:
            // Caso 1: Unidades
            url1 = '/API.LovablePHP/ZLO0001P/ListUnidades1/?fechaFiltro=' + fechafiltro +
                '&compFiltro=' + compfiltro + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
            url2 = '/API.LovablePHP/ZLO0001P/ListUnidades2/?fechaFiltro=' + fechafiltro +
                '&compFiltro=' + compfiltro + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
            url3 = '/API.LovablePHP/ZLO0001P/ListUnidades3/?fechaFiltro=' + fechafiltro +
                '&compFiltro=' + compfiltro + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
            break;
        case 2:
            // Caso 2: Transacciones
            url1 = '/API.LovablePHP/ZLO0001P/ListTransacciones1/?fechaFiltro=' + fechafiltro +
                '&compFiltro=' + compfiltro + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
            url2 = '/API.LovablePHP/ZLO0001P/ListTransacciones2/?fechaFiltro=' + fechafiltro +
                '&compFiltro=' + compfiltro + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
            break;
        default:
            // Caso por defecto: Valores
            url1 = '/API.LovablePHP/ZLO0001P/ListValores1/?fechaFiltro=' + fechafiltro +
                '&compFiltro=' + compfiltro + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
            url2 = '/API.LovablePHP/ZLO0001P/ListValores2/?fechaFiltro=' + fechafiltro +
                '&compFiltro=' + compfiltro + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
            url3 = '/API.LovablePHP/ZLO0001P/ListValores3/?fechaFiltro=' + fechafiltro +
                '&compFiltro=' + compfiltro + '&usuario=' + usuario + '&case=' + case1 + '&vend=1';
            break;
    }

    // Función para obtener las columnas visibles
    function getVisibleColumns() {
        var visibleColumns = [2]; // Siempre incluir la columna "Punto de venta" (índice 2)
        var table = $("#myTable");

        // Verificar cada columna del thead
        table.find('thead th').each(function (index) {
            if (index < 2) return; // Saltar las primeras 2 columnas (ocultas)

            var $th = $(this);
            // Si no tiene la clase d-none, está visible
            if (!$th.hasClass('d-none')) {
                visibleColumns.push(index);
            }
        });

        return visibleColumns;
    }

    $(document).ready(function () {
        const hoy = new Date().toISOString().slice(0, 10); // formato 'YYYY-MM-DD'
        $("#fechapro").val(hoy);

        //LLENADO DE COMARC

        fetch(`/API.LovablePHP/ZLO0001P/ListComarc/?usuario=${usuario}`)
            .then((res) => (res.ok ? res.json() : Promise.reject(res.statusText)))
            .then((data) => {
                if (data.code === 200) {
                    for (let i = 0; i < data.data.length; i++) {
                        $("#comppro").append(' <option value=' + data.data[i]['COMCOD'] + ' selected>' +
                            data.data[i]['COMDES'] + '</option>');
                    }
                }
            })

        console.log(url1)
        console.log(url2)
        console.log(url3)

        window.cargarDatos = function(urlFetch1, urlFetch2, urlFetch3) {
            const spinner = document.querySelector(".spinner-wrapper");
            if (spinner) spinner.style.display = "flex";
            
            if ($.fn.DataTable.isDataTable("#myTable")) {
                $("#myTable").DataTable().destroy();
                $("#myTable caption").remove();
            }
            $("#myTableBody").empty();

            Promise.all([
                urlFetch1 ? fetch(urlFetch1).then(res => res.ok ? res.json() : Promise.reject(res.statusText)) : Promise.resolve({ code: 200, data: [] }),
                urlFetch2 ? fetch(urlFetch2).then(res => res.ok ? res.json() : Promise.reject(res.statusText)) : Promise.resolve({ code: 200, data: [] }),
                urlFetch3 ? fetch(urlFetch3).then(res => res.ok ? res.json() : Promise.reject(res.statusText)) : Promise.resolve({ code: 200, data: [] })
            ])
            .then(responses => {
                const [responseDiayMes, responseAnual, responsePromedios] = responses;
                if (responseDiayMes.code == 200 && responseAnual.code == 200) {
                    for (let i = 0; i < responseDiayMes.data.length; i++) {
                        let anual = responseAnual.data[i]

                        let aAnio1 = anual !== undefined ? responseAnual.data[i]['ANO1'] : 0;
                        let aAnio2 = anual !== undefined ? responseAnual.data[i]['ANO2'] : 0;
                        let aVario = anual !== undefined ? responseAnual.data[i]['VARIA'] : "0";

                        let mon = '';
                        var filtro
                        if (case1 == 3) {
                            mon = 'D.';
                        } else if (case1 == 4) {
                            mon = responseDiayMes.data[i]['MON'] + '.';
                        }
                        var creciAnual = (aAnio2 != 0) ? (((aAnio1 / aAnio2) - 1) * 100) : 0;


                        var creciPromedio = 0,
                            varPromedios = 0;
                        if (case1 != 2) {
                            (responsePromedios.data[i]['PROANO2'] != 0) ? creciPromedio = (((responsePromedios.data[i]['PROANO'] / responsePromedios.data[i]['PROANO2']) - 1) * 100) : creciPromedio = 0;
                            varPromedios = (responsePromedios.data[i]['PROANO'] - responsePromedios.data[i]['PROANO2']);
                        }
                        let activeDate = $("#fechapro").val().replaceAll('-', '');
                        if (responseDiayMes.data[i]['VENDEDOR'] == '1' || responseDiayMes.data[i]['VENDEDOR'] == '2') {
                            $("#myTableBody").append(
                                `<tr class="bg-secondary2" id="tr${i}" ondblclick="location.href=\'/<?php echo $_SESSION['DEV']; ?><?php echo $_SESSION['PROJECT_DIR']; ?>/PRG/ZFA/ZLO0001PA.php?id=${responseDiayMes.data[i]['ID']}&dat=${activeDate}\';">`
                            );
                        } else {
                            $("#myTableBody").append(
                                `<tr id="tr${i}" ondblclick="location.href=\'/<?php echo $_SESSION['DEV']; ?><?php echo $_SESSION['PROJECT_DIR']; ?>/PRG/ZFA/ZLO0001PA.php?id=${responseDiayMes.data[i]['ID']}&dat=${activeDate}\';">`
                            );
                        }

                        let vendias = "";
                        let venmes = "";
                        let venmes2 = "";
                        let venmes2varia = "";
                        let venmes2creci = "";
                        let venmes3 = "";
                        let venmes3varia = "";
                        let venmes3creci = "";
                        let tdAnual = "";
                        let tdCreciAnual = "";
                        if (parseFloat(responseDiayMes.data[i]['SUBDIA']) <= 0) {
                            vendias = "<td class='text-end responsive-font-example text-danger' id='tddia1'><b>" + mon +
                                responseDiayMes.data[i]['SUBDIA'].toLocaleString('es-419', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) + "</b></td>";
                        } else {
                            vendias = "<td class='text-end responsive-font-example text-darkblue' id='tddia1'><b>" + mon +
                                responseDiayMes.data[i]['SUBDIA'].toLocaleString('es-419', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) + "</b></td>";
                        }

                        if (parseFloat(responseDiayMes.data[i]['SUBMES']) <= 0) {
                            venmes = "<td class='text-end responsive-font-example text-danger' id='tddia2'><b>" + mon +
                                responseDiayMes.data[i]['SUBMES'].toLocaleString('es-419', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) + "</b></td>";
                        } else {
                            venmes = "<td class='text-end responsive-font-example text-pink' id='tddia2'><b>" + mon +
                                responseDiayMes.data[i]['SUBMES'].toLocaleString('es-419', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) + "</b></td>";
                        }

                        if (case1 != 1 && case1 != 2) {
                            if (parseFloat(responseDiayMes.data[i]['SUBMES2']) <= 0) {
                                venmes2 = "<td class='text-end responsive-font-example ' id='tddia1'><b>" + mon +
                                    responseDiayMes.data[i]['SUBMES2'].toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            } else {
                                venmes2 = "<td class='text-end responsive-font-example ' id='tddia1'><b>" + mon +
                                    responseDiayMes.data[i]['SUBMES2'].toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            }
                            if (parseFloat(responseDiayMes.data[i]['SUBMES2VARIA']) <= 0) {
                                venmes2varia = "<td class='text-end responsive-font-example text-danger' id='tddia5'><b>" +
                                    mon + responseDiayMes.data[i]['SUBMES2VARIA'].toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            } else {
                                venmes2varia = "<td class='text-end responsive-font-example text-success' id='tddia5'><b>" +
                                    mon + responseDiayMes.data[i]['SUBMES2VARIA'].toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            }
                            let vm2creci = 0
                            if (responseDiayMes.data[i]['SUBMES2'] != 0) {
                                vm2creci = (((responseDiayMes.data[i]['SUBMES'] / responseDiayMes.data[i]['SUBMES2']) - 1) * 100);
                            }
                            if (vm2creci < 0) {
                                venmes2creci = "<td class='text-end responsive-font-example text-danger' id='tddia6'><b>" +
                                    parseInt(vm2creci) + "%</b></td>";
                            } else if (vm2creci > 0) {
                                venmes2creci = "<td class='text-end responsive-font-example text-success' id='tddia6'><b>" +
                                    parseInt(vm2creci) + "%</b></td>";
                            } else {
                                venmes2creci = "<td class='text-end responsive-font-example' id='tddia6'><b>" +
                                    parseInt(vm2creci) + "%</b></td>";
                            }
                            if (parseFloat(responseDiayMes.data[i]['SUBMES3']) <= 0) {
                                venmes3 = "<td class='text-end responsive-font-example ' id='tddia2'><b>" + mon +
                                    responseDiayMes.data[i]['SUBMES3'].toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            } else {
                                venmes3 = "<td class='text-end responsive-font-example ' id='tddia2'><b>" + mon +
                                    responseDiayMes.data[i]['SUBMES3'].toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            }

                            if (parseFloat(responseDiayMes.data[i]['SUBMES3VARIA']) <= 0) {
                                venmes3varia = "<td class='text-end responsive-font-example text-danger' id='tddia7'><b>" +
                                    mon + responseDiayMes.data[i]['SUBMES3VARIA'].toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            } else {
                                venmes3varia = "<td class='text-end responsive-font-example text-success' id='tddia7'><b>" +
                                    mon + responseDiayMes.data[i]['SUBMES3VARIA'].toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            }

                            let vm3creci = 0
                            if (responseDiayMes.data[i]['SUBMES3'] != 0) {
                                vm3creci = (((responseDiayMes.data[i]['SUBMES'] / responseDiayMes.data[i]['SUBMES3']) - 1) * 100);
                            }

                            if (vm3creci < 0) {
                                venmes3creci = "<td class='text-end responsive-font-example text-danger' id='tddia8'><b>" +
                                    parseInt(vm3creci) + "%</b></td>";
                            } else if (vm3creci > 0) {
                                venmes3creci = "<td class='text-end responsive-font-example text-success' id='tddia8'><b>" +
                                    parseInt(vm3creci) + "%</b></td>";
                            } else {
                                venmes3creci = "<td class='text-end responsive-font-example' id='tddia8'><b>" +
                                    parseInt(vm3creci) + "%</b></td>";
                            }

                        }


                        if (parseFloat(aVario) <= 0) {
                            tdAnual = "<td class='text-end responsive-font-example d-none text-danger' id='tdanual3'><b>" +
                                mon + aVario.toLocaleString('es-419', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) + "</b></td>";
                        } else {
                            tdAnual = "<td class='text-end responsive-font-example d-none text-success' id='tdanual3'><b>" +
                                mon + aVario.toLocaleString('es-419', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) + "</b></td>";
                        }

                        if (parseFloat(creciAnual) <= 0) {
                            tdCreciAnual =
                                "<td class='text-end responsive-font-example d-none text-danger' id='tdanual4'><b>" +
                                parseInt(creciAnual) + "%</b></td>";
                        } else {
                            tdCreciAnual =
                                "<td class='text-end responsive-font-example d-none text-success' id='tdanual4'><b>" +
                                parseInt(creciAnual) + "%</b></td>";
                        }

                        $('#tr' + i + '').append("<td class='responsive-font-example d-none'><b>" + responseDiayMes.data[i][
                            'CODSEC'
                        ] + "</b></td>");
                        $('#tr' + i + '').append("<td class='responsive-font-example d-none'><b>" + responseDiayMes.data[i][
                            'ID'
                        ] + "</b></td>");
                        $('#tr' + i + '').append("<td class='text-start responsive-font-example'><b>" + responseDiayMes
                            .data[i]['COMDES'] + "</b></td>");
                        $('#tr' + i + '').append(vendias);
                        $('#tr' + i + '').append(venmes);
                        $('#tr' + i + '').append(venmes2);
                        $('#tr' + i + '').append(venmes2varia);
                        $('#tr' + i + '').append(venmes2creci);
                        $('#tr' + i + '').append(venmes3);
                        $('#tr' + i + '').append(venmes3varia);
                        $('#tr' + i + '').append(venmes3creci);
                        $('#tr' + i + '').append("<td class='text-end responsive-font-example d-none' id='tdanual1'><b>" +
                            mon + aAnio1.toLocaleString('es-419', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) + "</b></td>");
                        $('#tr' + i + '').append("<td class='text-end responsive-font-example d-none' id='tdanual2'><b>" +
                            mon + aAnio2.toLocaleString('es-419', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }) + "</b></td>");
                        $('#tr' + i + '').append(tdAnual);
                        $('#tr' + i + '').append(tdCreciAnual);
                        if (case1 != 2) {
                            let prodia = "";
                            let tdPromedios = "";
                            let tdCrecimiento = "";
                            if (parseFloat(responsePromedios.data[i]['PRODIA']) == 0) {
                                prodia =
                                    "<td class='text-end responsive-font-example d-none text-danger' id='tdpro1' ><b>" +
                                    mon + responsePromedios.data[i]['PRODIA'].toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            } else {
                                prodia = "<td class='text-end responsive-font-example d-none' id='tdpro1' ><b>" + mon +
                                    responsePromedios.data[i]['PRODIA'].toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            }
                            if (parseFloat(varPromedios) <= 0) {
                                tdPromedios =
                                    "<td class='text-end responsive-font-example d-none text-danger' id='tdpro5' ><b>" +
                                    mon + parseFloat(varPromedios).toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            } else {
                                tdPromedios =
                                    "<td class='text-end responsive-font-example d-none text-success' id='tdpro5' ><b>" +
                                    mon + parseFloat(varPromedios).toLocaleString('es-419', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + "</b></td>";
                            }
                            if (parseFloat(creciPromedio) < 0) {
                                tdCrecimiento =
                                    "<td class='text-end responsive-font-example d-none text-danger' id='tdpro6' ><b>" +
                                    parseInt(creciPromedio.toFixed()) + "%</b></td>";
                            } else if (parseFloat(creciPromedio) > 0) {
                                tdCrecimiento =
                                    "<td class='text-end responsive-font-example d-none text-success' id='tdpro6' ><b>" +
                                    parseInt(creciPromedio.toFixed()) + "%</b></td>";
                            } else {
                                tdCrecimiento = "<td class='text-end responsive-font-example d-none' id='tdpro6' ><b>" +
                                    parseInt(creciPromedio.toFixed()) + "%</b></td>";
                            }
                            $('#tr' + i + '').append(prodia);
                            $('#tr' + i + '').append(
                                "<td class='text-end responsive-font-example d-none' id='tdpro2' ><b>" + mon +
                                responsePromedios.data[i]['PROMES'].toLocaleString('es-419', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) + "</b></td>");
                            $('#tr' + i + '').append(
                                "<td class='text-end responsive-font-example d-none' id='tdpro3' ><b>" + mon +
                                responsePromedios.data[i]['PROANO'].toLocaleString('es-419', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) + "</b></td>");
                            $('#tr' + i + '').append(
                                "<td class='text-end responsive-font-example d-none' id='tdpro4' ><b>" + mon +
                                responsePromedios.data[i]['PROANO2'].toLocaleString('es-419', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                }) + "</b></td>");
                            $('#tr' + i + '').append(tdPromedios);
                            $('#tr' + i + '').append(tdCrecimiento);
                        }
                        $("#myTableBody").append('</tr>');
                    }
                }
            })
            .then(() => {
                //LLENADO DE TABLA
                var table = $("#myTable").DataTable({
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                    },
                    "ordering": false,
                    "responsive": true,
                    "pageLength": 100,
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        text: '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                        className: "btn btn-success text-light mt-2 fs-6 ",

                        exportOptions: {
                            columns: function (idx, data, node) {
                                // Usar función para determinar columnas visibles dinámicamente
                                return getVisibleColumns().indexOf(idx) !== -1;
                            }
                        },

                        title: 'ReporteVentas',
                        messageTop: ' ',
                        customizeData: function (data) {
                            data.body.forEach(function (row, index) {
                                for ($i = 1; $i <= 19; $i++) {
                                    if (row[$i] && (row[$i].startsWith('D.') || row[$i].startsWith('L.') || row[$i].startsWith('Q.') || row[$i].startsWith('C.') || row[$i].startsWith('P.'))) {
                                        row[$i] = row[$i].substring(2);
                                    }
                                }
                            });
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
                            sSh.childNodes[0].childNodes[0].innerHTML += n1 + n2;
                            sSh.childNodes[0].childNodes[1].innerHTML += f1 + f2;
                            sSh.childNodes[0].childNodes[5].innerHTML += s1 + s2 + s3 + s4 + s5 + s6 +
                                s7 + s8;

                            var fourDecPlaces = lastXfIndex + 1;
                            var greyBoldCentered = lastXfIndex + 2;
                            var twoDecPlacesBold = lastXfIndex + 3;
                            var greyBoldWrapText = lastXfIndex + 4;
                            var textred1 = lastXfIndex + 5;
                            var textgreen1 = lastXfIndex + 6;
                            var textred2 = lastXfIndex + 7;
                            var textgreen2 = lastXfIndex + 8;

                            <?php
                            $title = "";
                            switch ($_SESSION['filtro']) {
                                case 1:
                                    $title = "(UNIDADES)";
                                    break;
                                case 2:
                                    $title = "(TRANSACCIONES)";
                                    break;
                                case 3:
                                    $title = "(DOLARES)";
                                    break;
                                case 4:
                                    $title = "(MONEDA NACIONAL)";
                                    break;

                                default:
                                    # code...
                                    break;
                            }

                            ?>
                            $('c[r=A1] t', sheet).text('REPORTE DE VENTAS RESUMIDAS POR COMPAÑÍA <?php echo $title; ?> ');
                            $('row:eq(0) c', sheet).attr('s', greyBoldCentered);
                            $('row:eq(1) c', sheet).attr('s', 7);

                            for (let index = 3; index <= 100; index++) {

                                $('row:eq(' + index + ') c[r^="B"]', sheet).attr('s', 52);
                                $('row:eq(' + index + ') c[r^="C"]', sheet).attr('s', 52);
                                $('row:eq(' + index + ') c[r^="D"]', sheet).attr('s', 52);
                                $('row:eq(' + index + ') c[r^="E"]', sheet).attr('s', 52); //
                                $('row:eq(' + index + ') c[r^="F"]', sheet).attr('s', 52); //
                                $('row:eq(' + index + ') c[r^="G"]', sheet).attr('s', 52);
                                $('row:eq(' + index + ') c[r^="H"]', sheet).attr('s', 52); //
                                $('row:eq(' + index + ') c[r^="I"]', sheet).attr('s', 52); //
                                $('row:eq(' + index + ') c[r^="J"]', sheet).attr('s', 52);
                                $('row:eq(' + index + ') c[r^="K"]', sheet).attr('s', 52);
                                $('row:eq(' + index + ') c[r^="L"]', sheet).attr('s', 52); //
                                $('row:eq(' + index + ') c[r^="M"]', sheet).attr('s', 52); //
                                $('row:eq(' + index + ') c[r^="N"]', sheet).attr('s', 52);
                                $('row:eq(' + index + ') c[r^="O"]', sheet).attr('s', 52);
                                $('row:eq(' + index + ') c[r^="P"]', sheet).attr('s', 52);
                                $('row:eq(' + index + ') c[r^="Q"]', sheet).attr('s', 52);
                                $('row:eq(' + index + ') c[r^="R"]', sheet).attr('s', 52); //
                                $('row:eq(' + index + ') c[r^="S"]', sheet).attr('s', 52); //


                                if (case1 == 1 || case1 == 2) {
                                    if (parseFloat($('row:eq(' + index + ') c[r^="B"]', sheet).text()) == 0) {
                                        $('row:eq(' + index + ') c[r^="B"]', sheet).attr('s',
                                            textred1); //ROJO
                                    }
                                    if (parseFloat($('row:eq(' + index + ') c[r^="J"]', sheet).text()) == 0) {
                                        $('row:eq(' + index + ') c[r^="J"]', sheet).attr('s',
                                            textred1); //ROJO
                                    }
                                    if (parseFloat($('row:eq(' + index + ') c[r^="F"]', sheet).text()) < 0) {
                                        $('row:eq(' + index + ') c[r^="F"]', sheet).attr('s', textred1); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="F"]', sheet).attr('s', textgreen1); //VERDE
                                    }

                                    if (parseFloat($('row:eq(' + index + ') c[r^="G"]', sheet).text()) < 0) {
                                        $('row:eq(' + index + ') c[r^="G"]', sheet).attr('s', textred2); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="G"]', sheet).attr('s', textgreen2); //VERDE
                                    }

                                } else {
                                    if (parseFloat($('row:eq(' + index + ') c[r^="B"]', sheet).text()) == 0) {
                                        $('row:eq(' + index + ') c[r^="B"]', sheet).attr('s', textred1); //ROJO
                                    }
                                    if (parseFloat($('row:eq(' + index + ') c[r^="C"]', sheet).text()) == 0) {
                                        $('row:eq(' + index + ') c[r^="C"]', sheet).attr('s', textred1); //ROJO
                                    }

                                    if (parseFloat($('row:eq(' + index + ') c[r^="E"]', sheet).text()) <
                                        0) {
                                        $('row:eq(' + index + ') c[r^="E"]', sheet).attr('s',
                                            textred1); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="E"]', sheet).attr('s',
                                            textgreen1); //VERDE
                                    }
                                    if (parseFloat($('row:eq(' + index + ') c[r^="F"]', sheet).text()) <
                                        0) {
                                        $('row:eq(' + index + ') c[r^="F"]', sheet).attr('s',
                                            textred2); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="F"]', sheet).attr('s',
                                            textgreen2); //VERDE
                                    }
                                    if (parseFloat($('row:eq(' + index + ') c[r^="H"]', sheet).text()) <
                                        0) {
                                        $('row:eq(' + index + ') c[r^="H"]', sheet).attr('s',
                                            textred1); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="H"]', sheet).attr('s',
                                            textgreen1); //VERDE
                                    }
                                    if (parseFloat($('row:eq(' + index + ') c[r^="I"]', sheet).text()) <
                                        0) {
                                        $('row:eq(' + index + ') c[r^="I"]', sheet).attr('s',
                                            textred2); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="I"]', sheet).attr('s',
                                            textgreen2); //VERDE
                                    }

                                    if (parseFloat($('row:eq(' + index + ') c[r^="L"]', sheet).text()) <
                                        0) {
                                        $('row:eq(' + index + ') c[r^="L"]', sheet).attr('s',
                                            textred1); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="L"]', sheet).attr('s',
                                            textgreen1); //VERDE
                                    }
                                    if (parseFloat($('row:eq(' + index + ') c[r^="M"]', sheet).text()) <
                                        0) {
                                        $('row:eq(' + index + ') c[r^="M"]', sheet).attr('s',
                                            textred2); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="M"]', sheet).attr('s',
                                            textgreen2); //VERDE
                                    }

                                    if (parseFloat($('row:eq(' + index + ') c[r^="R"]', sheet).text()) <
                                        0) {
                                        $('row:eq(' + index + ') c[r^="R"]', sheet).attr('s',
                                            textred1); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="R"]', sheet).attr('s',
                                            textgreen1); //VERDE
                                    }
                                    if (parseFloat($('row:eq(' + index + ') c[r^="S"]', sheet).text()) <
                                        0) {
                                        $('row:eq(' + index + ') c[r^="S"]', sheet).attr('s',
                                            textred2); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="S"]', sheet).attr('s',
                                            textgreen2); //VERDE
                                    }
                                }
                            }
                            for (let index = 2; index <= 100; index++) {
                                $('row:eq(' + index + ') c[r^="A"]', sheet).attr('s', 7);
                            }
                            var tagName = sSh.getElementsByTagName('sz');
                            for (i = 0; i < tagName.length; i++) {
                                tagName[i].setAttribute("val", "13");
                            }

                        }
                    }],

                });
                $("#myTable").append(
                    '<caption style="caption-side: top" class="fw-bold text-black"><label class="ms-2 fw-bold">**Presione doble clic sobre la factura para ver detalles de la factura**</label></caption>'
                );
                let activeTabNum = parseInt($(".tablist__tab.is-active").attr("id")?.substring(3)) || 1;
                if (activeTabNum == 3) {
                    $("#btnradio2").addClass("d-none");
                    $("#btnnradio2").addClass("d-none");
                } else {
                    $("#btnradio2").removeClass("d-none");
                    $("#btnnradio2").removeClass("d-none");
                }
                if (case1 == 2) {
                    $("#tab3").addClass("d-none");
                } else {
                    $("#tab3").removeClass("d-none");
                }

                // Re-aplicar visibilidad de columnas según la pestaña activa
                let currentActiveTabId = $(".tablist__tab.is-active").attr("id") || "tab1";
                $("#" + currentActiveTabId).trigger("click");

                //BOTONES
                var tab;
                $(".tablist__tab").off('click').click(function () {
                    $(".tablist__tab").removeClass("is-active");
                    $(this).addClass("is-active");
                    var activeTab = $(".tablist__tab").filter(".is-active").attr("id");
                    tab = (activeTab.substring(3, 4));
                    actualizarURL();
                });

                var button = 'btnradio' + case1;
                $('#' + button + '').prop('checked', true);
                $('input[type="radio"]').off('click').click(function () {
                    case1 = parseInt(($(this).attr('id')).substring(8, 9));
                    actualizarPantalla();
                });

                var tabSeleccionado = <?php echo isset($_SESSION['opcion']) ? $_SESSION['opcion'] : "1"; ?>;
                if (tabSeleccionado != 1) {
                    var tabs = $('.tablist__tab'),
                        tabPanels = $('.tablist__panel');
                    var thisTab = $("#tab" + tabSeleccionado + ""),
                        thisTabPanelId = thisTab.attr('aria-controls'),
                        thisTabPanel = $('#' + thisTabPanelId);
                    tabs.attr('aria-selected', 'false').removeClass('is-active');
                    thisTab.attr('aria-selected', 'true').addClass('is-active');
                    tabPanels.attr('aria-hidden', 'true').addClass('is-hidden');
                    thisTabPanel.attr('aria-hidden', 'false').removeClass('is-hidden');

                    if (tabSeleccionado == 1) {
                        $("#thdia1, #thdia2,#thdia3, #thdia4").removeClass("d-none");
                        $("#tddia1, #tddia2,#tddia3,#tddia5,#tddia6, #tddia4,#tddia7,#tddia8").removeClass("d-none");
                        $("#thpro1, #thpro2, #thpro3, #thpro4, #thpro5, #thpro6").addClass("d-none");
                        $("#tdpro1, #tdpro2, #tdpro3, #tdpro4, #tdpro5, #tdpro6").addClass("d-none");
                        $("#thanual1, #thanual2, #thanual3, #thanual4").addClass("d-none");
                        $("#tdanual1, #tdanual2, #tdanual3, #tdanual4").addClass("d-none");
                    } else if (tabSeleccionado == 2) {
                        $("#thanual1, #thanual2, #thanual3, #thanual4").removeClass("d-none");
                        $("#tdanual1, #tdanual2, #tdanual3, #tdanual4").removeClass("d-none");
                        $("#thdia1, #thdia2,#thdia3, #thdia4, #thdia5, #thdia6, #thdia7, #thdia8").addClass("d-none");
                        $("#tddia1, #tddia2,#tddia3,#tddia5,#tddia6, #tddia4,#tddia7,#tddia8").addClass("d-none");
                        $("#thpro1, #thpro2, #thpro3, #thpro4, #thpro5, #thpro6").addClass("d-none");
                        $("#tdpro1, #tdpro2, #tdpro3, #tdpro4, #tdpro5, #tdpro6").addClass("d-none");
                    } else if (tabSeleccionado == 3) {
                        $("#thpro1, #thpro2, #thpro3, #thpro4, #thpro5, #thpro6").removeClass("d-none");
                        $("#tdpro1, #tdpro2, #tdpro3, #tdpro4, #tdpro5, #tdpro6").removeClass("d-none");
                        $("#thanual1, #thanual2, #thanual3, #thanual4").addClass("d-none");
                        $("#tdanual1, #tdanual2, #tdanual3, #tdanual4").addClass("d-none");
                        $("#thdia1, #thdia2,#thdia3, #thdia4, #thdia5, #thdia6, #thdia7, #thdia8").addClass("d-none");
                        $("#tddia1, #tddia2,#tddia3,#tddia5,#tddia6, #tddia4,#tddia7,#tddia8").addClass("d-none");
                    } else if (tabSeleccionado == 4) {
                        $("#panel1").addClass("d-none");
                        $("#panelHistorico").removeClass("d-none");
                        cargarHistorico();
                    }
                    // Las opciones de exportación se actualizan automáticamente porque usan una función

                }
                $('#productosCk').prop('checked', <?php echo $ckProductos ?>);
                var fechafiltro = "<?php echo $fechafiltro ?>";
                var compfiltro = "<?php echo $compfiltro ?>";
                $("#fechapro").val(formatoFecha(fechafiltro));
                $("#comppro").val(compfiltro);
            })
            .catch(error => {
                console.error('Hubo un error al procesar las solicitudes:', error);
            })
            .finally(() => {
                const spinner = document.querySelector(".spinner-wrapper");
                if (spinner) spinner.style.display = "none";
            });
        }

        // Cargar datos al iniciar la página
        cargarDatos(url1, url2, url3);
    });


    // Evitar recarga del formulario al presionar Enter o submit
    $("#formFiltros").submit(function(e) {
        e.preventDefault();
    });

    // Cuando los elementos de filtro cambian, actualizamos la pantalla de forma asíncrona
    $("#fechapro, #comppro, #productosCk").change(function () {
        actualizarPantalla();
    });

    // Función para formatear la fecha. Toma una fecha en formato YYYYMMDD y la convierte a YYYY-MM-DD.
    function formatoFecha(fecha) {
        let year = fecha.substring(0, 4);
        let month = fecha.substring(4, 6);
        let day = fecha.substring(6, 8);
        return year + "-" + month + "-" + day;
    }

    // Manejo de clicks en pestañas
    $("#tab1").click(function () {
        $(".tablist__tab").removeClass("is-active");
        $(this).addClass("is-active");
        actualizarURL();

        $("#panelHistorico").addClass("d-none");
        $("#panel1").removeClass("d-none");

        $("#btnradio2").removeClass("d-none");
        $("#btnnradio2").removeClass("d-none");

        $("#thdia1, #thdia2,#thdia3,#thdia5,#thdia6, #thdia4,#thdia7,#thdia8").removeClass("d-none");
        $("#tddia1, #tddia2,#tddia3,#tddia5,#tddia6, #tddia4,#tddia7,#tddia8").removeClass("d-none");
        $("#thanual1, #thanual2, #thanual3, #thanual4").addClass("d-none");
        $("#tdanual1, #tdanual2, #tdanual3, #tdanual4").addClass("d-none");
        $("#thpro1, #thpro2, #thpro3, #thpro4, #thpro5, #thpro6").addClass("d-none");
        $("#tdpro1, #tdpro2, #tdpro3, #tdpro4, #tdpro5, #tdpro6").addClass("d-none");
        setTimeout(() => {
            $("#panel1").removeClass("is-hidden");
        }, 50);
    });

    $("#tab2").click(function () {
        $(".tablist__tab").removeClass("is-active");
        $(this).addClass("is-active");
        actualizarURL();

        $("#panelHistorico").addClass("d-none");
        $("#panel1").removeClass("d-none");

        $("#btnradio2").removeClass("d-none");
        $("#btnnradio2").removeClass("d-none");

        $("#thanual1, #thanual2, #thanual3, #thanual4").removeClass("d-none");
        $("#tdanual1, #tdanual2, #tdanual3, #tdanual4").removeClass("d-none");
        $("#thdia1, #thdia2,#thdia3,#thdia5,#thdia6, #thdia4,#thdia7,#thdia8").addClass("d-none");
        $("#tddia1, #tddia2,#tddia3,#tddia5,#tddia6, #tddia4,#tddia7,#tddia8").addClass("d-none");
        $("#thpro1, #thpro2, #thpro3, #thpro4, #thpro5, #thpro6").addClass("d-none");
        $("#tdpro1, #tdpro2, #tdpro3, #tdpro4, #tdpro5, #tdpro6").addClass("d-none");
        setTimeout(() => {
            $("#panel1").removeClass("is-hidden");
        }, 50);
    });

    $("#tab3").click(function () {
        $(".tablist__tab").removeClass("is-active");
        $(this).addClass("is-active");
        actualizarURL();

        $("#panelHistorico").addClass("d-none");
        $("#panel1").removeClass("d-none");

        $("#btnradio2").addClass("d-none");
        $("#btnnradio2").addClass("d-none");

        $("#thpro1, #thpro2, #thpro3, #thpro4, #thpro5, #thpro6").removeClass("d-none");
        $("#tdpro1, #tdpro2, #tdpro3, #tdpro4, #tdpro5, #tdpro6").removeClass("d-none");
        $("#thanual1, #thanual2, #thanual3, #thanual4").addClass("d-none");
        $("#tdanual1, #tdanual2, #tdanual3, #tdanual4").addClass("d-none");
        $("#thdia1, #thdia2,#thdia3,#thdia5,#thdia6, #thdia4,#thdia7,#thdia8").addClass("d-none");
        $("#tddia1, #tddia2,#tddia3,#tddia5,#tddia6, #tddia4,#tddia7,#tddia8").addClass("d-none");
        setTimeout(() => {
            $("#panel1").removeClass("is-hidden");
        }, 50);
    });

    // ---- CONSULTA HISTORICA CON GRAFICOS ----
    
    // Al hacer click en pestaña 4
    $("#tab4").click(function () {
        $(".tablist__tab").removeClass("is-active");
        $(this).addClass("is-active");
        actualizarURL();

        $("#panel1").addClass("d-none");
        $("#panelHistorico").removeClass("d-none");
        cargarHistorico();
    });

    // Guardar referencia global de los datos cargados para recargar filtros locales rápido
    var rawHistoricoAnual = null;
    var rawHistoricoMensual = null;

    // Función para consumir API y pintar gráficos
    window.cargarHistorico = function() {
        const spinner = document.querySelector(".spinner-wrapper");
        if (spinner) spinner.style.display = "flex";

        let anios = $("#aniosHistorico").val() || 5;
        
        // Armar URLs usando los mismos filtros superiores de sesión
        let urlAnual = '/API.LovablePHP/ZLO0001P/ListHistoricoAnual/?usuario=' + usuario + 
            '&case=' + case1 + '&compFiltro=' + compfiltro + '&anios=' + anios;
        let urlMensual = '/API.LovablePHP/ZLO0001P/ListHistoricoMensual/?usuario=' + usuario + 
            '&case=' + case1 + '&compFiltro=' + compfiltro + '&anios=' + anios;

        Promise.all([
            fetch(urlAnual).then(res => res.ok ? res.json() : Promise.reject("Error " + res.status)),
            fetch(urlMensual).then(res => res.ok ? res.json() : Promise.reject("Error " + res.status))
        ])
        .then(([resAnual, resMensual]) => {
            if (resAnual.code == 200 && resMensual.code == 200) {
                rawHistoricoAnual = resAnual.data;
                rawHistoricoMensual = resMensual.data;
                
                // Llenar o actualizar selector de tiendas
                let tiendaSelector = $("#tiendasHistorico");
                let currentOptions = [];
                tiendaSelector.find('option').each(function() {
                    currentOptions.push($(this).val());
                });
                
                let uniqueStores = [...new Set(resMensual.data.map(item => item.COMDES))].sort();
                
                // Verificar si los locales cargados son distintos a los actuales
                let arraysMatch = currentOptions.length === uniqueStores.length && 
                                  currentOptions.every((v, i) => v === uniqueStores[i]);
                                  
                if (!arraysMatch) {
                    // Destruir select2 si ya está inicializado para evitar duplicaciones
                    if ($.fn.select2 && tiendaSelector.hasClass("select2-hidden-accessible")) {
                        tiendaSelector.select2('destroy');
                    }
                    tiendaSelector.empty();
                    uniqueStores.forEach(store => {
                        tiendaSelector.append(`<option value="${store}" selected>${store}</option>`);
                    });
                    if ($.fn.select2) {
                        tiendaSelector.select2({
                            placeholder: "Seleccione tiendas",
                            width: '100%'
                        });
                    }
                }

                // Pintar gráficos
                dibujarGraficos();
            } else {
                swal("Error", "No se pudieron recuperar los datos históricos.", "error");
            }
        })
        .catch(err => {
            console.error(err);
            swal("Error", "Ocurrió un error de conexión al cargar el histórico.", "error");
        })
        .finally(() => {
            if (spinner) spinner.style.display = "none";
        });
    }

    // Dibujar los gráficos basados en los datos y los filtros del panel histórico
    window.dibujarGraficos = function() {
        if (!rawHistoricoAnual || !rawHistoricoMensual) return;

        // Configuración de etiquetas dinámicas de acuerdo al tipo de reporte (case1)
        let yAxisTitle = "";
        let valuePrefix = "";
        let valDecimals = 0;

        if (case1 == 1) {
            yAxisTitle = "Unidades";
            valDecimals = 0;
        } else if (case1 == 2) {
            yAxisTitle = "Transacciones";
            valDecimals = 0;
        } else if (case1 == 3) {
            yAxisTitle = "Ventas (USD)";
            valuePrefix = "$";
            valDecimals = 2;
        } else if (case1 == 4) {
            let mon = (rawHistoricoAnual.length > 0 && rawHistoricoAnual[0].MON) ? rawHistoricoAnual[0].MON.trim() : 'L';
            yAxisTitle = "Ventas (" + mon + ")";
            valuePrefix = mon + " ";
            valDecimals = 2;
        }

        $("#badgeAnioFiltro").text(yAxisTitle);
        $("#badgeMensualFiltro").text(yAxisTitle);

        // Obtener tiendas seleccionadas en el multi-select
        let selectedStores = $("#tiendasHistorico").val() || [];

        // 1. PROCESAMIENTO GRÁFICO ANUAL (Filtramos por las tiendas seleccionadas)
        let filteredAnual = rawHistoricoAnual.filter(item => selectedStores.includes(item.COMDES));
        let years = [...new Set(filteredAnual.map(item => item.ANIO))].sort((a, b) => a - b);
        let storesData = {};
        
        filteredAnual.forEach(item => {
            if (!storesData[item.COMDES]) {
                storesData[item.COMDES] = {};
            }
            storesData[item.COMDES][item.ANIO] = item.TOTAL;
        });

        let seriesAnual = Object.keys(storesData).map(storeName => {
            return {
                name: storeName,
                data: years.map(yr => storesData[storeName][yr] || 0)
            };
        });

        // Dibujar gráfico anual con Highcharts
        Highcharts.chart('chartAnualContainer', {
            chart: {
                type: 'line',
                style: {
                    fontFamily: 'Inter, sans-serif'
                }
            },
            title: {
                text: 'Comparativa Histórica Anual de Ventas por Tienda',
                style: {
                    fontWeight: 'bold',
                    color: '#2c3e50',
                    fontSize: '16px'
                }
            },
            subtitle: {
                text: 'Desglose año por año'
            },
            xAxis: {
                categories: years,
                title: {
                    text: 'Año'
                }
            },
            yAxis: {
                title: {
                    text: yAxisTitle
                },
                labels: {
                    formatter: function () {
                        return valuePrefix + this.value.toLocaleString('es-ES', { maximumFractionDigits: 0 });
                    }
                }
            },
            tooltip: {
                shared: true,
                valueDecimals: valDecimals,
                valuePrefix: valuePrefix
            },
            credits: {
                enabled: false
            },
            plotOptions: {
                line: {
                    dataLabels: {
                        enabled: true,
                        formatter: function() {
                            return this.y > 0 ? valuePrefix + this.y.toLocaleString('es-ES', { maximumFractionDigits: 0 }) : '';
                        }
                    },
                    enableMouseTracking: true
                }
            },
            series: seriesAnual
        });

        // 2. PROCESAMIENTO GRÁFICO MENSUAL/ESTACIONAL (Filtramos por tiendas seleccionadas y sumamos)
        let filteredMensual = rawHistoricoMensual.filter(item => selectedStores.includes(item.COMDES));
        let monthlyDataByYear = {};
        
        filteredMensual.forEach(item => {
            if (!monthlyDataByYear[item.ANIO]) {
                monthlyDataByYear[item.ANIO] = Array(12).fill(0);
            }
            let mIdx = item.MES - 1;
            if (mIdx >= 0 && mIdx < 12) {
                // Sumar los valores para las tiendas seleccionadas en este año/mes
                monthlyDataByYear[item.ANIO][mIdx] += item.TOTAL;
            }
        });

        let seriesMensual = Object.keys(monthlyDataByYear).map(year => {
            return {
                name: year,
                data: monthlyDataByYear[year]
            };
        }).sort((a, b) => a.name - b.name);

        // Dibujar gráfico mensual/estacional con Highcharts
        Highcharts.chart('chartMensualContainer', {
            chart: {
                type: 'line',
                style: {
                    fontFamily: 'Inter, sans-serif'
                }
            },
            title: {
                text: 'Comparativa Histórica Mensual (Estacional)',
                style: {
                    fontWeight: 'bold',
                    color: '#2c3e50',
                    fontSize: '16px'
                }
            },
            subtitle: {
                text: 'Comparación mensual de varios años (Tiendas seleccionadas)'
            },
            xAxis: {
                categories: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                title: {
                    text: 'Mes'
                }
            },
            yAxis: {
                title: {
                    text: yAxisTitle
                },
                labels: {
                    formatter: function () {
                        return valuePrefix + this.value.toLocaleString('es-ES', { maximumFractionDigits: 0 });
                    }
                }
            },
            tooltip: {
                shared: true,
                valueDecimals: valDecimals,
                valuePrefix: valuePrefix
            },
            credits: {
                enabled: false
            },
            plotOptions: {
                line: {
                    dataLabels: {
                        enabled: false
                    },
                    enableMouseTracking: true
                }
            },
            series: seriesMensual
        });
    }

    // Vincular eventos del panel histórico
    $("#aniosHistorico").off('change').change(function() {
        cargarHistorico();
    });
    $("#btnCargarHistorico").off('click').click(function() {
        cargarHistorico();
    });
    $("#tiendasHistorico").off('change').change(function() {
        dibujarGraficos();
    });
</script>