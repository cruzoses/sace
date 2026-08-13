<?php

App::uses('Controller', 'Controller');
App::uses('CakeEmail', 'Network/Email');

class AppController extends Controller {

    public $bCargaNotas = false;

    public $helpers = array(
		'Js','Text','Time','Number','Session','Decorate','Notas','Tools', 'PhpExcel',
		'Html' => array('className' => 'BoostCake.BoostCakeHtml'),
		'Form' => array('className' => 'BoostCake.BoostCakeForm'),
		'Paginator' => array('className' => 'BoostCake.BoostCakePaginator'),
	);

    public $components = array(
        'Flash','Cookie','Session','Paginator','RequestHandler',
        'Auth' => array(
            'authError' => false,
            'loginRedirect' => array('controller' => 'pages','action' => 'display'),
            'logoutRedirect' => array('controller' => 'pages','action' => 'display'),
            'authenticate' => array(
                'all' => array('userModel' => 'Usuario','scope' => array('Usuario.activo' => 1)),
                'Form' => array('passwordHasher' => 'Blowfish')
            ),
            'authorize' => array('Controller'),            
            'loginAction' => array('controller' => 'usuarios','action' => 'login'),
            'allowedActions'=> array(
                'login','logout','display','createTraza','nuevaclave','enviarcorreo','Securimage',
                'alumno','profesor'
            )            
        ),
        'Search.Prg','PhpExcel'//,'DebugKit.Toolbar'
    );    

    public function beforeFilter(){

        parent::beforeFilter();

        if ( ! $this->Auth->loggedIn() ) {
            $this->Auth->authError = false;
        }

        if( $this->Session->check('Auth.User') ){
            $this->layout = 'admin';
        }else{
            $this->layout = 'default';
        }

        //$this->configSecurImage();
        $this->set('userActivo',$this->Auth->user());
        $this->set('bCargaNotas',$this->bCargaNotas);
    }
    
    public function isAuthorized($user){
        if ( isset($user['rol_id']) && (int) $user['rol_id'] <= 3 && $user['activo'] ) {
            return true;
        }
        return false;
    }

    public function denegado(){
        $this->Flash->error('NO TIENE PERMISO');
        return $this->redirect( $this->Auth->redirectUrl() );
    }

    public function appError($error){
        $this->log( $error->getMessage() );
        $this->Flash->error( $error->getMessage() );
        return $this->redirect( Router::url('/'));
    }

    public function getDataInArray($aData){
        $sTraza = '';
        foreach ($aData as $key => $value) {
            $sTraza .= $value ;
        }
        return implode($aDato);
    }

    private function configSecurImage(){
        $this->Securimage->options = array(
            'code_length' => 6,
            'num_lines' => 0,
            'captcha_type' => 1,
            'perturbation' => 0.5,
            'image_width'  => 300,
            'image_height' => 80,
            'text_transparency_percentage' => 20            
        );
    }

    public function getLastQuery($modelName){
        Configure::write('debug', '2');
        $dbo = $this->$modelName->getDataSource();
        $logs = $dbo->getLog();
        Debugger::log( $logs );
        $lastLog = end( $logs['log'] );
        return $lastLog['query'];
    }

