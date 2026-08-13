<?php
App::uses('AppController', 'Controller');
/**
* PostgradoEstudios Controller
 *
 * @property PostgradoEstudio $PostgradoEstudio
 * @property PaginatorComponent $Paginator
 */
class PostgradoEstudiosController extends AppController {

	/**
 	* Components
 	*
 	* @var array
 	*/
	public $components = array('Paginator');
	public $paginate = array('limit' => 10);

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

	/**
	* index method
	*
	* @return void
	*/
	public function index() {		
		$this->Paginator->settings = $this->paginate;
		$this->PostgradoEstudio->recursive = 0;
		$this->set('postgradoEstudios', $this->Paginator->paginate());
	}

	/**
	* view method
	*
	* @throws NotFoundException
	* @param string $id
	* @return void
	*/
	public function view($id = null) {
		if (!$this->PostgradoEstudio->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('PostgradoEstudio.' . $this->PostgradoEstudio->primaryKey => $id));
		$this->set('postgradoEstudio', $this->PostgradoEstudio->find('first', $options));
	}

		/**
	* add method
	*
	* @return void
	*/
	public function add() {
		if ($this->request->is('post')) {
			$this->PostgradoEstudio->create();
			if ($this->PostgradoEstudio->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoEstudio->validationErrors;
				$errors = $this->PostgradoEstudio->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
	}

	/**
	* edit method
	*
	* @throws NotFoundException
	* @param string $id
	* @return void
	*/
	public function edit($id = null) {
		if (!$this->PostgradoEstudio->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->PostgradoEstudio->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoEstudio->validationErrors;
				$errors = $this->PostgradoEstudio->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('PostgradoEstudio.' . $this->PostgradoEstudio->primaryKey => $id));
			$this->request->data = $this->PostgradoEstudio->find('first', $options);
		}
	}

	/**
	* delete method
	*
	* @throws NotFoundException
	* @param string $id
	* @return void
	*/
	public function delete($id = null) {
		if (!$this->PostgradoEstudio->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->PostgradoEstudio->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
