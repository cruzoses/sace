<?php
App::uses('AppController', 'Controller');

class CargaNotasController extends AppController {

	public $paginate = array(
		'limit' => 15,
		'order' => array('CargaNota.id' => 'DESC' )
	);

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
		$this->CargaNota->recursive = 0;
		$this->set('cargaNotas', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->CargaNota->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('CargaNota.' . $this->CargaNota->primaryKey => $id));
		$this->set('cargaNota', $this->CargaNota->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->CargaNota->create();
			if ($this->CargaNota->save($this->request->data)) {
				$aTraza = array(
					'REGISTRA',
					'REGISTRA EL PERIODO DE CARGA DE NOTAS' . $this->request->data['CargaNota']['periodo_id']
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->CargaNota->validationErrors;
				//$errors = $this->CargaNota->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$this->set('responsable',$this->Auth->user('username'));
		$this->set('aPeriodos',$this->CargaNota->Periodo->getActivos());
	}

	public function edit($id = null) {
		if (!$this->CargaNota->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->CargaNota->save($this->request->data)) {
				$aTraza = array(
					'MODIFICA',
					'MODIFICA EL PERIODO DE CARGA DE NOTAS' . $this->request->data['CargaNota']['periodo_id']
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->CargaNota->validationErrors;
				//$errors = $this->CargaNota->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('CargaNota.' . $this->CargaNota->primaryKey => $id));
			$this->request->data = $this->CargaNota->find('first', $options);
		}
		$this->set('lActivo',$this->request->data['CargaNota']['activo']);
		$this->set('responsable',$this->Auth->user('username'));
		$this->set('aPeriodos',$this->CargaNota->Periodo->getActivos());
	}

	public function delete($id = null) {
		if (!$this->CargaNota->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->CargaNota->id = $id;
		$this->request->allowMethod('post', 'delete');
		if ($this->CargaNota->saveField('activo',0)) { //if ($this->CargaNota->delete($id)) {
			$aTraza = array(
				'SUSPENDE',
				'SUSPENDE EL PERIODO DE CARGA DE NOTAS' . $id
			);
			$this->createTraza($aTraza);
			$this->Flash->success('Periodo de carga suspendido.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
