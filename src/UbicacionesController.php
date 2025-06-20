<?php
class UbicacionesController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request, string $id): void
    {
        switch ($request) {
            case "Paises":
                echo json_encode($this->listPaises());
                break;
            case "Departamentos":
                echo json_encode($this->listDepartamentos());
                break;
            case "FindDepartamentos":
                echo json_encode($this->findDepartamentos($id));
                break;
            case "Ciudades":
                echo json_encode($this->listCiudades());
                break;
            case "FindCiudadesPais":
                echo json_encode($this->findCiudadesPais($id));
                break;
            case "query":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->query($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }

    public function listPaises(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $sql ='SELECT 
        PAICOD,
        TRIM(UPPER(LEFT(PAIDES, 1)) || LOWER(SUBSTRING(PAIDES, 2, LENGTH(PAIDES)))) AS PAIDES
        FROM LBPRDDAT/PAIARC AS pais';

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        while ($row = odbc_fetch_array($result)) {
            $row['PAIDES'] = mb_convert_encoding(trim($row['PAIDES']), 'UTF-8', 'ISO-8859-1');
            array_push($arrayResult, $row);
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
                "message" => "Error de consulta. No se encontro listado"
            ];
        }

    }
    public function listDepartamentos(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');

        $sql ='SELECT 
        DEPCO3, 
        DEPCO2,
        TRIM(UPPER(LEFT(DEPDE1, 1)) || LOWER(SUBSTRING(DEPDE1, 2, LENGTH(DEPDE1)))) AS DEPDE1
        FROM LBPRDDAT/DEPAR4 AS paises';

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        while ($row = odbc_fetch_array($result)) {
            $row['DEPDE1'] = mb_convert_encoding(trim($row['DEPDE1']), 'UTF-8', 'ISO-8859-1');
            array_push($arrayResult, $row);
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
                "message" => "Error de consulta. No se encontro listado"
            ];
        }

    }
    public function findDepartamentos($id): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');

        $sql ="SELECT 
        DEPCO3, 
        DEPCO2,
        TRIM(UPPER(LEFT(DEPDE1, 1))|| LOWER(SUBSTRING(DEPDE1, 2, LENGTH(DEPDE1)))) AS DEPDE1
        FROM LBPRDDAT/DEPAR4 AS departamento 
        WHERE DEPCO3 = $id";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        while ($row = odbc_fetch_array($result)) {
            $row['DEPDE1'] = mb_convert_encoding(trim($row['DEPDE1']), 'UTF-8', 'ISO-8859-1');
            array_push($arrayResult, $row);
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
                "message" => "Error de consulta. No se encontro listado",
                "data" => []
            ];
        }

    }
    public function listCiudades(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');

        $sql ="SELECT 
        CIUCO1, 
        CIUCOD,
        TRIM(UPPER(LEFT(CIUDES, 1))|| LOWER(SUBSTRING(CIUDES, 2, LENGTH(CIUDES)))) AS CIUDES
        FROM LBPRDDAT/CIUARC AS ciudades";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        while ($row = odbc_fetch_array($result)) {
            $row['CIUDES'] = mb_convert_encoding(trim($row['CIUDES']), 'UTF-8', 'ISO-8859-1');
            array_push($arrayResult, $row);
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
                "message" => "Error de consulta. No se encontro listado",
                "data" => []
            ];
        }
    }
    public function findCiudadesPais($id): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');

        $sql ="SELECT 
        CIUCO1, 
        CIUCOD,
        TRIM(UPPER(LEFT(CIUDES, 1))|| LOWER(SUBSTRING(CIUDES, 2, LENGTH(CIUDES)))) AS CIUDES
        FROM LBPRDDAT/CIUARC AS ciudades
        WHERE CIUCO1 = $id";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        while ($row = odbc_fetch_array($result)) {
            $row['CIUDES'] = mb_convert_encoding(trim($row['CIUDES']), 'UTF-8', 'ISO-8859-1');
            array_push($arrayResult, $row);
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
                "message" => "Error de consulta. No se encontro listado",
                "data" => []
            ];
        }
    }
    
    public function query(array $data)
    {
        $result = odbc_exec($this->db->getConnection(), $data["data"]);

        $arrayResult = [];
        while ($row = odbc_fetch_array($result)) {
            array_push($arrayResult, $row);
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
                "message" => "Error de consulta. No se encontro listado"
            ];
        }
    }
}