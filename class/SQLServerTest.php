<?php

/**
 * summary
 */
class SQLServerTest {

     // ************************************************************************************************

    // CONEXION DE TESTING
    private $_conexionTest;

    public function __construct() {
        $serverNAmeTest = "192.168.0.105"; 
        $connectionOptionsTest = array(
            "Database" => "municipio",
            "UID" => "sa", // Usuario de SQL Server
            "PWD" => "dnstuff", // Contraseña de SQL Server
            "CharacterSet" => "UTF-8" // Caracteres especiales español
        );
        $this->_conexionTest = sqlsrv_connect($serverNAmeTest, $connectionOptionsTest);

        if (!$this->_conexionTest) {
            echo "Error de conexión: ";
            print_r(sqlsrv_errors());
            die();
        }
    }


    // PROCEDURE TESTING

    // EJECUTAR PROCEDIEMINTO
    public function ejecutarProcedureTest($nombreProcedure, $parametros = array()) {
        // Construir la consulta SQL dinámica
        $placeholdersTest = implode(", ", array_fill(0, count($parametros), "?"));
        $sqlTest = "{CALL $nombreProcedure($placeholdersTest)}"; // Llamada al SP dinámico

        // Ejecutar el Procedure
        $stmtTest = sqlsrv_query($this->_conexionTest, $sqlTest, $parametros);

        if ($stmtTest === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        // Obtener resultados si hay filas
        $resultadosTest = array();
        while ($rowTest = sqlsrv_fetch_array($stmtTest, SQLSRV_FETCH_ASSOC)) {
            $resultadosTest[] = $rowTest;
        }
    
        // Liberar recursos y cerrar conexión
        sqlsrv_free_stmt($stmtTest);
        sqlsrv_close($this->_conexionTest);

        return $resultadosTest;

    }

    // PARA CONSULTAS
    public function consultar($sqlTest) {
        $stmtTest = sqlsrv_query($this->_conexionTest, $sqlTest);
        if ($stmtTest === false) {
            die(print_r(sqlsrv_errors(), true)); // Para depurar errores
        }

        return $stmtTest;
    }

    // ************************************************************************************************
}
?>