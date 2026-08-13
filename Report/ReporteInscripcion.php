<?php

App::uses('Periodo','Model');
App::uses('Programa','Model');
App::uses('Municipio','Model');
App::uses('EstudianteCurso','Model');
App::uses('EstudiantePrograma','Model');
App::uses("ReportesCezpdf","Report");

class ReporteInscripcion extends ReportesCezpdf {

    private $oFlash;
    private $aDatos;
    private $aOfertas;
    private $cTitulo, $sTitle, $sPeriodo;
    private $nTotalInscritos;
    private $aColumns = array(
        'control' => "<b>No.</b>",
        'cedula'  => "<b>CEDULA</b>",
        'alias'   => "<b>NOMBRES Y APELLIDOS</b>",
        'fecnac'  => "<b>FECHA \nNACIMIENTO</b>",
        'genero'  => "<b>GENERO</b>",
        'edad'    => "<b>EDAD</b>",
        'region'  => "<b>MUNICIPIO</b>",
        'cuantas' => "<b>MATERIAS</b>",
    );    

    public function __construct( $aDatos = array() ) {
        parent::__construct();
        $this->aDatos = $aDatos;
        $this->aOptions['Content-Disposition'] = 'ReporteInscripcion.pdf';
        $this->nTotalInscritos = 0;
    }

