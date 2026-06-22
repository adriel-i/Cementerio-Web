<?php    

class SQLServer
{
    /**
     * @var PDO|null La instancia de la conexión PDO.
     */
    private ?PDO $_conexion = null;

    /**
     * @var PDOStatement|null El último statement preparado.
     */
    private ?PDOStatement $_stmt = null;

    /**
     * Constructor de la clase. Establece la conexión a la base de datos.
     */
    public function __construct()
    {
        // Conexión a la base de datos principal (Cementerio)
        $serverName = "192.168.0.4";
        $database = "Cementerio";
        $uid = "airala";
        $pwd = "muni1234";

        $dsn = "sqlsrv:server=$serverName;database=$database";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        try {
            $this->_conexion = new PDO($dsn, $uid, $pwd, $options);
        } catch (PDOException $e) {
            error_log("Error de conexión (SQLServer): " . $e->getMessage());
            die("Error de conexión a la base de datos principal.");
        }
    }

    /**
     * Devuelve la instancia de la conexión PDO.
     * @return PDO|null
     */
    public function getConexion(): ?PDO
    {
        return $this->_conexion;
    }

    /**
     * Prepara y ejecuta una consulta SQL con parámetros.
     * @return self
     */
    public function query(string $sql, array $params = []): self
    {
        try {
            $this->_stmt = $this->_conexion->prepare($sql);
            $this->_stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Error en la consulta (SQLServer): " . $e->getMessage());
            die("Ocurrió un error al procesar la solicitud.");
        }
        return $this;
    }

    /*
     * Ejecuta un procedimiento almacenado y devuelve todos los resultados.
     */
    public function ejecutarProcedure(string $nombreProcedure, array $parametros = []): array
    {
        $placeholders = implode(", ", array_fill(0, count($parametros), "?"));
        // 'EXEC' es la sintaxis estándar para PDO en SQL Server
        $sql = "EXEC $nombreProcedure $placeholders";

        // Reutilizamos el método query() y devolvemos todos los resultados
        return $this->query($sql, $parametros)->fetchAll();
    }

    /**
     * Obtiene el primer resultado de una consulta.
     * @return array|false
     */
    public function fetch()
    {
        return $this->_stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene todos los resultados de una consulta.
     * @return array
     */
    public function fetchAll(): array
    {
        return $this->_stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene un solo valor (la primera columna de la primera fila).
     * @return mixed|false
     */
    public function fetchColumn()
    {
        return $this->_stmt->fetchColumn();
    }

    /**
     * Devuelve el número de filas afectadas.
     * @return int
     */
    public function rowCount(): int
    {
        return $this->_stmt->rowCount();
    }

    /**
     * Devuelve el ID del último registro insertado.
     * @return string|false
     */
    public function lastInsertId()
    {
        return $this->_conexion->lastInsertId();
    }
    
    /**
     * Cierra la conexión a la base de datos.
     */
    public function close(): void
    {
        $this->_stmt = null;
        $this->_conexion = null;
    }
}



// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||



// class SQLServer {
// // TEST
//     private $_conexion;
// // $pdo = new PDO("mysql:host=localhost;dbname=tu_base;charset=utf8mb4", $usuario, $clave);

//     public function __construct() {
//         $serverName = "192.168.0.4"; 
//         $connectionOptions = array(
//             "Database" => "Cementerio",
//             "UID" => "airala", // Usuario de SQL Server
//             "PWD" => "muni1234", // Contraseña de SQL Server
//             "CharacterSet" => "UTF-8" // Caracteres especiales español
//         );
//         $this->_conexion = sqlsrv_connect($serverName, $connectionOptions);

//         if (!$this->_conexion) {
//             echo "Error de conexión: ";
//             print_r(sqlsrv_errors());
//             die();
//         }
//     }
    
    
//     public function getConexion() {
//         return $this->_conexion;
//     }


//     // PARA CONSULTAS
//     public function consultar($sql) {
//         $stmt = sqlsrv_query($this->_conexion, $sql);
//         if ($stmt === false) {
//             die(print_r(sqlsrv_errors(), true)); // Para depurar errores
//         }

//         return $stmt;
//     }


//     //PARA INSERCIONES
//     public function insertar($sql) {
//         $stmt = sqlsrv_query($this->_conexion, $sql);

//         if ($stmt === false) {
//             die(print_r(sqlsrv_errors(), true));
//         }

//         // Obtener el ID generado
//         $queryID = "SELECT SCOPE_IDENTITY() AS last_id";
//         $stmtID = sqlsrv_query($this->_conexion, $queryID);
        
//         if ($stmtID === false) {
//             die(print_r(sqlsrv_errors(), true));
//         }

//         $row = sqlsrv_fetch_array($stmtID, SQLSRV_FETCH_ASSOC);
//         return $row['last_id'];
//     }


//     // PARA ACTUALIZACIONES
//     public function actualizar($sql) {
//         $stmt = sqlsrv_query($this->_conexion, $sql);

//         if ($stmt === false) {
//             die(print_r(sqlsrv_errors(), true));
//         }

//         // Obtener el ID generado
//         $queryID = "SELECT SCOPE_IDENTITY() AS last_id";
//         $stmtID = sqlsrv_query($this->_conexion, $queryID);
        
//         if ($stmtID === false) {
//             die(print_r(sqlsrv_errors(), true));
//         }

//         $row = sqlsrv_fetch_array($stmtID, SQLSRV_FETCH_ASSOC);
//         return $row['last_id'];
//     }


//     // PARA BAJAS
//     public function darBaja($sql) {
//         sqlsrv_query($this->_conexion, $sql);
//     }


//     // EJECUTAR PROCEDIEMINTO
//     public function ejecutarProcedure($nombreProcedure, $parametros = array()) {
//         // Construir la consulta SQL dinámica
//         $placeholders = implode(", ", array_fill(0, count($parametros), "?"));
//         $sql = "{CALL $nombreProcedure($placeholders)}"; // Llamada al SP dinámico

//         // Ejecutar el Procedure
//         $stmt = sqlsrv_query($this->_conexion, $sql, $parametros);

//         if ($stmt === false) {
//             die(print_r(sqlsrv_errors(), true));
//         }

//         // Obtener resultados si hay filas
//         $resultados = array();
//         while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
//             $resultados[] = $row;
//         }
    
//         // Liberar recursos y cerrar conexión
//         sqlsrv_free_stmt($stmt);
//         sqlsrv_close($this->_conexion);

//         return $resultados;

//     }

//     private function convertirUtf8Recursivo($array) {
//         foreach ($array as $key => $value) {
//             if (is_array($value)) {
//                 $array[$key] = $this->convertirUtf8Recursivo($value);
//             } elseif (is_string($value)) {
//                 if (!mb_check_encoding($value, 'UTF-8')) {
//                     $array[$key] = mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
//                 }
//             }
//         }
//         return $array;
//     }
    
// }

























?>

