<?php
App::uses('AppController', 'Controller');

class HistoricosController extends AppController {

	public $paginate = array('limit' => 10);

	public $uses = array('Historico','Sede','Programa','Periodo','Estudiante','EstudianteCurso',
		'ContenidoCurso','EstudianteNota','Estudiante','Resultado','Docente'
	);

	public function beforeFilter() {
		parent::beforeFilter();
		$this->loadModel('Trayecto');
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
		if ( $this->request->is('post') ) {

			$aDatos = array_merge( $this->request->data['Historico']);
			$aValues = array_map('trim', array_filter( $aDatos ) );
            return $this->redirect(array('controller' => 'alumnos','action' => 'indices', '?' => $aValues));			

			$aDatos = array_merge( $this->request->data['Historico'] );
			$aValues = array_map('trim', array_filter( $aDatos ) );
			if (!array_key_exists('periodo_id',$aValues)) {
				return $this->redirect(array('controller' => 'procesos','action' => 'index'));
			}
			$aOptions = array(
				'conditions' => array(
					'EstudianteCurso.periodo_id' => $aValues['periodo_id'],
					#'EstudianteCurso.estudiante_id' => 29436
				)
			);
			if ( isset($aValues['programa_id']) ) {
				$aOptions['conditions'] += array('EstudianteCurso.programa_id' => $aValues['programa_id']);
			}
			$aOptions['order'] = array('EstudianteCurso.programa_id','EstudianteCurso.estudiante_id');
			#
			$this->Resultado->query('TRUNCATE TABLE resultados');
			$aEstudiantes = $this->EstudianteCurso->getInscritos($aOptions);
			#pr($aEstudiantes);exit();
			$nRecords = count($aEstudiantes);
			#echo $nRecords;exit();
			for ($i=0; $i < $nRecords; $i++) {
				$nPrograma = $aEstudiantes[$i]['EstudianteCurso']['programa_id'];
				$nPeriodo = $aEstudiantes[$i]['EstudianteCurso']['periodo_id'];
				$nEstudiante = $aEstudiantes[$i]['EstudianteCurso']['estudiante_id'];
				$this->getCursosInscritos($nPeriodo,$nPrograma,$nEstudiante);
				echo $nEstudiante;
			}
			$this->Flash->success('Histórico Procesado');
			return $this->redirect(array('controller' => 'historicos','action' => 'index'));
		}
		$aSedes = $this->Sede->getActivas();
		$aPeriodos = $this->Historico->Periodo->getActivos();
		$aProgramas = $this->Programa->getActivos();
		$aTrayectos = $this->Trayecto->find('list',array(
			'recursive' => -1,
			'fields' => array('Trayecto.id','Trayecto.name')
		));
		$this->set(compact('aSedes','aPeriodos','aProgramas','aTrayectos'));
	}	

	public function _2index() {
		if ( $this->request->is('post') ) {
			$aDatos = array_merge( $this->request->data['Historico']);
			$aValues = array_map('trim', array_filter( $aDatos ) );
            return $this->redirect(array('controller' => 'alumnos','action' => 'indices', '?' => $aValues));
		}
		$aSedes = $this->Sede->getActivas();
		$aPeriodos = $this->Historico->Periodo->getActivos();
		$aProgramas = $this->Programa->getActivos();
		$aTrayectos = $this->Trayecto->getActivos(-1);
		$this->set(compact('aSedes','aPeriodos','aProgramas','aTrayectos'));
	}

