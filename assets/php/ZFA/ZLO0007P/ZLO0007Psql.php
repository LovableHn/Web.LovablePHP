<?php

$_SESSION['tab'] = isset($_COOKIE['tabselected']) ? $_COOKIE['tabselected'] : "1";
$mes_actual = date("m");
$ano_actual = date("Y");
$dia_actual = date("d");
$mesFiltro1 = isset($_SESSION['mesFiltro1']) ? (strlen($_SESSION['mesFiltro1']) == 1) ? '0' . $_SESSION['mesFiltro1'] : $_SESSION['mesFiltro1'] : $mes_actual;
$anoFiltro1 = isset($_SESSION['anoFiltro1']) ? trim($_SESSION['anoFiltro1']) : $ano_actual;
$diaFiltro1 = isset($_SESSION['diaFiltro1']) ? (strlen($_SESSION['diaFiltro1']) == 1) ? '0' . $_SESSION['diaFiltro1'] : $_SESSION['diaFiltro1'] : "01";
$mesFiltro2 = isset($_SESSION['mesFiltro2']) ? (strlen($_SESSION['mesFiltro2']) == 1) ? '0' . $_SESSION['mesFiltro2'] : $_SESSION['mesFiltro2'] : $mes_actual;
$anoFiltro2 = isset($_SESSION['anoFiltro2']) ? trim($_SESSION['anoFiltro2']) : $ano_actual;
$diaFiltro2 = isset($_SESSION['diaFiltro2']) ? (strlen($_SESSION['diaFiltro2']) == 1) ? '0' . $_SESSION['diaFiltro2'] : $_SESSION['diaFiltro2'] : $dia_actual;
$ciaFiltro = isset($_SESSION['ciaFiltro']) ? $_SESSION['ciaFiltro'] : 999;
$arrayConversion = "";
if ($ciaFiltro != 1 && $ciaFiltro != 999) {
    $counter = count($ciaFiltro);
    for ($i = 0; $i < $counter; $i++) {
        $arrayConversion .= $ciaFiltro[$i];
        if ($i < $counter - 1) {
            $arrayConversion .= ',';
        }
    }
}
$paisFiltro = isset($_SESSION['paisFiltro']) ? $_SESSION['paisFiltro'] : 1;

