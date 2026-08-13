<?php
App::uses('AppController', 'Controller');

class ParticipantesController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 3 || $user['rol_id'] == 6 || $user['rol_id'] == 7 ){
				return true;
		}else{
			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}		
		return parent::isAuthorized($user);
	}

	public function buscar(){
        if ( $this->request->is('post') ) {
			$aSearch = array_merge($this->request->data['Participante']);
			$aValues = array_map('trim', array_filter( $aSearch ) );
            return $this->redirect(array('controller' => 'participantes','action' => 'index', '?' => $aValues));
        }
	}

	public function index() {

		$this->Participante->recursive = 0;
    	$this->paginate['order'] = array('Participante.id');
        $this->paginate['conditions'] = $this->Participante->searchConditions( $this->params->query );
		$this->Paginator->settings = $this->paginate;
        $this->set('participantes',$this->Paginator->paginate());
		/*$this->Paginator->settings = $this->paginate;
		$this->Participante->recursive = 0;
		$this->set('participantes', $this->Paginator->paginate());*/
	}

	public function view($id = null) {
		if (!$this->Participante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('Participante.' . $this->Participante->primaryKey => $id));
		$this->set('participante', $this->Participante->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->request->data['Participante']['token'] = $this->tokenRegistro();
			$sExpediente = $this->numeroExpediente($this->request->data);
			$this->request->data['Participante']['expediente'] = $sExpediente;
			$this->Participante->create();
			if ($this->Participante->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				debug($this->Participante->validationErrors);
				//$aErrors = $this->Participante->validationErrors;
				//$errors = $this->Participante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}		
	}

	public function edit($id = null) {
		if (!$this->Participante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Participante->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Participante->validationErrors;
				$errors = $this->Participante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Participante.' . $this->Participante->primaryKey => $id));
			$this->request->data = $this->Participante->find('first', $options);
		}
		$usuarios = $this->Participante->Usuario->find('list');
		$this->set(compact('usuarios'));
	}

	public function delete($id = null) {
		if (!$this->Participante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Participante->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function datos($id = null){
		if (!$this->Participante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('Participante.' . $this->Participante->primaryKey => $id));
		$this->set('participante', $this->Participante->find('first', $options));
	}
	
	public function postgrados($id = null){
		if (!$this->Participante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}		
		$participante = $this->Participante->getDatos($id);
		$aPostgrados = $this->Participante->getPostgrados($id);
		$this->set(compact('participante','aPostgrados'));
	}

	public function situacion($id = null){
		if (!$this->Participante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aConsulta = $this->Participante->getPostgrados($id);
		if ( count($aConsulta) == 0 ) {
			$this->Flash->info('No tiene Postgrados registrados');
			return $this->redirect( array('action' => 'datos',$id) );
		}
		if( $this->Participante->SituacionParticipante->getInscripciones($id) == 0){
			$this->Flash->info('No tiene asignaturas registradas');
			return $this->redirect( array('action' => 'datos',$id) );
		}
		$aSituacion = array();
		foreach ($aConsulta as $key) {
			$aPostgrados[] = $key['Postgrado'];
		}
		$nPostgrados = count($aPostgrados);
		$participante = $this->Participante->getDatos($id);
		for ($i=0; $i < $nPostgrados; $i++) { 
			$nPostgrado = $aPostgrados[$i]['id'];
			$aSituacion[$i] = $this->Participante->getSituacion($nPostgrado,$id);
			//$aSituacion[$i] = $this->Participante->SituacionParticipante->getSituacionAndParticipante($nPostgrado,$id);
		}
		if( empty( $aSituacion[0] ) ){
			$this->Flash->info('El Participante No tiene calificaciones registradas');
			return $this->redirect( array('action' => 'datos',$id) );
		}
		$this->set(compact('participante','aSituacion','aPostgrados','nPostgrados'));
	}	

	public function inscribir($id = null){
		if (!$this->Participante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$nTotal = $this->Participante->getPostgradosRegistrados($id);
		if ( $nTotal == 0) {
			$this->Flash->info('No tiene postgrados registrados');
			return $this->redirect(array('action' => 'datos',$id));
		}
		$nCont = 0;
		$aValues = array();
		$aResult = $this->Participante->getPostgrados($id);
		foreach ($aResult as $key ) {
			$aKeys[] = $key['Postgrado']['id'];
			$aValues[] = $key['Postgrado']['nombre'];
			$nCont++;
		}
		$aOfertas = array();
		$aPostgrados = array_combine($aKeys,$aValues);
		$options = array('conditions' => array('Participante.' . $this->Participante->primaryKey => $id));
		$this->set('participante', $this->Participante->find('first', $options));
		$this->set(compact('aOfertas','aPostgrados'));
	}

	public function grabarinscripcion(){
		if ($this->request->is('post') ) {
			if( ! $this->registraoferta($this->request->data) ){
				return $this->redirect(array('action' => 'datos',$this->request->data['participante_id']));
			}
			$this->Flash->success('Datos registrados correctamente');
			return $this->redirect(array('action' => 'datos',$this->request->data['participante_id']));
		}
		return $this->redirect(array('action' => 'datos',$this->request->data['participante_id']));
	}

	public function mypostgrados(){

		$this->layout = 'ajax';
		$aPostgrados = array();		
		if ($this->request->is('ajax')) {
			$nId = $this->request->data['nId'];
			$participante = $this->Participante->getDatos($nId);
			$aPostgrados = $this->Participante->getPostgrados($nId);
		}
		$this->set(compact('participante','aPostgrados'));
	}

	private function registraoferta($aData = array()){
		$this->loadModel('PostgradoCurso');
		$lRetVal = true;
		$nTotal = count($aData['PostgradoCurso']);
		for ($i=0; $i < $nTotal ; $i++) { 
			$nIdCurso = $aData['PostgradoCurso'][$i];
			$aResult = $this->PostgradoCurso->getDatos($nIdCurso,-1);
			$aDatos = array(
				'SituacionParticipante' => array(
					'postgrado_id'            => $aData['postgrado'],
					'participante_id'         => $aData['participante_id'],
					'postgrado_trayecto_id'   => $aResult['PostgradoCurso']['postgrado_trayecto_id'],
					'postgrado_asignatura_id' => $aResult['PostgradoCurso']['postgrado_asignatura_id'],
					'postgrado_periodo_id'    => $aResult['PostgradoCurso']['postgrado_periodo_id'],
					'seccion'                 => $aResult['PostgradoCurso']['seccion']
				)
			);
			if ( $this->checksituacion($aDatos) ) {
				$this->Participante->SituacionParticipante->create();
				if( ! $this->Participante->SituacionParticipante->save($aDatos)){
					$this->Flash->error('Error al Registrar la situación académica');
					$lRetVal = false;
					break;
				}
			}
			$aCurso = array(
				'PostgradoCursoParticipante' => array(
					'participante_id'    => $aData['participante_id'],
					'postgrado_curso_id' => $aResult['PostgradoCurso']['id'],
					'responsable'        => $aData['responsable']
				)
			);
			if( $this->PostgradoCurso->PostgradoCursoParticipante->getParticipanteAndCurso($aCurso) == 0){
				$this->PostgradoCurso->PostgradoCursoParticipante->create();
				if( ! $this->PostgradoCurso->PostgradoCursoParticipante->save($aCurso)){
					$this->Flash->error('Error al Registrar la oferta del postgrado');
					$lRetVal = false;
					break;
				}
			}
		}
		return $lRetVal;
	}

	private function checksituacion( $aDatos = array() ){
		if( $this->Participante->SituacionParticipante->getTrayectosAndAsignatura($aDatos) == 0){
			return true;
		}
		return false;
	}

	private function numeroExpediente($data){
		$nValue = $this->totalNumerico( $data['Participante']['cedula']);
		$nCont = $this->Participante->getInscritosEnPeriodo($data['Participante']['periodo_registro']);
		$sValue = $this->eliminaceros( $this->request->data['Participante']['periodo_registro'] );
		$sValue .= $nValue;
		$sValue .= $nCont == 0 ? 1 : $nCont + 1;
		return $sValue;
	}

}
