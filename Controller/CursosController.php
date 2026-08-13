<?php
App::uses('AppController', 'Controller');

class CursosController extends AppController {

	public $uses = array(
		'Curso', 'Docente', 'Horario', 'Aula', 'Sede', 'Programa',
		'EstudianteCurso', 'EstudianteNota'
	);

	public $helpers = array('Nombres');

    public $paginate = array(
		'Aula' => array('limit' => 20),
        'Curso' => array(
			'limit' => 20,
			'order' => array('Curso.created' => 'DESC')
		),
		'Horario' => array('limit' => 20),
        'EstudianteCurso' => array('limit' => 20)
    );

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
	}

	public function isAuthorized($user){
		if( $user['rol_id'] <= 4 ){
			return true;
		}else{
			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}
		return parent::isAuthorized($user);
	}

	public function index() {

		if ( $this->Session->check('CursoSeleccionado') ) {
			$this->Session->delete('CursoSeleccionado');
		}

		$this->Curso->recursive = 0;
		$this->Prg->commonProcess(null, array('paramType' => 'querystring'));
		$this->Paginator->settings['conditions'] = $this->Curso->parseCriteria( $this->Prg->parsedParams() );
		$this->Paginator->settings['order'] = array('Curso.id' => 'DESC');
		$this->set('cursos', $this->Paginator->paginate());
		$ofertas = $this->Curso->Oferta->getActivas();
		$aDocentes = $this->Docente->getLista();
		$aHorarios = $this->Horario->getLista();
		$aPeriodos = $this->Curso->Periodo->getActivos();
		$aCarreras = $this->Curso->Carrera->getActivas();
		$aProgramas = $this->Curso->Programa->getActivos();
		$aTrayectos = $this->Curso->Trayecto->getActivos();
		$aulas = $this->Curso->Aula->getAulas();
		$aSedes = $this->Sede->getSedesActivas();
		$nCedula = $this->request->query('docentes');		
		$this->set(compact('ofertas','aDocentes', 'aHorarios', 'aSedes','aPeriodos','aCarreras','aProgramas','aTrayectos','nCedula'));
	}

	public function view($id = null) {
		if (!$this->Curso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}		
		$options = array('conditions' => array('Curso.' . $this->Curso->primaryKey => $id));
		$curso = $this->Curso->find('first', $options);
		$this->Paginator->settings = array(
			'conditions' => array('EstudianteCurso.curso_id' => $id),
			'order' => array('Estudiante.apellidos','Estudiante.nombres'),
			'limit' => 20
		);		
		$this->Session->write('CursoSeleccionado',$curso['Docente']['cedula']);
		$aEstudiantes = $this->Paginator->paginate('EstudianteCurso');
		$this->set(compact('curso','aEstudiantes'));
	}

	public function add() {

		if ($this->request->is('post')) {

			$aDocente = implode(' ',$this->request->data['Curso']['docentes']);
			$aHorario = implode(' ',$this->request->data['Curso']['horario']);
			$nPrograma = $this->request->data['Curso']['programa_id'];

			$this->request->data['Curso']['docentes'] = $aDocente;
			$this->request->data['Curso']['horario'] = $aHorario;
			$this->request->data['Curso']['carrera_id'] = $this->Curso->Programa->getCarrera($nPrograma);
			$this->request->data['Curso']['programa_id'];
			//$this->request->data['Curso']['docente_id'] = $this->getDocenteForCurso($this->request->data);
			$this->Curso->create();			
			if ($this->Curso->save($this->request->data)) {

				$sTraza = implode(" ",$this->request->data['Curso']);
				$aTraza = array(
					'REGISTRA',
					'REGISTRA EL CURSO ' . $sTraza
				);

				$this->Flash->success('Los datos fueron grabados correctamente.');
				$this->createTraza($aTraza);
				return $this->redirect(array('action' => 'index'));

			} else {
				//$aErrors = $this->Curso->validationErrors;
				//$errors = $this->Curso->invalidFields();
				$this->Flash->error('Error al grabar los datos. Verifica los datos e inténtalo nuevamente.');
			}
		}
		$sedes = $this->Curso->Sede->getSedesActivas();
		$ofertas = $this->Curso->Oferta->getActivas();
		$periodos = $this->Curso->Periodo->getActivos();
		$programas = $this->Curso->Programa->getActivos();
		$trayectos = $this->Curso->Trayecto->getActivos();
		$asignaturas = array(); //$this->Curso->Asignatura->find('list');
		$aProfesores = $this->Docente->getLista();
		$docentes = $this->Docente->getActivos();
		$horarios = $this->Horario->getLista();
		$aulas = $this->Curso->Aula->getAulas();
		$this->set(compact('sedes', 'ofertas', 'periodos', 'programas', 'trayectos', 'asignaturas', 'docentes', 'horarios', 'aulas','aProfesores'));
	}
	
	public function edit($id = null) {

		if (!$this->Curso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {

			$aDocente = implode(' ',$this->request->data['Curso']['docentes']);
			$aHorario = implode(' ',$this->request->data['Curso']['horario']);
			$nPrograma = $this->request->data['Curso']['programa_id'];
			$nCarrera = $this->Curso->Programa->getCarrera($nPrograma);

			$nCedula = end($this->request->data['Curso']['docentes']);

			$this->request->data['Curso']['docentes'] = $aDocente;
			$this->request->data['Curso']['horario'] = $aHorario;
			$this->request->data['Curso']['carrera_id'] = $this->Curso->Programa->getCarrera($nPrograma);
			//$this->request->data['Curso']['docente_id'] = $this->getDocenteForCurso($nCedula);
			//$this->request->data['Curso']['docente_id'] = $this->getDocenteForCurso(end($this->request->data['Curso']['docentes']));

			if ($this->Curso->save($this->request->data)) {

				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				$aErrors = $this->Curso->validationErrors;
				$errors = $this->Curso->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('Curso.' . $this->Curso->primaryKey => $id));
			$this->request->data = $this->Curso->find('first', $options);
			$aDocente = explode(' ',$this->request->data['Curso']['docentes']);
			$aHorario = explode(' ',$this->request->data['Curso']['horario']);

			$this->request->data['Curso']['docentes'] = $aDocente;
			$this->request->data['Curso']['horario'] = $aHorario;			
		}
		$sedes = $this->Curso->Sede->getSedesActivas();
		$ofertas = $this->Curso->Oferta->getActivas();
		$periodos = $this->Curso->Periodo->getActivos();
		$programas = $this->Curso->Programa->getActivos();
		$trayectos = $this->Curso->Trayecto->getActivos();
		$asignaturas = $this->Curso->Asignatura->find('list',array(
			'fields' => array('Asignatura.id','Asignatura.name'),
		));
		$aProfesores = $this->Docente->getLista();
		$docentes = $this->Docente->getActivos();
		$horarios = $this->Horario->getLista();
		$aulas = $this->Curso->Aula->getAulas();
		$this->set(compact('sedes', 'ofertas', 'periodos', 'programas', 'trayectos', 'asignaturas', 'docentes', 'horarios', 'aulas','aProfesores'));
	}

	public function delete($id = null) {
		if (!$this->Curso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Curso->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function inscritos($id = null) {
		if (!$this->Curso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->Curso->recursive = 0;
		$options = array('conditions' => array('Curso.' . $this->Curso->primaryKey => $id));
		$curso = $this->Curso->find('first', $options);
		$this->Session->write('CursoSeleccionado',$curso['Docente']['cedula']);

		$nTotal = $this->EstudianteCurso->find('count',array(
			'conditions' => array('EstudianteCurso.curso_id' => $id)
		));
		if ( $nTotal == 0) {
			$this->Flash->info('No hay estudiantes inscritos');
			return $this->redirect(array('action' => 'index?docentes='.$curso['Docente']['cedula']));
		}
		$this->Paginator->settings = array(
			'conditions' => array('EstudianteCurso.curso_id' => $id),
			'order' => array('Estudiante.apellidos','Estudiante.nombres'),
			'limit' => 20
		);		
		$aEstudiantes = $this->Paginator->paginate('EstudianteCurso');
		$this->set(compact('curso','aEstudiantes'));
	}

	public function getAsignaturas(){
		if ( $this->request->is('ajax') ) {
			$nPrograma = $this->request->data['Programa'];
			$nTrayecto = $this->request->data['Trayecto'];
			$aMallas = $this->Curso->Asignatura->getMalla($nPrograma,$nTrayecto);
			if($aMallas){
				echo json_encode($aMallas);
			}
		}
		$this->autoRender = false;
	}

	public function participantes($id=null){
		$nTotal = $this->EstudianteCurso->find('count', array(
			'conditions' => array('EstudianteCurso.curso_id' => $id)
		));		

		if ( $nTotal == 0 ) {
			$this->Flash->info('No tiene etudiantes egistrados');
			return $this->redirect( array('action' => 'index') );
		}

		$nIdCurso = $id;
		$aCurso = $this->Curso->findById($id);

		$this->Paginator->settings = array(
			'conditions' => array('EstudianteCurso.curso_id' => $id),
			'limit' => 20,
			'order' => array('Estudiante.apellidos','Estudiante.nombres')
		);
		$sTitle = $aCurso['Periodo']['codigo'].'-'.$aCurso['Programa']['codigo'].'-'.$aCurso['Asignatura']['nombre'];
		$aEstudiantes = $this->Paginator->paginate('EstudianteCurso');
		$this->set(compact('aCurso','aEstudiantes','nIdCurso','sTitle'));
	}

	public function borrardelista($nCurso=null,$nLista=null){

		if (!$this->Curso->exists($nCurso)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if (!$this->EstudianteCurso->exists($nLista)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->EstudianteCurso->delete($nLista)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}		
		return $this->redirect(array('action' => 'view',$nCurso));
	}

	private function getDocenteForCurso($nCedula){
		$aResult = $this->Curso->Docente->findByCedula($nCedula);
		return $aResult['Docente']['id'];
	}

	public function avances()
	{
		if ($this->request->is('post')) 
		{
			$data = $this->request->data;
			if ( empty($data['sede_id']) || empty($data['periodo_id']) ) {
				$this->Flash->error('La sede y el periodo son necesarios.');
				return $this->redirect( Router::url('/cursos/avances'));
			}
			//$aCursos = $this->Curso->getAvancesProcesosORM($this->request->data);
			return $this->redirect( array('action' => 'rendimiento','?' => http_build_query($data) ) ) ;
		}
		$aSedes = $this->Sede->getSedesActivas();
		$aPeriodos = $this->Curso->Periodo->getActivos();
		$aCarreras = $this->Curso->Carrera->getActivas();
		$aProgramas = $this->Curso->Programa->getActivos();
		$aTrayectos = $this->Curso->Trayecto->getActivos();
		$aDocentes = $this->Docente->getLista();
		$this->set(compact('aSedes','aPeriodos','aCarreras','aProgramas','aTrayectos','aDocentes'));
	}

	public function rendimiento()
	{
		$dataFiltros = $this->request->query;
		
		if ( empty($dataFiltros['sede_id']) || empty($dataFiltros['periodo_id']) ) 
		{
			$this->Flash->error('La sede y el periodo son necesarios para el informe.');
			return $this->redirect( array('action' => 'avances') );
		}

        $prefixedConditions = array();
        $filtroKeys = array('sede_id', 'periodo_id', 'carrera_id', 'trayecto_id', 'docente_id');

        foreach ($filtroKeys as $key) 
		{
            if ( isset($dataFiltros[$key]) && $dataFiltros[$key] !== '') 
			{
                $prefixedConditions['Curso.' . $key] = $dataFiltros[$key];
            }			
        }

		$conditions = array_merge($prefixedConditions);

		$this->Paginator->settings = array(
			'Curso' => array(
				'finder' => 'avancesProcesos', 
				'conditions' => $conditions,   
				'limit' => 20, 
				'order' => array('Docente.cedula' => 'asc'),
				'paramType' => 'querystring'
			)
		);

		try {
			$rendimientos = $this->Paginator->paginate('Curso');
		} catch (NotFoundException $e) {
			$this->Flash->error('Página solicitada fuera de rango. Redirigiendo a la primera página.');
			return $this->redirect(array('action' => 'rendimiento', '?' => $dataFiltros));
		}		
		$this->set('rendimientos', $rendimientos);

    }

	public function contenidos()
	{
		$aContenidos = $this->Curso->Contenido->ContenidoCurso->find('all', array(
			'conditions' => array(				
				'Contenido.curso_id'   => $this->request->query('CursoId'),
				'Contenido.docente_id' => $this->request->query('Docente'),
			),
			'order' => array('ContenidoCurso.created' => 'ASC'),
			'limit' => 25
		));
		if ( empty($aContenidos) ) {
			$this->Flash->info('No hay indicadores registrados.');
			return $this->redirect( array('action' => 'rendimiento', '?' => array(
				'sede_id' => $this->request->query('SedeId'),
				'periodo_id' => $this->request->query('PeriodoId'),
				'docente_id' => $this->request->query('Docente')
			)) );
		}
		$this->set('aContenidos', $aContenidos);
	}

	public function notas($nId = null)
	{
		$aNotas = $this->EstudianteNota->find('all',array(
			'conditions' => array(
				'EstudianteNota.contenido_curso_id' => $nId
			),
			'order' => array('Estudiante.apellidos','Estudiante.nombres')
		));

		$this->set('aNotas', $aNotas);
		$this->set('contenidoId', $nId);
	}
	
}
