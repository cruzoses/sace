<?php
App::uses('AppModel', 'Model');

class Docente extends AppModel {

	public $actsAs = array(
		'Containable',
		'Search.Searchable'
	);
	
	public $displayField = 'nombres';

	public $virtualFields = array(
		'name' => 'CONCAT(Docente.cedula," : ",Docente.nombres," ",Docente.apellidos)',
		'full' => 'CONCAT(Docente.nombres," ",Docente.apellidos)'
	);

	public $validate = array(
		'cedula' => array(
			'numeric' => array(
				'rule' => array('numeric'),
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
		'nombres' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'apellidos' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'fecha_nacimiento' => array(
			'date' => array(
				'rule' => array('date'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'sexo' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'email' => array(
			'email' => array(
				'rule' => array('email'),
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
		'activo' => array(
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
		'id' => array(
			'type' => 'value',
			'field' => 'Docente.id'
		),
		'cedula' => array(
			'type' => 'value',
			'field' => 'Docente.cedula'
		),
		'nombres' => array(
			'type' => 'like',
			'encode' => true,
			'field' => 'Docente.nombres'
		),
		'apellidos' => array(
			'type' => 'like',
			'encode' => true,
			'field' => 'Docente.apellidos'
		),
		'sexo' => array(
			'type' => 'value',
			'field' => 'Docente.sexo'
		)
	);

	public $belongsTo = array(
		'Sede' => array(
			'className' => 'Sede',
			'foreignKey' => 'sede_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Usuario' => array(
			'className' => 'Usuario',
			'foreignKey' => 'usuario_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public $hasMany = array(
		'Curso' => array(
			'className' => 'Curso',
			'foreignKey' => 'docente_id',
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
		'ContenidoCurso' => array(
			'className' => 'ContenidoCurso',
			'foreignKey' => 'docente_id',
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
		'PostgradoCurso' => array(
			'className' => 'PostgradoCurso',
			'foreignKey' => 'docente_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		)
	);

	public function getDatos($id, $nValue = -1){
		return $this->find('first',array(
			'conditions' => array('Docente.id' => $id),
			'recursive' => $nValue
		));
	}

	public function getLista(){
		return $this->find('list',array(
			'fields' => array('Docente.id','Docente.name'),
			'conditions' => array('Docente.activo' => 1)
		));
	}

	public function getActivos(){
		return $this->find('list',array(
			'fields' => array('Docente.cedula','Docente.name'),
			'conditions' => array('Docente.activo' => 1)
		));
	}	

	public function getDocenteActivo($id){
		return $this->find('first',array(
			'conditions' => array('Docente.usuario_id' => $id)
		));
	}

	public function getDocenteUser($id, $nValue = -1){
		return $this->find('first',array(
			'conditions' => array('Docente.usuario_id' => $id),
			'recursive' => $nValue
		));
	}

	public function getCursosAsignados($nCedula){
		return $this->Curso->find('all',array(			
			'conditions' => array(
				'Curso.docentes LIKE' => '%'.$nCedula.'%',
				'Curso.activo' => 1
			),
			'recursive' => -1,
			'fields' => array('Curso.periodo_id','Periodo.codigo'),
			'group' => array('Curso.periodo_id','Periodo.codigo'),
			'order' => array('Curso.periodo_id' => 'DESC'),
			'joins' => array(
				array(
					'table' => 'periodos',
					'alias' => 'Periodo',
					'type'  => 'LEFT',
					'conditions' => array('Periodo.id = Curso.periodo_id')
				)
			)
		));
	}

	public function getCursosPostgrado($id){
		return $this->PostgradoCurso->find('all',array(
			'conditions' => array('PostgradoCurso.docente_id' => $id),
			'recursove' => 2
		));
	}

	public function getIdentificador($id,$nLevel = -1){
		$oModel = $this->find('first',array(
			'conditions' => array('Docente.id' => $id),
			'recursive' => $nLevel
		));
		$aNombres = explode(' ',$oModel['Docente']['nombres']);
		$aApellidos = explode(' ',$oModel['Docente']['apellidos']);
		return $aNombres[0] .' '. $aApellidos[0];
	}
}
