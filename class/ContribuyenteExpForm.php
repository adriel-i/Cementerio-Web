<?php  

require_once "SQLServer.php";

class ContribuyenteExpForm {

    // ATRIBUTOS
    private $_IdConExpForm;
    private $_IdContribuyente;
    private $_IdExpForm;
    private $_IdTipoCon;
   
    public function getIdConExpForm() {
        return $this->_IdConExpForm;
    }
    public function getIdContribuyente() {
        return $this->_IdContribuyente;
    }
    public function setIdContribuyente($_IdContribuyente) {
        $this->_IdContribuyente = $_IdContribuyente;
        return $this;
    }
    public function getIdExpForm() {
        return $this->_IdExpForm;
    }
    public function setIdExpForm($_IdExpForm) {
        $this->_IdExpForm = $_IdExpForm;
        return $this;
    }
    public function getIdTipoCon() {
        return $this->_IdTipoCon;
    }
    public function setIdTipoCon($_IdTipoCon) {
        $this->_IdTipoCon = $_IdTipoCon;
        return $this;
    }


    // CREAR OBJETO CONTRIBUYENTE
    private static function _crearConExpForm($datos) {
        $conExpForm = new ContribuyenteExpForm();
        
        if (isset($datos["IdConExpForm"])) {
            $conExpForm->_IdConExpForm = $datos["IdConExpForm"];
            $conExpForm->_IdContribuyente = $datos["IdContribuyente"];
            $conExpForm->_IdExpForm = $datos["IdExpForm"];
            $conExpForm->_IdTipoCon = $datos["IdTipoCon"];
           
        return $conExpForm;
        }
    }

    // OBTENER CONTRIBUYENTE POR DNI
    public static function obtenerPorId($id) {

        $sql ="SELECT * " 
            ."FROM Cementerio..ContribuyentesExpForm " 
            ."WHERE IdTipoCon = " . $id ;

        $database = new SQlServer();
        $datos = $database->consultar($sql);

        $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
        $conExpForm = self::_crearConExpForm($registro);
        return $conExpForm;
    }


    // GUARDAR
    public function guardar() {
        $database = new SQlServer();

        $sql = "INSERT INTO ContribuyentesExpForm( "
                ."IdContribuyente, IdExpForm, IdTipoCon "
            .") "

            ."VALUES( "
                ."{$this->_IdContribuyente}, {$this->_IdExpForm}, {$this->_IdTipoCon} "
            .")";
 
        $database->insertar($sql);
    }

    // ELIMINAR
    public function darBaja($idExpForm) {
        $database = new SQlServer();
        $sql = "DELETE FROM ContribuyentesExpForm WHERE idExpForm=" . $idExpForm;

        $database->darBaja($sql);
    }
}

?>