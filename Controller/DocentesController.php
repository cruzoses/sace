<?php

App::uses('AppController', 'Controller');

class DocentesController extends AppController {

	public $aDocente;

	public $paginate = array(
        'Curso' => array('limit' => 20),
        'Docente' => array('limit' => 20),
        'EstudianteCurso' => array('limit' => 20),
        'ContenidoCurso' => array('limit' => 20)
    );

	public $uses = array(
        'Docente','Curso','ContenidoCurso','Estudiante','EstudianteCurso','EstudianteNota',
        'AsignaturaPrograma','Usuario' 
    );

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('UsuarioActivo.Docente')){
			$this->aDocente['Docente'] = $this->Session->read('UsuarioActivo.Docente.0');
		}
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 4 ){

			$aTraza = array(
				'INGRESA',
				'INGRESO AL MODULO ARCHIVOS A LA OPCION DOCENTES' 
			);			
			$this->createTraza($aTraza);
			return true;

		} elseif( $user['rol_id'] == 5 || $user['rol_id'] == 6) {

			$aLista = array('cursosasignados','listadeclase','contenido','actadenotas',
			'carganotas','grabaNotasAjax');

			if( in_array( $this->action, $aLista ) ){
				return true;
			}

		} elseif( $user['rol_id'] == 8) {

			$aLista = array('index','add','edit','view','nuevotoken');

			if( in_array( $this->action, $aLista ) ){
				return true;
			}			

		}else{

			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}		
		return parent::isAuthorized($user);
	}

	public function buscar(){
	}

	public function index() 
	{
		$this->Docente->recursive = 0;
		$this->Prg->commonProcess('Docente', array('paramType' => 'querystring'));
		$this->Paginator->settings['conditions'] = $this->Docente->parseCriteria($this->Prg->parsedParams());
		$this->set('docentes', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->Docente->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DEL DOCENTE ID No ' . $id
		);
		$this->createTraza($aTraza);
		$options = array('conditions' => array('Docente.' . $this->Docente->primaryKey => $id));
		$docente = $this->Docente->find('first',$options);
		$aCursos = $this->Docente->Curso->find('all',array(
			'conditions' => array('Curso.docente_id' => $id)
			#'conditions' => array('Curso.docentes LIKE' => '%'.$docente['Docente']['cedula'].'%')
		));
		$this->set(compact('docente','aCursos'));
		//$this->set('docente', $this->Docente->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->request->data['Docente']['token'] = $this->tokenRegistro();
			$this->Docente->create();
			if ($this->Docente->save($this->request->data)) {
				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DEL DOCENTE IDENTIFICADO CON EL No, DE CEDULA ' . 
					$this->request->data['Docente']['cedula']
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->Docente->validationErrors;
				//$errors = $this->Docente->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$this->set('aGeneros',Configure::read('aGeneros'));
	}

	public function edit($id = null) {
		if (!$this->Docente->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Docente->save($this->request->data)) {
				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DEL DOCENTE IDENTIFICADO CON EL No, DE CEDULA ' . 
					$this->request->data['Docente']['cedula']
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->Docente->validationErrors;
				//$errors = $this->Docente->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Docente.' . $this->Docente->primaryKey => $id));
			$this->request->data = $this->Docente->find('first', $options);
		}
		$this->set('aGeneros',Configure::read('aGeneros'));
	}

	public function delete($id = null) {
		if (!$this->Docente->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Docente->delete($id)) {
			$aTraza = array(
				'ELIMINA',
				'ELIMINA LA INFORMACION DEL DOCENTE IDENTIFICADO CON ID No. ' . $id
			);
			$this->createTraza($aTraza);
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function nuevotoken($id = null){
		if (!$this->Docente->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ( $this->request->is(array('post','put') ) ) {
			if ( ! empty( $this->request->data['Docente']['email'] ) ) {
				$sToken = $this->tokenRegistro();
				$this->request->data['Docente']['token'] = $sToken;
				$this->Docente->id = $this->request->data['Docente']['id'];
				$this->Docente->saveField('token',$sToken);
				if ( $this->enviarToken($this->request->data['Docente']['email'],$sToken) ) {
					$this->Flash->success('La información fué enviada correctamente.');
					return $this->redirect(array('action' => 'view',$id));
				} else {
					$this->Flash->error('No se logro enviar la información. Intenta nuevamente');
					return false;
				}
			} else{ 
				$this->Flash->info('Se necesita una dirección de correo electrónico');
			}
		} else {
			$options = array('conditions' => array('Docente.' . $this->Docente->primaryKey => $id));
			$this->request->data = $this->Docente->find('first', $options);			
		}
		$this->set('docente',$this->Docente->getDatos($id,0));
	}

	public function cursosasignados($id=null,$nPeriodo=null){

		if( $id != null ){

			$aDocente = $this->Docente->getDatos($id,0);
			$this->aDocente = $aDocente;

		}elseif( $this->request->query('DocenteId') != "" ) {

			$aDocente = $this->Docente->getDatos($this->request->query('DocenteId'),0);
			$this->aDocente = $aDocente;

		}else{

			$aDocente = $this->aDocente; 
		}

		$aInfo = $this->Session->read('UsuarioActivo.Docente');

		if ( count( $aInfo ) > 0 && $aInfo[0]['id'] !== $aDocente['Docente']['id'] ) {
			$this->Flash->info('Su solicitud no puede ser procesada');
			return $this->redirect( Router::url('/'));
		}

		if ( $aDocente['Docente']) {
			//$this->Flash->info('Comuniquese con la dirección de control de esudio');
			//return $this->redirect(Router::url('/'));
		}

		$aOptions = array();
		$aListaCursos = $this->Docente->getCursosAsignados($aDocente['Docente']['cedula']);

		if( count($aListaCursos) > 0 && $nPeriodo == null){
			$nPeriodo = $aListaCursos[0]['Curso']['periodo_id'];
		}

		$aOptions['conditions'] = array(							
			'Curso.docentes LIKE' => '%'.$aDocente['Docente']['cedula'].'%',
			'Curso.activo' => 1 
		);
		
		$aOptions['order'] = array('Curso.periodo_id' => 'DESC');
		if ($nPeriodo != null) {
			$aOptions['conditions']['Curso.periodo_id'] = $nPeriodo;
		}
		$aCursos = $this->Curso->find('all',$aOptions);	
		//pr($aCursos); exit();

		$aCursosPostgrado = $this->Docente->getCursosPostgrado($this->aDocente['Docente']['id']);
		if( count($aCursos) == 0 && count($aCursosPostgrado) == 0){
			$this->Flash->info('No tiene cursos asignados');
			return $this->redirect(Router::url('/'));
		}
		$lValido = $this->aDocente['Docente']['usuario_id'] == $this->Auth->user('id');
		if ($this->Session->check('aCursoActual')) {
			$this->Session->delete('aCursoActual');
		}
		$this->set(compact('aCursos','aDocente','lValido','aCursosPostgrado','aListaCursos'));
	}

	public function listadeclase($id=null,$nIdCurso=null){
		if (!$this->Docente->exists($id)) 
		{
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if ( count( $this->aDocente ) == 1 ){
			$aDocente = $this->Docente->getDatos($id,0);
			$this->aDocente = $aDocente;
		} else {
			$aDocente = $this->aDocente;
		}

		$aCurso = $this->Curso->getDatos($nIdCurso);
		$nCurso = $aCurso['Curso']['id'];

		if( $this->isCursoAsignado($nIdCurso,$aDocente['Docente']['cedula']) == 0 ){
			$this->Flash->info('El curso está asignado a otro docente');
			return $this->redirect(array('action' => 'cursosasignados'));
		}
        if ( $this->EstudianteCurso->getTotalParticipantes($nCurso) == 0 ) {
            $this->Flash->info('El curso no tiene participantes registrados');
            return $this->redirect(array('action' => 'cursosasignados',$id));
        }		
		/*
		$aEstudiantes = $this->EstudianteCurso->find('all',array(
			'conditions' => array(
				'EstudianteCurso.curso_id' => $nIdCurso
			),
			'order' => array('Estudiante.apellidos','Estudiante.nombres')
		));
		*/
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
                'EstudianteCurso.curso_id' => $nCurso,
                'EstudianteCurso.programa_id' => $aCurso['Programa']['id'],
            ),
            'recursive' => -1,
            'order' => array('Estudiante.apellidos','Estudiante.nombres'),
            'limit' => 20
        ));

		if( empty($aDatosEstudiantes) )
		{
			$this->Flash->info('El curso no tiene participantes registrados');
			return $this->redirect(array('action' => 'cursosasignados',$id));			
		}		
		$nDocente = $aDocente['Docente']['id'];
		$aParam = array($this->request->params['pass']['0'],$this->request->params['pass']['1']);		
		$this->Session->write('aCursoActual',array(
			'docente' => $aParam[0],'curso' => $aParam[1], 'periodo' => $aCurso['Curso']['periodo_id'])
		);
        $this->Paginator->settings = array(
            'conditions' => array('EstudianteCurso.curso_id' => $nCurso),
            'order' => array('Estudiante.apellidos','Estudiante.nombres'),
            'limit' => 20
        );        
        $aEstudiantes = $this->Paginator->paginate('EstudianteCurso');		
		$lValido = $this->aDocente['Docente']['usuario_id'] == $this->Auth->user('id');
		$this->set(compact('aCurso','aDocente','aEstudiantes','lValido','aParam','nCurso','nDocente'));
	}

	/**
     * Función actadenotas: Optimizada para CakePHP 2 con Containable.
     * Asume que la URL es /docentes/actadenotas/{curso_id}/{docente_id}
     * Las notas se cargan y se mapean para una visualización rápida.
    */
	public function actadenotas($urlCurso = null, $urlDocente = null) {

        // Orden de parámetros (asumiendo URL /curso/docente)
        $nCurso = $urlCurso;
        $nDocente = $urlDocente;
        
        if (empty($nCurso) || empty($nDocente)) {
            $this->Flash->info('No es posible procesar su solicitud');
            return $this->redirect(array('action' => 'cursosasignados',$nDocente));
        }

        // 1. Obtener datos básicos del Curso
        $this->Curso->recursive = 1;
        $aCurso = $this->Curso->read(null, $nCurso);
        if (empty($aCurso)) {
            $this->Flash->info('No es posible procesar su solicitud');
            return $this->redirect(array('action' => 'cursosasignados',$nDocente));
        }

		$nIndicadores = $this->Curso->Contenido->getTotalIndicadores($nCurso);
        if ( $nIndicadores == 0 )
        {
            $this->Flash->info('No tiene indicadores registrados');
            return $this->redirect(array('action' => 'cursosasignados',$nDocente));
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
            return $this->redirect(array('action' => 'cursosasignados',$nDocente));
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
            return $this->redirect(array('action' => 'cursosasignados',$nDocente));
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
                        'fields' => ['contenido_curso_id', 'calificacion', 'procesada']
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

	/**
     * Función AJAX para guardar la calificación
     * Debe estar configurada para responder como JSON.
    */
    public function grabaNotasAjax() 
	{
        $this->autoRender = false;
        $response = ['success' => false, 'message' => 'Solicitud inválida.'];
        
        if ($this->request->is('ajax') && $this->request->is('post')) {
            $data = $this->request->data;
            
            $studentId = $data['student_id'] ?? null;
            $evalId = $data['eval_id'] ?? null;
            $newGrade = $data['grade'] ?? null;
            $escala = $data['escala'] ?? 1;

            // 1. Obtener el curso_id y docente_id desde la sesión o request (se asume que están disponibles)
            $nCurso = $data['curso_id'] ?? $this->request->data['curso_id'] ?? null; // Deberías enviarlo desde la vista
            $nDocente = $data['docente_id'] ?? $this->request->data['docente_id'] ?? null; // Deberías enviarlo desde la vista
            
			$estudiante = $this->Estudiante->getDatos($studentId,-1);
			$aEstudiante = array(
				'cedula'     => $estudiante['Estudiante']['cedula'],
				'nombres'    => $estudiante['Estudiante']['nombres'],
				'apellidos'  => $estudiante['Estudiante']['apellidos'],
				'expediente' => $estudiante['Estudiante']['expediente'],
			);
            
            // 2. Buscar si la nota ya existe
            $aNota = $this->EstudianteNota->find('first', [
                'conditions' => [
                    'EstudianteNota.estudiante_id' => $studentId,
                    'EstudianteNota.contenido_curso_id' => $evalId,
                    'EstudianteNota.curso_id' => $nCurso,
                    'EstudianteNota.docente_id' => $nDocente
                ]
            ]);

            $saveData = [];

            if ($aNota) {
                // Actualizar (si existe)
                $saveData = $aNota['EstudianteNota'];
                $this->EstudianteNota->id = $aNota['EstudianteNota']['id'];
            } else {
                // Crear (si no existe)
                $this->EstudianteNota->create();
            }

            // Asignar los datos
            $saveData['estudiante_id'] = $studentId;
            $saveData['contenido_curso_id'] = $evalId;
            $saveData['curso_id'] = $nCurso;
            $saveData['docente_id'] = $nDocente;
            $saveData['calificacion'] = $newGrade;
            $saveData['responsable'] = $this->Session->read('UsuarioActivo.Usuario.alias'); // Usuario logueado
            $saveData['procesada'] = 0; // O la lógica que uses para procesada

			$aUnion = array_merge($aEstudiante,$saveData);

            if ($this->EstudianteNota->save($saveData)) {
                $response['success'] = true;
                $response['message'] = 'Nota guardada con éxito.';
                $response['new_grade'] = $newGrade;

				if ($newGrade != "") {
					$aTraza = array(
						'CALIFICA',
						'REGISTRA LA CALIFICACION A EL ESTUDIANTE ' .
							$this->arrayToKeyValueString($aUnion,"\n", ' -> ')
					);
				} else {
					$aTraza = array(
						'ELIMINA',
						'ELIMINA LA CALIFICACION A EL ESTUDIANTE ' .
							$this->arrayToKeyValueString($aUnion,"\n", ' -> ')
					);
				}
				$this->createTraza($aTraza);
                
                // Opcional: Recalcular totales aquí o llamar a una función del modelo
                // $totals = $this->EstudianteNota->recalculateStudentTotals($studentId, $nCurso);
                // $response['totals'] = $totals;
                
            } else {
                $response['message'] = 'Error de validación o base de datos.';
            }

        }

        echo json_encode($response);
    }


	public function mybuenaactadenotas($nCurso=null,$nId=null)
	{

		if ( count( $this->aDocente ) == 1 )
		{
			$aDocente = $this->Docente->getDatos($nId,0);
			$this->aDocente = $aDocente;
		} else {
			$aDocente = $this->aDocente;
		}

		$nDocente = $this->aDocente['Docente']['id'];

		if( $this->EstudianteCurso->getTotalParticipantes($nCurso) == 0)
		{
			$this->Flash->info('No hay participantes registrados');
			return $this->redirect(array('action' => 'cursosasignados',$nId));
		}

		$nCols = $this->ContenidoCurso->getTotalContenidoCurso($nCurso,$nDocente);
		$aContenidos  = $this->ContenidoCurso->getContenidos($nCurso,$nDocente);
		
		if ( count($aContenidos) == 0) 
		{
			$this->Flash->info("No tiene plan de evaluación definido");
			return $this->redirect(array('action' => 'cursosasignados',$nId));
		}
		
		$nCurso = $this->Session->read('aCursoActual.curso');

		if ( null != $nCurso )
		{
			$aReturn = array('controller' => 'docentes','action' => 'listadeclase',$nDocente,$nCurso);
		}else{
			$aReturn = array('controller' => 'docentes','action' => 'cursosasignados',$nDocente);
		}

		$aCurso = $this->Curso->getDatos($nCurso);

        if ( $aCurso['Asignatura']['nota_minima'] != "")
        {
            $sRequisito = $aCurso['Asignatura']['nota_minima'];
        }else{
            $sRequisito = $aCurso['Programa']['nota_minima'];
        }

        $nTipoNota = $aCurso['Asignatura']['tipo_nota'];		
		$nTotalEnCurso = $this->EstudianteCurso->getTotalParticipantes($nCurso);
		$nTotalEnNotas = $this->EstudianteNota->getTotalNotasCargadas($nCurso,$nDocente);

		$nTemp = $nTotalEnCurso * $nCols;

		/*
		if( $nTemp != $nTotalEnNotas ) 
		{
			if ( ! $this->verifcaParticipantes($nCurso,$nId) )
			{
				return $this->redirect(array('action' => 'cursosasignados',$nId));
			}
		}
		*/

		$aResult = $this->EstudianteCurso->find('all',array(
            'conditions' => array(
                'EstudianteCurso.curso_id' => $nCurso,
            ),
		));

		//pr($aResult);exit;

		$aEstudiante = array_column($aResult, 'Estudiante');

		//pr($aEstudiante);exit;

        $aParticipantes = $this->EstudianteNota->find('all',array(
            'conditions' => array(
                'EstudianteNota.curso_id' => $nCurso,
                'EstudianteNota.docente_id' => $nDocente
            ),
            'recursive' => -1,
            'fields' => array(
                'Estudiante.id','Estudiante.cedula','Estudiante.apellidos','Estudiante.nombres',
                'EstudianteNota.estudiante_id','EstudianteNota.curso_id','EstudianteNota.docente_id',
				'CONCAT(Estudiante.apellidos," ",Estudiante.nombres) AS name'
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

        $aCalificaciones = $this->EstudianteNota->find('all',array(
            'conditions' => array(
                'EstudianteNota.curso_id' => $nCurso,
                'EstudianteNota.docente_id' => $nDocente
            ),
            'recursive' => -1,
            'fields' => array(
                'EstudianteNota.estudiante_id','EstudianteNota.contenido_curso_id',
				'EstudianteNota.calificacion','EstudianteNota.id'
            ),
            'order' => array('EstudianteNota.estudiante_id','EstudianteNota.contenido_curso_id')
        ));

        $nTotal = count($aParticipantes);		
        for ($i=0; $i < $nTotal; $i++) 
        {
            $aResult = array_filter($aCalificaciones, function($aValues) use($aParticipantes,$i) {
                return $aValues['EstudianteNota']['estudiante_id'] == $aParticipantes[$i]['Estudiante']['id'];
            },ARRAY_FILTER_USE_BOTH);
			$aParticipantes[$i]['Nota'] = array_values($aResult);
        }

		$this->set(compact('aParticipantes','aContenidos','nCols','aDocente','aCurso','nDocente','nCurso','sRequisito','nTipoNota'));
	}

	public function carganotas($nCurso = null, $nDocente = null, $nContenido = null, $nParam = null)
	{
		if( $this->request->is('post') )
		{
			$lRetVal = true;
			$nTotal = count($this->request->data['EstudianteNota']['id']);
			for ($i=1; $i <= $nTotal ; $i++) { 
				$nId = $this->request->data['EstudianteNota']['id'][$i];
				$sNota = $this->request->data['EstudianteNota']['calificacion'][$i];
				$this->EstudianteNota->id = $nId;
				$aDatos['EstudianteNota']['curso_id'] = $this->request->data['EstudianteNota']['curso_id'][$i];
				$aDatos['EstudianteNota']['contenido_curso_id'] = $this->request->data['EstudianteNota']['contenido_curso_id'][$i];
				$aDatos['EstudianteNota']['estudiante_id'] = $this->request->data['EstudianteNota']['estudiante_id'][$i];				
				if( !empty( $this->request->data['EstudianteNota']['calificacion'][$i])){
					$aDatos['EstudianteNota']['calificacion'] = $this->request->data['EstudianteNota']['calificacion'][$i];
					$aDatos['EstudianteNota']['responsable'] = $this->Auth->user('username');
				}else{
					$aDatos['EstudianteNota']['calificacion'] = null;
					$aDatos['EstudianteNota']['responsable'] = null;
				}				
				if( ! $this->EstudianteNota->save($aDatos) ){
					$lRetVal = false;
					break;
				};
			}
			if($lRetVal){
				$this->Flash->success('Notas grabadas correctamente');
				return $this->redirect(array('action' => 'actadenotas',$nCurso,$this->aDocente['Docente']['id']));
			}else{
				$aErrors = $this->EstudianteNota->validationErrors;
				$this->Flash->error('Error al grabar notas');
			}
		}
		$aNotas = $this->EstudianteNota->find('all',array(
			'conditions' => array(
				'EstudianteNota.curso_id' => $nCurso,
				'EstudianteNota.docente_id' => $nDocente,
				'EstudianteNota.contenido_curso_id' => $nContenido,
			),
			'order' => array('Estudiante.apellidos','Estudiante.nombres')
		));
		if ( array_key_exists('id',$this->aDocente) ) {
			$aDocente = $this->aDocente;
		} else{
			$aDocente = $this->Docente->getDatos($nDocente);
		}
		$aCurso = $this->Curso->getDatos($nCurso);
		$nDecimal = 0;
		$nCalifica = intval($aCurso['Asignatura']['tipo_nota']);
		$nValue = $nParam; //$this->request->params['pass']['2'];
		$aDetalle = $this->ContenidoCurso->getDetalleEvaluacion($nContenido);
		$aParam = array($nCurso,$nDocente,$nContenido,$nParam);
		$this->set(compact('aCurso','aDocente','aNotas','nValue','aDetalle','nCalifica','aParam','nDecimal','nDocente'));
	}	

	public function currentcarganotas($nCurso = null, $nContenido = null, $nParam = null){
		if( $this->request->is('post') ){
			$lRetVal = true;
			$nTotal = count($this->request->data['EstudianteNota']['id']);
			for ($i=1; $i <= $nTotal ; $i++) { 
				$nId = $this->request->data['EstudianteNota']['id'][$i];
				$sNota = $this->request->data['EstudianteNota']['calificacion'][$i];
				$this->EstudianteNota->id = $nId;
				$aDatos['EstudianteNota']['curso_id'] = $this->request->data['EstudianteNota']['curso_id'][$i];
				$aDatos['EstudianteNota']['contenido_curso_id'] = $this->request->data['EstudianteNota']['contenido_curso_id'][$i];
				$aDatos['EstudianteNota']['estudiante_id'] = $this->request->data['EstudianteNota']['estudiante_id'][$i];				
				if( !empty( $this->request->data['EstudianteNota']['calificacion'][$i])){
					$aDatos['EstudianteNota']['calificacion'] = $this->request->data['EstudianteNota']['calificacion'][$i];
					$aDatos['EstudianteNota']['responsable'] = $this->Auth->user('username');
				}else{
					$aDatos['EstudianteNota']['calificacion'] = null;
					$aDatos['EstudianteNota']['responsable'] = null;
				}				
				if( ! $this->EstudianteNota->save($aDatos) ){
					$lRetVal = false;
					break;
				};
			}
			if($lRetVal){
				$this->Flash->success('Notas grabadas correctamente');
				return $this->redirect(array('action' => 'actadenotas',$nCurso,$this->aDocente['Docente']['id']));
			}else{
				$aErrors = $this->EstudianteNota->validationErrors;
				$this->Flash->error('Error al grabar notas');
			}
		}
		$aNotas = $this->EstudianteNota->find('all',array(
			'conditions' => array(
				'EstudianteNota.contenido_curso_id' => $nContenido,
			),
			'order' => array('Estudiante.apellidos','Estudiante.nombres')
		));		
		$aDocente = $this->aDocente;
		$aCurso = $this->Curso->getDatos($nCurso);
		$nDecimal = 0;
		$nCalifica = intval($aCurso['Asignatura']['tipo_nota']);
		$nValue = $this->request->params['pass']['2'];
		$aDetalle = $this->ContenidoCurso->getDetalleEvaluacion($this->request->params['pass']['1']);
		$aParam = array($nCurso,$nContenido,$nParam);
		$this->set(compact('aCurso','aDocente','aNotas','nValue','aDetalle','nCalifica','aParam','nDecimal'));
	}

	public function contenido($id=null){

		if (!$this->Curso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aDocente = $this->aDocente;
		$aCurso   = $this->Curso->getDatos($id);

		if( $this->isCursoAsignado($id,$aDocente['cedula']) == 0 ){
			$this->Flash->info('El curso está asignado a otro docente');
			return $this->redirect(array('action' => 'cursosasignados',$aDocente['id']));
		}

		$aContenidos = $this->ContenidoCurso->find('all',array(
			'conditions' => array(
				'ContenidoCurso.curso_id' => $id,
				'ContenidoCurso.docente_id' => $aDocente['id']
			)
		));

		$this->set(compact('aCurso','aDocente'));
		$this->set('aContenidos',$this->Paginator->paginate('ContenidoCurso'));
	}

	protected function isCursoAsignado($nCurso,$sCedula){
		return $this->Curso->find('count',array(
			'conditions' => array(
				'Curso.id' => $nCurso,
				'Curso.docentes LIKE' => '%'.$sCedula.'%'
			),
			'recursive' => -1
		));
	}

	protected function verifcaParticipantes($nCurso=null, $nDocente=null)
	{
		$lRetVal = true;		
		$sQuery = "INSERT INTO estudiante_notas(curso_id,estudiante_id,docente_id,contenido_curso_id,created,modified)
			SELECT EC.curso_id, EC.estudiante_id, CU.docente_id, CC.id AS contenido_curso_id,
			CURRENT_DATE as created, CURRENT_DATE as modified
			FROM estudiante_cursos EC
			INNER JOIN cursos CU ON CU.id = EC.curso_id AND CU.docente_id = {$nDocente}
			INNER JOIN contenido_cursos CC ON CC.curso_id = {$nCurso} AND CC.docente_id = {$nDocente}
			WHERE EC.curso_id = {$nCurso}
			AND NOT EXISTS (SELECT EN.curso_id, EN.docente_id, EN.contenido_curso_id, EN.estudiante_id
  				FROM estudiante_notas EN
  				WHERE EN.curso_id = {$nCurso}
  				AND EN.docente_id = {$nDocente}
  				AND EN.contenido_curso_id = CC.id
  				AND EN.estudiante_id = EC.estudiante_id
		)";
		try {
			$this->EstudianteNota->query($sQuery);
		} catch (\Throwable $th) {
			$lRetVal = false;
		}
		return $lRetVal;
	}

    public function saveNotasAjax() {

        $this->autoRender = false; 
        $this->layout = 'ajax';

        if ($this->request->is('post')) {
            $data = $this->request->data;
            
            $studentId = $data['student_id'];
            $evalId    = $data['eval_id'];
            $newGrade  = $data['grade'];
            $escala    = $data['escala'];
            
            $response = array('success' => false, 'message' => 'Error al guardar.', 'new_grade' => $newGrade);

            $existingNote = $this->EstudianteNota->find('first', array(
                'conditions' => array(
                    'EstudianteNota.estudiante_id' => $studentId,
                    'EstudianteNota.contenido_curso_id' => $evalId
                )
            ));

			$estudiante = $this->Estudiante->getDatos($studentId,-1);
			$aEstudiante = array(
				'cedula'    => $estudiante['Estudiante']['cedula'],
				'nombres'   => $estudiante['Estudiante']['nombres'],
				'apellidos' => $estudiante['Estudiante']['apellidos'],
			);

            if ($existingNote) {
                // Actualizar registro existente
                $this->EstudianteNota->id = $existingNote['EstudianteNota']['id'];
            } else {
                // Crear nuevo registro (asegurando que el ID no está seteado)
                $this->EstudianteNota->create();
            }

            $saveData = array(
                'estudiante_id'      => $studentId,
                'contenido_curso_id' => $evalId,
                'calificacion'       => $newGrade,                
                'modified'           => date('Y-m-d H:i:s'),
                'responsable'        => $this->Auth->user('username')
            );

			$aUnion = array_merge($aEstudiante,$saveData);
            
            if ($this->EstudianteNota->save($saveData)) {
                $response['success'] = true;
                $response['message'] = 'Nota guardada con éxito.';

				if ($newGrade != "") {
					$aTraza = array(
						'CALIFICA',
						'REGISTRA LA CALIFICACION A EL ESTUDIANTE ' .
							$this->arrayToKeyValueString($aUnion,"\n", ' -> ')
					);
				} else {
					$aTraza = array(
						'ELIMINA',
						'ELIMINA LA CALIFICACION A EL ESTUDIANTE ' .
							$this->arrayToKeyValueString($aUnion,"\n", ' -> ')
					);
				}
				$this->createTraza($aTraza);
                
                // --- 4. Opcional: Recálculo de Totales ---
                // Si la nota se guarda con éxito, se debe ejecutar la lógica
                // de recalcular el Total Acumulado y la Nota Final del estudiante.
                // Esta lógica suele ser compleja y se maneja mejor en el Modelo.
                
                // Ejemplo: Llamar a una función del modelo para recalcular
                // $totals = $this->EstudianteNota->recalculateStudentTotals($studentId, $evalId);
                // $response['totals'] = $totals;
                
            } else {
                $response['message'] = 'Error de validación o base de datos.';
                // Puedes usar $this->EstudianteNota->validationErrors para más detalle
            }

        } else {
            $response['message'] = 'Método no permitido.';
        }
        echo json_encode($response);
    }

}
