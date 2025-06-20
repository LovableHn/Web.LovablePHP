<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
require 'vendor/autoload.php';
class ZLO0058PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request): void
    {
        switch ($request) {
            case "List":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->list($data));
                break;
            case "ExportExcel":
                echo json_encode($this->exportExcel());
                break;
            case "Factor":
                echo json_encode($this->factor());
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function list($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');
        //Paginacion
        if (isset($data['draw'])) {
            $draw = intval($data['draw']);
        } else {
            $draw = 1;
        }
        if (isset($data['start'])) {
            $start = intval($data['start']);
        } else {
            $start = 1;
        }
        if (isset($data['length'])) {
            $length = intval($data['length']);
        } else {
            $length = 1;
        }
        $columns = [];
        if (isset($data['columns'])) {
            $columns = $data['columns'];
        }
        $order = [];
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $currentPage = floor($start / $length) + 1;
        $offset = ($currentPage - 1) * $length;
        $limit = $length;

        $whereSearch = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty(trim($searchValue))) {
                switch ($index) {
                    case 1:
                        $whereSearch .= "AND TRIM(LISCOD)='".$searchValue."'";
                        break;
                }
            }
        }
        $orderSearch = "ORDER BY T1.ESTILO,T1.COLOR,T1.TALLA";
        foreach ($order as $index => $ord) {
            $orderColumn = $ord['column'];
            $orderDir = $ord['dir'];
            switch ($orderColumn) {
                case 1:
                    $orderSearch = "ORDER BY T1.ESTILO $orderDir,T1.COLOR ASC,T1.TALLA ASC";
                    break;
                case 4:
                    $orderSearch = "ORDER BY T1.PRECIO1 $orderDir,T1.ESTILO ASC";
                    break;
                case 5:
                    $orderSearch = "ORDER BY T1.PRECOMP $orderDir,T1.ESTILO ASC";
                    break;
                case 6:
                    $orderSearch = "ORDER BY T1.PRECIO2 $orderDir,T1.ESTILO ASC";
                    break;
                case 7:
                    $orderSearch = "ORDER BY T1.DIFERENCIA $orderDir,T1.ESTILO ASC";
                    break;
                case 8:
                    $orderSearch = "ORDER BY T1.TOTCOS $orderDir,T1.ESTILO ASC";
                    break;
                case 9:
                    $orderSearch = "ORDER BY T1.TOTCOSCOMP $orderDir,T1.ESTILO ASC";
                    break;
                case 10:
                    $orderSearch = "ORDER BY T1.PORCE1 $orderDir,T1.ESTILO ASC";
                    break;
                case 11:
                    $orderSearch = "ORDER BY T1.PORCE2 $orderDir,T1.ESTILO ASC";
                    break;
            }
        }
        $factor = $this->factor();
        $sql = "SELECT T1.ESTILO,T1.COLOR,T1.TALLA,T1.PRECIO1,T1.PRECOMP,
                T1.PRECIO2,T1.DIFERENCIA,T1.TOTCOS,T1.TOTCOSCOMP,
                T1.PORCE1,T1.PORCE2,T1.ROWNUMBER,T1.TOTALROWS 
                FROM(SELECT T1.ESTILO,T1.COLOR,T1.TALLA,T1.PRECIO1,T1.PRECOMP,
                T1.PRECIO2,T1.DIFERENCIA,T1.TOTCOS,T1.TOTCOSCOMP,
                T1.PORCE1,T1.PORCE2,ROW_NUMBER() OVER($orderSearch) 
                AS ROWNUMBER,COUNT(*) OVER() AS TOTALROWS 
                FROM(SELECT T1.ESTILO,T1.COLOR,T1.TALLA,T1.PRECIO1,T1.PRECOMP,T1.PRECIO2,
                (T1.PRECOMP-T1.PRECIO2) AS DIFERENCIA, T1.TOTCOS, T1.TOTCOSCOMP,
                ROUND((((T1.PRECIO1 - T1.TOTCOS) / CAST(T1.TOTCOS AS DECIMAL(15,4))) * 100),4) AS PORCE1,
                ROUND((((T1.PRECIO2 - T1.TOTCOSCOMP) / CAST(T1.TOTCOSCOMP AS DECIMAL(15,4))) * 100),4) AS PORCE2
                FROM(SELECT T1.ESTILO,T1.COLOR,T1.TALLA,T1.PRECIO1,ROUND((T1.PRECIO1/".$factor['data'][0]['FACTOR']."),4) AS PRECOMP,
                T1.PRECIO2,(T3.COSTOT/12) TOTCOS,ROUND(((T3.COSTOT/12)/".$factor['data'][0]['FACTOR']."),4) AS TOTCOSCOMP
                FROM(SELECT LISCOD ESTILO, LISCOL COLOR,LISTAL TALLA,
                COALESCE(MAX(CASE WHEN LISN18 = 1 THEN LISPR2 END),0) AS PRECIO1,
                COALESCE(MAX(CASE WHEN LISN18 = 41 THEN LISPR2 END),0) AS PRECIO2 
                FROM LBPRDDAT/LISAR3 WHERE LISCO2=1 AND LISN18 IN (1,41) $whereSearch
                GROUP BY LISCOD,LISCOL,LISTAL) AS T1 INNER JOIN 
                (SELECT ESTILO,COLOR,TALLA,SALDO FROM(
                SELECT MAECOD ESTILO, MAECOL COLOR, MAETA1 TALLA, SUM(MAESA2) SALDO
                FROM LBPRDDAT/MAEAR2 WHERE MAEC12=1
                GROUP BY MAECOD,MAECOL,MAETA1) AS T WHERE SALDO>0) AS T2
                ON T1.ESTILO=T2.ESTILO AND T1.COLOR=T2.COLOR AND T1.TALLA=T2.TALLA
                INNER JOIN LBPRDDAT/LO2477 AS T3
                ON T1.ESTILO=T3.ESTILO AND T1.COLOR=T3.COLOR AND T1.TALLA=T3.TALLA 
                WHERE PRECIO1>0 AND PRECIO2>0) AS T1
                GROUP BY  T1.ESTILO,T1.COLOR,T1.TALLA,T1.PRECIO1,T1.PRECOMP,
                T1.PRECIO2,T1.TOTCOS, T1.TOTCOSCOMP) AS T1) AS T1
                WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit $orderSearch";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ESTILO'] = trim(utf8_encode($row['ESTILO']));
            $row['COLOR'] = trim(utf8_encode($row['COLOR']));
            $row['TALLA'] = trim(utf8_encode($row['TALLA']));
            $row['PRECIO1'] = round(floatval(trim(utf8_encode($row['PRECIO1']))),2);
            $row['PRECOMP'] = round(floatval(trim(utf8_encode($row['PRECOMP']))),2);
            $row['PRECIO2'] = round(floatval(trim(utf8_encode($row['PRECIO2']))),2);
            $row['DIFERENCIA'] = round(floatval(trim(utf8_encode($row['DIFERENCIA']))),2);
            $row['TOTCOS'] = round(floatval(trim(utf8_encode($row['TOTCOS']))),2);
            $row['TOTCOSCOMP'] = round(floatval(trim(utf8_encode($row['TOTCOSCOMP']))),2);
            $row['PORCE1'] = round(floatval(trim(utf8_encode($row['PORCE1']))),2);
            $row['PORCE2'] = round(floatval(trim(utf8_encode($row['PORCE2']))),2);
            $recordTotal = trim(utf8_encode($row['TOTALROWS']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "draw" => $draw,
                "recordsTotal" => $recordTotal,
                "recordsFiltered" => $recordTotal,
                "data" => $arrayResult
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    public function exportExcel()
    {
        $sendData = [
            "draw" => 1,
            "start" => 1,
            "length" => 10000
        ];
        $response = $this->list($sendData);
        $dataRows = $response['data'];
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
     // Título
        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'ANÁLISIS DE LISTA DE PRECIOS LEMPIRAS VS DÓLARES');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setARGB('FFD9D9D9');
     // Encabezados
        $sheet->setCellValue('A2', 'Estilo');
        $sheet->setCellValue('B2', 'Color');
        $sheet->setCellValue('C2', 'Talla');
        $sheet->setCellValue('D2', 'Precio en Lempiras');
        $sheet->setCellValue('E2', 'Precio convertido a Dólares');
        $sheet->setCellValue('F2', 'Precio en Dólares');
        $sheet->setCellValue('G2', 'Diferencia en Dólares');
        $sheet->setCellValue('H2', 'Costo unitario en Lempiras');
        $sheet->setCellValue('I2', 'Costo unitario en Dólares');
        $sheet->setCellValue('J2', 'Ganancia en Lempiras');
        $sheet->setCellValue('K2', 'Ganancia en Dólares');
        $sheet->getStyle('A2:K2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2:K2')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2:K2')->getFill()->setFillType('solid')->getStartColor()->setARGB('FFD9D9D9');
        $rowIndex = 4;
        foreach ($dataRows as $row) {
             $sheet->setCellValue("A{$rowIndex}", $row['ESTILO']);
             $sheet->setCellValue("B{$rowIndex}", $row['COLOR']);
             $sheet->setCellValue("C{$rowIndex}", $row['TALLA']);
             $sheet->setCellValue("D{$rowIndex}", $row['PRECIO1']);
             $sheet->setCellValue("E{$rowIndex}", $row['PRECOMP']);
             $sheet->setCellValue("F{$rowIndex}", $row['PRECIO2']);
             $sheet->setCellValue("G{$rowIndex}", $row['DIFERENCIA']);
             if ($row['DIFERENCIA'] < 0) {$sheet->getStyle("G{$rowIndex}")->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);} else {$sheet->getStyle("G{$rowIndex}")->getFont()->getColor()->setARGB('FF03AE00');}
             $sheet->setCellValue("H{$rowIndex}", $row['TOTCOS']);
             $sheet->setCellValue("I{$rowIndex}", $row['TOTCOSCOMP']);
             $sheet->setCellValue("J{$rowIndex}", ($row['PORCE1']/100));
             if ($row['PORCE1'] < 0) {$sheet->getStyle("J{$rowIndex}")->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);} else {$sheet->getStyle("J{$rowIndex}")->getFont()->getColor()->setARGB('FF03AE00');}
             $sheet->setCellValue("K{$rowIndex}", ($row['PORCE2']/100));
             if ($row['PORCE2'] < 0) {$sheet->getStyle("K{$rowIndex}")->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);} else {$sheet->getStyle("K{$rowIndex}")->getFont()->getColor()->setARGB('FF03AE00');}
             $sheet->getStyle("J{$rowIndex}")->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_PERCENTAGE_00);
             $sheet->getStyle("K{$rowIndex}")->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_PERCENTAGE_00);
             $sheet->getStyle("A{$rowIndex}:K{$rowIndex}")->getFont()->setSize(12);
             $rowIndex++;
        }
        foreach (range('A', $sheet->getHighestColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Analisis-precios.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    public function factor(): array{
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $sql="SELECT CAMFAC AS FACTOR FROM LBPRDDAT/CAMARC WHERE CAMCOD=1 AND CAMTIP='D'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['FACTOR'] = trim(utf8_encode($row['FACTOR']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
}