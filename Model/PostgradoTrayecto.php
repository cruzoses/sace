<?php
App::uses('AppModel', 'Model');

class PostgradoTrayecto extends AppModel {

	public $displayField = 'nombre';
	public $virtualFields = array('name' => 'CONCAT(PostgradoTrayecto.codigo," : ",PostgradoTrayecto.nombre)');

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
	);

	public $hasMany = array(
		'PostgradoAsignatura' => array(
			'className' => 'PostgradoAsignatura',
			'foreignKey' => 'postgrado_trayecto_id',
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
		'PostgradoCurso' => array(
			'className' => 'PostgradoCurso',
			'foreignKey' => 'postgrado_trayecto_id',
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

	public function selectActivos(){
		return $this->find('list',array(
			'recursive' => -1,
			'fields' => array('PostgradoTrayecto.id','PostgradoTrayecto.name')
		));
	}

}
