<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

require 'vendor/autoload.php';
class ZLO0024PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $ano, string $agrup,string $cia): void
    {
        switch ($request) {
            case "List":
                echo json_encode($this->list($ano,$agrup));
                break;
            case "ListHistorico":
                echo json_encode($this->listHistorico($ano,$agrup));
                break;
            case "Export":
                    echo json_encode($this->exportExcel($ano,$agrup,$cia));
            break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function list(string $ano, string $agrup): array
    {
        $sql = "SELECT T4.CODIGO,T4.DESCRI NOMCIA,T1.ANOPRO,T1.MESPRO,
        SUM(T1.UNISDE) SIDESC,SUM(T1.UNI10) UNI10,SUM(T1.UNI20) UNI20,SUM(T1.UNI30) UNI30,
        SUM(T1.UNI40) UNI40,SUM(T1.UNI50) UNI50,SUM(T1.UNI60) UNI60,
        SUM(T1.UNI70) UNI70,SUM(T1.UNI80) UNI80,
        SUM(T1.UNIZ1) UNIZ1,SUM(T1.UNIZ2) UNIZ2,SUM(T1.UNITOT) UNITOT
        FROM LBPRDDAT/LO2336 AS T1
        INNER JOIN LBPRDDAT/LO0705 AS T2
        ON T1.CODCIA = T2.CODCIA
        INNER JOIN LBPRDDAT/LO0703 AS T3
        ON T2.CODCIA = T3.CODCIA
        INNER JOIN LBPRDDAT/LO0702 AS T4
        ON T3.CODIGO = T4.CODIGO
        WHERE T4.CODIGO=$agrup AND T1.ANOPRO=$ano
        GROUP BY T4.CODIGO,T4.DESCRI,T1.ANOPRO,T1.MESPRO
        ORDER BY T1.MESPRO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $meses=["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO']=utf8_encode(trim($row['CODIGO']));
            $row['NOMCIA']=utf8_encode(trim($row['NOMCIA']));
            $row['ANOPRO']=utf8_encode(trim($row['ANOPRO']));
            $row['MESPRO']=utf8_encode(trim($row['MESPRO']));
            $row['MESDES']=$meses[$row['MESPRO']-1];
            $row['UNITOT']=utf8_encode(trim($row['UNITOT']));

            $row['SIDESC']=utf8_encode(trim($row['SIDESC']));
            $row['PORDESC']=0;
            if($row['UNITOT']!=0){
                $row['PORDESC']=floatval((floatval($row['SIDESC'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI10']=utf8_encode(trim($row['UNI10']));
            $row['POR10']=0;
            if($row['UNITOT']!=0){
                $row['POR10']=floatval((floatval($row['UNI10'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI20']=utf8_encode(trim($row['UNI20']));
            $row['POR20']=0;
            if($row['UNITOT']!=0){
                $row['POR20']=floatval((floatval($row['UNI20'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI30']=utf8_encode(trim($row['UNI30']));
            $row['POR30']=0;
            if($row['UNITOT']!=0){
                $row['POR30']=floatval((floatval($row['UNI30'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI40']=utf8_encode(trim($row['UNI40']));
            $row['POR40']=0;
            if($row['UNITOT']!=0){
                $row['POR40']=floatval((floatval($row['UNI40'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI50']=utf8_encode(trim($row['UNI50']));
            $row['POR50']=0;
            if($row['UNITOT']!=0){
                $row['POR50']=floatval((floatval($row['UNI50'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI60']=utf8_encode(trim($row['UNI60']));
            $row['POR60']=0;
            if($row['UNITOT']!=0){
                $row['POR60']=floatval((floatval($row['UNI60'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI70']=utf8_encode(trim($row['UNI70']));
            $row['POR70']=0;
            if($row['UNITOT']!=0){
                $row['POR70']=floatval((floatval($row['UNI70'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI80']=utf8_encode(trim($row['UNI80']));
            $row['POR80']=0;
            if($row['UNITOT']!=0){
                $row['POR80']=floatval((floatval($row['UNI80'])/floatval($row['UNITOT']))*100);
            }
            $row['UNIZ1']=utf8_encode(trim($row['UNIZ1']));
            $row['PORZ1']=0;
            if($row['UNITOT']!=0){
                $row['PORZ1']=floatval((floatval($row['UNIZ1'])/floatval($row['UNITOT']))*100);
            }
            $row['UNIZ2']=utf8_encode(trim($row['UNIZ2']));
            $row['PORZ2']=0;
            if($row['UNITOT']!=0){
                $row['PORZ2']=floatval((floatval($row['UNIZ2'])/floatval($row['UNITOT']))*100);
            }

            $arrayResult[$i] = $row;
            $i++;
        }
        $currentMonths=count($arrayResult);
        for ($j=0; $j <count($meses) ; $j++) {
            $exist=false;
            for ($k=0; $k <$currentMonths ; $k++) {
                if($arrayResult[$k]['MESDES']==$meses[$j]){
                    $exist=true;
                    break;
                }
            }
            if(!$exist){
                $arrayResult[$currentMonths]['CODIGO']=$agrup;
                $arrayResult[$currentMonths]['NOMCIA']=$agrup;
                $arrayResult[$currentMonths]['ANOPRO']=$ano;
                $arrayResult[$currentMonths]['MESPRO']=$j+1;
                $arrayResult[$currentMonths]['MESDES']=$meses[$j];
                $arrayResult[$currentMonths]['UNITOT']=0;
                $arrayResult[$currentMonths]['SIDESC']=0;
                $arrayResult[$currentMonths]['PORDESC']=0;
                $arrayResult[$currentMonths]['UNI10']=0;
                $arrayResult[$currentMonths]['POR10']=0;
                $arrayResult[$currentMonths]['UNI20']=0;
                $arrayResult[$currentMonths]['POR20']=0;
                $arrayResult[$currentMonths]['UNI30']=0;
                $arrayResult[$currentMonths]['POR30']=0;
                $arrayResult[$currentMonths]['UNI40']=0;
                $arrayResult[$currentMonths]['POR40']=0;
                $arrayResult[$currentMonths]['UNI50']=0;
                $arrayResult[$currentMonths]['POR50']=0;
                $arrayResult[$currentMonths]['UNI60']=0;
                $arrayResult[$currentMonths]['POR60']=0;
                $arrayResult[$currentMonths]['UNI70']=0;
                $arrayResult[$currentMonths]['POR70']=0;
                $arrayResult[$currentMonths]['UNI80']=0;
                $arrayResult[$currentMonths]['POR80']=0;
                $arrayResult[$currentMonths]['UNIZ1']=0;
                $arrayResult[$currentMonths]['PORZ1']=0;
                $arrayResult[$currentMonths]['UNIZ2']=0;
                $arrayResult[$currentMonths]['PORZ2']=0;
                $currentMonths++;
            }
        }
        if (count($arrayResult)!=0) {
            usort($arrayResult, function($a, $b) {
                return $a['MESPRO'] <=> $b['MESPRO'];
            });
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listHistorico(string $ano, string $agrup): array
    {
        $anosAnterior=$ano-10;
        $sql = "SELECT T4.CODIGO,T4.DESCRI NOMCIA,T1.ANOPRO,T1.MESPRO,
        SUM(T1.UNISDE) SIDESC,SUM(T1.UNI10) UNI10,SUM(T1.UNI20) UNI20,SUM(T1.UNI30) UNI30,
        SUM(T1.UNI40) UNI40,SUM(T1.UNI50) UNI50,SUM(T1.UNI60) UNI60,
        SUM(T1.UNI70) UNI70,SUM(T1.UNI80) UNI80,
        SUM(T1.UNIZ1) UNIZ1,SUM(T1.UNIZ2) UNIZ2,SUM(T1.UNITOT) UNITOT
        FROM LBPRDDAT/LO2336 AS T1
        INNER JOIN LBPRDDAT/LO0705 AS T2
        ON T1.CODCIA = T2.CODCIA
        INNER JOIN LBPRDDAT/LO0703 AS T3
        ON T2.CODCIA = T3.CODCIA
        INNER JOIN LBPRDDAT/LO0702 AS T4
        ON T3.CODIGO = T4.CODIGO
        WHERE T4.CODIGO=$agrup AND T1.ANOPRO BETWEEN $anosAnterior AND $ano
        GROUP BY T4.CODIGO,T4.DESCRI,T1.ANOPRO,T1.MESPRO
        ORDER BY T1.MESPRO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $meses=["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO']=utf8_encode(trim($row['CODIGO']));
            $row['NOMCIA']=utf8_encode(trim($row['NOMCIA']));
            $row['ANOPRO']=utf8_encode(trim($row['ANOPRO']));
            $row['MESPRO']=utf8_encode(trim($row['MESPRO']));
            $row['MESDES']=$meses[$row['MESPRO']-1];
            $row['UNITOT']=utf8_encode(trim($row['UNITOT']));

            $row['SIDESC']=utf8_encode(trim($row['SIDESC']));
            $row['PORDESC']=0;
            if($row['UNITOT']!=0){
                $row['PORDESC']=floatval((floatval($row['SIDESC'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI10']=utf8_encode(trim($row['UNI10']));
            $row['POR10']=0;
            if($row['UNITOT']!=0){
                $row['POR10']=floatval((floatval($row['UNI10'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI20']=utf8_encode(trim($row['UNI20']));
            $row['POR20']=0;
            if($row['UNITOT']!=0){
                $row['POR20']=floatval((floatval($row['UNI20'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI30']=utf8_encode(trim($row['UNI30']));
            $row['POR30']=0;
            if($row['UNITOT']!=0){
                $row['POR30']=floatval((floatval($row['UNI30'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI40']=utf8_encode(trim($row['UNI40']));
            $row['POR40']=0;
            if($row['UNITOT']!=0){
                $row['POR40']=floatval((floatval($row['UNI40'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI50']=utf8_encode(trim($row['UNI50']));
            $row['POR50']=0;
            if($row['UNITOT']!=0){
                $row['POR50']=floatval((floatval($row['UNI50'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI60']=utf8_encode(trim($row['UNI60']));
            $row['POR60']=0;
            if($row['UNITOT']!=0){
                $row['POR60']=floatval((floatval($row['UNI60'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI70']=utf8_encode(trim($row['UNI70']));
            $row['POR70']=0;
            if($row['UNITOT']!=0){
                $row['POR70']=floatval((floatval($row['UNI70'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI80']=utf8_encode(trim($row['UNI80']));
            $row['POR80']=0;
            if($row['UNITOT']!=0){
                $row['POR80']=floatval((floatval($row['UNI80'])/floatval($row['UNITOT']))*100);
            }
            $row['UNIZ1']=utf8_encode(trim($row['UNIZ1']));
            $row['PORZ1']=0;
            if($row['UNITOT']!=0){
                $row['PORZ1']=floatval((floatval($row['UNIZ1'])/floatval($row['UNITOT']))*100);
            }
            $row['UNIZ2']=utf8_encode(trim($row['UNIZ2']));
            $row['PORZ2']=0;
            if($row['UNITOT']!=0){
                $row['PORZ2']=floatval((floatval($row['UNIZ2'])/floatval($row['UNITOT']))*100);
            }

            $arrayResult[$i] = $row;
            $i++;
        }
        $currentMonths=count($arrayResult);
        for ($j=0; $j <count($meses) ; $j++) {
            $exist=false;
            for ($k=0; $k <$currentMonths ; $k++) {
                if($arrayResult[$k]['MESDES']==$meses[$j]){
                    $exist=true;
                    break;
                }
            }
            if(!$exist){
                $arrayResult[$currentMonths]['CODIGO']=$agrup;
                $arrayResult[$currentMonths]['NOMCIA']=$agrup;
                $arrayResult[$currentMonths]['ANOPRO']=$ano;
                $arrayResult[$currentMonths]['MESPRO']=$j+1;
                $arrayResult[$currentMonths]['MESDES']=$meses[$j];
                $arrayResult[$currentMonths]['UNITOT']=0;
                $arrayResult[$currentMonths]['SIDESC']=0;
                $arrayResult[$currentMonths]['PORDESC']=0;
                $arrayResult[$currentMonths]['UNI10']=0;
                $arrayResult[$currentMonths]['POR10']=0;
                $arrayResult[$currentMonths]['UNI20']=0;
                $arrayResult[$currentMonths]['POR20']=0;
                $arrayResult[$currentMonths]['UNI30']=0;
                $arrayResult[$currentMonths]['POR30']=0;
                $arrayResult[$currentMonths]['UNI40']=0;
                $arrayResult[$currentMonths]['POR40']=0;
                $arrayResult[$currentMonths]['UNI50']=0;
                $arrayResult[$currentMonths]['POR50']=0;
                $arrayResult[$currentMonths]['UNI60']=0;
                $arrayResult[$currentMonths]['POR60']=0;
                $arrayResult[$currentMonths]['UNI70']=0;
                $arrayResult[$currentMonths]['POR70']=0;
                $arrayResult[$currentMonths]['UNI80']=0;
                $arrayResult[$currentMonths]['POR80']=0;
                $arrayResult[$currentMonths]['UNIZ1']=0;
                $arrayResult[$currentMonths]['PORZ1']=0;
                $arrayResult[$currentMonths]['UNIZ2']=0;
                $arrayResult[$currentMonths]['PORZ2']=0;
                $currentMonths++;
            }
        }
        if (count($arrayResult)!=0) {
            usort($arrayResult, function($a, $b) {
                if ($b['ANOPRO'] == $a['ANOPRO']) {
                    return $a['MESPRO'] <=> $b['MESPRO'];
                } else {
                    return $b['ANOPRO'] <=> $a['ANOPRO'];
                }
            });
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function exportExcel(string $ano, string $agrup, string $cia)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $title='Ventas de Productos por Clasificación $cia año $ano';
        // Ajuste del título principal
        //TABLA 1
        $sheet->setCellValue('C1','Ventas de Productos por Clasificación');
        $sheet->mergeCells('C1:X1');
        $sheet->getStyle('C1:X1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C1:X1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('C1:X1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('C1')->getFont()->setSize(18)->setName('Arial');
        $sheet->setCellValue('C2', $cia.' año '.$ano);
        $sheet->mergeCells('C2:X3');
        $sheet->getStyle('C2:X3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C2:X3')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('C2:X3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('C2')->getFont()->setSize(18)->setName('Arial');
        $sheet->setCellValue('C4', 'Ventas Precio Regular');
        $sheet->mergeCells('C4:D5');
        $sheet->getStyle('C4:D5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C4:D5')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('C4:D5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('C4:D5')->getFont()->setSize(13)->setName('Arial');
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getStyle('C4:D5')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->setCellValue('E4', 'Ventas Con Descuento');
        $sheet->mergeCells('E4:T5');
        $sheet->getStyle('E4:T5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E4:T5')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('E4:T5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('E4')->getFont()->setSize(13)->setName('Arial');
        $sheet->getStyle('E4:T5')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->setCellValue('U4', 'Segundas');
        $sheet->mergeCells('U4:X5');
        $sheet->getStyle('U4:X5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('U4:X5')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('U4:X5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('U4')->getFont()->setSize(13)->setName('Arial');
        $sheet->getStyle('U4:X5')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $sheet->mergeCells('A1:B7');
        $sheet->getStyle('A1:B7')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('A1:B7')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $bgColors=['BDD7EE','E91E63','FFD966','2F75B5','A9D08E','FF0000','F5F5DC','607D8B','9B59B6','FF9933','FFFF00'];
        $bgCount=0;
        $labels = ['Sin Descuento', '<20%', '20%','30%','40%','50%','60%','70%','>70%','Segunda Nivel 1','Segunda Nivel 2'];
        $columnStart = 3;
        $bgCount = 0;
        foreach ($bgColors as $index => $color) {
            $startColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnStart + ($index * 2));
            $endColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnStart + ($index * 2) + 1);
            $sheet->setCellValue($startColumn . '6', $labels[$index]);
            $sheet->mergeCells($startColumn . '6:' . $endColumn . '7');
            $sheet->getStyle($startColumn . '6:' . $endColumn . '7')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($startColumn . '6:' . $endColumn . '7')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle($startColumn . '6:' . $endColumn . '7')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB($color);
            $sheet->getStyle($startColumn . '6:' . $endColumn . '7')->getFont()->setSize(13)->setName('Arial');
            $sheet->getColumnDimension($startColumn)->setWidth(20);
            $sheet->getStyle($startColumn . '6:' . $endColumn . '7')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }
        $sheet->setCellValue('A8', 'Mes');
        $sheet->getStyle('A8')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A8')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('A8')->getFont()->setSize(13)->setName('Arial');
        $sheet->getStyle('A8')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->setCellValue('B8', 'Total');
        $sheet->getStyle('B8')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B8')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('B8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('B8')->getFont()->setSize(13)->setName('Arial');
        $sheet->getStyle('B8')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        for ($i=2; $i <=22 ; $i+=2) {
            $sheet->setCellValueByColumnAndRow($i+1, 8, 'Und.');
            $sheet->getStyleByColumnAndRow($i+1, 8)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyleByColumnAndRow($i+1, 8)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyleByColumnAndRow($i+1, 8)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB($bgColors[$bgCount]);
            $sheet->getStyleByColumnAndRow($i+1, 8)->getFont()->setSize(13)->setName('Arial');
            $sheet->getStyleByColumnAndRow($i+1, 8)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->setCellValueByColumnAndRow($i+2, 8, 'Porce.');
            $sheet->getStyleByColumnAndRow($i+2, 8)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyleByColumnAndRow($i+2, 8)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyleByColumnAndRow($i+2, 8)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB($bgColors[$bgCount]);
            $sheet->getStyleByColumnAndRow($i+2, 8)->getFont()->setSize(13)->setName('Arial');
            $sheet->getStyleByColumnAndRow($i+2, 8)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $bgCount++;
        }
        //Llenado de datos
        $response = $this->list($ano, $agrup);
        $data = $response['data'];
        $columnas = ['MESDES' => ['A','CFD2D8','S',0],
                        'UNITOT' => ['B','CFD2D8','N',0],
                        'SIDESC' => ['C','DEEBF6','N',0],
                        'PORDESC' => ['D','DEEBF6','P',0],
                        'UNI10' => ['E','F48EB1','N',0],
                        'POR10' => ['F','F48EB1','P',0],
                        'UNI20' => ['G','FFECB2','N',0],
                        'POR20' => ['H','FFECB2','P',0],
                        'UNI30' => ['I','97BADA','N',0],
                        'POR30' => ['J','97BADA','P',0],
                        'UNI40' => ['K','D4E7C6','N',0],
                        'POR40' => ['L','D4E7C6','P',0],
                        'UNI50' => ['M','FF7F7F','N',0],
                        'POR50' => ['N','FF7F7F','P',0],
                        'UNI60' => ['O','FAFAED','N',0],
                        'POR60' => ['P','FAFAED','P',0],
                        'UNI70' => ['Q','AFBEC5','N',0],
                        'POR70' => ['R','AFBEC5','P',0],
                        'UNI80' => ['S','CDACDA','N',0],
                        'POR80' => ['T','CDACDA','P',0],
                        'UNIZ1' => ['U','FFCC99','N',0],
                        'PORZ1' => ['V','FFCC99','P',0],
                        'UNIZ2' => ['W','FFFF7F','N',0],
                        'PORZ2' => ['X','FFFF7F','P',0]];
        $rowStart = 9;
        $currentColor=0;
        foreach ($data as $rowIndex => $rowData) {
            if ($rowData['UNITOT']!=0) {
                $columnas['MESDES'][3]+=1;
            }
            foreach ($columnas as $dataKey => $objectLine) {
                $columnLetter = $objectLine[0];
                $bgColors=$objectLine[1];
                $type=$objectLine[2];
                $cellValue = $rowData[$dataKey] ?? '';
                if ($dataKey!='MESDES') {
                    $columnas[$dataKey][3]+=floatval($rowData[$dataKey]);
                }
                $value=0;
                if ($cellValue != '' && !is_string($cellValue)) {
                    $value = (float)$cellValue;
                } else {
                    if ($cellValue != '')
                    {
                        $value = $cellValue;
                    }else {
                        $value = '‎';
                    }
                }
                $currentRow = $rowIndex + $rowStart;
                $cellCoordinate = $columnLetter . $currentRow;
                switch ($type) {
                    case 'N':
                        if ($value==0) {
                            $value='‎';
                        }
                        $sheet->setCellValue($cellCoordinate,$value);
                        $sheet->getStyle($cellCoordinate)->getNumberFormat()->setFormatCode('#,##0');
                         break;
                    case 'P':
                        if ($value!='‎') {
                            $value=$value/100;
                        }
                        $sheet->setCellValue($cellCoordinate, $value);
                        $sheet->getStyle($cellCoordinate)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                        break;
                    default:
                        $sheet->setCellValue($cellCoordinate, $value);
                        break;
                }
                $sheet->getStyle($cellCoordinate)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($cellCoordinate)->getFont('Arial')->setSize(12)->setName('Arial');
                $sheet->getStyle($cellCoordinate)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->getStyle($cellCoordinate)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $bgColors));
            }
        }
        $meses=$columnas['MESDES'][3];
        foreach ($columnas as $key => $object) {
            $promedio=0;
            if ($key!='MESDES') {
                $promedio=round(floatval($object[3])/$meses,2);
            }
            $sheet->setCellValue($object[0].'21',$promedio);
            switch ($object[2]) {
                case 'N':
                    if ($promedio==0) {
                        $promedio='‎';
                    }
                    $sheet->setCellValue($object[0].'21',$promedio);
                    $sheet->getStyle($object[0].'21')->getNumberFormat()->setFormatCode('#,##0');
                     break;
                case 'P':
                    if ($promedio!='‎') {
                        $promedio=$promedio/100;
                    }
                    if ($promedio==0) {
                        $promedio='‎';
                    }
                    $sheet->setCellValue($object[0].'21', $promedio);
                    $sheet->getStyle($object[0].'21')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    break;
                default:
                    $sheet->setCellValue($object[0].'21', $promedio);
                    break;
            }
            $sheet->getStyle($object[0].'21')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($object[0].'21')->getFont('Arial')->setSize(12)->setName('Arial');
            $sheet->getStyle($object[0].'21')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle($object[0].'21')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
           }
        $sheet->setCellValue('A21','Promedio:');
        $sheet->getStyle('A21')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A21')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A21')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('A21')->getFont()->setSize(12)->setName('Arial');
        $sheet->getStyle('A21')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        //TABLA 2
        $ano2=$ano-1;
        $sheet->setCellValue('C24','Ventas de Productos por Clasificación');
        $sheet->mergeCells('C24:X24');
        $sheet->getStyle('C24:X24')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C24:X24')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('C24:X24')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('C24')->getFont()->setSize(18)->setName('Arial');
        $sheet->setCellValue('C25', $cia.' año '.$ano2);
        $sheet->mergeCells('C25:X26');
        $sheet->getStyle('C25:X26')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C25:X26')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('C25:X26')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('C25')->getFont()->setSize(18)->setName('Arial');
        $sheet->setCellValue('C27', 'Ventas Precio Regular');
        $sheet->mergeCells('C27:D28');
        $sheet->getStyle('C27:D28')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C27:D28')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('C27:D28')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('C27:D28')->getFont()->setSize(13)->setName('Arial');
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getStyle('C27:D28')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->setCellValue('E27', 'Ventas Con Descuento');
        $sheet->mergeCells('E27:T28');
        $sheet->getStyle('E27:T28')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E27:T28')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('E27:T28')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('E27')->getFont()->setSize(13)->setName('Arial');
        $sheet->getStyle('E27:T28')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->setCellValue('U27', 'Segundas');
        $sheet->mergeCells('U27:X28');
        $sheet->getStyle('U27:X28')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('U27:X28')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('U27:X28')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('U27')->getFont()->setSize(13)->setName('Arial');
        $sheet->getStyle('U27:X28')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $sheet->mergeCells('A24:B30');
        $sheet->getStyle('A24:B30')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('A24:B30')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $bgColors=['BDD7EE','E91E63','FFD966','2F75B5','A9D08E','FF0000','F5F5DC','607D8B','9B59B6','FF9933','FFFF00'];
        $bgCount=0;
        $labels = ['Sin Descuento', '<20%', '20%','30%','40%','50%','60%','70%','>70%','Segunda Nivel 1','Segunda Nivel 2'];
        $columnStart = 3;
        $bgCount = 0;
        foreach ($bgColors as $index => $color) {
            $startColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnStart + ($index * 2));
            $endColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnStart + ($index * 2) + 1);
            $sheet->setCellValue($startColumn . '29', $labels[$index]);
            $sheet->mergeCells($startColumn . '29:' . $endColumn . '30');
            $sheet->getStyle($startColumn . '29:' . $endColumn . '30')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($startColumn . '29:' . $endColumn . '30')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyle($startColumn . '29:' . $endColumn . '30')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB($color);
            $sheet->getStyle($startColumn . '29:' . $endColumn . '30')->getFont()->setSize(13)->setName('Arial');
            $sheet->getColumnDimension($startColumn)->setWidth(20);
            $sheet->getStyle($startColumn . '29:' . $endColumn . '30')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        }
        $sheet->setCellValue('A31', 'Mes');
        $sheet->getStyle('A31')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A31')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A31')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('A31')->getFont()->setSize(13)->setName('Arial');
        $sheet->getStyle('A31')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->setCellValue('B31', 'Total');
        $sheet->getStyle('B31')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B31')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('B31')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('B31')->getFont()->setSize(13)->setName('Arial');
        $sheet->getStyle('B31')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        for ($i=2; $i <=22 ; $i+=2) {
            $sheet->setCellValueByColumnAndRow($i+1, 31, 'Und.');
            $sheet->getStyleByColumnAndRow($i+1, 31)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyleByColumnAndRow($i+1, 31)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyleByColumnAndRow($i+1, 31)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB($bgColors[$bgCount]);
            $sheet->getStyleByColumnAndRow($i+1, 31)->getFont()->setSize(13)->setName('Arial');
            $sheet->getStyleByColumnAndRow($i+1, 31)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->setCellValueByColumnAndRow($i+2, 31, 'Porce.');
            $sheet->getStyleByColumnAndRow($i+2, 31)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyleByColumnAndRow($i+2, 31)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheet->getStyleByColumnAndRow($i+2, 31)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB($bgColors[$bgCount]);
            $sheet->getStyleByColumnAndRow($i+2, 31)->getFont()->setSize(13)->setName('Arial');
            $sheet->getStyleByColumnAndRow($i+2, 31)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $bgCount++;
        }
        //Llenado de datos

        $response = $this->list($ano2, $agrup);
        $data = $response['data'];
        $columnas = ['MESDES' => ['A','CFD2D8','S',0],
                        'UNITOT' => ['B','CFD2D8','N',0],
                        'SIDESC' => ['C','DEEBF6','N',0],
                        'PORDESC' => ['D','DEEBF6','P',0],
                        'UNI10' => ['E','F48EB1','N',0],
                        'POR10' => ['F','F48EB1','P',0],
                        'UNI20' => ['G','FFECB2','N',0],
                        'POR20' => ['H','FFECB2','P',0],
                        'UNI30' => ['I','97BADA','N',0],
                        'POR30' => ['J','97BADA','P',0],
                        'UNI40' => ['K','D4E7C6','N',0],
                        'POR40' => ['L','D4E7C6','P',0],
                        'UNI50' => ['M','FF7F7F','N',0],
                        'POR50' => ['N','FF7F7F','P',0],
                        'UNI60' => ['O','FAFAED','N',0],
                        'POR60' => ['P','FAFAED','P',0],
                        'UNI70' => ['Q','AFBEC5','N',0],
                        'POR70' => ['R','AFBEC5','P',0],
                        'UNI80' => ['S','CDACDA','N',0],
                        'POR80' => ['T','CDACDA','P',0],
                        'UNIZ1' => ['U','FFCC99','N',0],
                        'PORZ1' => ['V','FFCC99','P',0],
                        'UNIZ2' => ['W','FFFF7F','N',0],
                        'PORZ2' => ['X','FFFF7F','P',0]];
        $rowStart = 32;
        $currentColor=0;
        foreach ($data as $rowIndex => $rowData) {
            if ($rowData['UNITOT']!=0) {
                $columnas['MESDES'][3]+=1;
            }
            foreach ($columnas as $dataKey => $objectLine) {
                $columnLetter = $objectLine[0];
                $bgColors=$objectLine[1];
                $type=$objectLine[2];
                $cellValue = $rowData[$dataKey] ?? '';
                if ($dataKey!='MESDES') {
                    $columnas[$dataKey][3]+=floatval($rowData[$dataKey]);
                }
                $value=0;
                if ($cellValue != '' && !is_string($cellValue)) {
                    $value = (float)$cellValue;
                } else {
                    if ($cellValue != '')
                    {
                        $value = $cellValue;
                    }else {
                        $value = '‎';
                    }
                }
                $currentRow = $rowIndex + $rowStart;
                $cellCoordinate = $columnLetter . $currentRow;
                switch ($type) {
                    case 'N':
                        if ($value==0) {
                            $value='‎';
                        }
                        $sheet->setCellValue($cellCoordinate,$value);
                        $sheet->getStyle($cellCoordinate)->getNumberFormat()->setFormatCode('#,##0');
                         break;
                    case 'P':
                        if ($value!='‎') {
                            $value=$value/100;
                        }
                        $sheet->setCellValue($cellCoordinate, $value);
                        $sheet->getStyle($cellCoordinate)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                        break;
                    default:
                        $sheet->setCellValue($cellCoordinate, $value);
                        break;
                }
                $sheet->getStyle($cellCoordinate)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($cellCoordinate)->getFont('Arial')->setSize(12)->setName('Arial');
                $sheet->getStyle($cellCoordinate)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                $sheet->getStyle($cellCoordinate)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB(str_replace('#', '', $bgColors));
            }
        }
        $meses=$columnas['MESDES'][3];
        foreach ($columnas as $key => $object) {
            $promedio=0;
            if ($key!='MESDES') {
                $promedio=round(floatval($object[3])/$meses,2);
            }
            $sheet->setCellValue($object[0].'44',$promedio);
            switch ($object[2]) {
                case 'N':
                    if ($promedio==0) {
                        $promedio='‎';
                    }
                    $sheet->setCellValue($object[0].'44',$promedio);
                    $sheet->getStyle($object[0].'44')->getNumberFormat()->setFormatCode('#,##0');
                     break;
                case 'P':
                    if ($promedio!='‎') {
                        $promedio=$promedio/100;
                    }
                    if ($promedio==0) {
                        $promedio='‎';
                    }
                    $sheet->setCellValue($object[0].'44', $promedio);
                    $sheet->getStyle($object[0].'44')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_PERCENTAGE_00);
                    break;
                default:
                    $sheet->setCellValue($object[0].'44', $promedio);
                    break;
            }
            $sheet->getStyle($object[0].'44')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($object[0].'44')->getFont('Arial')->setSize(12)->setName('Arial');
            $sheet->getStyle($object[0].'44')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle($object[0].'44')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
           }
        $sheet->setCellValue('A44','Promedio:');
        $sheet->getStyle('A44')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A44')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A44')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('A44')->getFont()->setSize(12)->setName('Arial');
        $sheet->getStyle('A44')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        foreach (range('A', $sheet->getHighestDataColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }


       $writer = new Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="VentasProductos-Fabrica.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;


    }
}

?>