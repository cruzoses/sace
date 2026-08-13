<?php

class EmailConfig {

    public $default = array(
        'host'      => 'www.uptbal.edu.ve',
        'from' => array('otic@uptbal.edu.ve' => 'U.P.T.B.A.L'),
        'port'      => 587,
        'username'  => 'otic@uptbal.edu.ve',
        'password'  => 'Uptbal2web.*',
        'client'    =>  'uptbal.edu.ve',
        'log'       => true,
        'charset' => 'utf-8',
        'headerCharset' => 'utf-8',         
        'transport' => 'Smtp',
    );    

}