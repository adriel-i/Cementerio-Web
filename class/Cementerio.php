<?php  

require_once "SQLServer.php";

class Cementerio {

    // ATRIBUTOS
    private $_IdCementerio;
    private $_Nombre;

   
    public function getIdCementerio() {
        return $this->_IdCementerio;
    }
    public function getNombre() {
        return $this->_Nombre;
    }
    public function setNombre($_Nombre) {
        $this->_Nombre = $_Nombre;
        return $this;
    }
  

    // CREAR OBJETO CONTRIBUYENTE
    private static function _crearCementerio($datos) {
        $cementerio = new Cementerio();
        
        if (isset($datos["IdCementerio"])) {
            $cementerio->_IdCementerio = $datos["IdCementerio"];
            $cementerio->_Nombre = $datos["Nombre"];
           
        return $cementerio;
        }
    }


    // OBTENER TODOS
    public static function obtenerTodos()
    {
        $sql = "SELECT * FROM Cementerio";

        $database = new SQlServer();
        $datos = $database->consultar($sql);
        $listadoCementerios = [];

        while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
            $cementerio = self::_crearCementerio($registro);
            $listadoCementerios[] = $cementerio;
        }
        return $listadoCementerios;
    }


    // OBTENER CONTRIBUYENTE POR DNI
    public static function obtenerPorId($id) {

        $sql ="SELECT * " 
            ."FROM Cementerio..Cementerio " 
            ."WHERE IdCementerio = " . $id ;

        $database = new SQlServer();
        $datos = $database->consultar($sql);

        $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
        $cementerio = self::_crearCementerio($registro);
        return $cementerio;
    }



    // GUARDAR
    // public function guardar() {
    //     $database = new SQlServer();

    //     $sql = "INSERT INTO ResponsableExpForm "
    //         ."( "
    //             ."'Nombre' "
    //         .") "
    //         ."VALUES "
    //         ."( "
    //             ."'{$this->_Nombre}', {$this->_IdExpForm}, {$this->_IdCementerio} "
    //         .")";
 
    //     $database->insertar($sql);
    // }
}

?>