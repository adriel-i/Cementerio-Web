<?php  


require_once "SQLServer.php";
require_once "LocalizacionInhumado.php";
require_once "Contribuyente.php";
require_once "Cementerio.php";
require_once "ContribuyenteExpForm.php"; 

class Expediente
{

    // ATRIBUTOS
    private $_IdExpForm;
    private $_Letra;
    private $_Numero;
    private $_Anio;
    private $_FecExp;
    private $_FecFallecido;
    private $_Expediente;
    private $_Confirmado;
    private $_Observacion;
    private $_IdExpFormAnterior;
    private $_IdLocInhumado;

    // GETERS Y SETERS
    public function getIdExpForm() {return $this->_IdExpForm;}
    public function getLetra() {return $this->_Letra;}
    public function setLetra($_Letra) {$this->_Letra = $_Letra;return $this;}
    public function getNumero() {return $this->_Numero;}
    public function setNumero($_Numero) {$this->_Numero = $_Numero;return $this;}
    public function getAnio() {return $this->_Anio;}
    public function setAnio($_Anio) {$this->_Anio = $_Anio;return $this;}
    public function getFecExp() {return $this->_FecExp;}
    public function setFecExp($_FecExp) {$this->_FecExp = $_FecExp;return $this;}
    public function getFecFallecido() {return $this->_FecFallecido;}
    public function setFecFallecido($_FecFallecido) {$this->_FecFallecido = $_FecFallecido;return $this;}
    public function getExpediente() {return $this->_Expediente;}
    public function setExpediente($_Expediente) {$this->_Expediente = $_Expediente;return $this;}
    public function getConfirmado() {return $this->_Confirmado;}
    public function setConfirmado($_Confirmado) {$this->_Confirmado = $_Confirmado;return $this;}
    public function getObservacion() {return $this->_Observacion;}
    public function setObservacion($_Observacion) {$this->_Observacion = $_Observacion;return $this;}
    public function getIdExpFormAnterior() {return $this->_IdExpFormAnterior;}
    public function setIdExpFormAnterior($_IdExpFormAnterior) {$this->_IdExpFormAnterior = $_IdExpFormAnterior;return $this;}
    public function getIdLocInhumado() {return $this->_IdLocInhumado;}
    public function setIdLocInhumado($_IdLocInhumado) {$this->_IdLocInhumado = $_IdLocInhumado;return $this;}

    // CREAR OBJETO EXPEDIENTE
    private static function _crearExpediente($datos) {
        $expediente = new Expediente();
        
        if (isset($datos["IdExpForm"])) {
            $expediente->_IdExpForm = $datos['IdExpForm']; 
            $expediente->_Letra = $datos['Letra'] ?? ""; 
            $expediente->_Numero = $datos['Numero'] ?? ""; 
            $expediente->_Anio = $datos['Anio'] ?? ""; 
            $expediente->_FecExp = $datos['FecExp'] ?? ""; 
            $expediente->_FecFallecido = $datos['FecFallecido'] ?? ""; 
            $expediente->_Expediente = $datos['Expediente'] ?? ""; 
            $expediente->_Confirmado = $datos['Confirmado'] ?? ""; 
            $expediente->_Observacion = $datos['Observacion'] ?? "";
            $expediente->_IdExpAnterior = $datos['IdExpAnterior'] ?? ""; 
            $expediente->_IdLocInhumado = $datos['IdLocInhumado'] ?? ""; 

        return $expediente;
        }
    }

