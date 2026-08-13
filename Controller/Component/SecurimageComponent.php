<?php

App::uses('Component', 'Controller');

App::import('Vendor','Securimage',array('file' => 'SecurImage' .DS. 'securimage.php'));

class SecurimageComponent extends Component {

    protected $controller = null;

    public $aOptions = array(
        'captcha_type' => 1,
        'image_width' => 150,
        'image_height' => 56,
    );
    
    public function initialize(Controller $controller) {
        $controller->Securimage = new Securimage($this->aOptions);
    }

    public function startup(Controller $controller) {
        $controller->set('securimage', $controller->Securimage);
        // Generate Captcha
        if($controller->params['action'] == 'securimage'){
            $this->_generateCaptcha($controller);
        }
    }

    public function shutdown(Controller $controller) {}

    private function _generateCaptcha(Controller $controller) {
        //$controller->autoLayout = false;
        $controller->set('captcha_data',$controller->Securimage->show());
    }

}
