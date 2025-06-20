<?php
function obtenerNombreMes($numeroMes)
{
    $nombresMes = array('ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE');
    return $nombresMes[$numeroMes - 1];
}
$mes_actual = date("m");
$ano_actual = date("Y");
$mesfiltro = (isset($_SESSION['mesfiltro2']) && $_SESSION['mesfiltro2'] != '') ? $_SESSION['mesfiltro2'] : $mes_actual;
$anofiltro = (isset($_SESSION['anofiltro']) && $_SESSION['anofiltro'] != '') ? $_SESSION['anofiltro'] : $ano_actual;
$ckfiltro = isset($_SESSION['radioCk']) ? $_SESSION['radioCk'] : 1;
isset($_SESSION['validacion']) ? $_SESSION['validacion'] : $_SESSION['validacion'] = "false";

if (!isset($_SESSION['mesFiltro'])) {
    $_SESSION['mesFiltro'] = $mesfiltro;
} else {
    if ($_SESSION['validacion'] == "true") {
        $_SESSION['mesFiltro'] = $mesfiltro;
        $_SESSION['validacion'] = "false";
    }
}
$cia1 = "";
$cia2 = "";
$cia3 = "";
$cia4 = "";
$cia5 = "";
$cia6 = "";
$cia7 = "";
$sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=11";
$cias = [];
$resultCia = odbc_exec($connIBM, $sqlCia);
while ($rowCias = odbc_fetch_array($resultCia)) {
    array_push($cias, $rowCias['CODCIA']);
}
$cia1 = "CODCIA IN (";
foreach ($cias as $key => $value) {
    $cia1 .= "'" . $value . "'";
    if ($key < count($cias) - 1) {
        $cia1 .= ",";
    }
}
$cia1 .= ")";

$sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=10";
$cias = [];
$resultCia = odbc_exec($connIBM, $sqlCia);
while ($rowCias = odbc_fetch_array($resultCia)) {
    array_push($cias, $rowCias['CODCIA']);
}
$cia2 = "CODCIA IN (";
foreach ($cias as $key => $value) {
    $cia2 .= "'" . $value . "'";
    if ($key < count($cias) - 1) {
        $cia2 .= ",";
    }
}
$cia2 .= ")";

$sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=12";
$cias = [];
$resultCia = odbc_exec($connIBM, $sqlCia);
while ($rowCias = odbc_fetch_array($resultCia)) {
    array_push($cias, $rowCias['CODCIA']);
}
$cia3 = "CODCIA IN (";
foreach ($cias as $key => $value) {
    $cia3 .= "'" . $value . "'";
    if ($key < count($cias) - 1) {
        $cia3 .= ",";
    }
}
$cia3 .= ")";

$sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=13";
$cias = [];
$resultCia = odbc_exec($connIBM, $sqlCia);
while ($rowCias = odbc_fetch_array($resultCia)) {
    array_push($cias, $rowCias['CODCIA']);
}
$cia4 = "CODCIA IN (";
foreach ($cias as $key => $value) {
    $cia4 .= "'" . $value . "'";
    if ($key < count($cias) - 1) {
        $cia4 .= ",";
    }
}
$cia4 .= ")";

$sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=16";
$cias = [];
$resultCia = odbc_exec($connIBM, $sqlCia);
while ($rowCias = odbc_fetch_array($resultCia)) {
    array_push($cias, $rowCias['CODCIA']);
}
$cia5 = "CODCIA IN (";
foreach ($cias as $key => $value) {
    $cia5 .= "'" . $value . "'";
    if ($key < count($cias) - 1) {
        $cia5 .= ",";
    }
}
$cia5 .= ")";
$sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=17";
$cias = [];
$resultCia = odbc_exec($connIBM, $sqlCia);
while ($rowCias = odbc_fetch_array($resultCia)) {
    array_push($cias, $rowCias['CODCIA']);
}
$cia6 = "CODCIA IN (";
foreach ($cias as $key => $value) {
    $cia6 .= "'" . $value . "'";
    if ($key < count($cias) - 1) {
        $cia6 .= ",";
    }
}
$cia6 .= ")";
//DESCRIPCIONES
$marcasDescripcion = "SELECT * FROM LBPRDDAT/DESARC WHERE DESCOD=01";
$resultDescripcion = odbc_exec($connIBM, $marcasDescripcion);
$_SESSION['mesFiltro'] = $_SESSION['mesFiltro'] - 1;
$valorFiltro = $anofiltro . (strlen($_SESSION['mesFiltro']) == 1 ? "0" . $_SESSION['mesFiltro'] : $_SESSION['mesFiltro']);

