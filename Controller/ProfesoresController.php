<?php
class ProfesoresController extends AppController{

    public $name = "Profesores";

    public $uses = array('Curso','Docente','Estudiante','EstudianteCurso','EstudianteNota','ContenidoCurso',
        'Asignatura','AsignaturaPrograma'
    );

    public $paginate = array(
        'Curso' => array('limit' => 20),
        'Docente' => array('limit' => 20),
        'Asignatura' => array('limit' => 20),
        'Estudiante' => array('limit' => 20),
        'EstudianteCurso' => array('limit' => 20),
        'EstudianteNota' => array('limit' => 20),
        'ContenidoCurso' => array('limit' => 20),
        'AsignaturaPrograma' => array('limit' => 20),
    );

	public function beforeFilter()
    {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
	}

	public function isAuthorized($user)
    {
		if( $user['rol_id'] <= 4 || $user['rol_id'] == 8 ){
			return true;
		}else{
			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}		
		return parent::isAuthorized($user);
	}

    public function asignaciones()
    {
		if ( !$this->request->query('DocenteId') ) 
		{
			$this->Flash->error('Su solicitud no puede ser procesada');
			return $this->redirect(Router::url('/'));
		}
        $nDocenteId = $this->request->query('DocenteId');
        $aDocente = $this->Docente->getDatos($nDocenteId,0);
        $aOptions['conditions'] = array(
            'Curso.docentes LIKE' => '%'.$aDocente['Docente']['cedula'].'%'
        );
        $aOptions['order'] = array('Curso.id' => 'DESC');
        $aOptions['limit'] = 20;
        if ($this->request->query('PeriodoId')) {
            $aOptions['conditions']['Curso.periodo_id'] = $this->request->query('PeriodoId');
        }
        if ($this->request->query('ProgramaId')) {
            $aOptions['conditions']['Curso.programa_id'] = $this->request->query('ProgramaId');
        }
        if ($this->request->query('AsignacionId')) {
            $aOptions['conditions']['Curso.id'] = $this->request->query('AsignacionId');
        }
        // Cargo los Periodos
        $aPeriodosCurso = $this->Curso->getPeriodosAsignados($aDocente['Docente']['cedula']);
        foreach ($aPeriodosCurso as $key) {
            $aIdPeriodos[] = $key['Curso']['periodo_id'];
        }
        // Cargo los Programas
        $aProgramasCurso = $this->Curso->getProgramasAndPeriodosAsignados($aDocente['Docente']['cedula']);
        foreach ($aProgramasCurso as $key) {
            $aIdProgramas[] = $key['Curso']['programa_id'];
        }
        $aProgramas = $this->Curso->Programa->find('list',array(
            'fields'=> array('Programa.id','Programa.name'),
            'conditions' => array('Programa.id' => $aIdProgramas),
            'order' => array('Programa.id' => 'DESC')
        ));
        $aPeriodos = $this->Curso->Periodo->find('list',array(
            'fields'=> array('Periodo.id','Periodo.name'),
            'conditions' => array('Periodo.id' => $aIdPeriodos),
            'order' => array('Periodo.id' => 'DESC')
        ));
        $this->Paginator->settings = $aOptions;
        $aCursos = $this->Paginator->paginate('Curso');
        $this->set(compact('aCursos','aDocente','nDocenteId','aPeriodos','aProgramas'));

    }

