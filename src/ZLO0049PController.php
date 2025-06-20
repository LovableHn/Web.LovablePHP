<?php
class ZLO0049PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request): void
    {
        switch ($request) {
            case "Cierre":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->cierre($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    public function cierre($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $ano = $data['ano'];
        $mes = $data['mes'];
        $sql = "SELECT CODCIA, ANOPRO, MESPRO FROM LBPRDDAT/LO0632";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $anopro = "";
        $mespro = "";
        $codcia = "";
        while ($row = odbc_fetch_array($result)) {
            $anopro = trim(utf8_encode($row['ANOPRO']));
            $mespro = trim(utf8_encode($row['MESPRO']));
            $codcia = trim(utf8_encode($row['CODCIA']));
        }
        $sqlFind = "SELECT COUNT(*) AS COUN FROM LBPRDDAT/LO0636 WHERE CODCIA=$codcia AND ANOPRO=$ano AND MESPRO=$mes";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        $counter = 0;
        while ($row = odbc_fetch_array($resultFind)) {
            $counter = $row['COUN'];
        }
        if ($counter > 0) {
            return ["code" => 500, "message" => "Ya existe un cierre para el mes seleccionado"];
        } else {
            $sqlMes = "SELECT CODCIA, ANOPRO, MESPRO, TIPMAT, NUMMAT, FECMAT, PREPCU,
            SALPCU, COSTOT, FECGRA, HORGRA, USUGRA, ESTADO FROM LBPRDDAT/LO0636
            WHERE CODCIA=$codcia AND ANOPRO=$anopro AND MESPRO=$mespro";
            $resultMes = odbc_exec($this->db->getConnection(), $sqlMes);
            while ($row = odbc_fetch_array($resultMes)) {
                $sqlInsert = "INSERT INTO LBPRDDAT/LO0636 (CODCIA, ANOPRO, MESPRO, TIPMAT,NUMMAT, FECMAT, PREPCU, SALPCU, COSTOT, FECGRA, HORGRA, USUGRA,ESTADO) 
      VALUES ('" . $row['CODCIA'] . "','" . $ano . "','" . $mes . "','" . $row['TIPMAT'] . "','" . $row['NUMMAT'] . "','" . $row['FECMAT'] . "','" . $row['PREPCU'] . "','" . $row['SALPCU'] . "','" . $row['COSTOT'] . "','" . $row['FECGRA'] . "','" . $row['HORGRA'] . "','" . $row['USUGRA'] . "','" . $row['ESTADO'] . "')";
                odbc_exec($this->db->getConnection(), $sqlInsert);
            }
            $sqlUpd = "UPDATE LBPRDDAT/LO0632 SET ANOPRO=$ano, MESPRO=$mes WHERE CODCIA=$codcia";
            odbc_exec($this->db->getConnection(), $sqlUpd);
            return ["code" => 200, "message" => "Cierre de mes realizado correctamente"];
        }


    }
}