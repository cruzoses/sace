<?php
App::uses('AppController', 'Controller');

class ProgramasController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter() {
		parent::beforeFilter();
		$this->checkcarganotas();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 2 ) {
			
			$this->trazaProgramas();
			return true;

		} elseif( $user['rol_id'] == 3 && !in_array($this->action, array('calificar')) ) {

			$this->trazaProgramas();
			return true;

		} else {

			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}		
		return parent::isAuthorized($user);
	}

	private function trazaProgramas(){
		$aTraza = array(
			'INGRESA',
			'INGRESO AL MODULO DATOS A LA OPCION ESTUDIANTES' 
		);		
		$this->createTraza($aTraza);
	}

	public function index() {		
		$this->Programa->recursive = 0;
		$this->Prg->commonProcess();
		$this->Paginator->settings['conditions'] = $this->Programa->parseCriteria($this->Prg->parsedParams());		
		$this->set('programas', $this->Paginator->paginate());
	}

	public function view($id = null) {

		if (!$this->Programa->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DEL PROGRAMA ACADÉMICO ID No ' . $id
		);
		$this->createTraza($aTraza);

		$options = array('conditions' => array('Programa.' . $this->Programa->primaryKey => $id));
		$this->set('programa', $this->Programa->find('first', $options));
	}

	public function add() {

		if ($this->request->is('post')) {

			$this->Programa->create();

			if ($this->Programa->save($this->request->data)) {

				$sTraza = implode($this->request->data);

				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DEL PROGRAMA IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['Programa']['codigo'] .' '. $sTraza
				);

				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Programa->validationErrors;
				//$errors = $this->Programa->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$aCarreras = $this->Programa->Carrera->find('list',array(
			'fields' => array('Carrera.id','Carrera.name')
		));
		$aSistemas = $this->Programa->Subsistema->find('list',array(
			'fields' => array('Subsistema.id','Subsistema.name')
		));
		$this->set(compact('aCarreras','aSistemas'));
	}

	public function edit($id = null) {

		if (!$this->Programa->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if ($this->request->is(array('post', 'put'))) {

			if ($this->Programa->save($this->request->data)) {

				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DEL PROGRAMA IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['Programa']['codigo']
				);

				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Programa->validationErrors;
				//$errors = $this->Programa->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('Programa.' . $this->Programa->primaryKey => $id));
			$this->request->data = $this->Programa->find('first', $options);
		}
		$aCarreras = $this->Programa->Carrera->getActivas();
		$aSistemas = $this->Programa->Subsistema->find('list',array(
			'fields' => array('Subsistema.id','Subsistema.name')
		));
		$aCalifica = array(0 => 'NO', 1 => 'SI');
		$this->set(compact('aCarreras','aSistemas','aCalifica'));
	}

	public function delete($id = null) {

		if (!$this->Programa->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->Programa->delete($id)) {

			$aTraza = array(
				'ELIMINA',
				'ELIMINA LA INFORMACION DEL PROGRAMA IDENTIFICADO CON ID No. ' . $id
			);
			$this->createTraza($aTraza);
			
			$this->Flash->success('El registro ha sido borrado.');

		} else {

			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');

		}
		return $this->redirect(array('action' => 'index'));
	}

	public function calificar(){

		if ($this->request->is('post')) {
			
			$this->Programa->id = $this->request->data['Programa']['codigo'];

			if( $this->request->data['Programa']['califica'] == 1) {

				$aTraza = array(
					'ACTIVA',
					'ACTIVA LA CARGA DE NOTA AL PROGRAMA IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['Programa']['codigo'] 
				);

			}else{

				$aTraza = array(
					'INACTIVA',
					'INACTIVA LA CARGA DE NOTA AL PROGRAMA IDENTIFICADO CON EL CODIGO ' . 
					$this->request->data['Programa']['codigo'] 
				);

			}

			if ( $this->Programa->saveField('califica',$this->request->data['Programa']['califica'])) {				
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
			}
		}

		$aProgramas = $this->Programa->find('list',array(
			'conditions' => array('Programa.activo' => 1),
			'recursive'	=> -1,
			'fields' => array('Programa.id','Programa.name')
		));
		$aCalifica = array(0 => 'NO', 1 => 'SI');
		$this->set(compact('aProgramas','aCalifica'));
	}

}
