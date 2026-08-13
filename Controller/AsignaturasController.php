<?php
App::uses('AppController', 'Controller');

class AsignaturasController extends AppController {

	public $paginate = array('limit' => 20);
	public function beforeFilter() {
		parent::beforeFilter();
	}
	public function isAuthorized($user){

		if( $user['rol_id'] <= 4 ) {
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

		$this->Asignatura->recursive = 0;
		$this->Prg->commonProcess();
		//$this->Prg->commonProcess(null, array('paramType' => 'querystring'));
		
		$this->set('aEstatus',Configure::read('aEstatus'));
		$grupoAsignaturas = $this->Asignatura->GrupoAsignatura->find('list',array(
			'recursive' => -1,
			'fields' => array('GrupoAsignatura.id','GrupoAsignatura.name')
		));

		$this->Paginator->settings['conditions'] = $this->Asignatura->parseCriteria($this->Prg->parsedParams());
		$this->set('asignaturas', $this->Paginator->paginate());
		$this->set(compact('grupoAsignaturas'));

	}
	public function view($id = null) {

		if (!$this->Asignatura->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DE LA UNIDAD CURRICULAR IDENTIFICADA CON EL ID No ' . $id
		);
		$this->createTraza($aTraza);

		$options = array('conditions' => array('Asignatura.' . $this->Asignatura->primaryKey => $id));
		$this->set('asignatura', $this->Asignatura->find('first', $options));
	}
	public function add() {

		if ($this->request->is('post')) {
			$this->Asignatura->create();
			if ($this->Asignatura->save($this->request->data)) {
				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DE LA UNIDAD CURRICULAR IDENTIFICADA CON EL CODIGO ' . 
					$this->request->data['Asignatura']['codigo']
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->Asignatura->validationErrors;
				//$errors = $this->Asignatura->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$this->set('aTipoNota',Configure::read('aTipoNota'));
		$this->set('aFrecuencia',Configure::read('aFrecuencia'));
		$grupoAsignaturas = $this->Asignatura->GrupoAsignatura->find('list');
		$this->set(compact('grupoAsignaturas'));
	}
	public function edit($id = null) {

		if (!$this->Asignatura->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {

			if ($this->Asignatura->save($this->request->data)) {
				$aTraza = array(
					'MODIFICA',
					'MADIFICA LA INFORMACION DE LA UNIDAD CURRICULAR IDENTIFICADA CON EL CODIGO ' . 
					$this->request->data['Asignatura']['codigo']
				);
				$this->createTraza($aTraza);

				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Asignatura->validationErrors;
				//$errors = $this->Asignatura->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('Asignatura.' . $this->Asignatura->primaryKey => $id));
			$this->request->data = $this->Asignatura->find('first', $options);
		}
		$this->set('aTipoNota',Configure::read('aTipoNota'));
		$this->set('aFrecuencia',Configure::read('aFrecuencia'));
		$grupoAsignaturas = $this->Asignatura->GrupoAsignatura->find('list');
		$this->set(compact('grupoAsignaturas'));
	}
	public function delete($id = null) {

		if (!$this->Asignatura->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->Asignatura->delete($id)) {

			$aTraza = array(
				'ELIMINA',
				'ELIMINA LA INFORMACION DE LA UNIDAD CURRICULAR IDENTIFICADA CON ID No. ' . $id
			);
			$this->createTraza($aTraza);
			
			$this->Flash->success('El registro ha sido borrado.');

		} else {
			
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function getAsignaturaInPrograma(){
		if ( $this->request->is('ajax') ) {
			$aMaterias = $this->Asignatura->getMallaPrograma($this->request->data['nPrograma']);
			echo json_encode($aMaterias);
		}
		$this->autoRender = false;
	}

}
