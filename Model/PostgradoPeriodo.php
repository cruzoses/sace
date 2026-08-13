<?php
App::uses('AppModel', 'Model');

class PostgradoPeriodo extends AppModel {

	public $displayField = "nombre";
	public $virtualFields = array('name' => 'CONCAT(PostgradoPeriodo.codigo," : ",PostgradoPeriodo.nombre)');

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
		'PostgradoCurso' => array(
			'className' => 'PostgradoCurso',
			'foreignKey' => 'postgrado_periodo_id',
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
			'foreignKey' => 'postgrado_periodo_id',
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

	public function getActivos($nLevel = -1){
		return $this->find('list',array(
			'conditions' => array('PostgradoPeriodo.activo' => 1,),
			'fields' => array('PostgradoPeriodo.id','PostgradoPeriodo.name'),
			'recursive' => $nLevel,
			'order' => array('PostgradoPeriodo.id' => 'DESC')
		));
	}

	public function selectActivos($nLevel = -1){
		return $this->find('list',array(
			'conditions' => array('PostgradoPeriodo.activo' => 1,),
			'fields' => array('PostgradoPeriodo.id','PostgradoPeriodo.name'),
			'recursive' => $nLevel,
			'order' => array('PostgradoPeriodo.id' => 'DESC')
		));
	}

}
