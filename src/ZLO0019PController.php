<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

require 'vendor/autoload.php';
class ZLO0019PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $anio,string $tiendas): void
    {
        switch ($request) {
             case "TiendasR":
                echo json_encode($this->listTiendasRegistros($anio,$tiendas));
             break;
             case "TiendasT":
                echo json_encode($this->listTiendasTransacciones($anio,$tiendas));
             break;
             case "TiendasPT":
                echo json_encode($this->listTiendasTransaccionesPor($anio,$tiendas));
             break;
             case "TiendasTC":
                echo json_encode($this->listTiendasTickets($anio,$tiendas));
             break;
             case "TiendasD":
                echo json_encode($this->listTiendasDesglose($anio,$tiendas));
             break;
                case "Export":
                    echo json_encode($this->exportExcel($anio,$tiendas));
                break;
                case "GetComdes":
                    echo json_encode($this->getComdes($tiendas));
                break;
            //DEV
            case "TiendasR2":
                echo json_encode($this->listTiendasRegistros2($anio,$tiendas));
             break;
             case "TiendasT2":
                echo json_encode($this->listTiendasTransacciones2($anio,$tiendas));
             break;
             case "TiendasPT2":
                echo json_encode($this->listTiendasTransaccionesPor2($anio,$tiendas));
             break;
             case "TiendasTC2":
                echo json_encode($this->listTiendasTickets2($anio,$tiendas));
             break;
             case "TiendasD2":
                echo json_encode($this->listTiendasDesglose2($anio,$tiendas));
             break;
                case "Export2":
                    echo json_encode($this->exportExcel2($anio,$tiendas));
                break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function listTiendasRegistros(string $anio, string $tiendas): array
    {
        /*$sql="SELECT CODCIA, ANOPRO, MESPRO, TOTCLI, CLIVIE, CLINUE,TOTMES,
        CLIVIP, CLINOR,ACULEA,ACUVIP,ACUNOR FROM LBPRDDAT/LO2286
        WHERE ANOPRO=$anio AND CODCIA IN($tiendas) ORDER BY ANOPRO, MESPRO,CODCIA";*/
         $sql="SELECT CODCIA, ANOPRO, MESPRO, TOTCLI, CLIVIE, CLINUE,TOTMES,
        CLIVIP, CLINOR,ACULEA,ACUVIP,ACUNOR,GRUC02 FROM LBPRDDAT/LO2286 AS T1
        INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON T1.CODCIA=T2.GRUC01
        WHERE ANOPRO=$anio AND CODCIA IN($tiendas)
        ORDER BY ANOPRO,MESPRO,GRUC02,CODCIA";
        $result=odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CLIVIE']=(int)$row['CLIVIE'];
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listTiendasTransacciones(string $anio, string $tiendas): array
    {
       /* $sql="SELECT CODCIA, ANOPRO, MESPRO, TRANUE, TRAVIE,TOTLEA,
        TRAVIP,TRANOR, TOTTRA,TACULE,TACUVI,TACUNO, PORLEA,PORVIP,PORNOR
        FROM LBPRDDAT/LO2286 WHERE
        ANOPRO=$anio AND CODCIA IN($tiendas)  ORDER BY ANOPRO, MESPRO,CODCIA";*/

        $sql="SELECT CODCIA, ANOPRO, MESPRO, TRANUE, TRAVIE,TOTLEA,
        TRAVIP,TRANOR, TOTTRA,TACULE,TACUVI,TACUNO, PORLEA,PORVIP,PORNOR,GRUC02 FROM LBPRDDAT/LO2286 AS T1
        INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON T1.CODCIA=T2.GRUC01
        WHERE ANOPRO=$anio AND CODCIA IN($tiendas)
        ORDER BY ANOPRO,MESPRO,GRUC02,CODCIA";

        $result=odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listTiendasTransaccionesPor(string $anio, string $tiendas): array
    {
        /*$sql="SELECT CODCIA, ANOPRO, MESPRO, PORCE6, PORCE7, PORCE8, PORCE9,
        PORCE0,TRAVIP, TRANOR,TOTTRA FROM LBPRDDAT/LO2286 WHERE ANOPRO=$anio AND CODCIA IN($tiendas) ORDER BY ANOPRO,
        MESPRO,CODCIA";*/

        $sql="SELECT CODCIA, ANOPRO, MESPRO, PORCE6, PORCE7, PORCE8, PORCE9,
        PORCE0,TRAVIP, TRANOR,TOTTRA,GRUC02 FROM LBPRDDAT/LO2286 AS T1
        INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON T1.CODCIA=T2.GRUC01
        WHERE ANOPRO=$anio AND CODCIA IN($tiendas)
        ORDER BY ANOPRO,MESPRO,GRUC02,CODCIA";
        $result=odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listTiendasTickets(string $anio, string $tiendas): array
    {
       /* $sql="SELECT CODCIA, ANOPRO, MESPRO, PORVLE, PORVVI,PORVNO, PORVTO,VALLEA,VALVIP,VALNOR,VALTOT FROM
        LBPRDDAT/LO2286 WHERE ANOPRO=$anio AND CODCIA IN($tiendas)
         ORDER BY ANOPRO, MESPRO,CODCIA";*/
        $sql="SELECT CODCIA, ANOPRO, MESPRO, PORVLE, PORVVI,PORVNO, PORVTO,VALLEA,VALVIP,VALNOR,VALTOT,GRUC02 FROM
        LBPRDDAT/LO2286 AS T1
        INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON T1.CODCIA=T2.GRUC01
        WHERE ANOPRO=$anio AND CODCIA IN($tiendas)
        ORDER BY ANOPRO,MESPRO,GRUC02,CODCIA";

        $result=odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listTiendasDesglose(string $anio, string $tiendas): array
    {
        /*$sql="SELECT CODCIA, ANOPRO, MESPRO, TOTCLI, MAILTE, PORCE3, EMAIL,
        PORCE4, TELEFO, PORCE5 FROM LBPRDDAT/LO2286 WHERE ANOPRO=$anio AND CODCIA IN($tiendas)
         ORDER BY ANOPRO, MESPRO,CODCIA";*/
         $sql="SELECT CODCIA, ANOPRO, MESPRO, TOTCLI, MAILTE, PORCE3, EMAIL,
        PORCE4, TELEFO, PORCE5,GRUC02 FROM LBPRDDAT/LO2286 AS T1
        INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON T1.CODCIA=T2.GRUC01
        WHERE ANOPRO=$anio AND CODCIA IN($tiendas)
        ORDER BY ANOPRO,MESPRO,GRUC02,CODCIA";
        $result=odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function exportExcel(string $anio,string $tiendas)
    {
        $sql="SELECT T2.CODSEC,LO0705.CODCIA, LO0705.NOMCIA FROM LBPRDDAT/LO0705
        INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA =LO0705.CODCIA AND T2.CODCIA IN($tiendas)
        ORDER BY LO0705.CODCIA";
        $result=odbc_exec($this->db->getConnection(), $sql);

         //PROMEDIOS TRANSACCIONES
        $prolea=0;
        $arrayProLea=[];
        $provip=0;
        $arrayProVip=[];
        $pronor=0;
        $arrayProNor=[];

        $tralea=0;
        $arrayTraLea=[];
        $travip=0;
        $arrayTraVip=[];
        $tranor=0;
        $arrayTraNor=[];
        //TRANSACCIONES
        $totaltransacciones=0;
        $arrayTotTransacciones=[];
        $tranue=0;
        $arrayTraNue=[];
        $travie=0;
        $arrayTraVie=[];
        //CONTACTO
        $contotal=0;
        $arrayConTotal=[];
        $conmailte=0;
        $arrayConMailte=[];
        $contelefono=0;
        $arrayConTelefono=[];
        $conemail=0;
        $arrayConEmail=[];
        //

        $cias = [];
        $ciasId=[];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $ciasId[$i] = $row['CODCIA'];
            $cias[$i] = $row['NOMCIA'];
            $i++;
        }
        if ($ciasId[0]!=81) {
            array_push($ciasId, 0);
            array_push($cias, 'TOTAL');
        }
        $ciasLength = count($cias);
        $limit = 12 * $ciasLength;
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $meses = ['ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE','TOTAL'];
        $columnaInicial = 2;
        $sheet->setCellValue('A1', 'METRICAS PROGRAMA DE LEALTAD - TIENDAS');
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
            $posicion= (array_search($mes, $meses))+1;
            if ($posicion%2==0) {
                $sheet->getStyle($cellCoordinate)->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);
                $sheet->getStyle('1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('F2F2F2');
            }
            $columnaActual = $columnaInicial + ($indice * $ciasLength);
            $sheet->getStyle('1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('1')->getFont('Candara')->setSize(18)->setName('Candara');
            if ($mes=='TOTAL'){
                $sheet->setCellValueByColumnAndRow($columnaActual, 2, '‎ TOTALES ‎');
            }else{
                $sheet->setCellValueByColumnAndRow($columnaActual, 1, $mes);
                if ($ciasLength > 1){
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
               $sheet->getStyle($cellPosition)->getFont('Candara')->setSize(15)->setName('Candara');
                $cellCoordinate = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cellPosition) . '2';
                if ($cias[$i] == "TOTAL") {
                    $sheet->getStyle($cellCoordinate)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB(Color::COLOR_BLACK);
                    $sheet->getStyle($cellCoordinate)->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
                }else {
                    $sheet->getStyle($cellCoordinate)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('F2F2F2');
                }
            }
        }
        $cellPosition =12 * $ciasLength + 2;
        $sheet->getColumnDimensionByColumn($cellPosition)->setAutoSize(true);
        $LastCell = $sheet->getHighestColumn(2);
        $sheet->getStyle($LastCell.'2')->getFont('Candara')->setSize(16)->setName('Candara');
        $sheet->getStyle($LastCell.'2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($LastCell.'2')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
         /*MODULO REGISTROS*/
         $sheet->setCellValue('A3', 'REGISTROS');
         $sheet->getStyle('A3')->getFont('Candara')->setSize(14)->setName('Candara');
         $sheet->getStyle('A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
         $sheet->getStyle('A3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
         $sheet->getStyle('A3')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
         $sheet->getColumnDimensionByColumn('1')->setAutoSize(true);
         $sheet->mergeCells('B3:'. $LastCell . '3');
         $sheet->getStyle('B3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
         /*TITULOS*/
         $arrayRegistros=['PROGRAMAS LEALTAD NUEVOS',
                             'ACTUALIZADOS A PROGRAMA LEALTAD',
                             'TOTAL DE CLIENTES EN EL PROGRAMA DE LEALTAD',
                             'CLIENTES VIP',
                             'CLIENTES NORMALES',
                             'TOTAL REGISTROS DEL MES',
                             'ACUMULADOS PROGRAMA LEALTAD',
                             'ACUMULADOS VIP',
                             'ACUMULADOS NORMALES'];
         //$backgroundColor = ['#F4E8FF', '#EED4FF', '#E8C1FF', '#D2A8FF','#CDB4FF','#C0A1FF'];
         $backgroundColor = ['#F4E8FF','#F4E8FF','#F4E8FF', '#EED4FF','#EED4FF','#EED4FF', '#E8C1FF','#E8C1FF', '#E8C1FF'];
         for ($i=0; $i<count($arrayRegistros); $i++) {
             $index=$i+4;
             $sheet->setCellValue('A'.$index, $arrayRegistros[$i]);
             $sheet->getStyle('A'.$index)->getFont('Candara')->setSize(11)->setName('Candara');
             $sheet->getStyle('A'.$index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
             $sheet->getStyle('A'.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
             $sheet->getStyle('A'.$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

         }
         $response=$this->listTiendasRegistros($anio,$tiendas);
         $dataRegistros=$response['data'];
         $datosRow1 = []; $datosRow2 = [];$datosRow3 = [];$datosRow4 = [];$datosRow5 = []; $datosRow6 = []; $datosRow7 = []; $datosRow8 = []; $datosRow9 = [];
         for ($m = 1; $m <= 12; $m++) {
             $datosRow1[$m] = []; $datosRow2[$m] = [];$datosRow3[$m] = [];$datosRow4[$m] = [];$datosRow5[$m] = [];$datosRow6[$m] = [];$datosRow7[$m] = [];$datosRow8[$m] = [];$datosRow9[$m] = [];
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
         $month=1;
         $currentM = null;
         $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;$totalR8=0;$totalR9=0;
         foreach ($dataRegistros as $indice => $row) {
             $datosRow1[$row['MESPRO']][$row['CODCIA']] = $row['CLINUE'];
             $datosRow2[$row['MESPRO']][$row['CODCIA']] = $row['CLIVIE'];
             $datosRow3[$row['MESPRO']][$row['CODCIA']] = $row['TOTCLI'];
             $datosRow4[$row['MESPRO']][$row['CODCIA']] = $row['CLIVIP'];
             $datosRow5[$row['MESPRO']][$row['CODCIA']] = $row['CLINOR'];
             $datosRow6[$row['MESPRO']][$row['CODCIA']] = $row['TOTMES'];
             $datosRow7[$row['MESPRO']][$row['CODCIA']] = $row['ACULEA'];
             $datosRow8[$row['MESPRO']][$row['CODCIA']] = $row['ACUVIP'];
             $datosRow9[$row['MESPRO']][$row['CODCIA']] = $row['ACUNOR'];
             if ($ciasId[0]!=81) {
                if ($currentM !== null && $currentM != $row['MESPRO']){
                    $datosRow1[$currentM]['0'] = $totalR1;
                    $datosRow2[$currentM]['0'] = $totalR2;
                    $datosRow3[$currentM]['0'] = $totalR3;
                    $arrayProLea[$currentM]=$totalR3;
                    $datosRow4[$currentM]['0'] = $totalR4;
                    $arrayProVip[$currentM]=$totalR4;
                    $datosRow5[$currentM]['0'] = $totalR5;
                    $arrayProNor[$currentM]=$totalR5;
                    $datosRow6[$currentM]['0'] = $totalR6;
                    $datosRow7[$currentM]['0'] = $totalR7;
                    $datosRow8[$currentM]['0'] = $totalR8;
                    $datosRow9[$currentM]['0'] = $totalR9;
                    $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;$totalR8=0;$totalR9=0;
                }
                $totalR1 += $row['CLINUE'];$totalR2 += $row['CLIVIE'];$totalR3 += $row['TOTCLI'];$totalR4 += $row['CLIVIP'];$totalR5 += $row['CLINOR'];$totalR6 += $row['TOTMES'];$totalR7 += $row['ACULEA'];$totalR8 += $row['ACUVIP'];$totalR9 += $row['ACUNOR'];
                $currentM = $row['MESPRO'];
            }
         }

         if ($ciasId[0]!=81) {
            $datosRow1[$currentM]['0'] = $totalR1;
            $datosRow2[$currentM]['0'] = $totalR2;
            $datosRow3[$currentM]['0'] = $totalR3;
            $datosRow4[$currentM]['0'] = $totalR4;
            $datosRow5[$currentM]['0'] = $totalR5;
            $datosRow6[$currentM]['0'] = $totalR6;
            $datosRow7[$currentM]['0'] = $totalR7;
            $datosRow8[$currentM]['0'] = $totalR8;
            $datosRow9[$currentM]['0'] = $totalR9;
            $arrayProLea[$currentM]=$totalR3;
            $arrayProVip[$currentM]=$totalR4;
            $arrayProNor[$currentM]=$totalR5;
         }
         for ($i=0; $i<count($arrayRegistros); $i++) {
             $index=$i+4;
             $totalRow=0;
             $columna = 'B';
             switch ($index) {
                 case 4:
                     foreach ($datosRow1 as $indice => $row) {
                     if (is_array($row)) {
                             foreach ($row as $valor) {
                                 if ($valor!=0) {
                                     $sheet->setCellValue($columna . $index, (int)$valor);
                                     $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                     $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                     $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                     $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     if ($ciasId[0]!=81) {
                                        if ($row['0']!=$valor) {
                                            $totalRow+= $valor;
                                        }
                                     }else {
                                        $totalRow+= $valor;
                                     }

                                 }else{
                                     $sheet->setCellValue($columna . $index, '‎');
                                     $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                 }
                                 $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                 $columna++;
                             }
                         }
                     }
                     $sheet->setCellValue($columna . $index, $totalRow);
                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                     $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                     $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                     $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                     $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                     break;
                 case 5:
                     foreach ($datosRow2 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                         break;
                 case 6:
                     foreach ($datosRow3 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $prolea= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $prolea= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                         break;
                 case 7:
                     foreach ($datosRow4 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $provip= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $provip= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                         break;
                 case 8:
                     foreach ($datosRow5 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $pronor= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $pronor= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                         break;
                 case 9:
                     foreach ($datosRow6 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                 break;
                 case 10:
                     foreach ($datosRow7 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                                $firstCia=$ciasId[0];
                                if ($row[$firstCia]!=0 ) {
                                    $totalRow=0;
                                    foreach ($ciasId as $indice => $tienda) {
                                        if ($tienda!=0) {
                                            $totalRow += floatval($row[$tienda]);
                                        }
                                    }
                                }
                             }
                         }
                        $sheet->setCellValue($columna . $index,  $totalRow);
                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                        $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                        $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                        $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                 break;
                 case 11:
                     foreach ($datosRow8 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                                $firstCia=$ciasId[0];
                                if ($row[$firstCia]!=0 ) {
                                    $totalRow=0;
                                    foreach ($ciasId as $indice => $tienda) {
                                        if ($tienda!=0) {
                                            $totalRow += floatval($row[$tienda]);
                                        }
                                    }
                                  }
                             }
                         }
                         $sheet->setCellValue($columna . $index,  $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                 case 12:
                     foreach ($datosRow9 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                                 $firstCia=$ciasId[0];
                                 if ($row[$firstCia]!=0 ) {
                                    $totalRow=0;
                                    foreach ($ciasId as $indice => $tienda) {
                                        if ($tienda!=0) {
                                            $totalRow += floatval($row[$tienda]);
                                        }
                                    }
                                  }
                             }
                         }
                         $sheet->setCellValue($columna . $index,  $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                   break;
                 default:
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
         $sheet->mergeCells('B13:'. $LastCell . '13');
         $sheet->getStyle('B13')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
         /*TITULOS*/
         $arrayTransacciones=['PROGRAMAS LEALTAD NUEVOS',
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
         $backgroundColor =['#DAEFFB', '#DAEFFB','#DAEFFB', '#BFECE0', '#BFECE0', '#BFECE0','#BFECE0','#ADEAAE','#ADEAAE','#9BE88C','#9BE88C','#9BE88C'];
         for ($i=0; $i<count($arrayTransacciones); $i++) {
             $index=$i+14;
             $sheet->setCellValue('A'.$index, $arrayTransacciones[$i]);
             $sheet->getStyle('A'.$index)->getFont('Candara')->setSize(11)->setName('Candara');
             $sheet->getStyle('A'.$index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
             $sheet->getStyle('A'.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
             $sheet->getStyle('A'.$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

         }
         $response=$this->listTiendasTransacciones($anio,$tiendas);
         $dataRegistros=$response['data'];
         $datosRow1 = []; $datosRow2 = [];$datosRow3 = [];$datosRow4 = [];$datosRow5 = []; $datosRow6 = [];$datosRow7 = [];$datosRow8 = []; $datosRow9 = []; $datosRow10= [];$datosRow11 = [];$datosRow12 = [];
            for ($m = 1; $m <= 12; $m++) {
                $datosRow1[$m] = []; $datosRow2[$m] = [];$datosRow3[$m] = [];$datosRow4[$m] = [];$datosRow5[$m] = [];$datosRow6[$m] = [];$datosRow7[$m] = [];$datosRow8[$m] = []; $datosRow9[$m] = [];$datosRow10[$m] = [];$datosRow11[$m] = [];$datosRow12[$m] = [];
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
                    $datosRow10[$m][$tienda] = 0;
                    $datosRow11[$m][$tienda] = 0;
                    $datosRow12[$m][$tienda] = 0;
                }
            }
         $month=1;
         $currentM = null;
         $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;$totalR8=0;$totalR9=0;$totalR10=0;$totalR11=0;$totalR12=0;
         foreach ($dataRegistros as $indice => $row) {
                $datosRow1[$row['MESPRO']][$row['CODCIA']] = $row['TRANUE'];
                $datosRow2[$row['MESPRO']][$row['CODCIA']] = $row['TRAVIE'];
                $datosRow3[$row['MESPRO']][$row['CODCIA']] = $row['TOTLEA'];
                $datosRow4[$row['MESPRO']][$row['CODCIA']] = $row['TRAVIP'];
                $datosRow5[$row['MESPRO']][$row['CODCIA']] = $row['TRANOR'];
                $datosRow6[$row['MESPRO']][$row['CODCIA']] = $row['TOTTRA'];
                $datosRow7[$row['MESPRO']][$row['CODCIA']] = $row['PORLEA'];
                $datosRow8[$row['MESPRO']][$row['CODCIA']] = $row['PORVIP'];
                $datosRow9[$row['MESPRO']][$row['CODCIA']] = $row['PORNOR'];
                $datosRow10[$row['MESPRO']][$row['CODCIA']] = $row['TACULE'];
                $datosRow11[$row['MESPRO']][$row['CODCIA']] = $row['TACUVI'];
                $datosRow12[$row['MESPRO']][$row['CODCIA']] = $row['TACUNO'];
                if ($ciasId[0]!=81) {
                    if ($currentM !== null && $currentM != $row['MESPRO']) {
                        $datosRow1[$currentM]['0'] = $totalR1;
                        $arrayTraNue[$currentM]=$totalR1;
                        $datosRow2[$currentM]['0'] = $totalR2;
                        $arrayTraVie[$currentM]=$totalR2;
                        $datosRow3[$currentM]['0'] = $totalR3;
                        $arrayTraLea[$currentM]=$totalR3;
                        $datosRow4[$currentM]['0'] = $totalR4;
                        $arrayTraVip[$currentM]=$totalR4;
                        $datosRow5[$currentM]['0'] = $totalR5;
                        $arrayTraNor[$currentM]=$totalR5;
                        $datosRow6[$currentM]['0'] = $totalR6;
                        $arrayTotTransacciones[$currentM]=$totalR6;
                        $datosRow7[$currentM]['0'] = 0;
                        $datosRow8[$currentM]['0'] = 0;
                        $datosRow9[$currentM]['0'] = 0;
                       if ($arrayProLea[$currentM] != 0) {
                           $datosRow7[$currentM]['0'] = $totalR3/$arrayProLea[$currentM];
                       }
                       if ($arrayProVip[$currentM] != 0) {
                           $datosRow8[$currentM]['0'] = $totalR4/$arrayProVip[$currentM];
                       }
                       if ($arrayProNor[$currentM] != 0) {
                           $datosRow9[$currentM]['0'] = $totalR5/$arrayProNor[$currentM];
                       }
                        $datosRow10[$currentM]['0'] = $totalR10;
                        $datosRow11[$currentM]['0'] = $totalR11;
                        $datosRow12[$currentM]['0'] = $totalR12;
                        $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;$totalR8=0;$totalR9=0;$totalR10=0;$totalR11=0;$totalR12=0;
                    }
                       $totalR1+= $row['TRANUE']; $totalR2+= $row['TRAVIE']; $totalR3+= $row['TOTLEA']; $totalR4+= $row['TRAVIP']; $totalR5+= $row['TRANOR']; $totalR6+= $row['TOTTRA']; $totalR7+= $row['PORLEA']; $totalR8+= $row['PORVIP']; $totalR9+= $row['PORNOR']; $totalR10+= $row['TACULE']; $totalR11+= $row['TACUVI']; $totalR12+= $row['TACUNO'];
                       $currentM = $row['MESPRO'];
                 }

         }
         if ($ciasId[0]!=81) {
         $datosRow1[$currentM]['0'] = $totalR1;
         $arrayTraNue[$currentM]=$totalR1;
         $datosRow2[$currentM]['0'] = $totalR2;
         $arrayTraVie[$currentM]=$totalR2;
         $datosRow3[$currentM]['0'] = $totalR3;
         $arrayTraLea[$currentM]=$totalR3;
         $datosRow4[$currentM]['0'] = $totalR4;
         $arrayTraVip[$currentM]=$totalR4;
         $datosRow5[$currentM]['0'] = $totalR5;
         $arrayTraNor[$currentM]=$totalR5;
         $datosRow6[$currentM]['0'] = $totalR6;
         $arrayTotTransacciones[$currentM]=$totalR6;
         $datosRow7[$currentM]['0'] =0;
         $datosRow8[$currentM]['0'] = 0;
         $datosRow9[$currentM]['0'] =0;
            if ($arrayProLea[$currentM] != 0) {
                $datosRow7[$currentM]['0'] = $totalR3/$arrayProLea[$currentM];
            }
            if ($arrayProVip[$currentM] != 0) {
                $datosRow8[$currentM]['0'] = $totalR4/$arrayProVip[$currentM];
            }
            if ($arrayProNor[$currentM] != 0) {
                $datosRow9[$currentM]['0'] = $totalR5/$arrayProNor[$currentM];
            }
         $datosRow10[$currentM]['0'] = $totalR10;
         $datosRow11[$currentM]['0'] = $totalR11;
         $datosRow12[$currentM]['0'] = $totalR12;
        }
         for ($i=0; $i<count($arrayTransacciones); $i++) {
             $index=$i+14;
             $totalRow=0;
             $columna = 'B';
             switch ($index) {
                 case 14:
                     foreach ($datosRow1 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $tranue= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $tranue= $totalRow;
                                         }
                                    }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                      break;
                 case 15:
                     foreach ($datosRow2 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $travie= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $travie= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                       break;
                 case 16:
                     foreach ($datosRow3 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $tralea=$totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $tralea=$totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $tralea=$totalRow;
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                       break;
                 case 17:
                     foreach ($datosRow4 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $travip=$totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $travip=$totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $travip=$totalRow;
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                break;
                 case 18:
                     foreach ($datosRow5 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $tranor= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $tranor= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $tranor=$totalRow;
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                      break;
                     case 19:
                     foreach ($datosRow6 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                 $totaltransacciones= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $totaltransacciones= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                      break;
                 case 20:
                     foreach ($datosRow7 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($prolea!=0) {
                                            $totalRow=floatval($tralea/$prolea)/100;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                        $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                        $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                 case 21:
                     foreach ($datosRow8 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index,  ((float)$valor)/100);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($provip!=0) {
                                            $totalRow=floatval($travip/$provip)/100;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                        $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                        $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                 case 22:
                        foreach ($datosRow9 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index,  ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            if ($pronor!=0) {
                                                $totalRow=floatval($tranor/$pronor)/100;
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                           $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                           $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                           $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                           break;
                 case 23:
                        foreach ($datosRow10 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, (int)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                    $firstCia=$ciasId[0];
                                    if ($row[$firstCia]!=0 ) {
                                        $totalRow=0;
                                       foreach ($ciasId as $indice => $tienda) {
                                           if ($tienda!=0) {
                                               $totalRow += floatval($row[$tienda]);
                                           }
                                       }
                                     }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                         break;
                 case 24:
                        foreach ($datosRow11 as $indice => $row) {
                                if (is_array($row)) {
                                        foreach ($row as $valor) {
                                            if ($valor!=0) {
                                                $sheet->setCellValue($columna . $index, (int)$valor);
                                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            }else{
                                                $sheet->setCellValue($columna . $index, '‎');
                                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            }
                                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                            $columna++;
                                        }
                                        $firstCia=$ciasId[0];
                                        if ($row[$firstCia]!=0 ) {
                                            $totalRow=0;
                                           foreach ($ciasId as $indice => $tienda) {
                                               if ($tienda!=0) {
                                                   $totalRow += floatval($row[$tienda]);
                                               }
                                           }
                                         }
                                    }
                                }
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 25:
                            foreach ($datosRow12 as $indice => $row) {
                                    if (is_array($row)) {
                                            foreach ($row as $valor) {
                                                if ($valor!=0) {
                                                    $sheet->setCellValue($columna . $index, (int)$valor);
                                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                                    $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                                    $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                                }else{
                                                    $sheet->setCellValue($columna . $index, '‎');
                                                    $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                                }
                                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                                $columna++;
                                            }
                                            $firstCia=$ciasId[0];
                                            if ($row[$firstCia]!=0 ) {
                                                $totalRow=0;
                                               foreach ($ciasId as $indice => $tienda) {
                                                   if ($tienda!=0) {
                                                       $totalRow += floatval($row[$tienda]);
                                                   }
                                               }
                                             }
                                        }
                                    }
                                    $sheet->setCellValue($columna . $index, $totalRow);
                                    $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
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
        $sheet->mergeCells('B26:'. $LastCell . '26');
        $sheet->getStyle('B26')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        /*TITULOS*/
            $arrayPorTransacciones=[
                '% DE TRANSACCIONES CON NUEVOS REGISTROS VS TOTAL DE TRANSACCIONES',
                '% DE TRANSACCIONES CON ACTUALIZACION  DE DATOS VS TOTAL DE TRANSACCIONES',
                '% DE TRANSACCIONES DE PROGRAMA LEALTAD',
                '% DE TRANSACCIONES DE CLIENTES VIP',
                '% DE TRANSACCIONES DE CLIENTES NORMALES'
              ];
            $backgroundColor = [ '#FBFFCC', '#FAFF99','#F9FF66','#F8FF33','#F7FF00'];
            for ($i=0; $i<count($arrayPorTransacciones); $i++) {
                $index=$i+27;
                $sheet->setCellValue('A'.$index, $arrayPorTransacciones[$i]);
                $sheet->getStyle('A'.$index)->getFont('Candara')->setSize(11)->setName('Candara');
                $sheet->getStyle('A'.$index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A'.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                $sheet->getStyle('A'.$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            }
            $response=$this->listTiendasTransaccionesPor($anio,$tiendas);
            $dataRegistros=$response['data'];
            $datosRow1 = []; $datosRow2 = [];$datosRow3 = [];$datosRow4 = []; $datosRow5 = [];
            for ($m = 1; $m <= 12; $m++) {
                $datosRow1[$m] = []; $datosRow2[$m] = [];$datosRow3[$m] = [];$datosRow4[$m] = []; $datosRow5[$m] = [];
                foreach ($ciasId as $indice => $tienda) {
                    $datosRow1[$m][$tienda] = 0;
                    $datosRow2[$m][$tienda] = 0;
                    $datosRow3[$m][$tienda] = 0;
                    $datosRow4[$m][$tienda] = 0;
                    $datosRow5[$m][$tienda] = 0;
                 }
            }
            $currentM=null;
            foreach ($dataRegistros as $indice => $row) {
                $datosRow1[$row['MESPRO']][$row['CODCIA']] = $row['PORCE6'];
                $datosRow2[$row['MESPRO']][$row['CODCIA']] = $row['PORCE7'];
                $datosRow3[$row['MESPRO']][$row['CODCIA']] = $row['PORCE8'];
                if (floatval($row['TOTTRA'])!=0) {
                    $datosRow4[$row['MESPRO']][$row['CODCIA']] = (floatval($row['TRAVIP'])/floatval($row['TOTTRA']))*100;
                    $datosRow5[$row['MESPRO']][$row['CODCIA']] = (floatval($row['TRANOR'])/floatval($row['TOTTRA']))*100;
                }else {
                    $datosRow4[$row['MESPRO']][$row['CODCIA']] = 0;
                    $datosRow5[$row['MESPRO']][$row['CODCIA']] = 0;
                }
                if ($ciasId[0]!=81) {
                if ($currentM !== null && $currentM != $row['MESPRO']) {
                    $datosRow1[$currentM]['0'] =0;
                    $datosRow2[$currentM]['0'] =0;
                    $datosRow3[$currentM]['0'] =0;
                    $datosRow4[$currentM]['0'] =0;
                    $datosRow5[$currentM]['0'] =0;
                    if($arrayTotTransacciones[$currentM]!=0){
                        $datosRow1[$currentM]['0'] = ($arrayTraNue[$currentM]/$arrayTotTransacciones[$currentM])*100;
                        $datosRow2[$currentM]['0'] = ($arrayTraVie[$currentM]/$arrayTotTransacciones[$currentM])*100;
                        $datosRow3[$currentM]['0'] = ($arrayTraLea[$currentM]/$arrayTotTransacciones[$currentM])*100;
                        $datosRow4[$currentM]['0'] = (floatval($arrayTraVip[$currentM])/$arrayTotTransacciones[$currentM])*100;
                        $datosRow5[$currentM]['0'] = (floatval($arrayTraNor[$currentM])/$arrayTotTransacciones[$currentM])*100;
                    }
                }
                $currentM = $row['MESPRO'];
                }
            }
            if ($ciasId[0]!=81) {
                $datosRow1[$currentM]['0'] =0;
                $datosRow2[$currentM]['0'] =0;
                $datosRow3[$currentM]['0'] =0;
                $datosRow4[$currentM]['0'] =0;
                $datosRow5[$currentM]['0'] =0;
                if($arrayTotTransacciones[$currentM]!=0){
                    $datosRow1[$currentM]['0'] = ($arrayTraNue[$currentM]/$arrayTotTransacciones[$currentM])*100;
                    $datosRow2[$currentM]['0'] = ($arrayTraVie[$currentM]/$arrayTotTransacciones[$currentM])*100;
                    $datosRow3[$currentM]['0'] = ($arrayTraLea[$currentM]/$arrayTotTransacciones[$currentM])*100;
                    $datosRow4[$currentM]['0'] = (floatval($arrayTraVip[$currentM])/$arrayTotTransacciones[$currentM])*100;
                    $datosRow5[$currentM]['0'] = (floatval($arrayTraNor[$currentM])/$arrayTotTransacciones[$currentM])*100;
                }
            }
            for ($i=0; $i<count($arrayPorTransacciones); $i++) {
                $index=$i+27;
                $columna = 'B';
                switch ($index) {
                    case 27:
                        foreach ($datosRow1 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($totaltransacciones!=0) {
                                               $totalRow=floatval($tranue/$totaltransacciones);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $totalValidator=array_reduce($datosRow1, function($carry, $item) {
                                return $carry + array_sum($item);
                            }, 0);
                            $totalRow=($totalValidator==0)?0:floatval($totalRow);
                            if ($totalRow==0) {
                                $sheet->setCellValue($columna . $index, '‎');
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }else {
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }
                            break;
                    case 28:
                        foreach ($datosRow2 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($totaltransacciones!=0) {
                                               $totalRow=floatval($travie/$totaltransacciones);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $totalValidator=array_reduce($datosRow2, function($carry, $item) {
                                return $carry + array_sum($item);
                            }, 0);
                            $totalRow=($totalValidator==0)?0:floatval($totalRow);
                            if ($totalRow==0) {
                                $sheet->setCellValue($columna . $index, '‎');
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }else {
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }

                         break;
                    case 29:
                        foreach ($datosRow3 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($totaltransacciones!=0) {
                                               $totalRow=floatval($tralea/$totaltransacciones);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $totalValidator=array_reduce($datosRow3, function($carry, $item) {
                                return $carry + array_sum($item);
                            }, 0);
                            $totalRow=($totalValidator==0)?0:floatval($totalRow);
                            if ($totalRow==0) {
                                $sheet->setCellValue($columna . $index, '‎');
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                            }else {
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }
                        break;
                    case 30:
                        foreach ($datosRow4 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0 && !is_nan($valor)) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($totaltransacciones!=0) {
                                               $suma=floatval($travip);
                                               $totalRow=floatval($suma/$totaltransacciones);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $totalValidator=array_reduce($datosRow4, function($carry, $item) {
                                return $carry + array_sum($item);
                            }, 0);
                            $totalRow=($totalValidator==0)?0:floatval($totalRow);
                            if ($totalRow==0) {
                                $sheet->setCellValue($columna . $index, '‎');
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                            }else {
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }
                    break;
                    case 31:
                        foreach ($datosRow5 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0 && !is_nan($valor)) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($totaltransacciones!=0) {
                                               $suma=floatval($tranor);
                                               $totalRow=floatval($suma/$totaltransacciones);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $totalValidator=array_reduce($datosRow5, function($carry, $item) {
                                return $carry + array_sum($item);
                            }, 0);
                            $totalRow=($totalValidator==0)?0:floatval($totalRow);
                            if ($totalRow==0) {
                                $sheet->setCellValue($columna . $index, '‎');
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                            }else {
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }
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
        $sheet->mergeCells('B32:'. $LastCell . '32');
        $sheet->getStyle('B32')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        /*TITULOS*/
        $arrayDesglose=[
            'TOTAL QUE INGRESARON O MODIFICARON DATOS EN EL MES',
            'CANTIDAD DE CLIENTES QUE BRINDARON AMBOS:  TELEFONO Y CORREO',
            '% DE CLIENTES QUE BRINDARON AMBOS: TELEFONO Y CORREO',
            'CANTIDAD DE CLIENTES QUE BRINDARON SOLO TELEFONO',
            '% DE CLIENTES QUE BRINDARON SOLO TELEFONO',
            'CANTIDAD DE CLIENTES QUE BRINDARON SOLO CORREO',
            '% DE CLIENTES QUE BRINDARON SOLO CORREO'];
        $backgroundColor = ['#D4E5FF', '#C3E2FF', '#B2DFFF', '#A1DCFF', '#90D9FF', '#7FD6FF','#6ED3FF'];
        for ($i=0; $i<count($arrayDesglose); $i++) {
            $index=$i+33;
            $sheet->setCellValue('A'.$index, $arrayDesglose[$i]);
            $sheet->getStyle('A'.$index)->getFont('Candara')->setSize(11)->setName('Candara');
            $sheet->getStyle('A'.$index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A'.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
            $sheet->getStyle('A'.$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }
        $response=$this->listTiendasDesglose($anio,$tiendas);
        $dataRegistros=$response['data'];
        $datosRow1 = []; $datosRow2 = [];$datosRow3 = [];$datosRow4 = [];$datosRow5 = [];$datosRow6 = [];$datosRow7 = [];
        for ($m = 1; $m <= 12; $m++) {
            $datosRow1[$m] = []; $datosRow2[$m] = [];$datosRow3[$m] = [];$datosRow4[$m] = [];$datosRow5[$m] = [];$datosRow6[$m] = [];$datosRow7[$m] = [];
            foreach ($ciasId as $indice => $tienda) {
                $datosRow1[$m][$tienda] = 0;
                $datosRow2[$m][$tienda] = 0;
                $datosRow3[$m][$tienda] = 0;
                $datosRow4[$m][$tienda] = 0;
                $datosRow5[$m][$tienda] = 0;
                $datosRow6[$m][$tienda] = 0;
                $datosRow7[$m][$tienda] = 0;
             }
        }
        $month=1;
        $currentM = null;
        $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;
        foreach ($dataRegistros as $indice => $row) {
            $datosRow1[$row['MESPRO']][$row['CODCIA']] = $row['TOTCLI'];
            $datosRow2[$row['MESPRO']][$row['CODCIA']] = $row['MAILTE'];
            $datosRow3[$row['MESPRO']][$row['CODCIA']] = $row['PORCE3'];
            $datosRow4[$row['MESPRO']][$row['CODCIA']] = $row['TELEFO'];
            $datosRow5[$row['MESPRO']][$row['CODCIA']] = $row['PORCE5'];
            $datosRow6[$row['MESPRO']][$row['CODCIA']] = $row['EMAIL'];
            $datosRow7[$row['MESPRO']][$row['CODCIA']] = $row['PORCE4'];
            if ($ciasId[0]!=81) {
            if ($currentM !== null && $currentM != $row['MESPRO']) {
                $datosRow1[$currentM]['0'] = $totalR1;
                $datosRow2[$currentM]['0'] = $totalR2;
                $datosRow3[$currentM]['0'] = 0;
                $datosRow4[$currentM]['0'] = $totalR4;
                $datosRow5[$currentM]['0'] = 0;
                $datosRow6[$currentM]['0'] = $totalR6;
                $datosRow7[$currentM]['0'] = 0;
                if ($totalR1!=0) {
                    $datosRow3[$currentM]['0'] = ($totalR2/$totalR1)*100;
                    $datosRow5[$currentM]['0'] = ($totalR4/$totalR1)*100;
                    $datosRow7[$currentM]['0'] = ($totalR6/$totalR1)*100;
                }
                $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;
            }
            $totalR1+= $row['TOTCLI']; $totalR2+= $row['MAILTE']; $totalR4+= $row['TELEFO'];  $totalR6+= $row['EMAIL'];
            $currentM = $row['MESPRO'];
        }
        }
        if ($ciasId[0]!=81) {
                $datosRow1[$currentM]['0'] = $totalR1;
                $datosRow2[$currentM]['0'] = $totalR2;
                $datosRow3[$currentM]['0'] = 0;
                $datosRow4[$currentM]['0'] = $totalR4;
                $datosRow5[$currentM]['0'] = 0;
                $datosRow6[$currentM]['0'] = $totalR6;
                $datosRow7[$currentM]['0'] = 0;
                if ($totalR1!=0) {
                    $datosRow3[$currentM]['0'] = ($totalR2/$totalR1)*100;
                    $datosRow5[$currentM]['0'] = ($totalR4/$totalR1)*100;
                    $datosRow7[$currentM]['0'] = ($totalR6/$totalR1)*100;
                }
            }
        for ($i=0; $i<count($arrayDesglose); $i++) {
                $columna = 'B';
                $totalRow=0;
                $index=$i+33;
                switch ($index) {
                    case 33:
                        foreach ($datosRow1 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, (int)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= (int)$valor;
                                            $contotal= $totalRow;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 34:
                        foreach ($datosRow2 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, (int)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= (int)$valor;
                                            $conmailte= $totalRow;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 35:
                    foreach ($datosRow3 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($contotal!=0) {
                                            $totalRow=floatval($conmailte/$contotal);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 36:
                        foreach ($datosRow4 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, (int)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= $valor;
                                            $contelefono= $totalRow;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 37:
                        foreach ($datosRow5 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($contotal!=0) {
                                            $totalRow=floatval($contelefono/$contotal);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 38:
                        foreach ($datosRow6 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, (int)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= $valor;
                                            $conemail= $totalRow;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 39:
                        foreach ($datosRow7 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($contotal!=0) {
                                            $totalRow=floatval($conemail/$contotal);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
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
            $sheet->mergeCells('B40:'. $LastCell . '40');
            $sheet->getStyle('B40')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
            /*TITULOS*/
            $arrayTicket=[
                'TICKET PROMEDIO DE TRANSACCIONES DE PROGRAMA DE LEALTAD',
                'TICKET PROMEDIO DE TRANSACCIONES DE CLIENTES VIP',
                'TICKET PROMEDIO DE TRANSACCIONES DE CLIENTES NORMALES',
                'TICKET PROMEDIO  GENERAL'
                ];
            $backgroundColor = ['#FFE0CC', '#FFD199','#FFD199', '#FFC266'];
            for ($i=0; $i<count($arrayTicket); $i++) {
                $index=$i+41;
                $sheet->setCellValue('A'.$index, $arrayTicket[$i]);
                $sheet->getStyle('A'.$index)->getFont('Candara')->setSize(11)->setName('Candara');
                $sheet->getStyle('A'.$index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A'.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                $sheet->getStyle('A'.$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

            }
            $response=$this->listTiendastickets($anio,$tiendas);
            $dataRegistros=$response['data'];
            $datosRow1 = []; $datosRow2 = [];$datosRow3 = [];$datosRow4 = [];
            $datosVallea = []; $datosValvip = [];$datosValnor = [];$datosValtot = [];
            for ($m = 1; $m <= 12; $m++) {
                $datosRow1[$m] = []; $datosRow2[$m] = [];$datosRow3[$m] = [];$datosRow4[$m] = [];
                $datosVallea[$m] = []; $datosValvip[$m] = [];$datosValnor[$m] = [];$datosValtot[$m] = [];
                foreach ($ciasId as $indice => $tienda) {
                    $datosRow1[$m][$tienda] = 0;
                    $datosRow2[$m][$tienda] = 0;
                    $datosRow3[$m][$tienda] = 0;
                    $datosRow4[$m][$tienda] = 0;
                    $datosVallea[$m][$tienda] = 0;
                    $datosValvip[$m][$tienda] = 0;
                    $datosValnor[$m][$tienda] = 0;
                    $datosValtot[$m][$tienda] = 0;
                }
            }
            $month=1;
            $currentM = null;
            $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalVallea=0;$totalValvip=0;$totalValnor=0;$totalValtot=0;
            foreach ($dataRegistros as $indice => $row) {
                $datosRow1[$row['MESPRO']][$row['CODCIA']] = $row['PORVLE'];
                $datosRow2[$row['MESPRO']][$row['CODCIA']] = $row['PORVVI'];
                $datosRow3[$row['MESPRO']][$row['CODCIA']] = $row['PORVNO'];
                $datosRow4[$row['MESPRO']][$row['CODCIA']] = $row['PORVTO'];
                $datosVallea[$row['MESPRO']][$row['CODCIA']] = $row['VALLEA'];
                $datosValvip[$row['MESPRO']][$row['CODCIA']] = $row['VALVIP'];
                $datosValnor[$row['MESPRO']][$row['CODCIA']] = $row['VALNOR'];
                $datosValtot[$row['MESPRO']][$row['CODCIA']] = $row['VALTOT'];
                if ($ciasId[0]!=81) {
                if ($currentM !== null && $currentM != $row['MESPRO']) {
                    $datosRow1[$currentM]['0'] = 0;
                    $datosRow2[$currentM]['0'] = 0;
                    $datosRow3[$currentM]['0'] = 0;
                    $datosRow4[$currentM]['0'] = 0;
                    if($arrayTraLea[$currentM]!=0){
                        $datosRow1[$currentM]['0'] = round(floatval($totalVallea/$arrayTraLea[$currentM]),2);
                    }
                    if($arrayTraVip[$currentM]!=0){
                        $datosRow2[$currentM]['0'] = round(floatval($totalValvip/$arrayTraVip[$currentM]),2);
                    }
                    if($arrayTraNor[$currentM]!=0){
                        $datosRow3[$currentM]['0'] = round(floatval($totalValnor/$arrayTraNor[$currentM]),2);
                    }
                    if($arrayTotTransacciones[$currentM]!=0){
                        $datosRow4[$currentM]['0'] = round(floatval($totalValtot/$arrayTotTransacciones[$currentM]),2);
                    }
                    $totalVallea=0;$totalValvip=0;$totalValnor=0;$totalValtot=0;
                }
                $totalVallea+= $row['VALLEA']; $totalValvip+= $row['VALVIP']; $totalValnor+= $row['VALNOR'];  $totalValtot+= $row['VALTOT'];
                $currentM = $row['MESPRO'];
            }
            }
            if ($ciasId[0]!=81) {
                    $datosRow1[$currentM]['0'] = 0;
                    $datosRow2[$currentM]['0'] = 0;
                    $datosRow3[$currentM]['0'] = 0;
                    $datosRow4[$currentM]['0'] = 0;
                    if($arrayTraLea[$currentM]!=0){
                        $datosRow1[$currentM]['0'] = round(floatval($totalVallea/$arrayTraLea[$currentM]),2);
                    }
                    if($arrayTraVip[$currentM]!=0){
                        $datosRow2[$currentM]['0'] = round(floatval($totalValvip/$arrayTraVip[$currentM]),2);
                    }
                    if($arrayTraNor[$currentM]!=0){
                        $datosRow3[$currentM]['0'] = round(floatval($totalValnor/$arrayTraNor[$currentM]),2);
                    }
                    if($arrayTotTransacciones[$currentM]!=0){
                        $datosRow4[$currentM]['0'] = round(floatval($totalValtot/$arrayTotTransacciones[$currentM]),2);
                    }
                }
            for ($i=0; $i<count($arrayTicket); $i++){
                $index=$i+41;
                $totalRowVal = 0;
                $totalRowTra = 0;
                $totalRow=0;
                $columna = 'B';
                switch ($index) {
                    case 41:
                        foreach ($datosRow1 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, 'D.'.(float)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= $valor;

                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            foreach ($datosVallea as $indice => $row) {
                                if (is_array($row)) {
                                        foreach ($row as $valor) {
                                            $totalRowVal+= $valor;
                                            $totalRowTra=$tralea;
                                        }
                                    }
                            }
                            $promedio=0;
                            if ($totalRowTra!=0) {
                                $promedio=$totalRowVal/$totalRowTra;
                            }
                            $sheet->setCellValue($columna . $index, 'D.'.round(floatval($promedio),2));
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 42:
                        foreach ($datosRow2 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, 'D.'.(float)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= $valor;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            foreach ($datosValvip as $indice => $row) {
                                if (is_array($row)) {
                                        foreach ($row as $valor) {
                                            $totalRowVal+= $valor;
                                            $totalRowTra=$travip;
                                        }
                                    }
                            }
                            $promedio=0;
                            if ($totalRowTra!=0) {
                                $promedio=$totalRowVal/$totalRowTra;
                            }
                            $sheet->setCellValue($columna . $index, 'D.'.round(floatval($promedio),2));
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 43:
                        foreach ($datosRow3 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, 'D.'.(float)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= $valor;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            foreach ($datosValnor as $indice => $row) {
                                if (is_array($row)) {
                                        foreach ($row as $valor) {
                                            $totalRowVal+= $valor;
                                            $totalRowTra=$tranor;
                                        }
                                    }
                            }
                            $promedio=0;
                            if ($totalRowTra!=0) {
                                $promedio=$totalRowVal/$totalRowTra;
                            }
                            $sheet->setCellValue($columna . $index, 'D.'.round(floatval($promedio),2));
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                break;
                case 44:
                    foreach ($datosRow4 as $indice => $row) {
                        if (is_array($row)) {
                                foreach ($row as $valor) {
                                    if ($valor!=0) {
                                        $sheet->setCellValue($columna . $index, 'D.'.(float)$valor);
                                        $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                        $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                        $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                        $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        //$totalRow+= $valor;
                                    }else{
                                        $sheet->setCellValue($columna . $index, '‎');
                                        $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    }
                                    $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                    $columna++;
                                }
                            }
                        }
                        foreach ($datosValtot as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        $totalRow+= $valor;
                                        $totalRowTra=$totaltransacciones;
                                    }
                                }
                        }
                        $promedio=0;
                        if ($totalRowTra!=0) {
                            $promedio=$totalRow/$totalRowTra;
                        }
                        $sheet->setCellValue($columna . $index, 'D.'.round(floatval($promedio),2));
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                    default:
                        # code...
                        break;
                }
            }

            $sheet->freezePane('B3');
            $writer = new Xlsx($spreadsheet);
            ob_clean();
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="ProgramaLealtad-Tiendas.xlsx"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            exit;
    }
    //DEV
    private function listTiendasRegistros2(string $anio, string $tiendas): array
    {
        $sql="SELECT CODCIA, ANOPRO, MESPRO, TOTCLI, CLIVIE, CLINUE,TOTMES,
        CLIVIP, CLINOR,ACULEA,ACUVIP,ACUNOR FROM LBPRDDAT/LO2286
        WHERE ANOPRO=$anio AND CODCIA IN($tiendas) ORDER BY ANOPRO, MESPRO,CODCIA";
        $result=odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CLIVIE']=(int)$row['CLIVIE'];
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listTiendasTransacciones2(string $anio, string $tiendas): array
    {
        $sql="SELECT CODCIA, ANOPRO, MESPRO, TRANUE, TRAVIE,TOTLEA,
        TRAVIP,TRANOR, TOTTRA,TACULE,TACUVI,TACUNO, PORLEA,PORVIP,PORNOR
        FROM LBPRDDAT/LO2286 WHERE
        ANOPRO=$anio AND CODCIA IN($tiendas)  ORDER BY ANOPRO, MESPRO,CODCIA";
        $result=odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listTiendasTransaccionesPor2(string $anio, string $tiendas): array
    {
        $sql="SELECT CODCIA, ANOPRO, MESPRO, PORCE6, PORCE7, PORCE8, PORCE9,
        PORCE0 FROM LBPRDDAT/LO2286 WHERE ANOPRO=$anio AND CODCIA IN($tiendas) ORDER BY ANOPRO,
        MESPRO,CODCIA";
        $result=odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listTiendasTickets2(string $anio, string $tiendas): array
    {
        $sql="SELECT CODCIA, ANOPRO, MESPRO, PORVLE, PORVVI,PORVNO, PORVTO FROM
        LBPRDDAT/LO2286 WHERE ANOPRO=$anio AND CODCIA IN($tiendas)
         ORDER BY ANOPRO, MESPRO,CODCIA";
        $result=odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listTiendasDesglose2(string $anio, string $tiendas): array
    {
        $sql="SELECT CODCIA, ANOPRO, MESPRO, TOTCLI, MAILTE, PORCE3, EMAIL,
        PORCE4, TELEFO, PORCE5 FROM LBPRDDAT/LO2286 WHERE ANOPRO=$anio AND CODCIA IN($tiendas)
         ORDER BY ANOPRO, MESPRO,CODCIA";
        $result=odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function exportExcel2(string $anio,string $tiendas)
    {
        $sql="SELECT T2.CODSEC,LO0705.CODCIA, LO0705.NOMCIA FROM LBPRDDAT/LO0705
        INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA =LO0705.CODCIA AND T2.CODCIA IN($tiendas)
        ORDER BY LO0705.CODCIA";
        $result=odbc_exec($this->db->getConnection(), $sql);

         //PROMEDIOS TRANSACCIONES
        $prolea=0;
        $arrayProLea=[];
        $provip=0;
        $arrayProVip=[];
        $pronor=0;
        $arrayProNor=[];

        $tralea=0;
        $arrayTraLea=[];
        $travip=0;
        $arrayTraVip=[];
        $tranor=0;
        $arrayTraNor=[];
        //TRANSACCIONES
        $totaltransacciones=0;
        $arrayTotTransacciones=[];
        $tranue=0;
        $arrayTraNue=[];
        $travie=0;
        $arrayTraVie=[];
        //CONTACTO
        $contotal=0;
        $arrayConTotal=[];
        $conmailte=0;
        $arrayConMailte=[];
        $contelefono=0;
        $arrayConTelefono=[];
        $conemail=0;
        $arrayConEmail=[];
        //

        $cias = [];
        $ciasId=[];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $ciasId[$i] = $row['CODCIA'];
            $cias[$i] = $row['NOMCIA'];
            $i++;
        }
        if ($ciasId[0]!=81) {
            array_push($ciasId, 0);
            array_push($cias, 'TOTAL');
        }
        $ciasLength = count($cias);
        $limit = 12 * $ciasLength;
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $meses = ['ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE','TOTAL'];
        $columnaInicial = 2;
        $sheet->setCellValue('A1', 'METRICAS PROGRAMA DE LEALTAD - TIENDAS');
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
            $posicion= (array_search($mes, $meses))+1;
            if ($posicion%2==0) {
                $sheet->getStyle($cellCoordinate)->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);
                $sheet->getStyle('1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('F2F2F2');
            }
            $columnaActual = $columnaInicial + ($indice * $ciasLength);
            $sheet->getStyle('1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('1')->getFont('Candara')->setSize(18)->setName('Candara');
            if ($mes=='TOTAL'){
                $sheet->setCellValueByColumnAndRow($columnaActual, 2, '‎ TOTALES ‎');
            }else{
                $sheet->setCellValueByColumnAndRow($columnaActual, 1, $mes);
                if ($ciasLength > 1){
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
               $sheet->getStyle($cellPosition)->getFont('Candara')->setSize(15)->setName('Candara');
                $cellCoordinate = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cellPosition) . '2';
                if ($cias[$i] == "TOTAL") {
                    $sheet->getStyle($cellCoordinate)->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB(Color::COLOR_BLACK);
                    $sheet->getStyle($cellCoordinate)->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
                }else {
                    $sheet->getStyle($cellCoordinate)->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('F2F2F2');
                }
            }
        }
        $cellPosition =12 * $ciasLength + 2;
        $sheet->getColumnDimensionByColumn($cellPosition)->setAutoSize(true);
        $LastCell = $sheet->getHighestColumn(2);
        $sheet->getStyle($LastCell.'2')->getFont('Candara')->setSize(16)->setName('Candara');
        $sheet->getStyle($LastCell.'2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle($LastCell.'2')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
         /*MODULO REGISTROS*/
         $sheet->setCellValue('A3', 'REGISTROS');
         $sheet->getStyle('A3')->getFont('Candara')->setSize(14)->setName('Candara');
         $sheet->getStyle('A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
         $sheet->getStyle('A3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
         $sheet->getStyle('A3')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
         $sheet->getColumnDimensionByColumn('1')->setAutoSize(true);
         $sheet->mergeCells('B3:'. $LastCell . '3');
         $sheet->getStyle('B3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
         /*TITULOS*/
         $arrayRegistros=['PROGRAMAS LEALTAD NUEVOS',
                             'ACTUALIZADOS A PROGRAMA LEALTAD',
                             'TOTAL DE CLIENTES EN EL PROGRAMA DE LEALTAD',
                             'CLIENTES VIP',
                             'CLIENTES NORMALES',
                             'TOTAL REGISTROS DEL MES',
                             'ACUMULADOS PROGRAMA LEALTAD',
                             'ACUMULADOS VIP',
                             'ACUMULADOS NORMALES'];
         //$backgroundColor = ['#F4E8FF', '#EED4FF', '#E8C1FF', '#D2A8FF','#CDB4FF','#C0A1FF'];
         $backgroundColor = ['#F4E8FF','#F4E8FF','#F4E8FF', '#EED4FF','#EED4FF','#EED4FF', '#E8C1FF','#E8C1FF', '#E8C1FF'];
         for ($i=0; $i<count($arrayRegistros); $i++) {
             $index=$i+4;
             $sheet->setCellValue('A'.$index, $arrayRegistros[$i]);
             $sheet->getStyle('A'.$index)->getFont('Candara')->setSize(11)->setName('Candara');
             $sheet->getStyle('A'.$index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
             $sheet->getStyle('A'.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
             $sheet->getStyle('A'.$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

         }
         $response=$this->listTiendasRegistros($anio,$tiendas);
         $dataRegistros=$response['data'];
         $datosRow1 = []; $datosRow2 = [];$datosRow3 = [];$datosRow4 = [];$datosRow5 = []; $datosRow6 = []; $datosRow7 = []; $datosRow8 = []; $datosRow9 = [];
         for ($m = 1; $m <= 12; $m++) {
             $datosRow1[$m] = []; $datosRow2[$m] = [];$datosRow3[$m] = [];$datosRow4[$m] = [];$datosRow5[$m] = [];$datosRow6[$m] = [];$datosRow7[$m] = [];$datosRow8[$m] = [];$datosRow9[$m] = [];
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
         $month=1;
         $currentM = null;
         $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;$totalR8=0;$totalR9=0;
         foreach ($dataRegistros as $indice => $row) {
             $datosRow1[$row['MESPRO']][$row['CODCIA']] = $row['CLINUE'];
             $datosRow2[$row['MESPRO']][$row['CODCIA']] = $row['CLIVIE'];
             $datosRow3[$row['MESPRO']][$row['CODCIA']] = $row['TOTCLI'];
             $datosRow4[$row['MESPRO']][$row['CODCIA']] = $row['CLIVIP'];
             $datosRow5[$row['MESPRO']][$row['CODCIA']] = $row['CLINOR'];
             $datosRow6[$row['MESPRO']][$row['CODCIA']] = $row['TOTMES'];
             $datosRow7[$row['MESPRO']][$row['CODCIA']] = $row['ACULEA'];
             $datosRow8[$row['MESPRO']][$row['CODCIA']] = $row['ACUVIP'];
             $datosRow9[$row['MESPRO']][$row['CODCIA']] = $row['ACUNOR'];
             if ($ciasId[0]!=81) {
                if ($currentM !== null && $currentM != $row['MESPRO']){
                    $datosRow1[$currentM]['0'] = $totalR1;
                    $datosRow2[$currentM]['0'] = $totalR2;
                    $datosRow3[$currentM]['0'] = $totalR3;
                    $arrayProLea[$currentM]=$totalR3;
                    $datosRow4[$currentM]['0'] = $totalR4;
                    $arrayProVip[$currentM]=$totalR4;
                    $datosRow5[$currentM]['0'] = $totalR5;
                    $arrayProNor[$currentM]=$totalR5;
                    $datosRow6[$currentM]['0'] = $totalR6;
                    $datosRow7[$currentM]['0'] = $totalR7;
                    $datosRow8[$currentM]['0'] = $totalR8;
                    $datosRow9[$currentM]['0'] = $totalR9;
                    $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;$totalR8=0;$totalR9=0;
                }
                $totalR1 += $row['CLINUE'];$totalR2 += $row['CLIVIE'];$totalR3 += $row['TOTCLI'];$totalR4 += $row['CLIVIP'];$totalR5 += $row['CLINOR'];$totalR6 += $row['TOTMES'];$totalR7 += $row['ACULEA'];$totalR8 += $row['ACUVIP'];$totalR9 += $row['ACUNOR'];
                $currentM = $row['MESPRO'];
            }
         }

         if ($ciasId[0]!=81) {
            $datosRow1[$currentM]['0'] = $totalR1;
            $datosRow2[$currentM]['0'] = $totalR2;
            $datosRow3[$currentM]['0'] = $totalR3;
            $datosRow4[$currentM]['0'] = $totalR4;
            $datosRow5[$currentM]['0'] = $totalR5;
            $datosRow6[$currentM]['0'] = $totalR6;
            $datosRow7[$currentM]['0'] = $totalR7;
            $datosRow8[$currentM]['0'] = $totalR8;
            $datosRow9[$currentM]['0'] = $totalR9;
            $arrayProLea[$currentM]=$totalR3;
            $arrayProVip[$currentM]=$totalR4;
            $arrayProNor[$currentM]=$totalR5;
         }
         for ($i=0; $i<count($arrayRegistros); $i++) {
             $index=$i+4;
             $totalRow=0;
             $columna = 'B';
             switch ($index) {
                 case 4:
                     foreach ($datosRow1 as $indice => $row) {
                     if (is_array($row)) {
                             foreach ($row as $valor) {
                                 if ($valor!=0) {
                                     $sheet->setCellValue($columna . $index, (int)$valor);
                                     $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                     $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                     $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                     $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     if ($ciasId[0]!=81) {
                                        if ($row['0']!=$valor) {
                                            $totalRow+= $valor;
                                        }
                                     }else {
                                        $totalRow+= $valor;
                                     }

                                 }else{
                                     $sheet->setCellValue($columna . $index, '‎');
                                     $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                 }
                                 $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                 $columna++;
                             }
                         }
                     }
                     $sheet->setCellValue($columna . $index, $totalRow);
                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                     $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                     $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                     $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                     $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                     break;
                 case 5:
                     foreach ($datosRow2 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                         break;
                 case 6:
                     foreach ($datosRow3 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $prolea= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $prolea= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                         break;
                 case 7:
                     foreach ($datosRow4 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $provip= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $provip= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                         break;
                 case 8:
                     foreach ($datosRow5 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $pronor= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $pronor= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                         break;
                 case 9:
                     foreach ($datosRow6 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                 break;
                 case 10:
                     foreach ($datosRow7 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                                $firstCia=$ciasId[0];
                                if ($row[$firstCia]!=0 ) {
                                    $totalRow=0;
                                    foreach ($ciasId as $indice => $tienda) {
                                        if ($tienda!=0) {
                                            $totalRow += floatval($row[$tienda]);
                                        }
                                    }
                                }
                             }
                         }
                        $sheet->setCellValue($columna . $index,  $totalRow);
                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                        $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                        $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                        $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                 break;
                 case 11:
                     foreach ($datosRow8 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                                $firstCia=$ciasId[0];
                                if ($row[$firstCia]!=0 ) {
                                    $totalRow=0;
                                    foreach ($ciasId as $indice => $tienda) {
                                        if ($tienda!=0) {
                                            $totalRow += floatval($row[$tienda]);
                                        }
                                    }
                                  }
                             }
                         }
                         $sheet->setCellValue($columna . $index,  $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                 case 12:
                     foreach ($datosRow9 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                                 $firstCia=$ciasId[0];
                                 if ($row[$firstCia]!=0 ) {
                                    $totalRow=0;
                                    foreach ($ciasId as $indice => $tienda) {
                                        if ($tienda!=0) {
                                            $totalRow += floatval($row[$tienda]);
                                        }
                                    }
                                  }
                             }
                         }
                         $sheet->setCellValue($columna . $index,  $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                   break;
                 default:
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
         $sheet->mergeCells('B13:'. $LastCell . '13');
         $sheet->getStyle('B13')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
         /*TITULOS*/
         $arrayTransacciones=['PROGRAMAS LEALTAD NUEVOS',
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
         $backgroundColor =['#DAEFFB', '#DAEFFB','#DAEFFB', '#BFECE0', '#BFECE0', '#BFECE0','#BFECE0','#ADEAAE','#ADEAAE','#9BE88C','#9BE88C','#9BE88C'];
         for ($i=0; $i<count($arrayTransacciones); $i++) {
             $index=$i+14;
             $sheet->setCellValue('A'.$index, $arrayTransacciones[$i]);
             $sheet->getStyle('A'.$index)->getFont('Candara')->setSize(11)->setName('Candara');
             $sheet->getStyle('A'.$index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
             $sheet->getStyle('A'.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
             $sheet->getStyle('A'.$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

         }
         $response=$this->listTiendasTransacciones($anio,$tiendas);
         $dataRegistros=$response['data'];
         $datosRow1 = []; $datosRow2 = [];$datosRow3 = [];$datosRow4 = [];$datosRow5 = []; $datosRow6 = [];$datosRow7 = [];$datosRow8 = []; $datosRow9 = []; $datosRow10= [];$datosRow11 = [];$datosRow12 = [];
            for ($m = 1; $m <= 12; $m++) {
                $datosRow1[$m] = []; $datosRow2[$m] = [];$datosRow3[$m] = [];$datosRow4[$m] = [];$datosRow5[$m] = [];$datosRow6[$m] = [];$datosRow7[$m] = [];$datosRow8[$m] = []; $datosRow9[$m] = [];$datosRow10[$m] = [];$datosRow11[$m] = [];$datosRow12[$m] = [];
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
                    $datosRow10[$m][$tienda] = 0;
                    $datosRow11[$m][$tienda] = 0;
                    $datosRow12[$m][$tienda] = 0;
                }
            }
         $month=1;
         $currentM = null;
         $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;$totalR8=0;$totalR9=0;$totalR10=0;$totalR11=0;$totalR12=0;
         foreach ($dataRegistros as $indice => $row) {
                $datosRow1[$row['MESPRO']][$row['CODCIA']] = $row['TRANUE'];
                $datosRow2[$row['MESPRO']][$row['CODCIA']] = $row['TRAVIE'];
                $datosRow3[$row['MESPRO']][$row['CODCIA']] = $row['TOTLEA'];
                $datosRow4[$row['MESPRO']][$row['CODCIA']] = $row['TRAVIP'];
                $datosRow5[$row['MESPRO']][$row['CODCIA']] = $row['TRANOR'];
                $datosRow6[$row['MESPRO']][$row['CODCIA']] = $row['TOTTRA'];
                $datosRow7[$row['MESPRO']][$row['CODCIA']] = $row['PORLEA'];
                $datosRow8[$row['MESPRO']][$row['CODCIA']] = $row['PORVIP'];
                $datosRow9[$row['MESPRO']][$row['CODCIA']] = $row['PORNOR'];
                $datosRow10[$row['MESPRO']][$row['CODCIA']] = $row['TACULE'];
                $datosRow11[$row['MESPRO']][$row['CODCIA']] = $row['TACUVI'];
                $datosRow12[$row['MESPRO']][$row['CODCIA']] = $row['TACUNO'];
                if ($ciasId[0]!=81) {
                    if ($currentM !== null && $currentM != $row['MESPRO']) {
                        $datosRow1[$currentM]['0'] = $totalR1;
                        $arrayTraNue[$currentM]=$totalR1;
                        $datosRow2[$currentM]['0'] = $totalR2;
                        $arrayTraVie[$currentM]=$totalR2;
                        $datosRow3[$currentM]['0'] = $totalR3;
                        $arrayTraLea[$currentM]=$totalR3;
                        $datosRow4[$currentM]['0'] = $totalR4;
                        $arrayTraVip[$currentM]=$totalR4;
                        $datosRow5[$currentM]['0'] = $totalR5;
                        $arrayTraNor[$currentM]=$totalR5;
                        $datosRow6[$currentM]['0'] = $totalR6;
                        $arrayTotTransacciones[$currentM]=$totalR6;
                        $datosRow7[$currentM]['0'] = 0;
                        $datosRow8[$currentM]['0'] = 0;
                        $datosRow9[$currentM]['0'] = 0;
                       if ($arrayProLea[$currentM] != 0) {
                           $datosRow7[$currentM]['0'] = $totalR3/$arrayProLea[$currentM];
                       }
                       if ($arrayProVip[$currentM] != 0) {
                           $datosRow8[$currentM]['0'] = $totalR4/$arrayProVip[$currentM];
                       }
                       if ($arrayProNor[$currentM] != 0) {
                           $datosRow9[$currentM]['0'] = $totalR5/$arrayProNor[$currentM];
                       }
                        $datosRow10[$currentM]['0'] = $totalR10;
                        $datosRow11[$currentM]['0'] = $totalR11;
                        $datosRow12[$currentM]['0'] = $totalR12;
                        $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;$totalR8=0;$totalR9=0;$totalR10=0;$totalR11=0;$totalR12=0;
                    }
                       $totalR1+= $row['TRANUE']; $totalR2+= $row['TRAVIE']; $totalR3+= $row['TOTLEA']; $totalR4+= $row['TRAVIP']; $totalR5+= $row['TRANOR']; $totalR6+= $row['TOTTRA']; $totalR7+= $row['PORLEA']; $totalR8+= $row['PORVIP']; $totalR9+= $row['PORNOR']; $totalR10+= $row['TACULE']; $totalR11+= $row['TACUVI']; $totalR12+= $row['TACUNO'];
                       $currentM = $row['MESPRO'];
                 }

         }
         if ($ciasId[0]!=81) {
         $datosRow1[$currentM]['0'] = $totalR1;
         $arrayTraNue[$currentM]=$totalR1;
         $datosRow2[$currentM]['0'] = $totalR2;
         $arrayTraVie[$currentM]=$totalR2;
         $datosRow3[$currentM]['0'] = $totalR3;
         $arrayTraLea[$currentM]=$totalR3;
         $datosRow4[$currentM]['0'] = $totalR4;
         $arrayTraVip[$currentM]=$totalR4;
         $datosRow5[$currentM]['0'] = $totalR5;
         $arrayTraNor[$currentM]=$totalR5;
         $datosRow6[$currentM]['0'] = $totalR6;
         $arrayTotTransacciones[$currentM]=$totalR6;
         $datosRow7[$currentM]['0'] =0;
         $datosRow8[$currentM]['0'] = 0;
         $datosRow9[$currentM]['0'] =0;
            if ($arrayProLea[$currentM] != 0) {
                $datosRow7[$currentM]['0'] = $totalR3/$arrayProLea[$currentM];
            }
            if ($arrayProVip[$currentM] != 0) {
                $datosRow8[$currentM]['0'] = $totalR4/$arrayProVip[$currentM];
            }
            if ($arrayProNor[$currentM] != 0) {
                $datosRow9[$currentM]['0'] = $totalR5/$arrayProNor[$currentM];
            }
         $datosRow10[$currentM]['0'] = $totalR10;
         $datosRow11[$currentM]['0'] = $totalR11;
         $datosRow12[$currentM]['0'] = $totalR12;
        }
         for ($i=0; $i<count($arrayTransacciones); $i++) {
             $index=$i+14;
             $totalRow=0;
             $columna = 'B';
             switch ($index) {
                 case 14:
                     foreach ($datosRow1 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $tranue= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $tranue= $totalRow;
                                         }
                                    }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                      break;
                 case 15:
                     foreach ($datosRow2 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $travie= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $travie= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                       break;
                 case 16:
                     foreach ($datosRow3 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $tralea=$totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $tralea=$totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $tralea=$totalRow;
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                       break;
                 case 17:
                     foreach ($datosRow4 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $travip=$totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $travip=$totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $travip=$totalRow;
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                break;
                 case 18:
                     foreach ($datosRow5 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                $tranor= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $tranor= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $tranor=$totalRow;
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                      break;
                     case 19:
                     foreach ($datosRow6 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, (int)$valor);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($ciasId[0]!=81) {
                                            if ($row['0']!=$valor) {
                                                $totalRow+= $valor;
                                                 $totaltransacciones= $totalRow;
                                            }
                                         }else {
                                            $totalRow+= $valor;
                                            $totaltransacciones= $totalRow;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                      break;
                 case 20:
                     foreach ($datosRow7 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($prolea!=0) {
                                            $totalRow=floatval($tralea/$prolea)/100;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                        $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                        $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                 case 21:
                     foreach ($datosRow8 as $indice => $row) {
                         if (is_array($row)) {
                                 foreach ($row as $valor) {
                                     if ($valor!=0) {
                                         $sheet->setCellValue($columna . $index,  ((float)$valor)/100);
                                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                         $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                         $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                         if ($provip!=0) {
                                            $totalRow=floatval($travip/$provip)/100;
                                         }
                                     }else{
                                         $sheet->setCellValue($columna . $index, '‎');
                                         $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                     }
                                     $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                     $columna++;
                                 }
                             }
                         }
                         $sheet->setCellValue($columna . $index, $totalRow);
                         $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                         $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                        $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                        $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                 case 22:
                        foreach ($datosRow9 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index,  ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            if ($pronor!=0) {
                                                $totalRow=floatval($tranor/$pronor)/100;
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                           $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                           $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                           $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                           break;
                 case 23:
                        foreach ($datosRow10 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, (int)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                    $firstCia=$ciasId[0];
                                    if ($row[$firstCia]!=0 ) {
                                        $totalRow=0;
                                       foreach ($ciasId as $indice => $tienda) {
                                           if ($tienda!=0) {
                                               $totalRow += floatval($row[$tienda]);
                                           }
                                       }
                                     }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                         break;
                 case 24:
                        foreach ($datosRow11 as $indice => $row) {
                                if (is_array($row)) {
                                        foreach ($row as $valor) {
                                            if ($valor!=0) {
                                                $sheet->setCellValue($columna . $index, (int)$valor);
                                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            }else{
                                                $sheet->setCellValue($columna . $index, '‎');
                                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            }
                                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                            $columna++;
                                        }
                                        $firstCia=$ciasId[0];
                                        if ($row[$firstCia]!=0 ) {
                                            $totalRow=0;
                                           foreach ($ciasId as $indice => $tienda) {
                                               if ($tienda!=0) {
                                                   $totalRow += floatval($row[$tienda]);
                                               }
                                           }
                                         }
                                    }
                                }
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 25:
                            foreach ($datosRow12 as $indice => $row) {
                                    if (is_array($row)) {
                                            foreach ($row as $valor) {
                                                if ($valor!=0) {
                                                    $sheet->setCellValue($columna . $index, (int)$valor);
                                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                                    $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                                    $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                                }else{
                                                    $sheet->setCellValue($columna . $index, '‎');
                                                    $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                                }
                                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                                $columna++;
                                            }
                                            $firstCia=$ciasId[0];
                                            if ($row[$firstCia]!=0 ) {
                                                $totalRow=0;
                                               foreach ($ciasId as $indice => $tienda) {
                                                   if ($tienda!=0) {
                                                       $totalRow += floatval($row[$tienda]);
                                                   }
                                               }
                                             }
                                        }
                                    }
                                    $sheet->setCellValue($columna . $index, $totalRow);
                                    $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                    $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                    $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                    $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                    $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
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
        $sheet->mergeCells('B26:'. $LastCell . '26');
        $sheet->getStyle('B26')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        /*TITULOS*/
            $arrayPorTransacciones=[
                '% DE TRANSACCIONES CON NUEVOS REGISTROS VS TOTAL DE TRANSACCIONES',
                '% DE TRANSACCIONES CON ACTUALIZACION  DE DATOS VS TOTAL DE TRANSACCIONES',
                '% DE TRANSACCIONES DE PROGRAMA LEALTAD',
                '% DE TRANSACCIONES DE CLIENTES VIP',
                '% DE TRANSACCIONES DE CLIENTES NORMALES'
              ];
            $backgroundColor = [ '#FBFFCC', '#FAFF99','#F9FF66','#F8FF33','#F7FF00'];
            for ($i=0; $i<count($arrayPorTransacciones); $i++) {
                $index=$i+27;
                $sheet->setCellValue('A'.$index, $arrayPorTransacciones[$i]);
                $sheet->getStyle('A'.$index)->getFont('Candara')->setSize(11)->setName('Candara');
                $sheet->getStyle('A'.$index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A'.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                $sheet->getStyle('A'.$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            }
            $response=$this->listTiendasTransaccionesPor($anio,$tiendas);
            $dataRegistros=$response['data'];
            $datosRow1 = []; $datosRow2 = [];$datosRow3 = [];$datosRow4 = []; $datosRow5 = [];
            for ($m = 1; $m <= 12; $m++) {
                $datosRow1[$m] = []; $datosRow2[$m] = [];$datosRow3[$m] = [];$datosRow4[$m] = []; $datosRow5[$m] = [];
                foreach ($ciasId as $indice => $tienda) {
                    $datosRow1[$m][$tienda] = 0;
                    $datosRow2[$m][$tienda] = 0;
                    $datosRow3[$m][$tienda] = 0;
                    $datosRow4[$m][$tienda] = 0;
                    $datosRow5[$m][$tienda] = 0;
                 }
            }
            $currentM=null;
            foreach ($dataRegistros as $indice => $row) {
                $datosRow1[$row['MESPRO']][$row['CODCIA']] = $row['PORCE6'];
                $datosRow2[$row['MESPRO']][$row['CODCIA']] = $row['PORCE7'];
                $datosRow3[$row['MESPRO']][$row['CODCIA']] = $row['PORCE8'];
                if(floatval($row['TOTTRA'])!=0){
                    $datosRow4[$row['MESPRO']][$row['CODCIA']] = (floatval($row['TRAVIP'])/floatval($row['TOTTRA']))*100;
                    $datosRow5[$row['MESPRO']][$row['CODCIA']] = (floatval($row['TRANOR'])/floatval($row['TOTTRA']))*100;
                }else {
                    $datosRow4[$row['MESPRO']][$row['CODCIA']] = 0;
                    $datosRow5[$row['MESPRO']][$row['CODCIA']] = 0;
                }


                if ($ciasId[0]!=81) {
                if ($currentM !== null && $currentM != $row['MESPRO']) {
                    $datosRow1[$currentM]['0'] =0;
                    $datosRow2[$currentM]['0'] =0;
                    $datosRow3[$currentM]['0'] =0;
                    $datosRow4[$currentM]['0'] =0;
                    $datosRow5[$currentM]['0'] =0;
                    if($arrayTotTransacciones[$currentM]!=0){
                        $datosRow1[$currentM]['0'] = ($arrayTraNue[$currentM]/$arrayTotTransacciones[$currentM])*100;
                        $datosRow2[$currentM]['0'] = ($arrayTraVie[$currentM]/$arrayTotTransacciones[$currentM])*100;
                        $datosRow3[$currentM]['0'] = ($arrayTraLea[$currentM]/$arrayTotTransacciones[$currentM])*100;
                        $datosRow4[$currentM]['0'] = (floatval($arrayTraVip[$currentM])/$arrayTotTransacciones[$currentM])*100;
                        $datosRow5[$currentM]['0'] = (floatval($arrayTraNor[$currentM])/$arrayTotTransacciones[$currentM])*100;
                    }
                }
                $currentM = $row['MESPRO'];
                }
            }
            if ($ciasId[0]!=81) {
                $datosRow1[$currentM]['0'] =0;
                $datosRow2[$currentM]['0'] =0;
                $datosRow3[$currentM]['0'] =0;
                $datosRow4[$currentM]['0'] =0;
                $datosRow5[$currentM]['0'] =0;
                if($arrayTotTransacciones[$currentM]!=0){
                    $datosRow1[$currentM]['0'] = ($arrayTraNue[$currentM]/$arrayTotTransacciones[$currentM])*100;
                    $datosRow2[$currentM]['0'] = ($arrayTraVie[$currentM]/$arrayTotTransacciones[$currentM])*100;
                    $datosRow3[$currentM]['0'] = ($arrayTraLea[$currentM]/$arrayTotTransacciones[$currentM])*100;
                    $datosRow4[$currentM]['0'] = (floatval($arrayTraVip[$currentM])/$arrayTotTransacciones[$currentM])*100;
                    $datosRow5[$currentM]['0'] = (floatval($arrayTraNor[$currentM])/$arrayTotTransacciones[$currentM])*100;
                }
            }
            for ($i=0; $i<count($arrayPorTransacciones); $i++) {
                $index=$i+27;
                $columna = 'B';
                switch ($index) {
                    case 27:
                        foreach ($datosRow1 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($totaltransacciones!=0) {
                                               $totalRow=floatval($tranue/$totaltransacciones);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $totalValidator=array_reduce($datosRow1, function($carry, $item) {
                                return $carry + array_sum($item);
                            }, 0);
                            $totalRow=($totalValidator==0)?0:floatval($totalRow);
                            if ($totalRow==0) {
                                $sheet->setCellValue($columna . $index, '‎');
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }else {
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }
                            break;
                    case 28:
                        foreach ($datosRow2 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($totaltransacciones!=0) {
                                               $totalRow=floatval($travie/$totaltransacciones);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $totalValidator=array_reduce($datosRow2, function($carry, $item) {
                                return $carry + array_sum($item);
                            }, 0);
                            $totalRow=($totalValidator==0)?0:floatval($totalRow);
                            if ($totalRow==0) {
                                $sheet->setCellValue($columna . $index, '‎');
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }else {
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }

                         break;
                    case 29:
                        foreach ($datosRow3 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($totaltransacciones!=0) {
                                               $totalRow=floatval($tralea/$totaltransacciones);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $totalValidator=array_reduce($datosRow3, function($carry, $item) {
                                return $carry + array_sum($item);
                            }, 0);
                            $totalRow=($totalValidator==0)?0:floatval($totalRow);
                            if ($totalRow==0) {
                                $sheet->setCellValue($columna . $index, '‎');
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                            }else {
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }
                        break;
                    case 30:
                        foreach ($datosRow4 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0 && !is_nan($valor)) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($totaltransacciones!=0) {
                                               $suma=floatval($travip);
                                               $totalRow=floatval($suma/$totaltransacciones);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $totalValidator=array_reduce($datosRow4, function($carry, $item) {
                                return $carry + array_sum($item);
                            }, 0);
                            $totalRow=($totalValidator==0)?0:floatval($totalRow);
                            if ($totalRow==0) {
                                $sheet->setCellValue($columna . $index, '‎');
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                            }else {
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }
                    break;
                    case 31:
                        foreach ($datosRow5 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0 && !is_nan($valor)) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($totaltransacciones!=0) {
                                               $suma=floatval($tranor);
                                               $totalRow=floatval($suma/$totaltransacciones);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $totalValidator=array_reduce($datosRow5, function($carry, $item) {
                                return $carry + array_sum($item);
                            }, 0);
                            $totalRow=($totalValidator==0)?0:floatval($totalRow);
                            if ($totalRow==0) {
                                $sheet->setCellValue($columna . $index, '‎');
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                            }else {
                                $sheet->setCellValue($columna . $index, $totalRow);
                                $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                             }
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
        $sheet->mergeCells('B32:'. $LastCell . '32');
        $sheet->getStyle('B32')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
        /*TITULOS*/
        $arrayDesglose=[
            'TOTAL QUE INGRESARON O MODIFICARON DATOS EN EL MES',
            'CANTIDAD DE CLIENTES QUE BRINDARON AMBOS:  TELEFONO Y CORREO',
            '% DE CLIENTES QUE BRINDARON AMBOS: TELEFONO Y CORREO',
            'CANTIDAD DE CLIENTES QUE BRINDARON SOLO TELEFONO',
            '% DE CLIENTES QUE BRINDARON SOLO TELEFONO',
            'CANTIDAD DE CLIENTES QUE BRINDARON SOLO CORREO',
            '% DE CLIENTES QUE BRINDARON SOLO CORREO'];
        $backgroundColor = ['#D4E5FF', '#C3E2FF', '#B2DFFF', '#A1DCFF', '#90D9FF', '#7FD6FF','#6ED3FF'];
        for ($i=0; $i<count($arrayDesglose); $i++) {
            $index=$i+33;
            $sheet->setCellValue('A'.$index, $arrayDesglose[$i]);
            $sheet->getStyle('A'.$index)->getFont('Candara')->setSize(11)->setName('Candara');
            $sheet->getStyle('A'.$index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A'.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
            $sheet->getStyle('A'.$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }
        $response=$this->listTiendasDesglose($anio,$tiendas);
        $dataRegistros=$response['data'];
        $datosRow1 = []; $datosRow2 = [];$datosRow3 = [];$datosRow4 = [];$datosRow5 = [];$datosRow6 = [];$datosRow7 = [];
        for ($m = 1; $m <= 12; $m++) {
            $datosRow1[$m] = []; $datosRow2[$m] = [];$datosRow3[$m] = [];$datosRow4[$m] = [];$datosRow5[$m] = [];$datosRow6[$m] = [];$datosRow7[$m] = [];
            foreach ($ciasId as $indice => $tienda) {
                $datosRow1[$m][$tienda] = 0;
                $datosRow2[$m][$tienda] = 0;
                $datosRow3[$m][$tienda] = 0;
                $datosRow4[$m][$tienda] = 0;
                $datosRow5[$m][$tienda] = 0;
                $datosRow6[$m][$tienda] = 0;
                $datosRow7[$m][$tienda] = 0;
             }
        }
        $month=1;
        $currentM = null;
        $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;
        foreach ($dataRegistros as $indice => $row) {
            $datosRow1[$row['MESPRO']][$row['CODCIA']] = $row['TOTCLI'];
            $datosRow2[$row['MESPRO']][$row['CODCIA']] = $row['MAILTE'];
            $datosRow3[$row['MESPRO']][$row['CODCIA']] = $row['PORCE3'];
            $datosRow4[$row['MESPRO']][$row['CODCIA']] = $row['TELEFO'];
            $datosRow5[$row['MESPRO']][$row['CODCIA']] = $row['PORCE5'];
            $datosRow6[$row['MESPRO']][$row['CODCIA']] = $row['EMAIL'];
            $datosRow7[$row['MESPRO']][$row['CODCIA']] = $row['PORCE4'];
            if ($ciasId[0]!=81) {
            if ($currentM !== null && $currentM != $row['MESPRO']) {
                $datosRow1[$currentM]['0'] = $totalR1;
                $datosRow2[$currentM]['0'] = $totalR2;
                $datosRow3[$currentM]['0'] = 0;
                $datosRow4[$currentM]['0'] = $totalR4;
                $datosRow5[$currentM]['0'] = 0;
                $datosRow6[$currentM]['0'] = $totalR6;
                $datosRow7[$currentM]['0'] = 0;
                if ($totalR1!=0) {
                    $datosRow3[$currentM]['0'] = ($totalR2/$totalR1)*100;
                    $datosRow5[$currentM]['0'] = ($totalR4/$totalR1)*100;
                    $datosRow7[$currentM]['0'] = ($totalR6/$totalR1)*100;
                }
                $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalR5=0;$totalR6=0;$totalR7=0;
            }
            $totalR1+= $row['TOTCLI']; $totalR2+= $row['MAILTE']; $totalR4+= $row['TELEFO'];  $totalR6+= $row['EMAIL'];
            $currentM = $row['MESPRO'];
        }
        }
        if ($ciasId[0]!=81) {
                $datosRow1[$currentM]['0'] = $totalR1;
                $datosRow2[$currentM]['0'] = $totalR2;
                $datosRow3[$currentM]['0'] = 0;
                $datosRow4[$currentM]['0'] = $totalR4;
                $datosRow5[$currentM]['0'] = 0;
                $datosRow6[$currentM]['0'] = $totalR6;
                $datosRow7[$currentM]['0'] = 0;
                if ($totalR1!=0) {
                    $datosRow3[$currentM]['0'] = ($totalR2/$totalR1)*100;
                    $datosRow5[$currentM]['0'] = ($totalR4/$totalR1)*100;
                    $datosRow7[$currentM]['0'] = ($totalR6/$totalR1)*100;
                }
            }
        for ($i=0; $i<count($arrayDesglose); $i++) {
                $columna = 'B';
                $totalRow=0;
                $index=$i+33;
                switch ($index) {
                    case 33:
                        foreach ($datosRow1 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, (int)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= (int)$valor;
                                            $contotal= $totalRow;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 34:
                        foreach ($datosRow2 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, (int)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= (int)$valor;
                                            $conmailte= $totalRow;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 35:
                    foreach ($datosRow3 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($contotal!=0) {
                                            $totalRow=floatval($conmailte/$contotal);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 36:
                        foreach ($datosRow4 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, (int)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= $valor;
                                            $contelefono= $totalRow;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 37:
                        foreach ($datosRow5 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($contotal!=0) {
                                            $totalRow=floatval($contelefono/$contotal);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 38:
                        foreach ($datosRow6 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, (int)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= $valor;
                                            $conemail= $totalRow;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode('#,##0');
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 39:
                        foreach ($datosRow7 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, ((float)$valor)/100);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow=0;
                                            if ($contotal!=0) {
                                            $totalRow=floatval($conemail/$contotal);
                                            }
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            $sheet->setCellValue($columna . $index, $totalRow);
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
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
            $sheet->mergeCells('B40:'. $LastCell . '40');
            $sheet->getStyle('B40')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('6C757D');
            /*TITULOS*/
            $arrayTicket=[
                'TICKET PROMEDIO DE TRANSACCIONES DE PROGRAMA DE LEALTAD',
                'TICKET PROMEDIO DE TRANSACCIONES DE CLIENTES VIP',
                'TICKET PROMEDIO DE TRANSACCIONES DE CLIENTES NORMALES',
                'TICKET PROMEDIO  GENERAL'
                ];
            $backgroundColor = ['#FFE0CC', '#FFD199','#FFD199', '#FFC266'];
            for ($i=0; $i<count($arrayTicket); $i++) {
                $index=$i+41;
                $sheet->setCellValue('A'.$index, $arrayTicket[$i]);
                $sheet->getStyle('A'.$index)->getFont('Candara')->setSize(11)->setName('Candara');
                $sheet->getStyle('A'.$index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A'.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                $sheet->getStyle('A'.$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

            }
            $response=$this->listTiendastickets($anio,$tiendas);
            $dataRegistros=$response['data'];
            $datosRow1 = []; $datosRow2 = [];$datosRow3 = [];$datosRow4 = [];
            $datosVallea = []; $datosValvip = [];$datosValnor = [];$datosValtot = [];
            for ($m = 1; $m <= 12; $m++) {
                $datosRow1[$m] = []; $datosRow2[$m] = [];$datosRow3[$m] = [];$datosRow4[$m] = [];
                $datosVallea[$m] = []; $datosValvip[$m] = [];$datosValnor[$m] = [];$datosValtot[$m] = [];
                foreach ($ciasId as $indice => $tienda) {
                    $datosRow1[$m][$tienda] = 0;
                    $datosRow2[$m][$tienda] = 0;
                    $datosRow3[$m][$tienda] = 0;
                    $datosRow4[$m][$tienda] = 0;
                    $datosVallea[$m][$tienda] = 0;
                    $datosValvip[$m][$tienda] = 0;
                    $datosValnor[$m][$tienda] = 0;
                    $datosValtot[$m][$tienda] = 0;
                }
            }
            $month=1;
            $currentM = null;
            $totalR1=0;$totalR2=0;$totalR3=0;$totalR4=0;$totalVallea=0;$totalValvip=0;$totalValnor=0;$totalValtot=0;
            foreach ($dataRegistros as $indice => $row) {
                $datosRow1[$row['MESPRO']][$row['CODCIA']] = $row['PORVLE'];
                $datosRow2[$row['MESPRO']][$row['CODCIA']] = $row['PORVVI'];
                $datosRow3[$row['MESPRO']][$row['CODCIA']] = $row['PORVNO'];
                $datosRow4[$row['MESPRO']][$row['CODCIA']] = $row['PORVTO'];
                $datosVallea[$row['MESPRO']][$row['CODCIA']] = $row['VALLEA'];
                $datosValvip[$row['MESPRO']][$row['CODCIA']] = $row['VALVIP'];
                $datosValnor[$row['MESPRO']][$row['CODCIA']] = $row['VALNOR'];
                $datosValtot[$row['MESPRO']][$row['CODCIA']] = $row['VALTOT'];
                if ($ciasId[0]!=81) {
                if ($currentM !== null && $currentM != $row['MESPRO']) {
                    $datosRow1[$currentM]['0'] = 0;
                    $datosRow2[$currentM]['0'] = 0;
                    $datosRow3[$currentM]['0'] = 0;
                    $datosRow4[$currentM]['0'] = 0;
                    if($arrayTraLea[$currentM]!=0){
                        $datosRow1[$currentM]['0'] = round(floatval($totalVallea/$arrayTraLea[$currentM]),2);
                    }
                    if($arrayTraVip[$currentM]!=0){
                        $datosRow2[$currentM]['0'] = round(floatval($totalValvip/$arrayTraVip[$currentM]),2);
                    }
                    if($arrayTraNor[$currentM]!=0){
                        $datosRow3[$currentM]['0'] = round(floatval($totalValnor/$arrayTraNor[$currentM]),2);
                    }
                    if($arrayTotTransacciones[$currentM]!=0){
                        $datosRow4[$currentM]['0'] = round(floatval($totalValtot/$arrayTotTransacciones[$currentM]),2);
                    }
                    $totalVallea=0;$totalValvip=0;$totalValnor=0;$totalValtot=0;
                }
                $totalVallea+= $row['VALLEA']; $totalValvip+= $row['VALVIP']; $totalValnor+= $row['VALNOR'];  $totalValtot+= $row['VALTOT'];
                $currentM = $row['MESPRO'];
            }
            }
            if ($ciasId[0]!=81) {
                    $datosRow1[$currentM]['0'] = 0;
                    $datosRow2[$currentM]['0'] = 0;
                    $datosRow3[$currentM]['0'] = 0;
                    $datosRow4[$currentM]['0'] = 0;
                    if($arrayTraLea[$currentM]!=0){
                        $datosRow1[$currentM]['0'] = round(floatval($totalVallea/$arrayTraLea[$currentM]),2);
                    }
                    if($arrayTraVip[$currentM]!=0){
                        $datosRow2[$currentM]['0'] = round(floatval($totalValvip/$arrayTraVip[$currentM]),2);
                    }
                    if($arrayTraNor[$currentM]!=0){
                        $datosRow3[$currentM]['0'] = round(floatval($totalValnor/$arrayTraNor[$currentM]),2);
                    }
                    if($arrayTotTransacciones[$currentM]!=0){
                        $datosRow4[$currentM]['0'] = round(floatval($totalValtot/$arrayTotTransacciones[$currentM]),2);
                    }
                }
            for ($i=0; $i<count($arrayTicket); $i++){
                $index=$i+41;
                $totalRowVal = 0;
                $totalRowTra = 0;
                $totalRow=0;
                $columna = 'B';
                switch ($index) {
                    case 41:
                        foreach ($datosRow1 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, 'D.'.(float)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= $valor;

                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            foreach ($datosVallea as $indice => $row) {
                                if (is_array($row)) {
                                        foreach ($row as $valor) {
                                            $totalRowVal+= $valor;
                                            $totalRowTra=$tralea;
                                        }
                                    }
                            }
                            $promedio=0;
                            if ($totalRowTra!=0) {
                                $promedio=$totalRowVal/$totalRowTra;
                            }
                            $sheet->setCellValue($columna . $index, 'D.'.round(floatval($promedio),2));
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 42:
                        foreach ($datosRow2 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, 'D.'.(float)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= $valor;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            foreach ($datosValvip as $indice => $row) {
                                if (is_array($row)) {
                                        foreach ($row as $valor) {
                                            $totalRowVal+= $valor;
                                            $totalRowTra=$travip;
                                        }
                                    }
                            }
                            $promedio=0;
                            if ($totalRowTra!=0) {
                                $promedio=$totalRowVal/$totalRowTra;
                            }
                            $sheet->setCellValue($columna . $index, 'D.'.round(floatval($promedio),2));
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 43:
                        foreach ($datosRow3 as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        if ($valor!=0) {
                                            $sheet->setCellValue($columna . $index, 'D.'.(float)$valor);
                                            $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                            $totalRow+= $valor;
                                        }else{
                                            $sheet->setCellValue($columna . $index, '‎');
                                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        }
                                        $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                        $columna++;
                                    }
                                }
                            }
                            foreach ($datosValnor as $indice => $row) {
                                if (is_array($row)) {
                                        foreach ($row as $valor) {
                                            $totalRowVal+= $valor;
                                            $totalRowTra=$tranor;
                                        }
                                    }
                            }
                            $promedio=0;
                            if ($totalRowTra!=0) {
                                $promedio=$totalRowVal/$totalRowTra;
                            }
                            $sheet->setCellValue($columna . $index, 'D.'.round(floatval($promedio),2));
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                break;
                case 44:
                    foreach ($datosRow4 as $indice => $row) {
                        if (is_array($row)) {
                                foreach ($row as $valor) {
                                    if ($valor!=0) {
                                        $sheet->setCellValue($columna . $index, 'D.'.(float)$valor);
                                        $sheet->getStyle($columna . $index)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                                        $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                                        $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                                        $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                        //$totalRow+= $valor;
                                    }else{
                                        $sheet->setCellValue($columna . $index, '‎');
                                        $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                                    }
                                    $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                                    $columna++;
                                }
                            }
                        }
                        foreach ($datosValtot as $indice => $row) {
                            if (is_array($row)) {
                                    foreach ($row as $valor) {
                                        $totalRow+= $valor;
                                        $totalRowTra=$totaltransacciones;
                                    }
                                }
                        }
                        $promedio=0;
                        if ($totalRowTra!=0) {
                            $promedio=$totalRow/$totalRowTra;
                        }
                        $sheet->setCellValue($columna . $index, 'D.'.round(floatval($promedio),2));
                            $sheet->getStyle($columna.$index)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $backgroundColor[$i]));
                            $sheet->getStyle($columna . $index)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                            $sheet->getStyle($columna .$index)->getFont('Arial')->setSize(12)->setName('Arial');
                            $sheet->getStyle($columna .$index)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                    break;
                    default:
                        # code...
                        break;
                }
            }

            $sheet->freezePane('B3');
            $writer = new Xlsx($spreadsheet);
            ob_clean();
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="ProgramaLealtad-Tiendas.xlsx"');
            header('Cache-Control: max-age=0');
            $writer->save('php://output');
            exit;
    }
    private function getComdes(string $tiendas): array
    {
        /*$sql="SELECT CODCIA, NOMCIA as COMDES FROM lbprddat/lo0705 WHERE CODCIA IN($tiendas)
         ORDER BY CODCIA";*/
        $sql="SELECT CODCIA, NOMCIA as COMDES,GRUC02 FROM lbprddat/lo0705 AS T1
        INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON T1.CODCIA=T2.GRUC01
        WHERE CODCIA IN($tiendas)
        ORDER BY GRUC02,CODCIA";
        $result=odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA']=utf8_encode(trim($row['CODCIA']));
            $row['COMDES']=utf8_encode(trim($row['COMDES']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
}


?>