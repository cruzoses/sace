<?php
App::uses('AppModel', 'Model');

class AsignaturaPrograma extends AppModel {

	public $actsAs = array('Search.Searchable');

	public $validate = array(
		'programa_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'trayecto_id' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'asignatura_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'unique' => array(
				'rule' => array('isUnique', array('programa_id','trayecto_id','asignatura_id'), false),
				'message' => 'Programa - Trayecto Y Asignatura ya están registrados'
			)
		),
		'activa' => array(
			'boolean' => array(
				'rule' => array('boolean'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
	);

	public $filterArgs = array(
		'programa_id' => array(
			'type' => 'value',
			'field' => 'AsignaturaPrograma.programa_id'
		),
		'trayecto_id' => array(
			'type' => 'value',
			'field' => 'AsignaturaPrograma.trayecto_id'
		),
		'asignatura_id' => array(
			'type' => 'value',
			'field' => 'AsignaturaPrograma.asignatura_id'
		),
		'grupo' => array(
			'type'  => 'value',
			'field' => 'AsignaturaPrograma.grupo_asignatura_id'
		)
	);

	public $belongsTo = array(
		'Programa' => array(
			'className' => 'Programa',
			'foreignKey' => 'programa_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Trayecto' => array(
			'className' => 'Trayecto',
			'foreignKey' => 'trayecto_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Asignatura' => array(
			'className' => 'Asignatura',
			'foreignKey' => 'asignatura_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'GrupoAsignatura' => array(
			'className' => 'GrupoAsignatura',
			'foreignKey' => 'grupo_asignatura_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public function getMalla($nProgramaId){
		return $this->query(
			$sQuery = "
				SELECT Asignatura.id AS id,CONCAT( Asignatura.codigo,' : ',Asignatura.nombre) AS name
				FROM asignatura_programas AS Malla, asignaturas AS Asignatura
				WHERE Malla.programa_id = {$this->request->data['nPrograma']}
				AND Malla.asignatura_id = Asignatura.id"
		);
	}

	public function getAsignaturas($nProgramaId)
	{
		return $this->find('all',array(
			'conditions' => array('AsignaturaPrograma.programa_id' => $nProgramaId),
			'order' => array(
            	'CAST(AsignaturaPrograma.trayecto_id AS UNSIGNED) ASC',
            	'CAST(AsignaturaPrograma.asignatura_id AS UNSIGNED) ASC'
        	)
		));
	}

	public function getAsignaturasEnProgramas($id)
	{
		return $this->find('all',array(
			'recursive' => -1,
			'fields' => array(
				'AsignaturaPrograma.trayecto_id','AsignaturaPrograma.programa_id','AsignaturaPrograma.asignatura_id',
				'Programa.id','Programa.codigo','Programa.nombre','Trayecto.codigo','Asignatura.id',
				'Asignatura.codigo','Asignatura.nombre','Asignatura.creditos,Asignatura.convalidacion'
			),
			'conditions' => array('AsignaturaPrograma.programa_id' => $id),
			'joins' => array(
				array(
					'table' => 'programas',
					'alias' => 'Programa',
					'type'  => 'LEFT',
					'conditions' => array('Programa.id = AsignaturaPrograma.programa_id')
				),
				array(
					'table' => 'trayectos',
					'alias' => 'Trayecto',
					'type'  => 'LEFT',
					'conditions' => array('Trayecto.id = AsignaturaPrograma.trayecto_id')
				),
				array(
					'table' => 'asignaturas',
					'alias' => 'Asignatura',
					'type'  => 'LEFT',
					'conditions' => array('Asignatura.id = AsignaturaPrograma.asignatura_id')
				)
			),
			'order' => array(
				'CAST(AsignaturaPrograma.trayecto_id AS UNSIGNED) ASC',
				'CAST(AsignaturaPrograma.asignatura_id AS UNSIGNED) ASC'
			)
		));
	}

	public function getNotaMinima($nPrograma,$nAsignatura)
	{
		return $this->find('first',array(
			'conditions' => array(
				'AsignaturaPrograma.programa_id' => $nPrograma,
				'AsignaturaPrograma.asignatura_id' => $nAsignatura
			),
			'recursive' => -1
		));
	}
}
