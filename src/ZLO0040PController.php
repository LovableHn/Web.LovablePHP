<?php
class ZLO0040PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request): void
    {
        switch ($request) {
            case "List1":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->list1($data));
                break;
            case "List2":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->list2($data));
                break;
            case "List3":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->list3($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function list1($data): array
    {
        $usuario = $data["usuario"];
        $anoFiltroActual = $data["anoFiltro"];
        $mesFiltroActual = $data["mesFiltro"];
        $codigo = $data["codigo"];
        $mesFiltroAnterior = $mesFiltroActual - 1;
        $anoFiltroComodin = $anoFiltroActual;
        if ($mesFiltroAnterior == 0) {
            $mesFiltroAnterior = 12;
            $anoFiltroComodin = $anoFiltroActual - 1;
        }
        $sqlCodigo = "";
        if ($codigo != 0) {
            $sqlCodigo = "WHERE T1.CODCIA = $codigo";
        }
        $sql = "SELECT T2.HIST06 ID,T3.ARCD07 GENERO,
                SUM(CASE WHEN T2.HISA73 = $anoFiltroActual AND T2.HISM50 = $mesFiltroActual THEN ROUND(((ROUND(T2.HIS074)*12) +ROUND((T2.HIS074 - ROUND(T2.HIS074)) * 100))) ELSE 0 END) AS MES1,
                SUM(CASE WHEN T2.HISA73 = $anoFiltroComodin AND T2.HISM50 = $mesFiltroAnterior THEN ROUND(((ROUND(T2.HIS074)*12) +ROUND((T2.HIS074 - ROUND(T2.HIS074)) * 100))) ELSE 0 END) AS MES2
                FROM (SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1 INNER JOIN LBPRDDAT/LO2334 AS T2
                ON T1.CODIGO = T2.CODIGO WHERE T1.CODIGO = 1 AND T2.USUARI = '$usuario') AS T1
                INNER JOIN LBPRDDAT/HISA7205 AS T2 ON T1.CODCIA = T2.HIS072
                INNER JOIN LBPRDDAT/ARCA08 AS T3 ON
                T2.HIST06 = T3.ARCTI2
                $sqlCodigo
                GROUP BY T2.HIST06,T3.ARCD07 ORDER BY T2.HIST06";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ID'] = rtrim(utf8_encode($row['ID']));
            $row['GENERO'] = rtrim(utf8_encode($row['GENERO']));
            $row['MES1'] = intval($row['MES1']);
            $row['MES2'] = intval($row['MES2']);
            $row['VARIA'] = $row['MES1'] - $row['MES2'];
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
    private function list2($data): array
    {
        $usuario = $data["usuario"];
        $anoFiltroActual = $data["anoFiltro"];
        $mesFiltroActual = $data["mesFiltro"];
        $anoFiltroAnterior = $anoFiltroActual - 1;
        $codigo = $data["codigo"];
        $sqlCodigo = "";
        if ($codigo != 0) {
            $sqlCodigo = "WHERE T1.CODCIA = $codigo";
        }
        $sql = "SELECT T2.HIST06 ID,T3.ARCD07 GENERO,
                SUM(CASE WHEN T2.HISA73 = $anoFiltroActual AND T2.HISM50 = $mesFiltroActual THEN ROUND(((ROUND(T2.HIS074)*12) +ROUND((T2.HIS074 - ROUND(T2.HIS074)) * 100))) ELSE 0 END) AS MES1,
                SUM(CASE WHEN T2.HISA73 = $anoFiltroAnterior AND T2.HISM50 = $mesFiltroActual THEN ROUND(((ROUND(T2.HIS074)*12) +ROUND((T2.HIS074 - ROUND(T2.HIS074)) * 100))) ELSE 0 END) AS MES2
                FROM (SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1 INNER JOIN LBPRDDAT/LO2334 AS T2
                ON T1.CODIGO = T2.CODIGO WHERE T1.CODIGO = 1 AND T2.USUARI = '$usuario') AS T1
                INNER JOIN LBPRDDAT/HISA7205 AS T2 ON T1.CODCIA = T2.HIS072
                INNER JOIN LBPRDDAT/ARCA08 AS T3 ON
                T2.HIST06 = T3.ARCTI2
                $sqlCodigo
                GROUP BY T2.HIST06,T3.ARCD07 ORDER BY T2.HIST06";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ID'] = rtrim(utf8_encode($row['ID']));
            $row['GENERO'] = rtrim(utf8_encode($row['GENERO']));
            $row['MES1'] = intval($row['MES1']);
            $row['MES2'] = intval($row['MES2']);
            $row['VARIA'] = $row['MES1'] - $row['MES2'];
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
    private function list3($data): array
    {
        $usuario = $data["usuario"];
        $anoFiltroActual = $data["anoFiltro"];
        $mesFiltroActual = $data["mesFiltro"];
        $anoFiltroAnterior = $anoFiltroActual - 1;
        $codigo = $data["codigo"];
        $sqlCodigo = "";
        if ($codigo != 0) {
            $sqlCodigo = "WHERE T1.CODCIA = $codigo";
        }
        $sql = "SELECT T2.HIST06 ID,T3.ARCD07 GENERO,
                SUM(CASE WHEN T2.HISA73 = $anoFiltroActual AND T2.HISM50 BETWEEN 1 AND $mesFiltroActual THEN ROUND(((ROUND(T2.HIS074)*12) +ROUND((T2.HIS074 - ROUND(T2.HIS074)) * 100))) ELSE 0 END) AS MES1,
                SUM(CASE WHEN T2.HISA73 = $anoFiltroAnterior AND T2.HISM50 BETWEEN 1 AND $mesFiltroActual THEN ROUND(((ROUND(T2.HIS074)*12) +ROUND((T2.HIS074 - ROUND(T2.HIS074)) * 100))) ELSE 0 END) AS MES2
                FROM (SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1 INNER JOIN LBPRDDAT/LO2334 AS T2
                ON T1.CODIGO = T2.CODIGO WHERE T1.CODIGO = 1 AND T2.USUARI = '$usuario') AS T1
                INNER JOIN LBPRDDAT/HISA7205 AS T2 ON T1.CODCIA = T2.HIS072
                INNER JOIN LBPRDDAT/ARCA08 AS T3 ON
                T2.HIST06 = T3.ARCTI2
                $sqlCodigo
                GROUP BY T2.HIST06,T3.ARCD07 ORDER BY T2.HIST06";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ID'] = rtrim(utf8_encode($row['ID']));
            $row['GENERO'] = rtrim(utf8_encode($row['GENERO']));
            $row['MES1'] = intval($row['MES1']);
            $row['MES2'] = intval($row['MES2']);
            $row['VARIA'] = $row['MES1'] - $row['MES2'];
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
    public function subcon3(float $campo): string
    {
        $valor1 = ROUND(trim(utf8_encode($campo)));
        if ($campo != 0) {
            $valor2 = (trim(utf8_encode($campo)) - $valor1) * 100;
            $unidades = ($valor1 * 12) + $valor2;
            return ($unidades == 0) ? 0 : $unidades;
        } else {
            return 0;
        }
    }
}
?>