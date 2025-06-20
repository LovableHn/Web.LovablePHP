<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
require_once 'vendor/autoload.php';
class RadioController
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
        echo json_encode($this->list());
        break;
      case "SavePlaylist":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->savePlaylist($data));
        break;
      case "GetPlaylist":
        echo json_encode($this->getPlaylist());
        break;
      case "GetPlaylistById":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->getPlaylistById($data));
        break;
      case "DeletePlaylist":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->deletePlaylist($data));
        break;
      case "EditPlaylist":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->editPlaylist($data));
        break;
      case "GetRevision":
        echo json_encode($this->getRevision());
        break;
      case "GetInforme":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->getInforme($data));
        break;
      case "GetInforme2":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->getInforme2($data));
        break;
      case "SaveCurrentSong":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->saveCurrentSong($data));
        break;
      case "CurrentSongPause":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->currentSongPause($data));
        break;
      case "CurrentSongPlay":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->currentSongPlay($data));
        break;
      case "NextSongPlay":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->nextSongPlay($data));
        break;
      case "GetModo":
        echo json_encode($this->getModo());
        break;
      case "SetModo":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->setModo($data));
        break;
      case "GetLocalTracks":
        echo json_encode($this->getLocalTracks());
        break;
      case "GetLocalTracksXmas":
        echo json_encode($this->getLocalTracksXmas());
        break;
      case "ListNotCias":
        echo json_encode($this->listNotCias());
        break;
      case "AddNotCias":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->addNotCias($data));
        break;
      case "DeleteNotCias":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->deleteNotCias($data));
        break;
      case "GetIndexTracks":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->getIndexTracks($data));
        break;
      case "ChangePlaylistStatus":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->changePlaylistStatus($data));
        break;
      case "EmailNotification":
        echo json_encode($this->emailNotify());
        break;
      case "ListSchedules":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->listSchedules($data));
        break;
      case "SaveSchedule":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->saveSchedule($data));
        break;
      case "GetScheduleById":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->getScheduleById($data));
        break;
      case "ListHolidays":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->listHolidays($data));
        break;
      case "SaveHolidays":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->saveHolidays($data));
        break;
      case "DeleteHolidays":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->delHolidays($data));
        break;
      case "GetLastTime":
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($this->getLastDurationTrack($data));
        break;
      default:
        http_response_code(404);
        echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
        break;
    }
  }
  private function getModo(): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    $sql = "SELECT MODORE FROM LBPRDDAT/LO2422";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['MODORE'] = utf8_encode(trim($row['MODORE']));
      $arrayResult[$i] = $row;
      $i++;
    }
    if (count($arrayResult) != 0) {
      return ["code" => 200, "data" => $arrayResult];
    } else {
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }
  }
  private function savePlaylist($data): array
  {
    $id = $data["id"];
    $sqlVal = "SELECT COUNT(*) COUN FROM LBPRDDAT/LO2423 WHERE CODIGO='$id'";
    $coun = 0;
    $resultVal = odbc_exec($this->db->getConnection(), $sqlVal);
    while ($row = odbc_fetch_array($resultVal)) {
      $coun = $row["COUN"];
    }
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    if ($coun == 0) {
      $title = $data["title"];
      $date1 = str_replace("-", "", $data["date1"]);
      $date2 = str_replace("-", "", $data["date2"]);
      $url = $data["urlplaylist"];
      $fecgra = $data["fecgra"];
      $horgra = $data["horgra"];
      $sql = "INSERT INTO LBPRDDAT/LO2423 (CODIGO, NOMBRE, FECINI, FECFIN,URLPLA,ESTADO, FECGRA, HORGRA)
      VALUES('$id', '$title', '$date1', '$date2','$url',0, '$fecgra','$horgra')";
      $result = odbc_exec($this->db->getConnection(), $sql);
      return ["code" => 200];
    } else {
      return ["code" => 500];
    }
  }
  private function list(): array
  {
    $sql = "SELECT CODIGO, NOMBRE,CANTID, FECINI, FECFIN, URLPLA, ESTADO, FECGRA,HORGRA FROM LBPRDDAT/LO2423  ORDER BY NOMBRE";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
      $row['NOMBRE'] = utf8_encode(trim($row['NOMBRE']));
      $row['CANTID'] = utf8_encode(trim($row['CANTID']));
      $row['FECINI'] = utf8_encode(trim($row['FECINI']));
      $row['FECFIN'] = utf8_encode(trim($row['FECFIN']));
      $row['URLPLA'] = str_replace("E:", "", utf8_encode(trim($row['URLPLA'])));
      $row['SPOTIFY'] = "https://open.spotify.com/playlist/" . $row['CODIGO'];
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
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
  private function getPlaylist(): array
  {
    date_default_timezone_set('America/Tegucigalpa');
    $date = date('Ymd');
    $sql = "SELECT CODIGO, NOMBRE,CANTID, FECINI, FECFIN, URLPLA, ESTADO, FECGRA,HORGRA FROM LBPRDDAT/LO2423 WHERE '$date' BETWEEN FECINI AND FECFIN ORDER BY NOMBRE";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    $id = "";
    while ($row = odbc_fetch_array($result)) {
      $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
      $id = $row['CODIGO'];
      $row['NOMBRE'] = utf8_encode(trim($row['NOMBRE']));
      $row['CANTID'] = utf8_encode(trim($row['CANTID']));
      $row['FECINI'] = utf8_encode(trim($row['FECINI']));
      $row['FECFIN'] = utf8_encode(trim($row['FECFIN']));
      $row['URLPLA'] = str_replace("E:", "", utf8_encode(trim($row['URLPLA'])));
      $row['SPOTIFY'] = "https://open.spotify.com/playlist/" . $row['CODIGO'];
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
      $row['FECGRA'] = utf8_encode(trim($row['FECGRA']));
      $row['HORGRA'] = str_pad(utf8_encode(trim($row['HORGRA'])), 6, "0", STR_PAD_LEFT);
      $arrayResult[$i] = $row;
      $i++;
    }
    /*//INACTIVA TODOS
    $sqlUpdateAll = "UPDATE LBPRDDAT/LO2423 SET ESTADO=0 WHERE CODIGO<>'$id'";
    $resultUpdateAll = odbc_exec($this->db->getConnection(), $sqlUpdateAll);
    //ACTUALIZA ESTADO DE PLAYLIST
    $sqlUpdate = "UPDATE LBPRDDAT/LO2423 SET ESTADO=1 WHERE CODIGO='$id'";
    $resultUpdate = odbc_exec($this->db->getConnection(), $sqlUpdate);*/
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
  private function getPlaylistById($data): array
  {
    $id = $data["id"];
    $sql = "SELECT CODIGO, NOMBRE, CANTID, FECINI, FECFIN, URLPLA, ESTADO,FECGRA, HORGRA
    FROM LBPRDDAT/LO2423 WHERE CODIGO='$id'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
      $row['NOMBRE'] = utf8_encode(trim($row['NOMBRE']));
      $row['CANTID'] = utf8_encode(trim($row['CANTID']));
      $row['FECINI'] = utf8_encode(trim($row['FECINI']));
      $row['FECFIN'] = utf8_encode(trim($row['FECFIN']));
      $row['URLPLA'] = str_replace("E:", "", utf8_encode(trim($row['URLPLA'])));
      $row['SPOTIFY'] = "https://open.spotify.com/playlist/" . $row['CODIGO'];
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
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
  private function changePlaylistStatus($data): array
  {
    $id = $data["id"];
    //$sql = "UPDATE LBPRDDAT/LO2423 SET ESTADO=0 WHERE CODIGO<>'$id'";
    //$result = odbc_exec($this->db->getConnection(), $sql);
    $sql2 = "UPDATE LBPRDDAT/LO2423 SET ESTADO=1 WHERE CODIGO='$id'";
    $result2 = odbc_exec($this->db->getConnection(), $sql2);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200];
  }
  private function deletePlaylist($data): array
  {
    $id = $data["id"];
    $sql = "DELETE FROM LBPRDDAT/LO2423 WHERE CODIGO='$id'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200];
  }
  private function editPlaylist($data): array
  {
    $id = $data["id"];
    $playlistName = $data["playlistName"];
    $date1 = str_replace("-", "", $data["date1"]);
    $date2 = str_replace("-", "", $data["date2"]);
    $sql = "UPDATE LBPRDDAT/LO2423 SET NOMBRE='$playlistName',FECINI='$date1', FECFIN='$date2' WHERE CODIGO='$id'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200];
  }
  private function getRevision(): array
  {
    $sql = "SELECT T1.CODCIA,T1.NOMCIA,COALESCE(T2.NOMBRE,'') NOMBRE,COALESCE(T2.ESTADO,0) ESTADO,COALESCE(T2.FECGRA,0) FECGRA,COALESCE(T2.HORGRA,0) HORGRA FROM LBPRDDAT/LO0705 AS T1 INNER JOIN LBPRDDAT/LO0686 AS T3 ON T1.CODCIA=T3.CODCIA INNER JOIN LBPRDDAT/GRUAR8 AS T4 ON T1.CODCIA=T4.GRUC01 LEFT JOIN LBPRDDAT/LO2424 AS T2 ON T1.CODCIA=T2.CODCIA WHERE T1.CODCIA NOT IN (SELECT CODCIA FROM LBPRDDAT/LO2426) AND T4.GRUC02=1 ORDER BY T3.CODSEC";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['NOMCIA'] = utf8_encode(trim($row['NOMCIA']));
      $row['NOMBRE'] = utf8_encode(trim($row['NOMBRE']));
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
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
  private function getInforme($data): array
  {
    $where = "";
    if (isset($data['fecha'])) {
      $fecha = $data['fecha'];
      $where = "WHERE FECACT=$fecha";
    }

    $sql = "SELECT T1.NOMCIA,COALESCE(T2.FECACT,0) FECACT,
            COALESCE(T2.HORINI,0) HORINI,
            COALESCE(T2.HORFIN,0) HORFIN,
            COALESCE(T2.HORACT,0) HORACT,
            COALESCE(T2.CANREP,0) CANREP,
            COALESCE(T2.CANPAU,0) CANPAU,
            COALESCE(T2.CANADE,0) CANADE
            FROM LBPRDDAT/LO0705 AS T1 INNER JOIN
            LBPRDDAT/LO0686 AS T3 ON T1.CODCIA=T3.CODCIA
            INNER JOIN LBPRDDAT/GRUAR8 AS T4 ON T1.CODCIA=T4.GRUC01
            LEFT JOIN (SELECT * FROM LBPRDDAT/LO2425 $where) AS T2 ON T1.CODCIA=T2.CODCIA
            WHERE T1.CODCIA NOT IN (SELECT CODCIA FROM LBPRDDAT/LO2426) AND T4.GRUC02=1 ORDER BY T3.CODSEC";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['NOMCIA'] = utf8_encode(trim($row['NOMCIA']));
      $row['FECACT'] = utf8_encode(trim($row['FECACT']));
      $row['HORINI'] = str_pad(utf8_encode(trim($row['HORINI'])), 6, "0", STR_PAD_LEFT);
      $row['HORFIN'] = str_pad(utf8_encode(trim($row['HORFIN'])), 6, "0", STR_PAD_LEFT);
      $row['HORACT'] = utf8_encode(trim($row['HORACT']));
      $row['CANREP'] = utf8_encode(trim($row['CANREP']));
      $row['CANPAU'] = utf8_encode(trim($row['CANPAU']));
      $row['CANADE'] = utf8_encode(trim($row['CANADE']));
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
  private function getInforme2($data): array
  {
    $where = "";
    if (isset($data['fecha1']) && isset($data['fecha2'])) {
      $fecha1 = $data['fecha1'] != "" ? $data['fecha1'] : 0;
      $fecha2 = $data['fecha2'] != "" ? $data['fecha2'] : 0;
      $where = "WHERE FECACT BETWEEN $fecha1 AND $fecha2";
    }

    $conditions = "";
    if (isset($data['ck1']) && $data['ck1'] == 1) {
      $conditions = "WHERE HORACT=0";
    }
    if (isset($data['ck2']) && $data['ck2'] == 1) {
      $conditions = "WHERE CANPAU>0";
    }
    if (isset($data['ck3']) && $data['ck3'] == 1) {
      $conditions = "WHERE CANADE>0";
    }


    $sql = "SELECT CODSEC,NOMCIA,FECACT,HORINI,HORFIN,HORACT,CANREP,CANPAU,CANADE
            FROM (SELECT T3.CODSEC,T1.NOMCIA,COALESCE(T2.FECACT,0) FECACT,
            COALESCE(T2.HORINI,0) HORINI,
            COALESCE(T2.HORFIN,0) HORFIN,
            COALESCE(T2.HORACT,0) HORACT,
            COALESCE(T2.CANREP,0) CANREP,
            COALESCE(T2.CANPAU,0) CANPAU,
            COALESCE(T2.CANADE,0) CANADE
            FROM LBPRDDAT/LO0705 AS T1 INNER JOIN
            LBPRDDAT/LO0686 AS T3 ON T1.CODCIA=T3.CODCIA
            INNER JOIN LBPRDDAT/GRUAR8 AS T4 ON T1.CODCIA=T4.GRUC01
            LEFT JOIN (SELECT * FROM LBPRDDAT/LO2425 $where ORDER BY CODCIA) AS T2 ON T1.CODCIA=T2.CODCIA
            WHERE T1.CODCIA NOT IN (SELECT CODCIA FROM LBPRDDAT/LO2426) AND T4.GRUC02=1) AS T
            $conditions
            GROUP BY CODSEC,NOMCIA,FECACT,HORINI,HORFIN,HORACT,CANREP,CANPAU,CANADE ORDER BY CODSEC";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['NOMCIA'] = utf8_encode(trim($row['NOMCIA']));
      $row['FECACT'] = utf8_encode(trim($row['FECACT']));
      $row['HORINI'] = str_pad(utf8_encode(trim($row['HORINI'])), 6, "0", STR_PAD_LEFT);
      $row['HORFIN'] = str_pad(utf8_encode(trim($row['HORFIN'])), 6, "0", STR_PAD_LEFT);
      $row['HORACT'] = utf8_encode(trim($row['HORACT']));
      $row['CANREP'] = utf8_encode(trim($row['CANREP']));
      $row['CANPAU'] = utf8_encode(trim($row['CANPAU']));
      $row['CANADE'] = utf8_encode(trim($row['CANADE']));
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
  private function saveCurrentSong($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    date_default_timezone_set('America/Tegucigalpa');
    $id = $data['id'];
    //validar el id
    $sqlVal = "SELECT COUNT(*) COUN FROM LBPRDDAT/LO0705 WHERE CODCIA=$id";
    $coun = 0;
    $resultVal = odbc_exec($this->db->getConnection(), $sqlVal);
    while ($row = odbc_fetch_array($resultVal)) {
      $coun = $row["COUN"];
    }
    if ($coun > 0) {
      $track = isset($data['track']) ? $data['track'] : "Desconocido";
      $track = utf8_decode(str_replace("'", "", $track));
      $songIndex = isset($data['songIndex']) ? $data['songIndex'] : 0;
      $playlistIndex = isset($data['playlistIndex']) ? $data['playlistIndex'] : 0;
      $playlistId = isset($data['playlistId']) ? $data['playlistId'] : 0;
      $currentDate = date('Ymd');
      $currentTime = date('His');
      $trackTime = isset($data['timeTrack']) ? $data['timeTrack'] : 0;
      //validar si ya existe un registro
      $sqlVal2 = "SELECT COUNT(*) COUN FROM LBPRDDAT/LO2424 WHERE CODCIA=$id";
      $coun2 = 0;
      $resultVal2 = odbc_exec($this->db->getConnection(), $sqlVal2);
      while ($row = odbc_fetch_array($resultVal2)) {
        $coun2 = $row["COUN"];
      }
      if ($coun2 == 0) {
        $sql = "INSERT INTO LBPRDDAT/LO2424 (CODCIA, NOMBRE,TIEMPO,PLAPOS,CANPOS, ESTADO, FECGRA,HORGRA) VALUES('$id', '$track',$trackTime,$playlistIndex,$songIndex, 1, '$currentDate', '$currentTime')";
      } else {
        $sql = "UPDATE LBPRDDAT/LO2424
              SET ESTADO=1,
                  NOMBRE='$track',
                  TIEMPO=$trackTime,
                  PLAPOS='$playlistIndex',
                  CANPOS='$songIndex',
                  FECGRA='$currentDate',
                  HORGRA='$currentTime'
              WHERE CODCIA=$id";
      }
      $result = odbc_exec($this->db->getConnection(), $sql);
      //GUARDAR REGISTRO HISTORICO
      $sqlVal3 = "SELECT COUNT(*) COUN FROM LBPRDDAT/LO2425 WHERE CODCIA=$id and FECACT='$currentDate'";
      $coun3 = 0;
      $resultVal3 = odbc_exec($this->db->getConnection(), $sqlVal3);
      while ($row = odbc_fetch_array($resultVal3)) {
        $coun3 = $row["COUN"];
      }
      if ($coun3 == 0) {
        $dia = date('d');
        $mes = date('m');
        $diasSemana = ['DOM', 'LUN', 'MAR', 'MIE', 'JUE', 'VIE', 'SAB'];
        $dateTime = DateTime::createFromFormat('Ymd', $currentDate);
        $numeroDia = $dateTime->format('w');
        $nombreDia = $diasSemana[$numeroDia];
        $sqlHoliday = "SELECT COUNT(*)AS COUN FROM LBPRDDAT/LO2430
        WHERE CODPAI=(SELECT CODIGO FROM LBPRDDAT/LO0703
        WHERE CODCIA=$id AND CODIGO IN(10,11,12,13,15,16,9)
        FETCH FIRST 1 ROWS ONLY) AND FECMES=$mes AND FECDIA=$dia";
        $resultHoliday = odbc_exec($this->db->getConnection(), $sqlHoliday);
        $coun = 0;
        while ($rowHoliday = odbc_fetch_array($resultHoliday)) {
          $coun = intval($rowHoliday["COUN"]);
        }
        if ($coun == 0) {
          $sqlHorario = "SELECT $nombreDia FROM LBPRDDAT/LO2429 WHERE CODCIA=$id AND ESTADO=0 FETCH FIRST 1 ROWS ONLY";
          $resultHorario = odbc_exec($this->db->getConnection(), $sqlHorario);
          $horario = "";
          $inicio = "";
          $fin = "";
          while ($rowHorario = odbc_fetch_array($resultHorario)) {
            $horario = explode("/", $rowHorario[$nombreDia]);
            $inicio = $horario[0];
            $fin = $horario[1];
          }
          if ($currentTime >= $inicio && $currentTime <= $fin) {
            $sqlInsert = "INSERT INTO LBPRDDAT/LO2425 (CODCIA, FECACT, HORINI, HORFIN,HORACT, CANREP, CANPAU, CANADE)
            VALUES($id, $currentDate, $currentTime, $currentTime,0, 1, 0, 0)";
            $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert);
          }
        }
      } else {
        $horas = $this->calcHours($id, $currentDate, $currentTime);
        $sqlUpdate = "UPDATE LBPRDDAT/LO2425
                      SET HORFIN='$currentTime',
                          HORACT='$horas',
                          CANREP=CANREP+1
                      WHERE CODCIA=$id and FECACT=$currentDate";
        $resultUpdate = odbc_exec($this->db->getConnection(), $sqlUpdate);
      }
      //ACTIVA PLAYLIST ACTUAL
      $sqlPlay = "UPDATE LBPRDDAT/LO2423 SET ESTADO=0 WHERE CODIGO<>'$playlistId'";
      $resultPlay = odbc_exec($this->db->getConnection(), $sqlPlay);
      $sqlPlay2 = "UPDATE LBPRDDAT/LO2423 SET ESTADO=1 WHERE CODIGO='$playlistId'";
      $resultPlay2 = odbc_exec($this->db->getConnection(), $sqlPlay2);

      return ["code" => 200];
    } else {
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }
  }
  private function getLastDurationTrack($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    date_default_timezone_set('America/Tegucigalpa');
    $id = $data['id'];
    $sql = "SELECT TIEMPO FROM LBPRDDAT/LO2424 WHERE CODCIA=$id FETCH FIRST 1 ROWS ONLY";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $tiempo = 0;
    while ($row = odbc_fetch_array($result)) {
      $tiempo = intval($row["TIEMPO"]);
    }
    if ($tiempo != 0) {
      return ["code" => 200, "data" => $tiempo];
    } else {
      $sqlModo = "SELECT MODORE FROM LBPRDDAT/LO2422";
      $resultModo = odbc_exec($this->db->getConnection(), $sqlModo);
      $modo = 0;
      while ($rowModo = odbc_fetch_array($resultModo)) {
        $modo = $rowModo["MODORE"];
      }
      if ($modo == 1) {
        return ["code" => 200, "data" => 10];
      } else {
        return ["code" => 200, "data" => 200];
      }
    }
  }
  private function currentSongPause($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    date_default_timezone_set('America/Tegucigalpa');
    $id = $data['id'];
    //validar el id
    $sqlVal = "SELECT COUNT(*) COUN FROM LBPRDDAT/LO0705 WHERE CODCIA=$id";
    $coun = 0;
    $resultVal = odbc_exec($this->db->getConnection(), $sqlVal);
    while ($row = odbc_fetch_array($resultVal)) {
      $coun = $row["COUN"];
    }
    if ($coun > 0) {
      $track = $data['track'];
      $currentDate = date('Ymd');
      $currentTime = date('His');
      $sql = "UPDATE LBPRDDAT/LO2424
              SET ESTADO=2,
                  NOMBRE='$track',
                  FECGRA='$currentDate',
                  HORGRA='$currentTime'
              WHERE CODCIA=$id";
      $result = odbc_exec($this->db->getConnection(), $sql);
      $horas = $this->calcHours($id, $currentDate, $currentTime);
      $sqlUpdate = "UPDATE LBPRDDAT/LO2425
                    SET HORFIN=$currentTime,
                        CANPAU=CANPAU+1,
                        HORACT=$horas
                    WHERE CODCIA=$id and FECACT=$currentDate";
      $resultUpdate = odbc_exec($this->db->getConnection(), $sqlUpdate);
      return ["code" => 200];
    } else {
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }
  }
  private function currentSongPlay($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    date_default_timezone_set('America/Tegucigalpa');
    $id = $data['id'];
    //validar el id
    $sqlVal = "SELECT COUNT(*) COUN FROM LBPRDDAT/LO0705 WHERE CODCIA=$id";
    $coun = 0;
    $resultVal = odbc_exec($this->db->getConnection(), $sqlVal);
    while ($row = odbc_fetch_array($resultVal)) {
      $coun = $row["COUN"];
    }
    if ($coun > 0) {
      $track = $data['track'];
      $currentDate = date('Ymd');
      $currentTime = date('His');
      $sql = "UPDATE LBPRDDAT/LO2424
              SET ESTADO=1,
                  NOMBRE='$track',
                  FECGRA='$currentDate',
                  HORGRA='$currentTime'
              WHERE CODCIA=$id";
      $result = odbc_exec($this->db->getConnection(), $sql);
      $horas = $this->calcHours($id, $currentDate, $currentTime);
      $sqlUpdate = "UPDATE LBPRDDAT/LO2425
                    SET HORFIN=$currentTime,
                        HORACT=$horas
                    WHERE CODCIA=$id and FECACT=$currentDate";
      $resultUpdate = odbc_exec($this->db->getConnection(), $sqlUpdate);
      $sqlUpd = "UPDATE LBPRDDAT/LO2429 SET ESTADO=0 WHERE CODCIA=$id";
      $resultUpd = odbc_exec($this->db->getConnection(), $sqlUpd);
      return ["code" => 200];
    } else {
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }
  }
  private function getLocalTracks(): array
  {
        require_once 'vendor/autoload.php'; 

    $getID3 = new getID3;
    $carpeta = 'E:/LovableRadio/canciones';
    $archivos = scandir($carpeta);

    $canciones = array_filter($archivos, function ($archivo) use ($carpeta) {
        $ruta = $carpeta . '/' . $archivo;
        if (!is_file($ruta)) return false;

        $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
        return in_array($ext, ['mp3', 'm4a']);
    });

    $tracks = [];

    foreach ($canciones as $archivo) {
        $rutaArchivo = $carpeta . '/' . $archivo;
        $info = $getID3->analyze($rutaArchivo);
        getid3_lib::CopyTagsToComments($info);

        $titulo = $info['comments']['title'][0] ?? pathinfo($archivo, PATHINFO_FILENAME);
        $artista = $info['comments']['artist'][0] ?? 'Desconocido';
        $duracion = $info['playtime_string'] ?? '0:00';

        $tracks[] = [
            "src" => "/LovableRadio/canciones/" . $archivo,
            "trackTitle" => $titulo,
            "bandName" => $artista,
            "duration" => $duracion
        ];
    }
    if (count($tracks) > 0) {
      return ["code" => 200, "tracks" => $tracks];
    }
    else {
      return ["code" => 500,  "message" => "Error al conseguir los archivos"];
    }
  }
  private function getLocalTracksXmas(): array
  {
    require_once 'vendor/autoload.php'; 

    $getID3 = new getID3;
    $carpeta = 'E:/LovableRadio/navidad';
    $archivos = scandir($carpeta);

    $canciones = array_filter($archivos, function ($archivo) use ($carpeta) {
        $ruta = $carpeta . '/' . $archivo;
        if (!is_file($ruta)) return false;

        $ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
        return in_array($ext, ['mp3', 'm4a']);
    });

    $tracks = [];

    foreach ($canciones as $archivo) {
        $rutaArchivo = $carpeta . '/' . $archivo;
        $info = $getID3->analyze($rutaArchivo);
        getid3_lib::CopyTagsToComments($info);

        $titulo = $info['comments']['title'][0] ?? pathinfo($archivo, PATHINFO_FILENAME);
        $artista = $info['comments']['artist'][0] ?? 'Desconocido';
        $duracion = $info['playtime_string'] ?? '0:00';

        $tracks[] = [
            "src" => "/LovableRadio/navidad/" . $archivo,
            "trackTitle" => $titulo,
            "bandName" => $artista,
            "duration" => $duracion
        ];
    }
    return ["code" => 200, "tracks" => $tracks];
  }
  private function setModo($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    $modo = $data['modo'];
    $sql = "UPDATE LBPRDDAT/LO2422 SET MODORE='$modo'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $sql2 = "UPDATE LBPRDDAT/LO2424  SET PLAPOS=0, CANPOS=0";
    $result2 = odbc_exec($this->db->getConnection(), $sql2);

    return ["code" => 200];
  }
  private function nextSongPlay($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    date_default_timezone_set('America/Tegucigalpa');
    $id = $data['id'];
    //validar el id
    $sqlVal = "SELECT COUNT(*) COUN FROM LBPRDDAT/LO0705 WHERE CODCIA=$id";
    $coun = 0;
    $resultVal = odbc_exec($this->db->getConnection(), $sqlVal);
    while ($row = odbc_fetch_array($resultVal)) {
      $coun = $row["COUN"];
    }
    if ($coun > 0) {
      $currentDate = date('Ymd');
      $currentTime = date('His');
      $horas = $this->calcHours($id, $currentDate, $currentTime);
      $sqlUpdate = "UPDATE LBPRDDAT/LO2425
                    SET HORFIN=$currentTime,
                        HORACT=$horas,
                        CANADE=CANADE+1
                    WHERE CODCIA=$id and FECACT=$currentDate";
      $resultUpdate = odbc_exec($this->db->getConnection(), $sqlUpdate);
      return ["code" => 200];
    } else {
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }
  }
  public function calcHours($id, $currentDate, $currentTime): int
  {
    $sqlFecha = "SELECT HORINI FROM LBPRDDAT/LO2425 WHERE CODCIA=$id and FECACT=$currentDate";
    $horaInicio = "";
    $resultFecha = odbc_exec($this->db->getConnection(), $sqlFecha);
    while ($row = odbc_fetch_array($resultFecha)) {
      $horaInicio = str_pad(utf8_encode(trim($row['HORINI'])), 6, "0", STR_PAD_LEFT);
    }
    $currentTimeInSeconds = ((int) substr($currentTime, 0, 2) * 3600) + // Horas
      ((int) substr($currentTime, 2, 2) * 60) +   // Minutos
      ((int) substr($currentTime, 4, 2));         // Segundos

    $horaInicioInSeconds = ((int) substr($horaInicio, 0, 2) * 3600) + // Horas
      ((int) substr($horaInicio, 2, 2) * 60) +   // Minutos
      ((int) substr($horaInicio, 4, 2));
    $differenceInSeconds = $currentTimeInSeconds - $horaInicioInSeconds;
    $horas = floor($differenceInSeconds / 3600);
    return $horas;
  }
  public function listNotCias(): array
  {
    $sql = "SELECT T2.CODCIA,T2.NOMCIA FROM LBPRDDAT/LO2426 AS T1
          INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA=T2.CODCIA";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['NOMCIA'] = utf8_encode(trim($row['NOMCIA']));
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
  public function addNotCias($data): array
  {
    $id = $data["id"];
    $sqlVal = "SELECT COUNT(*) COUN FROM LBPRDDAT/LO2426 WHERE CODCIA='$id'";
    $coun = 0;
    $resultVal = odbc_exec($this->db->getConnection(), $sqlVal);
    while ($row = odbc_fetch_array($resultVal)) {
      $coun = $row["COUN"];
    }
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    if ($coun == 0) {
      $sql = "INSERT INTO LBPRDDAT/LO2426 (CODCIA) VALUES('$id')";
      $result = odbc_exec($this->db->getConnection(), $sql);
      return ["code" => 200];
    } else {
      return ["code" => 500];
    }
  }
  public function deleteNotCias($data): array
  {
    $id = $data["id"];
    $sql = "DELETE FROM LBPRDDAT/LO2426 WHERE CODCIA='$id'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    return ["code" => 200];
  }
  public function getIndexTracks($data): array
  {

    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    $id = $data["id"];
    $sql = "SELECT PLAPOS, CANPOS FROM LBPRDDAT/LO2424 WHERE CODCIA=$id";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['PLAPOS'] = utf8_encode(trim($row['PLAPOS']));
      $row['CANPOS'] = utf8_encode(trim($row['CANPOS']));
      $arrayResult[$i] = $row;
      $i++;
    }
    if (count($arrayResult) != 0) {
      return ["code" => 200, "data" => $arrayResult];
    } else {
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }
  }
  public function listSchedules($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    $columns = [];
    if (isset($data['columns'])) {
      $columns = $data['columns'];
    }
    $whereSearch = "";
    foreach ($columns as $index => $column) {
      $searchValue = $column['search']['value'];
      if (!empty(trim($searchValue))) {
        switch ($index) {
          case 0:
            $whereSearch .= "AND NOMCIA LIKE '%" . $searchValue . "%'";
            break;
        }
      }
    }
    $sql = "SELECT T3.CODSEC,T1.CODCIA,NOMCIA,
            COALESCE(LUN, '') LUN,
            COALESCE(MAR, '') MAR,
            COALESCE(MIE, '') MIE,
            COALESCE(JUE, '') JUE,
            COALESCE(VIE, '') VIE,
            COALESCE(SAB, '') SAB,
            COALESCE(DOM, '') DOM,
            ESTADO,
            ROW_NUMBER() OVER(ORDER BY T3.CODSEC) AS ROWNUMBER,
            COUNT(*) OVER() AS TOTALROWS
            FROM LBPRDDAT / LO0705 AS T1
            INNER JOIN LBPRDDAT/LO0686 AS T3 ON T1.CODCIA = T3.CODCIA
            INNER JOIN LBPRDDAT/GRUAR8 AS T4 ON T1.CODCIA=T4.GRUC01
            LEFT JOIN LBPRDDAT / LO2429 AS T2 ON T1.CODCIA = T2.CODCIA
            WHERE T1.CODCIA NOT IN (SELECT CODCIA FROM LBPRDDAT/LO2426) AND T4.GRUC02 = 1
            $whereSearch
            GROUP BY T3.CODSEC,T1.CODCIA,NOMCIA,LUN,MAR,MIE,JUE,VIE,SAB,DOM,ESTADO
            ORDER BY T3.CODSEC";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $recordTotal = 0;
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['NOMCIA'] = utf8_encode(trim($row['NOMCIA']));
      $row['LUN'] = utf8_encode(trim($row['LUN']));
      $row['MAR'] = utf8_encode(trim($row['MAR']));
      $row['MIE'] = utf8_encode(trim($row['MIE']));
      $row['JUE'] = utf8_encode(trim($row['JUE']));
      $row['VIE'] = utf8_encode(trim($row['VIE']));
      $row['SAB'] = utf8_encode(trim($row['SAB']));
      $row['DOM'] = utf8_encode(trim($row['DOM']));
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
      $row['ROWNUMBER'] = utf8_encode(trim($row['ROWNUMBER']));
      $row['TOTALROWS'] = utf8_encode(trim($row['TOTALROWS']));
      $arrayResult[$i] = $row;
      $recordTotal = $row['TOTALROWS'];
      $i++;
    }

    if (count($arrayResult) != 0) {
      return [
        "code" => 200,
        "recordsTotal" => $recordTotal,
        "recordsFiltered" => $recordTotal,
        "data" => $arrayResult
      ];
    } else {
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }

  }
  public function saveSchedule($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    $id = $data["CODCIA"];
    $lun = $data["LUN"];
    $mar = $data["MAR"];
    $mie = $data["MIE"];
    $jue = $data["JUE"];
    $vie = $data["VIE"];
    $sab = $data["SAB"];
    $dom = $data["DOM"];
    $sqlValid = "SELECT COUNT(*) COUN FROM LBPRDDAT/LO2429 WHERE CODCIA=$id";
    $coun = 0;
    $resultVal = odbc_exec($this->db->getConnection(), $sqlValid);
    while ($row = odbc_fetch_array($resultVal)) {
      $coun = $row["COUN"];
    }
    if ($coun == 0) {
      $sql = "INSERT INTO LBPRDDAT/LO2429 (CODCIA, LUN, MAR, MIE, JUE, VIE, SAB, DOM, ESTADO) VALUES('$id', '$lun', '$mar', '$mie', '$jue', '$vie', '$sab', '$dom', 0)";
    } else {
      $sql = "UPDATE LBPRDDAT/LO2429 SET LUN='$lun',MAR='$mar',MIE='$mie',JUE='$jue',VIE='$vie',SAB='$sab',DOM='$dom',ESTADO=0 WHERE CODCIA='$id'";
    }
    $result = odbc_exec($this->db->getConnection(), $sql);
    return ["code" => 200];

  }
  public function getScheduleById($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    $id = $data["CODCIA"];
    $sql = "SELECT CODCIA, LUN, MAR, MIE, JUE, VIE, SAB, DOM, ESTADO FROM LBPRDDAT/LO2429 WHERE CODCIA='$id'";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
      $row['LUN'] = utf8_encode(trim($row['LUN']));
      $row['MAR'] = utf8_encode(trim($row['MAR']));
      $row['MIE'] = utf8_encode(trim($row['MIE']));
      $row['JUE'] = utf8_encode(trim($row['JUE']));
      $row['VIE'] = utf8_encode(trim($row['VIE']));
      $row['SAB'] = utf8_encode(trim($row['SAB']));
      $row['DOM'] = utf8_encode(trim($row['DOM']));
      $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
      $arrayResult[$i] = $row;
    }
    if (count($arrayResult) != 0) {
      return ["code" => 200, "data" => $arrayResult];
    } else {
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }
  }
  public function listHolidays($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    $id = $data["CODCIA"];
    $sql = "SELECT FECMES, FECDIA, DESCRP FROM LBPRDDAT/LO2430 WHERE CODPAI IN($id) GROUP BY FECMES, FECDIA, DESCRP";
    $result = odbc_exec($this->db->getConnection(), $sql);
    $arrayResult = [];
    $i = 0;
    while ($row = odbc_fetch_array($result)) {
      $row['FECMES'] = utf8_encode(trim($row['FECMES']));
      $row['FECDIA'] = utf8_encode(trim($row['FECDIA']));
      $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
      $arrayResult[$i] = $row;
      $i++;
    }
    if (count($arrayResult) != 0) {
      return ["code" => 200, "data" => $arrayResult];
    } else {
      return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
    }
  }
  public function saveHolidays($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    $id = [];
    $fecmes = $data["FECMES"];
    $fecdia = $data["FECDIA"];
    $descrp = $data["DESCRP"];
    if (strpos($data["CODCIA"], ',') !== false) {
      $id = explode(',', $data["CODCIA"]);
    } else {
      $id[0] = $data["CODCIA"];
    }
    for ($i = 0; $i < count($id); $i++) {
      $sql = "INSERT INTO LBPRDDAT/LO2430 (CODPAI, FECMES, FECDIA, DESCRP) VALUES($id[$i], $fecmes, $fecdia, '$descrp')";
      $result = odbc_exec($this->db->getConnection(), $sql);
    }
    return ["code" => 200];
  }
  public function delHolidays($data): array
  {
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
    $id = [];
    $fecmes = $data["FECMES"];
    $fecdia = $data["FECDIA"];
    if (strpos($data["CODCIA"], ',') !== false) {
      $id = explode(',', $data["CODCIA"]);
    } else {
      $id[0] = $data["CODCIA"];
    }
    for ($i = 0; $i < count($id); $i++) {
      $sql = "DELETE FROM LBPRDDAT/LO2430 WHERE CODPAI=$id[$i] AND FECMES=$fecmes AND FECDIA=$fecdia";
      $result = odbc_exec($this->db->getConnection(), $sql);
    }
    return ["code" => 200];
  }
  public function emailNotify(): array
  {
    date_default_timezone_set('America/Tegucigalpa');

    $currentDate = date('Ymd'); // Obtiene la fecha actual en formato YYYYMMDD
    $currentTime = date('His'); // Obtiene la hora actual en formato HHMMSS

    $sql1 = "SELECT T3.CODSEC,T1.CODCIA, T1.ESTADO, T1.FECGRA, T1.HORGRA FROM LBPRDDAT/LO2424 AS T1
         INNER JOIN LBPRDDAT/LO0686 AS T3 ON T1.CODCIA = T3.CODCIA
         INNER JOIN LBPRDDAT/GRUAR8 AS T4 ON T1.CODCIA=T4.GRUC01
         WHERE T1.CODCIA NOT IN (SELECT CODCIA FROM LBPRDDAT/LO2426) AND T4.GRUC02=1
         GROUP BY T3.CODSEC,T1.CODCIA, T1.ESTADO, T1.FECGRA, T1.HORGRA
         ORDER BY T3.CODSEC";

    $result1 = odbc_exec($this->db->getConnection(), $sql1);
    //Encontrar si es feriado.
    $dia = date('d');
    $mes = date('m');
    $diasSemana = ['DOM', 'LUN', 'MAR', 'MIE', 'JUE', 'VIE', 'SAB'];
    $dateTime = DateTime::createFromFormat('Ymd', $currentDate);
    $numeroDia = $dateTime->format('w');
    $nombreDia = $diasSemana[$numeroDia];
    while ($row = odbc_fetch_array($result1)) {
      $currentDateTime = DateTime::createFromFormat('YmdHis', $currentDate . $currentTime);
      $recordDateTime = DateTime::createFromFormat('YmdHis', $row['FECGRA'] . str_pad($row['HORGRA'], 6, "0", STR_PAD_LEFT));

      if ($recordDateTime !== false) {
        $diferenciaSegundos = $currentDateTime->getTimestamp() - $recordDateTime->getTimestamp();
        $diferenciaMinutos = floor($diferenciaSegundos / 60);
        $responseTime = $this->getLastDurationTrack(["id" => $row['CODCIA']]);
        $lastTime = $responseTime["data"];
        if ($diferenciaMinutos > ($lastTime + 30)) {
          $id = $row['CODCIA'];
          $sqlHoliday = "SELECT COUNT(*)AS COUN FROM LBPRDDAT/LO2430
                          WHERE CODPAI=(SELECT CODIGO FROM LBPRDDAT/LO0703
                          WHERE CODCIA=$id AND CODIGO IN(10,11,12,13,15,16,9)
                          FETCH FIRST 1 ROWS ONLY) AND FECMES=$mes AND FECDIA=$dia";
          $resultHoliday = odbc_exec($this->db->getConnection(), $sqlHoliday);
          $coun = 0;
          while ($rowHoliday = odbc_fetch_array($resultHoliday)) {
            $coun = intval($rowHoliday["COUN"]);
          }
          if ($coun == 0) {
            $sqlHorario = "SELECT $nombreDia FROM LBPRDDAT/LO2429 WHERE CODCIA=$id AND ESTADO=0 FETCH FIRST 1 ROWS ONLY";
            $resultHorario = odbc_exec($this->db->getConnection(), $sqlHorario);
            $horario = "";
            $inicio = "";
            $fin = "";
            while ($rowHorario = odbc_fetch_array($resultHorario)) {
              $horario = explode("/", $rowHorario[$nombreDia]);
              $inicio = $horario[0];
              $fin = $horario[1];
            }
            if ($currentTime >= $inicio && $currentTime <= $fin) {
              //Actualizar estado
              $sqlUpd = "UPDATE LBPRDDAT/LO2429 SET ESTADO=1 WHERE CODCIA=$id";
              $resultUpd = odbc_exec($this->db->getConnection(), $sqlUpd);
              //Enviar correo
              $sqlCia = "SELECT NOMCIA FROM LBPRDDAT/LO0705 WHERE CODCIA=$id";
              $resultCia = odbc_exec($this->db->getConnection(), $sqlCia);
              $nombreCia = "";
              while ($rowCia = odbc_fetch_array($resultCia)) {
                $nombreCia = $rowCia["NOMCIA"];
              }
              $this->sendEmail($id, $nombreCia);
            }
          }
        }
      } else {
        echo "Error procesando fechas para " . $row['CODCIA'] . "\n";
      }
    }
    return ["code" => 200];

  }
  public function sendEmail($id, $cia)
  {
    $mail = new PHPMailer(true);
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
    $mail->addAddress('lovableradio@lovablehn.com');
    $mail->CharSet = 'UTF-8';
    $mail->isHTML(true);
    $mail->Subject = 'Notificación de LOVABLE RADIO';
    $mail->Body = '<h1>La tienda: ' . $cia . ' ha dejado de reproducir música.</h1>';
    $mail->send();
  }
}