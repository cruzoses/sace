<div class="text-center">
<ul class="pagination pagination-sm no-margin">
	<?php
		echo $this->Paginator->first(__('First', true), 
            array('tag' => 'li', 'escape' => false), 
            array('type' => "button", 'class' => "btn btn-default")
        );
		echo $this->Paginator->prev('&laquo;', 
            array('tag' => 'li', 'escape' => false), '<a href="#">&laquo;</a>', 
            array('class' => 'prev disabled', 'tag' => 'li', 'escape' => false)
        );
		echo $this->Paginator->numbers(
            array(
                'separator' => '', 'tag' => 'li', 'currentLink' => true, 
                'currentClass' => 'active', 'currentTag' => 'a')
            );
		echo $this->Paginator->next('&raquo;', 
            array('tag' => 'li', 'escape' => false), '<a href="#">&raquo;</a>', 
            array('class' => 'prev disabled', 'tag' => 'li', 'escape' => false)
        );
		echo $this->Paginator->last(__('Last', true),
            array('tag' => 'li', 'escape' => false), 
            array('type' => "button", 'class' => "btn btn-default")
        );
	?>
</ul>
</div>