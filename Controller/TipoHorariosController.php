<?php
App::uses('AppController', 'Controller');
/**
 * TipoHorarios Controller
 *
 * @property TipoHorario $TipoHorario
 * @property PaginatorComponent $Paginator
 */
class TipoHorariosController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->TipoHorario->recursive = 0;
		$this->set('tipoHorarios', $this->Paginator->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->TipoHorario->exists($id)) {
			throw new NotFoundException(__('Invalid tipo horario'));
		}
		$options = array('conditions' => array('TipoHorario.' . $this->TipoHorario->primaryKey => $id));
		$this->set('tipoHorario', $this->TipoHorario->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->TipoHorario->create();
			if ($this->TipoHorario->save($this->request->data)) {
				$this->Flash->success(__('The tipo horario has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The tipo horario could not be saved. Please, try again.'));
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
		if (!$this->TipoHorario->exists($id)) {
			throw new NotFoundException(__('Invalid tipo horario'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->TipoHorario->save($this->request->data)) {
				$this->Flash->success(__('The tipo horario has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The tipo horario could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('TipoHorario.' . $this->TipoHorario->primaryKey => $id));
			$this->request->data = $this->TipoHorario->find('first', $options);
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
		if (!$this->TipoHorario->exists($id)) {
			throw new NotFoundException(__('Invalid tipo horario'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->TipoHorario->delete($id)) {
			$this->Flash->success(__('The tipo horario has been deleted.'));
		} else {
			$this->Flash->error(__('The tipo horario could not be deleted. Please, try again.'));
		}
		return $this->redirect(array('action' => 'index'));
	}
}
