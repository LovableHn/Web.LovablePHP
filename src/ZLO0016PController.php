<?php

class ZLO0016PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(
        string $request,
        string $anoing,
        string $numemp,
        string $nomdoc,
        string $urldoc,
        string $tipo,
        string $coddep,
        string $codsec,
        string $CAM1,
        string $CAM2,
        string $CAM3,
        string $CAM4,
        string $CAM5,
        string $CAM6,
        string $CAM7,
        string $CAM8,
        string $CAM9,
        string $CAM10,
        string $fecha1,
        string $fecha2,
        string $fecha3,
        string $fecha4,
        string $cia,
        string $prov,
        string $numdoc,
        string $modulo,
        string $tipoas,
        string $tienda,
        string $cod,
        string $usuario,
        string $fecgra,
        string $horgra
    ): void {
        switch ($request) {
            case "List":
                echo json_encode($this->list($anoing, $numemp, $tipo, $coddep, $codsec, $CAM1, $CAM2, $CAM3, $CAM4, $CAM5, $CAM6, $CAM7, $CAM8, $CAM9, $CAM10, $fecha1, $fecha2, $fecha3, $fecha4, $nomdoc, $usuario));
                break;
            case "ListAsync":
                echo json_encode($this->listAsync($anoing, $numemp, $tipo, $coddep, $codsec, $CAM1, $CAM2, $CAM3, $CAM4, $CAM5, $CAM6, $CAM7, $CAM8, $CAM9, $CAM10, $fecha1, $fecha2, $fecha3, $fecha4, $nomdoc, $usuario));
                break;
            case "Delete":
                echo json_encode($this->delete($nomdoc, $urldoc, $tipo));
                break;
            case "Auth":
                echo json_encode($this->authorize($nomdoc, $urldoc, $usuario, $fecgra, $horgra));
                break;
            case "ISAuth":
                echo json_encode($this->isAuthorize($nomdoc, $urldoc, $usuario, $fecgra, $horgra));
                break;
            case "DeleteAS400":
                echo json_encode($this->deletefromas400($modulo, $tipoas, $cia, $prov, $numdoc, $tienda));
                break;
            case "FindArea":
                echo json_encode($this->findArea($anoing, $numemp));
                break;
            case "GetDepa":
                echo json_encode($this->findDepa($coddep, $codsec));
                break;
            case "GetParams":
                echo json_encode($this->getParams($cod));
                break;
            case "GetParamsDEV":
                echo json_encode($this->getParamsDEV($cod));
                break;
            case "GetFactura":
                echo json_encode($this->getFactura($CAM1, $CAM2));
                break;
            case "GetTipos":
                echo json_encode($this->getTipos($usuario));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function getTipos()
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        $sql = "SELECT TIPWEB FROM LBPRDDAT/LO2458 AS T1 INNER JOIN LBPRDDAT/LO2295 AS T2
         ON T1.MODULO=T2.MODULO GROUP BY TIPWEB";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['TIPWEB'] = utf8_encode(trim($row['TIPWEB']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            return ["code" => 200, "data" => $arrayResult];
        } else {
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function list(string $anoing, string $numemp, string $tipo, string $coddep, string $codsec, string $CAM1, string $CAM2, string $CAM3, string $CAM4, string $CAM5, string $CAM6, string $CAM7, string $CAM8, string $CAM9, string $CAM10, string $fecha1, string $fecha2, string $fecha3, string $fecha4, string $nomdoc): array
    {
        $searchDate = '';
        if ($fecha1 != '') {
            $searchDate = $searchDate . ' AND FECHA BETWEEN ' . $fecha1 . ' AND ' . $fecha2 . '';
        }
        if ($fecha3 != '') {
            $searchDate = $searchDate . ' AND FECGRA BETWEEN ' . $fecha3 . ' AND ' . $fecha4 . '';
        }
        $tipoSearch = '';
        if ($tipo == 'A') {
            $tipo = '';
        } else {
            $tipoSearch = "AND TIPDOC = '" . $tipo . "'";
        }

        $nomsql = "";
        if ($nomdoc != '') {
            $nomsql = "AND NOMDOC LIKE '%" . strtoupper($nomdoc) . "%'";
        }
        if ($anoing == 0 && $numemp == 0) {

            if ($coddep != '' && $codsec != '' && $coddep != 0 && $codsec != 0) {
                $depa = $coddep;
                $seccion = $codsec;

                if ($tipo != '') {
                    $sql = "SELECT
                    NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,USUGRA,
                    FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10,
                    ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS
                     FROM lbprddat/LO2281
                    WHERE CODDEP=" . $depa . " AND CODSEC=" . $seccion . " AND ESTADO='A' " . $tipoSearch . "
                   AND (UPPER(CAM1) LIKE UPPER('%" . $CAM1 . "%') AND UPPER(CAM2) LIKE UPPER('%" . $CAM2 . "%') AND UPPER(CAM3) LIKE UPPER('%" . $CAM3 . "%') AND UPPER(CAM4) LIKE UPPER('%" . $CAM4 . "%') AND UPPER(CAM5) LIKE UPPER('%" . $CAM5 . "%') AND UPPER(CAM6) LIKE UPPER('%" . $CAM6 . "%') AND UPPER(CAM7) LIKE UPPER('%" . $CAM7 . "%') AND UPPER(CAM8) LIKE UPPER('%" . $CAM8 . "%') AND UPPER(CAM9) LIKE UPPER('%" . $CAM9 . "%') AND UPPER(CAM10) LIKE UPPER('%" . $CAM10 . "%')) $nomsql $searchDate ORDER BY FECGRA DESC, HORGRA DESC LIMIT 100";
                } else {
                    $sql = "SELECT NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,
                    USUGRA,FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,
                    CAM6,CAM7,CAM8,CAM9,CAM10, ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS    FROM lbprddat/LO2281 WHERE CODDEP=" . $depa . " " . $tipoSearch . " AND CODSEC=" . $seccion . " AND ESTADO='A' $nomsql $searchDate ORDER BY FECGRA DESC, HORGRA DESC LIMIT 100";
                }
            } else if (($coddep == 0 && $codsec == 0) && ($CAM1 != '' || $CAM2 != '' || $CAM3 != '' || $CAM4 != '' || $CAM5 != '' || $CAM6 != '' || $CAM7 != '' || $CAM8 != '' || $CAM9 != '' || $CAM10 != '')) {
                $sql = "SELECT
            NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,USUGRA,
            FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10,
            ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS
            FROM lbprddat/LO2281
            WHERE ESTADO='A' " . $tipoSearch . "
            AND (UPPER(CAM1) LIKE UPPER('%" . $CAM1 . "%') AND UPPER(CAM2) LIKE UPPER('%" . $CAM2 . "%') AND UPPER(CAM3) LIKE UPPER('%" . $CAM3 . "%') AND UPPER(CAM4) LIKE UPPER('%" . $CAM4 . "%') AND UPPER(CAM5) LIKE UPPER('%" . $CAM5 . "%') AND UPPER(CAM6) LIKE UPPER('%" . $CAM6 . "%') AND UPPER(CAM7) LIKE UPPER('%" . $CAM7 . "%') AND UPPER(CAM8) LIKE UPPER('%" . $CAM8 . "%') AND UPPER(CAM9) LIKE UPPER('%" . $CAM9 . "%') AND UPPER(CAM10) LIKE UPPER('%" . $CAM10 . "%')) $nomsql $searchDate ORDER BY FECGRA DESC, HORGRA DESC LIMIT 100";
            } else {
                $sql = "SELECT NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,
            USUGRA,FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,
            CAM6,CAM7,CAM8,CAM9,CAM10, ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS    FROM lbprddat/LO2281 WHERE ESTADO='A' " . $tipoSearch . " $nomsql $searchDate ORDER BY FECGRA DESC, HORGRA DESC LIMIT 100";
            }
        } else {
            $sql = "SELECT MAEC01,MAEC02 FROM LBPRDDAT/MAEAR6 WHERE MAEAOI=" . $anoing . " AND MAENUM=" . $numemp . " ";
            $resultDepa = odbc_exec($this->db->getConnection(), $sql);
            $responseDepa = [];
            $i = 0;
            $boolValidator = false;
            while ($row = odbc_fetch_array($resultDepa)) {
                $boolValidator = true;
                $responseDepa[$i] = $row;
                $i++;
            }
            if ($boolValidator == false) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
            }
            $depa = $responseDepa[0]['MAEC01'];
            $seccion = $responseDepa[0]['MAEC02'];

            if ($tipo != '') {
                $sql = "SELECT
                NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,USUGRA,
                FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10,
                ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS
                 FROM lbprddat/LO2281
                WHERE CODDEP=" . $depa . " AND CODSEC=" . $seccion . " AND ESTADO='A' " . $tipoSearch . "
                AND (CAM1 LIKE ('%" . $CAM1 . "%') AND CAM2 LIKE ('%" . $CAM2 . "%') AND CAM3 LIKE ('%" . $CAM3 . "%') AND CAM4 LIKE ('%" . $CAM4 . "%') AND CAM5 LIKE ('%" . $CAM5 . "%') AND CAM6 LIKE ('%" . $CAM6 . "%') AND CAM7 LIKE ('%" . $CAM7 . "%') AND CAM8 LIKE ('%" . $CAM8 . "%') AND CAM9 LIKE ('%" . $CAM9 . "%') AND CAM10 LIKE ('%" . $CAM10 . "%')) $nomsql $searchDate ORDER BY FECGRA DESC, HORGRA DESC LIMIT 100";
            } else {
                $sql = "SELECT
                NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,USUGRA,
                FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10,
                ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS
                 FROM lbprddat/LO2281
                WHERE CODDEP=" . $depa . " AND CODSEC=" . $seccion . " AND ESTADO='A' " . $tipoSearch . " $nomsql $searchDate ORDER BY FECGRA DESC, HORGRA DESC LIMIT 100";
            }
        }
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['NOMDOC'] = utf8_encode(trim($row['NOMDOC']));
            $row['EXTDOC'] = utf8_encode(trim($row['EXTDOC']));
            $row['URLDOC'] = utf8_encode(trim($row['URLDOC']));
            $row['CODDEP'] = utf8_encode(trim($row['CODDEP']));
            $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
            $row['ANOING'] = utf8_encode(trim($row['ANOING']));
            $row['NUMEMP'] = utf8_encode(trim($row['NUMEMP']));
            $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
            $row['USUGRA'] = utf8_encode(trim($row['USUGRA']));
            $row['FECGRA'] = utf8_encode(trim($row['FECGRA']));
            $row['HORGRA'] = utf8_encode(trim($row['HORGRA']));

            $row['TIPDOC'] = utf8_encode(trim($row['TIPDOC']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
            $row['FECHA'] = utf8_encode(trim($row['FECHA']));
            $row['CAM1'] = utf8_encode(trim($row['CAM1']));
            $row['CAM2'] = utf8_encode(trim($row['CAM2']));
            $row['CAM3'] = utf8_encode(trim($row['CAM3']));
            $row['CAM4'] = utf8_encode(trim($row['CAM4']));
            $row['CAM5'] = utf8_encode(trim($row['CAM5']));
            $row['CAM6'] = utf8_encode(trim($row['CAM6']));
            $row['CAM7'] = utf8_encode(trim($row['CAM7']));
            $row['CAM8'] = utf8_encode(trim($row['CAM8']));
            $row['CAM9'] = utf8_encode(trim($row['CAM9']));
            $row['CAM10'] = utf8_encode(trim($row['CAM10']));

            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function listAsync(string $anoing, string $numemp, string $tipo, string $coddep, string $codsec, string $CAM1, string $CAM2, string $CAM3, string $CAM4, string $CAM5, string $CAM6, string $CAM7, string $CAM8, string $CAM9, string $CAM10, string $fecha1, string $fecha2, string $fecha3, string $fecha4, string $nomdoc, string $usuario): array
    {
        if (isset($_REQUEST['draw'])) {
            $draw = intval($_REQUEST['draw']);
        } else {
            $draw = 1;
        }
        if (isset($_REQUEST['start'])) {
            $start = intval($_REQUEST['start']);
        } else {
            $start = 1;
        }
        if (isset($_REQUEST['length'])) {
            $length = intval($_REQUEST['length']);
        } else {
            $length = 1;
        }
        if (isset($_REQUEST['search']['value'])) {
            $search = strtoupper($_REQUEST['search']['value']);
        } else {
            $length = 1;
        }

        if ($length != 0) {
            $currentPage = floor($start / $length) + 1;
        }

        $currentPage = floor($start / $length) + 1;
        $pageSize = $length + 12;
        $offset = ($currentPage - 1) * $pageSize;

        $limit = $pageSize;
        $where = "";

        $searchDate = '';
        if ($fecha1 != '') {
            $searchDate = $searchDate . ' AND FECHA BETWEEN ' . $fecha1 . ' AND ' . $fecha2 . '';
        }
        if ($fecha3 != '') {
            $searchDate = $searchDate . ' AND FECGRA BETWEEN ' . $fecha3 . ' AND ' . $fecha4 . '';
        }
        $tipoSearch = '';
        if ($tipo == 'A') {
            $tipo = '';
        } else {
            $tipoSearch = "AND TIPDOC = '" . $tipo . "'";
        }
        $nomsql = "";
        if ($nomdoc != '') {
            $nomsql = "AND NOMDOC LIKE '%" . strtoupper($nomdoc) . "%'";
        }
        $sqlTipos = "SELECT TIPDOC FROM LBPRDDAT/LO2324 WHERE USUREV='$usuario'";
        $resultTipos = odbc_exec($this->db->getConnection(), $sqlTipos);
        $responseTipos = [];
        $i = 0;
        while ($row = odbc_fetch_array($resultTipos)) {
            $responseTipos[$i] = $row['TIPDOC'];
            $i++;
        }
        $tipoAuthSearch = "";
        if (count($responseTipos) > 0) {
            $tipos = "";
            foreach ($responseTipos as $key => $value) {
                $tipos = $tipos . "'" . $value . "',";
            }
            $tipos = substr($tipos, 0, -1);
            $tipoAuthSearch = "  AND TIPDOC IN (" . $tipos . ")";
        }
        if ($anoing == 0 && $numemp == 0) {
            if ($coddep != '' && $codsec != '' && $coddep != 0 && $codsec != 0) {
                $depa = $coddep;
                $seccion = $codsec;
                if ($tipo != '') {
                    $sql = "SELECT * FROM (SELECT
                    NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,USUGRA,
                    FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10,
                    ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS
                     FROM lbprddat/LO2281
                    WHERE CODDEP=" . $depa . " AND CODSEC=" . $seccion . " AND ESTADO='A' " . $tipoSearch . "
                   AND (UPPER(CAM1) LIKE UPPER('%" . $CAM1 . "%') AND UPPER(CAM2) LIKE UPPER('%" . $CAM2 . "%') AND UPPER(CAM3) LIKE UPPER('%" . $CAM3 . "%') AND UPPER(CAM4) LIKE UPPER('%" . $CAM4 . "%') AND UPPER(CAM5) LIKE UPPER('%" . $CAM5 . "%') AND UPPER(CAM6) LIKE UPPER('%" . $CAM6 . "%') AND UPPER(CAM7) LIKE UPPER('%" . $CAM7 . "%') AND UPPER(CAM8) LIKE UPPER('%" . $CAM8 . "%') AND UPPER(CAM9) LIKE UPPER('%" . $CAM9 . "%') AND UPPER(CAM10) LIKE UPPER('%" . $CAM10 . "%')) $nomsql $searchDate  $tipoAuthSearch) AS T1
                   ";
                } else {
                    $sql = "SELECT * FROM (SELECT NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,
                    USUGRA,FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,
                    CAM6,CAM7,CAM8,CAM9,CAM10, ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS    FROM lbprddat/LO2281 WHERE CODDEP=" . $depa . "
                     AND (UPPER(CAM1) LIKE UPPER('%" . $CAM1 . "%') AND UPPER(CAM2) LIKE UPPER('%" . $CAM2 . "%') AND UPPER(CAM3) LIKE UPPER('%" . $CAM3 . "%') AND UPPER(CAM4) LIKE UPPER('%" . $CAM4 . "%') AND UPPER(CAM5) LIKE UPPER('%" . $CAM5 . "%') AND UPPER(CAM6) LIKE UPPER('%" . $CAM6 . "%') AND UPPER(CAM7) LIKE UPPER('%" . $CAM7 . "%') AND UPPER(CAM8) LIKE UPPER('%" . $CAM8 . "%') AND UPPER(CAM9) LIKE UPPER('%" . $CAM9 . "%') AND UPPER(CAM10) LIKE UPPER('%" . $CAM10 . "%'))
                    " . $tipoSearch . " AND CODSEC=" . $seccion . " AND ESTADO='A' $nomsql $searchDate  $tipoAuthSearch) AS T1 ";
                }
            } else if (($coddep == 0 && $codsec == 0) && ($CAM1 != '' || $CAM2 != '' || $CAM3 != '' || $CAM4 != '' || $CAM5 != '' || $CAM6 != '' || $CAM7 != '' || $CAM8 != '' || $CAM9 != '' || $CAM10 != '')) {
                $sql = "SELECT * FROM (SELECT
            NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,USUGRA,
            FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10,
            ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS
            FROM lbprddat/LO2281
            WHERE ESTADO='A' " . $tipoSearch . "
            AND (UPPER(CAM1) LIKE UPPER('%" . $CAM1 . "%') AND UPPER(CAM2) LIKE UPPER('%" . $CAM2 . "%') AND UPPER(CAM3) LIKE UPPER('%" . $CAM3 . "%') AND UPPER(CAM4) LIKE UPPER('%" . $CAM4 . "%') AND UPPER(CAM5) LIKE UPPER('%" . $CAM5 . "%') AND UPPER(CAM6) LIKE UPPER('%" . $CAM6 . "%') AND UPPER(CAM7) LIKE UPPER('%" . $CAM7 . "%') AND UPPER(CAM8) LIKE UPPER('%" . $CAM8 . "%') AND UPPER(CAM9) LIKE UPPER('%" . $CAM9 . "%') AND UPPER(CAM10) LIKE UPPER('%" . $CAM10 . "%')) $nomsql $searchDate  $tipoAuthSearch) AS T1";
            } else {
                $sql = "SELECT * FROM (SELECT NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,
            USUGRA,FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,
            CAM6,CAM7,CAM8,CAM9,CAM10, ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS    FROM lbprddat/LO2281 WHERE ESTADO='A'
            AND (UPPER(CAM1) LIKE UPPER('%" . $CAM1 . "%') AND UPPER(CAM2) LIKE UPPER('%" . $CAM2 . "%') AND UPPER(CAM3) LIKE UPPER('%" . $CAM3 . "%') AND UPPER(CAM4) LIKE UPPER('%" . $CAM4 . "%') AND UPPER(CAM5) LIKE UPPER('%" . $CAM5 . "%') AND UPPER(CAM6) LIKE UPPER('%" . $CAM6 . "%') AND UPPER(CAM7) LIKE UPPER('%" . $CAM7 . "%') AND UPPER(CAM8) LIKE UPPER('%" . $CAM8 . "%') AND UPPER(CAM9) LIKE UPPER('%" . $CAM9 . "%') AND UPPER(CAM10) LIKE UPPER('%" . $CAM10 . "%'))
             " . $tipoSearch . " $nomsql $searchDate  $tipoAuthSearch) AS T1";
            }
        } else {
            $sql = "SELECT USUREV, CODSEC, CODDEP FROM LBPRDDAT/LO2323 WHERE USUREV='$usuario'";
            $resultDepa = odbc_exec($this->db->getConnection(), $sql);
            $responseDepa = [];
            $i = 0;
            $boolValidator = false;
            $depas = "";
            $secs = "";
            while ($row = odbc_fetch_array($resultDepa)) {
                $boolValidator = true;
                $depas = $depas . "'" . $row['CODSEC'] . "',";
                $secs = $secs . "'" . $row['CODDEP'] . "',";
                $responseDepa[$i] = $row;
                $i++;
            }

            $depas = rtrim($depas, ",");
            $secs = rtrim($secs, ",");

            if ($boolValidator == false) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
            }
            $depa = $depas;
            $seccion = $secs;

            if ($coddep != '' && $codsec != '' && $coddep != 0 && $codsec != 0) {
                //$depa = $coddep;
                //$seccion = $codsec;
            }

            if ($tipo != '') {
                $sql = "SELECT * FROM (SELECT
                NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,USUGRA,
                FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10,
                ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS
                 FROM lbprddat/LO2281
                WHERE CODDEP IN (" . $depa . ") AND CODSEC IN(" . $seccion . ") AND ESTADO='A' " . $tipoSearch . "
                AND (CAM1 LIKE ('%" . $CAM1 . "%') AND CAM2 LIKE ('%" . $CAM2 . "%') AND CAM3 LIKE ('%" . $CAM3 . "%') AND CAM4 LIKE ('%" . $CAM4 . "%') AND CAM5 LIKE ('%" . $CAM5 . "%') AND CAM6 LIKE ('%" . $CAM6 . "%') AND CAM7 LIKE ('%" . $CAM7 . "%') AND CAM8 LIKE ('%" . $CAM8 . "%') AND CAM9 LIKE ('%" . $CAM9 . "%') AND CAM10 LIKE ('%" . $CAM10 . "%')) $nomsql $searchDate  $tipoAuthSearch)
                AS T1";
            } else {
                $sql = "SELECT * FROM (SELECT
                NOMDOC,EXTDOC,URLDOC,CODDEP,CODSEC,ANOING,NUMEMP,ESTADO,USUGRA,
                FECGRA,HORGRA,TIPDOC,DESCRP,FECHA,CAM1,CAM2,CAM3,CAM4,CAM5,CAM6,CAM7,CAM8,CAM9,CAM10,
                ROW_NUMBER() OVER (ORDER BY FECGRA DESC, HORGRA DESC) AS RowNum,COUNT(*) OVER() AS TOTALROWS
                 FROM lbprddat/LO2281
                WHERE CODDEP IN(" . $depa . ") AND CODSEC IN(" . $seccion . ")
                 AND (UPPER(CAM1) LIKE UPPER('%" . $CAM1 . "%') AND UPPER(CAM2) LIKE UPPER('%" . $CAM2 . "%') AND UPPER(CAM3) LIKE UPPER('%" . $CAM3 . "%') AND UPPER(CAM4) LIKE UPPER('%" . $CAM4 . "%') AND UPPER(CAM5) LIKE UPPER('%" . $CAM5 . "%') AND UPPER(CAM6) LIKE UPPER('%" . $CAM6 . "%') AND UPPER(CAM7) LIKE UPPER('%" . $CAM7 . "%') AND UPPER(CAM8) LIKE UPPER('%" . $CAM8 . "%') AND UPPER(CAM9) LIKE UPPER('%" . $CAM9 . "%') AND UPPER(CAM10) LIKE UPPER('%" . $CAM10 . "%'))
                AND ESTADO='A' " . $tipoSearch . " $nomsql $searchDate  $tipoAuthSearch) AS T1 ";
          
            }
        }
        //
        //valida la cantidad de registros
        $resultCantidad = odbc_exec($this->db->getConnection(), $sql);
        $cantidad = 1;
        while ($row = odbc_fetch_array($resultCantidad)) {
            $cantidad++;
        }
        if ($cantidad >= 16) {
            $sql = $sql . " WHERE T1.RowNum BETWEEN $offset AND $offset + $limit ORDER BY TIPDOC, FECGRA DESC, HORGRA DESC";
        } else {
            $sql = $sql . " WHERE T1.RowNum BETWEEN  0 AND $offset + $limit ORDER BY TIPDOC, FECGRA DESC, HORGRA DESC";
        }
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $recordTotal = 0;
        $i = 0;
        $col = 1;
        $contador = 1;
        while ($row = odbc_fetch_array($result)) {
            $row['MODULO'] = "";
            $row['TIPDOC'] = utf8_encode(trim($row['TIPDOC']));
            $sqlMDL = "SELECT MODULO FROM LBPRDDAT/LO2295 WHERE TIPWEB='" . $row['TIPDOC'] . "' GROUP BY MODULO";
            $resultMDL = odbc_exec($this->db->getConnection(), $sqlMDL);
            while ($rowMDL = odbc_fetch_array($resultMDL)) {
                $row['MODULO'] = utf8_encode(trim($rowMDL['MODULO']));
            }
            $row['NOMDOC'] = utf8_encode(trim($row['NOMDOC']));
            $row['EXTDOC'] = utf8_encode(trim($row['EXTDOC']));
            $row['URLDOC'] = utf8_encode(trim($row['URLDOC']));
            $row['CODDEP'] = utf8_encode(trim($row['CODDEP']));
            $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
            $row['ANOING'] = utf8_encode(trim($row['ANOING']));
            $row['NUMEMP'] = utf8_encode(trim($row['NUMEMP']));
            $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
            $row['USUGRA'] = utf8_encode(trim($row['USUGRA']));
            $row['FECGRA'] = utf8_encode(trim($row['FECGRA']));
            $row['HORGRA'] = utf8_encode(trim($row['HORGRA']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
            $row['FECHA'] = utf8_encode(trim($row['FECHA']));
            $row['CAM1'] = utf8_encode(trim($row['CAM1']));
            $row['CAM2'] = utf8_encode(trim($row['CAM2']));
            $row['CAM3'] = utf8_encode(trim($row['CAM3']));
            $row['CAM4'] = utf8_encode(trim($row['CAM4']));
            $row['CAM5'] = utf8_encode(trim($row['CAM5']));
            $row['CAM6'] = utf8_encode(trim($row['CAM6']));
            $row['CAM7'] = utf8_encode(trim($row['CAM7']));
            $row['CAM8'] = utf8_encode(trim($row['CAM8']));
            $row['CAM9'] = utf8_encode(trim($row['CAM9']));
            $row['CAM10'] = utf8_encode(trim($row['CAM10']));
            $row['APR'] = "";
            if (strpos($row['TIPDOC'], 'FA') === 0) {
                $sqlApr = "SELECT ESTADO FROM LBPRDDAT/LO2391 WHERE CODCIA='" . $row['CAM1'] . "' AND ORDEN='" . $row['CAM5'] . "' AND FACTUR='" . $row['CAM6'] . "' AND TIPFAC=" . $row['CAM3'] . " FETCH FIRST 1 ROWS ONLY";
                $resultApr = odbc_exec($this->db->getConnection(), $sqlApr);
                while ($rowApr = odbc_fetch_array($resultApr)) {
                    $row['APR'] = utf8_encode(trim($rowApr['ESTADO']));
                }
            }
            if ($contador >= 1 && $contador <= 4) {
                $col = 1;
            } else if ($contador >= 5 && $contador <= 8) {
                $col = 2;
            } else if ($contador >= 9 && $contador <= 12) {
                $col = 3;
            } else if ($contador >= 13 && $contador <= 16) {
                $col = 4;
            } else {
                $col = 1;
            }
            $row['COLUMNA'] = $col;
            $arrayResult[$i] = $row;
            $col++;
            $contador++;
            $recordTotal = round($row['TOTALROWS'] / 4);
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return [
                "code" => 200,
                "SQL" => $sql,
                "draw" => $draw,
                "recordsTotal" => $recordTotal,
                "recordsFiltered" => $recordTotal,
                "data" => $arrayResult,
                "message" => $tipoAuthSearch
            ];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return [
                "code" => 500,
                "SQL" => $sql,
                "draw" => $draw,
                "recordsTotal" => $recordTotal,
                "recordsFiltered" => $recordTotal,
                "message" => "Error de consulta. Verifique los parametros enviados...",
                "message2" => $tipoAuthSearch
            ];
        }
    }
    /*private function getParams(string $cod): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2296 WHERE REFERE='" . $cod . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $texto = "";
        while ($row = odbc_fetch_array($result)) {
            $texto = $row['TEXT'];
            $arrayResult[$i] = $row;
            $i++;
        }
        $parametros = explode("/", $texto);
        $modul = $parametros[0];
        $tipodas = $parametros[3];
        $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modul . "' AND TIPDAS='" . $tipodas . "'";
        $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
        $responseTipoWeb = "";
        while ($row = odbc_fetch_array($resultTipoWeb)) {
            $responseTipoWeb = trim($row['TIPWEB']);
        }
        $arrayFinal = [];
        //obteniendo parametros

        $sqlFind = "SELECT * FROM LBPRDDAT/LO2282 WHERE TIPDOC='" . $responseTipoWeb . "'";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        $arrayResultFind = [];
        $i = 0;
        $count = 0;
        while ($row = odbc_fetch_array($resultFind)) {
            if (!empty(trim($row['CAM1']))) {
                $row['CAM1'] = utf8_encode(trim($row['CAM1']));
                $count++;
            }
            if (!empty(trim($row['CAM2']))) {
                $row['CAM2'] = utf8_encode(trim($row['CAM2']));
                $count++;
            }
            if (!empty(trim($row['CAM3']))) {
                $row['CAM3'] = utf8_encode(trim($row['CAM3']));
                $count++;
            }
            if (!empty(trim($row['CAM4']))) {
                $row['CAM4'] = utf8_encode(trim($row['CAM4']));
                $count++;
            }
            if (!empty(trim($row['CAM5']))) {
                $row['CAM5'] = utf8_encode(trim($row['CAM5']));
                $count++;
            }
            if (!empty(trim($row['CAM6']))) {
                $row['CAM6'] = utf8_encode(trim($row['CAM6']));
                $count++;
            }
            if (!empty(trim($row['CAM7']))) {
                $row['CAM7'] = utf8_encode(trim($row['CAM7']));
                $count++;
            }
            if (!empty(trim($row['CAM8']))) {
                $row['CAM8'] = utf8_encode(trim($row['CAM8']));
                $count++;
            }
            if (!empty(trim($row['CAM9']))) {
                $row['CAM9'] = utf8_encode(trim($row['CAM9']));
                $count++;
            }
            if (!empty(trim($row['CAM10']))) {
                $row['CAM10'] = utf8_encode(trim($row['CAM10']));
                $count++;
            }
            for ($j = 0; $j < $count; $j++) {
                $filteredRow[$j] = $row['CAM' . ($j + 1) . ''];
            }
            $i++;
        }
        $arrayLength = count($parametros);
        $arrayFinal['TIPWEB'] = $responseTipoWeb;
        $arrayFinal['MODULO'] = $parametros[0];
        $arrayFinal['FECDOC'] = $parametros[$arrayLength - 2];

        if ($arrayFinal['MODULO'] == 'CPV') {
            array_splice($parametros, 2, 0, 0);
        }
        //$arrayFinal['DESCRP']=$parametros[9];
        for ($j = 0; $j < $count; $j++) {
            $arrayFinal['CAM' . ($j + 1)] = strtolower($filteredRow[$j]) . ":" . $parametros[$j + 1];
            //$arrayFinal['CAM'.($j+1)]=$parametros[$j+1];
        }
        $arrayFinal['LENGTH'] = count($arrayFinal) + 1;
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayFinal];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }*/
    /*private function getParams(string $cod): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2296 WHERE REFERE='" . $cod . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $texto = "";
        while ($row = odbc_fetch_array($result)) {
            $texto = $row['TEXT'];
            $arrayResult[$i] = $row;
            $i++;
        }
        $parametros = explode("/", $texto);
        $modul = $parametros[0];
        $tipodas = $parametros[3];
        $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modul . "' AND TIPDAS='" . $tipodas . "'";
        $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
        $responseTipoWeb = "";
        while ($row = odbc_fetch_array($resultTipoWeb)) {
            $responseTipoWeb = trim($row['TIPWEB']);
        }
        $arrayFinal = [];
        //obteniendo parametros

        $sqlFind = "SELECT * FROM LBPRDDAT/LO2282 WHERE TIPDOC='" . $responseTipoWeb . "'";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        $arrayResultFind = [];
        $i = 0;
        $count = 0;
        while ($row = odbc_fetch_array($resultFind)) {
            if (!empty(trim($row['CAM1']))) {
                $row['CAM1'] = utf8_encode(trim($row['CAM1']));
                $count++;
            }
            if (!empty(trim($row['CAM2']))) {
                $row['CAM2'] = utf8_encode(trim($row['CAM2']));
                $count++;
            }
            if (!empty(trim($row['CAM3']))) {
                $row['CAM3'] = utf8_encode(trim($row['CAM3']));
                $count++;
            }
            if (!empty(trim($row['CAM4']))) {
                $row['CAM4'] = utf8_encode(trim($row['CAM4']));
                $count++;
            }
            if (!empty(trim($row['CAM5']))) {
                $row['CAM5'] = utf8_encode(trim($row['CAM5']));
                $count++;
            }
            if (!empty(trim($row['CAM6']))) {
                $row['CAM6'] = utf8_encode(trim($row['CAM6']));
                $count++;
            }
            if (!empty(trim($row['CAM7']))) {
                $row['CAM7'] = utf8_encode(trim($row['CAM7']));
                $count++;
            }
            if (!empty(trim($row['CAM8']))) {
                $row['CAM8'] = utf8_encode(trim($row['CAM8']));
                $count++;
            }
            if (!empty(trim($row['CAM9']))) {
                $row['CAM9'] = utf8_encode(trim($row['CAM9']));
                $count++;
            }
            if (!empty(trim($row['CAM10']))) {
                $row['CAM10'] = utf8_encode(trim($row['CAM10']));
                $count++;
            }
            for ($j = 0; $j < $count; $j++) {
                $filteredRow[$j] = $row['CAM' . ($j + 1) . ''];
            }
            $i++;
        }
        $arrayLength = count($parametros);
        $arrayFinal['TIPWEB'] = $responseTipoWeb;
        $arrayFinal['MODULO'] = $parametros[0];
        $arrayFinal['FECDOC'] = $parametros[$arrayLength - 2];

        if ($arrayFinal['MODULO'] == 'CPV') {
            array_splice($parametros, 2, 0, 0);
        }
        //$arrayFinal['DESCRP']=$parametros[9];
        for ($j = 0; $j < $count; $j++) {
            $arrayFinal['CAM' . ($j + 1)] = strtolower($filteredRow[$j]) . ":" . $parametros[$j + 1];
            //$arrayFinal['CAM'.($j+1)]=$parametros[$j+1];
        }
        $arrayFinal['LENGTH'] = count($arrayFinal) + 1;
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayFinal];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }*/
    private function getParams(string $cod): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2296 WHERE REFERE='" . $cod . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $texto = "";
        while ($row = odbc_fetch_array($result)) {
            $texto = $row['TEXT'];
            $arrayResult[$i] = $row;
            $i++;
        }
        $parametros = explode("/", $texto);
        $modul = $parametros[0];
        $tipodas = $parametros[3];
        $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modul . "' AND TIPDAS='" . $tipodas . "'";
        $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
        $responseTipoWeb = "";
        while ($row = odbc_fetch_array($resultTipoWeb)) {
            $responseTipoWeb = trim($row['TIPWEB']);
        }
        $arrayFinal = [];
        //obteniendo parametros
        $sqlFind = "SELECT * FROM LBPRDDAT/LO2282 WHERE TIPDOC='" . $responseTipoWeb . "'";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        $arrayResultFind = [];
        $i = 0;
        $count = 0;
        while ($row = odbc_fetch_array($resultFind)) {
            if (!empty(trim($row['CAM1']))) {
                $row['CAM1'] = utf8_encode(trim($row['CAM1']));
                $count++;
            }
            if (!empty(trim($row['CAM2']))) {
                $row['CAM2'] = utf8_encode(trim($row['CAM2']));
                $count++;
            }
            if (!empty(trim($row['CAM3']))) {
                $row['CAM3'] = utf8_encode(trim($row['CAM3']));
                $count++;
            }
            if (!empty(trim($row['CAM4']))) {
                $row['CAM4'] = utf8_encode(trim($row['CAM4']));
                $count++;
            }
            if (!empty(trim($row['CAM5']))) {
                $row['CAM5'] = utf8_encode(trim($row['CAM5']));
                $count++;
            }
            if (!empty(trim($row['CAM6']))) {
                $row['CAM6'] = utf8_encode(trim($row['CAM6']));
                $count++;
            }
            if (!empty(trim($row['CAM7']))) {
                $row['CAM7'] = utf8_encode(trim($row['CAM7']));
                $count++;
            }
            if (!empty(trim($row['CAM8']))) {
                $row['CAM8'] = utf8_encode(trim($row['CAM8']));
                $count++;
            }
            if (!empty(trim($row['CAM9']))) {
                $row['CAM9'] = utf8_encode(trim($row['CAM9']));
                $count++;
            }
            if (!empty(trim($row['CAM10']))) {
                $row['CAM10'] = utf8_encode(trim($row['CAM10']));
                $count++;
            }
            for ($j = 0; $j < $count; $j++) {
                $filteredRow[$j] = $row['CAM' . ($j + 1) . ''];
            }
            $i++;
        }
        $arrayLength = count($parametros);
        $arrayFinal['TIPWEB'] = $responseTipoWeb;
        $arrayFinal['MODULO'] = $parametros[0];
        $arrayFinal['FECDOC'] = $parametros[$arrayLength - 2];
        if ($arrayFinal['MODULO'] == 'CPV') {
            array_splice($parametros, 2, 0, 0);
        }
        //$arrayFinal['DESCRP']=$parametros[9];
        $search = "";
        for ($j = 0; $j < $count; $j++) {
            $arrayFinal['CAM' . ($j + 1)] = strtolower($filteredRow[$j]) . ":" . $parametros[$j + 1];
            //$arrayFinal['CAM'.($j+1)]=$parametros[$j+1];
            $search = $search . " AND CAM" . ($j + 1) . "='" . $parametros[$j + 1] . "'";
        }
        $sqlDocs = "SELECT CODDEP, CODSEC FROM LBPRDDAT/LO2281 WHERE TIPDOC='$responseTipoWeb' $search GROUP BY CODDEP, CODSEC ORDER BY CODDEP, CODSEC";
        $resultDocs = odbc_exec($this->db->getConnection(), $sqlDocs);
        $depas = "";
        $secs = "";
        while ($row = odbc_fetch_array($resultDocs)) {
            $depas = $depas . "" . $row['CODDEP'] . ",";
            $secs = $secs . "" . $row['CODSEC'] . ",";
        }
        $depas = rtrim($depas, ",");
        $secs = rtrim($secs, ",");
        $arrayFinal['LENGTH'] = count($arrayFinal) + 1;
        $arrayFinal['DEPAS'] = $depas;
        $arrayFinal['SECS'] = $secs;
        $arrayFinal['LENGTH'] = count($arrayFinal) + 1;
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayFinal];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function getParamsDEV(string $cod): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2296 WHERE REFERE='" . $cod . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $texto = "";
        while ($row = odbc_fetch_array($result)) {
            $texto = $row['TEXT'];
            $arrayResult[$i] = $row;
            $i++;
        }
        $parametros = explode("/", $texto);
        $modul = $parametros[0];
        $tipodas = $parametros[3];
        $sqlTipoWeb = "SELECT TIPWEB FROM LBPRDDAT/LO2295 AS T1 WHERE MODULO='" . $modul . "' AND TIPDAS='" . $tipodas . "'";
        $resultTipoWeb = odbc_exec($this->db->getConnection(), $sqlTipoWeb);
        $responseTipoWeb = "";
        while ($row = odbc_fetch_array($resultTipoWeb)) {
            $responseTipoWeb = trim($row['TIPWEB']);
        }
        $arrayFinal = [];
        //obteniendo parametros
        $sqlFind = "SELECT * FROM LBPRDDAT/LO2282 WHERE TIPDOC='" . $responseTipoWeb . "'";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        $arrayResultFind = [];
        $i = 0;
        $count = 0;
        while ($row = odbc_fetch_array($resultFind)) {
            if (!empty(trim($row['CAM1']))) {
                $row['CAM1'] = utf8_encode(trim($row['CAM1']));
                $count++;
            }
            if (!empty(trim($row['CAM2']))) {
                $row['CAM2'] = utf8_encode(trim($row['CAM2']));
                $count++;
            }
            if (!empty(trim($row['CAM3']))) {
                $row['CAM3'] = utf8_encode(trim($row['CAM3']));
                $count++;
            }
            if (!empty(trim($row['CAM4']))) {
                $row['CAM4'] = utf8_encode(trim($row['CAM4']));
                $count++;
            }
            if (!empty(trim($row['CAM5']))) {
                $row['CAM5'] = utf8_encode(trim($row['CAM5']));
                $count++;
            }
            if (!empty(trim($row['CAM6']))) {
                $row['CAM6'] = utf8_encode(trim($row['CAM6']));
                $count++;
            }
            if (!empty(trim($row['CAM7']))) {
                $row['CAM7'] = utf8_encode(trim($row['CAM7']));
                $count++;
            }
            if (!empty(trim($row['CAM8']))) {
                $row['CAM8'] = utf8_encode(trim($row['CAM8']));
                $count++;
            }
            if (!empty(trim($row['CAM9']))) {
                $row['CAM9'] = utf8_encode(trim($row['CAM9']));
                $count++;
            }
            if (!empty(trim($row['CAM10']))) {
                $row['CAM10'] = utf8_encode(trim($row['CAM10']));
                $count++;
            }
            for ($j = 0; $j < $count; $j++) {
                $filteredRow[$j] = $row['CAM' . ($j + 1) . ''];
            }
            $i++;
        }
        $arrayLength = count($parametros);
        $arrayFinal['TIPWEB'] = $responseTipoWeb;
        $arrayFinal['MODULO'] = $parametros[0];
        $arrayFinal['FECDOC'] = $parametros[$arrayLength - 2];

        if ($arrayFinal['MODULO'] == 'CPV') {
            array_splice($parametros, 2, 0, 0);
        }
        //$arrayFinal['DESCRP']=$parametros[9];
        $search = "";
        for ($j = 0; $j < $count; $j++) {
            $arrayFinal['CAM' . ($j + 1)] = strtolower($filteredRow[$j]) . ":" . $parametros[$j + 1];
            //$arrayFinal['CAM'.($j+1)]=$parametros[$j+1];
            $search = $search . " AND CAM" . ($j + 1) . "='" . $parametros[$j + 1] . "'";
        }
        $sqlDocs = "SELECT CODDEP, CODSEC FROM LBPRDDAT/LO2281 WHERE TIPDOC='$responseTipoWeb' $search GROUP BY CODDEP, CODSEC";
        $resultDocs = odbc_exec($this->db->getConnection(), $sqlDocs);
        $depas = "";
        $secs = "";
        while ($row = odbc_fetch_array($resultDocs)) {
            $depas = $depas . "" . $row['CODDEP'] . ",";
            $secs = $secs . "" . $row['CODSEC'] . ",";
        }
        $depas = rtrim($depas, ",");
        $secs = rtrim($secs, ",");
        $arrayFinal['LENGTH'] = count($arrayFinal) + 1;
        $arrayFinal['DEPAS'] = $depas;
        $arrayFinal['SECS'] = $secs;
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayFinal];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function delete(string $nomdoc, string $urldoc, string $tipdoc): array
    {
        /*$sql = "DELETE FROM lbprddat/LO2281 WHERE NOMDOC='".$nomdoc."' AND URLDOC='".$urldoc."'";*/
        $sql = "UPDATE lbprddat/LO2281 SET ESTADO='I' WHERE NOMDOC='" . $nomdoc . "' AND URLDOC='" . $urldoc . "' AND TIPDOC='" . $tipdoc . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [1];
        //Eliminando autorización
        $sqlDel = "DELETE FROM lbprddat/LO2326 WHERE NOMDOC='" . $nomdoc . "' AND URLDOC='" . $urldoc . "'";
        $resultDel = odbc_exec($this->db->getConnection(), $sqlDel);
        $arrayResultDel = [1];


        //Inactivando registro del LO2296
        $sql2296 = "SELECT TIPDOC, CAM1, CAM2, CAM3, CAM4, CAM5, CAM6, CAM7, CAM8,CAM9, CAM10 FROM LBPRDDAT/LO2281 WHERE NOMDOC='" . $nomdoc . "' AND URLDOC='" . $urldoc . "'";
        $result2296 = odbc_exec($this->db->getConnection(), $sql2296);
        $params = [];
        $parametros = "";
        while ($row = odbc_fetch_array($result2296)) {
            $row['TIPDOC'] = utf8_encode(trim($row['TIPDOC']));
            $moduloAS = "";
            $sqlFind = "SELECT MODULO FROM LBPRDDAT/LO2295 WHERE TIPWEB='" . $row['TIPDOC'] . "'";
            $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
            while ($rowModulo = odbc_fetch_array($resultFind)) {
                $moduloAS = utf8_encode(trim($rowModulo['MODULO']));
            }
            $parametros .= $moduloAS . '/';
            if (!empty(trim($row['CAM1']))) {
                $row['CAM1'] = utf8_encode(trim($row['CAM1']));
                $parametros .= $row['CAM1'] . '/';
            }
            if (!empty(trim($row['CAM2']))) {
                $row['CAM2'] = utf8_encode(trim($row['CAM2']));
                $parametros .= $row['CAM2'] . '/';
            }
            if (!empty(trim($row['CAM3']))) {
                $row['CAM3'] = utf8_encode(trim($row['CAM3']));
                $parametros .= $row['CAM3'] . '/';
            }
            if (!empty(trim($row['CAM4']))) {
                $row['CAM4'] = utf8_encode(trim($row['CAM4']));
                $parametros .= str_pad($row['CAM4'], 6, "0", STR_PAD_LEFT) . '/';
            }
            if (!empty(trim($row['CAM5']))) {
                $row['CAM5'] = utf8_encode(trim($row['CAM5']));
                $parametros .= str_pad($row['CAM5'], 6, "0", STR_PAD_LEFT) . '/';
            }
            if (!empty(trim($row['CAM6']))) {
                $row['CAM6'] = utf8_encode(trim($row['CAM6']));
                $parametros .= $row['CAM6'] . '/';
            }
            if (!empty(trim($row['CAM7']))) {
                $row['CAM7'] = utf8_encode(trim($row['CAM7']));
                $parametros .= $row['CAM7'] . '/';
            }
            if (!empty(trim($row['CAM8']))) {
                $row['CAM8'] = utf8_encode(trim($row['CAM8']));
                $parametros .= $row['CAM8'] . '/';
            }
            if (!empty(trim($row['CAM9']))) {
                $row['CAM9'] = utf8_encode(trim($row['CAM9']));
                $parametros .= $row['CAM9'] . '/';
            }
            if (!empty(trim($row['CAM10']))) {
                $row['CAM10'] = utf8_encode(trim($row['CAM10']));
                $parametros .= $row['CAM10'] . '/';
            }
            array_push($params, $parametros);
            $parametros = "";
        }
        for ($p = 0; $p < count($params); $p++) {
            $correlativo = "";
            $sqlCorrel = "SELECT REFERE FROM LBPRDDAT/LO2296 WHERE TEXT LIKE
                        '" . $params[$p] . "%' AND ESTADO='S' ORDER BY REFERE DESC FETCH FIRST 1 ROWS ONLY";
            $resultCorrel = odbc_exec($this->db->getConnection(), $sqlCorrel);
            while ($row = odbc_fetch_array($resultCorrel)) {
                $correlativo = utf8_encode(trim($row['REFERE']));
            }
            $sqlDel2296 = "UPDATE LBPRDDAT/LO2296 SET ESTADO='I' WHERE REFERE='" . $correlativo . "'";
            if ($correlativo != "") {
                $resultDel2296 = odbc_exec($this->db->getConnection(), $sqlDel2296);
            }
        }

        /*
          $documentFolder = "C:/xampp/htdocs" . $urldoc;
             Eliminar archivo de carpeta
         if (file_exists($documentFolder)) {
                 if (unlink($documentFolder)) {
                     echo "Archivo eliminado exitosamente.";
                 } else {
                     echo "Error al intentar eliminar el archivo.";
                 }
             } else {
                 echo "El archivo no existe en la ruta especificada.";
             }
         */
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function authorize(string $nomdoc, string $urldoc, string $usuario, string $fecgra, $horgra): array
    {
        $sql = "INSERT INTO LBPRDDAT/LO2326 (NOMDOC, URLDOC, ESTADO, USUREV,
        FECGRA, HORGRA) VALUES('$nomdoc', '$urldoc', 'A', '$usuario', '$fecgra', '$horgra')";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [1];
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function isAuthorize(string $nomdoc, string $urldoc): array
    {
        $sql = "SELECT * FROM lbprddat/LO2326 WHERE NOMDOC='" . $nomdoc . "' AND URLDOC='" . $urldoc . "'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['NOMDOC'] = utf8_encode(trim($row['NOMDOC']));
            $row['URLDOC'] = utf8_encode(trim($row['URLDOC']));
            $row['ESTADO'] = utf8_encode(trim($row['ESTADO']));
            $row['USUREV'] = utf8_encode(trim($row['USUREV']));
            $row['FECGRA'] = utf8_encode(trim($row['FECGRA']));
            $row['HORGRA'] = utf8_encode(trim($row['HORGRA']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function deletefromas400(string $modulo, string $tipo, string $cia, string $prov, string $numdoc, string $tienda): array
    {

        $sqlFind = "SELECT * FROM LBPRDDAT/LO2282 WHERE TIPDOC='" . $tipo . "'";
        $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
        $arrayResultFind = [];
        $i = 0;
        $count = 0;
        while ($row = odbc_fetch_array($resultFind)) {
            if (!empty(trim($row['CAM1']))) {
                $row['CAM1'] = utf8_encode(trim($row['CAM1']));
                $count++;
            }
            if (!empty(trim($row['CAM2']))) {
                $row['CAM2'] = utf8_encode(trim($row['CAM2']));
                $count++;
            }
            if (!empty(trim($row['CAM3']))) {
                $row['CAM3'] = utf8_encode(trim($row['CAM3']));
                $count++;
            }
            if (!empty(trim($row['CAM4']))) {
                $row['CAM4'] = utf8_encode(trim($row['CAM4']));
                $count++;
            }
            if (!empty(trim($row['CAM5']))) {
                $row['CAM5'] = utf8_encode(trim($row['CAM5']));
                $count++;
            }
            if (!empty(trim($row['CAM6']))) {
                $row['CAM6'] = utf8_encode(trim($row['CAM6']));
                $count++;
            }
            if (!empty(trim($row['CAM7']))) {
                $row['CAM7'] = utf8_encode(trim($row['CAM7']));
                $count++;
            }
            if (!empty(trim($row['CAM8']))) {
                $row['CAM8'] = utf8_encode(trim($row['CAM8']));
                $count++;
            }
            if (!empty(trim($row['CAM9']))) {
                $row['CAM9'] = utf8_encode(trim($row['CAM9']));
                $count++;
            }
            if (!empty(trim($row['CAM10']))) {
                $row['CAM10'] = utf8_encode(trim($row['CAM10']));
                $count++;
            }
            for ($j = 0; $j < $count; $j++) {
                $filteredRow[$j] = $row['CAM' . ($j + 1) . ''];
            }
            $i++;
        }
        $validator = false;
        for ($i = 0; $i < count($filteredRow); $i++) {
            if (strtolower($filteredRow[$i]) == 'tienda') {
                $validator = true;
            }
        }
        if ($validator == false) {
            $sqlFind = "SELECT * FROM LBPRDDAT/LO2281  WHERE CAM1='" . $cia . "' AND CAM2='" . $prov . "' AND CAM4='" . $numdoc . "' AND TIPDOC='" . $tipo . "' AND ESTADO='A'";
            $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
            while ($row = odbc_fetch_array($resultFind)) {
                $boolFind = true;
            }
            if ($boolFind == true) {
                $sql = "UPDATE LBPRDDAT/LO2281 SET ESTADO='I' WHERE CAM1='" . $cia . "' AND CAM2='" . $prov . "' AND CAM4='" . $numdoc . "' AND TIPDOC='" . $tipo . "'";
                //Inactivando registro del LO2296
            }
        } else {
            $sqlFind = "SELECT * FROM LBPRDDAT/LO2281  WHERE CAM1='" . $cia . "'AND CAM2='" . $tienda . "' AND CAM3='" . $prov . "' AND CAM5='" . $numdoc . "' AND TIPDOC='" . $tipo . "' AND ESTADO='A'";
            $resultFind = odbc_exec($this->db->getConnection(), $sqlFind);
            while ($row = odbc_fetch_array($resultFind)) {
                $boolFind = true;
            }
            if ($boolFind == true) {
                $sql = "UPDATE LBPRDDAT/LO2281 SET ESTADO='I'  WHERE CAM1='" . $cia . "'AND CAM2='" . $tienda . "' AND CAM3='" . $prov . "' AND CAM5='" . $numdoc . "' AND TIPDOC='" . $tipo . "' AND ESTADO='A'";
                //Inactivando registro del LO2296
            }
        }
        if ($boolFind == true) {
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [1];
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "sql" => $sql, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "El archivo no fue encontrado"];
        }

    }
    private function findArea(string $anoing, string $numemp): array
    {
        $sql = "SELECT MAEC01,MAEC02 FROM LBPRDDAT/MAEAR6 WHERE MAEAOI=" . $anoing . " AND MAENUM=" . $numemp . "";
        $resultDepa = odbc_exec($this->db->getConnection(), $sql);
        $responseDepa = [];
        $i = 0;
        $boolValidator = false;
        while ($row = odbc_fetch_array($resultDepa)) {
            $boolValidator = true;
            $responseDepa[$i] = $row;
            $i++;
        }
        if ($boolValidator == false) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
        $depa = $responseDepa[0]['MAEC01'];
        $seccion = $responseDepa[0]['MAEC02'];

        $sql = " SELECT SECDEP,SECCOD,SECDES FROM LBPRDDAT/SECARC WHERE SECDEP=" . $depa . " and SECCOD=" . $seccion . "";
        $resultDes = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        while ($row = odbc_fetch_array($resultDes)) {
            $arrayResult['SECDEP'] = trim($row['SECDEP']);
            $arrayResult['SECCOD'] = trim($row['SECCOD']);
            $arrayResult['SECDES'] = trim($row['SECDES']);
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    private function findDepa(string $coddep, string $codsec): array
    {
        $sql = "SELECT SECDEP, SECCOD, SECDES FROM LBPRDDAT/SECARC
        WHERE SECDEP=" . $coddep . " AND SECCOD=" . $codsec . "";
        $resultDepa = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        $arrayResult = [];
        while ($row = odbc_fetch_array($resultDepa)) {
            $arrayResult['SECDEP'] = trim($row['SECDEP']);
            $arrayResult['SECCOD'] = trim($row['SECCOD']);
            $arrayResult['SECDES'] = trim($row['SECDES']);
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
    public function getFactura(string $CAM1, string $CAM2): array
    {
        $sql = "SELECT NUMFAC FROM LBPRDDAT/LO2399 WHERE NUMORD='" . $CAM2 . "' and IDFACT='" . $CAM1 . "' FETCH FIRST 1 ROWS ONLY";
        $resultDepa = odbc_exec($this->db->getConnection(), $sql);
        $correlativo = "";
        while ($row = odbc_fetch_array($resultDepa)) {
            $correlativo = trim($row['NUMFAC']);
        }
        if (strlen($correlativo) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $correlativo];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
        }
    }
}


?>