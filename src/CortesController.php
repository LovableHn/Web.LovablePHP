<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
class CortesController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request): void
    {
        switch ($request) {
            case "Process":
                echo json_encode($this->Process());
                break;
            case "SendEmail":
                echo json_encode($this->sendEmail());
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    public function Process(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $dayValid = date("Ymd", strtotime("-45 days"));
        $sql = "SELECT T1.CODCIA,T1.NUMORD,T1.MARCA,T1.ESTILO,T1.COLOR,
                T1.TALLA,T1.SALDO,T2.FECSAL FROM(SELECT CONC27 CODCIA, CONC28 
                NUMORD, CONM01 MARCA,CONES1 ESTILO, CONC29 COLOR,DETTA3 TALLA,
                SUM(DETSA2*12)+SUM(DETSA3) AS SALDO FROM LBPRDDAT/CONA08 AS T1 
                INNER JOIN LBPRDDAT/DETA0301 AS T2 ON T1.CONC27 = T2.DETC15 AND T1.CONC28 = T2.DETC16
                WHERE (T2.DETSA2>0 OR T2.DETSA3>0) GROUP BY CONC27,CONC28,CONM01,
                CONES1,CONC29,DETTA3 ORDER BY CONC28) AS T1
                INNER JOIN (SELECT CODCIA,NUMORD,MARCA,ESTILO,COLOR,TALLA,MIN(FECSAL) AS FECSAL
                FROM LBPRDDAT/LO088511 GROUP BY CODCIA,NUMORD,MARCA,ESTILO,COLOR,TALLA) AS T2
                ON T1.CODCIA = T2.CODCIA AND T1.NUMORD = T2.NUMORD AND T1.MARCA = T2.MARCA
                AND T1.ESTILO = T2.ESTILO AND T1.COLOR = T2.COLOR AND T1.TALLA = T2.TALLA
                WHERE T2.FECSAL < '$dayValid'
                ORDER BY T1.NUMORD,T1.MARCA,T1.ESTILO,T1.COLOR,T1.TALLA,T2.FECSAL";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $cont = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['NUMORD'] = trim(utf8_encode($row['NUMORD']));
            $row['MARCA'] = trim(utf8_encode($row['MARCA']));
            $row['ESTILO'] = trim(utf8_encode($row['ESTILO']));
            $row['COLOR'] = trim(utf8_encode($row['COLOR']));
            $row['TALLA'] = trim(utf8_encode($row['TALLA']));
            $row['FECSAL'] = intval($row['FECSAL']);
            if ($row['FECSAL'] > 0) {
                $sqlSaldo1 = "SELECT CODCIA,NUMORD,MARCA,ESTILO,COLOR,TALLA,
                 ((CANCOR-CANDRP)*12)+(UNICOR-UNIDRP)+
                 ((CANDRP-CANPRL)*12)+(UNIDRP-UNIPRL) AS SALDOPEN
                 FROM LBPRDDAT/LO0838
                 WHERE CODCIA='" . $row['CODCIA'] . "' AND NUMORD='" . $row['NUMORD'] . "' AND MARCA='" . $row['MARCA'] . "'
                 AND TRIM(ESTILO)='" . $row['ESTILO'] . "' AND COLOR='" . $row['COLOR'] . "' AND TALLA='" . $row['TALLA'] . "'
                 GROUP BY CODCIA,NUMORD,MARCA,ESTILO,
                 COLOR,TALLA,CANCOR, CANDRP, UNICOR, UNIDRP, CANPRL, UNIPRL";

                $resultSaldo1 = odbc_exec($this->db->getConnection(), $sqlSaldo1);
                while ($rowSaldo1 = odbc_fetch_array($resultSaldo1)) {
                    $saldopend = $rowSaldo1['SALDOPEN'];
                    $sqlSaldo2 = "SELECT CODCIA,CODCOR,TALLA,TIPO,(DOCENA * 12) + UNIDAD AS UNITF FROM LBPRDDAT/LO1028
                                   WHERE CODCIA='" . $row['CODCIA'] . "' AND CODCOR='" . $row['NUMORD'] . "' AND TALLA='" . $row['TALLA'] . "'";

                    $resultSaldo2 = odbc_exec($this->db->getConnection(), $sqlSaldo2);
                    while ($rowSaldo2 = odbc_fetch_array($resultSaldo2)) {
                        if ($rowSaldo2['TIPO'] == "1") {
                            $saldopend = intval($saldopend) + intval($rowSaldo2['UNITF']);
                        } else if ($rowSaldo2['TIPO'] == "2") {
                            $saldopend = intval($saldopend) - intval($rowSaldo2['UNITF']);
                        }
                    }
                    $saldofinal = intval($row['SALDO']) - intval($saldopend);
                    if ($saldofinal > 0) {
                        $row['SALDO'] = round($saldofinal / 12, 2);
                        $arrayResult[$i] = $row;
                        $cont++;
                    }
                }
            }
            $i++;
        }
        $arrayResult = array_values($arrayResult);
        $grupos = [];
        foreach ($arrayResult as $row) {
            $key = implode('|', [
                $row['CODCIA'],
                $row['NUMORD'],
                $row['MARCA'],
                $row['ESTILO']
            ]);

            if (!isset($grupos[$key])) {
                $grupos[$key] = [
                    'CODCIA' => $row['CODCIA'],
                    'NUMORD' => $row['NUMORD'],
                    'MARCA' => $row['MARCA'],
                    'ESTILO' => $row['ESTILO'],
                    'TALLAS' => 0,
                    'DETALLES' => [],
                    'FECSAL' => $row['FECSAL'],
                ];
            }
            $grupos[$key]['TALLAS']++;
            $grupos[$key]['DETALLES'][] = [
                'TALLA' => $row['TALLA'],
                'SALDO' => $row['SALDO'],
                'FECSAL' => $row['FECSAL'],
            ];
            if ($row['FECSAL'] < $grupos[$key]['FECSAL']) {
                $grupos[$key]['FECSAL'] = $row['FECSAL'];
            }
        }
        $resultFinal = array_values($grupos);
        if (count($arrayResult) != 0) {
            return ["code" => 200, "length" => $cont, "data" => $resultFinal];
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. Verifique los parametros enviados..."
            ];
        }
    }
    public function sendEmail(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        try {
            $response = $this->Process();
            if ($response['code'] != 200) {
                return $response;
            }
            $data = $response['data'];
            $sqlEmails = "SELECT CORELE FROM LBPRDDAT/LO2468";
            $resultEmails = odbc_exec($this->db->getConnection(), $sqlEmails);
            $mail = new PHPMailer(true);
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
            $normalized = array_combine(
                array_map('trim', array_keys($data)),
                array_values($data)
            );
            $rows = isset($normalized[0]) ? $normalized : [$normalized];

            foreach ($rows as $row) {
                $mail->Subject = "Alerta: Corte abierto por más de 45 días";
                $htmlContent = file_get_contents(__DIR__ . "/cortes/cortes.html");
                $htmlContent = str_replace("{numcor}", $row['NUMORD'], $htmlContent);
                $htmlContent = str_replace("{marca}", $row['MARCA'], $htmlContent);
                $htmlContent = str_replace("{estilo}", $row['ESTILO'], $htmlContent);
                $arrayD = array_combine(
                    array_map('trim', array_keys($row['DETALLES'])),
                    array_values($row['DETALLES'])
                );
                $rowsDetalles = isset($arrayD[0]) ? $arrayD : [$arrayD];
                $detalles = "";
                foreach ($rowsDetalles as $rowD) {
                    $detalles .= '<tr style="height: 30px">
                                <td style="text-align: center">' . $rowD["TALLA"] . '</td>
                                <td style="text-align: center">' . $rowD["SALDO"] . '</td>
                                <td style="text-align: center">' . $this->formatFecha($rowD["FECSAL"]) . '</td>
                            </tr>';
                }
                $htmlContent = str_replace("{detalles}", $detalles, $htmlContent);
                $sqlFind = "SELECT COUNT(*) AS COUN FROM LBPRDDAT/LO2469
                      WHERE NUMCOR=" . $row['NUMORD'] . " AND MARCA=" . $row['MARCA'] . " AND TRIM(ESTILO)='" . $row['ESTILO'] . "'";
                $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
                while ($rowFind = odbc_fetch_array($resultFind)) {
                    if ($rowFind['COUN'] == 0) {
                        $sqlInsert = "INSERT INTO LBPRDDAT/LO2469 (CODCIA, NUMCOR, MARCA, ESTILO) VALUES(1," . $row['NUMORD'] . ", " . $row['MARCA'] . ", '" . $row['ESTILO'] . "')";
                        $resultInsert = odbc_exec($this->db->getConnection(), $sqlInsert);
                        $mail->Body = $htmlContent;
                        $mail->send();
                    }
                }
            }
            return [
                "code" => 200,
                "message" => "Correos enviados correctamente...",
            ];
        } catch (Exception $e) {
            return [
                "code" => 500,
                "message" => "Error al enviar el correo",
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

?>