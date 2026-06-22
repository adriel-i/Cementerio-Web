<?php  


require_once "SQLServer.php";

class DocumentoExpediente
{

    // ATTRIBUTES
    private $_IdDocExp;
    private $_NombreArchivo;
    private $_Tipo;
    private $_Contenido;
    private $_IdExpForm;

    // GETTERS & SETTERS (No changes here)
    public function getIdDocExp() { return $this->_IdDocExp; }
    public function setIdDocExp($_IdDocExp) { $this->_IdDocExp = $_IdDocExp; return $this; }
    public function getNombreArchivo() { return $this->_NombreArchivo; }
    public function setNombreArchivo($_NombreArchivo) { $this->_NombreArchivo = $_NombreArchivo; return $this; }
    public function getIdExpForm() { return $this->_IdExpForm; }
    public function setIdExpForm($_IdExpForm) { $this->_IdExpForm = $_IdExpForm; return $this; }
    public function getTipo() { return $this->_Tipo; }
    public function setTipo($_Tipo) { $this->_Tipo = $_Tipo; return $this; }
    public function getContenido() { return $this->_Contenido; }
    public function setContenido($_Contenido) { $this->_Contenido = $_Contenido; return $this; }
    
    // CREAR OBJETO
    private static function _crearDocumentoExpediente($datos)
    {
        if (!$datos) {
            return null;
        }
        $docExp = new DocumentoExpediente();
        $docExp->setIdDocExp($datos["IdDocExp"] ?? null);
        $docExp->setNombreArchivo($datos["NombreArchivo"] ?? "");
        $docExp->setTipo($datos["Tipo"] ?? "");
        $docExp->setContenido($datos["Contenido"] ?? "");
        $docExp->setIdExpForm($datos["IdExpForm"] ?? "");
        return $docExp;
    }

    // OBTENER TODOS
    public static function obtenerTodos()
    {
        $sql = "SELECT IdDocExp, NombreArchivo, Tipo, Contenido, IdExpForm FROM Cementerio..DocumentosExpediente ORDER BY NombreArchivo ASC";

        $database = new SQLServer();
        $lista = $database->query($sql)->fetchAll();
        $database->close();

        $documentos = [];
        foreach ($lista as $registro) {
            $documentos[] = self::_crearDocumentoExpediente($registro);
        }
        return $documentos;
    }

    // OBTENER POR ID
    public static function obtenerPorId($id)
    {
        $sql = "SELECT IdDocExp, NombreArchivo, Tipo, Contenido, IdExpForm
                FROM Cementerio..DocumentosExpediente
                WHERE IdDocExp = ?";

        $database = new SQLServer();
        $registro = $database->query($sql, [$id])->fetch();
        $database->close();

        if ($registro && is_resource($registro['Contenido'])) {
            $registro['Contenido'] = stream_get_contents($registro['Contenido']);
        }

        return self::_crearDocumentoExpediente($registro);
    }

    // LISTAR POR EXPEDIENTE
    public static function listarPorExpediente($idExpForm)
    {
        $sql = "SELECT IdDocExp, NombreArchivo, Tipo, Contenido, IdExpForm
                FROM Cementerio..DocumentosExpediente
                WHERE IdExpForm = ?";

        $database = new SQLServer();
        $lista = $database->query($sql, [$idExpForm])->fetchAll();
        $database->close();

        $documentos = [];
        foreach ($lista as $registro) {
            if ($registro && is_resource($registro['Contenido'])) {
                $registro['Contenido'] = stream_get_contents($registro['Contenido']);
            }
            $documentos[] = self::_crearDocumentoExpediente($registro);
        }
        return $documentos;
    }


