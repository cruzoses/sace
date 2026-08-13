<div class="row">
	<h4 class="text-center"><?php echo $this->Flash->render();?></h4>
</div>

<div class="box box-solid box-info">

	<div class="box-header">
		<h3 class="box-title"><i class="fa fa-child"></i>&nbsp;Datos de la Cuenta de Usuario</h3>
	</div>

	<?php echo $this->Form->create('Usuario',array(
		'inputDefaults' => array(
			'wrapInput' => false,
			'format' => array('before', 'label', 'between', 'input', 'error', 'after'),
			'div' => array('class' => 'form-group'),
			'class' => 'form-control',
			'label' => array('class' => 'col-md-2 control-label'),
			'between' => '<div class="col-md-10">',
			'after' => '</div>',
			'error' => array('attributes' => array('wrap' => 'span', 'class' => 'help-inline')),
		),
		'class' => 'form-horizontal'));
	?>    

	<div class="box-body">

        <fieldset>

            <?php

                echo $this->Form->input('userType',array(
                    'label' => 'Tipo de Usuario',
                    'value' => $userType,
                    'disabled' => 'disabled',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-user"></i></span>',
                    'afterInput' => '</div>'
                ));

                echo $this->Form->input('username',array(
                    'label' => 'Usuario',
                    'placeholder' => 'Identificador necesario para ingresar al sistema',
                    'autocomplete' => 'off',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>'
                ));

                echo $this->Form->input('password',array(
                    'label' => 'Contrase&ntilde;a',
                    'placeholder' => 'Contraseña para ingresar al sistema',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>'
                ));

                echo $this->Form->input('repassword',array(
                    'label' => 'Repita la Contrase&ntilde;a',
                    'type'  => 'password',
                    'placeholder' => 'Repita la contraseña para confirmar',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>'
                ));

            ?>

            <h4 class="box-sub-title-info">Datos Personales</h4>

            <?php

                echo $this->Form->input('nombres',array(
                    'label' => 'Nombres',
                    'class' => 'form-control isUpper',
                    'placeholder' => 'Ingresa tus nombres completos',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>'
                ));

                echo $this->Form->input('apellidos',array(
                    'label' => 'Apellidos',
                    'class' => 'form-control isUpper',
                    'placeholder' => 'Ingresa tus apellidos',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>'
                ));

                echo $this->Form->input('fecha_nacimiento',array(
                    'label' => 'Fecha de Nacimiento',
                    'type' => 'text', 'class' => 'form-control pull-left calendario',
                    'placeholder' => 'fecha en Formato: dd-mm-aaaa',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-calendar"></i></span>',
                    'afterInput' => '</div>'
                ));

                echo $this->Form->input('genero',array(
                    'label' => 'Sexo',
                    'type'  => 'select', 'options' => Configure::read('aGeneros'), 'empty' => '',
                    'class' => 'form-control select2',
                    'placeholder' => 'Fecha en Formato: dd-mm-aaaa',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>'
                ));

                echo $this->Form->input('estado_civil',array(
                    'label' => 'Estado Civil',
                    'type'  => 'select', 'options' => Configure::read('aEstadoCivil'), 'empty' => '',
                    'class' => 'form-control select2',                    
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>'
                ));

                echo $this->Form->input('email',array(
                    'label' => 'Correo Electr&oacute;nico',
                    'type'  => 'email',
                    'placeholder' => 'Correo electrónico',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-envelope"></i></span>',
                    'afterInput' => '</div>'
                ));

                echo $this->Form->input('telefonos',array(
                    'label' => 'Tel&eacute;fonos',
                    'placeholder' => 'Teléfono donde pueda ser localizado',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-phone"></i></span>',
                    'afterInput' => '</div>'
                ));
                /*
                echo $this->Form->input('twitter',array(
                    'label' => 'Cuenta Twiter',
                    'placeholder' => 'Ingresa tu cuenta twitter',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-twitter"></i></span>',
                    'afterInput' => '</div>'
                ));
                echo $this->Form->input('instagram',array(
                    'label' => 'Cuenta Instagram',
                    'placeholder' => 'Ingresa tu cuenta instagram',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-instagram"></i></span>',
                    'afterInput' => '</div>'
                ));
                echo $this->Form->input('direccion',array(
                    'rows' => 3,
                    'label' => 'Direcci&oacute;n de Habitaci&oacute;n',
                    'placeholder' => 'Dirección de Habitación',
                ));
                */
            ?>

            <h4 class="box-sub-title-info">Validaci&oacute;n</h4>

            <?php if( $rol_id > 4 ) : ?>

                <?php

                    echo $this->Form->input('cedula',array(
                        'label' => 'Número de Cédula','type' => 'text', 'class' => 'form-control numerico',
                        'placeholder' => 'Ingresa tu número de cédula',
                        'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-asterisk"></i></span>',
                        'afterInput' => '</div>'
                    ));

                    echo $this->Form->input('token',array(
                        'label' => 'Clave de Registro',
                        'class' => 'form-control isUpper',
                        'placeholder' => 'Código de seguridad de seis (6) dígitos',
                        'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-asterisk"></i></span>',
                        'afterInput' => '</div>'
                    ));
                ?>
                
            <?php endif; ?>

            <?php 
                echo $this->Form->input('captcha_code',array(
                    'type' => 'text', 'required' => true,
                    'label' => 'Escribe la respuesta del problema <br/>planteado en la im&aacutegen',                    
                    'placeholder' => 'Escribe la respuesta del problema planteado en la im&aacutegen',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>'
                ));            
            ?>

            <div class="form-group">
                <div class="col-md-12">
                    <div id="captcha_container">
                        <center>
                            <?php echo $this->Html->image(
                                "/usuarios/securimage/<?php echo md5(uniqid()) ?>",
                                array('class' => 'img-responsive', 'id' => 'captcha_img','alt' => 'CAPTCHA Image')); 
                            ?>
                            <?php echo $this->Html->image('Site/refresh.png',array('id'=>'captcha_reload','title' => 'Cambiar')); ?>
                        </center>
                    </div>
                </div>
		    </div>

            <input type="hidden" id="UsuarioRolId" name="data[Usuario][rol_id]" class="form-control" value="<?php echo $rol_id?>">

        </fieldset>

    </div>

    <div class="box-footer">
        
		<div class="form-group">
            <center>
			    <?php echo $this->Form->button('Continuar', array('type'=>'submit','class'=>'btn btn-large btn-success')); ?>
                <?php echo $this->Form->button('Deshacer', array('type'=>'reset','class'=>'btn btn-large btn-danger')); ?>
            <center>
		</div>
        <?php echo $this->Form->end(); ?>
	</div>	

</div>


<script type="text/javascript">

    $(document).ready(function () {

        $( '#captcha_reload' ).click( function() {
            $( '#captcha_img' ).attr('src', basePath + 'usuarios/securimage/' + Math.random()); 
            $( '#UsuarioCaptchaCode' ).val('');
        });

        $('#captcha_img').click(function (e) { 
            e.preventDefault();
            $( '#captcha_img' ).attr('src', basePath + 'usuarios/securimage/' + Math.random()); 
            $( '#UsuarioCaptchaCode' ).val('');
        });

    });

</script>
