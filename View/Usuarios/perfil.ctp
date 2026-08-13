<div class="box box-default box-solid">

    <div class="box-header with-border">

        <h3 class="box-title"><i class="fa fa-user"></i>&nbsp;Perfil de Usuario</h3>
        <div class="box-tools pull-right">

            <button type="button" class="btn btn-box-tool" data-widget="collapse">
                <i class="fa fa-minus"></i>
            </button>

            <?php echo $this->Html->link('<i class="fa fa-sign-out"></i>',
				array('controller' => 'pages', 'action' => 'index'),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));
			?>

        </div>

    </div>

	<?php echo $this->Form->create('Usuario',array(
		'inputDefaults' => array(
			'div' => 'form-group',
			'label' => array('class' => 'col col-md-3 control-label'),
			'wrapInput' => 'col col-md-8',
			'class' => 'form-control'
		),
		'class' => 'form-horizontal'));
	?>

	<div class="box-body">

		<fieldset>
				
			<?php
				echo $this->Form->input('id');
				echo $this->Form->input('userType',array(
					'label' => 'Tipo de Usuario',
                    'value' => $userType,
					'readonly' => true,
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-hand-o-right"></i></span>',
                    'afterInput' => '</div>'
                    )
                );
				echo $this->Form->input('username',array(
					'label' => 'Nombre de Usuario',
					'readonly' => true,
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-hand-o-right"></i></span>',
                    'afterInput' => '</div>'
                    )
                );
				echo $this->Form->input('cedula',array(
					'type'  => 'text',
                    'readonly' => true,
                    'label' => 'N&uacute;mero de C&eacute;dula',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-hand-o-right"></i></span>',
                    'afterInput' => '</div>'
                    )
                );
            ?>
            <h2 class="box-sub-title-warning">Datos Personales</h2>
            <?php
				echo $this->Form->input('nombres',array(
					'class' => 'form-control isUpper',
					'placeholder' =>'Nombres del Usuario',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>'
				));
				echo $this->Form->input('apellidos',array(
					'class' => 'form-control isUpper',
					'placeholder' => 'Apellidos del Usuario',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>'
				));
				echo $this->Form->input('fecha_nacimiento',array(
					'type' => 'text',
					'placeholder' => 'Formato dd-mm-aaaa',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-calendar"></i></span>',
                    'afterInput' => '</div>'
				));
				echo $this->Form->input('genero',array(
					'type' => 'select', 'options' => Configure::read('aGeneros'),'empty' => '',
					'class' => 'form-control select2',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-odnoklassniki"></i></span>',
                    'afterInput' => '</div>'
				));
				echo $this->Form->input('email',array(
					'placeholder' => 'Correo Electrónico',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-envelope"></i></span>',
                    'afterInput' => '</div>'
				));
				echo $this->Form->input('telefonos',array(
					'placeholder' => 'Teléfono de Contacto',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-phone"></i></span>',
                    'afterInput' => '</div>'
				));
				echo $this->Form->input('celular',array(
					'placeholder' => 'Celular de Contacto',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-mobile"></i></span>',
                    'afterInput' => '</div>'
				));
				echo $this->Form->input('twitter',array(
					'placeholder' => 'Cuenta Twiiter',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-twitter"></i></span>',
                    'afterInput' => '</div>'
				));
				echo $this->Form->input('instagram',array(
					'placeholder' => 'Cuenta Instagram',
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-instagram"></i></span>',
                    'afterInput' => '</div>'
				));
				echo $this->Form->input('direccion',array(
					'rows' => 3
				));
                /*
				echo $this->Form->input('country_id',array(
					'class' => 'form-control select2'
				));
				echo $this->Form->input('estado_id',array(
					'class' => 'form-control select2'
				));
				echo $this->Form->input('municipio_id',array(
					'class' => 'form-control select2'
				));
				echo $this->Form->input('parroquia_id',array(
					'class' => 'form-control select2'
				));
                */
			?>
		</fieldset>

	</div>

    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar',
			array('id' => 'btnSave','type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
        <?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar', 
			array('controller' => 'pages', 'action' => 'index'),
			array('class'=>'btn bg-maroon btn-flat pull-right','escape'=>false)); 
		?>
    </div>

	<?php echo $this->Form->end();?>    
</div>

<script type="text/javascript">
	$('#btnSave').click(function (e) { 
		e.preventDefault();
		var sName = $('#UsuarioNombres').val() + ' ' + $('#apellidos').val();
		let lRetVal = confirmaGrabar();		
		if( lRetVal instanceof Promise ) {
			lRetVal.then( response => {
				if(response){
					//$('#userActivo').text(sName);
					$('#UsuarioPerfilForm').submit();
				}
			});
		}
	});
</script>