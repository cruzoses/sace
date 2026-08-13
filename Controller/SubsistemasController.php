<?php
App::uses('AppController', 'Controller');

class SubsistemasController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 4 ){

			$aTraza = array(
				'INGRESA',
				'INGRESO AL MODULO DEFINICIONES A LA OPCION ASIGNATURAS' 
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
		
		$this->Subsistema->recursive = 0;
		$this->Prg->commonProcess();
		
		$this->Paginator->settings['conditions'] = $this->Subsistema->parseCriteria($this->Prg->parsedParams());
		$this->set('aEstatus',Configure::read('aEstatus'));		
		$this->set('subsistemas', $this->Paginator->paginate());
	}

	public function view($id = null) {

		if (!$this->Subsistema->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DEL SUB-SISTEMA IDENTIFICADA CON EL ID No ' . $id
		);
		$this->createTraza($aTraza);

		$options = array('conditions' => array('Subsistema.' . $this->Subsistema->primaryKey => $id));
		$this->set('subsistema', $this->Subsistema->find('first', $options));
	}

	public function add() {

		if ($this->request->is('post')) {

			$this->Subsistema->create();

			if ($this->Subsistema->save($this->request->data)) {

				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DEL SUB-SISTEMA IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['Subsistema']['codigo']
				);
				$this->createTraza($aTraza);

				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Subsistema->validationErrors;
				//$errors = $this->Subsistema->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
	}

	public function edit($id = null) {

		if (!$this->Subsistema->exists($id)) {

			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if ($this->request->is(array('post', 'put'))) {

			if ($this->Subsistema->save($this->request->data)) {

				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DEL SUB-SISTEMA IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['Subsistema']['codigo']
				);
				$this->createTraza($aTraza);

				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Subsistema->validationErrors;
				//$errors = $this->Subsistema->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('Subsistema.' . $this->Subsistema->primaryKey => $id));
			$this->request->data = $this->Subsistema->find('first', $options);
		}
	}

	public function delete($id = null) {

		if (!$this->Subsistema->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->Subsistema->delete($id)) {
			$aTraza = array(
				'ELIMINA',
				'ELIMINA LA INFORMACION DEL SUB-SISTEMA IDENTIFICADO CON ID No. ' . $id
			);
			$this->createTraza($aTraza);

			$this->Flash->success('El registro ha sido borrado.');

		} else {

			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		
		return $this->redirect(array('action' => 'index'));
	}

}
