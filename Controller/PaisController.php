<?php
App::uses('AppController', 'Controller');

class PaisController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] < 2 ){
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
		$this->Pai->recursive = 0;
		$this->set('pais', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->Pai->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('Pai.' . $this->Pai->primaryKey => $id));
		$this->set('pai', $this->Pai->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->Pai->create();
			if ($this->Pai->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Pai->validationErrors;
				$errors = $this->Pai->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
	}

	public function edit($id = null) {
		if (!$this->Pai->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Pai->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Pai->validationErrors;
				$errors = $this->Pai->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Pai.' . $this->Pai->primaryKey => $id));
			$this->request->data = $this->Pai->find('first', $options);
		}
	}

	public function delete($id = null) {
		if (!$this->Pai->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Pai->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
