
<?php if( $this->layout == 'home' && isset($_SESSION) && count($_SESSION) > 0 ) : ?>

	<div class="box box-default">

		<div class="box-header with-border">
			<h3 class="box-title"><i class="fa fa-user-secret"></i>&nbsp;Bienvenido</h3>&nbsp;
			<div class="box-tools pull-right">
            
				<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
            	<button type="button" class="btn btn-box-tool" data-widget="remove" id="goBack" title="Cerrar"><i class="fa fa-sign-out"></i></button>

        	</div>
		</div>

		<div class="box-body">
		
			<pre>
				<?php print_r($_SESSION); ?>
			</pre>

		</div>

		<div class="box-footer"></div>
	
	</div>

<?php endif; ?>

<?php if( $this->layout == 'default' ) : ?>
	<!--
	<h1>
		<p class="text-center hidden-xs"><b><?php echo Configure::read('Universidad.Nombre') ?></b></p>
		<p class="text-center visible-xs"><b><?php echo Configure::read('Universidad.Siglas');?></b></p>
	</h1>
	-->
	<div class="visible-xs"><br></div>
	<div class="text-center">
		<?php echo $this->Html->link(
    		$this->Html->image("Site/logo512.png", array("alt" => "U.P.T.B.A.L","height"=>"300","width"=>"300")),
    		array('controller' => 'usuarios','action' => 'login'),array('escape' => false));
		?>
	</div>
	<div class="centrado">
		<h1><strong><?php echo Configure::read('Sistema.Siglas')?></strong></h1>
	</div>	

<?php else: ?>

	<div class="logoAbajo">
		<?php echo $this->Html->image('Site/logo128.png');?>
	</div>

<?php endif; ?>

<?php if( $this->Session->check('Auth')) : ?>
<?php //pr($_SESSION['UsuarioActivo']['Docente'][0]); ?>
<?php endif; ?>

<script type="text/javascript">
	$(document).ready(function () {
		$('#modulo').text("Index");
	});
</script>