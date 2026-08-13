<?php
App::uses('AppModel', 'Model');

class GrupoAsignatura extends AppModel {

	public $actsAs = array('Search.Searchable');	
	public $displayField = 'nombre';
	public $virtualFields = array('name' => 'CONCAT(GrupoAsignatura.codigo,":",GrupoAsignatura.nombre)');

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
	);

	public $hasMany = array(
		'Asignatura' => array(
			'className' => 'Asignatura',
			'foreignKey' => 'grupo_asignatura_id',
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

}
