<?php    

class SQLServer {
// TEST
    private $_conexion;
// $pdo = new PDO("mysql:host=localhost;dbname=tu_base;charset=utf8mb4", $usuario, $clave);

    public function __construct() {
        $serverName = "192.168.0.4"; 
        $connectionOptions = array(
            "Database" => "Cementerio",
            "UID" => "airala", // Usuario de SQL Server
            "PWD" => "muni1234", // Contraseña de SQL Server
            "CharacterSet" => "UTF-8" // Caracteres especiales español
        );
        $this->_conexion = sqlsrv_connect($serverName, $connectionOptions);

        if (!$this->_conexion) {
            echo "Error de conexión: ";
            print_r(sqlsrv_errors());
            die();
        }
    }
    
    
    public function getConexion() {
        return $this->_conexion;
    }


    // PARA CONSULTAS
    public function consultar($sql) {
        $stmt = sqlsrv_query($this->_conexion, $sql);
        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true)); // Para depurar errores
        }

        return $stmt;
    }


    //PARA INSERCIONES
    public function insertar($sql) {
        $stmt = sqlsrv_query($this->_conexion, $sql);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        // Obtener el ID generado
        $queryID = "SELECT SCOPE_IDENTITY() AS last_id";
        $stmtID = sqlsrv_query($this->_conexion, $queryID);
        
        if ($stmtID === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        $row = sqlsrv_fetch_array($stmtID, SQLSRV_FETCH_ASSOC);
        return $row['last_id'];
    }


    // PARA ACTUALIZACIONES
    public function actualizar($sql) {
        $stmt = sqlsrv_query($this->_conexion, $sql);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        // Obtener el ID generado
        $queryID = "SELECT SCOPE_IDENTITY() AS last_id";
        $stmtID = sqlsrv_query($this->_conexion, $queryID);
        
        if ($stmtID === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        $row = sqlsrv_fetch_array($stmtID, SQLSRV_FETCH_ASSOC);
        return $row['last_id'];
    }


    // PARA BAJAS
    public function darBaja($sql) {
        sqlsrv_query($this->_conexion, $sql);
    }


    // EJECUTAR PROCEDIEMINTO
    public function ejecutarProcedure($nombreProcedure, $parametros = array()) {
        // Construir la consulta SQL dinámica
        $placeholders = implode(", ", array_fill(0, count($parametros), "?"));
        $sql = "{CALL $nombreProcedure($placeholders)}"; // Llamada al SP dinámico

        // Ejecutar el Procedure
        $stmt = sqlsrv_query($this->_conexion, $sql, $parametros);

        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        // Obtener resultados si hay filas
        $resultados = array();
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $resultados[] = $row;
        }
    
        // Liberar recursos y cerrar conexión
        sqlsrv_free_stmt($stmt);
        sqlsrv_close($this->_conexion);

        return $resultados;

    }

    private function convertirUtf8Recursivo($array) {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $array[$key] = $this->convertirUtf8Recursivo($value);
            } elseif (is_string($value)) {
                if (!mb_check_encoding($value, 'UTF-8')) {
                    $array[$key] = mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
                }
            }
        }
        return $array;
    }
    
}

?>

