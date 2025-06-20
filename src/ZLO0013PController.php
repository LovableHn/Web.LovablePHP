<?php
class ZLO0013PController
{
    private Database $db;
    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(
        string $request,
        string $marca,
        string $plan,
        string $estado,
        string $inventarios,
        string $clasificacion,
        string $orden,
        string $filtro,
        string $repro,
        string $btnor,
        string $formato,
        string $anoactual,
        string $estilo,
        string $searchVal
    ): void {
        switch ($request) {
            case "List":
                echo json_encode($this->list($marca, $plan, $estado, $inventarios, $clasificacion, $orden, $filtro, $repro, $btnor, $formato, $searchVal));
                break;
            case "ListResumen":
                echo json_encode($this->listResumen($anoactual, $estilo));
                break;
            case "ListDeta":
                echo json_encode($this->listDetalles($marca, $plan, $estado, $inventarios, $clasificacion, $orden, $filtro, $repro, $btnor, $formato, $searchVal, $anoactual));
                break;
            case "SubCon":
                echo json_encode($this->subcon($searchVal));
                break;
            case "CantidadApar":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->cantidadApar($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function list(string $marca, string $plan, string $estado, string $inventarios, string $clasificacion, string $orden, string $filtro, string $repro, string $btnor, string $formato, string $searchVal): array
    {

        /*VARIABLES*/
        $nunmar = "";
        $numar2 = "";
        $nrsql = "LEFT";
        $sqlr2 = "";
        $filtrado = "";
        $planeacion = "";
        $adicion = "";

        if ($marca != 0) {
            $numar2 = "MARCA=$marca AND";
            $marca2 = " AND PV.MARCA='" . $marca . "'";
            $nunmar = "AND HISM10 =" . $marca;
            $marca = " PL.MARCA='" . $marca . "'";
        } else {
            if ($marca == "res") {
                $marcasOn = "100,200,210,250,240,450,500,550,600,650,700,800,900,360,920,930,940,950,230,400";
                $numar2 = "MARCA NOT IN($marcasOn) AND";
                $marca2 = " AND PV.MARCA NOT IN($marcasOn)";
                $nunmar = "AND HISM10 NOT IN($marcasOn)";
                $marca = " PL.MARCA NOT IN($marcasOn)";
            } else {
                $marca = " PL.MARCA>0";
                $marca2 = " AND PV.MARCA>0";
            }
        }
        if ($inventarios != 3) {
            if ($inventarios == 1) {
                $inventarios = " AND PL.TIPINV=1";
            } else {
                $inventarios = " AND PL.TIPINV=2";
            }
        } else {
            $inventarios = "";
        }

        if ($clasificacion == 1) {
            $clasificacion = " AND NOT EXISTS (SELECT 1 FROM LBPRDDAT/LO0124 AS CLA WHERE CLA.CIA = PL.CODCIA AND CLA.MARCA = PL.MARCA AND CLA.ESTILO = PL.ESTILO AND CLA.COLOR = PL.COLOR )";
        } else if ($clasificacion == 2) {
            $clasificacion = " AND EXISTS
             (SELECT 1 FROM LBPRDDAT/LO0124 AS CLA WHERE CLA.CIA = PL.CODCIA AND CLA.MARCA = PL.MARCA AND CLA.ESTILO = PL.ESTILO AND CLA.COLOR = PL.COLOR)";
        } else {
            $clasificacion = " ";
        }
        if ($repro == 1) {
            $nrsql = "INNER";
        } else if ($repro == 2) {
            $sqlr2 = "AND NOT EXISTS (SELECT * FROM LBPRDDAT/LO1046 AS PR WHERE PR.CODCIA = PL.CODCIA AND PR.ESTILO = PL.ESTILO AND PR.COLOR = PL.COLOR AND PR.TALLA = PL.TALLA)";
        }

        if ($filtro == 1) {
            $filtrado = "AND PL.LEATIE<=7";
        } else if ($filtro == 2) {
            $filtrado = "AND PL.LEATIE>7";
            $sqlr2 = "";
        }

        $year = "20" . (date("y"));
        $lastyear = $year - 1;
        $lastyearofmonth = $year;
        $month = date("m");
        $lastmonth = $month - 1;
        if ($lastmonth == 0) {
            $lastmonth = 12;
            $lastyear = $year - 1;
            $lastyearofmonth = $year - 1;
        }


        if ($plan == 1) {
            $adicion = "INNER JOIN (SELECT CIA, ANOPRO, MESPRO, MARCA, ESTILO, COLOR, TALLA, LOGO, TIPINV, UPRMEN, PRIORI, LEATIM, BULTOT FROM lbprddat/lo0377 WHERE PRIORI=1 AND ANOPRO= $year AND MESPRO=$month) AS PV ON PV.CIA = PL.CODCIA AND PV.ESTILO = PL.ESTILO AND PV.COLOR = PL.COLOR AND PV.TALLA = PL.TALLA AND PV.MARCA = PL.MARCA";
            $planeacion = "AND PV.PRIORI=1 AND PV.ANOPRO=" . $year . "AND PV.MESPRO=" . $month . $marca2;
        } else if ($plan == 2) {
            $adicion = "INNER JOIN (SELECT CIA, ANOPRO, MESPRO, MARCA, ESTILO, COLOR, TALLA, LOGO, TIPINV, UPRMEN, PRIORI, LEATIM, BULTOT FROM lbprddat/lo0377 WHERE MARCA>0 AND PRIORI=2 AND ANOPRO= $year AND MESPRO=$month) AS PV ON PV.CIA = PL.CODCIA AND PV.ESTILO = PL.ESTILO AND PV.COLOR = PL.COLOR AND PV.TALLA = PL.TALLA AND PV.MARCA = PL.MARCA";
            $marca = "1=1";
        } else if ($plan == 3) {
            $adicion = "INNER JOIN (SELECT CIA, ANOPRO, MESPRO, MARCA, ESTILO, COLOR, TALLA, LOGO, TIPINV, UPRMEN, PRIORI, LEATIM, BULTOT,PRIORI, LEATIM, BULTOT FROM lbprddat/lo0377 WHERE MARCA>0 AND PRIORI=3 AND ANOPRO= $year AND MESPRO=$month) AS PV ON PV.CIA = PL.CODCIA AND PV.ESTILO = PL.ESTILO AND PV.COLOR = PL.COLOR AND PV.TALLA = PL.TALLA AND PV.MARCA = PL.MARCA";
            $marca = "1=1";
        } else {
            $marca2 = "";
        }
        if ($orden == 1) {
            $orderByClause = " ORDER BY MARCA,ESTILO,COLOR,TALLA";
        } else {
            $orderByClause = " ORDER BY MARCA,ESTILO,TALLA";
        }
        if ($searchVal == '0') {
            if ($formato == 0) {
                $sql = "SELECT * FROM (SELECT ROW_NUMBER() OVER ($orderByClause) AS RowNum, CODCIA, MARCA, ESTILO, COLOR, TALLA, TIPINV,CODCAT, UNIVAA, VALVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, APAVXC, INVPTE, INVPRO, INVPR1, INVCOR, INVMTP, INVPGR,INVPG1,INVPG2, MESINV, UPRM1A, NUMME1, LEATIE, NECPRO, UPRM6A, NUMME6, NUMMEV, MESIN6, UPRMAV,COALESCE(DOCANT,0) DOCANT,COALESCE(VALANT,0) VALANT,DOCVAL,WUNIINV,WUNIINV2, 0 AS IMPORT,0 AS DOZTOT, 0 AS NUEINV,0 AS BALANCE, 0 AS MATPRIMA, COUNT(*) OVER() AS TOTALROWS FROM (SELECT PL.CODCIA, PL.MARCA, PL.ESTILO, PL.COLOR, PL.TALLA,COALESCE(CAT.CODCAT,' ') AS CODCAT, COALESCE(CASE WHEN PR.ESTILO IS NOT NULL THEN 'NR' END, CASE PL.TIPINV WHEN 1 THEN 'L' WHEN 2 THEN 'D' ELSE 'O' END) AS TIPINV, PL.UNIVAA, PL.VALVAA, PL.UPRMAC, PL.NUMMES, PL.UVENRE, PL.UVNRPR, PL.INVAPA, PL.APAVXC, PL.INVPTE, PL.INVPRO, PL.INVPR1, PL.INVCOR, PL.INVMTP, PL.INVPGR,PL.INVPG1,PL.INVPG2, PL.MESINV, PL.UPRM1A, PL.NUMME1, PL.LEATIE, PL.NECPRO, PL.UPRM6A, PL.NUMME6, PL.NUMMEV, PL.MESIN6, PL.UPRMAV, HIS.DOCANT, HIS.VALANT,HIS2.DOCVAL,(PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR+PL.INVMTP) WUNIINV, (PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR) WUNIINV2 FROM LBPRDDAT/LO0164 AS PL LEFT JOIN (SELECT HISA50, HISM10, HIS034, HIS036, HISTA4, SUM(HISCA6) DOCANT, SUM(HISV16) VALANT FROM LBPRDDAT/hisa32 WHERE HIS037 = 1 AND HISA50 = $lastyear $nunmar GROUP BY HISA50, HISM10, HIS034, HIS036, HISTA4) AS HIS ON HIS.HISM10 = PL.MARCA AND HIS.HIS034 = PL.ESTILO AND HIS.HIS036 = PL.COLOR AND HIS.HISTA4 = PL.TALLA $adicion LEFT JOIN (SELECT HISA50,HISM10,HIS034,HIS036,HISTA4,SUM(HISCA6) AS DOCVAL FROM lbprddat/hisa32 WHERE HIS037=1 and HISA50= $lastyearofmonth $nunmar and hisme9=$lastmonth GROUP BY HISA50,HISM10,HIS034,HIS036,HISTA4) AS HIS2 ON HIS2.HISM10 = PL.MARCA AND HIS2.HIS034 = PL.ESTILO AND HIS2.HIS036 = PL.COLOR AND HIS2.HISTA4 = PL.TALLA $nrsql JOIN LBPRDDAT/LO1046 AS PR ON PR.CODCIA = PL.CODCIA AND PR.ESTILO = PL.ESTILO AND PR.COLOR = PL.COLOR AND PR.TALLA = PL.TALLA LEFT JOIN LBPRDDAT/LO2413 AS CAT ON CAT.CODCIA = PL.CODCIA AND CAT.ESTILO = PL.ESTILO WHERE $marca $inventarios $clasificacion $filtrado $sqlr2 $marca2 GROUP BY PL.CODCIA, PL.MARCA, PL.ESTILO, PR.ESTILO, PL.COLOR, PL.TALLA, PL.TIPINV,CAT.CODCAT, UNIVAA, VALVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, APAVXC, VALVAA, UPRMAC, NUMMES, INVAPA, APAVXC, INVPTE, INVPRO, INVPR1, INVCOR, INVMTP, INVPGR,INVPG1,INVPG2, MESINV, UPRM1A, NUMME1, LEATIE, PL.NECPRO, UPRM6A, NUMME6, NUMMEV, MESIN6, UPRMAV, DOCANT, VALANT,DOCVAL $orderByClause) AS T) AS T2  $orderByClause";
            } else if ($formato == 10) {
                $sql = "SELECT * FROM (SELECT ROW_NUMBER() OVER ($orderByClause) AS RowNum, CODCIA, MARCA, ESTILO, COLOR, TALLA, TIPINV,CODCAT, UNIVAA, VALVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, APAVXC, INVPTE, INVPRO, INVPR1, INVCOR, INVMTP, INVPGR,INVPG1,INVPG2, MESINV, UPRM1A, NUMME1, LEATIE, NECPRO, UPRM6A, NUMME6, NUMMEV, MESIN6, UPRMAV,COALESCE(DOCANT,0) DOCANT,COALESCE(VALANT,0) VALANT,DOCVAL,WUNIINV,WUNIINV2, 0 AS IMPORT,0 AS DOZTOT, 0 AS NUEINV,0 AS BALANCE, 0 AS MATPRIMA, COUNT(*) OVER() AS TOTALROWS FROM (SELECT PL.CODCIA, PL.MARCA, PL.ESTILO, PL.COLOR, PL.TALLA,COALESCE(CAT.CODCAT,' ') AS CODCAT, COALESCE(CASE WHEN PR.ESTILO IS NOT NULL THEN 'NR' END, CASE PL.TIPINV WHEN 1 THEN 'L' WHEN 2 THEN 'D' ELSE 'O' END) AS TIPINV, PL.UNIVAA, PL.VALVAA, PL.UPRMAC, PL.NUMMES, PL.UVENRE, PL.UVNRPR, PL.INVAPA, PL.APAVXC, PL.INVPTE, PL.INVPRO, PL.INVPR1, PL.INVCOR, PL.INVMTP, PL.INVPGR,PL.INVPG1,PL.INVPG2, PL.MESINV, PL.UPRM1A, PL.NUMME1, PL.LEATIE, PL.NECPRO, PL.UPRM6A, PL.NUMME6, PL.NUMMEV, PL.MESIN6, PL.UPRMAV, HIS.DOCANT, HIS.VALANT,HIS2.DOCVAL,(PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR+PL.INVMTP) WUNIINV, (PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR) WUNIINV2 FROM LBPRDDAT/LO0164 AS PL LEFT JOIN (SELECT HISA50, HISM10, HIS034, HIS036, HISTA4, SUM(HISCA6) DOCANT, SUM(HISV16) VALANT FROM LBPRDDAT/hisa32 WHERE HIS037 = 1 AND HISA50 = $lastyear $nunmar GROUP BY HISA50, HISM10, HIS034, HIS036, HISTA4) AS HIS ON HIS.HISM10 = PL.MARCA AND HIS.HIS034 = PL.ESTILO AND HIS.HIS036 = PL.COLOR AND HIS.HISTA4 = PL.TALLA $adicion LEFT JOIN (SELECT HISA50,HISM10,HIS034,HIS036,HISTA4,SUM(HISCA6) AS DOCVAL FROM lbprddat/hisa32 WHERE HIS037=1 and HISA50= $lastyearofmonth $nunmar and hisme9=$lastmonth GROUP BY HISA50,HISM10,HIS034,HIS036,HISTA4) AS HIS2 ON HIS2.HISM10 = PL.MARCA AND HIS2.HIS034 = PL.ESTILO AND HIS2.HIS036 = PL.COLOR AND HIS2.HISTA4 = PL.TALLA $nrsql JOIN LBPRDDAT/LO1046 AS PR ON PR.CODCIA = PL.CODCIA AND PR.ESTILO = PL.ESTILO AND PR.COLOR = PL.COLOR AND PR.TALLA = PL.TALLA LEFT JOIN LBPRDDAT/LO2413 AS CAT ON CAT.CODCIA = PL.CODCIA AND CAT.ESTILO = PL.ESTILO WHERE $marca AND PL.MARCA<>450 AND PL.MARCA<>960 AND PL.MARCA<>970 AND PL.MARCA<>995 $inventarios $clasificacion $filtrado $sqlr2 $marca2 AND NOT EXISTS (SELECT 1 FROM LBPRDDAT/LO2269 AS LB WHERE PL.COLOR=LB.COLOR) GROUP BY PL.CODCIA, PL.MARCA, PL.ESTILO, PR.ESTILO, PL.COLOR, PL.TALLA, PL.TIPINV,CAT.CODCAT, UNIVAA, VALVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, APAVXC, VALVAA, UPRMAC, NUMMES, INVAPA, APAVXC, INVPTE, INVPRO, INVPR1, INVCOR, INVMTP, INVPGR, INVPG1, INVPG2, MESINV, UPRM1A, NUMME1, LEATIE, PL.NECPRO, UPRM6A, NUMME6, NUMMEV, MESIN6, UPRMAV, DOCANT, VALANT,DOCVAL $orderByClause) AS T) AS T2 WHERE TIPINV<>'NR' AND MESINV<=12  $orderByClause";
            } else if ($formato == 20) {
                $sql = "SELECT * FROM (SELECT ROW_NUMBER() OVER ($orderByClause) AS RowNum, CODCIA, MARCA, ESTILO, COLOR, TALLA, TIPINV,CODCAT, UNIVAA, VALVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, APAVXC, INVPTE, INVPRO, INVPR1, INVCOR, INVMTP, INVPGR,INVPG1, INVPG2, MESINV, UPRM1A, NUMME1, LEATIE, NECPRO, UPRM6A, NUMME6, NUMMEV, MESIN6, UPRMAV,COALESCE(DOCANT,0) DOCANT,COALESCE(VALANT,0) VALANT,DOCVAL,WUNIINV,WUNIINV2,IMPORT,DOZTOT,cast(NUEINV as decimal(10,2)) NUEINV,cast(BALANCE as decimal(10,2)) BALANCE,cast((BALANCE * UPRM1A) as decimal(10,2)) MATPRIMA, COUNT(*) OVER() AS TOTALROWS FROM (SELECT PL.CODCIA, PL.MARCA, PL.ESTILO, PL.COLOR, PL.TALLA,COALESCE(CAT.CODCAT,' ') AS CODCAT, COALESCE(CASE WHEN PR.ESTILO IS NOT NULL THEN 'NR' END, CASE PL.TIPINV WHEN 1 THEN 'L' WHEN 2 THEN 'D' ELSE 'O' END) AS TIPINV, PL.UNIVAA, PL.VALVAA, PL.UPRMAC, PL.NUMMES, PL.UVENRE, PL.UVNRPR, PL.INVAPA, PL.APAVXC, PL.INVPTE, PL.INVPRO, PL.INVPR1, PL.INVCOR, PL.INVMTP, PL.INVPGR,PL.INVPG1,PL.INVPG2, PL.MESINV, PL.UPRM1A, PL.NUMME1, PL.LEATIE, PL.NECPRO, PL.UPRM6A, PL.NUMME6, PL.NUMMEV, PL.MESIN6, PL.UPRMAV, HIS.DOCANT, HIS.VALANT,HIS2.DOCVAL,(PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR+PL.INVMTP) WUNIINV, (PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR) WUNIINV2, COALESCE(CASE WHEN CLA.CLASIF IS NULL THEN ' ' END, CASE WHEN CLA.CLASIF IS NOT NULL THEN 'I' END) IMPORT, (PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR) DOZTOT,((PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR)/PL.UPRM1A) NUEINV, (CASE WHEN CLA.CLASIF='I' THEN 3-((PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR)/PL.UPRM1A) ELSE ((PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR)/PL.UPRM1A) END) BALANCE FROM LBPRDDAT/LO0164 AS PL LEFT JOIN (SELECT HISA50, HISM10, HIS034, HIS036, HISTA4, SUM(HISCA6) DOCANT, SUM(HISV16) VALANT FROM LBPRDDAT/hisa32 WHERE HIS037 = 1 AND HISA50 = $lastyear $nunmar GROUP BY HISA50, HISM10, HIS034, HIS036, HISTA4) AS HIS ON HIS.HISM10 = PL.MARCA AND HIS.HIS034 = PL.ESTILO AND HIS.HIS036 = PL.COLOR AND HIS.HISTA4 = PL.TALLA $adicion LEFT JOIN (SELECT HISA50,HISM10,HIS034,HIS036,HISTA4,SUM(HISCA6) AS DOCVAL FROM lbprddat/hisa32 WHERE HIS037=1 and HISA50= $lastyearofmonth $nunmar and hisme9=$lastmonth GROUP BY HISA50,HISM10,HIS034,HIS036,HISTA4) AS HIS2 ON HIS2.HISM10 = PL.MARCA AND HIS2.HIS034 = PL.ESTILO AND HIS2.HIS036 = PL.COLOR AND HIS2.HISTA4 = PL.TALLA  $nrsql JOIN LBPRDDAT/LO1046 AS PR ON PR.CODCIA = PL.CODCIA AND PR.ESTILO = PL.ESTILO AND PR.COLOR = PL.COLOR AND PR.TALLA = PL.TALLA LEFT JOIN LBPRDDAT/LO2413 AS CAT ON CAT.CODCIA = PL.CODCIA AND CAT.ESTILO = PL.ESTILO LEFT JOIN LBPRDDAT/LO0124 AS CLA ON CLA.CIA = PL.CODCIA AND CLA.MARCA = PL.MARCA AND CLA.ESTILO = PL.ESTILO AND CLA.COLOR = PL.COLOR WHERE $marca AND PL.MARCA<>450 AND PL.MARCA<>960 AND PL.MARCA<>970 AND PL.MARCA<>995 $inventarios $clasificacion $filtrado $sqlr2 AND NOT EXISTS (SELECT 1 FROM LBPRDDAT/LO2269 AS LB WHERE PL.COLOR=LB.COLOR) GROUP BY PL.CODCIA, PL.MARCA, PL.ESTILO, PR.ESTILO, PL.COLOR, PL.TALLA, PL.TIPINV,CAT.CODCAT, UNIVAA, VALVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, APAVXC, VALVAA, UPRMAC, NUMMES, INVAPA, APAVXC, INVPTE, INVPRO, INVPR1, INVCOR, INVMTP, INVPGR, INVPG1, INVPG2, MESINV, UPRM1A, NUMME1, LEATIE, PL.NECPRO, UPRM6A, NUMME6, NUMMEV, MESIN6, UPRMAV, DOCANT, VALANT,DOCVAL,CLA.CLASIF $orderByClause) AS T) AS T2 WHERE MESINV>=0.01 AND MESINV<=12  $orderByClause";
            } else if ($formato == 30) {
               $sql = "SELECT * FROM (SELECT ROW_NUMBER() OVER ($orderByClause) AS RowNum, CODCIA, MARCA, ESTILO, COLOR, TALLA, TIPINV,CODCAT, UNIVAA, VALVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, APAVXC, INVPTE, INVPRO, INVPR1, INVCOR, INVMTP, INVPGR,INVPG1,INVPG2, MESINV, UPRM1A, NUMME1, LEATIE, NECPRO, UPRM6A, NUMME6, NUMMEV, MESIN6, UPRMAV,COALESCE(DOCANT,0) DOCANT,COALESCE(VALANT,0) VALANT,DOCVAL,WUNIINV,WUNIINV2, 0 AS IMPORT,0 AS DOZTOT, 0 AS NUEINV,0 AS BALANCE, 0 AS MATPRIMA, COUNT(*) OVER() AS TOTALROWS FROM (SELECT PL.CODCIA, PL.MARCA, PL.ESTILO, PL.COLOR, PL.TALLA,COALESCE(CAT.CODCAT,' ') AS CODCAT, COALESCE(CASE WHEN PR.ESTILO IS NOT NULL THEN 'NR' END, CASE PL.TIPINV WHEN 1 THEN 'L' WHEN 2 THEN 'D' ELSE 'O' END) AS TIPINV, PL.UNIVAA, PL.VALVAA, PL.UPRMAC, PL.NUMMES, PL.UVENRE, PL.UVNRPR, PL.INVAPA, PL.APAVXC, PL.INVPTE, PL.INVPRO, PL.INVPR1, PL.INVCOR, PL.INVMTP, PL.INVPGR,PL.INVPG1,PL.INVPG2, PL.MESINV, PL.UPRM1A, PL.NUMME1, PL.LEATIE, PL.NECPRO, PL.UPRM6A, PL.NUMME6, PL.NUMMEV, PL.MESIN6, PL.UPRMAV, HIS.DOCANT, HIS.VALANT,HIS2.DOCVAL,(PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR+PL.INVMTP) WUNIINV, (PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR) WUNIINV2 FROM LBPRDDAT/LO0164 AS PL LEFT JOIN (SELECT HISA50, HISM10, HIS034, HIS036, HISTA4, SUM(HISCA6) DOCANT, SUM(HISV16) VALANT FROM LBPRDDAT/hisa32 WHERE HIS037 = 1 AND HISA50 = $lastyear $nunmar GROUP BY HISA50, HISM10, HIS034, HIS036, HISTA4) AS HIS ON HIS.HISM10 = PL.MARCA AND HIS.HIS034 = PL.ESTILO AND HIS.HIS036 = PL.COLOR AND HIS.HISTA4 = PL.TALLA $adicion LEFT JOIN (SELECT HISA50,HISM10,HIS034,HIS036,HISTA4,SUM(HISCA6) AS DOCVAL FROM lbprddat/hisa32 WHERE HIS037=1 and HISA50= $lastyearofmonth $nunmar and hisme9=$lastmonth GROUP BY HISA50,HISM10,HIS034,HIS036,HISTA4) AS HIS2 ON HIS2.HISM10 = PL.MARCA AND HIS2.HIS034 = PL.ESTILO AND HIS2.HIS036 = PL.COLOR AND HIS2.HISTA4 = PL.TALLA $nrsql JOIN LBPRDDAT/LO1046 AS PR ON PR.CODCIA = PL.CODCIA AND PR.ESTILO = PL.ESTILO AND PR.COLOR = PL.COLOR AND PR.TALLA = PL.TALLA LEFT JOIN LBPRDDAT/LO2413 AS CAT ON CAT.CODCIA = PL.CODCIA AND CAT.ESTILO = PL.ESTILO WHERE $marca $inventarios $clasificacion $filtrado $sqlr2 $marca2 AND PR.ESTILO IS NULL GROUP BY PL.CODCIA, PL.MARCA, PL.ESTILO, PR.ESTILO, PL.COLOR, PL.TALLA, PL.TIPINV,CAT.CODCAT, UNIVAA, VALVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, APAVXC, VALVAA, UPRMAC, NUMMES, INVAPA, APAVXC, INVPTE, INVPRO, INVPR1, INVCOR, INVMTP, INVPGR,INVPG1,INVPG2, MESINV, UPRM1A, NUMME1, LEATIE, PL.NECPRO, UPRM6A, NUMME6, NUMMEV, MESIN6, UPRMAV, DOCANT, VALANT,DOCVAL $orderByClause) AS T) AS T2  $orderByClause";
            }
        } else {
            $sql = "SELECT * FROM (SELECT ROW_NUMBER() OVER ($orderByClause) AS RowNum, CODCIA, MARCA, ESTILO, COLOR, TALLA, TIPINV,CODCAT, UNIVAA, VALVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, APAVXC, INVPTE, INVPRO, INVPR1, INVCOR, INVMTP, INVPGR, INVPG1, INVPG2, MESINV, UPRM1A, NUMME1, LEATIE, NECPRO, UPRM6A, NUMME6, NUMMEV, MESIN6, UPRMAV, COALESCE(DOCANT,0) DOCANT, COALESCE(VALANT,0) VALANT, DOCVAL, WUNIINV, WUNIINV2, 0 AS IMPORT, 0 AS DOZTOT, 0 AS NUEINV, 0 AS BALANCE, 0 AS MATPRIMA, COUNT(*) OVER() AS TOTALROWS FROM (SELECT PL.CODCIA, PL.MARCA, PL.ESTILO, PL.COLOR, PL.TALLA,COALESCE(CAT.CODCAT,' ') AS CODCAT, COALESCE(CASE WHEN PR.ESTILO IS NOT NULL THEN 'NR' END, CASE PL.TIPINV WHEN 1 THEN 'L' WHEN 2 THEN 'D' ELSE 'O' END) AS TIPINV, PL.UNIVAA, PL.VALVAA, PL.UPRMAC, PL.NUMMES, PL.UVENRE, PL.UVNRPR, PL.INVAPA, PL.APAVXC, PL.INVPTE, PL.INVPRO, PL.INVPR1, PL.INVCOR, PL.INVMTP, PL.INVPGR, PL.INVPG1, PL.INVPG2, PL.MESINV, PL.UPRM1A, PL.NUMME1, PL.LEATIE, PL.NECPRO, PL.UPRM6A, PL.NUMME6, PL.NUMMEV, PL.MESIN6, PL.UPRMAV, HIS.DOCANT, HIS.VALANT, HIS2.DOCVAL, (PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR+PL.INVMTP) WUNIINV, (PL.APAVXC+PL.INVPTE+PL.INVPRO+PL.INVPR1+PL.INVCOR) WUNIINV2 FROM LBPRDDAT/LO0164 AS PL LEFT JOIN (SELECT HISA50, HISM10, HIS034, HIS036, HISTA4, SUM(HISCA6) DOCANT, SUM(HISV16) VALANT FROM LBPRDDAT/hisa32 WHERE HIS037 = 1 AND HISA50 = $lastyear AND HIS034='" . str_pad($searchVal, 6, " ", STR_PAD_LEFT) . "' GROUP BY HISA50, HISM10, HIS034, HIS036, HISTA4) AS HIS ON HIS.HISM10 = PL.MARCA AND HIS.HIS034 = PL.ESTILO AND HIS.HIS036 = PL.COLOR AND HIS.HISTA4 = PL.TALLA $adicion LEFT JOIN (SELECT HISA50,HISM10,HIS034,HIS036,HISTA4,SUM(HISCA6) AS DOCVAL FROM lbprddat/hisa32 WHERE HIS037=1 and HISA50= $lastyearofmonth and hisme9=$lastmonth GROUP BY HISA50,HISM10,HIS034,HIS036,HISTA4) AS HIS2 ON HIS2.HISM10 = PL.MARCA AND HIS2.HIS034 = PL.ESTILO AND HIS2.HIS036 = PL.COLOR AND HIS2.HISTA4 = PL.TALLA $nrsql JOIN LBPRDDAT/LO1046 AS PR ON PR.CODCIA = PL.CODCIA AND PR.ESTILO = PL.ESTILO AND PR.COLOR = PL.COLOR AND PR.TALLA = PL.TALLA LEFT JOIN LBPRDDAT/LO2413 AS CAT ON CAT.CODCIA = PL.CODCIA AND CAT.ESTILO = PL.ESTILO WHERE PL.ESTILO='" . str_pad($searchVal, 6, " ", STR_PAD_LEFT) . "'  $clasificacion $filtrado $sqlr2 $marca2 GROUP BY PL.CODCIA, PL.MARCA, PL.ESTILO, PR.ESTILO, PL.COLOR, PL.TALLA, PL.TIPINV,CAT.CODCAT, UNIVAA, VALVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, APAVXC, VALVAA, UPRMAC, NUMMES, INVAPA, APAVXC, INVPTE, INVPRO, INVPR1, INVCOR, INVMTP, INVPGR, INVPG1, INVPG2, MESINV, UPRM1A, NUMME1, LEATIE, PL.NECPRO, UPRM6A, NUMME6, NUMMEV, MESIN6, UPRMAV, DOCANT, VALANT, DOCVAL $orderByClause) AS T) AS T2 $orderByClause";
        }

        $result = odbc_exec($this->db->getConnection(), $sql);
        $i = 0;
        $data = array();
        while ($row = odbc_fetch_array($result)) {

            $row['ROWNUM'] = (int) trim(utf8_encode($row['ROWNUM']));
            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['MARCA'] = trim(utf8_encode($row['MARCA']));
            $row['ESTILO'] = trim(utf8_encode($row['ESTILO']));
            $row['COLOR'] = trim(utf8_encode($row['COLOR']));
            $row['TALLA'] = trim(utf8_encode($row['TALLA']));
            $row['CODCAT'] = trim(utf8_encode($row['CODCAT']));
            $row['TIPINV'] = trim(utf8_encode($row['TIPINV']));
            $row['IMPORT'] = trim(utf8_encode($row['IMPORT']));
            $row['TOTALROWS'] = trim(utf8_encode($row['TOTALROWS']));

            $row['VALVAA'] = (trim(utf8_encode($row['VALVAA'])) == 0) ? 0 : trim(utf8_encode($row['VALVAA']));
            $row['NUMMES'] = (trim(utf8_encode($row['NUMMES'])) == 0) ? 0 : trim(utf8_encode($row['NUMMES']));
            $row['INVCOR'] = (trim(utf8_encode($row['INVCOR'])) == 0) ? 0 : $this->subcon2(trim(utf8_encode($row['INVCOR'])));
            $row['MESINV'] = (trim(utf8_encode($row['MESINV'])) == 0) ? 0 : trim(utf8_encode($row['MESINV']));
            $row['NUMME1'] = (trim(utf8_encode($row['NUMME1'])) == 0) ? 0 : trim(utf8_encode($row['NUMME1']));
            $row['LEATIE'] = (trim(utf8_encode($row['LEATIE'])) == 0) ? 0 : trim(utf8_encode($row['LEATIE']));
            $row['NUMME6'] = (trim(utf8_encode($row['NUMME6'])) == 0) ? 0 : trim(utf8_encode($row['NUMME6']));
            $row['NUMMEV'] = (trim(utf8_encode($row['NUMMEV'])) == 0) ? 0 : trim(utf8_encode($row['NUMMEV']));
            $row['MESIN6'] = (trim(utf8_encode($row['MESIN6'])) == 0) ? 0 : trim(utf8_encode($row['MESIN6']));
            $row['VALANT'] = (trim(utf8_encode($row['VALANT'])) == 0) ? 0 : trim(utf8_encode($row['VALANT']));
            $row['DOCVAL'] = (trim(utf8_encode($row['DOCVAL'])) == 0) ? 0 : trim(utf8_encode($row['DOCVAL']));

            $row['UNIVAA'] = $this->subcon2(floatval($row['UNIVAA']));
            $row['UPRMAC'] = $this->subcon2(floatval($row['UPRMAC']));
            $row['UVENRE'] = $this->subcon2(floatval($row['UVENRE']));
            $row['UVNRPR'] = $this->subcon2(floatval($row['UVNRPR']));
            $row['INVAPA'] = $this->subcon2(floatval($row['INVAPA']));
            $row['APAVXC'] = $this->subcon2(floatval($row['APAVXC']));
            $row['INVPTE'] = $this->subcon2(floatval($row['INVPTE']));
            $row['INVPRO'] = $this->subcon2(floatval($row['INVPRO']));
            $row['INVPR1'] = $this->subcon2(floatval($row['INVPR1']));
            $row['INVMTP'] = $this->subcon2(floatval($row['INVMTP']));
            $row['INVPGR'] = $this->subcon2(floatval($row['INVPGR']));
            $row['INVPG1'] = $this->subcon2(floatval($row['INVPG1']));
            $row['INVPG2'] = $this->subcon2(floatval($row['INVPG2']));
            $row['UPRM1A'] = $this->subcon2(floatval($row['UPRM1A']));
            $row['UPRM6A'] = $this->subcon2(floatval($row['UPRM6A']));
            $row['UPRMAV'] = $this->subcon2(floatval($row['UPRMAV']));


            $row['DOCANT'] = $this->subcon(floatval($row['DOCANT']));
            $row['DOZTOT'] = $this->subcon(floatval($row['DOZTOT']));
            $row['NUEINV'] = $this->subcon(floatval($row['NUEINV']));
            $row['BALANCE'] = $this->subcon(floatval($row['BALANCE']));
            $row['MATPRIMA'] = $this->subcon(floatval($row['MATPRIMA']));

            $valor1 = floor(trim(utf8_encode($row['UPRM1A'])));
            if ($row['UPRM1A'] != 0) {
                $valor2 = (trim(utf8_encode($row['UPRM1A'])) - $valor1) * 100;
            } else {
                $valor2 = 0;
            }
            $unidades = ($valor1 * 12) + $valor2;
            if ($unidades != 0) {
                $unidadesMeses = (intval($row['WUNIINV']));
                $total = $unidadesMeses / $unidades;
                $row['WUNIINV'] = (trim(utf8_encode($total)) == 0) ? 0 : trim(utf8_encode(round($total, 2)));
                $unidadesMeses = (intval($row['WUNIINV2']));
                $total = $unidadesMeses / $unidades;
                $row['WUNIINV2'] = (trim(utf8_encode($total)) == 0) ? 0 : trim(utf8_encode(round($total, 2)));
            } else {
                $row['WUNIINV'] = 0;
                $row['WUNIINV2'] = 0;
            }

            $data[] = $row;
        }
        if (count($data) != 0) {
            if ($formato == 0) {
                if ($estado != 0 && $btnor != 0) {
                    $totalesColor = $this->getTotalColor($data);
                    foreach ($totalesColor as $estilo => $colores) {
                        foreach ($colores as $key => $value) {
                            $data[] = $value;
                        }
                    }
                } else {
                    if ($searchVal != '0') {
                        $totalesColor = $this->getTotalColor($data);
                        foreach ($totalesColor as $estilo => $colores) {
                            foreach ($colores as $key => $value) {
                                $data[] = $value;
                            }
                        }
                    }
                    $totalesEstilos = $this->getTotalEstilo($data);
                    foreach ($totalesEstilos as $key => $value) {
                        $data[] = $value;
                    }
                    $totalesMarca = $this->getTotalMarca($data);
                    foreach ($totalesMarca as $key => $value) {
                        $data[] = $value;
                    }
                }
            }
            $data[] = $this->getTotal($data);
            $key = "";
            $compare = function ($a, $b) {
                $numA = floatval($a['ROWNUM']);
                $numB = floatval($b['ROWNUM']);

                if ($numA < $numB) {
                    return -1;
                } elseif ($numA > $numB) {
                    return 1;
                } else {
                    return 0;
                }
            };
            usort($data, $compare);

            if ($estado != 0 && $btnor != 0) {
                $colums = ['N/D', 'UNIVAA', 'VALVAA', 'UPRMAC', 'UVENRE', 'UVNRPR', 'INVPTE', 'INVPRO', 'INVPR1', 'INVCOR', 'INVPGR', 'INVPG1', 'INVPG2', 'MESINV', 'WUNIINV2', 'DOCANT', 'VALANT', 'UPRMAV'];
                $keyColumn = $colums[$estado];
                $total = [];
                $totalC = [];
                $groups = [];
                $vueltas = 0;
                $sortedData = [];
                $newSortedData = [];
                foreach ($data as $item) {
                    if ($item['TIPINV'] === 'TOTAL') {
                        $total[] = $item;
                    } elseif ($item['TIPINV'] === 'TOTALC') {
                        $totalC[] = $item;
                    } else {
                        $key = $item['ESTILO'] . '|' . $item['COLOR'];
                        $groups[$key][] = $item;
                        $vueltas++;
                    }
                }
                if ($btnor == 1) {
                    usort($totalC, function ($a, $b) use ($keyColumn) {
                        return $a[$keyColumn] <=> $b[$keyColumn];
                    });
                    foreach ($groups as &$group) {
                        usort($group, function ($a, $b) use ($keyColumn) {
                            return $a[$keyColumn] <=> $b[$keyColumn];
                        });
                    }
                } else {
                    usort($totalC, function ($a, $b) use ($keyColumn) {
                        return $b[$keyColumn] <=> $a[$keyColumn];
                    });
                    foreach ($groups as &$group) {
                        usort($group, function ($a, $b) use ($keyColumn) {
                            return $b[$keyColumn] <=> $a[$keyColumn];
                        });
                    }
                }
                foreach ($totalC as $item) {
                    $sortedData[] = $item;
                }
                foreach ($total as $item) {
                    $sortedData[] = $item;
                }

                foreach ($sortedData as $dataItem) {
                    if ($dataItem['TIPINV'] === 'TOTALC') {
                        $key = $dataItem['ESTILO'] . '|' . $dataItem['COLOR'];
                        if (isset($groups[$key])) {
                            foreach ($groups[$key] as $groupItem) {
                                $newSortedData[] = $groupItem;
                            }
                        }
                    }
                    $newSortedData[] = $dataItem;
                }
                $data = $newSortedData;
            }
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $data, "sql" => $sql];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "data" => []];
        }
    }
    public function getTotalColor(array $data): array
    {
        $totalPorColor = [];
        foreach ($data as $row) {
            $estilo = $row['ESTILO'];
            $color = $row['COLOR'];
            if (!isset($totalPorColor[$estilo][$color])) {
                $totalPorColor[$estilo][$color] = [
                    'ROWNUM' => $row['ROWNUM'],
                    'MARCA' => '',
                    'ESTILO' => $estilo,
                    'COLOR' => $color,
                    'TALLA' => '&#160;',
                    'TIPINV' => 'TOTALC',
                    'CODCAT' => '&#160;',
                ];
            }

            foreach ($row as $key => $value) {
                if ($key != 'MARCA' && $key != 'ESTILO' && $key != 'COLOR' && $key != 'TIPINV' && $key != 'TALLA' && $key != 'CODCAT') {
                    if (!isset($totalPorColor[$estilo][$color][$key])) {
                        $totalPorColor[$estilo][$color][$key] = 0;
                    }
                    if ($key == 'ROWNUM') {
                        $totalPorColor[$estilo][$color][$key] = ((float) $value) + 0.1;
                    } else if ($key == 'LEATIE') {
                        $totalPorColor[$estilo][$color][$key] = (float) $value;
                    } else {
                        if ($key == 'VALVAA' || $key == 'VALANT') {
                            $totalPorColor[$estilo][$color][$key] += (float) $value;
                        } else {
                            $totalPorColor[$estilo][$color][$key] += (float) $this->subcon3($value);
                        }

                    }

                }
            }
        }
        $ultimoEstiloSumado = end($totalPorColor);
        $modificaciones = [];
        foreach ($totalPorColor as $estilo => $colores) {
            foreach ($colores as $color => $row) {
                foreach ($row as $key => $value) {
                    if (!in_array($key, ['VALVAA', 'VALANT', 'IMPORT', 'WUNIINV', 'WUNIINV2', 'NUMME6', 'NUMME1', 'NUMMEV', 'MESIN6', 'MESINV', 'TIPINV', 'MARCA', 'ESTILO', 'COLOR', 'TALLA', 'CODCAT', 'NUMMES', 'LEATIE', 'TOTALROWS', 'ROWNUM', 'CODCIA'])) {
                        $modificaciones[$estilo][$color][$key] = $this->subcon2($value);
                    } else {
                        if ($key == 'WUNIINV') {
                            $acumuniv = $totalPorColor[$estilo][$color]['APAVXC'] + $totalPorColor[$estilo][$color]['INVPTE'] + $totalPorColor[$estilo][$color]['INVPRO'] + $totalPorColor[$estilo][$color]['INVPR1'] + $totalPorColor[$estilo][$color]['INVCOR'] + $totalPorColor[$estilo][$color]['INVMTP'];
                            $modificaciones[$estilo][$color][$key] = $this->calculartotuninv($acumuniv, $totalPorColor[$estilo][$color]['UPRM1A']);
                        } elseif ($key == 'WUNIINV2') {
                            $acumuniv = $totalPorColor[$estilo][$color]['APAVXC'] + $totalPorColor[$estilo][$color]['INVPTE'] + $totalPorColor[$estilo][$color]['INVPRO'] + $totalPorColor[$estilo][$color]['INVPR1'] + $totalPorColor[$estilo][$color]['INVCOR'];
                            $modificaciones[$estilo][$color][$key] = $this->calculartotuninv($acumuniv, $totalPorColor[$estilo][$color]['UPRM1A']);
                        } elseif ($key == 'MESINV') {
                            $acumuniv = $totalPorColor[$estilo][$color]['APAVXC'] + $totalPorColor[$estilo][$color]['INVPTE'] + $totalPorColor[$estilo][$color]['INVPRO'] + $totalPorColor[$estilo][$color]['INVPR1'] + $totalPorColor[$estilo][$color]['INVCOR'] + $totalPorColor[$estilo][$color]['INVMTP'];
                            $modificaciones[$estilo][$color][$key] = $this->calculartotuninv($this->subcon2($acumuniv), $this->subcon2($totalPorColor[$estilo][$color]['UPRM1A']));
                        } elseif ($key == 'MESIN6') {
                            $acumuniv = $totalPorColor[$estilo][$color]['APAVXC'] + $totalPorColor[$estilo][$color]['INVPTE'] + $totalPorColor[$estilo][$color]['INVPRO'] + $totalPorColor[$estilo][$color]['INVPR1'] + $totalPorColor[$estilo][$color]['INVCOR'] + $totalPorColor[$estilo][$color]['INVMTP'];
                            $modificaciones[$estilo][$color][$key] = $this->calculartotuninv($acumuniv, $totalPorColor[$estilo][$color]['UPRM6A']);
                        } else if ($key == "LEATIE") {
                            $modificaciones[$estilo][$color][$key] = $totalPorColor[$estilo][$color]['LEATIE'];
                        } else {
                            if ($key == "NUMMES" || $key == "NUMMEV" || $key == "NUMME6" || $key == "NUMME1") {
                                $modificaciones[$estilo][$color][$key] = "&#160;";
                            }
                        }
                    }
                }
            }
        }
        foreach ($modificaciones as $estilo => $colores) {
            foreach ($colores as $color => $modificacion) {
                $totalPorColor[$estilo][$color] = array_merge($totalPorColor[$estilo][$color], $modificacion);
            }
        }
        return $totalPorColor;
    }
    public function getTotalEstilo(array $data): array
    {
        $totalPorEstilo = [];
        foreach ($data as $row) {
            if ($row['TIPINV'] !== 'TOTALC') {
                $estilo = $row['ESTILO'];
                if (!isset($totalPorEstilo[$estilo])) {
                    $totalPorEstilo[$estilo] = [
                        'ROWNUM' => $row['ROWNUM'],
                        'MARCA' => '',
                        'ESTILO' => $estilo,
                        'COLOR' => '&#160;',
                        'TALLA' => '&#160;',
                        'TIPINV' => 'TOTALE',
                        'CODCAT' => '&#160;',
                    ];
                }

                foreach ($row as $key => $value) {
                    if ($key != 'MARCA' && $key != 'ESTILO' && $key != 'COLOR' && $key != 'TIPINV' && $key != 'TALLA' && $key != 'CODCAT') {
                        if (!isset($totalPorEstilo[$estilo][$key])) {
                            $totalPorEstilo[$estilo][$key] = 0;
                        }
                        if ($key == 'ROWNUM') {
                            $totalPorEstilo[$estilo][$key] = ((float) $value) + 0.3;
                        } else if ($key == 'LEATIE') {
                            $totalPorEstilo[$estilo][$key] = (float) $value;
                        } else {
                            if ($key == 'VALVAA' || $key == 'VALANT') {
                                $totalPorEstilo[$estilo][$key] += (float) $value;
                            } else {
                                $totalPorEstilo[$estilo][$key] += (float) $this->subcon3($value);
                            }

                        }

                    }
                }
            }
        }
        $ultimoEstiloSumado = end($totalPorEstilo);
        $modificaciones = [];
        foreach ($totalPorEstilo as $estilo => $row) {
            foreach ($row as $key => $value) {
                if (!in_array($key, ['VALVAA', 'VALANT', 'IMPORT', 'WUNIINV', 'WUNIINV2', 'NUMME6', 'NUMME1', 'NUMMEV', 'MESIN6', 'MESINV', 'TIPINV', 'MARCA', 'ESTILO', 'COLOR', 'TALLA', 'CODCAT', 'NUMMES', 'LEATIE', 'TOTALROWS', 'ROWNUM', 'CODCIA'])) {
                    $modificaciones[$estilo][$key] = $this->subcon2($value);
                } else {
                    if ($key == 'WUNIINV') {
                        $acumuniv = $totalPorEstilo[$estilo]['APAVXC'] + $totalPorEstilo[$estilo]['INVPTE'] + $totalPorEstilo[$estilo]['INVPRO'] + $totalPorEstilo[$estilo]['INVPR1'] + $totalPorEstilo[$estilo]['INVCOR'] + $totalPorEstilo[$estilo]['INVMTP'];
                        $modificaciones[$estilo][$key] = $this->calculartotuninv($acumuniv, $totalPorEstilo[$estilo]['UPRM1A']);
                    } elseif ($key == 'WUNIINV2') {
                        $acumuniv = $totalPorEstilo[$estilo]['APAVXC'] + $totalPorEstilo[$estilo]['INVPTE'] + $totalPorEstilo[$estilo]['INVPRO'] + $totalPorEstilo[$estilo]['INVPR1'] + $totalPorEstilo[$estilo]['INVCOR'];
                        $modificaciones[$estilo][$key] = $this->calculartotuninv($acumuniv, $totalPorEstilo[$estilo]['UPRM1A']);
                    } elseif ($key == 'MESINV') {
                        $acumuniv = $totalPorEstilo[$estilo]['APAVXC'] + $totalPorEstilo[$estilo]['INVPTE'] + $totalPorEstilo[$estilo]['INVPRO'] + $totalPorEstilo[$estilo]['INVPR1'] + $totalPorEstilo[$estilo]['INVCOR'] + $totalPorEstilo[$estilo]['INVMTP'];
                        $modificaciones[$estilo][$key] = $this->calculartotuninv($this->subcon2($acumuniv), $this->subcon2($totalPorEstilo[$estilo]['UPRM1A']));
                    } elseif ($key == 'MESIN6') {
                        $acumuniv = $totalPorEstilo[$estilo]['APAVXC'] + $totalPorEstilo[$estilo]['INVPTE'] + $totalPorEstilo[$estilo]['INVPRO'] + $totalPorEstilo[$estilo]['INVPR1'] + $totalPorEstilo[$estilo]['INVCOR'] + $totalPorEstilo[$estilo]['INVMTP'];
                        $modificaciones[$estilo][$key] = $this->calculartotuninv($acumuniv, $totalPorEstilo[$estilo]['UPRM6A']);
                    } else if ($key == "LEATIE") {
                        $modificaciones[$estilo][$key] = $totalPorEstilo[$estilo]['LEATIE'];
                    } else {
                        if ($key == "LEATIE" || $key == "NUMMES" || $key == "NUMMEV" || $key == "NUMME6" || $key == "NUMME1") {
                            $modificaciones[$estilo][$key] = "&#160;";
                        }
                    }
                }
            }
        }
        foreach ($modificaciones as $estilo => $modificacion) {
            $totalPorEstilo[$estilo] = array_merge($totalPorEstilo[$estilo], $modificacion);
        }
        return $totalPorEstilo;
    }
    public function getTotalMarca(array $data): array
    {
        $totalPorMarca = [];
        foreach ($data as $row) {
            if ($row['TIPINV'] !== 'TOTALE' && $row['TIPINV'] !== 'TOTALC') {
                $marca = $row['MARCA'];
                if (!isset($totalPorMarca[$marca])) {
                    $totalPorMarca[$marca] = [
                        'ROWNUM' => $row['ROWNUM'],
                        'MARCA' => '',
                        'ESTILO' => '&#160;',
                        'COLOR' => '&#160;',
                        'TALLA' => '&#160;',
                        'TIPINV' => 'TOTALM',
                        'CODCAT' => '&#160;',
                    ];
                }

                foreach ($row as $key => $value) {
                    if ($key != 'MARCA' && $key != 'ESTILO' && $key != 'COLOR' && $key != 'TIPINV' && $key != 'TALLA' && $key != 'CODCAT') {
                        if (!isset($totalPorMarca[$marca][$key])) {
                            $totalPorMarca[$marca][$key] = 0;
                        }
                        if ($key == 'ROWNUM') {
                            $totalPorMarca[$marca][$key] = ((float) $value) + 0.5;
                        } else {
                            if ($key == 'VALVAA' || $key == 'VALANT') {
                                $totalPorMarca[$marca][$key] += (float) $value;
                            } else {
                                $totalPorMarca[$marca][$key] += (float) $this->subcon3($value);
                            }

                        }
                    }
                }
            }
        }
        $ultimoMarcaSumado = end($totalPorMarca);
        $modificaciones = [];
        foreach ($totalPorMarca as $marca => $row) {
            foreach ($row as $key => $value) {
                if (!in_array($key, ['VALVAA', 'VALANT', 'IMPORT', 'WUNIINV', 'WUNIINV2', 'NUMME6', 'NUMME1', 'NUMMEV', 'MESIN6', 'MESINV', 'TIPINV', 'MARCA', 'ESTILO', 'COLOR', 'TALLA', 'CODCAT', 'NUMMES', 'LEATIE', 'TOTALROWS', 'ROWNUM', 'CODCIA'])) {
                    $modificaciones[$marca][$key] = $this->subcon2($value);
                } else {
                    if ($key == 'WUNIINV') {
                        $acumuniv = $totalPorMarca[$marca]['APAVXC'] + $totalPorMarca[$marca]['INVPTE'] + $totalPorMarca[$marca]['INVPRO'] + $totalPorMarca[$marca]['INVPR1'] + $totalPorMarca[$marca]['INVCOR'] + $totalPorMarca[$marca]['INVMTP'];
                        $modificaciones[$marca][$key] = $this->calculartotuninv($acumuniv, $totalPorMarca[$marca]['UPRM1A']);
                    } elseif ($key == 'WUNIINV2') {
                        $acumuniv = $totalPorMarca[$marca]['APAVXC'] + $totalPorMarca[$marca]['INVPTE'] + $totalPorMarca[$marca]['INVPRO'] + $totalPorMarca[$marca]['INVPR1'] + $totalPorMarca[$marca]['INVCOR'];
                        $modificaciones[$marca][$key] = $this->calculartotuninv($acumuniv, $totalPorMarca[$marca]['UPRM1A']);
                    } elseif ($key == 'MESINV') {
                        $acumuniv = $totalPorMarca[$marca]['APAVXC'] + $totalPorMarca[$marca]['INVPTE'] + $totalPorMarca[$marca]['INVPRO'] + $totalPorMarca[$marca]['INVPR1'] + $totalPorMarca[$marca]['INVCOR'] + $totalPorMarca[$marca]['INVMTP'];
                        $modificaciones[$marca][$key] = $this->calculartotuninv($acumuniv, $totalPorMarca[$marca]['UPRM1A']);
                    } elseif ($key == 'MESIN6') {
                        $acumuniv = $totalPorMarca[$marca]['APAVXC'] + $totalPorMarca[$marca]['INVPTE'] + $totalPorMarca[$marca]['INVPRO'] + $totalPorMarca[$marca]['INVPR1'] + $totalPorMarca[$marca]['INVCOR'] + $totalPorMarca[$marca]['INVMTP'];
                        $modificaciones[$marca][$key] = $this->calculartotuninv($acumuniv, $totalPorMarca[$marca]['UPRM6A']);
                    } else {
                        if ($key == "LEATIE" || $key == "NUMMES" || $key == "NUMMEV" || $key == "NUMME6" || $key == "NUMME1") {
                            $modificaciones[$marca][$key] = "&#160;";
                        }
                    }
                }
            }
        }
        foreach ($modificaciones as $marca => $modificacion) {
            $totalPorMarca[$marca] = array_merge($totalPorMarca[$marca], $modificacion);
        }
        return $totalPorMarca;
    }
    public function getTotal(array $data): array
    {
        $totalRows = [];
        foreach ($data[0] as $key => $value) {
            if (is_numeric($value) && !in_array($key, ['ROWNUM', 'CODCIA', 'MARCA', 'ESTILO', 'COLOR', 'TALLA', 'TIPINV', 'NUMMES', 'TOTALROWS'])) {
                $totalRows[$key] = 0;
            } else {
                $totalRows[$key] = "&#160;";
            }
        }
        foreach ($data as $row) {
            if ($row['TIPINV'] !== 'TOTALE' && $row['TIPINV'] !== 'TOTALM' && $row['TIPINV'] !== 'TOTALC') {
                foreach ($row as $key => $value) {
                    if (!in_array($key, ['ROWNUM', 'CODCIA', 'MARCA', 'ESTILO', 'COLOR', 'TALLA', 'TIPINV', 'CODCAT', 'NUMMES', 'TOTALROWS', 'IMPORT'])) {
                        if ($key == 'VALVAA' || $key == 'VALANT') {
                            $totalRows[$key] += (float) $value;
                        } else {
                            $totalRows[$key] += (float) $this->subcon3($value);
                        }
                    }
                }
            }
        }
        foreach ($totalRows as $key => $value) {
            if (!in_array($key, ['VALVAA', 'VALANT', 'IMPORT', 'WUNIINV', 'WUNIINV2', 'NUMMEV', 'MESIN6', 'MESINV', 'TIPINV', 'MARCA', 'ESTILO', 'COLOR', 'TALLA', 'CODCAT', 'NUMMES', 'TOTALROWS', 'ROWNUM', 'CODCIA'])) {
                $totalRows[$key] = $this->subcon2($value);
            } else {
                if ($key == 'WUNIINV') {
                    $acumuniv = $totalRows['APAVXC'] + $totalRows['INVPTE'] + $totalRows['INVPRO'] + $totalRows['INVPR1'] + $totalRows['INVCOR'] + $totalRows['INVMTP'];
                    $totalRows[$key] = $this->calculartotuninv($acumuniv, $totalRows['UPRM1A']);
                } elseif ($key == 'WUNIINV2') {
                    $acumuniv = $totalRows['APAVXC'] + $totalRows['INVPTE'] + $totalRows['INVPRO'] + $totalRows['INVPR1'] + $totalRows['INVCOR'];
                    $totalRows[$key] = $this->calculartotuninv($acumuniv, $totalRows['UPRM1A']);
                } elseif ($key == 'MESINV') {
                    $acumuniv = $totalRows['APAVXC'] + $totalRows['INVPTE'] + $totalRows['INVPRO'] + $totalRows['INVPR1'] + $totalRows['INVCOR'] + $totalRows['INVMTP'];
                    $totalRows[$key] = $this->calculartotuninv($acumuniv, $this->subcon2($totalRows['UPRM1A']));
                } elseif ($key == 'MESIN6') {
                    $acumuniv = $totalRows['APAVXC'] + $totalRows['INVPTE'] + $totalRows['INVPRO'] + $totalRows['INVPR1'] + $totalRows['INVCOR'] + $totalRows['INVMTP'];
                    $totalRows[$key] = $this->calculartotuninv($acumuniv, $totalRows['UPRM6A']);
                }
            }
        }
        $defaultValues = [
            'ROWNUM' => 9999999999,
            'TIPINV' => "TOTAL",
            'MARCA' => "",
            'ESTILO' => "&#160;",
            'COLOR' => "&#160;",
            'TALLA' => "&#160;",
            'NUMMES' => "&#160;",
            'LEATIE' => "&#160;",
            'NUMME1' => "&#160;",
            'NUMME6' => "&#160;",
            'NUMMEV' => "&#160;",
            'TOTALROWS' => "&#160;",
            'CODCIA' => "&#160;"
        ];

        $totalRows = array_merge($totalRows, $defaultValues);

        return $totalRows;
    }
    public function subcon(float $campo): string
    {
        $valor1 = floor(trim(utf8_encode($campo)));
        if ($campo != 0) {
            $valor2 = (trim(utf8_encode($campo)) - $valor1) * 100;
            $unidades = ($valor1 * 12) + $valor2;
            $docenas = floor($unidades / 12);
            $diferencia = ($docenas * 12 - $unidades) * -1 / 100;
            $total1 = $docenas + $diferencia;
            return ($total1 == 0) ? 0 : $total1;
        } else {
            return 0;
        }
    }
    public function subcon2(float $campo): string
    {
        $unidades = trim(utf8_encode($campo));
        $docenas = floor($unidades / 12);
        $diferencia = ($docenas * 12 - $unidades) * -1 / 100;
        $total = $docenas + $diferencia;
        return ($total == 0) ? 0 : $total;
    }
    public function subcon3(float $campo): string
    {
        $valor1 = floor(trim(utf8_encode($campo)));
        if ($campo != 0) {
            $valor2 = (trim(utf8_encode($campo)) - $valor1) * 100;
            $unidades = ($valor1 * 12) + $valor2;
            return ($unidades == 0) ? 0 : $unidades;
        } else {
            return 0;
        }
    }
    public function calculartotuninv($acumuniv, $uprm)
    {
        $totaluninv = 0;
        $valor1 = floor(trim(utf8_encode($uprm)));
        $promDiv = 0;
        if ($uprm != 0) {
            $valor2 = (trim(utf8_encode($uprm)) - $valor1) * 100;
            $promDiv = ($valor1 * 12) + $valor2;
        }
        $valor1 = floor(trim(utf8_encode($acumuniv)));
        if ($promDiv != 0) {
            $valor2 = (trim(utf8_encode($acumuniv)) - $valor1) * 100;
            $totaluninv = (($valor1 * 12) + $valor2) / $promDiv;
        }
        return $totaluninv;
    }
    //Resumen
    private function listResumen(string $anoactual, string $estilo): array
    {
        $año1 = $anoactual;
        $año2 = $anoactual - 1;
        $año3 = $anoactual - 2;
        $año4 = $anoactual - 3;
        $sql = "SELECT TIN.ESTILO ESTILO,TPER.ANOPRO ANO, TIN.TINGRE INGRE,TVEN.TVENDI VENDI,TPER.TPERDI PERDI
            FROM
                (SELECT ANOPRO, DE0C50,SUM(SUMA) TPERDI FROM (
                SELECT SUBSTRING(DE0FE8, 1, 4) ANOPRO, DE0C50, (FLOOR(DE0CA7)*12)+((DE0CA7-FLOOR(DE0CA7))*100) AS SUMA
                FROM lbprddat/de006895 WHERE DE0C49=1 AND DE0C50 ='" . str_pad($estilo, 6, " ", STR_PAD_LEFT) . "') AS T
                GROUP BY ANOPRO, DE0C50) AS TPER
            LEFT JOIN
                (SELECT HISA50, HIS034,SUM(SUMA) TVENDI FROM (
                SELECT HISA50, HIS034, (FLOOR(HISCA6)*12)+((HISCA6-FLOOR(HISCA6))*100) AS SUMA
                FROM LBPRDDAT/hisa32 WHERE HIS037=1 AND HIS034 ='" . str_pad($estilo, 6, " ", STR_PAD_LEFT) . "') AS T
                GROUP BY HISA50, HIS034)AS TVEN
            ON TPER.DE0C50=TVEN.HIS034 AND TPER.ANOPRO=TVEN.HISA50
            LEFT JOIN
                (SELECT ESTILO,ANOPRO,SUM(SUMA) TINGRE FROM (
                    SELECT HIS118 ANOPRO, HISE96 ESTILO,(FLOOR(HISC53)*12)+((HISC53-FLOOR(HISC53))*100) AS SUMA
                    FROM LBPRDDAT/his11786 WHERE HISC46=1 AND HISE96='" . str_pad($estilo, 6, " ", STR_PAD_LEFT) . "') AS T
                    GROUP BY ESTILO,ANOPRO)AS TIN
            ON TIN.ESTILO=TPER.DE0C50 AND TIN.ANOPRO = TPER.ANOPRO
            ORDER BY TPER.ANOPRO";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['ESTILO'] = trim(utf8_encode($row['ESTILO']));
            $row['ANO'] = trim(utf8_encode($row['ANO']));

            $valor1 = floor(trim(utf8_encode($row['INGRE'])));
            $row['INGRE'] = $this->subcon2(floatval($valor1));

            $valor1 = floor(trim(utf8_encode($row['VENDI'])));
            $row['VENDI'] = $this->subcon2(floatval($valor1));


            $valor1 = floor(trim(utf8_encode($row['PERDI'])));
            $row['PERDI'] = $this->subcon2(floatval($valor1));

            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "sql" => $sql, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => $sql];
        }
    }
    private function listDetalles(string $marca, string $plan, string $estado, string $inventarios, string $clasificacion, string $orden, string $filtro, string $repro, string $btnor, string $formato, string $searchVal, string $anoactual): array
    {
        $nunmar = "";
        $numar2 = "";
        $numar3 = "";
        if ($marca != 0) {
            $numar2 = $marca;
            $numar3 = " AND DE0MA1='" . $marca . "'";
            $marca2 = " AND PL.MARCA='" . $marca . "'";
            $nunmar = "AND HISM10 =" . $marca;
            $marca = " PL.MARCA='" . $marca . "'";

        } else {
            $marca = " PL.MARCA>0";
            $marca2 = " AND PL.MARCA>0";
        }
        if ($inventarios != 3) {
            if ($inventarios == 1) {
                $inventarios = " AND PL.TIPINV=1";
            } else {
                $inventarios = " AND PL.TIPINV=2";
            }
        } else {
            $inventarios = "";
        }
        if ($clasificacion == 1) {
            $clasificacion = " AND NOT EXISTS (SELECT 1 FROM LBPRDDAT/LO0124 AS CLA WHERE CLA.CIA = PL.CODCIA AND CLA.MARCA = PL.MARCA AND CLA.ESTILO = PL.ESTILO AND CLA.COLOR = PL.COLOR )";
        } else if ($clasificacion == 2) {
            $clasificacion = " AND EXISTS (SELECT 1 FROM LBPRDDAT/LO0124 AS CLA WHERE CLA.CIA = PL.CODCIA AND CLA.MARCA = PL.MARCA AND CLA.ESTILO = PL.ESTILO AND CLA.COLOR = PL.COLOR)";
        } else {
            $clasificacion = " ";
        }
        $nrsql = "LEFT";
        $sqlr2 = "";
        if ($repro == 1) {
            $nrsql = "INNER";
        } else if ($repro == 2) {
            $sqlr2 = "AND NOT EXISTS (SELECT * FROM LBPRDDAT/LO1046 AS PR WHERE PR.CODCIA = PL.CODCIA
            AND PR.ESTILO = PL.ESTILO AND PR.COLOR = PL.COLOR AND PR.TALLA = PL.TALLA)";
        }
        $filtrado = "";
        if ($filtro == 1) {
            $filtrado = "AND PL.LEATIE<=7";
        } else if ($filtro == 2) {
            $filtrado = "AND PL.LEATIE>7";
            $sqlr2 = "";
        }

        $year = "20" . (date("y"));
        $lastyear = $year - 1;
        $month = date("m");
        $lastmonth = $month - 1;

        $planeacion = "";
        $adicion = "";
        if ($plan == 1) {
            $adicion = "INNER JOIN (SELECT CIA, ANOPRO, MESPRO, MARCA, ESTILO, COLOR, TALLA, LOGO,
            TIPINV, UPRMEN, PRIORI, LEATIM, BULTOT,PRIORI, LEATIM, BULTOT FROM
            lbprddat/lo0377
            WHERE MARCA=$numar2 AND PRIORI=1 AND ANOPRO= $year AND MESPRO=$month) AS PV ON PV.CIA = PL.CODCIA AND PV.ESTILO = PL.ESTILO AND PV.COLOR = PL.COLOR AND PV.TALLA = PL.TALLA AND PV.MARCA = PL.MARCA";
            $planeacion = "AND PV.PRIORI=1 AND PV.ANOPRO=" . $year . "AND PV.MESPRO=" . $month . $marca2;
        } else if ($plan == 2) {
            $marca = "PL.MARCA=0'";
        } else if ($plan == 3) {
            $marca = "PL.MARCA=0'";
        } else {
            $marca2 = "";
        }
        if ($orden == 1) {
            $orderByClause = " ORDER BY MARCA,ESTILO,COLOR,TALLA";
        } else {
            $orderByClause = " ORDER BY MARCA,ESTILO,TALLA";
        }

        $sql = "SELECT *
        FROM (
            SELECT ROW_NUMBER() OVER ($orderByClause) AS RowNum, CODCIA, MARCA, ESTILO, COLOR, TALLA, TIPINV, UNIVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, INVPTE,
            COALESCE(M1,0) AS V1,COALESCE(M2,0)AS V2,COALESCE(M3,0)AS V3,COALESCE(M4,0)AS V4,COALESCE(M5,0)AS V5,
            COALESCE(M6,0)AS V6,COALESCE(M7,0)AS V7,COALESCE(M8,0)AS V8,COALESCE(M9,0)AS V9,COALESCE(M10,0)AS V10,
            COALESCE(M11,0)AS V11,COALESCE(M12,0)AS V12,
            COALESCE(PV1,0)AS PV1,COALESCE(PV2,0)AS PV2,COALESCE(PV3,0)AS PV3,COALESCE(PV4,0)AS PV4,COALESCE(PV5,0)AS PV5,COALESCE(PV6,0)AS PV6
            ,COALESCE(PV7,0)AS PV7,COALESCE(PV8,0)AS PV8,COALESCE(PV9,0)AS PV9,COALESCE(PV10,0)AS PV10,COALESCE(PV11,0)AS PV11,COALESCE(PV12,0)AS PV12
            FROM (
                SELECT PL.CODCIA, PL.MARCA, PL.ESTILO, PL.COLOR, PL.TALLA, COALESCE(
                    CASE WHEN PR.ESTILO IS NOT NULL THEN 'NR' END,
                    CASE PL.TIPINV WHEN 1 THEN 'L' WHEN 2 THEN 'D' ELSE 'O' END
                ) AS TIPINV, PL.UNIVAA, PL.UPRMAC, PL.NUMMES, PL.UVENRE, PL.UVNRPR, PL.INVAPA, PL.INVPTE,
                HIS.M1,HIS.M2,HIS.M3,HIS.M4,HIS.M5,HIS.M6,HIS.M7,HIS.M8,HIS.M9,HIS.M10,HIS.M11,HIS.M12,
                PV.PV1,PV.PV2,PV.PV3,PV.PV4,PV.PV5,PV.PV6,PV.PV7,PV.PV8,PV.PV9,PV.PV10,PV.PV11,PV.PV12
                FROM LBPRDDAT/LO0164 AS PL $nrsql JOIN LBPRDDAT/LO1046 AS PR
                ON PR.CODCIA = PL.CODCIA AND PR.ESTILO = PL.ESTILO AND PR.COLOR = PL.COLOR AND PR.TALLA = PL.TALLA
                LEFT JOIN (SELECT HISM10, HIS034, HIS036, HISTA4, HIS037, HISA50,
                SUM(CASE WHEN HISME9 = 1 THEN HISCA6 ELSE 0 END) AS M1,
                SUM(CASE WHEN HISME9 = 2 THEN HISCA6 ELSE 0 END) AS  M2,
                SUM(CASE WHEN HISME9 = 3 THEN HISCA6 ELSE 0 END) AS  M3,
                SUM(CASE WHEN HISME9 = 4 THEN HISCA6 ELSE 0 END) AS  M4,
                SUM(CASE WHEN HISME9 = 5 THEN HISCA6 ELSE 0 END) AS  M5,
                SUM(CASE WHEN HISME9 = 6 THEN HISCA6 ELSE 0 END) AS  M6,
                SUM(CASE WHEN HISME9 = 7 THEN HISCA6 ELSE 0 END) AS  M7,
                SUM(CASE WHEN HISME9 = 8 THEN HISCA6 ELSE 0 END) AS  M8,
                SUM(CASE WHEN HISME9 = 9 THEN HISCA6 ELSE 0 END) AS  M9,
                SUM(CASE WHEN HISME9 = 10 THEN HISCA6 ELSE 0 END) AS  M10,
                SUM(CASE WHEN HISME9 = 11 THEN HISCA6 ELSE 0 END) AS  M11,
                SUM(CASE WHEN HISME9 = 12 THEN HISCA6 ELSE 0 END) AS  M12
                FROM LBPRDDAT/hisa3296 WHERE HIS034='" . str_pad($searchVal, 6, " ", STR_PAD_LEFT) . "' $nunmar
                AND HISA50=$anoactual AND HIS037=1
                GROUP BY HISM10, HIS034, HIS036, HISTA4, HIS037, HISA50
                ORDER BY HISM10, HIS034, HIS036, HISTA4) AS HIS
                ON HIS.HISM10=PL.MARCA AND HIS.HIS034=PL.ESTILO AND HIS.HIS036=PL.COLOR AND HIS.HISTA4=PL.TALLA
                LEFT JOIN (
                    SELECT DE0C49, DE0MA1, DE0C50, DE0C75,DE0TA7,
                    SUM(PV1) PV1, SUM(PV2) PV2, SUM(PV3) PV3,SUM(PV4) PV4, SUM(PV5) PV5, SUM(PV6) PV6,
                    SUM(PV7) PV7, SUM(PV8) PV8, SUM(PV9) PV9,SUM(PV10) PV10, SUM(PV11) PV11, SUM(PV12) PV12
                    FROM (SELECT DE0C49, DE0MA1, DE0C50, DE0C75,DE0TA7,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "01%' THEN DE0CA7 ELSE NULL END AS PV1,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "02%' THEN DE0CA7 ELSE NULL END AS PV2,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "03%' THEN DE0CA7 ELSE NULL END AS PV3,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "04%' THEN DE0CA7 ELSE NULL END AS PV4,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "05%' THEN DE0CA7 ELSE NULL END AS PV5,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "06%' THEN DE0CA7 ELSE NULL END AS PV6,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "07%' THEN DE0CA7 ELSE NULL END AS PV7,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "08%' THEN DE0CA7 ELSE NULL END AS PV8,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "09%' THEN DE0CA7 ELSE NULL END AS PV9,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "10%' THEN DE0CA7 ELSE NULL END AS PV10,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "11%' THEN DE0CA7 ELSE NULL END AS PV11,
                    CASE WHEN DE0FE8 LIKE '%" . $anoactual . "12%' THEN DE0CA7 ELSE NULL END AS PV12
                    FROM LBPRDDAT/de006898 WHERE DE0FE8 LIKE '%" . $anoactual . "%'
                    $numar3 AND DE0C50 = '" . str_pad($searchVal, 6, " ", STR_PAD_LEFT) . "' AND DE0C49 = 1) AS PV
                    GROUP BY DE0C49, DE0MA1, DE0C50, DE0C75,DE0TA7
                ) AS PV ON PV.DE0MA1=PL.MARCA AND PV.DE0C50=PL.ESTILO AND PV.DE0C75=PL.COLOR AND PV.DE0TA7=PL.TALLA
                WHERE PL.ESTILO='" . str_pad($searchVal, 6, " ", STR_PAD_LEFT) . "' $inventarios $clasificacion $filtrado $sqlr2 $marca2
                GROUP BY PL.CODCIA, PL.MARCA, PL.ESTILO, PR.ESTILO, PL.COLOR, PL.TALLA, PL.TIPINV, UNIVAA, UPRMAC, NUMMES, UVENRE, UVNRPR, INVAPA, UPRMAC, NUMMES, INVAPA, INVPTE,
                M1,M2,M3,M4,M5,M6,M7,M8,M9,M10,M11,M12,
                PV.PV1,PV.PV2,PV.PV3,PV.PV4,PV.PV5,PV.PV6,PV.PV7,PV.PV8,PV.PV9,PV.PV10,PV.PV11,PV.PV12
                $orderByClause
            ) AS T
        ) AS T2
        $orderByClause";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;

        $colorTotal = array();
        $prevColor = null;
        $totalC1 = 0;
        $totalC2 = 0;
        $totalC3 = 0;
        $totalC4 = 0;
        $totalC5 = 0;
        $totalC6 = 0;
        $totalC7 = 0;
        $totalC8 = 0;
        $totalC9 = 0;
        $totalC10 = 0;
        $totalC11 = 0;
        $totalC12 = 0;
        $totalC13 = 0;
        $totalC14 = 0;
        $totalC15 = 0;
        $totalC16 = 0;
        $totalC17 = 0;
        $totalC18 = 0;
        $totalC19 = 0;
        $totalC20 = 0;
        $totalC21 = 0;
        $totalC22 = 0;
        $totalC23 = 0;
        $totalC24 = 0;
        $totalC25 = 0;
        $totalC26 = 0;
        $totalC27 = 0;
        $totalC28 = 0;
        $totalC29 = 0;
        $totalC30 = 0;
        $totalC31 = 0;
        $rowCount = 0;

        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = trim(utf8_encode($row['CODCIA']));
            $row['MARCA'] = trim(utf8_encode($row['MARCA']));
            $row['ESTILO'] = trim(utf8_encode($row['ESTILO']));
            $row['COLOR'] = trim(utf8_encode($row['COLOR']));
            $row['TALLA'] = trim(utf8_encode($row['TALLA']));
            $row['TIPINV'] = trim(utf8_encode($row['TIPINV']));
            //VALOR DOCENA AÑO ACTUAL
            $row['UNIVAA'] = $this->subcon2(floatval($row['UNIVAA']));
            //VALOR DOCENA PROMEDIO MES
            $row['UPRMAC'] = $this->subcon2(floatval($row['UPRMAC']));
            $row['NUMMES'] = (trim(utf8_encode($row['NUMMES'])) == 0) ? '' : trim(utf8_encode($row['NUMMES']));
            //VALOR PERDIDA VTAS
            $row['UVENRE'] = $this->subcon2(floatval($row['UVENRE']));
            //VALOR PROM PERDIDA VTAS
            $row['UVNRPR'] = $this->subcon2(floatval($row['UVNRPR']));
            //VALOR DOCENA APARTADO VENDIDO
            $row['INVAPA'] = $this->subcon2(floatval($row['INVAPA']));
            //VALOR DOCENA INVENTARIO DISPONIBLE
            $row['INVPTE'] = $this->subcon2(floatval($row['INVPTE']));

            //CALCULO DE TOTALES POR COLOR
            $color = $row['COLOR'];
            $rowCount = $row['ROWNUM'];
            $univaa = floatval($row['UNIVAA']);
            $uprmac = floatval($row['UPRMAC']);
            $uvenre = floatval($row['UVENRE']);
            $uvnrpr = floatval($row['UVNRPR']);
            $invapa = floatval($row['INVAPA']);
            $invpte = floatval($row['INVPTE']);
            $v1 = floatval($row['V1']);
            $v2 = floatval($row['V2']);
            $v3 = floatval($row['V3']);
            $v4 = floatval($row['V4']);
            $v5 = floatval($row['V5']);
            $v6 = floatval($row['V6']);
            $v7 = floatval($row['V7']);
            $v8 = floatval($row['V8']);
            $v9 = floatval($row['V9']);
            $v10 = floatval($row['V10']);
            $v11 = floatval($row['V11']);
            $v12 = floatval($row['V12']);
            $pv1 = floatval($row['PV1']);
            $pv2 = floatval($row['PV2']);
            $pv3 = floatval($row['PV3']);
            $pv4 = floatval($row['PV4']);
            $pv5 = floatval($row['PV5']);
            $pv6 = floatval($row['PV6']);
            $pv7 = floatval($row['PV7']);
            $pv8 = floatval($row['PV8']);
            $pv9 = floatval($row['PV9']);
            $pv10 = floatval($row['PV10']);
            $pv11 = floatval($row['PV11']);
            $pv12 = floatval($row['PV12']);
            $row['V1'] = $this->subcon(floatval($row['V1']));
            $row['V2'] = $this->subcon(floatval($row['V2']));
            $row['V3'] = $this->subcon(floatval($row['V3']));
            $row['V4'] = $this->subcon(floatval($row['V4']));
            $row['V5'] = $this->subcon(floatval($row['V5']));
            $row['V6'] = $this->subcon(floatval($row['V6']));
            $row['V7'] = $this->subcon(floatval($row['V7']));
            $row['V8'] = $this->subcon(floatval($row['V8']));
            $row['V9'] = $this->subcon(floatval($row['V9']));
            $row['V10'] = $this->subcon(floatval($row['V10']));
            $row['V11'] = $this->subcon(floatval($row['V11']));
            $row['V12'] = $this->subcon(floatval($row['V12']));
            $row['PV1'] = $this->subcon(floatval($row['PV1']));
            $row['PV2'] = $this->subcon(floatval($row['PV2']));
            $row['PV3'] = $this->subcon(floatval($row['PV3']));
            $row['PV4'] = $this->subcon(floatval($row['PV4']));
            $row['PV5'] = $this->subcon(floatval($row['PV5']));
            $row['PV6'] = $this->subcon(floatval($row['PV6']));
            $row['PV7'] = $this->subcon(floatval($row['PV7']));
            $row['PV8'] = $this->subcon(floatval($row['PV8']));
            $row['PV9'] = $this->subcon(floatval($row['PV9']));
            $row['PV10'] = $this->subcon(floatval($row['PV10']));
            $row['PV11'] = $this->subcon(floatval($row['PV11']));
            $row['PV12'] = $this->subcon(floatval($row['PV12']));
            $arrayResult[$i] = $row;
            if ($color !== $prevColor && $prevColor !== null) {
                $i++;
                $colorTotal[$prevColor]['UNIVAA'] = $this->subcon(floatval($colorTotal[$prevColor]['UNIVAA']));
                $colorTotal[$prevColor]['UPRMAC'] = $this->subcon(floatval($colorTotal[$prevColor]['UPRMAC']));
                $colorTotal[$prevColor]['UVENRE'] = $this->subcon(floatval($colorTotal[$prevColor]['UVENRE']));
                $colorTotal[$prevColor]['INVAPA'] = $this->subcon(floatval($colorTotal[$prevColor]['INVAPA']));
                $colorTotal[$prevColor]['INVPTE'] = $this->subcon(floatval($colorTotal[$prevColor]['INVPTE']));

                $colorTotal[$prevColor]['V1'] = $this->subcon(floatval($colorTotal[$prevColor]['V1']));
                $colorTotal[$prevColor]['V2'] = $this->subcon(floatval($colorTotal[$prevColor]['V2']));
                $colorTotal[$prevColor]['V3'] = $this->subcon(floatval($colorTotal[$prevColor]['V3']));
                $colorTotal[$prevColor]['V4'] = $this->subcon(floatval($colorTotal[$prevColor]['V4']));
                $colorTotal[$prevColor]['V5'] = $this->subcon(floatval($colorTotal[$prevColor]['V5']));
                $colorTotal[$prevColor]['V6'] = $this->subcon(floatval($colorTotal[$prevColor]['V6']));
                $colorTotal[$prevColor]['V7'] = $this->subcon(floatval($colorTotal[$prevColor]['V7']));
                $colorTotal[$prevColor]['V8'] = $this->subcon(floatval($colorTotal[$prevColor]['V8']));
                $colorTotal[$prevColor]['V9'] = $this->subcon(floatval($colorTotal[$prevColor]['V9']));
                $colorTotal[$prevColor]['V10'] = $this->subcon(floatval($colorTotal[$prevColor]['V10']));
                $colorTotal[$prevColor]['V11'] = $this->subcon(floatval($colorTotal[$prevColor]['V11']));
                $colorTotal[$prevColor]['V12'] = $this->subcon(floatval($colorTotal[$prevColor]['V12']));

                $colorTotal[$prevColor]['PV1'] = $this->subcon(floatval($colorTotal[$prevColor]['PV1']));
                $colorTotal[$prevColor]['PV2'] = $this->subcon(floatval($colorTotal[$prevColor]['PV2']));
                $colorTotal[$prevColor]['PV3'] = $this->subcon(floatval($colorTotal[$prevColor]['PV3']));
                $colorTotal[$prevColor]['PV4'] = $this->subcon(floatval($colorTotal[$prevColor]['PV4']));
                $colorTotal[$prevColor]['PV5'] = $this->subcon(floatval($colorTotal[$prevColor]['PV5']));
                $colorTotal[$prevColor]['PV6'] = $this->subcon(floatval($colorTotal[$prevColor]['PV6']));
                $colorTotal[$prevColor]['PV7'] = $this->subcon(floatval($colorTotal[$prevColor]['PV7']));
                $colorTotal[$prevColor]['PV8'] = $this->subcon(floatval($colorTotal[$prevColor]['PV8']));
                $colorTotal[$prevColor]['PV9'] = $this->subcon(floatval($colorTotal[$prevColor]['PV9']));
                $colorTotal[$prevColor]['PV10'] = $this->subcon(floatval($colorTotal[$prevColor]['PV10']));
                $colorTotal[$prevColor]['PV11'] = $this->subcon(floatval($colorTotal[$prevColor]['PV11']));
                $colorTotal[$prevColor]['PV12'] = $this->subcon(floatval($colorTotal[$prevColor]['PV12']));
                $arrayResult[$i] = $colorTotal[$prevColor];
            }
            if (isset($colorTotal[$color])) {
                $colorTotal[$color]['ROWNUM'] = $rowCount;
                $colorTotal[$color]['UNIVAA'] += $univaa;
                $colorTotal[$color]['UPRMAC'] += $uprmac;
                $colorTotal[$color]['UVENRE'] += $uvenre;
                $colorTotal[$color]['UVNRPR'] += $uvnrpr;
                $colorTotal[$color]['INVAPA'] += $invapa;
                $colorTotal[$color]['INVPTE'] += $invpte;
                $colorTotal[$color]['V1'] += $v1;
                $colorTotal[$color]['V2'] += $v2;
                $colorTotal[$color]['V3'] += $v3;
                $colorTotal[$color]['V4'] += $v4;
                $colorTotal[$color]['V5'] += $v5;
                $colorTotal[$color]['V6'] += $v6;
                $colorTotal[$color]['V7'] += $v7;
                $colorTotal[$color]['V8'] += $v8;
                $colorTotal[$color]['V9'] += $v9;
                $colorTotal[$color]['V10'] += $v10;
                $colorTotal[$color]['V11'] += $v11;
                $colorTotal[$color]['V12'] += $v12;
                $colorTotal[$color]['PV1'] += $pv1;
                $colorTotal[$color]['PV2'] += $pv2;
                $colorTotal[$color]['PV3'] += $pv3;
                $colorTotal[$color]['PV4'] += $pv4;
                $colorTotal[$color]['PV5'] += $pv5;
                $colorTotal[$color]['PV6'] += $pv6;
                $colorTotal[$color]['PV7'] += $pv7;
                $colorTotal[$color]['PV8'] += $pv8;
                $colorTotal[$color]['PV9'] += $pv9;
                $colorTotal[$color]['PV10'] += $pv10;
                $colorTotal[$color]['PV11'] += $pv11;
                $colorTotal[$color]['PV12'] += $pv12;
            } else {

                $colorTotal[$color] = array(
                    'ROWNUM' => $rowCount,
                    'MARCA' => $row['MARCA'],
                    'ESTILO' => $row['ESTILO'],
                    'COLOR' => $color,
                    'TALLA' => '&#160;',
                    'TIPINV' => 'TOTALC',
                    'CODCAT' => '&#160;',
                    'UNIVAA' => $univaa,
                    'UPRMAC' => $uprmac,
                    'NUMMES' => '&#160;',
                    'UVENRE' => $uvenre,
                    'UVNRPR' => $uvnrpr,
                    'INVAPA' => $invapa,
                    'INVPTE' => $invpte,
                    'V1' => $v1,
                    'V2' => $v2,
                    'V3' => $v3,
                    'V4' => $v4,
                    'V5' => $v5,
                    'V6' => $v6,
                    'V7' => $v7,
                    'V8' => $v8,
                    'V9' => $v9,
                    'V10' => $v10,
                    'V11' => $v11,
                    'V12' => $v12,
                    'PV1' => $pv1,
                    'PV2' => $pv2,
                    'PV3' => $pv3,
                    'PV4' => $pv4,
                    'PV5' => $pv5,
                    'PV6' => $pv6,
                    'PV7' => $pv7,
                    'PV8' => $pv8,
                    'PV9' => $pv9,
                    'PV10' => $pv10,
                    'PV11' => $pv11,
                    'PV12' => $pv12,
                );
            }
            $prevColor = $color;
            $i++;
        }
        if ($prevColor !== null) {
            $colorTotal[$prevColor]['UNIVAA'] = $this->subcon(floatval($colorTotal[$prevColor]['UNIVAA']));
            $colorTotal[$prevColor]['UPRMAC'] = $this->subcon(floatval($colorTotal[$prevColor]['UPRMAC']));
            $colorTotal[$prevColor]['UVENRE'] = $this->subcon(floatval($colorTotal[$prevColor]['UVENRE']));
            $colorTotal[$prevColor]['INVAPA'] = $this->subcon(floatval($colorTotal[$prevColor]['INVAPA']));
            $colorTotal[$prevColor]['INVPTE'] = $this->subcon(floatval($colorTotal[$prevColor]['INVPTE']));

            $colorTotal[$prevColor]['V1'] = $this->subcon(floatval($colorTotal[$prevColor]['V1']));
            $colorTotal[$prevColor]['V2'] = $this->subcon(floatval($colorTotal[$prevColor]['V2']));
            $colorTotal[$prevColor]['V3'] = $this->subcon(floatval($colorTotal[$prevColor]['V3']));
            $colorTotal[$prevColor]['V4'] = $this->subcon(floatval($colorTotal[$prevColor]['V4']));
            $colorTotal[$prevColor]['V5'] = $this->subcon(floatval($colorTotal[$prevColor]['V5']));
            $colorTotal[$prevColor]['V6'] = $this->subcon(floatval($colorTotal[$prevColor]['V6']));
            $colorTotal[$prevColor]['V7'] = $this->subcon(floatval($colorTotal[$prevColor]['V7']));
            $colorTotal[$prevColor]['V8'] = $this->subcon(floatval($colorTotal[$prevColor]['V8']));
            $colorTotal[$prevColor]['V9'] = $this->subcon(floatval($colorTotal[$prevColor]['V9']));
            $colorTotal[$prevColor]['V10'] = $this->subcon(floatval($colorTotal[$prevColor]['V10']));
            $colorTotal[$prevColor]['V11'] = $this->subcon(floatval($colorTotal[$prevColor]['V11']));
            $colorTotal[$prevColor]['V12'] = $this->subcon(floatval($colorTotal[$prevColor]['V12']));

            $colorTotal[$prevColor]['PV1'] = $this->subcon(floatval($colorTotal[$prevColor]['PV1']));
            $colorTotal[$prevColor]['PV2'] = $this->subcon(floatval($colorTotal[$prevColor]['PV2']));
            $colorTotal[$prevColor]['PV3'] = $this->subcon(floatval($colorTotal[$prevColor]['PV3']));
            $colorTotal[$prevColor]['PV4'] = $this->subcon(floatval($colorTotal[$prevColor]['PV4']));
            $colorTotal[$prevColor]['PV5'] = $this->subcon(floatval($colorTotal[$prevColor]['PV5']));
            $colorTotal[$prevColor]['PV6'] = $this->subcon(floatval($colorTotal[$prevColor]['PV6']));
            $colorTotal[$prevColor]['PV7'] = $this->subcon(floatval($colorTotal[$prevColor]['PV7']));
            $colorTotal[$prevColor]['PV8'] = $this->subcon(floatval($colorTotal[$prevColor]['PV8']));
            $colorTotal[$prevColor]['PV9'] = $this->subcon(floatval($colorTotal[$prevColor]['PV9']));
            $colorTotal[$prevColor]['PV10'] = $this->subcon(floatval($colorTotal[$prevColor]['PV10']));
            $colorTotal[$prevColor]['PV11'] = $this->subcon(floatval($colorTotal[$prevColor]['PV11']));
            $colorTotal[$prevColor]['PV12'] = $this->subcon(floatval($colorTotal[$prevColor]['PV12']));

            $totalRow = array(
                'ROWNUM' => $rowCount,
                'MARCA' => $colorTotal[$prevColor]['MARCA'],
                'ESTILO' => $colorTotal[$prevColor]['ESTILO'],
                'COLOR' => $prevColor,
                'TALLA' => '&#160;',
                'TIPINV' => 'TOTALC',
                'CODCAT' => '&#160;',
                'UNIVAA' => $colorTotal[$prevColor]['UNIVAA'],
                'UPRMAC' => $colorTotal[$prevColor]['UPRMAC'],
                'NUMMES' => '&#160;',
                'UVENRE' => $colorTotal[$prevColor]['UVENRE'],
                'UVNRPR' => $colorTotal[$prevColor]['UVNRPR'],
                'INVAPA' => $colorTotal[$prevColor]['INVAPA'],
                'INVPTE' => $colorTotal[$prevColor]['INVPTE'],
                'V1' => $colorTotal[$prevColor]['V1'],
                'V2' => $colorTotal[$prevColor]['V2'],
                'V3' => $colorTotal[$prevColor]['V3'],
                'V4' => $colorTotal[$prevColor]['V4'],
                'V5' => $colorTotal[$prevColor]['V5'],
                'V6' => $colorTotal[$prevColor]['V6'],
                'V7' => $colorTotal[$prevColor]['V7'],
                'V8' => $colorTotal[$prevColor]['V8'],
                'V9' => $colorTotal[$prevColor]['V9'],
                'V10' => $colorTotal[$prevColor]['V10'],
                'V11' => $colorTotal[$prevColor]['V11'],
                'V12' => $colorTotal[$prevColor]['V12'],
                'PV1' => $colorTotal[$prevColor]['PV1'],
                'PV2' => $colorTotal[$prevColor]['PV2'],
                'PV3' => $colorTotal[$prevColor]['PV3'],
                'PV4' => $colorTotal[$prevColor]['PV4'],
                'PV5' => $colorTotal[$prevColor]['PV5'],
                'PV6' => $colorTotal[$prevColor]['PV6'],
                'PV7' => $colorTotal[$prevColor]['PV7'],
                'PV8' => $colorTotal[$prevColor]['PV8'],
                'PV9' => $colorTotal[$prevColor]['PV9'],
                'PV10' => $colorTotal[$prevColor]['PV10'],
                'PV11' => $colorTotal[$prevColor]['PV11'],
                'PV12' => $colorTotal[$prevColor]['PV12']
            );
            $arrayResult[] = $totalRow;
        }
        if (count($arrayResult) != 0) {
            usort($arrayResult, function ($a, $b) {
                return $a['ROWNUM'] - $b['ROWNUM'];
            });
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => $sql];
        }
    }

    private function cantidadApar($data): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $marca = $data['marca'];
        $estilo = $data['estilo'];
        $color = $data['color'];
        $talla = $data['talla'];
        $vend = $data['vend'];
        if ($vend == 0) {
            $sql = "SELECT T1.NUMPED,T1.CODVEN,T2.MAENO3,T1.CODCL1,
            T1.CODCL2,T3.MAENO4,T1.FECTRA,T1.TIPMON,T4.VALNET,
            T4.CANAPA FROM LBPRDDAT/LO0245 AS T1
            INNER JOIN LBPRDDAT/MAEA01 AS T2 ON
            T1.CODCIA = T2.MAEC14 AND T1.CODVEN = T2.MAEC15
            INNER JOIN LBPRDDAT/MAEA02 AS T3 ON
            T1.CODCL1 = T3.MAEC19 AND T1.CODCL2 = T3.MAENU3
            INNER JOIN LBPRDDAT/LO0254 AS T4 ON
            T1.CODCIA = T4.CODCIA AND T1.CODVEN = T4.CODVEN AND T1.CODCL1 =T4.CODCL1
            AND T1.CODCL2 = T4.CODCL2 AND T1.NUMPED = T4.NUMPED
            WHERE T1.CODCIA=1 AND T1.ESTADO<>'F' AND T4.MARCA=$marca
            AND TRIM(T4.ESTILO)='$estilo' AND T4.COLOR='$color' AND
            T4.TALLA='$talla' AND T4.CANAPA<>0
            AND T1.NUMPED NOT IN (SELECT NUMPRE FROM LBPRDDAT/LO1387 WHERE CODCIA=1)";
        } else {
            $sql = "SELECT T1.NUMPED,T1.CODVEN,T2.MAENO3,T1.CODCL1,
            T1.CODCL2,T3.MAENO4,T1.FECTRA,T1.TIPMON,T4.VALNET,
            T4.CANAPA FROM LBPRDDAT/LO0245 AS T1
            INNER JOIN LBPRDDAT/MAEA01 AS T2 ON
            T1.CODCIA = T2.MAEC14 AND T1.CODVEN = T2.MAEC15
            INNER JOIN LBPRDDAT/MAEA02 AS T3 ON
            T1.CODCL1 = T3.MAEC19 AND T1.CODCL2 = T3.MAENU3
            INNER JOIN LBPRDDAT/LO0254 AS T4 ON
            T1.CODCIA = T4.CODCIA AND T1.CODVEN = T4.CODVEN AND T1.CODCL1 =T4.CODCL1
            AND T1.CODCL2 = T4.CODCL2 AND T1.NUMPED = T4.NUMPED
            WHERE T1.CODCIA=1 AND T1.ESTADO<>'F' AND T4.MARCA=$marca
            AND TRIM(T4.ESTILO)='$estilo' AND T4.COLOR='$color' AND
            T4.TALLA='$talla' AND T4.CANAPA<>0
            AND T1.NUMPED IN (SELECT NUMPRE FROM LBPRDDAT/LO1387 WHERE CODCIA=1)";
        }
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['NUMPED'] = trim(utf8_encode($row['NUMPED']));
            $row['CODVEN'] = trim(utf8_encode($row['CODVEN']));
            $row['MAENO3'] = trim(utf8_encode($row['MAENO3']));
            $row['CODCL1'] = trim(utf8_encode($row['CODCL1']));
            $row['CODCL2'] = trim(utf8_encode($row['CODCL2']));
            $row['MAENO4'] = trim(utf8_encode($row['MAENO4']));
            $row['FECTRA'] = trim(utf8_encode($row['FECTRA']));
            $row['TIPMON'] = trim(utf8_encode($row['TIPMON']));
            $row['VALNET'] = trim(utf8_encode($row['VALNET']));
            $row['CANAPA'] = trim(utf8_encode($row['CANAPA']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return ["code" => 500, "message" => $sql];
        }
    }

}
?>