<?php
App::uses('AppController', 'Controller');

class SituacionParticipantesController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 3 ){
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
		$this->SituacionParticipante->recursive = 0;
		$this->set('situacionParticipantes', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->SituacionParticipante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('SituacionParticipante.' . $this->SituacionParticipante->primaryKey => $id));
		$this->set('situacionParticipante', $this->SituacionParticipante->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->SituacionParticipante->create();
			if ($this->SituacionParticipante->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->SituacionParticipante->validationErrors;
				$errors = $this->SituacionParticipante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$postgrados = $this->SituacionParticipante->Postgrado->find('list');
		$participantes = $this->SituacionParticipante->Participante->find('list');
		$postgradoAsignaturas = $this->SituacionParticipante->PostgradoAsignatura->find('list');
		$periodos = $this->SituacionParticipante->Periodo->find('list');
		$this->set(compact('postgrados', 'participantes', 'postgradoAsignaturas', 'periodos'));
	}

	public function edit($id = null) {
		if (!$this->SituacionParticipante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->SituacionParticipante->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->SituacionParticipante->validationErrors;
				$errors = $this->SituacionParticipante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('SituacionParticipante.' . $this->SituacionParticipante->primaryKey => $id));
			$this->request->data = $this->SituacionParticipante->find('first', $options);
		}
		$postgrados = $this->SituacionParticipante->Postgrado->find('list');
		$participantes = $this->SituacionParticipante->Participante->find('list');
		$postgradoAsignaturas = $this->SituacionParticipante->PostgradoAsignatura->find('list');
		$periodos = $this->SituacionParticipante->Periodo->find('list');
		$this->set(compact('postgrados', 'participantes', 'postgradoAsignaturas', 'periodos'));
	}

	public function delete($id = null) {
		if (!$this->SituacionParticipante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->SituacionParticipante->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
