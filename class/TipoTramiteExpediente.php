<?php  

require_once "SQLServer.php";

class TipoTramiteExpediente {

    // ATRIBUTOS
    private $_IdTipoTraForm;
    private $_Descripcion;
    private $_IdSubRubro;


   
    public function getIdTipoTraForm() {
        return $this->_IdTipoTraForm;
    }
    public function getDescripcion() {
        return $this->_Descripcion;
    }
    public function setDescripcion($_Descripcion) {
        $this->_Descripcion = $_Descripcion;
        return $this;
    }
    public function getIdSubRubro() {
        return $this->_IdSubRubro;
    }
    public function setIdSubRubro($_IdSubRubro) {
        $this->_IdSubRubro = $_IdSubRubro;
        return $this;
    }
  

    // CREAR OBJETO CONTRIBUYENTE
    private static function _crearTipoTramiteExpediente($datos) {
        $tipoTramiteExpediente = new TipoTramiteExpediente();
        
        if (isset($datos["IdTipoTraForm"])) {
            $tipoTramiteExpediente->_IdTipoTraForm = $datos["IdTipoTraForm"];
            $tipoTramiteExpediente->_Descripcion = $datos["Descripcion"];
            $tipoTramiteExpediente->_IdSubRubro = $datos["IdSubRubro"];

            return $tipoTramiteExpediente;
        }
    }

    // OBTENER TODOS
    public static function obtenerTodos() {
        $sql = "SELECT * FROM TiposTramitesExpedientes";
        $database = new SQlServer();
        $datos = $database->consultar($sql);
        $listadoTiposTramites = [];

        while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
            $tipoTramite = self::_crearTipoTramiteExpediente($registro);
            $listadoTiposTramites[] = $tipoTramite;
        }
        return $listadoTiposTramites;
    }


    // OBTENER TRAMITES EXPEDIENTE
    public static function obtenerTramitesExpediente($idExpediente) {
        $sql="SELECT EF.IdExpForm, ET.IdTipoTraForm, ETT.Descripcion, ETT.IdSubRubro "
            ."FROM Cementerio..ExpedientesFormularios EF "
            ."JOIN Cementerio..ExpedientesTramites ET ON EF.IdExpForm = ET.IdExpForm "
            ."JOIN Cementerio..TiposTramitesExpedientes ETT ON ET.IdTipoTraForm = ETT.IdTipoTraForm "
            ."WHERE EF.IdExpForm = " . $idExpediente ." "
            ."ORDER BY ETT.IdTipoTraForm ASC";
        $database = new SQlServer();
        $datos = $database->consultar($sql);
        $listaTramites = [];

        while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
            $expediente = self::_crearTipoTramiteExpediente($registro);
            $listaTramites[] = $expediente;
        }
        return $listaTramites;
    }
}

?>