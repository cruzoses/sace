<?php echo $this->Html->css('site/login'); ?>

<div class="container">    

    <div class="row" style="margin-top:20px">

		<?php echo $this->Flash->render(); ?>

        <div class="col-xs-12 col-sm-8 col-md-6 col-sm-offset-2 col-md-offset-3">

            <?php echo $this->Form->create('Usuario',array('url' => array('controller' => 'usuarios', 'action' => 'nuevaclave')));?>

			    <fieldset>

				    <h2 class="text-center">Solicitud de Contrase&ntilde;a</h2>

				    <hr class="colorgraph">

				    <div class="form-group">
                        <?php echo $this->Form->input('email',array(
                            'label' => false, 'type' => 'text', 'div' => false, 'class' => 'form-control input-lg',
                            'placeholder' => 'Correo Electónico' )); 
                        ?>
				    </div>

                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <?php echo $this->Html->link('Olvid&eacute; mis datos',
                                array('action' => 'informacion'),array('class' => 'pull-left','escape' => false))
                            ?>
                        </div>
                    </div>

                    <hr class="colorgraph">
				    <div class="row">
					    <div class="col-xs-6 col-sm-6 col-md-6">
							<?php echo $this->Form->button('<i class ="fa fa-key"></i>&nbsp;Solicitar Contraseña',
                                array('type' => 'submit','class' => 'btn btn-lg btn-success btn-block','escape' => false));
                            ?>
					    </div>                        
					    <div class="col-xs-6 col-sm-6 col-md-6">                            
                            <?php echo $this->Html->link('<i class ="fa fa-home"></i>&nbsp;Regresar',
                                Router::url('/'),
                                array('class' => 'btn btn-lg bg-maroon btn-block','escape' => false));
                            ?>
					    </div>
				    </div>

			    </fieldset>

            <?php echo $this->Form->end(); ?>
            
	    </div>

    </div>

</div>

<?php echo $this->Html->script('site/login'); ?>

<script>
    function mostrarPassword(){
        var cambio = document.getElementById("UsuarioPassword");
        if(cambio.type == "password"){
            cambio.type = "text";
            $('.icon').removeClass('fa fa-eye-slash').addClass('fa fa-eye');
        }else{
            cambio.type = "password";
            $('.icon').removeClass('fa fa-eye').addClass('fa fa-eye-slash');
        }
    }	
</script>