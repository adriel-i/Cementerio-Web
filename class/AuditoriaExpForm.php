<?php  

require_once "SQLServer.php"; 

class AuditoriaExpForm
{

    // ATRIBUTOS
    private $_IdExpAuditoria;
    private $_Usuario;
    private $_IdExpForm;
    private $_Fecha;
    private $_IdAccion;

    // GETTERS Y SETTERS 
    public function getIdExpAuditoria() { return $this->_IdExpAuditoria; }
    public function getUsuario() { return $this->_Usuario; }
    public function setUsuario($_Usuario) { $this->_Usuario = $_Usuario; return $this; }
    public function getIdExpForm() { return $this->_IdExpForm; }
    public function setIdExpForm($_IdExpForm) { $this->_IdExpForm = $_IdExpForm; return $this; }
    public function getFecha() { return $this->_Fecha; }
    public function setFecha($_Fecha) { $this->_Fecha = $_Fecha; return $this; }
    public function getIdAccion() { return $this->_IdAccion; }
    public function setIdAccion($_IdAccion) { $this->_IdAccion = $_IdAccion; return $this; }


    // CREAR OBJETO
    private static function _crearAuditoriaExpForm($datos)
    {
        if (!$datos) {
            return null;
        }
        $audExpForm = new AuditoriaExpForm();
        $audExpForm->_IdExpAuditoria = $datos["IdExpAuditoria"];
        $audExpForm->_Usuario = $datos["Usuario"];
        $audExpForm->_IdExpForm = $datos["IdExpForm"];
        $audExpForm->_Fecha = $datos["Fecha"];
        $audExpForm->_IdAccion = $datos["IdAccion"];
        return $audExpForm;
    }

    /**
     * GUARDAR (Versión PDO Segura)
     */
    public function guardar()
    {
        $database = new SQLServer();

        // 1. La consulta se escribe con placeholders (?) para cada valor.
        $sql = "INSERT INTO AuditoriasExpForm (Usuario, IdExpForm, Fecha, IdAccion) VALUES (?, ?, ?, ?)";

        // 2. Se crea un array con los valores en el mismo orden que los placeholders.
        $params = [
            $this->_Usuario,
            $this->_IdExpForm,
            $this->_Fecha,
            $this->_IdAccion
        ];

        // 3. Ejecuto consulta, el método rowCount() nos dirá si la inserción fue exitosa (debería ser 1).
        $filasAfectadas = $database->query($sql, $params)->rowCount();
        
        // Cierro conexion
        $database->close();

        // devolver true
        return $filasAfectadas > 0;
    }
}



// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||



// require_once "SQLServer.php";

// class AuditoriaExpForm {

//     // ATRIBUTOS
//     private $_IdExpAuditoria;
//     private $_Usuario;
//     private $_IdExpForm;
//     private $_Fecha;
//     private $_IdAccion;

   
//     public function getIdExpAuditoria() {
//         return $this->_IdExpAuditoria;
//     }
//     public function getUsuario() {
//         return $this->_Usuario;
//     }
//     public function setUsuario($_Usuario) {
//         $this->_Usuario = $_Usuario;
//         return $this;
//     }
//     public function getIdExpForm() {
//         return $this->_IdExpForm;
//     }
//     public function setIdExpForm($_IdExpForm) {
//         $this->_IdExpForm = $_IdExpForm;
//         return $this;
//     }
//     public function getFecha() {
//         return $this->_Fecha;
//     }
//     public function setFecha($_Fecha) {
//         $this->_Fecha = $_Fecha;
//         return $this;
//     }
//     public function getIdAccion() {
//         return $this->_IdAccion;
//     }
//     public function setIdAccion($_IdAccion) {
//         $this->_IdAccion = $_IdAccion;
//         return $this;
//     }


//     // CREAR OBJETO Auditoria
//     private static function _crearAuditoriaExpForm($datos) {
//         $audExpForm = new AuditoriaExpForm();
        
//         if (isset($datos["IdExpAuditoria"])) {
//             $audExpForm->_IdExpAuditoria = $datos["IdExpAuditoria"];
//             $audExpForm->_Usuario = $datos["Usuario"];
//             $audExpForm->_IdExpForm = $datos["IdExpForm"];
//             $audExpForm->_Fecha = $datos["Fecha"];
//             $audExpForm->_IdAccion = $datos["IdAccion"];
           
//         return $audExpForm;
//         }
//     }


//     // GUARDAR
//     public function guardar() {
//         $database = new SQlServer();

//         $sql = "INSERT INTO AuditoriasExpForm( "
//                 ."Usuario, IdExpForm, Fecha, IdAccion "
//             .") "

//             ."VALUES( "
//                 ."{$this->_Usuario}, {$this->_IdExpForm}, '{$this->_Fecha}',  {$this->_IdAccion} "
//             .")";
 
//         $database->insertar($sql);
//     }
// }

?>