<?php
App::uses('AppController', 'Controller');

class NotasController extends AppController {

	public $uses = array('Asignatura','AsignaturaPrograma','Estudiante','Historico','Periodo','Programa',
		'Curso', 'Contenido', 'ContenidoCurso', 'EstudianteCurso', 'Docente'
	);

	public $paginate = array('limit' => 20);

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 2 ){

			$aTraza = array(
				'INGRESA',
				'INGRESO AL MODULO NOTAS' 
			);
			
			$this->createTraza($aTraza);
			return true;

		} else {

			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}		
		return parent::isAuthorized($user);
	}
    
    public function index($id = null) {
        
        $cursoId = $this->request->query('cursoId');

        if( empty($cursoId) ){
            $this->Flash->error('No se ha especificado el curso', 'flash_error');
            $this->redirect( $this->Auth->redirectUrl() );
        }

		if (!$this->Curso->exists($cursoId)) {
			$this->Flash->error('No es posible procesar su solicitud');
			$this->redirect( $this->Auth->redirectUrl() );
		}

		$options = array('conditions' => array('Curso.' . $this->Curso->primaryKey => $cursoId));
		$aCurso = $this->Curso->find('first', $options);

		if( empty( $aCurso['Docente']['name']) ){
			$this->Flash->error('El curso no tiene un docente asignado, no es posible procesar su solicitud');
			$this->redirect( array('controller' => 'cursos', 'action' => 'view', $cursoId) );
		}
		
		$nIndicadores = $this->Contenido->getTotalIndicadores($cursoId);

        $nContenidos = $this->ContenidoCurso->getContenidoTotal($cursoId);

        $aDatosEstudiantes = $this->EstudianteCurso->find('all',array(
            'fields' => array(
                'EstudianteCurso.curso_id','EstudianteCurso.estudiante_id','EstudianteCurso.responsable',
				'EstudianteCurso.created','EstudianteCurso.activo','EstudiantePrograma.programa_id',
                'Estudiante.id','Estudiante.cedula','Estudiante.apellidos','Estudiante.nombres',
                'Estudiante.email','Estudiante.telefonos','Estudiante.expediente',
				'CONCAT(Estudiante.apellidos," ",Estudiante.nombres) AS full_name'
            ),
            'joins' => array(
                array(
                    'table' => 'estudiante_programas',
                    'alias' => 'EstudiantePrograma',
                    'type'  => 'INNER',
                    'conditions' => array(
                        'EstudiantePrograma.estudiante_id = EstudianteCurso.estudiante_id AND EstudiantePrograma.programa_id = EstudianteCurso.programa_id AND EstudiantePrograma.activo = 1'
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
                'EstudianteCurso.curso_id' => $aCurso['Curso']['id']                
            ),
            'recursive' => -1,
            'order' => array('Estudiante.apellidos','Estudiante.nombres'),
            'limit' => 20
        ));

		$this->Paginator->settings = array(
			'conditions' => array('EstudianteCurso.curso_id' => $aCurso['Curso']['id']),
			'order' => array('Estudiante.apellidos','Estudiante.nombres'),
			'limit' => 20
		);

		$aEstudiantes = $this->Paginator->paginate('EstudianteCurso');

        $userId = $this->Session->read('UsuarioActivo');
        $this->set(compact('cursoId','userId','aCurso','nIndicadores','aEstudiantes','aDatosEstudiantes','nContenidos'));
    }

	public function indicadores($id = null)
	{
		$this->layout = 'ajax';
		$aCurso = $this->Curso->find('first',array(
			'conditions' => array('Curso.id' => $id),
			'recursive' => 0
		));
		$aIndicadores = $this->Contenido->find('all',array(
			'conditions' => array('Contenido.curso_id' => $id),
			'order' => array('Contenido.created DESC'),
			'recursive' => 0
		));
		$aEscala = Configure::read('aEscala');
		$this->set(compact('aCurso','aIndicadores','aEscala'));
	}

	public function contenidos($id = null)
	{
		$this->layout = 'ajax';
		$aCurso = $this->Curso->find('first',array(
			'conditions' => array('Curso.id' => $id),
			'recursive' => 0
		));
		$nIndicadores = $this->ContenidoCurso->Curso->Contenido->getTotalIndicadores($aCurso['Curso']['id']);
		$aIndicadores = $this->Contenido->find('all',array(
			'conditions' => array('Contenido.curso_id' => $id),
			'order' => array('Contenido.created DESC'),
			'recursive' => 0
		));
		$aContenidoCurso = $this->ContenidoCurso->find('all',array(
			'conditions' => array('ContenidoCurso.curso_id' => $id),
			'recursive' => 0
		));
		$aEscala = Configure::read('aEscala');
		$this->set(compact('aCurso','aIndicadores','aEscala','aContenidoCurso','nIndicadores'));
	}

	public function evaluaciones($nCursoId = null)
	{
        // Orden de parámetros (asumiendo URL /curso/docente)
        $nCurso = (int)$nCursoId;
        
        if ( empty($nCurso) ) {
            $this->Flash->info('No es posible procesar su solicitud');
            $this->redirect( $this->Auth->redirectUrl() );
        }

		// 1. Obtener datos básicos del Curso
        
		$aCurso = $this->Curso->getDatos($nCurso);
        
        if (empty($aCurso)) {
            $this->Flash->info('No es posible procesar su solicitud');
            $this->redirect( $this->Auth->redirectUrl() );
        }

        $nDocente = $aCurso['Docente']['id'] ?? null;
		$nIndicadores = $this->Curso->Contenido->getTotalIndicadores($nCurso);

        if ( $nIndicadores == 0 )
        {
            $this->Flash->info('No tiene indicadores registrados');
            return $this->redirect(array('action' => 'index','?' => array('cursoId' => $nCurso)));
        }

        //  Obtener tipo de nota desde Asignatura
        $nTipoNota = $aCurso['Asignatura']['tipo_nota'] ?? 0; // 0=Cuantitativa, 1=Cualitativa
        $sRequisito = $aCurso['Programa']['nota_minima'] ?? 12;

        // 2. Obtener datos del Docente
        $this->Docente->Behaviors->load('Containable'); 
        $aDocente = $this->Docente->find('first', [
            'conditions' => ['Docente.id' => $aCurso['Docente']['id']],
            'contain' => ['Usuario'] 
        ]);

        if (empty($aDocente)) {
            $this->Flash->info('El Curso no tiene un docente asignado');
            return $this->redirect(array('action' => 'index','?' => array('cursoId' => $nCurso)));
        }

        $nContenidos = $this->ContenidoCurso->getTotalContenidoCurso($nCursoId,$nDocente);

        if( $nContenidos == 0 )
        {
            $this->Flash->info('No tiene plan de evaluación registrado');
            return $this->redirect(array('action' => 'index','?' => array('cursoId' => $nCurso)));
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
            return $this->redirect(array('action' => 'index','?' => array('cursoId' => $nCurso)));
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
                            'EstudianteNota.docente_id' => $nDocente 
                        ],
                        'fields' => ['contenido_curso_id', 'calificacion', 'procesada','responsable']
                    ]
                ]
            ],
            'order' => ['Estudiante.apellidos' => 'ASC', 'Estudiante.nombres' => 'ASC']
        ]);


        // 5. PROCESAMIENTO DE DATOS: Crear el Mapa de Notas (NotasMap)
        $aParticipantesConNotas = [];
        foreach ($participantes as $participante) {
            
            $notasSource = $participante['Estudiante']['EstudianteNota'] ?? []; 
            
            $notasIndexadas = [];
            foreach ($notasSource as $nota) {
                $notasIndexadas[$nota['contenido_curso_id']] = [
                    'calificacion' => $nota['calificacion'],
                    'procesada' => $nota['procesada'],
                    'responsable' => $nota['responsable'] // Agregar responsable al mapa de notas
                ];
            }
            
            $aParticipantesConNotas[] = [
                'Estudiante' => $participante['Estudiante'],
                'EstudianteCurso' => $participante['EstudianteCurso'],
                'NotasMap' => $notasIndexadas 
            ];
        }

        // 6. Enviar datos a la vista
        $this->set('aParticipantes', $aParticipantesConNotas); 
        $this->set(compact('nDocente', 'nCurso', 'aCurso', 'aDocente', 'aContenidos', 'nCols', 'sRequisito', 'nTipoNota','nIndicadores', 'nContenidos'));
        
        $this->EstudianteCurso->Behaviors->unload('Containable');
        $this->Docente->Behaviors->unload('Containable');
	}


}