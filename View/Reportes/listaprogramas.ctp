<div class="box box-warning">
    <div class="box-header with-border">
		<h3 class="box-title">Lista de Programas</h3>
		<div class="box-tools pull-right">
			<button type="button" class="btn btn-box-tool" data-widget="collapse" title="Contraer">
				<i class="fa fa-minus"></i>
            </button>
			<?php echo $this->Html->link('<i class="fa fa-close"></i>',
				Router::url('/'),
				array('class'=>'btn btn-box-tool','title'=>'Cerrar','escape'=>false));
			?>			
        </div>
	</div>
    <div class="box-body">
		<?php if( isset($aProgramas) && is_array($aProgramas) && count($aProgramas) > 0 ) : ?>
		<div class="embed-responsive embed-responsive-16by9">
            <iframe class="embed-responsive-item" src="<?php print($cFileName);?>"></iframe>
        </div>
		<?php endif; ?>
	</div>
    <div class="box-footer text-center">
		<?php 
			echo $this->Html->link('<i class="fa fa-power-off"></i>&nbsp;Volver',
				Router::url('/'),
				array('type' => 'submit', 'class' => 'btn bg-maroon btn-flat', 'escape' => false)
			); 
		?>
    </div>
</div>
