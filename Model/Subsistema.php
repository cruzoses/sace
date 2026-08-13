<?php
App::uses('AppModel', 'Model');

class Subsistema extends AppModel {

	public $actsAs = array('Search.Searchable');	
	public $displayField = 'nombre';
	public $virtualFields = array('name' => 'CONCAT(Subsistema.codigo,":",Subsistema.nombre)');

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
				'message' => 'Ya est{a registrado'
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
	);

	public $filterArgs = array(
		'codigo' => array(
			'type' => 'like',
			'field' => 'codigo'
		),
		'nombre' => array(
			'type' => 'like',
			'field' => 'nombre'
		)
	);

	public $hasMany = array(
		'Programa' => array(
			'className' => 'Programa',
			'foreignKey' => 'subsistema_id',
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

}
