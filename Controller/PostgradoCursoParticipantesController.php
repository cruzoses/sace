<?php
App::uses('AppController', 'Controller');

class PostgradoCursoParticipantesController extends AppController {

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

	public function index() {		
		$this->Paginator->settings = $this->paginate;
		$this->PostgradoCursoParticipante->recursive = 0;
		$this->set('postgradoCursoParticipantes', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->PostgradoCursoParticipante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('PostgradoCursoParticipante.' . $this->PostgradoCursoParticipante->primaryKey => $id));
		$this->set('postgradoCursoParticipante', $this->PostgradoCursoParticipante->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->PostgradoCursoParticipante->create();
			if ($this->PostgradoCursoParticipante->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoCursoParticipante->validationErrors;
				$errors = $this->PostgradoCursoParticipante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$participantes = $this->PostgradoCursoParticipante->Participante->getParticipantesActivos();
		$postgradoCursos = $this->PostgradoCursoParticipante->PostgradoCurso->find('list');
		$this->set(compact('participantes', 'postgradoCursos'));
	}

	public function edit($id = null) {
		if (!$this->PostgradoCursoParticipante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->PostgradoCursoParticipante->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoCursoParticipante->validationErrors;
				$errors = $this->PostgradoCursoParticipante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('PostgradoCursoParticipante.' . $this->PostgradoCursoParticipante->primaryKey => $id));
			$this->request->data = $this->PostgradoCursoParticipante->find('first', $options);
		}
		$participantes = $this->PostgradoCursoParticipante->Participante->find('list');
		$postgradoCursos = $this->PostgradoCursoParticipante->PostgradoCurso->find('list');
		$this->set(compact('participantes', 'postgradoCursos'));
	}

	public function delete($id = null) {
		if (!$this->PostgradoCursoParticipante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->PostgradoCursoParticipante->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function eliminar($id = null,$oferta) {
		if (!$this->PostgradoCursoParticipante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->PostgradoCursoParticipante->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('controller' => 'postgrado_ofertas','action' => 'view',$oferta));
	}


}
