<p class="text-center">
	<?php
		echo $this->Paginator->counter(array(
			'format' => __('P&aacute;gina {:page} de {:pages}, que muestra {:current} registros de {:count} en total, comenzando en el registro {:start}, y terminando en el {:end}')
		));
	?>	
</p>
