<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

require 'vendor/autoload.php';
class ZLO0017PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $anio, string $paises, string $tiendas): void
    {
        $paises = "";
        if ($tiendas != "") {
            $tiendas = explode(",", $tiendas);
            for ($i = 0; $i < count($tiendas); $i++) {
                if ($i == (count($tiendas) - 1)) {
                    $paises .= "'" . $tiendas[$i] . "'";
                } else {
                    $paises .= "'" . $tiendas[$i] . "',";
                }
            }
        }

        switch ($request) {
            case "PaisesR":
                echo json_encode($this->listPaisesRegistros($anio, $paises));
                break;
            case "PaisesT":
                echo json_encode($this->listPaisesTransacciones($anio, $paises));
                break;
            case "PaisesPT":
                echo json_encode($this->listPaisesTransaccionesPor($anio, $paises));
                break;
            case "PaisesTC":
                echo json_encode($this->listPaisesTickets($anio, $paises));
                break;
            case "PaisesD":
                echo json_encode($this->listPaisesDesglose($anio, $paises));
                break;

            case "Export":
                echo json_encode($this->exportExcel($anio, $paises));
                break;

            case "PaisesTiendas":
                echo json_encode($this->listPaisesTiendas($paises));
                break;
            case "PaisesRB":
                echo json_encode($this->listPaisesRegistrosB($anio, $paises));
                break;
            case "PaisesTB":
                echo json_encode($this->listPaisesTransaccionesB($anio, $paises));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function listPaisesRegistros(string $anio, string $tiendas): array
    {
        $sql = "SELECT  CODPAI, ANOPRO, MESPRO, TOTCLI, CLIVIE, CLINUE,TOTMES,
        CLIVIP, CLINOR,ACULEA,ACUVIP,ACUNOR FROM LBPRDDAT/LO2288
        WHERE ANOPRO=$anio AND CODPAI IN($tiendas)  ORDER BY ANOPRO, MESPRO,CODPAI";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CLIVIE'] = (int) $row['CLIVIE'];
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "SQL" => $sql, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "SQL" => $sql, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listPaisesTransacciones(string $anio, string $tiendas): array
    {
        $sql = "SELECT CODPAI, ANOPRO, MESPRO, TRANUE, TRAVIE,TOTLEA,
        TRAVIP,TRANOR, TOTTRA,TACULE,TACUVI,TACUNO, PORLEA,PORVIP,PORNOR FROM LBPRDDAT/LO2288 WHERE
        ANOPRO=$anio AND CODPAI IN($tiendas) ORDER BY ANOPRO, MESPRO,CODPAI";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listPaisesTransaccionesPor(string $anio, string $tiendas): array
    {
        $sql = "SELECT CODPAI, ANOPRO, MESPRO, PORCE6, PORCE7, PORCE8, PORCE9,
        PORCE0,TRAVIP, TRANOR,TOTTRA FROM LBPRDDAT/LO2288 WHERE ANOPRO=$anio AND CODPAI IN($tiendas)
         ORDER BY ANOPRO,MESPRO,CODPAI";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listPaisesDesglose(string $anio, string $tiendas): array
    {
        $sql = "SELECT CODPAI, ANOPRO, MESPRO, TOTCLI, MAILTE, PORCE3, EMAIL,
        PORCE4, TELEFO, PORCE5 FROM LBPRDDAT/LO2288 WHERE ANOPRO=$anio AND CODPAI IN($tiendas) ORDER
        BY ANOPRO, MESPRO,CODPAI";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listPaisesTickets(string $anio, string $tiendas): array
    {
        $sql = "SELECT CODPAI, ANOPRO, MESPRO, PORVLE, PORVVI,PORVNO, PORVTO,VALLEA,VALVIP,VALNOR,VALTOT FROM
        LBPRDDAT/LO2288 WHERE ANOPRO=$anio AND CODPAI IN($tiendas) ORDER BY ANOPRO, MESPRO,CODPAI";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function exportExcel(string $anio, string $tiendas)
    {
        //PROMEDIOS TRANSACCIONES
        $prolea = 0;
        $provip = 0;
        $pronor = 0;

        $tralea = 0;
        $travip = 0;
        $tranor = 0;
        //TRANSACCIONES
        $totaltransacciones = 0;
        $tranue = 0;
        $travie = 0;
        //CONTACTO
        $contotal = 0;
        $conmailte = 0;
        $contelefono = 0;
        $conemail = 0;
        $ciasLbl = array(1 => 'HONDURAS', 3 => 'GUATEMALA', 4 => 'EL SALVADOR', 5 => 'COSTA RICA', 6 => 'NICARAGUA', 19 => 'REP DOMINICANA');
        $ciasId = explode(",", str_replace("'", "", $tiendas));
        $cias = [];
        for ($i = 0; $i < count($ciasId); $i++) {
            $ciasId[$i] = intval($ciasId[$i]);
            array_push($cias, $ciasLbl[$ciasId[$i]]);
        }
        $ciasLength = count($cias);
        $limit = 12 * $ciasLength;
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $meses = ['ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE', 'TOTAL'];
        $columnaInicial = 2;
        $sheet->setCellValue('A1', 'METRICAS PROGRAMA DE LEALTAD - PAISES');
        $sheet->mergeCells('A1:A2');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('000000');
        //$sheet->getStyle('A2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('000000');
        $sheet->getStyle('A1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getColumnDimensionByColumn('1')->setAutoSize(true);
        foreach ($meses as $indice => $mes) {
            $columnaActual = $indice * $ciasLength + 2;
            $cellCoordinate = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnaActual) . '1';
            $cellCoordinate2 = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnaActual) . '2';
            $sheet->getStyle($cellCoordinate)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');
            $sheet->getStyle($cellCoordinate2)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');
            $posicion = (array_search($mes, $meses)) + 1;
            if ($posicion % 2 == 0) {
                $sheet->getStyle($cellCoordinate)->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);
                $sheet->getStyle('1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('F2F2F2');
            }
            $columnaActual = $columnaInicial + ($indice * $ciasLength);
            $sheet->getStyle('1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('1')->getFont('Candara')->setSize(18)->setName('Candara');
            if ($mes == 'TOTAL') {
                $sheet->setCellValueByColumnAndRow($columnaActual, 2, '‎ TOTALES ‎');
            } else {
                $sheet->setCellValueByColumnAndRow($columnaActual, 1, $mes);
                if ($ciasLength > 1) {
                    $primeraCelda = Coordinate::stringFromColumnIndex($columnaActual) . '1';
                    $ultimaCelda = Coordinate::stringFromColumnIndex($columnaActual + $ciasLength - 1) . '1';
                    $sheet->mergeCells($primeraCelda . ':' . $ultimaCelda);
                }
            }
        }
        $sheet->getStyle('A1')->getFont('Candara')->setSize(13)->setName('Candara');
        for ($j = 0; $j < 12; $j++) {
            for ($i = 0; $i < $ciasLength; $i++) {
                $cellPosition = $i + $j * $ciasLength + 2;
                $sheet->setCellValueByColumnAndRow($cellPosition, 2, $cias[$i]);
                $sheet->getStyle($cellPosition)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getColumnDimensionByColumn($cellPosition)->setAutoSize(true);
                $sheet->getStyle($cellPosition)->getFont('Candara')->setSize(12)->setName('Candara');
                $cellCoordinate = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cellPosition) . '2';
                if ($cias[$i] == "TOTAL") {
                    $sheet->getStyle($cellCoordinate)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB(Color::COLOR_BLACK);
                    $sheet->getStyle($cellCoordinate)->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
                } else {
                    $sheet->getStyle($cellCoordinate)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('F2F2F2');
                }
            }
        }
        $cellPosition = 12 * $ciasLength + 2;
        $sheet->getColumnDimensionByColumn($cellPosition)->setAutoSize(true);
        $LastCell = $sheet->getHighestColumn(2);
        $sheet->getStyle($LastCell . '2')->getFont('Candara')->setSize(16)->setName('Candara');
        $sheet->getStyle($LastCell . '2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($LastCell . '2')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        //$sheet->getStyle('A1:' . $LastCell . '2')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        /*MODULO REGISTROS*/
        $sheet->setCellValue('A3', 'REGISTROS');
        $sheet->getStyle('A3')->getFont('Candara')->setSize(14)->setName('Candara');
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        $sheet->getStyle('A3')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getColumnDimensionByColumn('1')->setAutoSize(true);
        $sheet->mergeCells('B3:' . $LastCell . '3');
        $sheet->getStyle('B3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        /*TITULOS*/
        $arrayRegistros = [
            'PROGRAMAS LEALTAD NUEVOS',
            'ACTUALIZADOS A PROGRAMA LEALTAD',
            'TOTAL DE CLIENTES EN EL PROGRAMA DE LEALTAD',
            'CLIENTES VIP',
            'CLIENTES NORMALES',
            'TOTAL REGISTROS DEL MES',
            'ACUMULADOS PROGRAMA LEALTAD',
            'ACUMULADOS VIP',
            'ACUMULADOS NORMALES'
        ];
        $backgroundColor = ['#F4E8FF', '#F4E8FF', '#F4E8FF', '#EED4FF', '#EED4FF', '#EED4FF', '#E8C1FF', '#E8C1FF', '#E8C1FF'];
        for ($i = 0; $i < count($arrayRegistros); $i++) {
            $index = $i + 4;
            $sheet->setCellValue('A' . $index, $arrayRegistros[$i]);
            $sheet->getStyle('A' . $index)->getFont('Candara')->setSize(11)->setName('Candara');
            $sheet->getStyle('A' . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
            $sheet->getStyle('A' . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }
        $response = $this->listPaisesRegistros($anio, $tiendas);
        $dataRegistros = $response['data'];
        $datosRow1 = [];
        $datosRow2 = [];
        $datosRow3 = [];
        $datosRow4 = [];
        $datosRow5 = [];
        $datosRow6 = [];
        $datosRow7 = [];
        $datosRow8 = [];
        $datosRow9 = [];
        for ($m = 1; $m <= 12; $m++) {
            $datosRow1[$m] = [];
            $datosRow2[$m] = [];
            $datosRow3[$m] = [];
            $datosRow4[$m] = [];
            $datosRow5[$m] = [];
            $datosRow6[$m] = [];
            $datosRow7[$m] = [];
            $datosRow8[$m] = [];
            $datosRow9[$m] = [];
            foreach ($ciasId as $indice => $tienda) {
                $datosRow1[$m][$tienda] = 0;
                $datosRow2[$m][$tienda] = 0;
                $datosRow3[$m][$tienda] = 0;
                $datosRow4[$m][$tienda] = 0;
                $datosRow5[$m][$tienda] = 0;
                $datosRow6[$m][$tienda] = 0;
                $datosRow7[$m][$tienda] = 0;
                $datosRow8[$m][$tienda] = 0;
                $datosRow9[$m][$tienda] = 0;
            }
        }
        $month = 1;
        $currentM = null;
        foreach ($dataRegistros as $indice => $row) {
            $datosRow1[$row['MESPRO']][$row['CODPAI']] = $row['CLINUE'];
            $datosRow2[$row['MESPRO']][$row['CODPAI']] = $row['CLIVIE'];
            $datosRow3[$row['MESPRO']][$row['CODPAI']] = $row['TOTCLI'];
            $datosRow4[$row['MESPRO']][$row['CODPAI']] = $row['CLIVIP'];
            $datosRow5[$row['MESPRO']][$row['CODPAI']] = $row['CLINOR'];
            $datosRow6[$row['MESPRO']][$row['CODPAI']] = $row['TOTMES'];
            $datosRow7[$row['MESPRO']][$row['CODPAI']] = $row['ACULEA'];
            $datosRow8[$row['MESPRO']][$row['CODPAI']] = $row['ACUVIP'];
            $datosRow9[$row['MESPRO']][$row['CODPAI']] = $row['ACUNOR'];
        }
        for ($i = 0; $i < count($arrayRegistros); $i++) {
            $index = $i + 4;
            $totalRow = 0;
            $columna = 'B';
            switch ($index) {
                case 4:
                    foreach ($datosRow1 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 5:
                    foreach ($datosRow2 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 6:
                    foreach ($datosRow3 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                    $prolea = $totalRow;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 7:
                    foreach ($datosRow4 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                    $provip = $totalRow;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 8:
                    foreach ($datosRow5 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                    $pronor = $totalRow;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 9:
                    foreach ($datosRow6 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 10:
                    foreach ($datosRow7 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                            if ($row[$ciasId[0]] != 0) {
                                $totalRow = $this->acumularFila($row, $ciasId);
                            }

                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 11:
                    foreach ($datosRow8 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                            if ($row[$ciasId[0]] != 0) {
                                $totalRow = $this->acumularFila($row, $ciasId);
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 12:
                    foreach ($datosRow9 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                            if ($row[$ciasId[0]] != 0) {
                                $totalRow = $this->acumularFila($row, $ciasId);
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                default:
                    # code...
                    break;
            }
        }
        /*MODULO TRANSACCIONES*/
        $sheet->setCellValue('A13', 'TRANSACCIONES');
        $sheet->getStyle('A13')->getFont('Candara')->setSize(14)->setName('Candara');
        $sheet->getStyle('A13')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A13')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        $sheet->getStyle('A13')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getColumnDimensionByColumn('1')->setAutoSize(true);
        $sheet->mergeCells('B13:' . $LastCell . '13');
        $sheet->getStyle('B13')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        /*TITULOS*/
        $arrayTransacciones = [
            'PROGRAMAS LEALTAD NUEVOS',
            'ACTUALIZADOS A PROGRAMA LEALTAD',
            'TOTAL DE TRANSACCIONES DE PROGRAMA LEALTAD',
            'TOTAL DE TRANSACCIONES DE CLIENTES VIP',
            'TOTAL DE TRANSACCIONES DE CLIENTES NORMALES',
            'TOTAL DE TRANSACCIONES DEL MES',
            'PROMEDIO DE TRANSACCIONES DE PROGRAMA LEALTAD',
            'PROMEDIO DE TRANSACCIONES DE CLIENTES VIP',
            'PROMEDIO DE TRANSACCIONES DE CLIENTES NORMALES',
            'ACUMULADOS PROGRAMA LEALTAD',
            'ACUMULADOS VIP',
            'ACUMULADOS NORMALES'
        ];
        $backgroundColor = ['#DAEFFB', '#DAEFFB', '#DAEFFB', '#BFECE0', '#BFECE0', '#BFECE0', '#BFECE0', '#ADEAAE', '#ADEAAE', '#9BE88C', '#9BE88C', '#9BE88C'];
        for ($i = 0; $i < count($arrayTransacciones); $i++) {
            $index = $i + 14;
            $sheet->setCellValue('A' . $index, $arrayTransacciones[$i]);
            $sheet->getStyle('A' . $index)->getFont('Candara')->setSize(11)->setName('Candara');
            $sheet->getStyle('A' . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
            $sheet->getStyle('A' . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        }
        $response = $this->listPaisesTransacciones($anio, $tiendas);
        $dataRegistros = $response['data'];
        $datosRow1 = [];
        $datosRow2 = [];
        $datosRow3 = [];
        $datosRow4 = [];
        $datosRow5 = [];
        $datosRow6 = [];
        $datosRow7 = [];
        $datosRow8 = [];
        $datosRow9 = [];
        $datosRow10 = [];
        $datosRow11 = [];
        $datosRow12 = [];
        for ($m = 1; $m <= 12; $m++) {
            $datosRow1[$m] = [];
            $datosRow2[$m] = [];
            $datosRow3[$m] = [];
            $datosRow4[$m] = [];
            $datosRow5[$m] = [];
            $datosRow6[$m] = [];
            $datosRow7[$m] = [];
            $datosRow8[$m] = [];
            $datosRow9[$m] = [];
            $datosRow10[$m] = [];
            $datosRow11[$m] = [];
            $datosRow12[$m] = [];
            foreach ($ciasId as $indice => $pais) {
                $datosRow1[$m][$pais] = 0;
                $datosRow2[$m][$pais] = 0;
                $datosRow3[$m][$pais] = 0;
                $datosRow4[$m][$pais] = 0;
                $datosRow5[$m][$pais] = 0;
                $datosRow6[$m][$pais] = 0;
                $datosRow7[$m][$pais] = 0;
                $datosRow8[$m][$pais] = 0;
                $datosRow9[$m][$pais] = 0;
                $datosRow10[$m][$pais] = 0;
                $datosRow11[$m][$pais] = 0;
                $datosRow12[$m][$pais] = 0;
            }
        }
        $month = 1;
        $currentM = null;
        foreach ($dataRegistros as $indice => $row) {
            $datosRow1[$row['MESPRO']][$row['CODPAI']] = $row['TRANUE'];
            $datosRow2[$row['MESPRO']][$row['CODPAI']] = $row['TRAVIE'];
            $datosRow3[$row['MESPRO']][$row['CODPAI']] = $row['TOTLEA'];
            $datosRow4[$row['MESPRO']][$row['CODPAI']] = $row['TRAVIP'];
            $datosRow5[$row['MESPRO']][$row['CODPAI']] = $row['TRANOR'];
            $datosRow6[$row['MESPRO']][$row['CODPAI']] = $row['TOTTRA'];
            $datosRow7[$row['MESPRO']][$row['CODPAI']] = $row['PORLEA'];
            $datosRow8[$row['MESPRO']][$row['CODPAI']] = $row['PORVIP'];
            $datosRow9[$row['MESPRO']][$row['CODPAI']] = $row['PORNOR'];
            $datosRow10[$row['MESPRO']][$row['CODPAI']] = $row['TACULE'];
            $datosRow11[$row['MESPRO']][$row['CODPAI']] = $row['TACUVI'];
            $datosRow12[$row['MESPRO']][$row['CODPAI']] = $row['TACUNO'];
        }
        for ($i = 0; $i < count($arrayTransacciones); $i++) {
            $index = $i + 14;
            $totalRow = 0;
            $columna = 'B';
            switch ($index) {
                case 14:
                    foreach ($datosRow1 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                    $tranue += $valor;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 15:
                    foreach ($datosRow2 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                    $travie += $valor;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 16:
                    foreach ($datosRow3 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                    $tralea = $totalRow;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 17:
                    foreach ($datosRow4 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                    $travip = $totalRow;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 18:
                    foreach ($datosRow5 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                    $tranor = $totalRow;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 19:
                    foreach ($datosRow6 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                    $totaltransacciones = $totalRow;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 20:
                    foreach ($datosRow7 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, ((float) $valor) / 100);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow = 0;
                                    if ($prolea != 0) {
                                        $totalRow = floatval($tralea / $prolea) / 100;
                                    }
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 21:
                    foreach ($datosRow8 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, ((float) $valor) / 100);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow = 0;
                                    if ($provip != 0) {
                                        $totalRow = floatval($travip / $provip) / 100;
                                    }
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 22:
                    foreach ($datosRow9 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, ((float) $valor) / 100);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow = 0;
                                    if ($pronor != 0) {
                                        $totalRow = floatval($tranor / $pronor) / 100;
                                    }
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 23:
                    foreach ($datosRow10 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                            if ($row[$ciasId[0]] != 0) {
                                $totalRow = $this->acumularFila($row, $ciasId);
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 24:
                    foreach ($datosRow11 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                            if ($row[$ciasId[0]] != 0) {
                                $totalRow = $this->acumularFila($row, $ciasId);
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 25:
                    foreach ($datosRow12 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                            if ($row[$ciasId[0]] != 0) {
                                $totalRow = $this->acumularFila($row, $ciasId);
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                default:
                    # code...
                    break;
            }
        }
        /*MODULO PORCENTAJE DE TRANSACCIONES*/
        $sheet->setCellValue('A26', 'PORCENTAJE DE TRANSACCIONES');
        $sheet->getStyle('A26')->getFont('Candara')->setSize(14)->setName('Candara');
        $sheet->getStyle('A26')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A26')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        $sheet->getStyle('A26')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getColumnDimensionByColumn('1')->setAutoSize(true);
        $sheet->mergeCells('B26:' . $LastCell . '26');
        $sheet->getStyle('B26')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        /*TITULOS*/
        $arrayPorTransacciones = [
            '% DE TRANSACCIONES CON NUEVOS REGISTROS VS TOTAL DE TRANSACCIONES',
            '% DE TRANSACCIONES CON ACTUALIZACION  DE DATOS VS TOTAL DE TRANSACCIONES',
            '% DE TRANSACCIONES DE PROGRAMA LEALTAD',
            '% DE TRANSACCIONES DE CLIENTES VIP',
            '% DE TRANSACCIONES DE CLIENTES NORMALES'
        ];
        $backgroundColor = ['#FBFFCC', '#FAFF99', '#F9FF66', '#F8FF33', '#F7FF00'];
        for ($i = 0; $i < count($arrayPorTransacciones); $i++) {
            $index = $i + 27;
            $sheet->setCellValue('A' . $index, $arrayPorTransacciones[$i]);
            $sheet->getStyle('A' . $index)->getFont('Candara')->setSize(11)->setName('Candara');
            $sheet->getStyle('A' . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
            $sheet->getStyle('A' . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }
        $response = $this->listPaisesTransaccionesPor($anio, $tiendas);
        $dataRegistros = $response['data'];
        $datosRow1 = [];
        $datosRow2 = [];
        $datosRow3 = [];
        $datosRow4 = [];
        $datosRow5 = [];
        for ($m = 1; $m <= 12; $m++) {
            $datosRow1[$m] = [];
            $datosRow2[$m] = [];
            $datosRow3[$m] = [];
            $datosRow4[$m] = [];
            $datosRow5[$m] = [];
            foreach ($ciasId as $indice => $pais) {
                $datosRow1[$m][$pais] = 0;
                $datosRow2[$m][$pais] = 0;
                $datosRow3[$m][$pais] = 0;
                $datosRow4[$m][$pais] = 0;
                $datosRow5[$m][$pais] = 0;
            }
        }
        foreach ($dataRegistros as $indice => $row) {
            $datosRow1[$row['MESPRO']][$row['CODPAI']] = $row['PORCE6'];
            $datosRow2[$row['MESPRO']][$row['CODPAI']] = $row['PORCE7'];
            $datosRow3[$row['MESPRO']][$row['CODPAI']] = $row['PORCE8'];
            $datosRow4[$row['MESPRO']][$row['CODPAI']] = (floatval($row['TRAVIP']) / floatval($row['TOTTRA'])) * 100;
            $datosRow5[$row['MESPRO']][$row['CODPAI']] = (floatval($row['TRANOR']) / floatval($row['TOTTRA'])) * 100;
        }
        for ($i = 0; $i < count($arrayPorTransacciones); $i++) {
            $index = $i + 27;
            $columna = 'B';
            switch ($index) {
                case 27:
                    foreach ($datosRow1 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, ((float) $valor) / 100);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow = 0;
                                    if ($totaltransacciones != 0) {
                                        $totalRow = floatval($tranue / $totaltransacciones);
                                    }
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 28:
                    foreach ($datosRow2 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, ((float) $valor) / 100);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow = 0;
                                    if ($totaltransacciones != 0) {
                                        $totalRow = floatval($travie / $totaltransacciones);
                                    }
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 29:
                    foreach ($datosRow3 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, ((float) $valor) / 100);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow = 0;
                                    if ($totaltransacciones != 0) {
                                        $totalRow = floatval($tralea / $totaltransacciones);
                                    }
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 30:
                    foreach ($datosRow4 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, ((float) $valor) / 100);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow = 0;
                                    if ($totaltransacciones != 0) {
                                        $suma = floatval($travip);
                                        $totalRow = floatval($suma / $totaltransacciones);
                                    }
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 31:
                    foreach ($datosRow5 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, ((float) $valor) / 100);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow = 0;
                                    if ($totaltransacciones != 0) {
                                        $suma = floatval($tranor);
                                        $totalRow = floatval($suma / $totaltransacciones);
                                    }
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                default:
                    # code...
                    break;
            }
        }
        /*MODULO DESGLOSE*/
        $sheet->setCellValue('A32', 'DESGLOSE DEL TIPO DE INFORMACIÓN QUE EL CLIENTE PROPORCIONA');
        $sheet->getStyle('A32')->getFont('Candara')->setSize(14)->setName('Candara');
        $sheet->getStyle('A32')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A32')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        $sheet->getStyle('A32')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getColumnDimensionByColumn('1')->setAutoSize(true);
        $sheet->mergeCells('B32:' . $LastCell . '32');
        $sheet->getStyle('B32')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        /*TITULOS*/
        $arrayDesglose = [
            'TOTAL QUE INGRESARON O MODIFICARON DATOS EN EL MES',
            'CANTIDAD DE CLIENTES QUE BRINDARON AMBOS:  TELEFONO Y CORREO',
            '% DE CLIENTES QUE BRINDARON AMBOS: TELEFONO Y CORREO',
            'CANTIDAD DE CLIENTES QUE BRINDARON SOLO TELEFONO',
            '% DE CLIENTES QUE BRINDARON SOLO TELEFONO',
            'CANTIDAD DE CLIENTES QUE BRINDARON SOLO CORREO',
            '% DE CLIENTES QUE BRINDARON SOLO CORREO'
        ];
        $backgroundColor = ['#D4E5FF', '#C3E2FF', '#B2DFFF', '#A1DCFF', '#90D9FF', '#7FD6FF', '#6ED3FF'];
        for ($i = 0; $i < count($arrayDesglose); $i++) {
            $index = $i + 33;
            $sheet->setCellValue('A' . $index, $arrayDesglose[$i]);
            $sheet->getStyle('A' . $index)->getFont('Candara')->setSize(11)->setName('Candara');
            $sheet->getStyle('A' . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
            $sheet->getStyle('A' . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }
        $response = $this->listPaisesDesglose($anio, $tiendas);
        $dataRegistros = $response['data'];
        $datosRow1 = [];
        $datosRow2 = [];
        $datosRow3 = [];
        $datosRow4 = [];
        $datosRow5 = [];
        $datosRow6 = [];
        $datosRow7 = [];
        for ($m = 1; $m <= 12; $m++) {
            $datosRow1[$m] = [];
            $datosRow2[$m] = [];
            $datosRow3[$m] = [];
            $datosRow4[$m] = [];
            $datosRow5[$m] = [];
            $datosRow6[$m] = [];
            $datosRow7[$m] = [];
            foreach ($ciasId as $indice => $pais) {
                $datosRow1[$m][$pais] = 0;
                $datosRow2[$m][$pais] = 0;
                $datosRow3[$m][$pais] = 0;
                $datosRow4[$m][$pais] = 0;
                $datosRow5[$m][$pais] = 0;
                $datosRow6[$m][$pais] = 0;
                $datosRow7[$m][$pais] = 0;
            }
        }
        $month = 1;
        $currentM = null;
        foreach ($dataRegistros as $indice => $row) {
            $datosRow1[$row['MESPRO']][$row['CODPAI']] = $row['TOTCLI'];
            $datosRow2[$row['MESPRO']][$row['CODPAI']] = $row['MAILTE'];
            $datosRow3[$row['MESPRO']][$row['CODPAI']] = $row['PORCE3'];
            $datosRow4[$row['MESPRO']][$row['CODPAI']] = $row['TELEFO'];
            $datosRow5[$row['MESPRO']][$row['CODPAI']] = $row['PORCE5'];
            $datosRow6[$row['MESPRO']][$row['CODPAI']] = $row['EMAIL'];
            $datosRow7[$row['MESPRO']][$row['CODPAI']] = $row['PORCE4'];
        }
        for ($i = 0; $i < count($arrayDesglose); $i++) {
            $columna = 'B';
            $totalRow = 0;
            $index = $i + 33;
            switch ($index) {
                case 33:
                    foreach ($datosRow1 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += (int) $valor;
                                    $contotal = $totalRow;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 34:
                    foreach ($datosRow2 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += (int) $valor;
                                    $conmailte = $totalRow;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 35:
                    foreach ($datosRow3 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, ((float) $valor) / 100);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow = 0;
                                    if ($contotal != 0) {
                                        $totalRow = floatval($conmailte / $contotal);
                                    }
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 36:
                    foreach ($datosRow4 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                    $contelefono = $totalRow;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 37:
                    foreach ($datosRow5 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, ((float) $valor) / 100);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow = 0;
                                    if ($contotal != 0) {
                                        $totalRow = floatval($contelefono / $contotal);
                                    }
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 38:
                    foreach ($datosRow6 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, (int) $valor);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                    $conemail = $totalRow;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 39:
                    foreach ($datosRow7 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, ((float) $valor) / 100);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow = 0;
                                    if ($contotal != 0) {
                                        $totalRow = floatval($conemail / $contotal);
                                    }
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    $sheet->setCellValue($columna . $index, $totalRow);
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;

                default:
                    # code...
                    break;
            }
        }
        /*MODULO TICKET PROMEDIO*/
        $sheet->setCellValue('A40', 'TICKET PROMEDIO');
        $sheet->getStyle('A40')->getFont('Candara')->setSize(14)->setName('Candara');
        $sheet->getStyle('A40')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A40')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        $sheet->getStyle('A40')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getColumnDimensionByColumn('1')->setAutoSize(true);
        $sheet->mergeCells('B40:' . $LastCell . '40');
        $sheet->getStyle('B40')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        /*TITULOS*/
        $arrayTicket = [
            'TICKET PROMEDIO DE TRANSACCIONES DE PROGRAMA DE LEALTAD',
            'TICKET PROMEDIO DE TRANSACCIONES DE CLIENTES VIP',
            'TICKET PROMEDIO DE TRANSACCIONES DE CLIENTES NORMALES',
            'TICKET PROMEDIO  GENERAL'
        ];
        $backgroundColor = ['#FFE0CC', '#FFD199', '#FFD199', '#FFC266'];
        for ($i = 0; $i < count($arrayTicket); $i++) {
            $index = $i + 41;
            $sheet->setCellValue('A' . $index, $arrayTicket[$i]);
            $sheet->getStyle('A' . $index)->getFont('Candara')->setSize(11)->setName('Candara');
            $sheet->getStyle('A' . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A' . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
            $sheet->getStyle('A' . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        }
        $response = $this->listPaisesTickets($anio, $tiendas);
        $dataRegistros = $response['data'];
        $datosRow1 = [];
        $datosRow2 = [];
        $datosRow3 = [];
        $datosRow4 = [];
        $datosVallea = [];
        $datosValvip = [];
        $datosValnor = [];
        $datosValtot = [];
        for ($m = 1; $m <= 12; $m++) {
            $datosRow1[$m] = [];
            $datosRow2[$m] = [];
            $datosRow3[$m] = [];
            $datosRow4[$m] = [];
            $datosVallea[$m] = [];
            $datosValvip[$m] = [];
            $datosValnor[$m] = [];
            $datosValtot[$m] = [];
            foreach ($ciasId as $indice => $pais) {
                $datosRow1[$m][$pais] = 0;
                $datosRow2[$m][$pais] = 0;
                $datosRow3[$m][$pais] = 0;
                $datosRow4[$m][$pais] = 0;
                $datosVallea[$m][$pais] = 0;
                $datosValvip[$m][$pais] = 0;
                $datosValnor[$m][$pais] = 0;
                $datosValtot[$m][$pais] = 0;
            }
        }
        foreach ($dataRegistros as $indice => $row) {
            $datosRow1[$row['MESPRO']][$row['CODPAI']] = $row['PORVLE'];
            $datosRow2[$row['MESPRO']][$row['CODPAI']] = $row['PORVVI'];
            $datosRow3[$row['MESPRO']][$row['CODPAI']] = $row['PORVNO'];
            $datosRow4[$row['MESPRO']][$row['CODPAI']] = $row['PORVTO'];
            $datosVallea[$row['MESPRO']][$row['CODPAI']] = $row['VALLEA'];
            $datosValvip[$row['MESPRO']][$row['CODPAI']] = $row['VALVIP'];
            $datosValnor[$row['MESPRO']][$row['CODPAI']] = $row['VALNOR'];
            $datosValtot[$row['MESPRO']][$row['CODPAI']] = $row['VALTOT'];
        }
        for ($i = 0; $i < count($arrayTicket); $i++) {
            $index = $i + 41;
            $totalRowVal = 0;
            $totalRowTra = 0;
            $totalRow = 0;
            $columna = 'B';
            switch ($index) {
                case 41:
                    foreach ($datosRow1 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, 'D.' . round(floatval($valor), 2));
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;

                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    foreach ($datosVallea as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                $totalRowVal += $valor;
                                $totalRowTra = $tralea;
                            }
                        }
                    }
                    $promedio = 0;
                    if ($totalRowTra != 0) {
                        $promedio = $totalRowVal / $totalRowTra;
                    }
                    $sheet->setCellValue($columna . $index, 'D.' . round(floatval($promedio), 2));
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 42:
                    foreach ($datosRow2 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, 'D.' . round(floatval($valor), 2));
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    foreach ($datosValvip as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                $totalRowVal += $valor;
                                $totalRowTra = $travip;
                            }
                        }
                    }
                    $promedio = 0;
                    if ($totalRowTra != 0) {
                        $promedio = $totalRowVal / $totalRowTra;
                    }
                    $sheet->setCellValue($columna . $index, 'D.' . round(floatval($promedio), 2));
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 43:
                    foreach ($datosRow3 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, 'D.' . round(floatval($valor), 2));
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    $totalRow += $valor;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    foreach ($datosValnor as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                $totalRowVal += $valor;
                                $totalRowTra = $tranor;
                            }
                        }
                    }
                    $promedio = 0;
                    if ($totalRowTra != 0) {
                        $promedio = $totalRowVal / $totalRowTra;
                    }
                    $sheet->setCellValue($columna . $index, 'D.' . round(floatval($promedio), 2));
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                case 44:
                    foreach ($datosRow4 as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                if ($valor != 0) {
                                    $sheet->setCellValue($columna . $index, 'D.' . round(floatval($valor), 2));
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    //$totalRow+= $valor;
                                } else {
                                    $sheet->setCellValue($columna . $index, '‎');
                                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                }
                                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $columna++;
                            }
                        }
                    }
                    foreach ($datosValtot as $indice => $row) {
                        if (is_array($row)) {
                            foreach ($row as $valor) {
                                $totalRow += $valor;
                                $totalRowTra = $totaltransacciones;
                            }
                        }
                    }
                    $promedio = 0;
                    if ($totalRowTra != 0) {
                        $promedio = $totalRow / $totalRowTra;
                    }
                    $sheet->setCellValue($columna . $index, 'D.' . round(floatval($promedio), 2));
                    $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                    $sheet->getStyle($columna . $index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                default:
                    # code...
                    break;
            }
        }
        $sheet->setCellValue('A45', '‎');
        $sheet->getStyle('A45')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        $sheet->mergeCells('A45:' . $LastCell . '45');
        $sheet->getStyle('B45')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        $sheet->setCellValue('A46', 'NÚMERO DE TIENDAS');
        $sheet->getStyle('A46')->getFont('Candara')->setSize(14)->setName('Candara');
        $sheet->getStyle('A46')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A46')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        $sheet->getStyle('A46')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
        $sheet->getColumnDimensionByColumn('1')->setAutoSize(true);
        $response = $this->listPaisesTiendas($tiendas);
        $dataRegistros = $response['data'];
        $index = 46;
        $columna = 'B';
        for ($i = 1; $i <= 12; $i++) {
            $suma = 0;
            foreach ($dataRegistros as $indice => $row) {
                $sheet->setCellValue($columna . $index, (int) $row['COUNT']);
                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
                $sheet->getStyle($columna . $index)->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
                $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
                $suma += (int) $row['COUNT'];
                $columna++;
            }
            $sheet->setCellValue($columna . $index, $suma);
            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle($columna . $index)->getFont('Arial')->setSize(12)->setName('Arial');
            $sheet->getStyle($columna . $index)->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
            $sheet->getStyle($columna . $index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        }
        $sheet->freezePane('B3');
        $writer = new Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="ProgramaLealtad-Paises.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;


    }
    private function listPaisesTiendas(string $tiendas): array
    {
        $tiendas = str_replace("'", "", $tiendas);
        $tiendas = str_replace("1", "11", $tiendas);
        $tiendas = str_replace("3", "10", $tiendas);
        $tiendas = str_replace("4", "12", $tiendas);
        $tiendas = str_replace("5", "13", $tiendas);
        $tiendas = str_replace("6", "16", $tiendas);
        $tiendas = str_replace("19", "9", $tiendas);
        $arrayResult = [];
        $sql = " SELECT CASE
        WHEN CODIGO = 10 THEN 3
        WHEN CODIGO = 11 THEN 1
        WHEN CODIGO = 12 THEN 4
        WHEN CODIGO = 13 THEN 5
        WHEN CODIGO = 16 THEN 6
        WHEN CODIGO = 15 THEN 19
        ELSE CODIGO END AS CODIGO,
        COUNT FROM (SELECT CODIGO,COUNT(*) AS COUNT FROM(
        SELECT T1.CODIGO, T1.CODCIA FROM LBPRDDAT/LO0703 AS T1
        INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON T1.CODCIA=T2.GRUC01
        WHERE T2.GRUC02=1 AND T1.CODIGO IN($tiendas) AND T1.CODCIA<>35) AS T
        GROUP BY CODIGO) ORDER BY CODIGO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    public function acumularFila(array $array, array $arrayCountries)
    {
        $suma = 0;
        for ($i = 0; $i < count($arrayCountries); $i++) {
            if (isset($array[$arrayCountries[$i]])) {
                $value = strval(trim(utf8_encode($array[$arrayCountries[$i]])));
                $numericValue = intval($value);
                $suma += $numericValue;
            }
        }
        return $suma;
    }
    //DEV
    private function listPaisesRegistrosB(string $anio, string $tiendas): array
    {
        $sql = "SELECT CODPAI, ANOPRO, MESPRO, TOTCLI, CLIVIE, CLINUE, TOTMES,
        CLIVIP, CLINOR, ACULEA, ACUVIP, ACUNOR
        FROM LBPRDDAT/LO2288
        WHERE ANOPRO = ? AND CODPAI IN ($tiendas)
        ORDER BY ANOPRO, MESPRO, CODPAI";

        $stmt = odbc_prepare($this->db->getConnection(), $sql);
        odbc_execute($stmt, [$anio]);

        $arrayResult = [];
        $totals = []; // Para almacenar los valores sumados por CODPAI

        while ($row = odbc_fetch_array($stmt)) {
            $codpai = $row['CODPAI'];

            // Convertir valores numéricos
            foreach ($row as $key => $value) {
                if (!in_array($key, ['CODPAI', 'ANOPRO', 'MESPRO'])) {
                    $row[$key] = floatval($value); // Convertir a número
                }
            }

            // Acumular valores por CODPAI
            if (!isset($totals[$codpai])) {
                $totals[$codpai] = $row;
                $totals[$codpai]['MESPRO'] = 13; // Nuevo mes de totalización
            } else {
                foreach ($row as $key => $value) {
                    if (!in_array($key, ['CODPAI', 'ANOPRO', 'MESPRO'])) {
                        $totals[$codpai][$key] += $value;
                    }
                }
            }

            $arrayResult[] = $row;
        }

        // Agregar los totales al final
        $arrayResult = array_merge($arrayResult, array_values($totals));

        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");

        return !empty($arrayResult)
            ? ["code" => 200, "SQL" => $sql, "data" => $arrayResult]
            : ["code" => 500, "SQL" => $sql, "message" => "Error de consulta. Verifique los parámetros enviados..."];

    }
    private function listPaisesTransaccionesB(string $anio, string $tiendas): array
    {
        $sql = "SELECT CODPAI, ANOPRO, MESPRO,TOTCLI,CLIVIP,CLINOR, TRANUE, TRAVIE, TOTLEA, TRAVIP, TRANOR,
        TOTTRA, TACULE, TACUVI, TACUNO, PORLEA, PORVIP, PORNOR
        FROM LBPRDDAT/LO2288
        WHERE ANOPRO = ? AND CODPAI IN ($tiendas)
        ORDER BY ANOPRO, MESPRO, CODPAI";

        $stmt = odbc_prepare($this->db->getConnection(), $sql);
        odbc_execute($stmt, [$anio]);

        $arrayResult = [];
        $totals = [];

        while ($row = odbc_fetch_array($stmt)) {
            $codpai = $row['CODPAI'];
            foreach ($row as $key => $value) {
                if (!in_array($key, ['CODPAI', 'ANOPRO', 'MESPRO'])) {
                    $row[$key] = floatval($value); // Convertir a número
                }
            }
            if (!isset($totals[$codpai])) {
                $totals[$codpai] = $row;
                $totals[$codpai]['MESPRO'] = 13; // Nuevo mes de totalización
            } else {
                foreach ($row as $key => $value) {
                    if (!in_array($key, ['CODPAI', 'ANOPRO', 'MESPRO'])) {
                        $totals[$codpai][$key] += $value;
                    }
                }
            }

            $arrayResult[] = $row;
        }

        foreach ($totals as $row => $array) {
            foreach ($array as $key => $value) {
                switch ($key) {
                    case 'PORLEA':
                        if ($totals[$row]['TOTCLI'] != 0) {
                            $totals[$row][$key] = $totals[$row]['TOTLEA'] / $totals[$row]['TOTCLI'];
                        } else {
                            $totals[$row][$key] = 0;
                        }
                        break;
                    case 'PORVIP':
                        if ($totals[$row]['CLIVIP'] != 0) {
                            $totals[$row][$key] = $totals[$row]['TRAVIP'] / $totals[$row]['CLIVIP'];
                        } else {
                            $totals[$row][$key] = 0;
                        }

                        break;
                    case 'PORNOR':
                        if ($totals[$row]['CLINOR'] != 0) {
                            $totals[$row][$key] = $totals[$row]['TRANOR'] / $totals[$row]['CLINOR'];
                        } else {
                            $totals[$row][$key] = 0;
                        }

                        break;
                }
            }
        }


        // Agregar los totales al final
        $arrayResult = array_merge($arrayResult, array_values($totals));

        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");

        return !empty($arrayResult)
            ? ["code" => 200, "data" => $arrayResult]
            : ["code" => 500, "message" => "Error de consulta. Verifique los parámetros enviados..."];

    }


}


?>