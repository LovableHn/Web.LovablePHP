<?php
class ZLO0033PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(
        string $request,
        string $numreq,
        string $usua,
        string $fecha,
        string $hora,
        string $fecgra,
        string $horgra
    ): void {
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
                echo json_encode($this->List($hora, $fecha, $horgra, $usua));
                break;
            case "ListDEV":
                echo json_encode($this->ListDEV($hora, $fecha, $horgra, $usua));
                break;
            case "ListTiendas":
                echo json_encode($this->ListTiendas());
                break;
            case "ListRepe":
                echo json_encode($this->ListRepe());
                break;
            case "Find":
                echo json_encode($this->Find($numreq, $fecgra, $horgra));
                break;
            case "Check":
                echo json_encode($this->Check($numreq, $fecgra, $horgra, $usua, $fecha, $hora));
                break;
            case "Del":
                echo json_encode($this->Delete($numreq, $fecgra, $horgra));
                break;
            case "ListUsua":
                echo json_encode($this->listUsuarios());
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function ListTiendas(): array
    {
        $sql = "SELECT T2.CODSEC,LO0705.CODCIA COMCOD, LO0705.NOMCIA COMDES FROM LBPRDDAT/LO0705
        INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA =LO0705.CODCIA ORDER BY T2.CODSEC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
            $row['COMCOD'] = utf8_encode(trim($row['COMCOD']));
            $row['COMDES'] = utf8_encode(trim($row['COMDES']));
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
    private function ListRepe(): array
    {
        $sql = "SELECT CODCIA,DESCRP,VALOR FROM LBPRDDAT/LO2411";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
            $row['VALOR'] = utf8_encode(trim($row['VALOR']));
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

    private function listUsuarios(): array
    {
        $sql = "SELECT CODUSU FROM LBPRDDAT/LO2207 ORDER BY CODUSU";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODUSU'] = utf8_encode(trim($row['CODUSU']));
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

    private function saveDocument(array $data): array
    {
        $fileName = $data['nreq'];
        $fileOrden = $data['nord'];
        $fileFecha = $data['fecha'];
        $fileDescrp = $data['descrp'];
        $fileProve1 = $data['prove1'];
        $fileProve2 = $data['prove2'];
        $fileEntrega = $data['entrega'];
        $fileRecibi = $data['recibi'];
        $filerepet = $data['isrepet'];

        $fileisnew = $data['isnew'];
        $filevalor = $data['valor'];

        $horgra = $data['horgra'];
        $fecgra = $data['fecgra'];
        $filePath = "";
        if ($data['base64'] != "") {
            $base64 = $data['base64'];
            $exten = $data['exten'];
            $folder = "E:/Documentos/Facturas/" . $fileName . "/";
            if (!file_exists($folder)) {
                mkdir($folder, 0777, true);
            }
            $filePath = saveDoc($fileName, $base64, $folder, $exten);
        }
        if ($filerepet == 1 && $filevalor != "") {
            if ($fileisnew == 1) {
                $sqlNew = "INSERT INTO LBPRDDAT/LO2411 (CODCIA, DESCRP, VALOR) VALUES(1,'$fileDescrp', '$filevalor')";
                $resultNew = odbc_exec($this->db->getConnection(), $sqlNew);
            }
            $sqlUpt = "UPDATE LBPRDDAT/LO2411
                        SET  VALOR='$filevalor'
                        WHERE DESCRP = '$fileDescrp'";
            $resultUpt = odbc_exec($this->db->getConnection(), $sqlUpt);

            $fileDescrp = $fileDescrp . " " . $filevalor;
        }

        $sql = "INSERT INTO LBPRDDAT/LO2350 (NUMREQ,NUMORD, FECREQ, DESCRP,PROVE1,PROVE2,ENTREG,RECIBI, USUREC, IMAGEN,ESTADO,ESREPE,FECGRA,HORGRA)
        VALUES('$fileName',$fileOrden, $fileFecha, '$fileDescrp', $fileProve1, $fileProve2, '$fileEntrega','$fileRecibi',' ', '$filePath','0',$filerepet,$fecgra,$horgra)";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        if (!$result) {
            return ["code" => 500, "message" => "Error al guardar el documento"];
        } else {
            return ["code" => 200, "data" => "Documento guardado correctamente"];
        }
    }
    private function updateDocument(array $data): array
    {
        $fileNameOriginal = $data['nreq1'];
        $fecgraOriginal = $data['fecgra1'];
        $horgraOriginal = $data['horgra1'];
        $fileName = $data['nreq'];
        $fileOrden = $data['nord'];
        $fileFecha = $data['fecha'];
        $fileDescrp = trim($data['descrp']);

        $fileDescrpOri = trim($data['descrpOriginal']);
        $fileValor = $data['valor'];

        $fileProve1 = $data['prove1'];
        $fileProve2 = $data['prove2'];
        $fileEntrega = $data['entrega'];
        $fileRecibi = $data['recibi'];
        $filerepet = $data['isrepet'];
        $horgra = $data['horgra'];
        $fecgra = $data['fecgra'];

        if ($data['imgUrl'] != "") {
            $filePath = $data['imgUrl'];
        } else {
            $base64 = "";
            $exten = "";
            $filePath = "";
            if ($data['base64'] != "") {
                $base64 = $data['base64'];
                $exten = $data['exten'];
                $folder = "E:/Documentos/Facturas/" . $fileName . "/";
                if (!file_exists($folder)) {
                    mkdir($folder, 0777, true);
                }
                $filePath = saveDoc($fileName, $base64, $folder, $exten);
            }
        }
        if ($filerepet == 1) {
            $sqlUpdate = "UPDATE LBPRDDAT/LO2411
                         SET DESCRP='$fileDescrp',
                             VALOR='$fileValor'
                         WHERE DESCRP = '" . $fileDescrpOri . "'";
            $resultUpdate = odbc_exec($this->db->getConnection(), $sqlUpdate);

            $fileDescrp = $fileDescrp . " " . $fileValor;
        }
        $sql = "UPDATE LBPRDDAT/LO2350 SET NUMREQ='$fileName',NUMORD=$fileOrden,
        FECREQ=$fileFecha, DESCRP='$fileDescrp', PROVE1=$fileProve1,PROVE2=$fileProve2,
        ENTREG='$fileEntrega', RECIBI='$fileRecibi', IMAGEN='$filePath',ESREPE=$filerepet,HORGRA=$horgra,FECGRA=$fecgra
        WHERE NUMREQ='$fileNameOriginal' AND FECGRA='$fecgraOriginal' AND HORGRA='$horgraOriginal'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        if (!$result) {
            return ["code" => 500, "message" => "Error al actualizar el documento", "sql" => $sql, "path" => $filePath];
        } else {
            return ["code" => 200, "data" => "Documento actualizado correctamente", "sql" => $sql, "path" => $filePath];
        }
    }
    private function List(string $esrepe, string $solorecib, string $soloasig, string $usuario): array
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
        if ($offset == 1) {
            $offset = 0;
        }
        $limit = $pageSize;
        $columns = $_REQUEST['columns'];
        $where = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty($searchValue)) {
                $where .= " AND ";
                switch ($index) {
                    case 0:
                        $where .= "UPPER(NUMREQ) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 1:
                        $where .= "NUMORD LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 2:
                        $fechas = $searchValue;
                        if (strpos($fechas, "-") !== false) {
                            list($fecha1, $fecha2) = explode("-", $fechas, 2);
                            $fecha1 = formatDate(trim($fecha1));
                            $fecha2 = formatDate(trim($fecha2));
                            $where .= "FECREQ BETWEEN $fecha1 AND $fecha2";
                        } else {
                            $where .= "FECREQ LIKE '%" . $searchValue . "%'";
                        }
                        break;
                    case 3:
                        $where .= "UPPER(DESCRP) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 4:
                        $where .= "UPPER(ENTREG) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 5:
                        $where .= "UPPER(USUREC) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                }
            }
        }
        $recibSql = "";
        $asignSql = "";
        $esrepeSql = "";
        if ($solorecib == '1') {
            $recibSql = "WHERE (ESTADO=1 OR ESTADO=0)";
        } else {
            $recibSql = "WHERE ESTADO=0";
        }
        if ($esrepe == '1') {
            $esrepeSql = "AND ESREPE=1";
        }
        if ($soloasig == '1') {
            $asignSql = "AND RECIBI='$usuario'";
        }

        $sql = " SELECT ROWNUM,NUMREQ,NUMORD, FECREQ, DESCRP,PROVE1,PROVE2, ENTREG,RECIBI, IMAGEN,ESTADO,ESREPE,FECGRA,HORGRA,USUREC,FECREC,HORREC,TOTALROWS FROM (
          SELECT NUMREQ,NUMORD, FECREQ, DESCRP,PROVE1,PROVE2, ENTREG,RECIBI,
          IMAGEN,ESTADO,ESREPE,FECGRA,HORGRA,USUREC,FECREC,HORREC, ROW_NUMBER() OVER (ORDER BY NUMREQ) AS ROWNUM,COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO2350
          $recibSql $esrepeSql $asignSql $where) AS T
          WHERE ROWNUM BETWEEN $offset + 1 AND $offset + $limit";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $data = [];
        $recordTotal = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ROWNUM'] = utf8_encode(trim($row['ROWNUM']));
            $row['NUMORD'] = utf8_encode(trim($row['NUMORD']));
            $row['NUMREQ'] = utf8_encode(trim($row['NUMREQ']));
            $row['FECREQ'] = utf8_encode(trim($row['FECREQ']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
            $row['PROVE1'] = utf8_encode(trim($row['PROVE1']));
            $row['PROVE2'] = utf8_encode(trim($row['PROVE2']));
            $row['ENTREG'] = utf8_encode(trim($row['ENTREG']));
            $row['RECIBI'] = utf8_encode(trim($row['RECIBI']));
            $row['IMAGEN'] = utf8_encode(trim($row['IMAGEN']));
            $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
            $row['ESREPE'] = utf8_encode(trim($row['ESREPE']));
            $row['FECGRA'] = utf8_encode(trim($row['FECGRA']));
            $row['HORGRA'] = utf8_encode(trim($row['HORGRA']));
            $row['USUREC'] = utf8_encode(trim($row['USUREC']));
            $row['FECREC'] = utf8_encode(trim($row['FECREC']));
            $row['HORREC'] = utf8_encode(trim($row['HORREC']));
            $row['TOTALROWS'] = utf8_encode(trim($row['TOTALROWS']));
            $recordTotal = $row['TOTALROWS'];
            $data[] = $row;
        }
        $results = array(
            "column" => $_REQUEST['columns'],
            "draw" => $draw,
            "recordsTotal" => $recordTotal,
            "recordsFiltered" => $recordTotal,
            "data" => $data,
            "where" => $where,
            "sql" => $sql
        );
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return $results;
    }
    private function ListDEV(string $esrepe, string $solorecib, string $soloasig, string $usuario): array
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
        if ($offset == 1) {
            $offset = 0;
        }
        $limit = $pageSize;
        if (isset($_REQUEST['columns'])) {
            $columns = $_REQUEST['columns'];
        } else {
            $columns = [];
        }
        $where = "";
        $whereFechas = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty($searchValue)) {
                switch ($index) {
                    case 0:
                        $where .= "AND UPPER(NUMREQ) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 1:
                        $where .= "AND NUMORD LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 2:
                        $fechas = $searchValue;
                        if (strpos($fechas, "-") !== false) {
                            list($fecha1, $fecha2) = explode("-", $fechas, 2);
                            $fecha1 = formatDate(trim($fecha1));
                            $fecha2 = formatDate(trim($fecha2));
                            $whereFechas .= "WHERE FECREQ BETWEEN $fecha1 AND $fecha2";
                        } else {
                            $whereFechas .= "WHERE FECREQ LIKE '%" . $searchValue . "%'";
                        }
                        break;
                    case 3:
                        $where .= "AND UPPER(DESCRP) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 4:
                        $where .= "AND UPPER(ENTREG) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                    case 5:
                        $where .= "AND UPPER(USUREC) LIKE '%" . strtoupper($searchValue) . "%'";
                        break;
                }
            }
        }
        $recibSql = "";
        $asignSql = "";
        $esrepeSql = "";
        if ($solorecib == '1') {
            $recibSql = "WHERE (ESTADO=1 OR ESTADO=0)";
        } else {
            $recibSql = "WHERE ESTADO=0";
        }
        if ($esrepe == '1') {
            $esrepeSql = "AND ESREPE=1";
        }
        if ($soloasig == '1') {
            $asignSql = "AND RECIBI='$usuario'";
        }

        /*$sql = "SELECT ROWNUM,NUMREQ,NUMORD, FECREQ, DESCRP,PROVE1,PROVE2, ENTREG,RECIBI, IMAGEN,ESTADO,ESREPE,FECGRA,HORGRA,USUREC,FECREC,HORREC,TOTALROWS FROM (
          SELECT NUMREQ,NUMORD, FECREQ, DESCRP,PROVE1,PROVE2, ENTREG,RECIBI,
          IMAGEN,ESTADO,ESREPE,FECGRA,HORGRA,USUREC,FECREC,HORREC, ROW_NUMBER() OVER (ORDER BY NUMREQ) AS ROWNUM,COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO2350
          $recibSql $esrepeSql $asignSql $where) AS T
          WHERE ROWNUM BETWEEN $offset + 1 AND $offset + $limit";*/

        $sql = "WITH CTF1 AS (SELECT NUMREQ, NUMORD, FECREQ, DESCRP, PROVE1, PROVE2, ENTREG,
                RECIBI, IMAGEN, ESTADO, ESREPE, FECGRA, HORGRA, USUREC, FECREC,HORREC, 0 AS ADVER
                FROM LBPRDDAT/LO2350 $whereFechas),
                CTF2 AS (SELECT '' NUMREQ,0 NUMORD,0 FECREQ,T1.Descripcion,0 PROVE1,0 PROVE2,
                '' ENTREG,'' RECIBI,'' IMAGEN,0 ESTADO,1 ESREPE,0 FECGRA,0 HORGRA,'' USUREC,0 FECREC,0 HORREC,1 ADVER
                FROM (SELECT TRIM(T1.DESCRP)||' '||TRIM(T1.VALOR) AS Descripcion,TRIM(T1.DESCRP) AS DESCRP
                FROM LBPRDDAT/LO2411 AS T1) AS T1
                LEFT JOIN (SELECT * FROM LBPRDDAT/LO2350 $whereFechas) AS T2
                ON LOCATE(T1.DESCRP, T2.DESCRP) > 0 WHERE T2.DESCRP IS NULL)
                SELECT * FROM (SELECT NUMREQ, NUMORD, FECREQ, DESCRP, PROVE1,
                PROVE2, ENTREG,RECIBI, IMAGEN, ESTADO, ESREPE, FECGRA, HORGRA, USUREC, FECREC,
                HORREC,ADVER,ROW_NUMBER() OVER (ORDER BY NUMREQ) AS ROWNUM,COUNT(*) OVER() AS TOTALROWS
                FROM (SELECT * FROM CTF1 UNION ALL SELECT  * FROM CTF2) AS T1 $recibSql $esrepeSql $asignSql $where)
                WHERE ROWNUM BETWEEN $offset + 1 AND $offset + $limit ORDER BY ADVER ASC";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $data = [];
        $recordTotal = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ROWNUM'] = utf8_encode(trim($row['ROWNUM']));
            $row['NUMORD'] = utf8_encode(trim($row['NUMORD']));
            $row['NUMREQ'] = utf8_encode(trim($row['NUMREQ']));
            $row['FECREQ'] = utf8_encode(trim($row['FECREQ']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
            $row['PROVE1'] = utf8_encode(trim($row['PROVE1']));
            $row['PROVE2'] = utf8_encode(trim($row['PROVE2']));
            $row['ENTREG'] = utf8_encode(trim($row['ENTREG']));
            $row['RECIBI'] = utf8_encode(trim($row['RECIBI']));
            $row['IMAGEN'] = utf8_encode(trim($row['IMAGEN']));
            $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
            $row['ESREPE'] = utf8_encode(trim($row['ESREPE']));
            $row['FECGRA'] = utf8_encode(trim($row['FECGRA']));
            $row['HORGRA'] = utf8_encode(trim($row['HORGRA']));
            $row['USUREC'] = utf8_encode(trim($row['USUREC']));
            $row['FECREC'] = utf8_encode(trim($row['FECREC']));
            $row['HORREC'] = utf8_encode(trim($row['HORREC']));
            $row['TOTALROWS'] = utf8_encode(trim($row['TOTALROWS']));
            $row['ADVER'] = utf8_encode(trim($row['ADVER']));
            $recordTotal = $row['TOTALROWS'];
            $data[] = $row;
        }
        $results = array(
            "column" => $columns,
            "draw" => $draw,
            "recordsTotal" => $recordTotal,
            "recordsFiltered" => $recordTotal,
            "data" => $data,
            "where" => $where,
            "sql" => $sql
        );
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return $results;
    }
    private function Find(string $numreq, string $fecgra, string $horgra): array
    {
        $sql = "SELECT NUMREQ,NUMORD, FECREQ, DESCRP,PROVE1,PROVE2, ENTREG,RECIBI,USUREC,
        IMAGEN,ESTADO,ESREPE,FECGRA,HORGRA FROM LBPRDDAT/LO2350
        WHERE NUMREQ='$numreq' AND FECGRA='$fecgra' AND HORGRA='$horgra'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['NUMREQ'] = utf8_encode(trim($row['NUMREQ']));
            $row['NUMORD'] = utf8_encode(trim($row['NUMORD']));
            $row['FECREQ'] = utf8_encode(trim($row['FECREQ']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
            $row['PROVE1'] = utf8_encode(trim($row['PROVE1']));
            $row['PROVE2'] = utf8_encode(trim($row['PROVE2']));
            $row['ENTREG'] = utf8_encode(trim($row['ENTREG']));
            $row['RECIBI'] = utf8_encode(trim($row['RECIBI']));
            $row['USUREC'] = utf8_encode(trim($row['USUREC']));
            $row['IMAGEN'] = utf8_encode(trim($row['IMAGEN']));
            $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
            $row['ESREPE'] = utf8_encode(trim($row['ESREPE']));
            $row['FECGRA'] = utf8_encode(trim($row['FECGRA']));
            $row['HORGRA'] = utf8_encode(trim($row['HORGRA']));

            $row['CIA'] = "";
            $row['DESCRP2'] = "";
            $row['VALOR'] = "";
            if ($row['ESREPE'] == 1) {
                $delimitadores = '/(\$\.)|(\$)|(L\.)/';
                $resultado = preg_split($delimitadores, $row['DESCRP'], -1, PREG_SPLIT_NO_EMPTY);
                $sqlRepe = "SELECT CODCIA, DESCRP, VALOR FROM LBPRDDAT/LO2411 where DESCRP LIKE '" . $resultado[0] . "%' FETCH FIRST 1 ROWS ONLY";
                $resultRepe = odbc_exec($this->db->getConnection(), $sqlRepe);
                while ($rowRepe = odbc_fetch_array($resultRepe)) {
                    $row['CIA'] = utf8_encode(trim($rowRepe['CODCIA']));
                    $row['DESCRP2'] = utf8_encode(trim($rowRepe['DESCRP']));
                    $row['VALOR'] = utf8_encode(trim($rowRepe['VALOR']));
                }
            }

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
    private function Check(string $numreq, string $fecgra, string $horgra, string $usua, string $fecha, string $hora): array
    {
        $sql = "UPDATE LBPRDDAT/LO2350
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
        } else {
            return ["code" => 200, "data" => "Documento marcado correctamente", "sql" => $sql];
        }
    }
    private function Delete(string $numreq, string $fecgra, string $horgra): array
    {
        $sql = "DELETE FROM LBPRDDAT/LO2350
        WHERE NUMREQ='$numreq' AND FECGRA='$fecgra' AND HORGRA='$horgra'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        if (!$result) {
            return ["code" => 500, "message" => "Error al eliminar el documento"];
        } else {
            return ["code" => 200, "data" => "Documento eliminado correctamente", "sql" => $sql];
        }
    }
}
function saveDoc($fileName, $base64Image, $destinationFolder, $fileExtension)
{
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
    $filePath = "/Documentos/Facturas/" . $fileName . "/" . $newFileName;

    if ($fileSaved !== false) {
        return $filePath;
    } else {
        return false;
    }
}

function formatDate($fecha)
{
    $fechaObj = DateTime::createFromFormat('d/m/Y', $fecha);
    return $fechaObj->format('Ymd');
}
?>