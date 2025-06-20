<?php
$_SESSION['tab'] = isset($_COOKIE['tabselected']) ? $_COOKIE['tabselected'] : "1";
$ordenFiltro = isset($_SESSION['Orden']) ? $_SESSION['Orden'] : 1;
$mes_actual = date("m") - 1;
$ano_actual = date("Y");
$mesfiltro = isset($_SESSION['mesfiltro3']) ? $_SESSION['mesfiltro3'] : $mes_actual;
$anofiltro = isset($_SESSION['anofiltro2']) ? $_SESSION['anofiltro2'] : $ano_actual;
$paisfiltro = isset($_SESSION['paisfiltro9']) ? $_SESSION['paisfiltro9'] : 1;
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
                    WHERE T2.GRUC02=1 AND T1.CODIGO=9";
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
                    WHERE T2.GRUC02=1 AND T1.CODIGO=10";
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
                    WHERE T2.GRUC02=1 AND T1.CODIGO=12";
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
                    WHERE T2.GRUC02=1 AND T1.CODIGO=13";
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
                    WHERE T2.GRUC02=1 AND T1.CODIGO=16";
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
$sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=17";
$cias = [];
$resultCia = odbc_exec($connIBM, $sqlCia);
while ($rowCias = odbc_fetch_array($resultCia)) {
    array_push($cias, $rowCias['CODCIA']);
}
$cia7 = "CODCIA IN (";
foreach ($cias as $key => $value) {
    $cia7 .= "'" . $value . "'";
    if ($key < count($cias) - 1) {
        $cia7 .= ",";
    }
}
$cia7 .= ")";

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


