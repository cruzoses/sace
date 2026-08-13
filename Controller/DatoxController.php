<?php
App::uses('AppController', 'Controller');

class DatosController extends AppController {

    public $uses = array(
		'Estudiante','Historico','Periodo','Trayecto','Programa','Asignatura','AsignaturaPrograma'
	);
	public $paginate = array('limit' => 10);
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
    public function lista(){
		$this->Estudiante->recursive = -1;
		$this->Prg->commonProcess();
		$this->Paginator->settings['fields'] = array(
			'Estudiante.id','Estudiante.cedula','Estudiante.nombres',
			'Estudiante.apellidos','Estudiante.expediente'
		);
		$this->Paginator->settings['conditions'] = $this->Estudiante->parseCriteria($this->Prg->parsedParams());
		$this->Paginator->settings['order'] = array('Estudiante.cedula' => 'ASC');
		if( empty( $this->Paginator->settings['conditions'] ) ) {
			$this->Flash->info('Utiliza los campos del formulario de para iniciar la busqueda');
			return $this->redirect(array('action' => 'index'));
		}		
		$this->set('estudiantes', $this->Paginator->paginate());
        if( sizeof( $this->viewVars['estudiantes'] ) == 1 ) {			
			return $this->redirect(array('action' => 'view',$this->viewVars['estudiantes'][0]['Estudiante']['id']) );
		}
    }
	public function view($id = null) {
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
	public function historico($id = null) {
		if (!$this->Estudiante->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array('CONSULTA','CONSULTA EL HISTORICO DEL ESTUDIANTE ID No '.$id);
		$this->createTraza($aTraza);
		$this->Estudiante->recursive = 0;
		$options = array('conditions' => array('Estudiante.' . $this->Estudiante->primaryKey => $id));
		$this->set('estudiante', $this->Estudiante->find('first', $options));
		$historicos = $this->Historico->find('all',array(
			'conditions' => array(
				'Historico.estudiante_id' => $id
			),
			'order' => array('Historico.periodo_id' => 'ASC') 
		));
		$this->set( compact('historicos') );
	}
	public function programas($id = null) {

		if ( !$this->Estudiante->exists($id) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array('CONSULTA','CONSULTA LA INFORMACION DE LOS PROGRAMAS DEL ESTUDIANTE ID No '.$id);
		$this->createTraza($aTraza);
		$this->Estudiante->recursive = 0;
		$options = array('conditions' => array('Estudiante.' . $this->Estudiante->primaryKey => $id));
		$this->set('estudiante', $this->Estudiante->find('first', $options));
		$this->set('programas',$this->Estudiante->EstudiantePrograma->find('all',array(
			'conditions' => array('EstudiantePrograma.estudiante_id' => $id)))
		);
		$this->set('aPeriodos',$this->Periodo->find('list',array(
			'conditions' => array('Periodo.activo' => 1),
			'recursive' => -1,
			'fields' => array('Periodo.id','Periodo.name'),
			'order' => array('Periodo.id' => 'DESC')
		)));
		$this->set('aMaterias',array());
	}
	public function evaluaciones($id = null){
		$this->Flash->info('En construcción.');
		return $this->redirect(array('action' => 'view',$id));
	}
	public function situacion($id=null){
		if ( !$this->Estudiante->exists($id) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$estudiante = $this->Estudiante->getDatos($id);		
		$aHistorico = array_merge($estudiante['Historico']);
		$aEvaluadas = array();
		$nLen = count($aHistorico);
		for ($i=0; $i<$nLen; $i++){
			$aEvaluadas[$i] = $aHistorico[$i]['Asignatura'];
		}
		//$aEvaluadas = array_merge($estudiante['Historico']['Asignatura']);		
		if( count($aHistorico) > 0 ){
			$aProgramas = $this->programaHistorico($estudiante['EstudiantePrograma']);
			$aPeriodos  = $this->periodoHistorico($aHistorico);
			$aResultado = $this->rendimientoHistorico($aHistorico);
			$aRegistros = array_count_values(array_column($aHistorico,'asignatura_id'));
			$aCursadas  = array_count_values(array_column($aResultado,'asignacodigo'));
			$aSituacion = array();
			$aIndices   = array();
			$nProg = 0;
			$nKeys = count($aProgramas) - 1;
			$aSituacion['Estudiante']['id']     = $id;
			$aSituacion['Estudiante']['cedula'] = $estudiante['Estudiante']['cedula'];
			$aSituacion['Estudiante']['name']   = $estudiante['Estudiante']['name'];
			do {
				$nId = $aProgramas[$nProg]['id'];
				$aPrograma = $this->Programa->getPrograma($nId);
				$aMaterias = $this->AsignaturaPrograma->getAsignaturas($nId);
				$aSituacion[$nProg] = array();
				$aSituacion[$nProg]['Programa']['id']          = $aPrograma['Programa']['id'];
				$aSituacion[$nProg]['Programa']['codigo']      = $aPrograma['Programa']['codigo'];
				$aSituacion[$nProg]['Programa']['nombre']      = $aPrograma['Programa']['nombre'];
				$aSituacion[$nProg]['Programa']['name']        = $aPrograma['Programa']['name'];
				$aSituacion[$nProg]['Programa']['nota_minima'] = $aPrograma['Programa']['nota_minima'];
				$nAsig = 0;
				$nMate = count($aMaterias) - 1;
				do {
					$nAsignaturaId = $aMaterias[$nAsig]['AsignaturaPrograma']['asignatura_id'];
					$aColumn       = array_column($aResultado,'asignatura_id');
					$aSituacion[$nProg]['Asignatura'][$nAsig]['carrera']       = $aPrograma['Programa']['id'];
					$aSituacion[$nProg]['Asignatura'][$nAsig]['programa']      = $aPrograma['Programa']['codigo'];
					$aSituacion[$nProg]['Asignatura'][$nAsig]['trayecto']      = $aMaterias[$nAsig]['Trayecto']['codigo'];
					$aSituacion[$nProg]['Asignatura'][$nAsig]['grupo']         = $aMaterias[$nAsig]['GrupoAsignatura']['codigo'];
					$aSituacion[$nProg]['Asignatura'][$nAsig]['asignatura_id'] = $nAsignaturaId;
					$aSituacion[$nProg]['Asignatura'][$nAsig]['codigo']        = $aMaterias[$nAsig]['Asignatura']['codigo'];
					$aSituacion[$nProg]['Asignatura'][$nAsig]['nombre']        = $aMaterias[$nAsig]['Asignatura']['nombre'];
					$aSituacion[$nProg]['Asignatura'][$nAsig]['creditos']      = $aMaterias[$nAsig]['Asignatura']['creditos'];
					$aSituacion[$nProg]['Asignatura'][$nAsig]['convalida']     = $aMaterias[$nAsig]['Asignatura']['convalidacion'];
					$aSituacion[$nProg]['Asignatura'][$nAsig]['cursada']       = 1;
					$nIdx = array_search($nAsignaturaId,$aColumn,true);
					if ( ( $nIdx !== '' ) && ( $aResultado[$nIdx]['asignatura_id'] === $aSituacion[$nProg]['Asignatura'][$nAsig]['asignatura_id'] ) ) {
						$aSituacion[$nProg]['Asignatura'][$nAsig]['periodo_id'] = $aResultado[$nIdx]['periodo_id'];
						$aSituacion[$nProg]['Asignatura'][$nAsig]['seccion']    = trim($aResultado[$nIdx]['seccion']);
						$aSituacion[$nProg]['Asignatura'][$nAsig]['nota']       = trim($aResultado[$nIdx]['calificacion']);
						$aSituacion[$nProg]['Asignatura'][$nAsig]['periodo']    = trim($aResultado[$nIdx]['periodo']);
						$aSituacion[$nProg]['Asignatura'][$nAsig]['lapso']      = trim($aResultado[$nIdx]['lapso']);
						$aSituacion[$nProg]['Asignatura'][$nAsig]['responsable'] = trim($aResultado[$nIdx]['responsable']);
					} else {
						$aSituacion[$nProg]['Asignatura'][$nAsig]['periodo_id'] = '';
						$aSituacion[$nProg]['Asignatura'][$nAsig]['seccion']    = '';
						$aSituacion[$nProg]['Asignatura'][$nAsig]['nota']       = '';
						$aSituacion[$nProg]['Asignatura'][$nAsig]['periodo']    = '';
						$aSituacion[$nProg]['Asignatura'][$nAsig]['lapso']      = '';
						$aSituacion[$nProg]['Asignatura'][$nAsig]['responsable'] = '';
					}
					$aSituacion[$nProg]['Asignatura'][$nAsig]['nota_minima'] = $aMaterias[$nAsig]['AsignaturaPrograma']['nota_minima'];
					$aSituacion[$nProg]['Asignatura'][$nAsig]['convalida']   = $aMaterias[$nAsig]['Asignatura']['convalidacion'];
					if ( array_key_exists($nAsignaturaId,$aRegistros) && (int) $aRegistros[$nAsignaturaId] > 1 ) {
						$aKeys = array_keys($aResultado,$nAsignaturaId);
						$aTemp = $this->ultimaNota($id,$nAsignaturaId);
						$aSituacion[$nProg]['Asignatura'][$nAsig]['nota']       = trim($aTemp['nota']);
						$aSituacion[$nProg]['Asignatura'][$nAsig]['seccion']    = trim($aTemp['seccion']);
						$aSituacion[$nProg]['Asignatura'][$nAsig]['periodo_id'] = trim($aTemp['periodo_id']);						
						$nPeriodoId = $aTemp['periodo_id'];
						$nKey = array_search($nPeriodoId,array_column($aPeriodos,'id'));
						$aSituacion[$nProg]['Asignatura'][$nAsig]['periodo'] = $aPeriodos[$nKey]['codigo'];
						$aSituacion[$nProg]['Asignatura'][$nAsig]['lapso']   = $aPeriodos[$nKey]['nombre'];
						$aSituacion[$nProg]['Asignatura'][$nAsig]['cursada'] = $aRegistros[$nAsignaturaId];
					}
					$sCodigoAsig = $aSituacion[$nProg]['Asignatura'][$nAsig]['codigo'];
					if ( $aSituacion[$nProg]['Asignatura'][$nAsig]['convalida'] !== '' ) {
						if( empty( $aSituacion[$nProg]['Asignatura'][$nAsig]['nota'] ) ){
							$aTemp = explode(';',$aSituacion[$nProg]['Asignatura'][$nAsig]['convalida']);
							foreach ($aTemp as $key => $sValue) {
								$aMatriz = array_keys($aResultado, $sValue);
								pr($aMatriz);exit;
								$nVal = array_search( $sValue,array_column($aResultado,'asignacodigo') );
								if( ( $nVal !== '' ) ){
									if( $aCursadas[$sValue] == 1 ){
										$aSituacion[$nProg]['Asignatura'][$nAsig]['nota']    = trim($aResultado[$nVal]['calificacion']);
										$aSituacion[$nProg]['Asignatura'][$nAsig]['seccion'] = trim($aResultado[$nVal]['seccion']);
										$aSituacion[$nProg]['Asignatura'][$nAsig]['responsable'] = trim($aResultado[$nVal]['responsable']);
										$nKey = array_search($aResultado[$nVal]['periodo_id'],array_column($aPeriodos,'id'));
										$aSituacion[$nProg]['Asignatura'][$nAsig]['periodo'] = $aPeriodos[$nKey]['codigo'];
									} else {
										$aFilter = filter_var_array($aResultado,$sValue);
										print_r($aFilter);exit;
										print_r( array_filter( $aResultado, function($k){
											return $k == 'asignacod';
										}, ARRAY_FILTER_USE_KEY ) );
									}
								}
								/*$aResult = $this->convalida($id,trim($sValue));
								if( ( is_array($aResult) ) && ( array_key_exists('periodo_id',$aResult) ) ){
									if( trim($aResult['nota']) !== ''){
										$aSituacion[$nProg]['Asignatura'][$nAsig]['nota']    = trim($aResult['nota']);
										$aSituacion[$nProg]['Asignatura'][$nAsig]['seccion'] = trim($aResult['seccion']);
										$aSituacion[$nProg]['Asignatura'][$nAsig]['responsable'] = trim($aResult['responsable']);
										$nKey = array_search($aResult['periodo_id'],array_column($aPeriodos,'id'));
										$aSituacion[$nProg]['Asignatura'][$nAsig]['periodo'] = $aPeriodos[$nKey]['codigo'];
									}
								}*/
							}
						}
					}
					$aSituacion[$nProg]['Asignatura'][$nAsig]['letras'] = strtoupper($this->notaenletras($aSituacion[$nProg]['Asignatura'][$nAsig]['nota']));
					$nAsig++;
				} while ($nAsig <= $nMate);
				$aIndices[$nProg] = $this->indiceAcademico($aSituacion[$nProg],$aResultado);
				$this->updateProgramaHistorico($aSituacion[$nProg],$aResultado);
				$nProg++;			
			} while ($nProg <= $nKeys);
			$aProgramas = $this->Estudiante->getProgramas($id);
			$this->set(compact('estudiante','aSituacion','aHistorico','aProgramas','nKeys','aIndices'));
		} else {
			$this->Flash->info("El estudiante no tiene calificaciones registradas");
			return $this->redirect(array('action' => 'view',$id));
		}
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
	
			$sQuery .= "WHERE Historico.estudiante_id = {$nEstudiante} ORDER BY Historico.id";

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
	private function indiceAcademico($aSituacion,$aResultado){
		$nFactor = 0; $nIndice = 0; $nTotCre = 0;
		$sString = "/^(\d+|\d+\.\d+)$/";
		foreach ($aSituacion['Asignatura'] as $keyA ) {
			$nValue = $keyA['asignatura_id'];
			foreach ($aResultado as $key) {				
				if( $key['asignatura_id'] == $nValue ){
					$nTotCre += $key['creditos'];
					if( ( $key['calificacion'] != '00' ) && ( preg_match($sString,$key['calificacion'] ) ) ){
						$nFactor += $key['creditos'];
						$nIndice += $key['creditos'] * $key['calificacion'];
					}
				}
			}
		}
		return $aRetVal = array($nTotCre, $nIndice > 0 ? $nIndice / $nFactor : 0);
	}
	private function updateProgramaHistorico($aSituacion,$aResultado){		
		return true;
	}
	private function ultimaNota($nEstudiante,$nAsignatura){
		$aRetVal = array();
		$aNota = $this->Historico->getUltimaNota($nEstudiante,$nAsignatura);
		if ($aNota) {
			$aRetVal['periodo_id'] = $aNota[0][0]['periodo_id'];
			$aRetVal['seccion']    = $aNota[0][0]['seccion'];
			$aRetVal['nota']       = $aNota[0][0]['nota'];
		}
		return $aRetVal;
	}
	private function programaHistorico($aHistorial = array()){
		$nCont = 0;
		$aTemp = array();
		foreach ($aHistorial as $key) {
			$nId = $key['Programa']['id'];
			if( false === array_search($nId,array_column($aTemp,'id'))) {
				$aTemp[$nCont]['id']          = trim($key['Programa']['id']);
				$aTemp[$nCont]['codigo']      = trim($key['Programa']['codigo']);
				$aTemp[$nCont]['nombre']      = trim($key['Programa']['nombre']);
				$aTemp[$nCont]['nota_minima'] = trim($key['Programa']['nota_minima']);
				$nCont++;
			}
		}
		return $aTemp;
	}
	private function periodoHistorico($aHistorial = array()){
		$nCont = 0;
		$aTemp = array();
		foreach ($aHistorial as $key) {
			$nId = $key['Periodo']['id'];
			if( false === array_search($nId,array_column($aTemp,'id'))) {
				$aTemp[$nCont]['id']     = $key['Periodo']['id'];
				$aTemp[$nCont]['codigo'] = $key['Periodo']['codigo'];
				$aTemp[$nCont]['nombre'] = $key['Periodo']['nombre'];
				$nCont++;
			}
		}
		return $aTemp;
	}
	private function rendimientoHistorico($aHistorial = array()){
		$nCont = 0;
		$aTemp = array();		
		foreach ($aHistorial as $key) {			
			$aTemp[$nCont]['id']            = $aHistorial[$nCont]['id'];
			$aTemp[$nCont]['estudiante_id'] = $aHistorial[$nCont]['estudiante_id'];
			$aTemp[$nCont]['periodo_id']    = $aHistorial[$nCont]['periodo_id'];
			$aTemp[$nCont]['asignatura_id'] = $aHistorial[$nCont]['asignatura_id'];
			$aTemp[$nCont]['asignacodigo']  = $aHistorial[$nCont]['Asignatura']['codigo'];
			$aTemp[$nCont]['creditos']      = $aHistorial[$nCont]['Asignatura']['creditos'];
			$aTemp[$nCont]['seccion']       = $aHistorial[$nCont]['seccion'];
			$aTemp[$nCont]['calificacion']  = $aHistorial[$nCont]['calificacion'];
			$aTemp[$nCont]['responsable']   = $aHistorial[$nCont]['responsable'];
			$aTemp[$nCont]['periodo']       = $aHistorial[$nCont]['Periodo']['codigo'];
			$aTemp[$nCont]['lapso']         = $aHistorial[$nCont]['Periodo']['nombre'];
			$aTemp[$nCont]['creditos']      = $aHistorial[$nCont]['Asignatura']['creditos'];
			$nCont++;
		}
		return $aTemp;
	}
	private function convalida($nIdEstudiante,$sCodigo){
		$aRetVal = array();
		$aValues = $this->Asignatura->getByCodigo($sCodigo);
		if ( (is_array($aValues) ) && (count($aValues) > 0 ) ) {
			$aTemp = $this->Historico->getUltimaNota($nIdEstudiante,$aValues['Asignatura']['id']);
			if ( ( is_array($aTemp) ) && (!empty($aTemp)) ) {
				$aRetVal = array_merge($aTemp[0][0]);
			}
		}
		return $aRetVal;
	}
}