    public function participantes_cursos()
    {
		if ( !$this->request->query('DocenteId') ) 
		{
			$this->Flash->error('Su solicitud no puede ser procesada');
			return $this->redirect(Router::url('/'));
		}
		if ( !$this->request->query('CursoId') ) 
		{
			$this->Flash->error('Su solicitud no puede ser procesada');
			return $this->redirect(Router::url('/'));
		}
        $nCurso = $this->request->query('CursoId');
        $nDocenteId = $this->request->query('DocenteId');
        $aCurso = $this->Curso->getDatos($nCurso);
        $aDocente = $this->Docente->getDatos($nDocenteId,0);

        if ( $this->EstudianteCurso->getTotalParticipantes($nCurso) == 0 ) {
            $this->Flash->info('El cursono tiene participantes registrados');
            return $this->redirect(array('action' => 'asignaciones','?' => array('DocenteId' => $nDocenteId)));
        }
        /*
        $aMysParticipantes = $this->EstudianteCurso->find('all',array( 
            'fields' => array(
                'EstudianteCurso.curso_id','EstudianteCurso.estudiante_id','EstudiantePrograma.programa_id',
                'Estudiante.id','Estudiante.cedula','Estudiante.apellidos','Estudiante.nombres',
                'Estudiante.email','Estudiante.telefonos','Estudiante.expediente'                
            ),
            'joins' => array(
                array(
                    'table' => 'estudiante_programas',
                    'alias' => 'EstudiantePrograma',
                    'type'  => 'INNER',
                    'conditions' => array(
                        'EstudiantePrograma.estudiante_id = EstudianteCurso.estudiante_id AND EstudiantePrograma.programa_id = EstudianteCurso.programa_id'
                    )
                ),
                array(
                    'table' => 'estudiantes',
                    'alias' => 'Estudiante',
                    'type'  => 'INNER',
                    'conditions' => array('Estudiante.id = EstudiantePrograma.estudiante_id')
                )
            ),
            'conditions' => array(
                'EstudianteCurso.curso_id' => $nCurso,
                'EstudianteCurso.programa_id' => $aCurso['Programa']['id'],
            ),
            'recursive' => -1,
            'order' => array('Estudiante.apellidos','Estudiante.nombres'),
            'limit' => 20
        ));
        */
        $this->Paginator->settings = array(
            'conditions' => array('EstudianteCurso.curso_id' => $nCurso),
            'order' => array('Estudiante.apellidos','Estudiante.nombres','EstudianteCurso.id'),
            'limit' => 20
        );        
        $aParticipantes = $this->Paginator->paginate('EstudianteCurso');
        $this->set(compact('aParticipantes','aDocente','aCurso','nDocenteId','nCurso'));
    }

