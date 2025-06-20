<?php

class ZLO0002PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $orden, string $otros,string $filtro,string $ano, string $mes): void
    {
        switch ($request) {
          case "ListPOV":
            echo json_encode($this->listPOV($orden,$filtro,$otros,$ano,$mes));
            break;
            case "ListPais":
              echo json_encode($this->listPais($orden,$otros,$ano,$mes));
              break;
              case "ListFabrica":
                echo json_encode($this->ListFabrica($orden,$otros,$ano,$mes));
                break;
            //REESTRUCTURACION
            case "ListPOV2":
                echo json_encode($this->listPOV2($orden,$filtro,$otros,$ano,$mes));
                break;
                case "ListPais2":
                  echo json_encode($this->listPais2($orden,$otros,$ano,$mes));
                  break;
                  case "ListFabrica2":
                    echo json_encode($this->ListFabrica2($orden,$otros,$ano,$mes));
                    break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function listPOV(string $orden, string $filtro, string $otros, string $ano, string $mes): array
    {
      $productosM="WHERE MAEMAR<996";
      $productosL="AND MARCA<996";
      $sqlOrden="";

      if ($otros==1) {
          $productosL="";
          $productosM="";
      }
      if ($orden==1) {
          $sqlOrden="T5.CODSEC";
        }else if($orden==2){
          $sqlOrden="M.MAESA2 DESC";
        }else{
          $sqlOrden="M.MAESA2 ASC";
        }
           $mm = date('m');
           $aa = date('Y');
           $mesval=$mes-1;
           $anoval=$ano;
            if ($mesval==0) {
              $mesval=12;
              $anoval=$ano-1;
            }
            $ano2=$ano-1;
            if ($aa==$ano && $mm==$mes) {
                              $sql = "SELECT T5.CODSEC,M.CODCIA,T2.NOMCIA,M.MAESA2,M.SACDOC1,M.SACDOC2 FROM(
                              SELECT M1.CODCIA,(COALESCE(M1.Enteros,0)+COALESCE(M1.Decimales,0)) MAESA2,
                              (COALESCE(M2.Enteros,0)+COALESCE(M2.Decimales,0)) SACDOC1,
                              (COALESCE(M3.Enteros,0)+COALESCE(M3.Decimales,0)) SACDOC2
                              FROM(SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
                              SELECT MAEC12 AS CODCIA,FLOOR(MAESA2)*12 AS Ent,
                              (MAESA2 - FLOOR(MAESA2))*100 AS Dec
                              FROM LBPRDDAT/MAEAR280 $productosM
                              AND MAEC12 NOT IN(1,6))AS T GROUP BY CODCIA) AS M1
                              LEFT JOIN (SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
                              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
                              (SACDOC - FLOOR(SACDOC))*100 AS Dec
                              FROM LBPRDDAT/LO0449
                              WHERE ANOPRO=$anoval AND MESPRO=$mesval $productosL
                              AND CODCIA NOT IN(1,6)
                              ) AS T GROUP BY CODCIA)
                              AS M2 ON M1.CODCIA = M2.CODCIA
                              LEFT JOIN (SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
                              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
                              (SACDOC - FLOOR(SACDOC))*100 AS Dec
                              FROM LBPRDDAT/LO0449
                              WHERE ANOPRO=$ano2 AND MESPRO=$mes $productosL
                              AND CODCIA NOT IN(1,6)
                              ) AS T GROUP BY CODCIA) AS M3 ON M1.CODCIA = M3.CODCIA) AS M
                              INNER JOIN LBPRDDAT/LO0705 AS T2
                              ON M.CODCIA = T2.CODCIA
                              INNER JOIN LBPRDDAT/LO0703 AS T3
                              ON T2.CODCIA = T3.CODCIA
                              INNER JOIN LBPRDDAT/LO0702 AS T4
                              ON T3.CODIGO = T4.CODIGO
                              INNER JOIN LBPRDDAT/LO0686 AS T5 ON T5.CODCIA = M.CODCIA
                              WHERE T4.CODIGO=$filtro
                              ORDER BY ".$sqlOrden."";
            }else {
                 $sql = "SELECT T5.CODSEC,M.CODCIA,T2.NOMCIA,M.MAESA2,M.SACDOC1,M.SACDOC2 FROM(
                  SELECT M1.CODCIA, (COALESCE(M1.Enteros,0)+COALESCE(M1.Decimales,0)) MAESA2,
                  (COALESCE(M2.Enteros,0)+COALESCE(M2.Decimales,0)) SACDOC1,
                  (COALESCE(M3.Enteros,0)+COALESCE(M3.Decimales,0)) SACDOC2
                  FROM(SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
                  SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
                  (SACDOC - FLOOR(SACDOC))*100 AS Dec
                  FROM LBPRDDAT/LO0449
                  WHERE ANOPRO=$ano AND MESPRO=$mes $productosL
                  AND CODCIA NOT IN(1,6)
                  ) AS T GROUP BY CODCIA) AS M1
                  LEFT JOIN (SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
                  SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
                  (SACDOC - FLOOR(SACDOC))*100 AS Dec
                  FROM LBPRDDAT/LO0449
                  WHERE ANOPRO=$anoval AND MESPRO=$mesval $productosL
                  AND CODCIA NOT IN(1,6)
                  ) AS T GROUP BY CODCIA)
                  AS M2 ON M1.CODCIA = M2.CODCIA
                  LEFT JOIN (SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
                  SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
                  (SACDOC - FLOOR(SACDOC))*100 AS Dec
                  FROM LBPRDDAT/LO0449
                  WHERE ANOPRO=$ano2 AND MESPRO=$mes $productosL
                  AND CODCIA NOT IN(1,6)
                  ) AS T GROUP BY CODCIA) AS M3 ON M1.CODCIA = M3.CODCIA) AS M
                  INNER JOIN LBPRDDAT/LO0705 AS T2
                  ON M.CODCIA = T2.CODCIA
                  INNER JOIN LBPRDDAT/LO0703 AS T3
                  ON T2.CODCIA = T3.CODCIA
                  INNER JOIN LBPRDDAT/LO0702 AS T4
                  ON T3.CODIGO = T4.CODIGO
                  INNER JOIN LBPRDDAT/LO0686 AS T5 ON T5.CODCIA = M.CODCIA
                  WHERE T4.CODIGO=$filtro
                  ORDER BY ".$sqlOrden."";
            }
           $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['MAESA2'] = $this->subcon2(floatval(trim($row['MAESA2'])));
                $row['SACDOC1'] = $this->subcon2(floatval(trim($row['SACDOC1'])));
                $row['SACDOC2'] = $this->subcon2(floatval(trim($row['SACDOC2'])));

                $row['CODCIA']=$row['CODCIA'];
                $row['NOMCIA']=trim($row['NOMCIA']);
                $arrayResult[$i] = $row;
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
    private function listPais(string $orden,string $otros, string $ano, string $mes): array
    {
      $productosM="WHERE MAEMAR<996";
      $productosL="AND MARCA<996";
      $sqlOrden="";

      if ($otros==1) {
          $productosL="";
          $productosM="";
      }
      if ($orden==1) {
          $sqlOrden="T5.CODSEC";
        }else if($orden==2){
          $sqlOrden="M.MAESA2 DESC";
        }else{
          $sqlOrden="M.MAESA2 ASC";
        }
           $mm = date('m');
           $aa = date('Y');
           $mesval=$mes-1;
           $anoval=$ano;
            if ($mesval==0) {
              $mesval=12;
              $anoval=$ano-1;
            }
            $ano2=$ano-1;
            if ($aa==$ano && $mm==$mes) {
              $sql = " SELECT T4.CODIGO,SUM(M.MAESA2) MAESA2,
              SUM(M.SACDOC1) SACDOC1,SUM(M.SACDOC2) SACDOC2 FROM(
              SELECT M1.CODCIA,(COALESCE(M1.Enteros,0)+COALESCE(M1.Decimales,0)) MAESA2,
              (COALESCE(M2.Enteros,0)+COALESCE(M2.Decimales,0)) SACDOC1,
              (COALESCE(M3.Enteros,0)+COALESCE(M3.Decimales,0)) SACDOC2
              FROM(SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT MAEC12 AS CODCIA,FLOOR(MAESA2)*12 AS Ent,
              (MAESA2 - FLOOR(MAESA2))*100 AS Dec
              FROM LBPRDDAT/MAEAR280 $productosM
              AND MAEC12 NOT IN(1,6))AS T GROUP BY CODCIA) AS M1
              LEFT JOIN (SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
              (SACDOC - FLOOR(SACDOC))*100 AS Dec
              FROM LBPRDDAT/LO0449
              WHERE ANOPRO=$anoval AND MESPRO=$mesval $productosL
              AND CODCIA NOT IN(1,6)
              ) AS T GROUP BY CODCIA)
              AS M2 ON M1.CODCIA = M2.CODCIA
              LEFT JOIN (SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
              (SACDOC - FLOOR(SACDOC))*100 AS Dec
              FROM LBPRDDAT/LO0449
              WHERE ANOPRO=$ano2 AND MESPRO=$mes $productosL
              AND CODCIA NOT IN(1,6)
              ) AS T GROUP BY CODCIA) AS M3 ON M1.CODCIA = M3.CODCIA) AS M
              INNER JOIN LBPRDDAT/LO0705 AS T2
              ON M.CODCIA = T2.CODCIA
              INNER JOIN LBPRDDAT/LO0703 AS T3
              ON T2.CODCIA = T3.CODCIA
              INNER JOIN LBPRDDAT/LO0702 AS T4
              ON T3.CODIGO = T4.CODIGO
              WHERE T4.CODIGO in (11,9,10,12,13,16,15)
              GROUP BY T4.CODIGO";
            }else {
              $sql = " SELECT T4.CODIGO,SUM(M.MAESA2) MAESA2,
              SUM(M.SACDOC1) SACDOC1,SUM(M.SACDOC2) SACDOC2 FROM(
              SELECT M1.CODCIA,(COALESCE(M1.Enteros,0)+COALESCE(M1.Decimales,0)) MAESA2,
              (COALESCE(M2.Enteros,0)+COALESCE(M2.Decimales,0)) SACDOC1,
              (COALESCE(M3.Enteros,0)+COALESCE(M3.Decimales,0)) SACDOC2
              FROM(SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
              (SACDOC - FLOOR(SACDOC))*100 AS Dec
              FROM LBPRDDAT/LO0449
              WHERE ANOPRO=$ano AND MESPRO=$mes $productosL
              AND CODCIA NOT IN(1,6)
              ) AS T GROUP BY CODCIA) AS M1
              LEFT JOIN (SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
              (SACDOC - FLOOR(SACDOC))*100 AS Dec
              FROM LBPRDDAT/LO0449
              WHERE ANOPRO=$anoval AND MESPRO=$mesval $productosL
              AND CODCIA NOT IN(1,6)
              ) AS T GROUP BY CODCIA)
              AS M2 ON M1.CODCIA = M2.CODCIA
              LEFT JOIN (SELECT CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
              (SACDOC - FLOOR(SACDOC))*100 AS Dec
              FROM LBPRDDAT/LO0449
              WHERE ANOPRO=$ano2 AND MESPRO=$mes $productosL
              AND CODCIA NOT IN(1,6)
              ) AS T GROUP BY CODCIA) AS M3 ON M1.CODCIA = M3.CODCIA) AS M
              INNER JOIN LBPRDDAT/LO0705 AS T2
              ON M.CODCIA = T2.CODCIA
              INNER JOIN LBPRDDAT/LO0703 AS T3
              ON T2.CODCIA = T3.CODCIA
              INNER JOIN LBPRDDAT/LO0702 AS T4
              ON T3.CODIGO = T4.CODIGO
              WHERE T4.CODIGO in (11,9,10,12,13,16,15)
              GROUP BY T4.CODIGO";
            }
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['MAESA2'] = (float) $row['MAESA2'];
                $row['SACDOC1'] = (float) $row['SACDOC1'];
                $row['SACDOC2'] = (float) $row['SACDOC2'];

                $row['CODIGO']=$row['CODIGO'];
                switch ($row['CODIGO']) {
                  case '11':
                    $row['NOMCIA']='Honduras (Lov. Ecommerce)';
                    $row['CODSEC']=1;
                    break;
                    case '9':
                      $row['NOMCIA']='Honduras (Mod. Íntima)';
                      $row['CODSEC']=2;
                      break;
                      case '10':
                        $row['NOMCIA']='Guatemala';
                        $row['CODSEC']=3;
                        break;
                        case '12':
                          $row['NOMCIA']='El Salvador';
                          $row['CODSEC']=4;
                          break;
                          case '13':
                            $row['NOMCIA']='Costa Rica';
                            $row['CODSEC']=5;
                            break;
                            case '16':
                              $row['NOMCIA']='Nicaragua';
                              $row['CODSEC']=6;
                              break;
                              case '15':
                                $row['NOMCIA']='Republica Dominicana';
                                $row['CODSEC']=7;
                                break;
                  default:
                    # code...
                    break;
                }
                $row['MAESA2'] = $this->subcon2(floatval(trim($row['MAESA2'])));
                $row['SACDOC1'] = $this->subcon2(floatval(trim($row['SACDOC1'])));
                $row['SACDOC2'] = $this->subcon2(floatval(trim($row['SACDOC2'])));
                $arrayResult[$i] = $row;
                $i++;
            }
            if (count($arrayResult)!=0) {
              switch ($orden) {
                case 2:
                  usort($arrayResult, function($a, $b) {
                      return $b['MAESA2'] <=> $a['MAESA2'];
                  });
                  break;
                  case 3:
                    usort($arrayResult, function($a, $b) {
                        return $a['MAESA2'] <=> $b['MAESA2'];
                    });
                    break;
                default:
                 usort($arrayResult, function($a, $b) {
                      return $a['CODSEC'] <=> $b['CODSEC'];
                  });
                  break;
              }

              header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                 return ["code" => 200,"data" => $arrayResult];
            }else{
              header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
            }
    }
    private function ListFabrica(string $orden,string $otros, string $ano, string $mes): array
    {
      $productosM="WHERE MAEMAR<996";
      $productosL="AND MARCA<996";
      $sqlOrden="";

      if ($otros==1) {
          $productosL="";
          $productosM="";
      }
      if ($orden==1) {
          $sqlOrden="T5.CODSEC";
        }else if($orden==2){
          $sqlOrden="M.MAESA2 DESC";
        }else{
          $sqlOrden="M.MAESA2 ASC";
        }
           $mm = date('m');
           $aa = date('Y');
           $mesval=$mes-1;
           $anoval=$ano;
            if ($mesval==0) {
              $mesval=12;
              $anoval=$ano-1;
            }
            $ano2=$ano-1;
            if ($aa==$ano && $mm==$mes) {
              $sql = "SELECT 1 CODIGO,(M1.Enteros+M1.Decimales) MAESA2,
              (M2.Enteros+M2.Decimales) SACDOC1,(M3.Enteros+M3.Decimales) SACDOC2
              FROM(SELECT 1 CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT FLOOR(MAESA2)*12 AS Ent,
              (MAESA2 - FLOOR(MAESA2))*100 AS Dec
              FROM LBPRDDAT/MAEAR280
              $productosM  AND
              ((MAEC12=1) OR (MAEC12=6 AND MAECOD LIKE 'Z%'))) AS T) AS M1
              INNER JOIN (SELECT 1 CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
              (SACDOC - FLOOR(SACDOC))*100 AS Dec
              FROM LBPRDDAT/LO0449
              WHERE ANOPRO=$anoval AND MESPRO=$mesval $productosL AND
              ((CODCIA=1) OR (CODCIA=6 AND ESTILO LIKE 'Z%'))) AS T)
              AS M2 ON M1.CODCIA = M2.CODCIA
              INNER JOIN (SELECT 1 CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
              (SACDOC - FLOOR(SACDOC))*100 AS Dec
              FROM LBPRDDAT/LO0449
              WHERE ANOPRO=$ano2 AND MESPRO=$mes $productosL AND
              ((CODCIA=1) OR (CODCIA=6 AND ESTILO LIKE 'Z%'))) AS T)
              AS M3 ON M1.CODCIA = M3.CODCIA";
            }else {
              $sql = "SELECT 1 CODIGO,(M1.Enteros+M1.Decimales) MAESA2,
              (M2.Enteros+M2.Decimales) SACDOC1,(M3.Enteros+M3.Decimales) SACDOC2
              FROM(SELECT 1 CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
              (SACDOC - FLOOR(SACDOC))*100 AS Dec
              FROM LBPRDDAT/LO0449
              WHERE ANOPRO=$ano AND MESPRO=$mes $productosL AND
              ((CODCIA=1) OR (CODCIA=6 AND ESTILO LIKE 'Z%'))) AS T) AS M1
              INNER JOIN (SELECT 1 CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
              (SACDOC - FLOOR(SACDOC))*100 AS Dec
              FROM LBPRDDAT/LO0449
              WHERE ANOPRO=$anoval AND MESPRO=$mesval $productosL AND
              ((CODCIA=1) OR (CODCIA=6 AND ESTILO LIKE 'Z%'))) AS T)
              AS M2 ON M1.CODCIA = M2.CODCIA
              INNER JOIN (SELECT 1 CODCIA,SUM(Ent)Enteros,SUM(Dec)Decimales FROM(
              SELECT CODCIA,FLOOR(SACDOC)*12 AS Ent,
              (SACDOC - FLOOR(SACDOC))*100 AS Dec
              FROM LBPRDDAT/LO0449
              WHERE ANOPRO=$ano2 AND MESPRO=$mes $productosL AND
              ((CODCIA=1) OR (CODCIA=6 AND ESTILO LIKE 'Z%'))) AS T)
              AS M3 ON M1.CODCIA = M3.CODCIA";
            }
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['MAESA2'] = $this->subcon2(floatval(trim($row['MAESA2'])));
                $row['SACDOC1'] = $this->subcon2(floatval(trim($row['SACDOC1'])));
                $row['SACDOC2'] = $this->subcon2(floatval(trim($row['SACDOC2'])));

                $row['CODIGO']=$row['CODIGO'];
                $row['NOMCIA']='Lovable de Honduras';
                $row['CODSEC']=1;
                $arrayResult[$i] = $row;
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
    //
    private function listPOV2(string $orden, string $filtro, string $otros, string $ano, string $mes): array
    {
      /*$productosM="WHERE MAEMAR<995";
      $productosL="AND MARCA<995";
      $sqlOrden="";

      if ($otros==1) {
          $productosL="";
          $productosM="";
      }
      if ($orden==1) {
          $sqlOrden="T5.CODSEC";
        }else if($orden==2){
          $sqlOrden="M.MAESA2 DESC";
        }else{
          $sqlOrden="M.MAESA2 ASC";
        }
           $mm = date('m');
           $aa = date('Y');
           $mesval=$mes-1;
           $anoval=$ano;
            if ($mesval==0) {
              $mesval=12;
              $anoval=$ano-1;
            }
            if ($aa==$ano && $mm==$mes) {
              $sql = "SELECT T5.CODSEC,M.CODCIA,T2.NOMCIA,M.MAESA2,L.SACDOC FROM (
                SELECT MAEC12 CODCIA,SUM(MAESA2) MAESA2
                FROM LBPRDDAT/MAEAR280
                $productosM
                GROUP BY MAEC12) AS M
                INNER JOIN (
                SELECT T1.CODCIA,SUM(T1.SACDOC) SACDOC
                FROM LBPRDDAT/LO044908 AS T1
                WHERE T1.ANOPRO=$anoval AND T1.MESPRO=$mesval $productosL
                GROUP BY T1.CODCIA) AS L
                ON M.CODCIA = L.CODCIA
                INNER JOIN LBPRDDAT/LO0705 AS T2
                ON M.CODCIA = T2.CODCIA
                INNER JOIN LBPRDDAT/LO0703 AS T3
                ON T2.CODCIA = T3.CODCIA
                INNER JOIN LBPRDDAT/LO0702 AS T4
                ON T3.CODIGO = T4.CODIGO
                INNER JOIN LBPRDDAT/LO0686 AS T5 ON T5.CODCIA = M.CODCIA
                WHERE T4.CODIGO=$filtro
                ORDER BY ".$sqlOrden."";
            }else {
              $sql = "SELECT T5.CODSEC,M.CODCIA,T2.NOMCIA,M.MAESA2,L.SACDOC FROM (
                SELECT CODCIA,SUM(SACDOC) MAESA2
                FROM LBPRDDAT/LO044908
                WHERE ANOPRO=$ano AND MESPRO=$mes $productosL
                GROUP BY CODCIA) AS M
                INNER JOIN (
                SELECT T1.CODCIA,SUM(T1.SACDOC) SACDOC
                FROM LBPRDDAT/LO044908 AS T1
                WHERE T1.ANOPRO=$anoval AND T1.MESPRO=$mesval $productosL
                GROUP BY T1.CODCIA) AS L
                ON M.CODCIA = L.CODCIA
                INNER JOIN LBPRDDAT/LO0705 AS T2
                ON M.CODCIA = T2.CODCIA
                INNER JOIN LBPRDDAT/LO0703 AS T3
                ON T2.CODCIA = T3.CODCIA
                INNER JOIN LBPRDDAT/LO0702 AS T4
                ON T3.CODIGO = T4.CODIGO
                INNER JOIN LBPRDDAT/LO0686 AS T5 ON T5.CODCIA = M.CODCIA
                WHERE T4.CODIGO=$filtro
                ORDER BY ".$sqlOrden."";
            }
           $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['MAESA2'] = (float) $row['MAESA2'];
                $arrayResult[$i] = $row;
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
            }*/
            $capital_inicial = '90000';  // Capital inicial en lempiras
            $tasa_interes_anual_efectiva = 0.0459;  // Tasa de interés efectiva anual
            //$tasa_interes_anual_efectiva =0.0538  ;
            // Cálculo de la tasa efectiva para 90 días
            $tasa_efectiva_90_dias = (1 + $tasa_interes_anual_efectiva) ** (90 / 365) - 1;
            //$tasa_efectiva_90_dias = (1 + $tasa_interes_anual_efectiva) ** (360 / 365) - 1;

            // Cálculo del monto final después de 90 días
            $monto_final = $capital_inicial * (1 + $tasa_efectiva_90_dias);

            echo "La tasa de interés efectiva para 90 días es: " . ($tasa_efectiva_90_dias * 100) . "%\n";
            echo "El monto final después de 90 días será de: L " . number_format($monto_final, 2) . "\n";
    }
    private function listPais2(string $orden,string $otros, string $ano, string $mes): array
    {
      $productosM="WHERE MAEMAR<995";
      $productosL="AND MARCA<995";
      $sqlOrden="";

      if ($otros==1) {
          $productosL="";
          $productosM="";
      }
      if ($orden==1) {
          $sqlOrden="T5.CODSEC";
        }else if($orden==2){
          $sqlOrden="M.MAESA2 DESC";
        }else{
          $sqlOrden="M.MAESA2 ASC";
        }
           $mm = date('m');
           $aa = date('Y');
           $mesval=$mes-1;
           $anoval=$ano;
            if ($mesval==0) {
              $mesval=12;
              $anoval=$ano-1;
            }
            if ($aa==$ano && $mm==$mes) {
              $sql = "SELECT T4.CODIGO,SUM(M.MAESA2) MAESA2,
              SUM(L.SACDOC) SACDOC FROM (
              SELECT MAEC12 CODCIA,SUM(MAESA2) MAESA2
              FROM LBPRDDAT/MAEAR280
              $productosM GROUP BY MAEC12) AS M
              INNER JOIN (SELECT T1.CODCIA,SUM(T1.SACDOC) SACDOC
              FROM LBPRDDAT/LO044908 AS T1
              WHERE T1.ANOPRO=$anoval AND T1.MESPRO=$mesval $productosL
              GROUP BY T1.CODCIA) AS L
              ON M.CODCIA = L.CODCIA
              INNER JOIN LBPRDDAT/LO0705 AS T2
              ON M.CODCIA = T2.CODCIA
              INNER JOIN LBPRDDAT/LO0703 AS T3
              ON T2.CODCIA = T3.CODCIA
              INNER JOIN LBPRDDAT/LO0702 AS T4
              ON T3.CODIGO = T4.CODIGO
              WHERE T4.CODIGO in (11,9,10,12,13,16,15) GROUP BY T4.CODIGO";
            }else {
              $sql = "SELECT T4.CODIGO,SUM(M.MAESA2) MAESA2,
              SUM(L.SACDOC) SACDOC FROM (
              SELECT CODCIA,SUM(SACDOC) MAESA2
              FROM LBPRDDAT/LO044908
              WHERE ANOPRO=$ano AND MESPRO=$mes $productosL
              GROUP BY CODCIA) AS M
              INNER JOIN (SELECT T1.CODCIA,SUM(T1.SACDOC) SACDOC
              FROM LBPRDDAT/LO044908 AS T1
              WHERE T1.ANOPRO=$anoval AND T1.MESPRO=$mesval $productosL
              GROUP BY T1.CODCIA) AS L
              ON M.CODCIA = L.CODCIA
              INNER JOIN LBPRDDAT/LO0705 AS T2
              ON M.CODCIA = T2.CODCIA
              INNER JOIN LBPRDDAT/LO0703 AS T3
              ON T2.CODCIA = T3.CODCIA
              INNER JOIN LBPRDDAT/LO0702 AS T4
              ON T3.CODIGO = T4.CODIGO
              WHERE T4.CODIGO in (11,9,10,12,13,16,15) GROUP BY T4.CODIGO";
            }
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['MAESA2'] = (float) $row['MAESA2'];
                $row['SACDOC'] = (float) $row['SACDOC'];

                $row['CODIGO']=$row['CODIGO'];
                switch ($row['CODIGO']) {
                  case '11':
                    $row['NOMCIA']='Honduras (Lov. Ecommerce)';
                    $row['CODSEC']=1;
                    break;
                    case '9':
                      $row['NOMCIA']='Honduras (Mod. Íntima)';
                      $row['CODSEC']=2;
                      break;
                      case '10':
                        $row['NOMCIA']='Guatemala';
                        $row['CODSEC']=3;
                        break;
                        case '12':
                          $row['NOMCIA']='El Salvador';
                          $row['CODSEC']=4;
                          break;
                          case '13':
                            $row['NOMCIA']='Costa Rica';
                            $row['CODSEC']=5;
                            break;
                            case '16':
                              $row['NOMCIA']='Nicaragua';
                              $row['CODSEC']=6;
                              break;
                              case '15':
                                $row['NOMCIA']='Republica Dominicana';
                                $row['CODSEC']=7;
                                break;
                  default:
                    # code...
                    break;
                }


                $arrayResult[$i] = $row;
                $i++;
            }
            if (count($arrayResult)!=0) {
              switch ($orden) {
                case 2:
                  usort($arrayResult, function($a, $b) {
                      return $b['MAESA2'] <=> $a['MAESA2'];
                  });
                  break;
                  case 3:
                    usort($arrayResult, function($a, $b) {
                        return $a['MAESA2'] <=> $b['MAESA2'];
                    });
                    break;
                default:
                 usort($arrayResult, function($a, $b) {
                      return $a['CODSEC'] <=> $b['CODSEC'];
                  });
                  break;
              }

              header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                 return ["code" => 200,"data" => $arrayResult];
            }else{
              header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
            }
    }
    private function ListFabrica2(string $orden,string $otros, string $ano, string $mes): array
    {
      $productosM="WHERE MAEMAR<995";
      $productosL="AND MARCA<995";
      $sqlOrden="";

      if ($otros==1) {
          $productosL="";
          $productosM="";
      }
      if ($orden==1) {
          $sqlOrden="T5.CODSEC";
        }else if($orden==2){
          $sqlOrden="M.MAESA2 DESC";
        }else{
          $sqlOrden="M.MAESA2 ASC";
        }
           $mm = date('m');
           $aa = date('Y');
           $mesval=$mes-1;
           $anoval=$ano;
            if ($mesval==0) {
              $mesval=12;
              $anoval=$ano-1;
            }
            if ($aa==$ano && $mm==$mes) {
              $sql = "SELECT T4.CODIGO,SUM(M.MAESA2) MAESA2,
              SUM(L.SACDOC) SACDOC FROM (
              SELECT MAEC12 CODCIA,SUM(MAESA2) MAESA2
              FROM LBPRDDAT/MAEAR280
              $productosM GROUP BY MAEC12) AS M
              INNER JOIN (SELECT T1.CODCIA,SUM(T1.SACDOC) SACDOC
              FROM LBPRDDAT/LO044908 AS T1
              WHERE T1.ANOPRO=$anoval AND T1.MESPRO=$mesval $productosL
              GROUP BY T1.CODCIA) AS L
              ON M.CODCIA = L.CODCIA
              INNER JOIN LBPRDDAT/LO0705 AS T2
              ON M.CODCIA = T2.CODCIA
              INNER JOIN LBPRDDAT/LO0703 AS T3
              ON T2.CODCIA = T3.CODCIA
              INNER JOIN LBPRDDAT/LO0702 AS T4
              ON T3.CODIGO = T4.CODIGO
              WHERE T4.CODIGO in (4,6) GROUP BY T4.CODIGO";
            }else {
              $sql = "SELECT T4.CODIGO,SUM(M.MAESA2) MAESA2,
              SUM(L.SACDOC) SACDOC FROM (
              SELECT CODCIA,SUM(SACDOC) MAESA2
              FROM LBPRDDAT/LO044908
              WHERE ANOPRO=$ano AND MESPRO=$mes $productosL
              GROUP BY CODCIA) AS M
              INNER JOIN (SELECT T1.CODCIA,SUM(T1.SACDOC) SACDOC
              FROM LBPRDDAT/LO044908 AS T1
              WHERE T1.ANOPRO=$anoval AND T1.MESPRO=$mesval $productosL
              GROUP BY T1.CODCIA) AS L
              ON M.CODCIA = L.CODCIA
              INNER JOIN LBPRDDAT/LO0705 AS T2
              ON M.CODCIA = T2.CODCIA
              INNER JOIN LBPRDDAT/LO0703 AS T3
              ON T2.CODCIA = T3.CODCIA
              INNER JOIN LBPRDDAT/LO0702 AS T4
              ON T3.CODIGO = T4.CODIGO
              WHERE T4.CODIGO in (4,6) GROUP BY T4.CODIGO";
            }
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['MAESA2'] = (float) $row['MAESA2'];
                $row['SACDOC'] = (float) $row['SACDOC'];

                $row['CODIGO']=$row['CODIGO'];
                $row['NOMCIA']='Lovable de Honduras';
                $row['CODSEC']=1;
                $arrayResult[$i] = $row;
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
    public function subcon(float $campo): string
    {
        $valor1=floor(trim(utf8_encode($campo)));
        if ($campo!=0) {
            $valor2=(trim(utf8_encode($campo))-$valor1)*100;
            $unidades=($valor1*12)+$valor2;
            $docenas=floor($unidades/12);
            $diferencia= ($docenas*12-$unidades)*-1/100;
            $total1=$docenas+$diferencia;
            return strval(round($total1,2));
        }
        return '0';
    }
    public function subcon2(float $campo): string
    {
        $unidades=trim(utf8_encode($campo));
        $docenas=floor($unidades/12);
        $diferencia= ($docenas*12-$unidades)*-1/100;
        $total=$docenas+$diferencia;
        return ($total==0)?'0':$total;
    }
}

?>