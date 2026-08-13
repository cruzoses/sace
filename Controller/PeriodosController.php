<?php
App::uses('AppController', 'Controller');

class PeriodosController extends AppController {
	
	public $paginate = array(
		'limit' => 10,
		'order' => array('Periodo.codigo' => 'DESC')
	);

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 4 ) {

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
		
		$this->Periodo->recursive = 0;
		$this->Prg->commonProcess(null, array('paramType' => 'querystring'));

		$this->Paginator->settings = array(
			'Periodo' => array(
				'limit' => 15,
				'order' => array('Periodo.id' => 'DESC'),
				'paramType' => 'querystring',
				'conditions' => $this->Periodo->parseCriteria( $this->Prg->parsedParams() ) )
		);

		$this->set('aEstatus',Configure::read('aEstatus'));
		$this->set('periodos', $this->Paginator->paginate());
	}

	public function view($id = null) {

		if (!$this->Periodo->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DEL PERÍODO ACADÉMICO ID No ' . $id
		);
		$this->createTraza($aTraza);

		$options = array('conditions' => array('Periodo.' . $this->Periodo->primaryKey => $id));
		$this->set('periodo', $this->Periodo->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {

			$this->Periodo->create();

			if ( $this->Periodo->save( $this->request->data ) ) {

				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DEL PERÍODO ACADÉMICO IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['Periodo']['codigo']
				);

				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Periodo->validationErrors;
				//$errors = $this->Periodo->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$aCalifica = array(0 => 'NO', 1 => 'SI');
		$this->set(compact('aCalifica'));
	}

	public function edit($id = null) {

		if (!$this->Periodo->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if ($this->request->is(array('post', 'put'))) {

			if ($this->Periodo->save($this->request->data)) {

				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DEL PERÍODO ACADÉMICO IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['Periodo']['codigo']
				);

				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Periodo->validationErrors;
				//$errors = $this->Periodo->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('Periodo.' . $this->Periodo->primaryKey => $id));
			$this->request->data = $this->Periodo->find('first', $options);
		}
		$aCalifica = array(0 => 'NO', 1 => 'SI');
		$this->set(compact('aCalifica'));
	}

	public function delete($id = null) {

		if (!$this->Periodo->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->Periodo->delete($id)) {

			$aTraza = array(
				'ELIMINA',
				'ELIMINA LA INFORMACION DEL PERÍODO ACADÉMICO IDENTIFICADO CON ID No. ' . $id
			);

			$this->createTraza($aTraza);
			$this->Flash->success('El registro ha sido borrado.');

		} else {
			
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function listado(){
		$aTraza = array(
			'INGRESA',
			'INGRESO AL MODULO DEFINICIONES A LA OPCION PERÍODOS ACADÉMICOS ' 
		);
		
		$this->createTraza($aTraza);
	}

}
