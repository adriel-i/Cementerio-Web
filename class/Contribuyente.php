<?php  


require_once "SQLServer.php"; 

class Contribuyente
{
    // ATTRIBUTOS
    private $_IdContribuyente;
    private $_Contribuyente;
    private $_Telefono;
    private $_Domicilio;
    private $_NroDni;
    private $_FechaNacimiento;
    private $_IdTipoPersona;
    private $_Sexo;
    private $_Cuit;
    private $_IdEstadoCivil;
    private $_Mail;
    private $_Origen;

    // GETTERS & SETTERS 
    public function getIdContribuyente() { return $this->_IdContribuyente; }
    public function getNombre() { return $this->_Contribuyente; }
    public function setNombre($_Contribuyente) { $this->_Contribuyente = $_Contribuyente; return $this; }
    public function getTelefono() { return $this->_Telefono; }
    public function setTelefono($_Telefono) { $this->_Telefono = $_Telefono; return $this; }
    public function getDomicilio() { return $this->_Domicilio; }
    public function setDomicilio($_Domicilio) { $this->_Domicilio = $_Domicilio; return $this; }
    public function getNroDni() { return $this->_NroDni; }
    public function setNroDni($_NroDni) { $this->_NroDni = $_NroDni; return $this; }
    public function getFechaNacimiento() { return $this->_FechaNacimiento; }
    public function setFechaNacimiento($_FechaNacimiento) { $this->_FechaNacimiento = $_FechaNacimiento; return $this; }
    public function getIdTipoPersona() { return $this->_IdTipoPersona; }
    public function setIdTipoPersona($_IdTipoPersona) { $this->_IdTipoPersona = $_IdTipoPersona; return $this; }
    public function getSexo() { return $this->_Sexo; }
    public function setSexo($_Sexo) { $this->_Sexo = $_Sexo; return $this; }
    public function getCuit() { return $this->_Cuit; }
    public function setCuit($_Cuit) { $this->_Cuit = $_Cuit; return $this; }
    public function getIdEstadoCivil() { return $this->_IdEstadoCivil; }
    public function setIdEstadoCivil($_IdEstadoCivil) { $this->_IdEstadoCivil = $_IdEstadoCivil; return $this; }
    public function getMail() { return $this->_Mail; }
    public function setMail($_Mail) { $this->_Mail = $_Mail; return $this; }
    public function getOrigen() { return $this->_Origen; }
    public function setOrigen($_Origen) { $this->_Origen = $_Origen; return $this; }

    // CREAR OBJETO
    private static function _crearContribuyente($datos)
    {
        if (!$datos) {
            return null;
        }

        $contribuyente = new Contribuyente();
        $contribuyente->_IdContribuyente = $datos["IdContribuyente"] ?? null;
        $contribuyente->_Contribuyente = $datos["Contribuyente"] ?? "";
        $contribuyente->_Telefono = $datos["Telefono"] ?? "";
        $contribuyente->_Domicilio = $datos["Domicilio"] ?? "";
        $contribuyente->_NroDni = $datos["NroDni"] ?? "";
        $contribuyente->_Cuit = $datos["Cuit"] ?? "";

        return $contribuyente;
    }

    // OBTENER POR DNI
    public static function obtenerPorDNI($dni)
    {
        $sql = "SELECT CI.IdContribuyente, C.Contribuyente, C.Telefono, CD.Domicilio, C.NroDni
                FROM SeguridadWEB..ContribuyentesIdentidad CI
                JOIN SeguridadWEB..Contribuyentes C ON CI.IdContribuyente = C.Id
                LEFT JOIN SeguridadWEB..ContribuyentesDomicilios CD ON CD.IdContribuyente = C.Id
                WHERE CI.NroDni = ? ORDER BY IdContribuyente DESC";

        $database = new SQLServer();
        $registro = $database->query($sql, [$dni])->fetch();
        
        return self::_crearContribuyente($registro);
    }
   
    // OBTENR POR ID
    public static function obtenerPorId($id)
    {
        $sql = "SELECT DISTINCT CD.IdContribuyente, C.Id AS 'IdContribuyente', C.Contribuyente, C.NroDni , C.Telefono, CD.Domicilio
                FROM SeguridadWEB..Contribuyentes C
                LEFT JOIN SeguridadWEB..ContribuyentesDomicilios CD ON CD.IdContribuyente = C.Id
                WHERE C.Id = ?";

        $database = new SQLServer();
        $registro = $database->query($sql, [$id])->fetch();

        return self::_crearContribuyente($registro);
    }


    // OBTENER CONTRIBUYENTE POR DNI
    public static function obtenerPorIdParaLiquidacion($id) {

        $sql ="SELECT DISTINCT CD.IdContribuyente, C.Id AS 'IdContribuyente', C.Contribuyente, C.NroDni , C.Cuit " 
            ."FROM SeguridadWEB..Contribuyentes C " 
            ."LEFT JOIN SeguridadWEB..ContribuyentesDomicilios CD ON CD.IdContribuyente = C.Id "
            ."WHERE C.Id = ?";

        $database = new SQLServer();
        $registro = $database->query($sql, [$id])->fetch();

        return self::_crearContribuyente($registro);
    }



