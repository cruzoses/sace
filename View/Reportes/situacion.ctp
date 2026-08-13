<div class="box box-warning">
    <div class="box-header with-border">
		<h3 class="box-title">Situaci&oacute;n Acad&eacute;mica</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
			<?php 
				echo $this->Html->link('<i class="fa fa-close"></i>',
					array('controller' => 'datos','action' => 'view',$nEstudiante),
					array('class'=>'btn btn-box-tool','title'=>'Cerrar','escape'=>false)
				);
			?>			
        </div>
	</div>
    <div class="box-body">
		<div class="embed-responsive embed-responsive-16by9">
            <?php if( isset($sFileName) ) : ?>
            	<iframe class="embed-responsive-item" src="<?php print($sFileName);?>"></iframe>
            <?php endif; ?>
        </div>
	</div>
    <div class="box-footer text-center">
		<?php echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
			array('controller' => 'datos','action' => 'view',$nEstudiante),
			array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat', 'escape' => false)); 
		?>
    </div>
</div>
