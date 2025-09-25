<?php  

require_once "SQLServer.php";

class AuditoriaExpForm {

    // ATRIBUTOS
    private $_IdExpAuditoria;
    private $_Usuario;
    private $_IdExpForm;
    private $_Fecha;
    private $_IdAccion;

   
    public function getIdExpAuditoria() {
        return $this->_IdExpAuditoria;
    }
    public function getUsuario() {
        return $this->_Usuario;
    }
    public function setUsuario($_Usuario) {
        $this->_Usuario = $_Usuario;
        return $this;
    }
    public function getIdExpForm() {
        return $this->_IdExpForm;
    }
    public function setIdExpForm($_IdExpForm) {
        $this->_IdExpForm = $_IdExpForm;
        return $this;
    }
    public function getFecha() {
        return $this->_Fecha;
    }
    public function setFecha($_Fecha) {
        $this->_Fecha = $_Fecha;
        return $this;
    }
    public function getIdAccion() {
        return $this->_IdAccion;
    }
    public function setIdAccion($_IdAccion) {
        $this->_IdAccion = $_IdAccion;
        return $this;
    }


    // CREAR OBJETO Auditoria
    private static function _crearAuditoriaExpForm($datos) {
        $audExpForm = new AuditoriaExpForm();
        
        if (isset($datos["IdExpAuditoria"])) {
            $audExpForm->_IdExpAuditoria = $datos["IdExpAuditoria"];
            $audExpForm->_Usuario = $datos["Usuario"];
            $audExpForm->_IdExpForm = $datos["IdExpForm"];
            $audExpForm->_Fecha = $datos["Fecha"];
            $audExpForm->_IdAccion = $datos["IdAccion"];
           
        return $audExpForm;
        }
    }


    // GUARDAR
    public function guardar() {
        $database = new SQlServer();

        $sql = "INSERT INTO AuditoriasExpForm( "
                ."Usuario, IdExpForm, Fecha, IdAccion "
            .") "

            ."VALUES( "
                ."{$this->_Usuario}, {$this->_IdExpForm}, '{$this->_Fecha}',  {$this->_IdAccion} "
            .")";
 
        $database->insertar($sql);
    }
}

?>