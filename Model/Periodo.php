<?php

App::uses('AppModel', 'Model');

class Periodo extends AppModel {

	public $displayField = 'nombre';

	public $virtualFields = array('name' => 'CONCAT(Periodo.codigo," : ",Periodo.nombre)');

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
			),
		),
		'nombre' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			)
		),
		'lapso' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'minlenght' => array(
				'rule' => array('minLength', 4),
				'message' => 'El Año debe tener 4 digitos.'
			)
		),
		'nota_minima' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			)
		),
		'inicio' => array(
			'date' => array(
				'rule' => array('date','ymd'),
				'message' => 'Ingresa la fecha en formato dd-mm-yyyy',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			)
		),
		'cierre' => array(
			'date' => array(
				'rule' => array('date','ymd'),
				'message' => 'Ingresa la fecha en formato dd-mm-yyyy',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			)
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
			)
		)
	);

	public $filterArgs = array(
		'codigo' => array(
			'field' => 'Periodo.codigo',
			'type' => 'like'
		),
		'nombre' => array(
			'field' => 'Periodo.nombre',
			'type' => 'like'
		),
		'lapso' => array(
			'field' => 'Periodo.lapso',
			'type' => 'value'
		),
		'activo' => array(
			'field' => 'Periodo.activo',
			'type' => 'value'
		)
	);

	public $hasMany = array(
		'CargaNota' => array(
			'className' => 'CargaNota',
			'foreignKey' => 'periodo_id',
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
			'foreignKey' => 'periodo_id',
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
			'foreignKey' => 'periodo_id',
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
			'foreignKey' => 'periodo_id',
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
			'foreignKey' => 'periodo_id',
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
			'foreignKey' => 'periodo_id',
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
		'Oferta' => array(
			'className' => 'Oferta',
			'foreignKey' => 'periodo_id',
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
			'foreignKey' => 'periodo_id',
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

	public function beforeSave($options = array()) {
		parent::beforeSave($options);
		return true;
	}

	public function getPeriodo($id){
		return $this->find('first',array(
			'conditions' => array('Periodo.id' => $id),
			'recursive' => -1
		));
	}

	public function getActivos($nLevel = -1){
		return $this->find('list',array(
			'conditions' => array(
				'Periodo.activo' => 1,
				//'Periodo.cierre <= ' => date('Y-m-d')
			),
			'fields' => array('Periodo.id','Periodo.name'),
			'recursive' => $nLevel,
			'order' => array('Periodo.id' => 'DESC')
		));
	}

	public function getPeriodoActivo($id){
		return $this->find('first',array(
			'conditions' => array('Periodo.id' => $id,'Periodo.activo' => 1),
			'recursive' => -1
		));
	}
	
	public function getFieldsForReport(){
		return $this->find('all',array(
			'recursive' => -1,
			'fields' => array('Periodo.codigo','Periodo.nombre','Periodo.inicio','Periodo.cierre')
		));
	}

	public function getPeriodosInscritos($aLista){
		return $this->find('list',array(
			'conditions' => array('Periodo.id IN' => $aLista, 'Periodo.activo' => 1),
			'recursive' => -1,
			'fields' => array('Periodo.id','Periodo.name'),			
			'order' => array('Periodo.id' => 'DESC')
		));
	}
}
