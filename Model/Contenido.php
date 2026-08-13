<?php
App::uses('AppModel', 'Model');

class Contenido extends AppModel {

	public $displayField = 'nombre';

	public $validate = array(
		'curso_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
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
			'isUnique' => array(
				'rule' => 'isUnique',
				'rule' => array('isUnique', array('curso_id', 'nombre'), false),
				'on' => 'create',
				'message' => 'El proceso ya está definido para este curso',
			),
			/*'uniqueCombined' => array(
				'rule' => array('validateUnique', array('curso_id', 'nombre'), false),
				'on' => 'create',
				'message' => 'El proceso ya está definido para este curso',
			),*/
		),
		'desde' => array(
			'date' => array(
				'rule' => array('date'),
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
		'escala' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'ponderacion' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
	);

	public $belongsTo = array(
		'Curso' => array(
			'className' => 'Curso',
			'foreignKey' => 'curso_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public $hasMany = array(
		'ContenidoCurso' => array(
			'className' => 'ContenidoCurso',
			'foreignKey' => 'contenido_id',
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

	public function getIndicadores($id){
		return $this->find('first',array(
			'conditions' => array('Contenido.curso_id' => $id)
		));
	}

	public function getTotalIndicadores($id){
		return $this->find('count',array(
			'conditions' => array('Contenido.curso_id' => $id)
		));
	}

	public function validateUnique($check, $fields) {
		$conditions = array();
		foreach ($fields as $field) {
			$conditions['Contenido.' . $field] = $this->data['Contenido'][$field];
		}
		if (isset($this->data['Contenido']['id'])) {
			$conditions['Contenido.id !='] = $this->data['Contenido']['id'];
		}
		return !$this->find('count', array('conditions' => $conditions));
	}
}
