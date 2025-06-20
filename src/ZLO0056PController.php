<?php
class ZLO0056PController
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
            case "Find":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->find($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function list($data): array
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
                ROW_NUMBER() OVER(ORDER BY CODCIA,ANOPRO DESC,MESPRO DESC,ORDEN DESC) AS ROWNUMBER,
                COUNT(*) OVER() AS TOTALROWS FROM (
                SELECT CODCIA,ANOPRO,MESPRO,
                NUMTRA,FECTRA,FECEN1,CODCL1,CODCL2,MAENO4,ESTADO,
                COALESCE(CODCL1||' '||CODCL2||' '||MAENO4,'') AS CLIENTE,
                (SUBSTRING(ANOPRO, 3, 2)||LPAD(MESPRO, 2, '0')||LPAD(NUMTRA, 5, '0')) AS ORDEN
                FROM LBPRDDAT/LO0775 AS T1
                LEFT JOIN LBPRDDAT / MAEA02 AS T2 ON T1.CODCL1 = T2.MAEC19
                AND T1.CODCL2 = T2.MAENU3) AS T
                $whereSearch) AS T
                WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit
                ORDER BY CODCIA,ANOPRO DESC,MESPRO DESC,ORDEN DESC";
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
    private function find($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $ano = $data['ano'];
        $mes = $data['mes'];
        $orden = $data['orden'];
        $numtra = intval(substr($orden,4,5));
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
}