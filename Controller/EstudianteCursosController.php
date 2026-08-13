<?php
App::uses('AppController', 'Controller');

class EstudianteCursosController extends AppController {

	public $paginate = array('limit' => 20);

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

	public function index( $id = null) {

		if (!$this->EstudianteCurso->Estudiante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if( $this->Session->check('RegistraCurso')){
			$this->Session->delete('RegistraCurso');
		}

		$aEstudiante = $this->EstudianteCurso->Estudiante->getDatos($id,0);		
		$aProgramas = $this->EstudianteCurso->Estudiante->getProgramasActivos($id);

		if( empty($aProgramas) ){
			$this->Flash->info('El estudiante no tiene programas activos ó registrados');
			return $this->redirect(array('controller' => 'datos', 'action' => 'view',$id));
		}

		$this->Session->write('RegistraCurso',$aProgramas);
		
		$this->set(compact('aEstudiante','aProgramas'));
		//$this->Paginator->settings = $this->paginate;
		$this->EstudianteCurso->recursive = -1;
		
		$aOptions = array(
			'conditions' => array(
				'EstudianteCurso.estudiante_id' => $id
			),
			'recursive' => -1,
			'fields' => array(
				'EstudianteCurso.id', 'EstudianteCurso.estudiante_id', 'EstudianteCurso.programa_id',
				'EstudianteCurso.periodo_id', 'EstudianteCurso.responsable', 'EstudianteCurso.created', 
				'Curso.id', 'Curso.seccion', 'Periodo.codigo', 'Periodo.nombre', 'Programa.codigo', 
				'Programa.nombre','Asignatura.codigo','Asignatura.nombre','Asignatura.creditos', 
				'Trayecto.id','Trayecto.codigo'
			),
			'joins' => array(
				array(
					'table' => 'cursos',
					'alias' => 'Curso',
					'type'  => 'inner',
					'foreignKey' => false,
					'conditions' => array('Curso.id = EstudianteCurso.curso_id')
				),
				array(
					'table' => 'asignaturas',
					'alias' => 'Asignatura',
					'type'  => 'inner',
					'foreignKey' => false,
					'conditions' => array('Asignatura.id = Curso.asignatura_id')
				),
				array(
					'table' => 'periodos',
					'alias' => 'Periodo',
					'type'  => 'inner',
					'foreignKey' => false,
					'conditions' => array('Periodo.id = EstudianteCurso.periodo_id')
				),
				array(
					'table' => 'programas',
					'alias' => 'Programa',
					'type'  => 'inner',
					'foreignKey' => false,
					'conditions' => array('Programa.id = EstudianteCurso.programa_id')
					),
				array(
					'table' => 'trayectos',
					'alias' => 'Trayecto',
					'type'  => 'inner',
					'foreignKey' => false,
					'conditions' => array('Trayecto.id = Curso.trayecto_id')
				)
			),			
		);
		#$aOptions['order'] = array('EstudianteCurso.periodo_id','Trayecto.id');
		$this->Paginator->settings = $aOptions;
		//$this->Paginator->settings['conditions'] = array('EstudianteCurso.estudiante_id' => $id);
		$this->set('estudianteCursos', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->EstudianteCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('EstudianteCurso.' . $this->EstudianteCurso->primaryKey => $id));
		$this->set('estudianteCurso', $this->EstudianteCurso->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->EstudianteCurso->create();
			if ($this->EstudianteCurso->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->EstudianteCurso->validationErrors;
				$errors = $this->EstudianteCurso->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$estudiantes = $this->EstudianteCurso->Estudiante->find('list');
		$cursos = $this->EstudianteCurso->Curso->find('list');
		$this->set(compact('estudiantes', 'cursos'));
	}

	public function edit($id = null) {
		if (!$this->EstudianteCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->EstudianteCurso->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->EstudianteCurso->validationErrors;
				$errors = $this->EstudianteCurso->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('EstudianteCurso.' . $this->EstudianteCurso->primaryKey => $id));
			$this->request->data = $this->EstudianteCurso->find('first', $options);
		}
		$estudiantes = $this->EstudianteCurso->Estudiante->find('list');
		$cursos = $this->EstudianteCurso->Curso->find('list');
		$this->set(compact('estudiantes', 'cursos'));
	}

	public function delete($id = null, $nId = null) {
		if (!$this->EstudianteCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aValues = $this->EstudianteCurso->read(null,$nId);
		if (null === $aValues) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->EstudianteCurso->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index',$nId));
	}

	public function borrarinscripcion($id = null, $nId = null) {
		if (!$this->EstudianteCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect(array('action' => 'index'));
		}
		$aValues = $this->EstudianteCurso->read(null,$id);
		$nCurso = $this->Session->read('CursoSeleccionado');
		if ( null != $nCurso ) {
			$aReturn = array('controller' => 'cursos', 'action' => 'index?docentes='.$nCurso);
		} else {
			$aReturn = array('controller' => 'cursos', 'action' => 'inscritos',$aValues['EstudianteCurso']['curso_id']);
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->EstudianteCurso->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect( array('controller' => 'cursos', 'action' => 'inscritos',$aValues['EstudianteCurso']['curso_id']));
	}

	public function inscribir($nEstudianteId,$nProgramaId) {

		if (!$this->EstudianteCurso->Estudiante->exists($nEstudianteId)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}		
		$aRegistro  = $this->Session->read('RegistraCurso');
		$aProceso   = $this->EstudianteCurso->Estudiante->getInfoPrograma($nProgramaId,$nEstudianteId);		
		$nSedeId    = $aProceso['EstudiantePrograma']['sede_id'];
		$aPrograma  = $this->EstudianteCurso->Curso->Programa->getPrograma($nProgramaId);
		$aPeriodos  = $this->EstudianteCurso->Curso->Periodo->getActivos();
		$aCursos    = $this->EstudianteCurso->Curso->getCursosProgramados($nSedeId,$nProgramaId);
		$estudiante = $this->EstudianteCurso->Estudiante->getRegistro($nEstudianteId);
		$aTrayectos = array();
		$aSecciones = array();
		$this->set(compact('aRegistro','aPrograma','aPeriodos','aTrayectos','aSecciones','nSedeId'));
	}

	public function grabarinscripcion(){
		if( $this->request->is('ajax')){
			//pr($this->request->data);exit;
			$lRet = true;			
			foreach ( $this->request->data['Oferta'] as $key ) {
				$aData['EstudianteCurso'] = array();
				$aData['EstudianteCurso']['estudiante_id'] = $key['EstudianteId'];
				$aData['EstudianteCurso']['programa_id']   = $key['ProgramaId'];
				$aData['EstudianteCurso']['periodo_id']    = $key['PeriodoId'];
				$aData['EstudianteCurso']['curso_id']      = $key['CursoId'];
				$aData['EstudianteCurso']['responsable']   = $this->Auth->user('username');
				$this->EstudianteCurso->create();
				if( ! $this->EstudianteCurso->save($aData['EstudianteCurso']) ){
					$lRet = false;
				}
			}
			if($lRet){
				echo json_encode(true);
			} else {
				echo json_encode(false);
			}
		}
		$this->autoRender = false;		
	}

	public function trayectos(){
		if ($this->request->is('ajax')) {
			$nSede = $this->request->data['nSede'];
			$nPeriodo = $this->request->data['nPeriodo'];
			$nPrograma = $this->request->data['nPrograma'];
			$aValues = $this->EstudianteCurso->getTrayectos($nSede,$nPeriodo,$nPrograma);
			$aDatos = array();
			$aResult = array();
			if ( is_array($aValues) && count($aValues) > 0 ) {
				foreach ($aValues as $key) {
					$aDatos[] = $key['Curso']['trayecto_id'];
				}
				$aResult = $this->EstudianteCurso->listaTrayectos($aDatos);
				echo json_encode($aResult);
			} else {
				echo false;
			}			
		}
		$this->autoRender = false;
	}	

	public function secciones(){
		if ($this->request->is('ajax')) {
			$nSede    = $this->request->data['nSede'];
			$nPeriodo = $this->request->data['nPeriodo'];
			$nPrograma = $this->request->data['nPrograma'];
			$aValues = $this->EstudianteCurso->getSecciones($nSede,$nPeriodo,$nPrograma);
			$aResult = array();
			foreach ($aValues as $key) {
				$aResult[] = $key['Curso']['seccion'];
			}
			if ($aResult) {
				echo json_encode($aResult);
			}
		}
		$this->autoRender = false;
	}

	public function oferta(){
		$aOferta = array();
		$this->layout = 'ajax';
		if( $this->request->is('ajax')){
			$nSede    = $this->request->data['nSede'];
			$nPeriodo = $this->request->data['nPeriodo'];
			$nPrograma = $this->request->data['nPrograma'];
			$nEstudiante = $this->request->data['nEstudiante'];
			$nTrayecto = $this->request->data['nTrayecto'];
			$sSeccion = $this->request->data['sSeccion'];
			$aOfertas = $this->EstudianteCurso->getOfertaCursos($nSede,$nPeriodo,$nPrograma,$nTrayecto,$sSeccion);
			$aRegistradas = $this->EstudianteCurso->getCursosRegistrados($nEstudiante,$nPeriodo,$nPrograma);
			$aOferta = array();
			$i = 0;
			$n = count($aOfertas);
			if( ! empty($aRegistradas) ){

				$nTotal = count($aRegistradas)  ;

				while ($i < $n) {

					$lExist = false;
					$nCurso = $aOfertas[$i]['Curso']['id'];					
					foreach ($aRegistradas as $key) {
						if( $key['EstudianteCurso']['curso_id'] == $nCurso){
							$lExist = true;
							break;
						}
					}
					if( !$lExist){
						array_push($aOferta,$aOfertas[$i]);
					}
					$i++;
					if( $i > $n){
						break;
					}
				}

			} else {

				$aOferta = $aOfertas;

			}
		}
		$this->set(compact('aOferta'));
	}

}
