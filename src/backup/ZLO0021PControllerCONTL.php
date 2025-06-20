<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
class ZLO0021PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request,string $numped,string $vxc, string $sendCliente): void
    {
        switch ($request) {
            case "GetEnca":
                echo json_encode($this->GetEnca($numped));
            break;
            case "GetDeta":
                echo json_encode($this->GetDeta($numped,$vxc));
            break;
            case "SEND":
                //echo json_encode($this->SEND($numped,$sendCliente));
            break;
            //ENDPOINT CON TIENDA EN LINEA
            case "GetDeta2":
                echo json_encode($this->GetDeta2($numped,$vxc));
            break;
            case "SEND2":
                echo json_encode($this->SEND2($numped,$sendCliente));
            break;
            default:
            http_response_code(404);
            echo json_encode(["code" => 404,"message" => "Endpoint no localizado. Verifique..."]);
            break;
        }
    }
    private function GetEnca(string $numped): array
    {
        $sql="SELECT T1.SITWEB, T1.NUMORD, T1.CODCLI, T1.NOMCLI, T1.DIRENV, T1.METPAG, T1.TOTUNI,
        T1.SUBTOT, T1.DESCUE, T1.TIPDES, T1.NOMDES, T1.COSENV, T1.IMPUES, T1.TOTORD, T1.FECHAS,
        T1.ORDSTS, T1.OBSERV, T1.CTRSIN, T1.CODCIA, T1.NUMPRE,T2.EMAIL,T3.NIVPRE FROM LBPRDDAT/LO1143 AS T1
        INNER JOIN LBPRDDAT/LO1145 AS T2 ON T1.SITWEB = T2.SITWEB AND  T1.CODCLI= T2.CODCLI
        INNER JOIN LBPRDDAT/LO0254 AS T3 ON T1.CODCIA = T3.CODCIA AND T1.NUMPRE=T3.NUMPED
        WHERE T1.NUMORD LIKE '%$numped%'
        GROUP BY T1.SITWEB, T1.NUMORD, T1.CODCLI, T1.NOMCLI, T1.DIRENV, T1.METPAG, T1.TOTUNI,
        T1.SUBTOT, T1.DESCUE, T1.TIPDES, T1.NOMDES, T1.COSENV, T1.IMPUES, T1.TOTORD, T1.FECHAS,
        T1.ORDSTS, T1.OBSERV, T1.CTRSIN, T1.CODCIA, T1.NUMPRE,T2.EMAIL,T3.NIVPRE
        ORDER BY T3.NIVPRE DESC LIMIT 1";
        // INNER JOIN LBPRDDAT/LO1143 AS T4 ON T1.SITWEB=T4.SITWEB AND T1.CODCLI=T4.CODCLI
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            $isVXC=0;
            while ($row = odbc_fetch_array($result)) {
                $row['SITWEB']=utf8_encode(trim($row['SITWEB']));
                $factorCambio=1;
                $pais=trim(utf8_encode($row['SITWEB']));
                if (strpos($pais, 'Catalogo') !== false) {
                    $pais=str_replace("Catalogo ", "", $pais);
                    $isVXC=1;
                }else {
                    $pais=str_replace("Venta en Linea ", "", $pais);
                    $isVXC=0;
                }
                if ($pais=='INT'  && $isVXC==1) {
                    $responseFactor=$this->GetFactor();
                    $factorData=$responseFactor['data'];
                    for ($j=0; $j <count($factorData) ; $j++) {
                        $factorCambio=floatval($factorData[$j]['FACTOR']);
                    }
                }
                $row['NUMORD']=utf8_encode(trim($row['NUMORD']));
                $row['CODCLI']=utf8_encode(trim($row['CODCLI']));
                $row['NOMCLI']=utf8_encode(trim($row['NOMCLI']));
                $row['DIRENV']=utf8_encode(trim($row['DIRENV']));
                $row['METPAG']=utf8_encode(trim($row['METPAG']));
                $row['TOTUNI']=utf8_encode(trim($row['TOTUNI']));
                $row['SUBTOT']=utf8_encode(trim(floatval($row['SUBTOT'])/$factorCambio));
                $row['DESCUE']=utf8_encode(trim(floatval($row['DESCUE'])/$factorCambio));
                $row['TIPDES']=utf8_encode(trim($row['TIPDES']));
                $row['NOMDES']=utf8_encode(trim($row['NOMDES']));
                $row['COSENV']=utf8_encode(trim(floatval($row['COSENV'])/$factorCambio));
                $row['IMPUES']=utf8_encode(trim(floatval($row['IMPUES'])/$factorCambio));
                $row['TOTORD']=utf8_encode(trim(floatval($row['TOTORD'])/$factorCambio));
                $row['FACTOR']=utf8_encode(trim(floatval($factorCambio)));
                $row['FECHAS']=utf8_encode(trim($row['FECHAS']));
                $row['ORDSTS']=utf8_encode(trim($row['ORDSTS']));
                $row['OBSERV']=utf8_encode(trim($row['OBSERV']));
                $row['CTRSIN']=utf8_encode(trim($row['CTRSIN']));
                $row['CODCIA']=utf8_encode(trim($row['CODCIA']));
                $row['NUMPRE']=utf8_encode(trim($row['NUMPRE']));
                $row['EMAIL']=utf8_encode(trim($row['EMAIL']));
                $row['NIVPRE']=utf8_encode(trim($row['NIVPRE']));
                $arrayResult[$i] = $row;
                $i++;
            }
            if (count($arrayResult)!=0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                 return ["code" => 200,"sql"=>$sql, "data" => $arrayResult];
            }else{
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
            }
    }
    private function GetDeta(string $numped,string $isVXC): array
    {
            $sql="SELECT T2.CODCIA,T1.SITWEB, T1.NUMORD, T1.SKU, T1.UNIDAD,
            T1.NIVPRE, T1.PRECIO, T1.SUBTOT, T1.DESCUE,
            T1.TIPDES, T1.NOMDES, T1.IMPUES, T1.TOTAL
            FROM LBPRDDAT/LO1144 AS T1  INNER JOIN LBPRDDAT/lo1718 AS T2
            ON T1.SITWEB=T2.SITWEB
            WHERE T1.NUMORD LIKE '%$numped%' AND T2.ESTADO='A'
            ORDER BY NUMORD";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['CODCIA']=utf8_encode(trim($row['CODCIA']));
                $row['SKU']=trim(utf8_encode($row['SKU']));
                $sku = explode('_', trim(utf8_encode($row['SKU'])));
                $row['PROD']=$sku[0];
                $row['MARCA']=$sku[1];
                $row['TALLA']=$sku[3];
                $row['COLOR']=$sku[2];
                $row['SITWEB']=utf8_encode(trim($row['SITWEB']));
                $factorCambio=1;
                $pais=trim(utf8_encode($row['SITWEB']));
                if (strpos($pais, 'Catalogo') !== false) {
                    $pais=str_replace("Catalogo ", "", $pais);
                }else {
                    $pais=str_replace("Venta en Linea ", "", $pais);
                }
                if ($pais=='INT') {
                    $responseFactor=$this->GetFactor();
                    $factorData=$responseFactor['data'];
                    for ($j=0; $j <count($factorData) ; $j++) {
                        $factorCambio=floatval($factorData[$j]['FACTOR']);
                    }
                }
                $row['NUMORD']=utf8_encode(trim($row['NUMORD']));
                $row['UNIDAD']=utf8_encode(trim($row['UNIDAD']));
                $row['NIVPRE']=utf8_encode(trim($row['NIVPRE']));
                $row['PRECIO']=utf8_encode(floatval(trim($row['PRECIO']))/$factorCambio);
                $row['SUBTOT']=utf8_encode(floatval(trim($row['SUBTOT']))/$factorCambio);
                $row['DESCUE']=utf8_encode(floatval(trim($row['DESCUE']))/$factorCambio);
                $row['TIPDES']=utf8_encode(trim($row['TIPDES']));
                $row['NOMDES']=utf8_encode(trim($row['NOMDES']));
                $row['IMPUES']=utf8_encode(floatval(trim($row['IMPUES']))/$factorCambio);
                $row['TOTAL']=utf8_encode(floatval(trim($row['TOTAL']))/$factorCambio);
                //DESCRIPCION
                $sqlDesc="SELECT ARCCOL, ARCDES, ARCD21 FROM LBPRDDAT/ARCAR1 WHERE ARCCOL LIKE '%$sku[2]%'";
                $resultDesc = odbc_exec($this->db->getConnection(), $sqlDesc);
                while ($rowDesc = odbc_fetch_array($resultDesc)) {
                    $row['DESCRIP']=utf8_encode(trim($rowDesc['ARCD21']));
                }
                //OFERTA
                $row['OFFER']=0;
                $row['NEWPRICE']=0;
                if ($isVXC==1) {
                    $responseOffer=$this->GetOffer( $row['PROD'],$row['TALLA'],$row['COLOR'],$row['MARCA'],$row['CODCIA']);
                    if ($responseOffer['code']==200) {
                        $offerData=$responseOffer['data'];
                        if (count($offerData)!=0) {
                            if ($offerData[0]['LISPR2']==$offerData[1]['LISPR2'] &&
                                $offerData[1]['LISPR2']==$offerData[2]['LISPR2'] &&
                                $offerData[2]['LISPR2']==$offerData[3]['LISPR2']) {
                                    $row['OFFER']=1;
                                    $row['PRECIO']=floatval(trim($offerData[4]['LISPR2']))/$factorCambio;
                                    $row['NEWPRICE']=floatval(trim($offerData[0]['LISPR2']))/$factorCambio;
                            }
                        }
                    }

                }else{
                    if ($row['NIVPRE']==1 && $row['DESCUE']<>0) {
                        //CALCULAR TIENDA EN LINEA
                    }
                }
                $arrayResult[$i] = $row;
                $i++;
            }
            if (count($arrayResult)!=0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 200,"data" => $arrayResult, "sql" => $sql];
            }else{
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
            }
    }
    private function GetOffer(string $producto,string $talla, string $color, string $marca, string $cia): array
    {
        $seaVal = str_pad($producto, 6, ' ', STR_PAD_LEFT);
        $sql="SELECT LISCO2, LISN18, LISCOD, LISLOG, LISCOL, LISTAL, LISPR2, LISMAR
        FROM LBPRDDAT/LISAR3 WHERE LISTAL LIKE '%$talla%' AND
        LISMAR=$marca AND LISCOL LIKE '%$color%' AND LISCO2=$cia AND LISCOD='$seaVal'
        AND LISN18 IN(35,36,37,38,98) ORDER BY LISN18 ASC";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            $impuesto=1;
            while ($row = odbc_fetch_array($result)) {
                switch ($cia) {
                    case '49':
                        $impuesto=1.12;
                        break;
                        case '62':
                            case '80':
                            $impuesto=1.13;
                            break;
                    default:
                        break;
                }
                $row['LISCO2']=utf8_encode(trim($row['LISCO2']));
                $row['LISN18']=utf8_encode(trim($row['LISN18']));
                $row['LISCOD']=utf8_encode(trim($row['LISCOD']));
                $row['LISLOG']=utf8_encode(trim($row['LISLOG']));
                $row['LISCOL']=utf8_encode(trim($row['LISCOL']));
                $row['LISTAL']=utf8_encode(trim($row['LISTAL']));
                $row['LISPR2']=utf8_encode(trim(round((floatval($row['LISPR2'])/$impuesto),2)));
                $row['LISMAR']=utf8_encode(trim($row['LISMAR']));
                $arrayResult[$i] = $row;
                $i++;
            }
            if (count($arrayResult)!=0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                 return ["code" => 200,"data" => $arrayResult, "sql"=> $sql];
            }else{
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500,  "sql"=> $sql,"message" => "Error de consulta. Verifique los parametros enviados..."];
            }
    }
    private function GetCupones(string $numped): array
    {
        $sql="SELECT CODCIA, NUMCUP, PEDMAG, VALOR, ESTADO, FECGRA, HORGRA FROM
        LBPRDDAT/LO1426 WHERE PEDMAG like '%$numped%' ORDER BY NUMCUP";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['CODCIA']=utf8_encode(trim($row['CODCIA']));
                $row['NUMCUP']=utf8_encode(trim($row['NUMCUP']));
                $row['PEDMAG']=utf8_encode(trim($row['PEDMAG']));
                $row['VALOR']=utf8_encode(trim($row['VALOR']));
                $row['ESTADO']=utf8_encode(trim($row['ESTADO']));
                $row['FECGRA']=utf8_encode(trim($row['FECGRA']));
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
    private function GetFactor(): array
    {
        $sql="SELECT CODCIA, MONEDA, FACTOR, USUGRA, FECGRA, HORGRA FROM LBPRDDAT/LO1300 WHERE MONEDA='D'";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['CODCIA']=utf8_encode(trim($row['CODCIA']));
                $row['MONEDA']=utf8_encode(trim($row['MONEDA']));
                $row['FACTOR']=utf8_encode(trim($row['FACTOR']));
                $row['USUGRA']=utf8_encode(trim($row['USUGRA']));
                $row['FECGRA']=utf8_encode(trim($row['FECGRA']));
                $row['HORGRA']=utf8_encode(trim($row['HORGRA']));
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
    private function GetInfoClie(string $direccion, string $codcli): array
    {
            $sqlFac="SELECT CODCLI, CODIDD, PREFIX, NOMBRE, APELLI, DIRECC, UBICIU,
            UBIPAI, UBIEST, UBICPO, TELNUM, FAXNUM, DIRPFA, DIRPEN, ESTADO FROM
            LBPRDDAT/LO1355 WHERE CODCLI=$codcli AND DIRPFA='X' LIMIT 1";
            $resultFac = odbc_exec($this->db->getConnection(), $sqlFac);
            $arrayFac = [];
            $i = 0;
            while ($row = odbc_fetch_array($resultFac)) {
                $row['CODCLI']=utf8_encode(trim($row['CODCLI']));
                $row['CODIDD']=utf8_encode(trim($row['CODIDD']));
                $row['PREFIX']=utf8_encode(trim($row['PREFIX']));
                $row['NOMBRE']=utf8_encode(trim($row['NOMBRE']));
                $row['APELLI']=utf8_encode(trim($row['APELLI']));
                $row['DIRECC']=utf8_encode(trim($row['DIRECC']));
                $row['UBICIU']=utf8_encode(trim($row['UBICIU']));
                $row['UBIPAI']=utf8_encode(trim($row['UBIPAI']));
                $row['UBIEST']=utf8_encode(trim($row['UBIEST']));
                $row['UBICPO']=utf8_encode(trim($row['UBICPO']));
                $row['TELNUM']=utf8_encode(trim($row['TELNUM']));
                $row['FAXNUM']=utf8_encode(trim($row['FAXNUM']));
                $row['DIRPFA']=utf8_encode(trim($row['DIRPFA']));
                $row['DIRPEN']=utf8_encode(trim($row['DIRPEN']));
                $row['ESTADO']=utf8_encode(trim($row['ESTADO']));
                $arrayFac[$i] = $row;
                $i++;
            }
            $sqlEnv="SELECT CODCLI, CODIDD, PREFIX, NOMBRE, APELLI, DIRECC, UBICIU,
            UBIPAI, UBIEST, UBICPO, TELNUM, FAXNUM, DIRPFA, DIRPEN, ESTADO FROM
            LBPRDDAT/LO1355 WHERE CODCLI=$codcli AND DIRPEN='X' AND (DIRECC LIKE '%$direccion%' OR DIRECC LIKE '%".strtoupper($direccion)."%' )
            LIMIT 1";
            $resultEnv = odbc_exec($this->db->getConnection(), $sqlEnv);
            $arrayEnv = [];
            $i = 0;
            while ($row = odbc_fetch_array($resultEnv)) {
                $row['CODCLI']=utf8_encode(trim($row['CODCLI']));
                $row['CODIDD']=utf8_encode(trim($row['CODIDD']));
                $row['PREFIX']=utf8_encode(trim($row['PREFIX']));
                $row['NOMBRE']=utf8_encode(trim($row['NOMBRE']));
                $row['APELLI']=utf8_encode(trim($row['APELLI']));
                $row['DIRECC']=utf8_encode(trim($row['DIRECC']));
                $row['UBICIU']=utf8_encode(trim($row['UBICIU']));
                $row['UBIPAI']=utf8_encode(trim($row['UBIPAI']));
                $row['UBIEST']=utf8_encode(trim($row['UBIEST']));
                $row['UBICPO']=utf8_encode(trim($row['UBICPO']));
                $row['TELNUM']=utf8_encode(trim($row['TELNUM']));
                $row['FAXNUM']=utf8_encode(trim($row['FAXNUM']));
                $row['DIRPFA']=utf8_encode(trim($row['DIRPFA']));
                $row['DIRPEN']=utf8_encode(trim($row['DIRPEN']));
                $row['ESTADO']=utf8_encode(trim($row['ESTADO']));
                $arrayEnv[$i] = $row;
                $i++;
            }
            $arrayResult = [];
            if (count($arrayFac)!=0) {
                $arrayResult['FAC'] = $arrayFac;
            }else {
                $arrayResult['FAC'] = $sqlFac;
            }
            if (count($arrayEnv)!=0) {
                $arrayResult['ENV'] = $arrayEnv;
            }else {
                $arrayResult['ENV'] = $sqlEnv;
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
    private function SEND(string $numped, string $sendCliente): array
    {
        //OBTENIEDO DATOS DE ENCABEZADO
        $responseEnca=$this->GetEnca($numped);
        //PROCESANDO DATOS DE ENCABEZADO
        $pais; $correoOrigen; $sujeto;  $asunto;$compania;
        $cliente; $clieEmail; $fechaPedido;
        $encaData=$responseEnca['data'];
        $isVXC=0;
        $rowTotales='';
        $descuentoTotal=0;
        $costoEnvio=0;
        $impuesto=0;
        $granTotal=0;
        $direccionEnvio='';
        $codigoCliente='';
        $nombreCliente='';
        $emailCliente='';
        $metodoPago='';
        $metodoEnvio='';
        $mensajeFooter='';
        $mon='';
        $impuestoVal='';
        $factorCambio=1;
        $nivelDescuento=1;
        $logo='';
        for ($i=0; $i <count($encaData) ; $i++) {
            $pais=trim(utf8_encode($encaData[$i]['SITWEB']));
            if (strpos($pais, 'Catalogo') !== false) {
                $isVXC = 1;
                $pais=str_replace("Catalogo ", "", $pais);
                $logo='<img src="https://www.api.lovable.com.hn/uploads/tmp/ImagenCorreos/Encabezado_VXC.png" alt="" style="height:  70px;">';
            }else {
                $isVXC = 0;
                $pais=str_replace("Venta en Linea ", "", $pais);
                $logo='<img src="https://www.api.lovable.com.hn/uploads/tmp/ImagenCorreos/Encabezado_VXC.png" alt="" style="height:  70px;">';
            }
            $fechaPedido=trim(utf8_encode($encaData[$i]['FECHAS']));
            $cliente=trim(utf8_encode($encaData[$i]['NOMCLI']));
            $rowTotales=$rowTotales.'<tr style="border: 1px #EFEFEF solid; vertical-align: top;">';
            $rowTotales=$rowTotales.'<td colspan="2" style=" text-align: center; vertical-align: top; padding: 5px;"><span style="margin-right: 80px;">Total</span></td>';
            $rowTotales=$rowTotales.'<td colspan="1" style=" text-align: center; vertical-align: top; padding: 5px;">'.strval($encaData[$i]['TOTUNI']).'</td>';
            $rowTotales=$rowTotales.'<td colspan="3" style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($encaData[$i]['SUBTOT'],2,".",",")).'</td>';
            $rowTotales=$rowTotales.'</tr>';
            $descuentoTotal=floatval($encaData[$i]['DESCUE']);
            $costoEnvio=floatval($encaData[$i]['COSENV']);
            switch ($encaData[$i]['NIVPRE']) {
                case '38':
                    $nivelDescuento=4;
                    break;
                    case '37':
                        $nivelDescuento=3;
                        break;
                        case '36':
                            $nivelDescuento=2;
                            break;
                default:
                            $nivelDescuento=1;
                    break;
            }
            if ($costoEnvio!=0) {
                $metodoEnvio='Envío a Domicilio';
            }else {
                $metodoEnvio='Cliente recogera pedido en Local';
            }

            $impuesto=floatval($encaData[$i]['IMPUES']);
            $granTotal=floatval($encaData[$i]['TOTORD']);
            $direccionEnvio=trim(utf8_encode($encaData[$i]['DIRENV']));
            $codigoCliente=trim(utf8_encode($encaData[$i]['CODCLI']));
            $nombreCliente=trim(utf8_encode($encaData[$i]['NOMCLI']));
            $emailCliente=trim(utf8_encode($encaData[$i]['EMAIL']));
            $metodoPago=trim(utf8_encode($encaData[$i]['METPAG']));
            $factorCambio=intval($encaData[$i]['FACTOR']);
        }
        $mensajeInstruccion='';
        switch ($pais) {
            case 'HN':
                $mon='L ';
                $impuestoVal='15.0%';
                $sujeto='Pedido Ventas por Catálogo Honduras';
                $correoOrigen='pedidovlc@lovablehn.com ';
                $compania='Lovable de Honduras, S.A. de C.V.';
                $asunto='Lovable de Honduras, S.A. de C.V.: Nuevo Pedido #'.$numped;
                $mensajeInstruccion='<span style="font-weight: 900;">Instrucciones:</span>
                <br><br>
                <span style="font-size: 14px;">
                1. No se aceptarán pagos en cheques personales, institucionales, ni del gobierno a nuestras cuentas de depósito. <br>
                2. No se aceptarán pagos en cheques, ni en efectivo a nuestro personal de producción, administración, ni mucho menos a nuestra Representante del Área de Ventas por Catálogo Lovable. <br>
                3. Los pagos deberán realizarse únicamente como PAGOS EN EFECTIVO y/o transferencias bancarias a las siguientes cuentas:
                <br><br>
                Banco Atlántida: <span style="font-weight: 900;">21-00003686</span><br>
                Banco de Occidente: <span style="font-weight: 900;">11-230-000159-2</span><br>
                Banco Ficohsa: <span style="font-weight: 900;">21-101-00595405</span><br>
                Banpaís: <span style="font-weight: 900;">01-001-002890-8</span><br>
                Banco BAC: <span style="font-weight: 900;">200-351759</span><br>
                <br><br>
                        <span style="font-weight: 900;">NOTA:</span><br>
                        Podrás enviar tu comprobante de pago en efectivo o transferencia electrónica a la siguiente dirección: <a href="mailto: vchonduras@lovablehn.com">vchonduras@lovablehn.com</a>. <br>
                        También vía WhatsApp al +504 9500-2264 o al +504 3365-8657 o al +504 9435-2348 sería otra opción de enviar tu comprobante de pago.
                        </span>';
                $mensajeFooter='Si tienes alguna duda o consulta, puedes escribirnos a <a
                href="mailto: lovable@lovablehn.com">lovable@lovablehn.com</a>, llamarnos al +504 2556-6814 o
                vía Whatsapp al <u>+504 9500-2264 o al +504 3365-8657 o al +504 9435-2348</u>.';
                break;
                case 'SV':
                    $mon='$ ';
                    $impuestoVal='13.0%';
                    $sujeto='Pedido Ventas por Catálogo El Salvador';
                    $correoOrigen='pedidovlcsv@lovablehn.com';
                    $compania='Lovable de El Salvador, S.A. de C.V.';
                    $asunto='Lovable de El Salvador, S.A. de C.V.: Nuevo Pedido #'.$numped;
                    $mensajeInstruccion='<span style="font-weight: 900;">Instrucciones:</span>
                    <br><br>
                    <span style="font-size: 14px;">
                    1. No se aceptarán pagos en cheques personales, institucionales, ni del gobierno a nuestras cuentas de depósito. <br>
                    2. No se aceptarán pagos en cheques, ni en efectivo a nuestro personal de producción, administración, ni mucho menos a nuestra Representante del Área de Ventas por Catálogo Lovable. <br>
                    3. Los pagos deberán realizarse únicamente como PAGOS EN EFECTIVO y/o transferencias bancarias a las siguientes cuentas:
                    <br><br>
                    Banco Agrícola: <span style="font-weight: 900;">5490390208</span><br>
                    Banco America Central: <span style="font-weight: 900;">200389682</span><br>
                    <br><br>
                            <span style="font-weight: 900;">NOTA:</span><br>
                            Podrás enviar tu comprobante de pago en efectivo o transferencia electrónica a la siguiente dirección: <a href="mailto: vcelsalvador@lovablehn.com">vcelsalvador@lovablehn.com</a>. <br>
                            También vía WhatsApp al +503 7855-1220 sería otra opción de enviar tu comprobante de pago.
                            </span>';
                    $mensajeFooter='Si tienes alguna duda o consulta, puedes escribirnos a <a
                href="mailto: lovable@lovablehn.com">lovable@lovablehn.com</a>, llamarnos al +503 7855-1220, +503 7171-1111, +503 7943-0203  o
                vía Whatsapp al <u>+503 7855-1220</u>.';
                    break;
                    case 'GT':
                        $mon='Q ';
                        $impuestoVal='12.0%';
                        $sujeto='Pedido Ventas por Catálogo Guatemala';
                        $correoOrigen='pedidovlcgt@lovablehn.com';
                        $compania='Lovable Guatemala, S.A.';
                        $asunto='Lovable Guatemala, S.A.: Nuevo Pedido #'.$numped;
                        $mensajeInstruccion='<span style="font-weight: 900;">Instrucciones:</span>
                        <br><br>
                        <span style="font-size: 14px;">
                        1. No se aceptarán pagos en cheques personales, institucionales, ni del gobierno a nuestras cuentas de depósito. <br>
                        2. No se aceptarán pagos en cheques, ni en efectivo a nuestro personal de producción, administración, ni mucho menos a nuestra Representante del Área de Ventas por Catálogo Lovable. <br>
                        3. Los pagos deberán realizarse únicamente como PAGOS EN EFECTIVO y/o transferencias bancarias a las siguientes cuentas:
                        <br><br>
                        Banrural: <span style="font-weight: 900;">3603007565</span><br>
                        Banco Industrial: <span style="font-weight: 900;">027-191558-6</span><br>
                        Banco G&T: <span style="font-weight: 900;">02-0005544-2</span><br>
                        Interbanco: <span style="font-weight: 900;">1500-24396-5</span><br>
                        BAC Guatemala: <span style="font-weight: 900;">90-050368-1 </span><br>
                        Citibank: <span style="font-weight: 900;">000432025833</span><br>
                        <br><br>
                                <span style="font-weight: 900;">NOTA:</span><br>
                                Podrás enviar tu comprobante de pago en efectivo o transferencia electrónica a la siguiente dirección: <a href="mailto: vcguatemala@lovablehn.com">vcguatemala@lovablehn.com</a>. <br>
                                También vía WhatsApp al +502 3286-6472 o +502 5885-5488 sería otra opción de enviar tu comprobante de pago.
                                </span>';
                        $mensajeFooter='Si tienes alguna duda o consulta, puedes escribirnos a <a
                        href="mailto: lovable@lovablehn.com">lovable@lovablehn.com</a>, llamarnos al +502 2366-5825 o
                        vía Whatsapp al <u>+502 5885-5488 o +502 3286-6472</u>.';
                        break;
                            case 'CR':
                                $mon='₡ ';
                                $impuestoVal='13.0%';
                                $sujeto='Pedido Ventas por Catálogo Costa Rica';
                                $correoOrigen='pedidovlccr@lovablehn.com';
                                $compania='Lovable Costa Rica, S.A.';
                                $asunto='Lovable Costa Rica, S.A.: Nuevo Pedido #'.$numped;
                                $mensajeInstruccion='<span style="font-weight: 900;">Instrucciones:</span>
                                    <br><br>
                                    <span style="font-size: 14px;">
                                    1. No se aceptarán pagos en cheques personales, institucionales, ni del gobierno a nuestras cuentas de depósito. <br>
                                    2. No se aceptarán pagos en cheques, ni en efectivo a nuestro personal de producción, administración, ni mucho menos a nuestra Representante del Área de Ventas por Catálogo Lovable. <br>
                                    3. Los pagos deberán realizarse únicamente como PAGOS EN EFECTIVO y/o transferencias bancarias a las siguientes cuentas:
                                    <br><br>
                                    BANCO: <span style="font-weight: 900;">BAC San Jose</span><br>
                                    CUENTA: <span style="font-weight: 900;">909718363</span><br>
                                    CUENTA IBAN: <span style="font-weight: 900;">CR60010200009097183630</span><br>
                                    CEDULA JURIDICA: <span style="font-weight: 900;">3-101-556418</span><br>
                                    <br><br>
                                            <span style="font-weight: 900;">NOTA:</span><br>
                                            Podrás enviar tu comprobante de pago en efectivo o transferencia electrónica a la siguiente dirección: <a href="mailto: vccostarica@lovablehn.com">vccostarica@lovablehn.com</a>. <br>
                                            También vía WhatsApp al +506 7012-6330 sería otra opción de enviar tu comprobante de pago.
                                            </span>';
                                    $mensajeFooter='Si tienes alguna duda o consulta, puedes escribirnos a <a
                                    href="mailto: lovable@lovablehn.com">lovable@lovablehn.com</a>, llamarnos al +506 2221-1107 o
                                    vía Whatsapp al <u>+506 7012-6330</u>.';
                                break;
                                case 'INT':
                                    $mon='$ ';
                                    $impuestoVal='15.0%';
                                    $sujeto='Pedido Ventas por Catálogo Honduras';
                                    $compania='Lovable de Honduras, S.A. de C.V.';
                                    $correoOrigen='pedidovlc@lovablehn.com';
                                    $asunto='Lovable de Honduras, S.A. de C.V.: Internacional Nuevo Pedido #'.$numped;
                                    $mensajeInstruccion='';
                                    $mensajeFooter='Si tienes alguna duda o consulta, puedes escribirnos a <a
                                    href="mailto: lovable@lovablehn.com">lovable@lovablehn.com</a>, llamarnos al +504 2556-6814 o
                                    vía Whatsapp al +504 9500-2264 o al +504 3365-8657 o al +504 9435-2348</u>.
                                    <br><br>
                                    Si deseas comunicarte de forma gratuita desde los Estados Unidos, marca <b>1-800-568-5406</b>
                                    los días Lunes a Jueves de 7:30 am - 5:30 pm y los Viernes de 7:30 am - 4:30 pm GMT-6.';
                                    break;
                                default:
                                    break;
        }
        //OBTENIEDO DATOS DE DETALLE
        $responseDeta=$this->GetDeta($numped,$isVXC);
        //PROCESANDO DATOS DE DETALLE
        $detaData=$responseDeta['data'];
        $rowDetalle='';
        $prodRegular=0;
        $prodRegularCount=0;
        $prodOferta=0;
        $prodOfertaCount=0;
        $lastChar='';
        for ($i=0; $i <count($detaData) ; $i++) {
             $rowDetalle=$rowDetalle.'<tr style="border: 1px #EFEFEF solid; vertical-align: top;">';
             $rowDetalle=$rowDetalle.'<td style="width: 11%; text-align: center; vertical-align: top; font-weight: 600; padding: 5px;">';
                if ($detaData[$i]['MARCA']==450) {
                    $prod = strval($detaData[$i]['PROD']);
                    $lastChar = substr($prod, -1);
                    $prod = substr($prod, 0, -1);
                    $detaData[$i]['PROD']=$prod;
                }
             $rowDetalle=$rowDetalle. strval($detaData[$i]['PROD']);
             $rowDetalle=$rowDetalle.'</td>';
             $rowDetalle=$rowDetalle.'<td style="width: 30%; text-align: center;  vertical-align: top; margin: 0 auto;">';
             $rowDetalle=$rowDetalle.'<table style="margin: auto;">';
             $rowDetalle=$rowDetalle.'<tbody>';
             $rowDetalle=$rowDetalle.'<tr>';

            switch ($lastChar) {
                case 'T':
                    $rowDetalle=$rowDetalle.'<td style="text-align: end;">Talla Top:</td>';
                    break;
                    case 'B':
                        $rowDetalle=$rowDetalle.'<td style="text-align: end;">Talla Bikini:</td>';
                        break;
                    default:
                        $rowDetalle=$rowDetalle.'<td style="text-align: end;">Talla:</td>';
                        break;
                }
             $rowDetalle=$rowDetalle.'<td style="font-weight: 600; text-align: start;">'.strval($detaData[$i]['TALLA']).'</td>';
             $rowDetalle=$rowDetalle.'</tr>';
             $rowDetalle=$rowDetalle.'<tr>';
             $rowDetalle=$rowDetalle.'<td style="text-align: end;">Color:</td>';
             $rowDetalle=$rowDetalle.'<td style="font-weight: 600; text-align: start;">'.strval($detaData[$i]['COLOR']).'</td>';
             $rowDetalle=$rowDetalle.'</tr>';
             $rowDetalle=$rowDetalle.'<tr>';
             $rowDetalle=$rowDetalle.'<td colspan="2" style="font-weight: 600; text-align: center;">'.strval($detaData[$i]['DESCRIP']).'</td>';
             $rowDetalle=$rowDetalle.'</tr>';
             $rowDetalle=$rowDetalle.'</tbody>';
             $rowDetalle=$rowDetalle.'</table>';
             $rowDetalle=$rowDetalle.'</td>';
             $rowDetalle=$rowDetalle.'<td style="width: 7%; text-align: center; vertical-align: top; padding: 5px;">';
             $rowDetalle=$rowDetalle. strval($detaData[$i]['UNIDAD']);
             $rowDetalle=$rowDetalle.'</td>';
                if ($detaData[$i]['OFFER']==1) {
                    $prodOfertaCount=$prodOfertaCount+intval($detaData[$i]['UNIDAD']);
                    $prodOferta=$prodOferta+floatval($detaData[$i]['NEWPRICE'])*intval($detaData[$i]['UNIDAD']);
                    $rowDetalle=$rowDetalle.'<td style="width: 26%; text-align: center; padding: 5px;">';
                    $rowDetalle=$rowDetalle.'<span>'.$mon.strval(number_format(floatval($detaData[$i]['NEWPRICE']),2,".",",")).'&nbsp;&nbsp;</span>';
                    $rowDetalle=$rowDetalle.'<span style="text-decoration: line-through; color: #8e8e8e;">'.$mon.strval(number_format(floatval($detaData[$i]['PRECIO']),2,".",",")).'</span>&nbsp;&nbsp;';
                    $rowDetalle=$rowDetalle.'<span style="background-color: red; color: white; padding: 4px; border-radius: 5px;">Oferta</span>';
                    $rowDetalle=$rowDetalle.'</td>';
                }else {
                    $prodRegularCount=$prodRegularCount+intval($detaData[$i]['UNIDAD']);
                    $prodRegular=$prodRegular+floatval($detaData[$i]['PRECIO'])*intval($detaData[$i]['UNIDAD']);;
                    $rowDetalle=$rowDetalle.'<td style="width: 26%; text-align: center; vertical-align: top; padding: 5px;">';
                    $rowDetalle=$rowDetalle. $mon.strval(number_format(floatval($detaData[$i]['PRECIO']),2,".",","));
                    $rowDetalle=$rowDetalle.'</td>';
                }
             $rowDetalle=$rowDetalle.'<td style="width: 12%; text-align: center; vertical-align: top; padding: 5px;">';
             $rowDetalle=$rowDetalle. $mon.strval(number_format(floatval($detaData[$i]['DESCUE']),2,".",","));
             $rowDetalle=$rowDetalle.'</td>';
             $rowDetalle=$rowDetalle.'<td style="width: 14%; text-align: end; vertical-align: top; padding: 5px;">';
             $rowDetalle=$rowDetalle. $mon.strval(number_format(floatval($detaData[$i]['SUBTOT']),2,".",","));
             $rowDetalle=$rowDetalle.'</td>';
             $rowDetalle=$rowDetalle.'<td  style="width: 1%;">';
             $rowDetalle=$rowDetalle.'</td>';
             $rowDetalle=$rowDetalle.'</tr>';
        }
        //TOTALES
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Productos a precio regular</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($prodRegular,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Productos en oferta</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($prodOferta,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Total ('.(floatval($prodRegularCount)+floatval($prodOfertaCount)).')</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format((floatval($prodRegular)+floatval($prodOferta)),2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">- Descuento (Nivel '.$nivelDescuento.')</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($descuentoTotal,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">+ Costo de envío</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($costoEnvio,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $totAntesImpuesto=(floatval($prodRegular)+floatval($prodOferta))-floatval($descuentoTotal)+floatval($costoEnvio);
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Total antes de impuesto</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($totAntesImpuesto,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">+ Impuesto ('.$impuestoVal.')</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($impuesto,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $subTotal=strval(number_format((floatval($totAntesImpuesto)+floatval($impuesto)),2,".",","));
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">SubTotal</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.$subTotal.'</td>';
        $rowTotales=$rowTotales.'</tr>';
         //CUPONES
         $cuponesTotal=0;
         $rowCupones='';
        $responseCupones=$this->GetCupones($numped);
        if ($responseCupones['code']==200) {
            $rowCupones=$rowCupones.'<div style="padding: 20px;">';
            $rowCupones=$rowCupones.'<table style="width: 100%; font-size: 14px; font-family: Verdana, Geneva, Tahoma, sans-serif; border-collapse: collapse;">';
            $rowCupones=$rowCupones.'<thead>';
            $rowCupones=$rowCupones.'<tr>';
            $rowCupones=$rowCupones.'<th style="width: 49%; text-align: start; background-color: #EFEFEF; border-right: 1px #EFEFEF solid;">';
            $rowCupones=$rowCupones.'<span style="margin-left: 10px;">Cupones</span>';
            $rowCupones=$rowCupones.'</th>';
            $rowCupones=$rowCupones.'</tr>';
            $rowCupones=$rowCupones.'</thead>';
            $rowCupones=$rowCupones.'<tbody>';
            $rowCupones=$rowCupones.'<tr>';
            $rowCupones=$rowCupones.'<td style="padding: 10px 10px;  border: 1px #EFEFEF solid;">';
            $rowCupones=$rowCupones.'<table style="width: 100%; font-size: 14px; font-family: Verdana, Geneva, Tahoma, sans-serif; border-collapse: collapse;">';
            $rowCupones=$rowCupones.'<thead>';
            $rowCupones=$rowCupones.'<tr>';
            $rowCupones=$rowCupones.'<th style=" text-align: start; background-color: #EFEFEF; border-right: 1px #EFEFEF solid;">';
            $rowCupones=$rowCupones.'<span style="margin-left: 10px;">Número de cupón</span>';
            $rowCupones=$rowCupones.'</th>';
            $rowCupones=$rowCupones.'<th style=" text-align: start; background-color: #EFEFEF; border-right: 1px #EFEFEF solid;">';
            $rowCupones=$rowCupones.'<span style="margin-left: 10px;">Tipo de cupón</span>';
            $rowCupones=$rowCupones.'</th>';
            $rowCupones=$rowCupones.'<th style=" text-align: start; background-color: #EFEFEF; border-right: 1px #EFEFEF solid;">';
            $rowCupones=$rowCupones.'<span style="margin-left: 10px;">Valor aplicado</span>';
            $rowCupones=$rowCupones.'</th>';
            $rowCupones=$rowCupones.'</tr>';
            $rowCupones=$rowCupones.'</thead>';
            $rowCupones=$rowCupones.'<tbody>';
            $cuponesData=$responseCupones['data'];
            if (count($cuponesData)!=0) {
                for ($i=0; $i <count($cuponesData) ; $i++) {
                    $rowCupones=$rowCupones.'<tr>';
                    $rowCupones=$rowCupones.'<td style="padding: 5px; text-align: start; background-color: #fdfdfd; border-left: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid;">';
                    $rowCupones=$rowCupones.'<span style="margin-left: 10px; font-weight:900;">'.strval($cuponesData[$i]['NUMCUP']).'</span>';
                    $rowCupones=$rowCupones.'</td>';
                    $rowCupones=$rowCupones.'<td style="padding: 5px; text-align: start; background-color: #fdfdfd; border-bottom: 1px #EFEFEF solid;">';
                    $rowCupones=$rowCupones.'<span style="margin-left: 10px; font-weight:600;">'.strval($cuponesData[$i]['PEDMAG']).'</span>';
                    $rowCupones=$rowCupones.'</td>';
                    $rowCupones=$rowCupones.'<td style="padding: 5px; text-align: start; background-color: #fdfdfd; border-right: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid;">';
                    $rowCupones=$rowCupones.'<span style="margin-left: 10px; font-weight:600;">' .$mon.strval(number_format(floatval($cuponesData[$i]['VALOR']),2,".",",")).'</span>';
                    $rowCupones=$rowCupones.'</td>';
                    $rowCupones=$rowCupones.'</tr>';
                    $cuponesTotal=$cuponesTotal+floatval($cuponesData[$i]['VALOR']);
                }
            }
            $rowCupones=$rowCupones.'</tbody>';
            $rowCupones=$rowCupones.'</table>';
            $rowCupones=$rowCupones.'</td>';
            $rowCupones=$rowCupones.'</tr>';
            $rowCupones=$rowCupones.'</tbody>';
            $rowCupones=$rowCupones.'</table>';
            $rowCupones=$rowCupones.'</div>';
        }
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">- Cupones</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($cuponesTotal,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $granTotal=$granTotal-$cuponesTotal;
        if ($pais=='INT') {
            $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
            $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Gran Total</td>';
            $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px; font-weight: 600; font-size: 13px;">' .$mon.strval(number_format($granTotal,2,".",",")).'</td>';
            $rowTotales=$rowTotales.'</tr>';
            $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid;">';
            $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Gran Total (Lempiras)</td>';
            $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px; font-size: 13px;">L '.strval(number_format(floatval($granTotal*$factorCambio),2,".",",")).'</td>';
            $rowTotales=$rowTotales.'</tr>';
        }else {
            $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid;">';
            $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Gran Total</td>';
            $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px; font-weight: 600; font-size: 13px;">' .$mon.strval(number_format($granTotal,2,".",",")).'</td>';
            $rowTotales=$rowTotales.'</tr>';
        }
        //INFORMACIÓN DEL CLIENTE
        $responseInfoClie=$this->GetInfoClie(substr($direccionEnvio,0,3),$codigoCliente);
        $infoFac=[];
        $infoEnv=[];
        if ($responseInfoClie['code']==200) {
            $infoData=$responseInfoClie['data'];
            if (count($infoData)!=0) {
                if (array_key_exists('FAC', $infoData)) {
                    $infoFac=$infoData['FAC'];
                }
                if (array_key_exists('ENV', $infoData)) {
                    $infoEnv=$infoData['ENV'];
                }
            }
        }
        $direFac='';
        $direEnv='';
        $ubicFac='';
        $ubicEnv='';
        $teleFac='';
        $teleEnv='';
        if (count($infoFac)!=0) {
            $direFac=$infoFac[0]['DIRECC'];
            $ubicFac=$infoFac[0]['UBICIU'].', '.$infoFac[0]['UBIEST'].', '.$infoFac[0]['UBIPAI'];
            $teleFac=$infoFac[0]['TELNUM'];
        }
        if (count($infoEnv)!=0) {
            $direEnv=$infoEnv[0]['DIRECC'];
            $ubicEnv=$infoEnv[0]['UBICIU'].', '.$infoEnv[0]['UBIEST'].', '.$infoEnv[0]['UBIPAI'];
            $teleEnv=$infoEnv[0]['TELNUM'];
        }
        $rowInformacion='';
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Nombre: '.$nombreCliente.'';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Nombre: '.$nombreCliente.'';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //CUERPO DE LA INFORMACION
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Dirección: '.$direFac;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Dirección: '.$direEnv;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //
        //
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Ubicación: '.$ubicFac;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Ubicación: '.$ubicEnv;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //
        //
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Teléfonos: '.$teleFac;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Teléfonos: '.$teleEnv;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //
        //
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Correo electrónico: <a href = "mailto: '.$emailCliente.'">'.$emailCliente.'</a>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid">';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid">';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //IMPRIMIENDO
        //$clieEmail='amacea21@gmail.com';
        //$clieEmail2='marvin@lovablehn.com';
        $htmlContent = file_get_contents(__DIR__ . "/pedidos/pedidos.html");
        $htmlContent = str_replace("{nombre_cliente}", $cliente, $htmlContent);
        $htmlContent = str_replace("{num_pedido}", $numped, $htmlContent);
        $htmlContent = str_replace("{pedido_compania}", $compania, $htmlContent);
        $htmlContent = str_replace("{fecha_pedido}", $fechaPedido, $htmlContent);
        $htmlContent = str_replace("{pedido_detalles}", $rowDetalle, $htmlContent);
        $htmlContent = str_replace("{pedido_totales}", $rowTotales, $htmlContent);
        $htmlContent = str_replace("{pedido_informacion}", $rowInformacion, $htmlContent);
        $htmlContent = str_replace("{pedido_cupones}", $rowCupones, $htmlContent);
        $htmlContent = str_replace("{pedido_metodoPago}", $metodoPago, $htmlContent);
        if ($metodoPago!='Pago en Efectivo / Transferencia Bancaria') {
            $mensajeInstruccion='';
        }
        $htmlContent = str_replace("{pedido_instruccion}", $mensajeInstruccion, $htmlContent);
        $htmlContent = str_replace("{pedido_metodoEnvio}", $metodoEnvio, $htmlContent);
        $htmlContent = str_replace("{pedido_footer}", $mensajeFooter, $htmlContent);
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
            //$mail->setFrom($correoOrigen, $sujeto);
            //$mail->addAddress($correoOrigen);
            if ($sendCliente=='1') {
               // $mail->addAddress($emailCliente);
            }
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);
            $mail->Subject =  $asunto;
            $mail->Body=$htmlContent;
           // $mail->send();
            //echo $htmlContent;
            $arrayResult=["message" => 'Message has been sent'];
        } catch (Exception $e) {
            $arrayResult=["message" => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"];
        }
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200,"data" => $arrayResult];
    }
    //ENDPOINT CON TIENDA EN LINEA
    private function GetDeta2(string $numped,string $isVXC): array
    {
            $sql="SELECT T2.CODCIA,T1.SITWEB, T1.NUMORD, T1.SKU, T1.UNIDAD,
            T1.NIVPRE, T1.PRECIO, T1.SUBTOT, T1.DESCUE,
            T1.TIPDES, T1.NOMDES, T1.IMPUES, T1.TOTAL,
            COALESCE(T3.INDOFE,0) INDOFE, COALESCE(T3.PREBAS,0) PREBAS, COALESCE(T3.PREOFE,0) PREOFE
            FROM LBPRDDAT/LO1144 AS T1  INNER JOIN LBPRDDAT/lo1718 AS T2
            ON T1.SITWEB=T2.SITWEB
            LEFT JOIN LBPRDDAT/LO2333 AS T3
             ON T1.SITWEB = T3.SITWEB AND T1.NUMORD = T3.NUMORD AND T1.SKU = T3.SKU
            WHERE T1.NUMORD LIKE '%$numped%' AND T2.ESTADO='A'
            ORDER BY NUMORD";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['CODCIA']=utf8_encode(trim($row['CODCIA']));
                $row['SKU']=trim(utf8_encode($row['SKU']));
                $sku = explode('_', trim(utf8_encode($row['SKU'])));
                $row['PROD']=$sku[0];
                $row['MARCA']=$sku[1];
                $row['TALLA']=$sku[3];
                $row['COLOR']=$sku[2];
                $row['SITWEB']=utf8_encode(trim($row['SITWEB']));
                $factorCambio=1;
                $pais=trim(utf8_encode($row['SITWEB']));
                if (strpos($pais, 'Catalogo') !== false) {
                    $pais=str_replace("Catalogo ", "", $pais);
                }else {
                    $pais=str_replace("Venta en Linea ", "", $pais);
                }
                if ($pais=='INT' && $isVXC==1) {
                    $responseFactor=$this->GetFactor();
                    $factorData=$responseFactor['data'];
                    for ($j=0; $j <count($factorData) ; $j++) {
                        $factorCambio=floatval($factorData[$j]['FACTOR']);
                    }
                }
                $row['NUMORD']=utf8_encode(trim($row['NUMORD']));
                $row['UNIDAD']=utf8_encode(trim($row['UNIDAD']));
                $row['NIVPRE']=utf8_encode(trim($row['NIVPRE']));
                $row['PRECIO']=utf8_encode(floatval(trim($row['PRECIO']))/$factorCambio);
                $row['SUBTOT']=utf8_encode(floatval(trim($row['SUBTOT']))/$factorCambio);
                $row['DESCUE']=utf8_encode(floatval(trim($row['DESCUE']))/$factorCambio);
                $row['TIPDES']=utf8_encode(trim($row['TIPDES']));
                $row['NOMDES']=utf8_encode(trim($row['NOMDES']));
                $row['IMPUES']=utf8_encode(floatval(trim($row['IMPUES']))/$factorCambio);
                $row['TOTAL']=utf8_encode(floatval(trim($row['TOTAL']))/$factorCambio);
                //DESCRIPCION
                $sqlDesc="SELECT ARCCOL, ARCDES, ARCD21 FROM LBPRDDAT/ARCAR1 WHERE ARCCOL LIKE '%$sku[2]%'";
                $resultDesc = odbc_exec($this->db->getConnection(), $sqlDesc);
                while ($rowDesc = odbc_fetch_array($resultDesc)) {
                    $row['DESCRIP']=utf8_encode(trim($rowDesc['ARCD21']));
                }
                //OFERTA
                 //OFERTA
                 $row['OFFER']=0;
                 $row['NEWPRICE']=0;
                 if ($isVXC==1) {
                     $responseOffer=$this->GetOffer( $row['PROD'],$row['TALLA'],$row['COLOR'],$row['MARCA'],$row['CODCIA']);
                     if ($responseOffer['code']==200) {
                         $offerData=$responseOffer['data'];
                         if (count($offerData)!=0) {
                             if ($offerData[0]['LISPR2']==$offerData[1]['LISPR2'] &&
                                 $offerData[1]['LISPR2']==$offerData[2]['LISPR2'] &&
                                 $offerData[2]['LISPR2']==$offerData[3]['LISPR2']) {
                                     $row['OFFER']=1;
                                     $row['PRECIO']=floatval(trim($offerData[4]['LISPR2']))/$factorCambio;
                                     $row['NEWPRICE']=floatval(trim($offerData[0]['LISPR2']))/$factorCambio;
                             }
                         }
                     }
                 }else{
                    $row['INDOFE']=utf8_encode(trim($row['INDOFE']));
                    if ($row['INDOFE']=="1") {
                        $row['OFFER']=1;
                        $row['PRECIO']=utf8_encode(floatval(trim($row['PREBAS']))/$factorCambio);
                        $row['NEWPRICE']=utf8_encode(floatval(trim($row['PREOFE']))/$factorCambio);

                        $subTotal=floatval($row['SUBTOT'])-floatval($row['DESCUE']);
                        $row['SUBTOT']=$subTotal;
                    }else {
                        $row['OFFER']=0;
                        $row['NEWPRICE']=0;
                    }
                 }
                $arrayResult[$i] = $row;
                $i++;
            }
            if (count($arrayResult)!=0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 200,"data" => $arrayResult, "sql" => $sql];
            }else{
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500,"message" => "Error de consulta. Verifique los parametros enviados..."];
            }
    }
    private function SEND2(string $numped, string $sendCliente): array
    {
        //OBTENIEDO DATOS DE ENCABEZADO
        $responseEnca=$this->GetEnca($numped);
        //PROCESANDO DATOS DE ENCABEZADO
        $pais; $correoOrigen; $sujeto;  $asunto;$compania;
        $cliente; $clieEmail; $fechaPedido;
        $encaData=$responseEnca['data'];
        $isVXC=0;
        $rowTotales='';
        $descuentoTotal=0;
        $costoEnvio=0;
        $impuesto=0;
        $granTotal=0;
        $direccionEnvio='';
        $ubicacionEnvio='';
        $codigoCliente='';
        $nombreCliente='';
        $emailCliente='';
        $metodoPago='';
        $metodoEnvio='';
        $mensajeFooter='';
        $mon='';
        $impuestoVal='';
        $factorCambio=1;
        $nivelDescuento=1;
        $logo='';
        for ($i=0; $i <count($encaData) ; $i++) {
            $pais=trim(utf8_encode($encaData[$i]['SITWEB']));
            if (strpos($pais, 'Catalogo') !== false) {
                $isVXC = 1;
                $pais=str_replace("Catalogo ", "", $pais);
                $logo='<img src="https://www.api.lovable.com.hn/uploads/tmp/ImagenCorreos/Encabezado_VXC.png" alt="" style="height:  70px;">';
            }else {
                $isVXC = 0;
                $pais=str_replace("Venta en Linea ", "", $pais);
                $logo='<img src="https://www.api.lovable.com.hn/uploads/tmp/ImagenCorreos/Encabezado_TL.png" alt="" style="height:  70px;">';
            }
            $fechaPedido=trim(utf8_encode($encaData[$i]['FECHAS']));
            $cliente=trim(utf8_encode($encaData[$i]['NOMCLI']));
            $rowTotales=$rowTotales.'<tr style="border: 1px #EFEFEF solid; vertical-align: top;">';
            $rowTotales=$rowTotales.'<td colspan="2" style=" text-align: center; vertical-align: top; padding: 5px;"><span style="margin-right: 80px;">Total</span></td>';
            $rowTotales=$rowTotales.'<td colspan="1" style=" text-align: center; vertical-align: top; padding: 5px;">'.strval($encaData[$i]['TOTUNI']).'</td>';
            $rowTotales=$rowTotales.'<td colspan="3" style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($encaData[$i]['SUBTOT'],2,".",",")).'</td>';
            $rowTotales=$rowTotales.'</tr>';
            $descuentoTotal=floatval($encaData[$i]['DESCUE']);
            $costoEnvio=floatval($encaData[$i]['COSENV']);
            /*switch ($encaData[$i]['NIVPRE']) {
                case '38':
                    $nivelDescuento=4;
                    break;
                    case '37':
                        $nivelDescuento=3;
                        break;
                        case '36':
                            $nivelDescuento=2;
                            break;
                default:
                            $nivelDescuento=1;
                    break;
            }*/
            if ($costoEnvio!=0) {
                $metodoEnvio='Envío a Domicilio';
            }else {
                $metodoEnvio='Cliente recogera pedido en Local';
            }

            $impuesto=floatval($encaData[$i]['IMPUES']);
            $granTotal=floatval($encaData[$i]['TOTORD']);
            $direccionEnvio=trim(utf8_encode($encaData[$i]['DIRENV']));
            $ubicacionEnvio=trim(utf8_encode($encaData[$i]['UBICIU'])).', '.trim(utf8_encode($encaData[$i]['UBIEST'])).', '.trim(utf8_encode($encaData[$i]['UBIPAI']));
            $nivelDescuento=intval($encaData[$i]['NIVDES']);
            $codigoCliente=trim(utf8_encode($encaData[$i]['CODCLI']));
            $nombreCliente=trim(utf8_encode($encaData[$i]['NOMCLI']));
            $emailCliente=trim(utf8_encode($encaData[$i]['EMAIL']));
            $metodoPago=trim(utf8_encode($encaData[$i]['METPAG']));
            $factorCambio=intval($encaData[$i]['FACTOR']);
        }
        $mensajeInstruccion='';
        switch ($pais) {
            case 'HN':
                $mon='L ';
                $impuestoVal='15.0%';
                if ($isVXC==1) {
                    $sujeto='Pedido Ventas por Catálogo Honduras';
                    $correoOrigen='pedidovlc@lovablehn.com';
                    $contra='LovaVC2022';
                    $asunto='Lovable de Honduras, S.A. de C.V.: Nuevo Pedido #'.$numped;
                }else {
                    $sujeto='Lovable E-Commerce Division, S.A.';
                    $correoOrigen='pedidotlhn@lovablehn.com';
                    $contra='L0v6HN451.';
                    $asunto='Lovable E-Commerce Division, S.A. de C.V.: Honduras Nuevo Pedido #'.$numped;
                }
                $compania='Lovable de Honduras, S.A. de C.V.';
                $mensajeInstruccion='<span style="font-weight: 900;">Instrucciones:</span>
                <br><br>
                <span style="font-size: 14px;">
                1. No se aceptarán pagos en cheques personales, institucionales, ni del gobierno a nuestras cuentas de depósito. <br>
                2. No se aceptarán pagos en cheques, ni en efectivo a nuestro personal de producción, administración, ni mucho menos a nuestra Representante del Área de Ventas por Catálogo Lovable. <br>
                3. Los pagos deberán realizarse únicamente como PAGOS EN EFECTIVO y/o transferencias bancarias a las siguientes cuentas:
                <br><br>
                Banco Atlántida: <span style="font-weight: 900;">21-00003686</span><br>
                Banco de Occidente: <span style="font-weight: 900;">11-230-000159-2</span><br>
                Banco Ficohsa: <span style="font-weight: 900;">21-101-00595405</span><br>
                Banpaís: <span style="font-weight: 900;">01-001-002890-8</span><br>
                Banco BAC: <span style="font-weight: 900;">200-351759</span><br>
                <br><br>
                        <span style="font-weight: 900;">NOTA:</span><br>
                        Podrás enviar tu comprobante de pago en efectivo o transferencia electrónica a la siguiente dirección: <a href="mailto: vchonduras@lovablehn.com">vchonduras@lovablehn.com</a>. <br>
                        También vía WhatsApp al +504 9500-2264 o al +504 3365-8657 o al +504 9435-2348 sería otra opción de enviar tu comprobante de pago.
                        </span>';
                $mensajeFooter='Si tienes alguna duda o consulta, puedes escribirnos a <a
                href="mailto: lovable@lovablehn.com">lovable@lovablehn.com</a>, llamarnos al +504 2556-6814 o
                vía Whatsapp al <u>+504 9500-2264 o al +504 3365-8657 o al +504 9435-2348</u>.';
                break;
                case 'SV':
                    $mon='$ ';
                    $impuestoVal='13.0%';
                    $compania='Lovable de El Salvador, S.A. de C.V.';
                    if ($isVXC==1) {
                        $sujeto='Pedido Ventas por Catálogo El Salvador';
                        $correoOrigen='pedidovlcsv@lovablehn.com';
                        $contra='LovaVC2022';

                    }else {
                        $sujeto='Lovable de El Salvador, S.A. de C.V.';
                        $correoOrigen='pedidotlsv@lovablehn.com';
                        $contra='L0v6HN451.';
                    }
                    $asunto='Lovable de El Salvador, S.A. de C.V.: Nuevo Pedido #'.$numped;
                    $mensajeInstruccion='<span style="font-weight: 900;">Instrucciones:</span>
                    <br><br>
                    <span style="font-size: 14px;">
                    1. No se aceptarán pagos en cheques personales, institucionales, ni del gobierno a nuestras cuentas de depósito. <br>
                    2. No se aceptarán pagos en cheques, ni en efectivo a nuestro personal de producción, administración, ni mucho menos a nuestra Representante del Área de Ventas por Catálogo Lovable. <br>
                    3. Los pagos deberán realizarse únicamente como PAGOS EN EFECTIVO y/o transferencias bancarias a las siguientes cuentas:
                    <br><br>
                    Banco Agrícola: <span style="font-weight: 900;">5490390208</span><br>
                    Banco America Central: <span style="font-weight: 900;">200389682</span><br>
                    <br><br>
                            <span style="font-weight: 900;">NOTA:</span><br>
                            Podrás enviar tu comprobante de pago en efectivo o transferencia electrónica a la siguiente dirección: <a href="mailto: vcelsalvador@lovablehn.com">vcelsalvador@lovablehn.com</a>. <br>
                            También vía WhatsApp al +503 7855-1220 sería otra opción de enviar tu comprobante de pago.
                            </span>';
                    $mensajeFooter='Si tienes alguna duda o consulta, puedes escribirnos a <a
                href="mailto: lovable@lovablehn.com">lovable@lovablehn.com</a>, llamarnos al +503 7855-1220, +503 7171-1111, +503 7943-0203  o
                vía Whatsapp al <u>+503 7855-1220</u>.';
                    break;
                    case 'GT':
                        $mon='Q ';
                        $impuestoVal='12.0%';
                        $compania='Lovable Guatemala, S.A.';
                        if ($isVXC==1) {
                            $sujeto='Pedido Ventas por Catálogo Guatemala';
                            $correoOrigen='pedidovlcgt@lovablehn.com';
                            $contra='LovaVC2022';

                        }else {
                            $sujeto='Lovable Guatemala, S.A.';
                            $correoOrigen='pedidotlgt@lovablehn.com';
                            $contra='L0v6HN451.';
                        }
                        $asunto='Lovable Guatemala, S.A.: Nuevo Pedido #'.$numped;
                        $mensajeInstruccion='<span style="font-weight: 900;">Instrucciones:</span>
                        <br><br>
                        <span style="font-size: 14px;">
                        1. No se aceptarán pagos en cheques personales, institucionales, ni del gobierno a nuestras cuentas de depósito. <br>
                        2. No se aceptarán pagos en cheques, ni en efectivo a nuestro personal de producción, administración, ni mucho menos a nuestra Representante del Área de Ventas por Catálogo Lovable. <br>
                        3. Los pagos deberán realizarse únicamente como PAGOS EN EFECTIVO y/o transferencias bancarias a las siguientes cuentas:
                        <br><br>
                        Banrural: <span style="font-weight: 900;">3603007565</span><br>
                        Banco Industrial: <span style="font-weight: 900;">027-191558-6</span><br>
                        Banco G&T: <span style="font-weight: 900;">02-0005544-2</span><br>
                        Interbanco: <span style="font-weight: 900;">1500-24396-5</span><br>
                        BAC Guatemala: <span style="font-weight: 900;">90-050368-1 </span><br>
                        Citibank: <span style="font-weight: 900;">000432025833</span><br>
                        <br><br>
                                <span style="font-weight: 900;">NOTA:</span><br>
                                Podrás enviar tu comprobante de pago en efectivo o transferencia electrónica a la siguiente dirección: <a href="mailto: vcguatemala@lovablehn.com">vcguatemala@lovablehn.com</a>. <br>
                                También vía WhatsApp al +502 3286-6472 o +502 5885-5488 sería otra opción de enviar tu comprobante de pago.
                                </span>';
                        $mensajeFooter='Si tienes alguna duda o consulta, puedes escribirnos a <a
                        href="mailto: lovable@lovablehn.com">lovable@lovablehn.com</a>, llamarnos al +502 2366-5825 o
                        vía Whatsapp al <u>+502 5885-5488 o +502 3286-6472</u>.';
                        break;
                            case 'CR':
                                $mon='₡ ';
                                $impuestoVal='13.0%';
                                $compania='Lovable Costa Rica, S.A.';
                                if ($isVXC==1) {
                                    $sujeto='Pedido Ventas por Catálogo Costa Rica';
                                    $correoOrigen='pedidovlccr@lovablehn.com';
                                    $contra='LovaVC2022';
                                }else {
                                    $sujeto='Lovable Costa Rica, S.A.';
                                    $correoOrigen='pedidotlcr@lovablehn.com';
                                    $contra='L0v6HN451.';
                                }
                                $asunto='Lovable Costa Rica, S.A.: Nuevo Pedido #'.$numped;
                                $mensajeInstruccion='<span style="font-weight: 900;">Instrucciones:</span>
                                    <br><br>
                                    <span style="font-size: 14px;">
                                    1. No se aceptarán pagos en cheques personales, institucionales, ni del gobierno a nuestras cuentas de depósito. <br>
                                    2. No se aceptarán pagos en cheques, ni en efectivo a nuestro personal de producción, administración, ni mucho menos a nuestra Representante del Área de Ventas por Catálogo Lovable. <br>
                                    3. Los pagos deberán realizarse únicamente como PAGOS EN EFECTIVO y/o transferencias bancarias a las siguientes cuentas:
                                    <br><br>
                                    BANCO: <span style="font-weight: 900;">BAC San Jose</span><br>
                                    CUENTA: <span style="font-weight: 900;">909718363</span><br>
                                    CUENTA IBAN: <span style="font-weight: 900;">CR60010200009097183630</span><br>
                                    CEDULA JURIDICA: <span style="font-weight: 900;">3-101-556418</span><br>
                                    <br><br>
                                            <span style="font-weight: 900;">NOTA:</span><br>
                                            Podrás enviar tu comprobante de pago en efectivo o transferencia electrónica a la siguiente dirección: <a href="mailto: vccostarica@lovablehn.com">vccostarica@lovablehn.com</a>. <br>
                                            También vía WhatsApp al +506 7012-6330 sería otra opción de enviar tu comprobante de pago.
                                            </span>';
                                    $mensajeFooter='Si tienes alguna duda o consulta, puedes escribirnos a <a
                                    href="mailto: lovable@lovablehn.com">lovable@lovablehn.com</a>, llamarnos al +506 2221-1107 o
                                    vía Whatsapp al <u>+506 7012-6330</u>.';
                                break;
                                case 'INT':
                                    $mon='$ ';
                                    $impuestoVal='15.0%';
                                    $compania='Lovable de Honduras, S.A. de C.V.';
                                    if ($isVXC==1) {
                                        $sujeto='Pedido Ventas por Catálogo Honduras';
                                        $correoOrigen='pedidovlc@lovablehn.com';
                                        $contra='LovaVC2022';
                                        $asunto='Lovable de Honduras, S.A. de C.V.: Internacional Nuevo Pedido #'.$numped;
                                    }else {
                                        $sujeto='Lovable E-Commerce Division, S.A. de C.V.';
                                        $correoOrigen='pedidotlni@lovablehn.com';
                                        $contra='L0v6HN451.';
                                        $asunto='Lovable E-Commerce Division, S.A. de C.V.: Internacional Nuevo Pedido #'.$numped;
                                    }
                                    $mensajeInstruccion='';
                                    $mensajeFooter='Si tienes alguna duda o consulta, puedes escribirnos a <a
                                    href="mailto: lovable@lovablehn.com">lovable@lovablehn.com</a>, llamarnos al +504 2556-6814 o
                                    vía Whatsapp al +504 9500-2264 o al +504 3365-8657 o al +504 9435-2348</u>.
                                    <br><br>
                                    Si deseas comunicarte de forma gratuita desde los Estados Unidos, marca <b>1-800-568-5406</b>
                                    los días Lunes a Jueves de 7:30 am - 5:30 pm y los Viernes de 7:30 am - 4:30 pm GMT-6.';
                                    break;
                                default:
                                    break;
        }
        //OBTENIEDO DATOS DE DETALLE
        $responseDeta=$this->GetDeta2($numped,$isVXC);
        //PROCESANDO DATOS DE DETALLE
        $detaData=$responseDeta['data'];
        $rowDetalle='';
        $prodRegular=0;
        $prodRegularCount=0;
        $prodOferta=0;
        $prodOfertaCount=0;
        $lastChar='';
        for ($i=0; $i <count($detaData) ; $i++) {
             $rowDetalle=$rowDetalle.'<tr style="border: 1px #EFEFEF solid; vertical-align: top;">';
             $rowDetalle=$rowDetalle.'<td style="width: 11%; text-align: center; vertical-align: top; font-weight: 600; padding: 5px;">';
                if ($detaData[$i]['MARCA']==450) {
                    $prod = strval($detaData[$i]['PROD']);
                    $lastChar = substr($prod, -1);
                    $prod = substr($prod, 0, -1);
                    $detaData[$i]['PROD']=$prod;
                }
             $rowDetalle=$rowDetalle. strval($detaData[$i]['PROD']);
             $rowDetalle=$rowDetalle.'</td>';
             $rowDetalle=$rowDetalle.'<td style="width: 30%; text-align: center;  vertical-align: top; margin: 0 auto;">';
             $rowDetalle=$rowDetalle.'<table style="margin: auto;">';
             $rowDetalle=$rowDetalle.'<tbody>';
             $rowDetalle=$rowDetalle.'<tr>';

            switch ($lastChar) {
                case 'T':
                    $rowDetalle=$rowDetalle.'<td style="text-align: end;">Talla Top:</td>';
                    break;
                    case 'B':
                        $rowDetalle=$rowDetalle.'<td style="text-align: end;">Talla Bikini:</td>';
                        break;
                    default:
                        $rowDetalle=$rowDetalle.'<td style="text-align: end;">Talla:</td>';
                        break;
                }
             $rowDetalle=$rowDetalle.'<td style="font-weight: 600; text-align: start;">'.strval($detaData[$i]['TALLA']).'</td>';
             $rowDetalle=$rowDetalle.'</tr>';
             $rowDetalle=$rowDetalle.'<tr>';
             $rowDetalle=$rowDetalle.'<td style="text-align: end;">Color:</td>';
             $rowDetalle=$rowDetalle.'<td style="font-weight: 600; text-align: start;">'.strval($detaData[$i]['COLOR']).'</td>';
             $rowDetalle=$rowDetalle.'</tr>';
             $rowDetalle=$rowDetalle.'<tr>';
             $rowDetalle=$rowDetalle.'<td colspan="2" style="font-weight: 600; text-align: center;">'.strval($detaData[$i]['DESCRIP']).'</td>';
             $rowDetalle=$rowDetalle.'</tr>';
             $rowDetalle=$rowDetalle.'</tbody>';
             $rowDetalle=$rowDetalle.'</table>';
             $rowDetalle=$rowDetalle.'</td>';
             $rowDetalle=$rowDetalle.'<td style="width: 5%; text-align: center; vertical-align: top; padding: 5px;">';
             $rowDetalle=$rowDetalle. strval($detaData[$i]['UNIDAD']);
             $rowDetalle=$rowDetalle.'</td>';
                if ($detaData[$i]['OFFER']==1) {
                    $prodOfertaCount=$prodOfertaCount+intval($detaData[$i]['UNIDAD']);
                    if ($isVXC==1) {
                        $prodOferta=$prodOferta+floatval($detaData[$i]['NEWPRICE'])*intval($detaData[$i]['UNIDAD']);
                      }else {
                        $prodOferta=$prodOferta+floatval($detaData[$i]['PRECIO'])*intval($detaData[$i]['UNIDAD']);
                    }

                    $rowDetalle=$rowDetalle.'<td style="width: 30%; text-align: center; padding: 5px;">';
                    $rowDetalle=$rowDetalle.'<span>'.$mon.strval(number_format(floatval($detaData[$i]['NEWPRICE']),2,".",",")).'&nbsp;&nbsp;</span>';
                    $rowDetalle=$rowDetalle.'<span style="text-decoration: line-through; color: #8e8e8e;">'.$mon.strval(number_format(floatval($detaData[$i]['PRECIO']),2,".",",")).'</span>&nbsp;&nbsp;';
                    $rowDetalle=$rowDetalle.'<span style="background-color: red; color: white; padding: 4px; border-radius: 5px;">Oferta</span>';
                    $rowDetalle=$rowDetalle.'</td>';
                }else {
                    $prodRegularCount=$prodRegularCount+intval($detaData[$i]['UNIDAD']);
                    $prodRegular=$prodRegular+floatval($detaData[$i]['PRECIO'])*intval($detaData[$i]['UNIDAD']);;
                    $rowDetalle=$rowDetalle.'<td style="width: 30%; text-align: center; vertical-align: top; padding: 5px;">';
                    $rowDetalle=$rowDetalle. $mon.strval(number_format(floatval($detaData[$i]['PRECIO']),2,".",","));
                    $rowDetalle=$rowDetalle.'</td>';
                }
             $rowDetalle=$rowDetalle.'<td style="width: 10%; text-align: center; vertical-align: top; padding: 5px;">';
             $rowDetalle=$rowDetalle. $mon.strval(number_format(floatval($detaData[$i]['DESCUE']),2,".",","));
             $rowDetalle=$rowDetalle.'</td>';
             $rowDetalle=$rowDetalle.'<td style="width: 14%; text-align: end; vertical-align: top; padding: 5px;">';
             $rowDetalle=$rowDetalle. $mon.strval(number_format(floatval($detaData[$i]['SUBTOT']),2,".",","));
             $rowDetalle=$rowDetalle.'</td>';
             $rowDetalle=$rowDetalle.'<td  style="width: 1%;">';
             $rowDetalle=$rowDetalle.'</td>';
             $rowDetalle=$rowDetalle.'</tr>';
        }
        //TOTALES
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Productos a precio regular</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($prodRegular,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Productos en oferta</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($prodOferta,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Total ('.(floatval($prodRegularCount)+floatval($prodOfertaCount)).')</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format((floatval($prodRegular)+floatval($prodOferta)),2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">- Descuento (Nivel '.$nivelDescuento.')</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($descuentoTotal,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">+ Costo de envío</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($costoEnvio,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $totAntesImpuesto=(floatval($prodRegular)+floatval($prodOferta))-floatval($descuentoTotal)+floatval($costoEnvio);
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Total antes de impuesto</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($totAntesImpuesto,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">+ Impuesto ('.$impuestoVal.')</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($impuesto,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $subTotal=strval(number_format((floatval($totAntesImpuesto)+floatval($impuesto)),2,".",","));
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">SubTotal</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.$subTotal.'</td>';
        $rowTotales=$rowTotales.'</tr>';
         //CUPONES
         $cuponesTotal=0;
         $rowCupones='';
        $responseCupones=$this->GetCupones($numped);
        if ($responseCupones['code']==200) {
            $rowCupones=$rowCupones.'<div style="padding: 20px;">';
            $rowCupones=$rowCupones.'<table style="width: 100%; font-size: 14px; font-family: Verdana, Geneva, Tahoma, sans-serif; border-collapse: collapse;">';
            $rowCupones=$rowCupones.'<thead>';
            $rowCupones=$rowCupones.'<tr>';
            $rowCupones=$rowCupones.'<th style="width: 49%; text-align: start; background-color: #EFEFEF; border-right: 1px #EFEFEF solid;">';
            $rowCupones=$rowCupones.'<span style="margin-left: 10px;">Cupones</span>';
            $rowCupones=$rowCupones.'</th>';
            $rowCupones=$rowCupones.'</tr>';
            $rowCupones=$rowCupones.'</thead>';
            $rowCupones=$rowCupones.'<tbody>';
            $rowCupones=$rowCupones.'<tr>';
            $rowCupones=$rowCupones.'<td style="padding: 10px 10px;  border: 1px #EFEFEF solid;">';
            $rowCupones=$rowCupones.'<table style="width: 100%; font-size: 14px; font-family: Verdana, Geneva, Tahoma, sans-serif; border-collapse: collapse;">';
            $rowCupones=$rowCupones.'<thead>';
            $rowCupones=$rowCupones.'<tr>';
            $rowCupones=$rowCupones.'<th style=" text-align: start; background-color: #EFEFEF; border-right: 1px #EFEFEF solid;">';
            $rowCupones=$rowCupones.'<span style="margin-left: 10px;">Número de cupón</span>';
            $rowCupones=$rowCupones.'</th>';
            $rowCupones=$rowCupones.'<th style=" text-align: start; background-color: #EFEFEF; border-right: 1px #EFEFEF solid;">';
            $rowCupones=$rowCupones.'<span style="margin-left: 10px;">Tipo de cupón</span>';
            $rowCupones=$rowCupones.'</th>';
            $rowCupones=$rowCupones.'<th style=" text-align: start; background-color: #EFEFEF; border-right: 1px #EFEFEF solid;">';
            $rowCupones=$rowCupones.'<span style="margin-left: 10px;">Valor aplicado</span>';
            $rowCupones=$rowCupones.'</th>';
            $rowCupones=$rowCupones.'</tr>';
            $rowCupones=$rowCupones.'</thead>';
            $rowCupones=$rowCupones.'<tbody>';
            $cuponesData=$responseCupones['data'];
            if (count($cuponesData)!=0) {
                for ($i=0; $i <count($cuponesData) ; $i++) {
                    $rowCupones=$rowCupones.'<tr>';
                    $rowCupones=$rowCupones.'<td style="padding: 5px; text-align: start; background-color: #fdfdfd; border-left: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid;">';
                    $rowCupones=$rowCupones.'<span style="margin-left: 10px; font-weight:900;">'.strval($cuponesData[$i]['NUMCUP']).'</span>';
                    $rowCupones=$rowCupones.'</td>';
                    $rowCupones=$rowCupones.'<td style="padding: 5px; text-align: start; background-color: #fdfdfd; border-bottom: 1px #EFEFEF solid;">';
                    $rowCupones=$rowCupones.'<span style="margin-left: 10px; font-weight:600;">'.strval($cuponesData[$i]['PEDMAG']).'</span>';
                    $rowCupones=$rowCupones.'</td>';
                    $rowCupones=$rowCupones.'<td style="padding: 5px; text-align: start; background-color: #fdfdfd; border-right: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid;">';
                    $rowCupones=$rowCupones.'<span style="margin-left: 10px; font-weight:600;">' .$mon.strval(number_format(floatval($cuponesData[$i]['VALOR'])/floatval($factorCambio),2,".",",")).'</span>';
                    $rowCupones=$rowCupones.'</td>';
                    $rowCupones=$rowCupones.'</tr>';
                    $cuponesTotal=$cuponesTotal+floatval($cuponesData[$i]['VALOR'])/floatval($factorCambio);
                }
            }
            $rowCupones=$rowCupones.'</tbody>';
            $rowCupones=$rowCupones.'</table>';
            $rowCupones=$rowCupones.'</td>';
            $rowCupones=$rowCupones.'</tr>';
            $rowCupones=$rowCupones.'</tbody>';
            $rowCupones=$rowCupones.'</table>';
            $rowCupones=$rowCupones.'</div>';
        }
        $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">- Cupones</td>';
        $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px;">' .$mon.strval(number_format($cuponesTotal,2,".",",")).'</td>';
        $rowTotales=$rowTotales.'</tr>';
        //
        $granTotal=$granTotal-$cuponesTotal;
        if ($pais=='INT' && $isVXC==1) {
            $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
            $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Gran Total</td>';
            $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px; font-weight: 600; font-size: 13px;">' .$mon.strval(number_format($granTotal,2,".",",")).'</td>';
            $rowTotales=$rowTotales.'</tr>';
            $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid;">';
            $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Gran Total (Lempiras)</td>';
            $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px; font-size: 13px;">L '.strval(number_format(floatval($granTotal*$factorCambio),2,".",",")).'</td>';
            $rowTotales=$rowTotales.'</tr>';
        }else {
            $rowTotales=$rowTotales.'<tr style="border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid;">';
            $rowTotales=$rowTotales.'<td colspan="5"  style="text-align: center; vertical-align: top; padding: 5px; text-align: end;">Gran Total</td>';
            $rowTotales=$rowTotales.'<td colspan="1"  style="text-align: end; vertical-align: top; padding: 5px; font-weight: 600; font-size: 13px;">' .$mon.strval(number_format($granTotal,2,".",",")).'</td>';
            $rowTotales=$rowTotales.'</tr>';
        }
        //INFORMACIÓN DEL CLIENTE
        $responseInfoClie=$this->GetInfoClie(substr($direccionEnvio,0,3),$codigoCliente);
        $infoFac=[];
        $infoEnv=[];
        if ($responseInfoClie['code']==200) {
            $infoData=$responseInfoClie['data'];
            if (count($infoData)!=0) {
                if (array_key_exists('FAC', $infoData)) {
                    $infoFac=$infoData['FAC'];
                }
                if (array_key_exists('ENV', $infoData)) {
                    $infoEnv=$infoData['ENV'];
                }
            }
        }
        $direFac='';
        $direEnv='';
        $ubicFac='';
        $ubicEnv='';
        $teleFac='';
        $teleEnv='';
        if (count($infoFac)!=0) {
            $direFac=$infoFac[0]['DIRECC'];
            $ubicFac=$infoFac[0]['UBICIU'].', '.$infoFac[0]['UBIEST'].', '.$infoFac[0]['UBIPAI'];
            $teleFac=$infoFac[0]['TELNUM'];
        }
        if (count($infoEnv)!=0) {
            $direEnv=$infoEnv[0]['DIRECC'];
            $ubicEnv=$infoEnv[0]['UBICIU'].', '.$infoEnv[0]['UBIEST'].', '.$infoEnv[0]['UBIPAI'];
            $teleEnv=$infoEnv[0]['TELNUM'];
        }
        $rowInformacion='';
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Nombre: '.$nombreCliente.'';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Nombre: '.$nombreCliente.'';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //CUERPO DE LA INFORMACION
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Dirección: '.$direFac;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Dirección: '.$direEnv;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //
        //
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Ubicación: '.$ubicFac;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Ubicación: '.$ubicEnv;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //
        //
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Teléfonos: '.$teleFac;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Teléfonos: '.$teleEnv;
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //
        //
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'Correo electrónico: <a href = "mailto: '.$emailCliente.'">'.$emailCliente.'</a>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid;">';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //
        $rowInformacion=$rowInformacion.'<tr>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid">';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td>';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'<td style="padding-left: 7px; border-left: 1px #EFEFEF solid; border-right: 1px #EFEFEF solid; border-bottom: 1px #EFEFEF solid">';
        $rowInformacion=$rowInformacion.'</td>';
        $rowInformacion=$rowInformacion.'</tr>';
        //IMPRIMIENDO
        //$clieEmail='amacea21@gmail.com';
        //$clieEmail2='marvin@lovablehn.com';
        $htmlContent = file_get_contents(__DIR__ . "/pedidos/pedidos.html");
        $htmlContent = str_replace("{pedido_logo}", $logo, $htmlContent);
        $htmlContent = str_replace("{nombre_cliente}", $cliente, $htmlContent);
        $htmlContent = str_replace("{num_pedido}", $numped, $htmlContent);
        $htmlContent = str_replace("{pedido_compania}", $compania, $htmlContent);
        $htmlContent = str_replace("{fecha_pedido}", $fechaPedido, $htmlContent);
        $htmlContent = str_replace("{pedido_detalles}", $rowDetalle, $htmlContent);
        $htmlContent = str_replace("{pedido_totales}", $rowTotales, $htmlContent);
        $htmlContent = str_replace("{pedido_informacion}", $rowInformacion, $htmlContent);
        $htmlContent = str_replace("{pedido_cupones}", $rowCupones, $htmlContent);
        $htmlContent = str_replace("{pedido_metodoPago}", $metodoPago, $htmlContent);
        if ($metodoPago!='Pago en Efectivo / Transferencia Bancaria') {
            $mensajeInstruccion='';
        }
        $htmlContent = str_replace("{pedido_instruccion}", $mensajeInstruccion, $htmlContent);
        $htmlContent = str_replace("{pedido_metodoEnvio}", $metodoEnvio, $htmlContent);
        $htmlContent = str_replace("{pedido_footer}", $mensajeFooter, $htmlContent);
        $htmlContent = str_replace("{pedido_compania_footer}", $compania, $htmlContent);
        $mail = new PHPMailer(true);
        try {
            $mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $mail->isSMTP();
            $mail->Host       = 'Mail.lovablehn.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $correoOrigen;
            $mail->Password   = $contra;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;
            $mail->setFrom($correoOrigen, $sujeto);
            //$mail->addAddress('amacea21@gmail.com');
            //$mail->addAddress($correoOrigen);
            if ($sendCliente=='1') {
             //$mail->addAddress($emailCliente);
            }
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);
            $mail->Subject =  $asunto;
            $mail->Body=$htmlContent;
            //$mail->send();
            echo $htmlContent;
            $arrayResult=["message" => 'Message has been sent'];
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"data" => $arrayResult];
        } catch (Exception $e) {
            $arrayResult=["message" => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"];
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500,"data" => $arrayResult];
        }

    }
//
    }
?>