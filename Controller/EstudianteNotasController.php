<?php
App::uses('AppController', 'Controller');

class EstudianteNotasController extends AppController {

	public $paginate = array('limit' => 10);

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 2 ){
				return true;
		}else{
			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}		
		return parent::isAuthorized($user);
	}

	public function index() 
	{
		$nCursoId = $this->request->query('CursoId');
		$nDocenteId = $this->request->query('CursoId');
		$nEstudianteId = $this->request->query('EstudianteId');
		$this->paginate['EstudianteNota']['conditions'] = array(
			'EstudianteNota.curso_id' => $nCursoId,
			'EstudianteNota.docente_id' => $nDocenteId,
			'EstudianteNota.estudiante_id' => $nEstudianteId
		);
		$this->Paginator->settings = $this->paginate;
		$this->EstudianteNota->recursive = 0;
		$this->set('estudianteNotas', $this->Paginator->paginate());
		$this->set(compact('nCursoId','nDocenteId'));
	}

	public function view($id = null) {
		if (!$this->EstudianteNota->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$options = array('conditions' => array('EstudianteNota.' . $this->EstudianteNota->primaryKey => $id));
		$this->set('estudianteNota', $this->EstudianteNota->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->EstudianteNota->create();
			if ($this->EstudianteNota->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->EstudianteNota->validationErrors;
				$errors = $this->EstudianteNota->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$contenidoCursos = $this->EstudianteNota->ContenidoCurso->find('list');
		$estudiantes = $this->EstudianteNota->Estudiante->find('list');
		$this->set(compact('contenidoCursos', 'estudiantes'));
	}

	public function edit($id = null) {
		if (!$this->EstudianteNota->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->EstudianteNota->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				$aErrors = $this->EstudianteNota->validationErrors;
				$errors = $this->EstudianteNota->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('EstudianteNota.' . $this->EstudianteNota->primaryKey => $id));
			$this->request->data = $this->EstudianteNota->find('first', $options);
		}
		$contenidoCursos = $this->EstudianteNota->ContenidoCurso->find('list');
		$estudiantes = $this->EstudianteNota->Estudiante->find('list');
		$this->set(compact('contenidoCursos', 'estudiantes'));
	}

	public function delete($id = null) {
		if (!$this->EstudianteNota->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->EstudianteNota->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}


	public function notas() 
	{
		$nCursoId = $this->request->query('CursoId');
		$nDocenteId = $this->request->query('DocenteId');
		$nEstudianteId = $this->request->query('EstudianteId');

		$this->paginate['EstudianteNota']['conditions'] = array(
			'EstudianteNota.curso_id' => $nCursoId,
			'EstudianteNota.docente_id' => $nDocenteId,
			'EstudianteNota.estudiante_id' => $nEstudianteId
		);
		$aEstudiante = $this->EstudianteNota->Estudiante->getDatos($nEstudianteId,-1);
		$this->Paginator->settings = $this->paginate;
		$this->EstudianteNota->recursive = 0;
		$this->set('estudianteNotas', $this->Paginator->paginate());
		$this->set(compact('nCursoId','nDocenteId','aEstudiante'));
	}	

	public function editar($id = null, $nCurso = null, $nDocente = null, $nEstudianteId = null) {
		if (!$this->EstudianteNota->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->EstudianteNota->save($this->request->data)) {
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'notas','?' => array(
					'EstudianteId' => $nEstudianteId,'CursoId' => $nCurso, 'DocenteId' => $nDocente )
				));
			} else {
				$aErrors = $this->EstudianteNota->validationErrors;
				$errors = $this->EstudianteNota->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('EstudianteNota.' . $this->EstudianteNota->primaryKey => $id));
			$this->request->data = $this->EstudianteNota->find('first', $options);
		}
		$aCurso = $this->EstudianteNota->ContenidoCurso->Curso->getDatos($nCurso);
		$contenidoCursos = $this->EstudianteNota->ContenidoCurso->find('list',array(
			'conditions' => array(
				'ContenidoCurso.curso_id' => $nCurso, 
				'ContenidoCurso.docente_id' => $nDocente
			)
		));
		$estudiantes = $this->EstudianteNota->Estudiante->find('list',array(
			'conditions' => array('Estudiante.id' => $nEstudianteId)
		));
		$this->set(compact('contenidoCursos', 'estudiantes', 'nCurso','nDocente', 'nEstudianteId'));
	}

	public function borranota($id = null) 
	{
    	$this->autoRender = false; // No renderizar vista
    	$this->layout = 'ajax';

    	if ($this->request->is('ajax')) 
		{
        	if ($this->EstudianteNota->delete($id)) {
            	return json_encode(array('result' => 'success'));
        	} else {
            	return json_encode(array('result' => 'error', 'message' => 'No se pudo eliminar de la base de datos.'));
        	}
    	}
	}	

}
