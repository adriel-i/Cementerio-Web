<?php  


require_once "SQLServerTest.php"; 

class Liquidacion
{

    // ATRIBUTOS
    private $_IdRegistro;
    private $_cuim;
    private $_respopag;
    private $_partida;
    private $_supinm;
    private $_valfis;
    private $_nro_doc;
    private $_nomraz;
    private $_indice;
    private $_monto1v;
    private $_primerv;
    private $_monto2v;
    private $_segundov;
    private $_distribu;
    private $_codusuimprime;
    private $_idrubro;
    private $_codigoobjeto;
    private $_NroCuota;
    private $_Textnrocuota;
    private $_nroparacaja;
    private $_puntov;
    private $_CuotasMultiples;
    private $_PlanPago;
    private $_Masiva;
    private $_Varios;
    private $_SubRubro;
    private $_AnioCuota;
    private $_Observaciones;

    private $_CodBar41;
    private $_CodBar42;
    private $_CodBar43;
    private $_CodBarF;


    // GETESR Y SETERS
    public function getIdRegistro() {return $this->_IdRegistro;}
    public function getcuim() {return $this->_cuim;}
    public function setcuim($_cuim) {$this->_cuim = $_cuim;return $this;}
    public function getrespopag() {return $this->_respopag;}
    public function setrespopag($_respopag) {$this->_respopag = $_respopag;return $this;}
    public function getpartida() {return $this->_partida;}
    public function setpartida($_partida) {$this->_partida = $_partida;return $this;}
    public function getsupinm() {return $this->_supinm;}
    public function setsupinm($_supinm) {$this->_supinm = $_supinm;return $this;}
    public function getvalfis() {return $this->_valfis;}
    public function setvalfis($_valfis) {$this->_valfis = $_valfis;return $this;}
    public function getnro_doc() {return $this->_nro_doc;}
    public function setnro_doc($_nro_doc) {$this->_nro_doc = $_nro_doc;return $this;}
    public function getnomraz() {return $this->_nomraz;}
    public function setnomraz($_nomraz) {$this->_nomraz = $_nomraz;return $this;}
    public function getindice() {return $this->_indice;}
    public function setindice($_indice) {$this->_indice = $_indice;return $this;}
    public function getmonto1v() {return $this->_monto1v;}
    public function setmonto1v($_monto1v) {$this->_monto1v = $_monto1v;return $this;}
    public function getprimerv() {return $this->_primerv;}
    public function setprimerv($_primerv) {$this->_primerv = $_primerv;return $this;}
    public function getCodBar41() {return $this->_CodBar41;}
    public function setCodBar41($_CodBar41) {$this->_CodBar41 = $_CodBar41;return $this;}
    public function getCodBar42() {return $this->_CodBar42;}
    public function setCodBar42($_CodBar42) {$this->_CodBar42 = $_CodBar42;return $this;}
    public function getCodBar43() {return $this->_CodBar43;}
    public function setCodBar43($_CodBar43) {$this->_CodBar43 = $_CodBar43;return $this;}
    public function getCodBarF() {return $this->_CodBarF;}
    public function setCodBarF($_CodBarF) {$this->_CodBarF = $_CodBarF;return $this;}
    public function getmonto2v() {return $this->_monto2v;}
    public function setmonto2v($_monto2v) {$this->_monto2v = $_monto2v;return $this;}
    public function getsegundov() {return $this->_segundov;}
    public function setsegundov($_segundov) {$this->_segundov = $_segundov;return $this;}
    public function getdistribu() {return $this->_distribu;}
    public function setdistribu($_distribu) {$this->_distribu = $_distribu;return $this;}
    public function getcodusuimprime() {return $this->_codusuimprime;}
    public function setcodusuimprime($_codusuimprime) {$this->_codusuimprime = $_codusuimprime;return $this;}
    public function getidrubro() {return $this->_idrubro;}
    public function setidrubro($_idrubro) {$this->_idrubro = $_idrubro;return $this;}
    public function getcodigoobjeto() {return $this->_codigoobjeto;}
    public function setcodigoobjeto($_codigoobjeto) {$this->_codigoobjeto = $_codigoobjeto;return $this;}
    public function getNroCuota() {return $this->_NroCuota;}
    public function setNroCuota($_NroCuota) {$this->_NroCuota = $_NroCuota;return $this;}
    public function getTextnrocuota() {return $this->_Textnrocuota;}
    public function setTextnrocuota($_Textnrocuota) {$this->_Textnrocuota = $_Textnrocuota;return $this;}
    public function getnroparacaja() {return $this->_nroparacaja;}
    public function setnroparacaja($_nroparacaja) {$this->_nroparacaja = $_nroparacaja;return $this;}
    public function getpuntov() {return $this->_puntov;}
    public function setpuntov($_puntov) {$this->_puntov = $_puntov;return $this;}
    public function getCuotasMultiples() {return $this->_CuotasMultiples;}
    public function setCuotasMultiples($_CuotasMultiples) {$this->_CuotasMultiples = $_CuotasMultiples;return $this;}
    public function getPlanPago() {return $this->_PlanPago;}
    public function setPlanPago($_PlanPago) {$this->_PlanPago = $_PlanPago;return $this;}
    public function getMasiva() {return $this->_Masiva;}
    public function setMasiva($_Masiva) {$this->_Masiva = $_Masiva;return $this;}
    public function getVarios() {return $this->_Varios;}
    public function setVarios($_Varios) {$this->_Varios = $_Varios;return $this;}
    public function getSubRubro() {return $this->_SubRubro;}
    public function setSubRubro($_SubRubro) {$this->_SubRubro = $_SubRubro;return $this;}
    public function getAnioCuota() {return $this->_AnioCuota;}
    public function setAnioCuota($_AnioCuota) {$this->_AnioCuota = $_AnioCuota;return $this;}
    public function getObservaciones() {return $this->_Observaciones;}
    public function setObservaciones($_Observaciones) {$this->_Observaciones = $_Observaciones;return $this;}


