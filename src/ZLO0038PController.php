<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
require 'vendor/autoload.php';
class ZLO0038PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $agrup, string $ano, string $mes): void
    {
        switch ($request) {
            case "ListTiendas":
                echo json_encode($this->listTiendas($agrup));
                break;
            case "ListCompara1":
                echo json_encode($this->listCompara1($agrup, $ano));
                break;
            case "ListCompara2":
                echo json_encode($this->listCompara2($agrup, $ano));
                break;
            case "ListFac1":
                echo json_encode($this->listFac1($agrup, $ano));
                break;
            case "ExportExcel1":
                echo json_encode($this->exportExcel1($agrup, $ano));
                break;
            case "ListFac2":
                echo json_encode($this->listFac2($agrup, $ano));
                break;
            case "ExportExcel2":
                echo json_encode($this->exportExcel2($agrup, $ano));
                break;
            case "FindMes":
                echo json_encode($this->findMes($agrup, $ano, $mes));
                break;
            case "GetClients":
                echo json_encode($this->getClientes($agrup));
                break;
            case "GetClientsList":
                echo json_encode($this->listClientesAsync());
                break;
            case "GetDocumentosList":
                echo json_encode($this->listDocumentosAsync());
                break;
            case "CreateClients":
                echo json_encode($this->createClients($agrup, $ano, $mes));
                break;
            case "DeleteClients":
                echo json_encode($this->deleteClients($agrup, $ano, $mes));
                break;
            case "GetDocuments":
                echo json_encode($this->getDocumentos($agrup));
                break;
            case "CreateDocuments":
                echo json_encode($this->createDocumentos($agrup, $ano));
                break;
            case "DeleteDocuments":
                echo json_encode($this->deleteDocumentos($agrup, $ano));
                break;
            case "SaveTemp":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->saveTemp($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    public function saveTemp($data): array
    {
        $agrup = $data['agrup'];
        $ano = $data['anopro'];
        $valor = $data['valor'];
        $counter = 0;
        $sqlFind = "SELECT COUNT(*) AS COUN FROM LBPRDDAT/LO2454 WHERE CODIGO=$agrup AND ANOPRO=$ano";
        $result = odbc_exec($this->db->getConnection(), $sqlFind);
        while ($row = odbc_fetch_array($result)) {
            $counter = $row['COUN'];
        }
        if ($counter == 0) {
            $sql = "INSERT INTO LBPRDDAT/LO2454 (CODIGO,ANOPRO,VALORD) VALUES ($agrup,$ano,$valor)";
        } else {
            $sql = "UPDATE LBPRDDAT/LO2454 SET VALORD=$valor WHERE CODIGO=$agrup AND ANOPRO=$ano";
        }
        $result = odbc_exec($this->db->getConnection(), $sql);

        return ["code" => 200, "message" => "Registro guardado correctamente..."];

    }
    public function listTiendas(string $agrup): array
    {
        $sql = "SELECT T2.CODCIA,T2.NOMCIA FROM LBPRDDAT/LO0703 AS T1
        INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA=T2.CODCIA WHERE CODIGO=$agrup";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = rtrim(utf8_encode($row['CODCIA']));
            $row['NOMCIA'] = rtrim(utf8_encode($row['NOMCIA']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...1"];
        }

    }
    public function listCompara1(string $agrup, string $ano): array
    {
        $sqlMuebles = "";
        $sqlCiasCerradas = "";
        switch ($agrup) {
            case '11':
                $sqlCiasCerradas = "UNION ALL SELECT 11 AS CODIGO,CODCIA FROM LBPRDDAT/LO0703
                                  WHERE CODCIA IN (79,50)
                                  GROUP BY CODCIA";
                break;
            case '9':
                $sqlCiasCerradas = "UNION ALL SELECT 9 AS CODIGO,CODCIA FROM LBPRDDAT/LO0703
                WHERE CODCIA IN (20,21,23,24)
                GROUP BY CODCIA";
                break;
            case '15':
                $sqlMuebles = "UNION ALL
                (SELECT 70 AS CODCL1, 17 AS CODCL2,'REP.DOMINICANA (INV.TATI)' AS NOMCIA,$ano AS FACANO,
                SUM(CASE WHEN MESPRO = 1 THEN TOTAL ELSE 0 END) AS ENE,
                SUM(CASE WHEN MESPRO = 2 THEN TOTAL ELSE 0 END) AS FEB,
                SUM(CASE WHEN MESPRO = 3 THEN TOTAL ELSE 0 END) AS MAR,
                SUM(CASE WHEN MESPRO = 4 THEN TOTAL ELSE 0 END) AS ABR,
                SUM(CASE WHEN MESPRO = 5 THEN TOTAL ELSE 0 END) AS MAY,
                SUM(CASE WHEN MESPRO = 6 THEN TOTAL ELSE 0 END) AS JUN,
                SUM(CASE WHEN MESPRO = 7 THEN TOTAL ELSE 0 END) AS JUL,
                SUM(CASE WHEN MESPRO = 8 THEN TOTAL ELSE 0 END) AS AGO,
                SUM(CASE WHEN MESPRO = 9 THEN TOTAL ELSE 0 END) AS SEP,
                SUM(CASE WHEN MESPRO = 10 THEN TOTAL ELSE 0 END) AS OCT,
                SUM(CASE WHEN MESPRO = 11 THEN TOTAL ELSE 0 END) AS NOV,
                SUM(CASE WHEN MESPRO = 12 THEN TOTAL ELSE 0 END) AS DIC
                FROM LBPRDDAT/LO1814 WHERE CODCIA = 1 AND ESTADO = ' '
                AND ANOPRO = $ano AND CODCL1=70 AND CODCL2=17)";
                break;

        }
        $sql = "SELECT FACANO,SUM(ENE) ENE,SUM(FEB) FEB,SUM(MAR) MAR, SUM(ABR) ABR, SUM(MAY) MAY, SUM(JUN) JUN,
                    SUM(JUL) JUL, SUM(AGO) AGO, SUM(SEP) SEP,SUM(OCT) OCT, SUM(NOV) NOV, SUM(DIC) DIC
                    FROM (SELECT * FROM(SELECT T1.CODCL1,T1.CODCL2, T1.NOMCIA,T2.FACANO,
                    SUM(CASE WHEN T2.FACME1 = 1 THEN T2.FACTO3 ELSE 0 END) AS ENE,
                    SUM(CASE WHEN T2.FACME1 = 2 THEN T2.FACTO3 ELSE 0 END) AS FEB,
                    SUM(CASE WHEN T2.FACME1 = 3 THEN T2.FACTO3 ELSE 0 END) AS MAR,
                    SUM(CASE WHEN T2.FACME1 = 4 THEN T2.FACTO3 ELSE 0 END) AS ABR,
                    SUM(CASE WHEN T2.FACME1 = 5 THEN T2.FACTO3 ELSE 0 END) AS MAY,
                    SUM(CASE WHEN T2.FACME1 = 6 THEN T2.FACTO3 ELSE 0 END) AS JUN,
                    SUM(CASE WHEN T2.FACME1 = 7 THEN T2.FACTO3 ELSE 0 END) AS JUL,
                    SUM(CASE WHEN T2.FACME1 = 8 THEN T2.FACTO3 ELSE 0 END) AS AGO,
                    SUM(CASE WHEN T2.FACME1 = 9 THEN T2.FACTO3 ELSE 0 END) AS SEP,
                    SUM(CASE WHEN T2.FACME1 = 10 THEN T2.FACTO3 ELSE 0 END) AS OCT,
                    SUM(CASE WHEN T2.FACME1 = 11 THEN T2.FACTO3 ELSE 0 END) AS NOV,
                    SUM(CASE WHEN T2.FACME1 = 12 THEN T2.FACTO3 ELSE 0 END) AS DIC
                    FROM ((SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2,T3.NOMCIA FROM (SELECT
                    CODIGO,CODCIA FROM LBPRDDAT/LO0703 $sqlCiasCerradas) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                    T1.CODCIA=T2.CODCIA INNER JOIN LBPRDDAT/LO0705 AS T3 ON
                    T1.CODCIA=T3.CODCIA INNER JOIN LBPRDDAT/LO0686 AS T4 ON
                    T1.CODCIA=T4.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
                    T2.CODCL1,T2.CODCL2,T3.NOMCIA) UNION ALL (SELECT CODIGO,
                    CODCL1, CODCL2,T2.MAENO4 NOMCIA FROM LBPRDDAT/LO2387 AS T1 INNER JOIN
                    LBPRDDAT/MAEA02 AS T2 ON T1.CODCL1=T2.MAEC19 AND T1.CODCL2=T2.MAENU3 WHERE T1.CODIGO=$agrup)) AS T1
                    INNER JOIN LBPRDDAT/FACAR2 AS T2 ON T1.CODCL1 = T2.FACCI2
                    AND T1.CODCL2 = T2.FACCO5
                    WHERE T2.FACCO4 = 1 AND T2.FACAN1 = ' ' AND T2.FACANO BETWEEN " . ($ano - 5) . " AND $ano
                    GROUP BY T1.CODCL1,T1.CODCL2, T1.NOMCIA,T2.FACANO) $sqlMuebles) AS T
                    GROUP BY FACANO ORDER BY FACANO DESC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['FACANO'] = rtrim(utf8_encode($row['FACANO']));
            $row['NOMCIA'] = "AÑO " . $row['FACANO'];
            $row['ENE'] = rtrim(utf8_encode($row['ENE']));
            $row['FEB'] = rtrim(utf8_encode($row['FEB']));
            $row['MAR'] = rtrim(utf8_encode($row['MAR']));
            $row['ABR'] = rtrim(utf8_encode($row['ABR']));
            $row['MAY'] = rtrim(utf8_encode($row['MAY']));
            $row['JUN'] = rtrim(utf8_encode($row['JUN']));
            $row['JUL'] = rtrim(utf8_encode($row['JUL']));
            $row['AGO'] = rtrim(utf8_encode($row['AGO']));
            $row['SEP'] = rtrim(utf8_encode($row['SEP']));
            $row['OCT'] = rtrim(utf8_encode($row['OCT']));
            $row['NOV'] = rtrim(utf8_encode($row['NOV']));
            $row['DIC'] = rtrim(utf8_encode($row['DIC']));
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
            return ["code" => 500, "sql" => $sql, "message" => "Error de consulta. Verifique los parametros enviados...2"];
        }
    }

    public function listCompara2(string $agrup, string $ano): array
    {
        $sql = "SELECT T2.FACANO,
                SUM(CASE WHEN T2.FACME1 = 1 THEN T2.FACTO3 ELSE 0 END) AS ENE,
                SUM(CASE WHEN T2.FACME1 = 2 THEN T2.FACTO3 ELSE 0 END) AS FEB,
                SUM(CASE WHEN T2.FACME1 = 3 THEN T2.FACTO3 ELSE 0 END) AS MAR,
                SUM(CASE WHEN T2.FACME1 = 4 THEN T2.FACTO3 ELSE 0 END) AS ABR,
                SUM(CASE WHEN T2.FACME1 = 5 THEN T2.FACTO3 ELSE 0 END) AS MAY,
                SUM(CASE WHEN T2.FACME1 = 6 THEN T2.FACTO3 ELSE 0 END) AS JUN,
                SUM(CASE WHEN T2.FACME1 = 7 THEN T2.FACTO3 ELSE 0 END) AS JUL,
                SUM(CASE WHEN T2.FACME1 = 8 THEN T2.FACTO3 ELSE 0 END) AS AGO,
                SUM(CASE WHEN T2.FACME1 = 9 THEN T2.FACTO3 ELSE 0 END) AS SEP,
                SUM(CASE WHEN T2.FACME1 = 10 THEN T2.FACTO3 ELSE 0 END) AS OCT,
                SUM(CASE WHEN T2.FACME1 = 11 THEN T2.FACTO3 ELSE 0 END) AS NOV,
                SUM(CASE WHEN T2.FACME1 = 12 THEN T2.FACTO3 ELSE 0 END) AS DIC
                FROM (SELECT T1.CODCIA,T1.CODCL1,T1.CODCL2,T3.NOMCIA,T4.CODSEC FROM
                LBPRDDAT/LO0419 AS T1 INNER JOIN LBPRDDAT/LO0705 AS T3 ON
                T1.CODCIA=T3.CODCIA INNER JOIN LBPRDDAT/LO0686 AS T4 ON
                T1.CODCIA=T4.CODCIA WHERE T1.CODCIA=$agrup GROUP BY T1.CODCIA,
                T1.CODCL1,T1.CODCL2,T3.NOMCIA,T4.CODSEC ORDER BY T4.CODSEC) AS T1
                INNER JOIN LBPRDDAT/FACAR2 AS T2 ON T1.CODCL1 = T2.FACCI2
                AND T1.CODCL2 = T2.FACCO5
                WHERE T2.FACCO4 = 1 AND T2.FACAN1 = ' ' AND T2.FACANO BETWEEN " . ($ano - 5) . " AND $ano
                GROUP BY T2.FACANO ORDER BY T2.FACANO DESC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['FACANO'] = rtrim(utf8_encode($row['FACANO']));
            $row['NOMCIA'] = "AÑO " . $row['FACANO'];
            $row['ENE'] = rtrim(utf8_encode($row['ENE']));
            $row['FEB'] = rtrim(utf8_encode($row['FEB']));
            $row['MAR'] = rtrim(utf8_encode($row['MAR']));
            $row['ABR'] = rtrim(utf8_encode($row['ABR']));
            $row['MAY'] = rtrim(utf8_encode($row['MAY']));
            $row['JUN'] = rtrim(utf8_encode($row['JUN']));
            $row['JUL'] = rtrim(utf8_encode($row['JUL']));
            $row['AGO'] = rtrim(utf8_encode($row['AGO']));
            $row['SEP'] = rtrim(utf8_encode($row['SEP']));
            $row['OCT'] = rtrim(utf8_encode($row['OCT']));
            $row['NOV'] = rtrim(utf8_encode($row['NOV']));
            $row['DIC'] = rtrim(utf8_encode($row['DIC']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...3"];
        }
    }
    public function listFac1(string $agrup, string $ano): array
    {
        $sqlMuebles = "";
        $sqlCiasCerradas = "";
        switch ($agrup) {
            case '11':
                $sqlCiasCerradas = "UNION ALL SELECT 11 AS CODIGO,CODCIA FROM LBPRDDAT/LO0703
                                  WHERE CODCIA IN (79,50)
                                  GROUP BY CODCIA";
                break;
            case '9':
                $sqlCiasCerradas = "UNION ALL SELECT 9 AS CODIGO,CODCIA FROM LBPRDDAT/LO0703
                WHERE CODCIA IN (20,21,23,24)
                GROUP BY CODCIA";
                break;
            case '15':
                $sqlMuebles = "UNION ALL
                (SELECT 70 AS CODCL1, 17 AS CODCL2,'REP.DOMINICANA (INV.TATI)' AS NOMCIA, 99 AS CODSEC,
                SUM(CASE WHEN MESPRO = 1 THEN TOTAL ELSE 0 END) AS ENE,
                SUM(CASE WHEN MESPRO = 2 THEN TOTAL ELSE 0 END) AS FEB,
                SUM(CASE WHEN MESPRO = 3 THEN TOTAL ELSE 0 END) AS MAR,
                SUM(CASE WHEN MESPRO = 4 THEN TOTAL ELSE 0 END) AS ABR,
                SUM(CASE WHEN MESPRO = 5 THEN TOTAL ELSE 0 END) AS MAY,
                SUM(CASE WHEN MESPRO = 6 THEN TOTAL ELSE 0 END) AS JUN,
                SUM(CASE WHEN MESPRO = 7 THEN TOTAL ELSE 0 END) AS JUL,
                SUM(CASE WHEN MESPRO = 8 THEN TOTAL ELSE 0 END) AS AGO,
                SUM(CASE WHEN MESPRO = 9 THEN TOTAL ELSE 0 END) AS SEP,
                SUM(CASE WHEN MESPRO = 10 THEN TOTAL ELSE 0 END) AS OCT,
                SUM(CASE WHEN MESPRO = 11 THEN TOTAL ELSE 0 END) AS NOV,
                SUM(CASE WHEN MESPRO = 12 THEN TOTAL ELSE 0 END) AS DIC
                FROM LBPRDDAT/LO1814 WHERE CODCIA = 1 AND ESTADO = ' '
                AND ANOPRO = $ano AND CODCL1=70 AND CODCL2=17)";
                break;

        }
        $sql = "(SELECT T1.CODCL1,T1.CODCL2, T1.NOMCIA,T1.CODSEC,
                    SUM(CASE WHEN T2.FACME1 = 1 THEN T2.FACTO3 ELSE 0 END) AS ENE,
                    SUM(CASE WHEN T2.FACME1 = 2 THEN T2.FACTO3 ELSE 0 END) AS FEB,
                    SUM(CASE WHEN T2.FACME1 = 3 THEN T2.FACTO3 ELSE 0 END) AS MAR,
                    SUM(CASE WHEN T2.FACME1 = 4 THEN T2.FACTO3 ELSE 0 END) AS ABR,
                    SUM(CASE WHEN T2.FACME1 = 5 THEN T2.FACTO3 ELSE 0 END) AS MAY,
                    SUM(CASE WHEN T2.FACME1 = 6 THEN T2.FACTO3 ELSE 0 END) AS JUN,
                    SUM(CASE WHEN T2.FACME1 = 7 THEN T2.FACTO3 ELSE 0 END) AS JUL,
                    SUM(CASE WHEN T2.FACME1 = 8 THEN T2.FACTO3 ELSE 0 END) AS AGO,
                    SUM(CASE WHEN T2.FACME1 = 9 THEN T2.FACTO3 ELSE 0 END) AS SEP,
                    SUM(CASE WHEN T2.FACME1 = 10 THEN T2.FACTO3 ELSE 0 END) AS OCT,
                    SUM(CASE WHEN T2.FACME1 = 11 THEN T2.FACTO3 ELSE 0 END) AS NOV,
                    SUM(CASE WHEN T2.FACME1 = 12 THEN T2.FACTO3 ELSE 0 END) AS DIC
                    FROM ((SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2,T3.NOMCIA,T4.CODSEC FROM (SELECT
                    CODIGO,CODCIA FROM LBPRDDAT/LO0703 $sqlCiasCerradas) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                    T1.CODCIA=T2.CODCIA INNER JOIN LBPRDDAT/LO0705 AS T3 ON
                    T1.CODCIA=T3.CODCIA INNER JOIN LBPRDDAT/LO0686 AS T4 ON
                    T1.CODCIA=T4.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
                    T2.CODCL1,T2.CODCL2,T3.NOMCIA,T4.CODSEC ORDER BY T4.CODSEC) UNION ALL (SELECT CODIGO,
                    CODCL1, CODCL2,T2.MAENO4 NOMCIA, 99 AS CODSEC FROM LBPRDDAT/LO2387 AS T1 INNER JOIN
                    LBPRDDAT/MAEA02 AS T2 ON T1.CODCL1=T2.MAEC19 AND T1.CODCL2=T2.MAENU3 WHERE T1.CODIGO=$agrup)) AS T1
                    INNER JOIN LBPRDDAT/FACAR2 AS T2 ON T1.CODCL1 = T2.FACCI2
                    AND T1.CODCL2 = T2.FACCO5
                    WHERE T2.FACCO4 = 1 AND T2.FACAN1 = ' ' AND T2.FACANO=$ano
                    GROUP BY T1.CODCL1,T1.CODCL2, T1.NOMCIA,T1.CODSEC
                    ORDER BY T1.CODSEC) $sqlMuebles";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCL1'] = rtrim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = rtrim(utf8_encode($row['CODCL2']));
            $row['NOMCIA'] = rtrim(utf8_encode($row['NOMCIA']));
            $row['NOMCIA'] = str_replace("E-Com.", "", $row['NOMCIA']);
            $row['NOMCIA'] = str_replace("E-Com", "", $row['NOMCIA']);
            if ($row['NOMCIA'] == " Internet") {
                $row['NOMCIA'] = "Tienda en Línea";
            }
            //$row['NOMCIA']=$row['NOMCIA'].' '.(str_pad($row['CODCL1'],2,"0", STR_PAD_LEFT)).'-'.(str_pad($row['CODCL2'],4,"0", STR_PAD_LEFT));

            $row['ENE'] = rtrim(utf8_encode($row['ENE'])) === '' ? '0' : rtrim(utf8_encode($row['ENE']));
            $row['FEB'] = rtrim(utf8_encode($row['FEB'])) === '' ? '0' : rtrim(utf8_encode($row['FEB']));
            $row['MAR'] = rtrim(utf8_encode($row['MAR'])) === '' ? '0' : rtrim(utf8_encode($row['MAR']));
            $row['ABR'] = rtrim(utf8_encode($row['ABR'])) === '' ? '0' : rtrim(utf8_encode($row['ABR']));
            $row['MAY'] = rtrim(utf8_encode($row['MAY'])) === '' ? '0' : rtrim(utf8_encode($row['MAY']));
            $row['JUN'] = rtrim(utf8_encode($row['JUN'])) === '' ? '0' : rtrim(utf8_encode($row['JUN']));
            $row['JUL'] = rtrim(utf8_encode($row['JUL'])) === '' ? '0' : rtrim(utf8_encode($row['JUL']));
            $row['AGO'] = rtrim(utf8_encode($row['AGO'])) === '' ? '0' : rtrim(utf8_encode($row['AGO']));
            $row['SEP'] = rtrim(utf8_encode($row['SEP'])) === '' ? '0' : rtrim(utf8_encode($row['SEP']));
            $row['OCT'] = rtrim(utf8_encode($row['OCT'])) === '' ? '0' : rtrim(utf8_encode($row['OCT']));
            $row['NOV'] = rtrim(utf8_encode($row['NOV'])) === '' ? '0' : rtrim(utf8_encode($row['NOV']));
            $row['DIC'] = rtrim(utf8_encode($row['DIC'])) === '' ? '0' : rtrim(utf8_encode($row['DIC']));




            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "sql" => $sql, "data" => $arrayResult];
        } else {
            $row = [];
            $row[0]['CODCL1'] = '';
            $row[0]['CODCL2'] = '';
            $row[0]['NOMCIA'] = '';
            $row[0]['ENE'] = '0';
            $row[0]['FEB'] = '0';
            $row[0]['MAR'] = '0';
            $row[0]['ABR'] = '0';
            $row[0]['MAY'] = '0';
            $row[0]['JUN'] = '0';
            $row[0]['JUL'] = '0';
            $row[0]['AGO'] = '0';
            $row[0]['SEP'] = '0';
            $row[0]['OCT'] = '0';
            $row[0]['NOV'] = '0';
            $row[0]['DIC'] = '0';
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "data" => $row, "message" => "Error de consulta. Verifique los parametros enviados...4"];
        }
    }
    public function exportExcel1(string $agrup, string $ano)
    {
        $cia = "";
        $mon = "";
        switch ($agrup) {
            case '11':
                $cia = "LOVABLE E- COMMERCE DIVISION S.A.";
                $mon = "LEMPIRAS";
                break;
            case '9':
                $cia = "MODA INTIMA S.A.";
                $mon = "LEMPIRAS";
                break;
            case '10':
                $cia = "TIENDAS LOVABLE GUATEMALA";
                $mon = "DÓLARES";
                break;
            case '12':
                $cia = "TIENDAS LOVABLE EL SALVADOR";
                $mon = "DÓLARES";
                break;
            case '13':
                $cia = "TIENDAS LOVABLE COSTA RICA";
                $mon = "DÓLARES";
                break;
            case '16':
                $cia = "TIENDAS LOVABLE NICARAGUA";
                $mon = "DÓLARES";
                break;
            case '15':
                $cia = "REPÚBLICA DOMINICANA";
                $mon = "DÓLARES";
                break;
            default:
                $cia = "LOVABLE E- COMMERCE DIVISION S.A.";
                $mon = "LEMPIRAS";
                break;
        }
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $columnaInicial = 2;
        $sheet->setCellValue('A2', 'TIENDAS');
        $sheet->mergeCells('A2:A4');
        $sheet->getStyle('A2:A4')->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFFF00',
                ],
            ],
            'font' => [
                'name' => 'Century Gothic',
                'size' => 20,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_BLACK,
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                ],
            ],
        ]);
        $sheet->setCellValue('B2', 'FACTURACIÓN ' . $cia . ' AÑO ' . $ano . '');
        $sheet->mergeCells('B2:O2');
        $sheet->getStyle('B2:O2')->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFFFFF',
                ],
            ],
            'font' => [
                'name' => 'Arial Black',
                'size' => 16,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_BLACK,
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                ],
            ],
        ]);
        $sheet->setCellValue('B3', 'EXPRESADO EN ' . $mon . '');
        $sheet->mergeCells('B3:O3');
        $sheet->getStyle('B3:O3')->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFFFFF',
                ],
            ],
            'font' => [
                'name' => 'Arial Black',
                'size' => 11,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_BLACK,
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                ],
            ],
        ]);
        $meses = ['ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'];

        $column = 'B';
        foreach ($meses as $mes) {
            $sheet->setCellValue($column . '4', $mes);
            $sheet->getStyle($column . '4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($column . '4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($column . '4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('DDDDDD');
            $sheet->getStyle($column . '4')->getFont()->setName('Century Gothic')->setSize(12)->setBold(true)->getColor()->setARGB('FF00008B');
            $sheet->getStyle($column . '4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM);
            $column++;
        }
        $sheet->setCellValue('N4', 'TOTAL A DIC.');
        $sheet->getStyle('N4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('N4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('N4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF');
        $sheet->getStyle('N4')->getFont()->setName('Estencil')->setSize(12)->setBold(true)->getColor()->setARGB(Color::COLOR_BLACK);
        $sheet->getStyle('N4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM);
        $sheet->setCellValue('O4', 'PROM. MENSUAL');
        $sheet->getStyle('O4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('O4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('O4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFD199');
        $sheet->getStyle('O4')->getFont()->setName('Century Gothic')->setSize(12)->setBold(true)->getColor()->setARGB('FF00008B');
        $sheet->getStyle('O4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM);

        $currentYear = date('Y');
        $currentMonth = date('m');
        $monthProm = 0;
        if (intval($currentYear) == intval($ano)) {
            $monthProm = intval($currentMonth);
        } else {
            $monthProm = 12;
        }
        $mesesTotal = [];
        for ($i = 0; $i < 12; $i++) {
            $mesesTotal[$i] = 0;
        }
        $totalCias = 0;
        $totalProm = 0;
        $response = $this->listFac1($agrup, $ano);
        $data = $response['data'];
        $row = 5;
        $styleValues = [
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_RIGHT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FBFFCC',
                ],
            ],
            'font' => [
                'name' => 'Cambria',
                'size' => 11,
                'bold' => true,
                'color' => [
                    'argb' => 'FF00008B',
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
            'numberFormat' => [
                'formatCode' => \PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
            ],
        ];
        foreach ($data as $item) {
            // CIAS
            $sheet->setCellValue('A' . $row, $item['CODCL1'] . "-" . $item['CODCL2'] . " " . strtoupper($item['NOMCIA']));
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle('A' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('A' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FBFFCC');
            $sheet->getStyle('A' . $row)->getFont()->setName('Arial Black')->setSize(10)->setBold(true)->getColor()->setARGB('FF00008B');
            $sheet->getStyle('A' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

            // VALUES
            $totalCia = 0;
            $mesesColumns = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M'];
            $mesesValues = [
                $item['ENE'],
                $item['FEB'],
                $item['MAR'],
                $item['ABR'],
                $item['MAY'],
                $item['JUN'],
                $item['JUL'],
                $item['AGO'],
                $item['SEP'],
                $item['OCT'],
                $item['NOV'],
                $item['DIC']
            ];

            foreach ($mesesColumns as $index => $column) {
                $value = floatval($mesesValues[$index]);
                $sheet->setCellValue($column . $row, $value != 0 ? $value : '');
                $mesesTotal[$index] += $value;
            }

            $sheet->getStyle('B' . $row . ':M' . $row)->applyFromArray($styleValues);

            $totalCia = array_sum($mesesValues);
            $sheet->setCellValue('N' . $row, $totalCia != 0 ? $totalCia : '');
            $sheet->getStyle('N' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('N' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('N' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF');
            $sheet->getStyle('N' . $row)->getFont()->setName('Cambria')->setSize(11)->setBold(true)->getColor()->setARGB('FF00008B');
            $sheet->getStyle('N' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle('N' . $row)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

            $promedio = $monthProm != 0 ? $totalCia / $monthProm : 0;
            $sheet->setCellValue('O' . $row, $promedio != 0 ? $promedio : '');
            $sheet->getStyle('O' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('O' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle('O' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFE0CC');
            $sheet->getStyle('O' . $row)->getFont()->setName('Cambria')->setSize(11)->setBold(true)->getColor()->setARGB('FF00008B');
            $sheet->getStyle('O' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $sheet->getStyle('O' . $row)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

            $totalCias += $totalCia;
            $totalProm += $promedio;
            $row++;
        }

        $sheet->setCellValue('A' . $row, 'TOTALES');
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('A' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('B4CDB5');
        $sheet->getStyle('A' . $row)->getFont()->setName('Century Gothic')->setSize(14)->setBold(true)->getColor()->setARGB('00000000');
        $sheet->getStyle('A' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM);

        // $mesesTotal
        $columnsTotal = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M'];
        for ($i = 0; $i < count($columnsTotal); $i++) {
            $sheet->setCellValue($columnsTotal[$i] . $row, $mesesTotal[$i] != 0 ? $mesesTotal[$i] : '');
            $sheet->getStyle($columnsTotal[$i] . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle($columnsTotal[$i] . $row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($columnsTotal[$i] . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('B4CDB5');
            $sheet->getStyle($columnsTotal[$i] . $row)->getFont()->setName('Cambria')->setSize(11)->setBold(true)->getColor()->setARGB('00000000');
            $sheet->getStyle($columnsTotal[$i] . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM);
            $sheet->getStyle($columnsTotal[$i] . $row)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
        }

        $sheet->setCellValue('N' . $row, $totalCias != 0 ? $totalCias : '');
        $sheet->getStyle('N' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('N' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('N' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF');
        $sheet->getStyle('N' . $row)->getFont()->setName('Cambria')->setSize(11)->setBold(true)->getColor()->setARGB('FF00008B');
        $sheet->getStyle('N' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM);
        $sheet->getStyle('N' . $row)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

        $sheet->setCellValue('O' . $row, $totalProm != 0 ? $totalProm : '');
        $sheet->getStyle('O' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getStyle('O' . $row)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('O' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFE0CC');
        $sheet->getStyle('O' . $row)->getFont()->setName('Cambria')->setSize(11)->setBold(true)->getColor()->setARGB('FF00008B');
        $sheet->getStyle('O' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM);
        $sheet->getStyle('O' . $row)->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

        $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O'];
        foreach ($columns as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Reporte-facturacion.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    private function listFac2(string $agrup, string $ano): array
    {
        $arrayResult = [];
        //FACTURACION
        $sqlMuebles = "";
        $sqlCiasCerradas = "";
        switch ($agrup) {
            case '11':
                $sqlCiasCerradas = "UNION ALL SELECT 11 AS CODIGO,CODCIA FROM LBPRDDAT/LO0703
                                      WHERE CODCIA IN (79,50)
                                      GROUP BY CODCIA";
                break;
            case '9':
                $sqlCiasCerradas = "UNION ALL SELECT 9 AS CODIGO,CODCIA FROM LBPRDDAT/LO0703
                    WHERE CODCIA IN (20,21,23,24)
                    GROUP BY CODCIA";
                break;
            case '15':
                $sqlMuebles = "UNION ALL
                    (SELECT
                    SUM(CASE WHEN MESPRO = 1 THEN TOTAL ELSE 0 END) AS ENE,
                    SUM(CASE WHEN MESPRO = 2 THEN TOTAL ELSE 0 END) AS FEB,
                    SUM(CASE WHEN MESPRO = 3 THEN TOTAL ELSE 0 END) AS MAR,
                    SUM(CASE WHEN MESPRO = 4 THEN TOTAL ELSE 0 END) AS ABR,
                    SUM(CASE WHEN MESPRO = 5 THEN TOTAL ELSE 0 END) AS MAY,
                    SUM(CASE WHEN MESPRO = 6 THEN TOTAL ELSE 0 END) AS JUN,
                    SUM(CASE WHEN MESPRO = 7 THEN TOTAL ELSE 0 END) AS JUL,
                    SUM(CASE WHEN MESPRO = 8 THEN TOTAL ELSE 0 END) AS AGO,
                    SUM(CASE WHEN MESPRO = 9 THEN TOTAL ELSE 0 END) AS SEP,
                    SUM(CASE WHEN MESPRO = 10 THEN TOTAL ELSE 0 END) AS OCT,
                    SUM(CASE WHEN MESPRO = 11 THEN TOTAL ELSE 0 END) AS NOV,
                    SUM(CASE WHEN MESPRO = 12 THEN TOTAL ELSE 0 END) AS DIC
                    FROM LBPRDDAT/LO1814 WHERE CODCIA = 1 AND ESTADO = ' '
                    AND ANOPRO = $ano AND CODCL1=70 AND CODCL2=17)";
                break;

        }
        $sqlFacturacion = "SELECT COALESCE(SUM(ENE),0) ENE, COALESCE(SUM(FEB),0) FEB,COALESCE(SUM(MAR),0) MAR,
                                COALESCE(SUM(ABR),0) ABR,COALESCE(SUM(MAY),0) MAY, COALESCE(SUM(JUN),0) JUN, COALESCE(SUM(JUL),0) JUL, COALESCE(SUM(AGO),0) AGO,
                                COALESCE(SUM(SEP),0) SEP, COALESCE(SUM(OCT),0) OCT,COALESCE(SUM(NOV),0) NOV,COALESCE(SUM(DIC),0) DIC
                                FROM ((SELECT SUM(CASE WHEN T2.FACME1 = 1 THEN T2.FACTO3 ELSE 0 END) AS ENE,
                                SUM(CASE WHEN T2.FACME1 = 2 THEN T2.FACTO3 ELSE 0 END) AS FEB,
                                SUM(CASE WHEN T2.FACME1 = 3 THEN T2.FACTO3 ELSE 0 END) AS MAR,
                                SUM(CASE WHEN T2.FACME1 = 4 THEN T2.FACTO3 ELSE 0 END) AS ABR,
                                SUM(CASE WHEN T2.FACME1 = 5 THEN T2.FACTO3 ELSE 0 END) AS MAY,
                                SUM(CASE WHEN T2.FACME1 = 6 THEN T2.FACTO3 ELSE 0 END) AS JUN,
                                SUM(CASE WHEN T2.FACME1 = 7 THEN T2.FACTO3 ELSE 0 END) AS JUL,
                                SUM(CASE WHEN T2.FACME1 = 8 THEN T2.FACTO3 ELSE 0 END) AS AGO,
                                SUM(CASE WHEN T2.FACME1 = 9 THEN T2.FACTO3 ELSE 0 END) AS SEP,
                                SUM(CASE WHEN T2.FACME1 = 10 THEN T2.FACTO3 ELSE 0 END) AS OCT,
                                SUM(CASE WHEN T2.FACME1 = 11 THEN T2.FACTO3 ELSE 0 END) AS NOV,
                                SUM(CASE WHEN T2.FACME1 = 12 THEN T2.FACTO3 ELSE 0 END) AS DIC
                                FROM (SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT
                                CODIGO,CODCIA FROM LBPRDDAT/LO0703  $sqlCiasCerradas) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                                T1.CODCIA=T2.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
                                T2.CODCL1,T2.CODCL2 UNION ALL (SELECT CODIGO,
                                CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
                                INNER JOIN LBPRDDAT/FACAR2 AS T2 ON T1.CODCL1 = T2.FACCI2
                                AND T1.CODCL2 = T2.FACCO5
                                WHERE T2.FACCO4 = 1 AND T2.FACAN1 = ' ' AND T2.FACANO=$ano)
                                $sqlMuebles) AS T";

        $resultFacturacion = odbc_exec($this->db->getConnection(), $sqlFacturacion);
        $facturacion = [];
        $i = 0;
        while ($row = odbc_fetch_array($resultFacturacion)) {
            $row['ENE'] = rtrim(utf8_encode($row['ENE']));
            $row['FEB'] = rtrim(utf8_encode($row['FEB']));
            $row['MAR'] = rtrim(utf8_encode($row['MAR']));
            $row['ABR'] = rtrim(utf8_encode($row['ABR']));
            $row['MAY'] = rtrim(utf8_encode($row['MAY']));
            $row['JUN'] = rtrim(utf8_encode($row['JUN']));
            $row['JUL'] = rtrim(utf8_encode($row['JUL']));
            $row['AGO'] = rtrim(utf8_encode($row['AGO']));
            $row['SEP'] = rtrim(utf8_encode($row['SEP']));
            $row['OCT'] = rtrim(utf8_encode($row['OCT']));
            $row['NOV'] = rtrim(utf8_encode($row['NOV']));
            $row['DIC'] = rtrim(utf8_encode($row['DIC']));
            $facturacion[$i] = $row;
            $i++;
        }
        $facturacion = $facturacion[0];
        //RETENCIONES
        $sqlRetenciones = "SELECT COALESCE(SUM(ENE),0) ENE, COALESCE(SUM(FEB),0) FEB,COALESCE(SUM(MAR),0) MAR,
                        COALESCE(SUM(ABR),0) ABR,COALESCE(SUM(MAY),0) MAY, COALESCE(SUM(JUN),0) JUN, COALESCE(SUM(JUL),0) JUL, COALESCE(SUM(AGO),0) AGO,
                        COALESCE(SUM(SEP),0) SEP, COALESCE(SUM(OCT),0) OCT,COALESCE(SUM(NOV),0) NOV,COALESCE(SUM(DIC),0) DIC
                        FROM (SELECT SUM(CASE WHEN T2.TRAN20 = 1 THEN T2.TRAVA1 ELSE 0 END) AS ENE,
                        SUM(CASE WHEN T2.TRAN20 = 2 THEN T2.TRAVA1 ELSE 0 END) AS FEB,
                        SUM(CASE WHEN T2.TRAN20 = 3 THEN T2.TRAVA1 ELSE 0 END) AS MAR,
                        SUM(CASE WHEN T2.TRAN20 = 4 THEN T2.TRAVA1 ELSE 0 END) AS ABR,
                        SUM(CASE WHEN T2.TRAN20 = 5 THEN T2.TRAVA1 ELSE 0 END) AS MAY,
                        SUM(CASE WHEN T2.TRAN20 = 6 THEN T2.TRAVA1 ELSE 0 END) AS JUN,
                        SUM(CASE WHEN T2.TRAN20 = 7 THEN T2.TRAVA1 ELSE 0 END) AS JUL,
                        SUM(CASE WHEN T2.TRAN20 = 8 THEN T2.TRAVA1 ELSE 0 END) AS AGO,
                        SUM(CASE WHEN T2.TRAN20 = 9 THEN T2.TRAVA1 ELSE 0 END) AS SEP,

                        SUM(CASE WHEN T2.TRAN20 = 10 THEN T2.TRAVA1 ELSE 0 END) AS OCT,
                        SUM(CASE WHEN T2.TRAN20 = 11 THEN T2.TRAVA1 ELSE 0 END) AS NOV,
                        SUM(CASE WHEN T2.TRAN20 = 12 THEN T2.TRAVA1 ELSE 0 END) AS DIC
                        FROM (SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT
                        CODIGO,CODCIA FROM LBPRDDAT/LO0703 $sqlCiasCerradas) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                        T1.CODCIA=T2.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
                        T2.CODCL1,T2.CODCL2 UNION ALL (SELECT CODIGO,
                        CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
                        INNER JOIN LBPRDDAT/TRAAR4 AS T2 ON T1.CODCL1 = T2.TRACI8
                        AND T1.CODCL2 = T2.TRAC45
                        WHERE T2.TRACO7 = 1 AND TRAT12 IN ('RB') AND T2.TRAAN6=$ano
                        AND T2.TRACO7=1) AS T";
        $resultRetenciones = odbc_exec($this->db->getConnection(), $sqlRetenciones);
        $retenciones = [];
        $i = 0;
        while ($row = odbc_fetch_array($resultRetenciones)) {
            $row['ENE'] = rtrim(utf8_encode($row['ENE']));
            $row['FEB'] = rtrim(utf8_encode($row['FEB']));
            $row['MAR'] = rtrim(utf8_encode($row['MAR']));
            $row['ABR'] = rtrim(utf8_encode($row['ABR']));
            $row['MAY'] = rtrim(utf8_encode($row['MAY']));
            $row['JUN'] = rtrim(utf8_encode($row['JUN']));
            $row['JUL'] = rtrim(utf8_encode($row['JUL']));
            $row['AGO'] = rtrim(utf8_encode($row['AGO']));
            $row['SEP'] = rtrim(utf8_encode($row['SEP']));
            $row['OCT'] = rtrim(utf8_encode($row['OCT']));
            $row['NOV'] = rtrim(utf8_encode($row['NOV']));
            $row['DIC'] = rtrim(utf8_encode($row['DIC']));
            $retenciones[$i] = $row;
            $i++;
        }
        $retenciones = $retenciones[0];
        //NOTAS DE DEBITO
        $sqlDebitos = "SELECT COALESCE(SUM(ENE),0) ENE, COALESCE(SUM(FEB),0) FEB,COALESCE(SUM(MAR),0) MAR,
                        COALESCE(SUM(ABR),0) ABR,COALESCE(SUM(MAY),0) MAY, COALESCE(SUM(JUN),0) JUN, COALESCE(SUM(JUL),0) JUL, COALESCE(SUM(AGO),0) AGO,
                        COALESCE(SUM(SEP),0) SEP, COALESCE(SUM(OCT),0) OCT,COALESCE(SUM(NOV),0) NOV,COALESCE(SUM(DIC),0) DIC
                        FROM (SELECT  SUM(CASE WHEN T2.SALFE1 LIKE '%01$ano' THEN T2.SALVLR ELSE 0 END) AS ENE,
                        SUM(CASE WHEN T2.SALFE1 LIKE '%02$ano' THEN T2.SALVLR ELSE 0 END) AS FEB,
                        SUM(CASE WHEN T2.SALFE1 LIKE '%03$ano' THEN T2.SALVLR ELSE 0 END) AS MAR,
                        SUM(CASE WHEN T2.SALFE1 LIKE '%04$ano' THEN T2.SALVLR ELSE 0 END) AS ABR,
                        SUM(CASE WHEN T2.SALFE1 LIKE '%05$ano' THEN T2.SALVLR ELSE 0 END) AS MAY,

                        SUM(CASE WHEN T2.SALFE1 LIKE '%06$ano' THEN T2.SALVLR ELSE 0 END) AS JUN,
                        SUM(CASE WHEN T2.SALFE1 LIKE '%07$ano' THEN T2.SALVLR ELSE 0 END) AS JUL,
                        SUM(CASE WHEN T2.SALFE1 LIKE '%08$ano' THEN T2.SALVLR ELSE 0 END) AS AGO,
                        SUM(CASE WHEN T2.SALFE1 LIKE '%09$ano' THEN T2.SALVLR ELSE 0 END) AS SEP,
                        SUM(CASE WHEN T2.SALFE1 LIKE '%10$ano' THEN T2.SALVLR ELSE 0 END) AS OCT,
                        SUM(CASE WHEN T2.SALFE1 LIKE '%11$ano' THEN T2.SALVLR ELSE 0 END) AS NOV,
                        SUM(CASE WHEN T2.SALFE1 LIKE '%12$ano' THEN T2.SALVLR ELSE 0 END) AS DIC
                        FROM (SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT
                        CODIGO,CODCIA FROM LBPRDDAT/LO0703 $sqlCiasCerradas) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                        T1.CODCIA=T2.CODCIA WHERE T1.CODIGO=$agrup  GROUP BY T1.CODIGO,
                        T2.CODCL1,T2.CODCL2 UNION ALL (SELECT CODIGO,
                        CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
                        INNER JOIN LBPRDDAT/SALAR2 AS T2
                        ON T1.CODCL1 = T2.SALCIU AND T1.CODCL2 = T2.SALNOC
                        AND SALTI2 IN('ND') WHERE T2.SALCO2 = 1 AND
                        T2.SALFE1 LIKE '%$ano')";
        $resultDebitos = odbc_exec($this->db->getConnection(), $sqlDebitos);
        $debitos = [];
        $i = 0;
        while ($row = odbc_fetch_array($resultDebitos)) {
            $row['ENE'] = rtrim(utf8_encode($row['ENE']));
            $row['FEB'] = rtrim(utf8_encode($row['FEB']));
            $row['MAR'] = rtrim(utf8_encode($row['MAR']));
            $row['ABR'] = rtrim(utf8_encode($row['ABR']));
            $row['MAY'] = rtrim(utf8_encode($row['MAY']));
            $row['JUN'] = rtrim(utf8_encode($row['JUN']));
            $row['JUL'] = rtrim(utf8_encode($row['JUL']));
            $row['AGO'] = rtrim(utf8_encode($row['AGO']));
            $row['SEP'] = rtrim(utf8_encode($row['SEP']));
            $row['OCT'] = rtrim(utf8_encode($row['OCT']));
            $row['NOV'] = rtrim(utf8_encode($row['NOV']));
            $row['DIC'] = rtrim(utf8_encode($row['DIC']));
            $debitos[$i] = $row;
            $i++;
        }
        $debitos = $debitos[0];
        //ABONOS A CXP
        $sqlAbonos = "SELECT COALESCE(SUM(ENE),0) ENE, COALESCE(SUM(FEB),0) FEB,COALESCE(SUM(MAR),0) MAR,
                        COALESCE(SUM(ABR),0) ABR,COALESCE(SUM(MAY),0) MAY, COALESCE(SUM(JUN),0) JUN, COALESCE(SUM(JUL),0) JUL, COALESCE(SUM(AGO),0) AGO,
                        COALESCE(SUM(SEP),0) SEP, COALESCE(SUM(OCT),0) OCT,COALESCE(SUM(NOV),0) NOV,COALESCE(SUM(DIC),0) DIC
                        FROM (SELECT SUM(CASE WHEN T2.TRAN20 = 1 THEN T2.TRAVA1 ELSE 0 END) AS ENE,
                        SUM(CASE WHEN T2.TRAN20 = 2 THEN T2.TRAVA1 ELSE 0 END) AS FEB,
                        SUM(CASE WHEN T2.TRAN20 = 3 THEN T2.TRAVA1 ELSE 0 END) AS MAR,
                        SUM(CASE WHEN T2.TRAN20 = 4 THEN T2.TRAVA1 ELSE 0 END) AS ABR,
                        SUM(CASE WHEN T2.TRAN20 = 5 THEN T2.TRAVA1 ELSE 0 END) AS MAY,
                        SUM(CASE WHEN T2.TRAN20 = 6 THEN T2.TRAVA1 ELSE 0 END) AS JUN,
                        SUM(CASE WHEN T2.TRAN20 = 7 THEN T2.TRAVA1 ELSE 0 END) AS JUL,
                        SUM(CASE WHEN T2.TRAN20 = 8 THEN T2.TRAVA1 ELSE 0 END) AS AGO,
                        SUM(CASE WHEN T2.TRAN20 = 9 THEN T2.TRAVA1 ELSE 0 END) AS SEP,

                        SUM(CASE WHEN T2.TRAN20 = 10 THEN T2.TRAVA1 ELSE 0 END) AS OCT,
                        SUM(CASE WHEN T2.TRAN20 = 11 THEN T2.TRAVA1 ELSE 0 END) AS NOV,
                        SUM(CASE WHEN T2.TRAN20 = 12 THEN T2.TRAVA1 ELSE 0 END) AS DIC
                        FROM (SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT
                        CODIGO,CODCIA FROM LBPRDDAT/LO0703 $sqlCiasCerradas) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                        T1.CODCIA=T2.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
                        T2.CODCL1,T2.CODCL2 UNION ALL (SELECT CODIGO,
                        CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
                        INNER JOIN LBPRDDAT/TRAAR4 AS T2 ON T1.CODCL1 = T2.TRACI8
                        AND T1.CODCL2 = T2.TRAC45
                        WHERE T2.TRACO7 = 1 AND TRAT12 IN(SELECT CODDOC FROM LBPRDDAT/LO2388 WHERE CODIGO=$agrup) AND T2.TRAAN6=$ano
                        AND T2.TRACO7=1) AS T";
        $resultAbonos = odbc_exec($this->db->getConnection(), $sqlAbonos);
        $abonos = [];
        $i = 0;
        while ($row = odbc_fetch_array($resultAbonos)) {
            $row['ENE'] = rtrim(utf8_encode($row['ENE']));
            $row['FEB'] = rtrim(utf8_encode($row['FEB']));
            $row['MAR'] = rtrim(utf8_encode($row['MAR']));
            $row['ABR'] = rtrim(utf8_encode($row['ABR']));
            $row['MAY'] = rtrim(utf8_encode($row['MAY']));
            $row['JUN'] = rtrim(utf8_encode($row['JUN']));
            $row['JUL'] = rtrim(utf8_encode($row['JUL']));
            $row['AGO'] = rtrim(utf8_encode($row['AGO']));
            $row['SEP'] = rtrim(utf8_encode($row['SEP']));
            $row['OCT'] = rtrim(utf8_encode($row['OCT']));
            $row['NOV'] = rtrim(utf8_encode($row['NOV']));
            $row['DIC'] = rtrim(utf8_encode($row['DIC']));
            $abonos[$i] = $row;
            $i++;
        }
        $abonos = $abonos[0];
        //NOTAS DE CREDITO
        $sqlCredito = "SELECT COALESCE(SUM(ENE),0) ENE, COALESCE(SUM(FEB),0) FEB,COALESCE(SUM(MAR),0) MAR,
                        COALESCE(SUM(ABR),0) ABR,COALESCE(SUM(MAY),0) MAY, COALESCE(SUM(JUN),0) JUN, COALESCE(SUM(JUL),0) JUL, COALESCE(SUM(AGO),0) AGO,
                        COALESCE(SUM(SEP),0) SEP, COALESCE(SUM(OCT),0) OCT,COALESCE(SUM(NOV),0) NOV,COALESCE(SUM(DIC),0) DIC
                        FROM (SELECT SUM(CASE WHEN T2.TRAN20 = 1 THEN T2.TRAVA1 ELSE 0 END) AS ENE,
                        SUM(CASE WHEN T2.TRAN20 = 2 THEN T2.TRAVA1 ELSE 0 END) AS FEB,
                        SUM(CASE WHEN T2.TRAN20 = 3 THEN T2.TRAVA1 ELSE 0 END) AS MAR,
                        SUM(CASE WHEN T2.TRAN20 = 4 THEN T2.TRAVA1 ELSE 0 END) AS ABR,
                        SUM(CASE WHEN T2.TRAN20 = 5 THEN T2.TRAVA1 ELSE 0 END) AS MAY,
                        SUM(CASE WHEN T2.TRAN20 = 6 THEN T2.TRAVA1 ELSE 0 END) AS JUN,
                        SUM(CASE WHEN T2.TRAN20 = 7 THEN T2.TRAVA1 ELSE 0 END) AS JUL,
                        SUM(CASE WHEN T2.TRAN20 = 8 THEN T2.TRAVA1 ELSE 0 END) AS AGO,
                        SUM(CASE WHEN T2.TRAN20 = 9 THEN T2.TRAVA1 ELSE 0 END) AS SEP,

                        SUM(CASE WHEN T2.TRAN20 = 10 THEN T2.TRAVA1 ELSE 0 END) AS OCT,
                        SUM(CASE WHEN T2.TRAN20 = 11 THEN T2.TRAVA1 ELSE 0 END) AS NOV,
                        SUM(CASE WHEN T2.TRAN20 = 12 THEN T2.TRAVA1 ELSE 0 END) AS DIC
                        FROM (SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT
                        CODIGO,CODCIA FROM LBPRDDAT/LO0703 $sqlCiasCerradas) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                        T1.CODCIA=T2.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
                        T2.CODCL1,T2.CODCL2 UNION ALL (SELECT CODIGO,
                        CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
                        INNER JOIN LBPRDDAT/TRAAR4 AS T2 ON T1.CODCL1 = T2.TRACI8
                        AND T1.CODCL2 = T2.TRAC45
                        WHERE T2.TRACO7 = 1 AND TRAT12 IN ('NC','CI') AND T2.TRAAN6=$ano
                        AND T2.TRACO7=1) AS T";
        $resultCredito = odbc_exec($this->db->getConnection(), $sqlCredito);
        $credito = [];
        $i = 0;
        while ($row = odbc_fetch_array($resultCredito)) {
            $row['ENE'] = rtrim(utf8_encode($row['ENE']));
            $row['FEB'] = rtrim(utf8_encode($row['FEB']));
            $row['MAR'] = rtrim(utf8_encode($row['MAR']));
            $row['ABR'] = rtrim(utf8_encode($row['ABR']));
            $row['MAY'] = rtrim(utf8_encode($row['MAY']));
            $row['JUN'] = rtrim(utf8_encode($row['JUN']));
            $row['JUL'] = rtrim(utf8_encode($row['JUL']));
            $row['AGO'] = rtrim(utf8_encode($row['AGO']));
            $row['SEP'] = rtrim(utf8_encode($row['SEP']));
            $row['OCT'] = rtrim(utf8_encode($row['OCT']));
            $row['NOV'] = rtrim(utf8_encode($row['NOV']));
            $row['DIC'] = rtrim(utf8_encode($row['DIC']));
            $credito[$i] = $row;
            $i++;
        }
        $credito = $credito[0];
        //SALDOS CXP
        $sqlSaldos = "SELECT COALESCE(SUM(T2.SALS82),0) SALDO  FROM (
                SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT CODIGO,CODCIA FROM
                LBPRDDAT/LO0703 $sqlCiasCerradas)
                AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON T1.CODCIA=T2.CODCIA
                WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,T2.CODCL1,T2.CODCL2
                UNION ALL
                (SELECT CODIGO, CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
                INNER JOIN LBPRDDAT/SALA16 AS T2
                ON T1.CODCL1=T2.SALC90 AND T1.CODCL2=T2.SALN01
                WHERE T2.SALC89 = 1 AND T2.SALAN9=$ano AND T2.SALME1=1";

        $resultSaldos = odbc_exec($this->db->getConnection(), $sqlSaldos);
        $saldos = 0;
        while ($row = odbc_fetch_array($resultSaldos)) {
            $saldos = rtrim(utf8_encode($row['SALDO']));
        }

        if ($saldos == 0) {
            $sqlSaldos = "SELECT VALORD FROM LBPRDDAT/LO2454 WHERE CODIGO=$agrup AND ANOPRO=" . ($ano - 1) . "";
            $resultSaldos = odbc_exec($this->db->getConnection(), $sqlSaldos);
            while ($row = odbc_fetch_array($resultSaldos)) {
                $saldos = rtrim(utf8_encode($row['VALORD']));
            }
        }
        $arrayResult["SALDO"] = $saldos;
        $key = ["ENE", "FEB", "MAR", "ABR", "MAY", "JUN", "JUL", "AGO", "SEP", "OCT", "NOV", "DIC"];
        $meses = ["ENERO", "FEBRERO", "MARZO", "ABRIL", "MAYO", "JUNIO", "JULIO", "AGOSTO", "SEPTIEMBRE", "OCTUBRE", "NOVIEMBRE", "DICIEMBRE"];
        $saldo = $saldos;
        $currentYear = intval(date('Y'));
        $currentMonth = intval(date('m'));
        for ($i = 0; $i < count($key); $i++) {
            if (intval($ano) === $currentYear && intval($i + 1) > $currentMonth) {
                $saldo = 0;
            } else {
                $saldo = str_replace(",", "", number_format(floatval($saldo) + floatval($facturacion[$key[$i]]) - floatval($retenciones[$key[$i]]) + floatval($debitos[$key[$i]]) - floatval($abonos[$key[$i]]) - floatval($credito[$key[$i]]), 2));
            }
            $arrayResult[$key[$i]] = [$meses[$i], $facturacion[$key[$i]], $retenciones[$key[$i]], $debitos[$key[$i]], $abonos[$key[$i]], $credito[$key[$i]], $saldo];
        }

        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult, "sql" => $sqlDebitos];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...5"];
        }
    }
    public function exportExcel2(string $agrup, string $ano)
    {
        $cia = "";
        $mon = "";
        switch ($agrup) {
            case '11':
                $cia = "LOVABLE E- COMMERCE DIVISION S.A.";
                $mon = "LEMPIRAS";
                break;
            case '9':
                $cia = "MODA INTIMA S.A.";
                $mon = "LEMPIRAS";
                break;
            case '10':
                $cia = "TIENDAS LOVABLE GUATEMALA";
                $mon = "DÓLARES";
                break;
            case '12':
                $cia = "TIENDAS LOVABLE EL SALVADOR";
                $mon = "DÓLARES";
                break;
            case '13':
                $cia = "TIENDAS LOVABLE COSTA RICA";
                $mon = "DÓLARES";
                break;
            case '16':
                $cia = "TIENDAS LOVABLE NICARAGUA";
                $mon = "DÓLARES";
                break;
            case '15':
                $cia = "REPÚBLICA DOMINICANA";
                $mon = "DÓLARES";
                break;
            default:
                $cia = "LOVABLE E- COMMERCE DIVISION S.A.";
                $mon = "LEMPIRAS";
                break;
        }
        $response = $this->listFac2($agrup, $ano);
        $arrayResult = $response["data"];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $columnaInicial = 2;
        $sheet->setCellValue('B2', $cia . ' AÑO ' . $ano);
        $sheet->mergeCells('B2:H2');
        $sheet->getStyle('B2:H2')->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'FFFF00',
                ],
            ],
            'font' => [
                'name' => 'Century Gothic',
                'size' => 20,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_BLACK,
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                ],
            ],
        ]);
        $sheet->setCellValue('B3', 'SALDO INICIAL "CUENTAS POR COBRAR" A LOVABLE DE HONDURAS');
        $sheet->mergeCells('B3:F3');
        $sheet->getStyle('B3:F3')->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => '8fc771',
                ],
            ],
            'font' => [
                'name' => 'Arial Black',
                'size' => 10,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_BLACK,
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                ],
            ],
        ]);
        $sheet->setCellValue('G3', $arrayResult["SALDO"]);
        $sheet->mergeCells('G3:H3');
        $sheet->getStyle('G3:H3')->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'argb' => 'd78b24',
                ],
            ],
            'font' => [
                'name' => 'Arial Black',
                'size' => 11,
                'bold' => true,
                'color' => [
                    'argb' => Color::COLOR_BLACK,
                ],
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                ],
            ],
        ]);
        $encabezados = ['MES', 'COMPRAS CONSOLIDADAS', 'RETENCIONES', 'NOTA DE DÉBITO', 'ABONO A CUENTAS POR COBRAR', 'NOTA DE CRÉDITO', 'SALDO CUENTAS POR COBRAR'];
        $column = 'B';
        foreach ($encabezados as $enca) {
            $sheet->setCellValue($column . '4', $enca);
            $sheet->getStyle($column . '4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($column . '4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            if ($enca == "COMPRAS CONSOLIDADAS") {
                $sheet->getStyle($column . '4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('d3ecc1');
                $sheet->getStyle($column . '4')->getFont()->setName('Century Gothic')->setSize(10)->setBold(true)->getColor()->setARGB('FF00008B');
            } else {
                $sheet->getStyle($column . '4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('DDDDDD');
                $sheet->getStyle($column . '4')->getFont()->setName('Century Gothic')->setSize(10)->setBold(true)->getColor()->setARGB('1e1e1e');
            }
            $sheet->getStyle($column . '4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM);
            $column++;
        }

        $meses = ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];
        $totales = array('TOTALES', 0, 0, 0, 0, 0, 0);
        $lineRow = 5;
        foreach ($meses as $mes) {
            $column = "B";
            $datosMes = $arrayResult[$mes];
            foreach ($datosMes as $datos) {
                $sheet->setCellValue($column . $lineRow, $datos);
                if ($datos == "0") {
                    $sheet->setCellValue($column . $lineRow, " ");
                }
                switch ($column) {
                    case 'B':
                        $sheet->getStyle($column . $lineRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle($column . $lineRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                        $sheet->getStyle($column . $lineRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('DDDDDD');
                        $sheet->getStyle($column . $lineRow)->getFont()->setName('Century Gothic')->setSize(10)->setBold(true)->getColor()->setARGB('FF00008B');
                        $sheet->getStyle($column . $lineRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 'C':
                        $totales[1] += $datos;
                        $sheet->getStyle($column . $lineRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle($column . $lineRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                        $sheet->getStyle($column . $lineRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('d3ecc1');
                        $sheet->getStyle($column . $lineRow)->getFont()->setName('Century Gothic')->setSize(10)->setBold(true)->getColor()->setARGB('FF00008B');
                        $sheet->getStyle($column . $lineRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 'D':
                        $totales[2] += $datos;
                        $sheet->getStyle($column . $lineRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle($column . $lineRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                        $sheet->getStyle($column . $lineRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('acdaeb');
                        $sheet->getStyle($column . $lineRow)->getFont()->setName('Century Gothic')->setSize(10)->setBold(true)->getColor()->setARGB('FF00008B');
                        $sheet->getStyle($column . $lineRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 'E':
                        $totales[3] += $datos;
                        $sheet->getStyle($column . $lineRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle($column . $lineRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                        $sheet->getStyle($column . $lineRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('ebd7ac');
                        $sheet->getStyle($column . $lineRow)->getFont()->setName('Century Gothic')->setSize(10)->setBold(true)->getColor()->setARGB('FF00008B');
                        $sheet->getStyle($column . $lineRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    case 'F':
                    case 'G':
                    case 'H':
                        switch ($column) {
                            case 'F':
                                $totales[4] += $datos;
                                break;
                            case 'G':
                                $totales[5] += $datos;
                                break;
                            case 'H':
                                $totales[6] += $datos;
                                break;
                        }
                        $sheet->getStyle($column . $lineRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle($column . $lineRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
                        $sheet->getStyle($column . $lineRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('d5d5d5');
                        $sheet->getStyle($column . $lineRow)->getFont()->setName('Century Gothic')->setSize(10)->setBold(true)->getColor()->setARGB('FF00008B');
                        $sheet->getStyle($column . $lineRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        break;
                    default:
                        break;
                }
                $column++;
            }
            $lineRow++;
        }
        $column = "B";
        foreach ($totales as $total) {
            $sheet->setCellValue($column . $lineRow, $total);
            if ($total == "0") {
                $sheet->setCellValue($column . $lineRow, " ");
            }
            $sheet->getStyle($column . $lineRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle($column . $lineRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($column . $lineRow)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF');
            $sheet->getStyle($column . $lineRow)->getFont()->setName('Century Gothic')->setSize(10)->setBold(true)->getColor()->setARGB('1e1e1e');
            $sheet->getStyle($column . $lineRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            $column++;
        }
        $columns = ['B', 'C', 'D', 'E', 'F', 'G', 'H'];
        foreach ($columns as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Reporte-SaldosCXC.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }
    private function findMes(string $agrup, string $ano, string $mes): array
    {
        $key = [];
        //FACTURACION
        $sqlMuebles = "";
        $sqlCiasCerradas = "";
        switch ($agrup) {
            case '11':
                $sqlCiasCerradas = "UNION ALL SELECT 11 AS CODIGO,CODCIA FROM LBPRDDAT/LO0703
                                      WHERE CODCIA IN (79,50)
                                      GROUP BY CODCIA";
                break;
            case '9':
                $sqlCiasCerradas = "UNION ALL SELECT 9 AS CODIGO,CODCIA FROM LBPRDDAT/LO0703
                    WHERE CODCIA IN (20,21,23,24)
                    GROUP BY CODCIA";
                break;
            case '15':
                $sqlMuebles = "UNION ALL
                        (SELECT 99 AS CODCIA,
                        SUM(CASE WHEN MESPRO = $mes THEN TOTAL ELSE 0 END) AS MES
                        FROM LBPRDDAT/LO1814 WHERE CODCIA = 1 AND ESTADO = ' '
                        AND ANOPRO = $ano AND CODCL1=70 AND CODCL2=17)";
                break;

        }
        $sqlCompanias = "(SELECT T2.CODCL1,T2.CODCL2,T3.NOMCIA FROM (SELECT
                            CODIGO,CODCIA FROM LBPRDDAT/LO0703 $sqlCiasCerradas)
                            AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                            T1.CODCIA=T2.CODCIA INNER JOIN LBPRDDAT/LO0705 AS T3 ON
                            T1.CODCIA=T3.CODCIA INNER JOIN LBPRDDAT/LO0686 AS T4 ON
                            T1.CODCIA=T4.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
                            T2.CODCL1,T2.CODCL2,T3.NOMCIA,T4.CODSEC ORDER BY T4.CODSEC) UNION ALL (SELECT
                            CODCL1, CODCL2,T2.MAENO4 NOMCIA FROM LBPRDDAT/LO2387 AS T1 INNER JOIN
                            LBPRDDAT/MAEA02 AS T2 ON T1.CODCL1=T2.MAEC19 AND T1.CODCL2=T2.MAENU3 WHERE T1.CODIGO=$agrup)";
        $resultCompanias = odbc_exec($this->db->getConnection(), $sqlCompanias);
        $i = 0;
        while ($row = odbc_fetch_array($resultCompanias)) {
            $row['CODCL1'] = rtrim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = rtrim(utf8_encode($row['CODCL2']));
            $row['NOMCIA'] = rtrim(utf8_encode($row['NOMCIA']));
            $row['COMPRAS'] = 0;
            $row['RETENCION'] = 0;
            $row['DEBITO'] = 0;
            $row['CXP'] = 0;
            $row['CREDITO'] = 0;
            $row['SALDO'] = 0;
            $key[$i] = $row;
            $i++;
        }
        //COMPRAS
        $sqlFacturacion = "SELECT T1.CODCL1,T1.CODCL2,SUM(CASE WHEN T2.FACME1 = $mes THEN T2.FACTO3 ELSE 0 END) AS MES
                                FROM (SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT
                                CODIGO,CODCIA FROM LBPRDDAT/LO0703  $sqlCiasCerradas) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                                T1.CODCIA=T2.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
                                T2.CODCL1,T2.CODCL2 UNION ALL (SELECT CODIGO,
                                CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
                                INNER JOIN LBPRDDAT/FACAR2 AS T2 ON T1.CODCL1 = T2.FACCI2
                                AND T1.CODCL2 = T2.FACCO5
                                WHERE T2.FACCO4 = 1 AND T2.FACAN1 = ' ' AND T2.FACANO=$ano
                                GROUP BY T1.CODCL1,T1.CODCL2";

        $resultFacturacion = odbc_exec($this->db->getConnection(), $sqlFacturacion);
        $i = 0;
        while ($row = odbc_fetch_array($resultFacturacion)) {
            $row['CODCL1'] = rtrim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = rtrim(utf8_encode($row['CODCL2']));
            $row['MES'] = rtrim(utf8_encode($row['MES']));
            foreach ($key as $index => $item) {
                if ($item['CODCL1'] == $row['CODCL1'] && $item['CODCL2'] == $row['CODCL2']) {
                    $key[$index]['COMPRAS'] = $row['MES'];
                    break;
                }
            }
            $i++;
        }


        //RETENCIONES
        $sqlRetenciones = "SELECT T1.CODCL1,T1.CODCL2,
                COALESCE(SUM(CASE WHEN T2.TRAN20 = $mes THEN T2.TRAVA1 ELSE 0 END),0) AS MES
                FROM (SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT
                CODIGO,CODCIA FROM LBPRDDAT/LO0703 $sqlCiasCerradas
                ) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                T1.CODCIA=T2.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
                T2.CODCL1,T2.CODCL2 UNION ALL (SELECT CODIGO,
                CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
                INNER JOIN LBPRDDAT/TRAAR4 AS T2 ON T1.CODCL1 = T2.TRACI8
                AND T1.CODCL2 = T2.TRAC45
                WHERE T2.TRACO7 = 1 AND TRAT12 IN ('RB') AND T2.TRAAN6=$ano
                AND T2.TRACO7=1
                GROUP BY T1.CODCL1,T1.CODCL2";
        $resultRetenciones = odbc_exec($this->db->getConnection(), $sqlRetenciones);
        $i = 0;
        while ($row = odbc_fetch_array($resultRetenciones)) {
            $row['CODCL1'] = rtrim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = rtrim(utf8_encode($row['CODCL2']));
            $row['MES'] = rtrim(utf8_encode($row['MES']));
            foreach ($key as $index => $item) {
                if ($item['CODCL1'] == $row['CODCL1'] && $item['CODCL2'] == $row['CODCL2']) {
                    $key[$index]['RETENCION'] = $row['MES'];
                    break;
                }
            }
            $i++;
        }
        //NOTAS DE DEBITO
        $sqlDebitos = "SELECT T1.CODCL1,T1.CODCL2, SUM(CASE WHEN T2.SALFE1 LIKE '%$mes$ano' THEN T2.SALVLR ELSE 0 END) AS MES
                    FROM (SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT
                    CODIGO,CODCIA FROM LBPRDDAT/LO0703 $sqlCiasCerradas) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                     T1.CODCIA=T2.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
                     T2.CODCL1,T2.CODCL2 UNION ALL (SELECT CODIGO,
                     CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
                     INNER JOIN LBPRDDAT/SALAR2 AS T2
                     ON T1.CODCL1 = T2.SALCIU AND T1.CODCL2 = T2.SALNOC
                     AND SALTI2 IN('ND') WHERE T2.SALCO2 = 1 AND
                     T2.SALFE1 LIKE '%$ano' GROUP BY T1.CODCL1,T1.CODCL2";
        $resultDebitos = odbc_exec($this->db->getConnection(), $sqlDebitos);
        $i = 0;
        while ($row = odbc_fetch_array($resultDebitos)) {
            $row['CODCL1'] = rtrim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = rtrim(utf8_encode($row['CODCL2']));
            $row['MES'] = rtrim(utf8_encode($row['MES']));
            foreach ($key as $index => $item) {
                if ($item['CODCL1'] == $row['CODCL1'] && $item['CODCL2'] == $row['CODCL2']) {
                    $key[$index]['DEBITO'] = $row['MES'];
                    break;
                }
            }
            $i++;
        }
        //ABONOS A CXP
        $sqlAbonos = "SELECT T1.CODCL1,T1.CODCL2,SUM(CASE WHEN T2.TRAN20 = $mes THEN T2.TRAVA1 ELSE 0 END) AS MES
                     FROM (SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT
                     CODIGO,CODCIA FROM LBPRDDAT/LO0703 $sqlCiasCerradas) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
                     T1.CODCIA=T2.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
                     T2.CODCL1,T2.CODCL2 UNION ALL (SELECT CODIGO,
                     CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
                     INNER JOIN LBPRDDAT/TRAAR4 AS T2 ON T1.CODCL1 = T2.TRACI8
                     AND T1.CODCL2 = T2.TRAC45
                     WHERE T2.TRACO7 = 1 AND TRAT12 IN(SELECT CODDOC FROM LBPRDDAT/LO2388 WHERE CODIGO=$agrup) AND T2.TRAAN6=$ano
                     AND T2.TRACO7=1 GROUP BY T1.CODCL1,T1.CODCL2";
        $resultAbonos = odbc_exec($this->db->getConnection(), $sqlAbonos);
        $i = 0;
        while ($row = odbc_fetch_array($resultAbonos)) {
            $row['CODCL1'] = rtrim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = rtrim(utf8_encode($row['CODCL2']));
            $row['MES'] = rtrim(utf8_encode($row['MES']));
            foreach ($key as $index => $item) {
                if ($item['CODCL1'] == $row['CODCL1'] && $item['CODCL2'] == $row['CODCL2']) {
                    $key[$index]['CXP'] = $row['MES'];
                    break;
                }
            }
            $i++;
        }
        //NOTAS DE CREDITO
        $sqlCredito = "SELECT T1.CODCL1,T1.CODCL2, SUM(CASE WHEN T2.TRAN20 = $mes THEN T2.TRAVA1 ELSE 0 END) AS MES
          FROM (SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT
          CODIGO,CODCIA FROM LBPRDDAT/LO0703 $sqlCiasCerradas) AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON
          T1.CODCIA=T2.CODCIA WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,
          T2.CODCL1,T2.CODCL2 UNION ALL (SELECT CODIGO,
          CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
          INNER JOIN LBPRDDAT/TRAAR4 AS T2 ON T1.CODCL1 = T2.TRACI8
          AND T1.CODCL2 = T2.TRAC45
          WHERE T2.TRACO7 = 1 AND TRAT12 IN ('NC','CI') AND T2.TRAAN6=$ano
          AND T2.TRACO7=1 GROUP BY T1.CODCL1,T1.CODCL2";
        $resultCredito = odbc_exec($this->db->getConnection(), $sqlCredito);
        $i = 0;
        while ($row = odbc_fetch_array($resultCredito)) {
            $row['CODCL1'] = rtrim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = rtrim(utf8_encode($row['CODCL2']));
            $row['MES'] = rtrim(utf8_encode($row['MES']));
            foreach ($key as $index => $item) {
                if ($item['CODCL1'] == $row['CODCL1'] && $item['CODCL2'] == $row['CODCL2']) {
                    $key[$index]['CREDITO'] = $row['MES'];
                    break;
                }
            }
            $i++;
        }

        //SALDOS CXP
        $sqlSaldos = "SELECT T1.CODCL1,T1.CODCL2,COALESCE(SUM(T2.SAL001),0) MES  FROM (
            SELECT T1.CODIGO,T2.CODCL1,T2.CODCL2 FROM (SELECT CODIGO,CODCIA FROM
            LBPRDDAT/LO0703 $sqlCiasCerradas)
            AS T1 INNER JOIN LBPRDDAT/LO0419 AS T2 ON T1.CODCIA=T2.CODCIA
            WHERE T1.CODIGO=$agrup GROUP BY T1.CODIGO,T2.CODCL1,T2.CODCL2
            UNION ALL
            (SELECT CODIGO, CODCL1, CODCL2 FROM LBPRDDAT/LO2387 WHERE CODIGO=$agrup)) AS T1
            INNER JOIN LBPRDDAT/SALA16 AS T2
            ON T1.CODCL1=T2.SALC90 AND T1.CODCL2=T2.SALN01
            WHERE T2.SALC89 = 1 AND T2.SALAN9=$ano AND T2.SALME1=$mes
            GROUP BY T1.CODCL1,T1.CODCL2";
        $resultSaldos = odbc_exec($this->db->getConnection(), $sqlSaldos);
        $i = 0;
        while ($row = odbc_fetch_array($resultSaldos)) {
            $row['CODCL1'] = rtrim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = rtrim(utf8_encode($row['CODCL2']));
            $row['MES'] = rtrim(utf8_encode($row['MES']));
            foreach ($key as $index => $item) {
                if ($item['CODCL1'] == $row['CODCL1'] && $item['CODCL2'] == $row['CODCL2']) {
                    $key[$index]['SALDO'] = $row['MES'];
                    break;
                }
            }
            $i++;
        }
        foreach ($key as $index => $item) {
            if (
                $item['COMPRAS'] == 0 &&
                $item['RETENCION'] == 0 &&
                $item['DEBITO'] == 0 &&
                $item['CXP'] == 0 &&
                $item['CREDITO'] == 0 &&
                $item['SALDO'] == 0
            ) {
                unset($key[$index]);
            }
        }

        $key = array_values($key);

        if (count($key) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $key, "ssql" => $sqlDebitos];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...6"];
        }
    }
    public function getCias(string $id)
    {
        $sql = "SELECT T1.CODCL1,T1.CODCL2,T2.NOMCIA
                FROM LBPRDDAT/LO0419 AS T1
                INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA=T2.CODCIA
                WHERE T1.CODCIA=$id";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $descrp = "";
        while ($row = odbc_fetch_array($result)) {
            $row['CODCL1'] = rtrim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = rtrim(utf8_encode($row['CODCL2']));
            $row['NOMCIA'] = rtrim(utf8_encode($row['NOMCIA']));
            $descrp = $row['CODCL1'] . "-" . $row['CODCL2'] . " " . $row['NOMCIA'];
        }
        if ($id == "99") {
            $descrp = "1-1062 Gastos muebles";
        }
        return $descrp;
    }
    public function getClientes(string $agrup)
    {
        $sql = "SELECT T1.CODCL1,T1.CODCL2,T2.MAENO4 FROM LBPRDDAT/LO2387 AS T1
              INNER JOIN LBPRDDAT/MAEA02 AS T2
              ON T1.CODCL1=T2.MAEC19 AND T1.CODCL2=T2.MAENU3
              WHERE T1.CODIGO=" . $agrup . " ORDER BY T2.MAENO4";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCL1'] = rtrim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = rtrim(utf8_encode($row['CODCL2']));
            $row['MAENO4'] = rtrim(utf8_encode($row['MAENO4']));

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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...7"];
        }
    }
    private function createClients(string $agrup, string $ano, string $mes)
    {
        $sqlValid = "SELECT COUNT(*) AS COUNT FROM LBPRDDAT/MAEA02 WHERE MAEC19=" . $ano . " AND MAENU3=" . $mes . "";
        $resultValid = odbc_exec($this->db->getConnection(), $sqlValid);
        $counter = 0;
        while ($row = odbc_fetch_array($resultValid)) {
            $counter = rtrim(utf8_encode($row['COUNT']));
        }
        if ($counter > 0) {
            $sqlInsert = "INSERT INTO LBPRDDAT/LO2387 VALUES ($agrup,$ano,$mes)";
            $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert);
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 501, "message" => "Error de consulta. Verifique los parametros enviados...8"];
        }

    }
    private function deleteClients(string $agrup, string $ano, string $mes)
    {
        $sqlValid = "SELECT COUNT(*) AS COUNT FROM LBPRDDAT/MAEA02 WHERE MAEC19=" . $ano . " AND MAENU3=" . $mes . "";
        $resultValid = odbc_exec($this->db->getConnection(), $sqlValid);
        $counter = 0;
        while ($row = odbc_fetch_array($resultValid)) {
            $counter = rtrim(utf8_encode($row['COUNT']));
        }
        if ($counter > 0) {
            $sqlInsert = "DELETE FROM LBPRDDAT/LO2387 WHERE CODIGO='$agrup' AND CODCL1='$ano' AND CODCL2='$mes'";
            $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert);
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 501, "message" => "Error de consulta. Verifique los parametros enviados...9"];
        }
    }
    public function getDocumentos(string $agrup)
    {
        $sql = "SELECT T1.CODDOC,T2.TIPDE3 DOCDES FROM LBPRDDAT/LO2388 AS T1
              INNER JOIN LBPRDDAT/TIPAR4 AS T2
              ON T1.CODDOC=T2.TIPTI1
              WHERE T1.CODIGO=$agrup";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODDOC'] = rtrim(utf8_encode($row['CODDOC']));
            $row['DOCDES'] = rtrim(utf8_encode($row['DOCDES']));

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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...11"];
        }
    }
    private function createDocumentos(string $agrup, string $ano)
    {
        $sqlValid = "SELECT COUNT(*) AS COUNT FROM LBPRDDAT/TIPAR4 WHERE TIPTI1='" . $ano . "'";
        $resultValid = odbc_exec($this->db->getConnection(), $sqlValid);
        $counter = 0;
        while ($row = odbc_fetch_array($resultValid)) {
            $counter = rtrim(utf8_encode($row['COUNT']));
        }
        if ($counter > 0) {
            $sqlInsert = "INSERT INTO LBPRDDAT/LO2388 VALUES ($agrup,'$ano')";
            $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert);
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 501, "message" => "Error de consulta. Verifique los parametros enviados...12"];
        }

    }
    private function deleteDocumentos(string $agrup, string $ano)
    {
        $sqlValid = "SELECT COUNT(*) AS COUNT FROM LBPRDDAT/TIPAR4 WHERE TIPTI1='" . $ano . "'";
        $resultValid = odbc_exec($this->db->getConnection(), $sqlValid);
        $counter = 0;
        while ($row = odbc_fetch_array($resultValid)) {
            $counter = rtrim(utf8_encode($row['COUNT']));
        }
        if ($counter > 0) {
            $sqlInsert = "DELETE FROM LBPRDDAT/LO2388 WHERE CODIGO='$agrup' AND CODDOC='$ano'";
            $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert);
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 501, "message" => "Error de consulta. Verifique los parametros enviados...13"];
        }
    }
    private function listClientesAsync(): array
    {
        if (isset($_REQUEST['draw'])) {
            $draw = intval($_REQUEST['draw']);
        } else {
            $draw = 1;
        }
        if (isset($_REQUEST['start'])) {
            $start = intval($_REQUEST['start']);
        } else {
            $start = 1;
        }
        if (isset($_REQUEST['length'])) {
            $length = intval($_REQUEST['length']);
        } else {
            $length = 1;
        }
        if (isset($_REQUEST['search']['value'])) {
            $search = strtoupper($_REQUEST['search']['value']);
        } else {
            $length = 1;
        }

        if ($length != 0) {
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
                        $where .= "MAEC19 LIKE '%" . (int) $searchValue . "%'";
                        break;
                    case 1:
                        $where .= "MAENU3 LIKE '%" . (int) $searchValue . "%'";
                        break;
                    case 2:
                        $where .= "MAENO4 LIKE '%" . $searchValue . "%'";
                        break;

                }
            }
        }

        $sql = "
        SELECT MAEC19, MAENU3, MAENO4,VAL,CLIENTE,ROWNUM,TOTALROWS FROM
        (SELECT MAEC19, MAENU3, MAENO4,CONCAT(CONCAT(MAEC19,'-'), CONCAT(MAENU3,' ')) AS VAL,
        CONCAT(CONCAT(CONCAT(MAEC19,' '), CONCAT(MAENU3,' ')),MAENO4) AS CLIENTE,
        ROW_NUMBER() OVER (ORDER BY MAEC19,MAENU3 ASC) AS RowNum,COUNT(*) OVER() AS TOTALROWS
        FROM LBPRDDAT/MAEA02 $where ORDER BY MAEC19,MAENU3 ASC) AS T
        WHERE RowNum BETWEEN $offset + 1 AND $offset + $limit  ";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $data = array();
        $recordTotal = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['MAEC19'] = utf8_encode(trim($row['MAEC19']));
            $row['MAENU3'] = utf8_encode(trim($row['MAENU3']));
            $row['MAENO4'] = utf8_encode(trim($row['MAENO4']));
            $row['VAL'] = utf8_encode(trim($row['VAL']));
            $row['CLIENTE'] = utf8_encode(trim(strval($row['CLIENTE'])));
            $data[] = $row;
            $recordTotal = $row['TOTALROWS'];
        }
        $results = array(
            "search" => $where,
            "SQL" => $sql,
            "draw" => $draw,
            "recordsTotal" => $recordTotal,
            "recordsFiltered" => $recordTotal,
            "data" => $data
        );
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return $results;
    }
    private function listDocumentosAsync(): array
    {
        if (isset($_REQUEST['draw'])) {
            $draw = intval($_REQUEST['draw']);
        } else {
            $draw = 1;
        }
        if (isset($_REQUEST['start'])) {
            $start = intval($_REQUEST['start']);
        } else {
            $start = 1;
        }
        if (isset($_REQUEST['length'])) {
            $length = intval($_REQUEST['length']);
        } else {
            $length = 1;
        }
        if (isset($_REQUEST['search']['value'])) {
            $search = strtoupper($_REQUEST['search']['value']);
        } else {
            $length = 1;
        }

        if ($length != 0) {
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
                        $where .= "TIPTI1 LIKE '%" . $searchValue . "%'";
                        break;
                    case 1:
                        $where .= "TIPDE3 LIKE '%" . $searchValue . "%'";
                        break;

                }
            }
        }

        $sql = "SELECT TIPTI1, TIPDE3,ROWNUM,TOTALROWS FROM
                (SELECT TIPTI1, TIPDE3,ROW_NUMBER() OVER (ORDER BY TIPTI1,TIPDE3 ASC) AS RowNum,COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/TIPAR4 $where) AS T
                WHERE RowNum BETWEEN $offset + 1 AND $offset + $limit ";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $data = array();
        $recordTotal = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['TIPTI1'] = utf8_encode(trim($row['TIPTI1']));
            $row['TIPDE3'] = utf8_encode(trim($row['TIPDE3']));
            $data[] = $row;
            $recordTotal = $row['TOTALROWS'];
        }
        $results = array(
            "search" => $where,
            "SQL" => $sql,
            "draw" => $draw,
            "recordsTotal" => $recordTotal,
            "recordsFiltered" => $recordTotal,
            "data" => $data
        );
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return $results;
    }
}
