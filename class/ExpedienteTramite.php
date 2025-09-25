<?php  

require_once "SQLServer.php";

class ExpedienteTramite {

    // ATRIBUTOS
    private $_IdExpTra;
    private $_IdTipoTraForm;
    private $_IdExpForm;
   
    public function getIdExpTra() {
        return $this->_IdExpTra;
    }
    public function getIdTipoTraForm() {
        return $this->_IdTipoTraForm;
    }
    public function setIdTipoTraForm($_IdTipoTraForm) {
        $this->_IdTipoTraForm = $_IdTipoTraForm;
        return $this;
    }
    public function getIdExpForm() {
        return $this->_IdExpForm;
    }
    public function setIdExpForm($_IdExpForm) {
        $this->_IdExpForm = $_IdExpForm;
        return $this;
    }


    // CREAR OBJETO CONTRIBUYENTE
    private static function _crearResponsableExpForm($datos) {
        $expTra = new ExpedienteTramite();
        
        if (isset($datos["IdExpTra"])) {
            $expTra->_IdExpTra = $datos["IdExpTra"];
            $expTra->_IdTipoTraForm = $datos["IdTipoTraForm"];
            $expTra->_IdExpForm = $datos["IdExpForm"];
           
        return $expTra;
        }
    }


    // GUARDAR
    public function guardar() {
        $database = new SQlServer();

        $sql = "INSERT INTO ExpedientesTramites( "
                ."IdTipoTraForm, IdExpForm "
            .") "

            ."VALUES( "
                ."{$this->_IdTipoTraForm}, {$this->_IdExpForm}"
            .")";
 
        $database->insertar($sql);
    }

    public function darBaja($idExpForm) {
        $database = new SQlServer();
        $sql = "DELETE FROM ExpedientesTramites WHERE idExpForm=" . $idExpForm;

        $database->darBaja($sql);
    }
}

?>