    // CREAR OBJETO
    private static function _crearLiquidacion($datos)
    {
        if (!$datos) {
            return null;
        }

        $obj = new Liquidacion();
        $obj->_IdRegistro = $datos["idregistro"] ?? ""; 
        $obj->_cuim = $datos["cuim"] ?? ""; 
        $obj->_respopag = $datos["respopag"] ?? ""; 
        $obj->_partida = $datos["partida"] ?? ""; 
        $obj->_supinm = $datos["supinm"] ?? ""; 
        $obj->_valfis = $datos["valfis"] ?? ""; 
        $obj->_nro_doc = $datos["nro_doc"] ?? ""; 
        $obj->_nomraz = $datos["nomraz"] ?? ""; 
        $obj->_indice = $datos["indice"] ?? ""; 
        $obj->_monto1v = $datos["monto1v"] ?? ""; 
        $obj->_primerv = $datos["primerv"] ?? ""; 
        $obj->_monto2v = $datos["monto2v"] ?? "";

        $obj->_CodBar41 = $datos["codbar41"] ?? "";
        $obj->_CodBar42 = $datos["codbar42"] ?? "";
        $obj->_CodBar43 = $datos["codbar43"] ?? "";
        $obj->_CodBarF = $datos["codbarf"] ?? "";

        $obj->_segundov = $datos["segundov"] ?? ""; 
        $obj->_distribu = $datos["distribu"] ?? ""; 
        $obj->_codusuimprime = $datos["codusuimprime"] ?? ""; 
        $obj->_idrubro = $datos["idrubro"] ?? ""; 
        $obj->_codigoobjeto = $datos["codigoobjeto"] ?? ""; 
        $obj->_NroCuota = $datos["NroCuota"] ?? ""; 
        $obj->_Textnrocuota = $datos["Textnrocuota"] ?? ""; 
        $obj->_nroparacaja = $datos["nroparacaja"] ?? ""; 
        $obj->_puntov = $datos["puntov"] ?? ""; 
        $obj->_CuotasMultiples = $datos["CuotasMultiples"] ?? ""; 
        $obj->_PlanPago = $datos["PlanPago"] ?? ""; 
        $obj->_Masiva = $datos["Masiva"] ?? ""; 
        $obj->_Varios = $datos["Varios"] ?? ""; 
        $obj->_SubRubro = $datos["SubRubro"] ?? ""; 
        $obj->_AnioCuota = $datos["AnioCuota"] ?? ""; 
        $obj->_Observaciones = $datos["Observaciones"] ?? ""; 

        return $obj;
    }


    // OBTENER POR ID DE EXPEDIENTE
    public static function obtenerPorIdExpediente($idExp, $fechaExp)
    {
        $sql = "SELECT idregistro, cuim, nro_doc, nomraz, monto1v, primerv, codbar41, codbar42, codbar43, codbarf, codusuimprime, fechahora, codigoobjeto, nrocuota, nroparacaja, SubRubro, Observaciones
                FROM municipio..tasaanualLiquidacion
                WHERE codigoobjeto = ? AND primerv = ?";

        // $database = new SQLServer();
        $database = new SQLServerTest();
        $registros = $database->query($sql, [$idExp, $fechaExp])->fetchAll();
        $database->close();

        $lista = [];
        foreach($registros as $registro) {
            $lista[] = self::_crearLiquidacion($registro);
        }
        return $lista;
    }

