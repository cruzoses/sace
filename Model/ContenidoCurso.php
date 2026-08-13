<?php
App::uses('AppModel', 'Model');

class ContenidoCurso extends AppModel {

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
		'detalle' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'descripcion' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'minLength' => array(
				'rule'  => array('minLength','30'),
				'message' => 'Minimo 30 caracteres'
			)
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
		'decimales' => array(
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
		'responsable' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'contenido_id' => array(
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
		),
		'Docente' => array(
			'className' => 'Docente',
			'foreignKey' => 'docente_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Contenido' => array(
			'className' => 'Contenido',
			'foreignKey' => 'contenido_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public $hasMany = array(
		'EstudianteNota' => array(
			'className' => 'EstudianteNota',
			'foreignKey' => 'contenido_curso_id',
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

	public function getContenidos($nCursoId,$nDocenteId){
		return $this->find('all',array(
			'conditions' => array(
				'ContenidoCurso.curso_id' => $nCursoId,
				'ContenidoCurso.docente_id' => $nDocenteId
			),
			'recursive' => -1,
		));
	}

	public function getEscalaContenido($nId=null){
		return $this->find('first',array(
			'conditions' => array(
				'ContenidoCurso.curso_id' => $nId,
			),
			'recursive' => -1,
		));
	}	

	public function getDetalleEvaluacion($nContenido=null){
		return $this->find('first',array(
			'conditions' => array('ContenidoCurso.id' => $nContenido,)
		));
	}

	public function getIndicadores($nCursoId){
		return $this->Contenido->getIndicadores($nCursoId);
	}

	public function getTotalContenido($nCursoId,$nDocenteId){
		return $this->find('count',array(
			'conditions' => array(
				'ContenidoCurso.curso_id' => $nCursoId,
				'ContenidoCurso.docente_id' => $nDocenteId,
			)
		));
	}

	public function getTotalContenidoCurso($nCursoId,$nDocenteId){
		return $this->find('count',array(
			'conditions' => array(
				'ContenidoCurso.curso_id' => $nCursoId,
				'ContenidoCurso.docente_id' => $nDocenteId
			)
		));
	}

	public function getContenidoTotal($nCursoId){
		return $this->find('count',array(
			'conditions' => array(
				'ContenidoCurso.curso_id' => $nCursoId,
			)
		));
	}

}
