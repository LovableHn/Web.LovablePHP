<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
require 'vendor/autoload.php';
class ZLO0057PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request): void
    {
        switch ($request) {
            case "Export":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->Export($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }

    private function Export($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $sitweb = $data['sitweb'];
        $fecha1 = $this->formatFecha($data['fecha1']) . " 00:00:00";
        $fecha2 = $this->formatFecha($data['fecha2']) . " 24:59:59";
        $spreadsheet = new Spreadsheet();
        $sheetControl = $spreadsheet->getActiveSheet();
        $sheetControl->setTitle('CONTROL');
        $headers = [
            'SITIO WEB',
            'NUMERO DE ORDEN',
            'CODIGO CLIENTE',
            'NOMBRE CLIENTE',
            'DIRECCION DE ENVIO',
            'METODO DE PAGO',
            'TOTAL UNIDADES',
            'SUBTOTAL',
            'DESCUENTO',
            'TIPO DE DESCUENTO',
            'NOMBRE DESCUENTO',
            'COSTO DE ENVIO',
            'IMPUESTO',
            'TOTAL ORDEN',
            'FECHA',
            'ESTADO DE LA ORDEN'
        ];
        foreach ($headers as $i => $text) {
            $col = chr(65 + $i);
            $sheetControl->setCellValue("{$col}1", $text);
        }
        $sqlControl = "SELECT SITWEB, NUMORD, CODCLI, NOMCLI, DIRENV, METPAG, TOTUNI,SUBTOT, DESCUE, TIPDES, NOMDES, COSENV,
         IMPUES, TOTORD, FECHAS,ORDSTS FROM LBPRDDAT/LO1143 WHERE TRIM(SITWEB)='$sitweb' AND FECHAS BETWEEN '$fecha1' AND '$fecha2'
         ORDER BY FECHAS";
        $result = odbc_exec($this->db->getConnection(), $sqlControl);
        $line = 2;
        while ($row = odbc_fetch_array($result)) {
            $colIdx = 0;
            foreach (['SITWEB', 'NUMORD', 'CODCLI', 'NOMCLI', 'DIRENV', 'METPAG', 'TOTUNI', 'SUBTOT', 'DESCUE', 'TIPDES', 'NOMDES', 'COSENV', 'IMPUES', 'TOTORD', 'FECHAS', 'ORDSTS'] as $field) {
                $col = chr(65 + $colIdx++);
                $sheetControl->setCellValue("{$col}{$line}", $row[$field]);
            }
            $line++;
        }
        $sheetDetalles = $spreadsheet->createSheet();
        $sheetDetalles->setTitle('DETALLES');
        $headersD = [
            'SITIO WEB',
            'NUMERO DE ORDEN',
            'SKU',
            'UNIDADES',
            'NIVEL DE PRECIO',
            'PRECIO UNITARIO',
            'SUBTOTAL',
            'DESCUENTO',
            'TIPO DE DESCUENTO',
            'NOMBRE DESCUENTO',
            'IMPUESTO',
            'TOTAL'
        ];
        foreach ($headersD as $i => $text) {
            $col = chr(65 + $i);
            $sheetDetalles->setCellValue("{$col}1", $text);
        }
        $sqlDetalles = "SELECT T2.SITWEB, T2.NUMORD, T2.SKU, T2.UNIDAD, T2.NIVPRE, T2.PRECIO, T2.SUBTOT, T2.DESCUE,
        T2.TIPDES, T2.NOMDES, T2.IMPUES, T2.TOTAL FROM LBPRDDAT/LO1143 AS T1
        INNER JOIN LBPRDDAT/LO1144 AS T2 ON T1.SITWEB=T2.SITWEB AND T1.NUMORD=T2.NUMORD
        WHERE TRIM(SITWEB)='$sitweb' AND FECHAS BETWEEN '$fecha1' AND '$fecha2'
        ORDER BY T1.FECHAS";
        $resultDetalles = odbc_exec($this->db->getConnection(), $sqlDetalles);
        $lineDetalles = 2;
        while ($rowDetalles = odbc_fetch_array($resultDetalles)) {
            $colIdx = 0;
            foreach (['SITWEB', 'NUMORD', 'SKU', 'UNIDAD', 'NIVPRE', 'PRECIO', 'SUBTOT', 'DESCUE', 'TIPDES', 'NOMDES', 'IMPUES', 'TOTAL'] as $field) {
                $col = chr(65 + $colIdx++);
                $sheetDetalles->setCellValue("{$col}{$lineDetalles}", $rowDetalles[$field]);
            }
            $lineDetalles++;
        }
        $writer = new Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="PedidosEcommerce.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    public function formatFecha($date)
    {
        $date = str_replace('/', '', $date);
        $day = substr($date, 0, 2);
        $month = substr($date, 2, 2);
        $year = substr($date, 4, 8);
        return "$year-$month-$day";
    }
}