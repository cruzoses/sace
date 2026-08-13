<?php

App::uses('Component', 'Controller');

class ArrayToObjectComponent extends Component {

    function startup(Controller $controller){
        $this->Controller = $controller;
    }

    function convert($aMatriz,&$obj){
        foreach ($aMatriz as $key => $value) {
            if ( is_array( $value ) ) {
                $obj->$key = new stdClass();
                $this->array_to_obj($value,$obj->$key);
            } else {
                $obj->$key = $value;
            }
        }
        return $obj;
    }
}