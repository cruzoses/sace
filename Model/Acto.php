<?php

App::uses('AppModel', 'Model');

class Acto extends AppModel {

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
		'cohorte' => array(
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
		'fecha' => array(
			'date' => array(
				'rule' => array('date'),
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
		'Graduando' => array(
			'className' => 'Graduando',
			'foreignKey' => 'acto_id',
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

	public function getDatos($nId){
		return $this->find('first',array(
			'conditions' => array('Acto.id' => $nId, 'Acto.activo' => 1),
			'recursive' => 0
		));
	}

	public function getPromocion($nId){
		return $this->find('first',array(
			'conditions' => array('Acto.id' => $nId, 'Acto.activo' => 1)
		));
	}

	public function getActivos(){
		return $this->find('list',array(
			'conditions' => array('Acto.activo' => 1)
		));
	}

	public function listaGraduandos($nId){
		return $this->Graduando->listaGraduandos($nId);
	}

	public function totalGraduandos($nId){
		return $this->Graduando->totalGraduandos($nId);
	}

}
