<?php  

require_once "SQLServer.php";

class Barrio {

    // ATRIBUTOS
    private $_Id;
    private $_Detalle;

    // GETTERS Y SETTERS
    public function getId() {
        return $this->_Id;
    }
  
    public function getDetalle() {
        return $this->_Detalle;
    }
    public function setDetalle($_Detalle) {
        $this->_Detalle = $_Detalle;
        return $this;
    }


    // CREAR OBJETO
    private static function _crearBarrio($datos) {
        $barrio = new Barrio();
        
        if (isset($datos["Id"])) {
            $barrio->_Id = $datos["Id"];
            $barrio->_Detalle = $datos["Detalle"] ?? "";

        return $barrio;
        }
    }

    // OBTENER TODOS
    public static function obtenerTodos() {
        $sql = "SELECT Id, Detalle FROM SeguridadWEB..Barrios ORDER BY Detalle ASC";

        $database = new SQlServer();
        $datos = $database->consultar($sql);
        $listaBarrios = [];

        while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
            $barrio = self::_crearBarrio($registro);
            $listaBarrios[] = $barrio;
        }
        return $listaBarrios;
    }


    // OBTENER POR ID
    public static function obtenerPorId($id) {

        $sql ="SELECT Id, Detalle " 
            ."FROM SeguridadWEB..Barrios " 
            ."WHERE Id = " . $id ;

        $database = new SQlServer();
        $datos = $database->consultar($sql);

        $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
        $barrio = self::_crearBarrio($registro);
        return $barrio;
    }


}

?>