<?php

class IndexController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request, string $usuario, string $fechaGraficas, string $compFiltro, string $dolarescheck,
        string $mesGraficas1, string $anoGraficas1, string $diagrafica, string $mesGraficas2, string $anoGraficas2): void
    {
        $tablaDIA = '';
        $tablaMES = '';
        if ($dolarescheck == '1') {
            $tablaDIA = 'LO0710';
            $tablaMES = 'LO0711';
        } else {
            $tablaDIA = 'LO0849';
            $tablaMES = 'LO0850';
        }
        if (strlen($mesGraficas1) == 1) {
            $mesGraficas1 = '0' . $mesGraficas1;
        }

        if (strlen($mesGraficas2) == 1) {
            $mesGraficas2 = '0' . $mesGraficas2;
        }

        if (strlen($diagrafica) == 1) {
            $diagrafica = '0' . $diagrafica;
        }
        $compQuery = '';
        $ciaQuery = '';
        switch ($compFiltro) {
            case 1:
                $ciaQuery = 'SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                            INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                            T1.CODCIA=T2.GRUC01
                            WHERE T2.GRUC02=1 AND T1.CODIGO=4';
                break;
            case 2:
                $ciaQuery = 'SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                                INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                                T1.CODCIA=T2.GRUC01
                                WHERE T2.GRUC02=1 AND T1.CODIGO=11';
                break;
            case 3:
                $ciaQuery = 'SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                                    T1.CODCIA=T2.GRUC01
                                    WHERE T2.GRUC02=1 AND T1.CODIGO=9';
                break;
            case 4:
                $ciaQuery = 'SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                            INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                            T1.CODCIA=T2.GRUC01
                            WHERE T2.GRUC02=1 AND T1.CODIGO=10';
                break;
            case 5:
                $ciaQuery = 'SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                                INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                                T1.CODCIA=T2.GRUC01
                                WHERE T2.GRUC02=1 AND T1.CODIGO=12';
                break;
            case 6:
                $ciaQuery = 'SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                                    INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                                    T1.CODCIA=T2.GRUC01
                                    WHERE T2.GRUC02=1 AND T1.CODIGO=16';
                break;
            case 7:
                $ciaQuery = 'SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                                        INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                                        T1.CODCIA=T2.GRUC01
                                        WHERE T2.GRUC02=1 AND T1.CODIGO=13';
                break;
            case 8:
                $ciaQuery = 'SELECT CODCIA FROM LBPRDDAT/LO0703 AS T1
                                            INNER JOIN LBPRDDAT/GRUAR8 AS T2 ON
                                            T1.CODCIA=T2.GRUC01
                                            WHERE T2.GRUC02=1 AND T1.CODIGO=15';
                break;

            default:
                $compQuery = 'WHERE CODCIA IN(' . $compFiltro . ')';
                break;
        }
        if ($compFiltro == 1 || $compFiltro == 2 || $compFiltro == 3 || $compFiltro == 4 || $compFiltro == 5 || $compFiltro == 6 || $compFiltro == 7 || $compFiltro == 8) {
            $resultCia = odbc_exec($this->db->getConnection(), $ciaQuery);
            $cias = [];
            while ($row = odbc_fetch_array($resultCia)) {
                $cias[] = $row['CODCIA'];
            }
            $comQuery = 'WHERE CODCIA IN(' . implode(',', $cias) . ')';
        }

        switch ($request) {
            case 'CompDes':
                echo json_encode($this->comDescripciones($usuario));
                break;
            case 'ValorDia':
                echo json_encode($this->valorDia($tablaDIA, $fechaGraficas, $compQuery));
                break;
            case 'ValorMes':
                echo json_encode($this->valorMes($tablaMES, $mesGraficas1, $anoGraficas1, $compQuery));
                break;
            case 'comp1':
                echo json_encode($this->comparativoMes1($tablaDIA, $tablaMES, $mesGraficas1, $anoGraficas1, $diagrafica, $mesGraficas2, $anoGraficas2, $compQuery));
                break;
            case 'comp2':
                echo json_encode($this->comparativoMes2($tablaMES, $mesGraficas1, $anoGraficas1, $mesGraficas2, $anoGraficas2, $compQuery));
                break;
            case 'compAnual':
                echo json_encode($this->comparativoAnual($tablaMES, $mesGraficas1, $anoGraficas1, $anoGraficas2, $compQuery));
                break;
            case 'promedios':
                echo json_encode($this->promedios($fechaGraficas, $tablaDIA, $tablaMES, $mesGraficas1, $anoGraficas1, $mesGraficas2, $anoGraficas2, $compQuery));
                break;
            default:
                http_response_code(404);
                echo json_encode(['code' => 404, 'message' => 'Endpoint no localizado. Verifique...']);
                break;
        }
    }

    private function comDescripciones(string $usuario): array
    {
        $sql = "SELECT T2.CODSEC,LO0705.CODCIA COMCOD, LO0705.NOMCIA COMDES
           FROM LBPRDDAT/LO0705
           INNER JOIN LBPRDDAT/DETA16 ON DETA16.DETC90 = LO0705.CODCIA
           INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = LO0705.CODCIA
           INNER JOIN LBPRDDAT/GRUAR8 AS T3 ON LO0705.CODCIA = T3.GRUC01
           WHERE DETA16.DETUSU ='" . $usuario . "' AND DETA16.DETPR1 = 'LO1512P' AND LO0705.CODCIA<>1
           AND T3.GRUC02<>2
           ORDER BY T2.CODSEC";
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $row['COMDES'] = utf8_encode(trim($row['COMDES']));
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 200, 'data' => $arrayResult];
        } else {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 500, 'message' => 'Error de consulta. Verifique los parametros enviados...'];
        }
    }

    private function valorDia(string $tablaDIA, string $fechaGraficas, string $compQuery): array
    {
        $sql = 'SELECT CODCIA,NOMCIA,TOTAL FROM(SELECT T2.CODCIA,T2.NOMCIA NOMCIA, SUM(TOTAL) TOTAL FROM (SELECT CODCIA,VENDIA AS TOTAL FROM LBPRDDAT/LO2132
           WHERE FECFAC=' . $fechaGraficas . ' UNION ALL
           SELECT CODCIA as CODCIA,SUBTOT AS TOTAL FROM LBPRDDAT/' . $tablaDIA . ' WHERE FECPRO=' . $fechaGraficas . '
           UNION ALL SELECT codcia,0 AS TOTAL FROM LBPRDDAT/' . $tablaDIA . '
           WHERE NOT EXISTS ( SELECT 1 FROM LBDESDAT/' . $tablaDIA . ' WHERE fecpro = ' . $fechaGraficas . ")  GROUP BY CODCIA) AS T1
           INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA
           INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA)" . $compQuery . '';

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 200, 'data' => $arrayResult];
        } else {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 500, 'message' => 'Error de consulta. Verifique los parametros enviados...'];
        }
    }

    private function valorMes(string $tablaMES, string $mesGraficas1, string $anoGraficas1, $compQuery): array
    {
        $sql = 'SELECT CODCIA,NOMCIA,MES1 FROM(SELECT T1.CODCIA, T1.NOMCIA, T1.SUBTOT MES1 FROM (
            (SELECT T2.CODCIA CODCIA, T2.NOMCIA NOMCIA, SUM(SUBTOT) SUBTOT FROM(SELECT codcia, subtot
            FROM LBPRDDAT/' . $tablaMES . ' WHERE MESPRO = ' . $mesGraficas1 . ' AND ANOPRO =' . $anoGraficas1 . ' UNION ALL SELECT codcia, 0 AS subtot
            FROM LBPRDDAT/' . $tablaMES . ' WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas1 . ' AND ANOPRO=' . $anoGraficas1 . " )
            GROUP BY CODCIA) AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
            WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA)) AS T1) " . $compQuery . '';
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 200, 'data' => $arrayResult];
        } else {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 500, 'message' => 'Error de consulta. Verifique los parametros enviados...'];
        }
    }

    private function comparativoMes1(string $tablaDIA, string $tablaMES, string $mesGraficas1, string $anoGraficas1, string $diagrafica, string $mesGraficas2, string $anoGraficas2, string $compQuery): array
    {
        if ($mesGraficas2 == 12) {
            $sql = 'SELECT CODCIA,NOMCIA,MES1,MES2,MES3 FROM(SELECT T1.CODCIA, T1.NOMCIA, T1.SUBTOT MES1, T2.SUBTOT MES2,T3.SUBTOT MES3 FROM (
                (SELECT T2.CODCIA CODCIA, T2.NOMCIA NOMCIA, SUM(SUBTOT) SUBTOT FROM(SELECT CODCIA,SUM(SUBTOT) SUBTOT
                FROM LBPRDDAT/' . $tablaDIA . ' WHERE FECPRO BETWEEN ' . $anoGraficas1 . $mesGraficas1 . '01 AND ' . $anoGraficas1 . $mesGraficas1 . $diagrafica . ' GROUP BY CODCIA  UNION ALL SELECT codcia, 0 AS subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas1 . ' AND ANOPRO=' . $anoGraficas1 . " )
                GROUP BY CODCIA) AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA) AS T1
                LEFT JOIN (SELECT T2.CODCIA CODCIA, T2.NOMCIA NOMCIA, SUM(SUBTOT) SUBTOT FROM(SELECT CODCIA,SUM(SUBTOT) SUBTOT
                FROM LBPRDDAT/" . $tablaDIA . ' WHERE FECPRO BETWEEN ' . $anoGraficas2 . $mesGraficas2 . '01 AND ' . $anoGraficas2 . $mesGraficas2 . $diagrafica . ' GROUP BY CODCIA  UNION ALL SELECT codcia, 0 AS subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas2 . ' AND ANOPRO=' . $anoGraficas1 . " )
                GROUP BY CODCIA) AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA) AS T2 ON T2.CODCIA = T1.CODCIA
                LEFT JOIN (SELECT T2.CODCIA CODCIA, T2.NOMCIA NOMCIA, SUM(SUBTOT) SUBTOT FROM(SELECT CODCIA,SUM(SUBTOT) SUBTOT
                FROM LBPRDDAT/" . $tablaDIA . ' WHERE FECPRO BETWEEN ' . $anoGraficas2 . $mesGraficas1 . '01 AND ' . $anoGraficas2 . $mesGraficas1 . $diagrafica . ' GROUP BY CODCIA UNION ALL SELECT codcia, 0 AS subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas1 . ' AND ANOPRO=' . $anoGraficas2 . " )
                GROUP BY CODCIA) AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA) AS T3 ON T3.CODCIA = T1.CODCIA)) " . $compQuery . '';
        } else {
            $sql = 'SELECT CODCIA,NOMCIA,MES1,MES2,MES3 FROM(SELECT T1.CODCIA, T1.NOMCIA, T1.SUBTOT MES1, T2.SUBTOT MES2,T3.SUBTOT MES3 FROM (
                (SELECT T2.CODCIA CODCIA, T2.NOMCIA NOMCIA, SUM(SUBTOT) SUBTOT FROM(SELECT CODCIA,SUM(SUBTOT) SUBTOT
                FROM LBPRDDAT/' . $tablaDIA . ' WHERE FECPRO BETWEEN ' . $anoGraficas1 . $mesGraficas1 . '01 AND ' . $anoGraficas1 . $mesGraficas1 . $diagrafica . ' GROUP BY CODCIA  UNION ALL SELECT codcia, 0 AS subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas1 . ' AND ANOPRO=' . $anoGraficas1 . " )
                GROUP BY CODCIA) AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA) AS T1
                LEFT JOIN (SELECT T2.CODCIA CODCIA, T2.NOMCIA NOMCIA, SUM(SUBTOT) SUBTOT FROM(SELECT CODCIA,SUM(SUBTOT) SUBTOT
                FROM LBPRDDAT/" . $tablaDIA . ' WHERE FECPRO BETWEEN ' . $anoGraficas1 . $mesGraficas2 . '01 AND ' . $anoGraficas1 . $mesGraficas2 . $diagrafica . ' GROUP BY CODCIA  UNION ALL SELECT codcia, 0 AS subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas2 . ' AND ANOPRO=' . $anoGraficas1 . " )
                GROUP BY CODCIA) AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA) AS T2 ON T2.CODCIA = T1.CODCIA
                LEFT JOIN (SELECT T2.CODCIA CODCIA, T2.NOMCIA NOMCIA, SUM(SUBTOT) SUBTOT FROM(SELECT CODCIA,SUM(SUBTOT) SUBTOT
                FROM LBPRDDAT/" . $tablaDIA . ' WHERE FECPRO BETWEEN ' . $anoGraficas2 . $mesGraficas1 . '01 AND ' . $anoGraficas2 . $mesGraficas1 . $diagrafica . ' GROUP BY CODCIA UNION ALL SELECT codcia, 0 AS subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas1 . ' AND ANOPRO=' . $anoGraficas2 . " )
                GROUP BY CODCIA) AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA) AS T3 ON T3.CODCIA = T1.CODCIA)) " . $compQuery . '';
        }
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 200, 'data' => $arrayResult];
        } else {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 500, 'message' => 'Error de consulta. Verifique los parametros enviados...'];
        }
    }

    private function comparativoMes2(string $tablaMES, string $mesGraficas1, string $anoGraficas1, string $mesGraficas2, string $anoGraficas2, string $compQuery): array
    {
        if ($mesGraficas2 == 12) {
            $sql = 'SELECT CODCIA,NOMCIA,MES2,MES3 FROM(SELECT T2.CODCIA, T2.NOMCIA, T2.SUBTOT MES2,T3.SUBTOT MES3 FROM (
                (SELECT T2.CODCIA CODCIA, T2.NOMCIA NOMCIA, SUM(SUBTOT) SUBTOT FROM(SELECT codcia, subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE MESPRO = ' . $mesGraficas2 . ' AND ANOPRO = ' . $anoGraficas2 . ' UNION ALL SELECT codcia, 0 AS subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas2 . ' AND ANOPRO=' . $anoGraficas2 . " )
                GROUP BY CODCIA) AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA) AS T2
                LEFT JOIN (SELECT T2.CODCIA CODCIA, T2.NOMCIA NOMCIA, SUM(SUBTOT) SUBTOT FROM(SELECT codcia, subtot
                FROM LBPRDDAT/" . $tablaMES . ' WHERE MESPRO = ' . $mesGraficas1 . ' AND ANOPRO = ' . $anoGraficas2 . ' UNION ALL SELECT codcia, 0 AS subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas1 . ' AND ANOPRO=' . $anoGraficas2 . " )
                GROUP BY CODCIA) AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA) AS T3 ON T3.CODCIA = T2.CODCIA)) " . $compQuery . '';
        } else {
            $sql = 'SELECT CODCIA,NOMCIA,MES2,MES3 FROM(SELECT T2.CODCIA, T2.NOMCIA, T2.SUBTOT MES2,T3.SUBTOT MES3 FROM (
                (SELECT T2.CODCIA CODCIA, T2.NOMCIA NOMCIA, SUM(SUBTOT) SUBTOT FROM(SELECT codcia, subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE MESPRO = ' . $mesGraficas2 . ' AND ANOPRO = ' . $anoGraficas1 . ' UNION ALL SELECT codcia, 0 AS subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas2 . ' AND ANOPRO=' . $anoGraficas1 . " )
                GROUP BY CODCIA) AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA) AS T2
                LEFT JOIN (SELECT T2.CODCIA CODCIA, T2.NOMCIA NOMCIA, SUM(SUBTOT) SUBTOT FROM(SELECT codcia, subtot
                FROM LBPRDDAT/" . $tablaMES . ' WHERE MESPRO = ' . $mesGraficas1 . ' AND ANOPRO = ' . $anoGraficas2 . ' UNION ALL SELECT codcia, 0 AS subtot
                FROM LBPRDDAT/' . $tablaMES . ' WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas1 . ' AND ANOPRO=' . $anoGraficas2 . " )
                GROUP BY CODCIA) AS T1 INNER JOIN LBPRDDAT/LO0705 AS T2 ON T1.CODCIA = T2.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
                WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' GROUP BY T2.CODCIA,T2.NOMCIA ORDER BY CODCIA) AS T3 ON T3.CODCIA = T2.CODCIA)) " . $compQuery . '';
        }
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 200, 'data' => $arrayResult];
        } else {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 500, 'message' => 'Error de consulta. Verifique los parametros enviados...'];
        }
    }

    private function comparativoAnual(string $tablaMES, string $mesGraficas1, string $anoGraficas1, string $anoGraficas2, string $compQuery): array
    {
        $sql = 'SELECT CODCIA,NOMCIA,ANO1,ANO2 FROM (SELECT T1.CODCIA,T3.NOMCIA,T1.ANO1 ANO1,T2.ANO2 ANO2 FROM (SELECT T3.CODSEC,T1.CODCIA, COALESCE(T2.SUBTOT, 0) AS ANO1 FROM LBPRDDAT/LO0705 AS T1 LEFT JOIN (SELECT CODCIA,SUM(SUBTOT) AS SUBTOT FROM lbprddat/' . $tablaMES . ' WHERE ANOPRO=' . $anoGraficas1 . ' AND MESPRO BETWEEN 1 AND ' . $mesGraficas1 . ' GROUP BY CODCIA) AS T2 ON T1.CODCIA = T2.CODCIA LEFT JOIN LBPRDDAT/LO0686 AS T3 ON T1.CODCIA = T3.CODCIA ORDER BY T3.CODSEC) AS T1 LEFT JOIN (SELECT T3.CODSEC,T1.CODCIA, COALESCE(T2.SUBTOT, 0) AS ANO2 FROM LBPRDDAT/LO0705 AS T1 LEFT JOIN (SELECT CODCIA,SUM(SUBTOT) AS SUBTOT FROM lbprddat/' . $tablaMES . ' WHERE ANOPRO=' . $anoGraficas2 . '  AND MESPRO BETWEEN 1 AND ' . $mesGraficas1 . ' GROUP BY CODCIA) AS T2 ON T1.CODCIA = T2.CODCIA LEFT JOIN LBPRDDAT/LO0686 AS T3 ON T1.CODCIA = T3.CODCIA ORDER BY T3.CODSEC) AS T2 ON T2.CODCIA=T1.CODCIA INNER JOIN LBPRDDAT/LO0705 AS T3 ON T3.CODCIA=T1.CODCIA ORDER BY T1.CODSEC) ' . $compQuery . '';
        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 200, 'SQL' => $sql, 'data' => $arrayResult];
        } else {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 500, 'message' => 'Error de consulta. Verifique los parametros enviados...'];
        }
    }

    private function promedios(string $fechaGraficas, string $tablaDIA, string $tablaMES, string $mesGraficas1, string $anoGraficas1, string $mesGraficas2, string $anoGraficas2, string $compQuery): array
    {
        $sql = 'SELECT CODCIA, COMDES NOMCIA,PRODIA,PROMES,PROANO,PROANO2,MON FROM(SELECT CODSEC,ID CODCIA,COMDES,MON,(SUBDIA/DIATRA)PRODIA,(SUBMES/MESTRA)PROMES,(ANO1/ANOTRA)PROANO,(ANO2/ANO2TRA)PROANO2 FROM(SELECT T1.CODSEC,T1.ID,T1.COMDES,T1.MON, T1.SUBDIA,T1.SUBMES,T2.ANO1,T2.ANO2,T2.VARIA,T1.DIATRA,T3.MESTRA,T3.ANOTRA,T3.ANO2TRA FROM (SELECT T2.CODSEC,T1.CODCIA AS ID,
            T1.NOMCIA AS COMDES,T6.RELUS7 AS MON, T4.SUBTOT AS SUBDIA,T4.NUMTRA AS DIATRA,
            T5.SUBTOT AS SUBMES FROM LBPRDDAT/LO0705 AS T1
            INNER JOIN LBPRDDAT/LO0686 AS T2 ON T2.CODCIA = T1.CODCIA
            INNER JOIN LBPRDDAT/DETA1699 AS T3 ON T3.DETC90=T1.CODCIA
            INNER JOIN (SELECT Total.CODCIA, Total.SUBTOT, COALESCE(TRA.NUMTRA, 0) AS NUMTRA
            FROM (SELECT CODCIA, SUM(total) AS SUBTOT
                  FROM (SELECT CODCIA, VENDIA AS total, 1 NUMTRA
                  FROM LBPRDDAT/LO2132 WHERE FECFAC = ' . $fechaGraficas . '
                  UNION ALL SELECT CODCIA AS CODCIA, SUBTOT AS total, NUMTRA
                  FROM LBPRDDAT/' . $tablaDIA . ' WHERE FECPRO = ' . $fechaGraficas . '  UNION ALL
                  SELECT codcia, 0 AS total, NUMTRA FROM LBPRDDAT/' . $tablaDIA . '
                  WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaDIA . ' WHERE fecpro=' . $fechaGraficas . '
                  ))GROUP BY CODCIA) AS Total LEFT JOIN LBPRDDAT/' . $tablaDIA . ' AS TRA
            ON TRA.CODCIA = Total.CODCIA AND TRA.FECPRO = ' . $fechaGraficas . ' ) AS T4 ON T4.CODCIA = T1.CODCIA
            INNER JOIN ( SELECT CODCIA, SUM(SUBTOT) SUBTOT FROM(
              SELECT codcia, subtot FROM LBPRDDAT/' . $tablaMES . '
              WHERE MESPRO = ' . $mesGraficas1 . '  AND ANOPRO =' . $anoGraficas1 . '  UNION ALL SELECT codcia, 0 AS subtot FROM LBPRDDAT/' . $tablaMES . '
              WHERE NOT EXISTS (SELECT 1 FROM LBDESDAT/' . $tablaMES . ' WHERE MESPRO= ' . $mesGraficas1 . '  AND ANOPRO=' . $anoGraficas1 . "  )GROUP BY CODCIA)GROUP BY CODCIA ORDER BY CODCIA) AS T5
            ON T5.CODCIA = T1.CODCIA INNER JOIN LBPRDDAT/RELAR4 AS T6 ON
            T6.RELCO2 = T1.CODCIA WHERE T3.DETUSU='MARVIN' AND T3.DETPR1 = 'LO1512P' ORDER BY T2.CODSEC) AS T1
            INNER JOIN (
            SELECT T1.CODSEC CODSEC,T1.CODCIA ID,T3.NOMCIA COMDES,T4.RELUS7 MON,T1.ANO1 ANO1,T2.ANO2 ANO2,
            (T1.ANO1 - T2.ANO2) VARIA
            FROM (SELECT T3.CODSEC,T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO1
            FROM lbprddat/" . $tablaMES . ' AS T1
            LEFT JOIN LBPRDDAT/LO0686 AS T3 ON T1.CODCIA = T3.CODCIA
            RIGHT JOIN LBPRDDAT/LO0705 AS T2
            ON T1.CODCIA = T2.CODCIA
            AND T1.ANOPRO = ' . $anoGraficas1 . '
            AND T1.MESPRO BETWEEN 1 AND ' . $mesGraficas1 . '
            GROUP BY T2.CODCIA,T3.CODSEC) AS T1
            INNER JOIN (SELECT T3.CODSEC,T2.CODCIA, COALESCE(SUM(T1.SUBTOT), 0) AS ANO2
            FROM lbprddat/' . $tablaMES . ' AS T1
            LEFT JOIN LBPRDDAT/LO0686 AS T3 ON T1.CODCIA = T3.CODCIA
            RIGHT JOIN LBPRDDAT/LO0705 AS T2
            ON T1.CODCIA = T2.CODCIA
            AND T1.ANOPRO = ' . $anoGraficas2 . '
            AND T1.MESPRO BETWEEN 1 AND ' . $mesGraficas1 . "
            GROUP BY T2.CODCIA,T3.CODSEC) AS T2
            ON T2.CODCIA=T1.CODCIA INNER JOIN LBPRDDAT/LO0705 AS T3
            ON T3.CODCIA=T1.CODCIA INNER JOIN LBPRDDAT/RELAR4 AS T4
            ON T4.RELCO2=T1.CODCIA INNER JOIN LBPRDDAT/DETA1699 AS T5
            ON T5.DETC90=T1.CODCIA
            WHERE T5.DETUSU='MARVIN' AND T5.DETPR1 = 'LO1512P' ORDER BY T2.CODSEC) AS T2 ON T1.ID=T2.ID
            INNER JOIN (
              SELECT T7.CODSEC CODSEC, T1.CODCIA ID,T4.NOMCIA COMDES,T5.RELUS7 MON,MESTRA,ANOTRA,ANO2TRA FROM(
                SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS MESTRA
                FROM lbprddat/" . $tablaDIA . " AS T1
                RIGHT JOIN lbprddat/LO0705 AS T2
                ON T1.CODCIA = T2.CODCIA
                AND T1.FECPRO BETWEEN '" . $anoGraficas1 . $mesGraficas1 . "01' AND '" . $anoGraficas1 . $mesGraficas1 . "31'
                GROUP BY T2.CODCIA) AS T1 INNER JOIN (SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANOTRA
                FROM lbprddat/" . $tablaDIA . " AS T1
                RIGHT JOIN lbprddat/LO0705 AS T2
                ON T1.CODCIA = T2.CODCIA
                AND T1.FECPRO BETWEEN '" . $anoGraficas1 . "0101' AND '" . $anoGraficas1 . $mesGraficas1 . "31'
                GROUP BY T2.CODCIA) AS T2 ON T1.CODCIA =T2.CODCIA
              INNER JOIN (SELECT T2.CODCIA, COALESCE(SUM(T1.NUMTRA), 0) AS ANO2TRA
                FROM lbprddat/" . $tablaDIA . " AS T1
                RIGHT JOIN lbprddat/LO0705 AS T2
                ON T1.CODCIA = T2.CODCIA
                AND T1.FECPRO BETWEEN '" . $anoGraficas2 . "0101' AND '" . $anoGraficas2 . $mesGraficas1 . "31'
                GROUP BY T2.CODCIA) AS T3 ON T1.CODCIA=T3.CODCIA
              INNER JOIN LBPRDDAT/LO0705 AS T4 ON T4.CODCIA=T1.CODCIA
              INNER JOIN LBPRDDAT/RELAR4 AS T5 ON T5.RELCO2=T1.CODCIA
              INNER JOIN LBPRDDAT/DETA1699 AS T6 ON T6.DETC90=T1.CODCIA
              INNER JOIN LBPRDDAT/LO0686 AS T7 ON T7.CODCIA=T1.CODCIA
              WHERE T6.DETUSU='MARVIN' AND T6.DETPR1 = 'LO1512P' ORDER BY T7.CODSEC) AS T3 ON T3.ID = T1.ID) ORDER BY CODSEC) " . $compQuery . '';

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        $i = 0;
        while ($row = odbc_fetch_array($result)) {
            $arrayResult[$i] = $row;
            $i++;
        }
        if (count($arrayResult) != 0) {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 200, 'data' => $arrayResult];
        } else {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Headers: access-control-allow-origin, content-type');
            return ['code' => 500, 'message' => 'Error de consulta. Verifique los parametros enviados...'];
        }
    }
}

?>