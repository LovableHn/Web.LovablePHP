<?php

class ZLO0005PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request): void
    {
        switch ($request) {
            case "ListHis":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->listHis($data));
                break;

            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function listHis(array $data): array
    {
        $cia = $data['cia'];
        $ano = $data['ano'];
        $mes = $data['mes'];

        $fecha_inicio = new DateTime("$ano-$mes-01");

        // Array para almacenar los valores de año y mes de los últimos 12 meses
        $fechas = [];

        // Iterar 12 veces para obtener los últimos 12 meses
        for ($i = 0; $i < 12; $i++) {
            // Extraer el año y el mes actual
            $anopro = $fecha_inicio->format("Y");
            $mespro = $fecha_inicio->format("n");

            // Almacenar el par de año y mes
            $fechas[] = " (ANOPRO = $anopro AND MESPRO = $mespro) ";

            // Restar un mes para retroceder
            $fecha_inicio->modify('-1 month');
        }

        // Convertir el array en una cadena para la consulta SQL
        $fechas_sql = implode(" OR ", $fechas);

        // Construir la consulta final
        $sql = "
        SELECT CODCIA, ANOPRO, MESPRO, UNICOM, UNIVEN, UNIEXI, PRV12M, PRV06M, MIN12M, MIN06M
        FROM LBPRDDAT/LO2238
        WHERE CODCIA = $cia
        AND ($fechas_sql)
        ORDER BY ANOPRO ASC, MESPRO ASC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
            $row['ANOPRO'] = utf8_encode(trim($row['ANOPRO']));
            $row['MESPRO'] = utf8_encode(trim($row['MESPRO']));
            $row['UNICOM'] = floatval($this->subcon2(utf8_encode(trim($row['UNICOM']))));
            $row['UNIVEN'] = floatval($this->subcon2(utf8_encode(trim($row['UNIVEN']))));
            $row['UNIEXI'] = floatval($this->subcon2(utf8_encode(trim($row['UNIEXI']))));
            $row['PRV12M'] = utf8_encode(trim($row['PRV12M']));
            $row['PRV06M'] = utf8_encode(trim($row['PRV06M']));
            $row['MIN12M'] = utf8_encode(trim($row['MIN12M']));
            $row['MIN06M'] = utf8_encode(trim($row['MIN06M']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200,"data" => $arrayResult,"sql"=>$sql];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    public function subcon2(float $campo): string
    {
        $unidades=trim(utf8_encode($campo));
        $docenas=floor($unidades/12);
        $diferencia= ($docenas*12-$unidades)*-1/100;
        $total=$docenas+$diferencia;
        return ($total==0)?0:$total;
    }
}

?>