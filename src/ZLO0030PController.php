<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
class ZLO0030PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request, string $codcli, string $sendCliente): void
    {
        switch ($request) {
            case "SEND":
                echo json_encode($this->SEND($codcli, $sendCliente));
                break;
            case "ListClientesAsync":
                echo json_encode($this->listClientesAsync());
                break;
            case "GetDeta":
                echo json_encode($this->GetDeta($codcli));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function GetDeta(string $codcli): array
    {
        $sql = "SELECT NOMCLI, SITWEB, CODCLI, EMAIL FROM LBPRDDAT/LO1145 WHERE CODCLI=$codcli";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['NOMCLI'] = utf8_encode(trim($row['NOMCLI']));
            $row['SITWEB'] = utf8_encode(trim($row['SITWEB']));
            $row['CODCLI'] = utf8_encode(trim($row['CODCLI']));
            $row['EMAIL'] = utf8_encode(trim($row['EMAIL']));
            $row['TIPO'] = str_replace("Venta en Linea ", "", str_replace("Catalogo ", "", $row['SITWEB']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult, "sql" => $sql];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function SEND(string $codcli, string $sendCliente): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        error_reporting(0); 
        $theError = false;  
        set_error_handler(function($errno, $errstr) use (&$theError) {
            $theError = true; 
            return true;  
        });
        //OBTENIEDO DATOS DE ENCABEZADO
        $cliente = '';
        $emailCliente = '';
        $tipo = '';
        $sitweb = '';
        $emailEnvio = '';
        $emailPwd = '';
        $compania = '';
        $clieEmail2 = '';
        $logo = '';
        $codcliBase64 = base64_encode($codcli);
        $htmlContent = '';
        $responseEnca = $this->GetDeta($codcli);
        $data = $responseEnca['data'];
        foreach ($data as $key => $value) {
            $cliente = $value['NOMCLI'];
            $emailCliente = $value['EMAIL'];
            $tipo = $value['TIPO'];
            $sitweb = trim($value['SITWEB']);
        }
        switch ($sitweb) {
            case 'Venta en Linea HN':
                $compania = 'Lovable de Honduras, S.A. de C.V.';
                $emailEnvio = 'registrotlhn@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
            case 'Venta en Linea CR':
                $compania = 'Lovable Costa Rica, S.A.';
                $emailEnvio = 'registrotlcr@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
            case 'Venta en Linea GT':
                $compania = 'Lovable Guatemala, S.A.';
                $emailEnvio = 'registrotlgt@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
            case 'Venta en Linea SV':
                $compania = 'Lovable de El Salvador, S.A. de C.V.';
                $emailEnvio = 'registrotlsv@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
            case 'Venta en Linea INT':
                $compania = 'Lovable de Honduras, S.A. de C.V.';
                $emailEnvio = 'registrotlint@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
            case 'Venta en Linea NI':
                $compania = 'Lovable Nicaragua';
                $emailEnvio = 'registrotlni@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
            case 'Catalogo HN':
                $compania = 'Lovable de Honduras, S.A. de C.V.';
                $emailEnvio = 'registrovlc@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
            case 'Catalogo CR':
                $compania = 'Lovable Costa Rica, S.A.';
                $emailEnvio = 'registrovlccr2@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
            case 'Catalogo GT':
                $compania = 'Lovable Guatemala, S.A.';
                $emailEnvio = 'registrovlcgt@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
            case 'Catalogo SV':
                $compania = 'Lovable de El Salvador, S.A. de C.V.';
                $emailEnvio = 'registrovlcsv@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
            case 'Catalogo INT':
                $compania = 'Lovable de Honduras, S.A. de C.V.';
                $emailEnvio = 'registrovlc@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
            default:
                $compania = 'Lovable de Honduras, S.A. de C.V.';
                $emailEnvio = 'registrotlhn@lovablehn.com';
                $emailPwd = 'Adminlova2025';
                break;
        }
        $logo = '<a href="https://www.lovable.com.hn/"><img src="https://www.api.lovable.com.hn/uploads/tmp/ImagenCorreos/Encabezado_VXC.png" alt="" style="height:  70px;"></a>';
        //IMPRIMIENDO
        $htmlContent = file_get_contents(__DIR__ . "/clientes/registro.html");
        $htmlContent = str_replace("{compania_logo}", $logo, $htmlContent);
        $htmlContent = str_replace("{nombre_cliente}", $cliente, $htmlContent);
        $htmlContent = str_replace("{email_cliente}", $emailCliente, $htmlContent);
        $htmlContent = str_replace("{email_cliente2}", $emailCliente, $htmlContent);
        $htmlContent = str_replace("{compania_footer}", $compania, $htmlContent);
        restore_error_handler();
        $mail = new PHPMailer(true);
        try {
             if ($theError) {
                throw new Exception("Se detectaron errores previos en el sistema.");
            }
            //$mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $mail->SMTPDebug = 0;
            $mail->isSMTP();
            $mail->Host = 'Mail.lovablehn.com';
            $mail->SMTPAuth = true;
            $mail->Username = $emailEnvio;
            $mail->Password = $emailPwd;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;
            $mail->setFrom($emailEnvio, "Registro " . $compania);
            $mail->addAddress($emailEnvio);
            if ($sendCliente == '1') {
                $mail->addAddress($emailCliente);
            }
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);
            $mail->Subject = 'Bienvenido, ' . $cliente;
            $mail->Body = $htmlContent;
            $mail->send();
            $arrayResult = ["message" => 'Message has been sent'];
            return ["code" => 200,"data" => $arrayResult];
        } catch (Exception $e) {
            $arrayResult=["message" => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"];
            return ["code" => 500,"message"=>"Ha ocurrido un error al enviar el correo"];
        }
    }
    private function listClientesAsync(): array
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
                        $where .= "SITWEB LIKE '%" . $searchValue . "%'";
                        break;
                    case 1:
                        $where .= "CODCLI LIKE '%" . (int) $searchValue . "%'";
                        break;
                    case 2:
                        $where .= "NOMCLI LIKE '%" . $searchValue . "%'";
                        break;

                }
            }
        }

        $sql = "SELECT  SITWEB, CODCLI, NOMCLI,ROWNUM,TOTALROWS FROM
        (SELECT SITWEB, CODCLI, NOMCLI,ROW_NUMBER() OVER (ORDER BY CODCLI,NOMCLI)
        AS RowNum,COUNT(*) OVER() AS TOTALROWS
        FROM LBPRDDAT/LO1145 $where ORDER BY CODCLI,NOMCLI) AS T
        WHERE RowNum BETWEEN $offset + 1 AND $offset + $limit  ";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $data = array();
        $recordTotal = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['SITWEB'] = utf8_encode(trim($row['SITWEB']));
            $row['CODCLI'] = utf8_encode(trim($row['CODCLI']));
            $row['NOMCLI'] = utf8_encode(trim($row['NOMCLI']));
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
    //
}
?>