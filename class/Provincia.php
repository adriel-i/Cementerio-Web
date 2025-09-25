<?php  

require_once "SQLServer.php";

class Provincia {

    // ATRIBUTOS
    private $_Id;
    private $_Provincia;

    // GETTERS Y SETTERS
    public function getId() {
        return $this->_Id;
    }
  
    public function getProvincia() {
        return $this->_Provincia;
    }
    public function setProvincia($_Provincia) {
        $this->_Provincia = $_Provincia;
        return $this;
    }


    // CREAR OBJETO
    private static function _crearProvincia($datos) {
        $provincia = new Provincia();
        
        if (isset($datos["Id"])) {
            $provincia->_Id = $datos["Id"];
            $provincia->_Provincia = $datos["Provincia"] ?? "";

        return $provincia;
        }
    }

    // OBTENER TODOS
    public static function obtenerTodos() {
        $sql = "SELECT Id, Provincia FROM SeguridadWEB..TipoProvincia ORDER BY Provincia ASC";

        $database = new SQlServer();
        $datos = $database->consultar($sql);
        $listaProvincias = [];

        while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
            $provincia = self::_crearProvincia($registro);
            $listaProvincias[] = $provincia;
        }
        return $listaProvincias;
    }


    // OBTENER POR ID
    public static function obtenerPorId($id) {

        $sql ="SELECT Id, Provincia " 
            ."FROM SeguridadWEB..TipoProvincia " 
            ."WHERE Id = " . $id ;

        $database = new SQlServer();
        $datos = $database->consultar($sql);

        $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
        $provincia = self::_crearProvincia($registro);
        return $provincia;
    }


}

?>