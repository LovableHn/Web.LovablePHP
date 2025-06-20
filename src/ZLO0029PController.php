<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
require 'vendor/autoload.php';
class ZLO0029PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $ano, string $cia, string $linea): void
    {
        switch ($request) {
            case "List":
                echo json_encode($this->list($ano, $cia, $linea));
                break;
            case "ListUnd":
                echo json_encode($this->listUnidades($ano, $cia, $linea));
                break;
            case 'ListMarcas':
                echo json_encode($this->listMarcas($ano, $cia));
                break;
            case "Export":
                echo json_encode($this->exportExcel($ano, $cia, $linea));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function list(string $ano, string $cia, string $linea): array
    {
        if ($cia == 1) {
            $sql = "SELECT T2.CODCIA,T2.NOMCIA,T1.ANOPRO,T1.MESPRO,T1.MARCA,
            PRV12M,PRV06M,MIN12M,MIN06M
            FROM LBPRDDAT/LO2242 AS T1
            LEFT JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA
            WHERE T2.CODCIA='$cia' AND T1.ANOPRO='$ano' AND T1.MARCA='$linea'";
        } else {
            $sql = "SELECT T2.CODCIA,T2.NOMCIA,T1.ANOPRO,T1.MESPRO,T1.MARCA,
            PRV12M,PRV06M,MIN12M,MIN06M
            FROM LBPRDDAT/LO2241 AS T1
            LEFT JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA
            WHERE T2.CODCIA='$cia' AND T1.ANOPRO='$ano' AND T1.MARCA='$linea'";
        }

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
            $row['NOMCIA'] = utf8_encode(trim($row['NOMCIA']));
            $row['ANOPRO'] = utf8_encode(trim($row['ANOPRO']));
            $row['MESPRO'] = utf8_encode(trim($row['MESPRO']));
            $row['MESDES'] = $meses[$row['MESPRO'] - 1];
            $row['PRV12M'] = utf8_encode(trim($row['PRV12M']));
            $row['PRV06M'] = utf8_encode(trim($row['PRV06M']));
            $row['MIN12M'] = utf8_encode(trim($row['MIN12M']));
            $row['MIN06M'] = utf8_encode(trim($row['MIN06M']));
            $arrayResult[$i] = $row;
            $i++;
        }
        $currentMonths = count($arrayResult);
        for ($j = 0; $j < count($meses); $j++) {
            $exist = false;
            for ($k = 0; $k < $currentMonths; $k++) {
                if ($arrayResult[$k]['MESDES'] == $meses[$j]) {
                    $exist = true;
                    break;
                }
            }
            if (!$exist) {
                $arrayResult[$currentMonths]['CODCIA'] = $cia;
                $arrayResult[$currentMonths]['NOMCIA'] = 'NULL';
                $arrayResult[$currentMonths]['ANOPRO'] = $ano;
                $arrayResult[$currentMonths]['MESPRO'] = $j + 1;
                $arrayResult[$currentMonths]['MESDES'] = $meses[$j];
                $arrayResult[$currentMonths]['PRV12M'] = 0;
                $arrayResult[$currentMonths]['PRV06M'] = 0;
                $arrayResult[$currentMonths]['MIN12M'] = 0;
                $arrayResult[$currentMonths]['MIN06M'] = 0;
                $currentMonths++;
            }
        }
        if (count($arrayResult) != 0) {
            usort($arrayResult, function ($a, $b) {
                return $a['MESPRO'] <=> $b['MESPRO'];
            });
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult, "sql" => $sql];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listUnidades(string $ano, string $cia, string $linea): array
    {
        if ($cia == 1) {
            $sql = "SELECT T2.CODCIA,T2.NOMCIA,T1.ANOPRO,T1.MESPRO,T1.MARCA,UNICOM,UNIVEN,UNIEXI
            FROM LBPRDDAT/LO2242 AS T1
            LEFT JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA
            WHERE T2.CODCIA=$cia AND T1.ANOPRO=$ano AND T1.MARCA='$linea'";
        } else {
            $sql = "SELECT T2.CODCIA,T2.NOMCIA,T1.ANOPRO,T1.MESPRO,T1.MARCA,UNICOM,UNIVEN,UNIEXI
            FROM LBPRDDAT/LO2241 AS T1
            LEFT JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA
            WHERE T2.CODCIA=$cia AND T1.ANOPRO=$ano AND T1.MARCA='$linea'";
        }

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
            $row['NOMCIA'] = utf8_encode(trim($row['NOMCIA']));
            $row['ANOPRO'] = utf8_encode(trim($row['ANOPRO']));
            $row['MESPRO'] = utf8_encode(trim($row['MESPRO']));
            $row['MESDES'] = $meses[$row['MESPRO'] - 1];
            $row['UNICOM'] = utf8_encode(trim($row['UNICOM']));
            $row['UNIVEN'] = utf8_encode(trim($row['UNIVEN']));
            $row['UNIEXI'] = utf8_encode(trim($row['UNIEXI']));
            $arrayResult[$i] = $row;
            $i++;
        }
        $currentMonths = count($arrayResult);
        for ($j = 0; $j < count($meses); $j++) {
            $exist = false;
            for ($k = 0; $k < $currentMonths; $k++) {
                if ($arrayResult[$k]['MESDES'] == $meses[$j]) {
                    $exist = true;
                    break;
                }
            }
            if (!$exist) {
                $arrayResult[$currentMonths]['CODCIA'] = $cia;
                $arrayResult[$currentMonths]['NOMCIA'] = 'NULL';
                $arrayResult[$currentMonths]['ANOPRO'] = $ano;
                $arrayResult[$currentMonths]['MESPRO'] = $j + 1;
                $arrayResult[$currentMonths]['MESDES'] = $meses[$j];
                $arrayResult[$currentMonths]['UNICOM'] = 0;
                $arrayResult[$currentMonths]['UNIVEN'] = 0;
                $arrayResult[$currentMonths]['UNIEXI'] = 0;
                $currentMonths++;
            }
        }
        if (count($arrayResult) != 0) {
            usort($arrayResult, function ($a, $b) {
                return $a['MESPRO'] <=> $b['MESPRO'];
            });
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult, "sql" => $sql];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listMarcas(): array
    {
        $sql = "SELECT DESCO1,DESDES FROM LBPRDDAT/DESARC WHERE DESCOD=1 ORDER BY DESCO1";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['DESCO1'] = utf8_encode(trim($row['DESCO1']));
            $row['DESDES'] = utf8_encode(trim($row['DESDES']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult, "sql" => $sql];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    public function exportExcel(string $ano, string $cia, string $linea)
    {
        $sql = "SELECT NOMCIA FROM LBPRDDAT/LO0705 WHERE CODCIA='$cia'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $nomcia = "";
        while ($row = odbc_fetch_array($result)) {
            $nomcia = utf8_encode(trim($row['NOMCIA']));
        }
        $sqlMarca = "SELECT DESDES FROM LBPRDDAT/DESARC WHERE DESCOD=1 AND DESCO1='$linea'";
        $resultMarca = odbc_exec($this->db->getConnection(), $sqlMarca);
        $nomMarca = "";
        while ($row = odbc_fetch_array($resultMarca)) {
            $nomMarca = utf8_encode(trim($row['DESDES']));
        }
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $columnaInicial = 2;
        $sheet->setCellValue('B2', 'Meses de inventarios 6 meses - ' . $nomMarca . ' - ' . $nomcia);
        $sheet->mergeCells('B2:G2');
        $sheet->getStyle('B2:G2')->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'A0A0A0',
                ],
            ],
            'font' => [
                'name' => 'Century Gothic',
                'size' => 14,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_BLACK,
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_MEDIUM,
                ],
            ],
        ]);
        $encabezados = [
            'MES',
            'AÑO ' . ($ano - 4) . '',
            'AÑO ' . ($ano - 3) . '',
            'AÑO ' . ($ano - 2) . '',
            'AÑO ' . ($ano - 1) . '',
            'AÑO ' . $ano . '',
        ];
        $lineRow = 3;
        $column = 'B';

        foreach ($encabezados as $enca) {
            $sheet->setCellValue($column . $lineRow, $enca);

            $sheet->mergeCells($column . $lineRow);

            $sheet->getStyle($column . $lineRow)->applyFromArray([
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'DCDCDC',
                    ],
                ],
                'font' => [
                    'name' => 'Century Gothic',
                    'size' => 12,
                    'bold' => true,
                    'color' => [
                        'argb' => Color::COLOR_BLACK,
                    ],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_MEDIUM,
                    ],
                ],
            ]);
            $column = chr(ord($column) + 1);
        }
        $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        $lineRow = 4;
        $column = "B";
        foreach ($meses as $mes) {
            $sheet->setCellValue($column . $lineRow, $mes);
            $sheet->getStyle($column . $lineRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($column . $lineRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($column . $lineRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('DCDCDC');
            $sheet->getStyle($column . $lineRow)->getFont()->setName('Century Gothic')->setSize(12)->setBold(true)->getColor()->setARGB('1e1e1e');
            $sheet->getStyle($column . $lineRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_MEDIUM);
            $lineRow++;
        }
        for ($i = ($ano - 4); $i <= $ano; $i++) {
            $column = chr(ord($column) + 1);
            $lineRow = 4;
            $response = $this->list($i, $cia, $linea);
            $data = $response['data'];
            foreach ($data as $row) {
                $colData = $column;
                $sheet->setCellValue($colData . $lineRow, $row['MIN06M'] == 0 ? "" : $row['MIN06M']);
                $sheet->getStyle($colData . $lineRow, )->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'argb' => 'f8ebc3',
                        ],
                    ],
                    'font' => [
                        'name' => 'Century Gothic',
                        'size' => 12,
                        'bold' => true,
                        'color' => [
                            'argb' => Color::COLOR_BLACK,
                        ],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                ]);
                $lineRow++;
            }
        }
        $columns = ['B', 'C', 'D', 'E', 'F', 'G'];
        foreach ($columns as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $writer = new Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Reporte-MesesFabrica.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    /*public function exportExcel(string $ano, string $cia, string $linea)
    {
        $sql = "SELECT NOMCIA FROM LBPRDDAT/LO0705 WHERE CODCIA='$cia'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $nomcia = "";
        while ($row = odbc_fetch_array($result)) {
            $nomcia = utf8_encode(trim($row['NOMCIA']));
        }
        $sqlMarca = "SELECT DESDES FROM LBPRDDAT/DESARC WHERE DESCOD=1 AND DESCO1='$linea'";
        $resultMarca = odbc_exec($this->db->getConnection(), $sqlMarca);
        $nomMarca = "";
        while ($row = odbc_fetch_array($resultMarca)) {
            $nomMarca = utf8_encode(trim($row['DESDES']));
        }



        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $columnaInicial = 2;
        $sheet->setCellValue('B2', 'Meses de inventarios - '.$nomMarca. ' - ' . $nomcia);
        $sheet->mergeCells('B2:L2');
        $sheet->getStyle('B2:L2')->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'A0A0A0',
                ],
            ],
            'font' => [
                'name' => 'Century Gothic',
                'size' => 18,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_BLACK,
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_MEDIUM,
                ],
            ],
        ]);
        $encabezados = [
            'AÑO ' . ($ano - 4) . '',
            'AÑO ' . ($ano - 3) . '',
            'AÑO ' . ($ano - 2) . '',
            'AÑO ' . ($ano - 1) . '',
            'AÑO ' . $ano . '',
        ];
        $lineRow = 3;
        $sheet->setCellValue('B' . $lineRow, ' ');
        $sheet->getStyle('B' . $lineRow, )->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'DCDCDC',
                ],
            ],
            'font' => [
                'name' => 'Century Gothic',
                'size' => 1,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_BLACK,
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_MEDIUM,
                ],
            ],
        ]);
        $column = 'C';

        foreach ($encabezados as $enca) {
            $sheet->setCellValue($column . $lineRow, $enca);

            $mergedCells = $column . $lineRow . ':' . chr(ord($column) + 1) . $lineRow;
            $sheet->mergeCells($mergedCells);

            $sheet->getStyle($mergedCells)->applyFromArray([
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'DCDCDC',
                    ],
                ],
                'font' => [
                    'name' => 'Century Gothic',
                    'size' => 12,
                    'bold' => true,
                    'color' => [
                        'argb' => Color::COLOR_BLACK,
                    ],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_MEDIUM,
                    ],
                ],
            ]);
            $column = chr(ord($column) + 2);
        }
        $lineRow = 4;
        $sheet->setCellValue('B' . $lineRow, 'Meses');
        $sheet->getStyle('B' . $lineRow, )->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'A0A0A0',
                ],
            ],
            'font' => [
                'name' => 'Century Gothic',
                'size' => 12,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_BLACK,
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_MEDIUM,
                ],
            ],
        ]);
        $encabezados2row = ['Meses Inv.12M', 'Mes'];
        $column = 'C';
        for ($i = 0; $i < 5; $i++) {
            foreach ($encabezados2row as $enca) {
                $sheet->setCellValue($column . $lineRow, $enca);
                $sheet->getStyle($column . $lineRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle($column . $lineRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                if ($enca != "Mes") {
                    $sheet->getStyle($column . $lineRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('bdd7ee');
                } else {
                    $sheet->getStyle($column . $lineRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('ffd966');
                }
                $sheet->getStyle($column . $lineRow)->getFont()->setName('Century Gothic')->setSize(12)->setBold(true)->getColor()->setARGB('1e1e1e');
                $sheet->getStyle($column . $lineRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_MEDIUM);
                $column = chr(ord($column) + 1);
            }
        }
        $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        $lineRow = 5;
        $column = "B";
        foreach ($meses as $mes) {
            $sheet->setCellValue($column . $lineRow, $mes);
            $sheet->getStyle($column . $lineRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($column . $lineRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($column . $lineRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('DCDCDC');
            $sheet->getStyle($column . $lineRow)->getFont()->setName('Century Gothic')->setSize(12)->setBold(true)->getColor()->setARGB('1e1e1e');
            $sheet->getStyle($column . $lineRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_MEDIUM);
            $lineRow++;
        }

        for ($i = ($ano - 4); $i <= $ano; $i++) {
            $column = chr(ord($column) + 1);
            $lineRow = 5;
            $response = $this->list($i, $cia, $linea);
            $data = $response['data'];
            foreach ($data as $row) {
                $colData = $column;
                $sheet->setCellValue($colData . $lineRow, $row['MIN12M'] == 0 ? "" : $row['MIN12M']);
                $sheet->getStyle($colData . $lineRow, )->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'argb' => 'dde9f4',
                        ],
                    ],
                    'font' => [
                        'name' => 'Century Gothic',
                        'size' => 12,
                        'bold' => true,
                        'color' => [
                            'argb' => Color::COLOR_BLACK,
                        ],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                ]);
                $colData = chr(ord($colData) + 1);
                $sheet->setCellValue($colData . $lineRow, $row['MIN06M'] == 0 ? "" : $row['MIN06M']);
                $sheet->getStyle($colData . $lineRow, )->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'argb' => 'f8ebc3',
                        ],
                    ],
                    'font' => [
                        'name' => 'Century Gothic',
                        'size' => 12,
                        'bold' => true,
                        'color' => [
                            'argb' => Color::COLOR_BLACK,
                        ],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                        ],
                    ],
                ]);
                $lineRow++;
            }
            $column = chr(ord($column) + 1);
        }

        $columns = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L'];
        foreach ($columns as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $writer = new Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Reporte-MesesTienda.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }*/
}

?>