<?php
App::uses('AppModel', 'Model');

class Postgrado extends AppModel {

	public $displayField = "nombre";
	public $virtualFields = array('name' => 'CONCAT(Postgrado.codigo," : ",Postgrado.nombre)');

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
			),
		),
		'lapso' => array(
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
		'PostgradoAsignatura' => array(
			'className' => 'PostgradoAsignatura',
			'foreignKey' => 'postgrado_id',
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
		'PostgradoOferta' => array(
			'className' => 'PostgradoOferta',
			'foreignKey' => 'postgrado_id',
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
		'PostgradoParticipante' => array(
			'className' => 'PostgradoParticipante',
			'foreignKey' => 'postgrado_id',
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
			'foreignKey' => 'postgrado_id',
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

	public function getDatos($id,$nLevel=0){
		return $this->find('first',array(
			'conditions' => array('Postgrado.id' => $id,'Postgrado.activo' => 1),
			'recursive' => $nLevel
		));
	}	

	public function getActivos(){
		return $this->find('all',array(
			'conditions' => array('Postgrado.activo' => 1),
			'recursive' => -1
		));
	}

	public function listaActivos(){
		return $this->find('list',array(
			'conditions' => array('Postgrado.activo' => 1),
			'recursive' => -1,
			'fields' => array('Postgrado.id','Postgrado.name')
		));
	}

	public function selectActivos(){
		return $this->find('list',array(
			'conditions' => array('Postgrado.activo' => 1),
			'recursive' => -1,
			'fields' => array('Postgrado.id','Postgrado.name')
		));
	}

}
