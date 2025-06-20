<?php

class ZLO0020PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request, string $fechaFiltro,string $usuario, string $case,string $filtro, string $mostrar): void
    {
        switch ($request) {
            case "ListPanel1":
                echo json_encode($this->listPanel1($fechaFiltro,$usuario,$case,$filtro,$mostrar));
            break;
            case "ListPanel2":
                echo json_encode($this->listPanel2($fechaFiltro,$usuario,$case,$filtro,$mostrar));
            break;
            case "ListPanel3":
                echo json_encode($this->listPanel3($fechaFiltro,$usuario,$case,$filtro,$mostrar));
            break;
            case "ListPanel4":
                echo json_encode($this->listPanel4($fechaFiltro,$usuario,$case,$filtro,$mostrar));
            break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function listPanel1(string $fechaFiltro, string $usuario, string $case,string $filtro, string $mostrar): array
    {
        $tablaMES="";
        $tablaMESV="";
            if ($case==1) {
                $tablaMES="LO0711";
                $tablaMESV="LO161602";
            }else if ($case==0){
                $tablaMES="LO0850";
                $tablaMESV="LO161501";
            }
        $anoFiltro = intval(substr($fechaFiltro, 0, 4));
        $anoFiltro2=$anoFiltro;
        $mesFiltro = intval(substr($fechaFiltro, 4, 2));
        $mesFiltro2=$mesFiltro-1;
        if ($mesFiltro2==0) {
            $mesFiltro2=12;
            $anoFiltro2=$anoFiltro-1;
        }
        $showBy="";
        $showBy2="";
        if ($mostrar=='1') {
            $showBy=" WHERE ID IN(4)";
            $showBy2=" AND ID IN(4)";
        }else if ($mostrar=='2') {
            $showBy=" WHERE ID IN(9,10,11,12,13,14,15,16)";
            $showBy2=" AND ID IN(9,10,11,12,13,14,15,16)";
        }
        $sqlCTE="";
        $filtro1="";
        $filtro2="";
        if ($filtro!="0" && $filtro!="") {
            $filtro1=" AND T1.FILTRO = '$filtro'";
            $filtro2=" WHERE FILTRO='G' OR FILTRO = '$filtro' $showBy2";
            if ($filtro=='G') {
                $sqlCTE="SELECT  0 AS CODSEC, ID, COMDES,FILTRO,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
                FROM(
                    SELECT ID, COMDES,'G' AS FILTRO,MON, ANO1, ANO2,VENDEDOR FROM CTET1 ORDER BY ID
                ) AS T
                GROUP BY ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR
                $showBy
                ORDER BY  ID,VENDEDOR,COMDES";
            }else {
                $sqlCTE="SELECT  0 AS CODSEC, ID, COMDES,FILTRO,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
                FROM(
                (SELECT  ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR FROM CTET2 ORDER BY ID)
                UNION ALL (
                SELECT CTET1.ID,'VENTAS NORMALES' AS COMDES,'N' AS FILTRO,CTET1.MON,(CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2
                FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                ORDER BY CTET1.ID)
                UNION ALL
                (SELECT ID, T2.DESCRI AS COMDES, FILTRO, MON, SUM(ANO1) AS ANO1, SUM(ANO2) AS ANO2, '0' AS VENDEDOR
                FROM (SELECT ID, COMDES, FILTRO, MON, ANO1, ANO2, '0' AS VENDEDOR
                    FROM CTET2
                    UNION ALL
                    (
                        SELECT CTET1.ID, 'VENTAS NORMALES' AS COMDES, 'N' AS FILTRO, CTET1.MON, (CTET1.ANO1 - COALESCE(CTET2.ANO1, 0)) AS ANO1,
                        (CTET1.ANO2 - COALESCE(CTET2.ANO2, 0)) AS ANO2, '1' AS VENDEDOR
                        FROM CTET1
                        INNER JOIN (
                            SELECT ID, SUM(ANO1) ANO1, SUM(ANO2) ANO2
                            FROM CTET2
                            GROUP BY ID
                        ) AS CTET2 ON CTET1.ID = CTET2.ID
                        ORDER BY CTET1.ID
                    )
                ) AS T1
                INNER JOIN LBPRDDAT/LO0702 AS T2 ON T1.ID = T2.CODIGO
                WHERE T2.CODIGO IN (4, 9, 10, 11, 12, 13, 14, 15, 16)
                GROUP BY ID, T2.DESCRI, FILTRO, MON)

                ) AS T
                $filtro2
                GROUP BY ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR ORDER BY  ID,VENDEDOR,COMDES";
            }
        } else {
            $sqlCTE=" SELECT  0 AS CODSEC, ID, COMDES,FILTRO,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
            FROM(
            (SELECT ID, COMDES,'G' AS FILTRO,MON, ANO1, ANO2,VENDEDOR FROM CTET1 ORDER BY ID)
            UNION ALL (
            (SELECT  ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR FROM CTET2 ORDER BY ID)
             UNION ALL
                (
                SELECT CTET1.ID,'VENTAS NORMALES' AS COMDES,'N' AS FILTRO,CTET1.MON,(CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2
                 FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                 ORDER BY CTET1.ID
                )
            ) ORDER BY  ID) AS T
            $showBy
            GROUP BY ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR ORDER BY  ID,VENDEDOR,COMDES";
        }
            $sql="";
            $sql = "WITH CTET1 AS (

                SELECT T3.CODIGO AS ID,T3.DESCRI COMDES,MON, SUM(ANO1) ANO1, SUM(ANO2) ANO2,'0' AS VENDEDOR
                FROM (SELECT  T1.CODCIA, T3.NOMCIA,T4.RELUS7 MON,
                T1.ANO1 ANO1,COALESCE(T2.ANO2,0) ANO2
                FROM (SELECT T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO1
                FROM lbprddat/LO0705 AS T2 LEFT JOIN  lbprddat/".$tablaMES." AS T1
                ON T1.CODCIA = T2.CODCIA AND T1.ANOPRO = ".$anoFiltro." AND T1.MESPRO = ".$mesFiltro."
                INNER JOIN lbprddat/LO0686 AS T3 ON T2.CODCIA = T3.CODCIA
                GROUP BY T2.CODCIA) AS T1 INNER JOIN
                (SELECT T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO2
                FROM lbprddat/LO0705 AS T2 LEFT JOIN lbprddat/".$tablaMES." AS T1
                ON T1.CODCIA = T2.CODCIA AND T1.ANOPRO = ".$anoFiltro2." AND T1.MESPRO = ".$mesFiltro2."
                INNER JOIN lbprddat/LO0686 AS T3 ON T2.CODCIA = T3.CODCIA
                GROUP BY T2.CODCIA) AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN lbprddat/LO0705 AS T3 ON T3.CODCIA = T1.CODCIA
                INNER JOIN lbprddat/RELAR4 AS T4 ON T4.RELCO2 = T1.CODCIA

                INNER JOIN lbprddat/DETA1699 AS T5 ON T5.DETC90 = T1.CODCIA WHERE
                T5.DETUSU = '".$usuario."' AND T5.DETPR1 = 'LO1512P') AS T1
                INNER JOIN LBPRDDAT/LO0703 AS T2 ON T1.CODCIA=T2.CODCIA
                INNER JOIN LBPRDDAT/LO0702 AS T3 ON T2.CODIGO=T3.CODIGO
                WHERE T3.CODIGO IN (4,9,10,11,12,13,14,15,16)
                GROUP BY T3.CODIGO,T3.DESCRI, MON),

                CTET2 AS (
                SELECT T3.CODIGO AS ID,T1.COMDES,MON,FILTRO, SUM(ANO1) ANO1, SUM(ANO2) ANO2,'2' AS VENDEDOR
                FROM (
                SELECT T1.CODCIA ID,T3.MAENO3 COMDES,
                CASE WHEN T1.CODVEN = 60 OR T1.CODVEN = 61 THEN 'T'
                WHEN T1.CODVEN = 50 OR T1.CODVEN = 23 THEN 'V'
                WHEN T1.CODVEN = 99 OR T1.CODVEN = 98 THEN 'N' ELSE 'M' END AS FILTRO,
                T6.RELUS7 AS MON, COALESCE(T1.ANO1,0) ANO1,COALESCE(T1.ANO2,0) ANO2
                FROM (SELECT ANO1.CODCIA,ANO1.CODVEN,ANO1.VALOR AS ANO1, ANO2.VALOR AS ANO2
                FROM (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/".$tablaMESV." AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=".$anoFiltro." AND A2.MESPRO = ".$mesFiltro."
                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO1
                INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/".$tablaMESV." AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=".$anoFiltro2." AND A2.MESPRO = ".$mesFiltro2."

                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO2
                ON ANO1.CODCIA = ANO2.CODCIA AND ANO1.CODVEN = ANO2.CODVEN) AS T1
                INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
                INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
                WHERE  T1.CODCIA NOT IN(77,54)) AS T1
                INNER JOIN LBPRDDAT/LO0703 AS T2 ON T1.ID=T2.CODCIA
                INNER JOIN LBPRDDAT/LO0702 AS T3 ON T2.CODIGO=T3.CODIGO
                WHERE T3.CODIGO IN (4,9,10,11,12,13,14,15,16)
                $filtro1
                GROUP BY T3.CODIGO, T1.COMDES,T1.FILTRO,MON)

                $sqlCTE
                ";

                $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            $lastIndex="";
            while ($row = odbc_fetch_array($result)) {
                if ($row['ANO2']!=0) {
                    $row['CRECI']=((($row['ANO1']/$row['ANO2'])-1)*100);
                }else {
                    $row['CRECI']=0;
                }
                if ($case==1) {
                    $row['MON']='D';
                }
                $row['COMDES']=trim($row['COMDES']);
                switch ($row['COMDES']) {
                    case 'Solo Fabrica':
                       $row['COMDES']='Lovable de Honduras';
                       $row['CODSEC']='1';
                       $lastIndex=$row['CODSEC'];
                    break;
                    case 'TIENDAS MODA INTIMA':
                        $row['COMDES']='Honduras (Mod. Íntima)';
                        $row['CODSEC']='3';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Guatemala':
                        $row['COMDES']='Guatemala';
                        $row['CODSEC']='4';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Honduras':
                        $row['COMDES']='Honduras (Lov. Ecommerce)';
                        $row['CODSEC']='2';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais El Salvador':
                        $row['COMDES']='El Salvador';
                        $row['CODSEC']='5';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Costa Rica':
                        $row['COMDES']='Costa Rica';
                        $row['CODSEC']='6';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'REPUBLICA DOMINICANA':
                        $row['COMDES']='Rep. Dominicana';
                        $row['CODSEC']='8';
                        $lastIndex=$row['CODSEC'];
                     break;
                        case 'NICARAGUA':
                            $row['COMDES']='Nicaragua';
                            $row['CODSEC']='7';
                            $lastIndex=$row['CODSEC'];
                        break;
                }
                if ($row['CODSEC']==0) {
                    $row['CODSEC']=$lastIndex;
                }
                if ( intval($row['ANO2'])!=0) {
                    array_push($arrayResult, $row);
                }
                $i++;
            }

            if (count($arrayResult)!=0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                 return ["code" => 200,"data" => $arrayResult];
            }else{
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
            }
    }
    private function listPanel2(string $fechaFiltro, string $usuario, string $case,string $filtro, string $mostrar): array
    {
        $tablaMES="";
        $tablaMESV="";
            if ($case==1) {
                $tablaMES="LO0711";
                $tablaMESV="LO161602";
            }else if ($case==0){
                $tablaMES="LO0850";
                $tablaMESV="LO161501";
            }
        $anoFiltro = substr($fechaFiltro, 0, 4);
        $mesFiltro = substr($fechaFiltro, 4, 2);
        $showBy="";
        $showBy2="";
        if ($mostrar=='1') {
            $showBy=" WHERE ID IN(4)";
            $showBy2=" AND ID IN(4)";
        }else if ($mostrar=='2') {
            $showBy=" WHERE ID IN(9,10,11,12,13,14,15,16)";
            $showBy2=" AND ID IN(9,10,11,12,13,14,15,16)";
        }
        $sqlCTE="";
        $filtro1="";
        $filtro2="";
        if ($filtro!="0" && $filtro!="") {
            $filtro1=" AND T1.FILTRO = '$filtro'";
            $filtro2=" WHERE FILTRO='G' OR FILTRO = '$filtro' $showBy2";
            if ($filtro=='G') {
                $sqlCTE="SELECT  0 AS CODSEC, ID, COMDES,FILTRO,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
                FROM(
                    SELECT ID, COMDES,'G' AS FILTRO,MON, ANO1, ANO2,VENDEDOR FROM CTET1 ORDER BY ID
                ) AS T
                $showBy
                GROUP BY ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR ORDER BY  ID,VENDEDOR,COMDES";
              }else {
                $sqlCTE="SELECT  0 AS CODSEC, ID, COMDES,FILTRO,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
                FROM(
                (SELECT  ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR FROM CTET2 ORDER BY ID)
                UNION ALL (
                SELECT CTET1.ID,'VENTAS NORMALES' AS COMDES,'N' AS FILTRO,CTET1.MON,(CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2
                FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                ORDER BY CTET1.ID)
                UNION ALL
                (SELECT ID, T2.DESCRI AS COMDES, FILTRO, MON, SUM(ANO1) AS ANO1, SUM(ANO2) AS ANO2, '0' AS VENDEDOR
                FROM (SELECT ID, COMDES, FILTRO, MON, ANO1, ANO2, '0' AS VENDEDOR
                    FROM CTET2
                    UNION ALL
                    (
                        SELECT CTET1.ID, 'VENTAS NORMALES' AS COMDES, 'N' AS FILTRO, CTET1.MON, (CTET1.ANO1 - COALESCE(CTET2.ANO1, 0)) AS ANO1,
                        (CTET1.ANO2 - COALESCE(CTET2.ANO2, 0)) AS ANO2, '1' AS VENDEDOR
                        FROM CTET1
                        INNER JOIN (
                            SELECT ID, SUM(ANO1) ANO1, SUM(ANO2) ANO2
                            FROM CTET2
                            GROUP BY ID
                        ) AS CTET2 ON CTET1.ID = CTET2.ID
                        ORDER BY CTET1.ID
                    )
                ) AS T1
                INNER JOIN LBPRDDAT/LO0702 AS T2 ON T1.ID = T2.CODIGO
                WHERE T2.CODIGO IN (4, 9, 10, 11, 12, 13, 14, 15, 16)
                GROUP BY ID, T2.DESCRI, FILTRO, MON)

                ) AS T
                $filtro2
                GROUP BY ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR ORDER BY  ID,VENDEDOR,COMDES";
            }
        } else {
            $sqlCTE="SELECT  0 AS CODSEC, ID, COMDES,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
            FROM(
            (SELECT ID, COMDES,MON, ANO1, ANO2,VENDEDOR FROM CTET1 ORDER BY ID)
            UNION ALL (
            (SELECT  ID, COMDES,MON, ANO1, ANO2,VENDEDOR FROM CTET2 ORDER BY ID)
             UNION ALL
                (
                SELECT CTET1.ID,'VENTAS NORMALES' AS COMDES,CTET1.MON,(CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2
                 FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                 ORDER BY CTET1.ID
                )
            ) ORDER BY  ID)AS T
            $showBy
            GROUP BY ID, COMDES,MON, ANO1, ANO2,VENDEDOR ORDER BY  ID,VENDEDOR,COMDES";
        }
            $sql="";
            $sql = "WITH CTET1 AS (

                SELECT T3.CODIGO AS ID,T3.DESCRI COMDES,MON, SUM(ANO1) ANO1, SUM(ANO2) ANO2,'0' AS VENDEDOR
                FROM (SELECT  T1.CODCIA, T3.NOMCIA,T4.RELUS7 MON,
                T1.ANO1 ANO1,COALESCE(T2.ANO2,0) ANO2
                FROM (SELECT T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO1
                FROM lbprddat/LO0705 AS T2 LEFT JOIN  lbprddat/".$tablaMES." AS T1
                ON T1.CODCIA = T2.CODCIA AND T1.ANOPRO = ".($anoFiltro)." AND T1.MESPRO = ".$mesFiltro."
                INNER JOIN lbprddat/LO0686 AS T3 ON T2.CODCIA = T3.CODCIA
                GROUP BY T2.CODCIA) AS T1 INNER JOIN
                (SELECT T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO2
                FROM lbprddat/LO0705 AS T2 LEFT JOIN lbprddat/".$tablaMES." AS T1
                ON T1.CODCIA = T2.CODCIA AND T1.ANOPRO = ".($anoFiltro-1)." AND T1.MESPRO = ".$mesFiltro."
                INNER JOIN lbprddat/LO0686 AS T3 ON T2.CODCIA = T3.CODCIA
                GROUP BY T2.CODCIA) AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN lbprddat/LO0705 AS T3 ON T3.CODCIA = T1.CODCIA
                INNER JOIN lbprddat/RELAR4 AS T4 ON T4.RELCO2 = T1.CODCIA

                INNER JOIN lbprddat/DETA1699 AS T5 ON T5.DETC90 = T1.CODCIA WHERE
                T5.DETUSU = '".$usuario."' AND T5.DETPR1 = 'LO1512P') AS T1
                INNER JOIN LBPRDDAT/LO0703 AS T2 ON T1.CODCIA=T2.CODCIA
                INNER JOIN LBPRDDAT/LO0702 AS T3 ON T2.CODIGO=T3.CODIGO
                WHERE T3.CODIGO IN (4,9,10,11,12,13,14,15,16)
                GROUP BY T3.CODIGO,T3.DESCRI, MON),

                CTET2 AS (
                SELECT T3.CODIGO AS ID,T1.COMDES,MON,FILTRO, SUM(ANO1) ANO1, SUM(ANO2) ANO2,'2' AS VENDEDOR
                FROM (
                SELECT T1.CODCIA ID,T3.MAENO3 COMDES,
                CASE WHEN T1.CODVEN = 60 OR T1.CODVEN = 61 THEN 'T'
                WHEN T1.CODVEN = 50 OR T1.CODVEN = 23 THEN 'V'
                WHEN T1.CODVEN = 99 OR T1.CODVEN = 98 THEN 'N' ELSE 'M' END AS FILTRO,
                T6.RELUS7 AS MON, COALESCE(T1.ANO1,0) ANO1,COALESCE(T1.ANO2,0) ANO2
                FROM (SELECT ANO1.CODCIA,ANO1.CODVEN,ANO1.VALOR AS ANO1, ANO2.VALOR AS ANO2
                FROM (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/".$tablaMESV." AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=".$anoFiltro." AND A2.MESPRO = ".$mesFiltro."
                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO1
                INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/".$tablaMESV." AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=".($anoFiltro-1)." AND A2.MESPRO = ".$mesFiltro."

                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO2
                ON ANO1.CODCIA = ANO2.CODCIA AND ANO1.CODVEN = ANO2.CODVEN) AS T1
                INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
                INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
                WHERE  T1.CODCIA NOT IN(77,54)) AS T1
                INNER JOIN LBPRDDAT/LO0703 AS T2 ON T1.ID=T2.CODCIA
                INNER JOIN LBPRDDAT/LO0702 AS T3 ON T2.CODIGO=T3.CODIGO
                WHERE T3.CODIGO IN (4,9,10,11,12,13,14,15,16)
                $filtro1
                GROUP BY T3.CODIGO, T1.COMDES,T1.FILTRO,MON)

                $sqlCTE
                ";

            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            $lastIndex="";
            while ($row = odbc_fetch_array($result)) {
                if ($row['ANO2']!=0) {
                    $row['CRECI']=((($row['ANO1']/$row['ANO2'])-1)*100);
                }else {
                    $row['CRECI']=0;
                }
                if ($case==1) {
                    $row['MON']='D';
                }
                $row['COMDES']=trim($row['COMDES']);
                switch ($row['COMDES']) {
                    case 'Solo Fabrica':
                       $row['COMDES']='Lovable de Honduras';
                       $row['CODSEC']='1';
                       $lastIndex=$row['CODSEC'];
                    break;
                    case 'TIENDAS MODA INTIMA':
                        $row['COMDES']='Honduras (Mod. Íntima)';
                        $row['CODSEC']='3';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Guatemala':
                        $row['COMDES']='Guatemala';
                        $row['CODSEC']='4';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Honduras':
                        $row['COMDES']='Honduras (Lov. Ecommerce)';
                        $row['CODSEC']='2';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais El Salvador':
                        $row['COMDES']='El Salvador';
                        $row['CODSEC']='5';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Costa Rica':
                        $row['COMDES']='Costa Rica';
                        $row['CODSEC']='6';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'REPUBLICA DOMINICANA':
                        $row['COMDES']='Rep. Dominicana';
                        $row['CODSEC']='8';
                        $lastIndex=$row['CODSEC'];
                     break;
                        case 'NICARAGUA':
                            $row['COMDES']='Nicaragua';
                            $row['CODSEC']='7';
                            $lastIndex=$row['CODSEC'];
                        break;
                }
                if ($row['CODSEC']==0) {
                    $row['CODSEC']=$lastIndex;
                }
                if ( intval($row['ANO2'])!=0) {
                    array_push($arrayResult, $row);
                }
                $i++;
            }
            if (count($arrayResult)!=0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                 return ["code" => 200,"sql"=>$sql,"data" => $arrayResult];
            }else{
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
            }
    }
    private function listPanel3(string $fechaFiltro, string $usuario, string $case,string $filtro, string $mostrar): array
    {
        $tablaMES="";
        $tablaMESV="";
            if ($case==1) {
                $tablaMES="LO0711";
                $tablaMESV="LO161602";
            }else if ($case==0){
                $tablaMES="LO0850";
                $tablaMESV="LO161501";
            }
        $anoFiltro = substr($fechaFiltro, 0, 4);
        $mesFiltro = substr($fechaFiltro, 4, 2);
        $showBy="";
        $showBy2="";
        if ($mostrar=='1') {
            $showBy=" WHERE ID IN(4)";
            $showBy2=" AND ID IN(4)";
        }else if ($mostrar=='2') {
            $showBy=" WHERE ID IN(9,10,11,12,13,14,15,16)";
            $showBy2=" AND ID IN(9,10,11,12,13,14,15,16)";
        }
        $sqlCTE="";
        $filtro1="";
        $filtro2="";
        if ($filtro!="0" && $filtro!="") {
            $filtro1=" AND T1.FILTRO = '$filtro'";
            $filtro2=" WHERE FILTRO='G' OR FILTRO = '$filtro' $showBy2";
            if ($filtro=='G') {
                $sqlCTE="SELECT  0 AS CODSEC, ID, COMDES,FILTRO,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
                FROM(
                    SELECT ID, COMDES,'G' AS FILTRO,MON, ANO1, ANO2,VENDEDOR FROM CTET1 ORDER BY ID
                ) AS T
                $showBy
                GROUP BY ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR ORDER BY  ID,VENDEDOR,COMDES";
              }else {
                $sqlCTE="SELECT  0 AS CODSEC, ID, COMDES,FILTRO,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
                FROM(
                (SELECT  ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR FROM CTET2 ORDER BY ID)
                UNION ALL (
                SELECT CTET1.ID,'VENTAS NORMALES' AS COMDES,'N' AS FILTRO,CTET1.MON,(CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2
                FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                ORDER BY CTET1.ID)
                UNION ALL
                (SELECT ID, T2.DESCRI AS COMDES, FILTRO, MON, SUM(ANO1) AS ANO1, SUM(ANO2) AS ANO2, '0' AS VENDEDOR
                FROM (SELECT ID, COMDES, FILTRO, MON, ANO1, ANO2, '0' AS VENDEDOR
                    FROM CTET2
                    UNION ALL
                    (
                        SELECT CTET1.ID, 'VENTAS NORMALES' AS COMDES, 'N' AS FILTRO, CTET1.MON, (CTET1.ANO1 - COALESCE(CTET2.ANO1, 0)) AS ANO1,
                        (CTET1.ANO2 - COALESCE(CTET2.ANO2, 0)) AS ANO2, '1' AS VENDEDOR
                        FROM CTET1
                        INNER JOIN (
                            SELECT ID, SUM(ANO1) ANO1, SUM(ANO2) ANO2
                            FROM CTET2
                            GROUP BY ID
                        ) AS CTET2 ON CTET1.ID = CTET2.ID
                        ORDER BY CTET1.ID
                    )
                ) AS T1
                INNER JOIN LBPRDDAT/LO0702 AS T2 ON T1.ID = T2.CODIGO
                WHERE T2.CODIGO IN (4, 9, 10, 11, 12, 13, 14, 15, 16)
                GROUP BY ID, T2.DESCRI, FILTRO, MON)

                ) AS T
                $filtro2
                GROUP BY ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR ORDER BY  ID,VENDEDOR,COMDES";
            }
        } else {
            $sqlCTE="SELECT  0 AS CODSEC, ID, COMDES,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
            FROM(
            (SELECT ID, COMDES,MON, ANO1, ANO2,VENDEDOR FROM CTET1 ORDER BY ID)
            UNION ALL (
            (SELECT  ID, COMDES,MON, ANO1, ANO2,VENDEDOR FROM CTET2 ORDER BY ID)
             UNION ALL
                (
                SELECT CTET1.ID,'VENTAS NORMALES' AS COMDES,CTET1.MON,(CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2
                 FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                 ORDER BY CTET1.ID
                )
            ) ORDER BY  ID)AS T
            $showBy
            GROUP BY ID, COMDES,MON, ANO1, ANO2,VENDEDOR ORDER BY  ID,VENDEDOR,COMDES";
        }
            $sql="";
            $sql = "WITH CTET1 AS (

                SELECT T3.CODIGO AS ID,T3.DESCRI COMDES,MON, SUM(ANO1) ANO1, SUM(ANO2) ANO2,'0' AS VENDEDOR
                FROM (SELECT  T1.CODCIA, T3.NOMCIA,T4.RELUS7 MON,
                T1.ANO1 ANO1,COALESCE(T2.ANO2,0) ANO2
                FROM (SELECT T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO1
                FROM lbprddat/LO0705 AS T2 LEFT JOIN  lbprddat/".$tablaMES." AS T1
                ON T1.CODCIA = T2.CODCIA AND T1.ANOPRO = ".($anoFiltro)." AND T1.MESPRO BETWEEN 1 AND 12
                INNER JOIN lbprddat/LO0686 AS T3 ON T2.CODCIA = T3.CODCIA
                GROUP BY T2.CODCIA) AS T1 INNER JOIN
                (SELECT T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO2
                FROM lbprddat/LO0705 AS T2 LEFT JOIN lbprddat/".$tablaMES." AS T1
                ON T1.CODCIA = T2.CODCIA AND T1.ANOPRO = ".($anoFiltro-1)." AND T1.MESPRO BETWEEN 1 AND 12
                INNER JOIN lbprddat/LO0686 AS T3 ON T2.CODCIA = T3.CODCIA
                GROUP BY T2.CODCIA) AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN lbprddat/LO0705 AS T3 ON T3.CODCIA = T1.CODCIA
                INNER JOIN lbprddat/RELAR4 AS T4 ON T4.RELCO2 = T1.CODCIA

                INNER JOIN lbprddat/DETA1699 AS T5 ON T5.DETC90 = T1.CODCIA WHERE
                T5.DETUSU = '".$usuario."' AND T5.DETPR1 = 'LO1512P') AS T1
                INNER JOIN LBPRDDAT/LO0703 AS T2 ON T1.CODCIA=T2.CODCIA
                INNER JOIN LBPRDDAT/LO0702 AS T3 ON T2.CODIGO=T3.CODIGO
                WHERE T3.CODIGO IN (4,9,10,11,12,13,14,15,16)
                GROUP BY T3.CODIGO,T3.DESCRI, MON),

                CTET2 AS (
                SELECT T3.CODIGO AS ID,T1.COMDES,MON,FILTRO, SUM(ANO1) ANO1, SUM(ANO2) ANO2,'2' AS VENDEDOR
                FROM (
                SELECT T1.CODCIA ID,T3.MAENO3 COMDES,
                CASE WHEN T1.CODVEN = 60 OR T1.CODVEN = 61 THEN 'T'
                WHEN T1.CODVEN = 50 OR T1.CODVEN = 23 THEN 'V'
                WHEN T1.CODVEN = 99 OR T1.CODVEN = 98 THEN 'N' ELSE 'M' END AS FILTRO,
                T6.RELUS7 AS MON, COALESCE(T1.ANO1,0) ANO1,COALESCE(T1.ANO2,0) ANO2
                FROM (SELECT ANO1.CODCIA,ANO1.CODVEN,ANO1.VALOR AS ANO1, ANO2.VALOR AS ANO2
                FROM (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/".$tablaMESV." AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=".$anoFiltro." AND A2.MESPRO BETWEEN 1 AND 12
                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO1
                INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/".$tablaMESV." AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=".($anoFiltro-1)." AND A2.MESPRO BETWEEN 1 AND 12

                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO2
                ON ANO1.CODCIA = ANO2.CODCIA AND ANO1.CODVEN = ANO2.CODVEN) AS T1
                INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
                INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
                WHERE  T1.CODCIA NOT IN(77,54)) AS T1
                INNER JOIN LBPRDDAT/LO0703 AS T2 ON T1.ID=T2.CODCIA
                INNER JOIN LBPRDDAT/LO0702 AS T3 ON T2.CODIGO=T3.CODIGO
                WHERE T3.CODIGO IN (4,9,10,11,12,13,14,15,16)
                $filtro1
                GROUP BY T3.CODIGO, T1.COMDES,T1.FILTRO,MON)

                $sqlCTE
                ";

            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            $lastIndex="";
            while ($row = odbc_fetch_array($result)) {
                if ($row['ANO2']!=0) {
                    $row['CRECI']=((($row['ANO1']/$row['ANO2'])-1)*100);
                }else {
                    $row['CRECI']=0;
                }
                if ($case==1) {
                    $row['MON']='D';
                }
                $row['COMDES']=trim($row['COMDES']);
                switch ($row['COMDES']) {
                    case 'Solo Fabrica':
                       $row['COMDES']='Lovable de Honduras';
                       $row['CODSEC']='1';
                       $lastIndex=$row['CODSEC'];
                    break;
                    case 'TIENDAS MODA INTIMA':
                        $row['COMDES']='Honduras (Mod. Íntima)';
                        $row['CODSEC']='3';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Guatemala':
                        $row['COMDES']='Guatemala';
                        $row['CODSEC']='4';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Honduras':
                        $row['COMDES']='Honduras (Lov. Ecommerce)';
                        $row['CODSEC']='2';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais El Salvador':
                        $row['COMDES']='El Salvador';
                        $row['CODSEC']='5';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Costa Rica':
                        $row['COMDES']='Costa Rica';
                        $row['CODSEC']='6';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'REPUBLICA DOMINICANA':
                        $row['COMDES']='Rep. Dominicana';
                        $row['CODSEC']='8';
                        $lastIndex=$row['CODSEC'];
                     break;
                        case 'NICARAGUA':
                            $row['COMDES']='Nicaragua';
                            $row['CODSEC']='7';
                            $lastIndex=$row['CODSEC'];
                        break;
                }
                if ($row['CODSEC']==0) {
                    $row['CODSEC']=$lastIndex;
                }
                if ( intval($row['ANO2'])!=0) {
                    array_push($arrayResult, $row);
                }
                $i++;
            }

            if (count($arrayResult)!=0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                 return ["code" => 200,"sql"=>$sql,"data" => $arrayResult];
            }else{
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
            }
    }
    private function listPanel4(string $fechaFiltro, string $usuario, string $case,string $filtro, string $mostrar): array
    {
        $tablaMES="";
        $tablaMESV="";
            if ($case==1) {
                $tablaMES="LO0711";
                $tablaMESV="LO161602";
            }else if ($case==0){
                $tablaMES="LO0850";
                $tablaMESV="LO161501";
            }
        $anoFiltro = substr($fechaFiltro, 0, 4);
        $mesFiltro = substr($fechaFiltro, 4, 2);
        $showBy="";
        $showBy2="";
        if ($mostrar=='1') {
            $showBy=" WHERE ID IN(4)";
            $showBy2=" AND ID IN(4)";
        }else if ($mostrar=='2') {
            $showBy=" WHERE ID IN(9,10,11,12,13,14,15,16)";
            $showBy2=" AND ID IN(9,10,11,12,13,14,15,16)";
        }
        $sqlCTE="";
        $filtro1="";
        $filtro2="";
        if ($filtro!="0" && $filtro!="") {
            $filtro1=" AND T1.FILTRO = '$filtro'";
            $filtro2=" WHERE FILTRO='G' OR FILTRO = '$filtro' $showBy2";
            if ($filtro=='G') {
                $sqlCTE="SELECT  0 AS CODSEC, ID, COMDES,FILTRO,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
                FROM(
                    SELECT ID, COMDES,'G' AS FILTRO,MON, ANO1, ANO2,VENDEDOR FROM CTET1 ORDER BY ID
                ) AS T
                $showBy
                GROUP BY ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR ORDER BY  ID,VENDEDOR,COMDES";
              }else {
                $sqlCTE="SELECT  0 AS CODSEC, ID, COMDES,FILTRO,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
                FROM(
                (SELECT  ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR FROM CTET2 ORDER BY ID)
                UNION ALL (
                SELECT CTET1.ID,'VENTAS NORMALES' AS COMDES,'N' AS FILTRO,CTET1.MON,(CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2
                FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                ORDER BY CTET1.ID)
                UNION ALL
                (SELECT ID, T2.DESCRI AS COMDES, FILTRO, MON, SUM(ANO1) AS ANO1, SUM(ANO2) AS ANO2, '0' AS VENDEDOR
                FROM (SELECT ID, COMDES, FILTRO, MON, ANO1, ANO2, '0' AS VENDEDOR
                    FROM CTET2
                    UNION ALL
                    (
                        SELECT CTET1.ID, 'VENTAS NORMALES' AS COMDES, 'N' AS FILTRO, CTET1.MON, (CTET1.ANO1 - COALESCE(CTET2.ANO1, 0)) AS ANO1,
                        (CTET1.ANO2 - COALESCE(CTET2.ANO2, 0)) AS ANO2, '1' AS VENDEDOR
                        FROM CTET1
                        INNER JOIN (
                            SELECT ID, SUM(ANO1) ANO1, SUM(ANO2) ANO2
                            FROM CTET2
                            GROUP BY ID
                        ) AS CTET2 ON CTET1.ID = CTET2.ID
                        ORDER BY CTET1.ID
                    )
                ) AS T1
                INNER JOIN LBPRDDAT/LO0702 AS T2 ON T1.ID = T2.CODIGO
                WHERE T2.CODIGO IN (4, 9, 10, 11, 12, 13, 14, 15, 16)
                GROUP BY ID, T2.DESCRI, FILTRO, MON)

                ) AS T
                $filtro2
                GROUP BY ID, COMDES,FILTRO,MON, ANO1, ANO2,VENDEDOR ORDER BY  ID,VENDEDOR,COMDES";
            }
        } else {
            $sqlCTE="SELECT  0 AS CODSEC, ID, COMDES,MON, ANO1, ANO2,(ANO1-ANO2) AS VARIA,VENDEDOR
            FROM(
            (SELECT ID, COMDES,MON, ANO1, ANO2,VENDEDOR FROM CTET1 ORDER BY ID)
            UNION ALL (
            (SELECT  ID, COMDES,MON, ANO1, ANO2,VENDEDOR FROM CTET2 ORDER BY ID)
             UNION ALL
                (
                SELECT CTET1.ID,'VENTAS NORMALES' AS COMDES,CTET1.MON,(CTET1.ANO1 - COALESCE(CTET2.ANO1,0)) AS ANO1,
                (CTET1.ANO2 - COALESCE(CTET2.ANO2,0)) AS ANO2,'1' AS VENDEDOR FROM CTET1 INNER JOIN
                (SELECT ID,SUM(ANO1) ANO1,SUM(ANO2) ANO2
                 FROM CTET2 GROUP BY ID) AS CTET2 ON CTET1.ID= CTET2.ID
                 ORDER BY CTET1.ID
                )
            ) ORDER BY  ID)AS T
            $showBy
            GROUP BY ID, COMDES,MON, ANO1, ANO2,VENDEDOR ORDER BY  ID,VENDEDOR,COMDES";
        }
            $sql="";
            $sql = "WITH CTET1 AS (

                SELECT T3.CODIGO AS ID,T3.DESCRI COMDES,MON, SUM(ANO1) ANO1, SUM(ANO2) ANO2,'0' AS VENDEDOR
                FROM (SELECT  T1.CODCIA, T3.NOMCIA,T4.RELUS7 MON,
                T1.ANO1 ANO1,COALESCE(T2.ANO2,0) ANO2
                FROM (SELECT T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO1
                FROM lbprddat/LO0705 AS T2 LEFT JOIN  lbprddat/".$tablaMES." AS T1
                ON T1.CODCIA = T2.CODCIA AND T1.ANOPRO = ".($anoFiltro)." AND T1.MESPRO BETWEEN 1 AND ".$mesFiltro."
                INNER JOIN lbprddat/LO0686 AS T3 ON T2.CODCIA = T3.CODCIA
                GROUP BY T2.CODCIA) AS T1 INNER JOIN
                (SELECT T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO2
                FROM lbprddat/LO0705 AS T2 LEFT JOIN lbprddat/".$tablaMES." AS T1
                ON T1.CODCIA = T2.CODCIA AND T1.ANOPRO = ".($anoFiltro-1)." AND T1.MESPRO BETWEEN 1 AND ".$mesFiltro."
                INNER JOIN lbprddat/LO0686 AS T3 ON T2.CODCIA = T3.CODCIA
                GROUP BY T2.CODCIA) AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN lbprddat/LO0705 AS T3 ON T3.CODCIA = T1.CODCIA
                INNER JOIN lbprddat/RELAR4 AS T4 ON T4.RELCO2 = T1.CODCIA

                INNER JOIN lbprddat/DETA1699 AS T5 ON T5.DETC90 = T1.CODCIA WHERE
                T5.DETUSU = '".$usuario."' AND T5.DETPR1 = 'LO1512P') AS T1
                INNER JOIN LBPRDDAT/LO0703 AS T2 ON T1.CODCIA=T2.CODCIA
                INNER JOIN LBPRDDAT/LO0702 AS T3 ON T2.CODIGO=T3.CODIGO
                WHERE T3.CODIGO IN (4,9,10,11,12,13,14,15,16)
                GROUP BY T3.CODIGO,T3.DESCRI, MON),

                CTET2 AS (
                SELECT T3.CODIGO AS ID,T1.COMDES,MON,FILTRO, SUM(ANO1) ANO1, SUM(ANO2) ANO2,'2' AS VENDEDOR
                FROM (
                SELECT T1.CODCIA ID,T3.MAENO3 COMDES,
                CASE WHEN T1.CODVEN = 60 OR T1.CODVEN = 61 THEN 'T'
                WHEN T1.CODVEN = 50 OR T1.CODVEN = 23 THEN 'V'
                WHEN T1.CODVEN = 99 OR T1.CODVEN = 98 THEN 'N' ELSE 'M' END AS FILTRO,
                T6.RELUS7 AS MON, COALESCE(T1.ANO1,0) ANO1,COALESCE(T1.ANO2,0) ANO2
                FROM (SELECT ANO1.CODCIA,ANO1.CODVEN,ANO1.VALOR AS ANO1, ANO2.VALOR AS ANO2
                FROM (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/".$tablaMESV." AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=".$anoFiltro." AND A2.MESPRO BETWEEN 1 AND ".$mesFiltro."
                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO1
                INNER JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR,0)) VALOR, SUM(COALESCE(A2.CANTRA,0)) CANTRA
                FROM LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/".$tablaMESV." AS A2
                ON A2.CODCIA = A1.CODCIA AND A2.CODVEN=A1.CODVEN AND A2.ANOPRO=".($anoFiltro-1)." AND A2.MESPRO BETWEEN 1 AND ".$mesFiltro."

                GROUP BY A1.CODCIA,A1.CODVEN ORDER BY A1.CODCIA,A1.CODVEN) AS ANO2
                ON ANO1.CODCIA = ANO2.CODCIA AND ANO1.CODVEN = ANO2.CODVEN) AS T1
                INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
                INNER JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA=T3.MAEC14 AND T1.CODVEN=T3.MAEC15
                INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
                WHERE  T1.CODCIA NOT IN(77,54)) AS T1
                INNER JOIN LBPRDDAT/LO0703 AS T2 ON T1.ID=T2.CODCIA
                INNER JOIN LBPRDDAT/LO0702 AS T3 ON T2.CODIGO=T3.CODIGO
                WHERE T3.CODIGO IN (4,9,10,11,12,13,14,15,16)
                $filtro1
                GROUP BY T3.CODIGO, T1.COMDES,T1.FILTRO,MON)

                $sqlCTE
                ";

            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            $lastIndex="";
            while ($row = odbc_fetch_array($result)) {
                if ($row['ANO2']!=0) {
                    $row['CRECI']=((($row['ANO1']/$row['ANO2'])-1)*100);
                }else {
                    $row['CRECI']=0;
                }
                if ($case==1) {
                    $row['MON']='D';
                }
                $row['COMDES']=trim($row['COMDES']);
                switch ($row['COMDES']) {
                    case 'Solo Fabrica':
                       $row['COMDES']='Lovable de Honduras';
                       $row['CODSEC']='1';
                       $lastIndex=$row['CODSEC'];
                    break;
                    case 'TIENDAS MODA INTIMA':
                        $row['COMDES']='Honduras (Mod. Íntima)';
                        $row['CODSEC']='3';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Guatemala':
                        $row['COMDES']='Guatemala';
                        $row['CODSEC']='4';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Honduras':
                        $row['COMDES']='Honduras (Lov. Ecommerce)';
                        $row['CODSEC']='2';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais El Salvador':
                        $row['COMDES']='El Salvador';
                        $row['CODSEC']='5';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'Pais Costa Rica':
                        $row['COMDES']='Costa Rica';
                        $row['CODSEC']='6';
                        $lastIndex=$row['CODSEC'];
                     break;
                     case 'REPUBLICA DOMINICANA':
                        $row['COMDES']='Rep. Dominicana';
                        $row['CODSEC']='8';
                        $lastIndex=$row['CODSEC'];
                     break;
                        case 'NICARAGUA':
                            $row['COMDES']='Nicaragua';
                            $row['CODSEC']='7';
                            $lastIndex=$row['CODSEC'];
                        break;
                }
                if ($row['CODSEC']==0) {
                    $row['CODSEC']=$lastIndex;
                }
                if ( intval($row['ANO2'])!=0) {
                    array_push($arrayResult, $row);
                }
                $i++;
            }
            if (count($arrayResult)!=0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                 return ["code" => 200,"sql"=>$sql,"data" => $arrayResult];
            }else{
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
            }
    }
    }
?>