    // GUARDAR 
    public function guardar()
    {
        // 1. Convertimos el contenido binario a un string Hexadecimal
        //    SQL Server lo entiende si empieza con '0x'
        $hexContenido = '0x' . bin2hex($this->_Contenido);

        // 2. Ya no usamos '?' para el contenido.
        //    Inyectamos el string $hexContenido directamente.
        $sql = "INSERT INTO Cementerio..DocumentosExpediente
                        (NombreArchivo, Tipo, Contenido, IdExpForm)
                    VALUES (?, ?, " . $hexContenido . ", ?)";
        
        $database = new SQLServer();
        $conn = $database->getConexion();

        try {
            $stmt = $conn->prepare($sql);

            // 3. Ahora solo bindeamos 3 parámetros
            $stmt->bindValue(1, $this->_NombreArchivo);
            $stmt->bindValue(2, $this->_Tipo);
            // El parámetro 3 (Contenido) ya no existe, va en el SQL
            $stmt->bindValue(3, $this->_IdExpForm); // Este es ahora el param 3

            $stmt->execute();
            $rowCount = $stmt->rowCount();

        } catch (PDOException $e) {
            // Dejamos el error real visible para depurar
            $errorMsg = $e->getMessage();
            error_log("Error al guardar documento" . $errorMsg);
            die("Un error ocurrió al guardar. <b>Mensaje real:</b> " . $errorMsg);
        }
        
        $database->close();
        return $rowCount > 0;
    }

    // BORRAR POR ID
    public static function darBaja($id)
    {
        $database = new SQLServer();
        $sql = "DELETE FROM Cementerio..DocumentosExpediente WHERE IdDocExp = ?";
        $filasAfectadas = $database->query($sql, [$id])->rowCount();
        $database->close();
        return $filasAfectadas > 0;
    }

    // BORRAR POR ID EXPEDIENTE (borra todos los relacionados con un expediente)
    public static function darBajaPorExp($idExp)
    {
        $database = new SQLServer();
        $sql = "DELETE FROM Cementerio..DocumentosExpediente WHERE idExpForm = ?";
        $filasAfectadas = $database->query($sql, [$idExp])->rowCount();
        $database->close();
        return $filasAfectadas > 0;
    }
}





// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||






// require_once "SQLServer.php";

// class DocumentoExpediente {

//     // ATRIBUTOS
//     private $_IdDocExp;
//     private $_NombreArchivo;
//     private $_Tipo;
//     private $_Contenido;
//     private $_IdExpForm;



//     // GETTERS Y SETTERS
//     public function getIdDocExp() {
//         return $this->_IdDocExp;
//     }
//     public function setIdDocExp($_IdDocExp) {
//         $this->_IdDocExp = $_IdDocExp;
//         return $this;
//     }

//     public function getNombreArchivo() {
//         return $this->_NombreArchivo;
//     }
//     public function setNombreArchivo($_NombreArchivo) {
//         $this->_NombreArchivo = $_NombreArchivo;
//         return $this;
//     }

//     public function getIdExpForm() {
//         return $this->_IdExpForm;
//     }
//     public function setIdExpForm($_IdExpForm) {
//         $this->_IdExpForm = $_IdExpForm;
//         return $this;
//     }

//     public function getTipo() {
//         return $this->_Tipo;
//     }
//     public function setTipo($_Tipo) {
//         $this->_Tipo = $_Tipo;
//         return $this;
//     }

//     public function getContenido() {
//         return $this->_Contenido;
//     }
//     public function setContenido($_Contenido) {
//         $this->_Contenido = $_Contenido;
//         return $this;
//     }

//     // CREAR DE OBJETO
//     private static function _crearDocumentoExpediente($datos) {
//         $docExp = new DocumentoExpediente();

//         if (isset($datos["IdDocExp"])) {
//             $docExp->setIdDocExp($datos["IdDocExp"]);
//         }

//         $docExp->setNombreArchivo($datos["NombreArchivo"] ?? "");
//         $docExp->setTipo($datos["Tipo"] ?? "");
//         $docExp->setContenido($datos["Contenido"] ?? "");
//         $docExp->setIdExpForm($datos["IdExpForm"] ?? "");

//         return $docExp;
//     }


