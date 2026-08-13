<?php

App::uses('Curso','Model');
App::uses('EstudianteCurso','Model');
App::uses("ReportesCezpdf","Report");

class ReporteCursos extends ReportesCezpdf {

    private $aDatos;
    private $aCursos;

    public function __construct( $aDatos = array() ) {
        parent::__construct();
        $this->aDatos = $aDatos;
        $this->aCursos = 0;
        $this->aOptions['Content-Disposition'] = 'ReporteInscripcion.pdf';        
    }

    public function createReport(){
        if ( count( $this->aCursos = $this->getCursosOfertados() ) == 0 ) {
            return false;
        }
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);
        $this->encabezado('REPORTE DE CURSOS',$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1);
        $this->showDatos($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        $this->cOutPut = $oPdf->ezOutput();
        $oPdf->ezStream($this->aOptions);
        return true; //$this->sFilePDF = $cFileName;
    }

    private function showDatos($oPdf){
        $nCont = 0;
        $nTotalCursos = count( $this->aCursos ) ;
        while ($nCont < $nTotalCursos) {            
            $nOfertas = 0;
            $aOfertas = $this->getOfertas( $this->aCursos[$nCont] );
            foreach ($aOfertas as $key ) {
                $aResult[] = $key['Curso']['id'];
            }            
            $nTotalOfertas = count( $aOfertas ) ;
            $aEstudiantes = $this->getInscritos($aResult);
            if (is_array($aEstudiantes) && count($aEstudiantes) > 0) {
                $this->showInfo( $this->aCursos[$nCont],$oPdf );
                $this->showInscritos($aEstudiantes,$oPdf);
            }
            $nCont++;
            if ( $nCont < $nTotalCursos && count($aEstudiantes) > 0 ) {
                $oPdf->ezNewPage();
            }
            unset($aResult);
        }
    }

    private function showInfo($aCursos,$oPdf){
        $nControl = 0;
        $aColumns = array(
            'sede'     => '<b>SEDE</b>',
            'programa' => '<b>PROGRAMA</b>',
            'trayecto' => '<b>TRAYECTO</b>'            
        );        
        $aDatos[] = array(
            'sede'     => $aCursos['Sede']['nombre'],
            'programa' => $aCursos['Programa']['nombre'],
            'trayecto' => $aCursos['Trayecto']['nombre']
        );
        $sPrograma = trim($aCursos['Programa']['codigo']);
        $oPdf->ezTable($aDatos,$aColumns,"<b>REPORTE DE INSCRIPCION $sPrograma</b>",$this->aConfig);
        $oPdf->ezSetDy(-10);
    }

    private function showInscritos($aEstudiantes,$oPdf){
        $nControl = 0;
        $aColumns = array(
            'control' => '<b>No.</b>',
            'cedula'  => '<b>CEDULA</b>',
            'datos'   => '<b>APELLIDOS Y NOMBRES</b>',
            'genero'  => '<b>SEXO</b>',
            'seccion'  => '<b>SECCION</b>',
        );
        foreach ($aEstudiantes as $key) {
            $aDatos[$nControl] = array(
                'control' => $nControl+1,
                'cedula'  => $key['Estudiante']['cedula'],
                'datos'   => $key['Estudiante']['apellidos'] .' '. $key['Estudiante']['nombres'],
                'genero'  => $key['Estudiante']['sexo'],
                'seccion' => $key['Curso']['seccion'],
            );
            $nControl++;
        }
        $oPdf->ezTable($aDatos,$aColumns,"<b>REPORTE DE ESTUDIANTES</b>",$this->aConfig);
    }

