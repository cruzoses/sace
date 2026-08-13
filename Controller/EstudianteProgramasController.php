<?php
App::uses('AppController', 'Controller');

class EstudianteProgramasController extends AppController {

	public $paginate = array('limit' => 20);

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 4 ){

			$aTraza = array(
				'INGRESA',
				'INGRESO A LA OPCION ESTUDIANTES X PORGRAMAS' 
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
		$this->Paginator->settings = $this->paginate;
		$this->EstudiantePrograma->recursive = 0;
		$this->set('estudianteProgramas', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->EstudiantePrograma->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('EstudiantePrograma.' . $this->EstudiantePrograma->primaryKey => $id));
		$this->set('estudiantePrograma', $this->EstudiantePrograma->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->EstudiantePrograma->create();
			if ($this->EstudiantePrograma->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->EstudiantePrograma->validationErrors;
				$errors = $this->EstudiantePrograma->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$estudiantes = $this->EstudiantePrograma->Estudiante->find('list');
		$programas = $this->EstudiantePrograma->Programa->find('list');
		$sedes = $this->EstudiantePrograma->Sede->find('list');
		$this->set(compact('estudiantes', 'programas', 'sedes'));
	}

	public function edit($id = null) {
		if (!$this->EstudiantePrograma->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if ($this->request->is(array('post', 'put'))) {

			if ($this->EstudiantePrograma->save($this->request->data)) {

				$this->Flash->success('Los datos fueron grabados correctamente.');
				//return $this->redirect(array('action' => 'index'));
				return $this->redirect(array(
					'controller' => 'datos',
					'action' => 'programas',$this->request->data['EstudiantePrograma']['estudiante_id'])
				);

			} else {

				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('EstudiantePrograma.' . $this->EstudiantePrograma->primaryKey => $id));
			$this->request->data = $this->EstudiantePrograma->find('first', $options);
		}

		$estudiantes = $this->EstudiantePrograma->Estudiante->find('list',array(
			'conditions' => array(
				'Estudiante.id' => $this->request->data['EstudiantePrograma']['estudiante_id']
			),
			'recursive'	=> -1,
			'fields' => array(
				'Estudiante.id','Estudiante.name'
			)
		));
		$programas = $this->EstudiantePrograma->Programa->find('list',array(
			'conditions' => array(
				'Programa.activo' => 1
			),
			'recursive' => -1,
			'fields' => array(
				'Programa.id', 'Programa.name'
			)
		));
		$periodos = $this->EstudiantePrograma->Periodo->find('list',array(
			'conditions' => array(
				'Periodo.activo' => 1
			),
			'recursive' => -1,
			'fields' => array(
				'Periodo.id','Periodo.name'
			),
			'order' => array('Periodo.id' => 'DESC')
		));
		$sedes = $this->EstudiantePrograma->Sede->find('list',array(
			'fields' => array('Sede.id','Sede.name')
		));
		$this->set(compact('estudiantes','programas','periodos','sedes'));
	}

	public function delete($id = null) {
		if (!$this->EstudiantePrograma->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->EstudiantePrograma->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('controller' => 'datos','action' => 'view',$id));
	}

	public function registro( $id ) {

		if ( $this->request->is('post') ) {

			$this->EstudiantePrograma->create();

			if ( $this->EstudiantePrograma->save( $this->request->data ) ) {

				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DEL ESTUDIANTE IDENTIFICADO CON EL No, DE CEDULA ' . 
					$this->request->data['EstudiantePrograma']['cedula']
				);
				$this->createTraza($aTraza);

				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(
					array(
						'controller' => 'datos',
						'action' => 'programas',$this->request->data['EstudiantePrograma']['estudiante_id']
					)
				);

			} else {

				//$aErrors = $this->EstudiantePrograma->validationErrors;
				//$errors = $this->EstudiantePrograma->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$estudiantes = $this->EstudiantePrograma->Estudiante->find('list',array(			
			'conditions' => array('Estudiante.id' => $id),
			'fields' => array('Estudiante.id','Estudiante.name'),
			'recursive'	=> -1
		));		
		$programas = $this->EstudiantePrograma->Programa->find('list',array(
			'conditions' => array('Programa.activo' => 1),
			'recursive' => -1,
			'fields' => array('Programa.id', 'Programa.name'),
			'order'	=> array('Programa.id' => 'DESC')
		));
		$periodos = $this->EstudiantePrograma->Periodo->find('list',array(			
			'conditions' => array('Periodo.activo' => 1),
			'recursive' => -1,
			'fields' => array('Periodo.id','Periodo.name'),
			'order' => array('Periodo.id' => 'DESC')
		));
		$sedes = $this->EstudiantePrograma->Sede->find('list',array(
			'conditions' => array('Sede.activa' => 1),
			'recursive' => 1,
			'fields' => array('Sede.id','Sede.name')
		));
		$this->set(compact('estudiantes','programas','periodos','sedes'));
	}

	public function activar($id = null) {

		/*if (!$this->EstudiantePrograma->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}*/

		if( $this->request->is('ajax')){

			$lResult = false;
			//$id = (int) $this->request->params['pass'][0]; //Peticion X Get
			$id = (int) $this->request->data['nId']; //Peticion X POST
			$this->EstudiantePrograma->id = $id;
			$aRet = $this->EstudiantePrograma->read('estudiante_id',$id);
			$nId = $aRet['EstudiantePrograma']['estudiante_id'];
			
			$this->EstudiantePrograma->read(null,$id);
			$this->EstudiantePrograma->set(array(
				'fecha_egreso' => null,
				'culminado'    => 0,
				'activo'       => 1
			));

			//if( $this->EstudiantePrograma->saveField('activo', 1) ){
			if( $this->EstudiantePrograma->save() ){

				$aTraza = array(
					'MODIFICA',
					'CAMBIA EL ESTATUS DE INACTIVO A ACTIVO EL P.N.F ID No ' . $id
				);
				$lResult = true;
				$this->createTraza($aTraza);
				$this->Flash->success('El Programa fué activado');
				//return $this->redirect( array('controller' => 'datos','action' => 'programas',$nId ));

			} else{

				$this->Flash->error('No se pudo completar la operacion. Intente nuevamente');
			}
		}
		echo json_encode($lResult);
		$this->autoRender = false;
	}

	public function suspender($id = null) {

		/*if (!$this->EstudiantePrograma->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}*/

		if( $this->request->is('ajax')){

			$lResult = false;
			$id = (int) $this->request->params['pass'][0];
			$this->EstudiantePrograma->id = $id;
			$aRet = $this->EstudiantePrograma->read('estudiante_id',$id);

			$nId = $aRet['EstudiantePrograma']['estudiante_id'];

			if( $this->EstudiantePrograma->saveField('activo', 0) ){

				$aTraza = array(
					'MODIFICA',
					'CAMBIA EL ESTATUS DE ACTIVO A INACTIVO EL P.N.F ID No ' . $id
				);

				$lResult = false;
				$this->createTraza($aTraza);
				$this->Flash->success('El Programa fué suspendido');

			} else{

				$this->Flash->error('No se pudo completar la operacion. Intente nuevamente');
			}
		}
		echo json_encode($lResult);
		$this->autoRender = false;
	}

	public function editar($id = null) {
		if (!$this->EstudiantePrograma->Estudiante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/',true));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->EstudiantePrograma->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->EstudiantePrograma->validationErrors;
				//$errors = $this->EstudiantePrograma->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			//$options = array('conditions' => array('EstudiantePrograma.' . $this->EstudiantePrograma->primaryKey => $id));
			$options = array(
				'conditions' => array(
					'EstudiantePrograma.estudiante_id' => $id
				)
			);
			$this->request->data = $this->EstudiantePrograma->find('first', $options);
		}
		$estudiantes = $this->EstudiantePrograma->Estudiante->find('list',array(
			'recursive'	=> -1,
			'conditions' => array(
				'Estudiante.id' => $id
			),
			'fields' => array(
				'Estudiante.id','Estudiante.name'
			)
		));
		$programas = $this->EstudiantePrograma->Programa->find('list',array(
			'recursive' => -1,
			'conditions' => array(
				'Programa.activo' => 1
			),
			'fields' => array(
				'Programa.id', 'Programa.name'
			)
		));
		$periodos = $this->EstudiantePrograma->Periodo->find('list',array(
			'recursive' => -1,
			'conditions' => array(
				'Periodo.activo' => 1
			),
			'fields' => array(
				'Periodo.id','Periodo.name'
			),
			'order' => array('Periodo.id' => 'DESC')
		));
		$sedes = $this->EstudiantePrograma->Sede->find('list',array(
			'fields' => array('Sede.id','Sede.name')
		));
		$this->set(compact('estudiantes','programas','periodos','sedes'));
	}

}
