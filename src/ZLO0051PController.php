<?php
class ZLO0051PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request): void
    {
        switch ($request) {
            case "ListUsuarios":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->listUsuarios($data));
                break;
            case "List":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->list($data));
                break;
            case "Codigo":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->codigo($data));
                break;
            case "Tiendas":
                echo json_encode($this->listTiendas());
                break;
            case "Disabled":
                echo json_encode($this->disabled());
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    public function listUsuarios($data): array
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
    public function list($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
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
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $where = "";
        if (isset($data['search'])) {
            $search = $data['search'];
            if ($search != "") {
                $where = " AND NOMCIA LIKE '%$search%' OR ASUNTO LIKE '%$search%' OR USUGRA LIKE '%$search%' OR FECGRA LIKE '%$search%' OR HORGRA LIKE '%$search%' ";
            }
        }

        $currentPage = floor($start / $length) + 1;
        $offset = ($currentPage - 1) * $length;
        $limit = $length;

        $sql = "SELECT CODCIA,NOMCIA,CODIGO,USUAPL,ASUNTO,FECCOR,USUGRA,FECGRA,HORGRA,ESTADO,ROWNUMBER,TOTALROWS FROM(
                SELECT T1.CODCIA, CODIGO,USUAPL,ASUNTO,FECCOR, USUGRA, FECGRA, HORGRA, ESTADO,T2.NOMCIA,
                ROW_NUMBER() OVER(ORDER BY FECGRA DESC, HORGRA DESC) AS ROWNUMBER,
                COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO2452 AS T1
                INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA=T2.CODCIA
                GROUP BY T1.CODCIA, CODIGO,USUAPL,ASUNTO,FECCOR, USUGRA, FECGRA,HORGRA, ESTADO,T2.NOMCIA) AS T
                WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit $where";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['NOMCIA'] = trim(utf8_encode($row['NOMCIA']));
            $row['CODIGO'] = trim(utf8_encode($row['CODIGO']));
            $row['USUAPL'] = trim(utf8_encode($row['USUAPL']));
            $row['ASUNTO'] = trim(utf8_encode($row['ASUNTO']));
            $row['FECCOR'] = trim(utf8_encode($row['FECCOR']));
            $row['USUGRA'] = trim(utf8_encode($row['USUGRA']));
            $row['FECGRA'] = trim(utf8_encode($row['FECGRA']));
            $row['HORGRA'] = trim(utf8_encode($row['HORGRA']));
            $row['ESTADO'] = trim(utf8_encode($row['ESTADO']));
            $row['ROWNUMBER'] = trim(utf8_encode($row['ROWNUMBER']));
            $row['TOTALROWS'] = trim(utf8_encode($row['TOTALROWS']));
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
    public function codigo($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');
        $codcia = $data['codcia'];
        $usuapl = $data['usuapl'];
        $asunto = mb_convert_encoding(mb_strtolower($data['asunto'], 'UTF-8'), 'ISO-8859-1', 'UTF-8');
        $usugra = $data['usugra'];
        $fechaCor = $data['fecha'];
        //Generar código random de 6 digitos
        $codigo = rand(100000, 999999);
        $fecha = date('Ymd');
        $hora = date('His');

        $sql = "INSERT INTO LBPRDDAT/LO2452 (CODCIA, USUAPL, CODIGO, ASUNTO,FECCOR,USUGRA, FECGRA, HORGRA, ESTADO) 
        VALUES($codcia, '$usuapl', $codigo,'$asunto','$fechaCor','$usugra', $fecha,$hora, 'A')";
        $result = odbc_exec($this->db->getConnection(), $sql);
        if ($result) {
            return [
                "code" => 200,
                "message" => "Código generado correctamente...",
                "codigo" => $codigo
            ];
        } else {
            return [
                "code" => 500,
                "message" => "Error al guardar el registro. Verifique los parametros enviados..."
            ];
        }

    }
    public function listTiendas(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');

        $sql = "SELECT T1.CODCIA,T1.NOMCIA FROM LBPRDDAT/LO0705 AS T1
                INNER JOIN LBPRDDAT/GRUAR8 AS T2
                ON T1.CODCIA=T2.GRUC01
                INNER JOIN LBPRDDAT/LO0703 AS T3
                ON T1.CODCIA=T3.CODCIA
                WHERE T2.GRUC02=1 AND T3.CODIGO=1
                ORDER BY CODCIA";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['NOMCIA'] = trim(utf8_encode($row['NOMCIA']));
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
    public function c(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');
        $currentDate = date('Ymd');
        $currentTime = date('His');
        $sql = "SELECT CODCIA,CODIGO, FECGRA, HORGRA FROM LBPRDDAT/LO2452 WHERE ESTADO='A'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['CODIGO'] = trim(utf8_encode($row['CODIGO']));
            $row['FECGRA'] = trim(utf8_encode($row['FECGRA']));
            $row['HORGRA'] = trim(utf8_encode($row['HORGRA']));
            $currentDateTime = DateTime::createFromFormat('YmdHis', $currentDate . $currentTime);
            $recordDateTime = DateTime::createFromFormat('YmdHis', $row['FECGRA'] . str_pad($row['HORGRA'], 6, "0", STR_PAD_LEFT));
            if ($recordDateTime !== false) {
                $diferenciaSegundos = $currentDateTime->getTimestamp() - $recordDateTime->getTimestamp();
                $diferenciaMinutos = floor($diferenciaSegundos / 60);
                if ($diferenciaMinutos > 10) {
                    $sqlUpd = "UPDATE LBPRDDAT/LO2452 SET ESTADO=' ' WHERE CODCIA=" . $row['CODCIA'] . " AND CODIGO=" . $row['CODIGO'] . "";
                    odbc_exec($this->db->getConnection(), $sqlUpd);
                }
            }
        }
        return [
            "code" => 200
        ];
    }
    public function formatFecha($fechaStr)
    {
        if ($fechaStr === '0' || trim($fechaStr) === '') {
            return ' ';
        }
        $fechaStr = str_pad($fechaStr, 8, '0', STR_PAD_LEFT);
        $dia = substr($fechaStr, 0, 2);
        $mes = substr($fechaStr, 2, 2);
        $año = substr($fechaStr, 4, 4);
        return "$dia/$mes/$año";
    }
}