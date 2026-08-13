<?php

App::uses('AppController', 'Controller');
App::uses('CakeEmail', 'Network/Email');
App::import('Vendor','Securimage',array('file' => 'Securimage' .DS. 'securimage.php'));

class UsuariosController extends AppController {

	private $oCaptcha;

	public $paginate = array('limit' => 20);

	public function beforeFilter() {
		parent::beforeFilter();
		$this->oCaptcha = new Securimage(
			array(
				'captcha_type' => 1,
				'image_width' => 250,
				'image_height' => 56,
			)
		);
		$this->Auth->allow('informacion','aspirantes');
	}

	public function isAuthorized($user){
		if( $user['rol_id'] <= 2 ) {

			$aTraza = array(
				'INGRESA',
				'INGRESO AL MODULO SEGURIDAD A LA OPCION USUARIOS ' 
			);			
			$this->createTraza($aTraza);
			return true;

		} elseif( $user['rol_id'] > 2 ) {

			if( in_array( $this->action,array('cambiaclave','perfil') ) ){
				return true;
			}

		}else{

			if( $this->Auth->user('id') ){
				$this->denegado();
				$this->redirect( $this->Auth->redirectUrl() );
			}
		}		
		return parent::isAuthorized($user);
	}

	public function login(){

		if( OUTSERVICE ){
			return $this->redirect( Router::url('/') );
		}

		if ( $this->Session->check('Auth.User') ) {
			return $this->redirect( $this->Auth->redirectUrl() );
		}

		$this->Session->destroy();
		$this->set('title_for_layout', 'Login');

		if ( $this->request->is('post') ) {

			if ( $this->Auth->login() ) {

				if ( $this->Usuario->isRolActivo( $this->Auth->user('rol_id') ) == 0 ) {
					$this->Flash->error('No puede usuar el sistema');
					return $this->redirect( array('action' => 'logout') );
				}

				if ( ! $this->Auth->user('activo') ) {
					$this->Flash->error('Usuario Suspendido');
				}

				$this->Usuario->id = $this->Auth->user('id');
				$this->Usuario->saveField('ultimo_ingreso',date('Y-m-d H:i:s') );
				$this->Usuario->saveField('host',$this->getRealIp() );

				//array_push($this->Auth->user(),array('alias' => $this->Usuario->getAlias( $this->Auth->user('id') ) ) );				

				$aTraza = array(
					'ENTRADA',
					'INGRESO AL SISTEMA '
				);

				$this->createTraza($aTraza);
				$aOptions = array(
					'conditions' => array('Usuario.id' => $this->Auth->user('id') ),
					'recursive' => 1
				);

				$aUsuario = $this->Usuario->find('first',$aOptions);
				if ( ! $this->Session->write('UsuarioActivo',$aUsuario) ) {
					return $this->redirect( array('action' => 'logout') );
				}

				return $this->redirect( $this->Auth->redirectUrl() );
			}

			$this->Flash->error("Nombre de usuario y/o contraseña incorrectos. Intente nuevamente");
		}
		
		//$sKey = $this->Usuario->newPassword('a3381d');
		//$this->set(compact('sKey'));
	}

	public function logout(){
		if ( $this->Auth->user('id') ) {
			$aTraza = array(
				'SALIDA',
				'CERRO EL SISTEMA'
			);
			$this->createTraza($aTraza);
		}
		$this->Session->destroy();
		return $this->redirect( $this->Auth->logout() );
	}

	public function index(){

		$this->Usuario->recursive = 0;
		$this->Prg->commonProcess();
		
		$this->Paginator->settings['conditions'] = $this->Usuario->parseCriteria($this->Prg->parsedParams());
		$this->set('usuarios', $this->Paginator->paginate());
	}

	public function view($id = null){

		if (!$this->Usuario->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}
		$aTraza = array(
			'CONSULTA',
			'CONSULTA LOS DATOS DEL USUARIO IDENTIFICADO CON EL ID No ' . $id
		);		
		$this->createTraza($aTraza);		
		$options = array('conditions' => array('Usuario.' . $this->Usuario->primaryKey => $id));
		$this->set('usuario', $this->Usuario->find('first', $options));
	}

	public function add(){

		if ($this->request->is('post')) {

			$this->Usuario->create();

			if ($this->Usuario->save($this->request->data)) {

				$aTraza = array(
					'REGISTRA',
					'REGISTRA LOS DATOS DEL USUARIO IDENTIFICADO CON EL No. DE CEDULA' . $this->request->data['Usuario']['cedula'] 
				);				
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));

			} else {

				//$aErrors = $this->Usuario->validationErrors;
				//$errors = $this->Usuario->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}
		}

