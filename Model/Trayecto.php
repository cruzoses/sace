<?php

App::uses('AppModel', 'Model');

class Trayecto extends AppModel {

	public $displayField = 'nombre';
	public $virtualFields = array('name' => 'CONCAT(Trayecto.codigo," : ",Trayecto.nombre)');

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
		'AsignaturaPrograma' => array(
			'className' => 'AsignaturaPrograma',
			'foreignKey' => 'trayecto_id',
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
			'foreignKey' => 'trayecto_id',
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

	public function getTrayecto($nId){
		return $this->find('first',array(
			'conditions' => array(
				'Trayecto.id' => $nId,
				'Trayecto.activo' => 1
			),
			'recursive' => -1,
		));
	}

	public function getActivos($nLevel = 0){
		return $this->find('list',array(
			'conditions' => array('Trayecto.activo' => 1),
			'recursive' => $nLevel,
			'fields' => array('Trayecto.id','Trayecto.name')
		));
	}

	public function getOfertados($aLista){
		return $this->find('list',array(
			'conditions' => array('Trayecto.id IN' => $aLista,'Trayecto.activo' => 1),
			'recursive' => -1,
			'fields' => array('Trayecto.id','Trayecto.name')
		));
	}	

}
