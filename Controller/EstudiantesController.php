<?php

App::uses('AppController', 'Controller');

class EstudiantesController extends AppController {

	public $paginate = array('limit' => 20);

	public function beforeFilter() {
		parent::beforeFilter();
		$this->loadModel('Estado');
		$this->loadModel('Municipio');
		$this->loadModel('Parroquia');
	}

	public function isAuthorized($user){

		$aTraza = array(
			'INGRESA',
			'INGRESO AL MODULO ARCHIVOS A LA OPCION ESTUDIANTES'
		);		

		if( $user['rol_id'] <= 4 ){

			$this->createTraza($aTraza);
			return true;

		}elseif( $user['rol_id'] == 10) {

			if ( in_array( $this->action,array('consulta','listado','informacion') ) ) {
				$this->createTraza($aTraza);
				return true;
			}

		}else{

			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}		
		return parent::isAuthorized($user);
	}

	public function buscar(){}

	public function consulta(){}	

    public function lista(){
		
		$this->Prg->commonProcess('Estudiante', array('paramType' => 'querystring'));
		$this->Paginator->settings['conditions'] = $this->Estudiante->parseCriteria($this->Prg->parsedParams());
		$this->Paginator->settings['fields'] = array(
			'Estudiante.id','Estudiante.cedula','Estudiante.nombres',
			'Estudiante.apellidos','Estudiante.expediente'
		);
		$this->Paginator->settings['order'] = array('Estudiante.cedula' => 'ASC');
		if( empty( $this->Paginator->settings['conditions'] ) ) {
			$this->Flash->info('Utiliza los campos del formulario de para iniciar la busqueda');
			return $this->redirect(array('action' => 'index'));
		}
		$this->Estudiante->recursive = -1;
		$this->set('estudiantes', $this->Paginator->paginate());
        if( sizeof( $this->viewVars['estudiantes'] ) == 1 ) 
		{
			return $this->redirect(array(
				'controller' => 'datos',
				'action' => 'view',$this->viewVars['estudiantes'][0]['Estudiante']['id'])
			);
		}
    }

    public function listado(){
		
		$this->Prg->commonProcess('Estudiante', array('paramType' => 'querystring'));
		$this->Paginator->settings['conditions'] = $this->Estudiante->parseCriteria($this->Prg->parsedParams());
		$this->Paginator->settings['fields'] = array(
			'Estudiante.id','Estudiante.cedula','Estudiante.nombres',
			'Estudiante.apellidos','Estudiante.expediente'
		);
		$this->Paginator->settings['order'] = array('Estudiante.cedula' => 'ASC');
		if( empty( $this->Paginator->settings['conditions'] ) ) {
			$this->Flash->info('Utiliza los campos del formulario de para iniciar la busqueda');
			return $this->redirect(array('action' => 'index'));
		}
		$this->Estudiante->recursive = -1;
		$this->set('estudiantes', $this->Paginator->paginate());
        if( sizeof( $this->viewVars['estudiantes'] ) == 1 ) 
		{
			return $this->redirect(array(				
				'action' => 'informacion',$this->viewVars['estudiantes'][0]['Estudiante']['id'])
			);
		}
    }
	
	public function index() {

		$this->Estudiante->recursive = 0;
		$this->Prg->commonProcess('Estudiante', array('paramType' => 'querystring'));
		$this->Paginator->settings['conditions'] = $this->Estudiante->parseCriteria($this->Prg->parsedParams());
		$this->set('estudiantes', $this->Paginator->paginate());
	}
	
	public function view($id = null) {
		if (!$this->Estudiante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DEL DOCENTE ID No ' . $id
		);
		$this->createTraza($aTraza);

		$options = array(
			'conditions' => array(
				'Estudiante.' . $this->Estudiante->primaryKey => $id
			),
			'recursive' => 2
		);		
		$this->set('estudiante', $this->Estudiante->find('first', $options));
		$this->set('aGeneros',Configure::read('aGeneros'));		
	}

