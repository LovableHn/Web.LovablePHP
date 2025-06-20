<?php
class ZLO0046PController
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
            case "ListAreas":
                echo json_encode($this->listAreas());
                break;
            case "ChangeOrder":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->changeOrder($data));
                break;
            case "AddArea":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->addArea($data));
                break;
            case "EditArea":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->editArea($data));
                break;
            case "DeleteArea":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->deleteArea($data));
                break;
            case "AddUser":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->addUser($data));
                break;
            case "EditUser":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->editUser($data));
                break;
            case "DelUser":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->deleteUser($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }

    private function listAreas(): array
    {
        $sql = "SELECT CODARE, DESCRP, CODSEC FROM LBPRDDAT/LO2433 ORDER BY CODSEC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODARE'] = rtrim(utf8_encode($row['CODARE']));
            $row['DESCRP'] = rtrim(utf8_encode($row['DESCRP']));
            $row['CODSEC'] = rtrim(utf8_encode($row['CODSEC']));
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
    private function changeOrder($data): array
    {
        $codare = $data["codare"];
        $codsec = $data["codsec"];
        $sql = "UPDATE LBPRDDAT/LO2433 SET CODSEC=$codsec WHERE CODARE=$codare";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "message" => "Orden actualizado correctamente"];
    }
    private function addArea($data): array
    {
        $descrp = mb_convert_encoding(mb_strtoupper($data["descrp"], 'UTF-8'), 'ISO-8859-1', 'UTF-8');
        $sqlCode = 'SELECT CODARE FROM LBPRDDAT/LO2433 ORDER BY CODARE DESC FETCH FIRST 1 ROWS ONLY';
        $result = odbc_exec($this->db->getConnection(), $sqlCode);
        $code = 0;
        while ($row = odbc_fetch_array($result)) {
            $code = $row['CODARE'];
        }
        $code++;
        $sqlCont = 'SELECT COUNT(*) AS CONT FROM LBPRDDAT/LO2433';
        $cont = 0;
        $result = odbc_exec($this->db->getConnection(), $sqlCont);
        while ($row = odbc_fetch_array($result)) {
            $cont = intval($row['CONT']) + 1;
        }
        $sql = "INSERT INTO LBPRDDAT/LO2433 (CODARE, DESCRP, CODSEC) VALUES ($code, '$descrp', $cont)";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "message" => "Area agregada correctamente"];

    }
    private function editArea($data): array
    {
        $codare = $data["codare"];
        $descrp = mb_convert_encoding(mb_strtoupper($data["descrp"], 'UTF-8'), 'ISO-8859-1', 'UTF-8');
        $sql = "UPDATE LBPRDDAT/LO2433 SET DESCRP='$descrp' WHERE CODARE=$codare";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "message" => "Area actualizada correctamente"];
    }
    private function deleteArea($data): array
    {
        $codare = $data["codare"];
        $sql = "DELETE FROM LBPRDDAT/LO2433 WHERE CODARE=$codare";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "message" => "Area eliminada correctamente"];
    }
    private function list($data): array
    {
        $codare = $data["codare"];
        if ($codare != 0) {
            $sql = "SELECT CODIGO, NOMBRE, PUESTO, CORREO, CODARE FROM LBPRDDAT/LO2434 WHERE CODARE=$codare";
        } else {
            $sql = "SELECT CODIGO, NOMBRE, PUESTO, CORREO, CODARE FROM LBPRDDAT/LO2434";
        }
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = $row['CODIGO']==0 ? "" : rtrim(utf8_encode($row['CODIGO']));
            $row['NOMBRE'] = rtrim(utf8_encode($row['NOMBRE']));
            $row['PUESTO'] = rtrim(utf8_encode($row['PUESTO']));
            $row['CORREO'] = rtrim(utf8_encode($row['CORREO']));
            $row['CODARE'] = rtrim(utf8_encode($row['CODARE']));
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
    private function addUser($data): array
    {
        $codigo = $data["codigo"];
        $nombre = mb_convert_encoding($data["nombre"], 'ISO-8859-1', 'UTF-8');
        $puesto = mb_convert_encoding($data["puesto"], 'ISO-8859-1', 'UTF-8');
        $correo = $data["correo"];
        $codare = $data["codare"];
        $sql = "INSERT INTO LBPRDDAT/LO2434 (CODIGO, NOMBRE, PUESTO, CORREO, CODARE) VALUES ('$codigo', '$nombre', '$puesto', '$correo', $codare)";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "message" => "Usuario agregado correctamente"];
    }
    private function editUser($data): array
    {
        $codigoOri = $data["codigoOri"];
        $nombreOri = $data["nombreOri"];
        $codigo = $data["codigo"];
        $nombre = mb_convert_encoding($data["nombre"], 'ISO-8859-1', 'UTF-8');
        $puesto = mb_convert_encoding($data["puesto"], 'ISO-8859-1', 'UTF-8');
        $correo = $data["correo"];
        $codare = $data["codare"];
        $sql = "UPDATE LBPRDDAT/LO2434 SET CODIGO='$codigo', NOMBRE='$nombre', PUESTO='$puesto', CORREO='$correo', CODARE=$codare WHERE CODIGO='$codigoOri' AND CODARE=$codare AND NOMBRE='$nombreOri'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "message" => "Usuario actualizado correctamente"];
    }
    private function deleteUser($data): array
    {
        $codigo = $data["codigo"];
        $codare = $data["codare"];
        $nombre = $data["nombre"];
        $sql = "DELETE FROM LBPRDDAT/LO2434 WHERE CODIGO='$codigo' AND CODARE=$codare AND NOMBRE='$nombre'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "message" => "Usuario eliminado correctamente"];
    }
}
?>