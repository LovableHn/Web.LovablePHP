<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
require 'vendor/autoload.php';
class ZLO0047PController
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
            case "ListNac":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->listNac($data));
                break;
            case "FindDoc":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->findDocument($data));
                break;
            case "ListPaises":
                echo json_encode($this->listPaises());
                break;
            case "ListIncoterm":
                echo json_encode($this->listIncoterm());
                break;
            case "SendEmail":
                echo json_encode($this->sendEmail());
                break;
            case "ExportExcel":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->exportExcel($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function list($data): array
    {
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
        if (isset($data['search']['value'])) {
            $search = strtoupper($data['search']['value']);
        }
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $currentPage = floor($start / $length) + 1;
        $offset = ($currentPage - 1) * $length;
        $limit = $length;
        $columns = $data['columns'];
        $whereSearch = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty(trim($searchValue))) {
                if (!empty($whereSearch)) {
                    $whereSearch .= " AND ";
                } else {
                    $whereSearch = "WHERE ";
                }
                switch ($index) {
                    case 1:
                        $whereSearch .= "ORDCOM LIKE '%" . $searchValue . "%'";
                        break;
                    case 3:
                        $whereSearch .= "ARCNOM LIKE '%" . $searchValue . "%'";
                        break;
                    case 4:
                        $whereSearch .= "PAIDES LIKE '%" . $searchValue . "%'";
                        break;
                    case 5:
                        $whereSearch .= "FECORD LIKE '%" . str_replace('-', '', $searchValue) . "%'";
                        break;
                }
            }
        }
        $whereRows = "WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit";

        //Filtros
        $apl = $data['apl'];
        $year = $data['year'];
        $prov = $data['prov'];
        $leadti = $data['leadti'];
        $dicre = $data['dicre'];
        $estado = $data['estado'];
        $pais = $data['pais'];
        $incoterm = $data['incoterm'];
        $factura = $data['factura'];
        $ck1 = $data['ck1'];
        $ck2 = $data['ck2'];
        $ck3 = $data['ck3'];
        $ck4 = $data['ck4'];
        $ck5 = $data['ck5'];
        $ck6 = $data['ck6'];
        $ck7 = $data['ck7'];
        $ck8 = $data['ck8'];
        $ck9 = $data['ck9'];
        $ck10 = $data['ck10'];
        $ck11 = $data['ck11'];
        $ck12 = $data['ck12'];
        $nacio = $data['nacio'];
        $where = "";
        if ($apl != "T") {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T1.CODAPL LIKE '$apl%'";
        }
        if ($year != "0") {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T1.FECORD LIKE '$year%'";
        }
        if ($prov != "") {
            $proveedor = explode("-", $prov);
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T1.CIUDAD = '$proveedor[0]' AND T1.PROVEE = '$proveedor[1]'";
        }
        if ($leadti == "1" || $ck12 == "1") {
            $whereRows = "";
        }
        if ($estado != "T") {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            if ($estado == 'E') {
                $where .= "T6.ESTADO='A'";
            } else if ($estado == 'A') {
                $where .= "T6.ESTADO <> 'A'";
            }
        }
        if ($pais != "0") {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T2.ARCPAI = '$pais'";
        }
        if ($incoterm != "T") {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T2A.CODIGO  = '$incoterm'";
        }
        if ($factura != "") {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T7.FACTUR = '$factura'";
        }

        if ($ck1 == 1) {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T8.FECGRA IS NULL";
        }
        if ($ck2 == 1) {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T7.ORDEN IS NULL AND T7.APLICA IS NULL";
        }
        $whereNoDig = "";
        if ($ck3 == 1) {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $whereNoDig = " LEFT JOIN (SELECT T1.APLICA,T1.NUMORD FROM LBPRDDAT/LO239902 AS T1
            INNER JOIN LBPRDDAT/LO229601 AS T2                     
            ON T1.CORREL=T2.REFERE WHERE T2.ESTADO='S') AS T11
            ON T1.CODAPL=T11.APLICA AND T1.ORDCOM=T11.NUMORD";
            $where .= "T11.NUMORD IS NULL";
        }
        if ($ck4 == 1) {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T7.FECAPR IS NULL OR T7.FECAPR = 0";
        }
        if ($ck5 == 1) {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T9.FECAPR IS NULL OR T9.FECAPR = 0";
        }
        $whereNoCood = "";
        if ($ck6 == 1) {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $whereNoCood = "LEFT JOIN LBPRDDAT/LO2393 AS T12 ON T1.CODAPL=T12.APLICA AND T1.ORDCOM=T12.ORDEN";
            $where .= "T12.ORDEN IS NULL";
        }
        if ($ck7 == 1) {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T1.CIUDAD=0 AND T1.PROVEE=0";
        }

        if ($ck8 == 1) {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T5.TOT>T5.PAG";
        }
        $hoy = date("Ymd");
        if ($ck9 == 1) {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T5.FECPAGPED>0  AND T5.FECPAGPED < $hoy";
        }
        if ($ck10 == 1) {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T8.FECGRA IS NOT NULL";
        }
        if ($ck11 == 1) {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $where .= "T7.ORDEN IS NOT NULL AND T7.APLICA IS NOT NULL";
        }
        $whereNoNac = "";
        if ($nacio != "T") {
            if (!empty($where)) {
                $where .= " AND ";
            } else {
                $where = "WHERE ";
            }
            $whereNoCood = "INNER JOIN LBPRDDAT/LO2393 AS T13 ON T1.CODAPL=T13.APLICA AND T1.ORDCOM=T13.ORDEN";
            if ($nacio == "1") {
                $where .= "T13.FECORI<>0 AND T13.FECOR1=0";
            } else {
                $where .= "T13.FECOR1<>0 AND T13.FECORI<>0";
            }
        }
        $sql = "WITH QUERY_BASE AS (
                SELECT 
                    T1.ORDCOM,
                    (T2.ARCCIU || ' ' || T2.ARCCO1 || ' ' || T2.ARCNOM) AS ARCNOM,
                    COALESCE(T2A.CODIGO, '') AS CODIMP,
                    COALESCE(T2B.DESCRI, '') AS DESIMP,
                    T2.ARCSU1 AS DIACRE,
                    T3.PAIDES,
                    T1.FECORD,
                    COALESCE(T4.LEADTI, 0) AS LEADTI,
                    T2.ARCC15,
                    T1.VALORD,
                    T5.VALDIS,
                    T5.TOT,
                    T5.PAG,
                    T5.FECPRO,
                    T5.FECULT,
                    T6.ESTADO,
                    MAX(T8.FECGRA) AS FECDIG,
                    MAX(T7.FECAPR) AS FECAPRFAC,
                    MAX(T9.FECAPR) AS FECAPRFIN,
                    T10.PEDTOT,
                    T10.PEDREC,
                    COALESCE(MAX(T10.FECUFA), 0) AS FECUFA,
                    COUNT(*) OVER() AS TOTALROWS
                FROM LBPRDDAT/LO1094 AS T1
                LEFT JOIN LBPRDDAT/ARCAR5 AS T2 
                    ON T1.CIUDAD = T2.ARCCIU 
                    AND T1.PROVEE = T2.ARCCO1
                LEFT JOIN LBPRDDAT/LO2113 AS T2A
                    ON T1.CIUDAD = T2A.PROVE1 
                    AND T1.PROVEE = T2A.PROVE2
                LEFT JOIN LBPRDDAT/LO2112 AS T2B
                    ON T2A.CODIGO = T2B.CODIGO
                LEFT JOIN LBPRDDAT/PAIARC AS T3
                    ON T2.ARCPAI = T3.PAICOD
                LEFT JOIN LBPRDDAT/LO0975 AS T4 
                    ON T1.CIUDAD = T4.CODTIP 
                    AND T1.PROVEE = T4.CODCLI
                 LEFT JOIN (
                    SELECT T.ORDEN, FECPRO,FECPAGPED, COALESCE(MAX(T3.FECPAG), 0) 
                    AS FECULT, PAG, TOT, VALDIS FROM (SELECT CODCIA, CODAPL, ORDEN, MAX(CASE WHEN ESTADO = 'P' 
                    THEN CORREL ELSE NULL END) CORREL, FECPRO,FECPAGPED, CODPR1, CODPR2, SUM(CASE WHEN ESTADO = 'P' THEN 
                    1 ELSE 0 END) AS PAG, COUNT(*) AS TOT, SUM(CASE WHEN ESTADO = 'P' THEN VALDIS ELSE 0 END) 
                    AS VALDIS FROM (SELECT T1.CODCIA, T1.CODAPL, T1.ORDEN,COALESCE(T3.FECPAGPED,0) AS FECPAGPED,
                    COALESCE(MAX(T2.FECPAG), 0) AS FECPRO,
                    T1.CORREL, T1.CODPR1, T1.CODPR2, T1.ESTADO, T1.VALDIS FROM LBPRDDAT/LO1974 AS T1 
                    LEFT JOIN LBPRDDAT/LO1974 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.CODAPL = T2.CODAPL AND 
                    T1.ORDEN = T2.ORDEN AND T2.ESTADO = 'P'
                    LEFT JOIN (SELECT CODCIA,ORDEN,FECPAGPED FROM (SELECT T1.CODCIA,T1.CODAPL,T1.ORDEN,T3.FECPAG FECPAGPED,
                    ROW_NUMBER() OVER(PARTITION BY T1.ORDEN ORDER BY ABS(T3.FECPAG - $hoy) ASC) AS RN
                    FROM LBPRDDAT/LO1974 AS T1
                    LEFT JOIN LBPRDDAT/LO1974 AS T3
                    ON T1.CODCIA = T3.CODCIA AND T1.CODAPL = T3.CODAPL
                    AND T1.ORDEN = T3.ORDEN AND T3.ESTADO = ' '
                    WHERE T1.ESTADO=' ' GROUP BY T1.CODCIA,T1.CODAPL,T1.ORDEN,T3.FECPAG) AS T
                    WHERE RN = 1) AS T3 ON T1.CODCIA = T3.CODCIA AND T1.ORDEN = T3.ORDEN
                    GROUP BY T1.CODCIA, T1.CODAPL, T1.ORDEN,T3.FECPAGPED, T1.CORREL,T1.CODPR1, T1.CODPR2, T1.ESTADO, T1.VALDIS) AS T 
                    GROUP BY CODCIA, CODAPL, ORDEN, FECPRO,FECPAGPED, 
                    CODPR1, CODPR2) T LEFT JOIN LBPRDDAT/LO2408 AS T3 ON T.CODCIA = T3.CODCIA AND T.CODAPL = 
                    T3.CODAPL AND T.CODPR1 = T3.CODPR1 AND T.CODPR2 = T3.CODPR2 AND T.ORDEN = T3.ORDEN AND 
                    T.CORREL = T3.CORREL GROUP BY T.ORDEN, FECPRO,FECPAGPED, PAG, TOT, VALDIS
                    ) AS T5 ON T1.ORDCOM = T5.ORDEN
                LEFT JOIN (
                    SELECT O.ORDCOM, O.CODAPL, 
                        CASE WHEN O.CODAPL = 'INC' 
                        AND (SELECT COUNT(*) FROM LBPRDDAT/ORDAR110 B 
                                WHERE B.ORDNU1 = O.ORDCOM AND B.ORDFLA = 'E') > 0
                        THEN 'A' 
                        WHEN O.CODAPL = 'MRP' 
                        AND (SELECT COUNT(*) FROM LBPRDDAT/ARCA05 A 
                                WHERE A.ARCNU3 = O.ORDCOM) = 0
                        THEN 'A' 
                        ELSE '' END AS ESTADO
                    FROM LBPRDDAT/LO1094 O
                    GROUP BY ORDCOM, CODAPL
                ) AS T6 ON T1.ORDCOM = T6.ORDCOM 
                        AND T1.CODAPL = T6.CODAPL
                LEFT JOIN LBPRDDAT/LO2391 AS T7
                    ON T1.ORDCOM = T7.ORDEN 
                    AND T1.CODAPL = T7.APLICA
                LEFT JOIN (SELECT ORDEN,FECGRA FROM(
                SELECT CAM4 AS ORDEN,FECGRA
                FROM LBPRDDAT/LO2281
                WHERE TIPDOC = 'OCM') AS T
                WHERE ORDEN<>'' ) AS T8
                    ON TRIM(T8.ORDEN) = TRIM(T1.ORDCOM)
                LEFT JOIN LBPRDDAT/LO2402 AS T9
                    ON T1.ORDCOM = T9.ORDEN 
                    AND T1.CODAPL = T9.APLICA
                LEFT JOIN (
                    SELECT O.ORDCOM, O.CODAPL, 
                        CASE WHEN O.CODAPL = 'INC' THEN 0 ELSE T.PEDTOT END AS PEDTOT,
                        CASE WHEN O.CODAPL = 'INC' THEN 0 ELSE T.PEDREC END AS PEDREC,
                        MAX(F.FECUFA) AS FECUFA
                    FROM LBPRDDAT/LO1094 O
                    LEFT JOIN (
                        SELECT ARCNU3, 
                            SUM(ARCCAN) AS PEDTOT, 
                            SUM(ARCCA2) AS PEDREC
                        FROM LBPRDDAT/ARCA05 
                        GROUP BY ARCNU3
                    ) AS T ON O.ORDCOM = T.ARCNU3
                    LEFT JOIN (
                        SELECT NUMPED, MAX(FECUFA) AS FECUFA 
                        FROM LBPRDDAT/LO050502 
                        WHERE CODENT = 'E'
                        GROUP BY NUMPED
                    ) AS F ON O.ORDCOM = F.NUMPED
                    GROUP BY O.ORDCOM, O.CODAPL, T.ARCNU3, T.PEDTOT, T.PEDREC
                ) AS T10 ON T1.ORDCOM = T10.ORDCOM 
                        AND T1.CODAPL = T10.CODAPL
                $whereNoDig
                $whereNoCood
                $where
                GROUP BY T1.ORDCOM, T2.ARCCIU, T2.ARCCO1, T2.ARCNOM, 
                        T2A.CODIGO, T2B.DESCRI, T2.ARCSU1, T3.PAIDES, 
                        T1.FECORD, T4.LEADTI, T2.ARCC15, T1.VALORD, 
                        T5.VALDIS, T5.TOT, T5.PAG, T5.FECPRO, T5.FECULT, 
                        T6.ESTADO, T10.PEDTOT, T10.PEDREC
            )
            SELECT ORDCOM,ARCNOM,EXPIMP,DIACRE,PAIDES,FECORD,LEADTI,ARCC15,VALORD,VALDIS,
            TOT,PAG,FECPRO,FECULT,ESTADO,FECDIG,FECAPRFAC,FECAPRFIN,PEDTOT,PEDREC,FECUFA,
            ROWNUMBER,TOTALROWS FROM(
            SELECT ORDCOM, ARCNOM,CODIMP || ' ' || DESIMP AS EXPIMP, 
            DIACRE,PAIDES,FECORD,LEADTI, ARCC15,VALORD,VALDIS,TOT, 
            PAG,FECPRO,FECULT,ESTADO,FECDIG,FECAPRFAC, FECAPRFIN, PEDTOT, 
            PEDREC,FECUFA, ROW_NUMBER() OVER(ORDER BY FECORD ASC, ORDCOM ASC) AS ROWNUMBER,TOTALROWS
            FROM QUERY_BASE
            $whereSearch) AS T $whereRows";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $recordTotal = 0;
        $validacion = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ORDCOM'] = rtrim(utf8_encode($row['ORDCOM']));
            $row['ARCNOM'] = rtrim(utf8_encode($row['ARCNOM']));
            $row['EXPIMP'] = rtrim(utf8_encode($row['EXPIMP'])) == 0 ? '' : rtrim(utf8_encode($row['EXPIMP']));
            $row['DIACRE'] = rtrim(utf8_encode($row['DIACRE']));
            $row['PAIDES'] = rtrim(utf8_encode($row['PAIDES']));
            $row['FECORD'] = rtrim(utf8_encode($row['FECORD']));
            $row['LEADTI'] = rtrim(utf8_encode($row['LEADTI']));
            $row['ARCC15'] = rtrim(utf8_encode($row['ARCC15']));
            $row['VALORD'] = rtrim(utf8_encode($row['VALORD']));
            $row['TOT'] = rtrim(utf8_encode($row['TOT']));
            $row['PAG'] = rtrim(utf8_encode($row['PAG']));
            $row['FECPRO'] = rtrim(utf8_encode($row['FECPRO']));
            $row['FECULT'] = rtrim(utf8_encode($row['FECULT']));
            $row['ESTADO'] = rtrim(utf8_encode($row['ESTADO']));
            $row['FECDIG'] = rtrim(utf8_encode($row['FECDIG']));
            $row['FECAPRFAC'] = rtrim(utf8_encode($row['FECAPRFAC']));
            $row['FECAPRFIN'] = rtrim(utf8_encode($row['FECAPRFIN']));
            $row['PEDTOT'] = rtrim(utf8_encode($row['PEDTOT']));
            $row['PEDREC'] = rtrim(utf8_encode($row['PEDREC']));
            $row['TOTALROWS'] = rtrim(utf8_encode($row['TOTALROWS']));
            $row['ROWNUMBER'] = rtrim(utf8_encode($row['ROWNUMBER']));

            $validacion = 0;

            if ($leadti == "1") {
                $prom = (!empty($row['PEDTOT'])) ? (floatval($row['PEDREC']) / floatval($row['PEDTOT']) * 100) : 0;
                $hoy = date("Ymd");
                $ent = $this->calcFecha($row['FECORD'], $row['LEADTI'], 1);
                $fecme = ($prom <= 100) ? $hoy : (($hoy < $ent) ? $hoy : $ent);
                $leadtime = ($prom >= 100) ? $this->diasTranscurridos($row['FECORD'], $row['FECUFA']) : $this->diasTranscurridos($row['FECORD'], $fecme);
                if ($leadtime < 0) {
                    $arrayResult[] = $row;
                    $recordTotal++;
                }
                $validacion = 1;
            }
            if (floatval($dicre) != 0) {
                if ($validacion == 0) {
                    if ($row['DIACRE'] !== 'L' && floatval($row['DIACRE']) >= floatval($dicre)) {
                        $arrayResult[] = $row;
                        $recordTotal++;
                    }
                } else {
                    $resultMerged = [];
                    foreach ($arrayResult as $item) {
                        if ($item['DIACRE'] !== 'L' && floatval($item['DIACRE']) >= floatval($dicre)) {
                            $resultMerged[] = $item;
                            $recordTotal++;
                        }
                    }
                    $arrayResult = $resultMerged;
                }
                $validacion = 1;
            }
            if ($ck12 == 1) {
                $prom = 0;
                if ($row['PEDTOT'] != 0) {
                    $prom = floatval($row['PEDREC']) / floatval($row['PEDTOT']) * 100;
                    if ($prom <= 99) {
                        $arrayResult[] = $row;
                        $recordTotal++;
                    }
                } else {
                    $arrayResult[] = $row;
                    $recordTotal++;
                }

                $validacion = 1;
            }


            if ($validacion == 0) {
                $arrayResult[$i] = $row;
                $recordTotal = $row['TOTALROWS'];
            }
            $i++;
        }
        $arrayResult = array_values($arrayResult);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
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
                "message" => "Error de consulta. Verifique los parametros enviados...",
                "sql" => $sql
            ];
        }
    }
    private function listNac($data): array
    {
        $ord = $data['ord'];
        $sql = "SELECT T1.CODCIA,T1.APLICA,T1.ORDEN, 
                T1.FACTUR,T1.TIPFAC,T1.TIPEMB,
                COALESCE(T2.DESCRI,'') EMBDESC,
                T1.VIA,COALESCE(T3.DESCRI,'') VIADESC,
                T1.NAVIER,COALESCE(T4.DESCRI,'') NAVIERDESC,
                T1.FECORI,T1.FECLLE,T1.DIATRA,T1.FECARR,
                T1.DIAPUE,T1.DIACOR,T1.LEADTI,
                T1.FECOR1,T1.FECLL1,T1.DIATR1,
                T1.FECAR1,T1.DIAPU1,T1.DIACO1,T1.LEADT1
                FROM LBPRDDAT/LO2393 AS T1 
                LEFT JOIN LBPRDDAT/LO2394 AS T2
                ON T1.TIPEMB = T2.TIPEMB
                LEFT JOIN LBPRDDAT/LO2395 AS T3
                ON T1.VIA = T3.VIAEMB
                LEFT JOIN LBPRDDAT/LO2396 AS T4
                ON T1.NAVIER = T4.NAVIER
                WHERE ORDEN=$ord";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = rtrim(utf8_encode($row['CODCIA']));
            $row['APLICA'] = rtrim(utf8_encode($row['APLICA']));
            $row['ORDEN'] = rtrim(utf8_encode($row['ORDEN']));
            $row['FACTUR'] = rtrim(utf8_encode($row['FACTUR']));
            $row['TIPFAC'] = rtrim(utf8_encode($row['TIPFAC']));
            $row['TIPEMB'] = rtrim(utf8_encode($row['TIPEMB']));
            $row['EMBDESC'] = rtrim(utf8_encode($row['EMBDESC']));
            $row['VIA'] = rtrim(utf8_encode($row['VIA']));
            $row['VIADESC'] = rtrim(utf8_encode($row['VIADESC']));
            $row['NAVIER'] = rtrim(utf8_encode($row['NAVIER']));
            $row['NAVIERDESC'] = rtrim(utf8_encode($row['NAVIERDESC']));
            $row['FECORI'] = $this->formatDate(rtrim(utf8_encode($row['FECORI'])));
            $row['FECLLE'] = $this->formatDate(rtrim(utf8_encode($row['FECLLE'])));
            $row['FECARR'] = $this->formatDate(rtrim(utf8_encode($row['FECARR'])));
            $row['DIATRA'] = rtrim(utf8_encode($row['DIATRA']));
            $row['DIAPUE'] = rtrim(utf8_encode($row['DIAPUE']));
            $row['DIACOR'] = rtrim(utf8_encode($row['DIACOR']));
            $row['LEADTI'] = rtrim(utf8_encode($row['LEADTI']));
            $row['FECOR1'] = $this->formatDate(rtrim(utf8_encode($row['FECOR1'])));
            $row['FECLL1'] = $this->formatDate(rtrim(utf8_encode($row['FECLL1'])));
            $row['FECAR1'] = $this->formatDate(rtrim(utf8_encode($row['FECAR1'])));
            $row['DIATR1'] = rtrim(utf8_encode($row['DIATR1']));
            $row['DIAPU1'] = rtrim(utf8_encode($row['DIAPU1']));
            $row['DIACO1'] = rtrim(utf8_encode($row['DIACO1']));
            $row['LEADT1'] = rtrim(utf8_encode($row['LEADT1']));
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
    private function listPaises(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $sql = "SELECT PAICOD, PAIDES FROM LBPRDDAT/PAIARC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['PAICOD'] = rtrim(utf8_encode($row['PAICOD']));
            $row['PAIDES'] = ucfirst(strtolower(str_replace('.', '', rtrim(utf8_encode($row['PAIDES'])))));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listIncoterm(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $sql = "SELECT CODIGO, DESCRI FROM LBPRDDAT/LO2112";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = rtrim(utf8_encode($row['CODIGO']));
            $row['DESCRI'] = rtrim(utf8_encode($row['DESCRI']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function findDocument($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $order = $data['order'];
        $sql = "SELECT URLDOC,EXTDOC FROM LBPRDDAT/LO2281
                WHERE TRIM(CAM4) LIKE '%$order%'          
                AND TIPDOC='OCM' FETCH FIRST 1 ROWS ONLY ";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row["URLDOC"] = rtrim(utf8_encode($row['URLDOC']));
            $row["EXTDOC"] = rtrim(utf8_encode($row['EXTDOC']));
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
    public function formatDate($date): string
    {
        if ($date == "0") {
            return "0";
        }
        $date = str_pad($date, 8, "0", STR_PAD_LEFT);
        $day = substr($date, 0, 2);
        $month = substr($date, 2, 2);
        $year = substr($date, 4, 4);
        return $year . $month . $day;
    }
    public function diasTranscurridos($fecha1, $fecha2)
    {
        $date1 = DateTime::createFromFormat('Ymd', $fecha1);

        if ($fecha2 === "0") {
            $date2 = new DateTime();
        } else {
            $date2 = DateTime::createFromFormat('Ymd', $fecha2);
        }

        if (!$date1 || !$date2) {
            return null;
        }
        $diferencia = $date1->diff($date2);
        return $date1 > $date2 ? -$diferencia->days : $diferencia->days;
    }
    public function calcFecha($fechaStr, $leadti, $cond)
    {
        // Extraer año, mes y día de la cadena
        $year = intval(substr($fechaStr, 0, 4));
        $month = intval(substr($fechaStr, 4, 2));
        $day = intval(substr($fechaStr, 6, 2));

        // Crear el objeto DateTime
        $fecha = DateTime::createFromFormat('Y-m-d', "$year-$month-$day");

        // Verificar si la fecha es válida
        if (!$fecha) {
            return false; // Retorna false si la fecha no es válida
        }

        // Determinar si sumamos o restamos los días
        if (intval($cond) === 1) {
            $fecha->modify("+$leadti days");
        } else {
            $fecha->modify("-$leadti days");
        }

        // Devolver la nueva fecha en formato YYYYMMDD
        return $fecha->format('Ymd');
    }
    private function sendEmail(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $sqlFind = "SELECT CODCIA, APLICA, ORDEN, FACTUR, TIPFAC, ESTADO FROM LBPRDDAT/LO2460 WHERE ESTADO=''";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($resultFind)) {
            $row['CODCIA'] = rtrim(utf8_encode($row['CODCIA']));
            $row['APLICA'] = rtrim(utf8_encode($row['APLICA']));
            $row['ORDEN'] = rtrim(utf8_encode($row['ORDEN']));
            $row['FACTUR'] = rtrim(utf8_encode($row['FACTUR']));
            $row['TIPFAC'] = rtrim(utf8_encode($row['TIPFAC']));
            $row['ESTADO'] = rtrim(utf8_encode($row['ESTADO']));
            $tipdas = str_pad($row['TIPFAC'], 2, "0", STR_PAD_LEFT);
            $orden = str_pad($row['ORDEN'], 6, "0", STR_PAD_LEFT);
            $tipdoc = "";
            $sqlTipo = "SELECT TIPWEB FROM LBPRDDAT/LO2295 WHERE MODULO='" . $row['APLICA'] . "' AND TIPDAS='$tipdas' ";
            $resultTipo = odbc_exec($this->db->getConnection(), $sqlTipo);
            while ($rowTipo = odbc_fetch_array($resultTipo)) {
                $rowTipo['TIPWEB'] = rtrim(utf8_encode($rowTipo['TIPWEB']));
                $tipdoc = $rowTipo['TIPWEB'];
            }
            $urlDocFac = "";
            $urlDocOrd = "";
            $proveedor = "";
            $sqlDocFac = "SELECT CAM2,URLDOC FROM LBPRDDAT/LO2281 WHERE TIPDOC='$tipdoc' AND CAM5='$orden' AND CAM6='" . $row['FACTUR'] . "' FETCH FIRST 1 ROWS ONLY";
            $resultDocFac = odbc_exec($this->db->getConnection(), $sqlDocFac);
            while ($rowDocFac = odbc_fetch_array($resultDocFac)) {
                $rowDocFac['URLDOC'] = rtrim(utf8_encode($rowDocFac['URLDOC']));
                $urlDocFac = $rowDocFac['URLDOC'];
                if ($rowDocFac['CAM2'] != "") {
                    $prov = explode("-", trim($rowDocFac['CAM2']));
                    $sqlProv = "SELECT TRIM(ARCNOM) ARCNOM FROM LBPRDDAT/ARCAR5 WHERE ARCCIU=" . $prov[0] . " AND ARCCO1=" . $prov[1] . "";
                    $resultProv = odbc_exec($this->db->getConnection(), $sqlProv);
                    while ($rowProv = odbc_fetch_array($resultProv)) {
                        $proveedor = $prov[0] . ' ' . $prov[1] . ' ' . $rowProv['ARCNOM'];
                    }
                }
            }

            if ($urlDocFac != "") {
                $sqlDocOrd = "SELECT URLDOC FROM LBPRDDAT/LO2281 WHERE CAM4='" . intval($orden) . "' ORDER BY TIPDOC FETCH FIRST 1 ROWS ONLY";
                $resultDocOrd = odbc_exec($this->db->getConnection(), $sqlDocOrd);
                while ($rowDocOrd = odbc_fetch_array($resultDocOrd)) {
                    $rowDocOrd['URLDOC'] = rtrim(utf8_encode($rowDocOrd['URLDOC']));
                    $urlDocOrd = $rowDocOrd['URLDOC'];
                }
                if ($urlDocOrd != "") {
                    $sqlUpdate = "UPDATE LBPRDDAT/LO2460 SET ESTADO='S' WHERE CODCIA='" . $row['CODCIA'] . "' AND APLICA='" . $row['APLICA'] . "' AND ORDEN='" . $row['ORDEN'] . "' AND FACTUR='" . $row['FACTUR'] . "' AND TIPFAC='" . $row['TIPFAC'] . "'";
                    $resultUpdate = odbc_exec($this->db->getConnection(), $sqlUpdate);
                    //EMAILS
                    $sqlEmails = "SELECT CORELE FROM LBPRDDAT/LO2459";
                    $resultEmails = odbc_exec($this->db->getConnection(), $sqlEmails);

                    $mail = new PHPMailer(true);
                    try {
                        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;
                        $mail->SMTPDebug = 0;
                        $mail->isSMTP();
                        $mail->Host = 'Mail.lovablehn.com';
                        $mail->SMTPAuth = true;
                        $mail->Username = 'notificacion@lovablehn.com';
                        $mail->Password = 'LovaHN4568';
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                        $mail->Port = 465;
                        $mail->setFrom('notificacion@lovablehn.com', 'Notificaciones Lovable');
                        while ($rowEmail = odbc_fetch_array($resultEmails)) {
                            $mail->addAddress(trim(utf8_encode($rowEmail['CORELE'])));
                        }
                        $mail->CharSet = 'UTF-8';
                        $mail->isHTML(true);
                        $mail->Subject = "Nueva factura aprobada " . $row['APLICA'];
                        $mail->Body = "La factura del módulo " . $row['APLICA'] . " con el número de orden " . $row['ORDEN'] . " ha sido aprobada. <br> <br> <b>Factura: </b>" . $row['FACTUR'] . "<br><br><b>Proveedor:</b> " . $proveedor . "";
                        if (!empty($urlDocOrd) && file_exists('E:' . $urlDocOrd)) {
                            $mail->addAttachment('E:' . $urlDocOrd);
                        }
                        if (!empty($urlDocOrd) && file_exists('E:' . $urlDocFac)) {
                            $mail->addAttachment('E:' . $urlDocFac);
                        }
                        $mail->send();

                        $arrayResult = ["message" => 'Message has been sent'];
                        header("Access-Control-Allow-Origin: *");
                        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                        return ["code" => 500, "data" => $arrayResult];
                    } catch (Exception $e) {
                        $arrayResult = ["message" => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"];
                        header("Access-Control-Allow-Origin: *");
                        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                        return ["code" => 500, "data" => $arrayResult];
                    }


                }
            }
            $arrayResult[$i] = $row;
            $i++;
        }
        return ["code" => 200, "message" => "Email enviado correctamente."];
    }
    public function exportExcel($data)
    {
        date_default_timezone_set('America/Tegucigalpa');

        $response = $this->list($data);
        $dataRows = $response['data'];
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Título
        $sheet->mergeCells('A1:AW1');
        $sheet->setCellValue('A1', 'REPORTE DE TRAZABILIDAD DE ÓRDENES');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setARGB('FFD9D9D9');
        // Encabezados
        $sheet->setCellValue('A2', 'Orden');
        $sheet->setCellValue('B2', 'Incoterm');
        $sheet->setCellValue('C2', 'Proveedor');
        $sheet->setCellValue('D2', 'País');
        $sheet->setCellValue('E2', 'Fecha');
        $sheet->setCellValue('F2', 'Mon');
        $sheet->setCellValue('G2', 'Valor');
        $sheet->setCellValue('H2', 'Días pend. entrega');
        $sheet->setCellValue('I2', 'Lead time Real');
        $sheet->setCellValue('J2', '% Recibido');
        $sheet->setCellValue('K2', 'Pagos Realizados');
        $sheet->setCellValue('L2', '% Pagado');
        $sheet->setCellValue('M2', 'Días demora');
        $sheet->setCellValue('N2', 'Estado');
        $sheet->setCellValue('O2', 'Mon');
        $sheet->setCellValue('P2', 'Valor Pagado');
        $sheet->setCellValue('Q2', 'Mon');
        $sheet->setCellValue('R2', 'Valor Pendiente');
        $sheet->setCellValue('S2', 'Fecha digitalización');
        $sheet->setCellValue('T2', 'Días digitalización');
        $sheet->setCellValue('U2', 'Fecha Aprobación Factura');
        $sheet->setCellValue('V2', 'Días Aprobación Factura');
        $sheet->setCellValue('W2', 'Fecha Aprobación Finanzas');
        $sheet->setCellValue('X2', 'Días Aprobación Finanzas');
        //
        $sheet->setCellValue('Y2', 'Factura');
        $sheet->setCellValue('Z2', 'Tipo Embarque');
        $sheet->setCellValue('AA2', 'Vía Embarque');
        $sheet->setCellValue('AB2', 'Naviera');
        //
        $sheet->setCellValue('AC2', 'Fecha Salida Origen Estimado');
        $sheet->setCellValue('AD2', 'Fecha Llegada Puerto Estimado');
        $sheet->setCellValue('AE2', 'Fecha Llegada Lovable Estimado');
        $sheet->setCellValue('AF2', 'Coord. y Embarque Estimado');
        $sheet->setCellValue('AG2', 'Dias Transito Estimado');
        $sheet->setCellValue('AH2', 'Dias Puerto Estimado');
        $sheet->setCellValue('AI2', 'Leadtime Importacion Estimado');
        //
        $sheet->setCellValue('AJ2', 'Fecha Salida Origen Real');
        $sheet->setCellValue('AK2', 'Fecha Llegada Puerto Real');
        $sheet->setCellValue('AL2', 'Fecha Llegada Lovable Real');
        $sheet->setCellValue('AM2', 'Coord. y Embarque Real');
        $sheet->setCellValue('AN2', 'Dias Transito Real');
        $sheet->setCellValue('AO2', 'Dias Puerto Real');
        $sheet->setCellValue('AP2', 'Leadtime Importacion Real');
        //
        $sheet->setCellValue('AQ2', 'Fecha Salida Origen Diferencia');
        $sheet->setCellValue('AR2', 'Fecha Llegada Puerto Diferencia');
        $sheet->setCellValue('AS2', 'Fecha Llegada Lovable Diferencia');
        $sheet->setCellValue('AT2', 'Coord. y Embarque Diferencia');
        $sheet->setCellValue('AU2', 'Dias Transito Diferencia');
        $sheet->setCellValue('AV2', 'Dias Puerto Diferencia');
        $sheet->setCellValue('AW2', 'Leadtime Importacion Diferencia');
        $sheet->getStyle('A2:AW2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2:AW2')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A2:AW2')->getFill()->setFillType('solid')->getStartColor()->setARGB('FFD9D9D9');
        $rowIndex = 3;

        $styleNormal = [
            'font' => ['size' => 12],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_NONE,
            ],
        ];

        $styleAnulada = [
            'font' => ['size' => 12],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFDCB1B1'],
            ],
        ];

        foreach ($dataRows as $row) {
            $dataOrder = ["ord" => $row['ORDCOM']];
            $responseDetail = $this->listNac($dataOrder);
            if ($responseDetail['code'] == 200) {
                $dataRowsDetail = $responseDetail['data'];
                foreach ($dataRowsDetail as $rowD) {
                    // Encabezado
                    $sheet->setCellValue("A{$rowIndex}", $row['ORDCOM']);
                    $sheet->setCellValue("B{$rowIndex}", $row['EXPIMP']);
                    $sheet->setCellValue("C{$rowIndex}", $row['ARCNOM']);
                    $sheet->setCellValue("D{$rowIndex}", $row['PAIDES']);
                    $sheet->setCellValue("E{$rowIndex}", $this->formatFecha($row['FECORD']));
                    $sheet->setCellValue("F{$rowIndex}", $row['ARCC15']);
                    $sheet->setCellValue("G{$rowIndex}", $row['VALORD']);
                    // Cálculos
                    $prom = 0;
                    if (floatval($row['PEDTOT']) != 0) {
                        $prom = (floatval($row['PEDREC']) / floatval($row['PEDTOT'])) * 100;
                    }
                    $hoy = new DateTime();
                    $fec = $hoy->format('Ymd');
                    $ent = $this->calcFecha($row['FECORD'], $row['LEADTI'], 1);
                    $fecme = ($prom <= 100) ? $fec : (($fec < $ent) ? $fec : $ent);
                    $dif = $this->diferenciaDias($row['FECORD'], $fecme);
                    $dias = $this->diferenciaDias($row['FECORD'], $ent);
                    $pend = $dias - $dif;
                    if ($row['ESTADO'] == 'A' || $prom >= 100) {
                        $diasPendientes = '';
                    } else {
                        $diasPendientes = ($pend == 0) ? ' ' : $pend;
                    }
                    $sheet->setCellValue("H{$rowIndex}", $diasPendientes);
                    if ($prom >= 100) {
                        $dias2 = $this->diferenciaDias($row['FECORD'], $row['FECUFA']);
                        $leadtime = is_numeric($dias2) ? $dias2 : '';
                    } else {
                        $dias2 = $this->diferenciaDias($row['FECORD'], $fecme);
                        $leadtime = is_numeric($dias2) ? $dias2 : '';
                    }
                    $sheet->setCellValue("I{$rowIndex}", $leadtime);
                    $porceRecibido = ($prom == 0 || !is_numeric($prom)) ? ' ' : $prom / 100;
                    $sheet->setCellValue("J{$rowIndex}", $porceRecibido);
                    $sheet->getStyle("J{$rowIndex}")->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_PERCENTAGE_00);
                    $sheet->setCellValue("K{$rowIndex}", $row['PAG'] . " / " . $row['TOT']);
                    $porcePagado = 0;
                    if (floatval($row['VALORD']) != 0) {
                        $porcePagado = floatval($row['VALDIS']) / floatval($row['VALORD']);
                    }
                    $sheet->setCellValue("L{$rowIndex}", $porcePagado);
                    $sheet->getStyle("L{$rowIndex}")->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_PERCENTAGE_00);
                    $demora = $this->diferenciaDias($row['FECPRO'], $row['FECULT']);
                    $sheet->setCellValue("M{$rowIndex}", $demora);

                    if ($row['ESTADO'] == 'A') {
                        $sheet->setCellValue("N{$rowIndex}", 'Anulada');
                        $sheet->getStyle("A{$rowIndex}:AW{$rowIndex}")->applyFromArray($styleAnulada);
                    } else {
                        $sheet->setCellValue("N{$rowIndex}", '');
                        $sheet->getStyle("A{$rowIndex}:AW{$rowIndex}")->applyFromArray($styleNormal);
                    }

                    $sheet->setCellValue("O{$rowIndex}", $row['ARCC15']);
                    $sheet->setCellValue("P{$rowIndex}", $row['VALDIS']);
                    $sheet->setCellValue("Q{$rowIndex}", $row['ARCC15']);
                    $rest = floatval($row['VALORD']) - floatval($row['VALDIS']);
                    $pendiente = $rest < 0 ? ' ' : $rest;
                    $sheet->setCellValue("R{$rowIndex}", $pendiente);
                    $sheet->setCellValue("S{$rowIndex}", $this->formatFecha($row['FECDIG']));
                    $difDias = floatval($row['FECDIG']) > 0 ? $this->diferenciaDias($row['FECORD'], $row['FECDIG']) : '';
                    $sheet->setCellValue("T{$rowIndex}", $difDias);
                    $sheet->setCellValue("U{$rowIndex}", $this->formatFecha($row['FECAPRFAC']));
                    $difDias = floatval($row['FECAPRFAC']) > 0 ? $this->diferenciaDias($row['FECORD'], $row['FECAPRFAC']) : '';
                    $sheet->setCellValue("V{$rowIndex}", $difDias);
                    $sheet->setCellValue("W{$rowIndex}", $this->formatFecha($row['FECAPRFIN']));
                    $difDias = floatval($row['FECAPRFIN']) > 0 ? $this->diferenciaDias($row['FECORD'], $row['FECAPRFIN']) : '';
                    $sheet->setCellValue("X{$rowIndex}", $difDias);
                    // Detalles
                    $sheet->setCellValue("Y{$rowIndex}", $rowD['FACTUR']);
                    $sheet->setCellValue("Z{$rowIndex}", $rowD['EMBDESC']);
                    $sheet->setCellValue("AA{$rowIndex}", $rowD['VIADESC']);
                    $sheet->setCellValue("AB{$rowIndex}", $rowD['NAVIERDESC']);
                    $sheet->setCellValue("AC{$rowIndex}", $this->formatFecha($rowD['FECORI']));
                    $sheet->setCellValue("AD{$rowIndex}", $this->formatFecha($rowD['FECLLE']));
                    $sheet->setCellValue("AE{$rowIndex}", $this->formatFecha($rowD['FECARR']));
                    $sheet->setCellValue("AF{$rowIndex}", $rowD['DIACOR']);
                    $sheet->setCellValue("AG{$rowIndex}", $rowD['DIATRA']);
                    $sheet->setCellValue("AH{$rowIndex}", $rowD['DIAPUE']);
                    $sheet->setCellValue("AI{$rowIndex}", $rowD['LEADTI']);
                    $sheet->setCellValue("AJ{$rowIndex}", $this->formatFecha($rowD['FECOR1']));
                    $sheet->setCellValue("AK{$rowIndex}", $this->formatFecha($rowD['FECLL1']));
                    $sheet->setCellValue("AL{$rowIndex}", $this->formatFecha($rowD['FECAR1']));
                    $sheet->setCellValue("AM{$rowIndex}", $rowD['DIACO1']);
                    $sheet->setCellValue("AN{$rowIndex}", $rowD['DIATR1']);
                    $sheet->setCellValue("AO{$rowIndex}", $rowD['DIAPU1']);
                    $sheet->setCellValue("AP{$rowIndex}", $rowD['LEADT1']);
                    $sheet->setCellValue("AQ{$rowIndex}", $this->diferenciaDias(floatval($rowD['FECORI']), floatval($rowD['FECOR1'])));
                    $sheet->setCellValue("AR{$rowIndex}", $this->diferenciaDias(floatval($rowD['FECLLE']), floatval($rowD['FECLL1'])));
                    $sheet->setCellValue("AS{$rowIndex}", $this->diferenciaDias(floatval($rowD['FECARR']), floatval($rowD['FECAR1'])));
                    $sheet->setCellValue("AT{$rowIndex}", (($rowD['DIACOR']) - $rowD['DIACO1']));
                    $sheet->setCellValue("AU{$rowIndex}", (($rowD['DIATRA']) - $rowD['DIATR1']));
                    $sheet->setCellValue("AV{$rowIndex}", (($rowD['DIAPUE']) - $rowD['DIAPU1']));
                    $sheet->setCellValue("AW{$rowIndex}", (($rowD['LEADTI']) - $rowD['LEADT1']));
                    $rowIndex++;
                }
            } else {
                // Encabezado
                $sheet->setCellValue("A{$rowIndex}", $row['ORDCOM']);
                $sheet->setCellValue("B{$rowIndex}", $row['EXPIMP']);
                $sheet->setCellValue("C{$rowIndex}", $row['ARCNOM']);
                $sheet->setCellValue("D{$rowIndex}", $row['PAIDES']);
                $sheet->setCellValue("E{$rowIndex}", $this->formatFecha($row['FECORD']));
                $sheet->setCellValue("F{$rowIndex}", $row['ARCC15']);
                $sheet->setCellValue("G{$rowIndex}", $row['VALORD']);
                $prom = 0;
                if (floatval($row['PEDTOT']) != 0) {
                    $prom = (floatval($row['PEDREC']) / floatval($row['PEDTOT'])) * 100;
                }
                $hoy = new DateTime();
                $fec = $hoy->format('Ymd');
                $ent = $this->calcFecha($row['FECORD'], $row['LEADTI'], 1);
                $fecme = ($prom <= 100) ? $fec : (($fec < $ent) ? $fec : $ent);
                $dif = $this->diferenciaDias($row['FECORD'], $fecme);
                $dias = $this->diferenciaDias($row['FECORD'], $ent);
                $pend = $dias - $dif;
                if ($row['ESTADO'] == 'A' || $prom >= 100) {
                    $diasPendientes = '';
                } else {
                    $diasPendientes = ($pend == 0) ? ' ' : $pend;
                }
                $sheet->setCellValue("H{$rowIndex}", $diasPendientes);
                if ($prom >= 100) {
                    $dias2 = $this->diferenciaDias($row['FECORD'], $row['FECUFA']);
                    $leadtime = is_numeric($dias2) ? $dias2 : '';
                } else {
                    $dias2 = $this->diferenciaDias($row['FECORD'], $fecme);
                    $leadtime = is_numeric($dias2) ? $dias2 : '';
                }
                $sheet->setCellValue("I{$rowIndex}", $leadtime);
                $porceRecibido = ($prom == 0 || !is_numeric($prom)) ? ' ' : $prom / 100;
                $sheet->setCellValue("J{$rowIndex}", $porceRecibido);
                $sheet->getStyle("J{$rowIndex}")->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_PERCENTAGE_00);
                $sheet->setCellValue("K{$rowIndex}", $row['PAG'] . " / " . $row['TOT']);
                $porcePagado = 0;
                if (floatval($row['VALORD']) != 0) {
                    $porcePagado = floatval($row['VALDIS']) / floatval($row['VALORD']);
                }
                $sheet->setCellValue("L{$rowIndex}", $porcePagado);
                $sheet->getStyle("L{$rowIndex}")->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_PERCENTAGE_00);
                $demora = $this->diferenciaDias($row['FECPRO'], $row['FECULT']);
                $sheet->setCellValue("M{$rowIndex}", $demora);
                if ($row['ESTADO'] == 'A') {
                    $sheet->setCellValue("N{$rowIndex}", 'Anulada');
                    $sheet->getStyle("A{$rowIndex}:AW{$rowIndex}")->applyFromArray($styleAnulada);
                } else {
                    $sheet->setCellValue("N{$rowIndex}", '');
                    $sheet->getStyle("A{$rowIndex}:AW{$rowIndex}")->applyFromArray($styleNormal);
                }
                $sheet->setCellValue("O{$rowIndex}", $row['ARCC15']);
                $sheet->setCellValue("P{$rowIndex}", $row['VALDIS']);
                $sheet->setCellValue("Q{$rowIndex}", $row['ARCC15']);
                $rest = floatval($row['VALORD']) - floatval($row['VALDIS']);
                $pendiente = $rest < 0 ? ' ' : $rest;
                $sheet->setCellValue("R{$rowIndex}", $pendiente);
                $sheet->setCellValue("S{$rowIndex}", $this->formatFecha($row['FECDIG']));
                $difDias = floatval($row['FECDIG']) > 0 ? $this->diferenciaDias($row['FECORD'], $row['FECDIG']) : '';
                $sheet->setCellValue("T{$rowIndex}", $difDias);
                $sheet->setCellValue("U{$rowIndex}", $this->formatFecha($row['FECAPRFAC']));
                $difDias = floatval($row['FECAPRFAC']) > 0 ? $this->diferenciaDias($row['FECORD'], $row['FECAPRFAC']) : '';
                $sheet->setCellValue("V{$rowIndex}", $difDias);
                $sheet->setCellValue("W{$rowIndex}", $this->formatFecha($row['FECAPRFIN']));
                $difDias = floatval($row['FECAPRFIN']) > 0 ? $this->diferenciaDias($row['FECORD'], $row['FECAPRFIN']) : '';
                $sheet->setCellValue("X{$rowIndex}", $difDias);
                $sheet->getStyle("A{$rowIndex}:AW{$rowIndex}")->getFont()->setSize(12);
                $rowIndex++;
            }
        }
        $cols = $this->columnasDesdeHasta('A', 'AW');
        foreach ($cols as $col) {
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
    public function formatFecha($fechaStr)
    {
        if ($fechaStr === '0' || trim($fechaStr) === '') {
            return ' ';
        }
        $año = substr($fechaStr, 0, 4);
        $mes = intval(substr($fechaStr, 4, 2)) - 1;
        $dia = intval(substr($fechaStr, 6, 2));
        return $dia . "/" . $mes . "/" . $año;
    }
    public function diferenciaDias($fecha1, $fecha2)
    {
        if ($fecha1 == '0' || $fecha2 == '0' || trim($fecha1) === '' || trim($fecha2) === '') {
            return ' ';
        }

        $date1 = DateTime::createFromFormat('Ymd', $fecha1);
        $date2 = DateTime::createFromFormat('Ymd', $fecha2);

        if ($date1 > $date2) {
            return ' ';
        }

        $interval = $date1->diff($date2);
        return $interval->days; // devuelve número absoluto de días
    }
    function columnasDesdeHasta($desde, $hasta)
    {
        $columnas = [];
        $col = $desde;
        while (true) {
            $columnas[] = $col;
            if ($col === $hasta)
                break;

            $col = $this->incrementarColumna($col);
        }
        return $columnas;
    }
    function incrementarColumna($col)
    {
        $length = strlen($col);
        if ($length == 1) {
            if ($col === 'Z')
                return 'AA';
            return chr(ord($col) + 1);
        } else {
            $primera = substr($col, 0, 1);
            $segunda = substr($col, 1, 1);
            if ($segunda === 'Z') {
                $primera = chr(ord($primera) + 1);
                $segunda = 'A';
            } else {
                $segunda = chr(ord($segunda) + 1);
            }
            return $primera . $segunda;
        }
    }
}
?>