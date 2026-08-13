<?php
App::uses('AppModel', 'Model');

class EstudianteNota extends AppModel {

	public $validate = array(
		'contenido_curso_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'estudiante_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'calificacion' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				'allowEmpty' => true,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'responsable' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				'allowEmpty' => true,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'procesada' => array(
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

	// The Associations below have been created with all possible keys, those that are not needed can be removed

	public $belongsTo = array(
		'Curso' => array(
			'className' => 'Curso',
			'foreignKey' => 'curso_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'ContenidoCurso' => array(
			'className' => 'ContenidoCurso',
			'foreignKey' => 'contenido_curso_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Estudiante' => array(
			'className' => 'Estudiante',
			'foreignKey' => 'estudiante_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public function getParticipantes($nCurso){
		return $this->find('all',array(
			'conditions' => array(
				'EstudianteNota.curso_id' => $nCurso
			)
		));
	}

	public function getResultados($nId){
		return $this->query('
			SELECT * FROM estudiante_notas EN
			LEFT JOIN contenido_cursos CC ON CC.contenido_id = EN.contenido_curso_id
			LEFT JOIN contenidos CO ON CO.curso_id = EN.curso_id AND CO.id = CC.contenido_id
			WHERE EN.curso_id = ' .$nId
		);
	}

	public function getNotasCargadas($nCurso,$nDocente)
	{
		return $this->find('all',array(
			'conditions' => array(
				'EstudianteNota.curso_id' => $nCurso,
				'EstudianteNota.docente_id' => $nDocente
			),
		));

	}

	public function getEvaluaciones($nCurso,$nEstudiante){
		return $this->find('all',array(
			'conditions' => array(
				'EstudianteNota.curso_id' => $nCurso,
				'EstudianteNota.estudiante_id' => $nEstudiante,
			),
			'recursive' => -1,
			'fields' => array(
				'EstudianteNota.id','EstudianteNota.curso_id','EstudianteNota.calificacion',
				'EstudianteNota.responsable','EstudianteNota.procesada','ContenidoCurso.detalle',
				'ContenidoCurso.escala','ContenidoCurso.ponderacion'
			),
			'order' => array('EstudianteNota.contenido_curso_id'),
			'joins' => array(
				array(
					'table' => 'contenido_cursos',
					'alias' => 'ContenidoCurso',
					'type'  => 'RIGHT',
					'conditions' => array('ContenidoCurso.id = EstudianteNota.contenido_curso_id')
				)
			)
		));
	}

	public function getTotalNotasCargadas($nCurso,$nDocente)
	{
		return $this->find('count',array(
			'conditions' => array(
				'EstudianteNota.curso_id' => $nCurso,
				'EstudianteNota.docente_id' => $nDocente
			),
		));

	}
}