$sqlmeses = "SELECT 'Honduras (Lov. Ecommerce)' AS NOMCIA, SUM(PRV12M) PRV12M,SUM(PRV06M) PRV06M,SUM(MIN12M) MIN12M,
     SUM(M1) M1,SUM(M2) M2,SUM(M3) M3,SUM(M4) M4,SUM(M5) M5,SUM(M6) M6,SUM(ORDEN) ORDEN FROM
     (SELECT T1.CODCIA,PRV12M,PRV06M,MIN12M,M1,M2,M3,M4,M5,M6,(M1+M2+M3+M4+M5+M6)Orden FROM(
      SELECT M1.CODCIA, M1.PRV12M,M1.PRV06M, M1.MIN12M,M1.MIN06M M1, M2.MIN06M M2, M3.MIN06M M3,M4.MIN06M M4,M5.MIN06M M5, M6.MIN06M M6 FROM (
      SELECT CODCIA,PRV12M,PRV06M,MIN12M,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia1 . " and ANOPRO=" . $anoConsulta[0] . " AND MESPRO=" . $mesConsulta[0] . ") AS M1
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia1 . " and ANOPRO=" . $anoConsulta[1] . " AND MESPRO=" . ($mesConsulta[1]) . ") AS M2 ON M1.CODCIA=M2.CODCIA
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia1 . " and ANOPRO=" . $anoConsulta[2] . " AND MESPRO=" . ($mesConsulta[2]) . ") AS M3 ON M1.CODCIA=M3.CODCIA
      LEFT JOIN (
        SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
        " . $cia1 . " and ANOPRO=" . $anoConsulta[3] . " AND MESPRO=" . ($mesConsulta[3]) . ") AS M4 ON M1.CODCIA=M4.CODCIA
      LEFT JOIN (
          SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
          " . $cia1 . " and ANOPRO=" . $anoConsulta[4] . " AND MESPRO=" . ($mesConsulta[4]) . ") AS M5 ON M1.CODCIA=M5.CODCIA
      LEFT JOIN (
            SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
            " . $cia1 . " and ANOPRO=" . $anoConsulta[5] . " AND MESPRO=" . ($mesConsulta[5]) . ") AS M6 ON M1.CODCIA=M6.CODCIA
      )AS T1)
      UNION ALL
      SELECT 'Honduras (Mod. Íntima)' AS NOMCIA, SUM(PRV12M) PRV12M,SUM(PRV06M) PRV06M,SUM(MIN12M) MIN12M,
     SUM(M1) M1,SUM(M2) M2,SUM(M3) M3,SUM(M4) M4,SUM(M5) M5,SUM(M6) M6,SUM(ORDEN) ORDEN FROM
     (SELECT T1.CODCIA,PRV12M,PRV06M,MIN12M,M1,M2,M3,M4,M5,M6,(M1+M2+M3+M4+M5+M6)Orden FROM(
      SELECT M1.CODCIA, M1.PRV12M,M1.PRV06M, M1.MIN12M,M1.MIN06M M1, M2.MIN06M M2, M3.MIN06M M3,M4.MIN06M M4,M5.MIN06M M5, M6.MIN06M M6 FROM (
      SELECT CODCIA,PRV12M,PRV06M,MIN12M,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia7 . " and ANOPRO=" . $anoConsulta[0] . " AND MESPRO=" . $mesConsulta[0] . ") AS M1
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia7 . " and ANOPRO=" . $anoConsulta[1] . " AND MESPRO=" . ($mesConsulta[1]) . ") AS M2 ON M1.CODCIA=M2.CODCIA
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia7 . " and ANOPRO=" . $anoConsulta[2] . " AND MESPRO=" . ($mesConsulta[2]) . ") AS M3 ON M1.CODCIA=M3.CODCIA
      LEFT JOIN (
        SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
        " . $cia7 . " and ANOPRO=" . $anoConsulta[3] . " AND MESPRO=" . ($mesConsulta[3]) . ") AS M4 ON M1.CODCIA=M4.CODCIA
      LEFT JOIN (
          SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
          " . $cia7 . " and ANOPRO=" . $anoConsulta[4] . " AND MESPRO=" . ($mesConsulta[4]) . ") AS M5 ON M1.CODCIA=M5.CODCIA
      LEFT JOIN (
            SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
            " . $cia7 . " and ANOPRO=" . $anoConsulta[5] . " AND MESPRO=" . ($mesConsulta[5]) . ") AS M6 ON M1.CODCIA=M6.CODCIA
      )AS T1)
      UNION ALL
      SELECT 'Guatemala' AS NOMCIA, SUM(PRV12M) PRV12M,SUM(PRV06M) PRV06M,SUM(MIN12M) MIN12M,
     SUM(M1) M1,SUM(M2) M2,SUM(M3) M3,SUM(M4) M4,SUM(M5) M5,SUM(M6) M6,SUM(ORDEN) ORDEN FROM
     (SELECT T1.CODCIA,PRV12M,PRV06M,MIN12M,M1,M2,M3,M4,M5,M6,(M1+M2+M3+M4+M5+M6)Orden FROM(
      SELECT M1.CODCIA, M1.PRV12M,M1.PRV06M, M1.MIN12M,M1.MIN06M M1, M2.MIN06M M2, M3.MIN06M M3,M4.MIN06M M4,M5.MIN06M M5, M6.MIN06M M6 FROM (
      SELECT CODCIA,PRV12M,PRV06M,MIN12M,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia2 . " and ANOPRO=" . $anoConsulta[0] . " AND MESPRO=" . $mesConsulta[0] . ") AS M1
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia2 . " and ANOPRO=" . $anoConsulta[1] . " AND MESPRO=" . ($mesConsulta[1]) . ") AS M2 ON M1.CODCIA=M2.CODCIA
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia2 . " and ANOPRO=" . $anoConsulta[2] . " AND MESPRO=" . ($mesConsulta[2]) . ") AS M3 ON M1.CODCIA=M3.CODCIA
      LEFT JOIN (
        SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
        " . $cia2 . " and ANOPRO=" . $anoConsulta[3] . " AND MESPRO=" . ($mesConsulta[3]) . ") AS M4 ON M1.CODCIA=M4.CODCIA
      LEFT JOIN (
          SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
          " . $cia2 . " and ANOPRO=" . $anoConsulta[4] . " AND MESPRO=" . ($mesConsulta[4]) . ") AS M5 ON M1.CODCIA=M5.CODCIA
      LEFT JOIN (
            SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
            " . $cia2 . " and ANOPRO=" . $anoConsulta[5] . " AND MESPRO=" . ($mesConsulta[5]) . ") AS M6 ON M1.CODCIA=M6.CODCIA
      )AS T1)
      UNION ALL
      SELECT 'El Salvador' AS NOMCIA, SUM(PRV12M) PRV12M,SUM(PRV06M) PRV06M,SUM(MIN12M) MIN12M,
     SUM(M1) M1,SUM(M2) M2,SUM(M3) M3,SUM(M4) M4,SUM(M5) M5,SUM(M6) M6,SUM(ORDEN) ORDEN FROM
     (SELECT T1.CODCIA,PRV12M,PRV06M,MIN12M,M1,M2,M3,M4,M5,M6,(M1+M2+M3+M4+M5+M6)Orden FROM(
      SELECT M1.CODCIA, M1.PRV12M,M1.PRV06M, M1.MIN12M,M1.MIN06M M1, M2.MIN06M M2, M3.MIN06M M3,M4.MIN06M M4,M5.MIN06M M5, M6.MIN06M M6 FROM (
      SELECT CODCIA,PRV12M,PRV06M,MIN12M,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia3 . " and ANOPRO=" . $anoConsulta[0] . " AND MESPRO=" . $mesConsulta[0] . ") AS M1
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia3 . " and ANOPRO=" . $anoConsulta[1] . " AND MESPRO=" . ($mesConsulta[1]) . ") AS M2 ON M1.CODCIA=M2.CODCIA
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia3 . " and ANOPRO=" . $anoConsulta[2] . " AND MESPRO=" . ($mesConsulta[2]) . ") AS M3 ON M1.CODCIA=M3.CODCIA
      LEFT JOIN (
        SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
        " . $cia3 . " and ANOPRO=" . $anoConsulta[3] . " AND MESPRO=" . ($mesConsulta[3]) . ") AS M4 ON M1.CODCIA=M4.CODCIA
      LEFT JOIN (
          SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
          " . $cia3 . " and ANOPRO=" . $anoConsulta[4] . " AND MESPRO=" . ($mesConsulta[4]) . ") AS M5 ON M1.CODCIA=M5.CODCIA
      LEFT JOIN (
            SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
            " . $cia3 . " and ANOPRO=" . $anoConsulta[5] . " AND MESPRO=" . ($mesConsulta[5]) . ") AS M6 ON M1.CODCIA=M6.CODCIA
      )AS T1)
      UNION ALL
      SELECT 'Costa Rica' AS NOMCIA, SUM(PRV12M) PRV12M,SUM(PRV06M) PRV06M,SUM(MIN12M) MIN12M,
     SUM(M1) M1,SUM(M2) M2,SUM(M3) M3,SUM(M4) M4,SUM(M5) M5,SUM(M6) M6,SUM(ORDEN) ORDEN FROM
     (SELECT T1.CODCIA,PRV12M,PRV06M,MIN12M,M1,M2,M3,M4,M5,M6,(M1+M2+M3+M4+M5+M6)Orden FROM(
      SELECT M1.CODCIA, M1.PRV12M,M1.PRV06M, M1.MIN12M,M1.MIN06M M1, M2.MIN06M M2, M3.MIN06M M3,M4.MIN06M M4,M5.MIN06M M5, M6.MIN06M M6 FROM (
      SELECT CODCIA,PRV12M,PRV06M,MIN12M,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia4 . " and ANOPRO=" . $anoConsulta[0] . " AND MESPRO=" . $mesConsulta[0] . ") AS M1
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia4 . " and ANOPRO=" . $anoConsulta[1] . " AND MESPRO=" . ($mesConsulta[1]) . ") AS M2 ON M1.CODCIA=M2.CODCIA
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia4 . " and ANOPRO=" . $anoConsulta[2] . " AND MESPRO=" . ($mesConsulta[2]) . ") AS M3 ON M1.CODCIA=M3.CODCIA
      LEFT JOIN (
        SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
        " . $cia4 . " and ANOPRO=" . $anoConsulta[3] . " AND MESPRO=" . ($mesConsulta[3]) . ") AS M4 ON M1.CODCIA=M4.CODCIA
      LEFT JOIN (
          SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
          " . $cia4 . " and ANOPRO=" . $anoConsulta[4] . " AND MESPRO=" . ($mesConsulta[4]) . ") AS M5 ON M1.CODCIA=M5.CODCIA
      LEFT JOIN (
            SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
            " . $cia4 . " and ANOPRO=" . $anoConsulta[5] . " AND MESPRO=" . ($mesConsulta[5]) . ") AS M6 ON M1.CODCIA=M6.CODCIA
      )AS T1)
      UNION ALL
      SELECT 'Nicaragua' AS NOMCIA, SUM(PRV12M) PRV12M,SUM(PRV06M) PRV06M,SUM(MIN12M) MIN12M,
     SUM(M1) M1,SUM(M2) M2,SUM(M3) M3,SUM(M4) M4,SUM(M5) M5,SUM(M6) M6,SUM(ORDEN) ORDEN FROM
     (SELECT T1.CODCIA,PRV12M,PRV06M,MIN12M,M1,M2,M3,M4,M5,M6,(M1+M2+M3+M4+M5+M6)Orden FROM(
      SELECT M1.CODCIA, M1.PRV12M,M1.PRV06M, M1.MIN12M,M1.MIN06M M1, M2.MIN06M M2, M3.MIN06M M3,M4.MIN06M M4,M5.MIN06M M5, M6.MIN06M M6 FROM (
      SELECT CODCIA,PRV12M,PRV06M,MIN12M,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia5 . " and ANOPRO=" . $anoConsulta[0] . " AND MESPRO=" . $mesConsulta[0] . ") AS M1
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia5 . " and ANOPRO=" . $anoConsulta[1] . " AND MESPRO=" . ($mesConsulta[1]) . ") AS M2 ON M1.CODCIA=M2.CODCIA
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia5 . " and ANOPRO=" . $anoConsulta[2] . " AND MESPRO=" . ($mesConsulta[2]) . ") AS M3 ON M1.CODCIA=M3.CODCIA
      LEFT JOIN (
        SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
        " . $cia5 . " and ANOPRO=" . $anoConsulta[3] . " AND MESPRO=" . ($mesConsulta[3]) . ") AS M4 ON M1.CODCIA=M4.CODCIA
      LEFT JOIN (
          SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
          " . $cia5 . " and ANOPRO=" . $anoConsulta[4] . " AND MESPRO=" . ($mesConsulta[4]) . ") AS M5 ON M1.CODCIA=M5.CODCIA
      LEFT JOIN (
            SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
            " . $cia5 . " and ANOPRO=" . $anoConsulta[5] . " AND MESPRO=" . ($mesConsulta[5]) . ") AS M6 ON M1.CODCIA=M6.CODCIA
      )AS T1)
      UNION ALL
      SELECT 'Rep. Dominicana' AS NOMCIA, SUM(PRV12M) PRV12M,SUM(PRV06M) PRV06M,SUM(MIN12M) MIN12M,
     SUM(M1) M1,SUM(M2) M2,SUM(M3) M3,SUM(M4) M4,SUM(M5) M5,SUM(M6) M6,SUM(ORDEN) ORDEN FROM
     (SELECT T1.CODCIA,PRV12M,PRV06M,MIN12M,M1,M2,M3,M4,M5,M6,(M1+M2+M3+M4+M5+M6)Orden FROM(
      SELECT M1.CODCIA, M1.PRV12M,M1.PRV06M, M1.MIN12M,M1.MIN06M M1, M2.MIN06M M2, M3.MIN06M M3,M4.MIN06M M4,M5.MIN06M M5, M6.MIN06M M6 FROM (
      SELECT CODCIA,PRV12M,PRV06M,MIN12M,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia6 . " and ANOPRO=" . $anoConsulta[0] . " AND MESPRO=" . $mesConsulta[0] . ") AS M1
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia6 . " and ANOPRO=" . $anoConsulta[1] . " AND MESPRO=" . ($mesConsulta[1]) . ") AS M2 ON M1.CODCIA=M2.CODCIA
      LEFT JOIN (
      SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
      " . $cia6 . " and ANOPRO=" . $anoConsulta[2] . " AND MESPRO=" . ($mesConsulta[2]) . ") AS M3 ON M1.CODCIA=M3.CODCIA
      LEFT JOIN (
        SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
        " . $cia6 . " and ANOPRO=" . $anoConsulta[3] . " AND MESPRO=" . ($mesConsulta[3]) . ") AS M4 ON M1.CODCIA=M4.CODCIA
      LEFT JOIN (
          SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
          " . $cia6 . " and ANOPRO=" . $anoConsulta[4] . " AND MESPRO=" . ($mesConsulta[4]) . ") AS M5 ON M1.CODCIA=M5.CODCIA
      LEFT JOIN (
            SELECT CODCIA,MIN06M FROM lbprddat/LO1960 WHERE
            " . $cia6 . " and ANOPRO=" . $anoConsulta[5] . " AND MESPRO=" . ($mesConsulta[5]) . ") AS M6 ON M1.CODCIA=M6.CODCIA
      )AS T1)";
$resultMeses = odbc_exec($connIBM, $sqlmeses);

$sqlUnidades = "SELECT * FROM (SELECT 'Honduras' NOMCIA,SUM(UNICOM) UNICOM,SUM(UNIVEN) UNIVEN, SUM(UNIEXI) UNIEXI FROM LBPRDDAT/LO1960 AS T1
      WHERE T1." . $cia1 . " AND ANOPRO=" . $anofiltro . " AND MESPRO=" . $mesfiltro . ")
      UNION ALL (SELECT 'Guatemala' NOMCIA,SUM(UNICOM) UNICOM,SUM(UNIVEN) UNIVEN, SUM(UNIEXI) UNIEXI FROM LBPRDDAT/LO1960 AS T1
      WHERE T1." . $cia2 . " AND ANOPRO=" . $anofiltro . " AND MESPRO=" . $mesfiltro . ")
      UNION ALL (SELECT 'El Salvador' NOMCIA,SUM(UNICOM) UNICOM,SUM(UNIVEN) UNIVEN, SUM(UNIEXI) UNIEXI FROM LBPRDDAT/LO1960 AS T1
      WHERE T1." . $cia3 . " AND ANOPRO=" . $anofiltro . " AND MESPRO=" . $mesfiltro . ")
      UNION ALL (SELECT 'Costa Rica' NOMCIA,SUM(UNICOM) UNICOM,SUM(UNIVEN) UNIVEN, SUM(UNIEXI) UNIEXI FROM LBPRDDAT/LO1960 AS T1
      WHERE T1." . $cia4 . " AND ANOPRO=" . $anofiltro . " AND MESPRO=" . $mesfiltro . ")
      UNION ALL (SELECT 'Nicaragua' NOMCIA,SUM(UNICOM) UNICOM,SUM(UNIVEN) UNIVEN, SUM(UNIEXI) UNIEXI FROM LBPRDDAT/LO1960 AS T1
      WHERE T1." . $cia5 . " AND ANOPRO=" . $anofiltro . " AND MESPRO=" . $mesfiltro . ")
      UNION ALL (SELECT 'Rep. Dominicana' NOMCIA,SUM(UNICOM) UNICOM,SUM(UNIVEN) UNIVEN, SUM(UNIEXI) UNIEXI FROM LBPRDDAT/LO1960 AS T1
      WHERE T1." . $cia6 . " AND ANOPRO=" . $anofiltro . " AND MESPRO=" . $mesfiltro . ")";
$resultUnidades = odbc_exec($connIBM, $sqlUnidades);
?>