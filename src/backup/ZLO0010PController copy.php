<?php

class ZLO0010PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $ano, string $agrup): void
    {
        switch ($request) {
            case "List":
                echo json_encode($this->list($ano,$agrup));
                break;

            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function list(string $ano, string $agrup): array
    {
        $sql = "SELECT T1.CODCIA,T2.NOMCIA,T1.ANOPRO,T1.MESPRO,
        SUM(T1.SIDESC) SIDESC,SUM(T1.POR20) UNI20,SUM(T1.POR30) UNI30,
        SUM(T1.POR40) UNI40,SUM(T1.POR50) UNI50,SUM(T1.POR60) UNI60,
        SUM(T1.POR70) UNI70,SUM(T1.POR80) UNI80,
        SUM(T1.PORZ1) UNIZ1,SUM(T1.PORZ2) UNIZ2,SUM(T1.PORTOT) UNITOT
        FROM LBPRDDAT/LO2256 AS T1
        INNER JOIN LBPRDDAT/LO0705 AS T2
        ON T1.CODCIA = T2.CODCIA
        WHERE T1.ANOPRO = $ano AND T1.CODCIA = '$agrup'
        GROUP BY T1.CODCIA,T2.NOMCIA,T1.ANOPRO,T1.MESPRO
        ORDER BY T1.MESPRO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $meses=["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA']=utf8_encode(trim($row['CODCIA']));
            $row['NOMCIA']=utf8_encode(trim($row['NOMCIA']));
            $row['ANOPRO']=utf8_encode(trim($row['ANOPRO']));
            $row['MESPRO']=utf8_encode(trim($row['MESPRO']));
            $row['MESDES']=$meses[$row['MESPRO']-1];
            $row['UNITOT']=utf8_encode(trim($row['UNITOT']));

            $row['SIDESC']=utf8_encode(trim($row['SIDESC']));
            $row['PORDESC']=0;
            if($row['UNITOT']!=0){
                $row['PORDESC']=floatval((floatval($row['SIDESC'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI20']=utf8_encode(trim($row['UNI20']));
            $row['POR20']=0;
            if($row['UNITOT']!=0){
                $row['POR20']=floatval((floatval($row['UNI20'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI30']=utf8_encode(trim($row['UNI30']));
            $row['POR30']=0;
            if($row['UNITOT']!=0){
                $row['POR30']=floatval((floatval($row['UNI30'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI40']=utf8_encode(trim($row['UNI40']));
            $row['POR40']=0;
            if($row['UNITOT']!=0){
                $row['POR40']=floatval((floatval($row['UNI40'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI50']=utf8_encode(trim($row['UNI50']));
            $row['POR50']=0;
            if($row['UNITOT']!=0){
                $row['POR50']=floatval((floatval($row['UNI50'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI60']=utf8_encode(trim($row['UNI60']));
            $row['POR60']=0;
            if($row['UNITOT']!=0){
                $row['POR60']=floatval((floatval($row['UNI60'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI70']=utf8_encode(trim($row['UNI70']));
            $row['POR70']=0;
            if($row['UNITOT']!=0){
                $row['POR70']=floatval((floatval($row['UNI70'])/floatval($row['UNITOT']))*100);
            }
            $row['UNI80']=utf8_encode(trim($row['UNI80']));
            $row['POR80']=0;
            if($row['UNITOT']!=0){
                $row['POR80']=floatval((floatval($row['UNI80'])/floatval($row['UNITOT']))*100);
            }
            $row['UNIZ1']=utf8_encode(trim($row['UNIZ1']));
            $row['PORZ1']=0;
            if($row['UNITOT']!=0){
                $row['PORZ1']=floatval((floatval($row['UNIZ1'])/floatval($row['UNITOT']))*100);
            }
            $row['UNIZ2']=utf8_encode(trim($row['UNIZ2']));
            $row['PORZ2']=0;
            if($row['UNITOT']!=0){
                $row['PORZ2']=floatval((floatval($row['UNIZ2'])/floatval($row['UNITOT']))*100);
            }
            $arrayResult[$i] = $row;
            $i++;
        }
        $currentMonths=count($arrayResult);
        for ($j=0; $j <count($meses) ; $j++) {
            $exist=false;
            for ($k=0; $k <$currentMonths ; $k++) {
                if($arrayResult[$k]['MESDES']==$meses[$j]){
                    $exist=true;
                    break;
                }
            }
            if(!$exist){
                $arrayResult[$currentMonths]['CODIGO']=$agrup;
                $arrayResult[$currentMonths]['NOMCIA']=$agrup;
                $arrayResult[$currentMonths]['ANOPRO']=$ano;
                $arrayResult[$currentMonths]['MESPRO']=$j+1;
                $arrayResult[$currentMonths]['MESDES']=$meses[$j];
                $arrayResult[$currentMonths]['UNITOT']=0;
                $arrayResult[$currentMonths]['SIDESC']=0;
                $arrayResult[$currentMonths]['PORDESC']=0;
                $arrayResult[$currentMonths]['UNI20']=0;
                $arrayResult[$currentMonths]['POR20']=0;
                $arrayResult[$currentMonths]['UNI30']=0;
                $arrayResult[$currentMonths]['POR30']=0;
                $arrayResult[$currentMonths]['UNI40']=0;
                $arrayResult[$currentMonths]['POR40']=0;
                $arrayResult[$currentMonths]['UNI50']=0;
                $arrayResult[$currentMonths]['POR50']=0;
                $arrayResult[$currentMonths]['UNI60']=0;
                $arrayResult[$currentMonths]['POR60']=0;
                $arrayResult[$currentMonths]['UNI70']=0;
                $arrayResult[$currentMonths]['POR70']=0;
                $arrayResult[$currentMonths]['UNI80']=0;
                $arrayResult[$currentMonths]['POR80']=0;
                $arrayResult[$currentMonths]['UNIZ1']=0;
                $arrayResult[$currentMonths]['PORZ1']=0;
                $arrayResult[$currentMonths]['UNIZ2']=0;
                $arrayResult[$currentMonths]['PORZ2']=0;
                $currentMonths++;
            }
        }
        if (count($arrayResult)!=0) {
            usort($arrayResult, function($a, $b) {
                return $a['MESPRO'] <=> $b['MESPRO'];
            });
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