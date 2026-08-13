<?php
App::uses('AppController', 'Controller');

class ActosController extends AppController {

	public $paginate = array(
		'limit' => 10,
		'order' => array(
			'Acto.id' => 'desc'
		)
	);

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
		$this->Auth->allow('getProgress');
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
		$this->Acto->recursive = 0;
		$this->set('actos', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->Acto->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$nGraduandos = $this->Acto->totalGraduandos($id);
		$aGraduandos = $this->Acto->listaGraduandos($id);
		$options = array('conditions' => array('Acto.' . $this->Acto->primaryKey => $id));
		$this->set('acto', $this->Acto->find('first', $options));
		$this->set(compact('nGraduandos','aGraduandos'));

	}

	public function add() {
		if ($this->request->is('post')) {
			$this->Acto->create();
			if ($this->Acto->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Acto->validationErrors;
				$errors = $this->Acto->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
	}

	public function edit($id = null) {
		if (!$this->Acto->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Acto->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Acto->validationErrors;
				$errors = $this->Acto->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Acto.' . $this->Acto->primaryKey => $id));
			$this->request->data = $this->Acto->find('first', $options);
		}
	}

	public function delete($id = null) {
		if (!$this->Acto->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Acto->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function actas() 
	{
		if ($this->request->is('post')) {
			$data = $this->request->data;
			if ( empty($data['institucion']) || empty($data['promocion']) ) {
				$this->Flash->error('Debe seleccionar una institucion y una promoción.');
			}
			if (empty($data['carrera'])) {
				$aCarreras = array(
					76,78,87,80,82,85,89,
					77,79,88,81,83,86,84,90
				);
			} else {
				$aCarreras = array($data['carrera']);
			}
			if ($this->buildActas($data, $aCarreras)) {
				$this->Flash->success('Libro de actas generado correctamente.');
			}			

		}
		$aPromociones = $this->Acto->getActivos();
		$this->set(compact('aPromociones'));
	}

	public function buildActas($data = array(), $aCarreras = array()) 
	{
		
		$this->Session->write('Actas.progress', 0);
		$this->Session->write('Actas.total', 0); 

		$totalGraduandos = $this->_getTotalGraduandosToProcess($data, $aCarreras);
		$this->Session->write('Actas.total', $totalGraduandos);
		
		$control = 1;
		$processedCount = 0; 
		
		foreach ($aCarreras as $key) 
		{
			$aGraduandos = $this->Acto->Graduando->find('all', array(
				'conditions' => array(
					'Graduando.institucion' => $data['institucion'],
					'Graduando.acto_id'     => $data['promocion'],
					'Graduando.carrera_id'  => $key,
				),
				'order' => array(
				    'Estudiante.apellidos COLLATE utf8mb4_spanish_ci',
				    'Estudiante.nombres COLLATE utf8mb4_spanish_ci')
			));

			foreach ($aGraduandos as $graduando) 
			{
				if ($control < 100) {
					$controlStr = str_pad($control, 2, "0", STR_PAD_LEFT);
				} else {
					$controlStr = $control;
				}

				$this->Acto->Graduando->id = $graduando['Graduando']['id'];
				$this->Acto->Graduando->saveField('control', $controlStr);
				$control++;
				$processedCount++;

				$progressPercent = $totalGraduandos > 0 ? floor(($processedCount / $totalGraduandos) * 100) : 100;
				$this->Session->write('Actas.progress', $progressPercent);
				$this->Session->write('Actas.current', $processedCount);

				if ($processedCount % 50 === 0) { 
					$this->Session->delete('Actas.progress');
					$this->Session->delete('Actas.current');
				}
			}			
		}

		$this->Session->write('Actas.progress', 100);
		$this->Session->delete('Actas.total');
		$this->Session->delete('Actas.current');
		
		return true;
	}

	private function _getTotalGraduandosToProcess($data = array(), $aCarreras = array()) 
	{
		$total = 0;
		foreach ($aCarreras as $carrera_id) 
		{
			$total += $this->Acto->Graduando->find('count', array(
				'conditions' => array(
					'Graduando.institucion' => $data['institucion'],
					'Graduando.acto_id'     => $data['promocion'],
					'Graduando.carrera_id'  => $carrera_id,
				)
			));
		}
		return $total;
	}

	public function getProgress() 
	{	
		$this->autoRender = false;
		$this->layout = 'ajax'; 
		
		$progress = $this->Session->read('Actas.progress');
		$current  = $this->Session->read('Actas.current');
		$total    = $this->Session->read('Actas.total');

		echo json_encode(array(
			'progress' => is_numeric($progress) ? (int)$progress : 0,
			'current'  => is_numeric($current) ? (int)$current : 0,
			'total'    => is_numeric($total) ? (int)$total : 0
		));
	}

}
