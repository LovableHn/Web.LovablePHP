<?php

$_SESSION['tab'] = isset($_COOKIE['tabselected']) ? $_COOKIE['tabselected'] : "1";
$ordenFiltro = isset($_SESSION['Orden']) ? $_SESSION['Orden'] : 1;
$mes_actual = date("m") - 1;
$ano_actual = date("Y");
$mesfiltro = isset($_SESSION['mesfiltro3']) ? $_SESSION['mesfiltro3'] : $mes_actual;
$anofiltro = isset($_SESSION['anofiltro2']) ? $_SESSION['anofiltro2'] : $ano_actual;
$paisfiltro = isset($_SESSION['paisfiltro2']) ? $_SESSION['paisfiltro2'] : 1;
$anoConsulta = array();
$mesConsulta = array();
for ($i = 0; $i < 6; $i++) {
    $fecha = date("Y-m-d", strtotime("-$i months", strtotime("$anofiltro-$mesfiltro-01")));
    $ano = date("Y", strtotime($fecha));
    $mes = date("m", strtotime($fecha));
    $anoConsulta[$i] = $ano;
    $mesConsulta[$i] = $mes;
}
if ($ordenFiltro == 1) {
    $sqlOrden = " ORDER BY T4.CODSEC";
} else if ($ordenFiltro == 2) {
    $sqlOrden = " ORDER BY Orden DESC";
} else {
    $sqlOrden = " ORDER BY Orden ASC";
}


$sqlmeses = "SELECT T4.CODSEC,T1.CODCIA,NOMCIA,PRV12M,PRV06M,MIN12M,M1,M2,M3,M4,M5,M6,(M1+M2+M3+M4+M5+M6)Orden FROM(
      SELECT M1.CODCIA, M1.PRV12M,M1.PRV06M, M1.MIN12M,M1.MIN06M M1, M2.MIN06M M2, M3.MIN06M M3,M4.MIN06M M4,M5.MIN06M M5, M6.MIN06M M6 FROM (
      SELECT CODCIA,PRV12M,PRV06M,MIN12M,MIN06M FROM lbprddat/lo2238 WHERE
      CODCIA IN (1) and ANOPRO=" . $anoConsulta[0] . " AND MESPRO=" . $mesConsulta[0] . ") AS M1
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/lo2238 WHERE
      CODCIA IN (1) and ANOPRO=" . $anoConsulta[1] . " AND MESPRO=" . ($mesConsulta[1]) . ") AS M2 ON M1.CODCIA=M2.CODCIA
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/lo2238 WHERE
      CODCIA IN (1) and ANOPRO=" . $anoConsulta[2] . " AND MESPRO=" . ($mesConsulta[2]) . ") AS M3 ON M1.CODCIA=M3.CODCIA
      LEFT JOIN (
        SELECT CODCIA,MIN06M FROM lbprddat/lo2238 WHERE
        CODCIA IN (1) and ANOPRO=" . $anoConsulta[3] . " AND MESPRO=" . ($mesConsulta[3]) . ") AS M4 ON M1.CODCIA=M4.CODCIA
      LEFT JOIN (
          SELECT CODCIA,MIN06M FROM lbprddat/lo2238 WHERE
          CODCIA IN (1) and ANOPRO=" . $anoConsulta[4] . " AND MESPRO=" . ($mesConsulta[4]) . ") AS M5 ON M1.CODCIA=M5.CODCIA
      LEFT JOIN (
            SELECT CODCIA,MIN06M FROM lbprddat/lo2238 WHERE
            CODCIA IN (1) and ANOPRO=" . $anoConsulta[5] . " AND MESPRO=" . ($mesConsulta[5]) . ") AS M6 ON M1.CODCIA=M6.CODCIA
      )AS T1
      INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA
      INNER JOIN LBPRDDAT/LO0686 AS T4 ON T4.CODCIA = T1.CODCIA " . $sqlOrden . "";
$resultMeses = odbc_exec($connIBM, $sqlmeses);

$sqlUnidades = "SELECT T4.CODSEC,T1.CODCIA,T2.NOMCIA,UNICOM,UNIVEN, UNIEXI FROM LBPRDDAT/lo2238 AS T1
      INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA
      INNER JOIN LBPRDDAT/LO0686 AS T4 ON T4.CODCIA = T1.CODCIA
      WHERE T1.CODCIA IN (1) AND ANOPRO=" . $anofiltro . " AND MESPRO=" . $mesfiltro . "
      ORDER BY T4.CODSEC";

$resultUnidades = odbc_exec($connIBM, $sqlUnidades);