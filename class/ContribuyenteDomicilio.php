<?php  

require_once "SQLServer.php";
require_once "Calle.php";
require_once "Barrio.php";
require_once "Provincia.php";

class ContribuyenteDomicilio
{

    private $_Id;
    private $_IdContribuyente;
    private $_CodProv;
    private $_CodBar;
    private $_CodCal;
    private $_Domicilio;
    private $_Altura;

    public $Calle;
    public $Barrio;
    public $Provincia;

    // GETTERS & SETTERS (No changes here)
    public function getId() { return $this->_Id; }
    public function getIdContribuyente() { return $this->_IdContribuyente; }
    public function setIdIdContribuyente($_IdContribuyente) { $this->_IdContribuyente = $_IdContribuyente; return $this; }
    public function getCodProv() { return $this->_CodProv; }
    public function setCodProv($_CodProv) { $this->_CodProv = $_CodProv; return $this; }
    public function getCodBar() { return $this->_CodBar; }
    public function setCodBar($_CodBar) { $this->_CodBar = $_CodBar; return $this; }
    public function getCodCal() { return $this->_CodCal; }
    public function setCodCal($_CodCal) { $this->_CodCal = $_CodCal; return $this; }
    public function getDomicilio() { return $this->_Domicilio; }
    public function setDomicilio($_Domicilio) { $this->_Domicilio = $_Domicilio; return $this; }
    public function getAltura() { return $this->_Altura; }
    public function setAltura($_Altura) { $this->_Altura = $_Altura; return $this; }
    public function getCalle() { return $this->Calle ?? null; }
    public function getBarrio() { return $this->Barrio ?? null; }
    public function getProvincia() { return $this->Provincia ?? null; }

    // CREAR OBJETO
    private static function _crearDomicilio($datos)
    {
        if (!$datos) {
            return null;
        }

        $domicilio = new ContribuyenteDomicilio();
        $domicilio->_Id = $datos["Id"];
        $domicilio->_IdContribuyente = $datos["IdContribuyente"] ?? "";
        $domicilio->_Domicilio = $datos["Domicilio"] ?? "";
        $domicilio->_Altura = $datos["Altura"] ?? "";
        
        $domicilio->Calle = Calle::obtenerPorId($datos['CodCal'] ?? null);
        $domicilio->Barrio = Barrio::obtenerPorId($datos['CodBar'] ?? null);
        $domicilio->Provincia = Provincia::obtenerPorId($datos['CodProv'] ?? null);

        return $domicilio;
    }

    // GUARDAR
    public function guardar()
    {
        $database = new SQLServer();

        $sql = "INSERT INTO SeguridadWEB..ContribuyentesDomicilios
                    (IdContribuyente, CodProv, CodBar, CodCal, Domicilio, Altura)
                VALUES (?, ?, ?, ?, ?, ?)";

        $params = [
            $this->_IdContribuyente,
            38, // Provincia
            $this->_CodBar,
            $this->_CodCal,
            $this->_Domicilio,
            $this->_Altura
        ];
        
        $filasAfectadas = $database->query($sql, $params)->rowCount();
        $database->close();

        return $filasAfectadas > 0;
    }

    // MODIFICAR
    public function modificar($idCon)
    {
        $database = new SQLServer();

        $sql = "UPDATE SeguridadWEB..ContribuyentesDomicilios
                SET CodProv = ?, CodBar = ?, CodCal = ?, Domicilio = ?, Altura = ?
                WHERE IdContribuyente = ?";
        
        $params = [
            38, // Provincia
            $this->_CodBar,
            $this->_CodCal,
            $this->_Domicilio,
            $this->_Altura,
            $idCon // ID para el WHERE
        ];

        $filasAfectadas = $database->query($sql, $params)->rowCount();
        $database->close();

        return $filasAfectadas;
    }

    // OBTENER POR I DONRTIBUYENTE
    public static function obtenerPorIdContribuyente($idContribuyente)
    {
        $sql = "SELECT Id, IdContribuyente, CodProv, CodBar, CodCal, Domicilio, Altura
                FROM SeguridadWEB..ContribuyentesDomicilios
                WHERE IdContribuyente = ?";

        $database = new SQLServer();
        $registro = $database->query($sql, [$idContribuyente])->fetch();
        $database->close();
        
        return self::_crearDomicilio($registro);
    }
}




// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||



// require_once "SQLServer.php";
// require_once "Calle.php";
// require_once "Barrio.php";
// require_once "Provincia.php";


