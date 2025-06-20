<?php

class ZLO0001PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request, string $fechaFiltro, string $compFiltro, string $usuario, string $case, string $ck1, string $ck2, string $noFiltro, string $noFiltro2, string $mes, string $anio, string $fac, string $vendedores): void
    {
        switch ($request) {
            case "ListUnidades1":
                echo json_encode($this->listUnidades1($fechaFiltro, $compFiltro, $usuario, $vendedores));
                break;
            case "ListUnidades2":
                echo json_encode($this->listUnidades2($fechaFiltro, $compFiltro, $usuario, $vendedores));
                break;
            case "ListUnidades3":
                echo json_encode($this->listUnidades3($fechaFiltro, $compFiltro, $usuario, $vendedores));
                break;
            case "ListTransacciones1":
                echo json_encode($this->listTransacciones1($fechaFiltro, $compFiltro, $usuario, $vendedores));
                break;
            case "ListTransacciones2":
                echo json_encode($this->listTransacciones2($fechaFiltro, $compFiltro, $usuario, $vendedores));
                break;
            case "ListValores1":
                echo json_encode($this->listValores1($fechaFiltro, $compFiltro, $usuario, $case, $vendedores));
                break;
            case "ListValores2":
                echo json_encode($this->listValores2($fechaFiltro, $compFiltro, $usuario, $case, $vendedores));
                break;
            case "ListValores3":
                echo json_encode($this->listValores3($fechaFiltro, $compFiltro, $usuario, $case, $vendedores));
                break;
                case "ListValores1B":
                    echo json_encode($this->listValores1B($fechaFiltro, $compFiltro, $usuario, $case, $vendedores));
                    break;
            case "ListComarc":
                echo json_encode($this->listComarc($usuario));
                break;
            case "ListComarc2":
                echo json_encode($this->listComarc2($usuario));
                break;
            case "FindComarc":
                echo json_encode($this->findComarc($compFiltro));
                break;
            case "FindComarc2":
                echo json_encode($this->findComarc2($compFiltro));
                break;
            case "ListFacturas":
                echo json_encode($this->listFacturas($fechaFiltro, $compFiltro, $ck1, $noFiltro));
                break;
            case "ListDias":
                echo json_encode($this->listDias($mes, $anio, $compFiltro, $ck2, $noFiltro2));
                break;
            case "ListCorre":
                echo json_encode($this->listCorre($fac, $compFiltro));
                break;
            case "ListEnca":
                echo json_encode($this->listEnca($fac, $compFiltro));
                break;
            case "ListEnca2":
                echo json_encode($this->listEnca2($fac, $compFiltro));
                break;
            case "ListDeta":
                echo json_encode($this->listDeta($fac, $compFiltro));
                break;
            case "ListDeta2":
                echo json_encode($this->listDeta2($fac, $compFiltro));
                break;
            case "SqlPruebas":
                echo json_encode($this->sqlpruebas());
                break;

            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    //////////////////////////
    /* ZLO0001P */
    //COMPAÑIAS
    private function listComarc(string $usuario): array
    {
        $sql = "SELECT T2.CODSEC,LO0705.CODCIA COMCOD, LO0705.NOMCIA COMDES
           FROM LBPRDDAT/LO0705
           INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = LO0705.CODCIA
           INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = LO0705.CODCIA
           WHERE DETA16.DETUSU ='" . $usuario . "' AND DETA16.DETPR1 = 'LO1512P'
           ORDER BY T2.CODSEC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
    private function listComarc2(string $usuario): array
    {
        $sql = "SELECT T2.CODSEC,COMARC.COMCOD, COMARC.COMDES
           FROM LBPRDDAT/COMARC
           INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = COMARC.COMCOD
           INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = COMARC.COMCOD
           WHERE DETA16.DETUSU ='" . $usuario . "' AND DETA16.DETPR1 = 'LO1512P'
           ORDER BY T2.CODSEC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
    private function findComarc(string $compFiltro): array
    {
        $sql = "SELECT LO0705.CODCIA COMCOD, LO0705.NOMCIA COMDES
           FROM LBPRDDAT/LO0705
            WHERE LO0705.CODCIA ='" . $compFiltro . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
    private function findComarc2(string $compFiltro): array
    {
        $sql = "SELECT COMARC.COMCOD, COMARC.COMDES
           FROM LBPRDDAT/COMARC
            WHERE COMARC.COMCOD ='" . $compFiltro . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
    //////////////////////////
    //DIA Y MES
    private function listUnidades1(string $fechaFiltro, string $compFiltro, string $usuario, string $vendedores): array
    {
        $anoFiltro = substr($fechaFiltro, 0, 4);
        $mesFiltro = substr($fechaFiltro, 4, 2);
        if ($vendedores == 1) {
            $sql = "WITH CTET1 AS (SELECT COD.CODSEC CODSEC,T1.CODCIA ID,T1.CODCIA CODCIA,DES.NOMCIA COMDES, ' ' AS MON,
            T1.CANUNI AS SUBMES, COALESCE(DIA.CANUNI, 0) AS SUBDIA,'0' AS VENDEDOR
            FROM lbprddat/LO0913 AS T1 LEFT JOIN lbprddat/LO0912 AS DIA
            ON DIA.CODCIA = T1.CODCIA AND DIA.FECPRO=" . $fechaFiltro . "
            INNER JOIN LBPRDDAT/LO0686 AS COD ON COD.CODCIA = T1.CODCIA
            INNER JOIN LBPRDDAT/LO0705 AS DES ON DES.CODCIA = T1.CODCIA
            INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = T1.CODCIA
            WHERE T1.ANOPRO=" . $anoFiltro . " AND T1.MESPRO=" . $mesFiltro . " " . $compFiltro . " AND DETA16.DETUSU ='MARVIN' AND DETA16.DETPR1 = 'LO1512P'),
            CTET2 AS (SELECT T2.CODSEC,T1.CODCIA ID,COALESCE (T3.MAENO3,'VENTAS NORMAL') COMDES,
            ' 'AS MON,COALESCE(T1.SUBDIA,0) SUBDIA, COALESCE(T1.SUBMES,0) SUBMES,'2' AS VENDEDOR
            FROM  (SELECT DIA.CODCIA,DIA.CODVEN,(FLOOR(DIA.CANTID) * 12) + ROUND((DIA.CANTID - FLOOR(DIA.CANTID)) * 100) SUBDIA,
            (FLOOR(MES.CANTID) * 12) + ROUND((MES.CANTID - FLOOR(MES.CANTID)) * 100) SUBMES FROM (
            SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.CANTID,0)) CANTID
            FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO1617 AS A2
            ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.FECPRO=  " . $fechaFiltro . "
            GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS DIA
            INNER JOIN (SELECT A1.CODCIA, A1.CODVEN,
            SUM(COALESCE(A2.CANTID,0)) CANTID FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/lo161602 AS A2
            ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltro . "
            AND A2.MESPRO=" . $mesFiltro . " GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS MES
            ON DIA.CODCIA = MES.CODCIA AND DIA.CODVEN=MES.CODVEN) AS T1
            INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
            LEFT JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
            WHERE  T1.CODCIA NOT IN(77,54)  " . $compFiltro . " ORDER BY CODSEC,ID)

            SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,VENDEDOR, COUNT(*) OVER() AS TOTALROWS FROM(
            (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,VENDEDOR FROM CTET1)
            UNION ALL
            (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,VENDEDOR FROM CTET2)
            UNION ALL
            (SELECT CTET1.CODSEC,CTET1.ID,'VENTAS NORMALES' AS COMDES,CTET1.MON,(CTET1.SUBDIA - COALESCE(CTET2.SUBDIA,0)) AS SUBDIA,
            (CTET1.SUBMES - COALESCE(CTET2.SUBMES,0)) AS SUBMES,'1' AS VENDEDOR FROM CTET1 INNER JOIN
            (SELECT ID,SUM(SUBDIA) SUBDIA,SUM(SUBMES) SUBMES FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
            )
            ORDER BY CODSEC, ID) AS T INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
            WHERE T3.DETUSU = '" . $usuario . "' AND T3.DETPR1 = 'LO1512P'
            GROUP BY  CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,VENDEDOR ORDER BY CODSEC, ID,VENDEDOR,COMDES";
        } else {
            $sql = "SELECT COD.CODSEC CODSEC,T1.CODCIA ID,T1.CODCIA CODCIA,DES.NOMCIA COMDES, ' ' AS MON,
            T1.CANUNI AS SUBMES, COALESCE(DIA.CANUNI, 0) AS SUBDIA
            FROM lbprddat/LO0913 AS T1
            LEFT JOIN lbprddat/LO0912 AS DIA
            ON DIA.CODCIA = T1.CODCIA AND DIA.FECPRO=" . $fechaFiltro . "
            INNER JOIN LBPRDDAT/LO0686 AS COD ON COD.CODCIA = T1.CODCIA
            INNER JOIN LBPRDDAT/LO0705 AS DES ON DES.CODCIA = T1.CODCIA
            INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = T1.CODCIA
            WHERE T1.ANOPRO=" . $anoFiltro . " AND T1.MESPRO=" . $mesFiltro . " " . $compFiltro . " AND DETA16.DETUSU ='" . $usuario . "' AND DETA16.DETPR1 = 'LO1512P'
            ORDER BY COD.CODSEC";
        }
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['COMDES'] = trim(utf8_encode($row['COMDES']));
            $row['SUBMES'] = (float) $row['SUBMES'];
            $row['SUBDIA'] = (float) $row['SUBDIA'];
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
    //ANUAL
    private function listUnidades2(string $fechaFiltro, string $compFiltro, string $usuario, string $vendedores): array
    {
        $anoFiltroActual = substr($fechaFiltro, 0, 4);
        $mesFiltroActual = substr($fechaFiltro, 4, 2);
        $anoFiltroAnterior = $anoFiltroActual - 1;
        if ($vendedores == 1) {
            $sql = "WITH CTET1 AS (SELECT T2.CODSEC CODSEC,T1.CODCIA ID,T1.CODCIA CODCIA, T3.NOMCIA COMDES, T1.ANO1 ANO1, T1.ANO2 ANO2,
            (T1.ANO1-T1.ANO2) VARIA, ' ' AS MON,'0' AS VENDEDOR FROM(SELECT ANO1.CODCIA, COALESCE(SUM(ANO1.CANUNI), 0) AS ANO1,
            COALESCE(ANO2.CANUNI, 0) AS ANO2
                  FROM LBPRDDAT/LO0913 AS ANO1
                  LEFT JOIN (SELECT CODCIA, SUM(CANUNI) AS CANUNI
                 FROM LBPRDDAT/LO0913
                 WHERE ANOPRO=" . $anoFiltroAnterior . " AND MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                 GROUP BY CODCIA) AS ANO2
                  ON ANO1.CODCIA = ANO2.CODCIA
                  WHERE ANO1.ANOPRO=" . $anoFiltroActual . " AND ANO1.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                  GROUP BY ANO1.CODCIA, ANO2.CANUNI) AS T1
            INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
            INNER JOIN LBPRDDAT/LO0705 AS T3 ON T3.CODCIA = T1.CODCIA
            INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = T1.CODCIA
            WHERE 1=1 " . $compFiltro . "  AND DETA16.DETUSU ='" . $usuario . "' AND DETA16.DETPR1 = 'LO1512P'
            ORDER BY CODSEC),
            CTET2 AS (SELECT T2.CODSEC,T1.CODCIA ID,T1.CODCIA CODCIA,T3.MAENO3 COMDES,
            T6.RELUS7 AS MON, COALESCE(T1.ANO1,0) ANO1,COALESCE(T1.ANO2,0) ANO2,(T1.ANO1 - T1.ANO2) AS VARIA,'2' AS VENDEDOR
            FROM (SELECT ANO1.CODCIA,ANO1.CODVEN,(FLOOR(ANO1.CANTID) * 12) + ROUND((ANO1.CANTID - FLOOR(ANO1.CANTID)) * 100)  AS ANO1,
            (FLOOR(ANO2.CANTID) * 12) + ROUND((ANO2.CANTID - FLOOR(ANO2.CANTID)) * 100) AS ANO2
            FROM (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.CANTID,0)) CANTID
            FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO161602 AS A2
            ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroActual . " AND A2.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
            GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO1
            INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.CANTID,0)) CANTID
            FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO161602 AS A2
            ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroAnterior . "

            AND A2.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
            GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO2
            ON ANO1.CODCIA = ANO2.CODCIA AND ANO1.CODVEN = ANO2.CODVEN) AS T1
            INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
            INNER JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
            INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
            WHERE  T1.CODCIA NOT IN(77,54) " . $compFiltro . "
            ORDER BY T2.CODSEC,T1.CODCIA)

            SELECT CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR, COUNT(*) OVER() AS TOTALROWS
            FROM(
            (SELECT CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR FROM CTET1 ORDER BY CODSEC, ID)
            UNION ALL (
            (SELECT CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR FROM CTET2 ORDER BY CODSEC, ID)
             UNION ALL
                (
                SELECT CTET1.CODSEC,CTET1.ID,CTET1.ID AS CODCIA,'VENTAS NORMALES' AS COMDES,CTET1.MON,(CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2, (CTET1.VARIA - COALESCE(CTET2.VARIA,0)) AS VARIA,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2,SUM(VARIA) VARIA
                 FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                 ORDER BY CTET1.CODSEC, CTET1.ID
                )
            ) ORDER BY CODSEC, ID)AS T INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
            WHERE T3.DETUSU = '" . $usuario . "' AND T3.DETPR1 = 'LO1512P'
            GROUP BY CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR ORDER BY CODSEC, ID,VENDEDOR,COMDES";


        } else {
            $sql = "SELECT T2.CODSEC CODSEC,T1.CODCIA ID, T3.NOMCIA COMDES, T1.ANO1 ANO1, T1.ANO2 ANO2,
            (T1.ANO1-T1.ANO2) VARIA, ' ' AS MON FROM(SELECT ANO1.CODCIA, COALESCE(SUM(ANO1.CANUNI), 0) AS ANO1,
            COALESCE(ANO2.CANUNI, 0) AS ANO2
                  FROM LBPRDDAT/LO0913 AS ANO1
                  LEFT JOIN (SELECT CODCIA, SUM(CANUNI) AS CANUNI
                 FROM LBPRDDAT/LO0913
                 WHERE ANOPRO=" . $anoFiltroAnterior . " AND MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                 GROUP BY CODCIA) AS ANO2
                  ON ANO1.CODCIA = ANO2.CODCIA
                  WHERE ANO1.ANOPRO=" . $anoFiltroActual . " AND ANO1.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                  GROUP BY ANO1.CODCIA, ANO2.CANUNI) AS T1
            INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
            INNER JOIN LBPRDDAT/LO0705 AS T3 ON T3.CODCIA = T1.CODCIA
            INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = T1.CODCIA
            WHERE 1=1 " . $compFiltro . "  AND DETA16.DETUSU ='" . $usuario . "' AND DETA16.DETPR1 = 'LO1512P'
            ORDER BY CODSEC";
        }

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['COMDES'] = trim(utf8_encode($row['COMDES']));
            $row['ANO1'] = (float) $row['ANO1'];
            $row['ANO2'] = (float) $row['ANO2'];
            $row['VARIA'] = (float) $row['VARIA'];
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
    //PROMEDIOS
    private function listUnidades3(string $fechaFiltro, string $compFiltro, string $usuario, string $vendedores): array
    {
        $anoFiltroActual = substr($fechaFiltro, 0, 4);
        $mesFiltroActual = substr($fechaFiltro, 4, 2);
        $anoFiltroAnterior = $anoFiltroActual - 1;
        if ($vendedores == 1) {
            $sql = "WITH CTET1 AS (SELECT CODSEC, ID,CODCIA, COMDES, MON, PRODIA, PROMES, PROANO, PROANO2, DIATRA, MESTRA, ANOTRA, ANO2TRA, SUBDIA, SUBMES, ANO1, ANO2,'0' AS VENDEDOR
            FROM(SELECT TRA.CODSEC,TRA.ID ID,TRA.ID CODCIA,TRA.COMDES COMDES,' ' AS MON, (UNIDM.SUBDIA/TRA.DIATRA) PRODIA,
          (UNIDM.SUBMES/TRA.MESTRA) PROMES, (UNIANO.ANO1/TRA.ANOTRA) PROANO,(UNIANO.ANO2/TRA.ANO2TRA) PROANO2,
          TRA.DIATRA DIATRA, TRA.MESTRA MESTRA, TRA.ANOTRA ANOTRA, TRA.ANO2TRA ANO2TRA,
          UNIDM.SUBDIA SUBDIA, UNIDM.SUBMES SUBMES, UNIANO.ANO1 ANO1, UNIANO.ANO2
          FROM(SELECT CODSEC,ID,COMDES,MON, COALESCE(TRA.NUMTRA, 0) DIATRA, MESTRA, ANOTRA, ANO2TRA
          FROM (
              SELECT T7.CODSEC CODSEC, T1.CODCIA ID, T4.NOMCIA COMDES, T5.RELUS7 MON, MESTRA, ANOTRA, ANO2TRA
              FROM (
                  SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS MESTRA
                  FROM lbprddat/LO0849 AS T1
                  RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . $mesFiltroActual . "01' AND '" . $anoFiltroActual . $mesFiltroActual . "31'
                  GROUP BY T2.CODCIA
              ) AS T1
              INNER JOIN (
                  SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANOTRA
                  FROM lbprddat/LO0849 AS T1
                  RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . "0101' AND '" . ($anoFiltroActual) . $mesFiltroActual . "31'

                  GROUP BY T2.CODCIA
              ) AS T2 ON T1.CODCIA =T2.CODCIA
              INNER JOIN (
                  SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANO2TRA
                  FROM lbprddat/LO0849 AS T1
                  RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroAnterior . "0101' AND '" . $anoFiltroAnterior . $mesFiltroActual . "31'
                  GROUP BY T2.CODCIA
              ) AS T3 ON T1.CODCIA=T3.CODCIA
              INNER JOIN LBPRDDAT/LO0705 AS T4 ON T4.CODCIA=T1.CODCIA
              INNER JOIN LBPRDDAT/RELAR4 AS T5 ON T5.RELCO2=T1.CODCIA
              INNER JOIN LBPRDDAT/DETA1699 AS T6 ON T6.DETC90=T1.CODCIA
              INNER JOIN LBPRDDAT/LO0686 AS T7 ON T7.CODCIA=T1.CODCIA
              WHERE T6.DETUSU='" . $usuario . "' AND T6.DETPR1 = 'LO1512P'
              ORDER BY T7.CODSEC
          ) AS TF
          LEFT OUTER JOIN lbprddat/LO0849 AS TRA
          ON TF.ID = TRA.CODCIA AND TRA.FECPRO=" . $fechaFiltro . " ORDER BY CODSEC)AS TRA
          INNER JOIN
          (SELECT COD.CODSEC CODSEC,MES.CODCIA ID,DES.NOMCIA COMDES, ' ' AS MON,
          MES.CANUNI AS SUBMES, COALESCE(DIA.CANUNI, 0) AS SUBDIA
          FROM lbprddat/LO0913 AS MES
          LEFT JOIN lbprddat/LO0912 AS DIA
          ON DIA.CODCIA = MES.CODCIA AND DIA.FECPRO=" . $fechaFiltro . "
          INNER JOIN LBPRDDAT/LO0686 AS COD ON COD.CODCIA = MES.CODCIA
          INNER JOIN LBPRDDAT/LO0705 AS DES ON DES.CODCIA = MES.CODCIA
          WHERE MES.ANOPRO=" . $anoFiltroActual . " AND MES.MESPRO=" . $mesFiltroActual . "
          ORDER BY COD.CODSEC) AS UNIDM ON UNIDM.ID=TRA.ID
          INNER JOIN
           (SELECT T2.CODSEC CODSEC,T1.CODCIA ID, T3.NOMCIA COMDES, T1.ANO1, T1.ANO2,
          (T1.ANO1-T1.ANO2) VARIA, ' ' AS MON FROM(SELECT ANO1.CODCIA, COALESCE(SUM(ANO1.CANUNI), 0) AS ANO1,
          COALESCE(ANO2.CANUNI, 0) AS ANO2
                FROM LBPRDDAT/LO0913 AS ANO1
                LEFT JOIN (SELECT CODCIA, SUM(CANUNI) AS CANUNI
               FROM LBPRDDAT/LO0913
               WHERE ANOPRO=" . $anoFiltroAnterior . " AND MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
               GROUP BY CODCIA) AS ANO2
                ON ANO1.CODCIA = ANO2.CODCIA
                WHERE ANO1.ANOPRO=" . $anoFiltroActual . " AND ANO1.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                GROUP BY ANO1.CODCIA, ANO2.CANUNI) AS T1
          INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
          INNER JOIN LBPRDDAT/LO0705 AS T3 ON T3.CODCIA = T1.CODCIA
          ORDER BY T2.CODSEC)AS UNIANO ON UNIANO.ID=TRA.ID)AS T1  INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = T1.CODCIA
           WHERE 1=1 " . $compFiltro . " AND DETA16.DETUSU ='" . $usuario . "' AND DETA16.DETPR1 = 'LO1512P' ORDER BY CODSEC),

        CTET2 AS (SELECT CODSEC,ID,CODCIA,COMDES,MON,IFNULL((SUBDIA/DIATRA),0) PRODIA,IFNULL((SUBMES/MESTRA),0) PROMES,
        IFNULL((ANO1/ANOTRA),0) PROANO,IFNULL((ANO2/ANO2TRA),0) PROANO2,
        DIATRA,MESTRA,ANOTRA,ANO2TRA,SUBDIA,SUBMES,ANO1,ANO2,'2' AS VENDEDOR
         FROM (SELECT T2.CODSEC,T1.CODCIA ID,T1.CODCIA CODCIA,T3.MAENO3 COMDES,
        ' ' AS MON, COALESCE(T1.DIATRA,0) DIATRA,COALESCE(T1.MESTRA,0) MESTRA,COALESCE(T1.ANO1TRA,0) ANOTRA,COALESCE(T1.ANO2TRA,0) ANO2TRA,
        T1.SUBDIA,T1.SUBMES,COALESCE(T1.ANO1,0) ANO1,COALESCE(T1.ANO2,0) ANO2
        FROM (SELECT ANO1.CODCIA,ANO1.CODVEN,DIAS.DIATRA, DIAS.MESTRA,ANO1.CANTRA AS ANO1TRA,ANO2.CANTRA AS ANO2TRA,
         (FLOOR(ANO1.CANTID) * 12) + ROUND((ANO1.CANTID - FLOOR(ANO1.CANTID)) * 100)  AS ANO1,
        (FLOOR(ANO2.CANTID) * 12) + ROUND((ANO2.CANTID - FLOOR(ANO2.CANTID)) * 100) AS ANO2, DIAS.SUBDIA SUBDIA, DIAS.SUBMES SUBMES
        FROM (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.CANTID,0)) CANTID, SUM(COALESCE(A2.CANTRA,0)) CANTRA
        FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO161602 AS A2
        ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroActual . " AND A2.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
        GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO1
        INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.CANTID,0)) CANTID, SUM(COALESCE(A2.CANTRA,0)) CANTRA
        FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO161602 AS A2
        ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroAnterior . " AND A2.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
        GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO2
        ON ANO1.CODCIA = ANO2.CODCIA AND ANO1.CODVEN = ANO2.CODVEN
        INNER JOIN (SELECT DIA.CODCIA,DIA.CODVEN,(FLOOR(DIA.CANTID) * 12) + ROUND((DIA.CANTID - FLOOR(DIA.CANTID)) * 100) SUBDIA,
        (FLOOR(MES.CANTID) * 12) + ROUND((MES.CANTID - FLOOR(MES.CANTID)) * 100) SUBMES,DIA.CANTRA AS DIATRA, MES.CANTRA AS MESTRA FROM (
        SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.CANTID,0)) CANTID, SUM(COALESCE(A2.CANTRA,0)) CANTRA
        FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO1617 AS A2
        ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.FECPRO=  " . $fechaFiltro . "
        GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS DIA
        INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.CANTID,0)) CANTID, SUM(COALESCE(A2.CANTRA,0)) CANTRA
        FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/lo161602 AS A2
        ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroActual . "
        AND A2.MESPRO=" . $mesFiltroActual . " GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS MES
        ON DIA.CODCIA = MES.CODCIA AND DIA.CODVEN=MES.CODVEN) AS DIAS
        ON DIAS.CODCIA=ANO1.CODCIA AND DIAS.CODVEN=ANO1.CODVEN) AS T1
        INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
        INNER JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
        WHERE  T1.CODCIA NOT IN(77,54) " . $compFiltro . "
        ORDER BY T2.CODSEC,T1.CODCIA) AS T
        ORDER BY CODSEC, ID)

        SELECT CODSEC,ID,ID AS CODCIA,COMDES,MON,PRODIA,PROMES,PROANO,PROANO2,DIATRA,MESTRA,ANOTRA,ANO2TRA,SUBDIA,SUBMES,ANO1,ANO2, VENDEDOR, COUNT(*) OVER() AS TOTALROWS FROM (
            SELECT CODSEC,ID,COMDES,MON,(SUBDIA/DIATRA)PRODIA,(SUBMES/MESTRA)PROMES,(ANO1/ANOTRA)PROANO,(ANO2/ANO2TRA)PROANO2,DIATRA,MESTRA,ANOTRA,ANO2TRA,SUBDIA,SUBMES,ANO1,ANO2,VENDEDOR
            FROM (
                    (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,ANO1,ANO2,DIATRA,MESTRA,ANOTRA,ANO2TRA,VENDEDOR FROM CTET1 ORDER BY CODSEC,ID)
                     UNION ALL
                    (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,ANO1,ANO2,DIATRA,MESTRA,ANOTRA,ANO2TRA,VENDEDOR FROM CTET2 ORDER BY CODSEC,ID)
                    UNION ALL
                    (
                    SELECT CTET1.CODSEC,CTET1.ID,'VENTAS NORMALES' AS COMDES,CTET1.MON,
                    (CTET1.SUBDIA - COALESCE(CTET2.SUBDIA,0)) AS SUBDIA,
                    (CTET1.SUBMES - COALESCE(CTET2.SUBMES,0)) AS SUBMES,
                    (CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                    (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2,
                    (CTET1.DIATRA - COALESCE(CTET2.DIATRA,0)) AS DIATRA,
                    (CTET1.MESTRA - COALESCE(CTET2.MESTRA,0)) AS MESTRA,
                    (CTET1.ANOTRA - COALESCE(CTET2.ANOTRA,0)) AS ANOTRA,
                    (CTET1.ANO2TRA - COALESCE(CTET2.ANO2TRA,0)) AS ANO2TRA,
                     '1' AS VENDEDOR FROM CTET1 INNER JOIN
                    (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2,SUM(SUBDIA) SUBDIA,SUM(SUBMES) SUBMES,SUM(DIATRA) DIATRA,SUM(MESTRA) MESTRA,SUM(ANOTRA) ANOTRA,SUM(ANO2TRA) ANO2TRA
                     FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                     ORDER BY CTET1.CODSEC, CTET1.ID
                    )
            )) AS T INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
            WHERE T3.DETUSU = '" . $usuario . "' AND T3.DETPR1 = 'LO1512P'
            ORDER BY CODSEC, ID,VENDEDOR,COMDES";
        } else {
            $sql = "SELECT CODSEC, ID,CODCIA, COMDES, MON, PRODIA, PROMES, PROANO, PROANO2, DIATRA, MESTRA, ANOTRA, ANO2TRA, SUBDIA, SUBMES, ANO1, ANO2
            FROM(SELECT TRA.CODSEC,TRA.ID ID,TRA.ID CODCIA,TRA.COMDES COMDES,' ' AS MON, (UNIDM.SUBDIA/TRA.DIATRA) PRODIA,
          (UNIDM.SUBMES/TRA.MESTRA) PROMES, (UNIANO.ANO1/TRA.ANOTRA) PROANO,(UNIANO.ANO2/TRA.ANO2TRA) PROANO2,
          TRA.DIATRA DIATRA, TRA.MESTRA MESTRA, TRA.ANOTRA ANOTRA, TRA.ANO2TRA ANO2TRA,
          UNIDM.SUBDIA SUBDIA, UNIDM.SUBMES SUBMES, UNIANO.ANO1 ANO1, UNIANO.ANO2
          FROM(SELECT CODSEC,ID,COMDES,MON, COALESCE(TRA.NUMTRA, 0) DIATRA, MESTRA, ANOTRA, ANO2TRA
          FROM (
              SELECT T7.CODSEC CODSEC, T1.CODCIA ID, T4.NOMCIA COMDES, T5.RELUS7 MON, MESTRA, ANOTRA, ANO2TRA
              FROM (
                  SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS MESTRA
                  FROM lbprddat/LO0849 AS T1
                  RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . $mesFiltroActual . "01' AND '" . $anoFiltroActual . $mesFiltroActual . "31'
                  GROUP BY T2.CODCIA
              ) AS T1
              INNER JOIN (
                  SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANOTRA
                  FROM lbprddat/LO0849 AS T1
                  RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . "0101' AND '" . ($anoFiltroActual) . $mesFiltroActual . "31'

                  GROUP BY T2.CODCIA
              ) AS T2 ON T1.CODCIA =T2.CODCIA
              INNER JOIN (
                  SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANO2TRA
                  FROM lbprddat/LO0849 AS T1
                  RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroAnterior . "0101' AND '" . $anoFiltroAnterior . $mesFiltroActual . "31'
                  GROUP BY T2.CODCIA
              ) AS T3 ON T1.CODCIA=T3.CODCIA
              INNER JOIN LBPRDDAT/LO0705 AS T4 ON T4.CODCIA=T1.CODCIA
              INNER JOIN LBPRDDAT/RELAR4 AS T5 ON T5.RELCO2=T1.CODCIA
              INNER JOIN LBPRDDAT/DETA1699 AS T6 ON T6.DETC90=T1.CODCIA
              INNER JOIN LBPRDDAT/LO0686 AS T7 ON T7.CODCIA=T1.CODCIA
              WHERE T6.DETUSU='" . $usuario . "' AND T6.DETPR1 = 'LO1512P'
              ORDER BY T7.CODSEC
          ) AS TF
          LEFT OUTER JOIN lbprddat/LO0849 AS TRA
          ON TF.ID = TRA.CODCIA AND TRA.FECPRO=" . $fechaFiltro . " ORDER BY CODSEC)AS TRA
          INNER JOIN
          (SELECT COD.CODSEC CODSEC,MES.CODCIA ID,DES.NOMCIA COMDES, ' ' AS MON,
          MES.CANUNI AS SUBMES, COALESCE(DIA.CANUNI, 0) AS SUBDIA
          FROM lbprddat/LO0913 AS MES
          LEFT JOIN lbprddat/LO0912 AS DIA
          ON DIA.CODCIA = MES.CODCIA AND DIA.FECPRO=" . $fechaFiltro . "
          INNER JOIN LBPRDDAT/LO0686 AS COD ON COD.CODCIA = MES.CODCIA
          INNER JOIN LBPRDDAT/LO0705 AS DES ON DES.CODCIA = MES.CODCIA
          WHERE MES.ANOPRO=" . $anoFiltroActual . " AND MES.MESPRO=" . $mesFiltroActual . "
          ORDER BY COD.CODSEC) AS UNIDM ON UNIDM.ID=TRA.ID
          INNER JOIN
           (SELECT T2.CODSEC CODSEC,T1.CODCIA ID, T3.NOMCIA COMDES, T1.ANO1, T1.ANO2,
          (T1.ANO1-T1.ANO2) VARIA, ' ' AS MON FROM(SELECT ANO1.CODCIA, COALESCE(SUM(ANO1.CANUNI), 0) AS ANO1,
          COALESCE(ANO2.CANUNI, 0) AS ANO2
                FROM LBPRDDAT/LO0913 AS ANO1
                LEFT JOIN (SELECT CODCIA, SUM(CANUNI) AS CANUNI
               FROM LBPRDDAT/LO0913
               WHERE ANOPRO=" . $anoFiltroAnterior . " AND MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
               GROUP BY CODCIA) AS ANO2
                ON ANO1.CODCIA = ANO2.CODCIA
                WHERE ANO1.ANOPRO=" . $anoFiltroActual . " AND ANO1.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                GROUP BY ANO1.CODCIA, ANO2.CANUNI) AS T1
          INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
          INNER JOIN LBPRDDAT/LO0705 AS T3 ON T3.CODCIA = T1.CODCIA
          ORDER BY T2.CODSEC)AS UNIANO ON UNIANO.ID=TRA.ID)AS T1  INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = T1.CODCIA
           WHERE 1=1 " . $compFiltro . " AND DETA16.DETUSU ='" . $usuario . "' AND DETA16.DETPR1 = 'LO1512P' ORDER BY CODSEC";
        }

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['COMDES'] = trim(utf8_encode($row['COMDES']));
            $row['PRODIA'] = (float) $row['PRODIA'];
            $row['PROMES'] = (float) $row['PROMES'];
            $row['PROANO'] = (float) $row['PROANO'];
            $row['PROANO2'] = (float) $row['PROANO2'];
            $row['DIATRA'] = (float) $row['DIATRA'];
            $row['MESTRA'] = (float) $row['MESTRA'];
            $row['ANOTRA'] = (float) $row['ANOTRA'];
            $row['ANO2TRA'] = (float) $row['ANO2TRA'];
            $row['SUBDIA'] = (float) $row['SUBDIA'];
            $row['SUBMES'] = (float) $row['SUBMES'];
            $row['ANO1'] = (float) $row['ANO1'];
            $row['ANO2'] = (float) $row['ANO2'];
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
    //////////////////////////
    /* REGION TRANSACCIONES */
    //DIA Y MES
    private function listTransacciones1(string $fechaFiltro, string $compFiltro, string $usuario, string $vendedores): array
    {
        $anoFiltroActual = substr($fechaFiltro, 0, 4);
        $mesFiltroActual = substr($fechaFiltro, 4, 2);
        $anoFiltroAnterior = $anoFiltroActual - 1;
        if ($vendedores == 1) {
            $sql = "WITH CTET1 AS (SELECT CODSEC,ID,CODCIA,COMDES,MON,SUBDIA,SUBMES,'0' AS VENDEDOR FROM(SELECT CODSEC,ID, ID CODCIA, COMDES,' ' AS MON, COALESCE(TRA.NUMTRA, 0) SUBDIA, MESTRA SUBMES
            FROM (SELECT T7.CODSEC CODSEC, T1.CODCIA ID, T1.CODCIA, T4.NOMCIA COMDES, T5.RELUS7 MON, MESTRA
                FROM (SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS MESTRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . $mesFiltroActual . "01' AND '" . $anoFiltroActual . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA
                ) AS T1
                INNER JOIN (
                    SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANOTRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . "0101' AND '" . ($anoFiltroActual) . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA
                ) AS T2 ON T1.CODCIA =T2.CODCIA
                INNER JOIN (
                    SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANO2TRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroAnterior . "0101' AND '" . $anoFiltroAnterior . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA) AS T3 ON T1.CODCIA=T3.CODCIA
                INNER JOIN LBPRDDAT/LO0705 AS T4 ON T4.CODCIA=T1.CODCIA
                INNER JOIN LBPRDDAT/RELAR4 AS T5 ON T5.RELCO2=T1.CODCIA
                INNER JOIN LBPRDDAT/DETA1699 AS T6 ON T6.DETC90=T1.CODCIA
                INNER JOIN LBPRDDAT/LO0686 AS T7 ON T7.CODCIA=T1.CODCIA
                WHERE T6.DETUSU='" . $usuario . "' AND T6.DETPR1 = 'LO1512P'
                ORDER BY T7.CODSEC
            ) AS TF
            LEFT OUTER JOIN lbprddat/LO0849 AS TRA
            ON TF.ID = TRA.CODCIA AND TRA.FECPRO=" . $fechaFiltro . "  ORDER BY CODSEC)AS T1 WHERE 1=1 " . $compFiltro . " ORDER BY CODSEC),

            CTET2 AS (SELECT T2.CODSEC,T1.CODCIA ID,COALESCE (T3.MAENO3,'VENTAS NORMAL') COMDES,
            ' 'AS MON,COALESCE(T1.SUBDIA,0) SUBDIA, COALESCE(T1.SUBMES,0) SUBMES,'2' AS VENDEDOR
            FROM  (SELECT DIA.CODCIA,DIA.CODVEN,DIA.CANTRA SUBDIA,MES.CANTRA SUBMES FROM (
            SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.CANTRA,0)) CANTRA
            FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO1617 AS A2
            ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.FECPRO=  " . $fechaFiltro . "
            GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS DIA
            INNER JOIN (SELECT A1.CODCIA, A1.CODVEN,
            SUM(COALESCE(A2.CANTRA,0)) CANTRA FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/lo161602 AS A2
            ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroActual . "
            AND A2.MESPRO=" . $mesFiltroActual . " GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS MES
            ON DIA.CODCIA = MES.CODCIA AND DIA.CODVEN=MES.CODVEN) AS T1
            INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
            LEFT JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
            WHERE  T1.CODCIA NOT IN(77,54)  " . $compFiltro . " ORDER BY CODSEC,ID)

            SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,VENDEDOR, COUNT(*) OVER() AS TOTALROWS FROM(
            (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,VENDEDOR FROM CTET1)
            UNION ALL
            (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,VENDEDOR FROM CTET2)
            UNION ALL
            (SELECT CTET1.CODSEC,CTET1.ID,'VENTAS NORMALES' AS COMDES,CTET1.MON,(CTET1.SUBDIA - COALESCE(CTET2.SUBDIA,0)) AS SUBDIA,
            (CTET1.SUBMES - COALESCE(CTET2.SUBMES,0)) AS SUBMES,'1' AS VENDEDOR FROM CTET1 INNER JOIN
            (SELECT ID,SUM(SUBDIA) SUBDIA,SUM(SUBMES) SUBMES FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
            )
            ORDER BY CODSEC, ID) AS T INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
            WHERE T3.DETUSU = '" . $usuario . "' AND T3.DETPR1 = 'LO1512P'
            GROUP BY  CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,VENDEDOR ORDER BY CODSEC, ID,VENDEDOR,COMDES";
        } else {
            $sql = "SELECT CODSEC,ID,CODCIA,COMDES,MON,SUBDIA,SUBMES FROM(SELECT CODSEC,ID, ID CODCIA, COMDES,' ' AS MON, COALESCE(TRA.NUMTRA, 0) SUBDIA, MESTRA SUBMES
            FROM (SELECT T7.CODSEC CODSEC, T1.CODCIA ID, T1.CODCIA, T4.NOMCIA COMDES, T5.RELUS7 MON, MESTRA
                FROM (SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS MESTRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . $mesFiltroActual . "01' AND '" . $anoFiltroActual . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA
                ) AS T1
                INNER JOIN (
                    SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANOTRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . "0101' AND '" . ($anoFiltroActual) . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA
                ) AS T2 ON T1.CODCIA =T2.CODCIA
                INNER JOIN (
                    SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANO2TRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroAnterior . "0101' AND '" . $anoFiltroAnterior . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA) AS T3 ON T1.CODCIA=T3.CODCIA
                INNER JOIN LBPRDDAT/LO0705 AS T4 ON T4.CODCIA=T1.CODCIA
                INNER JOIN LBPRDDAT/RELAR4 AS T5 ON T5.RELCO2=T1.CODCIA
                INNER JOIN LBPRDDAT/DETA1699 AS T6 ON T6.DETC90=T1.CODCIA
                INNER JOIN LBPRDDAT/LO0686 AS T7 ON T7.CODCIA=T1.CODCIA
                WHERE T6.DETUSU='" . $usuario . "' AND T6.DETPR1 = 'LO1512P'
                ORDER BY T7.CODSEC
            ) AS TF
            LEFT OUTER JOIN lbprddat/LO0849 AS TRA
            ON TF.ID = TRA.CODCIA AND TRA.FECPRO=" . $fechaFiltro . "  ORDER BY CODSEC)AS T1 WHERE 1=1 " . $compFiltro . " ORDER BY CODSEC";
        }
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['COMDES'] = trim(utf8_encode($row['COMDES']));
            $row['SUBDIA'] = (float) $row['SUBDIA'];
            $row['SUBMES'] = (float) $row['SUBMES'];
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
    //ANUAL
    private function listTransacciones2(string $fechaFiltro, string $compFiltro, string $usuario, string $vendedores): array
    {
        $anoFiltroActual = substr($fechaFiltro, 0, 4);
        $mesFiltroActual = substr($fechaFiltro, 4, 2);
        $anoFiltroAnterior = $anoFiltroActual - 1;
        if ($vendedores == 1) {
            $sql = "WITH CTET1 AS (SELECT CODSEC, ID, CODCIA, COMDES, MON, ANO1,ANO2,VARIA,'0' AS VENDEDOR FROM(SELECT CODSEC,ID, ID CODCIA, COMDES,' ' AS MON, ANOTRA ANO1, ANO2TRA ANO2, (ANOTRA - ANO2TRA) VARIA
            FROM (SELECT T7.CODSEC CODSEC, T1.CODCIA ID, T4.NOMCIA COMDES, T5.RELUS7 MON, MESTRA, ANOTRA, ANO2TRA
            FROM (SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS MESTRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . $mesFiltroActual . "01' AND '" . $anoFiltroActual . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA
                ) AS T1
                INNER JOIN (
                    SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANOTRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . "0101' AND '" . ($anoFiltroActual) . $mesFiltroActual . "31'

                    GROUP BY T2.CODCIA
                ) AS T2 ON T1.CODCIA =T2.CODCIA
                INNER JOIN (
                    SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANO2TRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroAnterior . "0101' AND '" . $anoFiltroAnterior . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA
                ) AS T3 ON T1.CODCIA=T3.CODCIA
                INNER JOIN LBPRDDAT/LO0705 AS T4 ON T4.CODCIA=T1.CODCIA
                INNER JOIN LBPRDDAT/RELAR4 AS T5 ON T5.RELCO2=T1.CODCIA
                INNER JOIN LBPRDDAT/DETA1699 AS T6 ON T6.DETC90=T1.CODCIA
                INNER JOIN LBPRDDAT/LO0686 AS T7 ON T7.CODCIA=T1.CODCIA
                WHERE T6.DETUSU='" . $usuario . "' AND T6.DETPR1 = 'LO1512P'  " . $compFiltro . "
                ORDER BY T7.CODSEC
            ) AS TF
            LEFT OUTER JOIN lbprddat/LO0849 AS TRA
            ON TF.ID = TRA.CODCIA AND TRA.FECPRO=" . $fechaFiltro . " ORDER BY CODSEC)AS T1 WHERE 1=1 " . $compFiltro . " ORDER BY CODSEC),
            CTET2 AS (SELECT T2.CODSEC,T1.CODCIA ID,T1.CODCIA CODCIA,T3.MAENO3 COMDES,
            T6.RELUS7 AS MON, COALESCE(T1.ANO1,0) ANO1,COALESCE(T1.ANO2,0) ANO2,(T1.ANO1 - T1.ANO2) AS VARIA,'2' AS VENDEDOR
            FROM (SELECT ANO1.CODCIA,ANO1.CODVEN,ANO1.CANTRA AS ANO1,ANO2.CANTRA AS ANO2
            FROM (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.CANTRA,0)) CANTRA
            FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO161602 AS A2
            ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroActual . " AND A2.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
            GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO1
            INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.CANTRA,0)) CANTRA
            FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO161602 AS A2
            ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroAnterior . "

            AND A2.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
            GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO2
            ON ANO1.CODCIA = ANO2.CODCIA AND ANO1.CODVEN = ANO2.CODVEN) AS T1
            INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
            INNER JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
            INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
            WHERE  T1.CODCIA NOT IN(77,54) " . $compFiltro . "
            ORDER BY T2.CODSEC,T1.CODCIA)

            SELECT CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR, COUNT(*) OVER() AS TOTALROWS
            FROM(
            (SELECT CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR FROM CTET1 ORDER BY CODSEC, ID)
            UNION ALL (
            (SELECT CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR FROM CTET2 ORDER BY CODSEC, ID)
             UNION ALL
                (
                SELECT CTET1.CODSEC,CTET1.ID,CTET1.ID AS CODCIA,'VENTAS NORMALES' AS COMDES,CTET1.MON,(CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2, (CTET1.VARIA - COALESCE(CTET2.VARIA,0)) AS VARIA,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2,SUM(VARIA) VARIA
                 FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                 ORDER BY CTET1.CODSEC, CTET1.ID
                )
            ) ORDER BY CODSEC, ID) AS T INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
            WHERE T3.DETUSU = '" . $usuario . "' AND T3.DETPR1 = 'LO1512P'
            GROUP BY CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR ORDER BY CODSEC, ID,VENDEDOR,COMDES

            ";

        } else {
            $sql = "SELECT CODSEC, ID, CODCIA, COMDES, MON, ANO1,ANO2,VARIA FROM(SELECT CODSEC,ID, ID CODCIA, COMDES,' ' AS MON, ANOTRA ANO1, ANO2TRA ANO2, (ANOTRA - ANO2TRA) VARIA
            FROM (SELECT T7.CODSEC CODSEC, T1.CODCIA ID, T4.NOMCIA COMDES, T5.RELUS7 MON, MESTRA, ANOTRA, ANO2TRA
            FROM (SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS MESTRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . $mesFiltroActual . "01' AND '" . $anoFiltroActual . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA
                ) AS T1
                INNER JOIN (
                    SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANOTRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroActual . "0101' AND '" . ($anoFiltroActual) . $mesFiltroActual . "31'

                    GROUP BY T2.CODCIA
                ) AS T2 ON T1.CODCIA =T2.CODCIA
                INNER JOIN (
                    SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANO2TRA
                    FROM lbprddat/LO0849 AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA AND T1.FECPRO BETWEEN '" . $anoFiltroAnterior . "0101' AND '" . $anoFiltroAnterior . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA
                ) AS T3 ON T1.CODCIA=T3.CODCIA
                INNER JOIN LBPRDDAT/LO0705 AS T4 ON T4.CODCIA=T1.CODCIA
                INNER JOIN LBPRDDAT/RELAR4 AS T5 ON T5.RELCO2=T1.CODCIA
                INNER JOIN LBPRDDAT/DETA1699 AS T6 ON T6.DETC90=T1.CODCIA
                INNER JOIN LBPRDDAT/LO0686 AS T7 ON T7.CODCIA=T1.CODCIA
                WHERE T6.DETUSU='" . $usuario . "' AND T6.DETPR1 = 'LO1512P'
                ORDER BY T7.CODSEC
            ) AS TF
            LEFT OUTER JOIN lbprddat/LO0849 AS TRA
            ON TF.ID = TRA.CODCIA AND TRA.FECPRO=" . $fechaFiltro . " ORDER BY CODSEC)AS T1 WHERE 1=1 " . $compFiltro . " ORDER BY CODSEC";
        }
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ANO1'] = (float) $row['ANO1'];
            $row['ANO2'] = (float) $row['ANO2'];
            $row['VARIA'] = (float) $row['VARIA'];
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
    //////////////////////////
    /* REGION VALORES MONETARIOS */
    //DIA Y MES
    private function listValores1(string $fechaFiltro, string $compFiltro, string $usuario, string $case, string $vendedores): array
    {
        $tablaDIA = "";
        $tablaMES = "";
        $tablaDIAV = "";
        $tablaMESV = "";
        if ($case == 3) {
            $tablaDIA = "LO0710";
            $tablaMES = "LO0711";
            $tablaDIAV = "LO1617";
            $tablaMESV = "LO161602";
        } else if ($case == 4) {
            $tablaDIA = "LO0849";
            $tablaMES = "LO0850";
            $tablaDIAV = "LO1518";
            $tablaMESV = "LO161501";
        }
        $anoFiltroActual = substr($fechaFiltro, 0, 4);
        $mesFiltroActual = substr($fechaFiltro, 4, 2);
        $anoFiltroAnterior = $anoFiltroActual - 1;
        $mesFiltroAnterior = $mesFiltroActual - 1;
        $anoFiltroComodin = $anoFiltroActual;
        if ($mesFiltroAnterior == 0) {
            $mesFiltroAnterior = 12;
            $anoFiltroComodin = $anoFiltroActual - 1;
        }


        $sql = "";
        if ($vendedores == 1) {
            $sql = "
                WITH CTET1 AS (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,SUBMES3,VENDEDOR FROM (
                    SELECT T2.CODSEC,T1.CODCIA AS ID,T1.NOMCIA AS COMDES,T6.RELUS7 AS MON,
                    COALESCE(T4.SUBTOT, 0) AS SUBDIA,COALESCE(T5.SUBTOT, 0) AS SUBMES,
                    COALESCE(T7.SUBTOT, 0) AS SUBMES2,COALESCE(T8.SUBTOT, 0) AS SUBMES3,'0' AS VENDEDOR
                    FROM LBPRDDAT/LO0705 AS T1 INNER JOIN LBPRDDAT/LO0686 AS T2
                    ON T2.CODCIA = T1.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3
                    ON T3.DETC90 = T1.CODCIA LEFT JOIN (SELECT CODCIA, SUM(total) AS SUBTOT
                    FROM (SELECT CODCIA,VENDIA AS total FROM LBPRDDAT/LO2132 WHERE FECFAC =  " . $fechaFiltro . "
                    UNION ALL SELECT CODCIA,SUBTOT AS total FROM LBPRDDAT/" . $tablaDIA . " WHERE FECPRO =  " . $fechaFiltro . "
                    UNION ALL SELECT codcia,0 AS total FROM LBPRDDAT/" . $tablaDIA . " WHERE NOT EXISTS (

                    SELECT 1 FROM LBPRDDAT/" . $tablaDIA . " WHERE fecpro =  " . $fechaFiltro . ")) AS Total  GROUP BY CODCIA) AS T4
                    ON T4.CODCIA = T1.CODCIA LEFT JOIN (SELECT CODCIA, SUM(SUBTOT) AS
                    SUBTOT FROM (SELECT codcia, subtot FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroActual . " UNION ALL
                    SELECT codcia, 0 AS subtot FROM LBPRDDAT/" . $tablaMES . " WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . "
                    WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroActual . ")GROUP BY CODCIA) GROUP BY CODCIA ) AS T5
                    ON T5.CODCIA = T1.CODCIA LEFT JOIN (SELECT CODCIA, SUM(SUBTOT) AS SUBTOT FROM (SELECT codcia,subtot
                    FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO =" . $mesFiltroAnterior . " AND ANOPRO = " . $anoFiltroComodin . " UNION ALL SELECT codcia, 0 AS subtot FROM
                    LBPRDDAT/" . $tablaMES . " WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO =" . $mesFiltroAnterior . " AND ANOPRO = " . $anoFiltroComodin . ")
                    GROUP BY CODCIA) GROUP BY CODCIA ) AS T7 ON T7.CODCIA = T1.CODCIA LEFT JOIN

                    (SELECT CODCIA, SUM(SUBTOT) AS SUBTOT FROM (SELECT codcia, subtot FROM LBPRDDAT/" . $tablaMES . "
                    WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroAnterior . " UNION ALL SELECT codcia, 0 AS
                    subtot FROM LBPRDDAT/" . $tablaMES . " WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . "
                    WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroAnterior . ") GROUP BY CODCIA) GROUP BY CODCIA) AS T8 ON T8.CODCIA = T1.CODCIA
                    INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA WHERE T3.DETUSU = '" . $usuario . "'
                    AND T3.DETPR1 = 'LO1512P' " . $compFiltro . " ORDER BY T2.CODSEC)
                    ORDER BY CODSEC,ID),

                    CTET2 AS (SELECT T2.CODSEC,T1.CODCIA ID,COALESCE (T3.MAENO3,'VENTAS NORMAL') COMDES,
                    T6.RELUS7 AS MON,COALESCE(T1.SUBDIA,0) SUBDIA, COALESCE(T1.SUBMES,0) SUBMES,
                    T1.SUBMES2 SUBMES2, COALESCE(T1.SUBMES3,0) SUBMES3,'2' AS VENDEDOR
                    FROM  (SELECT DIA.CODCIA,DIA.CODVEN,DIA.VALOR SUBDIA,MES.VALOR SUBMES,MES2.VALOR SUBMES2,MES3.VALOR SUBMES3 FROM (
                    SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                    FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaDIAV . " AS A2
                    ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.FECPRO=  " . $fechaFiltro . "
                    GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS DIA
                    INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                    FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaMESV . " AS A2
                    ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroActual . "

                    AND A2.MESPRO= " . $mesFiltroActual . " GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS MES
                    ON DIA.CODCIA = MES.CODCIA AND DIA.CODVEN=MES.CODVEN
                    INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                    FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaMESV . " AS A2
                    ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroComodin . " AND A2.MESPRO=" . $mesFiltroAnterior . "
                    GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS MES2
                    ON DIA.CODCIA = MES2.CODCIA AND DIA.CODVEN=MES2.CODVEN
                    INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                    FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaMESV . " AS A2
                    ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroAnterior . " AND A2.MESPRO= " . $mesFiltroActual . "
                    GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS MES3
                    ON DIA.CODCIA = MES3.CODCIA AND DIA.CODVEN=MES3.CODVEN) AS T1

                    INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                    LEFT JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
                    INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
                    WHERE  T1.CODCIA NOT IN(77,54)  " . $compFiltro . "
                    ORDER BY CODSEC,ID)

                SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,(SUBMES - SUBMES2) AS SUBMES2VARIA,SUBMES3,(SUBMES - SUBMES3) AS SUBMES3VARIA,VENDEDOR, COUNT(*) OVER() AS TOTALROWS FROM(
                    (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,SUBMES3,VENDEDOR FROM CTET1)
                    UNION ALL
                    (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,SUBMES3,VENDEDOR FROM CTET2)
                    UNION ALL
                    (
                    SELECT CTET1.CODSEC,CTET1.ID,'VENTAS NORMALES' AS COMDES,CTET1.MON,(CTET1.SUBDIA - COALESCE(CTET2.SUBDIA,0)) AS SUBDIA,
                    (CTET1.SUBMES - COALESCE(CTET2.SUBMES,0)) AS SUBMES, (CTET1.SUBMES2 - COALESCE(CTET2.SUBMES2,0)) AS SUBMES2,
                    (CTET1.SUBMES3 -COALESCE(CTET2.SUBMES3,0)) AS SUBMES3,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                    (SELECT ID,SUM(SUBDIA) SUBDIA,SUM(SUBMES) SUBMES,SUM(SUBMES2) SUBMES2,
                    SUM(SUBMES3) SUBMES3 FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                    )
                 ORDER BY CODSEC, ID) AS T INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
                 WHERE T3.DETUSU = '" . $usuario . "' AND T3.DETPR1 = 'LO1512P'
                GROUP BY  CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,SUBMES3,VENDEDOR ORDER BY CODSEC, ID,VENDEDOR,COMDES";
        } else {
            $sql = "SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,(SUBMES - SUBMES2) AS SUBMES2VARIA,SUBMES3,(SUBMES - SUBMES3) AS SUBMES3VARIA,VENDEDOR,COUNT(*) OVER() TOTALROWS FROM(
                SELECT T2.CODSEC,T1.CODCIA AS ID,
                T1.NOMCIA AS COMDES,T6.RELUS7 AS MON, COALESCE(T4.SUBTOT,0) AS SUBDIA,
                COALESCE(T5.SUBTOT,0) AS SUBMES,COALESCE(T7.SUBTOT,0) AS SUBMES2,COALESCE(T8.SUBTOT,0) AS SUBMES3,
                '0' AS VENDEDOR FROM LBPRDDAT/LO0705 AS T1
                INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                LEFT JOIN (SELECT CODCIA, SUM(total) AS SUBTOT
                FROM (SELECT CODCIA,VENDIA AS total FROM LBPRDDAT/LO2132
                WHERE FECFAC=" . $fechaFiltro . " UNION ALL
                SELECT CODCIA as CODCIA,SUBTOT AS total FROM LBPRDDAT/" . $tablaDIA . " WHERE FECPRO=" . $fechaFiltro . "
                UNION ALL SELECT codcia,0 AS total FROM LBPRDDAT/" . $tablaDIA . "
                WHERE NOT EXISTS ( SELECT 1 FROM LBPRDDAT/" . $tablaDIA . " WHERE fecpro = " . $fechaFiltro . ")) AS Total
                GROUP BY CODCIA ) AS T4 ON T4.CODCIA = T1.CODCIA
                LEFT JOIN ( SELECT CODCIA, SUM(SUBTOT) SUBTOT FROM(
                SELECT codcia, subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO =" . $anoFiltroActual . " UNION ALL SELECT codcia, 0 AS subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO= " . $mesFiltroActual . " AND ANOPRO=" . $anoFiltroActual . " )GROUP BY CODCIA)GROUP BY CODCIA ORDER BY CODCIA) AS T5
                ON T5.CODCIA = T1.CODCIA
                LEFT JOIN ( SELECT CODCIA, SUM(SUBTOT) SUBTOT FROM(
                SELECT codcia, subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE MESPRO = " . $mesFiltroAnterior . " AND ANOPRO =" . $anoFiltroComodin . " UNION ALL SELECT codcia, 0 AS subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO= " . $mesFiltroAnterior . " AND ANOPRO=" . $anoFiltroComodin . " )GROUP BY CODCIA)GROUP BY CODCIA ORDER BY CODCIA) AS T7
                ON T7.CODCIA = T1.CODCIA
                LEFT JOIN ( SELECT CODCIA, SUM(SUBTOT) SUBTOT FROM(
                SELECT codcia, subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO =" . $anoFiltroAnterior . " UNION ALL SELECT codcia, 0 AS subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO= " . $mesFiltroActual . " AND ANOPRO=" . $anoFiltroAnterior . " )GROUP BY CODCIA)GROUP BY CODCIA ORDER BY CODCIA) AS T8
                ON T8.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/RELAR4 AS T6 ON
                T6.RELCO2 = T1.CODCIA WHERE T3.DETUSU='" . $usuario . "' AND T3.DETPR1 = 'LO1512P' " . $compFiltro . " ORDER BY T2.CODSEC
                )GROUP BY CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,SUBMES3,VENDEDOR ORDER BY T2.CODSEC";
        }

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['COMDES'] = trim(utf8_encode($row['COMDES']));
            $row['SUBDIA'] = (float) $row['SUBDIA'];
            $row['SUBMES'] = (float) $row['SUBMES'];
            $row['SUBMES2'] = (float) $row['SUBMES2'];
            $row['SUBMES2VARIA'] = (float) $row['SUBMES2VARIA'];
            $row['SUBMES3'] = (float) $row['SUBMES3'];
            $row['SUBMES3VARIA'] = (float) $row['SUBMES3VARIA'];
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
    //ANUAL
    private function listValores2(string $fechaFiltro, string $compFiltro, string $usuario, string $case, string $vendedores): array
    {
        $tablaDIA = "";
        $tablaMES = "";
        $tablaDIAV = "";
        $tablaMESV = "";
        if ($case == 3) {
            $tablaDIA = "LO0710";
            $tablaMES = "LO0711";
            $tablaDIAV = "LO1617";
            $tablaMESV = "LO161602";
        } else if ($case == 4) {
            $tablaDIA = "LO0849";
            $tablaMES = "LO0850";
            $tablaDIAV = "LO1518";
            $tablaMESV = "LO161501";
        }
        $anoFiltroActual = substr($fechaFiltro, 0, 4);
        $mesFiltroActual = substr($fechaFiltro, 4, 2);
        $anoFiltroAnterior = $anoFiltroActual - 1;
        $sql = "";
        if ($vendedores == 1) {
            $sql = "
                WITH CTET1 AS (SELECT CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,'0' VENDEDOR
                FROM (SELECT  T1.CODSEC CODSEC,T1.CODCIA ID,
                T1.CODCIA CODCIA, T3.NOMCIA COMDES,T4.RELUS7 MON,
                T1.ANO1 ANO1,COALESCE(T2.ANO2,0) ANO2, (T1.ANO1 - COALESCE(T2.ANO2,0)) VARIA
                FROM (SELECT T3.CODSEC,T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO1
                FROM lbprddat/LO0705 AS T2 LEFT JOIN  lbprddat/" . $tablaMES . " AS T1
                ON T1.CODCIA = T2.CODCIA AND T1.ANOPRO = " . $anoFiltroActual . "
                AND T1.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                LEFT JOIN lbprddat/LO0686 AS T3 ON T2.CODCIA = T3.CODCIA
                GROUP BY T2.CODCIA,T3.CODSEC) AS T1 LEFT JOIN (SELECT T3.CODSEC,T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO2
                FROM lbprddat/LO0705 AS T2 LEFT JOIN lbprddat/" . $tablaMES . " AS T1
                ON T1.CODCIA = T2.CODCIA AND
                T1.ANOPRO = " . $anoFiltroAnterior . " AND T1.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                LEFT JOIN lbprddat/LO0686 AS T3 ON T2.CODCIA = T3.CODCIA
                GROUP BY T2.CODCIA,T3.CODSEC) AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN lbprddat/LO0705 AS T3 ON T3.CODCIA = T1.CODCIA
                INNER JOIN lbprddat/RELAR4 AS T4 ON T4.RELCO2 = T1.CODCIA
                INNER JOIN lbprddat/DETA1699 AS T5 ON T5.DETC90 = T1.CODCIA WHERE
                T5.DETUSU = '" . $usuario . "' AND T5.DETPR1 = 'LO1512P') AS T1
                WHERE 1 = 1 " . $compFiltro . " ORDER BY CODSEC),

                CTET2 AS ( SELECT T2.CODSEC,T1.CODCIA ID,T1.CODCIA CODCIA,T3.MAENO3 COMDES,
                T6.RELUS7 AS MON, COALESCE(T1.ANO1,0) ANO1,COALESCE(T1.ANO2,0) ANO2,T1.VARIA,'2' AS VENDEDOR
                FROM (SELECT ANO1.CODCIA,ANO1.CODVEN,ANO1.VALOR AS ANO1, ANO2.VALOR AS ANO2, (ANO1.VALOR - ANO2.VALOR) AS VARIA
                FROM (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaMESV . " AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroActual . " AND A2.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO1
                INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaMESV . " AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroAnterior . " AND A2.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO2
                ON ANO1.CODCIA = ANO2.CODCIA AND ANO1.CODVEN = ANO2.CODVEN) AS T1
                INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
                INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
                WHERE  T1.CODCIA NOT IN(77,54)  " . $compFiltro . "
                ORDER BY T2.CODSEC,T1.CODCIA)

                SELECT CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR, COUNT(*) OVER() AS TOTALROWS
                FROM(
                (SELECT CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR FROM CTET1 ORDER BY CODSEC, ID)
                UNION ALL (
                (SELECT CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR FROM CTET2 ORDER BY CODSEC, ID)
                 UNION ALL
                    (
                    SELECT CTET1.CODSEC,CTET1.ID,CTET1.ID AS CODCIA,'VENTAS NORMALES' AS COMDES,CTET1.MON,(CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                    (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2, (CTET1.VARIA - COALESCE(CTET2.VARIA,0)) AS VARIA,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                    (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2,SUM(VARIA) VARIA
                     FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                     ORDER BY CTET1.CODSEC, CTET1.ID
                    )
                ) ORDER BY CODSEC, ID)AS T INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
                WHERE T3.DETUSU = '" . $usuario . "' AND T3.DETPR1 = 'LO1512P' AND T.ID<>67

                GROUP BY CODSEC, ID,CODCIA, COMDES,MON, ANO1, ANO2, VARIA,VENDEDOR ORDER BY CODSEC, ID,VENDEDOR,COMDES";
        } else {
            $sql = "SELECT CODSEC, ID,CODCIA, COMDES, MON, ANO1, ANO2, VARIA FROM (
                    SELECT T1.CODSEC CODSEC,T1.CODCIA ID,T1.CODCIA CODCIA, T3.NOMCIA COMDES,T4.RELUS7 MON,T1.ANO1 ANO1,T2.ANO2 ANO2,
                  (T1.ANO1 - T2.ANO2) VARIA
                  FROM (SELECT T3.CODSEC,T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO1
                  FROM lbprddat/" . $tablaMES . " AS T1
                  INNER JOIN LBPRDDAT/LO0686 AS T3 ON T1.CODCIA = T3.CODCIA
                  RIGHT JOIN LBPRDDAT/LO0705 AS T2
                  ON T1.CODCIA = T2.CODCIA
                  AND T1.ANOPRO = " . $anoFiltroActual . "
                  AND T1.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                  GROUP BY T2.CODCIA,T3.CODSEC) AS T1
                  INNER JOIN (SELECT T3.CODSEC,T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO2
                  FROM lbprddat/" . $tablaMES . " AS T1
                  INNER JOIN LBPRDDAT/LO0686 AS T3 ON T1.CODCIA = T3.CODCIA
                  RIGHT JOIN LBPRDDAT/LO0705 AS T2
                  ON T1.CODCIA = T2.CODCIA
                  AND T1.ANOPRO = " . $anoFiltroAnterior . "
                  AND T1.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                  GROUP BY T2.CODCIA,T3.CODSEC) AS T2
                  ON T2.CODCIA=T1.CODCIA INNER JOIN LBPRDDAT/LO0705 AS T3
                  ON T3.CODCIA=T1.CODCIA INNER JOIN LBPRDDAT/RELAR4 AS T4
                  ON T4.RELCO2=T1.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T5
                  ON T5.DETC90=T1.CODCIA
                  WHERE T5.DETUSU='" . $usuario . "' AND T5.DETPR1 = 'LO1512P') AS T1 WHERE 1=1 " . $compFiltro . " ORDER BY CODSEC";
        }

        $result = odbc_exec($this->db->getConnection(), $sql);

        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['COMDES'] = trim(utf8_encode($row['COMDES']));
            $row['ANO1'] = (float) $row['ANO1'];
            $row['ANO2'] = (float) $row['ANO2'];
            $row['VARIA'] = (float) $row['VARIA'];
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "SQL" => $sql, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    //PROMEDIO
    private function listValores3(string $fechaFiltro, string $compFiltro, string $usuario, string $case, string $vendedores): array
    {
        $tablaDIA = "";
        $tablaMES = "";
        $tablaDIAV = "";
        $tablaMESV = "";
        if ($case == 3) {
            $tablaDIA = "LO0710";
            $tablaMES = "LO0711";
            $tablaDIAV = "LO1617";
            $tablaMESV = "LO161602";
        } else if ($case == 4) {
            $tablaDIA = "LO0849";
            $tablaMES = "LO0850";
            $tablaDIAV = "LO1518";
            $tablaMESV = "LO161501";
        }
        $anoFiltroActual = substr($fechaFiltro, 0, 4);
        $mesFiltroActual = substr($fechaFiltro, 4, 2);
        $anoFiltroAnterior = $anoFiltroActual - 1;
        if ($vendedores == 1) {

            $sql = "
                WITH CTET1 AS (SELECT T2.CODSEC,T1.CODCIA AS ID,T1.NOMCIA AS COMDES,T6.RELUS7 AS MON,
                T4.SUBTOT AS SUBDIA,T4.NUMTRA AS DIATRA, T5.SUBTOT AS SUBMES, T5.NUMTRA AS MESTRA,
                T7.SUBTOT AS ANO1, T7.NUMTRA AS ANO1TRA,T8.SUBTOT AS ANO2, T8.NUMTRA AS ANO2TRA,
                ( T7.SUBTOT - T8.SUBTOT) AS VARIA,'0' AS VENDEDOR
                FROM LBPRDDAT/LO0705 AS T1 INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T1.CODCIA
                LEFT JOIN (SELECT Total.CODCIA, Total.SUBTOT,COALESCE(TRA.NUMTRA, 0) AS NUMTRA
                FROM (SELECT CODCIA, SUM(total) AS SUBTOT FROM (
                SELECT CODCIA, VENDIA AS total, 1 NUMTRA FROM
                LBPRDDAT/LO2132 WHERE FECFAC =  " . $fechaFiltro . " UNION ALL SELECT
                CODCIA AS CODCIA, SUBTOT AS total, NUMTRA FROM LBPRDDAT/" . $tablaDIA . "
                WHERE FECPRO =  " . $fechaFiltro . " UNION ALL SELECT codcia, 0 AS total, NUMTRA
                FROM LBPRDDAT/" . $tablaDIA . " WHERE NOT EXISTS ( SELECT 1 FROM LBPRDDAT/" . $tablaDIA . "
                WHERE fecpro =  " . $fechaFiltro . "))GROUP BY CODCIA) AS Total
                LEFT JOIN LBPRDDAT/" . $tablaDIA . " AS TRA ON TRA.CODCIA = Total.CODCIA AND
                TRA.FECPRO =  " . $fechaFiltro . ") AS T4 ON T4.CODCIA = T1.CODCIA LEFT JOIN
                (SELECT CODCIA, SUM(SUBTOT) SUBTOT,NUMTRA  FROM(SELECT codcia, subtot,NUMTRA
                FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroActual . " UNION ALL
                SELECT codcia, 0 AS subtot,0 AS NUMTRA FROM LBPRDDAT/" . $tablaMES . " WHERE NOT EXISTS (
                SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroActual . ")
                GROUP BY  CODCIA,NUMTRA)GROUP BY CODCIA,NUMTRA ORDER BY CODCIA ) AS T5 ON T5.CODCIA = T1.CODCIA
                LEFT JOIN (SELECT CODCIA, SUM(SUBTOT) SUBTOT,SUM(NUMTRA) NUMTRA  FROM(SELECT codcia, subtot,NUMTRA
                FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO BETWEEN 1 AND " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroActual . " UNION ALL
                SELECT codcia, 0 AS subtot,0 AS NUMTRA FROM LBPRDDAT/" . $tablaMES . " WHERE NOT EXISTS (
                SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO BETWEEN 1 AND " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroActual . ")
                GROUP BY  CODCIA)GROUP BY CODCIA ORDER BY CODCIA ) AS T7 ON T7.CODCIA = T1.CODCIA
                LEFT JOIN (SELECT CODCIA, SUM(SUBTOT) SUBTOT,SUM(NUMTRA) NUMTRA  FROM(SELECT codcia, subtot,NUMTRA
                FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO BETWEEN 1 AND " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroAnterior . " UNION ALL
                SELECT codcia, 0 AS subtot,0 AS NUMTRA FROM LBPRDDAT/" . $tablaMES . " WHERE NOT EXISTS (
                SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO BETWEEN 1 AND " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroAnterior . ")
                GROUP BY  CODCIA)GROUP BY CODCIA ORDER BY CODCIA ) AS T8 ON T8.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA WHERE T3.DETUSU = '" . $usuario . "'
                AND T3.DETPR1 = 'LO1512P' " . $compFiltro . " ORDER BY T2.CODSEC, T1.CODCIA),

                CTET2 AS(SELECT T2.CODSEC CODSEC,T1.CODCIA ID,T4.MAENO3 COMDES,T6.RELUS7 AS MON,
                DIA.VALOR AS SUBDIA, DIA.CANTRA AS DIATRA, MES.VALOR AS SUBMES, MES.CANTRA AS MESTRA,
                T1.VALOR AS ANO1, T1.CANTRA AS ANO1TRA,ANO2.VALOR AS ANO2, ANO2.CANTRA AS ANO2TRA, (T1.VALOR - ANO2.VALOR) AS VARIA,'2' AS VENDEDOR
                FROM (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaMESV . " AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroActual . " AND A2.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS T1
                INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaMESV . " AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroAnterior . " AND A2.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO2
                ON T1.CODCIA = ANO2.CODCIA AND T1.CODVEN = ANO2.CODVEN
                INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0))
                AS VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaMESV . " AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroActual . " AND A2.MESPRO= " . $mesFiltroActual . "
                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS MES
                ON T1.CODCIA = MES.CODCIA AND T1.CODVEN = MES.CODVEN
                INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaDIAV . " AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.FECPRO=  " . $fechaFiltro . "
                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS DIA
                ON T1.CODCIA = DIA.CODCIA AND T1.CODVEN = DIA.CODVEN
                INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T1.CODCIA
                LEFT JOIN LBPRDDAT/MAEA01 AS T4 ON T1.CODCIA=T4.MAEC14 AND T1.CODVEN=T4.MAEC15
                INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA WHERE T3.DETUSU = '" . $usuario . "'
                AND T3.DETPR1 = 'LO1512P' " . $compFiltro . " AND T1.CODCIA NOT IN(77,54)
                ORDER BY T1.CODCIA, T1.CODVEN)

                SELECT CODSEC,ID,COMDES,MON,PRODIA,PROMES,PROANO,PROANO2,VENDEDOR, COUNT(*) OVER() AS TOTALROWS FROM (
                SELECT CODSEC,ID,COMDES,MON,(SUBDIA/DIATRA)PRODIA,(SUBMES/MESTRA)PROMES,(ANO1/ANO1TRA)PROANO,(ANO2/ANO2TRA)PROANO2,VENDEDOR
                FROM (
                        (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,ANO1,ANO2,VARIA,DIATRA,MESTRA,ANO1TRA,ANO2TRA,VENDEDOR FROM CTET1 ORDER BY CODSEC,ID)
                         UNION ALL
                        (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,ANO1,ANO2,VARIA,DIATRA,MESTRA,ANO1TRA,ANO2TRA,VENDEDOR FROM CTET2 ORDER BY CODSEC,ID)
                        UNION ALL
                        (
                        SELECT CTET1.CODSEC,CTET1.ID,'VENTAS NORMALES' AS COMDES,CTET1.MON,
                        (CTET1.SUBDIA - COALESCE(CTET2.SUBDIA,0)) AS SUBDIA,
                        (CTET1.SUBMES - COALESCE(CTET2.SUBMES,0)) AS SUBMES,
                        (CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                        (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2,
                        (CTET1.VARIA - COALESCE(CTET2.VARIA,0)) AS VARIA,
                        (CTET1.DIATRA - COALESCE(CTET2.DIATRA,0)) AS DIATRA,
                        (CTET1.MESTRA - COALESCE(CTET2.MESTRA,0)) AS MESTRA,
                        (CTET1.ANO1TRA - COALESCE(CTET2.ANO1TRA,0)) AS ANO1TRA,
                        (CTET1.ANO2TRA - COALESCE(CTET2.ANO2TRA,0)) AS ANO2TRA,
                         '1' AS VENDEDOR FROM CTET1 INNER JOIN
                        (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2,SUM(VARIA) VARIA,SUM(SUBDIA) SUBDIA,SUM(SUBMES) SUBMES,SUM(DIATRA) DIATRA,SUM(MESTRA) MESTRA,SUM(ANO1TRA) ANO1TRA,SUM(ANO2TRA) ANO2TRA
                         FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                         ORDER BY CTET1.CODSEC, CTET1.ID
                        )
                )) AS T INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
                WHERE T3.DETUSU = '" . $usuario . "' AND T3.DETPR1 = 'LO1512P'
                ORDER BY CODSEC, ID,VENDEDOR,COMDES";
        } else {
            $sql = "SELECT CODSEC,ID,COMDES,MON,(SUBDIA/DIATRA)PRODIA,(SUBMES/MESTRA)PROMES,(ANO1/ANOTRA)PROANO,(ANO2/ANO2TRA)PROANO2 FROM(SELECT T1.CODSEC,T1.ID,T1.COMDES,T1.MON, T1.SUBDIA,T1.SUBMES,T2.ANO1,T2.ANO2,T2.VARIA,T1.DIATRA,T3.MESTRA,T3.ANOTRA,T3.ANO2TRA FROM (SELECT T2.CODSEC,T1.CODCIA AS ID,
                T1.NOMCIA AS COMDES,T6.RELUS7 AS MON, T4.SUBTOT AS SUBDIA,T4.NUMTRA AS DIATRA,
                T5.SUBTOT AS SUBMES FROM LBPRDDAT/LO0705 AS T1
                INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                LEFT JOIN (SELECT Total.CODCIA, Total.SUBTOT, COALESCE(TRA.NUMTRA, 0) AS NUMTRA
            FROM (SELECT CODCIA, SUM(total) AS SUBTOT
                    FROM (SELECT CODCIA, VENDIA AS total, 1 NUMTRA
                    FROM LBPRDDAT/LO2132 WHERE FECFAC = " . $fechaFiltro . "
                    UNION ALL SELECT CODCIA AS CODCIA, SUBTOT AS total, NUMTRA
                    FROM LBPRDDAT/" . $tablaDIA . " WHERE FECPRO = " . $fechaFiltro . " UNION ALL
                    SELECT codcia, 0 AS total, NUMTRA FROM LBPRDDAT/" . $tablaDIA . "
                    WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaDIA . " WHERE fecpro=" . $fechaFiltro . "
                    ))GROUP BY CODCIA) AS Total LEFT JOIN LBPRDDAT/" . $tablaDIA . " AS TRA
            ON TRA.CODCIA = Total.CODCIA AND TRA.FECPRO = " . $fechaFiltro . ") AS T4 ON T4.CODCIA = T1.CODCIA
                LEFT JOIN ( SELECT CODCIA, SUM(SUBTOT) SUBTOT FROM(
                SELECT codcia, subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO =" . $anoFiltroActual . " UNION ALL SELECT codcia, 0 AS subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO= " . $mesFiltroActual . " AND ANOPRO=" . $anoFiltroActual . " )GROUP BY CODCIA)GROUP BY CODCIA ORDER BY CODCIA) AS T5
                ON T5.CODCIA = T1.CODCIA INNER JOIN LBPRDDAT/RELAR4 AS T6 ON
                T6.RELCO2 = T1.CODCIA WHERE T3.DETUSU='" . $usuario . "' AND T3.DETPR1 = 'LO1512P' " . $compFiltro . " ORDER BY T2.CODSEC) AS T1
                INNER JOIN (
                SELECT T1.CODSEC CODSEC,T1.CODCIA ID,T3.NOMCIA COMDES,T4.RELUS7 MON,T1.ANO1 ANO1,T2.ANO2 ANO2,
                (T1.ANO1 - T2.ANO2) VARIA
                FROM (SELECT T3.CODSEC,T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO1
                FROM lbprddat/" . $tablaMES . " AS T1
                INNER JOIN LBPRDDAT/LO0686 AS T3 ON T1.CODCIA = T3.CODCIA
                RIGHT JOIN LBPRDDAT/LO0705 AS T2
                ON T1.CODCIA = T2.CODCIA
                AND T1.ANOPRO = " . $anoFiltroActual . "
                AND T1.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                GROUP BY T2.CODCIA,T3.CODSEC) AS T1
                INNER JOIN (SELECT T3.CODSEC,T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO2
                FROM lbprddat/" . $tablaMES . " AS T1
                INNER JOIN LBPRDDAT/LO0686 AS T3 ON T1.CODCIA = T3.CODCIA
                RIGHT JOIN LBPRDDAT/LO0705 AS T2
                ON T1.CODCIA = T2.CODCIA
                AND T1.ANOPRO = " . $anoFiltroAnterior . "
                AND T1.MESPRO BETWEEN 1 AND " . $mesFiltroActual . "
                GROUP BY T2.CODCIA,T3.CODSEC) AS T2
                ON T2.CODCIA=T1.CODCIA INNER JOIN LBPRDDAT/LO0705 AS T3
                ON T3.CODCIA=T1.CODCIA INNER JOIN LBPRDDAT/RELAR4 AS T4
                ON T4.RELCO2=T1.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T5
                ON T5.DETC90=T1.CODCIA
                WHERE T5.DETUSU='" . $usuario . "' AND T5.DETPR1 = 'LO1512P' ORDER BY T2.CODSEC) AS T2 ON T1.ID=T2.ID
                INNER JOIN (
                SELECT T7.CODSEC CODSEC, T1.CODCIA ID,T4.NOMCIA COMDES,T5.RELUS7 MON,MESTRA,ANOTRA,ANO2TRA FROM(
                    SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS MESTRA
                    FROM lbprddat/" . $tablaDIA . " AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2
                    ON T1.CODCIA = T2.CODCIA
                    AND T1.FECPRO BETWEEN '" . $anoFiltroActual . $mesFiltroActual . "01' AND '" . ($anoFiltroActual) . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA) AS T1 INNER JOIN (SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANOTRA
                    FROM lbprddat/" . $tablaDIA . " AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2
                    ON T1.CODCIA = T2.CODCIA
                    AND T1.FECPRO BETWEEN '" . $anoFiltroActual . "0101' AND '" . ($anoFiltroActual) . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA) AS T2 ON T1.CODCIA =T2.CODCIA
                INNER JOIN (SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANO2TRA
                    FROM lbprddat/" . $tablaDIA . " AS T1
                    RIGHT JOIN lbprddat/LO0705 AS T2
                    ON T1.CODCIA = T2.CODCIA
                    AND T1.FECPRO BETWEEN '" . $anoFiltroAnterior . "0101' AND '" . $anoFiltroAnterior . $mesFiltroActual . "31'
                    GROUP BY T2.CODCIA) AS T3 ON T1.CODCIA=T3.CODCIA
                INNER JOIN LBPRDDAT/LO0705 AS T4 ON T4.CODCIA=T1.CODCIA
                INNER JOIN LBPRDDAT/RELAR4 AS T5 ON T5.RELCO2=T1.CODCIA
                INNER JOIN LBPRDDAT/DETA1699 AS T6 ON T6.DETC90=T1.CODCIA
                INNER JOIN LBPRDDAT/LO0686 AS T7 ON T7.CODCIA=T1.CODCIA
                WHERE T6.DETUSU='" . $usuario . "' AND T6.DETPR1 = 'LO1512P') AS T3 ON T3.ID = T1.ID) ORDER BY CODSEC ASC";
        }

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['PRODIA'] = (float) $row['PRODIA'];
            $row['PROMES'] = (float) $row['PROMES'];
            $row['PROANO'] = (float) $row['PROANO'];
            $row['PROANO2'] = (float) $row['PROANO2'];
            $row['COMDES'] = utf8_encode(trim($row['COMDES']));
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
    //////////////////////////

    private function listValores1B(string $fechaFiltro, string $compFiltro, string $usuario, string $case, string $vendedores): array
    {
        $tablaDIA = "";
        $tablaMES = "";
        $tablaDIAV = "";
        $tablaMESV = "";
        if ($case == 3) {
            $tablaDIA = "LO0710";
            $tablaMES = "LO0711";
            $tablaDIAV = "LO1617";
            $tablaMESV = "LO161602";
        } else if ($case == 4) {
            $tablaDIA = "LO0849";
            $tablaMES = "LO0850";
            $tablaDIAV = "LO1518";
            $tablaMESV = "LO161501";
        }
        $anoFiltroActual = substr($fechaFiltro, 0, 4);
        $mesFiltroActual = substr($fechaFiltro, 4, 2);
        $anoFiltroAnterior = $anoFiltroActual - 1;
        $mesFiltroAnterior = $mesFiltroActual - 1;
        $anoFiltroComodin = $anoFiltroActual;
        if ($mesFiltroAnterior == 0) {
            $mesFiltroAnterior = 12;
            $anoFiltroComodin = $anoFiltroActual - 1;
        }


        $sql = "";
        if ($vendedores == 1) {
            $sql = "
                WITH CTET1 AS (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,SUBMES3,VENDEDOR FROM (
                    SELECT T2.CODSEC,T1.CODCIA AS ID,T1.NOMCIA AS COMDES,T6.RELUS7 AS MON,
                    COALESCE(T4.SUBTOT, 0) AS SUBDIA,COALESCE(T5.SUBTOT, 0) AS SUBMES,
                    COALESCE(T7.SUBTOT, 0) AS SUBMES2,COALESCE(T8.SUBTOT, 0) AS SUBMES3,'0' AS VENDEDOR
                    FROM LBPRDDAT/LO0705 AS T1 INNER JOIN LBPRDDAT/LO0686 AS T2
                    ON T2.CODCIA = T1.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3
                    ON T3.DETC90 = T1.CODCIA LEFT JOIN (SELECT CODCIA, SUM(total) AS SUBTOT
                    FROM (SELECT CODCIA,VENDIA AS total FROM LBPRDDAT/LO2132 WHERE FECFAC =  " . $fechaFiltro . "
                    UNION ALL SELECT CODCIA,SUBTOT AS total FROM LBPRDDAT/" . $tablaDIA . " WHERE FECPRO =  " . $fechaFiltro . "
                    UNION ALL SELECT codcia,0 AS total FROM LBPRDDAT/" . $tablaDIA . " WHERE NOT EXISTS (

                    SELECT 1 FROM LBPRDDAT/" . $tablaDIA . " WHERE fecpro =  " . $fechaFiltro . ")) AS Total  GROUP BY CODCIA) AS T4
                    ON T4.CODCIA = T1.CODCIA LEFT JOIN (SELECT CODCIA, SUM(SUBTOT) AS
                    SUBTOT FROM (SELECT codcia, subtot FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroActual . " UNION ALL
                    SELECT codcia, 0 AS subtot FROM LBPRDDAT/" . $tablaMES . " WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . "
                    WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroActual . ")GROUP BY CODCIA) GROUP BY CODCIA ) AS T5
                    ON T5.CODCIA = T1.CODCIA LEFT JOIN (SELECT CODCIA, SUM(SUBTOT) AS SUBTOT FROM (SELECT codcia,subtot
                    FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO =" . $mesFiltroAnterior . " AND ANOPRO = " . $anoFiltroComodin . " UNION ALL SELECT codcia, 0 AS subtot FROM
                    LBPRDDAT/" . $tablaMES . " WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO =" . $mesFiltroAnterior . " AND ANOPRO = " . $anoFiltroComodin . ")
                    GROUP BY CODCIA) GROUP BY CODCIA ) AS T7 ON T7.CODCIA = T1.CODCIA LEFT JOIN

                    (SELECT CODCIA, SUM(SUBTOT) AS SUBTOT FROM (SELECT codcia, subtot FROM LBPRDDAT/" . $tablaMES . "
                    WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroAnterior . " UNION ALL SELECT codcia, 0 AS
                    subtot FROM LBPRDDAT/" . $tablaMES . " WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . "
                    WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO = " . $anoFiltroAnterior . ") GROUP BY CODCIA) GROUP BY CODCIA) AS T8 ON T8.CODCIA = T1.CODCIA
                    INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA WHERE T3.DETUSU = '" . $usuario . "'
                    AND T3.DETPR1 = 'LO1512P' " . $compFiltro . " ORDER BY T2.CODSEC)
                    ORDER BY CODSEC,ID),

                    CTET2 AS (SELECT T2.CODSEC,T1.CODCIA ID,COALESCE (T3.MAENO3,'VENTAS NORMAL') COMDES,
                    T6.RELUS7 AS MON,COALESCE(T1.SUBDIA,0) SUBDIA, COALESCE(T1.SUBMES,0) SUBMES,
                    T1.SUBMES2 SUBMES2, COALESCE(T1.SUBMES3,0) SUBMES3,'2' AS VENDEDOR
                    FROM  (SELECT DIA.CODCIA,DIA.CODVEN,DIA.VALOR SUBDIA,MES.VALOR SUBMES,MES2.VALOR SUBMES2,MES3.VALOR SUBMES3 FROM (
                    SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                    FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaDIAV . " AS A2
                    ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.FECPRO=  " . $fechaFiltro . "
                    GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS DIA
                    INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                    FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaMESV . " AS A2
                    ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $mesFiltroActual . "

                    AND A2.MESPRO= " . $mesFiltroActual . " GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS MES
                    ON DIA.CODCIA = MES.CODCIA AND DIA.CODVEN=MES.CODVEN
                    INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                    FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaMESV . " AS A2
                    ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroComodin . " AND A2.MESPRO=" . $mesFiltroAnterior . "
                    GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS MES2
                    ON DIA.CODCIA = MES2.CODCIA AND DIA.CODVEN=MES2.CODVEN
                    INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                    FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/" . $tablaMESV . " AS A2
                    ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=" . $anoFiltroAnterior . " AND A2.MESPRO= " . $mesFiltroActual . "
                    GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS MES3
                    ON DIA.CODCIA = MES3.CODCIA AND DIA.CODVEN=MES3.CODVEN) AS T1

                    INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                    LEFT JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
                    INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
                    WHERE  T1.CODCIA NOT IN(77,54)  " . $compFiltro . "
                    ORDER BY CODSEC,ID)

                SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,(SUBMES - SUBMES2) AS SUBMES2VARIA,SUBMES3,(SUBMES - SUBMES3) AS SUBMES3VARIA,VENDEDOR, COUNT(*) OVER() AS TOTALROWS FROM(
                    (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,SUBMES3,VENDEDOR FROM CTET1)
                    UNION ALL
                    (SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,SUBMES3,VENDEDOR FROM CTET2)
                    UNION ALL
                    (
                    SELECT CTET1.CODSEC,CTET1.ID,'VENTAS NORMALES' AS COMDES,CTET1.MON,(CTET1.SUBDIA - COALESCE(CTET2.SUBDIA,0)) AS SUBDIA,
                    (CTET1.SUBMES - COALESCE(CTET2.SUBMES,0)) AS SUBMES, (CTET1.SUBMES2 - COALESCE(CTET2.SUBMES2,0)) AS SUBMES2,
                    (CTET1.SUBMES3 -COALESCE(CTET2.SUBMES3,0)) AS SUBMES3,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                    (SELECT ID,SUM(SUBDIA) SUBDIA,SUM(SUBMES) SUBMES,SUM(SUBMES2) SUBMES2,
                    SUM(SUBMES3) SUBMES3 FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                    )
                 ORDER BY CODSEC, ID) AS T INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
                 WHERE T3.DETUSU = '" . $usuario . "' AND T3.DETPR1 = 'LO1512P'
                GROUP BY  CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,SUBMES3,VENDEDOR ORDER BY CODSEC, ID,VENDEDOR,COMDES";
        } else {
            $sql = "SELECT CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,(SUBMES - SUBMES2) AS SUBMES2VARIA,SUBMES3,(SUBMES - SUBMES3) AS SUBMES3VARIA,VENDEDOR,COUNT(*) OVER() TOTALROWS FROM(
                SELECT T2.CODSEC,T1.CODCIA AS ID,
                T1.NOMCIA AS COMDES,T6.RELUS7 AS MON, COALESCE(T4.SUBTOT,0) AS SUBDIA,
                COALESCE(T5.SUBTOT,0) AS SUBMES,COALESCE(T7.SUBTOT,0) AS SUBMES2,COALESCE(T8.SUBTOT,0) AS SUBMES3,
                '0' AS VENDEDOR FROM LBPRDDAT/LO0705 AS T1
                INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                LEFT JOIN (SELECT CODCIA, SUM(total) AS SUBTOT
                FROM (SELECT CODCIA,VENDIA AS total FROM LBPRDDAT/LO2132
                WHERE FECFAC=" . $fechaFiltro . " UNION ALL
                SELECT CODCIA as CODCIA,SUBTOT AS total FROM LBPRDDAT/" . $tablaDIA . " WHERE FECPRO=" . $fechaFiltro . "
                UNION ALL SELECT codcia,0 AS total FROM LBPRDDAT/" . $tablaDIA . "
                WHERE NOT EXISTS ( SELECT 1 FROM LBPRDDAT/" . $tablaDIA . " WHERE fecpro = " . $fechaFiltro . ")) AS Total
                GROUP BY CODCIA ) AS T4 ON T4.CODCIA = T1.CODCIA
                LEFT JOIN ( SELECT CODCIA, SUM(SUBTOT) SUBTOT FROM(
                SELECT codcia, subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO =" . $anoFiltroActual . " UNION ALL SELECT codcia, 0 AS subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO= " . $mesFiltroActual . " AND ANOPRO=" . $anoFiltroActual . " )GROUP BY CODCIA)GROUP BY CODCIA ORDER BY CODCIA) AS T5
                ON T5.CODCIA = T1.CODCIA
                LEFT JOIN ( SELECT CODCIA, SUM(SUBTOT) SUBTOT FROM(
                SELECT codcia, subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE MESPRO = " . $mesFiltroAnterior . " AND ANOPRO =" . $anoFiltroComodin . " UNION ALL SELECT codcia, 0 AS subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO= " . $mesFiltroAnterior . " AND ANOPRO=" . $anoFiltroComodin . " )GROUP BY CODCIA)GROUP BY CODCIA ORDER BY CODCIA) AS T7
                ON T7.CODCIA = T1.CODCIA
                LEFT JOIN ( SELECT CODCIA, SUM(SUBTOT) SUBTOT FROM(
                SELECT codcia, subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE MESPRO = " . $mesFiltroActual . " AND ANOPRO =" . $anoFiltroAnterior . " UNION ALL SELECT codcia, 0 AS subtot FROM LBPRDDAT/" . $tablaMES . "
                WHERE NOT EXISTS (SELECT 1 FROM LBPRDDAT/" . $tablaMES . " WHERE MESPRO= " . $mesFiltroActual . " AND ANOPRO=" . $anoFiltroAnterior . " )GROUP BY CODCIA)GROUP BY CODCIA ORDER BY CODCIA) AS T8
                ON T8.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/RELAR4 AS T6 ON
                T6.RELCO2 = T1.CODCIA WHERE T3.DETUSU='" . $usuario . "' AND T3.DETPR1 = 'LO1512P' " . $compFiltro . " ORDER BY T2.CODSEC
                )GROUP BY CODSEC,ID,COMDES,MON,SUBDIA,SUBMES,SUBMES2,SUBMES3,VENDEDOR ORDER BY T2.CODSEC";
        }
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['COMDES'] = trim(utf8_encode($row['COMDES']));
            $row['SUBDIA'] = (float) $row['SUBDIA'];
            $row['SUBMES'] = (float) $row['SUBMES'];
            $row['SUBMES2'] = (float) $row['SUBMES2'];
            $row['SUBMES2VARIA'] = (float) $row['SUBMES2VARIA'];
            $row['SUBMES3'] = (float) $row['SUBMES3'];
            $row['SUBMES3VARIA'] = (float) $row['SUBMES3VARIA'];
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
    /* ZLO0001PA */
    //FACTURA POR DETALLES

    private function listFacturas(string $fechaFiltro, string $compFiltro, string $ck1, string $noFiltro): array
    {

        if ($ck1 == "true") {
            if ($noFiltro != '0') {
                //QUERY COMP 1 Y OTROS PRODUCTOS INCLUIDOS V2 QUITANDO NOTA DE CREDITO
                $sql = "SELECT FACCO4,FACNU3,FACAN1,(TM1.FACTO2 * TM1.FACFA3)-COALESCE((TM2.VALDES* TM1.FACFA3), 0) AS FACTO2,(TM1.FACSU3 * TM1.FACFA3)-COALESCE((TM2.VALBRU* TM1.FACFA3), 0) AS FACSU3,(TM1.FACIM1 * TM1.FACFA3)-COALESCE((TM2.VALIMP* TM1.FACFA3), 0) AS FACIM1,(TM1.FACTO3 * TM1.FACFA3)-COALESCE((TM2.VALNET* TM1.FACFA3), 0) AS FACTO3,FACFA3,FACFE1,FACTI3 FROM(
                SELECT FACCO4,FACNU3,FACAN1,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACFE1,FACTI3 FROM(SELECT CODCIA FACCO4,TOTDES FACTO2, TOTCDE FACSU3, VALIMP FACIM1,TOTFIN FACTO3,FACCAM FACFA3,FECFAC FACFE1,NUMFAC FACNU3,ESTADO FACAN1,TIPFAC FACTI3
                FROM LBPRDDAT/LO042902 UNION ALL SELECT FACCO4,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACFE1,FACNU3,FACAN1,FACTI3
                FROM LBPRDDAT/FACAR213)AS T1 LEFT JOIN LBPRDDAT/LO145101 AS T2 ON T1.FACNU3 = T2.NUMFAC WHERE FACCO4=" . $compFiltro . " AND FACFE1=" . $fechaFiltro . " AND FACAN1<>'A' AND T2.NUMFAC IS NULL) AS TM1 LEFT JOIN
                LBPRDDAT/LO076804 AS TM2 ON TM1.FACNU3 = TM2.FACSIS AND TM1.FACCO4 = TM2.CODCIA";
            } else {
                $anoFiltro = substr($fechaFiltro, 4, 4);
                $mesFiltro = substr($fechaFiltro, 2, 2);

                $sql = "SELECT FACCO4,FACNU3,FACFE1,FACTI3,FACTO2,FACSU3,FACIM1,FACTO3
                FROM (SELECT FACCO4,CASE WHEN FACCO4=1 AND FACTI3='USS' THEN 'LPS' ELSE FACTI3 END AS FACTI3,FACNU3,FACANO,FACME1,FACFE1,FACAN1,(TM1.FACTO2 * TM1.FACFA3)-COALESCE((TM2.VALDES* TM1.FACFA3), 0) AS FACTO2,(TM1.FACSU3 * TM1.FACFA3)-COALESCE((TM2.VALBRU* TM1.FACFA3), 0) AS FACSU3,
                (TM1.FACIM1 * TM1.FACFA3)-COALESCE((TM2.VALIMP* TM1.FACFA3), 0) AS FACIM1,(TM1.FACTO3 * TM1.FACFA3)-COALESCE((TM2.VALNET* TM1.FACFA3), 0) AS FACTO3,FACFA3
                FROM(SELECT FACCO4,FACNU3,FACAN1,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACANO,FACME1,FACFE1,FACTI3 FROM(SELECT CODCIA FACCO4,TOTDES FACTO2, TOTCDE FACSU3, VALIMP FACIM1,
                TOTFIN FACTO3,FACCAM FACFA3,ANOPRO FACANO,MESPRO FACME1,FECFAC FACFE1,NUMFAC FACNU3,ESTADO FACAN1,TIPFAC FACTI3
                FROM LBPRDDAT/LO042902 UNION ALL SELECT FACCO4,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACANO,FACME1,FACFE1,FACNU3,FACAN1,FACTI3
                FROM LBPRDDAT/FACAR213)AS T1 LEFT JOIN LBPRDDAT/LO145101 AS T2 ON T1.FACNU3 = T2.NUMFAC WHERE FACCO4=" . $compFiltro . " AND FACME1=" . $mesFiltro . " AND FACANO=" . $anoFiltro . " AND FACAN1<>'A' AND T2.NUMFAC IS NULL) AS TM1 LEFT JOIN
                LBPRDDAT/LO076804 AS TM2 ON TM1.FACNU3 = TM2.FACSIS AND TM1.FACCO4 = TM2.CODCIA )";
            }
        } else {
            if ($noFiltro != '0') {
                //QUERY COMP 1 Y OTROS PRODUCTOS INCLUIDOS V2 QUITANDO NOTA DE CREDITO

                $sql = "SELECT FACCO4,FACNU3,FACTO2,FACFE1,FACSU3-VALTOTR FACSU3,(FACIM1 -(VALTOTR * (VALIMP/FACSU3))) FACIM1,CASE WHEN (FACTO3-VALTOTR-(VALTOTR * (VALIMP/FACSU3)))<0 THEN 0 ELSE FACTO3-VALTOTR-(VALTOTR * (VALIMP/FACSU3)) END FACTO3,FACTI3 FROM (
                    SELECT FACCO4,FACIM1,FACNU3,FACFE1,FACTO2,(FACSU3* FACFA3) FACSU3,COALESCE((VALCDE* FACFA3), 0) AS VALTOTR,(FACIM1* FACFA3) VALIMP, (FACTO3 * FACFA3) FACTO3,FACTI3 FROM(
                    SELECT * FROM(SELECT CODCIA FACCO4,TOTDES FACTO2, TOTCDE FACSU3, VALIMP FACIM1,TOTFIN FACTO3,FACCAM FACFA3, FECFAC FACFE1,ANOPRO FACANO,
                    MESPRO FACME1,NUMP10 FACP10,NUMFAC FACNU3,ESTADO FACAN1,TIPFAC FACTI3
                    FROM LBPRDDAT/LO042902 UNION ALL SELECT FACCO4,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACFE1,FACANO,FACME1,FACP10,FACNU3,FACAN1,FACTI3
                    FROM LBPRDDAT/FACAR213)AS T1 LEFT JOIN LBPRDDAT/LO145101 AS T2 ON T1.FACNU3 = T2.NUMFAC WHERE FACAN1<>'A') AS T3 LEFT JOIN (SELECT CODCIA,NUMFAC,SUM(VALCDE) VALCDE
                    FROM(SELECT FACCO6 CODCIA,FACNU5 NUMFAC,FACMA1 MARCA,FACV02 VALCDE FROM LBPRDDAT/FACAR3
                    UNION ALL SELECT CODCIA,NUMFAC,MARCA,VALCDE FROM LBPRDDAT/LO043004) WHERE MARCA>=996 AND CODCIA=" . $compFiltro . " GROUP BY CODCIA,NUMFAC) AS T4 ON T4.NUMFAC=T3.FACNU3
                    WHERE T3.NUMFAC IS NULL AND T3.FACCO4=" . $compFiltro . " AND T3.FACFE1=" . $fechaFiltro . ")";
            } else {
                $anoFiltro = substr($fechaFiltro, 4, 4);
                $mesFiltro = substr($fechaFiltro, 2, 2);
                $sql = "SELECT FACCO4,FACNU3,FACFE1,FACTI3, FACTO2,FACSU3,FACIM1,FACTO3
                FROM (SELECT FACCO4,FACNU3,FACFE1,FACTO2,FACSU3-VALTOTR FACSU3,(FACIM1 -(VALTOTR * (VALIMP/FACSU3))) FACIM1,CASE WHEN (FACTO3-VALTOTR-(VALTOTR * (VALIMP/FACSU3)))<0 THEN 0 ELSE FACTO3-VALTOTR-(VALTOTR * (VALIMP/FACSU3)) END FACTO3,
                CASE WHEN FACCO4=1 AND FACTI3='USS' THEN 'LPS' ELSE FACTI3 END AS FACTI3 FROM (SELECT FACCO4,FACIM1,FACFE1,FACNU3,FACTO2,(FACSU3* FACFA3) FACSU3,COALESCE((VALCDE* FACFA3), 0) AS VALTOTR,(FACIM1* FACFA3) VALIMP, (FACTO3 * FACFA3) FACTO3,FACTI3 FROM(
                SELECT * FROM(SELECT CODCIA FACCO4,TOTDES FACTO2, TOTCDE FACSU3, VALIMP FACIM1,TOTFIN FACTO3,FACCAM FACFA3, FECFAC FACFE1,ANOPRO FACANO,
                MESPRO FACME1,NUMP10 FACP10,NUMFAC FACNU3,ESTADO FACAN1,TIPFAC FACTI3
                FROM LBPRDDAT/LO042902 UNION ALL SELECT FACCO4,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACFE1,FACANO,FACME1,FACP10,FACNU3,FACAN1,FACTI3
                FROM LBPRDDAT/FACAR213)AS T1 LEFT JOIN LBPRDDAT/LO145101 AS T2 ON T1.FACNU3 = T2.NUMFAC WHERE FACAN1<>'A') AS T3 LEFT JOIN (SELECT CODCIA,NUMFAC,SUM(VALCDE) VALCDE
                FROM(SELECT FACCO6 CODCIA,FACNU5 NUMFAC,FACMA1 MARCA,FACV02 VALCDE FROM LBPRDDAT/FACAR3
                UNION ALL SELECT CODCIA,NUMFAC,MARCA,VALCDE FROM LBPRDDAT/LO043004) WHERE MARCA>=996 AND CODCIA=" . $compFiltro . " GROUP BY CODCIA,NUMFAC) AS T4 ON T4.NUMFAC=T3.FACNU3
                WHERE T3.NUMFAC IS NULL AND T3.FACCO4=" . $compFiltro . " AND T3.FACME1=" . $mesFiltro . " AND T3.FACANO=" . $anoFiltro . "))";
            }
        }

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['FACSU3'] = (float) $row['FACSU3'];
            $row['FACIM1'] = (float) $row['FACIM1'];
            $row['FACTO3'] = (float) $row['FACTO3'];
            $row['FACTO2'] = (float) $row['FACTO2'];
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
    //FACTURA POR DIAS

    private function listDias(string $mes, string $anio, string $compFiltro, string $ck2, string $noFiltro2): array
    {

        if ($ck2 == "true") {
            if ($noFiltro2 != '0') {
                //QUERY COMP 1 Y OTROS PRODUCTOS INCLUIDOS V2 QUITANDO NOTA DE CREDITO
                $sql = "SELECT FACCO4,FACFE1,FACTI3,COUNT(*) AS FACTRA, SUM(FACTO2) FACTO2,SUM(FACSU3) FACSU3,SUM(FACIM1) FACIM1,SUM(FACTO3) FACTO3
            FROM (SELECT FACCO4,CASE WHEN FACCO4=1 AND FACTI3='USS' THEN 'LPS' ELSE FACTI3 END AS FACTI3,FACNU3,FACANO,FACME1,FACFE1,FACAN1,(TM1.FACTO2 * TM1.FACFA3)-COALESCE((TM2.VALDES* TM1.FACFA3), 0) AS FACTO2,(TM1.FACSU3 * TM1.FACFA3)-COALESCE((TM2.VALBRU* TM1.FACFA3), 0) AS FACSU3,
            (TM1.FACIM1 * TM1.FACFA3)-COALESCE((TM2.VALIMP* TM1.FACFA3), 0) AS FACIM1,(TM1.FACTO3 * TM1.FACFA3)-COALESCE((TM2.VALNET* TM1.FACFA3), 0) AS FACTO3,FACFA3
            FROM(SELECT FACCO4,FACNU3,FACAN1,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACANO,FACME1,FACFE1,FACTI3 FROM(SELECT CODCIA FACCO4,TOTDES FACTO2, TOTCDE FACSU3, VALIMP FACIM1,
            TOTFIN FACTO3,FACCAM FACFA3,ANOPRO FACANO,MESPRO FACME1,FECFAC FACFE1,NUMFAC FACNU3,ESTADO FACAN1,TIPFAC FACTI3
            FROM LBPRDDAT/LO042902 UNION ALL SELECT FACCO4,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACANO,FACME1,FACFE1,FACNU3,FACAN1,FACTI3
            FROM LBPRDDAT/FACAR213)AS T1 LEFT JOIN LBPRDDAT/LO145101 AS T2 ON T1.FACNU3 = T2.NUMFAC WHERE FACCO4=" . $compFiltro . " AND FACME1=" . $mes . " AND FACANO=" . $anio . " AND FACAN1<>'A' AND T2.NUMFAC IS NULL) AS TM1 LEFT JOIN
            LBPRDDAT/LO076804 AS TM2 ON TM1.FACNU3 = TM2.FACSIS AND TM1.FACCO4 = TM2.CODCIA )GROUP BY FACCO4,FACFE1,FACTI3 ORDER BY FACFE1";
            } else {
                $sql = "SELECT FACCO4,FACFE1,FACTI3,COUNT(*) AS FACTRA, SUM(FACTO2) FACTO2,SUM(FACSU3) FACSU3,SUM(FACIM1) FACIM1,SUM(FACTO3) FACTO3
              FROM (SELECT FACCO4,CASE WHEN FACCO4=1 AND FACTI3='USS' THEN 'LPS' ELSE FACTI3 END AS FACTI3,FACNU3,FACANO,FACME1,FACFE1,FACAN1,(TM1.FACTO2 * TM1.FACFA3)-COALESCE((TM2.VALDES* TM1.FACFA3), 0) AS FACTO2,(TM1.FACSU3 * TM1.FACFA3)-COALESCE((TM2.VALBRU* TM1.FACFA3), 0) AS FACSU3,
              (TM1.FACIM1 * TM1.FACFA3)-COALESCE((TM2.VALIMP* TM1.FACFA3), 0) AS FACIM1,(TM1.FACTO3 * TM1.FACFA3)-COALESCE((TM2.VALNET* TM1.FACFA3), 0) AS FACTO3,FACFA3
              FROM(SELECT FACCO4,FACNU3,FACAN1,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACANO,FACME1,FACFE1,FACTI3 FROM(SELECT CODCIA FACCO4,TOTDES FACTO2, TOTCDE FACSU3, VALIMP FACIM1,
              TOTFIN FACTO3,FACCAM FACFA3,ANOPRO FACANO,MESPRO FACME1,FECFAC FACFE1,NUMFAC FACNU3,ESTADO FACAN1,TIPFAC FACTI3
              FROM LBPRDDAT/LO042902 UNION ALL SELECT FACCO4,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACANO,FACME1,FACFE1,FACNU3,FACAN1,FACTI3
              FROM LBPRDDAT/FACAR213)AS T1 LEFT JOIN LBPRDDAT/LO145101 AS T2 ON T1.FACNU3 = T2.NUMFAC WHERE FACCO4=" . $compFiltro . " AND FACME1=" . $mes . " AND FACANO=" . $anio . " AND FACAN1<>'A' AND T2.NUMFAC IS NULL) AS TM1 LEFT JOIN
              LBPRDDAT/LO076804 AS TM2 ON TM1.FACNU3 = TM2.FACSIS AND TM1.FACCO4 = TM2.CODCIA )GROUP BY FACCO4,FACFE1,FACTI3 ORDER BY FACFE1";
            }
        } else {
            if ($noFiltro2 != '0') {
                //QUERY COMP 1 Y OTROS PRODUCTOS INCLUIDOS V2 QUITANDO NOTA DE CREDITO
                $sql = "SELECT FACCO4,FACFE1,FACTI3,COUNT(*) AS FACTRA, SUM(FACTO2) FACTO2,SUM(FACSU3) FACSU3,SUM(FACIM1) FACIM1,SUM(FACTO3) FACTO3
               FROM (SELECT FACCO4,FACNU3,FACFE1,FACTO2,FACSU3-VALTOTR FACSU3,(FACIM1 -(VALTOTR * (VALIMP/FACSU3))) FACIM1,CASE WHEN (FACTO3-VALTOTR-(VALTOTR * (VALIMP/FACSU3)))<0 THEN 0 ELSE FACTO3-VALTOTR-(VALTOTR * (VALIMP/FACSU3)) END FACTO3,
               CASE WHEN FACCO4=1 AND FACTI3='USS' THEN 'LPS' ELSE FACTI3 END AS FACTI3 FROM (SELECT FACCO4,FACIM1,FACFE1,FACNU3,FACTO2,(FACSU3* FACFA3) FACSU3,COALESCE((VALCDE* FACFA3), 0) AS VALTOTR,(FACIM1* FACFA3) VALIMP, (FACTO3 * FACFA3) FACTO3,FACTI3 FROM(
               SELECT * FROM(SELECT CODCIA FACCO4,TOTDES FACTO2, TOTCDE FACSU3, VALIMP FACIM1,TOTFIN FACTO3,FACCAM FACFA3, FECFAC FACFE1,ANOPRO FACANO,
               MESPRO FACME1,NUMP10 FACP10,NUMFAC FACNU3,ESTADO FACAN1,TIPFAC FACTI3
               FROM LBPRDDAT/LO042902 UNION ALL SELECT FACCO4,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACFE1,FACANO,FACME1,FACP10,FACNU3,FACAN1,FACTI3
               FROM LBPRDDAT/FACAR213)AS T1 LEFT JOIN LBPRDDAT/LO145101 AS T2 ON T1.FACNU3 = T2.NUMFAC WHERE FACAN1<>'A') AS T3 LEFT JOIN (SELECT CODCIA,NUMFAC,SUM(VALCDE) VALCDE
               FROM(SELECT FACCO6 CODCIA,FACNU5 NUMFAC,FACMA1 MARCA,FACV02 VALCDE FROM LBPRDDAT/FACAR3
               UNION ALL SELECT CODCIA,NUMFAC,MARCA,VALCDE FROM LBPRDDAT/LO043004) WHERE MARCA>=996 GROUP BY CODCIA,NUMFAC) AS T4 ON T4.NUMFAC=T3.FACNU3
               WHERE T3.NUMFAC IS NULL AND T3.FACCO4=" . $compFiltro . " AND T3.FACME1=" . $mes . " AND T3.FACANO=" . $anio . "))GROUP BY FACCO4,FACFE1,FACTI3 ORDER BY FACFE1";
            } else {
                $sql = "SELECT FACCO4,FACFE1,FACTI3,COUNT(*) AS FACTRA, SUM(FACTO2) FACTO2,SUM(FACSU3) FACSU3,SUM(FACIM1) FACIM1,SUM(FACTO3) FACTO3
                FROM (SELECT FACCO4,FACNU3,FACFE1,FACTO2,FACSU3-VALTOTR FACSU3,(FACIM1 -(VALTOTR * (VALIMP/FACSU3))) FACIM1,CASE WHEN (FACTO3-VALTOTR-(VALTOTR * (VALIMP/FACSU3)))<0 THEN 0 ELSE FACTO3-VALTOTR-(VALTOTR * (VALIMP/FACSU3)) END FACTO3,
                CASE WHEN FACCO4=1 AND FACTI3='USS' THEN 'LPS' ELSE FACTI3 END AS FACTI3 FROM (SELECT FACCO4,FACIM1,FACFE1,FACNU3,FACTO2,(FACSU3* FACFA3) FACSU3,COALESCE((VALCDE* FACFA3), 0) AS VALTOTR,(FACIM1* FACFA3) VALIMP, (FACTO3 * FACFA3) FACTO3,FACTI3 FROM(
                SELECT * FROM(SELECT CODCIA FACCO4,TOTDES FACTO2, TOTCDE FACSU3, VALIMP FACIM1,TOTFIN FACTO3,FACCAM FACFA3, FECFAC FACFE1,ANOPRO FACANO,
                MESPRO FACME1,NUMP10 FACP10,NUMFAC FACNU3,ESTADO FACAN1,TIPFAC FACTI3
                FROM LBPRDDAT/LO042902 UNION ALL SELECT FACCO4,FACTO2,FACSU3,FACIM1,FACTO3,FACFA3,FACFE1,FACANO,FACME1,FACP10,FACNU3,FACAN1,FACTI3
                FROM LBPRDDAT/FACAR213)AS T1 LEFT JOIN LBPRDDAT/LO145101 AS T2 ON T1.FACNU3 = T2.NUMFAC WHERE FACAN1<>'A') AS T3 LEFT JOIN (SELECT CODCIA,NUMFAC,SUM(VALCDE) VALCDE
                FROM(SELECT FACCO6 CODCIA,FACNU5 NUMFAC,FACMA1 MARCA,FACV02 VALCDE FROM LBPRDDAT/FACAR3
                UNION ALL SELECT CODCIA,NUMFAC,MARCA,VALCDE FROM LBPRDDAT/LO043004) WHERE MARCA>=996 GROUP BY CODCIA,NUMFAC) AS T4 ON T4.NUMFAC=T3.FACNU3
                WHERE T3.NUMFAC IS NULL AND T3.FACCO4=" . $compFiltro . " AND T3.FACME1=" . $mes . " AND T3.FACANO=" . $anio . "))GROUP BY FACCO4,FACFE1,FACTI3 ORDER BY FACFE1";
            }
        }

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
    //////////////////////////
    /* ZLO0001PRT */
    //RECIBO
    private function listCorre(string $fac, string $id): array
    {
        $sql = "SELECT CODCIA,TIPFAC,NUMFAC,CORRELATIVO FROM(
            SELECT CODCIA,TIPFAC,NUMFAC,FACEXT CORRELATIVO FROM(SELECT CODCIA,TIPFAC,NUMFAC,FACEXT FROM LBPRDDAT/LO1070 UNION ALL
            SELECT CODCIA,TIPDOC,NUMDOC,CONCAT('00000000',CONCAT(REPLACE(SERIE, ' ', ''),LPAD(CAST(CORDOC AS VARCHAR(8)), 8, '0'))) AS FACEXT FROM LBPRDDAT/LO1925) AS T1
            UNION ALL
            SELECT CODCIA,0 AS TIPFAC,NUMFAC,FYDUCA CORRELATIVO FROM LBPRDDAT/LO1404)
            WHERE NUMFAC=" . $fac . " AND CODCIA=" . $id . "";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
    private function listEnca(string $fac, string $id): array
    {
        $sql = "SELECT FACCO4,FACNU3,FACCI2,FACCO5,DESCLI,FACTI2,FACNU4,MAENO3,FACFE1,
           COALESCE(DIAPLN, FACDI1)FACDI1,FACTI3,FACGR2,FACBU2,FACP01,PEDPRE,FACF03,FACLU2,
           FACTR2,FACF02,FACSU2,FACTO2,FACIM1,FACTO3
           FROM LBPRDDAT/FACAR215 INNER JOIN LBPRDDAT/LO0401 ON FACAR215.FACNU3=LO0401.NUMFAC
           LEFT JOIN LBPRDDAT/LO0907 ON LO0907.CODCIA=FACAR215.FACCO4 AND
           LO0907.NUMFAC=FACAR215.FACNU3 INNER JOIN LBPRDDAT/MAEA01 ON MAEA01.MAEC14=FACAR215.FACCO4
           AND MAEA01.MAEC15=FACAR215.FACNU4
           LEFT JOIN LBPRDDAT/LO026101 ON LO026101.PEDFAC=FACAR215.FACP01
           WHERE FACAR215.FACNU3=" . $fac . " AND FACCO4=" . $id . "";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
    private function listEnca2(string $fac, string $id): array
    {
        $sql = "SELECT LO042903.CODCIA FACCO4,LO042903.NUMFAC FACNU3,0 FACCI2,CODCL2
           FACCO5,DESCLI,TIPFAC FACTI2,NUMVEN FACNU4,MAENO3,FECFAC FACFE1,DIAPLA FACDI1,
           TIPMON FACTI3,VALIMP FACGR2,BULNUM FACBU2,NUMP01 FACP01,
           0 PEDPRE,FECVEN FACF03,LUGEMI FACLU2,TRANSP FACTR2,FECEMB FACF02,
          SUBTOT FACSU2,TOTDES FACTO2,TOTCDE,VALIMP FACIM1, TOTFIN FACTO3,RCONCE,RCLANU
          FROM LBPRDDAT/LO042903 INNER JOIN LBPRDDAT/MAEA01 ON MAEA01.MAEC15 =LO042903.NUMVEN
          LEFT JOIN LBPRDDAT/LO1621 ON LO1621.NUMFAC = LO042903.NUMFAC
          WHERE LO042903.NUMFAC=" . $fac . " AND LO042903.CODCIA=" . $id . " ";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
    private function listDeta(string $fac, string $id): array
    {
        $sql = "SELECT FACNU5,FACMA1,FACCO7,FACCO8,FACTA1,FACCA1,FACCA2,FACNI1,FACDE1,CASE WHEN FACPR5=0 THEN FACPR1/12 ELSE FACPR5 END FACPR5,FACV01
           FROM LBPRDDAT/FACAR3 WHERE FACNU5=" . $fac . " AND FACCO6=" . $id . " AND FACMA1<=995 ORDER BY FACMA1";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
    private function listDeta2(string $fac, string $id): array
    {
        $sql = "SELECT NUMFAC FACNU5,MARCA FACMA1,ESTILO FACCO7,COLOR FACCO8,TALLA FACTA1,CALIDA FACCA1,CANTID FACCA2,NIVPRE FACNI1,PORDES FACDE1,CASE WHEN PRED02=0 THEN PRED01/12 ELSE PRED02 END FACPR5,VALCDE FACV01
           FROM LBPRDDAT/LO0430 WHERE NUMFAC=" . $fac . " AND CODCIA=" . $id . " AND MARCA<=995 ORDER BY MARCA";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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

    private function sqlpruebas(): array
    {
        $sql = "SELECT * FROM (SELECT ROW_NUMBER() OVER ( ORDER BY ESTILO ASC) AS RowNum, MAEMAR, MAETIP, ESTILO, TTOT, MESTOT, UNIVEN, PROMEN, EXIACT, ROTINV, MESINV, PORDES, FECING, FECCOM, FECVEN, DIAANT, DIAANC, DIAANV, TIPINV, MARCA, GENERO,COUNT(*) OVER() AS TOTALROWS
    FROM (SELECT T1.maemar, T1.maetip, T1.maecod ESTILO, COALESCE(T3.UNITOT,0) TTOT, COALESCE(T4.UNITOT, 0) MESTOT,
    COALESCE(T2.UNIVEN,0) UNIVEN, COALESCE(T2.PROMEN,0) PROMEN, COALESCE(T2.EXIACT,0) EXIACT, COALESCE(T2.ROTINV,0) ROTINV, COALESCE(T2.MESINV,0) MESINV,
    COALESCE(T2.PORDES,0) PORDES, COALESCE(T2.FECING,0) FECING, COALESCE(T2.FECCOM,0) FECCOM,
    COALESCE(T2.FECVEN,0) FECVEN, COALESCE(T2.DIAANT,0) DIAANT, COALESCE(T2.DIAANC,0) DIAANC, COALESCE(T2.DIAANV,0) DIAANV,
    CASE T2.TIPINV WHEN '1' THEN 'L' WHEN '2' THEN 'D' WHEN '3' THEN 'O' WHEN '89' THEN 'NR' ELSE '*' END TIPINV, COALESCE(T5.DESDES,' ') MARCA, COALESCE(T6.ARCD07,' ') GENERO
    FROM (SELECT maemar, maecod, maetip FROM lbprddat/maear201 WHERE MAEC12=1    GROUP BY maemar, maecod, maetip) AS T1
    LEFT JOIN (SELECT * FROM LBPRDDAT/LO0704 WHERE CODIGO = 1 AND TIPINV='2') AS T2 ON T1.MAECOD = T2.ESTILO
    LEFT JOIN (SELECT estilo, SUM(unitot) unitot FROM lbprddat/lo222601

    WHERE codagr = 1 GROUP BY estilo) AS T3 ON T3.ESTILO = T1.MAECOD
    LEFT JOIN (SELECT ESTILO, UNITOT FROM LBPRDDAT/lo2228 WHERE CODAGR = 1) AS T4 ON T1.MAECOD = T4.ESTILO
    LEFT JOIN LBPRDDAT/desarc AS T5 ON T5.DESCO1 = T1.MAEMAR AND T5.DESCOD=1
    LEFT JOIN LBPRDDAT/ARCA08 AS T6 ON T6.ARCTI2 = T1.MAETIP
    GROUP BY T1.maemar, T1.maetip,T1.maecod, T5.DESDES, T6.ARCD07, T3.UNITOT, T4.UNITOT, T2.UNIVEN, T2.PROMEN, T2.EXIACT, T2.ROTINV, T2.MESINV, T2.PORDES, T2.FECING, T2.FECCOM, T2.FECVEN, T2.DIAANT, T2.DIAANC, T2.DIAANV, T2.TIPINV
    ) AS T) AS T1 WHERE RowNum BETWEEN 0 + 1 AND 0 + 20

   ";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
}
?>