$cia = " AND CODCIA IN(35,47,50,52,56,57,59,63,64,65,68,70,72,73,74,75,76,78,82,85,88,90)";
if (isset($_SESSION['clickPais']) && isset($_SESSION['clickCia'])) {
    if ($_SESSION['clickCia'] == 1) {
        if ($ciaFiltro != 1 && $ciaFiltro != 999) {
            for ($i = 0; $i < count($ciaFiltro); $i++) {
                if (
                    $ciaFiltro[$i] == 1 || $ciaFiltro[$i] == 35 || $ciaFiltro[$i] == 47 || $ciaFiltro[$i] == 50 || $ciaFiltro[$i] == 52 || $ciaFiltro[$i] == 56 || $ciaFiltro[$i] == 57 || $ciaFiltro[$i] == 59
                    || $ciaFiltro[$i] == 63 || $ciaFiltro[$i] == 64 || $ciaFiltro[$i] == 65 || $ciaFiltro[$i] == 68 || $ciaFiltro[$i] == 70 || $ciaFiltro[$i] == 72 || $ciaFiltro[$i] == 73
                    || $ciaFiltro[$i] == 74 || $ciaFiltro[$i] == 75 || $ciaFiltro[$i] == 76 || $ciaFiltro[$i] == 78 || $ciaFiltro[$i] == 82 || $ciaFiltro[$i] == 85 || $ciaFiltro[$i] == 90
                ) {
                    $paisFiltro = 1;
                } elseif ($ciaFiltro[$i] == 20 || $ciaFiltro[$i] == 21 || $ciaFiltro[$i] == 22 || $ciaFiltro[$i] == 23 || $ciaFiltro[$i] == 24) {
                    $paisFiltro = 2;
                } elseif ($ciaFiltro[$i] == 49 || $ciaFiltro[$i] == 66 || $ciaFiltro[$i] == 69 || $ciaFiltro[$i] == 71 || $ciaFiltro[$i] == 86 || $ciaFiltro[$i] == 89) {
                    $paisFiltro = 3;
                } elseif ($ciaFiltro[$i] == 48 || $ciaFiltro[$i] == 53 || $ciaFiltro[$i] == 61 || $ciaFiltro[$i] == 62 || $ciaFiltro[$i] == 77) {
                    $paisFiltro = 4;
                } elseif ($ciaFiltro[$i] == 60 || $ciaFiltro[$i] == 80 || $ciaFiltro[$i] == 54) {
                    $paisFiltro = 5;
                } elseif ($ciaFiltro[$i] == 83 || $ciaFiltro[$i] == 87) {
                    $paisFiltro = 6;
                } elseif ($ciaFiltro[$i] == 81 || $ciaFiltro[$i] == 91) {
                    $paisFiltro = 7;
                }

                $cia = " AND CODCIA IN($arrayConversion)";
            }
        } else {
            $cia = " AND CODCIA IN(35,47,50,52,56,57,59,63,64,65,68,70,72,73,74,75,76,78,82,85,88,90)";
            $paisFiltro = 1;
        }

    }
    if ($_SESSION['clickPais'] == 1) {
        $ciaFiltro = [999];
        $_SESSION['ciaFiltro'] = [999];
        if ($paisFiltro == 1) {
            $cia = " AND CODCIA IN(35,47,50,52,56,57,59,63,64,65,68,70,72,73,74,75,76,78,82,85,88,90)";
        } elseif ($paisFiltro == 2) {
            $cia = " AND CODCIA IN(20,22,21,23,24)";
        } elseif ($paisFiltro == 3) {
            $cia = " AND CODCIA IN(49,66,69,71,86,89)";
        } elseif ($paisFiltro == 4) {
            $cia = " AND CODCIA IN(48,53,61,62,77)";
        } elseif ($paisFiltro == 5) {
            $cia = " AND CODCIA IN(60,80,54)";
        } elseif ($paisFiltro == 6) {
            $cia = " AND CODCIA IN(83,87)";
        } elseif ($paisFiltro == 7) {
            $cia = " AND CODCIA IN(81,91)";
        }
    }
} else {
    $usuario = $_SESSION["CODUSU"];
    $urlVal =  $_SERVER["REQUEST_SCHEME"]."://". $_SERVER["SERVER_NAME"] . "/API.LovablePHP/Users/FindAgrupP/?codusu=" . $usuario;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $urlVal);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    if ($e = curl_error($ch)) {
        echo "Error en cURL: " . $e;
        
        $responseArray = null;
    } else {
        // Decodificar la respuesta JSON
        $responseArray = json_decode($response, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "Error al decodificar JSON: "  . json_last_error_msg();
            $responseArray = null;
        }
    }
    curl_close($ch); // Cerrar conexión
    
    // Verificar si existe data
    if ($responseArray && isset($responseArray['data'])) {
        $data = $responseArray['data'];
    } else {
        echo "No se encontró 'data' en la respuesta.";
    }
    $data = [];
    $counter = 0;
    for ($k = 0; $k < count($data); $k++) {
        if ($data[$k]['CODIGO'] == 11) {
            $counter++;
            $ciaFiltro = [999];
            $cia = " AND CODCIA IN(35,47,50,52,56,57,59,63,64,65,68,70,72,73,74,75,76,78,82,85,88,90)";
        } else if ($data[$k]['CODIGO'] == 10) {
            $counter++;
            $cia = " AND CODCIA IN(49,66,69,71,86,89)";
        } else if ($data[$k]['CODIGO'] == 12) {
            $counter++;
            $cia = " AND CODCIA IN(48,53,61,62,77)";
        } else if ($data[$k]['CODIGO'] == 13) {
            $counter++;
            $cia = " AND CODCIA IN(60,80,54)";
        } else if ($data[$k]['CODIGO'] == 16) {
            $counter++;
            $cia = " AND CODCIA IN(83,87)";
        } else if ($data[$k]['CODIGO'] == 15) {
            $counter++;
            $cia = " AND CODCIA IN(81,91)";
        }
    }
    if ($counter == 6) {
        $ciaFiltro = [999];
        $cia = " AND CODCIA IN(35,47,50,52,56,57,59,63,64,65,68,70,72,73,74,75,76,78,82,85,88,90)";
    }
    if (strlen($arrayConversion) > 0) {
        $cia = " AND CODCIA IN($arrayConversion)";
    }
}
//VENTAS
$sqlVentas = "SELECT T1.CODVEN, T1.MAENO3, T1.CANTRA, T1.CANTID, T1.VALOR VALOR1, T2.VALOR VALOR2, T3.VALOR VALOR3 FROM
    (SELECT CODVEN, MAENO3, SUM(CANTRA) CANTRA,SUM(CANTID)
    CANTID,SUM(VALOR) VALOR
    FROM LBPRDDAT/LO1617 T1 INNER JOIN LBPRDDAT/MAEA01 T2
    ON T1.CODCIA=T2.MAEC14 AND T1.CODVEN=T2.MAEC15
    WHERE FECPRO BETWEEN " . $anoFiltro1 . $mesFiltro1 . $diaFiltro1 . " AND " . $anoFiltro2 . $mesFiltro2 . $diaFiltro2 . " " . $cia . "
    GROUP BY CODVEN, MAENO3)T1 left JOIN
    (SELECT CODVEN, SUM(CANTRA) CANTRA,SUM(CANTID)
    CANTID,SUM(VALOR) VALOR FROM LBPRDDAT/LO1617 T1 WHERE FECPRO BETWEEN " . ($anoFiltro1 - 1) . $mesFiltro1 . $diaFiltro1 . " AND " . ($anoFiltro2 - 1) . $mesFiltro2 . $diaFiltro2 . " " . $cia . "
    GROUP BY CODVEN)T2 ON T1.CODVEN=T2.CODVEN  left JOIN
    (SELECT CODVEN, SUM(CANTRA) CANTRA,SUM(CANTID)
    CANTID,SUM(VALOR) VALOR FROM LBPRDDAT/LO1617 T1 WHERE FECPRO BETWEEN " . ($anoFiltro1 - 2) . $mesFiltro1 . $diaFiltro1 . " AND " . ($anoFiltro2 - 2) . $mesFiltro2 . $diaFiltro2 . " " . $cia . "
    GROUP BY CODVEN)T3 ON T1.CODVEN=T3.CODVEN
    ORDER BY VALOR1 DESC ";

$resultVentas = odbc_exec($connIBM, $sqlVentas);

//COMBOBOX
$sqlCOMARC = "SELECT T2.CODSEC,LO0705.CODCIA COMCOD, LO0705.NOMCIA COMDES
   FROM LBPRDDAT/LO0705
   INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = LO0705.CODCIA
   ORDER BY T2.CODSEC";
$resultCOMARC = odbc_exec($connIBM, $sqlCOMARC);
?>