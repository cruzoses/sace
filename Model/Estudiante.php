<?php

App::uses('AppModel', 'Model');

class Estudiante extends AppModel {

	public $actsAs = array('Search.Searchable');
	public $displayField = 'cedula';
	public $virtualFields = array('name' => 'CONCAT(Estudiante.apellidos," ",Estudiante.nombres)');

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
				'message' => 'Ya está Registrado',
				'on' => 'create'
			),
			'maxLength' => array(
				'rule' => array('maxLength',10),
				'message' => 'Máximo 10 caracteres'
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
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'sexo' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'estado_civil' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'discapacitado' => array(
			'boolean' => array(
				'rule' => array('boolean'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'etnia' => array(
			'boolean' => array(
				'rule' => array('boolean'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'periodo_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'estado_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'municipio_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'parroquia_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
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

	public $filterArgs = array(
		'control' => array(
			'type' => 'value',
			'field' => 'id'
		),
		'cedula' => array(
			'type' => 'value',
			'field' => 'cedula'
		),
		'nombres' => array(
			'type' => 'like',
			'encode' => true,
			'field' => 'nombres'
		),
		'apellidos' => array(
			'type' => 'like',
			'encode' => true,
			'field' => 'apellidos'
		),
		'sexo' => array(
			'type' => 'value',
			'field' => 'sexo'
		),
		'expediente' => array(
			'type' => 'value',
			'field' => 'expediente'
		),
	);

	public $belongsTo = array(
		'Usuario' => array(
			'className' => 'Usuario',
			'foreignKey' => 'usuario_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Periodo' => array(
			'className' => 'Periodo',
			'foreignKey' => 'periodo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public $hasMany = array(
		'EstudianteCurso' => array(
			'className' => 'EstudianteCurso',
			'foreignKey' => 'estudiante_id',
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
		'EstudianteNota' => array(
			'className' => 'EstudianteNota',
			'foreignKey' => 'estudiante_id',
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
		'EstudiantePrograma' => array(
			'className' => 'EstudiantePrograma',
			'foreignKey' => 'estudiante_id',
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
		'Graduando' => array(
			'className' => 'Graduando',
			'foreignKey' => 'estudiante_id',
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
		'Historico' => array(
			'className' => 'Historico',
			'foreignKey' => 'estudiante_id',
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
		'Resultado' => array(
			'className' => 'Resultado',
			'foreignKey' => 'estudiante_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		)
	);

	public function getDatos($id, $nValue = 2){
		return $this->find('first',array(
			'conditions' => array('Estudiante.id' => $id),
			'recursive' => $nValue
		));
	}

	public function getRegistro($id){
		return $this->find('list',array(			
			'conditions' => array('Estudiante.id' => $id),
			'recursive'	=> -1,
			'fields' => array('Estudiante.id','Estudiante.name')
		));
	}

	public function getProgramas($id){
		return $this->EstudiantePrograma->find('all',array(
			'conditions' => array(
				'EstudiantePrograma.estudiante_id' => $id,
				'OR' => array('EstudiantePrograma.activo' => 1, 'EstudiantePrograma.culminado' => 1)
				)
		));
	}

	public function getProgramasActivos($id){
		return $this->EstudiantePrograma->find('all',array(
			'conditions' => array(
				'EstudiantePrograma.estudiante_id' => $id,
				'EstudiantePrograma.activo' => 1
				)
		));
	}

	public function programasRegistrados($id){
		return $this->EstudiantePrograma->find('all',array(
			'conditions' => array('EstudiantePrograma.estudiante_id' => $id))
		);
	}

	public function totalenperiodo($id){
		return $this->EstudiantePrograma->find('count',array(
			'conditions' => array(
				'EstudiantePrograma.periodo_id' => $id
			)
		));
	}

	public function getInfoPrograma($nPrograma,$nEstudiante){
		return $this->EstudiantePrograma->find('first',array(
			'conditions' => array(
				'EstudiantePrograma.programa_id' => $nPrograma,
				'EstudiantePrograma.estudiante_id' => $nEstudiante
			),
			'recursive' => -1
		));
	}

    public function searchConditions($passedArgs = array()) {

        $aConditions = array();
 
        foreach ( $passedArgs as $searchKey => $searchValue) {
            switch ($searchKey) {
                case 'expediente':
                    $aConditions[] = array('Estudiante.expediente' => $searchValue);
                    break;
                case 'cedula':
                    $aConditions[] = array('Estudiante.cedula' => $searchValue);
                    break;
                case 'nombres':
                    $aConditions[] = array('Estudiante.nombres LIKE' => "%{$searchValue}%");
                    break;
                case 'apellidos':
                    $aConditions[] = array('Estudiante.apellidos LIKE' => "%{$searchValue}%");
                    break;
                case 'usuario_id':
                    $aConditions[] = array('Estudiante.usuario_id' => $searchValue);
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
