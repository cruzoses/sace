<?php
App::uses('AppController', 'Controller');

class AspirantesController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter()
	{
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
		$this->Auth->allow('registro');
	}

	public function isAuthorized($user)
	{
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

	public function index()
	{
		$this->Paginator->settings = $this->paginate;
		$this->Aspirante->recursive = 0;
		$this->set('aspirantes', $this->Paginator->paginate());
	}

	public function view($id = null)
	{
		if (!$this->Aspirante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('Aspirante.' . $this->Aspirante->primaryKey => $id));
		$this->set('aspirante', $this->Aspirante->find('first', $options));
	}

	public function add() 
	{
		if ($this->request->is('post'))
		{
			$this->Aspirante->create();
			if ($this->Aspirante->save($this->request->data)) 
			{
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Aspirante->validationErrors;
				$errors = $this->Aspirante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
	}

	public function edit($id = null)
	{
		if (!$this->Aspirante->exists($id))
		{
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put')))
		{
			if ($this->Aspirante->save($this->request->data)) 
			{
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Aspirante->validationErrors;
				$errors = $this->Aspirante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Aspirante.' . $this->Aspirante->primaryKey => $id));
			$this->request->data = $this->Aspirante->find('first', $options);
		}
	}

	public function delete($id = null) 
	{
		if (!$this->Aspirante->exists($id)) 
		{
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Aspirante->delete($id)) 
		{
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function registro() 
	{
		if ($this->request->is('post'))
		{
			$this->Aspirante->create();
			if ($this->Aspirante->save($this->request->data)) 
			{
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(Router::url('/'));
			} else {
				$aErrors = $this->Aspirante->validationErrors;
				$errors = $this->Aspirante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$this->loadModel('Sede');
		$this->loadModel('Programa');
		$aSedes = $this->Sede->getActivas();
		$aOrigen = array('E' => 'EXTRANJERO (A)', 'V' => 'VENELOZANO (A)');
		$aGeneros = Configure::read('aGeneros');
		$aEstadoCivil = Configure::read('aEstadoCivil');
		$aPnf = $this->Programa->find('list',array(
			'conditions' => array('Programa.codigo LIKE' => "%PIU%")
		));
		$this->set(compact('aOrigen','aGeneros','aEstadoCivil','aSedes','aPnf'));
	}

}