    // GUARDAR
    public function guardar()
    {
        // $database = new SQLServer();
        $database = new SQLServerTest();

        $params = [
            $this->_cuim,
            $this->_respopag,
            $this->_partida,
            $this->_supinm,
            $this->_valfis,
            $this->_nro_doc,
            $this->_nomraz,
            $this->_indice,
            $this->_monto1v,
            $this->_primerv,
            $this->_monto2v,
            $this->_segundov,
            $this->_distribu,
            $this->_codusuimprime,
            $this->_idrubro,
            $this->_codigoobjeto,
            $this->_NroCuota,
            $this->_Textnrocuota,
            $this->_nroparacaja,
            $this->_puntov,
            $this->_CuotasMultiples,
            $this->_PlanPago,
            $this->_Masiva,
            $this->_Varios,
            $this->_SubRubro,
            $this->_AnioCuota,
            $this->_Observaciones
        ];

        // $datos = $database->ejecutarProcedure("Cementerio..AgregarLiquidacionCementerio", $params);
        $datos = $database->ejecutarProcedureTest("municipio..AgregarLiquidacionCementerio", $params);
        $database->close();

        if (!empty($datos) && isset($datos[0]['Respuesta'])) {
            return $datos[0]['Respuesta'];
        }

        return null; 
    }
}





// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// --------------------------------------------------------------------------- C O D I G O  V I E J O  ------------------------------------------------------------------------------
// --------------------------------------------------------- (se cambió por falta de extension de sqlsrv en el servidor) ------------------------------------------------------------
// ||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||






// require_once "SQLServerTest.php";

// class Liquidacion {

//     // ATRIBUTOS
//     private $_IdRegistro;
//     private $_cuim;
//     private $_respopag;
//     private $_partida;
//     private $_supinm;
//     private $_valfis;
// 	private $_nro_doc;
// 	private $_nomraz;
// 	private $_indice;
// 	private $_monto1v;
// 	private $_primerv;
// 	private $_monto2v;
// 	private $_segundov;
// 	private $_distribu;
// 	private $_codusuimprime;
// 	private $_idrubro;
// 	private $_codigoobjeto;
// 	private $_NroCuota;
// 	private $_Textnrocuota;
// 	private $_nroparacaja;
// 	private $_puntov;
// 	private $_CuotasMultiples;
// 	private $_PlanPago;
// 	private $_Masiva;
// 	private $_Varios;
// 	private $_SubRubro;
// 	private $_AnioCuota;
// 	private $_Observaciones;