    // CREAR OBJETO EXPEDIENTE PARA JOINS
    private static function _crearExpedienteJoin($datos) {
        $expediente = new Expediente();
        
        if (isset($datos["IdExpForm"])) {
            $expediente->_IdExpForm = $datos['IdExpForm']; 
            $expediente->_FecFallecido = $datos['FecFallecido'] ?? ""; 
            $expediente->_FecExp = $datos['FecExp'] ?? ""; 
            $expediente->_Expediente = $datos['Expediente'] ?? "";
            $expediente->_Confirmado = $datos['Confirmado'] ?? ""; 
            $expediente->Contribuyente = Contribuyente::obtenerPorId($datos['Id'] ?? "");
            if (isset($datos['IdLocInhumado'])) {
              $expediente->LocalizacionInhumado = LocalizacionInhumado::obtenerPorId($datos['IdLocInhumado'] ?? "");  
            }
            if (isset($datos['IdCementerio'])) {
            $expediente->Cementerio = Cementerio::obtenerPorId($datos['IdCementerio'] ?? "");
            }
            if (isset($datos['IdTipoCon'])) {
            $expediente->ContribuyenteExpForm = ContribuyenteExpForm::obtenerPorId($datos['IdTipoCon'] ?? "");
            }
        return $expediente;
        }
    }

     // CREAR OBJETO EXPEDIENTE PARA JOINS
    private static function _crearComprobante($datos) {
        $expediente = new Expediente();
        
        if (isset($datos["IdExpForm"])) {
            $expediente->_IdExpForm = $datos['IdExpForm']; 
            $expediente->_FecFallecido = $datos['FecFallecido'] ?? ""; 
            $expediente->_FecExp = $datos['FecExp'] ?? ""; 
            $expediente->_Expediente = $datos['Expediente'] ?? ""; 
            $expediente->_Letra = $datos['Letra'] ?? ""; 
            $expediente->_Numero = $datos['Numero'] ?? ""; 
            $expediente->_Anio = $datos['Anio'] ?? ""; 
            $expediente->_FecExp = $datos['FecExp'] ?? ""; 
            $expediente->_IdExpFormAnterior = $datos['IdExpFormAnterior'] ?? ""; 

            $expediente->Contribuyente = Contribuyente::obtenerPorDNI($datos['NroDni'] ?? "");
            if (isset($datos['IdLocInhumado'])) {
              $expediente->LocalizacionInhumado = LocalizacionInhumado::obtenerPorId($datos['IdLocInhumado'] ?? "");  
            }
            if (isset($datos['IdCementerio'])) {
            $expediente->Cementerio = Cementerio::obtenerPorId($datos['IdCementerio'] ?? "");
            }
            if (isset($datos['IdTipoCon'])) {
            $expediente->ContribuyenteExpForm = ContribuyenteExpForm::obtenerPorId($datos['IdTipoCon'] ?? "");
            }
        return $expediente;
        }
    }


    // CREAR OBJETO EXPEDIENTE PARA JOINS
    private static function _crearLiquidacion($datos) {
        $expediente = new Expediente();
        
        if (isset($datos["IdExpForm"])) {
            $expediente->_IdExpForm = $datos['IdExpForm']; 

            $expediente->Contribuyente = Contribuyente::obtenerPorDNI($datos['NroDni'] ?? "");
        return $expediente;
        }
    }


    // OBTENER  EXPESINTE POR LETRA Y AÑO
    public static function obtenerPorLetraAnio($letra, $anio)
    {
        $sql = "SELECT TOP 1 IdExpForm, Numero
                FROM ExpedientesFormularios
                WHERE Letra = ? AND Anio = ?
                ORDER BY IdExpForm DESC";

        $database = new SQLServer();
        $registro = $database->query($sql, [$letra, $anio])->fetch();
        $database->close();

        return self::_crearExpediente($registro);
    }

    // OBTENER POR EXPEDIENTE
    public static function obtenerPorExpediente($exp)
    {
        $sql = "SELECT TOP 1 IdExpForm
                FROM ExpedientesFormularios
                WHERE Expediente = ?
                ORDER BY IdExpForm DESC";

        $database = new SQLServer();
        $registro = $database->query($sql, [$exp])->fetch();
        $database->close();
        
        return self::_crearExpediente($registro);
    }

    // IOBTENER TODOS LOS EXPEDIENTES
    public static function obtenerTodos()
    {
        $sql = "SELECT EF.IdExpForm, EF.Expediente, EF.FecExp, C.Contribuyente, C.NroDni, C.Id, EF.Confirmado
                FROM Cementerio..ExpedientesFormularios EF
                JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm
                JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente = C.Id
                WHERE CEF.IdTipoCon = ? 
                ORDER BY EF.IdExpForm DESC";

        $database = new SQLServer();
        $registros = $database->query($sql, [1])->fetchAll();
        $database->close();

        $listaExpedientes = [];
        foreach ($registros as $registro) {
            $listaExpedientes[] = self::_crearExpedienteJoin($registro);
        }
        return $listaExpedientes;
    }

