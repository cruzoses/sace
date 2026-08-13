<?php

App::uses('AppController', 'Controller');
App::uses('ProgressShellHelper','Console/Helper');

class ProcesosController extends AppController {

	public $uses = array('Postgrado','PostgradoPeriodo','PostgradoTrayecto','PostgradoCurso',
		'SituacionParticipante','Historico','Programa','Sede','Estudiante','EstudiantePrograma',
		'Asignatura','AsignaturaPrograma','Carrera'
	);

	public function beforeFilter() {
		parent::beforeFilter();
	}

	public function isAuthorized($user){
		if( $user['rol_id'] <= 3 ) {
			$aTraza = array('INGRESA','INGRESO AL MODULO PROCESOS' );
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
        if ($this->request->is('post')) {            
            if ( $this->request->data['Proceso']['historial'] == 1) {
                return $this->redirect(array('controller' => 'historicos', 'action' => 'index'));
            }else{
				return $this->redirect(array('controller' => 'procesos', 'action' => 'postgrados'));
			}
        }
        $aEstudios = array(1 => 'PRE-GRADO', 2 => 'POST-GRADO');
        $this->set(compact('aEstudios'));
    }

	public function postgrados(){
		$aPostgrados = $this->Postgrado->selectActivos();
		$aPeriodos   = $this->PostgradoPeriodo->selectActivos();
		$aTrayectos  = $this->PostgradoTrayecto->selectActivos();
		$this->set(compact('aPostgrados','aPeriodos','aTrayectos'));
	}

	public function postHistorico(){
		$nCont = 0;
		$lResult = true;
		if ( $this->request->is('post') ) {
			$aResult = $this->PostgradoCurso->getSeleccion( $this->request->data );
			if( count( $aResult ) == 0 ) {
				$this->Flash->info('No se encontraron datos para procesar');
				return $this->redirect( array('controller' => 'procesos', 'action' => 'postgrados') );
			}
			$nPostgrado = $this->request->data['Proceso']['postgrado_id'];
			$aCursos = array_filter($aResult, function($v) use ($nPostgrado) {
				return $v['PostgradoOferta']['postgrado_id'] == $nPostgrado ;
			});
			foreach ($aCursos as $key ) {
				$sSeccion    = $key['PostgradoCurso']['seccion'];
				$nPeriodoId  = $key['PostgradoCurso']['postgrado_periodo_id'];
				$nTrayectoId = $key['PostgradoCurso']['postgrado_trayecto_id'];
				$nMateriaId  = $key['PostgradoCurso']['postgrado_asignatura_id'];
				foreach ($key['PostgradoCursoParticipante'] as $participante) {
					$nParticipanteId = $participante['participante_id'];
					$sCalificacion = $participante['calificacion'];
					$sCalificador = $participante['calificador'];
					$aSituacion = $this->SituacionParticipante->getForConditions(
						$nPostgrado,$nParticipanteId,$nTrayectoId,$nMateriaId
					);
					if( strlen($sCalificacion) > 0 ){
						$nCont++;
						$this->SituacionParticipante->read(null, $aSituacion['SituacionParticipante']['id']);
						$this->SituacionParticipante->set(array(
							'postgrdo_periodo_id' => $nPeriodoId,
							'seccion' => $sSeccion,
							'responsable' => $sCalificador,
							'calificacion' => $sCalificacion
						));
						if ( !$this->SituacionParticipante->save() ) {
							$lResult = false;
							break;
						}
					}
				}
				if (!$lResult) {
					$this->Flash->error('Error en el proceso');
					break;
				}
			}
			if ( $lResult && ( $nCont > 0 ) ) {
				$this->Flash->success('Proceso completo...');
			}			
		}
		return $this->redirect( array('controller' => 'procesos', 'action' => 'postgrados') );
	}

	public function calcularindice(){
		if ($this->request->is('post')) {
			if ( !empty($this->request->data['sede_id']) ) {
				$aOptions = array(
					'conditions' => array(
						'EstudiantePrograma.sede_id' => $this->request->data['sede_id'],
						'EstudiantePrograma.periodo_id >=' => 149,
						'EstudiantePrograma.activo' => 1
					),
					'recursive' => -1,
					'order'  => array('EstudiantePrograma.programa_id','EstudiantePrograma.estudiante_id'),
				);
				if ( !empty( $this->request->data['programa_id']) ) {
					$aOptions['conditions'] += array(
						'EstudiantePrograma.programa_id' => $this->request->data['programa_id'],
					);
				}		
				$aEstudiantes = $this->EstudiantePrograma->find('all',$aOptions);
				$nIndice = 0;
				$nRecords = count($aEstudiantes);
				if ($nRecords > 0) {
					for ($i=0; $i < $nRecords; $i++) {
						$nIdEstudiante = $aEstudiantes[$i]['EstudiantePrograma']['estudiante_id'];
						$nIdPrograma = $aEstudiantes[$i]['EstudiantePrograma']['programa_id'];
						$nIndice = $this->getPeriodosAcademicos($nIdEstudiante,$nIdPrograma);
						$this->EstudiantePrograma->id = $aEstudiantes[$i]['EstudiantePrograma']['id'];
						$this->EstudiantePrograma->saveField('indice',$nIndice);
						#$progress->increment(1);
						#$progress->draw();
					}

					$this->Flash->success('Indices académicos calculados exitosamente.');
					return $this->redirect(array('controller' => 'pages', 'action' => 'display'));

				} else {
					$this->Flash->info('No se encontraron datos para procesar.');
				}

			} else {

				$this->Flash->error('Seleccione la sede a procesar');
			}
		}
		$aSedes = $this->Sede->getActivas();
		$aCarreras = $this->Carrera->getActivas();
		$aProgramas = $this->Programa->getActivados();
		$this->set(compact('aSedes','aCarreras','aProgramas'));
	}

	private function getPeriodosAcademicos($nIdEstudiante,$nIdPrograma){
		if ( !$this->Estudiante->exists($nIdEstudiante) ) {
			return 0;
		}
		$estudiante = $this->Estudiante->getDatos($nIdEstudiante);
		$aEstudiante = $this->EstudiantePrograma->getEstudianteAndPrograma($nIdEstudiante,$nIdPrograma);
		$aHistorico = array_merge($estudiante['Historico']);
		#$aHistorico = $this->Historico->getHistoricoEstudinate($nIdEstudiante)
		if ( count($aHistorico) == 0) {
			return 0;
		}
		#$aCarreras = array_merge($estudiante['EstudiantePrograma']);
		$aCarreras = $this->Programa->getPrograma($nIdPrograma);;
		$aSituacion = array();
		$aPeriodos  = array();
		$aProgramas = array();
		$aIndices   = array();
		#
		$nProg = 0;
		$aPeriodos  = $this->periodosHistorico($aHistorico);			
		$aResultado = $this->rendimientoHistorico($aHistorico);
		$aProgramas = $aCarreras; //$this->programaHistorico($aEstudiante['EstudiantePrograma']);
		$nProgramas = count($aProgramas);
		#
		while ($nProg < $nProgramas ) {
			$aMaterias = $this->AsignaturaPrograma->getAsignaturas($aProgramas['Programa']['id']);
			$aSituacion[$nProg] = array();
			$aSituacion[$nProg]['Programa'] = $aProgramas;
			$nRows = 0;
			$nAsig = count($aMaterias);
			#
			if( is_array($aMaterias) && count($aMaterias) > 0 ){
				$this->nMinima = $aProgramas['Programa']['nota_minima'];
				while ($nRows < $nAsig) {
					$aSituacion[$nProg]['Asignatura'][$nRows]['trayecto'] = $aMaterias[$nRows]['Trayecto']['codigo'];
					$aSituacion[$nProg]['Asignatura'][$nRows]['grupo']    = $aMaterias[$nRows]['GrupoAsignatura']['codigo'];
					$aSituacion[$nProg]['Asignatura'][$nRows]['codigo']   = $aMaterias[$nRows]['Asignatura']['codigo'];
					$aSituacion[$nProg]['Asignatura'][$nRows]['nombre']   = $aMaterias[$nRows]['Asignatura']['nombre'];
					$aSituacion[$nProg]['Asignatura'][$nRows]['nota_minima'] = $aMaterias[$nRows]['AsignaturaPrograma']['nota_minima'];
					$aSituacion[$nProg]['Asignatura'][$nRows]['creditos'] = $aMaterias[$nRows]['Asignatura']['creditos'];
					$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = '';
					$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = '';
					$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = '';
					$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = '';
					$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = '';
					$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = '';
					$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = '';
					$aSituacion[$nProg]['Asignatura'][$nRows]['convalida']   = $aMaterias[$nRows]['Asignatura']['convalidacion'];
					$aSituacion[$nProg]['Asignatura'][$nRows]['regla_nota']  = $aProgramas['Programa']['nota_minima'];
					$aSituacion[$nProg]['Asignatura'][$nRows]['perido_actual'] = true ;
					$sConvalida = $aMaterias[$nRows]['Asignatura']['convalidacion'];
					#Busco la nota de la asignatura
					$nKey = array_search(
						$aMaterias[$nRows]['AsignaturaPrograma']['asignatura_id'],
						array_column($aResultado,'asignatura_id')
					);
					if($nKey !== false){

						if( intval($aResultado[$nKey]['cursada']) == 1 && $sConvalida == '' ){

							$sNota = str_replace(' ','',$aResultado[$nKey]['calificacion']);
							$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = $sNota == 'A' ? $sNota : round($sNota);
							$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = $aResultado[$nKey]['enletras'];
							$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = $aResultado[$nKey]['cursada'];
							$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = $aResultado[$nKey]['periodo'];
							$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = $aResultado[$nKey]['lapso'];
							$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = $aResultado[$nKey]['seccion'];
							$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = $aResultado[$nKey]['responsable'];
							$aSituacion[$nProg]['Asignatura'][$nRows]['convalida']   = $aResultado[$nKey]['convalida'];

						} elseif( intval($aResultado[$nKey]['cursada']) >= 1 && $sConvalida != '') {

							$aNotas = $this->ultimaNota($aMaterias[$nRows]['Asignatura']['codigo'],$aResultado);

							if( is_array($aNotas) && count($aNotas) > 0 ){

								if( $aNotas['calificacion'] == 'A' || $aNotas['calificacion'] >= $this->nMinima){

									$sNota = str_replace(' ','',$aNotas['calificacion']);
									$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = $sNota == 'A' ? $sNota : round($sNota);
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
											if( $aNotas['calificacion'] == 'A' || $aNotas['calificacion'] >= $this->nMinima){
												$sNota = str_replace(' ','',$aNotas['calificacion']);
												$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = $sNota == 'A' ? $sNota : round($sNota);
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
								$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = $sNota == 'A' ? $sNota : round($sNota);
								$aSituacion[$nProg]['Asignatura'][$nRows]['enletras']    = $aNotas['enletras'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['cursada']     = $aNotas['cursada'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['periodo']     = $aNotas['periodo'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['lapso']       = $aNotas['lapso'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['seccion']     = $aNotas['seccion'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['responsable'] = $aNotas['responsable'];
								$aSituacion[$nProg]['Asignatura'][$nRows]['convalida']   = $aNotas['convalida'];
							}
						}

					} else {
							
						if( $sConvalida !== ''){

							$sValues = str_replace(array(',',' o '),';',$sConvalida);
							$aConvalida = explode(';',$sValues);

							foreach($aConvalida as $key => $sValue) {
								$aNotas = $this->ultimaNota($sValue,$aResultado);
								if( is_array($aNotas) && count($aNotas) > 0 ){										
									$sNota = str_replace(' ','',$aNotas['calificacion']);
									$aSituacion[$nProg]['Asignatura'][$nRows]['nota']        = $sNota == 'A' ? $sNota : round($sNota);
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
		//pr($aIndices);exit();
		return isset($aIndices[0][1]) ? $aIndices[0][1] : 0;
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
			if( false === array_search($nId,array_column($aTemp,'id'))) {
				$aTemp[$nCont] = $key['Programa'];
				$nCont++;
			}
		}
		return $aTemp;
	}

	private function ultimaNota($uValue,$aValues){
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

}