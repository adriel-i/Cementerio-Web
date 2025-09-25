<?php  

require_once "SQLServer.php";

class Usuario {

    // ATRIBUTOS
    private $_Usuario;
    private $_Clave;
    private $_Nombre;
    private $_Logueado;
    private $_Nivel;

   
    public function getUsuario() {
        return $this->_Usuario;
    }
    public function setUsuario($_Usuario) {
        $this->_Usuario = $_Usuario;
        return $this;
    }
    public function getClave() {
        return $this->_Clave;
    }
    public function setClave($_Clave) {
        $this->_Clave = $_Clave;
        return $this;
    }
    public function getNombre() {
        return $this->_Nombre;
    }
    public function setNombre($_Nombre) {
        $this->_Nombre = $_Nombre;
        return $this;
    }
    public function setLogueado($_Logueado) {
        $this->_Logueado = $_Logueado;
        return $this;
    }
    public function getLogueado() {
        return $this->_Logueado;
    }
    public function setNivel($_Nivel) {
        $this->_Nivel = $_Nivel;
        return $this;
    }
    public function getNivel() {
        return $this->_Nivel;
    }
  

    // -> CREAR OBJETO
    private static function _crearUsuario($datos) {
        $usuario = new Usuario();
        
        if (isset($datos["codusu"])) {
            $usuario->_Usuario = $datos["codusu"];
            $usuario->_Clave = $datos["clave"];
            $usuario->_Nombre = $datos["nombre"];
            $usuario->_Nivel = $datos["nivel"];
        return $usuario;
        }
    }

    // -> CONSULTAR USUARIO
    public static function consultarUsuario($user) {
        $database = new SQlServer();
        $datos = $database->ejecutarProcedure("municipio..SPC_ANI_Usuarios_Buscar", array(intval($user)));

        // Accedes directamente a los datos de la consulta
        if (count($datos) > 0) {
            // Primer registro
            $registro = $datos[0]; 
            // Crear el usuario con los datos obtenidos
            $usuario = self::_crearUsuario($registro);
            return $usuario;
        } else {
            // Si no hay registros
            die("Usuario Incorrecto");
        }
    }

    // -> CONSULTAR USUARIO
    public static function loguearUsuario($user, $modulo) {
        $database = new SQlServer();
        $datos = $database->ejecutarProcedure("municipio..SPC_ANI_Usuarios_Modulos", array(intval($user), intval($modulo)));

        if (count($datos) > 0) {
            $registro = $datos[0]; 
            $usuario = self::_crearUsuario($registro);
            $usuario->_Logueado = True;
            return $usuario;
        } else {
            die("Error de Permiso");
        }
    }

    // -> VALIDAR LOGIN (USUARIO. CONTRASEÑA, MODULO)
    public static function validarLogin($user, $password) {
        $database = new SQlServer();
        $datos = $database->ejecutarProcedure("municipio..SPC_ANI_Usuario_Login", array(intval($user), $password, 285));

        $respuesta = $datos[0];
        return $respuesta["Respuesta"];
    }
}


?>

