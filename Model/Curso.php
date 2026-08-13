<?php
App::uses('AppModel', 'Model');

class Curso extends AppModel {

	public $actsAs = array('Search.Searchable');

	public $validate = array(
		'sede_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'oferta_id' => array(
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
		'trayecto_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'asignatura_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'escala_minima' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'escala_maxima' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'docentes' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			/*'isDigit' => array(
				'rule' => '/^[0-9]{7,}$/i',
				'message' => 'Ingresa el número de cédula'
			),*/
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
				'rule' => array('isUnique', array('sede_id','periodo_id','programa_id','trayecto_id',
					'asignatura_id','docente_id','seccion'
				),false),
				'message' => 'Ya está registrado'
			)
		),
		'cupos' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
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
		'aula_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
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

	public $filterArgs = array(
		'sede_id' => array(
			'type' => 'value',
			'field' => 'Curso.sede_id'
		),
		'periodo_id' => array(
			'type' => 'value',
			'field' => 'Curso.periodo_id'
		),
		'carrera_id' => array(
			'type' => 'value',
			'field' => 'Curso.carrera_id'
		),
		'programa_id' => array(
			'type' => 'value',
			'field' => 'Curso.programa_id'
		),
		'asignatura_id' => array(
			'type' => 'value',
			'field' => 'Curso.asignatura_id'
		),
		'trayecto_id' => array(
			'type' => 'value',
			'field' => 'Curso.trayecto_id'
		),
		'docente_id' => array(
			'type' => 'value',
			'field' => 'Curso.docente_id'
		),
		'docentes' => array(
			'type' => 'like',
			'field' => 'Curso.docentes'
		),
		'seccion' => array(
			'type' => 'value',
			'field' => 'Curso.seccion'
		),
		'control' => array(
			'type' => 'value',
			'field' => 'Curso.id'
		),		
	);

	public $belongsTo = array(
		'Sede' => array(
			'className' => 'Sede',
			'foreignKey' => 'sede_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Oferta' => array(
			'className' => 'Oferta',
			'foreignKey' => 'oferta_id',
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
		'Carrera' => array(
			'className' => 'Carrera',
			'foreignKey' => 'carrera_id',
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
		'Trayecto' => array(
			'className' => 'Trayecto',
			'foreignKey' => 'trayecto_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Asignatura' => array(
			'className' => 'Asignatura',
			'foreignKey' => 'asignatura_id',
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
		'Aula' => array(
			'className' => 'Aula',
			'foreignKey' => 'aula_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public $hasMany = array(
		'Contenido' => array(
			'className' => 'Contenido',
			'foreignKey' => 'curso_id',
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
		'EstudianteCurso' => array(
			'className' => 'EstudianteCurso',
			'foreignKey' => 'curso_id',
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
		'EstudianteNota' => array(
			'className' => 'EstudianteNota',
			'foreignKey' => 'curso_id',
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

	public function isDigit($check) {
        $value = array_values($check);
        $value = $value[0];
		$patron = "/^[[:digit:]]+$/";
		return preg_match($patron, $value);
        //return preg_match('/^[a-zA-Z0-9_ \-]*$/', $value);
    }	

	public function getDatos($id,$nLevel=0){
		return $this->find('first',array('conditions' => array('Curso.id' => $id),'recursive' => $nLevel));
	}

	public function getCursosOfertados($nPeriodoId){
		return $this->find('all',array(
			'conditions' => array(
				'Curso.periodo_id' => $nPeriodoId,
				'Curso.activo' => 1
			),
			'recursive' => -1
		));
	}

	public function getCursosProgramados($nSedeId,$nProgramaId){
		return $this->find('all',array(
			'conditions' => array(
				'Curso.sede_id' => $nSedeId,
				'Curso.programa_id' => $nProgramaId,
				'Curso.activo' => 1
			),
			'recursive' => -1
		));
	}

	public function getOfertaCursos($nPeriodo,$nPrograma){
		return $this->find('all',array(
			'conditions' => array(
				'Curso.periodo_id' => $nPeriodo,
				'Curso.programa_id' => $nPrograma,
				'Curso.activo' => 1
			)
		));
	}

	public function getTrayectos($nSede,$nPeriodo,$nPrograma){
		return $this->find('all',array(
			'conditions' => array(
				'Curso.sede_id' => $nSede,
				'Curso.periodo_id' => $nPeriodo,
				'Curso.programa_id' => $nPrograma,
				'Curso.activo' => 1
			),
			'recursive' => -1,
			'fields' => 'Curso.trayecto_id',
			'group' => 'Curso.trayecto_id',
		));
	}

	public function listaTrayectos($aLista){
		return $this->Trayecto->getOfertados($aLista);
	}

	public function getSecciones($nSede,$nPeriodo,$nPrograma){
		return $this->find('all',array(
			'conditions' => array(
				'Curso.sede_id' => $nSede,
				'Curso.periodo_id' => $nPeriodo,
				'Curso.programa_id' => $nPrograma,
				'Curso.activo' => 1
			),
			'recursive' => -1,
			'fields' => 'Curso.seccion',
			'group' => 'Curso.seccion',
		));
	}

	public function getOfertas($nSede,$nPeriodo,$nPrograma,$nTrayecto,$sSeccion){
		return $this->find('all',array(
			'conditions' => array(
				'Curso.sede_id' => $nSede,
				'Curso.periodo_id' => $nPeriodo,
				'Curso.programa_id' => $nPrograma,
				'Curso.trayecto_id' => $nTrayecto,
				'Curso.seccion' => $sSeccion,
				'Curso.activo' => 1
			)
		));
	}

	public function getCurso($id,$nLevel=0){
		return $this->find('first',array(
			'conditions' => array('Curso.id' => $id),
			'recursive' => $nLevel
		));
	}

	public function getPeriodosAsignados($nCedula){
		return $this->find('all',array(
			'fields' => array('Curso.periodo_id'),
			'conditions' => array('Curso.docentes LIKE' => '%'.$nCedula.'%'),
			'recursive' => -1,
			'group' => array('Curso.periodo_id'),
			'order' => array('Curso.periodo_id' => 'DESC')
		));
	}

	public function getProgramasAndPeriodosAsignados($nCedula){
		return $this->find('all',array(
			'fields' => array('Curso.programa_id'),
			'conditions' => array('Curso.docentes LIKE' => '%'.$nCedula.'%'),
			'recursive' => -1,
			'group' => array('Curso.programa_id'),
			'order' => array('Curso.programa_id' => 'DESC')
		));
	}

	public function getAvancesProcesosORM($data = array())
	{
		// Alias para el objeto de la base de datos para usar expresiones (COUNT, COALESCE)
		$db = $this->getDataSource();
		
		// 1. Subconsultas para los COUNT (Optimizadas)
		$inscritosSubQuery = $db->buildStatement(
			array(
				'fields' => array('curso_id', 'COUNT(id) AS inscritos'),
				'table' => 'estudiante_cursos',
				'alias' => 'EstudianteCursoCount',
				'group' => array('curso_id'),
			),
			$this
		);

		$contenidosSubQuery = $db->buildStatement(
			array(
				'fields' => array('curso_id', 'COUNT(id) AS contenidos'),
				'table' => 'contenido_cursos',
				'alias' => 'ContenidoCursoCount',
				'group' => array('curso_id'),
			),
			$this
		);

		$notasSubQuery = $db->buildStatement(
			array(
				'fields' => array('curso_id', 'COUNT(id) AS notas_registradas'),
				'table' => 'estudiante_notas',
				'alias' => 'EstudianteNotaCount',
				'conditions' => array('calificacion <>' => ''),
				'group' => array('curso_id'),
			),
			$this
		);
		
		// 2. Definición de las condiciones (WHERE)
		$conditions = array(
			'Curso.periodo_id' => $data['periodo_id'],
			'Curso.sede_id' => $data['sede_id'],
		);

		if (!empty($data['carrera_id'])) {
			$conditions['Curso.carrera_id'] = $data['carrera_id'];
		}
		if (!empty($data['trayecto_id'])) {
			$conditions['Curso.trayecto_id'] = $data['trayecto_id'];
		}
		if (!empty($data['docente_id'])) {
			$conditions['Curso.docente_id'] = $data['docente_id'];
		}

		// 3. Configuración de la consulta principal
		$query = array(
			'fields' => array(
				'Curso.id', 'Docente.cedula', 'Docente.nombres', 'Docente.apellidos',
				'Programa.codigo', 'Asignatura.nombre', 'Curso.seccion',
				// Uso de COALESCE para manejar NULLs de los LEFT JOIN
				$db->expression("COALESCE(EstudianteCursoCount.inscritos, 0) AS inscritos"),
				$db->expression("COALESCE(ContenidoCursoCount.contenidos, 0) AS contenidos"),
				$db->expression("COALESCE(EstudianteNotaCount.notas_registradas, 0) AS notas_registradas")
			),
			'joins' => array(
				array(
					'table' => 'docentes', 'alias' => 'Docente', 'type' => 'INNER',
					'conditions' => array('Curso.docente_id = Docente.id'),
				),
				array(
					'table' => 'programas', 'alias' => 'Programa', 'type' => 'INNER',
					'conditions' => array('Curso.programa_id = Programa.id'),
				),
				array(
					'table' => 'asignaturas', 'alias' => 'Asignatura', 'type' => 'INNER',
					'conditions' => array('Curso.asignatura_id = Asignatura.id'),
				),
				// LEFT JOINs a las subconsultas
				array(
					'table' => "($inscritosSubQuery)", 'alias' => 'EstudianteCursoCount', 'type' => 'LEFT',
					'conditions' => array('Curso.id = EstudianteCursoCount.curso_id'),
				),
				array(
					'table' => "($contenidosSubQuery)", 'alias' => 'ContenidoCursoCount', 'type' => 'LEFT',
					'conditions' => array('Curso.id = ContenidoCursoCount.curso_id'),
				),
				array(
					'table' => "($notasSubQuery)", 'alias' => 'EstudianteNotaCount', 'type' => 'LEFT',
					'conditions' => array('Curso.id = EstudianteNotaCount.curso_id'),
				),
			),
			'conditions' => $conditions,
			'order' => array('Docente.cedula'),
			'recursive' => -1 
		);
		
		return $this->find('all', $query);
	}

	public function findAvancesProcesos($state, $query, $results = array())
    {
        if ($state === 'before') 
		{
            $db = $this->getDataSource();
            
            // 1. Subconsultas para los COUNT (Optimizadas)
            $inscritosSubQuery = $db->buildStatement(
                array(
                    'fields' => array('curso_id', 'COUNT(id) AS inscritos'),
                    'table' => 'estudiante_cursos',
                    'alias' => 'EstudianteCursoCount',
                    'group' => array('curso_id'),
                ),
                $this
            );

            $contenidosSubQuery = $db->buildStatement(
                array(
                    'fields' => array('curso_id', 'COUNT(id) AS contenidos'),
                    'table' => 'contenido_cursos',
                    'alias' => 'ContenidoCursoCount',
                    'group' => array('curso_id'),
                ),
                $this
            );

            $notasSubQuery = $db->buildStatement(
                array(
                    'fields' => array('curso_id', 'COUNT(id) AS notas_registradas'),
                    'table' => 'estudiante_notas',
                    'alias' => 'EstudianteNotaCount',
                    'conditions' => array('calificacion <>' => ''),
                    'group' => array('curso_id'),
                ),
                $this
            );
            
            // 2. Mapeo y Prefijo de Condiciones (SOLUCIÓN al error de ambigüedad)
            $newConditions = array();
            
            // Campos que pueden causar ambigüedad o vienen como clave plana de la URL
            $filtroKeys = array('sede_id', 'periodo_id', 'carrera_id', 'trayecto_id', 'docente_id');

            foreach ($filtroKeys as $key) 
			{
                if (isset($query['conditions'][$key])) 
				{
                    // ¡Corrección! Prefijar la condición con el alias del modelo 'Curso.'
                    $newConditions['Curso.' . $key] = $query['conditions'][$key];
                    
                    // Eliminar la clave sin prefijo del array de condiciones
                    unset($query['conditions'][$key]);
                }
            }
            
            // Combinar las nuevas condiciones con las condiciones restantes (si las hay)
            $query['conditions'] = array_merge($newConditions, $query['conditions']);

            // 3. Configuración de la consulta principal
            $query['fields'] = array(
                'Curso.id', 'Docente.cedula', 'Docente.nombres', 'Docente.apellidos',
                'Programa.codigo', 'Asignatura.nombre', 'Curso.seccion',
                $db->expression("COALESCE(EstudianteCursoCount.inscritos, 0) AS inscritos"),
                $db->expression("COALESCE(ContenidoCursoCount.contenidos, 0) AS contenidos"),
                $db->expression("COALESCE(EstudianteNotaCount.notas_registradas, 0) AS notas_registradas")
            );
            
            $query['joins'] = array(
                array('table' => 'docentes', 'alias' => 'Docente', 'type' => 'INNER', 'conditions' => array('Curso.docente_id = Docente.id')),
                array('table' => 'programas', 'alias' => 'Programa', 'type' => 'INNER', 'conditions' => array('Curso.programa_id = Programa.id')),
                array('table' => 'asignaturas', 'alias' => 'Asignatura', 'type' => 'INNER', 'conditions' => array('Curso.asignatura_id = Asignatura.id')),
                // LEFT JOINs a las subconsultas
                array('table' => "($inscritosSubQuery)", 'alias' => 'EstudianteCursoCount', 'type' => 'LEFT', 'conditions' => array('Curso.id = EstudianteCursoCount.curso_id')),
                array('table' => "($contenidosSubQuery)", 'alias' => 'ContenidoCursoCount', 'type' => 'LEFT', 'conditions' => array('Curso.id = ContenidoCursoCount.curso_id')),
                array('table' => "($notasSubQuery)", 'alias' => 'EstudianteNotaCount', 'type' => 'LEFT', 'conditions' => array('Curso.id = EstudianteNotaCount.curso_id')),
            );

            $query['recursive'] = -1;
            
            return $query;
        }		
        return $results;
    }

}
