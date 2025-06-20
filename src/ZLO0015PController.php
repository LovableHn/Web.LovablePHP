<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
class ZLO0015PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $tipo, string $proveedor, string $modulo, string $tipodas, string $usuario, $cod): void
    {
        switch ($request) {
            case "SaveDocument":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->saveDocument($data));
                break;
            case "SaveDocumentDEV":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->saveDocumentDEV($data));
                break;
            case "ListDepas":
                echo json_encode($this->listDepartamentos());
                break;
            case "ListDepasUsers":
                echo json_encode($this->listDepartamentosUsuarios($usuario));
                break;
            case "ListTipos":
                echo json_encode($this->listTipos());
                break;
            case "ListTipos2":
                echo json_encode($this->listTipos2($usuario));
                break;
            case "ListProveedores":
                echo json_encode($this->listProveedores());
                break;
            case "ListProveedoresAsync":
                echo json_encode($this->listProveedoresAsync());
                break;
            case "ListEmpleadosAsync":
                echo json_encode($this->listEmpleadosAsync());
                break;
            case "ListEmpleadosFind":
                echo json_encode($this->listEmpleadosFind($tipo, $proveedor));
                break;
            case "ProveedoresFind":
                echo json_encode($this->proveedorFind($tipo, $proveedor));
                break;
            case "ListTiposFind":
                echo json_encode($this->listTiposFind($tipo));
                break;
            case "ListTiposFind2":
                echo json_encode($this->listTiposFind2($tipo));
                break;
            case "GetTipo":
                echo json_encode($this->getTipo($modulo, $tipodas));
                break;
            case "ListComarc":
                echo json_encode($this->listComarc($usuario));
                break;
            case "ListTiendas":
                echo json_encode($this->listTiendas($usuario));
                break;
            case "ListComarc2":
                echo json_encode($this->listComarc2($usuario));
                break;
            case "ListTiendas2":
                echo json_encode($this->listTiendas2($usuario));
                break;
            case "DelUsuario":
                echo json_encode($this->DelUsuario($usuario));
                break;
            case "GetParams":
                echo json_encode($this->getParams($cod));
                break;
            case "GetParams2":
                echo json_encode($this->getParams2($cod));
                break;
            case "GetParamsDEV":
                echo json_encode($this->getParamsDEV($cod));
                break;
            case "Inactivar2296":
                echo json_encode($this->inac2296($cod));
                break;
            case "GetPermiso":
                echo json_encode($this->getPermisos($usuario));
                break;
            case "GetOrdenes":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->getOrdenes($data));
                break;
            case "GetRelacion":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->getRelacion($data));
                break;
            case "ValidateDoc":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->validateDocument($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    function sendEmail($tipo, $base64, $nameFile, $emailCliente, $descripcion)
    {
        $sql = "SELECT DESCRP FROM LBPRDDAT/LO2282 WHERE TIPDOC='$tipo'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $tipoDescripcion = "";
        while ($row = odbc_fetch_array($result)) {
            $tipoDescripcion = utf8_encode(trim($row['DESCRP']));
        }
        $mail = new PHPMailer(true);
        try {
            $mail->SMTPDebug = 0;
            $mail->isSMTP();
            $mail->Host = 'Mail.lovablehn.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'notificacion@lovablehn.com';
            $mail->Password = 'LovaHN4568';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;
            $mail->setFrom('notificacion@lovablehn.com', 'Notificaciones Lovable');
            $mail->addAddress('notificacion@lovablehn.com');
            $mail->addAddress($emailCliente);
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);
            $mail->Subject = 'Notificacion de carga de documentos ' . $tipoDescripcion;
            $mail->Body = '<b>Notificacion de carga de documentos</b>, <br><br>Se ha cargado un documento de tipo <b>' . $tipoDescripcion . '</b> <br>en los sistemas de Lovable de Honduras. <br> <br> ' . $descripcion . ' <br> <br> <br> <br> Muchas gracias.';
            $file = base64_decode($base64);
            $mail->addStringAttachment($file, $nameFile);
            $mail->send();
            $arrayResult = ["message" => 'Message has been sent'];
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "data" => $arrayResult];
        } catch (Exception $e) {
            $arrayResult = ["message" => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"];
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "data" => $arrayResult];
        }
    }
    private function getPermisos(string $usuario): array
    {
        $sql = "SELECT ACCION FROM LBPRDDAT/LO2325 WHERE USUREV='$usuario'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ACCION'] = utf8_encode(trim($row['ACCION']));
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
    private function listComarc(string $usuario): array
    {
        $sql = "SELECT COMCOD,COMDES FROM LBPRDDAT/COMARC AS T1
            INNER JOIN LBPRDDAT/GRUAR8 AS T2
            ON T1.COMCOD=T2.GRUC01
            WHERE T2.GRUC02=1
            ORDER BY T1.COMCOD";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['COMCOD'] = utf8_encode(trim($row['COMCOD']));
            $row['COMDES'] = utf8_encode(trim($row['COMDES']));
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
    private function listComarc2(string $usuario): array
    {
        $sql1 = "SELECT T1.COMCOD,T1.COMDES FROM LBPRDDAT/COMARC AS T1
                INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON T2.GRUC01=T1.COMCOD
                INNER JOIN LBPRDDAT/LO2335 AS T3 ON T1.COMCOD=T3.CODCIA
                WHERE T3.USUARI='$usuario' AND T2.GRUC02=1
                ORDER BY COMCOD";
        $result1 = odbc_exec($this->db->getConnection(), $sql1);
        $arrayResult1 = [];
        $i = 0;
        while ($row = odbc_fetch_array($result1)) {
            $row['COMCOD'] = utf8_encode(trim($row['COMCOD']));
            $row['COMDES'] = utf8_encode(trim($row['COMDES']));
            $arrayResult1[$i] = $row;
            $i++;
        }
        if (count($arrayResult1) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult1];
        } else {
            $sql = "SELECT COMCOD,COMDES FROM LBPRDDAT/COMARC AS T1
                INNER JOIN LBPRDDAT/GRUAR8 AS T2
                ON T1.COMCOD=T2.GRUC01
                WHERE T2.GRUC02=1
                ORDER BY T1.COMCOD";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['COMCOD'] = utf8_encode(trim($row['COMCOD']));
                $row['COMDES'] = utf8_encode(trim($row['COMDES']));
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
    }
    private function listTiendas(string $usuario): array
    {
        $sql = "SELECT T2.CODSEC,T1.CODCIA COMCOD, T1.NOMCIA COMDES
                FROM LBPRDDAT/LO0705 AS T1
                INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA=T1.CODCIA
                INNER JOIN LBPRDDAT/GRUAR8 AS T3 ON T1.CODCIA=T3.GRUC01
                WHERE T3.GRUC02=1
                ORDER BY T2.CODSEC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
    private function listTiendas2(string $usuario): array
    {
        $sql = "SELECT T2.CODSEC,LO0705.CODCIA COMCOD, LO0705.NOMCIA COMDES
            FROM LBPRDDAT/LO0705
            INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = LO0705.CODCIA  WHERE LO0705.CODCIA IN(1, 35, 13, 14, 20)
            ORDER BY T2.CODSEC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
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
    private function DelUsuario(string $usuario): array
    {
        $sql = "DELETE FROM LBPRDDAT/LO2294 where USUARI='" . $usuario . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [1];
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "sql" => $sql, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function getParams(string $cod): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2296 WHERE REFERE='" . $cod . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $texto = "";
        while ($row = odbc_fetch_array($result)) {
            $texto = $row['TEXT'];
            $arrayResult[$i] = $row;
            $i++;
        }
        $parametros = explode("/", $texto);
        $modul = $parametros[0];
        $tipodas = $parametros[4];
        $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modul . "' AND TIPDAS='" . $tipodas . "'";
        $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
        $responseTipoWeb = "";
        while ($row = odbc_fetch_array($resultTipoWeb)) {
            $responseTipoWeb = trim($row['TIPWEB']);
        }
        $arrayFinal = [];
        switch ($responseTipoWeb) {
            case 'F01':
            case 'ND1':
            case 'NC1':
            case 'RH1':
            case 'A01':
                $arrayFinal = [
                    'TIPWEB' => $responseTipoWeb,
                    'MODULO' => $modul,
                    'CIA' => $parametros[1],
                    'PRV' => $parametros[2] . '-' . $parametros[3],
                    'TIPO' => $parametros[4],
                    'DOCRE' => $parametros[5],
                    'DOCFIS' => $parametros[6],
                    'FECDOC' => $parametros[7],
                ];
                break;
            case 'F02':
                $arrayFinal = [
                    'TIPWEB' => $responseTipoWeb,
                    'MODULO' => $modul,
                    'CIA' => $parametros[1],
                    'TIE' => $parametros[8],
                    'PRV' => $parametros[2] . '-' . $parametros[3],
                    'TIPO' => $parametros[4],
                    'DOCRE' => $parametros[5],
                    'DOCFIS' => $parametros[6],
                    'DESCRP' => $parametros[9],
                    'FECDOC' => $parametros[7],
                ];
                break;
            default:
                # code...
                break;
        }

        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayFinal];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    /*private function getParams2(string $cod): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2296 WHERE REFERE='" . $cod . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $texto = "";
        while ($row = odbc_fetch_array($result)) {
            $texto = $row['TEXT'];
            $arrayResult[$i] = $row;
            $i++;
        }
        $parametros = explode("/", $texto);
        $modul = $parametros[0];
        //Encontrando la posicion del tipo documento en el as.
        $tipodas = $parametros[3];
        if (!preg_match('/[a-zA-Z]/', $tipodas)) {
            $tipodas = $parametros[4];
        }
        $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modul . "' AND TIPDAS='" . $tipodas . "'";
        $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
        $responseTipoWeb = "";
        while ($row = odbc_fetch_array($resultTipoWeb)) {
            $responseTipoWeb = trim($row['TIPWEB']);
        }
        if ($responseTipoWeb == "") {
            $tipodas = $parametros[3];
            $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modul . "' AND TIPDAS='" . $tipodas . "'";
            $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
            $responseTipoWeb = "";
            while ($row = odbc_fetch_array($resultTipoWeb)) {
                $responseTipoWeb = trim($row['TIPWEB']);
            }
        }

        $arrayFinal = [];
        //obteniendo parametros

        $sqlFind = "SELECT * FROM LBPRDDAT/LO2282 WHERE TIPDOC='" . $responseTipoWeb . "'";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        $arrayResultFind = [];
        $i = 0;
        $count = 0;
        while ($row = odbc_fetch_array($resultFind)) {
            if (!empty(trim($row['CAM1']))) {
                $row['CAM1'] = utf8_encode(trim($row['CAM1']));
                $count++;
            }
            if (!empty(trim($row['CAM2']))) {
                $row['CAM2'] = utf8_encode(trim($row['CAM2']));
                $count++;
            }
            if (!empty(trim($row['CAM3']))) {
                $row['CAM3'] = utf8_encode(trim($row['CAM3']));
                $count++;
            }
            if (!empty(trim($row['CAM4']))) {
                $row['CAM4'] = utf8_encode(trim($row['CAM4']));
                $count++;
            }
            if (!empty(trim($row['CAM5']))) {
                $row['CAM5'] = utf8_encode(trim($row['CAM5']));
                $count++;
            }
            if (!empty(trim($row['CAM6']))) {
                $row['CAM6'] = utf8_encode(trim($row['CAM6']));
                $count++;
            }
            if (!empty(trim($row['CAM7']))) {
                $row['CAM7'] = utf8_encode(trim($row['CAM7']));
                $count++;
            }
            if (!empty(trim($row['CAM8']))) {
                $row['CAM8'] = utf8_encode(trim($row['CAM8']));
                $count++;
            }
            if (!empty(trim($row['CAM9']))) {
                $row['CAM9'] = utf8_encode(trim($row['CAM9']));
                $count++;
            }
            if (!empty(trim($row['CAM10']))) {
                $row['CAM10'] = utf8_encode(trim($row['CAM10']));
                $count++;
            }
            for ($j = 0; $j < $count; $j++) {
                $filteredRow[$j] = $row['CAM' . ($j + 1) . ''];
            }
            $i++;
        }
        $arrayLength = count($parametros);
        $arrayFinal['TIPWEB'] = $responseTipoWeb;
        $arrayFinal['MODULO'] = $parametros[0];
        $arrayFinal['FECDOC'] = $parametros[$arrayLength - 2];
        $arrayFinal['DESCRP'] = trim($parametros[$arrayLength - 1]);
        //$arrayFinal['DESCRP']=$parametros[9];
        for ($j = 0; $j < $count; $j++) {
            $arrayFinal['CAM' . ($j + 1)] = strtolower($filteredRow[$j]) . ":" . $parametros[$j + 1];
            //$arrayFinal['CAM'.($j+1)]=$parametros[$j+1];
        }
        $arrayFinal['LENGTH'] = count($arrayFinal) + 1;
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayFinal];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }*/
    private function getParams2(string $cod): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2296 WHERE REFERE='" . $cod . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $texto = "";
        while ($row = odbc_fetch_array($result)) {
            $texto = $row['TEXT'];
            $arrayResult[$i] = $row;
            $i++;
        }
        $parametros = explode("/", $texto);
        $modul = $parametros[0];
        //Encontrando la posicion del tipo documento en el as.
        $tipodas = $parametros[3];
        if (!preg_match('/[a-zA-Z]/', $tipodas)) {
            $tipodas = $parametros[4];
        }
        $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modul . "' AND TIPDAS='" . $tipodas . "'";
        $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
        $responseTipoWeb = "";
        while ($row = odbc_fetch_array($resultTipoWeb)) {
            $responseTipoWeb = trim($row['TIPWEB']);
        }
        if ($responseTipoWeb == "") {
            $tipodas = $parametros[3];
            $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modul . "' AND TIPDAS='" . $tipodas . "'";
            $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
            $responseTipoWeb = "";
            while ($row = odbc_fetch_array($resultTipoWeb)) {
                $responseTipoWeb = trim($row['TIPWEB']);
            }
        }

        $arrayFinal = [];
        //obteniendo parametros

        $sqlFind = "SELECT * FROM LBPRDDAT/LO2282 WHERE TIPDOC='" . $responseTipoWeb . "'";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        $arrayResultFind = [];
        $i = 0;
        $count = 0;
        while ($row = odbc_fetch_array($resultFind)) {
            if (!empty(trim($row['CAM1']))) {
                $row['CAM1'] = utf8_encode(trim($row['CAM1']));
                $count++;
            }
            if (!empty(trim($row['CAM2']))) {
                $row['CAM2'] = utf8_encode(trim($row['CAM2']));
                $count++;
            }
            if (!empty(trim($row['CAM3']))) {
                $row['CAM3'] = utf8_encode(trim($row['CAM3']));
                $count++;
            }
            if (!empty(trim($row['CAM4']))) {
                $row['CAM4'] = utf8_encode(trim($row['CAM4']));
                $count++;
            }
            if (!empty(trim($row['CAM5']))) {
                $row['CAM5'] = utf8_encode(trim($row['CAM5']));
                $count++;
            }
            if (!empty(trim($row['CAM6']))) {
                $row['CAM6'] = utf8_encode(trim($row['CAM6']));
                $count++;
            }
            if (!empty(trim($row['CAM7']))) {
                $row['CAM7'] = utf8_encode(trim($row['CAM7']));
                $count++;
            }
            if (!empty(trim($row['CAM8']))) {
                $row['CAM8'] = utf8_encode(trim($row['CAM8']));
                $count++;
            }
            if (!empty(trim($row['CAM9']))) {
                $row['CAM9'] = utf8_encode(trim($row['CAM9']));
                $count++;
            }
            if (!empty(trim($row['CAM10']))) {
                $row['CAM10'] = utf8_encode(trim($row['CAM10']));
                $count++;
            }
            for ($j = 0; $j < $count; $j++) {
                $filteredRow[$j] = $row['CAM' . ($j + 1) . ''];
            }
            $i++;
        }
        $arrayLength = count($parametros);
        $arrayFinal['TIPWEB'] = $responseTipoWeb;
        $arrayFinal['MODULO'] = $parametros[0];
        $arrayFinal['FECDOC'] = $parametros[$arrayLength - 2];
        $arrayFinal['DESCRP'] = trim($parametros[$arrayLength - 1]);
        //$arrayFinal['DESCRP']=$parametros[9];
        for ($j = 0; $j < $count; $j++) {
            $arrayFinal['CAM' . ($j + 1)] = strtolower($filteredRow[$j]) . ":" . $parametros[$j + 1];
            //$arrayFinal['CAM'.($j+1)]=$parametros[$j+1];
        }
        $arrayFinal['LENGTH'] = count($arrayFinal) + 1;
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayFinal];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function getParamsDEV(string $cod): array
    {
        $sql = "SELECT * FROM LBDESDAT/LO2296 WHERE REFERE='" . $cod . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $texto = "";
        while ($row = odbc_fetch_array($result)) {
            $texto = $row['TEXT'];
            $arrayResult[$i] = $row;
            $i++;
        }
        $parametros = explode("/", $texto);
        $modul = $parametros[0];
        //Encontrando la posicion del tipo documento en el as.
        $tipodas = $parametros[3];
        if (!preg_match('/[a-zA-Z]/', $tipodas)) {
            $tipodas = $parametros[4];
        }
        $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modul . "' AND TIPDAS='" . $tipodas . "'";
        $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
        $responseTipoWeb = "";
        while ($row = odbc_fetch_array($resultTipoWeb)) {
            $responseTipoWeb = trim($row['TIPWEB']);
        }
        if ($responseTipoWeb == "") {
            $tipodas = $parametros[3];
            $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modul . "' AND TIPDAS='" . $tipodas . "'";
            $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
            $responseTipoWeb = "";
            while ($row = odbc_fetch_array($resultTipoWeb)) {
                $responseTipoWeb = trim($row['TIPWEB']);
            }
        }

        $arrayFinal = [];
        //obteniendo parametros

        $sqlFind = "SELECT * FROM LBPRDDAT/LO2282 WHERE TIPDOC='" . $responseTipoWeb . "'";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        $arrayResultFind = [];
        $i = 0;
        $count = 0;
        while ($row = odbc_fetch_array($resultFind)) {
            if (!empty(trim($row['CAM1']))) {
                $row['CAM1'] = utf8_encode(trim($row['CAM1']));
                $count++;
            }
            if (!empty(trim($row['CAM2']))) {
                $row['CAM2'] = utf8_encode(trim($row['CAM2']));
                $count++;
            }
            if (!empty(trim($row['CAM3']))) {
                $row['CAM3'] = utf8_encode(trim($row['CAM3']));
                $count++;
            }
            if (!empty(trim($row['CAM4']))) {
                $row['CAM4'] = utf8_encode(trim($row['CAM4']));
                $count++;
            }
            if (!empty(trim($row['CAM5']))) {
                $row['CAM5'] = utf8_encode(trim($row['CAM5']));
                $count++;
            }
            if (!empty(trim($row['CAM6']))) {
                $row['CAM6'] = utf8_encode(trim($row['CAM6']));
                $count++;
            }
            if (!empty(trim($row['CAM7']))) {
                $row['CAM7'] = utf8_encode(trim($row['CAM7']));
                $count++;
            }
            if (!empty(trim($row['CAM8']))) {
                $row['CAM8'] = utf8_encode(trim($row['CAM8']));
                $count++;
            }
            if (!empty(trim($row['CAM9']))) {
                $row['CAM9'] = utf8_encode(trim($row['CAM9']));
                $count++;
            }
            if (!empty(trim($row['CAM10']))) {
                $row['CAM10'] = utf8_encode(trim($row['CAM10']));
                $count++;
            }
            for ($j = 0; $j < $count; $j++) {
                $filteredRow[$j] = $row['CAM' . ($j + 1) . ''];
            }
            $i++;
        }
        $arrayLength = count($parametros);
        $arrayFinal['TIPWEB'] = $responseTipoWeb;
        $arrayFinal['MODULO'] = $parametros[0];
        $arrayFinal['FECDOC'] = $parametros[$arrayLength - 2];
        $arrayFinal['DESCRP'] = trim($parametros[$arrayLength - 1]);
        //$arrayFinal['DESCRP']=$parametros[9];
        for ($j = 0; $j < $count; $j++) {
            $arrayFinal['CAM' . ($j + 1)] = strtolower($filteredRow[$j]) . ":" . $parametros[$j + 1];
            //$arrayFinal['CAM'.($j+1)]=$parametros[$j+1];
        }
        $arrayFinal['LENGTH'] = count($arrayFinal) + 1;
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayFinal];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function inac2296(string $cod): array
    {
        $sql = "UPDATE LBPRDDAT/LO2296 SET ESTADO='S' WHERE REFERE='" . $cod . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [1];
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
    /*private function saveDocument(array $data): array
    {
        //FIRMA
        $fileName = utf8_decode($data['NOMDOC']);
        $extension = $data['EXTDOC'];
        $base64 = $data['ARCHIVO'];
        $anoing = $data['ANOING'];
        $numemp = $data['NUMEMP'];
        $usuario = $data['USUGRA'];
        $fecgra = $data['FECGRA'];
        $horgra = $data['HORGRA'];
        //camposnuevos
        $tipo = $data['TIPDOC'];
        $descrp = $data['DESCRP'];
        $fecha = $data['FECHA'];
        $cam1 = $data['CAM1'];
        $cam2 = $data['CAM2'];
        $cam3 = $data['CAM3'];
        $cam4 = $data['CAM4'];
        $cam5 = $data['CAM5'];
        $cam6 = $data['CAM6'];
        $cam7 = $data['CAM7'];
        $cam8 = $data['CAM8'];
        $cam9 = $data['CAM9'];
        $cam10 = $data['CAM10'];
        if ($anoing != 0 && $numemp != 0) {
            $sql = "SELECT MAEC01,MAEC02 FROM LBPRDDAT/MAEAR6 WHERE MAEAOI=" . $anoing . " AND MAENUM=" . $numemp . "";
            $resultDepa = odbc_exec($this->db->getConnection(), $sql);
            $responseDepa = [];
            $i = 0;
            $boolValidator = false;
            while ($row = odbc_fetch_array($resultDepa)) {
                $boolValidator = true;
                $responseDepa[$i] = $row;
                $i++;
            }
            if ($boolValidator == false) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
            }
            $depa = $responseDepa[0]['MAEC01'];
            $seccion = $responseDepa[0]['MAEC02'];
        } else {
            $depa = $data['CODDEP'];
            $seccion = $data['CODSEC'];
        }


        //$departamentoFolder = "C:/xampp/htdocs/Documentos/".$depa;
        $departamentoFolder = "E:/Documentos/" . $depa;
        if (!file_exists($departamentoFolder)) {
            mkdir($departamentoFolder, 0777, true);
        }
        //$destinationFolder = "C:/xampp/htdocs/Documentos/".$depa."/".$seccion;
        $destinationFolder = "E:/Documentos/" . $depa . "/" . $seccion;


        if (!file_exists($destinationFolder)) {
            mkdir($destinationFolder, 0777, true);
        }
        $filePath = saveDoc($fileName, $base64, $destinationFolder, $depa, $seccion);

        //Guardando en tabla
        $sqlInsert = "INSERT INTO lbprddat/LO2281 (NOMDOC, EXTDOC, URLDOC, CODDEP,CODSEC, ANOING, NUMEMP, ESTADO, USUGRA, FECGRA, HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10) VALUES('" . $fileName . "','" . $extension . "','" . $filePath . "'," . $depa . "," . $seccion . "," . $anoing . "," . $numemp . ", 'A','" . $usuario . "', " . $fecgra . "," . $horgra . ",'" . $tipo . "','" . trim($descrp) . "'," . $fecha . ",'" . $cam1 . "','" . $cam2 . "','" . $cam3 . "','" . $cam4 . "','" . $cam5 . "','" . $cam6 . "','" . $cam7 . "','" . $cam8 . "','" . $cam9 . "','" . $cam10 . "')";
        $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert);

        if ($filePath !== false) {
            $sqlEmail = "SELECT CAM1, CAM2, CAM3, CAM4, CAM5, CAM6, CAM7, CAM8, CAM9, CAM10, PROCOR, MANCOR FROM LBPRDDAT/LO2282 WHERE TIPDOC='$tipo'";
            $resultEmail = odbc_exec($this->db->getConnection(), $sqlEmail);
            $procor = "";
            $mancor = "";
            $index = "";
            while ($row = odbc_fetch_array($resultEmail)) {
                $procor = utf8_encode(trim($row['PROCOR']));
                $mancor = utf8_encode(trim($row['MANCOR']));
                if (strtolower(utf8_encode(trim($row['CAM1']))) == 'proveedor') {
                    $index = 'CAM1';
                }
                if (strtolower(utf8_encode(trim($row['CAM2']))) == 'proveedor') {
                    $index = 'CAM2';
                }
                if (strtolower(utf8_encode(trim($row['CAM3']))) == 'proveedor') {
                    $index = 'CAM3';
                }
                if (strtolower(utf8_encode(trim($row['CAM4']))) == 'proveedor') {
                    $index = 'CAM4';
                }
                if (strtolower(utf8_encode(trim($row['CAM5']))) == 'proveedor') {
                    $index = 'CAM5';
                }
                if (strtolower(utf8_encode(trim($row['CAM6']))) == 'proveedor') {
                    $index = 'CAM6';
                }
                if (strtolower(utf8_encode(trim($row['CAM7']))) == 'proveedor') {
                    $index = 'CAM7';
                }
                if (strtolower(utf8_encode(trim($row['CAM8']))) == 'proveedor') {
                    $index = 'CAM8';
                }
                if (strtolower(utf8_encode(trim($row['CAM9']))) == 'proveedor') {
                    $index = 'CAM9';
                }
                if (strtolower(utf8_encode(trim($row['CAM10']))) == 'proveedor') {
                    $index = 'CAM10';
                }

            }
            if ($index != "" && $procor == 'S') {
                if ($data[$index] != '') {
                    $proveedor = explode('-', $data[$index]);
                    $proveedorCiudad = $proveedor[0];
                    $proveedorId = $proveedor[1];
                    $sqlProcor = "SELECT CORREO FROM LBPRDDAT/LO0873 WHERE CODPR1='$proveedorCiudad' AND CODPR2='$proveedorId'";
                    $resultProcor = odbc_exec($this->db->getConnection(), $sqlProcor);
                    while ($row = odbc_fetch_array($resultProcor)) {
                        $responseEmail = $this->sendEmail($tipo, $base64, $fileName, utf8_encode(trim($row['CORREO'])), $descrp);
                    }
                }
            }
            if ($mancor == 'S') {
                $sqlMancor = "SELECT CORREO FROM LBPRDDAT/LO2345 WHERE TIPDOC='$tipo'";
                $resultMancor = odbc_exec($this->db->getConnection(), $sqlMancor);
                while ($row = odbc_fetch_array($resultMancor)) {
                    $responseEmail = $this->sendEmail($tipo, $base64, $fileName, utf8_encode(trim($row['CORREO'])), $descrp);
                }
            }
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $filePath];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }

    }*/
    private function saveDocument(array $data): array
    {
        //FIRMA
        $rawName = $data['NOMDOC'];
        $name = utf8_encode($rawName);
        $name = str_replace(' ', '-', $name);
        $name = preg_replace('/[^A-Za-z0-9\-\.]/', '', $name);
        $name = strtolower($name);
        $fileName = $name;
        $extension = $data['EXTDOC'];
        $base64 = $data['ARCHIVO'];
        $anoing = $data['ANOING'];
        $numemp = $data['NUMEMP'];
        $usuario = $data['USUGRA'];
        $fecgra = $data['FECGRA'];
        $horgra = $data['HORGRA'];
        //camposnuevos
        $tipo = $data['TIPDOC'];
        $descrp = $data['DESCRP'];
        $fecha = $data['FECHA'];
        $cam1 = $data['CAM1'];
        $cam2 = $data['CAM2'];
        $cam3 = $data['CAM3'];
        $cam4 = $data['CAM4'];
        $cam5 = $data['CAM5'];
        $cam6 = $data['CAM6'];
        $cam7 = $data['CAM7'];
        $cam8 = $data['CAM8'];
        $cam9 = $data['CAM9'];
        $cam10 = $data['CAM10'];
        if ($anoing != 0 && $numemp != 0) {
            $sql = "SELECT MAEC01,MAEC02 FROM LBPRDDAT/MAEAR6 WHERE MAEAOI=" . $anoing . " AND MAENUM=" . $numemp . "";
            $resultDepa = odbc_exec($this->db->getConnection(), $sql);
            $responseDepa = [];
            $i = 0;
            $boolValidator = false;
            while ($row = odbc_fetch_array($resultDepa)) {
                $boolValidator = true;
                $responseDepa[$i] = $row;
                $i++;
            }
            if ($boolValidator == false) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
            }
            $depa = $responseDepa[0]['MAEC01'];
            $seccion = $responseDepa[0]['MAEC02'];
        } else {
            $depa = $data['CODDEP'];
            $seccion = $data['CODSEC'];
        }
        //$departamentoFolder = "C:/xampp/htdocs/Documentos/".$depa;
        $departamentoFolder = "E:/Documentos/" . $depa;
        if (!file_exists($departamentoFolder)) {
            mkdir($departamentoFolder, 0777, true);
        }
        //$destinationFolder = "C:/xampp/htdocs/Documentos/".$depa."/".$seccion;
        $destinationFolder = "E:/Documentos/" . $depa . "/" . $seccion;


        if (!file_exists($destinationFolder)) {
            mkdir($destinationFolder, 0777, true);
        }
        if (isBase64($base64)) {
            $filePath = saveDoc($fileName, $base64, $destinationFolder, $depa, $seccion);
        } else {
            $filePath = $base64;
        }

        //Guardando en tabla
        /*VERIFICANDO SI SON VARIAS ORDENES*/
        //BUSCANDO EL MODULO
        $modulo = "";
        $ordenes = [];
        $ids = [];
        $correlativos = [];
        //Obtienendo Aplicacion
        $sqlAPL = "SELECT MODULO FROM LBPRDDAT/LO2295 WHERE TIPWEB='$tipo' GROUP BY MODULO FETCH FIRST 1 ROWS ONLY";
        $resultAPL = odbc_exec($this->db->getConnection(), $sqlAPL);
        while ($row = odbc_fetch_array($resultAPL)) {
            $modulo = utf8_encode(trim($row['MODULO']));
        }
        $sql = "SELECT ORDEN FROM LBPRDDAT/LO2391 WHERE CODCIA='$cam1' AND APLICA='$modulo' AND FACTUR='$cam6' AND TIPFAC='$cam3'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        while ($row = odbc_fetch_array($result)) {
            array_push($ordenes, $row['ORDEN']);
        }

        //


        //
        if (count($ordenes) > 1) {
            for ($m = 0; $m < count($ordenes); $m++) {
                $sqlID = "SELECT IDFACT FROM LBPRDDAT/LO2399 WHERE NUMORD='" . $ordenes[$m] . "' ORDER BY IDFACT DESC FETCH FIRST 1 ROWS ONLY";
                $resultID = odbc_exec($this->db->getConnection(), $sqlID);
                while ($rowID = odbc_fetch_array($resultID)) {
                    $rowID['IDFACT'] = utf8_encode(trim($rowID['IDFACT']));
                    $ids[$m] = $rowID['IDFACT'];
                    $sqlCorre = "SELECT T1.CORREL,T1.IDFACT,T1.NUMORD FROM LBPRDDAT/LO2399 AS T1 INNER JOIN LBPRDDAT/LO2296 AS T2 ON T1.CORREL=T2.REFERE
                    WHERE T1.CODCIA='$cam1' AND T1.APLICA='$modulo' AND T1.NUMFAC='$cam6' AND T1.TIPFAC='$cam3' AND T1.IDFACT='" . $rowID['IDFACT'] . "' AND T2.ESTADO NOT IN('S','I')";
                    $resultCorre = odbc_exec($this->db->getConnection(), $sqlCorre);
                    while ($rowCorre = odbc_fetch_array($resultCorre)) {
                        $rowCorre['CORREL'] = utf8_encode(trim($rowCorre['CORREL']));
                        $sqlUpdate = "UPDATE LBPRDDAT/LO2296 SET ESTADO='S' WHERE REFERE='" . $rowCorre['CORREL'] . "'";
                        $resultUpdate = odbc_exec($this->db->getConnection(), $sqlUpdate);
                        $correlativos[$m] = $rowCorre['CORREL'];
                    }
                }
                $sqlInsert = "INSERT INTO lbprddat/LO2281 (NOMDOC, EXTDOC, URLDOC, CODDEP,CODSEC, ANOING, NUMEMP, ESTADO, USUGRA, FECGRA, HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10) VALUES('" . $fileName . "','" . $extension . "','" . $filePath . "'," . $depa . "," . $seccion . "," . $anoing . "," . $numemp . ", 'A','" . $usuario . "', " . $fecgra . "," . $horgra . ",'" . $tipo . "','" . trim($descrp) . "'," . $fecha . ",'" . $cam1 . "','" . $cam2 . "','" . $cam3 . "','" . $ids[$m] . "','" . $ordenes[$m] . "','" . $cam6 . "','" . $cam7 . "','" . $cam8 . "','" . $cam9 . "','" . $cam10 . "')";
                $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert);
            }
        } else {
            $sqlInsert = "INSERT INTO lbprddat/LO2281 (NOMDOC, EXTDOC, URLDOC, CODDEP,CODSEC, ANOING, NUMEMP, ESTADO, USUGRA, FECGRA, HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10) VALUES('" . $fileName . "','" . $extension . "','" . $filePath . "'," . $depa . "," . $seccion . "," . $anoing . "," . $numemp . ", 'A','" . $usuario . "', " . $fecgra . "," . $horgra . ",'" . $tipo . "','" . trim($descrp) . "'," . $fecha . ",'" . $cam1 . "','" . $cam2 . "','" . $cam3 . "','" . $cam4 . "','" . $cam5 . "','" . $cam6 . "','" . $cam7 . "','" . $cam8 . "','" . $cam9 . "','" . $cam10 . "')";
            $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert);
        }
        if ($filePath !== false) {
            $sqlEmail = "SELECT CAM1, CAM2, CAM3, CAM4, CAM5, CAM6, CAM7, CAM8, CAM9, CAM10, PROCOR, MANCOR FROM LBPRDDAT/LO2282 WHERE TIPDOC='$tipo'";
            $resultEmail = odbc_exec($this->db->getConnection(), $sqlEmail);
            $procor = "";
            $mancor = "";
            $index = "";
            while ($row = odbc_fetch_array($resultEmail)) {
                $procor = utf8_encode(trim($row['PROCOR']));
                $mancor = utf8_encode(trim($row['MANCOR']));
                if (strtolower(utf8_encode(trim($row['CAM1']))) == 'proveedor') {
                    $index = 'CAM1';
                }
                if (strtolower(utf8_encode(trim($row['CAM2']))) == 'proveedor') {
                    $index = 'CAM2';
                }
                if (strtolower(utf8_encode(trim($row['CAM3']))) == 'proveedor') {
                    $index = 'CAM3';
                }
                if (strtolower(utf8_encode(trim($row['CAM4']))) == 'proveedor') {
                    $index = 'CAM4';
                }
                if (strtolower(utf8_encode(trim($row['CAM5']))) == 'proveedor') {
                    $index = 'CAM5';
                }
                if (strtolower(utf8_encode(trim($row['CAM6']))) == 'proveedor') {
                    $index = 'CAM6';
                }
                if (strtolower(utf8_encode(trim($row['CAM7']))) == 'proveedor') {
                    $index = 'CAM7';
                }
                if (strtolower(utf8_encode(trim($row['CAM8']))) == 'proveedor') {
                    $index = 'CAM8';
                }
                if (strtolower(utf8_encode(trim($row['CAM9']))) == 'proveedor') {
                    $index = 'CAM9';
                }
                if (strtolower(utf8_encode(trim($row['CAM10']))) == 'proveedor') {
                    $index = 'CAM10';
                }

            }
            if ($index != "" && $procor == 'S') {
                if ($data[$index] != '') {
                    $proveedor = explode('-', $data[$index]);
                    $proveedorCiudad = $proveedor[0];
                    $proveedorId = $proveedor[1];
                    $sqlProcor = "SELECT CORREO FROM LBPRDDAT/LO0873 WHERE CODPR1='$proveedorCiudad' AND CODPR2='$proveedorId'";
                    $resultProcor = odbc_exec($this->db->getConnection(), $sqlProcor);
                    while ($row = odbc_fetch_array($resultProcor)) {
                        $responseEmail = $this->sendEmail($tipo, $base64, $fileName, utf8_encode(trim($row['CORREO'])), $descrp);
                    }
                }
            }
            if ($mancor == 'S') {
                $sqlMancor = "SELECT CORREO FROM LBPRDDAT/LO2345 WHERE TIPDOC='$tipo'";
                $resultMancor = odbc_exec($this->db->getConnection(), $sqlMancor);
                while ($row = odbc_fetch_array($resultMancor)) {
                    $responseEmail = $this->sendEmail($tipo, $base64, $fileName, utf8_encode(trim($row['CORREO'])), $descrp);
                }
            }
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $filePath];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function saveDocumentDEV(array $data): array
    {
        //FIRMA
        $fileName = utf8_decode($data['NOMDOC']);
        $extension = $data['EXTDOC'];
        $base64 = $data['ARCHIVO'];
        $anoing = $data['ANOING'];
        $numemp = $data['NUMEMP'];
        $usuario = $data['USUGRA'];
        $fecgra = $data['FECGRA'];
        $horgra = $data['HORGRA'];
        //camposnuevos
        $tipo = $data['TIPDOC'];
        $descrp = $data['DESCRP'];
        $fecha = $data['FECHA'];
        $cam1 = $data['CAM1'];
        $cam2 = $data['CAM2'];
        $cam3 = $data['CAM3'];
        $cam4 = $data['CAM4'];
        $cam5 = $data['CAM5'];
        $cam6 = $data['CAM6'];
        $cam7 = $data['CAM7'];
        $cam8 = $data['CAM8'];
        $cam9 = $data['CAM9'];
        $cam10 = $data['CAM10'];
        if ($anoing != 0 && $numemp != 0) {
            $sql = "SELECT MAEC01,MAEC02 FROM LBPRDDAT/MAEAR6 WHERE MAEAOI=" . $anoing . " AND MAENUM=" . $numemp . "";
            $resultDepa = odbc_exec($this->db->getConnection(), $sql);
            $responseDepa = [];
            $i = 0;
            $boolValidator = false;
            while ($row = odbc_fetch_array($resultDepa)) {
                $boolValidator = true;
                $responseDepa[$i] = $row;
                $i++;
            }
            if ($boolValidator == false) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
            }
            $depa = $responseDepa[0]['MAEC01'];
            $seccion = $responseDepa[0]['MAEC02'];
        } else {
            $depa = $data['CODDEP'];
            $seccion = $data['CODSEC'];
        }
        //$departamentoFolder = "C:/xampp/htdocs/Documentos/".$depa;
        $departamentoFolder = "E:/Documentos/" . $depa;
        if (!file_exists($departamentoFolder)) {
            mkdir($departamentoFolder, 0777, true);
        }
        //$destinationFolder = "C:/xampp/htdocs/Documentos/".$depa."/".$seccion;
        $destinationFolder = "E:/Documentos/" . $depa . "/" . $seccion;


        if (!file_exists($destinationFolder)) {
            mkdir($destinationFolder, 0777, true);
        }
        $filePath = saveDoc($fileName, $base64, $destinationFolder, $depa, $seccion);

        //Guardando en tabla
        /*VERIFICANDO SI SON VARIAS ORDENES*/
        //BUSCANDO EL MODULO
        $modulo = "";
        $ordenes = [];
        //Obtienendo Aplicacion
        $sqlAPL = "SELECT MODULO FROM LBPRDDAT/LO2295 WHERE TIPWEB='$tipo' GROUP BY MODULO FETCH FIRST 1 ROWS ONLY";
        $resultAPL = odbc_exec($this->db->getConnection(), $sqlAPL);
        while ($row = odbc_fetch_array($resultAPL)) {
            $modulo = utf8_encode(trim($row['MODULO']));
        }
        $sql = "SELECT ORDEN FROM LBDESDAT/LO2391 WHERE CODCIA='$cam1' AND APLICA='$modulo' AND FACTUR='$cam6' AND TIPFAC='$cam3'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        while ($row = odbc_fetch_array($result)) {
            array_push($ordenes, $row['ORDEN']);
        }
        if (count($ordenes) > 1) {
            $sqlCorre = "SELECT T1.CORREL,T1.IDFACT,T1.NUMORD FROM LBDESDAT/LO2399 AS T1 INNER JOIN LBDESDAT/LO2296 AS T2 ON T1.CORREL=T2.REFERE
            WHERE T1.CODCIA='$cam1' AND T1.APLICA='$modulo' AND T1.NUMFAC='$cam6' AND T1.TIPFAC='$cam3' AND T2.ESTADO NOT IN('S') AND T1.ESTADO NOT IN('E')";
            $resultCorre = odbc_exec($this->db->getConnection(), $sqlCorre);
            while ($rowCorre = odbc_fetch_array($resultCorre)) {
                $rowCorre['CORREL'] = utf8_encode(trim($rowCorre['CORREL']));
                $rowCorre['IDFACT'] = utf8_encode(trim($rowCorre['IDFACT']));
                $rowCorre['NUMORD'] = utf8_encode(trim($rowCorre['NUMORD']));
                $sqlInsert = "INSERT INTO lbprddat/LO2281 (NOMDOC, EXTDOC, URLDOC, CODDEP,CODSEC, ANOING, NUMEMP, ESTADO, USUGRA, FECGRA, HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10) VALUES('" . $fileName . "','" . $extension . "','" . $filePath . "'," . $depa . "," . $seccion . "," . $anoing . "," . $numemp . ", 'A','" . $usuario . "', " . $fecgra . "," . $horgra . ",'" . $tipo . "','" . trim($descrp) . "'," . $fecha . ",'" . $cam1 . "','" . $cam2 . "','" . $cam3 . "','" . $rowCorre['IDFACT'] . "','" . $rowCorre['NUMORD'] . "','" . $cam6 . "','" . $cam7 . "','" . $cam8 . "','" . $cam9 . "','" . $cam10 . "')";
                $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert);

                $sqlUpdate = "UPDATE LBDESDAT/LO2296 SET ESTADO='S' WHERE REFERE='" . utf8_encode(trim($rowCorre['CORREL'])) . "'";
                $resultUpdate = odbc_exec($this->db->getConnection(), $sqlUpdate);
            }
        } else {
            $sqlInsert = "INSERT INTO lbprddat/LO2281 (NOMDOC, EXTDOC, URLDOC, CODDEP,CODSEC, ANOING, NUMEMP, ESTADO, USUGRA, FECGRA, HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10) VALUES('" . $fileName . "','" . $extension . "','" . $filePath . "'," . $depa . "," . $seccion . "," . $anoing . "," . $numemp . ", 'A','" . $usuario . "', " . $fecgra . "," . $horgra . ",'" . $tipo . "','" . trim($descrp) . "'," . $fecha . ",'" . $cam1 . "','" . $cam2 . "','" . $cam3 . "','" . $cam4 . "','" . $cam5 . "','" . $cam6 . "','" . $cam7 . "','" . $cam8 . "','" . $cam9 . "','" . $cam10 . "')";
            $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert);
        }
        if ($filePath !== false) {
            $sqlEmail = "SELECT CAM1, CAM2, CAM3, CAM4, CAM5, CAM6, CAM7, CAM8, CAM9, CAM10, PROCOR, MANCOR FROM LBPRDDAT/LO2282 WHERE TIPDOC='$tipo'";
            $resultEmail = odbc_exec($this->db->getConnection(), $sqlEmail);
            $procor = "";
            $mancor = "";
            $index = "";
            while ($row = odbc_fetch_array($resultEmail)) {
                $procor = utf8_encode(trim($row['PROCOR']));
                $mancor = utf8_encode(trim($row['MANCOR']));
                if (strtolower(utf8_encode(trim($row['CAM1']))) == 'proveedor') {
                    $index = 'CAM1';
                }
                if (strtolower(utf8_encode(trim($row['CAM2']))) == 'proveedor') {
                    $index = 'CAM2';
                }
                if (strtolower(utf8_encode(trim($row['CAM3']))) == 'proveedor') {
                    $index = 'CAM3';
                }
                if (strtolower(utf8_encode(trim($row['CAM4']))) == 'proveedor') {
                    $index = 'CAM4';
                }
                if (strtolower(utf8_encode(trim($row['CAM5']))) == 'proveedor') {
                    $index = 'CAM5';
                }
                if (strtolower(utf8_encode(trim($row['CAM6']))) == 'proveedor') {
                    $index = 'CAM6';
                }
                if (strtolower(utf8_encode(trim($row['CAM7']))) == 'proveedor') {
                    $index = 'CAM7';
                }
                if (strtolower(utf8_encode(trim($row['CAM8']))) == 'proveedor') {
                    $index = 'CAM8';
                }
                if (strtolower(utf8_encode(trim($row['CAM9']))) == 'proveedor') {
                    $index = 'CAM9';
                }
                if (strtolower(utf8_encode(trim($row['CAM10']))) == 'proveedor') {
                    $index = 'CAM10';
                }

            }
            if ($index != "" && $procor == 'S') {
                if ($data[$index] != '') {
                    $proveedor = explode('-', $data[$index]);
                    $proveedorCiudad = $proveedor[0];
                    $proveedorId = $proveedor[1];
                    $sqlProcor = "SELECT CORREO FROM LBPRDDAT/LO0873 WHERE CODPR1='$proveedorCiudad' AND CODPR2='$proveedorId'";
                    $resultProcor = odbc_exec($this->db->getConnection(), $sqlProcor);
                    while ($row = odbc_fetch_array($resultProcor)) {
                        $responseEmail = $this->sendEmail($tipo, $base64, $fileName, utf8_encode(trim($row['CORREO'])), $descrp);
                    }
                }
            }
            if ($mancor == 'S') {
                $sqlMancor = "SELECT CORREO FROM LBPRDDAT/LO2345 WHERE TIPDOC='$tipo'";
                $resultMancor = odbc_exec($this->db->getConnection(), $sqlMancor);
                while ($row = odbc_fetch_array($resultMancor)) {
                    $responseEmail = $this->sendEmail($tipo, $base64, $fileName, utf8_encode(trim($row['CORREO'])), $descrp);
                }
            }
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $filePath];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function getTipo($modulo, $tipodas): array
    {
        $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modulo . "' AND TIPDAS='" . $tipodas . "'";
        $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
        $responseTipoWeb = "";
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($resultTipoWeb)) {
            $row['TIPWEB'] = trim($row['TIPWEB']);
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
    private function listTipos2($usuario): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2282 AS T1
                INNER JOIN LBPRDDAT/lo2324 AS T2 ON T1.TIPDOC=T2.TIPDOC
                WHERE  T2.USUREV='" . $usuario . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {

            $row['TIPDOC'] = utf8_encode(trim($row['TIPDOC']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
            $row['PROCOR'] = utf8_encode(trim($row['PROCOR']));
            $row['MANCOR'] = utf8_encode(trim($row['MANCOR']));
            $campos = [];
            if (!empty(trim($row['CAM1']))) {
                $campos[] = utf8_encode(trim($row['CAM1']));
            }
            if (!empty(trim($row['CAM2']))) {
                $campos[] = utf8_encode(trim($row['CAM2']));
            }
            if (!empty(trim($row['CAM3']))) {
                $campos[] = utf8_encode(trim($row['CAM3']));
            }
            if (!empty(trim($row['CAM4']))) {
                $campos[] = utf8_encode(trim($row['CAM4']));
            }
            if (!empty(trim($row['CAM5']))) {
                $campos[] = utf8_encode(trim($row['CAM5']));
            }
            if (!empty(trim($row['CAM6']))) {
                $campos[] = utf8_encode(trim($row['CAM6']));
            }
            if (!empty(trim($row['CAM7']))) {
                $campos[] = utf8_encode(trim($row['CAM7']));
            }
            if (!empty(trim($row['CAM8']))) {
                $campos[] = utf8_encode(trim($row['CAM8']));
            }
            if (!empty(trim($row['CAM9']))) {
                $campos[] = utf8_encode(trim($row['CAM9']));
            }
            if (!empty(trim($row['CAM10']))) {
                $campos[] = utf8_encode(trim($row['CAM10']));
            }
            $row['CAMPOS'] = implode('/', $campos);

            $filteredRow = [
                'TIPDOC' => $row['TIPDOC'],
                'DESCRP' => $row['DESCRP'],
                'CAMPOS' => $row['CAMPOS'],
                'PROCOR' => $row['PROCOR'],
                'MANCOR' => $row['MANCOR']
            ];
            $arrayResult[$i] = $filteredRow;
            $i++;
        }
        if (count($arrayResult) == 0) {
            $sql = "SELECT * FROM LBPRDDAT/LO2282";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {

                $row['TIPDOC'] = utf8_encode(trim($row['TIPDOC']));
                $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
                $row['PROCOR'] = utf8_encode(trim($row['PROCOR']));
                $row['MANCOR'] = utf8_encode(trim($row['MANCOR']));
                $campos = [];
                if (!empty(trim($row['CAM1']))) {
                    $campos[] = utf8_encode(trim($row['CAM1']));
                }
                if (!empty(trim($row['CAM2']))) {
                    $campos[] = utf8_encode(trim($row['CAM2']));
                }
                if (!empty(trim($row['CAM3']))) {
                    $campos[] = utf8_encode(trim($row['CAM3']));
                }
                if (!empty(trim($row['CAM4']))) {
                    $campos[] = utf8_encode(trim($row['CAM4']));
                }
                if (!empty(trim($row['CAM5']))) {
                    $campos[] = utf8_encode(trim($row['CAM5']));
                }
                if (!empty(trim($row['CAM6']))) {
                    $campos[] = utf8_encode(trim($row['CAM6']));
                }
                if (!empty(trim($row['CAM7']))) {
                    $campos[] = utf8_encode(trim($row['CAM7']));
                }
                if (!empty(trim($row['CAM8']))) {
                    $campos[] = utf8_encode(trim($row['CAM8']));
                }
                if (!empty(trim($row['CAM9']))) {
                    $campos[] = utf8_encode(trim($row['CAM9']));
                }
                if (!empty(trim($row['CAM10']))) {
                    $campos[] = utf8_encode(trim($row['CAM10']));
                }
                $row['CAMPOS'] = implode('/', $campos);

                $filteredRow = [
                    'TIPDOC' => $row['TIPDOC'],
                    'DESCRP' => $row['DESCRP'],
                    'CAMPOS' => $row['CAMPOS'],
                    'PROCOR' => $row['PROCOR'],
                    'MANCOR' => $row['MANCOR']
                ];
                $arrayResult[$i] = $filteredRow;
                $i++;
            }
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "SQL" => $sql, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "SQL" => $sql, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listTipos(): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2282";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;

        while ($row = odbc_fetch_array($result)) {
            $row['TIPDOC'] = utf8_encode(trim($row['TIPDOC']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
            $campos = [];
            if (!empty(trim($row['CAM1']))) {
                $campos[] = utf8_encode(trim($row['CAM1']));
            }
            if (!empty(trim($row['CAM2']))) {
                $campos[] = utf8_encode(trim($row['CAM2']));
            }
            if (!empty(trim($row['CAM3']))) {
                $campos[] = utf8_encode(trim($row['CAM3']));
            }
            if (!empty(trim($row['CAM4']))) {
                $campos[] = utf8_encode(trim($row['CAM4']));
            }
            if (!empty(trim($row['CAM5']))) {
                $campos[] = utf8_encode(trim($row['CAM5']));
            }
            if (!empty(trim($row['CAM6']))) {
                $campos[] = utf8_encode(trim($row['CAM6']));
            }
            if (!empty(trim($row['CAM7']))) {
                $campos[] = utf8_encode(trim($row['CAM7']));
            }
            if (!empty(trim($row['CAM8']))) {
                $campos[] = utf8_encode(trim($row['CAM8']));
            }
            if (!empty(trim($row['CAM9']))) {
                $campos[] = utf8_encode(trim($row['CAM9']));
            }
            if (!empty(trim($row['CAM10']))) {
                $campos[] = utf8_encode(trim($row['CAM10']));
            }
            $row['CAMPOS'] = implode('/', $campos);

            $filteredRow = [
                'TIPDOC' => $row['TIPDOC'],
                'DESCRP' => $row['DESCRP'],
                'CAMPOS' => $row['CAMPOS']
            ];
            $arrayResult[$i] = $filteredRow;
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
    private function listProveedores(): array
    {
        $sql = "SELECT ARCCIU,ARCCO1,ARCNOM,CONCAT(CONCAT(ARCCIU,'-'), CONCAT(ARCCO1,' ')) AS VAL,
        CONCAT(CONCAT(CONCAT(ARCCIU,' '), CONCAT(ARCCO1,' ')),ARCNOM)
         AS PROVEEDOR FROM LBPRDDAT/ARCAR5 ORDER BY ARCCIU,ARCCO1 ASC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ARCCIU'] = utf8_encode(trim($row['ARCCIU']));
            $row['ARCCO1'] = utf8_encode(trim($row['ARCCO1']));
            $row['ARCNOM'] = utf8_encode(trim($row['ARCNOM']));
            $row['VAL'] = utf8_encode(trim($row['VAL']));
            $row['PROVEEDOR'] = utf8_encode(trim(strval($row['PROVEEDOR'])));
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
    private function listProveedoresAsync(): array
    {
        if (isset($_REQUEST['draw'])) {
            $draw = intval($_REQUEST['draw']);
        } else {
            $draw = 1;
        }
        if (isset($_REQUEST['start'])) {
            $start = intval($_REQUEST['start']);
        } else {
            $start = 1;
        }
        if (isset($_REQUEST['length'])) {
            $length = intval($_REQUEST['length']);
        } else {
            $length = 1;
        }
        if (isset($_REQUEST['search']['value'])) {
            $search = strtoupper($_REQUEST['search']['value']);
        } else {
            $length = 1;
        }

        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }

        $currentPage = floor($start / $length) + 1;
        $pageSize = $length;
        $offset = ($currentPage - 1) * $pageSize;
        $limit = $pageSize;
        $columns = $_REQUEST['columns'];
        $where = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty($searchValue)) {
                if (!empty($where)) {
                    $where .= " AND ";
                } else {
                    $where = "WHERE ";
                }
                switch ($index) {
                    case 0:
                        $where .= "ARCCIU LIKE '%" . (int) $searchValue . "%'";
                        break;
                    case 1:
                        $where .= "ARCCO1 LIKE '%" . (int) $searchValue . "%'";
                        break;
                    case 2:
                        $where .= "ARCNOM LIKE '%" . $searchValue . "%'";
                        break;

                }
            }
        }

        $sql = "
        SELECT ARCCIU,ARCCO1,ARCNOM,VAL,PROVEEDOR,ROWNUM,TOTALROWS FROM
        (SELECT ARCCIU,ARCCO1,ARCNOM,CONCAT(CONCAT(ARCCIU,'-'), CONCAT(ARCCO1,' ')) AS VAL,
        CONCAT(CONCAT(CONCAT(ARCCIU,' '), CONCAT(ARCCO1,' ')),ARCNOM)
         AS PROVEEDOR,  ROW_NUMBER() OVER (ORDER BY ARCCIU,ARCCO1 ASC) AS RowNum,
         COUNT(*) OVER() AS TOTALROWS
         FROM LBPRDDAT/ARCAR5 $where ORDER BY ARCCIU,ARCCO1 ASC) AS T
         WHERE RowNum BETWEEN $offset + 1 AND $offset + $limit  ";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $data = array();
        $recordTotal = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ARCCIU'] = utf8_encode(trim($row['ARCCIU']));
            $row['ARCCO1'] = utf8_encode(trim($row['ARCCO1']));
            $row['ARCNOM'] = utf8_encode(trim($row['ARCNOM']));
            $row['VAL'] = utf8_encode(trim($row['VAL']));
            $row['PROVEEDOR'] = utf8_encode(trim(strval($row['PROVEEDOR'])));
            $data[] = $row;
            $recordTotal = $row['TOTALROWS'];
        }
        $results = array(
            "search" => $where,
            "SQL" => $sql,
            "draw" => $draw,
            "recordsTotal" => $recordTotal,
            "recordsFiltered" => $recordTotal,
            "data" => $data
        );
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return $results;
    }
    private function listEmpleadosAsync(): array
    {
        if (isset($_REQUEST['draw'])) {
            $draw = intval($_REQUEST['draw']);
        } else {
            $draw = 1;
        }
        if (isset($_REQUEST['start'])) {
            $start = intval($_REQUEST['start']);
        } else {
            $start = 1;
        }
        if (isset($_REQUEST['length'])) {
            $length = intval($_REQUEST['length']);
        } else {
            $length = 1;
        }
        if (isset($_REQUEST['search']['value'])) {
            $search = strtoupper($_REQUEST['search']['value']);
        } else {
            $length = 1;
        }
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $currentPage = floor($start / $length) + 1;
        $pageSize = $length;
        $offset = ($currentPage - 1) * $pageSize;
        $limit = $pageSize;
        $columns = $_REQUEST['columns'];
        $where = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty($searchValue)) {
                if (!empty($where)) {
                    $where .= " AND ";
                } else {
                    $where = "WHERE ";
                }
                switch ($index) {
                    case 0:
                        $where .= "T1.MAEAOI LIKE '%" . (int) $searchValue . "%'";
                        break;
                    case 1:
                        $where .= "T1.MAENUM LIKE '%" . (int) $searchValue . "%'";
                        break;
                    case 2:
                        $where .= "T1.MAENO1 LIKE '%" . $searchValue . "%'";
                        break;
                }
            }
        }
        $sql = "SELECT MAEAOI, MAENUM, MAENO1, VAL, EMPLEADO,MAEC01,MAEC02, ROWNUM, TOTALROWS,MAECO9, NOMCIA
                FROM (
                    SELECT T1.MAEAOI, T1.MAENUM, T1.MAENO1, CONCAT(CONCAT(T1.MAEAOI, '-'), CONCAT(T1.MAENUM, ' ')) AS VAL,
                    CONCAT(CONCAT(CONCAT(T1.MAEAOI, ' '), CONCAT(T1.MAENUM, ' ')), T1.MAENO1) AS EMPLEADO,T1.MAEC01,T1.MAEC02,
                    ROW_NUMBER() OVER (ORDER BY T1.MAEAOI, T1.MAENUM ASC) AS RowNum,
                    COUNT(*) OVER() AS TOTALROWS,T1.MAECO9,T2.NOMCIA
                    FROM LBPRDDAT/MAEAR620 AS T1
                    INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.MAECO9 = T2.CODCIA
                    $where
                    ORDER BY T1.MAEAOI, T1.MAENUM ASC
                ) AS T
                WHERE RowNum BETWEEN $offset + 1 AND $offset + $limit";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $data = array();
        $recordTotal = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['MAEAOI'] = utf8_encode(trim($row['MAEAOI']));
            $row['MAENUM'] = utf8_encode(trim($row['MAENUM']));
            $row['MAENO1'] = utf8_encode(trim($row['MAENO1']));
            $row['VAL'] = utf8_encode(trim($row['VAL']));
            $row['EMPLEADO'] = utf8_encode(trim(strval($row['EMPLEADO'])));
            $row['MAEC01'] = utf8_encode(trim($row['MAEC01']));
            $row['MAEC02'] = utf8_encode(trim($row['MAEC02']));
            $row['NOMCIA'] = utf8_encode(trim($row['NOMCIA']));
            $data[] = $row;
            $recordTotal = $row['TOTALROWS'];
        }
        $results = array(
            "search" => $where,
            "SQL" => $sql,
            "draw" => $draw,
            "recordsTotal" => $recordTotal,
            "recordsFiltered" => $recordTotal,
            "data" => $data
        );
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return $results;
    }
    private function proveedorFind(string $tipo, string $proveedor): array
    {
        $sql = "SELECT ARCNOM FROM LBPRDDAT/ARCAR5 WHERE ARCCIU=" . $tipo . " AND ARCCO1=" . $proveedor . "";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ARCNOM'] = utf8_encode(trim($row['ARCNOM']));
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
    private function listEmpleadosFind(string $anoing, string $numemp): array
    {
        $sql = "SELECT MAENO1 FROM LBPRDDAT/MAEAR613 WHERE MAEAOI='" . $anoing . "' AND MAENUM='" . $numemp . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['MAENO1'] = utf8_encode(trim($row['MAENO1']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...", "data" => []];
        }
    }
    private function listTiposFind(string $tipo): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2282 WHERE TIPDOC='" . $tipo . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['TIPDOC'] = utf8_encode(trim($row['TIPDOC']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
            $campos = [];
            if (!empty(trim($row['CAM1']))) {
                $campos[] = utf8_encode(trim($row['CAM1']));
            }
            if (!empty(trim($row['CAM2']))) {
                $campos[] = utf8_encode(trim($row['CAM2']));
            }
            if (!empty(trim($row['CAM3']))) {
                $campos[] = utf8_encode(trim($row['CAM3']));
            }
            if (!empty(trim($row['CAM4']))) {
                $campos[] = utf8_encode(trim($row['CAM4']));
            }
            if (!empty(trim($row['CAM5']))) {
                $campos[] = utf8_encode(trim($row['CAM5']));
            }
            if (!empty(trim($row['CAM6']))) {
                $campos[] = utf8_encode(trim($row['CAM6']));
            }
            if (!empty(trim($row['CAM7']))) {
                $campos[] = utf8_encode(trim($row['CAM7']));
            }
            if (!empty(trim($row['CAM8']))) {
                $campos[] = utf8_encode(trim($row['CAM8']));
            }
            if (!empty(trim($row['CAM9']))) {
                $campos[] = utf8_encode(trim($row['CAM9']));
            }
            if (!empty(trim($row['CAM10']))) {
                $campos[] = utf8_encode(trim($row['CAM10']));
            }
            $row['CAMPOS'] = implode('/', $campos);

            $filteredRow = [
                'TIPDOC' => $row['TIPDOC'],
                'DESCRP' => $row['DESCRP'],
                'CAMPOS' => $row['CAMPOS']
            ];
            $arrayResult[$i] = $filteredRow;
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
    private function listTiposFind2(string $tipo): array
    {
        if ($tipo == 'A') {
            $sql = "SELECT * FROM LBPRDDAT/LO2282 ";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['TIPDOC'] = utf8_encode(trim($row['TIPDOC']));
                $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
                $campos = [];
                if (!empty(trim($row['CAM1']))) {
                    $row['CAM1'] = utf8_encode(trim($row['CAM1']));
                }
                if (!empty(trim($row['CAM2']))) {
                    $row['CAM2'] = utf8_encode(trim($row['CAM2']));
                }
                if (!empty(trim($row['CAM3']))) {
                    $row['CAM3'] = utf8_encode(trim($row['CAM3']));
                }
                if (!empty(trim($row['CAM4']))) {
                    $row['CAM4'] = utf8_encode(trim($row['CAM4']));
                }
                if (!empty(trim($row['CAM5']))) {
                    $row['CAM5'] = utf8_encode(trim($row['CAM5']));
                }
                if (!empty(trim($row['CAM6']))) {
                    $row['CAM6'] = utf8_encode(trim($row['CAM6']));
                }
                if (!empty(trim($row['CAM7']))) {
                    $row['CAM7'] = utf8_encode(trim($row['CAM7']));
                }
                if (!empty(trim($row['CAM8']))) {
                    $row['CAM8'] = utf8_encode(trim($row['CAM8']));
                }
                if (!empty(trim($row['CAM9']))) {
                    $row['CAM9'] = utf8_encode(trim($row['CAM9']));
                }
                if (!empty(trim($row['CAM10']))) {
                    $row['CAM10'] = utf8_encode(trim($row['CAM10']));
                }
                $arrayResult[$i] = $row;
                $i++;
            }
            $camposAgrupados = [];
            foreach ($arrayResult as $item) {
                for ($j = 1; $j <= 10; $j++) {
                    $campo = "CAM" . $j;
                    $valor = trim($item[$campo]);
                    if ($valor !== "" && $valor !== "Tienda" && !in_array($valor, $camposAgrupados)) {
                        $camposAgrupados[] = $valor;
                    }
                }
            }
            $newObject = ['TIPDOC' => 'A', 'DESCRP' => 'TODOS LOS DOCUMENTOS', 'CAMPOS' => implode('/', $camposAgrupados)];
            $arrayResult[0] = $newObject;
        } else {
            $sql = "SELECT * FROM LBPRDDAT/LO2282 WHERE TIPDOC='" . $tipo . "'";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['TIPDOC'] = utf8_encode(trim($row['TIPDOC']));
                $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
                $campos = [];
                if (!empty(trim($row['CAM1']))) {
                    $campos[] = utf8_encode(trim($row['CAM1']));
                }
                if (!empty(trim($row['CAM2']))) {
                    $campos[] = utf8_encode(trim($row['CAM2']));
                }
                if (!empty(trim($row['CAM3']))) {
                    $campos[] = utf8_encode(trim($row['CAM3']));
                }
                if (!empty(trim($row['CAM4']))) {
                    $campos[] = utf8_encode(trim($row['CAM4']));
                }
                if (!empty(trim($row['CAM5']))) {
                    $campos[] = utf8_encode(trim($row['CAM5']));
                }
                if (!empty(trim($row['CAM6']))) {
                    $campos[] = utf8_encode(trim($row['CAM6']));
                }
                if (!empty(trim($row['CAM7']))) {
                    $campos[] = utf8_encode(trim($row['CAM7']));
                }
                if (!empty(trim($row['CAM8']))) {
                    $campos[] = utf8_encode(trim($row['CAM8']));
                }
                if (!empty(trim($row['CAM9']))) {
                    $campos[] = utf8_encode(trim($row['CAM9']));
                }
                if (!empty(trim($row['CAM10']))) {
                    $campos[] = utf8_encode(trim($row['CAM10']));
                }
                $row['CAMPOS'] = implode('/', $campos);

                $filteredRow = [
                    'TIPDOC' => $row['TIPDOC'],
                    'DESCRP' => $row['DESCRP'],
                    'CAMPOS' => $row['CAMPOS']
                ];
                $arrayResult[$i] = $filteredRow;
                $i++;
            }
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
    private function listDepartamentos(): array
    {
        $sql = "SELECT SECDEP, SECCOD, CONCAT(CONCAT(CONCAT(SECDEP, ' '), CONCAT(SECCOD, ' ')), SECDES) AS SECDES, SECDES AS SECDES2
        FROM LBPRDDAT/SECARC ORDER BY CASE WHEN SECDEP = 60 THEN 0 ELSE 1 END, SECDEP, SECCOD";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['SECDEP'] = utf8_encode(trim($row['SECDEP']));
            $row['SECCOD'] = utf8_encode(trim($row['SECCOD']));
            $row['SECDES'] = utf8_encode(trim($row['SECDES']));
            $row['SECDES2'] = utf8_encode(trim($row['SECDES2']));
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
    private function listDepartamentosUsuarios(string $usuario): array
    {
        $sql = "SELECT T2.SECDEP, T2.SECCOD, CONCAT(CONCAT(CONCAT(T2.SECDEP, ' '),
        CONCAT(T2.SECCOD, ' ')), T2.SECDES) AS SECDES
        FROM LBPRDDAT/LO2323 AS T1
        INNER JOIN LBPRDDAT/SECARC AS T2
        ON T1.CODSEC=T2.SECDEP AND T1.CODDEP=T2.SECCOD
        WHERE T1.USUREV='$usuario'
        ORDER BY CASE WHEN SECDEP = 60 THEN 0 ELSE 1 END, SECDEP, SECCOD";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['SECDEP'] = utf8_encode(trim($row['SECDEP']));
            $row['SECCOD'] = utf8_encode(trim($row['SECCOD']));
            $row['SECDES'] = utf8_encode(trim($row['SECDES']));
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
    public function getOrdenes(array $data): array
    {
        $cia = $data['CIA'];
        $fac = $data['FAC'];
        $tipo = $data['TIPO'];
        $apl = $data['APL'];
        $provArray = [];
        if (!empty($data['PROV'])) {
            $provArray = explode('-', $data['PROV']);
        }
        /* $modulo="";
        //Obtienendo Aplicacion
       $sqlAPL="SELECT MODULO FROM LBPRDDAT/LO2295 WHERE TIPWEB='$apl' GROUP BY MODULO FETCH FIRST 1 ROWS ONLY";
        $resultAPL = odbc_exec($this->db->getConnection(), $sqlAPL);
        while ($row = odbc_fetch_array($resultAPL)) {
           $modulo=utf8_encode(trim($row['MODULO']));
        }*/
        //Buscando si existe en el LO2404
        $ordenes = [];
        if ($cia != "" && $fac != "" && $tipo != "" && $apl != "" && ($tipo == 1 || $tipo == 2)) {
            //$sql="SELECT ORDEN FROM LBPRDDAT/LO2391 WHERE CODCIA='$cia' AND APLICA='$apl' AND FACTUR='$fac' AND TIPFAC='$tipo'";
            $sql = "SELECT ORDEN FROM LBPRDDAT/LO2391 AS T1 INNER JOIN LBPRDDAT/LO1094 AS T2
        ON T1.ORDEN=T2.ORDCOM WHERE T1.CODCIA='$cia' AND T1.APLICA='$apl' AND T1.FACTUR='$fac' AND T1.TIPFAC='$tipo' AND T2.CIUDAD=" . intval($provArray[0]) . " AND T2.PROVEE=" . intval($provArray[1]) . "";
            $result = odbc_exec($this->db->getConnection(), $sql);
            while ($row = odbc_fetch_array($result)) {
                array_push($ordenes, $row['ORDEN']);
            }
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            if (count($ordenes) > 1) {
                return ["code" => 200, "data" => $ordenes];
            } else {
                return ["code" => 500, "message" => "No es una factura con varias ordenes"];
            }
        }
        return ["code" => 500, "message" => "No es una factura con varias ordenes"];
    }

    public function getRelacion(array $data): array
    {
        $tipdoc = $data['TIPDOC'];

        $sql = "SELECT TIPDO1,TIPDO2 FROM LBPRDDAT/LO2409 WHERE TIPDO1='$tipdoc'";
        $result = odbc_exec($this->db->getConnection(), $sql);

        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['TIPDO1'] = utf8_encode(trim($row['TIPDO1']));
            $row['TIPDO2'] = utf8_encode(trim($row['TIPDO2']));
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
    public function validateDocument(array $data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        if ($data['TIPDOC'] != 'FAM') {
            return ["code" => 200, "message" => 'Este documento puede digitalizarse'];
        }

        $sql = "SELECT COUNT(*) AS COUN FROM LBPRDDAT/LO2281 WHERE TIPDOC='" . $data['TIPDOC'] . "' AND CAM1='" . $data['CAM1'] . "' AND CAM2='" . $data['CAM2'] . "' AND CAM3='" . $data['CAM3'] . "' AND CAM4='" . $data['CAM4'] . "' AND CAM5='" . $data['CAM5'] . "' AND CAM6='" . $data['CAM6'] . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $coun = 0;
        while ($row = odbc_fetch_array($result)) {
            $coun = $row['COUN'];
        }
        if ($coun > 0) {
            return ["code" => 500, "message" => 'Este documento ya ha sido digitalizado.'];
        }
        return ["code" => 200, "message" => 'Este documento puede digitalizarse'];
    }
}
function saveDoc($fileName, $base64Image, $destinationFolder, $depa, $seccion)
{
    $allowedExtensions = ['pdf', 'jpeg', 'jpg', 'png'];

    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if (!in_array($fileExtension, $allowedExtensions)) {
        return false;
    }

    if (in_array($fileExtension, ['jpeg', 'jpg', 'png'])) {
        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
    } elseif ($fileExtension == 'pdf') {
        $imageData = base64_decode($base64Image);
    }

    $folderPath = $destinationFolder;
    $baseName = pathinfo($fileName, PATHINFO_FILENAME);
    $counter = 1;
    $newFileName = $fileName;

    while (file_exists($folderPath . '/' . $newFileName)) {
        $newFileName = $baseName . '-' . $counter . '.' . $fileExtension;
        $counter++;
    }

    $filePath = $folderPath . '/' . $newFileName;
    $fileSaved = file_put_contents($filePath, $imageData);
    $filePath = "/Documentos/" . $depa . "/" . $seccion . "/" . $newFileName;

    if ($fileSaved !== false) {
        return $filePath;
    } else {
        return false;
    }
}
function isBase64($string)
{
    if (base64_decode($string, true) !== false && preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $string)) {
        return true;
    }
    return false;
}
?>