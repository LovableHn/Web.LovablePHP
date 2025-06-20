<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
require 'vendor/autoload.php';
class ZLO0014PController
{
    
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request,string $agrup, string $title): void
    {
        switch ($request) {
                        case "List":
                            echo json_encode($this->list($agrup));
                            break;
                        case "ListS":
                            echo json_encode($this->listS($agrup));
                            break;
                            case "ExportAll":
                                echo json_encode($this->exportAll($agrup,$title));
                                break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function list(string $agrup): array
    { 
        $sql = "SELECT * FROM (SELECT MARCA, ESTILO, COLOR, TALLA, UNIVEN, PROMEN, 
        NUMM12, EXIACT, ROTINV, MESINV, PORDES, FECING, FECULT, FECCOM,
        FECVEN, DIAANT, DIAANC, DIAANV, DESDES,ARCD07, CASE TIPINV WHEN 1 THEN 'L' WHEN 2 THEN 'D 'WHEN 89 THEN 'NR' ELSE 'O' END AS TIPINV, ESTADO, MAETIP,
        ROW_NUMBER() OVER (ORDER BY MARCA, ESTILO, COLOR, TALLA) AS RowNum,
        COUNT(*) OVER() AS TOTALROWS FROM (SELECT * FROM (SELECT T1.MARCA,  
        T1.FECULT, T2.ESTILO, T2.COLOR, T2.TALLA, T2.UNIVEN, T2.PROMEN, 
        T1.NUMM12, T2.EXIACT, T2.ROTINV,T2.MESINV, T2.PORDES, T2.FECING, 
        T2.FECCOM, T2.FECVEN, T1.DIAANT, T2.DIAANC, T2.DIAANV, T2.TIPINV, 
        T2.ESTADO, MAE.MAETIP FROM LBPRDDAT.lo118505 AS T1
        INNER JOIN LBPRDDAT.LO0725 AS T2 ON T1.ESTILO = T2.ESTILO AND 
        T1.COLOR = T2.COLOR AND T1.TALLA = T2.TALLA
        INNER JOIN LBPRDDAT.MAEAR201 AS MAE ON MAE.MAEC12 = 1 AND 
        T1.MARCA = MAE.MAEMAR AND T2.ESTILO = MAE.MAECOD AND 
        T2.COLOR = MAE.MAECOL AND T2.TALLA = MAE.MAETA1
        WHERE T1.CODIGO = $agrup AND T2.CODIGO = $agrup GROUP BY T1.MARCA, T1.FECULT, 
        T2.ESTILO, T2.COLOR, T2.TALLA, T2.UNIVEN, T2.PROMEN, T1.NUMM12, 
        T2.EXIACT, T2.ROTINV,
        T2.MESINV, T2.PORDES, T2.FECING, T2.FECCOM, T2.FECVEN, T1.DIAANT, T2.DIAANC, T2.DIAANV,
        T2.TIPINV, T2.ESTADO, MAE.MAETIP ORDER BY T1.MARCA) AS TT1
        INNER JOIN LBPRDDAT.desarc AS DES ON TT1.MARCA = DES.DESCO1 AND DES.DESCOD = 1
        INNER JOIN LBPRDDAT.arca08 as ARC ON TT1.MAETIP=ARC.ARCTI2
        GROUP BY MARCA, ESTILO, COLOR, TALLA, UNIVEN, PROMEN, NUMM12, EXIACT, ROTINV, MESINV,
        PORDES, FECING, FECULT, FECCOM, FECVEN, DIAANT, DIAANC, DIAANV, DESDES, TIPINV, MAETIP, 
        ESTADO,DESDES,DESCO1, DESCOD,ARCTI2,ARCD07)) AS Resultado 
        ORDER BY MARCA,ESTILO,COLOR,TALLA";
       $result = odbc_exec($this->db->getConnection(), $sql); 
       $data = array();
       $recordTotal = 0;
       while ($row = odbc_fetch_array($result)) {
           $row['MARCA']=trim(utf8_encode($row['MARCA']));
           $row['ESTILO']=trim(utf8_encode($row['ESTILO']));
           $row['COLOR']=trim(utf8_encode($row['COLOR']));
           $row['TALLA']=trim(utf8_encode($row['TALLA']));
           $row['TIPINV']=trim(utf8_encode($row['TIPINV']));
           $row['UNIVEN']=trim(($row['UNIVEN']==0)?'':$row['UNIVEN']);
           $row['PROMEN']=trim(($row['PROMEN']==0)?'':$row['PROMEN']);
            $row['NUMM12']=trim(($row['NUMM12']==0)?'':$row['NUMM12']);
            $row['EXIACT']=trim(($row['EXIACT']==0)?'':$row['EXIACT']);
            $row['ROTINV']=trim(($row['ROTINV']==0)?'':$row['ROTINV']);
            $row['MESINV']=trim(($row['MESINV']==0)?'':$row['MESINV']);
            $row['PORDES']=trim(($row['PORDES']==0)?'':$row['PORDES']);
            $row['FECING']=trim(($row['FECING']==0)?'':$row['FECING']);
            $row['FECCOM']=trim(($row['FECCOM']==0)?'':$row['FECCOM']);
            $row['FECVEN']=trim(($row['FECVEN']==0)?'':$row['FECVEN']);
            $row['FECULT']=trim(($row['FECULT']==0)?'':$row['FECULT']);
            $row['DIAANT']=trim(($row['DIAANT']==0)?'':$row['DIAANT']);
            $row['DIAANC']=trim(($row['DIAANC']==0)?'':$row['DIAANC']);
            $row['DIAANV']=trim(($row['DIAANV']==0)?'':$row['DIAANV']);
            $row['ESTADO']=trim(($row['ESTADO']==0)?'':$row['ESTADO']);
            $row['DESDES']=trim(utf8_encode($row['DESDES']));
            $row['ARCD07']=trim(utf8_encode($row['ARCD07']));
           $data[] = $row;
           $recordTotal = $row['TOTALROWS'];
       }
       
       $results = array(
        "code"=>200,
            "sql"=>$sql,
           "data" => $data);
       header("Access-Control-Allow-Origin: *");
       header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
       return $results;
    }

    private function listS(string $agrup): array
    { 
        if (isset($_REQUEST['draw'])) {
            $draw = intval($_REQUEST['draw']);
        }else{
            $draw=1;
        }
        if (isset($_REQUEST['start'])) {
            $start = intval($_REQUEST['start']);
        }else{
            $start=1;
        }
        if (isset($_REQUEST['length'])) {
            $length = intval($_REQUEST['length']);
        }else{
            $length=1;
        }
        if (isset($_REQUEST['search']['value'])) {
            $search = strtoupper($_REQUEST['search']['value']);
        }else{
            $length=1;
        }
        
        if ($length!=0) {
            $currentPage = floor($start / $length) + 1;
        }
    
        $currentPage = floor($start / $length) + 1;
        $pageSize = $length;
        $offset = ($currentPage - 1) * $pageSize;
        $limit = $pageSize;
        $columns = $_REQUEST['columns'];
        $where = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty($searchValue)) {
                if (!empty($where)) {
                    $where .= " AND ";
                } else {
                    $where = "WHERE ";
                }
                switch ($index) {
                    case 0:
                        $where .= "MARCA LIKE '%" . $searchValue . "%'";
                        break;
                    case 1:
                        $where .= "ESTILO LIKE '%" . $searchValue . "%'";
                        break;
                    case 2:
                            $where .= "COLOR LIKE '%" . $searchValue . "%'";
                            break;
                            case 3:
                                $where .= "TALLA LIKE '%" . $searchValue . "%'";
                                break;
                               
                }
            }
        }
        $sql = "SELECT * FROM (SELECT MARCA, ESTILO, COLOR, TALLA, UNIVEN, PROMEN, 
        NUMM12, EXIACT, ROTINV, MESINV, PORDES, FECING, FECULT, FECCOM,
        FECVEN, DIAANT, DIAANC, DIAANV, DESDES,ARCD07, CASE TIPINV WHEN 1 THEN 'L' WHEN 2 THEN 'D 'WHEN 89 THEN 'NR' ELSE 'O' END AS TIPINV, ESTADO, MAETIP,
        ROW_NUMBER() OVER (ORDER BY MARCA, ESTILO, COLOR, TALLA) AS RowNum,
        COUNT(*) OVER() AS TOTALROWS FROM (SELECT * FROM (SELECT T1.MARCA,  
        T1.FECULT, T2.ESTILO, T2.COLOR, T2.TALLA, T2.UNIVEN, T2.PROMEN, 
        T1.NUMM12, T2.EXIACT, T2.ROTINV,T2.MESINV, T2.PORDES, T2.FECING, 
        T2.FECCOM, T2.FECVEN, T1.DIAANT, T2.DIAANC, T2.DIAANV, T2.TIPINV, 
        T2.ESTADO, MAE.MAETIP FROM LBPRDDAT.lo118505 AS T1
        INNER JOIN LBPRDDAT.LO0725 AS T2 ON T1.ESTILO = T2.ESTILO AND 
        T1.COLOR = T2.COLOR AND T1.TALLA = T2.TALLA
        INNER JOIN LBPRDDAT.MAEAR201 AS MAE ON MAE.MAEC12 = 1 AND 
        T1.MARCA = MAE.MAEMAR AND T2.ESTILO = MAE.MAECOD AND 
        T2.COLOR = MAE.MAECOL AND T2.TALLA = MAE.MAETA1
        WHERE T1.CODIGO = $agrup AND T2.CODIGO = $agrup GROUP BY T1.MARCA, T1.FECULT, 
        T2.ESTILO, T2.COLOR, T2.TALLA, T2.UNIVEN, T2.PROMEN, T1.NUMM12, 
        T2.EXIACT, T2.ROTINV,
        T2.MESINV, T2.PORDES, T2.FECING, T2.FECCOM, T2.FECVEN, T1.DIAANT, T2.DIAANC, T2.DIAANV,
        T2.TIPINV, T2.ESTADO, MAE.MAETIP ORDER BY T1.MARCA) AS TT1
        INNER JOIN LBPRDDAT.desarc AS DES ON TT1.MARCA = DES.DESCO1 AND DES.DESCOD = 1
        INNER JOIN LBPRDDAT.arca08 as ARC ON TT1.MAETIP=ARC.ARCTI2
        GROUP BY MARCA, ESTILO, COLOR, TALLA, UNIVEN, PROMEN, NUMM12, EXIACT, ROTINV, MESINV,
        PORDES, FECING, FECULT, FECCOM, FECVEN, DIAANT, DIAANC, DIAANV, DESDES, TIPINV, MAETIP, 
        ESTADO,DESDES,DESCO1, DESCOD,ARCTI2,ARCD07)) AS Resultado 
        WHERE RowNum BETWEEN $offset + 1 AND $offset + $limit  
        ORDER BY MARCA,ESTILO,COLOR,TALLA";
       $result = odbc_exec($this->db->getConnection(), $sql); 
       $data = array();
       $recordTotal = 0;
       while ($row = odbc_fetch_array($result)) {
           $row['MARCA']=trim(utf8_encode($row['MARCA']));
           $row['ESTILO']=trim(utf8_encode($row['ESTILO']));
           $row['COLOR']=trim(utf8_encode($row['COLOR']));
           $row['TALLA']=trim(utf8_encode($row['TALLA']));
           $row['TIPINV']=trim(utf8_encode($row['TIPINV']));
           $row['UNIVEN']=trim(($row['UNIVEN']==0)?'':$row['UNIVEN']);
           $row['PROMEN']=trim(($row['PROMEN']==0)?'':$row['PROMEN']);
            $row['NUMM12']=trim(($row['NUMM12']==0)?'':$row['NUMM12']);
            $row['EXIACT']=trim(($row['EXIACT']==0)?'':$row['EXIACT']);
            $row['ROTINV']=trim(($row['ROTINV']==0)?'':$row['ROTINV']);
            $row['MESINV']=trim(($row['MESINV']==0)?'':$row['MESINV']);
            $row['PORDES']=trim(($row['PORDES']==0)?'':$row['PORDES']);
            $row['FECING']=trim(($row['FECING']==0)?'':$row['FECING']);
            $row['FECCOM']=trim(($row['FECCOM']==0)?'':$row['FECCOM']);
            $row['FECVEN']=trim(($row['FECVEN']==0)?'':$row['FECVEN']);
            $row['FECULT']=trim(($row['FECULT']==0)?'':$row['FECULT']);
            $row['DIAANT']=trim(($row['DIAANT']==0)?'':$row['DIAANT']);
            $row['DIAANC']=trim(($row['DIAANC']==0)?'':$row['DIAANC']);
            $row['DIAANV']=trim(($row['DIAANV']==0)?'':$row['DIAANV']);
            $row['ESTADO']=trim(($row['ESTADO']==0)?'':$row['ESTADO']);
            $row['DESDES']=trim(utf8_encode($row['DESDES']));
            $row['ARCD07']=trim(utf8_encode($row['ARCD07']));
           $data[] = $row;
           $recordTotal = $row['TOTALROWS'];
       }
       
       $results = array(
           "draw" => $draw,
           "recordsTotal" => $recordTotal,
           "recordsFiltered" => $recordTotal,
           "data" => $data);
       header("Access-Control-Allow-Origin: *");
       header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
       return $results;
    }

    private function exportAll(string $agrup,string $title)
    { 

        // Crear un objeto Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Establecer el título "TIENDAS DE HONDURAS"
        $sheet->setCellValue('A1', $title);
        $sheet->mergeCells('A1:T1');  // Fusiona las celdas desde A1 hasta R1
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->setName('Arial');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');
        // Establecer el subtítulo "REPORTE DE ANALISIS DE MOVIMIENTO DE INVENTARIO"
        $sheet->setCellValue('A2', 'REPORTE DE ANALISIS DE ROTACIÓN DE INVENTARIO');
        $sheet->mergeCells('A2:T2');  // Fusiona las celdas desde A2 hasta R2
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13)->setName('Arial');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');
        // Agrega una fila en blanco
        $sheet->mergeCells('A3:T3');  // Fusiona las celdas desde A2 hasta R2
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');
        $sheet->mergeCells('A4:T4');  // Fusiona las celdas desde A2 hasta R2
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');


        // Definir los encabezados de las columnas
        $columnasEnca = ['Marca', 'Estilo', 'Color', 'Talla', 'Tipo Inventario', 'Unidades Vtas 12 Meses', 'Promedio Mensual 12 Meses	', '# Meses 12 Meses', 'Existencia Actual', 'Rotación Inventario', 'Meses Inventario 12 Meses', '% Descuento', 'Fecha Ingreso', 'Fecha Ult. Ing. Bod', 'Fecha Ult. Compra', 'Fecha Ult. Venta', 'Días Antiguedad', 'Días Ant. Ult. Compra', 'Marca', 'Genero'];
        $columnas = ['MARCA', 'ESTILO', 'COLOR', 'TALLA', 'TIPINV', 'UNIVEN', 'PROMEN', 'NUMM12', 'EXIACT', 'ROTINV', 'MESINV', 'PORDES', 'FECING', 'FECULT', 'FECCOM', 'FECVEN', 'DIAANT', 'DIAANC', 'DESDES', 'ARCD07'];
        $columnaIndex = 1;
        foreach ($columnasEnca as $columna) {
            $cell = $sheet->setCellValueByColumnAndRow($columnaIndex, 5, $columna);  // Los encabezados comienzan en la fila 6
            $sheet->getStyleByColumnAndRow($columnaIndex, 5)->getFont()->setBold(true)->setName('Arial');
            $sheet->getStyleByColumnAndRow($columnaIndex, 5)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');
            $sheet->getColumnDimensionByColumn($columnaIndex)->setAutoSize(true); // Establecer el ancho de la columna para que se ajuste automáticamente
            $columnaIndex++;
        }

        $sql = "SELECT * FROM (SELECT MARCA, ESTILO, COLOR, TALLA, UNIVEN, PROMEN, 
        NUMM12, EXIACT, ROTINV, MESINV, PORDES, FECING, FECULT, FECCOM,
        FECVEN, DIAANT, DIAANC, DIAANV, DESDES,ARCD07, CASE TIPINV WHEN 1 THEN 'L' WHEN 2 THEN 'D 'WHEN 89 THEN 'NR' ELSE 'O' END AS TIPINV, ESTADO, MAETIP
        FROM (SELECT * FROM (SELECT T1.MARCA,  
        T1.FECULT, T2.ESTILO, T2.COLOR, T2.TALLA, T2.UNIVEN, T2.PROMEN, 
        T1.NUMM12, T2.EXIACT, T2.ROTINV,T2.MESINV, T2.PORDES, T2.FECING, 
        T2.FECCOM, T2.FECVEN, T1.DIAANT, T2.DIAANC, T2.DIAANV, T2.TIPINV, 
        T2.ESTADO, MAE.MAETIP FROM LBPRDDAT.lo118505 AS T1
        INNER JOIN LBPRDDAT.LO0725 AS T2 ON T1.ESTILO = T2.ESTILO AND 
        T1.COLOR = T2.COLOR AND T1.TALLA = T2.TALLA
        INNER JOIN LBPRDDAT.MAEAR201 AS MAE ON MAE.MAEC12 = 1 AND 
        T1.MARCA = MAE.MAEMAR AND T2.ESTILO = MAE.MAECOD AND 
        T2.COLOR = MAE.MAECOL AND T2.TALLA = MAE.MAETA1
        WHERE T1.CODIGO = $agrup AND T2.CODIGO = $agrup GROUP BY T1.MARCA, T1.FECULT, 
        T2.ESTILO, T2.COLOR, T2.TALLA, T2.UNIVEN, T2.PROMEN, T1.NUMM12, 
        T2.EXIACT, T2.ROTINV,
        T2.MESINV, T2.PORDES, T2.FECING, T2.FECCOM, T2.FECVEN, T1.DIAANT, T2.DIAANC, T2.DIAANV,
        T2.TIPINV, T2.ESTADO, MAE.MAETIP ORDER BY T1.MARCA) AS TT1
        INNER JOIN LBPRDDAT.desarc AS DES ON TT1.MARCA = DES.DESCO1 AND DES.DESCOD = 1
        INNER JOIN LBPRDDAT.arca08 as ARC ON TT1.MAETIP=ARC.ARCTI2
        GROUP BY MARCA, ESTILO, COLOR, TALLA, UNIVEN, PROMEN, NUMM12, EXIACT, ROTINV, MESINV,
        PORDES, FECING, FECULT, FECCOM, FECVEN, DIAANT, DIAANC, DIAANV, DESDES, TIPINV, MAETIP, 
        ESTADO,DESDES,DESCO1, DESCOD,ARCTI2,ARCD07)) AS Resultado 
        ORDER BY MARCA,ESTILO,COLOR,TALLA";

        $result = odbc_exec($this->db->getConnection(), $sql); 
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['MARCA']=trim(utf8_encode($row['MARCA']));
            $row['ESTILO']=trim(utf8_encode($row['ESTILO']));
            $row['COLOR']=trim(utf8_encode($row['COLOR']));
            $row['TALLA']=trim(utf8_encode($row['TALLA']));
            $row['TIPINV']=trim(utf8_encode($row['TIPINV']));
            $row['UNIVEN']=trim(($row['UNIVEN']==0)?'':$row['UNIVEN']);
            $row['PROMEN']=trim(($row['PROMEN']==0)?'':$row['PROMEN']);
             $row['NUMM12']=trim(($row['NUMM12']==0)?'':$row['NUMM12']);
             $row['EXIACT']=trim(($row['EXIACT']==0)?'':$row['EXIACT']);
             $row['ROTINV']=trim(($row['ROTINV']==0)?'':$row['ROTINV']);
             $row['MESINV']=trim(($row['MESINV']==0)?'':$row['MESINV']);
             $row['PORDES']=trim(($row['PORDES']==0)?'':$row['PORDES']);
             $row['FECING']=trim(($row['FECING']==0)?'':$this->formatFecha($row['FECING']));
             $row['FECCOM']=trim(($row['FECCOM']==0)?'':$this->formatFecha($row['FECCOM']));
             $row['FECVEN']=trim(($row['FECVEN']==0)?'':$this->formatFecha($row['FECVEN']));
             $row['FECULT']=trim(($row['FECULT']==0)?'':$this->formatFecha($row['FECULT']));
             $row['DIAANT']=trim(($row['DIAANT']==0)?'':$row['DIAANT']);
             $row['DIAANC']=trim(($row['DIAANC']==0)?'':$row['DIAANC']);
             $row['DIAANV']=trim(($row['DIAANV']==0)?'':$row['DIAANV']);
             $row['ESTADO']=trim(($row['ESTADO']==0)?'':$row['ESTADO']);
             $row['DESDES']=trim(utf8_encode($row['DESDES']));
             $row['ARCD07']=trim(utf8_encode($row['ARCD07']));
            
            $arrayResult[$i] = $row;
            $i++;
        }
            //
                $rowIndex = 6;
                foreach ($arrayResult as $row) {
                    $columnaIndex = 1;
                    foreach ($columnas as $columna) {
                    $valor = $row[$columna];
                    $sheet->setCellValueByColumnAndRow($columnaIndex, $rowIndex, $valor);
                    $cellStyle = $sheet->getStyleByColumnAndRow($columnaIndex, $rowIndex); 
                    if (in_array($columna, ['UNIVEN', 'NUMM12'])) {
                        $cellStyle->getFont()->getColor()->setARGB('00308B');
                    } elseif ($columna === 'PROMEN') {
                        $cellStyle->getFont()->getColor()->setARGB('B9ABFF');
                    } elseif (in_array($columna, ['ROTINV', 'FECCOM'])) {
                        $cellStyle->getFont()->getColor()->setARGB('42AD0F');
                    } elseif ($columna === 'MESINV') {
                        $cellStyle->getFont()->getColor()->setARGB('5B2503');
                    } elseif ($columna === 'EXIACT') {
                        $cellStyle->getFont()->getColor()->setARGB('226A00');
                    } elseif (in_array($columna, ['DESDES', 'ARCD07'])) {
                        $cellStyle->getFont()->getColor()->setARGB('091858');
                    } else {
                        $cellStyle->getFont()->getColor()->setARGB('000000');
                    }
                    $columnaIndex++;
                    }
                    $rowIndex++;
                }

                // Antes de generar el archivo Excel
            $writer = new Xlsx($spreadsheet);

            // Limpiar el búfer de salida
            ob_clean();

            // Establecer las cabeceras para la descarga del archivo
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="Analisis-RotacionInventario.xlsx"');
            header('Cache-Control: max-age=0');

            // Guardar el archivo en la salida
            $writer->save('php://output');
            exit;

    }
    public function formatFecha($fecha) {
        if (!empty($fecha) && $fecha != 0) {
            $anio = substr($fecha, 0, 4);  
            $mes = substr($fecha, 4, 2);   
            $dia = substr($fecha, 6, 2);   
            $fecha_formateada = $anio . '-' . $mes . '-' . $dia;
            return $fecha_formateada;
        } else {
            return '';
        }
    }
    
}

?>