    // OBTENER POR ID
    public static function obtenerPorId($idExpediente)
    {
        $sql = "SELECT EF.IdExpForm, EF.Expediente, EF.Confirmado, EF.FecFallecido, EF.IdLocInhumado, C.Contribuyente, C.NroDni, C.Id, LI.IdCementerio, CEF.IdTipoCon
                FROM Cementerio..ExpedientesFormularios EF
                JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm
                JOIN Cementerio..LocalizacionesInhumados LI ON EF.IdLocInhumado = LI.IdLocInhumado
                JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente = C.Id
                WHERE EF.IdExpForm = ?
                ORDER BY CEF.IdTipoCon ASC";

        $database = new SQLServer();
        $registros = $database->query($sql, [$idExpediente])->fetchAll();
        $database->close();

        $listaExpedientes = [];
        foreach ($registros as $registro) {
            $listaExpedientes[] = self::_crearExpedienteJoin($registro);
        }
        return $listaExpedientes;
    }


    // OBTENER DATOS COMPROBANTE
    public static function obtenerDatosComprobante($idExpediente) {
        $sql="SELECT EF.IdExpForm, EF.Expediente, EF.Letra, EF.Numero, EF.Anio, EF.FecFallecido, EF.IdLocInhumado, EF.FecExp, EF.IdExpFormAnterior, C.Contribuyente, C.NroDni, C.Id, LI.IdCementerio, CEF.IdTipoCon  "
            ."FROM Cementerio..ExpedientesFormularios EF "
            ."JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm "
            ."JOIN Cementerio..LocalizacionesInhumados LI ON EF.IdLocInhumado = LI.IdLocInhumado "
            ."JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id "
            ."WHERE EF.IdExpForm = " . $idExpediente ." "
            ."ORDER BY CEF.IdTipoCon ASC";

        $database = new SQLServer();
        $registros = $database->query($sql, [$idExpediente])->fetchAll();
        $database->close();

        $listaExpedientes = [];
        foreach ($registros as $registro) {
            $listaExpedientes[] = self::_crearComprobante($registro);
        }
        return $listaExpedientes;
    }


    // OBTENER DATOS COMPROBANTE
    public static function obtenerDatosLiquidacion($idExpediente) {
        $sql="SELECT EF.IdExpForm, EF.FecExp, C.Contribuyente, C.NroDni, C.Id, CEF.IdTipoCon  "
            ."FROM Cementerio..ExpedientesFormularios EF "
            ."JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm "
            ."JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id "
            ."WHERE EF.IdExpForm = " . $idExpediente ." "
            ."ORDER BY CEF.IdTipoCon ASC";

         $database = new SQLServer();
        $registros = $database->query($sql, [$idExpediente])->fetchAll();
        $database->close();

        $listaExpedientes = [];
        foreach ($registros as $registro) {
            $listaExpedientes[] = self::_crearComprobante($registro);
        }
        return $listaExpedientes;
    }


    // GUARDAR
    public function guardar()
    {
        $sql = "INSERT INTO ExpedientesFormularios
                    (Letra, Numero, Anio, FecExp, FecFallecido, Expediente, Confirmado, Observacion, IdExpFormAnterior, IdLocInhumado)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $params = [
            $this->_Letra,
            $this->_Numero,
            $this->_Anio,
            $this->_FecExp,
            $this->_FecFallecido,
            $this->_Expediente,
            $this->_Confirmado,
            $this->_Observacion,
            $this->_IdExpFormAnterior,
            $this->_IdLocInhumado
        ];

        $database = new SQLServer();
        $database->query($sql, $params);
        $idExpediente = $database->lastInsertId();
        $database->close();

        return $idExpediente;
    }

