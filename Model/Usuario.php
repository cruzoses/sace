<?php
App::uses('AppModel', 'Model');
App::uses('BlowfishPasswordHasher', 'Controller/Component/Auth');

class Usuario extends AppModel {

	public $displayField  = 'username';
	public $virtualFields = array(
		'name' => 'CONCAT(Usuario.nombres, " ", Usuario.apellidos)',
		'alias' => 'CONCAT(SUBSTRING_INDEX(Usuario.nombres, " ", 1), " ", SUBSTRING_INDEX(Usuario.apellidos, " ", 1))'
	);	
	public $actsAs = array('Search.Searchable');

	//public $virtualFields = array('name' => "Usuario.nombres ||' '|| Usuario.apellidos");
	//public $virtualFields = array('name' => "Usuario.nombres || \" \" || Usuario.apellidos");	

	public $validate = array(
		'cedula' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'between' => array( 
				'rule' => array('between',7, 12), 
				'required' => true, 
				'message' => 'La cédula debe tener entre 7 y 12 caracteres',
				//'on' => 'create'
			),
			'unique' => array(
				'rule' => 'isUnique',
				'required' => 'create',
				'message' => 'Ya Existe un usuario con estos cedula',
				'on' => 'create',
			),
		),
		'nombres' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				'on' => 'create', // Limit validation to 'create' or 'update' operations
			)
		),
		'apellidos' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			)
		),
		'fecha_nacimiento' => array(
			'date' => array(
				'rule' => array('date','ymd'),
				'message' => 'Ingresa la Fecha en Formato DD-MM-YYYY',
				'allowEmpty' => false,
				'required' => true,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			)
		),
		'genero' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			)
		),
		'email' => array(
			'email' => array(
				'rule' => array('email'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'unique' => array(
				'rule' => 'isUnique',
				'required' => 'create',
				'message' => 'El Correo Ya Existe',
			),
		),
		'username' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'unique' => array(
				'rule' => 'isUnique',
				'required' => 'create',
				'message' => 'El Usuario Ya Existe',
			),
			'minLength' => array(
				'rule'  => array('minLength','4'),
				'message' => 'Minimo 4 caracteres'
			)
		),
		'password' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'minLength' => array(
				'rule'  => array('minLength','4'),
				'message' => 'Minimo 4 caracteres'
			)
		),
		'oldpassword' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
			),
			'minLength' => array(
				'rule'  => array('minLength','6'),
				'message' => 'Minimo 6 caracteres'
			),
			'compare' => array(
        		'rule' => array('isCurrentPassword'),
        		'message' => 'La contraseña actual no es correcta...!',
    		)
		),
		'newpassword' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'minLength' => array(
				'rule'  => array('minLength','6'),
				'message' => 'Minimo 6 caracteres'
			)
		),
		'repassword' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				'message' => 'Repita la contraseña',
			),
			'minLength' => array(
				'rule'  => array('minLength','6'),
				'message' => 'Minimo 6 caracteres'
			),
			'compare' => array(
        		'rule' => array('verificaclaves'),
        		'message' => 'Las contraseñas no coinciden...!',
    		)
		),
		'rol_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
			)
		),
		'activo' => array(
			'boolean' => array(
				'rule' => array('boolean'),
			)
		),
		'token' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				'message' => 'Este dato es necesario',
			),
			'compare' => array(
        		'rule' => array('chequeatoken'),
        		'message' => 'La clave de registro es incorrecta',
    		)
		),
		'captcha_code' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				'message' => 'Este dato es necesario',
			),
			/*'validCode' => array(
				'rule' => array('checkCaptcha'),
				'message' => 'The answer you entered was incorrect.',
			)*/
		)
	);

	public $filterArgs = array(
		'id' => array(
			'type' => 'value',
			'field' => 'id'
		),
		'cedula' => array(
			'type' => 'value',
			'field' => 'cedula'
		),
		'nombres' => array(
			'type' => 'like',
			'field' => 'nombres'
		),
		'apellidos' => array(
			'type' => 'like',
			'field' => 'apellidos'
		),
		'genero' => array(
			'type' => 'value',
			'field' => 'sexo'
		)
	);

	public $belongsTo = array(
		'Rol' => array(
			'className' => 'Rol',
			'foreignKey' => 'rol_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public $hasMany = array(
		'Docente' => array(
			'className' => 'Docente',
			'foreignKey' => 'usuario_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		),
		'Estudiante' => array(
			'className' => 'Estudiante',
			'foreignKey' => 'usuario_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		),
		'Participante' => array(
			'className' => 'Participante',
			'foreignKey' => 'usuario_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		),
		/*'Huella' => array(
			'className' => 'Huella',
			'foreignKey' => 'usuario_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		)*/
	);

	public function isOwnedBy($post, $user) {
		return $this->field('id', array('id' => $post, 'user_id' => $user)) !== false;
	}

	public function getAlias($id = null) 
	{
		if ( $id == null ) {
			return '';
		}
		$aFirst = explode(' ', $this->field('nombres', array('id' => $id)));
		$aLast  = explode(' ', $this->field('apellidos', array('id' => $id)));
		return $aFirst[0].' '.$aLast[0];
	}

	public function beforeSave($options = array()) {

		parent::beforeSave($options);

		if ( isset( $this->data[$this->alias]['password'] ) && !empty( $this->data[$this->alias]['password'] ) ) {
			$cPasswordHasher = new BlowfishPasswordHasher();
			$this->data[$this->alias]['password'] = $cPasswordHasher->hash( $this->data[$this->alias]['password'] );
		}
		if ( isset( $this->data[$this->alias]['newpassword'] ) && !empty( $this->data[$this->alias]['newpassword'] ) ) {			
			$cPasswordHasher = new BlowfishPasswordHasher();
			$this->data[$this->alias]['password'] = $cPasswordHasher->hash( $this->data[$this->alias]['newpassword'] );
		}		
		return true;

	}

	public function getByEmail($cMail){
		$this->recursive = -1;
		return $this->findByEmail($cMail,array('fields' => 'Usuario.name', 'Usuario.email'));
	}

	public function newPassword( $cPassword ) {
        $cPasswordHasher = new BlowfishPasswordHasher();
        return $cPasswordHasher->hash( $cPassword );
	}

	public function isUniqueUsername($check) {

		$username = $this->find('first',array(
			'fields' => array('Usuario.id','Usuario.username'),
			'conditions' => array('Usuario.username' => $check['username'])
		));

		if( !empty($username) ) {
			if($this->data[$this->alias]['id'] == $username['Usuario']['id']){
				return true; 
			}else{
				return false; 
			}
		}else{
			return true; 
		}
	}

	public function isUniqueEmail($check) {

		$email = $this->find('first',array(
			'fields' => array('Usuario.id'),
			'conditions' => array('Usuario.email' => $check['email'])
		));

		if( !empty($email) ) {
			if($this->data[$this->alias]['id'] == $email['Usuario']['id']){
				return true; 
			}else{
				return false; 
			}
		}else{
			return true; 
		}
    }

	public function alphaNumericDashUnderscore($check) {
        $value = array_values($check);
        $value = $value[0];
        return preg_match('/^[a-zA-Z0-9_ \-]*$/', $value);
    }
	
	public function equaltofield($check,$otherfield){
        $fname = ''; 
        foreach ($check as $key => $value){ 
            $fname = $key; 
            break; 
        } 
        return $this->data[$this->name][$otherfield] === $this->data[$this->name][$fname]; 
    }

	public function isRolActivo($id){

		$lActivo = $this->Rol->find('count',array(
			'conditions' => array(
				'Rol.id' => $id, 'Rol.activo' => 1
			)
		));
		
		return $lActivo;
	}

	public function verificaclaves( $data ) {

		if( isset( $this->data['Usuario']['password'] ) && isset( $this->data['Usuario']['repassword'] ) ) {
			return $this->data['Usuario']['repassword'] === $this->data['Usuario']['password'] ;
		}

		if( isset( $this->data['Usuario']['repassword'] ) && isset( $this->data['Usuario']['newpassword'] ) ) {
			return $this->data['Usuario']['repassword'] === $this->data['Usuario']['newpassword'] ;
		}
		return false;
	}

	public function isCurrentPassword( $data ) {

		if ( isset( $this->data[$this->alias]['oldpassword'] ) && !empty( $this->data[$this->alias]['oldpassword'] ) ) {

			$id = $this->data[$this->alias]['id'];
			$this->id = $id;
			$password = $this->field('password');
			$hasher = new BlowfishPasswordHasher();
			if ( $hasher->check($this->data[$this->alias]['oldpassword'] , $password )) {
				return true;
			}
		}
		return false;
	}

	public function RegistraDocente( $nId, $nCedula ){

		if ( $nId != null && $nId > 0 && $nCedula != null && $nCedula > 0) {			

			$oRs = $this->Docente->findAllByCedula($nCedula);

			if ( is_array($oRs) && count($oRs) > 0 ) {
				
				$this->Docente->id = $oRs[0]['Docente']['id'];
				$this->Docente->saveField('usuario_id',$nId);
				return true;
			}			
		}
		return false;
	}

	public function chequeatoken( $data ) {

		if ( isset( $this->data['Usuario']['token'] ) ) {

			$nCedula = $this->data['Usuario']['cedula'];
			$cToken  = $this->data['Usuario']['token'];
			$nLevel  = $this->data['Usuario']['rol_id'];

			if ( $nLevel == 5 || $nLevel == 6 ) {

				$oRs = $this->Docente->find('first',array(
					'conditions' => array(
						'Docente.cedula' => $nCedula,
						'Docente.token' => $cToken
					),
					'recursive' => -1)
				);

				if ( is_array($oRs) && ( count($oRs) > 0 ) && ( $oRs['Docente']['token'] == $cToken) ) {
					return true;
				}

			}elseif( $nLevel == 9 ){

				$oRs = $this->Estudiante->find('first',array(
					'conditions' => array(
						'Estudiante.cedula' => $nCedula,
						'Estudiante.token' => $cToken
					),
					'recursive' => -1)
				);

				if ( is_array($oRs) && ( count($oRs) > 0 ) && ( $oRs['Estudiante']['token'] == $cToken) ) {
					return true;
				}
			}

		}
		return false;
	}

	public function comparefields( $field = array(), $compareField = null){
		foreach ($field as $key => $value) {
			$v1 = $value;
			$v2 = $this->data[$this->name][$compareField];
			if ($v1 != $v2) {
				return false;
			}else{
				continue;
			}
		}
		return true;
	}

    public function checkCaptcha($check) {
        $securimage = new Securimage();
        return $securimage->check($check['captcha_code']);
    }

}