	public function add() {

		if ($this->request->is('post')) {
			if( empty($this->request['data']['EstudiantePrograma']['periodo_id']) ){
				$this->Flash->error('Falta el código del período de inicio.');				
			} else {
				$nSede = $this->request['data']['EstudiantePrograma']['sede_id'];
				$this->Estudiante->EstudiantePrograma->Periodo->recursive = -1;
				$nId = $this->request['data']['EstudiantePrograma']['periodo_id'];				
				$aPeriodo = $this->Estudiante->EstudiantePrograma->Periodo->read('lapso',$nId);
				$cLapso = $aPeriodo['Periodo']['lapso'];
				$cPeriodo = $this->eliminaceros( $cLapso );
				$nCont = $this->Estudiante->totalenperiodo($nId) + 1;
				$nRecord = $nSede.$nCont;
				$cExpediente = $cPeriodo .$nId. str_pad($nRecord, 6, "0", STR_PAD_LEFT);
				$this->request->data['Estudiante']['token'] = $this->tokenRegistro();
				$this->request->data['Estudiante']['periodo_id'] = $this->request->data['EstudiantePrograma']['periodo_id'];
				$this->request->data['Estudiante']['expediente'] = $cExpediente;
				$sTraza = implode($this->request->data['Estudiante']);
				$this->Estudiante->create();
				if ( $this->Estudiante->save( $this->request->data ) ) {
					$id = $this->Estudiante->id;
					$this->request->data['EstudiantePrograma']['estudiante_id'] = $id;
					$aTraza = array(
						'REGISTRA',
						'REGISTRA LA INFORMACION DEL ESTUDIANTE IDENTIFICADO CON EL No, DE CEDULA ' . 
						$this->request->data['Estudiante']['cedula'] .' '. $sTraza
					);
					$this->createTraza($aTraza);
					$this->Estudiante->EstudiantePrograma->create();
					if( $this->Estudiante->EstudiantePrograma->save( $this->request->data ) ){
						$sString = implode($this->request->data['EstudiantePrograma']);
						$aTraza = array(
							'REGISTRA',
							'ASIGNA EL P.N.F. AL ESTUDIANTE IDENTIFICADO CON EL No. DE CEDULA ' . 
							$this->request->data['Estudiante']['cedula'] .' '. $sString
						);
						$this->createTraza($aTraza);
					} else {
						$this->Flash->error("Error en la asignación del P.N.F. al estudiante");
					}					
					return $this->redirect( array('controller' => 'Reportes','action' => 'constanciainscripcion',$id));
					//$this->Flash->success("Los datos fueron grabados correctamente. Expediente No. $cExpediente");
					//return $this->redirect(array('action' => 'index'));
				} else {
					//$aErrors = $this->Estudiante->validationErrors;
					//$errors = $this->Estudiante->invalidFields();
					$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
				}				
			}
		}

		$this->set('aGeneros',Configure::read('aGeneros'));
		$usuarios = $this->Estudiante->Usuario->find('list');
		$estados = $this->Estado->find('list',array('condifions' => array('Estado.pais_id' => 1 ) ) );
		$municipios = $this->Municipio->find('list',array('conditions' => array('Municipio.id' => null ) ) );
		$parroquias = $this->Parroquia->find('list',array('conditions' => array('Parroquia.id' => null ) ) );
		$periodos = $this->Estudiante->Periodo->getActivos();
		$programas = $this->Estudiante->EstudiantePrograma->Programa->find('list',array(
			'conditions' => array(
				'Programa.activo' => 1
			),
			'recursive' => -1,
			'fields' => array('Programa.id','Programa.name'),
			'order' => array('Programa.id' => 'DESC')
		));
		$sedes = $this->Estudiante->EstudiantePrograma->Sede->find('list',array(
			'conditions' => array(
				'Sede.activa' => 1
			),
			'recursive' => -1,
			'fields' => array('Sede.id','Sede.name')
		));
		$this->set(compact('usuarios','estados','municipios','parroquias','periodos','programas','sedes'));
	}
	
