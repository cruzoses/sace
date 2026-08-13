<?php
App::uses('AppModel', 'Model');

class SituacionParticipante extends AppModel {

	public $validate = array(
		'postgrado_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'participante_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'postgrado_asignatura_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'postgrado_periodo_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
	);

	public $belongsTo = array(
		'Postgrado' => array(
			'className' => 'Postgrado',
			'foreignKey' => 'postgrado_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Participante' => array(
			'className' => 'Participante',
			'foreignKey' => 'participante_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'PostgradoAsignatura' => array(
			'className' => 'PostgradoAsignatura',
			'foreignKey' => 'postgrado_asignatura_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'PostgradoPeriodo' => array(
			'className' => 'PostgradoPeriodo',
			'foreignKey' => 'postgrado_periodo_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public function getInscripciones($id){
		return $this->find('count',array(
			'conditions' => array('SituacionParticipante.participante_id' => $id)
		));
	}

	public function getTrayectosAndAsignatura($aValues = array()){
		return $this->find('count',array(
			'conditions' => array(
				'SituacionParticipante.postgrado_id' => $aValues['SituacionParticipante']['postgrado_id'],
				'SituacionParticipante.participante_id' => $aValues['SituacionParticipante']['participante_id'],
				'SituacionParticipante.postgrado_trayecto_id' => $aValues['SituacionParticipante']['postgrado_trayecto_id'],
				'SituacionParticipante.postgrado_asignatura_id' => $aValues['SituacionParticipante']['postgrado_asignatura_id'],
			)
		));
	}

	public function getSituacionAndParticipante($nIdPostgrado,$nIdParticipante){
		return $this->find('all',array(
			'conditions' => array(
				'SituacionParticipante.postgrado_id' => $nIdPostgrado,
				'SituacionParticipante.participante_id' => $nIdParticipante,
				'SituacionParticipante.calificacion != ' => ''
			),
			'order'	=> 'SituacionParticipante.postgrado_trayecto_id'
		));
	}

	public function getForConditions($nIdPostgrado,$nParticipanteId,$nTrayectoId,$nMateriaId){
		return $this->find('first',array(
			'conditions' => array(
				'SituacionParticipante.postgrado_id' => $nIdPostgrado,
				'SituacionParticipante.participante_id' => $nParticipanteId,
				'SituacionParticipante.postgrado_trayecto_id' => $nTrayectoId,
				'SituacionParticipante.postgrado_asignatura_id' => $nMateriaId
			),
			'recursive' => -1
		));
	}
}
