<?php
App::uses('AppModel', 'Model');

class EstudianteCurso extends AppModel {

	public $actsAs = ['Containable'];

	public $validate = array(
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
		'programa_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'periodo_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'curso_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'unique' => array(
				'rule' => array('isUnique', array(
					'estudiante_id','programa_id','periodo_id','curso_id'), false
				),
				'message' => 'Ya tiene registrada la asignaturea en el período'
			)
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
		'Estudiante' => array(
			'className' => 'Estudiante',
			'foreignKey' => 'estudiante_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Programa' => array(
			'className' => 'Programa',
			'foreignKey' => 'programa_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Periodo' => array(
			'className' => 'Periodo',
			'foreignKey' => 'periodo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Curso' => array(
			'className' => 'Curso',
			'foreignKey' => 'curso_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public $hasMany = [
		'EstudianteNota' => [
			'className' => 'EstudianteNota',
            'foreignKey' => 'estudiante_id', 
            'conditions' => ['EstudianteNota.curso_id' => '{$current_curso_id}'] 
        ]
    ];

	public function getParticipantes($nCurso){
		return $this->find('all',array(
			'conditions' => array('EstudianteCurso.curso_id' => $nCurso),
			'order' => array('Estudiante.apellidos','Estudiante.nombres')
		));
	}

	public function getTotalParticipantes($nCursoId){
		return $this->find('count',array(
			'conditions' => array(
				'EstudianteCurso.curso_id' => $nCursoId
			)
		));
	}

	public function getTrayectos($nSede,$nPeriodo,$nPrograma){
		return $this->Curso->getTrayectos($nSede,$nPeriodo,$nPrograma);
	}

	public function listaTrayectos($aLista){
		return $this->Curso->listaTrayectos($aLista);
	}

	public function getSecciones($nSede,$nPeriodo,$nPrograma){
		return $this->Curso->getSecciones($nSede,$nPeriodo,$nPrograma);
	}

	public function getOfertaCursos($nSede,$nPeriodo,$nPrograma,$nTrayecto,$sSeccion){
		return $this->Curso->getOfertas($nSede,$nPeriodo,$nPrograma,$nTrayecto,$sSeccion);
	}	

	public function getCursosRegistrados($nEstudiante,$nPeriodo,$nPrograma){
		return $this->find('all',array(
			'conditions' => array(
				'EstudianteCurso.estudiante_id' => $nEstudiante,
				'EstudianteCurso.periodo_id' => $nPeriodo,
				'EstudianteCurso.programa_id' => $nPrograma				
			),
			'recursive' => -1
		));
	}

	public function getAlumnosInscritos($nPeriodo){
		return $this->find('all',array(
			'conditions' => array(
				'EstudianteCurso.periodo_id' => $nPeriodo,
			),
			'recursive' => -1,
			'fields' => array(
				'EstudianteCurso.periodo_id','EstudianteCurso.programa_id','EstudianteCurso.estudiante_id'
			),
			'group' => array(
				'EstudianteCurso.periodo_id','EstudianteCurso.programa_id','EstudianteCurso.estudiante_id'
			)
		));
	}	

	public function getInscritos($aOptions = array()){
		$this->Curso->recursive = -1;
		$aOptions['fields'] = array(			
			'Curso.id','Curso.sede_id','Curso.docente_id','Curso.asignatura_id','Curso.trayecto_id',
			'Estudiante.cedula','Estudiante.apellidos','Estudiante.nombres','Estudiante.expediente',
			'EstudianteCurso.curso_id',
			'EstudianteCurso.periodo_id','EstudianteCurso.programa_id','EstudianteCurso.estudiante_id',
		);
		/*$aOptions['group'] = array(
			'Curso.sede_id',
			'Estudiante.cedula','Estudiante.apellidos','Estudiante.nombres','Estudiante.expediente',
			'EstudianteCurso.periodo_id','EstudianteCurso.programa_id','EstudianteCurso.estudiante_id',			
		);*/
		/*$aOptions['order'] = array(
			'EstudianteCurso.periodo_id','EstudianteCurso.programa_id','EstudianteCurso.estudiante_id'
		);*/
		#pr($aOptions);
		return $this->Curso->find('all',$aOptions);
	}

	public function getNuevosInscritos($aOptions = array()){
		$aOptions['fields'] = array(
			'EstudianteCurso.periodo_id','EstudianteCurso.programa_id','EstudianteCurso.estudiante_id',
			'Estudiante.cedula','Estudiante.apellidos','Estudiante.nombres','Estudiante.expediente'
		);
		$aOptions['group'] = array(
			'EstudianteCurso.periodo_id','EstudianteCurso.programa_id','EstudianteCurso.estudiante_id',
			'Estudiante.cedula','Estudiante.apellidos','Estudiante.nombres','Estudiante.expediente'
		);
		$aOptions['joins']= array(
			array(
				'table' => 'cursos',
				'alias' => 'Curso',
				'type'  => 'LEFT',
				'conditions' => array('Curso.id = EstudianteCurso.curso_id')
			),
			array(
				'table' => 'sedes',
				'alias' => 'Sede',
				'type'  => 'LEFT',
				'conditions' => array('Sede.id = Curso.sede_id')
			),
			array(
				'table' => 'estudiantes',
				'alias' => 'Estudiante',
				'type'  => 'LEFT',
				'conditions' => array('Estudiante.id = EstudianteCurso.estudiante_id')
			)
		);
		$aOptions['order'] = array(
			'EstudianteCurso.periodo_id','EstudianteCurso.programa_id','EstudianteCurso.estudiante_id'
		);
		$this->recursive = -1;
		return $this->find('all',$aOptions);
	}

	public function getInscripciones($nPeriodo){
		return $this->find('all',array(
			'conditions' => array(
				'EstudianteCurso.periodo_id' => $nPeriodo,
			),
			'recursive' => -1
		));
	}

	public function getPeriodosAcademicos($nIdEstudiante){
		return $this->find('all',array(
			'conditions' => array('EstudianteCurso.estudiante_id' => $nIdEstudiante),
			'recursive' => -1,
			'fields' => array('EstudianteCurso.periodo_id'),
			'group'  => array('EstudianteCurso.periodo_id'),
			'order'  => array('EstudianteCurso.periodo_id' => 'DESC'),
		));
	}

}
