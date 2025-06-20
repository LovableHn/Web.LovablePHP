<?php

class OpcionesController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }
    public function processRequest(string $request, string $code, string $descrp, string $estado, string $modulo, string $opcion, string $code2, string $abrv): void
    {
        switch ($request) {
            //DROPDOWNS
            case "ListMod":
                echo json_encode($this->listModDropdown());
                break;
            case "ListOpc":
                echo json_encode($this->listOpcDropdown($modulo));
                break;
            case "ListPrg":
                echo json_encode($this->listPrgDropdown($modulo, $opcion));
                break;
            //MODULOS
            case "Mod":
                echo json_encode($this->listMod());
                break;
            case "createMod":
                echo json_encode($this->createMod($descrp, $abrv));
                break;
            case "changeMod":
                echo json_encode($this->changeMod($code, $estado));
                break;
            case "deleteMod":
                echo json_encode($this->deleteMod($code));
                break;
            case "findMod":
                echo json_encode($this->findMod($code));
                break;
            case "EditMod":
                echo json_encode($this->editMod($code, $descrp));
                break;
            //OPCIONES
            case "Opc":
                echo json_encode($this->listOpc());
                break;
            case "createOpc":
                echo json_encode($this->createOpc($modulo, $descrp));
                break;
            case "changeOpc":
                echo json_encode($this->changeOpc($code, $estado));
                break;
            case "deleteOpc":
                echo json_encode($this->deleteOpc($code));
                break;
            case "findOpcion":
                echo json_encode($this->findOpcion($code));
                break;
            case "EditOpc":
                echo json_encode($this->editOpcion($code, $modulo, $descrp));
                break;
            //PROGRAMAS
            case "Prg":
                echo json_encode($this->listPrg($modulo, $opcion));
                break;
            case "createPrg":
                echo json_encode($this->createPrg($modulo, $opcion, $code, $descrp, $abrv));
                break;
            case "changePrg":
                echo json_encode($this->changePrg($code, $estado));
                break;
            case "deletePrg":
                echo json_encode($this->deletePrg($code));
                break;
            case "findPrg":
                echo json_encode($this->findPrg($code));
                break;
            case "EditPrg":
                echo json_encode($this->editPrg($modulo, $opcion, $code, $descrp, $code2));
                break;
            //OPCIONES DEL MENU
            case "LayoutM":
                echo json_encode($this->layoutModulos($code));
                break;
            case "LayoutSCount":
                echo json_encode($this->layoutSCount($code));
                break;
            case "LayoutS":
                echo json_encode($this->layoutS());
                break;
            case "LayoutP":
                echo json_encode($this->layoutProgramas($code));
                break;
            case "FindUsua":
                echo json_encode($this->findUsua($code));
                break;
            case "AsignarUsua":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->AsigUsua($data));
                break;
            case "DelAsigUsua":
                echo json_encode($this->delAsigUsua($modulo, $code));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    //OPCIONES DEL MENU
    private function layoutModulos($usuario): array
    {
        $sql = "SELECT T1.CODIGO,T1.DESCRP AS APLDES,T1.ABRMOD AS DETC91, T2.COUNT
              FROM LBPRDDAT/LO2315 AS T1
              INNER JOIN (SELECT MODULO,COUNT(*) AS COUNT FROM LBPRDDAT/LO2316 AS T1
              INNER JOIN (SELECT OPCION FROM LBPRDDAT/LO2317 WHERE CODIGO
              IN(SELECT PROGRA FROM LBPRDDAT/LO2318 WHERE USUARI='" . $usuario . "' AND ESTADO=1)
              AND ESTADO=1 AND ESTMOD=1 AND ESTOPC=1) AS T2
              ON T1.ESTMOD=1 AND T1.ESTADO=1 AND T1.CODIGO=T2.OPCION
              GROUP BY MODULO) AS T2
              ON T1.ESTADO=1 AND T1.CODIGO=T2.MODULO
              ORDER BY T1.DESCRP";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = rtrim(utf8_encode($row['CODIGO']));
            $row['APLDES'] = rtrim(utf8_encode($row['APLDES']));
            $row['DETC91'] = rtrim(utf8_encode($row['DETC91']));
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
    private function layoutSCount($usuario): array
    {
        $sql = "SELECT T2.ABRMOD AS DETC91,T1.OPCION AS CATSEC,COUNT(*) AS COUNT
           FROM(SELECT MODULO,OPCION,CODIGO,DESCRP FROM LBPRDDAT/LO2317 WHERE CODIGO
           IN(SELECT PROGRA FROM LBPRDDAT/LO2318 WHERE USUARI='" . $usuario . "' AND ESTADO=1)
           AND ESTADO=1 AND ESTMOD=1 AND ESTOPC=1) AS T1
           INNER JOIN LBPRDDAT/LO2315 AS T2 ON T2.ESTADO=1 AND T1.MODULO=T2.CODIGO
           GROUP BY T2.ABRMOD,T1.OPCION";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['DETC91'] = utf8_encode(trim($row['DETC91']));
            $row['CATSEC'] = utf8_encode(trim($row['CATSEC']));
            $sqlPrg = "SELECT CODIGO FROM LBPRDDAT/LO2317 WHERE OPCION='" . $row['CATSEC'] . "' AND ESTADO=1 AND ESTMOD=1 AND ESTOPC=1";
            $resultPrg = odbc_exec($this->db->getConnection(), $sqlPrg);
            $arrayPrg = [];
            while ($rowPrg = odbc_fetch_array($resultPrg)) {
                $rowPrg['CODIGO'] = utf8_encode(trim($rowPrg['CODIGO']));
                array_push($arrayPrg, $rowPrg['CODIGO']);
            }
            $row['PROGRAMAS'] = $arrayPrg;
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
    private function layoutS(): array
    {
        $sql = "SELECT CODIGO AS CATSE1, DESCRP AS CATDES
           FROM LBPRDDAT/LO2316 WHERE ESTADO=1 AND ESTMOD=1
           ORDER BY DESCRP";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CATSE1'] = rtrim(utf8_encode($row['CATSE1']));
            $row['CATDES'] = rtrim(utf8_encode($row['CATDES']));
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
    private function layoutProgramas($usuario): array
    {
        $sql = "SELECT T2.ABRMOD AS DETC91,T1.OPCION AS CATSEC,T1.CODIGO AS CATNOM,T1.DESCRP AS CATDE1
           FROM(SELECT MODULO,OPCION,CODIGO,DESCRP FROM LBPRDDAT/LO2317 WHERE CODIGO
           IN(SELECT PROGRA FROM LBPRDDAT/LO2318 WHERE USUARI='" . $usuario . "' AND ESTADO=1)
           AND ESTADO=1 AND ESTMOD=1 AND ESTOPC=1) AS T1
           INNER JOIN LBPRDDAT/LO2315 AS T2 ON T2.ESTADO=1 AND T1.MODULO=T2.CODIGO
           ORDER BY T2.ABRMOD,T1.OPCION,T1.CODIGO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['DETC91'] = utf8_encode(trim($row['DETC91']));
            $row['CATSEC'] = utf8_encode(trim($row['CATSEC']));
            $row['CATNOM'] = utf8_encode(trim($row['CATNOM']));
            $row['CATDE1'] = utf8_encode(trim($row['CATDE1']));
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
    private function findUsua($code): array
    {
        $sql = "select USUARI from lbprddat/lo2318 WHERE PROGRA='$code' AND ESTADO=1";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['USUARI'] = utf8_encode(trim($row['USUARI']));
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
    //DROPDOWNS
    private function listModDropdown(): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2315 WHERE ESTADO=1";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
            $row['ABRMOD'] = utf8_encode(trim($row['ABRMOD']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...", "data" => []];
        }
    }
    private function listOpcDropdown(string $modulo): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2316  WHERE ESTMOD=1 AND ESTADO=1 AND MODULO=" . $modulo . " ORDER BY MODULO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            $row['MODULO'] = utf8_encode(trim($row['MODULO']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...", "data" => []];
        }
    }
    private function listPrgDropdown(string $modulo, string $opcion): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2317  WHERE ESTMOD=1 AND ESTOPC=1 AND ESTADO=1
                    AND MODULO=" . $modulo . " AND OPCION=" . $opcion . " ORDER BY MODULO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            $row['MODULO'] = utf8_encode(trim($row['MODULO']));
            $row['MODULO'] = utf8_encode(trim($row['OPCION']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...", "data" => []];
        }
    }
    //MODULOS
    private function listMod(): array
    {
        $sql = "SELECT * FROM LBPRDDAT/LO2315";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
            $row['ABRMOD'] = utf8_encode(trim($row['ABRMOD']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...", "data" => []];
        }
    }
    private function createMod(string $descrp, string $abrv): array
    {
        $sql = "SELECT CODIGO AS CODIGO FROM LBPRDDAT/LO2315 WHERE DESCRP='$descrp'";
        $resultVal = odbc_exec($this->db->getConnection(), $sql);
        $validation = 0;
        while ($row = odbc_fetch_array($resultVal)) {
            $validation = 1;
        }
        if ($validation == 0) {
            $sql = "SELECT CODIGO AS CODIGO FROM LBPRDDAT/LO2315 ORDER BY CODIGO DESC FETCH FIRST 1 ROWS ONLY";
            $resultCode = odbc_exec($this->db->getConnection(), $sql);
            $code = 1;
            while ($row = odbc_fetch_array($resultCode)) {
                $code = intval(utf8_encode(trim($row['CODIGO']))) + 1;
            }
            //insertar el nuevo modulo
            $sql = "INSERT INTO LBPRDDAT/LO2315 (CODIGO, DESCRP,ABRMOD, ESTADO)
                    VALUES('" . $code . "','" . $descrp . "','" . $abrv . "', 1)";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            $path = "C:/xampp/htdocs/LovablePHP/PRG/" . $abrv;
            if (!file_exists($path)) {
                if (mkdir($path, 0777, true)) {
                }
            }
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "messgae" => "Modulo creado correctamente..."];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "messgae" => "El modulo ya existe..."];
        }
    }
    private function changeMod(string $code, string $estado): array
    {
        $sql = "UPDATE LBPRDDAT/LO2315
                    SET ESTADO=$estado
                    WHERE CODIGO='$code'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $sql = "UPDATE LBPRDDAT/LO2316
                    SET ESTMOD=$estado
                    WHERE MODULO='$code'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "messgae" => "Modulo actualizado correctamente..."];
    }
    private function deleteMod(string $code): array
    {
        $sql = "DELETE LBPRDDAT/LO2315
                    WHERE CODIGO='$code'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "messgae" => "Modulo actualizado correctamente..."];
    }
    private function findMod(string $code): array
    {
        $sql = "SELECT CODIGO,DESCRP FROM LBPRDDAT/LO2315 WHERE CODIGO='$code' FETCH FIRST 1 ROWS ONLY";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...", "data" => []];
        }
    }
    private function editMod(string $code, string $descrp): array
    {
        $sql = "SELECT CODIGO AS CODIGO FROM LBPRDDAT/LO2315 WHERE DESCRP='$descrp'";
        $resultVal = odbc_exec($this->db->getConnection(), $sql);
        $validation = 0;
        while ($row = odbc_fetch_array($resultVal)) {
            $validation = 1;
        }
        if ($validation == 0) {
            $sql = "UPDATE LBPRDDAT/LO2315
                    SET DESCRP='$descrp'
                    WHERE CODIGO='$code'";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "messgae" => "Modulo creado correctamente..."];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "messgae" => "El modulo ya existe..."];
        }


    }
    //OPCIONES
    private function listOpc(): array
    {
        /*$sql= "SELECT * FROM
        (SELECT 0 AS CODIGO,CODIGO AS MODULO,DESCRP,0 AS ESTADO, ESTADO AS ESTMOD
        FROM LBPRDDAT/LO2315 WHERE ESTADO=1 ORDER BY MODULO)
        UNION ALL
        (SELECT CODIGO,MODULO,DESCRP,ESTADO,ESTMOD FROM LBPRDDAT/LO2316 WHERE ESTMOD=1 ORDER BY MODULO)
        ORDER BY MODULO";*/
        $sql = "WITH CTE1 AS(SELECT T1.CODIGO AS CODIGO1, T1.MODULO AS MODULO1,T1.DESCRP AS DESCRP1,T1.ESTADO AS ESTADO1,T1.ESTMOD AS ESTMOD1,
           T2.CODIGO AS CODIGO2, T2.MODULO AS MODULO2,T2.DESCRP AS DESCRP2,T2.ESTADO AS ESTADO2,T2.ESTMOD AS ESTMOD2
           FROM (SELECT 0 AS CODIGO,CODIGO AS MODULO,DESCRP,0 AS ESTADO, ESTADO AS ESTMOD
           FROM LBPRDDAT/LO2315 WHERE ESTADO=1 ORDER BY MODULO) AS T1 INNER JOIN
           (SELECT CODIGO,MODULO,DESCRP,ESTADO,ESTMOD FROM LBPRDDAT/LO2316 WHERE ESTMOD=1 ORDER BY MODULO) AS T2
           ON T1.MODULO=T2.MODULO)
           SELECT * FROM (SELECT CODIGO1 AS CODIGO, MODULO1 AS MODULO, DESCRP1 AS DESCRP, ESTADO1 AS ESTADO, ESTMOD1 AS ESTMOD
           FROM CTE1 GROUP BY CODIGO1, MODULO1, DESCRP1, ESTADO1, ESTMOD1
           UNION ALL SELECT CODIGO2 AS CODIGO, MODULO2 AS MODULO, DESCRP2 AS DESCRP, ESTADO2 AS ESTADO, ESTMOD2 AS ESTMOD
           FROM CTE1 GROUP BY CODIGO2, MODULO2, DESCRP2, ESTADO2, ESTMOD2) AS T
           ORDER BY MODULO";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            $row['MODULO'] = utf8_encode(trim($row['MODULO']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...", "data" => []];
        }
    }
    private function createOpc(string $modulo, string $descrp): array
    {
        $sql = "SELECT CODIGO AS CODIGO FROM LBPRDDAT/LO2316 WHERE MODULO='$modulo' AND DESCRP='$descrp'";
        $resultVal = odbc_exec($this->db->getConnection(), $sql);
        $validation = 0;
        while ($row = odbc_fetch_array($resultVal)) {
            $validation = 1;
        }
        if ($validation == 0) {
            //CAMBIAR A NUMERICO
            $sql = "SELECT CODIGO AS CODIGO FROM LBPRDDAT/LO2316 ORDER BY CODIGO DESC FETCH FIRST 1 ROWS ONLY";
            $resultCode = odbc_exec($this->db->getConnection(), $sql);
            $code = 1;
            while ($row = odbc_fetch_array($resultCode)) {
                $code = intval(utf8_encode(trim($row['CODIGO']))) + 1;
            }
            //insertar el nuevo modulo
            $sql = "INSERT INTO LBPRDDAT/LO2316 (CODIGO,MODULO, DESCRP, ESTADO,ESTMOD)
                    VALUES('" . $code . "','" . $modulo . "','" . $descrp . "', 1,1)";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "messgae" => "Modulo creado correctamente..."];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "messgae" => "El modulo ya existe..."];
        }


    }
    private function changeOpc(string $code, string $estado): array
    {
        $sql = "UPDATE LBPRDDAT/LO2316
                    SET ESTADO=$estado
                    WHERE CODIGO='$code'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "messgae" => "Modulo actualizado correctamente..."];
    }
    private function deleteOpc(string $code): array
    {
        $sql = "DELETE LBPRDDAT/LO2316
                    WHERE CODIGO='$code'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "messgae" => "Modulo actualizado correctamente..."];
    }
    private function findOpcion(string $code): array
    {
        $sql = "SELECT CODIGO,MODULO,DESCRP FROM LBPRDDAT/LO2316 WHERE CODIGO='$code' FETCH FIRST 1 ROWS ONLY";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            $row['MODULO'] = utf8_encode(trim($row['MODULO']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...", "data" => []];
        }
    }
    private function editOpcion(string $code, string $modulo, string $descrp): array
    {
        $sql = "SELECT CODIGO AS CODIGO FROM LBPRDDAT/LO2316 WHERE MODULO='$modulo' AND DESCRP='$descrp'";
        $resultVal = odbc_exec($this->db->getConnection(), $sql);
        $validation = 0;
        while ($row = odbc_fetch_array($resultVal)) {
            $validation = 1;
        }
        if ($validation == 0) {
            $sql = "UPDATE LBPRDDAT/LO2316
                    SET DESCRP='$descrp',
                        MODULO='$modulo'
                    WHERE CODIGO='$code'";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "messgae" => "Modulo creado correctamente..."];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "messgae" => "El modulo ya existe..."];
        }
    }
    //PROGRAMAS
    private function listPrg(string $modulo, string $opcion): array
    {
        /* $sql= "WITH CTE1 AS (SELECT T1.CODIGO AS MODULO,
         T1.DESCRP AS MODULO_DESC,
         T2.CODIGO AS OPCION,T2.DESCRP AS OPCION_DESC,
         T3.CODIGO AS PROGRAMA,T3.DESCRP AS PROGRAMA_DESC
         FROM LBPRDDAT/LO2315 AS T1
         INNER JOIN LBPRDDAT/LO2316 AS T2 ON T1.CODIGO = T2.MODULO
         INNER JOIN LBPRDDAT/LO2317 AS T3 ON T1.CODIGO = T3.MODULO
         WHERE T1.ESTADO = 1 AND T2.ESTADO = 1 AND T3.ESTADO = 1 AND
         T3.ESTOPC = 1
         ORDER BY T1.CODIGO)
         SELECT * FROM(SELECT MODULO,0 AS OPCION,'0' AS CODIGO,MODULO_DESC AS DESCRP FROM CTE1)
         UNION ALL (SELECT MODULO,OPCION,'0' AS CODIGO,OPCION_DESC AS DESCRP FROM CTE1)
         UNION ALL(SELECT MODULO,OPCION,PROGRAMA,PROGRAMA_DESC AS DESCRP FROM CTE1)";*/
        $where = "";
        if ($modulo != "0" && $modulo != "") {
            $where .= "WHERE MODULO='$modulo' AND OPCION='$opcion'";
        }
        $sql = "WITH CTE1 AS (SELECT T1.CODIGO AS MODULO,
           T1.DESCRP AS MODULO_DESC,
           T2.CODIGO AS OPCION,T2.DESCRP AS OPCION_DESC,
           T3.CODIGO AS PROGRAMA,T3.DESCRP AS PROGRAMA_DESC,
           T3.ESTADO
           FROM LBPRDDAT/LO2315 AS T1
           INNER JOIN LBPRDDAT/LO2316 AS T2 ON T1.CODIGO = T2.MODULO
           INNER JOIN LBPRDDAT/LO2317 AS T3 ON T1.CODIGO = T3.MODULO AND T2.CODIGO=T3.OPCION
           WHERE T1.ESTADO = 1 AND T2.ESTADO = 1  AND
           T3.ESTOPC = 1)
           SELECT * FROM(SELECT MODULO,OPCION,'0' AS CODIGO,OPCION_DESC AS DESCRP, 0 AS ESTADO, MODULO_DESC as MODULODESC
           FROM CTE1 $where GROUP BY MODULO,OPCION,OPCION_DESC,MODULO_DESC )
           UNION ALL(SELECT MODULO,OPCION,PROGRAMA,PROGRAMA_DESC AS DESCRP,ESTADO, '' AS MODULODESC FROM CTE1
           $where)
           ORDER BY MODULO,OPCION";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['MODULO'] = utf8_encode(trim($row['MODULO']));
            $row['OPCION'] = utf8_encode(trim($row['OPCION']));
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...", "data" => []];
        }
    }
    private function createPrg(string $modulo, string $opcion, string $code, string $descrp, string $abrv): array
    {
        $sql = "SELECT CODIGO AS CODIGO FROM LBPRDDAT/LO2317 WHERE MODULO='$modulo' AND OPCION='$opcion' AND CODIGO='$code' AND DESCRP='$descrp'";
        $resultVal = odbc_exec($this->db->getConnection(), $sql);
        $validation = 0;
        while ($row = odbc_fetch_array($resultVal)) {
            $validation = 1;
        }
        if ($validation == 0) {
            $sql = "SELECT CODIGO AS CODIGO FROM LBPRDDAT/LO2317 ORDER BY CODIGO DESC FETCH FIRST 1 ROWS ONLY";
            $resultCode = odbc_exec($this->db->getConnection(), $sql);
            $code = "ZLO0001P";
            while ($row = odbc_fetch_array($resultCode)) {
                $code = trim($row['CODIGO']);
            }
            $num = substr($code, 3, 4);
            $num = intval($num) + 1;
            $code = substr($code, 0, 3) . str_pad($num, 4, "0", STR_PAD_LEFT) . "P";
            //insertar el nuevo programa
            $sql = "INSERT INTO LBPRDDAT/LO2317 (CODIGO,MODULO,OPCION,DESCRP,ESTADO,ESTMOD,ESTOPC)
                       VALUES('" . $code . "','" . $modulo . "','" . $opcion . "','" . $descrp . "',1,1,1)";
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            //Aqui crea un archivo html en la direccion
            $sourceFile = "C:/xampp/htdocs/LovablePHP/PRG/Admin/T4.php";
            $dirPath = "C:/xampp/htdocs/LovablePHP/PRG/" . $abrv;
            $filePath = $dirPath . "/" . $code . ".php";
            $variable3 = $code;
            $variable4 = $descrp;
            if (!file_exists($dirPath)) {
                mkdir($dirPath, 0777, true);
            }
            if (!file_exists($filePath)) {
                $content = file_get_contents($sourceFile);
                $content = str_replace('VARIABLE3', $variable3, $content);
                $content = str_replace('VARIABLE4', $variable4, $content);
                if (file_put_contents($filePath, $content) !== false) {
                }
            }

            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "message" => "Modulo creado correctamente...", 'data' => $code];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "messgae" => "El modulo ya existe..."];
        }
    }
    private function changePrg(string $code, string $estado): array
    {
        $sql = "UPDATE LBPRDDAT/LO2317
                    SET ESTADO=$estado
                    WHERE CODIGO='$code'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "messgae" => "Modulo actualizado correctamente..."];
    }
    private function deletePrg(string $code): array
    {
        $sql = "DELETE LBPRDDAT/LO2317 WHERE CODIGO='$code'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "messgae" => "Modulo actualizado correctamente..."];
    }
    private function findPrg(string $code): array
    {
        $sql = "SELECT CODIGO,MODULO,OPCION,DESCRP FROM LBPRDDAT/LO2317 WHERE CODIGO='$code' FETCH FIRST 1 ROWS ONLY";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['CODIGO'] = utf8_encode(trim($row['CODIGO']));
            $row['OPCION'] = utf8_encode(trim($row['OPCION']));
            $row['MODULO'] = utf8_encode(trim($row['MODULO']));
            $row['DESCRP'] = utf8_encode(trim($row['DESCRP']));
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
            return ["code" => 500, "message" => "Error de consulta. Verifique los parametros enviados...", "data" => []];
        }
    }
    private function editPrg(string $modulo, string $opcion, string $code, string $descrp, string $code2): array
    {
        $sql = "SELECT CODIGO AS CODIGO FROM LBPRDDAT/LO2317 WHERE MODULO='$modulo' AND OPCION='$opcion' AND CODIGO='$code' AND DESCRP='$descrp'";
        $resultVal = odbc_exec($this->db->getConnection(), $sql);
        $validation = 0;
        while ($row = odbc_fetch_array($resultVal)) {
            $validation = 1;
        }
        if ($validation == 0) {
            $sql = "UPDATE LBPRDDAT/LO2317
                    SET DESCRP='$descrp',
                        MODULO='$modulo',
                        OPCION='$opcion',
                        CODIGO='$code'
                    WHERE CODIGO='$code2'";
            echo $sql;
            $result = odbc_exec($this->db->getConnection(), $sql);
            $arrayResult = [];
            $i = 0;
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 200, "messgae" => "Modulo creado correctamente..."];
        } else {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
            return ["code" => 500, "messgae" => "El modulo ya existe..."];
        }
    }
    private function AsigUsua(array $data): array
    {
        $code = $data['code'];
        $codusu = $data['codusu'];
        $sql = "DELETE FROM LBPRDDAT/LO2318 WHERE PROGRA='$code'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        for ($i = 0; $i < count($codusu); $i++) {
            $sql = "INSERT INTO LBPRDDAT/LO2318 (USUARI,PROGRA,ESTADO)
                    VALUES('" . $codusu[$i] . "','" . $code . "',1)";
            $result = odbc_exec($this->db->getConnection(), $sql);
        }
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "data" => "Usuario eliminado correctamente..."];
    }
    private function delAsigUsua($codusu, $code): array
    {
        $sql = "DELETE FROM LBPRDDAT/LO2318 WHERE USUARI='$codusu' AND PROGRA='$code'";
        $result = odbc_exec($this->db->getConnection(), $sql);
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        return ["code" => 200, "data" => "Usuario eliminado correctamente..."];
    }
}

?>