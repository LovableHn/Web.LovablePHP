<?php

class AccessController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $usuario, string $contra, string $anoing, string $numemp): void
    {
        switch ($request) {
            case "GetAccess":
                echo json_encode($this->getAccess($usuario,$contra));
                break;
                case "LayoutM":
                    echo json_encode($this->layoutModulos($usuario));
                    break;
                    case "LayoutSCount":
                        echo json_encode($this->layoutSCount($usuario));
                        break;
                            case "LayoutS":
                                echo json_encode($this->layoutS());
                                break;
                    case "LayoutP":
                        echo json_encode($this->layoutProgramas($usuario));
                        break;
                        case "LayoutP2":
                            echo json_encode($this->layoutProgramas2($usuario));
                            break;
                            case "GetCia":
                                echo json_encode($this->obtenerCia($anoing,$numemp));
                                break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function getAccess(string $usuario, string $contra): array
    {
           $sql= "SELECT * FROM LBPRDDAT/LO2207 WHERE CODUSU='".$usuario."'AND CONTRA='".$contra."'";
           $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['CODUSU']=utf8_encode(trim($row['CODUSU']));
                $row['NOMUSU']=utf8_encode(trim($row['NOMUSU']));
                $row['CONTRA']=utf8_encode(trim($row['CONTRA']));
                $row['IDENTI']=utf8_encode(trim($row['IDENTI']));
                $row['ANOING']=utf8_encode(trim($row['ANOING']));
                $row['NUMEMP']=utf8_encode(trim($row['NUMEMP']));
                $row['PERESP']=utf8_encode(trim($row['PERESP']));
                $row['PERCAS']=utf8_encode(trim($row['PERCAS']));
                $row['PERCIN']=utf8_encode(trim($row['PERCIN']));
                $row['PROVE1']=utf8_encode(trim($row['PROVE1']));
                $row['PROVE2']=utf8_encode(trim($row['PROVE2']));
                $row['PERCXP']=utf8_encode(trim($row['PERCXP']));
                $row['PERFAC']=utf8_encode(trim($row['PERFAC']));
                array_push($arrayResult,array("CODUSU" =>$row['CODUSU'], "NOMUSU"=>$row['NOMUSU'], "CONTRA"=>$row['CONTRA'],"IDENTI"=>$row['IDENTI'],"NIVEL"=>$row['NIVEL'],"ANOING"=>$row['ANOING'],"NUMEMP"=>$row['NUMEMP'],"PERESP"=>$row['PERESP'],"PERCAS"=>$row['PERCAS'],"PERCIN"=>$row['PERCIN']  ,"PROVE1"=>$row['PROVE1']  ,"PROVE2"=>$row['PROVE2'], "PERCXP"=>$row['PERCXP'], "PERFAC"=>$row['PERFAC']  ));
            }
            if (count($arrayResult)!=0) {

                //INSERTAR HISTORIAL INICIO SESION
                $sqlHist= "SELECT COUNT(*) CONT FROM LBDESDAT/LO2207B WHERE CODUSU='".$usuario."'";
                $resultHist = odbc_exec($this->db->getConnection(), $sqlHist);
                $contador = 0;
                while ($row = odbc_fetch_array($resultHist)) {
                    $contador=utf8_encode(trim($row['CONT']));
                }
                date_default_timezone_set('America/Tegucigalpa');
                $currentTime= date('H:i:s');
                $currentDate= date('Ymd');
                if($contador==0){
                    $sqlHist= "INSERT INTO LBDESDAT/LO2207B (CODUSU,FECGRA,HORGRA) VALUES ('".$usuario."',$currentDate,'$currentTime')";
                    $resultHist = odbc_exec($this->db->getConnection(), $sqlHist);
                }else {
                    $sqlHist= "UPDATE LBDESDAT/LO2207B SET FECGRA=$currentDate,HORGRA='$currentTime' WHERE CODUSU='".$usuario."'";
                    $resultHist = odbc_exec($this->db->getConnection(), $sqlHist);
                }
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 200,"data" => $arrayResult];
            }else{
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
            }
    }
    private function layoutModulos($usuario): array
    {
           $sql= "SELECT DETA16.DETC91, APLARC.APLDES, COUNT(*) as count
           FROM LBPRDDAT/DETA16
           INNER JOIN LBPRDDAT/APLARC ON DETA16.DETC91 = APLARC.APLCOD
           WHERE DETA16.DETUSU='".$usuario."' AND DETA16.DETC91 LIKE 'Z%'
           GROUP BY DETA16.DETC91, APLARC.APLDES";
           $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['APLDES']=rtrim(utf8_encode($row['APLDES']));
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
    private function layoutSCount($usuario): array
    {
           $sql= "SELECT DETC91,CATSEC, COUNT(*) FROM (
            SELECT DETC91, CATSEC FROM LBPRDDAT/DETA16
            INNER JOIN LBPRDDAT/CATA99 ON CATA99.CATCO2 = DETA16.DETC91
            AND DETA16.DETPR1 = CATA99.CATNOM
            WHERE DETA16.DETUSU='".$usuario."' AND
            DETA16.DETC91 LIKE 'Z%')
            GROUP BY DETC91,CATSEC";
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
    private function layoutS(): array
    {
           $sql= "SELECT CATSE1,CATDES FROM LBPRDDAT/CATA98";
           $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['CATDES']=rtrim(utf8_encode($row['CATDES']));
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
    private function layoutProgramas($usuario): array
    {
           $sql="SELECT DETA16.DETC91, CATA99.CATNOM, CATA99.CATDE1, COUNT(*) as count
           FROM LBPRDDAT/DETA16
           INNER JOIN LBPRDDAT/CATA99 ON DETA16.DETPR1 = CATA99.CATNOM
           WHERE DETA16.DETUSU='".$usuario."' AND DETA16.DETC91 LIKE 'Z%'
           GROUP BY DETA16.DETC91, CATA99.CATNOM, CATA99.CATDE1";
           $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['DETC91']=utf8_encode(trim($row['DETC91']));
                $row['CATNOM']=utf8_encode(trim($row['CATNOM']));
                $row['CATDE1']=utf8_encode(trim($row['CATDE1']));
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

    private function layoutProgramas2($usuario): array
    {
           $sql="SELECT DETA16.DETC91,CATA99.CATSEC CATSEC,CATA99.CATNOM, CATA99.CATDE1, COUNT(*) as count
           FROM LBPRDDAT/DETA16
           INNER JOIN LBPRDDAT/CATA99 ON DETA16.DETPR1 = CATA99.CATNOM
           WHERE DETA16.DETUSU='".$usuario."' AND DETA16.DETC91 LIKE 'Z%'
           GROUP BY DETA16.DETC91,CATA99.CATSEC,CATA99.CATNOM, CATA99.CATDE1";
           $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['DETC91']=utf8_encode(trim($row['DETC91']));
                $row['CATNOM']=utf8_encode(trim($row['CATNOM']));
                $row['CATDE1']=utf8_encode(trim($row['CATDE1']));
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

    private function obtenerCia($anoing, $numemp): array
    {
           $sql="SELECT MAEAOI, MAENUM, MAECO9,COMDES FROM LBPRDDAT/MAEAR6 AS T1
           INNER JOIN LBPRDDAT/COMARC AS T2 ON T1.MAECO9=T2.COMCOD
            WHERE MAEAOI=".$anoing." AND MAENUM=".$numemp."";
           $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['COMDES']=utf8_encode(trim($row['COMDES']));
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