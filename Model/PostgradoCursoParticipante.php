<?php
App::uses('AppModel', 'Model');

class PostgradoCursoParticipante extends AppModel {

	public $validate = array(
		'postgrado_curso_id' => array(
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
		'unique' => array(
			'rule' => array('isUnique', array(
				'postgrado_curso_id','participante_id'), false
			),
			'message' => 'Ya registrado en el postgrado'
		)				
	);

	public $belongsTo = array(
		'Participante' => array(
			'className' => 'Participante',
			'foreignKey' => 'participante_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'PostgradoCurso' => array(
			'className' => 'PostgradoCurso',
			'foreignKey' => 'postgrado_curso_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public function getParticipanteAndCurso($aValues = array() ){
		return $this->find('count',array(
			'conditions' => array(
				'PostgradoCursoParticipante.participante_id' => $aValues['PostgradoCursoParticipante']['participante_id'],
				'PostgradoCursoParticipante.postgrado_curso_id' => $aValues['PostgradoCursoParticipante']['postgrado_curso_id'],
			)
		));
	}
}
