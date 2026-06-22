<?php  

require_once "SQLServer.php";

class TipoEstadoCivil
{

    // ATRIBUTOS
    private $_Id;
    private $_Descripcion;

    // GETTERS Y SETTERS 
    public function getId() { return $this->_Id; }
    public function getDescripcion() { return $this->_Descripcion; }
    public function setDescripcion($_Descripcion) { $this->_Descripcion = $_Descripcion; return $this; }


    // CREAR OBJETO
    private static function _crearEstadoCivil($datos)
    {
        if (!$datos) {
            return null; // Devuelve null si no hay datos
        }
        
        $tipoEstadoCivil = new TipoEstadoCivil();
        $tipoEstadoCivil->_Id = $datos["est_civil"];
        $tipoEstadoCivil->_Descripcion = $datos["desc_est_civil"] ?? "";

        return $tipoEstadoCivil;
    }


    // OBTENER TODOS
    public static function obtenerTodos()
    {
        $sql = "SELECT * FROM SeguridadWEB..TipoEstadoCivil";

        $database = new SQLServer();
        $registros = $database->query($sql)->fetchAll();
        $database->close();

        $lista = [];
        foreach ($registros as $registro) {
            $lista[] = self::_crearEstadoCivil($registro);
        }

        return $lista;
    }
    
    // OBTENER POR ID
    public static function obtenerPorId($id)
    {
        $sql = "SELECT * FROM SeguridadWEB..TipoEstadoCivil WHERE est_civil = ?";

        $database = new SQLServer();
        $registro = $database->query($sql, [$id])->fetch();
        $database->close();

        return self::_crearEstadoCivil($registro);
    }
}




// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||






// require_once "SQLServer.php";

// class TipoEstadoCivil {

//     // ATRIBUTOS
//     private $_Id;
//     private $_Descripcion;


//     // GETTERS Y SETTERS
//     public function getId() {
//         return $this->_Id;
//     }
//     public function getDescripcion() {
//         return $this->_Descripcion;
//     }
//     public function setDescripcion($_Descripcion) {
//         $this->_Descripcion = $_Descripcion;
//         return $this;
//     }


//     // CREAR OBJETO CONTRIBUYENTE
//     private static function _crearEstadoCivil($datos) {
//         $tipoEstadoCivil = new TipoEstadoCivil();
        
//         if (isset($datos["est_civil"])) {
//             $tipoEstadoCivil->_Id = $datos["est_civil"];
//             $tipoEstadoCivil->_Descripcion = $datos["desc_est_civil"];
           
//         return $tipoEstadoCivil;
//         }
//     }


//     // OBTENER TODOS
//     public static function obtenerTodos() {
//         $sql = "SELECT * FROM SeguridadWEB..TipoEstadoCivil";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);
//         $lista = [];

//         while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
//             $tipoEstadoCivil = self::_crearEstadoCivil($registro);
//             $lista[] = $tipoEstadoCivil;
//         }
//         return $lista;
//     }

// }

?>