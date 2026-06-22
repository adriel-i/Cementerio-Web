<?php  

require_once "SQLServer.php"; 

class LocalizacionInhumado
{

    // ATRIBUTOS
    private $IdLocInhumado;
    private $_Ciudad;
    private $_Provincia;
    private $_IdCementerio;
    private $_Sector;
    private $_Solar;
    private $_BajoTierra;
    private $_Lado;
    private $_Fila;
    private $_Tumba;
    private $_Nicho;
    private $_Parcela;
    private $_Nichera;
    private $_Panteon;
    private $_Libre;
    
    // GETTERS Y SETTERS 
    public function getIdLocInhumado() {return $this->IdLocInhumado;}
    public function getCiudad() {return $this->_Ciudad;}
    public function setCiudad($_Ciudad) {$this->_Ciudad = $_Ciudad;return $this;}
    public function getProvincia() {return $this->_Provincia;}
    public function setProvincia($_Provincia) {$this->_Provincia = $_Provincia;return $this;}
    public function getIdCementerio() {return $this->_IdCementerio;}
    public function setIdCementerio($_IdCementerio) {$this->_IdCementerio = $_IdCementerio;return $this;}
    public function getSector() {return $this->_Sector;}
    public function setSector($_Sector) {$this->_Sector = $_Sector;return $this;}
    public function getSolar() {return $this->_Solar;}
    public function setSolar($_Solar) {$this->_Solar = $_Solar;return $this;}
    public function getBajoTierra() {return $this->_BajoTierra;}
    public function setBajoTierra($_BajoTierra) {$this->_BajoTierra = $_BajoTierra;return $this;}
    public function getLado() {return $this->_Lado;}
    public function setLado($_Lado) {$this->_Lado = $_Lado;return $this;}
    public function getFila() {return $this->_Fila;}
    public function setFila($_Fila) {$this->_Fila = $_Fila;return $this;}
    public function getTumba() {return $this->_Tumba;}
    public function setTumba($_Tumba) {$this->_Tumba = $_Tumba;return $this;}
    public function getNicho() {return $this->_Nicho;}
    public function setNicho($_Nicho) {$this->_Nicho = $_Nicho;return $this;}
    public function getParcela() {return $this->_Parcela;}
    public function setParcela($_Parcela) {$this->_Parcela = $_Parcela;return $this;}
    public function getNichera() {return $this->_Nichera;}
    public function setNichera($_Nichera) {$this->_Nichera = $_Nichera;return $this;}
    public function getPanteon() {return $this->_Panteon;}
    public function setPanteon($_Panteon) {$this->_Panteon = $_Panteon;return $this;}
    public function getLibre() {return $this->_Libre;}
    public function setLibre($_Libre) {$this->_Libre = $_Libre;return $this;}


    // CEAR OBJETO
    private static function _crearLocalizacionInhumado($datos)
    {
        if (!$datos) {
            return null;
        }
        $localizacionInhumado = new LocalizacionInhumado();
        $localizacionInhumado->IdLocInhumado = $datos["IdLocInhumado"]; // Propiedad pública o mixta
        $localizacionInhumado->_Ciudad = $datos["Ciudad"] ?? "";
        $localizacionInhumado->_Provincia = $datos["Provincia"] ?? "";
        $localizacionInhumado->_IdCementerio = $datos["IdCementerio"] ?? "";
        $localizacionInhumado->_Sector = $datos["Sector"] ?? "";
        $localizacionInhumado->_Solar = $datos["Solar"] ?? "";
        $localizacionInhumado->_BajoTierra = $datos["BajoTierra"] ?? "";
        $localizacionInhumado->_Lado = $datos["Lado"] ?? "";
        $localizacionInhumado->_Fila = $datos["Fila"] ?? "";
        $localizacionInhumado->_Tumba = $datos["Tumba"] ?? "";
        $localizacionInhumado->_Nicho = $datos["Nicho"] ?? "";
        $localizacionInhumado->_Parcela = $datos["Parcela"] ?? "";
        $localizacionInhumado->_Nichera = $datos["Nichera"] ?? "";
        $localizacionInhumado->_Panteon = $datos["Panteon"] ?? "";
        $localizacionInhumado->_Libre = $datos["Libre"] ?? "";

        return $localizacionInhumado;
    }