    // GUARDAR
    public function guardar()
    {
        
        $database = new SQLServer();

        $sql = "INSERT INTO SeguridadWEB..Contribuyentes
                    (Contribuyente, FechaNacimiento, Sexo, Cuit, IdTipoPersona, IdEstadoCivil, Mail, Telefono, Origen, NroDni)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $params = [
            $this->_Contribuyente,
            $this->_FechaNacimiento,
            $this->_Sexo,
            $this->_Cuit,
            1, // IdTipoPersona
            $this->_IdEstadoCivil,
            $this->_Mail,
            $this->_Telefono,
            7, // Origen
            $this->_NroDni
        ];

        $database->query($sql, $params);

        $idContribuyente = $database->lastInsertId();

        // ****************************************************************

        $act = (empty($this->_Telefono) || $this->_Telefono == 0) ? 1 : 0;


        $sql = "INSERT INTO SeguridadWEB..ContribuyentesIdentidad
                    (IdContribuyente, CUIM, TipoDocumento, NroDni, Activo)
                VALUES (?, ?, ?, ?, ?)";

        $params = [
            $idContribuyente,
            $this->_Cuit,
            1, // TipoDocuemnto
            $this->_NroDni,
            $act
        ];

        $database->query($sql, $params);

        // ****************************************************************

        return $idContribuyente;
    }

    // MODIFICAR CELULAR
    public function modificarCel($idCon)
    {
        $database = new SQLServer();

        $sql = "UPDATE SeguridadWEB..Contribuyentes
                SET Telefono = ?, Mail = ?
                WHERE Id = ?";
        
        $params = [
            $this->_Telefono,
            $this->_Mail,
            $idCon
        ];

        $filasAfectadas = $database->query($sql, $params)->rowCount();
        
        return $filasAfectadas > 0;
    }
}





// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||







// require_once "SQLServer.php";

// class Contribuyente {

//     // ATRIBUTOS
//     private $_IdContribuyente;
//     private $_Contribuyente;
//     private $_Telefono;
//     private $_Domicilio;
//     private $_NroDni;


//     // *******************************************************************************************
//     private $_FechaNacimiento;
//     private $_IdTipoPersona;
//     private $_Sexo;
//     private $_Cuit;
//     private $_IdEstadoCivil; 
//     private $_Mail;
//     private $_Origen;
//     // *******************************************************************************************
    

//     // GETTERS Y SETTERS
//     public function getIdContribuyente() {
//         return $this->_IdContribuyente;
//     }

//     public function getNombre() {
//         return $this->_Contribuyente;
//     }
//     public function setNombre($_Contribuyente) {
//         $this->_Contribuyente = $_Contribuyente;
//         return $this;
//     }
  
//     public function getTelefono() {
//         return $this->_Telefono;
//     }
//     public function setTelefono($_Telefono) {
//         $this->_Telefono = $_Telefono;
//         return $this;
//     }

//     public function getDomicilio() {
//         return $this->_Domicilio;
//     }
//     public function setDomicilio($_Domicilio) {
//         $this->_Domicilio = $_Domicilio;
//         return $this;
//     }

//     public function getNroDni() {
//         return $this->_NroDni;
//     }
//     public function setNroDni($_NroDni) {
//         $this->_NroDni = $_NroDni;
//         return $this;
//     }

//     // *******************************************************************************************
//     public function getFechaNacimiento() {
//         return $this->_FechaNacimiento;
//     }
//     public function setFechaNacimiento($_FechaNacimiento) {
//         $this->_FechaNacimiento = $_FechaNacimiento;
//         return $this;
//     }

//     public function getIdTipoPersona() {
//         return $this->_IdTipoPersona;
//     }
//     public function setIdTipoPersona($_IdTipoPersona) {
//         $this->_IdTipoPersona = $_IdTipoPersona;
//         return $this;
//     }

//     public function getSexo() {
//         return $this->_Sexo;
//     }
//     public function setSexo($_Sexo) {
//         $this->_Sexo = $_Sexo;
//         return $this;
//     }

//     public function getCuit() {
//         return $this->_Cuit;
//     }
//     public function setCuit($_Cuit) {
//         $this->_Cuit = $_Cuit;
//         return $this;
//     }

//     public function getIdEstadoCivil() {
//         return $this->_IdEstadoCivil;
//     }
//     public function setIdEstadoCivil($_IdEstadoCivil) {
//         $this->_IdEstadoCivil = $_IdEstadoCivil;
//         return $this;
//     }

//     public function getMail() {
//         return $this->_Mail;
//     }
//     public function setMail($_Mail) {
//         $this->_Mail = $_Mail;
//         return $this;
//     }

