<?php
App::uses('AppModel', 'Model');

class Carrera extends AppModel {

	public $actsAs = array('Search.Searchable');	
	public $displayField = 'nombre';
	public $virtualFields = array('name' => 'CONCAT(Carrera.codigo," : ",Carrera.nombre)');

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
				'message' => 'Ya está registrado'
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
		'mension_carrera_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'titulo' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'activa' => array(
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
		'codigo' => array(
			'type' => 'like',
			'field' => 'codigo'
		),
		'nombre' => array(
			'type' => 'like',
			'field' => 'nombre'
		),
		'activa' => array(
			'type' => 'value',
			'field' => 'activa'
		)
	);

	public $belongsTo = array(
		'MensionCarrera' => array(
			'className' => 'MensionCarrera',
			'foreignKey' => 'mension_carrera_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Programa' => array(
			'className' => 'Programa',
			'foreignKey' => 'programa_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public $hasMany = array(
		'CarreraSede' => array(
			'className' => 'CarreraSede',
			'foreignKey' => 'carrera_id',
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
			'foreignKey' => 'carrera_id',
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
		'Programa' => array(
			'className' => 'Programa',
			'foreignKey' => 'carrera_id',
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

	public function getCarrera($nId,$nLevel = -1){
		return $this->find('first',array(
			'conditions' => array('Carrera.id' => $nId),
			'recursive'  => $nLevel
		));
	}

	public function getActivas($nLevel = -1){
		return $this->find('list',array(
			'conditions' => array('Carrera.activa' => 1),
			'recursive'  => $nLevel,
			'fields' => array('Carrera.id','Carrera.name')
		));
	}
}