    // GUARDAR
    public function guardar()
    {
        $database = new SQLServer();

        $sql = "INSERT INTO LocalizacionesInhumados
                    (Ciudad, Provincia, IdCementerio, Sector, Solar, Lado, Fila, Tumba, Nicho, Parcela, Nichera, Panteon, Libre, BajoTierra)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $params = [
            $this->_Ciudad,
            $this->_Provincia,
            $this->_IdCementerio,
            $this->_Sector,
            $this->_Solar,
            $this->_Lado,
            $this->_Fila,
            $this->_Tumba,
            $this->_Nicho,
            $this->_Parcela,
            $this->_Nichera,
            $this->_Panteon,
            0, // Valor 'Libre'
            $this->_BajoTierra
        ];

        // Ejecutar y obtener el último ID
        $database->query($sql, $params);
        $idLocInhumado = $database->lastInsertId();
        $database->close();
        
        return $idLocInhumado;
    }

    // MODIFICAR
    public function modificar($idLoc)
    {
        $database = new SQLServer();

        $sql = "UPDATE LocalizacionesInhumados
                SET Ciudad = ?, Provincia = ?, IdCementerio = ?, Sector = ?, Solar = ?, Lado = ?,
                    Fila = ?, Tumba = ?, Nicho = ?, Parcela = ?, Nichera = ?, Panteon = ?, BajoTierra = ?
                WHERE IdLocInhumado = ?";

        $params = [
            $this->_Ciudad,
            $this->_Provincia,
            $this->_IdCementerio,
            $this->_Sector,
            $this->_Solar,
            $this->_Lado,
            $this->_Fila,
            $this->_Tumba,
            $this->_Nicho,
            $this->_Parcela,
            $this->_Nichera,
            $this->_Panteon,
            $this->_BajoTierra,
            $idLoc // Parámetro para el WHERE
        ];

        $filasAfectadas = $database->query($sql, $params)->rowCount();
        $database->close();
        
        return $filasAfectadas;
    }

    // OBTENER POR ID
    public static function obtenerPorId($id)
    {
        $sql = "SELECT * FROM Cementerio..LocalizacionesInhumados WHERE IdLocInhumado = ?";

        $database = new SQLServer();
        $registro = $database->query($sql, [$id])->fetch();
        $database->close();

        return self::_crearLocalizacionInhumado($registro);
    }

    // OBTENER POR EXPEDIENTE
    public static function obtenerPorExpediente($idExpForm)
    {
        $sql = "SELECT LI.*
                FROM Cementerio..LocalizacionesInhumados LI
                JOIN Cementerio..ExpedientesFormularios EF ON LI.idLocInhumado = EF.idLocInhumado
                WHERE EF.idExpForm = ?";

        $database = new SQLServer();
        $registro = $database->query($sql, [$idExpForm])->fetch();
        $database->close();

        return self::_crearLocalizacionInhumado($registro);
    }

    // OBTENER POT ID EXPEDIENTE
    public static function obtenerIdPorIdExp($idExpForm)
    {
        $sql = "SELECT LI.IdLocInhumado
                FROM Cementerio..LocalizacionesInhumados LI
                JOIN Cementerio..ExpedientesFormularios EF ON LI.idLocInhumado = EF.idLocInhumado
                WHERE EF.idExpForm = ?";

        $database = new SQLServer();
        // 1. fetchColumn() es la forma más eficiente de obtener un solo valor
        $idLoc = $database->query($sql, [$idExpForm])->fetchColumn();
        $database->close();

        return $idLoc;
    }

    // ELEIMINAR
    public static function darBaja($idLocInhumado)
    {
        $database = new SQLServer();
        $sql = "DELETE FROM Cementerio..LocalizacionesInhumados WHERE idLocInhumado = ?";
        
        $filasAfectadas = $database->query($sql, [$idLocInhumado])->rowCount();
        $database->close();

        return $filasAfectadas > 0; // Devuelve true si se eliminó algo
    }
}






// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||









// require_once "SQLServer.php";

// class LocalizacionInhumado {

