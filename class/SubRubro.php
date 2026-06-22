<?php  

require_once "SQLServer.php";

class SubRubro
{

    // ATRIBUTOS
    private $_idSubRubro;
    private $_Descripcion;
    private $_ImporteSujerido;

    // GETTERS Y SETTERS 
    public function getidSubRubro() { return $this->_idSubRubro; }
    public function getDescripcion() { return $this->_Descripcion; }
    public function setDescripcion($_Descripcion) { $this->_Descripcion = $_Descripcion; return $this; }
    public function getImporteSujerido() { return $this->_ImporteSujerido; }
    public function setImporteSujerido($_ImporteSujerido) { $this->_ImporteSujerido = $_ImporteSujerido; return $this; }


    // CREAR OBJETO
    private static function _crearSubRubro($datos)
    {
        if (!$datos) {
            return null;
        }

        $SubRubro = new SubRubro();
        $SubRubro->_idSubRubro = $datos["idSubRubro"];
        $SubRubro->_Descripcion = $datos["Descripcion"] ?? "";
        $SubRubro->_ImporteSujerido = $datos["ImporteSujerido"] ?? "";

        return $SubRubro;
    }

    // OBTENER TODOS
    public static function obtenerTodos()
    {
        $sql = "SELECT idSubRubro, Descripcion, ImporteSujerido
                FROM municipio..RubrosSub
                WHERE idRubro = ?";
        
        $database = new SQLServer();

        $registros = $database->query($sql, [11103])->fetchAll();
        $database->close();

        $lista = [];
        foreach ($registros as $registro) {
            $lista[] = self::_crearSubRubro($registro);
        }

        return $lista;
    }


    // OBTENER POR ID
    public static function obtenerPorId($id)
    {
        $sql = "SELECT idSubRubro, Descripcion, ImporteSujerido
                FROM municipio..RubrosSub
                WHERE idSubRubro = ?";

        $database = new SQLServer();
        $registro = $database->query($sql, [$id])->fetch();
        $database->close();

        return self::_crearSubRubro($registro);
    }
}




// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||






// require_once "SQLServer.php";

// class SubRubro {

//     // ATRIBUTOS
//     private $_idSubRubro;
//     private $_Descripcion;
//     private $_ImporteSujerido;


   
//     public function getidSubRubro() {
//         return $this->_idSubRubro;
//     }
//     public function getDescripcion() {
//         return $this->_Descripcion;
//     }
//     public function setDescripcion($_Descripcion) {
//         $this->_Descripcion = $_Descripcion;
//         return $this;
//     }
//     public function getImporteSujerido() {
//         return $this->_ImporteSujerido;
//     }
//     public function setImporteSujerido($_ImporteSujerido) {
//         $this->_ImporteSujerido = $_ImporteSujerido;
//         return $this;
//     }
  

//     // CREAR OBJETO CONTRIBUYENTE
//     private static function _crearSubRubro($datos) {
//         $SubRubro = new SubRubro();
        
//         if (isset($datos["idSubRubro"])) {
//             $SubRubro->_idSubRubro = $datos["idSubRubro"];
//             $SubRubro->_Descripcion = $datos["Descripcion"];
//             $SubRubro->_ImporteSujerido = $datos["ImporteSujerido"];

//             return $SubRubro;
//         }
//     }

//     // OBTENER TODOS
//     public static function obtenerTodos() {
//         $sql = "SELECT idSubRubro, Descripcion, ImporteSujerido FROM municipio..RubrosSub WHERE idRubro = 11103";
//         $database = new SQlServer();
//         $datos = $database->consultar($sql);
//         $lista = [];

//         while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
//             $reg = self::_crearSubRubro($registro);
//             $lista[] = $reg;
//         }
//         return $lista;
//     }


//     // OBTENER POR ID
//     public static function obtenerPorId($id) {

//         $sql ="SELECT idSubRubro, Descripcion, ImporteSujerido " 
//             ."FROM municipio..RubrosSub " 
//             ."WHERE idSubRubro = " . $id ;

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $reg = self::_crearSubRubro($registro);
//         return $reg;
//     }
// }

?>