    public function createReport()
    {
        if ( count( $this->aOfertas = $this->getOfertasDelPeriodo() ) == 0 )
        {
            return 0;
        }
        $oModel = new Periodo();
        $aPeriodo = $oModel->getPeriodo( $this->aDatos['periodo_id'] );
        $this->sPeriodo = $aPeriodo['Periodo']['name'];
        $this->cTitulo = "REPORTE DE INSCRIPCION";
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->encabezado('',$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1);
        $this->showDatos($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        $this->cOutPut = $oPdf->ezOutput();
        $oPdf->ezStream($this->aOptions);
        return;
    }

    public function encabezado( $sTitulo,$oPdf )
    {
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

    private function showDatos($oPdf)
    {
        $nCont = 0;
        $aProgramas = $this->getProgramas();
        $nTotal =  count( $this->aOfertas ); //count($aProgramas);
        while ($nCont < $nTotal) {
            $sSede = $this->aOfertas[$nCont]['Sede']['nombre'];
            $nIdPro = $this->aOfertas[$nCont]['EstudianteCurso']['programa_id'];
            $oModel = new Programa();
            $aPrograma = $oModel->getPrograma($nIdPro);
            $sPrograma = $aPrograma['Programa']['name'];
            $aEstudiantes = $this->getInscritos($nIdPro);
            //pr($aEstudiantes);exit();
            $nTotalF = $this->cuentaGenero($aEstudiantes,'F');
            $nTotalM = $this->cuentaGenero($aEstudiantes,'M');
            if ( count($aEstudiantes) > 0 ) {
                $nRow = 0;
                $aData = array();
                foreach ($aEstudiantes as $key ) {
                    $aData[ $nRow ] = array(
                        'control' => number_format($nRow+1,0,".",","),
                        'cedula'  => $key['Estudiante']['cedula'],
                        'alias'   => $key[0]['name'], 
                        'fecnac'  => CakeTime::format('d-m-Y',$key['Estudiante']['fecha_nacimiento']),
                        'genero'  => $key['Estudiante']['sexo'] !== '' ? Configure::read('aGeneros')[$key['Estudiante']['sexo']] : 'NO DEFINDO',
                        'edad'    => $this->calcularEdad($key['Estudiante']['fecha_nacimiento']),
                        'region'  => $this->getMunicipio( $key['Estudiante']['municipio_id']),
                        'cuantas' => $key[0]['materias'], 
                    );
                    $nRow ++;
                }
                $this->aConfig['titleFontSize'] = 8;
                $this->aConfig['fontSize'] = 6;
                /*$this->aConfig['cols'] = array(
                    'control' => array('justification' => 'center', 'width' => 30),
                    'cedula'  => array('justification' => 'left', 'width' => 50),
                    'alias'   => array('justification' => 'left', 'width' => 200),
                    'fecnac'  => array('justification' => 'center', 'width' => 60),
                    'genero'  => array('justification' => 'center', 'width' => 60),
                    'edad'    => array('justification' => 'center', 'width' => 30),
                    'region'  => array('justification' => 'center', 'width' => 70)
                );*/
                $oPdf->ezTable($aData,$this->aColumns,"<b>SEDE $sSede \n$sPrograma</b>",$this->aConfig);
                $oPdf->ezSetDy(-20);
                $oPdf->ezText ("Total Femenino: ".$nTotalF,8);
                $oPdf->ezSetDy(-2);
                $oPdf->ezText ("Total Masculino: ".$nTotalM,8);
                $aRegiones = $this->getRegiones($aData);
                $this->showResumen($aRegiones,$aData,$oPdf);
            }
            $aResumen[] = array(
                'codigo' => $aPrograma['Programa']['codigo'],
                'nombre' => $sPrograma,
                'total'  => count($aEstudiantes)
            );
            $this->nTotalInscritos += count($aEstudiantes);
            $nCont++;
            if ($nCont < $nTotal) {
                $oPdf->ezNewPage();
            }
        }
        $oPdf->ezNewPage();
        $this->showTotalInscritos($oPdf,$aResumen);
    }

    private function showTotalInscritos($oPdf,$aResumen)
    {
        $aColumns = array(
            'codigo' => '<b>CODIGO</b>',
            'nombre' => '<b>PROGRAMA NACIONAL DE FORMACION</b>',
            'total'  => '<b>INSCRITOS</b>',
        );
        $oPdf->ezTable($aResumen,$aColumns,"<b>RESUMEN POR PROGRAMA</b>",$this->aConfig);
        $oPdf->ezSetDy(-20);
        $oPdf->ezText ("Total Inscritos en el Proceso: ". number_format($this->nTotalInscritos,0,".","."),10);
    }

    private function getOfertasDelPeriodo()
    {
        if ( $this->aDatos['sede_id'] != "" ) 
        {
            $sFilter = "Curso.sede_id = {$this->aDatos['sede_id']} AND Curso.id = EstudianteCurso.curso_id";
        } else {
            $sFilter = "Curso.id = EstudianteCurso.curso_id";
        }
        $aOptions['conditions'] = array('EstudianteCurso.periodo_id' => $this->aDatos['periodo_id']);

        $aOptions['fields'] = array(
            'Curso.sede_id','Sede.nombre','EstudianteCurso.programa_id','EstudianteCurso.periodo_id'
        );
        $aOptions['recursive'] = -1;
        $aOptions['joins'] = array(
            array(
                'table' => 'cursos',
                'alias' => 'Curso',
                'type'  => 'INNER',
                'conditions' => array($sFilter)
            ),
            array(
                'table' => 'sedes',
                'alias' => 'Sede',
                'type'  => 'INNER',
                'conditions' => array('Sede.id = Curso.sede_id')
            )
        );        
        $aOptions['group'] = array(
            'Curso.sede_id','Sede.nombre','EstudianteCurso.programa_id','EstudianteCurso.periodo_id'
        );
        $aOptions['order'] = array('Curso.sede_id','EstudianteCurso.programa_id');

        if( $this->aDatos['programa_id'] != "" )
        {
            $aOptions['conditions'] += array(
				'EstudianteCurso.programa_id' => $this->aDatos['programa_id']
            );
        }

        if( $this->aDatos['sede_id'] != "" )
        {
            $aOptions['conditions'] += array('EstudianteCurso.sede_id' => $this->aDatos['sede_id']);
        }
        $oModel = new EstudianteCurso();
        return $oModel->find('all',$aOptions);
    }

    private function showResumen($aRegiones,$aData,$oPdf){
        $aValores = array();
        $aColumns = array();
        foreach ($aRegiones as $key ) {
            $sCol = $key !== '' ? $key : 'SIN DEFINIR';
            $aColumns[$sCol] = $key !== '' ? $key : 'SIN DEFINIR';
            $aValores[0][$sCol] = $this->cuentaRegiones($aData,$key);
            $this->aConfig['cols'][$sCol]['justification'] = 'center';
        }
        $oPdf->ezSetDy(-2);
        $oPdf->ezTable($aValores,$aColumns,"<b>RESUMEN POR MUNICIPIO</b>",$this->aConfig);
        return;
    }

    private function getProgramas(){
        $aOptions = array(
            'conditions' => array(
                'EstudiantePrograma.periodo_id' => $this->aDatos['periodo_id'],
            ),
            'fields' => array('EstudiantePrograma.programa_id','EstudiantePrograma.periodo_id','EstudiantePrograma.sede_id'),
            'group'  => array('EstudiantePrograma.programa_id','EstudiantePrograma.periodo_id','EstudiantePrograma.sede_id'),
            'order'  => array('EstudiantePrograma.programa_id')
        );        
        if( $this->aDatos['programa_id'] != "" ){
            $aOptions['conditions'] += array(
				'EstudiantePrograma.programa_id' => $this->aDatos['programa_id']
            );
        }
        if( $this->aDatos['sede_id'] != "" ){
            $aOptions['conditions'] += array(
				'EstudiantePrograma.sede_id' => $this->aDatos['sede_id']
            );
        }
        $oModel = new EstudiantePrograma();
        return $oModel->find('all',$aOptions);

    }

    private function getInscritos($nIdPro)
    {
        $oModel = new EstudianteCurso();
        if ( $this->aDatos['sede_id'] != "" ) 
        {
            $sFilter = "Curso.sede_id = {$this->aDatos['sede_id']} AND Curso.id = EstudianteCurso.curso_id";
        } else {
            $sFilter = "Curso.id = EstudianteCurso.curso_id";
        }
        $aOptions = array(
            'conditions' => array(
                'EstudianteCurso.periodo_id' => $this->aDatos['periodo_id'],
                'EstudianteCurso.programa_id' => $nIdPro
            ),
            'recursive' => -1,
            'fields' => array(
                'Curso.sede_id',
                'EstudianteCurso.estudiante_id','COUNT(EstudianteCurso.curso_id) AS materias',
                'Estudiante.id','Estudiante.cedula','Estudiante.nombres','Estudiante.apellidos',
                'Estudiante.sexo','Estudiante.fecha_nacimiento','Estudiante.municipio_id',
                'CONCAT(Estudiante.nombres," ",Estudiante.apellidos) AS name'
            ),
            'order' => array('Estudiante.apellidos','Estudiante.nombres'),
            'group' => array('EstudianteCurso.estudiante_id'),            
        );
        $aOptions['joins'] = array(
            array(
                'table' => 'cursos',
                'alias' => 'Curso',
                'type'  => 'INNER',
                'conditions' => array($sFilter)
            ),            
            array(
                'table' => 'estudiantes',
                'alias' => 'Estudiante',
                'type'  => 'INNER',
                'conditions' => array('Estudiante.id = EstudianteCurso.estudiante_id'),
            )
        );        
        return $oModel->find('all',$aOptions);
    }

	private function getMunicipio($id = null){
        $oModel = new Municipio();
        $aRegion = $oModel->getNombre($id);
		return is_array($aRegion) ? $aRegion['Municipio']['nombre'] : "";
	}

    private function cuentaGenero($aDatos,$sGenero){
        $aValues = array_filter( $aDatos, function($v) use($sGenero) {
            return $v['Estudiante']['sexo'] == $sGenero;
        } );
        return count($aValues) > 0 ? count($aValues) : 0 ;
    }

    private function getRegiones($aDatos){
        $aResult = array();
        foreach ($aDatos as $key) {
            $sKey = $key['region'] ;
            if ( false === array_search($sKey,$aResult,true)) {
                $aResult[] = $sKey; 
            }
        }
        return $aResult;
    }

    private function cuentaRegiones($aDatos,$sRegion){
        $aValues = array_filter( $aDatos, function($v) use($sRegion) {
            return $v['region'] == $sRegion;
        } );
        return count($aValues) > 0 ? count($aValues) : 0 ;
    }    

}
