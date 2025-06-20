<?php

class ZLO0018PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request,string $nomdoc, string $urldoc, string $estado, string $prov1, string $fech1, string $fech2): void
    {
        switch ($request) {
            case "SaveDocument":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->saveDocument($data));
                break; 
                case "List":
                    echo json_encode($this->list($prov1,$fech1,$fech2));
                    break; 
                    case "ChangeState":
                        echo json_encode($this->ChangeState($nomdoc,$urldoc,$estado));
                        break; 
                        case "DocUpdate":
                            $data = json_decode(file_get_contents('php://input'), true);
                            echo json_encode($this->docUpdate($data));
                            break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function docUpdate(array $data): array
    { 
        $fileName= utf8_decode($data['NOMDOC']);
        $extension= $data['EXTDOC'];
        $base64 = $data['ARCHIVO'];
        $usuario= $data['USUGRA'];
        $fecgra= $data['FECGRA'];
        $horgra= $data['HORGRA'];
        $tipo= $data['TIPDOC'];
        $descrp= $data['DESCRP'];
        $fecha= $data['FECHA'];
        $cam1= $data['CAM1'];$cam2= $data['CAM2'];$cam3= $data['CAM3'];$cam4= $data['CAM4'];$cam5= $data['CAM5'];$cam6= $data['CAM6'];$cam7= $data['CAM7'];$cam8= $data['CAM8'];$cam9= $data['CAM9'];$cam10= $data['CAM10'];

        $sql="UPDATE LBPRDDAT/LO2304 
        SET TIPDOC='".$tipo."',
            DESCRP='".$descrp."', 
            FECHA=".$fecha.", 
            CAM1='".$cam1."', 
            CAM2='".$cam2."', 
            CAM3='".$cam3."', 
            CAM4='".$cam4."', 
            CAM5='".$cam5."', 
            CAM6='".$cam6."', 
            CAM7='".$cam7."', 
            CAM8='".$cam8."', 
            CAM9='".$cam9."',
            CAM10='".$cam10."'
        WHERE NOMDOC='".$fileName."' AND URLDOC='".$base64."'";
        $result = odbc_exec($this->db->getConnection(), $sql); 
        $i = 1;
        if($i==1){
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200,
                    "fileName" => $fileName
                    ,"extension" => $extension
                    ,"base64" => $base64
                    ,"cam1" => $cam1
                    ,"cam2" => $cam2
                    ,"cam3" => $cam3
                    ,"cam4" => $cam4
                    ,"cam5" => $cam5
                    ,"cam6" => $cam6
                    ,"cam7" => $cam7
                    ,"cam8" => $cam8
                    ,"cam9" => $cam9
                    ,"cam10" => $cam10
                    ,"usuario" => $usuario
                    ,"fecgra" => $fecgra
                    ,"horgra" => $horgra
                    ,"tipo" => $tipo
                    ,"descrp" => $descrp
                    ,"fecha" => $fecha
                    ];
        }

    }
    private function ChangeState(string $nomdoc, string $urldoc, string $estado): array
    { 
        if ($estado=='A') {
            $sql="SELECT * FROM LBPRDDAT/LO2304 WHERE NOMDOC='".$nomdoc."' AND URLDOC='".$urldoc."'";
            $result = odbc_exec($this->db->getConnection(), $sql); 
            $arrayResult = [];
            $i = 0;
            $nomdoc2=""; $extdoc2=""; $urldoc2=""; $coddep2=""; $codsec2=""; $anoing2=""; $numemp2=""; 
            $usugra2=""; $fecgra2=""; $horgra2=""; $tipdoc2=""; $descrp2="";  $fecha2="";
            $cam12=""; $cam22=""; $cam32=""; $cam42=""; $cam52=""; $cam62=""; $cam72=""; $cam82=""; $cam92=""; $cam102="";
            while ($row = odbc_fetch_array($result)) {
                $row['NOMDOC']=utf8_encode(trim($row['NOMDOC']));
                $row['EXTDOC']=utf8_encode(trim($row['EXTDOC']));
                $row['URLDOC']=utf8_encode(trim($row['URLDOC']));
                $row['CODDEP']=utf8_encode(trim($row['CODDEP']));
                $row['CODSEC']=utf8_encode(trim($row['CODSEC']));
                $row['ANOING']=utf8_encode(trim($row['ANOING']));
                $row['NUMEMP']=utf8_encode(trim($row['NUMEMP']));
                $row['ESTADO']=utf8_encode(trim($row['ESTADO']));
                $row['USUGRA']=utf8_encode(trim($row['USUGRA']));
                $row['PROVE1']=utf8_encode(trim($row['PROVE1']));
                $row['PROVE2']=utf8_encode(trim($row['PROVE2']));
                $row['FECGRA']=utf8_encode(trim($row['FECGRA']));
                $row['HORGRA']=utf8_encode(trim($row['HORGRA']));
                $row['TIPDOC']=utf8_encode(trim($row['TIPDOC']));
                $row['DESCRP']=utf8_encode(trim($row['DESCRP']));
                $row['FECHA']=utf8_encode(trim($row['FECHA']));
                $row['CAM1']=utf8_encode(trim($row['CAM1']));
                $row['CAM2']=utf8_encode(trim($row['CAM2']));
                $row['CAM3']=utf8_encode(trim($row['CAM3']));
                $row['CAM4']=utf8_encode(trim($row['CAM4']));
                $row['CAM5']=utf8_encode(trim($row['CAM5']));
                $row['CAM6']=utf8_encode(trim($row['CAM6']));
                $row['CAM7']=utf8_encode(trim($row['CAM7']));
                $row['CAM8']=utf8_encode(trim($row['CAM8']));
                $row['CAM9']=utf8_encode(trim($row['CAM9']));
                $row['CAM10']=utf8_encode(trim($row['CAM10']));
                $nomdoc2=$row['NOMDOC']; $extdoc2=$row['EXTDOC']; $urldoc2=$row['URLDOC']; 
                $coddep2=$row['CODDEP']; $codsec2=$row['CODSEC']; $anoing2=$row['ANOING']; $numemp2=$row['NUMEMP'];
                $usugra2=$row['USUGRA']; $fecgra2=$row['FECGRA']; $horgra2=$row['HORGRA']; $tipdoc2=$row['TIPDOC'];
                $descrp2=$row['DESCRP'];  $fecha2=$row['FECHA'];
                $cam12=$row['CAM1']; $cam22=$row['CAM2']; $cam32=$row['CAM3']; $cam42=$row['CAM4']; $cam52=$row['CAM5']; 
                $cam62=$row['CAM6']; $cam72=$row['CAM7']; $cam82=$row['CAM8']; $cam92=$row['CAM9']; $cam102=$row['CAM10'];
                $arrayResult[$i] = $row;
                $i++;}
                if (count($arrayResult)!=0) {
                    $sqlInsert="INSERT INTO LBPRDDAT/LO2281 (TIPDOC, NOMDOC, EXTDOC, URLDOC,      
                    CODDEP, CODSEC, ANOING, NUMEMP, DESCRP, FECHA, CAM1, CAM2, CAM3,  
                    CAM4, CAM5, CAM6, CAM7, CAM8, CAM9, CAM10, ESTADO, USUGRA, FECGRA,
                    HORGRA) VALUES('$tipdoc2', '$nomdoc2', '$extdoc2', '$urldoc2', '$coddep2', '$codsec2', 
                    '$anoing2', '$numemp2', '$descrp2', '$fecha2', '$cam12', '$cam22', '$cam32', '$cam42', '$cam52', '$cam62', '$cam72',
                    '$cam82', '$cam92', '$cam102', 'A', '$usugra2', '$fecgra2', '$horgra2')                                              ";
                    $result = odbc_exec($this->db->getConnection(), $sqlInsert); 
                }

        }
        $sql = "UPDATE lbprddat/LO2304 SET ESTADO='$estado' WHERE NOMDOC='".$nomdoc."' AND URLDOC='".$urldoc."'";
        $result = odbc_exec($this->db->getConnection(), $sql); 
        $arrayResult = [1];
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
    private function saveDocument(array $data): array
    {
        //FIRMA
        $fileName= utf8_decode($data['NOMDOC']);
        $extension= $data['EXTDOC'];
        $base64 = $data['ARCHIVO'];
        $anoing= $data['ANOING'];
        $numemp= $data['NUMEMP'];
        $usuario= $data['USUGRA'];
        $fecgra= $data['FECGRA'];
        $horgra= $data['HORGRA'];
        $prove1= $data['PROVE1'];
        $prove2= $data['PROVE2'];

        $tipo= $data['TIPDOC'];
        $descrp= $data['DESCRP'];
        $fecha= $data['FECHA'];
        $cam1= $data['CAM1'];$cam2= $data['CAM2'];$cam3= $data['CAM3'];$cam4= $data['CAM4'];$cam5= $data['CAM5'];$cam6= $data['CAM6'];$cam7= $data['CAM7'];$cam8= $data['CAM8'];$cam9= $data['CAM9'];$cam10= $data['CAM10'];
        $depa=60;
        $seccion=7;
        $departamentoFolder = "E:/DocumentosProveedores/".$depa;
        if (!file_exists($departamentoFolder)) {
            mkdir($departamentoFolder, 0777, true);
        }
        $destinationFolder = "E:/DocumentosProveedores/".$depa."/".$seccion;
        if (!file_exists($destinationFolder)) {
            mkdir($destinationFolder, 0777, true); 
        }
        $filePath = saveDoc( $fileName,$base64, $destinationFolder, $depa,$seccion);

        //Guardando en tabla
        $sqlInsert = "INSERT INTO LBPRDDAT/LO2304 (NOMDOC, EXTDOC, URLDOC, CODDEP,CODSEC, ANOING, NUMEMP, ESTADO, USUGRA,PROVE1,PROVE2, FECGRA, HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10) 
        VALUES('".$fileName."','".$extension."','".$filePath."',".$depa.",".$seccion.",".$anoing.",".$numemp.", 'P','".$usuario."','".$prove1."','".$prove2."',  ".$fecgra.",".$horgra.",'".$tipo."','".trim($descrp)."',".$fecha.",'".$cam1."','".$cam2."','".$cam3."','".$cam4."','".$cam5."','".$cam6."','".$cam7."','".$cam8."','".$cam9."','".$cam10."')";
        $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert); 

        if ( $filePath !== false) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200,"sql"=>  $sqlInsert, "data" => $filePath];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" =>    "Error de consulta. Verifique los parametros enviados..."];
        }
        
    }
    private function list(string $prov1, string $fech1, string $fech2): array
    {
        if ($prov1!='') {
            $sql="SELECT * FROM LBPRDDAT/LO2304 WHERE ESTADO='P' AND CAM2='".$prov1."'  ORDER BY FECGRA DESC";
        }else if( $fech1!="" && $fech2!=""){
            $sql="SELECT * FROM LBPRDDAT/LO2304 WHERE ESTADO='P' AND FECGRA BETWEEN '".$fech1."' AND '".$fech2."' ORDER BY FECGRA DESC";
        }else{
            $sql="SELECT * FROM LBPRDDAT/LO2304 WHERE ESTADO='P' ORDER BY FECGRA DESC";
        }
        
        $result = odbc_exec($this->db->getConnection(), $sql); 
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['NOMDOC']=utf8_encode(trim($row['NOMDOC']));
            $row['EXTDOC']=utf8_encode(trim($row['EXTDOC']));
            $row['URLDOC']=utf8_encode(trim($row['URLDOC']));
            $row['CODDEP']=utf8_encode(trim($row['CODDEP']));
            $row['CODSEC']=utf8_encode(trim($row['CODSEC']));
            $row['ANOING']=utf8_encode(trim($row['ANOING']));
            $row['NUMEMP']=utf8_encode(trim($row['NUMEMP']));
            $row['ESTADO']=utf8_encode(trim($row['ESTADO']));
            $row['USUGRA']=utf8_encode(trim($row['USUGRA']));
            $row['PROVE1']=utf8_encode(trim($row['PROVE1']));
            $row['PROVE2']=utf8_encode(trim($row['PROVE2']));
            $row['FECGRA']=utf8_encode(trim($row['FECGRA']));
            $row['HORGRA']=utf8_encode(trim($row['HORGRA']));

            $row['TIPDOC']=utf8_encode(trim($row['TIPDOC']));
            $row['DESCRP']=utf8_encode(trim($row['DESCRP']));
            $row['FECHA']=utf8_encode(trim($row['FECHA']));
            $row['CAM1']=utf8_encode(trim($row['CAM1']));
            $row['CAM2']=utf8_encode(trim($row['CAM2']));
            $row['CAM3']=utf8_encode(trim($row['CAM3']));
            $row['CAM4']=utf8_encode(trim($row['CAM4']));
            $row['CAM5']=utf8_encode(trim($row['CAM5']));
            $row['CAM6']=utf8_encode(trim($row['CAM6']));
            $row['CAM7']=utf8_encode(trim($row['CAM7']));
            $row['CAM8']=utf8_encode(trim($row['CAM8']));
            $row['CAM9']=utf8_encode(trim($row['CAM9']));
            $row['CAM10']=utf8_encode(trim($row['CAM10']));

            $arrayResult[$i] = $row;
            $i++;}
        if (count($arrayResult)!=0) {
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
             return ["code" => 200, "data" => $arrayResult];
        }else{
            header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..." ];
        }
    }  
}
function saveDoc($fileName, $base64Image, $destinationFolder, $depa, $seccion) {
        $folderPath = $destinationFolder;
        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));

        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $baseName = pathinfo($fileName, PATHINFO_FILENAME);
        $counter = 1;
        $newFileName = $fileName;
        while (file_exists($folderPath . '/' . $newFileName)) {
            $newFileName = $baseName . '-' . $counter . '.' . $fileExtension;
            $counter++;
        }

        $filePath = $folderPath . '/' . $newFileName;
        $fileSaved = file_put_contents($filePath, $imageData);
        $filePath = "/DocumentosProveedores/" . $depa . "/" . $seccion . "/" . $newFileName;
        
        if ($fileSaved !== false) {
            return $filePath;
        } else {
            return false;
        }
    }
?>