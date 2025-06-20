<?php
class ZLO0035PController
{
  private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request,string $d1ini,string $d1fin,string $d2ini,string $d2fin,string $usuario, string $case,string $cias): void
    {
        switch ($request) {
            case "List":
              echo json_encode($this->list($d1ini,$d1fin,$d2ini,$d2fin,$usuario,$case,$cias));
            break;
            case "ListUnidades":
              echo json_encode($this->listUnidades($d1ini,$d1fin,$d2ini,$d2fin,$usuario,$case,$cias));
            break;
            case "ListTransacciones":
              echo json_encode($this->listTransacciones($d1ini,$d1fin,$d2ini,$d2fin,$usuario,$case,$cias));
              break;
            case 'ListOtros1':
                echo json_encode($this->listOtrosPrimaria());
                break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function list(string $d1ini,string $d1fin,string $d2ini,string $d2fin,string $usuario, string $case,string $cias): array
    {
      $tablaDIA="";
      $tablaDIAV="";
          if ($case==3) {
              $tablaDIA="LO0710";
              $tablaDIAV="LO1617";
          }else if ($case==4){
              $tablaDIA="LO0849";
              $tablaDIAV="LO1518";
          }
          $sql = "
          WITH CTET1 AS (
              SELECT CODSEC, ID, COMDES, MON, R1,R2,VENDEDOR
              FROM (SELECT T2.CODSEC, T1.CODCIA AS ID, T1.NOMCIA AS COMDES, T6.RELUS7 AS MON,
              COALESCE(T4.SUBTOT, 0) AS R1, COALESCE(T5.SUBTOT,0) AS R2,'0' AS VENDEDOR FROM LBPRDDAT/LO0705 AS T1
              INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
              INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T1.CODCIA
              LEFT JOIN (SELECT CODCIA, SUM(total) AS SUBTOT FROM (
              SELECT CODCIA, VENDIA AS total FROM LBPRDDAT/LO2132 WHERE FECFAC BETWEEN $d1ini AND $d1fin
              UNION ALL SELECT CODCIA, SUBTOT AS total FROM LBPRDDAT/$tablaDIA WHERE FECPRO BETWEEN $d1ini AND $d1fin
              UNION ALL SELECT codcia, 0 AS total FROM LBPRDDAT/$tablaDIA WHERE NOT EXISTS (
              SELECT 1 FROM LBPRDDAT/$tablaDIA WHERE FECPRO BETWEEN $d1ini AND $d1fin)) AS Total
              GROUP BY CODCIA) AS T4 ON T4.CODCIA = T1.CODCIA
              LEFT JOIN (SELECT CODCIA, SUM(total) AS SUBTOT FROM (
              SELECT CODCIA, VENDIA AS total FROM LBPRDDAT/LO2132 WHERE FECFAC BETWEEN $d2ini AND $d2fin
              UNION ALL SELECT CODCIA, SUBTOT AS total FROM LBPRDDAT/$tablaDIA WHERE FECPRO BETWEEN $d2ini AND $d2fin
              UNION ALL SELECT codcia, 0 AS total FROM LBPRDDAT/$tablaDIA WHERE NOT EXISTS (
              SELECT 1 FROM LBPRDDAT/$tablaDIA WHERE FECPRO BETWEEN $d2ini AND $d2fin)) AS Total
              GROUP BY CODCIA) AS T5 ON T5.CODCIA = T1.CODCIA
              INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
              WHERE T3.DETUSU = 'MARVIN' AND T3.DETPR1 = 'LO1512P' ORDER BY T2.CODSEC)
              ORDER BY CODSEC, ID
          ),
          CTET2 AS (
              SELECT T2.CODSEC, T1.CODCIA ID, COALESCE(T3.MAENO3, 'VENTAS NORMAL') COMDES,
              T6.RELUS7 AS MON, COALESCE(T1.R1, 0) R1, COALESCE(T1.R2, 0) R2, '2' AS VENDEDOR
              FROM ( SELECT DIA2.CODCIA, DIA2.CODVEN, DIA1.VALOR R1, DIA2.VALOR R2
              FROM (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR, 0)) VALOR, SUM(COALESCE(A2.CANTRA, 0)) CANTRA
              FROM LBPRDDAT/LO1517 AS A1
              LEFT JOIN LBPRDDAT/$tablaDIAV AS A2 ON A2.CODCIA = A1.CODCIA AND A2.CODVEN = A1.CODVEN
              AND A2.FECPRO BETWEEN $d1ini AND $d1fin
              GROUP BY A1.CODCIA, A1.CODVEN ORDER BY A1.CODCIA, A1.CODVEN) AS DIA1
              LEFT JOIN (SELECT A1.CODCIA, A1.CODVEN, SUM(COALESCE(A2.VALOR, 0)) VALOR, SUM(COALESCE(A2.CANTRA, 0)) CANTRA
              FROM LBPRDDAT/LO1517 AS A1
              LEFT JOIN LBPRDDAT/$tablaDIAV AS A2 ON A2.CODCIA = A1.CODCIA AND A2.CODVEN = A1.CODVEN
              AND A2.FECPRO BETWEEN $d2ini AND $d2fin
              GROUP BY A1.CODCIA, A1.CODVEN ORDER BY A1.CODCIA, A1.CODVEN) AS DIA2 ON DIA1.CODCIA = DIA2.CODCIA
              AND DIA1.CODVEN = DIA2.CODVEN) AS T1
              INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
              LEFT JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA = T3.MAEC14 AND T1.CODVEN = T3.MAEC15
              INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
              WHERE T1.CODCIA NOT IN (77, 54) ORDER BY CODSEC, ID
          )
          SELECT CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR, COUNT(*) OVER() AS TOTALROWS
          FROM ((SELECT CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR FROM CTET1)
          UNION ALL (SELECT CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR FROM CTET2)
          UNION ALL (SELECT CTET1.CODSEC, CTET1.ID, 'VENTAS NORMALES' AS COMDES, CTET1.MON,
          (CTET1.R1 - COALESCE(CTET2.R1, 0)) AS R1,(CTET1.R2 - COALESCE(CTET2.R2, 0)) AS R2, '1' AS VENDEDOR
          FROM CTET1 INNER JOIN (SELECT ID, SUM(R1) R1, SUM(R2) R2 FROM CTET2 GROUP BY ID)
          AS CTET2 ON CTET1.ID = CTET2.ID) ORDER BY CODSEC, ID) AS T
          INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
          WHERE T3.DETUSU = '$usuario' AND T3.DETPR1 = 'LO1512P'
          GROUP BY CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR
          ORDER BY CODSEC, ID, VENDEDOR, COMDES";
          $result = odbc_exec($this->db->getConnection(), $sql);
          $arrayResult = [];
          $i = 0;
          while ($row = odbc_fetch_array($result)) {
              $row['COMDES']=trim(utf8_encode($row['COMDES']));
              if ($case==3) {
                $row['MON']="D";
              }else if ($case==4){
                $row['MON']=trim(utf8_encode($row['MON']));
              }

              $row['R1'] = (float) $row['R1'];
              $row['R2'] = (float) $row['R2'];
              $arrayResult[$i] = $row;
              $i++;
          }
          if (count($arrayResult)!=0) {
                if ($cias!="" && $cias!="ALL") {
                    $codigo=11;
                    switch ($cias) {
                        case '3':
                          $codigo=10;
                        break;
                        case '9':
                          $codigo=4;
                        break;
                        case '1':
                          $codigo=11;
                        break;
                        case '2':
                            $codigo=9;
                          break;
                          case '4':
                            $codigo=12;
                          break;
                          case '5':
                            $codigo=13;
                          break;
                          case '7':
                            $codigo=15;
                          break;
                          case '6':
                            $codigo=16;
                          break;
                    }
                    $sqlCias="SELECT CODCIA FROM LBPRDDAT/LO0703 WHERE CODIGO=$codigo";
                    $resultCias = odbc_exec($this->db->getConnection(), $sqlCias);
                    $arrayCias = [];
                    $i = 0;
                    while ($rowCias = odbc_fetch_array($resultCias)) {
                        $arrayCias[$i] = $rowCias['CODCIA'];
                        $i++;
                    }
                    $arrayResult = array_filter($arrayResult, function ($item) use ($arrayCias) {
                        return in_array($item['ID'], $arrayCias);
                    });
                    $arrayResult = array_values($arrayResult);
                }
              header("Access-Control-Allow-Origin: *");
              header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
              return ["code" => 200, "data" => $arrayResult];
          }else{
              header("Access-Control-Allow-Origin: *");
                  header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
              return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
          }
    }
    private function listUnidades(string $d1ini,string $d1fin,string $d2ini,string $d2fin,string $usuario, string $case,string $cias): array
    {
          $sql = "
          WITH CTET1 AS (
              SELECT CODSEC, ID, COMDES, MON, R1,R2,VENDEDOR
              FROM (SELECT T2.CODSEC, T1.CODCIA AS ID, T1.NOMCIA AS COMDES, T6.RELUS7 AS MON,
              COALESCE(T4.SUBTOT, 0) AS R1, COALESCE(T5.SUBTOT,0) AS R2,'0' AS VENDEDOR FROM LBPRDDAT/LO0705 AS T1
              INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
              INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T1.CODCIA
              LEFT JOIN (SELECT CODCIA, SUM(total) AS SUBTOT FROM (
              SELECT CODCIA, CANUNI AS total FROM LBPRDDAT/LO0912 WHERE FECPRO BETWEEN $d1ini AND $d1fin
              UNION ALL SELECT codcia, 0 AS total FROM LBPRDDAT/LO0912 WHERE NOT EXISTS (
              SELECT 1 FROM LBPRDDAT/LO0912 WHERE FECPRO BETWEEN $d1ini AND $d1fin)) AS Total
              GROUP BY CODCIA) AS T4 ON T4.CODCIA = T1.CODCIA
              LEFT JOIN (SELECT CODCIA, SUM(total) AS SUBTOT FROM (
              SELECT CODCIA, CANUNI AS total FROM LBPRDDAT/LO0912 WHERE FECPRO BETWEEN $d2ini AND $d2fin
              UNION ALL SELECT codcia, 0 AS total FROM LBPRDDAT/LO0912 WHERE NOT EXISTS (
              SELECT 1 FROM LBPRDDAT/LO0912 WHERE FECPRO BETWEEN $d2ini AND $d2fin)) AS Total
              GROUP BY CODCIA) AS T5 ON T5.CODCIA = T1.CODCIA
              INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
              WHERE T3.DETUSU = 'MARVIN' AND T3.DETPR1 = 'LO1512P' ORDER BY T2.CODSEC)
              ORDER BY CODSEC, ID
          ),
          CTET2 AS (
              SELECT T2.CODSEC, T1.CODCIA ID, COALESCE(T3.MAENO3, 'VENTAS NORMAL') COMDES,
              T6.RELUS7 AS MON, COALESCE(T1.R1, 0) R1, COALESCE(T1.R2, 0) R2, '2' AS VENDEDOR
              FROM ( SELECT DIA2.CODCIA, DIA2.CODVEN, DIA1.VALOR R1, DIA2.VALOR R2
              FROM (SELECT CODCIA,CODVEN, SUM(VALOR) VALOR FROM(SELECT A1.CODCIA, A1.CODVEN,
              ((FLOOR(COALESCE(A2.CANTID, 0)) * 12) +((COALESCE(A2.CANTID, 0) - FLOOR(COALESCE(A2.CANTID, 0))) * 100)) AS VALOR
              FROM  LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO1617 AS A2
              ON A2.CODCIA = A1.CODCIA AND A2.CODVEN = A1.CODVEN AND A2.FECPRO BETWEEN $d1ini AND $d1fin)
              GROUP BY CODCIA,CODVEN) AS DIA1
              LEFT JOIN (SELECT CODCIA,CODVEN, SUM(VALOR) VALOR FROM(SELECT A1.CODCIA, A1.CODVEN,
              ((FLOOR(COALESCE(A2.CANTID, 0)) * 12) +((COALESCE(A2.CANTID, 0) - FLOOR(COALESCE(A2.CANTID, 0))) * 100)) AS VALOR
              FROM  LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO1617 AS A2
              ON A2.CODCIA = A1.CODCIA AND A2.CODVEN = A1.CODVEN AND A2.FECPRO BETWEEN $d2ini AND $d2fin)
              GROUP BY CODCIA,CODVEN) AS DIA2 ON DIA1.CODCIA = DIA2.CODCIA
              AND DIA1.CODVEN = DIA2.CODVEN) AS T1
              INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
              LEFT JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA = T3.MAEC14 AND T1.CODVEN = T3.MAEC15
              INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
              WHERE T1.CODCIA NOT IN (77, 54) ORDER BY CODSEC, ID
          )
          SELECT CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR, COUNT(*) OVER() AS TOTALROWS
          FROM ((SELECT CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR FROM CTET1)
          UNION ALL (SELECT CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR FROM CTET2)
          UNION ALL (SELECT CTET1.CODSEC, CTET1.ID, 'VENTAS NORMALES' AS COMDES, CTET1.MON,
          (CTET1.R1 - COALESCE(CTET2.R1, 0)) AS R1,(CTET1.R2 - COALESCE(CTET2.R2, 0)) AS R2, '1' AS VENDEDOR
          FROM CTET1 INNER JOIN (SELECT ID, SUM(R1) R1, SUM(R2) R2 FROM CTET2 GROUP BY ID)
          AS CTET2 ON CTET1.ID = CTET2.ID) ORDER BY CODSEC, ID) AS T
          INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
          WHERE T3.DETUSU = '$usuario' AND T3.DETPR1 = 'LO1512P'
          GROUP BY CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR
          ORDER BY CODSEC, ID, VENDEDOR, COMDES";
          $result = odbc_exec($this->db->getConnection(), $sql);
          $arrayResult = [];
          $i = 0;
          while ($row = odbc_fetch_array($result)) {
              $row['COMDES']=trim(utf8_encode($row['COMDES']));
              if ($case==3) {
                $row['MON']="D";
              }else if ($case==4){
                $row['MON']=trim(utf8_encode($row['MON']));
              }

              $row['R1'] = (float) $row['R1'];
              $row['R2'] = (float) $row['R2'];
              $arrayResult[$i] = $row;
              $i++;
          }
          if (count($arrayResult)!=0) {
            if ($cias!="" && $cias!="ALL") {
                $codigo=11;
                switch ($cias) {
                    case '3':
                      $codigo=10;
                    break;
                    case '9':
                      $codigo=4;
                    break;
                    case '1':
                      $codigo=11;
                    break;
                    case '2':
                        $codigo=9;
                      break;
                      case '4':
                        $codigo=12;
                      break;
                      case '5':
                        $codigo=13;
                      break;
                      case '7':
                        $codigo=15;
                      break;
                      case '6':
                        $codigo=16;
                      break;
                }
                $sqlCias="SELECT CODCIA FROM LBPRDDAT/LO0703 WHERE CODIGO=$codigo";
                $resultCias = odbc_exec($this->db->getConnection(), $sqlCias);
                $arrayCias = [];
                $i = 0;
                while ($rowCias = odbc_fetch_array($resultCias)) {
                    $arrayCias[$i] = $rowCias['CODCIA'];
                    $i++;
                }
                $arrayResult = array_filter($arrayResult, function ($item) use ($arrayCias) {
                    return in_array($item['ID'], $arrayCias);
                });
                $arrayResult = array_values($arrayResult);
            }
              header("Access-Control-Allow-Origin: *");
                  header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
              return ["code" => 200, "data" => $arrayResult];
          }else{
              header("Access-Control-Allow-Origin: *");
                  header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
              return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
          }
    }
    private function listTransacciones(string $d1ini,string $d1fin,string $d2ini,string $d2fin,string $usuario, string $case,string $cias): array
    {

          $sql = "
          WITH CTET1 AS (
              SELECT CODSEC, ID, COMDES, MON, R1,R2,VENDEDOR
              FROM (SELECT T2.CODSEC, T1.CODCIA AS ID, T1.NOMCIA AS COMDES, T6.RELUS7 AS MON,
              COALESCE(T4.SUBTOT, 0) AS R1, COALESCE(T5.SUBTOT,0) AS R2,'0' AS VENDEDOR FROM LBPRDDAT/LO0705 AS T1
              INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
              INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T1.CODCIA
              LEFT JOIN (SELECT CODCIA, SUM(total) AS SUBTOT FROM (
              SELECT CODCIA, NUMTRA AS total FROM LBPRDDAT/LO0849 WHERE FECPRO BETWEEN $d1ini AND $d1fin
              UNION ALL SELECT codcia, 0 AS total FROM LBPRDDAT/LO0849 WHERE NOT EXISTS (
              SELECT 1 FROM LBPRDDAT/LO0849 WHERE FECPRO BETWEEN $d1ini AND $d1fin)) AS Total
              GROUP BY CODCIA) AS T4 ON T4.CODCIA = T1.CODCIA
              LEFT JOIN (SELECT CODCIA, SUM(total) AS SUBTOT FROM (
              SELECT CODCIA, NUMTRA AS total FROM LBPRDDAT/LO0849 WHERE FECPRO BETWEEN $d2ini AND $d2fin
              UNION ALL SELECT codcia, 0 AS total FROM LBPRDDAT/LO0849 WHERE NOT EXISTS (
              SELECT 1 FROM LBPRDDAT/LO0849 WHERE FECPRO BETWEEN $d2ini AND $d2fin)) AS Total
              GROUP BY CODCIA) AS T5 ON T5.CODCIA = T1.CODCIA
              INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
              WHERE T3.DETUSU = 'MARVIN' AND T3.DETPR1 = 'LO1512P' ORDER BY T2.CODSEC)
              ORDER BY CODSEC, ID
          ),
          CTET2 AS (
              SELECT T2.CODSEC, T1.CODCIA ID, COALESCE(T3.MAENO3, 'VENTAS NORMAL') COMDES,
              T6.RELUS7 AS MON, COALESCE(T1.R1, 0) R1, COALESCE(T1.R2, 0) R2, '2' AS VENDEDOR
              FROM ( SELECT DIA2.CODCIA, DIA2.CODVEN, DIA1.VALOR R1, DIA2.VALOR R2
              FROM (SELECT A1.CODCIA, A1.CODVEN,SUM(COALESCE(A2.CANTRA, 0)) AS VALOR
              FROM  LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO1617 AS A2
              ON A2.CODCIA = A1.CODCIA AND A2.CODVEN = A1.CODVEN AND A2.FECPRO BETWEEN $d1ini AND $d1fin
              GROUP BY A1.CODCIA, A1.CODVEN) AS DIA1
              LEFT JOIN (SELECT A1.CODCIA, A1.CODVEN,SUM(COALESCE(A2.CANTRA, 0)) AS VALOR
              FROM  LBPRDDAT/LO1517 AS A1 LEFT JOIN LBPRDDAT/LO1617 AS A2
              ON A2.CODCIA = A1.CODCIA AND A2.CODVEN = A1.CODVEN AND A2.FECPRO BETWEEN $d2ini AND $d2fin
              GROUP BY A1.CODCIA, A1.CODVEN) AS DIA2 ON DIA1.CODCIA = DIA2.CODCIA
              AND DIA1.CODVEN = DIA2.CODVEN) AS T1
              INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
              LEFT JOIN LBPRDDAT/MAEA01 AS T3 ON T1.CODCIA = T3.MAEC14 AND T1.CODVEN = T3.MAEC15
              INNER JOIN LBPRDDAT/RELAR4 AS T6 ON T6.RELCO2 = T1.CODCIA
              WHERE T1.CODCIA NOT IN (77, 54) ORDER BY CODSEC, ID
          )
          SELECT CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR, COUNT(*) OVER() AS TOTALROWS
          FROM ((SELECT CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR FROM CTET1)
          UNION ALL (SELECT CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR FROM CTET2)
          UNION ALL (SELECT CTET1.CODSEC, CTET1.ID, 'VENTAS NORMALES' AS COMDES, CTET1.MON,
          (CTET1.R1 - COALESCE(CTET2.R1, 0)) AS R1,(CTET1.R2 - COALESCE(CTET2.R2, 0)) AS R2, '1' AS VENDEDOR
          FROM CTET1 INNER JOIN (SELECT ID, SUM(R1) R1, SUM(R2) R2 FROM CTET2 GROUP BY ID)
          AS CTET2 ON CTET1.ID = CTET2.ID) ORDER BY CODSEC, ID) AS T
          INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90 = T.ID
          WHERE T3.DETUSU = '$usuario' AND T3.DETPR1 = 'LO1512P'
          GROUP BY CODSEC, ID, COMDES, MON, R1,R2, VENDEDOR
          ORDER BY CODSEC, ID, VENDEDOR, COMDES";
          $result = odbc_exec($this->db->getConnection(), $sql);
          $arrayResult = [];
          $i = 0;
          while ($row = odbc_fetch_array($result)) {
              $row['COMDES']=trim(utf8_encode($row['COMDES']));
              if ($case==3) {
                $row['MON']="D";
              }else if ($case==4){
                $row['MON']=trim(utf8_encode($row['MON']));
              }

              $row['R1'] = (float) $row['R1'];
              $row['R2'] = (float) $row['R2'];
              $arrayResult[$i] = $row;
              $i++;
          }
          if (count($arrayResult)!=0) {
            if ($cias!="" && $cias!="ALL") {
                $codigo=11;
                switch ($cias) {
                    case '3':
                      $codigo=10;
                    break;
                    case '9':
                      $codigo=4;
                    break;
                    case '1':
                      $codigo=11;
                    break;
                    case '2':
                        $codigo=9;
                      break;
                      case '4':
                        $codigo=12;
                      break;
                      case '5':
                        $codigo=13;
                      break;
                      case '7':
                        $codigo=15;
                      break;
                      case '6':
                        $codigo=16;
                      break;
                }
                $sqlCias="SELECT CODCIA FROM LBPRDDAT/LO0703 WHERE CODIGO=$codigo";
                $resultCias = odbc_exec($this->db->getConnection(), $sqlCias);
                $arrayCias = [];
                $i = 0;
                while ($rowCias = odbc_fetch_array($resultCias)) {
                    $arrayCias[$i] = $rowCias['CODCIA'];
                    $i++;
                }
                $arrayResult = array_filter($arrayResult, function ($item) use ($arrayCias) {
                    return in_array($item['ID'], $arrayCias);
                });
                $arrayResult = array_values($arrayResult);
            }
              header("Access-Control-Allow-Origin: *");
                  header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
              return ["code" => 200, "data" => $arrayResult];
          }else{
              header("Access-Control-Allow-Origin: *");
                  header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
              return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
          }
    }
    private function listOtrosPrimaria():array
    {
        $sql="SELECT FACCO4 AS CIA,SUM(SUBTOT) AS SUBTOT
                FROM(SELECT FACCO4,FACV01 AS BRU,FACVA9 AS DES,
                CAST(FACV02 * PORIMP AS DECIMAL(10, 2)) AS IMP,
                CAST(FACV02 + (FACV02 * PORIMP) AS DECIMAL(10, 2)) AS SUBTOT
                FROM (SELECT T1.FACCO4,CAST(T1.FACIM1 / T1.FACSU3 AS DECIMAL(10, 2)) AS PORIMP,
                T2.FACV01 * T1.FACFA3 AS FACV01,T2.FACVA9 * T1.FACFA3 AS FACVA9,
                T2.FACV02 * T1.FACFA3 AS FACV02 FROM LBPRDDAT/FACAR294 AS T1
                INNER JOIN LBPRDDAT/FACAR393 AS T2 ON T1.FACCO4 = T2.FACCO6 AND T1.FACNU3 = T2.FACNU5
                INNER JOIN (SELECT CAST(SUBSTR(FECHA, 5, 4) ||
                SUBSTR(FECHA, 3, 2) || SUBSTR(FECHA, 1, 2) AS NUMERIC(8,0)) AS FECHA,
                FACCO4,FACNU3 FROM(SELECT FECHA,FACCO4,FACNU3 FROM (SELECT CASE WHEN LENGTH(RTRIM(CHAR(FACFE1))) = 7
                THEN'0' || RTRIM(CHAR(FACFE1)) ELSE RTRIM(CHAR(FACFE1))END AS

                FECHA,FACCO4,FACNU3 FROM LBPRDDAT/FACAR294 WHERE FACANO = 2024 AND FACME1 = 6 AND
                FACSU3 > 0) AS T) AS T) AS FEC ON FEC.FACCO4 = T1.FACCO4 AND FEC.FACNU3 = T1.FACNU3
                WHERE FEC.FECHA BETWEEN 20240601 AND 20240630
                AND T1.FACSU3 > 0 AND T2.FACMA1 >= 996) AS T) AS T
                GROUP BY FACCO4 ORDER BY FACCO4";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CIA']=trim(utf8_encode($row['CIA']));
            $row['SUBTOT']=trim(utf8_encode($row['SUBTOT']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
}
?>