    // CONFIRMAR EXPEDIENTE
    public function confirmarExpediente($idExp)
    {
        $sql = "UPDATE Cementerio..ExpedientesFormularios
                SET Confirmado = ?
                WHERE IdExpForm = ?";
        
        $params = [
            $this->_Confirmado,
            $idExp
        ];

        $database = new SQLServer();
        $filasAfectadas = $database->query($sql, $params)->rowCount();
        $database->close();

        return $filasAfectadas > 0;
    }

    // ELIMINAR EXPEDIENTE
    public static function darBaja($idExpForm)
    {
        $sql = "DELETE FROM Cementerio..ExpedientesFormularios WHERE idExpForm = ?";
        
        $database = new SQLServer();
        $filasAfectadas = $database->query($sql, [$idExpForm])->rowCount();
        $database->close();
        
        return $filasAfectadas > 0;
    }

    // OBTENER ULTIMO EXPEDIENTE
    public static function obtenerUltimoExp()
    {
        $sql = "SELECT TOP 1 IdExpForm, FecExp, Expediente, Confirmado
                FROM Cementerio.dbo.ExpedientesFormularios ORDER BY IdExpForm DESC";

        $database = new SQLServer();
        $registro = $database->query($sql)->fetch();
        $database->close();
        
        return self::_crearExpediente($registro);
    }
    

        // OBTENER ULTIMO EXPEDIENTE CARGADO
    public static function obtenerFechaPorId($idExp) {
        $sql="SELECT IdExpForm, FecExp FROM Cementerio.dbo.ExpedientesFormularios WHERE IdExpForm =" . $idExp;

        $database = new SQLServer();
        $registro = $database->query($sql)->fetch();
        $database->close();

        return self::_crearExpediente($registro);
    }




    // OBTENER CANTIDAD DE EXPEDIENTE PENDIENTES
    public static function obtenerCantidadExpPend() {
         $sql="SELECT COUNT(EF.IdExpForm) AS Cantidad "
            ."FROM Cementerio..ExpedientesFormularios EF "
            ."JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm "
            ."JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id "
            ."WHERE CEF.IdTipoCon = 1 AND Confirmado = 0";


        $database = new SQLServer();
        $registro = $database->query($sql)->fetch();
        $database->close();

        $valor = $registro['Cantidad'];
        return $valor;
    }

    // OBTENER CANTIDAD DE EXPEDIENTE CONFIRMADOS
    public static function obtenerCantidadExpConf() {
         $sql="SELECT COUNT(EF.IdExpForm) AS Cantidad "
            ."FROM Cementerio..ExpedientesFormularios EF "
            ."JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm "
            ."JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id "
            ."WHERE CEF.IdTipoCon = 1 AND Confirmado = 1";


        $database = new SQLServer();
        $registro = $database->query($sql)->fetch();
        $database->close();

        $valor = $registro['Cantidad'];
        return $valor;
    }



    // OBTENER CANTIDAD DE EXPEDIENTES 
    public static function obtenerCantidadExp()
    {
        $sql = "SELECT COUNT(EF.IdExpForm) AS Cantidad
                FROM Cementerio..ExpedientesFormularios EF
                JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm
                JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente = C.Id
                WHERE CEF.IdTipoCon = ?";

        $database = new SQLServer();
        // fetchColumn() es perfecto para obtener un solo valor de una consulta
        $cantidad = $database->query($sql, [1])->fetchColumn();
        $database->close();
        
        return $cantidad;
    }

}






// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||







// require_once "SQLServer.php";
// require_once "LocalizacionInhumado.php";
// require_once "Contribuyente.php";
// require_once "Cementerio.php";



// class Expediente {

//     // ATRIBUTOS
//     private $_IdExpForm;
//     private $_Letra;
//     private $_Numero;
//     private $_Anio;
//     private $_FecExp;
//     private $_FecFallecido;
//     private $_Expediente;
//     private $_Confirmado;
//     private $_Observacion;
//     private $_IdExpFormAnterior;
//     private $_IdLocInhumado;

//     // public $Contribuyente;


