<?php
App::uses('Firma', 'Model');
App::uses('Estudiante', 'Model');
App::uses('Programa', 'Model');
App::uses('Trayecto', 'Model');
App::uses('ReportesCezpdf', 'Report');
App::uses('Configure', 'Core');
class ConstanciaAsistencia extends ReportesCezpdf{

    private $aDatos;

    public function __construct( $aDatos = array() ) {
        parent::__construct();
        $this->aDatos = $aDatos;        
    }

    public function createReport(){

        $sNameFile = "Constancia de Estudio.pdf";
        $this->aOptions['Content-Disposition'] = $sNameFile;
        $this->checkbuffer();
		$oPdf = new Cezpdf('LETTER','portrait'); // Instancia de la clase PDF
        $oPdf->tempPath = TMP;
		$oPdf->selectFont('Helvetica.afm');      // Seleccionamos el tipo de letra
		$oPdf->ezSetCmMargins(3.6,2.5,3,3);      // Configuración de los margenes en centímetros
        $this->encabezado("CONSTANCIA DE ESTUDIO",$oPdf);
		$oPdf->ezStartPageNumbers(540,50,6,'','',1); // Insertar el número de página
        $this->showContenido($oPdf);
        $oPdf->ezStopPageNumbers(1,1);    // Detenemos la impresión de los números de página
        $this->cOutPut = $oPdf->ezOutput();
        $cFilePdf = $this->aOptions['Content-Disposition'];
        $this->savePdf( $cFilePdf );
        $cFileName = FULL_BASE_URL .DS. 'files' .DS. 'reportes' .DS. $cFilePdf;
        $oPdf->ezStream($this->aOptions); // Mostramos el reporte
        return $this->sFilePDF = $cFileName;
    }

    function encabezado( $sTitulo,$oPdf ){

        $oImage = WWW_ROOT . "img/Site/headrep.png" ;

        $oHeader = $oPdf->openObject();
        $oPdf->saveState();

        // --- INICIO DE CÓDIGO DE MARCA DE AGUA (WATERMARK) ---

        // 1. Configurar color gris muy claro (tenue)
        $oPdf->setColor(0.9, 0.9, 0.9); 

        // 2. Usamos una fuente para asegurar la compatibilidad con la rotación
        $oPdf->selectFont('Helvetica-Bold.afm'); 

        // 3. Definir el texto, rotación y coordenadas de inicio
        $sWatermarkText = Configure::read('Institucion.Siglas'); 
        $nFontSize = 130; 
        $nAngle = 45; // 45 grados de rotación
        
        // Coordenadas: Cerca de la esquina inferior izquierda 
        $nStartX = 100; 
        $nStartY = 100; 

        // 4. Añadir el texto: diagonal de abajo-izquierda a arriba-derecha
        $oPdf->addText($nStartX, $nStartY, $nFontSize, $sWatermarkText, $nAngle, 'left',-50);

        // 5. Restaurar el color a negro y la fuente predeterminada para el resto del contenido
        $oPdf->setColor(0, 0, 0); 
        $oPdf->selectFont('Helvetica.afm'); // Restaurar la fuente
        
        // --- FIN DE CÓDIGO DE MARCA DE AGUA ---
        $oPdf->addPngFromFile( $oImage, 30, 740, 540, 30 );
        $oPdf->setLineStyle(2,'round');
		$oPdf->line(30,730,570,730);

        $oPdf->addText(40,50,6,'Este documento fué generado por el usuario; ' . AuthComponent::user('name') );
        $oPdf->line(30,40,570,40);
        $oPdf->line(570,730,570,40);

        $oPdf->restoreState();
		$oPdf->closeObject();
		$oPdf->addObject($oHeader,'all');
        return;
    }    

    private function showContenido($oPdf){
        $oModel = new Firma();
        $aFirma = $oModel->find('first',array(
            'conditions' => array('Firma.codigo' => 'DIRECTORCE')
        ));
        $sFirma  = $aFirma['Firma']['texto'];
        $oModel = new Programa();
        $aPrograma = $oModel->getPrograma( $this->aDatos['nIdPrograma'] );
        $oModel = new Trayecto();
        $aTrayecto = $oModel->getTrayecto( $this->aDatos['trayecto_id'] );
        $sTrayecto = $aTrayecto['Trayecto']['nombre'];
        $oModel = new Estudiante();
        $aEstudiante = $oModel->getDatos( $this->aDatos['nIdEstudiante'], -1);
        $sDatos  = trim($aFirma['Firma']['datos']);
        //
        $sName = trim( $aEstudiante['Estudiante']['name'] );
        $nCedula = $this->FNC( $aEstudiante['Estudiante']['cedula']);
        //
        $nWidth = $oPdf->getTextWidth(12,"CONSTANCIA DE ESTUDIO");
        $nPos   = 306 - ($nWidth / 2);
        $oPdf->addText( $nPos,620,12,"<b>CONSTANCIA DE ESTUDIO</b>");
        $oPdf->ezSetDy(-120);

        $sText = "      Quien suscribe, $sDatos por  medio  de  la  presente  hace  constar que el (la) ciudadano (a) ";
        $sText .= "<b>$sName</b>, titular de la cédula de identidad No. <b>$nCedula</b>, ";
        $sText .= "actualmente cursa estudios en el PROGRAMA NACIONAL EN FORMACION ";
        $sText .= "<b>".$aPrograma['Programa']['nombre']."</b> en el <b>TRAYECTO ".$sTrayecto."</b>, ";
        $sText .= "durante el período <b>".$this->aDatos['periodo']."</b>.";

        $nWidthArea = $oPdf->ez['pageWidth'] - $oPdf->ez['rightMargin'] - $oPdf->ez['leftMargin'];        

        $aOptions = array(            
            'width' => $nWidthArea,
            'fontSize' => 10,
            'spacing' => 1.5,
            'justification' => 'full'
        );
        $oPdf->ezText($sText,10,$aOptions);

        $sText  = "     Constancia que se expide a petición de la parte interesada en <b>Higuerote el ";
        $sText .= date('d') ." de ". $this->currentMontch( date('m') ) ." de ".date('Y') ."</b>";
        $oPdf->ezSetDy(-50);
        $aOptions = array(
            'spacing' => 1.5,
            'justification' => 'left'
        );
        $oPdf->ezText($sText,10,$aOptions);
        $oPdf->ezSetDy(-50);
        $oPdf->ezText('Atentamente,',10,array('justification' => 'center'));
        $oPdf->ezSetDy(-30);
        $aOptions = array(
            'spacing' => 1,
            'justification' => 'center'
        );
        $oPdf->ezText($sFirma,10,$aOptions);
        return;        
    }    
}