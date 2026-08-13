<?php

App::uses('AppModel', 'Model');

class Graduando extends AppModel {

	public $validate = array(
		'acto_id' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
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
		'indice' => array(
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
		'Acto' => array(
			'className' => 'Acto',
			'foreignKey' => 'acto_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Programa' => array(
			'className' => 'Programa',
			'foreignKey' => 'programa_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'Carrera' => array(
			'className' => 'Carrera',
			'foreignKey' => 'carrera_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),		
		'Estudiante' => array(
			'className' => 'Estudiante',
			'foreignKey' => 'estudiante_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);

	public function getDatos($id, $nValue = -1){
		return $this->find('first',array(
			'conditions' => array('Graduando.id' => $id),
			'recursive' => $nValue
		));
	}	

	public function getRegistro($aDatos){
		return $this->find('count',array(
			'conditions' => array(
				'Graduando.institucion' => $aDatos['Graduando']['institucion'],
				'Graduando.acto_id' => $aDatos['Graduando']['acto_id'],
				'Graduando.programa_id' => $aDatos['Graduando']['programa_id'],
				'Graduando.estudiante_id' => $aDatos['Graduando']['estudiante_id']
			)
		));
	}

	public function getProgramasInActo($nSede,$nActo){
		return $this->find('all',array(
            'conditions' => array(
				'Graduando.institucion' => $nSede,
                'Graduando.acto_id' => $nActo
            ),
            'fields' => array('Graduando.programa_id'),
            'group' => array('Graduando.programa_id')
		));
	}

	public function getCarrerasInActo($nSede,$nActo,$nCarrera = null){
		if(null == $nCarrera){
			$aFiltro = array('Graduando.institucion' => $nSede, 'Graduando.acto_id' => $nActo);
		}else{
			$aFiltro = array('Graduando.institucion' => $nSede, 'Graduando.acto_id' => $nActo, 'Graduando.carrera_id' => $nCarrera);
		}
		return $this->find('all',array(
            'conditions' => $aFiltro,
            'fields' => array('Graduando.carrera_id'),
            'group' => array('Graduando.carrera_id'),
			'order' => array('Graduando.carrera_id')
		));
	}	

	public function getActoAndPrograma($nSede, $nActo,$nPrograma){
		return $this->find('all',array(
			'conditions' => array(
				'Graduando.institucion' => $nSede,
				'Graduando.acto_id' => $nActo,
				'Graduando.programa_id' => $nPrograma
			),
			'order' => array('Graduando.indice' => 'desc')
		));
	}

	public function getActoAndCarrera($nSede,$nActo,$nCarrera){
		return $this->find('all',array(
			'conditions' => array(
				'Graduando.institucion' => $nSede,
				'Graduando.acto_id' => $nActo,
				'Graduando.carrera_id' => $nCarrera
			),
			'order' => array(
			    'Graduando.carrera_id',
			    'Estudiante.apellidos COLLATE utf8mb4_spanish_ci',
			    'Estudiante.nombres COLLATE utf8mb4_spanish_ci'
			)
			//'order' => array('Graduando.indice' => 'desc')
		));
	}

	public function listaGraduandos($nId){
		return $this->find('all',array(
			'conditions' => array(
				'Graduando.acto_id' => $nId
			)
		));
	}

	public function totalGraduandos($nId){
		return $this->find('count',array(
			'conditions' => array(
				'Graduando.acto_id' => $nId
			)
		));
	}

    public function searchConditions($passedArgs = array()) {

        $aConditions = array();
 
        foreach ( $passedArgs as $searchKey => $searchValue) {
            switch ($searchKey) {
                case 'id':
                    $aConditions[] = array('Graduando.id' => $searchValue);
                    break;
                case 'institucion':
                    $aConditions[] = array('Graduando.institucion' => $searchValue);
                    break;
                case 'acto_id':
                    $aConditions[] = array('Graduando.acto_id' => $searchValue);
                    break;
				case 'programa_id':
						$aConditions[] = array('Graduando.programa_id' => $searchValue);
						break;
                case 'carrera_id':
                    $aConditions[] = array('Graduando.carrera_id' => $searchValue);
                    break;
                case 'estudiante_id':
                    $aConditions[] = array('Graduando.estudiante_id' => $this->getEstudiante($searchValue));
                    break;
                case 'indice':
                    $aConditions[] = array('Graduando.indice' => $searchValue);
                    break;
                case 'page':
                    // skip standard search keys because they are
                    // for paginate not aConditions
                    break;
                default:
                    $aConditions[] = array($searchKey => $searchValue);
                    break;
            }
        }
        $aConditions = array_merge($aConditions);
        return $aConditions;
    }

	private function getEstudiante($nValue){
		$aResult = $this->Estudiante->findByCedula($nValue);
		return $aResult['Estudiante']['id'];
	}
}
