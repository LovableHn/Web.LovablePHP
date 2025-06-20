<?php
class ZLO0039PController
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
            case "ListGrafica1":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->listGrafica1($data));
                break;
            case "ListGrafica2":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->listGrafica2($data));
                break;
            case "FindAgrupT":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->findAgrupT($data["CODUSU"]));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function list1($data): array
    {
        $usuario = $data["usuario"];
        $anoFiltroActual = $data["anoFiltro"];
        $mesFiltroActual = $data["mesFiltro"];
        $mesFiltroAnterior = $mesFiltroActual - 1;
        $anoFiltroComodin = $anoFiltroActual;
        if ($mesFiltroAnterior == 0) {
            $mesFiltroAnterior = 12;
            $anoFiltroComodin = $anoFiltroActual - 1;
        }
        $codAgrup = $data["codAgrup"];
        $where = "";
        if ($codAgrup != "0") {
            $where = "AND AGRU.CODIGO = '$codAgrup'";
        }
        $sql = "SELECT COD.CODSEC CODSEC,T1.CODCIA ID,T1.CODCIA CODCIA,
                DES.NOMCIA COMDES,T1.CANUNI AS MES1, T2.CANUNI AS MES2,
                (T1.CANUNI - T2.CANUNI) AS VARIA
                FROM (SELECT CODCIA, CANUNI FROM LBPRDDAT/LO0913
                WHERE ANOPRO = $anoFiltroActual AND MESPRO = $mesFiltroActual) AS T1
                INNER JOIN (SELECT CODCIA, CANUNI FROM LBPRDDAT/LO0913
                WHERE ANOPRO = $anoFiltroComodin AND MESPRO = $mesFiltroAnterior) AS T2
                ON T1.CODCIA = T2.CODCIA
                INNER JOIN LBPRDDAT/LO0686 AS COD ON COD.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/LO0705 AS DES ON DES.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/LO0703 AS AGRU ON AGRU.CODCIA = DES.CODCIA
                INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = T1.CODCIA
                WHERE DETA16.DETUSU = '$usuario' AND T1.CODCIA<>1
                AND DETA16.DETPR1 = 'LO1512P' $where
                GROUP BY COD.CODSEC,T1.CODCIA,T1.CODCIA,DES.NOMCIA,T1.CANUNI,T2.CANUNI
                ORDER BY COD.CODSEC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODSEC'] = rtrim(utf8_encode($row['CODSEC']));
            $row['ID'] = rtrim(utf8_encode($row['ID']));
            $row['CODCIA'] = rtrim(utf8_encode($row['CODCIA']));
            $row['COMDES'] = rtrim(utf8_encode($row['COMDES']));
            $row['MES1'] = rtrim(utf8_encode($row['MES1']));
            $row['MES2'] = rtrim(utf8_encode($row['MES2']));
            $row['VARIA'] = rtrim(utf8_encode($row['VARIA']));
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
    private function list2($data): array
    {
        $usuario = $data["usuario"];
        $anoFiltroActual = $data["anoFiltro"];
        $mesFiltroActual = $data["mesFiltro"];
        $anoFiltroAnterior = $anoFiltroActual - 1;
        $codAgrup = $data["codAgrup"];
        $where = "";
        if ($codAgrup != "0") {
            $where = "AND AGRU.CODIGO = '$codAgrup'";
        }
        $sql = "SELECT COD.CODSEC CODSEC,T1.CODCIA ID,T1.CODCIA CODCIA,
                DES.NOMCIA COMDES,T1.CANUNI AS MES1, T2.CANUNI AS MES2,
                (T1.CANUNI - T2.CANUNI) AS VARIA
                FROM (SELECT CODCIA, CANUNI FROM LBPRDDAT/LO0913
                WHERE ANOPRO = $anoFiltroActual AND MESPRO = $mesFiltroActual) AS T1
                INNER JOIN (SELECT CODCIA, CANUNI FROM LBPRDDAT/LO0913
                WHERE ANOPRO = $anoFiltroAnterior AND MESPRO = $mesFiltroActual) AS T2
                ON T1.CODCIA = T2.CODCIA
                INNER JOIN LBPRDDAT/LO0686 AS COD ON COD.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/LO0705 AS DES ON DES.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/LO0703 AS AGRU ON AGRU.CODCIA = DES.CODCIA
                INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = T1.CODCIA
                WHERE DETA16.DETUSU = '$usuario' AND T1.CODCIA<>1
                AND DETA16.DETPR1 = 'LO1512P' $where
                GROUP BY COD.CODSEC,T1.CODCIA,T1.CODCIA,DES.NOMCIA,T1.CANUNI,T2.CANUNI
                ORDER BY COD.CODSEC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODSEC'] = rtrim(utf8_encode($row['CODSEC']));
            $row['ID'] = rtrim(utf8_encode($row['ID']));
            $row['CODCIA'] = rtrim(utf8_encode($row['CODCIA']));
            $row['COMDES'] = rtrim(utf8_encode($row['COMDES']));
            $row['MES1'] = rtrim(utf8_encode($row['MES1']));
            $row['MES2'] = rtrim(utf8_encode($row['MES2']));
            $row['VARIA'] = rtrim(utf8_encode($row['VARIA']));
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
    private function list3($data): array
    {
        $usuario = $data["usuario"];
        $anoFiltroActual = $data["anoFiltro"];
        $mesFiltroActual = $data["mesFiltro"];
        $codAgrup = $data["codAgrup"];
        $where = "";
        if ($codAgrup != "0") {
            $where = "AND AGRU.CODIGO = '$codAgrup'";
        }
        $anoFiltroAnterior = $anoFiltroActual - 1;
        $sql = "SELECT COD.CODSEC CODSEC,T1.CODCIA ID,T1.CODCIA CODCIA,
                DES.NOMCIA COMDES,T1.CANUNI AS MES1, T2.CANUNI AS MES2,
                (T1.CANUNI - T2.CANUNI) AS VARIA
                FROM (SELECT CODCIA, SUM(CANUNI) CANUNI FROM LBPRDDAT/LO0913
                WHERE ANOPRO = $anoFiltroActual AND MESPRO BETWEEN 1 AND $mesFiltroActual
                GROUP BY CODCIA) AS T1
                INNER JOIN (SELECT CODCIA, SUM(CANUNI) CANUNI FROM LBPRDDAT/LO0913
                WHERE ANOPRO = $anoFiltroAnterior AND MESPRO BETWEEN 1 AND $mesFiltroActual
                GROUP BY CODCIA) AS T2
                ON T1.CODCIA = T2.CODCIA
                INNER JOIN LBPRDDAT/LO0686 AS COD ON COD.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/LO0705 AS DES ON DES.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/LO0703 AS AGRU ON AGRU.CODCIA = DES.CODCIA
                INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = T1.CODCIA
                WHERE DETA16.DETUSU = '$usuario' AND T1.CODCIA<>1
                AND DETA16.DETPR1 = 'LO1512P' $where
                GROUP BY COD.CODSEC,T1.CODCIA,T1.CODCIA,DES.NOMCIA,T1.CANUNI,T2.CANUNI
                ORDER BY COD.CODSEC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODSEC'] = rtrim(utf8_encode($row['CODSEC']));
            $row['ID'] = rtrim(utf8_encode($row['ID']));
            $row['CODCIA'] = rtrim(utf8_encode($row['CODCIA']));
            $row['COMDES'] = rtrim(utf8_encode($row['COMDES']));
            $row['MES1'] = rtrim(utf8_encode($row['MES1']));
            $row['MES2'] = rtrim(utf8_encode($row['MES2']));
            $row['VARIA'] = rtrim(utf8_encode($row['VARIA']));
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

    private function listGrafica1($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");

        $agrup = $data["agrup"];
        $anoFiltro = $data["anoFiltro"];
        $anoFiltroAnterior = $anoFiltro - 4;
        $sql = "SELECT T2.ANOPRO,
                SUM(CASE WHEN T2.MESPRO = 1 THEN T2.CANUNI ELSE 0 END) AS ENE,
                SUM(CASE WHEN T2.MESPRO = 2 THEN T2.CANUNI ELSE 0 END) AS FEB,
                SUM(CASE WHEN T2.MESPRO = 3 THEN T2.CANUNI ELSE 0 END) AS MAR,
                SUM(CASE WHEN T2.MESPRO = 4 THEN T2.CANUNI ELSE 0 END) AS ABR,
                SUM(CASE WHEN T2.MESPRO = 5 THEN T2.CANUNI ELSE 0 END) AS MAY,
                SUM(CASE WHEN T2.MESPRO = 6 THEN T2.CANUNI ELSE 0 END) AS JUN,
                SUM(CASE WHEN T2.MESPRO = 7 THEN T2.CANUNI ELSE 0 END) AS JUL,
                SUM(CASE WHEN T2.MESPRO = 8 THEN T2.CANUNI ELSE 0 END) AS AGO,
                SUM(CASE WHEN T2.MESPRO = 9 THEN T2.CANUNI ELSE 0 END) AS SEP,
                SUM(CASE WHEN T2.MESPRO = 10 THEN T2.CANUNI ELSE 0 END) AS OCT,
                SUM(CASE WHEN T2.MESPRO = 11 THEN T2.CANUNI ELSE 0 END) AS NOV,
                SUM(CASE WHEN T2.MESPRO = 12 THEN T2.CANUNI ELSE 0 END) AS DIC
                FROM LBPRDDAT/LO0703 AS T1 INNER JOIN LBPRDDAT/LO0913
                AS T2 ON T1.CODCIA=T2.CODCIA WHERE T1.CODIGO IN($agrup)
                AND T2.ANOPRO BETWEEN $anoFiltroAnterior AND $anoFiltro  GROUP BY T2.ANOPRO
                ORDER BY T2.ANOPRO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ANOPRO'] = rtrim(utf8_encode($row['ANOPRO']));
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
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listGrafica2($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");

        $agrup = $data["agrup"];
        $anoFiltro = $data["anoFiltro"];
        $anoFiltroAnterior = $anoFiltro - 4;
        $sql = "SELECT ANOPRO,
                SUM(CASE WHEN MESPRO = 1 THEN CANUNI ELSE 0 END) AS ENE,
                SUM(CASE WHEN MESPRO = 2 THEN CANUNI ELSE 0 END) AS FEB,
                SUM(CASE WHEN MESPRO = 3 THEN CANUNI ELSE 0 END) AS MAR,
                SUM(CASE WHEN MESPRO = 4 THEN CANUNI ELSE 0 END) AS ABR,
                SUM(CASE WHEN MESPRO = 5 THEN CANUNI ELSE 0 END) AS MAY,
                SUM(CASE WHEN MESPRO = 6 THEN CANUNI ELSE 0 END) AS JUN,
                SUM(CASE WHEN MESPRO = 7 THEN CANUNI ELSE 0 END) AS JUL,
                SUM(CASE WHEN MESPRO = 8 THEN CANUNI ELSE 0 END) AS AGO,
                SUM(CASE WHEN MESPRO = 9 THEN CANUNI ELSE 0 END) AS SEP,
                SUM(CASE WHEN MESPRO = 10 THEN CANUNI ELSE 0 END) AS OCT,
                SUM(CASE WHEN MESPRO = 11 THEN CANUNI ELSE 0 END) AS NOV,
                SUM(CASE WHEN MESPRO = 12 THEN CANUNI ELSE 0 END) AS DIC
                FROM (SELECT T2.ANOPRO,T2.MESPRO,T2.CANUNI
                FROM LBPRDDAT/LO0703 AS T1 INNER JOIN LBPRDDAT/LO0913
                AS T2 ON T1.CODCIA=T2.CODCIA WHERE T1.CODCIA IN($agrup)
                AND T2.ANOPRO BETWEEN $anoFiltroAnterior AND $anoFiltro
                GROUP BY T2.ANOPRO,T2.MESPRO,T2.CANUNI) AS T GROUP BY ANOPRO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ANOPRO'] = rtrim(utf8_encode($row['ANOPRO']));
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
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function findAgrupT($codusu): array
    {
        $sql = "SELECT T3.CODCIA AS COMCOD,T4.CODSEC,T5.NOMCIA AS COMDES FROM LBPRDDAT/LO2334 AS T1
        INNER JOIN LBPRDDAT/LO0702 AS T2 ON T1.CODIGO=T2.CODIGO
        INNER JOIN LBPRDDAT/LO0703 AS T3 ON T2.CODIGO=T3.CODIGO
        INNER JOIN LBPRDDAT/GRUAR8 AS T6 ON T3.CODCIA=T6.GRUC01
        INNER JOIN LBPRDDAT/LO0686 AS T4 ON T3.CODCIA=T4.CODCIA
        INNER JOIN LBPRDDAT/LO0705 AS T5 ON T3.CODCIA=T5.CODCIA
        WHERE T1.USUARI='$codusu' AND T2.CODIGO NOT IN(10,11,12,13,14,15,16) AND T6.GRUC02=1
        GROUP BY T3.CODCIA,T4.CODSEC,T5.NOMCIA
        ORDER BY T4.CODSEC";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
            $row['COMCOD'] = utf8_encode(trim($row['COMCOD']));
            $row['COMDES'] = utf8_encode(trim($row['COMDES']));
            $id = $row['COMCOD'];
            $sqlPai = "SELECT CODIGO FROM LBPRDDAT/LO0703 WHERE CODCIA=$id AND CODIGO IN(10,11,12,13,15,16,9)";
            $resultPai = odbc_exec($this->db->getConnection(), $sqlPai);
            $row['CODPAI'] = "0";
            while ($rowPai = odbc_fetch_array($resultPai)) {
                $row['CODPAI'] = $rowPai['CODIGO'];
            }
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult, "acceso" => "1"];
        } else {
            $sql = "SELECT T2.CODSEC,LO0705.CODCIA COMCOD, LO0705.NOMCIA COMDES
            FROM LBPRDDAT/LO0705
            INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = LO0705.CODCIA
            ORDER BY T2.CODSEC";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['COMCOD'] = utf8_encode(trim($row['COMCOD']));
                $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
                $row['COMDES'] = utf8_encode(trim($row['COMDES']));
                $id = $row['COMCOD'];
                $sqlPai = "SELECT CODIGO FROM LBPRDDAT/LO0703 WHERE CODCIA=$id AND CODIGO IN(10,11,12,13,15,16,9)";
                $resultPai = odbc_exec($this->db->getConnection(), $sqlPai);
                $row['CODPAI'] = "0";
                while ($rowPai = odbc_fetch_array($resultPai)) {
                    $row['CODPAI'] = $rowPai['CODIGO'];
                }
                $arrayResult[$i] = $row;
                $i++;
            }
            if (count($arrayResult) != 0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 200, "data" => $arrayResult, "acceso" => "0"];
            } else {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
            }
        }
    }
}
?>