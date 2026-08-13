<?php

App::uses('Model', 'Model');
App::uses('CakeTime', 'Utility');

class AppModel extends Model {

    public function getLastQuery( $fromWhereClause = false ){
        $dbo = $this->getDatasource();
        $dbo->fullDebug = true;
        $logs = $dbo->getLog();
        $lastLog = end($logs['log']);
        if ($fromWhereClause) {
            return strstr($lastLog['query'], 'WHERE');
        }
        $dbo->fullDebug = false;
        return $lastLog['query'];
    }

	public function afterFind($results, $primary = false) {

		foreach ( $results as $key => $val ) {

			if ( isset( $val['Acto']['fecha'] ) ) {
				$results[$key]['Acto']['fecha'] = $this->sqlToDate($val['Acto']['fecha']);
			}

			if ( isset( $val['CargaNota']['desde'] ) ) {
				$results[$key]['CargaNota']['desde'] = $this->sqlToDate($val['CargaNota']['desde']);
			}

			if ( isset( $val['CargaNota']['hasta'] ) ) {
				$results[$key]['CargaNota']['hasta'] = $this->sqlToDate($val['CargaNota']['hasta']);
			}

			if ( isset( $val['Usuario']['fecha_nacimiento'] ) ) {
				$results[$key]['Usuario']['fecha_nacimiento'] = $this->sqlToDate($val['Usuario']['fecha_nacimiento']);
			}

			if ( isset( $val['Periodo']['inicio'] ) ) {
				$results[$key]['Periodo']['inicio'] = $this->sqlToDate($val['Periodo']['inicio']);
			}

			if ( isset( $val['Periodo']['cierre'] ) ) {
				$results[$key]['Periodo']['cierre'] = $this->sqlToDate($val['Periodo']['cierre']);
			}

			if ( isset( $val['Estudiante']['fecha_nacimiento'] ) ) {
				$results[$key]['Estudiante']['fecha_nacimiento'] = $this->sqlToDate($val['Estudiante']['fecha_nacimiento']);
			}

			if ( isset( $val['Estudiante']['fecha_notas'] ) ) {
				$results[$key]['Estudiante']['fecha_notas'] = $this->sqlToDate($val['Estudiante']['fecha_notas']);
			}

			if ( isset( $val['EstudiantePrograma']['fecha_egreso'] ) ) {
				$results[$key]['EstudiantePrograma']['fecha_egreso'] = $this->sqlToDate($val['EstudiantePrograma']['fecha_egreso']);
			}

			if ( isset( $val['Docente']['fecha_nacimiento'] ) ) {
				$results[$key]['Docente']['fecha_nacimiento'] = $this->sqlToDate($val['Docente']['fecha_nacimiento']);
			}

			if ( isset( $val['Oferta']['hasta'] ) ) {
				$results[$key]['Oferta']['hasta'] = $this->sqlToDate($val['Oferta']['hasta']);
			}

			if ( isset( $val['ContenidoCurso']['fecha'] ) ) {
				$results[$key]['ContenidoCurso']['fecha'] = $this->sqlToDate($val['ContenidoCurso']['fecha']);
			}

			if ( isset( $val['Contenido']['desde'] ) ) {
				$results[$key]['Contenido']['desde'] = $this->sqlToDate($val['Contenido']['desde']);
			}

			if ( isset( $val['Contenido']['hasta'] ) ) {
				$results[$key]['Contenido']['hasta'] = $this->sqlToDate($val['Contenido']['hasta']);
            }

			if ( isset( $val['PostgradoOferta']['fecha_inicio'] ) ) {
				$results[$key]['PostgradoOferta']['fecha_inicio'] = $this->sqlToDate($val['PostgradoOferta']['fecha_inicio']);
			}

			if ( isset( $val['PostgradoOferta']['fecha_cierre'] ) ) {
				$results[$key]['PostgradoOferta']['fecha_cierre'] = $this->sqlToDate($val['PostgradoOferta']['fecha_cierre']);
			}

			if ( isset( $val['Participante']['fecha_nacimiento'] ) ) {
				$results[$key]['Participante']['fecha_nacimiento'] = $this->sqlToDate($val['Participante']['fecha_nacimiento']);
			}            
		}
		return $results;
	}

