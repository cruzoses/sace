<?php
App::uses('AppController', 'Controller');

class SedesController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 2 ) {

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
		$this->Sede->recursive = 0;
		$this->set('sedes', $this->Paginator->paginate());
	}
	
	public function view($id = null) {

		if (!$this->Sede->exists($id)) {

			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DE LA SEDE ID No ' . $id
		);
		$this->createTraza($aTraza);

		$options = array('conditions' => array('Sede.' . $this->Sede->primaryKey => $id));
		$this->set('sede', $this->Sede->find('first', $options));
	}

	public function add() {

		if ($this->request->is('post')) {

			$this->Sede->create();

			if ($this->Sede->save($this->request->data)) {

				$sTraza = implode($this->request->data);
				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DE LA SEDE IDENTIFICADA CON EL CODIGO ' .
					$this->request->data['Sede']['codigo'] .' '. $sTraza
				);

				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Sede->validationErrors;
				//$errors = $this->Sede->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
	}

	public function edit($id = null) {

		if (!$this->Sede->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if ($this->request->is(array('post', 'put'))) {

			if ($this->Sede->save($this->request->data)) {

				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DE LA SEDE IDENTIFICADA CON EL CODIGO ' . 
					$this->request->data['Sede']['codigo']
				);

				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Sede->validationErrors;
				//$errors = $this->Sede->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('Sede.' . $this->Sede->primaryKey => $id));
			$this->request->data = $this->Sede->find('first', $options);
		}
	}

	public function delete($id = null) {

		if (!$this->Sede->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->Sede->delete($id)) {

			$aTraza = array(
				'ELIMINA',
				'ELIMINA LA INFORMACION DE LA SEDE ID No ' . $id
			);

			$this->createTraza($aTraza);
			$this->Flash->success('El registro ha sido borrado.');

		} else {

			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		
		return $this->redirect(array('action' => 'index'));
	}

}
