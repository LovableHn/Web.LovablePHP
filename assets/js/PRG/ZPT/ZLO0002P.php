    <link rel="stylesheet" href="../../assets/css/vendors/highcharts.css">
    <link rel="stylesheet" href="../../assets/css/prg/zlo0002p/style.css">
<script>
  var gra1 = null;
  var gra2 = null;
  var gra3 = null;
  let selGrafica = null;
  $(document).ready(function () {
    var invArray1 = [];
    var invArray2 = [];
    var invArray3 = [];
    var invPaisArray = [];
    var invPaisArray2 = [];
    var invPaisArray3 = [];
    var invFabArray = [];
    var invFabArray2 = [];
    var invFabArray3 = [];
    var currentDate = new Date();
    var yearSelected = getCookie('yearTab') || currentDate.getFullYear();
    var selectY = document.getElementById('setYearTab');
    var currentYear = new Date().getFullYear();
    selectY.innerHTML = '';
    for (var year = 2021; year <= currentYear; year++) {
      var option = document.createElement('option');
      option.value = year;
      option.textContent = year;
      selectY.appendChild(option);
    }
    selectY.value = yearSelected;
    var monthSelected = getCookie('mesTab') || currentDate.getMonth() + 1;
    var selectM = document.getElementById('setMesTab');
    var currentMonth = new Date().getMonth();
    var meses = ['ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'];
    selectM.innerHTML = '';
    for (var i = 0; i < meses.length; i++) {
      var option = document.createElement('option');
      option.value = i + 1;
      option.textContent = meses[i];
      selectM.appendChild(option);
    }
    selectM.value = monthSelected;
    <?php
    $ordenFiltro = isset($_SESSION['Orden2']) ? $_SESSION['Orden2'] : 1;
    $ordenFiltro3 = isset($_SESSION['Orden3']) ? $_SESSION['Orden3'] : 1;
    $ordenFiltro4 = isset($_SESSION['Orden4']) ? $_SESSION['Orden4'] : 2;
    $productos = isset($_SESSION['productos']) ? $_SESSION['productos'] : 0;
    $filtro1 = isset($_SESSION['filtro1']) ? $_SESSION['filtro1'] : 11;
    $_SESSION['tab3'] = isset($_COOKIE['tabselected3']) ? $_COOKIE['tabselected3'] : "1";
    ?>

    $("#cbbOrden2").val(<?php echo $ordenFiltro; ?>);
    $("#cbbOrden3").val(<?php echo $ordenFiltro3; ?>);
    $("#cbbOrden4").val(<?php echo $ordenFiltro4; ?>);
    $("#filtro1").val(<?php echo $filtro1; ?>);
    $('#productos, #productos3, #productos4').prop('checked', <?php echo $productos; ?>);
    $("#cbbOrden2, #productos, #filtro1").change(function () {
      $("#formOrden").submit();
    });
    $("#cbbOrden3, #productos3").change(function () {
      $("#formOrden3").submit();
    });
    $("#cbbOrden4, #productos4").change(function () {
      $("#formOrden4").submit();
    });
    //LLENADO TABLA
    var ordenPOV = '<?php echo $ordenFiltro; ?>';
    var otrosProd = '<?php echo $productos; ?>';
    var filtro1 = '<?php echo $filtro1; ?>';
    // var urlPOV='/API.LovablePHP/ZLO0002P/ListPOV/?orden='+ordenPOV+'&otros='+otrosProd+''+'&filtro='+filtro1+'';

    const btn = document.getElementById('btnSearch');
    btn.addEventListener('click', function () {
      const yearSelected = document.getElementById('setYearTab').value;
      const monthSelected = document.getElementById('setMesTab').value;
      document.cookie = "yearTab=" + yearSelected;
      document.cookie = "mesTab=" + monthSelected;
      location.reload();
    });

    var currentMes = monthSelected;
    var currentYear = yearSelected;
    var comparMes = currentMes - 1;
    var comparYear = currentYear;
    if (comparMes == 0) {
      comparMes = 12;
      comparYear = comparYear - 1;
    }
    $("#Pv1").text(currentYear + ' - ' + meses[currentMes - 1]);
    $("#Pv2").text(comparYear + ' - ' + meses[comparMes - 1]);
    $("#Pv3").text(currentYear - 1 + ' - ' + meses[currentMes - 1]);
    $("#Pai1").text(currentYear + ' - ' + meses[currentMes - 1]);
    $("#Pai2").text(comparYear + ' - ' + meses[comparMes - 1]);
    $("#Pai3").text(currentYear - 1 + ' - ' + meses[currentMes - 1]);
    $("#Fab1").text(currentYear + ' - ' + meses[currentMes - 1]);
    $("#Fab2").text(comparYear + ' - ' + meses[comparMes - 1]);
    $("#Fab3").text(currentYear - 1 + ' - ' + meses[currentMes - 1]);
    var cantidadInv = 0;
    var docenas = 0;
    var decimales = 0;
    var ciaArray = [];
    var paisArray = [];
    var cantidadInv = 0;
    var docenas = 0;
    var decimales = 0;
    var ciaFab = [];
    fetch(`/API.LovablePHP/ZLO0002P/ListPOV/?orden=${ordenPOV}&otros=${otrosProd}&filtro=${filtro1}&ano=${currentYear}&mes=${currentMes}`)
      .then((res) => res.ok ? res.json() : Promise.reject(res.statusText))
      .then((data) => {
        if (data.code == 200) {
          var tableDetalle = document.getElementById('myTableInventarioBody');
          var options = '';
          tableDetalle.innerHTML = '';
          for (let i = 0; i < data.data.length; i++) {
            options += '<tr>';
            options += '<td class="fw-bold d-none">' + data.data[i]['CODSEC'] + '</td>';
            options += '<td class="fw-bold">' + data.data[i]['NOMCIA'] + '</td>';
            options += '<td class="fw-bold">' + parseFloat(data.data[i]['MAESA2']).toLocaleString(
              'es-419', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            }) + '</td>';
            options += '<td class="fw-bold">' + parseFloat(data.data[i]['SACDOC1']).toLocaleString(
              'es-419', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            }) + '</td>';
            options += '<td class="fw-bold">' + parseFloat(data.data[i]['SACDOC2']).toLocaleString(
              'es-419', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            }) + '</td>';
            options += '</tr>';
            ciaArray.push(data.data[i]['NOMCIA']);
            invArray1.push(parseFloat(data.data[i]['MAESA2']));
            invArray2.push(parseFloat(data.data[i]['SACDOC1']));
            invArray3.push(parseFloat(data.data[i]['SACDOC2']));
          }
          tableDetalle.innerHTML = options;
        }
      })
      .then(() => {
        var ordenFab = '<?php echo $ordenFiltro4; ?>';
        fetch(`/API.LovablePHP/ZLO0002P/ListFabrica/?orden=${ordenFab}&otros=${otrosProd}&ano=${currentYear}&mes=${currentMes}`)
          .then((res) => res.ok ? res.json() : Promise.reject(res.statusText))
          .then((data) => {
            if (data.code == 200) {
              var tableDetalle = document.getElementById('myTableInventarioFabBody');
              var options = '';
              tableDetalle.innerHTML = '';
              for (let i = 0; i < data.data.length; i++) {
                options += '<tr>';
                options += '<td class="fw-bold d-none">' + data.data[i]['CODSEC'] + '</td>';
                options += '<td class="fw-bold">' + data.data[i]['NOMCIA'] + '</td>';
                options += '<td class="fw-bold">' + parseFloat(data.data[i]['MAESA2']).toLocaleString(
                  'es-419', {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2
                }) + '</td>';
                options += '<td class="fw-bold">' + parseFloat(data.data[i]['SACDOC1']).toLocaleString(
                  'es-419', {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2
                }) + '</td>';
                options += '<td class="fw-bold">' + parseFloat(data.data[i]['SACDOC2']).toLocaleString(
                  'es-419', {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2
                }) + '</td>';
                options += '</tr>';
                ciaFab.push(data.data[i]['NOMCIA']);
                invFabArray.push(parseFloat(data.data[i]['MAESA2']));
                invFabArray2.push(parseFloat(data.data[i]['SACDOC1']));
                invFabArray3.push(parseFloat(data.data[i]['SACDOC2']));
              }
              tableDetalle.innerHTML = options;
            }
          })
          .then(() => {
            var ordenPaises = '<?php echo $ordenFiltro3; ?>';
            fetch(`/API.LovablePHP/ZLO0002P/ListPais/?orden=${ordenPaises}&otros=${otrosProd}&ano=${currentYear}&mes=${currentMes}`)
              .then((res) => res.ok ? res.json() : Promise.reject(res.statusText))
              .then((data) => {
                if (data.code == 200) {

                  var tableDetalle = document.getElementById('myTableInventarioPaisesBody');
                  var options = '';
                  tableDetalle.innerHTML = '';
                  for (let i = 0; i < data.data.length; i++) {
                    options += '<tr>';
                    options += '<td class="fw-bold d-none">' + data.data[i]['CODSEC'] + '</td>';
                    options += '<td class="fw-bold">' + data.data[i]['NOMCIA'] + '</td>';
                    options += '<td class="fw-bold">' + parseFloat(data.data[i]['MAESA2']).toLocaleString(
                      'es-419', {
                      minimumFractionDigits: 2,
                      maximumFractionDigits: 2
                    }) + '</td>';
                    options += '<td class="fw-bold">' + parseFloat(data.data[i]['SACDOC1'])
                      .toLocaleString('es-419', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                      }) + '</td>';
                    options += '<td class="fw-bold">' + parseFloat(data.data[i]['SACDOC2'])
                      .toLocaleString('es-419', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                      }) + '</td>';
                    options += '</tr>';
                    paisArray.push(data.data[i]['NOMCIA']);
                    invPaisArray.push(parseFloat(data.data[i]['MAESA2']));
                    invPaisArray2.push(parseFloat(data.data[i]['SACDOC1']));
                    invPaisArray3.push(parseFloat(data.data[i]['SACDOC2']));
                  }
                  tableDetalle.innerHTML = options;
                }
              })
              .then(() => {

                $("#myTableInventario, #myTableInventarioPaises, #myTableInventarioFab").DataTable({
                  stateSave: true,
                  language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                  },

                  columns: [{},
                  {},
                  {},
                  {},
                  {},
                  ],
                  "ordering": false,
                  "pageLength": 100,
                  dom: 'Bfrtip',
                  buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                    className: "btn btn-success text-light fs-6 mb-2",
                    exportOptions: {
                      columns: [1, 2, 3, 4]
                    },
                    title: 'Reporte de Inventario disponible',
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
                      var n2 = '<numFmt formatCode="#,##0.00"   numFmtId="200"/>';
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
                      sSh.childNodes[0].childNodes[5].innerHTML += s1 + s2 + s3 + s4 + s5 +
                        s6 + s7 + s8;

                      var fourDecPlaces = lastXfIndex + 1;
                      var greyBoldCentered = lastXfIndex + 2;
                      var twoDecPlacesBold = lastXfIndex + 3;
                      var greyBoldWrapText = lastXfIndex + 4;
                      var textred1 = lastXfIndex + 5;
                      var textgreen1 = lastXfIndex + 6;
                      var textred2 = lastXfIndex + 7;
                      var textgreen2 = lastXfIndex + 8;

                      $('c[r=A1] t', sheet).text('REPORTE DE INVENTARIO DISPONIBLE');
                      $('row:eq(0) c', sheet).attr('s', greyBoldCentered);
                      $('row:eq(1) c', sheet).attr('s', 7);

                      var tagName = sSh.getElementsByTagName('sz');
                      for (i = 0; i < tagName.length; i++) {
                        tagName[i].setAttribute("val", "13")
                      }
                    }
                  }]
                })

                Chart.register(ChartDataLabels);
                //GRAFICA BARRAS
                selGrafica = document.getElementById('selgra');
                chargeChart(ciaArray, paisArray, ciaFab, invArray1, invArray2, invArray3, invPaisArray, invPaisArray2,
                  invPaisArray3, invFabArray, invFabArray2, invFabArray3, currentYear, meses, currentMes,
                  comparYear, comparMes);
                selGrafica.addEventListener('change', function () {
                  chargeChart(ciaArray, paisArray, ciaFab, invArray1, invArray2, invArray3, invPaisArray,
                    invPaisArray2, invPaisArray3, invFabArray, invFabArray2, invFabArray3, currentYear,
                    meses, currentMes, comparYear, comparMes);
                });

                //GRAFICA DONA
                const ctx3 = document.getElementById('miGrafica3').getContext('2d');
                var myChart3 = new Chart(ctx3, {
                  type: 'pie',
                  data: {
                    labels: paisArray,
                    datasets: [{
                      label: 'Docenas',
                      data: invPaisArray,
                      backgroundColor: [
                        "rgba(20, 36, 89,0.6)", "rgba(23, 107, 160,0.6)",
                        "rgba(25, 170, 222,0.6)", "rgba(26, 201, 230,0.6)",
                        "rgba(29, 228, 219,0.6)", "rgba(109, 240, 210,0.6)",
                        "rgba(41, 6, 107,0.6)", "rgba(125, 58, 193,0.6)",
                        "rgba(175, 75, 206,0.6)", "rgba(219, 76, 178,0.6)",
                        "rgba(130, 4, 1,0.6)", "rgba(192, 35, 35,0.6)",
                        "rgba(222, 84, 44,0.6)", "rgba(239, 126, 50,0.6)",
                        "rgba(238, 154, 58,0.6)", "rgba(234, 219, 56,0.6)",
                        "rgba(79, 32, 13,0.6)", "rgba(231, 227, 78,0.6)",
                      ],
                      borderColor: [
                        "rgba(0,0,0,0.2)"
                      ],
                      borderWidth: 1
                    }]
                  },
                  options: {
                    "tooltips": {
                      "callbacks": {
                        "label": function (tooltipItem, data) {
                          var label = "prueba";
                          var value = "1";
                          return label + ': ' + value;
                        }
                      }
                    },
                    maintainAspectRatio: false,
                    responsive: false,
                    "plugins": {
                      "legend": {
                        "display": false,
                        "position": "bottom",

                      },
                      datalabels: {
                        color: '#fff',
                        offset: -10,
                      }
                    },
                    animation: {
                      animateScale: true,
                      animateRotate: true
                    }
                  }
                });
                const ctx4 = document.getElementById('miGrafica4').getContext('2d');
                var myChart4 = new Chart(ctx4, {
                  type: 'pie',
                  data: {
                    labels: ciaArray,
                    datasets: [{
                      label: 'Docenas',
                      data: invArray1,
                      backgroundColor: [
                        "rgba(20, 36, 89,0.6)", "rgba(23, 107, 160,0.6)",
                        "rgba(25, 170, 222,0.6)", "rgba(26, 201, 230,0.6)",
                        "rgba(29, 228, 219,0.6)", "rgba(109, 240, 210,0.6)",
                        "rgba(41, 6, 107,0.6)", "rgba(125, 58, 193,0.6)",
                        "rgba(175, 75, 206,0.6)", "rgba(219, 76, 178,0.6)",
                        "rgba(130, 4, 1,0.6)", "rgba(192, 35, 35,0.6)",
                        "rgba(222, 84, 44,0.6)", "rgba(239, 126, 50,0.6)",
                        "rgba(238, 154, 58,0.6)", "rgba(234, 219, 56,0.6)",
                        "rgba(79, 32, 13,0.6)", "rgba(231, 227, 78,0.6)",
                      ],
                      borderColor: [
                        "rgba(0,0,0,0.2)"
                      ],
                      borderWidth: 1
                    }]
                  },
                  options: {
                    "tooltips": {
                      "callbacks": {
                        "label": function (tooltipItem, data) {
                          var label = "prueba";
                          var value = "1";
                          return label + ': ' + value;
                        }
                      }
                    },
                    maintainAspectRatio: false,
                    responsive: false,
                    "plugins": {
                      "legend": {
                        "display": false,
                        "position": "bottom",

                      },
                      datalabels: {
                        formatter: (value, ctx) => {
                          const datapoints = ctx.chart.data.datasets[0].data
                          const total = datapoints.reduce((total, datapoint) => total + datapoint,
                            0)
                          const percentage = value / total * 100
                          return percentage.toFixed(2) + "%";
                        },
                        color: '#fff',
                        offset: -10,
                      }
                    },
                    animation: {
                      animateScale: true,
                      animateRotate: true
                    }
                  }
                });
              })
              .finally(() => {
                const spinner = document.querySelector(".spinner-wrapper");
                spinner.style.display = "none";
              })
          })
      })
  });

  function chargeChart(ciaArray, paisArray, ciaFab, invArray1, invArray2, invArray3, invPaisArray, invPaisArray2,
    invPaisArray3, invFabArray, invFabArray2, invFabArray3, currentYear, meses, currentMes, comparYear, comparMes) {
    var valor = selGrafica.value;
    let title = '';
    switch (valor) {
      case '2':
        title = 'Mes vs mismo mes del año anterior';
        gra1 = Highcharts.chart('container', {
          chart: {
            type: 'column',
            style: {
              color: '#FFFFFF'
            }
          },
          lang: {
            viewFullscreen: "Ver en pantalla completa",
            exitFullscreen: "Salir de pantalla completa",
            downloadJPEG: "Descargar imagen JPEG",
            downloadPDF: "Descargar en PDF",
          },
          title: {
            text: title,
            align: 'center',
            style: {
              color: '#FFFFFF'
            }
          },
          xAxis: {
            categories: ciaArray,
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          yAxis: {
            title: {
              text: ' ',
              style: {
                color: '#FFFFFF'
              }
            },
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          plotOptions: {
            line: {
              dataLabels: {
                enabled: true,
                format: '{point.y}',
                color: '#FFFFFF'
              },
              enableMouseTracking: false
            }
          },
          tooltip: {
            style: {
              color: '#FFFFFF'
            }
          },
          legend: {
            itemStyle: {
              color: '#FFFFFF'
            }
          },
          exporting: {
            buttons: {
              contextButton: {
                menuItems: ["viewFullscreen", "separator", "downloadJPEG",
                  "downloadPDF"
                ]
              }
            },
            enabled: true,
            sourceWidth: 1600,
            sourceHeight: 700,
            chartOptions: {
              chart: {
                backgroundColor: '#303030'
              }
            },
            fallbackToExportServer: false
          },
          credits: {
            enabled: false
          },
          series: [{
            name: currentYear + ' - ' + meses[currentMes - 1],
            data: invArray1,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          {
            name: currentYear - 1 + ' - ' + meses[currentMes - 1],
            data: invArray3,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          ],
        });
        gra2 = Highcharts.chart('container2', {
          chart: {
            type: 'column',
            style: {
              color: '#FFFFFF'
            }
          },
          lang: {
            viewFullscreen: "Ver en pantalla completa",
            exitFullscreen: "Salir de pantalla completa",
            downloadJPEG: "Descargar imagen JPEG",
            downloadPDF: "Descargar en PDF",
          },
          title: {
            text: title,
            align: 'center',
            style: {
              color: '#FFFFFF'
            }
          },
          xAxis: {
            categories: paisArray,
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          yAxis: {
            title: {
              text: ' ',
              style: {
                color: '#FFFFFF'
              }
            },
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          plotOptions: {
            line: {
              dataLabels: {
                enabled: true,
                format: '{point.y}',
                color: '#FFFFFF'
              },
              enableMouseTracking: false
            }
          },
          tooltip: {
            style: {
              color: '#FFFFFF'
            }
          },
          legend: {
            itemStyle: {
              color: '#FFFFFF'
            }
          },
          exporting: {
            buttons: {
              contextButton: {
                menuItems: ["viewFullscreen", "separator", "downloadJPEG",
                  "downloadPDF"
                ]
              }
            },
            enabled: true,
            sourceWidth: 1600,
            sourceHeight: 700,
            chartOptions: {
              chart: {
                backgroundColor: '#303030'
              }
            },
            fallbackToExportServer: false
          },
          credits: {
            enabled: false
          },
          series: [{
            name: currentYear + ' - ' + meses[currentMes - 1],
            data: invPaisArray,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          {
            name: currentYear - 1 + ' - ' + meses[currentMes - 1],
            data: invPaisArray3,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          ],
        });
        gra3 = Highcharts.chart('container3', {
          chart: {
            type: 'column',
            style: {
              color: '#FFFFFF'
            }
          },
          lang: {
            viewFullscreen: "Ver en pantalla completa",
            exitFullscreen: "Salir de pantalla completa",
            downloadJPEG: "Descargar imagen JPEG",
            downloadPDF: "Descargar en PDF",
          },
          title: {
            text: title,
            align: 'center',
            style: {
              color: '#FFFFFF'
            }
          },
          xAxis: {
            categories: ciaFab,
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          yAxis: {
            title: {
              text: ' ',
              style: {
                color: '#FFFFFF'
              }
            },
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          plotOptions: {
            line: {
              dataLabels: {
                enabled: true,
                format: '{point.y}',
                color: '#FFFFFF'
              },
              enableMouseTracking: false
            }
          },
          tooltip: {
            style: {
              color: '#FFFFFF'
            }
          },
          legend: {
            itemStyle: {
              color: '#FFFFFF'
            }
          },
          exporting: {
            buttons: {
              contextButton: {
                menuItems: ["viewFullscreen", "separator", "downloadJPEG",
                  "downloadPDF"
                ]
              }
            },
            enabled: true,
            sourceWidth: 1600,
            sourceHeight: 700,
            chartOptions: {
              chart: {
                backgroundColor: '#303030'
              }
            },
            fallbackToExportServer: false
          },
          credits: {
            enabled: false
          },
          series: [{
            name: currentYear + ' - ' + meses[currentMes - 1],
            data: invFabArray,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          {
            name: currentYear - 1 + ' - ' + meses[currentMes - 1],
            data: invFabArray3,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          ],
        });

        break;
      default:
        title = 'Mes vs mes anterior';
        gra1 = Highcharts.chart('container', {
          chart: {
            type: 'column',
            style: {
              color: '#FFFFFF'
            }
          },
          lang: {
            viewFullscreen: "Ver en pantalla completa",
            exitFullscreen: "Salir de pantalla completa",
            downloadJPEG: "Descargar imagen JPEG",
            downloadPDF: "Descargar en PDF",
          },
          title: {
            text: title,
            align: 'center',
            style: {
              color: '#FFFFFF'
            }
          },
          xAxis: {
            categories: ciaArray,
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          yAxis: {
            title: {
              text: ' ',
              style: {
                color: '#FFFFFF'
              }
            },
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          plotOptions: {
            line: {
              dataLabels: {
                enabled: true,
                format: '{point.y}',
                color: '#FFFFFF'
              },
              enableMouseTracking: false
            }
          },
          tooltip: {
            style: {
              color: '#FFFFFF'
            }
          },
          legend: {
            itemStyle: {
              color: '#FFFFFF'
            }
          },
          exporting: {
            buttons: {
              contextButton: {
                menuItems: ["viewFullscreen", "separator", "downloadJPEG",
                  "downloadPDF"
                ]
              }
            },
            enabled: true,
            sourceWidth: 1600,
            sourceHeight: 700,
            chartOptions: {
              chart: {
                backgroundColor: '#303030'
              }
            },
            fallbackToExportServer: false
          },
          credits: {
            enabled: false
          },
          series: [{
            name: currentYear + ' - ' + meses[currentMes - 1],
            data: invArray1,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          {
            name: comparYear + ' - ' + meses[comparMes - 1],
            data: invArray2,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          ],
        });
        gra2 = Highcharts.chart('container2', {
          chart: {
            type: 'column',
            style: {
              color: '#FFFFFF'
            }
          },
          lang: {
            viewFullscreen: "Ver en pantalla completa",
            exitFullscreen: "Salir de pantalla completa",
            downloadJPEG: "Descargar imagen JPEG",
            downloadPDF: "Descargar en PDF",
          },
          title: {
            text: title,
            align: 'center',
            style: {
              color: '#FFFFFF'
            }
          },
          xAxis: {
            categories: paisArray,
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          yAxis: {
            title: {
              text: ' ',
              style: {
                color: '#FFFFFF'
              }
            },
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          plotOptions: {
            line: {
              dataLabels: {
                enabled: true,
                format: '{point.y}',
                color: '#FFFFFF'
              },
              enableMouseTracking: false
            }
          },
          tooltip: {
            style: {
              color: '#FFFFFF'
            }
          },
          legend: {
            itemStyle: {
              color: '#FFFFFF'
            }
          },
          exporting: {
            buttons: {
              contextButton: {
                menuItems: ["viewFullscreen", "separator", "downloadJPEG",
                  "downloadPDF"
                ]
              }
            },
            enabled: true,
            sourceWidth: 1600,
            sourceHeight: 700,
            chartOptions: {
              chart: {
                backgroundColor: '#303030'
              }
            },
            fallbackToExportServer: false
          },
          credits: {
            enabled: false
          },
          series: [{
            name: currentYear + ' - ' + meses[currentMes - 1],
            data: invPaisArray,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          {
            name: comparYear + ' - ' + meses[comparMes - 1],
            data: invPaisArray2,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          ],
        });
        gra3 = Highcharts.chart('container3', {
          chart: {
            type: 'column',
            style: {
              color: '#FFFFFF'
            }
          },
          lang: {
            viewFullscreen: "Ver en pantalla completa",
            exitFullscreen: "Salir de pantalla completa",
            downloadJPEG: "Descargar imagen JPEG",
            downloadPDF: "Descargar en PDF",
          },
          title: {
            text: title,
            align: 'center',
            style: {
              color: '#FFFFFF'
            }
          },
          xAxis: {
            categories: ciaFab,
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          yAxis: {
            title: {
              text: ' ',
              style: {
                color: '#FFFFFF'
              }
            },
            labels: {
              style: {
                color: '#FFFFFF'
              }
            }
          },
          plotOptions: {
            line: {
              dataLabels: {
                enabled: true,
                format: '{point.y}',
                color: '#FFFFFF'
              },
              enableMouseTracking: false
            }
          },
          tooltip: {
            style: {
              color: '#FFFFFF'
            }
          },
          legend: {
            itemStyle: {
              color: '#FFFFFF'
            }
          },
          exporting: {
            buttons: {
              contextButton: {
                menuItems: ["viewFullscreen", "separator", "downloadJPEG",
                  "downloadPDF"
                ]
              }
            },
            enabled: true,
            sourceWidth: 1600,
            sourceHeight: 700,
            chartOptions: {
              chart: {
                backgroundColor: '#303030'
              }
            },
            fallbackToExportServer: false
          },
          credits: {
            enabled: false
          },
          series: [{
            name: currentYear + ' - ' + meses[currentMes - 1],
            data: invFabArray,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          {
            name: comparYear + ' - ' + meses[comparMes - 1],
            data: invFabArray2,
            dataLabels: [{
              align: "center",
              inside: false,
              enabled: true,
              borderColor: "",
              style: {
                fontSize: "12px",
                fontWeight: 'bold',
                fontFamily: "Arial",
                textShadow: false,
                color: '#FFFFFF'
              }
            }],
          },
          ],
        });
        break;
    }
  }
</script>