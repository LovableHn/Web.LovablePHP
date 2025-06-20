<?php
/*API LOVABLEPHP*/
declare(strict_types=1);
spl_autoload_register(function ($class) {
    require "src/$class.php";
});
set_exception_handler("ErrorHandler::handleException");
header("Content-type: application/json; charset=UTF-8");
$blocked_ips = ['45.166.93.26', '138.204.180.229', '186.2.159.143', '191.103.86.105', '8.208.10.94'];
if (in_array($_SERVER['REMOTE_ADDR'], $blocked_ips)) {
    http_response_code(403);
    echo json_encode(["error" => "Acceso denegado"]);
    exit;
}
if (
    substr($_SERVER['REMOTE_ADDR'], 0, 4) !== '172.'
    && substr($_SERVER['REMOTE_ADDR'], 0, 4) !== '192.'
) {
    http_response_code(403);
    echo json_encode(["error" => "Acceso denegado"]);
    exit;
}
$parts = explode("/", $_SERVER["REQUEST_URI"]);
$prg = $parts[2];
$request = $parts[3];
if ($prg != "" && $request != "") {
    $db = new Database('as400', 'PHPUSER', 'lova202303');
    switch ($prg) {
        case 'Access':
            $usuario = $_GET['user'] ?? '';
            $contra = $_GET['ps'] ?? '';
            $anoing = $_GET['anoing'] ?? '';
            $numemp = $_GET['numemp'] ?? '';
            try {
                $controller = new AccessController($db);
                $controller->processRequest($request, $usuario, $contra, $anoing, $numemp);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'Radio':
            try {
                $controller = new RadioController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'Videos':
            try {
                $controller = new VideosController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'Cortes':
            try {
                $controller = new CortesController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'Users':
            $codusu = $_GET['codusu'] ?? '';
            $contra = $_GET['contra'] ?? '';
            $nomusu = $_GET['nomusu'] ?? '';
            $anoing = $_GET['anoing'] ?? '';
            $numemp = $_GET['numemp'] ?? '';
            $cia = $_GET['cia'] ?? '';
            $nivel = $_GET['nivel'] ?? '';
            $prov1 = $_GET['prov1'] ?? '';
            $prov2 = $_GET['prov2'] ?? '';
            $peresp = $_GET['peresp'] ?? '';
            try {
                $controller = new UsersController($db);
                $controller->processRequest($request, $codusu, $contra, $nomusu, $anoing, $numemp, $cia, $nivel, $prov1, $prov2, $peresp);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'Opc':
            $code2 = $_GET['code2'] ?? '';
            $code = $_GET['code'] ?? '';
            $desc = $_GET['desc'] ?? '';
            $estad = $_GET['estad'] ?? '';
            $modulo = $_GET['modulo'] ?? '';
            $opcion = $_GET['opcion'] ?? '';
            $abrv = $_GET['abrv'] ?? '';
            try {
                $controller = new OpcionesController($db);
                $controller->processRequest($request, $code, $desc, $estad, $modulo, $opcion, $code2, $abrv);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'Index':
            $usuario = $_GET['user'] ?? '';
            $fechaGraficas = $_GET['fechaGraficas'] ?? '';
            $compFiltro = $_GET['compFiltro'] ?? '';
            $dolarescheck = $_GET['dck'] ?? '';
            $mesGraficas1 = $_GET['mesGraficas1'] ?? '';
            $anoGraficas1 = $_GET['anoGraficas1'] ?? '';
            $diagrafica = $_GET['diagrafica'] ?? '';
            $mesGraficas2 = $_GET['mesGraficas2'] ?? '';
            $anoGraficas2 = $_GET['anoGraficas2'] ?? '';
            try {
                $controller = new IndexController($db);
                $controller->processRequest($request, $usuario, $fechaGraficas, $compFiltro, $dolarescheck, $mesGraficas1, $anoGraficas1, $diagrafica, $mesGraficas2, $anoGraficas2);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0001P':
            $fechaFiltro = $_GET['fechaFiltro'] ?? '';
            $compFiltro = $_GET['compFiltro'] ?? '';
            //$compFiltro=str_replace('/',' ',$compFiltro);
            $usuario = $_GET['usuario'] ?? '';
            $case = $_GET['case'] ?? '';
            $ck1 = $_GET['ck1'] ?? 'false';
            $ck2 = $_GET['ck2'] ?? 'false';
            $noFiltro = $_GET['noFiltro'] ?? '';
            $noFiltro2 = $_GET['noFiltro2'] ?? '';
            $mes = $_GET['mes'] ?? '';
            $anio = $_GET['anio'] ?? '';
            $fac = $_GET['fac'] ?? '';
            $vend = $_GET['vend'] ?? '';
            try {
                $controller = new ZLO0001PController($db);
                $controller->processRequest($request, $fechaFiltro, $compFiltro, $usuario, $case, $ck1, $ck2, $noFiltro, $noFiltro2, $mes, $anio, $fac, $vend);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0002P':
            $orden = $_GET['orden'] ?? '';
            $otros = $_GET['otros'] ?? '';
            $filtro = $_GET['filtro'] ?? '';
            $ano = $_GET['ano'] ?? '';
            $mes = $_GET['mes'] ?? '';
            try {
                $controller = new ZLO0002PController($db);
                $controller->processRequest($request, $orden, $otros, $filtro, $ano, $mes);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0003P':
            $ano = $_GET['ano'] ?? '';
            $mes = $_GET['mes'] ?? '';
            $mes2 = $_GET['mes2'] ?? '';
            $marca = $_GET['marca'] ?? '';
            try {
                $controller = new ZLO0003PController($db);
                $controller->processRequest($request, $ano, $mes, $mes2, $marca);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0005P':
            try {
                $controller = new ZLO0005PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0009P':
            $ano = $_GET['anopro'] ?? '';
            $cia = $_GET['cia'] ?? '';
            $agrup = $_GET['agrup'] ?? '';
            try {
                $controller = new ZLO0009PController($db);
                $controller->processRequest($request, $ano, $agrup, $cia);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0010P':
            $ano = $_GET['anopro'] ?? '';
            $cia = $_GET['cia'] ?? '';
            $agrup = $_GET['agrup'] ?? '';
            try {
                $controller = new ZLO0010PController($db);
                $controller->processRequest($request, $ano, $agrup, $cia);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0011P':
            $ano = $_GET['anopro'] ?? '';
            $mes = $_GET['mespro'] ?? '';
            $cia = $_GET['cia'] ?? '';
            try {
                $controller = new ZLO0011PController($db);
                $controller->processRequest($request, $ano, $mes, $cia);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0012P':
            $agrup = $_GET['agrup'] ?? '';
            $cond = $_GET['cond'] ?? '';
            $filtro = $_GET['filtro'] ?? '';
            $title = $_GET['title'] ?? '';
            $estilo = $_GET['estilo'] ?? '';
            $usuario = $_GET['user'] ?? '';
            try {
                $controller = new ZLO0012PController($db);
                $controller->processRequest($request, $agrup, $cond, $filtro, $title, $estilo, $usuario);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0013P':
            $marca = $_GET['marca'] ?? '';
            $plan = $_GET['plan'] ?? '';
            $inventarios = $_GET['inventarios'] ?? '';
            $clasificacion = $_GET['clasificacion'] ?? '';
            $orden = $_GET['orden'] ?? '';
            $filtro = $_GET['filtro'] ?? '';
            $repro = $_GET['repro'] ?? '';
            $estado = $_GET['estado'] ?? '';
            $btnor = $_GET['btnor'] ?? '';
            $formato = $_GET['formato'] ?? '';
            $ano = $_GET['ano'] ?? '';
            $estilo = $_GET['estilo'] ?? '';
            $searchVal = $_GET['searchVal'] ?? '';
            try {
                $controller = new ZLO0013PController($db);
                $controller->processRequest($request, $marca, $plan, $estado, $inventarios, $clasificacion, $orden, $filtro, $repro, $btnor, $formato, $ano, $estilo, $searchVal);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0013PA':
            $marca = $_GET['marca'] ?? '';
            $plan = $_GET['plan'] ?? '';
            $inventarios = $_GET['inventarios'] ?? '';
            $clasificacion = $_GET['clasificacion'] ?? '';
            $orden = $_GET['orden'] ?? '';
            $filtro = $_GET['filtro'] ?? '';
            $repro = $_GET['repro'] ?? '';
            $estado = $_GET['estado'] ?? '';
            $btnor = $_GET['btnor'] ?? '';
            $formato = $_GET['formato'] ?? '';
            $ano = $_GET['ano'] ?? '';
            $estilo = $_GET['estilo'] ?? '';
            $searchVal = $_GET['searchVal'] ?? '';
            try {
                $controller = new ZLO0013PAController($db);
                $controller->processRequest($request, $marca, $plan, $estado, $inventarios, $clasificacion, $orden, $filtro, $repro, $btnor, $formato, $ano, $estilo, $searchVal);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0014P':
            $agrup = $_GET['agrup'] ?? '';
            $title = $_GET['title'] ?? '';
            try {
                $controller = new ZLO0014PController($db);
                $controller->processRequest($request, $agrup, $title);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'EmailSender':
            $pais = $_GET['pais'] ?? '';
            $tipo = $_GET['tipo'] ?? '';
            $clie = $_GET['clie'] ?? '';
            $clieEmail = $_GET['clieEmail'] ?? '';
            $texto = $_GET['texto'] ?? '';
            $numcupon = $_GET['numcupon'] ?? '';
            $moneda = $_GET['moneda'] ?? '';
            $valor = $_GET['valor'] ?? '';
            try {

                $controller = new CorreosCuponController($db);
                $controller->processRequest($request, $pais, $tipo, $clie, $clieEmail, $texto, $numcupon, $moneda, $valor);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0015P':
            $tipo = $_GET['tipo'] ?? '';
            $proveedor = $_GET['proveedor'] ?? '';
            $mod = $_GET['apl'] ?? '';
            $tipoas = $_GET['tip'] ?? '';
            $usuario = $_GET['user'] ?? '';
            $cod = $_GET['cod'] ?? '';
            try {
                $controller = new ZLO0015PController($db);
                $controller->processRequest($request, $tipo, $proveedor, $mod, $tipoas, $usuario, $cod);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0016P':
            $anoing = $_GET['anoing'] ?? '';
            $numemp = $_GET['numemp'] ?? '';
            $nomdoc = $_GET['nomdoc'] ?? '';
            $urldoc = $_GET['urldoc'] ?? '';
            $tipdoc = $_GET['tipdoc'] ?? '';
            $coddep = $_GET['coddep'] ?? '';
            $codsec = $_GET['secdep'] ?? '';
            $cam1 = $_GET['CAM1'] ?? '';
            $cam2 = $_GET['CAM2'] ?? '';
            $cam3 = $_GET['CAM3'] ?? '';
            $cam4 = $_GET['CAM4'] ?? '';
            $cam5 = $_GET['CAM5'] ?? '';
            $cam6 = $_GET['CAM6'] ?? '';
            $cam7 = $_GET['CAM7'] ?? '';
            $cam8 = $_GET['CAM8'] ?? '';
            $cam9 = $_GET['CAM9'] ?? '';
            $cam10 = $_GET['CAM10'] ?? '';
            $fecha1 = $_GET['fecha1'] ?? '';
            $fecha2 = $_GET['fecha2'] ?? '';
            $fecha3 = $_GET['fecha3'] ?? '';
            $fecha4 = $_GET['fecha4'] ?? '';

            $cia = $_GET['cia'] ?? '';
            $prov = $_GET['prv'] ?? '';
            $numdoc = $_GET['doc'] ?? '';
            $mod = $_GET['apl'] ?? '';
            $tipoas = $_GET['tip'] ?? '';
            $tienda = $_GET['tie'] ?? '';
            $cod = $_GET['cod'] ?? '';
            $usuario = $_GET['user'] ?? '';
            $fecgra = $_GET['fecgra'] ?? '';
            $horgra = $_GET['horgra'] ?? '';
            try {
                $controller = new ZLO0016PController($db);
                $controller->processRequest($request, $anoing, $numemp, $nomdoc, $urldoc, $tipdoc, $coddep, $codsec, $cam1, $cam2, $cam3, $cam4, $cam5, $cam6, $cam7, $cam8, $cam9, $cam10, $fecha1, $fecha2, $fecha3, $fecha4, $cia, $prov, $numdoc, $mod, $tipoas, $tienda, $cod, $usuario, $fecgra, $horgra);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0017P':
            $anio = $_GET['anio'] ?? '';
            $paises = $_GET['paises'] ?? '';
            $tiendas = $_GET['tiendas'] ?? '';
            try {
                $controller = new ZLO0017PController($db);
                $controller->processRequest($request, $anio, $paises, $tiendas);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0018P':
            $nomdoc = $_GET['nomdoc'] ?? '';
            $urldoc = $_GET['urldoc'] ?? '';
            $estado = $_GET['estado'] ?? '';
            $prov1 = $_GET['prov1'] ?? '';
            $fech1 = $_GET['fech1'] ?? '';
            $fech2 = $_GET['fech2'] ?? '';
            try {
                $controller = new ZLO0018PController($db);
                $controller->processRequest($request, $nomdoc, $urldoc, $estado, $prov1, $fech1, $fech2);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0019P':
            $anio = $_GET['anio'] ?? '';
            $tiendas = $_GET['tiendas'] ?? '';
            try {
                $controller = new ZLO0019PController($db);
                $controller->processRequest($request, $anio, $tiendas);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0020P':
            $fechaFiltro = $_GET['fechaFiltro'] ?? '';
            $usuario = $_GET['usuario'] ?? '';
            $case = $_GET['case'] ?? '';
            $filtro = $_GET['filtro'] ?? '';
            $mostrar = $_GET['mostrar'] ?? '';
            try {
                $controller = new ZLO0020PController($db);
                $controller->processRequest($request, $fechaFiltro, $usuario, $case, $filtro, $mostrar);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0021P':
            $numped = $_GET['numped'] ?? '';
            $vxc = $_GET['vxc'] ?? '';
            $sendclie = $_GET['sendclie'] ?? '';
            try {
                $controller = new ZLO0021PController($db);
                $controller->processRequest($request, $numped, $vxc, $sendclie);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0022P':
            $numped = $_GET['numped'] ?? '';
            $vxc = $_GET['vxc'] ?? '';
            $sendclie = $_GET['sendclie'] ?? '';
            try {
                $controller = new ZLO0022PController($db);
                $controller->processRequest($request, $numped, $vxc, $sendclie);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0023P':
            $ano = $_GET['anopro'] ?? '';
            $agrup = $_GET['agrup'] ?? '';
            $cia = $_GET['cia'] ?? '';
            try {
                $controller = new ZLO0023PController($db);
                $controller->processRequest($request, $ano, $agrup, $cia);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0024P':
            $ano = $_GET['anopro'] ?? '';
            $cia = $_GET['cia'] ?? '';
            $agrup = $_GET['agrup'] ?? '';
            try {
                $controller = new ZLO0024PController($db);
                $controller->processRequest($request, $ano, $agrup, $cia);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0025P':
            $ano = $_GET['anopro'] ?? '';
            $cia = $_GET['cia'] ?? '';
            $agrup = $_GET['agrup'] ?? '';
            try {
                $controller = new ZLO0025PController($db);
                $controller->processRequest($request, $ano, $agrup, $cia);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0026P':
            $ano = $_GET['anopro'] ?? '';
            $cia = $_GET['cia'] ?? '';
            $agrup = $_GET['agrup'] ?? '';
            try {
                $controller = new ZLO0026PController($db);
                $controller->processRequest($request, $ano, $agrup, $cia);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0027P':
            $ano = $_GET['anopro'] ?? '';
            $cia = $_GET['cia'] ?? '';
            try {
                $controller = new ZLO0027PController($db);
                $controller->processRequest($request, $ano, $cia);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0028P':
            $ano = $_GET['anopro'] ?? '';
            $cia = $_GET['cia'] ?? '';
            try {
                $controller = new ZLO0028PController($db);
                $controller->processRequest($request, $ano, $cia);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0029P':
            $ano = $_GET['anopro'] ?? '';
            $cia = $_GET['cia'] ?? '';
            $linea = $_GET['linea'] ?? '';
            try {
                $controller = new ZLO0029PController($db);
                $controller->processRequest($request, $ano, $cia, $linea);
            } catch (Throwable $e) {

                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0030P':
            $codcli = $_GET['codcli'] ?? '';
            $sendclie = $_GET['sendclie'] ?? '';
            try {
                $controller = new ZLO0030PController($db);
                $controller->processRequest($request, $codcli, $sendclie);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0031P':
            $codcli = $_GET['codcli'] ?? '';
            $sendclie = $_GET['sendclie'] ?? '';
            try {
                $controller = new ZLO0031PController($db);
                $controller->processRequest($request, $codcli, $sendclie);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0032P':
            $numreq = $_GET['numreq'] ?? '';
            $usua = $_GET['usua'] ?? '';
            $fecha = $_GET['fecha'] ?? '';
            $hora = $_GET['hora'] ?? '';
            $fecgra = $_GET['fecgra'] ?? '';
            $horgra = $_GET['horgra'] ?? '';
            try {
                $controller = new ZLO0032PController($db);
                $controller->processRequest($request, $numreq, $usua, $fecha, $hora, $fecgra, $horgra);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0033P':
            $numreq = $_GET['numreq'] ?? '';
            $usua = $_GET['usua'] ?? '';
            $fecha = $_GET['fecha'] ?? '';
            $hora = $_GET['hora'] ?? '';
            $fecgra = $_GET['fecgra'] ?? '';
            $horgra = $_GET['horgra'] ?? '';
            try {
                $controller = new ZLO0033PController($db);
                $controller->processRequest($request, $numreq, $usua, $fecha, $hora, $fecgra, $horgra);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0034P':
            $ano = $_GET['ano'] ?? '';
            $mes = $_GET['mes'] ?? '';
            $usuario = $_GET['usuario'] ?? '';
            $opc = $_GET['opc'] ?? '';
            $cia = $_GET['cia'] ?? '';
            $caso = $_GET['caso'] ?? '';
            $eori = $_GET['eori'] ?? '';
            $efin = $_GET['efin'] ?? '';
            $nivel = $_GET['nivel'] ?? '';
            $area = $_GET['area'] ?? '';
            $servi = $_GET['servi'] ?? '';
            $depa = $_GET['depa'] ?? '';
            $sec = $_GET['sec'] ?? '';
            $estad = $_GET['estad'] ?? '';
            $descri = $_GET['descri'] ?? '';
            $color = $_GET['color'] ?? '';
            $descrp = $_GET['descrp'] ?? '';
            $numero = $_GET['numero'] ?? '';
            try {
                $controller = new ZLO0034PController($db);
                $controller->processRequest($request, $ano, $mes, $usuario, $opc, $cia, $caso, $eori, $efin, $nivel, $area, $servi, $depa, $sec, $estad, $descri, $color, $descrp, $numero);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0035P':
            $d1ini = $_GET['d1ini'] ?? '';
            $d1fin = $_GET['d1fin'] ?? '';
            $d2ini = $_GET['d2ini'] ?? '';
            $d2fin = $_GET['d2fin'] ?? '';
            $usuario = $_GET['usuario'] ?? '';
            $case = $_GET['case'] ?? '';
            $cias = $_GET['cia'] ?? '';
            try {
                $controller = new ZLO0035PController($db);
                $controller->processRequest($request, $d1ini, $d1fin, $d2ini, $d2fin, $usuario, $case, $cias);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0037P':
            $numped = $_GET['numped'] ?? '';
            $vxc = $_GET['vxc'] ?? '';
            $sendclie = $_GET['sendclie'] ?? '';
            try {
                $controller = new ZLO0037PController($db);
                $controller->processRequest($request, $numped, $vxc, $sendclie);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0038P':
            try {
                $agrup = $_GET['agrup'] ?? '';
                $ano = $_GET['ano'] ?? '';
                $mes = $_GET['mes'] ?? '';
                $controller = new ZLO0038PController($db);
                $controller->processRequest($request, $agrup, $ano, $mes);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0038PB':
            try {
                $agrup = $_GET['agrup'] ?? '';
                $ano = $_GET['ano'] ?? '';
                $mes = $_GET['mes'] ?? '';
                $controller = new ZLO0038PBController($db);
                $controller->processRequest($request, $agrup, $ano, $mes);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0039P':
            try {
                $controller = new ZLO0039PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0040P':
            try {
                $controller = new ZLO0040PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0046P':
            try {
                $controller = new ZLO0046PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0047P':
            try {
                $controller = new ZLO0047PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0048P':
            try {
                $controller = new ZLO0048PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0049P':
            try {
                $controller = new ZLO0049PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0050P':
            try {
                $controller = new ZLO0050PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0051P':
            try {
                $controller = new ZLO0051PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0052P':
            try {
                $controller = new ZLO0052PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0053P':
            try {
                $controller = new ZLO0053PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0054P':
            try {
                $controller = new ZLO0054PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0055P':
            try {
                $controller = new ZLO0055PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0056P':
            try {
                $controller = new ZLO0056PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0057P':
            try {
                $controller = new ZLO0057PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0058P':
            try {
                $controller = new ZLO0058PController($db);
                $controller->processRequest($request);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'ZLO0059P':
            try {
                $id = $_GET['id'] ?? '';
                $controller = new ZLO0059PController($db);
                $controller->processRequest($request,$id);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        case 'Ubicaciones':
            try {
                $id = $_GET['id'] ?? '';
                $controller = new UbicacionesController($db);
                $controller->processRequest($request, $id);
            } catch (Throwable $e) {
                ErrorHandler::handleException($e);
            }
            break;
        default:
            print 'Otro programa';
            break;
    }

} else {
    echo 'Bienvenido a la API de LovablePHP';
}

?>