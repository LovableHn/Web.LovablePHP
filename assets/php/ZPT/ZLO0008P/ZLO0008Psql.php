<?php
$_SESSION['tab'] = isset($_COOKIE['tabselected']) ? $_COOKIE['tabselected'] : "1";
$mes_actual = date("m") - 1;
$ano_actual = date("Y");
$mesfiltro = isset($_SESSION['mesfiltro3']) ? $_SESSION['mesfiltro3'] : $mes_actual;
$anofiltro = isset($_SESSION['anofiltro2']) ? $_SESSION['anofiltro2'] : $ano_actual;
$paisfiltro = isset($_SESSION['paisfiltro2']) ? $_SESSION['paisfiltro2'] : 1;
if ($paisfiltro == 8) {
    $paisfiltro = 1;
}
$cia = "";
switch ($paisfiltro) {
    case 1:
        $sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=11";
        break;
    case 2:
        $sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=9";
        break;
    case 3:
        $sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=10";
        break;
    case 4:
        $sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=12";
        break;
    case 5:
        $sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=13";
        break;
    case 6:
        $sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=16";
        break;
    case 7:
        $sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO=15";
        break;
    default:
        $sqlCia = "SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                    T1.CODCIA=T2.GRUC01
                    WHERE T2.GRUC02=1 AND T1.CODIGO IN (11,9,10,12,13,16,15)";
        break;
}
$cias = [];
$resultCia = odbc_exec($connIBM, $sqlCia);
while ($rowCias = odbc_fetch_array($resultCia)) {
    array_push($cias, $rowCias['CODCIA']);
}
$cia = "CODCIA IN (";
foreach ($cias as $key => $value) {
    $cia .= "'" . $value . "'";
    if ($key < count($cias) - 1) {
        $cia .= ",";
    }
}
$cia .= ")";

$anoConsulta = array();
$mesConsulta = array();
for ($i = 0; $i < 6; $i++) {
    $fecha = date("Y-m-d", strtotime("-$i months", strtotime("$anofiltro-$mesfiltro-01")));
    $ano = date("Y", strtotime($fecha));
    $mes = date("m", strtotime($fecha));
    $anoConsulta[$i] = $ano;
    $mesConsulta[$i] = $mes;
}

$sqlmeses = "SELECT T1.MARCA,PRV12M,PRV06M,MIN12M,M1,M2,M3,M4,M5,M6 FROM(
       SELECT M1.MARCA, M1.PRV12M,M1.PRV06M, M1.MIN12M,M1.MIN06M M1, M2.MIN06M M2, M3.MIN06M M3,M4.MIN06M M4,M5.MIN06M M5, M6.MIN06M M6 FROM (
       SELECT MARCA,SUM(PRV12M) PRV12M,SUM(PRV06M) PRV06M,SUM(MIN12M) MIN12M,SUM(MIN06M) MIN06M
      FROM LBPRDDAT/LO2241 WHERE " . $cia . " and ANOPRO=" . $anoConsulta[0] . " AND MESPRO=" . $mesConsulta[0] . " GROUP BY MARCA ) AS M1
       LEFT JOIN (
      SELECT MARCA,SUM(MIN06M) MIN06M
      FROM LBPRDDAT/LO2241 WHERE " . $cia . " and ANOPRO=" . $anoConsulta[1] . " AND MESPRO=" . $mesConsulta[1] . " GROUP BY MARCA ) AS M2 ON M1.MARCA=M2.MARCA
       LEFT JOIN (
        SELECT MARCA,SUM(MIN06M) MIN06M
      FROM LBPRDDAT/LO2241 WHERE " . $cia . " and ANOPRO=" . $anoConsulta[2] . " AND MESPRO=" . $mesConsulta[2] . " GROUP BY MARCA ) AS M3 ON M1.MARCA=M3.MARCA
       LEFT JOIN (
          SELECT MARCA,SUM(MIN06M) MIN06M
      FROM LBPRDDAT/LO2241 WHERE " . $cia . " and ANOPRO=" . $anoConsulta[3] . " AND MESPRO=" . $mesConsulta[3] . " GROUP BY MARCA ) AS M4 ON M1.MARCA=M4.MARCA
         LEFT JOIN (
            SELECT MARCA,SUM(MIN06M) MIN06M
      FROM LBPRDDAT/LO2241 WHERE " . $cia . " and ANOPRO=" . $anoConsulta[4] . " AND MESPRO=" . $mesConsulta[4] . " GROUP BY MARCA ) AS M5 ON M1.MARCA=M5.MARCA
           LEFT JOIN (
             SELECT MARCA,SUM(MIN06M) MIN06M
      FROM LBPRDDAT/LO2241 WHERE " . $cia . " and ANOPRO=" . $anoConsulta[5] . " AND MESPRO=" . $mesConsulta[5] . " GROUP BY MARCA ) AS M6 ON M1.MARCA=M6.MARCA)AS T1 ORDER BY MARCA";

$resultMeses = odbc_exec($connIBM, $sqlmeses);

$sqlUnidades = "SELECT MARCA,SUM(UNICOM) UNICOM,SUM(UNIVEN) UNIVEN,SUM(UNIEXI) UNIEXI FROM
      LBPRDDAT/LO2241 AS T1 WHERE T1." . $cia . " AND ANOPRO=" . $anofiltro . " AND MESPRO=" . $mesfiltro . "
      GROUP BY MARCA ORDER BY MARCA";
$resultUnidades = odbc_exec($connIBM, $sqlUnidades);

$sqlMarcas = "SELECT DESCO1,DESDES FROM LBPRDDAT/DESARC WHERE DESCOD=1 order by desco1";
$resultMarcas = odbc_exec($connIBM, $sqlMarcas);

$marcasLabel[] = array();
$cont = 0;
while ($rowMarcas = odbc_fetch_array($resultMarcas)) {
    $marcasId[$cont] = $rowMarcas['DESCO1'];
    $marcasLabel[$cont] = $rowMarcas['DESDES'];
    $cont++;
}
$lblDocenas = "";
if ($paisfiltro === "01") {
    $lblDocenas = "(Docenas)";
}
?>