//     public function getIdExpForm() {
//         return $this->_IdExpForm;
//     }
//     public function getLetra() {
//         return $this->_Letra;
//     }
//     public function setLetra($_Letra) {
//         $this->_Letra = $_Letra;
//         return $this;
//     }
//     public function getNumero() {
//         return $this->_Numero;
//     }
//     public function setNumero($_Numero) {
//         $this->_Numero = $_Numero;
//         return $this;
//     }
//     public function getAnio() {
//         return $this->_Anio;
//     }
//     public function setAnio($_Anio) {
//         $this->_Anio = $_Anio;
//         return $this;
//     }
//     public function getFecExp() {
//         return $this->_FecExp;
//     }
//     public function setFecExp($_FecExp) {
//         $this->_FecExp = $_FecExp;
//         return $this;
//     }
//     public function getFecFallecido() {
//         return $this->_FecFallecido;
//     }
//     public function setFecFallecido($_FecFallecido) {
//         $this->_FecFallecido = $_FecFallecido;
//         return $this;
//     }
//     public function getExpediente() {
//         return $this->_Expediente;
//     }
//     public function setExpediente($_Expediente) {
//         $this->_Expediente = $_Expediente;
//         return $this;
//     }
//     public function getConfirmado() {
//         return $this->_Confirmado;
//     }
//     public function setConfirmado($_Confirmado) {
//         $this->_Confirmado = $_Confirmado;
//         return $this;
//     }
//     public function getObservacion() {
//         return $this->_Observacion;
//     }
//     public function setObservacion($_Observacion) {
//         $this->_Observacion = $_Observacion;
//         return $this;
//     }
//     public function getIdExpFormAnterior() {
//         return $this->_IdExpFormAnterior;
//     }
//     public function setIdExpFormAnterior($_IdExpFormAnterior) {
//         $this->_IdExpFormAnterior = $_IdExpFormAnterior;
//         return $this;
//     }
//     public function getIdLocInhumado() {
//         return $this->_IdLocInhumado;
//     }
//     public function setIdLocInhumado($_IdLocInhumado) {
//         $this->_IdLocInhumado = $_IdLocInhumado;
//         return $this;
//     }


//     // CREAR OBJETO EXPEDIENTE
//     private static function _crearExpediente($datos) {
//         $expediente = new Expediente();
        
//         if (isset($datos["IdExpForm"])) {
//             $expediente->_IdExpForm = $datos['IdExpForm']; 
//             $expediente->_Letra = $datos['Letra'] ?? ""; 
//             $expediente->_Numero = $datos['Numero'] ?? ""; 
//             $expediente->_Anio = $datos['Anio'] ?? ""; 
//             $expediente->_FecExp = $datos['FecExp'] ?? ""; 
//             $expediente->_FecFallecido = $datos['FecFallecido'] ?? ""; 
//             $expediente->_Expediente = $datos['Expediente'] ?? ""; 
//             $expediente->_Confirmado = $datos['Confirmado'] ?? ""; 
//             $expediente->_Observacion = $datos['Observacion'] ?? "";
//             $expediente->_IdExpAnterior = $datos['IdExpAnterior'] ?? ""; 
//             $expediente->_IdLocInhumado = $datos['IdLocInhumado'] ?? ""; 

//         return $expediente;
//         }
//     }

//     // CREAR OBJETO EXPEDIENTE PARA JOINS
//     private static function _crearExpedienteJoin($datos) {
//         $expediente = new Expediente();
        
//         if (isset($datos["IdExpForm"])) {
//             $expediente->_IdExpForm = $datos['IdExpForm']; 
//             $expediente->_FecFallecido = $datos['FecFallecido'] ?? ""; 
//             $expediente->_FecExp = $datos['FecExp'] ?? ""; 
//             $expediente->_Expediente = $datos['Expediente'] ?? "";
//             $expediente->_Confirmado = $datos['Confirmado'] ?? ""; 
//             $expediente->Contribuyente = Contribuyente::obtenerPorId($datos['Id'] ?? "");
//             if (isset($datos['IdLocInhumado'])) {
//               $expediente->LocalizacionInhumado = LocalizacionInhumado::obtenerPorId($datos['IdLocInhumado'] ?? "");  
//             }
//             if (isset($datos['IdCementerio'])) {
//             $expediente->Cementerio = Cementerio::obtenerPorId($datos['IdCementerio'] ?? "");
//             }
//             if (isset($datos['IdTipoCon'])) {
//             $expediente->ContribuyenteExpForm = ContribuyenteExpForm::obtenerPorId($datos['IdTipoCon'] ?? "");
//             }
//         return $expediente;
//         }
//     }

