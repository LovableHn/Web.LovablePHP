<?php
class ZLO0059PController
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function processRequest(string $request, string $id): void
    {
        switch ($request) {
            case "List":
                echo json_encode($this->list());
                break;
            case "Catalogo":
                echo json_encode($this->listCatalogo());
                break;
            case "Insert":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->insert($data));
                break;
            case "Delete":
                echo json_encode($this->delete($id));
                break;
            case "ChangeImgs":
                $data = json_decode(file_get_contents('php://input'), true);
                echo json_encode($this->changeImgs($data));
                break;
            default:
                http_response_code(404);
                echo json_encode(["code" => 404, "message" => "Endpoint no localizado. Verifique..."]);
                break;
        }
    }
    public function list(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');

        $sql = "SELECT
        header.IDPTPB,
        TRIM(NOMBRE) AS NOMBRE,
        CATEGR,
        CASE
            WHEN CATEGR = 'V' THEN 'Vitrinas'
            WHEN CATEGR = 'T' THEN 'Tiendas'
            WHEN CATEGR = 'D' THEN 'Distribuidores'
            ELSE 'No aplica'
        END AS CATEGORIA,
        CAMBIO,
        CASE
            WHEN CAMBIO = 'I' THEN 'Interno'
            WHEN CAMBIO = 'E' THEN 'Externo'
            ELSE 'No aplica'
        END AS CAMBIOTIPO,
        
        PAIS,
        DEPATO,
        CIUDAD,
        CONCAT(TRIM(UPPER(LEFT(ciudad.CIUDES, 1)) || LOWER(SUBSTRING(ciudad.CIUDES, 2, LENGTH(ciudad.CIUDES)))), CONCAT(', ',CONCAT(TRIM(UPPER(LEFT(DEPDE1, 1)) || LOWER(SUBSTRING(DEPDE1, 2, LENGTH(DEPDE1)))),CONCAT(', ',TRIM(UPPER(LEFT(PAIDES, 1)) || LOWER(SUBSTRING(PAIDES, 2, LENGTH(PAIDES)))))))) AS LUGAR,
        ARECHO,
        AREALT,
        CONCAT(CAST(ARECHO AS INT),CONCAT(' X ',CONCAT(CAST(AREALT AS INT),' in'))) AS AREA,
        MARCHO,
        MARALT,
        CONCAT(CAST(MARCHO AS INT),CONCAT(' X ',CONCAT(CAST(MARALT AS INT),' in'))) AS MARGEN,
        CONCAT(CAST(ARECHO + MARCHO AS INT), CONCAT(' X ',CONCAT(CAST(AREALT + MARALT AS INT), ' in'))) AS TAMANIO,
        CASE
            WHEN ORNTCN = 'H' THEN 'Horizontal'
            WHEN ORNTCN = 'V' THEN 'Vertical'
            ELSE 'No aplica'
        END AS ORIENTACION,
        ORNTCN,        
        (SELECT json_arrayagg(json_object('URL' VALUE TRIM(URL), 'NombreDocumento' VALUE TRIM(NMBDCM)))  FROM LBDESDAT/LO2480 AS urls where urls.IDPTPB = header.IDPTPB group by urls.IDPTPB)  AS URLS,
        (SELECT json_arrayagg(json_object('Material' VALUE TRIM(material.MAED48),'tipo' VALUE material.MAET01,'codigo' VALUE material.MAESTO, 'Fecha' VALUE FECMAT)) FROM LBDESDAT/LO2479 AS ptxmt INNER JOIN LBPRDDAT/MAEA09 AS material ON ptxmt.TIPO = material.MAET01 AND ptxmt.CODIGO = material.MAESTO LEFT JOIN LBPRDDAT/LO0636 AS materialD ON material.MAET01 = materialD.TIPMAT AND material.MAESTO = materialD.NUMMAT AND materialD.ANOPRO=0 AND materialD.MESPRO=0  where ptxmt.IDPTPB = header.IDPTPB group by ptxmt.IDPTPB)  AS MATERIALES,
        (SELECT json_arrayagg(json_object('Catalogo' VALUE TRIM(catalogo.CATALG),'Id' VALUE catalogo.ID)) FROM LBDESDAT/LO2482 AS ptxct INNER JOIN LBDESDAT/LO2481 AS catalogo ON ptxct.IDCTLG = catalogo.ID where ptxct.IDPTPB = header.IDPTPB group by ptxct.IDPTPB)  AS CATALOGO,
        CANTID,
        header.DESCRP
        FROM LBDESDAT/LO2478 AS header
        INNER JOIN LBPRDDAT/DEPAR4 AS departamento ON header.DEPATO = departamento.DEPCO2 AND header.PAIS = departamento.DEPCO3
        INNER JOIN LBPRDDAT/PAIARC AS pais ON header.PAIS = pais.PAICOD 
        INNER JOIN LBPRDDAT/CIUARC AS ciudad ON header.PAIS = ciudad.CIUCO1 AND header.CIUDAD = ciudad.CIUCOD";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        while ($row = odbc_fetch_array($result)) {
            $row['AREALT'] = floatval(($row['AREALT']));
            $row['ARECHO'] = floatval(($row['ARECHO']));
            $row['MARCHO'] = floatval(($row['MARCHO']));
            $row['MARALT'] = floatval(($row['MARALT']));
            $row['LUGAR'] = trim(($row['LUGAR']));
            $row['NOMBRE'] = trim($row['NOMBRE']);  
            $row['DESCRP'] = trim($row['DESCRP']);
            $row['CATALOGO'] = mb_convert_encoding(trim($row['CATALOGO']), 'UTF-8', 'ISO-8859-1');
            $row['LUGAR'] = mb_convert_encoding(trim($row['LUGAR']), 'UTF-8', 'ISO-8859-1');
            $row['URLS'] = mb_convert_encoding(trim($row['URLS']), 'UTF-8', 'ISO-8859-1');
            array_push($arrayResult, $row);
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. No se encontro listado"
            ];
        }
    }

    public function listCatalogo(): array
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');

        $sql ="SELECT 
        ID, 
        TRIM(UPPER(LEFT(CATALG, 1))|| LOWER(SUBSTRING(CATALG, 2, LENGTH(CATALG)))) AS CATALG
        FROM
        LBDESDAT/LO2481 AS catalogo";

        $result = odbc_exec($this->db->getConnection(), $sql);
        $arrayResult = [];
        while ($row = odbc_fetch_array($result)) {
            $row['CATALG'] = mb_convert_encoding(trim($row['CATALG']), 'UTF-8', 'ISO-8859-1');
            array_push($arrayResult, $row);
        }
        if (count($arrayResult) != 0) {
            $results = array(
                "code" => 200,
                "data" => $arrayResult
            );
            return $results;
        } else {
            return [
                "code" => 500,
                "message" => "Error de consulta. No se encontro listado",
                "data" => []
            ];
        }
    }

    public function insert(array $data ): array 
    {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: access-control-allow-origin, content-type");
        date_default_timezone_set('America/Tegucigalpa');

        $id = 0;
        $sqlConsultaUltimoId ="SELECT COALESCE(IDPTPB,1) AS IDPTPB FROM LBDESDAT/LO2478 AS header ORDER BY header.IDPTPB ASC ";
        $result = odbc_exec($this->db->getConnection(), $sqlConsultaUltimoId);
        while ($row = odbc_fetch_array($result)) {
           $id = intval($row['IDPTPB']);
        }
        $id++;

        if ($data['insert']) { 
            $sqlHeader ="INSERT INTO LBDESDAT/LO2478 (IDPTPB, CODCIA, NOMBRE, CATEGR,CAMBIO, PAIS, CIUDAD, DEPATO, ARECHO, AREALT, MARCHO, MARALT,ORNTCN, CANTID, DESCRP) 
            VALUES (". $id .", 1 , '".$data['nombre']."', '".$data['categoria']."','".$data['tipoCambio']."',".$data['pais'].",".$data['ciudad'].", ".$data['departamento'].",".$data['areaAncho'].",
            ".$data['areaAlto'].", ".$data['margenAncho'].", ".$data['margenAlto'].", '".$data['orientacion']."', ".$data['cantidad'].", '".$data['descripcion']."')
            ";
            odbc_exec($this->db->getConnection(), $sqlHeader);
            
        }
        else{
            $id = $data['id'];
            $sqlHeader ="UPDATE LBDESDAT/LO2478
            SET NOMBRE='".$data['nombre']."', 
            CATEGR='".$data['categoria']."', 
            CAMBIO='".$data['tipoCambio']."', 
            PAIS=  '".$data['pais']."', 
            CIUDAD='".$data['ciudad']."', 
            DEPATO='".$data['departamento']."', 
            ARECHO='".$data['areaAncho']."', 
            AREALT='".$data['areaAlto']."', 
            MARCHO='".$data['margenAncho']."', 
            MARALT='".$data['margenAlto']."',
            ORNTCN='".$data['orientacion']."', 
            CANTID='".$data['cantidad']."', 
            DESCRP='".$data['descripcion']."'
            WHERE IDPTPB = $id";
            odbc_exec($this->db->getConnection(), $sqlHeader);
        }


        $this->insertMateriales($data['materiales'],$id,$data['insert']);
        $this->insertCatalogos($data['catalogo'],$id,$data['insert']);
        $this->insertURL($data['imagenes'],$id,$data['insert']);
        return ["code" => 200, "id" => $id]; 
    }
    public function insertMateriales(array $data, int $idHeader,bool $isInsert){
        if(!$isInsert){
            $sqlEliminarDetalles="DELETE LBDESDAT/LO2479
            WHERE IDPTPB = $idHeader";
            odbc_exec($this->db->getConnection(), $sqlEliminarDetalles);
        }
        foreach ($data as $value) {
            $sqlDetalle = "INSERT INTO LBDESDAT/LO2479 (TIPO, CODIGO, IDPTPB)
            VALUES(".$value['tipo'].", ".$value['codigo'].", $idHeader)";



            odbc_exec($this->db->getConnection(), $sqlDetalle);
        }
    }
    public function insertCatalogos(array $data,$idHeader,bool $isInsert){
        if(!$isInsert){
            $sqlEliminarDetalles="DELETE LBDESDAT/LO2482
            WHERE IDPTPB = $idHeader";
            odbc_exec($this->db->getConnection(), $sqlEliminarDetalles);
        }
        foreach ($data as $value) {
            $sqlDetalle = "INSERT INTO LBDESDAT/LO2482 (IDCTLG, IDPTPB)
            VALUES(".$value.", ".$idHeader.")";
            odbc_exec($this->db->getConnection(), $sqlDetalle);
        }
    }
    public function insertURL(array $data,$idHeader,bool $isInsert){
        if(!$isInsert){
            $sqlEliminarDetalles="DELETE LBDESDAT/LO2480
            WHERE IDPTPB = $idHeader";
            odbc_exec($this->db->getConnection(), $sqlEliminarDetalles);
        }
        $folder = "E:/Documentos/Portafolio/Publicitario/$idHeader";
        $this -> deleteDocs($folder);
        $folder = "$folder/";

        foreach ($data as $value) {
            $fileName = $value["nombre"];
            $base64 = $value["base64"];
            if ($value != "") {
                if (!file_exists($folder)) {
                    mkdir($folder, 0777, true);
                }
                $fileData = $this -> saveDoc($fileName, $base64, $folder,$idHeader);
                if($fileData != false){
                    $sqlDetalle = "INSERT INTO LBDESDAT/LO2480 (URL, NMBDCM,IDPTPB) 
                    VALUES('$fileData[0]','$fileData[1]', $idHeader)";
                    odbc_exec($this->db->getConnection(), $sqlDetalle);
                }
            }
        }
    }
    public function delete(string $id): array {

        $sqlEliminarHeader= "DELETE LBDESDAT/LO2478 WHERE IDPTPB = $id";
        $sqlEliminarDetalleMateriales= "DELETE LBDESDAT/LO2479 WHERE IDPTPB = $id";
        $sqlEliminarDetalleCatalogos= "DELETE LBDESDAT/LO2482 WHERE IDPTPB = $id";
        $sqlEliminarDetalleURL= "DELETE LBDESDAT/LO2480 WHERE IDPTPB = $id";
        odbc_exec($this->db->getConnection(), $sqlEliminarHeader);
        odbc_exec($this->db->getConnection(), $sqlEliminarDetalleMateriales);
        odbc_exec($this->db->getConnection(), $sqlEliminarDetalleCatalogos);
        odbc_exec($this->db->getConnection(), $sqlEliminarDetalleURL);

        return ["code" => 200, "id" => $id];     
    }
    
    function saveDoc($fileName, $base64Image, $destinationFolder, $idHeader)
    {
        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));
        $counter = 1;
        $newFileName = "$idHeader-$fileName";

        while (file_exists("$destinationFolder/$fileName" )) {
            $newFileName = "$idHeader-$counter-$fileName";
            $counter++;
        }

        $filePath =  "$destinationFolder/$newFileName" ;
        $fileSaved = file_put_contents($filePath, $imageData);
        $filePath = "/Documentos/Portafolio/Publicitario/$idHeader/$newFileName";

        if ($fileSaved !== false) {
            return [$filePath,$newFileName];
        } else {
            return false;
        }
    }

    function deleteDocs(string $folder){
        if (is_dir($folder)) {
            $items = array_diff(scandir($folder), ['.', '..']);

            foreach ($items as $item) {
                $itemRuta = $folder . DIRECTORY_SEPARATOR . $item;

                if (is_dir( $itemRuta)) {
                    $this -> deleteDocs($itemRuta);
                } else {
                    unlink($itemRuta);
                }
            }
            rmdir($folder);
        }
    }

  function changeImgs(array $data)
{
    $tieneID     = isset($data['id']);
    $tieneNombre = isset($data['name']);
    $tieneIMG    = isset($data['newImg']);

    $id          = $data['id'] ?? null;
    $imgOldName  = $data['name'] ?? null;
    $newImg      = $data['newImg'] ?? null;

    $folder      = "E:/Documentos/Portafolio/Publicitario/$id";
    $itemRuta    = "$folder/$imgOldName";

    if ($tieneID && $tieneNombre) {
        $sql = "DELETE LBDESDAT/LO2480 WHERE IDPTPB = $id AND NMBDCM = '$imgOldName'";
        odbc_exec($this->db->getConnection(), $sql);
        if (file_exists($itemRuta)) {
            unlink($itemRuta);
        }
    }

    if ($tieneID && $tieneIMG) {
        $fileName = $newImg["nombre"];
        $base64   = $newImg["base64"];

        $fileData = $this->saveDoc($fileName, $base64, "$folder/", $id);
        if ($fileData) {
            $sqlDetalle = "INSERT INTO LBDESDAT/LO2480 (URL, NMBDCM, IDPTPB)
                           VALUES ('$fileData[0]', '$fileData[1]', $id)";
            odbc_exec($this->db->getConnection(), $sqlDetalle);
        }
    }

    return [
        "code" => 200,
        "data" => $newImg["nombre"] ?? $imgOldName ?? null
    ];
}
}