<?php  

require_once "SQLServer.php";

class TipoContribuyenteExpForm {

    // ATRIBUTOS
    private $_IdTipoCon;
    private $_Descripcion;

   
    public function getIdTipoCon() {
        return $this->_IdTipoCon;
    }
    public function getDescripcion() {
        return $this->_Descripcion;
    }
    public function setDescripcion($_Descripcion) {
        $this->_Descripcion = $_Descripcion;
        return $this;
    }
  

    // CREAR OBJETO CONTRIBUYENTE
    private static function _crearTipoContribuyente($datos) {
        $tipoContribuyenteInhumado = new TipoContribuyenteExpForm();
        
        if (isset($datos["IdTipoCon"])) {
            $tipoContribuyenteInhumado->_IdTipoCon = $datos["IdTipoCon"];
            $tipoContribuyenteInhumado->_Descripcion = $datos["Descripcion"];
           
        return $tipoContribuyenteInhumado;
        }
    }

    // OBTENER TODOS
    public static function obtenerTodos()
    {
        $sql = "SELECT * FROM TiposContribuyentesExpForm WHERE IdTipoCon > 1";

        $database = new SQlServer();
        $datos = $database->consultar($sql);
        $listadoTiposConribuyentes = [];

        while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
            $tipo = self::_crearTipoContribuyente($registro);
            $listadoTiposConribuyentes[] = $tipo;
        }
        return $listadoTiposConribuyentes;
    }

    // OBTENER CONTRIBUYENTE POR DNI
    public static function obtenerPorId($id) {

        $sql ="SELECT * FROM TiposContribuyentesExpForm "
            ."WHERE IdTipoCon = " . $id ;

        $database = new SQlServer();
        $datos = $database->consultar($sql);

        $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
        $contribuyente = self::_crearTipoContribuyente($registro);
        return $contribuyente;
    }

    // GUARDAR
    // public function guardar() {
    //     $database = new SQlServer();

    //     $sql = "INSERT INTO ResponsableExpForm "
    //         ."( "
    //             ."'Descripcion' "
    //         .") "
    //         ."VALUES "
    //         ."( "
    //             ."'{$this->_Descripcion}', {$this->_IdExpForm}, {$this->_IdTipoCon} "
    //         .")";
 
    //     $database->insertar($sql);
    // }
}

?>