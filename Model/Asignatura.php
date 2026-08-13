<?php

App::uses('AppModel', 'Model');

class Asignatura extends AppModel {

	public $actsAs = array('Search.Searchable');
	public $displayField = 'nombre';
	public $virtualFields = array('name' => 'CONCAT(Asignatura.codigo," : ",Asignatura.nombre)');

	public $validate = array(
		'codigo' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
			'unique' => array(
				'rule' => 'isUnique',
				'message' => 'Ya está registrado'
			)
		),
		'nombre' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'creditos' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'costo' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'horas_teoricas' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'horas_practicas' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'frecuencia' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'tipo_nota' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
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
		'control' => array(
			'type' => 'value',
			'field' => 'Asignatura.id'
		),
		'codigo' => array(
			'type' => 'value',
			'field' => 'Asignatura.codigo'
		),
		'nombre' => array(
			'type' => 'like',
			'field' => 'Asignatura.nombre'
		),
		'grupo' => array(			
			'type' => 'value',
			'formField' => 'grupo',
			'field' => 'Asignatura.grupo_asignatura_id'
		),
		'activa' => array(
			'type' => 'value',
			'field' => 'Asignatura.activa'
		)
	);

	public $belongsTo = array(
		'GrupoAsignatura' => array(
			'className' => 'GrupoAsignatura',
			'foreignKey' => 'grupo_asignatura_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public $hasMany = array(
		'AsignaturaPrograma' => array(
			'className' => 'AsignaturaPrograma',
			'foreignKey' => 'asignatura_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		),
		'Curso' => array(
			'className' => 'Curso',
			'foreignKey' => 'asignatura_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		),
		'DetalleOferta' => array(
			'className' => 'DetalleOferta',
			'foreignKey' => 'asignatura_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		),
		'Historico' => array(
			'className' => 'Historico',
			'foreignKey' => 'asignatura_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		),
		'Resultado' => array(
			'className' => 'Resultado',
			'foreignKey' => 'asignatura_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		),
	);

	public function getAsignatura($id){
		return $this->find('first',array(
			'conditions' => array('Asignatura.id' => $id),
			'recursive' => -1
		));
	}

	public function getByCodigo($sCodigo){
		return $this->find('first',array(
			'conditions' => array('Asignatura.codigo' => $sCodigo),
			'recursive' => -1
		));
	}

	public function getMalla($nPrograma,$nTrayecto){
		return $this->find('list',array(
			'conditions' => array(
				'AsignaturaPrograma.programa_id' => $nPrograma,
				'AsignaturaPrograma.trayecto_id' => $nTrayecto,
			),
			'fields' => array('Asignatura.id','Asignatura.name'),
			'joins' => array(
				array(
					'table' => 'asignatura_programas',
					'alias' => 'AsignaturaPrograma',
					'type'  => 'INNER',
					'conditions' => array(
						'AsignaturaPrograma.asignatura_id = Asignatura.id'
					)
				)
			)
		));
	}

	public function getMallaPrograma($nPrograma){
		return $this->find('list',array(
			'conditions' => array(
				'AsignaturaPrograma.programa_id' => $nPrograma,
			),
			'fields' => array('Asignatura.id','Asignatura.name'),
			'joins' => array(
				array(
					'table' => 'asignatura_programas',
					'alias' => 'AsignaturaPrograma',
					'type'  => 'INNER',
					'conditions' => array(
						'AsignaturaPrograma.asignatura_id = Asignatura.id'
					)
				)
			)
		));
	}
	
	public function getFieldsForReport(){
		return $this->find('all',array(
			'recursive' => -1,
			'fields' => array(
				'Asignatura.codigo','Asignatura.nombre',
				'Asignatura.creditos','Asignatura.activa'
			)
		));
	}
}
