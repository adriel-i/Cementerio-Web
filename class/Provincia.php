<?php  

require_once "SQLServer.php"; 

class Provincia
{

    // ATRIBUTOS
    private $_Id;
    private $_Provincia;

    // GETTERS Y SETTERS 
    public function getId() { return $this->_Id; }
    public function getProvincia() { return $this->_Provincia; }
    public function setProvincia($_Provincia) { $this->_Provincia = $_Provincia; return $this; }


    // CREAR OBJETO
    private static function _crearProvincia($datos)
    {
        if (!$datos) {
            return null; // Devuelve null si no hay datos
        }

        $provincia = new Provincia();
        $provincia->_Id = $datos["Id"];
        $provincia->_Provincia = $datos["Provincia"] ?? "";

        return $provincia;
    }

    // OBTENER TODOS
    public static function obtenerTodos()
    {
        $sql = "SELECT Id, Provincia FROM SeguridadWEB..TipoProvincia ORDER BY Provincia ASC";

        $database = new SQLServer();
        $todosLosRegistros = $database->query($sql)->fetchAll();
        $database->close();

        $listaProvincias = [];
        foreach ($todosLosRegistros as $registro) {
            $listaProvincias[] = self::_crearProvincia($registro);
        }

        return $listaProvincias;
    }


    // OBTENER POR ID
    public static function obtenerPorId($id)
    {
        $sql = "SELECT Id, Provincia FROM SeguridadWEB..TipoProvincia WHERE Id = ?";

        $database = new SQLServer();
        $registro = $database->query($sql, [$id])->fetch();
        $database->close();

        return self::_crearProvincia($registro);
    }
}





// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||





// require_once "SQLServer.php";

// class Provincia {

//     // ATRIBUTOS
//     private $_Id;
//     private $_Provincia;

//     // GETTERS Y SETTERS
//     public function getId() {
//         return $this->_Id;
//     }
  
//     public function getProvincia() {
//         return $this->_Provincia;
//     }
//     public function setProvincia($_Provincia) {
//         $this->_Provincia = $_Provincia;
//         return $this;
//     }


//     // CREAR OBJETO
//     private static function _crearProvincia($datos) {
//         $provincia = new Provincia();
        
//         if (isset($datos["Id"])) {
//             $provincia->_Id = $datos["Id"];
//             $provincia->_Provincia = $datos["Provincia"] ?? "";

//         return $provincia;
//         }
//     }

//     // OBTENER TODOS
//     public static function obtenerTodos() {
//         $sql = "SELECT Id, Provincia FROM SeguridadWEB..TipoProvincia ORDER BY Provincia ASC";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);
//         $listaProvincias = [];

//         while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
//             $provincia = self::_crearProvincia($registro);
//             $listaProvincias[] = $provincia;
//         }
//         return $listaProvincias;
//     }


//     // OBTENER POR ID
//     public static function obtenerPorId($id) {

//         $sql ="SELECT Id, Provincia " 
//             ."FROM SeguridadWEB..TipoProvincia " 
//             ."WHERE Id = " . $id ;

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $provincia = self::_crearProvincia($registro);
//         return $provincia;
//     }


// }

?>