$selectMes = $mesfiltro;
if ($ckfiltro == 1) {
    $selectMes = "MESPRO=" . $mesfiltro . "";
} else {
    $selectMes = "MESPRO BETWEEN 1 AND " . $mesfiltro . "";
}
//HONDURAS
$marcassql = "SELECT HON.MARCA,HON.DESDES,HON.CANTIDAD CANHON,HON.VALOR VALHON,
                                          GUA.CANTIDAD CANGUA,GUA.VALOR VALGUA,
                                          SAL.CANTIDAD CANSAL,SAL.VALOR VALSAL,
                                          COS.CANTIDAD CANCOS,COS.VALOR VALCOS,
                                          REP.CANTIDAD CANREP,REP.VALOR VALREP,
                                          NIC.CANTIDAD CANNIC,NIC.VALOR VALNIC
  FROM(SELECT MARCA,DESDES,FLOOR(((FLOOR(CANTIDAD)*12) +ROUND((CANTIDAD - FLOOR(CANTIDAD)) * 100))) CANTIDAD, VALOR FROM (
    SELECT MARCA, MAX(DESDES) as DESDES, SUM(CANVEN) CANTIDAD, SUM(VALVEN) VALOR
        FROM (
            SELECT CODCIA, MARCA, CANVEN, VALVEN
            FROM LBPRDDAT/LO2234
            WHERE ANOPRO=" . $anofiltro . " AND " . $selectMes . " AND " . $cia1 . "
        ) T1
        INNER JOIN LBPRDDAT/DESARC T2 ON T1.MARCA=T2.DESCO1 AND T1.CODCIA=T2.DESCOD
        GROUP BY MARCA))AS HON LEFT JOIN 
                        (
                          SELECT MARCA,DESDES,FLOOR(((FLOOR(CANTIDAD)*12) +ROUND((CANTIDAD - FLOOR(CANTIDAD)) * 100))) CANTIDAD, VALOR FROM (
    SELECT MARCA, MAX(DESDES) as DESDES, SUM(CANVEN) CANTIDAD, SUM(VALVEN) VALOR
        FROM (
            SELECT CODCIA, MARCA, CANVEN, VALVEN
            FROM LBPRDDAT/LO2234
            WHERE ANOPRO=" . $anofiltro . " AND " . $selectMes . " AND " . $cia2 . "
        ) T1
        INNER JOIN LBPRDDAT/DESARC T2 ON T1.MARCA=T2.DESCO1 AND T1.CODCIA=T2.DESCOD
        GROUP BY MARCA) ORDER BY MARCA
                        )AS GUA ON HON.MARCA=GUA.MARCA LEFT JOIN 
                        (
                          SELECT MARCA,DESDES,FLOOR(((FLOOR(CANTIDAD)*12) +ROUND((CANTIDAD - FLOOR(CANTIDAD)) * 100))) CANTIDAD, VALOR FROM (
    SELECT MARCA, MAX(DESDES) as DESDES, SUM(CANVEN) CANTIDAD, SUM(VALVEN) VALOR
        FROM (
            SELECT CODCIA, MARCA, CANVEN, VALVEN
            FROM LBPRDDAT/LO2234
            WHERE ANOPRO=" . $anofiltro . " AND " . $selectMes . " AND " . $cia3 . "
        ) T1
        INNER JOIN LBPRDDAT/DESARC T2 ON T1.MARCA=T2.DESCO1 AND T1.CODCIA=T2.DESCOD
        GROUP BY MARCA) ORDER BY MARCA
                        )AS SAL ON HON.MARCA=SAL.MARCA LEFT JOIN 
                        (
                          SELECT MARCA,DESDES,FLOOR(((FLOOR(CANTIDAD)*12) +ROUND((CANTIDAD - FLOOR(CANTIDAD)) * 100))) CANTIDAD, VALOR FROM (
    SELECT MARCA, MAX(DESDES) as DESDES, SUM(CANVEN) CANTIDAD, SUM(VALVEN) VALOR
        FROM (
            SELECT CODCIA, MARCA, CANVEN, VALVEN
            FROM LBPRDDAT/LO2234
            WHERE ANOPRO=" . $anofiltro . " AND " . $selectMes . " AND " . $cia4 . "
        ) T1
        INNER JOIN LBPRDDAT/DESARC T2 ON T1.MARCA=T2.DESCO1 AND T1.CODCIA=T2.DESCOD
        GROUP BY MARCA) ORDER BY MARCA
                        )AS COS ON HON.MARCA = COS.MARCA LEFT JOIN 
                        (
                          SELECT MARCA,DESDES,FLOOR(((FLOOR(CANTIDAD)*12) +ROUND((CANTIDAD - FLOOR(CANTIDAD)) * 100))) CANTIDAD, VALOR FROM (
    SELECT MARCA, MAX(DESDES) as DESDES, SUM(CANVEN) CANTIDAD, SUM(VALVEN) VALOR
        FROM (
            SELECT CODCIA, MARCA, CANVEN, VALVEN
            FROM LBPRDDAT/LO2234
            WHERE ANOPRO=" . $anofiltro . " AND " . $selectMes . " AND (
               " . $cia5 . "
            )
        ) T1
        INNER JOIN LBPRDDAT/DESARC T2 ON T1.MARCA=T2.DESCO1 AND T1.CODCIA=T2.DESCOD
        GROUP BY MARCA) ORDER BY MARCA
                        )AS REP ON HON.MARCA = REP.MARCA LEFT JOIN 
                        (
                          SELECT MARCA,DESDES,FLOOR(((FLOOR(CANTIDAD)*12) +ROUND((CANTIDAD - FLOOR(CANTIDAD)) * 100))) CANTIDAD, VALOR FROM (
    SELECT MARCA, MAX(DESDES) as DESDES, SUM(CANVEN) CANTIDAD, SUM(VALVEN) VALOR
        FROM (
            SELECT CODCIA, MARCA, CANVEN, VALVEN
            FROM LBPRDDAT/LO2234
            WHERE ANOPRO=" . $anofiltro . " AND " . $selectMes . " AND (
                " . $cia6 . "
            )
        ) T1
        INNER JOIN LBPRDDAT/DESARC T2 ON T1.MARCA=T2.DESCO1 AND T1.CODCIA=T2.DESCOD
        GROUP BY MARCA) ORDER BY MARCA
                        )AS NIC ON HON.MARCA = NIC.MARCA
                        ORDER BY HON.MARCA";

$resultMarcas = odbc_exec($connIBM, $marcassql);



?>