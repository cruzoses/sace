<?php
App::uses('AppController', 'Controller');

class HorariosController extends AppController {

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
		$this->Horario->recursive = 0;
		$this->set('horarios', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->Horario->exists($id)) {			
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DEL HORARIO IDENTIFICADO CON EL ID No ' . $id
		);
		$this->createTraza($aTraza);
		$options = array('conditions' => array('Horario.' . $this->Horario->primaryKey => $id));
		$this->set('horario', $this->Horario->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->Horario->create();
			if ($this->Horario->save($this->request->data)) {
				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DEL HORARIO IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['Horario']['codigo']
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->Horario->validationErrors;
				//$errors = $this->Horario->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$tipoHorarios = $this->Horario->TipoHorario->find('list');
		$this->set(compact('tipoHorarios'));
		$this->set('aDias',Configure::read('aDias'));
		$this->set('aTurnos',Configure::read('aTurnos'));		
	}

	public function edit($id = null) {
		if (!$this->Horario->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Horario->save($this->request->data)) {
				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DEL HORARIO IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['Horario']['codigo']
				);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->Horario->validationErrors;
				//$errors = $this->Horario->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Horario.' . $this->Horario->primaryKey => $id));
			$this->request->data = $this->Horario->find('first', $options);			
		}
		$tipoHorarios = $this->Horario->TipoHorario->find('list');
		$this->set(compact('tipoHorarios'));
		$this->set('aDias',Configure::read('aDias'));
		$this->set('aTurnos',Configure::read('aTurnos'));
	}

	public function delete($id = null) {
		if (!$this->Horario->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Horario->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
