<?php

App::uses('AppController', 'Controller');

class AlumnosController extends AppController {

	public $components = array('ArrayToObject');
	private $aCalificaciones = array();

    public $uses = array('Estudiante','Periodo','Programa','Historico','EstudianteCurso','EstudianteNota',
		'Resultado','Docente','Sede','Trayecto','ContenidoCurso'
	);

	public $paginate = array(
        'paramType' => 'querystring',
        'limit' => 10
    );

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 3 ){

			$aTraza = array(
				'INGRESA',
				'INGRESO AL MODULO ARCHIVOS A LA OPCION ESTUDIANTES'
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

	public function buscar(){
        if ( $this->request->is('post') ) {
			$aSearch = array_merge($this->request->data['Estudiante']);
			$aValues = array_map('trim', array_filter( $aSearch ) );
            return $this->redirect(array('controller' => 'alumnos','action' => 'index', '?' => $aValues));
        }
	}

    public function index(){
    	$this->paginate['Order'] = array('Estudiante.id');
        $this->paginate['conditions'] = $this->Estudiante->searchConditions( $this->params->query );
		$this->Paginator->settings = $this->paginate;
		$aEstudiantes = $this->Estudiante->find('all',array(
			'recursive' => -1,
			'limit' => 20
		));
		$oEstudiante = $this->ArrayToObject->convert($aEstudiantes,$oModel);
        $this->set('aDatos',$this->Paginator->paginate());
    }

	public function indices(){
		$aDatos = $this->params->query;
		if (!array_key_exists('periodo_id',$aDatos)) {
			return $this->redirect(array('controller' => 'procesos','action' => 'index'));
		}
		$aOptions = array(
			'conditions' => array('Curso.periodo_id' => $aDatos['periodo_id'])
		);
		if ( isset( $aDatos['estudiante'] ) ) {
			$aOptions['conditions'] += array('EstudianteCurso.estudiante_id' => $aDatos['estudiante']);
		}
		if ( isset( $aDatos['sede_id'] ) ) {
			$aSede = $this->Sede->getDatos($aDatos['sede_id']);
			$sSede = $aSede['Sede']['nombre'];
			$aOptions['conditions'] += array('Curso.sede_id' => $aDatos['sede_id']);
		}else{
			$sSede = 'TODAS';
		}
		if ( isset( $aDatos['programa_id'] ) ) {
			$aPrograma = $this->Programa->getPrograma($aDatos['programa_id']);
			$sPrograma = $aPrograma['Programa']['codigo'];
			$aOptions['conditions'] += array('Curso.programa_id' => $aDatos['programa_id']);
		} else {
			$sPrograma = 'TODOS';
		}
		if ( isset( $aDatos['trayecto_id'] ) ) {
			$aTrayecto = $this->Trayecto->getTrayecto($aDatos['trayecto_id']);
			$sTrayecto = $aTrayecto['Trayecto']['nombre'];
			$aOptions['conditions'] += array('Curso.trayecto_id' => $aDatos['trayecto_id']);
		}else{
			$sTrayecto = 'TODOS';
		}		
		$aOptions['joins'] = array(
			array(
				'table' => 'estudiante_cursos',
				'alias' => 'EstudianteCurso',
				'type'  => 'LEFT',
				'conditions' => array('EstudianteCurso.curso_id = Curso.id' )
			),
			array(
				'table' => 'estudiantes',
				'alias' => 'Estudiante',
				'type'  => 'LEFT',
				'conditions' => array('Estudiante.id = EstudianteCurso.estudiante_id')
			)
		);
		$this->Resultado->query('TRUNCATE TABLE resultados');		
		$aEstudiantes = $this->EstudianteCurso->getInscritos($aOptions);
		if (count($aEstudiantes) == 0) {
			$this->Flash->info('No se encontraron datos para procesar');
			return $this->redirect(array('controller' => 'historicos','action' => 'index'));
		}		
		$aPeriodo = $this->Periodo->getPeriodo($aDatos['periodo_id']);
		$sPeriodo = $aPeriodo['Periodo']['name'];
		$this->set(compact('sSede','sPeriodo','sPrograma','sTrayecto','aEstudiantes'));
	}

	public function contardatos(){

		if ( $this->request->is('ajax') ) {

			#pr($this->request->query();die();
			$id        = $this->request->query('id');			
            $nTotal    = $this->request->query('nTotal');
			$nPeriodo  = $this->request->query('nPeriodoId');
			$nPrograma = $this->request->query('nProgramaId');
			$nEstudiante = $this->request->query('nEstudianteId');
			$this->getCursosInscritos($nPeriodo,$nPrograma,$nEstudiante);

			$nPorcentaje = 0;
            $nPorcentaje = ( $id * 100 ) / $nTotal;
            $row = array(
                'ejecutado'  => $id,
                'total'      => $nTotal,
                'porcentaje' => round($nPorcentaje,0)
            );
			echo json_encode($row);
            $this->autoRender = false;
		}
	}

	public function getCursosInscritos($nPeriodo,$nPrograma,$nEstudiante){
		$aCursos = $this->EstudianteCurso->getCursosRegistrados($nEstudiante,$nPeriodo,$nPrograma);
		if ( count($aCursos) == 0 ) { return; } #pr($aCursos);exit();
		foreach ($aCursos as $key ) {
			$nCurso = $key['EstudianteCurso']['curso_id'];
			if( $this->ContenidoCurso->getTotalContenido($nCurso) > 0 ){
				$this->getCalificaciones($nCurso,$nEstudiante,$nPrograma);
			}
		}
		unset($aCursos);
		return;
	}

	private function getCalificaciones($nCurso,$nEstudiante,$nPrograma){
		$aEvaluaciones = $this->EstudianteNota->getEvaluaciones($nCurso,$nEstudiante);
		if(count($aEvaluaciones) == 0){ return; } # pr($aEvaluaciones);exit();
		$nValor = 0;
		$nTotal = 0;
		$aCurso = $this->EstudianteNota->ContenidoCurso->Curso->getCurso($nCurso);		
		$sResponsable = $this->getResponsableCurso($aCurso['Docente']);
		foreach ($aEvaluaciones as $key) {
			$nEscala = $key['ContenidoCurso']['escala'];
			$nPorcentaje = $key['ContenidoCurso']['ponderacion'];
			$sCalificacion = trim($key['EstudianteNota']['calificacion']);
			//$sResponsable  = trim($key['EstudianteNota']['responsable']);
			$nValor = str_replace(' ','',$sCalificacion);
			$nValor = str_replace(',','.',$sCalificacion);
			if( empty($nValor) || $nValor == null || $nValor == '00') {
				$nValor = 1;
			}
			if ( $aCurso['Asignatura']['tipo_nota'] == 0 ) {
				if ($key['ContenidoCurso']['escala'] == 1 ) {
					$nValue = ($nValor * $nPorcentaje) / 100;
					$nTotal += $nValue;
				} else if( $key['ContenidoCurso']['escala'] == 2 ) {
					$nTotal += $nValor;
				}
			}
		}
		if (empty($nValor) || $nValor == 0) { return;}
		if ( $aCurso['Asignatura']['tipo_nota'] == 0 ) {			
			$nTotal = round($nTotal, 0, PHP_ROUND_HALF_UP);
			$nTotal = $nEscala == 1 ? $nTotal : $this->escalanota( $nTotal ) ;
		}else {
			$nTotal = $nValor;
		}
		$aValues = array(
			'estudiante_id' => $nEstudiante,
			'programa_id'   => $nPrograma,
			'periodo_id'    => $aCurso['Curso']['periodo_id'],
			'trayecto_id'   => $aCurso['Curso']['trayecto_id'],
			'asignatura_id' => $aCurso['Curso']['asignatura_id'],
			'seccion'       => $aCurso['Curso']['seccion'],
			'calificacion'  => $nTotal,
			'responsable'   => $sResponsable,
			'fecha'         => date('Y-m-d')
		);
		$this->checkproceso($aValues);
		#$this->Resultado->create();
		#$this->Resultado->save($aValues);		
		return true;
	}

	private function checkproceso($aDatos){		
		$aHistorico = $this->Historico->find('first',array(
			'conditions' => array(
				'Historico.estudiante_id' => $aDatos['estudiante_id'],
				'Historico.periodo_id'    => $aDatos['periodo_id'],
				'Historico.asignatura_id' => $aDatos['asignatura_id'],
			),
			'recursive' => -1
		));		
		$aValues = array(
			'estudiante_id' => $aDatos['estudiante_id'],
			'programa_id'   => $aDatos['programa_id'],
			'periodo_id'    => $aDatos['periodo_id'],
			'asignatura_id' => $aDatos['asignatura_id'],
			'seccion'       => $aDatos['seccion'],
			'calificacion'  => str_pad($aDatos['calificacion'], 2, '0', STR_PAD_LEFT),
			'responsable'   => $aDatos['responsable'],
		);
		if ( count( $aHistorico) > 0 ) {
			$this->Historico->id = $aHistorico['Historico']['id'];
			if ( ! $this->Historico->save($aValues) ) {
				$this->Historico->save($aValues);
			}
		}else{
			$this->Historico->create();
			if ( ! $this->Historico->save($aValues) ) {
				$this->Flash->error('No se completo la operación');
			}
		}
		return;
	}

	private function getResponsableCurso($aDatos){
		$aNombres = explode(" ",$aDatos['nombres']);
		$aApellidos = explode(" ",$aDatos['apellidos']);
		return $aNombres[0] .' '. $aApellidos[0];
	}

	private function procesanotas($aEstudiante,$nActual){
		$aNotas = $this->EstudianteNota->find('all',array(
			'conditions' => array(
				'EstudianteNota.curso_id' => $aEstudiante[0]['EstudianteCurso']['curso_id'],
				'EstudianteNota.estudiante_id' => $aEstudiante[0]['EstudianteCurso']['estudiante_id'],
				'EstudianteNota.calificacion <>' => '',
				'NOT' => array('EstudianteNota.calificacion' => null)
			)			
		));
		$nValor = 0;
		$nTotal = 0;
		foreach ($aNotas as $key) {
			$aCurso = $this->EstudianteNota->ContenidoCurso->Curso->getDatos($key['EstudianteNota']['curso_id']);
			$nEscala = $key['ContenidoCurso']['escala'];
			$nPorcentaje = $key['ContenidoCurso']['ponderacion'];
			$sCalificacion = trim($key['EstudianteNota']['calificacion']);
			$sResponsable  = trim($key['EstudianteNota']['responsable']);
			$nValor = str_replace(',','.',$sCalificacion);
			if( empty($nValor) || $nValor == null || $nValor == '00') {
				$nValor = 1;
			}
			if ( $aCurso['Asignatura']['tipo_nota'] == 0 ) {
				if ($nEscala == 1 ) {
					$nValue = ($nValor * $nPorcentaje) / 100;
					$nTotal += $nValue;
				} else if( $nEscala == 2 ) {
					$nTotal += $nValor;
				}
				unset($nValor);
				unset($nValue);
			}	
		}
		if ( isset($nEscala) ) {			
			$nTotal = round($nTotal, 0, PHP_ROUND_HALF_UP);
			$nTotal = $nEscala == 1 ? $nTotal : $this->escalanota( $nTotal )  ;
			$this->aCalificaciones[$nActual] = array(
				'estudiante_id' => $aNotas[0]['EstudianteNota']['estudiante_id'],
				'programa_id'   => $aCurso['Programa']['id'],
				'periodo_id'    => $aCurso['Curso']['periodo_id'],
				'trayecto_id'   => $aCurso['Curso']['trayecto_id'],
				'asignatura_id' => $aCurso['Curso']['asignatura_id'],
				'seccion'       => $aCurso['Curso']['seccion'],
				'calificacion'  => $nTotal,
				'responsable'   => $sResponsable,
				'fecha'         => date('Y-m-d')
			);
			$this->Resultado->create();
			$this->Resultado->save($this->aCalificaciones[$nActual]);
		}
		return $nTotal;
	}

	public function resumen(){
		$this->set('aTotales',$this->aTotales);
		return $this->redirec(array('controller' => 'historicos','action' => 'index'));
	}

}