<?php  

require_once "SQLServer.php";

class ContribuyenteIdentidad {

    // ATRIBUTOS
    private $_Id;
    private $_IdContribuyente;
    private $_Cuim;
    private $_TipoDocumento;
    private $_NroDni;
    private $_Activo;


    // GETTERS Y SETTERS
    public function getId() {
        return $this->_Id;
    }
  
    public function getIdContribuyente() {
        return $this->_IdContribuyente;
    }
    public function setIdContribuyente($_IdContribuyente) {
        $this->_IdContribuyente = $_IdContribuyente;
        return $this;
    }

    public function getCuim() {
        return $this->_Cuim;
    }
    public function setCuim($_Cuim) {
        $this->_Cuim = $_Cuim;
        return $this;
    }

    public function getTipoDocumento() {
        return $this->_TipoDocumento;
    }
    public function setTipoDocumento($_TipoDocumento) {
        $this->_TipoDocumento = $_TipoDocumento;
        return $this;
    }

    public function getNroDni() {
        return $this->_NroDni;
    }
    public function setNroDni($_NroDni) {
        $this->_NroDni = $_NroDni;
        return $this;
    }

    public function getActivo() {
        return $this->_Activo;
    }
    public function setActivo($_Activo) {
        $this->_Activo = $_Activo;
        return $this;
    }


    // GUARDAR
    public function guardar() {
        $database = new SQlServer();

        $sql = "INSERT INTO SeguridadWEB..ContribuyentesIdentidad( "
                ."IdContribuyente, Cuim, TipoDocumento, NroDni, Activo "
            .") "
            ."VALUES ( "
                ."{$this->_IdContribuyente}, '{$this->_Cuim}', {$this->_TipoDocumento}, {$this->_NroDni}, {$this->Activo}"
            .")";

        $database->insertar($sql);
        return True;
    }
}

?>