    private function getInscritos($aOferta){
        $oModel = new EstudianteCurso();
        $aOptions = array(
            'conditions' => array(
                'EstudianteCurso.curso_id IN' => $aOferta
            ),
            'recursive' => -1,
            'fields' => array(
                'Curso.sede_id','Curso.trayecto_id','Curso.seccion',
                'EstudianteCurso.periodo_id','EstudianteCurso.programa_id','EstudianteCurso.estudiante_id',
                'Estudiante.cedula','Estudiante.nombres','Estudiante.apellidos','Estudiante.sexo'
            ),
            'group' => array(
                'Curso.sede_id','Curso.trayecto_id','Curso.seccion',
                'EstudianteCurso.periodo_id','EstudianteCurso.programa_id','EstudianteCurso.estudiante_id',
                'Estudiante.cedula','Estudiante.nombres','Estudiante.apellidos','Estudiante.sexo'
            ),
            'order' => array('Curso.trayecto_id','Curso.seccion','Estudiante.apellidos','Estudiante.nombres'),
        );
        $aOptions['joins'] = array(
            array(
                'table' => 'cursos',
                'alias' => 'Curso',
                'type' => 'LEFT',
                'conditions' => array('Curso.id = EstudianteCurso.curso_id')
            ),
            array(
                'table' => 'estudiantes',
                'alias' => 'Estudiante',
                'type' => 'LEFT',
                'conditions' => array('Estudiante.id = EstudianteCurso.estudiante_id')
            )
        );        
        $aTemp = $oModel->find('all',$aOptions);
        #echo $oModel->getLastQuery();exit();
        return $aTemp;
    }

    private function getOfertas($aCurso){
        $oModel = new Curso();
        $aTemp = $oModel->find('all',array(
            'conditions' => array(
                'Curso.sede_id'     => $aCurso['Curso']['sede_id'],
                'Curso.periodo_id'  => $aCurso['Curso']['periodo_id'],
                'Curso.programa_id' => $aCurso['Curso']['programa_id'],
                'Curso.trayecto_id' => $aCurso['Curso']['trayecto_id'],
                'Curso.seccion'     => $aCurso['Curso']['seccion']
            ),
            'recursive' => -1,
            'fields' => array('Curso.id','Curso.sede_id','Curso.periodo_id','Curso.programa_id','Curso.trayecto_id','Curso.seccion'),
            'order' => array('Curso.sede_id','Curso.periodo_id','Curso.programa_id','Curso.trayecto_id','Curso.seccion')
        ));
        #echo $oModel->getLastQuery(); die();
        return $aTemp;
    }

    private function getCursosOfertados(){
        $oModel = new Curso();
        $aOptions = array(
            'conditions' => array(
                'Curso.periodo_id' => $this->aDatos['periodo_id']
            ),
            'recursive' => -1,
            'fields' => array(
                'Curso.sede_id','Curso.periodo_id','Curso.programa_id','Curso.trayecto_id','Curso.seccion',
                'Periodo.codigo','Periodo.nombre','Sede.id','Sede.codigo','Sede.nombre',
                'Programa.codigo','Programa.nombre','Trayecto.codigo','Trayecto.nombre'
            ),
            'group'  => array(
                'Curso.sede_id','Curso.periodo_id','Curso.programa_id','Curso.trayecto_id','Curso.seccion',
                'Periodo.codigo','Periodo.nombre','Sede.id','Sede.codigo','Sede.nombre',
                'Programa.codigo','Programa.nombre','Trayecto.codigo','Trayecto.nombre'
            ),
            'order'  => array('Curso.sede_id','Curso.periodo_id','Curso.programa_id','Curso.trayecto_id','Curso.seccion'),
        );
        $aOptions['joins'] = array(
            array(
                'table' => 'periodos',
                'alias' => 'Periodo',
                'type'  => 'LEFT',
                'conditions' => array('Periodo.id = Curso.periodo_id')
            ),            
            array(
                'table' => 'sedes',
                'alias' => 'Sede',
                'type'  => 'LEFT',
                'conditions' => array('Sede.id = Curso.sede_id')
            ),
            array(
                'table' => 'programas',
                'alias' => 'Programa',
                'type'  => 'LEFT',
                'conditions' => array('Programa.id = Curso.programa_id')
            ),
            array(
                'table' => 'trayectos',
                'alias' => 'Trayecto',
                'type'  => 'LEFT',
                'conditions' => array('Trayecto.id = Curso.trayecto_id')
            )
        );
        if( !empty( $this->aDatos['sede_id'] ) ){
            $aOptions['conditions'] += array(
				'Curso.sede_id' => $this->aDatos['sede_id']
            );
        }
        if( !empty($this->aDatos['programa_id'] ) ){
            $aOptions['conditions'] += array(
				'Curso.programa_id' => $this->aDatos['programa_id']
            );
        }
        if( !empty($this->aDatos['trayecto_id'] ) ){
            $aOptions['conditions'] += array(
				'Curso.trayecto_id' => $this->aDatos['trayecto_id']
            );
        }
        $aTemp = $oModel->find('all',$aOptions);
        #echo $oModel->getLastQuery(); die();
        return $aTemp;
    }
}
?>