    public function calificaciones()
    {
		if ( !$this->request->query('DocenteId') ) 
		{
			$this->Flash->error('Su solicitud no puede ser procesada');
			return $this->redirect(Router::url('/'));
		}
		if ( !$this->request->query('CursoId') ) 
		{
			$this->Flash->error('Su solicitud no puede ser procesada');
			return $this->redirect( Router::url('/') );
		}

        $nCurso     = $this->request->query('CursoId');
        $nDocenteId = $this->request->query('DocenteId');
        $aCurso     = $this->Curso->getDatos($nCurso);
        $aDocente   = $this->Docente->getDatos($nDocenteId,0);
        $nIndicadores = $this->Curso->Contenido->getTotalIndicadores($nCurso);

        if ( $this->EstudianteCurso->getTotalParticipantes($nCurso) == 0 )
        {
            $this->Flash->info('El cursono tiene participantes registrados');
            return $this->redirect(array('action' => 'asignaciones','?' => array('DocenteId' => $nDocenteId)));
        }
        if ( $nIndicadores == 0 )
        {
            $this->Flash->info('No tiene indicadores registrados');
            return $this->redirect(array('action' => 'asignaciones','?' => array('DocenteId' => $nDocenteId)));
        }
        $nCols = $this->ContenidoCurso->getTotalContenidoCurso($nCurso,$nDocenteId);
        if ( $nCols == 0 ) 
        {
            $this->Flash->info('No tiene plan de evalución definido');
            return $this->redirect(array('action' => 'asignaciones','?' => array('DocenteId' => $nDocenteId)));
        }
        $aMateria = $this->AsignaturaPrograma->getNotaMinima($aCurso['Programa']['id'],$aCurso['Asignatura']['id']);
        if ($aMateria['AsignaturaPrograma']['nota_minima'] != "")
        {
            $sRequisito = $aMateria['AsignaturaPrograma']['nota_minima'];
        }else{
            $sRequisito = $aCurso['Programa']['nota_minima'];
        }
        $nTipoNota = intval($aCurso['Asignatura']['tipo_nota']);
        $aContenidos = $this->ContenidoCurso->find('all',array(
            'conditions' => array(
                'ContenidoCurso.curso_id' => $nCurso,
                'ContenidoCurso.docente_id' => $nDocenteId,
            ),
            'recursive' => -1,
            'order' => array('ContenidoCurso.id' => 'ASC')
        ));
        $aInscritos = $this->EstudianteNota->find('all',array(
            'fields' => array('EstudianteNota.estudiante_id'),
            'conditions' => array(
                'EstudianteNota.curso_id' => $nCurso,
                'EstudianteNota.docente_id' => $nDocenteId,
            ),
            'recursive' => -1,
            'order' => array('EstudianteNota.estudiante_id'),
            'group' => array('EstudianteNota.estudiante_id'),            
        ));
        if (count($aInscritos) == 0) 
        {
            $this->Flash->info('No tiene calificaciones registradas');
            return $this->redirect(array('action' => 'asignaciones','?' => array('DocenteId' => $nDocenteId)));
        }
        foreach ($aInscritos as $key ) 
        {
            $aResult[] = $key['EstudianteNota']['estudiante_id'];
        }
        $aParticipantes = $this->Estudiante->find('all',array(
            'fields' => array('Estudiante.id','Estudiante.cedula','Estudiante.apellidos','Estudiante.nombres'),
            'conditions' => array('Estudiante.id' => $aResult),
            'recursive' => -1,
            'order' => array('Estudiante.apellidos','Estudiante.nombres')
        ));
        $nTotal = count($aParticipantes);
        for ($i=0; $i < $nTotal; $i++) 
        { 
            $aNotas = $this->EstudianteNota->find('all',array(
                'conditions' => array(
                    'EstudianteNota.curso_id' => $nCurso,
                    'EstudianteNota.docente_id' => $nDocenteId,
                    'EstudianteNota.estudiante_id' => $aParticipantes[$i]['Estudiante']['id']
                ),
                'recursive' => -1,
                'order' => array('EstudianteNota.contenido_curso_id' => 'ASC')
            ));
            $aParticipantes[$i]['Nota'] = $aNotas;
        }
        $this->set(compact('aParticipantes','aContenidos','nCols','aDocente','aCurso','nDocenteId','nCurso','sRequisito','nTipoNota','nIndicadores'));
    }

    public function listadeclase()
    {
        $id = $this->request->params['pass'][0];
        if(null == $id){
            return $this->redirect(Router::url('/'));
        }
        $nCurso = $id;
        $aEstudiantes = $this->EstudianteNota->getParticipantes($id);
        $this->set(compact('aEstudiantes','nCurso'));
    }

