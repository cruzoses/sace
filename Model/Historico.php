<?php
App::uses('AppModel', 'Model');

class Historico extends AppModel {

	public $actsAs = array('Search.Searchable');

	public $validate = array(
		'estudiante_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'periodo_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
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
				'rule' => array('isUnique', array('estudiante_id','periodo_id','asignatura_id'), false),
				'message' => 'Ya existe un registro con estos datos'
			)			
		),
		'seccion' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'calificacion' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
	);

	public $filterArgs = array(
		'estudiante_id' => array(
			'field' => 'Historico.estudiante_id',
			'type' => 'value'
		),
		'periodo_id' => array(
			'field' => 'Historico.periodo_id',
			'type' => 'value'
		),
		'asignatura_id' => array(
			'field' => 'Historico.asignatura_id',
			'type' => 'value'
		),
	);

	public $belongsTo = array(
		'Estudiante' => array(
			'className' => 'Estudiante',
			'foreignKey' => 'estudiante_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Periodo' => array(
			'className' => 'Periodo',
			'foreignKey' => 'periodo_id',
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
		)
	);

	public function getHistoricoEstudinate($nId){
		return $this->find('all',array(
			'conditions' => array('Historico.estudiante_id' => $nId),
			'recursive' => 1,
		));
	}
	
	public function getPeriodoHistoricoEstudinate($nId,$nPer){
		return $this->find('all',array(
			'conditions' => array(
				'Historico.estudiante_id' => $nId,
				'Historico.periodo_id' => $nPer
			),
			'recursive' => 1,
		));
	}

	public function getPeriodosCargados($nId){
		return $this->find('all',array(
			'conditions' => array('Historico.estudiante_id' => $nId),			
			'recursive' => 1,
			'fields' => array('Periodo.id','Periodo.codigo','Periodo.nombre'),
			'order' => array('Historico.periodo_id' => 'ASC'),
			'group' => array('Historico.periodo_id'),
		));
	}

	public function getNotasCargadas($nPeriodo,$nAsignatura,$sSeccion=null){
		$aOptions = array(
			'Historico.periodo_id' => $nPeriodo,
			'Historico.asignatura_id' => $nAsignatura
		);
		if($sSeccion != ''){
			$aOptions['Historico.seccion'] = $sSeccion;
		}
		return $this->find('all',array('conditions' => $aOptions));
	}

	public function getSeccionNotasCargadas($nPeriodo,$nAsignatura){
		return $this->find('all',array(
			'conditions' => array(
				'Historico.periodo_id' => $nPeriodo,
				'Historico.asignatura_id' => $nAsignatura
			),
			'recursive' => -1,
			'fields' => array('Historico.seccion'),
			'group' => array('Historico.seccion')
		));
	}	

	public function getItemHistorico($id){
		return $this->find('first',array(
			'conditions' => array('Historico.id' => $id),
			'recursive' => -1
		));
	}

	public function getCalificacion($nEstudiante,$nAsignatura){
		return $this->find('all',array(
			'conditions' => array(
				'Historico.estudiante_id' => $nEstudiante,
				'Historico.asignatura_id' => $nAsignatura
			),
			'fields' => array(
				'MAX(Historico.periodo_id)','Historico.asignatura_id','Historico.seccion',
				'MAX(Historico.calificacion) AS nota','Historico.calificacion','Historico.responsable',
				'Periodo.codigo','Periodo.nota_minima'
			)
		));
	}

	public function getUltimaNota($nEstudiante,$nAsignatura){
		return $this->query(
			"SELECT Max(periodo_id) AS periodo_id, MAX(seccion) AS seccion, MAX(calificacion) AS nota, 
				MAX(responsable) AS responsable
				FROM historicos AS Historico
				WHERE estudiante_id = $nEstudiante
				AND asignatura_id = $nAsignatura
				AND calificacion <> 'R' "
		);
	}
}
