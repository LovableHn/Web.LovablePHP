<?php
class ZLO0032PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $numreq, string $usua, string $fecha, string $hora, string $fecgra, string $horgra): void
    {
        switch ($request) {
          case "SaveDocument":
              $data = json_decode(file_get_contents('php://input'), true);
              echo json_encode($this->saveDocument($data));
              break;
              case "UpdateDocument":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->updateDocument($data));
                  break;
                case "List":
                  echo json_encode($this->List($hora, $fecha));
                  break;
                  case "Find":
                    echo json_encode($this->Find($numreq,$fecgra,$horgra));
                    break;
                    case "Check":
                      echo json_encode($this->Check($numreq,$fecgra,$horgra,$usua, $fecha, $hora));
                      break;
                  case "Del":
                    echo json_encode($this->Delete($numreq,$fecgra,$horgra));
                    break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function saveDocument(array $data): array
    {
        $fileName = $data['nreq'];
        $fileFecha= $data['fecha'];
        $fileDescrp= $data['descrp'];
        $fileUsuari= $data['soli'];
        $coddep = "";
        $codsec = "";
        if (strpos($data['depa'], "-") !== false) {
            list($coddep, $codsec) = explode("-", $data['depa'], 2);
        }
        $fileEntrega= $data['entrega'];
        $filerepet= $data['isrepet'];
        $horgra= $data['horgra'];
        $fecgra= $data['fecgra'];
        $filePath="";
        if($data['base64']!=""){
          $base64 = $data['base64'];
          $exten= $data['exten'];
          $folder = "E:/Documentos/Requisiciones/".$fileName."/";
          if (!file_exists($folder)) {
              mkdir($folder, 0777, true);
          }
          $filePath = saveDoc( $fileName,$base64, $folder,$exten);
        }
        $sql = "INSERT INTO LBPRDDAT/LO2349 (NUMREQ, FECREQ, DESCRP, USUARI,CODDEP, CODSEC, ENTREG, USUREC, IMAGEN,ESTADO,ESREPE,FECGRA,HORGRA)
        VALUES('$fileName', $fileFecha, '$fileDescrp', '$fileUsuari', $coddep,$codsec, '$fileEntrega',' ', '$filePath','0',$filerepet,$fecgra,$horgra)";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        if (!$result) {
            return ["code" => 500, "message" => "Error al guardar el documento"];
        }else {
            return ["code" => 200, "data" => "Documento guardado correctamente"];
        }
    }
    private function updateDocument(array $data): array
    {
        $fileNameOriginal = $data['nreq1'];
        $fecgraOriginal= $data['fecgra1'];
        $horgraOriginal= $data['horgra1'];
        $fileName = $data['nreq'];
        $fileFecha= $data['fecha'];
        $fileDescrp= $data['descrp'];
        $fileUsuari= $data['soli'];
        $coddep = "";
        $codsec = "";
        if (strpos($data['depa'], "-") !== false) {
          list($coddep, $codsec) = explode("-", $data['depa'], 2);
        }
        $fileEntrega= $data['entrega'];
        $fileRecibi= $data['recibi'];
        $filerepet= $data['isrepet'];
        $horgra= $data['horgra'];
        $fecgra= $data['fecgra'];
        if($data['imgUrl']!=""){
          $filePath = $data['imgUrl'];
        }else {
          $base64 ="";
          $exten="";
          $filePath="";
          if($data['base64']!=""){
            $base64 = $data['base64'];
            $exten= $data['exten'];
            $folder = "E:/Documentos/Requisiciones/".$fileName."/";
            if (!file_exists($folder)) {
                mkdir($folder, 0777, true);
            }
            $filePath = saveDoc( $fileName,$base64, $folder,$exten);
          }
        }
        $sql = "UPDATE LBPRDDAT/LO2349 SET NUMREQ='$fileName', FECREQ=$fileFecha, DESCRP='$fileDescrp', USUARI='$fileUsuari',CODDEP=$coddep, CODSEC=$codsec, ENTREG='$fileEntrega', IMAGEN='$filePath',ESREPE=$filerepet,HORGRA=$horgra,FECGRA=$fecgra WHERE NUMREQ='$fileNameOriginal' AND FECGRA='$fecgraOriginal' AND HORGRA='$horgraOriginal'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        if (!$result) {
            return ["code" => 500, "message" => "Error al actualizar el documento", "sql" => $sql, "path" => $filePath];
        }else {
            return ["code" => 200, "data" => "Documento actualizado correctamente", "sql" => $sql, "path" => $filePath];
        }
    }
    private function List(string $hora, string $fecha): array
    {
        if (isset($_REQUEST['draw'])){
            $draw = intval($_REQUEST['draw']);
        }else{
            $draw=1;
        }
        if (isset($_REQUEST['start'])) {
            $start = intval($_REQUEST['start']);
        }else{
            $start=1;
        }
        if (isset($_REQUEST['length'])) {
            $length = intval($_REQUEST['length']);
        }else{
            $length=1;
        }
        if (isset($_REQUEST['search']['value'])) {
            $search = strtoupper($_REQUEST['search']['value']);
        }else{
            $length=1;
        }
        if ($length!=0) {
            $currentPage = floor($start / $length) + 1;
        }
        $currentPage = floor($start / $length) + 1;
        $pageSize = $length;
        $offset = ($currentPage - 1) * $pageSize;
        if ($offset == 1) {
            $offset = 0;
        }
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
                        $where .= "UPPER(NUMREQ) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 1:
                        $fechas= $searchValue;
                        if (strpos($fechas, "-") !== false) {
                            list($fecha1, $fecha2) = explode("-", $fechas, 2);
                            $fecha1=formatDate(trim($fecha1));
                            $fecha2=formatDate(trim($fecha2));
                            $where .= "FECREQ BETWEEN $fecha1 AND $fecha2";
                        }else {
                            $where .= "FECREQ LIKE '%" . $searchValue . "%'";
                        }
                        break;
                    case 2:
                        $where .= "UPPER(DESCRP) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 3:
                        $where .= "UPPER(USUARI) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 4:
                        $depa= $searchValue;
                        list($coddep, $codsec) = explode(" ", $depa, 2);
                            list($codsec, $descripcion) = explode(" ", $codsec, 2);
                            $where .= "CODDEP LIKE '%" . $coddep . "%' AND CODSEC LIKE '%" . $codsec . "%'";
                        break;
                    case 5:
                        $where .= "UPPER(ENTREG) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 6:
                        $where .= "UPPER(USUREC) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                }
            }
        }
        if($hora=='1'){
          if($where==""){
            $where .= "WHERE ESREPE=$hora";
          }else{
            $where .= " AND ESREPE=$hora";
          }
        }
        if ($fecha=='1') {
            if($where==""){
                $where .= "WHERE (ESTADO=$fecha OR ESTADO=0)";
            }else{
                $where .= " AND (ESTADO=$fecha OR ESTADO=0)";
            }
        }else {
            if($where==""){
                $where .= "WHERE ESTADO=0";
            }else{
                $where .= " AND ESTADO=0";
            }
        }
        $sql = " SELECT ROWNUM,NUMREQ, FECREQ, DESCRP, USUARI, CODDEP, CODSEC, ENTREG, IMAGEN,ESTADO,ESREPE,FECGRA,HORGRA,USUREC,FECREC,HORREC,TOTALROWS FROM (
          SELECT NUMREQ, FECREQ, DESCRP, USUARI, CODDEP, CODSEC, ENTREG,
          IMAGEN,ESTADO,ESREPE,FECGRA,HORGRA,USUREC,FECREC,HORREC, ROW_NUMBER() OVER (ORDER BY NUMREQ) AS ROWNUM,COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO2349
          $where) AS T
          WHERE ROWNUM BETWEEN $offset + 1 AND $offset + $limit";

          $result = odbc_exec($this->db->getConnection(), $sql);
          $data = [];
          $recordTotal=0;
          while ($row = odbc_fetch_array($result)) {
              $row['ROWNUM'] = utf8_encode(trim($row['ROWNUM']));
              $row['NUMREQ'] = utf8_encode(trim($row['NUMREQ']));
              $row['FECREQ'] = utf8_encode(trim($row['FECREQ']));
              $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
              $row['USUARI'] = utf8_encode(trim($row['USUARI']));
              $row['CODDEP'] = utf8_encode(trim($row['CODDEP']));
              $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
              $row['ENTREG'] = utf8_encode(trim($row['ENTREG']));
              $row['IMAGEN'] = utf8_encode(trim($row['IMAGEN']));
              $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
              $row['ESREPE'] = utf8_encode(trim($row['ESREPE']));
              $row['FECGRA'] = utf8_encode(trim($row['FECGRA']));
              $row['HORGRA'] = utf8_encode(trim($row['HORGRA']));
              $row['USUREC'] = utf8_encode(trim($row['USUREC']));
              $row['FECREC'] = utf8_encode(trim($row['FECREC']));
              $row['HORREC'] = utf8_encode(trim($row['HORREC']));
              $row['TOTALROWS'] = utf8_encode(trim($row['TOTALROWS']));
              $recordTotal=$row['TOTALROWS'];
              $data[] = $row;
          }
        $results = array(
            "column"=>$_REQUEST['columns'],
            "draw" => $draw,
            "recordsTotal" => $recordTotal,
            "recordsFiltered" => $recordTotal,
            "hora"=>$hora,
            "data" => $data,
            "where"=>$where,
            "sql"=>$sql
        );
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return $results;
    }
    private function Find(string $numreq, string $fecgra, string $horgra): array
    {
        $sql = "SELECT NUMREQ, FECREQ, DESCRP, USUARI, CODDEP, CODSEC, ENTREG,USUREC,
        IMAGEN,ESTADO,ESREPE,FECGRA,HORGRA FROM LBPRDDAT/LO2349
        WHERE NUMREQ='$numreq' AND FECGRA='$fecgra' AND HORGRA='$horgra'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
          $row['NUMREQ']=utf8_encode(trim($row['NUMREQ']));
          $row['FECREQ']=utf8_encode(trim($row['FECREQ']));
          $row['DESCRP']=utf8_encode(trim($row['DESCRP']));
          $row['USUARI']=utf8_encode(trim($row['USUARI']));
          $row['CODDEP']=utf8_encode(trim($row['CODDEP']));
          $row['CODSEC']=utf8_encode(trim($row['CODSEC']));
          $row['ENTREG']=utf8_encode(trim($row['ENTREG']));
          $row['USUREC']=utf8_encode(trim($row['USUREC']));
          $row['IMAGEN']=utf8_encode(trim($row['IMAGEN']));
          $row['ESTADO']=utf8_encode(trim($row['ESTADO']));
          $row['ESREPE']=utf8_encode(trim($row['ESREPE']));
          $row['FECGRA']=utf8_encode(trim($row['FECGRA']));
          $row['HORGRA']=utf8_encode(trim($row['HORGRA']));
          $arrayResult[$i] = $row;
          $i++;
        };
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
    private function Check(string $numreq, string $fecgra, string $horgra, string $usua, string $fecha, string $hora): array
    {
        $sql = "UPDATE LBPRDDAT/LO2349
                SET ESTADO=CASE WHEN ESTADO = 1 THEN 0 ELSE 1 END,
                    USUREC=CASE WHEN ESTADO = 1 THEN '' ELSE '$usua' END,
                    FECREC=CASE WHEN ESTADO = 1 THEN 0 ELSE '$fecha' END,
                    HORREC=CASE WHEN ESTADO = 1 THEN 0 ELSE '$hora' END
                WHERE NUMREQ='$numreq' AND FECGRA='$fecgra' AND HORGRA='$horgra'";
         $result = odbc_exec($this->db->getConnection(), $sql);
         header("Access-Control-Allow-Origin: *");
         header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
         if (!$result) {
             return ["code" => 500, "message" => "Error al marcar el documento"];
         }else {
             return ["code" => 200, "data" => "Documento marcado correctamente", "sql" => $sql];
         }
    }
    private function Delete(string $numreq, string $fecgra, string $horgra): array
    {
        $sql = "DELETE FROM LBPRDDAT/LO2349
        WHERE NUMREQ='$numreq' AND FECGRA='$fecgra' AND HORGRA='$horgra'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        if (!$result) {
            return ["code" => 500, "message" => "Error al eliminar el documento"];
        }else {
            return ["code" => 200, "data" => "Documento eliminado correctamente", "sql" => $sql];
        }
    }
}
    function saveDoc($fileName, $base64Image, $destinationFolder, $fileExtension) {
        $allowedExtensions = ['pdf', 'jpeg', 'jpg', 'png'];
        if (!in_array(strtolower($fileExtension), $allowedExtensions)) {
            return false;
        }
        if (in_array(strtolower($fileExtension), ['jpeg', 'jpg', 'png'])) {
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
        } elseif (strtolower($fileExtension) == 'pdf') {
            $imageData = base64_decode($base64Image);
        }
        $folderPath = $destinationFolder;
        $counter = 1;
        $newFileName = $fileName . '.' . $fileExtension;

        while (file_exists($folderPath . '/' . $newFileName)) {
            $newFileName = $fileName . '-' . $counter . '.' . $fileExtension;
            $counter++;
        }

        $filePath = $folderPath . '/' . $newFileName;
        $fileSaved = file_put_contents($filePath, $imageData);
        $filePath = "/Documentos/Requisiciones/" . $fileName . "/" . $newFileName;

        if ($fileSaved !== false) {
            return $filePath;
        } else {
            return false;
        }
    }

  function formatDate($fecha){
    $fechaObj = DateTime::createFromFormat('d/m/Y', $fecha);
    return $fechaObj->format('Ymd');
  }
?>