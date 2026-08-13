<?php
App::uses('AppModel', 'Model');

class Participante extends AppModel {

	public $displayField = 'cedula';
	public $virtualFields = array(
		'name' => 'CONCAT(Participante.cedula," : ",Participante.nombres," ",Participante.apellidos)',
		'full' => 'CONCAT(Participante.nombres," ",Participante.apellidos)'
	);

	public $validate = array(
		'cedula' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'unique' => array(
				'rule' => 'isUnique',
				'message' => 'Ya existe'
			),
		),
		'nombres' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'apellidos' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'fecha_nacimiento' => array(
			'date' => array(
				'rule' => array('date'),
				'message' => 'El formato de la fecha no es correcto',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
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
		),
		'telefonos' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'periodo_registro' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'expediente' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'token' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'activo' => array(
			'boolean' => array(
				'rule' => array('boolean'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
	);

	public $hasMany = array(
		'PostgradoParticipante' => array(
			'className' => 'PostgradoParticipante',
			'foreignKey' => 'participante_id',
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
		'SituacionParticipante' => array(
			'className' => 'SituacionParticipante',
			'foreignKey' => 'participante_id',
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
	);	

	public $belongsTo = array(
		'Usuario' => array(
			'className' => 'Usuario',
			'foreignKey' => 'usuario_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public function getDatos($id, $nValue = 0){
		return $this->find('first',array(
			'conditions' => array('Participante.id' => $id),
			'recursive' => $nValue
		));
	}

	public function getParticipantesActivos(){
		return $this->find('list',array(
			'conditions' => array('Participante.activo' => 1),
			'recursive' => -1,
			'fields' => array('Participante.id','Participante.name')
		));
	}

	public function getInfo($id){
		return $this->find('list',array(
			'conditions' => array('Participante.id' => $id),
			'recursive' => -1,
			'fields' => array('Participante.id','Participante.name')
		));
	}	

	public function getInscritosEnPeriodo($nPeriodo){
		return $this->find('count',array(
			'conditions' => array(
				'Participante.periodo_registro' => $nPeriodo
			)
		));
	}

	public function getPostgradosRegistrados($id){
		return $this->PostgradoParticipante->getPostgradoAndParticipante($id);
	}

	public function getPostgrados($nId){
		return $this->PostgradoParticipante->getRegistros($nId);
	}

	public function getPostgradosInscritos($id){
		return $this->PostgradoParticipante->getPostgradosAsociados($id);
	}

	public function getSituacion($nPostgradoId,$nParticipanteId){
		return $this->SituacionParticipante->getSituacionAndParticipante($nPostgradoId,$nParticipanteId);
	}

    public function searchConditions($passedArgs = array()) {

        $aConditions = array();
 
        foreach ( $passedArgs as $searchKey => $searchValue) {
            switch ($searchKey) {
                case 'expediente':
                    $aConditions[] = array('Participante.expediente' => $searchValue);
                    break;
                case 'cedula':
                    $aConditions[] = array('Participante.cedula' => $searchValue);
                    break;
                case 'nombres':
                    $aConditions[] = array('Participante.nombres LIKE' => "%{$searchValue}%");
                    break;
                case 'apellidos':
                    $aConditions[] = array('Participante.apellidos LIKE' => "%{$searchValue}%");
                    break;
                case 'usuario_id':
                    $aConditions[] = array('Participante.usuario_id' => $searchValue);
                    break;
                case 'fecha_nacimiento':
                    $aConditions[] = array($searchKey . ' LIKE ' => $searchValue . '%');
                    break;
                case 'page':
                    // skip standard search keys because they are
                    // for paginate not aConditions
                case 'fecha_nacimiento':
                case 'sexo':
                case 'estado_civil':
                case 'email':
                    break;
                default:
                    $aConditions[] = array($searchKey => $searchValue);
                    break;
            }
        }
        $aConditions = array_merge($aConditions);
        return $aConditions;
    }	
}
