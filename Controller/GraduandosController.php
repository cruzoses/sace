<?php
App::uses('AppController', 'Controller');

class GraduandosController extends AppController {

	public $paginate = array('limit' => 20);

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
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

	public function buscar(){
        if ( $this->request->is('post') ) {
			$aSearch = array_merge($this->request->data['Graduando']);
			$aValues = array_map('trim', array_filter( $aSearch ) );
            return $this->redirect(array('controller' => 'Graduandos','action' => 'lista', '?' => $aValues));
        }
	}

	public function index() {		
		$this->Paginator->settings = $this->paginate;
		$this->Graduando->recursive = 0;
		$this->set('graduandos', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->Graduando->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('Graduando.' . $this->Graduando->primaryKey => $id));
		$this->set('graduando', $this->Graduando->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->Graduando->create();
			if ($this->Graduando->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Graduando->validationErrors;
				$errors = $this->Graduando->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$actos = $this->Graduando->Acto->find('list');
		$programas = $this->Graduando->Programa->find('list');
		$estudiantes = $this->Graduando->Estudiante->find('list');
		$this->set(compact('actos', 'programas', 'estudiantes'));
	}

	public function edit($id = null) {
		if (!$this->Graduando->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Graduando->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->Graduando->validationErrors;
				$errors = $this->Graduando->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Graduando.' . $this->Graduando->primaryKey => $id));
			$this->request->data = $this->Graduando->find('first', $options);
		}
		$actos = $this->Graduando->Acto->find('list');
		$programas = $this->Graduando->Programa->find('list');
		$estudiantes = $this->Graduando->Estudiante->find('list');
		$this->set(compact('actos', 'programas', 'estudiantes'));
	}

	public function delete($id = null) {
		if (!$this->Graduando->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aGraduando = $this->Graduando->getDatos($id);
		$this->request->allowMethod('post', 'delete');
		if ($this->Graduando->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'lista',$aGraduando['acto_id']));
	}

	public function lista(){
    	$this->paginate['order'] = array('Graduando.id');
        $this->paginate['conditions'] = $this->Graduando->searchConditions( $this->params->query );
		$this->Paginator->settings = $this->paginate;
        $this->set('aGraduandos',$this->Paginator->paginate());
		$aCarreras = $this->Graduando->Carrera->getActivas();
		$aPromocion = $this->Graduando->Acto->getActivos();
		$aProgramas = $this->Graduando->Programa->getActivos(-1);
		$aInstituciones = Configure::read('aInstituciones');
		$this->set(compact('aInstituciones','aCarreras','aProgramas','aPromocion'));
	}

	public function editar($id = null) 
	{
		if (!$this->Graduando->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) 
		{
			if ($this->Graduando->save($this->request->data)) 
			{
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'lista','?' => array( 'acto_id' => $this->request->data['Graduando']['acto_id'])));
			} else {
				$aErrors = $this->Graduando->validationErrors;
				$errors = $this->Graduando->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Graduando.' . $this->Graduando->primaryKey => $id));
			$this->request->data = $this->Graduando->find('first', $options);
		}
		$aGraduando = $this->Graduando->getDatos($id);
		$actos = $this->Graduando->Acto->getActivos();
		$programas = $this->Graduando->Programa->find('list');
		$carreras = $this->Graduando->Carrera->getActivas();
		$estudiantes = $this->Graduando->Estudiante->getRegistro($aGraduando['Graduando']['estudiante_id']);
		$aInstituciones = Configure::read('aInstituciones');
		$this->set(compact('aInstituciones','actos', 'programas', 'estudiantes','carreras'));
	}

	public function registro($nProgramaId, $nIdEstudiante, $nIndice){
		if ($this->request->is('post')) {
			if ( $nCount = $this->Graduando->getRegistro($this->request->data) > 0 ){
				$this->Flash->error('Ya está registrado en el proceso');
				return $this->redirect(array('controller' => 'datos','action' => 'view',$this->request->data['Graduando']['estudiante_id']));
			}
			$this->Graduando->create();
			if ($this->Graduando->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('controller' => 'datos','action' => 'view',$this->request->data['Graduando']['estudiante_id']));
			} else {
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}		
		$actos = $this->Graduando->Acto->find('list',array(
			'conditions' => array('Acto.activo' => 1)
		));
		$aInstituciones = Configure::read('aInstituciones');
		$aPrograma = $this->Graduando->Programa->getPrograma($nProgramaId);
		$aEstudiante = $this->Graduando->Estudiante->getDatos($nIdEstudiante,-1);
		$this->set(compact('aInstituciones','actos', 'aPrograma', 'aEstudiante','nProgramaId','nIdEstudiante','nIndice'));
	}	

}
