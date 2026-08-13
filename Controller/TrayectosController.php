<?php
App::uses('AppController', 'Controller');

class TrayectosController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] < 4 ){

			$aTraza = array(
				'INGRESA',
				'INGRESO AL MODULO DEFINICIONES A LA OPCION PERÍODOS ACADÉMICOS ' 
			);
			
			$this->createTraza($aTraza);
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
		$this->Trayecto->recursive = 0;
		$this->set('trayectos', $this->Paginator->paginate());
	}

	public function view($id = null) {

		if (!$this->Trayecto->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DEL TRAYECTO ID No ' . $id
		);
		$this->createTraza($aTraza);

		$options = array('conditions' => array('Trayecto.' . $this->Trayecto->primaryKey => $id));
		$this->set('trayecto', $this->Trayecto->find('first', $options));
	}

	public function add() {

		if ($this->request->is('post')) {

			$this->Trayecto->create();

			if ($this->Trayecto->save($this->request->data)) {

				$sTraza = implode($this->request->data);
				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DEL TRAYECTO IDENTIFICADO CON EL CODIGO ' .
					$this->request->data['Trayecto']['codigo'] .' '. $sTraza
				);
				$this->createTraza($aTraza);

				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Trayecto->validationErrors;
				//$errors = $this->Trayecto->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
	}

	public function edit($id = null) {

		if (!$this->Trayecto->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if ($this->request->is(array('post', 'put'))) {

			if ($this->Trayecto->save($this->request->data)) {

				$sTraza = implode($this->request->data);
				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DEL TRAYECTO IDENTIFICADO CON EL CODIGO ' .
					$this->request->data['Trayecto']['codigo'] .' '. $sTraza
				);
				$this->createTraza($aTraza);

				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Trayecto->validationErrors;
				//$errors = $this->Trayecto->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Trayecto.' . $this->Trayecto->primaryKey => $id));
			$this->request->data = $this->Trayecto->find('first', $options);
		}
	}

	public function delete($id = null) {

		if (!$this->Trayecto->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->Trayecto->delete($id)) {

			$aTraza = array(
				'CONSULTA',
				'CONSULTA LA INFORMACION DEL TRAYECTO ID No ' . $id
			);

			$this->createTraza($aTraza);
			$this->Flash->success('El registro ha sido borrado.');

		} else {

			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
