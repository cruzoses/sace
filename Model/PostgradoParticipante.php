<?php
App::uses('AppModel', 'Model');

class PostgradoParticipante extends AppModel {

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
			'isUnique' => array(
				'rule' => array('isUnique', array(
					'postgrado_id','participante_id'
				),false),
				'message' => 'Ya está registrado'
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
		)
	);

	public function getParticipante($nParticipante){
		return $this->Participante->getDatos($nParticipante);		
	}	

	public function getRegistros($nParticipante){
		return $this->find('all',array(
			'conditions' => array(
				'PostgradoParticipante.participante_id' => $nParticipante,
				'PostgradoParticipante.activo' => 1
			)
		));
	}

	public function getPostgradosAsociados($nParticipante){
		return $this->find('list',array(
			'conditions' => array(
				'PostgradoParticipante.participante_id' => $nParticipante,
				'PostgradoParticipante.activo' => 1
			)
		));
	}	

	public function getPostgradoAndParticipante($id){
		return $this->find('count',array(
			'conditions' => array(
				'PostgradoParticipante.participante_id' => $id,
				'PostgradoParticipante.activo' => 1
			)
		));
	}	
}