		$rols = $this->Usuario->Rol->find('list',array(
			'conditions' => array(
				'Rol.id >=' => $this->Auth->user('rol_id'),
				'Rol.activo' => 1
			),
			'recursive' => -1,
			'order' => array('Rol.id' => 'ASC')
		));
		$aGeneros = Configure::read('aGeneros');
		$this->set(compact('rols','aGeneros'));
	}

	public function edit($id = null){

		if (!$this->Usuario->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/') );
		}

		$aInfo = $this->Usuario->find('first',array(
			'conditions' => array('Usuario.id' => $id),
			'recursive' => -1
		));

		if( (int)$aInfo['Usuario']['rol_id'] < (int)$this->Auth->user('rol_id')){
			$this->Flash->info('Su nivel de usuario no le permite modificar estos datos');
			return $this->redirect( array('action' => 'index') );
		}

		if ($this->request->is(array('post', 'put'))) {

			if ( $this->Usuario->save( $this->request->data) ) {
				$aTraza = array(
					'MODIFICA',
					'MODIFICA LOS DATOS DEL USUARIO IDENTIFICADO CON EL No. DE CEDULA' . $this->request->data['Usuario']['cedula'] 
				);				
				$this->createTraza($aTraza);
				$this->Flash->success('Los datos fueron grabados correctamente.');
				return $this->redirect(array('action' => 'index'));
			} else {
				//$aErrors = $this->Usuario->validationErrors;
				//$errors = $this->Usuario->invalidFields();
				$this->Flash->error('Error al grabar los datos. Inténtalo de nuevo.');
			}

		} else {

			$options = array('conditions' => array('Usuario.' . $this->Usuario->primaryKey => $id));
			$this->request->data = $this->Usuario->find('first', $options);
		}

		$rols = $this->Usuario->Rol->find('list',array(
			'conditions' => array(
				'Rol.id >=' => $this->Auth->user('rol_id'),
				'Rol.activo' => 1
			),
			'recursive' => -1,
			'order' => array('Rol.id' => 'ASC')
		));
		$aGeneros = Configure::read('aGeneros');
		$this->set(compact('rols','aGeneros'));
	}

	public function delete($id = null) {

		if (!$this->Usuario->exists($id)) {
			$this->Flash->error('No es posible procesar su solicitud');
			return $this->redirect( Router::url('/'));
		}

		$aInfo = $this->Usuario->find('first',array(
			'conditions' => array('Usuario.id' => $id),
			'recursive' => -1
		));

		if( (int)$aInfo['Usuario']['rol_id'] < (int)$this->Auth->user('rol_id')){
			$this->Flash->info('Su nivel de usuario no le permite modificar estos datos');
			return $this->redirect( array('action' => 'index') );
		}

		$this->request->allowMethod('post', 'delete');
		if ($this->Usuario->delete($id)) {
			$aTraza = array(
				'ELIMINA',
				'ELIMINA LOS DATOS DEL USUARIO IDENTIFICADO CON EL ID No.' . $id 
			);
			$this->createTraza($aTraza);
			$this->Flash->success('El registro ha sido borrado.');
		} else {
			$this->Flash->error('El registro no se pudo borrar. Inténtalo de nuevo.');
		}
		return $this->redirect(array('action' => 'index'));
	}

	public function aspirantes()
	{

		if ( $this->request->is('post') )
		{
			$aDatos = $this->request->data['Usuario'];
			$cCode = $this->request->data['Usuario']['captcha_code'];

			if ( $this->oCaptcha->check($cCode) == true )
			{
				$this->Usuario->create();

				if ( $this->Usuario->save( $this->request->data )) 
				{
					$nId = $this->Usuario->id;
					$nCedula = $this->request->data['Usuario']['cedula'];

					$this->Usuario->RegistraDocente($nId,$nCedula);
					return $this->redirect( array('action' => 'login') );

					$this->request->data['Usuario'] = array_merge(
						$this->request->data['Usuario'],array(
							'id' => $nId,
							'name' => $aDatos['nombres'].' '.$aDatos['apellidos'],
							'activo' => true,
							'created' => date("Y-m-d H:i:s"),
							'Rol' => array(
								'id' => $this->request->data['Usuario']['rol_id'],
								'nombre' => 'Docente',
								'activo' => true,
								'created' => date('Y-m-d'),
								'modified' => date('Y-m-d')
							)
						)
					);

					$this->Auth->login( $this->request->data['Usuario'] );

					$this->Usuario->id = $this->Auth->user('id');
					$this->Usuario->saveField('ultimo_ingreso',date('Y-m-d H:i:s') );
					$this->Usuario->saveField('host',$this->getRealIp() );
	
					$aTraza = array(
						'ENTRADA',
						'INGRESO AL SISTEMA '
					);
					$this->createTraza($aTraza);					

					unset( $this->request->data['Usuario']['password'] );
					
					return $this->redirect( $this->Auth->redirectUrl() );					

				} else {
					$this->Flash->error(__('No se pudo completar el registro, verifica el formulario e inténtalo de nuevo.'));
				}

			} else {

				$this->Flash->error(__('La respuesta del problema planteado no es correcta, verifique e inténtalo de nuevo.'));
			}
		}		
	}

	public function profesor() {

		if ( $this->request->is('post') ) {

			$aDatos = $this->request->data['Usuario'];
			$cCode = $this->request->data['Usuario']['captcha_code'];

			if ( $this->oCaptcha->check($cCode) == true ) {

				$this->Usuario->create();

				if ( $this->Usuario->save( $this->request->data )) {

					$nId = $this->Usuario->id;
					$nCedula = $this->request->data['Usuario']['cedula'];

					$this->Usuario->RegistraDocente($nId,$nCedula);
					return $this->redirect( array('action' => 'login') );

					$this->request->data['Usuario'] = array_merge(
						$this->request->data['Usuario'],array(
							'id' => $nId,
							'name' => $aDatos['nombres'].' '.$aDatos['apellidos'],
							'activo' => true,
							'created' => date("Y-m-d H:i:s"),
							'Rol' => array(
								'id' => $this->request->data['Usuario']['rol_id'],
								'nombre' => 'Docente',
								'activo' => true,
								'created' => date('Y-m-d'),
								'modified' => date('Y-m-d')
							)
						)
					);

					$this->Auth->login( $this->request->data['Usuario'] );

					$this->Usuario->id = $this->Auth->user('id');
					$this->Usuario->saveField('ultimo_ingreso',date('Y-m-d H:i:s') );
					$this->Usuario->saveField('host',$this->getRealIp() );
	
					$aTraza = array(
						'ENTRADA',
						'INGRESO AL SISTEMA '
					);
					$this->createTraza($aTraza);					

					unset( $this->request->data['Usuario']['password'] );
					
					return $this->redirect( $this->Auth->redirectUrl() );					

				} else {
					$this->Flash->error(__('No se pudo completar el registro, verifica el formulario e inténtalo de nuevo.'));
				}

			} else {

				$this->Flash->error(__('La respuesta del problema planteado no es correcta, verifique e inténtalo de nuevo.'));
			}
		}		
	}

	public function register() {
		if ($this->Usuario->save($this->request->data)) {
			$id = $this->Usuario->id;
			$this->request->data['Usuario'] = array_merge(
				$this->request->data['Usuario'],
				array('id' => $id)
			);
			unset($this->request->data['Usuario']['password']);
			$this->Auth->login($this->request->data['Usuario']);
			return $this->redirect('/pages/index');
		}
	}

	public function perfil(){

		$id = $this->Auth->user('id');
		if ( $this->request->is( array('post', 'put') ) ) {

			if ($this->Usuario->save( $this->request->data )) {

				//$sString = implode($this->request->data);
				$aTraza = array(
					'MODIFICAR',
					'ACTUALIZA LA INFORMACION DEL PERFIL DE USUARIO '. ' ' .$id
				);

				$this->createTraza($aTraza);
				$this->Flash->success(__('El perfil del usuario ha sido actualizao.'));
				
				return $this->redirect( Router::url('/') );
			} else {
				$this->Flash->error(__('El perfil del usuario no se pudo salvar. Inténtalo de nuevo.'));
			}
		} else {
			$options = array('conditions' => array('Usuario.' . $this->Usuario->primaryKey => $id));
			$this->request->data = $this->Usuario->find('first', $options);
		}
		$userType = $this->Auth->user('Rol.nombre');
		$generos = Configure::read('aGeneros'); 
		$this->set(compact('generos', 'userType'));
	}

	public function cambiaclave(){

		$id = $this->Auth->user('id');

		if ( $this->request->is( array('post', 'put') ) ) {

			$this->Usuario->id = $this->request->data['Usuario']['id'];

			$this->Usuario->set($this->request->data);

			$aValidate = array(
				'fieldList' => array('oldpassword','newpassword','repassword')
			);

			if( $this->Usuario->validates( $aValidate ) ){

			if ( $this->Usuario->saveField('password', $this->request->data['Usuario']['newpassword'], true ) ) {

				$aTraza = array(
					'MODIFICAR',
					'ACTUALIZA LA CONTRASEÑA '
				);
				$this->createTraza($aTraza);

				$this->Flash->success(__('La contraseña fué actualizaa.'));
				return $this->redirect( Router::url('/logout') );

			} else {

				$this->Flash->error(__('La contraseña no se pudo cambiar. Inténtalo de nuevo.'));
				//$aErrors = $this->Usuario->validationErrors;
				//$errors = $this->Usuario->invalidFields();

			}

			}else{
				//$errors = $this->Usuario->invalidFields();
			}

		} else {
			
			$options = array('conditions' => array('Usuario.' . $this->Usuario->primaryKey => $id));
			$this->request->data = $this->Usuario->find('first', $options);
		}
		$this->set('key',$this->Usuario->newPassword('secret'));
	}

	public function nuevaclave() {
    
		if( $this->request->is('post') ) {
			$user_data = $this->request->data;
		 	if( !empty($user_data) ) {
		   		$check_email = $this->Usuario->find('first',array(
					'conditions' => array(
						'Usuario.email' => $this->request->data['Usuario']['email']
					),
					'recursive' => -1 
				));
		   		if( !empty($check_email) ) {
			 		$data['id'] = $check_email['Usuario']['id'];
			 		$characters = 'abcdefghijklmnopqrstuvwxyz0123456789';

					$new_password = '';
					$new_password = $this->letersandnumbers(8);
			 		$data['password'] = $new_password;

					$this->Usuario->id = $check_email['Usuario']['id'];
			 		$this->Usuario->saveField('password',$new_password);
					$this->set('new_password',$new_password);

			   		//* Sending Email to user 
			 		$email = $user_data['Usuario']['email'];
			 		$message = '';
					/*
			 		$message .= '<html>';
					$message.='<table style="width:800px;margin:auto;border-collapse:collapse;border:1px solid #5A5A5A;">';
			 		$message.='<thead style="background:#5A5A5A;">';
			 		$message.='<tr>';
			 		$message.='<td width="50%" style="padding:14px 20px;text-align:right;font-size:25px;color:#fff;"></td>';
			 		$message.='</tr>';
			 		$message.='</thead>';
			 		$message.='<tbody>';
			 		$message.='<tr>';
			 		$message.='<td style="padding:5px 20px;" colspan="2">';
			 		$message .= "<h3>Nueva Contraseña  :".$new_password."</h3></br>";				
			 
			 		$message .= '<br/><br/>Best Regards';
			 		$message .= '<br/><br/> My Team';
			 		$message.='</td>';
			 		$message.='</tr>';
			 		$message.='</tbody>';
			 		$message.='</table>';
			 		$message .= '<html>';
					*/
		   			$data_send['body'] = $message;
					$data_send['password'] = $new_password;
			   		$data_send['subject'] = "Recuperar Contraseña - U.P.T.B.A.L.";
		
			   		$data_send['to'] = $email;
		  			$output = $this->sendpassword($data_send);
			   		//* Sending Email to user *
			 		if( $output ){  
						$this->Flash->success('La contraseña ha sido cambiada, revise su correo');
				 		$this->redirect(array('controller' => 'pages', 'action' => 'index'));
			 		} else {
						$this->Flash->error('La contraseña ha sido cambiada');
				   		$this->redirect(array('controller' => 'pages', 'action' => 'index'));
			 		}
				} else {
					$this->Flash->error('Correo Electrónico no está registrado');
					$this->redirect(array('controller' => 'pages', 'action' => 'index'));
				}
			}
	   	}
	}
	
    public function sendpassword($email_data = null) {    
        //echo "<pre>";print_r($email_data);die;
        //echo WWW_ROOT;die;
        $email         = new CakeEmail('default');
		$email->viewVars(array('new_password' => $email_data['password']));
        $email_to      = $email_data['to'];
        $email_msg     = $email_data['body'];
        $email_subject = $email_data['subject'];
		$email->template('newpassword', 'nuevaclave');
		$email->emailFormat('html'); // $email->emailFormat('both'); 
        $email->from(array('otic@uptbal.edu.ve' => 'U.P.T.B.A.L'));
        $email->to($email_to);
        $email->subject($email_subject);
        $mail_status = @$email->send($email_msg);
         
        if (!$mail_status) {
            return false;
        }
        return true;
    }

	public function informacion(){}

	public function securimage(){
		$this->oCaptcha->show();
	}
}