//     // ATRIBUTOS
//     private $IdLocInhumado;
//     private $_Ciudad;
//     private $_Provincia;
//     private $_IdCementerio;
//     private $_Sector;
//     private $_Solar;
//     private $_BajoTierra;
//     private $_Lado;
//     private $_Fila;
//     private $_Tumba;
//     private $_Nicho;
//     private $_Parcela;
//     private $_Nichera;
//     private $_Panteon;
//     private $_Libre;


//     public function getIdLocInhumado() {
//         return $this->IdLocInhumado;
//     }
//     public function getCiudad() {
//         return $this->_Ciudad;
//     }
//     public function setCiudad($_Ciudad) {
//         $this->_Ciudad = $_Ciudad;
//         return $this;
//     }
//     public function getProvincia() {
//         return $this->_Provincia;
//     }
//     public function setProvincia($_Provincia) {
//         $this->_Provincia = $_Provincia;
//         return $this;
//     }
//     public function getIdCementerio() {
//         return $this->_IdCementerio;
//     }
//     public function setIdCementerio($_IdCementerio) {
//         $this->_IdCementerio = $_IdCementerio;
//         return $this;
//     }
//     public function getSector() {
//         return $this->_Sector;
//     }
//     public function setSector($_Sector) {
//         $this->_Sector = $_Sector;
//         return $this;
//     }
//     public function getSolar() {
//         return $this->_Solar;
//     }
//     public function setSolar($_Solar) {
//         $this->_Solar = $_Solar;
//         return $this;
//     }
//     public function getBajoTierra() {
//         return $this->_BajoTierra;
//     }
//     public function setBajoTierra($_BajoTierra) {
//         $this->_BajoTierra = $_BajoTierra;
//         return $this;
//     }
//     public function getLado() {
//         return $this->_Lado;
//     }
//     public function setLado($_Lado) {
//         $this->_Lado = $_Lado;
//         return $this;
//     }
//     public function getFila() {
//         return $this->_Fila;
//     }
//     public function setFila($_Fila) {
//         $this->_Fila = $_Fila;
//         return $this;
//     }
//     public function getTumba() {
//         return $this->_Tumba;
//     }
//     public function setTumba($_Tumba) {
//         $this->_Tumba = $_Tumba;
//         return $this;
//     }
//     public function getNicho() {
//         return $this->_Nicho;
//     }
//     public function setNicho($_Nicho) {
//         $this->_Nicho = $_Nicho;
//         return $this;
//     }
//     public function getParcela() {
//         return $this->_Parcela;
//     }
//     public function setParcela($_Parcela) {
//         $this->_Parcela = $_Parcela;
//         return $this;
//     }
//     public function getNichera() {
//         return $this->_Nichera;
//     }
//     public function setNichera($_Nichera) {
//         $this->_Nichera = $_Nichera;
//         return $this;
//     }
//     public function getPanteon() {
//         return $this->_Panteon;
//     }
//     public function setPanteon($_Panteon) {
//         $this->_Panteon = $_Panteon;
//         return $this;
//     }
//     public function getLibre() {
//         return $this->_Libre;
//     }
//     public function setLibre($_Libre) {
//         $this->_Libre = $_Libre;
//         return $this;
//     }


//     // CREAR OBJETO CONTRIBUYENTE
//     private static function _crearLocalizacionInhumado($datos) {
//         $localizacionInhumado = new LocalizacionInhumado();
        
//         if (isset($datos["IdLocInhumado"])) {
//             $localizacionInhumado->IdLocInhumado = $datos["IdLocInhumado"];
//             $localizacionInhumado->_Ciudad = $datos["Ciudad"]?? "";
//             $localizacionInhumado->_Provincia = $datos["Provincia"]?? "";
//             $localizacionInhumado->_IdCementerio = $datos["IdCementerio"]?? "";
//             $localizacionInhumado->_Sector = $datos["Sector"]?? "";
//             $localizacionInhumado->_Solar = $datos["Solar"]?? "";
//             $localizacionInhumado->_BajoTierra = $datos["BajoTierra"]?? "";
//             $localizacionInhumado->_Lado = $datos["Lado"]?? "";
//             $localizacionInhumado->_Fila = $datos["Fila"]?? "";
//             $localizacionInhumado->_Tumba = $datos["Tumba"]?? "";
//             $localizacionInhumado->_Nicho = $datos["Nicho"]?? "";
//             $localizacionInhumado->_Parcela = $datos["Parcela"]?? "";
//             $localizacionInhumado->_Nichera = $datos["Nichera"]?? "";
//             $localizacionInhumado->_Panteon = $datos["Panteon"]?? "";
//             $localizacionInhumado->_Libre = $datos["Libre"]?? "";