//      // CREAR OBJETO EXPEDIENTE PARA JOINS
//     private static function _crearComprobante($datos) {
//         $expediente = new Expediente();
        
//         if (isset($datos["IdExpForm"])) {
//             $expediente->_IdExpForm = $datos['IdExpForm']; 
//             $expediente->_FecFallecido = $datos['FecFallecido'] ?? ""; 
//             $expediente->_FecExp = $datos['FecExp'] ?? ""; 
//             $expediente->_Expediente = $datos['Expediente'] ?? ""; 
//             $expediente->_Expediente = $datos['Expediente'] ?? ""; 
//             $expediente->_Letra = $datos['Letra'] ?? ""; 
//             $expediente->_Numero = $datos['Numero'] ?? ""; 
//             $expediente->_Anio = $datos['Anio'] ?? ""; 
//             $expediente->_FecExp = $datos['FecExp'] ?? ""; 
//             $expediente->_IdExpFormAnterior = $datos['IdExpFormAnterior'] ?? ""; 

//             $expediente->Contribuyente = Contribuyente::obtenerPorDNI($datos['NroDni'] ?? "");
//             if (isset($datos['IdLocInhumado'])) {
//               $expediente->LocalizacionInhumado = LocalizacionInhumado::obtenerPorId($datos['IdLocInhumado'] ?? "");  
//             }
//             if (isset($datos['IdCementerio'])) {
//             $expediente->Cementerio = Cementerio::obtenerPorId($datos['IdCementerio'] ?? "");
//             }
//             if (isset($datos['IdTipoCon'])) {
//             $expediente->ContribuyenteExpForm = ContribuyenteExpForm::obtenerPorId($datos['IdTipoCon'] ?? "");
//             }
//         return $expediente;
//         }
//     }

//     // CREAR OBJETO EXPEDIENTE PARA JOINS
//     private static function _crearLiquidacion($datos) {
//         $expediente = new Expediente();
        
//         if (isset($datos["IdExpForm"])) {
//             $expediente->_IdExpForm = $datos['IdExpForm']; 

//             $expediente->Contribuyente = Contribuyente::obtenerPorDNI($datos['NroDni'] ?? "");
//         return $expediente;
//         }
//     }


//     // OBTENER EXPEDIENTE POR LETRA Y AÑO
//     public static function obtenerPorLetraAnio($letra, $anio) {
//         //  NECESITO EL ID
//         $sql ="SELECT TOP 1 IdExpForm, Numero " 
//             ."FROM ExpedientesFormularios " 
//             ."WHERE Letra = " . "'".$letra."'" . " AND Anio = " . $anio . " "
//             ."ORDER BY IdExpForm DESC";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $expediente = self::_crearExpediente($registro);
//         return $expediente;
//     }


//     // OBTENER EXPEDIENTE POR EXPEDIENTE
//     public static function obtenerPorExpediente($exp) {

//         $sql ="SELECT TOP 1 IdExpForm  " 
//             ."FROM ExpedientesFormularios " 
//             ."WHERE Expediente = "."'".$exp."' "." " 
//             ."ORDER BY IdExpForm DESC ";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $expediente = self::_crearExpediente($registro);
//         return $expediente;
//     }

    
//     // OBTENER TODOS EXPEDIENTES
//     public static function obtenerTodos() {
//         $sql="SELECT EF.IdExpForm, EF.Expediente, EF.FecExp, C.Contribuyente, C.NroDni, C.Id, EF.Confirmado "
//             ."FROM Cementerio..ExpedientesFormularios EF "
//             ."JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm "
//             ."JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id "
//             ."WHERE CEF.IdTipoCon = 1 "
//             ."ORDER BY EF.IdExpForm DESC";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);
//         $listaExpedientes = [];

