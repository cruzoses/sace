<?php
App::uses('AppController', 'Controller');
/**
* PostgradoTrayectos Controller
 *
 * @property PostgradoTrayecto $PostgradoTrayecto
 * @property PaginatorComponent $Paginator
 */
class PostgradoTrayectosController extends AppController {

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
		$this->PostgradoTrayecto->recursive = 0;
		$this->set('postgradoTrayectos', $this->Paginator->paginate());
	}

	/**
	* view method
	*
	* @throws NotFoundException
	* @param string $id
	* @return void
	*/
	public function view($id = null) {
		if (!$this->PostgradoTrayecto->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('PostgradoTrayecto.' . $this->PostgradoTrayecto->primaryKey => $id));
		$this->set('postgradoTrayecto', $this->PostgradoTrayecto->find('first', $options));
	}

		/**
	* add method
	*
	* @return void
	*/
	public function add() {
		if ($this->request->is('post')) {
			$this->PostgradoTrayecto->create();
			if ($this->PostgradoTrayecto->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoTrayecto->validationErrors;
				$errors = $this->PostgradoTrayecto->invalidFields();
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
		if (!$this->PostgradoTrayecto->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->PostgradoTrayecto->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->PostgradoTrayecto->validationErrors;
				$errors = $this->PostgradoTrayecto->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('PostgradoTrayecto.' . $this->PostgradoTrayecto->primaryKey => $id));
			$this->request->data = $this->PostgradoTrayecto->find('first', $options);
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
		if (!$this->PostgradoTrayecto->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->PostgradoTrayecto->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
