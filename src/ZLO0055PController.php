<?php
class ZLO0055PController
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
            case "Add":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->Add($data));
                break;
            case "Delete":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->Delete($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    public function list(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $sql = "SELECT CODCIA, TIPDES, CORELE FROM LBPRDDAT/LO0776 ORDER BY CORELE";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = rtrim(utf8_encode($row['CODCIA']));
            $row['TIPDES'] = rtrim(utf8_encode($row['TIPDES']));
            $row['CORELE'] = rtrim(utf8_encode($row['CORELE']));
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
    public function Add($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $tipo = $data['tipo'];
        $corele = $data['corele'];
        $sql = "INSERT INTO LBPRDDAT/LO0776 (CODCIA, TIPDES, CORELE) VALUES(1,'$tipo', '$corele')";
        $result = odbc_exec($this->db->getConnection(), $sql);
        return [
            "code" => 200,
            "message" => "Registro incluido con exito...",
        ];
    }
    public function Delete($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $tipo = $data['tipo'];
        $corele = $data['corele'];
        $sql = "DELETE FROM LBPRDDAT/LO0776 WHERE CODCIA = 1 AND TIPDES = '$tipo' AND CORELE = '$corele'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        return [
            "code" => 200,
            "message" => "Registro eliminado con exito...",
        ];
    }
}