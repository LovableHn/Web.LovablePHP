  $(document).ready(function () {
        $("#cbbMes").val(mesfiltro);
        $("#cbbMarca").val(anofiltro);
        $("#cbbAno").val(marcaFiltro);
            const urlVal = "http://172.16.15.20/API.LovablePHP/Users/FindAgrupP/?codusu=" + usuario + "";
            let columnasExcel = [1];
            let titleExcel = '_____________________|';
            fetch(urlVal).then(response => response.json()).then(data => {
                if (data.code == 200) {
                    const group1 = $("#btngroups-1");
                    const group2 = $("#btngroups-2");
                    group1.empty();
                    group2.empty();
                    let counter = 0;
                    const arrayPais = [];
                    data.data.forEach(element => {
                        arrayPais.push(element['CODIGO']);
                        if (counter < 3) {
                            switch (element['CODIGO']) {
                                case '11':
                                    group1.append(`<input type="radio" class="btn-check " name="btncols" id="btncolHon" autocomplete="off">
                                        <label class="btn btn-outline-secondary responsive-font-example pt-3 pb-3 text-black"
                                        for="btncolHon" id="btnnradio1"><b>Honduras</b></label>`);
                                    columnasExcel.push(2, 3, 4, 5, 6, 7);
                                    titleExcel += '__________________________________________________________________________________________________HONDURAS_______________________________________________________________________________________________________________________________________|';
                                    break;
                                case '10':
                                    group1.append(`<input type="radio" class="btn-check" name="btncols" id="btncolGua" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3 text-black"
                                for="btncolGua" id="btnnradio2"><b>Guatemala</b></label>`);
                                    columnasExcel.push(8, 9, 10, 11, 12, 13);
                                    titleExcel += '__________________________________________________________________________________________________GUATEMALA______________________________________________________________________________________________________________________________________|';
                                    break;
                                case '12':
                                    group1.append(`<input type="radio" class="btn-check" name="btncols" id="btncolSal" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3 text-black"
                                for="btncolSal" id="btnnradio3"><b>El Salvador</b></label>`);
                                    columnasExcel.push(14, 15, 16, 17, 18, 19);
                                    titleExcel += '__________________________________________________________________________________________________EL SALVADOR______________________________________________________________________________________________________________________________________|';

                                    break;
                                case '13':
                                    group1.append(`<input type="radio" class="btn-check" name="btncols" id="btncolCos" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3 text-black"
                                for="btncolCos" id="btnnradio4"><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Costa
                                    Rica&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b></label>`);
                                    columnasExcel.push(20, 21, 22, 23, 24, 25);
                                    titleExcel += '__________________________________________________________________________________________________COSTA RICA______________________________________________________________________________________________________________________________________|';

                                    break;
                                case '16':
                                    group1.append(`<input type="radio" class="btn-check" name="btncols" id="btncolNic" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3 text-black"
                                for="btncolNic" id="btnnradio5"><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nicaragua&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b></label>`);
                                    columnasExcel.push(32, 33, 34, 35, 36, 37);
                                    titleExcel += '__________________________________________________________________________________________________NICARAGUA______________________________________________________________________________________________________________________________________|';

                                    break;
                                case '15':
                                    group1.append(`<input type="radio" class="btn-check" name="btncols" id="btncolRep" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3 text-black"
                                for="btncolRep" id="btnnradio6"><b>Rep. Dominicana</b></label>`);
                                    columnasExcel.push(26, 27, 28, 29, 30, 31);
                                    titleExcel += '__________________________________________________________________________________________________REP. DOMINICANA_________________________________________________________________________________________________________________________________|';
                                    break;
                            }
                        } else {
                            switch (element['CODIGO']) {
                                case '11':
                                    group2.append(`<input type="radio" class="btn-check " name="btncols" id="btncolHon" autocomplete="off">
                                        <label class="btn btn-outline-secondary responsive-font-example pt-3 pb-3 text-black"
                                        for="btncolHon" id="btnnradio1"><b>Honduras</b></label>`);
                                    columnasExcel.push(2, 3, 4, 5, 6, 7);
                                    titleExcel += '__________________________________________________________________________________________________HONDURAS_______________________________________________________________________________________________________________________________________|';
                                    break;
                                case '10':
                                    group2.append(`<input type="radio" class="btn-check" name="btncols" id="btncolGua" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3 text-black"
                                for="btncolGua" id="btnnradio2"><b>Guatemala</b></label>`);
                                    columnasExcel.push(8, 9, 10, 11, 12, 13);
                                    titleExcel += '__________________________________________________________________________________________________GUATEMALA______________________________________________________________________________________________________________________________________|';
                                    break;
                                case '12':
                                    group2.append(`<input type="radio" class="btn-check" name="btncols" id="btncolSal" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3 text-black"
                                for="btncolSal" id="btnnradio3"><b>El Salvador</b></label>`);
                                    columnasExcel.push(14, 15, 16, 17, 18, 19);
                                    titleExcel += '__________________________________________________________________________________________________EL SALVADOR______________________________________________________________________________________________________________________________________|';

                                    break;
                                case '13':
                                    group2.append(`<input type="radio" class="btn-check" name="btncols" id="btncolCos" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3 text-black"
                                for="btncolCos" id="btnnradio4"><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Costa
                                    Rica&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b></label>`);
                                    columnasExcel.push(20, 21, 22, 23, 24, 25);
                                    titleExcel += '__________________________________________________________________________________________________COSTA RICA______________________________________________________________________________________________________________________________________|';

                                    break;
                                case '16':
                                    group2.append(`<input type="radio" class="btn-check" name="btncols" id="btncolNic" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3 text-black"
                                for="btncolNic" id="btnnradio5"><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Nicaragua&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b></label>`);
                                    columnasExcel.push(32, 33, 34, 35, 36, 37);
                                    titleExcel += '__________________________________________________________________________________________________NICARAGUA______________________________________________________________________________________________________________________________________|';

                                    break;
                                case '15':
                                    group2.append(`<input type="radio" class="btn-check" name="btncols" id="btncolRep" autocomplete="off">
                            <label class="btn btn-outline-secondary responsive-font-example  pt-3 pb-3 text-black"
                                for="btncolRep" id="btnnradio6"><b>Rep. Dominicana</b></label>`);
                                    columnasExcel.push(26, 27, 28, 29, 30, 31);
                                    titleExcel += '__________________________________________________________________________________________________REP. DOMINICANA_________________________________________________________________________________________________________________________________|';
                                    break;
                            }
                        }
                        counter++;
                    });
                    $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                    $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                    $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                    $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                    $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');
                    $('#GRGUA, #GRSAL, #GRCOS, #GRNIC, #GRREP').addClass('d-none');
                    $('#btncolHon').click(function () {
                        $('#Enca').text('Honduras');
                        $('#GRHON').removeClass('d-none');
                        $('#GRGUA, #GRSAL, #GRCOS, #GRNIC, #GRREP').addClass('d-none');

                        $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').removeClass('d-none');
                        $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                        $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                        $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                        $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                        $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');

                    });
                    $('#btncolGua').click(function () {
                        $('#Enca').text('Guatemala');
                        $('#GRGUA').removeClass('d-none');
                        $('#GRHON, #GRSAL, #GRCOS, #GRNIC, #GRREP').addClass('d-none');
                        $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').addClass('d-none');
                        $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').removeClass('d-none');
                        $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                        $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                        $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                        $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');

                    });
                    $('#btncolSal').click(function () {
                        $('#GRSAL').removeClass('d-none');
                        $('#GRGUA, #GRHON, #GRCOS, #GRNIC, #GRREP').addClass('d-none');
                        $('#Enca').text('El Salvador');
                        $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').addClass('d-none');
                        $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                        $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                        $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                        $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');
                        $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').removeClass('d-none');
                    });
                    $('#btncolCos').click(function () {
                        $('#GRCOS').removeClass('d-none');
                        $('#GRGUA, #GRHON, #GRSAL, #GRNIC, #GRREP').addClass('d-none');
                        $('#Enca').text('Costa Rica');
                        $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').addClass('d-none');
                        $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                        $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                        $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                        $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');
                        $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').removeClass('d-none');
                    });
                    $('#btncolNic').click(function () {
                        $('#GRNIC').removeClass('d-none');
                        $('#GRGUA, #GRHON, #GRSAL, #GRCOS, #GRREP').addClass('d-none');
                        $('#Enca').text('Nicaragua');
                        $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').addClass('d-none');
                        $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                        $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                        $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                        $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                        $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').removeClass('d-none');
                    });
                    $('#btncolRep').click(function () {
                        $('#GRREP').removeClass('d-none');
                        $('#GRGUA, #GRHON, #GRSAL, #GRCOS, #GRNIC').addClass('d-none');
                        $('#Enca').text('República Dominicana');
                        $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').addClass('d-none');
                        $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                        $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                        $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                        $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');
                        $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').removeClass('d-none');
                    });
                    if (arrayPais.length == 6) {
                        $("#btnnradio1").trigger('click');
                        $('#Enca').text('Honduras');
                        $('#GRHON').removeClass('d-none');
                        $('#GRGUA, #GRSAL, #GRCOS, #GRNIC, #GRREP').addClass('d-none');

                        $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').removeClass('d-none');
                        $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                        $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                        $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                        $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                        $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');
                        $("#cbbCia").append(`<option value="999" selected>Todos los puntos de ventas</option>`);
                        columnasExcel.push(2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37);
                        titleExcel = '_____________________|';
                        titleExcel += '__________________________________________________________________________________________________HONDURAS_______________________________________________________________________________________________________________________________________|';
                        titleExcel += '__________________________________________________________________________________________________GUATEMALA______________________________________________________________________________________________________________________________________|';
                        titleExcel += '__________________________________________________________________________________________________EL SALVADOR____________________________________________________________________________________________________________________________________|';
                        titleExcel += '__________________________________________________________________________________________________COSTA RICA_____________________________________________________________________________________________________________________________________|';
                        titleExcel += '__________________________________________________________________________________________________REP. DOMINICANA________________________________________________________________________________________________________________________________|';
                        titleExcel += '__________________________________________________________________________________________________NICARAGUA______________________________________________________________________________________________________________________________________|';
                    } else {
                        switch (arrayPais[0]) {
                            case '10':
                                $("#btnnradio2").trigger('click');
                                $('#Enca').text('Guatemala');
                                $('#GRGUA').removeClass('d-none');
                                $('#GRHON, #GRSAL, #GRCOS, #GRNIC, #GRREP').addClass('d-none');
                                $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').addClass('d-none');
                                $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').removeClass('d-none');
                                $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                                $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                                $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                                $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');
                                break;
                            case '11':
                                $("#btnnradio1").trigger('click');
                                $('#Enca').text('Honduras');
                                $('#GRHON').removeClass('d-none');
                                $('#GRGUA, #GRSAL, #GRCOS, #GRNIC, #GRREP').addClass('d-none');

                                $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').removeClass('d-none');
                                $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                                $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                                $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                                $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                                $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');
                                break;
                            case '12':
                                $("#btnnradio3").trigger('click');
                                $('#GRSAL').removeClass('d-none');
                                $('#GRGUA, #GRHON, #GRCOS, #GRNIC, #GRREP').addClass('d-none');
                                $('#Enca').text('El Salvador');
                                $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').addClass('d-none');
                                $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                                $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                                $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                                $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');
                                $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').removeClass('d-none');
                                break;
                            case '13':
                                $("#btnnradio4").trigger('click');
                                $('#GRCOS').removeClass('d-none');
                                $('#GRGUA, #GRHON, #GRSAL, #GRNIC, #GRREP').addClass('d-none');
                                $('#Enca').text('Costa Rica');
                                $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').addClass('d-none');
                                $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                                $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                                $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                                $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');
                                $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').removeClass('d-none');
                                break;
                            case '16':
                                $("#btnnradio5").trigger('click');
                                $('#GRNIC').removeClass('d-none');
                                $('#GRGUA, #GRHON, #GRSAL, #GRCOS, #GRREP').addClass('d-none');
                                $('#Enca').text('Nicaragua');
                                $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').addClass('d-none');
                                $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                                $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                                $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                                $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').addClass('d-none');
                                $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').removeClass('d-none');
                                break;
                            case '15':
                                $("#btnnradio6").trigger('click');
                                $('#GRREP').removeClass('d-none');
                                $('#GRGUA, #GRHON, #GRSAL, #GRCOS, #GRNIC').addClass('d-none');
                                $('#Enca').text('República Dominicana');
                                $('#hontd1, #hontd2, #hontd3, #hontd4, #hontd5, #hontd6').addClass('d-none');
                                $('#guatd1, #guatd2, #guatd3, #guatd4, #guatd5, #guatd6').addClass('d-none');
                                $('#saltd1, #saltd2, #saltd3, #saltd4, #saltd5, #saltd6').addClass('d-none');
                                $('#costd1, #costd2, #costd3, #costd4, #costd5, #costd6').addClass('d-none');
                                $('#nictd1, #nictd2, #nictd3, #nictd4, #nictd5, #nictd6').addClass('d-none');
                                $('#reptd1, #reptd2, #reptd3, #reptd4, #reptd5, #reptd6').removeClass('d-none');
                                break;
                        }
                    }
                    var table5 = $('#myTableMarcas').DataTable({
                        autoWidth: false,
                        stateSave: true,
                        "ordering": false,
                        "pageLength": 100,
                        "language": {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                        },

                        "columnDefs": [{
                            target: 0,
                            visible: false,
                            searchable: true,
                        },],
                        dom: 'Bfrtip',
                        buttons: [{
                            extend: 'excelHtml5',
                            text: '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                            className: "btn btn-success text-light fs-6 ",
                            exportOptions: {
                                columns: columnasExcel
                            },
                            createEmptyCells: true,
                            messageTop: 'a',
                            title: 'Comparativo marcas, país y rango meses',
                            customizeData: function (data) {
                                data.body.forEach(function (row, index) {
                                    if (row[3] && row[3].startsWith('D.')) {
                                        row[3] = row[3].substring(2);
                                    }
                                    if (row[4] && row[4].startsWith('D.')) {
                                        row[4] = row[4].substring(2);
                                    }
                                    if (row[5] && row[5].startsWith('D.')) {
                                        row[5] = row[5].substring(2);
                                    }
                                    if (row[9] && row[9].startsWith('D.')) {
                                        row[9] = row[9].substring(2);
                                    }
                                    if (row[10] && row[10].startsWith('D.')) {
                                        row[10] = row[10].substring(2);
                                    }
                                    if (row[11] && row[11].startsWith('D.')) {
                                        row[11] = row[11].substring(2);
                                    }
                                    if (row[15] && row[15].startsWith('D.')) {
                                        row[15] = row[15].substring(2);
                                    }
                                    if (row[16] && row[16].startsWith('D.')) {
                                        row[16] = row[16].substring(2);
                                    }
                                    if (row[17] && row[17].startsWith('D.')) {
                                        row[17] = row[17].substring(2);
                                    }
                                    if (row[21] && row[21].startsWith('D.')) {
                                        row[21] = row[21].substring(2);
                                    }
                                    if (row[22] && row[22].startsWith('D.')) {
                                        row[22] = row[22].substring(2);
                                    }
                                    if (row[23] && row[23].startsWith('D.')) {
                                        row[23] = row[23].substring(2);
                                    }
                                    if (row[27] && row[27].startsWith('D.')) {
                                        row[27] = row[27].substring(2);
                                    }
                                    if (row[28] && row[28].startsWith('D.')) {
                                        row[28] = row[28].substring(2);
                                    }
                                    if (row[29] && row[29].startsWith('D.')) {
                                        row[29] = row[29].substring(2);
                                    }
                                    if (row[33] && row[33].startsWith('D.')) {
                                        row[33] = row[33].substring(2);
                                    }
                                    if (row[34] && row[34].startsWith('D.')) {
                                        row[34] = row[34].substring(2);
                                    }
                                    if (row[35] && row[35].startsWith('D.')) {
                                        row[35] = row[35].substring(2);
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
                                $('c[r=A1] t', sheet).text(
                                    `REPORTE DE VENTAS COMPARATIVO TIENDAS POR MARCAS, PAIS Y RANGO DE MESES ${labelSelect}`
                                );
                                $('c[r=A2] t', sheet).text(titleExcel);
                                $('row:eq(0) c', sheet).attr('s', greyBoldCentered);
                                $('row:eq(1) c', sheet).attr('s', 7);
                                $('row:eq(2) c', sheet).attr('s', greyBoldCentered);
                                //HONDURAS
                                for (let index = 3; index <= 22; index++) {

                                    if (parseFloat($('row:eq(' + index + ') c[r^="F"]', sheet).text()) < 0) {
                                        $('row:eq(' + index + ') c[r^="F"]', sheet).attr('s',
                                            textred1); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="F"]', sheet).attr('s',
                                            textgreen1); //VERDE
                                    }
                                }
                                for (let index = 3; index <= 22; index++) {
                                    if (($('row:eq(' + index + ') c[r^="G"]', sheet).text() * 1 < 0)) {
                                        $('row:eq(' + index + ') c[r^="G"]', sheet).attr('s',
                                            textred2); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="G"]', sheet).attr('s',
                                            textgreen2); //VERDE
                                    }
                                }
                                //GUATEMALA
                                for (let index = 3; index <= 22; index++) {

                                    if (parseFloat($('row:eq(' + index + ') c[r^="L"]', sheet).text()) < 0) {
                                        $('row:eq(' + index + ') c[r^="L"]', sheet).attr('s',
                                            textred1); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="L"]', sheet).attr('s',
                                            textgreen1); //VERDE
                                    }
                                }
                                for (let index = 3; index <= 22; index++) {
                                    if (($('row:eq(' + index + ') c[r^="M"]', sheet).text() * 1 < 0)) {
                                        $('row:eq(' + index + ') c[r^="M"]', sheet).attr('s',
                                            textred2); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="M"]', sheet).attr('s',
                                            textgreen2); //VERDE
                                    }
                                }
                                //EL SALVADOR

                                for (let index = 3; index <= 22; index++) {

                                    if (parseFloat($('row:eq(' + index + ') c[r^="R"]', sheet).text()) < 0) {
                                        $('row:eq(' + index + ') c[r^="R"]', sheet).attr('s',
                                            textred1); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="R"]', sheet).attr('s',
                                            textgreen1); //VERDE
                                    }
                                }
                                for (let index = 3; index <= 22; index++) {
                                    if (($('row:eq(' + index + ') c[r^="S"]', sheet).text() * 1 < 0)) {
                                        $('row:eq(' + index + ') c[r^="S"]', sheet).attr('s',
                                            textred2); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="S"]', sheet).attr('s',
                                            textgreen2); //VERDE
                                    }
                                }
                                //COSTA RICA

                                for (let index = 3; index <= 22; index++) {

                                    if (parseFloat($('row:eq(' + index + ') c[r^="X"]', sheet).text()) < 0) {
                                        $('row:eq(' + index + ') c[r^="X"]', sheet).attr('s',
                                            textred1); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="X"]', sheet).attr('s',
                                            textgreen1); //VERDE
                                    }
                                }
                                for (let index = 3; index <= 22; index++) {
                                    if (($('row:eq(' + index + ') c[r^="Y"]', sheet).text() * 1 < 0)) {
                                        $('row:eq(' + index + ') c[r^="Y"]', sheet).attr('s',
                                            textred2); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="Y"]', sheet).attr('s',
                                            textgreen2); //VERDE
                                    }
                                }
                                //REP DOMINICANA

                                for (let index = 3; index <= 22; index++) {

                                    if (parseFloat($('row:eq(' + index + ') c[r^="AD"]', sheet).text()) < 0) {
                                        $('row:eq(' + index + ') c[r^="AD"]', sheet).attr('s',
                                            textred1); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="AD"]', sheet).attr('s',
                                            textgreen1); //VERDE
                                    }
                                }
                                for (let index = 3; index <= 22; index++) {
                                    if (($('row:eq(' + index + ') c[r^="AE"]', sheet).text() * 1 < 0)) {
                                        $('row:eq(' + index + ') c[r^="AE"]', sheet).attr('s',
                                            textred2); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="AE"]', sheet).attr('s',
                                            textgreen2); //VERDE
                                    }
                                }
                                //NICARAGUA

                                for (let index = 3; index <= 22; index++) {

                                    if (parseFloat($('row:eq(' + index + ') c[r^="AJ"]', sheet).text()) < 0) {
                                        $('row:eq(' + index + ') c[r^="AJ"]', sheet).attr('s',
                                            textred1); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="AJ"]', sheet).attr('s',
                                            textgreen1); //VERDE
                                    }
                                }
                                for (let index = 3; index <= 22; index++) {
                                    if (($('row:eq(' + index + ') c[r^="AK"]', sheet).text() * 1 < 0)) {
                                        $('row:eq(' + index + ') c[r^="AK"]', sheet).attr('s',
                                            textred2); //ROJO
                                    } else {
                                        $('row:eq(' + index + ') c[r^="AK"]', sheet).attr('s',
                                            textgreen2); //VERDE
                                    }
                                }
                                var tagName = sSh.getElementsByTagName('sz');
                                for (i = 0; i < tagName.length; i++) {
                                    tagName[i].setAttribute("val", "13")
                                }

                            }

                        }],
                        paging: false,
                    });
                }
            });



            $('#cbbCia').select2({});
            var urlComarc = '/API.LovablePHP/ZLO0001P/ListComarc/?usuario=' + usuario + '';
            var responseComarc = ajaxRequest(urlComarc);
            if (responseComarc.code == 200) {
                for (let i = 0; i < responseComarc.data.length; i++) {
                    if (responseComarc.data[i]['COMCOD'] != 1) {
                        $("#cbbCia").append(' <option value=' + responseComarc.data[i]['COMCOD'] + '>&nbsp;&nbsp;' +
                            responseComarc.data[i]['COMDES'] + '&nbsp;&nbsp;</option>');
                    }
                }
            }

         
            $("#daterangepicker").val(labelSelect);

            $("#cbbMarca, #cbbAno, #cbbMes").change(function () {
                $("#formFiltros").submit();
            });

            chargeTable();
            $("#cbbCia").change(function () {
                chargeTable();
            });



            //GRAFICAS
            //HONDURAS
            var chart = Highcharts.chart('containerHon', {
                chart: {
                    height: 600,
                    type: 'column'
                },
                lang: {
                    viewFullscreen: "Ver en pantalla completa",
                    exitFullscreen: "Salir de pantalla completa",
                    downloadJPEG: "Descargar imagen JPEG",
                    downloadPDF: "Descargar en PDF",
                },
                exporting: {
                    buttons: {
                        contextButton: {
                            menuItems: ["viewFullscreen", "separator", "downloadJPEG", "downloadPDF"]
                        }
                    },
                    enabled: true,
                    filename: 'Honduras-Comparativo Marcas',
                    sourceWidth: 1200,
                    sourceHeight: 800,
                },
                title: {
                    text: `HONDURAS<br><br> Año ${anofiltro} vs Año ${(anofiltro - 1)}`,
                    margin: 50
                },
                xAxis: {
                    categories: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo "'" . $rowMarcas['DESDES'] . "',";
                        }
                        ; ?>
                    ],
                    labels: {
                        x: -10
                    }
                },
                yAxis: {
                    allowDecimals: true,
                    title: {
                        text: ' '
                    },
                    tickInterval: 100000,
                    endOnTick: false,
                },
                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Año <?php echo $anofiltro; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALHON'] == 0) ? 0 : $rowMarcas['VALHON']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: -2,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                {
                    name: 'Año <?php echo $anofiltro - 1; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALHON2'] == 0) ? 0 : $rowMarcas['VALHON2']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: 5,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                ],
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            legend: {
                                align: 'center',
                                verticalAlign: 'bottom',
                                layout: 'horizontal'
                            },
                            yAxis: {
                                labels: {
                                    align: 'left',
                                    x: 0,
                                    y: -5
                                },
                                title: {
                                    text: null
                                }
                            },
                            subtitle: {
                                text: null
                            },
                            credits: {
                                enabled: false
                            }
                        }
                    }]
                }
            });
            //GUATEMALA
            var chart = Highcharts.chart('containerGua', {
                chart: {
                    height: 600,
                    type: 'column'
                },
                lang: {
                    viewFullscreen: "Ver en pantalla completa",
                    exitFullscreen: "Salir de pantalla completa",
                    downloadJPEG: "Descargar imagen JPEG",
                    downloadPDF: "Descargar en PDF",
                },
                exporting: {
                    buttons: {
                        contextButton: {
                            menuItems: ["viewFullscreen", "separator", "downloadJPEG", "downloadPDF"]
                        }
                    },
                    enabled: true,
                    filename: 'Guatemala-Comparativo Marcas',
                    sourceWidth: 1200,
                    sourceHeight: 800,
                },
                title: {
                    text: 'GUATEMALA<br><br> Año <?php echo $anofiltro; ?> vs Año <?php echo $anofiltro - 1; ?>',
                    margin: 50
                },
                xAxis: {
                    categories: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo "'" . $rowMarcas['DESDES'] . "',";
                        }
                        ; ?>
                    ],
                    labels: {
                        x: -10
                    }
                },
                yAxis: {
                    allowDecimals: true,
                    title: {
                        text: ' '
                    },
                    endOnTick: false,
                },
                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Año <?php echo $anofiltro; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALGUA'] == 0) ? 0 : $rowMarcas['VALGUA']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: -2,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                {
                    name: 'Año <?php echo $anofiltro - 1; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALGUA2'] == 0) ? 0 : $rowMarcas['VALGUA2']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: 5,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                ],
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            legend: {
                                align: 'center',
                                verticalAlign: 'bottom',
                                layout: 'horizontal'
                            },
                            yAxis: {
                                labels: {
                                    align: 'left',
                                    x: 0,
                                    y: -5
                                },
                                title: {
                                    text: null
                                }
                            },
                            subtitle: {
                                text: null
                            },
                            credits: {
                                enabled: false
                            }
                        }
                    }]
                }
            });
            //EL SALVADOR
            var chart = Highcharts.chart('containerSal', {
                chart: {
                    height: 600,
                    type: 'column'
                },
                lang: {
                    viewFullscreen: "Ver en pantalla completa",
                    exitFullscreen: "Salir de pantalla completa",
                    downloadJPEG: "Descargar imagen JPEG",
                    downloadPDF: "Descargar en PDF",
                },
                exporting: {
                    buttons: {
                        contextButton: {
                            menuItems: ["viewFullscreen", "separator", "downloadJPEG", "downloadPDF"]
                        }
                    },
                    enabled: true,
                    filename: 'ElSalvador-Comparativo Marcas',
                    sourceWidth: 1200,
                    sourceHeight: 800,
                },
                title: {
                    text: 'EL SALVADOR<br><br> Año <?php echo $anofiltro; ?> vs Año <?php echo $anofiltro - 1; ?>',
                    margin: 50
                },
                xAxis: {
                    categories: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo "'" . $rowMarcas['DESDES'] . "',";
                        }
                        ; ?>
                    ],
                    labels: {
                        x: -10
                    }
                },
                yAxis: {
                    allowDecimals: true,
                    title: {
                        text: ' '
                    },
                    endOnTick: false,
                },
                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Año <?php echo $anofiltro; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALSAL'] == 0) ? 0 : $rowMarcas['VALSAL']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: -2,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                {
                    name: 'Año <?php echo $anofiltro - 1; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALSAL2'] == 0) ? 0 : $rowMarcas['VALSAL2']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: 5,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                ],
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            legend: {
                                align: 'center',
                                verticalAlign: 'bottom',
                                layout: 'horizontal'
                            },
                            yAxis: {
                                labels: {
                                    align: 'left',
                                    x: 0,
                                    y: -5
                                },
                                title: {
                                    text: null
                                }
                            },
                            subtitle: {
                                text: null
                            },
                            credits: {
                                enabled: false
                            }
                        }
                    }]
                }
            });
            //COSTA RICA
            var chart = Highcharts.chart('containerCos', {
                chart: {
                    height: 600,
                    type: 'column'
                },
                lang: {
                    viewFullscreen: "Ver en pantalla completa",
                    exitFullscreen: "Salir de pantalla completa",
                    downloadJPEG: "Descargar imagen JPEG",
                    downloadPDF: "Descargar en PDF",
                },
                exporting: {
                    buttons: {
                        contextButton: {
                            menuItems: ["viewFullscreen", "separator", "downloadJPEG", "downloadPDF"]
                        }
                    },
                    enabled: true,
                    filename: 'CostaRica-Comparativo Marcas',
                    sourceWidth: 1200,
                    sourceHeight: 800,
                },
                title: {
                    text: 'COSTA RICA<br><br> Año <?php echo $anofiltro; ?> vs Año <?php echo $anofiltro - 1; ?>',
                    margin: 50
                },
                xAxis: {
                    categories: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo "'" . $rowMarcas['DESDES'] . "',";
                        }
                        ; ?>
                    ],
                    labels: {
                        x: -10
                    }
                },
                yAxis: {
                    allowDecimals: true,
                    title: {
                        text: ' '
                    },
                    endOnTick: false,
                },
                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Año <?php echo $anofiltro; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALCOS'] == 0) ? 0 : $rowMarcas['VALCOS']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: -2,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                {
                    name: 'Año <?php echo $anofiltro - 1; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALCOS2'] == 0) ? 0 : $rowMarcas['VALCOS2']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: 5,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                ],
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            legend: {
                                align: 'center',
                                verticalAlign: 'bottom',
                                layout: 'horizontal'
                            },
                            yAxis: {
                                labels: {
                                    align: 'left',
                                    x: 0,
                                    y: -5
                                },
                                title: {
                                    text: null
                                }
                            },
                            subtitle: {
                                text: null
                            },
                            credits: {
                                enabled: false
                            }
                        }
                    }]
                }
            });
            //NICARAGUA
            var chart = Highcharts.chart('containerNic', {
                chart: {
                    height: 600,
                    type: 'column'
                },
                lang: {
                    viewFullscreen: "Ver en pantalla completa",
                    exitFullscreen: "Salir de pantalla completa",
                    downloadJPEG: "Descargar imagen JPEG",
                    downloadPDF: "Descargar en PDF",
                },
                exporting: {
                    buttons: {
                        contextButton: {
                            menuItems: ["viewFullscreen", "separator", "downloadJPEG", "downloadPDF"]
                        }
                    },
                    enabled: true,
                    filename: 'Nicaragua-Comparativo Marcas',
                    sourceWidth: 1200,
                    sourceHeight: 800,
                },
                title: {
                    text: 'NICARAGUA<br><br> Año <?php echo $anofiltro; ?> vs Año <?php echo $anofiltro - 1; ?>',
                    margin: 50
                },
                xAxis: {
                    categories: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo "'" . $rowMarcas['DESDES'] . "',";
                        }
                        ; ?>
                    ],
                    labels: {
                        x: -10
                    }
                },
                yAxis: {
                    allowDecimals: true,
                    title: {
                        text: ' '
                    },
                    endOnTick: false,
                },
                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Año <?php echo $anofiltro; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALNIC'] == 0) ? 0 : $rowMarcas['VALNIC']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: -2,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                {
                    name: 'Año <?php echo $anofiltro - 1; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALNIC2'] == 0) ? 0 : $rowMarcas['VALNIC2']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: 5,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                ],
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            legend: {
                                align: 'center',
                                verticalAlign: 'bottom',
                                layout: 'horizontal'
                            },
                            yAxis: {
                                labels: {
                                    align: 'left',
                                    x: 0,
                                    y: -5
                                },
                                title: {
                                    text: null
                                }
                            },
                            subtitle: {
                                text: null
                            },
                            credits: {
                                enabled: false
                            }
                        }
                    }]
                }
            });
            //REP DOMINICANA
            var chart = Highcharts.chart('containerRep', {
                chart: {
                    height: 600,
                    type: 'column'
                },
                lang: {
                    viewFullscreen: "Ver en pantalla completa",
                    exitFullscreen: "Salir de pantalla completa",
                    downloadJPEG: "Descargar imagen JPEG",
                    downloadPDF: "Descargar en PDF",
                },
                exporting: {
                    buttons: {
                        contextButton: {
                            menuItems: ["viewFullscreen", "separator", "downloadJPEG", "downloadPDF"]
                        }
                    },
                    enabled: true,
                    filename: 'RepDominicana-Comparativo Marcas',
                    sourceWidth: 1200,
                    sourceHeight: 800,
                },
                title: {
                    text: 'REP. DOMINICANA<br><br> Año <?php echo $anofiltro; ?> vs Año <?php echo $anofiltro - 1; ?>',
                    margin: 50
                },
                xAxis: {
                    categories: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo "'" . $rowMarcas['DESDES'] . "',";
                        }
                        ; ?>
                    ],
                    labels: {
                        x: -10
                    }
                },
                yAxis: {
                    allowDecimals: true,
                    title: {
                        text: ' '
                    },
                    endOnTick: false,
                },
                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Año <?php echo $anofiltro; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALREP'] == 0) ? 0 : $rowMarcas['VALREP']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: -2,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                {
                    name: 'Año <?php echo $anofiltro - 1; ?>',
                    data: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo (($rowMarcas['VALREP2'] == 0) ? 0 : $rowMarcas['VALREP2']) . ",";
                        }
                        ; ?>
                    ],
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: 5,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                ],
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            legend: {
                                align: 'center',
                                verticalAlign: 'bottom',
                                layout: 'horizontal'
                            },
                            yAxis: {
                                labels: {
                                    align: 'left',
                                    x: 0,
                                    y: -5
                                },
                                title: {
                                    text: null
                                }
                            },
                            subtitle: {
                                text: null
                            },
                            credits: {
                                enabled: false
                            }
                        }
                    }]
                }
            });
            if (<?php echo $validator; ?> == true) {
                $("#grafica").addClass("d-none");
            }

        });

        function chargeTable() {
            var cias = $("#cbbCia").val();
            const lengthCia = cias.length;
            if (cias.length == 0) {
                //cias = [999];
                let usuario = '<?php echo $_SESSION["CODUSU"]; ?>';
                var urlComarc = '/API.LovablePHP/ZLO0001P/ListComarc/?usuario=' + usuario + '';
                var responseComarc = ajaxRequest(urlComarc);
                if (responseComarc.code == 200) {
                    if (responseComarc.data.length > 30) {
                        cias = [999];
                    } else {
                        for (let i = 0; i < responseComarc.data.length; i++) {
                            cias.push(responseComarc.data[i].COMCOD);
                        }
                    }
                }
                $("#cbbCia").val(cias).trigger('change');
            }
            if (cias.includes("999") && cias.length > 1) {
                cias = cias.filter(function (valor) {
                    return valor !== "999";
                });
                $("#cbbCia").val(cias).trigger('change');
            }
            const divTabla = $("#tablaTiendas");
            var ano2 = '<?php echo $ano2; ?>';
            var mesNum1 = '<?php echo $mesNum1; ?>';
            var mesNum2 = '<?php echo $mesNum2; ?>';
            var urlGet = "/API.LovablePHP/ZLO0003P/ListMarcasTiendas2/?ano=" + ano2 + "&mes=" + mesNum1 +
                "&mes2=" + mesNum2 + "&marca=" + cias + "";
            console.log(urlGet)
            var response = ajaxRequest(urlGet);
            var tiendasAno1 = [];
            var tiendasAno2 = [];
            if (response.code == 200) {
                var data = response.data;
                var rows = "";
                let totund1 = 0; let totund2 = 0;
                let totval1 = 0; let totval2 = 0;
                for (let i = 0; i < data.length; i++) {
                    ano1hon = (parseFloat(data[i]['HONVALANO1']) != 0) ? (parseFloat(data[i]['HONVALANO1'])) : 0;
                    ano2hon = (parseFloat(data[i]['HONVALANO2']) != 0) ? (parseFloat(data[i]['HONVALANO2'])) : 0;
                    can1hon = (parseFloat(data[i]['HONCANANO1']) != 0) ? (parseFloat(data[i]['HONCANANO1'])) : 0;
                    can2hon = (parseFloat(data[i]['HONCANANO2']) != 0) ? (parseFloat(data[i]['HONCANANO2'])) : 0;
                    varhon = ano1hon - ano2hon;
                    crehon = (ano1hon != 0 && ano2hon != 0) ? parseFloat(((ano1hon / ano2hon) - 1) * 100) : 0;
                    if (parseFloat(varhon) < 0) {
                        varhon = "<td class='fw-bold  text-danger text-end'>D." + varhon.toLocaleString('es-419', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }) + "</td>";
                    } else {
                        varhon = "<td class='fw-bold  text-success text-end'>D." + varhon.toLocaleString('es-419', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        }) + "</td>";
                    }
                    if (parseFloat(crehon) < 0) {
                        crehon = "<td class='fw-bold  text-danger text-end'>" + crehon.toLocaleString('es-419', {
                            maximumFractionDigits: 0
                        }) + "%</td>";
                    } else {
                        crehon = "<td class='fw-bold  text-success text-end'>" + crehon.toLocaleString('es-419', {
                            maximumFractionDigits: 0
                        }) + "%</td>";
                    }
                    rows += "<tr>";
                    rows += "<td>" + data[i].MARCA + "</td>";
                    rows += "<td class='text-start'>" + data[i].DESDES + "</td>";
                    rows += "<td class='text-end'>" + parseFloat(can1hon).toLocaleString('es-419') + "</td>";
                    rows += "<td class='text-end'>" + parseFloat(can2hon).toLocaleString('es-419', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }) + "</td>";
                    rows += "<td class='text-end'>D." + parseFloat(ano1hon).toLocaleString('es-419') + "</td>";
                    rows += "<td class='text-end'>D." + parseFloat(ano2hon).toLocaleString('es-419', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }) + "</td>";
                    rows += varhon;
                    rows += crehon;
                    rows += "</tr>";
                    tiendasAno1.push(parseFloat(ano1hon));
                    tiendasAno2.push(parseFloat(ano2hon));
                    totund1 += parseFloat(can1hon);
                    totund2 += parseFloat(can2hon);
                    totval1 += parseFloat(ano1hon);
                    totval2 += parseFloat(ano2hon);
                }
                rows += "<tr class='bg-secondary'>";
                rows += "<td></td>";
                rows += "<td class='text-start'>TOTAL FINAL</td>";
                rows += "<td class='text-end'>" + parseFloat(totund1).toLocaleString('es-419') + "</td>";
                rows += "<td class='text-end'>" + parseFloat(totund2).toLocaleString('es-419', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + "</td>";
                rows += "<td class='text-end'>D." + parseFloat(totval1).toLocaleString('es-419') + "</td>";
                rows += "<td class='text-end'>D." + parseFloat(totval2).toLocaleString('es-419', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + "</td>";
                varhon = totval1 - totval2;
                crehon = (totval1 != 0 && totval2 != 0) ? parseFloat(((totval1 / totval2) - 1) * 100) : 0;
                if (parseFloat(varhon) < 0) {
                    varhon = "<td class='fw-bold  text-danger text-end'>D." + varhon.toLocaleString('es-419', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }) + "</td>";
                } else {
                    varhon = "<td class='fw-bold  text-success text-end'>D." + varhon.toLocaleString('es-419', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }) + "</td>";
                }
                if (parseFloat(crehon) < 0) {
                    crehon = "<td class='fw-bold  text-danger text-end'>" + crehon.toLocaleString('es-419', {
                        maximumFractionDigits: 0
                    }) + "%</td>";
                } else {
                    crehon = "<td class='fw-bold  text-success text-end'>" + crehon.toLocaleString('es-419', {
                        maximumFractionDigits: 0
                    }) + "%</td>";
                }
                rows += varhon;
                rows += crehon;
                rows += "</tr>";

            }
            divTabla.empty();
            divTabla.append(`<div>
                            <div class="col-12 col-lg-12">
                                    <figure class="highcharts-figure">
                                        <div id="containerMarcas"></div>
                                </figure>
                            </div>
                        </div>
                            <div class="col-12">
                            <div class="table-responsive">
                            <table id="myTableTiendas"  class="table stripe table-hover mt-5" style="width:100%">
                                <thead>
                                    <tr>
                                    <th>ID</th>
                                    <th class="text-start responsive-font-example">Marcas</th>
                                    <th class="text-end responsive-font-example">Unidades Año <?php echo $ano2; ?></th>
                                    <th class="text-end responsive-font-example">Unidades Año <?php echo $ano2 - 1; ?></th>
                                    <th class="responsive-font-example text-end">Valor Año <?php echo $ano2; ?></th>
                                    <th class="responsive-font-example text-end">Valor Año <?php echo $ano2 - 1; ?></th>
                                    <th class="responsive-font-example text-end">Variación</th>
                                    <th class="responsive-font-example text-end">Crecimiento</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyTiendas">

                                </tbody>
                            </table>
                            </div>
                            </div>`);
            $("#tbodyTiendas").append(rows);
            var table6 = $('#myTableTiendas').DataTable({
                autoWidth: false,
                stateSave: true,
                "ordering": false,
                "pageLength": 100,
                "language": {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json',
                },
                "columnDefs": [{
                    target: 0,
                    visible: false,
                    searchable: true,
                },],
                dom: 'Bfrtip',
                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fa-solid fa-file-excel"></i> <b >Enviar a Excel</b>',
                    className: "btn btn-success text-light fs-6 ",
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5, 6, 7]
                    },
                    title: 'ReporteMarcasxTiendas',
                    messageTop: 'TIENDAS: ' + $('#cbbCia').find(":selected").text(),
                    customizeData: function (data) {
                        data.body.forEach(function (row, index) {
                            if (row[3] && row[3].startsWith('D.')) {
                                row[3] = row[3].substring(2);
                            }
                            if (row[4] && row[4].startsWith('D.')) {
                                row[4] = row[4].substring(2);
                            }
                            if (row[5] && row[5].startsWith('D.')) {
                                row[5] = row[5].substring(2);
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
                        sSh.childNodes[0].childNodes[5].innerHTML += s1 + s2 + s3 + s4 + s5 + s6 + s7 +
                            s8;

                        var fourDecPlaces = lastXfIndex + 1;
                        var greyBoldCentered = lastXfIndex + 2;
                        var twoDecPlacesBold = lastXfIndex + 3;
                        var greyBoldWrapText = lastXfIndex + 4;
                        var textred1 = lastXfIndex + 5;
                        var textgreen1 = lastXfIndex + 6;
                        var textred2 = lastXfIndex + 7;
                        var textgreen2 = lastXfIndex + 8;

                        $('c[r=A1] t', sheet).text('COMPARATIVO VENTAS TODAS LAS MARCAS POR TIENDAS ' +
                            '<?php echo $labelSelect; ?>');
                        $('row:eq(0) c', sheet).attr('s', greyBoldCentered);
                        $('row:eq(1) c', sheet).attr('s', 7);
                        for (let index = 3; index <= 40; index++) {

                            if (($('row:eq(' + index + ') c[r^="G"]', sheet).text() * 1 < 0)) {
                                $('row:eq(' + index + ') c[r^="G"]', sheet).attr('s', textred2); //ROJO
                            } else {
                                $('row:eq(' + index + ') c[r^="G"]', sheet).attr('s',
                                    textgreen2); //VERDE
                            }
                        }
                        for (let index = 3; index <= 40; index++) {

                            if (parseFloat($('row:eq(' + index + ') c[r^="F"]', sheet).text()) < 0) {
                                $('row:eq(' + index + ') c[r^="F"]', sheet).attr('s', textred1); //ROJO
                            } else {
                                $('row:eq(' + index + ') c[r^="F"]', sheet).attr('s',
                                    textgreen1); //VERDE
                            }
                        }

                        var tagName = sSh.getElementsByTagName('sz');
                        for (i = 0; i < tagName.length; i++) {
                            tagName[i].setAttribute("val", "13");
                        }


                    }

                }]
            });

            //TODAS LAS MARCAS
            var chart = Highcharts.chart('containerMarcas', {
                chart: {
                    height: 600,
                    type: 'column'
                },
                lang: {
                    viewFullscreen: "Ver en pantalla completa",
                    exitFullscreen: "Salir de pantalla completa",
                    downloadJPEG: "Descargar imagen JPEG",
                    downloadPDF: "Descargar en PDF",
                },
                exporting: {
                    buttons: {
                        contextButton: {
                            menuItems: ["viewFullscreen", "separator", "downloadJPEG", "downloadPDF"]
                        }
                    },
                    enabled: true,
                    filename: 'Tiendas-Comparativo Marcas',
                    sourceWidth: 1200,
                    sourceHeight: 800,
                },
                title: {
                    text: '<span style="font-size:16px;">' + $('#cbbCia').find(":selected").text() +
                        '<span><br><br> Año <?php echo $anofiltro; ?> vs Año <?php echo $anofiltro - 1; ?>',
                    margin: 50
                },
                xAxis: {
                    categories: [
                        <?php foreach ($registrosMarcas as $rowMarcas) {
                            echo "'" . $rowMarcas['DESDES'] . "',";
                        }
                        ; ?>
                    ],
                    labels: {
                        x: -10
                    }
                },
                yAxis: {
                    allowDecimals: true,
                    title: {
                        text: ' '
                    },
                    tickInterval: 100000,
                    endOnTick: false,
                },
                credits: {
                    enabled: false
                },
                series: [{
                    name: 'Año <?php echo $anofiltro; ?>',
                    data: tiendasAno1,
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: -2,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                {
                    name: 'Año <?php echo $anofiltro - 1; ?>',
                    data: tiendasAno2,
                    dataLabels: [{
                        align: "center",
                        inside: false,
                        rotation: 290,
                        y: -25,
                        x: 5,
                        enabled: true,
                        borderColor: "",
                        style: {
                            fontSize: "12px",
                            fontWeight: 'bold',
                            fontFamily: "Arial",
                            textShadow: false
                        }
                    }],
                },
                ],
                responsive: {
                    rules: [{
                        condition: {
                            maxWidth: 500
                        },
                        chartOptions: {
                            legend: {
                                align: 'center',
                                verticalAlign: 'bottom',
                                layout: 'horizontal'
                            },
                            yAxis: {
                                labels: {
                                    align: 'left',
                                    x: 0,
                                    y: -5
                                },
                                title: {
                                    text: null
                                }
                            },
                            subtitle: {
                                text: null
                            },
                            credits: {
                                enabled: false
                            }
                        }
                    }]
                }
            });
        }
    