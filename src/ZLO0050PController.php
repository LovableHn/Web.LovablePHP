<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
class ZLO0050PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request): void
    {
        switch ($request) {
            case "FechaProceso":
                echo json_encode($this->fetchProceso());
                break;
            case "ListClientes":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->listClientes($data));
                break;
            case "ListMaterial":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->listMaterial($data));
                break;
            case "ListOrdenes":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->listOrdenes($data));
                break;
            case "FindOrder":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->findOrder($data));
                break;
            case "SaveOrder":
                echo json_encode($this->saveOrder($_POST));
                break;
            case "DelOrder":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->delOrder($data));
                break;
            case "SendEmail":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->sendEmail($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    public function fetchProceso(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $sql = 'SELECT CODCIA, ANOPRO, MESPRO FROM LBPRDDAT/lo0632 WHERE CODCIA=1';
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['ANOPRO'] = trim(utf8_encode($row['ANOPRO']));
            $row['MESPRO'] = str_pad(trim(utf8_encode($row['MESPRO'])), 2, '0', STR_PAD_LEFT);
            //$row['MESPRO'] = 5;
            $arrayResult[$i] = $row;
            $i++;
        }
        return ["code" => 200, "data" => $arrayResult];
    }
    private function listClientes($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');
        //Paginacion
        if (isset($data['draw'])) {
            $draw = intval($data['draw']);
        } else {
            $draw = 1;
        }
        if (isset($data['start'])) {
            $start = intval($data['start']);
        } else {
            $start = 1;
        }
        if (isset($data['length'])) {
            $length = intval($data['length']);
        } else {
            $length = 1;
        }
        $columns = [];
        if (isset($data['columns'])) {
            $columns = $data['columns'];
        }
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $currentPage = floor($start / $length) + 1;
        $offset = ($currentPage - 1) * $length;
        $limit = $length;

        $whereSearch = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty(trim($searchValue))) {
                if (!empty($whereSearch)) {
                    $whereSearch .= " AND ";
                } else {
                    $whereSearch = "WHERE ";
                }
                switch ($index) {
                    case 0:
                        $whereSearch .= " MAEC19 LIKE '%" . $searchValue . "%'";
                        break;
                    case 1:
                        $whereSearch .= " MAENU3 LIKE '%" . $searchValue . "%'";
                        break;
                    case 2:
                        $whereSearch .= " MAENO4 LIKE '%" . $searchValue . "%'";
                        break;
                    case 3:
                        $whereSearch .= " CIUDES LIKE '%" . $searchValue . "%'";
                        break;
                }
            }
        }
        $sql = "SELECT MAEC19,MAENU3,MAENO4,MAE003,CIUDAD,CIUDES,ROWNUMBER,TOTALROWS
                FROM (SELECT MAEC19,MAENU3,MAENO4,MAE003,CIUDAD,CIUDES,
                ROW_NUMBER() OVER(ORDER BY MAEC19,MAENU3) AS ROWNUMBER,
                COUNT(*) OVER() AS TOTALROWS
                FROM LBPRDDAT/MAEA02 AS T1
                INNER JOIN LBPRDDAT/LO1547 AS T2 ON T1.MAEC19 = T2.CODTIP
                AND T1.MAENU3 = T2.CODCLI
                INNER JOIN LBPRDDAT/CIUARC AS T3 ON T1.MAE003 = T3.CIUCO1
                AND T2.CIUDAD = T3.CIUCOD
                $whereSearch
                GROUP BY MAEC19,MAENU3,MAENO4,MAE003,CIUDAD,CIUDES) AS T
                WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['MAEC19'] = trim(utf8_encode($row['MAEC19']));
            $row['MAENU3'] = trim(utf8_encode($row['MAENU3']));
            $row['MAENO4'] = trim(utf8_encode($row['MAENO4']));
            $row['MAE003'] = trim(utf8_encode($row['MAE003']));
            $row['CIUDAD'] = trim(utf8_encode($row['CIUDAD']));
            $row['CIUDES'] = trim(utf8_encode($row['CIUDES']));
            $row['ROWNUMBER'] = trim(utf8_encode($row['ROWNUMBER']));
            $recordTotal = trim(utf8_encode($row['TOTALROWS']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "draw" => $draw,
                "recordsTotal" => $recordTotal,
                "recordsFiltered" => $recordTotal,
                "data" => $arrayResult
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function listMaterial($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');
        //Paginacion
        if (isset($data['draw'])) {
            $draw = intval($data['draw']);
        } else {
            $draw = 1;
        }
        if (isset($data['start'])) {
            $start = intval($data['start']);
        } else {
            $start = 1;
        }
        if (isset($data['length'])) {
            $length = intval($data['length']);
        } else {
            $length = 1;
        }
        $columns = [];
        if (isset($data['columns'])) {
            $columns = $data['columns'];
        }
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $currentPage = floor($start / $length) + 1;
        $offset = ($currentPage - 1) * $length;
        $limit = $length;

        $whereSearch = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty(trim($searchValue))) {
                if (!empty($whereSearch)) {
                    $whereSearch .= " AND ";
                } else {
                    $whereSearch = "WHERE ";
                }
                switch ($index) {
                    case 0:
                        $whereSearch .= " CODTIP LIKE '%" . $searchValue . "%'";
                        break;
                    case 1:
                        $whereSearch .= " DESTIP LIKE '%" . $searchValue . "%'";
                        break;
                }
            }
        }
        $sql = "SELECT CODTIP,DESTIP,ROWNUMBER,TOTALROWS
                FROM (SELECT CODTIP, DESTIP,
                ROW_NUMBER() OVER(ORDER BY CODTIP) AS ROWNUMBER,
                COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO0778
                $whereSearch) AS T
                WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODTIP'] = trim(utf8_encode($row['CODTIP']));
            $row['DESTIP'] = trim(utf8_encode($row['DESTIP']));
            $row['ROWNUMBER'] = trim(utf8_encode($row['ROWNUMBER']));
            $recordTotal = trim(utf8_encode($row['TOTALROWS']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "draw" => $draw,
                "recordsTotal" => $recordTotal,
                "recordsFiltered" => $recordTotal,
                "data" => $arrayResult
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function listOrdenes($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $anopro = $data['anopro'];
        $mespro = $data['mespro'];
        date_default_timezone_set('America/Tegucigalpa');
        //Paginacion
        if (isset($data['draw'])) {
            $draw = intval($data['draw']);
        } else {
            $draw = 1;
        }
        if (isset($data['start'])) {
            $start = intval($data['start']);
        } else {
            $start = 1;
        }
        if (isset($data['length'])) {
            $length = intval($data['length']);
        } else {
            $length = 1;
        }
        $columns = [];
        if (isset($data['columns'])) {
            $columns = $data['columns'];
        }
        if (isset($data['order'])) {
            $order = $data['order'];
        }
        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }
        $currentPage = floor($start / $length) + 1;
        $offset = ($currentPage - 1) * $length;
        $limit = $length;

        $whereSearch = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty(trim($searchValue))) {
                if (!empty($whereSearch)) {
                    $whereSearch .= " AND ";
                } else {
                    $whereSearch = "WHERE ";
                }
                switch ($index) {
                    case 0:
                        $whereSearch .= " ORDEN LIKE '" . $searchValue . "%'";
                        break;
                    case 1:
                        $whereSearch .= " FECTRA='" . str_replace('-', '', $searchValue) . "'";
                        break;
                    case 2:
                        $whereSearch .= " FECEN1='" . str_replace('-', '', $searchValue) . "'";
                        break;
                    case 3:
                        $whereSearch .= " CLIENTE LIKE '%" . $searchValue . "%'";
                        break;
                }
            }
        }

        $sql = "SELECT CODCIA,ANOPRO,MESPRO,NUMTRA,FECTRA,FECEN1,CODCL1,CODCL2,MAENO4,CLIENTE,ORDEN,ESTADO,
                ROWNUMBER,TOTALROWS FROM (
                SELECT CODCIA,ANOPRO,MESPRO,NUMTRA,FECTRA,FECEN1,CODCL1,CODCL2,MAENO4,CLIENTE,ORDEN,ESTADO,
                ROW_NUMBER() OVER(ORDER BY CODCIA,ANOPRO,MESPRO,NUMTRA) AS ROWNUMBER,
                COUNT(*) OVER() AS TOTALROWS FROM (
                SELECT CODCIA,ANOPRO,MESPRO,
                NUMTRA,FECTRA,FECEN1,CODCL1,CODCL2,MAENO4,ESTADO,
                COALESCE(CODCL1||' '||CODCL2||' '||MAENO4,'') AS CLIENTE,
                (SUBSTRING(ANOPRO, 3, 2)||LPAD(MESPRO, 2, '0')||LPAD(NUMTRA, 5, '0')) AS ORDEN
                FROM LBPRDDAT/LO0775 AS T1
                LEFT JOIN LBPRDDAT / MAEA02 AS T2 ON T1.CODCL1 = T2.MAEC19
                AND T1.CODCL2 = T2.MAENU3
                WHERE ANOPRO = $anopro AND MESPRO = $mespro AND ESTADO = ' ') AS T
                $whereSearch) AS T
                WHERE ROWNUMBER BETWEEN $offset + 1 AND $offset + $limit";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['ANOPRO'] = trim(utf8_encode($row['ANOPRO']));
            $row['MESPRO'] = trim(utf8_encode($row['MESPRO']));
            $row['NUMTRA'] = trim(utf8_encode($row['NUMTRA']));
            $row['ORDEN'] = trim(utf8_encode($row['ORDEN']));
            $row['FECTRA'] = trim(utf8_encode($row['FECTRA']));
            $row['FECEN1'] = trim(utf8_encode($row['FECEN1']));
            $row['CODCL1'] = trim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = trim(utf8_encode($row['CODCL2']));
            $row['MAENO4'] = mb_convert_encoding(trim($row['MAENO4']), 'UTF-8', 'ISO-8859-1');
            $row['CLIENTE'] = mb_convert_encoding(trim($row['CLIENTE']), 'UTF-8', 'ISO-8859-1');
            $row['ESTADO'] = trim(utf8_encode($row['ESTADO']));
            $recordTotal = trim(utf8_encode($row['TOTALROWS']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "draw" => $draw,
                "recordsTotal" => $recordTotal,
                "recordsFiltered" => $recordTotal,
                "data" => $arrayResult
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function findOrder($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $ano = $data['ano'];
        $mes = $data['mes'];
        $numtra = $data['numtra'];
        $sql = "SELECT T1.CODCIA, T1.ANOPRO, T1.MESPRO, T1.NUMTRA, T1.FECTRA, T1.FECEN1, T1.TIPIMP,
                T1.CODCL1, T1.CODCL2, T1.TIPMAT, T1.CODPAI, T1.CODCIU, T1.ORIEVH, T1.ANCVIS, T1.LARVIS,
                T1.ANCMAR, T1.LARMAR, T1.CANTID, T1.PATHFO, T1.DESCR1, T1.DESCR2, T1.DESCR3, T1.USUGRA,
                T1.FECGRA, T1.HORGRA, T1.ESTADO, T1.USUAUT, T1.FECAUT, T1.HORAUT, T1.FECENT, T1.HORENT,
                COALESCE(T2.MAENO4,'') MAENO4,COALESCE(T2.MAE003,'') MAE003,COALESCE(T3.CIUDAD,'') CIUDAD,COALESCE(T4.CIUDES,'') CIUDES,
                COALESCE(T1.CODCL1||' '||T1.CODCL2||' '||T2.MAENO4,'') AS CLIENTE,
                (SUBSTRING(T1.ANOPRO, 3, 2)||LPAD(T1.MESPRO, 2, '0')||LPAD(T1.NUMTRA, 5, '0')) AS ORDEN,
                COALESCE(T1.TIPMAT||' '||T5.DESTIP,'') DESTIP
                FROM
                LBPRDDAT/LO0775 AS T1 LEFT JOIN LBPRDDAT/MAEA02 AS T2
                ON T2.MAEC19 = T1.CODCL1 AND T2.MAENU3 = T1.CODCL2
                LEFT JOIN LBPRDDAT/LO1547 AS T3 ON T2.MAEC19 = T3.CODTIP AND T2.MAENU3 = T3.CODCLI
                LEFT JOIN LBPRDDAT/CIUARC AS T4 ON T2.MAE003 = T4.CIUCO1 AND T3.CIUDAD = T4.CIUCOD
                LEFT JOIN LBPRDDAT/LO0778 AS T5 ON T1.TIPMAT = T5.CODTIP
                WHERE T1.ANOPRO=$ano AND T1.MESPRO=$mes AND T1.NUMTRA=$numtra";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ORDEN'] = trim(utf8_encode($row['ORDEN']));
            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['ANOPRO'] = trim(utf8_encode($row['ANOPRO']));
            $row['MESPRO'] = trim(utf8_encode($row['MESPRO']));
            $row['NUMTRA'] = trim(utf8_encode($row['NUMTRA']));
            $row['FECTRA'] = trim(utf8_encode($row['FECTRA']));
            $row['FECEN1'] = trim(utf8_encode($row['FECEN1']));
            $row['TIPIMP'] = trim(utf8_encode($row['TIPIMP']));
            $row['CODCL1'] = trim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = trim(utf8_encode($row['CODCL2']));
            $row['MAENO4'] = trim(utf8_encode($row['MAENO4']));
            $row['CLIENTE'] = trim(utf8_encode($row['CLIENTE']));
            $row['MAE003'] = trim(utf8_encode($row['MAE003']));
            $row['CIUDAD'] = trim(utf8_encode($row['CIUDAD']));
            $row['CIUDES'] = trim(utf8_encode($row['CIUDES']));
            $row['TIPMAT'] = trim(utf8_encode($row['TIPMAT']));
            $row['MATERIAL'] = trim(utf8_encode($row['DESTIP']));
            $row['CODPAI'] = trim(utf8_encode($row['CODPAI']));
            $row['CODCIU'] = trim(utf8_encode($row['CODCIU']));
            $row['ORIEVH'] = trim(utf8_encode($row['ORIEVH']));
            $row['ANCVIS'] = trim(utf8_encode($row['ANCVIS']));
            $row['LARVIS'] = trim(utf8_encode($row['LARVIS']));
            $row['ANCMAR'] = trim(utf8_encode($row['ANCMAR']));
            $row['LARMAR'] = trim(utf8_encode($row['LARMAR']));
            $row['CANTID'] = trim(utf8_encode($row['CANTID']));
            $row['PATHFO'] = trim(utf8_encode($row['PATHFO']));
            if (substr($row['PATHFO'], 0, 1) !== '/') {
                $row['PATHFO'] = '';
            }
            $row['DESCR1'] = trim(utf8_encode($row['DESCR1']));
            $row['DESCR2'] = trim(utf8_encode($row['DESCR2']));
            $row['DESCR3'] = trim(utf8_encode($row['DESCR3']));
            $row['DESCRLRG'] = $row['DESCR1'] . ' ' . $row['DESCR2'] . ' ' . $row['DESCR3'];
            $row['USUGRA'] = trim(utf8_encode($row['USUGRA']));
            $row['FECGRA'] = trim(utf8_encode($row['FECGRA']));
            $row['HORGRA'] = trim(utf8_encode($row['HORGRA']));
            $row['ESTADO'] = trim(utf8_encode($row['ESTADO']));
            $row['USUAUT'] = trim(utf8_encode($row['USUAUT']));
            $row['FECAUT'] = trim(utf8_encode($row['FECAUT']));
            $row['HORAUT'] = trim(utf8_encode($row['HORAUT']));
            $row['FECENT'] = trim(utf8_encode($row['FECENT']));
            $row['HORENT'] = trim(utf8_encode($row['HORENT']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    private function saveOrder($formData): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');
        $usugra = $_POST['usugra'];
        $anopro = $_POST['anopro'];
        $mespro = $_POST['mespro'];
        $transa = $_POST['transa'];
        $fectra = $_POST['fectra'];
        $fecent = $_POST['fecent'];
        $codcli = $_POST['codcli'];
        $ciudad = $_POST['ciudad'];
        $codmat = $_POST['codmat'];
        $codtip = $_POST['codtip'];
        $cantid = $_POST['cantid'];
        $descrp = mb_convert_encoding(mb_strtolower($_POST['descrp'], 'UTF-8'), 'ISO-8859-1', 'UTF-8');
        $arvian = $_POST['arvian'];
        $arvila = $_POST['arvila'];
        $armaan = $_POST['armaan'];
        $armala = $_POST['armala'];
        $codtip = $_POST['codtip'];
        $codhor = $_POST['codhor'];
        //DIVIDIENDO EL CLIENTE
        $codcl1 = $codcli == '' ? 0 : explode('-', $codcli)[0];
        $codcl2 = $codcli == '' ? 0 : explode('-', $codcli)[1];
        //DIVIDIENDO LA CIUDAD
        $codpai = $ciudad == '' ? 0 : explode('-', $ciudad)[0];
        $codciu = $ciudad == '' ? 0 : explode('-', $ciudad)[1];
        //DIVIDIENDO LA DESCRIPCION
        $desc1 = '';
        $desc2 = '';
        $desc3 = '';

        if (strlen($descrp) <= 99) {
            $desc1 = $descrp;
        } elseif (strlen($descrp) <= 198) {
            $desc1 = substr($descrp, 0, 99);
            $desc2 = substr($descrp, 99, 99);
        } else {
            $desc1 = substr($descrp, 0, 99);
            $desc2 = substr($descrp, 99, 99);
            $desc3 = substr($descrp, 198, 99);
        }
        if ($transa == "") {
            //ENCONTRANDO EL ID DE TRANSACCIÓN
            $id = 0;
            $sqlFind = "SELECT CODCIA,ANOPRO,MESPRO,COALESCE(MAX(NUMTRA),1) AS NUMTRA
                    FROM LBPRDDAT/LO0775
                    WHERE CODCIA=1 AND ANOPRO=$anopro AND MESPRO=$mespro
                    GROUP BY CODCIA,ANOPRO,MESPRO";
            $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
            while ($row = odbc_fetch_array($resultFind)) {
                $id = intval($row['NUMTRA']);
            }
            $id++;
            $nameFile = "" . substr($anopro, 2, 2) . "" . str_pad($mespro, 2, '0', STR_PAD_LEFT) . "" . str_pad($id, 5, '0', STR_PAD_LEFT) . "";
            $imagePath = "";
            if (isset($_FILES['imagen'])) {
                $file = $_FILES['imagen'];
                $uploadDirectory = 'E:\\Documentos\\Ordenes\\';
                $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newFileName = $nameFile . '.' . $fileExtension;
                $uploadPath = $uploadDirectory . $newFileName;
                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $imagePath = '/Documentos/Ordenes/' . $newFileName;
                }
            }
            //INSERTANDO LA ORDEN
            $sql = "INSERT INTO LBPRDDAT/LO0775 (CODCIA, ANOPRO, MESPRO, NUMTRA,FECTRA,
            FECEN1, TIPIMP, CODCL1, CODCL2, TIPMAT, CODPAI, CODCIU,ORIEVH, ANCVIS,
            LARVIS, ANCMAR, LARMAR, CANTID, PATHFO, DESCR1,DESCR2, DESCR3, USUGRA,
            FECGRA, HORGRA,ESTADO, USUAUT, FECAUT, HORAUT, FECENT, HORENT) 
            VALUES('1', '$anopro', '$mespro', '$id', '" . str_replace('-', '', $fectra) . "',
            '" . str_replace('-', '', $fecent) . "','$codtip', '$codcl1', '$codcl2', '$codmat', 
            '$codpai', '$codciu', '$codhor', '$arvian', '$arvila', '$armaan', '$armala', '$cantid','$imagePath','$desc1', '$desc2', '$desc3', 
            '$usugra', '" . date("Ymd") . "','" . date("His") . "','','',0,0,0,0)";
            $result = odbc_exec($this->db->getConnection(), $sql);
            sleep(3);
            $this->sendEmail($anopro, $mespro, $id);
            sleep(3);
        } else {
            $id = intval(substr($transa, 4, 5));
            //ACTUALIZANDO
            $sql = "UPDATE LBPRDDAT/LO0775 
                    SET FECTRA='" . str_replace('-', '', $fectra) . "',
                    FECEN1='" . str_replace('-', '', $fecent) . "',
                    TIPIMP='$codtip',
                    CODCL1='$codcl1',
                    CODCL2='$codcl2',
                    TIPMAT='$codmat',
                    CODPAI='$codpai',
                    CODCIU='$codciu',
                    ORIEVH='$codhor',
                    ANCVIS='$arvian',
                    LARVIS='$arvila',
                    ANCMAR='$armaan',
                    LARMAR='$armala',
                    CANTID='$cantid',
                    DESCR1='$desc1',
                    DESCR2='$desc2',
                    DESCR3='$desc3',
                    USUGRA='$usugra',
                    FECGRA='" . date("Ymd") . "',
                    HORGRA='" . date("His") . "'
                    WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$id";
            $result = odbc_exec($this->db->getConnection(), $sql);
        }
        return ["code" => 200];
    }
    private function delOrder($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $anopro = $data['anopro'];
        $mespro = $data['mespro'];
        $numtra = $data['numtra'];
        $sqlDocu = "SELECT PATHFO FROM LBPRDDAT/LO0775 WHERE ANOPRO='$anopro' AND MESPRO='$mespro' AND NUMTRA='$numtra'";
        $resultDocu = odbc_exec($this->db->getConnection(), $sqlDocu);
        $path = '';
        while ($row = odbc_fetch_array($resultDocu)) {
            if (trim($row['PATHFO']) != '') {
                $path = 'E:' . trim($row['PATHFO']);
            }
        }
        if ($path != "") {
            $path = str_replace('/', '\\', $path);
            if (file_exists($path)) {
                if (unlink($path)) {
                    $sql = "DELETE FROM LBPRDDAT/LO0775 WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra";
                    $result = odbc_exec($this->db->getConnection(), $sql);
                    return ["code" => 200];
                } else {
                    return ["code" => 500];
                }
            }
        } else {
            $sql = "DELETE FROM LBPRDDAT/LO0775 WHERE ANOPRO=$anopro AND MESPRO=$mespro AND NUMTRA=$numtra";
            $result = odbc_exec($this->db->getConnection(), $sql);
        }
        return ["code" => 200];
    }
    public function sendEmail(string $ano, string $mes, string $numtra): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $sql = "SELECT 
                (SUBSTRING(T1.ANOPRO, 3, 2)||LPAD(T1.MESPRO, 2, '0')||LPAD(T1.NUMTRA, 5, '0')) AS ORDEN,
                T1.TIPIMP, COALESCE(T1.CODCL1||' '||T1.CODCL2||' '||T2.MAENO4,'') AS CLIENTE,
                T1.ORIEVH,T1.FECEN1,COALESCE(T1.TIPMAT||' '||T5.DESTIP,'') DESTIP,
                T1.ANCVIS, T1.LARVIS,T1.ANCMAR, T1.LARMAR,T1.CANTID,T1.FECEN1,T1.DESCR1,T1.DESCR2,T1.DESCR3,
                T1.PATHFO,COALESCE(T3.CIUDAD,'') CIUDAD,COALESCE(T4.CIUDES,'') CIUDES
                FROM
                LBPRDDAT/LO0775 AS T1 LEFT JOIN LBPRDDAT/MAEA02 AS T2
                ON T2.MAEC19 = T1.CODCL1 AND T2.MAENU3 = T1.CODCL2
                LEFT JOIN LBPRDDAT/LO1547 AS T3 ON T2.MAEC19 = T3.CODTIP AND T2.MAENU3 = T3.CODCLI
                LEFT JOIN LBPRDDAT/CIUARC AS T4 ON T2.MAE003 = T4.CIUCO1 AND T3.CIUDAD = T4.CIUCOD
                LEFT JOIN LBPRDDAT/LO0778 AS T5 ON T1.TIPMAT = T5.CODTIP
                WHERE T1.ANOPRO=$ano AND T1.MESPRO=$mes AND T1.NUMTRA=$numtra";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ORDEN'] = trim(utf8_encode($row['ORDEN']));
            $row['TIPIMP'] = trim(utf8_encode($row['TIPIMP']));
            $row['CLIENTE'] = trim(utf8_encode($row['CLIENTE']));
            $row['ORIEVH'] = trim(utf8_encode($row['ORIEVH']));
            $row['DESTIP'] = trim(utf8_encode($row['DESTIP']));
            $row['ANCVIS'] = trim(utf8_encode($row['ANCVIS']));
            $row['LARVIS'] = trim(utf8_encode($row['LARVIS']));
            $row['ANCMAR'] = trim(utf8_encode($row['ANCMAR']));
            $row['LARMAR'] = trim(utf8_encode($row['LARMAR']));
            $row['CANTID'] = trim(utf8_encode($row['CANTID']));
            $row['FECEN1'] = trim(utf8_encode($row['FECEN1']));
            $row['DESCR1'] = trim(utf8_encode($row['DESCR1']));
            $row['DESCR2'] = trim(utf8_encode($row['DESCR2']));
            $row['DESCR3'] = trim(utf8_encode($row['DESCR3']));
            $row['DESCRLRG'] = $row['DESCR1'] . ' ' . $row['DESCR2'] . ' ' . $row['DESCR3'];
            $row['PATHFO'] = trim(utf8_encode($row['PATHFO']));
            if (substr($row['PATHFO'], 0, 1) !== '/') {
                $row['PATHFO'] = '';
            }
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            $htmlContent = file_get_contents(__DIR__ . "/ordenes/orden.html");
            $tipoImp = "";
            switch ($arrayResult[0]['TIPIMP']) {
                case 'C':
                    $tipoImp = "Distribuidores";
                    break;
                case 'T':
                    $tipoImp = "Trabajo interno";
                    break;
                case 'V':
                    $tipoImp = "Vitrina";
                    break;
                case 'P':
                    $tipoImp = "Prueba";
                    break;
                case 'I':
                    $tipoImp = "Cambio de imagen";
                    break;
                case 'A':
                    $tipoImp = "Varios";
                    break;
            }
            $orien = "";
            if ($arrayResult[0]['ORIEVH'] == "V") {
                $orien = "Vertical";
            } else {
                $orien = "Horizontal";
            }

            $htmlContent = str_replace("{numord}", $arrayResult[0]['ORDEN'], $htmlContent);
            $htmlContent = str_replace("{tipo_impresion}", $tipoImp, $htmlContent);
            $htmlContent = str_replace("{nombre_cliente}", $arrayResult[0]['CLIENTE'], $htmlContent);
            $htmlContent = str_replace("{orientacion}", $orien, $htmlContent);
            $htmlContent = str_replace("{material}", $arrayResult[0]['DESTIP'], $htmlContent);
            $htmlContent = str_replace("{anvisible}", $arrayResult[0]['ANCVIS'], $htmlContent);
            $htmlContent = str_replace("{larvisible}", $arrayResult[0]['LARVIS'], $htmlContent);
            $htmlContent = str_replace("{anmargen}", $arrayResult[0]['ANCMAR'], $htmlContent);
            $htmlContent = str_replace("{larmargen}", $arrayResult[0]['LARMAR'], $htmlContent);
            $htmlContent = str_replace("{cantidad}", $arrayResult[0]['CANTID'], $htmlContent);
            $htmlContent = str_replace("{fecent}", $this->formatFecha($arrayResult[0]['FECEN1']), $htmlContent);
            $htmlContent = str_replace("{descripcion}", $arrayResult[0]['DESCRLRG'], $htmlContent);
            $lblFoto = "";
            $urlDoc = "";
            if ($arrayResult[0]['PATHFO'] == "") {
                $lblFoto = "** Nota: Orden de producción sin fotografía **";
            } else {
                $urlDoc = "E:" . trim($arrayResult[0]['PATHFO']);
            }
            $htmlContent = str_replace("{fotografia}", $lblFoto, $htmlContent);

            //EMAILS
            $sqlEmails = "SELECT CORELE FROM LBPRDDAT/LO0776";
            $resultEmails = odbc_exec($this->db->getConnection(), $sqlEmails);

            $mail = new PHPMailer(true);
            try {
                //$mail->SMTPDebug = SMTP::DEBUG_SERVER;
                $mail->SMTPDebug = 0;
                $mail->isSMTP();
                $mail->Host = 'Mail.lovablehn.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'notificacion@lovablehn.com';
                $mail->Password = 'LovaHN4568';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = 465;
                $mail->setFrom('notificacion@lovablehn.com', 'Notificaciones Lovable');
                while ($row = odbc_fetch_array($resultEmails)) {
                    $mail->addAddress(trim(utf8_encode($row['CORELE'])));
                }
                $mail->CharSet = 'UTF-8';
                $mail->isHTML(true);
                $mail->Subject = "O/Prod.Arte #: " . $arrayResult[0]['ORDEN'] . " - Cliente: " . $arrayResult[0]['CLIENTE'] . "";
                $mail->Body = $htmlContent;
                if (!empty($urlDoc) && file_exists($urlDoc)) {
                    $mail->addAttachment($urlDoc);
                }
                $mail->send();

                $arrayResult = ["message" => 'Message has been sent'];
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 200, "data" => $arrayResult];
            } catch (Exception $e) {
                $arrayResult = ["message" => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"];
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500, "data" => $arrayResult];
            }
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    public function formatFecha($fechaStr)
    {
        if ($fechaStr === '0' || trim($fechaStr) === '') {
            return ' ';
        }
        $fechaStr = str_pad($fechaStr, 8, '0', STR_PAD_LEFT);
        $año = substr($fechaStr, 0, 4);
        $mes = substr($fechaStr, 4, 2);
        $dia = substr($fechaStr, 6, 2);
        return "$dia/$mes/$año";
    }

}