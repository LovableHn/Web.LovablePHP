<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

require 'vendor/autoload.php';
class ZLO0048PController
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
            case "Export":
                echo json_encode($this->exportExcel());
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
                        $whereSearch .= "WHERE ORDEN LIKE '" . $searchValue . "%'";
                        break;
                }
            }
        }
        foreach ($order as $index => $ord) {
            $orderColumn = $ord['column'];
            $orderDir = $ord['dir'];
            switch ($orderColumn) {
                case 7:
                    $orderSearch = "ORDER BY DOCENA $orderDir";
                    break;
                case 11:
                    $orderSearch = "ORDER BY CONMAT $orderDir";
                    break;
                case 12:
                    $orderSearch = "ORDER BY TOTMAT $orderDir";
                    break;
                case 13:
                    $orderSearch = "ORDER BY COSUNI $orderDir";
                    break;
                case 14:
                    $orderSearch = "ORDER BY TOTCOS $orderDir";
                    break;
                case 15:
                    $orderSearch = "ORDER BY EXISTE $orderDir";
                    break;
                default:
                    $orderSearch = "ORDER BY ORDEN";
                    break;
            }
        }
        $sql = "SELECT ORDEN,ANOPRO,SEMPRO, FECORD, MARCA, ESTILO, COLOR, TALLA, DOCENA, 
              NUMMAT,ANCHO1,ANCHO2,ANCHO3,COLMAT,UNIMED,PROVE1,PROVE2, 
              TIPMAT,DESMAT, CONMAT, TOTMAT, COSUNI, TOTCOS, EXISTE, FULTIN, TRANSI,   
              CANORD, FULTOR, FPRIEN, MESINV, PAISPR,CODCAT,CLASIF, ROWNUMBER FROM (  
              SELECT T1.ORDEN,ANOPRO,SEMPRO,FECORD,T1.MARCA,
                T1.ESTILO,T1.COLOR,T1.TALLA,T1.DOCENA,T1.NUMMAT,
                T1.ANCHO1,T1.ANCHO2,T1.ANCHO3,T1.COLMAT,T1.UNIMED,
                T1.PROVE1,T1.PROVE2,TIPMAT,DESMAT,CONMAT,TOTMAT,
                COSUNI,TOTCOS,COALESCE(T4.CANFIS,0) AS EXISTE,FULTIN,
                TRANSI,CANORD, FULTOR, FPRIEN, MESINV, PAISPR,
                CODCAT,COALESCE(CLASIF,'L') CLASIF,
                ROW_NUMBER() OVER(ORDER BY ORDEN) AS ROWNUMBER 
                FROM LBPRDDAT/LO2444 AS T1 LEFT JOIN LBPRDDAT/LO0124 AS T2 ON T1.MARCA=T2.MARCA 
                AND T1.ESTILO=T2.ESTILO  AND T1.COLOR=T2.COLOR
                INNER JOIN LBPRDDAT/LO0968 AS T3 
                ON T1.ORDEN=T3.NUMORD AND T1.MARCA=T3.MARCA AND T1.ESTILO=T3.ESTILO 
                AND T1.COLOR=T3.COLOR AND T1.TALLA=T3.TALLA
                LEFT JOIN LBPRDDAT/LO0860 AS T4 ON T1.NUMMAT=T4.NUMMAT
                AND T1.ANCHO1=T4.ANCHO1 AND T1.ANCHO2=T4.ANCHO2 AND T1.ANCHO3=T4.ANCHO3
                AND T1.COLMAT=T4.COLMAT AND T1.UNIMED=T4.UNIMED AND T1.PROVE1=T4.CODPR1
                AND T1.PROVE2=T4.CODPR2 $whereSearch) T
              WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit 
              $orderSearch ";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $sqlTotal = "SELECT COUNT(*) AS TOTALROWS FROM LBPRDDAT/LO2444 $whereSearch";
        $resultTotal = odbc_exec($this->db->getConnection(), $sqlTotal);
        $recordTotal = 0;
        while ($row = odbc_fetch_array($resultTotal)) {
            $recordTotal = $row['TOTALROWS'];
        }
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ORDEN'] = trim(utf8_encode($row['ORDEN']));
            $row['FECORD'] = trim(utf8_encode($row['FECORD']));
            $row['MARCA'] = trim(utf8_encode($row['MARCA']));
            $row['ESTILO'] = trim(utf8_encode($row['ESTILO']));
            $row['COLOR'] = trim(utf8_encode($row['COLOR']));
            $row['TALLA'] = trim(utf8_encode($row['TALLA']));
            $row['DOCENA'] = number_format(floatval(trim(utf8_encode($row['DOCENA']))), 2, '.', "");
            $row['NUMMAT'] = trim(utf8_encode($row['NUMMAT']));
            $row['ANCHO1'] = trim(utf8_encode($row['ANCHO1']));
            $row['ANCHO2'] = trim(utf8_encode($row['ANCHO2']));
            $row['ANCHO3'] = trim(utf8_encode($row['ANCHO3']));
            $row['COLMAT'] = trim(utf8_encode($row['COLMAT']));
            $row['UNIMED'] = trim(utf8_encode($row['UNIMED']));
            $row['PROVE1'] = trim(utf8_encode($row['PROVE1']));
            $row['PROVE2'] = trim(utf8_encode($row['PROVE2']));
            $row['TIPMAT'] = trim(utf8_encode($row['TIPMAT']));
            $row['DESMAT'] = trim(utf8_encode($row['DESMAT']));
            $row['CONMAT'] = number_format(floatval(trim(utf8_encode($row['CONMAT']))), 2, '.', "");
            $row['TOTMAT'] = number_format(floatval(trim(utf8_encode($row['TOTMAT']))), 2, '.', "");
            $row['COSUNI'] = number_format(floatval(trim(utf8_encode($row['COSUNI']))), 2, '.', "");
            $row['TOTCOS'] = number_format(floatval(trim(utf8_encode($row['TOTCOS']))), 2, '.', "");
            $row['EXISTE'] = number_format(floatval(trim(utf8_encode($row['EXISTE']))), 2, '.', "");
            $row['FULTIN'] = trim(utf8_encode($row['FULTIN']));
            $row['TRANSI'] = number_format(floatval(trim(utf8_encode($row['TRANSI']))), 2, '.', "");
            $row['CANORD'] = trim(utf8_encode($row['CANORD']));
            $row['FULTOR'] = trim(utf8_encode($row['FULTOR']));
            $row['FPRIEN'] = trim(utf8_encode($row['FPRIEN']));
            $row['MESINV'] = trim(utf8_encode($row['MESINV']));
            $row['PAISPR'] = trim(utf8_encode($row['PAISPR']));
            $row['CODCAT'] = trim(utf8_encode($row['CODCAT']));
            $row['ROWNUMBER'] = trim(utf8_encode($row['ROWNUMBER']));
            $row['TOTALROWS'] = $recordTotal;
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
    private function exportExcel()
    {
        set_time_limit(1200);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'REPORTE EXPLOSION MATERIALES DE ORDENES EN BODEGA');
        $sheet->mergeCells('A1:AE2');
        $sheet->getStyle('A1:AE2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:AE2')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A1:AE2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
        $sheet->getStyle('A1:AE2')->getFont()->setSize(14)->setName('Arial');
        $encabezados = ['Orden','Año','Semana','Fecha Orden Prod.', 'Marca', 'Estilo', 'Color', 'Talla', 'Docenas', 'Núm. Material', 'Ancho1', 'Ancho2', 'Ancho3', 'Color', 'Unidad', 'Proveedor','Clasificación', 'Tipo Material', 'Descripcion', 'Consumo Material', 'Total Material', 'Costo Unitario', 'Costo Total', 'Existencia', 'Fecha Ult. Ingreso', 'Transito', 'Cantidad Ordenes', 'Fecha Ult. Orden', 'Fecha Prim. Entrega', 'País', 'Catálogo'];

        $column = "A";
        foreach ($encabezados as $index => $encabezado) {
            $sheet->setCellValue($column . '3', $encabezado);
            $sheet->getStyle($column . '3')->getFont()->setSize(12)->setName('Arial');
            $sheet->getStyle($column . '3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('9FA6B2');
            $column++;
        }
        $sql = "SELECT T1.ORDEN,ANOPRO,SEMPRO,FECORD,T1.MARCA,T1.ESTILO,T1.COLOR,T1.TALLA,
        T1.DOCENA,NUMMAT,ANCHO1,ANCHO2,ANCHO3,COLMAT,UNIMED,PROVE1||' '||PROVE2 AS PROVEEDOR,
        TIPMAT,DESMAT, CONMAT, TOTMAT, COSUNI, TOTCOS, EXISTE, FULTIN, TRANSI,
        CANORD, FULTOR, FPRIEN, MESINV, PAISPR,CODCAT,COALESCE(CLASIF,'L') CLASIF
        FROM LBPRDDAT/LO2444 AS T1 LEFT JOIN LBPRDDAT/LO0124 AS T2 ON T1.MARCA=T2.MARCA 
        AND T1.ESTILO=T2.ESTILO  AND T1.COLOR=T2.COLOR
        INNER JOIN LBPRDDAT/LO0968 AS T3
        ON T1.ORDEN=T3.NUMORD AND T1.MARCA=T3.MARCA AND T1.ESTILO=T3.ESTILO
        AND T1.COLOR=T3.COLOR AND T1.TALLA=T3.TALLA";
        /*FETCH FIRST 10000 ROWS ONLY*/
        $result = odbc_exec($this->db->getConnection(), $sql);
        $line = 4;
        while ($row = odbc_fetch_array($result)) {
            $sheet->setCellValue('A' . $line, $row['ORDEN']);
            $sheet->getStyle('A' . $line)->getFont()->setSize(11)->setName('Arial'); 
            $sheet->setCellValue('B' . $line, $row['ANOPRO']);
            $sheet->getStyle('B' . $line)->getFont()->setSize(11)->setName('Arial'); 
            $sheet->setCellValue('C' . $line, $row['SEMPRO']);
            $sheet->getStyle('C' . $line)->getFont()->setSize(11)->setName('Arial'); 
            $sheet->setCellValue('D' . $line, $this->formatFecha($row['FECORD']));
            $sheet->getStyle('D' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('E' . $line, $row['MARCA']);
            $sheet->getStyle('E' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('F' . $line, $row['ESTILO']);
            $sheet->getStyle('F' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('G' . $line, $row['COLOR']);
            $sheet->getStyle('G' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('H' . $line, $row['TALLA']);
            $sheet->getStyle('H' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('I' . $line, $row['DOCENA']);
            $sheet->getStyle('I' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('J' . $line, mb_convert_encoding($row['NUMMAT'], 'UTF-8', 'ISO-8859-1'));
            $sheet->getStyle('J' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('K' . $line, $row['ANCHO1']);
            $sheet->getStyle('K' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('L' . $line, $row['ANCHO2']);
            $sheet->getStyle('L' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('M' . $line, $row['ANCHO3']);
            $sheet->getStyle('M' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('N' . $line, $row['COLMAT']);
            $sheet->getStyle('N' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('O' . $line, $row['UNIMED']);
            $sheet->getStyle('O' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('P' . $line, $row['PROVEEDOR']);
            $sheet->getStyle('P' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('Q' . $line, $row['CLASIF']);
            $sheet->getStyle('Q' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('R' . $line, $row['TIPMAT']);
            $sheet->getStyle('R' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('S' . $line, mb_convert_encoding($row['DESMAT'], 'UTF-8', 'ISO-8859-1'));
            $sheet->getStyle('S' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('T' . $line, $row['CONMAT']);
            $sheet->getStyle('T' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('U' . $line, $row['TOTMAT']);
            $sheet->getStyle('U' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('V' . $line, $row['COSUNI']);
            $sheet->getStyle('V' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('W' . $line, $row['TOTCOS']);
            $sheet->getStyle('W' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('X' . $line, $row['EXISTE']);
            $sheet->getStyle('X' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('Y' . $line, $this->formatFecha($row['FULTIN']));
            $sheet->getStyle('Y' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('Z' . $line, $row['TRANSI']);
            $sheet->getStyle('Z' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('AA' . $line, $row['CANORD']);
            $sheet->getStyle('AA' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('AB' . $line, $this->formatFecha($row['FULTOR']));
            $sheet->getStyle('AB' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('AC' . $line, $this->formatFecha($row['FPRIEN']));
            $sheet->getStyle('AC' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('AD' . $line, mb_convert_encoding($row['PAISPR'], 'UTF-8', 'ISO-8859-1'));
            $sheet->getStyle('AD' . $line)->getFont()->setSize(11)->setName('Arial');
            $sheet->setCellValue('AE' . $line, mb_convert_encoding($row['CODCAT'], 'UTF-8', 'ISO-8859-1'));
            $sheet->getStyle('AE' . $line)->getFont()->setSize(11)->setName('Arial');
            $line++;
        }
        /*        foreach (range('A', $sheet->getHighestDataColumn()) as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }
        */
        $writer = new Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="ExplosionMateriales.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;


    }
    public function formatFecha($fechaStr)
    {
        if ($fechaStr === '0' || trim($fechaStr) === '') {
            return ' ';
        }
        $fechaStr = str_pad($fechaStr, 8, '0', STR_PAD_LEFT);
        $dia = substr($fechaStr, 0, 2);
        $mes = substr($fechaStr, 2, 2);
        $año = substr($fechaStr, 4, 4);
        return "$dia/$mes/$año";
    }
}