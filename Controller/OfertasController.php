<?php

App::uses('AppController', 'Controller');

class OfertasController extends AppController {

	public $paginate = array('limit' => 20);

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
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
		$this->Paginator->settings = $this->paginate;
		$this->Oferta->recursive = 0;
		$this->set('ofertas', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->Oferta->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('Oferta.' . $this->Oferta->primaryKey => $id));
		$this->set('oferta', $this->Oferta->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->Oferta->create();
			if ($this->Oferta->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Oferta->validationErrors;
				$errors = $this->Oferta->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		//$aSedes	= $this->Oferta->Sede->getActivas();
		$aPeriodos = $this->Oferta->Periodo->getActivos();
		//$aProgramas = $this->Oferta->Programa->getActivos();
		//$aTrayectos = $this->Oferta->Trayecto->getActivos();
		$this->set(compact('aPeriodos'));
		//$this->set(compact('aSedes','aPeriodos','aProgramas','aTrayectos'));
	}

	public function edit($id = null) {
		if (!$this->Oferta->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Oferta->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Oferta->validationErrors;
				$errors = $this->Oferta->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Oferta.' . $this->Oferta->primaryKey => $id));
			$this->request->data = $this->Oferta->find('first', $options);
		}
		//$aSedes	= $this->Oferta->Sede->getActivas();
		$aPeriodos = $this->Oferta->Periodo->getActivos();
		//$aProgramas = $this->Oferta->Programa->getActivos();
		//$aTrayectos = $this->Oferta->Trayecto->getActivos();
		$this->set(compact('aPeriodos'));
		//$this->set(compact('aSedes','aPeriodos','aProgramas','aTrayectos'));
	}

	public function delete($id = null) {
		if (!$this->Oferta->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Oferta->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
