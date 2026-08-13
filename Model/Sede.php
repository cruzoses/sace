<?php
App::uses('AppModel', 'Model');

class Sede extends AppModel {

	public $displayField = 'nombre';

	public $virtualFields = array('name' => 'CONCAT(Sede.codigo," : ",Sede.nombre)');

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
			'isunique' => array(
				'rule' => 'isUnique',
				'message' => 'Ya está Registrado'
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
		'principal' => array(
			'boolean' => array(
				'rule' => array('boolean'),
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

	public $hasMany = array(
		'Curso' => array(
			'className' => 'Curso',
			'foreignKey' => 'sede_id',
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
		'Docente' => array(
			'className' => 'Docente',
			'foreignKey' => 'sede_id',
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
			'foreignKey' => 'sede_id',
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

	public function getDatos($nId = null, $nLevel = 0){
		return $this->find('first',array(
			'conditions' => array('Sede.id' => $nId),
			'recursive' => $nLevel
		));
	}
	
	public function getActivas($nLevel = -1){
		return $this->find('list',array(
			'conditions' => array('Sede.activa' => 1),
			'recursive' => $nLevel,
			'fields' => array('Sede.id','Sede.name')
		));
	}
	
	public function getSedesActivas(){
		return $this->find('list',array(
			'conditions' => array('Sede.activa' => 1),
			'recursive' => -1,
			'fields' => array('Sede.id','Sede.name')
		));
	}
}
