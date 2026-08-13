<?php
App::uses('AppController', 'Controller');

class PostgradoCursosController extends AppController {

	public $paginate = array(
		'limit' => 20,
		'order' => array(
			'PostgradoCurso.id' => 'DESC'
		)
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
		$this->PostgradoCurso->recursive = 0;
		$this->set('postgradoCursos', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->PostgradoCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->PostgradoCurso->recursive = 2;
		$options = array('conditions' => array('PostgradoCurso.' . $this->PostgradoCurso->primaryKey => $id));
		$this->set('postgradoCurso', $this->PostgradoCurso->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$aHorario = implode(' ',$this->request->data['PostgradoCurso']['horario']);
			$this->request->data['PostgradoCurso']['horario'] = $aHorario;
			$this->PostgradoCurso->create();
			if ($this->PostgradoCurso->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoCurso->validationErrors;
				$errors = $this->PostgradoCurso->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$this->loadModel('Horario');
		$postgradoOfertas = $this->PostgradoCurso->PostgradoOferta->find('list');
		$postgradoPeriodos = $this->PostgradoCurso->PostgradoPeriodo->find('list');
		$postgradoTrayectos = $this->PostgradoCurso->PostgradoTrayecto->find('list');
		$postgradoAsignaturas = $this->PostgradoCurso->PostgradoAsignatura->getAsignaturas();
		$docentes = $this->PostgradoCurso->Docente->getLista();
		$horarios = $this->Horario->getTipo(3);
		$this->set(compact('postgradoOfertas', 'postgradoPeriodos', 'postgradoTrayectos', 'postgradoAsignaturas', 'docentes', 'horarios'));
	}

	public function edit($id = null) {
		if (!$this->PostgradoCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			$aHorario = implode(' ',$this->request->data['PostgradoCurso']['horario']);
			$this->request->data['PostgradoCurso']['horario'] = $aHorario;
			if ($this->PostgradoCurso->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoCurso->validationErrors;
				$errors = $this->PostgradoCurso->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('PostgradoCurso.' . $this->PostgradoCurso->primaryKey => $id));
			$this->request->data = $this->PostgradoCurso->find('first', $options);
		}
		$this->loadModel('Horario');
		$postgradoOfertas = $this->PostgradoCurso->PostgradoOferta->find('list');
		$postgradoPeriodos = $this->PostgradoCurso->PostgradoPeriodo->find('list');
		$postgradoTrayectos = $this->PostgradoCurso->PostgradoTrayecto->find('list');
		$postgradoAsignaturas = $this->PostgradoCurso->PostgradoAsignatura->getAsignaturas();
		$docentes = $this->PostgradoCurso->Docente->getLista();
		$horarios = $this->Horario->find('list');
		$this->set(compact('postgradoOfertas', 'postgradoPeriodos', 'postgradoTrayectos', 'postgradoAsignaturas', 'docentes', 'horarios'));
	}

	public function delete($id = null) {
		if (!$this->PostgradoCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->PostgradoCurso->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function examinar($id = null) {
		if (!$this->PostgradoCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->PostgradoCurso->recursive = 2;
		$options = array('conditions' => array('PostgradoCurso.' . $this->PostgradoCurso->primaryKey => $id));
		$this->set('postgradoCurso', $this->PostgradoCurso->find('first', $options));
	}

	public function getDetalleOferta(){
		if ( $this->request->is('ajax') ) {			
			$nOferta = $this->request->data['nOferta'];
			$aResult = $this->PostgradoCurso->getDetalleOferta($nOferta);			
			if($aResult){
				echo json_encode($aResult['Postgrado']['id']);
			}
		}
		$this->autoRender = false;
	}

	public function getAsignaturas(){
		if ( $this->request->is('ajax') ) {
			$nPrograma = $this->request->data['Programa'];
			$nTrayecto = $this->request->data['Trayecto'];
			$aResult = $this->PostgradoCurso->PostgradoAsignatura->getPostgradoAndTrayecto($nPrograma,$nTrayecto);
			if($aResult){
				echo json_encode($aResult);
			}
		}
		$this->autoRender = false;
	}
	

}
