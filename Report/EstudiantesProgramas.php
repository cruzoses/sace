<?php
App::uses('Programa','Model');
App::uses('Estudiante','Model');
App::uses('EstudiantePrograma','Model');
App::uses('ReportesCezpdf','Report');
class EstudiantesProgramas extends ReportesCezpdf {

    private $aDatos;
    private $sFilePDF;

    public function __construct( $aDatos = array() ) {
        parent::__construct();
        $this->aDatos = $aDatos;
        $this->aOptions['Content-Disposition'] = 'Estudiantes Por Programa.pdf';
    }

    public function createReport(){
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','landscape');
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');
		$oPdf->ezSetCmMargins(4,2.5,3,3); //ezSetCmMargins(3.6,2.5,3,3);

        $this->pageHeader("LISTADO DE ESTUDIANTES EN PROGRAMA",$oPdf);
		$oPdf->ezStartPageNumbers(720,50,6,'','',1); 
        $this->showDatos($oPdf);
        $oPdf->ezStopPageNumbers(1,1);
        //$this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;        
        $oPdf->ezStream($this->aOptions); // Mostramos el reporte
        return $this->sFilePDF = $cFileName;
    }
    
    private function pageHeader( $sTitle, $oPdf ){

        $oImage = WWW_ROOT . "img/Site/headrep.png" ;

        $oHeader = $oPdf->openObject();
        $oPdf->saveState();

        $oPdf->addPngFromFile( $oImage, 40, 560, 720, 30 );

        $oPdf->addText(680,550,8,"Fecha: ".date("d-m-Y")); // Agregar la Fecha
		$oPdf->addText(680,540,8,"Hora : ".date("h:i a")); // Agregar la Hora

        $oPdf->addText( 50,540,12,"<b>".Configure::read('Universidad.Siglas')."</b>");

        $nWidth = $oPdf->getTextWidth(12,$sTitle);
        $nPos   = 406 - ($nWidth / 2);
        $oPdf->addText( $nPos,540,12,"<b>$sTitle</b>");

		$oPdf->line(40,530,750,530);

        $oPdf->addText(40,50,6,'Este documento fué generado por el usuario; ' . AuthComponent::user('name') );
        $oPdf->line(40,40,750,40);

        $oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');
        return;
    }

    private function showDatos($oPdf){
        $oPrograma = new Programa();
        $aPrograma = $oPrograma->getPrograma($this->aDatos['programa_id']);
        $oModel = new EstudiantePrograma();        
        $aResult = $oModel->query("
            SELECT Estudiante.id, Estudiante.cedula, Estudiante.nombres, Estudiante.apellidos,
                Estudiante.sexo,
                DATE_FORMAT(NOW(), '%Y') - DATE_FORMAT(Estudiante.fecha_nacimiento, '%Y') AS edad,
                Estudiante.telefonos, Estudiante.email, Estado.nombre AS estado, 
                CASE WHEN 
                    Estudiante.municipio_id IS NULL THEN 
                        'NO REGISTRADO' 
                    ELSE 
                        Municipio.nombre 
                END AS municipio,
                CASE WHEN 
                    Estudiante.parroquia_id IS NULL THEN 
                        'NO REGISTRADO' 
                    ELSE 
                        Parroquia.nombre 
                END AS parroquia,
                Programa.nombre_corto AS programa
                FROM estudiante_programas z
                INNER JOIN estudiantes Estudiante ON Estudiante.id = z.estudiante_id AND Estudiante.activo = 1
                INNER JOIN estados Estado ON Estado.id = Estudiante.estado_id
                LEFT OUTER JOIN municipios Municipio ON Municipio.id = Estudiante.municipio_id
                LEFT OUTER JOIN parroquias Parroquia ON Parroquia.id = Estudiante.parroquia_id
                INNER JOIN programas Programa ON Programa.id = z.programa_id
                WHERE z.programa_id = ".$this->aDatos['programa_id']."
                ORDER BY Estudiante.apellidos,Estudiante.nombres"
        );
        //pr($aResult);exit;
        $aColumns = array(
            'control'   => "<b>No.</b>",
            'cedula'    => "<b>CEDULA</b>",
            'nombres'   => "<b>NOMBRES</b>",
			'apellidos' => "<b>APELLIDOS</b>",
			'sexo'      => "<b>SEXO</b>",
            'edad'      => "<b>EDAD</b>",
            'telefono'  => "<b>TELEFONOS</b>",
            'email'     => "<b>CORREO ELECTRONICO</b>",
            'estado'    => "<b>ESTADO</b>",
            'municipio' => "<b>MUNICIPIO</b>",
            'parroquia' => "<b>PARROQUIA</b>",
            'carrera'   => "<b>PROGRAMA O \nCARRERA</b>",
        );
		$nCont = 0;
		foreach ( $aResult as $key ) {
			$aData[ $nCont ] = array(
                'control'   => $nCont + 1,
                'cedula'    => $key['Estudiante']['cedula'],
                'nombres'   => $key['Estudiante']['nombres'],
                'apellidos' => $key['Estudiante']['apellidos'],
                'sexo'      => $key['Estudiante']['sexo'],
                'edad'      => $key['0']['edad'],
                'telefono'  => $key['Estudiante']['telefonos'],
                'email'     => $key['Estudiante']['email'],
                'estado'    => $key['Estado']['estado'],
                'municipio' => isset( $key['Municipio']['municipio'] ) ? $key['Municipio']['municipio'] : $key[0]['municipio'],
                'parroquia' => isset( $key['Parroquia']['parroquia'] ) ? $key['Parroquia']['parroquia'] : $key[0]['parroquia'],
                'carrera'   => $key['Programa']['programa'],
			);
			$nCont ++;
		}
        $this->aConfig['fontSize'] = 6;
        $this->aConfig['titleFontSize'] = 8;
        $this->aConfig['width'] = 710;
        $this->aConfig['maxWidth'] = 710;
        $oPdf->ezTable( $aData, $aColumns,$aPrograma['Programa']['nombre'], $this->aConfig);
    }
}