//         return $localizacionInhumado;
//         }
//     }


//     // GUARDAR
//     public function guardar() {
//         $database = new SQlServer();

//         $sql = "INSERT INTO "
//             ."LocalizacionesInhumados( "
//                 ."Ciudad, Provincia, IdCementerio, Sector, Solar, Lado, Fila, Tumba, Nicho, Parcela, Nichera, Panteon, Libre, BajoTierra"
//             .") "
//             ."VALUES ( "
//                 ."'{$this->_Ciudad}', '{$this->_Provincia}', {$this->_IdCementerio}, '{$this->_Sector}', "
//                 ."'{$this->_Solar}', '{$this->_Lado}', '{$this->_Fila}', '{$this->_Tumba}', '{$this->_Nicho}', '{$this->_Parcela}','{$this->_Nichera}','{$this->_Panteon}', 0, '{$this->_BajoTierra}' "
//             .")";
//         // INSERTO Y RECUPERO ID
//         $idLocInhumado = $database->insertar($sql);
//         return $idLocInhumado;
//     }

//     // MODIFICAR
//     public function modificar($idLoc) {
//         $database = new SQlServer();

//         $sql = "UPDATE LocalizacionesInhumados "
//             ."SET Ciudad = '{$this->_Ciudad}', Provincia = '{$this->_Provincia}', IdCementerio = {$this->_IdCementerio}, Sector = '{$this->_Sector}', Solar = '{$this->_Solar}', Lado = '{$this->_Lado}', Fila = '{$this->_Fila}', Tumba = '{$this->_Tumba}', Nicho = '{$this->_Nicho}', Parcela = '{$this->_Parcela}', Nichera = '{$this->_Nichera}', Panteon = '{$this->_Panteon}', BajoTierra = '{$this->_BajoTierra}' "
//             ."WHERE IdLocInhumado = " . $idLoc;

//         // MODIFICO Y RECUPERO ID
//         $idLocInhumado = $database->actualizar($sql);
//         return $idLocInhumado;
//     }


//     // OBTENER CONTRIBUYENTE POR DNI
//     public static function obtenerPorId($id) {

//         $sql ="SELECT * " 
//             ."FROM Cementerio..LocalizacionesInhumados " 
//             ."WHERE IdLocInhumado = " . $id ;

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $locInhumado = self::_crearLocalizacionInhumado($registro);
//         return $locInhumado;
//     }

//      // OBTENER POR ID EXPEDIENTE
//     public static function obtenerPorExpediente($idExpForm) {

//         $sql ="SELECT LI.IdLocInhumado  " 
//             ."FROM Cementerio..LocalizacionesInhumados LI "
//             ."JOIN Cementerio..ExpedientesFormularios EF ON LI.idLocInhumado = EF.idLocInhumado " 
//             ."WHERE EF.idExpForm = " . $idExpForm ;

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $locInhumado = self::_crearLocalizacionInhumado($registro);
//         return $locInhumado;
//     }


//     // OBTENER POR ID POR ID EXPEDIENTE
//     public static function obtenerIdPorIdExp($idExpForm) {

//         $sql ="SELECT LI.IdLocInhumado  " 
//             ."FROM Cementerio..LocalizacionesInhumados LI "
//             ."JOIN Cementerio..ExpedientesFormularios EF ON LI.idLocInhumado = EF.idLocInhumado " 
//             ."WHERE EF.idExpForm = " . $idExpForm ;

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $idLoc = $registro['IdLocInhumado'];

//         return $idLoc;
//     }

//     // ELIMINAR
//     public function darBaja($idLocInhumado) {
//         $database = new SQlServer();
//         $sql = "DELETE FROM Cementerio..LocalizacionesInhumados WHERE idLocInhumado=" . $idLocInhumado;

//         $database->darBaja($sql);
//     }

// }

?>