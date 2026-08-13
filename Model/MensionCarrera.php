<?php
App::uses('AppModel', 'Model');

class MensionCarrera extends AppModel {

	public $actsAs = array('Search.Searchable');
	public $displayField = 'nombre';
	//public $virtualFields = array('name' => 'CONCAT(Asignatura.codigo,":",Asignatura.nombre)');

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
	);

	public $hasMany = array(
		'Carrera' => array(
			'className' => 'Carrera',
			'foreignKey' => 'mension_carrera_id',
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
