<?php
class ZLO0052PController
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
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->list($data));
                break;
            case "ListOrdenes":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->listOrdenes($data));
                break;
            case "ListMaterial":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->listMaterial($data));
                break;
            case "FindOrder":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->findOrder($data));
                break;
            case "CostTinta":
                echo json_encode($this->costTinta());
                break;
            case "ListConsumo":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->listConsumo($data));
                break;
            case "FindConsumo":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->findConsumo($data));
                break;
            case "SaveConsumo":
                echo json_encode($this->saveConsumo($_POST));
                break;
            case "DeleteConsumo":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->delConsumo($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    public function list($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');
        $codcia = $data['codcia'];
        $sql = "SELECT T1.DETUSU AS CODUSU FROM LBPRDDAT/DETA16 AS T1 INNER JOIN
                LBPRDDAT/LO0433 AS T2 ON T1.DETUSU=T2.CODUSU WHERE DETC90=$codcia AND
                DETC91='VFA' AND DETPR1='VLO0019P' ORDER BY T1.DETUSU";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODUSU'] = trim(utf8_encode($row['CODUSU']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            return [
                "code" => 200,
                "data" => $arrayResult
            ];
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function listOrdenes($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $anopro = $data['anopro'];
        $mespro = $data['mespro'];
        date_default_timezone_set('America/Tegucigalpa');
        //Paginacion
        if (isset($data['draw'])) {
            $draw = intval($data['draw']);
        } else {
            $draw = 1;
        }
        if (isset($data['start'])) {
            $start = intval($data['start']);
        } else {
            $start = 1;
        }
        if (isset($data['length'])) {
            $length = intval($data['length']);
        } else {
            $length = 1;
        }
        $columns = [];
        if (isset($data['columns'])) {
            $columns = $data['columns'];
        }
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $currentPage = floor($start / $length) + 1;
        $offset = ($currentPage - 1) * $length;
        $limit = $length;

        $whereSearch = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty(trim($searchValue))) {
                if (!empty($whereSearch)) {
                    $whereSearch .= " AND ";
                } else {
                    $whereSearch = "WHERE ";
                }
                switch ($index) {
                    case 0:
                        $whereSearch .= " ORDEN LIKE '" . $searchValue . "%'";
                        break;
                    case 1:
                        $whereSearch .= " FECTRA='" . str_replace('-', '', $searchValue) . "'";
                        break;
                    case 2:
                        $whereSearch .= " FECEN1='" . str_replace('-', '', $searchValue) . "'";
                        break;
                    case 3:
                        $whereSearch .= " CLIENTE LIKE '%" . $searchValue . "%'";
                        break;
                }
            }
        }

        $sql = "SELECT CODCIA,ANOPRO,MESPRO,NUMTRA,FECTRA,FECEN1,CODCL1,CODCL2,MAENO4,CLIENTE,ORDEN,ESTADO,
                ROWNUMBER,TOTALROWS FROM (
                SELECT CODCIA,ANOPRO,MESPRO,NUMTRA,FECTRA,FECEN1,CODCL1,CODCL2,MAENO4,CLIENTE,ORDEN,ESTADO,
                ROW_NUMBER() OVER(ORDER BY CODCIA,ANOPRO,MESPRO,NUMTRA) AS ROWNUMBER,
                COUNT(*) OVER() AS TOTALROWS FROM (
                SELECT CODCIA,ANOPRO,MESPRO,
                NUMTRA,FECTRA,FECEN1,CODCL1,CODCL2,MAENO4,ESTADO,
                COALESCE(CODCL1||' '||CODCL2||' '||MAENO4,'') AS CLIENTE,
                (SUBSTRING(ANOPRO, 3, 2)||LPAD(MESPRO, 2, '0')||LPAD(NUMTRA, 5, '0')) AS ORDEN
                FROM LBPRDDAT/LO0775 AS T1
                LEFT JOIN LBPRDDAT / MAEA02 AS T2 ON T1.CODCL1 = T2.MAEC19
                AND T1.CODCL2 = T2.MAENU3) AS T
                $whereSearch) AS T
                WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['ANOPRO'] = trim(utf8_encode($row['ANOPRO']));
            $row['MESPRO'] = trim(utf8_encode($row['MESPRO']));
            $row['NUMTRA'] = trim(utf8_encode($row['NUMTRA']));
            $row['ORDEN'] = trim(utf8_encode($row['ORDEN']));
            $row['FECTRA'] = trim(utf8_encode($row['FECTRA']));
            $row['FECEN1'] = trim(utf8_encode($row['FECEN1']));
            $row['CODCL1'] = trim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = trim(utf8_encode($row['CODCL2']));
            $row['MAENO4'] = trim(utf8_encode($row['MAENO4']));
            $row['ESTADO'] = trim(utf8_encode($row['ESTADO']));
            $recordTotal = trim(utf8_encode($row['TOTALROWS']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "draw" => $draw,
                "recordsTotal" => $recordTotal,
                "recordsFiltered" => $recordTotal,
                "data" => $arrayResult
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function listMaterial($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');
        //Paginacion
        if (isset($data['draw'])) {
            $draw = intval($data['draw']);
        } else {
            $draw = 1;
        }
        if (isset($data['start'])) {
            $start = intval($data['start']);
        } else {
            $start = 1;
        }
        if (isset($data['length'])) {
            $length = intval($data['length']);
        } else {
            $length = 1;
        }
        $columns = [];
        if (isset($data['columns'])) {
            $columns = $data['columns'];
        }
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $anopro = $data['anopro'];
        $mespro = $data['mespro'];
        $currentPage = floor($start / $length) + 1;
        $offset = ($currentPage - 1) * $length;
        $limit = $length;

        $whereSearch = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty(trim($searchValue))) {
                switch ($index) {
                    case 0:
                        $whereSearch .= " AND TIPMAT LIKE '%" . $searchValue . "%'";
                        break;
                    case 1:
                        $whereSearch .= " AND NUMMAT LIKE '%" . $searchValue . "%'";
                        break;
                    case 2:
                        $whereSearch .= " AND MAED48 LIKE '%" . $searchValue . "%'";
                        break;
                    case 3:
                        $whereSearch .= " AND FECMAT LIKE '%" . str_replace('-', '', $searchValue) . "%'";
                        break;
                    case 4:
                        $whereSearch .= " AND PREPCU LIKE '%" . $searchValue . "%'";
                        break;
                    case 5:
                        $whereSearch .= " AND SALPCU LIKE '%" . $searchValue . "%'";
                        break;
                }
            }
        }

        $sql = "SELECT TIPMAT,NUMMAT,MAED48,FECMAT,PREPCU,SALPCU,ROWNUMBER,TOTALROWS
                FROM (SELECT T1.MAET01 TIPMAT,T1.MAESTO NUMMAT,T1.MAED48,
                COALESCE(FECMAT,0) AS FECMAT,
                COALESCE(PREPCU,0) AS PREPCU,
                COALESCE(SALPCU,0) AS SALPCU,
                ROW_NUMBER() OVER(ORDER BY T1.MAESTO) AS ROWNUMBER,
                COUNT(*) OVER() AS TOTALROWS
                FROM LBPRDDAT/MAEA09 AS T1
                LEFT JOIN LBPRDDAT/LO0636 AS T2
                ON T1.MAET01 = T2.TIPMAT AND T1.MAESTO = T2.NUMMAT
                AND T2.ANOPRO=$anopro AND T2.MESPRO=$mespro 
                WHERE T1.MAET01=38 $whereSearch
                ORDER BY T2.NUMMAT) AS T
                WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit";


        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['TIPMAT'] = trim(utf8_encode($row['TIPMAT']));
            $row['NUMMAT'] = trim(utf8_encode($row['NUMMAT']));
            $row['MAED48'] = trim(utf8_encode($row['MAED48']));
            $row['FECMAT'] = trim(utf8_encode($row['FECMAT']));
            $row['PREPCU'] = trim(utf8_encode($row['PREPCU']));
            $row['SALPCU'] = trim(utf8_encode($row['SALPCU']));
            $row['ROWNUMBER'] = trim(utf8_encode($row['ROWNUMBER']));
            $recordTotal = trim(utf8_encode($row['TOTALROWS']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "draw" => $draw,
                "recordsTotal" => $recordTotal,
                "recordsFiltered" => $recordTotal,
                "data" => $arrayResult
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function findOrder($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $ano = $data['ano'];
        $mes = $data['mes'];
        $numtra = $data['numtra'];
        $sql = "SELECT T1.CODCIA, T1.ANOPRO, T1.MESPRO, T1.NUMTRA, T1.FECTRA, T1.FECEN1, T1.TIPIMP,
                T1.CODCL1, T1.CODCL2, T1.TIPMAT, T1.CODPAI, T1.CODCIU, T1.ORIEVH, T1.ANCVIS, T1.LARVIS,
                T1.ANCMAR, T1.LARMAR, T1.CANTID, T1.PATHFO, T1.DESCR1, T1.DESCR2, T1.DESCR3, T1.USUGRA,
                T1.FECGRA, T1.HORGRA, T1.ESTADO, T1.USUAUT, T1.FECAUT, T1.HORAUT, T1.FECENT, T1.HORENT,
                COALESCE(T2.MAENO4,'') MAENO4,COALESCE(T2.MAE003,'') MAE003,COALESCE(T3.CIUDAD,'') CIUDAD,COALESCE(T4.CIUDES,'') CIUDES,
                COALESCE(T1.CODCL1||' '||T1.CODCL2||' '||T2.MAENO4,'') AS CLIENTE,
                (SUBSTRING(T1.ANOPRO, 3, 2)||LPAD(T1.MESPRO, 2, '0')||LPAD(T1.NUMTRA, 5, '0')) AS ORDEN,
                COALESCE(T1.TIPMAT||' '||T5.DESTIP,'') DESTIP
                FROM LBPRDDAT/LO0775 AS T1 LEFT JOIN LBPRDDAT/MAEA02 AS T2
                ON T2.MAEC19 = T1.CODCL1 AND T2.MAENU3 = T1.CODCL2
                LEFT JOIN LBPRDDAT/LO1547 AS T3 ON T2.MAEC19 = T3.CODTIP AND T2.MAENU3 = T3.CODCLI
                LEFT JOIN LBPRDDAT/CIUARC AS T4 ON T2.MAE003 = T4.CIUCO1 AND T3.CIUDAD = T4.CIUCOD
                LEFT JOIN LBPRDDAT/LO0778 AS T5 ON T1.TIPMAT = T5.CODTIP
                WHERE T1.ANOPRO=$ano AND T1.MESPRO=$mes AND T1.NUMTRA=$numtra";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ORDEN'] = trim(utf8_encode($row['ORDEN']));
            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['ANOPRO'] = trim(utf8_encode($row['ANOPRO']));
            $row['MESPRO'] = trim(utf8_encode($row['MESPRO']));
            $row['NUMTRA'] = trim(utf8_encode($row['NUMTRA']));
            $row['FECTRA'] = trim(utf8_encode($row['FECTRA']));
            $row['FECEN1'] = trim(utf8_encode($row['FECEN1']));
            $row['TIPIMP'] = trim(utf8_encode($row['TIPIMP']));
            $row['CODCL1'] = trim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = trim(utf8_encode($row['CODCL2']));
            $row['MAENO4'] = trim(utf8_encode($row['MAENO4']));
            $row['CLIENTE'] = trim(utf8_encode($row['CLIENTE']));
            $row['MAE003'] = trim(utf8_encode($row['MAE003']));
            $row['CIUDAD'] = trim(utf8_encode($row['CIUDAD']));
            $row['CIUDES'] = trim(utf8_encode($row['CIUDES']));
            $row['TIPMAT'] = trim(utf8_encode($row['TIPMAT']));
            $row['MATERIAL'] = trim(utf8_encode($row['DESTIP']));
            $row['CODPAI'] = trim(utf8_encode($row['CODPAI']));
            $row['CODCIU'] = trim(utf8_encode($row['CODCIU']));
            $row['ORIEVH'] = trim(utf8_encode($row['ORIEVH']));
            $row['ANCVIS'] = trim(utf8_encode($row['ANCVIS']));
            $row['LARVIS'] = trim(utf8_encode($row['LARVIS']));
            $row['ANCMAR'] = trim(utf8_encode($row['ANCMAR']));
            $row['LARMAR'] = trim(utf8_encode($row['LARMAR']));
            $row['CANTID'] = trim(utf8_encode($row['CANTID']));
            $row['PATHFO'] = trim(utf8_encode($row['PATHFO']));
            if (substr($row['PATHFO'], 0, 1) !== '/') {
                $row['PATHFO'] = '';
            }
            $row['DESCR1'] = trim(utf8_encode($row['DESCR1']));
            $row['DESCR2'] = trim(utf8_encode($row['DESCR2']));
            $row['DESCR3'] = trim(utf8_encode($row['DESCR3']));
            $row['DESCRLRG'] = $row['DESCR1'] . ' ' . $row['DESCR2'] . ' ' . $row['DESCR3'];
            $row['USUGRA'] = trim(utf8_encode($row['USUGRA']));
            $row['FECGRA'] = trim(utf8_encode($row['FECGRA']));
            $row['HORGRA'] = trim(utf8_encode($row['HORGRA']));
            $row['ESTADO'] = trim(utf8_encode($row['ESTADO']));
            $row['USUAUT'] = trim(utf8_encode($row['USUAUT']));
            $row['FECAUT'] = trim(utf8_encode($row['FECAUT']));
            $row['HORAUT'] = trim(utf8_encode($row['HORAUT']));
            $row['FECENT'] = trim(utf8_encode($row['FECENT']));
            $row['HORENT'] = trim(utf8_encode($row['HORENT']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function costTinta(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $sqlTinta = "SELECT PCULIT, COSTOT FROM LBPRDDAT/LO0638";
        $resultTinta = odbc_exec($this->db->getConnection(), $sqlTinta);
        $arrayResult = [];
        $i = 0;
        while ($rowTinta = odbc_fetch_array($resultTinta)) {
            $rowTinta['PCULIT'] = trim(utf8_encode($rowTinta['PCULIT']));
            $rowTinta['COSTOT'] = trim(utf8_encode($rowTinta['COSTOT']));
            $arrayResult[$i] = $rowTinta;
            $i++;
        }
        if (count($arrayResult) != 0) {
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function listConsumo($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $anopro = $data['anopro'];
        $mespro = $data['mespro'];
        date_default_timezone_set('America/Tegucigalpa');
        //Paginacion
        if (isset($data['draw'])) {
            $draw = intval($data['draw']);
        } else {
            $draw = 1;
        }
        if (isset($data['start'])) {
            $start = intval($data['start']);
        } else {
            $start = 1;
        }
        if (isset($data['length'])) {
            $length = intval($data['length']);
        } else {
            $length = 1;
        }
        $columns = [];
        if (isset($data['columns'])) {
            $columns = $data['columns'];
        }
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $currentPage = floor($start / $length) + 1;
        $offset = ($currentPage - 1) * $length;
        $limit = $length;

        $whereSearch = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty(trim($searchValue))) {
                switch ($index) {
                    case 0:
                        $whereSearch .= "AND NUMTRA LIKE '" . $searchValue . "%'";
                        break;
                    case 1:
                        $whereSearch .= "AND MAENO4 LIKE '%" . $searchValue . "%'";
                        break;
                    case 2:
                        $whereSearch .= "AND PCUAIM LIKE '%" . $searchValue . "%'";
                        break;
                    case 3:
                        $whereSearch .= "AND COSAIM LIKE '%" . $searchValue . "%'";
                        break;
                }
            }
        }

        $sql = "SELECT ANOPRO,MESPRO,NUMTRA,CODCL1, CODCL2,MAENO4,CLIENTE,PCUAIM,COSAIM,NUMORD,ROWNUMBER,TOTALROWS FROM(
                SELECT ANOPRO,MESPRO,NUMTRA, CODCL1, CODCL2,MAENO4, CODCL1||' '||CODCL2||' '||MAENO4 AS CLIENTE,                                                           
                PCUAIM, COSAIM,NUMORD,
                ROW_NUMBER() OVER(ORDER BY ANOPRO,MESPRO,NUMTRA) AS ROWNUMBER,
                COUNT(*) OVER() AS TOTALROWS 
                FROM LBPRDDAT/LO0637 AS T1                         
                INNER JOIN LBPRDDAT/MAEA02 AS T2                                  
                ON T1.CODCL1=T2.MAEC19 AND T1.CODCL2=T2.MAENU3                    
                WHERE ANOPRO=$anopro AND MESPRO=$mespro AND ESTADO=' ' $whereSearch
                GROUP BY ANOPRO,MESPRO,NUMTRA, CODCL1, CODCL2,MAENO4,PCUAIM, COSAIM,NUMORD) AS T
                WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ANOPRO'] = trim(utf8_encode($row['ANOPRO']));
            $row['MESPRO'] = trim(utf8_encode($row['MESPRO']));
            $row['NUMTRA'] = trim(utf8_encode($row['NUMTRA']));
            $row['CODCL1'] = trim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = trim(utf8_encode($row['CODCL2']));
            $row['MAENO4'] = trim(utf8_encode($row['MAENO4']));
            $row['CLIENTE'] = trim(utf8_encode($row['CLIENTE']));
            $row['PCUAIM'] = trim(utf8_encode($row['PCUAIM']));
            $row['COSAIM'] = trim(utf8_encode($row['COSAIM']));
            $row['NUMORD'] = trim(utf8_encode($row['NUMORD']));
            $recordTotal = trim(utf8_encode($row['TOTALROWS']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "draw" => $draw,
                "recordsTotal" => $recordTotal,
                "recordsFiltered" => $recordTotal,
                "data" => $arrayResult
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function findConsumo($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $anopro = $data['anopro'];
        $mespro = $data['mespro'];
        $numtra = $data['numtra'];
        $where1 = "";
        if ($numtra != "") {
            $where1 = " AND NUMTRA='$numtra'";
        }
        $orden = $data['orden'];
        $where2 = "";
        if ($orden != "") {
            $where2 = " AND NUMORD='$orden'";
        }
        $sql = "SELECT T1.CODCIA, T1.ANOPRO, T1.MESPRO, T1.NUMTRA, T1.FECTRA, T1.NUMORD, T1.TIPIMP,T1.CODCL1, T1.CODCL2, T1.CODPAI, T1.CODCIU, 
        COALESCE(T2.MAENO4,'') MAENO4,COALESCE(T2.MAE003,'') MAE003,
        T1.CANTID, T1.TIPMAT, T1.NUMMAT,T1A.MAED48, T1.NUMMAT||' '||T1A.MAED48 MATERIAL, 
        COALESCE(T3.CIUDAD,'') CIUDAD,COALESCE(T4.CIUDES,'') CIUDES,
        COALESCE(T1.CODCL1||' '||T1.CODCL2||' '||T2.MAENO4,'') AS CLIENTE, T1.FECMAT,
        T1.ANCAIM, T1.LARAIM, T1.PCUAIM, T1.PPCAIM, T1.COSAIM, T1.COSTIN, T1.ANCASO, T1.LARASO,
        T1.PCUASO, T1.PPCASO, T1.COSASO, T1.ANCADE, T1.LARADE, T1.PCUADE, T1.PPCADE, T1.COSADE,T1.PATHFO,
        T1.DESCR1, T1.DESCR2, T1.DESCR3, T1.FECGRA, T1.HORGRA, T1.USUGRA, T1.ESTADO FROM
        LBPRDDAT/LO0637 AS T1
        LEFT JOIN LBPRDDAT/MAEA09 AS T1A ON T1.TIPMAT = T1A.MAET01 AND T1.NUMMAT = T1A.MAESTO
        LEFT JOIN LBPRDDAT/MAEA02 AS T2 ON T2.MAEC19 = T1.CODCL1 AND T2.MAENU3 = T1.CODCL2
        LEFT JOIN LBPRDDAT/LO1547 AS T3 ON T2.MAEC19 = T3.CODTIP AND T2.MAENU3 = T3.CODCLI
        LEFT JOIN LBPRDDAT/CIUARC AS T4 ON T2.MAE003 = T4.CIUCO1 AND T3.CIUDAD = T4.CIUCOD
        WHERE ANOPRO=$anopro AND MESPRO=$mespro $where1 $where2";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {

            $row['MAENO4'] = trim(utf8_encode($row['MAENO4']));
            $row['MAE003'] = trim(utf8_encode($row['MAE003']));
            $row['CIUDAD'] = trim(utf8_encode($row['CIUDAD']));
            $row['CIUDES'] = trim(utf8_encode($row['CIUDES']));

            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['ANOPRO'] = trim(utf8_encode($row['ANOPRO']));
            $row['MESPRO'] = trim(utf8_encode($row['MESPRO']));
            $row['NUMTRA'] = trim(utf8_encode($row['NUMTRA']));
            $row['FECTRA'] = trim(utf8_encode($row['FECTRA']));
            $row['NUMORD'] = trim(utf8_encode($row['NUMORD']));
            $row['TIPIMP'] = trim(utf8_encode($row['TIPIMP']));
            $row['CODCL1'] = trim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = trim(utf8_encode($row['CODCL2']));
            $row['CODPAI'] = trim(utf8_encode($row['CODPAI']));
            $row['CODCIU'] = trim(utf8_encode($row['CODCIU']));
            $row['CANTID'] = trim(utf8_encode($row['CANTID']));
            $row['TIPMAT'] = trim(utf8_encode($row['TIPMAT']));
            $row['NUMMAT'] = trim(utf8_encode($row['NUMMAT']));
            $row['MAED48'] = trim(utf8_encode($row['MAED48']));
            $row['MATERIAL'] = trim(utf8_encode($row['MATERIAL']));
            $row['FECMAT'] = trim(utf8_encode($row['FECMAT']));
            $row['ANCAIM'] = trim(utf8_encode($row['ANCAIM']));
            $row['LARAIM'] = trim(utf8_encode($row['LARAIM']));
            $row['PCUAIM'] = trim(utf8_encode($row['PCUAIM']));
            $row['PPCAIM'] = trim(utf8_encode($row['PPCAIM']));
            $row['COSAIM'] = trim(utf8_encode($row['COSAIM']));
            $row['COSTIN'] = trim(utf8_encode($row['COSTIN']));
            $row['ANCASO'] = trim(utf8_encode($row['ANCASO']));
            $row['LARASO'] = trim(utf8_encode($row['LARASO']));
            $row['PCUASO'] = trim(utf8_encode($row['PCUASO']));
            $row['PPCASO'] = trim(utf8_encode($row['PPCASO']));
            $row['COSASO'] = trim(utf8_encode($row['COSASO']));
            $row['ANCADE'] = trim(utf8_encode($row['ANCADE']));
            $row['LARADE'] = trim(utf8_encode($row['LARADE']));
            $row['PCUADE'] = trim(utf8_encode($row['PCUADE']));
            $row['PPCADE'] = trim(utf8_encode($row['PPCADE']));
            $row['COSADE'] = trim(utf8_encode($row['COSADE']));
            $row['PATHFO'] = trim(utf8_encode($row['PATHFO']));
            $row['DESCR1'] = trim(utf8_encode($row['DESCR1']));
            $row['DESCR2'] = trim(utf8_encode($row['DESCR2']));
            $row['DESCR3'] = trim(utf8_encode($row['DESCR3']));
            $row['DESCRLRG'] = $row['DESCR1'] . ' ' . $row['DESCR2'] . ' ' . $row['DESCR3'];
            $row['FECGRA'] = trim(utf8_encode($row['FECGRA']));
            $row['HORGRA'] = trim(utf8_encode($row['HORGRA']));
            $row['USUGRA'] = trim(utf8_encode($row['USUGRA']));
            $row['ESTADO'] = trim(utf8_encode($row['ESTADO']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function saveConsumo($formData): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $anopro = $_POST['anopro'];
        $mespro = $_POST['mespro'];
        $numtra = isset($_POST['numtra']) ? ($_POST['numtra'] != "") ? $_POST['numtra'] : 0 : 0;
        $orden = isset($_POST['orden']) ? $_POST['orden'] != "" ? $_POST['orden'] : 0 : 0;
        $fectra = isset($_POST['fectra']) ? str_replace('-', '', $_POST['fectra']) : 0;
        $tipimp = isset($_POST['tipimp']) ? $_POST['tipimp'] : 0;
        $codcli = isset($_POST['codcli']) ? $_POST['codcli'] : '0-0';
        $ciudad = isset($_POST['ciudad']) ? $_POST['ciudad'] : '0-0';
        $material = isset($_POST['material']) ? $_POST['material'] : 0;
        $cantidad = isset($_POST['cantidad']) ? floatval($_POST['cantidad']) : 0;
        $descrp = isset($_POST['descrp']) ? mb_convert_encoding(mb_strtolower($_POST['descrp'], 'UTF-8'), 'ISO-8859-1', 'UTF-8') : '';
        $arDesAncho1 = isset($_POST['arDesAncho1']) ? floatval($_POST['arDesAncho1']) : 0;
        $arDesLargo1 = isset($_POST['arDesLargo1']) ? floatval($_POST['arDesLargo1']) : 0;
        $cosMaterial = isset($_POST['cosMaterial']) ? floatval($_POST['cosMaterial']) : 0;
        $cosImpresion1 = isset($_POST['cosImpresion1']) ? floatval($_POST['cosImpresion1']) : 0;
        $cosTinta = isset($_POST['cosTinta']) ? floatval($_POST['cosTinta']) : 0;
        $cosSobrante1 = isset($_POST['cosSobrante1']) ? floatval($_POST['cosSobrante1']) : 0;
        $cosTotSobrante1 = isset($_POST['cosTotSobrante1']) ? floatval($_POST['cosTotSobrante1']) : 0;
        $cosDesperdicio1 = isset($_POST['cosDesperdicio1']) ? floatval($_POST['cosDesperdicio1']) : 0;
        $cosTotDesperdicio1 = isset($_POST['cosTotDesperdicio1']) ? floatval($_POST['cosTotDesperdicio1']) : 0;
        $cosTotGeneral1 = isset($_POST['cosTotGeneral1']) ? floatval($_POST['cosTotGeneral1']) : 0;
        $usugra = isset($_POST['usugra']) ? $_POST['usugra'] : '';
        $fecgra = date('Ymd');
        $horgra = date('His');
        $fecmat = "0";
        $sqlMat = "SELECT FECMAT FROM LBPRDDAT/LO0636 WHERE                        
                    CODCIA=1 AND ANOPRO=$anopro AND MESPRO=$mespro AND TIPMAT=38 AND NUMMAT=$material
                    FETCH FIRST 1 ROWS ONLY";
        $resultMat = odbc_exec($this->db->getConnection(), $sqlMat);
        while ($rowMat = odbc_fetch_array($resultMat)) {
            $fecmat = $rowMat['FECMAT'];
        }

        $arImAncho = "";
        $arImLargo = "";
        $arSoAncho = "";
        $arSoLargo = "";
        $cosTotImpresion = "";
        if (isset($_POST['arImAncho1'])) {
            $arImAncho = floatval($_POST['arImAncho1']);
        } else if (isset($_POST['arImAncho2'])) {
            $arImAncho = floatval($_POST['arImAncho2']);
        } else {
            $arImAncho = 0;
        }
        if (isset($_POST['arImLargo1'])) {
            $arImLargo = floatval($_POST['arImLargo1']);
        } else if (isset($_POST['arImLargo2'])) {
            $arImLargo = floatval($_POST['arImLargo2']);
        } else {
            $arImLargo = 0;
        }
        if (isset($_POST['cosTotImpresion1'])) {
            $cosTotImpresion = floatval($_POST['cosTotImpresion1']);
        } else if (isset($_POST['cosTotImpresion2'])) {
            $cosTotImpresion = floatval($_POST['cosTotImpresion2']);
        } else {
            $cosTotImpresion = 0;
        }

        if (isset($_POST['arSoAncho1'])) {
            $arSoAncho = floatval($_POST['arSoAncho1']);
        } else if (isset($_POST['arSoAncho2'])) {
            $arSoAncho = floatval($_POST['arSoAncho2']);
        } else {
            $arSoAncho = 0;
        }
        if (isset($_POST['arSoLargo1'])) {
            $arSoLargo = floatval($_POST['arSoLargo1']);
        } else if (isset($_POST['arSoLargo2'])) {
            $arSoLargo = floatval($_POST['arSoLargo2']);
        } else {
            $arSoLargo = 0;
        }
        $id = 0;
        $sqlFind = "SELECT CODCIA,ANOPRO,MESPRO,COALESCE(MAX(NUMTRA),1) AS NUMTRA
                FROM LBPRDDAT/LO0637
                WHERE CODCIA=1 AND ANOPRO=$anopro AND MESPRO=$mespro
                GROUP BY CODCIA,ANOPRO,MESPRO";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        while ($row = odbc_fetch_array($resultFind)) {
            $id = intval($row['NUMTRA']);
        }
        $id++;
        $nameFile = "" . substr($anopro, 2, 2) . "" . str_pad($mespro, 2, '0', STR_PAD_LEFT) . "" . str_pad($id, 5, '0', STR_PAD_LEFT) . "";
        $imagePath = "";
        if (isset($_FILES['imagen'])) {
            $file = $_FILES['imagen'];
            $uploadDirectory = 'E:\\Documentos\\Consumos\\';
            $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFileName = $nameFile . '.' . $fileExtension;
            $uploadPath = $uploadDirectory . $newFileName;
            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $imagePath = '/Documentos/Consumos/' . $newFileName;
            }
        }


        //DIVIDIENDO EL CLIENTE
        $codcl1 = $codcli == '' ? 0 : explode('-', $codcli)[0];
        $codcl2 = $codcli == '' ? 0 : explode('-', $codcli)[1];
        //DIVIDIENDO LA CIUDAD
        $codpai = $ciudad == '' ? 0 : explode('-', $ciudad)[0];
        $codciu = $ciudad == '' ? 0 : explode('-', $ciudad)[1];
        //DIVIDIENDO LA DESCRIPCION
        $desc1 = '';
        $desc2 = '';
        $desc3 = '';

        if (strlen($descrp) <= 99) {
            $desc1 = $descrp;
        } elseif (strlen($descrp) <= 198) {
            $desc1 = substr($descrp, 0, 99);
            $desc2 = substr($descrp, 99, 99);
        } else {
            $desc1 = substr($descrp, 0, 99);
            $desc2 = substr($descrp, 99, 99);
            $desc3 = substr($descrp, 198, 99);
        }

        $sqlFind = "SELECT COUNT(*) AS COUN FROM LBPRDDAT/LO0637 WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        $counter = 0;
        while ($rowFind = odbc_fetch_array($resultFind)) {
            $counter = $rowFind['COUN'];
        }
        $sql = "";
        if ($counter == 0) {
            //ID
            $sqlId = "SELECT  MAX(NUMTRA) AS NUMTRA FROM LBPRDDAT/LO0637 WHERE ANOPRO=$anopro AND MESPRO=$mespro";
            $resultId = odbc_exec($this->db->getConnection(), $sqlId);
            $newNumtra = 0;
            while ($rowId = odbc_fetch_array($resultId)) {
                $newNumtra = $rowId['NUMTRA'] + 1;
            }
            $sql = "INSERT INTO LBPRDDAT/LO0637 (CODCIA, ANOPRO, MESPRO, NUMTRA,     
                    FECTRA, NUMORD, TIPIMP, CODCL1, CODCL2, CODPAI, CODCIU, CANTID,  
                    TIPMAT, NUMMAT, FECMAT, ANCAIM, LARAIM, PCUAIM, PPCAIM, COSAIM,  
                    COSTIN, ANCASO, LARASO, PCUASO, PPCASO, COSASO, ANCADE, LARADE,  
                    PCUADE, PPCADE, COSADE,PATHFO, DESCR1, DESCR2, DESCR3, FECGRA, HORGRA,  
                    USUGRA, ESTADO) VALUES(1, $anopro, $mespro, $newNumtra , $fectra, $orden, '$tipimp', $codcl1, $codcl2, $codpai, $codciu, $cantidad,
                    38, $material, $fecmat, $arImAncho, $arImLargo, $cosImpresion1, $cosMaterial, $cosTotImpresion,
                    $cosTinta, $arSoAncho, $arSoLargo, $cosSobrante1, $cosMaterial, $cosTotSobrante1,
                    $arDesAncho1, $arDesLargo1,$cosDesperdicio1,$cosMaterial,$cosTotDesperdicio1,'$imagePath','$desc1', '$desc2', '$desc3', $fecgra, $horgra, '$usugra', '')";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $numtra = $newNumtra;
        } else {
            $sql = "UPDATE LBPRDDAT/LO0637 SET FECTRA=$fectra, NUMORD=$orden, TIPIMP='$tipimp', CODCL1=$codcl1, CODCL2=$codcl2, CODPAI=$codpai, CODCIU=$codciu, CANTID=$cantidad,
            TIPMAT=38, NUMMAT=$material, FECMAT=$fecmat, ANCAIM=$arImAncho, LARAIM=$arImLargo, PCUAIM=$cosImpresion1, PPCAIM=$cosMaterial, COSAIM=$cosTotImpresion,
            COSTIN=$cosTinta, ANCASO=$arSoAncho, LARASO=$arSoLargo, PCUASO=$cosSobrante1, PPCASO=$cosMaterial, COSASO=$cosTotSobrante1,
            ANCADE=$arDesAncho1, LARADE=$arDesLargo1, PCUADE=$cosDesperdicio1, PPCADE=$cosMaterial, COSADE=$cosTotDesperdicio1,
            DESCR1='$desc1', DESCR2='$desc2', DESCR3='$desc3', FECGRA=$fecgra, HORGRA=$horgra, USUGRA='$usugra', ESTADO='' WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra";
            $result = odbc_exec($this->db->getConnection(), $sql);
        }
        if ($cosImpresion1 != 0) {
            $sqlFind = "SELECT COUNT(*) AS COUN FROM LBPRDDAT/LO0635 WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra AND CODIGO='SI'";
            $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
            $counter = 0;
            while ($rowFind = odbc_fetch_array($resultFind)) {
                $counter = $rowFind['COUN'];
            }
            if ($counter == 0) {
                $sqlDet1 = "INSERT INTO LBPRDDAT/LO0635 (CODCIA, ANOPRO, MESPRO, CODIGO,     
                NUMTRA, FECTRA, TIPMAT, NUMMAT, FECMAT, ANCHO, LARGO, PREUNI,    
                PIECUA, PREPCU, MOTIVO, CODPR1, CODPR2, FECGRA, HORGRA, USUGRA,  
                ESTADO) VALUES(1, $anopro, $mespro, 'SI', $numtra, $fectra, 38, $material,   
                $fecmat, $arImAncho, $arImLargo,0, $cosImpresion1, $cosMaterial, '', $codcl1, $codcl2, $fecgra, $horgra,
                '$usugra', '')";
            } else {
                $sqlDet1 = "UPDATE LBPRDDAT/LO0635 
                SET FECTRA=$fectra, TIPMAT=38, NUMMAT=$material, FECMAT=$fecmat, ANCHO=$arImAncho, 
                LARGO=$arImLargo, PREUNI=0, PIECUA=$cosImpresion1, PREPCU=$cosMaterial,
                MOTIVO='', CODPR1=$codcl1, CODPR2=$codcl2, FECGRA=$fecgra, HORGRA=$horgra, 
                USUGRA='$usugra', ESTADO='' 
                WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra AND CODIGO='SI'";
            }
            $resultDet1 = odbc_exec($this->db->getConnection(), $sqlDet1);
        }
        if ($cosTotDesperdicio1 != 0) {
            $sqlFind = "SELECT COUNT(*) AS COUN FROM LBPRDDAT/LO0635 WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra AND CODIGO='SD'";
            $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
            $counter = 0;
            while ($rowFind = odbc_fetch_array($resultFind)) {
                $counter = $rowFind['COUN'];
            }
            if ($counter == 0) {
                $sqlDet2 = "INSERT INTO LBPRDDAT/LO0635 (CODCIA, ANOPRO, MESPRO, CODIGO,     
                NUMTRA, FECTRA, TIPMAT, NUMMAT, FECMAT, ANCHO, LARGO, PREUNI,    
                PIECUA, PREPCU, MOTIVO, CODPR1, CODPR2, FECGRA, HORGRA, USUGRA,  
                ESTADO) VALUES(1, $anopro, $mespro, 'SD', $numtra, $fectra, 38, $material,   
                $fecmat, $arImAncho, $arImLargo,0, $cosTotDesperdicio1, $cosMaterial, '', $codcl1, $codcl2, $fecgra, $horgra,
                '$usugra', '')";
            } else {
                $sqlDet2 = "UPDATE LBPRDDAT/LO0635 
                SET FECTRA=$fectra, TIPMAT=38, NUMMAT=$material, FECMAT=$fecmat, ANCHO=$arImAncho, 
                LARGO=$arImLargo, PREUNI=0, PIECUA=$cosTotDesperdicio1, PREPCU=$cosMaterial,
                MOTIVO='', CODPR1=$codcl1, CODPR2=$codcl2, FECGRA=$fecgra, HORGRA=$horgra, 
                USUGRA='$usugra', ESTADO='' 
                WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra AND CODIGO='SD'";
            }
            $resultDet2 = odbc_exec($this->db->getConnection(), $sqlDet2);
        }
        if ($cosTotSobrante1 != 0) {
            $sqlFind = "SELECT COUNT(*) AS COUN FROM LBPRDDAT/LO0635 WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra AND CODIGO='SS'";
            $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
            $counter = 0;
            while ($rowFind = odbc_fetch_array($resultFind)) {
                $counter = $rowFind['COUN'];
            }
            if ($counter == 0) {
                $sqlDet3 = "INSERT INTO LBPRDDAT/LO0635 (CODCIA, ANOPRO, MESPRO, CODIGO,     
                NUMTRA, FECTRA, TIPMAT, NUMMAT, FECMAT, ANCHO, LARGO, PREUNI,    
                PIECUA, PREPCU, MOTIVO, CODPR1, CODPR2, FECGRA, HORGRA, USUGRA,  
                ESTADO) VALUES(1, $anopro, $mespro, 'SS', $numtra, $fectra, 38, $material,   
                $fecmat, $arImAncho, $arImLargo,0, $cosTotSobrante1, $cosMaterial, '', $codcl1, $codcl2, $fecgra, $horgra,
                '$usugra', '')";
            } else {
                $sqlDet3 = "UPDATE LBPRDDAT/LO0635 
                SET FECTRA=$fectra, TIPMAT=38, NUMMAT=$material, FECMAT=$fecmat, ANCHO=$arImAncho, 
                LARGO=$arImLargo, PREUNI=0, PIECUA=$cosTotSobrante1, PREPCU=$cosMaterial,
                MOTIVO='', CODPR1=$codcl1, CODPR2=$codcl2, FECGRA=$fecgra, HORGRA=$horgra, 
                USUGRA='$usugra', ESTADO='' 
                WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra AND CODIGO='SS'";
            }
            $resultDet3 = odbc_exec($this->db->getConnection(), $sqlDet3);
            $sqlFind = "SELECT COUNT(*) AS COUN FROM LBPRDDAT/LO0635 WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra AND CODIGO='ES'";
            $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
            $counter = 0;
            while ($rowFind = odbc_fetch_array($resultFind)) {
                $counter = $rowFind['COUN'];
            }
            if ($counter == 0) {
                $sqlDet4 = "INSERT INTO LBPRDDAT/LO0635 (CODCIA, ANOPRO, MESPRO, CODIGO,     
                NUMTRA, FECTRA, TIPMAT, NUMMAT, FECMAT, ANCHO, LARGO, PREUNI,    
                PIECUA, PREPCU, MOTIVO, CODPR1, CODPR2, FECGRA, HORGRA, USUGRA,  
                ESTADO) VALUES(1, $anopro, $mespro, 'ES', $numtra, $fectra, 38, $material,   
                $fecmat, $arImAncho, $arImLargo,0, $cosTotSobrante1, $cosMaterial, '', $codcl1, $codcl2, $fecgra, $horgra,
                '$usugra', '')";
            } else {
                $sqlDet4 = "UPDATE LBPRDDAT/LO0635 
                SET FECTRA=$fectra, TIPMAT=38, NUMMAT=$material, FECMAT=$fecmat, ANCHO=$arImAncho, 
                LARGO=$arImLargo, PREUNI=0, PIECUA=$cosTotSobrante1, PREPCU=$cosMaterial,
                MOTIVO='', CODPR1=$codcl1, CODPR2=$codcl2, FECGRA=$fecgra, HORGRA=$horgra, 
                USUGRA='$usugra', ESTADO='' 
                WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra AND CODIGO='ES'";
            }
            $resultDet4 = odbc_exec($this->db->getConnection(), $sqlDet4);
        }
        if ($orden != 0) {
            $ano = substr($orden, 0, 2);
            $mes = substr($orden, 2, 2);
            $num = intval(substr($orden, 4, 5));

            $sqlUpd = "UPDATE LBPRDDAT/LO0775
                       SET ESTADO='C'
                       WHERE ANOPRO=" . ("20" . $ano) . " AND MESPRO=" . $mes . " AND NUMTRA=" . $num . "";
            $resultUpd = odbc_exec($this->db->getConnection(), $sqlUpd);
        }
        if ($result) {
            return [
                "code" => 200,
                "message" => "Consumo guardado correctamente..."
            ];
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function delConsumo($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $anopro = $data['anopro'];
        $mespro = $data['mespro'];
        $numtra = $data['numtra'];
        $sql = "UPDATE LBPRDDAT/LO0637 SET ESTADO='A' WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra";
        $result = odbc_exec($this->db->getConnection(), $sql);
        if ($result) {
            return [
                "code" => 200,
                "message" => "Consumo eliminado correctamente..."
            ];
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
}