//         while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
//             $expediente = self::_crearExpedienteJoin($registro);
//             $listaExpedientes[] = $expediente;
//         }
//         return $listaExpedientes;
//         var_dump($listaExpedientes);
//         exit();
//     }


//     // OBTENER EXPEDIENTE POR ID
//     public static function obtenerPorId($idExpediente) {
//         $sql="SELECT EF.IdExpForm, EF.Expediente, EF.Confirmado, EF.FecFallecido, EF.IdLocInhumado, C.Contribuyente, C.NroDni, C.Id, LI.IdCementerio, CEF.IdTipoCon  "
//             ."FROM Cementerio..ExpedientesFormularios EF "
//             ."JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm "
//             ."JOIN Cementerio..LocalizacionesInhumados LI ON EF.IdLocInhumado = LI.IdLocInhumado "
//             ."JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id "
//             ."WHERE EF.IdExpForm = " . $idExpediente ." "
//             ."ORDER BY CEF.IdTipoCon ASC";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);
//         $listaExpedientes = [];

//         while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
//             $expediente = self::_crearExpedienteJoin($registro);
//             $listaExpedientes[] = $expediente;
//         }
//         return $listaExpedientes;
//     }


//     // OBTENER DATOS COMPROBANTE
//     public static function obtenerDatosComprobante($idExpediente) {
//         $sql="SELECT EF.IdExpForm, EF.Expediente, EF.Letra, EF.Numero, EF.Anio, EF.FecFallecido, EF.IdLocInhumado, EF.FecExp, EF.IdExpFormAnterior, C.Contribuyente, C.NroDni, C.Id, LI.IdCementerio, CEF.IdTipoCon  "
//             ."FROM Cementerio..ExpedientesFormularios EF "
//             ."JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm "
//             ."JOIN Cementerio..LocalizacionesInhumados LI ON EF.IdLocInhumado = LI.IdLocInhumado "
//             ."JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id "
//             ."WHERE EF.IdExpForm = " . $idExpediente ." "
//             ."ORDER BY CEF.IdTipoCon ASC";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);
//         $listaExpedientes = [];

//         while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
//             $expediente = self::_crearComprobante($registro);
//             $listaExpedientes[] = $expediente;
//         }
//         return $listaExpedientes;
//     }


//     // OBTENER DATOS COMPROBANTE
//     public static function obtenerDatosLiquidacion($idExpediente) {
//         $sql="SELECT EF.IdExpForm, EF.FecExp, C.Contribuyente, C.NroDni, C.Id, CEF.IdTipoCon  "
//             ."FROM Cementerio..ExpedientesFormularios EF "
//             ."JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm "
//             ."JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id "
//             ."WHERE EF.IdExpForm = " . $idExpediente ." "
//             ."ORDER BY CEF.IdTipoCon ASC";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);
//         $listaExpedientes = [];

//         while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
//             $expediente = self::_crearComprobante($registro);
//             $listaExpedientes[] = $expediente;
//         }
//         return $listaExpedientes;
//     }
 

//     // GUARDAR
//     public function guardar() {
//         $database = new SQlServer();

//         $sql = "INSERT INTO ExpedientesFormularios( "
//                 ."Letra, Numero, Anio, FecExp, FecFallecido, Expediente, Confirmado, Observacion, IdExpFormAnterior, IdLocInhumado"
//             .") "
//             ."VALUES ( "
//                 ."'{$this->_Letra}', {$this->_Numero}, {$this->_Anio}, '{$this->_FecExp}', "
//                 ."'{$this->_FecFallecido}', '{$this->_Expediente}', {$this->_Confirmado}, '{$this->_Observacion}', {$this->_IdExpFormAnterior}, {$this->_IdLocInhumado}"
//             .")";

//         $idExpediente = $database->insertar($sql);
//         return $idExpediente;
//     }


//     // MODIFICAR
//     public function confirmarExpediente($idExp) {
//         $database = new SQlServer();

