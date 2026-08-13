<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @package       Cake.Console.Templates.default.views
 * @since         CakePHP(tm) v 1.2.0.5234
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
?>
<div class="box box-warning box-solid">

	<div class="box-header with-border">

		<h3 class="box-title"><i class="fa fa-file"></i>&nbsp;<?php echo $pluralHumanName; ?></h3>

		<div class="box-tools pull-right">

			<button type="button" class="btn btn-box-tool" data-widget="collapse">
				<i class="fa fa-minus"></i>
			</button>

			<?php 
				echo "<?php echo \$this->Html->link('<i class=\"fa fa-close\"></i>',
				array('action' => 'index'),
				array('class'=>'btn btn-box-tool','title'=>'cerrar','escape'=>false));?>\n"; 
			?>

		</div>

	</div>

	<?php echo "<?php echo \$this->Form->create('{$modelClass}',array(
		'inputDefaults' => array(
			'wrapInput' => false,
			'format' => array('before', 'label', 'between', 'input', 'error', 'after'),
			'div' => array('class' => 'form-group'),
			'class' => 'form-control',
			'label' => array('class' => 'col-md-2 control-label'),
			'between' => '<div class=\"col-md-10\">',
			'after' => '</div>',
			'error' => array('attributes' => array('wrap' => 'span', 'class' => 'help-inline')),
		),
		'class' => 'form-horizontal'));\n\t\t?>\n"; 
	?>

	<div class="box-body">

		<fieldset>			
			<?php
			echo "<?php\n";
				foreach ($fields as $field) {
					if (strpos($action, 'add') !== false && $field === $primaryKey) {
						continue;
					} elseif (!in_array($field, array('created', 'modified', 'updated'))) {
						echo "\t\t\t\techo \$this->Form->input('{$field}');\n";
					}
				}
				if (!empty($associations['hasAndBelongsToMany'])) {
					foreach ($associations['hasAndBelongsToMany'] as $assocName => $assocData) {
						echo "\t\t\t\techo \$this->Form->input('{$assocName}');\n";
					}
				}
			echo "\t\t\t?>\n";
			?>
		</fieldset>

	</div>

	<div class="box-footer">

		<?php
			echo "<?php echo \$this->Form->button('<i class=\"fa fa-save\"></i>&nbsp;Guardar',
				array('type' => 'submit','class'=>'btn btn-success btn-flat pull-left','escape'=>false)); ?>\n";
		?>
		<?php
			echo "<?php echo \$this->Html->link('<i class=\"fa fa-power-off\"></i>&nbsp;Cancelar',
				array('action' => 'index'),
				array('class' => 'btn bg-maroon btn-flat pull-right','escape' => false)); ?>\n";
		?>			

	</div>
	
	<?php echo "<?php echo \$this->Form->end();?>\n\n"?>

</div>

<?php 
	echo '<script type="text/javascript">' ."\n\t";
	echo "$('#modulo').text("
?>
<?php echo "'{$pluralHumanName}'" .");"?>
<?php echo "\n</script>" ?>