//     public function getOrigen() {
//         return $this->_Origen;
//     }
//     public function setOrigen($_Origen) {
//         $this->_Origen = $_Origen;
//         return $this;
//     }
//     // *******************************************************************************************


//     // CREAR OBJETO CONTRIBUYENTE
//     private static function _crearContribuyente($datos) {
//         $contribuyente = new Contribuyente();
        
//         if (isset($datos["IdContribuyente"])) {
//             $contribuyente->_IdContribuyente = $datos["IdContribuyente"];
//             $contribuyente->_Contribuyente = $datos["Contribuyente"] ?? "";
//             $contribuyente->_Telefono = $datos["Telefono"] ?? "";
//             $contribuyente->_Domicilio = $datos["Domicilio"] ?? "";
//             $contribuyente->_NroDni = $datos["NroDni"] ?? "";
//             $contribuyente->_Cuit = $datos["Cuit"] ?? "";

//             // $contribuyente->_FechaNacimiento = $datos["FechaNacimiento"] ?? "";

//         return $contribuyente;
//         }
//     }

//     // OBTENER CONTRIBUYENTE POR DNI
//     public static function obtenerPorDNI($dni) {

//         $sql ="SELECT CI.IdContribuyente, C.Contribuyente, C.Telefono, CD.Domicilio, C.NroDni " 
//             ."FROM SeguridadWEB..ContribuyentesIdentidad CI " 
//             ."JOIN SeguridadWEB..Contribuyentes C ON CI.IdContribuyente = C.Id " 
//             ."LEFT JOIN SeguridadWEB..ContribuyentesDomicilios CD ON CD.IdContribuyente = C.Id "
//             ."WHERE CI.NroDni = " . $dni ." ORDER BY IdContribuyente DESC";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $contribuyente = self::_crearContribuyente($registro);
//         return $contribuyente;
//     }


//     // OBTENER CONTRIBUYENTE POR DNI
//     public static function obtenerPorId($id) {

//         $sql ="SELECT DISTINCT CD.IdContribuyente, C.Id AS 'IdContribuyente', C.Contribuyente, C.NroDni , C.Telefono, CD.Domicilio " 
//             ."FROM SeguridadWEB..Contribuyentes C " 
//             ."LEFT JOIN SeguridadWEB..ContribuyentesDomicilios CD ON CD.IdContribuyente = C.Id "
//             ."WHERE C.Id = " . $id ;

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $contribuyente = self::_crearContribuyente($registro);
//         return $contribuyente;
//     }


//     // OBTENER CONTRIBUYENTE POR DNI
//     public static function obtenerPorIdParaLiquidacion($id) {

//         $sql ="SELECT DISTINCT CD.IdContribuyente, C.Id AS 'IdContribuyente', C.Contribuyente, C.NroDni , C.Cuit " 
//             ."FROM SeguridadWEB..Contribuyentes C " 
//             ."LEFT JOIN SeguridadWEB..ContribuyentesDomicilios CD ON CD.IdContribuyente = C.Id "
//             ."WHERE C.Id = " . $id ;

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $contribuyente = self::_crearContribuyente($registro);
//         return $contribuyente;
//     }


//     // EJECUTAR STORED PROCEDURE
//     public function ejecutarProcedimiento($nombreSP, $parametros = []) {
//         $paramString = implode(',', array_fill(0, count($parametros), '?'));
//         $sql = "EXEC $nombreSP $paramString";
//         $stmt = sqlsrv_prepare($this->_conexion, $sql, $parametros);
//         if ($stmt) {
//             sqlsrv_execute($stmt);
//             return $stmt;
//         }
//         return null;
//     }

//     // GUARDAR
//     public function guardar() {
//         $database = new SQlServer();

//         $sql = "INSERT INTO SeguridadWEB..Contribuyentes( "
//                 ."Contribuyente, FechaNacimiento, Sexo, Cuit, IdTipoPersona, IdEstadoCivil, Mail, Telefono, Origen, NroDni "
//             .") "
//             ."VALUES ( "
//                 ."'{$this->_Contribuyente}', '{$this->_FechaNacimiento}', '{$this->_Sexo}', {$this->_Cuit}, 1, {$this->_IdEstadoCivil}, '{$this->_Mail}', '{$this->_Telefono}', 7, {$this->_NroDni}"
//             .")";
//             return $sql;


//         $idCon = $database->insertar($sql);
//         return $idCon;

//     }


//     // GUARDAR
//     public function modificarCel($idCon) {
//         $database = new SQlServer();

//         $sql = "UPDATE SeguridadWEB..Contribuyentes "
//             ."SET Telefono='{$this->_Telefono}', Mail='{$this->_Mail}' "
//             ."WHERE Id = " . $idCon;
            
//         $database->actualizar($sql);
//         return True;
//     }

// }

?>
