<?php



class SQLServerTest
{
    private ?PDO $_conexionTest = null;
    private ?PDOStatement $_stmt = null;

    public function __construct()
    {
        $serverNameTest = "192.168.0.105";
        $databaseTest = "municipio";
        $uidTest = "sa";
        $pwdTest = "dnstuff";
        $dsn = "sqlsrv:server=$serverNameTest;database=$databaseTest";
        
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        
        try {
            $this->_conexionTest = new PDO($dsn, $uidTest, $pwdTest, $options);
        } catch (PDOException $e) {
            error_log("Error de conexión (SQLServerTest): " . $e->getMessage());
            die("Error de conexión a la base de datos de test.");
        }
    }

    /**
     * Prepara y ejecuta una consulta SQL estándar (SELECT, UPDATE, INSERT, DELETE).
     * @return self
     */
    public function query(string $sql, array $params = []): self
    {
        try {
            $this->_stmt = $this->_conexionTest->prepare($sql);
            $this->_stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Error en la consulta (SQLServerTest): " . $e->getMessage());
            die("Ocurrió un error al procesar la solicitud.");
        }
        return $this;
    }

    /**
     * Ejecuta un procedimiento almacenado y maneja múltiples conjuntos de resultados.
     */
    public function ejecutarProcedureTest(string $nombreProcedure, array $parametros = []): array
    {
        $placeholders = implode(", ", array_fill(0, count($parametros), "?"));
        $sql = "EXEC $nombreProcedure $placeholders";

        try {
            $stmt = $this->_conexionTest->prepare($sql);
            $stmt->execute($parametros);

            $resultados = [];

            // los SP pueden devolver múltiples "conjuntos de resultados".
            // El INSERT/UPDATE devuelve uno (vacío). El SELECT devuelve otro (con datos).
            // Este bucle avanza hasta que encuentra el conjunto que tiene columnas.
            do {
                if ($stmt->columnCount() > 0) {
                    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }
            } while ($stmt->nextRowset()); // Avanza al siguiente conjunto de resultados

            return $resultados;

        } catch (PDOException $e) {
            error_log("Error en SP (SQLServerTest): " . $e->getMessage());
            die("An error occurred while executing the procedure.");
        }
    }

    /**
     * Obtiene el primer resultado de una consulta (después de usar query()).
     * @return array|false
     */
    public function fetch()
    {
        return $this->_stmt->fetch();
    }

    /**
     * Obtiene todos los resultados de una consulta (después de usar query()).
     * Esta es la línea 70 que estaba fallando.
     * @return array
     */
    public function fetchAll(): array
    {
        // Esta línea fallaba porque _stmt no tenía campos (era un INSERT).
        // El nuevo ejecutarProcedureTest ya no la llama de forma incorrecta.
        return $this->_stmt->fetchAll();
    }

    public function close(): void
    {
        $this->_stmt = null;
        $this->_conexionTest = null;
    }
}





// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||




// /**
//  * summary
//  */
// class SQLServerTest {

//      // ************************************************************************************************

//     // CONEXION DE TESTING
//     private $_conexionTest;

//     public function __construct() {
//         $serverNAmeTest = "192.168.0.105"; 
//         $connectionOptionsTest = array(
//             "Database" => "municipio",
//             "UID" => "sa", // Usuario de SQL Server
//             "PWD" => "dnstuff", // Contraseña de SQL Server
//             "CharacterSet" => "UTF-8" // Caracteres especiales español
//         );
//         $this->_conexionTest = sqlsrv_connect($serverNAmeTest, $connectionOptionsTest);

//         if (!$this->_conexionTest) {
//             echo "Error de conexión: ";
//             print_r(sqlsrv_errors());
//             die();
//         }
//     }


//     // PROCEDURE TESTING

//     // EJECUTAR PROCEDIEMINTO
//     public function ejecutarProcedureTest($nombreProcedure, $parametros = array()) {
//         // Construir la consulta SQL dinámica
//         $placeholdersTest = implode(", ", array_fill(0, count($parametros), "?"));
//         $sqlTest = "{CALL $nombreProcedure($placeholdersTest)}"; // Llamada al SP dinámico

//         // Ejecutar el Procedure
//         $stmtTest = sqlsrv_query($this->_conexionTest, $sqlTest, $parametros);

//         if ($stmtTest === false) {
//             die(print_r(sqlsrv_errors(), true));
//         }

//         // Obtener resultados si hay filas
//         $resultadosTest = array();
//         while ($rowTest = sqlsrv_fetch_array($stmtTest, SQLSRV_FETCH_ASSOC)) {
//             $resultadosTest[] = $rowTest;
//         }
    
//         // Liberar recursos y cerrar conexión
//         sqlsrv_free_stmt($stmtTest);
//         sqlsrv_close($this->_conexionTest);

//         return $resultadosTest;

//     }

//     // PARA CONSULTAS
//     public function consultar($sqlTest) {
//         $stmtTest = sqlsrv_query($this->_conexionTest, $sqlTest);
//         if ($stmtTest === false) {
//             die(print_r(sqlsrv_errors(), true)); // Para depurar errores
//         }

//         return $stmtTest;
//     }

//     // ************************************************************************************************
// }
?>