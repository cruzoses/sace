<?php
App::uses('AppModel', 'Model');

class PostgradoAsignatura extends AppModel {

	public $displayField = 'nombre';
	public $virtualFields = array('name' => 'CONCAT(PostgradoAsignatura.codigo," : ",PostgradoAsignatura.nombre)');

	public $validate = array(
		'postgrado_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'postgrado_trayecto_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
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
		'creditos' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'requerida' => array(
			'boolean' => array(
				'rule' => array('boolean'),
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
		'Postgrado' => array(
			'className' => 'Postgrado',
			'foreignKey' => 'postgrado_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'PostgradoTrayecto' => array(
			'className' => 'PostgradoTrayecto',
			'foreignKey' => 'postgrado_trayecto_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public $hasMany = array(
		'PostgradoCurso' => array(
			'className' => 'PostgradoCurso',
			'foreignKey' => 'postgrado_asignatura_id',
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
			'foreignKey' => 'postgrado_asignatura_id',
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

	public function getDatos($id){
		return $this->find('first',array(
			'conditions' => array(
				'PostgradoAsignatura.id' => $id,
				'PostgradoAsignatura.activa' => 1
			),
			'recursive' => -1
		));
	}

	public function getAsignaturas(){
		return $this->find('list',array(
			'conditions' => array('PostgradoAsignatura.activa' => 1),
			'fields' => array('PostgradoAsignatura.id','PostgradoAsignatura.name'),
		));
	}

	public function getPostgradoAndTrayecto($nPrograma,$nTrayeto){
		return $this->find('list',array(
			'conditions' => array(
				'PostgradoAsignatura.postgrado_id' => $nPrograma,
				'PostgradoAsignatura.postgrado_trayecto_id' => $nTrayeto,
				'PostgradoAsignatura.activa' => 1
			),
			'recursive' => -1,
			'fields' => array('PostgradoAsignatura.id','PostgradoAsignatura.name'),
		));
	}

}
