<?php
App::uses('AppController', 'Controller');

class GrupoAsignaturasController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 4 ){

			$aTraza = array(
				'INGRESA',
				'INGRESO AL MODULO DEFINICIONES A LA OPCION GRUPO DE ASIGNATURAS' 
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

		$this->GrupoAsignatura->recursive = 0;
		$this->Prg->commonProcess();
		
		$this->Paginator->settings['conditions'] = $this->GrupoAsignatura->parseCriteria($this->Prg->parsedParams());
		$this->set('grupoAsignaturas', $this->Paginator->paginate());
	}

	public function view($id = null) {

		if (!$this->GrupoAsignatura->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DEL GRUPO DE ASIGNATURA IDENTIFICADO CON EL ID No ' . $id
		);

		$this->createTraza($aTraza);
		$options = array('conditions' => array('GrupoAsignatura.' . $this->GrupoAsignatura->primaryKey => $id));
		$this->set('grupoAsignatura', $this->GrupoAsignatura->find('first', $options));
	}

	public function add() {

		if ($this->request->is('post')) {

			$this->GrupoAsignatura->create();

			if ($this->GrupoAsignatura->save($this->request->data)) {

				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DEL GRUPO DE ASIGNATURA IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['GrupoAsignatura']['codigo']
				);

				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->GrupoAsignatura->validationErrors;
				//$errors = $this->GrupoAsignatura->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
	}

	public function edit($id = null) {

		if (!$this->GrupoAsignatura->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if ($this->request->is(array('post', 'put'))) {

			if ($this->GrupoAsignatura->save($this->request->data)) {

				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DEL GRUPO DE ASIGNATURA IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['GrupoAsignatura']['codigo']
				);

				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->GrupoAsignatura->validationErrors;
				//$errors = $this->GrupoAsignatura->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('GrupoAsignatura.' . $this->GrupoAsignatura->primaryKey => $id));
			$this->request->data = $this->GrupoAsignatura->find('first', $options);
		}
	}

	public function delete($id = null) {

		if (!$this->GrupoAsignatura->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->GrupoAsignatura->delete($id)) {

			$aTraza = array(
				'CONSULTA',
				'CONSULTA LA INFORMACION DEL GRUPO DE ASIGNATURA IDENTIFICADO CON EL ID No ' . $id
			);

			$this->createTraza($aTraza);
			$this->Flash->success('El registro ha sido borrado.');

		} else {

			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}

		return $this->redirect(array('action' => 'index'));
	}

}
