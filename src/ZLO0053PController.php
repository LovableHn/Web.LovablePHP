<?php
class ZLO0053PController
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
        $anopro = $data['anopro'];
        $mespro = $data['mespro'];
        $tipo = $data['tipo'];

        $where = "";
        if ($tipo != "ALL") {
            $where = "AND TIPIMP='$tipo'";
        }
        $sql = "SELECT NUMTRA, FECTRA, TIPIMP,CODCL1, CODCL2, T2.MAENO4,
                DESCR1, DESCR2, DESCR3,(COSAIM+COSTIN+COSADE)*CANTID WCOS
                FROM
                LBPRDDAT/LO063701 AS T1
                LEFT JOIN LBPRDDAT/MAEA02 AS T2 ON T1.CODCL1 = T2.MAEC19 AND
                T1.CODCL2 = T2.MAENU3 WHERE ANOPRO=$anopro AND MESPRO=$mespro $where
                ORDER BY TIPIMP,CODCL1,CODCL2";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['NUMTRA'] = rtrim(utf8_encode($row['NUMTRA']));
            $row['FECTRA'] = rtrim(utf8_encode($row['FECTRA']));
            $row['TIPIMP'] = rtrim(utf8_encode($row['TIPIMP']));
            $row['CODCL1'] = rtrim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = rtrim(utf8_encode($row['CODCL2']));
            $row['MAENO4'] = rtrim(utf8_encode($row['MAENO4']));
            $row['DESCR1'] = rtrim(utf8_encode($row['DESCR1']));
            $row['DESCR2'] = rtrim(utf8_encode($row['DESCR2']));
            $row['DESCR3'] = rtrim(utf8_encode($row['DESCR3']));
            $row['DESCRLRG'] = $row['DESCR1'] . ' ' . $row['DESCR2'] . ' ' . $row['DESCR3'];
            $row['WCOS'] = rtrim(utf8_encode($row['WCOS']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
}