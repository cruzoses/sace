<?php
App::uses('AppController', 'Controller');

class ContenidosController extends AppController {

	public $paginate = array('limit' => 20);
	protected $aDocente;

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('Auth.User') ){
			$this->layout = 'admin';
		}
		if( $this->Session->check('UsuarioActivo.Docente')){
			$this->aDocente = $this->Session->read('UsuarioActivo.Docente.0');
		}
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 2  || $user['rol_id'] == 5 || $user['rol_id'] == 6){
				return true;
		}else{
			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}		
		return parent::isAuthorized($user);
	}

	public function index($nCurso = null) {
		if(null == $nCurso){
			return $this->redirect(Router::url('/'));
		}
		$aEscala = Configure::read('aEscala');
		$aCurso = $this->Contenido->Curso->getDatos($nCurso);
		$aDocente = $this->Session->read('UsuarioActivo.Docente.0');
		$aOptions = array('conditions' => array('Contenido.curso_id' => $nCurso));
		$this->set(compact('aCurso','aEscala','aDocente'));
		$this->Paginator->settings = $aOptions;
		$this->Contenido->recursive = 0;
		$this->set('contenidos', $this->Paginator->paginate());
		$this->Session->write('CursoActual',$aCurso['Curso']['id']);
	}

	public function view($id = null) {
		if (!$this->Contenido->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->Contenido->recursive = 2;
		$options = array('conditions' => array('Contenido.' . $this->Contenido->primaryKey => $id));
		$this->set('contenido', $this->Contenido->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$aDatos = $this->request->data;
			if( $this->validaIndicadores($aDatos)){
				$this->Contenido->create();			
				if ($this->Contenido->save($this->request->data)) {
					$this->Flash->success('Los datos fueron grabados correctamente.');
					return $this->redirect(array('action' => 'index',$this->Session->read('CursoActual')));
				} else {
					$aErrors = $this->Contenido->validationErrors;
					$errors = $this->Contenido->invalidFields();
					$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
				}
			}
		}
		$nCurso = $this->Session->read('CursoActual');
		$aDocente = $this->Session->read('UsuarioActivo.Docente.0');
		$aProcesos = Configure::read('aTrimestres');
		$this->set(compact('aProcesos','nCurso','aDocente'));
	}

	public function edit($id = null) 
	{
		if (!$this->Contenido->exists($id)) 
		{
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) 
		{
			$aDatos = $this->request->data;

			if ($this->Contenido->save($this->request->data)) 
			{
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index', $this->Session->read('CursoActual')));
			} else {
				$aErrors = $this->Contenido->validationErrors;
				$errors = $this->Contenido->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {
			$options = array('conditions' => array('Contenido.' . $this->Contenido->primaryKey => $id));
			$this->request->data = $this->Contenido->find('first', $options);
		}
		$nCurso = $this->Session->read('CursoActual');
		$aProcesos = Configure::read('aTrimestres');
		$aDocente = $this->Session->read('UsuarioActivo.Docente.0');
		$this->set(compact('aProcesos','nCurso','aDocente'));
	}

	public function delete($id = null) {
		if (!$this->Contenido->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$nContenidos = $this->Contenido->ContenidoCurso->find('count',array(
			'conditions' => array('ContenidoCurso.contenido_id' => $id)
		));
		if ($nContenidos > 0) {
			$this->Flash->error('El registro no se pudo borrar. Tiene plan de evaluación vinculado.');
			return $this->redirect(array('action' => 'index', $this->Session->read('CursoActual')));
		}
		$aSession = $this->Session->read();
		$aInfo = $this->Session->read('UsuarioActivo.Docente');
		$nDocente = $aInfo[0]['id'];
		$this->request->allowMethod('post', 'delete');
		if ($this->Contenido->delete($id)) {
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index', $this->Session->read('CursoActual')));
		#return $this->redirect(array('controller' => 'Docentes', 'action' => 'cursosasignados',$nDocente));
	}	

	public function validaIndicadores( $aDatos = array()){

		if( is_array($aDatos) ) {

			$nTotal = $this->Contenido->find('count',array(
				'conditions' => array(
					'Contenido.curso_id'   => $aDatos['Contenido']['curso_id'],
					'Contenido.ponderacion' => $aDatos['Contenido']['ponderacion'],
					'Contenido.nombre LIKE' => '%'.$aDatos['Contenido']['nombre'].'%',
				)
			));

			if ($nTotal > 1) {
				$this->Flash->error('Proceso ya definido');
				return false;
			}

			$nTotal = $this->Contenido->find('count',array(
				'conditions' => array(
					'Contenido.curso_id'   => $aDatos['Contenido']['curso_id'],
					'Contenido.ponderacion' => $aDatos['Contenido']['ponderacion']
				)
			));

			if ( $aDatos['Contenido']['tipo'] == "T" && $aDatos['Contenido']['ponderacion'] == 30 ) {

				if($nTotal == 2){
					$this->Flash->error('Solo puede definir 2 procesos de 30 % C/U');
					return false;
				}

			} elseif( $aDatos['Contenido']['tipo'] == "T" && $aDatos['Contenido']['ponderacion'] == 40 ) {

				if($nTotal + 1 == 2){
					$this->Flash->error('Solo puede definir 1 proceso de 40 % C/U');
					return false;
				}
			} elseif( $aDatos['Contenido']['tipo'] == "T" && $aDatos['Contenido']['ponderacion'] == 100) {

				//$this->Flash->error('El proceso no puede superar el 40 %');
				return true;

			} elseif( $aDatos['Contenido']['tipo'] == "C" && $aDatos['Contenido']['ponderacion'] < 100 ) {

				$this->Flash->error('El proceso debe ser al 100 %');
				return false;
			}

			/*$aResult = $this->Contenido->find('all',array(
				'conditions' => array(
					'Contenido.curso_id' => $aDatos['Contenido']['curso_id'],
					'Contenido.nombre LIKE' => '%'.$aDatos['Contenido']['nombre'].'%',
				),
				'fields' => array('Contenido.nombre','SUM(Contenido.ponderacion)')
			));*/
			
		}
		return true;
	}

	public function copiarindicadores(){
		if ( null === $this->Session->read('aCursoActual.curso')) {
			$this->Flash->info('Su solicitud no puede ser procesada');
			return $this->redirect(array('controller' => 'pages', 'action' => 'display'));
		}
		$nCurso = $this->Session->read('aCursoActual.curso');
		$aEscala = Configure::read('aEscala');
		$aDocente = $this->Session->read('UsuarioActivo.Docente.0');
		$aCurso = $this->Contenido->Curso->getDatos($nCurso);
		$aIndicadores = $this->Contenido->find('all',array(
			'conditions' => array('Contenido.curso_id' => $nCurso),
			'recursive' => -1
		));
		$this->set(compact('aCurso','aEscala','aDocente','aIndicadores'));
	}

	public function nuevo($nCurso = null) 
	{
		if ($this->request->is('post')) 
		{
			$aDatos = $this->request->data;
			$this->Contenido->create();			
			if ($this->Contenido->save($this->request->data)) 
			{

				$sTraza = implode(" ",$this->request->data['Contenido']);
				$aTraza = array(
					'REGISTRA',
					'REGISTRA INDICADOR DEL CURSO ' . $sTraza
				);

				if ($this->request->is('ajax')) 
				{
                    $this->autoRender = false;
                    return json_encode(array(
                        'success' => true, 
                        'redirect' => Router::url(array('controller' => 'notas', 'action' => 'index', '?' => array('cursoId' => $aDatos['Contenido']['curso_id'])))
                    ));
                }

				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('controller' => 'notas','action' => 'index', '?' => array('cursoId' => $aDatos['Contenido']['curso_id'])));

			} else {

				// Error de validación del Modelo ($this->Contenido->save falló)
                if ($this->request->is('ajax')) 
				{
                    // Forzamos a CakePHP a que renderice SÓLO la vista del formulario (sin el layout general)
                    $this->layout = 'ajax'; 
                    // No redirigimos. Al terminar la función, Cake renderizará la vista 'nuevo.ctp'
                    // con los errores inyectados en los inputs.
                } else {
                    $this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
                }
				//$aErrors = $this->Contenido->validationErrors;
				//$errors = $this->Contenido->invalidFields();
				//$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$userId = $this->Session->read('UsuarioActivo');
		$aCurso = $this->Contenido->Curso->getDatos($nCurso);
		$aProcesos = Configure::read('aTrimestres');
		$this->set(compact('aProcesos','nCurso','aCurso','userId'));
	}

	public function editar($id = null, $nCurso = null) 
	{
		if (!$this->Contenido->exists($id)) 
		{
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aCurso = $this->Contenido->Curso->getDatos($nCurso);
		$userId = $this->Session->read('UsuarioActivo');

		if ($this->request->is(array('post', 'put'))) 
		{			
			$aDatos = $this->request->data;
		
			if ($this->Contenido->save($this->request->data)) 
			{
				$sTraza = implode(" ",$this->request->data['Contenido']);
				$aTraza = array(
					'MODIFICA',
					'MODIFICA INDICADOR DEL CURSO ' . $sTraza
				);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('controller' => 'notas','action' => 'index', '?' => array('cursoId' => $aDatos['Contenido']['curso_id'])));
			} else {
				//$aErrors = $this->Contenido->validationErrors;
				//$errors = $this->Contenido->invalidFields();
				//$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		
		} else {
			$options = array('conditions' => array('Contenido.' . $this->Contenido->primaryKey => $id));
			$this->request->data = $this->Contenido->find('first', $options);			
		}		
		$aProcesos = Configure::read('aTrimestres');
		$this->set(compact('aProcesos','nCurso','aCurso','userId'));
	}

	public function eliminar($id = null, $nCurso = null) 
	{
		if (!$this->Contenido->exists($id)) 
		{
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		
		$nContenidos = $this->Contenido->ContenidoCurso->find('count',array(
			'conditions' => array('ContenidoCurso.contenido_id' => $id)
		));

		if ($nContenidos > 0) 
		{
			$this->Flash->error('El registro no se pudo borrar. Tiene plan de evaluación vinculado.');
			return $this->redirect(array('controller' => 'notas','action' => 'index', '?' => array('cursoId' => $nCurso)));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->Contenido->delete($id)) 
		{
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		
		return $this->redirect(array('controller' => 'notas','action' => 'index', '?' => array('cursoId' => $nCurso)));

	}
}