// class ContribuyenteDomicilio {

//     private $_Id;
//     private $_IdContribuyente;
//     private $_CodProv;
//     private $_CodBar;
//     private $_CodCal;
//     private $_Domicilio;
//     private $_Altura;

//     public $Calle;
//     public $Barrio;
//     public $Provincia;

//     // GETTERS Y SETTERS
//     public function getId() {
//         return $this->_Id;
//     }

//     public function getIdContribuyente() {
//         return $this->_IdContribuyente;
//     }
//     public function setIdIdContribuyente($_IdContribuyente) {
//         $this->_IdContribuyente = $_IdContribuyente;
//         return $this;
//     }

//     public function getCodProv() {
//         return $this->_CodProv;
//     }
//     public function setCodProv($_CodProv) {
//         $this->_CodProv = $_CodProv;
//         return $this;
//     }

//     public function getCodBar() {
//         return $this->_CodBar;
//     }
//     public function setCodBar($_CodBar) {
//         $this->_CodBar = $_CodBar;
//         return $this;
//     }

//     public function getCodCal() {
//         return $this->_CodCal;
//     }
//     public function setCodCal($_CodCal) {
//         $this->_CodCal = $_CodCal;
//         return $this;
//     }

//     public function getDomicilio() {
//         return $this->_Domicilio;
//     }
//     public function setDomicilio($_Domicilio) {
//         $this->_Domicilio = $_Domicilio;
//         return $this;
//     }

//     public function getAltura() {
//         return $this->_Altura;
//     }
//     public function setAltura($_Altura) {
//         $this->_Altura = $_Altura;
//         return $this;
//     }

//     public function getCalle() {
//         return $this->Calle ?? null;
//     }

//     public function getBarrio() {
//         return $this->Barrio ?? null;
//     }

//     public function getProvincia() {
//         return $this->Provincia ?? null;
//     }


//     // CREAR OBJETO CONTRIBUYENTE DOMICILIO
//     private static function _crearDomicilio($datos) {
//         $domicilio = new ContribuyenteDomicilio();
        
//         if (isset($datos["Id"])) {
//             $domicilio->_Id = $datos["Id"];
//             $domicilio->_IdContribuyente = $datos["IdContribuyente"] ?? "";
//             $domicilio->_Domicilio = $datos["Domicilio"] ?? "";
//             $domicilio->_Altura = $datos["Altura"] ?? "";
//             $domicilio->Calle = Calle::obtenerPorId($datos['CodCal'] ?? "");
//             $domicilio->Barrio = Barrio::obtenerPorId($datos['CodBar'] ?? "");
//             $domicilio->Provincia = Provincia::obtenerPorId($datos['CodProv'] ?? "");

//             return $domicilio;
//         }
//     }

//     // GUARDAR
//     public function guardar() {
//         $database = new SQlServer();

//         $sql = "INSERT INTO SeguridadWEB..ContribuyentesDomicilios( "
//                 ."IdContribuyente, CodProv, CodBar, CodCal, Domicilio, Altura "
//             .") "
//             ."VALUES ( "
//                 ."{$this->_IdContribuyente}, 38, {$this->_CodBar}, {$this->_CodCal}, '{$this->_Domicilio}', {$this->_Altura} "
//             .")";
            
//         $database->insertar($sql);
//         return True;
//     }


//     // GUARDAR
//     public function modificar($idCon) {
//         $database = new SQlServer();

//         $sql = "UPDATE SeguridadWEB..ContribuyentesDomicilios "
//             ."SET CodProv=38, CodBar={$this->_CodBar}, CodCal={$this->_CodCal}, Domicilio ='{$this->_Domicilio}', Altura={$this->_Altura} "
//             ."WHERE IdContribuyente = " . $idCon;
            
//         echo($sql);
//         exit();
//         // $idDom = $database->actualizar($sql);
//         return $idDom;
//     }


//     // OBTENER DOMICILIO POR ID CONTRIBUYENTE
//     public static function obtenerPorIdContribuyente($idContribuyente) {

//         $sql ="SELECT Id, IdContribuyente, CodProv, CodBar, CodCal, Domicilio, Altura " 
//             ."FROM SeguridadWEB..ContribuyentesDomicilios " 
//             ."WHERE IdContribuyente = " . $idContribuyente ;

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $domicilio = self::_crearDomicilio($registro);
//         return $domicilio;
//     }

// }

?>