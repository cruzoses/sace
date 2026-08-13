<?php
App::uses('AppController', 'Controller');

class PostgradosController extends AppController {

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
		$this->Postgrado->recursive = 0;
		$this->set('postgrados', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->Postgrado->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}		
		$options = array('conditions' => array('Postgrado.' . $this->Postgrado->primaryKey => $id));
		$this->set('postgrado', $this->Postgrado->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->Postgrado->create();
			if ($this->Postgrado->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Postgrado->validationErrors;
				$errors = $this->Postgrado->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
	}

	public function edit($id = null) {
		if (!$this->Postgrado->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Postgrado->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Postgrado->validationErrors;
				$errors = $this->Postgrado->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Postgrado.' . $this->Postgrado->primaryKey => $id));
			$this->request->data = $this->Postgrado->find('first', $options);
		}
	}

	public function delete($id = null) {
		if (!$this->Postgrado->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Postgrado->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
