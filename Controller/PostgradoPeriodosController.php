<?php
App::uses('AppController', 'Controller');

class PostgradoPeriodosController extends AppController {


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
		$this->PostgradoPeriodo->recursive = 0;
		$this->set('postgradoPeriodos', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->PostgradoPeriodo->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('PostgradoPeriodo.' . $this->PostgradoPeriodo->primaryKey => $id));
		$this->set('postgradoPeriodo', $this->PostgradoPeriodo->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->PostgradoPeriodo->create();
			if ($this->PostgradoPeriodo->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoPeriodo->validationErrors;
				$errors = $this->PostgradoPeriodo->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
	}

	public function edit($id = null) {
		if (!$this->PostgradoPeriodo->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->PostgradoPeriodo->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoPeriodo->validationErrors;
				$errors = $this->PostgradoPeriodo->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('PostgradoPeriodo.' . $this->PostgradoPeriodo->primaryKey => $id));
			$this->request->data = $this->PostgradoPeriodo->find('first', $options);
		}
	}

	public function delete($id = null) {
		if (!$this->PostgradoPeriodo->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->PostgradoPeriodo->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
