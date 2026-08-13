<?php

App::uses('AppController', 'Controller');
App::uses('CakeTime', 'Utility');
App::uses('CakeNumber', 'Utility');
App::import('Vendor','Cezpdf',array('file' => 'Cezpdf' .DS. 'XCezpdf.php'));
App::import('Vendor', 'PHPExcel');

if (!defined('DIR_REPORT')) {
	define('DIR_REPORT', WWW_ROOT . "files" .DS. "reportes" .DS);
}
class ReportesController extends AppController {

    public $uses = array(
		'Asignatura','Carrera','Curso','Docente','Periodo','Programa','Estudiante','Trayecto',
		'EstudianteCurso','EstudiantePrograma','Municipio','AsignaturaPrograma','Historico',
		'Acto', 'Graduando', 'Oferta','Sede', 'PostgradoCurso', 'PostgradoCursoParticipante'
	);

	private $cTitulo, $sTitle, $cOutPut;
	private $sDocente, $sPeriodo, $sAsignatura;
	private $cOutDir = DIR_REPORT;

	private $aConfig = array(
		'showHeadings'  => 1,
		'fontSize'      => 8,
		'titleFontSize' => 10,
		'showLines'     => 1,
		'shaded'        => 0,
		'shadeCol2'     => array(0.9,0.9,0.9),
		'width'         => 500,
		'maxWidth'      => 500,
		'xOrientation'  => 'center',
		'outerLineThickness' => 0.5,
		'innerLineThickness' => 0.5,
	);

	public function beforeFilter() 
	{
		parent::beforeFilter();
		if ( ! is_dir( $this->cOutDir ) ) 
		{
            if( !mkdir($this->cOutDir, 0777, true) )
			{
				$this->Flash->error('Error al crear el destino del reporte. Inténtalo de nuevo.');
				return $this->redirect( Router::url('/'));
			}
        }
	}

	public function isAuthorized($user)
	{

		if( $user['rol_id'] <= 3 ) {

			return true;

		} elseif( $user['rol_id'] == 5 || $user['rol_id'] == 6 ){

			$aLista = array('planevaluacion','notasdecurso');
			if(in_array( $this->action, $aLista )){
				return true;
			}

		} elseif( $user['rol_id'] == 8 ){

			$aLista = array('inscripcion','inscripciones');
			if(in_array( $this->action, $aLista )){
				return true;
			}			

		} else {
			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}
		return parent::isAuthorized($user);
	}

	public function cursos()
	{

		if ($this->request->is('post')) 
		{			
			if( !empty( $this->request->data['periodo_id'] ) )
			{
				App::uses('ReporteCursos', 'Report');
				$oReport = new ReporteCursos($this->request->data);
				if ( $oReport->createReport() == false) {
					$this->Flash->info('No hay información que reportar');
				}
			}
			$this->Flash->info('Seleccione al menos un período');
		}

		$aPeriodos = $this->Periodo->getActivos();
		$aProgramas = $this->Programa->getActivos(-1);
		$aTrayectos = $this->Trayecto->getActivos(-1);
		$aSedes = $this->Sede->getActivas();

		$this->set(compact('aPeriodos','aProgramas','aSedes','aTrayectos'));
	}

