<?php
App::uses('AppController', 'Controller');

class ResultadosController extends AppController {

	public $paginate = array('limit' => 20);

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
		$this->Resultado->recursive = 0;
		$this->set('resultados', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->Resultado->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('Resultado.' . $this->Resultado->primaryKey => $id));
		$this->set('resultado', $this->Resultado->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->Resultado->create();
			if ($this->Resultado->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Resultado->validationErrors;
				$errors = $this->Resultado->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$estudiantes = $this->Resultado->Estudiante->find('list');
		$programas = $this->Resultado->Programa->find('list');
		$periodos = $this->Resultado->Periodo->find('list');
		$trayectos = $this->Resultado->Trayecto->find('list');
		$asignaturas = $this->Resultado->Asignatura->find('list');
		$this->set(compact('estudiantes', 'programas', 'periodos', 'trayectos', 'asignaturas'));
	}

	/**
	* edit method
	*
	* @throws NotFoundException
	* @param string $id
	* @return void
	*/
	public function edit($id = null) {
		if (!$this->Resultado->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Resultado->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Resultado->validationErrors;
				$errors = $this->Resultado->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Resultado.' . $this->Resultado->primaryKey => $id));
			$this->request->data = $this->Resultado->find('first', $options);
		}
		$estudiantes = $this->Resultado->Estudiante->find('list');
		$programas = $this->Resultado->Programa->find('list');
		$periodos = $this->Resultado->Periodo->find('list');
		$trayectos = $this->Resultado->Trayecto->find('list');
		$asignaturas = $this->Resultado->Asignatura->find('list');
		$this->set(compact('estudiantes', 'programas', 'periodos', 'trayectos', 'asignaturas'));
	}

	/**
	* delete method
	*
	* @throws NotFoundException
	* @param string $id
	* @return void
	*/
	public function delete($id = null) {
		if (!$this->Resultado->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Resultado->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
