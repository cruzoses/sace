<?php
App::uses('AppModel', 'Model');

class Oferta extends AppModel {

	public $displayField = 'nombre';

	public $validate = array(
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
		'sede_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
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
		'programa_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'trayecto_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'hasta' => array(
			'date' => array(
				'rule' => array('date'),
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

	public $belongsTo = array(
		'Periodo' => array(
			'className' => 'Periodo',
			'foreignKey' => 'periodo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
	);

	public $hasMany = array(
		'Curso' => array(
			'className' => 'Curso',
			'foreignKey' => 'oferta_id',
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

	public function getDatos($nId = null, $nLevel = 0){
		return $this->find('first',array(
			'conditions' => array('Oferta.id' => $nId),
			'recursive' => $nLevel
		));
	}

	public function getPeriodos(){
		return $this->Periodo->find('list',array(
			'conditions' => array('Periodo.activo' => 1),
			'recursive' => -1,
			'fields' => array('Periodo.id','Periodo.name'),
			'order' => array('Periodo.id' => 'DESC')
		));
	}

	public function getActivas(){
		return $this->find('list',array(
			'conditions' => array('Oferta.activa' => 1),
			'recursive' => -1,
			'fields' => array('Oferta.id','Oferta.nombre'),
			'order' => array('Oferta.id' => 'DESC')
		));
	}
		
	public function getProgramas(){
		return $this->Programa->find('list',array(
			'conditions' => array('Programa.activo' => 1),
			'recursive' => -1,
			'fields' => array('Programa.id','Programa.name'),
			'order' => array('Programa.id' => 'DESC')
		));
	}
	
}
