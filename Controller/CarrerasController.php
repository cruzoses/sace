<?php
App::uses('AppController', 'Controller');

class CarrerasController extends AppController {

	public $paginate = array(
		'limit' => 20,
		'order' => array(
			'Carrera.id' => 'DESC'
		)
	);

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 4 ){

			$aTraza = array(
				'INGRESA',
				'INGRESO AL MODULO DEFINICIONES A LA OPCION CARRERAS' 
			);
			
			$this->createTraza($aTraza);
			return true;

		} else {

			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}		
		return parent::isAuthorized($user);
	}

	public function index() {

		$this->Carrera->recursive = 0;
		//$this->Prg->commonProcess();
		$this->Prg->commonProcess(null, array('paramType' => 'querystring'));

		$this->Paginator->settings['conditions'] = $this->Carrera->parseCriteria($this->Prg->parsedParams());
		$this->Paginator->settings['order'] = array('Carrera.id' => 'DESC');	
		$this->set('aEstatus',Configure::read('aEstatus'));
		$this->set('carreras', $this->Paginator->paginate());
	}

	public function view($id = null) {

		if (!$this->Carrera->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DE LA CARRERA IDENTIFICADA CON EL ID No ' . $id
		);
		$this->createTraza($aTraza);

		$options = array('conditions' => array('Carrera.' . $this->Carrera->primaryKey => $id));
		$this->set('carrera', $this->Carrera->find('first', $options));
	}

	public function add() {

		if ($this->request->is('post')) {

			$this->Carrera->create();

			if ($this->Carrera->save($this->request->data)) {

				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DE LA CARRERA IDENTIFICADA CON EL CODIGO ' . 
					$this->request->data['Carrera']['codigo']
				);

				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Carrera->validationErrors;
				//$errors = $this->Carrera->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}

		$aProgramas = $this->Carrera->Programa->find('list',array(
			'fields' => array('Programa.id','Programa.name'))
		);
		$mensionCarreras = $this->Carrera->MensionCarrera->find('list');
		$this->set(compact('aProgramas','mensionCarreras'));
	}

	public function edit($id = null) {

		if (!$this->Carrera->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if ($this->request->is(array('post', 'put'))) {

			if ($this->Carrera->save($this->request->data)) {

				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DE LA CARRERA IDENTIFICADA CON EL CODIGO ' . 
					$this->request->data['Carrera']['codigo']
				);

				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Carrera->validationErrors;
				//$errors = $this->Carrera->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('Carrera.' . $this->Carrera->primaryKey => $id));
			$this->request->data = $this->Carrera->find('first', $options);
		}

		$aProgramas = $this->Carrera->Programa->find('list',array(
			'fields' => array('Programa.id','Programa.name'))
		);
		$mensionCarreras = $this->Carrera->MensionCarrera->find('list');
		$this->set(compact('aProgramas','mensionCarreras'));
	}

	public function delete($id = null) {

		if (!$this->Carrera->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->Carrera->delete($id)) {

			$aTraza = array(
				'ELIMINA',
				'ELIMINA LA INFORMACION DE LA CARRERA IDENTIFICADA CON ID No. ' . $id
			);
			$this->createTraza($aTraza);
			$this->Flash->success('El registro ha sido borrado.');

		} else {

			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		
		return $this->redirect(array('action' => 'index'));
	}

}
