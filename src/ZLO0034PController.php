<?php
class ZLO0034PController
{
  private Database $db;

  public function __construct(Database $db)
  {
    $this->db = $db;
  }
  public function processRequest(
    string $request,
    string $ano,
    string $mes,
    string $usuario,
    string $opc,
    string $cia,
    string $caso,
    string $eori,
    string $efin,
    string $nivel,
    string $area,
    string $servi,
    string $depa,
    string $seccion,
    string $estado,
    string $descri,
    string $color,
    string $descrp,
    string $numero
  ): void {
    switch ($request) {
      case "GetHeaders":
        echo json_encode($this->getHeaders($opc, $usuario));
        break;
      case "GetTasks":
        echo json_encode($this->getTasks($ano, $mes, $usuario, $area, $servi, $opc, $descri));
        break;
      case "GetTasksB":
        echo json_encode($this->getTasksB($ano, $mes, $usuario, $area, $servi, $opc, $descri, $descrp, $nivel, $eori, $efin, $numero));
        break;
      case "SearchTasks":
        echo json_encode($this->searchTasks($eori, $efin, $nivel));
        break;
      case "ListUsua":
        echo json_encode($this->listUsuarios());
        break;
      case "FindUsua":
        echo json_encode($this->findUsuarios($usuario));
        break;
      case "FindTask":
        echo json_encode($this->findTask($cia, $caso));
        break;
      case "GetInstructions":
        echo json_encode($this->getInstructions($cia, $caso));
        break;
      case "GetInstructionsF":
        echo json_encode($this->getInstructionsF($cia, $caso));
        break;
      case "ChangeStateTask":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->changeStateTask($data));
        break;
      case "ListAreas":
        echo json_encode($this->listAreas());
        break;
      case "ListServicios":
        echo json_encode($this->listServicios($area));
        break;
      case "ListDepas":
        echo json_encode($this->listDepartamentos());
        break;
      case "ListSecc":
        echo json_encode($this->listSecciones($depa));
        break;
      case "CreateTask":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->createTask($data));
        break;
      case "EditarTask":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->editarTask($data));
        break;
      case "AsignTask":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->asignTask($data));
        break;
      case "SaveDesfinal":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->saveDesfinal($data));
        break;
      case "DeleteFile":
        echo json_encode($this->deleteFile($caso));
        break;
      case "GetColors":
        echo json_encode($this->getColors());
        break;
      case "DeleteColor":
        echo json_encode($this->deleteColor($nivel));
        break;
      case "CreateColor":
        echo json_encode($this->createColor($descri, $color, $usuario));
        break;
      case "EditarColor":
        echo json_encode($this->editarColor($nivel, $descri, $color, $usuario));
        break;
      case "AsignarColor":
        echo json_encode($this->asignarColor($caso, $nivel, $usuario));
        break;
      case "DesasignarColor":
        echo json_encode($this->desasignarColor($caso));
        break;
      case "FindColor":
        echo json_encode($this->findColor($caso));
        break;
      default:
        http_response_code(404);
        echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
        break;
    }
  }
  private function getHeaders(string $opc, string $usuario): array
  {
    $sqlUsua = "SELECT NIVUSR FROM LBPRDDAT/LO1487 WHERE USUARI='$usuario'";
    $resultUsua = odbc_exec($this->db->getConnection(), $sqlUsua);
    $nivel = 0;
    while ($row = odbc_fetch_array($resultUsua)) {
      $nivel = utf8_encode(trim($row['NIVUSR']));
    }
    ;

    $wheresql = "";
    if ($nivel == 1) {
      if ($opc == 1) {
        $wheresql = "";
      } else {
        $wheresql = "WHERE ESTADO NOT IN('G','E')";
      }
    } else {
      if ($opc == 1) {
        $wheresql = "WHERE ESTADO NOT IN('A')";
      } else {
        $wheresql = "WHERE ESTADO NOT IN('A','G','E','D')";
      }
    }
    $sql = "SELECT NUMROW,ESTADO,DESCRI,TOTALROWS FROM(
        SELECT CASE
        WHEN ESTADO='A' THEN 1
          WHEN ESTADO='B' THEN 2
          WHEN ESTADO='F' THEN 2
          WHEN ESTADO='C' THEN 3
          WHEN ESTADO='D' THEN 4
          WHEN ESTADO='E' THEN 5
          WHEN ESTADO='G' THEN 6
        END NUMROW,ESTADO, DESCRI,COUNT(*) OVER() AS TOTALROWS
        FROM LBPRDDAT/LO1496 $wheresql ) AS T ORDER BY NUMROW";

    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['NUMROW'] = utf8_encode(trim($row['NUMROW']));
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
      $row['DESCRI'] = utf8_encode(trim($row['DESCRI']));
      $row['TOTALROWS'] = utf8_encode(trim($row['TOTALROWS']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  private function findUsuarios(string $usuario): array
  {
    $sql = "SELECT CODCIA, USUARI, CODARE, CODSER, NIVUSR FROM LBPRDDAT/LO1487 WHERE USUARI='$usuario'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['USUARI'] = utf8_encode(trim($row['USUARI']));
      $row['CODARE'] = utf8_encode(trim($row['CODARE']));
      $row['CODSER'] = utf8_encode(trim($row['CODSER']));
      $row['NIVUSR'] = utf8_encode(trim($row['NIVUSR']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  /*TAREAS*/
  private function getTasks(string $ano, string $mes, string $usuario, string $area, string $servicio, string $opc, string $descri): array
  {
    $formatMes = $ano . (str_pad($mes, 2, "0", STR_PAD_LEFT));
    $formatDay = $formatMes . "01";
    $usuSql = "";
    $areaSql = "";
    $servSql = "";
    $wheresql = "";
    $nivel = 0;
    if ($usuario != "ALL") {
      $usuSql = "AND USUASI='$usuario'";
      $sqlUsua = "SELECT NIVUSR FROM LBPRDDAT/LO1487 WHERE USUARI='$descri'";
      $resultUsua = odbc_exec($this->db->getConnection(), $sqlUsua);
      while ($row = odbc_fetch_array($resultUsua)) {
        $nivel = utf8_encode(trim($row['NIVUSR']));
      }
      ;
    } else {
      $nivel = 1;
    }
    if ($area != "") {
      $areaSql = " AND CODARE='$area'";
    }
    if ($servicio != "") {
      $servSql = " AND CODSER='$servicio'";
    }
    if ($nivel == 1) {
      if ($opc == 1) {
        $wheresql = "";
      } else {
        $wheresql = "AND ESTADO NOT IN('G','E')";
      }
    } else {
      if ($opc == 1) {
        $wheresql = "AND ESTADO NOT IN('A')";
      } else {
        $wheresql = "AND ESTADO NOT IN('A','G','E','D')";
      }
    }

    $sql = "SELECT * FROM (SELECT CODCIA, NUMERO, CODARE, CODSER,
        DESCR1, DESCR2, NUMCOM,CODDEP, CODSEC,FECHA,FECEN2,FECFIN,PRIORI,
        USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO1485
        WHERE FECHA like '$formatMes%'  $usuSql $areaSql $servSql $wheresql
        UNION ALL
        SELECT CODCIA,NUMERO,CODARE,CODSER,DESCR1,DESCR2,NUMCOM,CODDEP,
        CODSEC,FECHA,FECEN2,FECFIN,PRIORI, USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS
        FROM LBPRDDAT/LO1485 WHERE  FECHA BETWEEN '20240501' AND $formatDay $usuSql $areaSql $servSql $wheresql AND ESTADO IN ('A','B','F','C'))
        ORDER BY PRIORI ASC, FECHA ASC, NUMERO ASC";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['NUMERO'] = utf8_encode(trim($row['NUMERO']));
      $row['COLOR'] = "";
      $sqlColor = "SELECT T2.COLOR FROM LBPRDDAT/LO2381 AS T1
          INNER JOIN LBPRDDAT/LO2380 AS T2 ON T1.TIPO=T2.CORREL
          WHERE NUMERO='" . trim($row['NUMERO']) . "' FETCH FIRST 1 ROWS ONLY";
      $resultColor = odbc_exec($this->db->getConnection(), $sqlColor);
      while ($rowColor = odbc_fetch_array($resultColor)) {
        $row['COLOR'] = utf8_encode(trim($rowColor['COLOR']));
        break;
      }
      ;
      $row['CODARE'] = utf8_encode(trim($row['CODARE']));
      $row['CODSER'] = utf8_encode(trim($row['CODSER']));
      $row['DESCR1'] = utf8_encode(trim($row['DESCR1']));
      $row['DESCR2'] = utf8_encode(trim($row['DESCR2']));
      //mb_convert_encoding(mb_strtoupper((isset($data['ENCA1'])?$data['ENCA1']:''), 'UTF-8'), 'ISO-8859-1', 'UTF-8');
      $row['DESCR1'] = mb_strtolower($row['DESCR1'], 'UTF-8');
      $row['DESCR1'] = mb_strtoupper(mb_substr($row['DESCR1'], 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($row['DESCR1'], 1, null, 'UTF-8');
      $row['DESCR2'] = mb_strtolower($row['DESCR2'], 'UTF-8');
      $row['DESCR2'] = mb_strtoupper(mb_substr($row['DESCR2'], 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($row['DESCR2'], 1, null, 'UTF-8');
      $row['NUMCOM'] = utf8_encode(trim($row['NUMCOM']));
      $row['CODDEP'] = utf8_encode(trim($row['CODDEP']));
      $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
      $row['FECHA'] = utf8_encode(trim($row['FECHA']));
      $row['FECEN2'] = utf8_encode(trim($row['FECEN2']));
      $row['FECFIN'] = utf8_encode(trim($row['FECFIN']));
      $row['PRIORI'] = utf8_encode(trim($row['PRIORI']));
      $row['USUASI'] = utf8_encode(trim($row['USUASI']));
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
      $row['TOTALROWS'] = utf8_encode(trim($row['TOTALROWS']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  private function getTasksB(string $ano, string $mes, string $usuario, string $area, string $servicio, string $opc, string $descri, string $descrp, string $tipo, string $eori, string $efin, string $numero): array
  {
    $formatMes = $ano . (str_pad($mes, 2, "0", STR_PAD_LEFT));
    $formatDay = $formatMes . "01";
    $usuSql = "";
    $areaSql = "";
    $servSql = "";
    $wheresql = "";
    $nivel = 0;
    if ($usuario != "ALL") {
      $usuSql = "AND (USUASI='$usuario' OR USUARI='$usuario')";
      $sqlUsua = "SELECT NIVUSR FROM LBPRDDAT/LO1487 WHERE USUARI='$descri'";
      $resultUsua = odbc_exec($this->db->getConnection(), $sqlUsua);
      while ($row = odbc_fetch_array($resultUsua)) {
        $nivel = utf8_encode(trim($row['NIVUSR']));
      }
      ;
    } else {
      $nivel = 1;
    }
    if ($area != "") {
      $areaSql = " AND CODARE='$area'";
    }
    if ($servicio != "") {
      $servSql = " AND CODSER='$servicio'";
    }
    if ($nivel == 1) {
      if ($opc == 1) {
        $wheresql = "";
      } else {
        $wheresql = "AND ESTADO NOT IN('G','E','D')";
      }
    } else {
      if ($opc == 1) {
        $wheresql = "AND ESTADO NOT IN('A')";
      } else {
        $wheresql = "AND ESTADO NOT IN('A','G','E','D')";
      }
    }
    if (trim($descrp) != "") {
      if (preg_match('/[a-zA-Z]/', $descrp)) {
        $sql = "SELECT * FROM (SELECT CODCIA, NUMERO, CODARE, CODSER,
            DESCR1, DESCR2, NUMCOM,CODDEP, CODSEC,FECHA,FECEN2,FECFIN,PRIORI,
            USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO1485
            WHERE NUMERO IN(SELECT NUMERO FROM (SELECT NUMERO FROM LBPRDDAT/LO1488 WHERE DESCRI LIKE
            '%" . trim(strtoupper(strval($descrp))) . "%' GROUP BY NUMERO
            UNION ALL
            SELECT NUMERO FROM LBPRDDAT/LO1485 WHERE
            DESCR1 LIKE '%" . trim(strtoupper(strval($descrp))) . "%' OR DESCR2 LIKE '%" . trim(strtoupper(strval($descrp))) . "%')
            AS T GROUP BY NUMERO)  $usuSql $areaSql $servSql $wheresql
            FETCH FIRST 25 ROWS ONLY)
            ORDER BY PRIORI ASC, FECHA ASC, NUMERO ASC";
      } else {
        if (strlen(trim($descrp)) == 10) {
          $sql = "SELECT CODCIA,NUMERO,CODARE,CODSER,DESCR1,DESCR2,NUMCOM,CODDEP,
          CODSEC,FECHA,FECEN2,FECFIN,PRIORI, USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS
          FROM LBPRDDAT/LO1485 WHERE NUMERO='$descrp' $usuSql $areaSql $servSql $wheresql
          FETCH FIRST 25 ROWS ONLY";
        } else {
          $sql = "SELECT * FROM (SELECT CODCIA, NUMERO, CODARE, CODSER,
            DESCR1, DESCR2, NUMCOM,CODDEP, CODSEC,FECHA,FECEN2,FECFIN,PRIORI,
            USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO1485
            WHERE NUMERO IN(SELECT NUMERO FROM (SELECT NUMERO FROM LBPRDDAT/LO1488 WHERE DESCRI LIKE
            '%" . trim(strtoupper(strval($descrp))) . "%' GROUP BY NUMERO
            UNION ALL
            SELECT NUMERO FROM LBPRDDAT/LO1485 WHERE
            DESCR1 LIKE '%" . trim(strtoupper(strval($descrp))) . "%' OR DESCR2 LIKE '%" . trim(strtoupper(strval($descrp))) . "%')
            AS T GROUP BY NUMERO)  $usuSql $areaSql $servSql $wheresql
            FETCH FIRST 25 ROWS ONLY)
            ORDER BY PRIORI ASC, FECHA ASC, NUMERO ASC";
        }

      }


    } else if ($tipo != "" && $eori != "" && $efin != "" && $eori != 0 && $efin != 0) {
      if ($tipo == "D") {
        if ($nivel == 1) {
          if ($opc == 1) {
            $wheresql = "";
          } else {
            $wheresql = "AND ESTADO NOT IN('G','E')";
          }
        }
      } else {
        if ($nivel == 1) {
          if ($opc == 1) {
            $wheresql = "";
          } else {
            $wheresql = "AND ESTADO NOT IN('G','E','D')";
          }
        }
      }

      $sql = "SELECT * FROM (SELECT CODCIA, NUMERO, CODARE, CODSER,
          DESCR1, DESCR2, NUMCOM,CODDEP, CODSEC,FECHA,FECEN2,FECFIN,PRIORI,
          USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO1485
          WHERE FECHA like '$formatMes%'  $usuSql $areaSql $servSql $wheresql AND ESTADO IN ('A','B','F')
          UNION ALL
          SELECT CODCIA,NUMERO,CODARE,CODSER,DESCR1,DESCR2,NUMCOM,CODDEP,
          CODSEC,FECHA,FECEN2,FECFIN,PRIORI, USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS
          FROM LBPRDDAT/LO1485 WHERE  FECHA NOT like '$formatMes%' $usuSql $areaSql $servSql $wheresql AND ESTADO IN ('A','B','F')
          UNION ALL
          SELECT CODCIA,NUMERO,CODARE,CODSER,DESCR1,DESCR2,NUMCOM,CODDEP,
          CODSEC,FECHA,FECEN2,FECFIN,PRIORI, USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS
          FROM LBPRDDAT/LO1485 WHERE  FECHA BETWEEN '$eori' AND '$efin' $usuSql $areaSql $servSql $wheresql AND ESTADO IN ('$tipo'))
          ORDER BY PRIORI ASC, FECHA ASC, NUMERO ASC";
    } else if ($numero != "") {
      if ($tipo == "D") {
        if ($nivel == 1) {
          if ($opc == 1) {
            $wheresql = "";
          } else {
            $wheresql = "AND ESTADO NOT IN('G','E')";
          }
        }
      } else {
        if ($nivel == 1) {
          if ($opc == 1) {
            $wheresql = "";
          } else {
            $wheresql = "AND ESTADO NOT IN('G','E','D')";
          }
        }
      }


      $sql = "SELECT * FROM (
          SELECT CODCIA,NUMERO,CODARE,CODSER,DESCR1,DESCR2,NUMCOM,CODDEP,
          CODSEC,FECHA,FECEN2,FECFIN,PRIORI, USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS
          FROM LBPRDDAT/LO1485 WHERE  FECHA NOT like '$formatMes%' $usuSql $areaSql $servSql $wheresql AND ESTADO IN ('A','B','F')
          UNION ALL
          (SELECT CODCIA,NUMERO,CODARE,CODSER,DESCR1,DESCR2,NUMCOM,CODDEP,
          CODSEC,FECHA,FECEN2,FECFIN,PRIORI, USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS
          FROM LBPRDDAT/LO1485 WHERE NUMERO>=$numero $usuSql $areaSql $servSql $wheresql AND ESTADO IN ('$tipo')
          FETCH FIRST 25 ROWS ONLY))
          ORDER BY PRIORI ASC, FECHA ASC, NUMERO ASC";
    } else {
      $sql = "SELECT * FROM (SELECT CODCIA, NUMERO, CODARE, CODSER,
          DESCR1, DESCR2, NUMCOM,CODDEP, CODSEC,FECHA,FECEN2,FECFIN,PRIORI,
          USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO1485
          WHERE FECHA like '$formatMes%'  $usuSql $areaSql $servSql $wheresql AND ESTADO NOT IN('C')
          UNION ALL
          SELECT CODCIA,NUMERO,CODARE,CODSER,DESCR1,DESCR2,NUMCOM,CODDEP,
          CODSEC,FECHA,FECEN2,FECFIN,PRIORI, USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS
          FROM LBPRDDAT/LO1485 WHERE  FECHA NOT like '$formatMes%' $usuSql $areaSql $servSql $wheresql AND ESTADO IN ('A','B','F')
          UNION ALL
          SELECT CODCIA,NUMERO,CODARE,CODSER,DESCR1,DESCR2,NUMCOM,CODDEP,
          CODSEC,FECHA,FECEN2,FECFIN,PRIORI, USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS
          FROM LBPRDDAT/LO1485 WHERE  FECFIN like '$formatMes%' $usuSql $areaSql $servSql $wheresql AND ESTADO IN ('C')
          )
          ORDER BY PRIORI ASC, FECHA ASC, NUMERO ASC";
    }
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['NUMERO'] = utf8_encode(trim($row['NUMERO']));
      $row['COLOR'] = "";
      $sqlColor = "SELECT T2.COLOR FROM LBPRDDAT/LO2381 AS T1
          INNER JOIN LBPRDDAT/LO2380 AS T2 ON T1.TIPO=T2.CORREL
          WHERE NUMERO='" . trim($row['NUMERO']) . "' FETCH FIRST 1 ROWS ONLY";
      $resultColor = odbc_exec($this->db->getConnection(), $sqlColor);
      while ($rowColor = odbc_fetch_array($resultColor)) {
        $row['COLOR'] = utf8_encode(trim($rowColor['COLOR']));
        break;
      }
      ;
      $row['CODARE'] = utf8_encode(trim($row['CODARE']));
      $row['CODSER'] = utf8_encode(trim($row['CODSER']));
      $row['DESCR1'] = utf8_encode(trim($row['DESCR1']));
      $row['DESCR2'] = utf8_encode(trim($row['DESCR2']));
      //mb_convert_encoding(mb_strtoupper((isset($data['ENCA1'])?$data['ENCA1']:''), 'UTF-8'), 'ISO-8859-1', 'UTF-8');
      $row['DESCR1'] = mb_strtolower($row['DESCR1'], 'UTF-8');
      $row['DESCR1'] = mb_strtoupper(mb_substr($row['DESCR1'], 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($row['DESCR1'], 1, null, 'UTF-8');
      $row['DESCR2'] = mb_strtolower($row['DESCR2'], 'UTF-8');
      $row['DESCR2'] = mb_strtoupper(mb_substr($row['DESCR2'], 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($row['DESCR2'], 1, null, 'UTF-8');
      $row['NUMCOM'] = utf8_encode(trim($row['NUMCOM']));
      $row['CODDEP'] = utf8_encode(trim($row['CODDEP']));
      $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
      $row['FECHA'] = utf8_encode(trim($row['FECHA']));
      $row['FECEN2'] = utf8_encode(trim($row['FECEN2']));
      $row['FECFIN'] = utf8_encode(trim($row['FECFIN']));
      $row['PRIORI'] = utf8_encode(trim($row['PRIORI']));
      $row['USUASI'] = utf8_encode(trim($row['USUASI']));
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
      $row['TOTALROWS'] = utf8_encode(trim($row['TOTALROWS']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  private function searchTasks(string $eori, string $efin, string $nivel)
  {
    $sql = "SELECT CODCIA, NUMERO, CODARE, CODSER,
            DESCR1, DESCR2, NUMCOM,CODDEP, CODSEC,FECHA,FECEN2,FECFIN,PRIORI,
            USUASI, ESTADO,COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO1485
            WHERE FECFIN BETWEEN $eori AND $efin AND ESTADO='$nivel'
            ORDER BY PRIORI ASC, FECHA ASC, NUMERO ASC";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['NUMERO'] = utf8_encode(trim($row['NUMERO']));
      $row['COLOR'] = "";
      $sqlColor = "SELECT T2.COLOR FROM LBPRDDAT/LO2381 AS T1
        INNER JOIN LBPRDDAT/LO2380 AS T2 ON T1.TIPO=T2.CORREL
        WHERE NUMERO='" . trim($row['NUMERO']) . "' FETCH FIRST 1 ROWS ONLY";
      $resultColor = odbc_exec($this->db->getConnection(), $sqlColor);
      while ($rowColor = odbc_fetch_array($resultColor)) {
        $row['COLOR'] = utf8_encode(trim($rowColor['COLOR']));
        break;
      }
      ;
      $row['CODARE'] = utf8_encode(trim($row['CODARE']));
      $row['CODSER'] = utf8_encode(trim($row['CODSER']));
      $row['DESCR1'] = utf8_encode(trim($row['DESCR1']));
      $row['DESCR2'] = utf8_encode(trim($row['DESCR2']));
      //mb_convert_encoding(mb_strtoupper((isset($data['ENCA1'])?$data['ENCA1']:''), 'UTF-8'), 'ISO-8859-1', 'UTF-8');
      $row['DESCR1'] = mb_strtolower($row['DESCR1'], 'UTF-8');
      $row['DESCR1'] = mb_strtoupper(mb_substr($row['DESCR1'], 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($row['DESCR1'], 1, null, 'UTF-8');
      $row['DESCR2'] = mb_strtolower($row['DESCR2'], 'UTF-8');
      $row['DESCR2'] = mb_strtoupper(mb_substr($row['DESCR2'], 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($row['DESCR2'], 1, null, 'UTF-8');
      $row['NUMCOM'] = utf8_encode(trim($row['NUMCOM']));
      $row['CODDEP'] = utf8_encode(trim($row['CODDEP']));
      $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
      $row['FECHA'] = utf8_encode(trim($row['FECHA']));
      $row['FECEN2'] = utf8_encode(trim($row['FECEN2']));
      $row['FECFIN'] = utf8_encode(trim($row['FECFIN']));
      $row['PRIORI'] = utf8_encode(trim($row['PRIORI']));
      $row['USUASI'] = utf8_encode(trim($row['USUASI']));
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
      $row['TOTALROWS'] = utf8_encode(trim($row['TOTALROWS']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  private function findTask(string $cia, string $caso)
  {
    $color = "";
    $colordesc = "";
    $sqlColor = "SELECT T2.COLOR,T2.DESCRI FROM LBPRDDAT/LO2381 AS T1
      INNER JOIN LBPRDDAT/LO2380 AS T2 ON T1.TIPO=T2.CORREL
      WHERE NUMERO='" . trim($caso) . "' FETCH FIRST 1 ROWS ONLY";
    $resultColor = odbc_exec($this->db->getConnection(), $sqlColor);
    while ($rowColor = odbc_fetch_array($resultColor)) {
      $color = utf8_encode(trim($rowColor['COLOR']));
      $colordesc = utf8_encode(trim($rowColor['DESCRI']));
      break;
    }
    ;

    $sql = "SELECT T1.CODCIA, NUMERO,DESCR1,DESCR2,T1.CODARE,T2.DESCRI AREA,T1.CODSER,T3.DESCRI SERVI,
      USUARI, FECHA, HORA, T1.CODDEP,T4.DEPDES DEPA,
      T1.CODSEC,T5.SECDES SEC, FECENT, FECEN2, PRIORI, USUASI, FECINI, HORINI, USUFIN,
      FECFIN, HORFIN, T1.ESTADO,T1.USUGRA FROM LBPRDDAT/LO1485 AS T1
      INNER JOIN LBPRDDAT/LO1477 AS T2 ON T1.CODCIA=T2.CODCIA AND T1.CODARE=T2.CODARE
      INNER JOIN LBPRDDAT/LO1478 AS T3 ON T1.CODCIA=T3.CODCIA
      AND T1.CODARE=T3.CODARE AND T1.CODSER=T3.CODSER
      INNER JOIN LBPRDDAT/DEPAR2 AS T4 ON  T1.CODDEP=T4.DEPCOD
      INNER JOIN LBPRDDAT/SECARC AS T5 ON T1.CODDEP=T5.SECDEP AND T1.CODSEC=T5.SECCOD
      WHERE T1.CODCIA=$cia AND T1.NUMERO='$caso'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $archivo = "";
    $exten = "";
    $sqlFile = "SELECT ARCURL,EXTE FROM LBPRDDAT/LO2351 WHERE NUMERO='$caso' AND TIPO='A'";
    $resultFile = odbc_exec($this->db->getConnection(), $sqlFile);
    while ($row = odbc_fetch_array($resultFile)) {
      $archivo = $row['ARCURL'];
      $exten = $row['EXTE'];
      break;
    }
    ;
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['FILE'] = $archivo;
      $row['EXTEN'] = $exten;
      $row['COLOR'] = "";
      $row['COLORD'] = "";
      if ($color != "") {
        $row['COLOR'] = $color;
        $row['COLORD'] = $colordesc;
      }
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['NUMERO'] = utf8_encode(trim($row['NUMERO']));
      $row['DESCR1'] = utf8_encode(trim($row['DESCR1']));
      $row['DESCR2'] = utf8_encode(trim($row['DESCR2']));
      $row['CODARE'] = utf8_encode(trim($row['CODARE']));
      $row['AREA'] = utf8_encode(trim($row['AREA']));
      $row['CODSER'] = utf8_encode(trim($row['CODSER']));
      $row['SERVI'] = utf8_encode(trim($row['SERVI']));
      $row['USUARI'] = utf8_encode(trim($row['USUARI']));
      $row['FECHA'] = utf8_encode(trim($row['FECHA']));
      $row['HORA'] = utf8_encode(trim($row['HORA']));
      $row['CODDEP'] = utf8_encode(trim($row['CODDEP']));
      $row['DEPA'] = utf8_encode(trim($row['DEPA']));
      $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
      $row['SEC'] = utf8_encode(trim($row['SEC']));
      $row['FECENT'] = utf8_encode(trim($row['FECENT']));
      $row['FECEN2'] = utf8_encode(trim($row['FECEN2']));
      $row['PRIORI'] = utf8_encode(trim($row['PRIORI']));
      $row['USUASI'] = utf8_encode(trim($row['USUASI']));
      $row['FECINI'] = utf8_encode(trim($row['FECINI']));
      $row['HORINI'] = utf8_encode(trim($row['HORINI']));
      $row['USUFIN'] = utf8_encode(trim($row['USUFIN']));
      $row['FECFIN'] = utf8_encode(trim($row['FECFIN']));
      $row['HORFIN'] = utf8_encode(trim($row['HORFIN']));
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
      $row['USUGRA'] = utf8_encode(trim($row['USUGRA']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  private function createTask(array $data): array
  {
    /*OBTENIENDO EL NUMERO DE CASO*/
    $currentYear = date('y');
    $currentMes = str_pad(date('m'), 2, "0", STR_PAD_LEFT);
    $sqlCorre = "SELECT NUMERO FROM LBPRDDAT/LO1485
      WHERE NUMERO LIKE '$currentYear$currentMes%'
      ORDER BY NUMERO DESC FETCH FIRST 1 ROWS ONLY";
    $resultCorre = odbc_exec($this->db->getConnection(), $sqlCorre);
    $correlativo = 0;
    while ($row = odbc_fetch_array($resultCorre)) {
      $correlativo = substr($row['NUMERO'], 4, 6);
    }
    ;
    $newCorrelativo = $currentYear . $currentMes . str_pad($correlativo + 1, 6, "0", STR_PAD_LEFT);
    $cia = isset($data['CIA']) ? $data['CIA'] : 1;
    $area = isset($data['AREA']) ? $data['AREA'] : 0;
    $servi = isset($data['SERVI']) ? $data['SERVI'] : 0;
    $descri1 = mb_convert_encoding(mb_strtoupper((isset($data['ENCA1']) ? $data['ENCA1'] : ''), 'UTF-8'), 'ISO-8859-1', 'UTF-8');
    $descri2 = mb_convert_encoding(mb_strtoupper((isset($data['ENCA2']) ? $data['ENCA2'] : ''), 'UTF-8'), 'ISO-8859-1', 'UTF-8');
    $soli = isset($data['SOLI']) ? $data['SOLI'] : '';
    $depa = isset($data['DEPA']) ? $data['DEPA'] : '';
    $secc = isset($data['SECC']) ? $data['SECC'] : '';

    $estado = isset($data['ESTADO']) ? $data['ESTADO'] : 'A';
    $fecgra = isset($data['FECGRA']) ? $data['FECGRA'] : 0;
    $fecent = isset($data['FECHA']) ? $data['FECHA'] : 0;
    $horgra = isset($data['HORGRA']) ? $data['HORGRA'] : 0;
    $usugra = isset($data['USUGRA']) ? $data['USUGRA'] : '';

    $sql = "INSERT INTO LBPRDDAT/LO1485 (CODCIA, NUMERO, CODARE, CODSER,DESCR1, DESCR2, USUARI, FECHA, HORA, NUMCOM,CODDEP, CODSEC,FECENT, FECEN2, PRIORI, USUASI, FECINI, HORINI, USUFIN, FECFIN,HORFIN, ESTADO, FECGRA, HORGRA, USUGRA)
      VALUES('01', $newCorrelativo, $area, $servi, '$descri1', '$descri2','$soli', $fecgra, $horgra, $cia, $depa, $secc, $fecent, 0, 0, '', 0, 0, '', 0, 0, '$estado', $fecgra, $horgra, '$usugra')";
    $result = odbc_exec($this->db->getConnection(), $sql);
    if ($result) {
      $exten = isset($data['EXTEN']) ? $data['EXTEN'] : '';
      $base64 = isset($data['FILE']) ? $data['FILE'] : '';
      if ($exten != '' && $base64 != '') {
        $filePath = "";
        $folder = "E:/Documentos/Casos/" . $newCorrelativo . "/A/";
        if (!file_exists($folder)) {
          mkdir($folder, 0777, true);
        }
        $filePath = saveDoc($newCorrelativo, $base64, $folder, $exten, 'A');
        if ($filePath != '') {
          $sqlDel = "DELETE FROM LBPRDDAT/LO2351 WHERE NUMERO='$newCorrelativo' AND TIPO='A'";
          $resultDel = odbc_exec($this->db->getConnection(), $sqlDel);

          $sqlSave = "INSERT INTO LBPRDDAT/LO2351 (NUMERO,TIPO,EXTE, ARCURL, USUGRA, FECGRA,HORGRA, ESTADO)
                      VALUES('$newCorrelativo','A','$exten','$filePath','$usugra', $fecgra, $horgra, '$estado')";
          $resultSave = odbc_exec($this->db->getConnection(), $sqlSave);
        }
      }
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 200, "message" => "Registro creado correctamente...", "correlativo" => $newCorrelativo];
    } else {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 500, "message" => "Error al crear el registro. Verifique los parametros enviados..."];
    }
  }
  private function editarTask(array $data): array
  {
    $sql = "UPDATE LBPRDDAT/LO1485
      SET CODARE=" . (isset($data['AREA']) ? $data['AREA'] : '0') . ",
          CODSER=" . (isset($data['SERVI']) ? $data['SERVI'] : '0') . ",
          DESCR1='" . mb_convert_encoding(mb_strtoupper((isset($data['ENCA1']) ? $data['ENCA1'] : ''), 'UTF-8'), 'ISO-8859-1', 'UTF-8') . "',
          DESCR2='" . mb_convert_encoding(mb_strtoupper((isset($data['ENCA2']) ? $data['ENCA2'] : ''), 'UTF-8'), 'ISO-8859-1', 'UTF-8') . "',
          USUARI='" . (isset($data['SOLI']) ? $data['SOLI'] : '') . "',
          NUMCOM=" . (isset($data['CIA']) ? $data['CIA'] : '0') . ",
          CODDEP='" . (isset($data['DEPA']) ? $data['DEPA'] : '') . "',
          CODSEC='" . (isset($data['SECC']) ? $data['SECC'] : '') . "',
          FECENT=" . (isset($data['FECHA']) ? $data['FECHA'] : '0') . "
      WHERE NUMERO='" . (isset($data['CASO']) ? $data['CASO'] : '0') . "' AND CODCIA=1";
    $result = odbc_exec($this->db->getConnection(), $sql);
    //ACTUALIZANDO ARCHIVO
    $isnew = isset($data['ISNEW']) ? $data['ISNEW'] : "N";
    $exten = isset($data['EXTEN']) ? $data['EXTEN'] : "";
    $caso = isset($data['CASO']) ? $data['CASO'] : "";
    if ($isnew != "N") {
      $sqlDel = "DELETE FROM LBPRDDAT/LO2351 WHERE NUMERO='$caso' AND TIPO='A'";
      $resultDel = odbc_exec($this->db->getConnection(), $sqlDel);
      if ($exten != "") {
        $base64 = isset($data['FILE']) ? $data['FILE'] : '';
        if ($exten != '' && $base64 != '') {
          $filePath = "";
          $folder = "E:/Documentos/Casos/" . $caso . "/A/";
          if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
          }
          $filePath = saveDoc($caso, $base64, $folder, $exten, 'A');
          if ($filePath != '') {
            $usugra = isset($data['USUGRA']) ? $data['USUGRA'] : '';
            $fecgra = isset($data['FECGRA']) ? $data['FECGRA'] : 0;
            $horgra = isset($data['HORGRA']) ? $data['HORGRA'] : 0;
            $estado = isset($data['ESTADO']) ? $data['ESTADO'] : '';
            $sqlSave = "INSERT INTO LBPRDDAT/LO2351 (NUMERO,TIPO,EXTE, ARCURL, USUGRA, FECGRA,HORGRA, ESTADO)
                        VALUES('$caso','A','$exten','$filePath','$usugra', $fecgra, $horgra, '$estado')";
            $resultSave = odbc_exec($this->db->getConnection(), $sqlSave);
          }
        }
      }
    }
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200, "message" => "Registro actualizado correctamente..."];
  }
  private function asignTask(array $data): array
  {
    $usuasi = isset($data['USUASI']) ? $data['USUASI'] : '';
    $priori = isset($data['PRIORI']) ? $data['PRIORI'] : 0;
    $fecen2 = isset($data['FECLIM']) ? $data['FECLIM'] : 0;
    $estado = isset($data['ESTADO']) ? $data['ESTADO'] : 'B';
    $caso = isset($data['CASO']) ? $data['CASO'] : '';
    $sql = "UPDATE LBPRDDAT/LO1485 SET FECEN2=$fecen2, PRIORI=$priori, USUASI='$usuasi', ESTADO='$estado' WHERE NUMERO='$caso'";
    $result1 = odbc_exec($this->db->getConnection(), $sql);
    //Insertando la descripcion
    $sqlDel = "DELETE FROM LBPRDDAT/LO1488 WHERE NUMERO='$caso' AND CODCIA=1";
    $resultDel = odbc_exec($this->db->getConnection(), $sqlDel);
    $cia = isset($data['CIA']) ? $data['CIA'] : 1;
    $descri = isset($data['DESCR']) ? $data['DESCR'] : [];
    $fecgra = isset($data['FECGRA']) ? $data['FECGRA'] : 0;
    $horgra = isset($data['HORGRA']) ? $data['HORGRA'] : 0;
    $j = 0;
    for ($i = 0; $i < count($descri); $i++) {
      $j = $i + 1;
      $descripcion = mb_convert_encoding(mb_strtoupper((isset($descri[$i]) ? $descri[$i] : ''), 'UTF-8'), 'ISO-8859-1', 'UTF-8');
      $sqlIns = "INSERT INTO LBPRDDAT/LO1488 (CODCIA, NUMERO, CORREL, DESCRI, USUARI,FECHA, HORA, ESTADO)
        VALUES(1, '$caso', $j, '$descripcion', '$usuasi', $fecgra, $horgra,'$estado')";
      $result = odbc_exec($this->db->getConnection(), $sqlIns);
    }
    if ($result1) {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 200, "message" => "Registro actualizado correctamente..."];
    } else {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 500, "message" => "Error al actualizar el registro. Verifique los parametros enviados..."];
    }
  }
  private function saveDesfinal(array $data): array
  {
    $caso = isset($data['CASO']) ? $data['CASO'] : '';
    $usuasi = isset($data['USUASI']) ? $data['USUASI'] : '';
    $estado = isset($data['ESTADO']) ? $data['ESTADO'] : 'B';
    $descri = isset($data['DESCR']) ? $data['DESCR'] : [];
    $usugra = isset($data['USUGRA']) ? $data['USUGRA'] : '';
    $fecgra = isset($data['FECGRA']) ? $data['FECGRA'] : 0;
    $horgra = isset($data['HORGRA']) ? $data['HORGRA'] : 0;
    /*
    $sql="UPDATE LBPRDDAT/LO1485 SET USUFIN='$usuasi', FECFIN=$fecgra, HORFIN='$horgra', ESTADO='$estado' WHERE NUMERO='$caso'";
    $result1 = odbc_exec($this->db->getConnection(), $sql);

    $sql2="UPDATE LBPRDDAT/LO1488 SET ESTADO='$estado' WHERE NUMERO='$caso'";
    $result2 = odbc_exec($this->db->getConnection(), $sql2);
    */
    $sqlDel = "DELETE FROM LBPRDDAT/LO1489 WHERE NUMERO='$caso'";
    $resultDel = odbc_exec($this->db->getConnection(), $sqlDel);

    $j = 0;
    for ($i = 0; $i < count($descri); $i++) {
      $j = $i + 1;
      $descripcion = mb_convert_encoding(mb_strtoupper((isset($descri[$i]) ? $descri[$i] : ''), 'UTF-8'), 'ISO-8859-1', 'UTF-8');
      $sqlIns = "INSERT INTO LBPRDDAT/LO1489 (CODCIA, NUMERO, CORREL, DESCRI, USUARI,FECHA, HORA, ESTADO)
        VALUES(1, '$caso', $j, '$descripcion', '$usuasi', $fecgra, $horgra,'$estado')";
      $result = odbc_exec($this->db->getConnection(), $sqlIns);
    }
    if ($sqlDel) {
      $exten = isset($data['EXTE']) ? $data['EXTE'] : '';
      $base64 = isset($data['FILE']) ? $data['FILE'] : '';
      if ($exten != '' && $base64 != '') {
        $filePath = "";
        $folder = "E:/Documentos/Casos/" . $caso . "/C/";
        if (!file_exists($folder)) {
          mkdir($folder, 0777, true);
        }
        $filePath = saveDoc($caso, $base64, $folder, $exten, 'C');

        if ($filePath != '') {
          $sqlDel = "DELETE FROM LBPRDDAT/LO2351 WHERE NUMERO='$caso' AND TIPO='C'";
          $resultDel = odbc_exec($this->db->getConnection(), $sqlDel);

          $sqlSave = "INSERT INTO LBPRDDAT/LO2351 (NUMERO,TIPO,EXTE, ARCURL, USUGRA, FECGRA,HORGRA, ESTADO)
                      VALUES('$caso','C','$exten','$filePath', '$usugra', $fecgra, $horgra, '$estado')";
          $resultSave = odbc_exec($this->db->getConnection(), $sqlSave);
        }
      }
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 200, "message" => "Registro actualizado correctamente..."];
    } else {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 500, "message" => "Error al actualizar el registro. Verifique los parametros enviados..."];
    }
  }
  private function deleteFile(string $caso): array
  {
    $sqlDel = "DELETE FROM LBPRDDAT/LO2351 WHERE NUMERO='$caso' AND TIPO='C'";
    $resultDel = odbc_exec($this->db->getConnection(), $sqlDel);
    if ($resultDel) {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 200, "message" => "Registro eliminado correctamente..."];
    } else {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 500, "message" => "Error al eliminar el registro. Verifique los parametros enviados..."];
    }
  }
  private function changeStateTask(array $data): array
  {
    $numero = isset($data['CASO']) ? $data['CASO'] : '';
    $estado = isset($data['ESTADO']) ? $data['ESTADO'] : '';
    $fecgra = isset($data['FECGRA']) ? $data['FECGRA'] : 0;
    $horgra = isset($data['HORGRA']) ? $data['HORGRA'] : 0;
    $usuasi = isset($data['USUGRA']) ? $data['USUGRA'] : '';
    $sql = "";
    switch ($estado) {
      case 'A':
        $sql = "UPDATE LBPRDDAT/LO1485 SET FECEN2=0, PRIORI=0, USUASI='',FECINI=0,HORINI=0, ESTADO='$estado' WHERE NUMERO='$numero'";
        $sqlDelete = "DELETE FROM LBPRDDAT/LO1488 WHERE NUMERO='$numero'";
        $resultDelete = odbc_exec($this->db->getConnection(), $sqlDelete);
        break;
      case 'B':
        $sql = "UPDATE LBPRDDAT/LO1485 SET ESTADO='$estado',FECINI=0,HORINI=0 WHERE NUMERO='$numero'";
        $sql2 = "UPDATE LBPRDDAT/LO1488 SET ESTADO='$estado' WHERE NUMERO='$numero'";
        $result2 = odbc_exec($this->db->getConnection(), $sql2);
        break;
      case 'E':
      case 'D':
        $sql = "UPDATE LBPRDDAT/LO1485 SET ESTADO='$estado'  WHERE NUMERO='$numero'";
        break;
      case 'F':
        $sqlActual = "SELECT ESTADO FROM LBPRDDAT/LO1485 WHERE NUMERO='$numero'";
        $resultActual = odbc_exec($this->db->getConnection(), $sqlActual);
        $estadoActual = "";
        while ($row = odbc_fetch_array($resultActual)) {
          $estadoActual = $row['ESTADO'];
          break;
        }
        ;
        if ($estadoActual == 'C') {
          $sqlUpdate1 = "UPDATE LBPRDDAT/LO1488 SET ESTADO='$estado' WHERE NUMERO='$numero'";
          $resultUpdate1 = odbc_exec($this->db->getConnection(), $sqlUpdate1);
          /*$sqlDel="DELETE FROM LBPRDDAT/LO1489 WHERE NUMERO='$numero'";
          $resultDel = odbc_exec($this->db->getConnection(), $sqlDel);*/
        } else {
          $sqlUpdate = "UPDATE LBPRDDAT/LO1488 SET ESTADO='$estado' WHERE NUMERO='$numero'";
          $resultUpdate = odbc_exec($this->db->getConnection(), $sqlUpdate);
        }
        $sql = "UPDATE LBPRDDAT/LO1485 SET ESTADO='$estado',FECINI=$fecgra,HORINI=$horgra, FECFIN=0,HORFIN=0 WHERE NUMERO='$numero'";
        break;
      case 'C':
        $sql = "UPDATE LBPRDDAT/LO1485 SET USUFIN='$usuasi', FECFIN=$fecgra, HORFIN='$horgra', ESTADO='$estado' WHERE NUMERO='$numero'";
        $sql2 = "UPDATE LBPRDDAT/LO1488 SET ESTADO='$estado' WHERE NUMERO='$numero'";
        $result2 = odbc_exec($this->db->getConnection(), $sql2);
        break;
      default:
        # code...
        break;
    }
    $result = odbc_exec($this->db->getConnection(), $sql);
    if ($result) {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 200, "message" => "Registro eliminado correctamente...", "sql" => $sql];
    } else {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 500, "message" => "Error al eliminar el registro. Verifique los parametros enviados...", "sql" => $sql];
    }
  }
  private function getInstructions(string $cia, string $caso): array
  {
    $sql = "SELECT CODCIA, NUMERO, CORREL, DESCRI, USUARI,ESTADO FROM LBPRDDAT/LO1488
       WHERE CODCIA=$cia AND NUMERO='$caso'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['NUMERO'] = utf8_encode(trim($row['NUMERO']));
      $row['CORREL'] = utf8_encode(trim($row['CORREL']));
      $row['DESCRI'] = utf8_encode(trim($row['DESCRI']));
      $row['USUARI'] = utf8_encode(trim($row['USUARI']));
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
    if (count($arrayResult) != 0) {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 200, "data" => $arrayResult];
    } else {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...", "sql" => $sql];
    }
  }
  private function getInstructionsF(string $cia, string $caso): array
  {
    $sqlFile = "SELECT ARCURL FROM LBPRDDAT/LO2351 WHERE NUMERO='$caso' AND TIPO='C'";
    $resultFile = odbc_exec($this->db->getConnection(), $sqlFile);
    $filePath = "";
    $exten = "";
    while ($row = odbc_fetch_array($resultFile)) {
      $filePath = $row['ARCURL'];
      $exten = pathinfo($filePath, PATHINFO_EXTENSION);
      break;
    }
    ;
    $sql = "SELECT CODCIA, NUMERO, CORREL, DESCRI, USUARI,ESTADO FROM LBPRDDAT/LO1489
       WHERE CODCIA=$cia AND NUMERO='$caso'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['NUMERO'] = utf8_encode(trim($row['NUMERO']));
      $row['CORREL'] = utf8_encode(trim($row['CORREL']));
      $row['DESCRI'] = utf8_encode(trim($row['DESCRI']));
      $row['USUARI'] = utf8_encode(trim($row['USUARI']));
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
    if (count($arrayResult) != 0) {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 200, "data" => $arrayResult, "fileP" => $filePath, "extenP" => trim($exten)];
    } else {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }
  }
  /*LISTADOS*/
  private function listUsuarios(): array
  {
    $sql = "SELECT CODCIA, USUARI, CODARE, NIVUSR FROM LBPRDDAT/LO1487
        GROUP BY CODCIA, USUARI, CODARE, NIVUSR
        ORDER BY USUARI";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['USUARI'] = utf8_encode(trim($row['USUARI']));
      $row['CODARE'] = utf8_encode(trim($row['CODARE']));
      $row['NIVUSR'] = utf8_encode(trim($row['NIVUSR']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  private function listAreas(): array
  {
    $sql = "SELECT CODCIA, CODARE, DESCRI FROM LBPRDDAT/LO1477";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['CODARE'] = utf8_encode(trim($row['CODARE']));
      $row['DESCRI'] = utf8_encode(trim($row['DESCRI']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  private function listServicios(string $area): array
  {
    $sql = "SELECT CODCIA, CODARE, CODSER, DESCRI FROM LBPRDDAT/LO1478 WHERE CODARE='$area'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['CODARE'] = utf8_encode(trim($row['CODARE']));
      $row['CODSER'] = utf8_encode(trim($row['CODSER']));
      $row['DESCRI'] = utf8_encode(trim($row['DESCRI']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  private function listDepartamentos(): array
  {
    $sql = "SELECT DEPCOD, DEPDES FROM LBPRDDAT/DEPAR2";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['DEPCOD'] = utf8_encode(trim($row['DEPCOD']));
      $row['DEPDES'] = utf8_encode(trim($row['DEPDES']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  private function listSecciones(string $depa): array
  {
    $sql = "SELECT SECDEP, SECCOD, SECDES FROM LBPRDDAT/SECARC WHERE SECDEP='$depa'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['SECDEP'] = utf8_encode(trim($row['SECDEP']));
      $row['SECCOD'] = utf8_encode(trim($row['SECCOD']));
      $row['SECDES'] = utf8_encode(trim($row['SECDES']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  //COLORES
  private function getColors(): array
  {
    $sql = "SELECT CORREL, DESCRI, COLOR FROM LBPRDDAT/LO2380";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CORREL'] = utf8_encode(trim($row['CORREL']));
      $row['DESCRI'] = utf8_encode(trim($row['DESCRI']));
      $row['COLOR'] = utf8_encode(trim($row['COLOR']));
      $arrayResult[$i] = $row;
      $i++;
    }
    ;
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
  private function deleteColor(string $correl): array
  {
    $sql = "DELETE FROM LBPRDDAT/LO2380 WHERE CORREL='$correl'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200, "data" => $arrayResult];
  }
  private function createColor(string $descri, string $color, string $usuario): array
  {
    $correlativo = 0;
    $sqlId = "SELECT COALESCE(MAX(CORREL), 0) + 1 AS CORREL FROM LBPRDDAT/LO2380";
    $resultId = odbc_exec($this->db->getConnection(), $sqlId);
    while ($row = odbc_fetch_array($resultId)) {
      $correlativo = $row['CORREL'];
      break;
    }
    ;
    $fecgra = date('Ymd');
    $horgra = date('His');
    $sql = "INSERT INTO LBPRDDAT/LO2380 (CORREL, DESCRI, COLOR, USUGRA, FECGRA,HORGRA, ESTADO)
      VALUES($correlativo, '$descri', '$color', '$usuario',$fecgra, $horgra, '')";
    $result = odbc_exec($this->db->getConnection(), $sql);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200, "message" => "Registro creado correctamente..."];
  }
  private function editarColor(string $correlativo, string $descri, string $color, string $usuario): array
  {
    $fecgra = date('Ymd');
    $horgra = date('His');
    $sql = "UPDATE LBPRDDAT/LO2380 SET DESCRI='$descri',COLOR='$color',USUGRA='$usuario', FECGRA='$fecgra',HORGRA='$horgra' WHERE CORREL='$correlativo'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200, "message" => "Registro creado correctamente..."];
  }
  private function desasignarColor(string $correl): array
  {
    $sql = "DELETE FROM LBPRDDAT/LO2381 WHERE NUMERO='$correl'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200, "message" => "Registro creado correctamente..."];
  }
  private function asignarColor(string $correl, string $nivel, string $usuario): array
  {
    $fecgra = date('Ymd');
    $horgra = date('His');
    $sql = "INSERT INTO LBPRDDAT/LO2381 (NUMERO, TIPO, USUGRA, FECGRA, HORGRA,ESTADO)
            VALUES('" . trim($correl) . "', $nivel, '$usuario', $fecgra, $horgra, '')";
    $result = odbc_exec($this->db->getConnection(), $sql);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200, "message" => "Registro creado correctamente..."];
  }
  private function findColor(string $correl): array
  {
    $sql = "SELECT TIPO FROM LBPRDDAT/LO2381 WHERE NUMERO='" . trim($correl) . "' FETCH FIRST 1 ROWS ONLY";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $tipo = "";
    while ($row = odbc_fetch_array($result)) {
      $tipo = $row['TIPO'];
      break;
    }
    ;
    if ($tipo != '') {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 200, "data" => $tipo];
    } else {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }
  }
  //findColor
}
function saveDoc($fileName, $base64Image, $destinationFolder, $fileExtension, $tipo)
{
  $folderPath = $destinationFolder;
  $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));

  $counter = 1;
  $newFileName = $fileName . '.' . $fileExtension;
  while (file_exists($folderPath . '/' . $newFileName)) {
    $newFileName = $fileName . '-' . $counter . '.' . $fileExtension;
    $counter++;
  }
  $filePath = $folderPath . '/' . $newFileName;
  $fileSaved = file_put_contents($filePath, $imageData);
  $filePath = "/Documentos/Casos/" . $fileName . "/" . $tipo . "/" . $newFileName;

  if ($fileSaved !== false) {
    return $filePath;
  } else {
    return false;
  }
}
?>