    public function resultados()
    {
        $nCurso = $this->request->query('CursoId');
        $nDocente = $this->request->query('DocenteId');
        
        if (empty($nCurso) || empty($nDocente)) {
            $this->Flash->info('No es posible procesar su solicitud');            
            return $this->redirect(array('action' => 'asignaciones', '?' => array('DocenteId' => $nDocente)));
        }

        // 1. Obtener datos básicos del Curso
        $this->Curso->recursive = 1;
        $aCurso = $this->Curso->read(null, $nCurso);
        if (empty($aCurso)) {
            $this->Flash->info('No es posible procesar su solicitud');
            return $this->redirect(array('action' => 'asignaciones', '?' => array('DocenteId' => $nDocente)));
        }

		$nIndicadores = $this->Curso->Contenido->getTotalIndicadores($nCurso);
        if ( $nIndicadores == 0 )
        {
            $this->Flash->info('No tiene indicadores registrados');
            return $this->redirect(array('action' => 'asignaciones', '?' => array('DocenteId' => $nDocente)));
        }

        //  Obtener tipo de nota desde Asignatura
        $nTipoNota = $aCurso['Asignatura']['tipo_nota'] ?? 0; // 0=Cuantitativa, 1=Cualitativa
        $sRequisito = $aCurso['Programa']['nota_minima'] ?? 12;

        // 2. Obtener datos del Docente
        $this->Docente->Behaviors->load('Containable'); 
        $aDocente = $this->Docente->find('first', [
            'conditions' => ['Docente.id' => $nDocente],
            'contain' => ['Usuario'] 
        ]);
        if (empty($aDocente)) {
            $this->Flash->info('No es posible procesar su solicitud');
            return $this->redirect(array('action' => 'asignaciones', '?' => array('DocenteId' => $nDocente)));
        }
        
        // 3. Obtener todas las Evaluaciones (ContenidoCurso)
        $aContenidos = $this->ContenidoCurso->find('all', [
            'conditions' => ['ContenidoCurso.curso_id' => $nCurso],
            'order' => ['ContenidoCurso.created' => 'ASC']
        ]);
        $nCols = count($aContenidos);

        if ( $nCols == 0 ) 
        {
            $this->Flash->info('No tiene plan de evalución definido');
            return $this->redirect(array('action' => 'asignaciones', '?' => array('DocenteId' => $nDocente)));
        }				

        // 4. Obtener Estudiantes y sus Notas
        $this->EstudianteCurso->Behaviors->load('Containable');

        $participantes = $this->EstudianteCurso->find('all', [
            'conditions' => [
                'EstudianteCurso.curso_id' => $nCurso,
                'EstudianteCurso.activo' => 1
            ],
            // Containable anidado: EstudianteCurso -> Estudiante -> EstudianteNota
            'contain' => [
                'Estudiante' => [
                    'fields' => ['id', 'cedula', 'nombres', 'apellidos', 'name'],                    
                    'EstudianteNota' => [
                        'conditions' => [
                            'EstudianteNota.curso_id' => $nCurso,
                            //'EstudianteNota.docente_id' => $nDocente 
                        ],
                        'fields' => ['contenido_curso_id', 'calificacion', 'procesada']
                    ]
                ]
            ],
            'order' => ['Estudiante.apellidos' => 'ASC', 'Estudiante.nombres' => 'ASC']
        ]);

        // 5. Crear el Mapa de Notas (NotasMap)
        $aParticipantesConNotas = [];
        foreach ($participantes as $participante) {
            
            $notasSource = $participante['Estudiante']['EstudianteNota'] ?? []; 
            
            $notasIndexadas = [];
            foreach ($notasSource as $nota) {
                $notasIndexadas[$nota['contenido_curso_id']] = [
                    'calificacion' => $nota['calificacion'],
                    'procesada' => $nota['procesada']
                ];
            }
            
            $aParticipantesConNotas[] = [
                'Estudiante' => $participante['Estudiante'],
                'EstudianteCurso' => $participante['EstudianteCurso'],
                'NotasMap' => $notasIndexadas 
            ];
        }

        // 6. Enviar datos a la vista
        $this->set(compact('nDocente', 'nCurso', 'aCurso', 'aDocente', 'aContenidos', 'nCols', 
			'sRequisito', 'nTipoNota','nIndicadores')
		);
        $this->set('aParticipantes', $aParticipantesConNotas); 
        
        $this->EstudianteCurso->Behaviors->unload('Containable');
        $this->Docente->Behaviors->unload('Containable');
    }

