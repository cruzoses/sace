<?php
App::uses('AppModel', 'Model');

class Programa extends AppModel {

	public $displayField = 'nombre';
	public $virtualFields = array('name' => 'CONCAT(Programa.codigo," : ",Programa.nombre)');
    public $actsAs = array('Search.Searchable');

	public $validate = array(
		'codigo' => array(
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
				'message' => 'Ya existe'
			)
		),
		'nombre' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'nombre_corto' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'carrera_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'subsistema_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'creditos' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'nota_minima' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'pasantia' => array(
			'boolean' => array(
				'rule' => array('boolean'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'califica' => array(
			'boolean' => array(
				'rule' => array('boolean'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			)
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
			'field' => 'Programa.id',
			'type' => 'value'
		),
		'codigo' => array(
			'field' => 'Programa.codigo',
			'type' => 'value'
		),
		'nombre' => array(
			'field' => 'Programa.nombre',
			'type' => 'like'
		),
		'activo' => array(
			'field' => 'Programa.activo',
			'type' => 'value'
		)
	);

	public $belongsTo = array(
		'Carrera' => array(
			'className' => 'Carrera',
			'foreignKey' => 'carrera_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Subsistema' => array(
			'className' => 'Subsistema',
			'foreignKey' => 'subsistema_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public $hasMany = array(
		'Carrera' => array(
			'className' => 'Carrera',
			'foreignKey' => 'programa_id',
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
		'Curso' => array(
			'className' => 'Curso',
			'foreignKey' => 'programa_id',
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
		'EstudianteCurso' => array(
			'className' => 'EstudianteCurso',
			'foreignKey' => 'programa_id',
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
			'foreignKey' => 'programa_id',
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
			'foreignKey' => 'programa_id',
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
			'foreignKey' => 'programa_id',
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

	public function getRegistro($id){
		return $this->find('list',array(			
			'conditions' => array('Programa.id' => $id),
			'fields' => array('Programa.id','Programa.name'),
			'recursive'	=> -1
		));
	}
	
	public function getPrograma($id){
		return $this->find('first',array(
			'conditions' => array('Programa.id' => $id),
			'recursive' => -1
		));
	}

	public function getCarrera($nPrograma){
		$this->recursive = -1;
		$aResult = $this->read('carrera_id',$nPrograma);		
		return $aResult['Programa']['carrera_id'];
	}

	public function getActivos($nLevel = 0){
		return $this->find('list',array(
			'conditions' => array('Programa.activo' => 1),
			'recursive' => $nLevel,
			'fields' => array('Programa.id','Programa.name'),
			'order' => array('Programa.id' => 'DESC')
		));
	}

	public function getCargaNotas(){
		return $this->find('all',array(
			'conditions' => array(
				'Programa.activo'   => 1,
				'Programa.califica' => 1
			),
			'recursive' => -1
		));
	}

	public function getProgramasAndEstudiante($aLista){
		return $this->find('list',array(			
			'conditions' => array('Programa.id IN' => $aLista),
			'fields' => array('Programa.id','Programa.name'),
			'recursive'	=> -1
		));
	}

	public function getActivados($nLevel = 0){
		return $this->find('list',array(
			'conditions' => array(
				'Programa.subsistema_id' => 3,
				'Programa.activo' => 1
			),
			'recursive' => $nLevel,
			'fields' => array('Programa.id','Programa.name'),
			'order' => array('Programa.id' => 'DESC')
		));
	}	

}
