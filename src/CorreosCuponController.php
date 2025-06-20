<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
class CorreosCuponController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $pais, string $tipo, string $clie, string $clieEmail, string $texto,string $numcupon, string $moneda, string $valor): void
    {
        switch ($request) {
            case "Cupones":
                echo json_encode($this->cupones($pais,$tipo,$clie,$clieEmail,$texto,$numcupon,$moneda,$valor));
                break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function cupones(string $pais, string $tipo, string $clie, string $clieEmail, 
                                string $texto, string $numcupon, string $moneda, string $valor): array
    {
        $pais; $tipo;  $correoOrigen; $sujeto;  $asunto;
        switch ($pais) {
            case 'HN':
                $sujeto='Pedido Ventas por Catálogo Honduras';
                $correoOrigen='pedidovlc@lovablehn.com ';
                break;
                case 'SV':
                    $sujeto='Pedido Ventas por Catálogo El Salvador';
                    $correoOrigen='pedidovlcsv@lovablehn.com';
                    break;
                    case 'GT':
                        $sujeto='Pedido Ventas por Catálogo Guatemala';
                        $correoOrigen='pedidovlcgt@lovablehn.com';
                        break;
                            case 'CR':
                                $sujeto='Pedido Ventas por Catálogo Costa Rica';
                                $correoOrigen='pedidovlccr@lovablehn.com';
                                break;
                                case 'INT':
                                    $sujeto='Pedido Ventas por Catálogo Honduras';
                                    $correoOrigen='pedidovlc@lovablehn.com';
                                    break;
            default:
                # code...
                break;
        }
       
        $response=$this->tipoSolicitud($tipo,$pais);
        $asunto=$response[0];
        $htmlContent = file_get_contents(__DIR__ . $response[1]);
        $htmlContent = str_replace("{nombre_cliente}", $clie, $htmlContent);
        $htmlContent = str_replace("{numero_cupon}", $numcupon, $htmlContent);
        $htmlContent = str_replace("{moneda}", $moneda, $htmlContent);
        $htmlContent = str_replace("{valor}", $valor, $htmlContent);
        $mail = new PHPMailer(true);
        try {
            $mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $mail->isSMTP();
            $mail->Host       = 'Mail.lovablehn.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $correoOrigen;
            $mail->Password   = 'LovaVC2022';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->setFrom($correoOrigen, $sujeto);
            $mail->addAddress($clieEmail);
            $mail->addAddress($correoOrigen);
            $mail->CharSet = 'UTF-8'; 

            $mail->isHTML(true);                                  
            $mail->Subject =  $asunto;
            $mail->Body    = $htmlContent;

            $mail->send();
            $arrayResult=["message" => 'Message has been sent'];
        } catch (Exception $e) {
            $arrayResult=["message" => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"];
        }
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200,"data" => $arrayResult];
    }
    public function tipoSolicitud($tipo,$carpeta): array
    {
        switch ($tipo) {
            case 'SALDO':
                return ['Notificacion de Cupon por Saldo a Favor',"/cupones/".$carpeta."/saldosFavor.html"];
                break;
                case 'COMPRASANUAL':
                    return ['Felicidades, Notificacion de Cupon por Compras Anuales',"/cupones/".$carpeta."/comprasAnual.html"];
                    break;
                    case 'PARTIEVENTO':
                        return ['Felicidades, Notificacion de Cupon por Participacion en Evento',"/cupones/".$carpeta."/participacionEvento.html"];
                        break;
                        case 'EXCELENCIA':
                            return ['Felicidades, Notificacion de Cupon por Excelencia',"/cupones/".$carpeta."/excelencia.html"];
                            break;
                            case 'PERMANENCIA':
                                return ['Felicidades, Notificacion de Cupon por Permanencia',"/cupones/".$carpeta."/permanencia.html"];
                                break;
                                case 'REACTIVACION':
                                    return ['Felicidades, Notificacion de Cupon por Reactivacion',"/cupones/".$carpeta."/reactivacion.html"];
                                    break; 
                                    case 'INFORMACION':
                                        return ['Felicidades, Notificacion de Cupon por Recompensa por Informacion',"/cupones/".$carpeta."/informacion.html"];
                                        break;
                                        case '1ERPEDIDO':
                                            return ['Felicidades, Notificacion de Cupon por Referido Primer Pedido',"/cupones/".$carpeta."/referido1.html"];
                                            break;
                                            case '2DOPEDIDO':
                                                return ['Felicidades, Notificacion de Cupon por Referido Segundo Pedido',"/cupones/".$carpeta."/referido2.html"];
                                                break;
            default:
                return [];
                break;
        }
    }
 
}

?>