    public function myresultados()
    {
        $nCursoId =  $this->request->query('CursoId');
        $nDocenteId = $this->request->query('DocenteId');

        /* Leo los datos delcurso */
        $aCurso = $this->Curso->getDatos($nCursoId,1);

        /* Verifico estudiantes inscritos */
        if ( $this->EstudianteCurso->getTotalParticipantes($nCursoId) == 0 ) {
            $this->Flash->info('No hay participantes registrados');
            return $this->redirect(array('action' => 'asignaciones', '?' => array('DocenteId' => $nDocenteId)));
        }

        /* Verifico si hay plan de evalución definido */
        if ( ( $nContenidos = $this->ContenidoCurso->getTotalContenidoCurso($nCursoId,$nDocenteId) ) == 0) {
            $this->Flash->info('No hay plan de evaluación definido');
            return $this->redirect(array('action' => 'asignaciones', '?' => array('DocenteId' => $nDocenteId)));
        }

        /* Leo el plan de evaluacion */
        $aContenidos = $this->ContenidoCurso->getContenidos($nCursoId,$nDocenteId);

        /* Creo el array con los datos de estudiantes y evaluaciones */
        $aEstudiantes = $this->EstudianteNota->find('all',array(
            'conditions' => array(
                'EstudianteNota.curso_id' => $nCursoId,
                'EstudianteNota.docente_id' => $nDocenteId
                //'EstudianteNota.estudiante_id' => 28063
            ),
            'recursive' => -1,
            'fields' => array(
                'Estudiante.id','Estudiante.cedula','Estudiante.nombres','Estudiante.apellidos',
                'EstudianteNota.estudiante_id','EstudianteNota.curso_id','EstudianteNota.docente_id'
            ),
            'joins' => array(
                array(
                    'table' => 'estudiantes',
                    'alias' => 'Estudiante',
                    'type'  => 'INNER',
                    'conditions' => array('Estudiante.id = EstudianteNota.estudiante_id')
                )
            ),
            'group' => array(
                'Estudiante.id','Estudiante.cedula','Estudiante.nombres','Estudiante.apellidos',
                'EstudianteNota.estudiante_id','EstudianteNota.curso_id','EstudianteNota.docente_id'
            ),
            'order' => array('Estudiante.apellidos','Estudiante.nombres')
        ));
        
        if ( count($aEstudiantes) == 0) {
            $this->Flash->info('No hay calificaciones registradas');
            return $this->redirect(array('action' => 'asignaciones', '?' => array('DocenteId' => $nDocenteId)));
        }

        /* Leo las calificaciones de cada evaluación */
        $aCalificaciones = $this->EstudianteNota->find('all',array(
            'conditions' => array(
                'EstudianteNota.curso_id' => $nCursoId,
                'EstudianteNota.docente_id' => $nDocenteId
            ),
            'recursive' => -1,
            'fields' => array(
                'EstudianteNota.estudiante_id','EstudianteNota.contenido_curso_id','EstudianteNota.calificacion',
                'EstudianteNota.responsable','ContenidoCurso.escala','ContenidoCurso.ponderacion'
            ),
            'joins' => array(
                array(
                    'table' => 'contenido_cursos',
                    'alias' => 'ContenidoCurso',
                    'type'  => 'INNER',
                    'conditions' => array('ContenidoCurso.id = EstudianteNota.contenido_curso_id')
                )
            ),
            'order' => array('EstudianteNota.estudiante_id','EstudianteNota.contenido_curso_id')
        ));

        for ($i=0; $i < sizeof($aEstudiantes); $i++) { 
            $aNotas = array_filter($aCalificaciones, function($aValues) use($aEstudiantes,$i) {
                return $aValues['EstudianteNota']['estudiante_id'] == $aEstudiantes[$i]['EstudianteNota']['estudiante_id'];
            },ARRAY_FILTER_USE_BOTH);
            $aEstudiantes[$i]['Calificaciones'] = array_values($aNotas);
        }
        
        /* Leo el tipo de nota y la nota minima */
        $nTipoNota = $aCurso['Asignatura']['tipo_nota'];
        if ( $aCurso['Asignatura']['nota_minima'] != "") {
            $sRequisito = $aCurso['Asignatura']['nota_minima'];
        } else {
            $sRequisito = $aCurso['Programa']['nota_minima'];
        }

        $sResponsable = $this->Docente->getIdentificador($nDocenteId);
        $this->set('estudianteNotas',$aEstudiantes);
        $this->set(compact('aCurso','aEstudiantes','nContenidos','aContenidos','sRequisito','nTipoNota',
            'sResponsable','nCursoId','nDocenteId',)
        );
    }

