<?php

App::uses('AppController', 'Controller');
App::uses('CakeTime', 'Utility');
App::uses('CakeNumber', 'Utility');
App::import('Vendor','Cezpdf',array('file' => 'Cezpdf' .DS. 'XCezpdf.php'));

if (!defined('DIR_REPORT')) {
	define('DIR_REPORT', WWW_ROOT . "files" .DS. "reportes" .DS);
}

class PostgrarepController extends AppController {

    public $uses = array('Participante','Postgrado');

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

	public function beforeFilter() {
		parent::beforeFilter();
		if ( ! is_dir( $this->cOutDir ) ) {
            if( !mkdir($this->cOutDir, 0777, true) ){
				$this->Flash->error('Error al crear el destino del reporte. Inténtalo de nuevo.');
				return $this->redirect( Router::url('/'));
			}
        }
	}

	public function isAuthorized($user){

		if( $user['rol_id'] <= 3 ) {

			return true;

		} else {

			if($this->Auth->user('id')){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}
		return parent::isAuthorized($user);
	}

    public function situacion( $nParticipanteId = null, $nPostgradoId = null ){
		if ( !$this->Participante->exists($nParticipanteId) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ( !$this->Postgrado->exists($nPostgradoId) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
        App::uses('SituacionPostgrado', 'Report');
        $aResult = $this->Participante->getSituacion($nPostgradoId,$nParticipanteId);
        $oReport = new SituacionPostgrado( $nPostgradoId,$nParticipanteId );
        $oReport->createReport();
        $this->autoRender = false;
    }

    public function notas( $nParticipanteId = null, $nPostgradoId = null ){
		if ( !$this->Participante->exists($nParticipanteId) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		if ( !$this->Postgrado->exists($nPostgradoId) ) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}		
        App::uses('NotasPostgrado', 'Report');
        $oReport = new NotasPostgrado( $nPostgradoId,$nParticipanteId );
		$this->set('nParticipanteId',$nParticipanteId);
		$this->set('sFileName',$oReport->createReport());
		//$this->layout = false;
        $this->render('/Reportes/notaspostgrado');
    }
	
}
?>