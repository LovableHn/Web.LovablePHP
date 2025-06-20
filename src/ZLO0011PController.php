<?php

class ZLO0011PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $ano, string $mes, string $cia): void
    {
        switch ($request) {
            case "List":
                echo json_encode($this->list($ano,$mes,$cia));
                break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function list(string $ano, string $mes, string $cia): array
    { 
        $sql = "SELECT LO2261.CODCIA CODCIA, NOMCIA,SIDESC,POR10,POR20,POR30,POR40,POR50,POR60,POR70,POR80,PORZ1,PORZ2,PORTOT 
        FROM LBDESDAT/LO2261 INNER JOIN LBDESDAT/LO0705 ON LO0705.CODCIA=LO2261.CODCIA WHERE ANOPRO=".$ano." 
        AND MESPRO=".$mes." ".$cia." ";
        $result = odbc_exec($this->db->getConnection(), $sql); 
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }

}

?>