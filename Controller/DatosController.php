<?php

App::uses('AppController', 'Controller');

class DatosController extends AppController {

	public $uses = array('Asignatura','AsignaturaPrograma','Estudiante','Historico','Periodo','Programa',
		'Curso','ContenidoCurso','EstudianteCurso'
	);
	public $paginate = array('limit' => 20);

	private $nMinima;
	private $nProgram;

	public function beforeFilter() {
		parent::beforeFilter();
		$this->checkcarganotas();
	}

	public function isAuthorized($user){
		if( $user['rol_id'] <= 4 ) {
			$aTraza = array('INGRESA','INGRESO AL MODULO DATOS ' );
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

	public function index(){
	}

	public function view($id = null){
		if ( !$this->Estudiante->exists($id) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array('CONSULTA','CONSULTA LA INFORMACION DEL ESTUDIANTE ID No ' . $id);
		$this->createTraza($aTraza);
		$this->Estudiante->recursive = 0;
		$options = array('conditions' => array('Estudiante.' . $this->Estudiante->primaryKey => $id));
		$this->set('estudiante', $this->Estudiante->find('first', $options));
	}

	public function historico($id = null){
		if (!$this->Estudiante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array(
			'CONSULTA',
			'CONSULTA EL HISTORIAL ACADEMICO DEL ESTUDIANTE ID No '.$id
		);
		if( $this->Session->check('aHistorico') ){
			$this->Session->delete('aHistorico');
		}		
		$this->createTraza($aTraza);
		$this->Estudiante->recursive = 0;
		$options = array('conditions' => array('Estudiante.'.$this->Estudiante->primaryKey => $id));
		$this->set('estudiante',$this->Estudiante->find('first', $options));
		$historicos = $this->Historico->find('all',array(
			'conditions' => array(
				'Historico.estudiante_id' => $id
			),
			'order' => array('Historico.periodo_id' => 'ASC') 
		));
		$this->set(compact('historicos'));		
	}

	public function evaluaciones($id = null){
		$aDatos = $this->params->query;
		if ( array_key_exists('EstudianteId',$aDatos) ) {
			$id  = $aDatos['EstudianteId'];
		}
		if ( !$this->Estudiante->exists($id) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aEstudiante = $this->Estudiante->getDatos($id,0);
		$aPeriodos = $this->Estudiante->EstudianteCurso->getPeriodosAcademicos($id);
		#
		if ( array_key_exists('PeriodoId',$aDatos) ) {
			$nPeriodo = $aDatos['PeriodoId'];
		}else{
			$nPeriodo = $aPeriodos[0]['EstudianteCurso']['periodo_id'];
		}
		/*
		$aNotas = $this->Estudiante->EstudianteCurso->find('all',array(
			'conditions' => array(
				'EstudianteCurso.estudiante_id' => $id,
				'EstudianteCurso.periodo_id' => $nPeriodo,
			),
			'recursive' => -1,
			'joins' => array(
				array(
					'table' => 'cursos',
					'alias' => 'Curso',
					'type'  => 'LEFT',
					'conditions' => array('Curso.id = EstudianteCurso.curso_id')
				),
				array(
					'table' => 'trayectos',
					'alias' => 'Trayecto',
					'type'  => 'LEFT',
					'conditions' => array('Trayecto.id = Curso.trayecto_id')
				),
				array(
					'table' => 'asignaturas',
					'alias' => 'Asignatura',
					'type'  => 'LEFT',
					'conditions' => array('Asignatura.id = Curso.asignatura_id')
				),
				array(
					'table' => 'contenido_cursos',
					'alias' => 'ContenidoCurso',
					'type'  => 'LEFT',
					'conditions' => array('ContenidoCurso.curso_id = Curso.id')
				),
			),
			'fields' => array('Curso.id','Curso.periodo_id','Curso.trayecto_id','Curso.asignatura_id',
				'Trayecto.codigo','Trayecto.nombre',
				'Asignatura.codigo','Asignatura.nombre','Asignatura.creditos',
				'ContenidoCurso.fecha','ContenidoCurso.detalle','ContenidoCurso.escala','ContenidoCurso.ponderacion'
			)
		));
		*/
		$aCursos = $this->Estudiante->EstudianteCurso->find('all',array(
			'conditions' => array(
				'EstudianteCurso.estudiante_id' => $id,
				'EstudianteCurso.periodo_id' => $nPeriodo,
			),
			'recursive' => -1
		));
		if ( count($aCursos) == 0 ) {
			$this->Flash->info('No hay información para mostrar');
			return $this->redirect(array('action' => 'view',$id));
		}
		foreach ($aCursos as $key ) {
			$aNotas[] = $this->Estudiante->EstudianteNota->find('all',array(
				'conditions' => array(
					'EstudianteNota.curso_id' => $key['EstudianteCurso']['curso_id'],
					'EstudianteNota.estudiante_id' => $key['EstudianteCurso']['estudiante_id'],
				),
			));
		}
		$this->set(compact('aEstudiante','aPeriodos','aNotas','aCursos'));
	}

	public function programas($id = null){
		if ( !$this->Estudiante->exists($id) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array(
			'CONSULTA',
			'CONSULTA LA INFORMACION DE LOS PROGRAMAS DEL ESTUDIANTE ID No '.$id
		);
		$this->createTraza($aTraza);
		$this->Estudiante->recursive = 0;
		$options = array('conditions' => array('Estudiante.' . $this->Estudiante->primaryKey => $id));
		$this->set('estudiante', $this->Estudiante->find('first', $options));
		$this->set('programas',$this->Estudiante->programasRegistrados($id));
		$this->set('aPeriodos',$this->Periodo->getActivos());
		$this->set('aMaterias',array());
	}

	public function situacion($id=null){
		
		if ( !$this->Estudiante->exists($id) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if( $this->Session->check('aSituacion') ){
			$this->Session->delete('aSituacion');
		}
		#
		$estudiante = $this->Estudiante->getDatos($id);
		#
		$aHistorico = array_merge($estudiante['Historico']);
		$aCarreras = array_merge($estudiante['EstudiantePrograma']);
		$aSituacion = array();
		$aPeriodos  = array();
		$aProgramas = array();
		$aIndices   = array();
		//
		if( count($aHistorico) > 0){
			$nProg = 0;
			$aPeriodos  = $this->periodosHistorico($aHistorico);
			$aResultado = $this->rendimientoHistorico($aHistorico);
			$aProgramas = $this->programaHistorico($estudiante['EstudiantePrograma']);
			$nProgramas = count($aProgramas);
			while ($nProg < $nProgramas ) {
				$aMaterias = $this->AsignaturaPrograma->getAsignaturas($aProgramas[$nProg]['id']);
				$aSituacion[$nProg] = array();
				$aSituacion[$nProg]['Programa'] = $aProgramas[$nProg];
				$nRows = 0;
				$nAsig = count($aMaterias);
				if( is_array($aMaterias) && count($aMaterias) > 0 ){
					$this->nMinima = $aProgramas[$nProg]['nota_minima'];
					while ($nRows < $nAsig) {
						$aSituacion[$nProg]['Asignatura'][$nRows]['trayecto']    = $aMaterias[$nRows]['Trayecto']['codigo'];
						$aSituacion[$nProg]['Asignatura'][$nRows]['grupo']       = $aMaterias[$nRows]['GrupoAsignatura']['codigo'];
						$aSituacion[$nProg]['Asignatura'][$nRows]['codigo']      = $aMaterias[$nRows]['Asignatura']['codigo'];
						$aSituacion[$nProg]['Asignatura'][$nRows]['nombre']      = $aMaterias[$nRows]['Asignatura']['nombre'];
						$aSituacion[$nProg]['Asignatura'][$nRows]['tipo_nota']   = $aMaterias[$nRows]['Asignatura']['tipo_nota'];
						$aSituacion[$nProg]['Asignatura'][$nRows]['nota_minima'] = $aMaterias[$nRows]['AsignaturaPrograma']['nota_minima'];
						$aSituacion[$nProg]['Asignatura'][$nRows]['creditos']    = $aMaterias[$nRows]['Asignatura']['creditos'];
						$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = '';
						$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = '';
						$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = '';
						$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = '';
						$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = '';
						$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = '';
						$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = '';
						$aSituacion[$nProg]['Asignatura'][$nRows]['convalida']   = $aMaterias[$nRows]['Asignatura']['convalidacion'];
						$aSituacion[$nProg]['Asignatura'][$nRows]['regla_nota']  = $aProgramas[$nProg]['nota_minima'];
						$aSituacion[$nProg]['Asignatura'][$nRows]['perido_actual'] = true ;
						$sConvalida = $aMaterias[$nRows]['Asignatura']['convalidacion'];
						//Busco la nota de la asignatura
						$nKey = array_search(
							$aMaterias[$nRows]['AsignaturaPrograma']['asignatura_id'],
							array_column($aResultado,'asignatura_id')
						);
						if($nKey !== false){

							if( intval( $aResultado[$nKey]['cursada'] ) == 1 && $sConvalida == '' ){

								$sNota = str_replace(' ','',trim($aResultado[$nKey]['calificacion']));
								$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = ($sNota == 'A') ? $sNota : round($sNota, 0, PHP_ROUND_HALF_UP);
								$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = $aResultado[$nKey]['enletras'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = $aResultado[$nKey]['cursada'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = $aResultado[$nKey]['periodo'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = $aResultado[$nKey]['lapso'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = $aResultado[$nKey]['seccion'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = $aResultado[$nKey]['responsable'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['convalida']   = $aResultado[$nKey]['convalida'];

							} elseif( intval($aResultado[$nKey]['cursada'] ) >= 1 && $sConvalida != '') {

								$aNotas = $this->ultimaNota($aMaterias[$nRows]['Asignatura']['codigo'],$aResultado);
								
								if( is_array($aNotas) && count($aNotas) > 0 ){

									//if( $aNotas['calificacion'] == 'A' || $aNotas['calificacion'] >= $this->nMinima ){
									if( $aNotas['calificacion'] == 'A' ) {

										//$sNota = str_replace(' ','',$aNotas['calificacion']);
										$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = "A";
										$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = $aNotas['enletras'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = $aNotas['cursada'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = $aNotas['periodo'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = $aNotas['lapso'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = $aNotas['seccion'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = $aNotas['responsable'];

									}elseif( $aNotas['calificacion'] == 'R' ) {

										$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = "R";
										$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = $aNotas['enletras'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = $aNotas['cursada'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = $aNotas['periodo'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = $aNotas['lapso'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = $aNotas['seccion'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = $aNotas['responsable'];

									} elseif( $aNotas['calificacion'] < $this->nMinima ) {

										$sNota = str_replace(' ','',$aNotas['calificacion']);
										$sNota = str_pad(round($sNota, 0, PHP_ROUND_HALF_UP), 2, '0', STR_PAD_LEFT);
										$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = $sNota;
										$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = $aNotas['enletras'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = $aNotas['cursada'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = $aNotas['periodo'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = $aNotas['lapso'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = $aNotas['seccion'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = $aNotas['responsable'];

										if ($sNota < $this->nMinima) {
											$sValues = str_replace(array(',',' o '),';',$sConvalida);
											$aConvalida = explode(';',$sValues);
											foreach($aConvalida as $key => $sValue) {
												$aNotas = $this->ultimaNota($sValue,$aResultado);
												if( is_array($aNotas) && count($aNotas) > 0 ){
													if( $aNotas['calificacion'] != "" ){
														$sNota = str_replace(' ','',$aNotas['calificacion']);
														$sNota = str_pad(round($sNota, 0, PHP_ROUND_HALF_UP), 2, '0', STR_PAD_LEFT);
														$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = $sNota;
														$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = $aNotas['enletras'];
														$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = $aNotas['cursada'];
														$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = $aNotas['periodo'];
														$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = $aNotas['lapso'];
														$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = $aNotas['seccion'];
														$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = $aNotas['responsable'];
														break;
													}
												}
											}
										}										

									} elseif( $aNotas['calificacion'] >= $this->nMinima ) {

										$sNota = str_replace(' ','',$aNotas['calificacion']);
										$sNota = str_pad(round($sNota, 0, PHP_ROUND_HALF_UP), 2, '0', STR_PAD_LEFT);
										$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = $sNota;
										$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = $aNotas['enletras'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = $aNotas['cursada'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = $aNotas['periodo'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = $aNotas['lapso'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = $aNotas['seccion'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = $aNotas['responsable'];

									}else{

										$sValues = str_replace(array(',',' o '),';',$sConvalida);
										$aConvalida = explode(';',$sValues);

										foreach($aConvalida as $key => $sValue) {
											$aNotas = $this->ultimaNota($sValue,$aResultado);
											if( is_array($aNotas) && count($aNotas) > 0 ){
												if( $aNotas['calificacion'] != ""){
													$sNota = str_replace(' ','',$aNotas['calificacion']);
													$sNota = str_pad(round($sNota, 0, PHP_ROUND_HALF_UP), 2, '0', STR_PAD_LEFT);
													$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = $sNota;
													$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = $aNotas['enletras'];
													$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = $aNotas['cursada'];
													$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = $aNotas['periodo'];
													$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = $aNotas['lapso'];
													$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = $aNotas['seccion'];
													$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = $aNotas['responsable'];
													break;
												}
											}
										}
									}
								}

							} else {

								$aNotas = $this->ultimaNota($aSituacion[$nProg]['Asignatura'][$nRows]['codigo'],$aResultado);
								if( is_array($aNotas) && count($aNotas) > 0 ){

									$sNota = str_replace(' ','',$aNotas['calificacion']);
									$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = $sNota == 'A' ? $sNota : round($sNota, 0, PHP_ROUND_HALF_UP);
									$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = $aNotas['enletras'];
									$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = $aNotas['cursada'];
									$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = $aNotas['periodo'];
									$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = $aNotas['lapso'];
									$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = $aNotas['seccion'];
									$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = $aNotas['responsable'];
									$aSituacion[$nProg]['Asignatura'][$nRows]['convalida']   = $aNotas['convalida'];
								}
							}

						} else { //PIUPCMM001							
							
							if( $sConvalida !== ''){

								$sValues = str_replace(array(',',' o '),';',$sConvalida);
								$aConvalida = explode(';',$sValues);								

								foreach($aConvalida as $key => $sValue) {
									$aNotas = $this->ultimaNota($sValue,$aResultado);
									if( is_array($aNotas) && count($aNotas) > 0 ){										
										$sNota = str_replace(' ','',$aNotas['calificacion']);
										$sNota = str_pad(round($sNota, 0, PHP_ROUND_HALF_UP), 2, '0', STR_PAD_LEFT);
										$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = $sNota;
										$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = $aNotas['enletras'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = $aNotas['cursada'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = $aNotas['periodo'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = $aNotas['lapso'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = $aNotas['seccion'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = $aNotas['responsable'];
										$aSituacion[$nProg]['Asignatura'][$nRows]['perido_actual'] = false ;
										break;
									}
								}
							}
						}
						$nRows++;
					}
					$aIndices[$nProg] = $this->indiceAcademico($aSituacion[$nProg],$aResultado);				
					$aSituacion[$nProg]['Estudiante'] = $estudiante['Estudiante'];
					$aSituacion[$nProg]['Resultado'] = $aIndices[$nProg];
				}
				$nProg++;
			}
		} else {
			$this->Flash->info('El estudiante no registra calificaciones');
		}		
		$this->set(compact('estudiante','aHistorico','aProgramas','aSituacion','aIndices','aCarreras'));
	}

	private function periodosHistorico($aHistorico = array()){
		$nCont = 0;
		$aTemp = array();
		foreach ($aHistorico as $key) {
			$nId = $key['Periodo']['id'];
			if( false === array_search($nId,array_column($aTemp,'id'))) {
				$aTemp[$nCont] = $key['Periodo'];
				$nCont++;
			}
		}
		return $aTemp;
	}

	private function rendimientoHistorico($aHistorico = array()){
		$nCont = 0;
		$aTemp = array();
		$aCursadas  = array_count_values(array_column($aHistorico,'asignatura_id'));		
		foreach ($aHistorico as $key) {
			$aTemp[$nCont]['id']            = $aHistorico[$nCont]['id'];
			$aTemp[$nCont]['programa_id']   = 0;
			$aTemp[$nCont]['periodo_id']    = $aHistorico[$nCont]['periodo_id'];
			$aTemp[$nCont]['periodo']       = $aHistorico[$nCont]['Periodo']['codigo'];
			$aTemp[$nCont]['lapso']         = $aHistorico[$nCont]['Periodo']['nombre'];
			$aTemp[$nCont]['asignatura_id'] = $aHistorico[$nCont]['asignatura_id'];
			$aTemp[$nCont]['asignacodigo']  = $aHistorico[$nCont]['Asignatura']['codigo'];
			$aTemp[$nCont]['asignanombre']  = $aHistorico[$nCont]['Asignatura']['nombre'];
			$aTemp[$nCont]['creditos']      = $aHistorico[$nCont]['Asignatura']['creditos'];
			$aTemp[$nCont]['seccion']       = $aHistorico[$nCont]['seccion'];
			$aTemp[$nCont]['calificacion']  = str_replace(' ','',$aHistorico[$nCont]['calificacion']);
			$aTemp[$nCont]['enletras']      = $this->notaenletras($aHistorico[$nCont]['calificacion']);
			$aTemp[$nCont]['responsable']   = $aHistorico[$nCont]['responsable'];
			$aTemp[$nCont]['cursada']       = $aCursadas[ $aHistorico[$nCont]['asignatura_id'] ];
			$aTemp[$nCont]['convalida']     = $aHistorico[$nCont]['Asignatura']['convalidacion'];			
			$nCont++;
		}
		return $aTemp;
	}

	private function programaHistorico($aHistorico = array()){
		$nCont = 0;
		$aTemp = array();
		foreach ($aHistorico as $key) {
			$nId = $key['Programa']['id'];
			//if( $key['Programa']['activo'] == 1 ){
				if( array_search($nId,array_column($aTemp,'id') ) === false ) {
					$aTemp[$nCont] = $key['Programa'];
					$nCont++;
				}
			//}
		}
		return $aTemp;
	}

	private function ultimaNota($uValue, $aValues) {
		$aRetVal = [];
		
		$aSearch = array_filter($aValues, function($v) use ($uValue) {
			return $v['asignacodigo'] == $uValue && $v['calificacion'] != 'R' && $v['calificacion'] != 'IN';
		});
		
		if (is_array($aSearch) && count($aSearch) > 0) {
			$aMaxRecord = null;
			$fMaxNota = -INF; 
			
			foreach ($aSearch as $key => $v) {
				$sCleanNota = str_replace(',', '.', $v['calificacion']);				
				$fNota = floatval($sCleanNota);				
				if ($fNota > $fMaxNota) {
					$fMaxNota = $fNota;
					$aMaxRecord = $v;
				}
			}			
			$aRetVal = $aMaxRecord;
		}
		return $aRetVal;
	}

	private function myultimaNota($uValue,$aValues){
		$aRetVal = array();
		$aSearch = array_filter($aValues, function($v) use ($uValue) {
			return $v['asignacodigo'] == $uValue && $v['calificacion'] != 'R' && $v['calificacion'] != 'IN';
		});
		if( is_array($aSearch) && count($aSearch) > 0) {
			$aKeys = array_keys($aSearch);
			$sNota = max(array_column($aSearch,'calificacion'));
			$nIdx  = array_search($sNota,array_column($aSearch,'calificacion'));
			$aRetVal = $aSearch[ $aKeys[$nIdx] ];
		}
		return $aRetVal;
	}

	private function indiceAcademico($aSituacion,$aResultado){
		$nFactor = 0; $nIndice = 0; 
		$nTotCre = 0; $nTotAsi = 0;
		$sString = "/^(\d+|\d+\.\d+)$/";
		if( is_array($aSituacion) && count($aSituacion) > 0 ) {
			foreach($aSituacion['Asignatura'] as $keyA ) {
				$nValue = $keyA['codigo'];
				foreach ($aResultado as $key) {				
					if( $key['asignacodigo'] == $nValue ){
						$nTotCre += $key['creditos'];
						if( ( $key['calificacion'] != '00' && $key['calificacion'] != 'R' &&  $key['calificacion'] != 'IN' ) && ( preg_match($sString,$key['calificacion'] ) ) ){
							$nFactor += $key['creditos'];
							$nIndice += $key['creditos'] * $key['calificacion'];
						}
					}
				}
				$nTotAsi++;
			}
			return $aRetVal = array(
				$nTotCre, $nIndice > 0 ? $nIndice / $nFactor : 0,
				'totcre' => $nTotCre, 'totasi' => $nTotAsi, 'creapr' => 1,
				'asiapr' => 0, 'indpro' => 0, 'porapr' => 0
			);
		}
		return $aRetVal = array(
			$nTotCre, $nIndice ,
			'totcre' => $nTotCre, 'totasi' => $nTotAsi, 'creapr' => 1,
			'asiapr' => 0, 'indpro' => 0, 'porapr' => 0
		);
	}

	public function historial($nIdEstudiante, $nIdPrograma){

		if ( !$this->Estudiante->exists($nIdEstudiante) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if (!$this->Programa->exists($nIdPrograma)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
	
		$nEstudiante = $nIdEstudiante;
		$nProgramaId = $nIdPrograma;

		$this->Estudiante->recursive = 0;
		$estudiante = $this->Estudiante->getDatos($nEstudiante);
		$aPeriodos = $this->Periodo->getActivos();
		$aPrograma = $this->Programa->getPrograma($nProgramaId);
		$aMaterias = array();
		$this->set(compact('estudiante','aPeriodos','aPrograma','aMaterias'));		
	}

	public function cargahistorial(){
	
		if ( $this->request->is('ajax') ) {

			$nEstudiante = $this->request->data['nEstudiante'];
			$nProgramaId = $this->request->data['nProgramaId'];

			$sQuery = "SELECT Historico.id, Historico.periodo_id, Historico.calificacion, Historico.seccion,";
			$sQuery .= "Historico.responsable, Malla.programa_id, Malla.asignatura_id, ";
			$sQuery .= "Malla.trayecto_id, Asignatura.codigo, Asignatura.nombre, ";
			$sQuery .= "Asignatura.creditos, Periodo.codigo, Periodo.nombre, Trayecto.codigo ";
	
			$sQuery .= "FROM historicos AS Historico ";
			$sQuery .= "INNER JOIN asignatura_programas AS Malla ON Malla.programa_id = {$nProgramaId} ";
			$sQuery .= "AND Malla.asignatura_id = Historico.asignatura_id ";
			$sQuery .= "INNER JOIN asignaturas AS Asignatura ON Asignatura.id = Malla.asignatura_id ";
			$sQuery .= "INNER JOIN periodos AS Periodo ON Periodo.id = Historico.periodo_id ";
			$sQuery .= "INNER JOIN trayectos AS Trayecto ON Trayecto.id = Malla.trayecto_id ";
	
			$sQuery .= "WHERE Historico.estudiante_id = {$nEstudiante} ";
			//$sQuery .= "AND Historico.calificacion <> 'R' ORDER BY Historico.id";

			$historicos = $this->Historico->query($sQuery);
			echo json_encode($historicos);
		}
		$this->autoRender = false;
	}

	public function getMalla(){
		if ( $this->request->is('ajax') ) {
			$sQuery = "
				SELECT Asignatura.id AS id,CONCAT( Asignatura.codigo,' : ',Asignatura.nombre) AS name
				FROM asignatura_programas AS Malla, asignaturas AS Asignatura
				WHERE Malla.programa_id = {$this->request->data['nPrograma']}
				AND Malla.asignatura_id = Asignatura.id
			";
			$aMaterias = $this->AsignaturaPrograma->query($sQuery);
			if ($aMaterias) {
				echo json_encode($aMaterias);
			}else{
				echo json_encode(false);
			}
		}
		$this->autoRender = false;
	}

	public function getPrograma(){
		$this->layout = 'ajax';
		if ( $this->request->is('ajax') ) {
			$nProgramaId = (int) $this->request->data['nProgramaId'];
			$aPrograma = $this->Programa->find('first',array(
				'conditions' => array(
					'Programa.id' => $nProgramaId,
					'Programa.activo' => 1
				),
				'recursive' => -1,
				'fields' => array('Programa.id','Programa.name')
			));
			$this->set(compact('aPrograma'));
			if ($aPrograma) {
				echo $aPrograma['Programa']['name'];
			}else{
				echo false;
			}
		}
		$this->autoRender = false;		
	}

	public function rendimiento()
	{
		if ( !$this->request->query('EstudianteId') ) 
		{
			$this->Flash->error('Su solicitud no puede ser procesada');
			return $this->redirect(array('controller' => 'datos','action' => 'index'));
		}
		$nIdEstudiante = $this->request->query('EstudianteId');
		$aEstudiante = $this->Estudiante->getDatos($nIdEstudiante,0);		
		$aPeriodos = $this->getPeriodosInscritos($nIdEstudiante);
		if ( count($aPeriodos) == 0 ) 
		{
			$this->Flash->info('No hay informción para procesar');
			return $this->redirect(array('controller' => 'datos','action' => 'view',$nIdEstudiante));
		}
		$aCarreras = $this->Estudiante->EstudiantePrograma->getProgramasInscritos($nIdEstudiante);
		if ( count($aCarreras) == 0 ) 
		{
			$this->Flash->info('Estudiante no posee programas activos');
			return $this->redirect(array('controller' => 'datos','action' => 'view',$nIdEstudiante));
		}
		foreach ($aCarreras as $key) 
		{
			$aTemp[] = $key['EstudiantePrograma']['programa_id'];
		}
		$aProgramas = $this->Programa->getProgramasAndEstudiante($aTemp);
		$this->set(compact('aEstudiante','aPeriodos','aProgramas'));
	}

	public function procesaNotas()
	{
		$aOptions = array();
		if ( $this->request->is('post') ) 
		{
			$nIdEst = $aValues['Estudiante'] = $this->request->data['estudiante_id'];
			$nIdPer = $aValues['Periodo'] = $this->request->data['periodo_id'];
			$nIdPro = $aValues['Programa'] = $this->request->data['programa_id'];
			$nIdAsi = $aValues['Asignatura'] = $this->request->data['asignatura_id'];
			if ($nIdAsi != "") 
			{
				$aCursos = $this->EstudianteCurso->find('all',array(
					'fields' => array(
						'EstudianteCurso.id','EstudianteCurso.estudiante_id','EstudianteCurso.programa_id',
						'EstudianteCurso.periodo_id','Curso.asignatura_id','EstudianteCurso.curso_id',
						'EstudianteCurso.calificacion','EstudianteCurso.activo','EstudianteCurso.responsable',
						'Curso.asignatura_id','EstudianteCurso.created','EstudianteCurso.modified'
					),
					'conditions' => array(
						'EstudianteCurso.estudiante_id' => $nIdEst,
						'EstudianteCurso.programa_id' => $nIdPro,
						'EstudianteCurso.periodo_id' => $nIdPer,
					),
					'recursive' => -1,
					'joins' => array(
						array(
							'table' => 'cursos',
							'alias' => 'Curso',
							'type'  => 'INNER',
							'conditions' => array(
								'Curso.id = EstudianteCurso.curso_id AND 
								Curso.asignatura_id = '.$nIdAsi
							)
						)
					)
				));
			} else{
				$aCursos = $this->Estudiante->EstudianteCurso->getCursosRegistrados($nIdEst,$nIdPer,$nIdPro);
			}
			if ( count($aCursos) == 0 ) 
			{
				$this->Flash->info('No hay información para procesar');
				return $this->redirect(array('action' => 'view',$nIdEst));
			}			
			$nIdx = 0;
			foreach ($aCursos as $key) 
			{
				$nCurso = $key['EstudianteCurso']['curso_id'];
				if( $this->ContenidoCurso->getContenidoTotal($nCurso) > 0 )
				{
					$this->getCalificaciones($nCurso,$nIdEst,$nIdPro);
				} else {					
					$aOptions[$nIdx] = $nCurso;
					$nIdx++;
				}
			}
			$this->Flash->Success('Historico Actualizado');
			return $this->redirect(array('action' => 'view',$nIdEst));			
			//echo $nIdEst;
		}
		$this->set(compact('aOptions'));
	}

	private function getCalificaciones($nCurso,$nEstudiante,$nPrograma)
	{
		$aEvaluaciones = $this->Estudiante->EstudianteNota->getEvaluaciones($nCurso,$nEstudiante);
		if(count($aEvaluaciones) == 0){ return; } 
		$nValor = 0;
		$nTotal = 0;
		$aCurso = $this->Estudiante->EstudianteNota->ContenidoCurso->Curso->getCurso($nCurso);
		if ( array_key_exists('Docente', $aCurso) == false ){
			return false;
		}
		$nIndicadores = $this->Curso->Contenido->getTotalIndicadores($nCurso);
		$sResponsable = $this->getResponsableCurso($aCurso['Docente']);
		foreach ($aEvaluaciones as $key)
		{
			$nEscala = intval($key['ContenidoCurso']['escala']);
			$nPorcentaje = intval($key['ContenidoCurso']['ponderacion']);
			$sCalificacion = trim($key['EstudianteNota']['calificacion']);
			$nValor = str_replace(' ','',$sCalificacion);
			$nValor = str_replace(',','.',$sCalificacion);
			if( $aCurso['Asignatura']['tipo_nota'] == 0) 
			{
				if (empty($nValor) || $nValor == null || $nValor == '00')
				{
					$nValor = 01;
				}

			} elseif( $aCurso['Asignatura']['tipo_nota'] == 1 )
			{
				if (empty($nValor) || $nValor == null || $nValor == '00' || $nValor == '01' ) {
					$nValor = "R";
				}				
			}
			if ( $aCurso['Asignatura']['tipo_nota'] == 0 )
			{
				$nValor = floatval($nValor);
				if ( $key['ContenidoCurso']['escala'] == 1 && $nValor != "" )
				{
					$nValue = ($nValor * $nPorcentaje) / 100;
					$nTotal += $nValue;

				} else if( $key['ContenidoCurso']['escala'] == 2 && $nValor != "") {

					$nTotal += floatval( trim($key['EstudianteNota']['calificacion'] ) );
					$aTotales[] = $nTotal;

				} else if( $key['ContenidoCurso']['escala'] == 3 && $nValor != "") {

					$nTotal += floatval( trim($key['EstudianteNota']['calificacion'] ) );
					$aTotales[] = $nTotal;

				} else {

					$nValue = $nValor;
					$nTotal = $nValor;
				}

			} else {
				$nValue = $nValor;
				$nTotal = $nValor;
			}
		}
		if ( empty($nValor) || $nValor == 0) {
			//return;
		}

		if ( $aCurso['Asignatura']['tipo_nota'] == 0 ) 
		{
			$nTotal = round($nTotal, 0, PHP_ROUND_HALF_UP);					
			if ($nEscala == 2 ) {
				if ($nTotal > 100) {
					$nTotal = $nTotal / $nIndicadores;
				}
				$nTotal = $this->escalanota( $nTotal );
			} elseif( $nEscala == 3 ){
				if (intval( $nTotal ) > 20) {
					$nTotal = $this->escalanota( $nTotal );
				}
			}
		}

		$aValues = array(
			'estudiante_id' => $nEstudiante,
			'programa_id'   => $nPrograma,
			'periodo_id'    => $aCurso['Curso']['periodo_id'],
			'trayecto_id'   => $aCurso['Curso']['trayecto_id'],
			'asignatura_id' => $aCurso['Curso']['asignatura_id'],
			'seccion'       => $aCurso['Curso']['seccion'],			
			'calificacion'  => $aCurso['Asignatura']['tipo_nota'] == 0 ? str_pad($nTotal, 2, '0', STR_PAD_LEFT) : $nTotal,
			'responsable'   => $sResponsable,
			'fecha'         => date('Y-m-d')
		);
		
		$this->checkproceso($aValues);
		return true;
	}

	private function getPeriodosInscritos($nIdEstudiante){
		$aValues = array();
		$aResult = array();
		$aTemp = $this->Estudiante->EstudianteCurso->getPeriodosAcademicos($nIdEstudiante);
		if ( count($aTemp) > 0 ) {
			foreach ($aTemp as $key ) {
				$aValues[] = $key['EstudianteCurso']['periodo_id'];
			}
			$aResult = $this->Periodo->getPeriodosInscritos($aValues);
		}
		return $aResult;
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
			'calificacion'  => $aDatos['calificacion'],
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

	private function getResponsableCurso($aDatos)
	{
		$aNombres = explode(" ",$aDatos['nombres']);
		$aApellidos = explode(" ",$aDatos['apellidos']);
		return $aNombres[0] .' '. $aApellidos[0];
	}

	public function getInscripciones()
	{
		if( $this->request->is('ajax'))
		{
			$nEstudianteId = $this->request->data['nEstudiante'];
			$nPrograma = $this->request->data['nPrograma'];
			$nPeriodo = $this->request->data['nPeriodo'];
			$aInscripciones = $this->EstudianteCurso->find('all',array(
				'conditions' => array(
					'EstudianteCurso.estudiante_id' => $nEstudianteId,
					'EstudianteCurso.programa_id' => $nPrograma,
					'EstudianteCurso.periodo_id' => $nPeriodo,
				)
			));
			if ( count($aInscripciones) > 0 ) 
			{
				foreach ($aInscripciones as $key ) 
				{
					$aResult[] = $key['Curso']['asignatura_id'];
				}

				if ( isset($aResult) && count($aResult) > 0 ) 
				{
					//$aResult = implode(',',$aResult);
					$aValues = $this->Asignatura->find('list',array(
						'fields' => array('Asignatura.id','Asignatura.nombre'),
						'conditions' => array('Asignatura.id' => $aResult),
						'recursive' => -1,
						'order' => array('Asignatura.id' => 'ASC')
					));
					echo json_encode($aValues);					
				}
			}
		}
		$this->autoRender = false;
	}

	public function getInscripcion()
	{
		if( $this->request->is('ajax'))
		{
			$nCedula = $this->request->data['cedula'];
			$this->loadModel('Huella');
			$aResult = $this->Huella->find('first',array(
				'conditions' => array(
					'Huella.evento' => 'REGISTRA',
					'Huella.detalle LIKE' => '%'.$nCedula.'%',
				),
			));
			if ($aResult) {
				$this->loadModel('Usuario');
				$aControl = $this->Usuario->find('first',array(
					'conditions' => array(
						'Usuario.id' => $aResult['Huella']['usuario_id'],
					),
					'recursive' => -1,
					'fields' => array('Usuario.id','Usuario.cedula','Usuario.nombres','Usuario.apellidos','Usuario.email')
				));
				$aRetVal = array(
					'Responsable' => $aControl['Usuario']['nombres'].' '.$aControl['Usuario']['apellidos'],
					'Detalle' => $aResult['Huella']['detalle'],
				);
				echo json_encode($aRetVal);
			}else{
				$aRetVal = array(
					'Responsable' => "No encontrado",
					'Detalle' => "No encontrado",
				);				
				echo json_encode($aRetVal);
			}

		}
		$this->autoRender = false;
	}
}