	public function cursos_excel() 
	{
		// 1. Desactivar el renderizado automático de la vista (.ctp) de CakePHP
		$this->autoRender = false;

		// 2. Obtener los parámetros de búsqueda desde la URL (?nPeriodo=X...)
		$nPeriodo  = isset($this->request->query['nPeriodo'])  ? $this->request->query['nPeriodo']  : null;
		$nSede     = isset($this->request->query['nSede'])     ? $this->request->query['nSede']     : null;
		$nPrograma = isset($this->request->query['nPrograma']) ? $this->request->query['nPrograma'] : null;
		$nTrayecto = isset($this->request->query['nTrayecto']) ? $this->request->query['nTrayecto'] : null;

		// 3. Realizar las consultas a la base de datos
		$aPrograma = $this->Programa->findById($nPrograma);
		$aCarrera = $this->Carrera->findById($aPrograma['Programa']['carrera_id']);
		$aResult   = $this->EstudianteCurso->find('all', array(
			'conditions' => array(
				'EstudianteCurso.periodo_id'  => $nPeriodo,
				'EstudianteCurso.sede_id'     => $nSede,
				'EstudianteCurso.programa_id' => $nPrograma,
			),
			'recursive' => -1,
			'fields' => array(
				'Estudiante.cedula',
				'Estudiante.nombres',
				'Estudiante.apellidos',
				'Programa.nombre',
				'Curso.seccion',
				'Trayecto.nombre'
			),
			'joins' => array(
				array(
					'table' => 'estudiantes',
					'alias' => 'Estudiante',
					'type' => 'INNER',
					'conditions' => array('Estudiante.id = EstudianteCurso.estudiante_id')
				),
				array(
					'table' => 'programas',
					'alias' => 'Programa',
					'type' => 'INNER',
					'conditions' => array('Programa.id = EstudianteCurso.programa_id')
				),
				array(
					'table' => 'cursos',
					'alias' => 'Curso',
					'type' => 'INNER',
					'conditions' => array('Curso.id = EstudianteCurso.curso_id AND Curso.sede_id = ' . $nSede . ' AND Curso.trayecto_id = ' . $nTrayecto)
				),
				array(
					'table' => 'trayectos',
					'alias' => 'Trayecto',
					'type' => 'INNER',
					'conditions' => array('Trayecto.id = Curso.trayecto_id')
				),
				array(
					'table' => 'sedes',
					'alias' => 'Sede',
					'type' => 'INNER',
					'conditions' => array('Sede.id = Curso.sede_id')
				),
			),
			'group' => array('EstudianteCurso.estudiante_id'), // Evita duplicados si un estudiante tiene varias asignaturas
			'order' => array('Curso.seccion', 'Estudiante.apellidos', 'Estudiante.nombres')
		));

		if( empty($aResult) ) {
			$this->Flash->info('No hay información que reportar para los criterios seleccionados.');
			return $this->redirect( Router::url('/reportes/cursos'));
		}

		// ==========================================
		// IMPLEMENTACIÓN DEL COMPONENTE PHPEXCEL
		// ==========================================

		// A. Inicializar la hoja de cálculo y definir fuente global
		$this->PhpExcel->createWorksheet()
			->setDefaultFont('Calibri', 11)
			->setSheetName('Reporte de Cursos');

		// B. Agregar información o un título superior (Opcional)
		// addData() escribe un arreglo plano fila por fila desde el offset (columna) indicado
		$nombrePnf = !empty($aPrograma) ? $aPrograma['Programa']['nombre'] : 'N/A';
		$sCarrera = !empty($aCarrera) ? $aCarrera['Carrera']['nombre'] : 'N/A';

		$this->PhpExcel->addData(array('REPORTE DE CURSOS Y ESTUDIANTES'), 'A');
		$this->PhpExcel->addData(array('CARRERA: ' . $sCarrera), 'A');
		$this->PhpExcel->addData(array('P.N.F.: ' . $nombrePnf), 'A');

		// (Las filas afectadas son la 1, 2 y 3 basándonos en el orden de addData)
        $objPHPExcel = $this->PhpExcel->getWorkbook();
        //$sheet = $objPHPExcel->getActiveSheet();
		$sheet = $this->PhpExcel->getActiveSheet();

		// Rango de filas que acabamos de escribir (de la 1 a la 3)
        $filasEncabezado = array(1, 2, 3);

		foreach ($filasEncabezado as $fila) {
            // Aplicamos la alineación "Centrar en la selección" desde la B hasta la F
            $sheet->getStyle("B{$fila}:F{$fila}")
                  ->getAlignment()
                  ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER_CONTINUOUS);
            
            // Opcional: Si quieres que el título principal (fila 1) sea negrita
            if ($fila === 1) {
                $sheet->getStyle("B{$fila}")->getFont()->setBold(true);
            }
        }
		
		$this->PhpExcel->setRow(5); // Mover el puntero a la fila 5 para separar el encabezado de la tabla

		// C. Definir la cabecera de la tabla (addTableHeader)
		// El formato pide un arreglo por columna con llaves: label, width, filter, wrap.
		// El segundo parámetro configura estilos (offset de inicio, fuente, tamaño, negrita, etc.)
		$tablaCabecera = array(
			array('label' => 'Cédula', 'width' => 15, 'filter' => true),
			array('label' => 'Nombres', 'filter' => true),
			array('label' => 'Apellidos', 'filter' => true),
			array('label' => 'Sección', 'filter' => true),
			array('label' => 'Trayecto', 'filter' => true)
		);
		
		$configCabecera = array(
			'offset' => 'A',     // Comienza en la columna A
			'bold'   => true,    // Texto en negrita
			'size'   => 12       // Tamaño de fuente un poco más grande para la cabecera
		);

		$this->PhpExcel->addTableHeader($tablaCabecera, $configCabecera);

		// D. Recorrer los resultados e insertar las filas de datos (addTableRow)
		foreach ($aResult as $fila) {
			// Estructura las columnas con el orden exacto de la cabecera definida arriba
			$datosFila = array(
				$fila['Estudiante']['cedula'],
				$fila['Estudiante']['nombres'],
				$fila['Estudiante']['apellidos'],
				$fila['Curso']['seccion'],
				$fila['Trayecto']['nombre']
			);
			
			$this->PhpExcel->addTableRow($datosFila);
		}

		// E. Cerrar la tabla (addTableFooter)
		// Este método es crucial: aplica los filtros automáticos y calcula el tamaño "Auto" de las columnas
		$this->PhpExcel->addTableFooter();

		// F. Enviar archivo directamente al navegador para su descarga (.xlsx)
		//$nombreArchivo = 'Reporte_Cursos_' . date('Ymd_His') . '.xlsx';
		$nombreArchivo = Trim($nombrePnf) . date('Ymd_His') . '.xlsx';
		$rutaCompleta = DIR_REPORT . $nombreArchivo;

		// 1. PASO UNO: Guardar el archivo físicamente en el servidor
        $this->PhpExcel->save($rutaCompleta);

