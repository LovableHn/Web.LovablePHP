<?php

class UsersController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(
        string $request,
        string $codusu,
        string $contra,
        string $nomusu,
        string $anoing,
        string $numemp,
        string $cia,
        string $nivel,
        string $prov1,
        string $prov2,
        string $peresp
    ): void {
        switch ($request) {
            case "GET":
                echo json_encode($this->getUsers());
                break;
            case "GETAsync":
                echo json_encode($this->getUsersAsync());
                break;
            case "FIND":
                echo json_encode($this->findUsers($codusu));
                break;
            case "CREATE":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->createUser($data));
                break;
            case "DELETE":
                echo json_encode($this->delUser($codusu));
                break;
            case "EDIT":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->editUser($data));
                break;
            case 'ListAgrup':
                echo json_encode($this->listAgrup());
                break;
            case 'FindAgrupP':
                echo json_encode($this->findAgrupP($codusu));
                break;
            case 'FindAgrupT':
                echo json_encode($this->findAgrupT($codusu));
                break;
            case 'FindTbyAgrup':
                echo json_encode($this->findTbyAgrup($codusu, $cia));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    private function getUsers(): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2207";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODUSU'] = utf8_encode(trim($row['CODUSU']));
            $row['NOMUSU'] = utf8_encode(trim($row['NOMUSU']));
            $row['CONTRA'] = utf8_encode(trim($row['CONTRA']));
            $row['IDENTI'] = utf8_encode(trim($row['IDENTI']));
            $row['ANOING'] = utf8_encode(trim($row['ANOING']));
            $row['NUMEMP'] = utf8_encode(trim($row['NUMEMP']));
            $row['PERESP'] = utf8_encode(trim($row['PERESP']));
            $row['PROVE1'] = utf8_encode(trim($row['PROVE1']));
            $row['PROVE2'] = utf8_encode(trim($row['PROVE2']));
            $row['PERCXP'] = utf8_encode(trim($row['PERCXP']));
            $row['PERFAC'] = utf8_encode(trim($row['PERFAC']));
            array_push($arrayResult, array("CODUSU" => $row['CODUSU'], "NOMUSU" => $row['NOMUSU'], "CONTRA" => $row['CONTRA'], "IDENTI" => $row['IDENTI'], "NIVEL" => $row['NIVEL'], "ANOING" => $row['ANOING'], "NUMEMP" => $row['NUMEMP'], "PERESP" => $row['PERESP'], "PROVE1" => $row['PROVE1'], "PROVE2" => $row['PROVE2'], "PERCXP" => $row['PERCXP'], "PERFAC" => $row['PERFAC']));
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
    private function getUsersAsync(): array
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
        $pageSize = $length;
        $offset = ($currentPage - 1) * $pageSize;
        $limit = $pageSize;
        $columns = $_REQUEST['columns'];
        $where = "";
        foreach ($columns as $index => $column) {
            $searchValue = $column['search']['value'];
            if (!empty($searchValue)) {
                switch ($index) {
                    case 0:
                        $where .= "WHERE CODUSU LIKE '%" . strtoupper($searchValue) . "%' ";
                        break;
                    case 1:
                        $where .= " WHERE NOMUSU LIKE '%" . $searchValue . "%' ";
                        break;
                }
            }
        }
        $sql = "SELECT ROWNUM,CODUSU,NOMUSU,TOTALROWS FROM(SELECT ROW_NUMBER() OVER (ORDER BY CODUSU) AS RowNum,
                CODUSU,NOMUSU,COUNT(*) OVER() AS TOTALROWS FROM LBPRDDAT/LO2207 $where) AS T
                WHERE ROWNUM BETWEEN $offset + 1 AND $offset + $limit";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $data = array();
        $recordTotal = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODUSU'] = utf8_encode(trim($row['CODUSU']));
            $row['NOMUSU'] = utf8_encode(trim($row['NOMUSU']));
            $data[] = $row;
            $recordTotal = $row['TOTALROWS'];
        }
        $results = array(
            "search" => $where,
            "SQL" => $sql,
            "draw" => $draw,
            "recordsTotal" => $recordTotal,
            "recordsFiltered" => $recordTotal,
            "data" => $data
        );
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return $results;
    }
    private function findUsers($codusu): array
    {
        //PROGRAMAS
        $sqlP = "SELECT PROGRA FROM LBPRDDAT/LO2318 WHERE USUARI = '$codusu'";
        $result = odbc_exec($this->db->getConnection(), $sqlP);
        $programasA = [];
        while ($row = odbc_fetch_array($result)) {
            $row['PROGRA'] = utf8_encode(trim($row['PROGRA']));
            array_push($programasA, $row['PROGRA']);
        }
        //AREAS ASIGNADAS
        $sqlA = "SELECT CODSEC,CODDEP FROM LBPRDDAT/LO2323 WHERE USUREV = '$codusu'";
        $result = odbc_exec($this->db->getConnection(), $sqlA);
        $areasA = [];
        while ($row = odbc_fetch_array($result)) {
            $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
            $row['CODDEP'] = utf8_encode(trim($row['CODDEP']));
            array_push($areasA, $row['CODSEC'] . "-" . $row['CODDEP']);
        }
        //TIPOS DE DOCUMENTOS
        $sqlT = "SELECT TIPDOC FROM LBPRDDAT/LO2324 WHERE USUREV = '$codusu'";
        $result = odbc_exec($this->db->getConnection(), $sqlT);
        $tiposA = [];
        while ($row = odbc_fetch_array($result)) {
            $row['TIPDOC'] = utf8_encode(trim($row['TIPDOC']));
            array_push($tiposA, $row['TIPDOC']);
        }

        //AGRUPACIONES ASIGNADAS
        $sqlAGRUPA = "SELECT CODIGO FROM LBPRDDAT/LO2334 WHERE USUARI = '$codusu'";
        $result = odbc_exec($this->db->getConnection(), $sqlAGRUPA);
        $AGRUPAS = [];
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            array_push($AGRUPAS, $row['CODIGO']);
        }
        //COMPAÑIAS ASIGNADAS
        $sqlCIAS = "SELECT CODCIA FROM LBPRDDAT/LO2335 WHERE USUARI = '$codusu'";
        $result = odbc_exec($this->db->getConnection(), $sqlCIAS);
        $CIAS = [];
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = str_pad(utf8_encode(trim($row['CODCIA'])), 2, "0", STR_PAD_LEFT);
            array_push($CIAS, $row['CODCIA']);
        }
        $permisos = [];
        $sql = "SELECT * FROM LBPRDDAT/LO2207 WHERE CODUSU = '$codusu' FETCH FIRST 1 ROWS ONLY";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        while ($row = odbc_fetch_array($result)) {
            $row['CODCIA'] = utf8_encode(trim($row['CODCIA']));
            $row['CODUSU'] = utf8_encode(trim($row['CODUSU']));
            $row['NOMUSU'] = utf8_encode(trim($row['NOMUSU']));
            $row['CONTRA'] = utf8_encode(trim($row['CONTRA']));
            $row['IDENTI'] = utf8_encode(trim($row['IDENTI']));
            $row['ANOING'] = utf8_encode(trim($row['ANOING']));
            $row['NUMEMP'] = utf8_encode(trim($row['NUMEMP']));
            $row['PERESP'] = utf8_encode(trim($row['PERESP']));
            if ($row['PERESP'] == 'S') {
                $sqlP = "SELECT ACCION FROM LBPRDDAT/LO2325 WHERE USUREV = '$codusu'";
                $resultP = odbc_exec($this->db->getConnection(), $sqlP);
                while ($rowP = odbc_fetch_array($resultP)) {
                    $rowP['ACCION'] = utf8_encode(trim($rowP['ACCION']));
                    array_push($permisos, $rowP['ACCION']);
                }
                $row['PERESP'] = $permisos;
            }
            $row['PROVE1'] = utf8_encode(trim($row['PROVE1']));
            $row['PROVE2'] = utf8_encode(trim($row['PROVE2']));
            $row['PERCAS'] = utf8_encode(trim($row['PERCAS']));
            $row['PERCIN'] = utf8_encode(trim($row['PERCIN']));
            $row['PERCXP'] = utf8_encode(trim($row['PERCXP']));
            $row['PERFAC'] = utf8_encode(trim($row['PERFAC']));
            array_push($arrayResult, array("CODCIA" => $row['CODCIA'], "CODUSU" => $row['CODUSU'], "NOMUSU" => $row['NOMUSU'], "CONTRA" => $row['CONTRA'], "IDENTI" => $row['IDENTI'], "NIVEL" => $row['NIVEL'], "ANOING" => $row['ANOING'], "NUMEMP" => $row['NUMEMP'], "PERESP" => $row['PERESP'], "PROVE1" => $row['PROVE1'], "PROVE2" => $row['PROVE2'], "PROGRAMAS" => $programasA, "AREAS" => $areasA, "TIPOSDOC" => $tiposA, "AGRUPA" => $AGRUPAS, "CIAS" => $CIAS, "PERCXP" => $row['PERCXP'], "PERCAS" => $row['PERCAS'], "PERCIN" => $row['PERCIN'], "PERFAC" => $row['PERFAC']));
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
    private function createUser(array $data): array
    {
        $codusu = utf8_decode($data['CODUSU']);
        $sql = "SELECT CODUSU FROM LBPRDDAT/LO2207 WHERE CODUSU='$codusu'";
        $resultVal = odbc_exec($this->db->getConnection(), $sql);
        $validation = 0;
        while ($row = odbc_fetch_array($resultVal)) {
            $validation = 1;
        }
        if ($validation == 0) {
            $contra = $data['CONTRA'];
            $nomusu = $data['NOMUSU'];
            $anoing = $data['ANOING'];
            $numemp = $data['NUMEMP'];
            $cia = $data['CIA'];
            $nivel = $data['NIVEL'];
            $prov1 = $data['PROV1'];
            $prov2 = $data['PROV2'];
            $peresp = $data['PERESP'];
            $percxp = $data['PERCXP'];
            $perfac = $data['PERFAC'];
            $percas = $data['PERCAS'];
            $percin = $data['PERCIN'];
            $programas = $data['PROGRAMAS'];
            $usugra = $data['USUGRA'];
            $fecgra = $data['FECGRA'];

            $permiso = "";
            if ($peresp[0] != 'N') {
                $permiso = "S";
            } else {
                $permiso = "N";
            }
            //GUARDA USUARIO EN LO2207
            $sql = "INSERT INTO LBPRDDAT/LO2207 (CODCIA, CODUSU, CONTRA, NOMUSU,IDENTI, NIVEL, ANOING, NUMEMP, PERESP, PROVE1, PROVE2, PERCXP,PERCAS,PERCIN,PERFAC)
                    VALUES($cia,'$codusu','$contra', '$nomusu','.', $nivel, $anoing, $numemp, '$permiso', $prov1, $prov2, '$percxp','$percas','$percin','$perfac')";
            $result = odbc_exec($this->db->getConnection(), $sql);
            for ($i = 0; $i < count($programas); $i++) {
                $sqlAsignado = "INSERT INTO LBPRDDAT/LO2318 (USUARI, PROGRA, ESTADO)
                        VALUES('$codusu','$programas[$i]', '1')";
                $result = odbc_exec($this->db->getConnection(), $sqlAsignado);
            }
            //GUARDA LAS AREAS EN LO2323
            $areas = $data['AREAS'];
            if ($areas[0] != 0) {
                for ($i = 0; $i < count($areas); $i++) {
                    $codigo = explode("-", $areas[$i]);
                    $sqlAsignado = "INSERT INTO LBPRDDAT/LO2323 (USUREV, CODSEC, CODDEP)
                         VALUES('$codusu','" . $codigo[0] . "','" . $codigo[1] . "')";
                    $resultA = odbc_exec($this->db->getConnection(), $sqlAsignado);
                }
            }

            //GUARDA LOS TIPOS DE DOCUMENTO LO2324
            $tipos = $data['TIPOSDOC'];
            for ($i = 0; $i < count($tipos); $i++) {
                $sqlAsignado = "INSERT INTO LBPRDDAT/LO2324 (USUREV, TIPDOC)
                     VALUES('$codusu','" . $tipos[$i] . "')";
                $resultA = odbc_exec($this->db->getConnection(), $sqlAsignado);
            }
            //GUARDA LOS PERMISOS EN LO2325
            for ($i = 0; $i < count($peresp); $i++) {
                if ($peresp[$i] != 'N') {
                    $codigo = explode("-", $peresp[$i]);
                    $sqlAsignado = "INSERT INTO LBPRDDAT/LO2325 (USUREV, ACCION)
                                        VALUES('$codusu','" . $codigo[1] . "')";
                    $resultA = odbc_exec($this->db->getConnection(), $sqlAsignado);
                }
            }
            //GUARDA LAS AGRUPACIONES EN LO2334
            $agrupa = $data['AGRUPA'];
            if (count($agrupa) != 0) {
                for ($i = 0; $i < count($agrupa); $i++) {
                    $sqlAsignado = "INSERT INTO LBPRDDAT/LO2334 (USUARI, CODIGO)
                         VALUES('$codusu'," . $agrupa[$i] . ")";
                    $resultA = odbc_exec($this->db->getConnection(), $sqlAsignado);
                }
            }
            //GUARDA LAS COMPAÑIAS EN LO2335
            $cias = $data['CIAS'];
            if (count($cias) != 0) {
                for ($i = 0; $i < count($cias); $i++) {
                    $sqlAsignado = "INSERT INTO LBPRDDAT/LO2335 (USUARI, CODCIA)
                      VALUES('$codusu'," . $cias[$i] . ")";
                    $resultA = odbc_exec($this->db->getConnection(), $sqlAsignado);
                }
            }
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => "Usuario creado correctamente..."];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "message" => "Error de consulta. El usuario ya existe..."];
        }
    }
    private function editUser(array $data): array
    {
        $codusu = utf8_decode($data['CODUSU']);
        $contra = $data['CONTRA'];
        $nomusu = $data['NOMUSU'];
        $anoing = $data['ANOING'];
        $numemp = $data['NUMEMP'];
        $cia = $data['CIA'];
        $nivel = $data['NIVEL'];
        $prov1 = $data['PROV1'];
        $prov2 = $data['PROV2'];
        $peresp = $data['PERESP'];
        $permiso = "";
        if ($peresp[0] != 'N') {
            $permiso = "S";
        } else {
            $permiso = "N";
        }
        $percxp = $data['PERCXP'];
        $perfac = $data['PERFAC'];
        $percas = $data['PERCAS'];
        $percin = $data['PERCIN'];
        $programas = $data['PROGRAMAS'];
        $usugra = $data['USUGRA'];
        $fecgra = $data['FECGRA'];
        //ACTUALIZA EMPLEADO
        $sql = "UPDATE LBPRDDAT/LO2207 SET
                CODCIA = $cia,
                CONTRA = '$contra',
                NOMUSU = '$nomusu',
                NIVEL = $nivel,
                ANOING = $anoing,
                NUMEMP = $numemp,
                PERESP = '$permiso',
                PROVE1 = $prov1,
                PROVE2 = $prov2,
                PERCXP = '$percxp',
                PERFAC = '$perfac',
                PERCAS = '$percas',
                PERCIN = '$percin'
            WHERE  CODUSU = '$codusu'";
        //ACTUALIZA PROGRAMAS
        $result = odbc_exec($this->db->getConnection(), $sql);
        $sqlEliminando = "DELETE FROM LBPRDDAT/LO2318 WHERE USUARI = '$codusu'";
        $result = odbc_exec($this->db->getConnection(), $sqlEliminando);
        for ($i = 0; $i < count($programas); $i++) {
            $sqlAsignado = "INSERT INTO LBPRDDAT/LO2318 (USUARI, PROGRA, ESTADO)
                        VALUES('$codusu','$programas[$i]', '1')";
            $result = odbc_exec($this->db->getConnection(), $sqlAsignado);
        }
        //ACTUALIZA AREAS
        $areas = $data['AREAS'];
        $sqlEliminando = "DELETE FROM LBPRDDAT/LO2323 WHERE USUREV = '$codusu'";
        $resultA = odbc_exec($this->db->getConnection(), $sqlEliminando);
        for ($i = 0; $i < count($areas); $i++) {
            $codigo = explode("-", $areas[$i]);
            $sqlAsignado = "INSERT INTO LBPRDDAT/LO2323 (USUREV, CODSEC, CODDEP)
                        VALUES('$codusu','" . $codigo[0] . "','" . $codigo[1] . "')";
            $resultA = odbc_exec($this->db->getConnection(), $sqlAsignado);
        }
        //ACTUALIZA TIPOS DE DOCUMENTO
        $tipos = $data['TIPOSDOC'];
        $sqlEliminando = "DELETE FROM LBPRDDAT/LO2324 WHERE USUREV = '$codusu'";
        $resultA = odbc_exec($this->db->getConnection(), $sqlEliminando);
        for ($i = 0; $i < count($tipos); $i++) {
            $sqlAsignado = "INSERT INTO LBPRDDAT/LO2324 (USUREV, TIPDOC)
                        VALUES('$codusu','" . $tipos[$i] . "')";
            $resultA = odbc_exec($this->db->getConnection(), $sqlAsignado);
        }
        //ACTUALIZA PERMISOS
        $sqlEliminando = "DELETE FROM LBPRDDAT/LO2325 WHERE USUREV = '$codusu'";
        $resultA = odbc_exec($this->db->getConnection(), $sqlEliminando);
        for ($i = 0; $i < count($peresp); $i++) {
            if ($peresp[$i] != 'N') {
                $codigo = explode("-", $peresp[$i]);
                $sqlAsignado = "INSERT INTO LBPRDDAT/LO2325 (USUREV, ACCION)
                                    VALUES('$codusu','" . $codigo[1] . "')";
                $resultA = odbc_exec($this->db->getConnection(), $sqlAsignado);
            }
        }
        //ACTUALIZA AGRUPACIONES EN LO2334
        $agrupa = $data['AGRUPA'];
        $sqlEliminando = "DELETE FROM LBPRDDAT/LO2334 WHERE USUARI = '$codusu'";
        $resultA = odbc_exec($this->db->getConnection(), $sqlEliminando);
        if (count($agrupa) != 0) {
            for ($i = 0; $i < count($agrupa); $i++) {
                $sqlAsignado = "INSERT INTO LBPRDDAT/LO2334 (USUARI, CODIGO)
                        VALUES('$codusu'," . $agrupa[$i] . ")";
                $resultA = odbc_exec($this->db->getConnection(), $sqlAsignado);
            }
        }
        //ACTUALIZA COMPAÑIAS EN LO2335
        $cias = $data['CIAS'];
        $sqlEliminando = "DELETE FROM LBPRDDAT/LO2335 WHERE USUARI = '$codusu'";
        $resultA = odbc_exec($this->db->getConnection(), $sqlEliminando);
        if (count($cias) != 0) {
            for ($i = 0; $i < count($cias); $i++) {
                $sqlAsignado = "INSERT INTO LBPRDDAT/LO2335 (USUARI, CODCIA)
                        VALUES('$codusu'," . $cias[$i] . ")";
                $resultA = odbc_exec($this->db->getConnection(), $sqlAsignado);
            }
        }
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "data" => "Usuario creado correctamente..."];

    }
    private function delUser($codusu): array
    {
        //ELIMINA USUARIO
        $sql = "DELETE FROM LBPRDDAT/LO2207 WHERE CODUSU = '$codusu'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        //ELIMINA PROGRAMAS
        $sql = "DELETE FROM LBPRDDAT/LO2318 WHERE USUARI = '$codusu'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        //ELIMINA AREAS
        $sqlEliminando = "DELETE FROM LBPRDDAT/LO2323 WHERE USUREV = '$codusu'";
        $resultA = odbc_exec($this->db->getConnection(), $sqlEliminando);
        //ELIMINA PERMISOS
        $sqlEliminando = "DELETE FROM LBPRDDAT/LO2325 WHERE USUREV = '$codusu'";
        $resultA = odbc_exec($this->db->getConnection(), $sqlEliminando);
        //ELIMINA TIPOS DOCUMENTOS
        $sqlEliminando = "DELETE FROM LBPRDDAT/LO2324 WHERE USUREV = '$codusu'";
        $resultA = odbc_exec($this->db->getConnection(), $sqlEliminando);
        //ELIMINA AGRUPACIONES
        $sqlEliminando = "DELETE FROM LBPRDDAT/LO2334 WHERE USUARI = '$codusu'";
        $resultA = odbc_exec($this->db->getConnection(), $sqlEliminando);
        //ELIMINA CIAS
        $sqlEliminando = "DELETE FROM LBPRDDAT/LO2335 WHERE USUARI = '$codusu'";
        $resultA = odbc_exec($this->db->getConnection(), $sqlEliminando);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "data" => "Usuario eliminado correctamente..."];
    }
    private function listAgrup(): array
    {
        $sql = "SELECT CODIGO, DESCRI FROM LBPRDDAT/LO0702 ORDER BY CODIGO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            $row['DESCRI'] = utf8_encode(trim($row['DESCRI']));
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
    private function findAgrupP($codusu): array
    {
        $sql = "SELECT T1.USUARI, T1.CODIGO,T2.DESCRI FROM LBPRDDAT/LO2334 AS T1
        INNER JOIN LBPRDDAT/LO0702 AS T2 ON T1.CODIGO=T2.CODIGO
        WHERE T1.USUARI='$codusu' AND T2.CODIGO IN(10,11,12,13,15,16) ORDER BY T1.CODIGO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['USUARI'] = utf8_encode(trim($row['USUARI']));
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            $row['DESCRI'] = strtolower(utf8_encode(trim($row['DESCRI'])));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult, "acceso" => "1"];
        } else {
            $sql = "SELECT CODIGO,DESCRI FROM LBPRDDAT/LO0702
                    WHERE  CODIGO IN(10,11,12,13,15,16)";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['USUARI'] = strtoupper($codusu);
                $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
                $row['DESCRI'] = strtolower(utf8_encode(trim($row['DESCRI'])));
                $arrayResult[$i] = $row;
                $i++;
            }
            if (count($arrayResult) != 0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 200, "data" => $arrayResult, "acceso" => "0"];
            } else {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
            }
        }
    }
    private function findAgrupT($codusu): array
    {
        $sql = "SELECT T3.CODCIA AS COMCOD,T4.CODSEC,T5.NOMCIA AS COMDES FROM LBPRDDAT/LO2334 AS T1
        INNER JOIN LBPRDDAT/LO0702 AS T2 ON T1.CODIGO=T2.CODIGO
        INNER JOIN LBPRDDAT/LO0703 AS T3 ON T2.CODIGO=T3.CODIGO
        INNER JOIN LBPRDDAT/LO0686 AS T4 ON T3.CODCIA=T4.CODCIA
        INNER JOIN LBPRDDAT/LO0705 AS T5 ON T3.CODCIA=T5.CODCIA
        INNER JOIN LBPRDDAT/GRUAR8 AS T6 ON T3.CODCIA=T6.GRUC01
        WHERE T1.USUARI='$codusu' AND T2.CODIGO NOT IN(10,11,12,13,14,15,16) AND T6.GRUC02=1
        GROUP BY T3.CODCIA,T4.CODSEC,T5.NOMCIA
        ORDER BY T4.CODSEC";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
            $row['COMCOD'] = utf8_encode(trim($row['COMCOD']));
            $row['COMDES'] = utf8_encode(trim($row['COMDES']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult, "acceso" => "1"];
        } else {
            $sql = "SELECT T2.CODSEC,LO0705.CODCIA COMCOD, LO0705.NOMCIA COMDES
            FROM LBPRDDAT/LO0705
            INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = LO0705.CODCIA
            ORDER BY T2.CODSEC";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['COMCOD'] = utf8_encode(trim($row['COMCOD']));
                $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
                $row['COMDES'] = utf8_encode(trim($row['COMDES']));
                $arrayResult[$i] = $row;
                $i++;
            }
            if (count($arrayResult) != 0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 200, "data" => $arrayResult, "acceso" => "0"];
            } else {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
            }
        }
    }
    private function findTbyAgrup($codusu, $codigo): array
    {
        $sql = "SELECT T3.CODCIA AS COMCOD,T4.CODSEC,T5.NOMCIA AS COMDES FROM LBPRDDAT/LO2334 AS T1
        INNER JOIN LBPRDDAT/LO0702 AS T2 ON T1.CODIGO=T2.CODIGO
        INNER JOIN LBPRDDAT/LO0703 AS T3 ON T2.CODIGO=T3.CODIGO
        INNER JOIN LBPRDDAT/LO0686 AS T4 ON T3.CODCIA=T4.CODCIA
        INNER JOIN LBPRDDAT/LO0705 AS T5 ON T3.CODCIA=T5.CODCIA
        INNER JOIN LBPRDDAT/GRUAR8 AS T6 ON T3.CODCIA=T6.GRUC01
        WHERE T1.USUARI='$codusu' AND T2.CODIGO='$codigo' AND T6.GRUC02=1
        GROUP BY T3.CODCIA,T4.CODSEC,T5.NOMCIA
        ORDER BY T4.CODSEC";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
            $row['COMCOD'] = utf8_encode(trim($row['COMCOD']));
            $row['COMDES'] = utf8_encode(trim($row['COMDES']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "data" => $arrayResult, "acceso" => "1"];
        } else {
            $sql = "SELECT T2.CODSEC,LO0705.CODCIA COMCOD, LO0705.NOMCIA COMDES
            FROM LBPRDDAT/LO0705
            INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = LO0705.CODCIA
            ORDER BY T2.CODSEC";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            while ($row = odbc_fetch_array($result)) {
                $row['COMCOD'] = utf8_encode(trim($row['COMCOD']));
                $row['CODSEC'] = utf8_encode(trim($row['CODSEC']));
                $row['COMDES'] = utf8_encode(trim($row['COMDES']));
                $arrayResult[$i] = $row;
                $i++;
            }
            if (count($arrayResult) != 0) {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 200, "data" => $arrayResult, "acceso" => "0"];
            } else {
                header("Access-Control-Allow-Origin: *");
                header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
                return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados..."];
            }
        }
    }
}

?>