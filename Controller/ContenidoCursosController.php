<?php
App::uses('AppController', 'Controller');

class ContenidoCursosController extends AppController {
	
	public $uses = array('ContenidoCurso','Curso');
	public $paginate = array('limit' => 20 );
	protected $aDocente;

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
		if( $this->Session->check('UsuarioActivo.Docente')){
			$this->aDocente = $this->Session->read('UsuarioActivo.Docente.0');
		}
		$this->loadModel('Docente');
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 6 ) {

			if( $this->Session->check('UsuarioActivo.Docente')){
				$this->aDocente = $this->Session->read('UsuarioActivo.Docente.0');
			}
			$aTraza = array(
				'INGRESA',
				'INGRESO AL MODULO DOCENTES PLAN DE EVALUACION' 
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

	public function index($id=null) {

		if (!$this->ContenidoCurso->Curso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$nCurso = $this->Session->read('aCursoActual.curso');
		$aDocente = $this->aDocente;

		if ( null != $nCurso ) {
			$aReturn = array('controller' => 'docentes','action' => 'listadeclase',$aDocente['id'],$nCurso);
		}else{
			$aReturn = array('controller' => 'docentes','action' => 'cursosasignados',$aDocente['id']);
		}

		$aIndicadores = $this->ContenidoCurso->getIndicadores($id);

		if (empty($aIndicadores)) {
			$this->Flash->info('No ha definido índicadores de procesos');
			return $this->redirect($aReturn);
		}

		$aDocente = $this->aDocente;
		$aCurso = $this->ContenidoCurso->Curso->find('first',array(
			'conditions' => array('Curso.id' => $id))
		);

		if( $this->isCursoAsignado($id,$aDocente['cedula']) == 0 ){
			$this->Flash->info('El curso está asignado a otro docente');
			return $this->redirect($aReturn);
		}

		$nIndicadores = $this->ContenidoCurso->Curso->Contenido->getTotalIndicadores($aCurso['Curso']['id']);
		$this->ContenidoCurso->recursive = 0;
		$aOptions = array(
			'conditions' => array(
				'ContenidoCurso.curso_id' => $id,
				//'ContenidoCurso.docente_id' => $aDocente['id']
			),
			'limit' => 20
		);
		$this->Paginator->settings = $aOptions;
		$this->Session->write('ContenidoActual',$id);
		$this->set(compact('aCurso','aDocente','nIndicadores'));		
		$this->set('contenidoCursos', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->ContenidoCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTemp = $this->ContenidoCurso->read('curso_id',$id);
		$aCurso = $this->ContenidoCurso->Curso->getDatos($aTemp['ContenidoCurso']['curso_id']);
		$this->set(compact('aCurso'));
		$options = array('conditions' => array('ContenidoCurso.' . $this->ContenidoCurso->primaryKey => $id));
		$this->set('contenidoCurso', $this->ContenidoCurso->find('first', $options));
	}

	public function add($nCurso=null) 
	{
		$aCurso = $this->ContenidoCurso->Curso->getDatos($nCurso);
		if ( $aCurso['Curso']['docente_id'] < 1) {
			$this->Flash->info('No tiene permiso para realizar cambios.');
			return $this->redirect(array('action' => 'index',$aCurso['Curso']['id']));
		}

		if ($this->request->is('post')) 
		{
			$aDatos = $this->request->data;
			
			$this->ContenidoCurso->create();
			//$this->request->data['ContenidoCurso']['responsable'] = $this->Auth->user('alias');			
			if ($this->ContenidoCurso->save($this->request->data)) {

				$nId = $this->ContenidoCurso->id ;
				$sTraza = $nId  . ' ' . $this->request->data['ContenidoCurso']['curso_id'] .' '.
					strval($this->request->data['ContenidoCurso']['fecha']). ' '.
					$this->request->data['ContenidoCurso']['detalle'];

				$aTraza = array(
					'REGISTRA',
					'REGISTRA EL PLAN DE EVALUACION ' .$sTraza
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index',$this->request->data['ContenidoCurso']['curso_id']));

			} else {

				//$aErrors = $this->ContenidoCurso->validationErrors;
				//$errors = $this->ContenidoCurso->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$aDocente = $this->aDocente;
		$aValores = $this->ContenidoCurso->Contenido->find('list',array(
			'conditions' => array('Contenido.curso_id' => $nCurso)
		));
		$nValores = array_search("P.E.R",$aValores,true);
		$this->set(compact('aCurso','aDocente','aValores','nValores'));
	}

	public function edit($id = null) 
	{
		if (!$this->ContenidoCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aTemp = $this->ContenidoCurso->read('curso_id',$id);
		$aCurso = $this->ContenidoCurso->Curso->getDatos($aTemp['ContenidoCurso']['curso_id']);

		if ($this->request->is(array('post', 'put'))) {

			if ($this->ContenidoCurso->save($this->request->data)) {
				
				$sTraza = $this->request->data['ContenidoCurso']['id']  . ' ' . 
					$this->request->data['ContenidoCurso']['curso_id'] .' '.
					strval($this->request->data['ContenidoCurso']['fecha']). ' '.
					$this->request->data['ContenidoCurso']['detalle'];

				$aTraza = array(
					'MODIFICA',
					'MODIFICA EL PLAN DE EVALUACION ' .$sTraza
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index',$this->request->data['ContenidoCurso']['curso_id']));

			} else {

				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');

			}

		} else {

			$options = array('conditions' => array('ContenidoCurso.' . $this->ContenidoCurso->primaryKey => $id));
			$this->request->data = $this->ContenidoCurso->find('first', $options);
		}
		$aDocente = $this->aDocente;
		$aValores = $this->ContenidoCurso->Contenido->find('list',array(
			'conditions' => array('Contenido.curso_id' => $aTemp['ContenidoCurso']['curso_id'])
		));
		$nValores = array_search("P.E.R",$aValores,true);
		//$aCurso = $this->ContenidoCurso->Curso->getDatos($nCurso);		
		$this->set(compact('aCurso','aDocente','aValores','nValores'));
	}

	public function delete($id = null) {
		if (!$this->ContenidoCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		$aTemp = $this->ContenidoCurso->read('curso_id',$id);
		$aCurso = $this->ContenidoCurso->Curso->getDatos($aTemp['ContenidoCurso']['curso_id']);
		if ($this->ContenidoCurso->delete($id)) {
			$this->ContenidoCurso->EstudianteNota->deleteAll(array(
				'EstudianteNota.contenido_curso_id' => $id
			),false);
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index',$aCurso['Curso']['id']));
	}

	protected function isCursoAsignado($nCurso,$sCedula){
		return $this->ContenidoCurso->Curso->find('count',array(
			'conditions' => array(
				'Curso.id' => $nCurso,
				'Curso.docentes LIKE' => '%'.$sCedula.'%'
			),
			'recursive' => -1
		));
	}

	public function validaporcentaje(){
		$this->layout = "ajax";
		if($this->request->is("ajax")){
			/*
			$aResult = $this->ContenidoCurso->query("
				SELECT SUM(ponderacion) AS total FROM contenido_cursos ContenidoCurso
				WHERE ContenidoCurso.curso_id = " .$this->request->data['nCurso'] ."
				AND ContenidoCurso.docente_id = " .$this->request->data['nDocente']. "
				AND ContenidoCurso.contenido_id = " .$this->request->data['nProceso'] 
			);
			*/
			$aResult = $this->ContenidoCurso->find('all',array(
				'conditions' => array(
					'ContenidoCurso.curso_id' => $this->request->data['nCurso'],
					'ContenidoCurso.docente_id' => $this->request->data['nDocente'],
					'ContenidoCurso.ponderacion' => $this->request->data['nProceso']
				),
				'recursive' => -1,
				'fields' => array("SUM(ContenidoCurso.ponderacion) AS porcentaje")
			));
			if(!empty($aResult)){
				echo $aResult[0][0]['porcentaje'];
			}else{
				echo json_encode("vacio");
			}
		}
		$this->autoRender = false;
	}

	public function getnotascargadas()
	{
		if ($this->request->is('ajax')) {
			$nContenido = $this->request->data['nContenido'];
			$nCont = $this->ContenidoCurso->EstudianteNota->find('count',array(
				'conditions' => array(
					'EstudianteNota.contenido_curso_id' => $nContenido,
					'EstudianteNota.calificacion <>' => ''
				)
			));
			echo json_encode($nCont);
		}
		$this->autoRender = false;
	}

	public function ajaxdelete($id = null) {
		if (!$this->ContenidoCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTemp = $this->ContenidoCurso->read('curso_id',$id);
		$aCurso = $this->ContenidoCurso->Curso->getDatos($aTemp['ContenidoCurso']['curso_id']);
		if ($this->ContenidoCurso->delete($id)) {
			$this->ContenidoCurso->EstudianteNota->deleteAll(array(
				'EstudianteNota.contenido_curso_id' => $id
			),false);
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index',$aCurso['Curso']['id']));
	}

	public function nuevo($nCurso=null) {

		if ($this->request->is('post')) 
		{
			$aDatos = $this->request->data;
			$this->ContenidoCurso->create();
			$this->request->data['ContenidoCurso']['responsable'] = $this->Auth->user('username');

			if ($this->ContenidoCurso->save($this->request->data)) {

				$nId = $this->ContenidoCurso->id ;
				$sTraza = $nId  . ' ' . $this->request->data['ContenidoCurso']['curso_id'] .' '.
					strval($this->request->data['ContenidoCurso']['fecha']). ' '.
					$this->request->data['ContenidoCurso']['detalle'];

				$aTraza = array(
					'REGISTRA',
					'REGISTRA EL PLAN DE EVALUACION ' .$sTraza
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('controller' => 'notas',
					'action' => 'index','?' => array('cursoId' => $aDatos['ContenidoCurso']['curso_id'])));

			} else {

				//$aErrors = $this->ContenidoCurso->validationErrors;
				//$errors = $this->ContenidoCurso->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}

		$userId = $this->Session->read('UsuarioActivo');
		$aCurso = $this->Curso->getDatos($nCurso);
		
		$aValores = $this->ContenidoCurso->Contenido->find('list',array(
			'conditions' => array('Contenido.curso_id' => $nCurso)
		));
		$nValores = array_search("P.E.R",$aValores,true);
		$aCurso = $this->ContenidoCurso->Curso->getDatos($nCurso);		
		$this->set(compact('aCurso','aValores','nValores','userId'));
	}

	public function editar($id = null, $nCurso=null) 
	{
		if (!$this->ContenidoCurso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aTemp = $this->ContenidoCurso->read('curso_id',$id);
		$aCurso = $this->ContenidoCurso->Curso->getDatos($aTemp['ContenidoCurso']['curso_id']);

		if ($this->request->is(array('post', 'put'))) {

			if ($this->ContenidoCurso->save($this->request->data)) {
				
				$sTraza = $this->request->data['ContenidoCurso']['id']  . ' ' . 
					$this->request->data['ContenidoCurso']['curso_id'] .' '.
					strval($this->request->data['ContenidoCurso']['fecha']). ' '.
					$this->request->data['ContenidoCurso']['detalle'];

				$aTraza = array(
					'MODIFICA',
					'MODIFICA EL PLAN DE EVALUACION ' .$sTraza
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index',$this->request->data['ContenidoCurso']['curso_id']));

			} else {

				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');

			}

		} else {

			$options = array('conditions' => array('ContenidoCurso.' . $this->ContenidoCurso->primaryKey => $id));
			$this->request->data = $this->ContenidoCurso->find('first', $options);
		}
		$aDocente = $this->aDocente;
		$aValores = $this->ContenidoCurso->Contenido->find('list',array(
			'conditions' => array('Contenido.curso_id' => $aTemp['ContenidoCurso']['curso_id'])
		));
		$nValores = array_search("P.E.R",$aValores,true);
		//$aCurso = $this->ContenidoCurso->Curso->getDatos($nCurso);		
		$this->set(compact('aCurso','aDocente','aValores','nValores'));
	}

	public function eliminar() 
	{
		// 1. Configurar la respuesta como JSON
		$this->autoRender = false;
		$this->layout = false;
		
		$response = array('success' => false, 'message' => 'Solicitud inválida.');

		// 2. Verificar el método y la data
		if ($this->request->is('post') && isset($this->request->data['id'])) {
			$id = $this->request->data['id'];

			// 3. Eliminar el registro (CakePHP 2 por defecto requiere $id para delete)
			if ($this->ContenidoCurso->delete($id)) {
				$response['success'] = true;
				$response['message'] = 'Elemento eliminado.';
			} else {
				$response['message'] = 'No se pudo eliminar el elemento.';
			}
		}
		// 4. Devolver la respuesta como JSON
		echo json_encode($response);
	}


}
