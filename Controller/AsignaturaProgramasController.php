<?php
App::uses('AppController', 'Controller');

class AsignaturaProgramasController extends AppController {

	public $paginate = array('limit' => 20);

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 4 ){

			$aTraza = array(
				'INGRESA',
				'INGRESO AL MODULO DEFINICIONES A LA OPCION MALLA CURRICULAR' 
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
		
		$this->AsignaturaPrograma->recursive = 0;
		$this->Prg->commonProcess(null, array('paramType' => 'querystring'));
		$this->Paginator->settings = array(
			'AsignaturaPrograma' => array(
				'limit'     => 20,
				'paramType' => 'querystring',
				'order'     => array(
					'AsignaturaPrograma.programa_id',
					'AsignaturaPrograma.trayecto_id',
					'AsignaturaPrograma.asignatura_id'
				),
				'conditions' => $this->AsignaturaPrograma->parseCriteria( $this->Prg->parsedParams() )
			)
		);
		//$this->Paginator->settings['conditions'] = $this->AsignaturaPrograma->parseCriteria($this->Prg->parsedParams());
		$grupos = $this->AsignaturaPrograma->GrupoAsignatura->find('list',array(
			'recursive' => -1,
			'fields' => array('GrupoAsignatura.id','GrupoAsignatura.name'))
		);
		$trayectos = $this->AsignaturaPrograma->Trayecto->find('list',array(
			'recursive' => -1,
			'fields' => array('Trayecto.id','Trayecto.name'))
		);		
		$programas = $this->AsignaturaPrograma->Programa->find('list',array(
			'conditions' => array('Programa.activo' => 1),
			'recursive' => -1,
			'fields' => array('Programa.id','Programa.name'),
			'order' => array('Programa.id'=>'DESC'))
		);
		$asignaturas = $this->AsignaturaPrograma->Asignatura->find('list',array(
			'conditions' => array('Asignatura.activa' => 1),
			'recursive' => -1,
			'fields' => array('Asignatura.id','Asignatura.name'))
		);
		$this->set(compact('programas','trayectos','asignaturas','grupos'));
		$this->set('asignaturaProgramas', $this->Paginator->paginate());
	}

	public function view($id = null) {

		if (!$this->AsignaturaPrograma->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DE LA MALLA ID No ' . $id
		);
		$this->createTraza($aTraza);

		$options = array('conditions' => array('AsignaturaPrograma.' . $this->AsignaturaPrograma->primaryKey => $id));
		$this->set('asignaturaPrograma', $this->AsignaturaPrograma->find('first', $options));
	}

	public function add() {

		if ($this->request->is('post')) {

			$this->AsignaturaPrograma->create();

			if ($this->AsignaturaPrograma->save($this->request->data)) {

				$sTraza = implode($this->request->data);

				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DE LA MALLA CURRICULAR ' . $sTraza
				);

				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->AsignaturaPrograma->validationErrors;
				//$errors = $this->AsignaturaPrograma->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$programas = $this->AsignaturaPrograma->Programa->find('list',array(
			'conditions' => array('Programa.activo' => 1),
			'recursive' => -1,
			'fields' => array('Programa.id','Programa.name'))
		);
		$trayectos = $this->AsignaturaPrograma->Trayecto->find('list');
		$asignaturas = $this->AsignaturaPrograma->Asignatura->find('list',array(
			'conditions' => array('Asignatura.activa' => 1),
			'recursive' => -1,
			'fields' => array('Asignatura.id','Asignatura.name'))
		);
		$grupoAsignaturas = $this->AsignaturaPrograma->GrupoAsignatura->find('list');
		$this->set(compact('programas', 'trayectos', 'asignaturas', 'grupoAsignaturas'));
	}

	public function edit($id = null) {

		if (!$this->AsignaturaPrograma->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if ($this->request->is(array('post', 'put'))) {

			if ($this->AsignaturaPrograma->save($this->request->data)) {

				$sTraza = implode($this->request->data);
				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DE LA MALLA CURRICULAR ' . $sTraza
				);

				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->AsignaturaPrograma->validationErrors;
				//$errors = $this->AsignaturaPrograma->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('AsignaturaPrograma.' . $this->AsignaturaPrograma->primaryKey => $id));
			$this->request->data = $this->AsignaturaPrograma->find('first', $options);
		}
		$trayectos = $this->AsignaturaPrograma->Trayecto->find('list');
		$asignaturas = $this->AsignaturaPrograma->Asignatura->find('list',array(
			'conditions' => array('Asignatura.activa' => 1),
			'recursive' => -1,
			'fields' => array('Asignatura.id','Asignatura.name'))
		);
		$grupoAsignaturas = $this->AsignaturaPrograma->GrupoAsignatura->find('list');

		$programas = $this->AsignaturaPrograma->Programa->find('list',array(
			'conditions' => array('Programa.activo' => 1),
			'recursive' => -1,
			'fields' => array('Programa.id','Programa.name')
		));
		$trayectos = $this->AsignaturaPrograma->Trayecto->find('list');
		$this->set(compact('programas', 'trayectos', 'asignaturas', 'grupoAsignaturas'));
	}

	public function delete($id = null) {

		if (!$this->AsignaturaPrograma->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->AsignaturaPrograma->delete($id)) {

			$aTraza = array(
				'ELIMINA',
				'ELIMINA LA INFORMACION DE LA MALLA CURRICULAR IDENTIFICADA CON EL ID No. ' . $id
			);

			$this->createTraza($aTraza);			
			$this->Flash->success('El registro ha sido borrado.');

		} else {

			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

}
