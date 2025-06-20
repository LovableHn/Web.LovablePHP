<?php

class VideosController
{
  private Database $db;

  public function __construct(Database $db)
  {
    $this->db = $db;
  }
  public function processRequest(string $request): void
  {
    switch ($request) {
      case "ListVideo":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->listVideo($data));
        break;
      case "ListVideoRange":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->listVideoRange($data));
        break;
      case "ListVideoInfo":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->listVideoInfo($data));
        break;
      case "SaveVideo":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->saveVideo($data));
        break;
      case "DeleteVideo":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->deleteVideo($data));
        break;
      case "EditVideo":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->editVideo($data));
        break;
      case "Validate":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->validateVideo($data));
        break;
      case "ValidatePassword":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->validatePassword($data));
        break;
      default:
        http_response_code(404);
        echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
        break;
    }
  }
  private function saveVideo($data): array
  {
    $pais = $data['pais'];
    $modulo = $data['modulo'];
    $paises = explode(",", $pais);
    $modulos = explode(",", $modulo);
    $fecIni = $data['fecIni'];
    $fecFin = $data['fecFin'];
    $nameFile = $data['nameFile'];
    date_default_timezone_set('America/Tegucigalpa');
    $fecha = date('Ymd');
    $hora = date('His');

    //Validar que no exista ya
    $sqlVal = "SELECT COUNT(*) AS COU FROM LBPRDDAT/LO2412 WHERE NOMBRE='$nameFile' AND CODPAI='$pais' AND MODULO='$modulo'";
    $resultVal = odbc_exec($this->db->getConnection(), $sqlVal);
    $validate = 0;
    while ($row = odbc_fetch_array($resultVal)) {
      $validate = intval($row['COU']);
    }
    if ($validate > 0) {
      $nameFile = $nameFile . "_" . $validate;
    }
    foreach ($paises as $pais) {
      foreach ($modulos as $modulo) {
        $sql = "INSERT INTO LBPRDDAT/LO2412 (CODPAI, MODULO, FECINI, FECFIN,NOMBRE, FECGRA, HORGRA)
        VALUES('$pais', '$modulo', '$fecIni', '$fecFin', '$nameFile', '$fecha','$hora')";
        $result = odbc_exec($this->db->getConnection(), $sql);
      }
    }
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200, "namefile" => $nameFile];
  }
  private function listVideo($data): array
  {
    $pais = $data['pais'];
    $modulo = $data['modulo'];
    $sql = "SELECT CODPAI, MODULO, FECINI, FECFIN, NOMBRE,FECGRA,HORGRA
            FROM LBPRDDAT/LO2412 WHERE CODPAI='$pais' AND MODULO='$modulo' ORDER BY NOMBRE ASC";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODPAI'] = utf8_encode(trim($row['CODPAI']));
      $row['MODULO'] = utf8_encode(trim($row['MODULO']));
      $row['FECINI'] = utf8_encode(trim($row['FECINI']));
      $row['FECFIN'] = utf8_encode(trim($row['FECFIN']));
      $row['NOMBRE'] = utf8_encode(trim($row['NOMBRE']));
      $row['FECGRA'] = utf8_encode(trim($row['FECGRA']));
      $row['HORGRA'] = str_pad(utf8_encode(trim($row['HORGRA'])), 6, "0", STR_PAD_LEFT);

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
  private function listVideoRange($data): array
  {
    date_default_timezone_set('America/Tegucigalpa');
    $fecha = date('Ymd');
    $pais = $data['pais'];
    $modulo = $data['modulo'];
    $sql = "SELECT CODPAI, MODULO, FECINI, FECFIN, NOMBRE,FECGRA,HORGRA
            FROM LBPRDDAT/LO2412 WHERE CODPAI='$pais' AND MODULO='$modulo' AND '$fecha' BETWEEN FECINI AND FECFIN  ORDER BY NOMBRE ASC";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODPAI'] = utf8_encode(trim($row['CODPAI']));
      $row['MODULO'] = utf8_encode(trim($row['MODULO']));
      $row['FECINI'] = utf8_encode(trim($row['FECINI']));
      $row['FECFIN'] = utf8_encode(trim($row['FECFIN']));
      $row['NOMBRE'] = utf8_encode(trim($row['NOMBRE']));
      $row['FECGRA'] = utf8_encode(trim($row['FECGRA']));
      $row['HORGRA'] = str_pad(utf8_encode(trim($row['HORGRA'])), 6, "0", STR_PAD_LEFT);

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
  private function listVideoInfo($data): array
  {
    date_default_timezone_set('America/Tegucigalpa');
    $fecha = date('Ymd');
    $pais = $data['pais'];
    $sql = "SELECT CODPAI,MODULO,COUNT(*) AS COUNPAI,
            MAX(FECGRA) AS MAX_FECGRA,MAX(HORGRA) AS MAX_HORGRA
            FROM LBPRDDAT/LO2412 WHERE CODPAI = '$pais' AND '$fecha' BETWEEN FECINI AND FECFIN GROUP BY CODPAI,MODULO";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODPAI'] = utf8_encode(trim($row['CODPAI']));
      $row['MODULO'] = utf8_encode(trim($row['MODULO']));
      $row['COUNPAI'] = utf8_encode(trim($row['COUNPAI']));
      $row['FECGRA'] = utf8_encode(trim($row['MAX_FECGRA']));
      $row['HORGRA'] = str_pad(utf8_encode(trim($row['MAX_HORGRA'])), 6, "0", STR_PAD_LEFT);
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
  private function deleteVideo($data): array
  {
    $pais = $data['pais'];
    $modulo = $data['modulo'];
    $nameFile = $data['nameFile'];
    $fechaIni = $data['fechaIni'];
    $fechaFin = $data['fechaFin'];

    $fecFin = str_replace("/", "-", $fechaFin);
    $fecIni = str_replace("/", "-", $fechaIni);

    $sql = "DELETE FROM LBPRDDAT/LO2412 WHERE CODPAI='$pais' AND MODULO='$modulo' AND NOMBRE='$nameFile' AND FECINI='$fecIni' AND FECFIN='$fecFin'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200];
  }
  private function editVideo($data): array
  {
    $pais = $data['pais'];
    $modulo = $data['modulo'];
    $nameFile = $data['nameFile'];
    $fechaIni = $data['fechaIni'];
    $fechaFin = $data['fechaFin'];
    $newFechaIni = $data['newFechaIni'];
    $newFechaFin = $data['newFechaFin'];
    $sql = "UPDATE LBPRDDAT/LO2412
            SET FECINI='$newFechaIni', FECFIN='$newFechaFin'
     WHERE CODPAI='$pais' AND MODULO='$modulo' AND NOMBRE='$nameFile' AND FECINI='$fechaIni' AND FECFIN='$fechaFin'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200];
  }
  private function validateVideo($data): array
  {
    $pais = $data['pais'];
    $modulo = $data['modulo'];
    $nameFile = $data['nameFile'];
    $sql = "SELECT CODPAI, MODULO, FECINI, FECFIN, NOMBRE FROM LBPRDDAT/LO2412 WHERE CODPAI='$pais' AND MODULO='$modulo' AND NOMBRE='$nameFile'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODPAI'] = utf8_encode(trim($row['CODPAI']));
      $row['MODULO'] = utf8_encode(trim($row['MODULO']));
      $row['FECINI'] = utf8_encode(trim($row['FECINI']));
      $row['FECFIN'] = utf8_encode(trim($row['FECFIN']));
      $row['NOMBRE'] = utf8_encode(trim($row['NOMBRE']));
      $fechaActual = date('Y-m-d');
      $fechaInicio = new DateTime($row['FECINI']);
      $fechaFin = new DateTime($row['FECFIN']);
      $fechaHoy = new DateTime($fechaActual);
      $row['VALID'] = 0;
      if ($fechaHoy >= $fechaInicio && $fechaHoy <= $fechaFin) {
        $row['VALID'] = 1;
      }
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

  private function validatePassword($data): array
  {
    $password = $data['password'];
    $sql = "SELECT COUNT(*) AS COU FROM LBPRDDAT/LO2422 WHERE CONTRA='$password'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $validate = 0;
    while ($row = odbc_fetch_array($result)) {
      if (intval($row['COU']) > 0) {
        $validate = 1;
      }
    }
    if ($validate > 0) {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      return ["code" => 200, "data" => $validate];
    } else {
      header("Access-Control-Allow-Origin: *");
      header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
      http_response_code(500);
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }

  }
}

?>