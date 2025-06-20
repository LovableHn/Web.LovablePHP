<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
require 'vendor/autoload.php';
class ZLO0012PController
{

    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $agrup, string $cond, string $filtro, string $title, string $estilo, string $usuario): void
    {
        switch ($request) {
            case "List":
                echo json_encode($this->list($agrup, $cond, $filtro));
                break;
            case "GetDeta":
                echo json_encode($this->getDetalles($agrup, $estilo));
                break;
            case "List3":
                echo json_encode($this->list3($agrup, $cond, $filtro));
                break;
            case "ExportAll":
                echo json_encode($this->exportAll($agrup, $cond, $filtro, $title));
                break;
            case "ListAgrupacion":
                echo json_encode($this->listAgrupacion($usuario));
                break;
            case "GetExist":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->getExistencia($data));
                break;
            case "GetExistSize":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->getExistenciaSize($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function listAgrupacion(string $usuario): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO0702 AS T1 INNER JOIN LBPRDDAT/LO2334 AS T2 ON T1.CODIGO=T2.CODIGO
                WHERE USUARI='$usuario'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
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
    private function getDetalles($agrup, $estilo): array
    {
        $seaVal = '';
        switch (strlen($estilo)) {
            case 1:
                $seaVal = '     ' . $estilo . '';
                break;
            case 2:
                $seaVal = '    ' . $estilo . '';
                break;
            case 3:
                $seaVal = '   ' . $estilo . '';
                break;
            case 4:
                $seaVal = '  ' . $estilo . '';
                break;
            case 5:
                $seaVal = ' ' . $estilo . '';
                break;
            case 6:
                $seaVal = $estilo;
                break;

            default:
                # code...
                break;
        }
        $sql = "SELECT P1.CODIGO,P2.MAEMAR,P1.ESTILO,P1.COLOR,P1.TALLA,P1.UNITOT,P1.VTAMES,P1.UNIVEN,
        P1.PROMEN,P1.EXIACT,P1.ROTINV,P1.MESINV,P1.PORDES,P1.FECING,P1.FECCOM,P1.FECVEN,
        P1.DIAANT,P1.DIAANC,P1.DIAANV,CASE P1.TIPINV WHEN '1' THEN 'L' WHEN '2' THEN 'D' WHEN '3' THEN 'O' WHEN '89' THEN 'NR' ELSE '*' END TIPINV,P2.MAETIP,P3.DESDES AS MARCA,P4.ARCD07 AS GENERO
        FROM(SELECT T1.CODIGO,T1.ESTILO,T1.COLOR,T1.TALLA,
        COALESCE(T2.UNITOT,0) UNITOT,COALESCE(T3.VTAMES,0) VTAMES,
        T1.UNIVEN,T1.PROMEN,T1.EXIACT,T1.ROTINV,T1.MESINV,T1.PORDES,
        T1.FECING,T1.FECCOM,T1.FECVEN,T1.DIAANT,T1.DIAANC,
        T1.DIAANV,T1.TIPINV FROM LBPRDDAT/lo0725 AS T1
        LEFT JOIN (SELECT CODAGR, ESTILO, COLOR, TALLA,SUM(UNITOT) UNITOT
        FROM LBPRDDAT/lo2227 WHERE CODAGR=$agrup AND ESTILO='$seaVal'
        GROUP BY CODAGR, ESTILO, COLOR, TALLA) AS T2
        ON T2.CODAGR=T1.CODIGO AND T2.ESTILO=T1.ESTILO
        AND T2.COLOR=T1.COLOR AND T2.TALLA=T1.TALLA
        LEFT JOIN (SELECT CODAGR, ESTILO, COLOR, TALLA,SUM(UNITOT) VTAMES
        FROM LBPRDDAT/lo2229 WHERE CODAGR=$agrup AND ESTILO='$seaVal'
        GROUP BY CODAGR, ESTILO, COLOR, TALLA) AS T3
        ON T3.CODAGR=T1.CODIGO AND T3.ESTILO=T1.ESTILO
        AND T3.COLOR=T1.COLOR AND T3.TALLA=T1.TALLA
        WHERE T1.CODIGO=$agrup AND T1.ESTILO='$seaVal') AS P1
        INNER JOIN LBPRDDAT/MAEAR201 AS P2 ON P2.MAECOD=P1.ESTILO AND P2.MAECOL=P1.COLOR AND P2.MAETA1=P1.TALLA AND MAEC12=1
        INNER JOIN LBPRDDAT/DESARC AS P3 ON P3.DESCO1=P2.MAEMAR AND P3.DESCOD=1
        INNER JOIN LBPRDDAT/ARCA08 AS P4 ON P4.ARCTI2=P2.MAETIP";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $lastColor = null;
        $estilo = null;
        $totalGeneral = [
            'UNITOT' => 0,
            'VTAMES' => 0,
            'UNIVEN' => 0,
            'PROMEN' => 0,
            'EXIACT' => 0,
            'ROTINV' => 0,
            'MESINV' => 0,
        ];
        $totalPorColor = [
            'UNITOT' => 0,
            'VTAMES' => 0,
            'UNIVEN' => 0,
            'PROMEN' => 0,
            'EXIACT' => 0,
            'ROTINV' => 0,
            'MESINV' => 0,
        ];
        $contadorPromedio = 0;
        while ($row = odbc_fetch_array($result)) {
            $contadorPromedio++;
            $row['MAEMAR'] = trim(utf8_encode($row['MAEMAR']));
            $row['ESTILO'] = trim(utf8_encode($row['ESTILO']));
            $row['COLOR'] = trim(utf8_encode($row['COLOR']));
            $row['TALLA'] = trim(utf8_encode($row['TALLA']));
            $row['UNITOT'] = trim(($row['UNITOT'] == 0) ? '' : $row['UNITOT']);
            $row['VTAMES'] = trim(($row['VTAMES'] == 0) ? '' : $row['VTAMES']);
            $row['UNIVEN'] = trim(($row['UNIVEN'] == 0) ? '' : $row['UNIVEN']);
            $row['PROMEN'] = trim(($row['PROMEN'] == 0) ? '' : $row['PROMEN']);
            $row['EXIACT'] = trim(($row['EXIACT'] == 0) ? '' : $row['EXIACT']);
            $row['ROTINV'] = trim(($row['ROTINV'] == 0) ? '' : $row['ROTINV']);
            $row['MESINV'] = trim(($row['MESINV'] == 0) ? '' : $row['MESINV']);
            $row['PORDES'] = trim(($row['PORDES'] == 0) ? '' : $row['PORDES']);
            $row['FECING'] = trim(($row['FECING'] == 0) ? '' : $row['FECING']);
            $row['FECCOM'] = trim(($row['FECCOM'] == 0) ? '' : $row['FECCOM']);
            $row['FECVEN'] = trim(($row['FECVEN'] == 0) ? '' : $row['FECVEN']);
            $row['DIAANT'] = trim(($row['DIAANT'] == 0) ? '' : $row['DIAANT']);
            $row['DIAANC'] = trim(($row['DIAANC'] == 0) ? '' : $row['DIAANC']);
            $row['DIAANV'] = trim(($row['DIAANV'] == 0) ? '' : $row['DIAANV']);
            $row['TIPINV'] = trim(utf8_encode($row['TIPINV']));
            $row['MAETIP'] = trim(utf8_encode($row['MAETIP']));
            $row['MARCA'] = trim(utf8_encode($row['MARCA']));
            $row['GENERO'] = trim(utf8_encode($row['GENERO']));
            $row['ISTOT'] = " ";
            if ($lastColor !== null && $lastColor !== $row['COLOR']) {
                $totalPorColor['ESTILO'] = $estilo;
                $totalPorColor['COLOR'] = $lastColor;
                $totalPorColor['TALLA'] = " ";
                $totalPorColor['MARCA'] = " ";
                $totalPorColor['GENERO'] = " ";
                $totalPorColor['PORDES'] = " ";
                $totalPorColor['FECING'] = " ";
                $totalPorColor['FECCOM'] = " ";
                $totalPorColor['FECVEN'] = " ";
                $totalPorColor['DIAANT'] = " ";
                $totalPorColor['DIAANC'] = " ";
                $totalPorColor['DIAANV'] = " ";
                $totalPorColor['TIPINV'] = " ";
                $totalPorColor['MAETIP'] = " ";
                $totalPorColor['ISTOT'] = "TOTALC";
                $arrayResult[$i] = $totalPorColor;
                $i++;
                //$totalPorColor = $totalGeneral;
                $totalPorColor = [
                    'UNITOT' => 0,
                    'VTAMES' => 0,
                    'UNIVEN' => 0,
                    'PROMEN' => 0,
                    'EXIACT' => 0,
                    'ROTINV' => 0,
                    'MESINV' => 0,
                ];
            }
            $contColor = 0;
            if ($lastColor == $row['COLOR']) {
                $contColor++;
            }
            $currentMonth = date('m');
            foreach ($totalGeneral as $key => $value) {
                if (is_numeric($row[$key])) {
                    if ($key == 'ROTINV') {
                        $totalPorColor[$key] += (float) $row[$key];
                        $contColor = 0;
                    } else if ($key == 'MESINV') {
                        $totalPorColor[$key] += (float) $row[$key] / $currentMonth;
                    } else {
                        $totalPorColor[$key] += (float) $row[$key];
                    }

                }
            }
            $lastColor = trim(utf8_encode($row['COLOR']));
            $estilo = trim(utf8_encode($row['ESTILO']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if ($lastColor !== null) {
            $totalPorColor['ESTILO'] = $estilo;
            $totalPorColor['COLOR'] = $lastColor;
            $totalPorColor['TALLA'] = " ";
            $totalPorColor['MARCA'] = " ";
            $totalPorColor['GENERO'] = " ";
            $totalPorColor['PORDES'] = " ";
            $totalPorColor['FECING'] = " ";
            $totalPorColor['FECCOM'] = " ";
            $totalPorColor['FECVEN'] = " ";
            $totalPorColor['DIAANT'] = " ";
            $totalPorColor['DIAANC'] = " ";
            $totalPorColor['DIAANV'] = " ";
            $totalPorColor['TIPINV'] = " ";
            $totalPorColor['MAETIP'] = " ";
            $totalPorColor['ISTOT'] = "TOTALC";
            $arrayResult[$i] = $totalPorColor;
            $i++;
        }
        $totalGeneral = [
            'UNITOT' => 0,
            'VTAMES' => 0,
            'UNIVEN' => 0,
            'PROMEN' => 0,
            'EXIACT' => 0,
            'ROTINV' => 0,
            'MESINV' => 0,
        ];
        for ($i = 0; $i < count($arrayResult); $i++) {
            if ($arrayResult[$i]['ISTOT'] == "TOTALC") {
                $totalGeneral['ESTILO'] = $arrayResult[$i]['ESTILO'];
                $totalGeneral['UNITOT'] += (float) $arrayResult[$i]['UNITOT'];
                $totalGeneral['VTAMES'] += (float) $arrayResult[$i]['VTAMES'];
                $totalGeneral['UNIVEN'] += (float) $arrayResult[$i]['UNIVEN'];
                $totalGeneral['PROMEN'] += (float) $arrayResult[$i]['PROMEN'];
                $totalGeneral['EXIACT'] += (float) $arrayResult[$i]['EXIACT'];
                $totalGeneral['ROTINV'] += (float) $arrayResult[$i]['ROTINV'];
                $totalGeneral['MESINV'] += (float) $arrayResult[$i]['MESINV'];
                $arrayResult[$i]['ISTOT'] = 'TOTALC';
            }
        }
        $proRotinv = $totalGeneral['ROTINV'];
        if ($contadorPromedio != 0) {
            $totalGeneral['ROTINV'] = $proRotinv / $contadorPromedio;
        } else {
            $totalGeneral['ROTINV'] = 0;
        }
        $totalGeneral['COLOR'] = " ";
        $totalGeneral['TALLA'] = " ";
        $totalGeneral['MARCA'] = " ";
        $totalGeneral['GENERO'] = " ";
        $totalGeneral['PORDES'] = " ";
        $totalGeneral['FECING'] = " ";
        $totalGeneral['FECCOM'] = " ";
        $totalGeneral['FECVEN'] = " ";
        $totalGeneral['DIAANT'] = " ";
        $totalGeneral['DIAANC'] = " ";
        $totalGeneral['DIAANV'] = " ";
        $totalGeneral['TIPINV'] = " ";
        $totalGeneral['MAETIP'] = " ";
        $totalGeneral['ISTOT'] = "TOTAL";
        $arrayResult[$i] = $totalGeneral;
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
    private function getExistencia($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $agrup = $data['agrup'];
        $estilo = $data['estilo'];
        $filtro = $data['filtro'];
        $condicion = 'AND CANTID<>0';
        if ($filtro == "2") {
            $condicion = 'AND CANTID=0';
        }

        $sql = "SELECT MAEC12,NOMCIA,MAECOD,SUM(CANTID) AS CANTID
            FROM(SELECT MAEC12,T2.NOMCIA,MAECOD,
            ROUND(((ROUND(MAESA2) * 12) + ROUND((MAESA2 - ROUND(MAESA2)) *
            100))) AS CANTID
            FROM LBPRDDAT/MAEAR2 AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2
            ON T1.MAEC12=T2.CODCIA INNER JOIN LBPRDDAT/GRUAR8 AS T3
            ON T1.MAEC12=T3.GRUC01 WHERE T3.GRUC02=1) AS T
            INNER JOIN LBPRDDAT / LO0703 AS T1 ON T.MAEC12 = T1.CODCIA
            WHERE T1.CODIGO = $agrup AND TRIM(T.MAECOD) = '$estilo' $condicion
            GROUP BY MAEC12,NOMCIA,MAECOD
            ORDER BY T.MAEC12";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['MAEC12'] = trim(utf8_encode($row['MAEC12']));
            $row['NOMCIA'] = trim(utf8_encode($row['NOMCIA']));
            $row['MAECOD'] = trim(utf8_encode($row['MAECOD']));
            $row['CANTID'] = floatval($row['CANTID']);
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function getExistenciaSize($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $agrup = $data['agrup'];
        $estilo = $data['estilo'];
        $color = $data['color'];
        $talla = $data['talla'];
        $filtro = $data['filtro'];
        $condicion = 'AND CANTID<>0';
        if ($filtro == "2") {
            $condicion = 'AND CANTID=0';
        }

        $sql = "SELECT MAEC12,MAECOL,MAETA1,NOMCIA,MAECOD,SUM(CANTID) AS CANTID
            FROM(SELECT MAEC12,MAECOL,MAETA1,T2.NOMCIA,MAECOD,
            ROUND(((ROUND(MAESA2) * 12) + ROUND((MAESA2 - ROUND(MAESA2)) *
            100))) AS CANTID
            FROM LBPRDDAT/MAEAR2 AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2
            ON T1.MAEC12=T2.CODCIA INNER JOIN LBPRDDAT/GRUAR8 AS T3
            ON T1.MAEC12=T3.GRUC01 WHERE T3.GRUC02=1) AS T
            INNER JOIN LBPRDDAT / LO0703 AS T1 ON T.MAEC12 = T1.CODCIA
            WHERE T1.CODIGO = $agrup AND TRIM(T.MAECOD) = '$estilo'
            AND TRIM(T.MAECOL) = '$color' AND TRIM(T.MAETA1) = '$talla'  $condicion 
            GROUP BY MAEC12,MAECOL,MAETA1,NOMCIA,MAECOD
            ORDER BY T.MAEC12";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['MAEC12'] = trim(utf8_encode($row['MAEC12']));
            $row['NOMCIA'] = trim(utf8_encode($row['NOMCIA']));
            $row['MAECOD'] = trim(utf8_encode($row['MAECOD']));
            $row['CANTID'] = floatval($row['CANTID']);
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function list(string $agrup, string $cond, string $filtro): array
    {
        if ($cond == 0) {
            $clausula = "AND MAEMAR<=995";
        }
        $filtrosql = "";
        switch ($filtro) {
            case '2':
                $filtrosql = "AND (TIPINV<>2 AND TIPINV<>3 AND TIPINV<>89)";
                break;
            case '3':
                $filtrosql = "AND TIPINV='2'";
                break;
            case '4':
                $filtrosql = "AND TIPINV=3";
                break;
            default:
                # code...
                break;
        }
        $sql = "SELECT * FROM (SELECT ROW_NUMBER() OVER () AS RowNum, MAEMAR, MAETIP, ESTILO, TTOT, MESTOT, UNIVEN, PROMEN, EXIACT, ROTINV, MESINV, CASE WHEN PORDES=999.99 THEN ' ' ELSE PORDES END PORDES, FECING, FECCOM, FECVEN, DIAANT, DIAANC, DIAANV, TIPINV, MARCA, GENERO
        FROM (SELECT T1.maemar, T1.maetip, T1.maecod ESTILO, COALESCE(T3.UNITOT,0) TTOT, COALESCE(T4.UNITOT, 0) MESTOT,
        COALESCE(T2.UNIVEN,0) UNIVEN, COALESCE(T2.PROMEN,0) PROMEN, COALESCE(T2.EXIACT,0) EXIACT, COALESCE(T2.ROTINV,0) ROTINV, COALESCE(T2.MESINV,0) MESINV,
        COALESCE(T2.PORDES,0) PORDES, COALESCE(T2.FECING,0) FECING, COALESCE(T2.FECCOM,0) FECCOM,
        COALESCE(T2.FECVEN,0) FECVEN, COALESCE(T2.DIAANT,0) DIAANT, COALESCE(T2.DIAANC,0) DIAANC, COALESCE(T2.DIAANV,0) DIAANV,
        CASE T2.TIPINV WHEN '1' THEN 'L' WHEN '2' THEN 'D' WHEN '3' THEN 'O' WHEN '89' THEN 'NR' ELSE '*' END TIPINV, COALESCE(T5.DESDES,' ') MARCA, COALESCE(T6.ARCD07,' ') GENERO
        FROM (SELECT maemar, maecod, maetip FROM lbprddat/maear201 WHERE MAEC12=1  GROUP BY maemar, maecod, maetip) AS T1
        LEFT JOIN (SELECT * FROM LBPRDDAT/LO0704 WHERE CODIGO =  " . $agrup . " " . $filtrosql . ") AS T2 ON T1.MAECOD = T2.ESTILO
        LEFT JOIN (SELECT estilo, SUM(unitot) unitot FROM lbprddat/lo222601
        WHERE codagr = " . $agrup . " GROUP BY estilo) AS T3 ON T3.ESTILO = T1.MAECOD
        LEFT JOIN (SELECT ESTILO, UNITOT FROM LBPRDDAT/lo2228 WHERE CODAGR =" . $agrup . ") AS T4 ON T1.MAECOD = T4.ESTILO
        LEFT JOIN LBPRDDAT/desarc AS T5 ON T5.DESCO1 = T1.MAEMAR AND T5.DESCOD=1
        LEFT JOIN LBPRDDAT/ARCA08 AS T6 ON T6.ARCTI2 = T1.MAETIP
        GROUP BY T1.maemar, T1.maetip, T1.MAECOD, T5.DESDES, T6.ARCD07, T3.UNITOT, T4.UNITOT, T2.UNIVEN, T2.PROMEN, T2.EXIACT, T2.ROTINV, T2.MESINV, T2.PORDES, T2.FECING, T2.FECCOM, T2.FECVEN, T2.DIAANT, T2.DIAANC, T2.DIAANV, T2.TIPINV
        ) AS T) AS T1";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $data = array();
        $recordTotal = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['MAEMAR'] = trim(utf8_encode($row['MAEMAR']));
            $row['MAETIP'] = trim(utf8_encode($row['MAETIP']));
            $row['ESTILO'] = trim(utf8_encode($row['ESTILO']));
            $row['TTOT'] = trim(($row['TTOT'] == 0) ? '' : $row['TTOT']);
            $row['MESTOT'] = trim(($row['MESTOT'] == 0) ? '' : $row['MESTOT']);
            $row['UNIVEN'] = trim(($row['UNIVEN'] == 0) ? '' : $row['UNIVEN']);
            $row['PROMEN'] = trim(($row['PROMEN'] == 0) ? '' : $row['PROMEN']);
            $row['EXIACT'] = trim(($row['EXIACT'] == 0) ? '' : $row['EXIACT']);
            $row['ROTINV'] = trim(($row['ROTINV'] == 0) ? '' : $row['ROTINV']);
            $row['MESINV'] = trim(($row['MESINV'] == 0) ? '' : $row['MESINV']);
            $row['PORDES'] = trim(($row['PORDES'] == 0) ? '' : $row['PORDES']);
            $row['FECING'] = trim(($row['FECING'] == 0) ? '' : $row['FECING']);
            $row['FECCOM'] = trim(($row['FECCOM'] == 0) ? '' : $row['FECCOM']);
            $row['FECVEN'] = trim(($row['FECVEN'] == 0) ? '' : $row['FECVEN']);
            $row['DIAANT'] = trim(($row['DIAANT'] == 0) ? '' : $row['DIAANT']);
            $row['DIAANC'] = trim(($row['DIAANC'] == 0) ? '' : $row['DIAANC']);
            $row['DIAANV'] = trim(($row['DIAANV'] == 0) ? '' : $row['DIAANV']);
            $row['TIPINV'] = trim(utf8_encode($row['TIPINV']));
            $row['MARCA'] = trim(utf8_encode($row['MARCA']));
            $row['GENERO'] = trim(utf8_encode($row['GENERO']));
            $data[] = $row;
        }
        $results = array(
            "code" => 200,
            "sql" => $sql,
            "data" => $data
        );
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return $results;
    }
    private function list3(string $agrup, string $cond, string $filtro): array
    {
        $draw = intval($_REQUEST['draw']);
        $start = intval($_REQUEST['start']);
        $length = intval($_REQUEST['length']);
        $search = $_REQUEST['search']['value'];
        $currentPage = floor($start / $length) + 1;
        $pageSize = $length;
        $offset = ($currentPage - 1) * $pageSize;
        $limit = $pageSize;
        // Parámetros de ordenación
        $orderBy = $_REQUEST['order'][0]['column'];
        $orderDir = $_REQUEST['order'][0]['dir'];
        $where = "";
        $clausula = " ";
        $columns = [
            'ESTILO',
            'TTOT',
            'MESTOT',
            'UNIVEN',
            'PROMEN',
            'EXIACT',
            'ROTINV',
            'MESINV',
            'PORDES',
            'FECING',
            'FECCOM',
            'FECVEN',
            'DIAANT',
            'DIAANC',
            'DIAANV',
            'TIPINV',
            'MARCA',
            'GENERO'
        ];
        if (!empty($search)) {
            $searchVal = substr($search, 0, 2);
            $seaVal = '';
            switch (strlen($search)) {
                case 1:
                    $seaVal = '     ' . $search . '';
                    break;
                case 2:
                    $seaVal = '    ' . $search . '';
                    break;
                case 3:
                    $seaVal = '   ' . $search . '';
                    break;
                case 4:
                    $seaVal = '  ' . $search . '';
                    break;
                case 5:
                    $seaVal = ' ' . $search . '';
                    break;
                case 6:
                    $seaVal = $search;
                    break;

                default:
                    # code...
                    break;
            }
            $where = "AND MAECOD LIKE '%$searchVal%' AND MAECOD>='$seaVal'";
        }
        if ($cond == 0) {
            if ($where == '') {
                $clausula = "AND MAEMAR<=995";
            } else {
                $clausula = "AND MAEMAR<=995";
            }
        }
        $filtrosql = "";

        switch ($filtro) {
            case '2':
                $filtrosql = "AND (TIPINV<>2 AND TIPINV<>3 AND TIPINV<>89)";
                break;
            case '3':
                $filtrosql = "AND TIPINV='2'";
                break;
            case '4':
                $filtrosql = "AND TIPINV=3";
                break;
            default:
                # code...
                break;
        }
        $orderByColumn = $columns[$orderBy];
        $orderByDirection = $orderDir == 'desc' ? 'DESC' : 'ASC';
        $orderByClause = " ORDER BY $orderByColumn $orderByDirection";

        $sql = "SELECT * FROM (SELECT ROW_NUMBER() OVER ( $orderByClause) AS RowNum, MAEMAR, MAETIP, ESTILO, TTOT, MESTOT, UNIVEN, PROMEN, EXIACT, ROTINV, MESINV, CASE WHEN PORDES=999.99 THEN ' ' ELSE PORDES END PORDES, FECING, FECCOM, FECVEN, DIAANT, DIAANC, DIAANV, TIPINV, MARCA, GENERO,COUNT(*) OVER() AS TOTALROWS
        FROM (SELECT T1.maemar, T1.maetip, T1.maecod ESTILO, COALESCE(T3.UNITOT,0) TTOT, COALESCE(T4.UNITOT, 0) MESTOT,
        COALESCE(T2.UNIVEN,0) UNIVEN, COALESCE(T2.PROMEN,0) PROMEN, COALESCE(T2.EXIACT,0) EXIACT, COALESCE(T2.ROTINV,0) ROTINV, COALESCE(T2.MESINV,0) MESINV,
        COALESCE(T2.PORDES,0) PORDES, COALESCE(T2.FECING,0) FECING, COALESCE(T2.FECCOM,0) FECCOM,
        COALESCE(T2.FECVEN,0) FECVEN, COALESCE(T2.DIAANT,0) DIAANT, COALESCE(T2.DIAANC,0) DIAANC, COALESCE(T2.DIAANV,0) DIAANV,
        CASE T2.TIPINV WHEN '1' THEN 'L' WHEN '2' THEN 'D' WHEN '3' THEN 'O' WHEN '89' THEN 'NR' ELSE '*' END TIPINV, COALESCE(T5.DESDES,' ') MARCA, COALESCE(T6.ARCD07,' ') GENERO
        FROM (SELECT maemar, maecod, maetip FROM lbprddat/maear201 WHERE MAEC12=1  " . $where . " " . $clausula . "  GROUP BY maemar, maecod, maetip) AS T1
        LEFT JOIN (SELECT * FROM LBPRDDAT/LO0704 WHERE CODIGO =  " . $agrup . " " . $filtrosql . ") AS T2 ON T1.MAECOD = T2.ESTILO
        LEFT JOIN (SELECT estilo, SUM(unitot) unitot FROM lbprddat/lo222601

        WHERE codagr = " . $agrup . " GROUP BY estilo) AS T3 ON T3.ESTILO = T1.MAECOD
        LEFT JOIN (SELECT ESTILO, UNITOT FROM LBPRDDAT/lo2228 WHERE CODAGR =" . $agrup . ") AS T4 ON T1.MAECOD = T4.ESTILO
        LEFT JOIN LBPRDDAT/desarc AS T5 ON T5.DESCO1 = T1.MAEMAR AND T5.DESCOD=1
        LEFT JOIN LBPRDDAT/ARCA08 AS T6 ON T6.ARCTI2 = T1.MAETIP
        GROUP BY T1.maemar, T1.maetip, T1.MAECOD, T5.DESDES, T6.ARCD07, T3.UNITOT, T4.UNITOT, T2.UNIVEN, T2.PROMEN, T2.EXIACT, T2.ROTINV, T2.MESINV, T2.PORDES, T2.FECING, T2.FECCOM, T2.FECVEN, T2.DIAANT, T2.DIAANC, T2.DIAANV, T2.TIPINV
        ) AS T) AS T1 WHERE RowNum BETWEEN $offset + 1 AND $offset + $limit ";


        $result = odbc_exec($this->db->getConnection(), $sql);
        $data = array();
        $recordTotal = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['MAEMAR'] = trim(utf8_encode($row['MAEMAR']));
            $row['MAETIP'] = trim(utf8_encode($row['MAETIP']));
            $row['ESTILO'] = trim(utf8_encode($row['ESTILO']));
            $row['TTOT'] = trim(($row['TTOT'] == 0) ? '' : $row['TTOT']);
            $row['MESTOT'] = trim(($row['MESTOT'] == 0) ? '' : $row['MESTOT']);
            $row['UNIVEN'] = trim(($row['UNIVEN'] == 0) ? '' : $row['UNIVEN']);
            $row['PROMEN'] = trim(($row['PROMEN'] == 0) ? '' : $row['PROMEN']);
            $row['EXIACT'] = trim(($row['EXIACT'] == 0) ? '' : $row['EXIACT']);
            $row['ROTINV'] = trim(($row['ROTINV'] == 0) ? '' : $row['ROTINV']);
            $row['MESINV'] = trim(($row['MESINV'] == 0) ? '' : $row['MESINV']);
            $row['PORDES'] = trim(($row['PORDES'] == 0) ? '' : $row['PORDES']);
            $row['FECING'] = trim(($row['FECING'] == 0) ? '' : $row['FECING']);
            $row['FECCOM'] = trim(($row['FECCOM'] == 0) ? '' : $row['FECCOM']);
            $row['FECVEN'] = trim(($row['FECVEN'] == 0) ? '' : $row['FECVEN']);
            $row['DIAANT'] = trim(($row['DIAANT'] == 0) ? '' : $row['DIAANT']);
            $row['DIAANC'] = trim(($row['DIAANC'] == 0) ? '' : $row['DIAANC']);
            $row['DIAANV'] = trim(($row['DIAANV'] == 0) ? '' : $row['DIAANV']);
            $row['TIPINV'] = trim(utf8_encode($row['TIPINV']));
            $row['MARCA'] = trim(utf8_encode($row['MARCA']));
            $row['GENERO'] = trim(utf8_encode($row['GENERO']));
            $data[] = $row;
            $recordTotal = $row['TOTALROWS'];
        }
        $results = array(
            "sql" => $sql,
            "draw" => $draw,
            "recordsTotal" => $recordTotal,
            "recordsFiltered" => $recordTotal,
            "data" => $data
        );
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return $results;
    }

    private function exportAll(string $agrup, string $cond, string $filtro, string $title)
    {

        // Crear un objeto Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Establecer el título "TIENDAS DE HONDURAS"
        $sheet->setCellValue('A1', $title);
        $sheet->mergeCells('A1:R1');  // Fusiona las celdas desde A1 hasta R1
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->setName('Arial');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');
        // Establecer el subtítulo "REPORTE DE ANALISIS DE MOVIMIENTO DE INVENTARIO"
        $sheet->setCellValue('A2', 'REPORTE DE ANALISIS DE MOVIMIENTO DE INVENTARIO');
        $sheet->mergeCells('A2:R2');  // Fusiona las celdas desde A2 hasta R2
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13)->setName('Arial');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A2')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');
        // Agrega una fila en blanco
        $sheet->mergeCells('A3:R3');  // Fusiona las celdas desde A2 hasta R2
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A3')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');
        $sheet->mergeCells('A4:R4');  // Fusiona las celdas desde A2 hasta R2
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');


        // Definir los encabezados de las columnas
        $columnasEnca = ['Estilo', 'Und. Vtas Totales', 'Und. Vtas. Mes Proceso', 'Und. Vtas. Ult. 12 Meses', 'Prom. Mensual', 'Existencia Actual', 'Rot. Inv', 'Meses Inventario', '% Descuento', 'Fecha Ingreso', 'Fecha Ult/Compra', 'Fecha Ult/Venta', 'Días antigüedad', 'Días Ant. Ult/Compra', 'Días Ant. Ult/Venta', 'Tipo Inventario', 'Marca', 'Genero'];

        $columnas = ['ESTILO', 'TTOT', 'MESTOT', 'UNIVEN', 'PROMEN', 'EXIACT', 'ROTINV', 'MESINV', 'PORDES', 'FECING', 'FECCOM', 'FECVEN', 'DIAANT', 'DIAANC', 'DIAANV', 'TIPINV', 'MARCA', 'GENERO'];
        $columnaIndex = 1;
        foreach ($columnasEnca as $columna) {
            $cell = $sheet->setCellValueByColumnAndRow($columnaIndex, 5, $columna);  // Los encabezados comienzan en la fila 6
            $sheet->getStyleByColumnAndRow($columnaIndex, 5)->getFont()->setBold(true)->setName('Arial');
            $sheet->getStyleByColumnAndRow($columnaIndex, 5)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('CCCCCC');
            $sheet->getColumnDimensionByColumn($columnaIndex)->setAutoSize(true); // Establecer el ancho de la columna para que se ajuste automáticamente
            $columnaIndex++;
        }

        // Obtener los datos de la consulta y escribirlos en el archivo Excel
        $clausula = " ";
        if ($cond == 0) {
            $clausula = "WHERE MAEMAR<=995";
        }
        $filtrosql = "";
        switch ($filtro) {
            case '2':
                $filtrosql = "AND (TIPINV<>2 AND TIPINV<>3 AND TIPINV<>89)";
                break;
            case '3':
                $filtrosql = "AND TIPINV='2'";
                break;
            case '4':
                $filtrosql = "AND TIPINV=3";
                break;
            default:
                # code...
                break;
        }
        $sql = "SELECT T1.maemar, T1.maetip, T1.maecod ESTILO, COALESCE(T3.UNITOT,0) TTOT, COALESCE(T4.UNITOT, 0) MESTOT,
        COALESCE(T2.UNIVEN,0) UNIVEN, COALESCE(T2.PROMEN,0) PROMEN, COALESCE(T2.EXIACT,0) EXIACT, COALESCE(T2.ROTINV,0) ROTINV, COALESCE(T2.MESINV,0) MESINV,
        CASE WHEN T2.PORDES=999.99 THEN ' ' ELSE PORDES END PORDES, COALESCE(T2.FECING,0) FECING, COALESCE(T2.FECCOM,0) FECCOM,
        COALESCE(T2.FECVEN,0) FECVEN, COALESCE(T2.DIAANT,0) DIAANT, COALESCE(T2.DIAANC,0) DIAANC, COALESCE(T2.DIAANV,0) DIAANV,
        CASE T2.TIPINV WHEN '1' THEN 'L' WHEN '2' THEN 'D' WHEN '3' THEN 'O' WHEN '89' THEN 'NR' ELSE '*' END TIPINV, COALESCE(T5.DESDES,' ') MARCA, COALESCE(T6.ARCD07,' ') GENERO
        FROM (SELECT maemar, maecod, maetip FROM lbprddat/maear201 WHERE MAEC12=1   GROUP BY maemar, maecod, maetip) AS T1
        LEFT JOIN (SELECT * FROM LBPRDDAT/LO0704 WHERE CODIGO =  " . $agrup . " " . $filtrosql . ") AS T2 ON T1.MAECOD = T2.ESTILO
        LEFT JOIN (SELECT estilo, SUM(unitot) unitot FROM lbprddat/lo222601

        WHERE codagr = " . $agrup . " GROUP BY estilo) AS T3 ON T3.ESTILO = T1.MAECOD
        LEFT JOIN (SELECT ESTILO, UNITOT FROM LBPRDDAT/lo2228 WHERE CODAGR =" . $agrup . ") AS T4 ON T1.MAECOD = T4.ESTILO
        LEFT JOIN LBPRDDAT/desarc AS T5 ON T5.DESCO1 = T1.MAEMAR AND T5.DESCOD=1
        LEFT JOIN LBPRDDAT/ARCA08 AS T6 ON T6.ARCTI2 = T1.MAETIP
        GROUP BY T1.maemar, T1.maetip, T1.MAECOD, T5.DESDES, T6.ARCD07, T3.UNITOT, T4.UNITOT, T2.UNIVEN, T2.PROMEN, T2.EXIACT, T2.ROTINV, T2.MESINV, T2.PORDES, T2.FECING, T2.FECCOM, T2.FECVEN, T2.DIAANT, T2.DIAANC, T2.DIAANV, T2.TIPINV";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['MAEMAR'] = trim(utf8_encode($row['MAEMAR']));
            $row['MAETIP'] = trim(utf8_encode($row['MAETIP']));
            $row['ESTILO'] = trim(utf8_encode($row['ESTILO']));
            $row['TTOT'] = trim(($row['TTOT'] == 0) ? '' : $row['TTOT']);
            $row['MESTOT'] = trim(($row['MESTOT'] == 0) ? '' : $row['MESTOT']);
            $row['UNIVEN'] = trim(($row['UNIVEN'] == 0) ? '' : $row['UNIVEN']);
            $row['PROMEN'] = trim(($row['PROMEN'] == 0) ? '' : $row['PROMEN']);
            $row['EXIACT'] = trim(($row['EXIACT'] == 0) ? '' : $row['EXIACT']);
            $row['ROTINV'] = trim(($row['ROTINV'] == 0) ? '' : $row['ROTINV']);
            $row['MESINV'] = trim(($row['MESINV'] == 0) ? '' : $row['MESINV']);
            $row['PORDES'] = trim(($row['PORDES'] == 0) ? '' : $row['PORDES']);
            $row['FECING'] = trim(($row['FECING'] == 0) ? '' : $this->formatFecha($row['FECING']));
            $row['FECCOM'] = trim(($row['FECCOM'] == 0) ? '' : $this->formatFecha($row['FECCOM']));
            $row['FECVEN'] = trim(($row['FECVEN'] == 0) ? '' : $this->formatFecha($row['FECVEN']));
            $row['DIAANT'] = trim(($row['DIAANT'] == 0) ? '' : $row['DIAANT']);
            $row['DIAANC'] = trim(($row['DIAANC'] == 0) ? '' : $row['DIAANC']);
            $row['DIAANV'] = trim(($row['DIAANV'] == 0) ? '' : $row['DIAANV']);
            $row['TIPINV'] = trim(utf8_encode($row['TIPINV']));
            $row['MARCA'] = trim(utf8_encode($row['MARCA']));
            $row['GENERO'] = trim(utf8_encode($row['GENERO']));

            $arrayResult[$i] = $row;
            $i++;
        }
        $rowIndex = 6;
        foreach ($arrayResult as $row) {
            $columnaIndex = 1;
            foreach ($columnas as $columna) {
                $valor = $row[$columna];
                $sheet->setCellValueByColumnAndRow($columnaIndex, $rowIndex, $valor);
                $columnaIndex++;
            }
            $rowIndex++;
        }
        $writer = new Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Analisis-MovimientoInventario.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    public function formatFecha($fecha)
    {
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