//         $sql = "UPDATE Cementerio..ExpedientesFormularios "
//             ."SET Confirmado = {$this->_Confirmado} "
//             ."WHERE IdExpForm = " . $idExp;
           
//         // MODIFICO
//         $database->actualizar($sql);
//         return true;
//     }


//     // ELIMINAR
//     public function darBaja($idExpForm) {
//         $database = new SQlServer();
//         $sql = "DELETE FROM Cementerio..ExpedientesFormularios WHERE idExpForm=" . $idExpForm;

//         $database->darBaja($sql);
//     }


//     // OBTENER ULTIMO EXPEDIENTE CARGADO
//     public static function obtenerUltimoExp() {
//         $sql="SELECT TOP 1 IdExpForm, FecExp, Expediente, Confirmado FROM Cementerio.dbo.ExpedientesFormularios ORDER BY IdExpForm DESC";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $expediente = self::_crearExpediente($registro);
//         return $expediente;
//     }


//     // OBTENER ULTIMO EXPEDIENTE CARGADO
//     public static function obtenerFechaPorId($idExp) {
//         $sql="SELECT IdExpForm, FecExp FROM Cementerio.dbo.ExpedientesFormularios WHERE IdExpForm =" . $idExp;

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $expediente = self::_crearExpediente($registro);
//         return $expediente;
//     }


//     // OBTENER CANTIDAD DE EXPEDIENTE
//     public static function obtenerCantidadExp() {
//         $sql="SELECT COUNT(EF.IdExpForm) AS Cantidad "
//             ."FROM Cementerio..ExpedientesFormularios EF "
//             ."JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm "
//             ."JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id "
//             ."WHERE CEF.IdTipoCon = 1 ";

//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $valor = $registro['Cantidad'];

//         return $valor;
//     }

//     // OBTENER CANTIDAD DE EXPEDIENTE PENDIENTES
//     public static function obtenerCantidadExpPend() {
//          $sql="SELECT COUNT(EF.IdExpForm) AS Cantidad "
//             ."FROM Cementerio..ExpedientesFormularios EF "
//             ."JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm "
//             ."JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id "
//             ."WHERE CEF.IdTipoCon = 1 AND Confirmado = 0";


//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $valor = $registro['Cantidad'];

//         return $valor;
//     }

//     // OBTENER CANTIDAD DE EXPEDIENTE CONFIRMADOS
//     public static function obtenerCantidadExpConf() {
//          $sql="SELECT COUNT(EF.IdExpForm) AS Cantidad "
//             ."FROM Cementerio..ExpedientesFormularios EF "
//             ."JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm "
//             ."JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id "
//             ."WHERE CEF.IdTipoCon = 1 AND Confirmado = 1";


//         $database = new SQlServer();
//         $datos = $database->consultar($sql);

//         $registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC);
//         $valor = $registro['Cantidad'];

//         return $valor;
//     }

//     // FUENTE BARCOD128 PARA QUE GENERE EL CODIGO DE BARRA 
//     // PROCEDURE-> [AgregaTasaAnualLiquidacion]


//     // SELECT EF.IdExpForm, EF.FecExp, C.Contribuyente, C.NroDni, C.Cuit, TTE.Descripcion, SR.descripcion, SR.ImporteSujerido
//     // FROM Cementerio..ExpedientesFormularios EF 
//     // JOIN Cementerio..ContribuyentesExpForm CEF ON EF.IdExpForm = CEF.IdExpForm 
//     // JOIN SeguridadWEB..Contribuyentes C ON CEF.IdContribuyente =  C.Id 
//     // JOIN ExpedientesTramites ET ON ET.IdExpForm = EF.IdExpForm  
//     // JOIN TiposTramitesExpedientes TTE ON ET.IdTipoTraForm = TTE.IdTipoTraForm
//     // JOIN municipio..RubrosSub SR  ON TTE.IdSUbRubro = SR.idSubRubro

//     // WHERE CEF.IdTipoCon = 2

//     // -- select * from SeguridadWEB..Contribuyentes

// }

?>