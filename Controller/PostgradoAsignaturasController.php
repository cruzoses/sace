<?php
App::uses('AppController', 'Controller');

class PostgradoAsignaturasController extends AppController {

	public $paginate = array('limit' => 20);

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
		$this->PostgradoAsignatura->recursive = 0;
		$this->set('postgradoAsignaturas', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->PostgradoAsignatura->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('PostgradoAsignatura.' . $this->PostgradoAsignatura->primaryKey => $id));
		$this->set('postgradoAsignatura', $this->PostgradoAsignatura->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->PostgradoAsignatura->create();
			if ($this->PostgradoAsignatura->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoAsignatura->validationErrors;
				$errors = $this->PostgradoAsignatura->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$postgrados = $this->PostgradoAsignatura->Postgrado->find('list');
		$postgradoTrayectos = $this->PostgradoAsignatura->PostgradoTrayecto->find('list');
		$this->set(compact('postgrados', 'postgradoTrayectos'));
	}

	public function edit($id = null) {
		if (!$this->PostgradoAsignatura->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->PostgradoAsignatura->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoAsignatura->validationErrors;
				$errors = $this->PostgradoAsignatura->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('PostgradoAsignatura.' . $this->PostgradoAsignatura->primaryKey => $id));
			$this->request->data = $this->PostgradoAsignatura->find('first', $options);
		}
		$postgrados = $this->PostgradoAsignatura->Postgrado->find('list');
		$postgradoTrayectos = $this->PostgradoAsignatura->PostgradoTrayecto->find('list');
		$this->set(compact('postgrados', 'postgradoTrayectos'));
	}

	public function delete($id = null) {
		if (!$this->PostgradoAsignatura->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->PostgradoAsignatura->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function editar($id = null) {
		if (!$this->PostgradoAsignatura->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->PostgradoAsignatura->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect( array(
					'controller' =>'postgrados',
					'action' => 'view',$this->request->data['PostgradoAsignatura']['postgrado_id'])
				);
			} else {
				$aErrors = $this->PostgradoAsignatura->validationErrors;
				$errors = $this->PostgradoAsignatura->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('PostgradoAsignatura.' . $this->PostgradoAsignatura->primaryKey => $id));
			$this->request->data = $this->PostgradoAsignatura->find('first', $options);
		}
		$postgrados = $this->PostgradoAsignatura->Postgrado->find('list');
		$postgradoTrayectos = $this->PostgradoAsignatura->PostgradoTrayecto->find('list');
		$this->set(compact('postgrados', 'postgradoTrayectos'));
	}

}
