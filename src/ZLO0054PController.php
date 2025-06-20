<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
require 'vendor/autoload.php';
class ZLO0054PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request): void
    {
        switch ($request) {
            case "List1":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->list1($data));
                break;
            case "List2":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->list2($data));
                break;
            case "List3":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->list3($data));
                break;
            case "List4":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->list4($data));
                break;
            case "List5":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->list5($data));
                break;
            case "GetDetalles1":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->getDetalles1($data));
                break;
            case "GetDetalles2":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->getDetalles2($data));
                break;
            case "GetChartData":
                echo json_encode($this->getChartData());
                break;
            case "GetTotales1":
                echo json_encode($this->getTotales1());
                break;
            case "GetTotales2":
                echo json_encode($this->getTotales2());
                break;
            case "GetTotales3":
                echo json_encode($this->getTotales3());
                break;
            case "ExportExcel1":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->exportExcel1($data));
                break;
            case "ExportExcel2":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->exportExcel2($data));
                break;

            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    public function list1($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $order = [];
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        $orderSearch = "ORDER BY T1.MESPRO";
        foreach ($order as $index => $ord) {
            $orderColumn = $ord['column'];
            $orderDir = $ord['dir'];
            switch ($orderColumn) {
                case 0:
                    $orderSearch = "ORDER BY T1.MESPRO $orderDir";
                    break;
                case 1:
                    $orderSearch = "ORDER BY T2.CANANO1 $orderDir";
                    break;
                case 2:
                    $orderSearch = "ORDER BY T1.VALANO1 $orderDir";
                    break;
                case 3:
                    $orderSearch = "ORDER BY T2.CANANO2 $orderDir";
                    break;
                case 4:
                    $orderSearch = "ORDER BY T1.VALANO2 $orderDir";
                    break;
                case 5:
                    $orderSearch = "ORDER BY T2.CANANO3 $orderDir";
                    break;
                case 6:
                    $orderSearch = "ORDER BY T1.VALANO3 $orderDir";
                    break;
                case 7:
                    $orderSearch = "ORDER BY T2.CANANO4 $orderDir";
                    break;
                case 8:
                    $orderSearch = "ORDER BY T1.VALANO4 $orderDir";
                    break;
                case 9:
                    $orderSearch = "ORDER BY T2.CANANO5 $orderDir";
                    break;
                case 10:
                    $orderSearch = "ORDER BY T1.VALANO5 $orderDir";
                    break;

            }
        }
        $ano = date("Y");
        $meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
        $sql = "SELECT T1.MESPRO, T2.CANANO1, T1.VALANO1, T2.CANANO2,
                T1.VALANO2, T2.CANANO3, T1.VALANO3, T2.CANANO4, T1.VALANO4, T2.CANANO5, T1.VALANO5 
                FROM (SELECT MESPRO,
                SUM(CASE WHEN ANOPRO = $ano THEN SUBTOT ELSE 0 END) AS VALANO1,
                SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN SUBTOT ELSE 0 END) AS VALANO2,
                SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN SUBTOT ELSE 0 END) AS VALANO3,
                SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN SUBTOT ELSE 0 END) AS VALANO4,
                SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN SUBTOT ELSE 0 END) AS VALANO5 
                FROM LBPRDDAT/LO0850 WHERE CODCIA = 1
                GROUP BY MESPRO ORDER BY MESPRO) AS T1 
                INNER JOIN (SELECT MESPRO,
                SUM(CASE WHEN ANOPRO = " . $ano . " THEN CANUNI ELSE 0 END) AS CANANO1,
                SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN CANUNI ELSE 0 END) AS CANANO2,
                SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN CANUNI ELSE 0 END) AS CANANO3,
                SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN CANUNI ELSE 0 END) AS CANANO4,
                SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN CANUNI ELSE 0 END) AS CANANO5 
                FROM LBPRDDAT/LO0913 WHERE CODCIA = 1
                GROUP BY MESPRO ORDER BY MESPRO) AS T2
                ON T1.MESPRO = T2.MESPRO $orderSearch";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["MESPRO"] = rtrim(utf8_encode($row['MESPRO']));
            $row["MES"] = $meses[intval($row["MESPRO"]) - 1];
            $row["VALANO1"] = rtrim(utf8_encode($row['VALANO1']));
            $row["VALANO2"] = rtrim(utf8_encode($row['VALANO2']));
            $row["VALANO3"] = rtrim(utf8_encode($row['VALANO3']));
            $row["VALANO4"] = rtrim(utf8_encode($row['VALANO4']));
            $row["VALANO5"] = rtrim(utf8_encode($row['VALANO5']));
            $row["CANANO1"] = $this->subcon2(floatval($row['CANANO1']));
            $row["CANANO2"] = $this->subcon2(floatval($row['CANANO2']));
            $row["CANANO3"] = $this->subcon2(floatval($row['CANANO3']));
            $row["CANANO4"] = $this->subcon2(floatval($row['CANANO4']));
            $row["CANANO5"] = $this->subcon2(floatval($row['CANANO5']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult,
                "ano" => $ano,
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    public function list2($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $ano = date("Y");

        $order = [];
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        $orderSearch = "ORDER BY CODVEN";
        foreach ($order as $index => $ord) {
            $orderColumn = $ord['column'];
            $orderDir = $ord['dir'];
            switch ($orderColumn) {
                case 1:
                    $orderSearch = "ORDER BY CODVEN $orderDir";
                    break;
                case 2:
                    $orderSearch = "ORDER BY CANANO1 $orderDir";
                    break;
                case 3:
                    $orderSearch = "ORDER BY VALANO1 $orderDir";
                    break;
                case 4:
                    $orderSearch = "ORDER BY CANANO2 $orderDir";
                    break;
                case 5:
                    $orderSearch = "ORDER BY VALANO2 $orderDir";
                    break;
                case 6:
                    $orderSearch = "ORDER BY CANANO3 $orderDir";
                    break;
                case 7:
                    $orderSearch = "ORDER BY VALANO3 $orderDir";
                    break;
                case 8:
                    $orderSearch = "ORDER BY CANANO4 $orderDir";
                    break;
                case 9:
                    $orderSearch = "ORDER BY VALANO4 $orderDir";
                    break;
                case 10:
                    $orderSearch = "ORDER BY CANANO5 $orderDir";
                    break;
                case 11:
                    $orderSearch = "ORDER BY VALANO5 $orderDir";
                    break;

            }
        }
        $meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
        $sql = "SELECT CODVEN,MAENO3,
                SUM(CASE WHEN ANOPRO = $ano THEN CANTID ELSE 0 END) AS CANANO1,
                SUM(CASE WHEN ANOPRO = $ano THEN VALOR ELSE 0 END) AS VALANO1,
                SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN CANTID ELSE 0 END) AS CANANO2,
                SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN VALOR ELSE 0 END) AS VALANO2,
                SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN CANTID ELSE 0 END) AS CANANO3,
                SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN VALOR ELSE 0 END) AS VALANO3,
                SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN CANTID ELSE 0 END) AS CANANO4,
                SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN VALOR ELSE 0 END) AS VALANO4,
                SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN CANTID ELSE 0 END) AS CANANO5,
                SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN VALOR ELSE 0 END) AS VALANO5
                FROM (SELECT ANOPRO, CODVEN, SUM(ROUND(((ROUND(CANTID)*12) +ROUND((CANTID - ROUND(CANTID)) * 100)))) CANTID, SUM(VALOR) VALOR
                FROM LBPRDDAT/LO161501 WHERE ANOPRO BETWEEN " . ($ano - 4) . " AND $ano AND CODCIA=1
                GROUP BY ANOPRO, CODVEN
                ORDER BY ANOPRO,CODVEN) AS T 
                INNER JOIN LBPRDDAT/MAEA01 AS T1
                ON T.CODVEN = T1.MAEC15
                WHERE T1.MAEC14 = 1
                GROUP BY CODVEN,MAENO3 $orderSearch";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["CODVEN"] = rtrim(utf8_encode($row['CODVEN']));
            $row["MAENO3"] = rtrim(utf8_encode($row['MAENO3']));
            $row["VALANO1"] = rtrim(utf8_encode($row['VALANO1']));
            $row["VALANO2"] = rtrim(utf8_encode($row['VALANO2']));
            $row["VALANO3"] = rtrim(utf8_encode($row['VALANO3']));
            $row["VALANO4"] = rtrim(utf8_encode($row['VALANO4']));
            $row["VALANO5"] = rtrim(utf8_encode($row['VALANO5']));
            $row["CANANO1"] = $this->subcon2(floatval($row['CANANO1']));
            $row["CANANO2"] = $this->subcon2(floatval($row['CANANO2']));
            $row["CANANO3"] = $this->subcon2(floatval($row['CANANO3']));
            $row["CANANO4"] = $this->subcon2(floatval($row['CANANO4']));
            $row["CANANO5"] = $this->subcon2(floatval($row['CANANO5']));
            $row["DETALLE"] = [];
            $arrayDetalle = [];
            for ($j = 1; $j <= 12; $j++) {
                $arrayDetalle[$j] = [
                    "MESPRO" => $j,
                    "MES" => $meses[$j - 1],
                    "CANANO1" => 0,
                    "VALANO1" => 0,
                    "CANANO2" => 0,
                    "VALANO2" => 0,
                    "CANANO3" => 0,
                    "VALANO3" => 0,
                    "CANANO4" => 0,
                    "VALANO4" => 0,
                    "CANANO5" => 0,
                    "VALANO5" => 0,
                ];
            }

            $sqlDetalle = "SELECT MESPRO,
            SUM(CASE WHEN ANOPRO = $ano THEN CANTID ELSE 0 END) AS CANANO1,
            SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN CANTID ELSE 0 END) AS CANANO2,
            SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN CANTID ELSE 0 END) AS CANANO3,
            SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN CANTID ELSE 0 END) AS CANANO4,
            SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN CANTID ELSE 0 END) AS CANANO5,
            SUM(CASE WHEN ANOPRO = $ano THEN VALOR ELSE 0 END) AS VALANO1,
            SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN VALOR ELSE 0 END) AS VALANO2,
            SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN VALOR ELSE 0 END) AS VALANO3,
            SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN VALOR ELSE 0 END) AS VALANO4,
            SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN VALOR ELSE 0 END) AS VALANO5
            FROM (SELECT CODCIA, ANOPRO, MESPRO, CODVEN, ROUND(((ROUND(CANTID)*12) +ROUND((CANTID - ROUND(CANTID)) * 100))) AS CANTID,
            VALOR FROM LBPRDDAT/LO161501) AS T 
            WHERE CODCIA = 1 AND CODVEN=" . $row["CODVEN"] . "
            GROUP BY MESPRO ORDER BY MESPRO";

            $resultDetalle = odbc_exec($this->db->getConnection(), $sqlDetalle);

            while ($rowDetalle = odbc_fetch_array($resultDetalle)) {
                $mesIndex = intval($rowDetalle["MESPRO"]);
                $arrayDetalle[$mesIndex]["CANANO1"] = $this->subcon2(floatval($rowDetalle['CANANO1']));
                $arrayDetalle[$mesIndex]["VALANO1"] = rtrim(utf8_encode($rowDetalle['VALANO1']));
                $arrayDetalle[$mesIndex]["CANANO2"] = $this->subcon2(floatval($rowDetalle['CANANO2']));
                $arrayDetalle[$mesIndex]["VALANO2"] = rtrim(utf8_encode($rowDetalle['VALANO2']));
                $arrayDetalle[$mesIndex]["CANANO3"] = $this->subcon2(floatval($rowDetalle['CANANO3']));
                $arrayDetalle[$mesIndex]["VALANO3"] = rtrim(utf8_encode($rowDetalle['VALANO3']));
                $arrayDetalle[$mesIndex]["CANANO4"] = $this->subcon2(floatval($rowDetalle['CANANO4']));
                $arrayDetalle[$mesIndex]["VALANO4"] = rtrim(utf8_encode($rowDetalle['VALANO4']));
                $arrayDetalle[$mesIndex]["CANANO5"] = $this->subcon2(floatval($rowDetalle['CANANO5']));
                $arrayDetalle[$mesIndex]["VALANO5"] = rtrim(utf8_encode($rowDetalle['VALANO5']));
            }
            $row["DETALLE"] = array_values($arrayDetalle);

            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult,
                "ano" => $ano,
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    public function list3($data): array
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
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $currentPage = floor($start / $length) + 1;
        $offset = ($currentPage - 1) * $length;
        $limit = $length;
        $order = [];
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        $orderSearch = "ORDER BY MAENO4";
        foreach ($order as $index => $ord) {
            $orderColumn = $ord['column'];
            $orderDir = $ord['dir'];
            switch ($orderColumn) {
                case 1:
                    $orderSearch = "ORDER BY MAENO4 $orderDir";
                    break;
                case 2:
                    $orderSearch = "ORDER BY CANANO1 $orderDir";
                    break;
                case 3:
                    $orderSearch = "ORDER BY VALANO1 $orderDir";
                    break;
                case 4:
                    $orderSearch = "ORDER BY CANANO2 $orderDir";
                    break;
                case 5:
                    $orderSearch = "ORDER BY VALANO2 $orderDir";
                    break;
                case 6:
                    $orderSearch = "ORDER BY CANANO3 $orderDir";
                    break;
                case 7:
                    $orderSearch = "ORDER BY VALANO3 $orderDir";
                    break;
                case 8:
                    $orderSearch = "ORDER BY CANANO4 $orderDir";
                    break;
                case 9:
                    $orderSearch = "ORDER BY VALANO4 $orderDir";
                    break;
                case 10:
                    $orderSearch = "ORDER BY CANANO5 $orderDir";
                    break;
                case 11:
                    $orderSearch = "ORDER BY VALANO5 $orderDir";
                    break;

            }
        }

        $ano = date("Y");
        $meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
        $sql = "SELECT MAENO4,CANANO1,VALANO1,CANANO2,VALANO2,CANANO3,
                VALANO3,CANANO4,VALANO4,CANANO5,VALANO5,ROWNUMBER,TOTALROWS FROM (
                SELECT REPLACE(TRIM(MAENO4), '''', '') AS MAENO4,ROW_NUMBER() OVER(ORDER BY MAENO4) AS ROWNUMBER,
                COUNT(*) OVER() AS TOTALROWS,
                SUM(CASE WHEN ANOPRO = $ano THEN CANTID ELSE 0 END) AS CANANO1,
                SUM(CASE WHEN ANOPRO = $ano THEN VALOR ELSE 0 END) AS VALANO1,
                SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN CANTID ELSE 0 END) AS CANANO2,
                SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN VALOR ELSE 0 END) AS VALANO2,
                SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN CANTID ELSE 0 END) AS CANANO3,
                SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN VALOR ELSE 0 END) AS VALANO3,
                SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN CANTID ELSE 0 END) AS CANANO4,
                SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN VALOR ELSE 0 END) AS VALANO4,
                SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN CANTID ELSE 0 END) AS CANANO5,
                SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN VALOR ELSE 0 END) AS VALANO5
                FROM (SELECT HISA51 ANOPRO, HISN16 CODCIU,HISN17 CODCLI,SUM(ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100)))) CANTID, SUM(HISV17) VALOR
                FROM LBPRDDAT/HISA49
                WHERE HISA51 BETWEEN " . ($ano - 4) . " AND $ano AND HIS038=1
                GROUP BY HISA51,HISN16,HISN17
                ORDER BY HISA51,HISN16,HISN17) AS T 
                INNER JOIN LBPRDDAT/MAEA02 AS T1
                ON T.CODCIU = T1.MAEC19 AND T.CODCLI = T1.MAENU3
                GROUP BY MAENO4) AS T
                WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit  $orderSearch";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["MAENO4"] = rtrim(utf8_encode($row['MAENO4']));
            $row["VALANO1"] = rtrim(utf8_encode($row['VALANO1']));
            $row["VALANO2"] = rtrim(utf8_encode($row['VALANO2']));
            $row["VALANO3"] = rtrim(utf8_encode($row['VALANO3']));
            $row["VALANO4"] = rtrim(utf8_encode($row['VALANO4']));
            $row["VALANO5"] = rtrim(utf8_encode($row['VALANO5']));
            $row["CANANO1"] = $this->subcon2(floatval($row['CANANO1']));
            $row["CANANO2"] = $this->subcon2(floatval($row['CANANO2']));
            $row["CANANO3"] = $this->subcon2(floatval($row['CANANO3']));
            $row["CANANO4"] = $this->subcon2(floatval($row['CANANO4']));
            $row["CANANO5"] = $this->subcon2(floatval($row['CANANO5']));
            $row['ROWNUMBER'] = trim(utf8_encode($row['ROWNUMBER']));
            $recordTotal = trim(utf8_encode($row['TOTALROWS']));
            $row["DETALLE"] = [];
            $arrayDetalle = [];
            for ($j = 1; $j <= 12; $j++) {
                $arrayDetalle[$j] = [
                    "MESPRO" => $j,
                    "MES" => $meses[$j - 1],
                    "CANANO1" => 0,
                    "VALANO1" => 0,
                    "CANANO2" => 0,
                    "VALANO2" => 0,
                    "CANANO3" => 0,
                    "VALANO3" => 0,
                    "CANANO4" => 0,
                    "VALANO4" => 0,
                    "CANANO5" => 0,
                    "VALANO5" => 0,
                ];
            }
            $sqlDetalle = "SELECT HISM11 AS MESPRO,
            SUM(CASE WHEN HISA51 = $ano THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO1,
            SUM(CASE WHEN HISA51 = " . ($ano - 1) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO2,
            SUM(CASE WHEN HISA51 = " . ($ano - 2) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO3,
            SUM(CASE WHEN HISA51 = " . ($ano - 3) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO4,
            SUM(CASE WHEN HISA51 = " . ($ano - 4) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO5,
            SUM(CASE WHEN HISA51 = $ano THEN HISV17 ELSE 0 END) AS VALANO1,
            SUM(CASE WHEN HISA51 = " . ($ano - 1) . " THEN HISV17 ELSE 0 END) AS VALANO2,
            SUM(CASE WHEN HISA51 = " . ($ano - 2) . " THEN HISV17 ELSE 0 END) AS VALANO3,
            SUM(CASE WHEN HISA51 = " . ($ano - 3) . " THEN HISV17 ELSE 0 END) AS VALANO4,
            SUM(CASE WHEN HISA51 = " . ($ano - 4) . " THEN HISV17 ELSE 0 END) AS VALANO5
            FROM LBPRDDAT/HISA49 AS T INNER JOIN LBPRDDAT/MAEA02 AS T1
            ON T.HISN16 = T1.MAEC19 AND T.HISN17 = T1.MAENU3
            WHERE HIS038 = 1 AND T1.MAENO4='" . $row["MAENO4"] . "'
            GROUP BY HISM11 ORDER BY HISM11";

            $resultDetalle = odbc_exec($this->db->getConnection(), $sqlDetalle);
            while ($rowDetalle = odbc_fetch_array($resultDetalle)) {
                $mesIndex = intval($rowDetalle["MESPRO"]);
                $arrayDetalle[$mesIndex]["CANANO1"] = $this->subcon2(floatval($rowDetalle['CANANO1']));
                $arrayDetalle[$mesIndex]["VALANO1"] = rtrim(utf8_encode($rowDetalle['VALANO1']));
                $arrayDetalle[$mesIndex]["CANANO2"] = $this->subcon2(floatval($rowDetalle['CANANO2']));
                $arrayDetalle[$mesIndex]["VALANO2"] = rtrim(utf8_encode($rowDetalle['VALANO2']));
                $arrayDetalle[$mesIndex]["CANANO3"] = $this->subcon2(floatval($rowDetalle['CANANO3']));
                $arrayDetalle[$mesIndex]["VALANO3"] = rtrim(utf8_encode($rowDetalle['VALANO3']));
                $arrayDetalle[$mesIndex]["CANANO4"] = $this->subcon2(floatval($rowDetalle['CANANO4']));
                $arrayDetalle[$mesIndex]["VALANO4"] = rtrim(utf8_encode($rowDetalle['VALANO4']));
                $arrayDetalle[$mesIndex]["CANANO5"] = $this->subcon2(floatval($rowDetalle['CANANO5']));
                $arrayDetalle[$mesIndex]["VALANO5"] = rtrim(utf8_encode($rowDetalle['VALANO5']));
            }
            $row["DETALLE"] = array_values($arrayDetalle);
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "draw" => $draw,
                "recordsTotal" => $recordTotal,
                "recordsFiltered" => $recordTotal,
                "data" => $arrayResult,
                "ano" => $ano,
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
    public function list4($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');
        $ano = date("Y");
        $order = [];
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        $orderSearch = "ORDER BY PAICOD";
        foreach ($order as $index => $ord) {
            $orderColumn = $ord['column'];
            $orderDir = $ord['dir'];
            switch ($orderColumn) {
                case 1:
                    $orderSearch = "ORDER BY PAICOD $orderDir";
                    break;
                case 2:
                    $orderSearch = "ORDER BY CANANO1 $orderDir";
                    break;
                case 3:
                    $orderSearch = "ORDER BY VALANO1 $orderDir";
                    break;
                case 4:
                    $orderSearch = "ORDER BY CANANO2 $orderDir";
                    break;
                case 5:
                    $orderSearch = "ORDER BY VALANO2 $orderDir";
                    break;
                case 6:
                    $orderSearch = "ORDER BY CANANO3 $orderDir";
                    break;
                case 7:
                    $orderSearch = "ORDER BY VALANO3 $orderDir";
                    break;
                case 8:
                    $orderSearch = "ORDER BY CANANO4 $orderDir";
                    break;
                case 9:
                    $orderSearch = "ORDER BY VALANO4 $orderDir";
                    break;
                case 10:
                    $orderSearch = "ORDER BY CANANO5 $orderDir";
                    break;
                case 11:
                    $orderSearch = "ORDER BY VALANO5 $orderDir";
                    break;

            }
        }
        $meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
        $sql = "SELECT PAICOD,PAIDES,
                SUM(CASE WHEN ANOPRO = $ano THEN CANTID ELSE 0 END) AS CANANO1,
                SUM(CASE WHEN ANOPRO = $ano THEN VALOR ELSE 0 END) AS VALANO1,
                SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN CANTID ELSE 0 END) AS CANANO2,
                SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN VALOR ELSE 0 END) AS VALANO2,
                SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN CANTID ELSE 0 END) AS CANANO3,
                SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN VALOR ELSE 0 END) AS VALANO3,
                SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN CANTID ELSE 0 END) AS CANANO4,
                SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN VALOR ELSE 0 END) AS VALANO4,
                SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN CANTID ELSE 0 END) AS CANANO5,
                SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN VALOR ELSE 0 END) AS VALANO5
                FROM (SELECT HISA51 ANOPRO,MAE003,SUM(HISV17) VALOR,
                SUM(ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100)))) CANTID
                FROM LBPRDDAT/HISA49 AS T1
                INNER JOIN LBPRDDAT/MAEA02 AS T2 ON T1.HISN16 = T2.MAEC19
                AND  T1.HISN17 = T2.MAENU3
                WHERE HIS038=1 AND HISA51  BETWEEN " . ($ano - 4) . " AND $ano
                GROUP BY HISA51,MAE003 ORDER BY HISA51,MAE003) AS T 
                INNER JOIN LBPRDDAT/PAIARC AS T1
                ON T.MAE003 = T1.PAICOD
                GROUP BY PAICOD,PAIDES $orderSearch";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["PAICOD"] = rtrim(utf8_encode($row['PAICOD']));
            $row["PAIDES"] = rtrim(utf8_encode($row['PAIDES']));
            $row["VALANO1"] = rtrim(utf8_encode($row['VALANO1']));
            $row["VALANO2"] = rtrim(utf8_encode($row['VALANO2']));
            $row["VALANO3"] = rtrim(utf8_encode($row['VALANO3']));
            $row["VALANO4"] = rtrim(utf8_encode($row['VALANO4']));
            $row["VALANO5"] = rtrim(utf8_encode($row['VALANO5']));
            $row["CANANO1"] = $this->subcon2(floatval($row['CANANO1']));
            $row["CANANO2"] = $this->subcon2(floatval($row['CANANO2']));
            $row["CANANO3"] = $this->subcon2(floatval($row['CANANO3']));
            $row["CANANO4"] = $this->subcon2(floatval($row['CANANO4']));
            $row["CANANO5"] = $this->subcon2(floatval($row['CANANO5']));
            $row["DETALLE"] = [];
            $arrayDetalle = [];
            for ($j = 1; $j <= 12; $j++) {
                $arrayDetalle[$j] = [
                    "MESPRO" => $j,
                    "MES" => $meses[$j - 1],
                    "CANANO1" => 0,
                    "VALANO1" => 0,
                    "CANANO2" => 0,
                    "VALANO2" => 0,
                    "CANANO3" => 0,
                    "VALANO3" => 0,
                    "CANANO4" => 0,
                    "VALANO4" => 0,
                    "CANANO5" => 0,
                    "VALANO5" => 0,
                ];
            }
            $sqlDetalle = "SELECT HISM11 AS MESPRO,
            SUM(CASE WHEN HISA51 = $ano THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO1,
            SUM(CASE WHEN HISA51 = " . ($ano - 1) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO2,
            SUM(CASE WHEN HISA51 = " . ($ano - 2) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO3,
            SUM(CASE WHEN HISA51 = " . ($ano - 3) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO4,
            SUM(CASE WHEN HISA51 = " . ($ano - 4) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO5,
            SUM(CASE WHEN HISA51 = $ano THEN HISV17 ELSE 0 END) AS VALANO1,
            SUM(CASE WHEN HISA51 = " . ($ano - 1) . " THEN HISV17 ELSE 0 END) AS VALANO2,
            SUM(CASE WHEN HISA51 = " . ($ano - 2) . " THEN HISV17 ELSE 0 END) AS VALANO3,
            SUM(CASE WHEN HISA51 = " . ($ano - 3) . " THEN HISV17 ELSE 0 END) AS VALANO4,
            SUM(CASE WHEN HISA51 = " . ($ano - 4) . " THEN HISV17 ELSE 0 END) AS VALANO5
            FROM LBPRDDAT/HISA49 AS T INNER JOIN LBPRDDAT/MAEA02 AS T1
            ON T.HISN16 = T1.MAEC19 AND T.HISN17 = T1.MAENU3
            WHERE HIS038 = 1 AND T1.MAE003='" . $row["PAICOD"] . "'
            GROUP BY HISM11 ORDER BY HISM11";

            $resultDetalle = odbc_exec($this->db->getConnection(), $sqlDetalle);
            while ($rowDetalle = odbc_fetch_array($resultDetalle)) {
                $mesIndex = intval($rowDetalle["MESPRO"]);
                $arrayDetalle[$mesIndex]["CANANO1"] = $this->subcon2(floatval($rowDetalle['CANANO1']));
                $arrayDetalle[$mesIndex]["VALANO1"] = rtrim(utf8_encode($rowDetalle['VALANO1']));
                $arrayDetalle[$mesIndex]["CANANO2"] = $this->subcon2(floatval($rowDetalle['CANANO2']));
                $arrayDetalle[$mesIndex]["VALANO2"] = rtrim(utf8_encode($rowDetalle['VALANO2']));
                $arrayDetalle[$mesIndex]["CANANO3"] = $this->subcon2(floatval($rowDetalle['CANANO3']));
                $arrayDetalle[$mesIndex]["VALANO3"] = rtrim(utf8_encode($rowDetalle['VALANO3']));
                $arrayDetalle[$mesIndex]["CANANO4"] = $this->subcon2(floatval($rowDetalle['CANANO4']));
                $arrayDetalle[$mesIndex]["VALANO4"] = rtrim(utf8_encode($rowDetalle['VALANO4']));
                $arrayDetalle[$mesIndex]["CANANO5"] = $this->subcon2(floatval($rowDetalle['CANANO5']));
                $arrayDetalle[$mesIndex]["VALANO5"] = rtrim(utf8_encode($rowDetalle['VALANO5']));
            }
            $row["DETALLE"] = array_values($arrayDetalle);
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult,
                "ano" => $ano,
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
    public function list5($data): array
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
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $currentPage = floor($start / $length) + 1;
        $offset = ($currentPage - 1) * $length;
        $limit = $length;
        $order = [];
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        $orderSearch = "ORDER BY CIUCO1, CIUCOD";
        foreach ($order as $index => $ord) {
            $orderColumn = $ord['column'];
            $orderDir = $ord['dir'];
            switch ($orderColumn) {
                case 1:
                    $orderSearch = "ORDER BY CIUCO1, CIUCOD $orderDir";
                    break;
                case 2:
                    $orderSearch = "ORDER BY CANANO1 $orderDir";
                    break;
                case 3:
                    $orderSearch = "ORDER BY VALANO1 $orderDir";
                    break;
                case 4:
                    $orderSearch = "ORDER BY CANANO2 $orderDir";
                    break;
                case 5:
                    $orderSearch = "ORDER BY VALANO2 $orderDir";
                    break;
                case 6:
                    $orderSearch = "ORDER BY CANANO3 $orderDir";
                    break;
                case 7:
                    $orderSearch = "ORDER BY VALANO3 $orderDir";
                    break;
                case 8:
                    $orderSearch = "ORDER BY CANANO4 $orderDir";
                    break;
                case 9:
                    $orderSearch = "ORDER BY VALANO4 $orderDir";
                    break;
                case 10:
                    $orderSearch = "ORDER BY CANANO5 $orderDir";
                    break;
                case 11:
                    $orderSearch = "ORDER BY VALANO5 $orderDir";
                    break;

            }
        }

        $ano = date("Y");
        $meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
        $sql = "SELECT CIUCO1, CIUCOD, CIUDES,CANANO1,VALANO1,CANANO2,VALANO2, CANANO3,VALANO3,
                CANANO4,VALANO4, CANANO5,VALANO5, ROWNUMBER, TOTALROWS FROM  (
                SELECT CIUCO1, CIUCOD, CIUDES,ROW_NUMBER() OVER(ORDER BY CIUCO1,CIUCOD) AS ROWNUMBER,
                COUNT(*) OVER() AS TOTALROWS,
                SUM(CASE WHEN ANOPRO = $ano THEN CANTID ELSE 0 END) AS CANANO1,
                SUM(CASE WHEN ANOPRO = $ano THEN VALOR ELSE 0 END) AS VALANO1,
                SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN CANTID ELSE 0 END) AS CANANO2,
                SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN VALOR ELSE 0 END) AS VALANO2,
                SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN CANTID ELSE 0 END) AS CANANO3,
                SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN VALOR ELSE 0 END) AS VALANO3,
                SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN CANTID ELSE 0 END) AS CANANO4,
                SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN VALOR ELSE 0 END) AS VALANO4,
                SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN CANTID ELSE 0 END) AS CANANO5,
                SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN VALOR ELSE 0 END) AS VALANO5
                FROM (SELECT HISA51 ANOPRO,MAE003,MAE006,SUM(HISV17) VALOR,
                SUM(ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100)))) CANTID
                FROM LBPRDDAT/HISA49 AS T1
                INNER JOIN LBPRDDAT/MAEA02 AS T2 ON T1.HISN16 = T2.MAEC19
                AND  T1.HISN17 = T2.MAENU3
                WHERE HIS038=1 AND HISA51  BETWEEN " . ($ano - 4) . " AND $ano
                GROUP BY HISA51,MAE003,MAE006 ORDER BY HISA51,MAE003,MAE006) AS T 
                INNER JOIN LBPRDDAT/CIUARC AS T1
                ON T.MAE003 = T1.CIUCO1 AND T.MAE006 = T1.CIUCOD
                GROUP BY CIUCO1, CIUCOD,CIUDES) AS T
                WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit $orderSearch";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["CIUCO1"] = rtrim(utf8_encode($row['CIUCO1']));
            $row["CIUCOD"] = rtrim(utf8_encode($row['CIUCOD']));
            $row["CIUDES"] = rtrim(utf8_encode($row['CIUDES']));
            $row["VALANO1"] = rtrim(utf8_encode($row['VALANO1']));
            $row["VALANO2"] = rtrim(utf8_encode($row['VALANO2']));
            $row["VALANO3"] = rtrim(utf8_encode($row['VALANO3']));
            $row["VALANO4"] = rtrim(utf8_encode($row['VALANO4']));
            $row["VALANO5"] = rtrim(utf8_encode($row['VALANO5']));
            $row["CANANO1"] = $this->subcon2(floatval($row['CANANO1']));
            $row["CANANO2"] = $this->subcon2(floatval($row['CANANO2']));
            $row["CANANO3"] = $this->subcon2(floatval($row['CANANO3']));
            $row["CANANO4"] = $this->subcon2(floatval($row['CANANO4']));
            $row["CANANO5"] = $this->subcon2(floatval($row['CANANO5']));
            $row['ROWNUMBER'] = trim(utf8_encode($row['ROWNUMBER']));
            $recordTotal = trim(utf8_encode($row['TOTALROWS']));
            $row["DETALLE"] = [];
            $arrayDetalle = [];
            for ($j = 1; $j <= 12; $j++) {
                $arrayDetalle[$j] = [
                    "MESPRO" => $j,
                    "MES" => $meses[$j - 1],
                    "CANANO1" => 0,
                    "VALANO1" => 0,
                    "CANANO2" => 0,
                    "VALANO2" => 0,
                    "CANANO3" => 0,
                    "VALANO3" => 0,
                    "CANANO4" => 0,
                    "VALANO4" => 0,
                    "CANANO5" => 0,
                    "VALANO5" => 0,
                ];
            }
            $sqlDetalle = "SELECT HISM11 AS MESPRO,
            SUM(CASE WHEN HISA51 = $ano THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO1,
            SUM(CASE WHEN HISA51 = " . ($ano - 1) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO2,
            SUM(CASE WHEN HISA51 = " . ($ano - 2) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO3,
            SUM(CASE WHEN HISA51 = " . ($ano - 3) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO4,
            SUM(CASE WHEN HISA51 = " . ($ano - 4) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO5,
            SUM(CASE WHEN HISA51 = $ano THEN HISV17 ELSE 0 END) AS VALANO1,
            SUM(CASE WHEN HISA51 = " . ($ano - 1) . " THEN HISV17 ELSE 0 END) AS VALANO2,
            SUM(CASE WHEN HISA51 = " . ($ano - 2) . " THEN HISV17 ELSE 0 END) AS VALANO3,
            SUM(CASE WHEN HISA51 = " . ($ano - 3) . " THEN HISV17 ELSE 0 END) AS VALANO4,
            SUM(CASE WHEN HISA51 = " . ($ano - 4) . " THEN HISV17 ELSE 0 END) AS VALANO5
            FROM LBPRDDAT/HISA49 AS T INNER JOIN LBPRDDAT/MAEA02 AS T1
            ON T.HISN16 = T1.MAEC19 AND T.HISN17 = T1.MAENU3
            WHERE HIS038 = 1 AND T1.MAE003='" . $row["CIUCO1"] . "' AND T1.MAE006='" . $row["CIUCOD"] . "'
            GROUP BY HISM11 ORDER BY HISM11";

            $resultDetalle = odbc_exec($this->db->getConnection(), $sqlDetalle);
            while ($rowDetalle = odbc_fetch_array($resultDetalle)) {
                $mesIndex = intval($rowDetalle["MESPRO"]);
                $arrayDetalle[$mesIndex]["CANANO1"] = $this->subcon2(floatval($rowDetalle['CANANO1']));
                $arrayDetalle[$mesIndex]["VALANO1"] = rtrim(utf8_encode($rowDetalle['VALANO1']));
                $arrayDetalle[$mesIndex]["CANANO2"] = $this->subcon2(floatval($rowDetalle['CANANO2']));
                $arrayDetalle[$mesIndex]["VALANO2"] = rtrim(utf8_encode($rowDetalle['VALANO2']));
                $arrayDetalle[$mesIndex]["CANANO3"] = $this->subcon2(floatval($rowDetalle['CANANO3']));
                $arrayDetalle[$mesIndex]["VALANO3"] = rtrim(utf8_encode($rowDetalle['VALANO3']));
                $arrayDetalle[$mesIndex]["CANANO4"] = $this->subcon2(floatval($rowDetalle['CANANO4']));
                $arrayDetalle[$mesIndex]["VALANO4"] = rtrim(utf8_encode($rowDetalle['VALANO4']));
                $arrayDetalle[$mesIndex]["CANANO5"] = $this->subcon2(floatval($rowDetalle['CANANO5']));
                $arrayDetalle[$mesIndex]["VALANO5"] = rtrim(utf8_encode($rowDetalle['VALANO5']));
            }
            $row["DETALLE"] = array_values($arrayDetalle);
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "draw" => $draw,
                "recordsTotal" => $recordTotal,
                "recordsFiltered" => $recordTotal,
                "data" => $arrayResult,
                "ano" => $ano,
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
    public function getDetalles1($data): array
    {
        $ano = $data['anopro'];
        $codven = $data['codven'];
        $sql = "SELECT MESPRO,
        SUM(CASE WHEN ANOPRO = $ano THEN CANTID ELSE 0 END) AS CANANO1,
        SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN CANTID ELSE 0 END) AS CANANO2,
        SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN CANTID ELSE 0 END) AS CANANO3,
        SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN CANTID ELSE 0 END) AS CANANO4,
        SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN CANTID ELSE 0 END) AS CANANO5,
        SUM(CASE WHEN ANOPRO = $ano THEN VALOR ELSE 0 END) AS VALANO1,
        SUM(CASE WHEN ANOPRO = " . ($ano - 1) . " THEN VALOR ELSE 0 END) AS VALANO2,
        SUM(CASE WHEN ANOPRO = " . ($ano - 2) . " THEN VALOR ELSE 0 END) AS VALANO3,
        SUM(CASE WHEN ANOPRO = " . ($ano - 3) . " THEN VALOR ELSE 0 END) AS VALANO4,
        SUM(CASE WHEN ANOPRO = " . ($ano - 4) . " THEN VALOR ELSE 0 END) AS VALANO5
        FROM LBPRDDAT/LO161501 
        WHERE CODCIA = 1 AND CODVEN=" . $codven . "
        GROUP BY MESPRO ORDER BY MESPRO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["MESPRO"] = rtrim(utf8_encode($row['MESPRO']));
            $row["VALANO1"] = rtrim(utf8_encode($row['VALANO1']));
            $row["VALANO2"] = rtrim(utf8_encode($row['VALANO2']));
            $row["VALANO3"] = rtrim(utf8_encode($row['VALANO3']));
            $row["VALANO4"] = rtrim(utf8_encode($row['VALANO4']));
            $row["VALANO5"] = rtrim(utf8_encode($row['VALANO5']));
            $row["CANANO1"] = $this->subcon2(floatval($row['CANANO1']));
            $row["CANANO2"] = $this->subcon2(floatval($row['CANANO2']));
            $row["CANANO3"] = $this->subcon2(floatval($row['CANANO3']));
            $row["CANANO4"] = $this->subcon2(floatval($row['CANANO4']));
            $row["CANANO5"] = $this->subcon2(floatval($row['CANANO5']));
            $arrayResult[$i] = $row;
            $i++;
        }

        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult,
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    public function getDetalles2($data): array
    {
        $ano = $data['anopro'];
        $codciu = $data['codciu'];
        $codcli = $data['codcli'];
        $sql = "SELECT HISM11 AS MESPRO,
            SUM(CASE WHEN HISA51 = $ano THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO1,
            SUM(CASE WHEN HISA51 = " . ($ano - 1) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO2,
            SUM(CASE WHEN HISA51 = " . ($ano - 2) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO3,
            SUM(CASE WHEN HISA51 = " . ($ano - 3) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO4,
            SUM(CASE WHEN HISA51 = " . ($ano - 4) . " THEN ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100))) ELSE 0 END) AS CANANO5,
            SUM(CASE WHEN HISA51 = $ano THEN HISV17 ELSE 0 END) AS VALANO1,
            SUM(CASE WHEN HISA51 = " . ($ano - 1) . " THEN HISV17 ELSE 0 END) AS VALANO2,
            SUM(CASE WHEN HISA51 = " . ($ano - 2) . " THEN HISV17 ELSE 0 END) AS VALANO3,
            SUM(CASE WHEN HISA51 = " . ($ano - 3) . " THEN HISV17 ELSE 0 END) AS VALANO4,
            SUM(CASE WHEN HISA51 = " . ($ano - 4) . " THEN HISV17 ELSE 0 END) AS VALANO5
            FROM LBPRDDAT/HISA49 
            WHERE HIS038 = 1 AND HISN16=" . $codciu . " AND HISN17=" . $codcli . "
            GROUP BY HISM11 ORDER BY HISM11";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["MESPRO"] = rtrim(utf8_encode($row['MESPRO']));
            $row["VALANO1"] = rtrim(utf8_encode($row['VALANO1']));
            $row["VALANO2"] = rtrim(utf8_encode($row['VALANO2']));
            $row["VALANO3"] = rtrim(utf8_encode($row['VALANO3']));
            $row["VALANO4"] = rtrim(utf8_encode($row['VALANO4']));
            $row["VALANO5"] = rtrim(utf8_encode($row['VALANO5']));
            $row["CANANO1"] = $this->subcon2(floatval($row['CANANO1']));
            $row["CANANO2"] = $this->subcon2(floatval($row['CANANO2']));
            $row["CANANO3"] = $this->subcon2(floatval($row['CANANO3']));
            $row["CANANO4"] = $this->subcon2(floatval($row['CANANO4']));
            $row["CANANO5"] = $this->subcon2(floatval($row['CANANO5']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult,
                "ano" => $ano,
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }

    }
    public function getChartData(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $ano = date("Y");
        $sql = "SELECT HISA51 ANOPRO,HISM11 MESPRO,SUM(HISCA8) 
                CANTID, SUM(HISV17) VALOR                      
                FROM LBPRDDAT/HISA49                           
                WHERE HISA51 BETWEEN " . ($ano - 4) . " AND $ano AND HIS038=1
                GROUP BY HISA51,HISM11
                ORDER BY HISA51,HISM11";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["ANOPRO"] = rtrim(utf8_encode($row['ANOPRO']));
            $row["MESPRO"] = rtrim(utf8_encode($row['MESPRO']));
            $row["VALOR"] = rtrim(utf8_encode($row['VALOR']));
            $row["CANTID"] = rtrim(utf8_encode($row['CANTID']));
            $row["CANTID"] = $this->subcon2(floatval($row['CANTID']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult,
                "ano" => $ano,
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }

    }
    public function getTotales1(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $ano = date("Y");
        $sql = "SELECT T1.ANOPRO,T1.VALOR,T2.CANTID
                FROM (SELECT ANOPRO,SUM(SUBTOT) AS VALOR   
                FROM LBPRDDAT/LO0850 WHERE CODCIA = 1
                AND ANOPRO BETWEEN " . ($ano - 4) . " AND $ano
                GROUP BY ANOPRO ORDER BY ANOPRO) AS T1 
                INNER JOIN (SELECT ANOPRO,SUM(CANUNI) AS CANTID
                FROM LBPRDDAT/LO0913 WHERE CODCIA=1
                AND ANOPRO BETWEEN " . ($ano - 4) . " AND $ano
                GROUP BY ANOPRO ORDER BY ANOPRO) AS T2
                ON T1.ANOPRO = T2.ANOPRO ORDER BY T1.ANOPRO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["ANOPRO"] = rtrim(utf8_encode($row['ANOPRO']));
            $row["VALOR"] = rtrim(utf8_encode($row['VALOR']));
            $row["CANTID"] = rtrim(utf8_encode($row['CANTID']));
            $row["CANTID"] = $this->subcon2(floatval($row['CANTID']));
            $arrayResult[$i] = $row;
            $i++;
        }
        usort($arrayResult, function ($a, $b) {
            return $b['ANOPRO'] <=> $a['ANOPRO'];
        });

        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult,
                "ano" => $ano,
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }

    }
    public function getTotales2(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $ano = date("Y");
        $sql = "SELECT ANOPRO, SUM(ROUND(((ROUND(CANTID)*12) +ROUND((CANTID - ROUND(CANTID)) * 100)))) CANTID, SUM(VALOR) VALOR
            FROM LBPRDDAT/LO161501                               
            WHERE CODCIA=1 AND ANOPRO BETWEEN " . ($ano - 4) . " AND $ano GROUP BY ANOPRO ORDER BY ANOPRO";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["ANOPRO"] = rtrim(utf8_encode($row['ANOPRO']));
            $row["VALOR"] = rtrim(utf8_encode($row['VALOR']));
            $row["CANTID"] = rtrim(utf8_encode($row['CANTID']));
            $row["CANTID"] = $this->subcon2(floatval($row['CANTID']));
            $arrayResult[$i] = $row;
            $i++;
        }
        usort($arrayResult, function ($a, $b) {
            return $b['ANOPRO'] <=> $a['ANOPRO'];
        });

        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult,
                "ano" => $ano,
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }

    }
    public function getTotales3(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $ano = date("Y");
        $sql = "SELECT HISA51 ANOPRO,SUM(ROUND(((ROUND(HISCA8)*12) +ROUND((HISCA8 - ROUND(HISCA8)) * 100)))) 
                CANTID, SUM(HISV17) VALOR                      
                FROM LBPRDDAT/HISA49                           
                WHERE HISA51 BETWEEN " . ($ano - 4) . " AND $ano AND HIS038=1
                GROUP BY HISA51 ORDER BY HISA51";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["ANOPRO"] = rtrim(utf8_encode($row['ANOPRO']));
            $row["VALOR"] = rtrim(utf8_encode($row['VALOR']));
            $row["CANTID"] = rtrim(utf8_encode($row['CANTID']));
            $row["CANTID"] = $this->subcon2(floatval($row['CANTID']));
            $arrayResult[$i] = $row;
            $i++;
        }
        usort($arrayResult, function ($a, $b) {
            return $b['ANOPRO'] <=> $a['ANOPRO'];
        });
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult,
                "ano" => $ano,
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }

    }

    public function exportExcel1($data)
    {
        $check = $data['check'];
        $ano = date("Y");
        $sendData = [
            "draw" => 2,
            "start" => 200,
            "length" => 10000
        ];
        $response = $this->list3($sendData);
        $dataRows = $response['data'];

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Título
        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'REPORTE DE VENTAS POR CLIENTE, LOVABLE DE HONDURAS');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setARGB('FFD9D9D9');
        // Encabezados
        $sheet->setCellValue('A2', 'Cliente');
        $sheet->setCellValue('B2', 'Docenas');
        $sheet->setCellValue('C2', 'Valores');
        $sheet->setCellValue('D2', 'Docenas');
        $sheet->setCellValue('E2', 'Valores');
        $sheet->setCellValue('F2', 'Docenas');
        $sheet->setCellValue('G2', 'Valores');
        $sheet->setCellValue('H2', 'Docenas');
        $sheet->setCellValue('I2', 'Valores');
        $sheet->setCellValue('J2', 'Docenas');
        $sheet->setCellValue('K2', 'Valores');

        $sheet->setCellValue('B3', $ano);
        $sheet->setCellValue('D3', $ano - 1);
        $sheet->setCellValue('F3', $ano - 2);
        $sheet->setCellValue('H3', $ano - 3);
        $sheet->setCellValue('J3', $ano - 4);

        $sheet->mergeCells('B3:C3');
        $sheet->mergeCells('D3:E3');
        $sheet->mergeCells('F3:G3');
        $sheet->mergeCells('H3:I3');
        $sheet->mergeCells('J3:K3');

        $sheet->getStyle('A2:K3')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2:K3')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2:K3')->getFill()->setFillType('solid')->getStartColor()->setARGB('FFD9D9D9');

        $rowIndex = 4;
        foreach ($dataRows as $row) {
            $sheet->setCellValue("A{$rowIndex}", $row['MAENO4']);
            $sheet->setCellValue("B{$rowIndex}", $row['CANANO1'] == 0 ? " " : $row['CANANO1']);
            $sheet->setCellValue("C{$rowIndex}", $row['VALANO1'] == 0 ? " " : $row['VALANO1']);
            $sheet->setCellValue("D{$rowIndex}", $row['CANANO2'] == 0 ? " " : $row['CANANO2']);
            $sheet->setCellValue("E{$rowIndex}", $row['VALANO2'] == 0 ? " " : $row['VALANO2']);
            $sheet->setCellValue("F{$rowIndex}", $row['CANANO3'] == 0 ? " " : $row['CANANO3']);
            $sheet->setCellValue("G{$rowIndex}", $row['VALANO3'] == 0 ? " " : $row['VALANO3']);
            $sheet->setCellValue("H{$rowIndex}", $row['CANANO4'] == 0 ? " " : $row['CANANO4']);
            $sheet->setCellValue("I{$rowIndex}", $row['VALANO4'] == 0 ? " " : $row['VALANO4']);
            $sheet->setCellValue("J{$rowIndex}", $row['CANANO5'] == 0 ? " " : $row['CANANO5']);
            $sheet->setCellValue("K{$rowIndex}", $row['VALANO5'] == 0 ? " " : $row['VALANO5']);

            if ($check == 1) {
                $sheet->getStyle("A{$rowIndex}:K{$rowIndex}")
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFD9D9D9');
            }

            $rowIndex++;
            if ($check == 1 && isset($row['DETALLE'])) {
                foreach ($row['DETALLE'] as $detalle) {
                    $sheet->setCellValue("A{$rowIndex}", $detalle['MES']);
                    $sheet->setCellValue("B{$rowIndex}", $detalle['CANANO1'] == 0 ? " " : $detalle['CANANO1']);
                    $sheet->setCellValue("C{$rowIndex}", $detalle['VALANO1'] == 0 ? " " : $detalle['VALANO1']);
                    $sheet->setCellValue("D{$rowIndex}", $detalle['CANANO2'] == 0 ? " " : $detalle['CANANO2']);
                    $sheet->setCellValue("E{$rowIndex}", $detalle['VALANO2'] == 0 ? " " : $detalle['VALANO2']);
                    $sheet->setCellValue("F{$rowIndex}", $detalle['CANANO3'] == 0 ? " " : $detalle['CANANO3']);
                    $sheet->setCellValue("G{$rowIndex}", $detalle['VALANO3'] == 0 ? " " : $detalle['VALANO3']);
                    $sheet->setCellValue("H{$rowIndex}", $detalle['CANANO4'] == 0 ? " " : $detalle['CANANO4']);
                    $sheet->setCellValue("I{$rowIndex}", $detalle['VALANO4'] == 0 ? " " : $detalle['VALANO4']);
                    $sheet->setCellValue("J{$rowIndex}", $detalle['CANANO5'] == 0 ? " " : $detalle['CANANO5']);
                    $sheet->setCellValue("K{$rowIndex}", $detalle['VALANO5'] == 0 ? " " : $detalle['VALANO5']);
                    $rowIndex++;
                }
            }
            $sheet->getStyle("A{$rowIndex}:K{$rowIndex}")->getFont()->setSize(12);
        }
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Reporte-facturacion.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    public function exportExcel2($data)
    {
        $check = $data['check'];
        $ano = date("Y");
        $sendData = [
            "draw" => 2,
            "start" => 200,
            "length" => 10000
        ];
        $response = $this->list5($sendData);
        $dataRows = $response['data'];

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Título
        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'REPORTE DE VENTAS POR CIUDAD, LOVABLE DE HONDURAS');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setARGB('FFD9D9D9');
        // Encabezados
        $sheet->setCellValue('A2', 'Ciudad');
        $sheet->setCellValue('B2', 'Docenas');
        $sheet->setCellValue('C2', 'Valores');
        $sheet->setCellValue('D2', 'Docenas');
        $sheet->setCellValue('E2', 'Valores');
        $sheet->setCellValue('F2', 'Docenas');
        $sheet->setCellValue('G2', 'Valores');
        $sheet->setCellValue('H2', 'Docenas');
        $sheet->setCellValue('I2', 'Valores');
        $sheet->setCellValue('J2', 'Docenas');
        $sheet->setCellValue('K2', 'Valores');

        $sheet->setCellValue('B3', $ano);
        $sheet->setCellValue('D3', $ano - 1);
        $sheet->setCellValue('F3', $ano - 2);
        $sheet->setCellValue('H3', $ano - 3);
        $sheet->setCellValue('J3', $ano - 4);

        $sheet->mergeCells('B3:C3');
        $sheet->mergeCells('D3:E3');
        $sheet->mergeCells('F3:G3');
        $sheet->mergeCells('H3:I3');
        $sheet->mergeCells('J3:K3');

        $sheet->getStyle('A2:K3')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2:K3')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2:K3')->getFill()->setFillType('solid')->getStartColor()->setARGB('FFD9D9D9');

        $rowIndex = 4;
        foreach ($dataRows as $row) {
            $sheet->setCellValue("A{$rowIndex}", $row['CIUDES']);
            $sheet->setCellValue("B{$rowIndex}", $row['CANANO1'] == 0 ? " " : $row['CANANO1']);
            $sheet->setCellValue("C{$rowIndex}", $row['VALANO1'] == 0 ? " " : $row['VALANO1']);
            $sheet->setCellValue("D{$rowIndex}", $row['CANANO2'] == 0 ? " " : $row['CANANO2']);
            $sheet->setCellValue("E{$rowIndex}", $row['VALANO2'] == 0 ? " " : $row['VALANO2']);
            $sheet->setCellValue("F{$rowIndex}", $row['CANANO3'] == 0 ? " " : $row['CANANO3']);
            $sheet->setCellValue("G{$rowIndex}", $row['VALANO3'] == 0 ? " " : $row['VALANO3']);
            $sheet->setCellValue("H{$rowIndex}", $row['CANANO4'] == 0 ? " " : $row['CANANO4']);
            $sheet->setCellValue("I{$rowIndex}", $row['VALANO4'] == 0 ? " " : $row['VALANO4']);
            $sheet->setCellValue("J{$rowIndex}", $row['CANANO5'] == 0 ? " " : $row['CANANO5']);
            $sheet->setCellValue("K{$rowIndex}", $row['VALANO5'] == 0 ? " " : $row['VALANO5']);

            if ($check == 1) {
                $sheet->getStyle("A{$rowIndex}:K{$rowIndex}")
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFD9D9D9');
            }

            $rowIndex++;
            if ($check == 1 && isset($row['DETALLE'])) {
                foreach ($row['DETALLE'] as $detalle) {
                    $sheet->setCellValue("A{$rowIndex}", $detalle['MES']);
                    $sheet->setCellValue("B{$rowIndex}", $detalle['CANANO1'] == 0 ? " " : $detalle['CANANO1']);
                    $sheet->setCellValue("C{$rowIndex}", $detalle['VALANO1'] == 0 ? " " : $detalle['VALANO1']);
                    $sheet->setCellValue("D{$rowIndex}", $detalle['CANANO2'] == 0 ? " " : $detalle['CANANO2']);
                    $sheet->setCellValue("E{$rowIndex}", $detalle['VALANO2'] == 0 ? " " : $detalle['VALANO2']);
                    $sheet->setCellValue("F{$rowIndex}", $detalle['CANANO3'] == 0 ? " " : $detalle['CANANO3']);
                    $sheet->setCellValue("G{$rowIndex}", $detalle['VALANO3'] == 0 ? " " : $detalle['VALANO3']);
                    $sheet->setCellValue("H{$rowIndex}", $detalle['CANANO4'] == 0 ? " " : $detalle['CANANO4']);
                    $sheet->setCellValue("I{$rowIndex}", $detalle['VALANO4'] == 0 ? " " : $detalle['VALANO4']);
                    $sheet->setCellValue("J{$rowIndex}", $detalle['CANANO5'] == 0 ? " " : $detalle['CANANO5']);
                    $sheet->setCellValue("K{$rowIndex}", $detalle['VALANO5'] == 0 ? " " : $detalle['VALANO5']);
                    $rowIndex++;
                }
            }
            $sheet->getStyle("A{$rowIndex}:K{$rowIndex}")->getFont()->setSize(12);
        }
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Reporte-facturacion.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }


    public function subcon2(float $campo): string
    {
        $unidades = trim(utf8_encode($campo));
        $docenas = floor($unidades / 12);
        $diferencia = ($docenas * 12 - $unidades) * -1 / 100;
        $total = $docenas + $diferencia;
        return ($total == 0) ? 0 : $total;
    }
}