<?php echo $this->Html->css('site/login'); ?>

<div class="containerx">    	

    <div class="col-md-3 logo256 hidden-xs">        
        <?php echo $this->Html->image('Site/logo256.png',array('class' => 'logito'));?>
        <h3><strong><?php echo Configure::read('Sistema.Siglas');?></strong></h3>
    </div>

    <div class="col-xs-12 col-sm-8 col-md-6">
            <div class="row"><?php echo $this->Flash->render(); ?></div>
            <div class="centrado">
                <span class="visible-xs">
                    <h3><strong><?php echo Configure::read('Sistema.Siglas')?></strong></h3>
                </span>
                <span><h3><strong>INGRESO AL SISTEMA</strong></h3></span>
            </div>
            <?php echo $this->Form->create('Usuario',array('url' => array('controller' => 'usuarios', 'action' => 'login')));?>

			<fieldset>

				<!--h2>Sistema de Gesti&oacute;n Acad&eacute;mica</!--h2-->                    
				<hr class="colorgraph">
				<div class="form-group">
                    <?php echo $this->Form->input('username',array(
                        'label' => false, 'type' => 'text', 'div' => false, 'class' => 'form-control input-lg',
                        'placeholder' => 'Usuario' )); 
                    ?>
				</div>

				<div class="form-group">
                    <?php echo $this->Form->input('password',array(
                        'label' => false, 'type' => 'password', 'div' => false, 'class' => 'form-control input-lg',
                        'placeholder' => 'Contraseña'));
                    ?>
				</div>

				<span class="button-checkbox">
					<button type="button" class="btn" data-color="info">&nbsp;Recordarme</button>
                    <input type="checkbox" name="remember_me" id="remember_me" checked="checked" class="hidden">
					<a href="<?php echo $this->Html->url('/nuevaclave')?>" class="btn btn-link pull-right">Olvid&oacute; su contrase&ntilde;a?</a>
				</span>

				<hr class="colorgraph">
				<div class="row">
					<div class="col-xs-6 col-sm-6 col-md-6">
						<?php echo $this->Form->button('<i class ="fa fa-lock"></i>&nbsp;Ingresar',
							array('type' =>'submit','class' => 'btn btn-lg btn-success btn-block','escape' => false));
						?>
					</div>
					<div class="col-xs-6 col-sm-6 col-md-6">
						<?php echo $this->Html->link('<i class ="fa fa-home"></i>&nbsp;Regresar',
                            Router::url('/'),
                            array('class' => 'btn btn-lg btn-danger btn-block','escape' => false));
                        ?>						    
					</div>
				</div>

			</fieldset>

        <?php echo $this->Form->end(); ?>

	</div>

    <div class="col-md-3 logo256 hidden-xs">
        <?php echo $this->Html->image('Site/logo256.png',array('class' => 'logito'));?>
        <h3><strong><?php echo Configure::read('Sistema.Siglas'); ?></strong></h3>
    </div>

</div>

<?php echo $this->Html->script('site/login'); ?>

<script>
    $(document).ready(function () {
        $('#UsuarioUsername').focus();
    });
</script>