    public function evaluaciones() {
        // 1. Deshabilitar el Layout para que solo se renderice el contenido de la vista
        $this->layout = false;
        // 2. Verificar que la solicitud sea AJAX (opcional pero recomendado)
        if (!$this->request->is('ajax')) {
            // Redirigir o manejar error si no es una solicitud AJAX
            throw new NotFoundException(); 
        }

        if ($this->request->is('ajax')) {
            $cursoId = $this->request->data('curso_id');
            
            // 3. Buscar los contenidos de evaluación para el curso_id
            $planEvaluacion = $this->ContenidoCurso->find('all', array(
                'conditions' => array(
                    'ContenidoCurso.curso_id' => $cursoId
                    // Podrías añadir condiciones para el docente_id si fuera relevante
                ),
                'order' => array('ContenidoCurso.fecha' => 'ASC')
            ));
            
            // 4. Pasar los datos a la vista del modal
            $this->set(compact('planEvaluacion'));
            
            // 5. Renderizar la vista específica para el contenido del modal
            //$this->render('/Elements/plan_evaluacion_modal'); 
            // Nota: Esto buscará el archivo en app/View/Elements/plan_evaluacion_modal.ctp
        }
    }

    public function guardarNotaAjax() {
        // Esto es vital para manejar peticiones AJAX en CakePHP
        $this->autoRender = false; 
        $this->layout = 'ajax';

        if ($this->request->is('post')) {
            $data = $this->request->data;

            // 1. Sanear y validar datos
            $cedula = $data['cedula'];
            $evalId = $data['eval_id'];
            $calificacion = $data['calificacion'];
            $cursoId = $data['curso_id'];
            $docenteId = $data['docente_id'];

            // 2. Buscar si ya existe un registro (UPDATE) o crear uno nuevo (INSERT)
            $estudiante = $this->Estudiante->findByCedula($cedula);
            $estudianteId = $estudiante['Estudiante']['id'];

            $existingNote = $this->EstudianteNota->find('first', array(
                'conditions' => array(
                    'EstudianteNota.estudiante_id' => $estudianteId,
                    'EstudianteNota.contenido_curso_id' => $evalId,
                    'EstudianteNota.curso_id' => $cursoId
                )
            ));
            
            $notaSaveData = array(
                'estudiante_id' => $estudianteId,
                'contenido_curso_id' => $evalId,
                'curso_id' => $cursoId,
                'calificacion' => $calificacion,
                'docente_id' => $docenteId,
                // ... otros campos de auditoría si los tienes
            );

            if ($existingNote) {
                // UPDATE
                $this->EstudianteNota->id = $existingNote['EstudianteNota']['id'];
                $newId = $existingNote['EstudianteNota']['id'];
            } else {
                // INSERT
                $this->EstudianteNota->create();
                $newId = null;
            }

            if ($this->EstudianteNota->save($notaSaveData)) {
                // Devolver éxito y el ID de la nota (útil si se acaba de crear)
                if (!$existingNote) {
                    $newId = $this->EstudianteNota->id; // Obtener el ID del nuevo registro
                }
                echo json_encode(['status' => 'success', 'new_nota_id' => $newId]);
            } else {
                // Devolver error
                header("HTTP/1.1 500 Internal Server Error");
                echo json_encode(['status' => 'error', 'message' => 'Fallo al guardar en la base de datos.']);
            }
        } else {
            // Petición incorrecta
            header("HTTP/1.1 405 Method Not Allowed");
            echo json_encode(['status' => 'error', 'message' => 'Método no permitido.']);
        }
    }

}