//     public function getIdRegistro() {
//         return $this->_IdRegistro;
//     }
//     public function getcuim() {
//         return $this->_cuim;
//     }
//     public function setcuim($_cuim) {
//         $this->_cuim = $_cuim;
//         return $this;
//     }
//     public function getrespopag() {
//         return $this->_respopag;
//     }
//     public function setrespopag($_respopag) {
//         $this->_respopag = $_respopag;
//         return $this;
//     }
// 	public function getpartida() {
//         return $this->_partida;
//     }
//     public function setpartida($_partida) {
//         $this->_partida = $_partida;
//         return $this;
//     }
// 	public function getsupinm() {
//         return $this->_supinm;
//     }
//     public function setsupinm($_supinm) {
//         $this->_supinm = $_supinm;
//         return $this;
//     }
// 	public function getvalfis() {
//         return $this->_valfis;
//     }
//     public function setvalfis($_valfis) {
//         $this->_valfis = $_valfis;
//         return $this;
//     }
// 	public function getnro_doc() {
//         return $this->_nro_doc;
//     }
//     public function setnro_doc($_nro_doc) {
//         $this->_nro_doc = $_nro_doc;
//         return $this;
//     }
// 	public function getnomraz() {
//         return $this->_nomraz;
//     }
//     public function setnomraz($_nomraz) {
//         $this->_nomraz = $_nomraz;
//         return $this;
//     }
// 	public function getindice() {
//         return $this->_indice;
//     }
//     public function setindice($_indice) {
//         $this->_indice = $_indice;
//         return $this;
//     }
// 	public function getmonto1v() {
//         return $this->_monto1v;
//     }
//     public function setmonto1v($_monto1v) {
//         $this->_monto1v = $_monto1v;
//         return $this;
//     }
// 	public function getprimerv() {
//         return $this->_primerv;
//     }
//     public function setprimerv($_primerv) {
//         $this->_primerv = $_primerv;
//         return $this;
//     }
//     public function getCodBar41() {
//         return $this->_CodBar41;
//     }
//     public function setCodBar41($_CodBar41) {
//         $this->_CodBar41 = $_CodBar41;
//         return $this;
//     }
//     public function getCodBar42() {
//         return $this->_CodBar42;
//     }
//     public function setCodBar42($_CodBar42) {
//         $this->_CodBar42 = $_CodBar42;
//         return $this;
//     }
//     public function getCodBar43() {
//         return $this->_CodBar43;
//     }
//     public function setCodBar43($_CodBar43) {
//         $this->_CodBar43 = $_CodBar43;
//         return $this;
//     }
//     public function getCodBarF() {
//         return $this->_CodBarF;
//     }
//     public function setCodBarF($_CodBarF) {
//         $this->_CodBarF = $_CodBarF;
//         return $this;
//     }
// 	public function getmonto2v() {
//         return $this->_monto2v;
//     }
//     public function setmonto2v($_monto2v) {
//         $this->_monto2v = $_monto2v;
//         return $this;
//     }
// 	public function getsegundov() {
//         return $this->_segundov;
//     }
//     public function setsegundov($_segundov) {
//         $this->_segundov = $_segundov;
//         return $this;
//     }
// 	public function getdistribu() {
//         return $this->_distribu;
//     }
//     public function setdistribu($_distribu) {
//         $this->_distribu = $_distribu;
//         return $this;
//     }
// 	public function getcodusuimprime() {
//         return $this->_codusuimprime;
//     }
//     public function setcodusuimprime($_codusuimprime) {
//         $this->_codusuimprime = $_codusuimprime;
//         return $this;
//     }
// 	public function getidrubro() {
//         return $this->_idrubro;
//     }
//     public function setidrubro($_idrubro) {
//         $this->_idrubro = $_idrubro;
//         return $this;
//     }
// 	public function getcodigoobjeto() {
//         return $this->_codigoobjeto;
//     }
//     public function setcodigoobjeto($_codigoobjeto) {
//         $this->_codigoobjeto = $_codigoobjeto;
//         return $this;
//     }
// 	public function getNroCuota() {
//         return $this->_NroCuota;
//     }
//     public function setNroCuota($_NroCuota) {
//         $this->_NroCuota = $_NroCuota;
//         return $this;
//     }
// 	public function getTextnrocuota() {
//         return $this->_Textnrocuota;
//     }
//     public function setTextnrocuota($_Textnrocuota) {
//         $this->_Textnrocuota = $_Textnrocuota;
//         return $this;
//     }
// 	public function getnroparacaja() {
//         return $this->_nroparacaja;
//     }
//     public function setnroparacaja($_nroparacaja) {
//         $this->_nroparacaja = $_nroparacaja;
//         return $this;
//     }
// 	public function getpuntov() {
//         return $this->_puntov;
//     }
//     public function setpuntov($_puntov) {
//         $this->_puntov = $_puntov;
//         return $this;
//     }
// 	public function getCuotasMultiples() {
//         return $this->_CuotasMultiples;
//     }
//     public function setCuotasMultiples($_CuotasMultiples) {
//         $this->_CuotasMultiples = $_CuotasMultiples;
//         return $this;
//     }
// 	public function getPlanPago() {
//         return $this->_PlanPago;
//     }
//     public function setPlanPago($_PlanPago) {
//         $this->_PlanPago = $_PlanPago;
//         return $this;
//     }
// 	public function getMasiva() {
//         return $this->_Masiva;
//     }
//     public function setMasiva($_Masiva) {
//         $this->_Masiva = $_Masiva;
//         return $this;
//     }
// 	public function getVarios() {
//         return $this->_Varios;
//     }
//     public function setVarios($_Varios) {
//         $this->_Varios = $_Varios;
//         return $this;
//     }
// 	public function getSubRubro() {
//         return $this->_SubRubro;
//     }
//     public function setSubRubro($_SubRubro) {
//         $this->_SubRubro = $_SubRubro;
//         return $this;
//     }
// 	public function getAnioCuota() {
//         return $this->_AnioCuota;
//     }
//     public function setAnioCuota($_AnioCuota) {
//         $this->_AnioCuota = $_AnioCuota;
//         return $this;
//     }
// 	public function getObservaciones() {
//         return $this->_Observaciones;
//     }
//     public function setObservaciones($_Observaciones) {
//         $this->_Observaciones = $_Observaciones;
//         return $this;
//     }



//     // CREAR OBJETO
//     private static function _crearLiquidacion($datos) {
//         $obj = new Liquidacion();
        