    public function beforeValidate( $options = array() ) {
        
        if ( isset( $this->data['Acto']['fecha'] ) && !empty( $this->data['Acto']['fecha']) ) {
            $this->data['Acto']['fecha'] = $this->dateToSQL($this->data['Acto']['fecha']);
        }

        if ( isset( $this->data['Usuario']['fecha_nacimiento'] ) && !empty( $this->data['Usuario']['fecha_nacimiento']) ) {
            $this->data['Usuario']['fecha_nacimiento'] = $this->dateToSQL($this->data['Usuario']['fecha_nacimiento']);
        }

        if ( isset( $this->data['CargaNota']['desde'] ) && !empty( $this->data['CargaNota']['desde'] ) ) {
            $this->data['CargaNota']['desde'] = $this->dateToSQL( $this->data['CargaNota']['desde'] );
        }

        if ( isset( $this->data['CargaNota']['hasta'] ) && !empty( $this->data['CargaNota']['hasta'] ) ) {
            $this->data['CargaNota']['hasta'] = $this->dateToSQL( $this->data['CargaNota']['hasta'] );
        }
    
        if ( isset( $this->data['Periodo']['inicio'] ) && !empty( $this->data['Periodo']['inicio'] ) ) {
            $this->data['Periodo']['inicio'] = $this->dateToSQL( $this->data['Periodo']['inicio'] );
        }

        if ( isset( $this->data['Periodo']['cierre'] )  && !empty( $this->data['Periodo']['cierre'] ) ) {
            $this->data['Periodo']['cierre'] = $this->dateToSQL( $this->data['Periodo']['cierre'] );
        }

        if ( isset( $this->data['Estudiante']['fecha_nacimiento'] ) && !empty($this->data['Estudiante']['fecha_nacimiento']) ) {
            $this->data['Estudiante']['fecha_nacimiento'] = $this->dateToSQL($this->data['Estudiante']['fecha_nacimiento']);
        }

        if ( isset( $this->data['Estudiante']['fecha_notas'] ) && !empty($this->data['Estudiante']['fecha_notas']) ) {
            $this->data['Estudiante']['fecha_notas'] = $this->dateToSQL($this->data['Estudiante']['fecha_notas']);
        }

        if ( isset( $this->data['EstudiantePrograma']['fecha_egreso'] ) && !empty($this->data['EstudiantePrograma']['fecha_egreso']) ) {
            $this->data['EstudiantePrograma']['fecha_egreso'] = $this->dateToSQL($this->data['EstudiantePrograma']['fecha_egreso']);
        }

        if ( isset( $this->data['Docente']['fecha_nacimiento'] ) && !empty( $this->data['Docente']['fecha_nacimiento']) ) {
            $this->data['Docente']['fecha_nacimiento'] = $this->dateToSQL($this->data['Docente']['fecha_nacimiento']);
        }

        if ( isset( $this->data['Oferta']['hasta'] ) && !empty( $this->data['Oferta']['hasta']) ) {
            $this->data['Oferta']['hasta'] = $this->dateToSQL($this->data['Oferta']['hasta']);
        }

        if ( isset( $this->data['ContenidoCurso']['fecha'] ) && !empty( $this->data['ContenidoCurso']['fecha']) ) {
            $this->data['ContenidoCurso']['fecha'] = $this->dateToSQL($this->data['ContenidoCurso']['fecha']);
        }

        if ( isset( $this->data['Contenido']['desde'] ) && !empty( $this->data['Contenido']['desde'] ) ) {
            $this->data['Contenido']['desde'] = $this->dateToSQL( $this->data['Contenido']['desde'] );
        }

        if ( isset( $this->data['Contenido']['hasta'] ) && !empty( $this->data['Contenido']['hasta'] ) ) {
            $this->data['Contenido']['hasta'] = $this->dateToSQL( $this->data['Contenido']['hasta'] );
        }

        if ( isset( $this->data['PostgradoOferta']['fecha_inicio'] ) && !empty( $this->data['PostgradoOferta']['fecha_inicio'] ) ) {
            $this->data['PostgradoOferta']['fecha_inicio'] = $this->dateToSQL( $this->data['PostgradoOferta']['fecha_inicio'] );
        }

        if ( isset( $this->data['PostgradoOferta']['fecha_cierre'] ) && !empty( $this->data['PostgradoOferta']['fecha_cierre'] ) ) {
            $this->data['PostgradoOferta']['fecha_cierre'] = $this->dateToSQL( $this->data['PostgradoOferta']['fecha_cierre'] );
        }

        if ( isset( $this->data['Participante']['fecha_nacimiento'] ) && !empty( $this->data['Participante']['fecha_nacimiento']) ) {
            $this->data['Participante']['fecha_nacimiento'] = $this->dateToSQL($this->data['Participante']['fecha_nacimiento']);
        }
        
    }

	public function beforeSave($options = array()) {
		parent::beforeSave($options);
		return true;
	}
    
    public function dateToSQL($dateString){
        $sDate = str_replace("-","/",$dateString);
        $original_date = explode('/',$sDate);
        $day   = $original_date[0]; 
        $month = $original_date[1];
        $year  = $original_date[2];         
        return  $year.'-'.$month.'-'.$day;
    }

    public function sqlToDate($dateString){
        $original_date = explode('-',$dateString);
        $day   = $original_date[2];
        $month = $original_date[1];
        $year  =  $original_date[0]; 
        return  $day.'-'.$month.'-'.$year;
    }

    public function alphaNumericDashUnderscore($check){
        $value = array_values($check);
        $value = $value[0];
        return preg_match('|^[0-9a-zA-Z_-]*$|', $value);
    }

}
