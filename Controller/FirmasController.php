<?php
App::uses('AppController', 'Controller');

class FirmasController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 2 ){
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
		$this->Firma->recursive = 0;
		$this->set('firmas', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->Firma->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('Firma.' . $this->Firma->primaryKey => $id));
		$this->set('firma', $this->Firma->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->Firma->create();
			if ($this->Firma->save($this->request->data)) {
				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DE LA FIRMA IDENTIFICADA CON EL CODIGO ' . 
					$this->request->data['Firma']['codigo']
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->Firma->validationErrors;
				//$errors = $this->Firma->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
	}

	public function edit($id = null) {
		if (!$this->Firma->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Firma->save($this->request->data)) {
				$aTraza = array(
					'MODIFICA',
					'MADIFICA LA INFORMACION DE LA FIRMA IDENTIFICADA CON EL CODIGO ' . 
					$this->request->data['Firma']['codigo']
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Firma->validationErrors;
				$errors = $this->Firma->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Firma.' . $this->Firma->primaryKey => $id));
			$this->request->data = $this->Firma->find('first', $options);
		}
	}

	public function delete($id = null) {
		if (!$this->Firma->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Firma->delete($id)) {
			$aTraza = array(
				'ELIMINA',
				'ELIMINA LA INFORMACION DE LA FIRMA IDENTIFICADA CON ID No. ' . $id
			);
			$this->createTraza($aTraza);
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