    public static function getRealIp(){
        $ip = "";
        if ( isset($_SERVER) ) {
            if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
                $ip = $_SERVER['HTTP_CLIENT_IP'];
            } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            } else {
                $ip = $_SERVER['REMOTE_ADDR'];
            }
        } else {
            if (getenv('HTTP_CLIENT_IP')) {
                $ip = getenv('HTTP_CLIENT_IP');
            } elseif (getenv('HTTP_X_FORWARDED_FOR')) {
                $ip = getenv('HTTP_X_FORWARDED_FOR');
            } else {
                $ip = getenv('REMOTE_ADDR');
            }
        }
        if (strstr($ip, ',')) {
            $ip = array_shift(explode(',', $ip));
        }
        return $ip;
    }

    public function eliminaceros($sTring){
        $cRet = '';
        $nLen = strlen($sTring);
        for ( $i = 0; $i < $nLen ; $i++ ) { 
            if ( substr($sTring,$i,1) != 0 ) {
                $cRet .= substr($sTring,$i,1);
            }
        }
        return $cRet;
    }

	public function createTraza($aValues = array()){
		$data = array(
            'fecha'      => date('Y-m-d h:m:s'),
			'usuario_id' => $this->Auth->user('id'),
			'evento'     => $aValues[0],
			'detalle'    => $aValues[1],
			'ip'         => $this->getRealIp()
		);
		try {
			$this->loadModel('Huella');
			$this->Huella->create();
			$this->Huella->save($data);
		} catch (\Throwable $th) {
			throw $th;
		}
	}

    protected function tokenRegistro( $nChars = 6 ){

        $cStr  = "1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $nLen  = strlen( $cStr )-1;
        $uToken = '';

        for ( $i = 0; $i < $nChars; $i++ ) {
            $uToken .= $cStr[ mt_rand(0,$nLen) ];
        }
        return $uToken;
    }

    public function enviarToken($sEmail,$sToken){
        $email         = new CakeEmail('default');
        $email_to      = $sEmail;
        $email_msg     = "Saludos, utilice los cararacteres dentro del parentecis ( $sToken ) para validar su registro en el sistema.";
        $email_subject = "Token de Registro";
        $email->emailFormat('html');
        $email->from(array('oticuptbal@gmail.com' => 'S.A.C.E - U.P.T.B.A.L'));
        $email->replyTo($email_to);
        $email->to($email_to);
        $email->subject($email_subject);
        $mail_status = @$email->send($email_msg);
        if (!$mail_status) {
            return false;
        }
        return true;
    }

    public static function letersandnumbers( $length = 15 ){

        $cChars = "1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz";
        $nLen   = strlen( $cChars )-1;
        $uValue = '';

        for ($i = 0; $i < $length; $i++) {
            $uValue .= $cChars[mt_rand(0,$nLen)];
        }
        return ($uValue);
    }

    public function getEstados(){
        if ( $this->request->is('ajax') ) {
            $nIdPais = $this->request->query('nPaisId');
            $this->loadModel('Estado');            
            $aEstados = $this->Estado->find('list',array(
                'fields' => array('Estado.id','Estado.nombre'),
                'conditions' => array(
                    'Estado.pais_id' => $nIdPais
                ),
                'recursive' => -1
            ));            
            echo json_encode($aEstados);
        }
        $this->autoRender = false;
    }

    public function getMunicipios(){
        if ( $this->request->is('ajax') ) {
            $nIdEstado = $this->request->query('nEstadoId');
            $this->loadModel('Municipio');            
            $aMunicipios = $this->Municipio->find('list',array(
                'fields' => array('Municipio.id','Municipio.nombre'),
                'conditions' => array(
                    'Municipio.estado_id' => $nIdEstado
                ),
                'recursive' => -1
            ));
            echo json_encode($aMunicipios);
        }
        $this->autoRender = false;
    }

    public function getParroquias(){
        if ( $this->request->is('ajax') ) {
            $nIdMunicipio = $this->request->query('nMunicipioId');
            $this->loadModel('Parroquia');            
            $aParroquias = $this->Parroquia->find('list',array(
                'fields' => array('Parroquia.id','Parroquia.nombre'),
                'conditions' => array(
                    'Parroquia.municipio_id' => $nIdMunicipio
                ),
                'recursive' => -1
            ));
            echo json_encode($aParroquias);
        }
        $this->autoRender = false;
    }

    public function enviarcorreo($email_data = null) {    
        //echo "<pre>";print_r($email_data);die;
        //echo WWW_ROOT;die;
        $email         = new CakeEmail('default');
        $email_to      = $email_data['to'];
        $email_msg     = $email_data['body'];
        $email_subject = $email_data['subject'];
        $email->emailFormat('html');
        $email->from(array('otic@uptbal.edu.ve' => 'U.P.T.B.A.L'));
        $email->to($email_to);
        $email->subject($email_subject);
        $mail_status = @$email->send($email_msg);
         
        if (!$mail_status) {
            return false;
        }
        return true;
    }

    public function notaenletras($sNum = null)
    {
        if( $sNum == "A" ){
            return "APROBADO";
        } elseif ( $sNum == "--" ){
        } elseif ( $sNum == "IN" ){
            return "CERO";
        }
        $sNum = round( floatval( $sNum ),0,PHP_ROUND_HALF_UP);
        $aLetras = array(
            '0' => 'CERO', '1' => "UNO", "DOS", "TRES", "CUATRO", "CINCO", "SEIS", "SIETE", "OCHO", "NUEVE",
            "DIEZ", "ONCE", "DOCE", "TRECE", "CATORCE", "QUINCE", "DIECISEIS", "DIECISIETE", "DIECIOCHO",
            "DIECINUEVE", "VEINTE"
        );    
        return (int)$sNum <= 20 ? $aLetras[intval($sNum)] : 'ERROR';
    }

    public function calcularEdad($fechaNacimiento) {
    	list($Y,$m,$d) = explode("-",$fechaNacimiento);
    	return( date("md") < $m.$d ? date("Y")-$Y-1 : date("Y")-$Y );
	}

	public function checkcarganotas(){

        $this->loadModel('Programa');
		$aProgramas = $this->Programa->getCargaNotas();

		if ($aProgramas && count($aProgramas) > 0 ) {

			$date1 = new DateTime( date('Y-m-d H:m:s') );

			foreach ($aProgramas as $key) {				
				$date2 = new DateTime( $key['Programa']['modified'] );
				$nDife = date_diff($date1, $date2);
				$nDias = (int) $nDife->format('%a');
				if ($nDias > 0) {
					$this->Programa->id = $key['Programa']['id'];
					$this->Programa->saveField('califica',0);
				}
			}
		}
		return true;
	}

    public function tiempoPermitido($start, $end, $returnType=3) {
        $seconds_diff = $start - $end;
        if($returnType == 1){
            return $seconds_diff/60;//minutes
        }else if($returnType == 2){
            return $seconds_diff/3600;//hours
        }else{
            return $seconds_diff/3600/24; //days
        }
    }

    public function totalNumerico($sNumero){
        $nValue = 0;        
        $nLargo = strlen($sNumero);
        for ($i=0; $i < $nLargo ; $i++) { 
            $nValue +=  substr($sNumero,$i,1) ;
        }
        return str_pad($nValue, 5, "0", STR_PAD_LEFT);
    }

    function unique_array($array, $key) {
        $temp_array = array();
        $i = 0;
        $key_array = array();
        foreach($array as $val) {
            if (!in_array($val[$key], $key_array)) {
                $key_array[$i] = $val[$key];
                $temp_array[$i] = $val;
            }
            $i++;
        }
        return $temp_array;
    }
    
    public function genz($length = 8) {   
        $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!&+=";
        $password = '';  
        for ( $i = 0; $i < $length; $i++ )  
        {  
            $password .= $chars[ mt_rand(0, strlen($chars) - 1) ];  
        }  
        return $password;  
    }

    function escalanota($nValor){
        switch ($nValor) {
            case $nValor == 1 || $nValor <= 5:
                $sNota = 1;
                break;
            case $nValor == 6 || $nValor <= 10:
                $sNota = 2;
                break;
            case $nValor == 11 || $nValor <= 15:
                $sNota = 3;
                break;
            case $nValor == 16 || $nValor <= 20:
                $sNota = 4;
                break;
            case $nValor == 21 || $nValor <= 25:
                $sNota = 5;
                break;
            case $nValor == 26 || $nValor <= 30:
                $sNota = 6;
                break;
            case $nValor == 31 || $nValor <= 35:
                $sNota = 7;
                break;
            case $nValor == 36 || $nValor <= 40:
                $sNota = 8;
                break;
            case $nValor == 41 || $nValor <= 45:
                $sNota = 9;
                break;
            case $nValor == 46 || $nValor <= 50:
                $sNota = 10;
                break;
            case $nValor == 51 || $nValor <= 55:
                $sNota = 11;
                break;
            case $nValor == 56 || $nValor <= 60:                
                $sNota = 12;
                break;
            case $nValor == 61 || $nValor <= 65:
                $sNota = 13;
                break;
            case $nValor == 66 || $nValor <= 70:
                $sNota = 14;
                break;
            case $nValor == 71 || $nValor <= 75:
                $sNota = 15;
                break;
            case $nValor == 76 || $nValor <= 80:
                $sNota = 16;
                break;
            case $nValor == 81 || $nValor <= 85:
                $sNota = 17;
                break;
            case $nValor == 86 || $nValor <= 90:
                $sNota = 18;
                break;
            case $nValor == 91 || $nValor <= 95:
                $sNota = 19;
                break;
            case $nValor == 96 || $nValor <= 100:
                $sNota = 20;
                break;           
            default:
                $sNota = "";
                break;
        }
        return $sNota;
    }


    /**
     * Convierte un array asociativo en un string con formato "clave: valor | clave: valor".
     *
     * @param array $data El array asociativo a convertir.
     * @param string $pairSeparator El string para separar cada par clave-valor (ej. ' | ').
     * @param string $keyValueSeparator El string para separar la clave del valor (ej. ': ').
     * @return string La cadena de texto resultante.
    */
    function arrayToKeyValueString(array $data, string $pairSeparator = ' | ', string $keyValueSeparator = ': '): string
    {
        $parts = [];
        
        foreach ($data as $key => $value) {
            $key = (string)$key; // Aseguramos que la clave sea un string

            if (is_array($value)) {
                // Si el valor es un array, llamamos a la función RECURSIVAMENTE.
                // Nota: Usamos una coma (', ') como separador de pares dentro del anidamiento 
                // para mejorar la legibilidad.
                $nestedString = $this->arrayToKeyValueString($value, ', ', $keyValueSeparator);
                
                // Delimitamos el array anidado con corchetes para claridad
                $valueString = '[' . $nestedString . ']';
                
            } elseif (is_scalar($value)) {
                // Manejamos tipos escalares (string, int, float, bool)
                $valueString = (string)$value;
                
            } else {
                // Manejamos otros tipos (objetos, recursos) que no se quieren serializar
                $valueString = 'Objeto/Recurso';
            }

            $parts[] = $key . $keyValueSeparator . $valueString;
        }

        return implode($pairSeparator, $parts);
    }
    
    function array2KeyValueString(array $data, string $pairSeparator = ' | ', string $keyValueSeparator = ': '): string
    {
        $parts = [];
        foreach ($data as $key => $value) {
            // Maneja la conversión de valores que no son string (ej. números, booleanos)
            $value = is_scalar($value) ? (string)$value : 'Array/Object'; 
            
            $parts[] = $key . $keyValueSeparator . $value;
        }

        return implode($pairSeparator, $parts);
    }

}