//         if (isset($datos["idregistro"])) {
//             $obj->_IdRegistro = $datos["idregistro"] ?? ""; 
//             $obj->_cuim = $datos["cuim"] ?? ""; 
//             $obj->_respopag = $datos["respopag"] ?? ""; 
//             $obj->_partida = $datos["partida"] ?? ""; 
//             $obj->_supinm = $datos["supinm"] ?? ""; 
//             $obj->_valfis = $datos["valfis"] ?? ""; 
//             $obj->_nro_doc = $datos["nro_doc"] ?? ""; 
//             $obj->_nomraz = $datos["nomraz"] ?? ""; 
//             $obj->_indice = $datos["indice"] ?? ""; 
//             $obj->_monto1v = $datos["monto1v"] ?? ""; 
//             $obj->_primerv = $datos["primerv"] ?? ""; 
//             $obj->_monto2v = $datos["monto2v"] ?? "";

//             $obj->_CodBar41 = $datos["codbar41"] ?? "";
//             $obj->_CodBar42 = $datos["codbar42"] ?? "";
//             $obj->_CodBar43 = $datos["codbar43"] ?? "";
//             $obj->_CodBarF = $datos["codbarf"] ?? "";

//             $obj->_segundov = $datos["segundov"] ?? ""; 
//             $obj->_distribu = $datos["distribu"] ?? ""; 
//             $obj->_codusuimprime = $datos["codusuimprime"] ?? ""; 
//             $obj->_idrubro = $datos["idrubro"] ?? ""; 
//             $obj->_codigoobjeto = $datos["codigoobjeto"] ?? ""; 
//             $obj->_NroCuota = $datos["NroCuota"] ?? ""; 
//             $obj->_Textnrocuota = $datos["Textnrocuota"] ?? ""; 
//             $obj->_nroparacaja = $datos["nroparacaja"] ?? ""; 
//             $obj->_puntov = $datos["puntov"] ?? ""; 
//             $obj->_CuotasMultiples = $datos["CuotasMultiples"] ?? ""; 
//             $obj->_PlanPago = $datos["PlanPago"] ?? ""; 
//             $obj->_Masiva = $datos["Masiva"] ?? ""; 
//             $obj->_Varios = $datos["Varios"] ?? ""; 
//             $obj->_SubRubro = $datos["SubRubro"] ?? ""; 
//             $obj->_AnioCuota = $datos["AnioCuota"] ?? ""; 
//             $obj->_Observaciones = $datos["Observaciones"] ?? ""; 

//             return $obj;
//         }
//     }


//     // OBTENER EXPEDIENTE POR ID Y FECHA 
//     public static function obtenerPorIdExpediente($idExp, $fechaExp) {
//         $sql = "SELECT idregistro, cuim, nro_doc, nomraz, monto1v, primerv, codbar41, codbar42, codbar43, codbarf, codusuimprime, fechahora, codigoobjeto, nrocuota, nroparacaja, SubRubro, Observaciones  
//             FROM municipio..tasaanualLiquidacion 
//             WHERE codigoobjeto = '" . $idExp . "' AND primerv = '" . $fechaExp . "'";

//         $database = new SQLServerTest();
//         $datos = $database->consultar($sql);
//         $lista = [];

//         while ($registro = sqlsrv_fetch_array($datos, SQLSRV_FETCH_ASSOC)) {
//             $reg = self::_crearLiquidacion($registro);
//             $lista[] = $reg;
//         }
//         return $lista;
//     }



//     // GUARDAR
//     public function guardar() {
//         $database = new SQLServerTest();
//         $datos = $database->ejecutarProcedureTest("municipio..AgregarLiquidacionCementerio", array(
//             $this->_cuim, 
//             $this->_respopag,
//             $this->_partida,
//             $this->_supinm,
//             $this->_valfis,
//             $this->_nro_doc,
//             $this->_nomraz,
//             $this->_indice,
//             $this->_monto1v,
//             $this->_primerv,
//             $this->_monto2v,
//             $this->_segundov,
//             $this->_distribu,
//             $this->_codusuimprime,
//             $this->_idrubro,
//             $this->_codigoobjeto,
//             $this->_NroCuota,
//             $this->_Textnrocuota,
//             $this->_nroparacaja,
//             $this->_puntov,
//             $this->_CuotasMultiples,
//             $this->_PlanPago,
//             $this->_Masiva,
//             $this->_Varios,
//             $this->_SubRubro,
//             $this->_AnioCuota,
//             $this->_Observaciones
//         )
//     );
//         $respuesta = $datos[0];
//         return $respuesta["Respuesta"];
//     }

// }

?>