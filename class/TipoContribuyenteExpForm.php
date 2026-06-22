<?php  

require_once "SQLServer.php"; 

class TipoContribuyenteExpForm
{

    // ATRIBUTOS
    private $_IdTipoCon;
    private $_Descripcion;

    // GETTERS Y SETTERS
    public function getIdTipoCon() { return $this->_IdTipoCon; }
    public function getDescripcion() { return $this->_Descripcion; }
    public function setDescripcion($_Descripcion) { $this->_Descripcion = $_Descripcion; return $this; }


    // CREAR OBJETO
    private static function _crearTipoContribuyente($datos)
    {
        if (!$datos) {
            return null; // Devuelve null si no hay datos
        }

        $tipoContribuyenteInhumado = new TipoContribuyenteExpForm();
        $tipoContribuyenteInhumado->_IdTipoCon = $datos["IdTipoCon"];
        $tipoContribuyenteInhumado->_Descripcion = $datos["Descripcion"] ?? "";

        return $tipoContribuyenteInhumado;
    }

    // OBTENER TODOS
    public static function obtenerTodos()
    {
        $sql = "SELECT * FROM TiposContribuyentesExpForm WHERE IdTipoCon > ?";

        $database = new SQLServer();
        $registros = $database->query($sql, [1])->fetchAll();
        $database->close();

        $listadoTiposConribuyentes = [];
        foreach ($registros as $registro) {
            $listadoTiposConribuyentes[] = self::_crearTipoContribuyente($registro);
        }

        return $listadoTiposConribuyentes;
    }

    // OBTENER POR ID
    public static function obtenerPorId($id)
    {
        $sql = "SELECT * FROM TiposContribuyentesExpForm WHERE IdTipoCon = ?";

        $database = new SQLServer();
        $registro = $database->query($sql, [$id])->fetch();
        $database->close();

        return self::_crearTipoContribuyente($registro);
    }

    // El método guardar permanece comentado.
    // public function guardar() { ... }
}





// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||






// require_once "SQLServer.php";

// class TipoContribuyenteExpForm {

//     // ATRIBUTOS
//     private $_IdTipoCon;
//     private $_Descripcion;

   
//     public function getIdTipoCon() {
//         return $this->_IdTipoCon;
//     }
//     public function getDescripcion() {
//         return $this->_Descripcion;
//     }
//     public function setDescripcion($_Descripcion) {
//         $this->_Descripcion = $_Descripcion;
//         return $this;
//     }
  

//     // CREAR OBJETO CONTRIBUYENTE
//     private static function _crearTipoContribuyente($datos) {
//         $tipoContribuyenteInhumado = new TipoContribuyenteExpForm();
        
//         if (isset($datos["IdTipoCon"])) {
//             $tipoContribuyenteInhumado->_IdTipoCon = $datos["IdTipoCon"];
//             $tipoContribuyenteInhumado->_Descripcion = $datos["Descripcion"];
           
//         return $tipoContribuyenteInhumado;
//         }
//     }

//     // OBTENER TODOS
//     public static function obtenerTodos()
//     {
//         $sql = "SELECT * FROM TiposContribuyentesExpForm WHERE IdTipoCon > 1";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);
//         $listadoTiposConribuyentes = [];

//         while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
//             $tipo = self::_crearTipoContribuyente($registro);
//             $listadoTiposConribuyentes[] = $tipo;
//         }
//         return $listadoTiposConribuyentes;
//     }

//     // OBTENER CONTRIBUYENTE POR DNI
//     public static function obtenerPorId($id) {

//         $sql ="SELECT * FROM TiposContribuyentesExpForm "
//             ."WHERE IdTipoCon = " . $id ;

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $contribuyente = self::_crearTipoContribuyente($registro);
//         return $contribuyente;
//     }

//     // GUARDAR
//     // public function guardar() {
//     //     $database = new SQlServer();

//     //     $sql = "INSERT INTO ResponsableExpForm "
//     //         ."( "
//     //             ."'Descripcion' "
//     //         .") "
//     //         ."VALUES "
//     //         ."( "
//     //             ."'{$this->_Descripcion}', {$this->_IdExpForm}, {$this->_IdTipoCon} "
//     //         .")";
 
//     //     $database->insertar($sql);
//     // }
// }

?>