<?php  



require_once "SQLServer.php"; 

class Calle
{
   

    // ATTRIBUTOS
    private $_Id;
    private $_Detalle;
    private $_IdcalleCatastro;

    // GETTERS & SETTERS 
    public function getId() { return $this->_Id; }
    public function getDetalle() { return $this->_Detalle; }
    public function setDetalle($_Detalle) { $this->_Detalle = $_Detalle; return $this; }
    public function getIdcalleCatastro() { return $this->_IdcalleCatastro; }
    public function setIdcalleCatastro($_IdcalleCatastro) { $this->_IdcalleCatastro = $_IdcalleCatastro; return $this; }


    // CREAR OBJETO
    private static function _crearCalle($datos)
    {
        if (!$datos) {
            return null;
        }
        
        $calle = new Calle(); // Changed variable name from $barrio to $calle
        $calle->_Id = $datos["Id"];
        $calle->_Detalle = $datos["Detalle"] ?? "";
        $calle->_IdcalleCatastro = $datos["IdcalleCatastro"] ?? "";

        return $calle;
    }

    // OBTENER TODOS
    public static function obtenerTodos()
    {
        $sql = "SELECT Id, Detalle, IdcalleCatastro FROM SeguridadWEB..Calles ORDER BY Detalle ASC";

        $database = new SQLServer();
        $todosLosRegistros = $database->query($sql)->fetchAll();
        $database->close();

        $listaCalles = [];
        foreach ($todosLosRegistros as $registro) {
            $listaCalles[] = self::_crearCalle($registro);
        }

        return $listaCalles;
    }

    // OBTENER POR ID
    public static function obtenerPorId($id)
    {
        $sql = "SELECT Id, Detalle, IdcalleCatastro FROM SeguridadWEB..Calles WHERE Id = ?";

        $database = new SQLServer();
        $registro = $database->query($sql, [$id])->fetch();
        $database->close();

        return self::_crearCalle($registro);
    }
}



// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||





// require_once "SQLServer.php";

// class Calle {

//     // ATRIBUTOS
//     private $_Id;
//     private $_Detalle;
//     private $_IdcalleCatastro;

//     // GETTERS Y SETTERS
//     public function getId() {
//         return $this->_Id;
//     }
  
//     public function getDetalle() {
//         return $this->_Detalle;
//     }
//     public function setDetalle($_Detalle) {
//         $this->_Detalle = $_Detalle;
//         return $this;
//     }

//     public function getIdcalleCatastro() {
//         return $this->_IdcalleCatastro;
//     }
//     public function setIdcalleCatastro($_IdcalleCatastro) {
//         $this->_IdcalleCatastro = $_IdcalleCatastro;
//         return $this;
//     }


//     // CREAR OBJETO
//     private static function _crearCalle($datos) {
//         $barrio = new Calle();
        
//         if (isset($datos["Id"])) {
//             $barrio->_Id = $datos["Id"];
//             $barrio->_Detalle = $datos["Detalle"] ?? "";
//             $barrio->_IdcalleCatastro = $datos["IdcalleCatastro"] ?? "";

//         return $barrio;
//         }
//     }

//     // OBTENER TODOS
//     public static function obtenerTodos()
//     {
//         $sql = "SELECT Id, Detalle, IdcalleCatastro FROM SeguridadWEB..Calles ORDER BY Detalle ASC";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);
//         $listaCalles = [];

//         while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
//             $calle = self::_crearCalle($registro);
//             $listaCalles[] = $calle;
//         }
//         return $listaCalles;
//     }

//     // OBTENER POR ID
//     public static function obtenerPorId($id) {

//         $sql ="SELECT Id, Detalle, IdcalleCatastro " 
//             ."FROM SeguridadWEB..Calles " 
//             ."WHERE Id = " . $id ;

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $calle = self::_crearCalle($registro);
//         return $calle;
//     }

// }

?>