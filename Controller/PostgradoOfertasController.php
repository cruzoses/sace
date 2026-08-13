<?php
App::uses('AppController', 'Controller');

class PostgradoOfertasController extends AppController {

	public $paginate = array(
		'limit' => 10,
		'order' => array('PostgradoOferta.id' => 'DESC')
	);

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

	public function index() {
		$this->Paginator->settings = $this->paginate;
		$this->PostgradoOferta->recursive = 0;
		$this->set('postgradoOfertas', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->PostgradoOferta->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->PostgradoOferta->recursive = 2;
		$options = array('conditions' => array('PostgradoOferta.' . $this->PostgradoOferta->primaryKey => $id));
		$this->set('postgradoOferta', $this->PostgradoOferta->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->PostgradoOferta->create();
			if ($this->PostgradoOferta->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoOferta->validationErrors;
				$errors = $this->PostgradoOferta->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$postgrados = $this->PostgradoOferta->Postgrado->find('list');
		$postgradoPeriodos = $this->PostgradoOferta->PostgradoPeriodo->getActivos();
		$this->set(compact('postgrados', 'postgradoPeriodos'));
	}

	public function edit($id = null) {
		if (!$this->PostgradoOferta->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->PostgradoOferta->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoOferta->validationErrors;
				$errors = $this->PostgradoOferta->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('PostgradoOferta.' . $this->PostgradoOferta->primaryKey => $id));
			$this->request->data = $this->PostgradoOferta->find('first', $options);
		}
		$postgrados = $this->PostgradoOferta->Postgrado->find('list');
		$postgradoPeriodos = $this->PostgradoOferta->PostgradoPeriodo->getActivos();
		$this->set(compact('postgrados', 'postgradoPeriodos'));
	}

	public function delete($id = null) {
		if (!$this->PostgradoOferta->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->PostgradoOferta->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function ofertas(){
		if ($this->request->is('ajax')) {
			$aResult = $this->PostgradoOferta->getOfertasDisponibles( $this->request->data['nPostgrado']);
			echo json_encode($aResult);
		}
		$this->autoRender = false;
	}

	public function disponibles(){
		$this->layout = "ajax";
		$aCursos = array();
		if ($this->request->is('ajax')) {
			$nIdPostgrado = $this->request->data['nPostgrado'];
			$nIdOerta = $this->request->data['nOferta'];
			$aCursos = $this->PostgradoOferta->getCursosDisponibles($nIdOerta);
		}
		$this->set(compact('aCursos'));
	}

	public function calificar($nOferta=null,$nCurso=null,$nAsignatura=null){
		if (!$this->PostgradoOferta->exists($nOferta)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if (!$this->PostgradoOferta->PostgradoCurso->exists($nCurso)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aOferta = $this->PostgradoOferta->getOferta($nOferta);
		$aCurso =  $this->PostgradoOferta->PostgradoCurso->PostgradoCursoParticipante->find('all',array(
			'conditions' => array(
				'PostgradoCursoParticipante.postgrado_curso_id' => $nCurso
			)
		));
		if (count($aCurso) == 0) {
			$this->Flash->info('No hay participantes registrados');
			return $this->redirect( array('action' => 'view', $nOferta));
		}		
		$aInfoCurso = $this->PostgradoOferta->PostgradoCurso->getDatos($nCurso);
		$this->Session->write('aInfo',$aInfoCurso);
		$this->set(compact('aOferta','aCurso','aInfoCurso','nOferta'));
	}

	public function registranotas(){
		if($this->request->is('post')){
			$lRetVal = true;
			$nTotal = count($this->request->data['Nota']['id']);
			for ($i=1; $i <= $nTotal; $i++) { 
				$nId = $this->request->data['Nota']['id'][$i];
				$sNota = $this->request->data['Nota']['calificacion'][$i];
				$this->PostgradoOferta->PostgradoCurso->PostgradoCursoParticipante->id = $nId;
				$aDatos['PostgradoCursoParticipante']['postgrado_curso_id'] = $this->request->data['Nota']['curso'][$i];
				$aDatos['PostgradoCursoParticipante']['participante_id'] = $this->request->data['Nota']['participante'][$i];
				$aDatos['PostgradoCursoParticipante']['calificacion'] = $this->request->data['Nota']['calificacion'][$i];
				$aDatos['PostgradoCursoParticipante']['calificador'] = $this->request->data['Nota']['calificador'][$i];
				$aDatos['PostgradoCursoParticipante']['proceso'] = 1;
				if( ! $this->PostgradoOferta->PostgradoCurso->PostgradoCursoParticipante->save($aDatos) ){
					$lRetVal = false;
					break;
				};				
			}
			if($lRetVal){				
				$nOferta = $this->Session->read('aInfo.PostgradoOferta.id');
				$this->Session->delete('aInfo');
				$this->Flash->success('Notas grabadas correctamente');
				return $this->redirect(array('action' => 'view',$nOferta));
			}else{
				$aErrors = $this->PostgradoOferta->PostgradoCurso->PostgradoCursoParticipante->validationErrors;
				$this->Flash->error('Error al grabar notas');
			}
		}

		if( $this->Session->check('aInfo') ){
			$Datos = $this->Session->read($aInfo);
			pr($aDatos);exit();
		}
		
		return $this->rediret(Router::url('/'));
	}


}
