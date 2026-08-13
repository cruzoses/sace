<div class="box box-warning box-solid">
    <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-key"></i>&nbsp;Cambiar Contrase&ntilde;a</h3>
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
			'label' => array('class' => 'col col-md-2 control-label'),
			'wrapInput' => 'col col-md-10',
			'class' => 'form-control'
		),
		'class' => 'form-horizontal'));
	?>
	<div class="box-body">
		<fieldset>				
			<?php
				echo $this->Form->input('id');
				echo $this->Form->input('username',array(
					'label' => 'Nombre de Usuario','readonly' => true,
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-hand-o-right"></i></span>',
                    'afterInput' => '</div>')
                );
				echo $this->Form->input('oldpassword',array(
					'label' => 'Contrase&ntilde;a Actual',
					'type' => 'password', 'maxlength' => '128',
					'placeholder' => 'Contraseña actual','required' => true,
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-key"></i></span>',
                    'afterInput' => '</div>')
				);
				echo $this->Form->input('newpassword',array(
					'label' => 'Nueva Contrase&ntilde;a',
					'type'  => 'password', 'maxlength' => '128',
					'placeholder' => 'Nueva Contraseña','required' => true,
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>')
				);
				echo $this->Form->input('repassword',array(
					'label' => 'Confirme la Contrase&ntilde;a',
					'type'  => 'password', 'maxlength' => '128',
					'placeholder' => 'Confirme la Contraseña','required' => true,
                    'beforeInput' => '<div class="input-group"><span class="input-group-addon"><i class="fa fa-asterisk"></i></span>',
                    'afterInput' => '</div>')
				);
			?>			
		</fieldset>
	</div>
    <div class="box-footer">
        <?php echo $this->Form->button('<i class="fa fa-save"></i>&nbsp;Guardar', 
			array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); 
		?>
        <?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Cancelar',
			array('controller' => 'pages', 'action' => 'index'),
			array('class'=>'btn bg-maroon btn-flat pull-right','escape'=>false)); 
		?>
    </div>
	<?php echo $this->Form->end();?>
</div>

<script type="text/javascript">
</script>
