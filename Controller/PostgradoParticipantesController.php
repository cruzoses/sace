<?php
App::uses('AppController', 'Controller');

class PostgradoParticipantesController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 3 || $user['rol_id'] == 6 || $user['rol_id'] == 7 ){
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
		$this->PostgradoParticipante->recursive = 0;
		$this->set('postgradoParticipantes', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->PostgradoParticipante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('PostgradoParticipante.' . $this->PostgradoParticipante->primaryKey => $id));
		$this->set('postgradoParticipante', $this->PostgradoParticipante->find('first', $options));
	}

	public function add($id = null) {
		if ($this->request->is('post')) {
			$this->PostgradoParticipante->create();
			if ($this->PostgradoParticipante->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array(
					'controller' => 'participantes',
					'action' => 'datos',$this->request->data['PostgradoParticipante']['participante_id'])
				);
			} else {
				$aErrors = $this->PostgradoParticipante->validationErrors;
				$errors = $this->PostgradoParticipante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		if (!$this->PostgradoParticipante->Participante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$nParticipante = $id;
		$postgrados = $this->PostgradoParticipante->Postgrado->listaActivos();
		$participante = $this->PostgradoParticipante->Participante->getInfo($id);
		$this->set(compact('postgrados', 'participante','nParticipante'));
	}

	public function edit($id = null) {
		if (!$this->PostgradoParticipante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->PostgradoParticipante->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoParticipante->validationErrors;
				$errors = $this->PostgradoParticipante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('PostgradoParticipante.' . $this->PostgradoParticipante->primaryKey => $id));
			$this->request->data = $this->PostgradoParticipante->find('first', $options);
		}
		$postgrados = $this->PostgradoParticipante->Postgrado->find('list');
		$participantes = $this->PostgradoParticipante->Participante->find('list');
		$this->set(compact('postgrados', 'participantes'));
	}

	public function delete($id = null) {
		if (!$this->PostgradoParticipante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->PostgradoParticipante->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function postgrados(){

		$this->layout = 'ajax';
		$aPostgrados = array();
		if ($this->request->is('ajax')) {
			$nId = $this->request->data['nId'];
			$participante = $this->PostgradoParticipante->getParticipante($nId);
			$aPostgrados = $this->PostgradoParticipante->getRegistros($nId);
			$this->set(compact('participante'));
		}
		$this->set(compact('aPostgrados'));
	}

	public function registro($id = null) {
		if ($this->request->is('post')) {
			$this->PostgradoParticipante->create();
			if ($this->PostgradoParticipante->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array(
					'controller' => 'participantes',
					'action' => 'datos',$this->request->data['PostgradoParticipante']['participante_id'])
				);
			} else {
				$aErrors = $this->PostgradoParticipante->validationErrors;
				//$errors = $this->PostgradoParticipante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		if (!$this->PostgradoParticipante->Participante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$postgrados = $this->PostgradoParticipante->Postgrado->listaActivos();
		$participante = $this->PostgradoParticipante->Participante->getInfo($id);
		$this->set(compact('postgrados', 'participante'));
	}

	public function inscribir($id = null){
		if (!$this->PostgradoParticipante->Participante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if( $this->PostgradoParticipante->getPostgradoAndParticipante($id) == 0 ){
			$this->Flash->info('No tiene postgrados registrados');
			return $this->redirect(array('controller' => 'participantes','action' => 'datos',$id));
		}
		$aPostgrados = $this->PostgradoParticipante->Participante->getPostgrados($nId);
		pr($aPostgrados);exit();
		$options = array('conditions' => array('Participante.' . $this->Participante->primaryKey => $id));
		$this->set('participante', $this->Participante->find('first', $options));
	}

}