	public function home() {
		$this->Paginator->settings = $this->paginate;
		$this->Historico->recursive = 0;
		$this->set('historicos', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->Historico->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('Historico.' . $this->Historico->primaryKey => $id));
		$this->set('historico', $this->Historico->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->Historico->create();
			if ($this->Historico->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Historico->validationErrors;
				$errors = $this->Historico->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$estudiantes = $this->Historico->Estudiante->find('list');
		$periodos = $this->Historico->Periodo->find('list');
		$asignaturas = $this->Historico->Asignatura->find('list');
		$this->set(compact('estudiantes', 'periodos', 'asignaturas'));
	}

	public function edit($id = null) {
		if (!$this->Historico->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Historico->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Historico->validationErrors;
				$errors = $this->Historico->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Historico.' . $this->Historico->primaryKey => $id));
			$this->request->data = $this->Historico->find('first', $options);
		}
		$estudiantes = $this->Historico->Estudiante->find('list');
		$periodos = $this->Historico->Periodo->find('list');
		$asignaturas = $this->Historico->Asignatura->find('list');
		$this->set(compact('estudiantes', 'periodos', 'asignaturas'));
	}

	public function delete($id = null) {
		if (!$this->Historico->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Historico->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function calificar(){
		if( $this->request->is('ajax')){
			$aDatos = array(
				'Historico' => array(
					'estudiante_id' => $this->request->data['estudiante_id'],
					'periodo_id'    => $this->request->data['periodo_id'],
					'asignatura_id' => $this->request->data['asignatura_id'],
					'seccion'       => $this->request->data['seccion'],
					'calificacion'  => $this->request->data['calificacion'],
					'responsable'   => $this->Auth->User('username')
				)
			);
			$this->Historico->create();
			if($this->Historico->save($aDatos)){
				$aTraza = array(
					'CALIFICA',
					'CARGA LA NOTA AL ESTUDIANTE ' . $this->request->data['estudiante_id'] . ' EN EL PERIODO ' . $this->request->data['periodo_id'] . ' SECCION ' .
					$this->request->data['seccion'] . ' CALIFICACION ' . $this->request->data['calificacion']
				);
				$this->createTraza($aTraza);
				echo true;
			} else{
				echo false;
			}
		}
		$this->autoRender = false;
	}

	public function getNotaHistorica(){
		if ($this->request->is('ajax')) {
			$aHistorico = $this->Historico->getItemHistorico($this->request->data['nId']);
			echo json_encode($aHistorico);
		}
		$this->autoRender = false;
	}

	public function cambianota(){
		if( $this->request->is('ajax')){
			$aDatos = array(
				'Historico' => array(
					'estudiante_id' => $this->request->data['estudiante_id'],
					'periodo_id'    => $this->request->data['periodo_id'],
					'asignatura_id' => $this->request->data['asignatura_id'],
					'seccion'       => $this->request->data['seccion'],
					'calificacion'  => $this->request->data['calificacion'],
					'responsable'   => $this->Auth->User('username')
				)
			);
			$this->Historico->id = $this->request->data['id'];
			if($this->Historico->save($aDatos)){
				$aTraza = array(
					'CALIFICA',
					'CAMBIA LA NOTA AL ESTUDIANTE ' . $this->request->data['estudiante_id'] . ' EN EL PERIODO ' . $this->request->data['periodo_id'] . ' SECCION ' .
					$this->request->data['seccion'] . ' CALIFICACION ' . $this->request->data['calificacion']
				);
				$this->createTraza($aTraza);
				echo true;
			} else{
				echo false;
			}
		}
		$this->autoRender = false;
	}

	public function eliminarnota(){

		if ($this->request->is('ajax')) {

			$nId = $this->request->data['nId'];

			if ( !$this->Historico->exists($nId) ) {
				
				echo false;

			} else {

				if ( $this->Historico->delete($nId) ) {
					echo true;				
				} else {
					echo false;
				}

			}
		}
		$this->autoRender = false;
	}

	public function getNotasInPeriodo(){}


	public function getCursosInscritos($nPeriodo,$nPrograma,$nEstudiante){
		$aCursos = $this->EstudianteCurso->getCursosRegistrados($nEstudiante,$nPeriodo,$nPrograma);
		if ( count($aCursos) == 0 ) { return; } #pr($aCursos);exit();
		foreach ($aCursos as $key ) {
			$nCurso = $key['EstudianteCurso']['curso_id'];
			if( $this->ContenidoCurso->getTotalContenido($nCurso) > 0 ){
				$this->getCalificaciones($nCurso,$nEstudiante,$nPrograma);
			}			
		}
		unset($aCursos);
		return;
	}

	private function getCalificaciones($nCurso,$nEstudiante,$nPrograma){
		$aEvaluaciones = $this->EstudianteNota->getEvaluaciones($nCurso,$nEstudiante);
		if(count($aEvaluaciones) == 0){ return; } # pr($aEvaluaciones);exit();
		$nValor = 0;
		$nTotal = 0;
		$aCurso = $this->EstudianteNota->ContenidoCurso->Curso->getCurso($nCurso);		
		$sResponsable = $this->getResponsableCurso($aCurso['Docente']);
		foreach ($aEvaluaciones as $key) {
			$nEscala = $key['ContenidoCurso']['escala'];
			$nPorcentaje = $key['ContenidoCurso']['ponderacion'];
			$sCalificacion = trim($key['EstudianteNota']['calificacion']);
			//$sResponsable  = trim($key['EstudianteNota']['responsable']);
			$nValor = str_replace(' ','',$sCalificacion);
			$nValor = str_replace(',','.',$sCalificacion);
			if( empty($nValor) || $nValor == null || $nValor == '00') {
				$nValor = 1;
			}
			if ( $aCurso['Asignatura']['tipo_nota'] == 0 ) {
				if ($key['ContenidoCurso']['escala'] == 1 ) {
					$nValue = ($nValor * $nPorcentaje) / 100;
					$nTotal += $nValue;
				} else if( $key['ContenidoCurso']['escala'] == 2 ) {
					$nTotal += $nValor;
				}
			}
		}
		if (empty($nValor) || $nValor == 0) { return;}
		if ( $aCurso['Asignatura']['tipo_nota'] == 0 ) {			
			$nTotal = round($nTotal, 0, PHP_ROUND_HALF_UP);
			$nTotal = $nEscala == 1 ? $nTotal : $this->escalanota( $nTotal ) ;
		}else {
			$nTotal = $nValor;
		}
		$aValues = array(
			'estudiante_id' => $nEstudiante,
			'programa_id'   => $nPrograma,
			'periodo_id'    => $aCurso['Curso']['periodo_id'],
			'trayecto_id'   => $aCurso['Curso']['trayecto_id'],
			'asignatura_id' => $aCurso['Curso']['asignatura_id'],
			'seccion'       => $aCurso['Curso']['seccion'],
			'calificacion'  => $nTotal,
			'responsable'   => $sResponsable,
			'fecha'         => date('Y-m-d')
		);
		$this->checkproceso($aValues);
		#$this->Resultado->create();
		#$this->Resultado->save($aValues);		
		return true;
	}

	private function checkproceso($aDatos){		
		$aHistorico = $this->Historico->find('first',array(
			'conditions' => array(
				'Historico.estudiante_id' => $aDatos['estudiante_id'],
				'Historico.periodo_id'    => $aDatos['periodo_id'],
				'Historico.asignatura_id' => $aDatos['asignatura_id'],
			),
			'recursive' => -1
		));		
		$aValues = array(
			'estudiante_id' => $aDatos['estudiante_id'],
			'programa_id'   => $aDatos['programa_id'],
			'periodo_id'    => $aDatos['periodo_id'],
			'asignatura_id' => $aDatos['asignatura_id'],
			'seccion'       => $aDatos['seccion'],
			'calificacion'  => $aDatos['calificacion'],
			'responsable'   => $aDatos['responsable'],
		);
		if ( count( $aHistorico) > 0 ) {
			$this->Historico->id = $aHistorico['Historico']['id'];
			if ( ! $this->Historico->save($aValues) ) {
				$this->Historico->save($aValues);
			}
		}else{
			$this->Historico->create();
			if ( ! $this->Historico->save($aValues) ) {
				$this->Flash->error('No se completo la operación');
			}
		}
		return;
	}

	private function getResponsableCurso($aDatos){
		$aNombres = explode(" ",$aDatos['nombres']);
		$aApellidos = explode(" ",$aDatos['apellidos']);
		return $aNombres[0] .' '. $aApellidos[0];
	}

}