		// 2. PASO DOS: Forzar la descarga automática del archivo recién guardado utilizando CakeResponse
        $this->response->file($rutaCompleta, array(
            'download' => true,
            'name' => $nombreArchivo
        ));
		return $this->response;
		//$this->PhpExcel->output(DIR_REPORT . $nombreArchivo);
		//return $this->redirect(array('action' => 'cursos'));
	}	

	public function constancia($nIdEstudiante = null, $nIdPrograma = null)
	{

		if ( !$this->Estudiante->exists($nIdEstudiante) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ( !$this->Programa->exists($nIdPrograma) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if( $this->request->is('post')){			
			App::uses('ConstanciaEstudio', 'Report');
			$oReport = new ConstanciaEstudio($this->request->data);
			$this->set('sFileName',$oReport->createReport());
		}

		$aEstudiante = $this->Estudiante->getDatos($nIdEstudiante,0);
		$aProgramas = $this->Programa->getPrograma($nIdPrograma);
		$aTrayectos = $this->Trayecto->getActivos();
		$aPeriodos = $this->Periodo->getActivos();
		$this->set(compact('nIdEstudiante','nIdPrograma','aEstudiante','aProgramas','aTrayectos','aPeriodos'));
	}

	public function asistencia($nIdEstudiante = null, $nIdPrograma = null)
	{

		if ( !$this->Estudiante->exists($nIdEstudiante) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ( !$this->Programa->exists($nIdPrograma) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		if( $this->request->is('post')){			
			App::uses('ConstanciaAsistencia', 'Report');
			$oReport = new ConstanciaAsistencia($this->request->data);
			$this->set('sFileName',$oReport->createReport());
		}

		$aEstudiante = $this->Estudiante->getDatos($nIdEstudiante,0);
		$aProgramas = $this->Programa->getPrograma($nIdPrograma);
		$aTrayectos = $this->Trayecto->getActivos();
		$aPeriodos = $this->Periodo->getActivos();
		$sPeriodo = '';
		$this->set(compact('nIdEstudiante','nIdPrograma','aEstudiante','aProgramas','aTrayectos','aPeriodos','sPeriodo'));
	}

	public function constanciainscripcion($id = null, $lShow = true)
	{

		if( null == $id){
			return $this->redirect(array('controller' => 'Estudiantes', 'action' => 'index'));
		}

		$aDatos = $this->Estudiante->find('first',array(
			'conditions' => array('Estudiante.id' => $id)
		));

		App::uses('ConstanciaInscripcion', 'Report');
		$oReport = new ConstanciaInscripcion($aDatos);
		$this->set('sFileName',$oReport->createReport());
		if($lShow){
			$this->Flash->success("Los datos fueron grabados correctamente.");
		}

	}

	public function listaperiodos()
	{
		if( $this->Periodo->find('count') < 1 ){
			$this->Flash->info('No hay datos para imprimir');
			return $this->redirect(Router::url('/'));
		}
		App::uses('ReportePeriodos', 'Report');
		$oReport = new ReportePeriodos();
		$this->set('sFileName',$oReport->createReport());
		$aTraza = array(
			'REPORTE',
			'GENERA EL REPORTE DE PERIODOS ACADEMICOS'
		);
		$this->createTraza($aTraza);
	}

    public function listamaterias()
	{
		if( $this->Asignatura->find('count') < 1 ){
			$this->Flash->info('No hay datos para imprimir');
			return $this->redirect(Router::url('/'));
		}
		App::uses('ReporteAsignaturas', 'Report');
		$oReport = new ReporteAsignaturas();
		$this->set('sFileName',$oReport->createReport());
		$aTraza = array(
			'REPORTE',
			'GENERA EL REPORTE DE ASIGNATURAS'
		);
		$this->createTraza($aTraza);
    }

	public function listarmallas()
	{
		if ($this->request->is('post')) {
			if( !empty($this->request->data) ){
				$nId = $this->request->data['programa_id'];
				App::uses('ReporteMallas','Report');
				$oReport = new ReporteMallas($nId);
				$this->set('sFileName',$oReport->createReport());
				$this->render('listamallas');
			}
		}
		$aProgramas = $this->Programa->getActivos();
		$this->set(compact('aProgramas'));
	}

	public function listamallas($aData=array())
	{
		if (null !== $id) {
			var_dump($id);
			App::uses('ReporteMallas','Report');
			$oReport = new ReporteMallas($id);
			$this->set('sFileName',$oReport->createReport());
		} else {
			return $this->redirect(array('action' => 'listarmallas'));
		}
	}

    public function listacarreras()
	{
        $aCarreras = $this->Carrera->find('all',array(
			'recursive' => -1,
			'fields' => array(
				'Carrera.codigo',
				'Carrera.nombre',
				'Carrera.titulo',
				'Carrera.activa'
			),
			'order' => array('Carrera.id' => 'asc')
		));
		if( empty($aCarreras) ) {
			$this->Flash->error('No hay información para mostrar.');
			return $this->redirect( Router::url('/'));
		}

        $aColumns = array(
            'codigo'    => '<b>CODIGO</b>',
            'nombre'    => '<b>NOMBRE DE LA CARRERA</b>',
			'titulo'    => '<b>TITULO QUE OTORGA</b>',
			'condicion' => '<b>CONDICION</b>'
        );

		$nCont = 0;
		foreach ($aCarreras as $key ) {
			$aData[ $nCont ] = array(
				'codigo'    => $key['Carrera']['codigo'],
				'nombre'    => $key['Carrera']['nombre'],
				'titulo'    => $key['Carrera']['titulo'],
				'condicion' => $key['Carrera']['titulo'] ? 'ACTIVA' : 'INACTIVA',
			);
			$nCont ++;
		}

		$this->cTitulo = 'LISTA DE CARRERAS';

		try {
			$this->checkbuffer();
            $oPdf = new Cezpdf('LETTER','portrait');
			$oPdf->tempPath = TMP;
            $oPdf->selectFont('Helvetica');
			$oPdf->ezSetCmMargins(3.3,2.5,2,2);
			$this->encabezado($oPdf);
			$oPdf->ezStartPageNumbers(540,50,8,'','',1);
            
			$oPdf->ezTable( $aData, $aColumns,'', $this->aConfig);
			$oPdf->ezStopPageNumbers(1,1);

			$aOptions = array(
				'compress' => 0, 
				'download' => 1,
				'Accept-Ranges' => 1,
				'Content-Disposition' => AuthComponent::user('username').'_'.'listado_de_carreras.pdf'
			);

			$aTraza = array(
				'REPORTE',
				'GENERÓ EL REPORTE DE PERÍODOS ACADÉMICOS' 
			);
			$this->createTraza($aTraza);

			$this->cOutPut = $oPdf->ezOutput();
			$cFilePdf = AuthComponent::user('username').'_'.'listado_de_carreras.pdf';
			$this->savePdf( $cFilePdf );
			//$oPdf->ezStream($aOptions);

		} catch (Exception $e) {
			$this->Flash->error( $e->getMessage() );
			return $this->redirect( Router::url('/') );
		}
		$cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
		$this->set(compact('aCarreras','cFileName','cFilePdf'));
    }

    public function listaprogramas()
	{
        $aProgramas = $this->Programa->find('all',array(
			'recursive' => -1,
			'fields' => array(
				'Programa.id',
				'Programa.codigo',
				'Programa.nombre',
				'Programa.creditos',
				'Programa.activo'
			),
			'order' => array('Programa.id' => 'asc')
		));

		if( empty($aProgramas) ) {
			$this->Flash->error('No hay información para mostrar.');
			return $this->redirect( Router::url('/'));
		}

        $aColumns = array(
			'control'   => '<b>CONTROL</b>',
            'codigo'    => '<b>CODIGO</b>',
            'nombre'    => '<b>NOMBRE DEL PROGRAMA</b>',
			'creditos'  => '<b>CREDITOS</b>',
			'condicion' => '<b>CONDICION</b>'
        );

		$nCont = 0;
		foreach ($aProgramas as $key ) {
			$aData[ $nCont ] = array(
				'control'   => $key['Programa']['id'],
				'codigo'    => $key['Programa']['codigo'],
				'nombre'    => $key['Programa']['nombre'],
				'creditos'  => $key['Programa']['creditos'],
				'condicion' => $key['Programa']['activo'] ? 'ACTIVO' : 'INACTIVO',
			);
			$nCont ++;
		}

		$this->cTitulo = 'LISTA DE PROGRAMAS';

		try {
			$this->checkbuffer();
            $oPdf = new Cezpdf('LETTER','portrait');
			$oPdf->tempPath = TMP;
            $oPdf->selectFont('Helvetica');
			$oPdf->ezSetCmMargins(3.3,2.5,2,2);
			$this->encabezado($oPdf);
			$oPdf->ezStartPageNumbers(540,50,8,'','',1);
			$this->aConfig['titleFontSize'] = 8;
			$this->aConfig['fontSize'] = 6;			
			$oPdf->ezTable( $aData, $aColumns,'', $this->aConfig);
			$oPdf->ezStopPageNumbers(1,1);

			$aOptions = array(
				'compress' => 0, 
				'download' => 1,
				'Accept-Ranges' => 1,
				'Content-Disposition' => AuthComponent::user('username').'_'.'Programas.pdf'
			);

			$aTraza = array(
				'REPORTE',
				'GENERÓ EL REPORTE DE PROGRAMAS ACADÉMICOS' 
			);
			$this->createTraza($aTraza);

			$this->cOutPut = $oPdf->ezOutput();
			$cFilePdf = AuthComponent::user('username').'_'.'Programas.pdf';
			$this->savePdf( $cFilePdf );
			//$oPdf->ezStream($aOptions);

		} catch (Exception $e) {
			$this->Flash->error( $e->getMessage() );
			return $this->redirect( Router::url('/') );
		}
		$cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
		$this->set(compact('aProgramas','cFileName','cFilePdf'));

    }
	
	public function nuevoingreso()
	{
		if ($this->request->is('post')) {
			
			if( !empty( $this->request->data['periodo_id'] ) ){
				App::uses('ReporteNuevoIngreso', 'Report');
				$oReport = new ReporteNuevoIngreso($this->request->data);
				$oReport->createReport();
			}
			$this->Flash->info('Seleccione al menos un período');
		}

		$aPeriodos = $this->Periodo->find('list',array(
			'recursive' => -1,
			'conditions' => array('Periodo.activo' => 1),
			'fields' => array('Periodo.id','Periodo.name'),
			'order' => array('Periodo.id' => 'DESC')

		));

		$aProgramas = $this->Programa->find('list',array(
			'recursive' => -1,
			'conditions' => array('Programa.activo' => 1),
			'fields' => array('Programa.id','Programa.name'),
			'order' => array('Programa.id' => 'DESC')
		));

		$aSedes = $this->Sede->find('list',array(
			'recursive' => -1,
			'conditions' => array('Sede.activa' => 1),
			'fields' => array('Sede.id','Sede.name')
			//'order' => array('Prog.id' => 'DESC')
		));

		$this->set(compact('aPeriodos','aProgramas','aSedes'));
	}

	public function inscripcion()
	{
		if ($this->request->is('post')) {
			
			if( !empty( $this->request->data['periodo_id'] ) ){
				App::uses('ReporteInscripcion', 'Report');
				$oReport = new ReporteInscripcion($this->request->data);
				if ( $oReport->createReport() == 0) 
				{
					$this->Flash->info('No hay información que reportar');
					return $this->redirect(array('action' => 'inscripcion'));
				}
				//$oReport->createReport();
			}
			$this->Flash->info('Seleccione al menos un período');
		}

		$aPeriodos = $this->Periodo->find('list',array(
			'recursive' => -1,
			'conditions' => array('Periodo.activo' => 1),
			'fields' => array('Periodo.id','Periodo.name'),
			'order' => array('Periodo.id' => 'DESC')

		));

		$aProgramas = $this->Programa->find('list',array(
			'recursive' => -1,
			'conditions' => array('Programa.activo' => 1),
			'fields' => array('Programa.id','Programa.name'),
			'order' => array('Programa.id' => 'DESC')
		));

		$aSedes = $this->Sede->find('list',array(
			'recursive' => -1,
			'conditions' => array('Sede.activa' => 1),
			'fields' => array('Sede.id','Sede.name')
			//'order' => array('Prog.id' => 'DESC')
		));

		$this->set(compact('aPeriodos','aProgramas','aSedes'));
	}

	public function situacion($nPrograma,$nEstudiante)
	{
		if( null != $nPrograma && null != $nEstudiante && $this->Session->check('aSituacion') ) {
			$aDatos = $this->Session->read('aSituacion');
			App::uses('SituacionAcademica', 'Report');
			$oReport = new SituacionAcademica( $aDatos[$nPrograma] );
			$this->set('sFileName',$oReport->createReport());
			$this->set('nEstudiante',$nEstudiante);
			$aTraza = array(
				'REPORTE',
				'GENERA EL REPORTE DE SITUACION ACADEMICA DEL ESTUDIANTE ' .
				$aDatos[$nPrograma]['Estudiante']['cedula'] .' - '.
				$aDatos[$nPrograma]['Estudiante']['name']
			);
			$this->createTraza($aTraza);
		} else {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}		
	}

	public function certificacion($nPrograma,$nEstudiante)
	{
		if( null != $nPrograma && null != $nEstudiante && $this->Session->check('aSituacion') ) {
			$aDatos = $this->Session->read('aSituacion');
			App::uses('NotasCertificadas', 'Report');
			$oReport = new NotasCertificadas( $aDatos[$nPrograma] );
			$this->set('nEstudiante',$nEstudiante);
			$this->set('sFileName',$oReport->createReport());
			$aTraza = array(
				'REPORTE',
				'GENERA EL REPORTE DE CERTIFICACION DE NOTAS DEL ESTUDIANTE ' .
				$aDatos[$nPrograma]['Estudiante']['cedula'] .' - '.
				$aDatos[$nPrograma]['Estudiante']['name']
			);
			$this->createTraza($aTraza);
		} else {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
	}

	public function culminacion($nPrograma,$nEstudiante)
	{		
		if( null != $nPrograma && null != $nEstudiante && $this->Session->check('aSituacion') ) {
			$aDatos = $this->Session->read('aSituacion');
			App::uses('CulminacionPrograma', 'Report');
			$oReport = new CulminacionPrograma( $aDatos[$nPrograma] );
			$this->set('sFileName',$oReport->createReport());
			$this->set('nEstudiante',$nEstudiante);
			$aTraza = array(
				'REPORTE',
				'GENERA EL REPORTE DE CULMINACION DE ESTUDIOS DEL ESTUDIANTE ' .
				$aDatos[$nPrograma]['Estudiante']['cedula'] .' - '.
				$aDatos[$nPrograma]['Estudiante']['name']
			);
			$this->createTraza($aTraza);
		} else {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}		
	}

	public function solvencia($nPrograma,$nEstudiante)
	{		
		if( null != $nPrograma && null != $nEstudiante && $this->Session->check('aSituacion') ) {
			$aDatos = $this->Session->read('aSituacion');
			App::uses('SolvenciaAcademica', 'Report');
			$oReport = new SolvenciaAcademica( $aDatos[$nPrograma] );
			$this->set('sFileName',$oReport->createReport());
			$this->set('nEstudiante',$nEstudiante);
			$aTraza = array(
				'REPORTE',
				'GENERA EL REPORTE DE SOLVENCIA ACADEMICA DEL ESTUDIANTE ' .
				$aDatos[$nPrograma]['Estudiante']['cedula'] .' - '.
				$aDatos[$nPrograma]['Estudiante']['name']
			);
			$this->createTraza($aTraza);
		} else {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}		
	}

	public function actadenotas()
	{
		if( $this->request->is('post') ){
			$nPrograma = $this->request->data['programa_id'];
			$nPeriodo  = $this->request->data['periodo_id'];
			$nMateria  = $this->request->data['asignatura_id'];
			$nDocente  = $this->request->data['docente_id'];
			$sSeccion  = $this->request->data['seccion'];
			if ($nPrograma != '' && $nPeriodo != '' && $nMateria != '') {
				$aResult = $this->imprimeActa($nPeriodo,$nMateria,$nDocente,$sSeccion);
			}else{
				$this->Flash->info('Complete los datos solicitados');
			}		
		}
		$aProgramas = $this->Programa->getActivos();
		$aPeriodos  = $this->Periodo->getActivos();
		$aDocentes  = $this->Docente->getLista();
		$aMaterias  = array();
		$aSecciones = array();
		$this->set(compact('aProgramas','aPeriodos','aMaterias','aDocentes','aSecciones'));
	}

	private function imprimeActa($nPeriodo,$nAsignatura,$nDocente,$sSeccion)
	{
		$aPeriodo    = $this->Periodo->getPeriodo($nPeriodo);
		$aAsignatura = $this->Asignatura->getAsignatura($nAsignatura);
		$aDocente = $this->Docente->getDatos($nDocente);
		$aResult = $this->Historico->getNotasCargadas($nPeriodo,$nAsignatura,$sSeccion);
		if( !is_array($aResult) || count($aResult) < 1 ){
			$this->Flash->info('No hay información para reportar');
			return $this->redirect( array('action' => 'actadenotas'));
		}
        $aColumns = array(
			'control'     => '<b>No.</b>',
            'cedula'      => '<b>CEDULA</b>',
            'alias'       => '<b>NOMBRES Y APELLIDOS</b>',
			'nota'        => '<b>NOTA</b>',
			'seccion'     => '<b>SECCION</b>',
			'periodo'     => '<b>PERIODO</b>',
			'responsable' => '<b>RESPONSABLE</b>'
		);
		$nCont = 0;
		foreach ($aResult as $key ) {
			$aData[ $nCont ] = array(
				'control'     => $nCont + 1 ,
				'cedula'      => $key['Estudiante']['cedula'],
				'alias'       => $key['Estudiante']['name'],
				'nota'        => $key['Historico']['calificacion'],			
				'seccion'     => $key['Historico']['seccion'],
				'periodo'     => $aPeriodo['Periodo']['codigo'],
				'responsable' => $key['Historico']['responsable']
			);
			$nCont ++;
		}
		$this->cTitulo  = "ACTA DE NOTAS";
		$this->sTitle   = trim($aAsignatura['Asignatura']['name']);
		$this->sDocente = trim($aDocente['Docente']['name']);
		$this->sAsignatura = trim($aAsignatura['Asignatura']['name']);
		try {
			$this->checkbuffer();
            $oPdf = new Cezpdf('LETTER','portrait');
			$oPdf->tempPath = TMP;
            $oPdf->selectFont('Helvetica');
			$oPdf->ezSetCmMargins(3.3,2.5,2,2);
			$this->encabezado($oPdf);
			$oPdf->ezStartPageNumbers(540,50,8,'','',1);
            
			$oPdf->ezTable($aData,$aColumns,"<b>$this->sTitle</b>",$this->aConfig);
			$oPdf->ezStopPageNumbers(1,1);

			$aOptions = array(
				'compress' => 0, 
				'download' => 1,
				'Accept-Ranges' => 1,
				'Content-Disposition' => AuthComponent::user('username').'_'.'acta_de_notas.pdf'
			);

			$aTraza = array(
				'REPORTE',
				'GENERÓ EL REPORTE ACTA DE NOTAS' 
			);
			$this->createTraza($aTraza);

			$this->cOutPut = $oPdf->ezOutput();
			$cFilePdf = AuthComponent::user('username').'_'.'acta_de_notas.pdf';
			$this->savePdf( $cFilePdf );
			//$cFileName = WWW_ROOT .'files' .DS. 'reportes' .DS. $cFilePdf;
			$cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
			$this->set(compact('cFileName','cFilePdf'));
			//$oPdf->ezStream();
			$oPdf->ezStream($aOptions);
			//echo '<script type="text/javascript" language="javascript"> window.open("$cFileName"); </script>';
		} catch (Exception $e) {
			$this->Flash->error( $e->getMessage() );
			return $this->redirect( Router::url('/') );
		}
	}

	public function historialacademico($id=null)
	{
		if( $this->Estudiante->exists($id) && $this->Session->check('aHistorico') ) {
			$aDatos = $this->Session->read('aHistorico');
			$aHistorial = array();
			foreach ($aDatos as $key => $value) {
				$aHistorial[$key]['Asignatura'] = $value['Asignatura'];
				$aHistorial[$key]['Historico']  = $value['Historico'];
				$aHistorial[$key]['Periodo']    = $value['Periodo'];
			}
			App::uses('HistorialAcademico', 'Report');
			$oReport = new HistorialAcademico($id,$aHistorial);
			$this->set('nEstudiante',$id);
			$this->set('sFileName',$oReport->createReport());
		} else {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
	}

	public function notascertificadas($id=null)
	{

		if( $this->request->is('ajax') ){

			$aDatos = $this->request->data;
			App::uses('NotasCertificadas', 'Report');
			$oReport = new NotasCertificadas();
			$oReport->init($aDatos);
			$oReport->createReport();

		} else {
			if ( !$this->Estudiante->exists($id) ) {
				$this->Flash->error('No es posible procesar su solicitud');
				return $this->redirect( Router::url('/'));
			}
			return $this->redirect(Router::url('/'));
		}
	}

	public function estudiantes()
	{
		if( $this->request->is('post') && !empty($this->request->data) ){
			App::uses('EstudiantesProgramas', 'Report');
			$oReport = new EstudiantesProgramas($this->request->data);
			$oReport->createReport();
		}
		$aProgramas = $this->Programa->getActivos();
		$this->set(compact('aProgramas'));
	}

	public function participantes($id = null)
	{
		if( null == $id ){
			$this->Flash->info('No hay datos para imprimir');
			return $this->redirect(Router::url('/'));
		}
		App::uses('ReporteParticipantes', 'Report');
		$oReport = new ReporteParticipantes($id);
		$oReport->createReport();
		//$this->set('sFileName',$oReport->createReport());
		$aTraza = array(
			'REPORTE',
			'GENERA EL REPORTE DE REGISTRADOS EN CURSOS'
		);
		$this->createTraza($aTraza);
		$this->autoRender = false;
	}

	public function planevaluacion($id = null)
	{
		if (!$this->Curso->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		App::uses('PlanEvaluacion', 'Report');
		$oReport = new PlanEvaluacion($id);
		$oReport->createReport();
		//$this->set('sFileName',$oReport->createReport());
		$aTraza = array(
			'REPORTE',
			'GENERA EL REPORTE DEL PLAN DE EVALUACION'
		);
		$this->createTraza($aTraza);
		$this->autoRender = false;
	}

	public function notasdecurso($nCurso=null,$nDocente=null)
	{
		if (!$this->Curso->exists($nCurso)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		App::uses('CursosNotas', 'Report');
		$oReport = new CursosNotas($nCurso,$nDocente);
		$oReport->createReport();
		//$this->set('sFileName',$oReport->createReport());
		$aTraza = array(
			'REPORTE',
			'GENERA EL ACTA DE NOTAS DEL CURSO IDENTIFICADO CON EL ID ' .$nId
		);
		$this->createTraza($aTraza);
		$this->autoRender = false;
	}

	public function myactasdegrado()
	{
		if( $this->request->is('post') ){
			App::uses('ReporteActasGrado', 'Report');
			$oReport = new ReporteActasGrado($this->request->data);
			$oReport->createReport();
		}
		$dFechadeFirma = "";
		$aPromociones = $this->Acto->getActivos();
		$aInstituciones = Configure::read('aInstituciones');
		$this->set(compact('aInstituciones','aPromociones','dFechadeFirma'));
	}

	public function actasdegrado() 
	{
		if ($this->request->is('post')) 
		{			
			$this->autoRender = false; // No renderizará una vista CTML
			$this->response->type('json'); // Establece la respuesta como JSON			
			try {
				App::uses('ReporteActasGrado', 'Report');
				$oReporte = new ReporteActasGrado($this->request->data);
				
				$fileUrl = $oReporte->createReport(); 
				$response = [
					'success' => true,
					'fileUrl' => $fileUrl
				];

			} catch (\Exception $e) {
				$response = [
					'success' => false,
					'message' => 'Error al crear el reporte: ' . $e->getMessage()
				];
			}			
			return $this->response->body(json_encode($response));
		}
		$lUseName = false;
		$dFechadeFirma = "";
		$aPromociones = $this->Acto->getActivos();
		$aInstituciones = Configure::read('aInstituciones');
		$this->set(compact('aInstituciones','aPromociones','dFechadeFirma','lUseName'));
	}

	public function actodegrado()
	{
		if( $this->request->is('post') )
		{
			App::uses('ReporteGraduandos', 'Report');
			$oReport = new ReporteGraduandos($this->request->data);
			$oReport->createReport();
		}

		$aRangos = array( 
			1 => 'TECNICOS SUPERIORES', 
			2 => 'LICENCIADOS / INGENIEROS'
		);
		$aReportes = Configure::read('aTipoActo');
		$aPromociones = $this->Acto->getActivos();
		$aInstituciones = Configure::read('aInstituciones');
		$this->set(compact('aInstituciones','aPromociones','aReportes','aRangos'));
	}

	public function carrerasenacto()
	{
		if ($this->request->is("ajax")) 
		{
			$nSede = $this->request->data['nSede'];
			$nActo = $this->request->data['nActo'];			
			$aLista = $this->Graduando->getCarrerasInActo($nSede,$nActo);
			foreach ($aLista as $key ) 
			{
				$sLista[] = $key['Graduando']['carrera_id'];
			}
			$aCarreras = $this->Carrera->find('list',array(
				'conditions' => array(
					'Carrera.id IN' => $sLista
				),
				'fields' => array('Carrera.id','Carrera.name'),
				'recursive' => -1,
				'order' => array('Carrera.id')
			));
			echo json_encode($aCarreras);
		}
		$this->autoRender = false;
	}

	public function ofertas(){
		if ( $this->request->is('post') ) {
			$this->layout = false;
			App::uses('ReporteOfertas', 'Report');
			$oReport = new ReporteOfertas($this->request->data);
			$oReport->createReport();
		}
		$aSedes = $this->Sede->getSedesActivas();
		$aOfertas = $this->Oferta->find('list');		
		$this->set(compact('aOfertas','aSedes'));
	}

	public function inscritosenpostgrado($id){
		if( null == $id ){
			$this->Flash->info('No hay datos para imprimir');
			return $this->redirect(Router::url('/'));
		}
		App::uses('ReporteParticipantesPostgrado', 'Report');
		$oReport = new ReporteParticipantesPostgrado($id);
		$oReport->createReport();
		$aTraza = array(
			'REPORTE',
			'GENERA EL REPORTE DE PARTICIPANTES EN POSTGRADO'
		);
		$this->createTraza($aTraza);
		$this->autoRender = false;
	}

	private function checkbuffer(){
		while (ob_get_level() !== 0) {
			ob_end_clean();
		}
		return true;
	}

    private function savePdf( $filename ){		
		if(file_exists(WWW_ROOT."files".DS."reportes".DS.$filename) ){
			unlink(WWW_ROOT."files".DS."reportes".DS.$filename);
		}		
        file_put_contents( $this->cOutDir . $filename, $this->cOutPut);
    }

    public function encabezado( $oPdf ){

        $oImage = WWW_ROOT . "img/Site/headrep.png" ;

        $oHeader = $oPdf->openObject();
        $oPdf->saveState();

        $oPdf->addPngFromFile( $oImage, 30, 740, 540, 30 );

        $oPdf->addText( 40,720,12,"<b>".Configure::read('Universidad.Siglas')."</b>");

        $nWidth = $oPdf->getTextWidth(11,$this->cTitulo);
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,720,12,"<b>".$this->cTitulo."</b>");
        
        $oPdf->addText(500,730,8,"Fecha: ".date("d-m-Y")); // Agregar la Fecha
		$oPdf->addText(500,720,8,"Hora : ".date("h:i a")); // Agregar la Hora

		$oPdf->line(40,715,570,715);

		if(null != $this->sDocente){
        	$nWidth = $oPdf->getTextWidth(11,"DOCENTE: ".$this->sDocente);
        	$nPos   = 306 - ($nWidth / 2);
        	$oPdf->addText( $nPos,700,10,"<b>"."DOCENTE: ".$this->sDocente."</b>");
		}

		if(null != $this->sPeriodo){
        	$nWidth = $oPdf->getTextWidth(11,"PERIODO: ".$this->sPeriodo);
        	$nPos   = 306 - ($nWidth / 2);
        	$oPdf->addText( $nPos,700,10,"<b>"."PERIODO: ".$this->sPeriodo."</b>");
		}

        $oPdf->addText(40,50,6,'Este documento fué generado por el usuario; ' . AuthComponent::user('name') );
        $oPdf->line(40,40,570,40);

        $oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');
        return;
    }
	
	private function getMunicipio($id = null){
		$aRegion = $this->Municipio->getNombre($id);
		return is_array($aRegion) ? $aRegion['Municipio']['nombre'] : "";
	}  

	public function getSeccionNotaCargada(){
		if ($this->request->is('ajax')) {
			$nPeriodo = $this->request->data['nPeriodo'];
			$nAsignat = $this->request->data['nAsignat'];
			$aSeccion = array();
			$aResult = $this->Historico->getSeccionNotasCargadas($nPeriodo,$nAsignat);
			foreach ($aResult as $key ) {
				$aSeccion[] = $key['Historico']['seccion'];
			}
			echo json_encode($aSeccion);
			$this->autoRender = false;
			return;
		}
	}


	public function testxls() 
	{
    	$folderToSaveXls = WWW_ROOT . "files" .DS. "reportes" .DS ; //'/var/www/html';

    	$objPHPExcel = new PHPExcel();

		$objPHPExcel->getProperties()->setCreator("Maarten Balliauw")
							->setLastModifiedBy("Maarten Balliauw")
							->setTitle("PHPExcel Test Document")
							->setSubject("PHPExcel Test Document")
							->setDescription("Test document for PHPExcel, generated using PHP classes.")
							->setKeywords("office PHPExcel php")
							->setCategory("Test result file");

		$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue('A1', 'Hello')
			->setCellValue('B2', 'world!')
			->setCellValue('C1', 'Hello')
			->setCellValue('D2', 'world!');

    	$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    	$objWriter->save( $folderToSaveXls . 'test.xlsx' );

    }



}