	public function edit($id = null) {
		if (!$this->Estudiante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {

			if ($this->Estudiante->save($this->request->data)) {

				//$sTraza = implode($this->request->data);

				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DEL ESTUDIANTE IDENTIFICADO CON EL No, DE CEDULA ' . 
					$this->request->data['Estudiante']['cedula'] //.' '. $sTraza
				);

				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Estudiante->validationErrors;
				//$errors = $this->Estudiante->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('Estudiante.' . $this->Estudiante->primaryKey => $id));
			$this->request->data = $this->Estudiante->find('first', $options);
		}
		$this->set('aGeneros',Configure::read('aGeneros'));
		$usuarios = $this->Estudiante->Usuario->find('list',array(
			'conditions' => array(
				'Usuario.id' => $this->request->data['Estudiante']['usuario_id']
			)
		));
		$estados = $this->Estado->find('list',array(
			'conditions' => array(
				'Estado.pais_id' => 1
			)
		));
		$municipios = $this->Municipio->find('list',array(
			'conditions' => array(
				'Municipio.estado_id' => $this->request->data['Estudiante']['estado_id']
			)
		));
		$parroquias = $this->Parroquia->find('list',array(
			'conditions' => array(
				'Parroquia.municipio_id' => $this->request->data['Estudiante']['municipio_id']
			)
		));
		$periodos = $this->Estudiante->Periodo->find('list',array(
			'conditions' => array(
				'Periodo.activo' => 1
			),
			'recursive' => -1,
			'fields' => array('Periodo.id','Periodo.name'),
			'order' => array('Periodo.id' => 'DESC')
		));
		$programas = $this->Estudiante->EstudiantePrograma->Programa->find('list',array(
			'conditions' => array(
				'Programa.activo' => 1
			),
			//'recursive' => -1,
			'fields' => array('Programa.id','Programa.name'),
			'order' => array('Programa.id' => 'DESC')
		));
		$sedes = $this->Estudiante->EstudiantePrograma->Sede->find('list',array(
			'conditions' => array(
				'Sede.activa' => 1
			),
			'recursive' => -1,
			'fields' => array('Sede.id','Sede.name')
		));
		$this->set(compact('usuarios','estados','municipios','parroquias','periodos','programas','sedes'));
	}

	public function delete($id = null) {
		if (!$this->Estudiante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ( $this->Estudiante->delete($id) ) {
			$aTraza = array(
				'ELIMINA',
				'ELIMINA LA INFORMACION DEL DOCENTE IDENTIFICADO CON ID No. ' . $id
			);
			$this->createTraza($aTraza);
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function nuevotoken($id = null){
		if (!$this->Estudiante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ( $this->request->is(array('post','put') ) ) {
			if ( ! empty( $this->request->data['Estudiante']['email'] ) ) {
				$sToken = $this->tokenRegistro();
				$this->request->data['Estudiante']['token'] = $sToken;
				$this->Estudiante->id = $this->request->data['Estudiante']['id'];
				$this->Estudiante->saveField('token',$sToken);
				if ( $this->enviarToken($this->request->data['Estudiante']['email'],$sToken) ) {
					$this->Flash->success('La información fué enviada correctamente.');
					return $this->redirect(array('action' => 'view',$id));
				} else {
					$this->Flash->error('No se logro enviar la información. Intenta nuevamente');
					return false;
				}
			} else{ 
				$this->Flash->info('Se necesita una dirección de correo electrónico');
			}
		} else {
			$options = array('conditions' => array('Estudiante.' . $this->Estudiante->primaryKey => $id));
			$this->request->data = $this->Estudiante->find('first', $options);			
		}
		$this->set('estudiante',$this->Estudiante->getDatos($id,0));
	}

	public function calificarSituacion(){
		if ( $this->request->is( array('post', 'put') ) ) {
			$nIdEst = $this->request->data['ProgramasEstudiante']['estudiante'];
			$nIdPro = $this->request->data['ProgramasEstudiante']['programa'];
			$this->Estudiante->ProgramasEstudiante->id = $this->request->data['ProgramasEstudiante']['id'];
			$aRow['ProgramasEstudiante'] = array(
				'periodo_id'   => $this->request->data['ProgramasEstudiante']['periodo_id'],
				'seccion'      => $this->request->data['ProgramasEstudiante']['seccion'],
				'calificacion' => $this->request->data['ProgramasEstudiante']['calificacion'],
				'responsable'  => $this->request->data['ProgramasEstudiante']['reponsable']
			);
			if ( $this->Estudiante->ProgramasEstudiante->save( $aRow ) ) {				

				$this->Flash->success(__('Registro de Calificación Exitoso.'));
				return $this->redirect(array('action' => 'rendimiento',$nIdEst,$nIdPro));

			} else {

				$this->Flash->error(__('No se pudo completar la operación. Inténtalo de nuevo.'));
			}

		} 

	}

	public function informacion($id = null) {
		if (!$this->Estudiante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DEL ESTUDIANTE ID No ' . $id
		);
		$this->createTraza($aTraza);

		$options = array(
			'conditions' => array(
				'Estudiante.' . $this->Estudiante->primaryKey => $id
			),
			'recursive' => 2
		);		
		$this->set('estudiante', $this->Estudiante->find('first', $options));
		$this->set('aGeneros',Configure::read('aGeneros'));		
	}	
}
