<?php
App::uses('AppModel', 'Model');

class PostgradoCurso extends AppModel {

	public $validate = array(
		'postgrado_oferta_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'postgrado_periodo_id' => array(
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
		'postgrado_asignatura_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'docente_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'seccion' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'isUnique' => array(
				'rule' => array('isUnique', array(
					'postgrado_oferta_id','postgrado_periodo_id','postgrado_trayecto_id','postgrado_asignatura_id','seccion'
				),false),
				'message' => 'Ya está registrado'
			)
		),
		'horario' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'cerrado' => array(
			'boolean' => array(
				'rule' => array('boolean'),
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


	public $belongsTo = array(
		'PostgradoOferta' => array(
			'className' => 'PostgradoOferta',
			'foreignKey' => 'postgrado_oferta_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'PostgradoPeriodo' => array(
			'className' => 'PostgradoPeriodo',
			'foreignKey' => 'postgrado_periodo_id',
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
		),
		'PostgradoAsignatura' => array(
			'className' => 'PostgradoAsignatura',
			'foreignKey' => 'postgrado_asignatura_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Docente' => array(
			'className' => 'Docente',
			'foreignKey' => 'docente_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
	);

	public $hasMany = array(
		'PostgradoContenido' => array(
			'className' => 'PostgradoContenido',
			'foreignKey' => 'postgrado_curso_id',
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
		'PostgradoCursoParticipante' => array(
			'className' => 'PostgradoCursoParticipante',
			'foreignKey' => 'postgrado_curso_id',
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

	public function getDatos($id, $nValue = 0){
		return $this->find('first',array(
			'conditions' => array('PostgradoCurso.id' => $id),
			'recursive' => $nValue
		));
	}	

	public function getDetalleOferta($nId){
		return $this->PostgradoOferta->getOferta($nId);
	}

	public function getCursosOfertados($id){
		return $this->find('all',array(
			'conditions' => array('PostgradoCurso.postgrado_oferta_id' => $id)
		));
	}

	public function getFacilitador($nIdDocente){
		return $this->Docente->getDatos($nIdDocente);
	}

	public function getSeleccion($aDatos = array()){
		return $this->find('all',array(
			'conditions' => array(
				'PostgradoCurso.postgrado_periodo_id' => $aDatos['Proceso']['periodo_id'],
				'PostgradoCurso.postgrado_trayecto_id' => $aDatos['Proceso']['trayecto_id']
			)
		));
	}

}
