<?php

App::uses('AppController', 'Controller');

class DocentesController extends AppController {

	public $aDocente;

	public $paginate = array(
		'Curso' => array('limit' => 20),
		'Docente' => array('limit' => 20),
		'EstudianteCurso' => array('limit' => 20),
		'ContenidoCurso' => array('limit' => 20)
	);

	public $uses = array(
		'Docente','Curso','ContenidoCurso','Estudiante','EstudianteCurso','EstudianteNota','AsignaturaPrograma'
	);

	public function beforeFilter() {
		parent::beforeFilter();
		if( $this->Session->check('UsuarioActivo.Docente')){
			$this->aDocente['Docente'] = $this->Session->read('UsuarioActivo.Docente.0');
		}
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 4 ){

			$aTraza = array(
				'INGRESA',
				'INGRESO AL MODULO ARCHIVOS A LA OPCION DOCENTES' 
			);			
			$this->createTraza($aTraza);
			return true;

		} elseif( $user['rol_id'] == 5 || $user['rol_id'] == 6) {

			$aLista = array('cursosasignados','listadeclase','contenido','actadenotas','carganotas');

			if( in_array( $this->action, $aLista ) ){
				return true;
			}

		} elseif( $user['rol_id'] == 8) {

			$aLista = array('index','add','edit','view','nuevotoken');

			if( in_array( $this->action, $aLista ) ){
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

	public function buscar(){
	}

	public function index() {		
		$this->Docente->recursive = 0;
		$this->Prg->commonProcess('Docente', array('paramType' => 'querystring'));
		$this->Paginator->settings['conditions'] = $this->Docente->parseCriteria($this->Prg->parsedParams());
		$this->set('docentes', $this->Paginator->paginate());
	}

	public function view($id = null) {
		if (!$this->Docente->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DEL DOCENTE ID No ' . $id
		);
		$this->createTraza($aTraza);
		$options = array('conditions' => array('Docente.' . $this->Docente->primaryKey => $id));
		$docente = $this->Docente->find('first',$options);
		$aCursos = $this->Docente->Curso->find('all',array(
			'conditions' => array('Curso.docente_id' => $id)
			#'conditions' => array('Curso.docentes LIKE' => '%'.$docente['Docente']['cedula'].'%')
		));
		$this->set(compact('docente','aCursos'));
		//$this->set('docente', $this->Docente->find('first', $options));
	}

	public function add() {
		if ($this->request->is('post')) {
			$this->request->data['Docente']['token'] = $this->tokenRegistro();
			$this->Docente->create();
			if ($this->Docente->save($this->request->data)) {
				$aTraza = array(
					'REGISTRA',
					'REGISTRA LA INFORMACION DEL DOCENTE IDENTIFICADO CON EL No, DE CEDULA ' . 
					$this->request->data['Docente']['cedula']
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->Docente->validationErrors;
				//$errors = $this->Docente->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}
		$this->set('aGeneros',Configure::read('aGeneros'));
	}

	public function edit($id = null) {
		if (!$this->Docente->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Docente->save($this->request->data)) {
				$aTraza = array(
					'MODIFICA',
					'MODIFICA LA INFORMACION DEL DOCENTE IDENTIFICADO CON EL No, DE CEDULA ' . 
					$this->request->data['Docente']['cedula']
				);
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->Docente->validationErrors;
				//$errors = $this->Docente->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		} else {
			$options = array('conditions' => array('Docente.' . $this->Docente->primaryKey => $id));
			$this->request->data = $this->Docente->find('first', $options);
		}
		$this->set('aGeneros',Configure::read('aGeneros'));
	}

	public function delete($id = null) {
		if (!$this->Docente->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Docente->delete($id)) {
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
		if (!$this->Docente->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ( $this->request->is(array('post','put') ) ) {
			if ( ! empty( $this->request->data['Docente']['email'] ) ) {
				$sToken = $this->tokenRegistro();
				$this->request->data['Docente']['token'] = $sToken;
				$this->Docente->id = $this->request->data['Docente']['id'];
				$this->Docente->saveField('token',$sToken);
				if ( $this->enviarToken($this->request->data['Docente']['email'],$sToken) ) {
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
			$options = array('conditions' => array('Docente.' . $this->Docente->primaryKey => $id));
			$this->request->data = $this->Docente->find('first', $options);			
		}
		$this->set('docente',$this->Docente->getDatos($id,0));
	}

	public function cursosasignados($id=null,$nPeriodo=null){

		if( null != $id ){
			$aDocente = $this->Docente->getDatos($id,0);
			$this->aDocente = $aDocente;

		}else{

			$aDocente = $this->aDocente; 
		}

		$aInfo = $this->Session->read('UsuarioActivo');

		if (count( $aInfo['Docente'] ) > 0 && $aInfo['Docente'][0]['id'] !== $aDocente['Docente']['id'] ) {
			$this->Flash->info('Su solicitud no puede ser procesada');
			return $this->redirect( Router::url('/'));
		}

		if (null == $aDocente['Docente']) {			
			$this->Flash->info('Comuniquese con la dirección de control de esudio');
			return $this->redirect(Router::url('/'));
		}
		$aOptions = array();
		$aListaCursos = $this->Docente->getCursosAsignados($aDocente['Docente']['cedula']);
		//pr($aListaCursos); exit();
		if( count($aListaCursos) > 0 && $nPeriodo == null){
			$nPeriodo = $aListaCursos[0]['Curso']['periodo_id'];
		}		
		$aOptions['conditions'] = array(							
			'Curso.docentes LIKE' => '%'.$aDocente['Docente']['cedula'].'%',
			'Curso.activo' => 1 
		);				
		$aOptions['order'] = array('Curso.periodo_id' => 'DESC');
		if ($nPeriodo != null) {
			$aOptions['conditions']['Curso.periodo_id'] = $nPeriodo;
		}
		$aCursos = $this->Curso->find('all',$aOptions);	
		//pr($aCursos); exit();

		$aCursosPostgrado = $this->Docente->getCursosPostgrado($id);
		if( count($aCursos) == 0 && count($aCursosPostgrado) == 0){
			$this->Flash->info('No tiene cursos asignados');
			return $this->redirect(Router::url('/'));
		}
		$lValido = $this->aDocente['Docente']['usuario_id'] == $this->Auth->user('id');
		if ($this->Session->check('aCursoActual')) {
			$this->Session->delete('aCursoActual');
		}
		$this->set(compact('aCursos','aDocente','lValido','aCursosPostgrado','aListaCursos'));
	}

	public function listadeclase($id=null,$nIdCurso=null){		
		if (!$this->Docente->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if ( count( $this->aDocente ) == 1 ){
			$aDocente = $this->Docente->getDatos($id,0);
			$this->aDocente = $aDocente;
		} else {
			$aDocente = $this->aDocente;
		}

		$aCurso = $this->Curso->getDatos($nIdCurso);

		if( $this->isCursoAsignado($nIdCurso,$aDocente['Docente']['cedula']) == 0 ){
			$this->Flash->info('El curso está asignado a otro docente');
			return $this->redirect(array('action' => 'cursosasignados'));
		}

		$aEstudiantes = $this->EstudianteCurso->find('all',array(
			'conditions' => array(
				'EstudianteCurso.curso_id' => $nIdCurso
			),
			'order' => array('Estudiante.apellidos','Estudiante.nombres')
		));

		if(empty($aEstudiantes)){
			$this->Flash->info('El curso no tiene participantes registrados');
			return $this->redirect(array('action' => 'cursosasignados',$id));			
		}
		$nCurso = $aCurso['Curso']['id'];
		$nDocente = $aDocente['Docente']['id'];
		$aParam = array($this->request->params['pass']['0'],$this->request->params['pass']['1']);		
		$this->Session->write('aCursoActual',array(
			'docente' => $aParam[0],'curso' => $aParam[1], 'periodo' => $aCurso['Curso']['periodo_id'])
		);
		$lValido = $this->aDocente['Docente']['usuario_id'] == $this->Auth->user('id');
		$this->set(compact('aCurso','aDocente','aEstudiantes','lValido','aParam','nCurso','nDocente'));
	}

	public function currentactadenotas($nCurso=null,$nId=null)
	{
		$aNotas = array();
		$aTitle = array();

		if ( count( $this->aDocente ) == 1 )
		{
			$aDocente = $this->Docente->getDatos($nId,0);
			$this->aDocente = $aDocente;
		} else {
			$aDocente = $this->aDocente;
		}

		$nDocente = $this->aDocente['Docente']['id'];

		if( $this->EstudianteCurso->getTotalParticipantes($nCurso) == 0)
		{
			$this->Flash->info('No hay participantes registrados');
			return $this->redirect(array('action' => 'cursosasignados',$nId));
		}

		$aContenidos  = $this->ContenidoCurso->getContenidos($nCurso,$nDocente);

		if ( count($aContenidos) == 0) 
		{
			$this->Flash->info("No tiene plan de evaluación definido");
			return $this->redirect(array('action' => 'cursosasignados',$nId));
		}
		

		$nCurso = $this->Session->read('aCursoActual.curso');

		if ( null != $nCurso )
		{
			$aReturn = array('controller' => 'docentes','action' => 'listadeclase',$nDocente,$nCurso);
		}else{
			$aReturn = array('controller' => 'docentes','action' => 'cursosasignados',$nDocente);
		}

		if ( ! $this->verifcaParticipantes($nCurso,$nId) )
		{
			return $this->redirect(array('action' => 'cursosasignados',$nId));
		}

		$aParticipantes = $this->EstudianteNota->find('all',array(
			'conditions' => array(
				'EstudianteNota.curso_id' => $nCurso,
				'EstudianteNota.docente_id' => $nId
			),
			//'recursive' => -1
			'order' => array('Estudiante.apellidos','Estudiante.nombres')
		));
		
		$aEstudiantes = $this->EstudianteCurso->getParticipantes($nCurso);
		//$aEvaluaciones = $this->EstudianteNota->getResultados($nCurso);
		$aEvaluaciones = $this->EstudianteNota->getNotasCargadas($nCurso,$nId);

		$nIdx = 0;
		foreach ($aContenidos as $key ) {
			$aTitle[$nIdx]['titulo'] = $key['ContenidoCurso']['ponderacion'];
			$aTitle[$nIdx]['detalle'] = $key['ContenidoCurso']['detalle'];
			$aTitle[$nIdx]['calificacion'] = '';
			$aTitle[$nIdx]['evaluar'] = $key['ContenidoCurso']['id'];
			$aTitle[$nIdx]['definitiva'] = "Def.";
			$aTitle[$nIdx]['responsable'] = "Responsable";
			$aTitle[$nIdx]['escala'] = $key['ContenidoCurso']['escala'];
			$nIdx++;
		}

		$nIdx = 0;
		$nCol = count($aContenidos);
		foreach ($aEstudiantes as $key )
		{
			$aNotas['Estudiante'][$nIdx]['id']         = $key['Estudiante']['id'];
			$aNotas['Estudiante'][$nIdx]['expediente'] = $key['Estudiante']['expediente'];
			$aNotas['Estudiante'][$nIdx]['cedula']     = $key['Estudiante']['cedula'];
			$aNotas['Estudiante'][$nIdx]['nombres']    = $key['Estudiante']['nombres'];
			$aNotas['Estudiante'][$nIdx]['apellidos']  = $key['Estudiante']['apellidos'];
			$aNotas['Estudiante'][$nIdx]['name']       = $key['Estudiante']['name'];
			$aNotas['Estudiante'][$nIdx]['pre'] = '';
			$aNotas['Estudiante'][$nIdx]['rec'] = '';
			$aNotas['Estudiante'][$nIdx]['def'] = '';
			$aNotas['Estudiante'][$nIdx]['responsable'] = '';
			// Leo las evaluaciones
			$aTemp = $this->EstudianteNota->getEvaluaciones($nCurso, $key['Estudiante']['id']);				
			$aNotas['Estudiante'][$nIdx]['evaluaciones'] = $aTemp;
			$nIdx++;
		}

		$aParam = array($this->request->params['pass']['0'],$this->request->params['pass']['1']);
		$lValido = $this->aDocente['Docente']['usuario_id'] == $this->Auth->user('id');
		$aTemp   = $this->Curso->getDatos($nCurso);
		$aNotaAprobatoria = $this->AsignaturaPrograma->getNotaMinima($aTemp['Programa']['id'],$aTemp['Asignatura']['id']);
		$aCurso = array_merge($aTemp,$aNotaAprobatoria);
		$this->set(compact('aEstudiantes','aContenidos','aNotas','aTitle','aDocente','aCurso','lValido','aParam'));

	}

	public function actadenotas($nCurso=null,$nId=null)
	{
		$aNotas = array();
		$aTitle = array();

		if ( count( $this->aDocente ) == 1 )
		{
			$aDocente = $this->Docente->getDatos($nId,0);
			$this->aDocente = $aDocente;
		} else {
			$aDocente = $this->aDocente;
		}

		$nDocente = $this->aDocente['Docente']['id'];

		if( $this->EstudianteCurso->getTotalParticipantes($nCurso) == 0)
		{
			$this->Flash->info('No hay participantes registrados');
			return $this->redirect(array('action' => 'cursosasignados',$nId));
		}

		$nCols = $this->ContenidoCurso->getTotalContenidoCurso($nCurso,$nDocente);
		$aContenidos  = $this->ContenidoCurso->getContenidos($nCurso,$nDocente);
		
		if ( count($aContenidos) == 0) 
		{
			$this->Flash->info("No tiene plan de evaluación definido");
			return $this->redirect(array('action' => 'cursosasignados',$nId));
		}
		
		$nCurso = $this->Session->read('aCursoActual.curso');

		if ( null != $nCurso )
		{
			$aReturn = array('controller' => 'docentes','action' => 'listadeclase',$nDocente,$nCurso);
		}else{
			$aReturn = array('controller' => 'docentes','action' => 'cursosasignados',$nDocente);
		}

		$aCurso = $this->Curso->getDatos($nCurso);
        $aMateria = $this->AsignaturaPrograma->getNotaMinima($aCurso['Programa']['id'],$aCurso['Asignatura']['id']);

        if ($aMateria['AsignaturaPrograma']['nota_minima'] != "")
        {
            $sRequisito = $aMateria['AsignaturaPrograma']['nota_minima'];
        }else{
            $sRequisito = $aCurso['Programa']['nota_minima'];
        }
        $nTipoNota = $aCurso['Asignatura']['tipo_nota'];

		$nTotalEnCurso = $this->EstudianteCurso->getTotalParticipantes($nCurso);
		$nTotalEnNotas = $this->EstudianteNota->getTotalNotasCargadas($nCurso,$nDocente);

		if( ($nTotalEnCurso * $nCols) != $nTotalEnNotas ) 
		{
			if ( ! $this->verifcaParticipantes($nCurso,$nId) )
			{
				return $this->redirect(array('action' => 'cursosasignados',$nId));
			}
		}

        $aInscritos = $this->EstudianteNota->find('all',array(
            'fields' => array('EstudianteNota.estudiante_id'),
            'conditions' => array(
                'EstudianteNota.curso_id' => $nCurso,
                'EstudianteNota.docente_id' => $nDocente,
            ),
            'recursive' => -1,
            'order' => array('EstudianteNota.estudiante_id'),
            'group' => array('EstudianteNota.estudiante_id'),            
        ));

        foreach ($aInscritos as $key ) 
        {
            $aResult[] = $key['EstudianteNota']['estudiante_id'];
        }

        $aParticipantes = $this->Estudiante->find('all',array(
            'fields' => array('Estudiante.id','Estudiante.cedula','Estudiante.apellidos','Estudiante.nombres'),
            'conditions' => array('Estudiante.id' => $aResult),
            'recursive' => -1,
            'order' => array('Estudiante.apellidos','Estudiante.nombres')
        ));

        $nTotal = count($aParticipantes);		
        for ($i=0; $i < $nTotal; $i++) 
        { 
            $aNotas = $this->EstudianteNota->find('all',array(
                'conditions' => array(
                    'EstudianteNota.curso_id' => $nCurso,
                    'EstudianteNota.docente_id' => $nDocente,
                    'EstudianteNota.estudiante_id' => $aParticipantes[$i]['Estudiante']['id']
                ),
                'recursive' => -1,
                'order' => array('EstudianteNota.contenido_curso_id' => 'ASC')
            ));
            $aParticipantes[$i]['Nota'] = $aNotas;
        }

		$aParam = array(
			$this->request->params['pass']['0'],
			$this->request->params['pass']['1']
		);

		$lValido = $this->aDocente['Docente']['usuario_id'] == $this->Auth->user('id');

		$this->set(compact('aParticipantes','aContenidos','nCols','aDocente','aCurso','nDocente','nCurso','sRequisito','nTipoNota'));
		//$this->set(compact('aEstudiantes','aContenidos','aNotas','aTitle','aDocente','aCurso','lValido','aParam'));

	}

	public function carganotas($nCurso = null, $nDocente = null, $nContenido = null, $nParam = null){
		if( $this->request->is('post') ){
			$lRetVal = true;
			$nTotal = count($this->request->data['EstudianteNota']['id']);
			for ($i=1; $i <= $nTotal ; $i++) { 
				$nId = $this->request->data['EstudianteNota']['id'][$i];
				$sNota = $this->request->data['EstudianteNota']['calificacion'][$i];
				$this->EstudianteNota->id = $nId;
				$aDatos['EstudianteNota']['curso_id'] = $this->request->data['EstudianteNota']['curso_id'][$i];
				$aDatos['EstudianteNota']['contenido_curso_id'] = $this->request->data['EstudianteNota']['contenido_curso_id'][$i];
				$aDatos['EstudianteNota']['estudiante_id'] = $this->request->data['EstudianteNota']['estudiante_id'][$i];				
				if( !empty( $this->request->data['EstudianteNota']['calificacion'][$i])){
					$aDatos['EstudianteNota']['calificacion'] = $this->request->data['EstudianteNota']['calificacion'][$i];
					$aDatos['EstudianteNota']['responsable'] = $this->Auth->user('username');
				}else{
					$aDatos['EstudianteNota']['calificacion'] = null;
					$aDatos['EstudianteNota']['responsable'] = null;
				}				
				if( ! $this->EstudianteNota->save($aDatos) ){
					$lRetVal = false;
					break;
				};
			}
			if($lRetVal){
				$this->Flash->success('Notas grabadas correctamente');
				return $this->redirect(array('action' => 'actadenotas',$nCurso,$this->aDocente['Docente']['id']));
			}else{
				$aErrors = $this->EstudianteNota->validationErrors;
				$this->Flash->error('Error al grabar notas');
			}
		}
		$aNotas = $this->EstudianteNota->find('all',array(
			'conditions' => array(
				'EstudianteNota.curso_id' => $nCurso,
				'EstudianteNota.docente_id' => $nDocente,
				'EstudianteNota.contenido_curso_id' => $nContenido,
			),
			'order' => array('Estudiante.apellidos','Estudiante.nombres')
		));		
		$aDocente = $this->aDocente;
		$aCurso = $this->Curso->getDatos($nCurso);
		$nDecimal = 0;
		$nCalifica = intval($aCurso['Asignatura']['tipo_nota']);
		$nValue = $nParam; //$this->request->params['pass']['2'];
		$aDetalle = $this->ContenidoCurso->getDetalleEvaluacion($nContenido);
		$aParam = array($nCurso,$nDocente,$nContenido,$nParam);
		$this->set(compact('aCurso','aDocente','aNotas','nValue','aDetalle','nCalifica','aParam','nDecimal','nDocente'));
	}	

	public function currentcarganotas($nCurso = null, $nContenido = null, $nParam = null){
		if( $this->request->is('post') ){
			$lRetVal = true;
			$nTotal = count($this->request->data['EstudianteNota']['id']);
			for ($i=1; $i <= $nTotal ; $i++) { 
				$nId = $this->request->data['EstudianteNota']['id'][$i];
				$sNota = $this->request->data['EstudianteNota']['calificacion'][$i];
				$this->EstudianteNota->id = $nId;
				$aDatos['EstudianteNota']['curso_id'] = $this->request->data['EstudianteNota']['curso_id'][$i];
				$aDatos['EstudianteNota']['contenido_curso_id'] = $this->request->data['EstudianteNota']['contenido_curso_id'][$i];
				$aDatos['EstudianteNota']['estudiante_id'] = $this->request->data['EstudianteNota']['estudiante_id'][$i];				
				if( !empty( $this->request->data['EstudianteNota']['calificacion'][$i])){
					$aDatos['EstudianteNota']['calificacion'] = $this->request->data['EstudianteNota']['calificacion'][$i];
					$aDatos['EstudianteNota']['responsable'] = $this->Auth->user('username');
				}else{
					$aDatos['EstudianteNota']['calificacion'] = null;
					$aDatos['EstudianteNota']['responsable'] = null;
				}				
				if( ! $this->EstudianteNota->save($aDatos) ){
					$lRetVal = false;
					break;
				};
			}
			if($lRetVal){
				$this->Flash->success('Notas grabadas correctamente');
				return $this->redirect(array('action' => 'actadenotas',$nCurso,$this->aDocente['Docente']['id']));
			}else{
				$aErrors = $this->EstudianteNota->validationErrors;
				$this->Flash->error('Error al grabar notas');
			}
		}
		$aNotas = $this->EstudianteNota->find('all',array(
			'conditions' => array(
				'EstudianteNota.contenido_curso_id' => $nContenido,
			),
			'order' => array('Estudiante.apellidos','Estudiante.nombres')
		));		
		$aDocente = $this->aDocente;
		$aCurso = $this->Curso->getDatos($nCurso);
		$nDecimal = 0;
		$nCalifica = intval($aCurso['Asignatura']['tipo_nota']);
		$nValue = $this->request->params['pass']['2'];
		$aDetalle = $this->ContenidoCurso->getDetalleEvaluacion($this->request->params['pass']['1']);
		$aParam = array($nCurso,$nContenido,$nParam);
		$this->set(compact('aCurso','aDocente','aNotas','nValue','aDetalle','nCalifica','aParam','nDecimal'));
	}

	public function contenido($id=null){

		if (!$this->Curso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aDocente = $this->aDocente;
		$aCurso   = $this->Curso->getDatos($id);

		if( $this->isCursoAsignado($id,$aDocente['cedula']) == 0 ){
			$this->Flash->info('El curso está asignado a otro docente');
			return $this->redirect(array('action' => 'cursosasignados',$aDocente['id']));
		}

		$aContenidos = $this->ContenidoCurso->find('all',array(
			'conditions' => array(
				'ContenidoCurso.curso_id' => $id,
				'ContenidoCurso.docente_id' => $aDocente['id']
			)
		));

		$this->set(compact('aCurso','aDocente'));
		$this->set('aContenidos',$this->Paginator->paginate('ContenidoCurso'));
	}

	protected function isCursoAsignado($nCurso,$sCedula){
		return $this->Curso->find('count',array(
			'conditions' => array(
				'Curso.id' => $nCurso,
				'Curso.docentes LIKE' => '%'.$sCedula.'%'
			),
			'recursive' => -1
		));
	}

	protected function verifcaParticipantes($nCurso=null, $nDocente=null)
	{
		$lRetVal = true;
		try {
			$this->EstudianteNota->query("
				INSERT INTO estudiante_notas(curso_id,estudiante_id,docente_id,contenido_curso_id,created,modified)
				SELECT EC.curso_id, EC.estudiante_id, CU.docente_id, CC.id AS contenido_curso_id,
				CURRENT_DATE as created, CURRENT_DATE as modified
				FROM estudiante_cursos EC
				INNER JOIN cursos CU ON CU.id = EC.curso_id AND CU.docente_id = {$nDocente}
				INNER JOIN contenido_cursos CC ON CC.curso_id = {$nCurso} AND CC.docente_id = {$nDocente}
				WHERE EC.curso_id = {$nCurso}
				AND NOT EXISTS (SELECT EN.curso_id, EN.docente_id, EN.contenido_curso_id, EN.estudiante_id
  					FROM estudiante_notas EN
  					WHERE EN.curso_id = {$nCurso}
  					AND EN.docente_id = {$nDocente}
  					AND EN.contenido_curso_id = CC.id
  					AND EN.estudiante_id = EC.estudiante_id
				)
			");
		} catch (\Throwable $th) {
			$lRetVal = false;
		}
		return $lRetVal;
	}

}