//     // OBTENER TODOS
//     public static function obtenerTodos() {
//         $sql = "SELECT IdDocExp, NombreArchivo, Tipo, Contenido, IdExpForm FROM Cementerio..DocumentosExpediente ORDER BY NombreArchivo ASC";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);
//         $lista = [];

//         while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
//             $docExp = self::_crearDocumentoExpediente($registro);
//             $lista[] = $docExp;
//         }
//         return $lista;
//     }

//     // OBTENER POR ID
//     public static function obtenerPorId($id) {
//         $database = new SQLServer();
//         $conn = $database->getConexion();

//         $sql = "SELECT 
//                     IdDocExp, 
//                     NombreArchivo, 
//                     Tipo, 
//                     Contenido, 
//                     IdExpForm 
//                 FROM Cementerio..DocumentosExpediente 
//                 WHERE IdDocExp = ?";

//         $params = [$id];
//         $stmt = sqlsrv_query($conn, $sql, $params);

//         if ($stmt === false) {
//             die("Error al consultar documento: " . print_r(sqlsrv_errors(), true));
//         }

//         $datos = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

//         if (!$datos) {
//             return null;
//         }

//         sqlsrv_free_stmt($stmt);
//         sqlsrv_close($conn);

//         return self::_crearDocumentoExpediente($datos);
//     }


//     public static function listarPorExpediente($idExpForm) {
//         $database = new SQLServer();
//         $conn = $database->getConexion();

//         $sql = "SELECT 
//                     IdDocExp, 
//                     NombreArchivo, 
//                     Tipo, 
//                     Contenido, 
//                     IdExpForm 
//                 FROM Cementerio..DocumentosExpediente 
//                 WHERE IdExpForm = ?";

//         $params = [$idExpForm];
//         $stmt = sqlsrv_query($conn, $sql, $params);

//         if ($stmt === false) {
//             die("Error al listar documentos: " . print_r(sqlsrv_errors(), true));
//         }

//         $documentos = [];

//         while ($fila = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
//             $documentos[] = self::_crearDocumentoExpediente($fila);
//         }

//         return $documentos;
//     }

//     // GUARDAR
//     public function guardar() {
//         $database = new SQLServer();

//         $sql = "INSERT INTO Cementerio..DocumentosExpediente 
//                 (NombreArchivo, Tipo, Contenido, IdExpForm) 
//                 VALUES (?, ?, ?, ?)";

//         // Asegurar que el contenido sea un recurso (stream)
//         $stream = fopen('php://memory', 'r+');
//         fwrite($stream, $this->_Contenido);
//         rewind($stream);

//         $params = [
//             [$this->_NombreArchivo, SQLSRV_PARAM_IN],
//             [$this->_Tipo, SQLSRV_PARAM_IN],
//             [$stream, SQLSRV_PARAM_IN, SQLSRV_PHPTYPE_STREAM(SQLSRV_ENC_BINARY), SQLSRV_SQLTYPE_VARBINARY('max')],
//             [$this->_IdExpForm, SQLSRV_PARAM_IN]
//         ];

//         $stmt = sqlsrv_prepare($database->getConexion(), $sql, $params);

//         if (!$stmt) {
//             die("Error al preparar: " . print_r(sqlsrv_errors(), true));
//         }

//         if (!sqlsrv_execute($stmt)) {
//             die("Error al ejecutar: " . print_r(sqlsrv_errors(), true));
//         }

//         fclose($stream);

//         return true;
//     }


//     // ELIMINAR
//     public function darBaja($id) {
//         $database = new SQlServer();
//         $sql = "DELETE FROM Cementerio..DocumentosExpediente WHERE IdDocExp=" . $id;

//         // echo($sql);
//         // exit();
//         $database->darBaja($sql);
//     }


//     // ELIMINAR
//     public function darBajaPorExp($idExp) {
//         $database = new SQlServer();
//         $sql = "DELETE FROM Cementerio..DocumentosExpediente WHERE idExpForm=" . $idExp;

//         $database->darBaja($sql);
//     }

// }

?>